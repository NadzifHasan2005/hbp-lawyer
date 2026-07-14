<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Layanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: sans-serif; padding: 2em; background: #f4f4f4; }
        h1 { margin-bottom: 1em; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 0.75em 1em; border: 1px solid #ddd; text-align: left; }
        th { background: #1e2e4f; color: white; }
        img { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; }
        .btn { padding: 0.4em 1em; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 0.9em; }
        .btn-add { background: #FCA311; color: black; font-weight: bold; }
        .btn-edit { background: #1e2e4f; color: white; }
        .btn-delete { background: #c0392b; color: white; }
        .alert { padding: 0.75em 1em; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 1em; }
        .badge-active { color: green; font-weight: bold; }
        .badge-inactive { color: gray; }
    </style>
</head>
<body>
    <h1>Manajemen Layanan</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.services.create') }}" class="btn btn-add">+ Tambah Layanan</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($service->image)
                            <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                        @else
                            <span style="color: #aaa;">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $service->title }}</td>
                    <td>{{ Str::limit($service->description, 80) }}</td>
                    <td>
                        @if($service->is_active)
                            <span class="badge-active">Aktif</span>
                        @else
                            <span class="badge-inactive">Nonaktif</span>
                        @endif
                    </td>
                    <td style="display: flex; gap: 0.5em;">
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                              onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color: #aaa;">Belum ada layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
