<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;
use App\Events\ProductProcurementStatusUpdated;
use App\Services\NotificationService;
use App\Models\ProductionQuotation;

class QuotationController extends Controller
{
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

    $estCostPerPiece = $quotation->est_prod_cost_per_piece !== null
        ? (float) $quotation->est_prod_cost_per_piece
        : null;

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
        'total'                     => (float) $quotation->total_price,
        'est_prod_cost_per_piece'   => $estCostPerPiece,
        'est_prod_cost_total'       => $estCostPerPiece !== null
            ? round($estCostPerPiece * $product->quantity, 2)
            : null,
        'quoted_at' => optional($quotation->created_at)->format('M d, Y \a\t h:i A'),
    ]);
}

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

    /**
     * Called when the user clicks "GET PROD QUOTE" on a Sampling-stage card
     * in the Procurement tab. Only allowed while procurement_status === 'dispatched'.
     * Moves it to 'under_review' — a faculty/admin action later moves it to 'quoted'.
     */
    public function requestProductionQuote(Product $product)
    {
        abort_unless($product->user_id === Auth::id(), 403);

        if ($product->status !== 'sampling') {
            return response()->json([
                'success' => false,
                'message' => 'This product is not in the sampling stage.',
            ], 422);
        }

        if ($product->procurement_status !== 'dispatched') {
            return response()->json([
                'success' => false,
                'message' => 'Production quote can only be requested once the sample has been dispatched.',
            ], 422);
        }

        $product->update(['procurement_status' => 'under_review']);
        event(new ProductProcurementStatusUpdated($product));

        try {
            NotificationService::notifyUser(
                $product->user_id,
                'production_quote_requested',
                'Production Quote Requested',
                "Your request for a production quote on product #{$product->id} \"{$product->name}\" has been submitted and is under review.",
                $product->id
            );

            NotificationService::notifyAllFaculty(
                'production_quote_requested_faculty',
                'Production Quote Requested',
                "Product #{$product->id} \"{$product->name}\" has requested a production quote.",
                $product->id
            );
        } catch (\Throwable $e) {
            \Log::error('Production-quote-requested notification failed: ' . $e->getMessage(), [
                'product_id' => $product->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'procurement_status' => $product->procurement_status,
            'label' => $product->procurement_status_label,
            'class' => $product->procurement_status_class,
        ]);
    }

    public function showProduction(Product $product)
{
    abort_unless($product->user_id === Auth::id(), 403);

    $quotation = ProductionQuotation::where('product_id', $product->id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$quotation) {
        return response()->json([
            'success' => false,
            'message' => 'No production quote found for this product yet.',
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
}