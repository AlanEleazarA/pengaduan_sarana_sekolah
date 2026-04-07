<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: grid;
            place-items: center;
            color: #1f2937;
        }
        .card {
            width: min(440px, 92vw);
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 20px;
        }
        h1 { margin-top: 0; margin-bottom: 8px; font-size: 24px; }
        .muted { color: #6b7280; margin-bottom: 18px; }
        .field { margin-bottom: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 9px 12px;
            border: 0;
            border-radius: 6px;
            background: #1d4ed8;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .errors {
            margin: 0 0 12px;
            padding: 10px 14px;
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 6px;
        }
        .alert {
            margin: 0 0 12px;
            padding: 10px 14px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
        }
        .link { margin-top: 12px; }
    </style>
</head>
<body>
    <div class="card">
        {{-- Judul dan petunjuk untuk proses pendaftaran akun siswa. --}}
        <h1>Register Siswa</h1>
        <p class="muted">Buat akun siswa dengan mengisi NIS dan kelas.</p>

        {{-- Pesan sukses ditampilkan setelah pendaftaran berhasil. --}}
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        {{-- Menampilkan error validasi jika data belum sesuai aturan. --}}
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{-- Form untuk menyimpan data pendaftaran siswa baru. --}}
        <form method="POST" action="{{ route('siswa.register.store') }}">
            @csrf

            {{-- Input NIS siswa. --}}
            <div class="field">
                <label for="nis">NIS</label>
                <input id="nis" type="number" name="nis" value="{{ old('nis') }}" required>
            </div>

            {{-- Input kelas siswa. --}}
            <div class="field">
                <label for="kelas">Kelas</label>
                <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required>
            </div>

            {{-- Tombol untuk menyelesaikan proses pendaftaran. --}}
            <button type="submit">Daftar</button>
        </form>

        {{-- Link ke halaman login bagi siswa yang sudah punya akun. --}}
        <p class="link"><a href="{{ route('siswa.login') }}">Sudah punya akun? Login</a></p>
    </div>
</body>
</html>
