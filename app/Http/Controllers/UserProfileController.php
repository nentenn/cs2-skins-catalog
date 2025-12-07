<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $favoritesCount = $user->favorites()->count();

        return view('profile.index', [
            'user'           => $user,
            'favoritesCount' => $favoritesCount,
        ]);
    }

    public function balance()
    {
        return view('profile.balance');
    }

    public function withdraw()
    {
        return view('profile.withdraw');
    }

    public function inventory()
    {
        return view('profile.inventory');
    }

    public function referral()
    {
        return view('profile.referral');
    }

    public function generateApiKey(Request $request)
    {
        $user = $request->user();
        $user->api_key = Str::random(40);
        $user->save();

        return back()->with('success', 'API ключ згенеровано.');
    }

    public function uploadAvatar(Request $request)
    {
        $data = $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar_path = $path;
        $user->save();

        return back()->with('success', 'Аватар оновлено.');
    }
}
