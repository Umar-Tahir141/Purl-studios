<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
];

    protected $casts = [
        'used_before' => 'boolean',
    ];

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
