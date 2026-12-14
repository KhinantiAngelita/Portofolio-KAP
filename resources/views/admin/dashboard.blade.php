{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Overview — Kap. Admin</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --ink: #1C1829;
            --mid: #4A5268;
            --soft: #64708C;
            --cobalt: #2E67C8;
            --yellow: #FFE566;
            --jade: #39A975;
            --line: rgba(28, 24, 41, 0.10);
            --sidebar-w: 256px;
        }
        body { font-family:'DM Sans',sans-serif; color:var(--ink); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:26px 32px 44px; max-width:1360px; }

        /* ── STUDIO HEADER ── */
        .dash-hero {
            display:flex; align-items:flex-end; justify-content:space-between;
            gap:20px; flex-wrap:wrap; margin-bottom:22px;
            padding-bottom:18px; border-bottom:1px solid var(--line);
        }
        .dash-meta-line {
            display:flex; align-items:center; gap:10px; flex-wrap:wrap;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size:11px; font-weight:600; letter-spacing:0.10em;
            text-transform:uppercase; color:var(--cobalt); margin-bottom:6px;
        }
        .dash-clock { color:var(--soft); font-weight:500; }
        .dash-title {
            font-family:'Syne',sans-serif; font-size:clamp(24px, 2.4vw, 32px);
            font-weight:800; letter-spacing:-1.2px; line-height:1.05; color:var(--ink);
        }
        .dash-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .dash-btn {
            display:inline-flex; align-items:center; gap:7px;
            padding:9px 15px; border-radius:10px; font-size:13px; font-weight:600;
            text-decoration:none; transition:all 0.18s ease;
        }
        .dash-btn-primary {
            background:var(--ink); color:#FFFFFF; border:1px solid var(--ink);
            font-family:'Syne',sans-serif; font-weight:700;
        }
        .dash-btn-primary:hover { background:var(--cobalt); border-color:var(--cobalt); transform:translateY(-1px); }
        .dash-btn-outline { background:#FFFFFF; color:var(--ink); border:1px solid var(--line); }
        .dash-btn-outline:hover { border-color:var(--cobalt); color:var(--cobalt); }
        .dash-live-pill {
            display:inline-flex; align-items:center; gap:7px;
            padding:9px 14px; border-radius:10px; background:#FFFFFF;
            border:1px solid var(--line); font-size:12px; font-weight:600;
            color:var(--mid); text-decoration:none;
        }
        .dash-live-pill:hover { border-color:var(--cobalt); color:var(--cobalt); }
        .live-dot { width:7px; height:7px; border-radius:50%; background:var(--jade); box-shadow:0 0 0 3px rgba(57,169,117,0.18); }

        /* ── UNIFIED ARCHITECTURAL METRICS STRIP ── */
        .metrics-strip {
            display:grid; grid-template-columns:repeat(4, 1fr);
            background:#FFFFFF; border:1px solid var(--line); border-radius:12px;
            overflow:hidden; margin-bottom:20px;
        }
        .metric-cell {
            padding:18px 20px; border-right:1px solid var(--line);
            display:flex; flex-direction:column; gap:5px;
            text-decoration:none; color:inherit; transition:background 0.15s ease;
        }
        .metric-cell:last-child { border-right:none; }
        .metric-cell:hover { background:rgba(46,103,200,0.03); }
        .metric-top {
            display:flex; align-items:center; justify-content:space-between;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size:10.5px; font-weight:700; letter-spacing:0.12em;
            text-transform:uppercase; color:var(--soft);
        }
        .metric-num {
            font-family:'Syne',sans-serif; font-size:30px; font-weight:800;
            letter-spacing:-1.4px; line-height:1.05; color:var(--ink);
        }
        .metric-foot { font-size:12px; color:var(--soft); display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
        .metric-tag {
            display:inline-flex; align-items:center; padding:2px 7px; border-radius:6px;
            font-size:11px; font-weight:600;
        }
        .metric-tag.jade { background:rgba(57,169,117,0.12); color:#247B52; }
        .metric-tag.cobalt { background:rgba(46,103,200,0.10); color:#2E67C8; }
        .metric-tag.amber { background:rgba(243,154,64,0.14); color:#B46012; }

        /* ── MAIN WORKSPACE GRID ── */
        .workspace-grid { display:grid; grid-template-columns:minmax(0, 1.65fr) minmax(300px, 0.95fr); gap:18px; align-items:start; }
        .left-stack, .rail-stack { display:flex; flex-direction:column; gap:18px; }
        .panel-box { background:#FFFFFF; border:1px solid var(--line); border-radius:12px; overflow:hidden; }
        .panel-head {
            display:flex; align-items:center; justify-content:space-between;
            padding:14px 18px; border-bottom:1px solid var(--line);
        }
        .panel-title { font-family:'Syne',sans-serif; font-size:14px; font-weight:800; letter-spacing:-0.3px; color:var(--ink); }
        .panel-link { font-size:12px; font-weight:600; color:var(--cobalt); text-decoration:none; }
        .panel-link:hover { text-decoration:underline; }

        /* ── COMPACT RECENT WORKS LIST ── */
        .compact-works-list { display:flex; flex-direction:column; }
        .cwork-row {
            display:flex; align-items:center; gap:12px;
            padding:11px 18px; border-bottom:1px solid var(--line);
            transition:background 0.14s ease;
        }
        .cwork-row:last-child { border-bottom:none; }
        .cwork-row:hover { background:rgba(46,103,200,0.03); }
        .cwork-thumb {
            width:52px; height:36px; border-radius:7px; flex-shrink:0;
            background:#E9F0FA; overflow:hidden; border:1px solid var(--line);
            display:flex; align-items:center; justify-content:center; color:var(--soft);
        }
        .cwork-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
        .cwork-main { flex:1; min-width:0; }
        .cwork-title {
            font-size:13px; font-weight:700; color:var(--ink);
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
            display:flex; align-items:center; gap:6px;
        }
        .cwork-star { color:#D99B00; font-size:12px; }
        .cwork-meta { font-size:11.5px; color:var(--soft); margin-top:2px; display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
        .cwork-chip {
            font-size:10.5px; font-weight:600; padding:1px 6px; border-radius:5px;
            background:rgba(46,103,200,0.08); color:var(--cobalt);
        }
        .cwork-status {
            display:inline-flex; align-items:center; gap:5px; font-size:11.5px; font-weight:600;
            padding:3px 9px; border-radius:999px; flex-shrink:0;
        }
        .cwork-status::before { content:''; width:6px; height:6px; border-radius:50%; }
        .cwork-status.published { background:rgba(57,169,117,0.12); color:#247B52; }
        .cwork-status.published::before { background:#39A975; }
        .cwork-status.draft { background:rgba(243,154,64,0.14); color:#B46012; }
        .cwork-status.draft::before { background:#F39A40; }
        .cwork-actions { display:flex; gap:6px; flex-shrink:0; }
        .cwork-btn {
            width:28px; height:28px; border-radius:7px; border:1px solid var(--line);
            background:#FFFFFF; color:var(--mid); text-decoration:none;
            display:inline-flex; align-items:center; justify-content:center; font-size:12px;
            transition:all 0.14s ease;
        }
        .cwork-btn:hover { border-color:var(--cobalt); color:var(--cobalt); }

        /* ── LOWER LEFT 2-COLUMN INSIGHTS (CONTENT HEALTH + LEARNING/CERTS) ── */
        .sub-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
        .audit-list { padding:10px 18px 14px; display:flex; flex-direction:column; }
        .audit-row {
            display:flex; align-items:center; justify-content:space-between; gap:10px;
            padding:9px 0; border-bottom:1px solid var(--line); font-size:12.5px;
            text-decoration:none; color:inherit;
        }
        .audit-row:last-child { border-bottom:none; }
        .audit-row:hover .audit-label { color:var(--cobalt); }
        .audit-label { color:var(--mid); font-weight:500; transition:color 0.15s; }
        .audit-badge { font-size:11px; font-weight:700; padding:2px 8px; border-radius:6px; flex-shrink:0; }
        .audit-badge.ok { background:rgba(57,169,117,0.12); color:#247B52; }
        .audit-badge.warn { background:rgba(255,229,102,0.55); color:#5C4600; }
        .year-pills { display:flex; gap:6px; flex-wrap:wrap; padding:0 18px 14px; }
        .year-pill {
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size:11px; font-weight:600; padding:4px 9px; border-radius:6px;
            background:#F4F8FE; border:1px solid var(--line); color:var(--mid);
        }

        .learn-list { padding:12px 18px 16px; display:flex; flex-direction:column; gap:12px; }
        .learn-item-top { display:flex; justify-content:space-between; gap:8px; font-size:12.5px; margin-bottom:5px; }
        .learn-name { font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .learn-pct { font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace; font-size:11px; color:var(--cobalt); font-weight:700; }

        /* ── RIGHT RAIL ── */
        .disc-list { padding:14px 18px 16px; display:flex; flex-direction:column; gap:13px; }
        .disc-item-top { display:flex; align-items:center; justify-content:space-between; font-size:12.5px; margin-bottom:5px; }
        .disc-name { font-weight:600; color:var(--ink); }
        .disc-count { font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace; font-size:11.5px; color:var(--soft); }
        .disc-bar { height:6px; border-radius:999px; background:rgba(28,24,41,0.07); overflow:hidden; }
        .disc-fill { height:100%; border-radius:999px; background:var(--cobalt); }

        .health-list { padding:8px 18px 12px; }
        .health-row {
            display:flex; align-items:center; justify-content:space-between;
            padding:9px 0; border-bottom:1px solid var(--line); font-size:12.5px;
        }
        .health-row:last-child { border-bottom:none; }
        .health-k { color:var(--mid); font-weight:500; }
        .health-v { font-weight:700; font-size:11.5px; padding:3px 9px; border-radius:6px; }
        .health-v.on { background:rgba(57,169,117,0.12); color:#247B52; }
        .health-v.off { background:rgba(28,24,41,0.07); color:var(--soft); }
        .health-v.warn { background:rgba(255,229,102,0.55); color:#5C4600; }

        .inbox-list { padding:6px 18px 12px; }
        .inbox-row { display:block; padding:9px 0; border-bottom:1px solid var(--line); text-decoration:none; color:inherit; }
        .inbox-row:last-child { border-bottom:none; }
        .inbox-top { display:flex; justify-content:space-between; gap:8px; margin-bottom:2px; }
        .inbox-from { font-size:12.5px; font-weight:700; color:var(--ink); }
        .inbox-time { font-size:11px; color:var(--soft); }
        .inbox-snippet { font-size:12px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .inbox-empty { padding:18px 0; text-align:center; font-size:12.5px; color:var(--soft); }

        /* ── DARK MODE ── */
        body.site-dark .dash-hero,
        body.site-dark .panel-head,
        body.site-dark .cwork-row,
        body.site-dark .audit-row,
        body.site-dark .health-row,
        body.site-dark .inbox-row { border-color:rgba(255,255,255,0.09); }
        body.site-dark .dash-title,
        body.site-dark .metric-num,
        body.site-dark .panel-title,
        body.site-dark .cwork-title,
        body.site-dark .disc-name,
        body.site-dark .learn-name,
        body.site-dark .inbox-from { color:#F4F7FC; }
        body.site-dark .metrics-strip,
        body.site-dark .panel-box { background:#15192B; border-color:rgba(255,255,255,0.10); }
        body.site-dark .metric-cell { border-right-color:rgba(255,255,255,0.09); }
        body.site-dark .metric-cell:hover,
        body.site-dark .cwork-row:hover { background:rgba(255,255,255,0.03); }
        body.site-dark .cwork-thumb,
        body.site-dark .year-pill { background:#0E111E; border-color:rgba(255,255,255,0.10); color:#CBD5E1; }
        body.site-dark .cwork-btn,
        body.site-dark .dash-btn-outline,
        body.site-dark .dash-live-pill { background:#15192B; border-color:rgba(255,255,255,0.12); color:#CBD5E1; }
        body.site-dark .dash-btn-primary { background:#FFE566; border-color:#FFE566; color:#121524; }
        body.site-dark .disc-bar { background:rgba(255,255,255,0.08); }
        body.site-dark .disc-fill { background:#7CB4FF; }
        body.site-dark .health-k, body.site-dark .audit-label { color:#94A3B8; }
        body.site-dark .health-v.off { background:rgba(255,255,255,0.08); color:#94A3B8; }
        body.site-dark .dash-meta-line, body.site-dark .panel-link, body.site-dark .learn-pct { color:#7CB4FF; }
        body.site-dark .cwork-chip { background:rgba(124,180,255,0.14); color:#7CB4FF; }

        @media (max-width: 1120px) {
            .workspace-grid { grid-template-columns:1fr; }
            .metrics-strip { grid-template-columns:repeat(2, 1fr); }
            .metric-cell:nth-child(2) { border-right:none; }
            .metric-cell:nth-child(1), .metric-cell:nth-child(2) { border-bottom:1px solid var(--line); }
        }
        @media (max-width: 900px) {
            .admin-main { margin-left:0; }
            .admin-content { padding:20px; }
            .sub-grid { grid-template-columns:1fr; }
        }
        @media (max-width: 600px) {
            .metrics-strip { grid-template-columns:1fr; }
            .metric-cell { border-right:none; border-bottom:1px solid var(--line); }
            .metric-cell:last-child { border-bottom:none; }
            .cwork-status { display:none; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Overview'])
        <main class="admin-content">

            {{-- Editorial Studio Header --}}
            <div class="dash-hero">
                <div>
                    <div class="dash-meta-line">
                        <span>KAP STUDIO CMS</span>
                        <span>·</span>
                        <span class="dash-clock" id="studioClock">{{ now()->setTimezone('Asia/Jakarta')->format('D, d M Y · H:i') }} WIB</span>
                    </div>
                    <h1 class="dash-title">Studio Overview</h1>
                </div>
                <div class="dash-actions">
                    <a href="{{ route('landing.index') }}" target="_blank" class="dash-live-pill">
                        <span class="live-dot"></span> Live Site ↗
                    </a>
                    <a href="{{ route('admin.portfolio.bulk') }}" class="dash-btn dash-btn-outline">Bulk Upload</a>
                    <a href="{{ route('admin.portfolio.create') }}" class="dash-btn dash-btn-primary">+ New Work</a>
                </div>
            </div>

            {{-- Unified Architectural Metrics Strip --}}
            <div class="metrics-strip">
                <a href="{{ route('admin.portfolio.index') }}" class="metric-cell">
                    <div class="metric-top"><span>Portfolio Works</span><span>01</span></div>
                    <div class="metric-num">{{ $stats['total'] }}</div>
                    <div class="metric-foot">
                        <span class="metric-tag jade">{{ $stats['published'] }} live</span>
                        @if($stats['drafts'] > 0)
                            <span class="metric-tag amber">{{ $stats['drafts'] }} draft</span>
                        @endif
                    </div>
                </a>
                <a href="{{ route('admin.portfolio.index') }}" class="metric-cell">
                    <div class="metric-top"><span>Featured</span><span>02</span></div>
                    <div class="metric-num">{{ $stats['featured'] }}</div>
                    <div class="metric-foot"><span class="metric-tag cobalt">Homepage spotlight</span></div>
                </a>
                <a href="{{ route('admin.certificates.index') }}" class="metric-cell">
                    <div class="metric-top"><span>Credentials</span><span>03</span></div>
                    <div class="metric-num">{{ $stats['certificates'] }}</div>
                    <div class="metric-foot">{{ $stats['categories'] }} active disciplines</div>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="metric-cell">
                    <div class="metric-top"><span>Inbox</span><span>04</span></div>
                    <div class="metric-num">{{ $stats['unread_messages'] }}</div>
                    <div class="metric-foot">
                        @if($stats['unread_messages'] > 0)
                            <span class="metric-tag amber">Unread inquiries</span>
                        @else
                            <span>{{ $stats['total_messages'] }} total messages</span>
                        @endif
                    </div>
                </a>
            </div>

            {{-- Main Workspace Grid --}}
            <div class="workspace-grid">

                {{-- Left Column: Compact Recent Works + Content Health & Learning --}}
                <div class="left-stack">

                    <section class="panel-box">
                        <div class="panel-head">
                            <div class="panel-title">Recent Works</div>
                            <a href="{{ route('admin.portfolio.index') }}" class="panel-link">Manage all ({{ $stats['total'] }}) →</a>
                        </div>

                        <div class="compact-works-list">
                            @forelse($recentWorks as $work)
                                <div class="cwork-row">
                                    <div class="cwork-thumb">
                                        @if($work->thumbnail_url)
                                            <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="" loading="lazy" decoding="async">
                                        @else
                                            <x-icon :name="$work->category->icon ?? 'image'" :size="15" />
                                        @endif
                                    </div>
                                    <div class="cwork-main">
                                        <div class="cwork-title">
                                            <span>{{ Str::limit($work->title, 44) }}</span>
                                            @if($work->is_featured)<span class="cwork-star" title="Featured">★</span>@endif
                                        </div>
                                        <div class="cwork-meta">
                                            <span>{{ $work->category->name ?? 'Uncategorized' }}</span>
                                            <span>·</span>
                                            <span>{{ $work->year }}</span>
                                            @if($work->work_type)
                                                <span class="cwork-chip">{{ $work->work_type }}</span>
                                            @endif
                                            @if(($work->media_count ?? 0) > 0)
                                                <span class="cwork-chip">{{ $work->media_count + 1 }} slides</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="cwork-status {{ $work->status }}">{{ $work->status === 'published' ? 'Published' : 'Draft' }}</span>
                                    <div class="cwork-actions">
                                        <a href="{{ route('landing.portfolio.show', $work->id) }}" target="_blank" class="cwork-btn" title="View live">↗</a>
                                        <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="cwork-btn" title="Edit">✎</a>
                                    </div>
                                </div>
                            @empty
                                <div class="inbox-empty" style="padding:36px 20px;">
                                    No works yet. <a href="{{ route('admin.portfolio.create') }}" style="color:var(--cobalt);font-weight:600;">Add your first work →</a>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    {{-- Actionable Studio Insights Row --}}
                    <div class="sub-grid">
                        {{-- Content Health & Archive Years --}}
                        <section class="panel-box">
                            <div class="panel-head">
                                <div class="panel-title">Portfolio Health</div>
                                <a href="{{ route('admin.portfolio.index') }}" class="panel-link">Audit →</a>
                            </div>
                            <div class="audit-list">
                                <a href="{{ route('admin.portfolio.index') }}" class="audit-row">
                                    <span class="audit-label">Works missing description</span>
                                    <span class="audit-badge {{ $contentAudit['missing_desc'] > 0 ? 'warn' : 'ok' }}">
                                        {{ $contentAudit['missing_desc'] > 0 ? $contentAudit['missing_desc'] . ' items' : 'All complete' }}
                                    </span>
                                </a>
                                <a href="{{ route('admin.portfolio.index') }}" class="audit-row">
                                    <span class="audit-label">Works missing cover</span>
                                    <span class="audit-badge {{ $contentAudit['missing_thumb'] > 0 ? 'warn' : 'ok' }}">
                                        {{ $contentAudit['missing_thumb'] > 0 ? $contentAudit['missing_thumb'] . ' items' : 'All covered' }}
                                    </span>
                                </a>
                                <a href="{{ route('admin.settings') }}" class="audit-row">
                                    <span class="audit-label">Profile social links</span>
                                    @php
                                        $socialSet = collect(['behance','dribbble','instagram','linkedin','github'])
                                            ->filter(fn($k) => !empty($settings[$k]) && $settings[$k] !== '#')->count();
                                    @endphp
                                    <span class="audit-badge {{ $socialSet >= 2 ? 'ok' : 'warn' }}">{{ $socialSet }}/5 linked</span>
                                </a>
                            </div>
                            @if(!empty($contentAudit['by_year']))
                                <div class="year-pills">
                                    @foreach($contentAudit['by_year'] as $yr => $cnt)
                                        <span class="year-pill">{{ $yr }}: {{ $cnt }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        {{-- Learning Progress & Credentials --}}
                        <section class="panel-box">
                            <div class="panel-head">
                                <div class="panel-title">Learning &amp; Growth</div>
                                <a href="{{ route('admin.learning.index') }}" class="panel-link">Open →</a>
                            </div>
                            <div class="learn-list">
                                @forelse($learningPlans as $plan)
                                    @php
                                        $tot = max(1, (int) $plan->milestones_count);
                                        $done = (int) $plan->completed_milestones_count;
                                        $lpct = $plan->milestones_count > 0 ? round(($done / $tot) * 100) : 0;
                                    @endphp
                                    <div>
                                        <div class="learn-item-top">
                                            <span class="learn-name">{{ $plan->title }}</span>
                                            <span class="learn-pct">{{ $lpct }}%</span>
                                        </div>
                                        <div class="disc-bar"><div class="disc-fill" style="width:{{ max($lpct, 4) }}%"></div></div>
                                    </div>
                                @empty
                                    <div class="inbox-empty">No active learning tracks yet.</div>
                                @endforelse
                            </div>
                        </section>
                    </div>

                </div>

                {{-- Right Rail: Disciplines, Studio Status & Inbox --}}
                <div class="rail-stack">

                    <section class="panel-box">
                        <div class="panel-head">
                            <div class="panel-title">By Discipline</div>
                            <a href="{{ route('admin.categories.index') }}" class="panel-link">Edit →</a>
                        </div>
                        <div class="disc-list">
                            @php $maxCount = $categoryStats->max('portfolios_count') ?: 1; @endphp
                            @forelse($categoryStats as $cat)
                                @php $pct = round(($cat->portfolios_count / $maxCount) * 100); @endphp
                                <div>
                                    <div class="disc-item-top">
                                        <span class="disc-name">{{ $cat->name }}</span>
                                        <span class="disc-count">{{ $cat->portfolios_count }} works</span>
                                    </div>
                                    <div class="disc-bar"><div class="disc-fill" style="width:{{ max($pct, $cat->portfolios_count > 0 ? 6 : 0) }}%"></div></div>
                                </div>
                            @empty
                                <div class="inbox-empty">No disciplines configured.</div>
                            @endforelse
                        </div>
                    </section>

                    <section class="panel-box">
                        <div class="panel-head">
                            <div class="panel-title">Studio Status</div>
                            <a href="{{ route('admin.settings') }}" class="panel-link">Settings →</a>
                        </div>
                        <div class="health-list">
                            <div class="health-row">
                                <span class="health-k">Availability</span>
                                <span class="health-v {{ ($settings['available'] ?? '1') === '1' ? 'on' : 'off' }}">
                                    {{ ($settings['available'] ?? '1') === '1' ? 'Open for Work' : 'Busy / Closed' }}
                                </span>
                            </div>
                            <div class="health-row">
                                <span class="health-k">Artwork Protection</span>
                                <span class="health-v {{ ($settings['protect_enabled'] ?? '1') === '1' ? 'on' : 'off' }}">
                                    {{ ($settings['protect_enabled'] ?? '1') === '1' ? 'Active' : 'Disabled' }}
                                </span>
                            </div>
                            <div class="health-row">
                                <span class="health-k">CV / Resume</span>
                                <span class="health-v {{ !empty($settings['cv_url']) ? 'on' : 'warn' }}">
                                    {{ !empty($settings['cv_url']) ? 'Uploaded' : 'Not set' }}
                                </span>
                            </div>
                            <div class="health-row">
                                <span class="health-k">Media Storage</span>
                                <span class="health-v on">{{ config('filesystems.disks.public.driver') === 's3' ? 'Supabase Cloud' : 'Local Disk' }}</span>
                            </div>
                        </div>
                    </section>

                    <section class="panel-box">
                        <div class="panel-head">
                            <div class="panel-title">Recent Inquiries</div>
                            <a href="{{ route('admin.messages.index') }}" class="panel-link">Inbox →</a>
                        </div>
                        <div class="inbox-list">
                            @forelse($recentMessages as $msg)
                                <a href="{{ route('admin.messages.index') }}" class="inbox-row">
                                    <div class="inbox-top">
                                        <span class="inbox-from">{{ $msg->name }}</span>
                                        <span class="inbox-time">{{ $msg->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <div class="inbox-snippet">{{ Str::limit($msg->message, 60) }}</div>
                                </a>
                            @empty
                                <div class="inbox-empty">Inbox clear — no inquiries yet.</div>
                            @endforelse
                        </div>
                    </section>

                </div>
            </div>

        </main>
    </div>
</div>
<script>
(function(){
    const el = document.getElementById('studioClock');
    if (!el) return;
    function tick(){
        const now = new Date();
        el.textContent = now.toLocaleString('en-GB', {
            timeZone: 'Asia/Jakarta', weekday: 'short', day: '2-digit',
            month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false
        }).replace(',', '') + ' WIB';
    }
    tick();
    setInterval(tick, 30000);
})();
</script>
</body>
</html>
