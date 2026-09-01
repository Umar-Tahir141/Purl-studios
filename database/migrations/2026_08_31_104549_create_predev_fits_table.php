<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per predeveloped/predefined fit. Each of the 7 Tech Pack
 * steps is stored as a single JSONB column on that row (per project
 * instructions — fast/simple, no extra relational tables). Filename
 * timestamp is earlier than the products-alter migration because
 * that migration adds a foreign key to this table.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predeveloped_fits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();   // e.g. "Topwear" / "Bottomwear"
            $table->string('product_type')->nullable(); // e.g. "T-Shirt", "Hoodie" — matches PRODUCT_VARIANTS keys in techpeck.js
            $table->string('variant_key')->nullable();  // e.g. "regularfit" — matches MEASUREMENT_SETS / CONSTRUCTION_DATA keys

            $table->jsonb('step_1_data')->nullable();
            $table->jsonb('step_2_data')->nullable();
            $table->jsonb('step_3_data')->nullable();
            $table->jsonb('step_4_data')->nullable();
            $table->jsonb('step_5_data')->nullable();
            $table->jsonb('step_6_data')->nullable();
            $table->jsonb('step_7_data')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predeveloped_fits');
    }
};