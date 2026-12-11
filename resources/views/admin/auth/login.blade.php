{{-- resources/views/admin/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Kap.</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <script>
        (function(){
            try {
                if (localStorage.getItem('kap_theme') === 'dark') {
                    document.documentElement.classList.add('site-dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue:   #C6DEFF;
            --purple: #2E67C8;
            --pink:   #FFE566;
            --orange: #39A975;
            --white:  #F4F8FE;
            --dark:   #1C1829;
            --mid:    #4A5268;
            --soft:   #64708C;
            --grad-main: linear-gradient(135deg, #2E67C8, #4A89EB);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #F4F8FE;
            color: var(--dark);
            overflow: hidden;
            height: 100vh;
        }

        /* ── BACKGROUND (Matches Kap Studio Landing Paper + Cobalt Dot Grid!) ── */
        .bg-wrap {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            background-color: #F4F8FE;
            background-image:
                radial-gradient(rgba(46, 103, 200, 0.085) 1px, transparent 1px),
                radial-gradient(ellipse 64% 54% at 14% 18%, rgba(46, 103, 200, 0.14), transparent 62%),
                radial-gradient(ellipse 56% 50% at 88% 82%, rgba(255, 229, 102, 0.20), transparent 60%),
                linear-gradient(180deg, #F4F8FE 0%, #E9F1FC 100%);
            background-size: 20px 20px, 100% 100%, 100% 100%, 100% 100%;
        }

        /* Soft paper grain overlay */
        .bg-wrap::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 2;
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
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            width: fit-content;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .brand-logo:hover {
            opacity: 0.82;
            transform: translateY(-1px);
        }
        .brand-logo-img {
            height: 36px;
            width: auto;
            display: block;
            filter: brightness(0);
        }

        /* Left content */
        .left-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-bottom: 40px;
        }

        .admin-eyebrow {
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #2E67C8;
            margin-bottom: 20px;
        }

        .left-headline {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(38px, 4.6vw, 58px);
            line-height: 1.04;
            letter-spacing: -2px;
            color: var(--dark);
            margin-bottom: 20px;
        }
        .left-headline em {
            font-style: italic;
            color: #2E67C8;
        }

        .left-sub {
            font-size: 15px;
            color: var(--soft);
            line-height: 1.65;
            max-width: 360px;
            margin-bottom: 36px;
        }

        /* Subtle static category tags */
        .category-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--mid);
            padding: 6px 13px;
            border-radius: 10px;
            border: 1px solid rgba(46, 103, 200, 0.14);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 2px 6px rgba(28, 24, 41, 0.03);
        }
        .pill svg {
            color: #2E67C8;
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
            background: #FFFFFF;
            border: 1px solid rgba(26, 21, 40, 0.08);
            border-radius: 20px;
            padding: 44px 40px;
            box-shadow:
                0 12px 36px rgba(26, 21, 40, 0.06),
                0 1px 3px rgba(26, 21, 40, 0.03);
            animation: cardIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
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
            background: linear-gradient(135deg, rgba(46, 103, 200, 0.11), rgba(255, 229, 102, 0.20));
            border: 1px solid rgba(46, 103, 200, 0.18);
            color: #2E67C8;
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
            background: rgba(244, 248, 254, 0.55);
            border: 1.5px solid rgba(46, 103, 200, 0.16);
            border-radius: 14px;
            outline: none;
            transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
            -webkit-appearance: none;
        }

        .form-input::placeholder { color: rgba(100, 112, 140, 0.55); }

        .form-input:focus {
            border-color: #2E67C8;
            background: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(46, 103, 200, 0.10);
        }

        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon {
            opacity: 0.9;
            color: #2E67C8;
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
            border: 1.5px solid rgba(46, 103, 200, 0.28);
            background: rgba(255,255,255,0.85);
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
            background: linear-gradient(135deg, #2E67C8, #4A89EB);
            border-color: transparent;
        }
        #remember:checked ~ .remember-wrap .custom-check::after { opacity: 1; }

        .remember-label {
            font-size: 13px;
            color: var(--mid);
        }

        .forgot-link {
            font-size: 13px;
            color: #2E67C8;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }
        .forgot-link:hover { opacity: 0.7; }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.2px;
            color: white;
            background: var(--dark);
            transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
        }

        .btn-login:hover {
            background: #2E67C8;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(46, 103, 200, 0.28);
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
            background: rgba(46, 103, 200, 0.14);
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

        /* ── DARK MODE (Synced with Kap Studio localStorage.kap_theme) ── */
        html.site-dark body {
            background: #0E111E;
            color: #F4F7FC;
        }
        html.site-dark .bg-wrap {
            background-color: #0E111E;
            background-image:
                radial-gradient(rgba(148, 185, 255, 0.08) 1px, transparent 1px),
                radial-gradient(ellipse 60% 50% at 14% 18%, rgba(46, 103, 200, 0.22), transparent 62%),
                radial-gradient(ellipse 52% 48% at 88% 82%, rgba(255, 229, 102, 0.10), transparent 60%),
                linear-gradient(180deg, #0E111E 0%, #121728 100%);
        }
        html.site-dark .brand-logo-img { filter: none; }
        html.site-dark .admin-eyebrow { color: #7CB4FF; }
        html.site-dark .left-headline { color: #F4F7FC; }
        html.site-dark .left-headline em { color: #FFE566; }
        html.site-dark .left-sub,
        html.site-dark .left-footer { color: #94A3B8; }
        html.site-dark .pill {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.10);
            color: #CBD5E1;
        }
        html.site-dark .pill svg { color: #7CB4FF; }
        html.site-dark .login-card {
            background: rgba(22, 27, 46, 0.88);
            border-color: rgba(255, 255, 255, 0.10);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(18px);
        }
        html.site-dark .card-icon {
            background: linear-gradient(135deg, rgba(46, 103, 200, 0.22), rgba(255, 229, 102, 0.14));
            border-color: rgba(124, 180, 255, 0.24);
            color: #FFE566;
        }
        html.site-dark .card-title { color: #F4F7FC; }
        html.site-dark .card-sub,
        html.site-dark .remember-label,
        html.site-dark .back-link { color: #94A3B8; }
        html.site-dark .back-link:hover { color: #F4F7FC; }
        html.site-dark .form-label { color: #CBD5E1; }
        html.site-dark .form-input {
            background: rgba(14, 17, 30, 0.72);
            border-color: rgba(255, 255, 255, 0.12);
            color: #F4F7FC;
        }
        html.site-dark .form-input::placeholder { color: rgba(148, 163, 184, 0.5); }
        html.site-dark .form-input:focus {
            border-color: #7CB4FF;
            background: rgba(14, 17, 30, 0.92);
            box-shadow: 0 0 0 4px rgba(124, 180, 255, 0.14);
        }
        html.site-dark .input-icon,
        html.site-dark .toggle-pw { color: #94A3B8; }
        html.site-dark .custom-check {
            background: rgba(14, 17, 30, 0.7);
            border-color: rgba(255, 255, 255, 0.2);
        }
        html.site-dark .btn-login {
            background: #FFE566;
            color: #121524;
        }
        html.site-dark .btn-login:hover {
            background: #FFF099;
            box-shadow: 0 10px 24px rgba(255, 229, 102, 0.26);
        }
        html.site-dark .btn-spinner {
            border-color: rgba(18, 21, 36, 0.25);
            border-top-color: #121524;
        }
        html.site-dark .divider-line { background: rgba(255, 255, 255, 0.10); }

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

    <!-- Background -->
    <div class="bg-wrap"></div>

    <!-- Page layout -->
    <div class="page">

        <!-- ── LEFT PANEL ── -->
        <div class="left-panel">
            <a href="{{ route('landing.index') }}" class="brand-logo" aria-label="Kap. Home">
                <img src="{{ asset('images/kap-logo.png') }}" alt="Kap." class="brand-logo-img">
            </a>

            <div class="left-content">
                <div class="admin-eyebrow">Admin Workspace</div>
                <h1 class="left-headline">
                    Manage your<br>creative <em>studio</em><br>in one place.
                </h1>
                <p class="left-sub">
                    Manage your portfolio, add new work, and keep your creative story updated — all from one place.
                </p>
                <div class="category-pills">
                    <span class="pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.65-.75 1.65-1.69 0-.43-.18-.83-.44-1.12-.29-.29-.44-.65-.44-1.13a1.64 1.64 0 0 1 1.67-1.67h2c3.05 0 5.55-2.5 5.55-5.55C21.97 6.01 17.46 2 12 2z"/></svg> Graphic Design</span>
                    <span class="pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/></svg> Video Editing</span>
                    <span class="pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg> Motion Graphic</span>
                    <span class="pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg> UI/UX</span>
                    <span class="pill"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg> Web Dev</span>
                </div>
            </div>

            <div class="left-footer">
                &copy; {{ date('Y') }} Kap. All rights reserved.
            </div>
        </div>

        <!-- ── RIGHT PANEL ── -->
        <div class="right-panel">
            <div class="login-card">

                <div class="card-header">
                    <div class="card-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                    <h2 class="card-title">Welcome back</h2>
                    <p class="card-sub">Sign in to manage your portfolio</p>
                </div>

                {{-- Laravel validation error --}}
                @if ($errors->any())
                    <div class="alert error">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ $errors->first() }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert error">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ session('error') }}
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
                            <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
                        </div>
                        <div class="form-error {{ $errors->has('email') ? 'show' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ $errors->first('email') }}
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
                            <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg></span>
                            <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password visibility">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div class="form-error {{ $errors->has('password') ? 'show' : '' }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ $errors->first('password') }}
                        </div>
                    </div>

                    <!-- Remember -->
                    <div class="form-row">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" id="remember" name="remember">
                            <label class="remember-wrap" for="remember">
                                <span class="custom-check"></span>
                                <span class="remember-label">Remember me</span>
                            </label>
                        </div>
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
        // ── Toggle password ──
        const pwInput  = document.getElementById('password');
        const togglePw = document.getElementById('togglePw');
        const eyeSvg = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        const eyeOffSvg = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
        togglePw.addEventListener('click', () => {
            const isText = pwInput.type === 'text';
            pwInput.type = isText ? 'password' : 'text';
            togglePw.innerHTML = isText ? eyeSvg : eyeOffSvg;
        });

        // ── Form loading state ──
        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            setTimeout(() => { btn.disabled = true; }, 150);
        });
    })();
    </script>

</body>
</html>