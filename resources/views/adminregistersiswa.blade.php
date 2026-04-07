<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Siswa</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #1f2937;
        }
        .container { max-width: 980px; margin: 20px auto; padding: 0 16px 28px; }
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
        input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button {
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: #0f766e;
            color: #fff;
            cursor: pointer;
            font-weight: 600;
            width: fit-content;
        }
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
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Register Siswa</h1>

        @include('adminnavbar')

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

        <div class="card">
            <h2>Form Tambah Siswa</h2>
            <form method="POST" action="{{ route('admin.siswa.store') }}">
                @csrf

                <div>
                    <label for="nis">NIS</label>
                    <input id="nis" type="number" name="nis" value="{{ old('nis') }}" required>
                </div>

                <div>
                    <label for="kelas">Kelas</label>
                    <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required>
                </div>

                <button type="submit">Simpan Siswa</button>
            </form>
        </div>

        <div class="card">
            <h2>Daftar Siswa</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $siswa)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->kelas }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
