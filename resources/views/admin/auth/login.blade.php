{{-- resources/views/admin/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue:   #C6DEFF;
            --purple: #DDD0FF;
            --pink:   #FFD6EC;
            --orange: #FFE3C8;
            --white:  #FEFCFF;
            --dark:   #1A1528;
            --mid:    #4A4060;
            --soft:   #8A7FA8;
            --grad-main: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--dark);
            overflow: hidden;
            height: 100vh;
            cursor: none;
        }

        /* ── CUSTOM CURSOR ── */
        .cursor {
            position: fixed;
            width: 10px; height: 10px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            mix-blend-mode: multiply;
            transition: transform 0.1s;
        }
        .cursor-ring {
            position: fixed;
            width: 32px; height: 32px;
            border-radius: 50%;
            border: 1.5px solid rgba(167,139,239,0.45);
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: left 0.13s ease, top 0.13s ease,
                        width 0.2s, height 0.2s, border-color 0.2s;
        }

        /* ── BACKGROUND ── */
        .bg-wrap {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
        }

        /* Soft noise texture overlay */
        .bg-wrap::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 2;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.55;
            animation: blobDrift 14s ease-in-out infinite;
        }
        .blob-1 {
            width: 560px; height: 560px;
            background: var(--purple);
            top: -180px; left: -140px;
            animation-delay: 0s;
        }
        .blob-2 {
            width: 420px; height: 420px;
            background: var(--pink);
            bottom: -100px; right: -80px;
            animation-delay: -5s;
        }
        .blob-3 {
            width: 320px; height: 320px;
            background: var(--blue);
            top: 40%; left: 55%;
            animation-delay: -9s;
        }
        .blob-4 {
            width: 260px; height: 260px;
            background: var(--orange);
            top: 20%; right: 20%;
            animation-delay: -3s;
        }

        @keyframes blobDrift {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(30px, -20px) scale(1.06); }
            66%       { transform: translate(-20px, 25px) scale(0.94); }
        }

        /* ── LAYOUT ── */
        .page {
            position: relative;
            z-index: 1;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
        }

        .brand-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -1px;
            color: var(--dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .brand-logo-grad {
            background: var(--grad-main);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradShift 5s ease infinite;
        }
        @keyframes gradShift {
            0%,100% { background-position: 0% 50%; }
            50%      { background-position: 100% 50%; }
        }
        .brand-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            animation: dotPulse 2.5s ease-in-out infinite;
            flex-shrink: 0;
        }
        @keyframes dotPulse {
            0%,100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.7); opacity: 0.6; }
        }

        /* Left decorative content */
        .left-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 40px;
        }

        .admin-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--soft);
            margin-bottom: 28px;
        }
        .eyebrow-line {
            width: 28px; height: 1px;
            background: linear-gradient(90deg, #A78BEF, transparent);
        }

        .left-headline {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(40px, 5vw, 64px);
            line-height: 1.05;
            letter-spacing: -2.5px;
            color: var(--dark);
            margin-bottom: 20px;
        }
        .left-headline em {
            font-style: italic;
            background: var(--grad-main);
            background-size: 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradShift 5s ease infinite;
        }

        .left-sub {
            font-size: 15px;
            color: var(--soft);
            line-height: 1.65;
            max-width: 340px;
            margin-bottom: 44px;
        }

        /* Floating category pills */
        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pill {
            font-size: 12px;
            font-weight: 500;
            color: var(--mid);
            padding: 7px 16px;
            border-radius: 100px;
            border: 1px solid rgba(167,139,239,0.2);
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(8px);
            animation: pillFloat 6s ease-in-out infinite;
            transition: transform 0.2s, border-color 0.2s;
        }
        .pill:nth-child(1) { animation-delay: 0s; }
        .pill:nth-child(2) { animation-delay: -1.2s; }
        .pill:nth-child(3) { animation-delay: -2.4s; }
        .pill:nth-child(4) { animation-delay: -3.6s; }
        .pill:nth-child(5) { animation-delay: -4.8s; }
        @keyframes pillFloat {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-4px); }
        }

        .left-footer {
            font-size: 12px;
            color: var(--soft);
            opacity: 0.6;
        }

        /* ── RIGHT PANEL — GLASSMORPHISM CARD ── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 28px;
            padding: 48px 44px;
            box-shadow:
                0 8px 40px rgba(167, 139, 239, 0.12),
                0 2px 8px rgba(167, 139, 239, 0.06),
                inset 0 1px 0 rgba(255,255,255,0.9);
            animation: cardIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-header {
            margin-bottom: 36px;
        }

        .card-icon {
            width: 52px; height: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(167,139,239,0.15), rgba(240,168,200,0.15));
            border: 1px solid rgba(167,139,239,0.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .card-sub {
            font-size: 14px;
            color: var(--soft);
        }

        /* ── FORM ── */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--mid);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            opacity: 0.4;
            pointer-events: none;
            transition: opacity 0.2s;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: rgba(255, 255, 255, 0.7);
            border: 1.5px solid rgba(167, 139, 239, 0.15);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
            -webkit-appearance: none;
        }

        .form-input::placeholder { color: rgba(138,127,168,0.5); }

        .form-input:focus {
            border-color: rgba(167, 139, 239, 0.5);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 0 0 4px rgba(167, 139, 239, 0.08);
        }

        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            opacity: 0.7;
        }

        /* Toggle password */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 15px;
            opacity: 0.4;
            padding: 4px;
            transition: opacity 0.2s;
            color: var(--mid);
        }
        .toggle-pw:hover { opacity: 0.8; }

        /* Error state */
        .form-input.error {
            border-color: rgba(255, 100, 120, 0.5);
            background: rgba(255, 240, 242, 0.6);
        }
        .form-error {
            font-size: 12px;
            color: #E05070;
            margin-top: 6px;
            display: none;
            align-items: center;
            gap: 4px;
        }
        .form-error.show { display: flex; }

        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 10px;
        }
        .alert.error {
            display: flex;
            background: rgba(255, 100, 120, 0.08);
            border: 1px solid rgba(255, 100, 120, 0.2);
            color: #D0405A;
        }
        .alert.success {
            display: flex;
            background: rgba(80, 200, 140, 0.08);
            border: 1px solid rgba(80, 200, 140, 0.2);
            color: #2A8C60;
        }

        /* Remember & forgot row */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .custom-check {
            width: 18px; height: 18px;
            border-radius: 6px;
            border: 1.5px solid rgba(167,139,239,0.3);
            background: rgba(255,255,255,0.7);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: border-color 0.2s, background 0.2s;
            position: relative;
        }
        .custom-check::after {
            content: '✓';
            font-size: 11px;
            color: white;
            opacity: 0;
            transition: opacity 0.15s;
        }
        #remember { display: none; }
        #remember:checked ~ .remember-wrap .custom-check {
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            border-color: transparent;
        }
        #remember:checked ~ .remember-wrap .custom-check::after { opacity: 1; }

        .remember-label {
            font-size: 13px;
            color: var(--mid);
        }

        .forgot-link {
            font-size: 13px;
            color: #A78BEF;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .forgot-link:hover { opacity: 0.7; }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 15px;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: white;
            background: var(--dark);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--grad-main);
            background-size: 200%;
            opacity: 0;
            transition: opacity 0.35s;
            animation: gradShift 4s ease infinite paused;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(26,21,40,0.22);
        }
        .btn-login:hover::before {
            opacity: 1;
            animation-play-state: running;
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login-text {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-arrow {
            display: inline-block;
            transition: transform 0.25s;
        }
        .btn-login:hover .btn-arrow { transform: translate(3px, -3px); }

        /* Loading spinner inside button */
        .btn-spinner {
            display: none;
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .btn-login.loading .btn-text { display: none; }
        .btn-login.loading .btn-spinner { display: block; }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }
        .divider-line {
            flex: 1;
            height: 1px;
            background: rgba(167,139,239,0.15);
        }
        .divider-text {
            font-size: 11px;
            color: var(--soft);
            opacity: 0.7;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            color: var(--soft);
            text-decoration: none;
            transition: color 0.2s, gap 0.2s;
        }
        .back-link:hover {
            color: var(--mid);
            gap: 10px;
        }
        .back-arrow { transition: transform 0.2s; }
        .back-link:hover .back-arrow { transform: translateX(-3px); }

        /* ── FLOATING DECORATIVE SHAPES ── */
        .deco-shape {
            position: fixed;
            pointer-events: none;
            z-index: 0;
        }
        .deco-ring {
            width: 280px; height: 280px;
            border-radius: 50%;
            border: 1px dashed rgba(167,139,239,0.18);
            top: -60px; right: -60px;
            animation: spin 30s linear infinite;
        }
        .deco-ring-2 {
            width: 180px; height: 180px;
            border-radius: 50%;
            border: 1px dashed rgba(240,168,200,0.18);
            bottom: 60px; left: 80px;
            animation: spin 20s linear infinite reverse;
        }
        .deco-dot-grid {
            bottom: 40px; right: 48px;
            display: grid;
            grid-template-columns: repeat(5, 10px);
            gap: 8px;
        }
        .deco-dot {
            width: 3px; height: 3px;
            border-radius: 50%;
            background: rgba(167,139,239,0.25);
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 820px) {
            body { overflow: auto; }
            .page { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 24px; height: 100vh; }
        }
    </style>
</head>
<body>

    <!-- Custom cursor -->
    <div class="cursor"  id="cur"></div>
    <div class="cursor-ring" id="curRing"></div>

    <!-- Background blobs -->
    <div class="bg-wrap">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="blob blob-4"></div>
    </div>

    <!-- Decorative shapes -->
    <div class="deco-shape deco-ring"></div>
    <div class="deco-shape deco-ring-2"></div>
    <div class="deco-shape deco-dot-grid">
        @for ($i = 0; $i < 25; $i++)
            <div class="deco-dot"></div>
        @endfor
    </div>

    <!-- Page layout -->
    <div class="page">

        <!-- ── LEFT PANEL ── -->
        <div class="left-panel">
            <a href="{{ route('landing.index') }}" class="brand-logo">
                <span class="brand-logo-grad">crea</span>tive
                <span class="brand-dot"></span>
            </a>

            <div class="left-content">
                <div class="admin-eyebrow">
                    <span class="eyebrow-line"></span>
                    Admin Area
                </div>
                <h1 class="left-headline">
                    Your<br>creative<br><em>command</em><br>center.
                </h1>
                <p class="left-sub">
                    Manage your portfolio, add new work, and keep your creative story updated — all from one place.
                </p>
                <div class="category-pills">
                    <span class="pill">🎨 Graphic Design</span>
                    <span class="pill">🎬 Video Editing</span>
                    <span class="pill">✨ Motion Graphic</span>
                    <span class="pill">🖥 UI/UX</span>
                    <span class="pill">💻 Web Dev</span>
                </div>
            </div>

            <div class="left-footer">
                &copy; {{ date('Y') }} Creative Portfolio. All rights reserved.
            </div>
        </div>

        <!-- ── RIGHT PANEL ── -->
        <div class="right-panel">
            <div class="login-card">

                <div class="card-header">
                    <div class="card-icon">🔐</div>
                    <h2 class="card-title">Welcome back</h2>
                    <p class="card-sub">Sign in to manage your portfolio</p>
                </div>

                {{-- Laravel validation error --}}
                @if ($errors->any())
                    <div class="alert error">
                        ⚠ {{ $errors->first() }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert error">
                        ⚠ {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.post') }}" id="loginForm" novalidate>
                    @csrf

                    <!-- Email -->
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-wrap">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                                placeholder="your@email.com"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                            >
                            <span class="input-icon">✉</span>
                        </div>
                        <div class="form-error {{ $errors->has('email') ? 'show' : '' }}">
                            ⚠ {{ $errors->first('email') }}
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                required
                            >
                            <span class="input-icon">🔑</span>
                            <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password visibility">
                                👁
                            </button>
                        </div>
                        <div class="form-error {{ $errors->has('password') ? 'show' : '' }}">
                            ⚠ {{ $errors->first('password') }}
                        </div>
                    </div>

                    <!-- Remember + Forgot -->
                    <div class="form-row">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" id="remember" name="remember">
                            <label class="remember-wrap" for="remember">
                                <span class="custom-check"></span>
                                <span class="remember-label">Remember me</span>
                            </label>
                        </div>
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-login" id="loginBtn">
                        <span class="btn-login-text">
                            <span class="btn-text">Sign In</span>
                            <div class="btn-spinner"></div>
                            <span class="btn-arrow">↗</span>
                        </span>
                    </button>
                </form>

                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">or</span>
                    <div class="divider-line"></div>
                </div>

                <a href="{{ route('landing.index') }}" class="back-link">
                    <span class="back-arrow">←</span>
                    Back to portfolio
                </a>
            </div>
        </div>

    </div><!-- end .page -->

    <script>
    (function () {
        // ── Custom cursor ──
        const cur     = document.getElementById('cur');
        const curRing = document.getElementById('curRing');
        let   mx = 0, my = 0, rx = 0, ry = 0;

        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            cur.style.left = mx + 'px';
            cur.style.top  = my + 'px';
        });

        (function animRing() {
            rx += (mx - rx) * 0.13;
            ry += (my - ry) * 0.13;
            curRing.style.left = rx + 'px';
            curRing.style.top  = ry + 'px';
            requestAnimationFrame(animRing);
        })();

        document.querySelectorAll('a, button, input, label').forEach(el => {
            el.addEventListener('mouseenter', () => {
                curRing.style.width  = '48px';
                curRing.style.height = '48px';
                curRing.style.borderColor = 'rgba(167,139,239,0.6)';
                cur.style.transform = 'translate(-50%,-50%) scale(1.5)';
            });
            el.addEventListener('mouseleave', () => {
                curRing.style.width  = '32px';
                curRing.style.height = '32px';
                curRing.style.borderColor = 'rgba(167,139,239,0.45)';
                cur.style.transform = 'translate(-50%,-50%) scale(1)';
            });
        });

        // ── Toggle password ──
        const pwInput  = document.getElementById('password');
        const togglePw = document.getElementById('togglePw');
        togglePw.addEventListener('click', () => {
            const isText = pwInput.type === 'text';
            pwInput.type = isText ? 'password' : 'text';
            togglePw.textContent = isText ? '👁' : '🙈';
        });

        // ── Form loading state ──
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            setTimeout(() => { btn.disabled = true; }, 150);
        });

        // ── Remember checkbox fix (custom style) ──
        const remCheck = document.getElementById('remember');
        remCheck.addEventListener('change', () => {
            // CSS :checked handles the visual, this is just insurance
        });
    })();
    </script>

</body>
</html>