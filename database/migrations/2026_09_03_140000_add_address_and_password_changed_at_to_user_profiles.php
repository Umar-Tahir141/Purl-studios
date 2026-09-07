<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Settings → Address and Security already render `$profile->address` and
 * `$profile->password_changed_at`, but neither column has ever existed, so the
 * address box always came back empty and the "Last changed …" line never
 * showed. `avatar_url` already exists (create_user_profiles_table) and is left
 * alone. Additive only — no existing column or row is touched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('user_profiles', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('user_profiles', 'password_changed_at')) {
                $table->timestamp('password_changed_at')->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('user_profiles', 'password_changed_at')) {
                $table->dropColumn('password_changed_at');
            }
            if (Schema::hasColumn('user_profiles', 'address')) {
                $table->dropColumn('address');
            }
        });
    }
};
