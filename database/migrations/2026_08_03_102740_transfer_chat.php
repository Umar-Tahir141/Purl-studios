<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Audit trail: who last transferred this conversation, and when.
            $table->foreignId('transferred_by')->nullable()->after('agent_id')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('transferred_at')->nullable()->after('transferred_by');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transferred_by');
            $table->dropColumn('transferred_at');
        });
    }
};