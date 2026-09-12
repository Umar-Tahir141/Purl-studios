<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the "send a chat message" payload (text / files / voice / reply).
 *
 * Why this exists: previously ChatController::sendMessage() did
 * `$request->validate([...])` inline. That's not wrong, but pulling the
 * rules into a FormRequest:
 *   - keeps the controller method focused on business logic, not validation
 *   - lets Laravel run validation automatically (before the controller body
 *     even executes) and auto-return a 422 with errors on failure
 *   - makes the rules reusable/testable on their own
 *
 * NOTE: this does NOT do the "is this user allowed in this conversation"
 * check — that stays in the controller via authorizeParticipant(), because
 * it needs the route-bound $conversation model, which FormRequest authorize()
 * can also access via $this->route('conversation') if you want to move it
 * here later. Left in the controller for now so we don't change behavior.
 */
class SendMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Real authorization happens in the controller (authorizeParticipant).
        return true;
    }

    public function rules(): array
    {
        return [
            'body'           => 'nullable|string|max:5000',
            'files.*'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,webm,ogg,mp3,m4a,wav|max:10240',
            'reply_to_id'    => 'nullable|integer|exists:messages,id',
            'voice_duration' => 'nullable|integer|min:0|max:600',
        ];
    }
}