{{-- resources/views/components/landing/contact-flatlay-3d.blade.php --}}
{{-- Hero-United Chunky Blender-Clay 3D Flat-Lay Contact Studio (Same Cozy Retro Art Style + Dramatic Low-Angle Shadows!) --}}
<style>
    .contact-flatlay-section {
        position: relative;
        min-height: 108svh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 120px 24px 104px;
        /* Distinct Textured Powder-Blue Studio Desk + Warm Upper-Left Sunlight Wash */
        border-top: 2px solid #1C1829;
        background-color: #C7DAF4;
        background-image:
            radial-gradient(circle at 14% 16%, rgba(255, 229, 102, 0.24) 0%, rgba(255, 229, 102, 0.07) 30%, rgba(255, 229, 102, 0) 56%),
            radial-gradient(rgba(28, 38, 72, 0.065) 1px, transparent 1px),
            linear-gradient(180deg, #CFE0F7 0%, #C5D8F4 55%, #BDD2F0 100%);
        background-size: 100% 100%, 16px 16px, 100% 100%;
        perspective: 1500px;
        overflow: hidden;
    }
    /* Fine Tactile Matte-Paper / Studio Felt Film Grain Overlay on Desk */
    .contact-flatlay-section::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        opacity: 0.36;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.62'/%3E%3C/svg%3E");
        mix-blend-mode: multiply;
    }

    /* Full-Bleed Three.js Hero-Art-Style Textured Desk + Chunky Retro Props */
    .contact-flatlay-canvas {
        position: absolute;
        inset: 0;
        width: 100% !important;
        height: 100% !important;
        z-index: 1;
        display: block;
    }

    /* Tactile Diagonally-Placed Retro OS Window Card (Matches Hero CRT OS + Shadow Falls Lower-Right!) */
    .contact-board-wrap {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 650px;
        transform: rotateX(12deg) rotateY(2deg) rotateZ(-5.5deg);
        transform-style: preserve-3d;
        transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }
    .contact-board-wrap:hover {
        transform: rotateX(8deg) rotateY(1deg) rotateZ(-3deg) translateY(-3px);
    }

    /* Chunky Retro Beige-Cream Plastic Bezel Frame Peeking Underneath (Exact Hero CRT Color!) */
    .contact-board-under {
        position: absolute;
        inset: -12px -13px -13px -12px;
        border-radius: 22px;
        background: linear-gradient(145deg, #F4ECDE 0%, #E7DEC9 100%);
        border: 2px solid #D5CBB6;
        transform: rotate(2.8deg) translateZ(-12px);
        box-shadow: 24px 32px 52px rgba(42, 34, 78, 0.30), 8px 12px 18px rgba(42, 34, 78, 0.16);
        z-index: 0;
        pointer-events: none;
    }

    /* Classic Retro OS Window Card (`CONTACT_DESK.sys` — United with Hero CRT Screen!) */
    .contact-board-card {
        position: relative;
        z-index: 2;
        pointer-events: auto;
        border-radius: 14px;
        background: #F4F2EE;
        border: 2.2px solid #1C1829;
        box-shadow:
            6px 6px 0 #1C1829,
            22px 28px 46px rgba(42, 34, 78, 0.26);
        overflow: hidden;
        text-align: left;
    }

    /* Retro OS Titlebar */
    .contact-os-titlebar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 16px;
        background: #E9E6E0;
        border-bottom: 2px solid #1C1829;
    }
    .contact-os-close {
        width: 15px;
        height: 15px;
        border: 1.8px solid #1C1829;
        background: #F4F2EE;
        flex-shrink: 0;
    }
    .contact-os-lines {
        flex: 1;
        height: 10px;
        background: repeating-linear-gradient(
            to bottom,
            rgba(28, 24, 41, 0.28) 0px,
            rgba(28, 24, 41, 0.28) 1.5px,
            transparent 1.5px,
            transparent 4px
        );
    }
    .contact-os-filename {
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: #1C1829;
        white-space: nowrap;
    }
    .contact-os-dots {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
    }
    .contact-os-dots span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        border: 1.4px solid #1C1829;
    }

    .contact-board-inner {
        position: relative;
        z-index: 2;
        padding: 30px 36px 32px;
        background-image: radial-gradient(rgba(28, 24, 41, 0.10) 1px, transparent 1px);
        background-size: 18px 18px;
    }
    .contact-os-meta {
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.8px;
        color: #6B637E;
        margin-bottom: 14px;
        text-transform: uppercase;
    }

    .contact-flat-h {
        font-family: 'Syne', sans-serif;
        font-size: clamp(28px, 3.6vw, 44px);
        font-weight: 800;
        letter-spacing: -1.6px;
        line-height: 1.08;
        color: #1C1829;
        margin-bottom: 14px;
    }
    .contact-flat-h .hl-yellow {
        display: inline-block;
        background: #FFE566;
        color: #1C1829;
        padding: 0 10px 3px;
        border-radius: 3px;
    }
    .contact-flat-sub {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        line-height: 1.6;
        color: #4A435C;
        max-width: 455px;
        margin: 0 0 24px;
    }

    .contact-flat-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
    }
    .contact-flat-links .clink {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 6px;
        font-family: 'Syne', sans-serif;
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none;
        border: 1.8px solid #1C1829;
        transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.18s ease, background 0.18s ease;
    }
    .contact-flat-links .clink-main {
        background: #1C1829;
        color: #FFFFFF;
        box-shadow: 3px 3px 0 #FFE566;
    }
    .contact-flat-links .clink-main:hover {
        transform: translate(-1px, -1px);
        background: #2E67C8;
        box-shadow: 4px 4px 0 #1C1829;
    }
    .contact-flat-links .clink-soft {
        background: #FFFFFF;
        color: #1C1829;
        box-shadow: 2px 2px 0 rgba(28, 24, 41, 0.22);
    }
    .contact-flat-links .clink-soft:hover {
        transform: translate(-1px, -1px);
        background: #FFE566;
        box-shadow: 3px 3px 0 #1C1829;
    }

    @media (max-width: 768px), (orientation: portrait) and (max-width: 1120px) {
        .contact-flatlay-section { padding: 92px 24px 80px; min-height: auto; }
        .contact-board-wrap { transform: rotate(0deg); width: min(560px, 100%); }
        .contact-board-inner { padding: 28px 24px 30px; }
        .contact-flat-links { gap: 8px; }
    }

    /* Cozy Midnight Dark Mode for 3D Contact Flat-Lay Desk */
    body.site-dark .contact-flatlay-section {
        border-top-color: rgba(255, 255, 255, 0.14);
        background-color: #151A2C;
        background-image:
            radial-gradient(circle at 14% 16%, rgba(255, 229, 102, 0.14) 0%, rgba(255, 229, 102, 0.04) 30%, rgba(255, 229, 102, 0) 56%),
            radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
            linear-gradient(180deg, #171D31 0%, #131829 55%, #0F1322 100%);
    }
    body.site-dark .contact-flatlay-section::after {
        opacity: 0.12;
        mix-blend-mode: overlay;
    }
    body.site-dark .contact-board-under {
        background: linear-gradient(145deg, #272D45 0%, #1E2338 100%);
        border-color: rgba(255, 255, 255, 0.12);
    }
    body.site-dark .contact-board-card {
        background: #1B2033;
        border-color: rgba(255, 255, 255, 0.22);
        box-shadow: 6px 6px 0 #0B0E18, 22px 28px 48px rgba(0, 0, 0, 0.48);
    }
    body.site-dark .contact-os-titlebar {
        background: #151929;
        border-bottom-color: rgba(255, 255, 255, 0.16);
    }
    body.site-dark .contact-os-close {
        border-color: rgba(255, 255, 255, 0.45);
        background: #1B2033;
    }
    body.site-dark .contact-os-lines {
        background: repeating-linear-gradient(
            to bottom,
            rgba(255, 255, 255, 0.22) 0px,
            rgba(255, 255, 255, 0.22) 1.5px,
            transparent 1.5px,
            transparent 4px
        );
    }
    body.site-dark .contact-os-filename { color: #F4F7FC; }
    body.site-dark .contact-board-inner {
        background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
    }
    body.site-dark .contact-os-meta { color: #74B9FF; }
    body.site-dark .contact-flat-h { color: #F4F7FC; }
    body.site-dark .contact-flat-h .hl-yellow {
        background: rgba(255, 229, 102, 0.16);
        color: #FFE566;
        border: 1px solid rgba(255, 229, 102, 0.30);
    }
    body.site-dark .contact-flat-sub { color: #A6B0C8; }
    body.site-dark .contact-flat-links .clink-main {
        background: #F4F7FC;
        color: #141220;
        border-color: #F4F7FC;
        box-shadow: 3px 3px 0 #2E67C8;
    }
    body.site-dark .contact-flat-links .clink-main:hover {
        background: #FFE566;
        border-color: #FFE566;
        color: #141220;
    }
    body.site-dark .contact-flat-links .clink-soft {
        background: rgba(255, 255, 255, 0.07);
        color: #F4F7FC;
        border-color: rgba(255, 255, 255, 0.18);
        box-shadow: 2px 2px 0 rgba(0, 0, 0, 0.35);
    }
    body.site-dark .contact-flat-links .clink-soft:hover {
        background: #FFE566;
        color: #141220;
        border-color: #FFE566;
    }
</style>

<section class="contact-flatlay-section" id="contact" aria-label="Contact">
    {{-- Full-Bleed Hero-Art-Style 3D Textured Desk + Chunky Retro Studio Props --}}
    <canvas class="contact-flatlay-canvas" id="contactFlatlayCanvas" aria-hidden="true"></canvas>

    {{-- Centerpiece Classic Retro OS Contact Window (`CONTACT_DESK.sys`) --}}
    <div class="contact-board-wrap reveal-item" style="--delay: 1;">
        <div class="contact-board-under" aria-hidden="true"></div>
        <div class="contact-board-card">
            <div class="contact-os-titlebar" aria-hidden="true">
                <span class="contact-os-close"></span>
                <span class="contact-os-lines"></span>
                <span class="contact-os-filename">CONTACT_DESK.sys</span>
                <span class="contact-os-lines"></span>
                <span class="contact-os-dots">
                    <span style="background:#FF6B9E;"></span>
                    <span style="background:#FFD84D;"></span>
                    <span style="background:#39A975;"></span>
                </span>
            </div>
            <div class="contact-board-inner">
                <h2 class="contact-flat-h">
                    Let's make something<br><span class="hl-yellow">unforgettable.</span>
                </h2>
                <p class="contact-flat-sub">
                    Whether it's a full brand identity, a motion piece, or a web app —
                    I'm here for it. Let's talk about what you're building.
                </p>
                <div class="contact-flat-links">
                    <a href="mailto:{{ $settings['email'] ?? 'hello@youremail.com' }}" class="clink clink-main">SEND EMAIL ↗</a>
                    <a href="{{ $settings['behance'] ?? 'https://behance.net' }}"  target="_blank" rel="noopener" class="clink clink-soft">Behance</a>
                    <a href="{{ $settings['linkedin'] ?? 'https://linkedin.com' }}" target="_blank" rel="noopener" class="clink clink-soft">LinkedIn</a>
                    <a href="{{ $settings['instagram'] ?? 'https://instagram.com' }}" target="_blank" rel="noopener" class="clink clink-soft">Instagram</a>
                    <a href="{{ $settings['dribbble'] ?? 'https://dribbble.com' }}"  target="_blank" rel="noopener" class="clink clink-soft">Dribbble</a>
                    @if(!empty($settings['github']) && $settings['github'] !== '#')
                        <a href="{{ $settings['github'] }}" target="_blank" rel="noopener" class="clink clink-soft">GitHub</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('contact');
    const canvas  = document.getElementById('contactFlatlayCanvas');
    if (!section || !canvas || typeof THREE === 'undefined') return;

    // Defer heavy Contact Flat-Lay WebGL build until AFTER the Splash Screen finishes or user scrolls near Contact (zero splash lag!)
    let contactBooted = false;
    function bootContact3D() {
        if (contactBooted) return;
        contactBooted = true;
        initContact3D();
    }
    if (window.__kapSplashActive) {
        window.addEventListener('kap:splash-done', () => {
            setTimeout(() => {
                if ('requestIdleCallback' in window) requestIdleCallback(bootContact3D, { timeout: 1200 });
                else bootContact3D();
            }, 650);
        }, { once: true });
        if ('IntersectionObserver' in window) {
            const bootIo = new IntersectionObserver((entries) => {
                if (entries[0]?.isIntersecting) { bootIo.disconnect(); bootContact3D(); }
            }, { rootMargin: '500px 0px' });
            bootIo.observe(section);
        }
        setTimeout(bootContact3D, 8400);
    } else {
        bootContact3D();
    }

    function initContact3D() {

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

    // Blender-Cycles 3-Softbox Studio HDRI (Crisp Reflections + Deep Tactile Contrast!)
    {
        const pmrem = new THREE.PMREMGenerator(renderer);
        const envScene = new THREE.Scene();
        envScene.background = new THREE.Color(0x262238);
        const sunWin = new THREE.Mesh(new THREE.PlaneGeometry(22, 16), new THREE.MeshBasicMaterial({ color: 0xFFF5DF, side: THREE.DoubleSide }));
        sunWin.position.set(-14, 10, -6); sunWin.lookAt(0, 0, 0); envScene.add(sunWin);
        const topBounce = new THREE.Mesh(new THREE.PlaneGeometry(16, 16), new THREE.MeshBasicMaterial({ color: 0xEEF4FF, side: THREE.DoubleSide }));
        topBounce.position.set(0, 15, 0); topBounce.lookAt(0, 0, 0); envScene.add(topBounce);
        const coolSky = new THREE.Mesh(new THREE.PlaneGeometry(16, 16), new THREE.MeshBasicMaterial({ color: 0xA8C8FF, side: THREE.DoubleSide }));
        coolSky.position.set(12, 10, 8); coolSky.lookAt(0, 0, 0); envScene.add(coolSky);
        scene.environment = pmrem.fromScene(envScene, 0.032).texture;
        pmrem.dispose();
    }

    // High-Angle Editorial Flat-Lay Camera (Pulled back slightly so ALL 7 props sit 100% inside frame with zero slicing!)
    const camera = new THREE.PerspectiveCamera(31, 1, 0.1, 70);
    camera.position.set(1.1, 15.2, 5.4);
    camera.lookAt(0, 0, 0.1);

    // Sculpted Warm Key Sunlight from Upper-Left -> Rich Velvety Indigo Shadows to Lower-Right!
    const hemiLight = new THREE.HemisphereLight(0xFFFDF8, 0x7A74A8, 0.36);
    scene.add(hemiLight);

    const sunLight = new THREE.DirectionalLight(0xFFF0D4, 2.45);
    sunLight.position.set(-10.2, 8.2, -5.0);
    sunLight.castShadow = true;
    sunLight.shadow.mapSize.set(2048, 2048);
    sunLight.shadow.camera.near = 2.0;
    sunLight.shadow.camera.far = 38.0;
    sunLight.shadow.camera.left = -13.5;
    sunLight.shadow.camera.right = 13.5;
    sunLight.shadow.camera.top = 9.5;
    sunLight.shadow.camera.bottom = -9.5;
    sunLight.shadow.bias = -0.00025;
    sunLight.shadow.normalBias = 0.015;
    sunLight.shadow.radius = 2.8;
    scene.add(sunLight);

    const fillRim = new THREE.DirectionalLight(0xB4D2FF, 0.72);
    fillRim.position.set(9.0, 6.5, 6.0);
    scene.add(fillRim);

    // Cozy Overhead Warm Desk Lamp Spot in Dark Mode (Controlled decay 0.35 so warm tungsten pool visibly lights the props!)
    const contactDeskSpot = new THREE.SpotLight(0xFFE2A8, 0, 34, Math.PI / 3.0, 0.84, 0.35);
    contactDeskSpot.position.set(-2.5, 13.5, -1.2);
    contactDeskSpot.target.position.set(0, 0, 0.2);
    scene.add(contactDeskSpot);
    scene.add(contactDeskSpot.target);

    let contactLcdMat   = null;
    let contactLedMat   = null;
    let contactLcdLight = null;
    let deskShadowMat   = null;
    const steamUniforms = { uTime: { value: 0 } };

    // Sync Contact Flat-Lay 3D Lighting, HDRI Reflections, Shadows & Handheld LCD Glow with Global Dark Mode!
    function applyContactTheme(isDark) {
        if ('environmentIntensity' in scene) {
            scene.environmentIntensity = isDark ? 0.46 : 0.94;
        }
        if (isDark) {
            renderer.toneMappingExposure = 0.94;
            hemiLight.color.setHex(0x8FA9EB);
            hemiLight.groundColor.setHex(0x161D36);
            hemiLight.intensity = 0.34;
            sunLight.color.setHex(0xFFE2AA);
            sunLight.intensity = 1.90;
            sunLight.shadow.radius = 3.6;
            fillRim.color.setHex(0x76A4FF);
            fillRim.intensity = 1.18;
            contactDeskSpot.intensity = 2.6;
            if (deskShadowMat) { deskShadowMat.color.setHex(0x050814); deskShadowMat.opacity = 0.38; }
            if (contactLcdMat) contactLcdMat.emissiveIntensity = 0.72;
            if (contactLedMat) contactLedMat.emissiveIntensity = 2.5;
            if (contactLcdLight) contactLcdLight.intensity = 1.35;
        } else {
            renderer.toneMappingExposure = 1.00;
            hemiLight.color.setHex(0xFFFDF8);
            hemiLight.groundColor.setHex(0x7A74A8);
            hemiLight.intensity = 0.36;
            sunLight.color.setHex(0xFFF0D4);
            sunLight.intensity = 2.45;
            sunLight.shadow.radius = 2.8;
            fillRim.color.setHex(0xB4D2FF);
            fillRim.intensity = 0.72;
            contactDeskSpot.intensity = 0;
            if (deskShadowMat) { deskShadowMat.color.setHex(0x222A54); deskShadowMat.opacity = 0.26; }
            if (contactLcdMat) contactLcdMat.emissiveIntensity = 0.14;
            if (contactLedMat) contactLedMat.emissiveIntensity = 1.1;
            if (contactLcdLight) contactLcdLight.intensity = 0;
        }
    }
    applyContactTheme(document.body.classList.contains('site-dark'));
    window.addEventListener('kap:theme-change', function (e) {
        applyContactTheme(!!(e.detail && e.detail.dark));
    });

    // Subtle Matte-Clay Micro-Grain Bump (Same Tactile Feel as Hero 3D Objects!)
    function makeClayBump(scale, strength) {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        const img = ctx.createImageData(256, 256);
        for (let i = 0; i < img.data.length; i += 4) {
            const v = Math.max(0, Math.min(255, 128 + (Math.random() - 0.5) * strength));
            img.data[i] = img.data[i + 1] = img.data[i + 2] = v; img.data[i + 3] = 255;
        }
        ctx.putImageData(img, 0, 0);
        const tex = new THREE.CanvasTexture(c);
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(scale, scale);
        return tex;
    }

    const deskBump = makeClayBump(12, 24);
    const clayBump = makeClayBump(7, 56);
    const absBump  = makeClayBump(10, 44);

    // Real Procedural Warm Oak Wood-Grain Texture (for Coaster, Pegs & Pencil Tip!)
    function makeOakWoodTex() {
        const c = document.createElement('canvas'); c.width = 512; c.height = 512;
        const ctx = c.getContext('2d');
        const g = ctx.createLinearGradient(0, 0, 512, 0);
        g.addColorStop(0, '#D4A97A'); g.addColorStop(0.5, '#E2BE95'); g.addColorStop(1, '#CCA070');
        ctx.fillStyle = g; ctx.fillRect(0, 0, 512, 512);
        for (let i = 0; i < 180; i++) {
            const x = Math.random() * 512;
            ctx.strokeStyle = i % 3 === 0 ? 'rgba(116, 70, 32, 0.18)' : 'rgba(255, 242, 224, 0.16)';
            ctx.lineWidth = 1.2 + Math.random() * 3.2;
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.bezierCurveTo(x + (Math.random() - 0.5) * 20, 170, x + (Math.random() - 0.5) * 20, 340, x + (Math.random() - 0.5) * 14, 512);
            ctx.stroke();
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
        return tex;
    }

    // Real Procedural Crepe-Paper Washi Tape Texture (subtle diagonal weave + paper grain!)
    function makeWashiTex(baseHex, stripeHex) {
        const c = document.createElement('canvas'); c.width = 256; c.height = 256;
        const ctx = c.getContext('2d');
        ctx.fillStyle = baseHex; ctx.fillRect(0, 0, 256, 256);
        ctx.strokeStyle = stripeHex; ctx.lineWidth = 10; ctx.globalAlpha = 0.24;
        for (let i = -256; i < 512; i += 28) {
            ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i + 256, 256); ctx.stroke();
        }
        ctx.globalAlpha = 1;
        for (let i = 0; i < 900; i++) {
            ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.12)' : 'rgba(28,24,41,0.08)';
            ctx.fillRect(Math.random() * 256, Math.random() * 256, 2, 2);
        }
        const tex = new THREE.CanvasTexture(c);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.wrapS = tex.wrapT = THREE.RepeatWrapping; tex.repeat.set(3, 1);
        return tex;
    }

    const oakTex        = makeOakWoodTex();
    const washiTealTex  = makeWashiTex('#2BB8A8', '#FFFFFF');
    const washiOrgTex   = makeWashiTex('#F0752E', '#FFE566');

    // Transparent Shadow-Receiving Desk Plane (Zero Color Seam + Crisp Real Cast Shadows!)
    deskShadowMat = new THREE.ShadowMaterial({ opacity: 0.26, color: 0x222A54 });
    const deskFloor = new THREE.Mesh(
        new THREE.PlaneGeometry(42, 30),
        deskShadowMat
    );
    deskFloor.rotation.x = -Math.PI / 2;
    deskFloor.receiveShadow = true;
    scene.add(deskFloor);

    // Shared Hero-Palette Tactile Textured Materials (Vintage ABS, Powdercoat Jade, Real Oak Wood!)
    const creamClay = new THREE.MeshPhysicalMaterial({ color: 0xEFE6D5, roughness: 0.50, clearcoat: 0.14, bumpMap: absBump, bumpScale: 0.015 });
    const jadeClay  = new THREE.MeshPhysicalMaterial({ color: 0x39A975, roughness: 0.48, clearcoat: 0.18, bumpMap: clayBump, bumpScale: 0.016 });
    const oakMat    = new THREE.MeshPhysicalMaterial({ map: oakTex, roughness: 0.54, clearcoat: 0.14, bumpMap: oakTex, bumpScale: 0.018 });
    const brassMat  = new THREE.MeshStandardMaterial({ color: 0xEAC46A, metalness: 0.92, roughness: 0.20, bumpMap: absBump, bumpScale: 0.005 });

    function roundedRect(w, h, r) {
        const s = new THREE.Shape();
        const x = -w / 2, y = -h / 2;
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

    function enableShadows(g) {
        g.traverse((c) => { if (c.isMesh && !c.userData.noShadow) { c.castShadow = true; c.receiveShadow = true; } });
    }

    const propsGroup = new THREE.Group();
    scene.add(propsGroup);
    const interactiveProps = [];

    function registerProp(group, basePos, baseRotY, hoverSpin) {
        group.position.copy(basePos);
        group.rotation.y = baseRotY;
        enableShadows(group);
        propsGroup.add(group);
        const entry = { group, basePos: basePos.clone(), baseRotY, hoverSpin: hoverSpin || 0.14, hop: 0, targetHop: 0 };
        group.traverse((c) => { if (c.isMesh) c.userData.propEntry = entry; });
        interactiveProps.push(entry);
        return entry;
    }

    // =========================================================================
    // PROP 1 (TOP-LEFT): HERO BEVELED COBALT PEGBOARD + OAK PEGS + PINNED NOTE + PANTONE CHIP
    // =========================================================================
    {
        const g = new THREE.Group();
        const cobaltMat = new THREE.MeshPhysicalMaterial({ color: 0x2E67C8, roughness: 0.46, clearcoat: 0.16, bumpMap: clayBump, bumpScale: 0.014 });
        const holeDarkMat = new THREE.MeshStandardMaterial({ color: 0x102752, roughness: 0.78 });
        const holeRimMat  = new THREE.MeshStandardMaterial({ color: 0x4A85E6, roughness: 0.42 });

        // Beveled Rounded Pegboard Tile
        const board = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(3.85, 2.58, 0.22), { depth: 0.16, bevelEnabled: true, bevelThickness: 0.045, bevelSize: 0.045, bevelSegments: 5 }).rotateX(-Math.PI / 2),
            cobaltMat
        );
        board.position.y = 0.045; g.add(board);

        // Real 3D Recessed Peg Holes Grid (5 x 3)
        for (let r = -1; r <= 1; r++) {
            for (let col = -2; col <= 2; col++) {
                const hx = col * 0.72, hz = r * 0.74;
                const hole = new THREE.Mesh(new THREE.CylinderGeometry(0.115, 0.115, 0.02, 18), holeDarkMat);
                hole.position.set(hx, 0.246, hz); g.add(hole);
                const rim = new THREE.Mesh(new THREE.TorusGeometry(0.12, 0.018, 10, 20).rotateX(Math.PI / 2), holeRimMat);
                rim.position.set(hx, 0.252, hz); g.add(rim);
            }
        }

        // 3 Lathe-Rounded Warm Oak Pegs with Brass Collar Rings
        [[-1.44, -0.74], [-1.44, 0.74], [1.44, 0.74]].forEach(([px, pz]) => {
            const peg = new THREE.Mesh(new THREE.CylinderGeometry(0.115, 0.12, 0.46, 22), oakMat);
            peg.position.set(px, 0.46, pz); g.add(peg);
            const cap = new THREE.Mesh(new THREE.SphereGeometry(0.115, 20, 14, 0, Math.PI * 2, 0, Math.PI / 2), oakMat);
            cap.position.set(px, 0.69, pz); g.add(cap);
            const ring = new THREE.Mesh(new THREE.TorusGeometry(0.125, 0.022, 10, 22).rotateX(Math.PI / 2), brassMat);
            ring.position.set(px, 0.265, pz); g.add(ring);
        });

        // Butter-Yellow Sticky Note ("Say hi!") + Subtle Paper Lines + Coral Pushpin + Washi Strip
        const cN = document.createElement('canvas'); cN.width = 512; cN.height = 512;
        const nCtx = cN.getContext('2d');
        nCtx.fillStyle = '#FFE566'; nCtx.fillRect(0, 0, 512, 512);
        nCtx.fillStyle = 'rgba(28,24,41,0.06)'; nCtx.fillRect(0, 0, 512, 74);
        nCtx.strokeStyle = 'rgba(28,24,41,0.08)'; nCtx.lineWidth = 2;
        for (let ly = 156; ly < 460; ly += 64) { nCtx.beginPath(); nCtx.moveTo(42, ly); nCtx.lineTo(470, ly); nCtx.stroke(); }
        nCtx.fillStyle = '#1C1829'; nCtx.font = '800 84px "Syne", sans-serif'; nCtx.fillText('Say hi!', 44, 214);
        nCtx.fillStyle = '#5C4D16'; nCtx.font = '700 36px monospace'; nCtx.fillText('kap.studio', 44, 294);
        nCtx.fillStyle = '#2E67C8'; nCtx.font = '700 28px "DM Sans", sans-serif'; nCtx.fillText('OPEN FOR WORK  ->  2026', 44, 412);
        const noteTex = new THREE.CanvasTexture(cN); noteTex.colorSpace = THREE.SRGBColorSpace;
        const note = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.032, 1.36), [new THREE.MeshStandardMaterial({ color: 0xF5D240 }), new THREE.MeshStandardMaterial({ color: 0xF5D240 }), new THREE.MeshStandardMaterial({ map: noteTex, roughness: 0.72, bumpMap: clayBump, bumpScale: 0.006 }), new THREE.MeshStandardMaterial({ color: 0xFFE566 }), new THREE.MeshStandardMaterial({ color: 0xF5D240 }), new THREE.MeshStandardMaterial({ color: 0xF5D240 })]);
        note.position.set(0.08, 0.275, -0.06); note.rotation.y = -0.14; g.add(note);

        // Coral Glossy Push-Pin on Top of Sticky Note
        const pinBase = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 0.14, 14), brassMat);
        pinBase.position.set(0.02, 0.34, -0.58); g.add(pinBase);
        const pinHead = new THREE.Mesh(new THREE.SphereGeometry(0.11, 20, 16), new THREE.MeshPhysicalMaterial({ color: 0xFF6B6B, roughness: 0.22, clearcoat: 0.85 }));
        pinHead.scale.set(1, 0.75, 1); pinHead.position.set(0.02, 0.43, -0.58); g.add(pinHead);

        // Mini Pantone Swatch Card tucked on the right corner of Pegboard
        const cPan = document.createElement('canvas'); cPan.width = 256; cPan.height = 340;
        const pCtx = cPan.getContext('2d');
        pCtx.fillStyle = '#FAF8F4'; pCtx.fillRect(0, 0, 256, 340);
        pCtx.fillStyle = '#39A975'; pCtx.fillRect(18, 18, 220, 210);
        pCtx.fillStyle = '#1C1829'; pCtx.font = '800 28px "Syne", sans-serif'; pCtx.fillText('KAP', 20, 268);
        pCtx.fillStyle = '#6B7280'; pCtx.font = '600 18px monospace'; pCtx.fillText('JADE #39A975', 20, 304);
        const panTex = new THREE.CanvasTexture(cPan); panTex.colorSpace = THREE.SRGBColorSpace;
        const swatch = new THREE.Mesh(new THREE.BoxGeometry(0.82, 0.028, 1.08), [new THREE.MeshStandardMaterial({ color: 0xEFECE6 }), new THREE.MeshStandardMaterial({ color: 0xEFECE6 }), new THREE.MeshStandardMaterial({ map: panTex, roughness: 0.55 }), new THREE.MeshStandardMaterial({ color: 0xEFECE6 }), new THREE.MeshStandardMaterial({ color: 0xEFECE6 }), new THREE.MeshStandardMaterial({ color: 0xEFECE6 })]);
        swatch.position.set(1.26, 0.272, -0.44); swatch.rotation.y = 0.22; g.add(swatch);

        registerProp(g, new THREE.Vector3(-5.85, 0, -2.55), 0.26, 0.12);
    }

    // =========================================================================
    // PROP 2 (TOP-CENTER): HERO RETRO CASSETTE (`KAP_MIX '26`) + TAPE SPOOLS + SCREWS + PAPERCLIPS
    // =========================================================================
    {
        const g = new THREE.Group();
        const casBody = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(2.46, 1.56, 0.15), { depth: 0.26, bevelEnabled: true, bevelThickness: 0.045, bevelSize: 0.045, bevelSegments: 6 }).rotateX(-Math.PI / 2),
            creamClay
        );
        casBody.position.y = 0.045; g.add(casBody);

        // Raised Bottom Magnetic-Head Trapezoid Ridge
        const trapShape = new THREE.Shape();
        trapShape.moveTo(-0.76, -0.16); trapShape.lineTo(0.76, -0.16);
        trapShape.lineTo(0.62, 0.16); trapShape.lineTo(-0.62, 0.16); trapShape.closePath();
        const ridge = new THREE.Mesh(
            new THREE.ExtrudeGeometry(trapShape, { depth: 0.055, bevelEnabled: true, bevelThickness: 0.015, bevelSize: 0.015, bevelSegments: 3 }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0xE2D7C3, roughness: 0.52, clearcoat: 0.12, bumpMap: absBump, bumpScale: 0.012 })
        );
        ridge.position.set(0, 0.34, 0.54); g.add(ridge);

        // 4 Metallic Corner Screws + 2 Bottom Alignment Pin Holes
        const screwMat = new THREE.MeshStandardMaterial({ color: 0x9CA3AF, metalness: 0.88, roughness: 0.26 });
        [[-1.08, -0.64], [1.08, -0.64], [-1.08, 0.64], [1.08, 0.64]].forEach(([sx, sz]) => {
            const sc = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.045, 0.018, 16), screwMat);
            sc.position.set(sx, 0.352, sz); g.add(sc);
        });
        [-0.36, 0.36].forEach((hx) => {
            const ah = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.055, 0.02, 16), new THREE.MeshStandardMaterial({ color: 0x1C1829, roughness: 0.8 }));
            ah.position.set(hx, 0.405, 0.55); g.add(ah);
        });

        // High-Res Printed Retro Cassette Label
        const cCas = document.createElement('canvas'); cCas.width = 768; cCas.height = 440;
        const ctx = cCas.getContext('2d');
        ctx.fillStyle = '#FAF6EE'; ctx.fillRect(0, 0, 768, 440);
        ctx.fillStyle = '#FF6F47'; ctx.fillRect(0, 0, 768, 96);
        ctx.fillStyle = '#FFE066'; ctx.fillRect(0, 96, 768, 30);
        ctx.fillStyle = '#39A975'; ctx.fillRect(0, 126, 768, 14);
        ctx.fillStyle = '#FFFFFF'; ctx.font = '800 44px "Syne", sans-serif'; ctx.fillText("KAP_MIX '26", 34, 66);
        ctx.fillStyle = '#FFF7E8'; ctx.font = '700 22px monospace'; ctx.fillText('SIDE A  ·  C-60', 540, 62);
        ctx.strokeStyle = 'rgba(28,24,41,0.12)'; ctx.lineWidth = 2;
        ctx.beginPath(); ctx.moveTo(34, 388); ctx.lineTo(734, 388); ctx.stroke();
        ctx.fillStyle = '#1C1829'; ctx.font = '700 20px monospace'; ctx.fillText('HI-FI STUDIO DISPATCH  //  STEREO', 34, 418);
        const label = new THREE.Mesh(new THREE.PlaneGeometry(2.12, 1.08).rotateX(-Math.PI / 2), new THREE.MeshStandardMaterial({ map: crispTex(cCas), roughness: 0.50 }));
        label.position.set(0, 0.358, -0.10); g.add(label);

        // Recessed Clear Acrylic Tape Window + Visible Dark Magnetic Tape Reels + 6-Tooth Hubs (ZERO Z-fighting!)
        const winFrame = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(1.38, 0.44, 0.08), { depth: 0.032, bevelEnabled: false }).rotateX(-Math.PI / 2),
            new THREE.MeshStandardMaterial({ color: 0x1A1826, roughness: 0.32 })
        );
        winFrame.position.set(0, 0.348, -0.02); g.add(winFrame);

        [-0.42, 0.42].forEach((rx, idx) => {
            const tapeRad = idx === 0 ? 0.25 : 0.19;
            const tapePack = new THREE.Mesh(new THREE.CylinderGeometry(tapeRad, tapeRad, 0.026, 28), new THREE.MeshStandardMaterial({ color: 0x3B2318, roughness: 0.45 }));
            tapePack.position.set(rx, 0.382, -0.02); g.add(tapePack);
            const reel = new THREE.Mesh(new THREE.TorusGeometry(0.145, 0.036, 12, 24).rotateX(Math.PI / 2), new THREE.MeshStandardMaterial({ color: 0xFAF6EE, roughness: 0.35 }));
            reel.position.set(rx, 0.398, -0.02); g.add(reel);
            for (let t = 0; t < 6; t++) {
                const a = (t * Math.PI) / 3;
                const tooth = new THREE.Mesh(new THREE.BoxGeometry(0.028, 0.02, 0.05), new THREE.MeshStandardMaterial({ color: 0xFAF6EE }));
                tooth.position.set(rx + Math.cos(a) * 0.10, 0.398, -0.02 + Math.sin(a) * 0.10);
                tooth.rotation.y = -a; g.add(tooth);
            }
        });
        const glass = new THREE.Mesh(
            new THREE.PlaneGeometry(1.30, 0.36).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0xEAF3FF, transparent: true, opacity: 0.24, roughness: 0.06, clearcoat: 1.0 })
        );
        glass.position.set(0, 0.422, -0.02); g.add(glass);

        // 2 Brass Paperclips resting beside the cassette
        [[1.55, 0.32, 0.55], [1.78, -0.18, -0.35]].forEach(([cx, cz, cr]) => {
            const clip = new THREE.Mesh(new THREE.TorusGeometry(0.15, 0.018, 10, 26).rotateX(Math.PI / 2), brassMat);
            clip.scale.set(1.65, 1, 0.65); clip.position.set(cx, 0.025, cz); clip.rotation.y = cr; g.add(clip);
        });

        registerProp(g, new THREE.Vector3(1.35, 0, -3.15), -0.16, 0.18);
    }

    // =========================================================================
    // PROP 3 (TOP-RIGHT): HERO PISTACHIO-GRID BARREL MUG + LATHED COASTER + SPOON + STEAM
    // =========================================================================
    {
        const g = new THREE.Group();
        // Lathed Oak Coaster with Raised Beveled Lip Rim
        const coasterPts = [
            new THREE.Vector2(0.0, 0.0), new THREE.Vector2(1.42, 0.0),
            new THREE.Vector2(1.44, 0.12), new THREE.Vector2(1.34, 0.19),
            new THREE.Vector2(1.20, 0.19), new THREE.Vector2(1.16, 0.12),
            new THREE.Vector2(0.0, 0.12)
        ];
        g.add(new THREE.Mesh(new THREE.LatheGeometry(coasterPts, 48), oakMat));

        const cMug = document.createElement('canvas'); cMug.width = 512; cMug.height = 512;
        const mCtx = cMug.getContext('2d');
        mCtx.fillStyle = '#D5E5B8'; mCtx.fillRect(0, 0, 512, 512);
        mCtx.strokeStyle = 'rgba(255,255,255,0.72)'; mCtx.lineWidth = 14;
        for (let i = 32; i < 512; i += 64) {
            mCtx.beginPath(); mCtx.moveTo(i, 0); mCtx.lineTo(i, 512); mCtx.stroke();
            mCtx.beginPath(); mCtx.moveTo(0, i); mCtx.lineTo(512, i); mCtx.stroke();
        }
        const mugTex = new THREE.CanvasTexture(cMug); mugTex.colorSpace = THREE.SRGBColorSpace;
        mugTex.wrapS = mugTex.wrapT = THREE.RepeatWrapping; mugTex.repeat.set(2, 1);
        const mugMat = new THREE.MeshPhysicalMaterial({ map: mugTex, roughness: 0.18, clearcoat: 0.90, clearcoatRoughness: 0.12, bumpMap: clayBump, bumpScale: 0.005 });

        const cupPts = [
            new THREE.Vector2(0.0, 0.12), new THREE.Vector2(0.68, 0.12),
            new THREE.Vector2(0.95, 0.72), new THREE.Vector2(0.88, 1.54),
            new THREE.Vector2(0.78, 1.54), new THREE.Vector2(0.70, 0.34),
            new THREE.Vector2(0.0, 0.34)
        ];
        g.add(new THREE.Mesh(new THREE.LatheGeometry(cupPts, 48), mugMat));

        const pinkRim = new THREE.Mesh(new THREE.TorusGeometry(0.84, 0.095, 22, 48).rotateX(Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0xF0A0BA, roughness: 0.18, clearcoat: 0.90 }));
        pinkRim.position.y = 1.54; g.add(pinkRim);

        const handle = new THREE.Mesh(new THREE.TorusGeometry(0.36, 0.105, 18, 30, Math.PI * 1.15), mugMat);
        handle.position.set(0.90, 0.88, 0); handle.rotation.z = -Math.PI / 2; g.add(handle);

        // Rich Espresso + Creamy Latte Heart Foam
        const cLat = document.createElement('canvas'); cLat.width = 512; cLat.height = 512;
        const lCtx = cLat.getContext('2d');
        const lg = lCtx.createRadialGradient(256, 256, 30, 256, 256, 256);
        lg.addColorStop(0, '#7D4B2D'); lg.addColorStop(0.72, '#5F351F'); lg.addColorStop(1, '#442212');
        lCtx.fillStyle = lg; lCtx.fillRect(0, 0, 512, 512);
        lCtx.fillStyle = '#F7E7D5'; lCtx.beginPath();
        lCtx.moveTo(256, 368); lCtx.bezierCurveTo(118, 270, 114, 144, 198, 144);
        lCtx.bezierCurveTo(238, 144, 256, 180, 256, 192); lCtx.bezierCurveTo(256, 180, 274, 144, 314, 144);
        lCtx.bezierCurveTo(398, 144, 394, 270, 256, 368); lCtx.fill();
        const latTex = new THREE.CanvasTexture(cLat); latTex.colorSpace = THREE.SRGBColorSpace;
        const latte = new THREE.Mesh(new THREE.CircleGeometry(0.76, 40).rotateX(-Math.PI / 2), new THREE.MeshPhysicalMaterial({ map: latTex, roughness: 0.14, clearcoat: 0.78 }));
        latte.position.y = 1.40; g.add(latte);

        // Miniature Brass Teaspoon resting beside the coaster
        const spoon = new THREE.Group();
        spoon.position.set(-1.38, 0.05, 0.92); spoon.rotation.y = 0.72;
        const sHandle = new THREE.Mesh(new THREE.CylinderGeometry(0.028, 0.042, 1.38, 14).rotateX(Math.PI / 2), brassMat);
        spoon.add(sHandle);
        const sBowl = new THREE.Mesh(new THREE.SphereGeometry(0.18, 18, 14), brassMat);
        sBowl.scale.set(0.85, 0.28, 1.35); sBowl.position.z = -0.82; spoon.add(sBowl);
        g.add(spoon);

        // Ultra-Natural Volumetric Curling Coffee Steam (Exact Hero GLSL Domain-Warped fBm Noise — ZERO bubbles!)
        const steamMat = new THREE.ShaderMaterial({
            transparent: true, depthWrite: false, side: THREE.DoubleSide,
            uniforms: steamUniforms,
            vertexShader: `
                uniform float uTime;
                attribute float aSeed;
                varying vec2 vUv; varying float vSeed;
                void main() {
                    vUv = uv; vSeed = aSeed;
                    vec3 p = position;
                    float h = uv.y;
                    float sway  = sin(h * 5.0 - uTime * 1.3 + aSeed * 6.283) * 0.14 * pow(h, 1.15);
                    float swayZ = cos(h * 4.2 - uTime * 1.1 + aSeed * 3.141) * 0.10 * pow(h, 1.2);
                    p.x = p.x * (0.68 + h * 0.78) + sway;
                    p.z += swayZ;
                    gl_Position = projectionMatrix * modelViewMatrix * vec4(p, 1.0);
                }
            `,
            fragmentShader: `
                uniform float uTime;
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
                    float t = uTime * 0.34;
                    vec2 uv = vUv;
                    vec2 q = vec2(fbm(vec2(uv.x * 2.6 + vSeed * 4.1, uv.y * 2.4 - t * 1.1)),
                                  fbm(vec2(uv.x * 2.2 - vSeed * 2.7, uv.y * 2.8 - t * 1.35)));
                    float n = fbm(vec2(uv.x * 3.2 + q.x * 1.35, uv.y * 3.0 - t * 1.5 + q.y * 0.9));
                    float xMask = pow(clamp(1.0 - abs(uv.x - 0.5) * 2.0, 0.0, 1.0), 1.9);
                    float yMask = smoothstep(0.0, 0.20, uv.y) * smoothstep(1.0, 0.16, uv.y);
                    float wisp  = smoothstep(0.32, 0.78, n) * xMask * yMask;
                    float alpha = wisp * 0.30;
                    if (alpha < 0.005) discard;
                    vec3 col = mix(vec3(0.96, 0.95, 0.98), vec3(1.0, 0.98, 0.94), uv.y);
                    gl_FragColor = vec4(col, alpha);
                }
            `,
        });
        for (let s = 0; s < 3; s++) {
            const sGeo = new THREE.PlaneGeometry(0.92, 1.85, 10, 24);
            const seeds = new Float32Array(sGeo.attributes.position.count).fill(s * 0.37 + 0.12);
            sGeo.setAttribute('aSeed', new THREE.BufferAttribute(seeds, 1));
            const sMesh = new THREE.Mesh(sGeo, steamMat);
            sMesh.position.set((s - 1) * 0.06, 2.25, (s === 1 ? 0.05 : -0.04));
            sMesh.rotation.y = (s * Math.PI) / 3;
            sMesh.renderOrder = 25;
            sMesh.userData.noShadow = true;
            sMesh.raycast = () => {};
            g.add(sMesh);
        }

        registerProp(g, new THREE.Vector3(6.05, 0, -2.65), -0.42, -0.18);
    }

    // =========================================================================
    // PROP 4 (MIDDLE-LEFT): HERO RETRO HANDHELD CONSOLE (`KAP PLAY` + GLOWING LCD + SPEAKER GRILLE)
    // =========================================================================
    {
        const g = new THREE.Group();
        const conBody = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(1.84, 2.78, 0.24), { depth: 0.34, bevelEnabled: true, bevelThickness: 0.065, bevelSize: 0.065, bevelSegments: 6 }).rotateX(-Math.PI / 2),
            creamClay
        );
        conBody.position.y = 0.065; g.add(conBody);

        // Top Cartridge Seam & Left/Right Shoulder Bumpers
        const cartSeam = new THREE.Mesh(new THREE.BoxGeometry(1.16, 0.04, 0.14), new THREE.MeshStandardMaterial({ color: 0xD9CEBA, roughness: 0.5 }));
        cartSeam.position.set(0, 0.45, -1.36); g.add(cartSeam);

        // Rounded Dark LCD Bezel with Inner Lip + Glowing Battery LED!
        const bezel = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(1.48, 1.14, 0.12), { depth: 0.05, bevelEnabled: true, bevelThickness: 0.015, bevelSize: 0.015, bevelSegments: 4 }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0x242034, roughness: 0.30, clearcoat: 0.45 })
        );
        bezel.position.set(0, 0.45, -0.58); g.add(bezel);

        contactLedMat = new THREE.MeshStandardMaterial({ color: 0xFF4757, emissive: 0xFF3838, emissiveIntensity: 1.1, roughness: 0.2 });
        const led = new THREE.Mesh(new THREE.SphereGeometry(0.036, 12, 12), contactLedMat);
        led.position.set(-0.62, 0.530, -0.68); g.add(led);

        const cSc = document.createElement('canvas'); cSc.width = 384; cSc.height = 288;
        const sCtx = cSc.getContext('2d');
        sCtx.fillStyle = '#1B5A3D'; sCtx.fillRect(0, 0, 384, 288);
        sCtx.fillStyle = 'rgba(0,0,0,0.12)';
        for (let sy = 0; sy < 288; sy += 6) sCtx.fillRect(0, sy, 384, 2);
        sCtx.strokeStyle = 'rgba(217,255,232,0.35)'; sCtx.lineWidth = 4; sCtx.strokeRect(14, 14, 356, 260);
        sCtx.fillStyle = '#D9FFE8'; sCtx.font = '800 36px monospace'; sCtx.textAlign = 'center';
        sCtx.fillText('send mail?', 192, 124);
        sCtx.fillStyle = '#FFE566';
        sCtx.fillText('> yes   no', 192, 186);
        const scTex = crispTex(cSc);
        contactLcdMat = new THREE.MeshStandardMaterial({ map: scTex, emissiveMap: scTex, emissive: 0xA8FFD0, emissiveIntensity: 0.14, roughness: 0.18 });
        const screen = new THREE.Mesh(new THREE.PlaneGeometry(1.16, 0.86).rotateX(-Math.PI / 2), contactLcdMat);
        screen.position.set(0.03, 0.528, -0.58); g.add(screen);
        // Real Mint-Green Handheld LCD Backlight Glow onto Buttons & Desk in Dark Mode!
        contactLcdLight = new THREE.PointLight(0x8AFFC8, 0, 3.6, 2.0);
        contactLcdLight.position.set(0.03, 0.96, -0.58);
        g.add(contactLcdLight);

        // Beveled `+` D-Pad with Center Thumb Dimple
        const dMat = new THREE.MeshPhysicalMaterial({ color: 0x1E1B28, roughness: 0.36, clearcoat: 0.28 });
        const d1 = new THREE.Mesh(new THREE.ExtrudeGeometry(roundedRect(0.48, 0.155, 0.03), { depth: 0.08, bevelEnabled: true, bevelThickness: 0.018, bevelSize: 0.016, bevelSegments: 3 }).rotateX(-Math.PI / 2), dMat);
        d1.position.set(-0.44, 0.455, 0.48); g.add(d1);
        const d2 = new THREE.Mesh(new THREE.ExtrudeGeometry(roundedRect(0.155, 0.48, 0.03), { depth: 0.08, bevelEnabled: true, bevelThickness: 0.018, bevelSize: 0.016, bevelSegments: 3 }).rotateX(-Math.PI / 2), dMat);
        d2.position.set(-0.44, 0.455, 0.48); g.add(d2);
        const dimple = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 0.01, 14), new THREE.MeshStandardMaterial({ color: 0x12101A, roughness: 0.7 }));
        dimple.position.set(-0.44, 0.556, 0.48); g.add(dimple);

        // Sculpted Glossy Yellow & Coral-Red A/B Dome Buttons
        const btnA = new THREE.Mesh(new THREE.CylinderGeometry(0.145, 0.155, 0.09, 24), new THREE.MeshPhysicalMaterial({ color: 0xFFD447, roughness: 0.22, clearcoat: 0.65 }));
        btnA.position.set(0.24, 0.49, 0.58); g.add(btnA);
        const btnB = new THREE.Mesh(new THREE.CylinderGeometry(0.145, 0.155, 0.09, 24), new THREE.MeshPhysicalMaterial({ color: 0xE8534E, roughness: 0.22, clearcoat: 0.65 }));
        btnB.position.set(0.58, 0.49, 0.38); g.add(btnB);

        // Tilted Rubber START / SELECT Pills
        const rubMat = new THREE.MeshStandardMaterial({ color: 0x7A748A, roughness: 0.65 });
        [-0.18, 0.14].forEach((sx) => {
            const st = new THREE.Mesh(new THREE.CapsuleGeometry(0.036, 0.15, 6, 12).rotateZ(Math.PI / 2), rubMat);
            st.position.set(sx, 0.475, 0.98); st.rotation.y = 0.42; g.add(st);
        });

        // 4 Diagonal Speaker Grille Slots in Lower-Right Corner
        const slotMat = new THREE.MeshStandardMaterial({ color: 0x262134, roughness: 0.8 });
        for (let sl = 0; sl < 4; sl++) {
            const slot = new THREE.Mesh(new THREE.BoxGeometry(0.035, 0.015, 0.28), slotMat);
            slot.position.set(0.46 + sl * 0.085, 0.472, 1.00 + sl * 0.045);
            slot.rotation.y = 0.56; g.add(slot);
        }

        registerProp(g, new THREE.Vector3(-6.15, 0, 0.35), 0.32, 0.18);
    }

    // =========================================================================
    // PROP 5 (MIDDLE-RIGHT): HERO RETRO MACROPAD (`H I !`) + BRASS KNOB + COILED CABLE
    // =========================================================================
    {
        const g = new THREE.Group();
        const padCase = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(3.18, 1.24, 0.22), { depth: 0.32, bevelEnabled: true, bevelThickness: 0.065, bevelSize: 0.055, bevelSegments: 6 }).rotateX(-Math.PI / 2),
            creamClay
        );
        padCase.position.y = 0.065; g.add(padCase);

        // Dark Recessed Switch Plate Bed
        const plate = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(2.14, 0.82, 0.10), { depth: 0.03, bevelEnabled: false }).rotateX(-Math.PI / 2),
            new THREE.MeshStandardMaterial({ color: 0x221E30, roughness: 0.48 })
        );
        plate.position.set(-0.34, 0.435, 0); g.add(plate);

        // 3 Sculpted Rounded Beveled Keycaps (`H`, `I`, `!`)
        [
            { ch: 'H', col: '#74B9FF', ink: '#162542', x: -1.00 },
            { ch: 'I', col: '#FFD447', ink: '#2B2108', x: -0.34 },
            { ch: '!', col: '#FF7EB6', ink: '#3B1126', x:  0.32 }
        ].forEach((kd) => {
            const c = document.createElement('canvas'); c.width = 256; c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = kd.col; ctx.fillRect(0, 0, 256, 256);
            ctx.fillStyle = 'rgba(255,255,255,0.22)'; ctx.beginPath(); ctx.arc(128, 128, 92, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = kd.ink; ctx.font = '800 132px "Syne", sans-serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle'; ctx.fillText(kd.ch, 128, 134);
            const kTex = new THREE.CanvasTexture(c); kTex.colorSpace = THREE.SRGBColorSpace;

            const capBase = new THREE.Mesh(
                new THREE.ExtrudeGeometry(roundedRect(0.56, 0.56, 0.10), { depth: 0.18, bevelEnabled: true, bevelThickness: 0.04, bevelSize: 0.04, bevelSegments: 5 }).rotateX(-Math.PI / 2),
                new THREE.MeshPhysicalMaterial({ color: kd.col, roughness: 0.28, clearcoat: 0.45, bumpMap: absBump, bumpScale: 0.006 })
            );
            capBase.position.set(kd.x, 0.45, 0); g.add(capBase);

            const capTop = new THREE.Mesh(
                new THREE.PlaneGeometry(0.46, 0.46).rotateX(-Math.PI / 2),
                new THREE.MeshStandardMaterial({ map: crispTex(c), roughness: 0.34 })
            );
            capTop.position.set(kd.x, 0.692, 0); g.add(capTop);
        });

        // Knurled Brass Rotary Encoder Knob on Right Side
        const knobRing = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.34, 0.04, 28), new THREE.MeshStandardMaterial({ color: 0x221E30, roughness: 0.45 }));
        knobRing.position.set(1.10, 0.45, 0); g.add(knobRing);
        const knob = new THREE.Mesh(new THREE.CylinderGeometry(0.25, 0.27, 0.28, 28), brassMat);
        knob.position.set(1.10, 0.59, 0); g.add(knob);
        const knobTick = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.02, 0.14), new THREE.MeshStandardMaterial({ color: 0x1C1829 }));
        knobTick.position.set(1.10, 0.735, -0.10); g.add(knobTick);

        // Coiled Retro Aviator USB-C Cable trailing out the top edge!
        const plug = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.08, 0.34, 16).rotateX(Math.PI / 2), new THREE.MeshStandardMaterial({ color: 0xB8C2D4, metalness: 0.85, roughness: 0.24 }));
        plug.position.set(-0.34, 0.22, -0.78); g.add(plug);
        const coilPts = [];
        for (let i = 0; i <= 54; i++) {
            const t = i / 54;
            const ang = t * Math.PI * 12;
            coilPts.push(new THREE.Vector3(-0.34 + t * 1.45, 0.16 + Math.sin(ang) * 0.085, -1.04 - Math.cos(ang) * 0.085 - t * 0.18));
        }
        const coilCurve = new THREE.CatmullRomCurve3(coilPts);
        const coilCable = new THREE.Mesh(new THREE.TubeGeometry(coilCurve, 90, 0.036, 10, false), new THREE.MeshPhysicalMaterial({ color: 0x74B9FF, roughness: 0.48, clearcoat: 0.18 }));
        g.add(coilCable);

        registerProp(g, new THREE.Vector3(6.15, 0, 0.45), -0.26, -0.16);
    }

    // =========================================================================
    // PROP 6 (BOTTOM-LEFT): REALISTIC CYLINDRICAL ILLUSTRATED WASHI TAPE ROLLS + CRIMPED PENCIL + SHARPENER
    // =========================================================================
    {
        const g = new THREE.Group();

        function makeFlatWashiPrintTex(style, repeatX) {
            const c = document.createElement('canvas'); c.width = 768; c.height = 192;
            const ctx = c.getContext('2d');
            if (style === 'moon') {
                ctx.fillStyle = '#4B7BD6'; ctx.fillRect(0, 0, 768, 192);
                for (let i = 0; i < 6; i++) {
                    const cx = 64 + i * 128;
                    ctx.fillStyle = '#FFE566';
                    ctx.beginPath(); ctx.arc(cx, 96, 36, 0.3, Math.PI * 1.85); ctx.fill();
                    ctx.fillStyle = '#4B7BD6';
                    ctx.beginPath(); ctx.arc(cx + 15, 86, 30, 0, Math.PI * 2); ctx.fill();
                    ctx.fillStyle = '#FFF7D1';
                    ctx.beginPath(); ctx.arc(cx + 50, 56, 8, 0, Math.PI * 2); ctx.fill();
                    ctx.beginPath(); ctx.arc(cx + 38, 140, 5, 0, Math.PI * 2); ctx.fill();
                }
            } else if (style === 'gingham') {
                ctx.fillStyle = '#FFF5DF'; ctx.fillRect(0, 0, 768, 192);
                ctx.fillStyle = 'rgba(255, 196, 92, 0.50)';
                for (let x = 0; x < 768; x += 32) ctx.fillRect(x, 0, 16, 192);
                for (let y = 0; y < 192; y += 32) ctx.fillRect(0, y, 768, 16);
                for (let i = 0; i < 6; i++) {
                    const cx = 64 + i * 128;
                    ctx.fillStyle = '#FF6B5B';
                    for (let p = 0; p < 5; p++) {
                        const a = (p * Math.PI * 2) / 5;
                        ctx.beginPath(); ctx.arc(cx + Math.cos(a) * 18, 96 + Math.sin(a) * 18, 13, 0, Math.PI * 2); ctx.fill();
                    }
                    ctx.fillStyle = '#FFE566'; ctx.beginPath(); ctx.arc(cx, 96, 11, 0, Math.PI * 2); ctx.fill();
                }
            } else {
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
            }
            for (let n = 0; n < 1600; n++) {
                ctx.fillStyle = n % 2 === 0 ? 'rgba(255,255,255,0.10)' : 'rgba(28,24,41,0.04)';
                ctx.fillRect(Math.random() * 768, Math.random() * 192, 2, 2);
            }
            const tex = crispTex(c);
            tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(repeatX || 1.4, 1);
            return tex;
        }

        function makeFlatWashiRingTex(tintHex) {
            const c = document.createElement('canvas'); c.width = 256; c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = tintHex; ctx.fillRect(0, 0, 256, 256);
            for (let r = 82; r <= 126; r += 3.2) {
                ctx.strokeStyle = (Math.floor(r) % 2 === 0) ? 'rgba(255,255,255,0.34)' : 'rgba(42,32,22,0.16)';
                ctx.lineWidth = 1.4;
                ctx.beginPath(); ctx.arc(128, 128, r, 0, Math.PI * 2); ctx.stroke();
            }
            ctx.strokeStyle = '#EFE6D5'; ctx.lineWidth = 14;
            ctx.beginPath(); ctx.arc(128, 128, 76, 0, Math.PI * 2); ctx.stroke();
            ctx.strokeStyle = 'rgba(92,72,48,0.30)'; ctx.lineWidth = 2;
            ctx.beginPath(); ctx.arc(128, 128, 83, 0, Math.PI * 2); ctx.stroke();
            ctx.beginPath(); ctx.arc(128, 128, 69, 0, Math.PI * 2); ctx.stroke();
            return crispTex(c);
        }

        function makeRealContactWashi(outerR, coreR, width, style, tint, tailLen) {
            const wg = new THREE.Group();
            const pTex = makeFlatWashiPrintTex(style, 1.4);
            const rTex = makeFlatWashiRingTex(tint);
            wg.add(new THREE.Mesh(
                new THREE.CylinderGeometry(outerR, outerR, width, 48, 1, true),
                new THREE.MeshPhysicalMaterial({ map: pTex, roughness: 0.68, clearcoat: 0.04, bumpMap: clayBump, bumpScale: 0.008 })
            ));
            const ringGeo = new THREE.RingGeometry(coreR, outerR, 48);
            const rp = ringGeo.attributes.position, ru = ringGeo.attributes.uv;
            for (let i = 0; i < rp.count; i++) ru.setXY(i, (rp.getX(i) / (outerR * 2)) + 0.5, (rp.getY(i) / (outerR * 2)) + 0.5);
            const sMat = new THREE.MeshStandardMaterial({ map: rTex, roughness: 0.78, side: THREE.DoubleSide });
            const tR = new THREE.Mesh(ringGeo, sMat); tR.rotation.x = -Math.PI / 2; tR.position.y = width / 2; wg.add(tR);
            const bR = new THREE.Mesh(ringGeo, sMat); bR.rotation.x = Math.PI / 2;  bR.position.y = -width / 2; wg.add(bR);
            wg.add(new THREE.Mesh(
                new THREE.CylinderGeometry(coreR, coreR, width, 44, 1, true),
                new THREE.MeshStandardMaterial({ color: 0xE6DCCA, roughness: 0.86, side: THREE.BackSide })
            ));
            if (tailLen) {
                const tTex = makeFlatWashiPrintTex(style, Math.max(0.9, tailLen / (outerR * 2.8)));
                const tail = new THREE.Mesh(
                    new THREE.BoxGeometry(tailLen, width * 0.99, 0.012),
                    new THREE.MeshPhysicalMaterial({ map: tTex, roughness: 0.66, clearcoat: 0.04, bumpMap: clayBump, bumpScale: 0.005 })
                );
                tail.position.set(tailLen / 2, 0, outerR - 0.006);
                wg.add(tail);
            }
            return wg;
        }

        // Roll 1: Lying Flat showing Crisp Concentric Wound-Paper Rings & Cardboard Core (Sky-Blue Moon & Stars!)
        const wRoll1 = makeRealContactWashi(0.72, 0.44, 0.44, 'moon', '#9AB8EC', 0);
        wRoll1.position.set(-0.78, 0.22, -0.05);
        g.add(wRoll1);

        // Roll 2: Standing Upright on its Edge Unrolling an Illustrated Gingham Tape Strip across the Desk (like Ref Photo 1 & 3!)
        const wRoll2 = makeRealContactWashi(0.66, 0.40, 0.42, 'gingham', '#F5DFB0', 1.45);
        wRoll2.rotation.x = Math.PI / 2;
        wRoll2.rotation.z = -0.35;
        wRoll2.position.set(-0.18, 0.66, 0.84);
        g.add(wRoll2);

        // Roll 3: Smaller Peach-Smile Washi Roll stacked neatly on top of Roll 1
        const wRoll3 = makeRealContactWashi(0.58, 0.35, 0.36, 'smiles', '#F8D4BE', 0);
        wRoll3.position.set(-0.70, 0.62, -0.10);
        wRoll3.rotation.y = 0.8;
        g.add(wRoll3);

        // Detailed Hex Designer Pencil with 3 Embossed Brass Ferrule Rings + Dome Eraser
        const pen = new THREE.Group();
        pen.position.set(1.18, 0.145, 0.14);
        pen.rotation.set(0, 0.48, Math.PI / 2);
        pen.add(new THREE.Mesh(new THREE.CylinderGeometry(0.13, 0.13, 2.75, 6), new THREE.MeshPhysicalMaterial({ color: 0xFFD447, roughness: 0.30, clearcoat: 0.42 })));
        const tip = new THREE.Mesh(new THREE.ConeGeometry(0.13, 0.46, 12), oakMat); tip.position.y = 1.60; pen.add(tip);
        const lead = new THREE.Mesh(new THREE.ConeGeometry(0.045, 0.15, 12), new THREE.MeshStandardMaterial({ color: 0x1C1829, roughness: 0.4 })); lead.position.y = 1.77; pen.add(lead);
        const fer = new THREE.Mesh(new THREE.CylinderGeometry(0.138, 0.138, 0.28, 22), brassMat); fer.position.y = -1.46; pen.add(fer);
        [-1.38, -1.46, -1.54].forEach((ry) => {
            const crimp = new THREE.Mesh(new THREE.TorusGeometry(0.14, 0.014, 8, 22).rotateX(Math.PI / 2), brassMat);
            crimp.position.y = ry; pen.add(crimp);
        });
        const era = new THREE.Mesh(new THREE.CylinderGeometry(0.128, 0.128, 0.18, 20), new THREE.MeshPhysicalMaterial({ color: 0xFF8EB8, roughness: 0.56, clearcoat: 0.10 })); era.position.y = -1.68; pen.add(era);
        const eraDome = new THREE.Mesh(new THREE.SphereGeometry(0.128, 20, 14, 0, Math.PI * 2, Math.PI / 2, Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0xFF8EB8, roughness: 0.56 })); eraDome.position.y = -1.77; pen.add(eraDome);
        g.add(pen);

        // Mini Brass Wedge Sharpener sitting beside the pencil
        const sharp = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(0.62, 0.42, 0.06), { depth: 0.24, bevelEnabled: true, bevelThickness: 0.025, bevelSize: 0.025, bevelSegments: 4 }).rotateX(-Math.PI / 2),
            brassMat
        );
        sharp.position.set(1.62, 0.025, -0.78); sharp.rotation.y = -0.35; g.add(sharp);
        const blade = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.015, 0.12), new THREE.MeshStandardMaterial({ color: 0xD8E0EC, metalness: 0.92, roughness: 0.18 }));
        blade.position.set(1.62, 0.295, -0.78); blade.rotation.y = -0.35; g.add(blade);

        registerProp(g, new THREE.Vector3(-4.85, 0, 3.25), -0.14, 0.16);
    }

    // =========================================================================
    // PROP 7 (BOTTOM-RIGHT): HERO HOLLOW JADE TRAY + KAWAII ORANGE CAT CHARM + STAR ERASER
    // =========================================================================
    {
        const g = new THREE.Group();
        // Genuine Hollowed Jade Studio Tray (Outer Rim + Recessed Inner Well)
        const outerShape = roundedRect(3.05, 2.12, 0.38);
        const innerHole  = roundedRect(2.60, 1.66, 0.24);
        outerShape.holes.push(innerHole);
        const trayWalls = new THREE.Mesh(
            new THREE.ExtrudeGeometry(outerShape, { depth: 0.28, bevelEnabled: true, bevelThickness: 0.055, bevelSize: 0.05, bevelSegments: 6 }).rotateX(-Math.PI / 2),
            jadeClay
        );
        trayWalls.position.y = 0.08; g.add(trayWalls);

        const trayFloor = new THREE.Mesh(
            new THREE.ExtrudeGeometry(roundedRect(2.74, 1.80, 0.26), { depth: 0.12, bevelEnabled: false }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0x2B8C60, roughness: 0.54, clearcoat: 0.12, bumpMap: clayBump, bumpScale: 0.012 })
        );
        trayFloor.position.y = 0.04; g.add(trayFloor);

        // True Hero Plush Orange Cat Keychain Charm (Cream Muzzle, Glossy Eyes + Catchlights, Tabby Stripes, Mint Collar + Gold Bell!)
        const catG = new THREE.Group();
        catG.position.set(-0.54, 0.44, 0.04);
        catG.rotation.y = 0.12;
        const catOrange = new THREE.MeshPhysicalMaterial({ color: 0xF39A40, roughness: 0.68, clearcoat: 0.08, bumpMap: clayBump, bumpScale: 0.024 });
        const catCream  = new THREE.MeshPhysicalMaterial({ color: 0xFFF3DE, roughness: 0.65, bumpMap: clayBump, bumpScale: 0.018 });
        const catPink   = new THREE.MeshStandardMaterial({ color: 0xFF8EB8, roughness: 0.48 });
        const catStripe = new THREE.MeshStandardMaterial({ color: 0xC9681B, roughness: 0.72 });
        const eyeBlack  = new THREE.MeshPhysicalMaterial({ color: 0x161224, roughness: 0.08, clearcoat: 1.0 });
        const eyeShine  = new THREE.MeshBasicMaterial({ color: 0xFFFFFF });

        // Plush Rounded Head
        const head = new THREE.Mesh(new THREE.SphereGeometry(0.48, 30, 26), catOrange);
        head.scale.set(1.16, 0.68, 0.96); catG.add(head);

        // Pointy Plush Ears + Inner Pink Ear Triangles
        [-0.34, 0.34].forEach((ex, i) => {
            const ear = new THREE.Mesh(new THREE.ConeGeometry(0.17, 0.30, 16), catOrange);
            ear.rotation.set(-Math.PI / 2, 0, i === 0 ? 0.24 : -0.24);
            ear.position.set(ex, 0.04, -0.44); catG.add(ear);
            const inEar = new THREE.Mesh(new THREE.ConeGeometry(0.095, 0.20, 12), catPink);
            inEar.rotation.set(-Math.PI / 2, 0, i === 0 ? 0.24 : -0.24);
            inEar.position.set(ex, 0.09, -0.42); catG.add(inEar);
        });

        // 3 Cute Forehead Tabby Stripes
        [-0.11, 0, 0.11].forEach((sx, idx) => {
            const st = new THREE.Mesh(new THREE.CapsuleGeometry(0.024, idx === 1 ? 0.12 : 0.08, 6, 10).rotateX(Math.PI / 2), catStripe);
            st.position.set(sx, 0.315, -0.22); catG.add(st);
        });

        // Twin Cream Muzzle Cheeks + Tiny Pink Nose
        [-0.10, 0.10].forEach((mx) => {
            const mz = new THREE.Mesh(new THREE.SphereGeometry(0.115, 16, 14), catCream);
            mz.scale.set(1.1, 0.55, 0.95); mz.position.set(mx, 0.31, 0.14); catG.add(mz);
        });
        const nose = new THREE.Mesh(new THREE.SphereGeometry(0.045, 14, 12), catPink);
        nose.scale.set(1.25, 0.7, 0.85); nose.position.set(0, 0.355, 0.09); catG.add(nose);

        // Glossy Dark Kawaii Eyes + White Specular Catchlights
        [-0.20, 0.20].forEach((ex) => {
            const eye = new THREE.Mesh(new THREE.SphereGeometry(0.068, 16, 14), eyeBlack);
            eye.scale.set(1, 0.62, 1); eye.position.set(ex, 0.315, -0.02); catG.add(eye);
            const glint = new THREE.Mesh(new THREE.SphereGeometry(0.022, 10, 10), eyeShine);
            glint.position.set(ex - 0.022, 0.355, -0.045); catG.add(glint);
        });

        // Soft Pink Blush Spots
        [-0.32, 0.32].forEach((cx) => {
            const blush = new THREE.Mesh(new THREE.SphereGeometry(0.082, 14, 14), catPink);
            blush.scale.set(1.2, 0.32, 0.85); blush.position.set(cx, 0.285, 0.09); catG.add(blush);
        });

        // Mint Collar Band + Hanging Gold Bell + Top Keychain Loop
        const collar = new THREE.Mesh(new THREE.TorusGeometry(0.30, 0.048, 12, 26, Math.PI).rotateX(Math.PI / 2), new THREE.MeshPhysicalMaterial({ color: 0x5CE0C4, roughness: 0.38, clearcoat: 0.35 }));
        collar.position.set(0, 0.02, 0.22); catG.add(collar);
        const bell = new THREE.Mesh(new THREE.SphereGeometry(0.115, 18, 16), brassMat);
        bell.position.set(0, 0.12, 0.52); catG.add(bell);
        const keychainRing = new THREE.Mesh(new THREE.TorusGeometry(0.13, 0.024, 10, 24).rotateX(Math.PI / 2), brassMat);
        keychainRing.position.set(0, 0.04, -0.60); catG.add(keychainRing);
        g.add(catG);

        // Chunky Butter-Yellow 3D Star Eraser + 2 Pastel Enamel Marbles inside the Tray
        const starShape = new THREE.Shape();
        for (let i = 0; i < 10; i++) {
            const rad = i % 2 === 0 ? 0.36 : 0.17;
            const ang = (i * Math.PI) / 5 - Math.PI / 2;
            const sx = Math.cos(ang) * rad, sy = Math.sin(ang) * rad;
            if (i === 0) starShape.moveTo(sx, sy); else starShape.lineTo(sx, sy);
        }
        starShape.closePath();
        const starEraser = new THREE.Mesh(
            new THREE.ExtrudeGeometry(starShape, { depth: 0.15, bevelEnabled: true, bevelThickness: 0.038, bevelSize: 0.036, bevelSegments: 5 }).rotateX(-Math.PI / 2),
            new THREE.MeshPhysicalMaterial({ color: 0xFFE066, roughness: 0.38, clearcoat: 0.28, bumpMap: clayBump, bumpScale: 0.01 })
        );
        starEraser.position.set(0.68, 0.20, -0.18);
        starEraser.rotation.y = 0.28;
        g.add(starEraser);

        // Tiny glossy pastel studio beads in tray corner
        [[0.46, 0.28, 0.44, 0x74B9FF], [0.84, 0.26, 0.38, 0xFF8EB8]].forEach(([bx, by, bz, col]) => {
            const bead = new THREE.Mesh(new THREE.SphereGeometry(0.13, 18, 16), new THREE.MeshPhysicalMaterial({ color: col, roughness: 0.14, clearcoat: 0.95 }));
            bead.position.set(bx, by, bz); g.add(bead);
        });

        registerProp(g, new THREE.Vector3(5.05, 0, 3.15), -0.32, -0.16);
    }

    // Re-sync emissive LCD/LED with current theme now that materials exist
    applyContactTheme(document.body.classList.contains('site-dark'));

    // Subtle Hover & Parallax Interactivity
    const raycaster = new THREE.Raycaster();
    const ndc = new THREE.Vector2();
    let ptrX = 0, ptrY = 0, smPtrX = 0, smPtrY = 0;
    let hoveredEntry = null;

    section.addEventListener('pointermove', (e) => {
        const rect = section.getBoundingClientRect();
        ptrX = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        ptrY = ((e.clientY - rect.top) / rect.height) * 2 - 1;
        ndc.x = ptrX; ndc.y = -ptrY;
        raycaster.setFromCamera(ndc, camera);
        const hits = raycaster.intersectObjects(propsGroup.children, true);
        hoveredEntry = hits.length ? (hits[0].object.userData.propEntry || null) : null;
    });
    section.addEventListener('pointerleave', () => { ptrX = 0; ptrY = 0; hoveredEntry = null; });

    function resize() {
        const w = section.clientWidth || 1200;
        const h = section.clientHeight || 720;
        const aspect = w / h;
        const pBoost = aspect < 1.05 ? Math.min(1, (1.05 - aspect) / 0.50) : 0;
        camera.fov = 31 + pBoost * 16;
        renderer.setSize(w, h, false);
        camera.aspect = aspect;
        camera.updateProjectionMatrix();
        const compact = (w < 1080 || aspect < 1.0) ? Math.max(0.62, Math.min(w / 1180, aspect / 1.15)) : 1.0;
        propsGroup.scale.setScalar(compact);
    }
    resize();
    window.addEventListener('resize', resize);

    let isVisible = false;
    let contactRafId = null;
    const flatClock = new THREE.Clock();
    let animT = 0;

    function startContactLoop() {
        if (!contactRafId) {
            flatClock.getDelta();
            contactRafId = requestAnimationFrame(animate);
        }
    }

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            isVisible = entries[0]?.isIntersecting ?? true;
            if (isVisible) startContactLoop();
        }, { rootMargin: '80px 0px' });
        io.observe(section);
    } else {
        isVisible = true;
    }

    function animate() {
        if (!isVisible) {
            contactRafId = null;
            return;
        }
        contactRafId = requestAnimationFrame(animate);
        const dt = Math.min(0.045, flatClock.getDelta() || 0.016);
        animT += dt * 1.12;

        const ptrSmooth = 1 - Math.exp(-dt * 4.2);
        const hopSmooth = 1 - Math.exp(-dt * 9.5);
        smPtrX += (ptrX - smPtrX) * ptrSmooth;
        smPtrY += (ptrY - smPtrY) * ptrSmooth;

        camera.position.x = 1.1 + smPtrX * 0.45;
        camera.position.z = 5.4 + smPtrY * 0.38;
        camera.lookAt(0, 0, 0.1);

        interactiveProps.forEach((p) => {
            p.targetHop = (p === hoveredEntry) ? 1 : 0;
            p.hop += (p.targetHop - p.hop) * hopSmooth;
            p.group.position.y = p.basePos.y + p.hop * 0.34;
            p.group.rotation.y = p.baseRotY + p.hop * p.hoverSpin;
        });

        // Update Volumetric GLSL Coffee Steam Shader Time
        steamUniforms.uTime.value = animT;

        renderer.render(scene, camera);
    }
    if (isVisible) startContactLoop();
    } // end initContact3D
});
</script>
