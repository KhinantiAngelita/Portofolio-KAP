{{-- resources/views/landing/portfolio-detail.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit($portfolio->description, 160) }}">
    <title>{{ $portfolio->title }} — Creative Portfolio</title>

    {{-- Open Graph --}}
    <meta property="og:title"       content="{{ $portfolio->title }}">
    <meta property="og:description" content="{{ Str::limit($portfolio->description, 160) }}">
    @if($portfolio->thumbnail_url)
    <meta property="og:image"       content="{{ Storage::url($portfolio->thumbnail_url) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FC;
            --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
        }
        html { scroll-behavior:smooth; }
        body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--dark); overflow-x:hidden; cursor:none; }

        /* ── CURSOR ── */
        .cursor      { position:fixed; width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,#A78BEF,#F0A8C8); pointer-events:none; z-index:9999; transform:translate(-50%,-50%); mix-blend-mode:multiply; }
        .cursor-ring { position:fixed; width:32px; height:32px; border-radius:50%; border:1.5px solid rgba(167,139,239,0.45); pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:left 0.13s ease,top 0.13s ease,width 0.2s,height 0.2s; }

        /* ── BG ── */
        .bg-blob { position:fixed; border-radius:50%; filter:blur(100px); opacity:0.25; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:600px; height:600px; background:var(--purple); top:-200px; right:-150px; animation:bd 18s ease-in-out infinite; }
        .bg-blob-2 { width:400px; height:400px; background:var(--blue);   bottom:-100px; left:-80px; animation:bd 22s ease-in-out infinite reverse; }
        @keyframes bd       { 0%,100%{transform:translate(0,0)} 50%{transform:translate(25px,-20px)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes fadeUp   { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeIn   { from{opacity:0} to{opacity:1} }

        /* ── HERO ── */
        .detail-hero {
            position: relative; z-index: 1;
            padding: 100px 80px 0;
            max-width: 1200px; margin: 0 auto;
        }

        /* Back link */
        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--soft); text-decoration: none;
            padding: 8px 16px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.15); background: white;
            margin-bottom: 40px; transition: all 0.2s;
            animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both;
        }
        .back-link:hover { color:var(--dark); border-color:rgba(167,139,239,0.4); gap:12px; }
        .back-arrow { transition: transform 0.2s; }
        .back-link:hover .back-arrow { transform: translateX(-3px); }

        /* Hero split layout */
        .hero-grid {
            display: grid; grid-template-columns: 1fr 420px;
            gap: 60px; align-items: start;
            margin-bottom: 60px;
        }

        .hero-left { animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.05s both; }

        .hero-meta {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        .hero-cat {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 700; padding: 5px 14px;
            border-radius: 100px; letter-spacing: 0.5px;
        }
        .hero-year {
            font-size: 12px; color: var(--soft);
            padding: 5px 12px; border-radius: 100px;
            background: var(--bg); border: 1px solid rgba(167,139,239,0.12);
        }
        .hero-featured {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 700; padding: 5px 12px;
            border-radius: 100px; background: rgba(255,220,80,0.15);
            color: #8A6000; border: 1px solid rgba(255,200,50,0.25);
        }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(36px, 4.5vw, 60px);
            font-weight: 800; letter-spacing: -2px; line-height: 1.05;
            color: var(--dark); margin-bottom: 20px;
        }

        .hero-desc {
            font-size: 16px; color: var(--mid); line-height: 1.75;
            margin-bottom: 32px; max-width: 560px;
        }

        /* CTA row */
        .hero-ctas { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-dark {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; border-radius: 100px; border: none;
            cursor: pointer; font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700; color: white;
            background: var(--dark); text-decoration: none;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-dark::before { content:''; position:absolute; inset:0; background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s; }
        .btn-dark:hover   { transform:translateY(-2px); box-shadow:0 10px 28px rgba(26,21,40,0.22); }
        .btn-dark:hover::before { opacity:1; }
        .btn-dark span    { position:relative; z-index:1; }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.25); background: white;
            font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 500;
            color: var(--mid); text-decoration: none; cursor: pointer;
            transition: all 0.2s;
        }
        .btn-ghost:hover { border-color:rgba(167,139,239,0.5); color:var(--dark); }

        /* ── RIGHT: Info card ── */
        .info-card {
            background: white; border-radius: 24px;
            border: 1px solid rgba(167,139,239,0.1);
            padding: 28px;
            box-shadow: 0 8px 32px rgba(167,139,239,0.07);
            position: sticky; top: 100px;
            animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }
        .info-card-title {
            font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase; color: var(--soft);
            margin-bottom: 20px; padding-bottom: 14px;
            border-bottom: 1px solid rgba(167,139,239,0.1);
        }
        .info-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            gap: 12px; padding: 12px 0;
            border-bottom: 1px solid rgba(167,139,239,0.07);
        }
        .info-row:last-of-type { border-bottom: none; }
        .info-label { font-size: 12px; color: var(--soft); font-weight: 500; flex-shrink: 0; }
        .info-value { font-size: 13px; color: var(--dark); font-weight: 600; text-align: right; }

        /* Tools list in info card */
        .tools-wrap { display: flex; flex-wrap: wrap; gap: 6px; justify-content: flex-end; }
        .tool-badge {
            font-size: 11px; font-weight: 600; padding: 4px 10px;
            border-radius: 8px; background: var(--bg); color: var(--mid);
            border: 1px solid rgba(167,139,239,0.12);
        }

        /* ── HERO IMAGE ── */
        .hero-image-wrap {
            position: relative; z-index: 1;
            max-width: 1200px; margin: 0 auto;
            padding: 0 80px 60px;
            animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.15s both;
        }
        .hero-image {
            width: 100%; border-radius: 24px; overflow: hidden;
            background: var(--bg);
            aspect-ratio: 16/8;
            display: flex; align-items: center; justify-content: center;
            font-size: 80px; position: relative;
            box-shadow: 0 24px 64px rgba(26,21,40,0.1);
        }
        .hero-image img {
            width: 100%; height: 100%; object-fit: cover;
            border-radius: 24px;
        }

        /* ── BODY CONTENT ── */
        .detail-body {
            position: relative; z-index: 1;
            max-width: 1200px; margin: 0 auto;
            padding: 0 80px 80px;
            display: grid; grid-template-columns: 1fr 420px;
            gap: 60px; align-items: start;
        }

        /* Left: content sections */
        .content-section { margin-bottom: 48px; }
        .content-section:last-child { margin-bottom: 0; }

        .section-label {
            font-size: 11px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft);
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 16px;
        }
        .section-label::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .section-heading {
            font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800;
            letter-spacing: -0.5px; color: var(--dark); margin-bottom: 14px;
        }

        .section-text {
            font-size: 15px; color: var(--mid); line-height: 1.8;
            white-space: pre-line;
        }

        /* ── IMAGE GALLERY ── */
        .gallery-grid {
            display: grid; grid-template-columns: repeat(2, 1fr);
            gap: 14px; margin-top: 16px;
        }
        .gallery-item {
            border-radius: 16px; overflow: hidden;
            aspect-ratio: 4/3; cursor: zoom-in;
            background: var(--bg);
            display: flex; align-items: center; justify-content: center;
            position: relative; font-size: 32px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .gallery-item:hover { transform:scale(1.02); box-shadow:0 12px 32px rgba(167,139,239,0.15); }
        .gallery-item img { width:100%; height:100%; object-fit:cover; }
        .gallery-item.wide { grid-column: span 2; aspect-ratio: 16/6; }

        /* ── RIGHT STICKY SIDEBAR ── */
        .detail-sidebar { position: sticky; top: 100px; }

        /* Next / prev project nav */
        .project-nav { display: flex; flex-direction: column; gap: 12px; }
        .project-nav-title {
            font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--soft); margin-bottom: 4px;
        }
        .project-nav-card {
            display: flex; align-items: center; gap: 14px;
            padding: 16px; border-radius: 16px; text-decoration: none;
            background: white; border: 1px solid rgba(167,139,239,0.1);
            transition: all 0.25s;
        }
        .project-nav-card:hover {
            border-color: rgba(167,139,239,0.35);
            box-shadow: 0 8px 24px rgba(167,139,239,0.1);
            transform: translateY(-2px);
        }
        .nav-thumb {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .nav-direction { font-size: 10px; color: var(--soft); margin-bottom: 3px; }
        .nav-title     { font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:var(--dark); }
        .nav-cat       { font-size:11px; color:var(--soft); margin-top:2px; }

        /* Share card */
        .share-card {
            background: var(--dark); border-radius: 20px; padding: 24px;
            margin-top: 16px; position: relative; overflow: hidden;
        }
        .share-card::before {
            content:''; position:absolute; inset:0;
            background:radial-gradient(ellipse at 30% 50%,rgba(167,139,239,0.25) 0%,transparent 60%);
            pointer-events:none;
        }
        .share-title { font-family:'Syne',sans-serif; font-size:16px; font-weight:800; color:white; margin-bottom:6px; position:relative; z-index:1; }
        .share-sub   { font-size:12px; color:rgba(255,255,255,0.45); margin-bottom:20px; position:relative; z-index:1; }
        .share-btns  { display:flex; gap:8px; position:relative; z-index:1; flex-wrap:wrap; }
        .share-btn {
            display:inline-flex; align-items:center; gap:6px; padding:9px 16px;
            border-radius:100px; font-size:12px; font-weight:600;
            cursor:pointer; border:none; transition:all 0.2s; text-decoration:none;
        }
        .share-btn.copy   { background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.8); }
        .share-btn.copy:hover { background:rgba(255,255,255,0.2); color:white; }
        .share-btn.wa     { background:rgba(37,211,102,0.2); color:#25D366; }
        .share-btn.wa:hover { background:rgba(37,211,102,0.3); }

        /* Category colour helpers */
        .cat-graphic { background:rgba(198,222,255,0.5); color:#3A7ACC; }
        .cat-motion  { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .cat-video   { background:rgba(255,214,236,0.5); color:#CC5A8C; }
        .cat-uiux    { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .cat-webdev  { background:rgba(200,245,220,0.5); color:#3A8C5A; }
        .cat-default { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .thumb-graphic { background:rgba(198,222,255,0.25); }
        .thumb-motion  { background:rgba(221,208,255,0.25); }
        .thumb-video   { background:rgba(255,214,236,0.25); }
        .thumb-uiux    { background:rgba(255,227,200,0.25); }
        .thumb-webdev  { background:rgba(200,245,220,0.25); }
        .thumb-default { background:rgba(221,208,255,0.25); }

        /* ── LIGHTBOX ── */
        .lightbox {
            position: fixed; inset: 0; background: rgba(15,12,26,0.92);
            backdrop-filter: blur(12px); z-index: 1000;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        .lightbox.open { opacity:1; pointer-events:all; }
        .lightbox img  { max-width:90vw; max-height:85vh; border-radius:16px; object-fit:contain; }
        .lightbox-close {
            position: absolute; top: 24px; right: 28px;
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            color: white; font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s;
        }
        .lightbox-close:hover { background:rgba(255,255,255,0.2); }

        /* ── MORE WORKS ── */
        .more-section {
            position: relative; z-index: 1;
            max-width: 1200px; margin: 0 auto;
            padding: 0 80px 80px;
        }
        .more-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px;
        }
        .more-title { font-family:'Syne',sans-serif; font-size:22px; font-weight:800; letter-spacing:-0.5px; color:var(--dark); }
        .more-link  { font-size:13px; color:#A78BEF; text-decoration:none; font-weight:600; transition:opacity 0.2s; }
        .more-link:hover { opacity:0.7; }

        .more-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; }
        .more-card {
            border-radius:18px; overflow:hidden; background:white;
            border:1px solid rgba(167,139,239,0.1); text-decoration:none;
            transition:transform 0.25s,box-shadow 0.25s; display:block;
        }
        .more-card:hover { transform:translateY(-4px); box-shadow:0 12px 32px rgba(167,139,239,0.12); }
        .more-thumb {
            height:160px; display:flex; align-items:center; justify-content:center;
            font-size:40px; overflow:hidden; position:relative;
        }
        .more-thumb img { width:100%; height:100%; object-fit:cover; }
        .more-body { padding:16px; }
        .more-cat   { font-size:10px; font-weight:700; padding:3px 10px; border-radius:100px; display:inline-block; margin-bottom:7px; }
        .more-name  { font-family:'Syne',sans-serif; font-size:13.5px; font-weight:800; color:var(--dark); letter-spacing:-0.3px; }
        .more-year  { font-size:11px; color:var(--soft); margin-top:4px; }

        /* ── FOOTER ── */
        .detail-footer {
            position:relative; z-index:1;
            padding:32px 80px;
            border-top:1px solid rgba(167,139,239,0.1);
            display:flex; align-items:center; justify-content:space-between;
        }
        .footer-logo { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; letter-spacing:-0.5px; color:var(--dark); text-decoration:none; display:flex; align-items:center; gap:4px; }
        .footer-logo-grad { background:var(--grad-main); background-size:200%; -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; animation:gradShift 5s ease infinite; }

        /* ── RESPONSIVE ── */
        @media (max-width:1000px) {
            .hero-grid, .detail-body { grid-template-columns:1fr; }
            .detail-hero, .hero-image-wrap, .detail-body, .more-section, .detail-footer { padding-left:32px; padding-right:32px; }
            .info-card { position:static; }
            .detail-sidebar { position:static; }
            .more-grid { grid-template-columns:repeat(2,1fr); }
        }
        @media (max-width:600px) {
            .detail-hero, .hero-image-wrap, .detail-body, .more-section, .detail-footer { padding-left:20px; padding-right:20px; }
            .more-grid { grid-template-columns:1fr; }
            .gallery-grid { grid-template-columns:1fr; }
            .gallery-item.wide { grid-column:span 1; }
            .detail-footer { flex-direction:column; gap:12px; text-align:center; }
        }
    </style>
</head>
<body>

<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

{{-- Navbar --}}
@include('components.landing.navbar')

@php
    $catSlug = $portfolio->category->slug ?? 'default';
    $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];
    $css     = $slugMap[$catSlug] ?? 'default';
    $bgMap   = ['graphic'=>'rgba(198,222,255,0.25)','motion'=>'rgba(221,208,255,0.25)','video'=>'rgba(255,214,236,0.25)','uiux'=>'rgba(255,227,200,0.25)','webdev'=>'rgba(200,245,220,0.25)','default'=>'rgba(221,208,255,0.25)'];
@endphp

{{-- ── HERO ── --}}
<div class="detail-hero">
    <a href="{{ route('landing.portfolio') }}" class="back-link">
        <span class="back-arrow">←</span> Back to Portfolio
    </a>

    <div class="hero-grid">

        {{-- Left: title + desc --}}
        <div class="hero-left">
            <div class="hero-meta">
                <span class="hero-cat cat-{{ $css }}">
                    {{ $portfolio->category->icon ?? '' }} {{ $portfolio->category->name ?? 'Uncategorized' }}
                </span>
                <span class="hero-year">{{ $portfolio->year }}</span>
                @if($portfolio->is_featured)
                    <span class="hero-featured">★ Featured</span>
                @endif
            </div>

            <h1 class="hero-title">{{ $portfolio->title }}</h1>
            <p class="hero-desc">{{ $portfolio->description }}</p>

            <div class="hero-ctas">
                @if($portfolio->live_url && $portfolio->show_live_url)
                    <a href="{{ $portfolio->live_url }}" target="_blank" rel="noopener" class="btn-dark">
                        <span>View Live Project ↗</span>
                    </a>
                @endif
                <a href="{{ route('landing.contact') }}" class="btn-ghost">
                    Hire Me for Similar Work
                </a>
            </div>
        </div>

        {{-- Right: info card --}}
        <div class="info-card">
            <div class="info-card-title">Project Details</div>

            <div class="info-row">
                <span class="info-label">Category</span>
                <span class="info-value">{{ $portfolio->category->name ?? '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Year</span>
                <span class="info-value">{{ $portfolio->year }}</span>
            </div>
            @if($portfolio->live_url)
            <div class="info-row">
                <span class="info-label">Live URL</span>
                <span class="info-value">
                    <a href="{{ $portfolio->live_url }}" target="_blank"
                       style="color:#A78BEF;text-decoration:none;">
                        Visit ↗
                    </a>
                </span>
            </div>
            @endif
            @if(!empty($portfolio->tools_used))
            <div class="info-row" style="align-items:flex-start;">
                <span class="info-label" style="padding-top:4px;">Tools</span>
                <div class="tools-wrap">
                    @foreach($portfolio->tools_used as $tool)
                        <span class="tool-badge">{{ $tool }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ── HERO IMAGE ── --}}
<div class="hero-image-wrap">
    <div class="hero-image {{ 'thumb-'.$css }}">
        @if($portfolio->thumbnail_url)
            <img src="{{ Storage::url($portfolio->thumbnail_url) }}" alt="{{ $portfolio->title }}">
        @else
            {{ $portfolio->category->icon ?? '✦' }}
        @endif
    </div>
</div>

{{-- ── BODY ── --}}
<div class="detail-body">

    {{-- Left: content --}}
    <div>
        {{-- Description / About this project --}}
        <div class="content-section" style="animation:fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.2s both;">
            <div class="section-label">About This Project</div>
            <div class="section-text">{{ $portfolio->description }}</div>
        </div>

        {{-- Media gallery --}}
        @if($portfolio->media && $portfolio->media->count() > 0)
        <div class="content-section" style="animation:fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.25s both;">
            <div class="section-label">Gallery</div>
            <div class="gallery-grid">
                @foreach($portfolio->media as $i => $media)
                    @if($media->media_type === 'video')
                        <div class="gallery-item {{ $i === 0 ? 'wide' : '' }}"
                             style="cursor:default;background:#0F0C1A;">
                            <iframe src="{{ $media->video_embed_url }}"
                                    style="width:100%;height:100%;border:none;"
                                    allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope"
                                    allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <div class="gallery-item {{ $i === 0 ? 'wide' : '' }}"
                             onclick="openLightbox('{{ Storage::url($media->media_url) }}')">
                            <img src="{{ Storage::url($media->media_url) }}"
                                 alt="{{ $media->caption ?? $portfolio->title }}" loading="lazy">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- Tools section --}}
        @if(!empty($portfolio->tools_used))
        <div class="content-section" style="animation:fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.3s both;">
            <div class="section-label">Tools & Technologies</div>
            <div style="display:flex;flex-wrap:wrap;gap:10px;margin-top:8px;">
                @foreach($portfolio->tools_used as $tool)
                    <div style="display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:14px;background:white;border:1.5px solid rgba(167,139,239,0.12);font-size:13px;font-weight:600;color:var(--dark);">
                        {{ $tool }}
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right: sticky sidebar --}}
    <div class="detail-sidebar" style="animation:fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.25s both;">

        {{-- Prev / Next navigation --}}
        @if($prevWork || $nextWork)
        <div style="margin-bottom:16px;">
            <div class="project-nav-title">More Projects</div>
            <div class="project-nav">
                @if($prevWork)
                @php
                    $prevCss = $slugMap[$prevWork->category->slug ?? 'default'] ?? 'default';
                @endphp
                <a href="{{ route('landing.portfolio.show', $prevWork->id) }}" class="project-nav-card">
                    <div class="nav-thumb thumb-{{ $prevCss }}">
                        @if($prevWork->thumbnail_url)
                            <img src="{{ Storage::url($prevWork->thumbnail_url) }}"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:10px;" alt="">
                        @else
                            {{ $prevWork->category->icon ?? '✦' }}
                        @endif
                    </div>
                    <div>
                        <div class="nav-direction">← Previous</div>
                        <div class="nav-title">{{ Str::limit($prevWork->title, 28) }}</div>
                        <div class="nav-cat">{{ $prevWork->category->name ?? '' }}</div>
                    </div>
                </a>
                @endif

                @if($nextWork)
                @php
                    $nextCss = $slugMap[$nextWork->category->slug ?? 'default'] ?? 'default';
                @endphp
                <a href="{{ route('landing.portfolio.show', $nextWork->id) }}" class="project-nav-card">
                    <div class="nav-thumb thumb-{{ $nextCss }}">
                        @if($nextWork->thumbnail_url)
                            <img src="{{ Storage::url($nextWork->thumbnail_url) }}"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:10px;" alt="">
                        @else
                            {{ $nextWork->category->icon ?? '✦' }}
                        @endif
                    </div>
                    <div>
                        <div class="nav-direction">Next →</div>
                        <div class="nav-title">{{ Str::limit($nextWork->title, 28) }}</div>
                        <div class="nav-cat">{{ $nextWork->category->name ?? '' }}</div>
                    </div>
                </a>
                @endif
            </div>
        </div>
        @endif

        {{-- Share card --}}
        <div class="share-card">
            <div class="share-title">Like this work?</div>
            <div class="share-sub">Share it or get in touch for a similar project.</div>
            <div class="share-btns">
                <button class="share-btn copy" onclick="copyLink()">
                    <span id="copyIcon">⎘</span>
                    <span id="copyText">Copy Link</span>
                </button>
                <a href="https://wa.me/?text={{ urlencode($portfolio->title . ' — ' . request()->url()) }}"
                   target="_blank" class="share-btn wa">
                    💬 WhatsApp
                </a>
            </div>
        </div>

    </div>
</div>

{{-- ── MORE WORKS ── --}}
@if($moreWorks && $moreWorks->count() > 0)
<div class="more-section">
    <div class="more-header">
        <h2 class="more-title">More Works</h2>
        <a href="{{ route('landing.portfolio') }}" class="more-link">View all →</a>
    </div>
    <div class="more-grid">
        @foreach($moreWorks as $work)
        @php
            $mCss = $slugMap[$work->category->slug ?? 'default'] ?? 'default';
        @endphp
        <a href="{{ route('landing.portfolio.show', $work->id) }}" class="more-card">
            <div class="more-thumb thumb-{{ $mCss }}">
                @if($work->thumbnail_url)
                    <img src="{{ Storage::url($work->thumbnail_url) }}" alt="{{ $work->title }}" loading="lazy">
                @else
                    {{ $work->category->icon ?? '✦' }}
                @endif
            </div>
            <div class="more-body">
                <span class="more-cat cat-{{ $mCss }}">{{ $work->category->name ?? '' }}</span>
                <div class="more-name">{{ $work->title }}</div>
                <div class="more-year">{{ $work->year }}</div>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif

{{-- ── FOOTER ── --}}
<footer class="detail-footer">
    <a href="{{ route('landing.index') }}" class="footer-logo">
        <span class="footer-logo-grad">crea</span>tive
    </a>
    <span style="font-size:13px;color:var(--soft);">&copy; {{ date('Y') }} · All rights reserved</span>
    <a href="{{ route('landing.contact') }}"
       style="font-size:13px;color:var(--soft);text-decoration:none;transition:color 0.2s;"
       onmouseover="this.style.color='var(--dark)'"
       onmouseout="this.style.color='var(--soft)'">
        Let's work together →
    </a>
</footer>

{{-- ── LIGHTBOX ── --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button class="lightbox-close" onclick="closeLightbox()">✕</button>
    <img id="lightboxImg" src="" alt="Lightbox image">
</div>

<script>
// ── Cursor ──
const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
(function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
document.querySelectorAll('a,button').forEach(el=>{
    el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';ring.style.borderColor='rgba(167,139,239,0.6)';});
    el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';ring.style.borderColor='rgba(167,139,239,0.45)';});
});

// ── Lightbox ──
function openLightbox(src){
    document.getElementById('lightboxImg').src=src;
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow='hidden';
}
function closeLightbox(){
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow='';
}
document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeLightbox(); });

// ── Copy link ──
function copyLink(){
    navigator.clipboard.writeText(window.location.href).then(()=>{
        document.getElementById('copyIcon').textContent='✓';
        document.getElementById('copyText').textContent='Copied!';
        setTimeout(()=>{
            document.getElementById('copyIcon').textContent='⎘';
            document.getElementById('copyText').textContent='Copy Link';
        }, 2000);
    });
}

// ── Scroll reveal ──
const observer = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
        if(e.isIntersecting){ e.target.style.opacity='1'; e.target.style.transform='translateY(0)'; }
    });
}, { threshold:0.1 });
document.querySelectorAll('.content-section,.more-card').forEach(el=>{
    el.style.opacity='0';
    el.style.transform='translateY(20px)';
    el.style.transition='opacity 0.6s ease, transform 0.6s cubic-bezier(0.16,1,0.3,1)';
    observer.observe(el);
});
</script>

</body>
</html>