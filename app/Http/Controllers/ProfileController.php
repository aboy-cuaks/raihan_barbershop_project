<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('guest.profile', ['user' => Auth::user()]);
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        // Simpan file baru dulu, baru hapus file lama
        $newPath = $request->file('photo')->store('profile-photos', 'public');

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->update(['photo' => $newPath]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
