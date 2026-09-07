<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Additive-only performance indexes.
 *
 * Every index below backs a query shape that already exists in the codebase;
 * none of them change data, constraints or column definitions, and no existing
 * migration is touched. Raw CREATE INDEX IF NOT EXISTS is used (rather than
 * Blueprint::index) so re-running the migration on a database that already has
 * one of these indexes is a no-op instead of a duplicate-name error.
 *
 * Existing indexes were checked first and are deliberately NOT duplicated:
 *   products          (user_id,source_type) (user_id,collection_id)
 *                     (user_id,status) (collection_id,created_at)
 *   users             unique(email) (email,is_active)
 *   user_profiles     unique(user_id) (last_name,first_name)
 *   conversations     (status,agent_id) (user_id,status)
 *   messages          (conversation_id,created_at)
 *   conversation_reads unique(conversation_id,user_id)
 *   notifications     (user_id,read_at)
 *   quotations        product_id user_id status (product_id,status) unique(product_id)
 *   samples / production_orders  product_id user_id status (product_id,status)
 */
return new class extends Migration
{
    /** index name => CREATE INDEX body */
    private array $indexes = [
        // Conversation::scopeWithUnreadCountFor()/scopeHavingUnreadFor() run
        // "conversation_id = ? and sender_id <> ? and id > ?". The existing
        // (conversation_id, created_at) index can only serve the equality.
        'messages_conversation_id_id_index'
            => 'create index if not exists messages_conversation_id_id_index on messages (conversation_id, id)',

        // foreignId()->constrained() creates the FK but PostgreSQL does not
        // index the referencing column — this is the eager-load lookup for
        // every chat message that has an attachment.
        'message_attachments_message_id_index'
            => 'create index if not exists message_attachments_message_id_index on message_attachments (message_id)',

        // ChatController::index()/queue() and AdminChatController::list() all
        // order by last_message_at desc.
        'conversations_last_message_at_index'
            => 'create index if not exists conversations_last_message_at_index on conversations (last_message_at)',

        // "agent_id = ?" on its own cannot use (status, agent_id) — the
        // leading column is missing.
        'conversations_agent_id_index'
            => 'create index if not exists conversations_agent_id_index on conversations (agent_id)',

        // production_quotations was created with zero indexes; both FK columns
        // are queried directly (billing lists, invoice/receipt viewers).
        'production_quotations_product_id_index'
            => 'create index if not exists production_quotations_product_id_index on production_quotations (product_id)',
        'production_quotations_user_id_index'
            => 'create index if not exists production_quotations_user_id_index on production_quotations (user_id)',

        // Faculty + admin billing/sampling/production lists filter on
        // procurement_status and status across ALL products, so they cannot use
        // any of the user_id-leading indexes.
        'products_procurement_status_index'
            => 'create index if not exists products_procurement_status_index on products (procurement_status)',
        'products_status_index'
            => 'create index if not exists products_status_index on products (status)',

        // The user-side Sampling/Production/ProductionQuote/Billing tabs all
        // filter "user_id = ? and procurement_status ...".
        'products_user_id_procurement_status_index'
            => 'create index if not exists products_user_id_procurement_status_index on products (user_id, procurement_status)',
    ];

    public function up(): void
    {
        foreach ($this->indexes as $sql) {
            DB::statement($sql);
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->indexes) as $name) {
            DB::statement('drop index if exists ' . $name);
        }
    }
};
