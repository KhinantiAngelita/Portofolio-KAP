{{-- resources/views/landing/portfolio-detail.blade.php --}}
@php
    $catSlug = $portfolio->category->slug ?? 'default';
    $slugMap = ['graphic-design'=>'graphic','design-graphic'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','ui-ux-designer'=>'uiux','web-dev'=>'webdev','web-front-end-developer'=>'webdev'];
    $css     = $slugMap[$catSlug] ?? 'default';

    // Collect uncropped image slides (cover + media images, deduplicated)
    $imageSlides = collect();
    if ($portfolio->thumbnail_url) {
        $imageSlides->push([
            'url'     => $portfolio->public_thumbnail_url,
            'caption' => $portfolio->title,
        ]);
    }
    $videoMedia = collect();
    if ($portfolio->media) {
        foreach ($portfolio->media as $m) {
            if ($m->media_type === 'video') {
                $videoMedia->push($m);
            } elseif ($m->media_url) {
                $url = \App\Models\Portfolio::publicImageUrl($m->media_url);
                if ($url && !$imageSlides->contains(fn($s) => $s['url'] === $url)) {
                    $imageSlides->push([
                        'url'     => $url,
                        'caption' => $m->caption ?: $portfolio->title,
                    ]);
                }
            }
        }
    }

    $hasDesc    = filled($portfolio->description);
    $hasTools   = !empty($portfolio->tools_used);
    $hasVideos  = $videoMedia->count() > 0;
    $hasLeftCol = $hasDesc || $hasTools || $hasVideos;
    $siteTitle  = (!empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio') ? $settings['meta_title'] : 'Kap.';
    $metaDesc   = $hasDesc ? Str::limit($portfolio->description, 160) : ($portfolio->title . ' — ' . ($portfolio->category->name ?? 'Portfolio'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDesc }}">
    <title>{{ $portfolio->title }} — {{ $siteTitle }}</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/kap-favicon.png') }}?v=2">

    {{-- Open Graph --}}
    <meta property="og:title"       content="{{ $portfolio->title }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    @if($portfolio->thumbnail_url)
    <meta property="og:image"       content="{{ $portfolio->public_thumbnail_url }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">

    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FB; --accent:#9B7FE8;
        }
        html { scroll-behavior: auto !important; }
        html.lenis, html.lenis body { height: auto; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── CONTAINER ── */
        .detail-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 108px 40px 80px;
        }

        /* ── BACK LINK ── */
        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 13px; font-weight: 500; color: var(--mid); text-decoration: none;
            padding: 8px 16px; border-radius: 10px;
            border: 1px solid rgba(26,21,40,0.09); background: #FFFFFF;
            margin-bottom: 32px;
            transition: border-color 0.2s, color 0.2s, transform 0.2s;
            animation: fadeUp 0.35s cubic-bezier(0.16,1,0.3,1) both;
        }
        .back-link:hover { color: var(--dark); border-color: rgba(155,127,232,0.45); transform: translateX(-2px); }

        /* ── HERO HEADER ── */
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 40px;
            align-items: end;
            margin-bottom: 36px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both;
        }
        .hero-meta {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 14px; flex-wrap: wrap;
        }
        .hero-cat {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 700; padding: 5px 12px;
            border-radius: 8px; letter-spacing: 0.4px;
        }
        .hero-year {
            font-size: 12px; font-weight: 600; color: var(--soft);
            padding: 4px 10px; border-radius: 8px;
            background: #FFFFFF; border: 1px solid rgba(26,21,40,0.08);
        }
        .hero-slide-count {
            font-size: 11.5px; font-weight: 600; color: #7C5CE6;
            padding: 4px 10px; border-radius: 8px;
            background: rgba(155,127,232,0.12);
        }
        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 800; letter-spacing: -1.6px; line-height: 1.08;
            color: var(--dark);
            word-break: break-word;
        }
        .hero-ctas {
            display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px;
        }
        .btn-dark {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 22px; border-radius: 10px; border: none;
            cursor: pointer; font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700; color: white;
            background: var(--dark); text-decoration: none;
            transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
        }
        .btn-dark:hover { background: #2C2344; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26,21,40,0.18); }
        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 20px; border-radius: 10px;
            border: 1px solid rgba(26,21,40,0.12); background: #FFFFFF;
            font-family: 'DM Sans', sans-serif; font-size: 13px; font-weight: 600;
            color: var(--dark); text-decoration: none; cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .btn-ghost:hover { border-color: var(--accent); background: #FAF8FF; }

        /* ── INFO CARD ── */
        .info-card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid rgba(26,21,40,0.08);
            padding: 20px 22px;
            box-shadow: 0 2px 10px rgba(26,21,40,0.03);
        }
        .info-card-title {
            font-size: 10.5px; font-weight: 700;
            letter-spacing: 1.8px; text-transform: uppercase; color: var(--accent);
            margin-bottom: 12px;
        }
        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            gap: 12px; padding: 9px 0;
            border-bottom: 1px solid rgba(26,21,40,0.06);
        }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-label { font-size: 12.5px; color: var(--soft); font-weight: 500; flex-shrink: 0; }
        .info-value { font-size: 13px; color: var(--dark); font-weight: 600; text-align: right; }
        .tools-wrap { display: flex; flex-wrap: wrap; gap: 5px; justify-content: flex-end; }
        .tool-badge {
            font-size: 11px; font-weight: 600; padding: 3px 9px;
            border-radius: 6px; background: var(--bg); color: var(--mid);
            border: 1px solid rgba(26,21,40,0.07);
        }

        /* ── UNCROP ARTWORK STAGE ── */
        .artwork-stage {
            position: relative;
            background: #FFFFFF;
            border: 1px solid rgba(26,21,40,0.08);
            border-radius: 20px;
            padding: clamp(16px, 3vw, 32px);
            box-shadow: 0 4px 20px rgba(26,21,40,0.04);
            margin-bottom: 40px;
            animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }
        .stage-viewport {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            background: #F4F1FA;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 280px;
        }
        .stage-track {
            display: flex;
            width: 100%;
            transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .stage-slide {
            flex: 0 0 100%;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }
        .stage-slide img {
            max-width: 100%;
            max-height: 76vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            cursor: zoom-in;
            box-shadow: 0 10px 30px rgba(26,21,40,0.08);
        }
        .stage-empty {
            padding: 72px 24px;
            color: var(--soft);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }
        .stage-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px; height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(26,21,40,0.1);
            background: rgba(255,255,255,0.92);
            color: var(--dark);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 3;
            box-shadow: 0 4px 14px rgba(26,21,40,0.1);
            transition: background 0.18s, transform 0.18s;
        }
        .stage-nav-btn:hover { background: var(--dark); color: #FFFFFF; transform: translateY(-50%) scale(1.05); }
        .stage-nav-btn.prev { left: 16px; }
        .stage-nav-btn.next { right: 16px; }
        .stage-counter {
            position: absolute;
            bottom: 14px; right: 16px;
            background: rgba(26,21,40,0.78);
            color: #FFFFFF;
            font-size: 11.5px; font-weight: 600;
            padding: 4px 11px; border-radius: 100px;
            z-index: 3;
        }
        .stage-thumbs {
            display: flex;
            gap: 10px;
            margin-top: 16px;
            overflow-x: auto;
            padding-bottom: 4px;
            justify-content: center;
        }
        .stage-thumb-btn {
            width: 64px; height: 64px;
            border-radius: 10px;
            border: 2px solid transparent;
            background: #F4F1FA;
            padding: 3px;
            cursor: pointer;
            flex-shrink: 0;
            overflow: hidden;
            opacity: 0.65;
            transition: border-color 0.2s, opacity 0.2s, transform 0.2s;
        }
        .stage-thumb-btn.active { border-color: var(--accent); opacity: 1; }
        .stage-thumb-btn:hover { opacity: 1; transform: translateY(-1px); }
        .stage-thumb-btn img { width: 100%; height: 100%; object-fit: contain; border-radius: 6px; }

        /* ── BODY CONTENT (ADAPTIVE) ── */
        .detail-body {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 40px;
            align-items: start;
            margin-bottom: 64px;
        }
        .detail-body.compact-mode {
            grid-template-columns: 1fr 360px;
            align-items: stretch;
        }

        .content-card {
            background: #FFFFFF;
            border: 1px solid rgba(26,21,40,0.08);
            border-radius: 16px;
            padding: 26px 28px;
            margin-bottom: 20px;
        }
        .content-card:last-child { margin-bottom: 0; }
        .section-label {
            font-size: 11px; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--accent);
            margin-bottom: 12px;
        }
        .section-text {
            font-size: 15px; color: var(--mid); line-height: 1.8;
            white-space: pre-line;
        }
        .video-embed-box {
            border-radius: 14px; overflow: hidden;
            aspect-ratio: 16/9; background: #14111D;
            margin-top: 12px;
        }
        .video-embed-box iframe { width: 100%; height: 100%; border: none; }

        /* ── PREV / NEXT & SHARE ── */
        .project-nav-title {
            font-size: 11px; font-weight: 700; letter-spacing: 1.8px;
            text-transform: uppercase; color: var(--soft); margin-bottom: 12px;
        }
        .project-nav {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .detail-body.compact-mode .project-nav {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
        .project-nav-card {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 16px; border-radius: 14px; text-decoration: none;
            background: #FFFFFF; border: 1px solid rgba(26,21,40,0.08);
            transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .project-nav-card:hover {
            border-color: rgba(155,127,232,0.45);
            box-shadow: 0 6px 20px rgba(26,21,40,0.06);
            transform: translateY(-2px);
        }
        .nav-thumb {
            width: 52px; height: 52px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden; padding: 3px;
            background: #F4F1FA;
        }
        .nav-thumb img { width: 100%; height: 100%; object-fit: contain; border-radius: 7px; }
        .nav-direction { font-size: 10.5px; font-weight: 600; color: var(--soft); margin-bottom: 2px; }
        .nav-title     { font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:var(--dark); }
        .nav-cat       { font-size:11px; color:var(--soft); margin-top:2px; }

        .share-card {
            background: #1A1528; border-radius: 16px; padding: 24px;
            color: #FFFFFF;
            display: flex; flex-direction: column; justify-content: center;
        }
        .share-title { font-family:'Syne',sans-serif; font-size:16px; font-weight:800; color:white; margin-bottom:6px; }
        .share-sub   { font-size:12.5px; color:rgba(255,255,255,0.55); margin-bottom:18px; line-height:1.5; }
        .share-btns  { display:flex; gap:8px; flex-wrap:wrap; }
        .share-btn {
            display:inline-flex; align-items:center; gap:6px; padding:9px 15px;
            border-radius:10px; font-size:12px; font-weight:600;
            cursor:pointer; border:none; transition:background 0.2s, transform 0.15s; text-decoration:none;
        }
        .share-btn.copy { background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.9); }
        .share-btn.copy:hover { background:rgba(255,255,255,0.18); }
        .share-btn.wa   { background:rgba(37,211,102,0.18); color:#4ADE80; }
        .share-btn.wa:hover { background:rgba(37,211,102,0.28); }

        /* Category colour helpers */
        .cat-graphic { background:rgba(198,222,255,0.45); color:#2D62B5; }
        .cat-motion  { background:rgba(221,208,255,0.45); color:#6B4BC2; }
        .cat-video   { background:rgba(255,214,236,0.45); color:#B54476; }
        .cat-uiux    { background:rgba(255,227,200,0.45); color:#B56426; }
        .cat-webdev  { background:rgba(200,245,220,0.45); color:#2A7A4B; }
        .cat-default { background:rgba(221,208,255,0.45); color:#6B4BC2; }

        /* ── MORE WORKS (UNCROPPED) ── */
        .more-section {
            padding-top: 32px;
            border-top: 1px solid rgba(26,21,40,0.08);
        }
        .more-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 22px;
        }
        .more-title { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; letter-spacing:-0.4px; color:var(--dark); }
        .more-link  { font-size:13px; color:#7C5CE6; text-decoration:none; font-weight:600; }
        .more-link:hover { text-decoration: underline; }

        .more-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; }
        .more-card {
            border-radius:16px; overflow:hidden; background:#FFFFFF;
            border:1px solid rgba(26,21,40,0.08); text-decoration:none;
            transition:transform 0.22s, box-shadow 0.22s, border-color 0.22s;
            display:flex; flex-direction:column;
        }
        .more-card:hover { transform:translateY(-3px); border-color:rgba(155,127,232,0.4); box-shadow:0 10px 26px rgba(26,21,40,0.06); }
        .more-thumb {
            height: 200px;
            background: #F4F1FA;
            padding: 12px;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .more-thumb img { max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; border-radius: 8px; }
        .more-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
        .more-cat  { font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 6px; display: inline-block; width: fit-content; margin-bottom: 8px; }
        .more-name { font-family:'Syne',sans-serif; font-size:14px; font-weight:700; color:var(--dark); letter-spacing:-0.2px; word-break: break-word; }
        .more-year { font-size:11.5px; color:var(--soft); margin-top:auto; padding-top:6px; }

        /* ── LIGHTBOX ── */
        .lightbox {
            position: fixed; inset: 0; background: rgba(15,12,26,0.92);
            backdrop-filter: blur(10px); z-index: 1000;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity 0.25s;
            padding: 24px;
        }
        .lightbox.open { opacity: 1; pointer-events: all; }
        .lightbox img  { max-width: 92vw; max-height: 88vh; border-radius: 12px; object-fit: contain; }
        .lightbox-close {
            position: absolute; top: 20px; right: 24px;
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18);
            color: white; font-size: 16px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
        .lightbox-close:hover { background: rgba(255,255,255,0.22); }

        @media (max-width: 960px) {
            .detail-wrap { padding: 92px 24px 64px; }
            .hero-grid, .detail-body, .detail-body.compact-mode { grid-template-columns: 1fr; gap: 24px; }
            .detail-body.compact-mode .project-nav { grid-template-columns: 1fr; }
            .more-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .detail-wrap { padding: 84px 16px 56px; }
            .more-grid { grid-template-columns: 1fr; }
        }
    </style>
    @include('components.landing.studio-theme')
</head>
<body>

@include('components.landing.navbar')

<main class="detail-wrap">

    <a href="{{ route('landing.portfolio') }}" class="back-link">
        ← Back to Archive
    </a>

    {{-- ── HEADER ── --}}
    <div class="hero-grid">
        <div>
            <div class="hero-meta">
                <span class="hero-cat cat-{{ $css }}">
                    <x-icon :name="$portfolio->category->icon ?? 'folder'" :size="13" />
                    {{ $portfolio->category->name ?? 'Uncategorized' }}
                </span>
                @if($portfolio->work_type)
                    <span class="hero-slide-count">{{ $portfolio->work_type }}</span>
                @endif
                <span class="hero-year">{{ $portfolio->year }}</span>
                @if($imageSlides->count() > 1)
                    <span class="hero-slide-count">{{ $imageSlides->count() }} Slides</span>
                @endif
            </div>

            <h1 class="hero-title">{{ $portfolio->title }}</h1>

            <div class="hero-ctas">
                @if($portfolio->live_url && $portfolio->show_live_url)
                    <a href="{{ $portfolio->live_url }}" target="_blank" rel="noopener" class="btn-dark">
                        View Live Project ↗
                    </a>
                @endif
                <a href="{{ route('landing.contact') }}" class="btn-ghost">
                    Hire Me for Similar Work
                </a>
            </div>
        </div>

        <div class="info-card">
            <div class="info-card-title">Project Details</div>
            <div class="info-row">
                <span class="info-label">Category</span>
                <span class="info-value">{{ $portfolio->category->name ?? '—' }}</span>
            </div>
            @if($portfolio->work_type)
            <div class="info-row">
                <span class="info-label">Type</span>
                <span class="info-value">{{ $portfolio->work_type }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">Year</span>
                <span class="info-value">{{ $portfolio->year }}</span>
            </div>
            @if($portfolio->live_url && $portfolio->show_live_url)
            <div class="info-row">
                <span class="info-label">Live URL</span>
                <span class="info-value">
                    <a href="{{ $portfolio->live_url }}" target="_blank" rel="noopener" style="color:#7C5CE6;text-decoration:none;">Visit ↗</a>
                </span>
            </div>
            @endif
            @if($hasTools)
            <div class="info-row" style="align-items:flex-start;">
                <span class="info-label" style="padding-top:3px;">Tools</span>
                <div class="tools-wrap">
                    @foreach($portfolio->tools_used as $tool)
                        <span class="tool-badge">{{ $tool }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── UNCROP ARTWORK STAGE (SINGLE OR CAROUSEL) ── --}}
    <div class="artwork-stage">
        <div class="stage-viewport">
            @if($imageSlides->count() > 0)
                <div class="stage-track" id="stageTrack">
                    @foreach($imageSlides as $idx => $slide)
                        <div class="stage-slide">
                            <img src="{{ $slide['url'] }}"
                                 alt="{{ $slide['caption'] }}"
                                 onclick="openLightbox('{{ $slide['url'] }}')"
                                 loading="{{ $idx === 0 ? 'eager' : 'lazy' }}">
                        </div>
                    @endforeach
                </div>

                @if($imageSlides->count() > 1)
                    <button type="button" class="stage-nav-btn prev" onclick="moveStage(-1)" aria-label="Previous slide">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <button type="button" class="stage-nav-btn next" onclick="moveStage(1)" aria-label="Next slide">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <div class="stage-counter" id="stageCounter">1 / {{ $imageSlides->count() }}</div>
                @endif
            @else
                <div class="stage-empty">
                    <x-icon :name="$portfolio->category->icon ?? 'image'" :size="36" />
                    <span>No preview image available</span>
                </div>
            @endif
        </div>

        @if($imageSlides->count() > 1)
            <div class="stage-thumbs" id="stageThumbs">
                @foreach($imageSlides as $idx => $slide)
                    <button type="button"
                            class="stage-thumb-btn {{ $idx === 0 ? 'active' : '' }}"
                            onclick="goToStage({{ $idx }})"
                            aria-label="Slide {{ $idx + 1 }}">
                        <img src="{{ $slide['url'] }}" alt="">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── ADAPTIVE DETAILS & NAVIGATION ── --}}
    <div class="detail-body {{ $hasLeftCol ? '' : 'compact-mode' }}">

        @if($hasLeftCol)
            <div>
                @if($hasDesc)
                <div class="content-card">
                    <div class="section-label">About This Project</div>
                    <div class="section-text">{{ $portfolio->description }}</div>
                </div>
                @endif

                @if($hasVideos)
                <div class="content-card">
                    <div class="section-label">Video Showcase</div>
                    @foreach($videoMedia as $video)
                        <div class="video-embed-box">
                            <iframe src="{{ $video->video_embed_url }}"
                                    allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope"
                                    allowfullscreen></iframe>
                        </div>
                    @endforeach
                </div>
                @endif

                @if($hasTools)
                <div class="content-card">
                    <div class="section-label">Tools &amp; Technologies</div>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        @foreach($portfolio->tools_used as $tool)
                            <span style="padding:7px 14px;border-radius:9px;background:var(--bg);border:1px solid rgba(26,21,40,0.08);font-size:13px;font-weight:600;color:var(--dark);">{{ $tool }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <div>
                @if($prevWork || $nextWork)
                <div style="margin-bottom:16px;">
                    <div class="project-nav-title">More Projects</div>
                    <div class="project-nav">
                        @if($prevWork)
                        <a href="{{ route('landing.portfolio.show', $prevWork->id) }}" class="project-nav-card">
                            <div class="nav-thumb">
                                @if($prevWork->thumbnail_url)
                                    <img src="{{ $prevWork->public_thumbnail_url }}" alt="">
                                @else
                                    <x-icon :name="$prevWork->category->icon ?? 'image'" :size="18" />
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
                        <a href="{{ route('landing.portfolio.show', $nextWork->id) }}" class="project-nav-card">
                            <div class="nav-thumb">
                                @if($nextWork->thumbnail_url)
                                    <img src="{{ $nextWork->public_thumbnail_url }}" alt="">
                                @else
                                    <x-icon :name="$nextWork->category->icon ?? 'image'" :size="18" />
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

                <div class="share-card">
                    <div class="share-title">Like this work?</div>
                    <div class="share-sub">Share it or get in touch for a similar project.</div>
                    <div class="share-btns">
                        <button type="button" class="share-btn copy" onclick="copyLink()">
                            <span id="copyText">Copy Link</span>
                        </button>
                        <a href="https://wa.me/?text={{ urlencode($portfolio->title . ' — ' . request()->url()) }}" target="_blank" rel="noopener" class="share-btn wa">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        @else
            {{-- Compact visual-only layout: Prev/Next on left, Share card on right --}}
            <div>
                @if($prevWork || $nextWork)
                <div class="project-nav-title">Continue Exploring</div>
                <div class="project-nav">
                    @if($prevWork)
                    <a href="{{ route('landing.portfolio.show', $prevWork->id) }}" class="project-nav-card">
                        <div class="nav-thumb">
                            @if($prevWork->thumbnail_url)
                                <img src="{{ $prevWork->public_thumbnail_url }}" alt="">
                            @else
                                <x-icon :name="$prevWork->category->icon ?? 'image'" :size="18" />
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
                    <a href="{{ route('landing.portfolio.show', $nextWork->id) }}" class="project-nav-card">
                        <div class="nav-thumb">
                            @if($nextWork->thumbnail_url)
                                <img src="{{ $nextWork->public_thumbnail_url }}" alt="">
                            @else
                                <x-icon :name="$nextWork->category->icon ?? 'image'" :size="18" />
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
                @endif
            </div>

            <div class="share-card">
                <div class="share-title">Like this work?</div>
                <div class="share-sub">Share it or get in touch for a similar project.</div>
                <div class="share-btns">
                    <button type="button" class="share-btn copy" onclick="copyLink()">
                        <span id="copyText">Copy Link</span>
                    </button>
                    <a href="https://wa.me/?text={{ urlencode($portfolio->title . ' — ' . request()->url()) }}" target="_blank" rel="noopener" class="share-btn wa">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg> WhatsApp
                    </a>
                </div>
            </div>
        @endif

    </div>

    {{-- ── MORE WORKS ── --}}
    @if($moreWorks && $moreWorks->count() > 0)
    <section class="more-section">
        <div class="more-header">
            <h2 class="more-title">More Works</h2>
            <a href="{{ route('landing.portfolio') }}" class="more-link">View all →</a>
        </div>
        <div class="more-grid">
            @foreach($moreWorks as $work)
            @php $mCss = $slugMap[$work->category->slug ?? 'default'] ?? 'default'; @endphp
            <a href="{{ route('landing.portfolio.show', $work->id) }}" class="more-card">
                <div class="more-thumb">
                    @if($work->thumbnail_url)
                        <img src="{{ $work->public_thumbnail_url }}" alt="{{ $work->title }}" loading="lazy">
                    @else
                        <x-icon :name="$work->category->icon ?? 'image'" :size="28" />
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
    </section>
    @endif

</main>

{{-- ── LIGHTBOX ── --}}
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
    <button type="button" class="lightbox-close" onclick="closeLightbox()" aria-label="Close">✕</button>
    <img id="lightboxImg" src="" alt="Full preview" onclick="event.stopPropagation()">
</div>

@include('components.landing.footer')

<script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
<script>
// ── Carousel Stage ──
const totalSlides = {{ $imageSlides->count() }};
let currentStage = 0;

function goToStage(idx) {
    if (totalSlides <= 1) return;
    currentStage = (idx + totalSlides) % totalSlides;
    const track = document.getElementById('stageTrack');
    if (track) track.style.transform = `translate3d(-${currentStage * 100}%, 0, 0)`;
    const counter = document.getElementById('stageCounter');
    if (counter) counter.textContent = `${currentStage + 1} / ${totalSlides}`;
    document.querySelectorAll('#stageThumbs .stage-thumb-btn').forEach((btn, i) => {
        btn.classList.toggle('active', i === currentStage);
    });
}
function moveStage(delta) { goToStage(currentStage + delta); }

// ── Lightbox ──
function openLightbox(src) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLightbox();
    if (totalSlides > 1 && !document.getElementById('lightbox').classList.contains('open')) {
        if (e.key === 'ArrowRight') moveStage(1);
        if (e.key === 'ArrowLeft') moveStage(-1);
    }
});

// ── Copy link ──
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        const el = document.getElementById('copyText');
        if (!el) return;
        el.textContent = 'Copied!';
        setTimeout(() => { el.textContent = 'Copy Link'; }, 2000);
    });
}

// ── Lenis Smooth Scroll ──
if (typeof Lenis !== 'undefined') {
    const lenis = new Lenis({ lerp: 0.088, wheelMultiplier: 1.0, smoothWheel: true, syncTouch: false });
    window.lenis = lenis;
    function raf(t) { lenis.raf(t); requestAnimationFrame(raf); }
    requestAnimationFrame(raf);
}
</script>
@include('components.landing.artwork-guard')
</body>
</html>
