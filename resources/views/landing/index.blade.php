{{-- resources/views/landing/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Creative portfolio — Graphic Design, Motion, Video, UI/UX & Web Development.">
    <title>Creative Portfolio</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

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

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--dark);
            overflow-x: hidden;
            cursor: none;
        }

        /* ─────────────────────────────────────────
           CUSTOM CURSOR
        ───────────────────────────────────────── */
        .cursor {
            position: fixed;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: transform 0.1s;
            mix-blend-mode: multiply;
        }

        .cursor-ring {
            position: fixed;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1.5px solid rgba(167, 139, 239, 0.5);
            pointer-events: none;
            z-index: 9998;
            transform: translate(-50%, -50%);
            transition: left 0.12s ease, top 0.12s ease,
                        width 0.2s ease, height 0.2s ease,
                        border-color 0.2s ease;
        }

        /* ─────────────────────────────────────────
           HERO
        ───────────────────────────────────────── */
        .hero {
            min-height: 100vh;
            padding: 80px 48px 60px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            align-items: center;
            position: relative;
            overflow: hidden;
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
            font-size: 16px;
            line-height: 1.75;
            color: var(--mid);
            max-width: 380px;
            margin: 28px 0 36px;
            font-weight: 400;
        }

        .hero-ctas { display: flex; gap: 14px; align-items: center; }

        .btn-primary {
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            padding: 16px 36px;
            border-radius: 100px;
            border: none;
            cursor: none;
            background: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
            background-size: 200% 200%;
            color: white;
            animation: gradShift 4s ease infinite;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 8px 32px rgba(155, 127, 232, 0.3);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 16px 48px rgba(155, 127, 232, 0.4);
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
            font-size: 16px;
            line-height: 1.8;
            color: var(--mid);
            margin-bottom: 36px;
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
            font-size: 16px;
            color: #6A5F88;
            line-height: 1.7;
            margin-bottom: 40px;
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
        footer {
            padding: 24px 48px;
            border-top: 1px solid rgba(167, 139, 239, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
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
            footer { padding: 20px 24px; flex-direction: column; gap: 16px; text-align: center; }
        }

        @media (max-width: 600px) {
            .works-bento { grid-template-columns: 1fr; }
            .wcard-span  { min-height: 260px; }
            .stats-trio  { grid-template-columns: repeat(3, 1fr); }
            .contact-h   { letter-spacing: -2px; }
        }
    </style>
</head>
<body>

    {{-- Custom cursor --}}
    <div class="cursor"      id="cur"  aria-hidden="true"></div>
    <div class="cursor-ring" id="ring" aria-hidden="true"></div>

    {{-- ── NAVBAR COMPONENT ── --}}
    @include('components.landing.navbar')

    {{-- ══════════════════════════════════════════
         HERO
    ══════════════════════════════════════════ --}}
    <section class="hero" aria-label="Hero section">
        <div class="blob blob1" aria-hidden="true"></div>
        <div class="blob blob2" aria-hidden="true"></div>
        <div class="blob blob3" aria-hidden="true"></div>
        <div class="blob blob4" aria-hidden="true"></div>

        {{-- Left copy --}}
        <div class="hero-left">
            <div class="hero-eyebrow">
                <div class="eyebrow-dot" aria-hidden="true"></div>
                Available for work · Jakarta, ID
            </div>

            <h1>
                Make it<br>
                <span class="line-italic">beautiful,</span><br>
                <span class="line-outline">make it</span><br>
                matter.
            </h1>

            <p class="hero-desc">
                Multi-disciplinary creative — graphic design, motion, video, UI/UX & web development.
                I turn ideas into things people actually feel.
            </p>

            <div class="hero-ctas">
                <a href="{{ route('landing.portfolio') }}" class="btn-primary">
                    See My Work ↗
                </a>
                <a href="#" class="btn-ghost">Download CV →</a>
            </div>
        </div>

        {{-- Right bento cards --}}
        <div class="hero-right" aria-hidden="true">
            <div class="hcard hcard-wide" style="background: linear-gradient(135deg, rgba(198,222,255,0.6), rgba(221,208,255,0.6)); min-height: 170px;">
                <div class="spin-ring"></div>
                <div class="breathe-outer">
                    <div class="breathe-mid">
                        <div class="breathe-core">52+<br>Projects</div>
                    </div>
                </div>
                <div class="hcard-label">Featured Work</div>
                <div class="hcard-title">Bloom Studio<br>Brand Identity</div>
                <div class="hpill-row">
                    <span class="hpill hp1">Graphic Design</span>
                    <span class="hpill hp3">2024</span>
                </div>
            </div>

            <div class="hcard" style="background: linear-gradient(135deg, rgba(255,214,236,0.55), rgba(255,227,200,0.55));">
                <div class="hcard-label">UI/UX</div>
                <div class="hcard-title">Serenity App</div>
                <div class="hcard-sub">Mindfulness journaling experience</div>
                <div class="hpill-row"><span class="hpill hp2">Figma</span></div>
            </div>

            <div class="hcard" style="background: linear-gradient(135deg, rgba(221,208,255,0.55), rgba(198,222,255,0.55));">
                <div class="hcard-label">Motion</div>
                <div class="hcard-title">FinFlow Explainer</div>
                <div class="hcard-sub">2D animated product story</div>
                <div class="hpill-row"><span class="hpill hp1">After Effects</span></div>
            </div>

            <div class="hcard hcard-wide" style="background: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 20px; padding: 20px 24px;">
                <div style="flex: 1;">
                    <div class="hcard-label">I work with</div>
                    <div class="hpill-row" style="margin-top: 0;">
                        <span class="hpill hp1">Figma</span>
                        <span class="hpill hp2">After Effects</span>
                        <span class="hpill hp3">Premiere</span>
                        <span class="hpill hp4">Illustrator</span>
                        <span class="hpill hp5">React</span>
                    </div>
                </div>
                <div style="font-family:'Syne',sans-serif; font-size:36px; font-weight:800;
                            background: linear-gradient(135deg,#A78BEF,#F0A8C8,#FFA870);
                            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
                            background-clip: text; white-space: nowrap;">
                    4+ yrs
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════
         MARQUEE STRIP
    ══════════════════════════════════════════ --}}
    <div class="marquee-wrap" aria-hidden="true">
        <div class="marquee-track">
            @php
                $items = [
                    ['label' => 'Graphic Design',    'dot' => 'md1'],
                    ['label' => 'Motion Graphic',    'dot' => 'md2'],
                    ['label' => 'Video Editing',     'dot' => 'md3'],
                    ['label' => 'UI / UX Design',    'dot' => 'md4'],
                    ['label' => 'Web Development',   'dot' => 'md1'],
                    ['label' => 'Brand Identity',    'dot' => 'md2'],
                    ['label' => 'Visual Storytelling','dot' => 'md3'],
                    ['label' => 'Creative Direction','dot' => 'md4'],
                ];
                $doubled = array_merge($items, $items);
            @endphp
            @foreach($doubled as $item)
                <div class="marquee-item">
                    <div class="mdot {{ $item['dot'] }}"></div>
                    {{ $item['label'] }}
                </div>
            @endforeach
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         FEATURED WORKS
    ══════════════════════════════════════════ --}}
    <section class="works-section reveal" aria-label="Featured works">
        <div class="section-head">
            <div>
                <div class="section-eyebrow">Selected Works</div>
                <div class="section-title">Things I've<br><em>crafted</em></div>
            </div>
            <a href="{{ route('landing.portfolio') }}" class="see-all">View all work →</a>
        </div>

        <div class="works-bento">
            {{-- Big card --}}
            <div class="wcard wcard-span">
                <div class="wcard-bg wbg1"></div>
                <div class="wcard-deco">
                    <div class="wcard-deco-inner">
                        <div class="wcard-deco-core">BRAND<br>ID</div>
                    </div>
                </div>
                <div class="wcard-inner">
                    <span class="wcat">Graphic Design · 2024</span>
                    <div class="wtitle">Bloom Studio — Full Brand Identity System</div>
                    <div class="wdesc">Logo, color language, type hierarchy, print & digital guidelines</div>
                </div>
                <div class="warrow">↗</div>
            </div>

            <div class="wcard">
                <div class="wcard-bg wbg2"></div>
                <div class="wcard-inner">
                    <span class="wcat">UI / UX</span>
                    <div class="wtitle">Serenity Journal App</div>
                    <div class="wdesc">Mindfulness + calm UX</div>
                </div>
                <div class="warrow">↗</div>
            </div>

            <div class="wcard">
                <div class="wcard-bg wbg3"></div>
                <div class="wcard-inner">
                    <span class="wcat">Video Edit</span>
                    <div class="wtitle">TechWave Product Launch</div>
                    <div class="wdesc">Cinematic 90s campaign</div>
                </div>
                <div class="warrow">↗</div>
            </div>

            <div class="wcard">
                <div class="wcard-bg wbg4"></div>
                <div class="wcard-inner">
                    <span class="wcat">Motion Graphic</span>
                    <div class="wtitle">FinFlow Explainer</div>
                    <div class="wdesc">2D animated onboarding</div>
                </div>
                <div class="warrow">↗</div>
            </div>

            <div class="wcard">
                <div class="wcard-bg wbg5"></div>
                <div class="wcard-inner">
                    <span class="wcat">Web Dev</span>
                    <div class="wtitle">Leafy Co. Landing Page</div>
                    <div class="wdesc">React + scroll animation</div>
                </div>
                <div class="warrow">↗</div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════
         ABOUT
    ══════════════════════════════════════════ --}}
    <section class="about-section reveal" aria-label="About">
        <div class="about-bg-text" aria-hidden="true">ABOUT</div>

        <div class="about-left">
            <div class="about-chip">✦ About me</div>
            <h2 class="about-h">Creative who<br>thinks in <em>systems</em></h2>
            <p class="about-body">
                I'm a multi-disciplinary designer and developer based in Jakarta.
                I don't just make things look good — I make sure they feel right,
                work right, and tell a story worth remembering.
            </p>
            <div class="stats-trio">
                <div class="sstat">
                    <div class="snum">52+</div>
                    <div class="slbl">Projects</div>
                </div>
                <div class="sstat">
                    <div class="snum">4+</div>
                    <div class="slbl">Years Exp.</div>
                </div>
                <div class="sstat">
                    <div class="snum">30+</div>
                    <div class="slbl">Clients</div>
                </div>
            </div>
        </div>

        <div class="about-right">
            <div class="skill-col sc1">
                <div class="skill-cat">Graphic Design</div>
                <div class="skill-tags">
                    <span class="stag">Illustrator</span>
                    <span class="stag">Photoshop</span>
                    <span class="stag">InDesign</span>
                    <span class="stag">Brand Identity</span>
                </div>
            </div>
            <div class="skill-col sc2">
                <div class="skill-cat">Motion & Video</div>
                <div class="skill-tags">
                    <span class="stag">After Effects</span>
                    <span class="stag">Premiere Pro</span>
                    <span class="stag">DaVinci Resolve</span>
                </div>
            </div>
            <div class="skill-col sc3">
                <div class="skill-cat">UI / UX Design</div>
                <div class="skill-tags">
                    <span class="stag">Figma</span>
                    <span class="stag">Protopie</span>
                    <span class="stag">User Research</span>
                </div>
            </div>
            <div class="skill-col sc4">
                <div class="skill-cat">Web Development</div>
                <div class="skill-tags">
                    <span class="stag">React</span>
                    <span class="stag">Tailwind CSS</span>
                    <span class="stag">JavaScript</span>
                    <span class="stag">GSAP</span>
                </div>
            </div>
            <div class="skill-col sc5">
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
    <section class="contact-section reveal" id="contact" aria-label="Contact">
        <div class="contact-bg-glow" aria-hidden="true"></div>
        <div class="contact-inner">
            <div class="contact-tag">Get in touch</div>
            <h2 class="contact-h">
                Let's make<br>something <span>unforgettable</span>
            </h2>
            <p class="contact-sub">
                Whether it's a full brand identity, a motion piece, or a web app —
                I'm here for it. Let's talk about what you're building.
            </p>
            <div class="contact-links">
                <a href="mailto:hello@youremail.com" class="clink clink-main">Send me an email ↗</a>
                <a href="https://behance.net"  target="_blank" rel="noopener" class="clink clink-soft">Behance</a>
                <a href="https://linkedin.com" target="_blank" rel="noopener" class="clink clink-soft">LinkedIn</a>
                <a href="https://instagram.com" target="_blank" rel="noopener" class="clink clink-soft">Instagram</a>
                <a href="https://dribbble.com"  target="_blank" rel="noopener" class="clink clink-soft">Dribbble</a>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════
         FOOTER
    ══════════════════════════════════════════ --}}
    <footer>
        <div class="footer-logo">creative.</div>
        <div class="footer-links">
            <a href="#">Privacy</a>
            <a href="{{ route('admin.login') }}">Admin</a>
            <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">Back to top ↑</a>
        </div>
    </footer>

    {{-- ══════════════════════════════════════════
         SCRIPTS
    ══════════════════════════════════════════ --}}
    <script>
    (function () {
        'use strict';

        /* ── Custom cursor ── */
        const cur  = document.getElementById('cur');
        const ring = document.getElementById('ring');
        let mx = 0, my = 0, rx = 0, ry = 0;

        document.addEventListener('mousemove', e => {
            mx = e.clientX; my = e.clientY;
            cur.style.left = mx + 'px';
            cur.style.top  = my + 'px';
        });

        function animRing() {
            rx += (mx - rx) * 0.12;
            ry += (my - ry) * 0.12;
            ring.style.left = rx + 'px';
            ring.style.top  = ry + 'px';
            requestAnimationFrame(animRing);
        }
        animRing();

        const hoverEls = document.querySelectorAll(
            'button, a, .wcard, .hcard, .stag, .nav-cta, .btn-primary'
        );
        hoverEls.forEach(el => {
            el.addEventListener('mouseenter', () => {
                ring.style.width  = '56px';
                ring.style.height = '56px';
                ring.style.borderColor = 'rgba(167,139,239,0.7)';
                cur.style.transform = 'translate(-50%,-50%) scale(1.5)';
            });
            el.addEventListener('mouseleave', () => {
                ring.style.width  = '36px';
                ring.style.height = '36px';
                ring.style.borderColor = 'rgba(167,139,239,0.5)';
                cur.style.transform = 'translate(-50%,-50%) scale(1)';
            });
        });

        /* ── Scroll reveal ── */
        const reveals = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        reveals.forEach(r => io.observe(r));

        /* ── Staggered hero card reveal ── */
        document.querySelectorAll('.hcard').forEach((c, i) => {
            c.style.animationDelay = (i * 0.1 + 0.1) + 's';
        });

    })();
    </script>

</body>
</html>