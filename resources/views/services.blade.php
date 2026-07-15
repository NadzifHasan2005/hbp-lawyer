<x-layout>
    <x-slot:title>Layanan</x-slot:title>

    <style>
        /* ── Page Hero ── */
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

        /* ── Services Grid ── */
        #services-page {
            background: #f8f6f0;
            padding: 5em 5%;
        }
        .services-page-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.8em;
            max-width: 1100px;
            margin: 0 auto;
        }
        .service-page-card {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.07);
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1), box-shadow 0.3s;
            opacity: 0;
            transform: translateY(24px);
        }
        .service-page-card.visible {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.6s ease, transform 0.6s ease, box-shadow 0.3s, transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
        }
        .service-page-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.12);
        }
        .service-page-card-img {
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: #0f1e3a;
        }
        .service-page-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .service-page-card:hover .service-page-card-img img { transform: scale(1.06); }
        .service-page-card-img-empty {
            width: 100%;
            height: 200px;
            background: #0f1e3a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5em;
            color: rgba(252,163,17,0.2);
        }
        .service-page-card-body {
            padding: 1.4em 1.5em 1.6em;
        }
        .service-page-card-body h3 {
            font-family: var(--opensans-font);
            font-size: 1.05em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0 0 0.6em;
        }
        .service-page-card-body p {
            font-family: var(--inria-font);
            font-size: 0.9em;
            color: #555;
            line-height: 1.65;
            margin: 0;
        }
        .service-page-card-tag {
            display: inline-block;
            background: rgba(252,163,17,0.12);
            color: #b87500;
            font-family: var(--opensans-font);
            font-size: 0.72em;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.25em 0.8em;
            border-radius: 20px;
            margin-bottom: 0.7em;
        }

        /* Empty state */
        .services-empty-state {
            text-align: center;
            padding: 5em 2em;
            color: #999;
            grid-column: 1 / -1;
        }
        .services-empty-state .empty-icon { font-size: 3em; margin-bottom: 0.5em; }

        /* CTA Section */
        .services-cta {
            background: #0f1e3a;
            padding: 4em 5%;
            text-align: center;
        }
        .services-cta h2 {
            font-family: var(--opensans-font);
            font-size: 1.8em;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 0.5em;
        }
        .services-cta p {
            font-family: var(--inria-font);
            font-size: 1em;
            color: rgba(238,238,238,0.6);
            margin-bottom: 1.5em;
        }
        .services-cta a {
            display: inline-flex;
            align-items: center;
            gap: 0.5em;
            background: var(--gold-color-2);
            color: #0a1628;
            font-family: var(--opensans-font);
            font-weight: 700;
            font-size: 0.95em;
            padding: 0.75em 2em;
            border-radius: 8px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px rgba(252,163,17,0.3);
        }
        .services-cta a:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(252,163,17,0.45);
        }

        @media (max-width: 768px) {
            .page-hero { padding: 3.5em 1.5em; }
            .page-hero h1 { font-size: 2em; }
            #services-page { padding: 3em 1.2em; }
            .services-page-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .page-hero { padding: 2.5em 1em; }
            .page-hero h1 { font-size: 1.7em; }
            .page-hero p { font-size: 0.95em; }
            #services-page { padding: 2.5em 1em; }
            .services-cta { padding: 3em 1.2em; }
            .services-cta h2 { font-size: 1.4em; }
            .service-page-card-img,
            .service-page-card-img-empty { height: 160px; }
        }
    </style>

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-label">HBP Law Firm</div>
            <h1>Layanan Hukum Kami</h1>
            <p>Kami menyediakan layanan hukum komprehensif dengan standar profesionalisme tinggi untuk melindungi hak Anda.</p>
        </div>
    </section>

    <section id="services-page">
        <div class="services-page-grid">
            @forelse($services as $service)
                <div class="service-page-card">
                    @if($service->image)
                        <div class="service-page-card-img">
                            <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                        </div>
                    @else
                        <div class="service-page-card-img-empty">⚖</div>
                    @endif
                    <div class="service-page-card-body">
                        <div class="service-page-card-tag">Layanan</div>
                        <h3>{{ $service->title }}</h3>
                        <p>{{ $service->description }}</p>
                    </div>
                </div>
            @empty
                <div class="services-empty-state">
                    <div class="empty-icon">⚖️</div>
                    <p>Belum ada layanan yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="services-cta">
        <h2>Butuh Konsultasi Hukum?</h2>
        <p>Tim kami siap membantu Anda. Hubungi kami sekarang untuk konsultasi pertama.</p>
        <a href="https://wa.link/vhfkjl" target="_blank">💬 Hubungi via WhatsApp</a>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { entry.target.classList.add('visible'); }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.service-page-card').forEach(function (el, i) {
                el.style.transitionDelay = (i * 0.07) + 's';
                observer.observe(el);
            });
        });
    </script>

</x-layout>
