<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\InputAspirasi;
use App\Models\Kategori;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaAspirasiController extends Controller
{
    // Mengecek apakah siswa sudah login sebelum mengakses halaman fitur siswa.
    private function ensureSiswaSession(Request $request): ?RedirectResponse
    {
        if (! $request->session()->has('siswa_nis')) {
            return redirect()->route('siswa.login');
        }

        return null;
    }

    // Mengambil semua data aspirasi milik siswa beserta status dan feedback-nya.
    private function getAspirasiBySiswa(int $nis)
    {
        return InputAspirasi::query()
            ->leftJoin('aspirasi', 'input_aspirasi.id_pelaporan', '=', 'aspirasi.id_aspirasi')
            ->where('input_aspirasi.nis', $nis)
            ->orderByDesc('input_aspirasi.id_pelaporan')
            ->get([
                'input_aspirasi.id_pelaporan',
                'input_aspirasi.lokasi',
                'input_aspirasi.ket',
                'input_aspirasi.id_kategori',
                'input_aspirasi.foto',
                'aspirasi.status',
                'aspirasi.feedback',
            ]);
    }

    // Menampilkan halaman form pengajuan aspirasi.
    public function formAspirasi(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureSiswaSession($request);

        if ($redirect) {
            return $redirect;
        }

        $nis = (int) $request->session()->get('siswa_nis');
        $siswa = Siswa::query()->find($nis);

        $kategoris = Kategori::query()->orderBy('ket_kategori')->get();
        $aspirasi = $this->getAspirasiBySiswa($nis);

        return view('siswaformaspirasi', [
            'siswa' => $siswa,
            'kategoris' => $kategoris,
            'aspirasi' => $aspirasi,
        ]);
    }

    // Menampilkan daftar status penyelesaian aspirasi siswa.
    public function statusPenyelesaian(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureSiswaSession($request);

        if ($redirect) {
            return $redirect;
        }

        $nis = (int) $request->session()->get('siswa_nis');
        $aspirasi = $this->getAspirasiBySiswa($nis);

        return view('siswastatus', [
            'aspirasi' => $aspirasi,
        ]);
    }

    // Menampilkan histori semua aspirasi yang pernah diajukan siswa.
    public function histori(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureSiswaSession($request);

        if ($redirect) {
            return $redirect;
        }

        $nis = (int) $request->session()->get('siswa_nis');
        $aspirasi = $this->getAspirasiBySiswa($nis);

        return view('siswahistori', [
            'aspirasi' => $aspirasi,
        ]);
    }

    // Menampilkan aspirasi yang sudah memiliki feedback dari admin.
    public function umpanBalik(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureSiswaSession($request);

        if ($redirect) {
            return $redirect;
        }

        $nis = (int) $request->session()->get('siswa_nis');
        $aspirasi = $this->getAspirasiBySiswa($nis)->filter(fn ($item) => ! empty($item->feedback));

        return view('siswaumpanbalik', [
            'aspirasi' => $aspirasi,
        ]);
    }

    // Menampilkan progres aspirasi yang sedang diproses atau sudah selesai.
    public function progresPerbaikan(Request $request): View|RedirectResponse
    {
        $redirect = $this->ensureSiswaSession($request);

        if ($redirect) {
            return $redirect;
        }

        $nis = (int) $request->session()->get('siswa_nis');
        $aspirasi = $this->getAspirasiBySiswa($nis)
            ->filter(fn ($item) => in_array($item->status, ['Proses', 'Selesai'], true));

        return view('siswaprogres', [
            'aspirasi' => $aspirasi,
        ]);
    }

    // Menyimpan aspirasi baru dari siswa, termasuk upload foto jika ada.
    public function store(Request $request): RedirectResponse
    {
        if (! $request->session()->has('siswa_nis')) {
            return redirect()->route('siswa.login');
        }

        $lokasiOptions = [
            'Ruang Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Ruang Guru',
            'Ruang Tata Usaha (TU)',
            'Ruang Kepala Sekolah',
            'Toilet Siswa',
            'Toilet Guru',
            'Kantin',
            'Mushola / Masjid',
            'Lapangan Olahraga',
            'Aula / Gedung Serbaguna',
            'Area Parkir',
        ];

        $validated = $request->validate([
            'id_kategori' => ['required', 'integer', 'exists:kategori,id_kategori'],
            'lokasi' => ['required', 'string', 'in:' . implode(',', $lokasiOptions)],
            'ket' => ['required', 'string', 'max:50'],
            'foto' => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,jpg,gif'],
        ]);

        $nis = (int) $request->session()->get('siswa_nis');
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('aspirasi', 'public');
        }

        DB::transaction(function () use ($validated, $nis, $fotoPath): void {
            $inputAspirasi = InputAspirasi::query()->create([
                'nis' => $nis,
                'id_kategori' => $validated['id_kategori'],
                'lokasi' => $validated['lokasi'],
                'ket' => $validated['ket'],
                'tanggal' => now()->toDateTimeString(),
                'foto' => $fotoPath,
            ]);

            Aspirasi::query()->create([
                'id_aspirasi' => $inputAspirasi->id_pelaporan,
                'status' => 'Menunggu',
                'id_kategori' => $validated['id_kategori'],
                'feedback' => null,
            ]);
        });

        return redirect()->route('siswa.form')->with('success', 'Aspirasi berhasil dikirim.');
    }
}
