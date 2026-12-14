{{-- resources/views/admin/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Kap.</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --ink:#18181B; --mid:#52525B; --soft:#71717A;
            --cobalt:#2E67C8; --border:#E4E7EC; --surface:#FFFFFF; --muted:#F6F7F9;
            --sidebar-w:256px;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--muted); color:var(--ink); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:28px 32px 44px; max-width:1320px; }

        /* ── PLAIN REAL HEADER (NO AI GREETING CLICHÉ) ── */
        .page-header { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:24px; }
        .page-title  { font-family:'Syne',sans-serif; font-size:24px; font-weight:800; letter-spacing:-0.6px; color:var(--ink); }
        .page-subtitle { font-size:13px; color:var(--soft); margin-top:2px; }
        .head-actions { display:flex; align-items:center; gap:8px; }
        .btn-flat {
            display:inline-flex; align-items:center; gap:6px;
            padding:8px 14px; border-radius:8px; font-size:13px; font-weight:600;
            text-decoration:none; border:1px solid var(--border); background:var(--surface); color:var(--ink);
            transition:border-color 0.15s, background 0.15s;
        }
        .btn-flat:hover { border-color:#A1A1AA; }
        .btn-flat.primary { background:var(--ink); border-color:var(--ink); color:#FFFFFF; }
        .btn-flat.primary:hover { background:var(--cobalt); border-color:var(--cobalt); }

        /* ── 4 FLAT PRECISION STAT CARDS ── */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:20px; }
        .stat-card {
            background:var(--surface); border-radius:10px; padding:18px 20px;
            border:1px solid var(--border); text-decoration:none; color:inherit; display:block;
            transition:border-color 0.15s;
        }
        .stat-card:hover { border-color:#A1A1AA; }
        .stat-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
        .stat-label { font-size:12.5px; font-weight:500; color:var(--soft); }
        .stat-value { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; font-variant-numeric:tabular-nums; color:var(--ink); line-height:1.1; }
        .stat-note  { font-size:12px; color:var(--soft); margin-top:6px; }

        /* ── MAIN 2-COL GRID ── */
        .main-grid { display:grid; grid-template-columns:1fr 330px; gap:16px; margin-bottom:16px; align-items:stretch; }
        .main-grid > .section-card { display:flex; flex-direction:column; height:100%; }
        .section-card { background:var(--surface); border-radius:10px; border:1px solid var(--border); overflow:hidden; }
        .section-head { padding:14px 20px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid var(--border); }
        .section-title  { font-size:13.5px; font-weight:700; color:var(--ink); }
        .section-action { font-size:12px; font-weight:600; color:var(--soft); text-decoration:none; }
        .section-action:hover { color:var(--ink); }

        .works-table { width:100%; border-collapse:collapse; }
        .works-table th { font-size:11px; font-weight:600; color:var(--soft); padding:9px 20px; text-align:left; border-bottom:1px solid var(--border); background:#FAFAFB; }
        .works-table td { padding:11px 20px; border-bottom:1px solid #F1F3F5; font-size:13px; color:var(--mid); vertical-align:middle; }
        .works-table tr:last-child td { border-bottom:none; }
        .works-table tbody tr:hover { background:#FAFAFB; }

        .work-thumb { width:44px; height:32px; border-radius:6px; background:#F1F3F5; display:flex; align-items:center; justify-content:center; flex-shrink:0; overflow:hidden; border:1px solid var(--border); }
        .work-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
        .work-name-wrap { display:flex; align-items:center; gap:12px; }
        .work-title { font-weight:600; color:var(--ink); font-size:13px; }
        .work-desc  { font-size:12px; color:var(--soft); margin-top:1px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:210px; }

        .cat-tag { display:inline-block; font-size:11.5px; font-weight:500; padding:2px 8px; border-radius:6px; background:var(--muted); color:var(--mid); border:1px solid var(--border); }
        .status-txt { display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:500; color:var(--mid); }
        .status-dot { width:6px; height:6px; border-radius:50%; background:#16A34A; }
        .status-dot.draft { background:#D97706; }

        .row-actions { display:flex; gap:6px; justify-content:flex-end; }
        .row-btn {
            padding:4px 9px; border-radius:6px; border:1px solid var(--border); background:var(--surface);
            font-size:11.5px; font-weight:600; color:var(--mid); text-decoration:none; cursor:pointer;
        }
        .row-btn:hover { border-color:#A1A1AA; color:var(--ink); }
        .row-btn.del:hover { border-color:#FCA5A5; color:#DC2626; }

        /* ── BY CATEGORY & QUICK LINKS ── */
        .list-pad { padding:6px 20px 14px; }
        .cat-row { padding:10px 0; border-bottom:1px solid #F1F3F5; }
        .cat-row:last-child { border-bottom:none; }
        .cat-row-top { display:flex; justify-content:space-between; font-size:12.5px; margin-bottom:6px; }
        .cat-row-name { font-weight:600; color:var(--ink); }
        .cat-row-count { font-variant-numeric:tabular-nums; color:var(--soft); }
        .cat-bar-wrap { height:4px; border-radius:999px; background:#EEF0F3; overflow:hidden; }
        .cat-bar { height:100%; border-radius:999px; background:var(--ink); }

        .quick-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:8px; padding:14px 16px 16px; }
        .quick-btn {
            display:flex; flex-direction:column; gap:2px; padding:11px 12px;
            border-radius:8px; border:1px solid var(--border); background:#FAFAFB;
            text-decoration:none; transition:border-color 0.15s, background 0.15s;
        }
        .quick-btn:hover { background:var(--surface); border-color:var(--ink); }
        .quick-btn-label { font-size:12.5px; font-weight:600; color:var(--ink); }
        .quick-btn-sub   { font-size:11.5px; color:var(--soft); }

        /* ── 3 FEATURE SUMMARY CARDS ── */
        .summary-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; align-items:stretch; }
        .summary-grid > .section-card { display:flex; flex-direction:column; height:100%; }
        .summary-row {
            display:flex; flex-direction:column; gap:5px; padding:10px 0;
            border-bottom:1px solid #F1F3F5; text-decoration:none; color:inherit;
        }
        .summary-row:last-child { border-bottom:none; }
        .summary-row:hover .summary-name { color:var(--cobalt); }
        .summary-top { display:flex; justify-content:space-between; gap:8px; font-size:12.5px; }
        .summary-name { font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .summary-meta { font-size:11.5px; color:var(--soft); flex-shrink:0; font-variant-numeric:tabular-nums; }
        .summary-sub  { font-size:12px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .empty-msg { padding:20px 0; text-align:center; font-size:12.5px; color:var(--soft); }

        /* ── DARK MODE ── */
        body.site-dark { --ink:#F4F4F5; --mid:#A1A1AA; --soft:#71717A; --border:rgba(255,255,255,0.09); --surface:#15192B; --muted:#0E111E; }
        body.site-dark .works-table th { background:#111525; }
        body.site-dark .works-table td, body.site-dark .cat-row, body.site-dark .summary-row { border-bottom-color:rgba(255,255,255,0.06); }
        body.site-dark .works-table tbody tr:hover { background:rgba(255,255,255,0.025); }
        body.site-dark .cat-bar-wrap { background:rgba(255,255,255,0.08); }
        body.site-dark .cat-bar { background:#FFE566; }
        body.site-dark .btn-flat.primary { background:#FFE566; border-color:#FFE566; color:#121524; }
        body.site-dark .btn-flat.primary:hover { background:#FFF099; }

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
                <div>
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-subtitle">{{ $stats['published'] }} works live · {{ $stats['categories'] }} disciplines</p>
                </div>
                <div class="head-actions">
                    <a href="{{ route('admin.portfolio.bulk') }}" class="btn-flat">Bulk Upload</a>
                    <a href="{{ route('admin.portfolio.create') }}" class="btn-flat primary">+ New Work</a>
                </div>
            </div>

            <div class="stats-grid">
                <a href="{{ route('admin.portfolio.index') }}" class="stat-card">
                    <div class="stat-top"><span class="stat-label">Total Works</span></div>
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-note">{{ $stats['published'] }} published</div>
                </a>
                <a href="{{ route('admin.portfolio.index') }}" class="stat-card">
                    <div class="stat-top"><span class="stat-label">Featured</span></div>
                    <div class="stat-value">{{ $stats['featured'] }}</div>
                    <div class="stat-note">Pinned on homepage</div>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="stat-card">
                    <div class="stat-top"><span class="stat-label">Disciplines</span></div>
                    <div class="stat-value">{{ $stats['categories'] }}</div>
                    <div class="stat-note">Active categories</div>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="stat-card">
                    <div class="stat-top"><span class="stat-label">Unread Messages</span></div>
                    <div class="stat-value">{{ $stats['unread_messages'] ?? 0 }}</div>
                    <div class="stat-note">{{ $stats['drafts'] }} drafts pending</div>
                </a>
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
                            @forelse($recentWorks->take(7) as $work)
                            <tr>
                                <td>
                                    <div class="work-name-wrap">
                                        <div class="work-thumb">
                                            @if($work->thumbnail_url)
                                                <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="" loading="lazy" decoding="async">
                                            @else
                                                <x-icon :name="$work->category->icon ?? 'image'" :size="14" />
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
                                <td><span class="cat-tag">{{ $work->category->name ?? '—' }}</span></td>
                                <td style="font-variant-numeric:tabular-nums;">{{ $work->year }}</td>
                                <td><span class="status-txt"><span class="status-dot {{ $work->status === 'published' ? '' : 'draft' }}"></span>{{ ucfirst($work->status) }}</span></td>
                                <td>
                                    <div class="row-actions">
                                        <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="row-btn">Edit</a>
                                        <form method="POST" action="{{ route('admin.portfolio.destroy', $work->id) }}" onsubmit="return confirm('Delete this work?')" style="margin:0;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="row-btn del">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="empty-msg">No works yet — <a href="{{ route('admin.portfolio.create') }}" style="color:var(--cobalt);font-weight:600;">add your first work</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;flex-direction:column;gap:16px;">
                    <div class="section-card">
                        <div class="section-head">
                            <div class="section-title">By Category</div>
                            <a href="{{ route('admin.categories.index') }}" class="section-action">Manage →</a>
                        </div>
                        <div class="list-pad">
                            @php $maxCount = $categoryStats->max('portfolios_count') ?: 1; @endphp
                            @foreach($categoryStats as $cat)
                            @php $pct = round(($cat->portfolios_count / $maxCount) * 100); @endphp
                            <div class="cat-row">
                                <div class="cat-row-top">
                                    <span class="cat-row-name">{{ $cat->name }}</span>
                                    <span class="cat-row-count">{{ $cat->portfolios_count }}</span>
                                </div>
                                <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ $pct }}%"></div></div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="section-card">
                        <div class="section-head"><div class="section-title">Quick Links</div></div>
                        <div class="quick-grid">
                            <a href="{{ route('admin.portfolio.create') }}" class="quick-btn">
                                <span class="quick-btn-label">Add Work</span>
                                <span class="quick-btn-sub">New project</span>
                            </a>
                            <a href="{{ route('admin.portfolio.bulk') }}" class="quick-btn">
                                <span class="quick-btn-label">Bulk Upload</span>
                                <span class="quick-btn-sub">Multi-image</span>
                            </a>
                            <a href="{{ route('admin.settings') }}" class="quick-btn">
                                <span class="quick-btn-label">Settings</span>
                                <span class="quick-btn-sub">Profile &amp; CV</span>
                            </a>
                            <a href="{{ route('landing.index') }}" target="_blank" class="quick-btn">
                                <span class="quick-btn-label">Live Site ↗</span>
                                <span class="quick-btn-sub">Public view</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Summary Cards: Learning Tracker, Messages, Certificates & Studio --}}
            <div class="summary-grid">
                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Learning Tracker</div>
                        <a href="{{ route('admin.learning.index') }}" class="section-action">Open →</a>
                    </div>
                    <div class="list-pad">
                        @forelse($learningPlans as $plan)
                            @php
                                $tot  = max(1, (int) $plan->milestones_count);
                                $done = (int) $plan->completed_milestones_count;
                                $lpct = $plan->milestones_count > 0 ? round(($done / $tot) * 100) : 0;
                            @endphp
                            <a href="{{ route('admin.learning.show', $plan->id) }}" class="summary-row">
                                <div class="summary-top">
                                    <span class="summary-name">{{ $plan->title }}</span>
                                    <span class="summary-meta">{{ $lpct }}%</span>
                                </div>
                                <div class="cat-bar-wrap"><div class="cat-bar" style="width:{{ max($lpct, 4) }}%"></div></div>
                            </a>
                        @empty
                            <div class="empty-msg">No learning plans yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Messages</div>
                        <a href="{{ route('admin.messages.index') }}" class="section-action">Inbox →</a>
                    </div>
                    <div class="list-pad">
                        @forelse($recentMessages as $msg)
                            <a href="{{ route('admin.messages.index') }}" class="summary-row">
                                <div class="summary-top">
                                    <span class="summary-name">{{ $msg->name }}</span>
                                    <span class="summary-meta">{{ $msg->created_at?->diffForHumans() }}</span>
                                </div>
                                <div class="summary-sub">{{ Str::limit($msg->message, 55) }}</div>
                            </a>
                        @empty
                            <div class="empty-msg">No messages yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="section-card">
                    <div class="section-head">
                        <div class="section-title">Certificates &amp; Studio</div>
                        <a href="{{ route('admin.settings') }}" class="section-action">Settings →</a>
                    </div>
                    <div class="list-pad">
                        <a href="{{ route('admin.certificates.index') }}" class="summary-row">
                            <div class="summary-top">
                                <span class="summary-name">Certificates</span>
                                <span class="summary-meta">{{ $stats['certificates'] ?? 0 }} saved</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-row">
                            <div class="summary-top">
                                <span class="summary-name">CV / Resume</span>
                                <span class="summary-meta">{{ !empty($settings['cv_url']) ? 'Uploaded' : 'Not set' }}</span>
                            </div>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="summary-row">
                            <div class="summary-top">
                                <span class="summary-name">Artwork Protection</span>
                                <span class="summary-meta">{{ ($settings['protect_enabled'] ?? '1') === '1' ? 'Active' : 'Off' }}</span>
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
