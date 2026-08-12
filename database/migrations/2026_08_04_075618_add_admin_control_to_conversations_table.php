<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'is_admin_controlled')) {
                $table->boolean('is_admin_controlled')->default(false)->after('agent_id');
            }
            if (!Schema::hasColumn('conversations', 'admin_controller_id')) {
                $table->foreignId('admin_controller_id')
                    ->nullable()
                    ->after('is_admin_controlled')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'admin_controller_id')) {
                $table->dropConstrainedForeignId('admin_controller_id');
            }
            if (Schema::hasColumn('conversations', 'is_admin_controlled')) {
                $table->dropColumn('is_admin_controlled');
            }
        });
    }
};