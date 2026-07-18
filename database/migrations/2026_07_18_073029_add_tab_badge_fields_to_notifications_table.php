<?php
// database/migrations/xxxx_add_tab_badge_fields_to_notifications_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Track which tab this notification should badge
            $table->string('tab_badge')->nullable()->after('product_id');
            // e.g. 'billing', 'sampling', 'production'
            
            // Track if the badge has been "seen" (user visited the tab)
            $table->timestamp('badge_seen_at')->nullable()->after('read_at');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['tab_badge', 'badge_seen_at']);
        });
    }
};