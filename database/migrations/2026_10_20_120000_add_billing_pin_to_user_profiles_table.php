<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds the billing PIN columns to user_profiles.
     * billing_pin_hash stays NULL until the owner sets a PIN — the Billing
     * tab is only gated once this is non-null (see CheckBillingPinUnlock).
     */
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('billing_pin_hash', 255)->nullable()->after('password_changed_at');
            $table->timestamp('billing_pin_set_at')->nullable()->after('billing_pin_hash');
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['billing_pin_hash', 'billing_pin_set_at']);
        });
    }
};
