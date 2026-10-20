<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Mail\BillingPinOtpMail;
use App\Models\BillingPinOtp;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class BillingPinController extends Controller
{
    /**
     * Step 1 of setting/changing the PIN: email a fresh 6-digit code.
     * Called from the Settings panel when the owner clicks
     * "Set Billing PIN" / "Change Billing PIN".
     */
    public function sendOtp(Request $request)
    {
        $user = $request->user();

        // Only one live code per user at a time.
        BillingPinOtp::where('user_id', $user->id)->delete();

        $otp = random_int(100000, 999999);

        BillingPinOtp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new BillingPinOtpMail($otp));

        return response()->json([
            'ok'      => true,
            'message' => 'A verification code has been sent to your email.',
        ]);
    }

    /**
     * Step 2: verify the OTP and, only if it's valid and unexpired, save the
     * new PIN. The PIN can never be set or changed without a correct, live
     * OTP — there is no path to this that skips sendOtp().
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
            'pin' => ['required', 'digits:6', 'confirmed'], // expects pin_confirmation
        ], [
            'pin.confirmed' => 'The PIN and its confirmation do not match.',
        ]);

        $user = $request->user();

        $otpRecord = BillingPinOtp::where('user_id', $user->id)
            ->where('otp', $data['otp'])
            ->first();

        if (!$otpRecord) {
            return response()->json(['ok' => false, 'message' => 'Invalid verification code.'], 422);
        }

        if (now()->greaterThan($otpRecord->expires_at)) {
            return response()->json(['ok' => false, 'message' => 'Verification code has expired. Please request a new one.'], 422);
        }

        $profile = $user->profile ?: UserProfile::firstOrCreate(['user_id' => $user->id]);
        $profile->billing_pin_hash  = Hash::make($data['pin']);
        $profile->billing_pin_set_at = now();
        $profile->save();

        // Code is single-use.
        BillingPinOtp::where('user_id', $user->id)->delete();

        // Force re-entry of the new PIN next time Billing is opened, even in
        // the current session.
        session()->forget('billing_unlocked');

        return response()->json([
            'ok'      => true,
            'message' => 'Your Billing PIN has been saved.',
        ]);
    }

    /**
     * Called from the Billing-tab lock screen. Verifies the PIN and, if
     * correct, flags this session as unlocked — CheckBillingPinUnlock reads
     * this flag on every load of the Billing tab.
     */
    public function unlock(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'digits:6'],
        ]);

        $profile = $request->user()->profile;

        // No PIN set on the account — nothing to unlock, let it through.
        if (!$profile || !$profile->hasBillingPin()) {
            session(['billing_unlocked' => true]);
            return response()->json(['ok' => true]);
        }

        if (!Hash::check($request->pin, $profile->billing_pin_hash)) {
            return response()->json(['ok' => false, 'message' => 'Incorrect PIN.'], 422);
        }

        session(['billing_unlocked' => true]);

        return response()->json(['ok' => true]);
    }

    /**
     * Called from the dashboard JS the moment the user switches away from
     * the Billing tab, so coming back to it always asks for the PIN again.
     */
    public function lock(Request $request)
    {
        session()->forget('billing_unlocked');

        return response()->json(['ok' => true]);
    }
}
