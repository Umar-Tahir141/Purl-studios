<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
   protected $fillable = [
    'product_id',
    'user_id',
    'items',
    'total_price',
    'est_prod_cost_per_piece',
];

   protected $casts = [
    'items'                    => 'array',
    'total_price'              => 'decimal:2',
    'est_prod_cost_per_piece'  => 'decimal:2',
];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}