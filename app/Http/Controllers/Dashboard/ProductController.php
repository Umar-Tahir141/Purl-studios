<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Events\ProductStatusUpdated;
use App\Events\ProductCreated;
use App\Services\NotificationService;
use App\Support\Uploads;


class ProductController extends Controller
{
    // ─── COLLECTIONS ──────────────────────────────────────────────────────────

    public function storeCollection(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:120']);

        $col = ProductCollection::create([
            'user_id' => Auth::id(),
            'name'    => $data['name'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'collection' => $col]);
        }
        return back()->with('success', 'Collection created.');
    }

    public function updateCollection(Request $request, ProductCollection $collection)
    {
        $this->authorizeOwner($collection);
        $data = $request->validate(['name' => 'required|string|max:120']);
        $collection->update(['name' => $data['name']]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'collection' => $collection]);
        }
        return back()->with('success', 'Collection updated.');
    }

   public function destroyCollection(Request $request, ProductCollection $collection)
{
    $this->authorizeOwner($collection);

    foreach ($collection->products as $product) {

        // Delete physical file
        $this->deleteProductFile($product);

        // Delete product database record
        $product->delete();
    }

    // Delete collection
    $collection->delete();

    if ($request->expectsJson()) {
        return response()->json(['success' => true]);
    }

    return back()->with('success', 'Collection deleted.');
}
    // ─── PRODUCTS ─────────────────────────────────────────────────────────────

    /**
     * Store "Upload Your Own" product.
     * Saves product info + file to DB and disk.
     */
    public function storeUpload(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'product_type'  => 'required|string|max:100',
            'quantity' => 'required|integer|min:50',
            'gender' => 'nullable|string',
            'description'   => 'nullable|string|max:2000',
            'collection_id' => 'nullable|exists:product_collections,id',
            'file'          => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:20480', // 20 MB
        ]);

        // Verify collection belongs to user
        if (!empty($data['collection_id'])) {
            $this->ensureCollectionOwned($data['collection_id']);
        }

        $file    = $request->file('file');
        $path    = Uploads::store($file, 'products/' . Auth::id());
        $mime    = $file->getMimeType();
        $original = $file->getClientOriginalName();

       $product = Product::create([
    'user_id'            => Auth::id(),
    'collection_id'      => $data['collection_id'] ?? null,
    'name'               => $data['name'],
    'product_type'       => $data['product_type'],
    'quantity'           => $data['quantity'],
    'gender' => $validated['gender'] ?? null,
    'description'        => $data['description'] ?? null,
    'source_type'        => 'upload',
    'file_path'          => $path,
    'file_original_name' => $original,
    'file_mime_type'     => $mime,
    'status'             => 'pending',
]);

event(new ProductCreated($product)); // Web socket: notify faculty grid to insert card live

// NOTIFICATIONS — must never break the save response, so wrap in try/catch
try {
    NotificationService::notifyUser(
        Auth::id(),
        'product_created',
        'Product Created',
        "Your product #{$product->id} was created successfully.",
        $product->id
    );

    $creatorName = trim((Auth::user()->profile->first_name ?? '') . ' ' . (Auth::user()->profile->last_name ?? ''))
        ?: Auth::user()->email;

    NotificationService::notifyAllFaculty(
        'product_created_faculty',
        'New Product',
        "New product #{$product->id} created by {$creatorName}.",
        $product->id
    );
} catch (\Throwable $e) {
    \Log::error('Product-created notification failed: ' . $e->getMessage(), [
        'product_id' => $product->id,
        'trace'      => $e->getTraceAsString(),
    ]);
}

if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'product' => array_merge($product->toArray(), [
            'file_url' => $product->fileUrl(),
            'is_image' => $product->isImage(),
            'is_pdf'   => $product->isPdf(),
            'label'    => $product->status_label,
            'class'    => $product->status_class,
        ]),
    ]);
}
return back()->with('success', 'Product saved.');
    }

    /**
     * Update an existing product.
     */
   public function update(Request $request, Product $product)
{
    $this->authorizeOwner($product);

    $validated = $request->validate([
        'name'          => 'required|string|max:255',
        'product_type'  => 'required|string',
        'quantity'      => 'required|integer|min:50',
        'gender'        => 'required|string',
        'collection_id' => 'nullable|exists:product_collections,id',
        'description'   => 'nullable|string',
        'file'          => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:20480',
        'remove_image'  => 'nullable|boolean',
    ]);

    // Verify the target collection (if changing) belongs to this user
    if (!empty($validated['collection_id'])) {
        $this->ensureCollectionOwned($validated['collection_id']);
    }

    $product->update($validated);

    if ($request->boolean('remove_image')) {
        // delete old file from storage, clear path field
        if ($product->file_path) {
            Storage::disk(Uploads::disk())->delete($product->file_path);
        }
        $product->file_path          = null;
        $product->file_original_name = null;
        $product->file_mime_type     = null;
    }

    if ($request->hasFile('file')) {
        // delete old file
        if ($product->file_path) {
            Storage::disk(Uploads::disk())->delete($product->file_path);
        }

        $file = $request->file('file');
        $path = Uploads::store($file, 'products');

        $product->file_path          = $path;
        $product->file_original_name = $file->getClientOriginalName();
        $product->file_mime_type     = $file->getMimeType();
        $product->source_type        = 'upload';
    }

    $product->save();

    return response()->json([
        'success' => true,
        'product' => array_merge($product->toArray(), [
            'file_url' => $product->fileUrl(),
            'is_image' => $product->isImage(),
            'is_pdf'   => $product->isPdf(),
            'label'    => $product->status_label,
            'class'    => $product->status_class,
        ]),
    ]);
}
    /**
     * Delete a product and its file.
     */
    public function destroy(Request $request, Product $product)
    {
        $this->authorizeOwner($product);
        $this->deleteProductFile($product);
        $product->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Product deleted.');
    }

    // ─── HELPERS ──────────────────────────────────────────────────────────────

    private function authorizeOwner($model): void
    {
        if ($model->user_id !== Auth::id()) {
            abort(403);
        }
    }

    private function ensureCollectionOwned(int $collectionId): void
    {
        $exists = ProductCollection::where('id', $collectionId)
            ->where('user_id', Auth::id())
            ->exists();
        if (!$exists) abort(403, 'Collection not yours.');
    }

    private function deleteProductFile(Product $product): void
    {
        if ($product->file_path) {
            Storage::disk(Uploads::disk())->delete($product->file_path);
        }
    }

// GETTING THE STATUS OF PRODUCT AND RETURNING JSON


  public function requestQuote(Product $product)
{
    $this->authorizeOwner($product);

    if ($product->status !== 'pending') {
        return response()->json([
            'success' => false,
            'status' => $product->status,
        ], 409);
    }

    $product->update(['status' => 'request_quote']);
    event(new ProductStatusUpdated($product));

    try {
        NotificationService::notifyAllFaculty(
            'sample_quote_requested_faculty',
            'Sample Quote Requested',
            "Product #{$product->id} \"{$product->name}\" has requested a sample quote.",
            $product->id
        );
    } catch (\Throwable $e) {
        \Log::error('Sample-quote-requested notification failed: ' . $e->getMessage(), [
            'product_id' => $product->id,
        ]);
    }

    return response()->json([
        'success' => true,
        'status' => $product->status,
        'label' => $product->status_label,
        'class' => $product->status_class,
    ]);
}

// LIVE STATUS CHANGE
// In app/Http/Controllers/Dashboard/ProductController.php
// Replace the entire updateStatus method with this:

public function updateStatus(Request $request, Product $product)
{
    $this->authorizeOwner($product);

    $request->validate([
        'status' => 'required|in:pending,request_quote,quoted,sampling,production'
    ]);

    $oldStatus = $product->status;
    $product->update(['status' => $request->status]);
    event(new ProductStatusUpdated($product));

    // ── TAB BADGE NOTIFICATIONS ─────────────────────────────────────
    if ($request->status !== $oldStatus) {
        try {
            switch ($request->status) {
                case 'quoted':
                    // Product quoted → user needs to pay → billing tab badge
                    NotificationService::notifyUser(
                        $product->user_id,
                        'product_billing',
                        'Quote Ready — Payment Required',
                        "Your product \"{$product->name}\" has been quoted. Proceed to billing to complete payment.",
                        $product->id,
                        'billing'  // ← THIS CREATES THE RED DOT ON BILLING TAB
                    );
                    break;

                case 'sampling':
                    NotificationService::notifyUser(
                        $product->user_id,
                        'product_sampling',
                        'Moved to Sampling',
                        "Your product \"{$product->name}\" has moved to sampling.",
                        $product->id,
                        'sampling'  // ← RED DOT ON SAMPLING TAB
                    );
                    break;

                case 'production':
                    NotificationService::notifyUser(
                        $product->user_id,
                        'product_production',
                        'In Production',
                        "Your product \"{$product->name}\" is now in production.",
                        $product->id,
                        'production'  // ← RED DOT ON PRODUCTION TAB
                    );
                    break;
            }
        } catch (\Throwable $e) {
            \Log::error('Tab badge notification failed: ' . $e->getMessage(), [
                'product_id' => $product->id,
                'status' => $request->status,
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

// LIVE STATUS CHANGE POLLING

public function statusPoll(Request $request)
{
    $ids = collect(explode(',', $request->query('ids', '')))
        ->filter()
        ->map(fn ($id) => (int) $id);

    $products = Product::where('user_id', Auth::id())
        ->whereIn('id', $ids)
        ->get(['id', 'status']);

    return response()->json([
        'success'  => true,
        'products' => $products->map(fn ($p) => [
            'id'     => $p->id,
            'status' => $p->status,
            'label'  => $p->status_label,
            'class'  => $p->status_class,
        ]),
    ]);
}

}