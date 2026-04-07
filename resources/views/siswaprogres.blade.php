<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progres Perbaikan</title>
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
        .proses { background: #bfdbfe; }
        .selesai { background: #bbf7d0; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Menampilkan progres penanganan aspirasi yang sedang berjalan. --}}
        <h1>Progres Perbaikan</h1>

        {{-- Navbar siswa untuk navigasi fitur. --}}
        @include('siswanavbar')

        {{-- Tabel progres aspirasi yang statusnya Proses atau Selesai. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aspirasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                @if ($item->status === 'Proses')
                                    <span class="badge proses">Proses</span>
                                @elseif ($item->status === 'Selesai')
                                    <span class="badge selesai">Selesai</span>
                                @else
                                    <span>{{ $item->status ?? '-' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada progres perbaikan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
