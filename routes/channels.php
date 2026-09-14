<?php
// routes/channels.php

use App\Models\Product;
use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('conversation.{id}', function ($user, $id) {
    $conversation = Conversation::find($id);
    if (!$conversation) return false;

    $role = optional($user->role)->name;
    $isFaculty = $role === 'faculty';

    // Admins oversee every conversation from the admin chat panel, so they
    // must be able to subscribe to any of them. Without this, the panel's
    // POST /broadcasting/auth returns 403 and an admin only sees new messages
    // after reloading the page.
    $isAdmin = $role === 'admin';

    return $isAdmin
        || $conversation->user_id === $user->id
        || ($isFaculty && (is_null($conversation->agent_id) || $conversation->agent_id === $user->id));
});

Broadcast::channel('presence-conversation.{id}', function ($user, $id) {
    $conversation = Conversation::find($id);
    if (!$conversation) return null;

    $isFaculty = optional($user->role)->name === 'faculty';
    $allowed = $conversation->user_id === $user->id
        || ($isFaculty && (is_null($conversation->agent_id) || $conversation->agent_id === $user->id));

    if (!$allowed) return null;

    $name = $isFaculty
        ? 'Support agent'
        : (trim(($user->profile->first_name ?? '') . ' ' . ($user->profile->last_name ?? '')) ?: $user->email);

    return ['id' => $user->id, 'name' => $name];
});

Broadcast::channel('faculty-chat', function ($user) {
    return optional($user->role)->name === 'faculty';
});

Broadcast::channel('product.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('notifications.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// adjust the role check to however you gate faculty elsewhere
// (e.g. $user->role->name === 'faculty')
Broadcast::channel('faculty-products', function ($user) {
    return $user->role()->where('name', 'faculty')->exists();
});

Broadcast::channel('user-conversations.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});