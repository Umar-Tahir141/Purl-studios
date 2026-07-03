<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Quotation;

class FacultyDashboardController extends Controller
{
    /**
     * Faculty dashboard shell — Dashboard tab stats + placeholders for the
     * Products / Chat turbo-frame tabs (same pattern as BrandDashboardController::index()).
     */
    public function index()
    {
        // NOTE: adjust this to however BrandDashboardController resolves $profile
        // (e.g. Auth::user()->profile) — kept as Auth::user() here since the
        // faculty user's profile source wasn't shown to me.
        $profile = Auth::user();
        $user    = Auth::user();

        $productsCount = Product::count();

        // NOTE: your Product status values are pending/request_quote/quotation/
        // sampling/production — 'draft' and 'complete' never existed as actual
        // statuses, so these counts were always 0. Adjusted to match reality.
        $pendingCount  = Product::where('status', 'pending')->count();
        $completeCount = Product::whereIn('status', ['quotation', 'sampling', 'production'])->count();

        $brandsCount   = User::whereHas('role', fn ($q) => $q->where('name', 'user'))->count();

        return view('facultydash', [
            'profile'       => $profile,
            'user'          => $user,
            'productsCount' => $productsCount,
            'pendingCount'  => $pendingCount,
            'completeCount' => $completeCount,
            'brandsCount'   => $brandsCount,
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
    public function updateProductStatus(Request $request, Product $product)
    {
        $request->validate([
            'status' => 'required|in:pending,request_quote,quotation,sampling,production',
        ]);

        $product->update(['status' => $request->status]);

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
    public function storeQuote(Request $request, Product $product)
    {
        $data = $request->validate([
            'items'               => 'required|array|min:1',
            'items.*.label'       => 'required|string|max:150',
            'items.*.asset_name'  => 'required|string|max:150',
            'items.*.price'       => 'required|numeric|min:0',
        ]);

        $total = collect($data['items'])->sum('price');

        foreach ($data['items'] as $item) {
            Quotation::create([
                'product_id'  => $product->id,
                'user_id'     => $product->user_id,
                'status'      => 'sent',
                'label'       => $item['label'],
                'asset_name'  => $item['asset_name'],
                'price'       => $item['price'],
                'total_price' => $total,
            ]);
        }

        $product->update(['status' => 'quotation']);

        return response()->json([
            'success' => true,
            'status'  => $product->status,
            'label'   => $product->status_label,
            'class'   => $product->status_class,
            'total'   => $total,
        ]);
    }
}