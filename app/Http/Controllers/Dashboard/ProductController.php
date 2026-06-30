<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
            'gender'        => 'required|string|max:50',
            'description'   => 'nullable|string|max:2000',
            'collection_id' => 'nullable|exists:product_collections,id',
            'file'          => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:20480', // 20 MB
        ]);

        // Verify collection belongs to user
        if (!empty($data['collection_id'])) {
            $this->ensureCollectionOwned($data['collection_id']);
        }

        $file    = $request->file('file');
        $path    = $file->store('products/' . Auth::id(), 'public');
        $mime    = $file->getMimeType();
        $original = $file->getClientOriginalName();

        $product = Product::create([
            'user_id'            => Auth::id(),
            'collection_id'      => $data['collection_id'] ?? null,
            'name'               => $data['name'],
            'product_type'       => $data['product_type'],
            'gender'             => $data['gender'],
            'description'        => $data['description'] ?? null,
            'source_type'        => 'upload',
            'file_path'          => $path,
            'file_original_name' => $original,
            'file_mime_type'     => $mime,
            'status'             => 'complete',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'product' => array_merge($product->toArray(), [
                    'file_url' => $product->fileUrl(),
                    'is_image' => $product->isImage(),
                    'is_pdf'   => $product->isPdf(),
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

        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'product_type'  => 'required|string|max:100',
            'gender'        => 'required|string|max:50',
            'description'   => 'nullable|string|max:2000',
            'collection_id' => 'nullable|exists:product_collections,id',
        ]);

        if (!empty($data['collection_id'])) {
            $this->ensureCollectionOwned($data['collection_id']);
        }

        $product->update($data);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'product' => $product->fresh()]);
        }
        return back()->with('success', 'Product updated.');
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
            Storage::disk('public')->delete($product->file_path);
        }
    }
}
