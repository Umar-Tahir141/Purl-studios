<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Deliberately a separate table from your existing email_otps table used
     * for registration verification — keeps this feature from touching that
     * flow at all, which matters since it's live in production.
     */
    public function up(): void
    {
        Schema::create('billing_pin_otps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('otp', 6);
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_pin_otps');
    }
};
