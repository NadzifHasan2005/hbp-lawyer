<x-layout>
    <x-slot:title>Tentang Kami</x-slot:title>

    <style>
        /* ── Hero ── */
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
        }
        .page-hero p {
            font-family: var(--inria-font);
            font-size: 1.1em;
            color: rgba(238,238,238,0.65);
            max-width: 560px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── Story Section ── */
        .about-story {
            background: #f8f6f0;
            padding: 5em 5%;
            position: relative;
            overflow: hidden;
        }
        .about-story::before {
            content: '"';
            position: absolute;
            top: 0.1em;
            left: 3%;
            font-size: 14em;
            color: rgba(252,163,17,0.06);
            font-family: Georgia, serif;
            line-height: 1;
            pointer-events: none;
        }
        .about-story-inner {
            max-width: 860px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 2em;
            position: relative;
            z-index: 1;
        }
        .about-story-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
        }
        .about-story h2 {
            font-family: var(--opensans-font);
            font-size: 2.2em;
            font-weight: 700;
            color: #1e2e4f;
            line-height: 1.25;
            margin: 0;
        }
        .about-story-divider {
            width: 0;
            height: 3px;
            background: var(--gold-color-2);
            border-radius: 2px;
            transition: width 1s ease;
        }
        .about-story-divider.visible { width: 48px; }
        .about-story p {
            font-family: var(--inria-font);
            font-size: 1.05em;
            line-height: 1.85;
            color: #3a3a3a;
            margin: 0;
        }

        /* ── Values ── */
        .about-values {
            background: #0f1e3a;
            padding: 5em 5%;
        }
        .about-values-inner {
            max-width: 1100px;
            margin: 0 auto;
        }
        .about-values-header {
            text-align: center;
            margin-bottom: 3em;
        }
        .about-values-header .section-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            margin-bottom: 0.6em;
        }
        .about-values-header h2 {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: var(--text-color);
            margin: 0;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5em;
        }
        .value-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(252,163,17,0.1);
            border-radius: 14px;
            padding: 1.8em 1.6em;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease, border-color 0.25s, background 0.25s;
        }
        .value-card.visible { opacity: 1; transform: translateY(0); }
        .value-card:hover {
            background: rgba(255,255,255,0.07);
            border-color: rgba(252,163,17,0.25);
        }
        .value-icon {
            font-size: 2em;
            margin-bottom: 0.6em;
        }
        .value-card h3 {
            font-family: var(--opensans-font);
            font-size: 1em;
            font-weight: 700;
            color: var(--gold-color-2);
            margin: 0 0 0.5em;
        }
        .value-card p {
            font-family: var(--inria-font);
            font-size: 0.88em;
            color: rgba(238,238,238,0.6);
            line-height: 1.65;
            margin: 0;
        }

        /* ── Milestones ── */
        .about-milestones {
            background: #f8f6f0;
            padding: 5em 5%;
        }
        .about-milestones-inner {
            max-width: 800px;
            margin: 0 auto;
        }
        .milestones-header {
            text-align: center;
            margin-bottom: 3em;
        }
        .milestones-header .section-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            margin-bottom: 0.6em;
        }
        .milestones-header h2 {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0;
        }
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 80px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: rgba(30,46,79,0.12);
        }
        .timeline-item {
            display: flex;
            gap: 2em;
            padding: 0 0 2.5em;
            opacity: 0;
            transform: translateX(-20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        .timeline-item.visible { opacity: 1; transform: translateX(0); }
        .timeline-year {
            font-family: var(--opensans-font);
            font-size: 0.85em;
            font-weight: 800;
            color: var(--gold-color-2);
            min-width: 80px;
            padding-top: 0.2em;
            text-align: right;
            position: relative;
        }
        .timeline-year::after {
            content: '';
            position: absolute;
            right: -2em;
            top: 0.55em;
            width: 10px;
            height: 10px;
            background: var(--gold-color-2);
            border-radius: 50%;
            border: 2px solid #f8f6f0;
            box-shadow: 0 0 0 2px var(--gold-color-2);
        }
        .timeline-content {
            padding-left: 1em;
            flex: 1;
        }
        .timeline-content h3 {
            font-family: var(--opensans-font);
            font-size: 0.95em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0 0 0.3em;
        }
        .timeline-content p {
            font-family: var(--inria-font);
            font-size: 0.88em;
            color: #666;
            line-height: 1.6;
            margin: 0;
        }

        @media (max-width: 768px) {
            .page-hero { padding: 3.5em 1.5em; }
            .page-hero h1 { font-size: 2em; }
            .about-story, .about-values, .about-milestones { padding: 3.5em 1.5em; }
            .about-story h2 { font-size: 1.7em; }
            .timeline::before { left: 60px; }
            .timeline-year { min-width: 60px; font-size: 0.78em; }
            .values-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .page-hero { padding: 2.5em 1em; }
            .page-hero h1 { font-size: 1.7em; }
            .page-hero p { font-size: 0.95em; }
            .about-story, .about-values, .about-milestones { padding: 2.8em 1em; }
            .about-story h2 { font-size: 1.45em; }
            .values-grid { grid-template-columns: 1fr; }
            .value-card { padding: 1.3em 1.1em; }
            .timeline::before { left: 48px; }
            .timeline-year { min-width: 48px; font-size: 0.72em; }
            .timeline-item { gap: 1.4em; }
            .about-values-header h2,
            .milestones-header h2 { font-size: 1.5em; }
        }
    </style>

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-label">HBP Law Firm</div>
            <h1>Tentang Kami</h1>
            <p>Mengenal lebih dekat Hasan Bisri and Partners — kantor advokat yang berdiri di atas integritas dan profesionalisme.</p>
        </div>
    </section>

    <section class="about-story">
        <div class="about-story-inner" id="aboutStory">
            <div class="about-story-label">Perjalanan Kami</div>
            <h2>Lebih dari Dua Dekade<br>Mengawal Keadilan</h2>
            <div class="about-story-divider" id="aboutDivider"></div>
            <p><b>Hasan Bisri and Partners (HBP)</b> didirikan oleh Hasan Bisri, S.H., M.Kn. sejak tahun 2002, setelah mendapatkan izin praktik pengacara dari Pengadilan Tinggi Bandung. Bermula dari kantor di Kota Cirebon, HBP berkembang menjadi salah satu kantor advokat dan konsultan hukum terpercaya.</p>
            <p>Dalam perjalanannya, HBP dipercaya menjadi konsultan hukum bagi berbagai perusahaan yang bergerak di bidang industri manufaktur, perdagangan, kontraktor, lembaga keuangan, dan pertambangan. Setiap klien mendapatkan pendampingan hukum yang personal, tepat sasaran, dan berorientasi pada solusi.</p>
        </div>
    </section>

    <section class="about-values">
        <div class="about-values-inner">
            <div class="about-values-header">
                <div class="section-label">Nilai Kami</div>
                <h2>Prinsip yang Mendasari Kami</h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">⚖️</div>
                    <h3>Integritas</h3>
                    <p>Kami berpegang teguh pada kejujuran dan etika profesi dalam setiap langkah pendampingan hukum.</p>
                </div>
                <div class="value-card" style="transition-delay:0.1s">
                    <div class="value-icon">🎯</div>
                    <h3>Profesionalisme</h3>
                    <p>Setiap kasus ditangani dengan standar profesional tertinggi oleh tim yang berpengalaman.</p>
                </div>
                <div class="value-card" style="transition-delay:0.2s">
                    <div class="value-icon">🤝</div>
                    <h3>Kepercayaan</h3>
                    <p>Hubungan jangka panjang dengan klien dibangun di atas kepercayaan dan komunikasi yang terbuka.</p>
                </div>
                <div class="value-card" style="transition-delay:0.3s">
                    <div class="value-icon">💡</div>
                    <h3>Solusi Tepat</h3>
                    <p>Kami memberikan solusi hukum yang praktis, efisien, dan sesuai dengan kebutuhan spesifik klien.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-milestones">
        <div class="about-milestones-inner">
            <div class="milestones-header">
                <div class="section-label">Perjalanan</div>
                <h2>Tonggak Sejarah HBP</h2>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2002</div>
                    <div class="timeline-content">
                        <h3>Pendirian HBP</h3>
                        <p>Hasan Bisri, S.H., M.Kn. mendirikan kantor setelah mendapat izin praktik dari Pengadilan Tinggi Bandung. Berkantor pertama kali di Kota Cirebon.</p>
                    </div>
                </div>
                <div class="timeline-item" style="transition-delay:0.1s">
                    <div class="timeline-year">2005</div>
                    <div class="timeline-content">
                        <h3>Ekspansi Layanan</h3>
                        <p>HBP mulai menangani klien korporasi di sektor manufaktur dan perdagangan skala nasional.</p>
                    </div>
                </div>
                <div class="timeline-item" style="transition-delay:0.2s">
                    <div class="timeline-year">2010</div>
                    <div class="timeline-content">
                        <h3>Klien Sektor Keuangan</h3>
                        <p>Dipercaya menjadi konsultan hukum oleh lembaga keuangan dan perusahaan kontraktor besar.</p>
                    </div>
                </div>
                <div class="timeline-item" style="transition-delay:0.3s">
                    <div class="timeline-year">2024</div>
                    <div class="timeline-content">
                        <h3>Lebih dari 20 Tahun</h3>
                        <p>HBP terus bertumbuh dengan tim lawyer berpengalaman yang siap melayani berbagai kebutuhan hukum Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        const divider = document.getElementById('aboutDivider');
                        if (divider) divider.classList.add('visible');
                    }
                });
            }, { threshold: 0.15 });

            document.querySelectorAll('.value-card, .timeline-item, #aboutStory').forEach(function (el) {
                observer.observe(el);
            });
        });
    </script>

</x-layout>
