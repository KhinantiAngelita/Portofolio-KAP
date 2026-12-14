{{-- resources/views/admin/certificates/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Certificates — Admin</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── RESET & TOKENS ──────────────────────────────── */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --grad: linear-gradient(135deg, #2E67C8, #4A89EB);
            --purple-light: rgba(46,103,200,.12);
            --purple-mid:   rgba(46,103,200,.25);
            --purple-border:rgba(46,103,200,.15);
            --dark:  #1A1528;
            --mid:   #4A4060;
            --soft:  #8A7FA8;
            --bg:    #F4F8FE;
            --white: #fff;
            --red:   #E53935;
            --sidebar-w: 260px;
            --radius-sm: 10px;
            --radius-md: 14px;
            --radius-lg: 20px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
        }

        /* ── LAYOUT ──────────────────────────────────────── */
        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main   { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .admin-content { flex: 1; padding: 36px 32px; max-width: 1400px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── PAGE HEADER ─────────────────────────────────── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 28px;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both;
        }
        .page-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--soft);
            margin-bottom: 6px;
        }
        .page-eyebrow::before {
            content: '';
            width: 18px;
            height: 1px;
            background: linear-gradient(90deg, #2E67C8, transparent);
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--dark);
        }
        .page-subtitle { font-size: 13px; color: var(--soft); margin-top: 3px; }

        /* ── FLASH ───────────────────────────────────────── */
        .flash {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: var(--radius-md);
            font-size: 13px;
            margin-bottom: 20px;
            animation: fadeUp .3s ease both;
        }
        .flash.success { background: rgba(76,175,114,.08); border: 1px solid rgba(76,175,114,.25); color: #2A7A50; }
        .flash.error   { background: rgba(239,83,80,.07);  border: 1px solid rgba(239,83,80,.2);  color: #C62828; }

        /* ── STAT CARDS ──────────────────────────────────── */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) .05s both;
        }
        @media (max-width: 1100px) {
            .stat-row { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .stat-row { grid-template-columns: 1fr; }
        }
        .stat-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--purple-border);
            padding: 22px 24px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(46,103,200,0.12);
        }
        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-label { font-size: 12px; color: var(--soft); margin-top: 2px; }

        /* ── TOOLBAR ─────────────────────────────────────── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) .08s both;
        }
        .search-box { flex: 1; min-width: 200px; position: relative; }
        .search-box input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--purple-border);
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--dark);
            outline: none;
            transition: border-color .2s;
        }
        .search-box input:focus { border-color: var(--purple-mid); }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            opacity: .3;
            pointer-events: none;
        }
        .filter-select {
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--purple-border);
            background: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--mid);
            outline: none;
            cursor: pointer;
        }
        .btn-add {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            background: var(--grad);
            border: none;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity .2s, transform .2s;
        }
        .btn-add:hover { opacity: .88; transform: translateY(-1px); }

        /* ── CATEGORY TABS ───────────────────────────────── */
        .cat-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) .1s both;
        }
        .cat-tab {
            padding: 6px 16px;
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            border: 1.5px solid var(--purple-border);
            background: var(--white);
            cursor: pointer;
            color: var(--soft);
            transition: all .2s;
        }
        .cat-tab:hover { background: var(--purple-light); color: var(--mid); }
        .cat-tab.active { background: var(--purple-light); border-color: var(--purple-mid); color: var(--dark); }

        /* ── CERT GRID ───────────────────────────────────── */
        .cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) .12s both;
        }

        .cert-card {
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--purple-border);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .cert-card:hover     { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(46,103,200,.12); border-color: var(--purple-mid); }
        .cert-card.featured  { border-color: var(--purple-mid); box-shadow: 0 0 0 1px rgba(46,103,200,.2); }

        /* Thumbnail */
        .cert-thumb {
            position: relative;
            height: 156px;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(46,103,200,.08), rgba(240,168,200,.08));
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cert-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .cert-thumb-placeholder { font-size: 44px; opacity: .2; }

        .badge {
            position: absolute;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            padding: 4px 10px;
            border-radius: 100px;
        }
        .badge-featured { top: 10px; right: 10px; background: var(--grad); color: white; }
        .badge-expired  { top: 10px; left: 10px;  background: rgba(239,83,80,.9); color: white; }
        .badge-cat      {
            bottom: 10px;
            left: 10px;
            border-radius: 8px;
            background: rgba(15,12,26,.65);
            backdrop-filter: blur(8px);
            color: rgba(255,255,255,.85);
            letter-spacing: .5px;
        }

        /* Body */
        .cert-body { padding: 16px 18px; flex: 1; display: flex; flex-direction: column; gap: 6px; }
        .cert-title  { font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 700; line-height: 1.35; color: var(--dark); }
        .cert-issuer { font-size: 12px; color: var(--soft); display: flex; align-items: center; gap: 5px; }

        .cert-meta { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 4px; }
        .cert-chip {
            font-size: 11px;
            color: var(--mid);
            background: var(--purple-light);
            padding: 3px 10px;
            border-radius: 6px;
            border: 1px solid var(--purple-border);
        }

        .cert-desc {
            font-size: 12px;
            color: var(--soft);
            line-height: 1.55;
            margin-top: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Actions */
        .cert-actions { display: flex; gap: 6px; padding: 10px 16px 14px; margin-top: auto; }
        .cert-btn {
            flex: 1;
            padding: 8px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--purple-border);
            background: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            color: var(--mid);
            transition: all .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-decoration: none;
        }
        .cert-btn:hover        { background: var(--purple-light); border-color: var(--purple-mid); color: var(--dark); }
        .cert-btn.danger:hover { background: rgba(239,83,80,.06); border-color: rgba(239,83,80,.2); color: var(--red); }
        .cert-btn.star         { flex: 0; padding: 8px 12px; font-size: 15px; }
        .cert-btn.star.on      { background: rgba(255,180,0,.1); border-color: rgba(255,180,0,.3); }

        /* ── EMPTY STATE ──────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 64px 32px;
            color: var(--soft);
            background: var(--white);
            border-radius: var(--radius-lg);
            border: 1.5px dashed var(--purple-border);
            margin-top: 10px;
        }
        .empty-state .empty-icon { font-size: 48px; opacity: .35; margin-bottom: 16px; }
        .empty-state h3 { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; color: var(--mid); margin-bottom: 6px; }
        .empty-state p  { font-size: 13px; }

        /* ── MODAL SHARED ─────────────────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,12,26,.5);
            backdrop-filter: blur(6px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.open { display: flex; }

        .modal {
            background: var(--white);
            border-radius: 24px;
            width: 100%;
            max-width: 620px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 32px 80px rgba(15,12,26,.2);
            animation: fadeUp .35s cubic-bezier(.16,1,.3,1) both;
        }

        /* ── ADD / EDIT MODAL ─────────────────────────────── */
        .modal-header {
            position: sticky;
            top: 0;
            z-index: 2;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 26px 18px;
            border-bottom: 1px solid var(--purple-border);
        }
        .modal-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 800; color: var(--dark); }
        .modal-close {
            width: 32px; height: 32px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--purple-border);
            background: none;
            cursor: pointer;
            font-size: 15px;
            color: var(--soft);
            display: flex; align-items: center; justify-content: center;
            transition: all .2s;
        }
        .modal-close:hover { background: var(--purple-light); color: var(--dark); }

        .modal-body { padding: 22px 26px; }

        /* Form grid */
        .form-grid   { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .form-group  { display: flex; flex-direction: column; gap: 5px; }
        .form-group.span2 { grid-column: span 2; }
        .form-label  { font-size: 11px; font-weight: 600; letter-spacing: .6px; text-transform: uppercase; color: var(--mid); }

        .form-input, .form-textarea, .form-select {
            padding: 10px 13px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--purple-border);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--dark);
            background: var(--white);
            width: 100%;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus, .form-textarea:focus, .form-select:focus {
            border-color: rgba(46,103,200,.5);
            box-shadow: 0 0 0 3px rgba(46,103,200,.08);
        }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-hint  { font-size: 11px; color: var(--soft); }

        /* Thumbnail upload */
        .thumb-preview {
            margin-top: 8px;
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1.5px dashed var(--purple-mid);
            cursor: pointer;
        }
        .thumb-drop {
            height: 96px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            color: var(--soft);
            font-size: 12px;
            transition: background .2s;
        }
        .thumb-drop:hover { background: var(--purple-light); }
        .thumb-drop-icon  { font-size: 22px; opacity: .4; }

        /* Toggle */
        .toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: var(--radius-sm);
            background: var(--purple-light);
            border: 1px solid var(--purple-border);
        }
        .toggle-label  { font-size: 13px; font-weight: 500; color: var(--mid); }
        .toggle-switch { position: relative; width: 40px; height: 22px; cursor: pointer; }
        .toggle-switch input  { opacity: 0; width: 0; height: 0; }
        .toggle-track  { position: absolute; inset: 0; border-radius: 100px; background: rgba(46,103,200,.2); transition: background .2s; }
        .toggle-thumb  { position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%; background: white; box-shadow: 0 1px 4px rgba(0,0,0,.15); transition: transform .2s; }
        .toggle-switch input:checked + .toggle-track { background: linear-gradient(90deg, #2E67C8, #4A89EB); }
        .toggle-switch input:checked ~ .toggle-thumb  { transform: translateX(18px); }

        /* Modal footer */
        .modal-footer { padding: 0 26px 22px; display: flex; gap: 10px; justify-content: flex-end; }
        .btn-cancel {
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--purple-border);
            background: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--mid);
            cursor: pointer;
            transition: all .2s;
        }
        .btn-cancel:hover { background: var(--purple-light); }
        .btn-save {
            padding: 10px 26px;
            border-radius: var(--radius-sm);
            background: var(--grad);
            border: none;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
        }
        .btn-save:hover { opacity: .88; transform: translateY(-1px); }

        /* ── DELETE MODAL ─────────────────────────────────── */
        .del-modal { max-width: 400px; padding: 36px 28px; text-align: center; }
        .del-icon  { font-size: 38px; margin-bottom: 12px; }
        .del-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; color: var(--dark); margin-bottom: 8px; }
        .del-text  { font-size: 13px; color: var(--soft); margin-bottom: 24px; }
        .del-actions { display: flex; gap: 10px; justify-content: center; }
        .btn-del {
            padding: 10px 24px;
            border-radius: var(--radius-sm);
            background: rgba(239,83,80,.9);
            border: none;
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s;
        }
        .btn-del:hover { opacity: .82; }

        /* ── RESPONSIVE ──────────────────────────────────── */
        @media (max-width: 900px) { .admin-main { margin-left: 0; } }
        @media (max-width: 640px) {
            .admin-content { padding: 24px 16px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.span2 { grid-column: auto; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')

    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Certificates'])

        <main class="admin-content">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="flash success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash error">✕ {{ session('error') }}</div>
            @endif

            {{-- Header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Admin Panel</div>
                    <h1 class="page-title">Certificates</h1>
                    <p class="page-subtitle">Manage your training &amp; certification achievements</p>
                </div>
                <button class="btn-add" onclick="openModal()">＋ Add Certificate</button>
            </div>

            {{-- Stat cards --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="stat-value">{{ $total }}</div>
                    <div class="stat-label">Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">{{ $featured }}</div>
                    <div class="stat-label">Featured</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">{{ count($categories) }}</div>
                    <div class="stat-label">Categories</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">{{ $certificates->where('expired_at', '!=', null)->filter(fn($c) => $c->isExpired())->count() }}</div>
                    <div class="stat-label">Expired</div>
                </div>
            </div>

            {{-- Toolbar --}}
            <div class="toolbar">
                <div class="search-box">
                    <span class="search-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                    <input type="text" id="searchInput" placeholder="Search title or issuer…" oninput="filterCards()">
                </div>
                <select class="filter-select" id="catFilter" onchange="filterCards()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <select class="filter-select" id="featFilter" onchange="filterCards()">
                    <option value="">All Status</option>
                    <option value="featured">Featured</option>
                    <option value="expired">Expired</option>
                </select>
            </div>

            {{-- Category tabs --}}
            @if(count($categories) > 0)
            <div class="cat-tabs" id="catTabs">
                <button class="cat-tab active" onclick="setCatTab(this, '')">All</button>
                @foreach($categories as $cat)
                    <button class="cat-tab" onclick="setCatTab(this, '{{ $cat }}')">{{ $cat }}</button>
                @endforeach
            </div>
            @endif

            {{-- Grid --}}
            @if($certificates->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg></div>
                    <h3>No certificates yet</h3>
                    <p>Start adding your training &amp; certification achievements.</p>
                </div>
            @else
            <div class="cert-grid" id="certGrid">
                @foreach($certificates as $cert)
                <div class="cert-card {{ $cert->is_featured ? 'featured' : '' }}"
                     data-title="{{ strtolower($cert->title) }}"
                     data-issuer="{{ strtolower($cert->issuer) }}"
                     data-cat="{{ $cert->category }}"
                     data-featured="{{ $cert->is_featured ? '1' : '0' }}"
                     data-expired="{{ $cert->isExpired() ? '1' : '0' }}">

                    {{-- Thumbnail --}}
                    <div class="cert-thumb">
                        @if($cert->thumbnail)
                            <img src="{{ $cert->thumbnailUrl() }}" alt="{{ $cert->title }}">
                        @else
                            <div class="cert-thumb-placeholder"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg></div>
                        @endif
                        @if($cert->is_featured)
                            <div class="badge badge-featured">★ Featured</div>
                        @endif
                        @if($cert->isExpired())
                            <div class="badge badge-expired">Expired</div>
                        @endif
                        <div class="badge badge-cat">{{ $cert->category }}</div>
                    </div>

                    {{-- Body --}}
                    <div class="cert-body">
                        <div class="cert-title">{{ $cert->title }}</div>
                        <div class="cert-issuer"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="9" y1="22" x2="9" y2="18"/><line x1="15" y1="22" x2="15" y2="18"/><line x1="9" y1="6" x2="9" y2="6.01"/><line x1="15" y1="6" x2="15" y2="6.01"/><line x1="9" y1="10" x2="9" y2="10.01"/><line x1="15" y1="10" x2="15" y2="10.01"/><line x1="9" y1="14" x2="9" y2="14.01"/><line x1="15" y1="14" x2="15" y2="14.01"/></svg> {{ $cert->issuer }}</div>
                        <div class="cert-meta">
                            <span class="cert-chip"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> {{ $cert->issued_at->format('M Y') }}</span>
                            @if($cert->expired_at)
                                <span class="cert-chip">⏳ Until {{ $cert->expired_at->format('M Y') }}</span>
                            @else
                                <span class="cert-chip">∞ No Expiry</span>
                            @endif
                            @if($cert->credential_id)
                                <span class="cert-chip"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg> {{ $cert->credential_id }}</span>
                            @endif
                        </div>
                        @if($cert->description)
                            <div class="cert-desc">{{ $cert->description }}</div>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="cert-actions">
                        <button class="cert-btn star {{ $cert->is_featured ? 'on' : '' }}"
                                title="{{ $cert->is_featured ? 'Remove from featured' : 'Mark as featured' }}"
                                onclick="toggleFeatured({{ $cert->id }}, this)">
                            {{ $cert->is_featured ? '★' : '☆' }}
                        </button>

                        @if($cert->credential_url)
                        <a href="{{ $cert->credential_url }}" target="_blank" class="cert-btn">
                            ↗ Verify
                        </a>
                        @endif

                        <button class="cert-btn" onclick="openModal({{ json_encode($cert) }})">
                            ✎ Edit
                        </button>
                        <button class="cert-btn danger"
                                onclick="openDeleteModal({{ $cert->id }}, '{{ addslashes($cert->title) }}')">
                            ✕
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

        </main>
    </div>
</div>

{{-- ══════════════════════════════════════════
     ADD / EDIT MODAL
══════════════════════════════════════════ --}}
<div class="modal-overlay" id="certModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title" id="modalTitle">Add Certificate</div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <form id="certForm" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="sort_order" id="fSortOrder" value="0">

            <div class="modal-body">
                @if($errors->any())
                    <div class="flash error" style="margin-bottom:14px;">
                        @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
                    </div>
                @endif

                <div class="form-grid">
                    {{-- Title --}}
                    <div class="form-group span2">
                        <label class="form-label">Certificate Title *</label>
                        <input type="text" name="title" id="fTitle" class="form-input"
                               placeholder="e.g. Google UX Design Certificate" required>
                    </div>

                    {{-- Issuer --}}
                    <div class="form-group">
                        <label class="form-label">Issuer / Platform *</label>
                        <input type="text" name="issuer" id="fIssuer" class="form-input"
                               placeholder="e.g. Coursera, Dicoding, Google" required>
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <input type="text" name="category" id="fCategory" class="form-input"
                               placeholder="e.g. UI/UX, Web Dev, Design"
                               list="catSuggestions" required>
                        <datalist id="catSuggestions">
                            <option value="Graphic Design">
                            <option value="Video Editing">
                            <option value="Motion Graphic">
                            <option value="UI/UX">
                            <option value="Web Dev">
                            <option value="Programming">
                            <option value="Digital Marketing">
                            <option value="Photography">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                    </div>

                    {{-- Issued date --}}
                    <div class="form-group">
                        <label class="form-label">Issued Date *</label>
                        <input type="date" name="issued_at" id="fIssuedAt" class="form-input" required>
                    </div>

                    {{-- Expiry date --}}
                    <div class="form-group">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expired_at" id="fExpiredAt" class="form-input">
                        <span class="form-hint">Leave empty if certificate never expires</span>
                    </div>

                    {{-- Credential ID --}}
                    <div class="form-group">
                        <label class="form-label">Credential ID</label>
                        <input type="text" name="credential_id" id="fCredentialId" class="form-input"
                               placeholder="e.g. ABC123XYZ">
                    </div>

                    {{-- Credential URL --}}
                    <div class="form-group">
                        <label class="form-label">Verification URL</label>
                        <input type="url" name="credential_url" id="fCredentialUrl" class="form-input"
                               placeholder="https://…">
                    </div>

                    {{-- Description --}}
                    <div class="form-group span2">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="fDescription" class="form-textarea"
                                  placeholder="Brief description of what this certificate covers…"
                                  maxlength="1000"></textarea>
                        <span class="form-hint"><span id="descCount">0</span> / 1000</span>
                    </div>

                    {{-- Thumbnail --}}
                    <div class="form-group span2">
                        <label class="form-label">Certificate Image / Scan</label>
                        <input type="file" name="thumbnail" id="fThumbnail" accept="image/*"
                               style="display:none" onchange="previewThumb(this)">
                        <div class="thumb-preview" id="thumbPreview"
                             onclick="document.getElementById('fThumbnail').click()">
                            <div class="thumb-drop" id="thumbDrop">
                                <div class="thumb-drop-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                                <span>Click to upload certificate image</span>
                                <span style="opacity:.5">JPG, PNG — up to 15 MB</span>
                            </div>
                        </div>
                        <div id="currentThumbNote"
                             style="display:none; font-size:11px; color:var(--soft); margin-top:4px;">
                            Current image will be kept if no new file is selected.
                        </div>
                    </div>

                    {{-- Featured toggle --}}
                    <div class="form-group span2">
                        <div class="toggle-row">
                            <span class="toggle-label"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg> Feature this certificate on public site</span>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_featured" id="fFeatured" value="1">
                                <span class="toggle-track"></span>
                                <span class="toggle-thumb"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-save" id="saveBtn">Save Certificate</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════
     DELETE CONFIRM MODAL
══════════════════════════════════════════ --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal del-modal">
        <div class="del-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
        <div class="del-title">Delete Certificate?</div>
        <p class="del-text" id="delText">This action cannot be undone.</p>
        <div class="del-actions">
            <button class="btn-cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-del">Yes, Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ══════════════════════════════════
// ADD / EDIT MODAL
// ══════════════════════════════════
function openModal(cert = null) {
    document.getElementById('modalTitle').textContent = cert ? 'Edit Certificate' : 'Add Certificate';
    document.getElementById('saveBtn').textContent    = cert ? 'Update Certificate' : 'Save Certificate';

    const form = document.getElementById('certForm');
    form.action = cert
        ? `/admin/certificates/${cert.id}`
        : '{{ route("admin.certificates.store") }}';
    document.getElementById('formMethod').value = cert ? 'PUT' : 'POST';

    document.getElementById('fTitle').value         = cert?.title        ?? '';
    document.getElementById('fIssuer').value        = cert?.issuer       ?? '';
    document.getElementById('fCategory').value      = cert?.category     ?? '';
    document.getElementById('fIssuedAt').value      = cert?.issued_at    ? cert.issued_at.substring(0, 10)  : '';
    document.getElementById('fExpiredAt').value     = cert?.expired_at   ? cert.expired_at.substring(0, 10) : '';
    document.getElementById('fCredentialId').value  = cert?.credential_id  ?? '';
    document.getElementById('fCredentialUrl').value = cert?.credential_url ?? '';
    document.getElementById('fDescription').value   = cert?.description  ?? '';
    document.getElementById('fFeatured').checked    = !!cert?.is_featured;
    document.getElementById('fSortOrder').value     = cert?.sort_order   ?? 0;

    updateDescCount();

    // Reset thumbnail area
    document.getElementById('thumbDrop').innerHTML = `
        <div class="thumb-drop-icon"></div>
        <span>Click to upload certificate image</span>
        <span style="opacity:.5">JPG, PNG — up to 15 MB</span>`;
    document.getElementById('fThumbnail').value = '';
    document.getElementById('currentThumbNote').style.display = (cert?.thumbnail) ? 'block' : 'none';

    document.getElementById('certModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('certModal').classList.remove('open');
    document.body.style.overflow = '';
}

// ══════════════════════════════════
// DELETE MODAL
// ══════════════════════════════════
function openDeleteModal(id, title) {
    document.getElementById('delText').textContent = `"${title}" will be permanently removed.`;
    document.getElementById('deleteForm').action   = `/admin/certificates/${id}`;
    document.getElementById('deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}

// Close on overlay click or Escape
['certModal', 'deleteModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function (e) {
        if (e.target === this) { this.classList.remove('open'); document.body.style.overflow = ''; }
    });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeModal(); closeDeleteModal(); }
});
@if($errors->any())
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('certModal')?.classList.add('open');
    document.body.style.overflow = 'hidden';
});
@endif

// ══════════════════════════════════
// TOGGLE FEATURED (AJAX)
// ══════════════════════════════════
function toggleFeatured(id, btn) {
    fetch(`/admin/certificates/${id}/featured`, {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        const card = btn.closest('.cert-card');
        const thumb = card.querySelector('.cert-thumb');
        card.dataset.featured = data.is_featured ? '1' : '0';

        if (data.is_featured) {
            btn.textContent = '★'; btn.classList.add('on');
            card.classList.add('featured');
            if (!thumb.querySelector('.badge-featured')) {
                const b = document.createElement('div');
                b.className = 'badge badge-featured';
                b.textContent = '★ Featured';
                thumb.appendChild(b);
            }
        } else {
            btn.textContent = '☆'; btn.classList.remove('on');
            card.classList.remove('featured');
            thumb.querySelector('.badge-featured')?.remove();
        }
    });
}

// ══════════════════════════════════
// THUMBNAIL PREVIEW
// ══════════════════════════════════
function previewThumb(input) {
    if (!input.files?.[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('thumbDrop').innerHTML =
            `<img src="${e.target.result}" style="width:100%;height:96px;object-fit:cover;border-radius:8px;">`;
    };
    reader.readAsDataURL(input.files[0]);
}

// ══════════════════════════════════
// CHAR COUNTER
// ══════════════════════════════════
function updateDescCount() {
    document.getElementById('descCount').textContent =
        document.getElementById('fDescription').value.length;
}
document.getElementById('fDescription').addEventListener('input', updateDescCount);

// ══════════════════════════════════
// FILTER / SEARCH
// ══════════════════════════════════
function filterCards() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const cat    = document.getElementById('catFilter').value;
    const feat   = document.getElementById('featFilter').value;

    document.querySelectorAll('.cert-card').forEach(card => {
        const ok =
            (!search || card.dataset.title.includes(search) || card.dataset.issuer.includes(search)) &&
            (!cat    || card.dataset.cat === cat) &&
            (!feat   || (feat === 'featured' && card.dataset.featured === '1')
                     || (feat === 'expired'  && card.dataset.expired  === '1'));
        card.style.display = ok ? '' : 'none';
    });
}

function setCatTab(btn, cat) {
    document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('catFilter').value = cat;
    filterCards();
}
</script>
</body>
</html>