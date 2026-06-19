<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Auth identity
            $table->string('email', 254)->unique();
            $table->string('password')->nullable();   // nullable for OAuth-only users
            $table->rememberToken();

            // Role (FK to roles.id; default = 1 = 'user')
            $table->unsignedSmallInteger('role_id')->default(1);
            $table->foreign('role_id')->references('id')->on('roles')->restrictOnDelete();

            // Account state
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();

            $table->timestamps();
            $table->softDeletes();                    // safe deactivation, not hard delete

            // Composite index: active verified users (common auth query)
            $table->index(['email', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
