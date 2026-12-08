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

    public function action(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::where('user_username', $credentials['username'])->first();

        if ($user && Hash::check($credentials['password'], $user->user_password)) {
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended(
                $user->isAdmin() ? route('admin.dashboard') : route('home')
            );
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
