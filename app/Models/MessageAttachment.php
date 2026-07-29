<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MessageAttachment extends Model
{
    protected $fillable = [
        'message_id', 'disk', 'path', 'original_name', 'mime_type', 'size', 'kind', 'width', 'height',
        'duration_seconds',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    /**
     * Stream route is more reliable for audio because it forces
     * the correct Content-Type and supports HTTP Range requests.
     */
    public function streamUrl(): string
    {
        return route('chat.attachment.stream', $this);
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }

    public function isPdf(): bool
    {
        return $this->kind === 'pdf';
    }

    public function isVoice(): bool
    {
        return $this->kind === 'voice';
    }

    public function humanSize(): string
    {
        return number_format($this->size / 1024, 1) . ' KB';
    }
}