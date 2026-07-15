<!-- components/layout.blade.php -->
<html lang="id">
    <head>
        <title>HBP {{ isset($title) ? '— '.$title : 'Lawyer Profile' }}</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inria+Serif:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
        <style>
            /* ── CSS Variables & Reset ── */
            *, *::before, *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            :root {
                --gold-color:        #FEC234;
                --gold-color-2:      #FCA311;
                --secondary-color:   #333333;
                --text-color:        #eeeeee;
                --background-color:  #293243;
                --inria-font:        'Inria Serif', Georgia, 'Times New Roman', serif;
                --opensans-font:     'Open Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            }

            body {
                font-family: var(--opensans-font);
                background-color: #f8f6f0;
                margin: 0;
                padding: 0;
            }

            /* ── Navbar ── */
            nav {
                display: flex;
                flex-direction: row;
                justify-content: space-around;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 999;
                height: auto;
                gap: 1.5cm;
                padding: 12px;
                background: #1e2e4f;
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                transition: box-shadow 0.3s, background 0.3s;
            }
            .nav-brand {
                font-family: var(--opensans-font);
                font-size: 2rem;
                color: var(--text-color);
                font-weight: bold;
            }
            .nav-brand-highlight { color: var(--gold-color); }
            .nav-link {
                display: flex;
                gap: 1.5cm;
            }
            .nav-link a {
                text-decoration: none;
                color: white;
                font-family: var(--opensans-font);
                padding: 10px 15px;
                transition: 0.2s;
            }
            .nav-link a:hover {
                color: #ffd700;
                background-color: rgba(83, 83, 83, 0.3);
                border-radius: 1em;
            }
            .nav-link .nav-link-home {
                color: #ffd700;
                font-weight: bold;
            }

            /* ── Hamburger ── */
            .nav-toggle {
                display: none;
                flex-direction: column;
                gap: 5px;
                cursor: pointer;
                padding: 4px;
                background: none;
                border: none;
            }
            .nav-toggle span {
                display: block;
                width: 24px;
                height: 2px;
                background: var(--text-color);
                border-radius: 2px;
                transition: transform 0.3s, opacity 0.3s;
            }
            .nav-toggle.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
            .nav-toggle.open span:nth-child(2) { opacity: 0; }
            .nav-toggle.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

            /* ── Responsive Navbar ── */
            @media (max-width: 768px) {
                nav {
                    flex-wrap: wrap;
                    justify-content: space-between;
                    gap: 0;
                    padding: 0.75em 1.2em;
                }
                .nav-toggle { display: flex; }
                .nav-link {
                    display: none;
                    flex-direction: column;
                    width: 100%;
                    gap: 0;
                    padding: 0.5em 0 1em;
                }
                .nav-link.open { display: flex; }
                .nav-link a {
                    padding: 0.7em 0.5em;
                    border-bottom: 1px solid rgba(255,255,255,0.06);
                    font-size: 0.95em;
                }
                .nav-link a:last-child { border-bottom: none; }
                .nav-brand { font-size: 1.5rem; }
            }

            /* ── Footer ── */
            footer {
                background: #111c2e;
                color: var(--text-color);
                font-family: var(--inria-font);
            }
            .footer-container {
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                gap: 3em;
                padding: 4em 5em;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .footer-brand {
                flex: 0 0 260px;
                display: flex;
                flex-direction: column;
                gap: 0.8em;
            }
            .footer-logo {
                font-family: var(--opensans-font);
                font-size: 2.2em;
                font-weight: bold;
                margin: 0;
                color: var(--text-color);
            }
            .footer-logo-dot { color: var(--gold-color-2); }
            .footer-tagline {
                font-size: 0.85em;
                color: var(--gold-color-2);
                letter-spacing: 0.05em;
                margin: 0;
            }
            .footer-desc {
                font-size: 0.85em;
                color: rgba(238, 238, 238, 0.55);
                line-height: 1.7;
                margin: 0;
            }
            .footer-heading {
                font-family: var(--opensans-font);
                font-size: 0.8em;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: var(--gold-color-2);
                margin: 0 0 1em 0;
            }
            .footer-nav ul,
            .footer-contact ul {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                flex-direction: column;
                gap: 0.6em;
            }
            .footer-nav ul li a {
                text-decoration: none;
                color: rgba(238, 238, 238, 0.65);
                font-size: 0.9em;
                transition: color 0.2s;
            }
            .footer-nav ul li a:hover { color: var(--gold-color-2); }
            .footer-contact ul li {
                display: flex;
                align-items: flex-start;
                gap: 0.6em;
                font-size: 0.88em;
                color: rgba(238, 238, 238, 0.65);
                line-height: 1.5;
            }
            .footer-icon { flex-shrink: 0; font-size: 1em; }
            .footer-cta {
                display: flex;
                flex-direction: column;
                gap: 0.8em;
            }
            .footer-cta-desc {
                font-size: 0.85em;
                color: rgba(238, 238, 238, 0.55);
                line-height: 1.6;
                margin: 0;
            }
            .footer-wa-btn {
                display: inline-block;
                width: fit-content;
                background: #25D366;
                color: white;
                font-family: var(--opensans-font);
                font-size: 0.88em;
                font-weight: 600;
                padding: 0.65em 1.4em;
                border-radius: 6px;
                text-decoration: none;
                transition: opacity 0.2s;
            }
            .footer-wa-btn:hover { opacity: 0.85; }
            .footer-bottom {
                text-align: center;
                padding: 1.2em 2em;
                font-size: 0.8em;
                color: rgba(238, 238, 238, 0.3);
            }

            /* ── Responsive Footer ── */
            @media (max-width: 768px) {
                .footer-container {
                    flex-direction: column;
                    gap: 2em;
                    padding: 2.5em 1.5em;
                }
                .footer-brand { flex: none; }
            }
            @media (max-width: 480px) {
                .footer-container { padding: 2em 1.2em; }
            }
        </style>
    </head>
    <body>
        <nav>
            <div class="nav-brand">
                <p>HBP<span class="nav-brand-highlight">.</span></p>
            </div>
            <button class="nav-toggle" id="navToggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
            <div class="nav-link" id="navMenu">
                <a class="nav-link-home" href="{{ route('home') }}">Home</a>
                <a href="{{ route('services') }}">Services</a>
                <a href="{{ route('team') }}">Team</a>
                <a href="{{ route('client') }}">Client</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
            </div>
        </nav>
        <script>
            document.getElementById('navToggle').addEventListener('click', function () {
                this.classList.toggle('open');
                document.getElementById('navMenu').classList.toggle('open');
            });
        </script>
        <main>
            {{ $slot }}
        </main>
        <footer>
            <div class="footer-container">
                <div class="footer-brand">
                    <p class="footer-logo">HBP<span class="footer-logo-dot">.</span></p>
                    <p class="footer-tagline">Hasan Bisri and Partners</p>
                    <p class="footer-desc">Kantor Advokat & Konsultan Hukum yang berpengalaman sejak tahun 2002. Melayani litigasi dan non-litigasi dengan profesional.</p>
                </div>
                <div class="footer-nav">
                    <p class="footer-heading">Navigasi</p>
                    <ul>
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('services') }}">Layanan</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('team') }}">Tim</a></li>
                        <li><a href="{{ route('client') }}">Klien</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <p class="footer-heading">Kontak</p>
                    <ul>
                        <li>
                            <span class="footer-icon">📍</span>
                            <span>Gedung Graha Mampang Lantai 1 Suit 101, Jalan Mampang Prapatan Raya No. 100, Jakarta Selatan, 12760</span>
                        </li>
                        <li>
                            <span class="footer-icon">📞</span>
                            <span>+62 816-1715-6919</span>
                        </li>
                        <li>
                            <span class="footer-icon">✉️</span>
                            <span>hb.partners2002@gmail.com</span>
                        </li>
                        <li>
                            <span class="footer-icon">🕐</span>
                            <span>Senin – Jumat, 08.00 – 17.00 WIB</span>
                        </li>
                    </ul>
                </div>
                <div class="footer-cta">
                    <p class="footer-heading">Konsultasi Sekarang</p>
                    <p class="footer-cta-desc">Butuh bantuan hukum? Hubungi kami langsung melalui WhatsApp.</p>
                    <a href="https://wa.link/vhfkjl" target="_blank" class="footer-wa-btn">
                        💬 WhatsApp Kami
                    </a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© {{ date('Y') }} Hasan Bisri and Partners. Seluruh hak dilindungi.</p>
            </div>
        </footer>
    </body>
</html>
