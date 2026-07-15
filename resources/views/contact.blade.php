<x-layout>
    <x-slot:title>Kontak</x-slot:title>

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

        /* ── Contact Layout ── */
        .contact-section {
            background: #f8f6f0;
            padding: 5em 5%;
        }
        .contact-inner {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4em;
            align-items: start;
        }

        /* ── Info Column ── */
        .contact-info { display: flex; flex-direction: column; gap: 2em; }
        .contact-info-label {
            font-family: var(--opensans-font);
            font-size: 0.75em;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold-color-2);
        }
        .contact-info h2 {
            font-family: var(--opensans-font);
            font-size: 2em;
            font-weight: 700;
            color: #1e2e4f;
            line-height: 1.25;
            margin: 0;
        }
        .contact-info-divider {
            width: 0;
            height: 3px;
            background: var(--gold-color-2);
            border-radius: 2px;
            transition: width 1s ease;
        }
        .contact-info-divider.visible { width: 40px; }
        .contact-info p {
            font-family: var(--inria-font);
            font-size: 1em;
            color: #555;
            line-height: 1.75;
            margin: 0;
        }

        /* Contact items */
        .contact-items { display: flex; flex-direction: column; gap: 1.2em; }
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1em;
            padding: 1.1em 1.3em;
            background: #fff;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.07);
            opacity: 0;
            transform: translateX(-16px);
            transition: opacity 0.5s ease, transform 0.5s ease, box-shadow 0.25s;
        }
        .contact-item.visible { opacity: 1; transform: translateX(0); }
        .contact-item:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
        .contact-item-icon {
            font-size: 1.4em;
            flex-shrink: 0;
            margin-top: 0.1em;
        }
        .contact-item-body {}
        .contact-item-body strong {
            display: block;
            font-family: var(--opensans-font);
            font-size: 0.8em;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 0.2em;
        }
        .contact-item-body span {
            font-family: var(--inria-font);
            font-size: 0.95em;
            color: #333;
            line-height: 1.5;
        }

        /* ── WhatsApp CTA card ── */
        .contact-wa-card {
            background: #0f1e3a;
            border-radius: 14px;
            padding: 2em;
            display: flex;
            flex-direction: column;
            gap: 1em;
        }
        .contact-wa-card h3 {
            font-family: var(--opensans-font);
            font-size: 1.1em;
            font-weight: 700;
            color: var(--text-color);
            margin: 0;
        }
        .contact-wa-card p {
            font-family: var(--inria-font);
            font-size: 0.9em;
            color: rgba(238,238,238,0.6);
            line-height: 1.6;
            margin: 0;
        }
        .contact-wa-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6em;
            background: #25D366;
            color: #fff;
            font-family: var(--opensans-font);
            font-weight: 700;
            font-size: 0.95em;
            padding: 0.75em 1.6em;
            border-radius: 8px;
            text-decoration: none;
            width: fit-content;
            transition: transform 0.2s, opacity 0.2s;
            box-shadow: 0 4px 16px rgba(37,211,102,0.3);
        }
        .contact-wa-btn:hover { transform: translateY(-2px); opacity: 0.9; }

        /* ── Form Column ── */
        .contact-form-wrap {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s 0.2s ease, transform 0.6s 0.2s ease;
        }
        .contact-form-wrap.visible { opacity: 1; transform: translateY(0); }
        .contact-form-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.08);
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        }
        .contact-form-header {
            background: #1e2e4f;
            padding: 1.4em 1.8em;
            display: flex;
            align-items: center;
            gap: 0.7em;
        }
        .contact-form-header span { font-size: 1.3em; }
        .contact-form-header h3 {
            font-family: var(--opensans-font);
            font-size: 1em;
            font-weight: 700;
            color: #eeeeee;
            margin: 0;
        }
        .contact-form-header p {
            font-size: 0.78em;
            color: rgba(238,238,238,0.5);
            margin: 0.1em 0 0;
        }
        .contact-form-body { padding: 1.8em; display: flex; flex-direction: column; gap: 1.2em; }
        .form-group label {
            display: block;
            font-family: var(--opensans-font);
            font-size: 0.78em;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 0.4em;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.7em 1em;
            border: 1px solid rgba(0,0,0,0.12);
            border-radius: 8px;
            font-family: var(--inria-font);
            font-size: 0.95em;
            color: #333;
            background: #fafafa;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            box-sizing: border-box;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: rgba(252,163,17,0.5);
            box-shadow: 0 0 0 3px rgba(252,163,17,0.08);
            background: #fff;
        }
        .form-group textarea { height: 110px; resize: vertical; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1em; }
        .form-submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5em;
            width: 100%;
            background: var(--gold-color-2);
            color: #0a1628;
            font-family: var(--opensans-font);
            font-weight: 700;
            font-size: 0.95em;
            padding: 0.85em 2em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 16px rgba(252,163,17,0.25);
            text-decoration: none;
        }
        .form-submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(252,163,17,0.4); }
        .form-note {
            font-family: var(--inria-font);
            font-size: 0.78em;
            color: #aaa;
            text-align: center;
            margin-top: -0.5em;
        }

        @media (max-width: 768px) {
            .page-hero { padding: 3.5em 1.5em; }
            .page-hero h1 { font-size: 2em; }
            .contact-section { padding: 3.5em 1.5em; }
            .contact-inner { grid-template-columns: 1fr; gap: 2.5em; }
            .form-row { grid-template-columns: 1fr; }
        }
        @media (max-width: 480px) {
            .page-hero { padding: 2.5em 1em; }
            .page-hero h1 { font-size: 1.7em; }
            .page-hero p { font-size: 0.95em; }
            .contact-section { padding: 2.5em 1em; }
            .contact-info h2 { font-size: 1.5em; }
            .contact-wa-card { padding: 1.4em 1.2em; }
            .contact-form-body { padding: 1.2em; }
        }
    </style>

    <section class="page-hero">
        <div class="page-hero-inner">
            <div class="page-hero-label">HBP Law Firm</div>
            <h1>Hubungi Kami</h1>
            <p>Kami siap membantu Anda. Sampaikan kebutuhan hukum Anda dan tim kami akan segera merespons.</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-inner">

            {{-- Info Column --}}
            <div class="contact-info" id="contactInfo">
                <div>
                    <div class="contact-info-label">Kontak Kami</div>
                    <h2>Kami Siap<br>Membantu Anda</h2>
                </div>
                <div class="contact-info-divider" id="contactDivider"></div>
                <p>Jangan ragu untuk menghubungi kami. Konsultasi pertama dapat dilakukan kapan saja melalui WhatsApp atau mengisi formulir di samping.</p>

                <div class="contact-items">
                    <div class="contact-item" style="transition-delay:0.05s">
                        <div class="contact-item-icon">📍</div>
                        <div class="contact-item-body">
                            <strong>Alamat</strong>
                            <span>Gedung Graha Mampang Lantai 1 Suit 101, Jalan Mampang Prapatan Raya No. 100, Jakarta Selatan, 12760</span>
                        </div>
                    </div>
                    <div class="contact-item" style="transition-delay:0.1s">
                        <div class="contact-item-icon">📞</div>
                        <div class="contact-item-body">
                            <strong>Telepon</strong>
                            <span>+62 812-3456-7890</span>
                        </div>
                    </div>
                    <div class="contact-item" style="transition-delay:0.15s">
                        <div class="contact-item-icon">✉️</div>
                        <div class="contact-item-body">
                            <strong>Email</strong>
                            <span>info@hbplawyer.com</span>
                        </div>
                    </div>
                    <div class="contact-item" style="transition-delay:0.2s">
                        <div class="contact-item-icon">🕐</div>
                        <div class="contact-item-body">
                            <strong>Jam Operasional</strong>
                            <span>Senin – Jumat, 08.00 – 17.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Column --}}
            <div class="contact-form-wrap" id="contactForm">
                <div class="contact-form-card">
                    <div class="contact-form-header">
                        <span>📋</span>
                        <div>
                            <h3>Kirim Pesan</h3>
                            <p>Isi formulir dan kami akan menghubungi Anda</p>
                        </div>
                    </div>
                    <div class="contact-form-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" placeholder="John Doe">
                            </div>
                            <div class="form-group">
                                <label for="telepon">No. Telepon</label>
                                <input type="text" id="telepon" placeholder="+62 8xx-xxxx-xxxx">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" id="email" placeholder="email@anda.com">
                        </div>
                        <div class="form-group">
                            <label for="layanan">Jenis Layanan</label>
                            <select id="layanan">
                                <option value="">Pilih layanan yang dibutuhkan...</option>
                                <option>Konsultasi Hukum Perdata</option>
                                <option>Hukum Korporasi & Bisnis</option>
                                <option>Litigasi & Arbitrase</option>
                                <option>PKPU & Kepailitan</option>
                                <option>Kontrak & Perjanjian</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pesan">Pesan</label>
                            <textarea id="pesan" placeholder="Jelaskan kebutuhan hukum Anda secara singkat..."></textarea>
                        </div>
                        <a href="https://wa.link/vhfkjl" target="_blank" class="form-submit-btn">
                            💬 Kirim via WhatsApp
                        </a>
                        <p class="form-note">Pesan akan diteruskan melalui WhatsApp ke tim kami</p>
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
                        const divider = document.getElementById('contactDivider');
                        if (divider) divider.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.contact-item, #contactInfo, #contactForm').forEach(function (el) {
                observer.observe(el);
            });
        });
    </script>

</x-layout>
