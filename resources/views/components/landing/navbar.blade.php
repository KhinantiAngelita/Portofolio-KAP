{{-- resources/views/components/landing/navbar.blade.php --}}

<style>
        .nav-root {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 48px;
        height: 72px;
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border: none !important;
        border-bottom: none !important;
        box-shadow: none !important;
        transition: background 0.35s ease, backdrop-filter 0.35s ease, box-shadow 0.35s ease;
    }

    .nav-root.scrolled {
        position: fixed;
        background: rgba(244, 248, 254, 0.84) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border-bottom: 1.5px solid rgba(28, 24, 41, 0.10) !important;
        box-shadow: 0 8px 28px rgba(46, 103, 200, 0.08) !important;
    }

    /* Logo — Pure Transparent Kap. Script Mark (zero pill background!) */
    .nav-logo {
        text-decoration: none;
        position: relative;
        display: inline-flex;
        align-items: center;
        padding: 2px 0;
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease;
    }

    .nav-logo:hover {
        transform: translateY(-1px) scale(1.03);
    }

    .nav-logo-img {
        height: 38px;
        width: auto;
        display: block;
        object-fit: contain;
        filter: brightness(0);
        opacity: 0.92;
        transition: filter 0.3s ease, opacity 0.3s ease;
    }

    /* Crisp white logo over blue 3D Hero pegboard & Night Mode */
    .nav-root.is-hero-page:not(.scrolled) .nav-logo-img {
        filter: drop-shadow(0 2px 10px rgba(18, 16, 42, 0.32));
        opacity: 1;
    }

    /* Nav links — Consistent Frosted Glass Capsule Across All Pages */
    .nav-links {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
        margin: 0;
        padding: 4px 6px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.80);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(28, 24, 41, 0.10);
        box-shadow: 0 8px 24px rgba(28, 24, 41, 0.08);
        transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .nav-root.is-hero-page:not(.scrolled) .nav-links {
        background: rgba(254, 252, 255, 0.78);
        border-color: rgba(255, 255, 255, 0.75);
        box-shadow: 0 8px 26px rgba(26, 21, 40, 0.12);
    }

    .nav-root.scrolled .nav-links {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-color: transparent !important;
        box-shadow: none !important;
        padding: 0;
    }

    body.site-dark .nav-links,
    body.hero-night-active .nav-links {
        background: rgba(22, 27, 46, 0.78) !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        box-shadow: 0 8px 26px rgba(0, 0, 0, 0.36) !important;
    }

    body.site-dark .nav-root.scrolled .nav-links,
    body.hero-night-active .nav-root.scrolled .nav-links {
        background: transparent !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        border-color: transparent !important;
        box-shadow: none !important;
        padding: 0;
    }

    .nav-links a {
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 600;
        color: #2D2545;
        padding: 8px 18px;
        border-radius: 100px;
        border: 1px solid transparent;
        transition: background 0.22s ease, color 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        position: relative;
    }

    .nav-links a:hover,
    .nav-links a.active {
        color: #FFFFFF !important;
        background: rgba(26, 21, 40, 0.90) !important;
        border-color: rgba(255, 255, 255, 0.18) !important;
        box-shadow: 0 4px 14px rgba(26, 21, 40, 0.18) !important;
    }

    /* Theme Toggle Button (Sun / Moon) in Topbar */
    .nav-theme-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid rgba(28, 24, 41, 0.14);
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #1C1829;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), background 0.22s ease, border-color 0.22s ease, color 0.22s ease;
    }
    .nav-theme-btn:hover {
        transform: translateY(-1px) scale(1.06);
        background: #FFE566;
        border-color: #1C1829;
        color: #1C1829;
    }
    .nav-theme-btn .icon-sun { display: none; }
    .nav-theme-btn .icon-moon { display: block; }
    body.site-dark .nav-theme-btn .icon-sun { display: block; }
    body.site-dark .nav-theme-btn .icon-moon { display: none; }

    /* Global Site Dark Mode Navbar Overrides */
    body.site-dark .nav-root.scrolled {
        background: rgba(18, 21, 36, 0.84) !important;
        border-bottom: 1.5px solid rgba(255, 255, 255, 0.10) !important;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35) !important;
    }
    body.site-dark .nav-logo-img {
        filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.35)) !important;
        opacity: 1 !important;
    }
    body.site-dark .nav-links a {
        color: #D6DEEE !important;
    }
    body.site-dark .nav-links a:hover,
    body.site-dark .nav-links a.active {
        background: rgba(255, 255, 255, 0.15) !important;
        color: #FFFFFF !important;
        border-color: rgba(255, 255, 255, 0.20) !important;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25) !important;
    }
    body.site-dark .nav-theme-btn {
        background: rgba(255, 255, 255, 0.10);
        border-color: rgba(255, 255, 255, 0.18);
        color: #FFE566;
    }
    body.site-dark .nav-theme-btn:hover {
        background: #FFE566;
        color: #141220;
        border-color: #FFE566;
    }
    body.site-dark .nav-cta {
        background: #F4F7FC !important;
        color: #141220 !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.28) !important;
    }
    body.site-dark .nav-cta:hover {
        background: #FFE566 !important;
        color: #141220 !important;
    }
    body.site-dark .ham-line {
        background: #F4F7FC !important;
    }
    body.site-dark .nav-drawer {
        background: rgba(18, 21, 36, 0.96) !important;
        border-color: rgba(255, 255, 255, 0.10) !important;
    }
    body.site-dark .drawer-links a {
        color: #F4F7FC !important;
    }

    /* CTA button */
    .nav-cta {
        font-family: 'Syne', sans-serif;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 24px;
        border-radius: 100px;
        border: none;
        cursor: pointer;
        background: #1A1528;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        letter-spacing: 0.2px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .nav-cta::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(167,139,239,0.5), rgba(240,168,200,0.5));
        opacity: 0;
        transition: opacity 0.3s;
    }

    .nav-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(26, 21, 40, 0.25);
    }

    .nav-cta:hover::before { opacity: 1; }

    .nav-cta-arrow {
        display: inline-block;
        transition: transform 0.25s;
    }

    .nav-cta:hover .nav-cta-arrow { transform: translate(2px, -2px); }

    /* Automatic crisp light contrast when 3D Hero is in Night Mode (before scrolling) */
    body.hero-night-active .nav-root:not(.scrolled) .nav-links a {
        color: rgba(244, 247, 252, 0.90) !important;
        text-shadow: 0 1px 8px rgba(10, 8, 24, 0.45);
    }
    body.hero-night-active .nav-root:not(.scrolled) .nav-links a:hover,
    body.hero-night-active .nav-root:not(.scrolled) .nav-links a.active {
        color: #FFFFFF !important;
        background: rgba(255, 255, 255, 0.14) !important;
        border-color: rgba(255, 255, 255, 0.22) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
    }
    body.hero-night-active .nav-root:not(.scrolled) .nav-cta {
        background: #F4F7FC;
        color: #141220;
        box-shadow: 0 6px 22px rgba(0, 0, 0, 0.28);
    }
    body.hero-night-active .nav-root:not(.scrolled) .nav-cta:hover {
        background: #FFE566;
        color: #141220;
    }
    body.hero-night-active .nav-root:not(.scrolled) .nav-hamburger span {
        background: #F8F6FC;
    }

    /* Mobile hamburger */
    .nav-hamburger {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        padding: 6px;
        background: none;
        border: none;
    }

    .ham-line {
        width: 24px;
        height: 2px;
        border-radius: 4px;
        background: #1A1528;
        transition: transform 0.3s, opacity 0.3s, width 0.3s;
        transform-origin: center;
    }

    .nav-hamburger.open .ham-line:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .nav-hamburger.open .ham-line:nth-child(2) { opacity: 0; width: 0; }
    .nav-hamburger.open .ham-line:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* Mobile drawer */
    .nav-drawer {
        display: none;
        position: fixed;
        top: 68px;
        left: 0;
        right: 0;
        background: rgba(254, 252, 255, 0.97);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(167, 139, 239, 0.12);
        padding: 24px 32px 32px;
        z-index: 99;
        transform: translateY(-16px);
        opacity: 0;
        transition: transform 0.3s ease, opacity 0.3s ease;
        pointer-events: none;
    }

    .nav-drawer.open {
        transform: translateY(0);
        opacity: 1;
        pointer-events: all;
    }

    .drawer-links {
        list-style: none;
        margin: 0 0 24px;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .drawer-links a {
        display: block;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 18px;
        font-weight: 500;
        color: #1A1528;
        padding: 12px 16px;
        border-radius: 14px;
        transition: background 0.2s, padding-left 0.2s;
    }

    .drawer-links a:hover,
    .drawer-links a.active {
        background: rgba(26, 21, 40, 0.88);
        color: #FFFFFF !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding-left: 24px;
    }

    .drawer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 20px;
        border-top: 1px solid rgba(167, 139, 239, 0.12);
    }

    /* Responsive */
    @media (max-width: 900px) {
        .nav-root { padding: 0 24px; }
        .nav-links { display: none; }
        .nav-hamburger { display: flex; }
        .nav-drawer { display: block; }
    }

    @media (max-width: 480px) {
        .nav-root { padding: 0 16px; height: 64px; }
        .nav-logo-img { height: 32px; }
        .nav-theme-btn { width: 36px; height: 36px; }
        .nav-cta { padding: 8px 14px; font-size: 12px; }
    }
</style>

<nav class="nav-root {{ request()->routeIs('landing.index') ? 'is-hero-page' : '' }}" id="mainNav" role="navigation" aria-label="Main navigation">

    {{-- Logo --}}
    <a href="{{ route('landing.index') }}" class="nav-logo" aria-label="Kap. Home">
        <img src="{{ asset('images/kap-logo.png') }}" alt="Kap." class="nav-logo-img">
    </a>

    {{-- Desktop links --}}
    <ul class="nav-links" role="list">
        <li><a href="{{ route('landing.index') }}#fanSection">Works</a></li>
        <li><a href="{{ route('landing.index') }}#hangarSection">Discipline</a></li>
        <li><a href="{{ route('landing.portfolio') }}" class="{{ request()->routeIs('landing.portfolio*') ? 'active' : '' }}">Archive</a></li>
        <li><a href="{{ route('landing.about') }}" class="{{ request()->routeIs('landing.about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('landing.contact') }}" class="{{ request()->routeIs('landing.contact') ? 'active' : '' }}">Contact</a></li>
    </ul>

    {{-- Right side --}}
    <div style="display: flex; align-items: center; gap: 10px;">
        {{-- Dark / Light Mode Toggle --}}
        <button type="button" class="nav-theme-btn" id="kapThemeToggle" aria-label="Toggle dark mode" title="Toggle Dark / Light Mode">
            <svg class="icon-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <svg class="icon-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
            </svg>
        </button>

        {{-- CTA --}}
        <a href="{{ route('landing.contact') }}" class="nav-cta">
            Hire Me
            <span class="nav-cta-arrow" aria-hidden="true">↗</span>
        </a>

        {{-- Hamburger --}}
        <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileDrawer">
            <span class="ham-line"></span>
            <span class="ham-line"></span>
            <span class="ham-line"></span>
        </button>
    </div>
</nav>

{{-- Mobile drawer --}}
<div class="nav-drawer" id="mobileDrawer" role="dialog" aria-label="Mobile navigation">
    <ul class="drawer-links" role="list">
        <li><a href="{{ route('landing.index') }}#fanSection">Works</a></li>
        <li><a href="{{ route('landing.index') }}#hangarSection">Discipline</a></li>
        <li><a href="{{ route('landing.portfolio') }}">Archive</a></li>
        <li><a href="{{ route('landing.about') }}">About</a></li>
        <li><a href="{{ route('landing.contact') }}">Contact</a></li>
    </ul>
    <div class="drawer-bottom" style="justify-content: flex-end;">
        <a href="{{ route('landing.contact') }}" class="nav-cta">
            Hire Me <span class="nav-cta-arrow">↗</span>
        </a>
    </div>
</div>

<script>
(function () {
    const nav       = document.getElementById('mainNav');
    const burger    = document.getElementById('hamburger');
    const drawer    = document.getElementById('mobileDrawer');
    const themeBtn  = document.getElementById('kapThemeToggle');
    let   menuOpen  = false;

    // Global Dark / Light Mode Controller (Synced with 3D Hero Desk Lamp + Persisted!)
    window.kapSetDarkMode = function (isDark, persist) {
        const dark = !!isDark;
        document.documentElement.classList.toggle('site-dark', dark);
        document.body.classList.toggle('site-dark', dark);
        document.body.classList.toggle('hero-night-active', dark);
        if (themeBtn) {
            themeBtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }
        if (persist !== false) {
            try { localStorage.setItem('kap_theme', dark ? 'dark' : 'light'); } catch (e) {}
        }
        window.dispatchEvent(new CustomEvent('kap:theme-change', { detail: { dark } }));
    };

    // Restore saved theme immediately
    try {
        if (localStorage.getItem('kap_theme') === 'dark') {
            window.kapSetDarkMode(true, false);
        }
    } catch (e) {}

    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const next = !document.body.classList.contains('site-dark');
            window.kapSetDarkMode(next, true);
        });
    }

    // Scroll shadow
    window.addEventListener('scroll', () => {
        nav.classList.toggle('scrolled', window.scrollY > 10);
    }, { passive: true });

    // Hamburger toggle
    burger.addEventListener('click', () => {
        menuOpen = !menuOpen;
        burger.classList.toggle('open', menuOpen);
        drawer.classList.toggle('open', menuOpen);
        burger.setAttribute('aria-expanded', menuOpen);
        document.body.style.overflow = menuOpen ? 'hidden' : '';
    });

    // Close drawer on outside click
    document.addEventListener('click', (e) => {
        if (menuOpen && !nav.contains(e.target) && !drawer.contains(e.target)) {
            menuOpen = false;
            burger.classList.remove('open');
            drawer.classList.remove('open');
            burger.setAttribute('aria-expanded', false);
            document.body.style.overflow = '';
        }
    });

    // Close drawer on resize to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900 && menuOpen) {
            menuOpen = false;
            burger.classList.remove('open');
            drawer.classList.remove('open');
            burger.setAttribute('aria-expanded', false);
            document.body.style.overflow = '';
        }
    });

    // Safe no-op for any legacy callers
    window.playSfx = function() {};
})();
</script>