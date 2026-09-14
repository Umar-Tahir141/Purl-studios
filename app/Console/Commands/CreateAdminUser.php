<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Creates or updates an administrator account.
 *
 * Written as a command rather than a raw SQL insert because a hand-inserted
 * row cannot log in:
 *   - User has no 'hashed' cast (hashing is explicit in the controllers), so a
 *     plaintext password column silently fails every login attempt.
 *   - LoginController rejects accounts where is_confirmed or is_active is false.
 *   - EnsureUserHasRole reads $user->role->name, so role_id must resolve to the
 *     'admin' row rather than being guessed.
 *   - user_profiles.first_name / last_name / brand_name are NOT NULL, so a user
 *     without a profile breaks any screen that reads it.
 *
 * Idempotent: running it again updates the password and re-affirms the role
 * instead of failing on the unique email.
 *
 *   php artisan purlstudios:create-admin admin@purlstudios.com
 *   php artisan purlstudios:create-admin admin@purlstudios.com --password=secret
 */
class CreateAdminUser extends Command
{
    protected $signature = 'purlstudios:create-admin
                            {email : Email address for the administrator}
                            {--password= : Password (prompted securely if omitted)}
                            {--first=Site : First name for the profile}
                            {--last=Administrator : Last name for the profile}
                            {--brand=PurlStudios : Brand name for the profile}';

    protected $description = 'Create or update an administrator account';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error("\"{$email}\" is not a valid email address.");
            return self::FAILURE;
        }

        $password = $this->option('password') ?: $this->secret('Password for ' . $email);

        if (strlen((string) $password) < 12) {
            $this->error('Password must be at least 12 characters.');
            return self::FAILURE;
        }

        $adminRole = Role::where('name', 'admin')->first();

        if (!$adminRole) {
            $this->error('No role named "admin" exists. Has create_roles_table run?');
            return self::FAILURE;
        }

        $existing = User::where('email', $email)->exists();

        DB::transaction(function () use ($email, $password, $adminRole) {
            $user = User::firstOrNew(['email' => $email]);

            $user->password = Hash::make($password);
            $user->role_id = $adminRole->id;
            $user->is_active = true;
            $user->is_confirmed = true;          // LoginController blocks unconfirmed accounts
            $user->email_verified_at = $user->email_verified_at ?: now();
            $user->save();

            // user_profiles.first_name/last_name/brand_name are NOT NULL.
            UserProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'first_name' => $this->option('first'),
                    'last_name' => $this->option('last'),
                    'brand_name' => $this->option('brand'),
                ]
            );
        });

        $this->info(sprintf(
            '%s administrator: %s (role: admin)',
            $existing ? 'Updated' : 'Created',
            $email
        ));

        return self::SUCCESS;
    }
}
