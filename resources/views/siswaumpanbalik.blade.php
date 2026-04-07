<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Umpan Balik Aspirasi</title>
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
        img { max-width: 100px; max-height: 100px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Halaman untuk melihat feedback dari admin pada aspirasi siswa. --}}
        <h1>Umpan Balik Aspirasi</h1>

        {{-- Navbar siswa agar mudah berpindah menu. --}}
        @include('siswanavbar')

        {{-- Tabel feedback lengkap dengan lokasi dan foto laporan. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Foto</th>
                        <th>Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aspirasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->feedback }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada umpan balik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
