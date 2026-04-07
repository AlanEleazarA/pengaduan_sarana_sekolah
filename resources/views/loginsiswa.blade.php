<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa</title>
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
        h1 { margin-top: 0; margin-bottom: 8px; text-transform: capitalize; font-size: 24px; }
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
        .link { margin-top: 12px; }
    </style>
</head>
<body>
    <div class="card">
        {{-- Judul dan petunjuk singkat agar siswa tahu data apa yang harus diisi. --}}
        <h1>Login Siswa</h1>
        <p class="muted">Masukkan NIS dan kelas untuk mengakses halaman siswa.</p>

        {{-- Tampilkan daftar pesan error jika input login tidak valid. --}}
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{-- Form verifikasi akun siswa menggunakan NIS dan kelas. --}}
        <form method="POST" action="{{ route('siswa.login.attempt') }}">
            @csrf
            
            <div class="field">
                {{-- Input nomor induk siswa sebagai identitas login utama. --}}
                <label for="nis">NIS</label>
                <input id="nis" type="number" name="nis" value="{{ old('nis') }}" required>
            </div>

            <div class="field">
                {{-- Input kelas siswa untuk mencocokkan data saat verifikasi. --}}
                <label for="kelas">Kelas</label>
                <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required>
            </div>

            {{-- Tombol untuk mengirim data login ke server. --}}
            <button type="submit">Verifikasi</button>
        </form>

        {{-- Link ke halaman daftar untuk siswa yang belum punya akun. --}}
        <p class="link" style="margin-bottom: -px;">
    <a href="{{ route('siswa.register') }}">Belum punya akun? Daftar</a>    
</p>

{{-- Link alternatif jika pengguna ingin masuk sebagai admin. --}}
<p class="link">
    <a href="{{ route('admin.login') }}">Login sebagai admin</a>
</p>
    </div>
</body>
</html>
