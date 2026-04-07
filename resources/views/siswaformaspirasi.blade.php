<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Aspirasi Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .topbar h1 { margin: 0; }
        .logout-form { margin: 0; }
        .logout-btn { background: #dc2626; }
        .container { max-width: 860px; margin: 20px auto; padding: 0 16px 28px; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .menu { margin-bottom: 10px; }
        .menu a { text-decoration: none; color: #1d4ed8; font-weight: 600; margin-right: 10px; }
        .meta {
            display: inline-block;
            padding: 6px 10px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 999px;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        form { display: grid; gap: 10px; }
        label { font-weight: 600; display: block; margin-bottom: 4px; }
        input, select, textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: inherit;
        }
        textarea { min-height: 90px; }
        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
        }
        button {
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: #1d4ed8;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            width: fit-content;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header halaman form aspirasi dan tombol logout siswa. --}}
        <div class="topbar">
            <h1>Form Aspirasi Siswa</h1>
            <form class="logout-form" method="POST" action="{{ route('siswa.logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

        {{-- Navbar siswa untuk pindah ke fitur status, histori, dan feedback. --}}
        @include('siswanavbar')

        {{-- Notifikasi sukses setelah siswa mengirim aspirasi. --}}
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        {{-- Informasi siswa yang sedang login. --}}
        <p class="meta">NIS: {{ session('siswa_nis') }}</p>
        <p class="meta">Kelas: {{ session('siswa_kelas') }}</p>

        {{-- Form utama pengajuan aspirasi baru. --}}
        <div class="card">
            <form method="POST" action="{{ route('aspirasi.store') }}" enctype="multipart/form-data">
                @csrf

                <div>
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" @selected(old('id_kategori') == $kategori->id_kategori)>
                                {{ $kategori->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lokasi">Lokasi</label>
                    <select id="lokasi" name="lokasi" required>
                        <option value="">-- Pilih Lokasi --</option>
                        <option value="Ruang Kelas" @selected(old('lokasi') === 'Ruang Kelas')>Ruang Kelas</option>
                        <option value="Laboratorium" @selected(old('lokasi') === 'Laboratorium')>Laboratorium</option>
                        <option value="Perpustakaan" @selected(old('lokasi') === 'Perpustakaan')>Perpustakaan</option>
                        <option value="Ruang Guru" @selected(old('lokasi') === 'Ruang Guru')>Ruang Guru</option>
                        <option value="Ruang Tata Usaha (TU)" @selected(old('lokasi') === 'Ruang Tata Usaha (TU)')>Ruang Tata Usaha</option>
                        <option value="Ruang Kepala Sekolah" @selected(old('lokasi') === 'Ruang Kepala Sekolah')>Ruang Kepala Sekolah</option>
                        <option value="Toilet Siswa" @selected(old('lokasi') === 'Toilet Siswa')>Toilet Siswa</option>
                        <option value="Toilet Guru" @selected(old('lokasi') === 'Toilet Guru')>Toilet Guru</option>
                        <option value="Kantin" @selected(old('lokasi') === 'Kantin')>Kantin</option>
                        <option value="Mushola / Masjid" @selected(old('lokasi') === 'Mushola / Masjid')>Mushola / Masjid</option>
                        <option value="Lapangan Olahraga" @selected(old('lokasi') === 'Lapangan Olahraga')>Lapangan Olahraga</option>
                        <option value="Aula / Gedung Serbaguna" @selected(old('lokasi') === 'Aula / Gedung Serbaguna')>Aula / Gedung Serbaguna</option>
                        <option value="Area Parkir" @selected(old('lokasi') === 'Area Parkir')>Area Parkir</option>
                    </select>
                    @error('lokasi')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ket">Keterangan</label>
                    <textarea id="ket" name="ket" required>{{ old('ket') }}</textarea>
                    @error('ket')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="foto">Foto</label>
                    <input id="foto" type="file" name="foto" accept="image/*">
                    @error('foto')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit">Kirim Aspirasi</button>
            </form>
        </div>

    </div>
</body>
</html>
