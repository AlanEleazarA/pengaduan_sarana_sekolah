<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login admin, atau langsung ke dashboard jika sudah login.
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('admin_username')) {
            return redirect()->route('admin.home');
        }

        return view('login');
    }

    // Memproses login admin dengan akun sederhana yang sudah ditentukan.
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $isHardcodedAdmin = $credentials['username'] === 'admin'
            && $credentials['password'] === 'admin123';

        if (! $isHardcodedAdmin) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_username', 'admin');

        return redirect()->route('admin.home');
    }

    // Menghapus sesi admin agar akun benar-benar logout.
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_username');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
