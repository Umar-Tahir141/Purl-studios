<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::dropIfExists('quotations');

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('items');                     // [{label, asset_name, price}, ...]
            $table->decimal('total_price', 10, 2);
            $table->timestamps();

            $table->unique('product_id'); // one quote row per product — enables updateOrCreate
        });
    }

    public function down()
    {
        Schema::dropIfExists('quotations');
    }
};