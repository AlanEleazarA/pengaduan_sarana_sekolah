<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }
        .container { max-width: 900px; margin: 20px auto; padding: 0 16px 28px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .topbar h1 { margin: 0; }
        .logout-form { margin: 0; }
        .menu { margin-bottom: 10px; }
        .menu a { text-decoration: none; color: #1d4ed8; font-weight: 600; margin-right: 10px; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .detail { margin: 0 0 8px; }
        .detail strong { display: inline-block; min-width: 110px; }
        form { display: grid; gap: 10px; }
        label { font-weight: 600; display: block; margin-bottom: 4px; }
        select, input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 4px;
        }
        button {
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }
        .logout-btn { background: #dc2626; }
        .errors {
            padding: 10px 14px;
            border-radius: 8px;
            margin: 0 0 10px;
            border: 1px solid #fecaca;
            background: #fee2e2;
        }
        .feedback-box {
            margin: 0;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            white-space: pre-wrap;
        }
        img { max-width: 200px; max-height: 200px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header halaman edit laporan dan tombol logout admin. --}}
        <div class="topbar">
            <h1>Edit Laporan #{{ $laporan->id_pelaporan }}</h1>
            <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

        {{-- Navbar admin sebagai navigasi antar halaman. --}}
        @include('adminnavbar')

        {{-- Error validasi ditampilkan jika ada data edit yang belum sesuai. --}}
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{-- Informasi dasar laporan untuk referensi sebelum admin melakukan update. --}}
        <div class="card">
            <h2>Informasi Laporan</h2>
            <p class="detail"><strong>Siswa</strong>: NIS {{ $laporan->siswa?->nis ?? '-' }} ({{ $laporan->siswa?->kelas }})</p>
            <p class="detail"><strong>Kategori</strong>: {{ $laporan->kategori?->ket_kategori }}</p>
            <p class="detail"><strong>Lokasi</strong>: {{ $laporan->lokasi }}</p>
            <p class="detail"><strong>Keterangan</strong>: {{ $laporan->ket }}</p>
            @if ($laporan->foto)
                <p class="detail"><strong>Foto</strong>:<br><img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Laporan"></p>
            @endif
        </div>

        {{-- Form utama untuk mengubah status dan menulis feedback admin. --}}
        <div class="card">
            <h2>Ubah Status dan Feedback</h2>
            <form method="POST" action="{{ route('admin.laporan.update', $laporan->id_pelaporan) }}">
                @csrf
                @method('PUT')

                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Menunggu" @selected(old('status', $laporan->aspirasi?->status ?? 'Menunggu') === 'Menunggu')>Menunggu</option>
                        <option value="Proses" @selected(old('status', $laporan->aspirasi?->status) === 'Proses')>Proses</option>
                        <option value="Selesai" @selected(old('status', $laporan->aspirasi?->status) === 'Selesai')>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="foto">Foto</label>
                    <input id="foto" type="file" name="foto" accept="image/*">
                    @error('foto')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="feedback">Feedback</label>
                    <textarea id="feedback" name="feedback" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; min-height: 80px; font-family: inherit;">{{ old('feedback', $laporan->aspirasi?->feedback) }}</textarea>
                </div>

                <div class="actions">
                    <button type="submit">Simpan Perubahan</button>
                    <a href="{{ route('admin.home') }}">Kembali</a>
                </div>
            </form>
        </div>

        {{-- Menampilkan umpan balik dari siswa agar admin bisa membandingkan hasil. --}}
        <div class="card">
            <h2>Umpan Balik Siswa</h2>
            <p class="feedback-box">{{ $laporan->aspirasi?->feedback_siswa ?: '-' }}</p>
        </div>
    </div>
</body>
</html>
