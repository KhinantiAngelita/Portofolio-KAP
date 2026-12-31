{{-- resources/views/components/landing/hero-3d-studio.blade.php --}}
{{-- Blender-Grade Interactive First-Person 3D Creative Desk & Studio Room (Physical PBR Materials + Contact AO + Curved CRT Glass + Sculpted Props) --}}
@php
    $studioArtUrls = [];
    if (isset($heroPinnedWorks) && count($heroPinnedWorks) > 0) {
        foreach (array_slice($heroPinnedWorks, 0, 3) as $w) {
            if (!empty($w->thumbnail_url)) {
                $studioArtUrls[] = $w->public_thumbnail_url;
            }
        }
    } elseif (isset($visualShots) && $visualShots->isNotEmpty()) {
        foreach ($visualShots->filter(fn($w) => !empty($w->thumbnail_url))->take(3) as $w) {
            $studioArtUrls[] = $w->public_thumbnail_url;
        }
    }
    $cvLink = !empty($settings['cv_url']) ? $settings['cv_url'] : route('landing.contact');
    $hasCv  = !empty($settings['cv_url']);
@endphp
<style>
    .hero-3d-fullstage {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 2;
        cursor: grab;
        user-select: none;
        touch-action: pan-y;
    }
    .hero-3d-fullstage:active { cursor: grabbing; }
    .hero-3d-fullstage.is-hover-interactive { cursor: pointer; }
    .hero-3d-canvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
        outline: none;
        filter: contrast(1.07) saturate(1.14);
        transition: filter 0.6s ease;
    }
    .hero.is-studio-night .hero-3d-canvas {
        filter: contrast(1.10) saturate(1.16);
    }

    /* Cinematic Warm Afternoon Window Sunbeam & Subtle Filmic Vignette Grading */
    .hero-3d-grade-overlay {
        position: absolute;
        inset: 0;
        z-index: 3;
        pointer-events: none;
        background:
            radial-gradient(ellipse 58% 72% at 96% 24%, rgba(255, 224, 168, 0.24) 0%, rgba(255, 210, 145, 0.06) 46%, transparent 72%),
            radial-gradient(ellipse 90% 85% at 50% 50%, transparent 56%, rgba(22, 18, 42, 0.22) 100%);
        transition: background 0.7s ease;
    }
    .hero.is-studio-night .hero-3d-grade-overlay {
        background:
            radial-gradient(ellipse 46% 58% at 24% 58%, rgba(255, 198, 118, 0.14) 0%, transparent 65%),
            radial-gradient(ellipse 90% 85% at 50% 50%, transparent 45%, rgba(6, 4, 16, 0.52) 100%);
    }

    .hero#heroCollageStage {
        background: #BDD6F6 !important;
        transition: background 0.7s ease;
    }
    .hero#heroCollageStage .blob,
    .hero#heroCollageStage .hero-cutting-mat-grid {
        opacity: 0 !important;
        pointer-events: none;
    }
    .hero.is-studio-night#heroCollageStage {
        background: #110E22 !important;
    }
    .hero.is-studio-night .hero-studio-bar,
    .hero.is-studio-night .hero-scroll-cue {
        color: rgba(244, 240, 255, 0.86) !important;
        text-shadow: 0 1px 10px rgba(10, 6, 22, 0.75);
    }
    .hero.is-studio-night .hero-scroll-line {
        background: rgba(244, 240, 255, 0.28) !important;
    }

    /* Subtle Hover Tooltip */
    .hero-3d-tooltip {
        position: absolute;
        top: 0; left: 0;
        transform: translate(-50%, -140%);
        background: rgba(18, 14, 30, 0.92);
        color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 9px;
        white-space: nowrap;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.16s ease;
        z-index: 22;
        box-shadow: 0 8px 24px rgba(10, 8, 20, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .hero-3d-tooltip.show { opacity: 1; }

    /* Contextual Zoom HUD Card */
    .hero-3d-hud {
        position: absolute;
        left: 48px;
        bottom: 112px;
        max-width: 310px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(26, 21, 40, 0.09);
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: 0 18px 48px rgba(26, 21, 40, 0.18);
        z-index: 20;
        opacity: 0;
        transform: translateY(14px) scale(0.96);
        pointer-events: none;
        transition: opacity 0.32s ease, transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .hero-3d-hud.open { opacity: 1; transform: translateY(0) scale(1); pointer-events: all; }
    .hero-3d-hud-eyebrow {
        font-family: 'DM Sans', sans-serif; font-size: 10px; font-weight: 700;
        letter-spacing: 1.8px; text-transform: uppercase; color: #8B6CE8; margin-bottom: 4px;
    }
    .hero-3d-hud-title {
        font-family: 'Syne', sans-serif; font-size: 16px; font-weight: 800;
        color: #1A1528; margin-bottom: 5px; line-height: 1.2;
    }
    .hero-3d-hud-desc {
        font-family: 'DM Sans', sans-serif; font-size: 12.5px; color: #4A4060;
        line-height: 1.5; margin-bottom: 13px;
    }
    .hero-3d-hud-actions { display: flex; align-items: center; gap: 8px; }
    .hero-3d-hud-cta {
        display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 9px;
        background: #1A1528; color: #FFFFFF; font-family: 'Syne', sans-serif; font-size: 11.5px;
        font-weight: 700; text-decoration: none; transition: background 0.18s;
    }
    .hero-3d-hud-cta:hover { background: #2E2646; }
    .hero-3d-hud-back {
        padding: 7px 12px; border-radius: 9px; border: 1px solid rgba(26, 21, 40, 0.12);
        background: #F7F5FB; color: #4A4060; font-family: 'DM Sans', sans-serif;
        font-size: 11.5px; font-weight: 600; cursor: pointer;
    }
    .hero-3d-hud-back:hover { background: #ECE7F8; color: #1A1528; }

    /* Corner-Minimizable Translucent Glass Dock (Starts as sleek 48px circle in bottom-right corner!) */
    .hero-desk-dock {
        position: absolute;
        bottom: 24px;
        right: 24px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(255, 255, 255, 0.78);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.62);
        padding: 5px 6px;
        border-radius: 999px;
        box-shadow: 0 12px 34px rgba(26, 21, 40, 0.14);
        z-index: 20;
        max-width: calc(100vw - 32px);
        transition: all 0.34s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .hero-desk-dock.is-minimized {
        background: rgba(255, 255, 255, 0.42);
        border-color: rgba(255, 255, 255, 0.62);
        padding: 4px;
        gap: 0;
        box-shadow: 0 8px 24px rgba(26, 21, 40, 0.12);
    }
    .hero-desk-dock.is-minimized:hover {
        background: rgba(255, 255, 255, 0.68);
        transform: scale(1.06);
    }
    .hero.is-studio-night .hero-desk-dock {
        background: rgba(18, 13, 34, 0.72);
        border-color: rgba(255, 255, 255, 0.16);
        box-shadow: 0 12px 34px rgba(0, 0, 0, 0.36);
    }
    .hero.is-studio-night .hero-desk-dock.is-minimized {
        background: rgba(18, 13, 34, 0.48);
    }
    .hero.is-studio-night .hero-3d-ctrl-btn { color: rgba(244, 240, 255, 0.85); }
    .hero.is-studio-night .hero-3d-ctrl-btn:hover { background: rgba(255, 255, 255, 0.12); color: #FFFFFF; }
    .hero.is-studio-night .hero-3d-ctrl-btn.active { background: #FFFFFF !important; color: #1A1528 !important; }
    .hero.is-studio-night .hero-3d-ctrl-sep { background: rgba(255, 255, 255, 0.16); }

    .hero-dock-items {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        max-width: 780px;
        opacity: 1;
        overflow-x: auto;
        scrollbar-width: none;
        transition: max-width 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease, margin 0.3s ease;
    }
    .hero-dock-items::-webkit-scrollbar { display: none; }
    .hero-desk-dock.is-minimized .hero-dock-items {
        max-width: 0;
        opacity: 0;
        pointer-events: none;
        overflow: hidden;
    }
    .hero-dock-toggle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: transparent;
        color: #1A1528;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background 0.2s, color 0.2s;
    }
    .hero-dock-toggle:hover { background: rgba(155, 127, 232, 0.16); }
    .hero.is-studio-night .hero-dock-toggle { color: #F8F6FC; }
    .hero-desk-dock:not(.is-minimized) .hero-dock-toggle .icon-open { display: none; }
    .hero-desk-dock.is-minimized .hero-dock-toggle .icon-close { display: none; }

    .hero-3d-ctrl-btn {
        display: inline-flex; align-items: center; gap: 5px; border: none; background: transparent;
        color: #4A4060; font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 600;
        padding: 7px 12px; border-radius: 999px; cursor: pointer; text-decoration: none;
        transition: background 0.18s, color 0.18s, transform 0.18s; white-space: nowrap;
    }
    .hero-3d-ctrl-btn:hover { background: rgba(155, 127, 232, 0.14); color: #1A1528; }
    .hero-3d-ctrl-btn.active { background: #1A1528 !important; color: #FFFFFF !important; }
    .hero-3d-ctrl-btn.is-cta {
        background: linear-gradient(135deg, #9B7FE8, #E88BB8);
        color: #FFFFFF; font-family: 'Syne', sans-serif; font-weight: 700;
    }
    .hero-3d-ctrl-btn.is-cta:hover { transform: translateY(-1px); filter: brightness(1.04); }
    .hero-3d-ctrl-sep { width: 1px; height: 18px; background: rgba(26, 21, 40, 0.12); margin: 0 3px; flex-shrink: 0; }

    @media (max-width: 900px) {
        .hero-desk-dock { bottom: 16px; right: 16px; }
        .hero-3d-hud { left: 16px; right: 16px; bottom: 82px; max-width: none; }
    }
</style>

<div class="hero-3d-fullstage" id="hero3dWrap" aria-label="Interactive 3D creative studio desk">
    <canvas class="hero-3d-canvas" id="hero3dCanvas"></canvas>
    <div class="hero-3d-grade-overlay" aria-hidden="true"></div>

    <div class="hero-3d-tooltip" id="hero3dTooltip"></div>

    <div class="hero-3d-hud" id="hero3dHud" role="dialog" aria-live="polite">
        <div class="hero-3d-hud-eyebrow" id="hudEyebrow">STUDIO VIEW</div>
        <div class="hero-3d-hud-title" id="hudTitle">KAP Creative Desk</div>
        <p class="hero-3d-hud-desc" id="hudDesc">Explore interactive visual systems and clean front-end engineering.</p>
        <div class="hero-3d-hud-actions">
            <a href="{{ route('landing.portfolio') }}" class="hero-3d-hud-cta" id="hudCta">View Works ↗</a>
            <button type="button" class="hero-3d-hud-back" id="hudResetBtn">← Desk View</button>
        </div>
    </div>

    <div class="hero-desk-dock is-minimized" id="heroDeskDock" aria-label="Portfolio actions and 3D room explorer">
        <div class="hero-dock-items">
            <a href="{{ route('landing.portfolio') }}" class="hero-3d-ctrl-btn is-cta">See My Work ↗</a>
            <a href="{{ $cvLink }}" class="hero-3d-ctrl-btn" {{ $hasCv ? 'target="_blank" download' : '' }}>CV →</a>
            <span class="hero-3d-ctrl-sep" aria-hidden="true"></span>
            <button type="button" class="hero-3d-ctrl-btn active" data-cam="desk">Monitor</button>
            <button type="button" class="hero-3d-ctrl-btn" data-cam="pegboard">Pegboard</button>
            <button type="button" class="hero-3d-ctrl-btn" data-cam="left">Left Shelf</button>
            <button type="button" class="hero-3d-ctrl-btn" data-cam="right">Right Corner</button>
            <button type="button" class="hero-3d-ctrl-btn" data-cam="room">Wide Room</button>
            <span class="hero-3d-ctrl-sep" aria-hidden="true"></span>
            <button type="button" class="hero-3d-ctrl-btn" id="hero3dLightBtn" title="Toggle Day / Cozy Night Studio">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                <span id="hero3dLightLabel">Night</span>
            </button>
        </div>
        <button type="button" class="hero-dock-toggle" id="heroDockToggle" aria-label="Toggle studio controls" aria-expanded="false" title="Studio Controls">
            <svg class="icon-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
            <svg class="icon-close" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
(function () {
    const heroEl     = document.getElementById('heroCollageStage');
    const wrap       = document.getElementById('hero3dWrap');
    const canvas     = document.getElementById('hero3dCanvas');
    const tooltip    = document.getElementById('hero3dTooltip');
    const hud        = document.getElementById('hero3dHud');
    const hudEyebrow = document.getElementById('hudEyebrow');
    const hudTitle   = document.getElementById('hudTitle');
    const hudDesc    = document.getElementById('hudDesc');
    const hudCta     = document.getElementById('hudCta');
    const hudReset   = document.getElementById('hudResetBtn');
    const lightBtn   = document.getElementById('hero3dLightBtn');
    const lightLabel = document.getElementById('hero3dLightLabel');
    const deskDock   = document.getElementById('heroDeskDock');
    const dockToggle = document.getElementById('heroDockToggle');
    if (deskDock && dockToggle) {
        dockToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isMin = deskDock.classList.toggle('is-minimized');
            dockToggle.setAttribute('aria-expanded', isMin ? 'false' : 'true');
        });
    }
    const ART_URLS   = @json($studioArtUrls);

    if (!wrap || !canvas || typeof THREE === 'undefined') return;

    // ── Filmic Blender Cycles-Grade WebGL Renderer ──
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, alpha: false, antialias: true, powerPreference: 'high-performance' });
    } catch (e) {
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 0.96;

    const scene = new THREE.Scene();
    let isNightMode = false;
    const dayBg   = new THREE.Color(0x7DA8D6);
    const nightBg = new THREE.Color(0x0E0B1C);
    scene.background = dayBg.clone();
    scene.fog = new THREE.Fog(0x7DA8D6, 15, 32);

    // ── HIGH-CONTRAST STUDIO HDRI (Dark room surroundings + bright window & overhead key = REAL GLOSS!) ──
    {
        const pmrem = new THREE.PMREMGenerator(renderer);
        const envScene = new THREE.Scene();
        envScene.background = new THREE.Color(0x28324E); // Darker surroundings so glossy specular highlights POP!
        // Bright warm afternoon window key panel on right
        const winBox = new THREE.Mesh(new THREE.PlaneGeometry(11, 13), new THREE.MeshBasicMaterial({ color: 0xFFF2D6, side: THREE.DoubleSide }));
        winBox.position.set(10, 4.5, 4); winBox.lookAt(0, 0, 0); envScene.add(winBox);
        // Focused crisp overhead studio strip light
        const topStrip = new THREE.Mesh(new THREE.PlaneGeometry(14, 3.5), new THREE.MeshBasicMaterial({ color: 0xFFFFFF, side: THREE.DoubleSide }));
        topStrip.position.set(0, 11, 4); topStrip.lookAt(0, 0, 0); envScene.add(topStrip);
        // Subtle cool sky rim strip on far left
        const coolStrip = new THREE.Mesh(new THREE.PlaneGeometry(6, 10), new THREE.MeshBasicMaterial({ color: 0x8FB8F0, side: THREE.DoubleSide }));
        coolStrip.position.set(-11, 4, 5); coolStrip.lookAt(0, 0, 0); envScene.add(coolStrip);
        scene.environment = pmrem.fromScene(envScene, 0.025).texture;
        pmrem.dispose();
    }

    // ═══════════════════════════════════════════════════════════════
    // HIGH-RES PROCEDURAL PBR TEXTURES (Plastic Micro-Grain, Pegboard, Desk, Leaves, AO)
    // ═══════════════════════════════════════════════════════════════
    function makeMicroGrainBump(size = 256, contrast = 18) {
        const c = document.createElement('canvas'); c.width = size; c.height = size;
        const ctx = c.getContext('2d');
        const img = ctx.createImageData(size, size);
        for (let i = 0; i < img.data.length; i += 4) {
            const v = 128 + Math.floor((Math.random() - 0.5) * contrast);
            img.data[i] = img.data[i+1] = img.data[i+2] = v; img.data[i+3] = 255;
        }
        ctx.putImageData(img, 0, 0);
        const t = new THREE.CanvasTexture(c);
        t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(6, 6);
        return t;
    }

    function makePegboardTextures() {
        const size = 512;
        const colC = document.createElement('canvas'); colC.width = size; colC.height = size;
        const cc = colC.getContext('2d');
        // Richer mid-tone pastel cerulean-periwinkle (no washed-out white clipping!)
        cc.fillStyle = '#7DAAD8';
        cc.fillRect(0, 0, size, size);
        // Visible tactile matte powder-coat grain
        for (let i = 0; i < 1800; i++) {
            cc.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.06)' : 'rgba(18,32,62,0.045)';
            cc.fillRect(Math.random() * size, Math.random() * size, 3, 3);
        }

        const bmpC = document.createElement('canvas'); bmpC.width = size; bmpC.height = size;
        const bc = bmpC.getContext('2d');
        bc.fillStyle = '#DCDCDC'; bc.fillRect(0, 0, size, size);

        const step = 64;
        for (let y = step / 2; y < size; y += step) {
            for (let x = step / 2; x < size; x += step) {
                // Deep chamfered shadow inside each peg hole (lit from right window!)
                const grad = cc.createRadialGradient(x + 3, y - 3, 2, x, y, 12.5);
                grad.addColorStop(0, '#2F4A72');
                grad.addColorStop(0.55, '#466796');
                grad.addColorStop(0.88, '#658BB8');
                grad.addColorStop(1, '#7DAAD8');
                cc.fillStyle = grad;
                cc.beginPath(); cc.arc(x, y, 12, 0, Math.PI * 2); cc.fill();

                // Crisp specular catchlight on left-bottom lip of each hole
                cc.strokeStyle = 'rgba(255,255,255,0.42)';
                cc.lineWidth = 1.6;
                cc.beginPath(); cc.arc(x, y, 12, Math.PI * 0.55, Math.PI * 1.18); cc.stroke();

                bc.fillStyle = '#101010';
                bc.beginPath(); bc.arc(x, y, 11, 0, Math.PI * 2); bc.fill();
            }
        }
        const map = new THREE.CanvasTexture(colC);
        map.colorSpace = THREE.SRGBColorSpace; map.wrapS = map.wrapT = THREE.RepeatWrapping; map.repeat.set(6.66, 5.0);
        const bump = new THREE.CanvasTexture(bmpC);
        bump.wrapS = bump.wrapT = THREE.RepeatWrapping; bump.repeat.set(6.66, 5.0);
        return { map, bump };
    }

    function makeDeskSurfaceTex() {
        const c = document.createElement('canvas'); c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        // Richer warm slate-stone matte studio desk (catches real specular reflections & shadows!)
        ctx.fillStyle = '#C9C4D8'; ctx.fillRect(0, 0, 512, 512);
        for (let y = 0; y < 512; y += 3) {
            ctx.strokeStyle = y % 6 === 0 ? 'rgba(255,255,255,0.16)' : 'rgba(32,26,56,0.06)';
            ctx.lineWidth = 1.5;
            ctx.beginPath(); ctx.moveTo(0, y);
            for (let x = 0; x <= 512; x += 32) ctx.lineTo(x, y + Math.sin(x * 0.02 + y * 0.03) * 2.5);
            ctx.stroke();
        }
        for (let i = 0; i < 1200; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.12)' : 'rgba(24,18,44,0.05)';
            ctx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace; tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(4, 2);
        return tex;
    }

    function makeSnakeLeafTex() {
        const c = document.createElement('canvas'); c.width = 256; c.height = 512;
        const ctx = c.getContext('2d');
        const g = ctx.createLinearGradient(0, 512, 0, 0);
        g.addColorStop(0, '#224F36'); g.addColorStop(0.5, '#2E6946'); g.addColorStop(1, '#3E8255');
        ctx.fillStyle = g; ctx.fillRect(0, 0, 256, 512);
        // Natural horizontal variegated sansevieria cross-bands
        for (let y = 16; y < 500; y += 26) {
            ctx.fillStyle = 'rgba(156, 214, 146, 0.44)';
            ctx.beginPath();
            ctx.moveTo(14, y);
            ctx.bezierCurveTo(85, y - 10, 170, y + 12, 242, y - 3);
            ctx.lineTo(242, y + 11);
            ctx.bezierCurveTo(170, y + 24, 85, y + 4, 14, y + 12);
            ctx.closePath();
            ctx.fill();
        }
        // Subtle vertical fiber streaks
        for (let x = 20; x < 236; x += 14) {
            ctx.fillStyle = 'rgba(16, 42, 26, 0.14)';
            ctx.fillRect(x, 0, 2, 512);
        }
        // Crisp golden-chartreuse outer leaf margin
        ctx.fillStyle = '#B8DF66';
        ctx.fillRect(0, 0, 18, 512); ctx.fillRect(238, 0, 18, 512);
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    function makeEcheveriaTex() {
        const c = document.createElement('canvas'); c.width = 128; c.height = 256;
        const ctx = c.getContext('2d');
        const g = ctx.createLinearGradient(0, 256, 0, 0);
        g.addColorStop(0.0, '#2E6E52');
        g.addColorStop(0.52, '#5AB088');
        g.addColorStop(0.84, '#92D4B0');
        g.addColorStop(0.95, '#E88FA6'); // Real Echeveria rosy-blush pointed tip!
        g.addColorStop(1.0, '#D96A88');
        ctx.fillStyle = g; ctx.fillRect(0, 0, 128, 256);
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    function makeHeartLeafTex() {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        const g = ctx.createLinearGradient(0, 256, 0, 0);
        g.addColorStop(0, '#286442'); g.addColorStop(0.6, '#3D8C5C'); g.addColorStop(1, '#5DB075');
        ctx.fillStyle = g; ctx.fillRect(0, 0, 256, 256);
        // Central midrib + organic branching lateral veins
        ctx.strokeStyle = 'rgba(176, 232, 168, 0.55)';
        ctx.lineWidth = 5;
        ctx.beginPath(); ctx.moveTo(128, 250); ctx.lineTo(128, 18); ctx.stroke();
        ctx.lineWidth = 2.5;
        for (let i = 0; i < 5; i++) {
            const y = 215 - i * 38;
            ctx.beginPath(); ctx.moveTo(128, y); ctx.quadraticCurveTo(80, y - 16, 36, y - 34); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(128, y); ctx.quadraticCurveTo(176, y - 16, 220, y - 34); ctx.stroke();
        }
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    // ── True 3D Sculpted Botanical Geometry Builders ──
    function buildSnakeBladeGeo(height, width, twist = 0.25, arch = 0.05) {
        const geo = new THREE.BoxGeometry(width, height, 0.014, 6, 16, 1);
        geo.translate(0, height / 2, 0);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            let x = pos.getX(i), y = pos.getY(i), z = pos.getZ(i);
            const t = Math.max(0, Math.min(1, y / height));
            // Natural sword taper: narrow base -> plump middle -> crisp pointed tip
            const taper = Math.sin(Math.pow(t, 0.72) * Math.PI * 0.92 + 0.25) * (1 - Math.pow(t, 4.5));
            x *= Math.max(0.02, taper);
            // Concave V-cup cross section + graceful S-wave + outward arch
            const cup = (x * x) * 6.5;
            const sCurve = Math.sin(t * Math.PI * 1.4) * arch + t * t * arch * 1.1;
            z = z * (1 - t * 0.65) + cup + sCurve;
            // Subtle organic twist along length
            const ang = t * twist;
            const rx = x * Math.cos(ang) - z * Math.sin(ang);
            const rz = x * Math.sin(ang) + z * Math.cos(ang);
            pos.setXYZ(i, rx, y, rz);
        }
        geo.computeVertexNormals();
        return geo;
    }

    function buildEcheveriaLeafGeo(len, wid) {
        const geo = new THREE.BoxGeometry(wid, len, 0.042, 6, 10, 2);
        geo.translate(0, len / 2, 0);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            let x = pos.getX(i), y = pos.getY(i), z = pos.getZ(i);
            const t = Math.max(0, Math.min(1, y / len));
            // Spoon-shaped succulent profile: wider near 62%, sharp pointed tip at 1.0
            const profile = Math.sin(Math.pow(t, 0.78) * Math.PI) * (0.45 + 0.75 * Math.sin(t * Math.PI * 0.85));
            x *= Math.max(0.03, profile);
            // Plump fleshy underside, slightly cupped upper face, curving gently upward at tip
            const thick = Math.sin(t * Math.PI) * (1 - Math.abs(x / (wid * 0.6 + 0.001)) * 0.55);
            z = z * Math.max(0.18, thick) + Math.pow(t, 2.2) * 0.045;
            pos.setXYZ(i, x, y, z);
        }
        geo.computeVertexNormals();
        return geo;
    }

    function buildHeartLeafGeo(size) {
        const geo = new THREE.PlaneGeometry(size, size * 1.18, 10, 12);
        geo.translate(0, size * 0.56, 0);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            let x = pos.getX(i), y = pos.getY(i), z = pos.getZ(i);
            const u = x / (size * 0.5); // -1..1
            const t = Math.max(0, Math.min(1, y / (size * 1.18))); // 0..1
            // Heart-shaped leaf contour: rounded lobes at base, graceful acuminate pointed tip
            const widthFactor = Math.sin(Math.pow(t, 0.62) * Math.PI) * (1.05 - 0.15 * t);
            x *= Math.max(0.01, widthFactor);
            // Heart notch at the base
            y -= (1 - t) * (1 - Math.abs(u)) * size * 0.12;
            // Realistic midrib V-fold + graceful downward droop along length
            const vFold = Math.abs(u) * size * 0.11 * Math.sin(t * Math.PI);
            const droop = -Math.pow(t, 1.85) * size * 0.34;
            z = vFold + droop;
            pos.setXYZ(i, x, y, z);
        }
        geo.computeVertexNormals();
        return geo;
    }

    // Soft Contact Ambient Occlusion Decal Texture (Secret to Blender Cycles grounded look!)
    const aoCanvas = document.createElement('canvas'); aoCanvas.width = 128; aoCanvas.height = 128;
    const aoCtx = aoCanvas.getContext('2d');
    const aoG = aoCtx.createRadialGradient(64, 64, 8, 64, 64, 62);
    aoG.addColorStop(0, 'rgba(18, 14, 34, 0.44)');
    aoG.addColorStop(0.55, 'rgba(18, 14, 34, 0.16)');
    aoG.addColorStop(1, 'rgba(18, 14, 34, 0)');
    aoCtx.fillStyle = aoG; aoCtx.fillRect(0, 0, 128, 128);
    const contactAoTex = new THREE.CanvasTexture(aoCanvas);

    function addContactAO(parent, x, y, z, w, d, opacity = 0.72) {
        const m = new THREE.Mesh(
            new THREE.PlaneGeometry(w, d),
            new THREE.MeshBasicMaterial({
                map: contactAoTex, transparent: true, opacity, depthWrite: false,
                polygonOffset: true, polygonOffsetFactor: -1, polygonOffsetUnits: -1,
            })
        );
        m.rotation.x = -Math.PI / 2;
        m.position.set(x, y + 0.004, z);
        m.userData.ignoreRaycast = true;
        m.raycast = () => {};
        parent.add(m);
        return m;
    }

    function makeSimpleCardTex(lines, bgHex, fgHex, accentHex, w = 256, h = 320) {
        const c = document.createElement('canvas'); c.width = w; c.height = h;
        const ctx = c.getContext('2d');
        ctx.fillStyle = bgHex; ctx.fillRect(0, 0, w, h);
        ctx.fillStyle = accentHex; ctx.fillRect(0, 0, w, 46);
        ctx.fillStyle = '#FFFFFF'; ctx.font = '700 18px DM Sans, sans-serif'; ctx.textAlign = 'left';
        ctx.fillText(lines[0] || '', 18, 29);
        ctx.fillStyle = fgHex; ctx.font = '800 42px Syne, sans-serif';
        ctx.fillText(lines[1] || '', 18, 118);
        ctx.fillStyle = 'rgba(26,21,40,0.48)'; ctx.font = '600 15px DM Sans, sans-serif';
        ctx.fillText(lines[2] || '', 18, 160);
        ctx.fillStyle = 'rgba(26,21,40,0.10)';
        for (let i = 0; i < 4; i++) ctx.fillRect(18, 194 + i * 24, w - 56 - i * 18, 7);
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    // ── True 3D Sculpted Hardware Geometry Builders (Curved CRT Glass, Dish Keycaps, Hollow Bezel) ──
    function buildCurvedCrtPlane(w, h, bulge = 0.048) {
        const geo = new THREE.PlaneGeometry(w, h, 24, 18);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            const x = pos.getX(i), y = pos.getY(i);
            const nx = x / (w * 0.5);
            const ny = y / (h * 0.5);
            const r2 = nx * nx + ny * ny;
            const z = Math.max(0, 1 - r2 * 0.52) * bulge;
            pos.setZ(i, z);
        }
        geo.computeVertexNormals();
        return geo;
    }

    function buildKeycapGeo(w, d, h = 0.068) {
        // Real sculpted PBT keycap: tapered walls + concave spherical finger scoop on top!
        const geo = new THREE.BoxGeometry(w, h, d, 4, 2, 4);
        geo.translate(0, h / 2, 0);
        const pos = geo.attributes.position;
        for (let i = 0; i < pos.count; i++) {
            let x = pos.getX(i), y = pos.getY(i), z = pos.getZ(i);
            const t = y / h; // 0 at bottom, 1 at top
            // Taper inward toward top face
            const shrink = 1 - t * 0.16;
            x *= shrink; z *= shrink;
            // Subtle concave dish scoop on the top face
            if (t > 0.85) {
                const nx = x / (w * 0.44 + 0.001);
                const nz = z / (d * 0.44 + 0.001);
                const scoop = Math.max(0, 1 - (nx * nx + nz * nz) * 0.85) * 0.011;
                y -= scoop;
            }
            pos.setXYZ(i, x, y, z);
        }
        geo.computeVertexNormals();
        return geo;
    }

    function makeSmileyTex() {
        const c = document.createElement('canvas'); c.width = 128; c.height = 128;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#FFD24C'; ctx.beginPath(); ctx.arc(64, 64, 62, 0, Math.PI * 2); ctx.fill();
        ctx.strokeStyle = '#E5A824'; ctx.lineWidth = 4; ctx.stroke();
        ctx.fillStyle = '#1B152C';
        ctx.beginPath(); ctx.arc(44, 52, 8, 0, Math.PI * 2); ctx.arc(84, 52, 8, 0, Math.PI * 2); ctx.fill();
        ctx.strokeStyle = '#1B152C'; ctx.lineWidth = 7; ctx.lineCap = 'round';
        ctx.beginPath(); ctx.arc(64, 64, 26, 0.22 * Math.PI, 0.78 * Math.PI); ctx.stroke();
        const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
        return t;
    }

    function makeBadgeTex(label, bg = '#241D38', fg = '#F4EFE6') {
        const c = document.createElement('canvas'); c.width = 256; c.height = 64;
        const ctx = c.getContext('2d');
        ctx.fillStyle = bg; ctx.fillRect(0, 0, 256, 64);
        ctx.fillStyle = fg; ctx.font = '800 26px Syne, sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(label, 128, 34);
        const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
        return t;
    }

    const smileyTex = makeSmileyTex();
    const kapBadgeTex = makeBadgeTex('KAP · 96', '#221C35', '#F4EEE3');
    function makeRetroPlasticTex(baseHex = '#DFD5C3') {
        const c = document.createElement('canvas'); c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 512, 512);
        // Fine tactile injection-molded retro ABS stipple grain
        for (let i = 0; i < 4200; i++) {
            const x = Math.random() * 512, y = Math.random() * 512;
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.12)' : 'rgba(42,34,26,0.065)';
            ctx.fillRect(x, y, 2, 2);
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace; tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(3, 3);
        return tex;
    }

    function makeKeycapTex(baseHex = '#EDEAF4', legendHex = 'rgba(26,21,40,0.28)') {
        const c = document.createElement('canvas'); c.width = 128; c.height = 128;
        const ctx = c.getContext('2d');
        ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 128, 128);
        // Fine PBT keycap grain
        for (let i = 0; i < 320; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(26,21,40,0.04)';
            ctx.fillRect(Math.random() * 128, Math.random() * 128, 2, 2);
        }
        // Subtle minimalist sub-legend bar in top-left corner of keycap
        ctx.fillStyle = legendHex;
        ctx.fillRect(28, 30, 32, 8);
        const tex = new THREE.CanvasTexture(c); tex.colorSpace = THREE.SRGBColorSpace;
        return tex;
    }

    function makePowderCoatTex(baseHex = '#1F1B2B') {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 256, 256);
        // Fine tactile satin powder-coated anodized metal micro-speckle
        for (let i = 0; i < 3200; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.14)';
            ctx.fillRect(Math.random() * 256, Math.random() * 256, 1.5, 1.5);
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace; tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(3, 3);
        return tex;
    }

    function makePaintedWoodTex(baseHex = '#6EC299', grainHex = '#4E9E76') {
        const c = document.createElement('canvas'); c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 512, 512);
        // Subtle fine lacquered ash-wood grain lines
        for (let y = 0; y < 512; y += 3) {
            ctx.strokeStyle = grainHex;
            ctx.globalAlpha = 0.14 + Math.random() * 0.14;
            ctx.lineWidth = 1.2 + Math.random() * 1.4;
            ctx.beginPath(); ctx.moveTo(0, y);
            for (let x = 0; x <= 512; x += 32) ctx.lineTo(x, y + Math.sin(x * 0.018 + y * 0.03) * 2.5);
            ctx.stroke();
        }
        ctx.globalAlpha = 1.0;
        // Micro satin lacquer speckle
        for (let i = 0; i < 1600; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.06)' : 'rgba(18,48,34,0.045)';
            ctx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace; tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(2, 2);
        return tex;
    }

    const grainBump      = makeMicroGrainBump();
    const powderCoatTex  = makePowderCoatTex('#1E1A2A');
    const mintWoodTex    = makePaintedWoodTex('#6EC299', '#4A9670');
    const mintBackTex    = makePaintedWoodTex('#56A880', '#3F8663');
    const retroCreamTex  = makeRetroPlasticTex('#DFD5C3');
    const retroDarkTex   = makeRetroPlasticTex('#B9AFA0');
    const keycapPbtTex   = makeKeycapTex('#F2EFF8', 'rgba(26,21,40,0.24)');
    const pegTex         = makePegboardTextures();
    const deskSurfTex = makeDeskSurfaceTex();
    const snakeTex    = makeSnakeLeafTex();
    const echevTex    = makeEcheveriaTex();
    const heartTex    = makeHeartLeafTex();

    // ── True Blender Physical PBR Materials (clearcoat, roughness variation, brushed metal) ──
    const physMat = (hex, r = 0.55, m = 0.04, cc = 0.14, ccr = 0.35, bump = 0.004) => new THREE.MeshPhysicalMaterial({
        color: hex, roughness: r, metalness: m, clearcoat: cc, clearcoatRoughness: ccr,
        bumpMap: bump > 0 ? grainBump : null, bumpScale: bump,
    });
    const metalMat = (hex, r = 0.22, m = 0.88) => new THREE.MeshStandardMaterial({ color: hex, roughness: r, metalness: m });

    const matPegboard  = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: pegTex.map, bumpMap: pegTex.bump, bumpScale: 0.08, roughness: 0.62, metalness: 0.06, clearcoat: 0.16, clearcoatRoughness: 0.35 });
    const matDesk      = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: deskSurfTex, bumpMap: deskSurfTex, bumpScale: 0.014, roughness: 0.36, metalness: 0.06, clearcoat: 0.32, clearcoatRoughness: 0.28 });
    const matWallSide  = physMat(0xB9B2CF, 0.82, 0.02, 0.0, 0.5, 0.01);
    const matCream     = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: retroCreamTex, bumpMap: grainBump, bumpScale: 0.018, roughness: 0.42, metalness: 0.03, clearcoat: 0.28, clearcoatRoughness: 0.28 });
    const matCreamDark = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: retroDarkTex, bumpMap: grainBump, bumpScale: 0.020, roughness: 0.50, metalness: 0.04, clearcoat: 0.18, clearcoatRoughness: 0.36 });
    const matKeyWhite  = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: keycapPbtTex, bumpMap: grainBump, bumpScale: 0.012, roughness: 0.44, metalness: 0.02, clearcoat: 0.16, clearcoatRoughness: 0.34 });
    const matInk       = physMat(0x181326, 0.26, 0.24, 0.62, 0.16, 0.006);
    const matLampMetal = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: powderCoatTex, bumpMap: grainBump, bumpScale: 0.015, roughness: 0.34, metalness: 0.52, clearcoat: 0.38, clearcoatRoughness: 0.26 });
    const matEnamelIn  = new THREE.MeshStandardMaterial({ color: 0xFFF7E8, emissive: 0xFFE2B0, emissiveIntensity: 0.45, roughness: 0.22, metalness: 0.05, side: THREE.BackSide });
    const matLeather   = physMat(0x261E30, 0.56, 0.05, 0.18, 0.48, 0.024);
    const matMetal     = metalMat(0xDCD8E8, 0.16, 0.92);
    const matBrass     = metalMat(0xE8B962, 0.18, 0.90);
    const matCeramic   = physMat(0xEAE6F2, 0.16, 0.04, 0.92, 0.08, 0.004);
    const matLavender  = physMat(0x8E6EE6, 0.34, 0.05, 0.42, 0.20, 0.008);
    const matPink      = physMat(0xE882B2, 0.32, 0.05, 0.48, 0.18, 0.008);
    const matPeach     = physMat(0xF59052, 0.24, 0.05, 0.72, 0.14, 0.006);
    const matSky       = physMat(0x78ACEF, 0.34, 0.05, 0.42, 0.20, 0.008);
    const matMintShelf = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: mintWoodTex, bumpMap: mintWoodTex, bumpScale: 0.016, roughness: 0.42, metalness: 0.04, clearcoat: 0.28, clearcoatRoughness: 0.30 });
    const matMintBack  = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, map: mintBackTex, bumpMap: mintBackTex, bumpScale: 0.014, roughness: 0.56, metalness: 0.03, clearcoat: 0.12 });
    const matYellow    = physMat(0xF5C249, 0.26, 0.08, 0.58, 0.16, 0.006);
    const matCoral     = physMat(0xE25646, 0.38, 0.05, 0.32, 0.24, 0.008);
    const matWhite     = physMat(0xEDEAF4, 0.42, 0.03, 0.24, 0.28, 0.006);
    const matWoodPen   = physMat(0xD8AC7C, 0.64, 0.02, 0.08, 0.45, 0.012);
    const matSnakeLeaf = new THREE.MeshPhysicalMaterial({ map: snakeTex, roughness: 0.36, metalness: 0.02, clearcoat: 0.38, clearcoatRoughness: 0.28, side: THREE.DoubleSide });
    const matEchevLeaf = new THREE.MeshPhysicalMaterial({ map: echevTex, roughness: 0.42, metalness: 0.02, clearcoat: 0.28, clearcoatRoughness: 0.36 });
    const matHeartLeaf = new THREE.MeshPhysicalMaterial({ map: heartTex, roughness: 0.34, metalness: 0.02, clearcoat: 0.42, clearcoatRoughness: 0.24, side: THREE.DoubleSide });
    const matStemGreen = physMat(0x2D6944, 0.55, 0.02, 0.15, 0.4, 0.005);
    const matSuccMint  = physMat(0x49A276, 0.38, 0.02, 0.36, 0.28, 0.008);
    const matSuccGold  = physMat(0xB4CB56, 0.38, 0.02, 0.36, 0.28, 0.008);
    const matLampBulb  = new THREE.MeshStandardMaterial({ color: 0xFFF7DC, emissive: 0xFFD27A, emissiveIntensity: 2.2, roughness: 0.12 });
    const matCrtGlass  = new THREE.MeshPhysicalMaterial({ color: 0xFFFFFF, transparent: true, opacity: 0.16, roughness: 0.04, metalness: 0.12, clearcoat: 1.0, clearcoatRoughness: 0.03 });

    // ── First-Person Desk Camera & Multi-Zone Room Explorer Presets ──
    const camera = new THREE.PerspectiveCamera(33, 1, 0.1, 80);

    function getDeskPreset() {
        const w = Math.max(1, wrap.clientWidth || window.innerWidth);
        const h = Math.max(1, wrap.clientHeight || window.innerHeight);
        const aspect = w / h;
        const portraitBoost = aspect < 1.0 ? Math.min(1, (1.0 - aspect) / 0.50) : 0;
        const narrow = w < 1100 || aspect < 1.0;
        return {
            pos: narrow
                ? new THREE.Vector3(0, 1.92 - portraitBoost * 0.04, 7.55 + portraitBoost * 1.15)
                : new THREE.Vector3(0, 1.84, 6.72),
            look: new THREE.Vector3(0, 1.48 + portraitBoost * 0.22, -0.58),
        };
    }

    const CAM_PRESETS = {
        desk:     getDeskPreset(),
        pegboard: { pos: new THREE.Vector3(-0.35, 2.72, 4.15), look: new THREE.Vector3(-0.45, 2.72, -1.65) },
        left:     { pos: new THREE.Vector3(-2.35, 1.92, 3.85), look: new THREE.Vector3(-2.35, 1.34, -0.85) },
        right:    { pos: new THREE.Vector3(3.30, 1.62, 3.70),  look: new THREE.Vector3(3.50, 1.00, -0.70) },
        room:     { pos: new THREE.Vector3(-1.35, 2.65, 8.25), look: new THREE.Vector3(0.15, 1.48, -0.55) },
    };

    let activePreset = 'desk';
    const curCamPos  = CAM_PRESETS.desk.pos.clone();
    const curCamLook = CAM_PRESETS.desk.look.clone();
    const tgtCamPos  = CAM_PRESETS.desk.pos.clone();
    const tgtCamLook = CAM_PRESETS.desk.look.clone();
    camera.position.copy(curCamPos);
    camera.lookAt(curCamLook);

    // ── DRAMATIC BLENDER LIGHTING RIG (Low Ambient + Strong Warm Afternoon Window Sun = REAL SHADOWS & DEPTH!) ──
    const hemiLight = new THREE.HemisphereLight(0xDCE8FF, 0x565C7A, 0.42);
    scene.add(hemiLight);

    const windowSun = new THREE.DirectionalLight(0xFFE4B8, 3.25);
    windowSun.position.set(8.2, 4.8, 3.6);
    windowSun.castShadow = true;
    windowSun.shadow.mapSize.set(2048, 2048);
    windowSun.shadow.radius = 3.2;
    windowSun.shadow.camera.near = 1.0;
    windowSun.shadow.camera.far = 28.0;
    windowSun.shadow.camera.left = -9.0;
    windowSun.shadow.camera.right = 9.0;
    windowSun.shadow.camera.top = 7.0;
    windowSun.shadow.camera.bottom = -5.0;
    windowSun.shadow.bias = -0.0003;
    windowSun.shadow.normalBias = 0.016;
    scene.add(windowSun);

    const fillCool = new THREE.DirectionalLight(0x88B4F2, 0.30);
    fillCool.position.set(-7.0, 3.8, 4.2);
    scene.add(fillCool);

    const lampPoint = new THREE.PointLight(0xFFCB78, 2.2, 7.8, 1.5);
    lampPoint.position.set(-1.90, 1.82, 0.24);
    lampPoint.castShadow = true;
    lampPoint.shadow.mapSize.set(1024, 1024);
    lampPoint.shadow.bias = -0.0008;
    lampPoint.shadow.normalBias = 0.018;
    lampPoint.shadow.radius = 4;
    scene.add(lampPoint);

    const monitorGlow = new THREE.PointLight(0xA688FF, 0.95, 5.5, 1.8);
    monitorGlow.position.set(0, 1.92, 0.85);
    scene.add(monitorGlow);

    // Pop-Out Rim Backlight behind the CRT Monitor (gives sculpted 3D silhouette separation!)
    const rimBackLight = new THREE.PointLight(0xFFD6EC, 1.8, 6.2, 1.7);
    rimBackLight.position.set(0, 2.35, -1.25);
    scene.add(rimBackLight);

    // Subtle Warm Desk GI Bounce Light (simulates Blender Cycles afternoon sun bouncing off tabletop!)
    const deskBounce = new THREE.PointLight(0xFFE0C2, 0.78, 8.5, 1.4);
    deskBounce.position.set(1.2, 0.55, 1.55);
    scene.add(deskBounce);

    const room = new THREE.Group();
    scene.add(room);

    const interactiveMeshes = [];
    function tagInteractive(group, key, label) {
        group.traverse(child => {
            if (child.isMesh) {
                child.userData.interactiveKey = key;
                child.userData.interactiveLabel = label;
                interactiveMeshes.push(child);
            }
        });
    }

    function roundedBox(w, h, d, r, mat, bevel = 0.03) {
        const s = new THREE.Shape();
        const x = -w / 2, y = -d / 2;
        s.moveTo(x + r, y); s.lineTo(x + w - r, y);
        s.quadraticCurveTo(x + w, y, x + w, y + r);
        s.lineTo(x + w, y + d - r);
        s.quadraticCurveTo(x + w, y + d, x + w - r, y + d);
        s.lineTo(x + r, y + d);
        s.quadraticCurveTo(x, y + d, x, y + d - r);
        s.lineTo(x, y + r);
        s.quadraticCurveTo(x, y, x + r, y);
        const geo = new THREE.ExtrudeGeometry(s, {
            depth: h, bevelEnabled: true, bevelSegments: 5, steps: 1, bevelSize: bevel, bevelThickness: bevel,
        });
        geo.rotateX(-Math.PI / 2);
        const mesh = new THREE.Mesh(geo, mat);
        mesh.castShadow = true;
        mesh.receiveShadow = true;
        return mesh;
    }

    // ═══════════════════════════════════════════════════════════════
    // 1. STUDIO ROOM ENCLOSURE (RECESSED PEGBOARD WALL + BASEBOARD + OAK SHELF + DESK + VENETIAN WINDOW)
    // ═══════════════════════════════════════════════════════════════
    // Extended 3D Blue Pegboard Wall (extends seamlessly upward so scroll-opener PORTOFOLIO sits directly on the upper pegboard!)
    const pegWall = new THREE.Mesh(new THREE.BoxGeometry(18.0, 12.6, 0.16), matPegboard);
    pegWall.position.set(0.0, 6.1, -1.78);
    pegWall.receiveShadow = true;
    room.add(pegWall);

    // Architectural Upper Studio Wall & Oak Crown Rail above Extended Pegboard
    const matUpperWall = physMat(0xDCE7F7, 0.86, 0.0, 0.04, 0.8, 0.012);
    const dayUpperWallC = new THREE.Color(0xDCE7F7), nightUpperWallC = new THREE.Color(0x161D33);
    const upperStudioWall = new THREE.Mesh(new THREE.BoxGeometry(18.0, 7.2, 0.18), matUpperWall);
    upperStudioWall.position.set(0, 16.0, -1.80);
    upperStudioWall.receiveShadow = true;
    room.add(upperStudioWall);
    const pegCrownRail = new THREE.Mesh(new THREE.BoxGeometry(15.2, 0.14, 0.14), physMat(0xEAE2D6, 0.46, 0.02, 0.22, 0.35, 0.006));
    pegCrownRail.position.set(-0.4, 12.42, -1.70);
    pegCrownRail.receiveShadow = true;
    room.add(pegCrownRail);

    // 3D Architectural Trim Molding & Baseboard Skirting along Pegboard Edges (gives real recessed wall depth!)
    function makeNaturalOakTextures() {
        const w = 1024, h = 512;
        const colC = document.createElement('canvas'); colC.width = w; colC.height = h;
        const cc = colC.getContext('2d');
        const bmpC = document.createElement('canvas'); bmpC.width = w; bmpC.height = h;
        const bc = bmpC.getContext('2d');

        // Warm honey-oak base gradient with subtle plank tone variation
        const baseG = cc.createLinearGradient(0, 0, 0, h);
        baseG.addColorStop(0.0, '#D9AF7E');
        baseG.addColorStop(0.35, '#CE9E68');
        baseG.addColorStop(0.68, '#D7AB78');
        baseG.addColorStop(1.0, '#C6945E');
        cc.fillStyle = baseG; cc.fillRect(0, 0, w, h);

        bc.fillStyle = '#808080'; bc.fillRect(0, 0, w, h);

        // Flowing natural wood grain fibers & subtle cathedral growth rings
        for (let i = 0; i < 165; i++) {
            const y0 = (i / 165) * h + (Math.sin(i * 1.7) * 3);
            const freq = 0.0045 + (i % 7) * 0.0007;
            const amp = 4 + (i % 5) * 2.4;
            const phase = i * 0.42;
            const isDark = i % 3 !== 0;

            cc.strokeStyle = isDark ? 'rgba(116, 72, 34, 0.22)' : 'rgba(246, 224, 192, 0.16)';
            cc.lineWidth = isDark ? (1.1 + (i % 4) * 0.55) : 1.0;
            bc.strokeStyle = isDark ? 'rgba(52, 52, 52, 0.34)' : 'rgba(195, 195, 195, 0.22)';
            bc.lineWidth = cc.lineWidth;

            cc.beginPath(); bc.beginPath();
            for (let x = 0; x <= w; x += 24) {
                const wave = Math.sin(x * freq + phase) * amp + Math.cos(x * freq * 0.45 - phase) * (amp * 0.45);
                const y = y0 + wave;
                if (x === 0) { cc.moveTo(x, y); bc.moveTo(x, y); }
                else { cc.lineTo(x, y); bc.lineTo(x, y); }
            }
            cc.stroke(); bc.stroke();
        }

        // Subtle cathedral oak arches (2 organic figure centers)
        [[290, 210, 175, 42], [740, 315, 195, 48]].forEach(([cx, cy, rx, ry]) => {
            for (let r = 1; r <= 7; r++) {
                cc.strokeStyle = 'rgba(104, 62, 28, 0.14)';
                cc.lineWidth = 1.4;
                cc.beginPath();
                cc.ellipse(cx, cy, rx * (r / 7), ry * (r / 7), 0, 0, Math.PI * 2);
                cc.stroke();

                bc.strokeStyle = 'rgba(65, 65, 65, 0.24)';
                bc.lineWidth = 1.4;
                bc.beginPath();
                bc.ellipse(cx, cy, rx * (r / 7), ry * (r / 7), 0, 0, Math.PI * 2);
                bc.stroke();
            }
        });

        // Fine oak medullary pores & micro-streaks for tactile realism
        for (let i = 0; i < 1400; i++) {
            const px = (i * 197) % w;
            const py = (i * 89 + Math.floor(i / 17) * 13) % h;
            const len = 5 + (i % 14);
            cc.fillStyle = i % 4 === 0 ? 'rgba(255, 240, 215, 0.10)' : 'rgba(92, 54, 24, 0.14)';
            cc.fillRect(px, py, len, 1.1);
            bc.fillStyle = 'rgba(35, 35, 35, 0.22)';
            bc.fillRect(px, py, len, 1.1);
        }

        // Subtle satin edge highlight & underside depth shading
        const edgeGrad = cc.createLinearGradient(0, 0, 0, h);
        edgeGrad.addColorStop(0.0, 'rgba(255, 244, 224, 0.16)');
        edgeGrad.addColorStop(0.08, 'rgba(255, 244, 224, 0.0)');
        edgeGrad.addColorStop(0.90, 'rgba(68, 38, 16, 0.0)');
        edgeGrad.addColorStop(1.0, 'rgba(68, 38, 16, 0.18)');
        cc.fillStyle = edgeGrad; cc.fillRect(0, 0, w, h);

        const map = new THREE.CanvasTexture(colC);
        map.colorSpace = THREE.SRGBColorSpace;
        map.wrapS = map.wrapT = THREE.RepeatWrapping;
        map.anisotropy = 4;

        const bump = new THREE.CanvasTexture(bmpC);
        bump.wrapS = bump.wrapT = THREE.RepeatWrapping;
        bump.anisotropy = 4;

        return { map, bump };
    }

    const oakShelfTex = makeNaturalOakTextures();
    const matTrimWood = physMat(0xEAE2D6, 0.46, 0.02, 0.22, 0.35, 0.006);
    const matShelfOak = new THREE.MeshPhysicalMaterial({
        color: 0xFFFFFF, map: oakShelfTex.map, bumpMap: oakShelfTex.bump, bumpScale: 0.022,
        roughness: 0.42, metalness: 0.02, clearcoat: 0.26, clearcoatRoughness: 0.34,
    });
    const matShelfOakDark = new THREE.MeshPhysicalMaterial({
        color: 0xB88754, map: oakShelfTex.map, bumpMap: oakShelfTex.bump, bumpScale: 0.026,
        roughness: 0.50, metalness: 0.02, clearcoat: 0.16, clearcoatRoughness: 0.42,
    });
    const matShelfWalnut = new THREE.MeshPhysicalMaterial({
        color: 0x7A5434, map: oakShelfTex.map, bumpMap: oakShelfTex.bump, bumpScale: 0.024,
        roughness: 0.46, metalness: 0.04, clearcoat: 0.22, clearcoatRoughness: 0.36,
    });
    const baseboard = new THREE.Mesh(new THREE.BoxGeometry(11.0, 0.16, 0.06), matTrimWood);
    baseboard.position.set(-0.4, 0.30, -1.68); baseboard.receiveShadow = true;
    room.add(baseboard);
    // Trim neatly tucked along window left jamb only (never slices up through the upper PORTOFOLIO pegboard!)
    const pegFrameR = new THREE.Mesh(new THREE.BoxGeometry(0.09, 5.32, 0.12), matTrimWood);
    pegFrameR.position.set(4.68, 2.75, -1.68); pegFrameR.castShadow = false; pegFrameR.receiveShadow = true;
    room.add(pegFrameR);

    // Upper Floating Oak Wall Shelf (Architectural Joinery, Natural Grain, Sculpted Corbel Brackets & Real Depth!)
    {
        const shelfGroup = new THREE.Group();
        // Positioned cleanly above the desk viewport top (y=3.88) & pinned posters (top y=3.65) so nothing is ever clipped or overlapping!
        shelfGroup.position.set(-0.15, 4.26, -1.42);
        room.add(shelfGroup);

        // 1. Main thick beveled White-Oak plank with natural wood grain & satin finish
        const topShelf = roundedBox(4.86, 0.105, 0.58, 0.028, matShelfOak, 0.012);
        topShelf.castShadow = true; topShelf.receiveShadow = true;
        shelfGroup.add(topShelf);

        // 2. Crisp architectural front chamfer highlight lip & subtle top gallery groove
        const frontLip = roundedBox(4.84, 0.024, 0.032, 0.008, matShelfOak, 0.005);
        frontLip.position.set(0, 0.044, 0.278);
        frontLip.castShadow = true; frontLip.receiveShadow = true;
        shelfGroup.add(frontLip);

        const grooveMat = new THREE.MeshStandardMaterial({ color: 0x6A4424, roughness: 0.85, metalness: 0.0 });
        const galleryGroove = new THREE.Mesh(new THREE.BoxGeometry(4.66, 0.008, 0.018), grooveMat);
        galleryGroove.position.set(0, 0.052, 0.235);
        shelfGroup.add(galleryGroove);

        // 3. Recessed darker oak underside apron / French cleat (creates unmistakable 2-tier carpentry depth)
        const underApron = roundedBox(4.64, 0.034, 0.44, 0.014, matShelfOakDark, 0.006);
        underApron.position.set(0, -0.064, -0.045);
        underApron.castShadow = true; underApron.receiveShadow = true;
        shelfGroup.add(underApron);

        // 4. Back wall mounting cleat + soft contact AO shadow strip directly against the blue pegboard
        const wallCleat = new THREE.Mesh(new THREE.BoxGeometry(4.60, 0.055, 0.045), matShelfWalnut);
        wallCleat.position.set(0, -0.078, -0.262);
        wallCleat.castShadow = true; wallCleat.receiveShadow = true;
        shelfGroup.add(wallCleat);

        const aoC = document.createElement('canvas'); aoC.width = 256; aoC.height = 64;
        const aox = aoC.getContext('2d');
        const aog = aox.createLinearGradient(0, 0, 0, 64);
        aog.addColorStop(0.0, 'rgba(18, 28, 52, 0.44)');
        aog.addColorStop(0.35, 'rgba(18, 28, 52, 0.18)');
        aog.addColorStop(1.0, 'rgba(18, 28, 52, 0.0)');
        aox.fillStyle = aog; aox.fillRect(0, 0, 256, 64);
        const shelfAoTex = new THREE.CanvasTexture(aoC);
        const shelfWallAo = new THREE.Mesh(
            new THREE.PlaneGeometry(4.92, 0.34),
            new THREE.MeshBasicMaterial({ map: shelfAoTex, transparent: true, depthWrite: false })
        );
        shelfWallAo.position.set(0, -0.22, -0.275);
        shelfGroup.add(shelfWallAo);

        // 5. Sculpted Scandinavian Walnut-Oak & Brushed-Brass Corbel Brackets (L-frame + diagonal gusset + bolts)
        const gussetShape = new THREE.Shape();
        gussetShape.moveTo(0, 0);
        gussetShape.lineTo(0.24, 0);
        gussetShape.lineTo(0, -0.19);
        gussetShape.closePath();
        const gussetGeo = new THREE.ExtrudeGeometry(gussetShape, {
            depth: 0.056, bevelEnabled: true, bevelThickness: 0.007, bevelSize: 0.007, bevelSegments: 3
        });
        gussetGeo.center();

        // Spaced cleanly between the left & right pinned prints (world x = -1.45 & +1.15) with full vertical clearance
        [-1.30, 1.30].forEach(bx => {
            const brGroup = new THREE.Group();
            brGroup.position.set(bx, -0.072, -0.10);
            shelfGroup.add(brGroup);

            // Vertical pegboard mounting flange
            const vFlange = roundedBox(0.082, 0.25, 0.042, 0.010, matShelfWalnut, 0.005);
            vFlange.position.set(0, -0.115, -0.155);
            vFlange.castShadow = true; vFlange.receiveShadow = true;
            brGroup.add(vFlange);

            // Horizontal shelf cradle arm
            const hArm = roundedBox(0.082, 0.040, 0.40, 0.010, matShelfWalnut, 0.005);
            hArm.position.set(0, -0.014, 0.035);
            hArm.castShadow = true; hArm.receiveShadow = true;
            brGroup.add(hArm);

            // Triangular architectural gusset brace (oriented along Z-Y plane)
            const gusset = new THREE.Mesh(gussetGeo, matShelfOakDark);
            gusset.rotation.y = -Math.PI / 2;
            gusset.position.set(0, -0.118, -0.035);
            gusset.castShadow = true; gusset.receiveShadow = true;
            brGroup.add(gusset);

            // Brushed brass decorative mounting pin & accent collar
            const brassCollar = new THREE.Mesh(new THREE.BoxGeometry(0.090, 0.018, 0.068), matBrass);
            brassCollar.position.set(0, -0.014, 0.195);
            brGroup.add(brassCollar);

            [-0.20, -0.075].forEach(by => {
                const bolt = new THREE.Mesh(new THREE.CylinderGeometry(0.014, 0.014, 0.016, 16), matBrass);
                bolt.rotation.x = Math.PI / 2;
                bolt.position.set(0, by, -0.130);
                brGroup.add(bolt);
            });
        });

        // 6. Smooth Glazed Ceramic Ribbed Vase + Minimal Botanical Eucalyptus Sprigs (Left)
        const vaseGroup = new THREE.Group();
        vaseGroup.position.set(-1.50, 0.055, -0.02);
        shelfGroup.add(vaseGroup);

        const vaseProfile = [
            new THREE.Vector2(0.00, 0.000),
            new THREE.Vector2(0.088, 0.002),
            new THREE.Vector2(0.118, 0.035),
            new THREE.Vector2(0.140, 0.095),
            new THREE.Vector2(0.138, 0.155),
            new THREE.Vector2(0.112, 0.215),
            new THREE.Vector2(0.076, 0.262),
            new THREE.Vector2(0.068, 0.295),
            new THREE.Vector2(0.080, 0.328),
            new THREE.Vector2(0.072, 0.336),
            new THREE.Vector2(0.056, 0.322),
            new THREE.Vector2(0.052, 0.270),
        ];
        const miniVase = new THREE.Mesh(new THREE.LatheGeometry(vaseProfile, 36), matCeramic);
        miniVase.castShadow = true; miniVase.receiveShadow = true;
        vaseGroup.add(miniVase);

        // Subtle warm stoneware base ring
        const vaseBase = new THREE.Mesh(new THREE.CylinderGeometry(0.092, 0.086, 0.018, 28), matShelfOakDark);
        vaseBase.position.y = 0.009;
        vaseGroup.add(vaseBase);

        // Delicate botanical stem + 3 soft sage leaves emerging from the ceramic vase
        const stemMat = new THREE.MeshStandardMaterial({ color: 0x56735B, roughness: 0.72 });
        const leafMat = new THREE.MeshStandardMaterial({ color: 0x7BA182, roughness: 0.58, side: THREE.DoubleSide });
        const stemCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(0, 0.26, 0),
            new THREE.Vector3(0.02, 0.40, 0.01),
            new THREE.Vector3(0.075, 0.53, 0.02),
        ]);
        const stemMesh = new THREE.Mesh(new THREE.TubeGeometry(stemCurve, 12, 0.0055, 8, false), stemMat);
        vaseGroup.add(stemMesh);

        [
            { pos: [0.028, 0.41, 0.015], rot: [0.2, 0.3, -0.55], sc: [1.0, 0.65, 1.0] },
            { pos: [0.055, 0.47, 0.018], rot: [-0.2, -0.2, 0.48], sc: [0.9, 0.6, 1.0] },
            { pos: [0.082, 0.54, 0.022], rot: [0.1, 0.1, -0.25], sc: [0.85, 0.58, 1.0] },
        ].forEach(lf => {
            const leaf = new THREE.Mesh(new THREE.SphereGeometry(0.036, 12, 10), leafMat);
            leaf.scale.set(lf.sc[0], lf.sc[1], 0.18);
            leaf.position.set(lf.pos[0], lf.pos[1], lf.pos[2]);
            leaf.rotation.set(lf.rot[0], lf.rot[1], lf.rot[2]);
            vaseGroup.add(leaf);
        });

        // 7. Stacked Hardcover Art Books with Cream Page Blocks & Gold Spine Accents (Right)
        const matBookPaper = new THREE.MeshStandardMaterial({ color: 0xF5EFE2, roughness: 0.85 });
        [
            { x: 1.32, y: 0.090, w: 0.64, h: 0.072, d: 0.40, ry: -0.04, mat: matLavender },
            { x: 1.35, y: 0.158, w: 0.54, h: 0.062, d: 0.35, ry: 0.07,  mat: matPink },
        ].forEach(bk => {
            const bGrp = new THREE.Group();
            bGrp.position.set(bk.x, bk.y, -0.02);
            bGrp.rotation.y = bk.ry;
            shelfGroup.add(bGrp);

            // Cream page block inset inside covers
            const pages = new THREE.Mesh(new THREE.BoxGeometry(bk.w - 0.035, bk.h - 0.016, bk.d - 0.032), matBookPaper);
            pages.position.set(0.008, 0, 0.006);
            bGrp.add(pages);

            // Top & bottom hardcover boards + spine wrap
            const topCov = roundedBox(bk.w, 0.012, bk.d, 0.005, bk.mat, 0.003);
            topCov.position.y = bk.h / 2 - 0.006; topCov.castShadow = true; topCov.receiveShadow = true;
            bGrp.add(topCov);

            const botCov = roundedBox(bk.w, 0.012, bk.d, 0.005, bk.mat, 0.003);
            botCov.position.y = -bk.h / 2 + 0.006; botCov.castShadow = true; botCov.receiveShadow = true;
            bGrp.add(botCov);

            const spine = roundedBox(bk.w, bk.h, 0.022, 0.008, bk.mat, 0.004);
            spine.position.z = bk.d / 2 - 0.011; spine.castShadow = true;
            bGrp.add(spine);

            // Subtle gold foil spine band
            const foil = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.009, 0.006), matBrass);
            foil.position.set(0, 0, bk.d / 2 + 0.001);
            bGrp.add(foil);
        });
    }

    // Subtle Desk Back Lip / Cable Groove + Architectural Wall-to-Desk Ambient Occlusion Crease!
    const deskTop = roundedBox(13.8, 0.22, 4.7, 0.12, matDesk, 0.025);
    deskTop.position.set(0, -0.02, 0.45);
    room.add(deskTop);

    // Under-Desk Studio Apron, Shadowed Modesty Panel & Side Drawer Pedestals (anchors tall 9:16 portrait screens with zero empty blue void!)
    const matUnderApron = physMat(0xC6C2D6, 0.72, 0.02, 0.06, 0.65, 0.010);
    const matUnderBay   = physMat(0x9FA9C2, 0.88, 0.0, 0.02, 0.85, 0.014);
    const dayUnderBayC  = new THREE.Color(0x9FA9C2), nightUnderBayC  = new THREE.Color(0x111526);
    const dayApronC     = new THREE.Color(0xC6C2D6), nightApronC     = new THREE.Color(0x1E243B);
    const matDrawerFace = physMat(0xEAE6F2, 0.54, 0.02, 0.12, 0.50, 0.008);
    {
        const deskApron = new THREE.Mesh(new THREE.BoxGeometry(13.2, 0.28, 0.18), matUnderApron);
        deskApron.position.set(0, -0.24, 2.52);
        deskApron.receiveShadow = true;
        room.add(deskApron);

        const underModesty = new THREE.Mesh(new THREE.BoxGeometry(18.0, 6.2, 0.20), matUnderBay);
        underModesty.position.set(0, -3.22, 1.95);
        underModesty.receiveShadow = true;
        room.add(underModesty);

        // Clean recessed front drawer bay framing under the desk lip
        [-2.75, 2.75].forEach(dx => {
            const ped = new THREE.Mesh(new THREE.BoxGeometry(2.25, 3.2, 0.36), matUnderApron);
            ped.position.set(dx, -1.76, 2.28);
            ped.receiveShadow = true;
            room.add(ped);
            [-0.78, -1.56, -2.34].forEach(dy => {
                const face = roundedBox(2.04, 0.64, 0.06, 0.02, matDrawerFace, 0.008);
                face.position.set(dx, dy, 2.48);
                room.add(face);
                const pull = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.045, 0.06), matBrass);
                pull.position.set(dx, dy + 0.14, 2.53);
                room.add(pull);
            });
        });
    }

    // Soft Linear Contact AO Shadow where Pegboard Wall meets the Tabletop (instant architectural depth!)
    {
        const waoC = document.createElement('canvas'); waoC.width = 32; waoC.height = 128;
        const wCtx = waoC.getContext('2d');
        const wg = wCtx.createLinearGradient(0, 0, 0, 128);
        wg.addColorStop(0.0, 'rgba(18, 14, 34, 0.42)');
        wg.addColorStop(0.45, 'rgba(18, 14, 34, 0.14)');
        wg.addColorStop(1.0, 'rgba(18, 14, 34, 0.0)');
        wCtx.fillStyle = wg; wCtx.fillRect(0, 0, 32, 128);
        const waoTex = new THREE.CanvasTexture(waoC);
        const wallCrease = new THREE.Mesh(
            new THREE.PlaneGeometry(11.6, 0.72),
            new THREE.MeshBasicMaterial({ map: waoTex, transparent: true, depthWrite: false })
        );
        wallCrease.rotation.x = -Math.PI / 2;
        wallCrease.position.set(-0.2, 0.228, -1.34);
        wallCrease.userData.ignoreRaycast = true;
        room.add(wallCrease);
    }

    // Tactile Woven Wool-Felt Desk Mat with Stitched Perimeter (anchors Keyboard + Ergonomic Mouse!)
    {
        const dmC = document.createElement('canvas'); dmC.width = 512; dmC.height = 256;
        const dCtx = dmC.getContext('2d');
        dCtx.fillStyle = '#4B455E'; // Soft warm heather-slate wool felt
        dCtx.fillRect(0, 0, 512, 256);
        for (let i = 0; i < 9500; i++) {
            dCtx.fillStyle = i % 2 === 0 ? 'rgba(255,250,245,0.055)' : 'rgba(18,14,28,0.065)';
            dCtx.fillRect(Math.random() * 512, Math.random() * 256, 2.2, 1.4);
        }
        // Subtle stitched cream perimeter seam
        dCtx.strokeStyle = 'rgba(245, 238, 228, 0.26)';
        dCtx.lineWidth = 2.5; dCtx.setLineDash([8, 6]);
        dCtx.beginPath(); dCtx.roundRect(14, 14, 484, 228, 24); dCtx.stroke();
        const dmTex = new THREE.CanvasTexture(dmC); dmTex.colorSpace = THREE.SRGBColorSpace;
        const matDeskFelt = new THREE.MeshPhysicalMaterial({
            map: dmTex, bumpMap: grainBump, bumpScale: 0.018,
            roughness: 0.92, metalness: 0.0, sheen: 0.65, sheenRoughness: 0.85, sheenColor: new THREE.Color(0xDCD5EA),
        });
        const deskMat = roundedBox(3.16, 0.012, 0.96, 0.14, matDeskFelt, 0.004);
        deskMat.position.set(0.30, 0.218, 1.04);
        deskMat.receiveShadow = true; deskMat.castShadow = false;
        room.add(deskMat);
    }

    const leftRoomWall = new THREE.Mesh(new THREE.BoxGeometry(0.24, 13.0, 9.0), matWallSide);
    leftRoomWall.position.set(-5.6, 6.2, 2.4); leftRoomWall.receiveShadow = true;
    room.add(leftRoomWall);

    // ── RIGHT SCENIC WINDOW WITH LIVE ANIMATED SKY, CLOUDS, CITYLINE & INTERACTIVE BLINDS! ──
    const winGroup = new THREE.Group();
    winGroup.position.set(4.85, 2.75, -1.25);
    room.add(winGroup);

    // Crisp Architectural Window Frame (Left, Right, Top, Sill — non-shadow-blocking so sunlight enters cleanly!)
    const winFrameL = new THREE.Mesh(new THREE.BoxGeometry(0.24, 5.4, 0.38), matWhite);
    winFrameL.position.set(-0.12, 0, 0); winFrameL.receiveShadow = true; winGroup.add(winFrameL);
    const winFrameR = new THREE.Mesh(new THREE.BoxGeometry(0.24, 5.4, 0.38), matWhite);
    winFrameR.position.set(2.92, 0, 0); winFrameR.receiveShadow = true; winGroup.add(winFrameR);
    const winFrameT = new THREE.Mesh(new THREE.BoxGeometry(3.28, 0.24, 0.38), matWhite);
    winFrameT.position.set(1.40, 2.58, 0); winFrameT.receiveShadow = true; winGroup.add(winFrameT);
    const winSill = roundedBox(3.36, 0.14, 0.56, 0.04, matCream, 0.018);
    winSill.position.set(1.40, -2.56, 0.12); winGroup.add(winSill);
    // Slim Window Mullion Crossbars
    const mulV = new THREE.Mesh(new THREE.BoxGeometry(0.06, 5.0, 0.08), matWhite);
    mulV.position.set(1.40, 0, -0.02); winGroup.add(mulV);
    const mulH = new THREE.Mesh(new THREE.BoxGeometry(2.9, 0.06, 0.08), matWhite);
    mulH.position.set(1.40, 0.25, -0.02); winGroup.add(mulH);

    // Live Animated Scenic Panorama Canvas (Day: Painterly Golden-Hour Sky, Volumetric Clouds, Distant Mountains, Layered Skyline & Treetops | Night: Lo-Fi Starry Moonlit City!)
    const skyC = document.createElement('canvas'); skyC.width = 512; skyC.height = 768;
    const skyCtx = skyC.getContext('2d');
    const skyTex = new THREE.CanvasTexture(skyC);
    skyTex.colorSpace = THREE.SRGBColorSpace;
    skyTex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());

    const skyStars = Array.from({ length: 68 }, (_, idx) => ({
        x: (idx * 73 + 29) % 512,
        y: 18 + ((idx * 47 + 13) % 410),
        r: (idx % 5 === 0) ? 2.1 : (idx % 2 === 0 ? 1.3 : 0.85),
        ph: idx * 0.9,
        cross: idx % 9 === 0,
    }));

    // 4 Unique Living Cloud Archetypes (each puff gently billows & morphs organically over time!)
    const cloudArchetypes = [
        // 0: Wide flat-bottomed wispy afternoon cumulus
        {
            bx: 40, y: 158, sc: 0.94, sp: 6.2,
            puffs: [
                { dx: -68, dy: 14, r: 22, ph: 0.2, amp: 2.6 },
                { dx: -34, dy: 4,  r: 32, ph: 1.1, amp: 3.2 },
                { dx: 6,   dy: -8, r: 36, ph: 2.3, amp: 3.5 },
                { dx: 46,  dy: 2,  r: 28, ph: 3.4, amp: 2.8 },
                { dx: 78,  dy: 14, r: 20, ph: 4.5, amp: 2.2 },
                { dx: 12,  dy: 14, r: 26, ph: 5.1, amp: 2.0 },
            ],
        },
        // 1: Tall billowing Shinkai-style cumulus puff
        {
            bx: 270, y: 248, sc: 0.82, sp: 4.4,
            puffs: [
                { dx: -42, dy: 18, r: 22, ph: 0.8, amp: 2.4 },
                { dx: -14, dy: -2, r: 34, ph: 1.9, amp: 3.6 },
                { dx: 14,  dy: -24,r: 30, ph: 2.8, amp: 3.8 },
                { dx: 38,  dy: -4, r: 32, ph: 3.9, amp: 3.0 },
                { dx: 60,  dy: 16, r: 20, ph: 5.0, amp: 2.2 },
                { dx: 8,   dy: 16, r: 28, ph: 6.0, amp: 2.0 },
            ],
        },
        // 2: Soft elongated horizontal stratus ribbon
        {
            bx: 140, y: 342, sc: 0.96, sp: 8.0,
            puffs: [
                { dx: -82, dy: 10, r: 16, ph: 0.5, amp: 2.4 },
                { dx: -48, dy: 2,  r: 24, ph: 1.7, amp: 2.8 },
                { dx: -10, dy: -4, r: 28, ph: 2.9, amp: 3.2 },
                { dx: 30,  dy: 0,  r: 25, ph: 4.1, amp: 2.8 },
                { dx: 66,  dy: 8,  r: 18, ph: 5.2, amp: 2.2 },
                { dx: 92,  dy: 13, r: 13, ph: 0.9, amp: 1.8 },
            ],
        },
        // 3: Delicate distant small high-altitude puff
        {
            bx: 390, y: 122, sc: 0.58, sp: 3.2,
            puffs: [
                { dx: -32, dy: 8,  r: 18, ph: 1.3, amp: 2.0 },
                { dx: 0,   dy: -4, r: 24, ph: 2.7, amp: 2.6 },
                { dx: 30,  dy: 6,  r: 19, ph: 4.2, amp: 2.2 },
            ],
        },
    ];

    // Refined Architectural Skyline (3D shaded front + sunlit side face, glass curtain walls, balconies & landmark spire!)
    const farTowers = [
        { x: 4,   w: 58, h: 248, spire: false, step: 0.30 },
        { x: 70,  w: 52, h: 292, spire: true,  step: 0.24 },
        { x: 130, w: 72, h: 232, spire: false, step: 0.38 },
        { x: 214, w: 62, h: 332, spire: true,  step: 0.32, landmark: true },
        { x: 284, w: 66, h: 266, spire: false, step: 0.28 },
        { x: 358, w: 72, h: 296, spire: true,  step: 0.26 },
        { x: 438, w: 76, h: 240, spire: false, step: 0.34 },
    ];
    const midBuildings = [
        { x: 6,   w: 66, side: 14, h: 192, style: 'balcony', roof: 'parapet' },
        { x: 84,  w: 62, side: 12, h: 158, style: 'glass',   roof: 'slope'   },
        { x: 158, w: 76, side: 16, h: 238, style: 'glass',   roof: 'crown'   },
        { x: 248, w: 58, side: 12, h: 174, style: 'balcony', roof: 'parapet' },
        { x: 318, w: 80, side: 16, h: 252, style: 'glass',   roof: 'crown'   },
        { x: 412, w: 74, side: 14, h: 184, style: 'balcony', roof: 'slope'   },
    ];

    function drawLivingCloud(ctx, cl, t, w, night) {
        const cx = ((cl.bx + t * cl.sp) % (w + 260)) - 130;
        const cy = cl.y + Math.sin(t * 0.38 + cl.bx) * 2.5;
        const sc = cl.sc;

        // Compute gently morphing puff positions & radii (living cloud breathing!)
        const dynPuffs = cl.puffs.map(p => ({
            x: cx + (p.dx + Math.sin(t * 0.42 + p.ph) * p.amp) * sc,
            y: cy + (p.dy + Math.cos(t * 0.36 + p.ph * 1.3) * (p.amp * 0.65)) * sc,
            r: (p.r + Math.sin(t * 0.50 + p.ph * 0.8) * (p.amp * 0.55)) * sc,
        }));

        // Soft shaded underside
        ctx.fillStyle = night ? 'rgba(40, 50, 96, 0.36)' : 'rgba(166, 192, 232, 0.55)';
        ctx.beginPath();
        dynPuffs.forEach(p => { ctx.moveTo(p.x + p.r, p.y + 6 * sc); ctx.arc(p.x, p.y + 6 * sc, p.r, 0, Math.PI * 2); });
        ctx.fill();

        // Main luminous cloud body
        const cg = ctx.createLinearGradient(cx, cy - 48 * sc, cx, cy + 32 * sc);
        if (night) {
            cg.addColorStop(0, 'rgba(158, 180, 236, 0.32)');
            cg.addColorStop(1, 'rgba(60, 72, 126, 0.18)');
        } else {
            cg.addColorStop(0, 'rgba(255, 254, 250, 0.96)');
            cg.addColorStop(0.68, 'rgba(255, 246, 238, 0.92)');
            cg.addColorStop(1, 'rgba(220, 232, 250, 0.84)');
        }
        ctx.fillStyle = cg;
        ctx.beginPath();
        dynPuffs.forEach(p => { ctx.moveTo(p.x + p.r, p.y); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); });
        ctx.fill();

        // Subtle warm golden sunlit top rim (Day mode)
        if (!night && dynPuffs.length > 2) {
            ctx.fillStyle = 'rgba(255, 246, 222, 0.48)';
            const topPuff = dynPuffs[Math.floor(dynPuffs.length / 2)];
            ctx.beginPath();
            ctx.arc(topPuff.x + 6 * sc, topPuff.y - 4 * sc, topPuff.r * 0.65, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function drawScenicSky(t) {
        const w = 512, h = 768;
        const g = skyCtx.createLinearGradient(0, 0, 0, h);
        if (isNightMode) {
            g.addColorStop(0.00, '#070B1E');
            g.addColorStop(0.38, '#12193E');
            g.addColorStop(0.72, '#222A5B');
            g.addColorStop(0.92, '#35356E');
            g.addColorStop(1.00, '#463E7A');
        } else {
            g.addColorStop(0.00, '#4A8FE0');
            g.addColorStop(0.32, '#82BEF7');
            g.addColorStop(0.60, '#CBE4FE');
            g.addColorStop(0.80, '#FDE4CE');
            g.addColorStop(1.00, '#FBC7A4');
        }
        skyCtx.fillStyle = g;
        skyCtx.fillRect(0, 0, w, h);

        if (isNightMode) {
            skyStars.forEach(s => {
                const a = 0.35 + 0.65 * Math.sin(t * 2.1 + s.ph);
                skyCtx.fillStyle = `rgba(255, 250, 232, ${a.toFixed(2)})`;
                skyCtx.beginPath(); skyCtx.arc(s.x, s.y, s.r, 0, Math.PI * 2); skyCtx.fill();
                if (s.cross && a > 0.72) {
                    skyCtx.fillStyle = `rgba(255, 250, 232, ${(a * 0.55).toFixed(2)})`;
                    skyCtx.fillRect(s.x - 5, s.y - 0.5, 10, 1);
                    skyCtx.fillRect(s.x - 0.5, s.y - 5, 1, 10);
                }
            });
            const shootCycle = t % 7.5;
            if (shootCycle < 0.85) {
                const sp = shootCycle / 0.85;
                const sx = 60 + sp * 220, sy = 70 + sp * 95;
                const stG = skyCtx.createLinearGradient(sx, sy, sx - 56, sy - 24);
                stG.addColorStop(0, `rgba(255, 252, 235, ${(1 - sp).toFixed(2)})`);
                stG.addColorStop(1, 'rgba(255, 252, 235, 0)');
                skyCtx.strokeStyle = stG; skyCtx.lineWidth = 2;
                skyCtx.beginPath(); skyCtx.moveTo(sx, sy); skyCtx.lineTo(sx - 56, sy - 24); skyCtx.stroke();
            }
            const moonHalo = skyCtx.createRadialGradient(368, 162, 18, 368, 162, 140);
            moonHalo.addColorStop(0, 'rgba(255, 245, 206, 0.42)');
            moonHalo.addColorStop(0.45, 'rgba(180, 204, 255, 0.14)');
            moonHalo.addColorStop(1, 'rgba(180, 204, 255, 0)');
            skyCtx.fillStyle = moonHalo; skyCtx.fillRect(220, 20, 292, 290);
            skyCtx.fillStyle = '#FFF6D6';
            skyCtx.beginPath(); skyCtx.arc(368, 162, 34, 0, Math.PI * 2); skyCtx.fill();
            skyCtx.fillStyle = '#11183B';
            skyCtx.beginPath(); skyCtx.arc(383, 151, 30, 0, Math.PI * 2); skyCtx.fill();

            drawLivingCloud(skyCtx, cloudArchetypes[0], t, w, true);
            drawLivingCloud(skyCtx, cloudArchetypes[2], t, w, true);
        } else {
            const sunG = skyCtx.createRadialGradient(382, 192, 10, 382, 192, 190);
            sunG.addColorStop(0.00, 'rgba(255, 253, 236, 0.98)');
            sunG.addColorStop(0.22, 'rgba(255, 240, 200, 0.65)');
            sunG.addColorStop(0.55, 'rgba(255, 224, 178, 0.22)');
            sunG.addColorStop(1.00, 'rgba(255, 224, 178, 0)');
            skyCtx.fillStyle = sunG; skyCtx.fillRect(160, 0, 352, 410);

            skyCtx.save();
            skyCtx.fillStyle = 'rgba(255, 248, 224, 0.09)';
            skyCtx.beginPath();
            skyCtx.moveTo(395, 175); skyCtx.lineTo(110, 560); skyCtx.lineTo(220, 580); skyCtx.lineTo(440, 205);
            skyCtx.closePath(); skyCtx.fill();
            skyCtx.restore();

            // 4 Distinct Living Morphing Clouds
            cloudArchetypes.forEach(cl => drawLivingCloud(skyCtx, cl, t, w, false));

            // 2 Tiny Distant Gliding Birds
            skyCtx.strokeStyle = 'rgba(72, 98, 146, 0.45)';
            skyCtx.lineWidth = 1.5;
            [0, 1].forEach(bi => {
                const bx = ((120 + bi * 34 + t * 14) % (w + 80)) - 40;
                const by = 220 + bi * 18 + Math.sin(t * 2.5 + bi) * 5;
                const flap = Math.sin(t * 6.5 + bi * 1.4) * 3.2;
                skyCtx.beginPath();
                skyCtx.moveTo(bx - 7, by - flap);
                skyCtx.quadraticCurveTo(bx - 3, by - 4, bx, by);
                skyCtx.quadraticCurveTo(bx + 3, by - 4, bx + 7, by - flap);
                skyCtx.stroke();
            });
        }

        // Layer 1: Distant Misty Mountain Ridge
        const mtG = skyCtx.createLinearGradient(0, 460, 0, 620);
        if (isNightMode) {
            mtG.addColorStop(0, '#1C224C'); mtG.addColorStop(1, '#2C2B60');
        } else {
            mtG.addColorStop(0, '#A2BCE3'); mtG.addColorStop(1, '#D3DDF2');
        }
        skyCtx.fillStyle = mtG;
        skyCtx.beginPath();
        skyCtx.moveTo(0, h);
        skyCtx.lineTo(0, 526);
        skyCtx.bezierCurveTo(95, 470, 195, 488, 285, 518);
        skyCtx.bezierCurveTo(370, 548, 445, 474, w, 502);
        skyCtx.lineTo(w, h);
        skyCtx.closePath();
        skyCtx.fill();

        // Layer 2: Far Hazy High-Rise Skyline (Crisp stepped setbacks & iconic tapered landmark spire!)
        farTowers.forEach((b, bi) => {
            const by = h - b.h;
            skyCtx.fillStyle = isNightMode ? 'rgba(20, 25, 60, 0.86)' : 'rgba(138, 162, 208, 0.68)';
            skyCtx.fillRect(b.x, by, b.w, b.h);
            // Sunlit right hairline edge
            skyCtx.fillStyle = isNightMode ? 'rgba(92, 118, 186, 0.18)' : 'rgba(255, 245, 232, 0.42)';
            skyCtx.fillRect(b.x + b.w - 3, by, 3, b.h);

            // Stepped architectural crown
            const sw = b.w * (1 - b.step);
            skyCtx.fillStyle = isNightMode ? 'rgba(20, 25, 60, 0.86)' : 'rgba(138, 162, 208, 0.68)';
            skyCtx.fillRect(b.x + (b.w - sw) * 0.5, by - 16, sw, 16);
            if (b.landmark) {
                const sw2 = sw * 0.58;
                skyCtx.fillRect(b.x + (b.w - sw2) * 0.5, by - 32, sw2, 16);
            }
            if (b.spire) {
                const spTop = b.landmark ? by - 64 : by - 42;
                skyCtx.fillRect(b.x + b.w * 0.5 - 1, spTop, 2, (b.landmark ? 32 : 26));
                if (isNightMode) {
                    const blink = 0.45 + 0.55 * Math.sin(t * 3.2 + bi);
                    skyCtx.fillStyle = `rgba(255, 92, 92, ${blink.toFixed(2)})`;
                    skyCtx.beginPath(); skyCtx.arc(b.x + b.w * 0.5, spTop - 1, 2.3, 0, Math.PI * 2); skyCtx.fill();
                }
            }
        });

        // Soft Horizon Atmospheric Mist
        const mistG = skyCtx.createLinearGradient(0, 515, 0, 695);
        if (isNightMode) {
            mistG.addColorStop(0, 'rgba(66, 62, 128, 0)');
            mistG.addColorStop(0.55, 'rgba(84, 72, 146, 0.24)');
            mistG.addColorStop(1, 'rgba(30, 28, 68, 0)');
        } else {
            mistG.addColorStop(0, 'rgba(255, 235, 216, 0)');
            mistG.addColorStop(0.5, 'rgba(255, 235, 216, 0.44)');
            mistG.addColorStop(1, 'rgba(255, 235, 216, 0)');
        }
        skyCtx.fillStyle = mistG; skyCtx.fillRect(0, 515, w, 180);

        // Layer 3: Crisp 3D-Shaded Modern Architectural Mid-Ground Cityscape
        midBuildings.forEach((b, bi) => {
            const by = h - b.h;
            const fw = b.w - b.side; // shaded front wall
            const sx = b.x + fw;     // sunlit right 3D side wall

            // Front Wall (Clean architectural gradient)
            const frontG = skyCtx.createLinearGradient(b.x, by, b.x, h);
            if (isNightMode) {
                frontG.addColorStop(0, '#131838'); frontG.addColorStop(1, '#0C0F26');
            } else {
                frontG.addColorStop(0, b.style === 'glass' ? '#6D88C0' : '#7D92BE');
                frontG.addColorStop(1, b.style === 'glass' ? '#5871A8' : '#687CA8');
            }
            skyCtx.fillStyle = frontG;
            skyCtx.fillRect(b.x, by, fw, b.h);

            // 3D Sunlit Right Side Wall (gives real architectural depth!)
            const sideG = skyCtx.createLinearGradient(sx, by, sx, h);
            if (isNightMode) {
                sideG.addColorStop(0, '#222A56'); sideG.addColorStop(1, '#141938');
            } else {
                sideG.addColorStop(0, '#FBE2C8'); sideG.addColorStop(0.45, '#C4CBE2'); sideG.addColorStop(1, '#8FA2CC');
            }
            skyCtx.fillStyle = sideG;
            skyCtx.fillRect(sx, by, b.side, b.h);

            // Clean Rooftop Crown / Parapet / Sloped Roof
            if (b.roof === 'crown') {
                skyCtx.fillStyle = isNightMode ? '#1C234C' : '#5E78B0';
                skyCtx.fillRect(b.x - 2, by - 6, b.w + 4, 6);
                skyCtx.fillStyle = isNightMode ? '#181E44' : '#7C94C8';
                skyCtx.fillRect(b.x + 10, by - 18, fw - 14, 12);
                skyCtx.fillStyle = isNightMode ? '#2A3364' : '#FCE5CD';
                skyCtx.fillRect(b.x + fw - 4, by - 18, 6, 12);
            } else if (b.roof === 'slope') {
                skyCtx.fillStyle = isNightMode ? '#181E44' : '#6A83BA';
                skyCtx.beginPath();
                skyCtx.moveTo(b.x, by); skyCtx.lineTo(sx, by - 12); skyCtx.lineTo(sx, by);
                skyCtx.closePath(); skyCtx.fill();
                skyCtx.fillStyle = isNightMode ? '#262F60' : '#FBE2C8';
                skyCtx.beginPath();
                skyCtx.moveTo(sx, by - 12); skyCtx.lineTo(b.x + b.w, by - 4); skyCtx.lineTo(b.x + b.w, by); skyCtx.lineTo(sx, by);
                skyCtx.closePath(); skyCtx.fill();
            } else {
                skyCtx.fillStyle = isNightMode ? '#262F5C' : '#DCE7FA';
                skyCtx.fillRect(b.x, by, b.w, 3);
            }

            // Clean Architectural Facade Details (Glass Curtain-Wall Strips OR Neat Balcony Bands!)
            if (b.style === 'glass') {
                // Sleek horizontal glass floor bands + vertical mullions
                for (let wy = by + 14; wy < h - 52; wy += 16) {
                    const rowLit = ((bi * 5 + wy) % 3 === 0);
                    skyCtx.fillStyle = isNightMode
                        ? (rowLit ? 'rgba(255, 224, 152, 0.72)' : 'rgba(130, 178, 255, 0.14)')
                        : 'rgba(224, 240, 255, 0.34)';
                    skyCtx.fillRect(b.x + 6, wy, fw - 12, 7);
                    // Vertical curtain-wall mullions
                    skyCtx.fillStyle = isNightMode ? '#131838' : '#657FB6';
                    for (let mx = b.x + 16; mx < sx - 8; mx += 12) {
                        skyCtx.fillRect(mx, wy, 2, 7);
                    }
                    // Matching subtle side-wall slit windows
                    skyCtx.fillStyle = isNightMode ? 'rgba(255, 224, 152, 0.25)' : 'rgba(255, 255, 255, 0.32)';
                    skyCtx.fillRect(sx + 3, wy, b.side - 6, 7);
                }
                // Diagonal glass sky-reflection sheen across tower facade
                if (!isNightMode) {
                    skyCtx.fillStyle = 'rgba(255, 250, 240, 0.14)';
                    skyCtx.beginPath();
                    skyCtx.moveTo(b.x, by + 40); skyCtx.lineTo(sx, by + 10);
                    skyCtx.lineTo(sx, by + 36); skyCtx.lineTo(b.x, by + 66);
                    skyCtx.closePath(); skyCtx.fill();
                }
            } else {
                // Boutique Apartment: Neat Recessed Balconies + Warm/Sky Window Pairs
                for (let wy = by + 16; wy < h - 54; wy += 22) {
                    // Balcony slab shadow line
                    skyCtx.fillStyle = isNightMode ? 'rgba(6, 8, 20, 0.55)' : 'rgba(54, 68, 104, 0.28)';
                    skyCtx.fillRect(b.x + 5, wy + 10, fw - 10, 3);
                    // Neat paired apartment windows
                    for (let wx = b.x + 8; wx < sx - 12; wx += 15) {
                        const lit = ((bi * 13 + wy + wx) % 7) < 3;
                        skyCtx.fillStyle = isNightMode
                            ? (lit ? '#FFE099' : 'rgba(255, 255, 255, 0.05)')
                            : (lit ? 'rgba(255, 246, 228, 0.50)' : 'rgba(218, 234, 255, 0.26)');
                        skyCtx.fillRect(wx, wy, 10, 9);
                    }
                }
            }
        });

        // Layer 4: Foreground Cozy Lush Treetop Canopy Silhouette framing Window Sill
        const treeColor = isNightMode ? '#0A1024' : '#3C6968';
        const treeHi    = isNightMode ? '#142042' : '#5A8F7D';
        const canopy = [
            { x: 18, y: 748, r: 44 }, { x: 64, y: 758, r: 38 }, { x: 112, y: 766, r: 34 },
            { x: 392, y: 762, r: 36 }, { x: 446, y: 750, r: 46 }, { x: 496, y: 742, r: 42 },
        ];
        skyCtx.fillStyle = treeHi;
        skyCtx.beginPath();
        canopy.forEach(c => { skyCtx.moveTo(c.x + c.r, c.y - 5); skyCtx.arc(c.x, c.y - 5, c.r, 0, Math.PI * 2); });
        skyCtx.fill();
        skyCtx.fillStyle = treeColor;
        skyCtx.beginPath();
        canopy.forEach(c => { skyCtx.moveTo(c.x + c.r, c.y + 4); skyCtx.arc(c.x, c.y + 4, c.r * 0.94, 0, Math.PI * 2); });
        skyCtx.fill();

        // Subtle Diagonal Window Glass Reflection Sheen
        skyCtx.fillStyle = isNightMode ? 'rgba(180, 208, 255, 0.04)' : 'rgba(255, 255, 255, 0.08)';
        skyCtx.beginPath();
        skyCtx.moveTo(0, 140); skyCtx.lineTo(240, 0); skyCtx.lineTo(310, 0); skyCtx.lineTo(0, 210);
        skyCtx.closePath(); skyCtx.fill();

        skyTex.needsUpdate = true;
    }
    drawScenicSky(0);

    const winSkyMat = new THREE.MeshBasicMaterial({ map: skyTex });
    const winSky = new THREE.Mesh(new THREE.PlaneGeometry(3.0, 5.2), winSkyMat);
    winSky.position.set(1.40, 0, -0.22); winGroup.add(winSky);

    // Interactive Retractable Venetian Blinds (Starts raised to top 22% so you clearly see the sky & city — click to lower/raise!)
    const blindsGroup = new THREE.Group();
    blindsGroup.position.set(1.40, 2.46, 0.04);
    winGroup.add(blindsGroup);
    const blindSlats = [];
    for (let i = 0; i < 12; i++) {
        const slat = new THREE.Mesh(new THREE.BoxGeometry(2.84, 0.055, 0.12), matWhite);
        slat.position.set(0, -i * 0.08, 0); slat.rotation.x = 0.22; slat.castShadow = true;
        blindsGroup.add(slat);
        blindSlats.push(slat);
    }
    let blindsOpen = true;
    let blindsProgress = 0; // 0 = raised open, 1 = lowered half-closed
    tagInteractive(winGroup, 'window', 'Click: Raise / Lower Window Blinds');

    // ── LEFT SIDE WALL + INTERACTIVE VINYL RECORD PLAYER & LIVE ANALOG WALL CLOCK! ──
    const leftCornerGroup = new THREE.Group();
    room.add(leftCornerGroup);

    // Live-Ticking 3D Analog Studio Wall Clock on Left Wall (x = -5.45)
    const wallClockG = new THREE.Group();
    wallClockG.position.set(-5.44, 2.75, -0.15);
    wallClockG.rotation.y = Math.PI / 2;
    leftCornerGroup.add(wallClockG);

    const clkRim = new THREE.Mesh(new THREE.CylinderGeometry(0.56, 0.56, 0.12, 36), matBrass);
    clkRim.rotation.x = Math.PI / 2; clkRim.castShadow = true; wallClockG.add(clkRim);
    const clkFace = new THREE.Mesh(new THREE.CylinderGeometry(0.50, 0.50, 0.13, 36), matCeramic);
    clkFace.rotation.x = Math.PI / 2; wallClockG.add(clkFace);
    for (let m = 0; m < 12; m++) {
        const a = (m / 12) * Math.PI * 2;
        const tick = new THREE.Mesh(new THREE.BoxGeometry(m % 3 === 0 ? 0.032 : 0.016, m % 3 === 0 ? 0.09 : 0.05, 0.02), matInk);
        tick.position.set(Math.sin(a) * 0.39, Math.cos(a) * 0.39, 0.07);
        tick.rotation.z = -a;
        wallClockG.add(tick);
    }
    const clkHourPivot = new THREE.Group(); clkHourPivot.position.z = 0.075; wallClockG.add(clkHourPivot);
    const clkHourHand  = new THREE.Mesh(new THREE.BoxGeometry(0.034, 0.26, 0.015), matInk);
    clkHourHand.position.y = 0.11; clkHourPivot.add(clkHourHand);
    const clkMinPivot  = new THREE.Group(); clkMinPivot.position.z = 0.082; wallClockG.add(clkMinPivot);
    const clkMinHand   = new THREE.Mesh(new THREE.BoxGeometry(0.024, 0.36, 0.015), matInk);
    clkMinHand.position.y = 0.16; clkMinPivot.add(clkMinHand);
    const clkSecPivot  = new THREE.Group(); clkSecPivot.position.z = 0.088; wallClockG.add(clkSecPivot);
    const clkSecHand   = new THREE.Mesh(new THREE.BoxGeometry(0.012, 0.40, 0.012), matCoral);
    clkSecHand.position.y = 0.17; clkSecPivot.add(clkSecHand);
    const clkPin = new THREE.Mesh(new THREE.SphereGeometry(0.032, 14, 14), matBrass);
    clkPin.position.z = 0.092; wallClockG.add(clkPin);

    // Minimal Framed Studio Poster beside Clock on Left Wall
    const leftPoster = new THREE.Mesh(
        new THREE.BoxGeometry(0.95, 1.24, 0.05),
        [matInk, matInk, matInk, matInk, new THREE.MeshStandardMaterial({ map: makeSimpleCardTex(['STUDIO', 'PLAY', 'Design · Web'], '#FEFCFF', '#1A1528', '#9B7FE8'), roughness: 0.45 }), matInk]
    );
    leftPoster.position.set(-5.44, 2.55, 1.35); leftPoster.rotation.y = Math.PI / 2; leftPoster.castShadow = true;
    leftCornerGroup.add(leftPoster);

    // Interactive Retro Vinyl Record Player (Turntable) on Far-Left Desk (x = -4.35)!
    const vinylGroup = new THREE.Group();
    vinylGroup.position.set(-4.35, 0.22, 0.32);
    vinylGroup.rotation.y = 0.24;
    room.add(vinylGroup);
    addContactAO(room, -4.35, 0.225, 0.32, 1.48, 1.22, 0.58);

    const ttPlinth = roundedBox(1.22, 0.18, 0.98, 0.07, matCream, 0.022);
    vinylGroup.add(ttPlinth);
    const ttPlatter = new THREE.Mesh(new THREE.CylinderGeometry(0.41, 0.42, 0.035, 36), matMetal);
    ttPlatter.position.set(-0.10, 0.205, 0.0); vinylGroup.add(ttPlatter);

    // Glossy Spinning Vinyl Disc with Micro Grooves & Pastel Lavender Label
    const vinylDiscG = new THREE.Group();
    vinylDiscG.position.set(-0.10, 0.23, 0.0);
    vinylGroup.add(vinylDiscG);
    const discMesh = new THREE.Mesh(new THREE.CylinderGeometry(0.39, 0.39, 0.014, 40), matInk);
    discMesh.castShadow = true; vinylDiscG.add(discMesh);
    const discLabel = new THREE.Mesh(new THREE.CylinderGeometry(0.135, 0.135, 0.017, 28), matLavender);
    vinylDiscG.add(discLabel);
    const discMark = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.019, 0.024), matYellow);
    discMark.position.x = 0.05; vinylDiscG.add(discMark);
    const spindle = new THREE.Mesh(new THREE.CylinderGeometry(0.014, 0.014, 0.05, 12), matBrass);
    spindle.position.y = 0.02; vinylDiscG.add(spindle);

    // Articulated Metallic Tonearm Pivot (swings onto record when playing!)
    const tonearmPivot = new THREE.Group();
    tonearmPivot.position.set(0.42, 0.235, -0.32);
    vinylGroup.add(tonearmPivot);
    const taBase = new THREE.Mesh(new THREE.CylinderGeometry(0.075, 0.085, 0.055, 20), matBrass);
    tonearmPivot.add(taBase);
    const taRod = new THREE.Mesh(new THREE.CylinderGeometry(0.012, 0.012, 0.56, 10), matMetal);
    taRod.rotation.x = Math.PI / 2; taRod.position.set(0, 0.03, 0.26); tonearmPivot.add(taRod);
    const taHead = new THREE.Mesh(new THREE.BoxGeometry(0.048, 0.032, 0.08), matInk);
    taHead.position.set(0, 0.022, 0.55); tonearmPivot.add(taHead);

    // Speed Knob & Glowing Power Indicator on Turntable Corner
    const ttKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.042, 0.046, 0.04, 18), matBrass);
    ttKnob.position.set(0.44, 0.21, 0.34); vinylGroup.add(ttKnob);
    const ttLed = new THREE.Mesh(new THREE.SphereGeometry(0.018, 12, 12), new THREE.MeshBasicMaterial({ color: 0x5EE8A8 }));
    ttLed.position.set(0.32, 0.205, 0.38); vinylGroup.add(ttLed);

    let vinylPlaying = true;
    tagInteractive(vinylGroup, 'vinyl', 'Click: Play / Pause Studio Vinyl');

    // ═══════════════════════════════════════════════════════════════
    // 2. SCULPTED RETRO-MODERN 3D CRT MONITOR (HOLLOW BEZEL + CURVED GLASS TUBE + DETAILED WORKSTATION)
    // ═══════════════════════════════════════════════════════════════
    const computerGroup = new THREE.Group();
    computerGroup.position.set(0, 0.22, -0.58);
    room.add(computerGroup);
    addContactAO(room, 0, 0.225, -0.52, 3.0, 2.08, 0.66);

    // 4 Rubber Anti-Slip Feet lifting the workstation 2cm off desk for crisp shadow undercut
    [[-1.08, -0.58], [1.08, -0.58], [-1.08, 0.68], [1.08, 0.68]].forEach(([fx, fz]) => {
        const foot = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.09, 0.035, 16), matInk);
        foot.position.set(fx, 0.017, fz); computerGroup.add(foot);
    });

    // Sculpted Retro Workstation Base Unit (Chamfered edges, intake louvers, floppy drive, optical bay, audio knob!)
    const baseUnit = roundedBox(2.46, 0.48, 1.56, 0.09, matCream, 0.032);
    baseUnit.position.set(0, 0.03, 0.06);
    computerGroup.add(baseUnit);

    // Subtle Dark Top Shadow Seam Line around Front Fascia
    const fasciaGroove = new THREE.Mesh(new THREE.BoxGeometry(2.38, 0.012, 0.02), matCreamDark);
    fasciaGroove.position.set(0, 0.44, 0.862); computerGroup.add(fasciaGroove);

    // Left Intake Ventilation Louvers (6 crisp recessed slots)
    for (let v = 0; v < 6; v++) {
        const vent = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.014, 0.024), matCreamDark);
        vent.position.set(-0.74, 0.38 - v * 0.036, 0.862);
        computerGroup.add(vent);
    }
    // Recessed Tactile Power Switch + Glowing Mint LED Ring + Headphone Jack & Brushed Aluminum Volume Knob
    const pwrBtnHousing = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, 0.03), matCreamDark);
    pwrBtnHousing.position.set(-0.96, 0.13, 0.858); computerGroup.add(pwrBtnHousing);
    const pwrBtn = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.055, 0.045), matCream);
    pwrBtn.position.set(-0.96, 0.13, 0.865); computerGroup.add(pwrBtn);
    const pwrLed = new THREE.Mesh(new THREE.SphereGeometry(0.024, 14, 14), new THREE.MeshBasicMaterial({ color: 0x5EE8A8 }));
    pwrLed.position.set(-0.80, 0.13, 0.868); computerGroup.add(pwrLed);

    const volKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.042, 0.046, 0.045, 22), matMetal);
    volKnob.rotation.x = Math.PI / 2; volKnob.position.set(-0.56, 0.13, 0.875); volKnob.castShadow = true; computerGroup.add(volKnob);
    const jackRing = new THREE.Mesh(new THREE.TorusGeometry(0.02, 0.006, 8, 16), matBrass);
    jackRing.position.set(-0.44, 0.13, 0.872); computerGroup.add(jackRing);

    // Crisp Printed Retro Smiley Sticker!
    const smileyMesh = new THREE.Mesh(
        new THREE.CircleGeometry(0.072, 24),
        new THREE.MeshStandardMaterial({ map: smileyTex, roughness: 0.35 })
    );
    smileyMesh.position.set(-0.22, 0.15, 0.873); computerGroup.add(smileyMesh);

    // Realistic 3.5" Floppy Drive Assembly (Recessed bezel, dark slot, silver shutter, eject button, activity LED!)
    const driveBay = new THREE.Mesh(new THREE.BoxGeometry(0.84, 0.17, 0.04), matCreamDark);
    driveBay.position.set(0.58, 0.33, 0.856); computerGroup.add(driveBay);
    const driveSlot = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.024, 0.05), matInk);
    driveSlot.position.set(0.55, 0.34, 0.864); computerGroup.add(driveSlot);
    const driveNotch = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.062, 0.048), matInk);
    driveNotch.position.set(0.55, 0.34, 0.862); computerGroup.add(driveNotch);
    const ejectBtn = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.036, 0.058), matCream);
    ejectBtn.position.set(0.82, 0.29, 0.866); computerGroup.add(ejectBtn);
    const floppyLed = new THREE.Mesh(new THREE.BoxGeometry(0.036, 0.016, 0.05), new THREE.MeshBasicMaterial({ color: 0xFFB84D }));
    floppyLed.position.set(0.28, 0.29, 0.866); computerGroup.add(floppyLed);

    // Secondary Optical/Card Bay
    const driveBay2 = new THREE.Mesh(new THREE.BoxGeometry(0.84, 0.14, 0.04), matCreamDark);
    driveBay2.position.set(0.58, 0.14, 0.856); computerGroup.add(driveBay2);
    const cdSeam = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.014, 0.05), matInk);
    cdSeam.position.set(0.56, 0.14, 0.864); computerGroup.add(cdSeam);

    // Swivel Pedestal Tilt-Base
    const neckBase = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.68, 0.06, 36), matCreamDark);
    neckBase.position.set(0, 0.56, 0); computerGroup.add(neckBase);
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.44, 0.52, 0.15, 36), matCreamDark);
    neck.position.set(0, 0.64, 0); neck.castShadow = true; computerGroup.add(neck);

    // Clean, Refined Classic CRT Silhouette (Preferred sleek proportions + tactile textured plastic + convex glass!)
    const crtFront = roundedBox(2.50, 1.90, 0.66, 0.18, matCream, 0.058);
    crtFront.position.set(0, 0.71, 0.12);
    computerGroup.add(crtFront);

    const crtBack = roundedBox(1.86, 1.38, 0.88, 0.20, matCreamDark, 0.055);
    crtBack.position.set(0, 0.91, -0.54);
    computerGroup.add(crtBack);

    // Subtle Side Cooling Louver Slots on CRT Housing
    [-1.29, 1.29].forEach(sx => {
        for (let s = 0; s < 5; s++) {
            const slot = new THREE.Mesh(new THREE.BoxGeometry(0.02, 0.03, 0.36), matCreamDark);
            slot.position.set(sx, 1.92 - s * 0.09, -0.02);
            computerGroup.add(slot);
        }
    });

    // Refined Recessed Inner Bezel Frame + Crisp Dark Inner CRT Shadow Lip
    const bezelInner = roundedBox(2.18, 1.58, 0.10, 0.12, matCreamDark, 0.022);
    bezelInner.position.set(0, 0.89, 0.45);
    computerGroup.add(bezelInner);

    const crtDarkLip = roundedBox(2.04, 1.46, 0.05, 0.08, matInk, 0.012);
    crtDarkLip.position.set(0, 0.94, 0.495);
    computerGroup.add(crtDarkLip);

    // Minimal 3 Pastel Status Dots on Bottom-Right Chin (clean, no bulky black badge!)
    [matPink, matYellow, matSuccMint].forEach((dotM, i) => {
        const bDot = new THREE.Mesh(new THREE.CylinderGeometry(0.033, 0.035, 0.04, 20), dotM);
        bDot.rotation.x = Math.PI / 2;
        bDot.position.set(0.70 + i * 0.11, 0.79, 0.515);
        computerGroup.add(bDot);
    });

    // ── LIVE 1024×768 HERO HEADLINE INSIDE THE 3D MONITOR SCREEN ──
    const screenC = document.createElement('canvas');
    screenC.width = 1024; screenC.height = 768;
    const sCtx = screenC.getContext('2d');
    const screenTex = new THREE.CanvasTexture(screenC);
    screenTex.colorSpace = THREE.SRGBColorSpace;
    screenTex.anisotropy = renderer.capabilities.getMaxAnisotropy();

    const MORPH_WORDS = ['matter.', 'timeless.', 'human.', 'real.'];
    function rRect(ctx, x, y, w, h, r) {
        ctx.beginPath(); ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r); ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath();
    }

    function drawMonitorOS(t) {
        const w = 1024, h = 768;
        const safeT = Number.isFinite(t) && t >= 0 ? t : 0;

        // Classic Retro OS Desktop Palette (High-Contrast Swiss Editorial — ZERO AI rainbow gradients!)
        const deskBg   = isNightMode ? '#161326' : '#D9E3F0';
        const dotCol   = isNightMode ? 'rgba(255,255,255,0.07)' : 'rgba(22,18,36,0.10)';
        const paperBg  = isNightMode ? '#211C35' : '#FAF7F0';
        const barBg    = isNightMode ? '#1C182D' : '#F4F0E6';
        const ink      = isNightMode ? '#F6F3EB' : '#181424';
        const muted    = isNightMode ? '#A69EC2' : '#5E5773';
        const borderC  = isNightMode ? '#E8E2F4' : '#181424';
        const accentY  = isNightMode ? '#F7D052' : '#FFE15A'; // Single solid editorial highlight!

        // 1. Retro Dithered Dot-Matrix Desktop Wallpaper
        sCtx.fillStyle = deskBg; sCtx.fillRect(0, 0, w, h);
        sCtx.fillStyle = dotCol;
        for (let gx = 16; gx < w; gx += 20) {
            for (let gy = 60; gy < h; gy += 20) sCtx.fillRect(gx, gy, 2, 2);
        }

        // 2. Classic Crisp OS Top Menu Bar
        sCtx.fillStyle = barBg; sCtx.fillRect(0, 0, w, 48);
        sCtx.fillStyle = borderC; sCtx.fillRect(0, 48, w, 2.5);

        sCtx.fillStyle = ink; sCtx.font = '800 22px Syne, sans-serif';
        sCtx.textAlign = 'left'; sCtx.textBaseline = 'middle';
        sCtx.fillText('Kap.', 32, 25);

        sCtx.fillStyle = muted; sCtx.font = '600 17px DM Sans, sans-serif';
        ['File', 'Works', 'About', 'Contact'].forEach((item, idx) => {
            sCtx.fillText(item, 128 + idx * 88, 25);
        });

        const now = new Date();
        const blinkOn = Math.floor(safeT * 1.8) % 2 === 0;
        sCtx.fillStyle = blinkOn ? '#3CC482' : muted;
        sCtx.beginPath(); sCtx.arc(w - 156, 25, 5.5, 0, Math.PI * 2); sCtx.fill();
        sCtx.fillStyle = ink; sCtx.font = '700 18px "DM Mono", monospace, DM Sans'; sCtx.textAlign = 'right';
        sCtx.fillText(String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ' WIB', w - 30, 25);

        // 3. Authentic Classic Desktop Icons on Right Wallpaper Column
        const icons = [
            { y: 120, label: 'Works/',  type: 'folder', col: '#F6C84C' },
            { y: 274, label: 'CV.pdf',  type: 'doc',    col: '#FAF7F0' },
            { y: 428, label: 'Cat.exe', type: 'app',    col: '#F49D52' },
        ];
        icons.forEach(ic => {
            const ix = 876, iy = ic.y;
            // Hard offset icon shadow
            sCtx.fillStyle = 'rgba(24,20,36,0.22)';
            sCtx.fillRect(ix + 5, iy + 5, 76, 62);
            if (ic.type === 'folder') {
                sCtx.fillStyle = ic.col; sCtx.strokeStyle = borderC; sCtx.lineWidth = 2.5;
                sCtx.fillRect(ix, iy - 10, 32, 12); sCtx.strokeRect(ix, iy - 10, 32, 12);
                sCtx.fillRect(ix, iy, 76, 56); sCtx.strokeRect(ix, iy, 76, 56);
            } else if (ic.type === 'doc') {
                sCtx.fillStyle = ic.col; sCtx.strokeStyle = borderC; sCtx.lineWidth = 2.5;
                sCtx.fillRect(ix + 8, iy - 6, 60, 68); sCtx.strokeRect(ix + 8, iy - 6, 60, 68);
                sCtx.fillStyle = '#181424';
                for (let l = 0; l < 4; l++) sCtx.fillRect(ix + 18, iy + 12 + l * 11, l === 3 ? 24 : 40, 3);
            } else {
                sCtx.fillStyle = ic.col; sCtx.strokeStyle = borderC; sCtx.lineWidth = 2.5;
                sCtx.fillRect(ix + 4, iy - 2, 68, 60); sCtx.strokeRect(ix + 4, iy - 2, 68, 60);
                // Tiny pixel cat face inside Cat.exe icon
                sCtx.fillStyle = '#181424';
                sCtx.fillRect(ix + 22, iy + 22, 6, 6); sCtx.fillRect(ix + 48, iy + 22, 6, 6);
                sCtx.fillRect(ix + 34, iy + 31, 8, 5);
            }
            // Crisp label pill below icon
            sCtx.fillStyle = isNightMode ? 'rgba(24,20,36,0.75)' : 'rgba(250,247,240,0.88)';
            sCtx.fillRect(ix - 4, iy + 68, 84, 24);
            sCtx.fillStyle = ink; sCtx.font = '700 15px DM Sans, sans-serif'; sCtx.textAlign = 'center';
            sCtx.fillText(ic.label, ix + 38, iy + 81);
        });

        // 4. Main Swiss-Editorial Classic OS Window (Crisp 2.5px Border + Hard Offset Shadow + Pinstripe Titlebar!)
        const wx = 52, wy = 88, ww = 774, wh = 620;
        // Hard retro offset drop shadow
        sCtx.fillStyle = isNightMode ? 'rgba(0,0,0,0.55)' : 'rgba(24,20,36,0.92)';
        sCtx.fillRect(wx + 10, wy + 10, ww, wh);

        // Window body
        sCtx.fillStyle = paperBg; sCtx.fillRect(wx, wy, ww, wh);
        sCtx.strokeStyle = borderC; sCtx.lineWidth = 3;
        sCtx.strokeRect(wx, wy, ww, wh);

        // Classic Pinstripe Title Bar
        const tbH = 44;
        sCtx.fillStyle = barBg; sCtx.fillRect(wx + 1.5, wy + 1.5, ww - 3, tbH);
        sCtx.fillStyle = borderC; sCtx.fillRect(wx, wy + tbH, ww, 2.5);
        // Pinstripes on left & right of title
        sCtx.fillStyle = isNightMode ? 'rgba(255,255,255,0.22)' : 'rgba(24,20,36,0.22)';
        for (let py = wy + 12; py <= wy + 32; py += 5) {
            sCtx.fillRect(wx + 56, py, 200, 1.8);
            sCtx.fillRect(wx + ww - 220, py, 198, 1.8);
        }
        // Classic square close box on left of title bar
        sCtx.fillStyle = paperBg; sCtx.fillRect(wx + 16, wy + 12, 22, 22);
        sCtx.strokeStyle = borderC; sCtx.lineWidth = 2; sCtx.strokeRect(wx + 16, wy + 12, 22, 22);

        sCtx.fillStyle = ink; sCtx.font = '700 17px "DM Mono", monospace, DM Sans'; sCtx.textAlign = 'center';
        sCtx.fillText('KAP_PORTFOLIO.sys', wx + ww / 2, wy + 24);

        // 5. Crisp Editorial Content Inside Window (Left-aligned Swiss Grid!)
        const padX = wx + 54;
        sCtx.fillStyle = muted; sCtx.font = '700 16px "DM Mono", monospace, DM Sans'; sCtx.textAlign = 'left';
        sCtx.fillText('01 / STUDIO ARCHIVE · 2022–2026', padX, wy + 96);

        // High-Contrast Bold Editorial Headline (scaled cleanly so even longest word stays 100% inside window!)
        sCtx.fillStyle = ink; sCtx.font = '800 58px Syne, sans-serif';
        sCtx.fillText('Make it', padX, wy + 178);
        sCtx.fillText('beautiful,', padX, wy + 250);

        // Dynamic final word with bold single-color editorial highlighter block (auto-fits inside window!)
        const word = MORPH_WORDS[Math.floor(safeT / 3.0) % MORPH_WORDS.length] || 'matter.';
        let lineFs = 52;
        sCtx.font = `800 ${lineFs}px Syne, sans-serif`;
        const maxLineW = ww - 136;
        while (sCtx.measureText('make it ' + word).width > maxLineW && lineFs > 34) {
            lineFs -= 2;
            sCtx.font = `800 ${lineFs}px Syne, sans-serif`;
        }
        const prefixW = sCtx.measureText('make it ').width;
        const wordW   = sCtx.measureText(word).width;
        // Solid highlighter slab behind morphing word
        sCtx.fillStyle = accentY;
        sCtx.fillRect(padX + prefixW - 8, wy + 296, wordW + 18, 56);
        sCtx.fillStyle = ink;
        sCtx.fillText('make it ', padX, wy + 326);
        sCtx.fillStyle = '#181424';
        sCtx.fillText(word, padX + prefixW, wy + 326);

        // Blinking crisp terminal caret
        if (blinkOn) {
            sCtx.fillStyle = ink;
            sCtx.fillRect(padX + prefixW + wordW + 14, wy + 300, 7, 48);
        }

        // Crisp Horizontal Divider Rule
        sCtx.fillStyle = isNightMode ? 'rgba(255,255,255,0.16)' : 'rgba(24,20,36,0.18)';
        sCtx.fillRect(padX, wy + 404, ww - 108, 2);

        // Technical Discipline Index Row
        sCtx.fillStyle = muted; sCtx.font = '700 17px "DM Mono", monospace, DM Sans';
        sCtx.fillText('GRAPHIC DESIGN   /   UI·UX   /   FRONT-END', padX, wy + 448);

        // Bottom Action Footer inside Window (Real status + crisp button!)
        sCtx.fillStyle = ink; sCtx.font = '700 18px DM Sans, sans-serif';
        sCtx.fillText('42 WORKS INDEXED', padX, wy + 548);

        // Crisp Solid Editorial CTA Button with hard shadow & generous horizontal padding
        const btnW = 286, btnH = 66;
        const btnX = wx + ww - btnW - 54, btnY = wy + 514;
        sCtx.fillStyle = accentY;
        sCtx.fillRect(btnX + 5, btnY + 5, btnW, btnH);
        sCtx.fillStyle = isNightMode ? '#F6F3EB' : '#181424';
        sCtx.fillRect(btnX, btnY, btnW, btnH);
        sCtx.fillStyle = isNightMode ? '#181424' : '#FAF7F0';
        sCtx.font = '800 17px Syne, sans-serif'; sCtx.textAlign = 'center';
        sCtx.fillText('OPEN ARCHIVE ↗', btnX + btnW / 2, btnY + btnH / 2 + 1);

        // 6. Subtle Retro Pointer Cursor gliding gently near the CTA button
        const curX = btnX + btnW * 0.72 + Math.sin(safeT * 0.9) * 26;
        const curY = btnY + btnH * 0.52 + Math.cos(safeT * 0.7) * 14;
        sCtx.save(); sCtx.translate(curX, curY);
        sCtx.fillStyle = '#FFFFFF'; sCtx.strokeStyle = '#181424'; sCtx.lineWidth = 2.5;
        sCtx.beginPath();
        sCtx.moveTo(0, 0); sCtx.lineTo(0, 28); sCtx.lineTo(7, 22); sCtx.lineTo(13, 33);
        sCtx.lineTo(18, 30); sCtx.lineTo(12, 19); sCtx.lineTo(21, 19); sCtx.closePath();
        sCtx.fill(); sCtx.stroke();
        sCtx.restore();

        // 7. Authentic Subtle CRT Scanlines & Tube Edge Vignette
        sCtx.fillStyle = isNightMode ? 'rgba(0, 0, 0, 0.14)' : 'rgba(24, 20, 36, 0.032)';
        for (let sy = 0; sy < h; sy += 4) sCtx.fillRect(0, sy, w, 1.5);
        const vig = sCtx.createRadialGradient(w/2, h/2, w * 0.36, w/2, h/2, w * 0.66);
        vig.addColorStop(0, 'rgba(0,0,0,0)'); vig.addColorStop(1, 'rgba(18,14,32,0.18)');
        sCtx.fillStyle = vig; sCtx.fillRect(0, 0, w, h);
        screenTex.needsUpdate = true;
    }
    drawMonitorOS(0);

    // REAL CONVEX BULGING 3D CRT GLASS TUBE SCREEN (pronounced smooth spherical bulge + glossy reflection!)
    const curvedScreenGeo = buildCurvedCrtPlane(1.98, 1.40, 0.088);
    const screenMesh = new THREE.Mesh(
        curvedScreenGeo,
        new THREE.MeshBasicMaterial({ map: screenTex })
    );
    screenMesh.position.set(0, 1.66, 0.532);
    computerGroup.add(screenMesh);

    // Convex Specular CRT Glass Reflection Shell
    const glassOverlay = new THREE.Mesh(buildCurvedCrtPlane(1.99, 1.41, 0.092), matCrtGlass);
    glassOverlay.position.set(0, 1.66, 0.537);
    computerGroup.add(glassOverlay);

    // Stacked Glossy Pastel Sketchbooks Resting on Top of CRT Monitor
    [
        { y: 2.68, ry:  0.04, mat: matPink },
        { y: 2.74, ry: -0.05, mat: matLavender },
        { y: 2.80, ry:  0.07, mat: matYellow },
    ].forEach(nb => {
        const book = roundedBox(1.12, 0.045, 0.72, 0.04, nb.mat, 0.012);
        book.position.set(0.42, nb.y, -0.05);
        book.rotation.y = nb.ry;
        computerGroup.add(book);
    });

    tagInteractive(computerGroup, 'monitor', 'Click: Open Portfolio Archive ↗');

    // ── ULTRA-DETAILED CUSTOM 65% MECHANICAL KEYBOARD (TWO-TONE CASE + CONCAVE DISH KEYCAPS + AVIATOR CABLE!) ──
    const kbGroup = new THREE.Group();
    kbGroup.position.set(-0.08, 0.232, 0.96);
    kbGroup.rotation.x = 0.095; // Authentic 6-degree enthusiast typing angle flush on wool desk mat!
    room.add(kbGroup);
    addContactAO(room, -0.08, 0.236, 0.96, 2.58, 1.02, 0.56);

    // Bottom Anodized Dark Chassis + Upper Sculpted Cream Frame + Recessed Dark Plate
    const kbBottom = roundedBox(2.32, 0.055, 0.80, 0.08, matCreamDark, 0.02);
    kbGroup.add(kbBottom);
    const kbFrame = roundedBox(2.34, 0.06, 0.82, 0.08, matCream, 0.022);
    kbFrame.position.y = 0.055;
    kbGroup.add(kbFrame);
    const kbPlate = new THREE.Mesh(new THREE.BoxGeometry(2.18, 0.02, 0.68), matInk);
    kbPlate.position.set(0, 0.12, 0);
    kbGroup.add(kbPlate);

    // Brass Rotary Encoder Knob on Top-Right Corner of Mechanical Keyboard!
    const kbKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.052, 0.056, 0.068, 22), matBrass);
    kbKnob.position.set(1.02, 0.155, -0.25); kbKnob.castShadow = true;
    kbGroup.add(kbKnob);

    // Realistic 5-Row 65% Sculpted Concave Dish Keycap Layout (proper 1u, 1.5u, 1.75u, 2u, 2.25u, 6.25u widths!)
    const u = 0.142; // 1u pitch
    const gap = 0.014;
    const rows = [
        // Row 0: ESC + numbers + Backspace (2u)
        [{ w:1, m:matCoral }, {w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1}, { w:1.6, m:matLavender }],
        // Row 1: Tab (1.4u) + QWERTY + pipe
        [{ w:1.4, m:matSky }, {w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1}, { w:1.2, m:matCream }],
        // Row 2: Caps (1.7u) + ASDF + Enter (2.1u)
        [{ w:1.7, m:matPink }, {w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1}, { w:1.9, m:matLavender }],
        // Row 3: Shift (2.1u) + ZXCV + Shift + Up Arrow
        [{ w:2.1, m:matSky }, {w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1},{w:1}, { w:1.5, m:matPink }, { w:1, m:matYellow }],
        // Row 4: Mods + 5.6u Spacebar + Arrow Cluster
        [{ w:1.25, m:matCreamDark }, { w:1.25, m:matCreamDark }, { w:1.25, m:matCreamDark }, { w:5.6, m:matWhite }, { w:1.25, m:matCreamDark }, { w:1, m:matYellow }, { w:1, m:matYellow }, { w:1, m:matYellow }],
    ];
    const keyGeoCache = {};
    rows.forEach((row, rIdx) => {
        const totalU = row.reduce((acc, k) => acc + k.w, 0);
        let curX = -(totalU * u) / 2;
        const zPos = -0.255 + rIdx * 0.128;
        row.forEach(k => {
            const kw = k.w * u - gap;
            const cacheKey = k.w.toFixed(2);
            if (!keyGeoCache[cacheKey]) keyGeoCache[cacheKey] = buildKeycapGeo(kw, 0.114, 0.064);
            const cap = new THREE.Mesh(keyGeoCache[cacheKey], k.m || matKeyWhite);
            cap.position.set(curX + (k.w * u) / 2, 0.125, zPos);
            cap.castShadow = true; cap.receiveShadow = true;
            kbGroup.add(cap);
            curX += k.w * u;
        });
    });

    // Refined Coiled Aviator Cable + Brushed Metal GX16 Aviator Connector!
    {
        const pts = [];
        for (let i = 0; i <= 54; i++) {
            const t = i / 54;
            const x = 0.92 + t * 0.44;
            const z = 0.56 - t * 0.24 + Math.sin(t * Math.PI * 16) * 0.036;
            const y = 0.265 + Math.cos(t * Math.PI * 16) * 0.026;
            pts.push(new THREE.Vector3(x, y, z));
        }
        const coilMesh = new THREE.Mesh(new THREE.TubeGeometry(new THREE.CatmullRomCurve3(pts), 72, 0.015, 8, false), matLavender);
        coilMesh.castShadow = true;
        room.add(coilMesh);

        // Metallic GX16 Aviator Connector Cylinder
        const aviator = new THREE.Mesh(new THREE.CylinderGeometry(0.034, 0.034, 0.18, 18), matMetal);
        aviator.rotation.set(0.2, 0.4, Math.PI / 2);
        aviator.position.set(1.42, 0.26, 0.28); aviator.castShadow = true;
        room.add(aviator);
    }

    // Blender-Grade Sculpted Ergonomic Wireless Studio Mouse (True Asymmetric Contours + Recessed Scroll Trough + Side Thumb Buttons!)
    const mouseGroup = new THREE.Group();
    mouseGroup.position.set(1.62, 0.232, 1.04); mouseGroup.rotation.y = -0.12;
    room.add(mouseGroup);
    addContactAO(room, 1.62, 0.236, 1.04, 0.56, 0.78, 0.52);

    function buildErgoMouseGeo(isSkirt = false) {
        const geo = new THREE.SphereGeometry(1.0, 56, 36, 0, Math.PI * 2, 0, Math.PI * 0.52);
        const pos = geo.attributes.position;
        const uv  = geo.attributes.uv;
        for (let i = 0; i < pos.count; i++) {
            const nx = pos.getX(i), ny = Math.max(0, pos.getY(i)), nz = pos.getZ(i);
            const waist = 1.0 - 0.12 * Math.exp(-Math.pow((nz + 0.08) * 2.8, 2));
            const rearWiden = 1.0 + 0.09 * Math.max(0, nz);
            const frontTaper = 1.0 - 0.14 * Math.max(0, -nz) * Math.max(0, -nz);
            let x = nx * 0.148 * waist * rearWiden * frontTaper;
            let z = nz * 0.245;

            if (nx < -0.25 && ny < 0.65) {
                const thumbMask = Math.exp(-Math.pow((nz + 0.04) * 3.0, 2)) * (1.0 - ny * 1.15);
                x += Math.max(0, thumbMask) * 0.018 * Math.abs(nx);
            }

            const arch = 1.0 + 0.24 * nz - 0.36 * Math.max(0, -nz) - 0.20 * nz * nz;
            let y = Math.pow(ny, 0.76) * 0.148 * Math.max(0.45, arch);
            y *= (1.0 - nx * 0.055);

            if (nz < -0.10 && ny > 0.35) {
                const fMask = Math.min(1, (-nz - 0.10) * 1.8);
                const groove = Math.exp(-Math.pow((Math.abs(x) - 0.058) * 28.0, 2));
                y -= groove * fMask * 0.008;
            }

            if (nz < -0.02 && ny > 0.30) {
                const seam = Math.exp(-Math.pow(x * 165.0, 2)) * Math.min(1, (-nz - 0.02) * 8.0);
                y -= seam * 0.012;
                const trough = Math.exp(-Math.pow(x * 54.0, 2)) * Math.exp(-Math.pow((z + 0.115) * 24.0, 2));
                y -= trough * 0.026;
            }

            if (ny > 0.25) {
                const hSeam = Math.exp(-Math.pow((z + 0.012) * 130.0, 2));
                y -= hSeam * 0.006;
            }

            if (isSkirt) {
                x *= 0.965; z *= 0.965;
                y = Math.min(y, 0.026);
            } else {
                y = 0.016 + y * 0.92;
            }
            pos.setXYZ(i, x, y, z);
            // Clean orthographic top-down UV projection matching user's wireless OLED mouse reference!
            uv.setXY(i, (x / 0.30) + 0.5, 1.0 - ((z / 0.49) + 0.5));
        }
        geo.computeVertexNormals();
        return geo;
    }

    // High-Res Top-Down Reference Mouse Shell Texture (Two-Tone Cream + Pistachio Click Paddles, Black OLED `98%`, Chamfered Wheel Collar & Side Waves!)
    const heroMouseTex = (() => {
        const c = document.createElement('canvas'); c.width = 512; c.height = 768;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#EFE6D5'; ctx.fillRect(0, 0, 512, 768);
        for (let i = 0; i < 3200; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(28,24,41,0.035)';
            ctx.fillRect(Math.random() * 512, Math.random() * 768, 2, 2);
        }
        ctx.strokeStyle = 'rgba(255,255,255,0.56)'; ctx.lineWidth = 3.5;
        for (let w = 0; w < 6; w++) {
            const off = w * 14;
            ctx.beginPath(); ctx.moveTo(0, 340 + off); ctx.quadraticCurveTo(88 - w * 6, 440 + off, 0, 570 + off); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(512, 340 + off); ctx.quadraticCurveTo(424 + w * 6, 440 + off, 512, 570 + off); ctx.stroke();
        }
        ctx.fillStyle = '#C9DEA9';
        ctx.beginPath(); ctx.roundRect(14, 10, 236, 330, [110, 18, 36, 28]); ctx.fill();
        ctx.beginPath(); ctx.roundRect(262, 10, 236, 330, [18, 110, 28, 36]); ctx.fill();
        ctx.strokeStyle = 'rgba(28,24,41,0.62)'; ctx.lineWidth = 5;
        ctx.beginPath(); ctx.roundRect(14, 10, 236, 330, [110, 18, 36, 28]); ctx.stroke();
        ctx.beginPath(); ctx.roundRect(262, 10, 236, 330, [18, 110, 28, 36]); ctx.stroke();
        ctx.fillStyle = '#EFE6D5';
        ctx.beginPath(); ctx.roundRect(202, 116, 108, 346, 54); ctx.fill();
        ctx.fillStyle = '#FAF8F4';
        ctx.beginPath(); ctx.roundRect(210, 124, 92, 154, 46); ctx.fill();
        ctx.strokeStyle = 'rgba(28,24,41,0.36)'; ctx.lineWidth = 4; ctx.stroke();
        ctx.fillStyle = '#181624';
        ctx.beginPath(); ctx.roundRect(222, 136, 68, 130, 34); ctx.fill();
        ctx.fillStyle = '#100F18';
        ctx.beginPath(); ctx.roundRect(224, 294, 64, 118, 32); ctx.fill();
        ctx.strokeStyle = 'rgba(255,255,255,0.28)'; ctx.lineWidth = 2.5; ctx.stroke();
        ctx.fillStyle = '#FFFFFF'; ctx.font = '800 30px monospace'; ctx.textAlign = 'center';
        ctx.fillText('98', 256, 346);
        ctx.fillStyle = '#5CE0C4';
        ctx.fillRect(240, 364, 32, 6); ctx.fillRect(240, 374, 32, 6); ctx.fillRect(240, 384, 24, 6);
        ctx.strokeStyle = 'rgba(28,24,41,0.38)'; ctx.lineWidth = 8;
        ctx.beginPath(); ctx.arc(256, 608, 24, 0, Math.PI * 2); ctx.stroke();
        ctx.fillStyle = 'rgba(28,24,41,0.38)';
        ctx.beginPath(); ctx.arc(286, 632, 6, 0, Math.PI * 2); ctx.fill();
        const t = new THREE.CanvasTexture(c);
        t.colorSpace = THREE.SRGBColorSpace;
        return t;
    })();

    const matMouseBody  = new THREE.MeshPhysicalMaterial({ map: heroMouseTex, roughness: 0.34, metalness: 0.04, clearcoat: 0.35, clearcoatRoughness: 0.24, bumpMap: grainBump, bumpScale: 0.005, shadowSide: THREE.DoubleSide });
    const matMouseBase  = physMat(0x221E30, 0.58, 0.08, 0.15, 0.35, 0.005);
    matMouseBase.shadowSide = THREE.DoubleSide;
    const heroWheelTex  = (() => {
        const c = document.createElement('canvas'); c.width = 128; c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#C9DEA9'; ctx.fillRect(0, 0, 128, 256);
        ctx.fillStyle = '#7E9962';
        for (let wy = 0; wy < 256; wy += 14) ctx.fillRect(0, wy, 128, 6);
        const t = new THREE.CanvasTexture(c);
        t.colorSpace = THREE.SRGBColorSpace; t.wrapS = t.wrapT = THREE.RepeatWrapping;
        return t;
    })();
    const matWheelGrip  = new THREE.MeshPhysicalMaterial({ map: heroWheelTex, roughness: 0.45, clearcoat: 0.20, bumpMap: heroWheelTex, bumpScale: 0.015 });

    // Matte Dark Undercut Base Chassis + Ergonomic Two-Tone OLED Upper Shell
    const mouseSkirt = new THREE.Mesh(buildErgoMouseGeo(true), matMouseBase);
    mouseSkirt.castShadow = true; mouseSkirt.receiveShadow = true;
    mouseGroup.add(mouseSkirt);

    const mouseShell = new THREE.Mesh(buildErgoMouseGeo(false), matMouseBody);
    mouseShell.castShadow = true; mouseShell.receiveShadow = true;
    mouseGroup.add(mouseShell);

    // Dark Recessed Scroll-Well Liner + Ribbed Pistachio Scroll Wheel & Chrome Hubs
    const wellLiner = new THREE.Mesh(new THREE.BoxGeometry(0.032, 0.022, 0.082), matMouseBase);
    wellLiner.position.set(0, 0.095, -0.115); wellLiner.rotation.x = 0.28;
    mouseGroup.add(wellLiner);

    const wheelGroup = new THREE.Group();
    wheelGroup.position.set(0, 0.094, -0.114);
    mouseGroup.add(wheelGroup);
    const wheelCore = new THREE.Mesh(new THREE.CylinderGeometry(0.024, 0.024, 0.024, 28), matWheelGrip);
    wheelCore.rotation.z = Math.PI / 2; wheelCore.castShadow = true; wheelGroup.add(wheelCore);

    // Rounded Pistachio Pill DPI Button seated cleanly ON the palm surface behind OLED Display
    const matMousePistachio = physMat(0xC9DEA9, 0.34, 0.04, 0.32, 0.24, 0.004);
    const dpiBtn = roundedBox(0.028, 0.014, 0.038, 0.012, matMousePistachio, 0.003);
    dpiBtn.position.set(0, 0.146, 0.042); dpiBtn.rotation.x = -0.04;
    mouseGroup.add(dpiBtn);

    // ═══════════════════════════════════════════════════════════════
    // 3. PEGBOARD GALLERY (3 ARCHIVAL PORTFOLIO PRINTS + TORN CREPE WASHI TAPE + 3D HOURGLASS PUSHPINS)
    // ═══════════════════════════════════════════════════════════════
    const pegGalleryGroup = new THREE.Group();
    room.add(pegGalleryGroup);
    const texLoader = new THREE.TextureLoader();
    const maxPrintAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy());
    const fallbackArtMats = [matPink, matLavender, matSky];
    const pinColors = [matCoral, matYellow, matLavender];

    // Procedural Hand-Torn Translucent Crepe Washi Tape Texture
    function makeWashiTapeTex(tintRgba) {
        const c = document.createElement('canvas'); c.width = 512; c.height = 128;
        const ctx = c.getContext('2d');
        ctx.clearRect(0, 0, 512, 128);
        ctx.beginPath();
        // Jagged hand-torn left edge
        ctx.moveTo(18, 8);
        for (let y = 16; y <= 120; y += 12) ctx.lineTo(10 + ((y * 17) % 14), y);
        // Bottom edge
        ctx.lineTo(494, 120);
        // Jagged hand-torn right edge
        for (let y = 112; y >= 8; y -= 12) ctx.lineTo(492 + ((y * 13) % 14), y);
        ctx.closePath();
        ctx.fillStyle = tintRgba;
        ctx.fill();
        ctx.save();
        ctx.clip();
        // Subtle diagonal crepe-paper fibers
        ctx.strokeStyle = 'rgba(255,255,255,0.22)'; ctx.lineWidth = 1.5;
        for (let x = -128; x < 640; x += 9) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x + 48, 128); ctx.stroke();
        }
        ctx.strokeStyle = 'rgba(130,104,70,0.08)'; ctx.lineWidth = 1;
        for (let y = 10; y < 124; y += 6) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(512, y); ctx.stroke();
        }
        ctx.restore();
        const t = new THREE.CanvasTexture(c);
        t.colorSpace = THREE.SRGBColorSpace;
        t.anisotropy = maxPrintAniso;
        return t;
    }

    // Soft ambient paper contact shadow texture behind each pinned print
    const printShadowTex = (() => {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        ctx.clearRect(0, 0, 256, 256);
        ctx.filter = 'blur(16px)';
        ctx.fillStyle = 'rgba(14, 16, 32, 0.34)';
        ctx.fillRect(34, 34, 188, 188);
        return new THREE.CanvasTexture(c);
    })();
    const printShadowMat = new THREE.MeshBasicMaterial({ map: printShadowTex, transparent: true, depthWrite: false });

    // Archival Cotton-Paper Border Texture with Subtle Edition Stamp
    function makeArchivalPaperTex(editionLabel) {
        const c = document.createElement('canvas'); c.width = 512; c.height = 640;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#FCF9F4';
        ctx.fillRect(0, 0, 512, 640);
        // Tactile matte cotton-paper fiber speckles
        for (let i = 0; i < 3600; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(135,118,98,0.036)' : 'rgba(255,255,255,0.07)';
            ctx.fillRect(Math.random() * 512, Math.random() * 640, 2, 2);
        }
        // Subtle recessed blind-deboss frame line around artwork window
        ctx.strokeStyle = 'rgba(28,24,41,0.10)'; ctx.lineWidth = 2;
        ctx.strokeRect(36, 36, 440, 528);
        // Clean archival studio edition footer
        ctx.fillStyle = 'rgba(28,24,41,0.42)';
        ctx.font = '700 13px "DM Sans", sans-serif';
        ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
        ctx.fillText(editionLabel, 38, 602);
        ctx.textAlign = 'right';
        ctx.fillText("KAP STUDIO '26", 474, 602);
        const t = new THREE.CanvasTexture(c);
        t.colorSpace = THREE.SRGBColorSpace;
        t.anisotropy = maxPrintAniso;
        return t;
    }

    // Sculpted 3D Hourglass Pushpin Geometry (Lathe Profile: Collar -> Tapered Waist -> Glossy Dome Cap)
    const pushpinGeo = new THREE.LatheGeometry([
        new THREE.Vector2(0.004, 0.000),
        new THREE.Vector2(0.044, 0.002),
        new THREE.Vector2(0.046, 0.014),
        new THREE.Vector2(0.022, 0.024),
        new THREE.Vector2(0.020, 0.044),
        new THREE.Vector2(0.042, 0.056),
        new THREE.Vector2(0.044, 0.068),
        new THREE.Vector2(0.032, 0.078),
        new THREE.Vector2(0.000, 0.082),
    ], 22);

    const tapeTints = ['rgba(255,229,182,0.78)', 'rgba(250,235,198,0.78)', 'rgba(255,222,175,0.78)'];
    const editionLabels = ['ARCHIVE · 01', 'ARCHIVE · 02', 'ARCHIVE · 03'];

    // 3 Real Uploaded Portfolio Prints pinned neatly on Pegboard (zero hidden cards behind monitor!)
    const printSpecs = [
        { x: -2.28, y: 2.94, rz: 0.045 },
        { x:  1.88, y: 2.88, rz: -0.04 },
        { x:  3.18, y: 2.84, rz: 0.035 },
    ];
    printSpecs.forEach((ps, i) => {
        const cardG = new THREE.Group();
        cardG.position.set(ps.x, ps.y, -1.66); cardG.rotation.z = ps.rz;
        pegGalleryGroup.add(cardG);

        // Soft ambient shadow plane floating behind the archival print
        const shPlane = new THREE.Mesh(new THREE.PlaneGeometry(1.36, 1.62), printShadowMat);
        shPlane.position.set(0.03, -0.04, -0.016);
        cardG.add(shPlane);

        const paperEdgeMat = new THREE.MeshStandardMaterial({ color: 0xECE5D8, roughness: 0.85 });
        const paperFaceMat = new THREE.MeshStandardMaterial({
            map: makeArchivalPaperTex(editionLabels[i]), bumpMap: grainBump, bumpScale: 0.006, roughness: 0.68,
        });
        const paper = new THREE.Mesh(new THREE.BoxGeometry(1.16, 1.42, 0.020), [
            paperEdgeMat, paperEdgeMat, paperEdgeMat, paperEdgeMat, paperFaceMat, paperEdgeMat,
        ]);
        paper.castShadow = true; paper.receiveShadow = true; cardG.add(paper);

        let artMat = fallbackArtMats[i];
        const img = new THREE.Mesh(new THREE.PlaneGeometry(0.98, 1.16), artMat);
        img.position.set(0, 0.045, 0.012); cardG.add(img);

        // Hand-Torn Translucent Crepe Washi Tape Strip
        const tapeMat = new THREE.MeshPhysicalMaterial({
            map: makeWashiTapeTex(tapeTints[i % 3]), transparent: true, roughness: 0.72, depthWrite: false,
        });
        const tape = new THREE.Mesh(new THREE.PlaneGeometry(0.42, 0.12), tapeMat);
        tape.position.set(0, 0.68, 0.016); tape.rotation.z = (i % 2 === 0 ? -0.07 : 0.08);
        cardG.add(tape);

        // Sculpted 3D Hourglass Pushpin + Metal Needle Collar
        const pinNeedle = new THREE.Mesh(new THREE.CylinderGeometry(0.007, 0.007, 0.024, 10), matMetal);
        pinNeedle.rotation.x = Math.PI / 2; pinNeedle.position.set(0, 0.635, 0.018); cardG.add(pinNeedle);
        const pinHead = new THREE.Mesh(pushpinGeo, pinColors[i % 3]);
        pinHead.rotation.x = Math.PI / 2;
        pinHead.position.set(0, 0.635, 0.024);
        pinHead.castShadow = true; cardG.add(pinHead);

        // Adapt print frame, shadow, artwork, tape & pushpin dynamically to the project's natural aspect ratio
        const maxArtW = 1.06, maxArtH = 1.24;
        function applyPrintAspect(natW, natH) {
            if (!natW || !natH) return;
            const aspect = Math.max(0.56, Math.min(1.85, natW / natH));
            let artW, artH;
            if (aspect >= maxArtW / maxArtH) {
                artW = maxArtW;
                artH = artW / aspect;
            } else {
                artH = maxArtH;
                artW = artH * aspect;
            }
            const padX = 0.085, padTop = 0.085, padBot = 0.145;
            const pW = artW + padX * 2;
            const pH = artH + padTop + padBot;
            const imgOffsetY = (padBot - padTop) / 2;

            paper.scale.set(pW / 1.16, pH / 1.42, 1);
            shPlane.scale.set((pW + 0.20) / 1.36, (pH + 0.20) / 1.62, 1);
            img.scale.set(artW / 0.98, artH / 1.16, 1);
            img.position.set(0, imgOffsetY, 0.012);
            tape.position.set(0, pH / 2 - 0.025, 0.016);
            pinNeedle.position.set(0, pH / 2 - 0.065, 0.018);
            pinHead.position.set(0, pH / 2 - 0.065, 0.024);
        }

        if (ART_URLS[i]) {
            const t = texLoader.load(ART_URLS[i], (loadedTex) => {
                if (loadedTex.image) {
                    applyPrintAspect(loadedTex.image.naturalWidth || loadedTex.image.width, loadedTex.image.naturalHeight || loadedTex.image.height);
                }
            });
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = maxPrintAniso;
            img.material = new THREE.MeshStandardMaterial({ map: t, roughness: 0.36, metalness: 0.02 });
        }
    });
    tagInteractive(pegGalleryGroup, 'pegboard', 'Click: Inspect Pinned Works');

    // ═══════════════════════════════════════════════════════════════
    // 4. LEFT DESK ZONE: REFINED ARCHITECT LAMP + SHELF + CALENDAR + LEATHER HEADPHONES + SNAKE PLANT
    // ═══════════════════════════════════════════════════════════════
    const leftZone = new THREE.Group();
    room.add(leftZone);

    // Helper: Refined Modular Painted-Wood Studio Shelf (with Recessed Back Panel, Feet Pads & Brass Bolts!)
    function buildStudioShelf(w, h, d, midY) {
        const g = new THREE.Group();
        const t = 0.072;
        // 4 Subtle Rubber Feet lifting shelf 1.5cm off desk for crisp contact shadow
        [[-w/2 + 0.14, -d/2 + 0.12], [w/2 - 0.14, -d/2 + 0.12], [-w/2 + 0.14, d/2 - 0.12], [w/2 - 0.14, d/2 - 0.12]].forEach(([fx, fz]) => {
            const ft = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.05, 0.025, 14), matInk);
            ft.position.set(fx, 0.012, fz); g.add(ft);
        });
        // Bottom, Top, Left, Right, Middle Panels with crisp chamfered wood edges
        const bot = roundedBox(w, t, d, 0.045, matMintShelf, 0.018); bot.position.y = 0.02; g.add(bot);
        const top = roundedBox(w, t, d, 0.045, matMintShelf, 0.018); top.position.y = h - t; g.add(top);
        const lft = roundedBox(t, h - 0.02, d, 0.035, matMintShelf, 0.018); lft.position.set(-w/2 + t/2, 0.02, 0); g.add(lft);
        const rgt = roundedBox(t, h - 0.02, d, 0.035, matMintShelf, 0.018); rgt.position.set( w/2 - t/2, 0.02, 0); g.add(rgt);
        const mid = roundedBox(w - t * 1.6, 0.052, d - 0.06, 0.025, matMintShelf, 0.012); mid.position.set(0, midY, 0.01); g.add(mid);
        // Recessed Backboard Panel (gives real cabinet interior shadow depth!)
        const back = new THREE.Mesh(new THREE.BoxGeometry(w - t * 1.4, h - t * 1.4, 0.035), matMintBack);
        back.position.set(0, h / 2, -d / 2 + 0.04); back.receiveShadow = true; g.add(back);
        // Tiny Machined Brass Assembly Bolts on Front-Corner Sides
        [-w/2 - 0.012, w/2 + 0.012].forEach(bx => {
            [0.14, midY + 0.03, h - 0.10].forEach(by => {
                const bolt = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.016, 0.018, 12), matBrass);
                bolt.rotation.z = Math.PI / 2; bolt.position.set(bx, by, d/2 - 0.14);
                g.add(bolt);
            });
        });
        return g;
    }

    const leftShelf = buildStudioShelf(1.54, 1.56, 0.88, 0.72);
    leftShelf.position.set(-2.64, 0.22, -0.82);
    leftZone.add(leftShelf);
    addContactAO(room, -2.64, 0.225, -0.82, 1.88, 1.16, 0.62);

    // Archival Linen Ring Binders with Index Spine Labels & Recessed Metallic Finger-Pull Grommets
    {
        const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy());
        function makeBinderSpineTex(baseHex, accentHex, code, title, vol) {
            const c = document.createElement('canvas'); c.width = 256; c.height = 512;
            const ctx = c.getContext('2d');
            // Base linen bookcloth
            ctx.fillStyle = baseHex;
            ctx.fillRect(0, 0, 256, 512);
            // Subtle vertical cylindrical edge shading
            const edgeG = ctx.createLinearGradient(0, 0, 256, 0);
            edgeG.addColorStop(0.0, 'rgba(18,14,32,0.22)');
            edgeG.addColorStop(0.14, 'rgba(255,255,255,0.10)');
            edgeG.addColorStop(0.5, 'rgba(255,255,255,0.03)');
            edgeG.addColorStop(0.86, 'rgba(255,255,255,0.08)');
            edgeG.addColorStop(1.0, 'rgba(18,14,32,0.24)');
            ctx.fillStyle = edgeG;
            ctx.fillRect(0, 0, 256, 512);
            // Woven linen crosshatch grain
            ctx.fillStyle = 'rgba(255,255,255,0.055)';
            for (let y = 0; y < 512; y += 4) ctx.fillRect(0, y, 256, 1);
            ctx.fillStyle = 'rgba(18,14,32,0.045)';
            for (let x = 0; x < 256; x += 4) ctx.fillRect(x, 0, 1, 512);
            // Embossed top & bottom archival rules
            ctx.fillStyle = 'rgba(255,255,255,0.34)';
            ctx.fillRect(26, 26, 204, 4);
            ctx.fillRect(26, 480, 204, 4);
            // Recessed metallic label frame holder
            ctx.fillStyle = 'rgba(28,24,41,0.18)';
            ctx.fillRect(30, 68, 196, 214);
            ctx.fillStyle = '#FDFBF7';
            ctx.fillRect(36, 74, 184, 202);
            // Top color tab inside label
            ctx.fillStyle = accentHex;
            ctx.fillRect(36, 74, 184, 34);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = '800 18px "DM Sans", sans-serif';
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText(code, 128, 92);
            // Main archive title
            ctx.fillStyle = '#1C1829';
            ctx.font = '800 24px "Syne", sans-serif';
            ctx.fillText(title, 128, 152);
            // Hairline divider + subtle ruled notes lines
            ctx.fillStyle = 'rgba(28,24,41,0.16)';
            ctx.fillRect(54, 180, 148, 2);
            ctx.fillStyle = 'rgba(28,24,41,0.10)';
            ctx.fillRect(62, 200, 132, 3);
            ctx.fillRect(74, 214, 108, 3);
            // Volume stamp
            ctx.fillStyle = '#6A6280';
            ctx.font = '700 15px "DM Sans", sans-serif';
            ctx.fillText(vol, 128, 250);
            // Subtle micro-barcode bars at bottom
            ctx.fillStyle = 'rgba(28,24,41,0.32)';
            [56,64,70,80,86,96,104,116,124,136,144,154,162,174,182,190].forEach((bx, idx) => {
                ctx.fillRect(bx, 444, idx % 3 === 0 ? 4 : 2, 20);
            });
            const t = new THREE.CanvasTexture(c);
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = maxAniso;
            return t;
        }

        const holeInnerMat = new THREE.MeshStandardMaterial({ color: 0x1A1626, roughness: 0.9, metalness: 0.1 });
        [
            { x: -0.45, mat: matYellow,   hex: '#F2C94C', acc: '#C28B18', code: 'KAP · 01', title: 'BRAND',  vol: 'VOL. I' },
            { x: -0.25, mat: matPeach,    hex: '#EB8258', acc: '#B84B24', code: 'KAP · 02', title: 'MOTION', vol: 'VOL. II' },
            { x: -0.05, mat: matPink,     hex: '#E882B2', acc: '#B4457B', code: 'KAP · 03', title: 'UI / UX',vol: 'VOL. III' },
            { x:  0.15, mat: matLavender, hex: '#886EE8', acc: '#553CC2', code: 'KAP · 04', title: 'PRINT',  vol: 'VOL. IV' },
        ].forEach(b => {
            const binder = roundedBox(0.16, 0.62, 0.58, 0.018, b.mat, 0.008);
            binder.position.set(b.x, 0.08, 0); leftShelf.add(binder);
            // Crisp textured linen & index label spine overlay on front face
            const spineTex = makeBinderSpineTex(b.hex, b.acc, b.code, b.title, b.vol);
            const spinePlane = new THREE.Mesh(
                new THREE.PlaneGeometry(0.144, 0.595),
                new THREE.MeshStandardMaterial({ map: spineTex, bumpMap: grainBump, bumpScale: 0.008, roughness: 0.62, metalness: 0.04 })
            );
            spinePlane.position.set(b.x, 0.39, 0.293);
            leftShelf.add(spinePlane);
            // Recessed dark finger-pull hole + brushed metal grommet eyelet
            const holeRecess = new THREE.Mesh(new THREE.CircleGeometry(0.023, 18), holeInnerMat);
            holeRecess.position.set(b.x, 0.21, 0.296); leftShelf.add(holeRecess);
            const hole = new THREE.Mesh(new THREE.TorusGeometry(0.025, 0.007, 10, 20), matMetal);
            hole.position.set(b.x, 0.21, 0.299); leftShelf.add(hole);
        });
    }

    // Swiss-Editorial Multi-Page Flip Desk Calendar with Live Date, Paper Grain & Spiral Binding!
    {
        const now = new Date();
        const months = ['JAN','FEB','MAR','APR','MAY','JUN','JUL','AUG','SEP','OCT','NOV','DEC'];
        const days   = ['SUNDAY','MONDAY','TUESDAY','WEDNESDAY','THURSDAY','FRIDAY','SATURDAY'];
        const monthStr = months[now.getMonth()] + ' ' + now.getFullYear();
        const dayNum   = String(now.getDate()).padStart(2, '0');
        const weekday  = days[now.getDay()];

        const c = document.createElement('canvas'); c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        // Warm matte archival cardstock background
        ctx.fillStyle = '#FCF9F3';
        ctx.fillRect(0, 0, 512, 512);
        // Subtle tactile cotton-paper grain
        for (let i = 0; i < 3200; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(130,112,92,0.032)' : 'rgba(255,255,255,0.06)';
            ctx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
        }
        // Rich Coral Header Band
        const hdrG = ctx.createLinearGradient(0, 0, 0, 128);
        hdrG.addColorStop(0, '#F4715C');
        hdrG.addColorStop(1, '#E25542');
        ctx.fillStyle = hdrG;
        ctx.fillRect(0, 0, 512, 128);
        // Subtle bottom lip shadow under header band
        ctx.fillStyle = 'rgba(28,24,41,0.08)';
        ctx.fillRect(0, 128, 512, 4);
        // 5 dark punched binder holes aligned with spiral wire rings
        for (let r = 0; r < 5; r++) {
            const hx = 74 + r * 91;
            ctx.beginPath(); ctx.arc(hx, 26, 11, 0, Math.PI * 2);
            ctx.fillStyle = '#2B1814'; ctx.fill();
            ctx.lineWidth = 2; ctx.strokeStyle = 'rgba(255,255,255,0.35)'; ctx.stroke();
        }
        // Header Month + Year & Studio Tag
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 32px "Syne", sans-serif';
        ctx.textAlign = 'left'; ctx.textBaseline = 'middle';
        ctx.fillText(monthStr, 36, 86);
        ctx.fillStyle = 'rgba(255,255,255,0.82)';
        ctx.font = '700 18px "DM Sans", sans-serif';
        ctx.textAlign = 'right';
        ctx.fillText('KAP STUDIO', 476, 86);

        // Crisp Un-Squashed Oversized Day Numeral (left-aligned Swiss editorial layout)
        ctx.fillStyle = '#181524';
        ctx.font = '800 176px "DM Sans", sans-serif';
        ctx.textAlign = 'left'; ctx.textBaseline = 'alphabetic';
        ctx.fillText(dayNum, 32, 324);

        // Weekday pill + mini 7-day calendar dots on the right
        ctx.fillStyle = '#181524';
        ctx.fillRect(284, 174, 190, 34);
        ctx.fillStyle = '#FCF9F3';
        ctx.font = '700 16px "DM Sans", sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(weekday, 379, 192);

        // Mini month grid (clean Swiss dots)
        const dLetters = ['S','M','T','W','T','F','S'];
        ctx.font = '700 13px "DM Sans", sans-serif';
        dLetters.forEach((dl, idx) => {
            ctx.fillStyle = idx === 0 ? '#E25542' : '#7D748E';
            ctx.fillText(dl, 294 + idx * 28, 232);
        });
        for (let row = 0; row < 4; row++) {
            for (let col = 0; col < 7; col++) {
                const isToday = (row === 1 && col === now.getDay());
                ctx.beginPath();
                ctx.arc(294 + col * 28, 256 + row * 22, isToday ? 6 : 3.2, 0, Math.PI * 2);
                ctx.fillStyle = isToday ? '#E25542' : 'rgba(28,24,41,0.22)';
                ctx.fill();
            }
        }

        // Bottom hairline + ruled studio notes strip
        ctx.fillStyle = 'rgba(28,24,41,0.12)';
        ctx.fillRect(36, 368, 440, 2);
        ctx.fillStyle = '#7D748E';
        ctx.font = '700 15px "DM Sans", sans-serif';
        ctx.textAlign = 'left';
        ctx.fillText('NOTES / SCHEDULE', 36, 396);
        ctx.fillStyle = 'rgba(28,24,41,0.14)';
        ctx.fillRect(36, 424, 340, 4);
        ctx.fillRect(36, 446, 260, 4);
        ctx.fillStyle = '#E25542';
        ctx.fillRect(36, 472, 64, 5);
        // Subtle bottom page-curl ambient shadow
        const curlG = ctx.createLinearGradient(0, 480, 0, 512);
        curlG.addColorStop(0, 'rgba(28,24,41,0)');
        curlG.addColorStop(1, 'rgba(28,24,41,0.09)');
        ctx.fillStyle = curlG;
        ctx.fillRect(0, 480, 512, 32);

        const calTex = new THREE.CanvasTexture(c);
        calTex.colorSpace = THREE.SRGBColorSpace;
        calTex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());

        const calPaperEdge = new THREE.MeshStandardMaterial({ color: 0xEDE5D8, roughness: 0.85 });
        const calMesh = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.68, 0.052), [
            calPaperEdge, calPaperEdge, matCoral, calPaperEdge,
            new THREE.MeshStandardMaterial({ map: calTex, bumpMap: grainBump, bumpScale: 0.006, roughness: 0.56 }),
            matCoral,
        ]);
        calMesh.position.set(0.14, 1.12, 0.48); calMesh.castShadow = true; calMesh.receiveShadow = true;
        leftShelf.add(calMesh);
        // Subtle A-frame easel backing stand behind calendar
        const calStand = new THREE.Mesh(new THREE.BoxGeometry(0.64, 0.64, 0.022), matCoral);
        calStand.position.set(0.14, 1.11, 0.36); calStand.rotation.x = -0.24; calStand.castShadow = true;
        leftShelf.add(calStand);
        for (let r = 0; r < 5; r++) {
            const ring = new THREE.Mesh(new THREE.TorusGeometry(0.036, 0.0085, 10, 20), matMetal);
            ring.rotation.y = Math.PI / 2; ring.position.set(-0.10 + r * 0.12, 1.47, 0.48);
            leftShelf.add(ring);
        }
    }

    // Refined Ceramic Ribbed Pot + Variegated Snake Plant (Natural Sword Leaves!)
    const snakePotGeo = new THREE.LatheGeometry([
        new THREE.Vector2(0, 0), new THREE.Vector2(0.24, 0), new THREE.Vector2(0.28, 0.14),
        new THREE.Vector2(0.32, 0.44), new THREE.Vector2(0.30, 0.48), new THREE.Vector2(0.26, 0.46),
    ], 28);
    const snakePot = new THREE.Mesh(snakePotGeo, matCeramic);
    snakePot.position.set(-0.12, 1.56, 0.04); snakePot.castShadow = true; snakePot.receiveShadow = true;
    leftShelf.add(snakePot);
    const snakeSoil = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.04, 22), physMat(0x3A2A24, 0.95, 0, 0));
    snakeSoil.position.set(-0.12, 1.98, 0.04); leftShelf.add(snakeSoil);

    const plantLeaves = [];
    // 9 Sculpted Thick 3D Curved & Twisted Sansevieria Blades (Natural Rosette!)
    [
        { r: 0.03, a: 0.2,  h: 0.92, w: 0.145, tw:  0.32, ar: 0.035, tilt: 0.05 },
        { r: 0.05, a: 2.3,  h: 0.86, w: 0.140, tw: -0.28, ar: 0.045, tilt: 0.08 },
        { r: 0.06, a: 4.4,  h: 0.80, w: 0.135, tw:  0.24, ar: 0.050, tilt: 0.09 },
        { r: 0.10, a: 0.9,  h: 0.72, w: 0.132, tw: -0.35, ar: 0.065, tilt: 0.15 },
        { r: 0.11, a: 1.8,  h: 0.68, w: 0.128, tw:  0.30, ar: 0.060, tilt: 0.17 },
        { r: 0.12, a: 3.1,  h: 0.64, w: 0.125, tw: -0.26, ar: 0.070, tilt: 0.18 },
        { r: 0.12, a: 4.0,  h: 0.62, w: 0.122, tw:  0.34, ar: 0.068, tilt: 0.19 },
        { r: 0.13, a: 5.2,  h: 0.56, w: 0.118, tw: -0.22, ar: 0.075, tilt: 0.22 },
        { r: 0.13, a: 5.9,  h: 0.52, w: 0.115, tw:  0.28, ar: 0.072, tilt: 0.21 },
    ].forEach(b => {
        const blade = new THREE.Mesh(buildSnakeBladeGeo(b.h, b.w, b.tw, b.ar), matSnakeLeaf);
        blade.position.set(-0.12 + Math.cos(b.a) * b.r, 1.96, 0.04 + Math.sin(b.a) * b.r);
        blade.rotation.set(Math.sin(b.a) * b.tilt, b.a, -Math.cos(b.a) * b.tilt);
        blade.castShadow = true; blade.receiveShadow = true;
        leftShelf.add(blade);
        plantLeaves.push({ mesh: blade, baseRz: blade.rotation.z });
    });

    // Refined Blender-Grade Studio Over-Ear Headphones on a Sleek Oak & Brushed-Brass Desktop Stand!
    const hpGroup = new THREE.Group();
    hpGroup.position.set(-3.26, 0.22, 0.72);
    hpGroup.rotation.y = 0.56;
    leftZone.add(hpGroup);
    addContactAO(room, -3.26, 0.225, 0.72, 0.62, 0.62, 0.56);

    const matHpShell   = physMat(0xF3EDE3, 0.24, 0.14, 0.55, 0.18, 0.004);
    const matHpCushion = physMat(0x362E35, 0.68, 0.02, 0.08, 0.55, 0.012);
    const matHpDriver  = physMat(0x201B22, 0.85, 0.0,  0.0,  0.65, 0.015);
    const matHpChrome  = new THREE.MeshStandardMaterial({ color: 0xD8BC82, roughness: 0.22, metalness: 0.88 });
    const matStandOak  = physMat(0xD8B48A, 0.42, 0.02, 0.25, 0.35, 0.008);

    // Minimalist Turned Warm-Oak Base + Slim Brushed-Brass Stem + Curved Leather Saddle Rest
    const hpBase = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.175, 0.036, 32), matStandOak);
    hpBase.position.y = 0.018; hpBase.castShadow = true; hpBase.receiveShadow = true; hpGroup.add(hpBase);
    const hpCollar = new THREE.Mesh(new THREE.CylinderGeometry(0.024, 0.032, 0.035, 16), matHpChrome);
    hpCollar.position.y = 0.052; hpGroup.add(hpCollar);
    const hpStem = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, 0.62, 16), matHpChrome);
    hpStem.position.y = 0.36; hpStem.castShadow = true; hpGroup.add(hpStem);
    const hpSaddle = new THREE.Mesh(new THREE.CylinderGeometry(0.052, 0.052, 0.10, 20, 1, false, 0, Math.PI), matStandOak);
    hpSaddle.rotation.z = Math.PI / 2; hpSaddle.rotation.y = Math.PI / 2;
    hpSaddle.position.set(0, 0.655, 0); hpGroup.add(hpSaddle);

    // Headphones hanging cleanly upright on the stand saddle (full product-render silhouette!)
    const hpTilt = new THREE.Group();
    hpTilt.position.set(0, 0.38, 0);
    hpGroup.add(hpTilt);

    // Sculpted Ergonomic Headband (Brushed Brass Core + Plush Padded Leatherette Top Arch!)
    const hpCoreBand = new THREE.Mesh(new THREE.TorusGeometry(0.255, 0.016, 14, 42, Math.PI), matHpChrome);
    hpCoreBand.position.y = 0.045; hpCoreBand.castShadow = true; hpTilt.add(hpCoreBand);

    const hpPadBand = new THREE.Mesh(new THREE.TorusGeometry(0.258, 0.034, 16, 36, Math.PI * 0.66), matHpCushion);
    hpPadBand.position.y = 0.045; hpPadBand.rotation.z = Math.PI * 0.17; hpPadBand.castShadow = true; hpTilt.add(hpPadBand);

    // Sculpted Domed Over-Ear Cups (LatheGeometry shells + Brass Yoke Forks + Plush Cushions + Volume Crown!)
    const cupPts = [
        new THREE.Vector2(0.0,   0.00),
        new THREE.Vector2(0.085, 0.004),
        new THREE.Vector2(0.132, 0.024),
        new THREE.Vector2(0.146, 0.062),
        new THREE.Vector2(0.142, 0.088),
        new THREE.Vector2(0.0,   0.088),
    ];
    const hpCupGeo = new THREE.LatheGeometry(cupPts, 30);

    [-1, 1].forEach(side => {
        const cupG = new THREE.Group();
        cupG.position.set(side * 0.222, -0.045, 0.0);
        cupG.rotation.z = side * 0.16; // Natural ergonomic clamp angle
        hpTilt.add(cupG);

        // Telescoping Brass Stem + Hinged Yoke Fork
        const stem = new THREE.Mesh(new THREE.CylinderGeometry(0.012, 0.012, 0.11, 12), matHpChrome);
        stem.position.set(side * 0.030, 0.095, 0); stem.castShadow = true; cupG.add(stem);
        const yoke = new THREE.Mesh(new THREE.TorusGeometry(0.092, 0.010, 10, 22, Math.PI), matHpChrome);
        yoke.rotation.y = Math.PI / 2; yoke.position.set(side * 0.042, 0.015, 0); cupG.add(yoke);

        // Smooth Domed Cream Aluminum Outer Shell
        const shell = new THREE.Mesh(hpCupGeo, matHpShell);
        shell.rotation.z = side * Math.PI / 2;
        shell.scale.set(1.12, 1.0, 0.92);
        shell.position.x = side * 0.066;
        shell.castShadow = true; shell.receiveShadow = true;
        cupG.add(shell);

        // Brushed Brass Accent Trim Ring on outer earcup
        const trimRing = new THREE.Mesh(new THREE.TorusGeometry(0.096, 0.0075, 10, 28), matHpChrome);
        trimRing.rotation.y = Math.PI / 2;
        trimRing.scale.set(0.92, 1.12, 1.0);
        trimRing.position.x = side * 0.064;
        cupG.add(trimRing);

        // Plump Memory-Foam Leatherette Ear Cushion + Recessed Dark Acoustic Driver
        const cushion = new THREE.Mesh(new THREE.TorusGeometry(0.108, 0.042, 18, 32), matHpCushion);
        cushion.rotation.y = Math.PI / 2;
        cushion.scale.set(0.92, 1.12, 1.0);
        cushion.position.x = -side * 0.022;
        cushion.castShadow = true;
        cupG.add(cushion);

        const driver = new THREE.Mesh(new THREE.CircleGeometry(0.102, 24), matHpDriver);
        driver.rotation.y = -side * Math.PI / 2;
        driver.scale.set(0.92, 1.12, 1.0);
        driver.position.x = -side * 0.016;
        cupG.add(driver);

        // Tactile Brass Volume Crown on Right Cup
        if (side === 1) {
            const crown = new THREE.Mesh(new THREE.CylinderGeometry(0.017, 0.017, 0.018, 14), matHpChrome);
            crown.position.set(0.045, 0.072, -0.090); crown.rotation.x = Math.PI / 2;
            cupG.add(crown);
        }
    });

    // ── MECHANICALLY CONNECTED BLENDER ARCHITECT DESK LAMP (Anglepoise / Luxo Style — ZERO FLOATING PARTS!) ──
    const lampGroup = new THREE.Group();
    lampGroup.position.set(-2.54, 0.22, 0.14);
    room.add(lampGroup);
    addContactAO(room, -2.54, 0.225, 0.14, 0.94, 0.94, 0.64);

    // Exact point-to-point rod helper so every joint connects with 0mm gap!
    function addLampRod(parent, pA, pB, radius, mat) {
        const dir = new THREE.Vector3().subVectors(pB, pA);
        const len = dir.length();
        const rod = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, len, 14), mat);
        rod.position.copy(pA).addScaledVector(dir, 0.5);
        rod.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), dir.normalize());
        rod.castShadow = true; rod.receiveShadow = true;
        parent.add(rod);
        return rod;
    }

    // 1. Sculpted Weighted Dome Base (LatheGeometry) + Tactile Power Rocker Switch + Swivel Fork
    const baseGeo = new THREE.LatheGeometry([
        new THREE.Vector2(0.0,  0.0),
        new THREE.Vector2(0.37, 0.0),
        new THREE.Vector2(0.365, 0.025),
        new THREE.Vector2(0.30, 0.068),
        new THREE.Vector2(0.14, 0.102),
        new THREE.Vector2(0.065, 0.115),
        new THREE.Vector2(0.0,  0.115),
    ], 36);
    const lBase = new THREE.Mesh(baseGeo, matLampMetal);
    lBase.castShadow = true; lBase.receiveShadow = true;
    lampGroup.add(lBase);

    // Tiny Brass Rocker Power Switch on front of lamp base
    const swHousing = new THREE.Mesh(new THREE.BoxGeometry(0.065, 0.024, 0.045), matInk);
    swHousing.position.set(0.16, 0.068, 0.14); swHousing.rotation.set(0.28, 0.5, 0); lampGroup.add(swHousing);
    const swBtn = new THREE.Mesh(new THREE.BoxGeometry(0.042, 0.026, 0.028), matCoral);
    swBtn.position.set(0.16, 0.078, 0.14); swBtn.rotation.set(0.28, 0.5, 0.18); lampGroup.add(swBtn);

    // Kinematic Joint Positions (Exact connected skeleton!)
    const P0 = new THREE.Vector3(0.0,   0.15,  0.0);    // Base swivel pivot
    const P1 = new THREE.Vector3(-0.36, 1.16, -0.04);   // Elbow pivot
    const P2 = new THREE.Vector3(0.36,  1.96,  0.04);   // Head swivel pivot (directly attached to shade neck!)

    // Base Swivel Stem + Brass Bolt at P0
    const stemCollar = new THREE.Mesh(new THREE.CylinderGeometry(0.052, 0.062, 0.09, 20), matBrass);
    stemCollar.position.set(0, 0.13, 0); lampGroup.add(stemCollar);
    const p0Bolt = new THREE.Mesh(new THREE.CylinderGeometry(0.026, 0.026, 0.11, 16), matBrass);
    p0Bolt.rotation.x = Math.PI / 2; p0Bolt.position.copy(P0); lampGroup.add(p0Bolt);

    // 2. Dual Parallel Lower Arms (P0 -> P1) + Sleek Machined Brass Tension Collar (clean, zero messy wire!)
    [-0.034, 0.034].forEach(oz => {
        const a = P0.clone().add(new THREE.Vector3(0, 0, oz));
        const b = P1.clone().add(new THREE.Vector3(0, 0, oz));
        addLampRod(lampGroup, a, b, 0.015, matLampMetal);
    });
    // Clean Cross-Brace Spacer Clip between parallel rods
    const bracePos = new THREE.Vector3().lerpVectors(P0, P1, 0.48);
    const brace = new THREE.Mesh(new THREE.BoxGeometry(0.042, 0.042, 0.082), matBrass);
    brace.position.copy(bracePos); brace.rotation.z = 0.34; lampGroup.add(brace);

    // 3. Precision Elbow Pivot Assembly at P1 (Twin Bracket Plates + Brass Axle + Knurled Thumbscrew!)
    [-0.042, 0.042].forEach(oz => {
        const plate = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.048, 0.014, 20), matLampMetal);
        plate.rotation.x = Math.PI / 2; plate.position.set(P1.x, P1.y, P1.z + oz);
        lampGroup.add(plate);
    });
    const elbowAxle = new THREE.Mesh(new THREE.CylinderGeometry(0.024, 0.024, 0.12, 18), matBrass);
    elbowAxle.rotation.x = Math.PI / 2; elbowAxle.position.copy(P1); lampGroup.add(elbowAxle);
    const elbowKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.036, 0.028, 18), matBrass);
    elbowKnob.rotation.x = Math.PI / 2; elbowKnob.position.set(P1.x, P1.y, P1.z + 0.068); lampGroup.add(elbowKnob);

    // 4. Upper Arm (P1 -> P2) + Neat Tucked Fabric Lamp Cord hugging the arm cleanly!
    addLampRod(lampGroup, P1, P2, 0.017, matLampMetal);
    {
        const cordCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-0.04, 0.12, -0.05),
            new THREE.Vector3(-0.22, 0.65, -0.06),
            new THREE.Vector3(P1.x - 0.06, P1.y + 0.02, -0.06),
            new THREE.Vector3(-0.02, 1.58, -0.02),
            new THREE.Vector3(P2.x - 0.03, P2.y - 0.02, P2.z),
        ]);
        const cord = new THREE.Mesh(new THREE.TubeGeometry(cordCurve, 32, 0.007, 8, false), matInk);
        lampGroup.add(cord);
    }

    // 5. Head Swivel Joint + Double-Walled Bell Shade + Socket + Pear Bulb + Aligned Light Cone (All in One Group at P2!)
    const headPivot = new THREE.Group();
    headPivot.position.copy(P2);
    headPivot.rotation.z = 0.56; // Points gracefully down-right toward the desk, headphones & mascot!
    lampGroup.add(headPivot);

    // Brass Head Swivel Joint + Thumbscrew bolted directly to P2
    const headJoint = new THREE.Mesh(new THREE.CylinderGeometry(0.030, 0.030, 0.095, 18), matBrass);
    headJoint.rotation.x = Math.PI / 2; headPivot.add(headJoint);

    // Neck Connector Cylinder connecting Joint directly into Shade Crown Cap
    const neckJoin = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, 0.10, 14), matBrass);
    neckJoin.position.set(0, -0.05, 0); headPivot.add(neckJoin);

    // Sculpted Architect Bell Shade (Outer Powder-Coated Metal + Thick Rolled Rim + Inner Warm White Enamel!)
    const shadeProfile = [
        new THREE.Vector2(0.0,   0.0),    // Top center of crown cap (meets neckJoin!)
        new THREE.Vector2(0.082, 0.0),    // Crown top flat
        new THREE.Vector2(0.095, -0.025), // Crown shoulder bevel
        new THREE.Vector2(0.102, -0.13),  // Vented neck barrel
        new THREE.Vector2(0.145, -0.18),  // Smooth bell transition curve
        new THREE.Vector2(0.255, -0.29),  // Mid cone flare
        new THREE.Vector2(0.355, -0.43),  // Outer lip
        new THREE.Vector2(0.362, -0.445), // Thick rolled rim outer
        new THREE.Vector2(0.344, -0.452), // Thick rolled rim bottom
        new THREE.Vector2(0.335, -0.435), // Thick rolled rim inner return
    ];
    // Reverse profiles so LatheGeometry normals face OUTWARD on outer shell & INWARD on inner enamel lining!
    const lShadeOuter = new THREE.Mesh(new THREE.LatheGeometry(shadeProfile.slice().reverse(), 40), matLampMetal);
    lShadeOuter.position.set(0, -0.08, 0);
    lShadeOuter.castShadow = true; lShadeOuter.receiveShadow = true;
    headPivot.add(lShadeOuter);

    // Glossy Warm-White Enamel Inner Reflector Lining
    const innerProfile = [
        new THREE.Vector2(0.092, -0.13),
        new THREE.Vector2(0.138, -0.18),
        new THREE.Vector2(0.246, -0.29),
        new THREE.Vector2(0.336, -0.432),
    ];
    const lShadeInner = new THREE.Mesh(new THREE.LatheGeometry(innerProfile.slice().reverse(), 36), matEnamelIn);
    lShadeInner.position.set(0, -0.08, 0);
    headPivot.add(lShadeInner);

    // Brass Crown Accent Ring around top ventilation collar
    const crownRing = new THREE.Mesh(new THREE.TorusGeometry(0.102, 0.010, 10, 32), matBrass);
    crownRing.rotation.x = Math.PI / 2; crownRing.position.set(0, -0.18, 0);
    headPivot.add(crownRing);

    // Porcelain Bulb Socket + Sculpted Pear-Shaped Warm Frosted LED Bulb (screwed directly inside the shade!)
    const socket = new THREE.Mesh(new THREE.CylinderGeometry(0.054, 0.054, 0.09, 18), matCeramic);
    socket.position.set(0, -0.24, 0); headPivot.add(socket);

    const bulbGeo = new THREE.LatheGeometry([
        new THREE.Vector2(0.0,   -0.24),
        new THREE.Vector2(0.068, -0.22),
        new THREE.Vector2(0.095, -0.17),
        new THREE.Vector2(0.092, -0.12),
        new THREE.Vector2(0.052, -0.05),
        new THREE.Vector2(0.045,  0.0),
        new THREE.Vector2(0.0,    0.0),
    ], 24);
    const lBulb = new THREE.Mesh(bulbGeo, matLampBulb);
    lBulb.position.set(0, -0.27, 0);
    headPivot.add(lBulb);

    // ── TRUE SOFT VOLUMETRIC LAMP BEAM (GLSL Fresnel Edge Fade + Vertical Falloff + Additive Glow — ZERO HARD EDGES!) ──
    const coneMat = new THREE.ShaderMaterial({
        uniforms: {
            uColor:   { value: new THREE.Color(0xFFD896) },
            uOpacity: { value: 0.08 },
        },
        vertexShader: `
            varying vec2 vUv;
            varying vec3 vNormalView;
            varying vec3 vViewPos;
            void main() {
                vUv = uv;
                vec4 mvPos = modelViewMatrix * vec4(position, 1.0);
                vViewPos = -mvPos.xyz;
                vNormalView = normalize(normalMatrix * normal);
                gl_Position = projectionMatrix * mvPos;
            }
        `,
        fragmentShader: `
            uniform vec3 uColor;
            uniform float uOpacity;
            varying vec2 vUv;
            varying vec3 vNormalView;
            varying vec3 vViewPos;
            void main() {
                // Soft vertical falloff: warm near shade rim (y=1), dissolves completely to 0 before bottom (y=0)
                float vFade = smoothstep(0.0, 0.78, vUv.y) * smoothstep(1.0, 0.90, vUv.y);
                // Soft Fresnel edge fade: center of cone glows, outer left/right edges feather smoothly to 0
                float edge = pow(abs(dot(normalize(vNormalView), normalize(vViewPos))), 2.1);
                float alpha = vFade * edge * uOpacity;
                gl_FragColor = vec4(uColor, alpha);
            }
        `,
        transparent: true,
        depthWrite: false,
        side: THREE.DoubleSide,
        blending: THREE.AdditiveBlending,
    });
    const lCone = new THREE.Mesh(new THREE.CylinderGeometry(0.30, 1.18, 2.05, 40, 1, true), coneMat);
    lCone.position.set(0, -1.50, 0);
    lCone.userData.ignoreRaycast = true;
    headPivot.add(lCone);

    // Tag only physical lamp meshes (NOT the air/light cone!)
    lampGroup.traverse(child => {
        if (child.isMesh && !child.userData.ignoreRaycast) {
            child.userData.interactiveKey = 'lamp';
            child.userData.interactiveLabel = 'Click: Toggle Day / Cozy Night Studio';
            interactiveMeshes.push(child);
        }
    });
    tagInteractive(leftZone,  'left', 'Click: Inspect Left Desk & Shelf');

    // ═══════════════════════════════════════════════════════════════
    // 5. RIGHT DESK ZONE: SHELF + ROSETTE SUCCULENTS + SPEAKER + REAL PENCILS + COFFEE MUG
    // ═══════════════════════════════════════════════════════════════
    const rightZone = new THREE.Group();
    room.add(rightZone);

    const rightShelf = buildStudioShelf(1.80, 1.32, 0.88, 0.64);
    rightShelf.position.set(2.68, 0.22, -0.78);
    rightZone.add(rightShelf);
    addContactAO(room, 2.68, 0.225, -0.78, 2.12, 1.16, 0.62);

    // ── SCULPTED HARDCOVER DESIGN BOOKS (Woven Buckram Cloth Covers + High-DPI Foil Spines + Fine Layered Pages + Sticky Tabs & Ribbon!) ──
    {
        const maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy());
        function makeBookPagesTex() {
            const c = document.createElement('canvas'); c.width = 512; c.height = 256;
            const ctx = c.getContext('2d');
            // Warm ivory archival paper block with top/bottom hardcover overhang shading
            const bg = ctx.createLinearGradient(0, 0, 0, 256);
            bg.addColorStop(0.00, '#DDD2BF');
            bg.addColorStop(0.08, '#F6EFE2');
            bg.addColorStop(0.92, '#F4ECDD');
            bg.addColorStop(1.00, '#D8CCB8');
            ctx.fillStyle = bg; ctx.fillRect(0, 0, 512, 256);
            // Fine realistic layered page striations
            for (let y = 0; y < 256; y += 3) {
                const shade = (y % 9 === 0) ? 0.28 : (y % 6 === 0 ? 0.16 : 0.08);
                ctx.fillStyle = `rgba(116, 96, 72, ${shade})`;
                ctx.fillRect(0, y, 512, 1.2);
                ctx.fillStyle = 'rgba(255, 253, 248, 0.34)';
                ctx.fillRect(0, y + 1.2, 512, 1.0);
            }
            const t = new THREE.CanvasTexture(c);
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = maxAniso;
            return t;
        }
        function makeBookCoverTex(baseHex, patternType) {
            const c = document.createElement('canvas'); c.width = 512; c.height = 512;
            const ctx = c.getContext('2d');
            ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 512, 512);
            // Authentic woven buckram/linen bookcloth texture (fine cross-threads)
            ctx.fillStyle = 'rgba(255,255,255,0.055)';
            for (let y = 0; y < 512; y += 3) ctx.fillRect(0, y, 512, 1);
            ctx.fillStyle = 'rgba(18,14,32,0.05)';
            for (let x = 0; x < 512; x += 3) ctx.fillRect(x, 0, 1, 512);
            // Subtle tactile fiber speckle
            for (let i = 0; i < 2200; i++) {
                ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.05)' : 'rgba(20,16,38,0.045)';
                ctx.fillRect(Math.random() * 512, Math.random() * 512, 2, 2);
            }
            // Refined blind-debossed editorial cover border + subtle pattern
            ctx.strokeStyle = 'rgba(255,250,240,0.28)'; ctx.lineWidth = 3;
            ctx.strokeRect(26, 26, 460, 460);
            if (patternType === 'dots') {
                ctx.fillStyle = 'rgba(255,255,255,0.16)';
                for (let y = 48; y < 470; y += 32) {
                    for (let x = 48; x < 470; x += 32) {
                        ctx.beginPath(); ctx.arc(x + ((y / 32) % 2 ? 16 : 0), y, 3.2, 0, Math.PI * 2); ctx.fill();
                    }
                }
            } else if (patternType === 'stripes') {
                ctx.fillStyle = 'rgba(255,255,255,0.12)';
                for (let y = 42; y < 470; y += 22) ctx.fillRect(36, y, 440, 3);
            } else if (patternType === 'grid') {
                ctx.strokeStyle = 'rgba(255,255,255,0.12)'; ctx.lineWidth = 1.5;
                for (let p = 48; p < 470; p += 32) {
                    ctx.beginPath(); ctx.moveTo(p, 36); ctx.lineTo(p, 476); ctx.stroke();
                    ctx.beginPath(); ctx.moveTo(36, p); ctx.lineTo(476, p); ctx.stroke();
                }
            }
            const t = new THREE.CanvasTexture(c);
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = maxAniso;
            return t;
        }
        function makeBookSpineTex(baseHex, label, foilHex = '#FFF5DF') {
            const c = document.createElement('canvas'); c.width = 1024; c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 1024, 256);
            // Woven linen cloth grain on spine
            ctx.fillStyle = 'rgba(255,255,255,0.06)';
            for (let y = 0; y < 256; y += 4) ctx.fillRect(0, y, 1024, 1);
            ctx.fillStyle = 'rgba(18,14,32,0.06)';
            for (let x = 0; x < 1024; x += 4) ctx.fillRect(x, 0, 1, 256);
            // Subtle cylindrical depth shading across spine height
            const sg = ctx.createLinearGradient(0, 0, 0, 256);
            sg.addColorStop(0.0, 'rgba(18,14,32,0.22)');
            sg.addColorStop(0.22, 'rgba(255,255,255,0.08)');
            sg.addColorStop(0.50, 'rgba(255,255,255,0.02)');
            sg.addColorStop(0.78, 'rgba(18,14,32,0.06)');
            sg.addColorStop(1.0, 'rgba(18,14,32,0.26)');
            ctx.fillStyle = sg; ctx.fillRect(0, 0, 1024, 256);
            // Gold/ivory foil-stamped double bands at head & tail
            ctx.fillStyle = foilHex;
            ctx.globalAlpha = 0.72;
            ctx.fillRect(72, 0, 14, 256); ctx.fillRect(98, 0, 5, 256);
            ctx.fillRect(938, 0, 14, 256); ctx.fillRect(921, 0, 5, 256);
            ctx.globalAlpha = 1.0;
            // Small publisher colophon diamond emblem
            ctx.save(); ctx.translate(152, 128); ctx.rotate(Math.PI / 4);
            ctx.fillStyle = foilHex; ctx.fillRect(-10, -10, 20, 20);
            ctx.restore();
            // Crisp un-stretched foil-stamped title
            ctx.fillStyle = foilHex;
            ctx.font = '800 54px "Syne", sans-serif';
            ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
            ctx.fillText(label, 520, 132);
            const t = new THREE.CanvasTexture(c);
            t.colorSpace = THREE.SRGBColorSpace;
            t.anisotropy = maxAniso;
            t.center.set(0.5, 0.5); t.rotation = -Math.PI / 2;
            return t;
        }

        const bookPageTex  = makeBookPagesTex();
        const matBookPages = new THREE.MeshStandardMaterial({
            map: bookPageTex, bumpMap: bookPageTex, bumpScale: 0.018, roughness: 0.86, metalness: 0.0,
        });
        const matHeadband = new THREE.MeshStandardMaterial({ color: 0xFFF3D6, roughness: 0.75 });

        function buildDetailedBook(w, h, d, baseHex, pattern, spineLabel, showPagesFront = false) {
            const bg = new THREE.Group();
            const covTex = makeBookCoverTex(baseHex, pattern);
            const covMat = new THREE.MeshPhysicalMaterial({
                map: covTex, bumpMap: grainBump, bumpScale: 0.016, roughness: 0.62, metalness: 0.02, clearcoat: 0.12,
            });
            const spineMat = new THREE.MeshPhysicalMaterial({
                map: makeBookSpineTex(baseHex, spineLabel), bumpMap: grainBump, bumpScale: 0.014, roughness: 0.54, clearcoat: 0.16,
            });

            const boardT = 0.018;
            const pageH  = h - boardT * 2;
            // Bottom & Top Overhanging Hardcover Boards
            const botCov = roundedBox(w, boardT, d, 0.016, covMat, 0.004);
            botCov.position.y = 0; bg.add(botCov);
            const topCov = roundedBox(w, boardT, d, 0.016, covMat, 0.004);
            topCov.position.y = h - boardT; bg.add(topCov);

            // Recessed Lined Ivory Page Block (slightly inset so hardcover overhangs realistically!)
            const pageBlock = new THREE.Mesh(new THREE.BoxGeometry(w - 0.04, pageH, d - 0.04), matBookPages);
            pageBlock.position.set(showPagesFront ? 0.01 : 0, h / 2, showPagesFront ? 0.01 : -0.015);
            pageBlock.castShadow = true; pageBlock.receiveShadow = true;
            bg.add(pageBlock);

            if (!showPagesFront) {
                // Rounded Hardcover Spine facing front (with crisp foil-stamped title!)
                const spineCyl = new THREE.Mesh(
                    new THREE.CylinderGeometry(h * 0.52, h * 0.52, w, 22, 1, false, 0, Math.PI),
                    spineMat
                );
                spineCyl.rotation.z = Math.PI / 2;
                spineCyl.rotation.x = Math.PI / 2;
                spineCyl.position.set(0, h / 2, d / 2 - 0.006);
                spineCyl.castShadow = true;
                bg.add(spineCyl);
            } else {
                // Spine on the left side + woven cloth headband strip at front edge of spine
                const spineL = new THREE.Mesh(
                    new THREE.CylinderGeometry(h * 0.52, h * 0.52, d, 22, 1, false, 0, Math.PI),
                    spineMat
                );
                spineL.rotation.x = Math.PI / 2;
                spineL.rotation.z = Math.PI;
                spineL.position.set(-w / 2 + 0.006, h / 2, 0);
                spineL.castShadow = true;
                bg.add(spineL);
                const hb = new THREE.Mesh(new THREE.BoxGeometry(0.014, pageH * 0.92, 0.014), matHeadband);
                hb.position.set(-w / 2 + 0.016, h / 2, d / 2 - 0.018);
                bg.add(hb);
            }
            return bg;
        }

        const bookStack = new THREE.Group();
        bookStack.position.set(0.24, 0.70, 0.04);
        rightShelf.add(bookStack);

        // Book 1 (Bottom): Buckram Teal/Emerald Book with Fine Lined Pages Facing Front + 2 Frosted Sticky Tabs
        const b1 = buildDetailedBook(0.86, 0.145, 0.56, '#228765', 'dots', 'DESIGN', true);
        b1.position.set(0, 0, 0); b1.rotation.y = 0.04;
        bookStack.add(b1);
        const tab1 = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.009, 0.08), new THREE.MeshPhysicalMaterial({ color: 0xFFE394, transparent: true, opacity: 0.88, roughness: 0.25 }));
        tab1.position.set(-0.22, 0.072, 0.285); b1.add(tab1);
        const tab2 = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.009, 0.08), new THREE.MeshPhysicalMaterial({ color: 0x9BC4FF, transparent: true, opacity: 0.88, roughness: 0.25 }));
        tab2.position.set(-0.04, 0.092, 0.285); b1.add(tab2);

        // Book 2 (Middle): Cobalt-Indigo Linen Hardcover with Gold-Foil Spine + Lined Paper Bookmark
        const b2 = buildDetailedBook(0.76, 0.125, 0.52, '#3469C4', 'stripes', 'UI CRAFT', false);
        b2.position.set(-0.02, 0.148, -0.01); b2.rotation.y = -0.05;
        bookStack.add(b2);
        const bmStrip = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.007, 0.12), matBookPages);
        bmStrip.position.set(0.41, 0.06, 0.05); bmStrip.rotation.set(0, 0.14, -0.18);
        b2.add(bmStrip);

        // Book 3 (Top): Terracotta-Coral Sketchbook with Swallowtail Silk Ribbon Bookmark
        const b3 = buildDetailedBook(0.66, 0.105, 0.48, '#D95B46', 'grid', 'STUDIO', true);
        b3.position.set(0.02, 0.275, 0.01); b3.rotation.y = 0.09;
        bookStack.add(b3);
        const ribbonShape = new THREE.Shape();
        ribbonShape.moveTo(-0.021, 0.046);
        ribbonShape.lineTo(0.021, 0.046);
        ribbonShape.lineTo(0.021, -0.046);
        ribbonShape.lineTo(0, -0.028);
        ribbonShape.lineTo(-0.021, -0.046);
        ribbonShape.closePath();
        const ribbon = new THREE.Mesh(
            new THREE.ExtrudeGeometry(ribbonShape, { depth: 0.005, bevelEnabled: false }),
            new THREE.MeshPhysicalMaterial({ color: 0xF5C84B, roughness: 0.42, sheen: 0.7, sheenColor: new THREE.Color(0xFFF3C4) })
        );
        ribbon.position.set(0.16, 0.032, 0.246); ribbon.rotation.x = -0.15;
        b3.add(ribbon);
    }

    // Pot 1 (Left of Right Shelf): Realistic Fibonacci-Spiral Echeveria Succulent with Rosy Pointed Tips!
    {
        const sx = -0.36;
        const sPot = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.19, 0.36, 28), matCeramic);
        sPot.position.set(sx, 1.50, 0.04); sPot.castShadow = true; sPot.receiveShadow = true; rightShelf.add(sPot);
        const sSoil = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.03, 22), physMat(0x362620, 0.95, 0, 0));
        sSoil.position.set(sx, 1.67, 0.04); rightShelf.add(sSoil);

        const echevGroup = new THREE.Group();
        echevGroup.position.set(sx, 1.67, 0.04);
        rightShelf.add(echevGroup);

        const goldenAngle = 2.39996; // 137.5 degrees — true botanical phyllotaxis!
        const leafCount = 24;
        for (let j = 0; j < leafCount; j++) {
            const frac = j / (leafCount - 1); // 0 = inner bud, 1 = outer rosette
            const angle = j * goldenAngle;
            const len = 0.13 + frac * 0.18;
            const wid = 0.075 + frac * 0.085;
            const tilt = 0.22 + frac * 1.02; // Tight upright center -> gracefully splayed outer petals
            const rad = frac * 0.065;

            const pivot = new THREE.Group();
            pivot.rotation.y = angle;
            pivot.position.set(Math.cos(angle) * rad, 0.015 * (1 - frac), Math.sin(angle) * rad);
            const leaf = new THREE.Mesh(buildEcheveriaLeafGeo(len, wid), matEchevLeaf);
            leaf.rotation.x = tilt;
            leaf.castShadow = true; leaf.receiveShadow = true;
            pivot.add(leaf);
            echevGroup.add(pivot);
        }
    }

    // Pot 2 (Right of Right Shelf): Realistic Sculpted Heart-Leaf Pothos with Arched Stems & Veined Leaves!
    {
        const sx = 0.36;
        const pPot = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.19, 0.36, 28), matCeramic);
        pPot.position.set(sx, 1.50, 0.04); pPot.castShadow = true; pPot.receiveShadow = true; rightShelf.add(pPot);
        const pSoil = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.03, 22), physMat(0x362620, 0.95, 0, 0));
        pSoil.position.set(sx, 1.67, 0.04); rightShelf.add(pSoil);

        const pothosG = new THREE.Group();
        pothosG.position.set(sx, 1.67, 0.04);
        rightShelf.add(pothosG);

        const leafGeoBase = buildHeartLeafGeo(0.24);
        [
            { dx: -0.18, dy: 0.32, dz:  0.14, s: 1.05, ry: -0.7, rx: 0.45 },
            { dx:  0.16, dy: 0.36, dz:  0.12, s: 1.00, ry:  0.8, rx: 0.42 },
            { dx:  0.00, dy: 0.44, dz: -0.06, s: 0.95, ry:  0.1, rx: 0.32 },
            { dx: -0.22, dy: 0.22, dz: -0.12, s: 0.88, ry: -2.2, rx: 0.55 },
            { dx:  0.22, dy: 0.24, dz: -0.10, s: 0.90, ry:  2.1, rx: 0.52 },
            { dx: -0.05, dy: 0.18, dz:  0.24, s: 1.08, ry: -0.15, rx: 0.72 },
            { dx:  0.12, dy: 0.14, dz:  0.22, s: 0.82, ry:  0.55, rx: 0.78 },
        ].forEach(st => {
            const curve = new THREE.CatmullRomCurve3([
                new THREE.Vector3(0, 0, 0),
                new THREE.Vector3(st.dx * 0.45, st.dy * 0.78, st.dz * 0.45),
                new THREE.Vector3(st.dx, st.dy, st.dz),
            ]);
            const stem = new THREE.Mesh(new THREE.TubeGeometry(curve, 12, 0.012, 8, false), matStemGreen);
            stem.castShadow = true;
            pothosG.add(stem);

            const leaf = new THREE.Mesh(leafGeoBase, matHeartLeaf);
            leaf.scale.setScalar(st.s);
            leaf.position.set(st.dx, st.dy, st.dz);
            leaf.rotation.set(st.rx, st.ry, 0);
            leaf.castShadow = true; leaf.receiveShadow = true;
            pothosG.add(leaf);
            plantLeaves.push({ mesh: leaf, baseRz: 0 });
        });
    }

    // Retro-Modern Braun / Teenage-Engineering Inspired Studio Speaker (Perforated Acoustic Mesh + Dust Cap + Volume Dial + LED!)
    const speakerGroup = new THREE.Group();
    speakerGroup.position.set(2.68, 0.30, -0.62);
    room.add(speakerGroup);

    // Matte micro-textured mustard-yellow enclosure
    const spBodyMat = new THREE.MeshPhysicalMaterial({
        color: 0xF2BE36, bumpMap: grainBump, bumpScale: 0.010, roughness: 0.42, metalness: 0.04, clearcoat: 0.16,
    });
    const spBody = roundedBox(0.52, 0.52, 0.44, 0.085, spBodyMat, 0.024);
    speakerGroup.add(spBody);

    // 4 Rubber isolation feet
    const footMat = new THREE.MeshStandardMaterial({ color: 0x22202A, roughness: 0.9 });
    [[-0.17, -0.14], [0.17, -0.14], [-0.17, 0.14], [0.17, 0.14]].forEach(([fx, fz]) => {
        const foot = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.036, 0.022, 12), footMat);
        foot.position.set(fx, -0.008, fz); speakerGroup.add(foot);
    });

    // Procedural High-DPI Woven Kevlar / Perforated Acoustic Woofer Texture
    const spC = document.createElement('canvas'); spC.width = 512; spC.height = 512;
    const spCtx = spC.getContext('2d');
    const rg = spCtx.createRadialGradient(256, 256, 28, 256, 256, 256);
    rg.addColorStop(0.00, '#181620');
    rg.addColorStop(0.24, '#2A2634');
    rg.addColorStop(0.76, '#3D384A');
    rg.addColorStop(0.92, '#1E1B26');
    rg.addColorStop(1.00, '#121018');
    spCtx.fillStyle = rg; spCtx.fillRect(0, 0, 512, 512);
    // Concentric acoustic perforation rings
    for (let rad = 58; rad <= 228; rad += 18) {
        const count = Math.round((2 * Math.PI * rad) / 14);
        for (let k = 0; k < count; k++) {
            const a = (k / count) * Math.PI * 2;
            spCtx.beginPath();
            spCtx.arc(256 + Math.cos(a) * rad, 256 + Math.sin(a) * rad, 3.6, 0, Math.PI * 2);
            spCtx.fillStyle = 'rgba(10, 9, 14, 0.72)';
            spCtx.fill();
            spCtx.beginPath();
            spCtx.arc(256 + Math.cos(a) * rad - 0.8, 256 + Math.sin(a) * rad - 0.8, 1.4, 0, Math.PI * 2);
            spCtx.fillStyle = 'rgba(255, 255, 255, 0.14)';
            spCtx.fill();
        }
    }
    const spTex = new THREE.CanvasTexture(spC);
    spTex.colorSpace = THREE.SRGBColorSpace;
    spTex.anisotropy = Math.min(8, renderer.capabilities.getMaxAnisotropy());

    // Recessed acoustic woofer cone + central sculpted metallic dust cap dome
    const spCone = new THREE.Mesh(
        new THREE.CircleGeometry(0.152, 36),
        new THREE.MeshStandardMaterial({ map: spTex, bumpMap: spTex, bumpScale: 0.015, roughness: 0.55, metalness: 0.25 })
    );
    spCone.position.set(0, 0.265, 0.226); speakerGroup.add(spCone);
    const spDustCap = new THREE.Mesh(
        new THREE.SphereGeometry(0.052, 24, 16, 0, Math.PI * 2, 0, Math.PI * 0.48),
        new THREE.MeshPhysicalMaterial({ color: 0x262330, roughness: 0.32, metalness: 0.45, clearcoat: 0.35 })
    );
    spDustCap.rotation.x = Math.PI / 2; spDustCap.position.set(0, 0.265, 0.220); speakerGroup.add(spDustCap);

    // Sculpted ceramic-white acoustic surround bezel + 4 micro hex mounting screws
    const wooferRing = new THREE.Mesh(new THREE.TorusGeometry(0.158, 0.024, 18, 36), matCeramic);
    wooferRing.position.set(0, 0.265, 0.232); speakerGroup.add(wooferRing);
    const screwGeo = new THREE.CylinderGeometry(0.011, 0.011, 0.012, 6);
    [[-0.175, 0.44], [0.175, 0.44], [-0.175, 0.09], [0.175, 0.09]].forEach(([sx, sy]) => {
        const sc = new THREE.Mesh(screwGeo, matMetal);
        sc.rotation.x = Math.PI / 2; sc.position.set(sx, sy, 0.223); speakerGroup.add(sc);
    });

    // Warm Amber Power LED Dot + Tiny Bass-Reflex Port Slot on front face
    const spLed = new THREE.Mesh(
        new THREE.SphereGeometry(0.012, 12, 12),
        new THREE.MeshStandardMaterial({ color: 0xFF9F43, emissive: 0xFF7B29, emissiveIntensity: 1.6, roughness: 0.2 })
    );
    spLed.position.set(-0.185, 0.445, 0.224); speakerGroup.add(spLed);

    // Top Control Deck: Knurled Aluminum Volume Dial + Mini Brass Power Toggle
    const spVolKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.052, 0.042, 24), matMetal);
    spVolKnob.position.set(0.12, 0.54, 0.04); spVolKnob.castShadow = true; speakerGroup.add(spVolKnob);
    const spVolCap = new THREE.Mesh(new THREE.CylinderGeometry(0.038, 0.038, 0.008, 20), footMat);
    spVolCap.position.set(0.12, 0.562, 0.04); speakerGroup.add(spVolCap);
    const spPwrToggle = new THREE.Mesh(new THREE.CylinderGeometry(0.012, 0.012, 0.034, 12), matBrass);
    spPwrToggle.position.set(-0.12, 0.535, 0.04); spPwrToggle.rotation.z = -0.25; speakerGroup.add(spPwrToggle);

    let bassPulse = 0;
    tagInteractive(speakerGroup, 'speaker', 'Click: Bass Pulse');

    // Curvy Glazed Candy-Striped Ceramic Stationery Pot + Lush Designer Tools & Washi Tape Stack!
    const cupGroup = new THREE.Group();
    cupGroup.position.set(1.94, 0.22, 0.32);
    rightZone.add(cupGroup);
    addContactAO(room, 1.94, 0.225, 0.32, 0.56, 0.56, 0.54);

    // Hand-glazed vertical coral & blush-cream ceramic stripe texture
    const potC = document.createElement('canvas'); potC.width = 512; potC.height = 256;
    const potCtx = potC.getContext('2d');
    potCtx.fillStyle = '#FFE8EC';
    potCtx.fillRect(0, 0, 512, 256);
    const stripeCount = 12;
    const sw = 512 / stripeCount;
    for (let i = 0; i < stripeCount; i += 2) {
        const sx = i * sw;
        const sg = potCtx.createLinearGradient(sx, 0, sx + sw, 0);
        sg.addColorStop(0.0, '#F5A5B4');
        sg.addColorStop(0.10, '#E34E65');
        sg.addColorStop(0.90, '#E34E65');
        sg.addColorStop(1.0, '#F5A5B4');
        potCtx.fillStyle = sg;
        potCtx.fillRect(sx, 0, sw, 256);
    }
    // Subtle organic ceramic glaze sheen & micro-speckles
    for (let i = 0; i < 650; i++) {
        potCtx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.14)' : 'rgba(130,36,52,0.06)';
        potCtx.fillRect(Math.random() * 512, Math.random() * 256, 2, 2);
    }
    const potStripeTex = new THREE.CanvasTexture(potC);
    potStripeTex.colorSpace = THREE.SRGBColorSpace;
    const matStripePot = new THREE.MeshPhysicalMaterial({
        map: potStripeTex, roughness: 0.14, metalness: 0.02,
        clearcoat: 1.0, clearcoatRoughness: 0.06,
    });
    const matPotInside = physMat(0x4A2630, 0.42, 0.0, 0.25, 0.3, 0);

    // Sculpted pinched-neck ceramic jar silhouette (LatheGeometry with real rolled lip & hollow interior!)
    const potPts = [
        new THREE.Vector2(0.0,   0.00),
        new THREE.Vector2(0.155, 0.004),
        new THREE.Vector2(0.205, 0.055), // Plump glossy belly
        new THREE.Vector2(0.214, 0.165),
        new THREE.Vector2(0.202, 0.275),
        new THREE.Vector2(0.178, 0.345), // Signature pinched neck
        new THREE.Vector2(0.198, 0.405), // Flared rolled lip
        new THREE.Vector2(0.194, 0.432),
        new THREE.Vector2(0.172, 0.434),
        new THREE.Vector2(0.162, 0.390), // Hollow interior wall going down!
        new THREE.Vector2(0.166, 0.220),
    ];
    const penCup = new THREE.Mesh(new THREE.LatheGeometry(potPts, 36), matStripePot);
    penCup.castShadow = true; penCup.receiveShadow = true;
    cupGroup.add(penCup);

    // Deep recessed ceramic interior shadow floor
    const potFloor = new THREE.Mesh(new THREE.CircleGeometry(0.165, 24), matPotInside);
    potFloor.rotation.x = -Math.PI / 2; potFloor.position.y = 0.24;
    cupGroup.add(potFloor);

    const matClipChrome = new THREE.MeshStandardMaterial({ color: 0xECEEF4, roughness: 0.18, metalness: 0.90 });
    const matEraserPink = physMat(0xF698AA, 0.65, 0.0, 0.05, 0.4, 0);
    const matSageTool   = physMat(0x88CFA8, 0.24, 0.04, 0.65, 0.16, 0);
    const matOrangeTool = physMat(0xFA864A, 0.22, 0.04, 0.72, 0.14, 0);
    const matBerryTool  = physMat(0xDF5286, 0.22, 0.04, 0.72, 0.14, 0);
    const matMintTool   = physMat(0x74D6C2, 0.22, 0.04, 0.72, 0.14, 0);

    // 1. Chubby Pastel Brush Markers / Highlighters (3 varied heights & angles)
    [
        { x: -0.082, z:  0.025, rz:  0.22, rx:  0.10, h: 0.56, mat: matOrangeTool },
        { x:  0.072, z: -0.045, rz: -0.19, rx: -0.12, h: 0.58, mat: matSageTool },
        { x: -0.015, z: -0.072, rz:  0.08, rx: -0.20, h: 0.54, mat: matYellow },
    ].forEach(mk => {
        const g = new THREE.Group();
        g.position.set(mk.x, 0.25, mk.z); g.rotation.set(mk.rx, 0, mk.rz);
        const body = new THREE.Mesh(new THREE.CylinderGeometry(0.026, 0.025, mk.h * 0.68, 14), mk.mat);
        body.position.y = mk.h * 0.34; body.castShadow = true; g.add(body);
        const cap = new THREE.Mesh(new THREE.CylinderGeometry(0.027, 0.027, mk.h * 0.26, 14), mk.mat);
        cap.position.y = mk.h * 0.78; cap.castShadow = true; g.add(cap);
        const dome = new THREE.Mesh(new THREE.SphereGeometry(0.027, 12, 10), mk.mat);
        dome.scale.y = 0.65; dome.position.y = mk.h * 0.91; g.add(dome);
        const ring = new THREE.Mesh(new THREE.CylinderGeometry(0.028, 0.028, 0.014, 14), matClipChrome);
        ring.position.y = mk.h * 0.66; g.add(ring);
        const clip = new THREE.Mesh(new THREE.BoxGeometry(0.008, 0.11, 0.012), matClipChrome);
        clip.position.set(0.030, mk.h * 0.80, 0); g.add(clip);
        cupGroup.add(g);
    });

    // 2. Sleek Click Gel Pens (3 pastel barrels with metallic clickers & clips)
    [
        { x:  0.085, z:  0.035, rz: -0.25, rx:  0.14, h: 0.55, mat: matLavender },
        { x: -0.055, z:  0.072, rz:  0.16, rx:  0.22, h: 0.50, mat: matSky },
        { x:  0.025, z:  0.070, rz: -0.09, rx:  0.18, h: 0.52, mat: matBerryTool },
    ].forEach(gp => {
        const g = new THREE.Group();
        g.position.set(gp.x, 0.25, gp.z); g.rotation.set(gp.rx, 0, gp.rz);
        const barrel = new THREE.Mesh(new THREE.CylinderGeometry(0.017, 0.016, gp.h, 12), gp.mat);
        barrel.position.y = gp.h * 0.5; barrel.castShadow = true; g.add(barrel);
        const clicker = new THREE.Mesh(new THREE.CylinderGeometry(0.010, 0.012, 0.042, 10), matClipChrome);
        clicker.position.y = gp.h + 0.018; g.add(clicker);
        const clip = new THREE.Mesh(new THREE.BoxGeometry(0.006, 0.095, 0.010), matClipChrome);
        clip.position.set(-0.020, gp.h - 0.06, 0); g.add(clip);
        cupGroup.add(g);
    });

    // 3. Classic Designer Pencils (1 sharpened tip up + 1 pink-eraser end up!) + Matte Black Fineliner
    [
        { x: -0.035, z: -0.018, rz:  0.12, rx: -0.06, h: 0.59, mat: matYellow,   eraserUp: false },
        { x:  0.022, z: -0.010, rz: -0.06, rx:  0.04, h: 0.53, mat: matMintTool, eraserUp: true  },
    ].forEach(pc => {
        const g = new THREE.Group();
        g.position.set(pc.x, 0.25, pc.z); g.rotation.set(pc.rx, 0, pc.rz);
        const shaft = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.016, pc.h, 6), pc.mat);
        shaft.position.y = pc.h * 0.5; shaft.castShadow = true; g.add(shaft);
        if (pc.eraserUp) {
            const ferrule = new THREE.Mesh(new THREE.CylinderGeometry(0.0175, 0.0175, 0.042, 12), matBrass);
            ferrule.position.y = pc.h + 0.016; g.add(ferrule);
            const eraser = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.016, 0.036, 12), matEraserPink);
            eraser.position.y = pc.h + 0.048; g.add(eraser);
        } else {
            const cone = new THREE.Mesh(new THREE.ConeGeometry(0.016, 0.068, 10), matWoodPen);
            cone.position.y = pc.h + 0.034; g.add(cone);
            const lead = new THREE.Mesh(new THREE.ConeGeometry(0.006, 0.022, 8), matInk);
            lead.position.y = pc.h + 0.062; g.add(lead);
        }
        cupGroup.add(g);
    });

    // 4. Wooden Artist Paint Brush with Brass Ferrule & Tapered Bristles
    {
        const brG = new THREE.Group();
        brG.position.set(-0.088, 0.25, -0.045); brG.rotation.set(-0.14, 0, 0.26);
        const handle = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.011, 0.50, 12), matWoodPen);
        handle.position.y = 0.25; handle.castShadow = true; brG.add(handle);
        const ferrule = new THREE.Mesh(new THREE.CylinderGeometry(0.017, 0.016, 0.065, 12), matBrass);
        ferrule.position.y = 0.53; brG.add(ferrule);
        const bristle = new THREE.Mesh(new THREE.ConeGeometry(0.018, 0.075, 12), matInk);
        bristle.position.y = 0.595; brG.add(bristle);
        cupGroup.add(brG);
    }

    // 5. Cute Pastel Mint Craft Scissors peeking out the right rim!
    {
        const scG = new THREE.Group();
        scG.position.set(0.115, 0.36, -0.015); scG.rotation.set(0.08, 0.35, -0.34);
        [-0.032, 0.032].forEach(lx => {
            const loop = new THREE.Mesh(new THREE.TorusGeometry(0.038, 0.011, 10, 20), matSageTool);
            loop.scale.set(0.85, 1.25, 1.0);
            loop.position.set(lx, 0.15, 0); loop.castShadow = true;
            scG.add(loop);
        });
        const blade = new THREE.Mesh(new THREE.BoxGeometry(0.026, 0.16, 0.008), matClipChrome);
        blade.position.y = 0.04; scG.add(blade);
        cupGroup.add(scG);
    }

    // 6. Realistic Cylindrical Illustrated Washi Tape Rolls right next to the ceramic pot (Concentric Paper Rings + Kraft Core + Unrolled Print Strip!)
    {
        const washiG = new THREE.Group();
        washiG.position.set(-0.27, 0, 0.15);
        cupGroup.add(washiG);

        function makeHeroWashiPrint(style) {
            const c = document.createElement('canvas'); c.width = 512; c.height = 128;
            const ctx = c.getContext('2d');
            if (style === 'moon') {
                ctx.fillStyle = '#4B7BD6'; ctx.fillRect(0, 0, 512, 128);
                for (let i = 0; i < 4; i++) {
                    const cx = 64 + i * 128;
                    ctx.fillStyle = '#FFE566'; ctx.beginPath(); ctx.arc(cx, 64, 24, 0.3, Math.PI * 1.85); ctx.fill();
                    ctx.fillStyle = '#4B7BD6'; ctx.beginPath(); ctx.arc(cx + 10, 57, 20, 0, Math.PI * 2); ctx.fill();
                    ctx.fillStyle = '#FFF7D1'; ctx.beginPath(); ctx.arc(cx + 34, 38, 6, 0, Math.PI * 2); ctx.fill();
                }
            } else if (style === 'gingham') {
                ctx.fillStyle = '#FFF5DF'; ctx.fillRect(0, 0, 512, 128);
                ctx.fillStyle = 'rgba(255, 196, 92, 0.52)';
                for (let x = 0; x < 512; x += 24) ctx.fillRect(x, 0, 12, 128);
                for (let y = 0; y < 128; y += 24) ctx.fillRect(0, y, 512, 12);
                for (let i = 0; i < 4; i++) {
                    const cx = 64 + i * 128;
                    ctx.fillStyle = '#FF6B5B';
                    for (let p = 0; p < 5; p++) {
                        const a = (p * Math.PI * 2) / 5;
                        ctx.beginPath(); ctx.arc(cx + Math.cos(a) * 12, 64 + Math.sin(a) * 12, 9, 0, Math.PI * 2); ctx.fill();
                    }
                    ctx.fillStyle = '#FFE566'; ctx.beginPath(); ctx.arc(cx, 64, 8, 0, Math.PI * 2); ctx.fill();
                }
            } else {
                ctx.fillStyle = '#FFC6A8'; ctx.fillRect(0, 0, 512, 128);
                for (let i = 0; i < 4; i++) {
                    const cx = 64 + i * 128;
                    ctx.fillStyle = '#FFF9F2'; ctx.beginPath(); ctx.arc(cx, 64, 30, 0, Math.PI * 2); ctx.fill();
                    ctx.strokeStyle = '#2E67C8'; ctx.lineWidth = 4; ctx.stroke();
                    ctx.fillStyle = '#2E67C8';
                    ctx.beginPath(); ctx.arc(cx - 9, 58, 3.5, 0, Math.PI * 2); ctx.fill();
                    ctx.beginPath(); ctx.arc(cx + 9, 58, 3.5, 0, Math.PI * 2); ctx.fill();
                    ctx.beginPath(); ctx.arc(cx, 65, 12, 0.2, Math.PI - 0.2); ctx.stroke();
                }
            }
            const t = new THREE.CanvasTexture(c);
            t.colorSpace = THREE.SRGBColorSpace; t.wrapS = t.wrapT = THREE.RepeatWrapping; t.repeat.set(1.3, 1);
            return t;
        }

        function makeHeroWashiRing(tint) {
            const c = document.createElement('canvas'); c.width = 192; c.height = 192;
            const ctx = c.getContext('2d');
            ctx.fillStyle = tint; ctx.fillRect(0, 0, 192, 192);
            for (let r = 62; r <= 94; r += 2.6) {
                ctx.strokeStyle = (Math.floor(r) % 2 === 0) ? 'rgba(255,255,255,0.34)' : 'rgba(42,32,22,0.16)';
                ctx.lineWidth = 1.2; ctx.beginPath(); ctx.arc(96, 96, r, 0, Math.PI * 2); ctx.stroke();
            }
            ctx.strokeStyle = '#EFE6D5'; ctx.lineWidth = 11;
            ctx.beginPath(); ctx.arc(96, 96, 56, 0, Math.PI * 2); ctx.stroke();
            ctx.strokeStyle = 'rgba(92,72,48,0.32)'; ctx.lineWidth = 1.6;
            ctx.beginPath(); ctx.arc(96, 96, 61, 0, Math.PI * 2); ctx.stroke();
            const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace;
            return t;
        }

        function buildHeroWashi(outerR, coreR, w, style, tint, tailLen) {
            const g = new THREE.Group();
            const pTex = makeHeroWashiPrint(style);
            const rTex = makeHeroWashiRing(tint);
            const outer = new THREE.Mesh(
                new THREE.CylinderGeometry(outerR, outerR, w, 36, 1, true),
                new THREE.MeshPhysicalMaterial({ map: pTex, roughness: 0.68, clearcoat: 0.04, bumpMap: grainBump, bumpScale: 0.005 })
            );
            outer.castShadow = true; outer.receiveShadow = true; g.add(outer);
            const rGeo = new THREE.RingGeometry(coreR, outerR, 36);
            const rp = rGeo.attributes.position, ru = rGeo.attributes.uv;
            for (let i = 0; i < rp.count; i++) ru.setXY(i, (rp.getX(i) / (outerR * 2)) + 0.5, (rp.getY(i) / (outerR * 2)) + 0.5);
            const sMat = new THREE.MeshStandardMaterial({ map: rTex, roughness: 0.78, side: THREE.DoubleSide });
            const topR = new THREE.Mesh(rGeo, sMat); topR.rotation.x = -Math.PI / 2; topR.position.y = w / 2; g.add(topR);
            const botR = new THREE.Mesh(rGeo, sMat); botR.rotation.x = Math.PI / 2; botR.position.y = -w / 2; g.add(botR);
            g.add(new THREE.Mesh(
                new THREE.CylinderGeometry(coreR, coreR, w, 32, 1, true),
                new THREE.MeshStandardMaterial({ color: 0xE6DCCA, roughness: 0.86, side: THREE.BackSide })
            ));
            if (tailLen) {
                const tail = new THREE.Mesh(
                    new THREE.BoxGeometry(tailLen, w * 0.98, 0.003),
                    new THREE.MeshPhysicalMaterial({ map: pTex, roughness: 0.66 })
                );
                tail.position.set(tailLen / 2, 0, outerR - 0.002);
                tail.castShadow = true; g.add(tail);
            }
            return g;
        }

        // Stacked Flat-Sided Illustrated Washi Rolls + Standing Unrolled Tape Strip
        const hw1 = buildHeroWashi(0.088, 0.054, 0.064, 'moon', '#9AB8EC', 0);
        hw1.position.set(0, 0.032, 0); washiG.add(hw1);
        const hw2 = buildHeroWashi(0.084, 0.052, 0.060, 'gingham', '#F5DFB0', 0);
        hw2.position.set(0.012, 0.094, -0.008); hw2.rotation.y = 0.75; washiG.add(hw2);
        const hw3 = buildHeroWashi(0.078, 0.048, 0.056, 'smiles', '#F8D4BE', 0.16);
        hw3.rotation.x = Math.PI / 2; hw3.rotation.z = -0.42;
        hw3.position.set(-0.08, 0.078, 0.12); washiG.add(hw3);
    }

    // Handmade Glossy Barrel Ceramic Grid Mug with 3D Relief Charms, Blush Rim & Latte Art!
    const mugGroup = new THREE.Group();
    mugGroup.position.set(2.44, 0.22, 0.86);
    mugGroup.rotation.y = -0.18; // Gently angled so front charms & chubby handle show beautifully!
    room.add(mugGroup);
    addContactAO(room, 2.44, 0.225, 0.86, 0.60, 0.60, 0.56);

    // Hand-painted creamy pistachio-butter ceramic glaze with soft organic white grid
    const mugC = document.createElement('canvas'); mugC.width = 512; mugC.height = 256;
    const mCtx = mugC.getContext('2d');
    mCtx.fillStyle = '#E4F0B6';
    mCtx.fillRect(0, 0, 512, 256);
    mCtx.strokeStyle = 'rgba(255, 253, 246, 0.88)';
    mCtx.lineWidth = 7;
    for (let x = 22; x < 512; x += 46) {
        mCtx.beginPath(); mCtx.moveTo(x, 0); mCtx.quadraticCurveTo(x + 2, 128, x - 1, 256); mCtx.stroke();
    }
    for (let y = 44; y < 240; y += 54) {
        mCtx.beginPath(); mCtx.moveTo(0, y); mCtx.quadraticCurveTo(256, y + 3, 512, y); mCtx.stroke();
    }
    for (let i = 0; i < 450; i++) {
        mCtx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.12)' : 'rgba(130,148,74,0.06)';
        mCtx.fillRect(Math.random() * 512, Math.random() * 256, 2, 2);
    }
    const mugGridTex = new THREE.CanvasTexture(mugC);
    mugGridTex.colorSpace = THREE.SRGBColorSpace;
    const matMugGlaze = new THREE.MeshPhysicalMaterial({
        map: mugGridTex, roughness: 0.10, metalness: 0.02, clearcoat: 1.0, clearcoatRoughness: 0.04,
    });
    const matMugPinkRim = new THREE.MeshPhysicalMaterial({
        color: 0xF7B6C6, roughness: 0.12, metalness: 0.02, clearcoat: 1.0, clearcoatRoughness: 0.05,
    });
    const matCharmGlaze = (hex) => new THREE.MeshPhysicalMaterial({
        color: hex, roughness: 0.14, metalness: 0.02, clearcoat: 1.0, clearcoatRoughness: 0.05,
    });

    // Plump barrel-shaped ceramic body (LatheGeometry with smooth outward belly!)
    const mugPts = [
        new THREE.Vector2(0.0,   0.00),
        new THREE.Vector2(0.155, 0.005),
        new THREE.Vector2(0.205, 0.065), // Plump handmade ceramic belly
        new THREE.Vector2(0.214, 0.165),
        new THREE.Vector2(0.202, 0.275),
        new THREE.Vector2(0.180, 0.352),
        new THREE.Vector2(0.168, 0.360),
    ];
    const mugBody = new THREE.Mesh(new THREE.LatheGeometry(mugPts, 36), matMugGlaze);
    mugBody.castShadow = true; mugBody.receiveShadow = true;
    mugGroup.add(mugBody);

    // Glossy Blush-Pink Thick Rolled Rim & Hollow Pink Glazed Interior
    const mugRim = new THREE.Mesh(new THREE.TorusGeometry(0.178, 0.022, 14, 36), matMugPinkRim);
    mugRim.rotation.x = Math.PI / 2; mugRim.position.y = 0.356; mugRim.castShadow = true;
    mugGroup.add(mugRim);
    const mugInner = new THREE.Mesh(new THREE.CylinderGeometry(0.165, 0.162, 0.12, 28, 1, true), matMugPinkRim.clone());
    mugInner.material.side = THREE.BackSide; mugInner.position.y = 0.30;
    mugGroup.add(mugInner);

    // Creamy Latte Surface with Swirled Foam Heart
    const latC = document.createElement('canvas'); latC.width = 128; latC.height = 128;
    const lCtx = latC.getContext('2d');
    const lg = lCtx.createRadialGradient(64, 64, 12, 64, 64, 64);
    lg.addColorStop(0, '#B98258'); lg.addColorStop(0.85, '#7A4B2B'); lg.addColorStop(1, '#5A3219');
    lCtx.fillStyle = lg; lCtx.fillRect(0, 0, 128, 128);
    lCtx.fillStyle = '#FFF6EC';
    lCtx.beginPath(); lCtx.arc(54, 56, 15, 0, Math.PI * 2); lCtx.arc(74, 56, 15, 0, Math.PI * 2); lCtx.fill();
    lCtx.beginPath(); lCtx.moveTo(41, 63); lCtx.lineTo(64, 92); lCtx.lineTo(87, 63); lCtx.closePath(); lCtx.fill();
    const latteTex = new THREE.CanvasTexture(latC); latteTex.colorSpace = THREE.SRGBColorSpace;
    const coffeeSurf = new THREE.Mesh(new THREE.CircleGeometry(0.164, 28), new THREE.MeshPhysicalMaterial({ map: latteTex, roughness: 0.14, clearcoat: 0.85 }));
    coffeeSurf.rotation.x = -Math.PI / 2; coffeeSurf.position.y = 0.318;
    mugGroup.add(coffeeSurf);

    // Chubby Thick Glazed Handle + Tiny Pastel Cloud Charm perched on top!
    const mugHandle = new THREE.Mesh(new THREE.TorusGeometry(0.108, 0.036, 16, 26, Math.PI), matMugGlaze);
    mugHandle.position.set(0.182, 0.185, 0); mugHandle.rotation.z = -Math.PI / 2; mugHandle.castShadow = true;
    mugGroup.add(mugHandle);
    {
        const clG = new THREE.Group();
        clG.position.set(0.245, 0.305, 0); clG.rotation.z = -0.35;
        const mCl = matCharmGlaze(0xB8D8FA);
        [[-0.020, 0, 0.018], [0, 0.010, 0.022], [0.020, 0, 0.018]].forEach(([x, y, r]) => {
            const b = new THREE.Mesh(new THREE.SphereGeometry(r, 12, 10), mCl);
            b.position.set(x, y, 0); clG.add(b);
        });
        mugGroup.add(clG);
    }

    // 3D Raised Glazed Ceramic Relief Charms on Front Belly (Original KAP Studio Design!)
    // Charm 1: Cute Raised Orange Kitty Head Relief (front-right)
    {
        const kG = new THREE.Group();
        kG.position.set(0.088, 0.175, 0.194); kG.rotation.y = 0.42;
        const mOr = matCharmGlaze(0xF69C4E);
        const kh = new THREE.Mesh(new THREE.SphereGeometry(0.044, 16, 14), mOr);
        kh.scale.set(1.12, 0.94, 0.42); kG.add(kh);
        [-0.028, 0.028].forEach(ex => {
            const ke = new THREE.Mesh(new THREE.ConeGeometry(0.018, 0.034, 10), mOr);
            ke.scale.z = 0.45; ke.position.set(ex, 0.038, 0); ke.rotation.z = -Math.sign(ex) * 0.32;
            kG.add(ke);
        });
        [-0.014, 0.014].forEach(ex => {
            const eye = new THREE.Mesh(new THREE.SphereGeometry(0.005, 8, 8), matInk);
            eye.position.set(ex, 0.004, 0.018); kG.add(eye);
        });
        const nose = new THREE.Mesh(new THREE.SphereGeometry(0.005, 8, 8), matMugPinkRim);
        nose.position.set(0, -0.005, 0.019); kG.add(nose);
        mugGroup.add(kG);
    }
    // Charm 2: Cute Raised Blush-Pink Daisy Flower Relief (front-left)
    {
        const flG = new THREE.Group();
        flG.position.set(-0.085, 0.165, 0.194); flG.rotation.y = -0.42;
        const mPet = matCharmGlaze(0xF8A6BE);
        const mCen = matCharmGlaze(0xFAD252);
        for (let i = 0; i < 5; i++) {
            const a = (i / 5) * Math.PI * 2;
            const pet = new THREE.Mesh(new THREE.SphereGeometry(0.018, 10, 10), mPet);
            pet.scale.set(1, 1, 0.45); pet.position.set(Math.cos(a) * 0.024, Math.sin(a) * 0.024, 0);
            flG.add(pet);
        }
        const cen = new THREE.Mesh(new THREE.SphereGeometry(0.015, 10, 10), mCen);
        cen.scale.z = 0.55; cen.position.z = 0.004; flG.add(cen);
        mugGroup.add(flG);
    }
    // Charm 3: Raised Glossy Coral Ceramic Heart Relief (upper front-center)
    {
        const htG = new THREE.Group();
        htG.position.set(0.008, 0.258, 0.198); htG.rotation.y = 0.04;
        const mHt = matCharmGlaze(0xF26A84);
        [-0.012, 0.012].forEach(hx => {
            const lobe = new THREE.Mesh(new THREE.SphereGeometry(0.017, 10, 10), mHt);
            lobe.scale.z = 0.5; lobe.position.set(hx, 0.008, 0); htG.add(lobe);
        });
        const tip = new THREE.Mesh(new THREE.ConeGeometry(0.024, 0.032, 10), mHt);
        tip.scale.z = 0.45; tip.rotation.z = Math.PI; tip.position.set(0, -0.010, 0); htG.add(tip);
        mugGroup.add(htG);
    }

    // Ultra-Natural Volumetric Curling Coffee Steam Wisps (GLSL Domain-Warped fBm Noise — ZERO circles/bubbles!)
    const steamUniforms = {
        uTime:  { value: 0 },
        uBoost: { value: 0 },
    };
    const steamMat = new THREE.ShaderMaterial({
        transparent: true, depthWrite: false, side: THREE.DoubleSide,
        uniforms: steamUniforms,
        vertexShader: `
            uniform float uTime; uniform float uBoost;
            attribute float aSeed;
            varying vec2 vUv; varying float vSeed;
            void main() {
                vUv = uv; vSeed = aSeed;
                vec3 p = position;
                float h = uv.y;
                // Gentle rising organic S-curl & soft widening as steam cools upward
                float sway = sin(h * 5.2 - uTime * (1.35 + uBoost * 1.1) + aSeed * 6.283) * 0.042 * pow(h, 1.15);
                float swayZ = cos(h * 4.4 - uTime * 1.1 + aSeed * 3.14) * 0.028 * pow(h, 1.2);
                p.x = p.x * (0.68 + h * (0.78 + uBoost * 0.25)) + sway;
                p.z += swayZ;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(p, 1.0);
            }
        `,
        fragmentShader: `
            uniform float uTime; uniform float uBoost;
            varying vec2 vUv; varying float vSeed;
            float hash(vec2 p) { return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
            float noise(vec2 p) {
                vec2 i = floor(p), f = fract(p);
                f = f * f * (3.0 - 2.0 * f);
                return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x),
                           mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x), f.y);
            }
            float fbm(vec2 p) {
                float v = 0.0, a = 0.52;
                for (int i = 0; i < 4; i++) {
                    v += a * noise(p);
                    p = p * 2.04 + vec2(13.7, 9.2);
                    a *= 0.5;
                }
                return v;
            }
            void main() {
                float t = uTime * (0.34 + uBoost * 0.35);
                vec2 uv = vUv;
                // Domain-warped curling steam tendrils
                vec2 q = vec2(fbm(vec2(uv.x * 2.6 + vSeed * 4.1, uv.y * 2.4 - t * 1.1)),
                              fbm(vec2(uv.x * 2.2 - vSeed * 2.7, uv.y * 2.8 - t * 1.35)));
                float n = fbm(vec2(uv.x * 3.2 + q.x * 1.35, uv.y * 3.0 - t * 1.5 + q.y * 0.9));

                // Feather-soft horizontal & vertical fade envelopes (zero hard plane edges!)
                float xMask = pow(clamp(1.0 - abs(uv.x - 0.5) * 2.0, 0.0, 1.0), 1.9);
                float yMask = smoothstep(0.0, 0.18, uv.y) * smoothstep(1.0, 0.14, uv.y);
                float wisp = smoothstep(0.32, 0.78, n) * xMask * yMask;
                float alpha = wisp * (0.28 + uBoost * 0.24);
                if (alpha < 0.005) discard;
                vec3 col = mix(vec3(0.96, 0.95, 0.98), vec3(1.0, 0.98, 0.94), uv.y);
                gl_FragColor = vec4(col, alpha);
            }
        `,
    });
    for (let i = 0; i < 3; i++) {
        const sGeo = new THREE.PlaneGeometry(0.28, 0.74, 10, 24);
        const seeds = new Float32Array(sGeo.attributes.position.count).fill(i * 0.37 + 0.12);
        sGeo.setAttribute('aSeed', new THREE.BufferAttribute(seeds, 1));
        const sMesh = new THREE.Mesh(sGeo, steamMat);
        sMesh.position.set((i - 1) * 0.022, 0.69, (i === 1 ? 0.02 : -0.015));
        sMesh.rotation.y = (i * Math.PI) / 3;
        sMesh.renderOrder = 25;
        sMesh.userData.ignoreRaycast = true;
        sMesh.raycast = () => {};
        mugGroup.add(sMesh);
    }
    let mugSteamBoost = 0;
    tagInteractive(mugGroup, 'mug', 'Click: Refill Studio Coffee');
    tagInteractive(rightZone, 'right', 'Click: Inspect Right Corner & Tools');

    // ═══════════════════════════════════════════════════════════════
    // 6. REFINED RETRO HANDHELD GAME CONSOLE + MINI PET CHARM KEYCHAIN!
    // ═══════════════════════════════════════════════════════════════
    const consoleGroup = new THREE.Group();
    consoleGroup.position.set(-1.74, 0.23, 0.90);
    consoleGroup.rotation.set(-0.20, 0.22, 0.01); // Balanced spacing between lamp/stand & keyboard/CRT!
    room.add(consoleGroup);
    addContactAO(room, -1.74, 0.225, 0.90, 0.66, 0.56, 0.56);

    // Sleek Minimalist Display Cradle Stand behind Console
    const standProp = roundedBox(0.30, 0.22, 0.12, 0.03, matCreamDark, 0.01);
    standProp.position.set(0, 0.01, -0.09); standProp.rotation.x = 0.32;
    consoleGroup.add(standProp);

    // Two-Tone Sculpted Retro Handheld Shell (Warm Ivory Front + Pastel Lavender Back + Chamfered Seam!)
    const shellFront = roundedBox(0.52, 0.68, 0.072, 0.092, matCream, 0.024);
    shellFront.position.set(0, 0.04, 0.016);
    consoleGroup.add(shellFront);
    const shellBack = roundedBox(0.512, 0.672, 0.056, 0.090, matLavender, 0.022);
    shellBack.position.set(0, 0.044, -0.040);
    consoleGroup.add(shellBack);

    // Crisp Printed Vinyl Stickers & Shell Graphics Decal on Front Face
    {
        const stC = document.createElement('canvas'); stC.width = 256; stC.height = 340;
        const sc = stC.getContext('2d');
        sc.clearRect(0, 0, 256, 340);
        // Tiny studio label along left edge
        sc.save(); sc.translate(20, 128); sc.rotate(-Math.PI / 2);
        sc.fillStyle = 'rgba(26,21,40,0.45)'; sc.font = '800 12px Syne, sans-serif';
        sc.fillText('KAP · PLAY', 0, 0); sc.restore();
        // Cute yellow designer tape sticker on right edge
        sc.fillStyle = '#FFD24C'; sc.beginPath(); sc.roundRect(218, 34, 22, 92, 5); sc.fill();
        sc.save(); sc.translate(233, 114); sc.rotate(-Math.PI / 2);
        sc.fillStyle = '#1A1528'; sc.font = '700 11px DM Sans, sans-serif';
        sc.fillText('create!', 0, 0); sc.restore();
        // Cute cartoon eyes sticker below right bezel
        sc.fillStyle = '#FFFFFF'; sc.strokeStyle = '#1A1528'; sc.lineWidth = 3;
        sc.beginPath(); sc.ellipse(204, 174, 11, 14, 0.08, 0, Math.PI * 2); sc.fill(); sc.stroke();
        sc.beginPath(); sc.ellipse(225, 170, 11, 14, 0.08, 0, Math.PI * 2); sc.fill(); sc.stroke();
        sc.fillStyle = '#1A1528';
        sc.beginPath(); sc.arc(206, 176, 4.2, 0, Math.PI * 2); sc.arc(227, 172, 4.2, 0, Math.PI * 2); sc.fill();
        // Sleek lavender "KAP STUDIO" pill badge bottom-right
        sc.fillStyle = '#8B6CE8';
        sc.beginPath(); sc.roundRect(108, 282, 118, 30, 15); sc.fill();
        sc.fillStyle = '#FFFFFF'; sc.font = '800 12px DM Sans, sans-serif'; sc.textAlign = 'center';
        sc.fillText('KAP STUDIO', 167, 301);

        const stTex = new THREE.CanvasTexture(stC); stTex.colorSpace = THREE.SRGBColorSpace;
        const stickerPlane = new THREE.Mesh(
            new THREE.PlaneGeometry(0.50, 0.66),
            new THREE.MeshBasicMaterial({ map: stTex, transparent: true, depthWrite: false })
        );
        stickerPlane.position.set(0, 0.38, 0.078);
        consoleGroup.add(stickerPlane);
    }

    // Recessed Glossy Dark Screen Bezel + Power LED + Interactive Retro Green LCD Display!
    const lcdBezel = roundedBox(0.38, 0.265, 0.022, 0.032, matInk, 0.009);
    lcdBezel.position.set(-0.015, 0.425, 0.068);
    consoleGroup.add(lcdBezel);

    // Tiny Glowing Coral Power LED beside LCD (cleanly proud of bezel — zero z-fighting!)
    const powerLed = new THREE.Mesh(new THREE.SphereGeometry(0.008, 10, 10), new THREE.MeshBasicMaterial({ color: 0xFF6B7B }));
    powerLed.position.set(-0.186, 0.56, 0.093);
    consoleGroup.add(powerLed);

    const lcdC = document.createElement('canvas'); lcdC.width = 256; lcdC.height = 176;
    const lcdCtx = lcdC.getContext('2d');
    const lcdTex = new THREE.CanvasTexture(lcdC); lcdTex.colorSpace = THREE.SRGBColorSpace;
    const LCD_STATES = [
        { top: 'ready to play?', sub: '▸ yes.   no.' },
        { top: 'design + code',  sub: '▸ level up!' },
        { top: 'kap studio',     sub: '▸ ship it ↗' },
    ];
    let lcdStateIdx = 0;
    function drawConsoleLcd() {
        const st = LCD_STATES[lcdStateIdx % LCD_STATES.length];
        const g = lcdCtx.createLinearGradient(0, 0, 256, 176);
        g.addColorStop(0, '#3D725C'); g.addColorStop(1, '#285241');
        lcdCtx.fillStyle = g; lcdCtx.fillRect(0, 0, 256, 176);
        lcdCtx.fillStyle = 'rgba(0,0,0,0.08)';
        for (let y = 0; y < 176; y += 6) lcdCtx.fillRect(0, y, 256, 1.5);
        lcdCtx.fillStyle = '#DDF8E7'; lcdCtx.font = '700 24px DM Sans, sans-serif';
        lcdCtx.textAlign = 'center'; lcdCtx.textBaseline = 'middle';
        lcdCtx.fillText(st.top, 128, 66);
        lcdCtx.fillStyle = '#A6ECC3'; lcdCtx.font = '700 22px DM Sans, sans-serif';
        lcdCtx.fillText(st.sub, 128, 118);
        lcdTex.needsUpdate = true;
    }
    drawConsoleLcd();
    const lcdScreen = new THREE.Mesh(
        new THREE.PlaneGeometry(0.325, 0.212),
        new THREE.MeshBasicMaterial({ map: lcdTex })
    );
    lcdScreen.position.set(-0.015, 0.558, 0.094);
    consoleGroup.add(lcdScreen);

    // Properly Centered Sculpted 3D Matte Black "+" D-Pad (with center thumb dimple!)
    const dpadG = new THREE.Group();
    dpadG.position.set(-0.132, 0.245, 0.080);
    consoleGroup.add(dpadG);
    const dpadH = roundedBox(0.142, 0.044, 0.026, 0.010, matInk, 0.006);
    dpadH.position.y = -0.022; dpadG.add(dpadH);
    const dpadV = roundedBox(0.044, 0.142, 0.026, 0.010, matInk, 0.006);
    dpadV.position.y = -0.071; dpadG.add(dpadV);
    const dpadDimple = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.016, 0.006, 14), physMat(0x2D2638, 0.5, 0.1, 0.2, 0.3, 0));
    dpadDimple.rotation.x = Math.PI / 2; dpadDimple.position.z = 0.015; dpadG.add(dpadDimple);

    // Properly Centered Recessed A/B Pill Trough + Glossy Tactile B (Yellow) & A (Coral) Buttons!
    const abGroup = new THREE.Group();
    abGroup.position.set(0.112, 0.242, 0.074);
    abGroup.rotation.z = 0.42;
    consoleGroup.add(abGroup);
    const btnRecess = roundedBox(0.185, 0.086, 0.010, 0.042, matCreamDark, 0.004);
    btnRecess.position.y = -0.043; // Properly centered around abGroup origin!
    abGroup.add(btnRecess);
    const btnB = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.038, 0.030, 24), matYellow);
    btnB.rotation.x = Math.PI / 2; btnB.position.set(-0.044, 0, 0.014); btnB.castShadow = true; abGroup.add(btnB);
    const btnA = new THREE.Mesh(new THREE.CylinderGeometry(0.036, 0.038, 0.030, 24), matCoral);
    btnA.rotation.x = Math.PI / 2; btnA.position.set( 0.044, 0, 0.014); btnA.castShadow = true; abGroup.add(btnA);

    // Sleek Start & Select Pill Buttons + Tiny Speaker Grille Slots
    [-0.038, 0.038].forEach(sx => {
        const sBtn = roundedBox(0.046, 0.016, 0.014, 0.008, matCreamDark, 0.003);
        sBtn.position.set(sx - 0.01, 0.342, 0.076); sBtn.rotation.z = 0.25;
        consoleGroup.add(sBtn);
    });
    for (let sp = 0; sp < 4; sp++) {
        const slot = new THREE.Mesh(new THREE.BoxGeometry(0.006, 0.038, 0.006), matCreamDark);
        slot.position.set(0.165 + sp * 0.016, 0.118, 0.077); slot.rotation.z = -0.45;
        consoleGroup.add(slot);
    }

    // Refined Dangling Pastel Lavender Mini Virtual-Pet Charm Keychain (Crisp Pixel Cat Screen — ZERO clipping!)
    const charmPivot = new THREE.Group();
    charmPivot.position.set(0.268, 0.655, 0.01);
    consoleGroup.add(charmPivot);
    for (let cb = 0; cb < 5; cb++) {
        const bead = new THREE.Mesh(new THREE.SphereGeometry(0.010, 10, 10), matMetal);
        bead.position.set(0.018 + cb * 0.012, -cb * 0.025, 0.008);
        charmPivot.add(bead);
    }
    const charmSub = new THREE.Group();
    charmSub.position.set(0.088, -0.21, 0.015);
    charmSub.rotation.y = -0.20;
    charmPivot.add(charmSub);

    const charmBody = new THREE.Mesh(new THREE.SphereGeometry(0.108, 24, 20), matLavender);
    charmBody.scale.set(0.88, 1.06, 0.38); charmBody.castShadow = true;
    charmSub.add(charmBody);

    // Crisp Pixel-Art Pet Screen sitting cleanly IN FRONT of the curved lilac shell!
    const petC = document.createElement('canvas'); petC.width = 96; petC.height = 96;
    const pCtx = petC.getContext('2d');
    pCtx.fillStyle = '#E6F5FF'; pCtx.fillRect(0, 0, 96, 96);
    pCtx.strokeStyle = '#9C7CE8'; pCtx.lineWidth = 6; pCtx.strokeRect(3, 3, 90, 90);
    // Cute tiny pixel orange cat inside mini virtual pet!
    pCtx.fillStyle = '#F59A4E';
    pCtx.fillRect(28, 34, 40, 34); pCtx.fillRect(28, 22, 12, 14); pCtx.fillRect(56, 22, 12, 14);
    pCtx.fillStyle = '#241B2E';
    pCtx.fillRect(36, 46, 6, 6); pCtx.fillRect(54, 46, 6, 6);
    pCtx.fillStyle = '#F2788E'; pCtx.fillRect(45, 53, 6, 4);
    const petTex = new THREE.CanvasTexture(petC); petTex.colorSpace = THREE.SRGBColorSpace;

    const charmScreen = new THREE.Mesh(
        new THREE.PlaneGeometry(0.086, 0.082),
        new THREE.MeshBasicMaterial({ map: petTex })
    );
    charmScreen.position.set(0, 0.012, 0.044);
    charmSub.add(charmScreen);

    [-0.028, 0, 0.028].forEach(cx => {
        const cDot = new THREE.Mesh(new THREE.SphereGeometry(0.011, 10, 10), matWhite);
        cDot.position.set(cx, -0.058, 0.040); charmSub.add(cDot);
    });

    let mascotBounce = 0;
    tagInteractive(consoleGroup, 'mascot', 'Click: Play KAP Retro Console!');

    // Soft Feathered Volumetric Diagonal Golden Afternoon Sunbeams (ZERO hard rectangular edges!)
    const sbC = document.createElement('canvas'); sbC.width = 256; sbC.height = 128;
    const sbx = sbC.getContext('2d');
    const sbGrad = sbx.createRadialGradient(128, 64, 6, 128, 64, 124);
    sbGrad.addColorStop(0.0, 'rgba(255, 232, 180, 1.0)');
    sbGrad.addColorStop(0.45, 'rgba(255, 224, 162, 0.45)');
    sbGrad.addColorStop(1.0, 'rgba(255, 224, 162, 0.0)');
    sbx.fillStyle = sbGrad; sbx.fillRect(0, 0, 256, 128);
    const sbTex = new THREE.CanvasTexture(sbC);

    const sunbeamMat = new THREE.MeshBasicMaterial({
        map: sbTex, transparent: true, opacity: 0.14, side: THREE.DoubleSide,
        depthWrite: false, blending: THREE.AdditiveBlending,
    });
    const sunbeamGroup = new THREE.Group();
    room.add(sunbeamGroup);
    for (let sb = 0; sb < 3; sb++) {
        const beam = new THREE.Mesh(new THREE.PlaneGeometry(6.4, 1.15), sunbeamMat);
        beam.position.set(2.35 - sb * 0.45, 3.05 - sb * 0.88, -0.75 + sb * 0.35);
        beam.rotation.z = 0.44;
        beam.rotation.y = -0.18;
        sunbeamGroup.add(beam);
    }

    // Subtle Sunbeam Dust Motes Drifting Gently Through Afternoon Window Light
    const motePos = new Float32Array(28 * 3);
    for (let i = 0; i < 28; i++) {
        motePos[i * 3]     = -2.8 + Math.random() * 6.8;
        motePos[i * 3 + 1] = 0.5 + Math.random() * 3.2;
        motePos[i * 3 + 2] = -1.2 + Math.random() * 2.6;
    }
    const moteGeo = new THREE.BufferGeometry();
    moteGeo.setAttribute('position', new THREE.BufferAttribute(motePos, 3));
    const dustMotes = new THREE.Points(moteGeo, new THREE.PointsMaterial({ color: 0xFFF4D8, size: 0.045, transparent: true, opacity: 0.48, depthWrite: false }));
    room.add(dustMotes);

    // ═══════════════════════════════════════════════════════════════
    // 7. KAWAII BLENDER PLUSH ORANGE CAT (reference silhouette + real strand-texture shell fur)
    // ═══════════════════════════════════════════════════════════════
    const catRoot = new THREE.Group();
    catRoot.position.set(3.34, 0.22, 0.78);
    catRoot.scale.setScalar(0.92);
    room.add(catRoot);
    const catAo = addContactAO(room, 3.34, 0.225, 0.78, 0.70, 0.58, 0.55);

    const CAT_COAT  = new THREE.Color('#F5A157');
    const CAT_LIGHT = new THREE.Color('#FCC690');
    const CAT_CREAM = new THREE.Color('#FFF0E0');
    const CAT_POINT = new THREE.Color('#9E5229');
    const CAT_BLUSH = new THREE.Color('#F7808E');

    const smooth01 = (a, b, x) => { const t = Math.min(1, Math.max(0, (x - a) / (b - a))); return t * t * (3 - 2 * t); };

    function paintCatVerts(geo, fn) {
        const pos = geo.attributes.position, nrm = geo.attributes.normal;
        const arr = new Float32Array(pos.count * 3);
        const p = new THREE.Vector3(), n = new THREE.Vector3(), c = new THREE.Color();
        for (let i = 0; i < pos.count; i++) {
            p.fromBufferAttribute(pos, i); n.fromBufferAttribute(nrm, i);
            fn(p, n, c, i);
            arr[i * 3] = c.r; arr[i * 3 + 1] = c.g; arr[i * 3 + 2] = c.b;
        }
        const attr = new THREE.BufferAttribute(arr, 3);
        geo.setAttribute('color', attr);
        geo.setAttribute('furColor', attr);
        return geo;
    }

    const matCatSkin = new THREE.MeshPhysicalMaterial({
        color: 0xFFFFFF, vertexColors: true, roughness: 0.95, metalness: 0.0,
        sheen: 1.0, sheenRoughness: 0.8, sheenColor: new THREE.Color(0xFFF1E0),
        emissive: new THREE.Color(0x2E1406), emissiveIntensity: 0.2,
    });
    const matCatPink    = new THREE.MeshPhysicalMaterial({ color: 0xFFAAB6, roughness: 0.55, metalness: 0.0, emissive: new THREE.Color(0x521C26), emissiveIntensity: 0.30 });
    const matCatNose    = physMat(0xF27C90, 0.42, 0.02, 0.22, 0.35, 0.0);
    const matCatMouth   = physMat(0xE0566C, 0.45, 0.0,  0.10, 0.20, 0.0);
    const matCatCollar  = physMat(0xE03A30, 0.62, 0.02, 0.08, 0.20, 0.0);
    const matCatBell    = new THREE.MeshStandardMaterial({ color: 0xF7C94E, roughness: 0.16, metalness: 0.9 });
    const matCatDark    = new THREE.MeshPhysicalMaterial({ color: 0x221B2A, roughness: 0.10, metalness: 0.04, clearcoat: 1.0, clearcoatRoughness: 0.03 });
    const matCatLine    = new THREE.MeshStandardMaterial({ color: 0x3E3848, roughness: 0.45, metalness: 0.0 });

    // ── Hair strand density map: thousands of soft hair dots, each brightness = strand length ──
    function makeHairDensityTex() {
        const S = 512;
        const c = document.createElement('canvas'); c.width = S; c.height = S;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#000'; ctx.fillRect(0, 0, S, S);
        for (let i = 0; i < 16000; i++) {
            const x = Math.random() * S, y = Math.random() * S;
            const r = 0.9 + Math.random() * 1.3;
            const v = Math.floor(90 + Math.pow(Math.random(), 0.6) * 165);
            ctx.fillStyle = `rgb(${v},${v},${v})`;
            [[0,0],[S,0],[-S,0],[0,S],[0,-S]].forEach(o => {
                const px = x + o[0], py = y + o[1];
                if (px < -4 || px > S + 4 || py < -4 || py > S + 4) return;
                ctx.beginPath(); ctx.arc(px, py, r, 0, Math.PI * 2); ctx.fill();
            });
        }
        const t = new THREE.CanvasTexture(c);
        t.wrapS = t.wrapT = THREE.RepeatWrapping;
        t.anisotropy = 8;
        t.colorSpace = THREE.NoColorSpace;
        return t;
    }
    function makeClumpTex() {
        const S = 256;
        const c = document.createElement('canvas'); c.width = S; c.height = S;
        const ctx = c.getContext('2d');
        ctx.fillStyle = 'rgb(128,128,128)'; ctx.fillRect(0, 0, S, S);
        for (let i = 0; i < 260; i++) {
            const x = Math.random() * S, y = Math.random() * S, r = 6 + Math.random() * 18;
            const light = Math.random() > 0.5;
            const g = ctx.createRadialGradient(x, y, 0, x, y, r);
            g.addColorStop(0, light ? 'rgba(255,255,255,0.35)' : 'rgba(0,0,0,0.3)');
            g.addColorStop(1, 'rgba(128,128,128,0)');
            ctx.fillStyle = g; ctx.beginPath(); ctx.arc(x, y, r, 0, Math.PI * 2); ctx.fill();
        }
        const t = new THREE.CanvasTexture(c);
        t.wrapS = t.wrapT = THREE.RepeatWrapping;
        t.colorSpace = THREE.NoColorSpace;
        return t;
    }
    const hairDensityTex = makeHairDensityTex();
    const hairClumpTex = makeClumpTex();
    const furLightU = { value: 1.0 };

    // One instanced draw per furry part: each instance = one shell layer (gl_InstanceID → height)
    const FUR_VS = `
        attribute vec3 furColor;
        uniform float uLayers; uniform float uThick; uniform float uFace;
        varying vec2 vUv; varying vec3 vCol; varying vec3 vWN; varying vec3 vVD; varying float vH;
        void main() {
            float h = (float(gl_InstanceID) + 1.0) / uLayers;
            float thick = uThick;
            if (uFace > 0.5) {
                float m = smoothstep(0.6, 0.85, normal.z) * (1.0 - smoothstep(0.4, 0.65, abs(normal.y - 0.15)));
                thick *= mix(1.0, 0.18, m);
            }
            vec3 disp = position + normal * (h * thick);
            disp.y -= h * h * thick * 0.35;
            vUv = uv; vCol = furColor; vH = h;
            vec4 wp = modelMatrix * vec4(disp, 1.0);
            vWN = normalize(mat3(modelMatrix) * normal);
            vVD = normalize(cameraPosition - wp.xyz);
            gl_Position = projectionMatrix * viewMatrix * wp;
        }
    `;
    const FUR_FS = `
        uniform sampler2D uDensity; uniform sampler2D uClump;
        uniform vec2 uTile; uniform float uLight; uniform float uTip;
        varying vec2 vUv; varying vec3 vCol; varying vec3 vWN; varying vec3 vVD; varying float vH;
        void main() {
            vec2 uv = vUv * uTile + vec2(0.0, -vH * 0.01);
            float strand = texture2D(uDensity, uv).r;
            float a = smoothstep(vH - 0.14, vH + 0.04, strand) * (1.0 - vH * 0.55);
            if (a < 0.01) discard;
            float clump = texture2D(uClump, vUv * uTile * 0.3).r;
            vec3 N = normalize(vWN);
            float diff = max(dot(N, normalize(vec3(0.55, 0.7, 0.45))), 0.0);
            float wrapL = diff * 0.7 + 0.3;
            float rim = pow(1.0 - clamp(dot(N, normalize(vVD)), 0.0, 1.0), 2.4);
            float ao = mix(0.8, 1.06, vH);
            vec3 col = vCol * ao * (0.94 + clump * 0.12) * (1.0 + vH * uTip);
            col *= uLight * (0.55 + 0.55 * wrapL);
            col += vec3(1.0, 0.94, 0.86) * rim * (0.12 + vH * 0.22) * uLight;
            gl_FragColor = vec4(col, a);
            #include <tonemapping_fragment>
            #include <colorspace_fragment>
        }
    `;
    function addShellFur(mesh, layers, thick, tile, faceMask = false, tip = 0.18) {
        const mat = new THREE.ShaderMaterial({
            transparent: true, depthWrite: false,
            uniforms: {
                uLayers: { value: layers }, uThick: { value: thick }, uFace: { value: faceMask ? 1 : 0 },
                uTile: { value: new THREE.Vector2(tile[0] * 1.45, tile[1] * 1.45) }, uTip: { value: tip },
                uDensity: { value: hairDensityTex }, uClump: { value: hairClumpTex }, uLight: furLightU,
            },
            vertexShader: FUR_VS, fragmentShader: FUR_FS,
        });
        const inst = new THREE.InstancedMesh(mesh.geometry, mat, layers);
        inst.frustumCulled = false;
        inst.renderOrder = 20;
        inst.userData.ignoreRaycast = true;
        inst.raycast = () => {};
        mesh.add(inst);
    }
    function makeProfile(ctrl, n, topY) {
        const pts = new THREE.SplineCurve(ctrl.map(a => new THREE.Vector2(a[0], a[1]))).getPoints(n);
        pts.forEach(v => { v.x = Math.max(0, v.x); });
        pts[0].set(0, 0); pts[pts.length - 1].set(0, topY);
        return pts;
    }

    // ── Hierarchy: catRoot → catBodyGroup → (catTorso: body/legs/feet/collar/tail) + (catHead) ──
    const catBodyGroup = new THREE.Group();
    catRoot.add(catBodyGroup);
    const catTorso = new THREE.Group();
    catBodyGroup.add(catTorso);

    // Body: smoothly domed organic plush silhouette + subtle warm marmalade dorsal tabby shading
    const BODY_ZS = 0.82;
    const bodyProfile = makeProfile([[0,0],[0.11,0.004],[0.162,0.032],[0.178,0.085],[0.178,0.155],[0.166,0.218],[0.140,0.268],[0.092,0.300],[0.042,0.314],[0,0.318]], 44, 0.318);
    const bodyGeo = paintCatVerts(new THREE.LatheGeometry(bodyProfile, 48, Math.PI, Math.PI * 2), (p, n, c) => {
        c.copy(CAT_COAT).lerp(CAT_LIGHT, smooth01(0.15, 0.85, n.z) * smooth01(0.05, 0.22, p.y) * 0.48);
        // Subtle organic tabby mackerel bands on upper back
        const dorsal = smooth01(-0.1, -0.75, n.z) * smooth01(0.08, 0.24, p.y);
        const stripe = 0.5 + 0.5 * Math.sin(p.y * 58.0 + Math.abs(p.x) * 8.0);
        c.lerp(CAT_POINT, dorsal * stripe * 0.16);
    });
    const catBodyMesh = new THREE.Mesh(bodyGeo, matCatSkin);
    catBodyMesh.scale.set(1, 1, BODY_ZS);
    catBodyMesh.castShadow = true;
    catTorso.add(catBodyMesh);
    addShellFur(catBodyMesh, 26, 0.022, [2.4, 1.0], false, 0.16);

    // Sitting haunches: soft thigh bulges on both sides (gives the side silhouette its real cat shape)
    const catHaunches = [];
    [-1, 1].forEach(s => {
        const g = paintCatVerts(new THREE.SphereGeometry(0.1, 28, 22), (p, n, c) => {
            c.copy(CAT_COAT).lerp(CAT_LIGHT, smooth01(0.3, 0.9, n.z) * 0.2);
        });
        const m = new THREE.Mesh(g, matCatSkin);
        m.scale.set(0.72, 0.95, 1.12);
        m.position.set(s * 0.118, 0.088, -0.035);
        m.castShadow = true;
        catTorso.add(m);
        addShellFur(m, 22, 0.02, [1.4, 0.8], false, 0.16);
        catHaunches.push({ s, m });
    });

    // ── Articulated legs (live on catBodyGroup so they morph smoothly between SIT and STAND) ──
    //   Sit (ref 2): two long front columns down the chest, hind legs folded forward at the sides, pink pads facing out
    //   Stand (ref 1): body lifted & lengthened, four straight legs under it
    const LEG_L = 0.196;
    const legProfile = makeProfile([[0,0],[0.036,0.002],[0.048,0.012],[0.050,0.028],[0.045,0.05],[0.044,0.09],[0.041,0.14],[0.030,0.175],[0,0.196]], 36, LEG_L);
    const legGeoFront = paintCatVerts(new THREE.LatheGeometry(legProfile, 28, Math.PI, Math.PI * 2), (p, n, c) => {
        c.copy(CAT_COAT).lerp(CAT_LIGHT, 0.32).lerp(CAT_POINT, smooth01(0.05, 0.012, p.y) * 0.88);
    });
    const legGeoHind = paintCatVerts(new THREE.LatheGeometry(legProfile, 28, Math.PI, Math.PI * 2), (p, n, c) => {
        c.copy(CAT_COAT).lerp(CAT_POINT, smooth01(0.05, 0.012, p.y) * 0.88);
    });
    const pawGeo = paintCatVerts(new THREE.SphereGeometry(0.044, 24, 18), (p, n, c) => {
        c.copy(CAT_POINT).lerp(CAT_COAT, smooth01(-0.01, 0.03, p.y) * 0.55);
    });
    const padGeo = new THREE.SphereGeometry(0.023, 18, 12);
    const toeGeo = new THREE.SphereGeometry(0.0072, 10, 8);

    function buildCatLeg(geo, withPad) {
        const pivot = new THREE.Group();
        pivot.rotation.order = 'YXZ';
        catBodyGroup.add(pivot);
        const leg = new THREE.Mesh(geo, matCatSkin);
        leg.scale.z = 0.94;
        leg.position.y = -LEG_L;
        leg.castShadow = true;
        pivot.add(leg);
        addShellFur(leg, 18, 0.014, [1.1, 0.8], false, 0.14);

        const paw = new THREE.Mesh(pawGeo, matCatSkin);
        paw.scale.set(1.04, 0.62, 1.16);
        paw.position.set(0, -LEG_L + 0.025, 0.014);
        paw.castShadow = true;
        pivot.add(paw);
        addShellFur(paw, 14, 0.011, [0.8, 0.5], false, 0.14);

        const padG = new THREE.Group();
        padG.position.set(0, -LEG_L - 0.010, 0.0);
        pivot.add(padG);
        if (withPad) {
            const pad = new THREE.Mesh(padGeo, matCatPink);
            pad.scale.set(1, 0.25, 1.02);
            pad.position.z = 0.006;
            padG.add(pad);
            [-0.021, 0, 0.021].forEach(tx => {
                const toe = new THREE.Mesh(toeGeo, matCatPink);
                toe.scale.set(1, 0.4, 1);
                toe.position.set(tx, 0.001, 0.039 - Math.abs(tx) * 0.35);
                padG.add(toe);
            });
        }
        return { pivot, leg, paw, padG };
    }
    const frontLegs = [-1, 1].map(s => ({ s, ...buildCatLeg(legGeoFront, false) }));
    const hindLegs  = [-1, 1].map(s => ({ s, ...buildCatLeg(legGeoHind, true) }));

    // Sets a leg's length without stretching its paw
    function setCatLegLen(L, k) {
        L.leg.scale.y = k;
        L.leg.position.y = -LEG_L * k;
        L.paw.position.y = -LEG_L * k + 0.025;
        L.padG.position.y = -LEG_L * k - 0.010;
    }

    // Snug red collar anchored to neck crease (adapts exact radius between sit & stand — ZERO air gap!)
    const collarPivot = new THREE.Group();
    collarPivot.position.set(0, 0.246, 0.010);
    collarPivot.rotation.x = 0.14;
    catBodyGroup.add(collarPivot);
    const COLLAR_R = 0.156;
    const collarRing = new THREE.Mesh(new THREE.TorusGeometry(COLLAR_R, 0.0082, 12, 64), matCatCollar);
    collarRing.rotation.x = Math.PI / 2;
    collarRing.scale.set(1, 0.86, 1);
    collarRing.castShadow = true;
    collarPivot.add(collarRing);

    const bellPivot = new THREE.Group();
    bellPivot.position.set(0, -0.018, COLLAR_R * 0.86 + 0.010);
    collarPivot.add(bellPivot);
    const bellSphere = new THREE.Mesh(new THREE.SphereGeometry(0.025, 20, 16), matCatBell);
    bellSphere.castShadow = true;
    bellPivot.add(bellSphere);
    const bellBand = new THREE.Mesh(new THREE.TorusGeometry(0.025, 0.0022, 6, 28), matCatBell);
    bellBand.rotation.x = Math.PI / 2;
    bellPivot.add(bellBand);
    const bellSlitH = new THREE.Mesh(new THREE.BoxGeometry(0.028, 0.0045, 0.01), matCatDark);
    bellSlitH.position.set(0, -0.011, 0.02);
    bellPivot.add(bellSlitH);
    const bellSlitV = new THREE.Mesh(new THREE.BoxGeometry(0.004, 0.012, 0.01), matCatDark);
    bellSlitV.position.set(0, -0.017, 0.019);
    bellPivot.add(bellSlitV);
    const bellLoop = new THREE.Mesh(new THREE.TorusGeometry(0.006, 0.002, 6, 14), matCatBell);
    bellLoop.position.set(0, 0.026, 0);
    bellPivot.add(bellLoop);

    // Giant mochi head: dome top, widest at the low cheeks, resting right on the collar
    const HEAD_ZS = 0.8;
    const headProfile = makeProfile([[0,0],[0.11,0.004],[0.188,0.03],[0.218,0.078],[0.22,0.118],[0.21,0.168],[0.19,0.215],[0.16,0.262],[0.112,0.304],[0.054,0.33],[0,0.337]], 52, 0.337);
    function headR(h) {
        for (let i = 1; i < headProfile.length; i++) {
            const a = headProfile[i - 1], b = headProfile[i];
            if ((h >= a.y && h <= b.y) || (h <= a.y && h >= b.y)) {
                const t = (h - a.y) / ((b.y - a.y) || 1e-6);
                return a.x + (b.x - a.x) * t;
            }
        }
        return 0;
    }
    function headZ(x, h) { const r = headR(h); return Math.sqrt(Math.max(0, r * r - x * x)) * HEAD_ZS; }

    const blushPts = [-1, 1].map(s => new THREE.Vector3(s * 0.135, 0.1, 0.17));
    const headGeo = paintCatVerts(new THREE.LatheGeometry(headProfile, 56, Math.PI, Math.PI * 2), (p, n, c) => {
        c.copy(CAT_COAT).lerp(CAT_LIGHT, smooth01(0.17, 0.02, p.y) * 0.55 * smooth01(-0.2, 0.6, n.z));
        // Subtle warm marmalade forehead tabby marks
        const fh = smooth01(0.24, 0.31, p.y) * smooth01(0.25, 0.85, n.z) * (1 - smooth01(0.05, 0.10, Math.abs(p.x)));
        const fhStripe = Math.pow(0.5 + 0.5 * Math.cos(p.x * 95.0), 3.0);
        c.lerp(CAT_POINT, fh * fhStripe * 0.22);
        blushPts.forEach(b => {
            const d2 = p.distanceToSquared(b);
            c.lerp(CAT_BLUSH, Math.exp(-d2 / (2 * 0.036 * 0.036)) * 0.75);
        });
    });

    const catHead = new THREE.Group();
    catHead.position.set(0, 0.245, 0.012);
    catBodyGroup.add(catHead);
    const headMesh = new THREE.Mesh(headGeo, matCatSkin);
    headMesh.scale.set(1, 1, HEAD_ZS);
    headMesh.castShadow = true;
    catHead.add(headMesh);
    addShellFur(headMesh, 26, 0.022, [3.0, 1.4], true, 0.16);

    // Small rounded triangle ears, wide on the head shoulders, tilted outward, toasted tips
    const catEars = [];
    const earGeo = paintCatVerts(new THREE.LatheGeometry(
        [[0,0],[0.05,0],[0.053,0.018],[0.045,0.045],[0.03,0.068],[0.013,0.082],[0,0.085]].map(a => new THREE.Vector2(a[0], a[1])),
        24, Math.PI, Math.PI * 2
    ), (p, n, c) => { c.copy(CAT_COAT).lerp(CAT_POINT, smooth01(0.01, 0.06, p.y) * 0.9); });
    [-1, 1].forEach(s => {
        const earPivot = new THREE.Group();
        earPivot.position.set(s * 0.125, 0.276, -0.01);
        earPivot.rotation.set(-0.08, 0, -s * 0.62);
        catHead.add(earPivot);
        const earMesh = new THREE.Mesh(earGeo, matCatSkin);
        earMesh.position.y = -0.01;
        earMesh.scale.set(1, 1, 0.55);
        earMesh.castShadow = true;
        earPivot.add(earMesh);
        addShellFur(earMesh, 12, 0.01, [0.7, 0.45], false, 0.18);
        const inner = new THREE.Mesh(new THREE.SphereGeometry(0.02, 14, 12), matCatPink);
        inner.scale.set(0.8, 1.15, 0.28);
        inner.position.set(0, 0.026, 0.026);
        earPivot.add(inner);
        catEars.push({ pivot: earPivot, baseZ: -s * 0.62 });
    });

    // Twin round ":3" muzzle puffs, tiny pink nose above, small open mouth below
    [-1, 1].forEach(s => {
        const g = paintCatVerts(new THREE.SphereGeometry(0.026, 20, 16), (p, n, c) => { c.copy(CAT_CREAM); });
        const m = new THREE.Mesh(g, matCatSkin);
        m.scale.set(1, 0.9, 0.8);
        m.position.set(s * 0.025, 0.172, headZ(0.025, 0.172) + 0.009);
        catHead.add(m);
        addShellFur(m, 8, 0.005, [0.4, 0.3], false, 0.1);
    });
    const catNose = new THREE.Mesh(new THREE.SphereGeometry(0.0105, 14, 12), matCatNose);
    catNose.scale.set(1.25, 0.78, 0.85);
    catNose.position.set(0, 0.19, headZ(0, 0.19) + 0.012);
    catHead.add(catNose);
    const catMouth = new THREE.Mesh(new THREE.SphereGeometry(0.009, 14, 12), matCatMouth);
    catMouth.scale.set(1.0, 0.85, 0.5);
    catMouth.position.set(0, 0.143, headZ(0, 0.143) + 0.005);
    catHead.add(catMouth);

    // 4 Cute Short Plush-Embroidered Cat Whiskers (2 soft curved caramel-brown dashes per cheek — matches kawaii mochi style!)
    const matCatWhisker = new THREE.MeshStandardMaterial({
        color: 0x6A4330, emissive: new THREE.Color(0x3A2014), emissiveIntensity: 0.25,
        roughness: 0.55, metalness: 0.0,
    });
    const whiskCapGeo = new THREE.SphereGeometry(0.0034, 8, 8);
    [-1, 1].forEach(s => {
        const wConfigs = [
            { x0: 0.158, y0: 0.164, dx: 0.048, dy:  0.005, dz: -0.024 },
            { x0: 0.162, y0: 0.144, dx: 0.046, dy: -0.009, dz: -0.026 },
        ];
        wConfigs.forEach(wc => {
            const z0 = headZ(wc.x0, wc.y0) + 0.018;
            const p0 = new THREE.Vector3(s * wc.x0, wc.y0, z0);
            const p1 = new THREE.Vector3(s * (wc.x0 + wc.dx * 0.55), wc.y0 + wc.dy * 0.45, z0 + wc.dz * 0.40);
            const p2 = new THREE.Vector3(s * (wc.x0 + wc.dx), wc.y0 + wc.dy, z0 + wc.dz);
            const curve = new THREE.CatmullRomCurve3([p0, p1, p2]);
            const wm = new THREE.Mesh(new THREE.TubeGeometry(curve, 12, 0.0034, 8, false), matCatWhisker);
            wm.renderOrder = 32;
            catHead.add(wm);
            [p0, p2].forEach(pt => {
                const cap = new THREE.Mesh(whiskCapGeo, matCatWhisker);
                cap.position.copy(pt); cap.renderOrder = 32;
                catHead.add(cap);
            });
        });
    });

    // Eyes: closed happy arcs (reference look) ↔ glossy open eyes when watching the window
    const awakeEyes = [];
    const happySquints = [];
    const squintCurve = new THREE.CatmullRomCurve3([
        new THREE.Vector3(-0.022, -0.005, 0.0),
        new THREE.Vector3( 0.0,    0.008, 0.004),
        new THREE.Vector3( 0.022, -0.005, 0.0),
    ]);
    const squintGeo = new THREE.TubeGeometry(squintCurve, 16, 0.0042, 8, false);
    const squintCapGeo = new THREE.SphereGeometry(0.0042, 8, 8);
    [-1, 1].forEach(s => {
        const ex = s * 0.088, eh = 0.198;
        const anchor = new THREE.Group();
        anchor.position.set(ex, eh, headZ(Math.abs(ex), eh) + 0.006);
        anchor.rotation.set(-0.18, s * Math.asin(Math.min(0.95, Math.abs(ex) / Math.max(0.01, headR(eh)))) * 0.85, 0);
        catHead.add(anchor);

        const eyeG = new THREE.Group();
        const orb = new THREE.Mesh(new THREE.SphereGeometry(0.02, 16, 14), matCatDark);
        orb.scale.set(1.0, 1.12, 0.5);
        eyeG.add(orb);
        const glint = new THREE.Mesh(new THREE.SphereGeometry(0.006, 10, 8), new THREE.MeshBasicMaterial({ color: 0xFFFFFF }));
        glint.position.set(-0.006, 0.007, 0.01);
        eyeG.add(glint);
        anchor.add(eyeG);
        awakeEyes.push(eyeG);

        const squintG = new THREE.Group();
        squintG.add(new THREE.Mesh(squintGeo, matCatLine));
        [-0.022, 0.022].forEach(cx => {
            const cap = new THREE.Mesh(squintCapGeo, matCatLine);
            cap.position.set(cx, -0.005, 0);
            squintG.add(cap);
        });
        anchor.add(squintG);
        happySquints.push(squintG);
    });

    // 5-Joint Articulated Velvet Cat Tail (attached to catBodyGroup so NEVER squashed by torso scale!)
    const catTailPivot = new THREE.Group();
    catTailPivot.position.set(0, 0.068, -0.125);
    catBodyGroup.add(catTailPivot);

    const tailJoints = [];
    const tailSegDefs = [
        { len: 0.072, r: 0.041, tipBlend: 0.00 },
        { len: 0.068, r: 0.042, tipBlend: 0.12 },
        { len: 0.064, r: 0.044, tipBlend: 0.36 },
        { len: 0.058, r: 0.046, tipBlend: 0.72 },
        { len: 0.050, r: 0.048, tipBlend: 0.96 },
    ];
    let tParent = catTailPivot;
    tailSegDefs.forEach((sd, idx) => {
        const j = new THREE.Group();
        if (idx > 0) j.position.set(0, 0, -tailSegDefs[idx - 1].len * 0.78);
        tParent.add(j);

        const segGeo = paintCatVerts(new THREE.CapsuleGeometry(sd.r, sd.len * 0.55, 8, 18), (p, n, c) => {
            const localT = smooth01(sd.len * 0.4, -sd.len * 0.4, p.y);
            const b = Math.min(1, sd.tipBlend + localT * 0.22);
            c.copy(CAT_COAT).lerp(CAT_POINT, b * 0.92);
        });
        const segMesh = new THREE.Mesh(segGeo, matCatSkin);
        segMesh.rotation.x = Math.PI / 2;
        segMesh.position.z = -sd.len * 0.38;
        segMesh.castShadow = true;
        j.add(segMesh);
        addShellFur(segMesh, 16, 0.020, [0.85, 0.65], false, 0.18);

        tailJoints.push(j);
        tParent = j;
    });

    // Autonomous Wide Desk Roaming Waypoints (Bezier Curved Strolls + 6 Silky Blender Behaviors!)
    const CAT_WAYPOINTS = [
        { px: 3.34, pz: 0.78, restYaw: -0.26, mode: 'happy_sit',       hold: 4.0 },
        { px: 3.92, pz: 0.40, restYaw: -0.18, mode: 'knead_biscuits',  hold: 4.4 },
        { px: 4.46, pz: 0.24, restYaw:  0.74, mode: 'window_gaze',     hold: 4.4 },
        { px: 4.04, pz: 0.74, restYaw: -0.42, mode: 'playful_stretch', hold: 3.6 },
        { px: 3.16, pz: 0.84, restYaw: -0.12, mode: 'curious_sniff',   hold: 4.4 },
        { px: 3.74, pz: 0.18, restYaw:  0.14, mode: 'nap_loaf',        hold: 5.0 },
    ];
    let catWpIdx = 0;
    let catPhase = 'rest'; // 'rest' -> 'rise' -> 'walk' -> 'settle'
    let catPhaseTimer = 0;
    let catWalkCycle = 0;
    let catPetBoost = 0;

    // Quadratic Bezier walk path state (gentle organic curved strolls, never rigid straight lines!)
    const catPath = { p0x: 3.34, p0z: 0.78, cx: 3.60, cz: 0.65, p1x: 3.92, p1z: 0.40, t: 0, dur: 2.6 };
    function startCatWalkTo(wpNext) {
        catPath.p0x = catCur.px; catPath.p0z = catCur.pz;
        catPath.p1x = wpNext.px; catPath.p1z = wpNext.pz;
        const dx = wpNext.px - catCur.px, dz = wpNext.pz - catCur.pz;
        const dist = Math.max(0.25, Math.hypot(dx, dz));
        // Gentle lateral Bezier arc clamped safely inside open desk bounds!
        const arcSign = (catWpIdx % 2 === 0) ? 1 : -1;
        catPath.cx = Math.max(3.12, Math.min(4.52, (catPath.p0x + catPath.p1x) * 0.5 - (dz / dist) * 0.22 * arcSign));
        catPath.cz = Math.max(0.14, Math.min(0.88, (catPath.p0z + catPath.p1z) * 0.5 + (dx / dist) * 0.22 * arcSign));
        catPath.t = 0;
        catPath.dur = Math.max(1.8, dist / 0.36);
    }

    // Critically-Damped Spring Helper (true Blender / Pixar organic inertia & soft settle!)
    const catSp = {
        stand: { x: 0, v: 0 }, headPitch: { x: -0.02, v: 0 }, headYaw: { x: 0, v: 0 }, headRoll: { x: 0.04, v: 0 },
        bodyPitch: { x: 0, v: 0 }, eyeBlink: { x: 0.85, v: 0 },
    };
    function stepSpring(s, tgt, freq, dt) {
        const f = 1 + 2 * dt * freq;
        const oo = freq * freq;
        const hoo = dt * oo;
        const hhoo = dt * hoo;
        const detInv = 1 / (f + hhoo);
        const detX = f * s.x + dt * s.v + hhoo * tgt;
        const detV = s.v + hoo * (tgt - s.x);
        s.x = detX * detInv;
        s.v = detV * detInv;
        return s.x;
    }

    const catCur = {
        px: CAT_WAYPOINTS[0].px, pz: CAT_WAYPOINTS[0].pz, yaw: CAT_WAYPOINTS[0].restYaw,
        stand: 0, bodySx: 0.94, bodySy: 1.0, bodySz: 0.96, bodyPitch: 0,
        headY: 0.242, headPitch: -0.02, headYaw: 0, headRoll: 0.04,
        eyeClose: 0.85, tailYaw: 0.12, tailPitch: 0.0, swish: 0.18, kneadAmt: 0,
    };
    const catBaseLabel = 'Click: Pet Fluffy Studio Cat';
    catRoot.traverse(child => {
        if (child.isMesh && !child.isInstancedMesh && !child.userData.ignoreRaycast) {
            child.userData.interactiveKey = 'cat';
            child.userData.interactiveLabel = catBaseLabel;
            interactiveMeshes.push(child);
        }
    });

    // ── Day ↔ Cozy Night Mode Toggle ──
    const dayHemiSky   = new THREE.Color(0xDCE8FF);
    const nightHemiSky = new THREE.Color(0x221A40);
    const dayHemiGnd   = new THREE.Color(0x565C7A);
    const nightHemiGnd = new THREE.Color(0x0B0818);
    const dayPegTint   = new THREE.Color(0xFFFFFF);
    const nightPegTint = new THREE.Color(0x463F6B);
    const dayDeskC     = new THREE.Color(0xFFFFFF);
    const nightDeskC   = new THREE.Color(0x362F4F);
    const dayCreamC    = new THREE.Color(0xFFFFFF);
    const nightCreamC  = new THREE.Color(0xA69EB6);
    const dayWinSky    = new THREE.Color(0xFFF2DC);
    const nightWinSky  = new THREE.Color(0x161233);

    let clockTime = 0;

    function setNightMode(night, fromGlobal) {
        isNightMode = !!night;
        lightLabel.textContent = isNightMode ? 'Day' : 'Night';
        lightBtn.classList.toggle('active', isNightMode);
        if (heroEl) heroEl.classList.toggle('is-studio-night', isNightMode);
        document.body.classList.toggle('hero-night-active', isNightMode);
        document.body.classList.toggle('site-dark', isNightMode);
        document.documentElement.classList.toggle('site-dark', isNightMode);
        drawMonitorOS(clockTime);
        drawScenicSky(clockTime);
        if (!fromGlobal && typeof window.kapSetDarkMode === 'function') {
            window.kapSetDarkMode(isNightMode, true);
        }
    }
    lightBtn.addEventListener('click', () => setNightMode(!isNightMode));

    // Sync with Topbar Dark Mode Button & Saved Preference!
    window.addEventListener('kap:theme-change', (e) => {
        const wantDark = !!(e.detail && e.detail.dark);
        if (wantDark !== isNightMode) setNightMode(wantDark, true);
    });
    if (document.body.classList.contains('site-dark') || document.documentElement.classList.contains('site-dark')) {
        setNightMode(true, true);
    }

    // ── Room Exploration Presets & HUD ──
    const HUD_CONTENT = {
        pegboard: {
            eyebrow: 'WALL INSPIRATION BOARD', title: 'Pinned Portfolio Works',
            desc: 'Real selected works from the archive — social feeds, branding, and visual campaigns pinned right above the desk.',
            ctaText: 'Open Archive ↗', ctaUrl: '{{ route("landing.portfolio") }}',
        },
        left: {
            eyebrow: 'STUDIO WORKSPACE', title: 'Craft & Focus Corner',
            desc: 'Click the architect desk lamp anytime to switch between sunlit daytime and cozy late-night studio mode.',
            ctaText: 'About Me ↗', ctaUrl: '{{ route("landing.about") }}',
        },
        right: {
            eyebrow: 'TOOLS & VIBES', title: 'Coffee, Books & Audio',
            desc: 'Where graphic design meets front-end engineering — fueled by warm coffee, clean typography, and good music.',
            ctaText: 'Get in Touch ↗', ctaUrl: '{{ route("landing.contact") }}',
        },
        room: {
            eyebrow: 'WIDE STUDIO VIEW', title: 'Explore the Full Desk',
            desc: 'Drag anywhere on the screen to look around the studio room, or click any object to interact.',
            ctaText: 'See All Works ↗', ctaUrl: '{{ route("landing.portfolio") }}',
        },
    };

    let dragYaw = 0, dragPitch = 0;

    function focusCamera(presetKey) {
        activePreset = presetKey;
        dragYaw = 0; dragPitch = 0;
        const p = presetKey === 'desk' ? getDeskPreset() : (CAM_PRESETS[presetKey] || getDeskPreset());
        tgtCamPos.copy(p.pos); tgtCamLook.copy(p.look);
        document.querySelectorAll('.hero-3d-ctrl-btn[data-cam]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.cam === presetKey);
        });
        if (presetKey !== 'desk' && HUD_CONTENT[presetKey]) {
            const info = HUD_CONTENT[presetKey];
            hudEyebrow.textContent = info.eyebrow; hudTitle.textContent = info.title;
            hudDesc.textContent = info.desc; hudCta.textContent = info.ctaText; hudCta.href = info.ctaUrl;
            hud.classList.add('open');
        } else {
            hud.classList.remove('open');
        }
    }

    document.querySelectorAll('.hero-3d-ctrl-btn[data-cam]').forEach(btn => {
        btn.addEventListener('click', () => focusCamera(btn.dataset.cam));
    });
    hudReset.addEventListener('click', () => focusCamera('desk'));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && activePreset !== 'desk') focusCamera('desk'); });

    // ── First-Person Parallax + Drag-to-Explore + Raycaster ──
    const raycaster = new THREE.Raycaster();
    const ndc = new THREE.Vector2();
    function getHit(clientX, clientY) {
        const rect = canvas.getBoundingClientRect();
        ndc.x = ((clientX - rect.left) / rect.width) * 2 - 1;
        ndc.y = -((clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(ndc, camera);
        const hits = raycaster.intersectObjects(interactiveMeshes, false);
        return hits.length ? hits[0].object : null;
    }

    let isDragging = false, movedDist = 0, prevX = 0, prevY = 0;
    let mouseNx = 0, mouseNy = 0, curLookOffX = 0, curLookOffY = 0;

    wrap.addEventListener('pointerdown', (e) => {
        if (e.target.closest('a, button, .hero-desk-dock, .hero-3d-hud')) return;
        isDragging = true; movedDist = 0; prevX = e.clientX; prevY = e.clientY;
    });

    window.addEventListener('pointermove', (e) => {
        const rect = wrap.getBoundingClientRect();
        if (isDragging) {
            const dx = e.clientX - prevX, dy = e.clientY - prevY;
            movedDist += Math.hypot(dx, dy);
            dragYaw   = Math.max(-2.2, Math.min(2.2, dragYaw - dx * 0.0055));
            dragPitch = Math.max(-0.65, Math.min(0.85, dragPitch + dy * 0.0038));
            prevX = e.clientX; prevY = e.clientY;
            tooltip.classList.remove('show');
            return;
        }
        const inside = e.clientX >= rect.left && e.clientX <= rect.right && e.clientY >= rect.top && e.clientY <= rect.bottom;
        if (inside && !e.target.closest('a, button, .hero-desk-dock, .hero-3d-hud')) {
            mouseNx = ((e.clientX - rect.left) / Math.max(1, rect.width) - 0.5) * 2;
            mouseNy = ((e.clientY - rect.top)  / Math.max(1, rect.height) - 0.5) * 2;
            const hit = getHit(e.clientX, e.clientY);
            if (hit && hit.userData.interactiveKey) {
                wrap.classList.add('is-hover-interactive');
                tooltip.textContent = hit.userData.interactiveLabel;
                tooltip.style.left = (e.clientX - rect.left) + 'px';
                tooltip.style.top  = (e.clientY - rect.top) + 'px';
                tooltip.classList.add('show');
            } else {
                wrap.classList.remove('is-hover-interactive');
                tooltip.classList.remove('show');
            }
        } else {
            wrap.classList.remove('is-hover-interactive');
            tooltip.classList.remove('show');
        }
    }, { passive: true });

    window.addEventListener('pointerup', (e) => {
        if (!isDragging) return;
        isDragging = false;
        if (movedDist < 7 && !e.target.closest('a, button, .hero-desk-dock, .hero-3d-hud')) {
            const hit = getHit(e.clientX, e.clientY);
            if (hit && hit.userData.interactiveKey) {
                const k = hit.userData.interactiveKey;
                if (k === 'lamp') setNightMode(!isNightMode);
                else if (k === 'mug') mugSteamBoost = 1.0;
                else if (k === 'speaker') bassPulse = 1.0;
                else if (k === 'mascot') { mascotBounce = 1.0; lcdStateIdx++; drawConsoleLcd(); if (typeof window.openKapRetroGame === 'function') window.openKapRetroGame(); }
                else if (k === 'window') { blindsOpen = !blindsOpen; }
                else if (k === 'vinyl') {
                    vinylPlaying = !vinylPlaying;
                    ttLed.material.color.setHex(vinylPlaying ? 0x5EE8A8 : 0xF06A58);
                    if (typeof window.playSfx === 'function') window.playSfx(vinylPlaying ? 660 : 440, 'sine', 0.05);
                }
                else if (k === 'cat') {
                    catPetBoost = 1.0;
                    if (catPhase === 'rest') {
                        catPhase = 'rise'; catPhaseTimer = 0;
                        catWpIdx = (catWpIdx + 1) % CAT_WAYPOINTS.length;
                        startCatWalkTo(CAT_WAYPOINTS[catWpIdx]);
                    }
                    if (typeof window.playSfx === 'function') window.playSfx(920, 'sine', 0.045);
                }
                else if (k === 'monitor') window.location.href = '{{ route("landing.portfolio") }}';
                else if (k === 'pegboard' || k === 'left' || k === 'right') focusCamera(activePreset === k ? 'desk' : k);
            } else if (activePreset !== 'desk') {
                focusCamera('desk');
            }
        }
    });

    function resize() {
        const w = Math.max(1, wrap.clientWidth);
        const h = Math.max(1, wrap.clientHeight);
        const aspect = w / h;
        const portraitBoost = aspect < 1.0 ? Math.min(1, (1.0 - aspect) / 0.50) : 0;
        camera.fov = 33 + portraitBoost * 10;
        camera.aspect = aspect;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
        if (activePreset === 'desk') {
            const dp = getDeskPreset(); tgtCamPos.copy(dp.pos); tgtCamLook.copy(dp.look);
            curCamPos.copy(dp.pos); curCamLook.copy(dp.look);
        }
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    // ── Render Loop ──
    let isVisible = true, rafId = null, lastTs = performance.now();
    let curCoverP = (typeof window.__kapHeroCoverProgress === 'number') ? window.__kapHeroCoverProgress : 0;

    function animate(ts) {
        if (!isVisible) { rafId = null; return; }
        const dt = Math.min(0.05, (ts - lastTs) / 1000);
        lastTs = ts;
        clockTime += dt;

        curCamPos.lerp(tgtCamPos, 0.068);
        curCamLook.lerp(tgtCamLook, 0.068);
        const camBreathX = Math.sin(clockTime * 0.42) * 0.014;
        const camBreathY = Math.cos(clockTime * 0.34) * 0.010;
        const wantOffX = dragYaw + mouseNx * 0.34 + camBreathX;
        const wantOffY = dragPitch - mouseNy * 0.16 + camBreathY;
        curLookOffX += (wantOffX - curLookOffX) * 0.075;
        curLookOffY += (wantOffY - curLookOffY) * 0.075;

        // Cinematic 3D Crane-Down + Subtle Dolly-Back Camera Pan from Upper Pegboard (PORTOFOLIO) -> 3D Desk & Computer!
        const tgtCoverP = (typeof window.__kapHeroCoverProgress === 'number') ? window.__kapHeroCoverProgress : 1;
        curCoverP += (tgtCoverP - curCoverP) * 0.095;
        const invP = 1 - curCoverP;
        const coverLiftY   = invP * 6.05; // Cleanly above window top (5.45) & shelf (4.26) -> unbroken blue pegboard for PORTOFOLIO!
        const coverDollyZ  = -invP * 0.55; // Subtle close-up on pegboard -> widens out to reveal full desk!
        const coverLookUpY = invP * 0.28;  // Subtle upward cinematic tilt -> levels out on desk!

        camera.position.set(
            curCamPos.x + curLookOffX * 0.45,
            curCamPos.y + curLookOffY * 0.28 + coverLiftY,
            curCamPos.z + coverDollyZ
        );
        camera.lookAt(
            curCamLook.x + curLookOffX,
            curCamLook.y + curLookOffY * 0.6 + coverLiftY + coverLookUpY,
            curCamLook.z
        );

        const lf = 0.06;
        scene.background.lerp(isNightMode ? nightBg : dayBg, lf);
        scene.fog.color.lerp(isNightMode ? nightBg : dayBg, lf);
        hemiLight.color.lerp(isNightMode ? nightHemiSky : dayHemiSky, lf);
        hemiLight.groundColor.lerp(isNightMode ? nightHemiGnd : dayHemiGnd, lf);
        matPegboard.color.lerp(isNightMode ? nightPegTint : dayPegTint, lf);
        matDesk.color.lerp(isNightMode ? nightDeskC : dayDeskC, lf);
        matCream.color.lerp(isNightMode ? nightCreamC : dayCreamC, lf);
        matUpperWall.color.lerp(isNightMode ? nightUpperWallC : dayUpperWallC, lf);
        matUnderBay.color.lerp(isNightMode ? nightUnderBayC : dayUnderBayC, lf);
        matUnderApron.color.lerp(isNightMode ? nightApronC : dayApronC, lf);

        // Animate Retractable Window Blinds (smooth open/close) + Spinning Vinyl Turntable + Live Analog Wall Clock!
        blindsProgress += ((blindsOpen ? 0 : 1) - blindsProgress) * 0.08;
        blindSlats.forEach((sl, idx) => {
            const spacing = 0.075 + blindsProgress * 0.25;
            sl.position.y = -idx * spacing;
            sl.rotation.x = 0.18 + blindsProgress * 0.45;
        });

        if (vinylPlaying) vinylDiscG.rotation.y -= dt * 1.85;
        tonearmPivot.rotation.y += ((vinylPlaying ? -0.34 : 0.08) - tonearmPivot.rotation.y) * 0.08;

        const clkNow = new Date();
        const sec = clkNow.getSeconds() + clkNow.getMilliseconds() / 1000;
        const min = clkNow.getMinutes() + sec / 60;
        const hr  = (clkNow.getHours() % 12) + min / 60;
        clkSecPivot.rotation.z  = -(sec / 60) * Math.PI * 2;
        clkMinPivot.rotation.z  = -(min / 60) * Math.PI * 2;
        clkHourPivot.rotation.z = -(hr  / 12) * Math.PI * 2;

        const cloudShimmer = Math.sin(clockTime * 0.38) * 0.09 + Math.cos(clockTime * 0.62) * 0.05;
        windowSun.intensity   += (((isNightMode ? 0.12 : 3.15 + cloudShimmer)) - windowSun.intensity)   * lf;
        hemiLight.intensity   += ((isNightMode ? 0.18 : 0.42) - hemiLight.intensity)   * lf;
        fillCool.intensity    += ((isNightMode ? 0.12 : 0.28) - fillCool.intensity)    * lf;
        deskBounce.intensity  += ((isNightMode ? 0.24 : 0.78) - deskBounce.intensity)  * lf;
        lampPoint.intensity    += ((isNightMode ? 8.20 : 2.20) - lampPoint.intensity)    * lf;
        monitorGlow.intensity  += ((isNightMode ? 3.20 + Math.sin(clockTime * 2.2) * 0.12 : 0.95) - monitorGlow.intensity)  * lf;
        rimBackLight.intensity += ((isNightMode ? 3.40 : 1.65) - rimBackLight.intensity) * lf;
        sunbeamMat.opacity     += ((isNightMode ? 0.00 : 0.14) - sunbeamMat.opacity)    * lf;
        coneMat.uniforms.uOpacity.value += ((isNightMode ? 0.34 : 0.07) - coneMat.uniforms.uOpacity.value) * lf;

        // Retro Handheld gentle charm sway + tactile bounce when clicked!
        mascotBounce = Math.max(0, mascotBounce - dt * 1.6);
        const hopY = Math.sin(mascotBounce * Math.PI) * 0.12;
        consoleGroup.position.y = 0.23 + hopY;
        charmPivot.rotation.z = Math.sin(clockTime * 1.8) * 0.08 + Math.sin(mascotBounce * Math.PI * 3) * 0.22;
        matLampBulb.emissiveIntensity = isNightMode ? 4.2 : 2.2;
        if ('environmentIntensity' in scene) {
            scene.environmentIntensity += ((isNightMode ? 0.22 : 0.92) - scene.environmentIntensity) * lf;
        }

        // Blender-Smooth Critically-Damped Spring Cat Animation + Bezier Curved Strolls + 4-Beat Feline Gait!
        catPhaseTimer += dt;
        const wp = CAT_WAYPOINTS[catWpIdx];
        let tgtStand = 0, tgtYaw = wp.restYaw, tgtSx = 0.94, tgtSy = 1.0, tgtSz = 0.96, tgtBodyPitch = 0;
        let tgtHeadY = 0.242, tgtHeadPitch = -0.02, tgtHeadYaw = 0, tgtHeadRoll = 0.04;
        let tgtEye = 0.85, tgtTailYaw = 0.14, tgtTailPitch = 0.0, tgtSwish = 0.18, tgtKnead = 0, sniffAmt = 0;
        let isWalking = false, walkSpeedNorm = 0;

        if (catPhase === 'rest') {
            if (wp.mode === 'nap_loaf') {
                tgtSx = 1.06; tgtSy = 0.88; tgtSz = 1.04; tgtHeadY = 0.218; tgtHeadPitch = 0.16; tgtHeadRoll = 0.16; tgtEye = 1.0; tgtSwish = 0.05;
            } else if (wp.mode === 'window_gaze') {
                tgtEye = 0.0; tgtHeadPitch = -0.08; tgtHeadYaw = Math.sin(clockTime * 0.85) * 0.18; tgtHeadRoll = -0.05; tgtSwish = 0.22;
            } else if (wp.mode === 'curious_sniff') {
                sniffAmt = 1.0;
                tgtEye = 0.0; tgtHeadPitch = -0.04 + Math.sin(clockTime * 3.8) * 0.025;
                tgtHeadYaw = Math.sin(clockTime * 1.15) * 0.26; tgtHeadRoll = Math.sin(clockTime * 0.95) * 0.15; tgtSwish = 0.24;
            } else if (wp.mode === 'knead_biscuits') {
                tgtKnead = 1.0; tgtEye = 1.0;
                tgtHeadPitch = 0.08 + Math.sin(clockTime * 4.8) * 0.04;
                tgtHeadRoll = Math.sin(clockTime * 2.4) * 0.08;
                tgtSy = 0.98 + Math.sin(clockTime * 4.8) * 0.025;
                tgtSwish = 0.16;
            } else if (wp.mode === 'playful_stretch') {
                const u = Math.min(1, catPhaseTimer / wp.hold);
                const stWave = Math.sin(u * Math.PI);
                tgtStand = 1.0; tgtBodyPitch = stWave * 0.22; tgtSz = 1.0 + stWave * 0.15; tgtHeadPitch = -stWave * 0.20;
                tgtTailPitch = 0.26 + stWave * 0.36; tgtEye = stWave > 0.28 ? 1.0 : 0.0; tgtSwish = 0.15;
            }
            if (catPhaseTimer >= wp.hold) {
                catPhase = 'rise'; catPhaseTimer = 0;
                catWpIdx = (catWpIdx + 1) % CAT_WAYPOINTS.length;
                startCatWalkTo(CAT_WAYPOINTS[catWpIdx]);
            }
        } else if (catPhase === 'rise') {
            tgtStand = 1; tgtHeadY = 0.242; tgtEye = 0.0; tgtTailPitch = 0.26; tgtSwish = 0.24;
            const dx = catPath.cx - catPath.p0x;
            const dz = catPath.cz - catPath.p0z;
            const desiredYaw = Math.atan2(dx, dz);
            let leadDiff = desiredYaw - catCur.yaw;
            while (leadDiff >  Math.PI) leadDiff -= Math.PI * 2;
            while (leadDiff < -Math.PI) leadDiff += Math.PI * 2;
            tgtHeadYaw = Math.max(-0.40, Math.min(0.40, leadDiff * 0.6));
            tgtYaw = desiredYaw;
            if (catPhaseTimer >= 0.68) { catPhase = 'walk'; catPhaseTimer = 0; }
        } else if (catPhase === 'walk') {
            isWalking = true;
            tgtStand = 1; tgtHeadY = 0.242; tgtHeadPitch = -0.04; tgtHeadRoll = 0; tgtEye = 0.0; tgtTailYaw = 0; tgtTailPitch = 0.34; tgtSwish = 0.26;
            catPath.t = Math.min(1, catPath.t + dt / catPath.dur);
            // Smooth cubic ease-in-out progress along curved Quadratic Bezier path!
            const s = catPath.t * catPath.t * (3 - 2 * catPath.t);
            const oms = 1 - s;
            catCur.px = oms * oms * catPath.p0x + 2 * oms * s * catPath.cx + s * s * catPath.p1x;
            catCur.pz = oms * oms * catPath.p0z + 2 * oms * s * catPath.cz + s * s * catPath.p1z;
            // Tangent direction along Bezier curve
            const tx = 2 * oms * (catPath.cx - catPath.p0x) + 2 * s * (catPath.p1x - catPath.cx);
            const tz = 2 * oms * (catPath.cz - catPath.p0z) + 2 * s * (catPath.p1z - catPath.cz);
            tgtYaw = Math.atan2(tx, tz);
            // Smooth bell-shaped walk speed curve (starts gentle, peaks mid-stride, brakes softly!)
            walkSpeedNorm = Math.sin(catPath.t * Math.PI);
            catWalkCycle += dt * (4.2 + walkSpeedNorm * 6.2);
            // Subtle head look into curve
            let curveLead = tgtYaw - catCur.yaw;
            while (curveLead >  Math.PI) curveLead -= Math.PI * 2;
            while (curveLead < -Math.PI) curveLead += Math.PI * 2;
            tgtHeadYaw = Math.max(-0.28, Math.min(0.28, curveLead * 0.75));
            if (catPath.t >= 1) { catPhase = 'settle'; catPhaseTimer = 0; }
        } else if (catPhase === 'settle') {
            tgtStand = (wp.mode === 'playful_stretch') ? 1 : 0;
            tgtYaw = wp.restYaw; tgtHeadY = 0.242;
            tgtEye = (wp.mode === 'window_gaze' || wp.mode === 'curious_sniff') ? 0.0 : 0.85;
            if (catPhaseTimer >= 0.80) { catPhase = 'rest'; catPhaseTimer = 0; }
        }

        // Shortest-angle smooth yaw steering
        let dyaw = tgtYaw - catCur.yaw;
        while (dyaw >  Math.PI) dyaw -= Math.PI * 2;
        while (dyaw < -Math.PI) dyaw += Math.PI * 2;
        catCur.yaw += dyaw * Math.min(1, dt * (isWalking ? 5.2 : 2.8));

        // Critically-damped springs tuned for calm, weighted Blender animation (zero cartoony bounce!)
        catCur.stand     = Math.max(0, Math.min(1, stepSpring(catSp.stand, tgtStand, 3.8, dt)));
        catCur.headPitch = stepSpring(catSp.headPitch, tgtHeadPitch, 4.2, dt);
        catCur.headYaw   = stepSpring(catSp.headYaw,   tgtHeadYaw,   3.8, dt);
        catCur.headRoll  = stepSpring(catSp.headRoll,  tgtHeadRoll,  3.8, dt);
        catCur.bodyPitch = stepSpring(catSp.bodyPitch, tgtBodyPitch, 4.0, dt);

        const catLerp = Math.min(1, dt * 2.8);
        catCur.bodySx    += (tgtSx        - catCur.bodySx)    * catLerp;
        catCur.bodySy    += (tgtSy        - catCur.bodySy)    * catLerp;
        catCur.bodySz    += (tgtSz        - catCur.bodySz)    * catLerp;
        catCur.headY     += (tgtHeadY     - catCur.headY)     * catLerp;
        catCur.tailYaw   += (tgtTailYaw   - catCur.tailYaw)   * catLerp;
        catCur.tailPitch += (tgtTailPitch - catCur.tailPitch) * catLerp;
        catCur.swish     += (tgtSwish     - catCur.swish)     * catLerp;
        catCur.kneadAmt  += (tgtKnead     - catCur.kneadAmt)  * Math.min(1, dt * 3.2);

        catPetBoost = Math.max(0, catPetBoost - dt * 1.15);
        const breath = Math.sin(clockTime * 1.45);
        const petBounce = Math.sin(catPetBoost * Math.PI);
        // Smooth velvet feline glide (cosine micro-bob — ZERO spiky V-bounce!)
        const walkGlide = isWalking ? (1 - Math.cos(catWalkCycle * 2)) * (0.0018 + walkSpeedNorm * 0.0022) : 0;
        const walkSway  = isWalking ? Math.sin(catWalkCycle) * (0.010 + walkSpeedNorm * 0.012) : 0;

        catRoot.position.set(catCur.px, 0.22 + walkGlide + petBounce * 0.018, catCur.pz);
        catRoot.rotation.y = catCur.yaw;
        catAo.position.set(catCur.px, 0.229, catCur.pz);

        // Unified seamless Sit ↔ Stand body morph (smooth curved spine from head to rump!)
        const st = catCur.stand * catCur.stand * (3 - 2 * catCur.stand);
        const lerpS = (a, b) => a + (b - a) * st;
        catTorso.position.set(0, lerpS(0, 0.072), lerpS(0, -0.042));
        catTorso.rotation.x = lerpS(0, 0.06);
        catTorso.scale.set(
            (catCur.bodySx + breath * 0.008 + petBounce * 0.025) * lerpS(1, 0.88),
            (catCur.bodySy + breath * 0.010 - petBounce * 0.020) * lerpS(1, 0.78),
            (catCur.bodySz + breath * 0.008) * lerpS(1, 1.18)
        );
        catHaunches.forEach(hh => {
            const k = lerpS(1, 0.54);
            hh.m.scale.set(0.72 * k, 0.95 * k, 1.12 * k);
            hh.m.position.set(hh.s * lerpS(0.114, 0.064), lerpS(0.086, 0.112), -0.04);
        });

        // True Biological 4-Beat Feline Walk Cycle + Cleanly Visible Sitting Front Legs + Retracting Hind Pads!
        const frontPhases = [0.55 * Math.PI, 1.55 * Math.PI];
        frontLegs.forEach((L, i) => {
            const phase = catWalkCycle + frontPhases[i];
            const swing = isWalking ? Math.sin(phase) * (0.14 + walkSpeedNorm * 0.16) : 0;
            const lift  = isWalking ? Math.pow(Math.max(0, Math.sin(phase)), 1.5) * (0.012 + walkSpeedNorm * 0.012) : 0;
            const shY = lerpS(0.174, 0.176);
            // Gentle soft biscuit-kneading paw taps when sitting!
            const kp = clockTime * 3.6 + i * Math.PI;
            const kneadLift = catCur.kneadAmt * Math.max(0, Math.sin(kp)) * 0.014;
            const kneadCurl = catCur.kneadAmt * Math.max(0, Math.sin(kp)) * -0.12;
            L.pivot.position.set(L.s * lerpS(0.056, 0.058), shY + lift + kneadLift, lerpS(0.118, 0.082) + kneadLift * 0.3);
            L.pivot.rotation.set(lerpS(-0.10, 0) + swing + kneadCurl, 0, L.s * lerpS(0.04, 0.0));
            setCatLegLen(L, shY / LEG_L);
        });
        const hindPhases = [Math.PI, 0];
        hindLegs.forEach((L, i) => {
            const phase = catWalkCycle + hindPhases[i];
            const swing = isWalking ? Math.sin(phase) * (0.13 + walkSpeedNorm * 0.15) : 0;
            const lift  = isWalking ? Math.pow(Math.max(0, Math.sin(phase)), 1.5) * (0.010 + walkSpeedNorm * 0.012) : 0;
            const hipY = lerpS(0.044, 0.172);
            L.pivot.position.set(L.s * lerpS(0.122, 0.064), hipY + lift, lerpS(0.015, -0.118));
            L.pivot.rotation.set(lerpS(-1.52, 0) + swing, L.s * lerpS(0.35, 0), 0);
            setCatLegLen(L, lerpS(0.46, hipY / LEG_L));
            // Retract pink paw beans cleanly when standing so zero pink pokes under feet!
            const padVis = Math.max(0.001, 1 - st * 1.6);
            L.padG.visible = padVis > 0.02;
            L.padG.scale.setScalar(padVis);
        });

        // Head (serene stabilization) & Flush-Fitting Adaptive Neck Collar (ZERO floating gap!)
        const headPosY = catCur.headY + breath * 0.004;
        const headPosZ = lerpS(0.012, 0.078);
        catHead.position.set(0, headPosY, headPosZ);
        const idleLook = (catPhase === 'rest' && wp.mode === 'happy_sit') ? Math.sin(clockTime * 0.55) * 0.07 : 0;
        catHead.rotation.set(
            catCur.headPitch,
            catCur.headYaw + idleLook,
            catCur.headRoll - walkSway * 0.5 + Math.sin(clockTime * 1.0) * 0.010
        );
        catHead.scale.set(1 + petBounce * 0.025, 1 - petBounce * 0.018, 1);
        catNose.position.y = 0.19 + sniffAmt * Math.sin(clockTime * 12) * 0.0022;

        // Collar seamlessly adapts radius & hugs the neck crease in BOTH sit & stand!
        const collarScale = lerpS(0.96, 0.76);
        collarPivot.position.set(0, lerpS(headPosY + 0.002, headPosY + 0.006), lerpS(headPosZ, headPosZ - 0.020));
        collarPivot.rotation.x = lerpS(0.16, 0.36);
        collarRing.scale.set(collarScale, 0.86 * collarScale, 1.0);
        bellPivot.position.set(0, -0.016, COLLAR_R * 0.86 * collarScale + 0.008);
        bellPivot.rotation.z = Math.sin(clockTime * 2.6) * 0.025 + walkSway * 3.8 + Math.sin(catPetBoost * Math.PI * 3) * 0.28;

        // Tail anchor tracks rump cleanly in both sit & stand without inheriting torso distortion!
        catTailPivot.position.set(0, lerpS(0.068, 0.135), lerpS(-0.125, -0.178));

        catBodyGroup.rotation.set(catCur.bodyPitch + (isWalking ? Math.sin(catWalkCycle * 2) * 0.008 : 0), 0, walkSway);
        furLightU.value += ((isNightMode ? 0.4 : 1.0) - furLightU.value) * lf;

        // Smooth Analog Squash-Blink Transition
        const blinkCycle = (clockTime * 0.72) % 3.6;
        const blinkPulse = (blinkCycle > 3.42) ? Math.sin(((blinkCycle - 3.42) / 0.18) * Math.PI) : 0;
        const wantClosed = Math.min(1, Math.max(tgtEye, blinkPulse, catPetBoost * 0.95));
        const eyeClose = Math.max(0, Math.min(1, stepSpring(catSp.eyeBlink, wantClosed, 14.0, dt)));
        const openScale = Math.max(0.001, 1 - eyeClose * 1.6);
        const squintScale = Math.max(0.001, (eyeClose - 0.35) / 0.65);
        awakeEyes.forEach(eg => { eg.visible = openScale > 0.04; eg.scale.set(1, openScale, 1); });
        happySquints.forEach(sq => { sq.visible = squintScale > 0.04; sq.scale.set(1, squintScale, 1); });

        // Soft Plush Ear Radar Twitches
        const twitchL = Math.pow(Math.max(0, Math.sin(clockTime * 1.7 + 0.5)), 28) * 0.15 + petBounce * 0.09;
        const twitchR = Math.pow(Math.max(0, Math.sin(clockTime * 1.4 + 2.1)), 30) * 0.12 + petBounce * 0.08;
        catEars[0].pivot.rotation.z = catEars[0].baseZ - twitchL;
        catEars[1].pivot.rotation.z = catEars[1].baseZ + twitchR;

        // True 5-Joint Traveling S-Wave Cat Tail Wag (fluid organic lag from base to caramel tip!)
        const tailSpeed = 2.1 + (isWalking ? 1.4 : 0) + catPetBoost * 3.0;
        const baseCurlY = lerpS(0.42, 0.0); // Curled neatly to left side when sitting, centered behind when walking!
        const baseCurlX = lerpS(0.18, 0.34) + catCur.tailPitch * 0.45;
        tailJoints.forEach((j, idx) => {
            const phase = clockTime * tailSpeed - idx * 0.68;
            const wagAmp = (catCur.swish + catPetBoost * 0.18) * (0.48 + idx * 0.24);
            const curlSide = (idx === 0 ? baseCurlY : baseCurlY * 0.35) + catCur.tailYaw * 0.18;
            j.rotation.y = curlSide + Math.sin(phase) * wagAmp;
            j.rotation.x = (idx === 0 ? baseCurlX : 0.26 + idx * 0.06) + Math.cos(phase * 0.75) * 0.05;
        });

        // Subtle Sunbeam Dust Motes Drifting Gently Through Afternoon Window Light
        dustMotes.position.y = Math.sin(clockTime * 0.52) * 0.09;
        dustMotes.position.x = Math.cos(clockTime * 0.36) * 0.06;
        dustMotes.rotation.y = clockTime * 0.018;

        // Multi-Axis Organic Window-Draft Botanical Sway
        plantLeaves.forEach((l, i) => {
            l.mesh.rotation.z = l.baseRz + Math.sin(clockTime * 1.05 + i * 0.85) * 0.024 + Math.cos(clockTime * 0.62 + i) * 0.008;
            l.mesh.rotation.x = Math.sin(clockTime * 0.88 + i * 1.15) * 0.016;
        });

        mugSteamBoost = Math.max(0, mugSteamBoost - dt * 0.55);
        steamUniforms.uTime.value = clockTime;
        steamUniforms.uBoost.value = mugSteamBoost;

        if (bassPulse > 0.005) {
            bassPulse *= 0.92;
            const b = 1 + Math.sin(clockTime * 34) * bassPulse * 0.24;
            wooferRing.scale.set(b, b, 1);
            speakerGroup.scale.setScalar(1 + bassPulse * 0.05);
        } else {
            wooferRing.scale.set(1, 1, 1);
            speakerGroup.scale.setScalar(1);
        }

        if (Math.floor(clockTime * 10) !== Math.floor((clockTime - dt) * 10)) {
            drawMonitorOS(clockTime);
            drawScenicSky(clockTime);
        }

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(animate);
    }

    // Boost anisotropic filtering on all Hero 3D textures for razor-sharp angled typography & details
    const heroMaxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy ? renderer.capabilities.getMaxAnisotropy() : 4);
    scene.traverse((obj) => {
        if (!obj.isMesh || !obj.material) return;
        const mats = Array.isArray(obj.material) ? obj.material : [obj.material];
        mats.forEach((m) => {
            ['map', 'bumpMap', 'roughnessMap', 'emissiveMap'].forEach((k) => {
                if (m[k] && m[k].isTexture) {
                    m[k].anisotropy = heroMaxAniso;
                    m[k].needsUpdate = true;
                }
            });
        });
    });

    // Position camera at initial upper-pegboard elevation for the pre-warm frame so PORTOFOLIO opens directly on the extended blue pegboard!
    {
        const invInit = 1 - curCoverP;
        const initLiftY = invInit * 4.75;
        camera.position.set(curCamPos.x, curCamPos.y + initLiftY, curCamPos.z - invInit * 0.55);
        camera.lookAt(curCamLook.x, curCamLook.y + initLiftY + invInit * 0.28, curCamLook.z);
    }
    // Render 1 pre-warm frame so Hero 3D is 100% painted behind the splash, then signal Splash Screen to start its 120fps choreography!
    renderer.render(scene, camera);
    window.__kapHeroReady = true;
    window.dispatchEvent(new CustomEvent('kap:hero-ready'));
    function resumeHeroLoop() {
        if (isVisible && !rafId && !window.__kapSplashActive) {
            lastTs = performance.now();
            rafId = requestAnimationFrame(animate);
        }
    }
    if (!window.__kapSplashActive) {
        rafId = requestAnimationFrame(animate);
    } else {
        window.addEventListener('kap:splash-exiting', resumeHeroLoop, { once: true });
        window.addEventListener('kap:splash-done', resumeHeroLoop, { once: true });
        setTimeout(() => { window.__kapSplashActive = false; resumeHeroLoop(); }, 7500);
    }

    if (typeof IntersectionObserver !== 'undefined') {
        new IntersectionObserver((entries) => {
            isVisible = entries[0].isIntersecting;
            resumeHeroLoop();
        }, { threshold: 0.02 }).observe(wrap);
    }
})();
</script>
@include('components.landing.kap-retro-game')
