<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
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
        .container { max-width: 1100px; margin: 20px auto; padding: 0 16px 28px; }
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .menu { margin-bottom: 10px; }
        .menu a { text-decoration: none; color: #1d4ed8; font-weight: 600; margin-right: 10px; }
        form { display: grid; gap: 10px; }
        label { font-weight: 600; display: block; margin-bottom: 4px; }
        select, input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .actions { display: flex; gap: 8px; }
        button {
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
        }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
        }
        .errors {
            padding: 10px 14px;
            border-radius: 8px;
            margin: 0 0 10px;
            border: 1px solid #fecaca;
            background: #fee2e2;
        }
        img { max-width: 100px; max-height: 100px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header halaman admin dan tombol logout. --}}
        <div class="topbar">
            <h1>Dashboard Admin</h1>
            <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>

        {{-- Menu navigasi cepat antar fitur admin. --}}
        @include('adminnavbar')

        {{-- Notifikasi sukses dan daftar error untuk memberi umpan balik ke admin. --}}
        @if (session('success'))
            <p class="alert">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        {{-- Card filter untuk menyaring laporan berdasarkan kebutuhan admin. --}}
        <div class="card">
            <h2>Filter Laporan</h2>
            <form method="GET" action="{{ route('admin.home') }}">
                <div>
                    <label for="nis">Siswa (NIS)</label>
                    <select id="nis" name="nis">
                        <option value="">Semua Siswa</option>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->nis }}" @selected((string) $filters['nis'] === (string) $siswa->nis)>
                                {{ $siswa->nis }} - {{ $siswa->kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_kategori">Kategori</label>
                    <select id="id_kategori" name="id_kategori">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" @selected((string) $filters['id_kategori'] === (string) $kategori->id_kategori)>
                                {{ $kategori->ket_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" @selected($filters['status'] === 'Menunggu')>Menunggu</option>
                        <option value="Proses" @selected($filters['status'] === 'Proses')>Proses</option>
                        <option value="Selesai" @selected($filters['status'] === 'Selesai')>Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="lokasi">Lokasi</label>
                    <select id="lokasi" name="lokasi">
                        <option value="">Semua Lokasi</option>
                        @foreach ($lokasiOptions as $lokasi)
                            <option value="{{ $lokasi }}" @selected(($filters['lokasi'] ?? '') === $lokasi)>
                                {{ $lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="bulan">Bulan</label>
                    <select id="bulan" name="bulan">
                        <option value="">Semua Bulan</option>
                        <option value="1" @selected($filters['bulan'] === '1')>Januari</option>
                        <option value="2" @selected($filters['bulan'] === '2')>Februari</option>
                        <option value="3" @selected($filters['bulan'] === '3')>Maret</option>
                        <option value="4" @selected($filters['bulan'] === '4')>April</option>
                        <option value="5" @selected($filters['bulan'] === '5')>Mei</option>
                        <option value="6" @selected($filters['bulan'] === '6')>Juni</option>
                        <option value="7" @selected($filters['bulan'] === '7')>Juli</option>
                        <option value="8" @selected($filters['bulan'] === '8')>Agustus</option>
                        <option value="9" @selected($filters['bulan'] === '9')>September</option>
                        <option value="10" @selected($filters['bulan'] === '10')>Oktober</option>
                        <option value="11" @selected($filters['bulan'] === '11')>November</option>
                        <option value="12" @selected($filters['bulan'] === '12')>Desember</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}">
                </div>

                <div class="actions">
                    <button type="submit">Cari Laporan</button>
                    <a href="{{ route('admin.home') }}">Reset</a>
                </div>
            </form>
        </div>

        {{-- Card tabel utama yang menampilkan hasil laporan sesuai filter. --}}
        <div class="card">
            <h2>Data Laporan</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Kategori</th>
                        <th>Waktu Pengajuan</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Foto</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td>{{ $item->id_pelaporan }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->siswa?->kelas }}</td>
                            <td>{{ $item->kategori?->ket_kategori }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($item->tanggal)->timezone(config('app.timezone'))->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->ket }}</td>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto">
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->aspirasi?->status ?? 'Menunggu' }}</td>
                            <td><a href="{{ route('admin.laporan.edit', $item->id_pelaporan) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Data laporan belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
