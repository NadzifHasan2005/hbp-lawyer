<x-layout>
    <x-slot:title>Tim</x-slot:title>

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
        }
        .page-hero p {
            font-family: var(--inria-font);
            font-size: 1.1em;
            color: rgba(238,238,238,0.65);
            max-width: 560px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ── Team Introduction ── */
        .team-intro {
            background: #f8f6f0;
            padding: 5em 5%;
            text-align: center;
        }
        .team-intro-inner { max-width: 700px; margin: 0 auto; }
        .team-intro .section-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            margin-bottom: 0.6em;
        }
        .team-intro h2 {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0 0 1em;
        }
        .team-intro p {
            font-family: var(--inria-font);
            font-size: 1.05em;
            color: #555;
            line-height: 1.8;
        }

        /* ── Founder Card ── */
        .team-founder {
            background: #0f1e3a;
            padding: 5em 5%;
        }
        .team-founder-inner {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 4em;
        }
        .founder-avatar {
            flex-shrink: 0;
            width: 200px;
            height: 200px;
            background: rgba(252,163,17,0.08);
            border: 2px solid rgba(252,163,17,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5em;
            color: rgba(252,163,17,0.3);
        }
        .founder-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .founder-info .founder-name {
            font-family: var(--opensans-font);
            font-size: 1.7em;
            font-weight: 800;
            color: var(--text-color);
            margin: 0 0 0.2em;
        }
        .founder-info .founder-title {
            font-family: var(--inria-font);
            font-size: 0.95em;
            color: var(--gold-color-2);
            margin-bottom: 1em;
            font-style: italic;
        }
        .founder-info p {
            font-family: var(--inria-font);
            font-size: 0.95em;
            color: rgba(238,238,238,0.65);
            line-height: 1.75;
            margin: 0 0 1em;
        }
        .founder-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5em;
        }
        .founder-badge {
            background: rgba(252,163,17,0.1);
            border: 1px solid rgba(252,163,17,0.2);
            color: var(--gold-color-2);
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 600;
            padding: 0.3em 0.9em;
            border-radius: 20px;
        }

        /* ── Competencies ── */
        .team-competencies {
            background: #f8f6f0;
            padding: 5em 5%;
        }
        .team-competencies-inner { max-width: 1000px; margin: 0 auto; }
        .competencies-header {
            text-align: center;
            margin-bottom: 3em;
        }
        .competencies-header .section-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
            margin-bottom: 0.6em;
        }
        .competencies-header h2 {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: #1e2e4f;
            margin: 0;
        }
        .competencies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.2em;
        }
        .competency-item {
            background: #fff;
            border: 1px solid rgba(0,0,0,0.07);
            border-radius: 12px;
            padding: 1.4em 1.2em;
            display: flex;
            align-items: flex-start;
            gap: 0.8em;
            opacity: 0;
            transform: translateY(16px);
            transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.25s;
        }
        .competency-item.visible { opacity: 1; transform: translateY(0); }
        .competency-item:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        .competency-dot {
            width: 8px;
            height: 8px;
            background: var(--gold-color-2);
            border-radius: 50%;
            flex-shrink: 0;
            margin-top: 0.35em;
        }
        .competency-item span {
            font-family: var(--inria-font);
            font-size: 0.9em;
            color: #3a3a3a;
            line-height: 1.5;
        }

        /* ── Join CTA ── */
        .team-cta {
            background: #0f1e3a;
            padding: 4em 5%;
            text-align: center;
        }
        .team-cta h2 {
            font-family: var(--opensans-font);
            font-size: 1.8em;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 0.5em;
        }
        .team-cta p {
            font-family: var(--inria-font);
            font-size: 1em;
            color: rgba(238,238,238,0.6);
            margin-bottom: 1.5em;
        }
        .team-cta a {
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
        .team-cta a:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(252,163,17,0.45); }

        @media (max-width: 768px) {
            .page-hero { padding: 3.5em 1.5em; }
            .page-hero h1 { font-size: 2em; }
            .team-intro, .team-founder, .team-competencies { padding: 3.5em 1.5em; }
            .team-founder-inner { flex-direction: column; gap: 2em; text-align: center; }
            .founder-avatar { width: 140px; height: 140px; font-size: 3.5em; }
            .founder-badges { justify-content: center; }
            .competencies-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) {
            .competencies-grid { grid-template-columns: 1fr; }
        }
    </style>

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-label">HBP Law Firm</div>
            <h1>Tim Kami</h1>
            <p>Didukung oleh lawyer dan konsultan berpengalaman yang memiliki integritas tinggi dalam menjalankan tugas dan tanggung jawabnya.</p>
        </div>
    </section>

    <section class="team-intro">
        <div class="team-intro-inner">
            <div class="section-label">Tentang Tim</div>
            <h2>Profesional yang Berdedikasi</h2>
            <p>Guna memenuhi jasa bantuan hukum kepada klien, HBP didukung oleh lawyer dan konsultan yang memiliki kualitas, kapabilitas, dan kompetensi di bidangnya masing-masing. Setiap anggota tim berkomitmen memberikan layanan hukum terbaik dengan standar etika profesi yang tinggi.</p>
        </div>
    </section>

    <section class="team-founder">
        <div class="team-founder-inner" id="founderSection">
            <div class="founder-avatar"><img src="{{ asset('images/bpk_hasan_bisri.png') }}" alt="Hasan Bisri"></div>
            <div class="founder-info">
                <div class="founder-name">Hasan Bisri, S.H., M.Kn.</div>
                <div class="founder-title">Pendiri & Managing Partner</div>
                <p>Hasan Bisri mendirikan HBP pada tahun 2002 setelah mendapatkan izin praktik dari Pengadilan Tinggi Bandung. Dengan pengalaman lebih dari dua dekade, beliau telah menangani ratusan kasus di bidang hukum perdata, bisnis, dan korporasi.</p>
                <p>Keahlian beliau meliputi hukum korporasi, konsultasi bisnis, litigasi perdata, dan restrukturisasi perusahaan.</p>
                <div class="founder-badges">
                    <span class="founder-badge">S.H. — Hukum</span>
                    <span class="founder-badge">M.Kn. — Kenotariatan</span>
                    <span class="founder-badge">Praktisi sejak 2002</span>
                    <span class="founder-badge">Advokat Terdaftar</span>
                </div>
            </div>
        </div>
    </section>

    <section class="team-competencies">
        <div class="team-competencies-inner">
            <div class="competencies-header">
                <div class="section-label">Keahlian</div>
                <h2>Bidang Kompetensi Tim HBP</h2>
            </div>
            <div class="competencies-grid">
                @foreach([
                    'Litigasi Perdata & Pidana',
                    'Hukum Korporasi & Bisnis',
                    'PKPU & Kepailitan',
                    'Hukum Pertambangan',
                    'Hukum Perbankan & Keuangan',
                    'Kontrak & Perjanjian',
                    'Hukum Ketenagakerjaan',
                    'Hak Kekayaan Intelektual',
                    'Sengketa Properti & Agraria',
                    'Konsultasi Hukum Bisnis',
                ] as $i => $comp)
                    <div class="competency-item" style="transition-delay:{{ $i * 0.05 }}s">
                        <div class="competency-dot"></div>
                        <span>{{ $comp }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="team-cta">
        <h2>Konsultasikan Masalah Hukum Anda</h2>
        <p>Tim kami siap memberikan solusi hukum yang tepat untuk kebutuhan Anda.</p>
        <a href="https://wa.link/vhfkjl" target="_blank">💬 Hubungi Kami Sekarang</a>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) { entry.target.classList.add('visible'); }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.competency-item, #founderSection').forEach(function (el) {
                observer.observe(el);
            });
        });
    </script>

</x-layout>
