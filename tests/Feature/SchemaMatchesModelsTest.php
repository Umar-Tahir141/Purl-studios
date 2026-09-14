<?php

namespace Tests\Feature;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Asserts every column a model declares as $fillable actually exists.
 *
 * products.quantity was listed in Product::$fillable, validated as required by
 * ProductController and written by TechPackController - but no migration ever
 * created it. The migration file that should have (add_quantity_to_products_
 * table) contained a stray copy of the Quotation model instead. Local databases
 * had the column added by hand, so nothing failed until a fresh production
 * database 500'd on product creation.
 *
 * Uses DatabaseTransactions, never RefreshDatabase: RefreshDatabase runs
 * migrate:fresh, which DROPS EVERY TABLE. That would destroy a developer's
 * local database if tests were ever pointed at it.
 */
class SchemaMatchesModelsTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Models whose table is intentionally absent or externally managed.
     *
     * @var array<int, class-string>
     */
    private const SKIP = [];

    public function test_every_fillable_column_exists_in_the_database(): void
    {
        $problems = [];
        $checked = 0;

        foreach ($this->modelClasses() as $class) {
            if (in_array($class, self::SKIP, true)) {
                continue;
            }

            /** @var Model $model */
            $model = new $class();
            $table = $model->getTable();

            if (!Schema::hasTable($table)) {
                $problems[] = "{$class}: table \"{$table}\" does not exist";
                continue;
            }

            $columns = Schema::getColumnListing($table);
            $checked++;

            foreach ($model->getFillable() as $column) {
                if (!in_array($column, $columns, true)) {
                    $problems[] = "{$class}: \$fillable lists \"{$column}\" but {$table} has no such column";
                }
            }
        }

        $this->assertGreaterThan(0, $checked, 'No models were inspected - the discovery logic is broken.');

        $this->assertSame(
            [],
            $problems,
            "Model/schema mismatches found. A migration is missing:\n  - " . implode("\n  - ", $problems)
        );
    }

    /**
     * Every concrete Eloquent model under app/Models.
     *
     * @return array<int, class-string<Model>>
     */
    private function modelClasses(): array
    {
        $classes = [];

        foreach (glob(app_path('Models') . '/*.php') ?: [] as $path) {
            $class = 'App\\Models\\' . Str::before(basename($path), '.php');

            if (!class_exists($class)) {
                continue;
            }

            $reflection = new \ReflectionClass($class);

            if ($reflection->isAbstract() || !$reflection->isSubclassOf(Model::class)) {
                continue;
            }

            $classes[] = $class;
        }

        return $classes;
    }
}
