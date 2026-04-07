<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 16px 28px; }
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
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .menu { margin-bottom: 10px; }
        .menu a { text-decoration: none; color: #1d4ed8; font-weight: 600; margin-right: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .aksi-form {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }
        button {
            padding: 7px 11px;
            border: 0;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }
        .delete-btn { background: #dc2626; }
        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
        }
        .error-alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #fecaca;
            background: #fee2e2;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header halaman kelola siswa dan tombol logout admin. --}}
        <div class="topbar">
            <h1>Kelola Siswa</h1>
            <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

        {{-- Navbar admin untuk navigasi fitur. --}}
        @include('adminnavbar')

        {{-- Notifikasi hasil aksi hapus siswa. --}}
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="error-alert">{{ session('error') }}</p>
        @endif

        {{-- Tabel daftar siswa beserta jumlah aspirasi yang pernah diajukan. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Jumlah Aspirasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $siswa)
                        <tr>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->kelas }}</td>
                            <td>{{ $siswa->input_aspirasi_count }}</td>
                            {{-- Aksi hapus data siswa dengan konfirmasi agar tidak salah klik. --}}
                            <td>
                                <div class="aksi-form">
                                    <form method="POST" action="{{ route('admin.siswa.destroy', $siswa->nis) }}" onsubmit="return confirm('Hapus siswa ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="delete-btn" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
