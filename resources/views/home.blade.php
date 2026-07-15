<x-layout>
    <x-slot:title>Beranda</x-slot:title>
        <div id="header-grup">
            <div class="header-grup">
                <div class="header-logo-nama">                
                    <h1 class="logo-h1">
                        <span class="logo-h1-1">HBP</span><span class="logo-h1-2">.</span>
                    </h1>
                    <p>Hasan Bisri and Partners</p>
                </div>
                <div class="header-deskripsi-logo">
                    <h1 class="yellow-word">Partner anda dalam mendapatkan  keadilan</h1>
                    <p>Dengan pengalaman dan dedikasi kami, kami siap membantu Anda dalam setiap langkah proses hukum.</p>
                    <a href="" target="_blank"><button>Hubungi Kami</button></a>
                </div>
            </div>
            
        </div>
        <div id="about_us">
            <div class="about_us-header">
                <h2>Tentang Kami</h2>
            </div>
            <div class="about_us-paragraph">
                <p><b>Hasan Bisri and Partners</b> didirikan oleh Hasan Bisri, S.H., M.Kn. sejak tahun 2002, setelah mendapatkan izin praktek pengacara dari Pengadilan Tinggi Bandung. Dulu berkantor di Kota Cirebon. Dalam perjalananya sebagai profesional lawyer, HBP dipercaya untuk menjadi lawyer di beberapa perusahaan, yang bergerak di bidak industri manufaktur, perdagangan, kontraktor, lembaga keuangan, dan pertambangan.</p>
            </div>
        </div>
        <div id="services">
            <div class="services">
                <div class="services-left">
                    <div class="services-label">Layanan Kami</div>
                    <h2 class="services-title">Apa yang Kami<br>Tawarkan</h2>
                    <div class="services-divider"></div>
                    <p class="services-desc">Kami melayani berbagai kebutuhan hukum Anda dengan profesional, untuk melindungi hak dan mendapatkan keadilan yang Anda layak dapatkan.</p>
                    <a href="{{ route('services') }}" class="services-button-b">Baca Selengkapnya →</a>
                </div>
                <div class="services-right">
                    @forelse($services->take(3) as $service)
                        <div class="service-card">
                            @if($service->image)
                                <div class="service-card-image">
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}">
                                </div>
                            @else
                                <div class="service-card-image service-card-image--empty">
                                    <span>&#9878;</span>
                                </div>
                            @endif
                            <div class="service-card-body">
                                <h3>{{ $service->title }}</h3>
                            </div>
                        </div>
                    @empty
                        <div class="services-empty">
                            <p>Belum ada layanan yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>


        <div id="team">
            <div class="team">
                <h2 class="team-header">Team</h2>
                <p class="team-p">Guna memenuhi jasa bantuan hukum kepada klien-klien, HBP didukung oleh lawyer dan konsultan yang mempunyai kualita, kapabilitas, dan kompetensi dibidangnya masing-masing, juga memiliki integritas yang tinggi dalam menjalankan tugas dan tanggung jawabnya.</p>
                <a href="{{ route('team') }}" class="services-button-t">Baca Selengkapnya</a>
            </div>
        </div>

        <div id="client">
            <div class="client">
                <h2 class="client-header">Klien Kami</h2>
                <div class="client-list">
                    @forelse($clients as $client)
                        <div class="client-card">
                            @if($client->image)
                                <img src="{{ Storage::url($client->image) }}" alt="{{ $client->title }}">
                            @endif
                            <p>{{ $client->title }}</p>
                        </div>
                    @empty
                        <p style="color: rgba(255,255,255,0.4);">Belum ada klien.</p>
                    @endforelse
                </div>
                <a href="{{ route('client') }}" class="services-button-t">Lihat Semua →</a>
            </div>
        </div>





        <style>

            /* ═══════════════════════════════════════
               KEYFRAME ANIMATIONS
            ═══════════════════════════════════════ */
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(40px); }
                to   { opacity: 1; transform: translateY(0); }
            }

            @keyframes fadeInLeft {
                from { opacity: 0; transform: translateX(-40px); }
                to   { opacity: 1; transform: translateX(0); }
            }

            @keyframes fadeInRight {
                from { opacity: 0; transform: translateX(40px); }
                to   { opacity: 1; transform: translateX(0); }
            }

            @keyframes fadeIn {
                from { opacity: 0; }
                to   { opacity: 1; }
            }

            @keyframes scaleIn {
                from { opacity: 0; transform: scale(0.92); }
                to   { opacity: 1; transform: scale(1); }
            }

            @keyframes shimmer {
                0%   { background-position: -200% center; }
                100% { background-position: 200% center; }
            }

            @keyframes pulse-glow {
                0%, 100% { box-shadow: 0 4px 16px rgba(252, 163, 17, 0.3); }
                50%       { box-shadow: 0 4px 28px rgba(252, 163, 17, 0.6); }
            }

            @keyframes divider-grow {
                from { width: 0; }
                to   { width: 40px; }
            }

            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50%       { transform: translateY(-8px); }
            }

            /* Scroll-reveal base state */
            .reveal {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.7s ease, transform 0.7s ease;
            }
            .reveal.reveal-left {
                transform: translateX(-30px);
            }
            .reveal.reveal-right {
                transform: translateX(30px);
            }
            .reveal.reveal-scale {
                transform: scale(0.94);
            }
            .reveal.visible {
                opacity: 1;
                transform: translateY(0) translateX(0) scale(1);
            }

            /* Stagger delays for cards */
            .reveal-delay-1 { transition-delay: 0.1s; }
            .reveal-delay-2 { transition-delay: 0.2s; }
            .reveal-delay-3 { transition-delay: 0.3s; }
            .reveal-delay-4 { transition-delay: 0.4s; }


            /* ═══════════════════════════════════════
               HERO SECTION
            ═══════════════════════════════════════ */
            #header-grup {
                background: linear-gradient(135deg, #0a1628 0%, #1e2e4f 50%, #0f1e3a 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 5em 5%;
                position: relative;
                overflow: hidden;
            }

            #header-grup::before {
                content: '';
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(252, 163, 17, 0.04) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(252, 163, 17, 0.04) 1px, transparent 1px);
                background-size: 60px 60px;
                pointer-events: none;
                animation: fadeIn 1.5s ease forwards;
            }

            #header-grup::after {
                content: '';
                position: absolute;
                top: -80px;
                right: 10%;
                width: 400px;
                height: 400px;
                background: radial-gradient(circle, rgba(252, 163, 17, 0.08) 0%, transparent 70%);
                pointer-events: none;
                animation: float 6s ease-in-out infinite;
            }

            .header-grup {
                position: relative;
                z-index: 1;
                display: flex;
                align-items: center;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(252, 163, 17, 0.15);
                padding: 3.5em 4em;
                border-radius: 20px;
                gap: 4em;
                backdrop-filter: blur(8px);
                box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
                max-width: 900px;
                width: 100%;
                animation: scaleIn 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .header-logo-nama {
                flex-shrink: 0;
                display: flex;
                flex-direction: column;
                gap: 0.3em;
                animation: fadeInLeft 0.8s 0.3s ease both;
            }

            .logo-h1 {
                font-family: var(--opensans-font);
                font-size: 4em;
                font-weight: 800;
                line-height: 1;
                margin: 0;
                letter-spacing: -0.02em;
            }

            .logo-h1-1 { color: var(--text-color); }

            .logo-h1-2 {
                color: var(--gold-color-2);
                display: inline-block;
                animation: float 3s ease-in-out infinite;
            }

            .header-logo-nama p {
                color: rgba(238, 238, 238, 0.6);
                font-family: var(--inria-font);
                font-size: 0.95em;
                letter-spacing: 0.05em;
                margin: 0;
            }

            .header-deskripsi-logo {
                display: flex;
                flex-direction: column;
                color: var(--text-color);
                font-family: var(--inria-font);
                padding-left: 3em;
                gap: 1.4em;
                border-left: 2px solid rgba(252, 163, 17, 0.4);
                margin: 0;
                width: auto;
                animation: fadeInRight 0.8s 0.5s ease both;
            }

            .yellow-word {
                font-family: var(--opensans-font);
                font-size: 1.6em;
                font-weight: 700;
                color: var(--text-color);
                line-height: 1.35;
                margin: 0;
            }

            .header-deskripsi-logo p {
                font-family: var(--inria-font);
                font-size: 1em;
                color: rgba(238, 238, 238, 0.7);
                line-height: 1.7;
                margin: 0;
            }

            .header-deskripsi-logo button {
                font-family: var(--opensans-font);
                font-weight: 600;
                font-size: 0.9em;
                background: var(--gold-color-2);
                color: #0a1628;
                padding: 0.7em 2em;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                width: fit-content;
                transition: transform 0.2s, box-shadow 0.2s;
                animation: pulse-glow 2.5s ease-in-out infinite;
            }

            .header-deskripsi-logo button:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 24px rgba(252, 163, 17, 0.5);
                background: var(--gold-color-2);
                color: #0a1628;
                content: "";
                padding: 0.7em 2em;
                border: none;
                border-radius: 6px;
            }


            /* ═══════════════════════════════════════
               TENTANG KAMI
            ═══════════════════════════════════════ */
            #about_us {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 5em 10%;
                gap: 1.5em;
                background: #f8f6f0;
                position: relative;
                overflow: hidden;
            }

            #about_us::before {
                content: '"';
                position: absolute;
                top: 0.2em;
                left: 5%;
                font-size: 12em;
                color: rgba(252, 163, 17, 0.07);
                font-family: Georgia, serif;
                line-height: 1;
                pointer-events: none;
                animation: fadeIn 2s ease forwards;
            }

            .about_us-header h2 {
                font-family: var(--opensans-font);
                font-size: 0.78em;
                font-weight: 700;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--gold-color-2);
                margin: 0;
            }

            .about_us-paragraph p {
                font-family: var(--inria-font);
                font-size: 1.08em;
                line-height: 1.85;
                color: #3a3a3a;
                max-width: 720px;
                margin: 0 auto;
            }

            .about_us-paragraph p b { color: #1e2e4f; }


            /* ═══════════════════════════════════════
               LAYANAN
            ═══════════════════════════════════════ */
            #services {
                background: #0f1e3a;
                display: flex;
                justify-content: center;
                padding: 5em 5%;
                width: 100%;
                max-width: 100%;
                margin: 0;
            }

            .services {
                display: flex;
                align-items: center;
                gap: 6em;
                width: 100%;
                max-width: 1100px;
                padding: 0;
                border-radius: 0;
            }

            .services-left {
                flex: 0 0 300px;
                display: flex;
                flex-direction: column;
                gap: 1.2em;
            }

            .services-label {
                font-family: var(--opensans-font);
                font-size: 0.75em;
                font-weight: 700;
                color: var(--gold-color-2);
                letter-spacing: 0.2em;
                text-transform: uppercase;
            }

            .services-title {
                font-family: var(--opensans-font);
                font-size: 2.2em;
                font-weight: 700;
                color: var(--text-color);
                line-height: 1.25;
                margin: 0;
            }

            .services-divider {
                width: 0;
                height: 3px;
                background: var(--gold-color-2);
                border-radius: 2px;
                transition: width 1s ease;
            }

            .services-divider.visible {
                width: 40px;
            }

            .services-desc {
                font-family: var(--inria-font);
                font-size: 0.95em;
                color: rgba(238, 238, 238, 0.6);
                line-height: 1.75;
                margin: 0;
            }

            .services-button-b {
                display: inline-flex;
                align-items: center;
                width: fit-content;
                margin: 0;
                white-space: nowrap;
                font-family: var(--opensans-font);
                font-size: 0.85em;
                font-weight: 600;
                color: var(--gold-color-2);
                border: 1.5px solid var(--gold-color-2);
                background: transparent;
                padding: 0.65em 1.6em;
                border-radius: 6px;
                text-decoration: none;
                transition: background 0.2s, color 0.2s, transform 0.2s;
                cursor: pointer;
                letter-spacing: 0.03em;
            }

            .services-button-b:hover {
                background: var(--gold-color-2);
                color: #0f1e3a;
                transform: translateX(4px);
            }

            .services-right {
                display: flex;
                flex-direction: row;
                gap: 1.5em;
                align-items: flex-start;
                flex: 1;
            }

            .services-empty {
                color: rgba(238, 238, 238, 0.3);
                font-family: var(--inria-font);
                font-size: 0.9em;
                padding: 3em 0;
            }

            .service-card {
                background: rgba(255, 255, 255, 0.04);
                border: 1px solid rgba(252, 163, 17, 0.12);
                border-radius: 14px;
                width: 220px;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s, border-color 0.3s;
            }

            .service-card:hover {
                transform: translateY(-10px) scale(1.02);
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
                border-color: rgba(252, 163, 17, 0.4);
            }

            .service-card-image {
                width: 100%;
                height: 180px;
                overflow: hidden;
                background: #0a1628;
            }

            .service-card-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s ease;
            }

            .service-card:hover .service-card-image img {
                transform: scale(1.1);
            }

            .service-card-image--empty {
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3em;
                color: rgba(252, 163, 17, 0.15);
            }

            .service-card-body {
                padding: 1em 1.2em 1.3em;
                display: flex;
                flex-direction: column;
                gap: 0.4em;
                position: relative;
                overflow: hidden;
            }

            /* Shimmer on card body hover */
            .service-card-body::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    105deg,
                    transparent 40%,
                    rgba(252, 163, 17, 0.05) 50%,
                    transparent 60%
                );
                background-size: 200% 100%;
                opacity: 0;
                transition: opacity 0.3s;
            }

            .service-card:hover .service-card-body::after {
                opacity: 1;
                animation: shimmer 1.2s ease forwards;
            }

            .service-card-body h3 {
                font-family: var(--opensans-font);
                text-align: center;
                font-size: 0.9em;
                font-weight: 600;
                color: var(--gold-color-2);
                margin: 0;
                transition: letter-spacing 0.3s;
            }

            .service-card:hover .service-card-body h3 {
                letter-spacing: 0.03em;
            }

            .service-card-body p {
                font-family: var(--inria-font);
                font-size: 0.8em;
                color: rgba(238, 238, 238, 0.55);
                line-height: 1.6;
                margin: 0;
                text-align: center;
            }


            /* ═══════════════════════════════════════
               TIM
            ═══════════════════════════════════════ */
            #team {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 5em 5%;
                background: #f8f6f0;
                width: 100%;
                max-width: 100%;
                margin: 0;
                border-radius: 0;
            }

            .team {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 1.5em;
                max-width: 700px;
                text-align: center;
            }

            .team-header {
                font-family: var(--opensans-font);
                font-size: 0.78em;
                font-weight: 700;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--gold-color-2);
                margin: 0;
            }

            .team-p {
                font-family: var(--inria-font);
                font-size: 1.05em;
                color: #3a3a3a;
                line-height: 1.8;
                margin: 0;
            }

            .services-button-t {
                display: block;
                width: fit-content;
                margin: 0 auto;
                white-space: nowrap;
                font-family: var(--opensans-font);
                font-size: 0.85em;
                font-weight: 600;
                color: white;
                border: 1.5px solid #1e2e4f;
                background: transparent;
                padding: 0.65em 1.6em;
                border-radius: 6px;
                text-decoration: none;
                letter-spacing: 0.03em;
                transition: background 0.2s, color 0.2s, transform 0.2s;
                cursor: pointer;
            }

            .services-button-t:hover {
                background: #1e2e4f;
                color: var(--gold-color-2);
                transform: translateY(-2px);
            }


            /* ═══════════════════════════════════════
               KLIEN
            ═══════════════════════════════════════ */
            #client {
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 5em 5%;
                background: #0f1e3a;
                width: 100%;
                max-width: 100%;
                margin: 0;
            }

            .client {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2em;
                width: 100%;
                max-width: 1000px;
            }

            .client-header {
                font-family: var(--opensans-font);
                font-size: 0.78em;
                font-weight: 700;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--gold-color-2);
                text-align: center;
                border-bottom: none;
                padding-bottom: 0;
                width: fit-content;
            }

            .client-p {
                text-align: center;
                color: rgba(238, 238, 238, 0.6);
                font-family: var(--inria-font);
            }

            .client-list {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                gap: 1.2em;
                justify-content: center;
            }

            .client-card {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.7em;
                background: rgba(255, 255, 255, 0.95);
                border-radius: 12px;
                padding: 1.2em 1em;
                width: 160px;
                border: 1px solid rgba(255, 255, 255, 0.1);
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s;
            }

            .client-card:hover {
                transform: translateY(-6px) scale(1.04);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
            }

            .client-card img {
                width: 100%;
                height: 80px;
                object-fit: contain;
                border-radius: 4px;
                transition: filter 0.3s;
            }

            .client-card:hover img {
                filter: brightness(1.1);
            }

            .client-card p {
                font-family: var(--opensans-font);
                font-size: 0.75em;
                font-weight: 600;
                color: #1e2e4f;
                text-align: center;
                margin: 0;
            }

            /* ═══════════════════════════════════════
               RESPONSIVE — TABLET (≤ 768px)
            ═══════════════════════════════════════ */
            @media (max-width: 768px) {

                /* Hero */
                #header-grup { padding: 2.5em 1.2em; }
                .header-grup {
                    flex-direction: column;
                    gap: 2em;
                    padding: 2em 1.5em;
                    text-align: center;
                }
                .header-deskripsi-logo {
                    padding-left: 0;
                    border-left: none;
                    border-top: 2px solid rgba(252, 163, 17, 0.3);
                    padding-top: 1.5em;
                    align-items: center;
                }
                .logo-h1 { font-size: 3em; }
                .yellow-word { font-size: 1.3em; }

                /* About */
                #about_us { padding: 3.5em 1.5em; }
                #about_us::before { font-size: 7em; }

                /* Services */
                #services { padding: 3.5em 1.5em; }
                .services {
                    flex-direction: column;
                    gap: 2.5em;
                }
                .services-left { flex: none; width: 100%; }
                .services-right {
                    flex-wrap: wrap;
                    justify-content: center;
                }
                .service-card { width: calc(50% - 0.75em); min-width: 140px; }

                /* Team */
                #team { padding: 3.5em 1.5em; }

                /* Client */
                #client { padding: 3.5em 1.5em; }
                .client-card { width: 130px; }
            }

            /* ═══════════════════════════════════════
               RESPONSIVE — MOBILE (≤ 480px)
            ═══════════════════════════════════════ */
            @media (max-width: 480px) {

                /* Hero */
                #header-grup { padding: 2em 1em; }
                .header-grup { padding: 1.5em 1.2em; gap: 1.5em; }
                .logo-h1 { font-size: 2.4em; }
                .yellow-word { font-size: 1.15em; }
                .header-deskripsi-logo p { font-size: 0.9em; }

                /* About */
                #about_us { padding: 3em 1.2em; }
                .about_us-paragraph p { font-size: 0.95em; }

                /* Services */
                #services { padding: 3em 1em; }
                .services { gap: 2em; }
                .services-title { font-size: 1.7em; }
                .services-right {
                    flex-direction: column;
                    align-items: center;
                }
                .service-card { width: 100%; max-width: 300px; }
                .service-card-image { height: 160px; }

                /* Team */
                #team { padding: 3em 1.2em; }
                .team-p { font-size: 0.95em; }

                /* Client */
                #client { padding: 3em 1em; }
                .client-card { width: 110px; }
                .client-card img { height: 60px; }
            }

        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                /* ── Intersection Observer for scroll-reveal ── */
                const observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            /* divider special case */
                            const divider = entry.target.querySelector('.services-divider');
                            if (divider) { divider.classList.add('visible'); }
                        }
                    });
                }, { threshold: 0.15 });

                /* Apply reveal classes and observe */
                const sections = [
                    { selector: '#about_us .about_us-header',    cls: 'reveal' },
                    { selector: '#about_us .about_us-paragraph',  cls: 'reveal' },
                    { selector: '.services-left',                 cls: 'reveal reveal-left' },
                    { selector: '.services-right',                cls: 'reveal reveal-right' },
                    { selector: '#team .team',                    cls: 'reveal' },
                    { selector: '#client .client-header',         cls: 'reveal' },
                ];

                sections.forEach(function (item) {
                    document.querySelectorAll(item.selector).forEach(function (el) {
                        item.cls.split(' ').forEach(function (c) { el.classList.add(c); });
                        observer.observe(el);
                    });
                });

                /* Stagger service cards */
                document.querySelectorAll('.service-card').forEach(function (card, i) {
                    card.classList.add('reveal', 'reveal-scale', 'reveal-delay-' + (i + 1));
                    observer.observe(card);
                });

                /* Stagger client cards */
                document.querySelectorAll('.client-card').forEach(function (card, i) {
                    const delay = Math.min(i + 1, 4);
                    card.classList.add('reveal', 'reveal-delay-' + delay);
                    observer.observe(card);
                });

                /* ── Navbar scroll shadow ── */
                const nav = document.querySelector('nav');
                window.addEventListener('scroll', function () {
                    if (window.scrollY > 10) {
                        nav.style.boxShadow = '0 4px 24px rgba(0,0,0,0.35)';
                    } else {
                        nav.style.boxShadow = 'none';
                    }
                });
            });
        </script>
</x-layout>