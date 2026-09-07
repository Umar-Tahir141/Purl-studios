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
     *
     * One grouped query instead of three COUNTs — the return shape and the
     * numbers are identical (same tab_badge match + badge_seen_at IS NULL
     * predicate as scopeUnreadBadge), and the three keys are always present
     * even when a tab has no rows.
     */
    public static function getUnreadBadgeCounts(int $userId): array
    {
        $counts = Notification::query()
            ->where('user_id', $userId)
            ->whereIn('tab_badge', ['billing', 'sampling', 'production'])
            ->whereNull('badge_seen_at')
            ->groupBy('tab_badge')
            ->selectRaw('tab_badge, count(*) as aggregate')
            ->pluck('aggregate', 'tab_badge');

        return [
            'billing'    => (int) ($counts['billing'] ?? 0),
            'sampling'   => (int) ($counts['sampling'] ?? 0),
            'production' => (int) ($counts['production'] ?? 0),
        ];
    }
}