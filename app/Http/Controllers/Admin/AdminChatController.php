<?php

namespace App\Http\Controllers\Admin;

use App\Events\ChatMessageSent;
use App\Events\ConversationAssigned;
use App\Events\ConversationUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminSendMessageRequest;
use App\Models\Conversation;
use App\Models\ConversationRead;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Events\ConversationDeleted;
use App\Support\Uploads;

class AdminChatController extends Controller
{
    /** Turbo Frame shell (id="chats-panel"). */
    public function index(Request $request)
    {
        if (!$request->header('Turbo-Frame') && !$request->ajax()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admindash-partials.chats');
    }

    /**
     * GET /admin/chats/list?status=&faculty_id=&q=
     * Every conversation in the system, newest first.
     */
    public function list(Request $request)
    {
        $adminId = Auth::id();

        // Unread = messages this admin did not send, newer than whatever they
        // last read in that conversation (conversation_reads, the same table
        // the customer/faculty side uses). Computed as one correlated subquery
        // so the list stays a single query rather than N+1.
        $query = Conversation::withCount('messages')
            ->withCount(['messages as unread_count' => function ($q) use ($adminId) {
                $q->where('messages.sender_id', '!=', $adminId)
                  ->whereRaw(
                      'messages.id > COALESCE((select cr.last_read_message_id from conversation_reads cr
                          where cr.conversation_id = conversations.id and cr.user_id = ?), 0)',
                      [$adminId]
                  );
            }])
            ->with([
                'customer.profile',
                'agent.profile',
                'adminController.profile',
                'product' => fn ($p) => $p->withoutTechpackBlobs(),
                'lastMessage',
            ]);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('faculty_id')) {
            $query->where('agent_id', (int) $request->input('faculty_id'));
        }

        if ($request->filled('q')) {
            $search = $request->string('q');
            $query->where(function ($qq) use ($search) {
                $qq->whereHas('customer', fn ($u) => $u->where('email', 'like', "%{$search}%"))
                   ->orWhereHas('customer.profile', fn ($p) => $p->where('first_name', 'like', "%{$search}%")->orWhere('last_name', 'like', "%{$search}%"))
                   ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$search}%"))
                   ->orWhere('id', $search);
            });
        }

        $conversations = $query->latest('last_message_at')->limit(150)->get();

        return response()->json([
            'success'       => true,
            'conversations' => $conversations->map->toAdminSummaryArray(),
        ]);
    }

    /** GET /admin/chats/faculty-list — for the transfer-to dropdown + filter. */
    public function facultyList()
    {
        $faculty = User::withRole('faculty')->with('profile')->active()->get()->map(fn ($f) => [
            'id'            => $f->id,
            'name'          => trim(($f->profile->first_name ?? '') . ' ' . ($f->profile->last_name ?? '')) ?: $f->email,
            'email'         => $f->email,
            'chat_disabled' => (bool) $f->chat_disabled,
        ]);

        return response()->json(['success' => true, 'faculty' => $faculty]);
    }

    /** GET /admin/chats/conversations/{conversation} */
    public function show(Conversation $conversation, Request $request)
    {
        $conversation->load([
            'customer.profile',
            'agent.profile',
            'adminController.profile',
            'product' => fn ($p) => $p->withoutTechpackBlobs(),
        ]);

        $query = $conversation->messages()->with(['attachments', 'sender.profile', 'replyTo.sender.profile', 'replyTo.attachments']);

        if ($request->filled('before_id')) {
            $query->where('id', '<', (int) $request->input('before_id'));
        }

        $limit = min((int) $request->input('limit', 25), 50);
        $messages = $query->orderByDesc('id')->limit($limit + 1)->get();

        $hasMore = $messages->count() > $limit;
        $messages = $messages->take($limit)->sortBy('id')->values();

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->toAdminSummaryArray(),
            'messages'     => $messages->map->toChatArray(),
            'has_more'     => $hasMore,
        ]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/messages
     * Text + optional file attachments + optional voice note. Only the
     * admin currently holding ownership (is_admin_controlled +
     * admin_controller_id === me) may send — this is the server-side
     * half of "input disabled until Take Over".
     *
     * WHAT CHANGED vs. before:
     *   - `Request $request` → `AdminSendMessageRequest $request`. The
     *     three validation rules that used to live in an inline
     *     $request->validate([...]) call are now in
     *     App\Http\Requests\AdminSendMessageRequest, validated
     *     automatically before this method body runs. Same rules,
     *     same error responses — just relocated for a cleaner controller.
     *   - Everything else, including the two event() calls at the bottom,
     *     is untouched. Those events (ChatMessageSent, ConversationUpdated)
     *     are the SAME classes used by the customer/faculty chat, so they
     *     already ride on the Redis queue setup you did earlier — as long
     *     as those two event classes implement ShouldBroadcast (not
     *     ShouldBroadcastNow) and `php artisan queue:work redis` is
     *     running, this endpoint's HTTP response returns immediately
     *     without waiting on the broadcast round trip. No separate Redis
     *     configuration is needed just for the admin panel.
     */
    public function sendMessage(AdminSendMessageRequest $request, Conversation $conversation)
    {
        if (!$conversation->isControlledByAdmin(Auth::id())) {
            return response()->json([
                'success' => false,
                'message' => 'Take over this conversation before replying.',
            ], 403);
        }

        $data = $request->validated();

        if (empty($data['body']) && !$request->hasFile('files')) {
            return response()->json(['success' => false, 'message' => 'Message cannot be empty.'], 422);
        }

        $message = $conversation->messages()->create([
            'sender_id'   => Auth::id(),
            'sender_type' => 'admin',
            'body'        => $data['body'] ?? null,
            'type'        => $request->hasFile('files') ? 'attachment' : 'text',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $this->storeAttachment($message, $file, $request->input('voice_duration'));
            }
        }

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => now(),
        ]);

        try {
            event(new ChatMessageSent($message));
            event(new ConversationUpdated($conversation->user_id, $conversation->id));
        } catch (\Throwable $e) {
            \Log::warning('Broadcast failed on AdminChatController::sendMessage: '.$e->getMessage());
        }

        return response()->json(['success' => true, 'message' => $message->fresh(['attachments'])->toChatArray()]);
    }

    private function storeAttachment(Message $message, $file, $voiceDuration = null): void
    {
        $mime = $file->getMimeType();
        $isVoice = $voiceDuration !== null || str_starts_with($mime, 'audio/');
        $isImage = str_starts_with($mime, 'image/');
        $isPdf   = $mime === 'application/pdf';

        $kind = $isVoice ? 'voice' : ($isImage ? 'image' : ($isPdf ? 'pdf' : 'file'));

        $path = Uploads::store($file, 'chat-attachments/' . $message->conversation_id);

        [$width, $height] = [null, null];
        if ($isImage) {
            try {
                $size = getimagesize($file->getRealPath());
                $width = $size[0] ?? null;
                $height = $size[1] ?? null;
            } catch (\Throwable $e) {
                // Non-fatal — dimensions are cosmetic only.
            }
        }

        MessageAttachment::create([
            'message_id'       => $message->id,
            'disk'             => Uploads::disk(),
            'path'             => $path,
            'original_name'    => $isVoice ? ('voice-message.' . $file->getClientOriginalExtension()) : $file->getClientOriginalName(),
            'mime_type'        => $mime,
            'size'             => $file->getSize(),
            'kind'             => $kind,
            'width'            => $width,
            'height'           => $height,
            'duration_seconds' => $isVoice ? (int) round((float) $voiceDuration) : null,
        ]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/take-over
     * Admin becomes the active handler; the assigned faculty member
     * immediately loses access (their chat.js already disables the
     * composer whenever awaiting_agent is true — see Conversation::
     * toSummaryArray, which now folds is_admin_controlled into that flag).
     */
    public function takeOver(Conversation $conversation)
    {
        if ($conversation->is_admin_controlled && $conversation->admin_controller_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Another admin is already handling this conversation.',
            ], 422);
        }

        $conversation->update([
            'is_admin_controlled' => true,
            'admin_controller_id' => Auth::id(),
        ]);

        $message = $conversation->messages()->create([
            'sender_id'   => Auth::id(),
            'sender_type' => 'system',
            'body'        => 'An administrator has taken over this conversation.',
            'type'        => 'text',
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        event(new ConversationAssigned($conversation));
        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json(['success' => true, 'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray()]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/cut
     * Immediately and exclusively hands the conversation to the admin,
     * cutting the currently assigned faculty member off from sending or
     * receiving further messages here. Unlike release(), this does NOT
     * unassign the faculty member (agent_id is untouched) — it just locks
     * them out. The lock only lifts when the admin calls transfer() (which
     * already clears is_admin_controlled and can reassign to any faculty,
     * including the same one).
     */
    public function cut(Conversation $conversation)
    {
        if ($conversation->is_admin_controlled && $conversation->admin_controller_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Another admin is already handling this conversation.',
            ], 422);
        }

        $conversation->update([
            'is_admin_controlled' => true,
            'admin_controller_id' => Auth::id(),
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        $message = $conversation->messages()->create([
            'sender_id'   => Auth::id(),
            'sender_type' => 'system',
            'body'        => 'This conversation has been closed by admin. The faculty member can no longer send or receive messages here until it is transferred back to them.',
            'type'        => 'text',
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        event(new ConversationAssigned($conversation));
        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray(),
        ]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/reopen
     * Reopens a closed conversation and restores admin control.
     */
    /**
     * POST /admin/chats/conversations/{conversation}/read
     *
     * Marks everything in the conversation as read for the acting admin, which
     * is what clears the sidebar badge. Mirrors ChatController::markRead().
     */
    public function markRead(Conversation $conversation)
    {
        $lastMessageId = Message::where('conversation_id', $conversation->id)->max('id');

        if (!$lastMessageId) {
            return response()->json(['success' => true]);
        }

        ConversationRead::updateOrCreate(
            ['conversation_id' => $conversation->id, 'user_id' => Auth::id()],
            ['last_read_message_id' => $lastMessageId, 'read_at' => now()]
        );

        return response()->json(['success' => true]);
    }

    public function reopen(Conversation $conversation)
    {
        $user = Auth::user();

        $allowed = $conversation->user_id === $user->id
            || ($conversation->is_admin_controlled && $conversation->admin_controller_id === $user->id);
        abort_unless($allowed, 403);

        if ($conversation->status !== 'closed') {
            return response()->json(['success' => false, 'message' => 'Conversation is not closed.'], 422);
        }

        $conversation->update([
            'status' => 'open',
            'closed_at' => null,
            'is_admin_controlled' => true,
            'admin_controller_id' => $user->id,
        ]);

        $message = $conversation->messages()->create([
            'sender_id'   => $user->id,
            'sender_type' => 'system',
            'body'        => 'This conversation was reopened by an administrator.',
            'type'        => 'text',
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        // ConversationAssigned is what makes the customer's browser re-render
        // the chat header, and renderChatHeader() is what shows or hides the
        // composer (inputBar.style.display = isOpen ? 'flex' : 'none').
        //
        // cut() closes the conversation and fires this, so the composer
        // correctly disappears live. reopen() used to fire only
        // ConversationUpdated, whose listener just refreshes the conversation
        // LIST - so the conversation reopened but the customer's text box
        // stayed hidden until they reloaded the page. takeOver(), cut() and
        // transfer() all broadcast both events; reopen() was the odd one out.
        event(new ConversationAssigned($conversation));
        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json([
            'success' => true,
            'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray(),
        ]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/release ("Close Conversation")
     * Releases admin ownership and drops the conversation back into the
     * unassigned pool so any faculty member can claim it again.
     */
    public function release(Conversation $conversation)
    {
        if (!$conversation->isControlledByAdmin(Auth::id())) {
            return response()->json(['success' => false, 'message' => 'You are not currently handling this conversation.'], 422);
        }

        $conversation->update([
            'is_admin_controlled' => false,
            'admin_controller_id' => null,
            'agent_id'             => null,
        ]);

        $message = $conversation->messages()->create([
            'sender_id'   => Auth::id(),
            'sender_type' => 'system',
            'body'        => 'The administrator released this conversation. It is now available for a faculty member to pick up.',
            'type'        => 'text',
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json(['success' => true, 'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray()]);
    }

    /**
     * POST /admin/chats/conversations/{conversation}/transfer
     * Body: { to_faculty_id: int }
     * Handing to a new faculty member always clears any admin lock.
     */
    public function transfer(Request $request, Conversation $conversation)
    {
        $data = $request->validate([
            'to_faculty_id' => 'required|exists:users,id',
        ]);

        $newFaculty = User::withRole('faculty')->findOrFail($data['to_faculty_id']);

        if ($newFaculty->chat_disabled) {
            return response()->json([
                'success' => false,
                'message' => 'That faculty member currently has chat access disabled.',
            ], 422);
        }

        $conversation->update([
            'agent_id'             => $newFaculty->id,
            'transferred_by'       => Auth::id(),
            'transferred_at'       => now(),
            'is_admin_controlled'  => false,
            'admin_controller_id'  => null,
        ]);

        $message = $conversation->messages()->create([
            'sender_id'   => Auth::id(),
            'sender_type' => 'system',
            'body'        => 'This conversation was transferred by an administrator.',
            'type'        => 'text',
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'last_message_at' => $message->created_at,
        ]);

        event(new ConversationAssigned($conversation));
        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json(['success' => true, 'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray()]);
    }

    /**
     * POST /admin/chats/start-with-customer
     * Body: { user_id: int, product_id?: int }
     * Admin-initiated conversation — used by the Users tab's chat icon.
     * Reuses an existing open conversation with that customer (+product)
     * if one exists, otherwise creates one. Either way the admin is
     * immediately given ownership so they can message right away, per
     * "Admin must also be able to initiate and reply to any user's
     * conversation directly."
     */
    public function startWithCustomer(Request $request)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
        ]);

        $customer = User::withRole('user')->findOrFail($data['user_id']);

        $conversation = Conversation::where('user_id', $customer->id)
            ->where('product_id', $data['product_id'] ?? null)
            ->where('status', 'open')
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id'    => $customer->id,
                'product_id' => $data['product_id'] ?? null,
                'status'     => 'open',
            ]);

            $message = $conversation->messages()->create([
                'sender_id'   => Auth::id(),
                'sender_type' => 'system',
                'body'        => 'An administrator started this conversation.',
                'type'        => 'text',
            ]);

            $conversation->update([
                'last_message_id' => $message->id,
                'last_message_at' => $message->created_at,
            ]);
        }

        $conversation->update([
            'is_admin_controlled' => true,
            'admin_controller_id' => Auth::id(),
        ]);

        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray(),
        ]);
    }

    /**
     * POST /admin/chats/start-with-faculty
     * Body: { faculty_id: int }
     * Admin-initiated DIRECT conversation with a faculty member (not tied
     * to a customer or product) — e.g. internal coordination, or replying
     * to a faculty member as themself rather than as a customer's agent.
     * Reuses an existing open direct thread with that faculty member if one
     * exists, otherwise creates one. Admin gets ownership immediately, same
     * as startWithCustomer, so Cut/Transfer behave identically here.
     */
    public function startWithFaculty(Request $request)
    {
        $data = $request->validate([
            'faculty_id' => 'required|exists:users,id',
        ]);

        $faculty = User::withRole('faculty')->findOrFail($data['faculty_id']);

        $conversation = Conversation::where('user_id', $faculty->id)
            ->whereNull('product_id')
            ->where('status', 'open')
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user_id'    => $faculty->id,
                'product_id' => null,
                'status'     => 'open',
            ]);

            $message = $conversation->messages()->create([
                'sender_id'   => Auth::id(),
                'sender_type' => 'system',
                'body'        => 'An administrator started a direct conversation with you.',
                'type'        => 'text',
            ]);

            $conversation->update([
                'last_message_id' => $message->id,
                'last_message_at' => $message->created_at,
            ]);
        }

        $conversation->update([
            'is_admin_controlled' => true,
            'admin_controller_id' => Auth::id(),
        ]);

        event(new ConversationUpdated($conversation->user_id, $conversation->id));

        return response()->json([
            'success'      => true,
            'conversation' => $conversation->fresh(['customer.profile', 'agent.profile', 'adminController.profile', 'product'])->toAdminSummaryArray(),
        ]);
    }

    /** POST /admin/chats/faculty/{user}/disable — locks the faculty member out of chat until re-enabled. */
    public function disableFaculty(User $user)
    {
        abort_unless($user->isFaculty(), 404);

        $user->update(['chat_disabled' => true, 'chat_disabled_at' => now()]);

        return response()->json(['success' => true, 'chat_disabled' => true]);
    }

    /** POST /admin/chats/faculty/{user}/enable */
    public function enableFaculty(User $user)
    {
        abort_unless($user->isFaculty(), 404);

        $user->update(['chat_disabled' => false, 'chat_disabled_at' => null]);

        return response()->json(['success' => true, 'chat_disabled' => false]);
    }

    /**
 * DELETE /admin/chats/conversations/{conversation}
 * Permanently deletes a conversation and all its messages/attachments.
 * Admin-only — no ownership check, unlike cut()/transfer().
 */
public function destroy(Conversation $conversation)
{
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

}