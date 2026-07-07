<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('stripe_checkout_session_id')->nullable();
            $table->string('sampling_payment_status')->default('unpaid'); // unpaid | paid | failed | expired
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stripe_checkout_session_id', 'sampling_payment_status']);
        });
    }
};