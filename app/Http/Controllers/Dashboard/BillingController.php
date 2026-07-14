<?php
// app/Http/Controllers/Dashboard/BillingController.php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $billingProducts = Product::where('user_id', Auth::id())
            ->where('procurement_status', 'billing')
            ->orderByDesc('updated_at')
            ->get();

        return view('userdash-partials.billing', [
            'billingProducts' => $billingProducts,
        ]);
    }
}