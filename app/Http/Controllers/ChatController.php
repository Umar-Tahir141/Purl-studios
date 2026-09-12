<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Events\ConversationAssigned;
use App\Events\ConversationClosed;
use App\Events\ConversationStarted;
use App\Events\MessagesRead;
use App\Http\Requests\SendMessageRequest;
use App\Models\Conversation;
use App\Models\ConversationRead;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\ConversationDeleted;
use Illuminate\Support\Facades\Storage;
use App\Events\ConversationUpdated;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Support\Uploads;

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
            ->withUnreadCountFor(Auth::user())
            ->with(['customer.profile', 'agent.profile', 'product' => fn ($q) => $q->withoutTechpackBlobs(), 'lastMessage.attachments'])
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
            ->withUnreadCountFor(Auth::user())
            ->with(['customer.profile', 'product' => fn ($q) => $q->withoutTechpackBlobs(), 'lastMessage.attachments'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        $mine = Conversation::where('agent_id', Auth::id())
            ->withUnreadCountFor(Auth::user())
            ->with(['customer.profile', 'product' => fn ($q) => $q->withoutTechpackBlobs(), 'lastMessage.attachments'])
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
            ->withUnreadCountFor(Auth::user())
            ->with(['customer.profile', 'product' => fn ($pq) => $pq->withoutTechpackBlobs(), 'lastMessage.attachments'])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(fn ($c) => $c->toSummaryArray(Auth::user()));

        return response()->json(['success' => true, 'conversations' => $conversations]);
    }

    // ── VIEW A CONVERSATION ────────────────────────────────────────────────
    public function show(Request $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $limit = (int) $request->query('limit', 10);
        $limit = max(1, min($limit, 50)); // sane bounds
        $beforeId = $request->query('before_id');

        $query = Message::where('conversation_id', $conversation->id)
            ->with(['attachments', 'sender.profile', 'replyTo.sender.profile', 'replyTo.attachments'])
            ->orderByDesc('id');

        if ($beforeId) {
            $query->where('id', '<', $beforeId);
        }

        // Fetch one extra row so we can tell if there's more history without a second query.
        $messages = $query->limit($limit + 1)->get();
        $hasMore = $messages->count() > $limit;
        $messages = $messages->take($limit)->reverse()->values();

        $payload = [
            'success'  => true,
            'messages' => $messages->map(fn ($m) => $m->toChatArray()),
            'has_more' => $hasMore,
        ];

        // Only send the conversation summary on the initial load, not on
        // "load older" pagination requests — saves a query on every scroll-fetch.
        if (!$beforeId) {
            $payload['conversation'] = $conversation->toSummaryArray(Auth::user());
        }

        return response()->json($payload);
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
            $this->pingParticipants($conversation);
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
            $this->pingParticipants($conversation);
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
        $this->pingParticipants($conversation);

        return response()->json(['success' => true, 'conversation' => $conversation->toSummaryArray(Auth::user())]);
    }

    /**
     * ── SEND A MESSAGE (text, files, voice notes, and/or a reply) ──────────
     *
     * WHAT CHANGED vs. before, and why:
     *
     * 1. `Request $request` → `SendMessageRequest $request`
     *    Validation now happens automatically via the FormRequest class
     *    (App\Http\Requests\SendMessageRequest) before this method body even
     *    runs. Same rules as before, just moved out of the controller. The
     *    parameter is still conventionally named $request — that's normal
     *    Laravel style, the type is what changed.
     *
     * 2. Attachment-storing loop extracted into storeMessageAttachment().
     *    Pure readability — logic is byte-for-byte identical, just named
     *    and testable on its own instead of buried in a foreach.
     *
     * 3. THE LATENCY FIX ITSELF IS NOT IN THIS METHOD.
     *    The event() calls below (ChatMessageSent, ConversationUpdated via
     *    pingParticipants) are UNCHANGED. What makes them fast is:
     *      - .env: QUEUE_CONNECTION=redis
     *      - ChatMessageSent / ConversationUpdated / MessagesRead implement
     *        ShouldBroadcast (queued), NOT ShouldBroadcastNow (blocking)
     *      - `php artisan queue:work redis` running continuously
     *    With that combo, event() just pushes a tiny job onto Redis
     *    (sub-millisecond) and returns immediately — the actual slow
     *    Reverb/Cloudflare broadcast work happens in the background AFTER
     *    this method has already returned its response to the browser.
     *    See the setup steps sent alongside this file.
     */
    public function sendMessage(SendMessageRequest $request, Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        if ($conversation->status !== 'open') {
    return response()->json(['success' => false, 'message' => 'This conversation is closed.'], 422);
}

// Admin has taken over — faculty can no longer send into this conversation.
if ($this->isFaculty() && $conversation->admin_controlled) {
    return response()->json([
        'success' => false,
        'message' => 'This conversation is currently being handled by an admin.',
    ], 403);
}

        if ($conversation->status !== 'open') {
            return response()->json(['success' => false, 'message' => 'This conversation is closed.'], 422);
        }

        if (!$request->filled('body') && !$request->hasFile('files')) {
            return response()->json(['success' => false, 'message' => 'Message cannot be empty.'], 422);
        }

        // A reply target must belong to this same conversation.
        $replyToId = null;
        if ($request->filled('reply_to_id')) {
            $replyToId = Message::where('id', $request->input('reply_to_id'))
                ->where('conversation_id', $conversation->id)
                ->value('id');
        }

        $senderType = $this->isFaculty() ? 'agent' : 'user';

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'sender_type'     => $senderType,
            'body'            => $request->input('body'),
            'type'            => $request->hasFile('files') ? 'attachment' : 'text',
            'reply_to_id'     => $replyToId,
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->storeMessageAttachment($message, $file, $request->input('voice_duration'));
            }
        }

        $conversation->update(['last_message_id' => $message->id, 'last_message_at' => $message->created_at]);

        $message->load('attachments', 'sender.profile', 'replyTo.sender.profile', 'replyTo.attachments');

        try {
            event(new ChatMessageSent($message));
            $this->pingParticipants($conversation);
        } catch (\Throwable $e) {
            \Log::warning('Broadcast failed on sendMessage: '.$e->getMessage());
        }

        return response()->json(['success' => true, 'message' => $message->toChatArray()]);
    }

    /**
     * Stores one uploaded file against a message. Extracted from the
     * sendMessage() foreach loop — same logic, same voice-detection
     * comment, just named so it can be read/tested on its own.
     */
    private function storeMessageAttachment(Message $message, $file, $voiceDuration = null): void
    {
        $path = Uploads::store($file, "chat-attachments/{$message->conversation_id}");
        $mime = $file->getMimeType();

        // Voice notes are always uploaded alone, tagged with voice_duration.
        // We can't reliably detect them by MIME type: audio-only WebM
        // recordings are frequently reported as "video/webm" by
        // fileinfo/libmagic since WebM is a Matroska container and the
        // magic bytes don't distinguish audio-only from video.
        $isVoiceUpload = $voiceDuration !== null && $voiceDuration !== '';

        $kind = $isVoiceUpload
            ? 'voice'
            : (str_starts_with($mime, 'image/') ? 'image'
            : ($mime === 'application/pdf' ? 'pdf' : 'file'));

        $width = $height = null;
        if ($kind === 'image') {
            $size = @getimagesize($file->getRealPath());
            if ($size) [$width, $height] = $size;
        }

        MessageAttachment::create([
            'message_id'       => $message->id,
            'disk'             => Uploads::disk(),
            'path'             => $path,
            'original_name'    => $file->getClientOriginalName(),
            'mime_type'        => $mime,
            'size'             => $file->getSize(),
            'kind'             => $kind,
            'width'            => $width,
            'height'           => $height,
            'duration_seconds' => $kind === 'voice' ? (int) ($voiceDuration ?? 0) : null,
        ]);
    }

    public function markRead(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        // ── FIX: Don't trust the cached last_message_id column. ─────────────
        // The messages() relation has a default orderBy('created_at'), so
        // ->latest('id')->value('id') was returning the FIRST message, not
        // the last. Use max('id') instead — it ignores ordering and always
        // returns the true highest message ID in this conversation.
        $lastMessageId = Message::where('conversation_id', $conversation->id)->max('id');

        if (!$lastMessageId) {
            return response()->json(['success' => true]);
        }

        ConversationRead::updateOrCreate(
            ['conversation_id' => $conversation->id, 'user_id' => Auth::id()],
            ['last_read_message_id' => $lastMessageId, 'read_at' => now()]
        );

        try {
            event(new MessagesRead($conversation, Auth::user(), $lastMessageId));
        } catch (\Throwable $e) {
            \Log::warning('Broadcast failed on markRead: '.$e->getMessage());
        }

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
        $this->pingParticipants($conversation);

        return response()->json(['success' => true]);
    }

    public function destroy(Conversation $conversation)
    {
        $this->authorizeParticipant($conversation);

        $conversationId = $conversation->id;
        $userId = $conversation->user_id;
        $agentId = $conversation->agent_id;

        foreach ($conversation->messages as $message) {
            foreach ($message->attachments as $attachment) {
                Storage::disk($attachment->disk)->delete($attachment->path);
                $attachment->delete();
            }
            $message->forceDelete();
        }

        $conversation->delete();

        event(new ConversationDeleted($conversationId));
        event(new ConversationUpdated($userId, $conversationId));
        if ($agentId) {
            event(new ConversationUpdated($agentId, $conversationId));
        }

        return response()->json(['success' => true]);
    }

    public function reopen(Conversation $conversation)
    {
        $user = Auth::user();
        $isFaculty = $this->isFaculty();

        $allowed = $conversation->user_id === $user->id
            || ($isFaculty && $conversation->agent_id === $user->id);
        abort_unless($allowed, 403);

        if ($conversation->status !== 'closed') {
            return response()->json(['success' => false, 'message' => 'Conversation is not closed.'], 422);
        }

        $updates = ['status' => 'open', 'closed_at' => null];
        // If the customer reopens, release back to the queue — the original
        // agent may not be available. Faculty reopening keeps their own claim.
        if (!$isFaculty) {
            $updates['agent_id'] = null;
        }
        $conversation->update($updates);

        $sysMsg = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $user->id,
            'sender_type'     => 'system',
            'body'            => $isFaculty
                ? 'The agent reopened this conversation.'
                : 'You reopened this conversation. Waiting for an available agent.',
            'type'            => 'system',
        ]);
        $conversation->update(['last_message_id' => $sysMsg->id, 'last_message_at' => $sysMsg->created_at]);

        event(new ChatMessageSent($sysMsg));
        event(new ConversationAssigned($conversation));
        $this->pingParticipants($conversation);
        if (!$isFaculty) {
            event(new ConversationStarted($conversation)); // re-enter faculty queue
        }

        return response()->json(['success' => true, 'conversation' => $conversation->toSummaryArray($user)]);
    }

    private function pingParticipants(Conversation $conversation): void
    {
        event(new ConversationUpdated($conversation->user_id, $conversation->id));
        if ($conversation->agent_id) {
            event(new ConversationUpdated($conversation->agent_id, $conversation->id));
        }
    }

    // ── UNREAD CONVERSATION COUNT (for the Chat tab sidebar badge) ─────────
    public function unreadCount()
    {
        $user = Auth::user();

        // Used to hydrate every conversation and run 2 queries per row through
        // unreadCountFor(); now it is a single COUNT with an EXISTS predicate.
        $query = $this->isFaculty()
            ? Conversation::where(function ($q) use ($user) {
                $q->where(function ($qq) {
                    $qq->whereNull('agent_id')->where('status', 'open');
                })->orWhere('agent_id', $user->id);
            })
            : Conversation::where('user_id', $user->id);

        $count = $query->havingUnreadFor($user)->count();

        return response()->json(['success' => true, 'unread_conversations' => $count]);
    }

    // ── FACULTY: start (or open) a conversation about a specific product ───
    public function facultyStartForProduct(Product $product)
    {
        abort_unless($this->isFaculty(), 403);

        // If an open conversation for this product already exists, just return it
        $conversation = Conversation::where('product_id', $product->id)
            ->where('user_id', $product->user_id)
            ->where('status', 'open')
            ->latest()
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id'    => $product->user_id,
                'product_id' => $product->id,
                'subject'    => $product->name,
                'status'     => 'open',
                'agent_id'   => Auth::id(), // auto-assign to the agent who clicked
            ]);

            $welcome = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => Auth::id(),
                'sender_type'     => 'system',
                'body'            => "An agent has started a conversation about \"{$product->name}\".",
                'type'            => 'system',
            ]);

            $conversation->update([
                'last_message_id' => $welcome->id,
                'last_message_at' => $welcome->created_at,
            ]);

            event(new ChatMessageSent($welcome));
            event(new ConversationAssigned($conversation));
            $this->pingParticipants($conversation);
        }

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->toSummaryArray(Auth::user()),
        ]);
    }

    public function streamAttachment(MessageAttachment $attachment)
    {
        // Optional: enforce that the user belongs to this conversation
        // $this->authorizeParticipant($attachment->message->conversation);

        $disk = Storage::disk($attachment->disk);

        if (!$disk->exists($attachment->path)) {
            abort(404, 'Attachment not found.');
        }

        // Laravel's response() helper automatically handles Range requests
        // (scrubbing/seeking) and sets the correct Content-Type.
        return $disk->response($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->mime_type ?: 'application/octet-stream',
        ]);
    }
}