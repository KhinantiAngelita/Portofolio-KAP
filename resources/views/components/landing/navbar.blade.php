{{-- resources/views/components/landing/navbar.blade.php --}}

<style>
    .nav-root {
        position: sticky;
        top: 0;
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 48px;
        height: 68px;
        background: rgba(254, 252, 255, 0.82);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(167, 139, 239, 0.12);
        transition: box-shadow 0.3s ease;
    }

    .nav-root.scrolled {
        box-shadow: 0 4px 40px rgba(167, 139, 239, 0.08);
    }

    /* Logo */
    .nav-logo {
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: 20px;
        letter-spacing: -1px;
        color: #1A1528;
        text-decoration: none;
        position: relative;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .nav-logo-grad {
        background: linear-gradient(90deg, #9B7FE8, #EE9BC3, #FFA870);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: logoGrad 5s ease infinite;
    }

    @keyframes logoGrad {
        0%, 100% { background-position: 0% 50%; }
        50%       { background-position: 100% 50%; }
    }

    .nav-logo-dot {
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: linear-gradient(135deg, #A78BEF, #F0A8C8);
        margin-left: 1px;
        animation: dotPulse 2.5s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes dotPulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50%       { transform: scale(1.7); opacity: 0.6; }
    }

    /* Nav links */
    .nav-links {
        display: flex;
        gap: 4px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .nav-links a {
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        font-weight: 500;
        color: #4A4060;
        padding: 8px 18px;
        border-radius: 100px;
        border: 1px solid transparent;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
        position: relative;
    }

    .nav-links a::after {
        content: '';
        position: absolute;
        bottom: 6px;
        left: 50%;
        transform: translateX(-50%) scaleX(0);
        width: 16px;
        height: 2px;
        border-radius: 4px;
        background: linear-gradient(90deg, #A78BEF, #F0A8C8);
        transition: transform 0.25s ease;
    }

    .nav-links a:hover,
    .nav-links a.active {
        background: rgba(167, 139, 239, 0.08);
        border-color: rgba(167, 139, 239, 0.2);
        color: #1A1528;
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
        transform: translateX(-50%) scaleX(1);
    }

    /* Availability badge */
    .nav-avail {
        display: flex;
        align-items: center;
        gap: 7px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 500;
        color: #5A7A50;
        background: rgba(90, 180, 100, 0.1);
        border: 1px solid rgba(90, 180, 100, 0.2);
        padding: 5px 14px 5px 10px;
        border-radius: 100px;
        cursor: default;
    }

    .nav-avail-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4CAF72;
        animation: availPulse 2s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes availPulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(76, 175, 114, 0.5); }
        50%       { box-shadow: 0 0 0 5px rgba(76, 175, 114, 0); }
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

    .drawer-links a:hover {
        background: rgba(167, 139, 239, 0.08);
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
        .nav-links, .nav-avail { display: none; }
        .nav-hamburger { display: flex; }
        .nav-drawer { display: block; }
    }

    @media (max-width: 480px) {
        .nav-cta { padding: 9px 18px; font-size: 12px; }
    }
</style>

<nav class="nav-root" id="mainNav" role="navigation" aria-label="Main navigation">

    {{-- Logo --}}
    <a href="{{ route('landing.index') }}" class="nav-logo" aria-label="Go to homepage">
        <span class="nav-logo-grad">crea</span>tive
        <span class="nav-logo-dot" aria-hidden="true"></span>
    </a>

    {{-- Desktop links --}}
    <ul class="nav-links" role="list">
        <li>
            <a href="{{ route('landing.index') }}" class="{{ request()->routeIs('landing.index') ? 'active' : '' }}">
                Work
            </a>
        </li>
        <li>
            <a href="{{ route('landing.about') }}" class="{{ request()->routeIs('landing.about') ? 'active' : '' }}">
                About
            </a>
        </li>
        <li>
            <a href="{{ route('landing.portfolio') }}" class="{{ request()->routeIs('landing.portfolio') ? 'active' : '' }}">
                Portfolio
            </a>
        </li>
        <li>
            <a href="{{ route('landing.contact') }}" class="{{ request()->routeIs('landing.contact') ? 'active' : '' }}">
                Contact
            </a>
        </li>
    </ul>

    {{-- Right side --}}
    <div style="display: flex; align-items: center; gap: 14px;">
        {{-- Availability badge --}}
        <div class="nav-avail" aria-label="Currently available for work">
            <span class="nav-avail-dot" aria-hidden="true"></span>
            Available
        </div>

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
        <li><a href="{{ route('landing.index') }}">Work</a></li>
        <li><a href="{{ route('landing.about') }}">About</a></li>
        <li><a href="{{ route('landing.portfolio') }}">Portfolio</a></li>
        <li><a href="{{ route('landing.contact') }}">Contact</a></li>
    </ul>
    <div class="drawer-bottom">
        <div class="nav-avail">
            <span class="nav-avail-dot"></span>
            Available for work
        </div>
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
    let   menuOpen  = false;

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
})();
</script>