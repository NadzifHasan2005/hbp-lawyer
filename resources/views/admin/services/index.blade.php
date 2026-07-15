<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Manajemen Layanan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Open Sans', sans-serif;
            background: #0a1628;
            color: #eeeeee;
            min-height: 100vh;
        }

        /* ── Topbar ── */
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
        .admin-topbar-brand {
            font-size: 1.4em;
            font-weight: 800;
            color: #eeeeee;
            letter-spacing: -0.02em;
        }
        .admin-topbar-brand span { color: #FCA311; }
        .admin-topbar-nav { display: flex; gap: 0.5em; }
        .admin-topbar-nav a {
            color: rgba(238,238,238,0.45);
            text-decoration: none;
            font-size: 0.85em;
            padding: 0.4em 0.9em;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .admin-topbar-nav a:hover,
        .admin-topbar-nav a.active {
            background: rgba(255,255,255,0.06);
            color: rgba(238,238,238,0.9);
        }

        /* ── Page wrapper ── */
        .admin-page {
            padding: 2.5em;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ── Page header ── */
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
        .page-header-left h1 {
            font-size: 1.8em;
            font-weight: 700;
            color: #eeeeee;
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
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(252,163,17,0.4);
        }

        /* ── Alert ── */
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

        /* ── Stats bar ── */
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
        .stat-card .stat-value {
            font-size: 1.8em;
            font-weight: 700;
            color: #FCA311;
            line-height: 1;
        }
        .stat-card .stat-label {
            font-size: 0.75em;
            color: rgba(238,238,238,0.45);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* ── Table card ── */
        .table-card {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            animation: fadeInUp 0.5s 0.2s ease both;
        }
        .table-card-header {
            padding: 1.2em 1.6em;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 0.8em;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(238,238,238,0.4);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background: rgba(252,163,17,0.06);
            padding: 0.9em 1.2em;
            text-align: left;
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(238,238,238,0.45);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
            animation: fadeInRow 0.4s ease both;
        }
        tbody tr:hover { background: rgba(252,163,17,0.04); }
        tbody tr:last-child { border-bottom: none; }
        td {
            padding: 1em 1.2em;
            vertical-align: middle;
            font-size: 0.88em;
            color: rgba(238,238,238,0.8);
        }
        .td-img img {
            width: 70px;
            height: 52px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .td-img .no-img {
            width: 70px;
            height: 52px;
            background: rgba(255,255,255,0.04);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4em;
            color: rgba(255,255,255,0.12);
            border: 1px dashed rgba(255,255,255,0.1);
        }
        .td-title { font-weight: 600; color: #eeeeee; }
        .td-desc { color: rgba(238,238,238,0.5); font-size: 0.85em; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3em;
            padding: 0.25em 0.75em;
            border-radius: 20px;
            font-size: 0.78em;
            font-weight: 600;
        }
        .badge-active {
            background: rgba(39,174,96,0.15);
            color: #6fcf97;
            border: 1px solid rgba(39,174,96,0.25);
        }
        .badge-inactive {
            background: rgba(255,255,255,0.06);
            color: rgba(238,238,238,0.4);
            border: 1px solid rgba(255,255,255,0.08);
        }
        .td-actions { display: flex; gap: 0.5em; align-items: center; }
        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 0.3em;
            background: rgba(252,163,17,0.1);
            color: #FCA311;
            border: 1px solid rgba(252,163,17,0.2);
            padding: 0.35em 0.9em;
            border-radius: 6px;
            font-size: 0.82em;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s;
            cursor: pointer;
        }
        .btn-edit:hover {
            background: rgba(252,163,17,0.2);
            border-color: rgba(252,163,17,0.4);
        }
        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 0.3em;
            background: rgba(192,57,43,0.1);
            color: #e74c3c;
            border: 1px solid rgba(192,57,43,0.2);
            padding: 0.35em 0.9em;
            border-radius: 6px;
            font-size: 0.82em;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-delete:hover {
            background: rgba(192,57,43,0.2);
            border-color: rgba(192,57,43,0.4);
        }
        .empty-state {
            text-align: center;
            padding: 4em 2em;
        }
        .empty-state .empty-icon { font-size: 3em; margin-bottom: 0.5em; opacity: 0.3; }
        .empty-state p { color: rgba(238,238,238,0.3); font-size: 0.9em; }

        /* ── Animations ── */
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInRow {
            from { opacity: 0; transform: translateX(-10px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* stagger rows */
        tbody tr:nth-child(1) { animation-delay: 0.05s; }
        tbody tr:nth-child(2) { animation-delay: 0.10s; }
        tbody tr:nth-child(3) { animation-delay: 0.15s; }
        tbody tr:nth-child(4) { animation-delay: 0.20s; }
        tbody tr:nth-child(5) { animation-delay: 0.25s; }
        tbody tr:nth-child(6) { animation-delay: 0.30s; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .admin-topbar { padding: 0.85em 1.2em; flex-wrap: wrap; gap: 0; }
            .admin-topbar-nav { gap: 0.3em; }
            .admin-topbar-nav a { font-size: 0.78em; padding: 0.35em 0.6em; }
            .admin-page { padding: 1.5em 1em; }
            .stats-bar { flex-wrap: wrap; }
            .stat-card { min-width: 120px; }
            table { font-size: 0.82em; }
            thead th, td { padding: 0.65em 0.7em; }
            .td-img img { width: 56px; height: 42px; }
        }
        @media (max-width: 560px) {
            .admin-topbar-nav { display: none; flex-direction: column; width: 100%; padding: 0.4em 0 0.6em; }
            .admin-topbar-nav.open { display: flex; }
            /* hide less important columns */
            thead th:nth-child(4),
            td:nth-child(4) { display: none; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 1em; }
        }
    </style>
</head>
<body>

    <div class="admin-topbar">
        <div class="admin-topbar-brand">HBP<span>.</span> Admin</div>
        <nav class="admin-topbar-nav">
            <a href="{{ route('admin.dashboard') }}" class="active">🏠 Dashboard</a>
            <a href="{{ route('admin.services.index') }}" class="active">⚖️ Layanan</a>
            <a href="{{ route('admin.clients.index') }}">🏢 Klien</a>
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
                <h1>Manajemen Layanan</h1>
            </div>
            <a href="{{ route('admin.services.create') }}" class="btn-primary">
                + Tambah Layanan
            </a>
        </div>

        <div class="stats-bar">
            <div class="stat-card">
                <div class="stat-value">{{ $services->count() }}</div>
                <div class="stat-label">Total Layanan</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $services->where('is_active', true)->count() }}</div>
                <div class="stat-label">Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-value">{{ $services->where('is_active', false)->count() }}</div>
                <div class="stat-label">Nonaktif</div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-card-header">Daftar Layanan</div>
            <table>
                <thead>
                    <tr>
                        <th style="width:40px">#</th>
                        <th style="width:90px">Gambar</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th style="width:100px">Status</th>
                        <th style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="td-img">
                                @if($service->image)
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                                @else
                                    <div class="no-img">⚖</div>
                                @endif
                            </td>
                            <td class="td-title">{{ $service->title }}</td>
                            <td class="td-desc">{{ Str::limit($service->description, 70) }}</td>
                            <td>
                                @if($service->is_active)
                                    <span class="badge badge-active">● Aktif</span>
                                @else
                                    <span class="badge badge-inactive">● Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="td-actions">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit">✏ Edit</a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                          onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">✕ Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">⚖️</div>
                                    <p>Belum ada layanan. Tambahkan layanan pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
