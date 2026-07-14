<?php
// app/Http/Controllers/Dashboard/ProductionController.php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductionController extends Controller
{
    public function index()
    {
        $productionProducts = Product::where('user_id', Auth::id())
            ->where('procurement_status', 'production')
            ->orderByDesc('updated_at')
            ->get();

        return view('userdash-partials.production', [
            'productionProducts' => $productionProducts,
        ]);
    }
}