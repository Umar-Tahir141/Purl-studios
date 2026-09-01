<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores the front image of the fit/variant chosen in the Tech Pack
 * Builder intake form (the screen before Step 1). This lets the
 * product card show the actual garment front image as its thumbnail
 * instead of the generic "Tech Pack" icon.
 *
 * Nullable: existing tech pack products created before this change
 * simply fall back to the icon. Only touches this one column.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('techpack_front_image')->nullable()->after('techpack_status');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('techpack_front_image');
        });
    }
};
