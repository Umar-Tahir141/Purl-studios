<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Quick static lookup — Role::findByName('admin')
     * Caches the result for the request lifetime using Laravel's remember().
     */
    public static function findByName(string $name): ?self
    {
        return static::where('name', $name)->first();
    }

    /**
     * Get the id for a given role name.
     * Useful in seeders: User::create(['role_id' => Role::idFor('admin')])
     */
    public static function idFor(string $name): int
    {
        return static::where('name', $name)->value('id');
    }
}
