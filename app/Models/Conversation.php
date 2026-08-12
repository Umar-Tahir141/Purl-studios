<?php

namespace App\Models;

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

    public function unreadCountFor(User $user): int
    {
        $read = $this->reads()->where('user_id', $user->id)->first();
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
            'unread_count_total'    => $this->messages()->count(),
            'last_message_preview'  => $preview,
            'last_message_at'       => optional($this->last_message_at)->diffForHumans(),
            'last_message_at_iso'   => optional($this->last_message_at)->toIso8601String(),
            'created_at'            => $this->created_at->format('M d, Y h:i A'),
        ];
    }
}