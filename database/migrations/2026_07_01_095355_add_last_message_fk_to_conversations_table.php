<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the conversations.last_message_id -> messages.id foreign key.
 *
 * NOTE: create_messages_table (2026_07_01_095005) already adds this exact
 * constraint at the end of its up(), and it always runs first. On a fresh
 * database this migration is therefore a no-op. It is kept (rather than
 * deleted) so databases that recorded it in an earlier state stay consistent,
 * and it only creates the constraint when it is genuinely missing.
 */
return new class extends Migration
{
    private const FK_NAME = 'conversations_last_message_id_foreign';

    public function up(): void
    {
        if ($this->foreignKeyExists()) {
            return;
        }

        Schema::table('conversations', function (Blueprint $table) {
            $table->foreign('last_message_id')
                ->references('id')
                ->on('messages')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! $this->foreignKeyExists()) {
            return;
        }

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['last_message_id']);
        });
    }

    private function foreignKeyExists(): bool
    {
        $connection = Schema::getConnection();

        return match ($connection->getDriverName()) {
            'pgsql' => (bool) $connection->selectOne(
                'select 1 from pg_constraint where conname = ?',
                [self::FK_NAME]
            ),
            'mysql', 'mariadb' => (bool) $connection->selectOne(
                'select 1 from information_schema.table_constraints
                  where constraint_schema = database()
                    and table_name = ?
                    and constraint_name = ?',
                ['conversations', self::FK_NAME]
            ),
            // sqlite defines foreign keys inline with the table; nothing to add.
            default => true,
        };
    }
};
