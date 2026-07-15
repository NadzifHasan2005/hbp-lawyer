<x-layout>
    <x-slot:title>Klien</x-slot:title>

    <style>
        .page-hero {
            background: linear-gradient(135deg, #0a1628 0%, #1e2e4f 60%, #0f1e3a 100%);
            padding: 5em 5%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(252,163,17,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(252,163,17,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }
        .page-hero-inner { position: relative; z-index: 1; }
        .page-hero-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            margin-bottom: 0.8em;
        }
        .page-hero h1 {
            font-family: var(--opensans-font);
            font-size: 3em;
            font-weight: 800;
            color: var(--text-color);
            margin: 0 0 0.5em;
            line-height: 1.15;
        }
        .page-hero p {
            font-family: var(--inria-font);
            font-size: 1.1em;
            color: rgba(238,238,238,0.65);
            max-width: 560px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── Client Grid ── */
        #clients-page {
            background: #f8f6f0;
            padding: 5em 5%;
        }
        .clients-section-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            text-align: center;
            margin-bottom: 0.6em;
        }
        .clients-section-title {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: #1e2e4f;
            text-align: center;
            margin: 0 0 0.4em;
        }
        .clients-section-divider {
            width: 40px;
            height: 3px;
            background: var(--gold-color-2);
            border-radius: 2px;
            margin: 0 auto 3em;
        }
        .clients-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5em;
            max-width: 1100px;
            margin: 0 auto;
        }
        .client-page-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.8em 1.4em;
            border: 1px solid rgba(0,0,0,0.07);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1em;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.25s, transform 0.25s;
        }
        .client-page-card.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .client-page-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transform: translateY(-4px);
        }
        .client-page-card-logo {
            width: 120px;
            height: 80px;
            object-fit: contain;
            border-radius: 6px;
        }
        .client-page-card-logo-empty {
            width: 80px;
            height: 80px;
            background: rgba(30,46,79,0.08);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            color: rgba(30,46,79,0.25);
        }
        .client-page-card h3 {
            font-family: var(--opensans-font);
            font-size: 0.92em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0;
        }
        .client-page-card .client-location {
            font-family: var(--inria-font);
            font-size: 0.8em;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.3em;
            margin: -0.4em 0 0;
        }
        .client-page-card .client-desc {
            font-family: var(--inria-font);
            font-size: 0.82em;
            color: #666;
            line-height: 1.6;
            margin: 0;
        }

        /* Empty state */
        .clients-empty {
            text-align: center;
            padding: 5em 2em;
            color: #999;
            grid-column: 1 / -1;
        }
        .clients-empty .empty-icon { font-size: 3em; margin-bottom: 0.5em; }

        /* Stats bar */
        .clients-stats {
            background: #0f1e3a;
            padding: 3em 5%;
            display: flex;
            justify-content: center;
            gap: 4em;
            flex-wrap: wrap;
        }
        .clients-stat {
            text-align: center;
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .clients-stat.visible { opacity: 1; transform: translateY(0); }
        .clients-stat-number {
            font-family: var(--opensans-font);
            font-size: 2.8em;
            font-weight: 800;
            color: var(--gold-color-2);
            line-height: 1;
        }
        .clients-stat-label {
            font-family: var(--inria-font);
            font-size: 0.9em;
            color: rgba(238,238,238,0.5);
            margin-top: 0.3em;
        }

        @media (max-width: 768px) {
            .page-hero { padding: 3.5em 1.5em; }
            .page-hero h1 { font-size: 2em; }
            #clients-page { padding: 3em 1.2em; }
            .clients-grid { grid-template-columns: repeat(2, 1fr); }
            .clients-stats { gap: 2em; padding: 2.5em 1.5em; }
        }
        @media (max-width: 480px) {
            .page-hero { padding: 2.5em 1em; }
            .page-hero h1 { font-size: 1.7em; }
            .page-hero p { font-size: 0.95em; }
            #clients-page { padding: 2.5em 1em; }
            .clients-grid { grid-template-columns: 1fr; }
            .clients-section-title { font-size: 1.5em; }
            .clients-stats { flex-direction: column; gap: 1.5em; padding: 2em 1.2em; }
            .clients-stat-number { font-size: 2.2em; }
        }
    </style>

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-label">HBP Law Firm</div>
            <h1>Klien Kami</h1>
            <p>Kepercayaan klien adalah fondasi utama kami. Berikut perusahaan dan institusi yang telah mempercayakan urusan hukum mereka kepada HBP.</p>
        </div>
    </section>

    <div class="clients-stats">
        <div class="clients-stat" id="stat1">
            <div class="clients-stat-number">20+</div>
            <div class="clients-stat-label">Tahun Pengalaman</div>
        </div>
        <div class="clients-stat" id="stat2" style="transition-delay:0.1s">
            <div class="clients-stat-number">{{ $clients->count() }}+</div>
            <div class="clients-stat-label">Klien Terpercaya</div>
        </div>
        <div class="clients-stat" id="stat3" style="transition-delay:0.2s">
            <div class="clients-stat-number">100%</div>
            <div class="clients-stat-label">Komitmen Profesional</div>
        </div>
    </div>

    <section id="clients-page">
        <div class="clients-section-label">Dipercaya Oleh</div>
        <h2 class="clients-section-title">Mitra & Klien HBP</h2>
        <div class="clients-section-divider"></div>

        <div class="clients-grid">
            @forelse($clients as $client)
                <div class="client-page-card">
                    @if($client->image)
                        <img class="client-page-card-logo"
                             src="{{ Storage::url($client->image) }}"
                             alt="{{ $client->title }}">
                    @else
                        <div class="client-page-card-logo-empty">🏢</div>
                    @endif
                    <h3>{{ $client->title }}</h3>
                    <div class="client-location">📍 {{ $client->berkedudukan }}</div>
                    @if($client->description)
                        <p class="client-desc">{{ $client->description }}</p>
                    @endif
                </div>
            @empty
                <div class="clients-empty">
                    <div class="empty-icon">🏢</div>
                    <p>Belum ada data klien.</p>
                </div>
            @endforelse
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { entry.target.classList.add('visible'); }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.client-page-card').forEach(function (el, i) {
                el.style.transitionDelay = (i * 0.06) + 's';
                observer.observe(el);
            });
            ['stat1','stat2','stat3'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) observer.observe(el);
            });
        });
    </script>

</x-layout>
