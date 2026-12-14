{{-- resources/views/components/landing/craft-folder-3d.blade.php --}}
{{-- Full-Width Interactive 3D Swirl Carousel — 100% Hero-United Chunky Retro Blender-Clay Sculptures --}}
@php
    $craftItems = [];
    // Exact Hero Studio Palette Accents: Cobalt, Butter Yellow, Jade Green, Plush Orange
    $colorAccents = ['#2E67C8', '#F39A40', '#39A975', '#E85D5A', '#A888F5'];
    foreach ($categories as $idx => $cat) {
        $slug = $cat->slug;
        $projCount = $cat->published_portfolios_count ?? $cat->publishedPortfolios->count();

        $sculpture = 'folder';
        $shortWord = strtoupper($cat->name);
        if (str_contains($slug, 'web') || str_contains($slug, 'front')) {
            $sculpture = 'toolkit';
            $shortWord = 'WEB DEV';
        } elseif (str_contains($slug, 'ui') || str_contains($slug, 'ux')) {
            $sculpture = 'clipboard';
            $shortWord = 'UI / UX';
        } elseif (str_contains($slug, 'motion') || str_contains($slug, 'video')) {
            $sculpture = 'clapper';
            $shortWord = 'MOTION';
        } elseif (str_contains($slug, 'design') || str_contains($slug, 'graphic')) {
            $sculpture = 'folder';
            $shortWord = 'GRAPHIC';
        } else {
            $fallbacks = ['folder', 'toolkit', 'clipboard', 'clapper'];
            $sculpture = $fallbacks[$idx % count($fallbacks)];
        }

        $craftItems[] = [
            'index'     => $idx,
            'num'       => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
            'id'        => $cat->id,
            'slug'      => $slug,
            'name'      => $cat->name,
            'shortWord' => $shortWord,
            'count'     => (int) $projCount,
            'url'       => route('landing.portfolio', ['category' => $slug]),
            'sculpture' => $sculpture,
            'accent'    => $colorAccents[$idx % count($colorAccents)],
        ];
    }
    $firstItem = $craftItems[0] ?? null;
@endphp

<style>
    .craft-section {
        position: relative;
        min-height: 100svh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 92px 24px 16px;
        background-color: #EDF3FD;
        background-image:
            radial-gradient(rgba(46, 103, 200, 0.065) 1px, transparent 1px),
            linear-gradient(180deg, #F4F8FE 0%, #E8F0FC 52%, #F4F8FE 100%);
        background-size: 20px 20px, 100% 100%;
        overflow: hidden;
    }
    .craft-inner {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 1360px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .craft-head {
        text-align: center;
        max-width: 720px;
        margin: 0 auto;
    }
    .craft-title {
        font-family: 'Syne', sans-serif;
        font-size: clamp(28px, 3.3vw, 42px);
        font-weight: 800;
        letter-spacing: -1.6px;
        line-height: 1.06;
        color: #1C1829;
        margin-bottom: 6px;
    }
    .craft-title em {
        font-family: 'Instrument Serif', serif;
        font-style: italic;
        font-weight: 400;
        color: #2E67C8;
        background: none;
        padding: 0;
    }
    .craft-sub {
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        line-height: 1.45;
        color: #5C5470;
    }

    /* Full-Height Interactive 3D Swirl Stage */
    .craft-stage-wrap {
        position: relative;
        width: 100%;
        max-width: 1360px;
        height: clamp(500px, 75vh, 700px);
        margin: 0 auto;
        user-select: none;
        touch-action: pan-y;
    }
    /* Side neighbor depth is handled natively by 3D perspective & spotlight falloff — no rectangular overlay boxes! */
    .craft-dof-blur {
        display: none;
    }
    /* Soft Warm Studio Aura behind Active Centerpiece (Pre-Feathered Pure Gradient — Zero GPU Blur Cost!) */
    .craft-stage-aura {
        position: absolute;
        left: 50%;
        top: 52%;
        width: 520px;
        height: 520px;
        transform: translate3d(-50%, -50%, 0);
        border-radius: 50%;
        background: radial-gradient(circle, rgba(46, 103, 200, 0.14) 0%, rgba(255, 229, 102, 0.09) 38%, rgba(244, 248, 254, 0) 72%);
        pointer-events: none;
        z-index: 0;
        contain: layout paint;
        transition: background 0.55s ease;
    }
    .craft-3d-canvas {
        position: relative;
        z-index: 1;
        width: 100% !important;
        height: 100% !important;
        display: block;
    }

    /* Calm Swiss-Minimal Left / Right Swirl Arrow Controls */
    .craft-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(28, 24, 41, 0.15);
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(10px);
        box-shadow: 0 6px 18px rgba(28, 24, 41, 0.06);
        color: #1C1829;
        font-size: 20px;
        font-weight: 500;
        line-height: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 4;
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), background 0.18s ease, border-color 0.18s ease;
    }
    .craft-nav-btn:hover {
        transform: translateY(-50%) scale(1.06);
        background: #1C1829;
        color: #FFFFFF;
        border-color: #1C1829;
    }
    .craft-nav-prev { left: 16px; }
    .craft-nav-next { right: 16px; }

    /* Calm Floating Hover-Only Category Tag */
    .craft-hover-pill {
        position: absolute;
        left: 0;
        top: 0;
        z-index: 6;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 100px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(28, 24, 41, 0.12);
        box-shadow: 0 10px 26px rgba(28, 24, 41, 0.10);
        backdrop-filter: blur(12px);
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: -0.1px;
        color: #1C1829;
        white-space: nowrap;
        opacity: 0;
        transform: translate(-50%, -120%) scale(0.92);
        transition: opacity 0.18s ease, transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .craft-hover-pill.is-visible {
        opacity: 1;
        transform: translate(-50%, -135%) scale(1);
    }
    .craft-active-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2E67C8;
        flex-shrink: 0;
    }

    /* Swiss Editorial Layer: Giant Dynamic Backdrop Word + Corner Crop Marks + Thin Orbit Arc */
    .craft-backdrop-word {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -52%);
        z-index: 0;
        pointer-events: none;
        user-select: none;
        font-family: 'Syne', sans-serif;
        font-size: clamp(74px, 14.5vw, 200px);
        font-weight: 800;
        letter-spacing: -0.045em;
        line-height: 0.9;
        color: rgba(46, 103, 200, 0.072);
        white-space: nowrap;
        transition: opacity 0.34s cubic-bezier(0.22, 1, 0.36, 1), transform 0.48s cubic-bezier(0.22, 1, 0.36, 1), filter 0.34s ease;
    }
    .craft-backdrop-word.is-switching-next {
        opacity: 0;
        filter: blur(10px);
        transform: translate(calc(-50% - 64px), -52%) scale(0.95);
    }
    .craft-backdrop-word.is-switching-prev {
        opacity: 0;
        filter: blur(10px);
        transform: translate(calc(-50% + 64px), -52%) scale(0.95);
    }
    .craft-backdrop-word.is-entering-next {
        opacity: 0;
        filter: blur(8px);
        transform: translate(calc(-50% + 56px), -52%) scale(1.03);
        transition: none !important;
    }
    .craft-backdrop-word.is-entering-prev {
        opacity: 0;
        filter: blur(8px);
        transform: translate(calc(-50% - 56px), -52%) scale(1.03);
        transition: none !important;
    }
    .craft-orbit-svg {
        position: absolute;
        left: 50%;
        top: 56%;
        width: min(92%, 1080px);
        height: 220px;
        transform: translate(-50%, -50%);
        z-index: 0;
        pointer-events: none;
    }
    .craft-corner {
        position: absolute;
        z-index: 3;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: rgba(28, 24, 41, 0.48);
    }
    .craft-corner-plus {
        font-size: 13px;
        font-weight: 400;
        color: rgba(46, 103, 200, 0.55);
    }
    .craft-c-tl { top: 96px; left: 40px; }
    .craft-c-tr { top: 96px; right: 40px; }
    .craft-c-bl { bottom: 26px; left: 40px; }
    .craft-c-br { bottom: 26px; right: 40px; }

    /* Whisper-Quiet Bottom Index Ticks (01 · 02 · 03 · 04) */
    .craft-index-ticks {
        position: absolute;
        left: 50%;
        bottom: 22px;
        transform: translateX(-50%);
        z-index: 5;
        display: inline-flex;
        align-items: center;
        gap: 14px;
    }
    .craft-tick-btn {
        background: none;
        border: none;
        padding: 4px 2px;
        cursor: pointer;
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        color: rgba(28, 24, 41, 0.36);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .craft-tick-btn:hover {
        color: #1C1829;
    }
    .craft-tick-btn.is-active {
        color: #1C1829;
        transform: translateY(-1px) scale(1.06);
    }
    .craft-tick-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: transparent;
        transition: background 0.25s ease, transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    }
    .craft-tick-btn.is-active .craft-tick-dot {
        background: #2E67C8;
        transform: scale(1.3);
        box-shadow: 0 0 0 4px rgba(46, 103, 200, 0.16);
    }
    .craft-corner-pop {
        animation: craftCornerPop 0.36s cubic-bezier(0.22, 1, 0.36, 1);
    }
    @keyframes craftCornerPop {
        0%   { opacity: 0.25; transform: translateY(5px); }
        100% { opacity: 1;    transform: translateY(0); }
    }

    @media (max-width: 768px), (orientation: portrait) and (max-width: 1120px) {
        .craft-section { padding: 88px 18px 48px; min-height: auto; }
        .craft-stage-wrap { height: clamp(420px, 52vh, 620px); }
        .craft-corner { display: none; }
        .craft-nav-btn { width: 42px; height: 42px; font-size: 20px; }
        .craft-nav-prev { left: 10px; }
        .craft-nav-next { right: 10px; }
        .craft-backdrop-word { font-size: clamp(64px, 19vw, 180px); }
    }

    /* Cozy Midnight Dark Mode for Choose a Discipline */
    body.site-dark .craft-section {
        background-color: #121524 !important;
        background-image:
            radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
            linear-gradient(180deg, #121524 0%, #171C30 52%, #121524 100%) !important;
    }
    body.site-dark .craft-title { color: #F4F7FC; }
    body.site-dark .craft-sub { color: #9BA5BE; }
    body.site-dark .craft-backdrop-word { color: rgba(116, 185, 255, 0.08); }
    /* Dark-Mode Realistic Volumetric Overhead Gallery Spotlight Cone (Hidden in Light Mode!) */
    .craft-dark-spotlight {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
        z-index: 1;
        opacity: 0;
        transition: opacity 0.55s ease;
    }
    body.site-dark .craft-dark-spotlight {
        opacity: 1;
    }
    /* Pure Atmospheric Conical Lamp Beam — Zero Hard Emitter Line at Top! */
    .craft-spot-emitter { display: none; }
    /* Continuous Seamless Conical Lamp Beam (Pure GPU-Accelerated Pre-Feathered Gradients — Zero Heavy CSS Blur Passes!) */
    .craft-spot-wide {
        position: absolute;
        inset: 0;
        left: 50%;
        transform: translate3d(-50%, 0, 0);
        width: min(1440px, 100vw);
        height: 100%;
        background: conic-gradient(
            from 0deg at 50% -130px,
            rgba(255, 216, 150, 0) 0deg,
            rgba(255, 216, 150, 0) 136deg,
            rgba(255, 216, 150, 0.04) 148deg,
            rgba(255, 224, 162, 0.15) 164deg,
            rgba(255, 238, 188, 0.24) 180deg,
            rgba(255, 224, 162, 0.15) 196deg,
            rgba(255, 216, 150, 0.04) 212deg,
            rgba(255, 216, 150, 0) 224deg,
            rgba(255, 216, 150, 0) 360deg
        );
        mask-image: linear-gradient(180deg, rgba(0,0,0,1) 0%, rgba(0,0,0,0.88) 32%, rgba(0,0,0,0.58) 64%, rgba(0,0,0,0.16) 86%, rgba(0,0,0,0) 100%);
        -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 0%, rgba(0,0,0,0.88) 32%, rgba(0,0,0,0.58) 64%, rgba(0,0,0,0.16) 86%, rgba(0,0,0,0) 100%);
        contain: layout paint;
    }
    /* Inner Brighter Lamp-Bulb Core Cone matching the Exact Same Virtual Apex (50%, -130px) */
    .craft-spot-core {
        position: absolute;
        inset: 0;
        left: 50%;
        transform: translate3d(-50%, 0, 0);
        width: min(1120px, 96vw);
        height: 92%;
        background: conic-gradient(
            from 0deg at 50% -130px,
            rgba(255, 244, 206, 0) 0deg,
            rgba(255, 244, 206, 0) 152deg,
            rgba(255, 236, 178, 0.11) 166deg,
            rgba(255, 248, 220, 0.24) 180deg,
            rgba(255, 236, 178, 0.11) 194deg,
            rgba(255, 244, 206, 0) 208deg,
            rgba(255, 244, 206, 0) 360deg
        );
        mask-image: linear-gradient(180deg, rgba(0,0,0,1) 0%, rgba(0,0,0,0.74) 38%, rgba(0,0,0,0.26) 76%, rgba(0,0,0,0) 100%);
        -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 0%, rgba(0,0,0,0.74) 38%, rgba(0,0,0,0.26) 76%, rgba(0,0,0,0) 100%);
        contain: layout paint;
    }
    /* Warm Elliptical Floor Spill Pool where the Lamp Cone illuminates beneath the 3D Object */
    .craft-spot-floor {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translate3d(-50%, 0, 0);
        width: min(860px, 90vw);
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(ellipse at 50% 50%, rgba(255, 224, 148, 0.18) 0%, rgba(255, 204, 112, 0.07) 44%, rgba(18, 21, 36, 0) 74%);
        contain: layout paint;
    }

    body.site-dark .craft-stage-aura {
        width: 580px;
        height: 580px;
        opacity: 0.72 !important;
        background: radial-gradient(circle, rgba(255, 224, 126, 0.16) 0%, rgba(255, 198, 84, 0.06) 42%, rgba(18, 21, 36, 0) 74%) !important;
    }
    body.site-dark .craft-nav-btn {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.16);
        color: #F4F7FC;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.32);
    }
    body.site-dark .craft-nav-btn:hover {
        background: #F4F7FC;
        border-color: #F4F7FC;
        color: #141220;
    }
    body.site-dark .craft-hover-pill {
        background: rgba(24, 28, 46, 0.92);
        border-color: rgba(255, 255, 255, 0.16);
        color: #F4F7FC;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.42);
    }
</style>

<section class="craft-section" id="hangarSection" aria-label="Choose a discipline">
    {{-- Dark-Mode Realistic Overhead Volumetric Spotlight Cone from Top Section Divider --}}
    <div class="craft-dark-spotlight" aria-hidden="true">
        <div class="craft-spot-wide"></div>
        <div class="craft-spot-core"></div>
        <div class="craft-spot-emitter"></div>
        <div class="craft-spot-floor"></div>
    </div>

    <div class="craft-inner">
        <div class="craft-head">
            <h2 class="craft-title reveal-item" style="--delay: 0;">
                Choose a discipline
            </h2>
            <p class="craft-sub reveal-item" style="--delay: 1;">
                Drag to spin, click a piece to open its works.
            </p>
        </div>

        {{-- Full-Height Interactive 3D Swirl Carousel Stage --}}
        <div class="craft-stage-wrap reveal-item" id="craftFolderStage" style="--delay: 2;">
            <div class="craft-backdrop-word" id="craftBackdropWord" aria-hidden="true">{{ $firstItem['shortWord'] ?? 'STUDIO' }}</div>
            <div class="craft-stage-aura" id="craftStageAura" aria-hidden="true"></div>
            <button type="button" class="craft-nav-btn craft-nav-prev" id="craftPrevBtn" aria-label="Previous discipline">‹</button>
            <canvas class="craft-3d-canvas" id="craftFolderCanvas"></canvas>
            <div class="craft-dof-blur craft-dof-left" aria-hidden="true"></div>
            <div class="craft-dof-blur craft-dof-right" aria-hidden="true"></div>
            <div class="craft-hover-pill" id="craftHoverPill" aria-hidden="true">
                <span class="craft-active-dot" id="craftActiveDot"></span>
                <span id="craftOpenLabel">{{ $firstItem['name'] ?? '' }}</span>
                <span id="craftHoverArrow">↗</span>
            </div>
            <button type="button" class="craft-nav-btn craft-nav-next" id="craftNextBtn" aria-label="Next discipline">›</button>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const stage   = document.getElementById('craftFolderStage');
    const section = document.getElementById('hangarSection');
    const headEl  = section ? section.querySelector('.craft-head') : null;
    const canvas  = document.getElementById('craftFolderCanvas');
    const prevBtn = document.getElementById('craftPrevBtn');
    const nextBtn = document.getElementById('craftNextBtn');
    if (!stage || !canvas || typeof THREE === 'undefined') return;

    // Defer heavy WebGL + 4-sculpture texture build until AFTER the Splash Screen finishes (zero splash stutter, zero quality loss!)
    let craftBooted = false;
    function bootCraft3D() {
        if (craftBooted) return;
        craftBooted = true;
        initCraft3D();
    }
    if (window.__kapSplashActive) {
        window.addEventListener('kap:splash-done', () => {
            if ('requestIdleCallback' in window) requestIdleCallback(bootCraft3D, { timeout: 600 });
            else setTimeout(bootCraft3D, 180);
        }, { once: true });
        if ('IntersectionObserver' in window) {
            const bootIo = new IntersectionObserver((entries) => {
                if (entries[0]?.isIntersecting) { bootIo.disconnect(); bootCraft3D(); }
            }, { rootMargin: '420px 0px' });
            bootIo.observe(section || stage);
        }
        setTimeout(bootCraft3D, 7800);
    } else {
        bootCraft3D();
    }

    function initCraft3D() {

    const ITEMS_DATA = @json($craftItems);
    const N = ITEMS_DATA.length;
    if (!N) return;

    const hoverPill    = document.getElementById('craftHoverPill');
    const openLabel    = document.getElementById('craftOpenLabel');
    const hoverArrow   = document.getElementById('craftHoverArrow');
    const activeDot    = document.getElementById('craftActiveDot');
    const auraEl       = document.getElementById('craftStageAura');
    const backdropWord = document.getElementById('craftBackdropWord');
    const cornerIndex  = document.getElementById('craftCornerIndex');
    const cornerCount  = document.getElementById('craftCornerCount');
    const tickBtns     = Array.from(document.querySelectorAll('#craftIndexTicks .craft-tick-btn'));

    // Zero-Layout-Thrash Cached Metrics for Hero <-> Craft Bidirectional Scroll Choreography!
    const heroEl   = document.getElementById('heroCollageStage');
    let heroMistEl = null;
    if (heroEl) {
        heroMistEl = document.createElement('div');
        heroMistEl.setAttribute('aria-hidden', 'true');
        heroMistEl.style.cssText = 'position:absolute;inset:0;pointer-events:none;z-index:4;background:linear-gradient(180deg, rgba(244,248,254,0.45) 0%, #F4F8FE 100%);opacity:0;will-change:opacity;';
        heroEl.appendChild(heroMistEl);
    }
    if (headEl) headEl.style.willChange = 'transform, opacity';

    let smHeroExit = 0;
    let smEnter    = 0;
    let cachedHeroTop = 0, cachedHeroH = 800, cachedSecTop = 800, cachedSecH = 800, cachedVh = 800;
    function measureScrollMetrics() {
        const sy = window.scrollY || window.pageYOffset || 0;
        cachedVh = window.innerHeight || 800;
        if (heroEl) {
            const hr = heroEl.getBoundingClientRect();
            cachedHeroTop = hr.top + sy;
            cachedHeroH   = hr.height || cachedVh;
        }
        if (section) {
            const sr = section.getBoundingClientRect();
            cachedSecTop = sr.top + sy;
            cachedSecH   = sr.height || cachedVh;
        }
    }
    measureScrollMetrics();
    window.addEventListener('resize', measureScrollMetrics, { passive: true });
    window.addEventListener('load', measureScrollMetrics, { passive: true });

    // Pure O(1) Scroll Math (Zero getBoundingClientRect inside RAF!) + Bidirectional Top & Bottom Entry!
    function updateHeroCraftScrollTargets() {
        const sy = window.scrollY || window.pageYOffset || 0;
        const heroTopNow = cachedHeroTop - sy;
        const targetHeroExit = Math.max(0, Math.min(1, -heroTopNow / (cachedHeroH * 0.85)));

        const secTopNow = cachedSecTop - sy;
        const secBotNow = secTopNow + cachedSecH;
        const fromBelow = Math.max(0, Math.min(1, (cachedVh * 0.96 - secTopNow) / (cachedVh * 0.78)));
        const fromAbove = Math.max(0, Math.min(1, (secBotNow - cachedVh * 0.06) / (cachedVh * 0.72)));
        const targetEnter = Math.min(fromBelow, fromAbove);
        return { targetHeroExit, targetEnter };
    }

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
    } catch (e) {
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 4);
    function crispTex(canvas) {
        const tex = new THREE.CanvasTexture(canvas);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.anisotropy = maxAniso;
        return tex;
    }

    const scene = new THREE.Scene();

    // Blender-Cycles 3-Softbox Studio HDRI (Crisp Specular Reflections + Rich Shadow Contrast!)
    {
        const pmrem = new THREE.PMREMGenerator(renderer);
        const envScene = new THREE.Scene();
        envScene.background = new THREE.Color(0x262238);
        const sunBox = new THREE.Mesh(new THREE.PlaneGeometry(18, 12), new THREE.MeshBasicMaterial({ color: 0xFFF5DF, side: THREE.DoubleSide }));
        sunBox.position.set(-10, 9, 8); sunBox.lookAt(0, 0, 0); envScene.add(sunBox);
        const topSoft = new THREE.Mesh(new THREE.PlaneGeometry(14, 14), new THREE.MeshBasicMaterial({ color: 0xEEF4FF, side: THREE.DoubleSide }));
        topSoft.position.set(0, 13, 2); topSoft.lookAt(0, 0, 0); envScene.add(topSoft);
        const skyBox = new THREE.Mesh(new THREE.PlaneGeometry(14, 14), new THREE.MeshBasicMaterial({ color: 0xA8C8FF, side: THREE.DoubleSide }));
        skyBox.position.set(11, 5, -6); skyBox.lookAt(0, 0, 0); envScene.add(skyBox);
        scene.environment = pmrem.fromScene(envScene, 0.032).texture;
        pmrem.dispose();
    }

    const camera = new THREE.PerspectiveCamera(31, 1, 0.1, 65);
    camera.position.set(0, 2.45, 13.6);
    camera.lookAt(0, -0.14, 0.4);

    // Sculpted Blender-Cycles 3-Point Studio Lighting (Rich Depth & Dimensionality!)
    const hemiLight = new THREE.HemisphereLight(0xFFFDF8, 0x7A74A8, 0.36);
    scene.add(hemiLight);

    const keyLight = new THREE.DirectionalLight(0xFFF0D4, 2.25);
    keyLight.position.set(-5.6, 9.8, 7.8);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(2048, 2048);
    keyLight.shadow.camera.near = 1.0;
    keyLight.shadow.camera.far = 28.0;
    keyLight.shadow.camera.left = -7.8;
    keyLight.shadow.camera.right = 7.8;
    keyLight.shadow.camera.top = 5.0;
    keyLight.shadow.camera.bottom = -4.2;
    keyLight.shadow.bias = -0.0002;
    keyLight.shadow.normalBias = 0.012;
    keyLight.shadow.radius = 3.2;
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xB4D2FF, 1.15);
    rimLight.position.set(7.8, 5.4, -5.8);
    scene.add(rimLight);

    const fillLight = new THREE.DirectionalLight(0xE8E2FA, 0.28);
    fillLight.position.set(5.0, 1.6, 6.4);
    scene.add(fillLight);

    // Real Overhead Warm Studio SpotLight (Front-Angled Gallery Cone Illuminating Front & Top of Active Center Sculpture!)
    const darkOverheadSpot = new THREE.SpotLight(0xFFE4AA, 0, 26, Math.PI / 4.6, 0.82, 0.35);
    darkOverheadSpot.position.set(0.0, 8.8, 6.6);
    darkOverheadSpot.target.position.set(0.0, 0.15, 0.2);
    scene.add(darkOverheadSpot);
    scene.add(darkOverheadSpot.target);

    // Real Ground Shadow Receiver — Positioned safely beneath front-tilted keyboard, mouse & props (Zero clipped shadows!)
    const shadowMat = new THREE.ShadowMaterial({ opacity: 0.19, color: 0x262044 });
    const floorShadow = new THREE.Mesh(
        new THREE.PlaneGeometry(30, 18),
        shadowMat
    );
    floorShadow.rotation.x = -Math.PI / 2;
    floorShadow.position.set(0, -1.52, 0);
    floorShadow.receiveShadow = true;
    scene.add(floorShadow);

    // Sync 3D Carousel Lighting, HDRI Reflections, Shadow Direction & Per-Object Glow with Global Dark Mode!
    let isDarkCraft       = document.body.classList.contains('site-dark');
    let baseKeyIntensity  = 2.25;
    let baseSpotIntensity = 0;
    const aoMaterials     = [];
    function applyCraftTheme(isDark) {
        isDarkCraft = !!isDark;
        if ('environmentIntensity' in scene) {
            scene.environmentIntensity = isDarkCraft ? 0.48 : 0.95;
        }
        aoMaterials.forEach((m) => { m.opacity = isDarkCraft ? 0.78 : 0.85; });
        if (isDarkCraft) {
            renderer.toneMappingExposure = 0.96;
            hemiLight.color.setHex(0x92ACEE);
            hemiLight.groundColor.setHex(0x161D36);
            hemiLight.intensity = 0.34;
            // Front-overhead angled key light so front faces (folder, KAP. plate, artboards, CRT) glow warmly with crisp dimensional shadows behind!
            keyLight.color.setHex(0xFFE6B5);
            baseKeyIntensity = 1.45;
            keyLight.intensity = baseKeyIntensity;
            keyLight.position.set(-1.6, 10.2, 6.2);
            keyLight.shadow.radius = 4.2;
            rimLight.color.setHex(0x76A8FF);
            rimLight.intensity = 1.55;
            fillLight.color.setHex(0x627AC4);
            fillLight.intensity = 0.42;
            baseSpotIntensity = 3.8;
            darkOverheadSpot.intensity = baseSpotIntensity;
            shadowMat.color.setHex(0x050814);
            shadowMat.opacity = 0.34;
        } else {
            renderer.toneMappingExposure = 1.00;
            hemiLight.color.setHex(0xFFFDF8);
            hemiLight.groundColor.setHex(0x7A74A8);
            hemiLight.intensity = 0.36;
            keyLight.color.setHex(0xFFF0D4);
            baseKeyIntensity = 2.25;
            keyLight.intensity = baseKeyIntensity;
            keyLight.position.set(-5.6, 9.8, 7.8);
            keyLight.shadow.radius = 3.2;
            rimLight.color.setHex(0xB4D2FF);
            rimLight.intensity = 1.15;
            fillLight.color.setHex(0xE8E2FA);
            fillLight.intensity = 0.28;
            baseSpotIntensity = 0;
            darkOverheadSpot.intensity = 0;
            shadowMat.color.setHex(0x262044);
            shadowMat.opacity = 0.19;
        }
    }
    applyCraftTheme(document.body.classList.contains('site-dark'));
    window.addEventListener('kap:theme-change', function (e) {
        applyCraftTheme(!!(e.detail && e.detail.dark));
    });

    // Hero Matte-Clay Micro-Grain & Paper Fiber Bump Textures
    function makeGrain(scale, contrast) {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        const img = ctx.createImageData(256, 256);
        for (let i = 0; i < img.data.length; i += 4) {
            const v = Math.max(0, Math.min(255, 128 + (Math.random() - 0.5) * contrast));
            img.data[i] = img.data[i + 1] = img.data[i + 2] = v; img.data[i + 3] = 255;
        }
        ctx.putImageData(img, 0, 0);
        const tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(scale, scale);
        return tex;
    }
    const clayBump  = makeGrain(6, 36);
    const paperBump = makeGrain(8, 22);

    // Shared Hero-Universe Blender-Clay Materials
    const creamMat  = new THREE.MeshPhysicalMaterial({ color: 0xEFE6D5, roughness: 0.44, clearcoat: 0.16, bumpMap: clayBump, bumpScale: 0.008 });
    const creamDark = new THREE.MeshStandardMaterial({ color: 0xD7CCB8, roughness: 0.56 });
    const cobaltMat = new THREE.MeshPhysicalMaterial({ color: 0x2E67C8, roughness: 0.44, clearcoat: 0.20, bumpMap: clayBump, bumpScale: 0.01 });
    const jadeMat   = new THREE.MeshPhysicalMaterial({ color: 0x39A975, roughness: 0.44, clearcoat: 0.22, bumpMap: clayBump, bumpScale: 0.009 });
    const oakMat    = new THREE.MeshPhysicalMaterial({ color: 0xD8B084, roughness: 0.52, clearcoat: 0.14, bumpMap: clayBump, bumpScale: 0.01 });
    const brassMat  = new THREE.MeshStandardMaterial({ color: 0xEAC46A, metalness: 0.90, roughness: 0.20 });
    const inkMat    = new THREE.MeshStandardMaterial({ color: 0x1E1A2B, roughness: 0.42 });
    const chromeMat = new THREE.MeshStandardMaterial({ color: 0xD2DAE6, metalness: 0.88, roughness: 0.20 });

    // =========================================================================
    // REALISTIC CYLINDRICAL ILLUSTRATED WASHI TAPE BUILDER (Matches Reference Photos!)
    // Flat-Edged Hollow Cylinder + Concentric Wound-Paper Side Rings + Kraft Core + Cute Print + Optional Peeled Tail!
    // =========================================================================
    function makeWashiPrintTex(style, repeatX) {
        const c = document.createElement('canvas'); c.width = 768; c.height = 192;
        const ctx = c.getContext('2d');
        if (style === 'moon') {
            ctx.fillStyle = '#4B7BD6'; ctx.fillRect(0, 0, 768, 192);
            for (let i = 0; i < 6; i++) {
                const cx = 64 + i * 128;
                // Crescent Moon
                ctx.fillStyle = '#FFE566';
                ctx.beginPath(); ctx.arc(cx, 96, 36, 0.3, Math.PI * 1.85); ctx.fill();
                ctx.fillStyle = '#4B7BD6';
                ctx.beginPath(); ctx.arc(cx + 15, 86, 30, 0, Math.PI * 2); ctx.fill();
                // Sparkle Stars & Dots
                ctx.fillStyle = '#FFF7D1';
                ctx.beginPath(); ctx.arc(cx + 50, 56, 8, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(cx + 38, 140, 5, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#A8D0FF';
                ctx.beginPath(); ctx.arc(cx - 42, 138, 6, 0, Math.PI * 2); ctx.fill();
            }
        } else if (style === 'gingham') {
            ctx.fillStyle = '#FFF5DF'; ctx.fillRect(0, 0, 768, 192);
            ctx.fillStyle = 'rgba(255, 196, 92, 0.48)';
            for (let x = 0; x < 768; x += 32) ctx.fillRect(x, 0, 16, 192);
            for (let y = 0; y < 192; y += 32) ctx.fillRect(0, y, 768, 16);
            for (let i = 0; i < 6; i++) {
                const cx = 64 + i * 128;
                // Cute Coral Flower Blossom
                ctx.fillStyle = '#FF6B5B';
                for (let p = 0; p < 5; p++) {
                    const a = (p * Math.PI * 2) / 5;
                    ctx.beginPath(); ctx.arc(cx + Math.cos(a) * 18, 96 + Math.sin(a) * 18, 13, 0, Math.PI * 2); ctx.fill();
                }
                ctx.fillStyle = '#FFE566'; ctx.beginPath(); ctx.arc(cx, 96, 11, 0, Math.PI * 2); ctx.fill();
                // Little Mint Leaf
                ctx.fillStyle = '#39A975'; ctx.beginPath(); ctx.ellipse(cx + 52, 130, 14, 7, -0.5, 0, Math.PI * 2); ctx.fill();
            }
        } else if (style === 'smiles') {
            ctx.fillStyle = '#FFC6A8'; ctx.fillRect(0, 0, 768, 192);
            for (let i = 0; i < 6; i++) {
                const cx = 64 + i * 128;
                ctx.fillStyle = '#FFF9F2'; ctx.beginPath(); ctx.arc(cx, 96, 44, 0, Math.PI * 2); ctx.fill();
                ctx.strokeStyle = '#2E67C8'; ctx.lineWidth = 5; ctx.stroke();
                ctx.fillStyle = '#2E67C8';
                ctx.beginPath(); ctx.arc(cx - 14, 86, 5, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(cx + 14, 86, 5, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(cx, 98, 18, 0.2, Math.PI - 0.2); ctx.stroke();
            }
        } else {
            ctx.fillStyle = '#7ED6C4'; ctx.fillRect(0, 0, 768, 192);
            ctx.strokeStyle = 'rgba(255,255,255,0.45)'; ctx.lineWidth = 4;
            for (let gx = 0; gx < 768; gx += 48) { ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, 192); ctx.stroke(); }
            for (let gy = 0; gy < 192; gy += 48) { ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(768, gy); ctx.stroke(); }
            for (let i = 0; i < 4; i++) {
                const cx = 96 + i * 192;
                ctx.fillStyle = '#FAF8F4'; ctx.beginPath(); ctx.roundRect(cx - 56, 48, 112, 96, 16); ctx.fill();
                ctx.fillStyle = '#1C1829'; ctx.font = '800 32px "Syne", sans-serif'; ctx.textAlign = 'center'; ctx.fillText('KAP.', cx, 108);
            }
        }
        // Subtle matte rice-paper fiber micro-texture
        for (let n = 0; n < 1800; n++) {
            ctx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.10)' : 'rgba(28,24,41,0.04)';
            ctx.fillRect(Math.random() * 768, Math.random() * 192, 2, 2);
        }
        const tex = crispTex(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(repeatX || 1.5, 1);
        return tex;
    }

    function makeWashiSideRingTex(tintHex) {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = tintHex; ctx.fillRect(0, 0, 256, 256);
        // Concentric wound paper layers (visible on flat top/bottom edges of real washi tape!)
        for (let r = 82; r <= 126; r += 3.2) {
            ctx.strokeStyle = (Math.floor(r) % 2 === 0) ? 'rgba(255,255,255,0.34)' : 'rgba(42,32,22,0.16)';
            ctx.lineWidth = 1.4;
            ctx.beginPath(); ctx.arc(128, 128, r, 0, Math.PI * 2); ctx.stroke();
        }
        // Distinct Off-White Kraft Cardboard Inner Tube Core Ring
        ctx.strokeStyle = '#EFE6D5'; ctx.lineWidth = 14;
        ctx.beginPath(); ctx.arc(128, 128, 76, 0, Math.PI * 2); ctx.stroke();
        ctx.strokeStyle = 'rgba(92,72,48,0.30)'; ctx.lineWidth = 2;
        ctx.beginPath(); ctx.arc(128, 128, 83, 0, Math.PI * 2); ctx.stroke();
        ctx.beginPath(); ctx.arc(128, 128, 69, 0, Math.PI * 2); ctx.stroke();
        return crispTex(c);
    }

    function buildRealWashiRoll(opts) {
        const outerR = opts.outerR || 0.34;
        const coreR  = opts.coreR  || 0.20;
        const width  = opts.width  || 0.24;
        const style  = opts.style  || 'moon';
        const tint   = opts.tint   || '#A8C4F0';
        const g = new THREE.Group();

        const printTex = makeWashiPrintTex(style, 1.4);
        const sideTex  = makeWashiSideRingTex(tint);

        // 1. Crisp Cylindrical Outer Illustrated Tape Wrap (Flat-Sided Real Roll — ZERO Donut/Torus!)
        const outerWrap = new THREE.Mesh(
            new THREE.CylinderGeometry(outerR, outerR, width, 48, 1, true),
            new THREE.MeshPhysicalMaterial({ map: printTex, roughness: 0.68, clearcoat: 0.04, bumpMap: paperBump, bumpScale: 0.006, shadowSide: THREE.DoubleSide })
        );
        g.add(outerWrap);

        // 2. Flat Top & Bottom Concentric Paper-Layer Annular Faces
        const ringGeo = new THREE.RingGeometry(coreR, outerR, 48);
        const rPos = ringGeo.attributes.position;
        const rUv  = ringGeo.attributes.uv;
        for (let i = 0; i < rPos.count; i++) {
            const rx = rPos.getX(i), ry = rPos.getY(i);
            rUv.setXY(i, (rx / (outerR * 2)) + 0.5, (ry / (outerR * 2)) + 0.5);
        }
        const sideMat = new THREE.MeshStandardMaterial({ map: sideTex, roughness: 0.78, side: THREE.DoubleSide });
        const topRing = new THREE.Mesh(ringGeo, sideMat);
        topRing.rotation.x = -Math.PI / 2; topRing.position.y = width / 2; g.add(topRing);
        const botRing = new THREE.Mesh(ringGeo, sideMat);
        botRing.rotation.x = Math.PI / 2; botRing.position.y = -width / 2; g.add(botRing);

        // 3. Inner Hollow Matte Kraft Cardboard Tube Wall
        const innerCore = new THREE.Mesh(
            new THREE.CylinderGeometry(coreR, coreR, width, 44, 1, true),
            new THREE.MeshStandardMaterial({ color: 0xE6DCCA, roughness: 0.86, side: THREE.BackSide })
        );
        g.add(innerCore);

        // 4. Optional Unrolled Flat Illustrated Tape Tail peeling tangentially off the roll!
        if (opts.tailLen) {
            const tailTex = makeWashiPrintTex(style, Math.max(0.8, opts.tailLen / (outerR * 3.0)));
            const tail = new THREE.Mesh(
                new THREE.BoxGeometry(opts.tailLen, width * 0.99, 0.008),
                new THREE.MeshPhysicalMaterial({ map: tailTex, roughness: 0.66, clearcoat: 0.04, bumpMap: paperBump, bumpScale: 0.004 })
            );
            tail.position.set(opts.tailLen / 2, 0, outerR - 0.004);
            g.add(tail);
        }
        return g;
    }

    function roundedRectShape(w, h, r, centeredY) {
        const s = new THREE.Shape();
        const x = -w / 2, y = centeredY ? -h / 2 : 0;
        s.moveTo(x + r, y); s.lineTo(x + w - r, y);
        s.quadraticCurveTo(x + w, y, x + w, y + r);
        s.lineTo(x + w, y + h - r);
        s.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
        s.lineTo(x + r, y + h);
        s.quadraticCurveTo(x, y + h, x, y + h - r);
        s.lineTo(x, y + r);
        s.quadraticCurveTo(x, y, x + r, y);
        return s;
    }

    function makeCurvedCard(w, h, t, curlSign, curlAmp, bottomPivot) {
        const geo = new THREE.BoxGeometry(w, h, t, 24, 20, 1);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            const px = pos.getX(i), py = pos.getY(i), pz = pos.getZ(i);
            const ny = (py + h / 2) / h;
            const nx = px / (w / 2);
            pos.setZ(i, pz + Math.pow(ny, 2.05) * curlAmp * curlSign + Math.sin(nx * 1.4) * 0.055 * ny);
        }
        geo.computeVertexNormals();
        if (bottomPivot) geo.translate(0, h / 2, 0);
        return geo;
    }

    // Soft Grounded Contact AO Shadow Helper (Anchors every 3D sculpture cleanly to the studio floor!)
    const contactAoTex = (() => {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        const g = ctx.createRadialGradient(128, 128, 10, 128, 128, 122);
        g.addColorStop(0.0, 'rgba(18, 16, 36, 0.34)');
        g.addColorStop(0.45, 'rgba(18, 16, 36, 0.14)');
        g.addColorStop(1.0, 'rgba(18, 16, 36, 0.0)');
        ctx.fillStyle = g; ctx.fillRect(0, 0, 256, 256);
        const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
        return t;
    })();
    function addCraftAO(parent, x, y, z, w, d) {
        const aoMat = new THREE.MeshBasicMaterial({ map: contactAoTex, transparent: true, depthWrite: false, opacity: isDarkCraft ? 0.78 : 0.85 });
        aoMaterials.push(aoMat);
        const m = new THREE.Mesh(
            new THREE.PlaneGeometry(w, d).rotateX(-Math.PI / 2),
            aoMat
        );
        m.position.set(x, y, z);
        m.userData.isAO = true;
        m.raycast = () => {};
        parent.add(m);
    }

    function enableShadows(obj) {
        obj.traverse((c) => {
            if (c.isMesh && !c.userData.isAO) {
                c.castShadow = !c.userData.noCastShadow;
                c.receiveShadow = true;
            }
        });
    }

    // Snappy Elastic Pop-Out Spring Curve (0 -> 1.18 crisp overshoot -> 1.00 settled) for Staggered 3D Showcase Reveals!
    function elasticPop(selTime, delay) {
        const e = Math.max(0, selTime - (delay || 0));
        if (e <= 0) return 0;
        return 1 - Math.exp(-e * 6.2) * Math.cos(e * 9.6);
    }

    // =========================================================================
    // 1. WEB FRONT-END: HERO+ RETRO CRT WORKSTATION + SCULPTED KEYBOARD + MOUSE + COILED CABLE!
    // =========================================================================
    function buildToolkitSculpture(item) {
        const root = new THREE.Group();
        const body = new THREE.Group();
        body.position.set(0, -1.26, 0);
        root.add(body);
        addCraftAO(body, 0.05, 0.008, 0.55, 4.4, 3.6);

        // 4 Sleek Low-Profile Dark Rubber Feet under CPU Base
        [[-1.08, -0.60], [1.08, -0.60], [-1.08, 0.60], [1.08, 0.60]].forEach(([fx, fz]) => {
            const foot = new THREE.Mesh(new THREE.CylinderGeometry(0.10, 0.115, 0.06, 18), inkMat);
            foot.position.set(fx, 0.03, fz); body.add(foot);
        });

        // Precision-Molded Retro Desktop CPU Unit (Crisp Industrial Chamfers + Recessed Front Faceplate!)
        const cpuBox = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.68, 0.54, 0.08, false), {
                depth: 1.62, bevelEnabled: true, bevelThickness: 0.034, bevelSize: 0.032, bevelSegments: 5
            }),
            creamMat
        );
        cpuBox.position.set(0, 0.06, -0.81);
        body.add(cpuBox);
        // Subtle Recessed Front Bezel Groove Framing the CPU Face
        const cpuFaceTrim = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.54, 0.42, 0.04, true), { depth: 0.016, bevelEnabled: true, bevelThickness: 0.006, bevelSize: 0.006, bevelSegments: 3 }),
            creamDark
        );
        cpuFaceTrim.position.set(0, 0.33, 0.838); body.add(cpuFaceTrim);

        // Recessed 3.5" Floppy Drive Bay + Curved Finger-Notch + Slot + Eject Button
        const floppyBay = new THREE.Mesh(new THREE.BoxGeometry(0.96, 0.20, 0.024), creamMat);
        floppyBay.position.set(0.62, 0.34, 0.860); body.add(floppyBay);
        const floppySlot = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.036, 0.024), inkMat);
        floppySlot.position.set(0.62, 0.365, 0.874); body.add(floppySlot);
        const floppyNotch = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.055, 0.026, 16).rotateX(Math.PI / 2), inkMat);
        floppyNotch.position.set(0.62, 0.345, 0.873); body.add(floppyNotch);
        const ejectBtn = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.044, 0.028), new THREE.MeshStandardMaterial({ color: 0xC8BFA9, roughness: 0.45 }));
        ejectBtn.position.set(0.92, 0.285, 0.876); body.add(ejectBtn);

        // Crisp Horizontal Cooling Vent Louvers on Left Front of CPU
        for (let v = 0; v < 5; v++) {
            const vent = new THREE.Mesh(new THREE.BoxGeometry(0.66, 0.018, 0.022), inkMat);
            vent.position.set(-0.78, 0.22 + v * 0.054, 0.864); body.add(vent);
        }
        // Chrome-Bezel Emerald Power LED + Recessed Coral Power Rocker Switch
        const ledRing = new THREE.Mesh(new THREE.TorusGeometry(0.044, 0.010, 10, 18), chromeMat);
        ledRing.position.set(-0.22, 0.34, 0.868); body.add(ledRing);
        const ledDot = new THREE.Mesh(new THREE.SphereGeometry(0.036, 14, 14), new THREE.MeshStandardMaterial({ color: 0x4CF2A1, emissive: 0x2EE68E, emissiveIntensity: 1.4, roughness: 0.2 }));
        ledDot.position.set(-0.22, 0.34, 0.868); body.add(ledDot);
        const pwrBtn = new THREE.Mesh(new THREE.BoxGeometry(0.15, 0.13, 0.032), new THREE.MeshPhysicalMaterial({ color: 0xFF6B6B, roughness: 0.28, clearcoat: 0.52 }));
        pwrBtn.position.set(-0.02, 0.34, 0.868); body.add(pwrBtn);

        // Tiered Swivel-Tilt Pedestal Base + Neck Collar
        const standCollar = new THREE.Mesh(new THREE.CylinderGeometry(0.64, 0.72, 0.08, 32), creamDark);
        standCollar.position.set(0, 0.64, -0.04); body.add(standCollar);
        const stand = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.58, 0.18, 32), creamDark);
        stand.position.set(0, 0.75, -0.04); body.add(stand);

        // Precision Industrial Retro CRT Housing (Crisp Chamfers + Two-Piece Mold Seam + Tapered CRT Rear Tube!)
        const crtShell = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.46, 1.92, 0.16, false), {
                depth: 1.18, bevelEnabled: true, bevelThickness: 0.048, bevelSize: 0.046, bevelSegments: 6
            }),
            creamMat
        );
        crtShell.position.set(0, 0.82, -0.58);
        body.add(crtShell);
        // Subtle Two-Piece Mold Parting Seam hugging the exact Rounded CRT Contour (Zero Poking Square Corners!)
        const crtSeam = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.47, 1.93, 0.16, false), { depth: 0.016, bevelEnabled: true, bevelThickness: 0.004, bevelSize: 0.004, bevelSegments: 3 }),
            creamDark
        );
        crtSeam.position.set(0, 0.815, -0.14); body.add(crtSeam);

        // Tapered CRT Rear Neck Housing + Rear Cooling Grille Box
        const crtRear = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(1.64, 1.26, 0.14, false), {
                depth: 0.54, bevelEnabled: true, bevelThickness: 0.045, bevelSize: 0.045, bevelSegments: 5
            }),
            creamDark
        );
        crtRear.position.set(0, 1.14, -1.08);
        body.add(crtRear);

        // Crisp Side Cooling Vent Louvers on Both CRT Sides
        [-1.278, 1.278].forEach((sx) => {
            for (let v = 0; v < 6; v++) {
                const slot = new THREE.Mesh(new THREE.BoxGeometry(0.020, 0.032, 0.72), inkMat);
                slot.position.set(sx, 1.44 + v * 0.105, -0.02); body.add(slot);
            }
        });

        // Sculpted Recessed CRT Screen Hood Frame (Outer Chamfered Cream Lip + Deep Stepped Dark Inner Bezel!)
        const crtHood = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.14, 1.56, 0.14, true), { depth: 0.04, bevelEnabled: true, bevelThickness: 0.018, bevelSize: 0.016, bevelSegments: 4 }),
            creamDark
        );
        crtHood.position.set(0, 1.84, 0.618);
        body.add(crtHood);

        const bezel = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.02, 1.45, 0.11, true), { depth: 0.036, bevelEnabled: true, bevelThickness: 0.014, bevelSize: 0.014, bevelSegments: 4 }),
            new THREE.MeshPhysicalMaterial({ color: 0x1D1A2B, roughness: 0.28, clearcoat: 0.42 })
        );
        bezel.position.set(0, 1.84, 0.648);
        body.add(bezel);

        // Authentic Classic Retro OS Desktop + Mini Browser (`kap.studio`) + Real Overlapping `zsh` Terminal (Zero AI Clichés!)
        const cSc = document.createElement('canvas'); cSc.width = 768; cSc.height = 540;
        const ctx = cSc.getContext('2d');

        // 1. Subtle Dithered Retro OS Periwinkle Desktop Wallpaper (Harmonizes 100% with Hero CRT & Contact Window!)
        ctx.fillStyle = '#DCE4F2'; ctx.fillRect(0, 0, 768, 540);
        ctx.fillStyle = 'rgba(46, 103, 200, 0.11)';
        for (let dy = 48; dy < 540; dy += 10) {
            for (let dx = (dy % 20 === 0 ? 4 : 9); dx < 768; dx += 10) {
                ctx.fillRect(dx, dy, 2, 2);
            }
        }

        // 2. Classic Retro OS Top Menu Bar (`Kap.  File  Edit  View  Build` + Clock)
        ctx.fillStyle = '#F7F5F0'; ctx.fillRect(0, 0, 768, 40);
        ctx.fillStyle = '#1C1829'; ctx.fillRect(0, 38, 768, 3);
        ctx.fillStyle = '#1C1829'; ctx.font = '800 20px "Syne", sans-serif'; ctx.fillText('Kap.', 18, 27);
        ctx.font = '600 16px "DM Sans", sans-serif';
        ctx.fillText('File', 102, 26); ctx.fillText('Edit', 152, 26); ctx.fillText('View', 204, 26); ctx.fillText('Build', 260, 26);
        ctx.font = '700 15px monospace'; ctx.textAlign = 'right'; ctx.fillText('22:10 WIB', 748, 26);
        ctx.textAlign = 'left';

        // Helper: Classic Retro OS Window Frame with Horizontal Pinstripe Titlebar
        function drawRetroWin(x, y, w, h, title, bodyFill) {
            // Hard Retro Offset Shadow
            ctx.fillStyle = 'rgba(28, 24, 41, 0.24)'; ctx.fillRect(x + 7, y + 7, w, h);
            // Main Window Body + Crisp 3px Ink Border
            ctx.fillStyle = bodyFill; ctx.fillRect(x, y, w, h);
            ctx.strokeStyle = '#1C1829'; ctx.lineWidth = 3; ctx.strokeRect(x, y, w, h);
            // Title Bar Background & Bottom Divider
            ctx.fillStyle = '#EFECE5'; ctx.fillRect(x + 1.5, y + 1.5, w - 3, 34);
            ctx.fillStyle = '#1C1829'; ctx.fillRect(x, y + 35, w, 2.5);
            // Close Box Square on Left
            ctx.fillStyle = '#FAF8F4'; ctx.fillRect(x + 10, y + 9, 17, 17);
            ctx.strokeStyle = '#1C1829'; ctx.lineWidth = 2; ctx.strokeRect(x + 10, y + 9, 17, 17);
            // Classic Horizontal Pinstripes
            ctx.fillStyle = 'rgba(28, 24, 41, 0.35)';
            for (let ly = y + 10; ly <= y + 25; ly += 4) {
                ctx.fillRect(x + 36, ly, w - 50, 1.5);
            }
            // Centered Title Pill over Pinstripes
            ctx.font = '700 15px monospace';
            const tw = ctx.measureText(title).width + 22;
            ctx.fillStyle = '#EFECE5'; ctx.fillRect(x + (w - tw) / 2, y + 5, tw, 26);
            ctx.fillStyle = '#1C1829'; ctx.textAlign = 'center';
            ctx.fillText(title, x + w / 2, y + 23);
            ctx.textAlign = 'left';
        }

        // 3. WINDOW 1 (Back-Left): Mini Web Browser (`Browser — kap.studio`)
        drawRetroWin(26, 62, 476, 408, 'kap.studio — Browser', '#FAF9F6');
        // Address Bar Strip
        ctx.fillStyle = '#EAE6DC'; ctx.fillRect(28, 99, 472, 38);
        ctx.fillStyle = '#1C1829'; ctx.fillRect(26, 136, 476, 2);
        // Back / Reload Glyphs + Crisp White URL Bar
        ctx.fillStyle = '#1C1829'; ctx.font = '700 16px monospace'; ctx.fillText('<  >  ↻', 38, 124);
        ctx.fillStyle = '#FFFFFF'; ctx.fillRect(114, 106, 372, 24);
        ctx.strokeStyle = '#1C1829'; ctx.lineWidth = 1.8; ctx.strokeRect(114, 106, 372, 24);
        ctx.fillStyle = '#2E67C8'; ctx.font = '700 13.5px monospace'; ctx.fillText('http://localhost:8000/works', 124, 123);

        // Mini Rendered Web Page Inside Browser Viewport
        // Mini Site Header
        ctx.fillStyle = '#1C1829'; ctx.font = '800 16px "Syne", sans-serif'; ctx.fillText('Kap.', 48, 168);
        ctx.fillStyle = 'rgba(28,24,41,0.28)';
        ctx.fillRect(260, 159, 42, 6); ctx.fillRect(314, 159, 42, 6); ctx.fillRect(368, 159, 42, 6);
        ctx.fillStyle = '#1C1829'; ctx.beginPath(); ctx.roundRect(424, 152, 54, 20, 10); ctx.fill();
        // Editorial Mini Headline & Intro Copy
        ctx.fillStyle = '#1C1829'; ctx.font = '800 26px "Syne", sans-serif'; ctx.fillText('Selected works.', 48, 214);
        ctx.fillStyle = 'rgba(28,24,41,0.22)'; ctx.fillRect(48, 228, 240, 7); ctx.fillRect(48, 242, 184, 7);
        // Clean 3-Card Portfolio Grid Preview
        const pCards = [
            { x: 48,  col: '#2E67C8', sub: '#FFE566' },
            { x: 196, col: '#D5E5B8', sub: '#39A975' },
            { x: 344, col: '#FFE566', sub: '#E85D5A' }
        ];
        pCards.forEach((pc) => {
            ctx.fillStyle = pc.col; ctx.beginPath(); ctx.roundRect(pc.x, 268, 134, 148, 10); ctx.fill();
            ctx.strokeStyle = '#1C1829'; ctx.lineWidth = 2; ctx.stroke();
            ctx.fillStyle = pc.sub; ctx.beginPath(); ctx.arc(pc.x + 67, 326, 26, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = '#FAF9F6'; ctx.fillRect(pc.x + 14, 376, 82, 10);
            ctx.fillStyle = 'rgba(255,255,255,0.65)'; ctx.fillRect(pc.x + 14, 392, 54, 7);
        });

        // 4. WINDOW 2 (Front-Right Overlapping): Real `zsh` Dev Terminal (MeasureText Precision Spacing!)
        drawRetroWin(318, 232, 424, 282, 'zsh — kap-web', '#161A2B');
        ctx.font = '600 15.5px monospace';
        function drawTermLine(y, tokens) {
            let cx = 336;
            tokens.forEach(([txt, col]) => {
                ctx.fillStyle = col;
                ctx.fillText(txt, cx, y);
                cx += ctx.measureText(txt).width;
            });
        }
        drawTermLine(294, [['kap@studio', '#5CE0C4'], [' ~/kap ', '#74B9FF'], ['$ ', '#9BA5BE'], ['npm run dev', '#F4F7FC']]);
        drawTermLine(326, [['VITE v6.1.0  ', '#FFE566'], ['ready in ', '#9BA5BE'], ['138 ms', '#F4F7FC']]);
        drawTermLine(358, [['➜  Local:   ', '#5CE0C4'], ['http://localhost:8000/', '#74B9FF']]);
        drawTermLine(390, [['➜  Assets:  ', '#5CE0C4'], ['3D WebGL + Blade OK', '#D6DEEE']]);
        drawTermLine(426, [['22:10:04 ', '#6B7696'], ['[vite] ', '#74B9FF'], ['hmr update ', '#5CE0C4'], ['index.blade', '#F4F7FC']]);
        drawTermLine(464, [['kap@studio', '#5CE0C4'], [' ~/kap ', '#74B9FF'], ['$ ', '#9BA5BE']]);
        // Crisp Terminal Block Cursor
        ctx.fillStyle = '#FFE566'; ctx.fillRect(508, 449, 10, 18);

        // 5. Subtle Retro CRT Scanlines + Soft Curved Glass Edge Vignette + Authentic Rounded CRT Mask Corners!
        ctx.fillStyle = 'rgba(18, 21, 36, 0.045)';
        for (let sy = 0; sy < 540; sy += 4) ctx.fillRect(0, sy, 768, 1);
        const vig = ctx.createRadialGradient(384, 270, 220, 384, 270, 460);
        vig.addColorStop(0, 'rgba(0,0,0,0)'); vig.addColorStop(1, 'rgba(16, 18, 32, 0.24)');
        ctx.fillStyle = vig; ctx.fillRect(0, 0, 768, 540);
        // Rounded Dark CRT Inner Mask Frame matching Bezel Corners (`#1D1A2B`)
        ctx.save();
        ctx.beginPath();
        ctx.rect(0, 0, 768, 540);
        ctx.roundRect(10, 10, 748, 520, 26);
        ctx.fillStyle = '#1D1A2B';
        ctx.fill('evenodd');
        ctx.restore();

        const scTex = crispTex(cSc);
        // Authentic Gently Curved Convex CRT Glass Screen (Anti-Glare Satin Clearcoat — Zero Harsh Specular Dot!)
        const crtGlassGeo = new THREE.PlaneGeometry(1.86, 1.30, 20, 16);
        const cgPos = crtGlassGeo.attributes.position;
        for (let gi = 0; gi < cgPos.count; gi++) {
            const ux = cgPos.getX(gi) / 0.93;
            const uy = cgPos.getY(gi) / 0.65;
            const bulge = Math.max(0, 1 - (ux * ux * 0.65 + uy * uy * 0.65)) * 0.028;
            cgPos.setZ(gi, bulge);
        }
        crtGlassGeo.computeVertexNormals();
        const screen = new THREE.Mesh(
            crtGlassGeo,
            new THREE.MeshPhysicalMaterial({ map: scTex, emissiveMap: scTex, emissive: 0xF2F6FF, emissiveIntensity: 0.26, roughness: 0.28, clearcoat: 0.32, clearcoatRoughness: 0.30 })
        );
        screen.position.set(0, 1.84, 0.704);
        body.add(screen);
        // Subtle Real CRT Screen Light Bounce positioned low toward Keyboard (Zero Specular Hotspot Glare on Glass!)
        const crtBounceLight = new THREE.PointLight(0xC6DCFF, 0, 3.6, 1.9);
        crtBounceLight.position.set(0, 0.92, 1.38);
        body.add(crtBounceLight);

        // 3 Signature Hero CRT Hardware Indicator Dots + Knurled Brass Brightness Dial (Flush with new CRT front z=0.648!)
        [0xFF6B9E, 0xFFD84D, 0x39A975].forEach((col, i) => {
            const dot = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.048, 0.038, 18).rotateX(Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: col, roughness: 0.28, clearcoat: 0.5 }));
            dot.position.set(0.56 + i * 0.15, 0.96, 0.660);
            body.add(dot);
        });
        const dial = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.074, 0.048, 22).rotateX(Math.PI / 2), brassMat);
        dial.position.set(-0.88, 0.96, 0.660); body.add(dial);

        // Sleek 65% Mechanical Keyboard (Crisp Chamfered Case + Even Recessed Switch Plate!)
        const kbGroup = new THREE.Group();
        kbGroup.position.set(-0.24, 0.06, 1.56);
        kbGroup.rotation.x = 0.11;
        const kbW = 2.28, kbD = 0.90;
        const kbCase = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(kbW, kbD, 0.08, true), { depth: 0.14, bevelEnabled: true, bevelThickness: 0.022, bevelSize: 0.020, bevelSegments: 5 }).rotateX(-Math.PI / 2),
            creamMat
        );
        kbGroup.add(kbCase);
        addCraftAO(kbGroup, 0.04, -0.015, 0.02, 2.56, 1.16);
        // Recessed Dark Switch-Plate Bed with Clean Uniform Margins
        const kbPlate = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.08, 0.72, 0.06, true), { depth: 0.02, bevelEnabled: false }).rotateX(-Math.PI / 2),
            inkMat
        );
        kbPlate.position.set(0, 0.172, 0); kbGroup.add(kbPlate);

        const matCache = {};
        const keyMeshes = [];
        function keyMat(hex) {
            if (!matCache[hex]) matCache[hex] = new THREE.MeshPhysicalMaterial({ color: hex, roughness: 0.30, clearcoat: 0.38 });
            return matCache[hex];
        }
        function addKey(xCenter, zCenter, w, d, colHex) {
            const g = new THREE.ExtrudeGeometry(
                roundedRectShape(w, d, 0.026, true),
                { depth: 0.062, bevelEnabled: true, bevelThickness: 0.014, bevelSize: 0.012, bevelSegments: 3 }
            ).rotateX(-Math.PI / 2);
            const m = new THREE.Mesh(g, keyMat(colHex));
            m.position.set(xCenter, 0.194, zCenter);
            kbGroup.add(m);
            keyMeshes.push({ mesh: m, baseY: 0.194 });
        }
        // Helper to lay out a keyboard row from left edge x0 = -0.99 to right edge +0.99 (total span = 1.98, 12 units @ 0.165u)
        const U = 0.165, GAP = 0.024, ROW_D = 0.132;
        const kbRows = [
            // Row 0: Esc + 9 keys + Backspace (1 + 9 + 2 = 12u)
            [ [1, 0xFF6B9E], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [2, 0x74B9FF] ],
            // Row 1: Tab + 9 keys + Pipe (1.5 + 9 + 1.5 = 12u)
            [ [1.5, 0x74B9FF], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1.5, 0xFAF8F4] ],
            // Row 2: Caps + 8 keys + Enter (1.75 + 8 + 2.25 = 12u)
            [ [1.75, 0xD8D0C2], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [1, 0xFAF8F4], [2.25, 0xFFE566] ],
            // Row 3: Ctrl + Alt + Spacebar + Fn + Arrows (1.25 + 1.25 + 5.5 + 1 + 1 + 1 + 1 = 12u)
            [ [1.25, 0x39A975], [1.25, 0xD8D0C2], [5.5, 0xFFE566], [1, 0xD8D0C2], [1, 0x74B9FF], [1, 0x74B9FF], [1, 0x74B9FF] ],
        ];
        kbRows.forEach((row, rIdx) => {
            const zPos = -0.255 + rIdx * 0.170;
            let cursorX = -0.99;
            row.forEach(([units, colHex]) => {
                const span = units * U;
                addKey(cursorX + span / 2, zPos, span - GAP, ROW_D, colHex);
                cursorX += span;
            });
        });
        body.add(kbGroup);

        // Sleek Low-Profile Wireless Mouse (Faithful to User Reference — Flush Sunk Scroll Wheel, Clear Pistachio Paddles, Black OLED `98%` & Exposed Pill DPI Button!)
        const mouseG = new THREE.Group();
        mouseG.position.set(1.48, 0.02, 1.56);
        mouseG.rotation.y = -0.38;

        // 1. High-Res Top-Down UV Texture (Extended 54% Pistachio Paddles, Clean Center OLED Channel & Side Grip Waves!)
        const cMs = document.createElement('canvas'); cMs.width = 512; cMs.height = 768;
        const mCtx = cMs.getContext('2d');
        mCtx.fillStyle = '#EFE6D5'; mCtx.fillRect(0, 0, 512, 768);
        for (let i = 0; i < 3000; i++) {
            mCtx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(28,24,41,0.035)';
            mCtx.fillRect(Math.random() * 512, Math.random() * 768, 2, 2);
        }
        // Subtle Flowing Side Contour Waves on Rear Flanks
        mCtx.strokeStyle = 'rgba(255, 255, 255, 0.58)'; mCtx.lineWidth = 3.5;
        for (let w = 0; w < 6; w++) {
            const off = w * 14;
            mCtx.beginPath(); mCtx.moveTo(0, 390 + off); mCtx.quadraticCurveTo(86 - w * 6, 485 + off, 0, 610 + off); mCtx.stroke();
            mCtx.beginPath(); mCtx.moveTo(512, 390 + off); mCtx.quadraticCurveTo(426 + w * 6, 485 + off, 512, 610 + off); mCtx.stroke();
        }
        // Two-Tone Pistachio-Sage Left & Right Click Paddles (Full Front Half = 52% of Length, Just Like Reference!)
        mCtx.fillStyle = '#C9DEA9';
        mCtx.beginPath(); mCtx.roundRect(14, 12, 236, 386, [110, 18, 34, 24]); mCtx.fill();
        mCtx.beginPath(); mCtx.roundRect(262, 12, 236, 386, [18, 110, 24, 34]); mCtx.fill();
        mCtx.strokeStyle = 'rgba(28, 24, 41, 0.60)'; mCtx.lineWidth = 5;
        mCtx.beginPath(); mCtx.roundRect(14, 12, 236, 386, [110, 18, 34, 24]); mCtx.stroke();
        mCtx.beginPath(); mCtx.roundRect(262, 12, 236, 386, [18, 110, 24, 34]); mCtx.stroke();
        // Center Channel Housing between Paddles
        mCtx.fillStyle = '#EFE6D5';
        mCtx.beginPath(); mCtx.roundRect(202, 122, 108, 342, 54); mCtx.fill();
        // Chamfered Light Oval Collar around Scroll Wheel Slot
        mCtx.fillStyle = '#FAF8F4';
        mCtx.beginPath(); mCtx.roundRect(212, 130, 88, 144, 44); mCtx.fill();
        mCtx.strokeStyle = 'rgba(28, 24, 41, 0.36)'; mCtx.lineWidth = 4; mCtx.stroke();
        mCtx.fillStyle = '#181624';
        mCtx.beginPath(); mCtx.roundRect(224, 142, 64, 120, 32); mCtx.fill();
        // Glossy Black OLED Battery Pill (`98` + bars) sitting right behind wheel collar
        mCtx.fillStyle = '#100F18';
        mCtx.beginPath(); mCtx.roundRect(222, 290, 68, 124, 34); mCtx.fill();
        mCtx.strokeStyle = 'rgba(255, 255, 255, 0.28)'; mCtx.lineWidth = 2.5; mCtx.stroke();
        mCtx.fillStyle = '#FFFFFF'; mCtx.font = '800 32px monospace'; mCtx.textAlign = 'center';
        mCtx.fillText('98', 256, 342);
        mCtx.fillStyle = '#5CE0C4';
        mCtx.fillRect(238, 362, 36, 6); mCtx.fillRect(238, 372, 36, 6); mCtx.fillRect(238, 382, 26, 6);
        // Clean Minimal Circular Studio Mark on Rear Palm
        mCtx.strokeStyle = 'rgba(28, 24, 41, 0.36)'; mCtx.lineWidth = 8;
        mCtx.beginPath(); mCtx.arc(256, 636, 22, 0, Math.PI * 2); mCtx.stroke();
        mCtx.fillStyle = 'rgba(28, 24, 41, 0.36)';
        mCtx.beginPath(); mCtx.arc(284, 658, 5.5, 0, Math.PI * 2); mCtx.fill();

        const mouseTopTex = crispTex(cMs);
        const mouseShellMat = new THREE.MeshPhysicalMaterial({
            map: mouseTopTex, roughness: 0.34, clearcoat: 0.32, clearcoatRoughness: 0.22,
            bumpMap: clayBump, bumpScale: 0.004, shadowSide: THREE.DoubleSide
        });
        const mouseSkirtMat = new THREE.MeshStandardMaterial({
            color: 0x1E1B28, roughness: 0.65, side: THREE.DoubleSide, shadowSide: THREE.DoubleSide
        });

        // 2. True Sleek Low-Profile Ergonomic Mouse Silhouette (Height = 34% of Length, NOT a tall bulbous egg!)
        function buildCraftErgoMouseGeo(isSkirt) {
            const geo = new THREE.SphereGeometry(1.0, 52, 32, 0, Math.PI * 2, 0, Math.PI * 0.50);
            const pos = geo.attributes.position;
            const uv  = geo.attributes.uv;
            for (let i = 0; i < pos.count; i++) {
                const nx = pos.getX(i), ny = Math.max(0, pos.getY(i)), nz = pos.getZ(i);
                const waist      = 1.0 - 0.10 * Math.exp(-Math.pow((nz + 0.04) * 2.6, 2));
                const rearWiden  = 1.0 + 0.06 * Math.max(0, nz);
                const frontTaper = 1.0 - 0.08 * Math.max(0, -nz) * Math.max(0, -nz);
                let x = nx * 0.245 * waist * rearWiden * frontTaper;
                let z = nz * 0.420;
                // Sleek low-profile wireless mouse arch (peaks smoothly at 0.165 height, gentle slope forward!)
                const arch = 1.0 + 0.16 * nz - 0.26 * Math.max(0, -nz) - 0.16 * nz * nz;
                let y = Math.pow(ny, 0.68) * 0.162 * Math.max(0.50, arch);
                // Recessed scroll wheel trough right inside oval collar (z around -0.18)
                if (nz < -0.05 && ny > 0.35) {
                    const trough = Math.exp(-Math.pow(x * 36.0, 2)) * Math.exp(-Math.pow((z + 0.185) * 18.0, 2));
                    y -= trough * 0.032;
                }
                if (isSkirt) {
                    x *= 0.975; z *= 0.975;
                    y = Math.min(y, 0.022);
                } else {
                    y = 0.016 + y * 0.94;
                }
                pos.setXYZ(i, x, y, z);
                uv.setXY(i, (x / 0.50) + 0.5, 1.0 - ((z / 0.84) + 0.5));
            }
            geo.computeVertexNormals();
            return geo;
        }
        mouseG.add(new THREE.Mesh(buildCraftErgoMouseGeo(true), mouseSkirtMat));
        mouseG.add(new THREE.Mesh(buildCraftErgoMouseGeo(false), mouseShellMat));
        // Watertight Solid Bottom Seal Plate (Closes the open half-sphere so cast shadow is ONE solid ergonomic silhouette — zero hollow crescent!)
        const mouseBottomCap = new THREE.Mesh(
            new THREE.CylinderGeometry(1.0, 0.96, 0.022, 44),
            mouseSkirtMat
        );
        mouseBottomCap.scale.set(0.232, 1.0, 0.402);
        mouseBottomCap.position.set(0, 0.014, 0);
        mouseG.add(mouseBottomCap);

        // 3. Flush Sunk Ribbed Pistachio Scroll Wheel (Sunk 65% INSIDE the body so only the sleek ribbed crest peeks out!)
        const cWh = document.createElement('canvas'); cWh.width = 128; cWh.height = 256;
        const wCtx = cWh.getContext('2d');
        wCtx.fillStyle = '#C9DEA9'; wCtx.fillRect(0, 0, 128, 256);
        wCtx.fillStyle = '#7E9962';
        for (let wy = 0; wy < 256; wy += 14) wCtx.fillRect(0, wy, 128, 6);
        const wheelTex = crispTex(cWh);
        wheelTex.wrapS = wheelTex.wrapT = THREE.RepeatWrapping;
        const mWheel = new THREE.Mesh(
            new THREE.CylinderGeometry(0.044, 0.044, 0.044, 28).rotateZ(Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ map: wheelTex, roughness: 0.42, clearcoat: 0.22, bumpMap: wheelTex, bumpScale: 0.016 })
        );
        // Shell top at z=-0.185 is ~0.125 -> placing center at y=0.105 means wheel top is 0.149 (only 2.4cm peeks cleanly!)
        mWheel.position.set(0, 0.105, -0.185);
        mWheel.userData.noCastShadow = true;
        mouseG.add(mWheel);

        // 4. Tactile Rounded Pistachio Pill DPI Button cleanly seated ON the shell behind the Black OLED Pill!
        const dpiBtn = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.056, 0.072, 0.026, true), { depth: 0.018, bevelEnabled: true, bevelThickness: 0.006, bevelSize: 0.005, bevelSegments: 4 }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0xC9DEA9, roughness: 0.34, clearcoat: 0.34 })
        );
        // Shell height at z=+0.085 is ~0.168 -> place DPI pill right at y=0.164 so it sits proud & crisp!
        dpiBtn.position.set(0, 0.164, 0.085);
        dpiBtn.userData.noCastShadow = true;
        mouseG.add(dpiBtn);
        // Tight Grounded Contact AO Shadow directly attached under Mouse footprint!
        addCraftAO(mouseG, 0.01, -0.004, 0.01, 0.64, 0.96);
        body.add(mouseG);

        // Floating Sculpted Rounded `</>` Keycap Badge tilted cleanly toward camera
        const floatKey = new THREE.Group();
        floatKey.position.set(1.74, 2.26, 0.26);
        floatKey.rotation.set(0.62, -0.26, -0.14);
        const fkBase = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.54, 0.54, 0.11, true), { depth: 0.18, bevelEnabled: true, bevelThickness: 0.045, bevelSize: 0.045, bevelSegments: 5 }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0xFFE566, roughness: 0.26, clearcoat: 0.48 })
        );
        floatKey.add(fkBase);
        const cFk = document.createElement('canvas'); cFk.width = 256; cFk.height = 256;
        const fkCtx = cFk.getContext('2d');
        fkCtx.fillStyle = '#FFE566'; fkCtx.fillRect(0, 0, 256, 256);
        fkCtx.fillStyle = '#141220'; fkCtx.font = '800 96px monospace'; fkCtx.textAlign = 'center'; fkCtx.textBaseline = 'middle'; fkCtx.fillText('</>', 128, 134);
        const fkTex = crispTex(cFk);
        const fkTop = new THREE.Mesh(new THREE.PlaneGeometry(0.42, 0.42).rotateX(-Math.PI / 2), new THREE.MeshStandardMaterial({ map: fkTex, roughness: 0.30 }));
        fkTop.position.y = 0.232; floatKey.add(fkTop);
        body.add(floatKey);

        enableShadows(root);
        // Realistic typing burst sequence across home row + Enter + Spacebar
        const typeOrder = [14, 18, 26, 22, 16, 36, 28, 19, 25, 31, 36, 15, 29, 21, 32];
        return {
            root,
            update(t, activeAmt, selTime, dt) {
                const a = activeAmt;
                const keySmooth = 1 - Math.exp(-(dt || 0.016) * 28);
                const popKb  = elasticPop(selTime, 0.03) * a;
                const popMs  = elasticPop(selTime, 0.09) * a;
                const popKey = elasticPop(selTime, 0.14) * a;

                // 1. Keyboard stays Grounded on Desk (Zero Floating AO!) + Slides Forward + Celebratory Keycap Pop-Wave + Live Typing!
                kbGroup.position.z = 1.46 + popKb * 0.16;
                kbGroup.position.y = 0.06;
                kbGroup.rotation.x = 0.11;
                const cycle = t * 5.6;
                const stepIdx = Math.floor(cycle);
                const frac = cycle - stepIdx;
                const inPause = (stepIdx % 10) >= 8;
                const activeKeyIdx = typeOrder[stepIdx % typeOrder.length] % keyMeshes.length;
                const pressCurve = (!inPause && a > 0.05) ? Math.sin(Math.min(1, frac * 1.45) * Math.PI) : 0;
                for (let k = 0; k < keyMeshes.length; k++) {
                    const waveT = selTime - 0.06 - (k / keyMeshes.length) * 0.38;
                    const waveJump = (waveT > 0 && waveT < 0.26) ? Math.sin((waveT / 0.26) * Math.PI) * 0.065 * a : 0;
                    const typeDip  = (k === activeKeyIdx ? pressCurve * 0.040 * a : 0);
                    const targetY  = keyMeshes[k].baseY + waveJump - typeDip;
                    keyMeshes[k].mesh.position.y += (targetY - keyMeshes[k].mesh.position.y) * keySmooth;
                }

                // 2. Wireless Mouse stays Grounded on Desk (Zero Floating AO!) + Slides Forward-Right + Smooth Wrist Glide & Scroll!
                const mouseWave = Math.sin(t * 1.25);
                mouseG.position.x = 1.48 + popMs * 0.10 + a * mouseWave * 0.05;
                mouseG.position.y = 0.02;
                mouseG.position.z = 1.46 + popMs * 0.14 + a * Math.cos(t * 0.95) * 0.035;
                mouseG.rotation.y = -0.38 + popMs * 0.10 + a * mouseWave * 0.10;
                const scrollBurst = Math.max(0, Math.sin(t * 1.5)) * a;
                mWheel.rotation.x += scrollBurst * (dt || 0.016) * 4.8;

                // 3. Breathing Emerald CRT Power LED + Dark-Mode CRT Screen Glow & Real Keycap Bounce + Crisp Floating `</>` Keycap!
                const darkBoost = isDarkCraft ? 1 : 0;
                screen.material.emissiveIntensity = (darkBoost ? 0.44 : 0.22) + a * (darkBoost ? 0.12 : 0.04);
                crtBounceLight.intensity = darkBoost ? (0.45 + a * 0.75) : 0;
                ledDot.material.emissiveIntensity = (darkBoost ? 1.75 : 1.10) + a * (0.55 + Math.sin(t * 3.8) * 0.40);
                const spin360 = (1 - Math.exp(-Math.max(0, selTime - 0.08) * 5.2)) * Math.PI * 2 * a;
                floatKey.position.x = 1.74 + popKey * 0.14;
                floatKey.position.y = 2.18 + popKey * 0.28 + Math.sin(t * 2.3) * (0.04 + a * 0.065);
                floatKey.position.z = 0.26 + popKey * 0.24;
                floatKey.scale.setScalar(0.82 + popKey * 0.32);
                floatKey.rotation.y = -0.26 + spin360 + Math.sin(t * 1.4) * (0.14 + a * 0.22);
                floatKey.rotation.x = 0.62 + Math.cos(t * 1.8) * 0.07 * a;
            }
        };
    }

    // =========================================================================
    // 2. DESIGN GRAPHIC: BOOKCLOTH LINEN COBALT FOLDER + COTTON ARTBOARDS + CEDAR PENCIL & REAL WASHI!
    // =========================================================================
    function buildFolderSculpture(item) {
        const root = new THREE.Group();
        const body = new THREE.Group();
        body.position.set(0, -1.24, 0);
        root.add(body);
        addCraftAO(body, 0.15, 0.008, 0.05, 5.2, 2.6);

        // 1. Tactile Bookcloth Woven Linen Fabric Texture & Bump for Cobalt Portfolio Folder!
        const cLin = document.createElement('canvas'); cLin.width = 256; cLin.height = 256;
        const lCtx = cLin.getContext('2d');
        lCtx.fillStyle = '#2B62C2'; lCtx.fillRect(0, 0, 256, 256);
        for (let y = 0; y < 256; y += 4) {
            lCtx.fillStyle = y % 8 === 0 ? 'rgba(255,255,255,0.06)' : 'rgba(12,26,64,0.08)';
            lCtx.fillRect(0, y, 256, 2);
        }
        for (let x = 0; x < 256; x += 4) {
            lCtx.fillStyle = x % 8 === 0 ? 'rgba(255,255,255,0.05)' : 'rgba(12,26,64,0.07)';
            lCtx.fillRect(x, 0, 2, 256);
        }
        for (let n = 0; n < 1600; n++) {
            lCtx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.04)' : 'rgba(10,20,52,0.05)';
            lCtx.fillRect(Math.random() * 256, Math.random() * 256, 2, 2);
        }
        const linenTex = crispTex(cLin);
        linenTex.wrapS = linenTex.wrapT = THREE.RepeatWrapping; linenTex.repeat.set(3, 3);
        const linenCobaltMat = new THREE.MeshPhysicalMaterial({
            map: linenTex, roughness: 0.62, clearcoat: 0.08, bumpMap: linenTex, bumpScale: 0.016
        });
        const cobaltDeep = new THREE.MeshPhysicalMaterial({ color: 0x1A4086, roughness: 0.66, bumpMap: linenTex, bumpScale: 0.014 });

        // Sleek Tailored Bookcloth Cobalt Back Panel with Crisp Archival Folder Tab (Slim Real-World Thickness!)
        const backShape = new THREE.Shape();
        const w = 3.12, h = 1.86, r = 0.14, x = -w / 2, tabW = w * 0.36, tabH = 0.22;
        backShape.moveTo(x + r, 0); backShape.lineTo(x + w - r, 0);
        backShape.quadraticCurveTo(x + w, 0, x + w, r); backShape.lineTo(x + w, h - r);
        backShape.quadraticCurveTo(x + w, h, x + w - r, h); backShape.lineTo(x + tabW + 0.20, h);
        backShape.quadraticCurveTo(x + tabW + 0.06, h, x + tabW, h + tabH * 0.72);
        backShape.quadraticCurveTo(x + tabW - 0.06, h + tabH, x + tabW - 0.20, h + tabH);
        backShape.lineTo(x + r, h + tabH); backShape.quadraticCurveTo(x, h + tabH, x, h + tabH - r);
        backShape.lineTo(x, r); backShape.quadraticCurveTo(x, 0, x + r, 0);

        const backPanel = new THREE.Mesh(new THREE.ExtrudeGeometry(backShape, {
            depth: 0.048, bevelEnabled: true, bevelThickness: 0.020, bevelSize: 0.018, bevelSegments: 5
        }), linenCobaltMat);
        backPanel.position.set(0, 0.06, -0.46);
        backPanel.rotation.x = -0.10;
        body.add(backPanel);

        // Tailored Slim Gusset Spine + Side Gusset Walls (Closes Folder Bottom & Sides Neatly — Zero Chunky Brick!)
        const spine = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 3.08, 24).rotateZ(Math.PI / 2), cobaltDeep);
        spine.position.set(0, 0.10, -0.16);
        body.add(spine);
        const gussetFloor = new THREE.Mesh(new THREE.BoxGeometry(3.06, 0.06, 0.56), cobaltDeep);
        gussetFloor.position.set(0, 0.05, -0.16); body.add(gussetFloor);

        // Articulated Sleek Front Pocket Flap with Stitched Thread Seam, Riveted Brass Nameplate & Leather Cord Eyelet!
        const flap = new THREE.Group();
        flap.position.set(0, 0.06, 0.14);
        body.add(flap);

        const frontPanel = new THREE.Mesh(new THREE.ExtrudeGeometry(roundedRectShape(3.12, 1.44, 0.14, false), {
            depth: 0.046, bevelEnabled: true, bevelThickness: 0.020, bevelSize: 0.018, bevelSegments: 5
        }), linenCobaltMat);
        flap.add(frontPanel);

        // Real Dashed Woven Thread Stitching along Top Lip of Front Pocket (Flush with Sleek Front Face z = 0.066!)
        const stitchMat = new THREE.MeshStandardMaterial({ color: 0xDDE8FA, roughness: 0.75 });
        for (let s = 0; s < 22; s++) {
            const st = new THREE.Mesh(new THREE.CapsuleGeometry(0.011, 0.064, 4, 8).rotateZ(Math.PI / 2), stitchMat);
            st.position.set(-1.32 + s * 0.126, 1.33, 0.072);
            flap.add(st);
        }

        // Riveted Butter-Yellow & Brushed-Brass `KAP. GRAPHIC ARCHIVE` Nameplate
        const cSt = document.createElement('canvas'); cSt.width = 384; cSt.height = 224;
        const gSt = cSt.getContext('2d');
        gSt.fillStyle = '#F7DC5E'; gSt.beginPath(); gSt.roundRect(10, 10, 364, 204, 24); gSt.fill();
        gSt.strokeStyle = '#1C1829'; gSt.lineWidth = 10; gSt.stroke();
        for (let gy = 16; gy < 208; gy += 4) {
            gSt.fillStyle = 'rgba(255,255,255,0.08)'; gSt.fillRect(16, gy, 352, 1.5);
        }
        gSt.fillStyle = '#1C1829'; gSt.font = '800 82px "Syne", sans-serif'; gSt.textAlign = 'center'; gSt.textBaseline = 'middle'; gSt.fillText('KAP.', 192, 98);
        gSt.font = '700 24px monospace'; gSt.fillText('GRAPHIC ARCHIVE', 192, 168);
        const stTex = crispTex(cSt);
        const stBadge = new THREE.Mesh(new THREE.BoxGeometry(0.88, 0.52, 0.028), [brassMat, brassMat, brassMat, brassMat, new THREE.MeshPhysicalMaterial({ map: stTex, roughness: 0.30, clearcoat: 0.35 }), brassMat]);
        stBadge.position.set(-0.82, 0.58, 0.080); stBadge.rotation.z = -0.04; flap.add(stBadge);
        [-0.36, 0.36].forEach((rx) => {
            const rv = new THREE.Mesh(new THREE.SphereGeometry(0.020, 12, 10), brassMat);
            rv.position.set(rx, 0, 0.016); stBadge.add(rv);
        });

        // Brass Corner Eyelet Grommet + Tactile Tan Suede Pull Cord Loop!
        const grom = new THREE.Mesh(new THREE.TorusGeometry(0.082, 0.024, 16, 26), brassMat);
        grom.position.set(1.24, 1.12, 0.076); flap.add(grom);
        const rivetHole = new THREE.Mesh(new THREE.CylinderGeometry(0.056, 0.056, 0.018, 16).rotateX(Math.PI / 2), inkMat);
        rivetHole.position.set(1.24, 1.12, 0.070); flap.add(rivetHole);
        const cordCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(1.24, 1.10, 0.092),
            new THREE.Vector3(1.36, 0.90, 0.145),
            new THREE.Vector3(1.28, 0.70, 0.135),
            new THREE.Vector3(1.20, 0.90, 0.118),
            new THREE.Vector3(1.24, 1.10, 0.092)
        ]);
        const cordLoop = new THREE.Mesh(new THREE.TubeGeometry(cordCurve, 26, 0.018, 10, false), new THREE.MeshPhysicalMaterial({ color: 0xD2A06B, roughness: 0.78, bumpMap: clayBump, bumpScale: 0.012 }));
        flap.add(cordLoop);

        // 2. 3 Cleanly Layered Textured Cotton-Rag Artboards with Registration Crop Marks & Crisp Prints!
        const sheetDefs = [
            { bg: '#F7F4EC', x: -0.34, z:  0.04, rz:  0.09, rx: -0.04, style: 'type' },
            { bg: '#F9DC5C', x:  0.06, z: -0.14, rz: -0.02, rx: -0.07, style: 'poster' },
            { bg: '#D2E2B6', x:  0.42, z: -0.32, rz: -0.11, rx: -0.10, style: 'swatch' }
        ];
        const sheets = [];
        sheetDefs.forEach((sd, i) => {
            const c = document.createElement('canvas'); c.width = 768; c.height = 600;
            const ctx = c.getContext('2d');
            ctx.fillStyle = sd.bg; ctx.fillRect(0, 0, 768, 600);
            // Rich tactile cotton-rag paper fibers & micro-speckle
            for (let n = 0; n < 3200; n++) {
                ctx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.16)' : 'rgba(42,32,20,0.045)';
                ctx.fillRect(Math.random() * 768, Math.random() * 600, 2.5, 2);
            }
            ctx.strokeStyle = 'rgba(28,24,41,0.08)'; ctx.lineWidth = 1.8;
            for (let gx = 48; gx < 768; gx += 48) { ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, 600); ctx.stroke(); }
            for (let gy = 48; gy < 600; gy += 48) { ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(768, gy); ctx.stroke(); }
            // Crisp Print Registration Crop Marks (`+`) at Top Corners
            ctx.strokeStyle = 'rgba(28,24,41,0.42)'; ctx.lineWidth = 2;
            [[24, 24], [744, 24]].forEach(([cx, cy]) => {
                ctx.beginPath(); ctx.moveTo(cx - 10, cy); ctx.lineTo(cx + 10, cy); ctx.moveTo(cx, cy - 10); ctx.lineTo(cx, cy + 10); ctx.stroke();
            });
            if (sd.style === 'type') {
                ctx.fillStyle = '#2E67C8'; ctx.fillRect(48, 46, 198, 32);
                ctx.fillStyle = '#FFFFFF'; ctx.font = '700 18px monospace'; ctx.fillText('TYPE SPECIMEN', 62, 68);
                ctx.fillStyle = '#1C1829'; ctx.font = '800 176px "Syne", sans-serif'; ctx.fillText('Aa', 46, 248);
                ctx.fillStyle = '#E85D5A'; ctx.beginPath(); ctx.arc(482, 174, 44, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#1C1829'; ctx.font = '700 23px monospace'; ctx.fillText('SYNE 800  ·  TRACK -0.04  ·  64PT', 48, 316);
                ctx.strokeStyle = '#1C1829'; ctx.lineWidth = 3.5; ctx.beginPath(); ctx.moveTo(48, 344); ctx.lineTo(720, 344); ctx.stroke();
                // Authentic Specimen Character Set below Rule!
                ctx.fillStyle = 'rgba(28,24,41,0.72)'; ctx.font = '700 28px "Syne", sans-serif';
                ctx.fillText('ABCDEFGHIJKLMN', 48, 396);
                ctx.font = '600 24px monospace'; ctx.fillStyle = 'rgba(28,24,41,0.52)';
                ctx.fillText('0123456789  &  ?!#%  —  PRINT PROOF 01', 48, 442);
            } else if (sd.style === 'poster') {
                ctx.fillStyle = '#1C1829'; ctx.font = '800 58px "Syne", sans-serif'; ctx.fillText('BRAND 26', 48, 114);
                ctx.fillStyle = '#2E67C8'; ctx.beginPath(); ctx.roundRect(48, 148, 280, 240, 20); ctx.fill();
                ctx.fillStyle = '#FAF8F4'; ctx.beginPath(); ctx.arc(188, 268, 72, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = '#E85D5A'; ctx.beginPath(); ctx.roundRect(356, 148, 360, 108, 18); ctx.fill();
                ctx.fillStyle = '#39A975'; ctx.beginPath(); ctx.roundRect(356, 280, 360, 108, 18); ctx.fill();
            } else {
                const swCols = [['#2E67C8', 'COBALT'], ['#FFE566', 'BUTTER'], ['#39A975', 'JADE'], ['#F0752E', 'CORAL']];
                swCols.forEach(([col, lbl], ci) => {
                    ctx.fillStyle = '#FAF8F4'; ctx.beginPath(); ctx.roundRect(40 + ci * 174, 52, 154, 246, 14); ctx.fill();
                    ctx.fillStyle = col; ctx.beginPath(); ctx.roundRect(50 + ci * 174, 62, 134, 170, 10); ctx.fill();
                    ctx.fillStyle = '#1C1829'; ctx.font = '700 18px monospace'; ctx.fillText(lbl, 56 + ci * 174, 272);
                });
            }
            const tex = crispTex(c);
            const cardGeo = new THREE.BoxGeometry(2.26, 1.82, 0.020);
            cardGeo.translate(0, 0.91, 0);
            const m = new THREE.Mesh(cardGeo, [creamDark, creamDark, creamDark, creamDark, new THREE.MeshStandardMaterial({ map: tex, roughness: 0.74, bumpMap: paperBump, bumpScale: 0.009 }), creamDark]);
            m.position.set(sd.x, 0.42 + i * 0.06, sd.z);
            m.rotation.set(sd.rx, 0, sd.rz);
            // Authentic Real Triangular Spring-Steel Binder Clip + Pinched Teardrop Chrome Wire Handles (Zero Ugly Box/Donut!)
            if (sd.style === 'type') {
                const clipG = new THREE.Group();
                clipG.position.set(0.56, 1.82, 0);
                // Real Triangular Wedge Profile (Extruded along X width = 0.34, gripping paper cleanly at bottom!)
                const wedgeShape = new THREE.Shape();
                wedgeShape.moveTo(-0.012, -0.145);
                wedgeShape.lineTo(-0.056,  0.032);
                wedgeShape.quadraticCurveTo(-0.056, 0.050, -0.036, 0.050);
                wedgeShape.lineTo( 0.036,  0.050);
                wedgeShape.quadraticCurveTo( 0.056, 0.050,  0.056, 0.032);
                wedgeShape.lineTo( 0.012, -0.145);
                wedgeShape.lineTo( 0.006, -0.145);
                wedgeShape.lineTo( 0.044,  0.028);
                wedgeShape.lineTo(-0.044,  0.028);
                wedgeShape.lineTo(-0.006, -0.145);
                wedgeShape.closePath();
                const clipSteelMat = new THREE.MeshPhysicalMaterial({ color: 0x1D1F2A, metalness: 0.64, roughness: 0.34, clearcoat: 0.25 });
                const wedgeGeo = new THREE.ExtrudeGeometry(wedgeShape, { depth: 0.34, bevelEnabled: true, bevelThickness: 0.006, bevelSize: 0.005, bevelSegments: 3 });
                wedgeGeo.translate(0, 0, -0.17);
                wedgeGeo.rotateY(Math.PI / 2);
                clipG.add(new THREE.Mesh(wedgeGeo, clipSteelMat));
                // 2 Miniature Rolled Hinge Curls at Top Pinch Corners
                [-0.046, 0.046].forEach((cz) => {
                    const curl = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, 0.345, 14).rotateZ(Math.PI / 2), clipSteelMat);
                    curl.position.set(0, 0.042, cz); clipG.add(curl);
                });
                // 2 Authentic Pinched Chrome Wire Squeeze Handles (Teardrop/Triangle Wire Loop — NOT Circles!)
                [-1, 1].forEach((sideSign) => {
                    const z0 = sideSign * 0.046;
                    const zTip = sideSign * 0.088;
                    const wireCurve = new THREE.CatmullRomCurve3([
                        new THREE.Vector3(-0.095, 0.042, z0),
                        new THREE.Vector3(-0.042, 0.056, z0 + sideSign * 0.008),
                        new THREE.Vector3(-0.068, 0.148, z0 + sideSign * 0.028),
                        new THREE.Vector3(-0.054, 0.228, zTip),
                        new THREE.Vector3( 0.000, 0.248, zTip + sideSign * 0.004),
                        new THREE.Vector3( 0.054, 0.228, zTip),
                        new THREE.Vector3( 0.068, 0.148, z0 + sideSign * 0.028),
                        new THREE.Vector3( 0.042, 0.056, z0 + sideSign * 0.008),
                        new THREE.Vector3( 0.095, 0.042, z0)
                    ]);
                    const wireHandle = new THREE.Mesh(new THREE.TubeGeometry(wireCurve, 32, 0.010, 8, false), chromeMat);
                    clipG.add(wireHandle);
                });
                m.add(clipG);
            }
            body.add(m);
            sheets.push({ mesh: m, baseX: sd.x, baseY: 0.42 + i * 0.06, baseZ: sd.z, baseRx: sd.rx, baseRz: sd.rz });
        });

        // 3. Real Cedar Wood-Grain Sharpened Designer Pencil with Foil Stamp (`KAP · 2B`) — Cleanly Spaced Outside Folder!
        const cWood = document.createElement('canvas'); cWood.width = 256; cWood.height = 256;
        const wdCtx = cWood.getContext('2d');
        wdCtx.fillStyle = '#DDB788'; wdCtx.fillRect(0, 0, 256, 256);
        for (let i = 0; i < 60; i++) {
            const xw = Math.random() * 256;
            wdCtx.strokeStyle = i % 2 === 0 ? 'rgba(128,76,34,0.24)' : 'rgba(255,244,226,0.22)';
            wdCtx.lineWidth = 1.5 + Math.random() * 2;
            wdCtx.beginPath(); wdCtx.moveTo(xw, 0); wdCtx.lineTo(xw + (Math.random() - 0.5) * 14, 256); wdCtx.stroke();
        }
        const cedarTex = crispTex(cWood);
        const cedarMat = new THREE.MeshPhysicalMaterial({ map: cedarTex, roughness: 0.62, bumpMap: cedarTex, bumpScale: 0.012 });

        const cPen = document.createElement('canvas'); cPen.width = 512; cPen.height = 512;
        const pCtx = cPen.getContext('2d');
        pCtx.fillStyle = '#F7CE46'; pCtx.fillRect(0, 0, 512, 512);
        // Subtle vertical hexagonal facet shading along the barrel length (zero horizontal bamboo rings!)
        const facetW = 512 / 6;
        for (let fi = 0; fi < 6; fi++) {
            const fx = fi * facetW;
            pCtx.fillStyle = fi % 2 === 0 ? 'rgba(255,255,255,0.10)' : 'rgba(130,86,10,0.06)';
            pCtx.fillRect(fx, 0, facetW, 512);
            pCtx.fillStyle = 'rgba(255,250,210,0.28)';
            pCtx.fillRect(fx, 0, 3, 512);
        }
        // Crisp Lengthwise Foil Stamp (`KAP STUDIO · DRAWING 2B`) running vertically along a front facet!
        pCtx.save();
        pCtx.translate(facetW * 2.5, 256);
        pCtx.rotate(-Math.PI / 2);
        pCtx.fillStyle = '#5E3F08';
        pCtx.font = '800 24px monospace';
        pCtx.textAlign = 'center';
        pCtx.textBaseline = 'middle';
        pCtx.fillText('KAP STUDIO  ·  2B', 0, 0);
        pCtx.restore();
        const penTex = crispTex(cPen);

        const pencil = new THREE.Group();
        pencil.position.set(-2.04, 1.24, 0.46);
        pencil.rotation.set(0.06, 0.16, 0.30);
        // Inner axial spin group so the pencil rolls strictly around its OWN barrel axis (never wobbling in a cone!)
        const pencilSpinG = new THREE.Group();
        pencil.add(pencilSpinG);
        const pBody = new THREE.Mesh(new THREE.CylinderGeometry(0.105, 0.105, 1.74, 6), new THREE.MeshPhysicalMaterial({ map: penTex, roughness: 0.28, clearcoat: 0.48 }));
        pencilSpinG.add(pBody);
        const tipW = new THREE.Mesh(new THREE.ConeGeometry(0.105, 0.36, 16), cedarMat); tipW.position.y = 1.05; pencilSpinG.add(tipW);
        const lead = new THREE.Mesh(new THREE.ConeGeometry(0.038, 0.125, 14), inkMat); lead.position.y = 1.19; pencilSpinG.add(lead);
        const fer = new THREE.Mesh(new THREE.CylinderGeometry(0.112, 0.112, 0.24, 22), brassMat); fer.position.y = -0.94; pencilSpinG.add(fer);
        [-0.87, -0.94, -1.01].forEach((ry) => {
            const cr = new THREE.Mesh(new THREE.TorusGeometry(0.115, 0.012, 8, 22).rotateX(Math.PI / 2), brassMat);
            cr.position.y = ry; pencilSpinG.add(cr);
        });
        const era = new THREE.Mesh(new THREE.CylinderGeometry(0.102, 0.102, 0.15, 20), new THREE.MeshPhysicalMaterial({ color: 0xF590B4, roughness: 0.68, bumpMap: paperBump, bumpScale: 0.008 })); era.position.y = -1.11; pencilSpinG.add(era);
        const eraDome = new THREE.Mesh(new THREE.SphereGeometry(0.102, 20, 14, 0, Math.PI * 2, Math.PI / 2, Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0xF590B4, roughness: 0.68, bumpMap: paperBump, bumpScale: 0.008 })); eraDome.position.y = -1.185; pencilSpinG.add(eraDome);
        body.add(pencil);

        // 4. Realistic Flat-Sided Cylindrical Illustrated Washi Tape Rolls with Clean Shadow Gap
        const tapeG = new THREE.Group();
        tapeG.position.set(2.12, 0.0, 0.42);
        const roll1 = buildRealWashiRoll({ outerR: 0.38, coreR: 0.23, width: 0.24, style: 'moon', tint: '#9AB8EC' });
        roll1.position.set(0, 0.12, 0);
        tapeG.add(roll1);
        const roll2 = buildRealWashiRoll({ outerR: 0.36, coreR: 0.22, width: 0.22, style: 'gingham', tint: '#F5DFB0' });
        roll2.position.set(0.08, 0.35, -0.05);
        roll2.rotation.y = 0.65;
        tapeG.add(roll2);
        const roll3 = buildRealWashiRoll({ outerR: 0.33, coreR: 0.20, width: 0.22, style: 'smiles', tint: '#F8D4BE', tailLen: 0.64 });
        roll3.rotation.x = Math.PI / 2;
        roll3.rotation.z = -0.35;
        roll3.position.set(-0.28, 0.33, 0.56);
        tapeG.add(roll3);
        body.add(tapeG);

        enableShadows(root);
        return {
            root,
            update(t, activeAmt, selTime) {
                const a = activeAmt;
                const popFlap = elasticPop(selTime, 0.02) * a;
                const popPen  = elasticPop(selTime, 0.12) * a;
                const popTape = elasticPop(selTime, 0.16) * a;

                // 1. Cobalt Folder Flap Opens Cleanly & Welcomingly (Zero Ugly Hollow Gap!)
                flap.rotation.x = 0.18 + popFlap * 0.22 + Math.sin(t * 1.65) * (0.015 + a * 0.022);

                // 2. Crisp Staggered Pop-Up Artboard Fan (Cleanly Layered, Zero Tembus, Zero Top Clipping!)
                sheets.forEach((s, i) => {
                    const fanSign = (i - 1); // -1 left, 0 center, +1 right
                    const popS = elasticPop(selTime, 0.04 + i * 0.07) * a;
                    s.mesh.position.y = s.baseY + popS * (0.24 + i * 0.08) + Math.sin(t * 1.85 + i * 1.1) * (0.014 + a * 0.026);
                    s.mesh.position.x = s.baseX + fanSign * popS * 0.18;
                    s.mesh.position.z = s.baseZ + popS * 0.04;
                    s.mesh.rotation.z = s.baseRz - fanSign * popS * 0.095 + Math.sin(t * 1.45 + i) * 0.018 * a;
                    s.mesh.rotation.x = s.baseRx + Math.cos(t * 1.55 + i * 0.9) * 0.018 * a;
                });

                // 3. Designer Cedar Pencil Clean Cohesive Pop-Out + Pure Axial Barrel Roll (Zero Cone Wobble!)
                const penRollArrive = (1 - Math.exp(-Math.max(0, selTime - 0.10) * 4.6)) * Math.PI * 2 * a;
                pencil.position.x = -2.04 - popPen * 0.12;
                pencil.position.y = 1.24 + popPen * 0.22 + Math.sin(t * 2.0) * (0.025 + a * 0.045);
                pencil.position.z = 0.46 + popPen * 0.14;
                pencil.scale.setScalar(0.96 + popPen * 0.07);
                pencil.rotation.set(0.06, 0.16, 0.30 + popPen * 0.05 + Math.sin(t * 1.4) * 0.035 * a);
                pencilSpinG.rotation.y = penRollArrive + Math.sin(t * 1.2) * 0.32 * a;

                // 4. Stacked Washi Rolls Stay Physically Grounded on Each Other (Brief Arrival Micro-Hop then Seated Cleanly!)
                const tapeHop = Math.abs(Math.sin(Math.max(0, selTime - 0.14) * 7.5)) * Math.exp(-Math.max(0, selTime - 0.14) * 4.2) * 0.07 * a;
                roll2.position.y = 0.35 + tapeHop;
                roll2.rotation.z = 0;
                roll2.rotation.y = 0.65 + popTape * 0.35;
                roll3.position.z = 0.56 + popTape * 0.06;
                roll3.rotation.z = -0.35 + Math.sin(t * 1.7) * 0.04 * a;
            }
        };
    }

    // =========================================================================
    // 3. UI/UX DESIGNER: REAL STUDIO TABLET (FIGMA PROTOTYPE FLOW) + SMARTPHONE MOCKUP + STYLUS + UX SKETCH!
    // =========================================================================
    function buildClipboardSculpture(item) {
        const root = new THREE.Group();
        const body = new THREE.Group();
        body.position.set(0, -0.02, 0);
        body.rotation.set(0.03, 0.08, 0);
        root.add(body);
        addCraftAO(body, 0.05, -1.255, 0.12, 5.4, 2.8);

        // 1. Procedural Bead-Blasted & Brushed CNC Anodized Aluminum Texture & Bump (Tablet, Stand & Dock!)
        const cAlum = document.createElement('canvas'); cAlum.width = 512; cAlum.height = 512;
        const aCtx = cAlum.getContext('2d');
        aCtx.fillStyle = '#D3D9E3'; aCtx.fillRect(0, 0, 512, 512);
        for (let y = 0; y < 512; y += 2) {
            aCtx.fillStyle = y % 4 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(28,34,52,0.065)';
            aCtx.fillRect(0, y, 512, 1);
        }
        for (let n = 0; n < 4200; n++) {
            aCtx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.09)' : 'rgba(20,26,42,0.06)';
            aCtx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
        }
        const alumTex = crispTex(cAlum);
        const alumMat = new THREE.MeshPhysicalMaterial({ map: alumTex, metalness: 0.80, roughness: 0.26, clearcoat: 0.24, bumpMap: alumTex, bumpScale: 0.006 });
        const alumDarkMat = new THREE.MeshPhysicalMaterial({ map: alumTex, color: 0x8E97A8, metalness: 0.78, roughness: 0.30, clearcoat: 0.20, bumpMap: alumTex, bumpScale: 0.006 });
        const slateFrameMat = new THREE.MeshPhysicalMaterial({ map: alumTex, color: 0x2B3040, metalness: 0.74, roughness: 0.28, clearcoat: 0.30, bumpMap: alumTex, bumpScale: 0.005 });
        const siliconePadMat = new THREE.MeshStandardMaterial({ color: 0x1A1C26, roughness: 0.88, bumpMap: clayBump, bumpScale: 0.006 });
        const glassBezelMat = new THREE.MeshPhysicalMaterial({ color: 0x12141C, roughness: 0.10, clearcoat: 0.96, clearcoatRoughness: 0.06 });

        // 2. Unified Razor-Slim CNC Studio Display Stand + Articulated Hinge + Pro Tablet!
        const tabletUnitG = new THREE.Group();
        body.add(tabletUnitG);
        // Ultra-Slim Silicone Anti-Slip Foot Pad directly under Aluminum Stand Foot
        const standPad = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(1.40, 0.96, 0.10, true), { depth: 0.010, bevelEnabled: false }).rotateX(-Math.PI / 2),
            siliconePadMat
        );
        standPad.position.set(-0.22, -1.255, -0.18); tabletUnitG.add(standPad);
        // Razor-Slim Chamfered Brushed-Aluminum Studio Stand Foot (Apple Studio Display Style!)
        const standBase = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(1.44, 1.00, 0.11, true), { depth: 0.026, bevelEnabled: true, bevelThickness: 0.008, bevelSize: 0.008, bevelSegments: 4 }).rotateX(-Math.PI / 2),
            alumMat
        );
        standBase.position.set(-0.22, -1.245, -0.18); tabletUnitG.add(standBase);
        // Sleek Tapered CNC Stand Riser Neck + Rear Hinge Pivot Knuckle
        const standArm = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.42, 1.24, 0.04, true), { depth: 0.034, bevelEnabled: true, bevelThickness: 0.007, bevelSize: 0.007, bevelSegments: 4 }),
            alumDarkMat
        );
        standArm.position.set(-0.22, -0.62, -0.34); standArm.rotation.x = 0.22; tabletUnitG.add(standArm);
        const hingeKnuckle = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.065, 0.50, 24).rotateZ(Math.PI / 2), chromeMat);
        hingeKnuckle.position.set(-0.22, -0.02, -0.14); tabletUnitG.add(hingeKnuckle);

        // 3. Razor-Slim Brushed-Aluminum Pro Studio Display Tablet (Zero Puffy Rim!)
        const tabletG = new THREE.Group();
        tabletG.position.set(-0.22, 0.14, -0.06);
        tabletG.rotation.x = -0.14;
        tabletUnitG.add(tabletG);

        // Helper: True Rounded-Corner Display Plane Geometry with Clean 0..1 UVs (Concentric OLED Corners!)
        function roundedScreenGeo(w, h, r) {
            const geo = new THREE.ShapeGeometry(roundedRectShape(w, h, r, true), 24);
            const pos = geo.attributes.position;
            const uv  = geo.attributes.uv;
            for (let i = 0; i < pos.count; i++) {
                uv.setXY(i, (pos.getX(i) / w) + 0.5, (pos.getY(i) / h) + 0.5);
            }
            return geo;
        }

        // Slim CNC Aluminum Unibody Chassis (Total thickness ~0.056 — crisp flagship tablet!)
        const tabShell = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(3.14, 2.14, 0.15, true), { depth: 0.036, bevelEnabled: true, bevelThickness: 0.010, bevelSize: 0.010, bevelSegments: 5, curveSegments: 24 }),
            alumMat
        );
        tabShell.position.z = -0.024; tabletG.add(tabShell);
        // Subtle Top-Edge Hardware Power & Volume Rocker Buttons + Magnetic Stylus Charging Strip
        const tabPwr = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.016, 0.026), chromeMat);
        tabPwr.position.set(1.16, 1.084, -0.006); tabletG.add(tabPwr);
        const tabVol1 = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.015, 0.024), chromeMat);
        tabVol1.position.set(0.86, 1.084, -0.006); tabletG.add(tabVol1);
        const tabVol2 = new THREE.Mesh(new THREE.BoxGeometry(0.13, 0.015, 0.024), chromeMat);
        tabVol2.position.set(0.69, 1.084, -0.006); tabletG.add(tabVol2);
        const magStrip = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.012, 0.024), siliconePadMat);
        magStrip.position.set(-0.12, 1.082, -0.006); tabletG.add(magStrip);

        // Flush Edge-to-Edge Uniform Black Front Glass Bezel + Precision Camera Lens Ring
        const tabBezel = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(3.06, 2.06, 0.12, true), { depth: 0.008, bevelEnabled: true, bevelThickness: 0.003, bevelSize: 0.003, bevelSegments: 3, curveSegments: 24 }),
            glassBezelMat
        );
        tabBezel.position.z = 0.020; tabletG.add(tabBezel);
        const camRing = new THREE.Mesh(new THREE.RingGeometry(0.014, 0.022, 20), chromeMat);
        camRing.position.set(0, 1.005, 0.034); tabletG.add(camRing);
        const camDot = new THREE.Mesh(new THREE.CircleGeometry(0.014, 16), new THREE.MeshStandardMaterial({ color: 0x1E2F5A, roughness: 0.08, metalness: 0.5 }));
        camDot.position.set(0, 1.005, 0.035); tabletG.add(camDot);

        // Ultra-Sharp 1536x1020 Authentic Figma UI/UX Prototyping Workspace (`Mobile_App_Prototype.fig` — Real Senior Product Designer Detail!)
        const cFig = document.createElement('canvas'); cFig.width = 1536; cFig.height = 1020;
        const fc = cFig.getContext('2d');
        fc.scale(1.5, 1.5); // draws in crisp 1024x680 logical coords at 1.5x retina DPI!

        // Figma Canvas Neutral Workspace Gray + Subtle Dot Grid
        fc.fillStyle = '#E6EAF0'; fc.fillRect(0, 0, 1024, 680);
        fc.fillStyle = 'rgba(28,24,41,0.12)';
        for (let gy = 72; gy < 680; gy += 24) {
            for (let gx = 190; gx < 824; gx += 24) fc.fillRect(gx, gy, 2, 2);
        }

        // Top Figma Toolbar (Measured Breadcrumb — Zero Overlap!)
        fc.fillStyle = '#1E2028'; fc.fillRect(0, 0, 1024, 52);
        fc.fillStyle = '#0D99FF'; fc.beginPath(); fc.roundRect(14, 10, 32, 32, 6); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 16px monospace'; fc.fillText('V', 24, 31);
        fc.fillStyle = '#9AA5BE'; fc.font = '600 15px monospace'; fc.fillText('#   □   P   T   💬', 60, 31);
        const bcPre = 'Kap Studio  /  ';
        const bcFile = 'Mobile_App_Prototype.fig';
        fc.font = '600 14px "DM Sans", sans-serif';
        const wPre = fc.measureText(bcPre).width;
        fc.font = '700 14.5px "DM Sans", sans-serif';
        const wFile = fc.measureText(bcFile).width;
        const bcStart = 512 - (wPre + wFile) / 2;
        fc.textAlign = 'left';
        fc.fillStyle = '#8C96AD'; fc.font = '600 14px "DM Sans", sans-serif'; fc.fillText(bcPre, bcStart, 31);
        fc.fillStyle = '#F4F7FC'; fc.font = '700 14.5px "DM Sans", sans-serif'; fc.fillText(bcFile, bcStart + wPre, 31);
        // Collaborator Avatar Chips
        fc.fillStyle = '#39A975'; fc.beginPath(); fc.arc(822, 26, 12, 0, Math.PI * 2); fc.fill();
        fc.fillStyle = '#FFE566'; fc.beginPath(); fc.arc(840, 26, 12, 0, Math.PI * 2); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 11px "DM Sans", sans-serif'; fc.fillText('K', 818, 30);
        fc.fillStyle = '#1C1829'; fc.fillText('A', 836, 30);
        // Share + Play Flow Buttons + Zoom Readout
        fc.fillStyle = '#0D99FF'; fc.beginPath(); fc.roundRect(862, 11, 76, 30, 7); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 13px "DM Sans", sans-serif'; fc.fillText('▶ Flow', 876, 30);
        fc.fillStyle = '#9AA5BE'; fc.font = '600 12.5px monospace'; fc.fillText('78%', 954, 30);

        // Left Layers & Assets Panel (`x = 0..186`)
        fc.fillStyle = '#FFFFFF'; fc.fillRect(0, 52, 186, 628);
        fc.fillStyle = '#D5DAE4'; fc.fillRect(185, 52, 1.5, 628);
        fc.fillStyle = '#1C1829'; fc.font = '700 12px monospace'; fc.fillText('LAYERS', 16, 78);
        fc.fillStyle = '#8C96AD'; fc.fillText('ASSETS', 86, 78);
        fc.fillStyle = '#E6EAF0'; fc.fillRect(0, 90, 185, 1.5);
        fc.fillStyle = '#52607A'; fc.font = '700 12px "DM Sans", sans-serif'; fc.fillText('▾  Mobile Prototype', 14, 112);
        fc.fillStyle = '#E6EAF0'; fc.fillRect(0, 124, 185, 1.5);
        const layers = [
            { icon: '#', txt: '01 / Discover', active: false, comp: false, ind: 0 },
            { icon: '❖', txt: 'Status_Bar', active: false, comp: true, ind: 1 },
            { icon: 'T', txt: 'Header_Title', active: false, comp: false, ind: 1 },
            { icon: '❖', txt: 'Hero_Card', active: true, comp: true, ind: 1 },
            { icon: '▪', txt: 'Filter_Pills', active: false, comp: false, ind: 1 },
            { icon: '▪', txt: 'Feature_Grid', active: false, comp: false, ind: 1 },
            { icon: '❖', txt: 'Tab_Bar', active: false, comp: true, ind: 1 },
            { icon: '#', txt: '02 / Detail', active: false, comp: false, ind: 0 },
            { icon: '❖', txt: 'Preview_Card', active: false, comp: true, ind: 1 },
            { icon: '▪', txt: 'Spec_Metrics', active: false, comp: false, ind: 1 },
            { icon: '❖', txt: 'CTA_Button', active: false, comp: true, ind: 1 }
        ];
        layers.forEach((ly, li) => {
            const yy = 152 + li * 31;
            if (ly.active) {
                fc.fillStyle = 'rgba(13, 153, 255, 0.14)'; fc.beginPath(); fc.roundRect(8, yy - 17, 170, 26, 5); fc.fill();
            }
            const xBase = 14 + ly.ind * 14;
            fc.fillStyle = ly.active ? '#0D99FF' : (ly.comp ? '#8B5CF6' : '#8C96AD');
            fc.font = '700 12px monospace'; fc.fillText(ly.icon, xBase, yy);
            fc.fillStyle = ly.active ? '#0D99FF' : (ly.comp ? '#6D28D9' : '#2C303E');
            fc.font = (ly.active ? '700 ' : '600 ') + '12.5px "DM Sans", sans-serif';
            fc.fillText(ly.txt, xBase + 16, yy);
        });
        // Bottom Local Variables Sync Strip
        fc.fillStyle = '#F5F7FA'; fc.fillRect(0, 626, 185, 54);
        fc.fillStyle = '#E6EAF0'; fc.fillRect(0, 626, 185, 1.5);
        fc.fillStyle = '#39A975'; fc.beginPath(); fc.arc(20, 653, 4.5, 0, Math.PI * 2); fc.fill();
        fc.fillStyle = '#2C303E'; fc.font = '700 11.5px monospace'; fc.fillText('48 vars · Synced', 32, 657);

        // Right Inspector Panel (`x = 830..1024` — Complete Design & Prototype Spec!)
        fc.fillStyle = '#FFFFFF'; fc.fillRect(830, 52, 194, 628);
        fc.fillStyle = '#D5DAE4'; fc.fillRect(830, 52, 1.5, 628);
        fc.fillStyle = '#1C1829'; fc.font = '700 12px monospace'; fc.fillText('DESIGN', 846, 78);
        fc.fillStyle = '#0D99FF'; fc.fillText('PROTOTYPE', 918, 78);
        fc.fillStyle = '#0D99FF'; fc.fillRect(916, 86, 72, 2.5);
        fc.fillStyle = '#E6EAF0'; fc.fillRect(831, 90, 193, 1.5);
        // Frame Position & Dimensions
        fc.fillStyle = '#6B7280'; fc.font = '700 11px monospace'; fc.fillText('FRAME', 846, 114);
        [['W 390', 846, 124], ['H 844', 928, 124], ['R 22', 846, 158], ['100%', 928, 158]].forEach(([lbl, bx, by]) => {
            fc.fillStyle = '#F3F5F8'; fc.beginPath(); fc.roundRect(bx, by, 76, 26, 5); fc.fill();
            fc.fillStyle = '#1C1829'; fc.font = '700 12px monospace'; fc.fillText(lbl, bx + 10, by + 17);
        });
        // Auto Layout Section
        fc.fillStyle = '#E6EAF0'; fc.fillRect(846, 198, 158, 1.2);
        fc.fillStyle = '#6B7280'; fc.font = '700 11px monospace'; fc.fillText('AUTO LAYOUT', 846, 220);
        [['↓ Gap 12', 846], ['⊞ Pad 16', 928]].forEach(([lbl, bx]) => {
            fc.fillStyle = '#F3F5F8'; fc.beginPath(); fc.roundRect(bx, 230, 76, 26, 5); fc.fill();
            fc.fillStyle = '#1C1829'; fc.font = '700 11.5px monospace'; fc.fillText(lbl, bx + 8, 247);
        });
        // Fill Tokens Section with Clean Right-Aligned Hex Codes (Zero Collision!)
        fc.fillStyle = '#E6EAF0'; fc.fillRect(846, 270, 158, 1.2);
        fc.fillStyle = '#6B7280'; fc.font = '700 11px monospace'; fc.fillText('FILL TOKENS', 846, 292);
        [['#2E67C8', 'Cobalt', '2E67C8'], ['#39A975', 'Jade', '39A975'], ['#FFE566', 'Butter', 'FFE566'], ['#1C1829', 'Ink', '1C1829']].forEach(([hex, nm, code], ti) => {
            const ty = 306 + ti * 34;
            fc.fillStyle = hex; fc.beginPath(); fc.roundRect(846, ty, 20, 20, 5); fc.fill();
            fc.strokeStyle = 'rgba(0,0,0,0.12)'; fc.lineWidth = 1; fc.stroke();
            fc.fillStyle = '#1C1829'; fc.font = '700 12px "DM Sans", sans-serif'; fc.fillText(nm, 874, ty + 14);
            fc.fillStyle = '#8C96AD'; fc.font = '600 10px monospace'; fc.textAlign = 'right'; fc.fillText('#' + code, 1006, ty + 14);
            fc.textAlign = 'left';
        });
        // Prototype Interaction Spec Card
        fc.fillStyle = '#E6EAF0'; fc.fillRect(846, 452, 158, 1.2);
        fc.fillStyle = '#6B7280'; fc.font = '700 11px monospace'; fc.fillText('INTERACTION', 846, 474);
        fc.fillStyle = '#EEF5FF'; fc.beginPath(); fc.roundRect(846, 486, 160, 76, 8); fc.fill();
        fc.strokeStyle = 'rgba(13, 153, 255, 0.25)'; fc.lineWidth = 1.5; fc.stroke();
        fc.fillStyle = '#0D99FF'; fc.font = '700 12.5px monospace'; fc.fillText('On Tap  →  02', 858, 510);
        fc.fillStyle = '#2C303E'; fc.font = '600 11.5px "DM Sans", sans-serif'; fc.fillText('Smart Animate', 858, 530);
        fc.fillStyle = '#6B7280'; fc.font = '600 11px monospace'; fc.fillText('Spring · 300ms', 858, 548);
        // Export Action Strip (Cleanly Centered!)
        fc.fillStyle = '#F3F5F8'; fc.beginPath(); fc.roundRect(846, 584, 160, 32, 7); fc.fill();
        fc.fillStyle = '#1C1829'; fc.font = '700 12px "DM Sans", sans-serif'; fc.textAlign = 'center';
        fc.fillText('Export 2x PNG  ↓', 926, 604);
        fc.textAlign = 'left';

        // CENTER CANVAS: Artboard 1 (`01 / Discover`) — Clipped Cleanly inside Rounded Frame + Perfect Margins!
        fc.fillStyle = '#0D99FF'; fc.font = '700 13.5px monospace'; fc.fillText('01 / Discover', 224, 96);
        fc.fillStyle = 'rgba(24, 30, 52, 0.10)'; fc.beginPath(); fc.roundRect(230, 114, 240, 512, 24); fc.fill();
        fc.save();
        fc.beginPath(); fc.roundRect(224, 106, 240, 512, 24); fc.clip();
        fc.fillStyle = '#F7F9FC'; fc.fillRect(224, 106, 240, 512);
        // Mini Status Bar inside Artboard 1
        fc.fillStyle = '#14161F'; fc.beginPath(); fc.roundRect(310, 118, 68, 12, 6); fc.fill();
        fc.font = '700 10px "DM Sans", sans-serif'; fc.fillText('9:41', 244, 128);
        fc.fillRect(426, 120, 16, 8);
        // Header + Category Chips
        fc.fillStyle = '#1C1829'; fc.font = '800 17px "Syne", sans-serif'; fc.fillText('Discover', 240, 158);
        fc.fillStyle = '#FFE566'; fc.beginPath(); fc.arc(438, 152, 11, 0, Math.PI * 2); fc.fill();
        fc.fillStyle = '#1C1829'; fc.font = '700 10px "DM Sans", sans-serif'; fc.textAlign = 'center'; fc.fillText('K', 438, 156); fc.textAlign = 'left';
        // Filter Chips (`All`, `UI Kit`, `Motion`)
        fc.fillStyle = '#1C1829'; fc.beginPath(); fc.roundRect(240, 170, 42, 20, 10); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 10px "DM Sans", sans-serif'; fc.fillText('All', 254, 184);
        fc.fillStyle = '#E8EDF5'; fc.beginPath(); fc.roundRect(288, 170, 52, 20, 10); fc.fill();
        fc.beginPath(); fc.roundRect(346, 170, 56, 20, 10); fc.fill();
        fc.fillStyle = '#4A5568'; fc.fillText('UI Kit', 298, 184); fc.fillText('Motion', 356, 184);
        // Featured Cobalt Hero Card inside Artboard 1 (Generous Padding — Zero Edge Touch!)
        const cGrad1 = fc.createLinearGradient(240, 200, 448, 340);
        cGrad1.addColorStop(0, '#2E67C8'); cGrad1.addColorStop(1, '#1E4A9E');
        fc.fillStyle = cGrad1; fc.beginPath(); fc.roundRect(240, 200, 208, 140, 16); fc.fill();
        fc.fillStyle = '#FFE566'; fc.beginPath(); fc.roundRect(254, 214, 68, 20, 10); fc.fill();
        fc.fillStyle = '#1C1829'; fc.font = '700 9.5px monospace'; fc.fillText('UI KIT V3', 262, 228);
        fc.fillStyle = '#FFFFFF'; fc.font = '800 14.5px "Syne", sans-serif'; fc.fillText('Design System', 254, 265);
        fc.fillStyle = 'rgba(255,255,255,0.82)'; fc.font = '600 9.5px "DM Sans", sans-serif'; fc.fillText('48 components · Auto Layout', 254, 284);
        fc.fillStyle = 'rgba(255,255,255,0.22)'; fc.beginPath(); fc.roundRect(254, 304, 178, 7, 3.5); fc.fill();
        fc.fillStyle = '#FFE566'; fc.beginPath(); fc.roundRect(254, 304, 138, 7, 3.5); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 9px monospace'; fc.fillText('78% READY', 254, 328);
        // Redline Spacing Callout (`16px`)
        fc.fillStyle = '#FF4D6D'; fc.fillRect(344, 340, 2, 18);
        fc.beginPath(); fc.roundRect(352, 340, 34, 17, 4); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 10px monospace'; fc.fillText('16px', 356, 352);
        // Mini Interactive Toggle Row
        fc.fillStyle = '#FFFFFF'; fc.beginPath(); fc.roundRect(240, 358, 208, 44, 12); fc.fill();
        fc.strokeStyle = 'rgba(28,24,41,0.08)'; fc.lineWidth = 1.5; fc.stroke();
        fc.fillStyle = '#1C1829'; fc.font = '700 11.5px "DM Sans", sans-serif'; fc.fillText('Dark Prototype', 254, 384);
        fc.fillStyle = '#39A975'; fc.beginPath(); fc.roundRect(398, 370, 36, 20, 10); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.beginPath(); fc.arc(424, 380, 7.5, 0, Math.PI * 2); fc.fill();
        // Two Rich Bottom Cards (`Tokens` + `Flows`)
        fc.fillStyle = '#D9E8BD'; fc.beginPath(); fc.roundRect(240, 412, 98, 122, 14); fc.fill();
        [['#2E67C8', 254, 426], ['#39A975', 274, 426], ['#FFE566', 254, 446], ['#1C1829', 274, 446]].forEach(([hx, sx, sy]) => {
            fc.fillStyle = hx; fc.beginPath(); fc.roundRect(sx, sy, 16, 16, 4); fc.fill();
        });
        fc.fillStyle = '#1C1829'; fc.font = '700 12.5px "DM Sans", sans-serif'; fc.fillText('Tokens', 254, 496);
        fc.fillStyle = '#4A5D3B'; fc.font = '600 9.5px monospace'; fc.fillText('24 styles', 254, 514);

        fc.fillStyle = '#FFE566'; fc.beginPath(); fc.roundRect(350, 412, 98, 122, 14); fc.fill();
        fc.strokeStyle = '#1C1829'; fc.lineWidth = 2;
        fc.strokeRect(364, 428, 22, 18); fc.strokeRect(408, 444, 22, 18);
        fc.beginPath(); fc.moveTo(386, 437); fc.lineTo(408, 453); fc.stroke();
        fc.fillStyle = '#2E67C8'; fc.beginPath(); fc.arc(386, 437, 3.5, 0, Math.PI * 2); fc.fill();
        fc.fillStyle = '#1C1829'; fc.font = '700 12.5px "DM Sans", sans-serif'; fc.fillText('Flows', 364, 496);
        fc.fillStyle = '#6E5A14'; fc.font = '600 9.5px monospace'; fc.fillText('12 screens', 364, 514);

        // Mini Bottom Tab Bar inside Artboard 1 (Clipped cleanly to rounded bottom!)
        fc.fillStyle = '#FFFFFF'; fc.fillRect(224, 548, 240, 70);
        fc.fillStyle = '#E6EAF0'; fc.fillRect(224, 548, 240, 1.2);
        ['Home', 'Kit', 'Save', 'Me'].forEach((lbl, idx) => {
            const tx = 258 + idx * 56;
            fc.fillStyle = idx === 0 ? '#2E67C8' : '#B6C0D2';
            fc.beginPath(); fc.arc(tx, 568, 6.5, 0, Math.PI * 2); fc.fill();
            fc.font = '700 8.5px "DM Sans", sans-serif'; fc.textAlign = 'center';
            fc.fillText(lbl, tx, 588);
        });
        fc.textAlign = 'left';
        fc.fillStyle = '#1C1829'; fc.beginPath(); fc.roundRect(310, 604, 68, 4, 2); fc.fill();
        fc.restore();
        // Crisp Figma Selection Border & Corner Handles on Artboard 1
        fc.strokeStyle = '#0D99FF'; fc.lineWidth = 2.5;
        fc.beginPath(); fc.roundRect(224, 106, 240, 512, 24); fc.stroke();
        [[224,106],[464,106],[224,618],[464,618]].forEach(([hx, hy]) => {
            fc.fillStyle = '#FFFFFF'; fc.fillRect(hx - 5, hy - 5, 10, 10);
            fc.strokeStyle = '#0D99FF'; fc.lineWidth = 2; fc.strokeRect(hx - 5, hy - 5, 10, 10);
        });

        // CENTER CANVAS: Artboard 2 (`02 / Detail`) — Clipped Cleanly + Measured Tag Pills (Zero Overflow!)
        fc.fillStyle = '#6B7280'; fc.font = '700 13.5px monospace'; fc.fillText('02 / Detail', 548, 96);
        fc.fillStyle = 'rgba(24, 30, 52, 0.09)'; fc.beginPath(); fc.roundRect(554, 114, 240, 512, 24); fc.fill();
        fc.save();
        fc.beginPath(); fc.roundRect(548, 106, 240, 512, 24); fc.clip();
        fc.fillStyle = '#FFFFFF'; fc.fillRect(548, 106, 240, 512);
        // Top Status + Nav Bar (`←   Case Study   ★`)
        fc.fillStyle = '#14161F'; fc.beginPath(); fc.roundRect(634, 118, 68, 12, 6); fc.fill();
        fc.fillStyle = '#1C1829'; fc.font = '700 13px "DM Sans", sans-serif';
        fc.fillText('←', 566, 152);
        fc.textAlign = 'center'; fc.fillText('Case Study', 668, 152);
        fc.textAlign = 'left'; fc.fillStyle = '#2E67C8'; fc.fillText('★', 756, 152);
        // Detailed Showcase Hero Preview Card
        fc.fillStyle = '#D9E8BD'; fc.beginPath(); fc.roundRect(564, 166, 208, 172, 16); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.beginPath(); fc.roundRect(580, 184, 176, 134, 12); fc.fill();
        fc.fillStyle = '#39A975'; fc.beginPath(); fc.roundRect(592, 196, 70, 18, 9); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 9px monospace'; fc.fillText('98% SCORE', 598, 209);
        fc.fillStyle = '#1C1829'; fc.font = '800 12.5px "Syne", sans-serif'; fc.fillText('UX Metrics', 592, 236);
        [36, 52, 44, 62, 56, 72].forEach((bh, bi) => {
            fc.fillStyle = bi === 5 ? '#2E67C8' : (bi === 3 ? '#39A975' : '#D8E1EE');
            fc.beginPath(); fc.roundRect(594 + bi * 24, 306 - bh, 16, bh, 4); fc.fill();
        });
        // Real Typography Title + Dynamically Measured Tag Pills (Zero Overflow!)
        fc.fillStyle = '#1C1829'; fc.font = '800 14px "Syne", sans-serif'; fc.fillText('Kap Mobile UI Kit', 566, 366);
        let tagX = 566;
        fc.font = '700 9.5px "DM Sans", sans-serif';
        [['Figma', '#EEF5FF', '#2E67C8'], ['Auto Layout', '#E9F8F0', '#238558'], ['v3.2', '#FFF6CC', '#7A5B00']].forEach(([tg, bg, fg]) => {
            const tw = Math.ceil(fc.measureText(tg).width) + 16;
            fc.fillStyle = bg; fc.beginPath(); fc.roundRect(tagX, 378, tw, 20, 10); fc.fill();
            fc.fillStyle = fg; fc.fillText(tg, tagX + 8, 392);
            tagX += tw + 6;
        });
        fc.fillStyle = '#52607A'; fc.font = '500 11px "DM Sans", sans-serif';
        fc.fillText('Modular mobile components built', 566, 422);
        fc.fillText('for rapid interactive prototyping', 566, 439);
        fc.fillText('with full dark-mode token parity.', 566, 456);
        // Real Metric Strip (`48 Items · 12 Flows · 4.9★`)
        fc.fillStyle = '#F5F7FA'; fc.beginPath(); fc.roundRect(566, 474, 204, 48, 12); fc.fill();
        [['48', 'Items', 598], ['12', 'Flows', 668], ['4.9★', 'Rating', 738]].forEach(([val, lbl, mx]) => {
            fc.textAlign = 'center';
            fc.fillStyle = '#1C1829'; fc.font = '800 13px "Syne", sans-serif'; fc.fillText(val, mx, 496);
            fc.fillStyle = '#6B7280'; fc.font = '600 9.5px "DM Sans", sans-serif'; fc.fillText(lbl, mx, 512);
        });
        fc.textAlign = 'left';
        // Crisp Primary CTA Button
        fc.fillStyle = '#1C1829'; fc.beginPath(); fc.roundRect(566, 538, 204, 44, 22); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 13.5px "DM Sans", sans-serif'; fc.textAlign = 'center';
        fc.fillText('Open Prototype  →', 668, 565);
        fc.textAlign = 'left';
        fc.fillStyle = '#1C1829'; fc.beginPath(); fc.roundRect(634, 604, 68, 4, 2); fc.fill();
        fc.restore();
        fc.strokeStyle = 'rgba(28,24,41,0.16)'; fc.lineWidth = 2;
        fc.beginPath(); fc.roundRect(548, 106, 240, 512, 24); fc.stroke();

        // Signature Figma Blue Curved Prototype Flow Noodle Arrow + Live Cursor + Comment Pin!
        fc.strokeStyle = '#0D99FF'; fc.lineWidth = 3.5;
        fc.beginPath(); fc.moveTo(448, 270); fc.bezierCurveTo(502, 270, 496, 224, 544, 224); fc.stroke();
        fc.fillStyle = '#FFFFFF'; fc.beginPath(); fc.arc(448, 270, 6.5, 0, Math.PI * 2); fc.fill(); fc.stroke();
        fc.fillStyle = '#0D99FF'; fc.beginPath(); fc.moveTo(548, 224); fc.lineTo(534, 215); fc.lineTo(534, 233); fc.closePath(); fc.fill();
        // Live Collaborator Cursor Pill (`Kap.`)
        fc.fillStyle = '#39A975';
        fc.beginPath(); fc.moveTo(492, 310); fc.lineTo(500, 332); fc.lineTo(506, 322); fc.lineTo(516, 318); fc.closePath(); fc.fill();
        fc.beginPath(); fc.roundRect(510, 324, 46, 22, 11); fc.fill();
        fc.fillStyle = '#FFFFFF'; fc.font = '700 11.5px "DM Sans", sans-serif'; fc.fillText('Kap.', 520, 339);
        // Subtle Studio Glass Reflection Sheen
        const tSheen = fc.createLinearGradient(0, 0, 1024, 680);
        tSheen.addColorStop(0.0, 'rgba(255,255,255,0.09)');
        tSheen.addColorStop(0.32, 'rgba(255,255,255,0.0)');
        tSheen.addColorStop(1.0, 'rgba(18,22,40,0.04)');
        fc.fillStyle = tSheen; fc.fillRect(0, 0, 1024, 680);

        const figTex = crispTex(cFig);
        const tabScreen = new THREE.Mesh(
            roundedScreenGeo(2.94, 1.94, 0.075),
            new THREE.MeshPhysicalMaterial({ map: figTex, emissiveMap: figTex, emissive: 0xF0F5FF, emissiveIntensity: 0.24, roughness: 0.26, clearcoat: 0.34, clearcoatRoughness: 0.28 })
        );
        tabScreen.position.z = 0.035;
        tabletG.add(tabScreen);
        // Subtle Real Display Light Spill positioned low toward Stylus & Desk (Zero Specular Dot Glare on Tablet Screen!)
        const uiScreenLight = new THREE.PointLight(0xCFE4FF, 0, 3.6, 1.9);
        uiScreenLight.position.set(0.15, -0.58, 1.25);
        body.add(uiScreenLight);

        // 4. Razor-Slim Flagship Natural-Titanium Smartphone (Concentric Rounded OLED Corners + Smooth High-Seg Curves!)
        const phoneStandG = new THREE.Group();
        phoneStandG.position.set(1.66, -0.30, 0.56);
        phoneStandG.rotation.set(-0.10, -0.32, 0);
        body.add(phoneStandG);

        // Sleek Low-Profile Aluminum Cradle Base + Anti-Slip Pad + Rear Backrest Lip + Subtle LED
        const pDockPad = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.76, 0.46, 0.09, true), { depth: 0.010, bevelEnabled: false, curveSegments: 20 }).rotateX(-Math.PI / 2),
            siliconePadMat
        );
        pDockPad.position.set(0, -0.972, -0.02); phoneStandG.add(pDockPad);
        const pDock = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.80, 0.50, 0.10, true), { depth: 0.036, bevelEnabled: true, bevelThickness: 0.009, bevelSize: 0.009, bevelSegments: 4, curveSegments: 20 }).rotateX(-Math.PI / 2),
            alumMat
        );
        pDock.position.set(0, -0.96, -0.02); phoneStandG.add(pDock);
        const pDockBackLip = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.14, 0.026), alumDarkMat);
        pDockBackLip.position.set(0, -0.88, -0.14); pDockBackLip.rotation.x = -0.14; phoneStandG.add(pDockBackLip);
        const pDockLed = new THREE.Mesh(
            new THREE.SphereGeometry(0.012, 12, 10),
            new THREE.MeshStandardMaterial({ color: 0x5CE0C4, emissive: 0x39A975, emissiveIntensity: 1.5, roughness: 0.2 })
        );
        pDockLed.position.set(0, -0.938, 0.238); phoneStandG.add(pDockLed);

        // Floating Razor-Slim Flagship Smartphone Unit (Brushed Natural Titanium Outer Rail + Concentric Rounded OLED!)
        const phoneG = new THREE.Group();
        phoneStandG.add(phoneG);

        const phoneRailMat = new THREE.MeshPhysicalMaterial({ map: alumTex, color: 0xBDC5D2, metalness: 0.84, roughness: 0.22, clearcoat: 0.28, bumpMap: alumTex, bumpScale: 0.004 });
        const pBody = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.92, 1.86, 0.165, true), { depth: 0.044, bevelEnabled: true, bevelThickness: 0.011, bevelSize: 0.010, bevelSegments: 6, curveSegments: 28 }),
            phoneRailMat
        );
        pBody.position.z = -0.024; phoneG.add(pBody);
        const pGlassFrame = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(0.875, 1.815, 0.142, true), { depth: 0.008, bevelEnabled: true, bevelThickness: 0.003, bevelSize: 0.003, bevelSegments: 4, curveSegments: 28 }),
            glassBezelMat
        );
        pGlassFrame.position.z = 0.023; phoneG.add(pGlassFrame);
        // Precision Side Hardware Buttons (Power + Action + Volume Up/Down)
        const pSideBtn = new THREE.Mesh(new THREE.BoxGeometry(0.014, 0.22, 0.022), chromeMat);
        pSideBtn.position.set(0.474, 0.24, 0); phoneG.add(pSideBtn);
        [-0.474].forEach((lx) => {
            const act = new THREE.Mesh(new THREE.BoxGeometry(0.013, 0.08, 0.020), chromeMat); act.position.set(lx, 0.50, 0); phoneG.add(act);
            const v1  = new THREE.Mesh(new THREE.BoxGeometry(0.013, 0.14, 0.020), chromeMat); v1.position.set(lx, 0.30, 0); phoneG.add(v1);
            const v2  = new THREE.Mesh(new THREE.BoxGeometry(0.013, 0.14, 0.020), chromeMat); v2.position.set(lx, 0.10, 0); phoneG.add(v2);
        });

        // Razor-Sharp 512x1024 Retina Live Mobile App Screen (Rich Synced Product UI — Zero Placeholder Shapes!)
        const cPh = document.createElement('canvas'); cPh.width = 512; cPh.height = 1024;
        const pc = cPh.getContext('2d');
        pc.scale(512 / 384, 1024 / 768);
        pc.fillStyle = '#F7F9FC'; pc.fillRect(0, 0, 384, 768);
        // Status Bar: Time + Dynamic Island + Signal/Battery Icons
        pc.fillStyle = '#14161F'; pc.beginPath(); pc.roundRect(132, 24, 120, 26, 13); pc.fill();
        pc.fillStyle = '#2B3654'; pc.beginPath(); pc.arc(228, 37, 5.5, 0, Math.PI * 2); pc.fill();
        pc.fillStyle = '#14161F'; pc.font = '700 17px "DM Sans", sans-serif'; pc.fillText('9:41', 36, 43);
        for (let sb = 0; sb < 4; sb++) pc.fillRect(280 + sb * 7, 39 - sb * 2.8, 4, 5.5 + sb * 2.8);
        pc.strokeStyle = '#14161F'; pc.lineWidth = 2; pc.strokeRect(316, 29, 30, 15);
        pc.fillRect(319, 32, 22, 9); pc.fillRect(347, 33, 3, 7);
        // App Title, Subtitle & Avatar with Online Indicator
        pc.fillStyle = '#1C1829'; pc.font = '800 28px "Syne", sans-serif'; pc.fillText('Discover', 28, 98);
        pc.fillStyle = '#6B7280'; pc.font = '600 13.5px "DM Sans", sans-serif'; pc.fillText('Kap. Design Library', 28, 118);
        pc.fillStyle = '#FFE566'; pc.beginPath(); pc.arc(332, 96, 21, 0, Math.PI * 2); pc.fill();
        pc.strokeStyle = '#1C1829'; pc.lineWidth = 2.2; pc.stroke();
        pc.fillStyle = '#1C1829'; pc.font = '800 18px "Syne", sans-serif'; pc.fillText('K', 325, 102);
        pc.fillStyle = '#39A975'; pc.beginPath(); pc.arc(348, 112, 6, 0, Math.PI * 2); pc.fill();
        pc.strokeStyle = '#F7F9FC'; pc.lineWidth = 2; pc.stroke();
        // Filter Chips Row (`All`, `UI Kit`, `Motion`, `Icons`)
        const phChips = [['All', 28, 56, true], ['UI Kit', 92, 76, false], ['Motion', 176, 84, false], ['Icons', 268, 72, false]];
        phChips.forEach(([lbl, cx, cw, act]) => {
            pc.fillStyle = act ? '#1C1829' : '#E9EEF6';
            pc.beginPath(); pc.roundRect(cx, 134, cw, 30, 15); pc.fill();
            pc.fillStyle = act ? '#FFFFFF' : '#4A5568';
            pc.font = '700 13.5px "DM Sans", sans-serif'; pc.textAlign = 'center';
            pc.fillText(lbl, cx + cw / 2, 154);
        });
        pc.textAlign = 'left';
        // Featured Cobalt Gradient App Card
        pc.fillStyle = 'rgba(46, 103, 200, 0.16)'; pc.beginPath(); pc.roundRect(30, 186, 324, 204, 24); pc.fill();
        const pGrad = pc.createLinearGradient(26, 178, 358, 382);
        pGrad.addColorStop(0, '#2E67C8'); pGrad.addColorStop(1, '#1E4A9E');
        pc.fillStyle = pGrad; pc.beginPath(); pc.roundRect(26, 178, 332, 204, 24); pc.fill();
        pc.fillStyle = '#FFE566'; pc.beginPath(); pc.roundRect(46, 198, 104, 28, 14); pc.fill();
        pc.fillStyle = '#1C1829'; pc.font = '700 13px monospace'; pc.fillText('UI KIT V3', 60, 217);
        pc.fillStyle = 'rgba(255,255,255,0.90)'; pc.font = '700 12.5px monospace'; pc.textAlign = 'right'; pc.fillText('78% READY', 338, 217); pc.textAlign = 'left';
        pc.fillStyle = '#FFFFFF'; pc.font = '800 21.5px "Syne", sans-serif'; pc.fillText('Design System', 46, 265);
        pc.fillStyle = 'rgba(255,255,255,0.84)'; pc.font = '600 14.5px "DM Sans", sans-serif'; pc.fillText('48 components · Auto Layout', 46, 294);
        pc.fillStyle = 'rgba(255,255,255,0.24)'; pc.beginPath(); pc.roundRect(46, 326, 288, 10, 5); pc.fill();
        pc.fillStyle = '#FFE566'; pc.beginPath(); pc.roundRect(46, 326, 224, 10, 5); pc.fill();
        pc.fillStyle = 'rgba(255,255,255,0.75)'; pc.font = '600 12.5px monospace'; pc.fillText('Updated 2m ago  ·  Figma Sync', 46, 362);
        // Interactive Toggle Row with Subtitle
        pc.fillStyle = '#FFFFFF'; pc.beginPath(); pc.roundRect(26, 400, 332, 82, 20); pc.fill();
        pc.strokeStyle = 'rgba(28,24,41,0.09)'; pc.lineWidth = 2; pc.stroke();
        pc.fillStyle = '#1C1829'; pc.font = '700 17.5px "DM Sans", sans-serif'; pc.fillText('Dark Prototype', 46, 434);
        pc.fillStyle = '#6B7280'; pc.font = '500 13px "DM Sans", sans-serif'; pc.fillText('Sync live theme tokens', 46, 458);
        pc.fillStyle = '#39A975'; pc.beginPath(); pc.roundRect(274, 424, 62, 34, 17); pc.fill();
        pc.fillStyle = '#FFFFFF'; pc.beginPath(); pc.arc(319, 441, 13, 0, Math.PI * 2); pc.fill();
        // Two Rich Bottom Feature Cards (`Tokens` 4-swatch grid + `Flows` node-link diagram!)
        pc.fillStyle = '#D9E8BD'; pc.beginPath(); pc.roundRect(26, 498, 158, 152, 20); pc.fill();
        [['#2E67C8', 46, 518], ['#39A975', 76, 518], ['#FFE566', 46, 548], ['#1C1829', 76, 548]].forEach(([hx, sx, sy]) => {
            pc.fillStyle = hx; pc.beginPath(); pc.roundRect(sx, sy, 24, 24, 6); pc.fill();
        });
        pc.fillStyle = '#1C1829'; pc.font = '800 19px "Syne", sans-serif'; pc.fillText('Tokens', 46, 610);
        pc.fillStyle = '#4A5D3B'; pc.font = '600 13px monospace'; pc.fillText('24 styles', 46, 632);

        pc.fillStyle = '#FFE566'; pc.beginPath(); pc.roundRect(200, 498, 158, 152, 20); pc.fill();
        pc.strokeStyle = '#1C1829'; pc.lineWidth = 3;
        pc.beginPath(); pc.roundRect(220, 520, 34, 26, 6); pc.stroke();
        pc.beginPath(); pc.roundRect(284, 542, 34, 26, 6); pc.stroke();
        pc.beginPath(); pc.moveTo(254, 533); pc.lineTo(284, 555); pc.stroke();
        pc.fillStyle = '#2E67C8'; pc.beginPath(); pc.arc(254, 533, 5, 0, Math.PI * 2); pc.fill();
        pc.fillStyle = '#1C1829'; pc.font = '800 19px "Syne", sans-serif'; pc.fillText('Flows', 220, 610);
        pc.fillStyle = '#6E5A14'; pc.font = '600 13px monospace'; pc.fillText('12 screens', 220, 632);
        // Bottom Tab Bar with Labels + Home Indicator + Subtle Glass Sheen
        pc.fillStyle = '#FFFFFF'; pc.fillRect(0, 668, 384, 100);
        pc.fillStyle = '#E6EAF0'; pc.fillRect(0, 668, 384, 1.5);
        [['Home', 64], ['Library', 148], ['Saved', 236], ['Profile', 320]].forEach(([lbl, tx], ti) => {
            pc.fillStyle = ti === 0 ? '#2E67C8' : '#B6C0D2';
            pc.beginPath(); pc.arc(tx, 696, 9.5, 0, Math.PI * 2); pc.fill();
            pc.font = '700 11.5px "DM Sans", sans-serif'; pc.textAlign = 'center';
            pc.fillText(lbl, tx, 722);
        });
        pc.textAlign = 'left';
        pc.fillStyle = '#1C1829'; pc.beginPath(); pc.roundRect(128, 744, 128, 6.5, 3.25); pc.fill();
        const pSheen = pc.createLinearGradient(0, 0, 384, 768);
        pSheen.addColorStop(0.0, 'rgba(255,255,255,0.10)'); pSheen.addColorStop(0.35, 'rgba(255,255,255,0)');
        pc.fillStyle = pSheen; pc.fillRect(0, 0, 384, 768);

        const phTex = crispTex(cPh);
        const phScreen = new THREE.Mesh(
            roundedScreenGeo(0.815, 1.755, 0.115),
            new THREE.MeshPhysicalMaterial({ map: phTex, emissiveMap: phTex, emissive: 0xF0F5FF, emissiveIntensity: 0.28, roughness: 0.24, clearcoat: 0.36, clearcoatRoughness: 0.26 })
        );
        phScreen.position.z = 0.036;
        phoneG.add(phScreen);

        // 5. Precision Machined Apple-Pencil-Pro Studio Stylus (100% Seamless Flush Tapered Nib — Zero Broken Arrowhead!)
        const cSty = document.createElement('canvas'); cSty.width = 512; cSty.height = 512;
        const stx = cSty.getContext('2d');
        stx.fillStyle = '#F5F6F8'; stx.fillRect(0, 0, 512, 512);
        // Subtle soft-touch matte polymer micro-speckle + ergonomic grip band
        for (let i = 0; i < 2600; i++) {
            stx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.22)' : 'rgba(28,32,48,0.035)';
            stx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
        }
        stx.fillStyle = '#EAECEF'; stx.fillRect(0, 38, 512, 118); // soft-touch finger grip zone near tip
        stx.fillStyle = 'rgba(28,32,48,0.12)'; stx.fillRect(0, 156, 512, 2.5);
        // Lengthwise Laser Engraving (`KAP STYLUS PRO`)
        stx.save();
        stx.translate(256, 310);
        stx.rotate(-Math.PI / 2);
        stx.fillStyle = 'rgba(28, 32, 48, 0.42)';
        stx.font = '700 18px monospace';
        stx.textAlign = 'center'; stx.textBaseline = 'middle';
        stx.fillText('KAP STYLUS  ·  PRO', 0, 0);
        stx.restore();
        const styTex = crispTex(cSty);
        const styBodyMat = new THREE.MeshPhysicalMaterial({ map: styTex, roughness: 0.28, clearcoat: 0.48, bumpMap: clayBump, bumpScale: 0.004 });
        const styTipMat  = new THREE.MeshPhysicalMaterial({ color: 0xF3F4F6, roughness: 0.30, clearcoat: 0.42 });
        const styNibMat  = new THREE.MeshPhysicalMaterial({ color: 0xD4D9E2, roughness: 0.38, clearcoat: 0.24 });

        const stylusG = new THREE.Group();
        stylusG.position.set(-0.34, -1.19, 0.78);
        stylusG.rotation.set(0, -0.10, Math.PI / 2);
        // Main Cylindrical Barrel (y = -0.85 .. +0.85, r = 0.054)
        const styBarrel = new THREE.Mesh(new THREE.CylinderGeometry(0.054, 0.054, 1.70, 32), styBodyMat);
        styBarrel.rotation.y = Math.PI * 0.5;
        stylusG.add(styBarrel);
        // Seamless Precision Tapered Cone Frustum (r = 0.054 at y=0.85 -> r = 0.017 at y=1.07)
        const styCone = new THREE.Mesh(new THREE.CylinderGeometry(0.017, 0.054, 0.22, 28), styTipMat);
        styCone.position.y = 0.96; stylusG.add(styCone);
        // Subtle Machined Collar Ring Seam between Barrel & Replaceable Tip
        const stySeam = new THREE.Mesh(new THREE.TorusGeometry(0.0175, 0.0022, 8, 24).rotateX(Math.PI / 2), alumDarkMat);
        stySeam.position.y = 1.07; stylusG.add(stySeam);
        // Flush Replaceable Polymer Nib (r = 0.017 at y=1.07 -> r = 0.008 at y=1.135) + Smooth Rounded Tip Dome!
        const styNib = new THREE.Mesh(new THREE.CylinderGeometry(0.008, 0.017, 0.065, 24), styNibMat);
        styNib.position.y = 1.1025; stylusG.add(styNib);
        const styTipBall = new THREE.Mesh(new THREE.SphereGeometry(0.008, 16, 12), styNibMat);
        styTipBall.position.y = 1.135; stylusG.add(styTipBall);
        // Dual Precision Brushed-Chrome Accent Rings + Rounded End Cap
        const styBand1 = new THREE.Mesh(new THREE.CylinderGeometry(0.0555, 0.0555, 0.052, 28), chromeMat);
        styBand1.position.y = -0.73; stylusG.add(styBand1);
        const styBand2 = new THREE.Mesh(new THREE.CylinderGeometry(0.0552, 0.0552, 0.016, 28), alumDarkMat);
        styBand2.position.y = -0.785; stylusG.add(styBand2);
        const styCap = new THREE.Mesh(new THREE.SphereGeometry(0.054, 24, 16, 0, Math.PI * 2, Math.PI / 2, Math.PI / 2), styTipMat);
        styCap.position.y = -0.85; stylusG.add(styCap);
        body.add(stylusG);

        // 6. Tactile 3-Card Cotton-Rag UX Wireframe Sketch Deck + Yellow Sticky Tab + Brass Paperclip!
        const sketchCard = new THREE.Group();
        sketchCard.position.set(-1.92, -1.24, 0.24);
        sketchCard.rotation.y = 0.22;

        // Bottom Fanned Card 1 (Warm Sage-Cream Cardstock)
        const deckBase1 = new THREE.Mesh(
            new THREE.BoxGeometry(1.06, 0.018, 1.36),
            new THREE.MeshStandardMaterial({ color: 0xE6EBD8, roughness: 0.82, bumpMap: paperBump, bumpScale: 0.009 })
        );
        deckBase1.position.set(-0.04, -0.022, 0.02); deckBase1.rotation.y = 0.09; sketchCard.add(deckBase1);
        // Middle Fanned Card 2 (Warm Cream Cardstock + Butter Sticky Tab Peeking Right!)
        const deckBase2 = new THREE.Mesh(
            new THREE.BoxGeometry(1.06, 0.018, 1.36),
            new THREE.MeshStandardMaterial({ color: 0xEFE7D6, roughness: 0.80, bumpMap: paperBump, bumpScale: 0.009 })
        );
        deckBase2.position.set(0.03, -0.004, -0.01); deckBase2.rotation.y = -0.06; sketchCard.add(deckBase2);
        const stickyTab = new THREE.Mesh(
            new THREE.BoxGeometry(0.24, 0.010, 0.34),
            new THREE.MeshStandardMaterial({ color: 0xFFE566, roughness: 0.72, bumpMap: paperBump, bumpScale: 0.006 })
        );
        stickyTab.position.set(0.56, 0.004, -0.26); stickyTab.rotation.y = -0.05; sketchCard.add(stickyTab);

        // Top Cotton-Rag Dot-Grid UX Wireframe Card (Rich Paper Grain + Yellow Highlighter + Red Tap Node!)
        const cSk = document.createElement('canvas'); cSk.width = 512; cSk.height = 680;
        const sk = cSk.getContext('2d');
        sk.fillStyle = '#F8F4EB'; sk.fillRect(0, 0, 512, 680);
        // Rich cotton-rag paper fibers
        for (let n = 0; n < 3200; n++) {
            sk.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.18)' : 'rgba(54,40,22,0.045)';
            sk.fillRect(Math.random() * 512, Math.random() * 680, 2.5, 2);
        }
        // Subtle Dot Grid
        sk.fillStyle = 'rgba(28,24,41,0.18)';
        for (let y = 34; y < 650; y += 32) for (let x = 34; x < 480; x += 32) sk.fillRect(x, y, 3, 3);
        // Crisp Blue Header Stamp + Sprint Tag on Right
        sk.fillStyle = '#2E67C8'; sk.beginPath(); sk.roundRect(38, 42, 224, 38, 6); sk.fill();
        sk.fillStyle = '#FFFFFF'; sk.font = '800 20px monospace'; sk.fillText('USER FLOW · V3', 52, 68);
        sk.fillStyle = 'rgba(28,24,41,0.52)'; sk.font = '700 16px monospace'; sk.fillText('SPRINT 04', 366, 67);
        sk.strokeStyle = 'rgba(28,24,41,0.16)'; sk.lineWidth = 2; sk.beginPath(); sk.moveTo(38, 96); sk.lineTo(474, 96); sk.stroke();

        // NODE 1 (Top-Left, Yellow Highlighted): `01. DISCOVER` with Mini UI Wireframe!
        sk.fillStyle = 'rgba(255, 229, 102, 0.56)'; sk.beginPath(); sk.roundRect(40, 118, 192, 142, 10); sk.fill();
        sk.strokeStyle = '#1C1829'; sk.lineWidth = 3.5; sk.beginPath(); sk.roundRect(38, 116, 192, 142, 10); sk.stroke();
        sk.fillStyle = '#1C1829'; sk.font = '800 15px monospace'; sk.fillText('01. DISCOVER', 52, 142);
        sk.strokeStyle = 'rgba(28,24,41,0.45)'; sk.lineWidth = 2.5;
        sk.strokeRect(52, 154, 164, 42); // mini hero wireframe
        sk.strokeRect(52, 206, 76, 38); sk.strokeRect(140, 206, 76, 38); // mini 2 cards

        // NODE 2 (Top-Right): `02. DETAIL` with Mini Chart & CTA Wireframe!
        sk.fillStyle = '#FFFFFF'; sk.beginPath(); sk.roundRect(284, 116, 190, 142, 10); sk.fill();
        sk.strokeStyle = '#1C1829'; sk.lineWidth = 3.5; sk.stroke();
        sk.fillStyle = '#1C1829'; sk.font = '800 15px monospace'; sk.fillText('02. DETAIL', 298, 142);
        sk.strokeStyle = 'rgba(28,24,41,0.45)'; sk.lineWidth = 2.5;
        sk.strokeRect(298, 154, 162, 50); // mini preview card
        sk.fillStyle = '#39A975'; sk.fillRect(310, 184, 16, 16); sk.fillRect(334, 174, 16, 26); sk.fillRect(358, 166, 16, 34);
        sk.fillStyle = '#1C1829'; sk.beginPath(); sk.roundRect(298, 218, 162, 24, 12); sk.fill();
        sk.fillStyle = '#FFFFFF'; sk.font = '700 12px monospace'; sk.fillText('OPEN FLOW →', 332, 234);

        // Arrow 1 -> 2 with Crisp Red `TAP` Callout Badge!
        sk.strokeStyle = '#2E67C8'; sk.lineWidth = 4.5;
        sk.beginPath(); sk.moveTo(230, 186); sk.lineTo(276, 186); sk.stroke();
        sk.fillStyle = '#2E67C8'; sk.beginPath(); sk.moveTo(284, 186); sk.lineTo(270, 177); sk.lineTo(270, 195); sk.closePath(); sk.fill();
        sk.fillStyle = '#E85D5A'; sk.beginPath(); sk.roundRect(234, 150, 44, 22, 6); sk.fill();
        sk.fillStyle = '#FFFFFF'; sk.font = '800 13px monospace'; sk.fillText('TAP', 243, 166);

        // NODE 3 (Middle, Sage Highlighted): `03. PROTOTYPE SYNC`
        sk.fillStyle = 'rgba(57, 169, 117, 0.24)'; sk.beginPath(); sk.roundRect(114, 318, 286, 134, 10); sk.fill();
        sk.strokeStyle = '#1C1829'; sk.lineWidth = 3.5; sk.beginPath(); sk.roundRect(112, 316, 286, 134, 10); sk.stroke();
        sk.fillStyle = '#1C1829'; sk.font = '800 16px monospace'; sk.fillText('03. PROTOTYPE SYNC', 130, 346);
        sk.fillStyle = '#2E67C8'; sk.font = '700 14px monospace'; sk.fillText('• 48 Auto-Layout Tokens', 130, 380);
        sk.fillStyle = '#238558'; sk.fillText('• Spring Animate 300ms', 130, 406);
        sk.fillStyle = '#4A5568'; sk.fillText('• Dark Mode Parity ✓', 130, 432);

        // Arrow 2 -> 3 (Stepped Elbow Flow Connector)
        sk.strokeStyle = '#2E67C8'; sk.lineWidth = 4.5;
        sk.beginPath(); sk.moveTo(378, 258); sk.lineTo(378, 286); sk.lineTo(256, 286); sk.lineTo(256, 308); sk.stroke();
        sk.fillStyle = '#2E67C8'; sk.beginPath(); sk.moveTo(256, 316); sk.lineTo(247, 302); sk.lineTo(265, 302); sk.closePath(); sk.fill();

        // NODE 4 (Bottom): `04. DEV HANDOFF`
        sk.fillStyle = '#FFFFFF'; sk.beginPath(); sk.roundRect(112, 504, 286, 86, 10); sk.fill();
        sk.strokeStyle = '#1C1829'; sk.lineWidth = 3.5; sk.stroke();
        sk.fillStyle = '#1C1829'; sk.font = '800 16px monospace'; sk.fillText('04. DEV HANDOFF', 130, 538);
        sk.fillStyle = '#39A975'; sk.beginPath(); sk.roundRect(130, 550, 148, 26, 13); sk.fill();
        sk.fillStyle = '#FFFFFF'; sk.font = '800 13px monospace'; sk.fillText('SPECS READY ✓', 146, 568);

        // Arrow 3 -> 4
        sk.strokeStyle = '#2E67C8'; sk.lineWidth = 4.5;
        sk.beginPath(); sk.moveTo(256, 450); sk.lineTo(256, 496); sk.stroke();
        sk.fillStyle = '#2E67C8'; sk.beginPath(); sk.moveTo(256, 504); sk.lineTo(247, 490); sk.lineTo(265, 490); sk.closePath(); sk.fill();

        // Bottom Designer Spec Footnote
        sk.fillStyle = 'rgba(28,24,41,0.48)'; sk.font = '700 14px monospace';
        sk.fillText('NOTES: 16PX GRID · SPRING 300MS · KAP STUDIO', 46, 636);

        const skTex = crispTex(cSk);
        const topDeckCard = new THREE.Mesh(
            new THREE.BoxGeometry(1.06, 0.020, 1.36),
            [creamDark, creamDark, new THREE.MeshStandardMaterial({ map: skTex, roughness: 0.78, bumpMap: paperBump, bumpScale: 0.011 }), creamDark, creamDark, creamDark]
        );
        topDeckCard.position.set(0, 0.016, 0); sketchCard.add(topDeckCard);
        // Authentic Nested Trombone Wire Paperclip Sliding Over Top-Right Edge of the Card Stack (Real Double-U Wire!)
        const paperclipCurve = new THREE.CatmullRomCurve3([
            // Inner smaller front U-loop resting neatly ON top of the card
            new THREE.Vector3( 0.338, 0.032, -0.525),
            new THREE.Vector3( 0.338, 0.032, -0.455),
            new THREE.Vector3( 0.360, 0.032, -0.432),
            new THREE.Vector3( 0.382, 0.032, -0.455),
            new THREE.Vector3( 0.382, 0.032, -0.665),
            // Curves cleanly UP & OVER the top paper edge (-0.68)
            new THREE.Vector3( 0.382, 0.028, -0.715),
            new THREE.Vector3( 0.352, 0.012, -0.732),
            new THREE.Vector3( 0.322, -0.016, -0.715),
            // Outer longer back loop gripping cleanly underneath the card stack
            new THREE.Vector3( 0.322, -0.030, -0.560),
            new THREE.Vector3( 0.322, -0.030, -0.435),
            new THREE.Vector3( 0.356, -0.030, -0.405),
            new THREE.Vector3( 0.394, -0.030, -0.435),
            new THREE.Vector3( 0.394, -0.026, -0.620)
        ]);
        const paperclipMesh = new THREE.Mesh(
            new THREE.TubeGeometry(paperclipCurve, 56, 0.0085, 8, false),
            chromeMat
        );
        sketchCard.add(paperclipMesh);

        body.add(sketchCard);

        enableShadows(root);
        return {
            root,
            update(t, activeAmt, selTime) {
                const a = activeAmt;
                const popTab  = elasticPop(selTime, 0.02) * a;
                const popPh   = elasticPop(selTime, 0.08) * a;
                const popSty  = elasticPop(selTime, 0.14) * a;
                const popCard = elasticPop(selTime, 0.18) * a;

                // 1. Studio Tablet + Aluminum Stand Slide Forward TOGETHER (Zero Detached Stand!) + Smooth Hinge Tilt!
                const darkUi = isDarkCraft ? 1 : 0;
                tabletUnitG.position.z = popTab * 0.14;
                tabletG.rotation.x = -0.14 + popTab * 0.07 + Math.sin(t * 1.2) * 0.016 * a;
                tabScreen.material.emissiveIntensity = (darkUi ? 0.40 : 0.20) + a * (darkUi ? 0.14 : 0.08) + Math.sin(t * 2.4) * 0.025 * a;
                uiScreenLight.intensity = darkUi ? (0.35 + a * 0.72) : 0;
                pDockLed.material.emissiveIntensity = darkUi ? (2.2 + Math.sin(t * 2.8) * 0.45) : 1.2;

                // 2. Smartphone Pops Cleanly Off its Grounded Magnetic Dock (Dock Stays on Desk!)
                phoneG.position.y = popPh * 0.18 + Math.sin(t * 2.0 + 0.6) * (0.015 + a * 0.032);
                phoneG.position.z = popPh * 0.14;
                phoneG.scale.setScalar(0.98 + popPh * 0.06);
                phoneG.rotation.y = Math.sin(t * 1.35) * (0.03 + a * 0.08);
                phoneG.rotation.z = Math.cos(t * 1.6) * 0.025 * a;
                phScreen.material.emissiveIntensity = (darkUi ? 0.44 : 0.24) + a * (darkUi ? 0.14 : 0.08) + Math.cos(t * 2.4) * 0.028 * a;

                // 3. Matte-White Studio Stylus Hovers Cleanly Above Desk Front without Blocking or Clipping Tablet Bezel!
                const drawArc = Math.sin(t * 1.45);
                stylusG.position.x = -0.34 + a * drawArc * 0.20;
                stylusG.position.y = -1.19 + popSty * 0.26 + Math.sin(t * 2.3) * 0.038 * a;
                stylusG.position.z = 0.78 + popSty * 0.18 + Math.cos(t * 1.45) * 0.04 * a;
                stylusG.rotation.z = Math.PI / 2 - popSty * 0.18 + Math.sin(t * 2.0) * 0.05 * a;
                stylusG.rotation.y = -0.10 + popSty * 0.12 + a * drawArc * 0.12;

                // 4. Dot-Grid `USER FLOW` Sketch Card Slides & Props Up Slightly on Desk (Clean & Legible, Zero Weird Float!)
                sketchCard.position.x = -1.92 - popCard * 0.16;
                sketchCard.position.y = -1.24 + popCard * 0.08;
                sketchCard.position.z = 0.24 + popCard * 0.18;
                sketchCard.rotation.x = popCard * 0.16;
                sketchCard.rotation.y = 0.22 + popCard * 0.16 + Math.sin(t * 1.2) * 0.02 * a;
                sketchCard.rotation.z = 0;
            }
        };
    }

    // =========================================================================
    // 4. MOTION GRAPHIC: AUTHENTIC ACRYLIC & BIRCH-WOOD FILM PRODUCTION CLAPPERBOARD + DRY-ERASE MARKER!
    // =========================================================================
    function buildClapperSculpture(item) {
        const root = new THREE.Group();
        addCraftAO(root, 0.10, -1.32, 0.22, 4.2, 2.2);
        const body = new THREE.Group();
        body.position.set(0, -0.08, 0);
        body.rotation.set(0.05, -0.14, 0.02);
        root.add(body);

        // 1. Real Slim Beveled Acrylic Slate Body (True-to-Life Proportions, Not a Thick Cartoon Brick!)
        const slateMat = new THREE.MeshPhysicalMaterial({ color: 0x1A1B24, roughness: 0.24, clearcoat: 0.65, clearcoatRoughness: 0.18, bumpMap: clayBump, bumpScale: 0.003 });
        const slateBox = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRectShape(2.94, 2.02, 0.12, true), { depth: 0.09, bevelEnabled: true, bevelThickness: 0.022, bevelSize: 0.020, bevelSegments: 5 }),
            slateMat
        );
        slateBox.position.set(0, -0.18, -0.045);
        body.add(slateBox);

        // 2. Ultra-Authentic 1024x700 Silkscreened Film Production Slate Face + Dry-Erase Texture & Micro-Scratches!
        const cSl = document.createElement('canvas'); cSl.width = 1024; cSl.height = 700;
        const gSl = cSl.getContext('2d');
        gSl.fillStyle = '#181922'; gSl.fillRect(0, 0, 1024, 700);
        // Realistic matte acrylic surface micro-grain + faint erased marker cloth-wipe streaks!
        for (let i = 0; i < 4800; i++) {
            gSl.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.025)' : 'rgba(0,0,0,0.05)';
            gSl.fillRect(Math.random() * 1024, Math.random() * 700, 2, 2);
        }
        gSl.strokeStyle = 'rgba(255,255,255,0.024)'; gSl.lineWidth = 14;
        for (let w = 0; w < 10; w++) {
            gSl.beginPath();
            gSl.moveTo(80 + w * 85, 620);
            gSl.quadraticCurveTo(220 + w * 75, 340, 140 + w * 90, 90);
            gSl.stroke();
        }
        // Subtle fine usage micro-scratches on acrylic surface
        gSl.strokeStyle = 'rgba(255,255,255,0.045)'; gSl.lineWidth = 1.2;
        for (let sc = 0; sc < 28; sc++) {
            const sx = 60 + Math.random() * 900, sy = 70 + Math.random() * 580;
            gSl.beginPath(); gSl.moveTo(sx, sy); gSl.lineTo(sx + (Math.random() - 0.5) * 90, sy + (Math.random() - 0.5) * 35); gSl.stroke();
        }
        const smudge = gSl.createRadialGradient(540, 320, 40, 540, 320, 420);
        smudge.addColorStop(0, 'rgba(255,255,255,0.05)'); smudge.addColorStop(1, 'rgba(255,255,255,0)');
        gSl.fillStyle = smudge; gSl.fillRect(0, 0, 1024, 700);

        // Thin Pro Broadcast SMPTE Color Calibration Strip at Top Edge of Slate
        const smpte = ['#E6E6E6', '#E8D246', '#46C7D6', '#48B568', '#B855B8', '#D94B4B', '#3E65C7'];
        smpte.forEach((col, i) => {
            gSl.fillStyle = col; gSl.fillRect(36 + i * 136, 26, 136, 16);
        });

        // Crisp White Silkscreened Cinema Production Grid
        gSl.strokeStyle = 'rgba(244, 246, 250, 0.86)'; gSl.lineWidth = 4;
        gSl.strokeRect(36, 62, 952, 602);
        [182, 376, 492, 582].forEach((hy) => {
            gSl.beginPath(); gSl.moveTo(36, hy); gSl.lineTo(988, hy); gSl.stroke();
        });
        gSl.beginPath(); gSl.moveTo(354, 182); gSl.lineTo(354, 376); gSl.stroke();
        gSl.beginPath(); gSl.moveTo(670, 182); gSl.lineTo(670, 376); gSl.stroke();
        gSl.beginPath(); gSl.moveTo(512, 376); gSl.lineTo(512, 492); gSl.stroke();
        gSl.beginPath(); gSl.moveTo(410, 492); gSl.lineTo(410, 582); gSl.stroke();

        // Crisp Silkscreened Field Labels
        gSl.fillStyle = 'rgba(244, 246, 250, 0.72)'; gSl.font = '700 22px monospace';
        gSl.fillText('PRODUCTION', 56, 94);
        gSl.fillText('ROLL', 56, 214);
        gSl.fillText('SCENE', 374, 214);
        gSl.fillText('TAKE', 690, 214);
        gSl.fillText('DIRECTOR', 56, 408);
        gSl.fillText('CAMERA / LENS', 532, 408);
        gSl.fillText('DATE', 56, 524);
        gSl.fillText('FPS / SHUTTER', 430, 524);

        // Cleanly Fitted Production Title (Zero Clipping on Right Edge!)
        gSl.save(); gSl.translate(58, 158); gSl.rotate(-0.008);
        gSl.fillStyle = '#FFFFFF'; gSl.font = '800 44px "Syne", sans-serif'; gSl.fillText("KAP STUDIO — REEL '26", 0, 0);
        gSl.restore();

        gSl.fillStyle = '#FFFDF5'; gSl.font = '800 94px "DM Sans", sans-serif';
        gSl.fillText('A01', 96, 336);
        gSl.fillText(String(item.num || '02'), 446, 336);
        gSl.fillText('04', 770, 336);

        gSl.font = '700 40px "DM Sans", sans-serif';
        gSl.fillText('K. Angelita', 58, 468);
        gSl.fillText('FX3 · 35mm', 534, 468);

        gSl.font = '700 32px monospace';
        gSl.fillText('09 / 12 / 26', 58, 566);
        gSl.fillText('24.00  ·  180°', 432, 566);

        // Bottom Row Checkboxes (`[X] INT  [ ] EXT   [X] DAY  [ ] NITE   [X] SYNC`)
        const checks = [
            { x: 58,  lbl: 'INT',  on: true },
            { x: 214, lbl: 'EXT',  on: false },
            { x: 392, lbl: 'DAY',  on: true },
            { x: 552, lbl: 'NITE', on: false },
            { x: 750, lbl: 'SYNC', on: true }
        ];
        checks.forEach((ck) => {
            gSl.strokeStyle = 'rgba(244,246,250,0.82)'; gSl.lineWidth = 3.5;
            gSl.strokeRect(ck.x, 608, 30, 30);
            if (ck.on) {
                gSl.strokeStyle = '#FFE566'; gSl.lineWidth = 4.5;
                gSl.beginPath(); gSl.moveTo(ck.x + 5, 613); gSl.lineTo(ck.x + 25, 633);
                gSl.moveTo(ck.x + 25, 613); gSl.lineTo(ck.x + 5, 633); gSl.stroke();
            }
            gSl.fillStyle = '#F4F7FC'; gSl.font = '700 24px monospace';
            gSl.fillText(ck.lbl, ck.x + 42, 632);
        });

        const slTex = crispTex(cSl);
        const slFace = new THREE.Mesh(
            new THREE.PlaneGeometry(2.80, 1.90),
            new THREE.MeshPhysicalMaterial({ map: slTex, roughness: 0.24, clearcoat: 0.68, clearcoatRoughness: 0.16, bumpMap: clayBump, bumpScale: 0.002 })
        );
        slFace.position.set(0, -0.18, 0.072);
        body.add(slFace);

        // 3. Real Birch Wood-Grain Texture + Painted B&W Chevron Clapper Sticks (Clean Pivot Alignment!)
        function makeBirchWoodTex() {
            const c = document.createElement('canvas'); c.width = 512; c.height = 128;
            const ctx = c.getContext('2d');
            const g = ctx.createLinearGradient(0, 0, 0, 128);
            g.addColorStop(0, '#E3C9A2'); g.addColorStop(0.5, '#EAD4B2'); g.addColorStop(1, '#D8BC92');
            ctx.fillStyle = g; ctx.fillRect(0, 0, 512, 128);
            for (let i = 0; i < 64; i++) {
                const y = Math.random() * 128;
                ctx.strokeStyle = i % 3 === 0 ? 'rgba(130, 88, 46, 0.22)' : 'rgba(255, 246, 232, 0.20)';
                ctx.lineWidth = 1 + Math.random() * 2.2;
                ctx.beginPath(); ctx.moveTo(0, y);
                ctx.bezierCurveTo(170, y + (Math.random() - 0.5) * 10, 340, y + (Math.random() - 0.5) * 10, 512, y + (Math.random() - 0.5) * 6);
                ctx.stroke();
            }
            return crispTex(c);
        }
        function makeChevronStickTex(flipDir) {
            const c = document.createElement('canvas'); c.width = 768; c.height = 128;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#F3EFE4'; ctx.fillRect(0, 0, 768, 128);
            ctx.fillStyle = '#181922';
            const slant = flipDir ? -42 : 42;
            for (let i = -1; i < 8; i++) {
                const sx = i * 116;
                ctx.beginPath();
                ctx.moveTo(sx, 0); ctx.lineTo(sx + 58, 0);
                ctx.lineTo(sx + 58 + slant, 128); ctx.lineTo(sx + slant, 128);
                ctx.closePath(); ctx.fill();
            }
            // Subtle tactile wood-paint brush texture & matte grain
            for (let n = 0; n < 2400; n++) {
                ctx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)';
                ctx.fillRect(Math.random() * 768, Math.random() * 128, 4, 1.5);
            }
            return crispTex(c);
        }
        const birchTex     = makeBirchWoodTex();
        const birchWoodMat = new THREE.MeshPhysicalMaterial({ map: birchTex, roughness: 0.54, clearcoat: 0.14, bumpMap: birchTex, bumpScale: 0.012 });
        const lowerFaceMat = new THREE.MeshPhysicalMaterial({ map: makeChevronStickTex(false), roughness: 0.40, clearcoat: 0.18, bumpMap: birchTex, bumpScale: 0.005 });
        const upperFaceMat = new THREE.MeshPhysicalMaterial({ map: makeChevronStickTex(true),  roughness: 0.40, clearcoat: 0.18, bumpMap: birchTex, bumpScale: 0.005 });
        const rubberPadMat = new THREE.MeshStandardMaterial({ color: 0x14141A, roughness: 0.85 });

        // Lower Stationary Clapper Stick (Birch Wood Grain Edges + Painted B&W Chevron Front/Back)
        const lowerBar = new THREE.Mesh(
            new THREE.BoxGeometry(2.94, 0.22, 0.16),
            [birchWoodMat, birchWoodMat, birchWoodMat, birchWoodMat, lowerFaceMat, lowerFaceMat]
        );
        lowerBar.position.set(0, 0.94, 0);
        body.add(lowerBar);
        const lowMag = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.024, 0.11), rubberPadMat);
        lowMag.position.set(1.30, 1.06, 0); body.add(lowMag);

        // Articulated Upper Clapper Stick pivoting cleanly around the Hinge Bolt (Zero corner poke-out!)
        const clapperPivot = new THREE.Group();
        clapperPivot.position.set(-1.22, 1.15, 0);
        body.add(clapperPivot);
        const stick = new THREE.Mesh(
            new THREE.BoxGeometry(2.88, 0.24, 0.16),
            [birchWoodMat, birchWoodMat, birchWoodMat, birchWoodMat, upperFaceMat, upperFaceMat]
        );
        stick.position.set(1.22, 0.02, 0);
        clapperPivot.add(stick);
        const topMag = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.024, 0.11), rubberPadMat);
        topMag.position.set(2.50, -0.105, 0); clapperPivot.add(topMag);

        // 4. Authentic Brushed Anodized-Steel Trapezoidal Corner Hinge Plate (Front & Back) + 4 Slotted Chrome Screws!
        const cSteel = document.createElement('canvas'); cSteel.width = 256; cSteel.height = 256;
        const stCtx = cSteel.getContext('2d');
        stCtx.fillStyle = '#252734'; stCtx.fillRect(0, 0, 256, 256);
        for (let y = 0; y < 256; y += 2) {
            stCtx.fillStyle = y % 4 === 0 ? 'rgba(255,255,255,0.04)' : 'rgba(0,0,0,0.06)';
            stCtx.fillRect(0, y, 256, 1);
        }
        const steelTex = crispTex(cSteel);
        const steelMat = new THREE.MeshPhysicalMaterial({ map: steelTex, metalness: 0.76, roughness: 0.30, clearcoat: 0.22, bumpMap: steelTex, bumpScale: 0.004 });

        const hingeShape = new THREE.Shape();
        hingeShape.moveTo(-0.34, -0.36);
        hingeShape.lineTo(0.28, -0.36);
        hingeShape.lineTo(0.34, 0.30);
        hingeShape.lineTo(-0.34, 0.36);
        hingeShape.closePath();
        [0.084, -0.110].forEach((hz) => {
            const hp = new THREE.Mesh(
                new THREE.ExtrudeGeometry(hingeShape, { depth: 0.026, bevelEnabled: true, bevelThickness: 0.006, bevelSize: 0.006, bevelSegments: 3 }),
                steelMat
            );
            hp.position.set(-1.18, 1.00, hz); body.add(hp);
        });
        [[-1.34, 1.18], [-1.02, 1.14], [-1.34, 0.80], [-1.04, 0.80]].forEach(([sx, sy]) => {
            const scr = new THREE.Mesh(new THREE.CylinderGeometry(0.044, 0.044, 0.022, 18).rotateX(Math.PI / 2), chromeMat);
            scr.position.set(sx, sy, 0.117); body.add(scr);
            const slot = new THREE.Mesh(new THREE.BoxGeometry(0.068, 0.011, 0.012), inkMat);
            slot.position.set(sx, sy, 0.127); slot.rotation.z = 0.42; body.add(slot);
        });

        // 5. Real Physical Dry-Erase Whiteboard Marker with Printed Label Wrap resting cleanly in front of Slate!
        const cMk = document.createElement('canvas'); cMk.width = 512; cMk.height = 256;
        const mkCtx = cMk.getContext('2d');
        mkCtx.fillStyle = '#F5F4F0'; mkCtx.fillRect(0, 0, 512, 256);
        mkCtx.fillStyle = '#2E67C8'; mkCtx.fillRect(0, 74, 512, 92);
        mkCtx.fillStyle = '#FFFFFF'; mkCtx.font = '800 32px "Syne", sans-serif'; mkCtx.fillText('KAP DRY-ERASE', 34, 130);
        mkCtx.fillStyle = '#FFE566'; mkCtx.font = '700 18px monospace'; mkCtx.fillText('CHISEL TIP  ·  LOW ODOR', 34, 154);
        mkCtx.fillStyle = 'rgba(28,24,41,0.16)'; mkCtx.fillRect(0, 178, 512, 4);
        const mkLabelTex = crispTex(cMk);
        const mkBarrelMat = new THREE.MeshPhysicalMaterial({ map: mkLabelTex, roughness: 0.24, clearcoat: 0.62 });
        const mkBlack = new THREE.MeshPhysicalMaterial({ color: 0x1B1C24, roughness: 0.34, clearcoat: 0.36, bumpMap: clayBump, bumpScale: 0.004 });

        const markerG = new THREE.Group();
        markerG.position.set(0.36, -1.16, 0.62);
        markerG.rotation.set(0, -0.16, Math.PI / 2);
        const markerRollG = new THREE.Group();
        markerG.add(markerRollG);
        const barrel = new THREE.Mesh(new THREE.CylinderGeometry(0.088, 0.088, 1.48, 28), mkBarrelMat);
        barrel.rotation.y = Math.PI * 0.65; markerRollG.add(barrel);
        const mkPlug = new THREE.Mesh(new THREE.CylinderGeometry(0.086, 0.080, 0.14, 24), mkBlack);
        mkPlug.position.y = -0.79; markerRollG.add(mkPlug);
        const mkCap = new THREE.Mesh(new THREE.CylinderGeometry(0.098, 0.094, 0.48, 24), mkBlack);
        mkCap.position.y = 0.90; markerRollG.add(mkCap);
        const mkClip = new THREE.Mesh(new THREE.BoxGeometry(0.028, 0.42, 0.055), mkBlack);
        mkClip.position.set(0.112, 0.74, 0); markerRollG.add(mkClip);
        body.add(markerG);

        enableShadows(root);
        return {
            root,
            update(t, activeAmt, selTime) {
                const a = activeAmt;
                const popSlate  = elasticPop(selTime, 0.02) * a;
                const popMarker = elasticPop(selTime, 0.10) * a;

                // 1. Authentic Crisp Film Clapperboard "Ready... ACTION! CLAP!" Cycle with Grounded Micro-Recoil!
                const cycleLen = 3.4;
                const phase = ((selTime + 0.15) % cycleLen) / cycleLen;
                let clapAngle = 0.03;
                let slateRecoilZ = 0;
                let slateThumpY  = 0;
                if (phase < 0.26) {
                    const p = phase / 0.26;
                    clapAngle = 0.03 + (1 - Math.pow(1 - p, 3)) * 0.58;
                } else if (phase < 0.42) {
                    const p = (phase - 0.26) / 0.16;
                    clapAngle = 0.61 + Math.sin(p * Math.PI) * 0.04;
                } else if (phase < 0.47) {
                    const p = (phase - 0.42) / 0.05;
                    clapAngle = 0.61 * (1 - p * p);
                } else if (phase < 0.66) {
                    const p = (phase - 0.47) / 0.19;
                    clapAngle = Math.abs(Math.sin(p * Math.PI * 1.6)) * Math.exp(-p * 3.5) * 0.09;
                    slateRecoilZ = -Math.sin(p * Math.PI * 2.2) * Math.exp(-p * 3.8) * 0.042;
                    slateThumpY  = -Math.sin(p * Math.PI) * Math.exp(-p * 4.2) * 0.055;
                }
                clapperPivot.rotation.z = 0.05 + clapAngle * a;
                body.position.y = -0.08 + slateThumpY * a;
                body.position.z = popSlate * 0.16;
                body.rotation.z = 0.02 + slateRecoilZ * a;

                // 2. Physical `KAP DRY-ERASE` Marker Stays Grounded on Desk & Rolls Smoothly Forward/Back (Never Covers Slate Text!)
                const rollDelta = popMarker * 0.16 + Math.sin(t * 1.25) * 0.075 * a;
                markerG.position.y = -1.16;
                markerG.position.z = 0.62 + rollDelta;
                markerG.rotation.set(0, -0.16, Math.PI / 2);
                markerRollG.rotation.y = rollDelta / 0.088;
            }
        };
    }

    // Build all category 3D sculptures & place into Swirl Carousel
    const carouselGroup = new THREE.Group();
    scene.add(carouselGroup);

    const sculptures = [];
    const hitTargets = [];

    ITEMS_DATA.forEach((item, idx) => {
        let built;
        if (item.sculpture === 'toolkit')        built = buildToolkitSculpture(item);
        else if (item.sculpture === 'clipboard') built = buildClipboardSculpture(item);
        else if (item.sculpture === 'clapper')   built = buildClapperSculpture(item);
        else                                     built = buildFolderSculpture(item);

        built.root.traverse((child) => {
            if (child.isMesh) {
                child.userData.itemIndex = idx;
                hitTargets.push(child);
            }
        });

        carouselGroup.add(built.root);
        sculptures.push({ idx, item, root: built.root, update: built.update, activeAmt: idx === 0 ? 1 : 0, selectElapsed: idx === 0 ? 0.5 : 10 });
    });

    // Swirl Carousel Critically-Damped Spring Physics & Controls (120 FPS dt-independent!)
    let activeIdx = 0;
    let targetAngle = 0;
    let currentAngle = 0;
    let angleVel = 0;
    let switchDir = 1;
    let switchImpulse = 0;
    let isDragging = false;
    let dragStartX = 0;
    let dragStartAngle = 0;
    let dragMoved = 0;
    let ptrX = 0, ptrY = 0, smPtrX = 0, smPtrY = 0;
    const stepAngle = (Math.PI * 2) / N;

    let lastWordText = '';
    let wordSwapTimer = null;
    function syncUI(idx, dir) {
        const nextMod = ((idx % N) + N) % N;
        if (typeof dir === 'number' && dir !== 0) switchDir = dir > 0 ? 1 : -1;
        else if (nextMod !== activeIdx) {
            let d = nextMod - activeIdx;
            if (d > N / 2) d -= N;
            if (d < -N / 2) d += N;
            switchDir = d >= 0 ? 1 : -1;
        }
        activeIdx = nextMod;
        const item = ITEMS_DATA[activeIdx];
        if (auraEl) {
            auraEl.style.background = `radial-gradient(circle, ${item.accent}2B 0%, rgba(255,229,102,0.12) 48%, rgba(244,248,254,0) 74%)`;
        }
        if (cornerIndex) {
            cornerIndex.textContent = item.num + ' / ' + String(N).padStart(2, '0');
            cornerIndex.classList.remove('craft-corner-pop');
            void cornerIndex.offsetWidth;
            cornerIndex.classList.add('craft-corner-pop');
        }
        if (cornerCount) {
            cornerCount.textContent = item.count > 0 ? (item.count + ' WORKS') : 'ARCHIVE READY';
            cornerCount.classList.remove('craft-corner-pop');
            void cornerCount.offsetWidth;
            cornerCount.classList.add('craft-corner-pop');
        }
        sculptures.forEach((sc) => {
            if (sc.idx === activeIdx && lastWordText !== '') sc.selectElapsed = 0;
        });
        tickBtns.forEach((btn, i) => {
            btn.classList.toggle('is-active', i === activeIdx);
        });
        if (backdropWord && item.shortWord && item.shortWord !== lastWordText) {
            const isFirst = lastWordText === '';
            lastWordText = item.shortWord;
            if (isFirst) {
                backdropWord.textContent = item.shortWord;
            } else {
                clearTimeout(wordSwapTimer);
                const outCls = switchDir > 0 ? 'is-switching-next' : 'is-switching-prev';
                const inCls  = switchDir > 0 ? 'is-entering-next'  : 'is-entering-prev';
                backdropWord.classList.remove('is-switching-next', 'is-switching-prev', 'is-entering-next', 'is-entering-prev');
                backdropWord.classList.add(outCls);
                wordSwapTimer = setTimeout(() => {
                    backdropWord.textContent = item.shortWord;
                    backdropWord.classList.remove(outCls);
                    backdropWord.classList.add(inCls);
                    void backdropWord.offsetWidth; // trigger smooth slide-in from opposite side
                    backdropWord.classList.remove(inCls);
                }, 150);
            }
        }
    }

    tickBtns.forEach((btn) => {
        const idx = parseInt(btn.getAttribute('data-tick-index') || '0', 10);
        btn.addEventListener('click', () => goToIndex(idx));
    });

    function goToIndex(nextIdx) {
        const wrapped = ((nextIdx % N) + N) % N;
        const curStep = Math.round(targetAngle / stepAngle);
        const curMod = ((curStep % N) + N) % N;
        let delta = wrapped - curMod;
        if (delta > N / 2) delta -= N;
        if (delta < -N / 2) delta += N;
        if (delta !== 0) switchImpulse = 1.0;
        targetAngle = (curStep + delta) * stepAngle;
        syncUI(wrapped, delta);
    }
    syncUI(0, 1);

    if (prevBtn) prevBtn.addEventListener('click', () => goToIndex(activeIdx - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => goToIndex(activeIdx + 1));

    // Smooth Keyboard Arrow Navigation when Craft Section is Visible
    window.addEventListener('keydown', (e) => {
        if (!isVisibleOnScreen) return;
        if (e.target && /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName)) return;
        if (e.key === 'ArrowRight') goToIndex(activeIdx + 1);
        else if (e.key === 'ArrowLeft') goToIndex(activeIdx - 1);
    });

    const raycaster = new THREE.Raycaster();
    const ndc = new THREE.Vector2();

    function hitItemIndex(clientX, clientY) {
        const rect = canvas.getBoundingClientRect();
        ndc.x = ((clientX - rect.left) / rect.width) * 2 - 1;
        ndc.y = -((clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(ndc, camera);
        const hits = raycaster.intersectObjects(hitTargets, false);
        return hits.length ? hits[0].object.userData.itemIndex : -1;
    }

    stage.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button')) return;
        isDragging = true;
        dragStartX = e.clientX;
        dragStartAngle = targetAngle;
        dragMoved = 0;
        stage.style.cursor = 'grabbing';
    });
    window.addEventListener('pointermove', (e) => {
        const rect = stage.getBoundingClientRect();
        if (rect.width > 0) {
            ptrX = Math.max(-1, Math.min(1, ((e.clientX - rect.left) / rect.width) * 2 - 1));
            ptrY = Math.max(-1, Math.min(1, ((e.clientY - rect.top) / rect.height) * 2 - 1));
        }
        if (isDragging) {
            const dx = e.clientX - dragStartX;
            dragMoved = Math.abs(dx);
            targetAngle = dragStartAngle - dx * 0.0068;
            syncUI(Math.round(targetAngle / stepAngle));
            if (hoverPill) hoverPill.classList.remove('is-visible');
        } else if (e.target === canvas) {
            const hit = hitItemIndex(e.clientX, e.clientY);
            stage.style.cursor = hit !== -1 ? 'pointer' : 'grab';
            if (hoverPill) {
                if (hit !== -1) {
                    const hitItem = ITEMS_DATA[hit];
                    if (openLabel)  openLabel.textContent = hitItem.name;
                    if (activeDot)  activeDot.style.background = hitItem.accent;
                    if (hoverArrow) hoverArrow.textContent = (hit === activeIdx) ? '↗' : '→';
                    hoverPill.style.left = (e.clientX - rect.left) + 'px';
                    hoverPill.style.top  = (e.clientY - rect.top) + 'px';
                    hoverPill.classList.add('is-visible');
                } else {
                    hoverPill.classList.remove('is-visible');
                }
            }
        } else if (hoverPill) {
            hoverPill.classList.remove('is-visible');
        }
    });
    stage.addEventListener('pointerleave', () => {
        if (hoverPill) hoverPill.classList.remove('is-visible');
    });
    window.addEventListener('pointerup', (e) => {
        if (!isDragging) return;
        isDragging = false;
        stage.style.cursor = 'grab';
        if (dragMoved > 10) {
            const nearest = Math.round(targetAngle / stepAngle);
            targetAngle = nearest * stepAngle;
            syncUI(nearest);
        } else {
            const hit = hitItemIndex(e.clientX, e.clientY);
            if (hit !== -1) {
                if (hit === activeIdx) {
                    window.location.href = ITEMS_DATA[hit].url;
                } else {
                    goToIndex(hit);
                }
            }
        }
    });

    function resize() {
        const w = stage.clientWidth || 1040;
        const h = stage.clientHeight || 540;
        const aspect = w / h;
        const pBoost = aspect < 1.05 ? Math.min(1, (1.05 - aspect) / 0.50) : 0;
        camera.fov = 31 + pBoost * 17;
        renderer.setSize(w, h, false);
        camera.aspect = aspect;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize);

    const clock = new THREE.Clock();
    let isVisibleOnScreen = false;
    let craftRafId = null;
    let lastMistDark = null;
    let lastMistOp = -1;
    let lastHeadEnter = -1;
    let hasTriggeredFirstPop = false;

    function startCraftLoop() {
        if (!craftRafId) {
            clock.getDelta();
            craftRafId = requestAnimationFrame(animate);
        }
    }

    if ('IntersectionObserver' in window) {
        const visIo = new IntersectionObserver((entries) => {
            isVisibleOnScreen = entries[0]?.isIntersecting ?? true;
            if (isVisibleOnScreen) {
                measureScrollMetrics();
                startCraftLoop();
            }
        }, { rootMargin: '40px 0px' });
        visIo.observe(section || stage);
    } else {
        isVisibleOnScreen = true;
    }

    // Lightweight passive scroll listener purely for Hero mist while Hero is on screen & Craft is paused
    window.addEventListener('scroll', () => {
        if (!isVisibleOnScreen && heroMistEl) {
            const { targetHeroExit } = updateHeroCraftScrollTargets();
            const darkNow = document.body.classList.contains('site-dark');
            if (darkNow !== lastMistDark) {
                lastMistDark = darkNow;
                heroMistEl.style.background = darkNow
                    ? 'linear-gradient(180deg, rgba(18,21,36,0.45) 0%, #121524 100%)'
                    : 'linear-gradient(180deg, rgba(244,248,254,0.45) 0%, #F4F8FE 100%)';
            }
            const op = +(Math.pow(targetHeroExit, 1.65) * 0.78).toFixed(3);
            if (Math.abs(op - lastMistOp) > 0.002) {
                lastMistOp = op;
                heroMistEl.style.opacity = String(op);
            }
        }
    }, { passive: true });

    function animate() {
        if (!isVisibleOnScreen) {
            craftRafId = null;
            return;
        }
        craftRafId = requestAnimationFrame(animate);

        const dt = Math.min(0.045, clock.getDelta() || 0.016);
        const t  = clock.elapsedTime;

        // Zero-Layout-Thrash Bidirectional Scroll Choreography (dt-independent!)
        const { targetHeroExit, targetEnter } = updateHeroCraftScrollTargets();
        const scrollLerp = 1 - Math.exp(-dt * 9.0);
        smHeroExit += (targetHeroExit - smHeroExit) * scrollLerp;
        smEnter    += (targetEnter - smEnter) * scrollLerp;
        const enterEase = 1 - Math.pow(1 - smEnter, 3);

        if (heroMistEl) {
            const darkNow = document.body.classList.contains('site-dark');
            if (darkNow !== lastMistDark) {
                lastMistDark = darkNow;
                heroMistEl.style.background = darkNow
                    ? 'linear-gradient(180deg, rgba(18,21,36,0.45) 0%, #121524 100%)'
                    : 'linear-gradient(180deg, rgba(244,248,254,0.45) 0%, #F4F8FE 100%)';
            }
            const op = +(Math.pow(smHeroExit, 1.65) * 0.78).toFixed(3);
            if (Math.abs(op - lastMistOp) > 0.002) {
                lastMistOp = op;
                heroMistEl.style.opacity = String(op);
            }
        }
        if (Math.abs(enterEase - lastHeadEnter) > 0.0008) {
            lastHeadEnter = enterEase;
            if (headEl) {
                headEl.style.transform = `translate3d(0, ${((1 - enterEase) * 32).toFixed(2)}px, 0)`;
                headEl.style.opacity   = Math.min(1, enterEase * 1.18).toFixed(3);
            }
            if (auraEl) {
                auraEl.style.transform = `translate3d(-50%, -50%, 0) scale(${(0.72 + enterEase * 0.28).toFixed(4)})`;
                auraEl.style.opacity   = enterEase.toFixed(3);
            }
        }
        if (!hasTriggeredFirstPop && enterEase > 0.28) {
            hasTriggeredFirstPop = true;
            if (sculptures[activeIdx]) sculptures[activeIdx].selectElapsed = 0;
        } else if (hasTriggeredFirstPop && enterEase < 0.08) {
            hasTriggeredFirstPop = false; // re-arms pop-out when scrolling back up into Section 2!
        }

        // Snappy Elastic-Spring Carousel Physics (Crisp Pop-Out Momentum + Tactile Settle, 60Hz & 120Hz Identical!)
        if (isDragging) {
            const prevA = currentAngle;
            currentAngle += (targetAngle - currentAngle) * Math.min(1, dt * 16);
            angleVel = (currentAngle - prevA) / Math.max(dt, 0.008);
        } else {
            const springStiffness = 76.0;
            const springDamping   = 10.6; // Snappy tactile overshoot settle!
            const accel = (targetAngle - currentAngle) * springStiffness - angleVel * springDamping;
            angleVel += accel * dt;
            currentAngle += angleVel * dt;
        }
        switchImpulse *= Math.exp(-dt * 4.2);

        const ptrLerp = 1 - Math.exp(-dt * 5.0);
        smPtrX += (ptrX - smPtrX) * ptrLerp;
        smPtrY += (ptrY - smPtrY) * ptrLerp;

        const spinClamp = Math.max(-3.2, Math.min(3.2, angleVel));
        const spinMag   = Math.min(1.0, Math.abs(spinClamp) * 0.46);

        // Cinema Jib Camera Push-Pull Breathing during Category Transitions (pulls back on spin, punches in on pop-out reveal!)
        const targetCamZ = 13.75 + spinMag * 0.72;
        const targetCamY = 2.48 + spinMag * 0.16;
        const camLerp = 1 - Math.exp(-dt * 7.0);
        camera.position.z += (targetCamZ - camera.position.z) * camLerp;
        camera.position.y += (targetCamY - camera.position.y) * camLerp;
        camera.lookAt(0, -0.10, 0.45);

        // Studio Spotlight Catch Flare on Category Arrival
        keyLight.intensity = baseKeyIntensity * (1 + switchImpulse * 0.18);
        if (baseSpotIntensity > 0) {
            darkOverheadSpot.intensity = baseSpotIntensity * (1 + switchImpulse * 0.30);
        }

        const swirlInOffset = (1 - enterEase) * 0.72;
        const fullRadiusX   = stage.clientWidth < 680 ? 3.55 : 5.45;
        const radiusX       = fullRadiusX * (0.58 + enterEase * 0.42);
        const radiusZ       = (2.65 + spinMag * 0.55) * (0.72 + enterEase * 0.28);

        sculptures.forEach((sc, i) => {
            const theta = i * stepAngle - (currentAngle - swirlInOffset);
            const sinT = Math.sin(theta);
            const cosT = Math.cos(theta);

            const frontness = (cosT + 1) * 0.5;
            const isFrontTarget = i === activeIdx ? 1 : 0;
            sc.activeAmt += (isFrontTarget - sc.activeAmt) * (1 - Math.exp(-dt * 8.0));
            if (isFrontTarget) sc.selectElapsed += dt;

            // Dramatic Hero POP-OUT Forward + Elastic Overshoot Landing when Category Becomes Active!
            const heroPop = isFrontTarget ? elasticPop(sc.selectElapsed, 0) : 0;
            const arriveBounce = isFrontTarget ? Math.sin(sc.selectElapsed * 7.6) * Math.exp(-sc.selectElapsed * 3.8) : 0;

            const px = sinT * radiusX;
            const pz = cosT * radiusZ + heroPop * 0.28 * sc.activeAmt;
            const riseOffset = (1 - enterEase) * (1.25 + (1 - frontness) * 0.55);
            const backFade = Math.max(0, (cosT + 0.35) / 1.35);
            const spinLift = spinMag * (0.16 + frontness * 0.16);
            const py = 0.08 - (1 - backFade) * 0.50 - riseOffset + spinLift + sc.activeAmt * 0.08 + arriveBounce * 0.12 + Math.sin(t * 1.5 + i * 1.6) * 0.028;
            const scale = (0.35 + Math.pow(frontness, 1.46) * 0.74) * (0.68 + backFade * 0.32) * (0.74 + enterEase * 0.26) * (1 + arriveBounce * 0.085);

            sc.root.position.set(px, py, pz);
            sc.root.scale.setScalar(scale);

            const heroYaw  = (i % 2 === 0 ? -0.24 : 0.24) * sc.activeAmt;
            const heroRoll = (i % 2 === 0 ? 0.030 : -0.030) * sc.activeAmt;
            const sideYaw  = -sinT * 0.54;
            // Dynamic kinetic banking, showcase flourish twist & crisp pop-in settle!
            const kineticBank = -spinClamp * 0.085 * (0.4 + frontness * 0.6);
            const flourishYaw = spinClamp * 0.18 * frontness;
            sc.root.rotation.y = sideYaw + heroYaw + flourishYaw + (sc.activeAmt * smPtrX * 0.30) + Math.sin(t * 0.72 + i) * 0.04;
            sc.root.rotation.x = (0.08 * sc.activeAmt) + (sc.activeAmt * smPtrY * 0.13) + (1 - enterEase) * 0.20 + spinMag * 0.08;
            sc.root.rotation.z = heroRoll + kineticBank;

            sc.update(t, sc.activeAmt * enterEase, sc.selectElapsed, dt);
        });

        renderer.render(scene, camera);
    }
    if (isVisibleOnScreen) startCraftLoop();
    } // end initCraft3D
});
</script>
