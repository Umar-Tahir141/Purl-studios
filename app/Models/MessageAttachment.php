<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MessageAttachment extends Model
{
    protected $fillable = [
        'message_id', 'disk', 'path', 'original_name', 'mime_type', 'size', 'kind', 'width', 'height',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function url(): string
    {
        return \Storage::disk($this->disk)->url($this->path);
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }

    public function isPdf(): bool
    {
        return $this->kind === 'pdf';
    }

    public function humanSize(): string
    {
        return number_format($this->size / 1024, 1) . ' KB';
    }
}