<?php
// app/Http/Controllers/Dashboard/ProductionQuoteController.php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductionQuoteController extends Controller
{
    public function index()
    {
        $productionQuoteProducts = Product::where('user_id', Auth::id())
            ->withoutTechpackBlobs()
            ->where('procurement_status', 'production_quote')
            ->orderByDesc('updated_at')
            ->get();

        return view('userdash-partials.production-quote', [
            'productionQuoteProducts' => $productionQuoteProducts,
        ]);
    }
}