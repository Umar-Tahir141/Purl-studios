<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Register this as route middleware (alias: 'billing.pin') and attach it to
 * your existing `dashboard.billing` route only — no changes to your
 * BillingController are needed.
 *
 * - If the account has no billing_pin_hash set: request passes through as
 *   normal (billing opens with no gate).
 * - If a PIN is set and this session hasn't been unlocked (see
 *   BillingPinController@unlock / @lock): returns the lock-screen partial
 *   instead of letting the real billing data load.
 *
 * This is the server-side enforcement — it still protects the data even if
 * someone bypasses the frontend PIN prompt entirely.
 */
class CheckBillingPinUnlock
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $profile = $user?->profile;

        if ($profile && $profile->hasBillingPin() && !session('billing_unlocked')) {
            return response()->view('userdash-partials.billing-locked');
        }

        return $next($request);
    }
}
