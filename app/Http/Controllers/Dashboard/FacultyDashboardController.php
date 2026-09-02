<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Quotation;
use Illuminate\Support\Facades\Storage;
use App\Events\ProductStatusUpdated;
use App\Services\NotificationService;
use App\Models\ProductionQuotation;
use App\Events\ProductProcurementStatusUpdated;
use App\Events\ProductionQuoteUpdated;




class FacultyDashboardController extends Controller
{
    /**
     * Faculty dashboard shell — Dashboard tab stats + placeholders for the
     * Products / Chat turbo-frame tabs (same pattern as BrandDashboardController::index()).
     */
   public function index(Request $request)
{
    $profile = Auth::user();
    $user    = Auth::user();

    $productsCount = Product::count();
    $pendingCount  = Product::where('status', 'pending')->count();
    $completeCount = Product::whereIn('status', ['quoted', 'sampling', 'production'])->count();
    $brandsCount   = User::whereHas('role', fn ($q) => $q->where('name', 'user'))->count();

    return view('facultydash', [
        'profile'       => $profile,
        'user'          => $user,
        'productsCount' => $productsCount,
        'pendingCount'  => $pendingCount,
        'completeCount' => $completeCount,
        'brandsCount'   => $brandsCount,
        'initialTab'    => $request->query('tab', 'dashboard'),
    ]);
}


    /**
     * Turbo Frame endpoint (id="products-panel") — ALL products across ALL
     * brand users, with filters + 30-per-page pagination.
     *
     * Supported query params:
     *   name          - partial match on product name
     *   id            - exact product id
     *   status        - 'draft' (pending) | 'complete'
     *   product_type  - T-Shirt, Hoodie, etc.
     *   user_id       - filter to a single brand/user
     */
    public function products(Request $request)
    {
        if (!$request->header('Turbo-Frame') && !$request->ajax()) {
            return redirect()->route('faculty.dashboard');
        }

        $query = Product::with(['user.profile', 'collection']);

        if ($request->filled('name')) {
            $search = $request->string('name');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('email', 'like', '%'.$search.'%');
                  })
                  ->orWhereHas('user.profile', function ($pq) use ($search) {
                      $pq->where('first_name', 'like', '%'.$search.'%')
                         ->orWhere('last_name', 'like', '%'.$search.'%');
                  });
            });
        }

        // Separate dedicated ID field
        if ($request->filled('id')) {
            $query->where('id', (int) $request->input('id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('product_type')) {
            $query->where('product_type', $request->string('product_type'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->input('user_id'));
        }

        $products = $query->latest()
            ->paginate(30)
            ->withQueryString();

        return view('facultydash-partials.products', compact('products'));
    }

    /**
     * Faculty live status change — no ownership check since faculty
     * can act on any brand's product, unlike the user-side controller.
     */
    /**
     * Faculty live status change — no ownership check since faculty
     * can act on any brand's product, unlike the user-side controller.
     */
    public function updateProductStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|in:pending,request_quote,quoted,sampling,production',
        ]);

        $oldStatus = $product->status;
        $product->update(['status' => $request->status]);
        event(new ProductStatusUpdated($product));

        // ── NOTIFY USER WITH TAB BADGE ─────────────────────────────
        if ($request->status !== $oldStatus) {
            try {
                switch ($request->status) {
                    case 'quoted':
                        NotificationService::notifyUser(
                            $product->user_id,
                            'product_billing',
                            'Quote Ready — Payment Required',
                            "Your product \"{$product->name}\" has been quoted. Proceed to billing to complete payment.",
                            $product->id,
                            'billing'
                        );
                        break;

                    case 'sampling':
                        NotificationService::notifyUser(
                            $product->user_id,
                            'product_sampling',
                            'Moved to Sampling',
                            "Your product \"{$product->name}\" has moved to sampling.",
                            $product->id,
                            'sampling'
                        );
                        break;

                    case 'production':
                        NotificationService::notifyUser(
                            $product->user_id,
                            'product_production',
                            'In Production',
                            "Your product \"{$product->name}\" is now in production.",
                            $product->id,
                            'production'
                        );
                        break;
                }
            } catch (\Throwable $e) {
                \Log::error('Faculty status-change notification failed: ' . $e->getMessage(), [
                    'product_id' => $product->id,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'status'  => $product->status,
            'label'   => $product->status_label,
            'class'   => $product->status_class,
        ]);
    }

    /**
     * Returns the quote-builder screen HTML for a single product.
     * Fetched via AJAX and injected into the turbo-frame client-side
     * (keeps everything inside the existing products-panel frame).
     */
    public function quoteBuilder(Product $product)
    {
        $product->load('user.profile');

        return view('facultydash-partials.quote-builder', compact('product'));
    }

    /**
     * Store the quote line items (each item = one row in the flat
     * `quotations` table), then push product to 'quotation' status.
     */
   /**
 * Store the quote as a single row per product (items as JSON), then
 * push product to 'quoted' status. Replaces the old per-item-row loop —
 * updateOrCreate also means re-quoting the same product overwrites
 * cleanly instead of piling up duplicate rows.
 */
public function storeQuote(Request $request, Product $product)
{
    $data = $request->validate([
        'items'                      => 'required|array|min:1',
        'items.*.label'              => 'required|string|max:150',
        'items.*.asset_name'         => 'required|string|max:150',
        'items.*.price'              => 'required|numeric|min:0',
        'est_prod_cost_per_piece'    => 'nullable|numeric|min:0',
    ]);

    $total = collect($data['items'])->sum('price');

    Quotation::updateOrCreate(
        ['product_id' => $product->id],
        [
            'user_id'                  => $product->user_id,
            'items'                    => $data['items'],
            'total_price'              => $total,
            'est_prod_cost_per_piece'  => $data['est_prod_cost_per_piece'] ?? null,
        ]
    );

   $product->update([
        'status'             => 'quoted',
        'procurement_status' => 'billing',
    ]);
    event(new ProductStatusUpdated($product));
    event(new ProductProcurementStatusUpdated($product));


    NotificationService::notifyUser(
    $product->user_id,
    'product_quoted',
    'Quote Ready',
    "Your product #{$product->id} has been quoted.",
    $product->id,
    'billing'  // ← ADD THIS
);

    return response()->json([
        'success' => true,
        'status'  => $product->status,
        'label'   => $product->status_label,
        'class'   => $product->status_class,
        'total'   => $total,
    ]);
}

    // ── Faculty file download — no ownership check, faculty can pull any brand's file ──
public function download(Product $product)
{
    // ── Tech Pack Builder products have no uploaded file. Instead of
    //    404-ing, render the full tech-pack sheet (all 7 steps) as a
    //    standalone, print-ready page the designer can save as PDF.
    if ($product->source_type === Product::TECHPACK_SOURCE_TYPE) {
        return $this->techPackSheet($product);
    }

    if (!$product->file_path || !Storage::disk('public')->exists($product->file_path)) {
        abort(404, 'File not found.');
    }

    return Storage::disk('public')->download(
        $product->file_path,
        $product->file_original_name ?? basename($product->file_path)
    );
}

/**
 * Standalone tech-pack sheet for a builder-made product.
 *
 * Everything the 7 builder steps saved lives in the
 * techpack_step_1_data … techpack_step_7_data JSONB columns (cast to
 * array on the model). Nothing is transformed here beyond normalising
 * the shapes into a predictable structure — the view does the layout.
 *
 * Note on step numbering: the builder's on-screen tab order and the
 * backend step numbers are deliberately different. Backend step 4 is
 * the Construction tab (TPStep7), step 5 is Embellishment (TPStep4),
 * step 6 is Labels (TPStep5) and step 7 is Packaging (TPStep6). The
 * keys below use the *human* names so the view never has to care.
 */
private function techPackSheet(Product $product)
{
    $product->load(['user.profile', 'collection']);

    // NOTE: the base-fit name is read straight off the table rather than
    // through the predevelopedFit() relation on purpose — the model class
    // App\Models\PredevelopedFit lives in app/Models/Predeveloped.php, so
    // PSR-4 cannot autoload it and touching the relation would fatal.
    $fitName = $product->predeveloped_fit_id
        ? \Illuminate\Support\Facades\DB::table('predeveloped_fits')
            ->where('id', $product->predeveloped_fit_id)
            ->value('name')
        : null;

    $asArray = function ($value): array {
        if (is_array($value)) return $value;
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
    };

    $intake = $asArray($product->techpack_intake);

    $sheet = [
        // Backend step number => normalised payload
        'fabrics'      => $asArray($product->techpack_step_1_data),  // step 1  (TPStep1)
        'sizing'       => $asArray($product->techpack_step_2_data),  // step 2  (TPStep2)
        'trims'        => $asArray($product->techpack_step_3_data),  // step 3  (TPStep3)
        'construction' => $asArray($product->techpack_step_4_data),  // step 4  (TPStep7)
        'embellishment'=> $asArray($product->techpack_step_5_data),  // step 5  (TPStep4)
        'labels'       => $asArray($product->techpack_step_6_data),  // step 6  (TPStep5)
        'packaging'    => $asArray($product->techpack_step_7_data),  // step 7  (TPStep6)
    ];

    $completedSteps = $product->completedTechPackSteps();

    return view('faculty.techpack-sheet', [
        'product'        => $product,
        'intake'         => $intake,
        'variant'        => $asArray($intake['variant'] ?? null),
        'sheet'          => $sheet,
        'completedSteps' => is_array($completedSteps) ? $completedSteps : [],
        'totalSteps'     => Product::TECHPACK_TOTAL_STEPS,
        'fitName'        => $fitName,
        'ownerName'      => trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown',
        'ownerEmail'     => $product->user->email ?? '—',
        'backUrl'        => route('faculty.dashboard.products'),
    ]);
}

// ── Read-only product details for the "View" modal ──
public function showProduct(Product $product)
{
    $product->load('user.profile');

    return response()->json([
        'success' => true,
        'product' => [
            'id'           => $product->id,
            'name'         => $product->name,
            'product_type' => $product->product_type,
            'gender'       => $product->gender,
            'quantity'     => $product->quantity,
            'description'  => $product->description,
            'status'       => $product->status,
            'status_label' => $product->status_label,
            'status_class' => $product->status_class,
            'source_type'  => $product->source_type,
            'is_image'     => $product->isImage(),
            'is_pdf'       => $product->isPdf(),
            'file_url'     => $product->fileUrl(),
            'file_name'    => $product->file_original_name,
            'owner_name'   => trim(($product->user->profile->first_name ?? '') . ' ' . ($product->user->profile->last_name ?? '')) ?: 'Unknown',
            'owner_email'  => $product->user->email ?? '—',
            'created_at'   => optional($product->created_at)->format('M d, Y'),
            // ── NEW: Shipping Address ─────────────────────────
            'shipping_address' => $product->shipping_address, // array via $casts
            'sampling_payment_status' => $product->sampling_payment_status,
            // ──────────────────────────────────────────────────
        ],
    ]);
}

/**
 * Faculty clicks "DISPATCH SAMPLE" — moves procurement_status
 * from in_process to dispatched. Only valid while status is sampling.
 */
public function updateSamplingStatus(Request $request, Product $product)
{
  $request->validate([
    'sampling_status' => 'required|in:material_procurement_yarn,knitting_fabric_processing,dyeing,cutting,stitching,finishing_inspection,dispatched',
]);

    $updates = ['sampling_status' => $request->sampling_status];

    if ($request->sampling_status === 'dispatched') {
        $updates['production_quote_status'] = 'under_review';
    }

    $product->update($updates);
    $product->refresh(); // ensures broadcast payload has fresh data

    event(new \App\Events\ProductSamplingStatusUpdated($product));

    try {
       // First notifyUser (status update)
NotificationService::notifyUser(
    $product->user_id,
    'sampling_status_updated',
    'Sampling Update',
    "Product #{$product->id} \"{$product->name}\" is now at: {$product->sampling_status_label}.",
    $product->id,
    'sampling'  // ← ADD THIS
);
    } catch (\Throwable $e) {
        \Log::error('Sampling-status notification failed: ' . $e->getMessage(), ['product_id' => $product->id]);
    }

    if ($request->sampling_status === 'dispatched') {
        try {
           // Inside the dispatched block — also add 'sampling'
NotificationService::notifyUser(
    $product->user_id,
    'sample_dispatched',
    'Sample Dispatched',
    "Your sample for product #{$product->id} \"{$product->name}\" has been dispatched and is now awaiting a production quote.",
    $product->id,
    'sampling'  // ← ADD THIS
);
            NotificationService::notifyAllFaculty(
                'production_quote_needed',
                'Production Quote Needed',
                "Product #{$product->id} \"{$product->name}\" is awaiting a production quote.",
                $product->id
            );
        } catch (\Throwable $e) {
            \Log::error('Sample-dispatched notification failed: ' . $e->getMessage(), ['product_id' => $product->id]);
        }
    }

    return response()->json([
        'success'                  => true,
        'sampling_status'          => $product->sampling_status,
        'label'                    => $product->sampling_status_label,
        'class'                    => $product->sampling_status_class,
        'procurement_status'       => $product->procurement_status,
        'production_quote_status'  => $product->production_quote_status,
    ]);
}

public function updateProductionStatus(Request $request, Product $product)
{
    $request->validate([
    'production_status' => 'required|in:material_procurement_yarn,knitting_fabric_processing,dyeing,cutting,stitching,finishing_inspection,dispatched',
]);

    $product->update(['production_status' => $request->production_status]);
    event(new \App\Events\ProductProductionStatusUpdated($product));

    try {
       // First notifyUser
NotificationService::notifyUser(
    $product->user_id,
    'production_status_updated',
    'Production Update',
    "Product #{$product->id} \"{$product->name}\" is now at: {$product->production_status_label}.",
    $product->id,
    'production'  // ← ADD THIS
);


        if ($request->production_status === 'dispatched') {
           // Inside the dispatched block
NotificationService::notifyUser(
    $product->user_id,
    'production_dispatched',
    'Order Dispatched',
    "Product #{$product->id} \"{$product->name}\" has been dispatched. Your order is complete!",
    $product->id,
    'production'  // ← ADD THIS
);
        }
    } catch (\Throwable $e) {
        \Log::error('Production-status notification failed: ' . $e->getMessage(), ['product_id' => $product->id]);
    }

    return response()->json([
        'success'            => true,
        'production_status'  => $product->production_status,
        'label'              => $product->production_status_label,
        'class'              => $product->production_status_class,
    ]);
}

/**
 * Returns the production-quote-builder screen HTML for a single product.
 * Same fetch-and-inject pattern as quoteBuilder().
 */
public function productionQuoteBuilder(Product $product)
{
    $product->load('user.profile');

    return view('facultydash-partials.production-quote-builder', compact('product'));
}

/**
 * Store the production quote (JSON items on a single row), then push
 * procurement_status to 'quoted' — the final production-quote-ready state.
 */
public function storeProductionQuote(Request $request, Product $product)
{
   if ($product->procurement_status !== 'sampling' || $product->sampling_status !== 'dispatched') {
        return response()->json([
            'success' => false,
            'message' => 'This product is not awaiting a production quote.',
        ], 422);
    }

    $data = $request->validate([
        'items'              => 'required|array|min:1',
        'items.*.label'      => 'required|string|max:150',
        'items.*.asset_name' => 'required|string|max:150',
        'items.*.price'      => 'required|numeric|min:0',
    ]);

    $total = collect($data['items'])->sum('price');

    ProductionQuotation::updateOrCreate(
        ['product_id' => $product->id],
        [
            'user_id'     => $product->user_id,
            'items'       => $data['items'],
            'total_price' => $total,
        ]
    );

    $product->update([
        'production_quote_status' => 'quoted',
        'procurement_status'      => 'billing',
    ]);
    event(new ProductProcurementStatusUpdated($product));
    // PRODUCTION QUOTE STATUS CHANGE NEW EVENT:
event(new \App\Events\ProductionQuoteCreated($product));

    try {
       NotificationService::notifyUser(
    $product->user_id,
    'production_quote_ready',
    'Production Quote Ready',
    "Your production quote for product #{$product->id} \"{$product->name}\" is ready — an invoice has been added to your Billing tab.",
    $product->id,
    'billing'  // ← ADD THIS
);
    } catch (\Throwable $e) {
        \Log::error('Production-quote-ready notification failed: ' . $e->getMessage(), ['product_id' => $product->id]);
    }

    return response()->json([
        'success'             => true,
        'procurement_status'  => $product->procurement_status,
        'label'               => $product->procurement_status_label,
        'class'               => $product->procurement_status_class,
        'total'               => $total,
    ]);
}

public function billing()
{
    if (!request()->header('Turbo-Frame') && !request()->ajax()) {
        return redirect()->route('faculty.dashboard');
    }

    $samplingInvoices = Quotation::with('product.user.profile')
        ->whereHas('product')
        ->latest()
        ->get()
        ->map(function ($q) {
            return [
                'product'   => $q->product,
                'type'      => 'sampling',
                'total'     => (float) $q->total_price,
                'paid'      => in_array($q->product->status, ['sampling', 'production']),
            ];
        });

    $productionInvoices = ProductionQuotation::with('product.user.profile')
        ->whereHas('product')
        ->latest()
        ->get()
        ->map(function ($q) {
            return [
                'product'   => $q->product,
                'type'      => 'production',
                'total'     => (float) $q->total_price,
                'paid'      => $q->product->procurement_status === 'production',
            ];
        });

    $invoices = $samplingInvoices->concat($productionInvoices)
        ->sortByDesc(fn ($i) => $i['product']->updated_at)
        ->values();

    return view('facultydash-partials.billing', compact('invoices'));
}

public function sampling()
{
    if (!request()->header('Turbo-Frame') && !request()->ajax()) {
        return redirect()->route('faculty.dashboard');
    }

    $products = Product::with('user.profile')
    ->where(function ($query) {
        $query->where('procurement_status', 'sampling')
              ->orWhere(function ($q) {
                  $q->whereIn('production_quote_status', ['pending', 'under_review' ]);
              });
    })
    ->latest('updated_at')
    ->get();

    return view('facultydash-partials.sampling', compact('products'));
}

public function productionQuoting()
{
    if (!request()->header('Turbo-Frame') && !request()->ajax()) {
        return redirect()->route('faculty.dashboard');
    }

    $products = Product::with('user.profile')
        ->where('procurement_status', 'production_quote')
        ->latest('updated_at')
        ->get();

    return view('facultydash-partials.production-quoting', compact('products'));
}

public function production()
{
    if (!request()->header('Turbo-Frame') && !request()->ajax()) {
        return redirect()->route('faculty.dashboard');
    }

    $products = Product::with('user.profile')
        ->where('procurement_status', 'production')
        ->latest('updated_at')
        ->get();

    return view('facultydash-partials.production', compact('products'));
}

// ── Faculty read-only invoice viewers — no ownership check, faculty can view any brand's invoice ──
public function showQuoteForFaculty(Product $product)
{
    $quotation = Quotation::where('product_id', $product->id)->latest()->first();

    if (!$quotation) {
        return response()->json(['success' => false, 'message' => 'No quotation found.'], 404);
    }

    return response()->json([
        'success' => true,
        'paid'    => in_array($product->status, ['sampling', 'production']),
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

public function showProductionQuoteForFaculty(Product $product)
{
    $quotation = ProductionQuotation::where('product_id', $product->id)->latest()->first();

    if (!$quotation) {
        return response()->json(['success' => false, 'message' => 'No production quotation found.'], 404);
    }

    return response()->json([
        'success' => true,
        'paid'    => $product->procurement_status === 'production',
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
 * Return a single billing invoice card HTML for live injection.
 */
public function billingCard(Request $request, Product $product)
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

    return view('facultydash-partials.billing-invoice-card', [
        'product'            => $product,
        'type'               => $type,
        'total'              => (float) $quotation->total_price,
        'paid'               => $paid,
        'procurement_status' => $product->procurement_status,
    ]);
}

}