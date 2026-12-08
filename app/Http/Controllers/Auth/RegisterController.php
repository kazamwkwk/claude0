<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function index(): View
    {
        return view('pages.auth.register');
    }

    public function action(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::create([
            'user_username' => $data['username'],
            'user_password' => $data['password'], // di-hash otomatis oleh cast di model User
            'user_fullname' => $data['fullname'],
            'user_email' => $data['email'],
            'user_nohp' => $data['nohp'],
            'user_alamat' => $data['alamat'],
            'user_level' => 'Pengguna',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }
}
