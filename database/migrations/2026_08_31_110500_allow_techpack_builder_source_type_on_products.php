<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Widens the `products_source_type_check` CHECK constraint so the
 * Tech Pack Builder can persist products with source_type =
 * 'techpack_builder' (Product::TECHPACK_SOURCE_TYPE).
 *
 * The `products` table was created via `$table->enum('source_type',
 * ['upload', 'techpack'])`, which on PostgreSQL only permits those
 * two values. Inserting 'techpack_builder' triggered:
 *   SQLSTATE[23514] ... violates check constraint
 *   "products_source_type_check"
 *
 * This migration only adjusts the constraint. No data, columns, or
 * application logic are touched. Follows the same drop/re-add pattern
 * already used in the messages_sender_type_check migration.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Drop the old constraint first so no row insert/update races it.
        DB::statement('ALTER TABLE products DROP CONSTRAINT IF EXISTS products_source_type_check');

        // Re-add it including the Tech Pack Builder value.
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_source_type_check CHECK (source_type IN ('upload', 'techpack', 'techpack_builder'))");
    }

    public function down(): void
    {
        // Restore the original two-value constraint.
        DB::statement('ALTER TABLE products DROP CONSTRAINT IF EXISTS products_source_type_check');
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_source_type_check CHECK (source_type IN ('upload', 'techpack'))");
    }
};
