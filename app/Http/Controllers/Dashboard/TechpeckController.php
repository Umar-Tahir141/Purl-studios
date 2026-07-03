<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TechpeckController extends Controller
{
    /**
     * Show the Tech Pack builder for a brand-new product
     * (used when the user clicks "Build from scratch" before a product exists).
     *
     * GET /dashboard/products/techpack?collection_id=123
     */
    public function create(Request $request): View
    {
        $collectionId = $request->query('collection_id');

        // Make sure the pre-selected collection actually belongs to this user
        $collection = null;
        if ($collectionId) {
            $collection = Collection::where('id', $collectionId)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('userdash-partials.techpeck', [
            'product'      => null,
            'collectionId' => $collection?->id,
        ]);
    }

    /**
     * Show the Tech Pack builder for an existing product.
     *
     * GET /dashboard/products/{product}/techpack
     */
    public function show(Product $product): View
    {
        $this->authorizeProduct($product);

        $product->load('collection');

        return view('userdash-partials.techpeck', [
            'product'      => $product,
            'collectionId' => $product->collection_id,
        ]);
    }

    /**
     * Save/update a single tech pack section (Bill of Material, Measurements, etc.)
     * Called via AJAX from techpeck.js when a tab's data is submitted.
     *
     * POST /dashboard/products/{product}/techpack/{section}
     */
    public function saveSection(Request $request, Product $product, string $section): JsonResponse
    {
        $this->authorizeProduct($product);

        $allowedSections = [
            'bom',
            'measurements',
            'washes',
            'construction',
            'embellishments',
            'labels',
        ];

        if (! in_array($section, $allowedSections, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid tech pack section.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validated = $request->validate([
            'data' => ['required', 'array'],
        ]);

        // Store however your schema is set up — e.g. a JSON column per section
        // on the products table, or a related techpack_sections table.
        //
        // Simple approach (JSON column named techpack_{section} on products table):
        $product->update([
            "techpack_{$section}" => $validated['data'],
        ]);

        return response()->json([
            'success'  => true,
            'message'  => ucfirst($section) . ' saved.',
            'progress' => $this->calculateProgress($product),
        ]);
    }

    /**
     * Mark the whole tech pack as complete (used by the "Finish" button).
     *
     * POST /dashboard/products/{product}/techpack/complete
     */
    public function complete(Product $product): JsonResponse
    {
        $this->authorizeProduct($product);

        $product->update(['status' => 'complete']);

        return response()->json([
            'success' => true,
            'message' => 'Tech pack marked as complete.',
            'status'  => $product->status,
        ]);
    }

    /**
     * Ensure the authenticated user owns this product before allowing access.
     */
    protected function authorizeProduct(Product $product): void
    {
        abort_unless($product->user_id === Auth::id(), 403, 'You do not have access to this product.');
    }

    /**
     * Rough completion percentage across the 6 tech pack sections.
     */
    protected function calculateProgress(Product $product): int
    {
        $sections = ['bom', 'measurements', 'washes', 'construction', 'embellishments', 'labels'];

        $filled = collect($sections)->filter(function ($section) use ($product) {
            return ! empty($product->{"techpack_{$section}"});
        })->count();

        return (int) round(($filled / count($sections)) * 100);
    }
}