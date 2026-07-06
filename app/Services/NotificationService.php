<?php

namespace App\Services;

use App\Events\NotificationCreated;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    public static function notifyUser(int $userId, string $type, string $title, string $body, ?int $productId = null): Notification
    {
        $notification = Notification::create([
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'product_id' => $productId,
        ]);

        event(new NotificationCreated($notification));

        return $notification;
    }

    /**
     * Notify every faculty account (roles are stored in a separate
     * `roles` table via `role_id`, so we use the model's own scope
     * instead of querying a non-existent `role` column).
     */
    public static function notifyAllFaculty(string $type, string $title, string $body, ?int $productId = null): void
    {
        User::withRole('faculty')->active()->pluck('id')->each(function ($id) use ($type, $title, $body, $productId) {
            self::notifyUser($id, $type, $title, $body, $productId);
        });
    }
}