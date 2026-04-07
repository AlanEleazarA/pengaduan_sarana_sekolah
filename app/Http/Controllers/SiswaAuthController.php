<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaAuthController extends Controller
{
    // Menampilkan halaman login siswa, atau langsung ke beranda jika sudah login.
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('siswa_nis')) {
            return redirect()->route('siswa.home');
        }

        return view('loginsiswa');
    }

    // Memverifikasi NIS dan kelas untuk membuat sesi login siswa.
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nis' => ['required', 'integer'],
            'kelas' => ['required', 'string', 'max:10'],
        ]);

        $siswa = Siswa::query()
            ->where('nis', $credentials['nis'])
            ->where('kelas', $credentials['kelas'])
            ->first();

        if (! $siswa) {
            return back()->withErrors([
                'nis' => 'NIS atau kelas tidak cocok.',
            ])->onlyInput('nis');
        }

        $request->session()->regenerate();
        $request->session()->put('siswa_nis', $siswa->nis);
        $request->session()->put('siswa_kelas', $siswa->kelas);

        return redirect()->route('siswa.home');
    }

    // Menghapus sesi siswa saat logout.
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['siswa_nis', 'siswa_kelas']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('siswa.login');
    }

    // Menampilkan halaman pendaftaran siswa baru.
    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('siswa_nis')) {
            return redirect()->route('siswa.home');
        }

        return view('siswaregister');
    }

    // Menyimpan akun siswa baru ke tabel siswa.
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'integer', 'digits_between:5,20', 'unique:siswa,nis'],
            'kelas' => ['required', 'string', 'max:30'],
        ]);

        Siswa::query()->create([
            'nis' => (int) $validated['nis'],
            'kelas' => $validated['kelas'],
        ]);

        return redirect()->route('siswa.login')->with('success', 'Pendaftaran berhasil. Silakan login.');
    }
}
