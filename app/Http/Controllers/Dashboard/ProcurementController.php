<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProcurementController extends Controller
{
   public function index()
{
    $samplingProducts = Product::where('user_id', Auth::id())
        ->where('status', 'sampling')
        ->whereIn('procurement_status', ['in_process', 'dispatched', 'under_review'])
        ->orderByDesc('updated_at')
        ->get();

    $productionQuotingProducts = Product::where('user_id', Auth::id())
        ->where('status', 'sampling')
        ->where('procurement_status', 'quoted')
        ->orderByDesc('updated_at')
        ->get();

    return view('userdash-partials.procurement', [
        'samplingProducts'           => $samplingProducts,
        'productionQuotingProducts'  => $productionQuotingProducts,
    ]);
}
}