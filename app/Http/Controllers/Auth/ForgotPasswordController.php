<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Three-step password reset: email -> emailed OTP -> new password.
 *
 * The code used to live for three minutes. That is shorter than it sounds:
 * the mail leaves through an external provider, lands in an inbox the person
 * then has to go and open, and by the time they typed the digits back in the
 * row had usually expired. verifyOtp() answered "This code has expired",
 * bounced them to the OTP step, and the view restarted a fresh 60-second
 * lockout before Resend was offered again - so a correct code produced an
 * endless resend loop and the password step was unreachable.
 *
 * Two things changed. The window is now config-driven and generous, and the
 * resend cooldown is anchored to when a code was actually SENT rather than to
 * when the page happened to render, so a failed verification no longer costs
 * the person another minute of waiting.
 */
class ForgotPasswordController extends Controller
{
    private function ttlMinutes(): int
    {
        return max(1, (int) config('auth.password_otp.ttl_minutes', 15));
    }

    private function cooldownSeconds(): int
    {
        return max(0, (int) config('auth.password_otp.resend_cooldown_seconds', 60));
    }

    /**
     * Replaces any outstanding code with a fresh one and mails it.
     */
    private function issueOtp(User $user): void
    {
        PasswordResetOtp::where('user_id', $user->id)->delete();

        $otp = random_int(100000, 999999);

        PasswordResetOtp::create([
            'user_id'    => $user->id,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes($this->ttlMinutes()),
        ]);

        Mail::to($user->email)->send(new PasswordResetOtpMail($otp));

        // Anchors the resend cooldown to the send itself, so a failed
        // verification does not re-lock the Resend button.
        session(['reset_otp_sent_at' => now()->timestamp]);
    }

    public function showForm()
    {
        return view('forgot-password', [
            'resendAfter'     => $this->resendRetryAfter(),
            'resendCooldown'  => $this->cooldownSeconds(),
            'otpTtlMinutes'   => $this->ttlMinutes(),
        ]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with that email address.',
            ])->withInput();
        }

        $this->issueOtp($user);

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

        // Server-side cooldown. The button is hidden client-side too, but the
        // endpoint sends real mail, so it cannot rely on that alone.
        $remaining = $this->resendRetryAfter();

        if ($remaining > 0) {
            return response()->json([
                'success'     => false,
                'retry_after' => $remaining,
                'message'     => "Please wait {$remaining}s before requesting another code.",
            ], 429);
        }

        $this->issueOtp($user);

        return response()->json([
            'success'     => true,
            'retry_after' => $this->cooldownSeconds(),
            'expires_in'  => $this->ttlMinutes(),
        ]);
    }

    /**
     * Seconds left on the resend cooldown; 0 when another code may be sent.
     */
    private function resendRetryAfter(): int
    {
        $sentAt = session('reset_otp_sent_at');

        if (!$sentAt) {
            return 0;
        }

        $elapsed = now()->timestamp - (int) $sentAt;

        return (int) max(0, $this->cooldownSeconds() - $elapsed);
    }

    public function verifyOtp(Request $request)
    {
        // People paste the code out of an HTML email, which can bring spaces
        // or a non-breaking space along with it.
        $request->merge([
            'otp' => preg_replace('/\D/', '', (string) $request->input('otp')),
        ]);

        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Enter the 6-digit code we emailed you.',
            'otp.digits'   => 'The code is 6 digits.',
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
            return back()->withErrors(['otp' => 'That code is not correct. Please check and try again.']);
        }

        if (now()->greaterThan($record->expires_at)) {
            // Let the view offer Resend straight away rather than making the
            // person sit through another cooldown for a code that is already dead.
            session(['reset_otp_sent_at' => null]);

            return back()->withErrors([
                'otp' => 'That code has expired. Send yourself a new one below.',
            ]);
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
        session()->forget(['reset_user_id', 'reset_email', 'reset_step', 'reset_otp_sent_at']);

        return redirect()->route('login')->with('success', 'Your password has been updated. You can log in now.');
    }
}
