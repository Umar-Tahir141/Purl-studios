<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
];

    protected $casts = [
        'shipping_address' => 'array',
    ];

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
        return Storage::url($this->file_path);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class);
    }

    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }

    // ── PRODUCT STATUS ──────────────────────────────────────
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

    // ── PROCUREMENT STATUS (tab-selector only: billing/sampling/production_quote/production) ──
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

    
    // SAMPLING AND PRODUCTION STATUS TRACKING (6-step tracking, used while procurement_status === 'sampling' or 'production')
    
    public const TRACKING_STEPS = [
    'material_procurement' => 'Material Procurement',
    'fabric_processing'    => 'Fabric Processing (Knitting/Weaving & Dyeing)',
    'cutting'               => 'Cutting',
    'stitching'              => 'Stitching',
    'finishing_inspection'   => 'Finishing & Quality Inspection',
    'dispatched'              => 'Dispatched',
];

// ── SAMPLING SUB-STATUS (6-step tracking, used while procurement_status === 'sampling') ──
public function getSamplingStatusLabelAttribute(): string
{
    return self::TRACKING_STEPS[$this->sampling_status] ?? 'Material Procurement';
}

public function getSamplingStatusClassAttribute(): string
{
    return $this->sampling_status === 'dispatched' ? 'badge-production' : 'badge-sampling';
}

// ── PRODUCTION SUB-STATUS (same 6-step tracking, used while procurement_status === 'production') ──
public function getProductionStatusLabelAttribute(): string
{
    return self::TRACKING_STEPS[$this->production_status] ?? 'Material Procurement';
}

public function getProductionStatusClassAttribute(): string
{
    return $this->production_status === 'dispatched' ? 'badge-production' : 'badge-sampling';
}

// ── PRODUCTION QUOTE SUB-STATUS ──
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

}