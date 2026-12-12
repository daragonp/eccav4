<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $passkeys = $user->passkeys()->orderByDesc('id')->get();
        $versesCount = $user->bibleVerses()->count();
        $favoritesCount = $user->bibleVerses()->where('is_favorite', true)->count();

        return view('public.account.index', compact(
            'user',
            'passkeys',
            'versesCount',
            'favoritesCount'
        ));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $user->forceFill(['name' => trim($validated['name'])])->save();

        return back()->with('status', 'Tu nombre se actualizó correctamente.');
    }
}
