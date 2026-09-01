<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores the Tech Pack Builder INTAKE FORM snapshot (the form shown
 * before Step 1) so that "Continue" / "Edit" can fully rebuild the
 * builder header.
 *
 * Without this, re-opening an unfinished product had no way to know
 * WHICH fit/variant was chosen, so:
 *   - the front/back images at the top of the builder stayed blank,
 *   - the Embellishment step had no garment image to place artwork on,
 *   - the Construction step had no garment image,
 *   - the sleeve images could not be resolved.
 *
 * product_type / name / gender / quantity / description already live in
 * their own columns; this column additionally keeps `variant` (key,
 * name, frontImg, backImg) and `product_category`, which have nowhere
 * else to live. One JSONB column keeps this additive and reversible.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->jsonb('techpack_intake')->nullable()->after('techpack_front_image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('techpack_intake');
        });
    }
};
