<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    public function show(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $type = $product->procurement_status === 'production'
            ? 'production'
            : 'sampling';

        $status = $type === 'production'
            ? $product->production_status
            : $product->sampling_status;

        return response()->json([
            'success' => true,
            'type'    => $type,

            // Default to first tracking stage
            'status'  => $status ?? 'material_procurement_yarn',

            'product' => [
                'id'           => $product->id,
                'name'         => $product->name,
                'product_type' => $product->product_type,
                'quantity'     => $product->quantity,
            ],
        ]);
    }
}