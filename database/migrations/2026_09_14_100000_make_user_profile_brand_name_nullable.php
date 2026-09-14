<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Allow user_profiles.brand_name to be NULL.
 *
 * create_user_profiles_table defined brand_name as NOT NULL because the table
 * was designed around customer signup, where a brand name is collected in the
 * onboarding wizard. Staff accounts have no brand:
 *
 *   - AdminUserController::storeFaculty() creates a profile with only
 *     user_id, first_name and last_name, so every attempt to add a faculty
 *     member failed with SQLSTATE[23502] not-null violation and returned a
 *     500 with no user created.
 *   - Administrators are in the same position.
 *
 * Making the column nullable models reality rather than forcing a placeholder
 * brand onto staff rows. Existing customer rows are untouched, and widening a
 * constraint is backwards compatible - nothing that reads brand_name breaks,
 * it simply receives null for staff.
 *
 * Raw SQL because ->change() needs doctrine/dbal, which this project does not
 * require; the other constraint migrations here use the same approach.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE user_profiles ALTER COLUMN brand_name DROP NOT NULL');
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        // Only safe to restore NOT NULL if no row actually holds a null.
        $nulls = DB::table('user_profiles')->whereNull('brand_name')->count();

        if ($nulls > 0) {
            return;
        }

        DB::statement('ALTER TABLE user_profiles ALTER COLUMN brand_name SET NOT NULL');
    }
};
