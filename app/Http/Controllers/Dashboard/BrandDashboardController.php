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

class BrandDashboardController extends Controller
{
     public function index(Request $request) // <-- ADD Request parameter
    {
        $user = Auth::user();
        $userId = $user->id;

        $profile = $user->profile;

        $productsCount = Product::where('user_id', $userId)->count();
        $quotationsCount = Quotation::where('user_id', $userId)->count();
        $samplesCount = Sample::where('user_id', $userId)->count();
        $productionCount = ProductionOrder::where('user_id', $userId)->count();

        return view('userdashfull', [
            'user' => $user,
            'profile' => $profile,
            'productsCount' => $productsCount,
            'quotationsCount' => $quotationsCount,
            'samplesCount' => $samplesCount,
            'productionCount' => $productionCount,
            'initialTab'    => $request->query('tab', 'dashboard'),   // <-- ADD THIS
            'initialScreen' => $request->query('screen'),             // <-- ADD THIS
        ]);
    }

  public function products()
{
    $userId = Auth::id();

    $collections = ProductCollection::where('user_id', $userId)
        ->with(['products' => function ($q) {
            $q->with([
                'quotations',
                'samples',
                'productionOrders'
            ])->latest();
        }])
        ->latest()
        ->get();


    $uncollected = Product::where('user_id', $userId)
        ->with([
            'quotations',
            'samples',
            'productionOrders'
        ])
        ->whereNull('collection_id')
        ->latest()
        ->get();


    return view('userdash-partials.products', compact(
        'collections',
        'uncollected'
    ));
}

public function download(Product $product)
{
    abort_if($product->user_id !== Auth::id(), 403);

    if (!$product->file_path) {
        abort(404);
    }

    return Storage::disk('public')->download(
        $product->file_path,
        $product->file_original_name ?? basename($product->file_path)
    );
}
   

}