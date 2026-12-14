{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --blue:#C6DEFF; --purple:#C6DEFF; --pink:#FFE566; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F4F8FE; --grad-main:linear-gradient(135deg,#2E67C8,#4A89EB);
            --sidebar-w:260px;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--dark); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:32px; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        .page-header { margin-bottom:32px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both; }
        .page-eyebrow{ font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--soft); margin-bottom:8px; display:flex; align-items:center; gap:8px; }
        .page-eyebrow::before{ content:''; width:20px; height:1px; background:linear-gradient(90deg,#2E67C8,transparent); }
        .page-title  { font-family:'Syne',sans-serif; font-size:30px; font-weight:800; letter-spacing:-1px; color:var(--dark); margin-bottom:4px; }
        .page-subtitle{ font-size:14px; color:var(--soft); }

        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
        .stat-card { background:white; border-radius:20px; padding:24px; border:1px solid rgba(46,103,200,0.1); position:relative; overflow:hidden; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both; transition:transform 0.2s,box-shadow 0.2s; }
        .stat-card:hover { transform:translateY(-3px); box-shadow:0 12px 32px rgba(46,103,200,0.12); }
        .stat-card:nth-child(1){animation-delay:0.05s} .stat-card:nth-child(2){animation-delay:0.10s} .stat-card:nth-child(3){animation-delay:0.15s} .stat-card:nth-child(4){animation-delay:0.20s}
        .stat-card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; border-radius:16px 16px 0 0; }
        .stat-card.blue::before   { background:#9BC2F5; }
        .stat-card.purple::before { background:#B49EF0; }
        .stat-card.pink::before   { background:#F2B6D2; }
        .stat-card.orange::before { background:#F6BC8E; }
        .stat-icon-wrap { width:44px; height:44px; border-radius:13px; display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:16px; }
        .stat-card.blue .stat-icon-wrap   { background:rgba(198,222,255,0.4); }
        .stat-card.purple .stat-icon-wrap { background:rgba(221,208,255,0.4); }
        .stat-card.pink .stat-icon-wrap   { background:rgba(255,214,236,0.4); }
        .stat-card.orange .stat-icon-wrap { background:rgba(255,227,200,0.4); }
        .stat-value { font-family:'Syne',sans-serif; font-size:34px; font-weight:800; letter-spacing:-2px; color:var(--dark); line-height:1; margin-bottom:4px; }
        .stat-label { font-size:13px; color:var(--soft); font-weight:500; }
        .stat-change { margin-top:12px; font-size:12px; display:flex; align-items:center; gap:5px; }
        .stat-change.up      { color:#4CAF72; } .stat-change.neutral { color:var(--soft); } .stat-change.warn { color:#E0A040; }
        .stat-change-dot { width:16px; height:16px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:10px; }
        .stat-change.up .stat-change-dot      { background:rgba(76,175,114,0.12); }
        .stat-change.neutral .stat-change-dot { background:rgba(138,127,168,0.12); }
        .stat-change.warn .stat-change-dot    { background:rgba(224,160,64,0.12); }

        .main-grid { display:grid; grid-template-columns:1fr 340px; gap:20px; margin-bottom:24px; }
        .section-card { background:white; border-radius:20px; border:1px solid rgba(46,103,200,0.1); overflow:hidden; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.25s both; }
        .section-card.delay-2 { animation-delay:0.3s; }
        .section-head { padding:22px 24px 0; display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; }
        .section-title  { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; letter-spacing:-0.3px; color:var(--dark); }
        .section-action { font-size:12px; font-weight:600; color:#2E67C8; text-decoration:none; display:flex; align-items:center; gap:4px; transition:gap 0.2s; }
        .section-action:hover { gap:7px; }

        .works-table { width:100%; border-collapse:collapse; }
        .works-table th { font-size:10px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--soft); padding:10px 24px; text-align:left; border-bottom:1px solid rgba(46,103,200,0.08); }
        .works-table td { padding:14px 24px; border-bottom:1px solid rgba(46,103,200,0.06); font-size:13.5px; color:var(--mid); vertical-align:middle; }
        .works-table tr:last-child td { border-bottom:none; }
        .works-table tbody tr { transition:background 0.15s; }
        .works-table tbody tr:hover { background:rgba(46,103,200,0.03); }

        .work-thumb { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; overflow:hidden; }
        .work-thumb img { width:100%; height:100%; object-fit:cover; }
        .work-name-wrap { display:flex; align-items:center; gap:12px; }
        .work-title { font-weight:600; color:var(--dark); font-size:13.5px; }
        .work-desc  { font-size:12px; color:var(--soft); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px; }

        .cat-pill { display:inline-flex; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; }
        .cat-pill.graphic{ background:rgba(198,222,255,0.5); color:#3A7ACC; } .cat-pill.motion { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .cat-pill.video  { background:rgba(255,214,236,0.5); color:#CC5A8C; } .cat-pill.uiux   { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .cat-pill.webdev { background:rgba(200,245,220,0.5); color:#3A8C5A; } .cat-pill.default{ background:rgba(221,208,255,0.5); color:#7A5ACC; }

        .status-badge { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; }
        .status-badge::before { content:''; width:5px; height:5px; border-radius:50%; }
        .status-badge.published { background:rgba(76,175,114,0.1); color:#3A8A5A; } .status-badge.published::before { background:#4CAF72; }
        .status-badge.draft     { background:rgba(46,103,200,0.1); color:#7A5ACC; } .status-badge.draft::before     { background:#2E67C8; }

        .row-actions { display:flex; gap:6px; opacity:0; transition:opacity 0.2s; }
        .works-table tbody tr:hover .row-actions { opacity:1; }
        .row-action-btn { width:30px; height:30px; border-radius:8px; border:1px solid rgba(46,103,200,0.15); background:none; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:13px; color:var(--mid); text-decoration:none; transition:all 0.15s; }
        .row-action-btn:hover { background:rgba(46,103,200,0.08); border-color:rgba(46,103,200,0.3); color:var(--dark); }
        .row-action-btn.del:hover { background:rgba(255,100,100,0.07); border-color:rgba(255,100,100,0.2); color:#D0405A; }

        .cat-list { padding:0 24px 24px; }
        .cat-row { display:flex; align-items:center; gap:12px; padding:12px 0; border-bottom:1px solid rgba(46,103,200,0.06); }
        .cat-row:last-child { border-bottom:none; }
        .cat-row-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0; }
        .cat-row-info { flex:1; min-width:0; }
        .cat-row-name { font-size:13px; font-weight:600; color:var(--dark); margin-bottom:5px; }
        .cat-bar-wrap { height:5px; border-radius:100px; background:rgba(46,103,200,0.1); overflow:hidden; }
        .cat-bar { height:100%; border-radius:100px; }
        .cat-row-count { font-family:'Syne',sans-serif; font-size:14px; font-weight:800; color:var(--dark); flex-shrink:0; }

        .quick-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; padding:0 24px 24px; }
        .quick-btn { display:flex; flex-direction:column; align-items:flex-start; gap:6px; padding:16px; border-radius:14px; border:1.5px dashed rgba(46,103,200,0.2); background:rgba(46,103,200,0.03); cursor:pointer; transition:all 0.2s; text-decoration:none; }
        .quick-btn:hover { background:rgba(46,103,200,0.07); border-color:rgba(46,103,200,0.35); transform:translateY(-2px); }
        .quick-btn-icon  { font-size:20px; }
        .quick-btn-label { font-family:'Syne',sans-serif; font-size:12px; font-weight:700; color:var(--dark); }
        .quick-btn-sub   { font-size:11px; color:var(--soft); }
        .empty-row td    { text-align:center; padding:40px; color:var(--soft); font-size:13px; }
        .summary-grid    { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .summary-list    { padding:0 24px 20px; }
        .summary-row     { display:flex; flex-direction:column; gap:5px; padding:11px 0; border-bottom:1px solid rgba(46,103,200,0.06); text-decoration:none; color:inherit; }
        .summary-row:last-child { border-bottom:none; }
        .summary-row-top { display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:13px; }
        .summary-row-name { font-weight:600; color:var(--dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .summary-row-meta { font-size:11.5px; color:var(--soft); flex-shrink:0; }
        .summary-row-sub  { font-size:12px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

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
                <div class="page-eyebrow">Overview</div>
                <h1 class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', Auth::user()->name ?? 'Admin')[0] }}</h1>
                <p class="page-subtitle">Here's what's happening with your portfolio today.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon-wrap"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></div>
                    <div class="stat-value" data-target="{{ $stats['total'] }}">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Works</div>
                    <div class="stat-change {{ $stats['published'] > 0 ? 'up' : 'neutral' }}">
                        <span class="stat-change-dot">{{ $stats['published'] > 0 ? '↑' : '→' }}</span>
                        {{ $stats['published'] }} published
                    </div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon-wrap"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>
                    <div class="stat-value" data-target="{{ $stats['featured'] }}">{{ $stats['featured'] }}</div>
                    <div class="stat-label">Featured</div>
                    <div class="stat-change neutral"><span class="stat-change-dot">→</span>Shown on homepage</div>
                </div>
                <div class="stat-card pink">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></div>
                    <div class="stat-value" data-target="{{ $stats['categories'] }}">{{ $stats['categories'] }}</div>
                    <div class="stat-label">Categories</div>
                    <div class="stat-change up"><span class="stat-change-dot">→</span>All active</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon-wrap"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></div>
                    <div class="stat-value" data-target="{{ $stats['drafts'] }}">{{ $stats['drafts'] }}</div>
                    <div class="stat-label">Drafts</div>
                    <div class="stat-change {{ $stats['drafts'] > 0 ? 'warn' : 'up' }}">
                        <span class="stat-change-dot">{{ $stats['drafts'] > 0 ? '!' : '✓' }}</span>
                        {{ $stats['drafts'] > 0 ? 'Needs attention' : 'All published' }}
                    </div>
                </div>
            </div>

            <div class="main-grid">

                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Recent Works</div>
                        <a href="{{ route('admin.portfolio.index') }}" class="section-action">View all →</a>
                    </div>
                    <table class="works-table">
                        <thead><tr><th>Work</th><th>Category</th><th>Year</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse($recentWorks as $work)
                            @php
                                $catSlug = $work->category->slug ?? 'default';
                                $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];
                                $css     = $slugMap[$catSlug] ?? 'default';
                                $bgMap   = ['graphic'=>'rgba(198,222,255,0.3)','motion'=>'rgba(221,208,255,0.3)','video'=>'rgba(255,214,236,0.3)','uiux'=>'rgba(255,227,200,0.3)','webdev'=>'rgba(200,245,220,0.3)','default'=>'rgba(221,208,255,0.3)'];
                            @endphp
                            <tr>
                                <td>
                                    <div class="work-name-wrap">
                                        <div class="work-thumb" style="background:{{ $bgMap[$css] }}">
                                            @if($work->thumbnail_url)
                                                <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="" loading="lazy" decoding="async">
                                            @else
                                                <x-icon :name="$work->category->icon ?? 'image'" :size="16" />
                                            @endif
                                        </div>
                                        <div>
                                            <div class="work-title">{{ Str::limit($work->title, 28) }}</div>
                                            <div class="work-desc">{{ Str::limit($work->description, 42) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="cat-pill {{ $css }}">{{ $work->category->name ?? '—' }}</span></td>
                                <td>{{ $work->year }}</td>
                                <td><span class="status-badge {{ $work->status }}">{{ ucfirst($work->status) }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="row-action-btn" title="Edit">✏</a>
                                        <form method="POST" action="{{ route('admin.portfolio.destroy', $work->id) }}" onsubmit="return confirm('Delete this work?')" style="margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="row-action-btn del" title="Delete">✕</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="5">No works yet — <a href="{{ route('admin.portfolio.create') }}" style="color:#2E67C8;">add your first work</a></td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;flex-direction:column;gap:20px;">
                    <div class="section-card delay-2">
                        <div class="section-head"><div class="section-title">By Category</div></div>
                        <div class="cat-list">
                            @php $maxCount = $categoryStats->max('portfolios_count') ?: 1; @endphp
                            @forelse($categoryStats as $i => $cat)
                            @php
                                $colors=['rgba(198,222,255,0.4)','rgba(255,214,236,0.4)','rgba(221,208,255,0.4)','rgba(255,227,200,0.4)','rgba(200,245,220,0.4)'];
                                $bars  =['linear-gradient(90deg,#7EB8FF,#C6DEFF)','linear-gradient(90deg,#4A89EB,#FFE566)','linear-gradient(90deg,#2E67C8,#C6DEFF)','linear-gradient(90deg,#FFA870,#FFE3C8)','linear-gradient(90deg,#7AE0A0,#C8F5DC)'];
                                $pct   = round(($cat->portfolios_count / $maxCount) * 100);
                            @endphp
                            <div class="cat-row">
                                <div class="cat-row-icon" style="background:{{ $colors[$i % 5] }}"><x-icon :name="$cat->icon ?? 'folder'" :size="16" /></div>
                                <div class="cat-row-info">
                                    <div class="cat-row-name">{{ $cat->name }}</div>
                                    <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ $pct }}%;background:{{ $bars[$i % 5] }}"></div></div>
                                </div>
                                <div class="cat-row-count">{{ $cat->portfolios_count }}</div>
                            </div>
                            @empty
                            <div style="padding:20px;text-align:center;font-size:13px;color:var(--soft);">No categories yet.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="section-card delay-2">
                        <div class="section-head"><div class="section-title">Quick Actions</div></div>
                        <div class="quick-grid">
                            <a href="{{ route('admin.portfolio.create') }}" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></span>
                                <span class="quick-btn-label">Add Work</span>
                                <span class="quick-btn-sub">New item</span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></span>
                                <span class="quick-btn-label">Categories</span>
                                <span class="quick-btn-sub">Manage</span>
                            </a>
                            <a href="{{ route('admin.portfolio.index') }}?status=draft" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></span>
                                <span class="quick-btn-label">Drafts</span>
                                <span class="quick-btn-sub">{{ $stats['drafts'] }} pending</span>
                            </a>
                            <a href="{{ route('landing.index') }}" target="_blank" class="quick-btn">
                                <span class="quick-btn-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
                                <span class="quick-btn-label">View Site</span>
                                <span class="quick-btn-sub">Public portfolio</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rangkuman Fitur & Menu Lainnya --}}
            <div class="summary-grid">
                <div class="section-card delay-2">
                    <div class="section-head">
                        <div class="section-title">Learning Tracker</div>
                        <a href="{{ route('admin.learning.index') }}" class="section-action">Open →</a>
                    </div>
                    <div class="summary-list">
                        @forelse($learningPlans as $plan)
                            @php
                                $tot  = max(1, (int) $plan->milestones_count);
                                $done = (int) $plan->completed_milestones_count;
                                $lpct = $plan->milestones_count > 0 ? round(($done / $tot) * 100) : 0;
                            @endphp
                            <a href="{{ route('admin.learning.show', $plan->id) }}" class="summary-row">
                                <div class="summary-row-top">
                                    <span class="summary-row-name">{{ $plan->title }}</span>
                                    <span class="summary-row-meta">{{ $lpct }}%</span>
                                </div>
                                <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ max($lpct, 4) }}%;background:linear-gradient(90deg,#2E67C8,#4A89EB)"></div></div>
                            </a>
                        @empty
                            <div style="padding:18px 0;text-align:center;font-size:13px;color:var(--soft);">No learning plans yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="section-card delay-2">
                    <div class="section-head">
                        <div class="section-title">Messages ({{ $stats['unread_messages'] ?? 0 }} unread)</div>
                        <a href="{{ route('admin.messages.index') }}" class="section-action">Inbox →</a>
                    </div>
                    <div class="summary-list">
                        @forelse($recentMessages as $msg)
                            <a href="{{ route('admin.messages.index') }}" class="summary-row">
                                <div class="summary-row-top">
                                    <span class="summary-row-name">{{ $msg->name }}</span>
                                    <span class="summary-row-meta">{{ $msg->created_at?->diffForHumans() }}</span>
                                </div>
                                <div class="summary-row-sub">{{ Str::limit($msg->message, 55) }}</div>
                            </a>
                        @empty
                            <div style="padding:18px 0;text-align:center;font-size:13px;color:var(--soft);">No messages yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="section-card delay-2">
                    <div class="section-head">
                        <div class="section-title">Certificates &amp; Studio</div>
                        <a href="{{ route('admin.settings') }}" class="section-action">Settings →</a>
                    </div>
                    <div class="summary-list">
                        <a href="{{ route('admin.certificates.index') }}" class="summary-row">
                            <div class="summary-row-top">
                                <span class="summary-row-name">Certificates</span>
                                <span class="summary-row-meta">{{ $stats['certificates'] ?? 0 }} saved</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-row">
                            <div class="summary-row-top">
                                <span class="summary-row-name">CV / Resume</span>
                                <span class="summary-row-meta">{{ !empty($settings['cv_url']) ? 'Uploaded' : 'Not set' }}</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-row">
                            <div class="summary-row-top">
                                <span class="summary-row-name">Artwork Protection</span>
                                <span class="summary-row-meta">{{ ($settings['protect_enabled'] ?? '1') === '1' ? 'Active' : 'Off' }}</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>
<script>
document.querySelectorAll('.stat-value[data-target]').forEach(el=>{
    const target=parseInt(el.dataset.target)||0;
    if(target===0) return;
    let current=0;
    const step=Math.max(1,Math.ceil(target/25));
    const timer=setInterval(()=>{ current=Math.min(current+step,target); el.textContent=current; if(current>=target) clearInterval(timer); },40);
});
</script>
</body>
</html>