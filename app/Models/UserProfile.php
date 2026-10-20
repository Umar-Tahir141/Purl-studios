<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Support\Uploads;

class UserProfile extends Model
{
   protected $fillable = [
    'user_id',
    'first_name',
    'last_name',
    'brand_name',
    'situation',
    'production_volume',
    'design_familiarity',
    'used_before',
    'avatar_url',
    'phone',
    'address',
    'password_changed_at',
    'billing_pin_hash',
    'billing_pin_set_at',
];

    // Never let this leak out through ->toArray() / ->toJson() if the
    // profile model is ever serialized to the frontend.
    protected $hidden = [
        'billing_pin_hash',
    ];

    protected $casts = [
        'used_before'         => 'boolean',
        'password_changed_at' => 'datetime',
        'billing_pin_set_at'  => 'datetime',
    ];

    /**
     * Single source of truth for the user's avatar URL — used by the sidebar,
     * the topbar and the Settings panel so the logic is not duplicated.
     * Returns null when no photo has been uploaded, so callers fall back to
     * their existing initials markup.
     *
     * `avatar_url` holds either a disk-relative path from an upload
     * ("avatars/xyz.jpg") or an absolute URL when the account came from Google.
     */
    public function avatarSrc(): ?string
    {
        $value = trim((string) ($this->avatar_url ?? ''));

        if ($value === '') {
            return null;
        }

        if (preg_match('#^(https?:)?//#i', $value) === 1) {
            return $value;
        }

        return Uploads::url($value);
    }

    /**
     * Whether a Billing PIN has been set for this account.
     */
    public function hasBillingPin(): bool
    {
        return !empty($this->billing_pin_hash);
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Full name accessor — use as $profile->full_name in Blade.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Initials accessor — useful for avatar placeholders.
     * $profile->initials  →  "JD"
     */
    public function getInitialsAttribute(): string
    {
        $first = mb_substr($this->first_name ?? '', 0, 1);
        $last  = mb_substr($this->last_name  ?? '', 0, 1);
        return strtoupper("{$first}{$last}");
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'ilike', "%{$term}%")   // ilike = case-insensitive in PG
              ->orWhere('last_name',  'ilike', "%{$term}%")
              ->orWhere('brand_name', 'ilike', "%{$term}%");
        });
    }
}
