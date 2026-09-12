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
use App\Support\Uploads;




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

        // withoutTechpackBlobs() keeps the seven base64 JSONB step columns out
        // of the 30-row list hydration — no card in the list reads them (the
        // Incomplete badge uses techpack_intake / techpack_completed_steps,
        // which are still selected).
        $query = Product::withoutTechpackBlobs()->with(['user.profile', 'collection']);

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

    if (!$product->file_path || !Storage::disk(Uploads::disk())->exists($product->file_path)) {
        abort(404, 'File not found.');
    }

    return Storage::disk(Uploads::disk())->download(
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
    return view('faculty.techpack-sheet', $this->techPackSheetData($product));
}

/**
 * View data for the tech-pack sheet. Extracted so the ZIP export
 * (downloadFolder) can reuse exactly the same normalised payload the
 * rendered sheet uses — no second copy of this logic.
 */
private function techPackSheetData(Product $product): array
{
    $product->load(['user.profile', 'collection']);

    // NOTE: the base-fit name is read straight off the table rather than
    // through the predevelopedFit() relation. This originally worked around a
    // PSR-4 break (App\Models\PredevelopedFit lived in Predeveloped.php, so it
    // could not autoload). The filename is fixed now and the relation would
    // load fine — the raw query is kept deliberately to avoid a behaviour
    // change; switch it back to the relation whenever that gets tested.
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

    return [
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
        'folderUrl'      => route('faculty.dashboard.products.download-folder', $product),
    ];
}

/**
 * Additive companion to download(): the whole tech pack as one ZIP.
 *
 *   TechPack/
 *   ├── TechPack.pdf            (or TechPack.html when no PDF renderer
 *   │                            is installed — see below)
 *   ├── Size-Chart/             generated A/B/C… measurement diagram
 *   ├── Construction/           generated A/B/C… construction diagram
 *   ├── Trims-And-Accessories/  customer reference uploads
 *   ├── Embellishment/          placement preview + original artwork
 *   ├── Labels/                 customer label artwork
 *   └── Packaging/              customer packaging uploads
 *
 * Nothing is stored permanently: the archive is built in the system temp
 * directory and deleted after the response is sent. Optional uploads that
 * were never provided simply produce no file (and no empty folder).
 */
public function downloadFolder(Product $product)
{
    if ($product->source_type !== Product::TECHPACK_SOURCE_TYPE) {
        abort(404, 'Not a tech pack product.');
    }
    if (!class_exists(\ZipArchive::class)) {
        abort(500, 'ZIP support (the PHP zip extension) is not enabled on this server.');
    }

    $data     = $this->techPackSheetData($product);
    $sheet    = $data['sheet'];
    $variant  = $data['variant'];
    $styleRef = 'PS-' . str_pad((string) $product->id, 5, '0', STR_PAD_LEFT);

    // The archive name, and therefore its single root folder: the folder
    // inside the ZIP always matches the ZIP's own name. Naming logic itself
    // is unchanged.
    $baseName = $styleRef . '-' . $this->safeFileName($product->name, 'TechPack') . '-TechPack';

    // Built in the system temp dir and removed once the response is sent —
    // no permanent copies of the pack are ever stored.
    $stub = tempnam(sys_get_temp_dir(), 'techpack-');
    $tmp  = $stub . '.zip';
    @unlink($stub);

    $zip = new \ZipArchive();
    if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
        abort(500, 'Could not create the tech pack archive.');
    }

    $root = $baseName . '/';
    $zip->addEmptyDir($baseName);

    // ── 1 · The sheet itself ────────────────────────────────────────
    // Composited once and shared: the PDF embeds these previews as flat
    // images (DomPDF cannot position the CSS overlay) and the Embellishment
    // folder ships the same PNGs, so GD runs only once per side.
    $embPreviews = $this->embellishmentPreviews($data);

    $pdfBytes = $this->renderSheetPdf($data, $embPreviews);

    if ($pdfBytes !== null) {
        $zip->addFromString($root . 'TechPack.pdf', $pdfBytes);
    } else {
        // No DomPDF (or it failed): ship the identical print-ready HTML with
        // every image embedded, which prints to the same PDF from a browser.
        $html = $this->inlineSheetImages(view('faculty.techpack-sheet', $data)->render());
        $zip->addFromString($root . 'TechPack.html', $html);
        $zip->addFromString($root . 'READ-ME.txt', implode("\n", [
            'Tech Pack ' . $styleRef . ' — ' . $product->name,
            '',
            'TechPack.html is the complete tech pack sheet, identical to the one on the',
            'platform, with every image embedded so it works offline. Open it in any',
            'browser and print (Ctrl/Cmd + P) with "Save as PDF" to get exactly the same',
            'PDF the Download PDF button produces.',
            '',
            'The folders alongside it hold the generated diagrams and the customer\'s',
            'original uploads at full resolution.',
        ]));
    }

    // ── 2 · Generated diagrams (already labelled A/B/C/D) ───────────
    $szVariant = $this->firstNonEmptyString([$sheet['sizing']['variant'] ?? null, $variant['key'] ?? null]);
    $cxVariant = $this->firstNonEmptyString([$sheet['construction']['variant'] ?? null, $variant['key'] ?? null]);

    // Same maps the rendered sheet uses, so the ZIP always ships the exact
    // diagram the customer was shown — nothing is generated a second time.
    $measurementMap  = (array) config('techpack.measurement_images', []);
    $constructionMap = (array) config('techpack.construction_images', []);

    $this->zipAddImage($zip, $root . 'Size-Chart/Size-Chart-Measurements', $measurementMap[$szVariant] ?? null);
    $this->zipAddImage($zip, $root . 'Construction/Construction-Points', $constructionMap[$cxVariant] ?? null);

    // ── 3 · Trims & accessories reference uploads ───────────────────
    $trimRef = array_values(array_filter((array) ($sheet['trims']['referenceUploads'] ?? []), 'is_array'));
    foreach ($trimRef as $idx => $u) {
        $n    = $idx + 1;
        $name = $this->safeFileName($u['uploadedFileName'] ?? '', 'Reference-' . $n);
        $this->zipAddImage($zip, $root . 'Trims-And-Accessories/' . $n . '-' . $name, $u['uploadedImage'] ?? null);
    }

    // ── 4 · Embellishment: placement preview + original artwork ─────
    $this->zipAddEmbellishment($zip, $root . 'Embellishment/', $sheet['embellishment'], $data, $embPreviews);

    // ── 5 · Labels artwork ──────────────────────────────────────────
    $lblMap = is_array($sheet['labels']['labels'] ?? null)
        ? $sheet['labels']['labels']
        : (is_array($sheet['labels']) ? $sheet['labels'] : []);
    foreach (['brand' => 'Brand-Label', 'care' => 'Care-Label', 'size' => 'Size-Tag'] as $key => $label) {
        $row = is_array($lblMap[$key] ?? null) ? $lblMap[$key] : [];
        $this->zipAddImage($zip, $root . 'Labels/' . $label, $row['artworkDataUrl'] ?? null);
    }

    // ── 6 · Packaging uploads ───────────────────────────────────────
    $this->zipAddPackaging($zip, $root . 'Packaging/', $sheet['packaging'] ?? []);

    $zip->close();

    return response()->download($tmp, $baseName . '.zip', [
        'Content-Type' => 'application/zip',
    ])->deleteFileAfterSend(true);
}

// ── PDF rendering ───────────────────────────────────────────────────

/**
 * Composite the garment + artwork placement previews once, keyed by side.
 * Shared by the PDF (which needs them as flat images, DomPDF having no
 * absolute positioning) and by the ZIP's Embellishment folder.
 *
 * @return array<string,string> side key => PNG bytes
 */
private function embellishmentPreviews(array $data): array
{
    $sheet   = is_array($data['sheet'] ?? null) ? $data['sheet'] : [];
    $emb     = is_array($sheet['embellishment'] ?? null) ? $sheet['embellishment'] : [];
    $variant = is_array($data['variant'] ?? null) ? $data['variant'] : [];

    // Only Front/Back have a garment photo on this payload — the same reason
    // the sheet shows no sleeve mockup.
    $garments = [
        'front' => [$variant['frontImg'] ?? null, $data['product']->techpack_front_image ?? null],
        'back'  => [$variant['backImg'] ?? null],
    ];

    $canvasCm = (float) config('techpack.placement_canvas_cm', 55) ?: 55.0;
    $out      = [];

    foreach ($garments as $key => $candidates) {
        $designs = array_values(array_filter((array) ($emb[$key] ?? []), 'is_array'));
        if (!$designs) continue;

        $png = $this->compositePlacement($candidates, $designs, $canvasCm);
        if ($png !== null) {
            $out[$key] = $png;
        }
    }

    return $out;
}

/**
 * Render the tech pack sheet through DomPDF.
 *
 * The same Blade backs the on-screen preview and this PDF; it is rendered
 * with pdf => true so the view swaps in its DomPDF-safe stylesheet, drops
 * the toolbar and uses the flat placement previews. Returns null when
 * DomPDF is unavailable or blows up, so the caller can fall back to HTML.
 */
private function renderSheetPdf(array $data, array $embPreviews = []): ?string
{
    if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
        return null;
    }

    $previewUrls = [];
    foreach ($embPreviews as $side => $bytes) {
        if (is_string($bytes) && $bytes !== '') {
            $previewUrls[$side] = 'data:image/png;base64,' . base64_encode($bytes);
        }
    }

    try {
        // Every <img src="/images/…"> becomes a data: URI first, so DomPDF
        // never has to resolve a path or open a socket to draw the sheet.
        $html = $this->inlineSheetImages(view('faculty.techpack-sheet', $data + [
            'pdf'         => true,
            'embPreviews' => $previewUrls,
        ])->render());

        return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            // setOption() mutates the options built from config/dompdf.php.
            // setOptions() would replace them wholesale and lose the font
            // cache / temp dir / chroot the published config sets up.
            ->setOption([
                // The sheet's layout lives in @media print; with the default
                // 'screen' DomPDF discarded that block wholesale.
                'defaultMediaType'         => 'print',
                // The screen font stack resolves to nothing in DomPDF, which
                // then falls back to its serif default. DejaVu ships with it.
                'defaultFont'              => 'DejaVu Sans',
                'isFontSubsettingEnabled'  => true,
                // 1px === 1/96in, matching the px dimensions in the stylesheet.
                'dpi'                      => 96,
                'isHtml5ParserEnabled'     => true,
                // Left off deliberately: the HTML above is fully self-contained,
                // so enabling it would only expose the renderer to fetching
                // whatever URL happened to be in customer-supplied data.
                'isRemoteEnabled'          => false,
            ])
            ->output();
    } catch (\Throwable $e) {
        report($e);
        return null;
    }
}

// ── ZIP helpers ─────────────────────────────────────────────────────

private function firstNonEmptyString(array $candidates): string
{
    foreach ($candidates as $c) {
        if (is_string($c) && trim($c) !== '') return trim($c);
    }
    return '';
}

/** Filesystem-safe, human-readable file stem (no extension). */
private function safeFileName($value, string $fallback = 'file'): string
{
    $value = is_scalar($value) ? (string) $value : '';
    $value = preg_replace('/\.[A-Za-z0-9]{2,5}$/', '', trim($value));   // drop any extension
    $value = preg_replace('/[^A-Za-z0-9]+/', '-', (string) $value);
    $value = trim((string) $value, '-');

    return $value === '' ? $fallback : mb_substr($value, 0, 60);
}

/**
 * Resolve one of the sheet's image values into raw bytes.
 *
 * Accepts the same three shapes the sheet's $src() closure accepts:
 * a base64 data URL (customer uploads), an app-absolute path such as
 * /images/foo.png (generated diagrams), or null. Remote http(s) URLs are
 * deliberately NOT fetched — nothing in the builder produces them and
 * pulling them server-side would be an outbound request per download.
 *
 * @return array{0:string,1:string}|null  [bytes, extension]
 */
private function resolveImageBytes($value): ?array
{
    if (!is_string($value) || $value === '') return null;

    if (str_starts_with($value, 'data:image/')) {
        if (!preg_match('#^data:image/([a-zA-Z0-9.+-]+);base64,(.+)$#s', $value, $m)) return null;
        $bytes = base64_decode($m[2], true);
        if ($bytes === false || $bytes === '') return null;
        $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : preg_replace('/[^a-z0-9]/', '', strtolower($m[1]));

        return [$bytes, $ext ?: 'png'];
    }

    if (str_starts_with($value, '/')) {
        // Public-disk-relative asset. realpath() + prefix check keeps a
        // crafted variant key from walking out of public/.
        $path = realpath(public_path(ltrim($value, '/')));
        $base = realpath(public_path());
        if (!$path || !$base || !str_starts_with($path, $base) || !is_file($path)) return null;
        $bytes = @file_get_contents($path);
        if ($bytes === false || $bytes === '') return null;

        return [$bytes, strtolower(pathinfo($path, PATHINFO_EXTENSION) ?: 'png')];
    }

    return null;
}

/** Add one image under $entryWithoutExt; returns false when there is nothing to add. */
private function zipAddImage(\ZipArchive $zip, string $entryWithoutExt, $value): bool
{
    $resolved = $this->resolveImageBytes($value);
    if (!$resolved) return false;

    return $zip->addFromString($entryWithoutExt . '.' . $resolved[1], $resolved[0]);
}

/** First of several candidate values that actually resolves to image bytes. */
private function resolveFirstImage(array $candidates): ?array
{
    foreach ($candidates as $c) {
        $resolved = $this->resolveImageBytes($c);
        if ($resolved) return $resolved;
    }
    return null;
}

/**
 * Make the exported sheet self-contained. Customer uploads are already
 * data URLs; only the generated /images/… diagrams point at the app, and
 * those would 404 once the file is opened from disk.
 */
private function inlineSheetImages(string $html): string
{
    return (string) preg_replace_callback(
        '#src="(/[^"?]+\.(?:png|jpe?g|gif|webp|svg))"#i',
        function ($m) {
            $resolved = $this->resolveImageBytes($m[1]);
            if (!$resolved) return $m[0];
            $mime = $resolved[1] === 'svg' ? 'svg+xml' : ($resolved[1] === 'jpg' ? 'jpeg' : $resolved[1]);

            return 'src="data:image/' . $mime . ';base64,' . base64_encode($resolved[0]) . '"';
        },
        $html
    );
}

/** "carton_packing" → "Carton-Packing" */
private function prettyKey($key): string
{
    return $this->safeFileName(ucwords(str_replace(['_', '-'], ' ', (string) $key)), 'Item');
}

/**
 * Embellishment: per side, the customer's original artwork files AND the
 * full garment showing them placed. The placed view only exists as CSS on
 * the sheet, so it is composited here with GD using the same geometry
 * (a square canvas treated as config('techpack.placement_canvas_cm') wide,
 * artwork positioned/sized as a fraction of it, rotated about its own
 * top-left corner). If GD is unavailable the artwork and a plain-text
 * placement list still ship — nothing fails.
 */
private function zipAddEmbellishment(\ZipArchive $zip, string $dir, $emb, array $data, array $previews = []): void
{
    $emb   = is_array($emb) ? $emb : [];
    $sides = ['front' => 'Front', 'back' => 'Back', 'sleeveRight' => 'Right-Sleeve', 'sleeveLeft' => 'Left-Sleeve'];

    // Only Front/Back have a garment photo on this payload — step-4.js
    // resolves the sleeve backgrounds from SLEEVE_IMAGE_RULES, data the
    // sheet never receives — so sleeves ship artwork + measurements only.
    $variant  = is_array($data['variant'] ?? null) ? $data['variant'] : [];
    $garments = [
        'front' => [$variant['frontImg'] ?? null, $data['product']->techpack_front_image ?? null],
        'back'  => [$variant['backImg'] ?? null],
    ];

    $canvasCm = (float) config('techpack.placement_canvas_cm', 55) ?: 55.0;
    $fmt = fn ($v) => is_numeric($v) ? rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') : '—';

    foreach ($sides as $key => $side) {
        $designs = array_values(array_filter((array) ($emb[$key] ?? []), 'is_array'));
        if (!$designs) continue;

        $sideDir = $dir . $side . '/';
        $lines   = [
            $side . ' — artwork placement',
            'Positions and sizes are in cm, measured from the top-left corner of a '
                . $fmt($canvasCm) . 'cm reference square (the builder canvas).',
            '',
        ];

        $n = 0;
        foreach ($designs as $d) {
            $n++;

            // FIX: $d['name'] / $d['printingType'] can arrive as an array
            // (duplicate/nested form field from the editor). Casting an
            // array with (string) throws "Array to string conversion" and
            // crashes the whole download. Coerce to a plain string first,
            // falling back to '' for anything non-scalar.
            $nameRaw = is_scalar($d['name'] ?? null) ? (string) $d['name'] : '';
            $label   = trim($nameRaw) !== '' ? trim($nameRaw) : 'Artwork ' . $n;

            $stem  = $n . '-' . $this->safeFileName($label, 'Artwork-' . $n);
            $this->zipAddImage($zip, $sideDir . $stem . '-original-artwork', $d['image'] ?? null);

            $printingTypeRaw = is_scalar($d['printingType'] ?? null) ? (string) $d['printingType'] : '';

            $lines[] = $n . '. ' . $label;
            $lines[] = '   Application  : ' . (trim($printingTypeRaw) !== ''
                ? ucwords(str_replace(['_', '-'], ' ', $printingTypeRaw))
                : 'Not specified');
            $lines[] = '   Size (W x H) : ' . $fmt($d['widthCm'] ?? null) . ' x ' . $fmt($d['heightCm'] ?? null) . ' cm';
            $lines[] = '   From top-left: H ' . $fmt($d['horizontalCm'] ?? null) . ' / V ' . $fmt($d['verticalCm'] ?? null) . ' cm';
            $lines[] = '   Rotation     : ' . $fmt($d['rotation'] ?? 0) . ' deg';
            $lines[] = '';
        }

        // Reuses the preview the caller already composited, so GD runs once
        // per side no matter how many places the image ends up in.
        $preview = $previews[$key] ?? $this->compositePlacement($garments[$key] ?? [], $designs, $canvasCm);
        if ($preview !== null) {
            $zip->addFromString($sideDir . $side . '-placed-on-garment.png', $preview);
        }
        $zip->addFromString($sideDir . 'Placement.txt', implode("\n", $lines));
    }

    // Reference-only uploads are stored as file NAMES only (no bytes), so
    // they are listed rather than exported.
    $refs  = is_array($emb['referenceOnlyFiles'] ?? null) ? $emb['referenceOnlyFiles'] : [];
    $names = [];
    foreach ($sides as $key => $side) {
        foreach (array_filter((array) ($refs[$key] ?? []), 'is_scalar') as $fn) {
            $names[] = str_replace('-', ' ', $side) . ': ' . $fn;
        }
    }
    if ($names) {
        $zip->addFromString(
            $dir . 'Reference-Only-Files.txt',
            "Files the customer supplied for reference only (not placed on the garment):\n\n"
                . implode("\n", $names) . "\n"
        );
    }
}

/** Packaging & finishing: every customer upload, grouped by section. */
private function zipAddPackaging(\ZipArchive $zip, string $dir, $packaging): void
{
    $packaging = is_array($packaging) ? $packaging : [];
    $sections  = is_array($packaging['sections'] ?? null) ? $packaging['sections'] : [];
    $basic     = is_array($packaging['basicPackingSet'] ?? null) ? $packaging['basicPackingSet'] : [];

    foreach ($sections as $secKey => $items) {
        $this->zipAddPackagingItems($zip, $dir . $this->prettyKey($secKey) . '/', $items);
    }
    foreach ($basic as $prod => $items) {
        if ($prod === 'activeProduct' || !is_array($items)) continue;   // marker, not a set
        $this->zipAddPackagingItems($zip, $dir . 'Basic-Packing-Set/' . $this->prettyKey($prod) . '/', $items);
    }
}

private function zipAddPackagingItems(\ZipArchive $zip, string $dir, $items): void
{
    foreach ((array) $items as $key => $v) {
        if (!is_array($v)) continue;   // bare booleans are catalogue picks with no upload
        $this->zipAddImage(
            $zip,
            $dir . $this->prettyKey($key) . '-' . $this->safeFileName($v['uploadName'] ?? '', 'Upload'),
            $v['uploadDataUrl'] ?? null
        );
    }
}

// ── GD placement compositor ─────────────────────────────────────────

/**
 * Reproduce the sheet's CSS placement preview as a flat PNG.
 * Returns null (silently) when GD is missing or no garment photo exists.
 */
private function compositePlacement(array $garmentCandidates, array $designs, float $canvasCm): ?string
{
    if (!function_exists('imagecreatefromstring') || !function_exists('imagecopyresampled')) return null;
    if ($canvasCm <= 0) return null;

    $g = $this->resolveFirstImage($garmentCandidates);
    if (!$g) return null;

    $garment = @imagecreatefromstring($g[0]);
    if (!$garment) return null;

    $side   = 1000;                                   // print-friendly square
    $canvas = imagecreatetruecolor($side, $side);
    imagealphablending($canvas, true);
    imagesavealpha($canvas, true);
    imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));

    // object-fit:contain, centered — exactly like .emb-mockup-garment
    $this->drawContain($canvas, $garment, 0, 0, $side, $side);
    imagedestroy($garment);

    $frac = fn ($cm) => is_numeric($cm) ? ((float) $cm / $canvasCm) : 0.0;
    $drew = false;

    foreach ($designs as $d) {
        $art = $this->resolveImageBytes($d['image'] ?? null);
        if (!$art) continue;
        $sprite = @imagecreatefromstring($art[0]);
        if (!$sprite) continue;

        $bw = (int) round($frac($d['widthCm'] ?? null) * $side);
        $bh = (int) round($frac($d['heightCm'] ?? null) * $side);
        if ($bw < 1 || $bh < 1) { imagedestroy($sprite); continue; }

        $bx = (int) round($frac($d['horizontalCm'] ?? null) * $side);
        $by = (int) round($frac($d['verticalCm'] ?? null) * $side);

        $box = imagecreatetruecolor($bw, $bh);
        imagealphablending($box, false);
        imagesavealpha($box, true);
        $clear = imagecolorallocatealpha($box, 0, 0, 0, 127);
        imagefill($box, 0, 0, $clear);
        imagealphablending($box, true);
        $this->drawContain($box, $sprite, 0, 0, $bw, $bh);
        imagedestroy($sprite);

        $deg = is_numeric($d['rotation'] ?? null) ? (float) $d['rotation'] : 0.0;
        $rot = null;
        if (abs($deg) >= 0.01 && function_exists('imagerotate')) {
            // CSS deg is clockwise, imagerotate is counter-clockwise.
            $rot = @imagerotate($box, -$deg, $clear);
        }

        if ($rot) {
            imagealphablending($rot, true);
            imagesavealpha($rot, true);
            $rw = imagesx($rot);
            $rh = imagesy($rot);
            // transform-origin:top-left keeps (bx,by) fixed, so drop the
            // rotated sprite where the box's centre rotated to.
            $rad = deg2rad($deg);
            $cx  = ($bw / 2) * cos($rad) - ($bh / 2) * sin($rad);
            $cy  = ($bw / 2) * sin($rad) + ($bh / 2) * cos($rad);
            imagecopy($canvas, $rot, (int) round($bx + $cx - $rw / 2), (int) round($by + $cy - $rh / 2), 0, 0, $rw, $rh);
            imagedestroy($rot);
        } else {
            imagecopy($canvas, $box, $bx, $by, 0, 0, $bw, $bh);
        }

        imagedestroy($box);
        $drew = true;
    }

    if (!$drew) { imagedestroy($canvas); return null; }

    ob_start();
    imagepng($canvas);
    $bytes = ob_get_clean();
    imagedestroy($canvas);

    return $bytes !== false && $bytes !== '' ? $bytes : null;
}

/** Draw $src into the $w×$h box at ($x,$y), preserving aspect ratio, centered. */
private function drawContain($dst, $src, int $x, int $y, int $w, int $h): void
{
    $sw = imagesx($src);
    $sh = imagesy($src);
    if ($sw < 1 || $sh < 1) return;

    $scale = min($w / $sw, $h / $sh);
    $tw    = max(1, (int) round($sw * $scale));
    $th    = max(1, (int) round($sh * $scale));

    imagecopyresampled(
        $dst, $src,
        $x + (int) round(($w - $tw) / 2), $y + (int) round(($h - $th) / 2),
        0, 0, $tw, $th, $sw, $sh
    );
}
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

    $samplingInvoices = Quotation::with(['product' => fn ($p) => $p->withoutTechpackBlobs(), 'product.user.profile'])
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

    $productionInvoices = ProductionQuotation::with(['product' => fn ($p) => $p->withoutTechpackBlobs(), 'product.user.profile'])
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

    $products = Product::withoutTechpackBlobs()->with('user.profile')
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

    $products = Product::withoutTechpackBlobs()->with('user.profile')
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

    $products = Product::withoutTechpackBlobs()->with('user.profile')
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