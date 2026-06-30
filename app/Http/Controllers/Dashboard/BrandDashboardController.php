<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Sample;
use App\Models\ProductionOrder;
use Illuminate\Support\Facades\Auth;

class BrandDashboardController extends Controller
{
    public function index()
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
        ]);
    }
}