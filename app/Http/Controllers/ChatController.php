<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Events\ConversationAssigned;
use App\Events\ConversationClosed;
use App\Events\ConversationStarted;
use App\Events\MessagesRead;
use App\Models\Conversation;
use App\Models\ConversationRead;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    private function authorizeParticipant(Conversation $conversation): void
    {
        $user = Auth::user();
        $isFaculty = optional($user->role)->name === 'faculty';

        $allowed = $conversation->user_id === $user->id
            || ($isFaculty && (is_null($conversation->agent_id) || $conversation->agent_id === $user->id));

        abort_unless($allowed, 403);

        $user->forceFill(['last_seen_at' => now()])->saveQuietly();
    }

    private function isFaculty(): bool
    {
        return optional(Auth::user()->role)->name === 'faculty';
    }

    // ── CUSTOMER: list my conversations ──────────────────────────────────
    public function index()
    {
        $conversations = Conversation::where('user_id', Auth::id())
            ->with(['customer.profile', 'agent.profile', 'product', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        return response()->json(['success' => true, 'conversations' => $conversations]);
    }

    // ── FACULTY: unassigned queue + my assigned conversations ─────────────
    public function queue()
    {
        $unassigned = Conversation::whereNull('agent_id')
            ->where('status', 'open')
            ->with(['customer.profile', 'product', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        $mine = Conversation::where('agent_id', Auth::id())
            ->with(['customer.profile', 'product', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        return response()->json(['success' => true, 'unassigned' => $unassigned, 'mine' => $mine]);
    }

    public function search(Request $request)
    {
        $q = $request->query('q', '');

        $conversations = Conversation::where('status', 'open')
            ->where(function ($query) {
                $query->whereNull('agent_id')->orWhere('agent_id', Auth::id());
            })
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->whereHas('customer', fn ($uq) => $uq->where('email', 'like', "%{$q}%")
                        ->orWhereHas('profile', fn ($pq) => $pq->where('first_name', 'like', "%{$q}%")
                            ->orWhere('last_name', 'like', "%{$q}%")))
                        ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$q}%"));
                });
            })
            ->with(['customer.profile', 'product', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        return response()->json(['success' => true, 'conversations' => $conversations]);
    }

    // ── VIEW A CONVERSATION ────────────────────────────────────────────────
    public function show(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $messages = $conversation->messages()
            ->with(['attachments', 'sender.profile'])
            ->get()
            ->map(fn ($m) => $m->toChatArray());

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->toSummaryArray(Auth::user()),
            'messages'     => $messages,
        ]);
    }

    // ── START GENERAL SUPPORT CHAT ─────────────────────────────────────────
    public function start()
    {
        $conversation = Conversation::where('user_id', Auth::id())
            ->whereNull('product_id')
            ->where('status', 'open')
            ->latest()
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id' => Auth::id(),
                'subject' => 'General Support',
                'status'  => 'open',
            ]);

            $welcome = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => Auth::id(),
                'sender_type'     => 'system',
                'body'            => "Hi! You're chatting with PurlStudios Customer Support. We'll connect you with an available agent shortly.",
                'type'            => 'system',
            ]);

            $conversation->update(['last_message_id' => $welcome->id, 'last_message_at' => $welcome->created_at]);

            event(new ChatMessageSent($welcome));
            event(new ConversationStarted($conversation));
        }

        return response()->json(['success' => true, 'conversation' => $conversation->toSummaryArray(Auth::user())]);
    }

    // ── START A PRODUCT-LINKED CHAT ────────────────────────────────────────
    public function startForProduct(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $conversation = Conversation::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('status', 'open')
            ->latest()
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'subject'    => $product->name,
                'status'     => 'open',
            ]);

            $welcome = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => Auth::id(),
                'sender_type'     => 'system',
                'body'            => "You're chatting with PurlStudios Support about \"{$product->name}\". An agent will join shortly.",
                'type'            => 'system',
            ]);

            $conversation->update(['last_message_id' => $welcome->id, 'last_message_at' => $welcome->created_at]);

            event(new ChatMessageSent($welcome));
            event(new ConversationStarted($conversation));
        }

        return response()->json(['success' => true, 'conversation' => $conversation->toSummaryArray(Auth::user())]);
    }

    // ── FACULTY: CLAIM A CONVERSATION ──────────────────────────────────────
    public function assign(Conversation $conversation)
    {
        abort_unless($this->isFaculty(), 403);

        $updated = Conversation::where('id', $conversation->id)
            ->whereNull('agent_id')
            ->update(['agent_id' => Auth::id()]);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Already assigned to another agent.'], 409);
        }

        $conversation->refresh();
        $firstName = Auth::user()->profile->first_name ?? 'there';

        $systemMsg = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'system',
            'body'            => 'You are now connected with a Customer Support agent.',
            'type'            => 'system',
        ]);

        $introMsg = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'agent',
            'body'            => "Hi! I'm {$firstName}, your PurlStudios support agent. How can I help you today?",
            'type'            => 'text',
        ]);

        $conversation->update(['last_message_id' => $introMsg->id, 'last_message_at' => $introMsg->created_at]);

        event(new ChatMessageSent($systemMsg));
        event(new ChatMessageSent($introMsg));
        event(new ConversationAssigned($conversation));

        return response()->json(['success' => true, 'conversation' => $conversation->toSummaryArray(Auth::user())]);
    }

    // ── SEND A MESSAGE (text and/or files) ─────────────────────────────────
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        if ($conversation->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'This conversation is closed.'], 422);
        }

        $request->validate([
            'body'     => 'nullable|string|max:5000',
            'files.*'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        if (!$request->filled('body') && !$request->hasFile('files')) {
            return response()->json(['success' => false, 'message' => 'Message cannot be empty.'], 422);
        }

        $senderType = $this->isFaculty() ? 'agent' : 'customer';

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => $senderType,
            'body'            => $request->input('body'),
            'type'            => $request->hasFile('files') ? 'attachment' : 'text',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store("chat-attachments/{$conversation->id}", 'public');
                $mime = $file->getMimeType();
                $kind = str_starts_with($mime, 'image/') ? 'image' : ($mime === 'application/pdf' ? 'pdf' : 'file');

                $width = $height = null;
                if ($kind === 'image') {
                    $size = @getimagesize($file->getRealPath());
                    if ($size) [$width, $height] = $size;
                }

                MessageAttachment::create([
                    'message_id'    => $message->id,
                    'disk'          => 'public',
                    'path'          => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type'     => $mime,
                    'size'          => $file->getSize(),
                    'kind'          => $kind,
                    'width'         => $width,
                    'height'        => $height,
                ]);
            }
        }

        $conversation->update(['last_message_id' => $message->id, 'last_message_at' => $message->created_at]);

        $message->load('attachments', 'sender.profile');
        event(new ChatMessageSent($message));

        return response()->json(['success' => true, 'message' => $message->toChatArray()]);
    }

    public function markRead(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        if (!$conversation->last_message_id) {
            return response()->json(['success' => true]);
        }

        ConversationRead::updateOrCreate(
            ['conversation_id' => $conversation->id, 'user_id' => Auth::id()],
            ['last_read_message_id' => $conversation->last_message_id, 'read_at' => now()]
        );

        event(new MessagesRead($conversation, Auth::user(), $conversation->last_message_id));

        return response()->json(['success' => true]);
    }

    public function close(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $conversation->update(['status' => 'closed', 'closed_at' => now()]);

        $sysMsg = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => 'system',
            'body'            => 'This conversation has been closed.',
            'type'            => 'system',
        ]);

        $conversation->update(['last_message_id' => $sysMsg->id, 'last_message_at' => $sysMsg->created_at]);

        event(new ChatMessageSent($sysMsg));
        event(new ConversationClosed($conversation));

        return response()->json(['success' => true]);
    }
}