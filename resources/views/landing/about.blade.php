{{-- resources/views/landing/about.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'About — Multi-disciplinary creative portfolio.' }}">
    <title>About — {{ !empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio' ? $settings['meta_title'] : 'Kap.' }}</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    @include('components.landing.seo-meta', ['title' => 'About — Kap.'])
    <link rel="apple-touch-icon" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
        }
        html { scroll-behavior: auto !important; }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--dark); overflow-x:hidden; cursor:none; }

        .cursor      { position:fixed; width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,#A78BEF,#F0A8C8); pointer-events:none; z-index:9999; transform:translate(-50%,-50%); mix-blend-mode:multiply; }
        .cursor-ring { position:fixed; width:32px; height:32px; border-radius:50%; border:1.5px solid rgba(167,139,239,0.45); pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:left 0.13s ease,top 0.13s ease,width 0.2s,height 0.2s; }

        .bg-blob { position:fixed; border-radius:50%; filter:blur(90px); opacity:0.3; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:450px; height:450px; background:var(--blue);   top:-100px; left:-100px; animation:bd 18s ease-in-out infinite; }
        .bg-blob-2 { width:350px; height:350px; background:var(--orange); bottom:-60px; right:-60px; animation:bd 14s ease-in-out infinite reverse; }
        @keyframes bd { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-20px)} }

        @keyframes fadeUp   { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }

        /* ── HERO ── */
        .about-hero {
            position: relative; z-index: 1;
            min-height: 90vh;
            display: grid; grid-template-columns: 1fr 1fr;
            align-items: center; gap: 60px;
            padding: 120px 80px 80px;
        }

        .hero-left { animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both; }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft); margin-bottom: 24px;
        }
        .hero-eyebrow::before { content:''; width:28px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(32px, 3.8vw, 52px);
            font-weight: 800; letter-spacing: -1.8px; line-height: 1.06;
            text-wrap: balance;
            color: var(--dark); margin-bottom: 24px;
        }
        .hero-title em {
            font-family: 'Instrument Serif', serif; font-style: italic;
            background: var(--grad-main); background-size: 200%;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            animation: gradShift 5s ease infinite;
        }

        .hero-bio {
            font-size: 15px; color: var(--mid); line-height: 1.75;
            max-width: 440px; margin-bottom: 36px;
        }

        .hero-ctas { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-dark {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 13px 28px; border-radius: 100px; border: none;
            cursor: pointer; font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700; color: white;
            background: var(--dark); text-decoration: none;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-dark::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s;
        }
        .btn-dark:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(26,21,40,0.22); }
        .btn-dark:hover::before { opacity:1; }
        .btn-dark span { position:relative; z-index:1; }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 13px 28px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.25); background: white;
            cursor: pointer; font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500; color: var(--mid); text-decoration: none;
            transition: all 0.2s;
        }
        .btn-outline:hover { border-color:rgba(167,139,239,0.5); color:var(--dark); }

        /* Right — avatar card */
        .hero-right {
            display: flex; justify-content: center;
            animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.2s both;
        }
        .avatar-card {
            position: relative; width: 340px;
        }
        .avatar-bg {
            width: 300px; height: 360px; border-radius: 28px;
            background: linear-gradient(145deg, var(--purple), var(--pink));
            margin: 0 auto;
            position: relative; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
            font-size: 120px;
        }
        .avatar-bg::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(26,21,40,0.2));
        }
        /* Floating stat chips */
        .stat-chip {
            position: absolute;
            background: rgba(255,255,255,0.92); backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 14px; padding: 10px 16px;
            box-shadow: 0 8px 24px rgba(26,21,40,0.1);
            animation: chipFloat 5s ease-in-out infinite;
        }
        .stat-chip-val  { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:var(--dark); }
        .stat-chip-label{ font-size:11px; color:var(--soft); margin-top:1px; }
        .chip-1 { bottom: 30px; left: -20px; animation-delay: 0s; }
        .chip-2 { top: 40px;    right: -20px; animation-delay: -2s; }
        .chip-3 { bottom: 100px; right: -30px; animation-delay: -4s; }
        @keyframes chipFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }

        /* ── SKILLS SECTION ── */
        .skills-section {
            position: relative; z-index: 1;
            padding: 0 80px 80px;
            animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.3s both;
        }
        .section-eyebrow {
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft);
            display: flex; align-items: center; gap: 8px; margin-bottom: 28px;
        }
        .section-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .skills-grid {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px;
        }
        .skill-card {
            background: white; border-radius: 18px;
            border: 1px solid rgba(167,139,239,0.1);
            padding: 22px 20px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .skill-card:hover { transform:translateY(-4px); box-shadow:0 12px 32px rgba(167,139,239,0.12); }
        .skill-card-icon {
            width: 44px; height: 44px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 14px;
        }
        .skill-card-name {
            font-family:'Syne',sans-serif; font-size:13px; font-weight:800;
            color:var(--dark); margin-bottom:10px;
        }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 5px; }
        .skill-tag {
            font-size: 10px; font-weight: 600; padding: 3px 9px;
            border-radius: 7px; background: var(--bg,#F7F5FC); color: var(--soft);
        }

        /* ── EXPERIENCE / TIMELINE ── */
        .exp-section {
            position: relative; z-index: 1;
            padding: 0 80px 80px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 60px;
        }
        .exp-title {
            font-family:'Syne',sans-serif; font-size:26px; font-weight:800;
            letter-spacing:-1px; color:var(--dark); margin-bottom:28px;
        }
        .timeline { display: flex; flex-direction: column; gap: 0; }
        .tl-item {
            display: flex; gap: 20px; padding-bottom: 28px;
            position: relative;
        }
        .tl-item:not(:last-child)::before {
            content:''; position:absolute; left:15px; top:32px;
            width:1px; bottom:0;
            background:linear-gradient(to bottom, rgba(167,139,239,0.3), transparent);
        }
        .tl-dot {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; color: white; margin-top: 2px;
        }
        .tl-content {}
        .tl-period { font-size: 11px; font-weight: 600; color: var(--soft); letter-spacing: 0.5px; margin-bottom: 4px; }
        .tl-role { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; color:var(--dark); margin-bottom:4px; }
        .tl-place { font-size:13px; color:var(--mid); margin-bottom:6px; }
        .tl-desc  { font-size:12.5px; color:var(--soft); line-height:1.6; }

        /* ── CTA STRIP ── */
        .cta-strip {
            position: relative; z-index: 1;
            margin: 0 48px 80px;
            border-radius: 28px; padding: 56px 64px;
            background: var(--dark);
            display: flex; align-items: center; justify-content: space-between; gap: 40px;
            overflow: hidden;
        }
        .cta-strip::before {
            content:''; position:absolute; inset:0;
            background: radial-gradient(ellipse at 30% 50%, rgba(167,139,239,0.25) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 50%, rgba(240,168,200,0.15) 0%, transparent 50%);
            pointer-events: none;
        }
        .cta-strip-text { position: relative; z-index: 1; }
        .cta-strip-title {
            font-family:'Syne',sans-serif; font-size:clamp(24px,3vw,36px);
            font-weight:800; letter-spacing:-1px; color:white; margin-bottom:8px;
        }
        .cta-strip-sub { font-size:15px; color:rgba(255,255,255,0.5); }
        .cta-strip-actions { display:flex; gap:12px; flex-shrink:0; position:relative; z-index:1; }
        .btn-light {
            display:inline-flex; align-items:center; gap:7px;
            padding:13px 28px; border-radius:100px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            color:var(--dark); background:white; text-decoration:none;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .btn-light:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,0.2); }
        .btn-ghost-white {
            display:inline-flex; align-items:center; gap:7px;
            padding:13px 28px; border-radius:100px;
            border:1.5px solid rgba(255,255,255,0.2); color:rgba(255,255,255,0.75);
            background:none; cursor:pointer;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500;
            text-decoration:none; transition:all 0.2s;
        }
        .btn-ghost-white:hover { border-color:rgba(255,255,255,0.5); color:white; }

        /* ── FOOTER ── */
        .about-footer {
            position: relative; z-index: 1;
            padding: 32px 80px;
            border-top: 1px solid rgba(167,139,239,0.1);
            display: flex; align-items: center; justify-content: space-between;
        }
        .footer-logo {
            font-family:'Syne',sans-serif; font-weight:800; font-size:18px;
            letter-spacing:-0.5px; text-decoration:none; color:var(--dark);
            display:flex; align-items:center; gap:4px;
        }
        .footer-logo-grad {
            background:var(--grad-main); background-size:200%;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradShift 5s ease infinite;
        }

        /* ── RESPONSIVE (Mobile & 9:16 Portrait 1080×1920) ── */
        @media (max-width: 1000px), (orientation: portrait) and (max-width: 1120px) {
            .about-hero   { grid-template-columns: 1fr; min-height: auto; padding: 108px 32px 60px; text-align: center; gap: 40px; }
            .hero-bio     { max-width: 560px; margin-left: auto; margin-right: auto; }
            .hero-ctas    { justify-content: center; }
            .about-stats-row { justify-content: center; }
            .hero-right   { display: flex; justify-content: center; margin-top: 8px; }
            .skills-grid  { grid-template-columns: repeat(2, 1fr); }
            .exp-section  { grid-template-columns: 1fr; gap: 40px; }
            .skills-section, .exp-section { padding-left: 32px; padding-right: 32px; }
            .cta-strip    { margin: 0 24px 60px; flex-direction: column; text-align: center; padding: 40px 28px; }
            .cta-strip-actions { flex-wrap: wrap; justify-content: center; }
        }
        @media (max-width: 600px) {
            .skills-grid { grid-template-columns: 1fr; }
            .about-hero  { padding: 92px 20px 48px; }
            .skills-section, .exp-section { padding-left: 20px; padding-right: 20px; }
        }
    
        @media (hover: none) or (pointer: coarse) {
            .cursor, .cursor-ring { display: none !important; }
            body { cursor: auto !important; }
        }

    
        /* GPU Compositing layer promotion for silky-smooth 60fps scrolling */
        .bg-blob, .hangar-bg-glow, .fan-bg-glow, .contact-bg-glow, .contact-aurora, .hero-speck, .works-blueprint-grid {
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

    </style>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
    @include('components.landing.studio-theme')
    <style>
        /* ── INTERACTIVE 3D STUDIO ID LANYARD BADGE ── */
        .id-lanyard-scene {
            position: relative;
            width: 316px;
            padding-top: 76px;
            perspective: 1100px;
            cursor: pointer;
            user-select: none;
        }
        .id-strap-wrap {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 3;
            pointer-events: none;
        }
        .id-strap-band {
            width: 32px;
            height: 70px;
            background: repeating-linear-gradient(
                -45deg,
                #2E67C8 0px, #2E67C8 4px,
                #275BB5 4px, #275BB5 8px
            );
            border-left: 1.5px solid #1C1829;
            border-right: 1.5px solid #1C1829;
            box-shadow: 0 8px 18px rgba(28, 24, 41, 0.16);
        }
        .id-metal-clasp {
            width: 40px;
            height: 18px;
            border-radius: 4px;
            background: linear-gradient(180deg, #F3F6FB 0%, #C6CFDE 55%, #95A0B3 100%);
            border: 1.5px solid #1C1829;
            margin-top: -2px;
            box-shadow: 0 4px 10px rgba(28, 24, 41, 0.2);
        }
        .id-metal-hook {
            width: 14px;
            height: 22px;
            border-radius: 8px;
            border: 3px solid #B5BFCE;
            outline: 1.2px solid #1C1829;
            margin-top: -3px;
            background: transparent;
        }
        .id-badge-card {
            position: relative;
            width: 100%;
            border-radius: 22px;
            background: #FAF8F4;
            border: 2px solid #1C1829;
            box-shadow:
                0 24px 50px rgba(28, 24, 41, 0.14),
                6px 8px 0 rgba(28, 24, 41, 0.92);
            padding: 20px 20px 18px;
            transform-origin: 50% -18px;
            transform-style: preserve-3d;
            will-change: transform;
            overflow: hidden;
        }
        .id-badge-sheen {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 4;
            opacity: 0;
            background: linear-gradient(125deg, rgba(255,255,255,0) 25%, rgba(255,255,255,0.55) 50%, rgba(255,255,255,0) 75%);
            transition: opacity 0.25s ease;
        }
        .id-lanyard-scene:hover .id-badge-sheen {
            opacity: 1;
        }
        .id-punch-slot {
            width: 52px;
            height: 9px;
            border-radius: 100px;
            background: #E8F0FC;
            border: 1.5px solid #1C1829;
            margin: 0 auto 14px;
            box-shadow: inset 0 2px 4px rgba(28, 24, 41, 0.16);
        }
        .id-badge-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 12px;
            border-radius: 10px;
            background: #2E67C8;
            color: #FFFFFF;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 14px;
        }
        .id-badge-no {
            color: #FFE566;
        }
        .id-photo-frame {
            position: relative;
            width: 100%;
            height: 192px;
            border-radius: 14px;
            overflow: hidden;
            border: 1.5px solid #1C1829;
            background: #EFE6D5;
            margin-bottom: 16px;
        }
        .id-photo-frame > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .id-emblem-fallback {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background-color: #EFE6D5;
            background-image: radial-gradient(rgba(46, 103, 200, 0.16) 1.5px, transparent 1.5px);
            background-size: 18px 18px;
        }
        .id-emblem-logo {
            height: 76px;
            width: auto;
            filter: brightness(0);
            opacity: 0.92;
        }
        .id-emblem-sticker {
            position: absolute;
            right: 12px;
            bottom: 12px;
            padding: 3px 9px;
            border-radius: 5px;
            background: #FFE566;
            border: 1.5px solid #1C1829;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size: 10px;
            font-weight: 800;
            color: #1C1829;
            transform: rotate(-4deg);
        }
        .id-holder-name {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.6px;
            color: #1C1829;
            line-height: 1.1;
            margin-bottom: 4px;
        }
        .id-holder-role {
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 500;
            color: #545C73;
            margin-bottom: 14px;
        }
        .id-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 10px 0 12px;
            border-top: 1px solid rgba(28, 24, 41, 0.12);
            border-bottom: 1px solid rgba(28, 24, 41, 0.12);
            margin-bottom: 12px;
        }
        .id-meta-k {
            display: block;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.9px;
            color: #64708C;
            margin-bottom: 2px;
        }
        .id-meta-v {
            display: block;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            color: #1C1829;
        }
        .id-barcode-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .id-barcode-svg {
            width: 142px;
            height: 22px;
            fill: #1C1829;
            opacity: 0.85;
        }
        .id-barcode-txt {
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.8px;
            color: #64708C;
        }
    </style>
</head>
<body>

    <div class="cursor" id="cur"></div>
    <div class="cursor-ring" id="curRing"></div>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>

    @include('components.landing.navbar')

    {{-- ── HERO ── --}}
    <section class="about-hero">
        <div class="hero-left">
            <h1 class="hero-title">
                Designer &amp; developer based in <em>Jakarta.</em>
            </h1>
            <p class="hero-bio">
                {{ !empty($settings['bio']) ? $settings['bio'] : "I work across graphic design, interface systems, motion, and front-end development — focused on keeping things clear, tactile, and built to last." }}
            </p>
            <div class="hero-ctas">
                <a href="{{ route('landing.contact') }}" class="btn-dark">
                    <span>Get in touch ↗</span>
                </a>
                @php
                    $aboutCvHref = !empty($settings['cv_url'])
                        ? (str_starts_with($settings['cv_url'], 'http') ? $settings['cv_url'] : Storage::disk('public')->url($settings['cv_url']))
                        : route('landing.contact');
                @endphp
                <a href="{{ $aboutCvHref }}" class="btn-outline" {{ !empty($settings['cv_url']) ? 'target="_blank" rel="noopener"' : '' }}>
                    Download CV
                </a>
            </div>
            <div class="about-stats-row">
                <div>
                    <div class="about-stat-val">4+</div>
                    <div class="about-stat-lbl">Years Exp.</div>
                </div>
                <div>
                    <div class="about-stat-val">{{ ($totalWorks ?? 0) > 0 ? $totalWorks . '+' : '52+' }}</div>
                    <div class="about-stat-lbl">Works</div>
                </div>
                <div>
                    <div class="about-stat-val">{{ $categoriesCount ?? 4 }}</div>
                    <div class="about-stat-lbl">Disciplines</div>
                </div>
            </div>
        </div>

        <div class="hero-right">
            <div class="id-lanyard-scene" id="idLanyardScene" title="Hover or click to swing pass">
                {{-- Cobalt Woven Lanyard Strap + Brushed-Steel Swivel Clip --}}
                <div class="id-strap-wrap" aria-hidden="true">
                    <div class="id-strap-band"></div>
                    <div class="id-metal-clasp"></div>
                    <div class="id-metal-hook"></div>
                </div>

                {{-- Interactive 3D Tilting Studio ID Card --}}
                <div class="id-badge-card" id="idBadgeCard">
                    <div class="id-badge-sheen" id="idBadgeSheen" aria-hidden="true"></div>
                    <div class="id-punch-slot" aria-hidden="true"></div>

                    <div class="id-badge-top">
                        <span class="id-badge-org">KAP STUDIO</span>
                        <span class="id-badge-no">PASS № 01</span>
                    </div>

                    <div class="id-photo-frame">
                        @if(!empty($settings['avatar_url']))
                            <img src="{{ str_starts_with($settings['avatar_url'], 'http') ? $settings['avatar_url'] : Storage::url($settings['avatar_url']) }}" alt="{{ $settings['name'] ?? 'Kap. Studio' }}">
                        @else
                            <div class="id-emblem-fallback">
                                <img src="{{ asset('images/kap-logo.png') }}" alt="Kap." class="id-emblem-logo">
                                <span class="id-emblem-sticker">2026</span>
                            </div>
                        @endif
                    </div>

                    <div class="id-card-body">
                        <div class="id-holder-name">{{ !empty($settings['name']) ? $settings['name'] : 'Kap. Studio' }}</div>
                        <div class="id-holder-role">Designer &amp; Front-End Dev</div>

                        <div class="id-meta-grid">
                            <div>
                                <span class="id-meta-k">BASE</span>
                                <span class="id-meta-v">{{ !empty($settings['location']) ? strtoupper($settings['location']) : 'JAKARTA, ID' }}</span>
                            </div>
                            <div>
                                <span class="id-meta-k">LOCAL TIME</span>
                                <span class="id-meta-v" id="idLiveClock">--:-- WIB</span>
                            </div>
                        </div>

                        <div class="id-barcode-row" aria-hidden="true">
                            <svg class="id-barcode-svg" viewBox="0 0 180 26" preserveAspectRatio="none">
                                <rect x="0" y="0" width="3" height="26"/><rect x="5" y="0" width="2" height="26"/>
                                <rect x="10" y="0" width="5" height="26"/><rect x="18" y="0" width="2" height="26"/>
                                <rect x="23" y="0" width="3" height="26"/><rect x="29" y="0" width="6" height="26"/>
                                <rect x="38" y="0" width="2" height="26"/><rect x="43" y="0" width="4" height="26"/>
                                <rect x="50" y="0" width="2" height="26"/><rect x="55" y="0" width="5" height="26"/>
                                <rect x="63" y="0" width="2" height="26"/><rect x="68" y="0" width="3" height="26"/>
                                <rect x="74" y="0" width="6" height="26"/><rect x="83" y="0" width="2" height="26"/>
                                <rect x="88" y="0" width="4" height="26"/><rect x="95" y="0" width="2" height="26"/>
                                <rect x="100" y="0" width="5" height="26"/><rect x="108" y="0" width="3" height="26"/>
                                <rect x="114" y="0" width="2" height="26"/><rect x="119" y="0" width="6" height="26"/>
                                <rect x="128" y="0" width="2" height="26"/><rect x="133" y="0" width="4" height="26"/>
                                <rect x="140" y="0" width="2" height="26"/><rect x="145" y="0" width="5" height="26"/>
                                <rect x="153" y="0" width="3" height="26"/><rect x="159" y="0" width="2" height="26"/>
                                <rect x="164" y="0" width="6" height="26"/><rect x="173" y="0" width="3" height="26"/>
                            </svg>
                            <span class="id-barcode-txt">STUDIO ACCESS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── SKILLS ── --}}
    <section class="skills-section">
        <div class="section-eyebrow">Disciplines &amp; Tools</div>
        <div class="skills-grid">
            <div class="skill-card">
                <div class="skill-card-name">Graphic Design</div>
                <div class="skill-tags">
                    <span class="skill-tag">Branding</span>
                    <span class="skill-tag">Print</span>
                    <span class="skill-tag">Social</span>
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">Illustrator</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-name">Video Editing</div>
                <div class="skill-tags">
                    <span class="skill-tag">Premiere Pro</span>
                    <span class="skill-tag">Color Grade</span>
                    <span class="skill-tag">SFX</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-name">Motion Graphic</div>
                <div class="skill-tags">
                    <span class="skill-tag">After Effects</span>
                    <span class="skill-tag">Cinema 4D</span>
                    <span class="skill-tag">Lottie</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-name">UI/UX Design</div>
                <div class="skill-tags">
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">Prototyping</span>
                    <span class="skill-tag">Design System</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-name">Web Development</div>
                <div class="skill-tags">
                    <span class="skill-tag">HTML/CSS</span>
                    <span class="skill-tag">Laravel</span>
                    <span class="skill-tag">JavaScript</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ── EXPERIENCE ── --}}
    <section class="exp-section">
        <div>
            <div class="exp-title">Experience</div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot">01</div>
                    <div class="tl-content">
                        <div class="tl-period">2023 — Present</div>
                        <div class="tl-role">Independent Designer &amp; Developer</div>
                        <div class="tl-place">Kap. Studio · Jakarta</div>
                        <div class="tl-desc">Brand identity, interface design, motion graphics, and front-end builds for local and remote teams.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">02</div>
                    <div class="tl-content">
                        <div class="tl-period">2022 — 2023</div>
                        <div class="tl-role">Graphic &amp; Visual Designer</div>
                        <div class="tl-place">Studio &amp; Agency Projects</div>
                        <div class="tl-desc">Designed visual identities, campaign systems, and editorial layouts across digital and print.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">03</div>
                    <div class="tl-content">
                        <div class="tl-period">2021 — 2022</div>
                        <div class="tl-role">Motion &amp; Video Contributor</div>
                        <div class="tl-place">Independent Production</div>
                        <div class="tl-desc">Produced short-form motion graphics, title sequences, and post-production edits.</div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="exp-title">Education &amp; Learning</div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot">01</div>
                    <div class="tl-content">
                        <div class="tl-period">2019 — 2023</div>
                        <div class="tl-role">Visual Communication Design</div>
                        <div class="tl-place">Jakarta, Indonesia</div>
                        <div class="tl-desc">Focused on typography, layout systems, brand identity, and interactive digital media.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">02</div>
                    <div class="tl-content">
                        <div class="tl-period">2022</div>
                        <div class="tl-role">UI/UX Design Specialization</div>
                        <div class="tl-place">Google / Coursera</div>
                        <div class="tl-desc">User research, information architecture, wireframing, and interactive prototyping.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── CERTIFICATES (FROM ADMIN) ── --}}
    @if(isset($certificates) && $certificates->isNotEmpty())
    <section class="skills-section" style="padding-top:20px;">
        <div class="section-eyebrow">Certificates &amp; Credentials</div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px;margin-top:20px;">
            @foreach($certificates as $cert)
            <div style="background:white;border:1px solid rgba(26,21,40,0.08);border-radius:16px;overflow:hidden;display:flex;flex-direction:column;">
                @if($cert->thumbnail)
                <div style="height:160px;background:#EEF4FC;padding:10px;display:flex;align-items:center;justify-content:center;">
                    <img src="{{ Storage::url($cert->thumbnail) }}" alt="{{ $cert->title }}" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;" loading="lazy">
                </div>
                @endif
                <div style="padding:18px 20px;flex:1;display:flex;flex-direction:column;gap:6px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                        <span style="font-size:10.5px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:#2E67C8;">{{ $cert->category }}</span>
                        <span style="font-size:11.5px;color:#64708C;">{{ $cert->issued_at?->format('M Y') }}</span>
                    </div>
                    <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:#1C1829;line-height:1.3;">{{ $cert->title }}</div>
                    <div style="font-size:12.5px;color:#4A5268;">{{ $cert->issuer }}</div>
                    @if($cert->description)
                    <p style="font-size:12.5px;color:#64708C;line-height:1.55;margin-top:4px;">{{ Str::limit($cert->description, 120) }}</p>
                    @endif
                    @if($cert->credential_url)
                    <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener" style="margin-top:auto;padding-top:10px;font-size:12px;font-weight:600;color:#2E67C8;text-decoration:none;">Verify Credential ↗</a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ── CTA ── --}}
    <div class="cta-strip">
        <div class="cta-strip-text">
            <div class="cta-strip-title">Let's build something great together.</div>
            <div class="cta-strip-sub">Open for freelance projects and full-time opportunities.</div>
        </div>
        <div class="cta-strip-actions">
            <a href="{{ route('landing.contact') }}" class="btn-light">Get in touch ↗</a>
            <a href="{{ route('landing.portfolio') }}" class="btn-ghost-white">View my work</a>
        </div>
    </div>

    {{-- Footer --}}
    @include('components.landing.footer')

    <script>
    const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
    let mx=-120,my=-120,rx=-120,ry=-120;
    document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
    (function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
    document.querySelectorAll('a,button').forEach(el=>{
        el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';});
        el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';});
    });
    
    // Lenis Smooth Momentum Scroll
    if (typeof Lenis !== 'undefined') {
        const lenis = new Lenis({
            lerp: 0.088,
            wheelMultiplier: 1.0,
            touchMultiplier: 1.0,
            smoothWheel: true,
            syncTouch: false,
        });
        window.lenis = lenis;
        window.addEventListener('load', () => { if (lenis) lenis.resize(); });
        setTimeout(() => { if (lenis) lenis.resize(); }, 400);
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    }
</script>
<script>
    // Interactive 3D Studio ID Badge Pendulum Swing + Live WIB Clock
    (function () {
        const scene = document.getElementById('idLanyardScene');
        const card  = document.getElementById('idBadgeCard');
        const sheen = document.getElementById('idBadgeSheen');
        const clk   = document.getElementById('idLiveClock');

        function tickWib() {
            if (!clk) return;
            try {
                const now = new Date();
                clk.textContent = now.toLocaleTimeString('en-GB', {
                    timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hour12: false
                }) + ' WIB';
            } catch (e) {}
        }
        tickWib();
        setInterval(tickWib, 30000);

        if (!scene || !card) return;
        let rx = 0, ry = 0, rz = -2.2;
        let trx = 0, tryY = 0, trz = -2.2;
        let vrz = 0;

        scene.addEventListener('pointermove', (e) => {
            const r = scene.getBoundingClientRect();
            const nx = ((e.clientX - r.left) / r.width) * 2 - 1;
            const ny = ((e.clientY - r.top) / r.height) * 2 - 1;
            tryY = nx * 16;
            trx  = -ny * 12;
            trz  = -nx * 5.5;
            if (sheen) {
                sheen.style.background = `linear-gradient(${115 + nx * 30}deg, rgba(255,255,255,0) 20%, rgba(255,255,255,0.58) ${50 + nx * 18}%, rgba(255,255,255,0) 80%)`;
            }
        });
        scene.addEventListener('pointerleave', () => {
            trx = 0; tryY = 0; trz = -2.2;
        });
        scene.addEventListener('click', () => {
            vrz += (Math.random() > 0.5 ? 1 : -1) * 4.2;
        });

        let t = 0;
        function loop() {
            t += 0.025;
            const idleSwing = Math.sin(t) * 1.4;
            const force = (trz + idleSwing - rz) * 0.08;
            vrz = (vrz + force) * 0.88;
            rz += vrz;
            rx += (trx - rx) * 0.12;
            ry += (tryY - ry) * 0.12;
            card.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) rotateZ(${rz.toFixed(2)}deg)`;
            requestAnimationFrame(loop);
        }
        loop();
    })();
</script>
</body>
</html>