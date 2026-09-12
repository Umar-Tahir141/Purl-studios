<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Sample;
use App\Models\ProductionOrder;
use Illuminate\Support\Facades\Auth;
use App\Models\ProductCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Support\Uploads;

class BrandDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;
        $profile = $user->profile;

        $productsCount   = Product::where('user_id', $userId)->count();
        $quotationsCount = Quotation::where('user_id', $userId)->count();

        // ── FIX: Sampling / Production / Billing are tracked via
        // Product.procurement_status (the tab-selector column), not via
        // the separate Sample / ProductionOrder tables — those aren't
        // populated for every product, which is why these were showing 0. ──
        $samplesCount    = Product::where('user_id', $userId)->where('procurement_status', 'sampling')->count();
        $productionCount = Product::where('user_id', $userId)->where('procurement_status', 'production')->count();
        $billingCount    = Product::where('user_id', $userId)->where('procurement_status', 'billing')->count();

        return view('userdashfull', [
            'user' => $user,
            'profile' => $profile,
            'productsCount' => $productsCount,
            'quotationsCount' => $quotationsCount,
            'samplesCount' => $samplesCount,
            'productionCount' => $productionCount,
            'billingCount' => $billingCount,
            'initialTab'    => $request->query('tab', 'dashboard'),
            'initialScreen' => $request->query('screen'),
        ]);
    }

    public function products()
    {
        $userId = Auth::id();

        // The product cards render entirely from products.* columns — the
        // quotations / samples / productionOrders relations were eager loaded
        // but never read by any view (6 wasted whereIn queries per load), and
        // withoutTechpackBlobs() keeps the seven multi-megabyte JSONB step
        // columns out of the list hydration.
        $collections = ProductCollection::where('user_id', $userId)
            ->with(['products' => function ($q) {
                $q->withoutTechpackBlobs()->latest();
            }])
            ->latest()
            ->get();

        $uncollected = Product::where('user_id', $userId)
            ->withoutTechpackBlobs()
            ->whereNull('collection_id')
            ->latest()
            ->get();

        return view('userdash-partials.products', compact('collections', 'uncollected'));
    }

    public function download(Product $product)
    {
        abort_if($product->user_id !== Auth::id(), 403);

        if (!$product->file_path) {
            abort(404);
        }

        return Storage::disk(Uploads::disk())->download(
            $product->file_path,
            $product->file_original_name ?? basename($product->file_path)
        );
    }
}