<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Manajemen Klien</title>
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
        }
        .admin-topbar-brand { font-size: 1.4em; font-weight: 800; color: #eeeeee; }
        .admin-topbar-brand span { color: #FCA311; }
        .admin-topbar-nav { display: flex; gap: 0.5em; }
        .admin-topbar-nav a {
            color: rgba(238,238,238,0.55);
            text-decoration: none;
            font-size: 0.85em;
            padding: 0.4em 0.9em;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .admin-topbar-nav a:hover,
        .admin-topbar-nav a.active { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.9); }

        .admin-page { padding: 2.5em; max-width: 1200px; margin: 0 auto; }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2em;
            animation: fadeInUp 0.5s 0.1s ease both;
        }
        .page-header-left .page-label {
            font-size: 0.72em;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #FCA311;
            margin-bottom: 0.3em;
        }
        .page-header-left h1 { font-size: 1.8em; font-weight: 700; color: #eeeeee; }

        .alert-success {
            background: rgba(39,174,96,0.12);
            border: 1px solid rgba(39,174,96,0.3);
            color: #6fcf97;
            padding: 0.9em 1.2em;
            border-radius: 8px;
            margin-bottom: 1.5em;
            font-size: 0.9em;
            animation: fadeInUp 0.4s ease both;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.4em;
            background: #FCA311;
            color: #0a1628;
            font-weight: 700;
            font-size: 0.88em;
            padding: 0.65em 1.4em;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px rgba(252,163,17,0.25);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(252,163,17,0.4); }

        .stats-bar {
            display: flex;
            gap: 1em;
            margin-bottom: 2em;
            animation: fadeInUp 0.5s 0.15s ease both;
        }
        .stat-card {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px;
            padding: 1em 1.5em;
            display: flex;
            flex-direction: column;
            gap: 0.2em;
            min-width: 140px;
        }
        .stat-value { font-size: 1.8em; font-weight: 700; color: #FCA311; line-height: 1; }
        .stat-label { font-size: 0.75em; color: rgba(238,238,238,0.45); text-transform: uppercase; letter-spacing: 0.1em; }

        /* ── Client grid ── */
        .client-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.2em;
            animation: fadeInUp 0.5s 0.2s ease both;
        }
        .client-item {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
            animation: fadeInUp 0.4s ease both;
        }
        .client-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.4);
            border-color: rgba(252,163,17,0.2);
        }
        .client-item:nth-child(1) { animation-delay: 0.05s; }
        .client-item:nth-child(2) { animation-delay: 0.10s; }
        .client-item:nth-child(3) { animation-delay: 0.15s; }
        .client-item:nth-child(4) { animation-delay: 0.20s; }
        .client-item:nth-child(5) { animation-delay: 0.25s; }
        .client-item:nth-child(6) { animation-delay: 0.30s; }

        .client-item-img {
            width: 100%;
            height: 130px;
            overflow: hidden;
            background: #0d1a2e;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .client-item-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 1em;
            transition: transform 0.3s;
        }
        .client-item:hover .client-item-img img { transform: scale(1.05); }
        .client-item-img .no-img {
            font-size: 3em;
            color: rgba(255,255,255,0.08);
        }

        .client-item-body { padding: 1em 1.2em 1.2em; }
        .client-item-title {
            font-size: 0.92em;
            font-weight: 700;
            color: #eeeeee;
            margin-bottom: 0.3em;
        }
        .client-item-location {
            font-size: 0.78em;
            color: rgba(238,238,238,0.4);
            margin-bottom: 0.6em;
            display: flex;
            align-items: center;
            gap: 0.3em;
        }
        .client-item-desc {
            font-size: 0.78em;
            color: rgba(238,238,238,0.45);
            line-height: 1.5;
            margin-bottom: 0.9em;
        }
        .client-item-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3em;
            padding: 0.2em 0.65em;
            border-radius: 20px;
            font-size: 0.72em;
            font-weight: 600;
        }
        .badge-active { background: rgba(39,174,96,0.15); color: #6fcf97; border: 1px solid rgba(39,174,96,0.25); }
        .badge-inactive { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.4); border: 1px solid rgba(255,255,255,0.08); }

        .item-actions { display: flex; gap: 0.4em; }
        .btn-edit {
            display: inline-flex; align-items: center; gap: 0.25em;
            background: rgba(252,163,17,0.1); color: #FCA311;
            border: 1px solid rgba(252,163,17,0.2);
            padding: 0.3em 0.8em; border-radius: 6px;
            font-size: 0.78em; font-weight: 600; text-decoration: none;
            transition: background 0.2s; cursor: pointer;
        }
        .btn-edit:hover { background: rgba(252,163,17,0.2); }
        .btn-delete {
            display: inline-flex; align-items: center; gap: 0.25em;
            background: rgba(192,57,43,0.1); color: #e74c3c;
            border: 1px solid rgba(192,57,43,0.2);
            padding: 0.3em 0.8em; border-radius: 6px;
            font-size: 0.78em; font-weight: 600; cursor: pointer;
            transition: background 0.2s;
        }
        .btn-delete:hover { background: rgba(192,57,43,0.2); }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5em 2em;
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
        }
        .empty-state .empty-icon { font-size: 3em; margin-bottom: 0.5em; opacity: 0.3; }
        .empty-state p { color: rgba(238,238,238,0.3); font-size: 0.9em; }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .admin-topbar { padding: 0.85em 1.2em; flex-wrap: wrap; gap: 0; }
            .admin-topbar-nav { gap: 0.3em; }
            .admin-topbar-nav a { font-size: 0.78em; padding: 0.35em 0.6em; }
            .admin-page { padding: 1.5em 1em; }
            .stats-bar { flex-wrap: wrap; }
            .stat-card { min-width: 100px; }
            .client-grid { grid-template-columns: repeat(2, 1fr); }
            .page-header { flex-direction: column; align-items: flex-start; gap: 0.8em; }
        }
        @media (max-width: 480px) {
            .admin-topbar-nav a { font-size: 0.72em; padding: 0.3em 0.5em; }
            .admin-page { padding: 1.2em 0.8em; }
            .client-grid { grid-template-columns: 1fr; }
            .stats-bar { gap: 0.6em; }
        }
    </style>
</head>
<body>

    <div class="admin-topbar">
        <div class="admin-topbar-brand">HBP<span>.</span> Admin</div>
        <nav class="admin-topbar-nav">
            <a href="{{ route('admin.dashboard') }}" class="active">🏠 Dashboard</a>
            <a href="{{ route('admin.services.index') }}">⚖️ Layanan</a>
            <a href="{{ route('admin.clients.index') }}" class="active">🏢 Klien</a>
            <a href="{{ route('home') }}">← Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" style="background:rgba(231,76,60,0.15);color:#e57373;border:1px solid rgba(231,76,60,0.25);padding:0.4em 0.9em;border-radius:6px;font-size:0.85em;cursor:pointer;">Logout</button>
            </form>
        </nav>
    </div>

    <div class="admin-page">

        @if(session('success'))
            <div class="alert-success">✓ {{ session('success') }}</div>
        @endif

        <div class="page-header">
            <div class="page-header-left">
                <div class="page-label">Panel Admin</div>
                <h1>Manajemen Klien</h1>
            </div>
            <a href="{{ route('admin.clients.create') }}" class="btn-primary">+ Tambah Klien</a>
        </div>

        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-value">{{ $clients->count() }}</div>
                <div class="stat-label">Total Klien</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $clients->where('is_active', true)->count() }}</div>
                <div class="stat-label">Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $clients->where('is_active', false)->count() }}</div>
                <div class="stat-label">Nonaktif</div>
            </div>
        </div>

        <div class="client-grid">
            @forelse($clients as $client)
                <div class="client-item">
                    <div class="client-item-img">
                        @if($client->image)
                            <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
                        @else
                            <div class="no-img">🏢</div>
                        @endif
                    </div>
                    <div class="client-item-body">
                        <div class="client-item-title">{{ $client->title }}</div>
                        <div class="client-item-location">📍 {{ $client->berkedudukan }}</div>
                        <div class="client-item-desc">{{ Str::limit($client->description, 70) }}</div>
                        <div class="client-item-footer">
                            @if($client->is_active)
                                <span class="badge badge-active">● Aktif</span>
                            @else
                                <span class="badge badge-inactive">● Nonaktif</span>
                            @endif
                            <div class="item-actions">
                                <a href="{{ route('admin.clients.edit', $client) }}" class="btn-edit">✏ Edit</a>
                                <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
                                      onsubmit="return confirm('Hapus klien ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">✕</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">🏢</div>
                    <p>Belum ada klien. Tambahkan klien pertama.</p>
                </div>
            @endforelse
        </div>

    </div>
</body>
</html>
