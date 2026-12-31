{{-- resources/views/components/landing/portfolio-cover-opener.blade.php --}}
{{-- Floating Semi-Transparent Staggered "PORTOFOLIO" Directly Over Extended 3D Blue Pegboard -> Cinematic 3D Crane-Down Camera Pan to Desk! --}}
<style>
    /* Ensure position: sticky works natively on every browser */
    html, body {
        overflow-x: clip !important;
    }
    .kap-hero-runway {
        position: relative;
        width: 100%;
        height: 185svh;
    }
    .kap-hero-runway > .hero#heroCollageStage {
        position: sticky !important;
        top: 0 !important;
        height: 100svh !important;
        min-height: 100svh !important;
    }

    /* Crystal-clear transparent overlay directly over the 3D blue pegboard */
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
        perspective: 1100px;
    }
    .kap-cover-veil.is-cleared {
        pointer-events: none !important;
        cursor: default;
    }

    /* Monumental Full-Bleed Staggered Letter Stage */
    .kap-cover-word-wrap {
        position: relative;
        width: 94vw;
        max-width: 1640px;
        font-size: clamp(74px, 16.0vw, 270px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        pointer-events: none;
        will-change: transform, opacity;
        transform-style: preserve-3d;
    }
    .kap-cover-letter-slot {
        display: inline-flex;
        overflow: hidden;
        padding: 0.28em 0.10em;
        margin: -0.24em -0.08em;
    }
    .kap-cover-letter {
        display: inline-block;
        font-family: 'Anton', 'Syne', sans-serif;
        font-size: 1em;
        font-weight: 400;
        line-height: 0.88;
        letter-spacing: -0.015em;
        text-transform: uppercase;
        background: linear-gradient(180deg, rgba(255, 255, 255, 0.92) 0%, rgba(232, 243, 255, 0.74) 55%, rgba(196, 222, 255, 0.44) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        -webkit-text-stroke: 1.5px rgba(255, 255, 255, 0.36);
        /* Subtle directional cast shadow onto the 3D blue pegboard behind (matches right window light) */
        filter: drop-shadow(-6px 12px 10px rgba(14, 28, 56, 0.24)) drop-shadow(-2px 4px 3px rgba(14, 28, 56, 0.14));
        transform-origin: center center;
        transform: translate3d(0, 128%, 0) scaleY(1.52);
        opacity: 0;
        will-change: transform, opacity;
    }
    .kap-cover-veil.is-entered .kap-cover-letter {
        animation: kapLetterRise 0.88s var(--ld, 0ms) cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes kapLetterRise {
        0%   { opacity: 0; transform: translate3d(0, 128%, 0) scaleY(1.52); }
        30%  { opacity: 1; }
        100% { opacity: 1; transform: translate3d(0, 0%, 0) scaleY(1.34); }
    }

    /* Dark Mode Typography Tone */
    html.site-dark .kap-cover-letter,
    body.site-dark .kap-cover-letter,
    body.hero-night-active .kap-cover-letter {
        background: linear-gradient(180deg, rgba(244, 248, 255, 0.86) 0%, rgba(154, 198, 255, 0.56) 58%, rgba(74, 137, 235, 0.28) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-stroke: 1.5px rgba(180, 214, 255, 0.26);
        filter: drop-shadow(-7px 14px 14px rgba(0, 0, 0, 0.44)) drop-shadow(-2px 5px 4px rgba(0, 0, 0, 0.24));
    }

    /* Minimal Floating Scroll Cue */
    .kap-cover-scroll-cue {
        position: absolute;
        left: 50%;
        bottom: 34px;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 9px 20px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.42);
        background: rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #FFFFFF;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.35px;
        cursor: pointer;
        box-shadow: 0 8px 24px rgba(18, 30, 58, 0.18);
        opacity: 0;
        transition: opacity 0.45s ease, transform 0.25s ease, background 0.2s ease;
    }
    .kap-cover-veil.is-entered .kap-cover-scroll-cue {
        opacity: 1;
    }
    .kap-cover-scroll-cue:hover {
        background: rgba(255, 255, 255, 0.28);
        transform: translateX(-50%) translateY(2px);
    }
    .kap-scroll-arrow {
        display: inline-block;
        animation: kapCueBounce 1.8s ease-in-out infinite;
    }
    @keyframes kapCueBounce {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(3.5px); }
    }

    html.site-dark .kap-cover-scroll-cue,
    body.site-dark .kap-cover-scroll-cue,
    body.hero-night-active .kap-cover-scroll-cue {
        background: rgba(22, 28, 52, 0.55);
        border-color: rgba(255, 255, 255, 0.22);
        color: #F4F7FC;
    }

    @media (max-width: 768px), (orientation: portrait) and (max-width: 1080px) {
        .kap-hero-runway { height: 165svh; }
        .kap-cover-word-wrap { width: 95vw; font-size: clamp(54px, 16.5vw, 148px); }
        .kap-cover-letter { -webkit-text-stroke: 1px rgba(255, 255, 255, 0.34); }
        .kap-cover-scroll-cue { bottom: 24px; font-size: 11.5px; padding: 8px 16px; }
    }
</style>

<div class="kap-cover-veil" id="kapCoverVeil" aria-label="Scroll down to pan camera to 3D Studio Desk">
    <div class="kap-cover-word-wrap" id="kapCoverWord" role="img" aria-label="PORTOFOLIO">
        @foreach(str_split('PORTOFOLIO') as $idx => $ch)
            <span class="kap-cover-letter-slot" data-idx="{{ $idx }}">
                <span class="kap-cover-letter" style="--ld: {{ $idx * 38 }}ms;">{{ $ch }}</span>
            </span>
        @endforeach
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
    const slots     = word ? Array.from(word.querySelectorAll('.kap-cover-letter-slot')) : [];
    const scrollCue = document.getElementById('kapCoverScrollCue');
    if (!runway || !veil) return;

    // Trigger cinema staggered wave entrance right as the splash circular iris opens!
    function triggerCoverEntrance() {
        veil.classList.add('is-entered');
    }
    if (!window.__kapSplashActive) {
        requestAnimationFrame(triggerCoverEntrance);
    } else {
        window.addEventListener('kap:splash-exiting', () => setTimeout(triggerCoverEntrance, 180), { once: true });
        window.addEventListener('kap:splash-done', triggerCoverEntrance, { once: true });
        setTimeout(triggerCoverEntrance, 4200);
    }

    // Click anywhere on PORTOFOLIO cover -> smoothly crane 3D camera down to computer & desk!
    function panDownToDesk() {
        const travel = Math.max(1, runway.offsetHeight - window.innerHeight);
        if (window.lenis && typeof window.lenis.scrollTo === 'function') {
            window.lenis.scrollTo(travel, { duration: 1.25 });
        } else {
            window.scrollTo({ top: travel, behavior: 'smooth' });
        }
    }
    veil.addEventListener('click', panDownToDesk);
    scrollCue?.addEventListener('click', (e) => { e.stopPropagation(); panDownToDesk(); });

    // Silky damped scroll + subtle 3D mouse tilt loop (120fps pure GPU transform & opacity!)
    let targetP = 0, smoothP = 0;
    let mx = 0, my = 0, curMx = 0, curMy = 0;
    let rafRunning = false;

    function readScrollTarget() {
        const travel = Math.max(260, runway.offsetHeight - window.innerHeight);
        const y = Math.max(0, window.scrollY || window.pageYOffset || 0);
        targetP = Math.min(1, y / travel);
        // Smooth S-curve for 3D camera vertical crane-down
        window.__kapHeroCoverProgress = targetP < 0.5
            ? 2 * targetP * targetP
            : 1 - Math.pow(-2 * targetP + 2, 2) / 2;
        startLoop();
    }

    veil.addEventListener('mousemove', (e) => {
        if (targetP > 0.5) return;
        const r = veil.getBoundingClientRect();
        mx = (e.clientX - r.left) / r.width - 0.5;
        my = (e.clientY - r.top) / r.height - 0.5;
        startLoop();
    }, { passive: true });
    veil.addEventListener('mouseleave', () => { mx = 0; my = 0; startLoop(); }, { passive: true });

    function startLoop() {
        if (!rafRunning) {
            rafRunning = true;
            requestAnimationFrame(stepCover);
        }
    }

    function stepCover() {
        smoothP += (targetP - smoothP) * 0.14;
        curMx   += (mx - curMx) * 0.08;
        curMy   += (my - curMy) * 0.08;

        // Clean opacity fade-out well before camera settles on computer
        const fade = Math.max(0, 1 - smoothP * 1.75);
        veil.style.opacity = fade.toFixed(3);
        veil.classList.toggle('is-cleared', smoothP >= 0.52);

        // Catchy wave lift-off per letter (center letters lift slightly ahead of outer edges!)
        if (word && fade > 0.001) {
            const tiltX = (-curMy * 6 * fade).toFixed(2);
            const tiltY = (curMx * 8 * fade).toFixed(2);
            word.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg)`;
            const mid = (slots.length - 1) / 2;
            slots.forEach((slot, i) => {
                const distFromCenter = Math.abs(i - mid) / mid; // 0 at center, 1 at edges
                const waveLift = -smoothP * (220 - distFromCenter * 55);
                const waveScale = 1 - smoothP * 0.05;
                slot.style.transform = `translate3d(0, ${waveLift.toFixed(1)}px, 0) scale(${waveScale.toFixed(4)})`;
            });
        }

        if (scrollCue) {
            scrollCue.style.opacity = veil.classList.contains('is-entered')
                ? Math.max(0, 1 - smoothP * 3.5).toFixed(3)
                : '0';
        }

        const settled = Math.abs(targetP - smoothP) < 0.0008
            && Math.abs(mx - curMx) < 0.0008
            && Math.abs(my - curMy) < 0.0008;
        if (!settled) {
            requestAnimationFrame(stepCover);
        } else {
            rafRunning = false;
        }
    }

    window.addEventListener('scroll', readScrollTarget, { passive: true });
    readScrollTarget();
})();
</script>
