<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'product_id',
        'tab_badge',        // ← NEW: which tab gets the badge
        'read_at',
        'badge_seen_at',    // ← NEW: when user visited the tab
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'badge_seen_at' => 'datetime',  // ← NEW
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // ── NEW: Tab badge scopes ──────────────────────────────────────────────

    /**
     * Notifications that should show a badge on a specific tab
     * (tab_badge matches AND user hasn't visited the tab yet)
     */
    public function scopeUnreadBadge($query, string $tab)
    {
        return $query->where('tab_badge', $tab)->whereNull('badge_seen_at');
    }

    /**
     * Mark all badges for a tab as seen by the user
     */
    public function markBadgeSeen(): void
    {
        $this->update(['badge_seen_at' => now()]);
    }
}