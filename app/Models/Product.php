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
    'procurement_status', // ← add this
    'shipping_address',
];

 /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'shipping_address' => 'array', // ← ADD THIS — auto JSON encode/decode
    ];

    /**
 * Get a formatted multi-line shipping address string.
 */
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

    /** Is the uploaded file an image? */
    public function isImage(): bool
    {
        return $this->file_mime_type && str_starts_with($this->file_mime_type, 'image/');
    }

    /** Is the uploaded file a PDF? */
    public function isPdf(): bool
    {
        return $this->file_mime_type === 'application/pdf';
    }

    /** Public URL for the uploaded file */
    public function fileUrl(): ?string
    {
        if (!$this->file_path) return null;
        return Storage::url($this->file_path);
    }

    /** Relationship to other models */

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

// STATUS MODEL RELATIONSHIPS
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

// ── PROCUREMENT STATUS ──────────────────────────────────────
public function getProcurementStatusLabelAttribute(): string
{
    return match ($this->procurement_status) {
        'in_process'   => 'In Process',
        'dispatched'   => 'Dispatched',
        'under_review' => 'Under Review',
        'quoted'       => 'Quoted',
        'completed'    => 'Completed',
        default        => 'In Process',
    };
}

public function getProcurementStatusClassAttribute(): string
{
    return match ($this->procurement_status) {
        'in_process'   => 'badge-pending',
        'dispatched'   => 'badge-quoting',
        'under_review' => 'badge-review',
        'quoted'       => 'badge-quoted',
        'completed'    => 'badge-production',
        default        => 'badge-pending',
    };
}


}