<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OauthProvider;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

class GoogleController extends Controller
{
    /**
     * Redirect to Google consent screen.
     */
    public function redirect()
    {
        // Fix: make sure socialite is installed:
        // composer require laravel/socialite
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google callback.
     *
     * Scenarios:
     *   A) Returning OAuth user       → log in
     *   B) Email already in users     → link the OAuth record, log in
     *   C) Brand-new user             → create user + profile + OAuth record, log in
     */
    public function callback()
    {
        try {
            /** @var SocialiteUser $googleUser */
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback error', ['message' => $e->getMessage()]);
            return redirect()->route('login')
                ->withErrors(['email' => 'Google authentication failed. Please try again.']);
        }

        DB::beginTransaction();
        try {
            // (A) Existing OAuth record
            $oauthRecord = OauthProvider::where('provider', 'google')
                ->where('provider_user_id', $googleUser->getId())
                ->first();

            if ($oauthRecord) {
                $this->refreshToken($oauthRecord, $googleUser);
                DB::commit();
                return $this->loginAndRedirect($oauthRecord->user);
            }

            // (B) Email already registered — link OAuth to existing account
            $user = User::where('email', strtolower($googleUser->getEmail()))->first();

            if ($user && ! $user->is_confirmed) {
    $user->update([
        'is_confirmed' => true,
        'email_verified_at' => now(),
    ]);
}

            if (! $user) {
                // (C) Brand new user — create account
               $user = User::create([
    'email'             => strtolower($googleUser->getEmail()),
    'password'          => null,
    'role_id'           => 1,
    'email_verified_at' => now(),
    'is_active'         => true,
    'is_confirmed'      => true,
]);
                $nameParts = explode(' ', $googleUser->getName() ?? '', 2);

                UserProfile::create([
                    'user_id'    => $user->id,
                    'first_name' => $nameParts[0] ?? 'User',
                    'last_name'  => $nameParts[1] ?? '',
                    'brand_name' => '',
                    'avatar_url' => $googleUser->getAvatar(),
                ]);
            }

            OauthProvider::create([
                'user_id'          => $user->id,
                'provider'         => 'google',
                'provider_user_id' => $googleUser->getId(),
                'access_token'     => encrypt($googleUser->token),
                'refresh_token'    => $googleUser->refreshToken
                                        ? encrypt($googleUser->refreshToken)
                                        : null,
                'token_expires_at' => $googleUser->expiresIn
                                        ? now()->addSeconds($googleUser->expiresIn)
                                        : null,
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Google OAuth user creation failed', ['error' => $e->getMessage()]);
            return redirect()->route('login')
                ->withErrors(['email' => 'Could not complete sign-in. Please try again.']);
        }

        return $this->loginAndRedirect($user);
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private function refreshToken(OauthProvider $record, SocialiteUser $googleUser): void
    {
        $record->update([
            'access_token'     => encrypt($googleUser->token),
            'refresh_token'    => $googleUser->refreshToken
                                    ? encrypt($googleUser->refreshToken)
                                    : $record->refresh_token,
            'token_expires_at' => $googleUser->expiresIn
                                    ? now()->addSeconds($googleUser->expiresIn)
                                    : null,
        ]);
    }

    private function loginAndRedirect(User $user)
    {
        if (! $user->is_active) {
            return redirect()->route('login')
                ->withErrors(['email' => 'This account has been deactivated.']);
        }

        Auth::login($user, true);

        // Fix: use request() helper — no Request injection needed in private method
        request()->session()->regenerate();

        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);

        // Goes to /dashboard which calls redirectToDashboard() for role routing
        return redirect()->route('dashboard');
    }
}
