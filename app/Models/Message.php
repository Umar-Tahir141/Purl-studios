<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'conversation_id', 'sender_id', 'sender_type', 'body', 'type',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class);
    }

    public function toChatArray(): array
{
    $isAgent  = $this->sender_type === 'agent';
    $isSystem = $this->sender_type === 'system';

    if ($isSystem || $isAgent) {
        $displayName = 'PurlStudios Support';
        $initials    = 'CS';
    } else {
        $name = trim(
            ($this->sender->profile->first_name ?? '') . ' ' . ($this->sender->profile->last_name ?? '')
        ) ?: ($this->sender->email ?? 'Customer');
        $displayName = $name;
        $initials    = strtoupper(substr($name, 0, 1));
    }

    return [
        'id'                  => $this->id,
        'conversation_id'     => $this->conversation_id,
        'sender_id'           => $this->sender_id,
        'sender_type'         => $this->sender_type,
        'sender_display_name' => $displayName,
        'sender_initials'     => $initials,
        'body'                => $this->body,
        'type'                => $this->type,
        'attachments'         => $this->attachments->map(fn ($a) => [
            'id'            => $a->id,
            'url'           => $a->url(),
            'original_name' => $a->original_name,
            'mime_type'     => $a->mime_type,
            'kind'          => $a->kind,
            'size_human'    => $a->humanSize(),
            'width'         => $a->width,
            'height'        => $a->height,
        ])->values(),
        'created_at'      => $this->created_at->format('h:i A'),
        'created_at_iso'  => $this->created_at->toIso8601String(),
    ];
}
}