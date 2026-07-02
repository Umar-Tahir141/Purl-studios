<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'user_id', 'collection_id', 'name', 'product_type',
        'gender', 'description',
        'source_type', 'file_path', 'file_original_name',
        'file_mime_type', 'status',
    ];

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
public function getLifecycleStatusAttribute(): string
{
    if ($this->productionOrders()->exists()) {
        return 'Production';
    }

    if ($this->samples()->exists()) {
        return 'Sampling';
    }

    if ($this->quotations()->exists()) {
        return 'Quoting';
    }

    return 'Pending';
}


public function getLifecycleStatusClassAttribute(): string
{
    return match (strtolower($this->lifecycle_status)) {
        'production' => 'badge-production',
        'sampling'   => 'badge-sampling',
        'quoting'    => 'badge-quoting',
        default      => 'badge-pending',
    };
}
}
