<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Drop old constraint FIRST (so updates don't fail)
        DB::statement('ALTER TABLE messages DROP CONSTRAINT IF EXISTS messages_sender_type_check');

        // Step 2: Fix 'customer' → 'user'
        DB::table('messages')
            ->where('sender_type', 'customer')
            ->update(['sender_type' => 'user']);

        // Step 3: Fix 'faculty' → 'agent' (if any)
        DB::table('messages')
            ->where('sender_type', 'faculty')
            ->update(['sender_type' => 'agent']);

        // Step 4: Add new constraint with 'admin' included
        DB::statement("ALTER TABLE messages ADD CONSTRAINT messages_sender_type_check CHECK (sender_type IN ('user', 'agent', 'admin', 'system'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE messages DROP CONSTRAINT IF EXISTS messages_sender_type_check');
        DB::statement("ALTER TABLE messages ADD CONSTRAINT messages_sender_type_check CHECK (sender_type IN ('user', 'agent', 'system'))");
    }
};