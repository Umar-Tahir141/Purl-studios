<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    /**
     * Line items for a single product's quote — powers the receipt modal.
     */
    public function show(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $items = Quotation::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->orderBy('id')
            ->get();

        if ($items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No quote found for this product yet.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id'       => $product->id,
                'name'     => $product->name,
                'type'     => $product->product_type,
                'quantity' => $product->quantity,
            ],
            'items' => $items->map(fn ($i) => [
                'id'         => $i->id,
                'label'      => $i->label,
                'asset_name' => $i->asset_name,
                'price'      => (float) $i->price,
            ]),
            'total'     => (float) $items->first()->total_price,
            'quoted_at' => optional($items->first()->created_at)->format('M d, Y \a\t h:i A'),
        ]);
    }

    /**
     * All quotations for the current user, one row per product —
     * powers the "My Quotes" list modal.
     */
    public function index()
    {
        $quotes = Quotation::where('user_id', Auth::id())
            ->with('product:id,name,product_type,quantity,status')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('product_id')
            ->map(function ($items, $productId) {
                $first = $items->first();
                return [
                    'product_id'   => $productId,
                    'product_name' => $first->product->name ?? 'Deleted product',
                    'product_type' => $first->product->product_type ?? '—',
                    'quantity'     => $first->product->quantity ?? '—',
                    'total'        => (float) $first->total_price,
                    'quoted_at'    => optional($first->created_at)->format('M d, Y'),
                    'items_count'  => $items->count(),
                ];
            })
            ->values();

        return response()->json(['success' => true, 'quotes' => $quotes]);
    }
}