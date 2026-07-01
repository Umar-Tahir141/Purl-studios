<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversation_reads', function (Blueprint $table) {
            $table->id();

            // Conversation
            $table->foreignId('conversation_id')
                ->constrained()
                ->cascadeOnDelete();

            // User who has read the conversation
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Last message the user has read
            $table->foreignId('last_read_message_id')
                ->nullable()
                ->constrained('messages')
                ->nullOnDelete();

            // Timestamp of the last read
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // One read record per user per conversation
            $table->unique(['conversation_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversation_reads');
    }
};