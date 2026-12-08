<?php

namespace App\Http\Controllers;

use App\Http\Requests\FotoProfilRequest;
use App\Http\Requests\PasswordRequest;
use App\Http\Requests\ProfilRequest;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('pages.settings', ['user' => $request->user()]);
    }

    public function updateProfil(ProfilRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $request->user()->update([
            'user_username' => $data['username'],
            'user_fullname' => $data['fullname'],
            'user_email' => $data['email'],
            'user_nohp' => $data['nohp'],
            'user_alamat' => $data['alamat'],
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(PasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! Hash::check($request->input('password_lama'), $user->user_password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
        }

        $user->update(['user_password' => $request->input('password')]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateFoto(FotoProfilRequest $request): RedirectResponse
    {
        $user = $request->user();

        $pathBaru = Media::store($request->file('foto'), 'profil');
        Media::delete($user->user_profil_url);

        $user->update(['user_profil_url' => $pathBaru]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function destroyFoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        Media::delete($user->user_profil_url);
        $user->update(['user_profil_url' => 'images/placeholder-profil.svg']);

        return back()->with('success', 'Foto profil dikembalikan ke default.');
    }
}
