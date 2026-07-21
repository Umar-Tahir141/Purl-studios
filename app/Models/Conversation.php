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
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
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

return [
    'id'                   => $this->id,
    'subject'              => $this->subject,
    'status'               => $this->status,
    'agent_id'             => $this->agent_id,
    'awaiting_agent'       => $this->status === 'open' && is_null($this->agent_id),
    'product'              => $product,
    'unread_count'         => $this->unreadCountFor($viewer),
    'last_message_preview' => $preview,
    'last_message_at'      => optional($this->last_message_at)->diffForHumans(),
    'display_name'         => $isFacultyViewer ? $customerName : 'PurlStudios Support',
    'display_initials'     => $isFacultyViewer ? strtoupper(substr($customerName, 0, 1)) : 'CS',
    'customer_email'       => $isFacultyViewer ? $this->customer->email : null,
];

}
}