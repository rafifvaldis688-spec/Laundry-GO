<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const ROLE_ROUTES = [
        'admin' => 'admin.dashboard',
        'kasir' => 'kasir.dashboard',
        'pelanggan' => 'pelanggan.dashboard',
    ];

    // Menampilkan halaman login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $role = Auth::user()->role;

        if (!isset(self::ROLE_ROUTES[$role])) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Role akun tidak dikenali.',
                ]);
        }

        return redirect()->route(self::ROLE_ROUTES[$role]);
    }

    public function redirectToGoogle(): \Symfony\Component\HttpFoundation\RedirectResponse|RedirectResponse
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Atur GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        $googleUser = Socialite::driver('google')->user();

        if (!$googleUser->getEmail()) {
            return redirect()->route('login')->withErrors([
                'google' => 'Google tidak memberikan alamat email. Coba masuk dengan email dan kata sandi.',
            ]);
        }

        if (!($googleUser->user['verified_email'] ?? false)) {
            return redirect()->route('login')->withErrors([
                'google' => 'Email akun Google belum terverifikasi. Verifikasi email lalu coba lagi.',
            ]);
        }

        $user = \App\Models\User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            return redirect()->route('login')->withErrors([
                'google' => 'Email Google belum terdaftar di LaundryGo. Hubungi admin untuk membuat akun.',
            ]);
        }

        if (!isset(self::ROLE_ROUTES[$user->role])) {
            return redirect()->route('login')->withErrors([
                'google' => 'Role akun tidak dikenali. Hubungi admin LaundryGo.',
            ]);
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route(self::ROLE_ROUTES[$user->role]);
    }

    // Logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Kamu berhasil logout.');
    }
}
