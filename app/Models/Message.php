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
        'conversation_id', 'sender_id', 'sender_type', 'body', 'type', 'reply_to_id',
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

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    /** Small helper reused for both the message's own sender and (if present) the sender of the message it replies to. */
    private function displayNameFor(Message $m): array
    {
        $isAgent  = $m->sender_type === 'agent';
        $isSystem = $m->sender_type === 'system';

        if ($isSystem || $isAgent) {
            return ['PurlStudios Support', 'CS'];
        }

        $name = trim(
            ($m->sender->profile->first_name ?? '') . ' ' . ($m->sender->profile->last_name ?? '')
        ) ?: ($m->sender->email ?? 'Customer');

        return [$name, strtoupper(substr($name, 0, 1))];
    }

    /**
     * Always returns a complete array, whether called from a synchronous
     * controller response or from a queued broadcast event. Queued jobs
     * that implement ShouldBroadcast get serialized and rehydrated by the
     * queue worker — deeply nested relations like `replyTo.sender.profile`
     * aren't guaranteed to survive that round trip depending on the queue
     * driver, so we force-load anything missing right before reading it
     * instead of trusting whatever the caller already eager-loaded.
     */
    public function toChatArray(): array
    {
        $this->loadMissing(['attachments', 'sender.profile']);

        [$displayName, $initials] = $this->displayNameFor($this);

        $replyPreview = null;
        if ($this->reply_to_id) {
            $this->loadMissing(['replyTo.sender.profile', 'replyTo.attachments']);
            $orig = $this->replyTo;

            if ($orig) {
                [$origName] = $this->displayNameFor($orig);
                $voiceAtt = $orig->attachments->firstWhere('kind', 'voice');

                $replyPreview = [
                    'id'             => $orig->id,
                    'sender_name'    => $origName,
                    'is_voice'       => (bool) $voiceAtt,
                    'voice_duration' => $voiceAtt?->duration_seconds,
                    'body_preview'   => $voiceAtt
                        ? null
                        : \Illuminate\Support\Str::limit(
                            $orig->body ?? ($orig->attachments->isNotEmpty() ? '📎 Attachment' : ''),
                            80
                        ),
                ];
            }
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
            'reply_to'            => $replyPreview,
            'attachments'         => $this->attachments->map(fn ($a) => [
                'id'                => $a->id,
                'url'               => $a->url(),
                'stream_url'        => $a->streamUrl(),   // ← ADD THIS
                'original_name'     => $a->original_name,
                'mime_type'         => $a->mime_type,
                'kind'              => $a->kind,
                'size_human'        => $a->humanSize(),
                'width'             => $a->width,
                'height'            => $a->height,
                'duration_seconds'  => $a->duration_seconds,
            ])->values(),
            'created_at'      => $this->created_at->format('h:i A'),
            'created_at_iso'  => $this->created_at->toIso8601String(),
        ];
    }
}