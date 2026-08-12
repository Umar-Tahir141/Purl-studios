<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'email',
        'password',
        'role_id',
        'is_active',
        'is_confirmed',
        'last_login_at',
        'last_login_ip',
        // ── NEW: admin-controlled chat lock for faculty ──
        'chat_disabled',
        'chat_disabled_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
        'is_confirmed'      => 'boolean',
        // ── NEW ──
        'chat_disabled'     => 'boolean',
        'chat_disabled_at'  => 'datetime',
    ];

    // NO password mutator here — hashing is done explicitly in controllers
    // using Hash::make() to avoid double-hashing

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function oauthProviders()
    {
        return $this->hasMany(OauthProvider::class);
    }

    public function emailOtp()
    {
        return $this->hasOne(EmailOtp::class);
    }

    // -------------------------------------------------------------------------
    // Role helpers
    // -------------------------------------------------------------------------

    public function isAdmin(): bool
    {
        return $this->role && $this->role->name === 'admin';
    }

    public function isFaculty(): bool
    {
        return $this->role && $this->role->name === 'faculty';
    }

    public function isManufacturer(): bool
    {
        return $this->role && $this->role->name === 'manufacturer';
    }

    public function isUser(): bool
    {
        return $this->role && $this->role->name === 'user';
    }

    public function hasRole(string $role): bool
    {
        return $this->role && $this->role->name === $role;
    }

    public function isStaff(): bool
    {
        return $this->role && in_array($this->role->name, ['admin', 'faculty'], true);
    }

    // -------------------------------------------------------------------------
    // Scopes
    // -------------------------------------------------------------------------

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithRole($query, string $role)
    {
        return $query->whereHas('role', fn ($q) => $q->where('name', $role));
    }

    // -------------------------------------------------------------------------
    // LIVE CHAT RELATIONSHIPS
    // -------------------------------------------------------------------------

    public function conversationsAsCustomer()
    {
        return $this->hasMany(Conversation::class, 'user_id');
    }

    public function conversationsAsAgent()
    {
        return $this->hasMany(Conversation::class, 'agent_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'user_id');
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->gt(now()->subMinutes(2));
    }

    /**
     * True when a Super Admin has locked this faculty member out of chat.
     * Meaningless for non-faculty roles but harmless to check regardless.
     */
    public function isChatDisabled(): bool
    {
        return (bool) $this->chat_disabled;
    }
}