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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Conversation this message belongs to
            $table->foreignId('conversation_id')
                ->constrained()
                ->cascadeOnDelete();

            // User who sent the message
            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Customer, support agent, or system
            $table->enum('sender_type', ['customer', 'agent', 'system'])
                ->default('customer');

            // Nullable because message may contain only an attachment
            $table->text('body')->nullable();

            // Message type
            $table->enum('type', ['text', 'image', 'file', 'system'])
                ->default('text');

            // Edit tracking
            $table->boolean('is_edited')->default(false);
            $table->timestamp('edited_at')->nullable();

            // Soft delete keeps chat history intact
            $table->softDeletes();

            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
        });

        // Add the foreign key to conversations.last_message_id
        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('last_message_id')
                ->references('id')
                ->on('messages')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['last_message_id']);
        });

        Schema::dropIfExists('messages');
    }
};