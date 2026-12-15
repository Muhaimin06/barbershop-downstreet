@php
    $logoPath = public_path('images/logo.png');
    $hasLogo = file_exists($logoPath) && is_readable($logoPath);
    $logoVersion = $hasLogo ? filemtime($logoPath) : time();
    $loginLogoUrl = asset('images/logo.png') . '?v=' . $logoVersion;
    $faviconUrl = $hasLogo
        ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
        : $loginLogoUrl;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Downstreet Barbershop</title>

    <!-- Favicon & Logo -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $loginLogoUrl }}">
    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $loginLogoUrl }}">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =========================================
           1. RESET & VARIABEL WARNA
           ========================================= */
        :root {
            --gold-dark: #B38A2D;
            --gold-base: #D6AD45;
            --gold-light: #FFE18A;
            --bg-black: #050505;
            --text-gray: #A0A0A0;
            --input-bg: rgba(15, 15, 15, 0.8);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: var(--bg-black);
            color: #ffffff;
            overflow-x: hidden;
            overflow-y: auto;
            position: relative;
        }

        /* =========================================
           2. BACKGROUND: PARTIKEL EMAS
           ========================================= */
        #particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .ambient-glow {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80vw;
            height: 80vh;
            background: radial-gradient(circle, rgba(214, 173, 69, 0.05) 0%, transparent 60%);
            z-index: 0;
            pointer-events: none;
        }

        /* =========================================
           3. CARD LOGIN
           ========================================= */
        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: rgba(10, 10, 10, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(214, 173, 69, 0.3);
            box-shadow:
                0 0 0 1px rgba(214, 173, 69, 0.1),
                0 20px 50px rgba(0, 0, 0, 0.8),
                inset 0 0 20px rgba(214, 173, 69, 0.05);
            animation: fadeInCard 1s ease-out forwards;
        }

        /* Ornamen garis miring di pojok card */
        .login-card::before,
        .login-card::after {
            content: "";
            position: absolute;
            width: 50px;
            height: 50px;
            border-radius: 20px;
            background: repeating-linear-gradient(
                -45deg,
                rgba(214, 173, 69, 0.4),
                rgba(214, 173, 69, 0.4) 3px,
                transparent 3px,
                transparent 6px
            );
            z-index: -1;
            opacity: 0.6;
        }
        .login-card::before {
            top: -1px;
            right: -1px;
            clip-path: polygon(100% 0, 0 0, 100% 100%);
            border-top-right-radius: 20px;
        }
        .login-card::after {
            bottom: -1px;
            left: -1px;
            clip-path: polygon(0 0, 0 100%, 100% 100%);
            border-bottom-left-radius: 20px;
        }

        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* =========================================
           4. HEADER & LOGO
           ========================================= */
        .logo-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .logo-box {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #000;
            border: 1px solid rgba(214, 173, 69, 0.4);
            padding: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(214, 173, 69, 0.1);
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .logo-text h1 {
            color: var(--gold-light);
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 4px;
            text-shadow: 0 2px 10px rgba(255, 225, 138, 0.2);
        }

        .logo-text p {
            color: var(--text-gray);
            font-size: 0.75rem;
            font-weight: 400;
        }

        /* =========================================
           5. FORM LOGIN
           ========================================= */
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .icon-gold {
            width: 16px;
            height: 16px;
            fill: none;
            stroke: var(--gold-base);
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 16px;
            background-color: var(--input-bg) !important;
            border: 1px solid rgba(214, 173, 69, 0.2);
            border-radius: 10px;
            color: #ffffff !important;
            font-size: 0.9rem;
            outline: none;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .input-icon-left {
            position: absolute;
            left: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .has-icon-left input {
            padding-left: 40px;
        }

        .has-icon-right input {
            padding-right: 40px;
        }

        .input-wrapper input:focus {
            border-color: var(--gold-base);
            box-shadow: 0 0 15px rgba(214, 173, 69, 0.2), inset 0 2px 4px rgba(0, 0, 0, 0.5);
            background-color: rgba(20, 20, 20, 0.9) !important;
        }

        .input-wrapper input::placeholder {
            color: #666;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold-base);
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: var(--gold-light);
        }

        /* =========================================
           6. CHECKBOX, LUPA PASSWORD, TOMBOL
           ========================================= */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.8rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--text-gray);
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            appearance: none;
            width: 15px;
            height: 15px;
            border: 2px solid var(--gold-base);
            border-radius: 3px;
            background-color: transparent;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .remember-me input[type="checkbox"]:checked {
            background-color: var(--gold-base);
        }

        .remember-me input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            color: #000;
            font-size: 10px;
            font-weight: bold;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .forgot-password {
            color: var(--gold-base);
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: var(--gold-light);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--gold-base) 0%, var(--gold-light) 100%);
            border: none;
            border-radius: 10px;
            color: #000000;
            font-size: 0.95rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(214, 173, 69, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0.3) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shine 4s infinite linear;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(214, 173, 69, 0.5);
        }

        /* =========================================
           7. FOOTER CARD
           ========================================= */
        .card-footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            color: var(--text-gray);
            font-size: 0.75rem;
        }

        .card-footer::before,
        .card-footer::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(214, 173, 69, 0.5), transparent);
        }

        .card-footer a {
            color: var(--gold-base);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .card-footer a:hover {
            color: var(--gold-light);
        }

        /* =========================================
           8. RESPONSIVE (Mobile)
           ========================================= */
        @media (max-width: 480px) {
            .login-card {
                padding: 20px 15px;
                border-radius: 15px;
            }
            .logo-header {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            .logo-text h1 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Canvas untuk Partikel Emas -->
    <canvas id="particle-canvas"></canvas>

    <!-- Cahaya Ambient -->
    <div class="ambient-glow"></div>

    <!-- CARD LOGIN UTAMA -->
    <div class="login-card">

        <!-- HEADER & LOGO -->
        <div class="logo-header">
            <div class="logo-box">
                <img src="{{ $loginLogoUrl }}" alt="Downstreet Barbershop Logo">
            </div>
            <div class="logo-text">
                <h1>DOWNSTREET<br>BARBERSHOP</h1>
                <p>Sistem Pencatatan & Manajemen</p>
            </div>
        </div>

        <!-- ERROR & STATUS HANDLING -->
        @if (session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if (session('status'))
            <div class="alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <!-- Field 1: Email / Username -->
            <div class="form-group">
                <label for="login">
                    <svg class="icon-gold" viewBox="0 0 24 24">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    Email atau Username
                </label>
                <div class="input-wrapper has-icon-left">
                    <div class="input-icon-left">
                        <svg class="icon-gold" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <input
                        id="login"
                        type="text"
                        name="login"
                        value="{{ old('login') }}"
                        required
                        autofocus
                        placeholder="owner@downstreet.local"
                    >
                </div>
            </div>

            <!-- Field 2: Password -->
            <div class="form-group">
                <label for="password">
                    <svg class="icon-gold" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Password
                </label>
                <div class="input-wrapper has-icon-left has-icon-right">
                    <div class="input-icon-left">
                        <svg class="icon-gold" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••••"
                    >
                    <!-- Tombol Ikon Mata -->
                    <button type="button" id="togglePassword" class="toggle-password" aria-label="Lihat password">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Checkbox & Lupa Password -->
            <div class="form-actions">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    Ingat saya
                </label>
                <a href="{{ route('password.request') }}" class="forgot-password">Lupa password?</a>
            </div>

            <!-- Tombol Submit -->
            <button type="submit" class="btn-login">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                    <polyline points="10 17 15 12 10 7"></polyline>
                    <line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                Masuk ke Sistem
            </button>
        </form>

        <!-- Footer -->
        @php
            $adminWa = env('ADMIN_WHATSAPP');
        @endphp
        <div class="card-footer">
            Belum punya akun?
            @if ($adminWa)
                <a href="https://wa.me/{{ $adminWa }}" target="_blank" rel="noopener">Hubungi admin</a>
            @else
                <span>Hubungi administrator secara langsung</span>
            @endif
        </div>

    </div> <!-- PENUTUP .login-card -->

    <!-- =========================================
         JAVASCRIPT (Partikel & Toggle Password)
         ========================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            /* --- 1. Logika Tampil/Sembunyikan Password --- */
            const togglePassword = document.querySelector('#togglePassword');
            const passwordInput = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            const eyeOpenSVG = `
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            `;

            const eyeClosedSVG = `
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            `;

            togglePassword.addEventListener('click', function (e) {
                e.preventDefault();
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.innerHTML = eyeOpenSVG;
                } else {
                    eyeIcon.innerHTML = eyeClosedSVG;
                }
            });

            /* --- 2. Animasi Partikel Emas (Canvas) --- */
            const canvas = document.getElementById('particle-canvas');
            const ctx = canvas.getContext('2d');
            let particles = [];

            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            class Particle {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2 + 1;
                    this.baseOpacity = Math.random() * 0.5 + 0.1;
                    this.opacity = this.baseOpacity;
                    this.speedX = (Math.random() - 0.5) * 0.2;
                    this.speedY = (Math.random() - 0.5) * 0.2;
                    this.twinkleSpeed = Math.random() * 0.02 + 0.005;
                    this.time = Math.random() * 100;
                }

                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;

                    if (this.x > canvas.width) this.x = 0;
                    if (this.x < 0) this.x = canvas.width;
                    if (this.y > canvas.height) this.y = 0;
                    if (this.y < 0) this.y = canvas.height;

                    this.time += this.twinkleSpeed;
                    this.opacity = this.baseOpacity + Math.sin(this.time) * 0.2;
                    if (this.opacity < 0) this.opacity = 0;
                    if (this.opacity > 0.7) this.opacity = 0.7;
                }

                draw() {
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(255, 225, 138, ${this.opacity})`;
                    ctx.fill();
                }
            }

            const particleCount = window.innerWidth < 768 ? 30 : 60;
            for (let i = 0; i < particleCount; i++) {
                particles.push(new Particle());
            }

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                particles.forEach(particle => {
                    particle.update();
                    particle.draw();
                });
                requestAnimationFrame(animate);
            }
            animate();
        });
    </script>
</body>
</html>