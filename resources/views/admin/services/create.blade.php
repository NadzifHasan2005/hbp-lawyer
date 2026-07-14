<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Tambah Layanan</title>
    <style>
        body { font-family: sans-serif; padding: 2em; background: #f4f4f4; max-width: 600px; margin: auto; }
        h1 { margin-bottom: 1.5em; }
        label { display: block; margin-bottom: 0.3em; font-weight: bold; }
        input[type=text], textarea, input[type=file] { width: 100%; padding: 0.5em; margin-bottom: 1.2em; border: 1px solid #ccc; border-radius: 4px; }
        textarea { height: 120px; resize: vertical; }
        .btn { padding: 0.5em 1.5em; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; }
        .btn-submit { background: #FCA311; color: black; font-weight: bold; }
        .btn-back { background: #ccc; color: black; text-decoration: none; }
        .error { color: red; font-size: 0.85em; margin-top: -1em; margin-bottom: 0.8em; }
    </style>
</head>
<body>
    <h1>Tambah Layanan</h1>

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="title">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Hukum Perdata">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" placeholder="Jelaskan layanan ini...">{{ old('description') }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label for="image">Gambar (opsional)</label>
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="error">{{ $message }}</p> @enderror

        <label>
            <input type="checkbox" name="is_active" value="1" checked> Tampilkan di website
        </label>
        <br><br>

        <div style="display: flex; gap: 1em;">
            <button type="submit" class="btn btn-submit">Simpan</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-back">Batal</a>
        </div>
    </form>
</body>
</html>
