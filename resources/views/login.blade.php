<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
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
            width: min(420px, 92vw);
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
            background: #0f766e;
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
        {{-- Judul dan petunjuk agar admin tahu tujuan halaman login ini. --}}
        <h1>Login Admin</h1>
        <p class="muted">Masuk sebagai admin untuk mengelola laporan aspirasi.</p>

        {{-- Menampilkan error saat username atau password tidak sesuai. --}}
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{-- Form untuk mengirim data login admin ke server. --}}
        <form method="POST" action="{{ route('admin.login.attempt') }}">
            @csrf

            {{-- Input username admin. --}}
            <div class="field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required>
            </div>

            {{-- Input password admin. --}}
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            {{-- Tombol untuk memulai proses login. --}}
            <button type="submit">Login</button>
        </form>

        {{-- Link kembali ke halaman login siswa. --}}
        <p class="link"><a href="{{ route('siswa.login') }}">Kembali ke login siswa</a></p>
    </div>
</body>
</html>

