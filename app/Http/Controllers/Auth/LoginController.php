<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('pages.auth.login');
    }

    public function admin(): View
    {
        return view('pages.auth.admin-login');
    }

    public function action(LoginRequest $request): RedirectResponse
    {
        return $this->masuk($request, 'Pengguna', route('home'));
    }

    public function adminAction(LoginRequest $request): RedirectResponse
    {
        return $this->masuk($request, 'Admin', route('admin.dashboard'));
    }

    private function masuk(LoginRequest $request, string $level, string $tujuan): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::where('user_username', $credentials['username'])
            ->where('user_level', $level)
            ->first();

        if ($user && Hash::check($credentials['password'], $user->user_password)) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended($tujuan);
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
