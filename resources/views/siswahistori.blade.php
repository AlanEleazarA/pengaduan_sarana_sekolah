<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi</title>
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
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; vertical-align: top; }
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
        img { max-width: 100px; max-height: 100px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Halaman riwayat seluruh aspirasi siswa dari awal sampai terbaru. --}}
        <h1>Histori Aspirasi</h1>

        {{-- Navbar siswa untuk akses menu lain. --}}
        @include('siswanavbar')

        {{-- Tabel histori detail aspirasi, status, dan feedback admin. --}}
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Foto</th>
                        <th>Status Penyelesaian</th>
                        <th>Histori Aspirasi</th>
                        <th>Umpan Balik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aspirasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->ket }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @switch($item->status)
                                    @case('Menunggu')
                                        <span class="badge menunggu">Menunggu</span>
                                        @break
                                    @case('Proses')
                                        <span class="badge proses">Proses</span>
                                        @break
                                    @case('Selesai')
                                        <span class="badge selesai">Selesai</span>
                                        @break
                                    @default
                                        <span>{{ $item->status ?? '-' }}</span>
                                @endswitch
                            </td>
                            <td>{{ $item->id_pelaporan }}</td>
                            <td>
                                @if (! empty($item->feedback))
                                    {{ $item->feedback }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data aspirasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
