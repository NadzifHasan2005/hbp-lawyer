<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Edit Klien</title>
    <style>
        body { font-family: sans-serif; padding: 2em; background: #f4f4f4; max-width: 600px; margin: auto; }
        h1 { margin-bottom: 1.5em; }
        label { display: block; margin-bottom: 0.3em; font-weight: bold; }
        input[type=text], textarea, input[type=file] { width: 100%; padding: 0.5em; margin-bottom: 1.2em; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 120px; resize: vertical; }
        .btn { padding: 0.5em 1.5em; border: none; border-radius: 4px; cursor: pointer; font-size: 1em; }
        .btn-submit { background: #FCA311; color: black; font-weight: bold; }
        .btn-back { background: #ccc; color: black; text-decoration: none; padding: 0.5em 1.5em; border-radius: 4px; }
        .error { color: red; font-size: 0.85em; margin-top: -1em; margin-bottom: 0.8em; }
        .current-image { margin-bottom: 1em; }
        .current-image img { width: 120px; border-radius: 4px; border: 1px solid #ddd; }
        .form-actions { display: flex; gap: 1em; align-items: center; }
    </style>
</head>
<body>
    <h1>Edit Klien</h1>

    <form action="{{ route('admin.clients.update', $client) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="title">Nama Klien</label>
        <input type="text" id="title" name="title" value="{{ old('title', $client->title) }}">
        @error('title') <p class="error">{{ $message }}</p> @enderror

        <label for="berkedudukan">Berkedudukan</label>
        <input type="text" id="berkedudukan" name="berkedudukan" value="{{ old('berkedudukan', $client->berkedudukan) }}">
        @error('berkedudukan') <p class="error">{{ $message }}</p> @enderror

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description">{{ old('description', $client->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label for="image">Logo / Gambar (kosongkan jika tidak ingin mengubah)</label>
        @if($client->image)
            <div class="current-image">
                <p style="font-size:0.85em; color:#555; margin-bottom:0.4em;">Gambar saat ini:</p>
                <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        @error('image') <p class="error">{{ $message }}</p> @enderror

        <label>
            <input type="checkbox" name="is_active" value="1" {{ $client->is_active ? 'checked' : '' }}>
            Tampilkan di website
        </label>
        <br><br>

        <div class="form-actions">
            <button type="submit" class="btn btn-submit">Perbarui</button>
            <a href="{{ route('admin.clients.index') }}" class="btn-back">Batal</a>
        </div>
    </form>
</body>
</html>
