<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use App\Support\Uploads;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user    = auth()->user();
        $profile = $this->profileFor($user);

        // Drives the "Set Billing PIN" vs "Change Billing PIN" button label.
        $hasBillingPin = $profile->hasBillingPin();

        return view('userdash-partials.setting', compact('user', 'profile', 'hasBillingPin'));
    }

    /**
     * Generic key/value endpoint the Settings panel already posts to (address
     * field + notification toggles). Only whitelisted keys are persisted; any
     * other key keeps the previous no-op behaviour so the toggles still work.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
            'key'   => 'required|string',
            'value' => 'nullable',
        ]);

        $persistable = ['address', 'phone'];

        if (in_array($data['key'], $persistable, true)) {
            $value = is_scalar($data['value'] ?? null) ? trim((string) $data['value']) : '';

            $profile = $this->profileFor(auth()->user());
            $profile->{$data['key']} = $value === '' ? null : $value;
            $profile->save();

            return response()->json(['ok' => true, 'value' => $profile->{$data['key']}]);
        }

        return response()->json(['ok' => true]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096', // 4MB max
        ]);

        $profile = $this->profileFor(auth()->user());
        $previous = $profile->avatar_url;

        // Same convention as ProductController: store on the public disk and
        // keep only the disk-relative path in the DB.
        $path = Uploads::store($request->file('avatar'), 'avatars');

        $profile->avatar_url = $path;
        $profile->save();

        // Drop the superseded file, but never touch an absolute (Google) URL.
        if (is_string($previous) && $previous !== '' && $previous !== $path
            && !preg_match('#^(https?:)?//#i', $previous)) {
            Storage::disk(Uploads::disk())->delete($previous);
        }

        return response()->json(['url' => $profile->avatarSrc()]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password'          => ['required', 'string'],
            'password'                  => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'password.confirmed' => 'The new password and its confirmation do not match.',
        ]);

        $user = auth()->user();

        if (!Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        if (Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Please choose a password different from your current one.',
            ]);
        }

        // Hashed explicitly — the User model deliberately has no password
        // mutator (see the note in App\Models\User) to avoid double-hashing.
        $user->password = Hash::make($data['password']);
        $user->save();

        $profile = $this->profileFor($user);
        $profile->password_changed_at = now();
        $profile->save();

        return response()->json([
            'ok'      => true,
            'message' => 'Your password has been updated.',
        ]);
    }

    /**
     * Settings assumed every user already had a user_profiles row; social /
     * legacy accounts may not, which made saving throw on null.
     */
    private function profileFor($user): UserProfile
    {
        return $user->profile ?: UserProfile::firstOrCreate(['user_id' => $user->id]);
    }
}
