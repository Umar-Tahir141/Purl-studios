<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user    = auth()->user();
        $profile = $user->profile;

        return view('userdash-partials.setting', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'key'   => 'required|string',
            'value' => 'required',
        ]);

        // TODO: persist $request->key / $request->value against the user's settings

        return response()->json(['ok' => true]);
    }

    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:4096', // 4MB max
        ]);

        $user    = auth()->user();
        $profile = $user->profile;

        $path = $request->file('avatar')->store('avatars', 'public');

        $profile->avatar_url = $path;
        $profile->save();

        return response()->json(['url' => asset('storage/' . $path)]);
    }
}