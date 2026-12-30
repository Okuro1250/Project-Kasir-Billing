<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Login menggunakan username atau email dan password
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $field = filter_var($validated['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $field => $validated['login'],
            'password' => $validated['password'],
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'kasir') {
                return redirect()->intended(route('transaksi.index'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors([
                'login' => 'Username/email atau kata sandi salah, atau akun nonaktif.',
            ])
            ->onlyInput('login');
    }

    // Login khusus Admin Kasir
    public function loginAdmin(Request $request): RedirectResponse
    {
        return $this->loginAsRole($request, 'user@klinik.com', 'admin');
    }

    // Login khusus Petugas Kasir
    public function loginKasir(Request $request): RedirectResponse
    {
        return $this->loginAsRole($request, 'kasir@klinik.com', 'kasir');
    }

    // Proses login berdasarkan peran
    private function loginAsRole(
        Request $request,
        string $email,
        string $role
    ): RedirectResponse {
        $user = User::query()
            ->where('email', $email)
            ->where('role', $role)
            ->where('is_active', true)
            ->first();

        if (! $user) {
            return back()->withErrors([
                'login' => 'Akun untuk peran tersebut belum tersedia.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    // Logout
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar.');
    }
}
