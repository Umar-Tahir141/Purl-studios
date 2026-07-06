<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    /**
     * Single-row fetch now — no grouping, no N+1 across items.
     */
    public function show(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        $quotation = Quotation::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$quotation) {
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
            'items' => collect($quotation->items)->map(fn ($item, $i) => [
                'id'         => $i + 1,
                'label'      => $item['label'],
                'asset_name' => $item['asset_name'],
                'price'      => (float) $item['price'],
            ])->values(),
            'total'     => (float) $quotation->total_price,
            'quoted_at' => optional($quotation->created_at)->format('M d, Y \a\t h:i A'),
        ]);
    }

    /**
     * One row per quote already — no more groupBy() needed.
     */
    public function index()
    {
        $quotes = Quotation::where('user_id', Auth::id())
            ->with('product:id,name,product_type,quantity,status')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($q) => [
                'product_id'   => $q->product_id,
                'product_name' => $q->product->name ?? 'Deleted product',
                'product_type' => $q->product->product_type ?? '—',
                'quantity'     => $q->product->quantity ?? '—',
                'total'        => (float) $q->total_price,
                'quoted_at'    => optional($q->created_at)->format('M d, Y'),
                'items_count'  => count($q->items),
            ]);

        return response()->json(['success' => true, 'quotes' => $quotes]);
    }
}