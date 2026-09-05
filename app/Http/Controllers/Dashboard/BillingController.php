<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        // Pending payment  → procurement_status = 'billing'
        // Paid (receipt)   → procurement_status = 'production'
        //   (same source of truth the Faculty Dashboard uses: a billing card is
        //    "Paid" once its procurement_status becomes 'production'.)
        // Still scoped to the authenticated user so users only ever see their own
        // billing / payment records.
        $billingProducts = Product::where('user_id', Auth::id())
            ->withoutTechpackBlobs()
            ->with(['quotations', 'productionQuotations'])
            ->whereIn('procurement_status', ['billing', 'production'])
            ->orderByDesc('updated_at')
            ->get();

        // If NOT a Turbo Frame request → return full layout with tab pre-selected
        if (!$request->hasHeader('Turbo-Frame')) {
            return $this->fullDashboard('billing', ['billingProducts' => $billingProducts]);
        }

        // Turbo Frame request → return partial only
        return view('userdash-partials.billing', [
            'billingProducts' => $billingProducts,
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