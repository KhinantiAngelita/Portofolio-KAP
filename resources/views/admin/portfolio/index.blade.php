{{-- resources/views/admin/portfolio/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue: #C6DEFF; --purple: #DDD0FF; --pink: #FFD6EC; --orange: #FFE3C8;
            --white: #FEFCFF; --dark: #1A1528; --mid: #4A4060; --soft: #8A7FA8;
            --bg: #F7F5FC; --grad-main: linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
            --sidebar-w: 260px;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); min-height: 100vh; }

        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main   { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .admin-content { flex: 1; padding: 32px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex; align-items: flex-end; justify-content: space-between;
            margin-bottom: 28px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both;
        }
        .page-eyebrow {
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft);
            display: flex; align-items: center; gap: 8px; margin-bottom: 6px;
        }
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }
        .page-title {
            font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800;
            letter-spacing: -1px; color: var(--dark);
        }
        .page-subtitle { font-size: 13px; color: var(--soft); margin-top: 3px; }

        .header-actions { display: flex; gap: 10px; align-items: center; }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 11px 22px; border-radius: 100px; border: none; cursor: pointer;
            font-family: 'Syne', sans-serif; font-size: 13px; font-weight: 700;
            color: white; background: var(--dark); text-decoration: none;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary::before {
            content:''; position:absolute; inset:0;
            background: var(--grad-main); background-size:200%;
            opacity:0; transition:opacity 0.3s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,21,40,0.2); }
        .btn-primary:hover::before { opacity:1; }
        .btn-primary span { position:relative; z-index:1; }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 11px 22px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.25); background: white;
            cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 13px;
            font-weight: 500; color: var(--mid); text-decoration: none;
            transition: border-color 0.2s, background 0.2s, color 0.2s;
        }
        .btn-outline:hover { border-color: rgba(167,139,239,0.5); background: rgba(167,139,239,0.05); color: var(--dark); }

        /* ── FILTER BAR ── */
        .filter-bar {
            background: white; border-radius: 18px;
            border: 1px solid rgba(167,139,239,0.1);
            padding: 16px 20px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
            margin-bottom: 20px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both;
        }

        .filter-search {
            flex: 1; min-width: 200px; position: relative;
        }
        .filter-search input {
            width: 100%; height: 38px; padding: 0 14px 0 38px;
            font-family: 'DM Sans', sans-serif; font-size: 13px;
            background: var(--bg); border: 1.5px solid rgba(167,139,239,0.12);
            border-radius: 100px; outline: none; color: var(--dark);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .filter-search input:focus {
            border-color: rgba(167,139,239,0.4);
            box-shadow: 0 0 0 3px rgba(167,139,239,0.07);
        }
        .filter-search input::placeholder { color: rgba(138,127,168,0.5); }
        .filter-search-icon {
            position:absolute; left:12px; top:50%; transform:translateY(-50%);
            font-size:14px; opacity:0.35; pointer-events:none;
        }

        .filter-tabs { display: flex; gap: 4px; }
        .filter-tab {
            padding: 8px 16px; border-radius: 100px;
            font-size: 12px; font-weight: 600;
            border: 1.5px solid transparent;
            background: none; cursor: pointer;
            color: var(--soft); transition: all 0.2s;
        }
        .filter-tab:hover { background: rgba(167,139,239,0.07); color: var(--mid); }
        .filter-tab.active {
            background: rgba(167,139,239,0.12);
            border-color: rgba(167,139,239,0.25);
            color: var(--dark);
        }

        .filter-divider { width:1px; height:24px; background:rgba(167,139,239,0.12); }

        .filter-select {
            height: 38px; padding: 0 14px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.12); background: var(--bg);
            font-family: 'DM Sans', sans-serif; font-size: 12px; color: var(--mid);
            outline: none; cursor: pointer;
            transition: border-color 0.2s;
        }
        .filter-select:focus { border-color: rgba(167,139,239,0.4); }

        /* View toggle */
        .view-toggle { display:flex; gap:4px; }
        .view-btn {
            width:34px; height:34px; border-radius:10px;
            border: 1.5px solid rgba(167,139,239,0.12); background: none;
            cursor: pointer; display:flex; align-items:center; justify-content:center;
            font-size:14px; color:var(--soft); transition:all 0.2s;
        }
        .view-btn.active {
            background: rgba(167,139,239,0.1);
            border-color: rgba(167,139,239,0.3);
            color: var(--dark);
        }

        /* ── PORTFOLIO GRID ── */
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }

        .portfolio-card {
            background: white; border-radius: 20px;
            border: 1px solid rgba(167,139,239,0.1);
            overflow: hidden;
            transition: transform 0.25s, box-shadow 0.25s;
            position: relative;
        }
        .portfolio-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(167,139,239,0.13);
        }

        .card-thumb {
            height: 180px; position: relative; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
            font-size: 52px;
        }
        .card-thumb img {
            width: 100%; height: 100%; object-fit: cover;
            position: absolute; inset: 0;
        }
        .card-thumb-emoji {
            position: relative; z-index: 1;
        }

        /* Hover overlay with actions */
        .card-overlay {
            position: absolute; inset: 0;
            background: rgba(26,21,40,0.55);
            backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            opacity: 0; transition: opacity 0.25s;
            z-index: 2;
        }
        .portfolio-card:hover .card-overlay { opacity: 1; }

        .overlay-btn {
            width: 42px; height: 42px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; cursor: pointer; border: none;
            transition: transform 0.2s, background 0.2s;
            text-decoration: none;
        }
        .overlay-btn:hover { transform: scale(1.1); }
        .overlay-btn.edit { background: white; color: var(--dark); }
        .overlay-btn.del  { background: rgba(255,100,100,0.85); color: white; }
        .overlay-btn.view { background: rgba(167,139,239,0.85); color: white; }

        /* Featured star */
        .card-featured-badge {
            position: absolute; top: 12px; left: 12px; z-index: 3;
            background: rgba(255,227,100,0.9);
            backdrop-filter: blur(6px);
            padding: 3px 10px; border-radius: 100px;
            font-size: 10px; font-weight: 700; color: #8A6500;
            display: flex; align-items: center; gap: 4px;
        }

        .card-status-badge {
            position: absolute; top: 12px; right: 12px; z-index: 3;
            padding: 4px 11px; border-radius: 100px;
            font-size: 10px; font-weight: 700;
            backdrop-filter: blur(6px);
        }
        .card-status-badge.published { background:rgba(76,175,114,0.85); color:white; }
        .card-status-badge.draft     { background:rgba(167,139,239,0.85); color:white; }

        .card-body { padding: 18px; }
        .card-cat {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11px; font-weight: 600; padding: 4px 11px;
            border-radius: 100px; margin-bottom: 10px;
        }
        .card-cat.graphic-design  { background:rgba(198,222,255,0.5); color:#3A7ACC; }
        .card-cat.motion-graphic  { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .card-cat.video-editing   { background:rgba(255,214,236,0.5); color:#CC5A8C; }
        .card-cat.ui-ux           { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .card-cat.web-dev         { background:rgba(200,245,220,0.5); color:#3A8C5A; }

        .card-title {
            font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700;
            color: var(--dark); margin-bottom: 6px; letter-spacing: -0.3px;
        }
        .card-desc {
            font-size: 12.5px; color: var(--soft); line-height: 1.5;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }

        .card-footer {
            padding: 12px 18px;
            border-top: 1px solid rgba(167,139,239,0.08);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-year { font-size: 12px; color: var(--soft); }
        .card-tools { display:flex; gap:5px; flex-wrap: wrap; }
        .tool-tag {
            font-size: 10px; font-weight: 600; padding: 3px 9px;
            border-radius: 6px; background: var(--bg); color: var(--soft);
        }

        /* ── TABLE VIEW ── */
        .portfolio-table-wrap {
            background: white; border-radius: 20px;
            border: 1px solid rgba(167,139,239,0.1);
            overflow: hidden;
            display: none;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }
        .portfolio-table-wrap.active { display: block; }
        .portfolio-grid.list-hidden  { display: none; }

        .port-table { width:100%; border-collapse:collapse; }
        .port-table th {
            font-size: 10px; font-weight: 600; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--soft);
            padding: 14px 20px; text-align: left;
            border-bottom: 1px solid rgba(167,139,239,0.08);
            background: rgba(167,139,239,0.03);
        }
        .port-table td {
            padding: 14px 20px; border-bottom: 1px solid rgba(167,139,239,0.06);
            font-size: 13.5px; color: var(--mid); vertical-align: middle;
        }
        .port-table tr:last-child td { border-bottom: none; }
        .port-table tbody tr { transition: background 0.15s; }
        .port-table tbody tr:hover { background: rgba(167,139,239,0.03); }

        .t-thumb {
            width: 44px; height: 44px; border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0; overflow: hidden;
            background: var(--bg);
        }
        .t-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .t-work-wrap { display:flex; align-items:center; gap:13px; }
        .t-title { font-weight:600; color:var(--dark); font-size:13.5px; }
        .t-desc  { font-size:11.5px; color:var(--soft); margin-top:2px; }

        .t-actions { display:flex; gap:6px; }
        .t-action-btn {
            width:32px; height:32px; border-radius:9px;
            border: 1px solid rgba(167,139,239,0.14); background:none;
            cursor:pointer; display:flex; align-items:center; justify-content:center;
            font-size:13px; color:var(--mid); text-decoration:none;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
        }
        .t-action-btn:hover { background:rgba(167,139,239,0.08); border-color:rgba(167,139,239,0.3); color:var(--dark); }
        .t-action-btn.del:hover { background:rgba(255,100,100,0.07); border-color:rgba(255,100,100,0.2); color:#D0405A; }

        /* Status + cat pills */
        .cat-pill { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; }
        .cat-pill.graphic-design  { background:rgba(198,222,255,0.5); color:#3A7ACC; }
        .cat-pill.motion-graphic  { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .cat-pill.video-editing   { background:rgba(255,214,236,0.5); color:#CC5A8C; }
        .cat-pill.ui-ux           { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .cat-pill.web-dev         { background:rgba(200,245,220,0.5); color:#3A8C5A; }

        .status-badge { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; }
        .status-badge::before { content:''; width:5px; height:5px; border-radius:50%; }
        .status-badge.published { background:rgba(76,175,114,0.1); color:#3A8A5A; }
        .status-badge.published::before { background:#4CAF72; }
        .status-badge.draft { background:rgba(167,139,239,0.1); color:#7A5ACC; }
        .status-badge.draft::before { background:#A78BEF; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 0; margin-top: 4px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.15s both;
        }
        .pagination-info { font-size:13px; color:var(--soft); }
        .pagination-btns { display:flex; gap:4px; }
        .page-btn {
            width:36px; height:36px; border-radius:10px;
            border: 1.5px solid rgba(167,139,239,0.15); background:white;
            cursor:pointer; font-size:13px; color:var(--mid);
            display:flex; align-items:center; justify-content:center;
            transition: all 0.2s; text-decoration: none;
        }
        .page-btn:hover { border-color:rgba(167,139,239,0.35); color:var(--dark); }
        .page-btn.active { background:var(--dark); color:white; border-color:var(--dark); }
        .page-btn:disabled, .page-btn[aria-disabled="true"] { opacity:0.35; cursor:default; pointer-events:none; }

        /* ── DELETE MODAL ── */
        .modal-backdrop {
            position:fixed; inset:0; z-index:1000;
            background:rgba(26,21,40,0.55); backdrop-filter:blur(6px);
            display:flex; align-items:center; justify-content:center;
            opacity:0; pointer-events:none;
            transition: opacity 0.25s;
        }
        .modal-backdrop.open { opacity:1; pointer-events:all; }
        .modal-card {
            background: white; border-radius: 24px; padding: 36px;
            width: min(440px, 92vw);
            text-align:center;
            transform:translateY(20px) scale(0.97);
            transition: transform 0.3s cubic-bezier(0.16,1,0.3,1);
            box-shadow: 0 24px 64px rgba(26,21,40,0.14);
        }
        .modal-backdrop.open .modal-card { transform:translateY(0) scale(1); }

        .modal-icon {
            width:60px; height:60px; border-radius:50%;
            background:rgba(255,100,100,0.1);
            display:flex; align-items:center; justify-content:center;
            font-size:24px; margin: 0 auto 20px;
        }
        .modal-title {
            font-family:'Syne',sans-serif; font-size:20px; font-weight:800;
            color:var(--dark); margin-bottom:10px; letter-spacing:-0.5px;
        }
        .modal-sub { font-size:14px; color:var(--soft); line-height:1.6; margin-bottom:28px; }
        .modal-actions { display:flex; gap:10px; }
        .modal-btn {
            flex:1; padding:13px; border-radius:14px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .modal-btn:hover { transform:translateY(-1px); }
        .modal-btn.cancel { background:var(--bg); color:var(--mid); border:1.5px solid rgba(167,139,239,0.15); }
        .modal-btn.confirm { background:#D0405A; color:white; }
        .modal-btn.confirm:hover { box-shadow:0 6px 20px rgba(208,64,90,0.3); }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align:center; padding:80px 20px;
            display:none;
        }
        .empty-state.show { display:block; }
        .empty-icon { font-size:56px; margin-bottom:16px; opacity:0.5; }
        .empty-title { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; color:var(--dark); margin-bottom:8px; }
        .empty-sub { font-size:14px; color:var(--soft); }

        /* ── RESPONSIVE ── */
        @media (max-width:900px) {
            .admin-main { margin-left:0; }
            .admin-content { padding:20px; }
            .page-header { flex-direction:column; align-items:flex-start; gap:16px; }
        }
        @media (max-width:600px) {
            .portfolio-grid { grid-template-columns:1fr; }
            .filter-tabs { display:none; }
        }
    </style>
</head>
<body>
<div class="admin-layout">

    @include('components.admin.sidebar')

    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Portfolio'])

        <main class="admin-content">

            {{-- Page header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Content</div>
                    <h1 class="page-title">Portfolio Works</h1>
                    <p class="page-subtitle">{{ $portfolios->total() }} items across {{ $categories->count() }} categories</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('admin.portfolio.create') }}" class="btn-primary">
                        <span>+</span><span>Add New Work</span>
                    </a>
                </div>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div style="background:rgba(76,175,114,0.1);border:1px solid rgba(76,175,114,0.25);color:#2A7A50;padding:14px 20px;border-radius:14px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background:rgba(208,64,90,0.08);border:1px solid rgba(208,64,90,0.2);color:#D0405A;padding:14px 20px;border-radius:14px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
                    ✕ {{ session('error') }}
                </div>
            @endif

            {{-- Filter bar --}}
            <div class="filter-bar">
                <div class="filter-search">
                    <span class="filter-search-icon">⌕</span>
                    <input type="search" id="searchInput" placeholder="Search works…" oninput="filterCards()">
                </div>

                <div class="filter-tabs">
                    <button class="filter-tab active" onclick="filterByTab(this,'all')">All</button>
                    @foreach($categories as $cat)
                        <button class="filter-tab" onclick="filterByTab(this,'{{ $cat->slug }}')">{{ $cat->name }}</button>
                    @endforeach
                </div>

                <div class="filter-divider"></div>

                <select class="filter-select" onchange="filterByStatus(this.value)">
                    <option value="all">All Status</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>

                <div class="filter-divider"></div>

                <div class="view-toggle">
                    <button class="view-btn active" id="gridViewBtn" onclick="setView('grid')" title="Grid view">⊞</button>
                    <button class="view-btn" id="listViewBtn" onclick="setView('list')" title="List view">☰</button>
                </div>
            </div>

            {{-- ── GRID VIEW ── --}}
            <div class="portfolio-grid" id="portfolioGrid">

                @forelse($portfolios as $i => $portfolio)
                @php
                    $slug = $portfolio->category->slug ?? 'graphic-design';
                    $tools = is_array($portfolio->tools_used)
                        ? $portfolio->tools_used
                        : json_decode($portfolio->tools_used ?? '[]', true);
                    $catEmojis = [
                        'graphic-design' => ['emoji' => '🎨', 'bg' => 'rgba(198,222,255,0.3)'],
                        'video-editing'  => ['emoji' => '🎬', 'bg' => 'rgba(255,214,236,0.3)'],
                        'motion-graphic' => ['emoji' => '✨', 'bg' => 'rgba(221,208,255,0.3)'],
                        'ui-ux'          => ['emoji' => '🖥', 'bg' => 'rgba(255,227,200,0.3)'],
                        'web-dev'        => ['emoji' => '💻', 'bg' => 'rgba(200,245,220,0.3)'],
                    ];
                    $thumb = $catEmojis[$slug] ?? ['emoji' => '📁', 'bg' => 'rgba(200,200,200,0.3)'];
                @endphp
                <div class="portfolio-card"
                     data-cat="{{ $slug }}"
                     data-status="{{ $portfolio->status }}"
                     data-title="{{ strtolower($portfolio->title) }}"
                     style="animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) {{ $i * 0.05 + 0.1 }}s both;">

                    <div class="card-thumb" style="background:{{ $thumb['bg'] }}">
                        @if($portfolio->thumbnail_url)
                            <img src="{{ asset('storage/' . $portfolio->thumbnail_url) }}" alt="{{ $portfolio->title }}">
                        @else
                            <span class="card-thumb-emoji">{{ $thumb['emoji'] }}</span>
                        @endif

                        <div class="card-overlay">
                            <a href="{{ route('admin.portfolio.show', $portfolio->id) }}" class="overlay-btn view" title="Preview">👁</a>
                            <a href="{{ route('admin.portfolio.edit', $portfolio->id) }}" class="overlay-btn edit" title="Edit">✏</a>
                            <button class="overlay-btn del" title="Delete" onclick="openDeleteModal({{ $portfolio->id }}, '{{ addslashes($portfolio->title) }}')">✕</button>
                        </div>
                    </div>

                    @if($portfolio->is_featured)
                        <div class="card-featured-badge">★ Featured</div>
                    @endif
                    <div class="card-status-badge {{ $portfolio->status }}">
                        {{ ucfirst($portfolio->status) }}
                    </div>

                    <div class="card-body">
                        <span class="card-cat {{ $slug }}">{{ $portfolio->category->name ?? '—' }}</span>
                        <div class="card-title">{{ $portfolio->title }}</div>
                        <div class="card-desc">{{ $portfolio->description }}</div>
                    </div>

                    <div class="card-footer">
                        <span class="card-year">{{ $portfolio->year }}</span>
                        <div class="card-tools">
                            @foreach(array_slice((array)$tools, 0, 3) as $tool)
                                <span class="tool-tag">{{ $tool }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @empty
                    {{-- kosong — ditangani empty state di bawah --}}
                @endforelse

            </div>

            {{-- ── LIST VIEW ── --}}
            <div class="portfolio-table-wrap" id="portfolioTable">
                <table class="port-table">
                    <thead>
                        <tr>
                            <th>Work</th>
                            <th>Category</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portfolios as $portfolio)
                        @php
                            $slug  = $portfolio->category->slug ?? 'graphic-design';
                            $tools = is_array($portfolio->tools_used)
                                ? $portfolio->tools_used
                                : json_decode($portfolio->tools_used ?? '[]', true);
                            $catEmojis2 = [
                                'graphic-design' => ['emoji' => '🎨', 'bg' => 'rgba(198,222,255,0.3)'],
                                'video-editing'  => ['emoji' => '🎬', 'bg' => 'rgba(255,214,236,0.3)'],
                                'motion-graphic' => ['emoji' => '✨', 'bg' => 'rgba(221,208,255,0.3)'],
                                'ui-ux'          => ['emoji' => '🖥', 'bg' => 'rgba(255,227,200,0.3)'],
                                'web-dev'        => ['emoji' => '💻', 'bg' => 'rgba(200,245,220,0.3)'],
                            ];
                            $thumb2 = $catEmojis2[$slug] ?? ['emoji' => '📁', 'bg' => 'rgba(200,200,200,0.3)'];
                        @endphp
                        <tr data-cat="{{ $slug }}"
                            data-status="{{ $portfolio->status }}"
                            data-title="{{ strtolower($portfolio->title) }}">
                            <td>
                                <div class="t-work-wrap">
                                    <div class="t-thumb" style="background:{{ $thumb2['bg'] }}">
                                        @if($portfolio->thumbnail_url)
                                            <img src="{{ asset('storage/' . $portfolio->thumbnail_url) }}" alt="">
                                        @else
                                            {{ $thumb2['emoji'] }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="t-title">{{ $portfolio->title }}</div>
                                        <div class="t-desc">{{ Str::limit($portfolio->description, 55) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="cat-pill {{ $slug }}">{{ $portfolio->category->name ?? '—' }}</span></td>
                            <td>{{ $portfolio->year }}</td>
                            <td><span class="status-badge {{ $portfolio->status }}">{{ ucfirst($portfolio->status) }}</span></td>
                            <td>
                                <div class="t-actions">
                                    <a href="{{ route('admin.portfolio.edit', $portfolio->id) }}" class="t-action-btn" title="Edit">✏</a>
                                    <button class="t-action-btn del" title="Delete" onclick="openDeleteModal({{ $portfolio->id }}, '{{ addslashes($portfolio->title) }}')">✕</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty state --}}
            @if($portfolios->isEmpty())
            <div class="empty-state show">
                <div class="empty-icon">🖼</div>
                <div class="empty-title">Belum ada karya</div>
                <p class="empty-sub">Tambahkan karya pertama lo sekarang!</p>
                <a href="{{ route('admin.portfolio.create') }}" class="btn-primary" style="margin-top:20px; display:inline-flex;">
                    <span>+</span><span>Add New Work</span>
                </a>
            </div>
            @else
            <div class="empty-state" id="emptyState">
                <div class="empty-icon">🔍</div>
                <div class="empty-title">No works found</div>
                <p class="empty-sub">Try adjusting your filters or search.</p>
            </div>
            @endif

            {{-- Pagination --}}
            @if($portfolios->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Showing {{ $portfolios->firstItem() }}–{{ $portfolios->lastItem() }} of {{ $portfolios->total() }} works
                </div>
                <div class="pagination-btns">
                    @if($portfolios->onFirstPage())
                        <span class="page-btn" aria-disabled="true">‹</span>
                    @else
                        <a href="{{ $portfolios->previousPageUrl() }}" class="page-btn">‹</a>
                    @endif

                    @foreach($portfolios->getUrlRange(1, $portfolios->lastPage()) as $page => $url)
                        @if($page == $portfolios->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($portfolios->hasMorePages())
                        <a href="{{ $portfolios->nextPageUrl() }}" class="page-btn">›</a>
                    @else
                        <span class="page-btn" aria-disabled="true">›</span>
                    @endif
                </div>
            </div>
            @endif

        </main>
    </div>
</div>

{{-- Delete confirmation modal --}}
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-card">
        <div class="modal-icon">🗑</div>
        <div class="modal-title">Delete this work?</div>
        <p class="modal-sub" id="deleteModalSub">This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="flex:1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn confirm" style="width:100%;">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
let activeTab    = 'all';
let activeStatus = 'all';

// ── View toggle ──
function setView(v) {
    const grid  = document.getElementById('portfolioGrid');
    const table = document.getElementById('portfolioTable');
    document.getElementById('gridViewBtn').classList.toggle('active', v === 'grid');
    document.getElementById('listViewBtn').classList.toggle('active', v === 'list');
    grid.classList.toggle('list-hidden', v === 'list');
    table.classList.toggle('active',     v === 'list');
}

// ── Filter helpers ──
function filterByTab(btn, cat) {
    document.querySelectorAll('.filter-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    activeTab = cat;
    applyFilters();
}
function filterByStatus(val) { activeStatus = val; applyFilters(); }
function filterCards() { applyFilters(); }

function applyFilters() {
    const q = document.getElementById('searchInput').value.toLowerCase();

    let visibleGrid = 0;

    document.querySelectorAll('#portfolioGrid .portfolio-card').forEach(card => {
        const matchCat    = activeTab === 'all' || card.dataset.cat === activeTab;
        const matchStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
        const matchSearch = card.dataset.title.includes(q);
        const show = matchCat && matchStatus && matchSearch;
        card.style.display = show ? '' : 'none';
        if (show) visibleGrid++;
    });

    document.querySelectorAll('#portfolioTable tbody tr').forEach(row => {
        const matchCat    = activeTab === 'all' || row.dataset.cat === activeTab;
        const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;
        const matchSearch = row.dataset.title.includes(q);
        row.style.display = matchCat && matchStatus && matchSearch ? '' : 'none';
    });

    const emptyEl = document.getElementById('emptyState');
    if (emptyEl) emptyEl.classList.toggle('show', visibleGrid === 0);
}

// ── Delete modal ──
function openDeleteModal(id, title) {
    document.getElementById('deleteModalSub').textContent =
        `"${title}" akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.`;
    document.getElementById('deleteForm').action = `/admin/portfolio/${id}`;
    document.getElementById('deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDeleteModal(); });
</script>
</body>
</html>