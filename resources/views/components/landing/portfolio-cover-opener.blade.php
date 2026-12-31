{{-- resources/views/components/landing/portfolio-cover-opener.blade.php --}}
{{-- Floating Semi-Transparent "PORTOFOLIO" Directly in Front of the Extended Upper 3D Blue Pegboard Wall -> Smooth 3D Camera Pan Down to Computer/Desk on Scroll! --}}
<style>
    /* Ensure position: sticky works natively on every browser */
    html, body {
        overflow-x: clip !important;
    }
    .kap-hero-runway {
        position: relative;
        width: 100%;
        height: 178svh;
    }
    .kap-hero-runway > .hero#heroCollageStage {
        position: sticky !important;
        top: 0 !important;
        height: 100svh !important;
        min-height: 100svh !important;
    }

    /* Crystal-clear transparent overlay (ZERO heavy blur so the 3D blue pegboard holes stay razor-sharp right behind PORTOFOLIO!) */
    .kap-cover-veil {
        position: absolute;
        inset: 0;
        z-index: 12;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: transparent;
        user-select: none;
        cursor: pointer;
        will-change: opacity;
    }
    .kap-cover-veil.is-cleared {
        pointer-events: none !important;
        cursor: default;
    }

    /* Giant Floating Semi-Transparent Condensed "PORTOFOLIO" directly in front of the upper blue pegboard */
    .kap-cover-word-wrap {
        position: relative;
        width: 94vw;
        max-width: 1620px;
        will-change: transform, opacity;
        transform: translate3d(0, 0, 0);
        pointer-events: none;
        animation: kapWordFloat 5.2s ease-in-out infinite;
    }
    @keyframes kapWordFloat {
        0%, 100% { margin-top: 0px; }
        50%      { margin-top: -8px; }
    }
    .kap-cover-word-svg {
        width: 100%;
        height: auto;
        display: block;
        overflow: visible;
        filter: drop-shadow(0 16px 32px rgba(18, 34, 68, 0.22));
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
        bottom: 32px;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 20px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.42);
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.35px;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(18, 30, 58, 0.18);
        transition: opacity 0.28s ease, transform 0.25s ease, background 0.2s ease;
    }
    .kap-cover-scroll-cue:hover {
        background: rgba(255, 255, 255, 0.30);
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

    html.site-dark .kap-cover-scroll-cue,
    body.site-dark .kap-cover-scroll-cue,
    body.hero-night-active .kap-cover-scroll-cue {
        background: rgba(22, 28, 52, 0.55);
        border-color: rgba(255, 255, 255, 0.22);
        color: #F4F7FC;
    }

    @media (max-width: 768px), (orientation: portrait) and (max-width: 1080px) {
        .kap-hero-runway { height: 160svh; }
        .kap-cover-word-wrap { width: 95vw; }
        .kap-cover-scroll-cue { bottom: 24px; font-size: 11.5px; padding: 8px 16px; }
    }
</style>

<div class="kap-cover-veil" id="kapCoverVeil" aria-label="Scroll down to pan camera to 3D Studio Desk">
    <div class="kap-cover-word-wrap" id="kapCoverWord">
        <svg class="kap-cover-word-svg" viewBox="0 0 1200 430" preserveAspectRatio="xMidYMid meet" role="img" aria-label="PORTOFOLIO">
            <defs>
                <linearGradient id="kapCoverGradLight" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.88" />
                    <stop offset="55%" stop-color="#EAF3FF" stop-opacity="0.72" />
                    <stop offset="100%" stop-color="#CFE4FF" stop-opacity="0.48" />
                </linearGradient>
                <linearGradient id="kapCoverGradDark" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#F4F8FF" stop-opacity="0.80" />
                    <stop offset="58%" stop-color="#94C0FA" stop-opacity="0.54" />
                    <stop offset="100%" stop-color="#4A89EB" stop-opacity="0.30" />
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
                  stroke="rgba(255,255,255,0.45)"
                  stroke-width="2">PORTOFOLIO</text>
        </svg>
    </div>

    <button type="button" class="kap-cover-scroll-cue" id="kapCoverScrollCue" aria-label="Scroll down to enter 3D Studio">
        <span>Scroll to enter studio</span>
        <span class="kap-scroll-arrow">↓</span>
    </button>
</div>

<script>
// Initialize progress synchronously BEFORE hero-3d-studio.blade.php runs its pre-warm frame!
window.__kapHeroCoverProgress = (window.scrollY || 0) > 40 ? 1 : 0;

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
            wordText.setAttribute('stroke', isDark ? 'rgba(180,214,255,0.30)' : 'rgba(255,255,255,0.45)');
        }
    }
    syncCoverTheme();
    new MutationObserver(syncCoverTheme).observe(document.body, { attributes: true, attributeFilter: ['class'] });

    // Click anywhere on PORTOFOLIO cover -> smoothly pan 3D camera down to the computer & desk!
    function panDownToDesk() {
        const travel = Math.max(1, runway.offsetHeight - window.innerHeight);
        if (window.lenis && typeof window.lenis.scrollTo === 'function') {
            window.lenis.scrollTo(travel, { duration: 1.15 });
        } else {
            window.scrollTo({ top: travel, behavior: 'smooth' });
        }
    }
    veil.addEventListener('click', panDownToDesk);
    scrollCue?.addEventListener('click', (e) => { e.stopPropagation(); panDownToDesk(); });

    // Sync scroll with 3D camera vertical pan (upper pegboard -> computer/desk) & fade out PORTOFOLIO cleanly!
    let ticking = false;
    function updateCameraAndWord() {
        ticking = false;
        const travel = Math.max(260, runway.offsetHeight - window.innerHeight);
        const y = Math.max(0, window.scrollY || window.pageYOffset || 0);
        const p = Math.min(1, y / travel);
        // Smooth cubic ease for cinematic 3D camera pan
        const camEase = p < 0.5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2;
        window.__kapHeroCoverProgress = camEase;

        // PORTOFOLIO glides upward with the upper pegboard wall and fades out before reaching the computer!
        const wordFade = Math.max(0, 1 - p * 1.65);
        veil.style.opacity = wordFade.toFixed(3);
        veil.classList.toggle('is-cleared', p >= 0.55);

        if (word) {
            word.style.transform = `translate3d(0, ${(-p * 190).toFixed(1)}px, 0) scale(${(1 - p * 0.04).toFixed(4)})`;
        }
        if (scrollCue) {
            scrollCue.style.opacity = Math.max(0, 1 - p * 3.4).toFixed(3);
        }
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateCameraAndWord);
        }
    }, { passive: true });
    updateCameraAndWord();
})();
</script>
