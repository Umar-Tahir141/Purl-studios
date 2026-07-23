<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower($request->email);
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with that email address.',
            ])->withInput();
        }

        PasswordResetOtp::where('user_id', $user->id)->delete();

        $otp = random_int(100000, 999999);

        PasswordResetOtp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(3),
        ]);

        Mail::to($user->email)->send(new PasswordResetOtpMail($otp));

        session([
            'reset_user_id' => $user->id,
            'reset_email'   => $user->email,
            'reset_step'    => 'otp',
        ]);

        return redirect()->route('password.request');
    }

    public function resendOtp(Request $request)
    {
        $userId = session('reset_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please start again.'], 422);
        }

        PasswordResetOtp::where('user_id', $user->id)->delete();

        $otp = random_int(100000, 999999);

        PasswordResetOtp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(3),
        ]);

        Mail::to($user->email)->send(new PasswordResetOtpMail($otp));

        return response()->json(['success' => true]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('reset_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            return redirect()->route('password.request')->withErrors([
                'otp' => 'Session expired. Please start again.',
            ]);
        }

        $record = PasswordResetOtp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid code.']);
        }

        if (now()->greaterThan($record->expires_at)) {
            return back()->withErrors(['otp' => 'This code has expired.']);
        }

        $record->update(['verified' => true]);

        session(['reset_step' => 'password']);

        return redirect()->route('password.request');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/'],
        ], [
            'password.regex' => 'Password must contain an uppercase letter, a lowercase letter, and a number.',
        ]);

        $userId = session('reset_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user) {
            return redirect()->route('password.request')->withErrors([
                'password' => 'Session expired. Please start again.',
            ]);
        }

        $verified = PasswordResetOtp::where('user_id', $user->id)
            ->where('verified', true)
            ->exists();

        if (!$verified) {
            return redirect()->route('password.request')->withErrors([
                'password' => 'Please verify your code first.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        PasswordResetOtp::where('user_id', $user->id)->delete();
        session()->forget(['reset_user_id', 'reset_email', 'reset_step']);

        return redirect()->route('login')->with('success', 'Your password has been updated. You can log in now.');
    }
}