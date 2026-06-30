<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('collection_id')
                  ->nullable()
                  ->constrained('product_collections')
                  ->nullOnDelete();

            // Core fields
            $table->string('name');
            $table->string('product_type')->nullable();
            $table->string('gender')->nullable();
            $table->string('season')->nullable();
            $table->string('colorway')->nullable();
            $table->text('description')->nullable();

            // Source type
            $table->enum('source_type', ['upload', 'techpack'])->default('upload');
            // 'upload'  = Upload Your Own
            // 'techpack' = Build from Scratch (tech pack editor)

            // File for "Upload Your Own"
            $table->string('file_path')->nullable();       // stored path
            $table->string('file_original_name')->nullable();
            $table->string('file_mime_type')->nullable();  // e.g. image/jpeg, application/pdf

            // Status
            $table->enum('status', ['draft', 'complete'])->default('draft');

            $table->timestamps();

            // Indexes for fast queries
            $table->index(['user_id', 'source_type']);
            $table->index(['user_id', 'collection_id']);
            $table->index(['user_id', 'status']);
            $table->index(['collection_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
