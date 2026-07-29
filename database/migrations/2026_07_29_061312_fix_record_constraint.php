<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Postgres-specific: Schema builder has no portable way to alter a
        // CHECK constraint, so this is raw SQL. Adjust the constraint name
        // below if yours differs — check with:
        //   SELECT conname FROM pg_constraint WHERE conrelid = 'message_attachments'::regclass;
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE message_attachments DROP CONSTRAINT IF EXISTS message_attachments_kind_check');
            DB::statement("ALTER TABLE message_attachments ADD CONSTRAINT message_attachments_kind_check CHECK (kind IN ('image', 'pdf', 'file', 'voice'))");
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE message_attachments DROP CONSTRAINT IF EXISTS message_attachments_kind_check');
            DB::statement("ALTER TABLE message_attachments ADD CONSTRAINT message_attachments_kind_check CHECK (kind IN ('image', 'pdf'))");
        }
    }
};