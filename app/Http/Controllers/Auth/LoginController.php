<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Attempt login with throttling (5 tries / 60s per email+IP combo).
     */
    public function login(LoginRequest $request)
    {
        $this->ensureNotThrottled($request);

        $credentials = [
            'email'     => strtolower($request->input('email')),
            'password'  => $request->input('password'),
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey($request));

            DB::table('login_attempts')->insert([
                'email'        => $credentials['email'],
                'ip_address'   => $request->ip(),
                'success'      => false,
                'attempted_at' => now(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));
        $request->session()->regenerate();

        // Fix: assign to variable first — chaining ->update() directly on
        // Auth::user() causes "method on null" errors in some Laravel 10 versions
        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);

        DB::table('login_attempts')->insert([
            'email'        => $credentials['email'],
            'ip_address'   => $request->ip(),
            'success'      => true,
            'attempted_at' => now(),
        ]);

        // Load user role
$user->loadMissing('role');

$roleName = $user->role ? $user->role->name : 'user';


switch ($roleName) {

    case 'admin':
        return redirect()->route('admin.dashboard');

    case 'manufacturer':
        return redirect()->route('manufacturer.dashboard');

    case 'faculty':
        return redirect()->route('faculty.dashboard');

    case 'user':
    default:
        return redirect()->route('user.dashboard');
}
    }

    /**
     * Central role-based dashboard redirect.
     * Called by GET /dashboard route after login.
     */
    public function redirectToDashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        // Fix: load() returns a Collection, not the model.
        // Use loadMissing() on the model itself instead.
        $user->loadMissing('role');

        $roleName = $user->role ? $user->role->name : 'user';

        // Fix: match() is PHP 8.0+ — safe on your PHP 8.2.
        // Written as if/elseif for maximum compatibility and clarity.
        if ($roleName === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($roleName === 'manufacturer') {
            return redirect()->route('manufacturer.dashboard');
        } elseif ($roleName === 'faculty') {
            return redirect()->route('faculty.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    /**
     * Logout — always redirects to nav-hero.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // -------------------------------------------------------------------------
    // Throttle helpers
    // -------------------------------------------------------------------------

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('email')) . '|' . $request->ip()
        );
    }

    protected function ensureNotThrottled(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
        ]);
    }
}
