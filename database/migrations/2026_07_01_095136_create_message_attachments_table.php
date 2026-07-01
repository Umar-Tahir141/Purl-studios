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
        Schema::create('message_attachments', function (Blueprint $table) {
            $table->id();

            // Message this attachment belongs to
            $table->foreignId('message_id')
                ->constrained()
                ->cascadeOnDelete();

            // Storage disk (public, s3, etc.)
            $table->string('disk')->default('public');

            // File path on the disk
            $table->string('path');

            // Original uploaded filename
            $table->string('original_name');

            // MIME type (image/png, application/pdf, etc.)
            $table->string('mime_type');

            // File size in bytes
            $table->unsignedBigInteger('size');

            // Attachment type
            $table->enum('kind', ['image', 'pdf', 'other'])
                ->default('other');

            // Image dimensions (if applicable)
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message_attachments');
    }
};