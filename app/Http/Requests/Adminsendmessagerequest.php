<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the admin panel's "send a chat message" payload.
 *
 * Mirrors App\Http\Requests\SendMessageRequest (the customer/faculty one),
 * but kept as its own class because the rules genuinely differ here:
 *   - higher body length cap (4000 vs 5000 is close, but admin doesn't
 *     accept reply_to_id at all — the admin panel has no reply-to-message
 *     feature server-side)
 *   - voice_duration is validated as `numeric` here (matches the existing
 *     AdminChatController behavior exactly — not changed to `integer` so
 *     we don't alter validation behavior).
 */
class AdminSendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Ownership check (isControlledByAdmin) stays in the controller,
        // since it needs the route-bound $conversation model.
        return true;
    }

    public function rules(): array
    {
        return [
            'body'           => 'nullable|string|max:4000',
            'files.*'        => 'nullable|file|max:10240|mimes:png,jpg,jpeg,pdf,webm,mp3,wav,m4a,ogg',
            'voice_duration' => 'nullable|numeric|min:0',
        ];
    }
}