<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->unique();

            // Personal details (from step 1 of signup)
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('brand_name', 150);

            // Onboarding wizard answers (steps 2–5)
            $table->enum('situation', ['launching', 'scaling', 'merch'])->nullable();
            $table->enum('production_volume', ['<100', '100-300', '300-1000', '1000+'])->nullable();
            $table->enum('design_familiarity', ['Beginner', 'Intermediate', 'Expert'])->nullable();
            $table->boolean('used_before')->nullable();

            // Optional extras
            $table->string('avatar_url')->nullable();
            $table->string('phone', 30)->nullable();

            $table->timestamps();

            // Fast look-up by name (admin search)
            $table->index(['last_name', 'first_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
