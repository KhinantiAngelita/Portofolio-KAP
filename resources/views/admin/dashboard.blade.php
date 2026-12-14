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
        .admin-content{ flex:1; padding:28px 32px 44px; max-width:1360px; }

        /* ── STUDIO HEADER ── */
        .dash-hero {
            display:flex; align-items:flex-end; justify-content:space-between;
            gap:20px; flex-wrap:wrap; margin-bottom:24px;
            padding-bottom:20px; border-bottom:1px solid var(--line);
        }
        .dash-meta-line {
            display:flex; align-items:center; gap:10px; flex-wrap:wrap;
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size:11px; font-weight:600; letter-spacing:0.10em;
            text-transform:uppercase; color:var(--cobalt); margin-bottom:6px;
        }
        .dash-clock { color:var(--soft); font-weight:500; }
        .dash-title {
            font-family:'Syne',sans-serif; font-size:clamp(26px, 2.6vw, 34px);
            font-weight:800; letter-spacing:-1.2px; line-height:1.05; color:var(--ink);
        }
        .dash-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .dash-btn {
            display:inline-flex; align-items:center; gap:7px;
            padding:10px 16px; border-radius:10px; font-size:13px; font-weight:600;
            text-decoration:none; transition:all 0.18s ease;
        }
        .dash-btn-primary {
            background:var(--ink); color:#FFFFFF; border:1px solid var(--ink);
            font-family:'Syne',sans-serif; font-weight:700;
        }
        .dash-btn-primary:hover { background:var(--cobalt); border-color:var(--cobalt); transform:translateY(-1px); }
        .dash-btn-outline {
            background:#FFFFFF; color:var(--ink); border:1px solid var(--line);
        }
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
            overflow:hidden; margin-bottom:24px;
        }
        .metric-cell {
            padding:20px 22px; border-right:1px solid var(--line);
            display:flex; flex-direction:column; gap:6px;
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
            font-family:'Syne',sans-serif; font-size:32px; font-weight:800;
            letter-spacing:-1.5px; line-height:1.05; color:var(--ink);
        }
        .metric-foot { font-size:12px; color:var(--soft); display:flex; align-items:center; gap:6px; }
        .metric-tag {
            display:inline-flex; align-items:center; padding:2px 7px; border-radius:6px;
            font-size:11px; font-weight:600;
        }
        .metric-tag.jade { background:rgba(57,169,117,0.12); color:#247B52; }
        .metric-tag.cobalt { background:rgba(46,103,200,0.10); color:#2E67C8; }
        .metric-tag.amber { background:rgba(243,154,64,0.14); color:#B46012; }

        /* ── MAIN WORKSPACE GRID ── */
        .workspace-grid { display:grid; grid-template-columns:minmax(0, 1.65fr) minmax(300px, 0.95fr); gap:20px; align-items:start; }
        .panel-box {
            background:#FFFFFF; border:1px solid var(--line); border-radius:12px;
            overflow:hidden;
        }
        .panel-head {
            display:flex; align-items:center; justify-content:space-between;
            padding:16px 20px; border-bottom:1px solid var(--line);
        }
        .panel-title {
            font-family:'Syne',sans-serif; font-size:14.5px; font-weight:800;
            letter-spacing:-0.3px; color:var(--ink);
        }
        .panel-link {
            font-size:12px; font-weight:600; color:var(--cobalt);
            text-decoration:none; display:inline-flex; align-items:center; gap:4px;
        }
        .panel-link:hover { text-decoration:underline; }

        /* ── VISUAL WORKS GRID ── */
        .works-visual-grid {
            display:grid; grid-template-columns:repeat(2, minmax(0, 1fr));
            gap:14px; padding:18px 20px 20px;
        }
        .work-tile {
            border:1px solid var(--line); border-radius:10px; overflow:hidden;
            background:#FAFBFD; transition:border-color 0.18s ease, transform 0.18s ease;
            display:flex; flex-direction:column;
        }
        .work-tile:hover { border-color:rgba(46,103,200,0.38); transform:translateY(-2px); }
        .work-tile-media {
            position:relative; aspect-ratio:16/10; background:#E9F0FA; overflow:hidden;
            display:flex; align-items:center; justify-content:center; color:var(--soft);
        }
        .work-tile-media img { width:100%; height:100%; object-fit:cover; display:block; }
        .work-tile-status {
            position:absolute; top:8px; left:8px;
            padding:3px 8px; border-radius:6px; font-size:10.5px; font-weight:700;
            backdrop-filter:blur(8px);
        }
        .work-tile-status.published { background:rgba(28,24,41,0.78); color:#FFFFFF; }
        .work-tile-status.draft { background:rgba(255,229,102,0.92); color:#1C1829; }
        .work-tile-body {
            padding:12px 13px; display:flex; align-items:center; justify-content:space-between; gap:10px;
        }
        .work-tile-info { min-width:0; }
        .work-tile-name {
            font-size:13px; font-weight:700; color:var(--ink);
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        }
        .work-tile-meta {
            font-size:11.5px; color:var(--soft); margin-top:2px;
        }
        .work-tile-edit {
            flex-shrink:0; width:30px; height:30px; border-radius:8px;
            border:1px solid var(--line); background:#FFFFFF; color:var(--mid);
            display:inline-flex; align-items:center; justify-content:center;
            text-decoration:none; font-size:13px; transition:all 0.15s ease;
        }
        .work-tile-edit:hover { border-color:var(--cobalt); color:var(--cobalt); }

        /* ── RIGHT RAIL ── */
        .rail-stack { display:flex; flex-direction:column; gap:18px; }
        .disc-list { padding:14px 20px 18px; display:flex; flex-direction:column; gap:14px; }
        .disc-item-top { display:flex; align-items:center; justify-content:space-between; font-size:12.5px; margin-bottom:6px; }
        .disc-name { font-weight:600; color:var(--ink); }
        .disc-count { font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace; font-size:11.5px; color:var(--soft); }
        .disc-bar { height:6px; border-radius:999px; background:rgba(28,24,41,0.07); overflow:hidden; }
        .disc-fill { height:100%; border-radius:999px; background:var(--cobalt); }

        .health-list { padding:10px 20px 14px; }
        .health-row {
            display:flex; align-items:center; justify-content:space-between;
            padding:10px 0; border-bottom:1px solid var(--line); font-size:12.5px;
        }
        .health-row:last-child { border-bottom:none; }
        .health-k { color:var(--mid); font-weight:500; }
        .health-v { font-weight:700; font-size:11.5px; padding:3px 9px; border-radius:6px; }
        .health-v.on { background:rgba(57,169,117,0.12); color:#247B52; }
        .health-v.off { background:rgba(28,24,41,0.07); color:var(--soft); }
        .health-v.warn { background:rgba(255,229,102,0.55); color:#5C4600; }

        .inbox-list { padding:8px 20px 14px; }
        .inbox-row {
            display:block; padding:10px 0; border-bottom:1px solid var(--line);
            text-decoration:none; color:inherit;
        }
        .inbox-row:last-child { border-bottom:none; }
        .inbox-top { display:flex; justify-content:space-between; gap:8px; margin-bottom:3px; }
        .inbox-from { font-size:12.5px; font-weight:700; color:var(--ink); }
        .inbox-time { font-size:11px; color:var(--soft); }
        .inbox-snippet { font-size:12px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .inbox-empty { padding:20px 0; text-align:center; font-size:12.5px; color:var(--soft); }

        /* ── LOWER FEATURE SUMMARY CARDS (MATCHING STUDIO OVERVIEW) ── */
        .modules-grid { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:20px; margin-top:20px; }
        .year-pills { display:flex; gap:6px; flex-wrap:wrap; padding:0 20px 14px; }
        .year-pill {
            font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
            font-size:11px; font-weight:600; padding:3px 9px; border-radius:6px;
            background:#F4F8FE; border:1px solid var(--line); color:var(--mid);
        }
        body.site-dark .year-pill { background:#0E111E; border-color:rgba(255,255,255,0.10); color:#CBD5E1; }

        /* ── DARK MODE FOR DASHBOARD ── */
        body.site-dark .dash-hero,
        body.site-dark .panel-head,
        body.site-dark .health-row,
        body.site-dark .inbox-row { border-color:rgba(255,255,255,0.09); }
        body.site-dark .dash-title,
        body.site-dark .metric-num,
        body.site-dark .panel-title,
        body.site-dark .work-tile-name,
        body.site-dark .disc-name,
        body.site-dark .inbox-from { color:#F4F7FC; }
        body.site-dark .metrics-strip,
        body.site-dark .panel-box { background:#15192B; border-color:rgba(255,255,255,0.10); }
        body.site-dark .metric-cell { border-right-color:rgba(255,255,255,0.09); }
        body.site-dark .metric-cell:hover { background:rgba(255,255,255,0.03); }
        body.site-dark .work-tile { background:#0E111E; border-color:rgba(255,255,255,0.09); }
        body.site-dark .work-tile:hover { border-color:#7CB4FF; }
        body.site-dark .work-tile-media { background:#1C2238; }
        body.site-dark .work-tile-edit,
        body.site-dark .dash-btn-outline,
        body.site-dark .dash-live-pill {
            background:#15192B; border-color:rgba(255,255,255,0.12); color:#CBD5E1;
        }
        body.site-dark .dash-btn-primary { background:#FFE566; border-color:#FFE566; color:#121524; }
        body.site-dark .dash-btn-primary:hover { background:#FFF099; border-color:#FFF099; }
        body.site-dark .disc-bar { background:rgba(255,255,255,0.08); }
        body.site-dark .disc-fill { background:#7CB4FF; }
        body.site-dark .health-k { color:#94A3B8; }
        body.site-dark .health-v.off { background:rgba(255,255,255,0.08); color:#94A3B8; }
        body.site-dark .dash-meta-line,
        body.site-dark .panel-link { color:#7CB4FF; }

        @media (max-width: 1120px) {
            .workspace-grid { grid-template-columns:1fr; }
            .modules-grid { grid-template-columns:1fr; }
            .metrics-strip { grid-template-columns:repeat(2, 1fr); }
            .metric-cell:nth-child(2) { border-right:none; }
            .metric-cell:nth-child(1), .metric-cell:nth-child(2) { border-bottom:1px solid var(--line); }
        }
        @media (max-width: 900px) {
            .admin-main { margin-left:0; }
            .admin-content { padding:20px; }
        }
        @media (max-width: 600px) {
            .works-visual-grid { grid-template-columns:1fr; }
            .metrics-strip { grid-template-columns:1fr; }
            .metric-cell { border-right:none; border-bottom:1px solid var(--line); }
            .metric-cell:last-child { border-bottom:none; }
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
                <a href="{{ route('admin.categories.index') }}" class="metric-cell">
                    <div class="metric-top"><span>Disciplines</span><span>03</span></div>
                    <div class="metric-num">{{ $stats['categories'] }}</div>
                    <div class="metric-foot">Active 3D studio tracks</div>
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

                {{-- Left: Visual Recent Works Gallery --}}
                <section class="panel-box">
                    <div class="panel-head">
                        <div class="panel-title">Recent Works</div>
                        <a href="{{ route('admin.portfolio.index') }}" class="panel-link">Manage all ({{ $stats['total'] }}) →</a>
                    </div>

                    @if($recentWorks->isNotEmpty())
                        <div class="works-visual-grid">
                            @foreach($recentWorks as $work)
                                <div class="work-tile">
                                    <div class="work-tile-media">
                                        @if($work->thumbnail_url)
                                            <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="{{ $work->title }}" loading="lazy" decoding="async">
                                        @else
                                            <x-icon :name="$work->category->icon ?? 'image'" :size="22" />
                                        @endif
                                        <span class="work-tile-status {{ $work->status }}">{{ $work->status === 'published' ? 'Published' : 'Draft' }}</span>
                                    </div>
                                    <div class="work-tile-body">
                                        <div class="work-tile-info">
                                            <div class="work-tile-name">{{ $work->title }}</div>
                                            <div class="work-tile-meta">{{ $work->category->name ?? 'Uncategorized' }} · {{ $work->year }}</div>
                                        </div>
                                        <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="work-tile-edit" title="Edit work">✎</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="padding:48px 24px;text-align:center;color:var(--soft);font-size:13.5px;">
                            No works published yet. <a href="{{ route('admin.portfolio.create') }}" style="color:var(--cobalt);font-weight:600;">Add your first work →</a>
                        </div>
                    @endif
                </section>

                {{-- Right Rail: Disciplines, Studio Status & Inbox --}}
                <div class="rail-stack">

                    {{-- Discipline Distribution --}}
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

                    {{-- Live Studio Status --}}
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

                    {{-- Latest Inbox --}}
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

            {{-- Feature Summary Cards (Learning Tracker, Certificates, Portfolio Health) --}}
            <div class="modules-grid">

                {{-- 1. Learning Tracker --}}
                <section class="panel-box">
                    <div class="panel-head">
                        <div class="panel-title">Learning Tracker</div>
                        <a href="{{ route('admin.learning.index') }}" class="panel-link">Open →</a>
                    </div>
                    <div class="disc-list">
                        @forelse($learningPlans as $plan)
                            @php
                                $tot  = max(1, (int) $plan->milestones_count);
                                $done = (int) $plan->completed_milestones_count;
                                $lpct = $plan->milestones_count > 0 ? round(($done / $tot) * 100) : 0;
                            @endphp
                            <a href="{{ route('admin.learning.show', $plan->id) }}" style="text-decoration:none;color:inherit;display:block;">
                                <div class="disc-item-top">
                                    <span class="disc-name">{{ Str::limit($plan->title, 28) }}</span>
                                    <span class="disc-count">{{ $done }}/{{ $plan->milestones_count }} ({{ $lpct }}%)</span>
                                </div>
                                <div class="disc-bar"><div class="disc-fill" style="width:{{ max($lpct, 4) }}%"></div></div>
                            </a>
                        @empty
                            <div class="inbox-empty">No learning plans yet. <a href="{{ route('admin.learning.index') }}" style="color:var(--cobalt);font-weight:600;">Start one →</a></div>
                        @endforelse
                    </div>
                </section>

                {{-- 2. Certificates & Credentials --}}
                <section class="panel-box">
                    <div class="panel-head">
                        <div class="panel-title">Certificates ({{ $stats['certificates'] }})</div>
                        <a href="{{ route('admin.certificates.index') }}" class="panel-link">Manage →</a>
                    </div>
                    <div class="inbox-list">
                        @forelse($recentCertificates as $cert)
                            <a href="{{ route('admin.certificates.index') }}" class="inbox-row">
                                <div class="inbox-top">
                                    <span class="inbox-from">{{ Str::limit($cert->title, 30) }}</span>
                                    <span class="inbox-time">{{ $cert->year ?? '' }}</span>
                                </div>
                                <div class="inbox-snippet">{{ $cert->issuer ?? 'Credential' }}</div>
                            </a>
                        @empty
                            <div class="inbox-empty">No certificates uploaded yet. <a href="{{ route('admin.certificates.index') }}" style="color:var(--cobalt);font-weight:600;">Add one →</a></div>
                        @endforelse
                    </div>
                </section>

                {{-- 3. Portfolio Content & Archive Audit --}}
                <section class="panel-box">
                    <div class="panel-head">
                        <div class="panel-title">Portfolio Audit</div>
                        <a href="{{ route('admin.portfolio.index') }}" class="panel-link">Review →</a>
                    </div>
                    <div class="health-list">
                        <div class="health-row">
                            <span class="health-k">Missing Description</span>
                            <span class="health-v {{ $contentAudit['missing_desc'] > 0 ? 'warn' : 'on' }}">
                                {{ $contentAudit['missing_desc'] > 0 ? $contentAudit['missing_desc'] . ' works' : 'All set' }}
                            </span>
                        </div>
                        <div class="health-row">
                            <span class="health-k">Missing Cover</span>
                            <span class="health-v {{ $contentAudit['missing_thumb'] > 0 ? 'warn' : 'on' }}">
                                {{ $contentAudit['missing_thumb'] > 0 ? $contentAudit['missing_thumb'] . ' works' : 'All set' }}
                            </span>
                        </div>
                        <div class="health-row">
                            <span class="health-k">Social Links</span>
                            @php
                                $socialSet = collect(['behance','dribbble','instagram','linkedin','github'])
                                    ->filter(fn($k) => !empty($settings[$k]) && $settings[$k] !== '#')->count();
                            @endphp
                            <span class="health-v {{ $socialSet >= 2 ? 'on' : 'warn' }}">{{ $socialSet }} / 5 linked</span>
                        </div>
                    </div>
                    @if(!empty($contentAudit['by_year']))
                        <div class="year-pills">
                            @foreach($contentAudit['by_year'] as $yr => $cnt)
                                <span class="year-pill">{{ $yr }}: {{ $cnt }}</span>
                            @endforeach
                        </div>
                    @endif
                </section>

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
