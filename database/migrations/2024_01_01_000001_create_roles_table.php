<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name', 50)->unique();          // machine name: user, admin, faculty, manufacturer
            $table->string('display_name', 100);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Seed the four roles immediately so FKs work in the users migration
        DB::table('roles')->insert([
            ['name' => 'user',         'display_name' => 'User',         'description' => 'Standard brand / customer account', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'admin',        'display_name' => 'Admin',        'description' => 'Most-senior internal staff with full access', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'faculty',      'display_name' => 'Faculty',      'description' => 'Internal faculty / creative staff', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'manufacturer', 'display_name' => 'Manufacturer', 'description' => 'Production partner with order visibility', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
