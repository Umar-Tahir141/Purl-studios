<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Widen the products.status CHECK constraint to the set the app actually uses.
 *
 * create_products_table defined status as enum('draft','complete'), which on
 * PostgreSQL becomes a CHECK constraint. The application has long since moved
 * past those two values:
 *
 *   pending        ProductController::store(), TechPackController::saveStep()
 *   request_quote  ProductController (quote requested)
 *   quoted         FacultyDashboardController (quote issued)
 *   sampling       StripeCheckoutController (sampling paid)
 *   production     StripeCheckoutController (production paid)
 *   complete       TechpeckController (finished)
 *
 * Both ProductController and FacultyDashboardController validate against
 * "in:pending,request_quote,quoted,sampling,production", so this set is the
 * documented intent - only the database was never updated to match.
 *
 * Development databases had drifted (the constraint was relaxed by hand at
 * some point), so nothing failed locally. A fresh production database still
 * enforced the original 2024 constraint, and every tech pack save died with
 * SQLSTATE[23514] check constraint violation on products_status_check,
 * returning a 500 from POST /dashboard/techpack/save-step.
 *
 * 'draft' is retained because it is still the column default.
 */
return new class extends Migration
{
    private const STATUSES = [
        'draft',
        'pending',
        'request_quote',
        'quoted',
        'sampling',
        'production',
        'complete',
    ];

    private const OLD_STATUSES = ['draft', 'complete'];

    public function up(): void
    {
        $this->applyCheck(self::STATUSES);
    }

    public function down(): void
    {
        // Only safe to narrow if no row holds a value the old constraint
        // rejects; otherwise leave the wider constraint in place.
        $stale = DB::table('products')
            ->whereNotIn('status', self::OLD_STATUSES)
            ->count();

        if ($stale > 0) {
            return;
        }

        $this->applyCheck(self::OLD_STATUSES);
    }

    /**
     * PostgreSQL only: the schema builder has no portable way to alter a CHECK
     * constraint, so this is raw SQL. On other drivers the column is a native
     * ENUM or plain string and needs no action here.
     */
    private function applyCheck(array $statuses): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        $list = implode(', ', array_map(
            fn (string $status) => "'" . $status . "'",
            $statuses
        ));

        DB::statement('ALTER TABLE products DROP CONSTRAINT IF EXISTS products_status_check');
        DB::statement("ALTER TABLE products ADD CONSTRAINT products_status_check CHECK (status::text IN ({$list}))");
    }
};
