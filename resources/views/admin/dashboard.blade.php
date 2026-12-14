{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Kap. Admin</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --dark:#1C1829; --mid:#4A5268; --soft:#64708C;
            --cobalt:#2E67C8; --jade:#39A975; --amber:#D99B00;
            --line:rgba(28,24,41,0.10);
            --sidebar-w:256px;
        }
        body { font-family:'DM Sans',sans-serif; color:var(--dark); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:30px 32px 44px; max-width:1360px; }

        .page-header { margin-bottom:26px; }
        .page-title  { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--dark); margin-bottom:4px; }
        .page-subtitle{ font-size:14px; color:var(--soft); }

        /* ── 4 CLEAN MONOCHROME STAT CARDS ── */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:22px; }
        .stat-card {
            background:#FFFFFF; border-radius:12px; padding:20px 22px;
            border:1px solid var(--line); text-decoration:none; color:inherit;
            display:block; transition:border-color 0.18s, transform 0.18s;
        }
        .stat-card:hover { border-color:rgba(46,103,200,0.32); transform:translateY(-1px); }
        .stat-icon-wrap {
            width:38px; height:38px; border-radius:9px;
            background:#F4F8FE; border:1px solid rgba(28,24,41,0.09);
            color:var(--dark); display:flex; align-items:center; justify-content:center;
            margin-bottom:14px;
        }
        .stat-value { font-family:'Syne',sans-serif; font-size:32px; font-weight:800; letter-spacing:-1.5px; color:var(--dark); line-height:1; margin-bottom:5px; }
        .stat-label { font-size:13px; color:var(--soft); font-weight:500; }
        .stat-foot  { margin-top:10px; font-size:12px; color:var(--soft); }
        .stat-foot.up { color:var(--jade); font-weight:600; }
        .stat-foot.warn { color:var(--amber); font-weight:600; }

        /* ── MAIN 2-COL GRID (RECENT WORKS TABLE + RIGHT RAIL) ── */
        .main-grid { display:grid; grid-template-columns:1fr 340px; gap:18px; margin-bottom:20px; align-items:start; }
        .section-card { background:#FFFFFF; border-radius:12px; border:1px solid var(--line); overflow:hidden; }
        .section-head { padding:18px 22px 14px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid rgba(28,24,41,0.07); }
        .section-title  { font-family:'Syne',sans-serif; font-size:14.5px; font-weight:800; letter-spacing:-0.3px; color:var(--dark); }
        .section-action { font-size:12px; font-weight:600; color:var(--cobalt); text-decoration:none; }
        .section-action:hover { text-decoration:underline; }

        .works-table { width:100%; border-collapse:collapse; }
        .works-table th { font-size:10.5px; font-weight:600; letter-spacing:1.2px; text-transform:uppercase; color:var(--soft); padding:10px 22px; text-align:left; border-bottom:1px solid rgba(28,24,41,0.07); }
        .works-table td { padding:12px 22px; border-bottom:1px solid rgba(28,24,41,0.06); font-size:13.5px; color:var(--mid); vertical-align:middle; }
        .works-table tr:last-child td { border-bottom:none; }
        .works-table tbody tr:hover { background:rgba(46,103,200,0.03); }

        .work-thumb { width:44px; height:34px; border-radius:7px; background:#E9F0FA; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden; }
        .work-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
        .work-name-wrap { display:flex; align-items:center; gap:12px; }
        .work-title { font-weight:600; color:var(--dark); font-size:13.5px; }
        .work-desc  { font-size:12px; color:var(--soft); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:200px; }

        .cat-pill { display:inline-flex; font-size:11.5px; font-weight:600; padding:3px 10px; border-radius:999px; background:#F4F8FE; color:var(--cobalt); border:1px solid rgba(46,103,200,0.14); }
        .status-badge { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:600; color:var(--mid); }
        .status-badge::before { content:''; width:6px; height:6px; border-radius:50%; }
        .status-badge.published::before { background:var(--jade); }
        .status-badge.draft::before     { background:var(--amber); }

        .row-actions { display:flex; gap:6px; }
        .row-action-btn { width:28px; height:28px; border-radius:7px; border:1px solid var(--line); background:#FFFFFF; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:12px; color:var(--mid); text-decoration:none; transition:all 0.15s; }
        .row-action-btn:hover { border-color:var(--cobalt); color:var(--cobalt); }
        .row-action-btn.del:hover { border-color:rgba(224,80,112,0.35); color:#D0405A; }

        .cat-list { padding:10px 22px 18px; }
        .cat-row { display:flex; align-items:center; gap:12px; padding:10px 0; border-bottom:1px solid rgba(28,24,41,0.06); }
        .cat-row:last-child { border-bottom:none; }
        .cat-row-info { flex:1; min-width:0; }
        .cat-row-name { font-size:13px; font-weight:600; color:var(--dark); margin-bottom:5px; }
        .cat-bar-wrap { height:5px; border-radius:999px; background:rgba(28,24,41,0.07); overflow:hidden; }
        .cat-bar { height:100%; border-radius:999px; background:var(--cobalt); }
        .cat-row-count { font-family:'Syne',sans-serif; font-size:13.5px; font-weight:800; color:var(--dark); flex-shrink:0; }

        .quick-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:10px; padding:16px 20px 20px; }
        .quick-btn { display:flex; flex-direction:column; align-items:flex-start; gap:5px; padding:14px; border-radius:10px; border:1px solid var(--line); background:#F8FAFE; text-decoration:none; transition:all 0.18s; }
        .quick-btn:hover { background:#FFFFFF; border-color:var(--cobalt); transform:translateY(-1px); }
        .quick-btn-icon  { color:var(--dark); }
        .quick-btn-label { font-family:'Syne',sans-serif; font-size:12.5px; font-weight:700; color:var(--dark); }
        .quick-btn-sub   { font-size:11.5px; color:var(--soft); }

        /* ── FEATURE SUMMARY CARDS (LEARNING, CERTIFICATES, MESSAGES) ── */
        .summary-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:18px; }
        .summary-body { padding:14px 22px 18px; }
        .summary-item { padding:9px 0; border-bottom:1px solid rgba(28,24,41,0.06); display:flex; flex-direction:column; gap:5px; text-decoration:none; color:inherit; }
        .summary-item:last-child { border-bottom:none; }
        .summary-item-top { display:flex; justify-content:space-between; align-items:baseline; gap:8px; font-size:13px; }
        .summary-name { font-weight:600; color:var(--dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .summary-meta { font-size:11.5px; color:var(--soft); flex-shrink:0; }
        .summary-snippet { font-size:12px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .summary-empty { padding:18px 0; font-size:13px; color:var(--soft); text-align:center; }

        /* ── DARK MODE ── */
        body.site-dark .page-title,
        body.site-dark .stat-value,
        body.site-dark .section-title,
        body.site-dark .work-title,
        body.site-dark .cat-row-name,
        body.site-dark .cat-row-count,
        body.site-dark .quick-btn-label,
        body.site-dark .summary-name { color:#F4F7FC; }
        body.site-dark .section-head,
        body.site-dark .works-table th,
        body.site-dark .works-table td,
        body.site-dark .cat-row,
        body.site-dark .summary-item { border-color:rgba(255,255,255,0.08); }
        body.site-dark .cat-pill { background:rgba(124,180,255,0.12); color:#7CB4FF; border-color:rgba(124,180,255,0.2); }
        body.site-dark .cat-bar-wrap { background:rgba(255,255,255,0.08); }
        body.site-dark .cat-bar { background:#7CB4FF; }
        body.site-dark .row-action-btn { background:#0E111E; border-color:rgba(255,255,255,0.12); color:#CBD5E1; }
        body.site-dark .quick-btn-icon { color:#F4F7FC; }
        body.site-dark .section-action { color:#7CB4FF; }

        @media (max-width:1200px) { .stats-grid{grid-template-columns:repeat(2,1fr)} .main-grid{grid-template-columns:1fr} .summary-grid{grid-template-columns:1fr} }
        @media (max-width:900px)  { .admin-main{margin-left:0} .admin-content{padding:20px} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Dashboard'])
        <main class="admin-content">

            <div class="page-header">
                <h1 class="page-title">Good {{ now()->setTimezone('Asia/Jakarta')->hour < 12 ? 'morning' : (now()->setTimezone('Asia/Jakarta')->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', $settings['name'] ?? Auth::user()->name ?? 'Admin')[0] }}</h1>
                <p class="page-subtitle">Here's an overview of your portfolio, learning progress, and studio activity.</p>
            </div>

            {{-- 4 Clean Monochrome Stat Cards --}}
            <div class="stats-grid">
                <a href="{{ route('admin.portfolio.index') }}" class="stat-card">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Works</div>
                    <div class="stat-foot up">{{ $stats['published'] }} published</div>
                </a>
                <a href="{{ route('admin.portfolio.index') }}" class="stat-card">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
                    <div class="stat-value">{{ $stats['featured'] }}</div>
                    <div class="stat-label">Featured</div>
                    <div class="stat-foot">Shown on homepage</div>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="stat-card">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></div>
                    <div class="stat-value">{{ $stats['categories'] }}</div>
                    <div class="stat-label">Categories</div>
                    <div class="stat-foot up">All active</div>
                </a>
                <a href="{{ route('admin.portfolio.index', ['status' => 'draft']) }}" class="stat-card">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></div>
                    <div class="stat-value">{{ $stats['drafts'] }}</div>
                    <div class="stat-label">Drafts</div>
                    <div class="stat-foot {{ $stats['drafts'] > 0 ? 'warn' : 'up' }}">{{ $stats['drafts'] > 0 ? 'Needs attention' : 'All published' }}</div>
                </a>
            </div>

            {{-- Main Row: Recent Works Table + Right Column (By Category & Quick Actions) --}}
            <div class="main-grid">
                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Recent Works</div>
                        <a href="{{ route('admin.portfolio.index') }}" class="section-action">View all →</a>
                    </div>
                    <table class="works-table">
                        <thead><tr><th>Work</th><th>Category</th><th>Year</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse($recentWorks->take(5) as $work)
                            <tr>
                                <td>
                                    <div class="work-name-wrap">
                                        <div class="work-thumb">
                                            @if($work->thumbnail_url)
                                                <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="" loading="lazy" decoding="async">
                                            @else
                                                <x-icon :name="$work->category->icon ?? 'image'" :size="15" />
                                            @endif
                                        </div>
                                        <div>
                                            <div class="work-title">{{ Str::limit($work->title, 30) }}</div>
                                            @if($work->description)
                                                <div class="work-desc">{{ Str::limit($work->description, 44) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="cat-pill">{{ $work->category->name ?? '—' }}</span></td>
                                <td>{{ $work->year }}</td>
                                <td><span class="status-badge {{ $work->status }}">{{ ucfirst($work->status) }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="row-action-btn" title="Edit">✎</a>
                                        <form method="POST" action="{{ route('admin.portfolio.destroy', $work->id) }}" onsubmit="return confirm('Delete this work?')" style="margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="row-action-btn del" title="Delete">✕</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="text-align:center;padding:36px;color:var(--soft);">No works yet — <a href="{{ route('admin.portfolio.create') }}" style="color:var(--cobalt);font-weight:600;">add your first work</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;flex-direction:column;gap:18px;">
                    <div class="section-card">
                        <div class="section-head">
                            <div class="section-title">By Category</div>
                            <a href="{{ route('admin.categories.index') }}" class="section-action">Manage →</a>
                        </div>
                        <div class="cat-list">
                            @php $maxCount = $categoryStats->max('portfolios_count') ?: 1; @endphp
                            @foreach($categoryStats as $cat)
                            @php $pct = round(($cat->portfolios_count / $maxCount) * 100); @endphp
                            <div class="cat-row">
                                <div class="cat-row-info">
                                    <div class="cat-row-name">{{ $cat->name }}</div>
                                    <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ $pct }}%"></div></div>
                                </div>
                                <div class="cat-row-count">{{ $cat->portfolios_count }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="section-head"><div class="section-title">Quick Actions</div></div>
                        <div class="quick-grid">
                            <a href="{{ route('admin.portfolio.create') }}" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></span>
                                <span class="quick-btn-label">Add Work</span>
                                <span class="quick-btn-sub">Single project</span>
                            </a>
                            <a href="{{ route('admin.portfolio.bulk') }}" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg></span>
                                <span class="quick-btn-label">Bulk Upload</span>
                                <span class="quick-btn-sub">Multiple images</span>
                            </a>
                            <a href="{{ route('admin.settings') }}" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
                                <span class="quick-btn-label">Settings</span>
                                <span class="quick-btn-sub">Profile &amp; Guard</span>
                            </a>
                            <a href="{{ route('landing.index') }}" target="_blank" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
                                <span class="quick-btn-label">View Site</span>
                                <span class="quick-btn-sub">Public portfolio</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Feature Summary Cards (Learning Tracker, Messages, Certificates & Settings) --}}
            <div class="summary-grid">

                {{-- 1. Learning Tracker Summary --}}
                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Learning Tracker</div>
                        <a href="{{ route('admin.learning.index') }}" class="section-action">Open →</a>
                    </div>
                    <div class="summary-body">
                        @forelse($learningPlans as $plan)
                            @php
                                $tot = max(1, (int) $plan->milestones_count);
                                $done = (int) $plan->completed_milestones_count;
                                $lpct = $plan->milestones_count > 0 ? round(($done / $tot) * 100) : 0;
                            @endphp
                            <a href="{{ route('admin.learning.show', $plan->id) }}" class="summary-item">
                                <div class="summary-item-top">
                                    <span class="summary-name">{{ $plan->title }}</span>
                                    <span class="summary-meta">{{ $lpct }}%</span>
                                </div>
                                <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ max($lpct, 4) }}%"></div></div>
                            </a>
                        @empty
                            <div class="summary-empty">No learning plans yet. <a href="{{ route('admin.learning.index') }}" style="color:var(--cobalt);font-weight:600;">Start one →</a></div>
                        @endforelse
                    </div>
                </div>

                {{-- 2. Messages / Inbox Summary --}}
                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Messages ({{ $stats['unread_messages'] }} unread)</div>
                        <a href="{{ route('admin.messages.index') }}" class="section-action">Inbox →</a>
                    </div>
                    <div class="summary-body">
                        @forelse($recentMessages as $msg)
                            <a href="{{ route('admin.messages.index') }}" class="summary-item">
                                <div class="summary-item-top">
                                    <span class="summary-name">{{ $msg->name }}</span>
                                    <span class="summary-meta">{{ $msg->created_at?->diffForHumans() }}</span>
                                </div>
                                <div class="summary-snippet">{{ $msg->message }}</div>
                            </a>
                        @empty
                            <div class="summary-empty">No messages yet — all clear.</div>
                        @endforelse
                    </div>
                </div>

                {{-- 3. Certificates & Profile Summary --}}
                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Studio &amp; Credentials</div>
                        <a href="{{ route('admin.settings') }}" class="section-action">Settings →</a>
                    </div>
                    <div class="summary-body">
                        <a href="{{ route('admin.certificates.index') }}" class="summary-item">
                            <div class="summary-item-top">
                                <span class="summary-name">Certificates</span>
                                <span class="summary-meta">{{ $stats['certificates'] }} saved</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-item">
                            <div class="summary-item-top">
                                <span class="summary-name">CV / Resume</span>
                                <span class="summary-meta">{{ !empty($settings['cv_url']) ? 'Uploaded' : 'Not uploaded' }}</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-item">
                            <div class="summary-item-top">
                                <span class="summary-name">Artwork Protection</span>
                                <span class="summary-meta">{{ ($settings['protect_enabled'] ?? '1') === '1' ? 'Active' : 'Off' }}</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-item">
                            <div class="summary-item-top">
                                <span class="summary-name">Availability</span>
                                <span class="summary-meta">{{ ($settings['available'] ?? '1') === '1' ? 'Open for Work' : 'Busy' }}</span>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>
</body>
</html>
