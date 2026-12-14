{{-- resources/views/admin/portfolio/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portfolio->title }} — Admin Preview</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8; --bg:#F4F8FE;
            --grad-main:linear-gradient(135deg,#2E67C8,#4A89EB);
            --sidebar-w:260px;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--dark); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:32px; max-width:900px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HEADER ── */
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both; gap:16px; flex-wrap:wrap; }
        .back-btn { display:inline-flex; align-items:center; gap:8px; font-size:13px; color:var(--soft); text-decoration:none; padding:8px 16px; border-radius:100px; border:1.5px solid rgba(46,103,200,0.15); background:white; transition:all 0.2s; }
        .back-btn:hover { color:var(--dark); border-color:rgba(46,103,200,0.4); }
        .header-right { display:flex; gap:10px; }
        .btn-edit { display:inline-flex; align-items:center; gap:7px; padding:10px 22px; border-radius:100px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:var(--dark); text-decoration:none; position:relative; overflow:hidden; transition:transform 0.2s,box-shadow 0.2s; }
        .btn-edit::before { content:''; position:absolute; inset:0; background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s; }
        .btn-edit:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,21,40,0.2); }
        .btn-edit:hover::before { opacity:1; }
        .btn-edit span { position:relative; z-index:1; }
        .btn-preview { display:inline-flex; align-items:center; gap:7px; padding:10px 22px; border-radius:100px; border:1.5px solid rgba(46,103,200,0.2); background:white; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; color:var(--mid); text-decoration:none; transition:all 0.2s; }
        .btn-preview:hover { border-color:rgba(46,103,200,0.4); color:var(--dark); }

        /* ── DETAIL CARD ── */
        .detail-card { background:white; border-radius:24px; border:1px solid rgba(46,103,200,0.1); overflow:hidden; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both; }

        /* Thumbnail */
        .detail-thumb { width:100%; height:320px; display:flex; align-items:center; justify-content:center; font-size:80px; position:relative; overflow:hidden; }
        .detail-thumb img { width:100%; height:100%; object-fit:cover; }
        .thumb-graphic{background:rgba(198,222,255,0.25);} .thumb-motion{background:rgba(221,208,255,0.25);}
        .thumb-video{background:rgba(255,214,236,0.25);}   .thumb-uiux{background:rgba(255,227,200,0.25);}
        .thumb-webdev{background:rgba(200,245,220,0.25);}  .thumb-default{background:rgba(221,208,255,0.25);}

        /* Status banner */
        .status-banner { padding:10px 24px; font-size:12px; font-weight:600; display:flex; align-items:center; gap:8px; }
        .status-banner.draft     { background:rgba(46,103,200,0.08); color:#7A5ACC; border-bottom:1px solid rgba(46,103,200,0.1); }
        .status-banner.published { background:rgba(76,175,114,0.08); color:#3A8A5A; border-bottom:1px solid rgba(76,175,114,0.1); }

        /* Body */
        .detail-body { padding:28px 32px; }
        .detail-meta { display:flex; align-items:center; gap:10px; margin-bottom:16px; flex-wrap:wrap; }
        .detail-cat { font-size:11px; font-weight:700; padding:5px 14px; border-radius:100px; }
        .cat-graphic{background:rgba(198,222,255,0.5);color:#3A7ACC;} .cat-motion{background:rgba(221,208,255,0.5);color:#7A5ACC;}
        .cat-video{background:rgba(255,214,236,0.5);color:#CC5A8C;}   .cat-uiux{background:rgba(255,227,200,0.5);color:#CC7A3A;}
        .cat-webdev{background:rgba(200,245,220,0.5);color:#3A8C5A;}  .cat-default{background:rgba(221,208,255,0.5);color:#7A5ACC;}
        .detail-year { font-size:12px; color:var(--soft); padding:5px 12px; border-radius:100px; background:var(--bg); border:1px solid rgba(46,103,200,0.12); }
        .detail-featured { font-size:11px; font-weight:700; padding:5px 12px; border-radius:100px; background:rgba(255,220,80,0.15); color:#8A6000; }

        .detail-title { font-family:'Syne',sans-serif; font-size:26px; font-weight:800; letter-spacing:-1px; color:var(--dark); margin-bottom:14px; }
        .detail-desc  { font-size:14px; color:var(--mid); line-height:1.75; margin-bottom:24px; }

        /* Info grid */
        .info-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:16px; margin-bottom:24px; }
        .info-item { background:var(--bg); border-radius:14px; padding:16px; border:1px solid rgba(46,103,200,0.1); }
        .info-item-label { font-size:10px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:var(--soft); margin-bottom:6px; }
        .info-item-value { font-size:14px; font-weight:600; color:var(--dark); }
        .info-item-value a { color:#2E67C8; text-decoration:none; }
        .info-item-value a:hover { opacity:0.7; }

        /* Tools */
        .tools-wrap { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:24px; }
        .tool-badge { font-size:12px; font-weight:600; padding:6px 14px; border-radius:10px; background:var(--bg); color:var(--mid); border:1.5px solid rgba(46,103,200,0.12); }

        /* Danger zone */
        .danger-zone { margin-top:28px; padding-top:20px; border-top:1px solid rgba(255,100,100,0.1); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
        .danger-label { font-size:12px; font-weight:600; color:#D0405A; }
        .danger-sub   { font-size:12px; color:var(--soft); margin-top:2px; }
        .btn-delete { padding:10px 20px; border-radius:100px; border:1.5px solid rgba(255,100,100,0.2); background:none; cursor:pointer; font-size:13px; font-weight:600; color:#D0405A; transition:all 0.2s; }
        .btn-delete:hover { background:rgba(255,100,100,0.08); border-color:rgba(255,100,100,0.4); }

        @media (max-width:900px) { .admin-main{margin-left:0} .admin-content{padding:20px} }
        @media (max-width:600px) { .info-grid{grid-template-columns:1fr} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Portfolio Preview'])
        <main class="admin-content">

            {{-- Header --}}
            <div class="page-header">
                <a href="{{ route('admin.portfolio.index') }}" class="back-btn">← Back to Portfolio</a>
                <div class="header-right">
                    <form method="POST" action="{{ route('admin.portfolio.toggle-status', $portfolio->id) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-preview" style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                            @if($portfolio->status === 'published')
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg> Hide from Works
                            @else
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Show on Works
                            @endif
                        </button>
                    </form>
                    @if($portfolio->thumbnail_url)
                        <a href="{{ route('admin.portfolio.download', $portfolio->id) }}" class="btn-preview">
                            ⬇ Download File
                        </a>
                    @endif
                    @if($portfolio->status === 'published')
                        <a href="{{ route('landing.portfolio.show', $portfolio->id) }}" target="_blank" class="btn-preview">
                            ↗ View Public
                        </a>
                    @endif
                    <a href="{{ route('admin.portfolio.edit', $portfolio->id) }}" class="btn-edit">
                        <span>✏ Edit Work</span>
                    </a>
                </div>
            </div>

            {{-- Detail card --}}
            @php
                $catSlug = $portfolio->category->slug ?? 'default';
                $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];
                $css     = $slugMap[$catSlug] ?? 'default';
            @endphp

            <div class="detail-card">

                {{-- Thumbnail --}}
                <div class="detail-thumb thumb-{{ $css }}">
                    @if($portfolio->thumbnail_url)
                        <img src="{{ Storage::url($portfolio->thumbnail_url) }}" alt="{{ $portfolio->title }}">
                    @else
                        <x-icon :name="$portfolio->category->icon ?? 'image'" :size="36" />
                    @endif
                </div>

                {{-- Status banner --}}
                <div class="status-banner {{ $portfolio->status }}">
                    @if($portfolio->status === 'published')
                        ✓ Published · visible to public
                    @else
                        ✏ Draft · not visible to public
                    @endif
                    @if($portfolio->is_featured)
                        &nbsp;·&nbsp; ★ Featured on homepage
                    @endif
                </div>

                <div class="detail-body">
                    {{-- Meta --}}
                    <div class="detail-meta">
                        <span class="detail-cat cat-{{ $css }}" style="display:inline-flex;align-items:center;gap:6px;">
                            <x-icon :name="$portfolio->category->icon ?? 'folder'" :size="13" /> {{ $portfolio->category->name ?? 'Uncategorized' }}
                        </span>
                        <span class="detail-year">{{ $portfolio->year }}</span>
                        @if($portfolio->is_featured)
                            <span class="detail-featured">★ Featured</span>
                        @endif
                    </div>

                    <h1 class="detail-title">{{ $portfolio->title }}</h1>
                    <p class="detail-desc">{{ $portfolio->description }}</p>

                    {{-- Info grid --}}
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-item-label">Status</div>
                            <div class="info-item-value" style="text-transform:capitalize;">{{ $portfolio->status }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label">Year</div>
                            <div class="info-item-value">{{ $portfolio->year }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label">Live URL</div>
                            <div class="info-item-value">
                                @if($portfolio->live_url)
                                    <a href="{{ $portfolio->live_url }}" target="_blank">{{ Str::limit($portfolio->live_url, 30) }} ↗</a>
                                @else
                                    <span style="color:var(--soft);">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label">Media Files</div>
                            <div class="info-item-value">{{ $portfolio->media->count() }} file(s)</div>
                        </div>
                    </div>

                    {{-- Tools --}}
                    @if(!empty($portfolio->tools_used))
                    <div style="margin-bottom:8px;">
                        <div style="font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:10px;">Tools Used</div>
                        <div class="tools-wrap">
                            @foreach($portfolio->tools_used as $tool)
                                <span class="tool-badge">{{ $tool }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Danger zone --}}
                    <div class="danger-zone">
                        <div>
                            <div class="danger-label">Delete this work</div>
                            <div class="danger-sub">This action cannot be undone.</div>
                        </div>
                        <form method="POST" action="{{ route('admin.portfolio.destroy', $portfolio->id) }}"
                              onsubmit="return confirm('Delete \'{{ addslashes($portfolio->title) }}\'? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">Delete Work</button>
                        </form>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
</body>
</html>