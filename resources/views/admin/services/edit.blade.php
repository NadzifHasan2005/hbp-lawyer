<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Edit Layanan</title>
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
        .current-image { margin-bottom: 1em; }
        .current-image img { width: 120px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Edit Layanan</h1>

    <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="title">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description">{{ old('description', $service->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label for="image">Gambar (kosongkan jika tidak ingin mengubah)</label>
        @if($service->image)
            <div class="current-image">
                <p style="font-size:0.85em; color:#555;">Gambar saat ini:</p>
                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="error">{{ $message }}</p> @enderror

        <label>
            <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }}>
            Tampilkan di website
        </label>
        <br><br>

        <div style="display: flex; gap: 1em;">
            <button type="submit" class="btn btn-submit">Perbarui</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-back">Batal</a>
        </div>
    </form>
</body>
</html>
