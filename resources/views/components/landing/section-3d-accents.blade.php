{{-- resources/views/components/landing/section-3d-accents.blade.php --}}
{{-- Unified Blender-Grade 3D Ambient Studio Backdrop + Anchor Accents (Discipline Paper Plane · About Creative Totem · Contact Interactive Envelope) --}}
<style>
    /* Fixed 3D Studio Backdrop matching Hero Pegboard & Sunlight Theme! */
    .section-3d-backdrop {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(180deg, #EEF3FA 0%, #F5F2FB 52%, #EFF3FA 100%);
        opacity: 0;
        transition: opacity 0.45s ease;
    }
    .section-3d-backdrop.is-active {
        opacity: 1;
    }
    .section-3d-canvas {
        width: 100% !important;
        height: 100% !important;
        display: block;
    }

    /* Keep below-Hero sections transparent enough for the continuous 3D background while keeping foreground text crisp */
    .hangar-section,
    .fan-section,
    .about-section,
    .workflow-section,
    .contact-section {
        background: transparent !important;
        position: relative;
        z-index: 2;
    }
    .hangar-section > *,
    .fan-section > *,
    .about-section > *,
    .workflow-section > *,
    .contact-section > * {
        position: relative;
        z-index: 2;
    }
    .hero#heroCollageStage {
        position: relative;
        z-index: 4;
    }
    footer, .site-footer {
        position: relative;
        z-index: 3;
    }

    @media (max-width: 960px) {
        .section-3d-backdrop { opacity: 0.45; }
    }
</style>

<div class="section-3d-backdrop" id="section3dBackdrop" aria-hidden="true">
    <canvas class="section-3d-canvas" id="section3dCanvas"></canvas>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const backdrop  = document.getElementById('section3dBackdrop');
    const canvas    = document.getElementById('section3dCanvas');
    const heroEl    = document.getElementById('heroCollageStage');
    const hangarEl  = document.getElementById('hangarSection');
    const aboutEl   = document.querySelector('.about-section');
    const contactEl = document.getElementById('contact');

    if (!backdrop || !canvas || typeof THREE === 'undefined') return;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
    } catch (e) {
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.02;

    const scene = new THREE.Scene();
    scene.fog = new THREE.Fog(0xEEF3FA, 12, 26);

    // High-contrast Softbox Studio HDR Reflections (matching Hero 3D Blender aesthetic!)
    {
        const pmrem = new THREE.PMREMGenerator(renderer);
        const envScene = new THREE.Scene();
        envScene.background = new THREE.Color(0xDCD4F4);
        const s1 = new THREE.Mesh(new THREE.PlaneGeometry(14, 14), new THREE.MeshBasicMaterial({ color: 0xFFF7EB, side: THREE.DoubleSide }));
        s1.position.set(8, 9, 7); s1.lookAt(0, 0, 0); envScene.add(s1);
        const s2 = new THREE.Mesh(new THREE.PlaneGeometry(14, 14), new THREE.MeshBasicMaterial({ color: 0xCBE0FF, side: THREE.DoubleSide }));
        s2.position.set(-8, 4, 6); s2.lookAt(0, 0, 0); envScene.add(s2);
        scene.environment = pmrem.fromScene(envScene, 0.035).texture;
        pmrem.dispose();
    }

    const camera = new THREE.PerspectiveCamera(34, 1, 0.1, 60);
    camera.position.set(0, 0, 11.5);

    scene.add(new THREE.HemisphereLight(0xFFF9FF, 0xD2C4F2, 0.85));
    const keyL = new THREE.DirectionalLight(0xFFF1DC, 1.85);
    keyL.position.set(7, 8, 8);
    scene.add(keyL);
    const rimL = new THREE.DirectionalLight(0xB4D2FF, 0.72);
    rimL.position.set(-7, -3, 5);
    scene.add(rimL);

    // Subtle PBR Grain Bump for matte-clay / ceramic Blender finish
    const bumpC = document.createElement('canvas'); bumpC.width = 128; bumpC.height = 128;
    const bCtx = bumpC.getContext('2d');
    const bImg = bCtx.createImageData(128, 128);
    for (let i = 0; i < bImg.data.length; i += 4) {
        const v = 122 + Math.floor(Math.random() * 14);
        bImg.data[i] = bImg.data[i+1] = bImg.data[i+2] = v; bImg.data[i+3] = 255;
    }
    bCtx.putImageData(bImg, 0, 0);
    const clayBump = new THREE.CanvasTexture(bumpC);
    clayBump.wrapS = clayBump.wrapT = THREE.RepeatWrapping; clayBump.repeat.set(3, 3);

    const pMat = (hex, r = 0.36, m = 0.04, cc = 0.42) => new THREE.MeshPhysicalMaterial({
        color: hex, roughness: r, metalness: m, clearcoat: cc, clearcoatRoughness: 0.24,
        bumpMap: clayBump, bumpScale: 0.004,
    });
    const matCream    = pMat(0xFAF6EE, 0.40, 0.03, 0.30);
    const matLavender = pMat(0xA488EE, 0.32, 0.05, 0.48);
    const matPink     = pMat(0xF49EC6, 0.32, 0.05, 0.48);
    const matSky      = pMat(0x9BC6FF, 0.34, 0.05, 0.45);
    const matPeach    = pMat(0xFFA872, 0.32, 0.05, 0.48);
    const matBrass    = new THREE.MeshStandardMaterial({ color: 0xE8C078, roughness: 0.20, metalness: 0.88 });
    const matInk      = pMat(0x1E1830, 0.34, 0.14, 0.40);
    const matFrosted  = new THREE.MeshPhysicalMaterial({
        color: 0xEFEAFF, transparent: true, opacity: 0.56, roughness: 0.18, metalness: 0.04, clearcoat: 0.9,
    });

    function roundedBox(w, h, d, r, mat, bevel = 0.025) {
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
        const geo = new THREE.ExtrudeGeometry(s, {
            depth: d, bevelEnabled: true, bevelSegments: 4, steps: 1, bevelSize: bevel, bevelThickness: bevel,
        });
        geo.center();
        return new THREE.Mesh(geo, mat);
    }

    // ═══════════════════════════════════════════════════════════════
    // 1. UNIFIED 3D STUDIO PEGBOARD BACKDROP (100% Same Room DNA as the Hero Section!)
    // ═══════════════════════════════════════════════════════════════
    const ambientGroup = new THREE.Group();
    scene.add(ambientGroup);

    // Soft Airy Studio Pegboard Wall Texture (gentle recessed dot-grid matching Hero pegboard, high 2D text contrast!)
    const pC = document.createElement('canvas'); pC.width = 256; pC.height = 256;
    const pCtx = pC.getContext('2d');
    pCtx.fillStyle = '#EEF3FA';
    pCtx.fillRect(0, 0, 256, 256);
    for (let i = 0; i < 650; i++) {
        pCtx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.22)' : 'rgba(90,115,155,0.035)';
        pCtx.fillRect(Math.random() * 256, Math.random() * 256, 2, 2);
    }
    for (let gy = 32; gy < 256; gy += 64) {
        for (let gx = 32; gx < 256; gx += 64) {
            const hg = pCtx.createRadialGradient(gx - 2, gy - 2, 1, gx, gy, 10);
            hg.addColorStop(0.0, 'rgba(98, 124, 168, 0.22)');
            hg.addColorStop(0.7, 'rgba(136, 158, 196, 0.10)');
            hg.addColorStop(1.0, 'rgba(255, 255, 255, 0.0)');
            pCtx.fillStyle = hg;
            pCtx.beginPath(); pCtx.arc(gx, gy, 10, 0, Math.PI * 2); pCtx.fill();
            // Subtle bottom-right rim highlight on each peg hole (same lighting direction as Hero!)
            pCtx.strokeStyle = 'rgba(255, 255, 255, 0.55)';
            pCtx.lineWidth = 1.5;
            pCtx.beginPath(); pCtx.arc(gx, gy, 9.5, 0.15, Math.PI * 0.72); pCtx.stroke();
        }
    }
    const studioPegTex = new THREE.CanvasTexture(pC);
    studioPegTex.colorSpace = THREE.SRGBColorSpace;
    studioPegTex.wrapS = studioPegTex.wrapT = THREE.RepeatWrapping;
    studioPegTex.repeat.set(9, 6);

    const pegBackdropWall = new THREE.Mesh(
        new THREE.PlaneGeometry(26, 18),
        new THREE.MeshStandardMaterial({ map: studioPegTex, roughness: 0.88, metalness: 0.0 })
    );
    pegBackdropWall.position.set(0, 0, -6.5);
    ambientGroup.add(pegBackdropWall);

    // Subtle Warm Afternoon Window Sunbeam Diagonals (same sunlight direction as Hero window!)
    const sunC = document.createElement('canvas'); sunC.width = 256; sunC.height = 128;
    const sCtx = sunC.getContext('2d');
    const sg = sCtx.createRadialGradient(128, 64, 8, 128, 64, 122);
    sg.addColorStop(0.0, 'rgba(255, 232, 192, 0.34)');
    sg.addColorStop(0.55, 'rgba(255, 224, 178, 0.12)');
    sg.addColorStop(1.0, 'rgba(255, 224, 178, 0.0)');
    sCtx.fillStyle = sg; sCtx.fillRect(0, 0, 256, 128);
    const sunBeamTex = new THREE.CanvasTexture(sunC);
    const sunBeamMat = new THREE.MeshBasicMaterial({ map: sunBeamTex, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending });
    const sunRays = [];
    [
        { x:  4.5, y:  2.2, rz: -0.52, w: 14, h: 3.4 },
        { x: -2.5, y: -1.8, rz: -0.52, w: 13, h: 3.0 },
    ].forEach((cfg, idx) => {
        const m = new THREE.Mesh(new THREE.PlaneGeometry(cfg.w, cfg.h), sunBeamMat);
        m.position.set(cfg.x, cfg.y, -5.6); m.rotation.z = cfg.rz;
        ambientGroup.add(m);
        sunRays.push({ mesh: m, baseY: cfg.y, ph: idx * 2.1 });
    });

    // Subtle 3D Wooden Oak & Pastel Pegboard Pins along far outer edges (tactile Hero Studio continuity!)
    const matOakPeg = pMat(0xDEC09A, 0.45, 0.02, 0.25);
    const ambItems = [];
    [
        { x: -6.2, y:  2.1, mat: matOakPeg },
        { x: -6.4, y: -1.9, mat: matPink   },
        { x:  6.3, y:  1.7, mat: matOakPeg },
        { x:  6.1, y: -2.2, mat: matSky    },
    ].forEach((cfg, idx) => {
        const pin = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.14, 0.46, 20), cfg.mat);
        pin.rotation.x = Math.PI / 2;
        pin.position.set(cfg.x, cfg.y, -5.8);
        ambientGroup.add(pin);
        ambItems.push({ mesh: pin, baseY: cfg.y, baseX: cfg.x, baseRx: Math.PI / 2, baseRy: 0, sp: 0.25, ph: idx * 1.4 });
    });

    // ═══════════════════════════════════════════════════════════════
    // 2. DISCIPLINE SECTION ACCENT: SCULPTED 3D STUDIO AIRWAYS PAPER PLANE
    // ═══════════════════════════════════════════════════════════════
    const planeGroup = new THREE.Group();
    scene.add(planeGroup);
    {
        const wingLGeo = new THREE.BufferGeometry();
        wingLGeo.setAttribute('position', new THREE.BufferAttribute(new Float32Array([
            0.0, 0.0,  1.25,   -1.02, 0.18, -0.82,   -0.18, 0.07, -0.82,
        ]), 3));
        wingLGeo.computeVertexNormals();

        const wingRGeo = new THREE.BufferGeometry();
        wingRGeo.setAttribute('position', new THREE.BufferAttribute(new Float32Array([
            0.0, 0.0,  1.25,    0.18, 0.07, -0.82,    1.02, 0.18, -0.82,
        ]), 3));
        wingRGeo.computeVertexNormals();

        const keelLGeo = new THREE.BufferGeometry();
        keelLGeo.setAttribute('position', new THREE.BufferAttribute(new Float32Array([
            0.0, 0.0,  1.25,   -0.18, 0.07, -0.82,    0.0, -0.30, -0.68,
        ]), 3));
        keelLGeo.computeVertexNormals();

        const keelRGeo = new THREE.BufferGeometry();
        keelRGeo.setAttribute('position', new THREE.BufferAttribute(new Float32Array([
            0.0, 0.0,  1.25,    0.0, -0.30, -0.68,    0.18, 0.07, -0.82,
        ]), 3));
        keelRGeo.computeVertexNormals();

        const matWingTop = pMat(0xFEFCFF, 0.30, 0.04, 0.55); matWingTop.side = THREE.DoubleSide;
        const matKeel    = pMat(0x9E82EA, 0.32, 0.06, 0.45); matKeel.side = THREE.DoubleSide;

        planeGroup.add(new THREE.Mesh(wingLGeo, matWingTop));
        planeGroup.add(new THREE.Mesh(wingRGeo, matWingTop));
        planeGroup.add(new THREE.Mesh(keelLGeo, matKeel));
        planeGroup.add(new THREE.Mesh(keelRGeo, matKeel));

        // Signature Pastel Peach & Pink Accent Strips on Wings
        const stripeR = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.022, 1.18), matPeach);
        stripeR.position.set(0.36, 0.10, -0.18); stripeR.rotation.y = -0.36;
        planeGroup.add(stripeR);
        const stripeL = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.020, 0.92), matPink);
        stripeL.position.set(-0.34, 0.10, -0.24); stripeL.rotation.y = 0.34;
        planeGroup.add(stripeL);
    }
    planeGroup.scale.setScalar(0.84);

    // ═══════════════════════════════════════════════════════════════
    // 3. ABOUT SECTION ACCENT: 3D CREATIVE CRAFT TOTEM (SWATCH FAN + BRASS RING + PEN NIB)
    // ═══════════════════════════════════════════════════════════════
    const totemGroup = new THREE.Group();
    scene.add(totemGroup);
    {
        const ring = new THREE.Mesh(new THREE.TorusGeometry(0.74, 0.068, 22, 48), matBrass);
        ring.rotation.x = 0.42;
        totemGroup.add(ring);

        [
            { mat: matLavender, rz:  0.34, x: -0.18, z: -0.06 },
            { mat: matPink,     rz:  0.11, x: -0.06, z: -0.02 },
            { mat: matSky,      rz: -0.12, x:  0.06, z:  0.02 },
            { mat: matPeach,    rz: -0.34, x:  0.18, z:  0.06 },
        ].forEach(sw => {
            const card = roundedBox(0.36, 0.72, 0.04, 0.04, sw.mat, 0.01);
            card.position.set(sw.x, 0, sw.z);
            card.rotation.z = sw.rz;
            totemGroup.add(card);
        });

        // Subtle Code-Tag / Studio Sphere Orbiting the Ring
        const orb = new THREE.Mesh(new THREE.SphereGeometry(0.11, 18, 18), matCream);
        orb.position.set(0.68, 0.30, 0.18);
        totemGroup.add(orb);
    }
    totemGroup.scale.setScalar(0.86);

    // ═══════════════════════════════════════════════════════════════
    // 4. CONTACT SECTION CLOSING BOOKEND: INTERACTIVE 3D STUDIO ENVELOPE!
    // ═══════════════════════════════════════════════════════════════
    const envGroup = new THREE.Group();
    scene.add(envGroup);
    let envFlapPivot;
    {
        const envBody = roundedBox(1.56, 1.02, 0.11, 0.08, matCream, 0.02);
        envGroup.add(envBody);

        // Crisp Blue/Lavender Studio Letter Card sliding upward when hovered!
        const letterCard = roundedBox(1.34, 0.80, 0.036, 0.05, matSky, 0.01);
        letterCard.position.set(0, 0.04, 0.01);
        envGroup.add(letterCard);
        envGroup.userData.letterCard = letterCard;

        // Inner Gold Trim Accent on Letter Card
        const cardStripe = new THREE.Mesh(new THREE.BoxGeometry(0.86, 0.06, 0.044), matPeach);
        cardStripe.position.set(0, 0.22, 0.012);
        letterCard.add(cardStripe);

        // Hinged Blush-Pink Triangular Envelope Flap
        envFlapPivot = new THREE.Group();
        envFlapPivot.position.set(0, 0.50, 0.065);
        envGroup.add(envFlapPivot);

        const flapShape = new THREE.Shape();
        flapShape.moveTo(-0.76, 0); flapShape.lineTo(0.76, 0); flapShape.lineTo(0, -0.54); flapShape.closePath();
        const flapGeo = new THREE.ExtrudeGeometry(flapShape, { depth: 0.024, bevelEnabled: true, bevelSize: 0.012, bevelThickness: 0.012, bevelSegments: 3 });
        const flapMesh = new THREE.Mesh(flapGeo, matPink);
        envFlapPivot.add(flapMesh);

        // Glossy Lavender Wax Seal with Gold Rim
        const seal = new THREE.Mesh(new THREE.CylinderGeometry(0.125, 0.135, 0.038, 26), matLavender);
        seal.rotation.x = Math.PI / 2;
        seal.position.set(0, -0.45, 0.038);
        envFlapPivot.add(seal);
        const sealRim = new THREE.Mesh(new THREE.TorusGeometry(0.125, 0.016, 10, 26), matBrass);
        sealRim.position.set(0, -0.45, 0.056);
        envFlapPivot.add(sealRim);
    }
    envGroup.scale.setScalar(0.78);

    // Hovering ANY Contact CTA button warmly opens the 3D Envelope!
    let contactHover = false;
    if (contactEl) {
        contactEl.querySelectorAll('a, button').forEach(el => {
            el.addEventListener('mouseenter', () => { contactHover = true; });
            el.addEventListener('mouseleave', () => { contactHover = false; });
        });
    }

    // ── Helper: Pin 3D Accent cleanly to Specific Viewport Anchor Point Inside Section ──
    function syncAnchorToRect(obj3d, el, sideX, normHeightPoint = 0.22) {
        if (!el) { obj3d.visible = false; return; }
        const rect = el.getBoundingClientRect();
        const vh = window.innerHeight || 900;
        const vw = window.innerWidth || 1440;
        const screenY = rect.top + rect.height * normHeightPoint;
        if (screenY < -180 || screenY > vh + 180) {
            obj3d.visible = false;
            return;
        }
        obj3d.visible = true;
        const centerNormY = (screenY / vh) * 2 - 1;
        const vFovRad = THREE.MathUtils.degToRad(camera.fov);
        const halfH = Math.tan(vFovRad / 2) * camera.position.z;
        const halfW = halfH * (vw / vh);
        obj3d.position.x = sideX * halfW;
        obj3d.position.y = -centerNormY * halfH;
        obj3d.position.z = 0;
    }

    let mouseX = 0, mouseY = 0;
    window.addEventListener('pointermove', (e) => {
        mouseX = (e.clientX / Math.max(1, window.innerWidth) - 0.5) * 2;
        mouseY = (e.clientY / Math.max(1, window.innerHeight) - 0.5) * 2;
    }, { passive: true });

    function resize() {
        const w = Math.max(1, window.innerWidth);
        const h = Math.max(1, window.innerHeight);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    let clockTime = 0, lastTs = performance.now(), flapOpenAmt = 0;

    function animate(ts) {
        const dt = Math.min(0.05, (ts - lastTs) / 1000);
        lastTs = ts;
        clockTime += dt;

        const heroBottom = heroEl ? heroEl.getBoundingClientRect().bottom : 0;
        const shouldShow = heroBottom < window.innerHeight * 0.96;
        backdrop.classList.toggle('is-active', shouldShow);

        if (shouldShow) {
            const scrollNorm = window.scrollY / Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
            const isWide = window.innerWidth > 1060;

            // Smooth parallax scroll on the matching Studio Pegboard Wall & Afternoon Sunbeams!
            studioPegTex.offset.y = -scrollNorm * 1.85;
            studioPegTex.offset.x = mouseX * 0.04;
            sunRays.forEach(sr => {
                sr.mesh.position.y = sr.baseY + Math.sin(clockTime * 0.35 + sr.ph) * 0.25 + (scrollNorm - 0.5) * 1.4;
            });

            ambItems.forEach(item => {
                item.mesh.position.y = item.baseY + (scrollNorm - 0.5) * 1.8;
                item.mesh.position.x = item.baseX - mouseX * 0.14;
            });

            // 1. Discipline Section — Paper Plane hovering cleanly beside Heading on Upper-Right
            const hangarHead = hangarEl ? (hangarEl.querySelector('.hangar-head') || hangarEl) : null;
            syncAnchorToRect(planeGroup, hangarHead, isWide ? 0.58 : 0.44, 0.45);
            if (planeGroup.visible) {
                planeGroup.position.y += Math.sin(clockTime * 1.45) * 0.14;
                planeGroup.rotation.set(0.22 - mouseY * 0.18, -0.72 + mouseX * 0.24, -0.18 + Math.sin(clockTime * 1.1) * 0.08);
            }

            // 2. About Section — Creative Totem hovering cleanly on Right Open Side
            syncAnchorToRect(totemGroup, aboutEl, isWide ? 0.56 : 0.42, 0.56);
            if (totemGroup.visible) {
                totemGroup.position.y += Math.sin(clockTime * 1.15 + 1.2) * 0.12;
                totemGroup.rotation.y = -0.34 + Math.sin(clockTime * 0.58) * 0.30 + mouseX * 0.26;
                totemGroup.rotation.x = 0.14 - mouseY * 0.16;
            }

            // 3. Contact Section — Closing Interactive 3D Envelope beside Headline
            syncAnchorToRect(envGroup, contactEl, isWide ? 0.72 : 0.48, 0.39);
            if (envGroup.visible) {
                envGroup.position.y += Math.sin(clockTime * 1.3 + 2.0) * 0.13;
                envGroup.rotation.set(0.14 - mouseY * 0.14, -0.38 + mouseX * 0.22, 0.05);
                flapOpenAmt += ((contactHover ? 1 : 0) - flapOpenAmt) * 0.10;
                envFlapPivot.rotation.x = -flapOpenAmt * 2.05;
                envGroup.userData.letterCard.position.y = 0.04 + flapOpenAmt * 0.36;
            }

            renderer.render(scene, camera);
        }

        requestAnimationFrame(animate);
    }

    requestAnimationFrame(animate);
});
</script>
