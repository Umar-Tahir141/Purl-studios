<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionQuotation;
use App\Models\Quotation;
use Illuminate\Http\Request;

class AdminBillingController extends Controller
{
    /**
     * Turbo Frame shell (id="billing-panel") — server-rendered, same
     * pattern as FacultyDashboardController::billing(). Search/filtering
     * happens client-side over the rendered cards, exactly like the
     * faculty billing tab.
     */
    public function index(Request $request)
    {
        if (!$request->header('Turbo-Frame') && !$request->ajax()) {
            return redirect()->route('admin.dashboard');
        }

        $samplingInvoices = Quotation::with(['product' => fn ($pq) => $pq->withoutTechpackBlobs(), 'product.user.profile'])
            ->whereHas('product')
            ->latest()
            ->get()
            ->map(function ($q) {
                return [
                    'product' => $q->product,
                    'type'    => 'sampling',
                    'total'   => (float) $q->total_price,
                    'paid'    => in_array($q->product->status, ['sampling', 'production']),
                ];
            });

        $productionInvoices = ProductionQuotation::with(['product' => fn ($pq) => $pq->withoutTechpackBlobs(), 'product.user.profile'])
            ->whereHas('product')
            ->latest()
            ->get()
            ->map(function ($q) {
                return [
                    'product' => $q->product,
                    'type'    => 'production',
                    'total'   => (float) $q->total_price,
                    'paid'    => $q->product->procurement_status === 'production',
                ];
            });

        $invoices = $samplingInvoices->concat($productionInvoices)
            ->sortByDesc(fn ($i) => $i['product']->updated_at)
            ->values();

        return view('admindash-partials.billing', compact('invoices'));
    }

    /**
     * GET /admin/billing/list?status=&type=&q=
     * status: all|paid|pending   type: all|sampling|production
     */
    public function list(Request $request)
    {
        $status = $request->query('status', 'all');
        $type   = $request->query('type', 'all');
        $search = $request->query('q');

        $sampling = collect();
        if ($type !== 'production') {
            $sampling = Quotation::with(['product' => fn ($pq) => $pq->withoutTechpackBlobs(), 'product.user.profile'])->whereHas('product')->latest()->get()
                ->map(fn ($q) => [
                    'product' => $q->product,
                    'type'    => 'sampling',
                    'total'   => (float) $q->total_price,
                    'paid'    => in_array($q->product->status, ['sampling', 'production']),
                    'quoted_at' => $q->created_at,
                ]);
        }

        $production = collect();
        if ($type !== 'sampling') {
            $production = ProductionQuotation::with(['product' => fn ($pq) => $pq->withoutTechpackBlobs(), 'product.user.profile'])->whereHas('product')->latest()->get()
                ->map(fn ($q) => [
                    'product' => $q->product,
                    'type'    => 'production',
                    'total'   => (float) $q->total_price,
                    'paid'    => $q->product->procurement_status === 'production',
                    'quoted_at' => $q->created_at,
                ]);
        }

        $invoices = $sampling->concat($production);

        if ($status === 'paid') {
            $invoices = $invoices->where('paid', true);
        } elseif ($status === 'pending') {
            $invoices = $invoices->where('paid', false);
        }

        if ($search) {
            $needle = mb_strtolower($search);
            $invoices = $invoices->filter(function ($inv) use ($needle) {
                $ownerName = trim(($inv['product']->user->profile->first_name ?? '') . ' ' . ($inv['product']->user->profile->last_name ?? ''));
                return str_contains(mb_strtolower($inv['product']->name), $needle)
                    || str_contains((string) $inv['product']->id, $needle)
                    || str_contains(mb_strtolower($ownerName), $needle)
                    || str_contains(mb_strtolower($inv['product']->user->email ?? ''), $needle);
            });
        }

        $invoices = $invoices->sortByDesc('quoted_at')->values();

        $mapped = $invoices->map(function ($inv) {
            $p = $inv['product'];
            return [
                'product_id'   => $p->id,
                'product_name' => $p->name,
                'product_type' => $p->product_type,
                'owner_name'   => trim(($p->user->profile->first_name ?? '') . ' ' . ($p->user->profile->last_name ?? '')) ?: '—',
                'owner_email'  => $p->user->email ?? '—',
                'invoice_type' => $inv['type'],
                'total'        => $inv['total'],
                'paid'         => $inv['paid'],
                'quoted_at'    => $inv['quoted_at']->format('M d, Y'),
            ];
        });

        return response()->json([
            'success'  => true,
            'invoices' => $mapped,
            'summary'  => [
                'total_count'   => $invoices->count(),
                'paid_count'    => $invoices->where('paid', true)->count(),
                'pending_count' => $invoices->where('paid', false)->count(),
                'paid_total'    => round($invoices->where('paid', true)->sum('total'), 2),
                'pending_total' => round($invoices->where('paid', false)->sum('total'), 2),
            ],
        ]);
    }

    /**
     * Return a single billing invoice card's HTML for live injection —
     * mirrors FacultyDashboardController::billingCard(), used when the
     * `.production.quote.created` Echo event fires while the admin has
     * the Billing tab open.
     */
    public function card(Request $request, \App\Models\Product $product)
    {
        $type = $request->query('type', 'sampling');

        if ($type === 'production') {
            $quotation = ProductionQuotation::where('product_id', $product->id)->latest()->first();
            $paid = $product->procurement_status === 'production';
        } else {
            $quotation = Quotation::where('product_id', $product->id)->latest()->first();
            $paid = in_array($product->status, ['sampling', 'production']);
        }

        if (!$quotation) {
            abort(404);
        }

        return view('admindash-partials.billing-invoice-card', [
            'product' => $product,
            'type'    => $type,
            'total'   => (float) $quotation->total_price,
            'paid'    => $paid,
        ]);
    }

    /** GET /admin/billing/invoice/{product}?type=sampling|production */
    public function show(Request $request, \App\Models\Product $product)
    {
        $type = $request->query('type', 'sampling');

        $quotation = $type === 'production'
            ? ProductionQuotation::where('product_id', $product->id)->latest()->first()
            : Quotation::where('product_id', $product->id)->latest()->first();

        if (!$quotation) {
            return response()->json(['success' => false, 'message' => 'Invoice not found.'], 404);
        }

        $paid = $type === 'production'
            ? $product->procurement_status === 'production'
            : in_array($product->status, ['sampling', 'production']);

        $product->load('user.profile');

        return response()->json([
            'success' => true,
            'paid'    => $paid,
            'product' => [
                'id'       => $product->id,
                'name'     => $product->name,
                'type'     => $product->product_type,
                'quantity' => $product->quantity,
                'owner'    => trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: '—',
                'owner_email' => $product->user->email ?? '—',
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