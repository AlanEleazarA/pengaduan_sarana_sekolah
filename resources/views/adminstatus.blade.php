<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Penyelesaian Admin</title>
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
        .badge {
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }
        .menunggu { background: #fef08a; }
        .proses { background: #bfdbfe; }
        .selesai { background: #bbf7d0; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Judul halaman untuk memantau status pengerjaan laporan. --}}
        <h1>Status Penyelesaian</h1>

        {{-- Navbar admin untuk berpindah halaman. --}}
        @include('adminnavbar')

        {{-- Tabel status seluruh laporan aspirasi. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td>{{ $item->id_pelaporan }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->kategori?->ket_kategori }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                @if (($item->aspirasi?->status ?? 'Menunggu') === 'Menunggu')
                                    <span class="badge menunggu">Menunggu</span>
                                @elseif (($item->aspirasi?->status ?? '') === 'Proses')
                                    <span class="badge proses">Proses</span>
                                @else
                                    <span class="badge selesai">Selesai</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.laporan.edit', $item->id_pelaporan) }}">Ubah Status</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data status.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
