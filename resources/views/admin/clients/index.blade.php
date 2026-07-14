<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Klien</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: sans-serif; padding: 2em; background: #f4f4f4; }
        h1 { margin-bottom: 1em; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 0.75em 1em; border: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #1e2e4f; color: white; }
        img { width: 80px; height: 60px; object-fit: cover; border-radius: 4px; }
        .btn { padding: 0.4em 1em; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: 0.9em; }
        .btn-add { background: #FCA311; color: black; font-weight: bold; }
        .btn-edit { background: #1e2e4f; color: white; }
        .btn-delete { background: #c0392b; color: white; }
        .alert { padding: 0.75em 1em; background: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 1em; }
        .badge-active { color: green; font-weight: bold; }
        .badge-inactive { color: gray; }
        .td-actions { display: flex; gap: 0.5em; }
    </style>
</head>
<body>
    <h1>Manajemen Klien</h1>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.clients.create') }}" class="btn btn-add">+ Tambah Klien</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Logo</th>
                <th>Nama Klien</th>
                <th>Berkedudukan</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($client->image)
                            <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
                        @else
                            <span style="color: #aaa;">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $client->title }}</td>
                    <td>{{ $client->berkedudukan }}</td>
                    <td>{{ Str::limit($client->description, 60) }}</td>
                    <td>
                        @if($client->is_active)
                            <span class="badge-active">Aktif</span>
                        @else
                            <span class="badge-inactive">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="td-actions">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
                                  onsubmit="return confirm('Hapus klien ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color: #aaa;">Belum ada klien.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
