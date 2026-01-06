<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // --- UNTUK KELOLA PROFIL DESA ---
public function index_desa()
{
    // Mengambil data pertama dari tabel profil yang baru saja dibuat
    $profil = \DB::table('profil')->first();
    return view('profil_desa', compact('profil'));
}
    public function update_desa(Request $request)
    {
        // Update data visi & misi ke database
        \Illuminate\Support\Facades\DB::table('profil')->where('id', 1)->update([
            'visi' => $request->visi,
            'misi' => $request->misi,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Visi & Misi Desa berhasil diperbarui!');
    }

    public function index()
{
    $profil = DB::table('profil')->first();
    return view('profil_desa', compact('profil'));
}
}
