<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('reply_to_id')->nullable()->after('conversation_id')
                ->constrained('messages')->nullOnDelete();
        });

        Schema::table('message_attachments', function (Blueprint $table) {
            // 'voice' joins your existing 'image' | 'pdf' | 'file' kinds
            $table->unsignedInteger('duration_seconds')->nullable()->after('height');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reply_to_id');
        });
        Schema::table('message_attachments', function (Blueprint $table) {
            $table->dropColumn('duration_seconds');
        });
    }
};