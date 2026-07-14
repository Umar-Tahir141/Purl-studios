<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sampling_status')->nullable()->after('procurement_status');
            $table->string('production_quote_status')->nullable()->after('sampling_status');
            $table->string('production_status')->nullable()->after('production_quote_status');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sampling_status', 'production_quote_status', 'production_status']);
        });
    }
};