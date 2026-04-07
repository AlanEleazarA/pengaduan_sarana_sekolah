<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umpan Balik Aspirasi Admin</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 16px 28px; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
        }
        .menu { margin-bottom: 12px; }
        .menu a { text-decoration: none; color: #1d4ed8; font-weight: 600; margin-right: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Halaman ini menampilkan daftar laporan yang sudah diberi feedback. --}}
        <h1>Umpan Balik Aspirasi</h1>

        {{-- Navbar admin untuk akses ke menu lain. --}}
        @include('adminnavbar')

        {{-- Tabel data feedback agar admin mudah meninjau hasil tanggapan. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Feedback</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td>{{ $item->id_pelaporan }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->aspirasi?->status ?? 'Menunggu' }}</td>
                            <td>{{ $item->aspirasi?->feedback }}</td>
                            <td><a href="{{ route('admin.laporan.edit', $item->id_pelaporan) }}">Lihat Disini</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data umpan balik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>