<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Guards the products.status CHECK constraint against the values the app writes.
 *
 * products.status was created as enum('draft','complete'), but the application
 * writes seven different values - TechPackController::saveStep() sets
 * 'pending', StripeCheckoutController sets 'sampling' and 'production', and so
 * on. On PostgreSQL that enum becomes a CHECK constraint, so every tech pack
 * save returned 500 with SQLSTATE[23514] on a fresh production database, while
 * drifted local databases accepted it happily.
 *
 * If someone introduces a new status in code without widening the constraint,
 * this test fails in CI instead of in production.
 *
 * Uses DatabaseTransactions so every row written here is rolled back.
 */
class ProductStatusConstraintTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Every status the application assigns to products.
     *
     * draft          column default
     * pending        ProductController::store(), TechPackController::saveStep()
     * request_quote  ProductController (quote requested)
     * quoted         FacultyDashboardController (quote issued)
     * sampling       StripeCheckoutController (sampling paid)
     * production     StripeCheckoutController (production paid)
     * complete       TechpeckController (finished)
     */
    private const STATUSES = [
        'draft',
        'pending',
        'request_quote',
        'quoted',
        'sampling',
        'production',
        'complete',
    ];

    public function test_every_status_the_app_uses_is_accepted_by_the_database(): void
    {
        $userId = $this->makeUser();

        foreach (self::STATUSES as $status) {
            $product = new Product();
            $product->user_id = $userId;
            $product->name = 'Constraint probe';
            $product->source_type = Product::TECHPACK_SOURCE_TYPE;
            $product->status = $status;

            $product->save();

            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'status' => $status,
            ]);
        }
    }

    public function test_an_unknown_status_is_still_rejected(): void
    {
        $userId = $this->makeUser();

        $this->expectException(\Illuminate\Database\QueryException::class);

        $product = new Product();
        $product->user_id = $userId;
        $product->name = 'Invalid status probe';
        $product->source_type = Product::TECHPACK_SOURCE_TYPE;
        $product->status = 'definitely_not_a_real_status';
        $product->save();
    }

    /**
     * Minimal user row. Roles are seeded by the create_roles_table migration,
     * so role_id 1 ("user") always exists.
     */
    private function makeUser(): int
    {
        return DB::table('users')->insertGetId([
            'email' => 'constraint-probe-' . uniqid('', true) . '@example.test',
            'role_id' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
