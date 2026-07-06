<?php
// routes/channels.php

use App\Models\Product;
use Illuminate\Support\Facades\Broadcast;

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