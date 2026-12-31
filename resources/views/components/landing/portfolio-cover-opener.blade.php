{{-- resources/views/components/landing/portfolio-cover-opener.blade.php --}}
{{-- Monumental Full-Bleed "PORTOFOLIO" Editorial Cover with Hanging Kap Studio Orange Cat -> Seamless Scroll into 3D Hero Studio --}}
<style>
    /* Keep Kap. navbar logo crisp dark ink over the light #F4F8FE PORTOFOLIO cover (and crisp white in Dark Mode!) */
    body:not(.site-dark):not(.hero-night-active) .nav-root.is-hero-page:not(.scrolled) .nav-logo-img {
        filter: brightness(0) !important;
        opacity: 0.92 !important;
    }

    .kap-cover-opener {
        position: relative;
        width: 100%;
        height: 100svh;
        min-height: 600px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background-color: #F4F8FE;
        background-image:
            radial-gradient(rgba(46, 103, 200, 0.085) 1px, transparent 1px),
            linear-gradient(180deg, #F4F8FE 0%, #EEF5FE 58%, #CFE2FA 88%, #7DA4D9 100%);
        background-size: 22px 22px, 100% 100%;
        z-index: 4;
        user-select: none;
    }

    /* Seamless atmospheric bridge along bottom edge into 3D Hero pegboard wall */
    .kap-cover-opener::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 150px;
        background: linear-gradient(180deg, rgba(125, 164, 217, 0) 0%, rgba(92, 134, 194, 0.45) 62%, #5782BE 100%);
        pointer-events: none;
        z-index: 3;
    }

    /* Giant Edge-to-Edge Condensed "PORTOFOLIO" Typography Stage */
    .kap-cover-word-wrap {
        position: relative;
        width: 96vw;
        max-width: 1680px;
        z-index: 2;
        will-change: transform, opacity;
        transform: translate3d(0, 0, 0);
        margin-top: 2vh;
    }
    .kap-cover-word-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
    }
    .kap-cover-word-text {
        font-family: 'Anton', 'Syne', sans-serif;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: -0.015em;
    }

    /* Subtle Editorial Studio Meta Strip above bottom fold */
    .kap-cover-meta {
        position: absolute;
        left: 48px;
        bottom: 34px;
        z-index: 5;
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.4px;
        color: rgba(255, 255, 255, 0.88);
        text-shadow: 0 1px 8px rgba(28, 42, 74, 0.25);
        pointer-events: none;
    }
    .kap-cover-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #FFE566;
        box-shadow: 0 0 10px rgba(255, 229, 102, 0.75);
    }

    /* Clean Scroll Cue Button at Bottom Center */
    .kap-cover-scroll-cue {
        position: absolute;
        left: 50%;
        bottom: 28px;
        transform: translateX(-50%);
        z-index: 5;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.36);
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.3px;
        cursor: pointer;
        transition: opacity 0.3s ease, transform 0.25s ease, background 0.2s ease;
    }
    .kap-cover-scroll-cue:hover {
        background: rgba(255, 255, 255, 0.30);
        transform: translateX(-50%) translateY(2px);
    }
    .kap-cover-scroll-cue.is-hidden {
        opacity: 0;
        pointer-events: none;
    }
    .kap-scroll-arrow {
        display: inline-block;
        animation: kapCueBounce 1.8s ease-in-out infinite;
    }
    @keyframes kapCueBounce {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(3px); }
    }

    /* ── HANGING ORANGE KAP STUDIO CAT ON A STRING (TOP-RIGHT, SCROLL-DRIVEN!) ── */
    .kap-cat-rig {
        position: absolute;
        top: 0;
        right: clamp(7%, 11vw, 15%);
        z-index: 6;
        display: flex;
        flex-direction: column;
        align-items: center;
        transform-origin: top center;
        animation: kapCatSway 4.6s ease-in-out infinite;
        pointer-events: none;
    }
    @keyframes kapCatSway {
        0%, 100% { transform: rotate(-2.2deg); }
        50%      { transform: rotate(2.4deg); }
    }
    .kap-cat-string {
        width: 1.8px;
        height: clamp(240px, 44vh, 430px);
        background: linear-gradient(180deg, rgba(28, 24, 41, 0.22) 0%, rgba(28, 24, 41, 0.58) 100%);
        transform-origin: top center;
        will-change: transform;
    }
    .kap-cat-mascot-btn {
        background: none;
        border: none;
        padding: 0;
        margin-top: -10px;
        cursor: pointer;
        pointer-events: auto;
        transform-origin: top center;
        will-change: transform;
        transition: filter 0.2s ease;
        filter: drop-shadow(0 14px 22px rgba(28, 38, 72, 0.20));
    }
    .kap-cat-mascot-btn:hover {
        filter: drop-shadow(0 18px 28px rgba(46, 103, 200, 0.30));
    }
    .kap-cat-mascot-btn.is-booped {
        animation: kapCatBoop 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }
    @keyframes kapCatBoop {
        0%   { transform: scale(1, 1) rotate(0deg); }
        25%  { transform: scale(1.12, 0.88) rotate(-8deg); }
        55%  { transform: scale(0.94, 1.08) rotate(6deg); }
        80%  { transform: scale(1.03, 0.98) rotate(-2deg); }
        100% { transform: scale(1, 1) rotate(0deg); }
    }
    .kap-cat-svg {
        width: clamp(86px, 9.5vw, 128px);
        height: auto;
        display: block;
    }

    /* Dark Mode Synchronization */
    html.site-dark .kap-cover-opener,
    body.site-dark .kap-cover-opener {
        background-color: #121524 !important;
        background-image:
            radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
            linear-gradient(180deg, #121524 0%, #161C33 62%, #1C2747 90%, #1D2A4E 100%) !important;
    }
    html.site-dark .kap-cover-opener::after,
    body.site-dark .kap-cover-opener::after {
        background: linear-gradient(180deg, rgba(29, 42, 78, 0) 0%, rgba(23, 33, 62, 0.65) 65%, #182342 100%);
    }
    html.site-dark .kap-cat-string,
    body.site-dark .kap-cat-string {
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 229, 102, 0.55) 100%);
    }

    /* Responsive 9:16 Portrait & Mobile */
    @media (max-width: 768px), (orientation: portrait) and (max-width: 1080px) {
        .kap-cover-opener { min-height: 540px; }
        .kap-cover-word-wrap { width: 96vw; margin-top: 0; }
        .kap-cat-rig { right: 8%; }
        .kap-cat-string { height: clamp(190px, 34vh, 300px); }
        .kap-cat-svg { width: clamp(72px, 19vw, 102px); }
        .kap-cover-meta { display: none; }
        .kap-cover-scroll-cue { bottom: 24px; font-size: 11.5px; padding: 8px 16px; }
    }
</style>

<section class="kap-cover-opener" id="kapCoverOpener" aria-label="Kap Studio Portfolio Cover">
    {{-- Monumental Full-Bleed Condensed "PORTOFOLIO" Display --}}
    <div class="kap-cover-word-wrap" id="kapCoverWord">
        <svg class="kap-cover-word-svg" viewBox="0 0 1200 430" preserveAspectRatio="xMidYMid meet" role="img" aria-label="PORTOFOLIO">
            <defs>
                <linearGradient id="kapCoverGradLight" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#9BC4FA" />
                    <stop offset="52%" stop-color="#76ACF6" />
                    <stop offset="100%" stop-color="#5B95EC" stop-opacity="0.72" />
                </linearGradient>
                <linearGradient id="kapCoverGradDark" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#2D457C" />
                    <stop offset="55%" stop-color="#223462" />
                    <stop offset="100%" stop-color="#19284E" stop-opacity="0.75" />
                </linearGradient>
            </defs>
            <text id="kapCoverWordText"
                  class="kap-cover-word-text"
                  x="600"
                  y="368"
                  text-anchor="middle"
                  font-size="370"
                  textLength="1165"
                  lengthAdjust="spacingAndGlyphs"
                  fill="url(#kapCoverGradLight)">PORTOFOLIO</text>
        </svg>
    </div>

    {{-- Hanging Cute Kap Studio Orange Cat on a String (Scrolls Down Toward the 3D Desk!) --}}
    <div class="kap-cat-rig" id="kapCatRig">
        <div class="kap-cat-string" id="kapCatString"></div>
        <button type="button" class="kap-cat-mascot-btn" id="kapCatMascotBtn" title="Enter 3D Studio ↓" aria-label="Scroll down to 3D Hero Studio">
            <svg class="kap-cat-svg" viewBox="0 0 140 156" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- String knot loop at top --}}
                <circle cx="70" cy="14" r="5" stroke="#1C1829" stroke-width="2.5" fill="#FFE566"/>
                {{-- Cute dangling little paws holding the string --}}
                <ellipse cx="56" cy="28" rx="9" ry="7" fill="#F5A14B" stroke="#C87225" stroke-width="1.5"/>
                <ellipse cx="84" cy="28" rx="9" ry="7" fill="#F5A14B" stroke="#C87225" stroke-width="1.5"/>
                {{-- Plump round body --}}
                <ellipse cx="70" cy="108" rx="36" ry="30" fill="url(#kapCatFur)" stroke="#D47E2C" stroke-width="1.5"/>
                {{-- Cream belly patch --}}
                <ellipse cx="70" cy="113" rx="22" ry="18" fill="#FFF2DC"/>
                {{-- Cute dangling tail --}}
                <path d="M104 114 C122 114, 128 96, 118 86" stroke="#F0943B" stroke-width="10" stroke-linecap="round"/>
                <path d="M104 114 C122 114, 128 96, 118 86" stroke="#FFF2DC" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="6 14"/>
                {{-- Little back feet --}}
                <ellipse cx="52" cy="136" rx="10" ry="7" fill="#F5A14B" stroke="#D47E2C" stroke-width="1.5"/>
                <ellipse cx="88" cy="136" rx="10" ry="7" fill="#F5A14B" stroke="#D47E2C" stroke-width="1.5"/>
                {{-- Red collar + Golden bell (Matches 3D Desk Cat!) --}}
                <path d="M44 86 Q70 96 96 86" stroke="#E04B4B" stroke-width="6.5" stroke-linecap="round"/>
                <circle cx="70" cy="94" r="6" fill="#FFE566" stroke="#C88E1A" stroke-width="1.5"/>
                <circle cx="70" cy="95.5" r="1.4" fill="#9E6A0C"/>
                {{-- Cat Ears --}}
                <path d="M36 52 L28 20 L56 36 Z" fill="#F49B42" stroke="#D47E2C" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M38 46 L34 28 L50 38 Z" fill="#FFB8C4"/>
                <path d="M104 52 L112 20 L84 36 Z" fill="#F49B42" stroke="#D47E2C" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M102 46 L106 28 L90 38 Z" fill="#FFB8C4"/>
                {{-- Round Fluffy Cat Head --}}
                <ellipse cx="70" cy="60" rx="40" ry="33" fill="url(#kapCatFur)" stroke="#D47E2C" stroke-width="1.5"/>
                {{-- Forehead tabby stripes --}}
                <path d="M62 29 L64 38 M70 27 L70 39 M78 29 L76 38" stroke="#C96D1E" stroke-width="2.6" stroke-linecap="round"/>
                {{-- Rosy Cheeks --}}
                <ellipse cx="44" cy="67" rx="7" ry="4.5" fill="#FF9AA8" opacity="0.65"/>
                <ellipse cx="96" cy="67" rx="7" ry="4.5" fill="#FF9AA8" opacity="0.65"/>
                {{-- Big Glossy Eyes with Catchlights --}}
                <circle cx="53" cy="58" r="6.2" fill="#1C1829"/>
                <circle cx="51" cy="55.8" r="2.2" fill="#FFFFFF"/>
                <circle cx="55.2" cy="60.4" r="1.0" fill="#FFFFFF"/>
                <circle cx="87" cy="58" r="6.2" fill="#1C1829"/>
                <circle cx="85" cy="55.8" r="2.2" fill="#FFFFFF"/>
                <circle cx="89.2" cy="60.4" r="1.0" fill="#FFFFFF"/>
                {{-- Tiny Pink Nose & ":3" Cat Smile --}}
                <polygon points="70,63 66.8,66.2 73.2,66.2" fill="#F07B8C"/>
                <path d="M63 68.5 Q66.5 72.5 70 68.5 Q73.5 72.5 77 68.5" stroke="#4A2B16" stroke-width="2" stroke-linecap="round" fill="none"/>
                {{-- Whiskers --}}
                <path d="M34 62 L21 60 M34 68 L22 70 M106 62 L119 60 M106 68 L118 70" stroke="#9B5A24" stroke-width="1.6" stroke-linecap="round"/>
                <defs>
                    <linearGradient id="kapCatFur" x1="30" y1="26" x2="110" y2="128" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFBE6B"/>
                        <stop offset="55%" stop-color="#F59B42"/>
                        <stop offset="100%" stop-color="#E27E26"/>
                    </linearGradient>
                </defs>
            </svg>
        </button>
    </div>

    <div class="kap-cover-meta" aria-hidden="true">
        <span class="kap-cover-dot"></span>
        <span>KAP STUDIO · 2026</span>
    </div>

    <button type="button" class="kap-cover-scroll-cue" id="kapCoverScrollCue" aria-label="Scroll down to 3D Hero Studio">
        <span>Enter 3D Studio</span>
        <span class="kap-scroll-arrow">↓</span>
    </button>
</section>

<script>
(function () {
    const cover     = document.getElementById('kapCoverOpener');
    const word      = document.getElementById('kapCoverWord');
    const wordText  = document.getElementById('kapCoverWordText');
    const catString = document.getElementById('kapCatString');
    const catBtn    = document.getElementById('kapCatMascotBtn');
    const scrollCue = document.getElementById('kapCoverScrollCue');
    if (!cover) return;

    // Sync SVG fill gradient with Light / Dark mode
    function syncCoverTheme() {
        const isDark = document.body.classList.contains('site-dark') || document.documentElement.classList.contains('site-dark');
        if (wordText) wordText.setAttribute('fill', isDark ? 'url(#kapCoverGradDark)' : 'url(#kapCoverGradLight)');
    }
    syncCoverTheme();
    new MutationObserver(syncCoverTheme).observe(document.body, { attributes: true, attributeFilter: ['class'] });

    // Smooth scroll straight into the 3D Hero Desk Studio
    function goToHeroStudio() {
        const hero = document.getElementById('heroCollageStage');
        if (!hero) return;
        if (window.lenis && typeof window.lenis.scrollTo === 'function') {
            window.lenis.scrollTo(hero, { duration: 1.15 });
        } else {
            hero.scrollIntoView({ behavior: 'smooth' });
        }
    }
    scrollCue?.addEventListener('click', goToHeroStudio);
    catBtn?.addEventListener('click', () => {
        catBtn.classList.remove('is-booped');
        void catBtn.offsetWidth;
        catBtn.classList.add('is-booped');
        setTimeout(goToHeroStudio, 220);
    });

    // GPU-only scroll parallax: PORTOFOLIO glides upward while the hanging orange cat rappels smoothly down toward the 3D desk!
    let ticking = false;
    function updateCoverScroll() {
        ticking = false;
        const h = cover.offsetHeight || window.innerHeight;
        const y = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const p = Math.min(1, y / h);

        if (word) {
            word.style.transform = `translate3d(0, ${(-p * 110).toFixed(1)}px, 0) scale(${(1 + p * 0.045).toFixed(4)})`;
            word.style.opacity   = (1 - p * 0.55).toFixed(3);
        }
        if (catString && catBtn) {
            const drop = Math.min(h * 0.42, y * 0.44);
            const baseH = catString.offsetHeight || 320;
            catString.style.transform = `scaleY(${(1 + drop / baseH).toFixed(4)})`;
            catBtn.style.transform    = `translate3d(0, ${drop.toFixed(1)}px, 0)`;
        }
        if (scrollCue) {
            scrollCue.classList.toggle('is-hidden', y > 45);
        }
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateCoverScroll);
        }
    }, { passive: true });
    updateCoverScroll();
})();
</script>
