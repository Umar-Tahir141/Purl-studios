<?php
// app/Http/Controllers/Dashboard/SamplingController.php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class SamplingController extends Controller
{
    public function index()
    {
       $samplingProducts = Product::where('user_id', Auth::id())
    ->where(function ($query) {
        $query->where('procurement_status', 'sampling')
              ->orWhereIn('production_quote_status', ['pending', 'under_review']);
    })
    ->orderByDesc('updated_at')
    ->get();

        return view('userdash-partials.sample', [
            'samplingProducts' => $samplingProducts,
        ]);
    }
}