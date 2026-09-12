<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\Uploads;

class Product extends Model
{
   protected $fillable = [
    'user_id', 'collection_id', 'name', 'product_type','quantity',
    'gender', 'description',
    'source_type', 'file_path', 'file_original_name',
    'file_mime_type', 'status',
    'stripe_checkout_session_id', 'sampling_payment_status',
    'procurement_status',
    'sampling_status',
    'production_quote_status',
    'production_status',
    'shipping_address',

    // ── Tech Pack Builder (ADDED) ──────────────────────────
    'predeveloped_fit_id',
    'techpack_status',
    'techpack_front_image',
    'techpack_intake',
    'techpack_completed_steps',
    'techpack_step_1_data',
    'techpack_step_2_data',
    'techpack_step_3_data',
    'techpack_step_4_data',
    'techpack_step_5_data',
    'techpack_step_6_data',
    'techpack_step_7_data',
];

    protected $casts = [
        'shipping_address' => 'array',

        // ── Tech Pack Builder (ADDED) ──────────────────────
        'techpack_intake' => 'array',
        'techpack_completed_steps' => 'array',
        'techpack_step_1_data' => 'array',
        'techpack_step_2_data' => 'array',
        'techpack_step_3_data' => 'array',
        'techpack_step_4_data' => 'array',
        'techpack_step_5_data' => 'array',
        'techpack_step_6_data' => 'array',
        'techpack_step_7_data' => 'array',
    ];

    /**
     * The seven Tech Pack Builder step columns. They are JSONB blobs that hold
     * base64 data-URLs of the uploaded artwork, so a single row can be several
     * megabytes — and every one of them is cast to 'array', meaning a plain
     * SELECT * makes Eloquent JSON-decode all of it on every hydration.
     *
     * Only the Tech Pack Builder itself and the faculty tech pack sheet / PDF
     * ever read them; no product LIST or card reads any of them.
     */
    public const TECHPACK_BLOB_COLUMNS = [
        'techpack_step_1_data',
        'techpack_step_2_data',
        'techpack_step_3_data',
        'techpack_step_4_data',
        'techpack_step_5_data',
        'techpack_step_6_data',
        'techpack_step_7_data',
    ];

    /** Resolved once per request — the schema cannot change mid-request. */
    protected static ?array $lightColumnCache = null;

    /**
     * Selects every products column EXCEPT the seven step blobs above. Built
     * from the live column listing rather than a hardcoded list so a future
     * migration can never silently drop a column out of these queries.
     *
     * Use on LIST/index queries only. Never use it on the builder, save-step,
     * tech pack sheet or PDF paths — those genuinely need the step data.
     */
    public function scopeWithoutTechpackBlobs(Builder $query): Builder
    {
        if (static::$lightColumnCache === null) {
            static::$lightColumnCache = array_values(array_diff(
                Schema::getColumnListing($this->getTable()),
                self::TECHPACK_BLOB_COLUMNS
            ));
        }

        // Defensive: if the column listing could not be read, change nothing.
        if (empty(static::$lightColumnCache)) {
            return $query;
        }

        $table = $this->getTable();

        return $query->select(array_map(
            fn ($column) => $table . '.' . $column,
            static::$lightColumnCache
        ));
    }

    public function getFormattedShippingAddressAttribute(): ?string
    {
        if (!$this->shipping_address) return null;

        $parts = array_filter([
            $this->shipping_address['name'] ?? null,
            $this->shipping_address['line1'] ?? null,
            $this->shipping_address['line2'] ?? null,
            ($this->shipping_address['city'] ?? null) . ', ' . ($this->shipping_address['state'] ?? null) . ' ' . ($this->shipping_address['postal_code'] ?? null),
            $this->shipping_address['country'] ?? null,
        ]);

        return implode("\n", $parts);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(ProductCollection::class, 'collection_id');
    }

    public function predevelopedFit(): BelongsTo
    {
        return $this->belongsTo(PredevelopedFit::class);
    }

    public function isImage(): bool
    {
        return $this->file_mime_type && str_starts_with($this->file_mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->file_mime_type === 'application/pdf';
    }

    public function fileUrl(): ?string
    {
        if (!$this->file_path) return null;
        return Uploads::url($this->file_path);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function productionQuotations(): HasMany
    {
        return $this->hasMany(ProductionQuotation::class);
    }

    /**
     * The two helpers below return exactly what the billing cards used to
     * query inline (latest row for this product + owner). They read an
     * eager-loaded relation when one is present — billing.blade.php renders
     * every product up to four times (grid + list × two sections), so the
     * inline queries cost 8 per product — and fall back to the original
     * query when the relation was not eager loaded, so any other caller
     * keeps working unchanged.
     */
    public function latestQuotation(): ?Quotation
    {
        if ($this->relationLoaded('quotations')) {
            return $this->quotations
                ->where('user_id', $this->user_id)
                ->sortByDesc('id')
                ->first();
        }

        return Quotation::where('product_id', $this->id)
            ->where('user_id', $this->user_id)
            ->latest('id')
            ->first();
    }

    public function latestProductionQuotation(): ?ProductionQuotation
    {
        if ($this->relationLoaded('productionQuotations')) {
            return $this->productionQuotations
                ->where('user_id', $this->user_id)
                ->sortByDesc('id')
                ->first();
        }

        return ProductionQuotation::where('product_id', $this->id)
            ->where('user_id', $this->user_id)
            ->latest('id')
            ->first();
    }

    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    // ── PRODUCT STATUS (unchanged) ──────────────────────────
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'request_quote' => 'Under Review',
            'quoted' => 'Quotation Done',
            'sampling' => 'Sampling',
            'production' => 'Production',
            default => 'Pending',
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'badge-pending',
            'request_quote' => 'badge-review',
            'quoted' => 'badge-quoted',
            'sampling' => 'badge-sampling',
            'production' => 'badge-production',
            default => 'badge-pending',
        };
    }

    // ── PROCUREMENT STATUS (unchanged) ──
    public function getProcurementStatusLabelAttribute(): string
    {
        return match ($this->procurement_status) {
            'billing'           => 'Billing',
            'sampling'          => 'Sampling',
            'production_quote'  => 'Production Quote',
            'production'        => 'Production',
            default             => 'Billing',
        };
    }

    public function getProcurementStatusClassAttribute(): string
    {
        return match ($this->procurement_status) {
            'billing'           => 'badge-quoting',
            'sampling'          => 'badge-sampling',
            'production_quote'  => 'badge-review',
            'production'        => 'badge-production',
            default             => 'badge-quoting',
        };
    }

    public const TRACKING_STEPS = [
    'material_procurement' => 'Material Procurement',
    'fabric_processing'    => 'Fabric Processing (Knitting/Weaving & Dyeing)',
    'cutting'               => 'Cutting',
    'stitching'              => 'Stitching',
    'finishing_inspection'   => 'Finishing & Quality Inspection',
    'dispatched'              => 'Dispatched',
];

public function getSamplingStatusLabelAttribute(): string
{
    return self::TRACKING_STEPS[$this->sampling_status] ?? 'Material Procurement';
}

public function getSamplingStatusClassAttribute(): string
{
    return $this->sampling_status === 'dispatched' ? 'badge-production' : 'badge-sampling';
}

public function getProductionStatusLabelAttribute(): string
{
    return self::TRACKING_STEPS[$this->production_status] ?? 'Material Procurement';
}

public function getProductionStatusClassAttribute(): string
{
    return $this->production_status === 'dispatched' ? 'badge-production' : 'badge-sampling';
}

public function getProductionQuoteStatusLabelAttribute(): string
{
    return match ($this->production_quote_status) {
        'under_review' => 'Under Review',
        'quoted'        => 'Quoted',
        default         => 'Under Review',
    };
}

public function getProductionQuoteStatusClassAttribute(): string
{
    return match ($this->production_quote_status) {
        'under_review' => 'badge-review',
        'quoted'         => 'badge-quoted',
        default          => 'badge-review',
    };
}

    // ═══════════════════════════════════════════════════════
    // TECH PACK BUILDER HELPERS (ADDED)
    // ═══════════════════════════════════════════════════════

    public const TECHPACK_SOURCE_TYPE = 'techpack_builder';
    public const TECHPACK_TOTAL_STEPS = 7;

    public function isTechPackProduct(): bool
    {
        return $this->source_type === self::TECHPACK_SOURCE_TYPE;
    }

    /** @return int[] sorted list of completed step numbers */
    public function completedTechPackSteps(): array
    {
        $steps = $this->techpack_completed_steps ?? [];
        sort($steps);
        return array_values(array_unique(array_map('intval', $steps)));
    }

    /**
     * The furthest step the user is currently allowed to open —
     * either the next uncompleted step, or step 7 if everything is
     * done. This is the single source of truth for step-locking.
     */
    public function highestUnlockedTechPackStep(): int
    {
        $completed = $this->completedTechPackSteps();
        if (empty($completed)) return 1;

        // Highest unlocked step = 1 + count of *contiguous* completed
        // steps starting at 1 (so a gap never unlocks steps beyond it).
        $n = 0;
        for ($i = 1; $i <= self::TECHPACK_TOTAL_STEPS; $i++) {
            if (in_array($i, $completed, true)) {
                $n = $i;
            } else {
                break;
            }
        }
        return min($n + 1, self::TECHPACK_TOTAL_STEPS);
    }

    /** Server-side authorization: can this step be saved/opened right now? */
    public function canAccessTechPackStep(int $step): bool
    {
        if ($step < 1 || $step > self::TECHPACK_TOTAL_STEPS) return false;
        if (in_array($step, $this->completedTechPackSteps(), true)) return true; // re-editing an already-completed step is always allowed
        return $step <= $this->highestUnlockedTechPackStep();
    }

    public function markTechPackStepComplete(int $step): void
    {
        $completed = $this->completedTechPackSteps();
        if (!in_array($step, $completed, true)) {
            $completed[] = $step;
            sort($completed);
        }
        $this->techpack_completed_steps = $completed;

        if (count($completed) >= self::TECHPACK_TOTAL_STEPS) {
            $this->techpack_status = 'complete';
        }
    }

    public function techPackStepDataColumn(int $step): ?string
    {
        return in_array($step, range(1, self::TECHPACK_TOTAL_STEPS), true)
            ? "techpack_step_{$step}_data"
            : null;
    }
}