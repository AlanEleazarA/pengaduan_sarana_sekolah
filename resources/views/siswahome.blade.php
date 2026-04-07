<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Siswa</title>
    <style>
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .topbar h1 { margin: 0; }
        .logout-form { margin: 0; }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>Halaman Siswa</h1>
        <form class="logout-form" method="POST" action="{{ route('siswa.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <nav>
        <a href="#form-aspirasi">Form Aspirasi</a> |
        <a href="#status-penyelesaian">Status Penyelesaian</a> |
        <a href="#histori-aspirasi">Histori Aspirasi</a> |
        <a href="#umpan-balik">Umpan Balik</a> |
        <a href="#progres-perbaikan">Progres Perbaikan</a>
    </nav>

    @php
        $feedbackItems = $aspirasi->filter(fn($item) => ! empty($item->feedback));
        $progresItems = $aspirasi->filter(fn($item) => in_array($item->status, ['Proses', 'Selesai'], true));
    @endphp

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <p>NIS: {{ session('siswa_nis') }}</p>
    <p>Kelas: {{ session('siswa_kelas') }}</p>

    <h2 id="form-aspirasi">Form Aspirasi</h2>
    <form method="POST" action="{{ route('aspirasi.store') }}">
        @csrf

        <div>
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}" @selected(old('id_kategori') == $kategori->id_kategori)>
                        {{ $kategori->ket_kategori }}
                    </option>
                @endforeach
            </select>
            @error('id_kategori')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" required>
            @error('lokasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ket">Keterangan</label>
            <textarea id="ket" name="ket" required>{{ old('ket') }}</textarea>
            @error('ket')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Kirim Aspirasi</button>
    </form>

    <h2 id="status-penyelesaian">Status Penyelesaian</h2>
    <table border="1" cellpadding="6" cellspacing="0">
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
                        @switch($item->status)
                            @case('Menunggu')
                                <span style="background-color: yellow;">Menunggu</span>
                                @break
                            @case('Proses')
                                <span style="background-color: lightblue;">Proses</span>
                                @break
                            @case('Selesai')
                                <span style="background-color: lightgreen;">Selesai</span>
                                @break
                            @default
                                <span>{{ $item->status ?? '-' }}</span>
                        @endswitch
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data status.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2 id="histori-aspirasi">Histori Aspirasi</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Feedback</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aspirasi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->ket }}</td>
                    <td>
                        @switch($item->status)
                            @case('Menunggu')
                                <span style="background-color: yellow;">Menunggu</span>
                                @break
                            @case('Proses')
                                <span style="background-color: lightblue;">Proses</span>
                                @break
                            @case('Selesai')
                                <span style="background-color: lightgreen;">Selesai</span>
                                @break
                            @default
                                <span>{{ $item->status ?? '-' }}</span>
                        @endswitch
                    </td>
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
                    <td colspan="5">Belum ada data aspirasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2 id="umpan-balik">Umpan Balik</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Lokasi</th>
                <th>Feedback</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($feedbackItems as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->feedback }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada umpan balik.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2 id="progres-perbaikan">Progres Perbaikan</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Lokasi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($progresItems as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>
                        @if ($item->status === 'Proses')
                            <span style="background-color: lightblue;">Proses</span>
                        @elseif ($item->status === 'Selesai')
                            <span style="background-color: lightgreen;">Selesai</span>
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

</body>
</html>
