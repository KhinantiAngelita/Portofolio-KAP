{{-- resources/views/landing/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'Creative portfolio — Graphic Design, Motion, Video, UI/UX & Web Development.' }}">
    <title>{{ !empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio' ? $settings['meta_title'] : 'Kap. — Creative Portfolio' }}</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    @include('components.landing.seo-meta')
    <link rel="apple-touch-icon" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <script>try{if(localStorage.getItem('kap_theme')==='dark'){document.documentElement.classList.add('site-dark');}}catch(e){}</script>
    <script>try{var _ne=performance.getEntriesByType&&performance.getEntriesByType('navigation')[0];if(!(_ne&&_ne.type==='back_forward')&&!window.location.hash){if('scrollRestoration' in history)history.scrollRestoration='manual';window.scrollTo(0,0);}}catch(e){}</script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Instrument+Serif:ital@0;1&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">

    <style>
        /* ─────────────────────────────────────────
           RESET & BASE
        ───────────────────────────────────────── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --blue:   #C6DEFF;
            --purple: #DDD0FF;
            --pink:   #FFD6EC;
            --orange: #FFE3C8;
            --white:  #FEFCFF;
            --dark:   #1A1528;
            --mid:    #4A4060;
            --soft:   #8A7FA8;

            --grad-main: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
        }

        /* Lenis smooth scroll optimization + Clean Hidden Scrollbar (Edge-to-Edge Full-Bleed Canvas!) */
        html { scroll-behavior: auto !important; scrollbar-width: none; -ms-overflow-style: none; }
        body { overflow-x: hidden; scrollbar-width: none; -ms-overflow-style: none; }
        html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; width: 0; height: 0; }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        .lenis.lenis-smooth iframe { pointer-events: none; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--dark);
            overflow-x: hidden;
            cursor: none;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ─────────────────────────────────────────
           FIGMA MULTIPLAYER + LIVE CODE SPLASH SCREEN
        ───────────────────────────────────────── */
        .splash-screen {
            position: fixed;
            inset: 0;
            z-index: 999999;
            background-color: #F4F8FE;
            background-image:
                radial-gradient(rgba(46, 103, 200, 0.11) 1px, transparent 1px),
                linear-gradient(180deg, #F4F8FE 0%, #E8F0FC 100%);
            background-size: 22px 22px, 100% 100%;
            color: #1C1829;
            font-family: 'DM Sans', sans-serif !important;
            -webkit-font-smoothing: antialiased;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            opacity: 1;
            clip-path: circle(78% at 50% 50%);
            -webkit-clip-path: circle(78% at 50% 50%);
            transition: clip-path 0.96s cubic-bezier(0.76, 0, 0.24, 1), -webkit-clip-path 0.96s cubic-bezier(0.76, 0, 0.24, 1);
            will-change: clip-path;
        }
        /* Crisp Anticipation Micro-Pop before Circular Iris Shrinks Shut! */
        .splash-screen.splash-fading .splash-figma-stage {
            transform: scale(1.06);
        }
        .splash-screen.splash-exit {
            opacity: 1;
            clip-path: circle(0% at 50% 50%);
            -webkit-clip-path: circle(0% at 50% 50%);
            pointer-events: none;
        }
        .splash-screen.splash-exit .splash-figma-stage {
            transform: scale(0.42);
            transition: transform 0.92s cubic-bezier(0.76, 0, 0.24, 1);
        }
        .splash-screen.splash-exit .kap-hairline-track {
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        /* Crisp Circular Iris Ring Accent closing in lockstep with the circular portal! */
        .splash-iris-ring {
            position: fixed;
            left: 50%;
            top: 50%;
            width: 112vmax;
            height: 112vmax;
            border-radius: 50%;
            border: 3px solid rgba(46, 103, 200, 0.42);
            box-shadow: 0 0 0 1px rgba(255, 229, 102, 0.35), inset 0 0 28px rgba(46, 103, 200, 0.14);
            transform: translate3d(-50%, -50%, 0) scale(1.18);
            opacity: 0;
            pointer-events: none;
            z-index: 1000000;
            will-change: transform, opacity;
            transition: transform 0.96s cubic-bezier(0.76, 0, 0.24, 1), opacity 0.22s ease;
        }
        html.site-dark .splash-iris-ring,
        body.site-dark .splash-iris-ring {
            border-color: rgba(255, 229, 102, 0.52);
            box-shadow: 0 0 24px rgba(255, 229, 102, 0.25), inset 0 0 24px rgba(116, 185, 255, 0.16);
        }
        .splash-iris-ring.is-closing {
            opacity: 1;
            transform: translate3d(-50%, -50%, 0) scale(0.0);
        }
        /* Coordinated Cinematic Hero Unveil (Subtle zoom-settle inside overflow-hidden hero — zero width shift!) */
        body.splash-holding #heroCollageStage > * {
            transform: scale(1.035);
            transition: none;
        }
        #heroCollageStage > * {
            transition: transform 1.05s cubic-bezier(0.16, 1, 0.3, 1);
            transform-origin: 50% 48%;
        }
        .splash-figma-stage {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1);
            will-change: transform;
        }

        /* ── 1. SUBTLE TACTILE PAPER GRAIN + 3. POP-OUT BACKGROUND TONE MATCH-CUT (PURE GPU OPACITY) ── */
        .kap-paper-grain {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0.032;
            z-index: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size: 180px 180px;
        }
        .kap-bg-wash {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background: linear-gradient(180deg, #DCEAFD 0%, #CEE2FC 100%);
            opacity: 0;
            will-change: opacity;
            animation: kapBgToneShift 0.72s 2.52s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @keyframes kapBgToneShift {
            0%   { opacity: 0; }
            100% { opacity: 0.72; }
        }
        html.site-dark .kap-bg-wash,
        body.site-dark .kap-bg-wash {
            background: linear-gradient(180deg, #161E36 0%, #1B2746 100%);
        }

        /* ── PURE GPU-COMPOSITED (120FPS ZERO-LAG) KAP. LOGO REVEAL + LIGHT-WAVE POP-OUT ── */
        .kap-wave-wrap {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            overflow: hidden;
            contain: layout style paint;
            z-index: 1;
        }
        /* Luminous radial light-wave washing across the surrounding background on pop-out (transform+opacity ONLY = 0 lag!) */
        .kap-light-wave-1 {
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle,
                rgba(46, 103, 200, 0.0) 28%,
                rgba(74, 137, 235, 0.24) 52%,
                rgba(255, 229, 102, 0.22) 68%,
                rgba(74, 137, 235, 0.0) 82%
            );
            opacity: 0;
            transform: scale(0.2) translateZ(0);
            will-change: transform, opacity;
            animation: kapLightWaveExpand 1.15s 2.52s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .kap-light-wave-2 {
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle,
                rgba(255, 229, 102, 0.18) 0%,
                rgba(46, 103, 200, 0.14) 44%,
                rgba(46, 103, 200, 0.0) 74%
            );
            opacity: 0;
            transform: scale(0.35) translateZ(0);
            will-change: transform, opacity;
            animation: kapAmbientBloom 1.25s 2.56s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes kapLightWaveExpand {
            0%   { opacity: 0;    transform: scale(0.22) translateZ(0); }
            22%  { opacity: 0.95; }
            100% { opacity: 0;    transform: scale(3.4)  translateZ(0); }
        }
        @keyframes kapAmbientBloom {
            0%   { opacity: 0;    transform: scale(0.35) translateZ(0); }
            35%  { opacity: 0.85; transform: scale(1.65) translateZ(0); }
            100% { opacity: 0.35; transform: scale(2.15) translateZ(0); }
        }
        html.site-dark .kap-light-wave-1,
        body.site-dark .kap-light-wave-1 {
            background: radial-gradient(circle,
                rgba(116, 185, 255, 0.0) 28%,
                rgba(116, 185, 255, 0.26) 52%,
                rgba(255, 229, 102, 0.20) 68%,
                rgba(116, 185, 255, 0.0) 82%
            );
        }

        /* Static GPU-cached drop shadow on outer wrapper (NEVER animated per frame -> zero lag!) */
        .kap-logo-shadow-wrap {
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 14px 24px rgba(23, 59, 138, 0.20));
        }
        html.site-dark .kap-logo-shadow-wrap,
        body.site-dark .kap-logo-shadow-wrap {
            filter: drop-shadow(0 16px 28px rgba(0, 0, 0, 0.45));
        }

        .kap-exact-stage {
            position: relative;
            width: clamp(142px, 16.5vw, 196px);
            aspect-ratio: 745 / 641;
            user-select: none;
            pointer-events: none;
            perspective: 900px;
            will-change: transform;
            animation: kapStageChoreography 3.45s 0s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        /* Stage physics: true Anticipation crouch (squashes wide) -> Pop-Out stretch -> damped elastic settle */
        @keyframes kapStageChoreography {
            0%, 19%   { transform: translate3d(0, 0, 0) scale(1, 1) rotate(0deg); animation-timing-function: ease-in; }
            23%       { transform: translate3d(0, 4px, 0) scale(1.022, 0.978) rotate(0deg); animation-timing-function: ease-out; }
            29%       { transform: translate3d(0, -1.5px, 0) scale(0.994, 1.006) rotate(0deg); animation-timing-function: ease-in-out; }
            34%, 63%  { transform: translate3d(0, 0, 0) scale(1, 1) rotate(0deg); animation-timing-function: ease-in; }
            66%       { transform: translate3d(0, 2px, 0) scale(1.01, 0.99) rotate(0deg); animation-timing-function: ease-out; }
            71%       { transform: translate3d(0, 0, 0) scale(1, 1) rotate(0deg); animation-timing-function: cubic-bezier(0.45, 0, 0.55, 1); }
            /* Beat 5: True Volume-Preserving Anticipation Crouch -> Elastic Pop-Out -> Follow-Through Settle */
            76%       { transform: translate3d(0, 5px, 0) scale(1.05, 0.91) rotate(1.4deg); animation-timing-function: cubic-bezier(0.18, 0.89, 0.32, 1.18); }
            85%       { transform: translate3d(0, -7px, 0) scale(1.13, 1.15) rotate(-1.6deg); animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95); }
            93%       { transform: translate3d(0, 1.5px, 0) scale(1.06, 1.01) rotate(0.4deg); animation-timing-function: ease-out; }
            100%      { transform: translate3d(0, 0, 0) scale(1.05, 1.05) rotate(0deg); }
        }

        /* Ink group fades out cleanly as gradient cross-fades in -> 0px black outline fringe! */
        .kap-ink-group {
            position: absolute;
            inset: 0;
            will-change: opacity;
            animation: kapInkFadeOut 0.42s 2.54s ease-out forwards;
        }
        @keyframes kapInkFadeOut {
            0%   { opacity: 1; }
            100% { opacity: 0; }
        }

        .kap-char-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            filter: brightness(0);
            will-change: transform, opacity;
        }

        /* 1. "K" — Volume-Preserving Squash & Stretch + Per-Keyframe Gravity Rise/Slam */
        .kap-char-k {
            opacity: 0;
            transform-origin: 42% 86%;
            transform: translate3d(0, 48px, 0) rotateY(-58deg) rotateZ(-10deg) scale(0.78, 1.28);
            animation: kapCharKSlam 0.86s 0.34s linear forwards;
        }
        @keyframes kapCharKSlam {
            0% {
                opacity: 0;
                transform: translate3d(0, 48px, 0) rotateY(-58deg) rotateZ(-10deg) scale(0.78, 1.28);
                animation-timing-function: cubic-bezier(0.18, 0.85, 0.32, 1);
            }
            14% { opacity: 1; }
            /* Rise apex: slight vertical stretch, slow-out at peak */
            40% {
                opacity: 1;
                transform: translate3d(0, -18px, 0) rotateY(8deg) rotateZ(4deg) scale(0.91, 1.10);
                animation-timing-function: cubic-bezier(0.55, 0.04, 0.88, 0.45);
            }
            /* Gravity slam contact: volume-preserving wide squash (1.12 x 0.89 = 1.00) */
            60% {
                opacity: 1;
                transform: translate3d(0, 4px, 0) rotateY(-2deg) rotateZ(-2deg) scale(1.12, 0.89);
                animation-timing-function: cubic-bezier(0.22, 0.85, 0.36, 1);
            }
            /* Follow-through rebound */
            78% {
                opacity: 1;
                transform: translate3d(0, -3px, 0) rotateY(0.8deg) rotateZ(0.8deg) scale(0.96, 1.04);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            90% {
                opacity: 1;
                transform: translate3d(0, 0.8px, 0) rotateY(0deg) rotateZ(-0.3deg) scale(1.02, 0.98);
                animation-timing-function: ease-out;
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotateY(0deg) rotateZ(0deg) scale(1, 1);
            }
        }

        /* 2. "a" — True Harmonic Pendulum Swing (Overlapping Action: starts while K is still settling!) */
        .kap-char-a {
            opacity: 0;
            transform-origin: 64% 44%;
            transform: translate3d(0, -78px, 0) rotate(-30deg) scale(0.84, 1.19);
            animation: kapCharASwing 0.94s 0.78s linear forwards;
        }
        @keyframes kapCharASwing {
            0% {
                opacity: 0;
                transform: translate3d(0, -78px, 0) rotate(-30deg) scale(0.84, 1.19);
                animation-timing-function: cubic-bezier(0.55, 0.04, 0.85, 0.45);
            }
            14% { opacity: 1; }
            /* Drops into K's pocket and swings past right extreme (slow-in/slow-out pendulum!) */
            36% {
                opacity: 1;
                transform: translate3d(0, 3px, 0) rotate(18deg) scale(1.06, 0.94);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            58% {
                opacity: 1;
                transform: translate3d(0, -1px, 0) rotate(-9deg) scale(0.98, 1.02);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            76% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(3.8deg) scale(1.01, 0.99);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            90% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(-1.2deg) scale(1, 1);
                animation-timing-function: ease-out;
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(0deg) scale(1, 1);
            }
        }

        /* 3. "p" — Curved Swoop Arc + Whip-Skew Brake + Sympathetic Reaction Dip when Dot taps its shoulder! */
        .kap-char-p {
            opacity: 0;
            transform-origin: 78% 60%;
            transform: translate3d(104px, 14px, 0) skewX(-24deg) scale(1.16, 0.86);
            animation: kapCharPWhip 0.96s 1.12s linear forwards;
        }
        @keyframes kapCharPWhip {
            0% {
                opacity: 0;
                transform: translate3d(104px, 14px, 0) skewX(-24deg) scale(1.16, 0.86);
                animation-timing-function: cubic-bezier(0.22, 0.78, 0.36, 1);
            }
            12% { opacity: 1; }
            /* Curved upward swoop arc mid-flight */
            24% {
                opacity: 1;
                transform: translate3d(32px, -10px, 0) skewX(-18deg) scale(1.10, 0.91);
                animation-timing-function: cubic-bezier(0.18, 0.90, 0.32, 1);
            }
            /* Hard brake against "a" */
            42% {
                opacity: 1;
                transform: translate3d(-7px, 2px, 0) skewX(12deg) scale(0.91, 1.10);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            56% {
                opacity: 1;
                transform: translate3d(2px, -0.5px, 0) skewX(-3deg) scale(1.02, 0.98);
                animation-timing-function: ease-out;
            }
            /* Secondary Action: Subtle sympathetic dip right when Blue Dot taps "p"'s shoulder (~1.73s)! */
            64% {
                opacity: 1;
                transform: translate3d(0, 3.5px, 0) skewX(1.5deg) scale(1.05, 0.95);
                animation-timing-function: cubic-bezier(0.22, 0.85, 0.36, 1);
            }
            78% {
                opacity: 1;
                transform: translate3d(0, -1.5px, 0) skewX(-0.8deg) scale(0.985, 1.015);
                animation-timing-function: ease-out;
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) skewX(0deg) scale(1, 1);
            }
        }

        /* 4. "." — Beloved v2-ago Trajectory Enhanced with Velocity-Aligned Stretch, Volume Conservation & Per-Arc Easing! */
        .kap-char-dot {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #2E67C8;
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-position: center;
            mask-position: center;
            opacity: 0;
            transform-origin: 96% 68%;
            transform: translate3d(-240px, -105px, 0) rotate(-18deg) scale(0.84, 1.19);
            will-change: transform, opacity;
            animation: kapCharDotJourney 2.28s 0.04s linear forwards;
        }
        html.site-dark .kap-char-dot,
        body.site-dark .kap-char-dot {
            background: #FFE566;
        }
        @keyframes kapCharDotJourney {
            0% {
                opacity: 0;
                transform: translate3d(-240px, -105px, 0) rotate(-18deg) scale(0.84, 1.19);
                animation-timing-function: cubic-bezier(0.55, 0.04, 0.86, 0.45);
            }
            5% { opacity: 1; }
            /* Center slam (volume-preserving 1.30 x 0.77 = 1.00) -> launches K! */
            15% {
                opacity: 1;
                transform: translate3d(-110px, 14px, 0) rotate(0deg) scale(1.30, 0.77);
                animation-timing-function: cubic-bezier(0.20, 0.86, 0.34, 1);
            }
            /* Rebound stretch aligned along upward-right arc */
            28% {
                opacity: 1;
                transform: translate3d(-32px, -106px, 0) rotate(14deg) scale(0.89, 1.12);
                animation-timing-function: cubic-bezier(0.35, 0.05, 0.65, 0.95);
            }
            /* Weightless round hang at peak */
            48% {
                opacity: 1;
                transform: translate3d(-14px, -118px, 0) rotate(0deg) scale(1, 1);
                animation-timing-function: cubic-bezier(0.52, 0.04, 0.86, 0.45);
            }
            /* Accelerating drop toward "p"'s shoulder */
            65% {
                opacity: 1;
                transform: translate3d(-24px, -98px, 0) rotate(-6deg) scale(0.92, 1.09);
                animation-timing-function: cubic-bezier(0.55, 0.05, 0.88, 0.45);
            }
            /* Crisp volume-preserving tap on "p" (1.24 x 0.81 = 1.00 -> triggers "p"'s sympathetic dip!) */
            74% {
                opacity: 1;
                transform: translate3d(-28px, -44px, 0) rotate(0deg) scale(1.24, 0.81);
                animation-timing-function: cubic-bezier(0.20, 0.88, 0.34, 1);
            }
            /* Playful hop apex (round & light!) */
            82% {
                opacity: 1;
                transform: translate3d(-8px, -76px, 0) rotate(10deg) scale(0.92, 1.09);
                animation-timing-function: cubic-bezier(0.55, 0.04, 0.88, 0.45);
            }
            /* Bullseye landing squash (1.28 x 0.78 = 1.00) */
            90% {
                opacity: 1;
                transform: translate3d(0, 2.5px, 0) rotate(0deg) scale(1.28, 0.78);
                animation-timing-function: cubic-bezier(0.22, 0.85, 0.36, 1);
            }
            /* Follow-through micro-rebound */
            95% {
                opacity: 1;
                transform: translate3d(0, -5px, 0) rotate(0deg) scale(0.91, 1.10);
                animation-timing-function: cubic-bezier(0.45, 0.05, 0.55, 0.95);
            }
            98% {
                opacity: 1;
                transform: translate3d(0, 0.8px, 0) rotate(0deg) scale(1.04, 0.96);
                animation-timing-function: ease-out;
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(0deg) scale(1, 1);
            }
        }

        /* 4B. Minimal 2px Bottom Hairline Progress Bar (GPU scaleX only — replaces 00% text!) */
        .kap-hairline-track {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            background: rgba(46, 103, 200, 0.10);
            z-index: 4;
            pointer-events: none;
        }
        .kap-hairline-fill {
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #2E67C8 0%, #4E92F5 70%, #FFE566 100%);
            transform-origin: left center;
            transform: scaleX(0);
            will-change: transform;
        }
        html.site-dark .kap-hairline-track,
        body.site-dark .kap-hairline-track {
            background: rgba(255, 255, 255, 0.08);
        }
        html.site-dark .kap-hairline-fill,
        body.site-dark .kap-hairline-fill {
            background: linear-gradient(90deg, #4A89EB 0%, #74B9FF 60%, #FFE566 100%);
        }
        /* 5. CLEAN VIBRANT COBALT -> ROYAL AZURE -> ICE-SKY GRADIENT (Zero Muddy Midpoint, Zero Black Outline, Pure Opacity = 120fps!) */
        .kap-grad-overlay {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(132deg, #173B8A 0%, #2E67C8 42%, #4E92F5 76%, #8BC4FF 100%);
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-position: center;
            mask-position: center;
            opacity: 0;
            will-change: opacity;
            animation: kapGradFadeIn 0.42s 2.54s ease-out forwards;
        }
        @keyframes kapGradFadeIn {
            0%   { opacity: 0; }
            100% { opacity: 1; }
        }
        html.site-dark .kap-grad-overlay,
        body.site-dark .kap-grad-overlay {
            background: linear-gradient(132deg, #F4F8FF 0%, #8AC4FF 45%, #4A89EB 100%);
        }

        /* Cozy Midnight Dark Mode Splash Screen */
        html.site-dark .splash-screen,
        body.site-dark .splash-screen {
            background-color: #121524 !important;
            background-image:
                radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
                linear-gradient(180deg, #121524 0%, #171D32 100%) !important;
        }
        html.site-dark .kap-char-layer,
        body.site-dark .kap-char-layer {
            filter: none !important;
        }
        html.site-dark .splash-figma-zoom,
        body.site-dark .splash-figma-zoom {
            color: rgba(244, 247, 252, 0.42) !important;
        }

        /* Tiny Minimal Progress Corner Indicator */
        .splash-figma-zoom {
            position: absolute;
            right: 28px;
            bottom: 22px;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            color: rgba(26, 21, 40, 0.38);
            letter-spacing: 0.6px;
            font-variant-numeric: tabular-nums;
        }

        /* Ambient glow blooms */
        .splash-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(150px);
            pointer-events: none;
            opacity: 0.45;
            transition: transform 1.2s ease-out;
        }
        .splash-glow-1 {
            width: 600px; height: 600px;
            background: #9B7FE8;
            top: -200px; left: -100px;
            animation: blobFloat 8s ease-in-out infinite alternate;
        }
        .splash-glow-2 {
            width: 550px; height: 550px;
            background: #EE9BC3;
            bottom: -200px; right: -100px;
            animation: blobFloat 10s ease-in-out infinite alternate-reverse;
        }
        .splash-glow-3 {
            width: 420px; height: 420px;
            background: #FFA870;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.16;
            filter: blur(120px);
        }

        /* HUD top */
        .splash-hud {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 2.2px;
            color: rgba(221, 208, 255, 0.75);
            text-transform: uppercase;
        }
        .splash-hud-left {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .splash-hud-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 14px #50E3C2;
            animation: dotPulse 1.4s infinite;
        }
        .splash-hud-loc {
            font-family: 'DM Sans', sans-serif !important;
            font-size: 11.5px;
            color: rgba(255, 227, 200, 0.9);
            letter-spacing: 2px;
        }

        /* Centerpiece Layout */
        .splash-centerpiece {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 24px 0;
            width: 100%;
        }

        .splash-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.2px;
            color: #DDD0FF;
            background: rgba(167, 139, 239, 0.14);
            border: 1px solid rgba(167, 139, 239, 0.3);
            padding: 6px 18px;
            border-radius: 100px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .splash-brand-title {
            font-family: 'Syne', sans-serif !important;
            font-size: clamp(38px, 6vw, 60px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1;
            color: #FFFFFF;
            margin-bottom: 26px;
        }
        .splash-brand-title em {
            font-family: 'Instrument Serif', serif !important;
            font-style: italic;
            font-weight: 400;
            background: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-left: 6px;
        }

        /* Central Gauge Circle with Rotating Satellite Orbit */
        .splash-gauge {
            position: relative;
            width: 196px;
            height: 196px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(221, 208, 255, 0.18);
            backdrop-filter: blur(16px);
            box-shadow: 0 0 50px rgba(155, 127, 232, 0.15), inset 0 0 30px rgba(155, 127, 232, 0.1);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
            will-change: transform;
        }
        .splash-gauge.bounce-pulse {
            animation: gaugeSpring 0.7s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
        }
        @keyframes gaugeSpring {
            0%   { transform: scale(1); }
            45%  { transform: scale(1.15); box-shadow: 0 0 80px rgba(238, 155, 195, 0.45); }
            75%  { transform: scale(0.96); }
            100% { transform: scale(1.02); }
        }

        .splash-gauge-ring {
            position: absolute;
            inset: -12px;
            border-radius: 50%;
            border: 1.5px dashed rgba(167, 139, 239, 0.35);
            animation: spinSlow 14s linear infinite;
            pointer-events: none;
        }
        .splash-gauge-ring::before {
            content: '';
            position: absolute;
            top: -5px; left: 50%;
            transform: translateX(-50%);
            width: 10px; height: 10px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 14px #50E3C2;
        }

        .splash-counter-box {
            display: flex;
            align-items: baseline;
            justify-content: center;
            user-select: none;
        }
        .splash-big-num {
            font-family: 'Syne', sans-serif !important;
            font-size: 74px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -4px;
            background: linear-gradient(135deg, #FEFCFF 20%, #DDD0FF 60%, #EE9BC3 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-variant-numeric: tabular-nums;
        }
        .splash-big-pct {
            font-family: 'Syne', sans-serif !important;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #FFA870;
            margin-left: 3px;
        }

        /* Floating 3D Interactive Stickers (Clear of CREATIVE text) */
        .splash-float-pill {
            position: absolute;
            padding: 8px 18px;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
            pointer-events: auto;
            cursor: pointer;
            user-select: none;
            transition: box-shadow 0.3s ease, border-color 0.3s ease, background 0.3s ease;
            will-change: transform;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            z-index: 5;
        }
        .splash-float-pill:hover {
            box-shadow: 0 16px 36px rgba(155, 127, 232, 0.5);
            border-color: rgba(255, 255, 255, 0.6);
        }

        /* Positioning: Perfectly framed at outer margins so NO overlap with CREATIVE */
        .sfp-1 {
            top: 75px; left: -15px;
            background: rgba(198, 222, 255, 0.16);
            color: #C6DEFF;
        }
        .sfp-2 {
            top: 75px; right: -15px;
            background: rgba(255, 214, 236, 0.16);
            color: #FFD6EC;
        }
        .sfp-3 {
            bottom: 85px; left: -25px;
            background: rgba(221, 208, 255, 0.16);
            color: #DDD0FF;
        }
        .sfp-4 {
            bottom: 85px; right: -25px;
            background: rgba(255, 227, 200, 0.16);
            color: #FFE3C8;
        }

        @media (max-width: 992px) {
            .sfp-1 { top: 60px; left: 10px; }
            .sfp-2 { top: 60px; right: 10px; }
            .sfp-3 { bottom: 75px; left: 10px; }
            .sfp-4 { bottom: 75px; right: 10px; }
        }
        @media (max-width: 680px) {
            .splash-float-pill { display: none; }
            .splash-gauge { width: 160px; height: 160px; }
            .splash-big-num { font-size: 60px; }
        }

        /* Bottom Progress Track */
        .splash-bottom {
            width: 100%;
        }
        .splash-bar-track {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 100px;
            overflow: hidden;
            position: relative;
            margin-bottom: 16px;
        }
        .splash-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #9B7FE8 0%, #EE9BC3 50%, #FFA870 100%);
            border-radius: 100px;
            box-shadow: 0 0 20px rgba(155, 127, 232, 1);
            transition: none !important; /* smooth continuous RAF updates */
        }

        .splash-status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            color: rgba(221, 208, 255, 0.8);
            text-transform: uppercase;
        }
        .splash-step {
            font-family: 'DM Sans', monospace !important;
            font-weight: 700;
            color: #FFA870;
        }

        /* ─────────────────────────────────────────
           CUSTOM CURSOR
        ───────────────────────────────────────── */
        .cursor {
            position: fixed;
            top: 0;
            left: 0;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #2E67C8;
            pointer-events: none;
            z-index: 10000;
            transform: translate3d(-120px, -120px, 0);
            will-change: transform;
            transition: width 0.2s, height 0.2s, opacity 0.2s;
        }

        .cursor-ring {
            position: fixed;
            top: 0;
            left: 0;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1.5px solid rgba(46, 103, 200, 0.45);
            background: rgba(46, 103, 200, 0.05);
            transform: translate3d(-120px, -120px, 0);
            backdrop-filter: blur(0px);
            pointer-events: none;
            z-index: 9999;
            will-change: transform;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: width 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        height 0.28s cubic-bezier(0.16, 1, 0.3, 1),
                        border-color 0.25s ease,
                        background 0.25s ease,
                        border-radius 0.25s ease,
                        box-shadow 0.25s ease;
        }

        .cursor-label {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #FEFCFF;
            opacity: 0;
            transform: scale(0.6);
            transition: opacity 0.2s ease, transform 0.2s ease;
            white-space: nowrap;
            pointer-events: none;
        }

        .cursor-ring.cursor-card-hover {
            width: 96px;
            height: 38px;
            border-radius: 100px;
            background: rgba(26, 21, 40, 0.88);
            border-color: rgba(221, 208, 255, 0.5);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(26, 21, 40, 0.25);
        }
        .cursor-ring.cursor-card-hover .cursor-label {
            opacity: 1;
            transform: scale(1);
        }

        .cursor-ring.cursor-drag-hover {
            width: 84px;
            height: 34px;
            border-radius: 100px;
            background: linear-gradient(135deg, rgba(155, 127, 232, 0.9), rgba(238, 155, 195, 0.9));
            border-color: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 24px rgba(155, 127, 232, 0.3);
        }
        .cursor-ring.cursor-drag-hover .cursor-label {
            opacity: 1;
            transform: scale(1);
        }

        .cursor-ring.cursor-btn-hover {
            width: 56px;
            height: 56px;
            border-color: rgba(155, 127, 232, 0.8);
            background: rgba(167, 139, 239, 0.12);
        }

        @media (hover: none) or (max-width: 900px) {
            body { cursor: auto !important; }
            .cursor, .cursor-ring { display: none !important; }
        }

        /* 3D Tilt & Specular Glare */
        .tilt-card {
            transform-style: preserve-3d;
            will-change: transform;
            transition: transform 0.18s ease-out, box-shadow 0.3s ease;
            position: relative;
        }
        .tilt-inner {
            transform: translateZ(24px);
            transform-style: preserve-3d;
        }
        .card-glare {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
            mix-blend-mode: overlay;
            z-index: 10;
        }
        .tilt-card:hover .card-glare {
            opacity: 1;
        }

        /* Draggable Chips */
        .hpill, .stag {
            user-select: none;
            cursor: grab;
            transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.2s ease;
            will-change: transform;
            touch-action: none;
        }
        .hpill:active, .stag:active {
            cursor: grabbing;
        }

        /* Live Studio Telemetry */
        .eyebrow-sep { opacity: 0.35; margin: 0 4px; }
        .eyebrow-time { font-family: 'DM Sans', monospace; font-weight: 700; color: #7A5ACC; font-variant-numeric: tabular-nums; }
        .eyebrow-badge {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            padding: 2px 7px;
            border-radius: 100px;
            background: rgba(90, 180, 100, 0.12);
            color: #2E7D32;
            border: 1px solid rgba(90, 180, 100, 0.25);
            display: inline-flex;
            align-items: center;
        }

        /* ── KINETIC OBJECT ANIMATIONS (LANDO NORRIS DYNAMICS) ── */
        @keyframes heroIn {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatCard1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-13px) rotate(-1deg); }
        }
        @keyframes floatCard2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-16px) rotate(1.2deg); }
        }
        @keyframes floatCard3 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-11px) rotate(-1.4deg); }
        }
        @keyframes floatCard4 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-14px) rotate(0.8deg); }
        }
        @keyframes stampFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%      { transform: translateY(-10px) rotate(3deg); }
        }
        @keyframes spinSlow {
            to { transform: rotate(360deg); }
        }
        @keyframes spinReverse {
            to { transform: rotate(-360deg); }
        }
        @keyframes stagPop {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-4px) scale(1.05); }
        }
        @keyframes marqueeReverse {
            from { transform: translateX(-50%); }
            to   { transform: translateX(0%); }
        }

        /* Hero Object Entrances */
        .hero-left .hero-eyebrow { animation: heroIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.1s both; }
        .hero-left h1            { animation: heroIn 0.9s cubic-bezier(0.16,1,0.3,1) 0.2s both; }
        .hero-left .hero-desc    { animation: heroIn 0.9s cubic-bezier(0.16,1,0.3,1) 0.35s both; }
        .hero-left .hero-ctas    { animation: heroIn 0.9s cubic-bezier(0.16,1,0.3,1) 0.45s both; }

        /* Floating Rotating Stamp (Lando Signature) */
        .hero-stamp-wrap {
            position: absolute;
            bottom: 24px;
            right: 32px;
            z-index: 10;
            pointer-events: auto;
            animation: stampFloat 7s ease-in-out infinite;
        }
        .hero-stamp {
            width: 100px;
            height: 100px;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s cubic-bezier(0.16,1,0.3,1);
        }
        .hero-stamp:hover {
            transform: scale(1.15) rotate(15deg);
        }
        .stamp-svg {
            width: 100%;
            height: 100%;
            animation: spinSlow 16s linear infinite;
        }
        .hero-stamp:hover .stamp-svg {
            animation-duration: 6s;
        }
        .stamp-text {
            font-family: 'Syne', sans-serif;
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 1.8px;
            fill: #7A5ACC;
            text-transform: uppercase;
        }
        .stamp-center {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #9B7FE8;
            background: rgba(255, 255, 255, 0.85);
            width: 44px;
            height: 44px;
            margin: auto;
            border-radius: 50%;
            box-shadow: 0 4px 16px rgba(167, 139, 239, 0.25);
            border: 1px solid rgba(167, 139, 239, 0.2);
            transition: transform 0.3s;
        }
        .hero-stamp:hover .stamp-center {
            transform: rotate(-360deg);
        }

        /* Hero Bento Ambient Floating */
        .hcard-float-1 { animation: cardIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.1s both, floatCard1 7s ease-in-out 0.9s infinite; }
        .hcard-float-2 { animation: cardIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.2s both, floatCard2 8.5s ease-in-out 1.0s infinite; }
        .hcard-float-3 { animation: cardIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.3s both, floatCard3 6.8s ease-in-out 1.1s infinite; }
        .hcard-float-4 { animation: cardIn 0.8s cubic-bezier(0.16,1,0.3,1) 0.4s both, floatCard4 9s ease-in-out 1.2s infinite; }

        /* Ultra-Smooth Staggered Scroll Reveal System (Fluid 120fps, True Bi-Directional Top & Bottom!) */
        .reveal-item {
            opacity: 0;
            transform: translate3d(0, 36px, 0) scale(0.985);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal-item.from-top {
            transform: translate3d(0, -28px, 0) scale(0.985);
        }
        .reveal-item.in {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
            transition-delay: calc(var(--delay, 0) * 0.08s);
        }

        /* Kinetic Hover Enhancements on Bento Cards */
        .wcard {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
        }
        .wcard:hover .warrow {
            transform: translate(5px, -5px) rotate(45deg) scale(1.1);
            background: white;
            box-shadow: 0 6px 18px rgba(167, 139, 239, 0.3);
        }
        .wcard:hover .wtitle {
            transform: translateY(-2px);
            transition: transform 0.3s ease;
        }
        .wcard:hover .wcat {
            background: white;
            color: var(--dark);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.25s ease;
        }

        /* Micro-interactions on Skills and Stats */
        .sstat {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s;
        }
        .sstat:hover {
            transform: translateY(-6px) scale(1.04);
            box-shadow: 0 16px 36px rgba(167, 139, 239, 0.18);
            border-color: rgba(167, 139, 239, 0.35);
        }
        .stag {
            transition: transform 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275), background 0.2s, color 0.2s, box-shadow 0.2s;
        }
        .stag:hover {
            transform: translateY(-3px) scale(1.06) rotate(-1.5deg);
            box-shadow: 0 8px 20px rgba(167, 139, 239, 0.25);
        }

        /* Dual Counter Marquee */
        .marquee-track-2 {
            display: flex;
            width: max-content;
            animation: marqueeReverse 26s linear infinite;
            margin-top: 8px;
        }
        .marquee-track-2:hover { animation-play-state: paused; }
        .marquee-track-2 .marquee-item {
            font-size: 12.5px;
            color: #6A5F88;
            font-weight: 600;
        }
        .marquee-track-2 .marquee-pill {
            padding: 3px 10px;
            border-radius: 100px;
            background: rgba(221, 208, 255, 0.4);
            border: 1px solid rgba(167, 139, 239, 0.25);
            color: #4A4060;
        }

        /* ─────────────────────────────────────────
           HERO
        ───────────────────────────────────────── */
        .hero {
            min-height: 100vh;
            padding: 80px 48px 60px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 36px;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: 
                radial-gradient(circle at 18% 22%, rgba(198, 222, 255, 0.75) 0%, transparent 48%),
                radial-gradient(circle at 82% 18%, rgba(255, 214, 236, 0.7) 0%, transparent 45%),
                radial-gradient(circle at 50% 55%, rgba(221, 208, 255, 0.65) 0%, transparent 52%),
                radial-gradient(circle at 85% 82%, rgba(255, 227, 200, 0.65) 0%, transparent 46%),
                radial-gradient(circle at 15% 80%, rgba(198, 222, 255, 0.6) 0%, transparent 48%),
                #FEFCFF;
            background-size: 140% 140%;
            animation: heroMeshBreathe 18s ease-in-out infinite alternate;
        }

        @keyframes heroMeshBreathe {
            0%   { background-position: 0% 0%; }
            50%  { background-position: 100% 100%; }
            100% { background-position: 0% 0%; }
        }

        /* Ambient floating origami particle specks */
        .hero-speck {
            position: absolute;
            pointer-events: none;
            border-radius: 4px;
            opacity: 0.35;
            z-index: 1;
            filter: drop-shadow(0 2px 6px rgba(155, 127, 232, 0.2));
            animation: speckFloat 8s ease-in-out infinite alternate;
        }
        .speck-1 { width: 14px; height: 14px; background: linear-gradient(135deg, #C6DEFF, #DDD0FF); top: 18%; left: 8%; transform: rotate(25deg); animation-duration: 9s; }
        .speck-2 { width: 18px; height: 18px; background: linear-gradient(135deg, #FFD6EC, #FFE3C8); top: 72%; left: 45%; transform: rotate(-35deg); animation-duration: 11s; }
        .speck-3 { width: 12px; height: 12px; background: linear-gradient(135deg, #DDD0FF, #FFD6EC); top: 32%; right: 12%; transform: rotate(15deg); animation-duration: 7.5s; }
        .speck-4 { width: 16px; height: 16px; background: linear-gradient(135deg, #FFE3C8, #C6DEFF); bottom: 15%; right: 28%; transform: rotate(45deg); animation-duration: 10s; }

        @keyframes speckFloat {
            0%   { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-22px) rotate(24deg); }
        }

        /* animated soft blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            animation: blobFloat 12s ease-in-out infinite alternate;
        }
        .blob1 { width: 500px; height: 400px; background: rgba(198,222,255,0.6);  top: -100px; left: -100px; animation-delay: 0s; }
        .blob2 { width: 400px; height: 500px; background: rgba(221,208,255,0.5);  top:  100px; right: -80px; animation-delay: -4s; }
        .blob3 { width: 350px; height: 350px; background: rgba(255,214,236,0.5);  bottom: 0;   left: 30%;   animation-delay: -8s; }
        .blob4 { width: 280px; height: 280px; background: rgba(255,227,200,0.55); bottom: 80px; right: 100px; animation-delay: -2s; }

        @keyframes blobFloat {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 20px) scale(1.08); }
        }

        /* hero left */
        .hero-left { position: relative; z-index: 2; padding-right: 40px; }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--soft);
            margin-bottom: 28px;
        }

        .eyebrow-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            animation: eyeDot 2s ease-in-out infinite;
        }
        @keyframes eyeDot {
            0%, 100% { transform: scale(1); }
            50%       { transform: scale(1.6); }
        }

        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(52px, 6.5vw, 88px);
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -3px;
            color: var(--dark);
            margin-bottom: 6px;
        }

        .hero h1 .line-italic {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            background: linear-gradient(100deg, #9B7FE8 0%, #EE9BC3 50%, #FFA870 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            animation: gradShift 5s ease infinite;
        }

        .hero h1 .line-outline {
            -webkit-text-stroke: 2.5px var(--dark);
            color: transparent;
            display: block;
        }

        @keyframes gradShift {
            0%, 100% { background-position: 0% 50%; }
            50%       { background-position: 100% 50%; }
        }

        .hero-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            line-height: 1.75;
            color: var(--mid);
            max-width: 380px;
            margin: 28px 0 36px;
            font-weight: 400;
            letter-spacing: -0.1px;
        }

        .hero-ctas { display: flex; gap: 14px; align-items: center; }

        .btn-primary {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            padding: 15px 30px;
            border-radius: 100px;
            border: 1px solid rgba(26, 21, 40, 0.12);
            cursor: none;
            background: #1A1528;
            color: #FFFFFF;
            transition: background 0.22s ease, transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease;
            box-shadow: 0 8px 24px rgba(26, 21, 40, 0.16);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            background: #2C2344;
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(26, 21, 40, 0.22);
        }

        .btn-ghost {
            font-size: 14px;
            font-weight: 500;
            color: var(--mid);
            cursor: none;
            display: flex;
            align-items: center;
            gap: 6px;
            border: none;
            background: none;
            font-family: 'DM Sans', sans-serif;
            transition: color 0.2s, gap 0.2s;
            text-decoration: none;
        }
        .btn-ghost:hover { color: var(--dark); gap: 12px; }

        /* hero right — bento cards */
        .hero-right {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto auto;
            gap: 14px;
            transform: rotate(1.5deg);
        }

        .hcard {
            border-radius: 24px;
            padding: 24px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: cardIn 0.6s ease both;
        }
        .hcard:hover {
            transform: translateY(-5px) rotate(-0.5deg);
            box-shadow: 0 20px 60px rgba(155, 127, 232, 0.15);
        }
        .hcard-wide { grid-column: 1 / -1; }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hcard:nth-child(1) { animation-delay: 0.1s; }
        .hcard:nth-child(2) { animation-delay: 0.2s; }
        .hcard:nth-child(3) { animation-delay: 0.3s; }
        .hcard:nth-child(4) { animation-delay: 0.4s; }

        .hcard-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--soft);
            margin-bottom: 10px;
        }
        .hcard-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .hcard-sub {
            font-size: 13px;
            color: #6A5F88;
            line-height: 1.5;
        }

        .spin-ring {
            position: absolute;
            right: -20px; top: -20px;
            width: 100px; height: 100px;
            border-radius: 50%;
            border: 2px dashed rgba(167, 139, 239, 0.3);
            animation: spin 18s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .breathe-outer {
            position: absolute;
            right: 20px; top: 30px;
            width: 130px; height: 130px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            display: flex; align-items: center; justify-content: center;
        }
        .breathe-mid {
            width: 88px; height: 88px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex; align-items: center; justify-content: center;
            animation: breathe 3s ease-in-out infinite;
        }
        @keyframes breathe {
            0%, 100% { transform: scale(1); }
            50%       { transform: scale(1.08); }
        }
        .breathe-core {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.65);
            font-family: 'Syne', sans-serif;
            font-size: 10px; font-weight: 800;
            color: #6B4FBF;
            display: flex; align-items: center; justify-content: center;
            text-align: center;
            line-height: 1.2;
        }

        .hpill-row { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
        .hpill {
            font-size: 11px; font-weight: 600;
            padding: 4px 12px; border-radius: 100px;
        }
        .hp1 { background: #E8DEFF; color: #6B4FBF; }
        .hp2 { background: #FFE0EF; color: #C84E80; }
        .hp3 { background: #D6EEFF; color: #2B6CBF; }
        .hp4 { background: #FFE9D5; color: #C06020; }
        .hp5 { background: #D5FFE8; color: #1A8040; }

        /* ─────────────────────────────────────────
           MARQUEE STRIP
        ───────────────────────────────────────── */
        .marquee-wrap {
            overflow: hidden;
            padding: 18px 0;
            border-top: 1px solid rgba(167, 139, 239, 0.12);
            border-bottom: 1px solid rgba(167, 139, 239, 0.12);
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(8px);
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee 22s linear infinite;
        }
        .marquee-track:hover { animation-play-state: paused; }
        @keyframes marquee {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }
        .marquee-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 0 40px;
            white-space: nowrap;
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--dark);
        }
        .mdot {
            width: 6px; height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .md1 { background: #A78BEF; }
        .md2 { background: #F0A8C8; }
        .md3 { background: #FFA870; }
        .md4 { background: #85C8F0; }

        /* ─────────────────────────────────────────
           SECTION COMMON
        ───────────────────────────────────────── */
        .section-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #A78BEF;
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(32px, 4vw, 52px);
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -2px;
            line-height: 1;
        }
        .section-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            letter-spacing: -1px;
        }

        /* scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.in { opacity: 1; transform: none; }

        /* ─────────────────────────────────────────
           DEDICATED SECTION: DISPATCH HANGAR & RUNWAY
        ───────────────────────────────────────── */
        .hangar-section {
            position: relative;
            padding: 120px 48px 100px;
            background: linear-gradient(180deg, #FEFCFF 0%, #F5F0FF 45%, #FEFCFF 100%);
            overflow: hidden;
            text-align: center;
        }

        .hangar-bg-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 900px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(198, 222, 255, 0.45) 0%, rgba(221, 208, 255, 0.35) 40%, rgba(255, 214, 236, 0.2) 65%, transparent 80%);
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }

        .hangar-grid-mesh {
            position: absolute;
            inset: 0;
            background-size: 44px 44px;
            background-image: 
                linear-gradient(to right, rgba(167, 139, 239, 0.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(167, 139, 239, 0.08) 1px, transparent 1px);
            mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black 20%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black 20%, transparent 80%);
            pointer-events: none;
            z-index: 0;
        }

        .hangar-head {
            position: relative;
            z-index: 2;
            max-width: 780px;
            margin: 0 auto 56px;
        }

        .hangar-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.5px;
            color: #7B5BC8;
            text-transform: uppercase;
            margin-bottom: 16px;
            background: rgba(155, 127, 232, 0.12);
            padding: 6px 18px;
            border-radius: 100px;
            border: 1px solid rgba(155, 127, 232, 0.25);
        }
        .hangar-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 10px #50E3C2;
            animation: pulseDot 2s infinite;
        }

        .hangar-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(38px, 5.5vw, 68px);
            font-weight: 800;
            letter-spacing: -2.5px;
            line-height: 0.95;
            color: var(--dark);
            margin-bottom: 18px;
        }
        .hangar-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            background: linear-gradient(135deg, #7B5BC8, #EE9BC3, #FFA870);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hangar-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            color: var(--mid);
            line-height: 1.7;
            max-width: 580px;
            margin: 0 auto;
        }

        /* ── STUDIO AIRWAYS BOARDING PASS FLIGHT TICKET ── */
        .hangar-stage-wrap {
            position: relative;
            z-index: 2;
            max-width: 1160px;
            margin: 0 auto;
            perspective: 1400px;
        }

        .boarding-pass-ticket {
            position: relative;
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow: 0 18px 48px rgba(26, 21, 40, 0.08), 0 0 0 1px rgba(26, 21, 40, 0.08);
            display: flex;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
        }

        .boarding-pass-ticket:hover {
            box-shadow: 0 24px 60px rgba(26, 21, 40, 0.11), 0 0 0 1px rgba(155, 127, 232, 0.32);
        }

        /* Crisp Editorial Top Ink Bar */
        .ticket-hologram-strip {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #1A1528;
            z-index: 5;
        }

        /* ── Ticket Main Body (Left side ~74%) ── */
        .ticket-main {
            flex: 1 1 74%;
            min-width: 0;
            padding: 34px 36px 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
            background: #FFFFFF;
        }

        .ticket-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed rgba(26, 21, 40, 0.12);
            padding-bottom: 14px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .ticket-airline-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 13.5px;
            letter-spacing: 1.4px;
            color: var(--dark);
            text-transform: uppercase;
        }
        .ticket-airline-logo {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #1A1528;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }
        .ticket-flight-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-family: 'DM Sans', monospace;
            font-size: 11.5px;
            font-weight: 600;
            color: #7A7090;
            letter-spacing: 0.8px;
        }
        .ticket-flight-badge {
            background: rgba(155, 127, 232, 0.12);
            color: #6B4BC2;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 700;
            letter-spacing: 0.8px;
        }

        /* Route & Telemetry Grid */
        .ticket-route-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr auto 0.8fr 1fr;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            background: #F9F8FC;
            border: 1px solid rgba(26, 21, 40, 0.07);
            border-radius: 14px;
        }
        .ticket-route-col {
            display: flex;
            flex-direction: column;
        }
        .ticket-label {
            font-family: 'DM Sans', sans-serif;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #9B8FB0;
            margin-bottom: 2px;
        }
        .ticket-val-city {
            font-family: 'Syne', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--dark);
            line-height: 1.1;
        }
        .ticket-val-sub {
            font-size: 11px;
            color: #7A7090;
            font-weight: 500;
        }
        .ticket-flight-arrow {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #7B5BC8;
            padding: 0 8px;
        }
        .ticket-flight-path {
            width: 50px;
            height: 2px;
            background: repeating-linear-gradient(to right, #7B5BC8 0, #7B5BC8 4px, transparent 4px, transparent 8px);
            margin: 3px 0;
        }

        /* Seat Passes Row */
        .ticket-passes-wrap {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .ticket-passes-label-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticket-passes-title {
            font-family: 'Syne', sans-serif;
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--dark);
        }
        .ticket-passes-grid {
            display: flex;
            flex-wrap: nowrap;
            gap: 12px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            padding: 4px 2px 10px;
            scrollbar-width: thin;
            scrollbar-color: rgba(155, 127, 232, 0.35) transparent;
        }
        .ticket-passes-grid::-webkit-scrollbar { height: 5px; }
        .ticket-passes-grid::-webkit-scrollbar-track { background: transparent; }
        .ticket-passes-grid::-webkit-scrollbar-thumb { background: rgba(155, 127, 232, 0.32); border-radius: 99px; }
        .ticket-scroll-controls {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .ticket-scroll-btn {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            border: 1px solid rgba(26, 21, 40, 0.1);
            background: #FFFFFF;
            color: var(--mid);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            line-height: 1;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }
        .ticket-scroll-btn:hover {
            background: #1A1528;
            color: #FFFFFF;
            border-color: #1A1528;
        }

        /* Individual Boarding Seat Pass Chip */
        .ticket-pass-chip {
            flex: 0 0 228px;
            scroll-snap-align: start;
            padding: 13px 15px;
            border-radius: 14px;
            background: #FFFFFF;
            border: 1px solid rgba(26, 21, 40, 0.1);
            box-shadow: 0 2px 8px rgba(26, 21, 40, 0.03);
            cursor: grab;
            user-select: none;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            text-align: left;
            position: relative;
            overflow: hidden;
        }
        .ticket-pass-chip::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            bottom: 0;
            background: #9B7FE8;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .ticket-pass-chip:hover {
            transform: translateY(-2px);
            border-color: rgba(155, 127, 232, 0.55);
            box-shadow: 0 8px 20px rgba(26, 21, 40, 0.07);
        }
        .ticket-pass-chip:hover::before { opacity: 1; }
        .ticket-pass-chip:active { cursor: grabbing; }
        .ticket-pass-chip.is-dragging { opacity: 0.45; transform: scale(0.96); }

        .pass-chip-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .pass-chip-icon {
            font-size: 22px;
            line-height: 1;
            filter: drop-shadow(0 2px 4px rgba(123, 91, 200, 0.2));
            flex-shrink: 0;
        }
        .pass-chip-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .pass-chip-seat {
            font-family: 'DM Sans', monospace;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #9B7FE8;
            text-transform: uppercase;
        }
        .pass-chip-name {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.3px;
            line-height: 1.2;
            white-space: normal;
        }
        .pass-chip-sub {
            font-size: 11px;
            color: #7A7090;
            margin-top: 2px;
            white-space: nowrap;
        }
        .pass-chip-action {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(123, 91, 200, 0.08);
            color: #7B5BC8;
            font-size: 12px;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .ticket-pass-chip:hover .pass-chip-action {
            background: #7B5BC8;
            color: white;
            transform: translateX(3px) scale(1.1);
        }

        /* Validation Scanner & Launchpad (Calm Editorial Drop Bar) */
        .ticket-scanner-zone {
            background: #F9F8FC;
            border: 1.5px dashed rgba(26, 21, 40, 0.16);
            border-radius: 14px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .ticket-scanner-zone:hover,
        .ticket-scanner-zone.is-targeted {
            border-color: #9B7FE8;
            border-style: solid;
            background: #F3EEFC;
        }
        .scanner-laser-line { display: none; }

        .scanner-zone-content {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 2;
        }
        .scanner-beacon-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: white;
            border: 1.5px solid rgba(167, 139, 239, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7B5BC8;
            box-shadow: 0 4px 14px rgba(123, 91, 200, 0.15);
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }
        .ticket-scanner-zone:hover .scanner-beacon-icon {
            transform: rotate(15deg) scale(1.1);
            color: #5833B0;
        }
        .scanner-zone-text strong {
            font-family: 'Syne', sans-serif;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: var(--dark);
            display: block;
        }
        .scanner-zone-text span {
            font-family: 'DM Sans', sans-serif;
            font-size: 11.5px;
            color: #7A7090;
        }
        .scanner-status-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'DM Sans', monospace;
            font-size: 10.5px;
            font-weight: 800;
            color: #5833B0;
            letter-spacing: 1px;
            text-transform: uppercase;
            position: relative;
            z-index: 2;
            flex-shrink: 0;
        }
        .scanner-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 10px #50E3C2;
            animation: beaconPulse 1.8s infinite;
        }

        /* ── Perforation Divider & Notches ── */
        .ticket-perforation-divider {
            position: relative;
            width: 0;
            border-left: 2px dashed rgba(167, 139, 239, 0.35);
            margin: 0;
            flex-shrink: 0;
        }
        .ticket-cutout {
            position: absolute;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #FAF8F5;
            box-shadow: inset 0 0 0 1px rgba(167, 139, 239, 0.25);
            z-index: 6;
        }
        .ticket-cutout.cutout-top {
            top: -16px;
            left: -16px;
        }
        .ticket-cutout.cutout-bottom {
            bottom: -16px;
            left: -16px;
        }

        /* ── Ticket Stub (Right side ~26%) ── */
        .ticket-stub {
            flex: 0 0 26%;
            background: #FAF8FE;
            padding: 38px 28px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            border-left: 1px solid rgba(167, 139, 239, 0.12);
        }
        .stub-header {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .stub-badge {
            font-family: 'DM Sans', monospace;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #7B5BC8;
            text-transform: uppercase;
        }
        .stub-title {
            font-family: 'Syne', sans-serif;
            font-size: 14.5px;
            font-weight: 800;
            color: var(--dark);
        }
        .stub-meta-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 16px 0;
        }
        .stub-meta-item {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            font-size: 11px;
        }
        .stub-meta-label {
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            color: #9B8FB0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 9.5px;
        }
        .stub-meta-val {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            color: var(--dark);
            font-size: 11.5px;
        }

        .stub-stamp {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px dashed rgba(123, 91, 200, 0.5);
            border-radius: 10px;
            padding: 5px 8px;
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #7B5BC8;
            text-transform: uppercase;
            transform: rotate(-3deg);
            margin: 6px 0;
            background: rgba(123, 91, 200, 0.04);
        }
        .stub-barcode-block {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding-top: 12px;
            border-top: 1px dashed rgba(167, 139, 239, 0.3);
        }
        .stub-barcode-svg {
            width: 100%;
            height: 38px;
            color: #2E1A47;
        }
        .stub-barcode-num {
            font-family: 'DM Sans', monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #7A7090;
        }

        /* ─────────────────────────────────────────
           GENUINE 3D SUPERSONIC PAPER AIRPLANE
        ───────────────────────────────────────── */
        .paperplane-supersonic-actor {
            position: fixed;
            top: 0;
            left: 0;
            width: 90px;
            height: 90px;
            pointer-events: none;
            z-index: 1000000;
            opacity: 0;
            perspective: 1200px;
            transform-style: preserve-3d;
            will-change: transform, opacity;
        }

        .plane-polyhedron {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
        }

        /* Multi-faceted 3D Origami Wings with Real Specular Lighting */
        .wing-face-left-top {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #FFFFFF 0%, #EDE2FC 60%, #D8C2F5 100%);
            clip-path: polygon(50% 0%, 0% 100%, 50% 78%);
            transform-origin: 50% 50%;
            transform: rotateY(-32deg) rotateZ(4deg);
            filter: drop-shadow(-4px 8px 12px rgba(26, 21, 40, 0.35));
        }
        .wing-face-right-top {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #F8F4FD 0%, #E3D1F9 60%, #C8AEF0 100%);
            clip-path: polygon(50% 0%, 100% 100%, 50% 78%);
            transform-origin: 50% 50%;
            transform: rotateY(32deg) rotateZ(-4deg);
            filter: drop-shadow(4px 8px 12px rgba(26, 21, 40, 0.35));
        }
        .plane-fuselage-keel {
            position: absolute;
            top: 0;
            left: 50%;
            width: 3px;
            height: 80%;
            background: linear-gradient(to bottom, #7B5BC8, #FFA870);
            transform: translateX(-50%) translateZ(8px);
            box-shadow: 0 0 10px rgba(123, 91, 200, 0.8);
        }
        .plane-vapor-trail {
            position: absolute;
            bottom: -32px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 70px;
            background: linear-gradient(to bottom, rgba(123, 91, 200, 0.9), rgba(238, 155, 195, 0.5), transparent);
            filter: blur(4px);
            border-radius: 12px;
        }

        /* Shockwave Ring at Point of Impact */
        .portal-shockwave-ring {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 50px rgba(155, 127, 232, 0.8), inset 0 0 40px rgba(238, 155, 195, 0.6);
            pointer-events: none;
            z-index: 999999;
            opacity: 0;
        }

        /* ─────────────────────────────────────────
           AIRPLANE CABIN & WINDOW FULLSCREEN PORTAL
        ───────────────────────────────────────── */
        .cinema-fullscreen-portal {
            position: fixed;
            inset: 0;
            background: #090514;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            overflow-x: hidden;
            overflow-y: auto;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease, clip-path 0.85s cubic-bezier(0.16, 1, 0.3, 1), -webkit-clip-path 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            clip-path: circle(0px at var(--portal-cx, 50%) var(--portal-cy, 50%));
            -webkit-clip-path: circle(0px at var(--portal-cx, 50%) var(--portal-cy, 50%));
            padding: 24px 36px 28px;
        }

        .cinema-fullscreen-portal.is-active {
            opacity: 1;
            pointer-events: auto;
            clip-path: circle(150% at var(--portal-cx, 50%) var(--portal-cy, 50%));
            -webkit-clip-path: circle(150% at var(--portal-cx, 50%) var(--portal-cy, 50%));
        }

        /* Cabin Ambient Mesh */
        .cabin-ambient-mesh {
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(circle at 50% 10%, rgba(123, 91, 200, 0.18) 0%, transparent 60%),
                radial-gradient(circle at 10% 80%, rgba(238, 155, 195, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 90% 70%, rgba(80, 227, 194, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Top Cabin Overhead HUD */
        .cabin-hud-top {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-wrap: wrap;
        }
        .cabin-telemetry {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'DM Sans', monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #DDD0FF;
            text-transform: uppercase;
        }
        .cabin-live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 10px #50E3C2;
            animation: beaconPulse 1.6s infinite;
        }

        /* Cabin IFE Channel Tabs */
        .cabin-ife-switcher {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 5px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .cabin-tab-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-family: 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .cabin-tab-btn:hover {
            color: white;
            background: rgba(255, 255, 255, 0.12);
        }
        .cabin-tab-btn.is-active {
            background: white;
            color: #0E0A18;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
        }

        .cabin-exit-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: white;
            padding: 8px 18px;
            border-radius: 100px;
            font-family: 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .cabin-exit-btn:hover {
            background: #FF5E7E;
            border-color: #FF5E7E;
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(255, 94, 126, 0.35);
        }

        /* ── AIRPLANE WINDOW PORTHOLE (THE HERO FRAME) ── */
        .airplane-window-stage {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 1180px;
            margin: 18px auto;
            display: flex;
            justify-content: center;
        }

        .airplane-window-frame {
            position: relative;
            width: 100%;
            min-height: 580px;
            max-height: 700px;
            background: #140E24;
            border-radius: 90px;
            border: 16px solid #1E1632;
            box-shadow: 
                0 0 0 2px rgba(255, 255, 255, 0.15),
                0 30px 80px rgba(0, 0, 0, 0.85),
                inset 0 18px 45px rgba(0, 0, 0, 0.9),
                inset 0 0 0 2px rgba(167, 139, 239, 0.3);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Glass Viewport inside the Window */
        .window-glass-viewport {
            position: absolute;
            inset: 0;
            overflow: hidden;
            border-radius: 74px;
            background: linear-gradient(180deg, #090514 0%, #170E30 45%, #341852 75%, #FFA870 115%);
        }

        .window-acrylic-glare {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.03) 30%, transparent 60%);
            pointer-events: none;
            z-index: 4;
        }

        .window-stars-layer {
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(1.5px 1.5px at 15% 20%, white, transparent),
                radial-gradient(1px 1px at 35% 15%, white, transparent),
                radial-gradient(1.5px 1.5px at 60% 25%, rgba(255,255,255,0.8), transparent),
                radial-gradient(2px 2px at 80% 12%, rgba(255,255,255,0.9), transparent),
                radial-gradient(1px 1px at 90% 30%, rgba(255,255,255,0.7), transparent),
                radial-gradient(1.5px 1.5px at 25% 45%, white, transparent);
            opacity: 0.8;
            pointer-events: none;
            z-index: 1;
        }

        /* ── DRIFTING CLOUDS & SMOKE MIST ("ASAP AWAN") ── */
        .window-clouds-container {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 2;
        }

        .cloud-mist {
            position: absolute;
            border-radius: 50%;
            filter: blur(45px);
            opacity: 0.45;
            will-change: transform;
        }

        .cloud-mist-1 {
            width: 600px;
            height: 180px;
            bottom: 25px;
            left: -150px;
            background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.55) 0%, rgba(221, 208, 255, 0.25) 50%, transparent 80%);
            animation: driftCloudA 30s linear infinite;
        }

        .cloud-mist-2 {
            width: 750px;
            height: 220px;
            bottom: -30px;
            right: -250px;
            background: radial-gradient(ellipse at center, rgba(255, 230, 240, 0.5) 0%, rgba(198, 222, 255, 0.22) 55%, transparent 80%);
            animation: driftCloudB 38s linear infinite;
        }

        .cloud-vapor-wisp-1 {
            position: absolute;
            width: 500px;
            height: 90px;
            top: 35%;
            left: -200px;
            background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.4) 0%, rgba(221, 208, 255, 0.12) 60%, transparent 80%);
            filter: blur(35px);
            opacity: 0.35;
            animation: driftVaporStream 18s linear infinite;
        }

        .cloud-vapor-wisp-2 {
            position: absolute;
            width: 420px;
            height: 80px;
            top: 55%;
            right: -180px;
            background: radial-gradient(ellipse at center, rgba(255, 214, 236, 0.35) 0%, rgba(198, 222, 255, 0.1) 60%, transparent 80%);
            filter: blur(30px);
            opacity: 0.3;
            animation: driftVaporStream 22s linear infinite reverse;
        }

        @keyframes driftCloudA {
            0% { transform: translateX(0) translateY(0); }
            50% { transform: translateX(380px) translateY(-15px); }
            100% { transform: translateX(800px) translateY(0); }
        }

        @keyframes driftCloudB {
            0% { transform: translateX(0) translateY(0); }
            50% { transform: translateX(-400px) translateY(12px); }
            100% { transform: translateX(-850px) translateY(0); }
        }

        @keyframes driftVaporStream {
            0% { transform: translateX(-100px); }
            100% { transform: translateX(1100px); }
        }

        /* ── IN-FLIGHT SLIDE CAROUSEL ── */
        .inflight-carousel-wrap {
            position: relative;
            z-index: 6;
            width: 100%;
            height: 100%;
            min-height: 540px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 32px 38px;
        }

        .inflight-header-strip {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 10;
        }
        .inflight-category-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 800;
            color: #FFE3C8;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            background: rgba(0, 0, 0, 0.4);
            padding: 6px 16px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
        }
        .inflight-slide-counter {
            font-family: 'DM Sans', monospace;
            font-size: 12px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.75);
            letter-spacing: 1.5px;
            background: rgba(0, 0, 0, 0.4);
            padding: 6px 14px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Carousel Stage */
        .inflight-stage {
            position: relative;
            width: 100%;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 16px 0;
        }

        .inflight-slides-viewport {
            position: relative;
            width: 100%;
            max-width: 960px;
            height: 380px;
            overflow: hidden;
            border-radius: 26px;
        }

        .inflight-slides-track {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
        }

        /* Slide Card */
        .inflight-slide {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 28px;
            align-items: center;
            opacity: 0;
            transform: scale(0.94) translateX(60px);
            pointer-events: none;
            transition: opacity 0.45s ease, transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            background: rgba(14, 10, 24, 0.72);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border-radius: 26px;
            border: 1.5px solid rgba(255, 255, 255, 0.16);
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        }

        .inflight-slide.is-active {
            opacity: 1;
            transform: scale(1) translateX(0);
            pointer-events: auto;
            z-index: 3;
        }
        .inflight-slide.is-prev {
            opacity: 0;
            transform: scale(0.94) translateX(-60px);
        }

        .slide-visual-box {
            position: relative;
            width: 100%;
            height: 100%;
            min-height: 280px;
            border-radius: 18px;
            overflow: hidden;
            background: linear-gradient(135deg, #1C1330, #2E1B4E);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.4);
        }
        .slide-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .inflight-slide:hover .slide-img {
            transform: scale(1.05);
        }
        .slide-visual-overlay {
            position: absolute;
            top: 14px;
            left: 14px;
            display: flex;
            gap: 8px;
        }
        .slide-tag-pill {
            font-family: 'DM Sans', monospace;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 4px 10px;
            border-radius: 100px;
            background: rgba(14, 10, 24, 0.85);
            color: #FFE3C8;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(6px);
        }

        .slide-info-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 12px;
            text-align: left;
            padding-right: 8px;
        }
        .slide-domain-tag {
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #FFA870;
            text-transform: uppercase;
        }
        .slide-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(22px, 2.5vw, 32px);
            font-weight: 800;
            color: white;
            line-height: 1.15;
            letter-spacing: -0.5px;
        }
        .slide-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.75);
            line-height: 1.6;
        }
        .slide-tools-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 2px;
        }
        .slide-tool-chip {
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            background: rgba(255, 255, 255, 0.08);
            padding: 4px 12px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .slide-cta-row {
            margin-top: 6px;
        }
        .slide-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            border-radius: 100px;
            background: linear-gradient(135deg, #7B5BC8, #EE9BC3);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(123, 91, 200, 0.4);
            transition: all 0.25s ease;
        }
        .slide-cta-btn:hover {
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 10px 26px rgba(123, 91, 200, 0.6);
            color: white;
        }

        /* Carousel Navigation Arrows */
        .carousel-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 22px;
            z-index: 10;
            backdrop-filter: blur(10px);
            transition: all 0.25s ease;
        }
        .carousel-nav-btn:hover {
            background: white;
            color: #0E0A18;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.35);
        }
        .carousel-nav-btn.prev-btn { left: -14px; }
        .carousel-nav-btn.next-btn { right: -14px; }

        /* Carousel Dots */
        .inflight-dots-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            position: relative;
            z-index: 10;
        }
        .carousel-dot {
            width: 24px;
            height: 6px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .carousel-dot.is-active {
            width: 44px;
            background: linear-gradient(90deg, #7B5BC8, #EE9BC3);
            box-shadow: 0 0 10px rgba(123, 91, 200, 0.6);
        }

        /* Cabin HUD Bottom */
        .cabin-hud-bottom {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 14px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-family: 'DM Sans', monospace;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            letter-spacing: 1px;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* SVG Flight Trail Canvas */
        .flight-trail-canvas {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 999999;
            overflow: visible;
        }
        .flight-trail-path {
            fill: none;
            stroke: url(#flightTrailGrad);
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-dasharray: 8 8;
            opacity: 0;
        }

        @media (max-width: 900px) {
            .boarding-pass-ticket { flex-direction: column; }
            .ticket-main { padding: 28px 22px; }
            .ticket-route-grid { grid-template-columns: 1fr; gap: 10px; text-align: center; }
            .ticket-flight-arrow { transform: rotate(90deg); margin: 6px 0; }
            .ticket-perforation-divider {
                width: 100%;
                height: 0;
                border-left: none;
                border-top: 2px dashed rgba(167, 139, 239, 0.35);
            }
            .ticket-cutout.cutout-top { top: -16px; left: -16px; }
            .ticket-cutout.cutout-bottom { top: -16px; right: -16px; left: auto; }
            .ticket-stub { border-left: none; border-top: 1px solid rgba(167, 139, 239, 0.12); padding: 28px 22px; }
            .ticket-passes-grid { grid-template-columns: 1fr; }
            .airplane-window-frame { min-height: 520px; border-radius: 48px; border-width: 10px; }
            .window-glass-viewport { border-radius: 38px; }
            .inflight-carousel-wrap { padding: 22px 18px; }
            .inflight-slides-viewport { height: 420px; }
            .inflight-slide { grid-template-columns: 1fr; overflow-y: auto; max-height: 100%; gap: 16px; }
            .slide-visual-box { min-height: 160px; max-height: 180px; }
            .carousel-nav-btn { width: 36px; height: 36px; font-size: 16px; }
            .carousel-nav-btn.prev-btn { left: 4px; }
            .carousel-nav-btn.next-btn { right: 4px; }
        }

        
        /* ─────────────────────────────────────────
           WORKFLOW & CLIENT TRUST SECTION
        ───────────────────────────────────────── */
        .workflow-section {
            position: relative;
            padding: 110px 48px;
            background: linear-gradient(180deg, rgba(254, 252, 255, 0.4) 0%, rgba(245, 241, 255, 0.6) 50%, rgba(254, 252, 255, 0.4) 100%);
            overflow: hidden;
        }

        .workflow-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .workflow-head {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 60px;
        }
        .workflow-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #7B5BC8;
            text-transform: uppercase;
            background: rgba(167, 139, 239, 0.12);
            border: 1px solid rgba(167, 139, 239, 0.25);
            padding: 6px 18px;
            border-radius: 100px;
            margin-bottom: 18px;
        }
        .workflow-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(34px, 4.5vw, 54px);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -1.5px;
            color: var(--dark);
            margin-bottom: 16px;
        }
        .workflow-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            color: #9B7FE8;
        }
        .workflow-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 15.5px;
            color: #6A6080;
            line-height: 1.65;
            max-width: 620px;
            margin: 0 auto;
        }

        /* 3-Step Process Cards */
        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 52px;
        }

        .process-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(167, 139, 239, 0.22);
            border-radius: 28px;
            padding: 38px 32px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 18px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 16px 45px rgba(123, 91, 200, 0.08);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease, border-color 0.3s ease;
        }
        .process-card:hover {
            transform: translateY(-8px);
            border-color: #7B5BC8;
            box-shadow: 0 26px 65px rgba(123, 91, 200, 0.18);
        }
        .process-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #9B7FE8, #EE9BC3);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .process-card:hover::before { opacity: 1; }

        .process-step-badge {
            font-family: 'DM Sans', monospace;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #7B5BC8;
            text-transform: uppercase;
            display: inline-block;
        }
        .process-num-watermark {
            position: absolute;
            top: 18px;
            right: 22px;
            font-family: 'Syne', sans-serif;
            font-size: 52px;
            font-weight: 800;
            color: rgba(167, 139, 239, 0.12);
            line-height: 1;
            pointer-events: none;
        }
        .process-card-title {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin: 4px 0 8px;
        }
        .process-card-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: #6A6080;
            line-height: 1.6;
        }
        .process-deliverables {
            margin-top: 12px;
            padding-top: 14px;
            border-top: 1px dashed rgba(167, 139, 239, 0.25);
            font-family: 'DM Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 700;
            color: #5833B0;
            line-height: 1.5;
        }

        /* Social Proof Strip */
        .trust-strip {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }
        .testimonial-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(248, 244, 255, 0.9));
            border: 1.5px solid rgba(167, 139, 239, 0.2);
            border-radius: 24px;
            padding: 28px 32px;
            box-shadow: 0 12px 36px rgba(123, 91, 200, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .testimonial-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #FFA870;
            font-size: 13px;
        }
        .testimonial-quote {
            font-family: 'Instrument Serif', serif;
            font-size: 19px;
            font-style: italic;
            color: var(--dark);
            line-height: 1.45;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .author-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7B5BC8, #EE9BC3);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
        }
        .author-meta {
            display: flex;
            flex-direction: column;
        }
        .author-name {
            font-family: 'Syne', sans-serif;
            font-size: 13.5px;
            font-weight: 800;
            color: var(--dark);
        }
        .author-role {
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            color: #7A7090;
        }

        @media (max-width: 900px) {
            .workflow-grid { grid-template-columns: 1fr; }
            .trust-strip { grid-template-columns: 1fr; }
            .workflow-section { padding: 70px 24px; }
        }

        /* ─────────────────────────────────────────
           WORKS SECTION
        ───────────────────────────────────────── */
        .works-section { padding: 100px 48px; }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 56px;
        }

        .see-all {
            font-size: 13px;
            font-weight: 600;
            color: var(--soft);
            cursor: none;
            border: none;
            background: none;
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s, gap 0.2s;
            text-decoration: none;
        }
        .see-all:hover { color: var(--dark); gap: 12px; }

        /* bento grid */
        .works-bento {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            grid-template-rows: 300px 260px;
            gap: 14px;
        }

        .wcard {
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            cursor: none;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .wcard:hover {
            transform: scale(1.02);
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.12);
        }
        .wcard-span { grid-column: 1; grid-row: 1 / -1; }

        .wcard-bg {
            position: absolute;
            inset: 0;
            transition: transform 0.5s;
        }
        .wcard:hover .wcard-bg { transform: scale(1.05); }

        .wbg1 { background: linear-gradient(145deg, #C6DEFF 0%, #A8C8FF 40%, #DDD0FF 100%); }
        .wbg2 { background: linear-gradient(145deg, #FFD6EC 0%, #FFADD4 40%, #DDD0FF 100%); }
        .wbg3 { background: linear-gradient(145deg, #FFE3C8 0%, #FFCCA0 40%, #FFD6EC 100%); }
        .wbg4 { background: linear-gradient(145deg, #DDD0FF 0%, #BEB0F8 40%, #C6DEFF 100%); }
        .wbg5 { background: linear-gradient(145deg, #C6DEFF 0%, #DDD0FF 60%, #FFD6EC 100%); }

        .wcard-inner {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 28px;
        }

        .wcat {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.55);
            color: #4A4060;
            padding: 5px 14px;
            border-radius: 100px;
            display: inline-block;
            margin-bottom: 10px;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .wtitle {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.15;
            margin-bottom: 6px;
        }
        .wdesc { font-size: 13px; color: #4A4060; line-height: 1.5; }

        .warrow {
            position: absolute;
            top: 20px; right: 20px;
            width: 40px; height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            backdrop-filter: blur(8px);
            transition: transform 0.25s, background 0.2s;
        }
        .wcard:hover .warrow {
            transform: rotate(45deg);
            background: white;
        }

        /* big card decoration */
        .wcard-deco {
            position: absolute;
            right: 20px; top: 40px;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            display: flex; align-items: center; justify-content: center;
        }
        .wcard-deco-inner {
            width: 108px; height: 108px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex; align-items: center; justify-content: center;
            animation: breathe 3s ease-in-out infinite;
        }
        .wcard-deco-core {
            width: 65px; height: 65px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            font-family: 'Syne', sans-serif;
            font-size: 10px; font-weight: 800;
            color: #6B4FBF;
            display: flex; align-items: center; justify-content: center;
            text-align: center; line-height: 1.2;
        }

        /* ─────────────────────────────────────────
           FAN-OUT CARD DECK (LANDO NORRIS SOCIALS / SHOTS)
        ───────────────────────────────────────── */
        /* ── EQUAL-HEIGHT HORIZONTAL GALLERY STRIP (ALL ASPECT RATIOS UNCROPPED) ── */
        .strip-viewport {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: 18px 0 28px;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
        }
        .strip-track {
            display: flex;
            align-items: center;
            gap: 22px;
            width: max-content;
            animation: stripMarquee 44s linear infinite;
            will-change: transform;
        }
        .strip-viewport:hover .strip-track {
            animation-play-state: paused;
        }
        @keyframes stripMarquee {
            0%   { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .strip-card {
            position: relative;
            flex: 0 0 auto;
            height: 340px;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            border: 1px solid rgba(167, 139, 239, 0.14);
            box-shadow: 0 12px 34px rgba(26, 21, 40, 0.08);
            text-decoration: none;
            display: block;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
        }
        .strip-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 24px 54px rgba(26, 21, 40, 0.18);
            z-index: 5;
        }
        .strip-card img {
            height: 100%;
            width: auto;
            max-width: none;
            display: block;
            object-fit: contain;
        }
        .strip-card-fallback {
            width: 320px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.85);
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .strip-carousel-pill {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            padding: 4px 10px;
            border-radius: 100px;
            background: rgba(20, 15, 35, 0.78);
            backdrop-filter: blur(8px);
            color: white;
            font-family: 'Syne', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .strip-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(18, 13, 32, 0.9) 0%, rgba(18, 13, 32, 0.25) 48%, transparent 100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            opacity: 0;
            transition: opacity 0.28s ease;
        }
        .strip-card:hover .strip-card-overlay {
            opacity: 1;
        }
        .strip-meta {
            font-family: 'DM Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #D8B4FE;
            margin-bottom: 4px;
        }
        .strip-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
            margin-bottom: 8px;
        }
        .strip-cta {
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.88);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .strip-footer-cta {
            text-align: center;
            margin-top: 24px;
        }
        @media (max-width: 768px) {
            .strip-card { height: 240px; border-radius: 16px; }
            .strip-track { gap: 14px; }
        }

        /* ── TEAR-OFF STUB & DIRECT FLIGHT TELEPORT CURTAIN ── */
        .ticket-stub {
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.55s ease, filter 0.4s ease;
            transform-origin: top left;
        }
        .ticket-stub.is-torn {
            transform: translate3d(42px, 30px, 0) rotate(11deg);
            opacity: 0.25;
            filter: blur(1px);
        }
        .flight-teleport-curtain {
            position: fixed;
            inset: 0;
            z-index: 99998;
            background: radial-gradient(circle at 50% 45%, #2D1F4F 0%, #140E24 72%, #0B0714 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #FFFFFF;
            pointer-events: none;
            clip-path: circle(0% at 50% 50%);
            transition: clip-path 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .flight-teleport-curtain.is-active {
            pointer-events: all;
            clip-path: circle(150% at 50% 50%);
        }
        .teleport-eyebrow {
            font-family: 'DM Sans', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #C4B5FD;
        }
        .teleport-dest {
            font-family: 'Syne', sans-serif;
            font-size: clamp(28px, 4.5vw, 52px);
            font-weight: 800;
            letter-spacing: -1.5px;
            background: linear-gradient(120deg, #FFFFFF 0%, #E9D5FF 50%, #FBCFE8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .teleport-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
        }

        /* Unified Clean Editorial Eyebrows (Matching "GET IN TOUCH" — No Pills, No Glowing Dots) */
        .hangar-eyebrow,
        .fan-eyebrow,
        .workflow-eyebrow {
            display: inline-block !important;
            background: none !important;
            border: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            letter-spacing: 3px !important;
            text-transform: uppercase !important;
            color: #9B7FE8 !important;
            margin-bottom: 14px !important;
        }
        .hangar-eyebrow-dot,
        .fan-eyebrow-dot {
            display: none !important;
        }

        .fan-section {
            position: relative;
            padding: 120px 48px 110px;
            background: #FEFCFF;
            overflow: hidden;
            text-align: center;
        }

        .fan-bg-glow {
            position: absolute;
            top: 55%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 850px;
            height: 520px;
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(221, 208, 255, 0.45) 0%, rgba(255, 214, 236, 0.25) 45%, transparent 70%);
            filter: blur(100px);
            pointer-events: none;
            z-index: 0;
        }

        .fan-head {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: 0 auto 54px;
        }

        .fan-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            color: #9B7FE8;
            text-transform: uppercase;
            margin-bottom: 16px;
            background: rgba(167, 139, 239, 0.1);
            padding: 6px 18px;
            border-radius: 100px;
            border: 1px solid rgba(167, 139, 239, 0.25);
        }
        .fan-eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #50E3C2;
            box-shadow: 0 0 10px #50E3C2;
        }

        .fan-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(38px, 5.5vw, 68px);
            font-weight: 800;
            letter-spacing: -2.5px;
            line-height: 0.95;
            color: var(--dark);
            margin-bottom: 18px;
        }
        .fan-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            background: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .fan-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 15.5px;
            color: var(--mid);
            line-height: 1.7;
            margin-bottom: 28px;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
        }

        .fan-controls {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(14px);
            padding: 6px 12px;
            border-radius: 100px;
            border: 1px solid rgba(167, 139, 239, 0.25);
            box-shadow: 0 8px 24px rgba(167, 139, 239, 0.12);
        }
        .fan-nav-btn {
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--dark);
            background: rgba(167, 139, 239, 0.12);
            border: none;
            padding: 8px 18px;
            border-radius: 100px;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fan-nav-btn:hover {
            background: var(--dark);
            color: white;
            transform: scale(1.06);
            box-shadow: 0 6px 18px rgba(26, 21, 40, 0.2);
        }
        .fan-drag-hint {
            font-family: 'DM Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #8A7FA8;
            user-select: none;
        }

        /* ── STAGE & FANNED DECK ── */
        .fan-stage-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1300px;
            height: 500px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            user-select: none;
            touch-action: pan-y;
        }

        .fan-stage {
            position: relative;
            width: 270px;
            height: 410px;
            perspective: 1400px;
            transform-style: preserve-3d;
        }

        .fan-card {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border-radius: 28px;
            overflow: visible;
            cursor: grab;
            will-change: transform, opacity;
            transition: transform 1.05s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            transform-origin: 50% 120%;
            -webkit-user-select: none;
            user-select: none;
        }

        .fan-stage.is-dragging .fan-card {
            transition: none !important;
            cursor: grabbing !important;
        }

        .fan-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 28px;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 22px;
            box-shadow: 0 16px 40px rgba(26, 21, 40, 0.18);
            transform-origin: center bottom;
            transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s ease, border-color 0.3s ease;
            will-change: transform, box-shadow;
            backface-visibility: hidden;
        }

        /* Hover Elastic Bouncing Out: Elevates z-index without resetting X, inner card pops upward smoothly */
        .fan-card:hover {
            z-index: 95 !important;
        }
        .fan-card:hover .fan-card-inner {
            transform: translateY(-38px) scale(1.08);
            box-shadow: 0 34px 70px rgba(155, 127, 232, 0.38), 0 0 0 2px rgba(255, 255, 255, 0.9);
            border-color: rgba(255, 255, 255, 0.95);
        }
        .fan-card:hover .fan-arrow {
            transform: translate(4px, -4px) rotate(45deg);
            background: white;
            color: var(--dark);
        }

        .fan-card-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .fan-card:hover .fan-card-img {
            transform: scale(1.06);
        }

        /* Geometric fallback art */
        .fan-card-art {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .fan-card-art-shape {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            position: absolute;
            filter: blur(40px);
            opacity: 0.7;
            animation: blobFloat 8s ease-in-out infinite alternate;
        }
        .shape-1 { background: linear-gradient(135deg, #9B7FE8, #EE9BC3); }
        .shape-2 { background: linear-gradient(135deg, #EE9BC3, #FFA870); }
        .shape-3 { background: linear-gradient(135deg, #85C8F0, #9B7FE8); }
        .shape-4 { background: linear-gradient(135deg, #FFA870, #FFD6EC); }

        .fan-card-art-emblem {
            position: relative;
            z-index: 2;
            padding: 8px 18px;
            border-radius: 100px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        /* Top & Bottom Info */
        .fan-card-top {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .fan-card-pill {
            font-family: 'DM Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.85);
            color: #1A1528;
            padding: 4px 12px;
            border-radius: 100px;
            backdrop-filter: blur(8px);
        }
        .fan-card-year {
            font-family: 'DM Sans', monospace;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.85);
            background: rgba(0, 0, 0, 0.35);
            padding: 3px 9px;
            border-radius: 100px;
        }

        .fan-card-bottom {
            position: relative;
            z-index: 3;
            background: linear-gradient(to top, rgba(14, 10, 24, 0.92) 0%, rgba(14, 10, 24, 0.6) 70%, transparent 100%);
            margin: -24px -22px;
            padding: 32px 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            text-align: left;
        }
        .fan-card-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: white;
            letter-spacing: -0.3px;
            line-height: 1.2;
        }
        .fan-card-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #DDD0FF;
            text-decoration: none;
            transition: color 0.2s;
        }
        .fan-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            font-size: 11px;
            color: white;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (max-width: 768px) {
            /* ── EQUAL-HEIGHT HORIZONTAL GALLERY STRIP (ALL ASPECT RATIOS UNCROPPED) ── */
        .strip-viewport {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: 18px 0 28px;
            -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
            mask-image: linear-gradient(90deg, transparent 0%, #000 5%, #000 95%, transparent 100%);
        }
        .strip-track {
            display: flex;
            align-items: center;
            gap: 22px;
            width: max-content;
            animation: stripMarquee 44s linear infinite;
            will-change: transform;
        }
        .strip-viewport:hover .strip-track {
            animation-play-state: paused;
        }
        @keyframes stripMarquee {
            0%   { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .strip-card {
            position: relative;
            flex: 0 0 auto;
            height: 340px;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            border: 1px solid rgba(167, 139, 239, 0.14);
            box-shadow: 0 12px 34px rgba(26, 21, 40, 0.08);
            text-decoration: none;
            display: block;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
        }
        .strip-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 24px 54px rgba(26, 21, 40, 0.18);
            z-index: 5;
        }
        .strip-card img {
            height: 100%;
            width: auto;
            max-width: none;
            display: block;
            object-fit: contain;
        }
        .strip-card-fallback {
            width: 320px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.85);
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .strip-carousel-pill {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 3;
            padding: 4px 10px;
            border-radius: 100px;
            background: rgba(20, 15, 35, 0.78);
            backdrop-filter: blur(8px);
            color: white;
            font-family: 'Syne', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .strip-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(18, 13, 32, 0.9) 0%, rgba(18, 13, 32, 0.25) 48%, transparent 100%);
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            opacity: 0;
            transition: opacity 0.28s ease;
        }
        .strip-card:hover .strip-card-overlay {
            opacity: 1;
        }
        .strip-meta {
            font-family: 'DM Sans', sans-serif;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #D8B4FE;
            margin-bottom: 4px;
        }
        .strip-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.2;
            margin-bottom: 8px;
        }
        .strip-cta {
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.88);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .strip-footer-cta {
            text-align: center;
            margin-top: 24px;
        }
        @media (max-width: 768px) {
            .strip-card { height: 240px; border-radius: 16px; }
            .strip-track { gap: 14px; }
        }

        /* ── TEAR-OFF STUB & DIRECT FLIGHT TELEPORT CURTAIN ── */
        .ticket-stub {
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.55s ease, filter 0.4s ease;
            transform-origin: top left;
        }
        .ticket-stub.is-torn {
            transform: translate3d(42px, 30px, 0) rotate(11deg);
            opacity: 0.25;
            filter: blur(1px);
        }
        .flight-teleport-curtain {
            position: fixed;
            inset: 0;
            z-index: 99998;
            background: radial-gradient(circle at 50% 45%, #2D1F4F 0%, #140E24 72%, #0B0714 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            color: #FFFFFF;
            pointer-events: none;
            clip-path: circle(0% at 50% 50%);
            transition: clip-path 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .flight-teleport-curtain.is-active {
            pointer-events: all;
            clip-path: circle(150% at 50% 50%);
        }
        .teleport-eyebrow {
            font-family: 'DM Sans', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #C4B5FD;
        }
        .teleport-dest {
            font-family: 'Syne', sans-serif;
            font-size: clamp(28px, 4.5vw, 52px);
            font-weight: 800;
            letter-spacing: -1.5px;
            background: linear-gradient(120deg, #FFFFFF 0%, #E9D5FF 50%, #FBCFE8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .teleport-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.65);
        }

        /* Unified Clean Editorial Eyebrows (Matching "GET IN TOUCH" — No Pills, No Glowing Dots) */
        .hangar-eyebrow,
        .fan-eyebrow,
        .workflow-eyebrow {
            display: inline-block !important;
            background: none !important;
            border: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            font-family: 'DM Sans', sans-serif !important;
            font-size: 12px !important;
            font-weight: 700 !important;
            letter-spacing: 3px !important;
            text-transform: uppercase !important;
            color: #9B7FE8 !important;
            margin-bottom: 14px !important;
        }
        .hangar-eyebrow-dot,
        .fan-eyebrow-dot {
            display: none !important;
        }

        .fan-section { padding: 80px 24px 70px; }
            .fan-stage-wrapper { height: 420px; }
            .fan-stage { width: 230px; height: 350px; }
            .fan-controls { padding: 4px 8px; gap: 8px; }
            .fan-drag-hint { display: none; }
        }

        /* ─────────────────────────────────────────
           ABOUT SECTION
        ───────────────────────────────────────── */
        .about-section {
            padding: 100px 48px;
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 80px;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .about-bg-text {
            position: absolute;
            font-family: 'Syne', sans-serif;
            font-size: 220px;
            font-weight: 800;
            color: rgba(167, 139, 239, 0.04);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            white-space: nowrap;
            pointer-events: none;
            letter-spacing: -10px;
            user-select: none;
        }

        .about-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--dark);
            color: white;
            padding: 8px 20px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 28px;
        }

        .about-h {
            font-family: 'Syne', sans-serif;
            font-size: clamp(36px, 4vw, 56px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1;
            color: var(--dark);
            margin-bottom: 24px;
        }
        .about-h em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
        }

        .about-body {
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            line-height: 1.8;
            color: var(--mid);
            margin-bottom: 36px;
            letter-spacing: -0.1px;
        }

        .stats-trio {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .sstat {
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(167, 139, 239, 0.15);
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            text-align: center;
        }
        .snum {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
        }
        .slbl { font-size: 12px; color: var(--soft); margin-top: 4px; font-weight: 500; }

        /* skill columns */
        .skill-col {
            margin-bottom: 24px;
            position: relative;
            padding-left: 18px;
        }
        .skill-col::before {
            content: '';
            position: absolute;
            left: 0; top: 3px; bottom: 3px;
            width: 3px;
            border-radius: 4px;
        }
        .sc1::before { background: linear-gradient(#C6DEFF, #DDD0FF); }
        .sc2::before { background: linear-gradient(#DDD0FF, #FFD6EC); }
        .sc3::before { background: linear-gradient(#FFD6EC, #FFE3C8); }
        .sc4::before { background: linear-gradient(#FFE3C8, #C6DEFF); }
        .sc5::before { background: linear-gradient(#C6DEFF, #FFD6EC); }

        .skill-cat {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--soft);
            margin-bottom: 8px;
        }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 6px; }
        .stag {
            font-size: 12px;
            font-weight: 600;
            padding: 5px 14px;
            border-radius: 100px;
            border: 1px solid rgba(167, 139, 239, 0.2);
            background: rgba(255, 255, 255, 0.8);
            color: var(--mid);
            transition: background 0.2s, color 0.2s, border-color 0.2s;
            cursor: none;
        }
        .stag:hover {
            background: var(--dark);
            color: white;
            border-color: transparent;
        }

        /* ─────────────────────────────────────────
           CONTACT SECTION
        ───────────────────────────────────────── */
        .contact-section {
            padding: 80px 48px 100px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .contact-bg-glow {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 70% at 50% 50%,
                    rgba(221,208,255,0.3),
                    rgba(255,214,236,0.2),
                    transparent 70%);
            pointer-events: none;
        }
        .contact-inner {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
        }
        .contact-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #A78BEF;
            margin-bottom: 20px;
        }
        .contact-h {
            font-family: 'Syne', sans-serif;
            font-size: clamp(40px, 6vw, 72px);
            font-weight: 800;
            letter-spacing: -3px;
            line-height: 0.95;
            color: var(--dark);
            margin-bottom: 20px;
        }
        .contact-h span {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            background: linear-gradient(90deg, #9B7FE8, #EE9BC3, #FFA870);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradShift 5s ease infinite;
        }
        .contact-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            color: #6A5F88;
            line-height: 1.7;
            margin-bottom: 40px;
            letter-spacing: -0.1px;
        }
        .contact-links { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .clink {
            font-size: 14px;
            font-weight: 600;
            padding: 13px 28px;
            border-radius: 100px;
            cursor: none;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
            font-family: 'DM Sans', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .clink-main {
            background: var(--dark);
            color: white;
            border: none;
        }
        .clink-main:hover { background: #2C2244; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,21,40,0.2); }
        .clink-soft {
            background: rgba(255, 255, 255, 0.8);
            color: var(--mid);
            border: 1px solid rgba(167, 139, 239, 0.25);
            backdrop-filter: blur(8px);
        }
        .clink-soft:hover { background: white; transform: translateY(-2px); }

        /* ─────────────────────────────────────────
           FOOTER
        ───────────────────────────────────────── */
        /* Legacy footer rule removed so components.landing.footer (.studio-footer) stacks cleanly */
        .footer-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: -0.5px;
            color: var(--dark);
        }
        .footer-links { display: flex; gap: 24px; }
        .footer-links a {
            font-size: 13px;
            color: var(--soft);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--dark); }

        /* ─────────────────────────────────────────
           RESPONSIVE
        ───────────────────────────────────────── */
        @media (max-width: 1024px) {
            .works-bento {
                grid-template-columns: 1fr 1fr;
                grid-template-rows: auto;
                height: auto;
            }
            .wcard-span { grid-column: 1 / -1; grid-row: auto; min-height: 300px; }
        }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; padding: 80px 24px 40px; }
            .hero-right { display: none; }
            .works-section, .contact-section { padding: 60px 24px; }
            .about-section { grid-template-columns: 1fr; padding: 60px 24px; gap: 48px; }
        }

        @media (max-width: 600px) {
            .works-bento { grid-template-columns: 1fr; }
            .wcard-span  { min-height: 260px; }
            .stats-trio  { grid-template-columns: repeat(3, 1fr); }
            .contact-h   { letter-spacing: -2px; }
        }
    
        /* GPU Compositing layer promotion for silky-smooth 60fps scrolling */
        .bg-blob, .hangar-bg-glow, .fan-bg-glow, .contact-bg-glow, .contact-aurora, .hero-speck, .works-blueprint-grid {
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

    
        /* ════════════════════════════════════════════════════════════
           IMMACULATELY TIDY & BALANCED HERO SECTION (COMPLETE STYLES)
           Clean Editorial Typography, Blueprint Grid & 10 Tactile Objects
        ════════════════════════════════════════════════════════════ */
        .hero {
            min-height: 100vh;
            padding: 110px 32px 72px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 18% 22%, rgba(198, 222, 255, 0.75) 0%, transparent 48%),
                radial-gradient(circle at 82% 18%, rgba(255, 214, 236, 0.7) 0%, transparent 45%),
                radial-gradient(circle at 50% 55%, rgba(221, 208, 255, 0.65) 0%, transparent 52%),
                radial-gradient(circle at 85% 82%, rgba(255, 227, 200, 0.65) 0%, transparent 46%),
                radial-gradient(circle at 15% 80%, rgba(198, 222, 255, 0.6) 0%, transparent 48%),
                #FEFCFF;
            background-size: 140% 140%;
            animation: heroMeshBreathe 18s ease-in-out infinite alternate;
        }

        /* Subtle Editorial Paper / Film Grain over Pastel Mesh (Warm Print Feel) */
        .hero-paper-grain {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 2;
            opacity: 0.045;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            mix-blend-mode: multiply;
        }

        /* Editorial Polaroid Print Cards for Real Works in Hero */
        .hero-polaroid {
            background: #FFFFFF;
            padding: 9px 9px 26px;
            border-radius: 6px;
            box-shadow:
                0 2px 6px rgba(26, 21, 40, 0.06),
                0 16px 36px rgba(26, 21, 40, 0.13);
            border: 1px solid rgba(26, 21, 40, 0.06);
            position: relative;
            width: 158px;
        }
        .hero-polaroid-tape {
            position: absolute;
            top: -9px;
            left: 50%;
            transform: translateX(-50%) rotate(-2deg);
            width: 48px;
            height: 15px;
            background: rgba(221, 208, 255, 0.72);
            backdrop-filter: blur(2px);
            border-radius: 1px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        .hero-polaroid-tape.tape-pink  { background: rgba(255, 214, 236, 0.78); transform: translateX(-50%) rotate(3deg); }
        .hero-polaroid-tape.tape-peach { background: rgba(255, 227, 200, 0.82); transform: translateX(-50%) rotate(-3deg); }
        .hero-polaroid-tape.tape-blue  { background: rgba(198, 222, 255, 0.78); transform: translateX(-50%) rotate(2deg); }
        .hero-polaroid-img-wrap {
            width: 100%;
            aspect-ratio: 4 / 5;
            overflow: hidden;
            border-radius: 3px;
            background: #F4F1FA;
        }
        .hero-polaroid-img-wrap.is-wide {
            aspect-ratio: 16 / 10;
        }
        .hero-polaroid-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hero-polaroid-caption {
            margin-top: 9px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-family: 'DM Sans', sans-serif;
            font-size: 9.5px;
            font-weight: 600;
            color: #4A4060;
            white-space: nowrap;
            overflow: hidden;
        }
        .hero-polaroid-title {
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .hero-polaroid-year {
            font-size: 8.5px;
            color: #8A7FA8;
            flex-shrink: 0;
        }

        /* Clean Balanced 6-Print Perimeter Positions (Zero Collision) */
        .pol-pos-1 { top: 13%; left: 5%;   width: 158px; }
        .pol-pos-2 { top: 44%; left: 3.5%; width: 164px; }
        .pol-pos-3 { bottom: 7%; left: 11%; width: 156px; }
        .pol-pos-4 { top: 13%; right: 5%;  width: 160px; }
        .pol-pos-5 { top: 44%; right: 3.5%; width: 164px; }
        .pol-pos-6 { bottom: 7%; right: 11%; width: 156px; }

        @media (max-width: 1280px), (max-height: 760px) {
            .pol-pos-1 { top: 12%; left: 2.5%; }
            .pol-pos-2 { top: 43%; left: 2%; }
            .pol-pos-3 { bottom: 5%; left: 7%; }
            .pol-pos-4 { top: 12%; right: 2.5%; }
            .pol-pos-5 { top: 43%; right: 2%; }
            .pol-pos-6 { bottom: 5%; right: 7%; }
        }
        @media (max-width: 960px) {
            .pol-pos-2, .pol-pos-5 { display: none !important; }
        }
        @media (max-width: 640px) {
            .pol-pos-3, .pol-pos-6 { display: none !important; }
        }

        /* Studio Cutting Mat Blueprint Background Grid */
        .hero-cutting-mat-grid {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            background-image:
                radial-gradient(circle at center, rgba(167, 139, 239, 0.16) 1px, transparent 1px),
                linear-gradient(to right, rgba(167, 139, 239, 0.055) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(167, 139, 239, 0.055) 1px, transparent 1px);
            background-size: 36px 36px, 72px 72px, 72px 72px;
            opacity: 0.75;
            mask-image: radial-gradient(ellipse at 50% 50%, black 42%, transparent 82%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 50%, black 42%, transparent 82%);
        }

        /* Cutting Mat Corner Registration Marks */
        .mat-crosshair {
            position: absolute;
            font-family: 'DM Sans', monospace;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: rgba(124, 58, 237, 0.28);
            pointer-events: none;
            user-select: none;
            z-index: 2;
        }
        .mat-ch-1 { top: 82px; left: 28px; }
        .mat-ch-2 { top: 82px; right: 28px; }
        .mat-ch-3 { bottom: 24px; left: 28px; }
        .mat-ch-4 { bottom: 24px; right: 28px; }

        /* Center Content Box: Protected Safe Zone, Strictly Centered */
        .hero-center-content {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 540px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            margin: 0 auto;
            pointer-events: auto;
        }

        /* Clean High-Fashion 4-Line Centered Typography */
        .hero-clean-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(44px, 5.4vw, 76px);
            font-weight: 800;
            line-height: 0.96;
            letter-spacing: -2.8px;
            color: var(--dark);
            width: 100%;
            margin: 0 auto 12px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .title-line-1 {
            display: block;
            width: 100%;
            text-align: center;
            color: #1A1528;
            letter-spacing: -2.8px;
        }

        .title-line-2 {
            display: inline-block;
            position: relative;
            margin: 2px 0 6px;
            text-align: center;
        }

        .hero-clean-title .line-italic {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            font-size: 1.12em;
            background: linear-gradient(100deg, #8B5CF6 0%, #EC4899 50%, #F97316 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            display: inline-block;
            padding: 0 8px;
            animation: gradShift 6s ease infinite;
        }

        .marker-stroke-svg {
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100%;
            height: 15px;
            pointer-events: none;
            overflow: visible;
            z-index: -1;
        }
        .marker-path {
            stroke: rgba(254, 215, 170, 0.8);
            stroke-width: 11px;
            stroke-linecap: round;
            fill: none;
            stroke-dasharray: 300;
            stroke-dashoffset: 300;
            animation: markerDraw 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
            filter: drop-shadow(0 2px 4px rgba(251, 146, 60, 0.2));
        }
        @keyframes markerDraw {
            to { stroke-dashoffset: 0; }
        }

        .title-line-3 {
            display: block;
            width: 100%;
            text-align: center;
            letter-spacing: -2.5px;
            margin-top: 2px;
        }

        .line-outline-text {
            -webkit-text-stroke: 2px var(--dark);
            color: transparent;
            font-weight: 800;
            white-space: nowrap;
        }

        .title-line-4 {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 1.08em;
            margin-top: 2px;
        }

        /* Seamless Inline Word Morpher (Own Centered Line — Zero Layout Shift) */
        .word-morph-inline {
            display: inline-block;
            background: linear-gradient(135deg, #7C3AED 0%, #EC4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            transition: opacity 0.28s ease, transform 0.32s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            border-bottom: 2.5px dashed rgba(167, 139, 239, 0.45);
            padding-bottom: 2px;
            white-space: nowrap;
        }
        .word-morph-inline:hover {
            transform: scale(1.05);
            border-bottom-color: #7C3AED;
        }

        .hero-center-content .hero-desc {
            font-family: 'DM Sans', sans-serif;
            font-size: 15.5px;
            line-height: 1.7;
            color: var(--mid);
            max-width: 460px;
            margin: 18px auto 30px;
            text-align: center;
        }

        .hero-center-content .hero-ctas {
            display: flex;
            gap: 14px;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        /* ── COLLAGE CANVAS (OUTER PERIMETER - ZERO COLLISION) ── */
        .hero-collage-wrap {
            position: absolute;
            inset: 0;
            z-index: 5;
            pointer-events: none;
            overflow: visible;
        }

        .collage-obj {
            position: absolute;
            pointer-events: auto;
            cursor: grab;
            user-select: none;
            -webkit-user-select: none;
            will-change: transform, opacity;
            transform-style: preserve-3d;
            transform-origin: center center;
            transform: translate3d(var(--scroll-tx, 0px), var(--scroll-ty, 0px), 0) rotate(calc(var(--base-rot, 0deg) + var(--scroll-rot, 0deg)));
            opacity: var(--scroll-opacity, 1);
            transition: box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1), filter 0.35s ease;
        }

        .collage-inner {
            position: relative;
            transform-style: preserve-3d;
            animation: collageSlideIn 1.15s cubic-bezier(0.16, 1, 0.3, 1) var(--delay, 0.2s) both;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), filter 0.35s ease;
        }

        @keyframes collageSlideIn {
            0% {
                opacity: 0;
                transform: translate3d(var(--enter-x, 0px), var(--enter-y, 0px), 0) rotate(var(--enter-rot, 0deg)) scale(0.82);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) rotate(0deg) scale(1);
            }
        }

        .collage-obj:hover .collage-inner {
            transform: scale(1.07) translateY(-6px);
            filter: drop-shadow(0 20px 38px rgba(88, 51, 176, 0.22));
        }

        /* Tooltip Badge: Strictly Hidden Until Hover */
        .collage-badge {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%) translateY(6px);
            padding: 5px 12px;
            border-radius: 100px;
            background: rgba(26, 21, 40, 0.94);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #FFFFFF;
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0 !important;
            visibility: hidden;
            transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
            z-index: 50;
        }
        .collage-obj:hover .collage-badge {
            opacity: 1 !important;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        /* ── OBJECT 1: YELLOW POST-IT NOTE WITH VECTOR TWINE BOW ── */
        .obj-sticky-note {
            top: 13%;
            left: 5%;
            width: 156px;
        }
        .sticky-twine-svg {
            position: absolute;
            top: -42px;
            left: 50%;
            transform: translateX(-50%);
            width: 52px;
            height: 44px;
            overflow: visible;
            pointer-events: none;
            filter: drop-shadow(0 3px 5px rgba(220, 38, 38, 0.3));
        }
        .sticky-paper {
            background: linear-gradient(145deg, #FEFCE8 0%, #FEF08A 100%);
            padding: 14px 14px 14px;
            border-radius: 6px;
            box-shadow:
                0 2px 4px rgba(0, 0, 0, 0.04),
                0 8px 16px rgba(180, 140, 30, 0.12),
                0 18px 32px -6px rgba(160, 120, 20, 0.18);
            border: 1px solid rgba(250, 204, 21, 0.45);
            position: relative;
            transform-origin: top center;
        }
        .sticky-washi-tape {
            position: absolute;
            top: -7px;
            right: 16px;
            width: 46px;
            height: 14px;
            background: repeating-linear-gradient(45deg, rgba(244, 114, 182, 0.65), rgba(244, 114, 182, 0.65) 4px, rgba(251, 207, 232, 0.65) 4px, rgba(251, 207, 232, 0.65) 8px);
            transform: rotate(3deg);
            border-radius: 1px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .sticky-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 1px dashed rgba(202, 138, 4, 0.3);
        }
        .sticky-head {
            font-family: 'DM Sans', sans-serif;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1.4px;
            color: #854D0E;
            text-transform: uppercase;
        }
        .sticky-pin-icon { font-size: 9px; color: #CA8A04; }
        .sticky-body {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-size: 16.5px;
            line-height: 1.15;
            color: #1C1917;
            margin-bottom: 8px;
        }
        .sticky-footer {
            font-family: 'DM Sans', monospace;
            font-size: 7.5px;
            font-weight: 700;
            letter-spacing: 0.6px;
            color: #A16207;
            display: flex;
            justify-content: space-between;
        }

        /* ── OBJECT 2: ARCUATE BEADED LETTER CHARM NECKLACE ── */
        .obj-beads {
            top: 34%;
            left: 3.5%;
            width: 190px;
        }
        .beads-arc-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2px;
            padding: 6px 8px;
            position: relative;
        }
        .bead-item {
            width: 21px;
            height: 21px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 32%, #FFFFFF 0%, #F5F3FF 50%, #DDD6FE 90%, #A78BFA 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 800;
            color: #2D2545;
            box-shadow:
                0 2px 4px rgba(0, 0, 0, 0.1),
                0 6px 12px rgba(45, 37, 69, 0.16),
                inset 0 1px 2px rgba(255, 255, 255, 0.95);
            border: 0.5px solid rgba(255, 255, 255, 0.85);
            position: relative;
            transition: transform 0.25s ease;
        }
        .bead-item:hover { transform: scale(1.22) translateY(-4px); z-index: 5; }
        .bead-star-item {
            background: radial-gradient(circle at 35% 32%, #FBCFE8 0%, #F472B6 70%, #DB2777 100%);
            color: #FFFFFF;
            font-size: 8.5px;
        }
        .bead-code-item {
            background: radial-gradient(circle at 35% 32%, #E0E7FF 0%, #818CF8 70%, #4F46E5 100%);
            color: #FFFFFF;
            font-size: 8.5px;
        }

        /* ── OBJECT 3: VINTAGE PINK STICKER-BOMBED DIGICAM ── */
        .obj-digicam {
            top: 47%;
            left: 4.5%;
            width: 158px;
        }
        .cam-body {
            background: linear-gradient(145deg, #FDF2F8 0%, #F472B6 45%, #DB2777 100%);
            border-radius: 18px;
            padding: 11px 13px 12px;
            border: 2px solid rgba(255, 255, 255, 0.9);
            box-shadow:
                0 4px 6px -1px rgba(0, 0, 0, 0.06),
                0 14px 28px rgba(219, 39, 119, 0.26),
                0 24px 42px -8px rgba(157, 23, 77, 0.22),
                inset 0 2px 4px rgba(255, 255, 255, 0.7);
            position: relative;
        }
        .cam-top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 7px;
            padding: 0 2px;
        }
        .cam-viewfinder-glass {
            width: 15px;
            height: 10px;
            background: #0F172A;
            border-radius: 3px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.9);
        }
        .cam-flash-bulb {
            width: 28px;
            height: 11px;
            border-radius: 4px;
            background: linear-gradient(90deg, #FEF08A, #FFFFFF, #FEF08A);
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 0 10px rgba(254, 240, 138, 0.7);
        }
        .cam-shutter-pill {
            position: absolute;
            top: -5px;
            right: 24px;
            width: 22px;
            height: 6px;
            border-radius: 4px 4px 0 0;
            background: linear-gradient(180deg, #FFFFFF, #CBD5E1);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }
        .cam-lens-ring-outer {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: conic-gradient(from 45deg, #E2E8F0, #94A3B8, #F8FAFC, #64748B, #E2E8F0);
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25), inset 0 1px 3px rgba(255, 255, 255, 0.9);
            border: 2px solid #FFFFFF;
        }
        .cam-lens-aperture {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #0284C7 0%, #0F172A 65%, #020617 100%);
            border: 3px solid #1E293B;
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 6px 14px rgba(0, 0, 0, 0.9);
        }
        .cam-lens-reflection {
            position: absolute;
            top: 6px;
            left: 8px;
            width: 18px;
            height: 9px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.65);
            transform: rotate(-35deg);
        }
        .cam-sticker-smiley {
            position: absolute;
            bottom: 7px;
            left: 9px;
            font-size: 12px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }
        .cam-sticker-star {
            position: absolute;
            top: 25px;
            right: 8px;
            font-size: 13px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }
        .cam-brand-label {
            font-family: 'DM Sans', sans-serif;
            font-size: 7px;
            font-weight: 800;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.95);
            text-align: center;
            margin-top: 5px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        }

        /* ── OBJECT 4: ARTISAN SCULPTED CERAMIC PALETTE DISH ── */
        .obj-ceramic-dish {
            bottom: 12%;
            left: 4%;
            width: 152px;
        }
        .dish-sculpture {
            background: radial-gradient(circle at 45% 42%, #FFFFFF 0%, #FAF6EE 68%, #EDE5D8 100%);
            border-radius: 46% 54% 58% 42% / 44% 46% 54% 56%;
            padding: 18px 16px 16px;
            border: 2px solid rgba(255, 255, 255, 0.95);
            box-shadow:
                0 3px 6px rgba(0, 0, 0, 0.04),
                0 12px 24px rgba(120, 100, 80, 0.14),
                0 22px 40px -6px rgba(90, 70, 50, 0.16),
                inset 0 2px 6px rgba(0, 0, 0, 0.03);
            position: relative;
        }
        .dish-paints {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .paint-dab {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            position: relative;
            box-shadow:
                0 4px 8px rgba(0, 0, 0, 0.2),
                inset 0 2px 4px rgba(255, 255, 255, 0.8),
                inset 0 -2px 4px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease;
        }
        .paint-dab:hover { transform: scale(1.15); }
        .paint-dab::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 5px;
            width: 7px;
            height: 4px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.85);
            transform: rotate(-30deg);
        }
        .paint-lavender { background: radial-gradient(circle at 35% 35%, #C4B5FD, #8B5CF6); }
        .paint-peach    { background: radial-gradient(circle at 35% 35%, #FED7AA, #FB923C); }
        .paint-mint     { background: radial-gradient(circle at 35% 35%, #A7F3D0, #10B981); }
        .dish-gold-clip {
            position: absolute;
            bottom: 6px;
            right: 16px;
            font-size: 14px;
            transform: rotate(38deg);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.18));
        }

        /* ── OBJECT 5: VINTAGE TRAVELCARD & PERFORATED CINEMA STUB ── */
        .obj-tickets {
            bottom: 4.5%;
            left: 19%;
            width: 158px;
        }
        .ticket-transit {
            background: #FFFDF8;
            border-radius: 10px;
            border: 1.5px solid #E2D9CC;
            box-shadow:
                0 3px 6px rgba(0, 0, 0, 0.05),
                0 14px 28px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }
        .transit-header-strip {
            height: 18px;
            background: linear-gradient(90deg, #EA580C, #F97316);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 7.5px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #FFFFFF;
        }
        .transit-card-body { padding: 8px 10px 9px; }
        .transit-destination {
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 800;
            color: #1E293B;
            margin-bottom: 2px;
        }
        .transit-meta-row {
            font-family: 'DM Sans', monospace;
            font-size: 7.5px;
            color: #64748B;
            display: flex;
            justify-content: space-between;
            margin-top: 3px;
        }
        .ticket-cinema-stub {
            position: absolute;
            top: 24px;
            left: 24px;
            width: 128px;
            background: #FDF2F8;
            border: 1.5px dashed #F472B6;
            border-radius: 8px;
            padding: 7px 10px;
            box-shadow: 0 8px 20px rgba(244, 114, 182, 0.22);
            z-index: 1;
            transform: rotate(8deg);
            font-family: 'DM Sans', monospace;
            font-size: 8px;
            font-weight: 700;
            color: #BE185D;
            display: flex;
            justify-content: space-between;
        }

        /* ── OBJECT 6: OPEN LAVENDER ENVELOPE WITH DOT-GRID UX CARD ── */
        .obj-envelope {
            top: 13%;
            right: 5%;
            width: 158px;
        }
        .envelope-shell {
            background: linear-gradient(145deg, #F5F3FF 0%, #E9D5FF 100%);
            border-radius: 14px;
            padding: 11px;
            box-shadow:
                0 3px 6px rgba(0, 0, 0, 0.04),
                0 14px 32px rgba(167, 139, 239, 0.22),
                0 24px 42px -6px rgba(139, 92, 246, 0.16);
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            position: relative;
        }
        .envelope-card-peek {
            background: #FFFFFF;
            border-radius: 8px;
            padding: 10px 10px 12px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
            border: 1px solid #EDE9FE;
            transform: translateY(-18px);
            background-image: radial-gradient(#C4B5FD 0.8px, transparent 0.8px);
            background-size: 8px 8px;
        }
        .peek-wireframe-bar {
            width: 48%;
            height: 5px;
            background: #7C3AED;
            border-radius: 3px;
            margin-bottom: 6px;
        }
        .peek-wireframe-grid { display: flex; gap: 5px; }
        .peek-box {
            flex: 1;
            height: 20px;
            background: rgba(243, 232, 255, 0.85);
            border-radius: 4px;
            border: 1px dashed #C4B5FD;
        }
        .envelope-seal-gold {
            position: absolute;
            bottom: 7px;
            right: 10px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 32%, #FBBF24, #D97706, #92400E);
            box-shadow: 0 3px 8px rgba(180, 83, 9, 0.4), inset 0 1px 2px rgba(255, 255, 255, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 10px;
            font-weight: 800;
        }

        /* ── OBJECT 7: FIGMA COMPONENT CANVAS PILL ── */
        .obj-figma-badge {
            top: 32%;
            right: 3.5%;
            width: 168px;
        }
        .figma-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 14px;
            padding: 12px 13px;
            border: 1.5px solid rgba(167, 139, 239, 0.38);
            box-shadow:
                0 3px 6px rgba(0, 0, 0, 0.04),
                0 14px 32px rgba(88, 51, 176, 0.14);
            position: relative;
        }
        .figma-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        .figma-symbol {
            font-family: 'DM Sans', sans-serif;
            font-size: 9.5px;
            font-weight: 800;
            color: #7C3AED;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .figma-toggle-switch {
            width: 24px;
            height: 13px;
            border-radius: 100px;
            background: #10B981;
            position: relative;
            cursor: pointer;
            transition: background 0.25s ease;
        }
        .figma-toggle-switch::after {
            content: '';
            position: absolute;
            top: 1.5px;
            right: 2px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
        }
        .figma-badge-tag {
            display: inline-block;
            font-family: 'DM Sans', monospace;
            font-size: 8px;
            font-weight: 700;
            background: #F3E8FF;
            color: #6D28D9;
            padding: 3px 7px;
            border-radius: 6px;
        }
        .figma-cursor-wrap {
            position: absolute;
            bottom: -16px;
            right: -6px;
            display: flex;
            align-items: center;
            gap: 4px;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.22));
            z-index: 10;
        }
        .figma-pointer-svg {
            width: 16px;
            height: 16px;
            fill: #7C3AED;
            flex-shrink: 0;
        }
        .figma-cursor-label {
            background: #7C3AED;
            color: #FFFFFF;
            font-family: 'DM Sans', sans-serif;
            font-size: 8.5px;
            font-weight: 700;
            padding: 3px 7px;
            border-radius: 4px;
            white-space: nowrap;
        }

        /* ── OBJECT 8: SMOKED GLASS CODE TERMINAL ── */
        .obj-terminal {
            top: 50%;
            right: 3.5%;
            width: 180px;
        }
        .term-card {
            background: rgba(18, 14, 30, 0.92);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 14px;
            padding: 11px 13px;
            border: 1px solid rgba(167, 139, 239, 0.3);
            box-shadow:
                0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 18px 40px rgba(10, 6, 20, 0.38);
        }
        .term-header {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .term-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }
        .tdot-r { background: #FF5F56; }
        .tdot-y { background: #FFBD2E; }
        .tdot-g { background: #27C93F; }
        .term-file {
            font-family: 'DM Sans', monospace;
            font-size: 8px;
            color: rgba(255, 255, 255, 0.5);
            margin-left: auto;
        }
        .term-code {
            font-family: 'Fira Code', 'DM Mono', monospace;
            font-size: 9px;
            line-height: 1.5;
            color: #E2E8F0;
        }
        .c-kw  { color: #C678DD; font-weight: 700; }
        .c-var { color: #61AFEF; }
        .c-str { color: #98C379; }
        .c-num { color: #D19A66; }

        /* ── OBJECT 9: VINYL RECORD & ILLUSTRATED STREET SLEEVE ── */
        .obj-vinyl {
            bottom: 12%;
            right: 4%;
            width: 162px;
        }
        .vinyl-wrap {
            position: relative;
            width: 162px;
            height: 106px;
        }
        .vinyl-sleeve {
            position: absolute;
            left: 0;
            top: 0;
            width: 106px;
            height: 106px;
            border-radius: 11px;
            background: linear-gradient(135deg, #FCE7F3 0%, #C084FC 50%, #818CF8 100%);
            box-shadow:
                0 3px 6px rgba(0, 0, 0, 0.06),
                0 14px 32px rgba(192, 132, 252, 0.28);
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            padding: 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 2;
        }
        .sleeve-title {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.1;
            color: #1E1B4B;
        }
        .sleeve-meta {
            font-family: 'DM Sans', monospace;
            font-size: 7.5px;
            color: #3730A3;
            font-weight: 800;
            letter-spacing: 0.6px;
        }
        .vinyl-disc {
            position: absolute;
            right: 0;
            top: 5px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: radial-gradient(circle at 50% 50%, #2A2438 0%, #0D0A14 65%, #050408 100%);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.38);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.14);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .vinyl-grooves {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow:
                inset 0 0 0 6px rgba(255, 255, 255, 0.03),
                inset 0 0 0 13px rgba(255, 255, 255, 0.03),
                inset 0 0 0 20px rgba(255, 255, 255, 0.03);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .vinyl-center-label {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: radial-gradient(circle, #F43F5E, #9F1239);
            border: 3px solid #0D0A14;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 8px;
            font-weight: 800;
        }

        /* ── OBJECT 10: GLOSSY RUBY CHERRIES ── */
        .obj-cherries {
            bottom: 4.5%;
            right: 20%;
            width: 78px;
        }
        .cherries-svg-box {
            filter: drop-shadow(0 12px 24px rgba(225, 29, 72, 0.3));
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Responsive Safe Perimeter */
        @media (max-width: 1280px), (max-height: 760px) {
            .collage-obj { transform: scale(0.84) translate3d(var(--scroll-tx, 0px), var(--scroll-ty, 0px), 0) rotate(calc(var(--base-rot, 0deg) + var(--scroll-rot, 0deg))); }
            .obj-sticky-note { left: 2.5%; top: 12%; }
            .obj-beads       { left: 1.5%; top: 33%; }
            .obj-digicam     { left: 2.5%; top: 47%; }
            .obj-ceramic-dish{ left: 2%;   bottom: 11%; }
            .obj-tickets     { left: 16%;  bottom: 3%; }
            .obj-envelope    { right: 2.5%; top: 12%; }
            .obj-figma-badge { right: 2%;   top: 32%; }
            .obj-terminal    { right: 2%;   top: 50%; }
            .obj-vinyl       { right: 2%;   bottom: 11%; }
            .obj-cherries    { right: 17%;  bottom: 3%; }
        }

        @media (max-width: 960px) {
            .collage-obj { transform: scale(0.68) translate3d(var(--scroll-tx, 0px), var(--scroll-ty, 0px), 0) rotate(calc(var(--base-rot, 0deg) + var(--scroll-rot, 0deg))); }
            .obj-beads, .obj-figma-badge, .obj-tickets, .obj-vinyl { display: none !important; }
        }

        @media (max-width: 640px) {
            .hero { padding: 90px 20px 60px; }
            .title-line-3 { flex-wrap: wrap; white-space: normal; }
            .hero-collage-wrap { pointer-events: none; }
            .collage-obj { transform: scale(0.55) translate3d(var(--scroll-tx, 0px), var(--scroll-ty, 0px), 0) rotate(calc(var(--base-rot, 0deg) + var(--scroll-rot, 0deg))); opacity: 0.65; }
            .obj-sticky-note { top: 6%; left: -10px; }
            .obj-digicam     { top: auto; bottom: 6%; left: -10px; }
            .obj-envelope    { top: 6%; right: -10px; }
            .obj-terminal    { bottom: 6%; right: -10px; }
            .obj-ceramic-dish, .obj-cherries { display: none !important; }
        }

        /* ── CAMERA FLASH OVERLAY EFFECT ── */
        .camera-flash-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at center, rgba(255,255,255,0.96) 0%, rgba(255,240,250,0.7) 60%, rgba(255,255,255,0.4) 100%);
            pointer-events: none;
            z-index: 99999;
            opacity: 0;
            transition: opacity 0.35s ease-out;
        }
        .camera-flash-overlay.is-flashing {
            opacity: 1;
            transition: none;
        }

        /* ── DRAGGABLE DESK PHYSICS STATES ── */
        .collage-obj.is-dragging {
            z-index: 100 !important;
            cursor: grabbing !important;
            transition: none !important;
        }
        .collage-obj.is-dragging .collage-inner {
            transform: scale(1.14) translateY(-12px) !important;
            filter: drop-shadow(0 35px 65px rgba(26, 21, 40, 0.38)) !important;
        }

        /* Vinyl Spin State on Click */
        .vinyl-disc.is-playing {
            animation: spinVinyl 2.8s linear infinite !important;
        }
        @keyframes spinVinyl {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        /* Digicam Shutter Action */
        .cam-body.is-snapping {
            animation: camSnap 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes camSnap {
            0%   { transform: scale(1); }
            40%  { transform: scale(1.18) rotate(4deg); }
            100% { transform: scale(1); }
        }

        /* Sticky Note Peel Action */
        .sticky-paper.is-peeling {
            animation: notePeel 0.45s ease-in-out;
        }
        @keyframes notePeel {
            0%   { transform: rotate(0deg); }
            50%  { transform: rotate(-8deg) scale(1.08); }
            100% { transform: rotate(0deg); }
        }

        @keyframes pulseSlow {
            0%, 100% { transform: scale(1); opacity: 1; }
            50%      { transform: scale(1.4); opacity: 0.7; }
        }

    </style>
</head>
<body>

    {{-- ══════════════════════════════════════════
         EXACT PIXEL-IDENTICAL KAP. PER-CHARACTER SPLASH SCREEN
    ══════════════════════════════════════════ --}}
    <div class="splash-screen" id="splashScreen" aria-label="Loading Kap Studio">
    <script>try{var _ne=performance.getEntriesByType&&performance.getEntriesByType('navigation')[0];window.__kapSplashActive=!(_ne&&_ne.type==='back_forward');}catch(e){window.__kapSplashActive=true;}</script>
        <div class="kap-bg-wash" aria-hidden="true"></div>
        <div class="kap-paper-grain" aria-hidden="true"></div>
        <div class="kap-wave-wrap" aria-hidden="true">
            <div class="kap-light-wave-1"></div>
            <div class="kap-light-wave-2"></div>
        </div>
        <div class="splash-figma-stage" id="splashLogoStage">
            @php
                $kapPartUri = function (string $file): string {
                    $p = public_path('images/' . $file);
                    return file_exists($p)
                        ? 'data:image/png;base64,' . base64_encode(file_get_contents($p))
                        : asset('images/' . $file);
                };
                $kapFullMaskUri = $kapPartUri('kap-logo.png');
                $kapDotMaskUri  = $kapPartUri('kap-part-dot.png');
            @endphp
            <div class="kap-logo-shadow-wrap">
                <div class="kap-exact-stage" role="img" aria-label="Kap.">
                    <div class="kap-ink-group">
                        <img src="{{ $kapPartUri('kap-part-k.png') }}"   width="745" height="641" alt="" class="kap-char-layer kap-char-k">
                        <img src="{{ $kapPartUri('kap-part-a.png') }}"   width="745" height="641" alt="" class="kap-char-layer kap-char-a">
                        <img src="{{ $kapPartUri('kap-part-p.png') }}"   width="745" height="641" alt="" class="kap-char-layer kap-char-p">
                        <div class="kap-char-dot" aria-hidden="true" style="-webkit-mask-image:url('{{ $kapDotMaskUri }}');mask-image:url('{{ $kapDotMaskUri }}');"></div>
                    </div>
                    <div class="kap-grad-overlay" aria-hidden="true" style="-webkit-mask-image:url('{{ $kapFullMaskUri }}');mask-image:url('{{ $kapFullMaskUri }}');"></div>
                </div>
            </div>
        </div>
        <div class="kap-hairline-track" aria-hidden="true"><div class="kap-hairline-fill" id="splashHairlineFill"></div></div>
    </div>
    <div class="splash-iris-ring" id="splashIrisRing" aria-hidden="true"></div>

    {{-- Custom cursor --}}
    <div class="cursor"      id="cur"  aria-hidden="true"></div>
    <div class="cursor-ring" id="ring" aria-hidden="true">
        <span class="cursor-label" id="curLabel">VIEW ↗</span>
    </div>

    {{-- ── NAVBAR COMPONENT ── --}}
    @include('components.landing.navbar')

    {{-- ══════════════════════════════════════════
         HERO
    ══════════════════════════════════════════ --}}
    <section class="hero" id="heroCollageStage" aria-label="Hero section">
        {{-- Subtle Editorial Paper Grain & Light Grid --}}
        <div class="hero-paper-grain" aria-hidden="true"></div>
        <div class="hero-cutting-mat-grid" aria-hidden="true"></div>

        <div class="blob blob1" aria-hidden="true"></div>
        <div class="blob blob2" aria-hidden="true"></div>
        <div class="blob blob3" aria-hidden="true"></div>
        <div class="blob blob4" aria-hidden="true"></div>

        {{-- Interactive Magnetic Swiss Dot / Plus Grid (60fps Canvas, Spring Physics) --}}
        <canvas id="heroMagneticGrid" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;z-index:1;pointer-events:none;"></canvas>
        <script>
        (function () {
            const canvas = document.getElementById('heroMagneticGrid');
            const hero   = document.getElementById('heroCollageStage');
            if (!canvas || !hero) return;

            const ctx = canvas.getContext('2d');
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            let width = 0, height = 0, dpr = 1;
            let points = [];
            let pointer = { x: -9999, y: -9999, active: false };
            let ripples = [];
            let isVisible = true;
            let rafId = null;
            let t = 0;

            function buildGrid() {
                const rect = hero.getBoundingClientRect();
                width  = Math.max(1, Math.floor(rect.width));
                height = Math.max(1, Math.floor(rect.height));
                dpr    = Math.min(window.devicePixelRatio || 1, 2);

                canvas.width  = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const spacing = width < 768 ? 38 : 44;
                const cols = Math.ceil(width / spacing) + 1;
                const rows = Math.ceil(height / spacing) + 1;
                const offsetX = (width - (cols - 1) * spacing) / 2;
                const offsetY = (height - (rows - 1) * spacing) / 2;

                points = [];
                for (let r = 0; r < rows; r++) {
                    for (let c = 0; c < cols; c++) {
                        const bx = offsetX + c * spacing;
                        const by = offsetY + r * spacing;
                        points.push({
                            bx, by,
                            x: bx, y: by,
                            vx: 0, vy: 0,
                            isPlus: (r % 4 === 1 && c % 4 === 1),
                        });
                    }
                }
            }

            hero.addEventListener('mousemove', function (e) {
                const rect = hero.getBoundingClientRect();
                pointer.x = e.clientX - rect.left;
                pointer.y = e.clientY - rect.top;
                pointer.active = true;
            }, { passive: true });

            hero.addEventListener('mouseleave', function () {
                pointer.active = false;
            }, { passive: true });

            hero.addEventListener('click', function (e) {
                if (e.target.closest('a, button, .hero-polaroid')) return;
                const rect = hero.getBoundingClientRect();
                ripples.push({
                    x: e.clientX - rect.left,
                    y: e.clientY - rect.top,
                    radius: 0,
                    maxRadius: 340,
                    strength: 16,
                });
            }, { passive: true });

            function drawFrame() {
                if (!isVisible) { rafId = null; return; }

                ctx.clearRect(0, 0, width, height);
                t += 0.012;

                // Advance click ripples
                for (let i = ripples.length - 1; i >= 0; i--) {
                    ripples[i].radius += 7.5;
                    ripples[i].strength *= 0.965;
                    if (ripples[i].radius > ripples[i].maxRadius || ripples[i].strength < 0.3) {
                        ripples.splice(i, 1);
                    }
                }

                const influenceRadius = 175;
                const influenceSq = influenceRadius * influenceRadius;
                const cx = width * 0.5;
                const cy = height * 0.48;

                for (let i = 0; i < points.length; i++) {
                    const p = points[i];

                    // Subtle living ambient tide wave
                    const waveX = reducedMotion ? 0 : Math.sin(p.by * 0.008 + t) * 2.2;
                    const waveY = reducedMotion ? 0 : Math.cos(p.bx * 0.008 + t * 0.85) * 2.2;

                    let targetX = p.bx + waveX;
                    let targetY = p.by + waveY;
                    let proximity = 0;

                    // Magnetic repulsion from cursor
                    if (pointer.active && !reducedMotion) {
                        const dx = p.bx - pointer.x;
                        const dy = p.by - pointer.y;
                        const distSq = dx * dx + dy * dy;
                        if (distSq < influenceSq && distSq > 0.01) {
                            const dist = Math.sqrt(distSq);
                            const norm = 1 - dist / influenceRadius;
                            const ease = norm * norm;
                            const push = ease * 26;
                            targetX += (dx / dist) * push;
                            targetY += (dy / dist) * push;
                            proximity = ease;
                        }
                    }

                    // Elastic click ripple
                    for (let r = 0; r < ripples.length; r++) {
                        const rp = ripples[r];
                        const dx = p.bx - rp.x;
                        const dy = p.by - rp.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        const band = Math.abs(dist - rp.radius);
                        if (band < 48 && dist > 1) {
                            const force = (1 - band / 48) * rp.strength;
                            targetX += (dx / dist) * force;
                            targetY += (dy / dist) * force;
                            proximity = Math.max(proximity, (1 - band / 48) * 0.65);
                        }
                    }

                    // Smooth spring-damper integration
                    p.vx += (targetX - p.x) * 0.12;
                    p.vy += (targetY - p.y) * 0.12;
                    p.vx *= 0.78;
                    p.vy *= 0.78;
                    p.x += p.vx;
                    p.y += p.vy;

                    // Soft edge fade + subtle clearing right behind center headline
                    const edgeX = Math.min(p.x / 90, (width - p.x) / 90, 1);
                    const edgeY = Math.min(p.y / 80, (height - p.y) / 80, 1);
                    const edgeFade = Math.max(0, Math.min(edgeX, edgeY));

                    const cdx = (p.x - cx) / 300;
                    const cdy = (p.y - cy) / 210;
                    const centerDist = Math.sqrt(cdx * cdx + cdy * cdy);
                    const centerFade = Math.min(1, 0.35 + centerDist * 0.65);

                    const alpha = Math.min(0.68, (0.15 + proximity * 0.48) * edgeFade * centerFade);
                    if (alpha < 0.02) continue;

                    // Blend ink -> vibrant lavender as cursor gets close
                    const rCol = Math.round(74  + (155 - 74)  * proximity);
                    const gCol = Math.round(64  + (127 - 64)  * proximity);
                    const bCol = Math.round(96  + (232 - 96)  * proximity);

                    if (p.isPlus) {
                        const arm = 3.2 + proximity * 2.2;
                        ctx.strokeStyle = `rgba(${rCol}, ${gCol}, ${bCol}, ${alpha * 1.15})`;
                        ctx.lineWidth = 1.1;
                        ctx.beginPath();
                        ctx.moveTo(p.x - arm, p.y);
                        ctx.lineTo(p.x + arm, p.y);
                        ctx.moveTo(p.x, p.y - arm);
                        ctx.lineTo(p.x, p.y + arm);
                        ctx.stroke();
                    } else {
                        const radius = 1.15 + proximity * 1.35;
                        ctx.fillStyle = `rgba(${rCol}, ${gCol}, ${bCol}, ${alpha})`;
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
                        ctx.fill();
                    }
                }

                if (!reducedMotion) {
                    rafId = requestAnimationFrame(drawFrame);
                }
            }

            buildGrid();
            drawFrame();

            let resizeTimer;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function () {
                    buildGrid();
                    if (reducedMotion) drawFrame();
                }, 140);
            }, { passive: true });

            if (typeof IntersectionObserver !== 'undefined') {
                new IntersectionObserver(function (entries) {
                    isVisible = entries[0].isIntersecting;
                    if (isVisible && !rafId && !reducedMotion) {
                        rafId = requestAnimationFrame(drawFrame);
                    }
                }, { threshold: 0.02 }).observe(hero);
            }
        })();
        </script>

        {{-- Full-Bleed Interactive 3D Isometric Design & Web Studio World --}}
        @include('components.landing.hero-3d-studio')

        {{-- Camera Flash Overlay Element --}}
        <div class="camera-flash-overlay" id="cameraFlashOverlay" aria-hidden="true"></div>

        {{-- Hero Copy now lives natively INSIDE the 3D Monitor Screen; hide legacy floating left copy --}}
        <style>
            .hero#heroCollageStage {
                height: 100svh;
                min-height: 660px;
                max-height: 1000px;
                padding: 0 !important;
                display: block !important;
                position: relative;
                overflow: hidden;
                border-bottom: 2px solid #1C1829;
            }
            .hero#heroCollageStage::after,
            .hero#heroCollageStage.is-studio-night::after {
                display: none !important;
            }
            /* ══════════════════════════════════════════════════════════════════
               HUMAN SWISS-EDITORIAL STUDIO SYSTEM (Calm, Minimal, Deliberate)
               Soft Light Blue #F4F8FE -> #E8F0FC · Ink #1C1829 · Cobalt #2E67C8 · Selective Yellow #FFE566
            ══════════════════════════════════════════════════════════════════ */
            body {
                background: #F4F8FE;
            }
            .editorial-index {
                font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1.4px;
                color: #64708C;
                text-transform: uppercase;
                margin-bottom: 12px;
                display: block;
            }

            /* Tactile Matte Studio Paper-Grain Overlay across all Soft Light-Blue Sections */
            .craft-section::after,
            .fan-section::after,
            .about-section::after,
            .workflow-section::after {
                content: '';
                position: absolute;
                inset: 0;
                z-index: 0;
                pointer-events: none;
                opacity: 0.28;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.58'/%3E%3C/svg%3E");
                mix-blend-mode: multiply;
            }
            .fan-section > *,
            .workflow-section > * {
                position: relative;
                z-index: 1;
            }
            .about-left,
            .about-right {
                position: relative;
                z-index: 1;
            }

            /* 1. Selected Works / Feed — Left-Aligned Editorial Header, Clean Print Cards */
            .fan-section {
                position: relative;
                background-color: #EBF2FC !important;
                background-image:
                    radial-gradient(rgba(46, 103, 200, 0.065) 1px, transparent 1px),
                    linear-gradient(180deg, #F4F8FE 0%, #E8F0FC 55%, #F2F7FE 100%) !important;
                background-size: 20px 20px, 100% 100% !important;
                border-top: 1px solid rgba(28, 24, 41, 0.08);
                padding-top: 84px !important;
                padding-bottom: 84px !important;
            }
            .fan-bg-glow { display: none !important; }
            .fan-head {
                max-width: 1240px !important;
                margin: 0 auto 44px !important;
                padding: 0 48px !important;
                display: flex !important;
                align-items: flex-end !important;
                justify-content: space-between !important;
                gap: 28px !important;
                text-align: left !important;
                flex-wrap: wrap;
            }
            .fan-head-left { max-width: 540px; }
            .fan-title {
                margin: 0 !important;
                font-size: clamp(30px, 3.8vw, 48px) !important;
                letter-spacing: -1.6px !important;
                line-height: 1.05 !important;
                color: #1C1829 !important;
            }
            .fan-sub {
                margin: 0 !important;
                max-width: 360px !important;
                font-size: 14.5px !important;
                color: #545C73 !important;
                text-align: left !important;
            }
            .strip-card {
                border: 1px solid rgba(28, 24, 41, 0.10) !important;
                border-radius: 16px !important;
                box-shadow: 0 12px 30px rgba(28, 24, 41, 0.07) !important;
                transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease !important;
            }
            .strip-card:hover {
                transform: translateY(-6px) !important;
                box-shadow: 0 22px 44px rgba(28, 24, 41, 0.13) !important;
            }
            .strip-footer-cta .btn-primary {
                background: #1C1829 !important;
                color: #FFFFFF !important;
                border: 1px solid #1C1829 !important;
                border-radius: 100px !important;
                padding: 13px 26px !important;
                box-shadow: 0 10px 24px rgba(28, 24, 41, 0.14) !important;
            }
            .strip-footer-cta .btn-primary:hover {
                background: #2E67C8 !important;
                border-color: #2E67C8 !important;
            }

            /* 2. About Section — Full-Bleed Soft Light Blue + Clean Swiss Asymmetrical Grid */
            .about-section {
                position: relative;
                background-color: #EAF2FD !important;
                background-image:
                    radial-gradient(rgba(46, 103, 200, 0.065) 1px, transparent 1px),
                    linear-gradient(180deg, #F2F7FE 0%, #EAF2FD 52%, #F3F8FE 100%) !important;
                background-size: 20px 20px, 100% 100% !important;
                border-top: 1px solid rgba(28, 24, 41, 0.08);
                max-width: none !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 96px max(48px, calc((100vw - 1160px) / 2)) !important;
                align-items: center !important;
            }
            .about-bg-text { display: none !important; }
            .about-h {
                font-size: clamp(28px, 3.0vw, 40px) !important;
                letter-spacing: -1.4px !important;
                line-height: 1.08 !important;
                text-wrap: balance;
                color: #1C1829 !important;
                margin-bottom: 20px !important;
            }
            .about-h em {
                font-family: 'Instrument Serif', serif !important;
                font-style: italic !important;
                font-weight: 400 !important;
                color: #2E67C8 !important;
                background: none !important;
                -webkit-text-fill-color: #2E67C8 !important;
                padding: 0 !important;
            }
            .about-body {
                font-size: 15.5px !important;
                line-height: 1.72 !important;
                color: #4A5268 !important;
                max-width: 440px;
                margin-bottom: 36px !important;
            }
            .stats-trio {
                display: grid !important;
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 20px !important;
                padding-top: 24px;
                border-top: 1px solid rgba(28, 24, 41, 0.12);
            }
            .sstat {
                background: transparent !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                backdrop-filter: none !important;
                padding: 0 !important;
                text-align: left !important;
            }
            .snum {
                font-size: 30px !important;
                color: #1C1829 !important;
                letter-spacing: -1px;
            }
            .slbl {
                color: #64708C !important;
                font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace !important;
                text-transform: uppercase;
                font-size: 10.5px !important;
                letter-spacing: 0.8px;
                margin-top: 4px !important;
            }
            .about-right {
                display: flex;
                flex-direction: column;
                border-top: 1px solid rgba(28, 24, 41, 0.14);
            }
            .skill-col {
                background: transparent !important;
                border: none !important;
                border-bottom: 1px solid rgba(28, 24, 41, 0.10) !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 18px 0 !important;
                margin-bottom: 0 !important;
                display: grid !important;
                grid-template-columns: 180px 1fr !important;
                gap: 18px !important;
                align-items: center !important;
            }
            .skill-col::before {
                display: none !important;
            }
            .skill-cat {
                color: #1C1829 !important;
                font-family: 'Syne', sans-serif !important;
                font-size: 13.5px !important;
                font-weight: 700 !important;
                margin: 0 !important;
            }
            .skill-tags {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            .stag {
                background: rgba(255, 255, 255, 0.72) !important;
                color: #363D52 !important;
                border: 1px solid rgba(28, 24, 41, 0.10) !important;
                border-radius: 100px !important;
                box-shadow: none !important;
                font-size: 12.5px !important;
                font-weight: 500 !important;
                padding: 5px 12px !important;
            }
            .stag:hover {
                background: #FFFFFF !important;
                border-color: #2E67C8 !important;
                color: #2E67C8 !important;
            }

            /* 3. Process Section — Clean 3-Column Swiss Architectural Grid */
            .workflow-section {
                position: relative;
                background-color: #E8F0FC !important;
                background-image:
                    radial-gradient(rgba(46, 103, 200, 0.065) 1px, transparent 1px),
                    linear-gradient(180deg, #F3F8FE 0%, #E8F0FC 62%, #E3EAF8 100%) !important;
                background-size: 20px 20px, 100% 100% !important;
                border-top: 1px solid rgba(28, 24, 41, 0.08);
                padding: 88px 48px 96px !important;
            }
            .workflow-container {
                max-width: 1240px !important;
                margin: 0 auto !important;
            }
            .workflow-head {
                text-align: left !important;
                max-width: 780px !important;
                margin: 0 0 52px !important;
            }
            .workflow-title {
                font-size: clamp(28px, 3.2vw, 42px) !important;
                letter-spacing: -1.5px !important;
                line-height: 1.1 !important;
                text-wrap: balance;
                color: #1C1829 !important;
                margin-bottom: 12px !important;
            }
            .workflow-title em {
                font-family: 'Syne', sans-serif !important;
                font-style: normal !important;
                font-weight: 800 !important;
                background: #FFE566 !important;
                background-clip: border-box !important;
                -webkit-background-clip: border-box !important;
                color: #1C1829 !important;
                -webkit-text-fill-color: #1C1829 !important;
                padding: 0 10px 3px !important;
                border-radius: 4px !important;
                display: inline-block;
            }
            .workflow-container {
                display: grid !important;
                grid-template-columns: minmax(280px, 0.85fr) 1.35fr !important;
                gap: 64px !important;
                align-items: start !important;
                max-width: 1180px !important;
                margin: 0 auto !important;
            }
            .workflow-head {
                position: sticky !important;
                top: 108px !important;
                text-align: left !important;
                margin-bottom: 0 !important;
            }
            .workflow-sub {
                font-size: 15px !important;
                line-height: 1.7 !important;
                color: #545C73 !important;
                max-width: 380px !important;
                margin: 16px 0 0 !important;
            }
            .workflow-grid {
                display: flex !important;
                flex-direction: column !important;
                gap: 0 !important;
                margin-bottom: 0 !important;
                border-top: 1.5px solid #1C1829 !important;
            }
            .process-card {
                background: transparent !important;
                border: none !important;
                border-bottom: 1px solid rgba(28, 24, 41, 0.14) !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 30px 4px !important;
                min-height: auto !important;
                display: grid !important;
                grid-template-columns: 68px 1fr auto !important;
                align-items: start !important;
                gap: 24px !important;
                transition: padding-left 0.28s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease !important;
            }
            .process-card::before { display: none !important; }
            .process-card:hover {
                transform: none !important;
                box-shadow: none !important;
                padding-left: 12px !important;
                border-bottom-color: rgba(46, 103, 200, 0.35) !important;
            }
            .process-index {
                font-family: 'Instrument Serif', serif !important;
                font-style: italic !important;
                font-size: 40px !important;
                font-weight: 400 !important;
                line-height: 0.92 !important;
                color: rgba(28, 24, 41, 0.34) !important;
                transition: color 0.25s ease !important;
                user-select: none;
            }
            .process-card:hover .process-index {
                color: #2E67C8 !important;
            }
            .process-body {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
            .process-card-title {
                font-family: 'Syne', sans-serif !important;
                font-size: 21px !important;
                font-weight: 700 !important;
                letter-spacing: -0.5px !important;
                color: #1C1829 !important;
                margin: 0 !important;
                line-height: 1.25 !important;
            }
            .process-card-desc {
                font-family: 'DM Sans', sans-serif !important;
                font-size: 14.5px !important;
                line-height: 1.68 !important;
                color: #4A5268 !important;
                margin: 0 !important;
                max-width: 480px !important;
            }
            .process-arrow {
                font-size: 18px;
                color: #2E67C8;
                opacity: 0;
                transform: translateX(-6px);
                transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
                padding-top: 4px;
            }
            .process-card:hover .process-arrow {
                opacity: 1;
                transform: translateX(0);
            }
            body.site-dark .workflow-grid { border-top-color: rgba(244, 247, 252, 0.28) !important; }
            body.site-dark .process-card { border-bottom-color: rgba(244, 247, 252, 0.12) !important; }
            body.site-dark .process-card:hover { border-bottom-color: rgba(255, 229, 102, 0.45) !important; }
            body.site-dark .process-index { color: rgba(244, 247, 252, 0.30) !important; }
            body.site-dark .process-card:hover .process-index { color: #FFE566 !important; }
            body.site-dark .process-card-title { color: #F4F7FC !important; }
            body.site-dark .process-card-desc { color: #A6B0C8 !important; }
            body.site-dark .process-arrow { color: #FFE566 !important; }
            @media (max-width: 900px), (orientation: portrait) and (max-width: 1120px) {
                .fan-section { padding: 72px 0 64px !important; }
                .fan-head {
                    padding: 0 24px !important;
                    flex-direction: column !important;
                    align-items: flex-start !important;
                    gap: 12px !important;
                }
                .fan-sub { text-align: left !important; max-width: 100% !important; }
                .about-section {
                    grid-template-columns: 1fr !important;
                    gap: 44px !important;
                    padding: 72px 24px !important;
                }
                .about-body { max-width: 100% !important; }
                .skill-col { grid-template-columns: 1fr !important; gap: 10px !important; }
                .workflow-section { padding: 72px 24px !important; }
                .workflow-container { grid-template-columns: 1fr !important; gap: 36px !important; }
                .workflow-head { position: static !important; margin-bottom: 0 !important; }
                .workflow-sub { max-width: 100% !important; }
                .process-card { grid-template-columns: 48px 1fr !important; gap: 16px !important; padding: 24px 0 !important; }
                .process-index { font-size: 32px !important; }
                .process-arrow { display: none !important; }
            }
            @media (max-width: 600px) {
                .strip-card { height: 240px !important; }
                .sf-cur-dev { top: -22px !important; right: -8px !important; }
                .sf-cur-ui { left: -6px !important; bottom: -32px !important; }
                .splash-code-pill { font-size: 11px !important; padding: 6px 12px !important; max-width: calc(100vw - 28px); }
                .stats-trio { gap: 12px !important; }
                .snum { font-size: 24px !important; }
            }

            /* ══════════════════════════════════════════════════════════════════
               KAP STUDIO COZY MIDNIGHT DARK MODE (body.site-dark)
               Synced with 3D Hero Desk Lamp + Topbar Toggle
            ══════════════════════════════════════════════════════════════════ */
            body.site-dark {
                background: #121524 !important;
                color: #F4F7FC !important;
            }
            body.site-dark .hero#heroCollageStage {
                border-bottom-color: rgba(255, 255, 255, 0.14) !important;
            }
            body.site-dark .cursor { background: #FFE566 !important; }
            body.site-dark .cursor-ring { border-color: rgba(255, 229, 102, 0.48) !important; background: rgba(255, 229, 102, 0.05) !important; }

            body.site-dark .fan-section,
            body.site-dark .about-section,
            body.site-dark .workflow-section {
                background-color: #131728 !important;
                background-image:
                    radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
                    linear-gradient(180deg, #121524 0%, #161B2E 52%, #121626 100%) !important;
                border-top-color: rgba(255, 255, 255, 0.08) !important;
            }
            body.site-dark .craft-section::after,
            body.site-dark .fan-section::after,
            body.site-dark .about-section::after,
            body.site-dark .workflow-section::after {
                opacity: 0.10;
                mix-blend-mode: overlay;
            }
            body.site-dark .editorial-index { color: #74B9FF !important; }
            body.site-dark .fan-title,
            body.site-dark .about-h,
            body.site-dark .workflow-title,
            body.site-dark .snum,
            body.site-dark .skill-cat,
            body.site-dark .process-card-title { color: #F4F7FC !important; }
            body.site-dark .fan-sub,
            body.site-dark .about-body,
            body.site-dark .workflow-sub,
            body.site-dark .process-card-desc,
            body.site-dark .slbl,
            body.site-dark .process-deliverables { color: #9BA5BE !important; }
            body.site-dark .about-h em { color: #FFE566 !important; -webkit-text-fill-color: #FFE566 !important; }
            body.site-dark .stats-trio,
            body.site-dark .about-right,
            body.site-dark .skill-col,
            body.site-dark .process-deliverables { border-color: rgba(255, 255, 255, 0.12) !important; }
            body.site-dark .process-card { border-top-color: rgba(255, 255, 255, 0.28) !important; }
            body.site-dark .process-step-badge { color: #FFE566 !important; }
            body.site-dark .stag {
                background: rgba(255, 255, 255, 0.07) !important;
                border-color: rgba(255, 255, 255, 0.12) !important;
                color: #D6DEEE !important;
            }
            body.site-dark .stag:hover {
                background: #FFE566 !important;
                border-color: #FFE566 !important;
                color: #141220 !important;
            }
            body.site-dark .strip-card {
                border: none !important;
                outline: none !important;
                background: #121524 !important;
                box-shadow: 0 18px 40px rgba(0, 0, 0, 0.42) !important;
            }
            body.site-dark .strip-footer-cta .btn-primary {
                background: #F4F7FC !important;
                color: #141220 !important;
                border-color: #F4F7FC !important;
            }
            body.site-dark .strip-footer-cta .btn-primary:hover {
                background: #FFE566 !important;
                border-color: #FFE566 !important;
                color: #141220 !important;
            }
            body.site-dark .fan-title em,
            body.site-dark .workflow-title em {
                background: rgba(255, 229, 102, 0.16) !important;
                color: #FFE566 !important;
                -webkit-text-fill-color: #FFE566 !important;
                border: 1px solid rgba(255, 229, 102, 0.28) !important;
            }
            body.site-dark .about-bg-text {
                color: rgba(116, 185, 255, 0.055) !important;
                -webkit-text-stroke-color: rgba(116, 185, 255, 0.08) !important;
            }
            .hero-overlay-copy { display: none !important; }
        </style>

        <div class="hero-overlay-copy">
            <div class="hero-center-content">
                <div class="hero-studio-eyebrow reveal-item" style="--delay: 0.4;">DESIGN &amp; WEB STUDIO</div>
                <h1 class="hero-clean-title reveal-item" style="--delay: 1;">
                    <span class="title-line-1">Make it</span>
                    <span class="title-line-2">
                        <span class="line-italic">beautiful,</span>
                        <svg class="marker-stroke-svg" viewBox="0 0 280 24" preserveAspectRatio="none" aria-hidden="true">
                            <path class="marker-path" d="M 5,14 Q 70,6 140,13 T 275,10" />
                        </svg>
                    </span>
                    <span class="title-line-3">
                        <span class="line-outline-text">make it</span>
                    </span>
                    <span class="title-line-4">
                        <span class="word-morph-inline" id="wordMorphInline" title="Click to switch word">matter.</span>
                    </span>
                </h1>

                <p class="hero-desc reveal-item" style="--delay: 2;">
                    Graphic design, UI/UX, and front-end development — crafted with care, clarity, and attention to every detail.
                </p>

                <div class="hero-ctas reveal-item" style="--delay: 2.5;">
                    <a href="{{ route('landing.portfolio') }}" class="btn-primary">
                        See My Work ↗
                    </a>
                    <a href="{{ !empty($settings['cv_url']) ? $settings['cv_url'] : route('landing.contact') }}" class="btn-ghost" {{ !empty($settings['cv_url']) ? 'target="_blank" download' : '' }}>Download CV →</a>
                </div>

                <div class="hero-studio-footline reveal-item" style="--delay: 3;">
                    <span>Graphic Design</span>
                    <span style="opacity:0.4;">·</span>
                    <span>UI/UX</span>
                    <span style="opacity:0.4;">·</span>
                    <span>Front-End</span>
                </div>
            </div>
        </div>

        {{-- Editorial Studio Metadata Bottom Bar (Live Clock · Scroll Cue · Archive Index) --}}
        <style>
            .hero-studio-bar {
                position: absolute;
                left: 48px;
                right: 48px;
                bottom: 34px;
                z-index: 5;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 16px;
                pointer-events: none;
                font-family: 'DM Sans', sans-serif;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 1.4px;
                text-transform: uppercase;
                color: rgba(74, 64, 96, 0.65);
            }
            .hero-studio-left, .hero-studio-right {
                display: flex;
                align-items: center;
                gap: 8px;
                white-space: nowrap;
            }
            .hero-studio-sep { opacity: 0.4; }
            .hero-scroll-cue {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 6px;
                pointer-events: auto;
                text-decoration: none;
                color: rgba(74, 64, 96, 0.6);
                transition: color 0.2s;
            }
            .hero-scroll-cue:hover { color: var(--dark); }
            .hero-scroll-line {
                width: 1px;
                height: 28px;
                background: rgba(26, 21, 40, 0.14);
                position: relative;
                overflow: hidden;
            }
            .hero-scroll-line::after {
                content: '';
                position: absolute;
                top: -100%;
                left: 0;
                width: 100%;
                height: 100%;
                background: #9B7FE8;
                animation: heroScrollDrop 2.2s cubic-bezier(0.65, 0, 0.35, 1) infinite;
            }
            @keyframes heroScrollDrop {
                0%   { top: -100%; }
                50%  { top: 0%; }
                100% { top: 100%; }
            }
            .word-morph-inline {
                border-bottom: 2px dotted rgba(155, 127, 232, 0.35);
                transition: border-color 0.2s;
            }
            .word-morph-inline:hover {
                border-bottom-color: rgba(155, 127, 232, 0.85);
            }
            .hero-polaroid {
                transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.32s ease !important;
            }
            .collage-obj:hover .hero-polaroid {
                box-shadow: 0 22px 44px rgba(26, 21, 40, 0.16), 0 4px 12px rgba(26, 21, 40, 0.08) !important;
            }
            @media (max-width: 900px) {
                .hero-studio-bar { left: 20px; right: 20px; bottom: 16px; justify-content: center; }
                .hero-studio-left, .hero-studio-right { display: none; }
            }
        </style>
        {{-- Bottom studio metadata strip removed for clean full-bleed 3D Hero --}}
        <script>
        (function () {
            const clockEl = document.getElementById('heroLiveClock');
            if (!clockEl) return;
            function tick() {
                try {
                    const now = new Date();
                    const formatted = now.toLocaleTimeString('en-GB', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    });
                    clockEl.textContent = formatted + ' WIB';
                } catch (e) {}
            }
            tick();
            setInterval(tick, 30000);
        })();
        </script>
    </section>

    {{-- Interactive 3D Open Folder + Popping Category Documents ("Choose your craft") --}}
    @include('components.landing.craft-folder-3d')

    {{-- ══════════════════════════════════════════
         VISUAL SHOWCASE HORIZONTAL GALLERY STRIP
    ══════════════════════════════════════════ --}}
    <section class="fan-section" id="fanSection" aria-label="Selected Works">
        <div class="fan-head">
            <div class="fan-head-left reveal-item" style="--delay: 0;">
                <h2 class="fan-title">Recent works</h2>
            </div>
            <p class="fan-sub reveal-item" style="--delay: 1;">
                Hover to pause, click any piece to inspect the full case study.
            </p>
        </div>

        {{-- Equal-Height Horizontal Gallery Strip (Preserves 1:1, 4:5, 16:9, 9:16 natively) --}}
        @php
            $stripItems = [];
            if (isset($visualShots) && $visualShots->isNotEmpty()) {
                foreach ($visualShots as $shot) {
                    $slides = $shot->public_slide_urls;
                    $stripItems[] = [
                        'title'    => $shot->title,
                        'category' => $shot->category->name ?? 'Design',
                        'year'     => $shot->year ?? date('Y'),
                        'image'    => $slides[0] ?? null,
                        'slides'   => count($slides),
                        'url'      => route('landing.portfolio.show', $shot->id),
                        'bg'       => 'linear-gradient(145deg, #1A1528 0%, #352852 100%)',
                        'badge'    => strtoupper($shot->category->name ?? 'PROJECT'),
                    ];
                }
            } else {
                $stripItems = [
                    ['title' => 'Bloom Studio Brand Identity', 'category' => 'Design Graphic', 'year' => '2025', 'image' => null, 'slides' => 1, 'url' => route('landing.portfolio'), 'bg' => 'linear-gradient(145deg, #1A1528 0%, #352852 100%)', 'badge' => 'BRANDING'],
                    ['title' => 'Cyber Disco Helmet Motion', 'category' => 'Motion Graphic', 'year' => '2025', 'image' => null, 'slides' => 1, 'url' => route('landing.portfolio'), 'bg' => 'linear-gradient(145deg, #2D1B4E 0%, #5E3587 100%)', 'badge' => '3D MOTION'],
                    ['title' => 'F1 Telemetry Interface System', 'category' => 'UI/UX Designer', 'year' => '2026', 'image' => null, 'slides' => 1, 'url' => route('landing.portfolio'), 'bg' => 'linear-gradient(145deg, #0E1726 0%, #1E3A5F 100%)', 'badge' => 'SPEED UI'],
                    ['title' => 'FinFlow Cinematic Explainer', 'category' => 'Web Front-End', 'year' => '2025', 'image' => null, 'slides' => 1, 'url' => route('landing.portfolio'), 'bg' => 'linear-gradient(145deg, #3A1B28 0%, #873557 100%)', 'badge' => 'WEB EXP'],
                ];
            }
            // Ensure enough items so the seamless loop always fills wide screens
            $baseItems = $stripItems;
            while (count($stripItems) < 6) {
                $stripItems = array_merge($stripItems, $baseItems);
            }
        @endphp

        <div class="strip-viewport reveal-item" style="--delay: 1.5;" aria-label="Horizontal visual showcase">
            <div class="strip-track">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                    @foreach($stripItems as $item)
                        <a href="{{ $item['url'] }}" class="strip-card">
                            @if(!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" loading="lazy">
                            @else
                                <div class="strip-card-fallback" style="background: {{ $item['bg'] }};">
                                    {{ $item['badge'] }}
                                </div>
                            @endif

                            @if(($item['slides'] ?? 1) > 1)
                                <span class="strip-carousel-pill" title="{{ $item['slides'] }} slides">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="7" y="7" width="13" height="13" rx="2"/><path d="M4 17V5a2 2 0 0 1 2-2h12"/></svg>
                                    {{ $item['slides'] }}
                                </span>
                            @endif

                            <div class="strip-card-overlay">
                                <div class="strip-meta">{{ $item['category'] }} · {{ $item['year'] }}</div>
                                <div class="strip-title">{{ $item['title'] }}</div>
                                <span class="strip-cta">View Project ↗</span>
                            </div>
                        </a>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="strip-footer-cta">
            <a href="{{ route('landing.portfolio') }}" class="btn-primary">
                Explore Full Archive ↗
            </a>
        </div>
    </section>

    {{-- ══════════════════════════════════════════
         ABOUT
    ══════════════════════════════════════════ --}}
    <section class="about-section" aria-label="About">
        <div class="about-left">
            <h2 class="about-h reveal-item" style="--delay: 0;">Designer &amp; developer working in <em>systems</em></h2>
            <p class="about-body reveal-item" style="--delay: 2;">
                Based in Jakarta. I work across brand identity, interface design,
                and front-end code — keeping things clear, tactile, and built to last.
            </p>
            <div class="stats-trio">
                <div class="sstat reveal-item" style="--delay: 4;">
                    <div class="snum odometer" data-target="52" data-suffix="+">52+</div>
                    <div class="slbl">Projects</div>
                </div>
                <div class="sstat reveal-item" style="--delay: 5;">
                    <div class="snum odometer" data-target="4" data-suffix="+">4+</div>
                    <div class="slbl">Years Exp.</div>
                </div>
                <div class="sstat reveal-item" style="--delay: 6;">
                    <div class="snum odometer" data-target="30" data-suffix="+">30+</div>
                    <div class="slbl">Clients</div>
                </div>
            </div>
        </div>

        <div class="about-right">
            <div class="skill-col sc1 reveal-item" style="--delay: 2;">
                <div class="skill-cat">Graphic Design</div>
                <div class="skill-tags">
                    <span class="stag">Illustrator</span>
                    <span class="stag">Photoshop</span>
                    <span class="stag">InDesign</span>
                    <span class="stag">Brand Identity</span>
                </div>
            </div>
            <div class="skill-col sc2 reveal-item" style="--delay: 3;">
                <div class="skill-cat">Motion & Video</div>
                <div class="skill-tags">
                    <span class="stag">After Effects</span>
                    <span class="stag">Premiere Pro</span>
                    <span class="stag">DaVinci Resolve</span>
                </div>
            </div>
            <div class="skill-col sc3 reveal-item" style="--delay: 4;">
                <div class="skill-cat">UI / UX Design</div>
                <div class="skill-tags">
                    <span class="stag">Figma</span>
                    <span class="stag">Protopie</span>
                    <span class="stag">User Research</span>
                </div>
            </div>
            <div class="skill-col sc4 reveal-item" style="--delay: 5;">
                <div class="skill-cat">Web Development</div>
                <div class="skill-tags">
                    <span class="stag">React</span>
                    <span class="stag">Tailwind CSS</span>
                    <span class="stag">JavaScript</span>
                    <span class="stag">GSAP</span>
                </div>
            </div>
            <div class="skill-col sc5 reveal-item" style="--delay: 6;">
                <div class="skill-cat">Creative Strategy</div>
                <div class="skill-tags">
                    <span class="stag">Art Direction</span>
                    <span class="stag">Storytelling</span>
                    <span class="stag">Visual Systems</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════
         CONTACT
    ══════════════════════════════════════════ --}}
    
    {{-- ══════════════════════════════════════════
         PROCESS SECTION (Asymmetric Boutique Editorial Studio Process)
    ══════════════════════════════════════════ --}}
    <section class="workflow-section" id="workflowSection" aria-label="How I Work">
        <div class="workflow-container">
            <div class="workflow-head">
                <h2 class="workflow-title reveal-item" style="--delay: 0;">
                    How a project goes from rough idea to <em>shipped.</em>
                </h2>
                <p class="workflow-sub reveal-item" style="--delay: 2;">
                    Every project starts with a real conversation, a messy moodboard, and honest iterations until every frame feels right.
                </p>
            </div>

            <div class="workflow-grid">
                <div class="process-card reveal-item" style="--delay: 1;">
                    <span class="process-index">01</span>
                    <div class="process-body">
                        <h3 class="process-card-title">Listen &amp; find the angle</h3>
                        <p class="process-card-desc">
                            We talk through what you're building, who it's meant to move, and pull visual references together until we share the exact same picture.
                        </p>
                    </div>
                    <span class="process-arrow" aria-hidden="true">→</span>
                </div>

                <div class="process-card reveal-item" style="--delay: 2;">
                    <span class="process-index">02</span>
                    <div class="process-body">
                        <h3 class="process-card-title">Shape the visuals &amp; motion</h3>
                        <p class="process-card-desc">
                            Typography, color, layout, and micro-motion are crafted together early — so every screen feels intentional rather than decorated at the end.
                        </p>
                    </div>
                    <span class="process-arrow" aria-hidden="true">→</span>
                </div>

                <div class="process-card reveal-item" style="--delay: 3;">
                    <span class="process-index">03</span>
                    <div class="process-body">
                        <h3 class="process-card-title">Polish &amp; bring it live</h3>
                        <p class="process-card-desc">
                            Built cleanly for real devices, checked across desktop and portrait mobile, and handed over ready for people to actually use.
                        </p>
                    </div>
                    <span class="process-arrow" aria-hidden="true">→</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Top-Down Blender-Grade 3D Flat-Lay Contact Studio --}}
    @include('components.landing.contact-flatlay-3d')

    {{-- ══════════════════════════════════════════
         FOOTER
    ══════════════════════════════════════════ --}}
{{-- Direct Flight Teleport Curtain --}}
<div class="flight-teleport-curtain" id="flightTeleportCurtain" aria-hidden="true">
    <div class="teleport-eyebrow">STUDIO AIRWAYS // DIRECT DISPATCH</div>
    <div class="teleport-dest" id="teleportDestTitle">BOARDING…</div>
    <div class="teleport-sub" id="teleportDestSub">Flying directly to curated archive</div>
</div>

@include('components.landing.footer')

    {{-- ══════════════════════════════════════════
         3D SUPERSONIC PAPER AIRPLANE & FULLSCREEN CINEMA PORTAL
    ══════════════════════════════════════════ --}}
    {{-- Shockwave burst ring --}}
    <div class="portal-shockwave-ring" id="portalShockwaveRing" aria-hidden="true"></div>

    {{-- Real Paper Airplane Flight Trail SVG (Dashed Arc) --}}
    <svg class="flight-trail-canvas" id="flightTrailSvg" aria-hidden="true">
        <defs>
            <linearGradient id="flightTrailGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#9B7FE8" stop-opacity="0.8"/>
                <stop offset="50%" stop-color="#EE9BC3" stop-opacity="0.9"/>
                <stop offset="100%" stop-color="#FFA870" stop-opacity="0.9"/>
            </linearGradient>
        </defs>
        <path class="flight-trail-path" id="flightTrailPath" d="M0,0 Q100,100 200,200"/>
    </svg>

    {{-- True 3D Multi-faceted Supersonic Paper Airplane Actor --}}
    <div class="paperplane-supersonic-actor" id="supersonicActor" aria-hidden="true">
        <div class="plane-polyhedron">
            <div class="wing-face-left-top"></div>
            <div class="wing-face-right-top"></div>
            <div class="plane-fuselage-keel"></div>
            <div class="plane-vapor-trail"></div>
        </div>
    </div>

    {{-- Fullscreen Airplane Cabin Window Portal (Circular Ripple Bloom) --}}
    <div class="cinema-fullscreen-portal" id="cinemaPortal" role="dialog" aria-modal="true" aria-labelledby="inflightCatName">
        <div class="cabin-ambient-mesh" aria-hidden="true"></div>

        {{-- Top Cabin Overhead HUD --}}
        <div class="cabin-hud-top">
            <div class="cabin-telemetry">
                <span class="cabin-live-dot"></span>
                <span>✈ STUDIO AIRWAYS // ALT: 35,000 FT · SPEED: MACH 0.85</span>
            </div>

            {{-- In-Flight Entertainment Category Switcher Tabs --}}
            <div class="cabin-ife-switcher" id="portalSwitcher">
                @foreach($categories as $cat)
                    <button class="cabin-tab-btn portal-tab-btn" data-slug="{{ $cat->slug }}">
                        <span>{{ $cat->icon ?? '✦' }}</span>
                        <span>{{ $cat->name }}</span>
                    </button>
                @endforeach
            </div>

            <button class="cabin-exit-btn" id="portalCloseBtn" aria-label="Close full-screen window and return to airport">
                <span>✕ RETURN TO AIRPORT (ESC)</span>
            </button>
        </div>

        {{-- Airplane Window Porthole Frame --}}
        <div class="airplane-window-stage">
            <div class="airplane-window-frame">
                {{-- Viewport Glass (Stratosphere Sky + Horizon + Stars) --}}
                <div class="window-glass-viewport" aria-hidden="true">
                    {{-- Stars in the stratosphere --}}
                    <div class="window-stars-layer"></div>

                    {{-- Drifting Clouds & Smoke Mist Outside the Window --}}
                    <div class="window-clouds-container">
                        <div class="cloud-mist cloud-mist-1"></div>
                        <div class="cloud-mist cloud-mist-2"></div>
                        <div class="cloud-vapor-wisp-1"></div>
                        <div class="cloud-vapor-wisp-2"></div>
                    </div>

                    {{-- Acrylic Airplane Double-Pane Glass Glare Reflection --}}
                    <div class="window-acrylic-glare"></div>
                </div>

                {{-- In-Flight Slide Carousel Content (Floating Inside the Window) --}}
                <div class="inflight-carousel-wrap">
                    {{-- Carousel Top Header Strip --}}
                    <div class="inflight-header-strip">
                        <div class="inflight-category-badge">
                            <span id="inflightCatIcon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.65-.75 1.65-1.69 0-.43-.18-.83-.44-1.12-.29-.29-.44-.65-.44-1.13a1.64 1.64 0 0 1 1.67-1.67h2c3.05 0 5.55-2.5 5.55-5.55C21.97 6.01 17.46 2 12 2z"/></svg></span>
                            <span id="inflightCatName">Design Graphic</span>
                        </div>
                        <div class="inflight-slide-counter" id="inflightSlideCounter">
                            <span>01 / 06</span>
                        </div>
                    </div>

                    {{-- Slide Carousel Stage with Navigation Arrows --}}
                    <div class="inflight-stage">
                        <button class="carousel-nav-btn prev-btn" id="carouselPrevBtn" aria-label="Previous Slide">
                            <span>‹</span>
                        </button>

                        <div class="inflight-slides-viewport" id="carouselViewport">
                            <div class="inflight-slides-track" id="carouselTrack">
                                {{-- Slides dynamically generated by JS --}}
                            </div>
                        </div>

                        <button class="carousel-nav-btn next-btn" id="carouselNextBtn" aria-label="Next Slide">
                            <span>›</span>
                        </button>
                    </div>

                    {{-- Carousel Pagination Dots / Waypoints --}}
                    <div class="inflight-dots-bar" id="carouselDotsBar">
                        {{-- Dot buttons generated by JS --}}
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Cabin HUD --}}
        <div class="cabin-hud-bottom">
            <span>✦ CABIN CONTROLS: PRESS [←] [→] OR SWIPE TO BROWSE SLIDES</span>
            <button class="portal-return-ghost" id="portalReturnGhost" style="background:transparent;border:none;color:rgba(255,255,255,0.7);cursor:pointer;font-family:'DM Sans',monospace;font-size:11px;">
                ← Return to Airport Gate
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         SCRIPTS & LIBRARIES
    ══════════════════════════════════════════ --}}
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>

    <script>
    (function () {
        'use strict';

        // ── 0. KINETIC SPLASH SCREEN CONTROLLER (SINGLE LEAN GPU RAF + HAIRLINE BAR + CLICK-TO-SKIP) ──
        const splash         = document.getElementById('splashScreen');
        const splashIris     = document.getElementById('splashIrisRing');
        const splashHairline = document.getElementById('splashHairlineFill');

        if (splash) {
            const navEntry = (performance.getEntriesByType && performance.getEntriesByType('navigation')[0]) || null;
            const skipSplash = !!(navEntry && navEntry.type === 'back_forward');
            if (skipSplash) {
                splash.style.display = 'none';
                if (splashIris) splashIris.style.display = 'none';
                window.__kapSplashActive = false;
                window.dispatchEvent(new CustomEvent('kap:splash-exiting'));
                window.dispatchEvent(new CustomEvent('kap:splash-done'));
            } else {
                if (!window.location.hash) window.scrollTo(0, 0);
                document.body.classList.add('splash-holding');
                const blockSplashScroll = (ev) => { if (window.__kapSplashActive) ev.preventDefault(); };
                const blockSplashKeys = (ev) => {
                    if (window.__kapSplashActive && ['Space','ArrowUp','ArrowDown','PageUp','PageDown','Home','End'].includes(ev.code)) {
                        ev.preventDefault();
                    }
                };
                window.addEventListener('wheel', blockSplashScroll, { passive: false });
                window.addEventListener('touchmove', blockSplashScroll, { passive: false });
                window.addEventListener('keydown', blockSplashKeys, { passive: false });
                window.addEventListener('kap:splash-exiting', () => {
                    window.removeEventListener('wheel', blockSplashScroll);
                    window.removeEventListener('touchmove', blockSplashScroll);
                    window.removeEventListener('keydown', blockSplashKeys);
                }, { once: true });

                const duration = 2980;
                const splashLogoStage = document.getElementById('splashLogoStage');
                const startTime = performance.now();
                let splashExited = false;
                let targetX = 0, targetY = 0;
                let currentX = 0, currentY = 0;
                let tiltActive = false;

                function triggerSplashExit(immediate = false) {
                    if (splashExited) return;
                    splashExited = true;
                    if (splashHairline) splashHairline.style.transform = 'scaleX(1)';
                    const preDelay = immediate ? 0 : 60;
                    const irisDelay = immediate ? 80 : 160;
                    setTimeout(() => {
                        if (splashLogoStage) splashLogoStage.style.transform = '';
                        splash.classList.add('splash-fading');
                        window.__kapSplashActive = false;
                        window.dispatchEvent(new CustomEvent('kap:splash-exiting'));

                        setTimeout(() => {
                            splash.classList.add('splash-exit');
                            if (splashIris) splashIris.classList.add('is-closing');
                            document.body.classList.remove('splash-holding');

                            setTimeout(() => {
                                splash.style.display = 'none';
                                if (splashIris) splashIris.style.display = 'none';
                                window.dispatchEvent(new CustomEvent('kap:splash-done'));
                                if (lenis) {
                                    lenis.start();
                                    lenis.resize();
                                    if (!window.location.hash) {
                                        lenis.scrollTo(0, { immediate: true });
                                        window.scrollTo(0, 0);
                                    }
                                }
                            }, 980);
                        }, irisDelay);
                    }, preDelay);
                }

                // Click / Tap anywhere to skip smoothly into 3D Hero Studio
                splash.style.cursor = 'pointer';
                splash.addEventListener('click', () => {
                    if (performance.now() - startTime > 260) {
                        triggerSplashExit(true);
                    }
                });

                splash.addEventListener('mousemove', e => {
                    const rect = splash.getBoundingClientRect();
                    targetX = (e.clientX - rect.left) / rect.width - 0.5;
                    targetY = (e.clientY - rect.top) / rect.height - 0.5;
                    tiltActive = true;
                }, { passive: true });

                splash.addEventListener('mouseleave', () => {
                    targetX = 0;
                    targetY = 0;
                }, { passive: true });

                function tickSplash(now) {
                    if (splashExited) return;
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const ease = 1 - Math.pow(1 - progress, 2.4);

                    if (splashHairline) {
                        splashHairline.style.transform = `scaleX(${ease.toFixed(4)})`;
                    }

                    if (tiltActive && splashLogoStage) {
                        currentX += (targetX - currentX) * 0.08;
                        currentY += (targetY - currentY) * 0.08;
                        splashLogoStage.style.transform = `perspective(700px) rotateY(${(currentX * 7).toFixed(2)}deg) rotateX(${(-currentY * 7).toFixed(2)}deg)`;
                    }

                    if (progress < 1) {
                        requestAnimationFrame(tickSplash);
                    } else {
                        triggerSplashExit(false);
                    }
                }
                requestAnimationFrame(tickSplash);
            }
        }

        // ── 1. ULTRA-SMOOTH MOMENTUM SCROLL (LENIS PURE GPU RAF) ──
        let lenis = null;
        if (typeof Lenis !== 'undefined') {
            try {
                lenis = new Lenis({
                    lerp: 0.088, // Physical fluid inertia (buttery smooth, zero input lag)
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.0,
                    smoothWheel: true,
                    syncTouch: false,
                });
                window.lenis = lenis;

                window.addEventListener('load', () => { if (lenis) lenis.resize(); });
                setTimeout(() => { if (lenis) lenis.resize(); }, 400);

                if (document.getElementById('splashScreen') && document.getElementById('splashScreen').style.display !== 'none') {
                    lenis.stop();
                }

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                // ── HARDWARE-ACCELERATED PARALLAX (GPU COMPOSITED) ──
                const aboutText = document.getElementById('aboutBgText');
                const blobs = document.querySelectorAll('.blob');

                lenis.on('scroll', ({ scroll }) => {
                    // 1. Horizontal typography drift on ABOUT watermark (GPU translate3d)
                    if (aboutText) {
                        aboutText.style.transform = `translate3d(${(scroll * -0.12).toFixed(1)}px, 0, 0)`;
                    }

                    // 2. Multi-depth floating blob parallax (GPU translate3d)
                    blobs.forEach((b, i) => {
                        const depth = (i + 1) * 0.06;
                        b.style.transform = `translate3d(0, ${(scroll * depth).toFixed(1)}px, 0)`;
                    });
                });
            } catch(e) {
                console.warn('Lenis smooth scroll fallback to native.');
            }
        }

        // ── 2. WEB AUDIO API SYNTHESIZED SFX (DELEGATED TO NAVBAR AUDIO ENGINE) ──
        function playSfx(freq = 1200, type = 'sine', duration = 0.035) {
            if (typeof window.playSfx === 'function') {
                window.playSfx(freq, type, duration);
            }
        }

        // ── 3. LIVE STUDIO TELEMETRY CLOCK ──
        const clockEl = document.getElementById('heroClock');
        function updateClock() {
            if (!clockEl) return;
            const now = new Date();
            clockEl.textContent = now.toLocaleTimeString('en-US', { hour12: true });
        }
        updateClock();
        setInterval(updateClock, 1000);

        // ── 3.5 FAN-OUT CARD DECK CONTROLLER (LANDO NORRIS PHYSICS) ──
        const fanSection = document.getElementById('fanSection');
        const fanCards   = Array.from(document.querySelectorAll('.fan-card'));
        const fanPrevBtn = document.getElementById('fanPrev');
        const fanNextBtn = document.getElementById('fanNext');
        const fanStage   = document.getElementById('fanStage');

        if (fanSection && fanCards.length > 0 && fanStage) {
            let activeIndex = 0;
            let isFanned = false;
            const total = fanCards.length;

            // Responsive slot configurations along parabolic arc (including out-of-bounds entrance/exit slots)
            function getSlotConfigs() {
                const isMobile = window.innerWidth <= 768;
                const spreadX   = isMobile ? 115 : 160;
                const spreadFar = isMobile ? 210 : 310;
                const spreadOut = isMobile ? 300 : 440;
                const rotStep   = isMobile ? 9.5 : 12.5;

                return {
                    '-3': { x: -spreadOut, y: isMobile ? 65 : 92, rot: -rotStep * 2.5, scale: 0.78, z: 10, opacity: 0 },
                    '-2': { x: -spreadFar, y: isMobile ? 36 : 52, rot: -rotStep * 1.8, scale: 0.88, z: 20, opacity: 1 },
                    '-1': { x: -spreadX,   y: isMobile ? 10 : 14, rot: -rotStep,       scale: 0.96, z: 30, opacity: 1 },
                    '0':  { x: 0,          y: 0,                  rot: 0,              scale: 1.05, z: 40, opacity: 1 },
                    '1':  { x: spreadX,    y: isMobile ? 10 : 14, rot: rotStep,        scale: 0.96, z: 30, opacity: 1 },
                    '2':  { x: spreadFar,  y: isMobile ? 36 : 52, rot: rotStep * 1.8,  scale: 0.88, z: 20, opacity: 1 },
                    '3':  { x: spreadOut,  y: isMobile ? 65 : 92, rot: rotStep * 2.5,  scale: 0.78, z: 10, opacity: 0 }
                };
            }

            function renderFan(options = {}) {
                const configs = getSlotConfigs();
                fanCards.forEach((card, i) => {
                    let diff = (i - activeIndex) % total;
                    if (diff > total / 2) diff -= total;
                    if (diff < -total / 2) diff += total;

                    if (options.stagger) {
                        const delay = Math.abs(diff) * 115;
                        card.style.transitionDelay = delay + 'ms';
                    } else {
                        card.style.transitionDelay = '0ms';
                    }

                    if (!isFanned) {
                        // Clustered together ("kumpul jadi satu")
                        card.style.transform = `translate3d(0px, 0px, 0px) rotate(${diff * 2}deg) scale(${1 - Math.abs(diff) * 0.04})`;
                        card.style.zIndex = 30 - Math.abs(diff);
                        card.style.opacity = Math.abs(diff) <= 2 ? '1' : '0';
                        card.style.pointerEvents = diff === 0 ? 'auto' : 'none';
                        return;
                    }

                    // Fanned out in radial arc ("mekar")
                    const slot = configs[diff];
                    if (slot) {
                        card.style.transform = `translate3d(${slot.x}px, ${slot.y}px, 0px) rotate(${slot.rot}deg) scale(${slot.scale})`;
                        card.style.zIndex = slot.z;
                        card.style.opacity = slot.opacity;
                        card.style.pointerEvents = slot.opacity > 0.1 ? 'auto' : 'none';
                    } else {
                        // Inactive cards parked behind the deck
                        card.style.transform = `translate3d(0px, 80px, 0px) scale(0.72) rotate(0deg)`;
                        card.style.zIndex = 5;
                        card.style.opacity = '0';
                        card.style.pointerEvents = 'none';
                    }
                });
            }

            renderFan();

            // Bloom observer: triggers only when cards are well inside the user's view (not premature!)
            const fanStageWrapper = document.querySelector('.fan-stage-wrapper') || fanStage;
            const fanObs = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (!isFanned) {
                            isFanned = true;
                            renderFan({ stagger: true });
                            if (typeof window.playSfx === 'function') window.playSfx(1200, 'sine', 0.05);
                            setTimeout(() => {
                                fanCards.forEach(c => c.style.transitionDelay = '0ms');
                            }, 1100);
                        }
                    } else {
                        // When scrolling away (above or below), smoothly cluster cards back together
                        if (isFanned) {
                            isFanned = false;
                            renderFan({ stagger: false });
                        }
                    }
                });
            }, { threshold: 0.2, rootMargin: '-10% 0px -14% 0px' });
            fanObs.observe(fanStageWrapper);

            // Cycle navigation: "bisa swipe left right tapi dia balik ke belakang jadi gak ilang"
            function nextCard() {
                activeIndex = (activeIndex + 1) % total;
                renderFan();
                if (typeof window.playSfx === 'function') window.playSfx(1300, 'sine', 0.035);
            }

            function prevCard() {
                activeIndex = (activeIndex - 1 + total) % total;
                renderFan();
                if (typeof window.playSfx === 'function') window.playSfx(1100, 'sine', 0.035);
            }

            if (fanNextBtn) fanNextBtn.addEventListener('click', nextCard);
            if (fanPrevBtn) fanPrevBtn.addEventListener('click', prevCard);

            // Click any side card to bring it to center!
            fanCards.forEach((card, i) => {
                card.addEventListener('click', e => {
                    if (isDragging) return;
                    let diff = (i - activeIndex) % total;
                    if (diff > total / 2) diff -= total;
                    if (diff < -total / 2) diff += total;

                    // If center card link was clicked, allow navigation
                    if (diff === 0 && e.target.closest('.fan-card-link')) {
                        return;
                    }

                    if (diff !== 0) {
                        e.preventDefault();
                        activeIndex = i;
                        renderFan();
                        if (typeof window.playSfx === 'function') window.playSfx(1200, 'sine', 0.035);
                    }
                });
            });

            // Fluid 1:1 Drag / Flick Gesture Handling
            let startX = 0, curX = 0, isDragging = false, dragDelta = 0;
            let dragStartTime = 0;

            fanStage.addEventListener('pointerdown', e => {
                if (e.button !== undefined && e.button !== 0) return;
                isDragging = true;
                dragDelta = 0;
                startX = e.clientX;
                curX = e.clientX;
                dragStartTime = performance.now();
                fanStage.classList.add('is-dragging');
                try { fanStage.setPointerCapture(e.pointerId); } catch(err) {}
            });

            fanStage.addEventListener('pointermove', e => {
                if (!isDragging || !isFanned) return;
                curX = e.clientX;
                dragDelta = curX - startX;

                // Dynamic 1:1 arc drag sway across visible cards
                const configs = getSlotConfigs();
                fanCards.forEach((card, i) => {
                    let diff = (i - activeIndex) % total;
                    if (diff > total / 2) diff -= total;
                    if (diff < -total / 2) diff += total;

                    const slot = configs[diff];
                    if (slot && slot.opacity > 0) {
                        const swayX = dragDelta * 0.65;
                        const swayRot = dragDelta * 0.045;
                        const swayY = -Math.abs(dragDelta * 0.06);
                        card.style.transform = `translate3d(${slot.x + swayX}px, ${slot.y + swayY}px, 0px) rotate(${slot.rot + swayRot}deg) scale(${slot.scale})`;
                    }
                });
            });

            const stopDrag = e => {
                if (!isDragging) return;
                isDragging = false;
                fanStage.classList.remove('is-dragging');
                try { fanStage.releasePointerCapture(e.pointerId); } catch(err) {}

                const elapsed = Math.max(1, performance.now() - dragStartTime);
                const velocity = dragDelta / elapsed;

                if (dragDelta < -45 || velocity < -0.3) {
                    nextCard(); // Swiped left -> sends front card to the back
                } else if (dragDelta > 45 || velocity > 0.3) {
                    prevCard(); // Swiped right -> brings previous card from back
                } else {
                    renderFan(); // Snap back into place
                }
                dragDelta = 0;
            };

            fanStage.addEventListener('pointerup', stopDrag);
            fanStage.addEventListener('pointercancel', stopDrag);

            window.addEventListener('resize', () => {
                if (isFanned) renderFan();
            }, { passive: true });
        }

        // ── 4. KINETIC MORPHING CURSOR ──
        const cur      = document.getElementById('cur');
        const ring     = document.getElementById('ring');
        const curLabel = document.getElementById('curLabel');
        let mx = window.innerWidth / 2;
        let my = window.innerHeight / 2;
        let rx = mx, ry = my;
        let isHovering = false;

        window.addEventListener('mousemove', e => {
            mx = e.clientX;
            my = e.clientY;
            if (cur) {
                cur.style.transform = `translate3d(${mx}px, ${my}px, 0) translate(-50%, -50%)`;
            }
        }, { passive: true });

        function renderCursor() {
            rx += (mx - rx) * 0.16;
            ry += (my - ry) * 0.16;
            if (ring) {
                ring.style.transform = `translate3d(${rx.toFixed(1)}px, ${ry.toFixed(1)}px, 0) translate(-50%, -50%)`;
            }
            requestAnimationFrame(renderCursor);
        }
        renderCursor();

        // Cursor morphing interactions
        document.querySelectorAll('.wcard').forEach(card => {
            card.addEventListener('mouseenter', () => {
                ring.classList.add('cursor-card-hover');
                if (curLabel) curLabel.textContent = 'VIEW ↗';
                playSfx(950, 'sine', 0.025);
            });
            card.addEventListener('mouseleave', () => {
                ring.classList.remove('cursor-card-hover');
            });
        });

        document.querySelectorAll('.hpill, .stag').forEach(pill => {
            pill.addEventListener('mouseenter', () => {
                ring.classList.add('cursor-drag-hover');
                if (curLabel) curLabel.textContent = 'DRAG ✦';
                playSfx(1100, 'sine', 0.02);
            });
            pill.addEventListener('mouseleave', () => {
                ring.classList.remove('cursor-drag-hover');
            });
        });

        document.querySelectorAll('button, a, .nav-cta, .btn-primary, .btn-ghost').forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                ring.classList.add('cursor-btn-hover');
                playSfx(1300, 'sine', 0.02);
            });
            btn.addEventListener('mouseleave', () => {
                ring.classList.remove('cursor-btn-hover');
            });
        });

        // ── 5. MAGNETIC BUTTONS ──
        document.querySelectorAll('.btn-primary, .btn-ghost, .nav-cta').forEach(btn => {
            btn.addEventListener('mousemove', e => {
                const rect = btn.getBoundingClientRect();
                const bx = (e.clientX - rect.left - rect.width / 2) * 0.28;
                const by = (e.clientY - rect.top - rect.height / 2) * 0.28;
                btn.style.transform = `translate(${bx.toFixed(1)}px, ${by.toFixed(1)}px)`;
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transition = 'transform 0.4s cubic-bezier(0.16,1,0.3,1)';
                btn.style.transform = 'translate(0px, 0px)';
                setTimeout(() => { btn.style.transition = ''; }, 400);
            });
        });

        // ── 6. 3D TILT WITH REALTIME SPECULAR GLARE ──
        document.querySelectorAll('.tilt-card').forEach(card => {
            card.addEventListener('mousemove', e => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const rotX = ((y - cy) / cy) * -9.5;
                const rotY = ((x - cx) / cx) * 9.5;

                card.style.transform = `perspective(1000px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) scale3d(1.02, 1.02, 1.02)`;

                const glare = card.querySelector('.card-glare');
                if (glare) {
                    const gx = (x / rect.width) * 100;
                    const gy = (y / rect.height) * 100;
                    glare.style.background = `radial-gradient(circle at ${gx.toFixed(1)}% ${gy.toFixed(1)}%, rgba(255,255,255,0.45) 0%, rgba(221,208,255,0.18) 35%, transparent 70%)`;
                }
            });

            card.addEventListener('mouseleave', () => {
                card.style.transition = 'transform 0.55s cubic-bezier(0.16,1,0.3,1), box-shadow 0.3s ease';
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
                setTimeout(() => { card.style.transition = ''; }, 550);
            });
        });

        // ── 7. MULTI-LAYER HERO COUNTER-PARALLAX ──
        const heroSection = document.querySelector('.hero');
        if (heroSection) {
            heroSection.addEventListener('mousemove', e => {
                const rect = heroSection.getBoundingClientRect();
                const nx = (e.clientX - rect.left) / rect.width - 0.5;
                const ny = (e.clientY - rect.top) / rect.height - 0.5;

                document.querySelectorAll('.blob').forEach((b, i) => {
                    const depth = (i + 1) * 14;
                    b.style.transform = `translate(${nx * depth}px, ${ny * depth}px)`;
                });

                document.querySelectorAll('.hero-right .hcard').forEach((c, i) => {
                    const speed = (i % 2 === 0 ? 1 : -1) * (10 + i * 5);
                    c.style.transform = `translate(${nx * speed}px, ${ny * speed}px)`;
                });
            });

            heroSection.addEventListener('mouseleave', () => {
                document.querySelectorAll('.hero-right .hcard, .blob').forEach(el => {
                    el.style.transform = '';
                });
            });
        }

        // ── 7.5 STUDIO AIRWAYS TICKET SCANNER & AIRPLANE WINDOW SLIDE CAROUSEL ──
        const ticketPassChips = document.querySelectorAll('.ticket-pass-chip, .hangar-chip');
        const hangarPad       = document.getElementById('hangarLaunchpad');
        const planeActor      = document.getElementById('supersonicActor');
        const flightTrailPath = document.getElementById('flightTrailPath');
        const shockwaveRing   = document.getElementById('portalShockwaveRing');
        const cinemaPortal    = document.getElementById('cinemaPortal');
        const portalCloseBtn  = document.getElementById('portalCloseBtn');
        const portalGhostBtn  = document.getElementById('portalReturnGhost');
        const cabinTabs       = document.querySelectorAll('.cabin-tab-btn, .portal-tab-btn');
        const stubSeatVal     = document.getElementById('stubSeatVal');

        // Carousel DOM elements
        const carouselTrack     = document.getElementById('carouselTrack');
        const carouselViewport  = document.getElementById('carouselViewport');
        const carouselPrevBtn   = document.getElementById('carouselPrevBtn');
        const carouselNextBtn   = document.getElementById('carouselNextBtn');
        const carouselDotsBar   = document.getElementById('carouselDotsBar');
        const inflightCatIcon   = document.getElementById('inflightCatIcon');
        const inflightCatName   = document.getElementById('inflightCatName');
        const inflightCounter   = document.getElementById('inflightSlideCounter');

        let isFlightRunning = false;
        let activeTicketDrag = null;
        let currentCategorySlug = 'design-graphic';
        let currentSlideIndex = 0;
        let activeSlides = [];

        // Rich Curated Project Showcase per Category
        const inflightDatabase = {
            'design-graphic': {
                name: 'Design Graphic',
                icon: '',
                desc: 'Handcrafted brand identities, bespoke typography systems, tactile packaging & editorial layouts.',
                slides: [
                    {
                        title: 'Bloom Studio Brand Identity System',
                        sub: 'Brand Identity & Guidelines',
                        desc: 'Complete corporate visual identity, foil-stamped stationery, and modular design token system.',
                        img: 'https://images.unsplash.com/photo-1600132806370-bf17e65e942f?q=80&w=800&auto=format&fit=crop',
                        tag: 'BRANDING',
                        tools: ['Figma', 'Illustrator', 'Print Lab']
                    },
                    {
                        title: 'Neue Helvetica Experimental Poster',
                        sub: 'Typography & Layout',
                        desc: 'Swiss brutalist typographic exploration with kinetic type specimens and bespoke grids.',
                        img: 'https://images.unsplash.com/photo-1541701494587-cb58502866ab?q=80&w=800&auto=format&fit=crop',
                        tag: 'POSTER',
                        tools: ['InDesign', 'Photoshop', 'Risograph']
                    },
                    {
                        title: 'Kyoto Botanical Packaging Series',
                        sub: 'Packaging & Tactile Print',
                        desc: 'Tactile cosmetic packaging with organic Japanese patterns, debossed kraft paper, and metallic ink.',
                        img: 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=800&auto=format&fit=crop',
                        tag: 'PACKAGING',
                        tools: ['Illustrator', '3D Mockup', 'Craft Paper']
                    },
                    {
                        title: 'Kinfolk Minimalist Editorial Mag',
                        sub: 'Editorial Design & Curation',
                        desc: 'Clean editorial grid system, negative space balance, serif typography, and tactile photography.',
                        img: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=800&auto=format&fit=crop',
                        tag: 'EDITORIAL',
                        tools: ['InDesign', 'Lightroom', 'Editorial Grid']
                    },
                    {
                        title: 'Chromatics Fluid Risograph Prints',
                        sub: 'Art Direction & Printmaking',
                        desc: 'Vibrant neon risograph experiments and fluid gradient blends printed on handmade cotton stock.',
                        img: 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?q=80&w=800&auto=format&fit=crop',
                        tag: 'ART DIRECTION',
                        tools: ['Riso Print', 'Halftone Engine', 'Color Theory']
                    },
                    {
                        title: 'Monolith Architectural Monograph',
                        sub: 'Book Design & Curation',
                        desc: 'Hardcover architecture monograph with custom slipcase, blind deboss, and silver foil inlay.',
                        img: 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=800&auto=format&fit=crop',
                        tag: 'BOOK CRAFT',
                        tools: ['Custom Binding', 'Monochrome Grids', 'Silver Foil']
                    }
                ]
            },
            'uiux-designer': {
                name: 'UI/UX Designer',
                icon: '',
                desc: 'Tactile design systems, high-converting interfaces, micro-interactions & intuitive user experiences.',
                slides: [
                    {
                        title: 'Aetheria Mindfulness Journaling OS',
                        sub: 'Mobile App (iOS / iPadOS)',
                        desc: 'Mindful reflection experience with ambient spatial soundscapes and tactile sleep ring tracking.',
                        img: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800&auto=format&fit=crop',
                        tag: 'MOBILE APP',
                        tools: ['Figma', 'Protopie', 'iOS Human Interface']
                    },
                    {
                        title: 'F1 Telemetry Pro Racing Dashboard',
                        sub: 'Desktop Analytics Platform',
                        desc: 'Real-time telemetry interface, tire degradation curves, spatial lap comparison, and live audio radio.',
                        img: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=800&auto=format&fit=crop',
                        tag: 'DASHBOARD',
                        tools: ['Figma', 'Design System', 'Data Viz']
                    },
                    {
                        title: 'FinFlow Crypto Wealth Mobile Suite',
                        sub: 'Fintech & Digital Assets',
                        desc: 'Neumorphic dark mode asset manager, virtual cards, instant staking, and biometric vault.',
                        img: 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44?q=80&w=800&auto=format&fit=crop',
                        tag: 'FINTECH',
                        tools: ['Figma', 'Micro-Interactions', 'Security UX']
                    },
                    {
                        title: 'Prism Multi-Brand Token System',
                        sub: 'Enterprise Design System',
                        desc: 'Figma token architecture, semantic color scales, accessibility audits, and auto-layout library.',
                        img: 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?q=80&w=800&auto=format&fit=crop',
                        tag: 'DESIGN SYSTEM',
                        tools: ['Tokens Studio', 'Figma Variables', 'WCAG AAA']
                    },
                    {
                        title: 'Lumina Smart Home Ambient Hub',
                        sub: 'Tablet & Smart Display UI',
                        desc: 'Frosted glass widgets, spatial room audio sliders, lighting presets, and climate automation.',
                        img: 'https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=800&auto=format&fit=crop',
                        tag: 'SMART HOME',
                        tools: ['Glassmorphism', 'IoT UX', 'Spatial Audio']
                    },
                    {
                        title: 'Hyperion AI Creative Workflow Studio',
                        sub: 'SaaS Platform Interface',
                        desc: 'Infinite node canvas, prompt chain builder, canvas layers, and real-time shader renderer.',
                        img: 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?q=80&w=800&auto=format&fit=crop',
                        tag: 'SAAS WEB',
                        tools: ['Node Canvas', 'Dark Mode UI', 'Figma']
                    }
                ]
            },
            'web-front-end-developer': {
                name: 'Web Front-End Developer',
                icon: '',
                desc: 'Kinetic physics, WebGL shader experiences, high-performance creative web apps & fluid interactions.',
                slides: [
                    {
                        title: 'Lando Norris Telemetry Experience',
                        sub: 'Interactive Web & 60 FPS Physics',
                        desc: 'Parabolic fanned deck physics, Apple fluid momentum scroll, and WebGL cursor spotlight.',
                        img: 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?q=80&w=800&auto=format&fit=crop',
                        tag: 'KINETIC WEB',
                        tools: ['Vanilla JS', 'GSAP', 'WebGL / Canvas']
                    },
                    {
                        title: 'Kinetic 3D Origami Air-Deck',
                        sub: '3D CSS Transforms & Web Audio',
                        desc: 'Aerodynamic flight physics, SVG trajectory trail, and circular portal zoom with binaural audio.',
                        img: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=800&auto=format&fit=crop',
                        tag: '3D PHYSICS',
                        tools: ['CSS 3D Engine', 'Web Audio API', 'Lenis']
                    },
                    {
                        title: 'Liquid Mesh Gradient Shader Engine',
                        sub: 'WebGL / GLSL Shaders',
                        desc: 'Dynamic fluid simulation responding to pointer gravity and multi-point atmospheric vortices.',
                        img: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=800&auto=format&fit=crop',
                        tag: 'SHADERS',
                        tools: ['Three.js', 'GLSL Fragment', 'GPU Shaders']
                    },
                    {
                        title: 'Minimalist Architectural Studio Web',
                        sub: 'Creative Portfolio Experience',
                        desc: 'Bespoke smooth momentum scroll, magnetic button physics, dark mode, and editorial typography.',
                        img: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800&auto=format&fit=crop',
                        tag: 'PORTFOLIO',
                        tools: ['Laravel', 'Tailwind', 'Barba.js']
                    },
                    {
                        title: 'Supersonic E-Commerce Checkout',
                        sub: 'Full-Stack Web Architecture',
                        desc: 'Headless cart architecture, instant optimistic mutations, stripe integration, and 99 PageSpeed.',
                        img: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800&auto=format&fit=crop',
                        tag: 'FULL STACK',
                        tools: ['Laravel 11', 'Alpine.js', 'Stripe']
                    },
                    {
                        title: 'Web Audio Synthesizer Studio',
                        sub: 'Web Audio API Synth Engine',
                        desc: 'Real-time harmonic oscillator synthesis, ADSR envelopes, waveform visualizer, and haptic sliders.',
                        img: 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=800&auto=format&fit=crop',
                        tag: 'AUDIO ENGINE',
                        tools: ['Web Audio API', 'Canvas API', 'TypeScript']
                    }
                ]
            }
        };

        function getCategoryData(slug) {
            if (inflightDatabase[slug]) return inflightDatabase[slug];
            if (slug.includes('graphic') || slug.includes('design')) return inflightDatabase['design-graphic'];
            if (slug.includes('ui') || slug.includes('ux')) return inflightDatabase['uiux-designer'];
            if (slug.includes('web') || slug.includes('dev')) return inflightDatabase['web-front-end-developer'];
            return inflightDatabase['design-graphic'];
        }

        // Render In-Flight Slide Carousel
        function renderInflightCarousel(slug) {
            if (!carouselTrack || !carouselDotsBar) return;
            const data = getCategoryData(slug);
            currentCategorySlug = slug;
            currentSlideIndex = 0;
            activeSlides = data.slides || [];

            if (inflightCatIcon) inflightCatIcon.textContent = data.icon;
            if (inflightCatName) inflightCatName.textContent = data.name;

            // Sync IFE Category Tabs
            cabinTabs.forEach(tab => {
                const tabSlug = tab.dataset.slug;
                if (tabSlug === slug || (slug.includes('graphic') && tabSlug.includes('graphic')) || (slug.includes('ui') && tabSlug.includes('ui')) || (slug.includes('web') && tabSlug.includes('web'))) {
                    tab.classList.add('is-active');
                } else {
                    tab.classList.remove('is-active');
                }
            });

            // Build Slide Cards
            let trackHtml = '';
            activeSlides.forEach((slide, i) => {
                const toolsHtml = (slide.tools || []).map(t => `<span class="slide-tool-chip">${t}</span>`).join('');
                trackHtml += `
                    <div class="inflight-slide ${i === 0 ? 'is-active' : ''}" data-index="${i}">
                        <div class="slide-visual-box">
                            <img src="${slide.img}" alt="${slide.title}" class="slide-img" loading="lazy">
                            <div class="slide-visual-overlay">
                                <span class="slide-tag-pill">✦ ${slide.tag || 'SHOWCASE'}</span>
                            </div>
                        </div>
                        <div class="slide-info-panel">
                            <span class="slide-domain-tag">${slide.sub || 'CURATED CRAFT'}</span>
                            <h3 class="slide-title">${slide.title}</h3>
                            <p class="slide-desc">${slide.desc}</p>
                            <div class="slide-tools-row">
                                ${toolsHtml}
                            </div>
                            <div class="slide-cta-row">
                                <a href="${slide.url || '{{ route('landing.portfolio') }}'}" class="slide-cta-btn">
                                    <span>Explore Project ↗</span>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });
            carouselTrack.innerHTML = trackHtml;

            // Build Pagination Dots
            let dotsHtml = '';
            activeSlides.forEach((_, i) => {
                dotsHtml += `<button class="carousel-dot ${i === 0 ? 'is-active' : ''}" data-index="${i}" aria-label="Go to slide ${i + 1}"></button>`;
            });
            carouselDotsBar.innerHTML = dotsHtml;

            // Add dot click listeners
            carouselDotsBar.querySelectorAll('.carousel-dot').forEach(dot => {
                dot.addEventListener('click', () => {
                    const idx = parseInt(dot.dataset.index, 10);
                    goToSlide(idx);
                });
            });

            updateSlideDisplay();
        }

        function updateSlideDisplay() {
            const slides = carouselTrack.querySelectorAll('.inflight-slide');
            const dots   = carouselDotsBar.querySelectorAll('.carousel-dot');

            slides.forEach((slide, i) => {
                slide.classList.remove('is-active', 'is-prev');
                if (i === currentSlideIndex) {
                    slide.classList.add('is-active');
                } else if (i < currentSlideIndex) {
                    slide.classList.add('is-prev');
                }
            });

            dots.forEach((dot, i) => {
                if (i === currentSlideIndex) {
                    dot.classList.add('is-active');
                } else {
                    dot.classList.remove('is-active');
                }
            });

            if (inflightCounter && activeSlides.length > 0) {
                const cur = String(currentSlideIndex + 1).padStart(2, '0');
                const tot = String(activeSlides.length).padStart(2, '0');
                inflightCounter.textContent = `${cur} / ${tot}`;
            }
        }

        function goToSlide(index) {
            if (activeSlides.length === 0) return;
            if (index < 0) index = activeSlides.length - 1;
            if (index >= activeSlides.length) index = 0;
            currentSlideIndex = index;
            playSfx(880 + (currentSlideIndex * 60), 'sine', 0.04);
            updateSlideDisplay();
        }

        function nextSlide() { goToSlide(currentSlideIndex + 1); }
        function prevSlide() { goToSlide(currentSlideIndex - 1); }

        if (carouselNextBtn) carouselNextBtn.addEventListener('click', nextSlide);
        if (carouselPrevBtn) carouselPrevBtn.addEventListener('click', prevSlide);

        // Touch & Pointer Swipe on Carousel Viewport
        if (carouselViewport) {
            let startX = 0;
            let isSwiping = false;

            carouselViewport.addEventListener('touchstart', e => {
                if (e.touches.length === 1) {
                    startX = e.touches[0].clientX;
                    isSwiping = true;
                }
            }, { passive: true });

            carouselViewport.addEventListener('touchend', e => {
                if (!isSwiping || e.changedTouches.length === 0) return;
                const deltaX = e.changedTouches[0].clientX - startX;
                if (Math.abs(deltaX) > 40) {
                    if (deltaX < 0) nextSlide();
                    else prevSlide();
                }
                isSwiping = false;
            }, { passive: true });
        }

        // Keyboard navigation for slides
        window.addEventListener('keydown', e => {
            if (cinemaPortal && cinemaPortal.classList.contains('is-active')) {
                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    nextSlide();
                } else if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    prevSlide();
                }
            }
        });

        // Fast In-Flight Category Tab switcher
        cabinTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const slug = tab.dataset.slug;
                if (slug && slug !== currentCategorySlug) {
                    playSfx(1200, 'triangle', 0.05);
                    renderInflightCarousel(slug);
                }
            });
        });

        // ── FLIGHT TICKET INTERACTIONS ──
        ticketPassChips.forEach(chip => {
            // Hover preview on ticket stub (live destination & works count)
            chip.addEventListener('mouseenter', () => {
                const seat  = chip.dataset.seat || 'FIRST CLASS';
                const name  = chip.dataset.name || 'ARCHIVE';
                const count = parseInt(chip.dataset.count || '0', 10);
                if (stubSeatVal) stubSeatVal.textContent = seat;
                const destEl  = document.getElementById('stubDestVal');
                const worksEl = document.getElementById('stubWorksVal');
                if (destEl)  destEl.textContent  = name.toUpperCase();
                if (worksEl) worksEl.textContent = count > 0 ? `${count} PROJECTS` : 'CURATED ARCHIVE';
            });

            // 1-Click flight takeoff
            chip.addEventListener('click', e => {
                e.preventDefault();
                const slug = chip.dataset.slug || 'design-graphic';
                triggerFlightTakeoff(slug, chip);
            });

            // HTML5 Drag
            chip.addEventListener('dragstart', e => {
                activeTicketDrag = chip;
                chip.classList.add('is-dragging');
                e.dataTransfer.setData('text/plain', chip.dataset.slug || 'design-graphic');
                e.dataTransfer.effectAllowed = 'copyMove';
                playSfx(950, 'sine', 0.04);
            });

            chip.addEventListener('dragend', () => {
                chip.classList.remove('is-dragging');
                activeTicketDrag = null;
                if (hangarPad) hangarPad.classList.remove('is-targeted');
            });
        });

        // Validation Scanner & Takeoff Runway Drop Zone
        if (hangarPad) {
            hangarPad.addEventListener('dragover', e => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'copy';
                hangarPad.classList.add('is-targeted');
            });

            hangarPad.addEventListener('dragleave', () => {
                hangarPad.classList.remove('is-targeted');
            });

            hangarPad.addEventListener('drop', e => {
                e.preventDefault();
                hangarPad.classList.remove('is-targeted');
                const slug = e.dataTransfer.getData('text/plain') || (activeTicketDrag ? activeTicketDrag.dataset.slug : 'design-graphic');
                const originEl = activeTicketDrag || ticketPassChips[0] || hangarPad;
                triggerFlightTakeoff(slug, originEl);
            });

            // Direct click on scanner launches first craft or active
            hangarPad.addEventListener('click', () => {
                const firstChip = ticketPassChips[0];
                const slug = firstChip ? (firstChip.dataset.slug || 'design-graphic') : 'design-graphic';
                triggerFlightTakeoff(slug, firstChip || hangarPad);
            });
        }

        // ── 3D SUPERSONIC PAPER AIRPLANE FLIGHT TRAJECTORY ──
        function triggerFlightTakeoff(slug, originElement) {
            if (isFlightRunning) return;
            isFlightRunning = true;

            playSfx(620, 'sine', 0.06);

            // Tear off the right-side boarding pass stub physically
            const stubEl = document.getElementById('ticketStub');
            if (stubEl) stubEl.classList.add('is-torn');

            const targetUrl  = (originElement && originElement.dataset.categoryUrl)
                ? originElement.dataset.categoryUrl
                : (`{{ route('landing.portfolio') }}?category=` + encodeURIComponent(slug));
            const targetName = (originElement && originElement.dataset.name)
                ? originElement.dataset.name
                : slug.replace(/-/g, ' ').toUpperCase();
            const targetCount = parseInt((originElement && originElement.dataset.count) || '0', 10);

            const originRect = originElement ? originElement.getBoundingClientRect() : { left: window.innerWidth / 2, top: window.innerHeight / 2, width: 40, height: 40 };
            const startX = originRect.left + (originRect.width / 2);
            const startY = originRect.top + (originRect.height / 2);
            const screenCenterX = window.innerWidth / 2;
            const screenCenterY = window.innerHeight / 2;

            if (planeActor) {
                planeActor.style.opacity = '1';
                const paperFlightAnimation = planeActor.animate([
                    {
                        offset: 0,
                        transform: `translate3d(${startX - 45}px, ${startY - 45}px, 0px) rotateX(25deg) rotateY(-30deg) rotateZ(-28deg) scale(0.65)`,
                        opacity: 1
                    },
                    {
                        offset: 0.45,
                        transform: `translate3d(${window.innerWidth * 0.28 - 45}px, ${window.innerHeight * 0.22 - 45}px, 180px) rotateX(30deg) rotateY(50deg) rotateZ(24deg) scale(1.35)`,
                        opacity: 1
                    },
                    {
                        offset: 1,
                        transform: `translate3d(${screenCenterX - 45}px, ${screenCenterY - 45}px, 0px) rotateX(0deg) rotateY(0deg) rotateZ(0deg) scale(1.9)`,
                        opacity: 0
                    }
                ], {
                    duration: 850,
                    easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                    fill: 'forwards'
                });
                paperFlightAnimation.onfinish = () => { planeActor.style.opacity = '0'; };
            }

            // Expand circular teleport curtain & fly straight to /portfolio?category=...
            const curtain = document.getElementById('flightTeleportCurtain');
            const destTitle = document.getElementById('teleportDestTitle');
            const destSub = document.getElementById('teleportDestSub');
            if (destTitle) destTitle.textContent = targetName;
            if (destSub) destSub.textContent = targetCount > 0
                ? `Landing at ${targetCount} curated works…`
                : 'Landing at curated archive…';

            setTimeout(() => {
                playSfx(1350, 'triangle', 0.06);
                if (curtain) curtain.classList.add('is-active');
            }, 420);

            setTimeout(() => {
                window.location.href = targetUrl;
            }, 1050);
        }

        // Reset ticket state if user navigates back via browser Back button
        window.addEventListener('pageshow', () => {
            isFlightRunning = false;
            document.getElementById('ticketStub')?.classList.remove('is-torn');
            document.getElementById('flightTeleportCurtain')?.classList.remove('is-active');
        });

        // Open Airplane Window with Center Circular Expansion
        function openAirplaneWindowPortal(slug, centerX, centerY) {
            if (shockwaveRing) {
                shockwaveRing.style.opacity = '1';
                shockwaveRing.animate([
                    { transform: 'translate(-50%, -50%) scale(0.2)', opacity: 1 },
                    { transform: 'translate(-50%, -50%) scale(5.5)', opacity: 0 }
                ], { duration: 700, easing: 'cubic-bezier(0.16, 1, 0.3, 1)', fill: 'forwards' }).onfinish = () => {
                    shockwaveRing.style.opacity = '0';
                };
            }

            renderInflightCarousel(slug);

            if (cinemaPortal) {
                cinemaPortal.style.setProperty('--portal-cx', centerX + 'px');
                cinemaPortal.style.setProperty('--portal-cy', centerY + 'px');
                cinemaPortal.classList.add('is-active');

                if (typeof lenis !== 'undefined' && lenis) {
                    try { lenis.stop(); } catch(err) {}
                }
            }

            playSfx(1750, 'sine', 0.05);
        }

        // Exit Airplane Window (Circular contraction back into ticket scanner)
        function closeAirplaneWindowPortal() {
            if (!cinemaPortal || !cinemaPortal.classList.contains('is-active')) return;

            playSfx(880, 'sine', 0.06);
            cinemaPortal.classList.remove('is-active');

            if (typeof lenis !== 'undefined' && lenis) {
                try { lenis.start(); } catch(err) {}
            }

            setTimeout(() => {
                isFlightRunning = false;
            }, 850);
        }

        if (portalCloseBtn) portalCloseBtn.addEventListener('click', closeAirplaneWindowPortal);
        if (portalGhostBtn) portalGhostBtn.addEventListener('click', closeAirplaneWindowPortal);
        window.addEventListener('keydown', e => {
            if (e.key === 'Escape' && cinemaPortal && cinemaPortal.classList.contains('is-active')) {
                closeAirplaneWindowPortal();
            }
        });

        // ── 7.6 SECTION-SPECIFIC BACKGROUND SPOTLIGHT GRID (WORKS SECTION) ──
        const worksSec = document.querySelector('.works-section');
        if (worksSec) {
            worksSec.addEventListener('mousemove', e => {
                const rect = worksSec.getBoundingClientRect();
                const mx = e.clientX - rect.left;
                const my = e.clientY - rect.top;
                worksSec.style.setProperty('--works-mx', mx.toFixed(1) + 'px');
                worksSec.style.setProperty('--works-my', my.toFixed(1) + 'px');
            }, { passive: true });
        }

        // ── 8. DRAGGABLE CHIPS PLAYGROUND (WITH SPRING BOUNCE) ──
        document.querySelectorAll('.hpill, .stag').forEach(chip => {
            let dragging = false;
            let startX = 0, startY = 0;
            let curX = 0, curY = 0;

            chip.addEventListener('pointerdown', e => {
                dragging = true;
                startX = e.clientX - curX;
                startY = e.clientY - curY;
                chip.setPointerCapture(e.pointerId);
                chip.style.zIndex = '60';
                chip.style.boxShadow = '0 12px 28px rgba(167, 139, 239, 0.35)';
                chip.style.transition = 'none';
                playSfx(1350, 'sine', 0.03);
            });

            chip.addEventListener('pointermove', e => {
                if (!dragging) return;
                curX = e.clientX - startX;
                curY = e.clientY - startY;
                chip.style.transform = `translate(${curX.toFixed(1)}px, ${curY.toFixed(1)}px) rotate(${(curX * 0.07).toFixed(1)}deg) scale(1.08)`;
            });

            const stopDrag = e => {
                if (!dragging) return;
                dragging = false;
                try { chip.releasePointerCapture(e.pointerId); } catch(err) {}
                chip.style.transition = 'transform 0.65s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease';
                chip.style.transform = 'translate(0px, 0px) rotate(0deg) scale(1)';
                chip.style.boxShadow = '';
                chip.style.zIndex = '';
                curX = 0;
                curY = 0;
                playSfx(880, 'sine', 0.04);
            };

            chip.addEventListener('pointerup', stopDrag);
            chip.addEventListener('pointercancel', stopDrag);
        });

        // ── 9. ODOMETER STATS COUNT-UP ANIMATION ──
        function animateOdometer(el) {
            const target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target)) return;
            const suffix = el.getAttribute('data-suffix') || '';
            const duration = 2200;
            const startTime = performance.now();

            function update(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                // Ease out cubic
                const ease = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(ease * target);
                el.textContent = current + suffix;
                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = target + suffix;
                }
            }
            requestAnimationFrame(update);
        }

        let statsActive = false;
        const statsObs = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (!statsActive) {
                        statsActive = true;
                        entry.target.querySelectorAll('.odometer').forEach(el => animateOdometer(el));
                    }
                } else {
                    statsActive = false;
                    entry.target.querySelectorAll('.odometer').forEach(el => {
                        const suffix = el.getAttribute('data-suffix') || '';
                        el.textContent = '0' + suffix;
                    });
                }
            });
        }, { threshold: 0.25, rootMargin: '-10% 0px -15% 0px' });

        const statsSec = document.querySelector('.stats-trio');
        if (statsSec) statsObs.observe(statsSec);

        // ── 10. BUTTER-SMOOTH TRUE BI-DIRECTIONAL STAGGERED SCROLL REVEAL OBSERVER (ATAS <-> BAWAH) ──
        const revealItems = document.querySelectorAll('.reveal-item');
        const revObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('in');
                } else {
                    const rect = e.boundingClientRect;
                    if (rect.top > window.innerHeight + 40) {
                        e.target.classList.remove('from-top');
                        e.target.classList.remove('in');
                    } else if (rect.bottom < -40) {
                        e.target.classList.add('from-top');
                        e.target.classList.remove('in');
                    }
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

        revealItems.forEach(r => {
            const rect = r.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.94 && rect.bottom > 0) {
                r.classList.add('in');
            } else if (rect.bottom <= 0) {
                r.classList.add('from-top');
            }
            revObs.observe(r);
        });

    })();
    


    
        // ═════════════════════════════════════════════════════════════════════
        // OUT-OF-THE-BOX KINETIC TYPOGRAPHY & INTERACTIVE DESK COLLAGE ENGINE
        // ═════════════════════════════════════════════════════════════════════
        
        // ── A. 3D CYLINDRICAL WORD TUMBLER / FLIPPER ──
        const wordTumbler     = document.getElementById('wordTumbler');
        const tumblerTrack    = document.getElementById('tumblerTrack');
        const tumblerFlipBtn  = document.getElementById('tumblerFlipBtn');
        const tumblerWords    = document.querySelectorAll('.tumbler-word');
        let currentTumblerIdx = 0;
        let tumblerInterval   = null;

        function flipTumbler(direction = 1) {
            if (!tumblerTrack || tumblerWords.length === 0) return;
            currentTumblerIdx = (currentTumblerIdx + direction + tumblerWords.length) % tumblerWords.length;
            const singleH = tumblerWords[0].offsetHeight || 72;
            tumblerTrack.style.transform = `translateY(-${currentTumblerIdx * singleH}px)`;
            
            // Audio chime
            playSfx(1150 + (currentTumblerIdx * 120), 'triangle', 0.06);

            // Pulse badge
            if (wordTumbler) {
                wordTumbler.style.transform = 'scale(1.08)';
                setTimeout(() => { if (wordTumbler) wordTumbler.style.transform = ''; }, 260);
            }
        }

        if (wordTumbler) wordTumbler.addEventListener('click', () => { flipTumbler(1); resetTumblerTimer(); });
        if (tumblerFlipBtn) tumblerFlipBtn.addEventListener('click', (e) => { e.stopPropagation(); flipTumbler(1); resetTumblerTimer(); });

        function resetTumblerTimer() {
            if (tumblerInterval) clearInterval(tumblerInterval);
            tumblerInterval = setInterval(() => { flipTumbler(1); }, 3400);
        }
        resetTumblerTimer();

        // ── B. SPATIAL 3D MOUSE PERSPECTIVE ON HEADLINE ──
        const heroTitleStage   = document.getElementById('heroTitleStage');
        const heroKineticTitle = document.getElementById('heroKineticTitle');
        if (heroTitleStage && heroKineticTitle) {
            heroTitleStage.addEventListener('mousemove', (e) => {
                const rect = heroTitleStage.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                heroKineticTitle.style.transform = `rotateY(${x * 12}deg) rotateX(${-y * 10}deg) translateZ(16px)`;
            });
            heroTitleStage.addEventListener('mouseleave', () => {
                heroKineticTitle.style.transform = 'rotateY(0deg) rotateX(0deg) translateZ(0px)';
            });
        }

        // ── C. KINETIC CHARACTER SOUND & WAVE ──
        document.querySelectorAll('.k-char').forEach((char, idx) => {
            char.addEventListener('mouseenter', () => {
                playSfx(520 + (idx * 45), 'sine', 0.035);
            });
        });

        // ── D. DRAGGABLE DESK COLLAGE OBJECTS (PHYSICAL DESK PLAY) ──
        const heroCollageStage = document.getElementById('heroCollageStage');
        const collageObjs      = document.querySelectorAll('.collage-obj');
        const flashOverlay     = document.getElementById('cameraFlashOverlay');

        collageObjs.forEach(obj => {
            let isDragging = false;
            let startX = 0, startY = 0;
            let initialLeft = 0, initialTop = 0;
            let hasMoved = false;

            obj.addEventListener('pointerdown', (e) => {
                // Don't drag if secondary click
                if (e.button !== 0) return;
                isDragging = true;
                hasMoved = false;
                startX = e.clientX;
                startY = e.clientY;

                // Capture current visual bounding box
                const rect = obj.getBoundingClientRect();
                const stageRect = heroCollageStage.getBoundingClientRect();
                initialLeft = rect.left - stageRect.left;
                initialTop  = rect.top  - stageRect.top;

                obj.classList.add('is-dragging');
                obj.setPointerCapture(e.pointerId);
                playSfx(820, 'sine', 0.03);
            });

            obj.addEventListener('pointermove', (e) => {
                if (!isDragging) return;
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
                    hasMoved = true;
                }
                
                // Direct translate with cursor
                obj.style.left = `${initialLeft + dx}px`;
                obj.style.top  = `${initialTop  + dy}px`;
                obj.style.right = 'auto';
                obj.style.bottom = 'auto';
            });

            obj.addEventListener('pointerup', (e) => {
                if (!isDragging) return;
                isDragging = false;
                obj.classList.remove('is-dragging');
                try { obj.releasePointerCapture(e.pointerId); } catch(err){}

                if (hasMoved) {
                    // Object was rearranged by user!
                    playSfx(620, 'triangle', 0.05);
                } else {
                    // Pure Click Trigger -> Special Object Power!
                    triggerObjectPower(obj);
                }
            });

            obj.addEventListener('pointercancel', () => {
                isDragging = false;
                obj.classList.remove('is-dragging');
            });
        });

        // ── E. OBJECT CLICK -> OPEN REAL WORK DETAIL ──
        function triggerObjectPower(obj) {
            const url = obj.dataset.url;
            if (url) {
                playSfx(950, 'triangle', 0.04);
                window.location.href = url;
                return;
            }
            const slug = obj.dataset.slug || 'design-graphic';
            window.location.href = `{{ route('landing.portfolio') }}?category=` + encodeURIComponent(slug);
        }

        // ── F. LENIS SCROLL OUTWARD PARALLAX ("SLIDE OUT DIKIT TAPI GAK MENYELURUH") ──
        function updateCollageParallax(scrollY) {
            if (!heroCollageStage || collageObjs.length === 0) return;
            const heroHeight = heroCollageStage.offsetHeight || window.innerHeight;
            const progress = Math.min(1.0, Math.max(0, scrollY / (heroHeight * 0.75)));
            
            // "slide out dikit tapi gak sepenuhnya menghilang"
            // Opacity gently goes from 1.0 down to 0.58
            const opacity = 1.0 - (progress * 0.42);

            collageObjs.forEach(obj => {
                if (obj.classList.contains('is-dragging')) return;
                const driftX = (parseFloat(obj.dataset.driftX) || 0) * progress;
                const driftY = (parseFloat(obj.dataset.driftY) || 0) * progress;
                const driftRot = (parseFloat(obj.dataset.driftRot) || 0) * progress;

                obj.style.setProperty('--scroll-tx', driftX.toFixed(1) + 'px');
                obj.style.setProperty('--scroll-ty', driftY.toFixed(1) + 'px');
                obj.style.setProperty('--scroll-rot', driftRot.toFixed(1) + 'deg');
                obj.style.setProperty('--scroll-opacity', opacity.toFixed(2));
            });
        }

        updateCollageParallax(window.scrollY || 0);

        if (typeof lenis !== 'undefined') {
            lenis.on('scroll', (e) => {
                updateCollageParallax(e.scroll || window.scrollY);
            });
        } else {
            window.addEventListener('scroll', () => {
                updateCollageParallax(window.scrollY);
            }, { passive: true });
        }

    
        // ── WORD MORPH INLINE ENGINE ──
        const wordMorphEl = document.getElementById('wordMorphInline');
        const morphWords = ['matter.', 'fly.', 'resonate.', 'spark.', 'delight.'];
        let morphIdx = 0;

        function cycleWordMorph() {
            if (!wordMorphEl) return;
            morphIdx = (morphIdx + 1) % morphWords.length;
            wordMorphEl.style.opacity = '0';
            wordMorphEl.style.transform = 'translateY(8px) scale(0.92)';

            setTimeout(() => {
                wordMorphEl.textContent = morphWords[morphIdx];
                wordMorphEl.style.opacity = '1';
                wordMorphEl.style.transform = 'translateY(0) scale(1)';
                playSfx(980 + (morphIdx * 80), 'triangle', 0.04);
            }, 250);
        }

        if (wordMorphEl) {
            wordMorphEl.addEventListener('click', cycleWordMorph);
            setInterval(cycleWordMorph, 3200);
        }

    </script>

@include('components.landing.artwork-guard')
</body>
</html>