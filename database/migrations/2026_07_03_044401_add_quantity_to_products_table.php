<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds products.quantity (order quantity entered on the product intake form).
 *
 * This file previously contained a stray copy of the App\Models\Quotation
 * model instead of a migration, so the column it is named for was never
 * created on a fresh database — while Product::$fillable, ProductController
 * ("quantity" => required|integer|min:50) and TechPackController all read and
 * write it. The real model lives at app/Models/Quotation.php and is unaffected.
 *
 * Guarded with hasColumn so databases where the column was added by hand
 * migrate cleanly instead of failing on a duplicate column.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'quantity')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            // Nullable: rows created before this column existed have no value,
            // and the tech pack builder falls back to 50 when it is empty.
            $table->unsignedInteger('quantity')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('products', 'quantity')) {
            return;
        }

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });
    }
};
