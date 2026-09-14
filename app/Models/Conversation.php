<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'user_id', 'agent_id', 'product_id', 'subject', 'status',
        'last_message_id', 'last_message_at', 'closed_at',
        'transferred_by', 'transferred_at',
        'is_admin_controlled', 'admin_controller_id',
    ];

    protected $casts = [
        'last_message_at'     => 'datetime',
        'closed_at'           => 'datetime',
        'transferred_at'      => 'datetime',
        'is_admin_controlled' => 'boolean',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }

    public function adminController(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_controller_id');
    }

    /** True once an admin has taken direct ownership via "Take Over Chat". */
    public function isAdminControlled(): bool
    {
        return (bool) $this->is_admin_controlled;
    }

    /** True only for the specific admin currently holding ownership. */
    public function isControlledByAdmin(int $adminUserId): bool
    {
        return $this->is_admin_controlled && $this->admin_controller_id === $adminUserId;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function lastMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_message_id');
    }

    public function reads(): HasMany
    {
        return $this->hasMany(ConversationRead::class);
    }

    /**
     * Pre-computes what unreadCountFor() would return, as a correlated
     * subquery on the parent SELECT. Chat lists used to call unreadCountFor()
     * once per row (2 queries each) — with this scope applied the whole list
     * costs zero extra queries and the number is identical.
     *
     * The COALESCE(..., 0) mirrors the original behaviour: with no read row,
     * or a NULL last_read_message_id, every message from another sender counts.
     */
    public function scopeWithUnreadCountFor(Builder $query, User $user): Builder
    {
        // selectRaw() would otherwise REPLACE the implicit "conversations.*".
        if (empty($query->getQuery()->columns)) {
            $query->select($this->getTable() . '.*');
        }

        return $query->selectRaw(
            '(select count(*) from messages'
            . ' where messages.conversation_id = conversations.id'
            . ' and messages.sender_id <> ?'
            . ' and messages.id > coalesce((select last_read_message_id from conversation_reads'
            . ' where conversation_reads.conversation_id = conversations.id'
            . ' and conversation_reads.user_id = ?), 0)) as unread_for_viewer_count',
            [$user->id, $user->id]
        );
    }

    /**
     * Restricts to conversations that have at least one unread message for the
     * given user. Same predicate as scopeWithUnreadCountFor() > 0, but as an
     * EXISTS so the database can stop at the first hit.
     */
    public function scopeHavingUnreadFor(Builder $query, User $user): Builder
    {
        return $query->whereRaw(
            'exists (select 1 from messages'
            . ' where messages.conversation_id = conversations.id'
            . ' and messages.sender_id <> ?'
            . ' and messages.id > coalesce((select last_read_message_id from conversation_reads'
            . ' where conversation_reads.conversation_id = conversations.id'
            . ' and conversation_reads.user_id = ?), 0))',
            [$user->id, $user->id]
        );
    }

    public function unreadCountFor(User $user): int
    {
        // Populated by scopeWithUnreadCountFor() — avoids the per-row queries.
        if (isset($this->attributes['unread_for_viewer_count'])) {
            return (int) $this->attributes['unread_for_viewer_count'];
        }

        $read = $this->relationLoaded('reads')
            ? $this->reads->firstWhere('user_id', $user->id)
            : $this->reads()->where('user_id', $user->id)->first();

        $query = $this->messages()->where('sender_id', '!=', $user->id);

        if ($read?->last_read_message_id) {
            $query->where('id', '>', $read->last_read_message_id);
        }

        return $query->count();
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    public function toSummaryArray(User $viewer): array
{
    $isFacultyViewer = optional($viewer->role)->name === 'faculty';
    $isCustomerViewer = optional($viewer->role)->name === 'user';

    $customerName = trim(
        ($this->customer->profile->first_name ?? '') . ' ' . ($this->customer->profile->last_name ?? '')
    ) ?: ($this->customer->email ?? 'Customer');

    $lastMsg = $this->lastMessage;
    $preview = $lastMsg
        ? ($lastMsg->type === 'attachment' ? '📎 Attachment' : \Illuminate\Support\Str::limit($lastMsg->body ?? '', 60))
        : null;

    $product = null;
    if ($this->product) {
        $product = [
            'id'           => $this->product->id,
            'name'         => $this->product->name,
            'status_label' => $this->product->status_label,
            'image_url'    => ($this->product->source_type === 'upload' && $this->product->isImage())
                ? $this->product->fileUrl()
                : null,
        ];
    }

    // ── FIX: Faculty sees "Admin" when admin is controlling the chat ──
    if ($isFacultyViewer && $this->is_admin_controlled) {
        $displayName     = 'Admin';
        $displayInitials = 'A';
    } elseif ($isFacultyViewer) {
        $displayName     = $customerName;
        $displayInitials = strtoupper(substr($customerName, 0, 1));
    } else {
        // Customer view
        $displayName     = 'PurlStudios Support';
        $displayInitials = 'CS';
    }

    return [
        'id'                   => $this->id,
        'subject'              => $this->subject,
        'status'               => $this->status,
        'agent_id'             => $this->agent_id,
        'awaiting_agent'       => $this->status === 'open' && (is_null($this->agent_id) || $this->is_admin_controlled),
        'admin_controlled'     => (bool) $this->is_admin_controlled,
        'product'              => $product,
        'unread_count'         => $this->unreadCountFor($viewer),
        'last_message_preview' => $preview,
        'last_message_at'      => optional($this->last_message_at)->diffForHumans(),
        'display_name'         => $displayName,
        'display_initials'     => $displayInitials,
        'customer_email'       => $isFacultyViewer ? $this->customer->email : null,
    ];
}

    /**
     * Admin sees everything, unfiltered — customer name, faculty name,
     * status, unread, timestamps. Used only in the Super Admin chat panel.
     */
    public function toAdminSummaryArray(): array
    {
        $customerName = trim(
            ($this->customer->profile->first_name ?? '') . ' ' . ($this->customer->profile->last_name ?? '')
        ) ?: ($this->customer->email ?? 'Customer');

        $agentName = $this->agent
            ? (trim(($this->agent->profile->first_name ?? '') . ' ' . ($this->agent->profile->last_name ?? '')) ?: $this->agent->email)
            : null;

        $adminControllerName = $this->adminController
            ? (trim(($this->adminController->profile->first_name ?? '') . ' ' . ($this->adminController->profile->last_name ?? '')) ?: $this->adminController->email)
            : null;

        $lastMsg = $this->lastMessage;
        $preview = $lastMsg
            ? ($lastMsg->type === 'attachment' ? '📎 Attachment' : \Illuminate\Support\Str::limit($lastMsg->body ?? '', 70))
            : 'No messages yet';

        $product = null;
        if ($this->product) {
            $product = [
                'id'        => $this->product->id,
                'name'      => $this->product->name,
                'image_url' => ($this->product->source_type === 'upload' && $this->product->isImage())
                    ? $this->product->fileUrl()
                    : null,
            ];
        }

        return [
            'id'                    => $this->id,
            'status'                => $this->status,
            // Set by AdminChatController::list()'s withCount subquery; absent
            // on the single-conversation responses, hence the fallback.
            'unread_count'          => (int) ($this->unread_count ?? 0),
            'customer_id'           => $this->user_id,
            'customer_name'         => $customerName,
            'customer_email'        => $this->customer->email ?? '—',
            'customer_initials'     => strtoupper(substr($customerName, 0, 1)),
            'agent_id'              => $this->agent_id,
            'agent_name'            => $agentName,
            'agent_chat_disabled'   => $this->agent?->chat_disabled ?? false,
            'awaiting_agent'        => $this->status === 'open' && is_null($this->agent_id),
            'is_admin_controlled'   => (bool) $this->is_admin_controlled,
            'admin_controller_id'   => $this->admin_controller_id,
            'admin_controller_name' => $adminControllerName,
            'product'               => $product,
            'unread_count_total'    => (int) ($this->messages_count ?? $this->messages()->count()),
            'last_message_preview'  => $preview,
            'last_message_at'       => optional($this->last_message_at)->diffForHumans(),
            'last_message_at_iso'   => optional($this->last_message_at)->toIso8601String(),
            'created_at'            => $this->created_at->format('M d, Y h:i A'),
        ];
    }
}