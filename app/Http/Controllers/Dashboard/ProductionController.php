<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $productionProducts = Product::where('user_id', Auth::id())
            ->withoutTechpackBlobs()
            ->where('procurement_status', 'production')
            ->orderByDesc('updated_at')
            ->get();

        // If NOT a Turbo Frame request → return full layout with tab pre-selected
        if (!$request->hasHeader('Turbo-Frame')) {
            return $this->fullDashboard('production', ['productionProducts' => $productionProducts]);
        }

        // Turbo Frame request → return partial only
        return view('userdash-partials.production', [
            'productionProducts' => $productionProducts,
        ]);
    }

    /**
     * Helper: return full dashboard layout with a specific tab active
     */
    private function fullDashboard(string $tab, array $extraData = [])
    {
        $user = Auth::user();
        $userId = $user->id;
        $profile = $user->profile;

        $productsCount = Product::where('user_id', $userId)->count();
        $quotationsCount = \App\Models\Quotation::where('user_id', $userId)->count();
        $samplesCount = \App\Models\Sample::where('user_id', $userId)->count();
        $productionCount = \App\Models\ProductionOrder::where('user_id', $userId)->count();

        return view('userdashfull', array_merge([
            'user' => $user,
            'profile' => $profile,
            'productsCount' => $productsCount,
            'quotationsCount' => $quotationsCount,
            'samplesCount' => $samplesCount,
            'productionCount' => $productionCount,
            'initialTab'    => $tab,
            'initialScreen' => null,
        ], $extraData));
    }
}