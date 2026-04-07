<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLaporanController extends Controller
{
    // Mengecek sesi admin agar halaman admin tidak bisa diakses tanpa login.
    private function ensureAdminSession(Request $request): ?RedirectResponse
    {
        if (! $request->session()->has('admin_username')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    // Menyusun query laporan berdasarkan filter yang dipilih admin.
    private function getLaporanQuery(array $filters)
    {
        $laporanQuery = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi'])
            ->orderByDesc('id_pelaporan');

        if (! empty($filters['nis'])) {
            $laporanQuery->where('nis', (int) $filters['nis']);
        }

        if (! empty($filters['id_kategori'])) {
            $laporanQuery->where('id_kategori', (int) $filters['id_kategori']);
        }

        if (! empty($filters['status'])) {
            $laporanQuery->whereHas('aspirasi', function ($query) use ($filters): void {
                $query->where('status', $filters['status']);
            });
        }

        if (! empty($filters['lokasi'])) {
            $laporanQuery->where('lokasi', $filters['lokasi']);
        }

        if (! empty($filters['bulan'])) {
            $laporanQuery->whereMonth('tanggal', (int) $filters['bulan']);
        }

        if (! empty($filters['tanggal'])) {
            $laporanQuery->whereDate('tanggal', $filters['tanggal']);
        }

        return $laporanQuery;
    }

    // Menampilkan dashboard utama admin beserta data filter laporan.
    public function index(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $filters = [
            'nis' => $request->query('nis'),
            'id_kategori' => $request->query('id_kategori'),
            'status' => $request->query('status'),
            'lokasi' => $request->query('lokasi'),
            'bulan' => $request->query('bulan'),
            'tanggal' => $request->query('tanggal'),
        ];

        $laporanQuery = $this->getLaporanQuery($filters);

        $laporan = $laporanQuery->get();
        $kategoris = Kategori::query()->orderBy('ket_kategori')->get();
        $siswas = Siswa::query()->orderBy('nis')->get();
        $lokasiOptions = InputAspirasi::query()
            ->select('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');

        return view('adminhome', [
            'laporan' => $laporan,
            'kategoris' => $kategoris,
            'siswas' => $siswas,
            'lokasiOptions' => $lokasiOptions,
            'filters' => $filters,
        ]);
    }

    // Menampilkan halaman khusus status penyelesaian semua laporan.
    public function statusPenyelesaian(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $laporan = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi'])
            ->orderByDesc('id_pelaporan')
            ->get();

        return view('adminstatus', [
            'laporan' => $laporan,
        ]);
    }

    // Menampilkan daftar laporan yang sudah memiliki feedback admin.
    public function umpanBalik(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $laporan = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi'])
            ->whereHas('aspirasi', function ($query): void {
                $query->whereNotNull('feedback');
            })
            ->orderByDesc('id_pelaporan')
            ->get();

        return view('adminumpanbalik', [
            'laporan' => $laporan,
        ]);
    }

    // Menampilkan histori keseluruhan laporan aspirasi.
    public function historiAspirasi(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $laporan = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi'])
            ->orderByDesc('id_pelaporan')
            ->get();

        return view('adminhistori', [
            'laporan' => $laporan,
        ]);
    }

    // Menampilkan detail laporan untuk proses edit oleh admin.
    public function edit(Request $request, int $id): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $laporan = InputAspirasi::query()
            ->with(['siswa', 'kategori', 'aspirasi'])
            ->where('id_pelaporan', $id)
            ->firstOrFail();

        return view('adminlaporanedit', [
            'laporan' => $laporan,
        ]);
    }

    // Menyimpan perubahan status dan feedback dari admin.
    public function update(Request $request, int $id): RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Proses,Selesai'],
            'feedback' => ['nullable', 'string', 'max:255'],
        ]);

        $laporan = InputAspirasi::query()
            ->with('aspirasi')
            ->where('id_pelaporan', $id)
            ->firstOrFail();

        if ($laporan->aspirasi) {
            $laporan->aspirasi()->update([
                'status' => $validated['status'],
                'feedback' => $validated['feedback'] ?? null,
            ]);
        } else {
            $laporan->aspirasi()->create([
                'id_aspirasi' => $laporan->id_pelaporan,
                'status' => $validated['status'],
                'id_kategori' => $laporan->id_kategori,
                'feedback' => $validated['feedback'] ?? null,
            ]);
        }

        return redirect()->route('admin.home')->with('success', 'Status dan feedback laporan berhasil diperbarui.');
    }

    // Menampilkan tabel data siswa yang terdaftar untuk kebutuhan pengelolaan.
    public function manajemenSiswa(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $siswas = Siswa::query()
            ->withCount('inputAspirasi')
            ->orderBy('nis')
            ->get();

        return view('adminsiswa', [
            'siswas' => $siswas,
        ]);
    }

    // Menghapus data siswa, kecuali jika masih dipakai oleh data laporan.
    public function destroySiswa(Request $request, int $nis): RedirectResponse
    {
        $redirect = $this->ensureAdminSession($request);

        if ($redirect) {
            return $redirect;
        }

        $siswa = Siswa::query()->where('nis', $nis)->firstOrFail();

        try {
            $siswa->delete();
        } catch (QueryException $exception) {
            return redirect()->route('admin.siswa')->with('error', 'Siswa tidak dapat dihapus karena masih memiliki data laporan.');
        }

        return redirect()->route('admin.siswa')->with('success', 'Siswa berhasil dihapus.');
    }

}
