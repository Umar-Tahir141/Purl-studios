<?php

namespace App\Services;

use App\Events\NotificationCreated;
use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Notify a specific user.
     *
     * @param int         $userId   Target user
     * @param string      $type     Notification type slug
     * @param string      $title    Short title
     * @param string      $body     Message body
     * @param int|null    $productId Related product (optional)
     * @param string|null $tabBadge  Which tab gets a red dot: 'billing'|'sampling'|'production' (optional) ← NEW
     */
    public static function notifyUser(
        int $userId,
        string $type,
        string $title,
        string $body,
        ?int $productId = null,
        ?string $tabBadge = null          // ← NEW parameter
    ): Notification {
        $notification = Notification::create([
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'product_id' => $productId,
            'tab_badge'  => $tabBadge,      // ← NEW
        ]);

        event(new NotificationCreated($notification, $userId));  // ← pass userId for badge counts

        return $notification;
    }

    /**
     * Notify every faculty account.
     */
    public static function notifyAllFaculty(
        string $type,
        string $title,
        string $body,
        ?int $productId = null,
        ?string $tabBadge = null          // ← NEW parameter
    ): void {
        User::withRole('faculty')->active()->pluck('id')->each(
            function ($id) use ($type, $title, $body, $productId, $tabBadge) {
                self::notifyUser($id, $type, $title, $body, $productId, $tabBadge);
            }
        );
    }

    // ── NEW: Tab badge helpers ───────────────────────────────────────────

    /**
     * Mark all badges for a specific tab as seen.
     */
    public static function markTabBadgesSeen(int $userId, string $tab): int
    {
        return Notification::where('user_id', $userId)
            ->where('tab_badge', $tab)
            ->whereNull('badge_seen_at')
            ->update(['badge_seen_at' => now()]);
    }

    /**
     * Get unread badge counts for each tab.
     */
    public static function getUnreadBadgeCounts(int $userId): array
    {
        return [
            'billing'    => Notification::where('user_id', $userId)->unreadBadge('billing')->count(),
            'sampling'   => Notification::where('user_id', $userId)->unreadBadge('sampling')->count(),
            'production' => Notification::where('user_id', $userId)->unreadBadge('production')->count(),
        ];
    }
}