<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — Dashboard</title>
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
        .admin-topbar-brand { font-size: 1.4em; font-weight: 800; color: #eeeeee; letter-spacing: -0.02em; }
        .admin-topbar-brand span { color: #FCA311; }
        .admin-topbar-nav { display: flex; gap: 0.5em; align-items: center; }
        .admin-topbar-nav a {
            color: rgba(238,238,238,0.55);
            text-decoration: none;
            font-size: 0.85em;
            padding: 0.4em 0.9em;
            border-radius: 6px;
            transition: background 0.2s, color 0.2s;
        }
        .admin-topbar-nav a:hover { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.9); }
        .admin-topbar-nav a.active { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.9); }
        /* hamburger */
        .topbar-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
        }
        .topbar-toggle span {
            display: block; width: 22px; height: 2px;
            background: #eeeeee; border-radius: 2px;
            transition: transform 0.3s, opacity 0.3s;
        }
        .topbar-toggle.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .topbar-toggle.open span:nth-child(2) { opacity: 0; }
        .topbar-toggle.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

        /* ── Page ── */
        .admin-page { padding: 2.5em; max-width: 1200px; margin: 0 auto; }

        .page-header {
            margin-bottom: 2em;
            animation: fadeInUp 0.4s 0.05s ease both;
        }
        .page-label {
            font-size: 0.72em; font-weight: 700;
            letter-spacing: 0.18em; text-transform: uppercase;
            color: #FCA311; margin-bottom: 0.3em;
        }
        .page-header h1 { font-size: 1.8em; font-weight: 700; color: #eeeeee; }

        /* ── Stat Cards ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.2em;
            margin-bottom: 2.5em;
        }
        .stat-card {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            padding: 1.4em 1.6em;
            display: flex;
            align-items: center;
            gap: 1.2em;
            animation: fadeInUp 0.5s ease both;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(0,0,0,0.3); }
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.15s; }
        .stat-card:nth-child(3) { animation-delay: 0.2s; }
        .stat-card:nth-child(4) { animation-delay: 0.25s; }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4em; flex-shrink: 0;
        }
        .stat-icon-gold { background: rgba(252,163,17,0.12); }
        .stat-icon-green { background: rgba(39,174,96,0.12); }
        .stat-icon-blue { background: rgba(52,152,219,0.1); }
        .stat-icon-purple { background: rgba(155,89,182,0.1); }
        .stat-info {}
        .stat-value { font-size: 2em; font-weight: 800; color: #eeeeee; line-height: 1; }
        .stat-label { font-size: 0.78em; color: rgba(238,238,238,0.4); margin-top: 0.2em; text-transform: uppercase; letter-spacing: 0.08em; }

        /* ── Two-col layout ── */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5em;
            margin-bottom: 2em;
        }

        /* ── Quick actions ── */
        .dash-card {
            background: #111c2e;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            animation: fadeInUp 0.5s 0.3s ease both;
        }
        .dash-card-header {
            padding: 1.1em 1.4em;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dash-card-header h2 {
            font-size: 0.85em; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: rgba(238,238,238,0.45);
        }
        .dash-card-header a {
            font-size: 0.78em; color: #FCA311;
            text-decoration: none; transition: opacity 0.2s;
        }
        .dash-card-header a:hover { opacity: 0.75; }

        /* Quick action buttons */
        .quick-actions {
            padding: 1.4em;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8em;
        }
        .quick-btn {
            display: flex;
            align-items: center;
            gap: 0.7em;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 10px;
            padding: 1em 1.1em;
            text-decoration: none;
            transition: background 0.2s, border-color 0.2s, transform 0.2s;
            cursor: pointer;
        }
        .quick-btn:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(252,163,17,0.2);
            transform: translateY(-2px);
        }
        .quick-btn-icon {
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1em; flex-shrink: 0;
        }
        .quick-btn-gold { background: rgba(252,163,17,0.12); }
        .quick-btn-teal { background: rgba(22,160,133,0.12); }
        .quick-btn-info { background: rgba(52,152,219,0.12); }
        .quick-btn-rose { background: rgba(231,76,60,0.1); }
        .quick-btn-text { display: flex; flex-direction: column; }
        .quick-btn-text strong { font-size: 0.85em; font-weight: 600; color: #eeeeee; }
        .quick-btn-text span { font-size: 0.72em; color: rgba(238,238,238,0.4); margin-top: 0.1em; }

        /* ── Recent lists ── */
        .recent-list { padding: 0; }
        .recent-item {
            display: flex;
            align-items: center;
            gap: 1em;
            padding: 0.9em 1.4em;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
        }
        .recent-item:last-child { border-bottom: none; }
        .recent-item:hover { background: rgba(252,163,17,0.03); }
        .recent-thumb {
            width: 44px; height: 34px;
            border-radius: 6px; overflow: hidden;
            background: #0d1a2e; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2em; color: rgba(252,163,17,0.2);
            border: 1px solid rgba(255,255,255,0.06);
        }
        .recent-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .recent-info { flex: 1; min-width: 0; }
        .recent-title {
            font-size: 0.85em; font-weight: 600; color: #eeeeee;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .recent-sub { font-size: 0.75em; color: rgba(238,238,238,0.38); margin-top: 0.15em; }
        .recent-badge {
            font-size: 0.7em; font-weight: 600; padding: 0.2em 0.6em;
            border-radius: 20px; flex-shrink: 0;
        }
        .badge-active { background: rgba(39,174,96,0.15); color: #6fcf97; border: 1px solid rgba(39,174,96,0.2); }
        .badge-inactive { background: rgba(255,255,255,0.06); color: rgba(238,238,238,0.35); border: 1px solid rgba(255,255,255,0.08); }
        .recent-edit-btn {
            font-size: 0.75em; color: rgba(252,163,17,0.7);
            text-decoration: none; padding: 0.2em 0.6em;
            border: 1px solid rgba(252,163,17,0.15);
            border-radius: 5px; transition: background 0.2s;
        }
        .recent-edit-btn:hover { background: rgba(252,163,17,0.1); color: #FCA311; }
        .empty-row {
            padding: 3em 1.4em; text-align: center;
            color: rgba(238,238,238,0.25); font-size: 0.85em;
        }

        /* ── Website preview links ── */
        .website-links {
            animation: fadeInUp 0.5s 0.4s ease both;
        }
        .website-links-grid {
            padding: 1.4em;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.8em;
        }
        .web-link {
            display: flex; flex-direction: column; align-items: center;
            gap: 0.5em; text-decoration: none;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 10px; padding: 1em 0.8em;
            transition: background 0.2s, border-color 0.2s;
            text-align: center;
        }
        .web-link:hover { background: rgba(255,255,255,0.07); border-color: rgba(252,163,17,0.15); }
        .web-link-icon { font-size: 1.4em; }
        .web-link-label { font-size: 0.75em; color: rgba(238,238,238,0.55); }

        /* ── Animations ── */
        @keyframes slideDown { from { opacity:0; transform:translateY(-20px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeInUp  { from { opacity:0; transform:translateY(16px); }  to { opacity:1; transform:translateY(0); } }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-grid { grid-template-columns: 1fr; }
            .website-links-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 640px) {
            .admin-topbar { padding: 0.85em 1.2em; flex-wrap: wrap; gap: 0; }
            .topbar-toggle { display: flex; }
            .admin-topbar-nav {
                display: none; flex-direction: column; width: 100%;
                padding: 0.5em 0 0.8em; gap: 0.2em;
            }
            .admin-topbar-nav.open { display: flex; }
            .admin-topbar-nav a { padding: 0.6em 0.5em; width: 100%; }
            .admin-page { padding: 1.4em 1em; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.8em; }
            .stat-card { padding: 1em 1.1em; gap: 0.8em; }
            .stat-value { font-size: 1.6em; }
            .quick-actions { grid-template-columns: 1fr; }
            .website-links-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 400px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="admin-topbar">
        <div class="admin-topbar-brand">HBP<span>.</span> Admin</div>
        <button class="topbar-toggle" id="topbarToggle">
            <span></span><span></span><span></span>
        </button>
        <nav class="admin-topbar-nav" id="topbarNav">
            <a href="{{ route('admin.dashboard') }}" class="active">🏠 Dashboard</a>
            <a href="{{ route('admin.services.index') }}">⚖️ Layanan</a>
            <a href="{{ route('admin.clients.index') }}">🏢 Klien</a>
            <a href="{{ route('home') }}" target="_blank">← Lihat Website</a>
            <form action="{{ route('admin.logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" style="background:rgba(231,76,60,0.15);color:#e57373;border:1px solid rgba(231,76,60,0.25);padding:0.4em 0.9em;border-radius:6px;font-size:0.85em;cursor:pointer;transition:background 0.2s;" onmouseover="this.style.background='rgba(231,76,60,0.28)'" onmouseout="this.style.background='rgba(231,76,60,0.15)'">
                    Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="admin-page">

        <div class="page-header">
            <div class="page-label">Panel Admin</div>
            <h1>Dashboard</h1>
        </div>

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-gold">⚖️</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $totalServices }}</div>
                    <div class="stat-label">Total Layanan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">✅</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $activeServices }}</div>
                    <div class="stat-label">Layanan Aktif</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">🏢</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $totalClients }}</div>
                    <div class="stat-label">Total Klien</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-purple">⭐</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $activeClients }}</div>
                    <div class="stat-label">Klien Aktif</div>
                </div>
            </div>
        </div>

        {{-- Quick actions + recent services --}}
        <div class="dashboard-grid">

            {{-- Quick Actions --}}
            <div class="dash-card">
                <div class="dash-card-header">
                    <h2>Aksi Cepat</h2>
                </div>
                <div class="quick-actions">
                    <a href="{{ route('admin.services.create') }}" class="quick-btn">
                        <div class="quick-btn-icon quick-btn-gold">➕</div>
                        <div class="quick-btn-text">
                            <strong>Tambah Layanan</strong>
                            <span>Buat layanan baru</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.clients.create') }}" class="quick-btn">
                        <div class="quick-btn-icon quick-btn-teal">➕</div>
                        <div class="quick-btn-text">
                            <strong>Tambah Klien</strong>
                            <span>Daftarkan klien baru</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="quick-btn">
                        <div class="quick-btn-icon quick-btn-info">⚖️</div>
                        <div class="quick-btn-text">
                            <strong>Kelola Layanan</strong>
                            <span>Edit atau hapus</span>
                        </div>
                    </a>
                    <a href="{{ route('admin.clients.index') }}" class="quick-btn">
                        <div class="quick-btn-icon quick-btn-rose">🏢</div>
                        <div class="quick-btn-text">
                            <strong>Kelola Klien</strong>
                            <span>Edit atau hapus</span>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Recent Services --}}
            <div class="dash-card" style="animation-delay:0.35s">
                <div class="dash-card-header">
                    <h2>Layanan Terbaru</h2>
                    <a href="{{ route('admin.services.index') }}">Lihat semua →</a>
                </div>
                <div class="recent-list">
                    @forelse($latestServices as $service)
                        <div class="recent-item">
                            <div class="recent-thumb">
                                @if($service->image)
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                                @else
                                    ⚖
                                @endif
                            </div>
                            <div class="recent-info">
                                <div class="recent-title">{{ $service->title }}</div>
                                <div class="recent-sub">{{ Str::limit($service->description, 45) }}</div>
                            </div>
                            <span class="recent-badge {{ $service->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <a href="{{ route('admin.services.edit', $service) }}" class="recent-edit-btn">Edit</a>
                        </div>
                    @empty
                        <div class="empty-row">Belum ada layanan</div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Recent clients + website links --}}
        <div class="dashboard-grid">

            {{-- Recent Clients --}}
            <div class="dash-card" style="animation-delay:0.4s">
                <div class="dash-card-header">
                    <h2>Klien Terbaru</h2>
                    <a href="{{ route('admin.clients.index') }}">Lihat semua →</a>
                </div>
                <div class="recent-list">
                    @forelse($latestClients as $client)
                        <div class="recent-item">
                            <div class="recent-thumb">
                                @if($client->image)
                                    <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
                                @else
                                    🏢
                                @endif
                            </div>
                            <div class="recent-info">
                                <div class="recent-title">{{ $client->title }}</div>
                                <div class="recent-sub">📍 {{ $client->berkedudukan }}</div>
                            </div>
                            <span class="recent-badge {{ $client->is_active ? 'badge-active' : 'badge-inactive' }}">
                                {{ $client->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <a href="{{ route('admin.clients.edit', $client) }}" class="recent-edit-btn">Edit</a>
                        </div>
                    @empty
                        <div class="empty-row">Belum ada klien</div>
                    @endforelse
                </div>
            </div>

            {{-- Website Pages --}}
            <div class="dash-card website-links" style="animation-delay:0.45s">
                <div class="dash-card-header">
                    <h2>Halaman Website</h2>
                    <a href="{{ route('home') }}" target="_blank">Buka website →</a>
                </div>
                <div class="website-links-grid">
                    <a href="{{ route('home') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">🏠</div>
                        <div class="web-link-label">Beranda</div>
                    </a>
                    <a href="{{ route('services') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">⚖️</div>
                        <div class="web-link-label">Layanan</div>
                    </a>
                    <a href="{{ route('about') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">📖</div>
                        <div class="web-link-label">Tentang</div>
                    </a>
                    <a href="{{ route('team') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">👥</div>
                        <div class="web-link-label">Tim</div>
                    </a>
                    <a href="{{ route('client') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">🤝</div>
                        <div class="web-link-label">Klien</div>
                    </a>
                    <a href="{{ route('contact') }}" target="_blank" class="web-link">
                        <div class="web-link-icon">📞</div>
                        <div class="web-link-label">Kontak</div>
                    </a>
                </div>
            </div>

        </div>

    </div>

    <script>
        document.getElementById('topbarToggle').addEventListener('click', function () {
            this.classList.toggle('open');
            document.getElementById('topbarNav').classList.toggle('open');
        });
    </script>

</body>
</html>
