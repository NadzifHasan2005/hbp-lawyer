<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Edit Layanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Open Sans', sans-serif;
            background: #0a1628;
            color: #eeeeee;
            min-height: 100vh;
        }

        .admin-topbar {
            background: #111c2e;
            border-bottom: 1px solid rgba(252,163,17,0.15);
            padding: 1em 2.5em;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideDown 0.5s ease both;
            border-radius: 12px;
        }
        .admin-topbar-brand { font-size: 1.4em; font-weight: 800; color: #eeeeee; }
        .admin-topbar-brand span { color: #FCA311; }
        .admin-topbar-nav { display: flex; gap: 0.5em; border-radius:12px; }
        .admin-topbar-nav a {
            color: rgba(238,238,238,0.55);
            text-decoration: none;
            font-size: 0.85em;
            padding: 0.4em 0.9em;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .admin-topbar-nav a:hover { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.9); }

        .admin-page { padding: 2.5em; max-width: 720px; margin: 0 auto; }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5em;
            margin-bottom: 1.8em;
            font-size: 0.82em;
            color: rgba(238,238,238,0.35);
            animation: fadeInUp 0.4s ease both;
        }
        .breadcrumb a { color: rgba(238,238,238,0.45); text-decoration: none; transition: color 0.2s; }
        .breadcrumb a:hover { color: #FCA311; }
        .breadcrumb .sep { color: rgba(238,238,238,0.2); }
        .breadcrumb .current { color: rgba(238,238,238,0.7); }

        .form-card {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            animation: fadeInUp 0.5s 0.1s ease both;
        }
        .form-card-header {
            padding: 1.4em 2em;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .form-card-header-left { display: flex; align-items: center; gap: 0.8em; }
        .header-icon {
            width: 36px; height: 36px;
            background: rgba(252,163,17,0.12);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1em;
        }
        .form-card-header h1 { font-size: 1.2em; font-weight: 700; color: #eeeeee; }
        .form-card-header p { font-size: 0.8em; color: rgba(238,238,238,0.4); margin-top: 0.1em; }

        /* editing badge */
        .editing-badge {
            background: rgba(252,163,17,0.1);
            border: 1px solid rgba(252,163,17,0.2);
            color: #FCA311;
            font-size: 0.75em;
            font-weight: 600;
            padding: 0.3em 0.8em;
            border-radius: 20px;
        }

        .form-body { padding: 2em; }

        .form-group {
            margin-bottom: 1.4em;
            animation: fadeInUp 0.4s ease both;
        }
        .form-group:nth-child(1) { animation-delay: 0.15s; }
        .form-group:nth-child(2) { animation-delay: 0.20s; }
        .form-group:nth-child(3) { animation-delay: 0.25s; }
        .form-group:nth-child(4) { animation-delay: 0.30s; }
        .form-group:nth-child(5) { animation-delay: 0.35s; }

        label {
            display: block;
            font-size: 0.8em;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(238,238,238,0.55);
            margin-bottom: 0.5em;
        }
        input[type=text], textarea {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 0.75em 1em;
            color: #eeeeee;
            font-family: 'Open Sans', sans-serif;
            font-size: 0.9em;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        input[type=text]:focus, textarea:focus {
            border-color: rgba(252,163,17,0.5);
            box-shadow: 0 0 0 3px rgba(252,163,17,0.08);
        }
        textarea { height: 110px; resize: vertical; }

        /* current image */
        .current-image-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 1em;
            display: flex;
            align-items: center;
            gap: 1em;
            margin-bottom: 1em;
        }
        .current-image-box img {
            width: 90px;
            height: 66px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid rgba(252,163,17,0.15);
        }
        .current-image-box-info { font-size: 0.82em; color: rgba(238,238,238,0.45); }
        .current-image-box-info strong { display: block; color: rgba(238,238,238,0.7); margin-bottom: 0.2em; }

        .file-upload-area {
            border: 2px dashed rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 1.5em;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }
        .file-upload-area:hover { border-color: rgba(252,163,17,0.35); background: rgba(252,163,17,0.03); }
        .file-upload-area input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .file-upload-text { font-size: 0.82em; color: rgba(238,238,238,0.4); }
        .file-upload-text span { color: #FCA311; }
        .file-preview { margin-top: 1em; display: none; }
        .file-preview img { max-width: 140px; border-radius: 8px; border: 1px solid rgba(252,163,17,0.2); }

        .toggle-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            padding: 1em 1.2em;
        }
        .toggle-group-label { font-size: 0.9em; color: rgba(238,238,238,0.8); }
        .toggle-group-label small { display: block; font-size: 0.8em; color: rgba(238,238,238,0.35); margin-top: 0.2em; }
        .toggle-switch { position: relative; width: 44px; height: 24px; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; inset: 0;
            background: rgba(255,255,255,0.1);
            border-radius: 24px; cursor: pointer; transition: background 0.3s;
        }
        .toggle-slider::before {
            content: ''; position: absolute;
            width: 18px; height: 18px; left: 3px; top: 3px;
            background: white; border-radius: 50%; transition: transform 0.3s;
        }
        .toggle-switch input:checked + .toggle-slider { background: #FCA311; }
        .toggle-switch input:checked + .toggle-slider::before { transform: translateX(20px); }

        .field-error { color: #e74c3c; font-size: 0.8em; margin-top: 0.4em; }

        .form-actions {
            display: flex;
            gap: 1em;
            padding: 1.4em 2em;
            border-top: 1px solid rgba(255,255,255,0.06);
            background: rgba(255,255,255,0.02);
            animation: fadeInUp 0.4s 0.4s ease both;
        }
        .btn-submit {
            display: inline-flex; align-items: center; gap: 0.4em;
            background: #FCA311; color: #0a1628;
            font-weight: 700; font-size: 0.9em;
            padding: 0.7em 1.8em; border-radius: 8px; border: none; cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px rgba(252,163,17,0.25);
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(252,163,17,0.4); }
        .btn-cancel {
            display: inline-flex; align-items: center; gap: 0.4em;
            background: transparent; color: rgba(238,238,238,0.5); font-size: 0.9em;
            padding: 0.7em 1.4em; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);
            text-decoration: none; transition: background 0.2s, color 0.2s; cursor: pointer;
        }
        .btn-cancel:hover { background: rgba(255,255,255,0.05); color: rgba(238,238,238,0.8); }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .admin-topbar { padding: 0.85em 1.2em; }
            .admin-topbar-nav a { font-size: 0.78em; padding: 0.35em 0.6em; }
            .admin-page { padding: 1.5em 1em; }
            .form-card-header { padding: 1.1em 1.2em; }
            .form-body { padding: 1.4em 1.2em; }
            .form-actions { padding: 1.1em 1.2em; }
        }
        @media (max-width: 480px) {
            .admin-topbar-nav a { font-size: 0.72em; padding: 0.3em 0.5em; }
            .admin-page { padding: 1.2em 0.8em; }
            .toggle-group { flex-direction: column; align-items: flex-start; gap: 0.8em; }
            .editing-badge { display: none; }
        }
    </style>
</head>
<body>

    <div class="admin-topbar">
        <div class="admin-topbar-brand">HBP<span>.</span> Admin</div>
        <nav class="admin-topbar-nav">
            <a href="{{ route('admin.dashboard') }}" class="active">🏠 Dashboard</a>
            <a href="{{ route('admin.services.index') }}">⚖️ Layanan</a>
            <a href="{{ route('admin.clients.index') }}">🏢 Klien</a>
            <a href="{{ route('home') }}">← Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" style="background:rgba(231,76,60,0.15);color:#e57373;border:1px solid rgba(231,76,60,0.25);padding:0.4em 0.9em;border-radius:6px;font-size:0.85em;cursor:pointer;">Logout</button>
            </form>
        </nav>
    </div>

    <div class="admin-page">

        <div class="breadcrumb">
            <a href="{{ route('admin.services.index') }}">Layanan</a>
            <span class="sep">›</span>
            <span class="current">Edit — {{ $service->title }}</span>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-header-left">
                    <div class="header-icon">✏️</div>
                    <div>
                        <h1>Edit Layanan</h1>
                        <p>Perbarui informasi layanan hukum</p>
                    </div>
                </div>
                <span class="editing-badge">ID #{{ $service->id }}</span>
            </div>

            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-body">

                    <div class="form-group">
                        <label for="title">Judul Layanan</label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $service->title) }}">
                        @error('title') <p class="field-error">⚠ {{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description">{{ old('description', $service->description) }}</textarea>
                        @error('description') <p class="field-error">⚠ {{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label>Gambar</label>
                        @if($service->image)
                            <div class="current-image-box">
                                <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                                <div class="current-image-box-info">
                                    <strong>Gambar saat ini</strong>
                                    Kosongkan jika tidak ingin mengubah
                                </div>
                            </div>
                        @endif
                        <div class="file-upload-area">
                            <input type="file" id="image" name="image" accept="image/*"
                                   onchange="previewImage(this)">
                            <div class="file-upload-text">
                                🖼 <span>Pilih gambar baru</span> · JPG, PNG, WEBP · Maks 2MB
                            </div>
                            <div class="file-preview" id="filePreview">
                                <img id="previewImg" src="" alt="Preview">
                            </div>
                        </div>
                        @error('image') <p class="field-error">⚠ {{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <div class="toggle-group">
                            <div class="toggle-group-label">
                                Tampilkan di Website
                                <small>Layanan akan muncul di halaman publik</small>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_active" value="1"
                                       {{ $service->is_active ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">✓ Perbarui Layanan</button>
                    <a href="{{ route('admin.services.index') }}" class="btn-cancel">✕ Batal</a>
                </div>
            </form>
        </div>

    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('filePreview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
