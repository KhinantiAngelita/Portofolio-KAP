{{-- resources/views/components/landing/portfolio-cover-opener.blade.php --}}
{{-- Floating Semi-Transparent "PORTOFOLIO" Glass Veil Directly Over the Sticky 3D Hero Studio (Dissolves Seamlessly on Scroll!) --}}
<style>
    /* Ensure position: sticky works natively on every browser */
    html, body {
        overflow-x: clip !important;
    }
    .kap-hero-runway {
        position: relative;
        width: 100%;
        height: 168svh;
    }
    .kap-hero-runway > .hero#heroCollageStage {
        position: sticky !important;
        top: 0 !important;
        height: 100svh !important;
        min-height: 100svh !important;
    }

    /* Floating Semi-Transparent Veil right over the live 3D Hero Studio */
    .kap-cover-veil {
        position: absolute;
        inset: 0;
        z-index: 12;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, rgba(235, 243, 255, 0.56) 0%, rgba(212, 229, 252, 0.44) 55%, rgba(168, 198, 240, 0.36) 100%);
        backdrop-filter: blur(7px) saturate(1.08);
        -webkit-backdrop-filter: blur(7px) saturate(1.08);
        user-select: none;
        cursor: pointer;
        will-change: opacity;
        transition: background 0.5s ease;
    }
    .kap-cover-veil.is-cleared {
        pointer-events: none !important;
        cursor: default;
    }

    /* Giant Floating Semi-Transparent Condensed "PORTOFOLIO" Typography */
    .kap-cover-word-wrap {
        position: relative;
        width: 95vw;
        max-width: 1660px;
        will-change: transform, opacity;
        transform: translate3d(0, 0, 0);
        pointer-events: none;
        animation: kapWordFloat 5.2s ease-in-out infinite;
    }
    @keyframes kapWordFloat {
        0%, 100% { margin-top: 0px; }
        50%      { margin-top: -10px; }
    }
    .kap-cover-word-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
        filter: drop-shadow(0 18px 36px rgba(28, 46, 88, 0.16));
    }
    .kap-cover-word-text {
        font-family: 'Anton', 'Syne', sans-serif;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: -0.015em;
    }

    /* Minimal Floating Scroll Cue at Bottom Center */
    .kap-cover-scroll-cue {
        position: absolute;
        left: 50%;
        bottom: 30px;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 20px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        background: rgba(255, 255, 255, 0.32);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #1A233A;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.35px;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(28, 42, 78, 0.12);
        transition: opacity 0.28s ease, transform 0.25s ease, background 0.2s ease;
    }
    .kap-cover-scroll-cue:hover {
        background: rgba(255, 255, 255, 0.52);
        transform: translateX(-50%) translateY(2px);
    }
    .kap-scroll-arrow {
        display: inline-block;
        animation: kapCueBounce 1.8s ease-in-out infinite;
    }
    @keyframes kapCueBounce {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(3px); }
    }

    /* Dark Mode Synchronization */
    html.site-dark .kap-cover-veil,
    body.site-dark .kap-cover-veil,
    body.hero-night-active .kap-cover-veil {
        background: linear-gradient(180deg, rgba(14, 18, 34, 0.62) 0%, rgba(16, 22, 42, 0.52) 55%, rgba(18, 25, 48, 0.44) 100%);
    }
    html.site-dark .kap-cover-scroll-cue,
    body.site-dark .kap-cover-scroll-cue,
    body.hero-night-active .kap-cover-scroll-cue {
        background: rgba(22, 28, 52, 0.55);
        border-color: rgba(255, 255, 255, 0.22);
        color: #F4F7FC;
    }

    @media (max-width: 768px), (orientation: portrait) and (max-width: 1080px) {
        .kap-hero-runway { height: 152svh; }
        .kap-cover-word-wrap { width: 96vw; }
        .kap-cover-scroll-cue { bottom: 24px; font-size: 11.5px; padding: 8px 16px; }
    }
</style>

<div class="kap-cover-veil" id="kapCoverVeil" aria-label="Scroll to unveil 3D Hero Studio">
    <div class="kap-cover-word-wrap" id="kapCoverWord">
        <svg class="kap-cover-word-svg" viewBox="0 0 1200 430" preserveAspectRatio="xMidYMid meet" role="img" aria-label="PORTOFOLIO">
            <defs>
                <linearGradient id="kapCoverGradLight" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.90" />
                    <stop offset="55%" stop-color="#E4F0FF" stop-opacity="0.78" />
                    <stop offset="100%" stop-color="#9BC4FA" stop-opacity="0.58" />
                </linearGradient>
                <linearGradient id="kapCoverGradDark" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#F4F8FF" stop-opacity="0.78" />
                    <stop offset="58%" stop-color="#94C0FA" stop-opacity="0.56" />
                    <stop offset="100%" stop-color="#4A89EB" stop-opacity="0.34" />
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
                  fill="url(#kapCoverGradLight)"
                  stroke="rgba(255,255,255,0.42)"
                  stroke-width="2">PORTOFOLIO</text>
        </svg>
    </div>

    <button type="button" class="kap-cover-scroll-cue" id="kapCoverScrollCue" aria-label="Scroll down to enter 3D Studio">
        <span>Scroll to enter studio</span>
        <span class="kap-scroll-arrow">↓</span>
    </button>
</div>

<script>
(function () {
    const runway    = document.getElementById('kapHeroRunway');
    const veil      = document.getElementById('kapCoverVeil');
    const word      = document.getElementById('kapCoverWord');
    const wordText  = document.getElementById('kapCoverWordText');
    const scrollCue = document.getElementById('kapCoverScrollCue');
    if (!runway || !veil) return;

    function syncCoverTheme() {
        const isDark = document.body.classList.contains('site-dark')
            || document.documentElement.classList.contains('site-dark')
            || document.body.classList.contains('hero-night-active');
        if (wordText) {
            wordText.setAttribute('fill', isDark ? 'url(#kapCoverGradDark)' : 'url(#kapCoverGradLight)');
            wordText.setAttribute('stroke', isDark ? 'rgba(180,214,255,0.28)' : 'rgba(255,255,255,0.42)');
        }
    }
    syncCoverTheme();
    new MutationObserver(syncCoverTheme).observe(document.body, { attributes: true, attributeFilter: ['class'] });

    // Click anywhere on floating veil or button -> smoothly scroll right to the crystal-clear 3D Hero Studio!
    function unveilHeroStudio() {
        const travel = Math.max(1, runway.offsetHeight - window.innerHeight);
        if (window.lenis && typeof window.lenis.scrollTo === 'function') {
            window.lenis.scrollTo(travel, { duration: 1.0 });
        } else {
            window.scrollTo({ top: travel, behavior: 'smooth' });
        }
    }
    veil.addEventListener('click', unveilHeroStudio);
    scrollCue?.addEventListener('click', (e) => { e.stopPropagation(); unveilHeroStudio(); });

    // Pure GPU scroll-driven dissolve: veil lifts & fades smoothly while 3D Hero Studio stays pinned directly behind it!
    let ticking = false;
    function updateVeilOnScroll() {
        ticking = false;
        const travel = Math.max(260, runway.offsetHeight - window.innerHeight);
        const y = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const p = Math.min(1, y / (travel * 0.88));
        const eased = 1 - Math.pow(1 - p, 2.2);

        const veilOpacity = Math.max(0, 1 - eased * 1.12);
        veil.style.opacity = veilOpacity.toFixed(3);
        veil.classList.toggle('is-cleared', p >= 0.72);

        if (word) {
            word.style.transform = `translate3d(0, ${(-eased * 85).toFixed(1)}px, 0) scale(${(1 + eased * 0.09).toFixed(4)})`;
        }
        if (scrollCue) {
            scrollCue.style.opacity = Math.max(0, 1 - p * 3.2).toFixed(3);
        }
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateVeilOnScroll);
        }
    }, { passive: true });
    updateVeilOnScroll();
})();
</script>
