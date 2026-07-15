<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HBP Admin — Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Open Sans', sans-serif;
            background: #0a1628;
            color: #eeeeee;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Left panel ── */
        .login-left {
            flex: 1;
            background: linear-gradient(145deg, #0a1628 0%, #1e2e4f 55%, #0f1e3a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4em 5%;
            position: relative;
            overflow: hidden;
        }

        /* grid pattern */
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(252,163,17,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(252,163,17,0.05) 1px, transparent 1px);
            background-size: 56px 56px;
            pointer-events: none;
        }

        /* floating glow */
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -60px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(252,163,17,0.07) 0%, transparent 65%);
            pointer-events: none;
            animation: floatGlow 7s ease-in-out infinite;
        }

        .login-left-inner {
            position: relative;
            z-index: 1;
            max-width: 480px;
        }

        .left-brand {
            font-size: 3.2em;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1;
            margin-bottom: 0.15em;
            animation: fadeInLeft 0.7s ease both;
        }
        .left-brand span { color: #FCA311; }

        .left-tagline {
            font-family: 'Inria Serif', serif;
            font-size: 1em;
            color: rgba(238,238,238,0.5);
            letter-spacing: 0.06em;
            margin-bottom: 3em;
            animation: fadeInLeft 0.7s 0.1s ease both;
        }

        .left-heading {
            font-size: 2.2em;
            font-weight: 700;
            color: #eeeeee;
            line-height: 1.25;
            margin-bottom: 0.6em;
            animation: fadeInLeft 0.7s 0.2s ease both;
        }
        .left-heading span { color: #FCA311; }

        .left-desc {
            font-family: 'Inria Serif', serif;
            font-size: 1em;
            color: rgba(238,238,238,0.55);
            line-height: 1.7;
            margin-bottom: 3em;
            animation: fadeInLeft 0.7s 0.3s ease both;
        }

        .left-features {
            display: flex;
            flex-direction: column;
            gap: 1em;
            animation: fadeInLeft 0.7s 0.4s ease both;
        }
        .left-feature {
            display: flex;
            align-items: center;
            gap: 0.8em;
            font-size: 0.88em;
            color: rgba(238,238,238,0.65);
        }
        .left-feature-dot {
            width: 8px;
            height: 8px;
            background: #FCA311;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* ── Right panel ── */
        .login-right {
            width: 480px;
            flex-shrink: 0;
            background: #111c2e;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3.5em 3em;
            position: relative;
            border-left: 1px solid rgba(255,255,255,0.06);
        }

        .login-right-top {
            margin-bottom: 2.5em;
            animation: fadeInUp 0.6s 0.2s ease both;
        }
        .login-right-top .form-label {
            font-size: 0.72em;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #FCA311;
            margin-bottom: 0.5em;
        }
        .login-right-top h2 {
            font-size: 1.7em;
            font-weight: 700;
            color: #eeeeee;
            margin-bottom: 0.3em;
        }
        .login-right-top p {
            font-family: 'Inria Serif', serif;
            font-size: 0.9em;
            color: rgba(238,238,238,0.45);
        }

        /* ── Alert ── */
        .alert-error {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.25);
            color: #e57373;
            padding: 0.85em 1.1em;
            border-radius: 8px;
            font-size: 0.85em;
            margin-bottom: 1.5em;
            display: flex;
            align-items: center;
            gap: 0.5em;
            animation: fadeInUp 0.3s ease both;
        }

        /* ── Form ── */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.3em;
            animation: fadeInUp 0.6s 0.3s ease both;
        }

        .form-group { display: flex; flex-direction: column; gap: 0.45em; }

        .form-group label {
            font-size: 0.78em;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(238,238,238,0.5);
        }

        .input-wrap {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 1em;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1em;
            opacity: 0.35;
            pointer-events: none;
        }
        .form-group input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 0.8em 1em 0.8em 2.8em;
            color: #eeeeee;
            font-family: 'Open Sans', sans-serif;
            font-size: 0.92em;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .form-group input:focus {
            border-color: rgba(252,163,17,0.55);
            box-shadow: 0 0 0 3px rgba(252,163,17,0.08);
            background: rgba(255,255,255,0.06);
        }
        .form-group input::placeholder { color: rgba(238,238,238,0.2); }

        /* show/hide password toggle */
        .pw-toggle {
            position: absolute;
            right: 1em;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1em;
            opacity: 0.3;
            transition: opacity 0.2s;
            color: #eeeeee;
        }
        .pw-toggle:hover { opacity: 0.7; }

        /* remember me */
        .form-remember {
            display: flex;
            align-items: center;
            gap: 0.6em;
            font-size: 0.82em;
            color: rgba(238,238,238,0.5);
            cursor: pointer;
        }
        .form-remember input[type=checkbox] { accent-color: #FCA311; width: 15px; height: 15px; }

        /* submit */
        .btn-login {
            width: 100%;
            background: #FCA311;
            color: #0a1628;
            font-family: 'Open Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95em;
            padding: 0.85em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 18px rgba(252,163,17,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5em;
            margin-top: 0.3em;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(252,163,17,0.45);
        }
        .btn-login:active { transform: translateY(0); }

        /* back link */
        .login-back {
            margin-top: 2em;
            text-align: center;
            font-size: 0.8em;
            color: rgba(238,238,238,0.3);
            animation: fadeInUp 0.6s 0.5s ease both;
        }
        .login-back a {
            color: rgba(238,238,238,0.5);
            text-decoration: none;
            transition: color 0.2s;
        }
        .login-back a:hover { color: #FCA311; }

        /* ── Animations ── */
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-24px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatGlow {
            0%, 100% { transform: translateY(0) translateX(0); }
            50%       { transform: translateY(-20px) translateX(10px); }
        }

        /* ── Responsive ── */
        @media (max-width: 900px) {
            .login-left { display: none; }
            .login-right {
                width: 100%;
                padding: 3em 2em;
            }
        }
        @media (max-width: 480px) {
            .login-right { padding: 2.5em 1.4em; }
            .login-right-top h2 { font-size: 1.4em; }
        }
    </style>
</head>
<body>

    {{-- Left panel --}}
    <div class="login-left">
        <div class="login-left-inner">
            <div class="left-brand">HBP<span>.</span></div>
            <div class="left-tagline">Hasan Bisri and Partners</div>

            <h1 class="left-heading">Kelola Website<br><span>dengan Mudah</span></h1>
            <p class="left-desc">Panel administrasi HBP memudahkan Anda mengelola konten website — layanan, klien, dan informasi lainnya — dari satu tempat yang terpusat.</p>

            <div class="left-features">
                <div class="left-feature">
                    <div class="left-feature-dot"></div>
                    <span>Kelola layanan hukum yang ditampilkan</span>
                </div>
                <div class="left-feature">
                    <div class="left-feature-dot"></div>
                    <span>Tambah dan perbarui data klien</span>
                </div>
                <div class="left-feature">
                    <div class="left-feature-dot"></div>
                    <span>Upload gambar langsung dari browser</span>
                </div>
                <div class="left-feature">
                    <div class="left-feature-dot"></div>
                    <span>Aktifkan atau nonaktifkan konten kapan saja</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right panel --}}
    <div class="login-right">
        <div class="login-right-top">
            <div class="form-label">Admin Panel</div>
            <h2>Selamat Datang</h2>
            <p>Masuk untuk mengakses dashboard admin HBP</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                ⚠ {{ $errors->first() }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <form class="login-form" action="{{ route('admin.login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrap">
                    <span class="input-icon">✉</span>
                    <input
                        type="text"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@hbplawyer.com"
                        autocomplete="email"
                        autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        autocomplete="current-password">
                    <button type="button" class="pw-toggle" onclick="togglePassword()">👁</button>
                </div>
            </div>

            <label class="form-remember">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

            <button type="submit" class="btn-login">
                Masuk ke Dashboard →
            </button>
        </form>

        <div class="login-back">
            <a href="{{ route('home') }}">← Kembali ke Website</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>
