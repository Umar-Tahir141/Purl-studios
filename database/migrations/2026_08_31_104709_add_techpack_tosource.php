<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds Tech Pack Builder persistence to the EXISTING `products` table.
 *
 * Design decision (per project instructions): keep everything in
 * `products` using JSONB columns rather than 7 separate tables.
 *
 * NOTE ON `source_type`: this column already exists on `products`
 * (see ProductController::storeUpload, which sets it to 'upload').
 * No schema change is needed for it — the Tech Pack Builder simply
 * uses the string value 'techpack_builder' for products created
 * through this flow. This migration does NOT touch that column.
 *
 * NOTE ON `status`: the existing `status` column (pending /
 * request_quote / quoted / sampling / production) is the QUOTE
 * PIPELINE status and is left completely untouched. Tech Pack
 * completion (incomplete -> complete) is tracked in a NEW,
 * separate column `techpack_status` so the two concepts never
 * collide. `requestQuote()` still gates on `status === 'pending'`
 * exactly as before; the Products tab must additionally check
 * `techpack_status === 'complete'` before showing "Request Quote"
 * for techpack_builder-sourced products (see docs/MANUAL_STEPS.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tech-pack completion state — independent of `status`.
            $table->string('techpack_status')->nullable()->default('incomplete')->after('source_type');

            // Array of completed step numbers, e.g. [1,2,3]. Source of
            // truth for step-locking, both frontend and backend.
            $table->jsonb('techpack_completed_steps')->nullable()->default(json_encode([]))->after('techpack_status');

            // One JSONB column per step. Whatever each step's JS module
            // returns from getData()/getPayload() is stored verbatim
            // (including any uploaded file paths referenced inside it).
            $table->jsonb('techpack_step_1_data')->nullable()->after('techpack_completed_steps');
            $table->jsonb('techpack_step_2_data')->nullable()->after('techpack_step_1_data');
            $table->jsonb('techpack_step_3_data')->nullable()->after('techpack_step_2_data');
            $table->jsonb('techpack_step_4_data')->nullable()->after('techpack_step_3_data');
            $table->jsonb('techpack_step_5_data')->nullable()->after('techpack_step_4_data');
            $table->jsonb('techpack_step_6_data')->nullable()->after('techpack_step_5_data');
            $table->jsonb('techpack_step_7_data')->nullable()->after('techpack_step_6_data');

            // Optional link back to the predeveloped fit this tech pack
            // was started from (nullable — a techpack can also be
            // started from scratch if the UI allows that elsewhere).
            $table->foreignId('predeveloped_fit_id')->nullable()->after('techpack_step_7_data')
                ->constrained('predeveloped_fits')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('predeveloped_fit_id');
            $table->dropColumn([
                'techpack_status',
                'techpack_completed_steps',
                'techpack_step_1_data',
                'techpack_step_2_data',
                'techpack_step_3_data',
                'techpack_step_4_data',
                'techpack_step_5_data',
                'techpack_step_6_data',
                'techpack_step_7_data',
            ]);
        });
    }
};