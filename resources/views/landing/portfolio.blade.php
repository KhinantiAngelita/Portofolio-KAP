{{-- resources/views/landing/portfolio.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'Explore my creative work — Graphic Design, Motion, Video, UI/UX & Web Development.' }}">
    <title>Archive — {{ !empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio' ? $settings['meta_title'] : 'Kap.' }}</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    @include('components.landing.seo-meta', ['title' => 'Archive — Kap.'])
    <link rel="apple-touch-icon" href="{{ asset('images/kap-favicon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FC;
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

        .bg-blob { position:fixed; border-radius:50%; filter:blur(90px); opacity:0.32; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:500px; height:500px; background:var(--purple); top:-150px; right:-100px; animation:bd 16s ease-in-out infinite; }
        .bg-blob-2 { width:380px; height:380px; background:var(--pink);   bottom:-80px; left:-80px; animation:bd 20s ease-in-out infinite reverse; }
        @keyframes bd       { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(20px,-15px) scale(1.05)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes itemIn   { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HERO ── */
        .port-hero { position:relative; z-index:1; padding:100px 48px 60px; text-align:center; }
        .port-hero-eyebrow {
            display:inline-flex; align-items:center; gap:8px;
            font-size:11px; font-weight:600; letter-spacing:2px;
            text-transform:uppercase; color:var(--soft); margin-bottom:20px;
        }
        .port-hero-eyebrow::before,
        .port-hero-eyebrow::after { content:''; width:28px; height:1px; background:linear-gradient(90deg,transparent,#A78BEF,transparent); }
        .port-hero-title {
            font-family:'Syne',sans-serif; font-size:clamp(44px,7vw,80px);
            font-weight:800; letter-spacing:-3px; line-height:1; color:var(--dark); margin-bottom:16px;
        }
        .port-hero-title em {
            font-family:'Instrument Serif',serif; font-style:italic;
            background:var(--grad-main); background-size:200%;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradShift 5s ease infinite;
        }
        .port-hero-sub { font-size:16px; color:var(--soft); max-width:460px; margin:0 auto; line-height:1.65; }

        /* ── FILTER TABS ── */
        .filter-wrap { position:relative; z-index:1; display:flex; justify-content:center; padding:36px 48px 48px; }
        .filter-bar {
            display:inline-flex; gap:6px; flex-wrap:wrap; justify-content:center;
            background:rgba(255,255,255,0.75); backdrop-filter:blur(16px);
            border:1px solid rgba(167,139,239,0.15); border-radius:100px; padding:6px;
        }
        .filter-btn {
            display:flex; align-items:center; gap:7px; padding:9px 20px; border-radius:100px;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500;
            color:var(--soft); background:none; border:none; cursor:pointer; transition:all 0.25s;
        }
        .filter-btn .f-count {
            font-size:10px; font-weight:700; padding:2px 7px; border-radius:100px;
            background:rgba(167,139,239,0.12); color:var(--soft); transition:all 0.25s;
        }
        .filter-btn:hover { color:var(--dark); background:rgba(167,139,239,0.07); }
        .filter-btn.active { background:var(--dark); color:white; }
        .filter-btn.active .f-count { background:rgba(255,255,255,0.2); color:white; }

        /* ── GRID ── */
        .port-grid-wrap { position:relative; z-index:1; padding:0 48px 80px; }
        .port-grid { columns:3; column-gap:20px; }

        .port-item {
            break-inside:avoid; margin-bottom:20px; border-radius:20px; overflow:hidden;
            background:white; border:1px solid rgba(167,139,239,0.1); cursor:pointer;
            display:block; text-decoration:none;
            transition:transform 0.3s cubic-bezier(0.16,1,0.3,1), box-shadow 0.3s;
            animation:itemIn 0.6s cubic-bezier(0.16,1,0.3,1) both;
        }
        .port-item:hover { transform:translateY(-6px) scale(1.01); box-shadow:0 20px 48px rgba(167,139,239,0.15); }
        .port-item:nth-child(1)  { animation-delay:0.05s; }
        .port-item:nth-child(2)  { animation-delay:0.10s; }
        .port-item:nth-child(3)  { animation-delay:0.15s; }
        .port-item:nth-child(4)  { animation-delay:0.20s; }
        .port-item:nth-child(5)  { animation-delay:0.25s; }
        .port-item:nth-child(6)  { animation-delay:0.30s; }
        .port-item:nth-child(n+7){ animation-delay:0.35s; }

        .port-item-thumb { width:100%; position:relative; overflow:hidden; display:flex; align-items:center; justify-content:center; }
        .port-item:nth-child(3n+1) .port-item-thumb { height:220px; }
        .port-item:nth-child(3n+2) .port-item-thumb { height:280px; }
        .port-item:nth-child(3n+3) .port-item-thumb { height:200px; }

        .port-item-thumb img { width:100%; height:100%; object-fit:cover; transition:transform 0.5s cubic-bezier(0.16,1,0.3,1); }
        .port-item:hover .port-item-thumb img { transform:scale(1.06); }
        .port-thumb-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:52px; }

        .port-item-overlay {
            position:absolute; inset:0; opacity:0; transition:opacity 0.3s;
            background:linear-gradient(to top,rgba(26,21,40,0.75) 0%,transparent 60%);
            display:flex; align-items:flex-end; padding:20px;
        }
        .port-item:hover .port-item-overlay { opacity:1; }
        .overlay-view-btn {
            display:inline-flex; align-items:center; gap:6px; padding:8px 18px; border-radius:100px;
            background:rgba(255,255,255,0.15); backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,0.25); color:white;
            font-size:12px; font-weight:600; font-family:'Syne',sans-serif;
        }
        .port-featured-badge {
            position:absolute; top:14px; left:14px;
            background:rgba(255,220,80,0.92); padding:4px 12px; border-radius:100px;
            font-size:10px; font-weight:700; color:#8A6000;
            display:flex; align-items:center; gap:4px;
        }

        .port-item-body   { padding:18px 20px 14px; }
        .port-item-cat    { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; margin-bottom:8px; }
        .port-item-title  { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; letter-spacing:-0.3px; color:var(--dark); margin-bottom:6px; }
        .port-item-desc   { font-size:12.5px; color:var(--soft); line-height:1.55; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .port-item-footer { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; border-top:1px solid rgba(167,139,239,0.08); }
        .port-item-year   { font-size:12px; color:var(--soft); }
        .port-item-tools  { display:flex; gap:5px; }
        .tool-pill        { font-size:10px; font-weight:600; padding:3px 9px; border-radius:6px; background:rgba(167,139,239,0.08); color:var(--soft); }

        /* Category colours */
        .cat-graphic { background:rgba(198,222,255,0.5); color:#3A7ACC; }
        .cat-motion  { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .cat-video   { background:rgba(255,214,236,0.5); color:#CC5A8C; }
        .cat-uiux    { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .cat-webdev  { background:rgba(200,245,220,0.5); color:#3A8C5A; }
        .cat-default { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .thumb-graphic { background:rgba(198,222,255,0.3); }
        .thumb-motion  { background:rgba(221,208,255,0.3); }
        .thumb-video   { background:rgba(255,214,236,0.3); }
        .thumb-uiux    { background:rgba(255,227,200,0.3); }
        .thumb-webdev  { background:rgba(200,245,220,0.3); }
        .thumb-default { background:rgba(221,208,255,0.3); }

        /* ── EMPTY ── */
        .empty-state { text-align:center; padding:80px 20px; }
        .empty-icon  { font-size:56px; margin-bottom:16px; opacity:0.5; }
        .empty-title { font-family:'Syne',sans-serif; font-size:22px; font-weight:800; color:var(--dark); margin-bottom:8px; }
        .empty-sub   { font-size:14px; color:var(--soft); }
        .filter-empty { display:none; text-align:center; padding:60px 20px; }
        .filter-empty.show { display:block; }

        /* ── PINTEREST MASONRY MODE (DESIGN GRAPHIC) ── */
        .pin-subtags-wrap {
            display: none;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            padding: 0 24px 26px;
            position: relative;
            z-index: 1;
        }
        .pin-subtags-wrap.show { display: flex; }
        .pin-subtag {
            padding: 6px 14px; border-radius: 100px; border: 1px solid rgba(167,139,239,0.22);
            background: rgba(255,255,255,0.85); color: var(--mid);
            font-family: 'DM Sans', sans-serif; font-size: 12px; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .pin-subtag:hover { border-color: #9B7FE8; color: var(--dark); }
        .pin-subtag.active { background: #1A1528; color: white; border-color: #1A1528; }

        /* ── PINTEREST COLLAGE PIN STYLE (ALWAYS ACTIVE FOR DESIGN GRAPHIC ITEMS) ── */
        .port-item.is-graphic-pin {
            border-radius: 18px;
            border: none;
            box-shadow: 0 4px 18px rgba(26,21,40,0.07);
            background: transparent;
        }
        .port-item.is-graphic-pin:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(26,21,40,0.18);
        }
        .port-item.is-graphic-pin .port-item-thumb {
            height: auto !important;
            display: block;
            border-radius: 18px;
            overflow: hidden;
        }
        .pin-slide-viewport {
            width: 100%;
            overflow: hidden;
            position: relative;
        }
        .pin-slide-track {
            display: flex;
            align-items: flex-start;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .pin-slide-item {
            min-width: 100%;
            width: 100%;
            flex-shrink: 0;
            display: block;
        }
        .port-item.is-graphic-pin .port-item-thumb img {
            width: 100%;
            height: auto !important;
            display: block;
            object-fit: cover;
        }
        .port-item.is-graphic-pin .port-item-body,
        .port-item.is-graphic-pin .port-item-footer {
            display: none !important;
        }
        .port-item.is-graphic-pin .port-item-overlay {
            background: linear-gradient(to top, rgba(20,15,35,0.88) 0%, rgba(20,15,35,0.22) 52%, transparent 100%);
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-end;
            gap: 5px;
            padding: 18px;
        }
        .port-item.is-graphic-pin .overlay-view-btn {
            display: none;
        }
        .pin-overlay-title {
            display: none;
            font-family: 'Syne', sans-serif; font-size: 14.5px; font-weight: 800;
            color: white; line-height: 1.25;
        }
        .pin-overlay-meta {
            display: none;
            font-size: 11px; color: rgba(255,255,255,0.8); font-weight: 500;
        }
        .port-item.is-graphic-pin .pin-overlay-title,
        .port-item.is-graphic-pin .pin-overlay-meta { display: block; }

        /* Carousel Badge & Mini-Peek Controls on Pin */
        .pin-carousel-badge {
            position: absolute; top: 12px; right: 12px; z-index: 4;
            padding: 4px 10px; border-radius: 100px;
            background: rgba(20, 15, 35, 0.78); backdrop-filter: blur(8px);
            color: white; font-family: 'Syne', sans-serif; font-size: 10.5px; font-weight: 700;
            display: inline-flex; align-items: center; gap: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.22);
        }
        .pin-peek-nav {
            position: absolute; top: 50%; transform: translateY(-50%); z-index: 5;
            width: 30px; height: 30px; border-radius: 50%; border: none;
            background: rgba(255,255,255,0.88); color: #1A1528; font-size: 16px; font-weight: 800;
            cursor: pointer; opacity: 0; transition: opacity 0.2s, transform 0.2s;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .pin-peek-prev { left: 10px; }
        .pin-peek-next { right: 10px; }
        .port-item:hover .pin-peek-nav { opacity: 1; }
        .pin-peek-nav:hover { background: white; transform: translateY(-50%) scale(1.1); }
        .pin-peek-dots {
            position: absolute; top: 14px; left: 14px; z-index: 4;
            display: flex; gap: 4px;
        }
        .pin-peek-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: rgba(255,255,255,0.45); transition: all 0.2s;
        }
        .pin-peek-dot.active { background: white; width: 16px; border-radius: 100px; }

        /* Lightbox Carousel Slide Controls & Mini Strip */
        .pin-lb-media {
            background: #141020; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            max-height: 88vh; overflow: hidden; position: relative;
        }
        .pin-lb-stage {
            flex: 1; width: 100%; display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        .pin-lb-track {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .pin-lb-slide {
            min-width: 100%;
            width: 100%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pin-lb-slide img {
            max-width: calc(92vw - 320px); max-height: 86vh; width: auto; height: auto;
            object-fit: contain; display: block;
        }
        .pin-lb-media.is-carousel .pin-lb-slide img {
            max-height: calc(86vh - 68px);
        }
        .pin-lb-slide-counter {
            position: absolute; top: 14px; left: 14px; z-index: 5;
            padding: 5px 12px; border-radius: 100px;
            background: rgba(20,15,35,0.78); color: white;
            font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700;
            display: none;
        }
        .pin-lb-slide-counter.show { display: inline-flex; }
        .pin-lb-slide-btn {
            position: absolute; top: 50%; transform: translateY(-50%); z-index: 5;
            width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.22);
            background: rgba(20,15,35,0.7); color: white; font-size: 20px; cursor: pointer;
            display: none; align-items: center; justify-content: center; transition: background 0.2s;
        }
        .pin-lb-slide-btn.show { display: flex; }
        .pin-lb-slide-btn:hover { background: #7A5ACC; }
        .pin-lb-slide-prev { left: 12px; }
        .pin-lb-slide-next { right: 12px; }
        .pin-lb-strip {
            display: none; gap: 8px; padding: 10px 14px; width: 100%;
            background: #F7F5FB; border-top: 1px solid rgba(26,21,40,0.07);
            overflow-x: auto; justify-content: center;
        }
        .pin-lb-strip.show { display: flex; }
        .pin-lb-thumb {
            width: 48px; height: 48px; border-radius: 8px; overflow: hidden; flex-shrink: 0;
            border: 2px solid transparent; opacity: 0.55; cursor: pointer; transition: all 0.2s;
            padding: 0; background: none;
        }
        .pin-lb-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pin-lb-thumb.active { border-color: #C4B5FD; opacity: 1; transform: scale(1.06); }

        .port-grid.pinterest-mode {
            columns: 4;
            column-gap: 16px;
        }
        .port-grid.cols-4 { columns: 4 !important; column-gap: 16px; }
        .port-grid.cols-5 { columns: 5 !important; column-gap: 14px; }
        .port-grid.cols-6 { columns: 6 !important; column-gap: 12px; }
        .port-grid.pinterest-mode .port-item {
            margin-bottom: 16px;
        }
        .port-grid.cols-5 .port-item { margin-bottom: 14px; }
        .port-grid.cols-6 .port-item { margin-bottom: 12px; }

        .col-density-bar {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-bottom: 14px;
        }
        .col-density-group {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            background: rgba(255,255,255,0.88);
            border: 1px solid rgba(26,21,40,0.08);
            border-radius: 10px;
            padding: 3px;
            box-shadow: 0 2px 8px rgba(26,21,40,0.03);
        }
        .col-density-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--soft);
            padding: 0 8px 0 6px;
            letter-spacing: 0.3px;
        }
        .col-density-btn {
            min-width: 28px;
            height: 26px;
            padding: 0 8px;
            border-radius: 7px;
            border: none;
            background: transparent;
            color: var(--mid);
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.18s, color 0.18s;
        }
        .col-density-btn:hover:not(.active) {
            background: rgba(155,127,232,0.1);
            color: var(--dark);
        }
        .col-density-btn.active {
            background: var(--dark);
            color: #FFFFFF;
        }
        @media (max-width: 1100px) {
            .col-density-bar { display: none; }
            .port-grid.cols-4, .port-grid.cols-5, .port-grid.cols-6 { columns: 3 !important; }
        }
        @media (max-width: 640px) {
            .port-grid.cols-4, .port-grid.cols-5, .port-grid.cols-6 { columns: 2 !important; column-gap: 12px; }
        }

        /* ── PIN LIGHTBOX MODAL ── */
        body.lb-open { cursor: auto !important; }
        body.lb-open .cursor,
        body.lb-open .cursor-ring { opacity: 0 !important; pointer-events: none !important; }

        .pin-lightbox {
            position: fixed; inset: 0; z-index: 9999;
            background: rgba(14, 11, 24, 0.86);
            backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
            display: flex; align-items: center; justify-content: center;
            padding: 24px; opacity: 0; pointer-events: none;
            transition: opacity 0.25s ease;
            cursor: auto;
        }
        .pin-lightbox.open { opacity: 1; pointer-events: all; }
        .pin-lightbox button,
        .pin-lightbox a { cursor: pointer; }

        .pin-lb-card {
            background: #FFFFFF; border-radius: 20px; overflow: hidden;
            width: auto; max-width: 92vw; max-height: 86vh;
            display: inline-flex; align-items: stretch;
            box-shadow: 0 28px 80px rgba(0,0,0,0.38);
            border: 1px solid rgba(26,21,40,0.08);
            position: relative;
        }
        .pin-lb-media {
            background: #F7F5FB; display: flex; flex-direction: column; align-items: center; justify-content: center;
            max-height: 86vh; max-width: calc(92vw - 320px); overflow: hidden; position: relative;
            padding: 0; flex: 0 1 auto;
        }
        .pin-lb-media img {
            max-width: calc(92vw - 320px); max-height: 86vh; width: auto; height: auto;
            object-fit: contain; display: block; border-radius: 0;
        }
        .pin-lb-info {
            width: 310px; flex-shrink: 0;
            padding: 24px; display: flex; flex-direction: column;
            overflow-y: auto; max-height: 86vh;
            background: #FFFFFF;
            border-left: 1px solid rgba(26,21,40,0.07);
        }
        .pin-lb-head {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            margin-bottom: 14px;
        }
        .pin-lb-cat { font-size: 10.5px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; color: #9B7FE8; margin: 0; }
        .pin-lb-close {
            width: 32px; height: 32px; border-radius: 9px;
            border: 1px solid rgba(26,21,40,0.1);
            background: #F7F5FB; color: var(--mid); font-size: 14px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            transition: background 0.18s, color 0.18s, border-color 0.18s;
        }
        .pin-lb-close:hover { background: var(--dark); color: #FFFFFF; border-color: var(--dark); }
        .pin-lb-title {
            font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800;
            letter-spacing: -0.5px; color: var(--dark); margin-bottom: 14px;
            line-height: 1.22; word-break: break-word;
        }
        .pin-lb-desc { font-size: 13.5px; color: var(--mid); line-height: 1.65; margin-bottom: 18px; }
        .pin-lb-meta-box {
            background: #F9F8FC; border: 1px solid rgba(26,21,40,0.06);
            border-radius: 12px; padding: 4px 14px; margin-bottom: 18px;
        }
        .pin-lb-meta-row {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 9px 0; border-bottom: 1px solid rgba(26,21,40,0.05);
            font-size: 12.5px;
        }
        .pin-lb-meta-row:last-child { border-bottom: none; }
        .pin-lb-meta-k { color: var(--soft); font-weight: 500; }
        .pin-lb-meta-v { color: var(--dark); font-weight: 600; text-align: right; }
        .pin-lb-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 20px; }
        .pin-lb-tag { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 7px; background: rgba(155,127,232,0.12); color: #6B4BC2; }
        .pin-lb-actions {
            margin-top: auto; padding-top: 16px;
            border-top: 1px solid rgba(26,21,40,0.07);
            display: flex; flex-direction: column; gap: 8px;
        }
        .pin-lb-cta {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%; padding: 11px 18px; border-radius: 10px;
            background: var(--dark); color: white; text-decoration: none;
            font-family: 'Syne', sans-serif; font-size: 12.5px; font-weight: 700;
            transition: background 0.2s, transform 0.18s;
        }
        .pin-lb-cta:hover { background: #2C2344; transform: translateY(-1px); }
        .pin-lb-cta-sub {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%; padding: 9px 16px; border-radius: 10px;
            background: #F7F5FB; color: var(--mid); text-decoration: none;
            border: 1px solid rgba(26,21,40,0.08);
            font-family: 'DM Sans', sans-serif; font-size: 12.5px; font-weight: 600;
            transition: border-color 0.2s, color 0.2s;
        }
        .pin-lb-cta-sub:hover { border-color: rgba(155,127,232,0.45); color: var(--dark); }
        .pin-lb-nav {
            position: fixed; top: 50%; transform: translateY(-50%); z-index: 10000;
            width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.16);
            background: rgba(20,17,29,0.78); color: white; font-size: 20px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: background 0.2s, transform 0.18s;
        }
        .pin-lb-nav:hover { background: #9B7FE8; transform: translateY(-50%) scale(1.06); }
        .pin-lb-prev { left: 20px; }
        .pin-lb-next { right: 20px; }

        @media (max-width: 1100px) { .port-grid.pinterest-mode { columns: 3; } }
        @media (max-width: 820px) {
            .pin-lb-card { flex-direction: column; width: 100%; max-height: 92vh; overflow-y: auto; }
            .pin-lb-media { max-width: 100%; max-height: 55vh; }
            .pin-lb-media img, .pin-lb-slide img { max-width: 100%; max-height: 55vh; }
            .pin-lb-info { width: 100%; border-left: none; border-top: 1px solid rgba(26,21,40,0.07); }
        }
        @media (max-width: 640px) {
            .port-grid.pinterest-mode {
                columns: auto;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                align-items: start;
            }
            .port-grid.pinterest-mode .port-card {
                margin-bottom: 0;
            }
        }

        /* ── FOOTER ── */
        .port-footer { position:relative; z-index:1; padding:36px 48px; border-top:1px solid rgba(167,139,239,0.1); display:flex; align-items:center; justify-content:space-between; }
        .footer-logo { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; letter-spacing:-0.5px; color:var(--dark); text-decoration:none; display:flex; align-items:center; gap:4px; }
        .footer-logo-grad { background:var(--grad-main); background-size:200%; -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; animation:gradShift 5s ease infinite; }

        /* ── RESPONSIVE ── */
        @media (max-width:1100px) { .port-grid { columns:2; } }
        @media (max-width:700px)  {
            .port-grid { columns:1; }
            .port-hero, .port-grid-wrap, .filter-wrap { padding-left:24px; padding-right:24px; }
            .filter-bar { border-radius:20px; }
            .port-footer { padding:28px 24px; flex-direction:column; gap:12px; text-align:center; }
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
    @include('components.landing.studio-theme')
    <style>
        /* Archive Gallery Override: Soft Blue + Warm Yellow Wash ONLY in Top Header, Pure Crisp White Behind Collage Grid! */
        body {
            background-color: #FFFFFF !important;
            background-image:
                radial-gradient(circle at 86% 120px, rgba(255, 229, 102, 0.24) 0%, rgba(255, 229, 102, 0.06) 240px, rgba(255, 229, 102, 0) 420px),
                linear-gradient(180deg, #EAF2FD 0%, #F2F7FE 230px, #FFFFFF 420px, #FFFFFF 100%) !important;
            background-size: 100% 100%, 100% 100% !important;
            background-attachment: scroll !important;
        }
        /* Keep Collage Artworks 100% True-Color Crisp (No Grain Multiply Dimming!) */
        body::after {
            display: none !important;
        }
        .port-grid-wrap {
            background: transparent !important;
        }
        /* Dark Mode Archive Override: Subtle midnight + warm lamp glow in Top Header, crisp #121524 behind Collage Grid */
        body.site-dark {
            background-color: #121524 !important;
            background-image:
                radial-gradient(circle at 86% 120px, rgba(255, 229, 102, 0.14) 0%, rgba(255, 229, 102, 0.04) 240px, rgba(255, 229, 102, 0) 420px),
                linear-gradient(180deg, #19223B 0%, #151B30 230px, #121524 420px, #121524 100%) !important;
            background-size: 100% 100%, 100% 100% !important;
            background-attachment: scroll !important;
        }
    </style>
</head>
<body>

<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

{{-- <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Navbar harus di LUAR tag <style> — letakkan setelah 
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

    </style> sebelum <body> content --}}
@include('components.landing.navbar')

<section class="port-hero">
    <div class="port-hero-eyebrow">ARCHIVE</div>
    <h1 class="port-hero-title">Selected <em>works</em></h1>
    <p class="port-hero-sub">Graphic design, UI/UX, motion, and front-end builds — filter by discipline below.</p>
</section>

<div class="filter-wrap">
    <div class="filter-bar">
        <button class="filter-btn active" data-filter="all" onclick="filterWorks(this,'all')">
            All <span class="f-count">{{ $portfolios->count() }}</span>
        </button>
        @foreach($categories as $cat)
        <button class="filter-btn" data-filter="{{ $cat->slug }}" onclick="filterWorks(this,'{{ $cat->slug }}')">
            <x-icon :name="$cat->icon" /> {{ $cat->name }}
            <span class="f-count">{{ $portfolios->where('category_id',$cat->id)->count() }}</span>
        </button>
        @endforeach
    </div>
</div>

{{-- Sub-tag pills (shown automatically in Design Graphic Pinterest mode) --}}
<div class="pin-subtags-wrap" id="pinSubTags"></div>

<div class="port-grid-wrap">
    @if($portfolios->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
            <div class="empty-title">No works yet</div>
            <p class="empty-sub">Check back soon — new work is on the way.</p>
        </div>
    @else
        <div class="col-density-bar">
            <div class="col-density-group" role="group" aria-label="Grid columns">
                <span class="col-density-label">Columns</span>
                <button type="button" class="col-density-btn active" data-cols="4" onclick="setGridCols(4)">4</button>
                <button type="button" class="col-density-btn" data-cols="5" onclick="setGridCols(5)">5</button>
                <button type="button" class="col-density-btn" data-cols="6" onclick="setGridCols(6)">6</button>
            </div>
        </div>
        <div class="port-grid cols-4" id="portGrid">
            @foreach($portfolios as $work)
            @php
                $catSlug   = $work->category->slug ?? 'default';
                $slugMap   = ['graphic-design'=>'graphic','design-graphic'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','uiux-designer'=>'uiux','web-dev'=>'webdev','web-front-end-developer'=>'webdev'];
                $css       = $slugMap[$catSlug] ?? 'default';
                $isGraphic = str_contains(strtolower($catSlug), 'graphic');
                $slides    = $work->public_slide_urls;
                $slideCount = count($slides);
            @endphp
            <a class="port-item {{ $isGraphic ? 'is-graphic-pin' : '' }}"
               href="{{ route('landing.portfolio.show', $work->id) }}"
               data-cat="{{ $catSlug }}"
               data-type="{{ $work->work_type ?? '' }}"
               data-title="{{ $work->title }}"
               data-desc="{{ $work->description }}"
               data-year="{{ $work->year }}"
               data-cat-name="{{ $work->category->name ?? 'Design' }}"
               data-img="{{ $slides[0] ?? '' }}"
               data-slides='@json($slides)'
               data-slide-idx="0"
               data-tools="{{ implode(',', (array)($work->tools_used ?? [])) }}"
               onclick="handleItemClick(event, this)">

                <div class="port-item-thumb thumb-{{ $css }}">
                    @php $isAboveFold = $loop->index < 4; @endphp
                    @if($slideCount > 1)
                        <div class="pin-slide-viewport">
                            <div class="pin-slide-track">
                                @foreach($slides as $sIdx => $slideUrl)
                                    <div class="pin-slide-item">
                                        <img src="{{ $slideUrl }}" alt="{{ $work->title }} — Slide {{ $sIdx + 1 }}" loading="{{ ($isAboveFold && $sIdx === 0) ? 'eager' : 'lazy' }}" @if($isAboveFold && $sIdx === 0) fetchpriority="high" @endif decoding="async">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif(!empty($slides))
                        <img src="{{ $slides[0] }}" alt="{{ $work->title }}" loading="{{ $isAboveFold ? 'eager' : 'lazy' }}" @if($isAboveFold) fetchpriority="high" @endif decoding="async" class="pin-main-img">
                    @else
                        <div class="port-thumb-placeholder">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        </div>
                    @endif
                    @if($slideCount > 1)
                        <div class="pin-carousel-badge" title="Carousel · {{ $slideCount }} slides">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="7" y="7" width="13" height="13" rx="2"/><path d="M4 17V5a2 2 0 0 1 2-2h12"/></svg>
                            <span>{{ $slideCount }}</span>
                        </div>
                        <div class="pin-peek-dots" aria-hidden="true">
                            @for($d = 0; $d < min($slideCount, 6); $d++)
                                <span class="pin-peek-dot {{ $d === 0 ? 'active' : '' }}"></span>
                            @endfor
                        </div>
                        <button type="button" class="pin-peek-nav pin-peek-prev" onclick="peekSlide(event, this, -1)" aria-label="Prev slide">‹</button>
                        <button type="button" class="pin-peek-nav pin-peek-next" onclick="peekSlide(event, this, 1)" aria-label="Next slide">›</button>
                    @endif
                    <div class="port-item-overlay">
                        <div class="pin-overlay-title">{{ $work->title }}</div>
                        <div class="pin-overlay-meta">{{ $work->work_type ? $work->work_type . ' · ' : '' }}{{ $work->year }}{{ $slideCount > 1 ? ' · ' . $slideCount . ' Slides' : '' }} · Quick View</div>
                        <span class="overlay-view-btn">View Project ↗</span>
                    </div>
                    @if($work->work_type)
                        <div style="position:absolute;top:12px;left:12px;z-index:3;font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:100px;background:rgba(26,21,40,0.74);backdrop-filter:blur(8px);color:#F5F2FF;letter-spacing:0.3px;">{{ $work->work_type }}</div>
                    @endif
                    @if($work->is_featured)
                        <div class="port-featured-badge">★ Featured</div>
                    @endif
                </div>

                <div class="port-item-body">
                    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:8px;">
                        <span class="port-item-cat cat-{{ $css }}" style="margin-bottom:0;">
                            <x-icon :name="$work->category->icon ?? 'sparkles'" /> {{ $work->category->name ?? 'Uncategorized' }}
                        </span>
                        @if($work->work_type)
                            <span style="font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:100px;background:rgba(155,127,232,0.14);color:#7C5CE6;">{{ $work->work_type }}</span>
                        @endif
                    </div>
                    <div class="port-item-title">{{ $work->title }}</div>
                    <div class="port-item-desc">{{ $work->description }}</div>
                </div>

                <div class="port-item-footer">
                    <span class="port-item-year">{{ $work->year }}</span>
                    <div class="port-item-tools">
                        @foreach(array_slice((array)($work->tools_used ?? []), 0, 3) as $tool)
                            <span class="tool-pill">{{ $tool }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="filter-empty" id="filterEmpty">
            <div class="empty-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
            <div class="empty-title">Nothing in this category</div>
            <p class="empty-sub">Try a different filter.</p>
        </div>
    @endif
</div>

@include('components.landing.footer')

{{-- Pinterest Pin Lightbox Modal --}}
<div class="pin-lightbox" id="pinLightbox" role="dialog" aria-modal="true" aria-label="Quick view">
    <button type="button" class="pin-lb-nav pin-lb-prev" onclick="stepPin(-1)" aria-label="Previous">‹</button>
    <div class="pin-lb-card">
        <div class="pin-lb-media">
            <div class="pin-lb-stage">
                <span class="pin-lb-slide-counter" id="pinLbSlideCounter">01 / 01</span>
                <button type="button" class="pin-lb-slide-btn pin-lb-slide-prev" id="pinLbSlidePrev" onclick="stepLbSlide(-1)" aria-label="Previous slide">‹</button>
                <div class="pin-lb-track" id="pinLbTrack"></div>
                <button type="button" class="pin-lb-slide-btn pin-lb-slide-next" id="pinLbSlideNext" onclick="stepLbSlide(1)" aria-label="Next slide">›</button>
            </div>
            <div class="pin-lb-strip" id="pinLbStrip"></div>
        </div>
        <div class="pin-lb-info">
            <div class="pin-lb-head">
                <div class="pin-lb-cat" id="pinLbCat">DESIGN GRAPHIC</div>
                <button type="button" class="pin-lb-close" onclick="closePinLightbox()" aria-label="Close">✕</button>
            </div>
            <h2 class="pin-lb-title" id="pinLbTitle">—</h2>
            <p class="pin-lb-desc" id="pinLbDesc"></p>
            <div class="pin-lb-meta-box" id="pinLbMetaBox">
                <div class="pin-lb-meta-row">
                    <span class="pin-lb-meta-k">Category</span>
                    <span class="pin-lb-meta-v" id="pinLbMetaCat">—</span>
                </div>
                <div class="pin-lb-meta-row" id="pinLbMetaTypeRow" style="display:none;">
                    <span class="pin-lb-meta-k">Type</span>
                    <span class="pin-lb-meta-v" id="pinLbMetaType">—</span>
                </div>
                <div class="pin-lb-meta-row">
                    <span class="pin-lb-meta-k">Year</span>
                    <span class="pin-lb-meta-v" id="pinLbMetaYear">—</span>
                </div>
                <div class="pin-lb-meta-row">
                    <span class="pin-lb-meta-k">Format</span>
                    <span class="pin-lb-meta-v" id="pinLbMetaFormat">Single Artwork</span>
                </div>
            </div>
            <div class="pin-lb-tags" id="pinLbTags"></div>
            <div class="pin-lb-actions">
                <a id="pinLbLink" href="#" class="pin-lb-cta">View Full Details ↗</a>
                <a href="{{ route('landing.contact') }}" class="pin-lb-cta-sub">Inquire Similar Work</a>
            </div>
        </div>
    </div>
    <button type="button" class="pin-lb-nav pin-lb-next" onclick="stepPin(1)" aria-label="Next">›</button>
</div>

<script>
const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
let mx=-120,my=-120,rx=-120,ry=-120;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
(function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
document.querySelectorAll('a,button').forEach(el=>{
    el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';ring.style.borderColor='rgba(167,139,239,0.6)';});
    el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';ring.style.borderColor='rgba(167,139,239,0.45)';});
});

let activeCat = 'all';
let activeSubTag = 'all';
let visiblePins = [];
let currentPinIdx = 0;

function isGraphicCat(slug) {
    return slug && slug.toLowerCase().includes('graphic');
}

function buildSubTags(cat) {
    const wrap = document.getElementById('pinSubTags');
    if (!wrap) return;
    const tagSet = new Set();
    document.querySelectorAll('.port-item').forEach(item => {
        if (cat === 'all' || item.dataset.cat === cat) {
            if (item.dataset.type && item.dataset.type.trim()) {
                tagSet.add(item.dataset.type.trim());
            }
            if (isGraphicCat(cat) && item.dataset.tools) {
                item.dataset.tools.split(',').map(t => t.trim()).filter(Boolean).forEach(t => tagSet.add(t));
            }
        }
    });
    if (tagSet.size === 0) {
        wrap.classList.remove('show');
        wrap.innerHTML = '';
        activeSubTag = 'all';
        return;
    }
    wrap.innerHTML = '';
    const mkBtn = (label, val) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'pin-subtag' + (activeSubTag === val ? ' active' : '');
        b.textContent = label;
        b.onclick = () => {
            activeSubTag = val;
            wrap.querySelectorAll('.pin-subtag').forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            applyFilters();
        };
        return b;
    };
    wrap.appendChild(mkBtn('All Types', 'all'));
    tagSet.forEach(t => wrap.appendChild(mkBtn(t, t.toLowerCase())));
    wrap.classList.add('show');
}

function applyFilters() {
    const grid = document.getElementById('portGrid');
    let visible = 0;
    let allVisibleGraphic = true;
    visiblePins = [];

    document.querySelectorAll('.port-item').forEach(item => {
        const catOk = activeCat === 'all' || item.dataset.cat === activeCat;
        const tools = (item.dataset.tools || '').toLowerCase().split(',').map(s => s.trim()).filter(Boolean);
        const wType = (item.dataset.type || '').toLowerCase().trim();
        const tagOk = activeSubTag === 'all' || wType === activeSubTag || tools.includes(activeSubTag);
        const show = catOk && tagOk;
        item.style.display = show ? '' : 'none';
        if (show) {
            visible++;
            if (item.classList.contains('is-graphic-pin')) {
                visiblePins.push(item);
            } else {
                allVisibleGraphic = false;
            }
        }
    });

    const usePinColumns = isGraphicCat(activeCat) || (visible > 0 && allVisibleGraphic);
    if (grid) grid.classList.toggle('pinterest-mode', usePinColumns);

    const empty = document.getElementById('filterEmpty');
    if (empty) empty.classList.toggle('show', visible === 0);
}

function filterWorks(btn, cat) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeCat = cat;
    activeSubTag = 'all';
    buildSubTags(cat);
    applyFilters();
}

let lbSlides = [];
let lbSlideIdx = 0;

// Smooth Horizontal Sliding Track directly on Pinterest Pin
function peekSlide(e, btn, dir) {
    e.preventDefault();
    e.stopPropagation();
    const card = btn.closest('.port-item');
    if (!card) return;
    const slides = JSON.parse(card.dataset.slides || '[]');
    if (slides.length < 2) return;
    let idx = parseInt(card.dataset.slideIdx || '0', 10);
    idx = (idx + dir + slides.length) % slides.length;
    card.dataset.slideIdx = String(idx);
    const track = card.querySelector('.pin-slide-track');
    if (track) {
        track.style.transform = `translate3d(-${idx * 100}%, 0, 0)`;
    }
    const dots = card.querySelectorAll('.pin-peek-dot');
    dots.forEach((d, i) => d.classList.toggle('active', i === (idx % dots.length)));
}

// Pinterest Quick-Peek Lightbox (smooth horizontal slide track for multi-slide carousels)
function handleItemClick(e, el) {
    if (!el.classList.contains('is-graphic-pin') || !el.dataset.img) return;
    e.preventDefault();
    currentPinIdx = Math.max(0, visiblePins.indexOf(el));
    renderPinLightbox(el, parseInt(el.dataset.slideIdx || '0', 10));
    document.getElementById('pinLightbox').classList.add('open');
    document.body.classList.add('lb-open');
    document.body.style.overflow = 'hidden';
}

function renderPinLightbox(el, startSlide = 0) {
    lbSlides = JSON.parse(el.dataset.slides || '[]');
    if (!lbSlides.length && el.dataset.img) lbSlides = [el.dataset.img];
    lbSlideIdx = Math.min(Math.max(0, startSlide), Math.max(0, lbSlides.length - 1));

    const catName = el.dataset.catName || 'Design Graphic';
    const wType   = (el.dataset.type || '').trim();
    const wYear   = el.dataset.year || '—';

    document.getElementById('pinLbCat').textContent = wType ? `${catName} · ${wType}` : `${catName} · ${wYear}`;
    document.getElementById('pinLbTitle').textContent = el.dataset.title || '';
    const descEl = document.getElementById('pinLbDesc');
    descEl.textContent = el.dataset.desc || '';
    descEl.style.display = el.dataset.desc ? '' : 'none';
    document.getElementById('pinLbLink').href = el.getAttribute('href') || '#';

    // Populate structured details box
    document.getElementById('pinLbMetaCat').textContent = catName;
    document.getElementById('pinLbMetaYear').textContent = wYear;
    document.getElementById('pinLbMetaFormat').textContent = lbSlides.length > 1 ? `${lbSlides.length} Slides Carousel` : 'Single Artwork';
    const typeRow = document.getElementById('pinLbMetaTypeRow');
    if (wType) {
        typeRow.style.display = '';
        document.getElementById('pinLbMetaType').textContent = wType;
    } else {
        typeRow.style.display = 'none';
    }

    const tagsEl = document.getElementById('pinLbTags');
    tagsEl.innerHTML = '';
    const toolsList = (el.dataset.tools || '').split(',').map(t => t.trim()).filter(Boolean);
    tagsEl.style.display = toolsList.length ? '' : 'none';
    toolsList.forEach(t => {
        const s = document.createElement('span');
        s.className = 'pin-lb-tag';
        s.textContent = t;
        tagsEl.appendChild(s);
    });

    // Build smooth sliding track once per opened pin
    const mediaBox = document.querySelector('.pin-lb-media');
    if (mediaBox) mediaBox.style.width = '';

    const track = document.getElementById('pinLbTrack');
    track.style.transition = 'none';
    track.innerHTML = '';

    function fitCarouselWidth(imgEl) {
        if (!mediaBox || lbSlides.length <= 1 || window.innerWidth <= 820) return;
        if (!imgEl.naturalWidth || !imgEl.naturalHeight) return;
        const maxH = window.innerHeight * 0.86 - 68;
        const maxW = window.innerWidth * 0.92 - 320;
        const ratio = imgEl.naturalWidth / imgEl.naturalHeight;
        const idealW = Math.min(maxW, Math.round(maxH * ratio));
        mediaBox.style.width = Math.max(160, idealW) + 'px';
    }

    lbSlides.forEach((src, i) => {
        const slide = document.createElement('div');
        slide.className = 'pin-lb-slide';
        const img = document.createElement('img');
        img.src = src;
        img.alt = `${el.dataset.title || ''} — Slide ${i + 1}`;
        if (i === lbSlideIdx) {
            if (img.complete && img.naturalWidth) fitCarouselWidth(img);
            else img.addEventListener('load', () => fitCarouselWidth(img), { once: true });
        }
        slide.appendChild(img);
        track.appendChild(slide);
    });
    track.style.transform = `translate3d(-${lbSlideIdx * 100}%, 0, 0)`;
    requestAnimationFrame(() => {
        track.style.transition = 'transform 0.45s cubic-bezier(0.22, 1, 0.36, 1)';
    });

    renderLbSlide(true);
}

function renderLbSlide(skipTransform = false) {
    const track = document.getElementById('pinLbTrack');
    const counter = document.getElementById('pinLbSlideCounter');
    const prevBtn = document.getElementById('pinLbSlidePrev');
    const nextBtn = document.getElementById('pinLbSlideNext');
    const strip = document.getElementById('pinLbStrip');

    if (track && !skipTransform) {
        track.style.transform = `translate3d(-${lbSlideIdx * 100}%, 0, 0)`;
    }
    const isMulti = lbSlides.length > 1;
    const mediaBox = document.querySelector('.pin-lb-media');
    if (mediaBox) mediaBox.classList.toggle('is-carousel', isMulti);
    counter.classList.toggle('show', isMulti);
    prevBtn.classList.toggle('show', isMulti);
    nextBtn.classList.toggle('show', isMulti);
    strip.classList.toggle('show', isMulti);

    if (isMulti) {
        counter.textContent = `${String(lbSlideIdx + 1).padStart(2, '0')} / ${String(lbSlides.length).padStart(2, '0')}`;
        strip.innerHTML = '';
        lbSlides.forEach((src, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'pin-lb-thumb' + (i === lbSlideIdx ? ' active' : '');
            btn.onclick = () => { lbSlideIdx = i; renderLbSlide(); };
            const ti = document.createElement('img');
            ti.src = src;
            ti.alt = `Slide ${i + 1}`;
            btn.appendChild(ti);
            strip.appendChild(btn);
        });
    }
}

function stepLbSlide(dir) {
    if (lbSlides.length < 2) return;
    lbSlideIdx = (lbSlideIdx + dir + lbSlides.length) % lbSlides.length;
    renderLbSlide();
}

function stepPin(dir) {
    if (!visiblePins.length) return;
    currentPinIdx = (currentPinIdx + dir + visiblePins.length) % visiblePins.length;
    renderPinLightbox(visiblePins[currentPinIdx], 0);
}

function closePinLightbox() {
    document.getElementById('pinLightbox').classList.remove('open');
    document.body.classList.remove('lb-open');
    document.body.style.overflow = '';
}

document.getElementById('pinLightbox')?.addEventListener('click', e => {
    if (e.target.id === 'pinLightbox') closePinLightbox();
});
document.addEventListener('keydown', e => {
    const lb = document.getElementById('pinLightbox');
    if (!lb || !lb.classList.contains('open')) return;
    if (e.key === 'Escape') closePinLightbox();
    if (e.key === 'ArrowRight') {
        if (lbSlides.length > 1 && lbSlideIdx < lbSlides.length - 1) stepLbSlide(1);
        else stepPin(1);
    }
    if (e.key === 'ArrowLeft') {
        if (lbSlides.length > 1 && lbSlideIdx > 0) stepLbSlide(-1);
        else stepPin(-1);
    }
});

function setGridCols(n) {
    const cols = [4, 5, 6].includes(Number(n)) ? Number(n) : 4;
    const grid = document.getElementById('portGrid');
    if (grid) {
        grid.classList.remove('cols-4', 'cols-5', 'cols-6');
        grid.classList.add('cols-' + cols);
    }
    document.querySelectorAll('.col-density-btn').forEach(btn => {
        btn.classList.toggle('active', Number(btn.dataset.cols) === cols);
    });
    localStorage.setItem('kap_archive_cols', String(cols));
}

// Auto-activate category from ?category=slug query param, and apply Pinterest mode immediately on load
(function initFromQuery() {
    const savedCols = parseInt(localStorage.getItem('kap_archive_cols') || '4', 10);
    setGridCols(savedCols);
    const params = new URLSearchParams(window.location.search);
    const cat = params.get('category');
    if (cat) {
        const btn = document.querySelector(`.filter-btn[data-filter="${CSS.escape(cat)}"]`);
        if (btn) { filterWorks(btn, cat); return; }
    }
    buildSubTags('all');
    applyFilters();
})();

</script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
<script>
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
@include('components.landing.artwork-guard')
</body>
</html>