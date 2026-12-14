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
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --ink: #1C1829;
            --mid: #4A5268;
            --soft: #717B94;
            --cobalt: #2E67C8;
            --line: rgba(28, 24, 41, 0.09);
            --sidebar-w: 256px;
        }
        body { font-family:'DM Sans',sans-serif; color:var(--ink); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content{ flex:1; padding:36px 40px 56px; max-width:1240px; }

        /* ── QUIET EDITORIAL HEADER ── */
        .dash-head {
            display:flex; align-items:flex-end; justify-content:space-between;
            gap:20px; flex-wrap:wrap; margin-bottom:36px;
        }
        .dash-title {
            font-family:'Syne',sans-serif; font-size:clamp(26px, 2.8vw, 34px);
            font-weight:800; letter-spacing:-1.2px; line-height:1.08; color:var(--ink);
        }
        .dash-title em {
            font-family:'Instrument Serif',serif; font-style:italic; font-weight:400;
            color:var(--cobalt);
        }
        .dash-sub { font-size:14px; color:var(--soft); margin-top:6px; }
        .dash-actions { display:flex; align-items:center; gap:10px; }
        .btn-ink {
            display:inline-flex; align-items:center; gap:7px;
            padding:10px 18px; border-radius:999px;
            background:var(--ink); color:#FFFFFF; text-decoration:none;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            transition:background 0.18s ease, transform 0.15s ease;
        }
        .btn-ink:hover { background:var(--cobalt); transform:translateY(-1px); }
        .btn-quiet {
            display:inline-flex; align-items:center; gap:6px;
            padding:10px 16px; border-radius:999px;
            background:#FFFFFF; border:1px solid var(--line); color:var(--mid);
            text-decoration:none; font-size:13px; font-weight:600;
            transition:border-color 0.18s ease, color 0.18s ease;
        }
        .btn-quiet:hover { border-color:var(--ink); color:var(--ink); }

        /* ── SIMPLE TYPOGRAPHIC NUMBERS (ZERO BOXES, ZERO PILL SOUP) ── */
        .nums-row {
            display:grid; grid-template-columns:repeat(4, 1fr);
            gap:24px; padding:22px 0; margin-bottom:36px;
            border-top:1px solid var(--line); border-bottom:1px solid var(--line);
        }
        .num-item { text-decoration:none; color:inherit; display:block; }
        .num-item:hover .num-val { color:var(--cobalt); }
        .num-val {
            font-family:'Syne',sans-serif; font-size:34px; font-weight:800;
            letter-spacing:-1.5px; line-height:1; color:var(--ink);
            transition:color 0.15s ease;
        }
        .num-lbl { font-size:13px; color:var(--soft); margin-top:6px; }

        /* ── TWO-COLUMN EDITORIAL LAYOUT ── */
        .dash-cols { display:grid; grid-template-columns:minmax(0, 1.7fr) minmax(260px, 0.9fr); gap:44px; align-items:start; }
        .sec-head {
            display:flex; align-items:baseline; justify-content:space-between;
            margin-bottom:14px;
        }
        .sec-title {
            font-family:'Syne',sans-serif; font-size:15px; font-weight:800;
            letter-spacing:-0.3px; color:var(--ink);
        }
        .sec-more { font-size:12.5px; font-weight:600; color:var(--soft); text-decoration:none; }
        .sec-more:hover { color:var(--cobalt); }

        /* ── CLEAN RECENT WORKS LIST ── */
        .work-list { border-top:1px solid var(--line); }
        .work-row {
            display:flex; align-items:center; gap:14px;
            padding:13px 4px; border-bottom:1px solid var(--line);
            text-decoration:none; color:inherit;
            transition:background 0.15s ease, padding-left 0.15s ease;
        }
        .work-row:hover { background:rgba(255,255,255,0.55); padding-left:8px; }
        .work-thumb {
            width:50px; height:36px; border-radius:6px; flex-shrink:0;
            background:#E6EEF9; overflow:hidden;
            display:flex; align-items:center; justify-content:center; color:var(--soft);
        }
        .work-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
        .work-info { flex:1; min-width:0; }
        .work-name {
            font-size:13.5px; font-weight:600; color:var(--ink);
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        }
        .work-meta { font-size:12px; color:var(--soft); margin-top:2px; }
        .work-state {
            font-size:12px; color:var(--soft); flex-shrink:0;
            display:inline-flex; align-items:center; gap:6px;
        }
        .state-dot { width:6px; height:6px; border-radius:50%; background:#39A975; }
        .state-dot.draft { background:#D99B00; }
        .work-arrow { color:var(--soft); font-size:13px; flex-shrink:0; padding-left:6px; }

        /* ── RIGHT SIDEBAR: SIMPLE LISTS ── */
        .side-block { margin-bottom:36px; }
        .side-block:last-child { margin-bottom:0; }
        .cat-line-list { border-top:1px solid var(--line); }
        .cat-line {
            padding:12px 0; border-bottom:1px solid var(--line);
        }
        .cat-line-top {
            display:flex; justify-content:space-between; align-items:baseline;
            font-size:13px; margin-bottom:7px;
        }
        .cat-line-name { font-weight:600; color:var(--ink); }
        .cat-line-num { font-size:12px; color:var(--soft); }
        .cat-track { height:2px; background:var(--line); overflow:hidden; }
        .cat-fill { height:100%; background:var(--ink); }

        .msg-list { border-top:1px solid var(--line); }
        .msg-line {
            display:block; padding:12px 0; border-bottom:1px solid var(--line);
            text-decoration:none; color:inherit;
        }
        .msg-line:hover .msg-from { color:var(--cobalt); }
        .msg-top { display:flex; justify-content:space-between; gap:8px; margin-bottom:3px; }
        .msg-from { font-size:13px; font-weight:600; color:var(--ink); }
        .msg-time { font-size:11.5px; color:var(--soft); }
        .msg-txt { font-size:12.5px; color:var(--soft); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .empty-note { padding:18px 0; font-size:13px; color:var(--soft); }

        /* ── DARK MODE ── */
        body.site-dark .nums-row,
        body.site-dark .work-list,
        body.site-dark .work-row,
        body.site-dark .cat-line-list,
        body.site-dark .cat-line,
        body.site-dark .msg-list,
        body.site-dark .msg-line { border-color:rgba(255,255,255,0.09); }
        body.site-dark .dash-title,
        body.site-dark .num-val,
        body.site-dark .sec-title,
        body.site-dark .work-name,
        body.site-dark .cat-line-name,
        body.site-dark .msg-from { color:#F4F7FC; }
        body.site-dark .dash-title em { color:#FFE566; }
        body.site-dark .work-row:hover { background:rgba(255,255,255,0.04); }
        body.site-dark .work-thumb { background:#1A2036; }
        body.site-dark .cat-track { background:rgba(255,255,255,0.09); }
        body.site-dark .cat-fill { background:#FFE566; }
        body.site-dark .btn-ink { background:#FFE566; color:#121524; }
        body.site-dark .btn-ink:hover { background:#FFF099; }
        body.site-dark .btn-quiet { background:#15192B; border-color:rgba(255,255,255,0.12); color:#CBD5E1; }

        @media (max-width: 1024px) {
            .dash-cols { grid-template-columns:1fr; gap:32px; }
        }
        @media (max-width: 900px) {
            .admin-main { margin-left:0; }
            .admin-content { padding:24px 20px 44px; }
            .nums-row { grid-template-columns:repeat(2, 1fr); gap:18px; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Dashboard'])
        <main class="admin-content">

            <div class="dash-head">
                <div>
                    <h1 class="dash-title">Halo, <em>{{ explode(' ', $settings['name'] ?? Auth::user()->name ?? 'Khinanti')[0] }}.</em></h1>
                    <p class="dash-sub">
                        {{ $stats['published'] }} works live
                        @if($stats['drafts'] > 0) · {{ $stats['drafts'] }} in draft @endif
                        @if($stats['unread_messages'] > 0) · {{ $stats['unread_messages'] }} unread messages @endif
                    </p>
                </div>
                <div class="dash-actions">
                    <a href="{{ route('admin.portfolio.bulk') }}" class="btn-quiet">Bulk Upload</a>
                    <a href="{{ route('admin.portfolio.create') }}" class="btn-ink">+ New Work</a>
                </div>
            </div>

            <div class="nums-row">
                <a href="{{ route('admin.portfolio.index') }}" class="num-item">
                    <div class="num-val">{{ $stats['total'] }}</div>
                    <div class="num-lbl">Total Works</div>
                </a>
                <a href="{{ route('admin.portfolio.index') }}" class="num-item">
                    <div class="num-val">{{ $stats['featured'] }}</div>
                    <div class="num-lbl">Featured</div>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="num-item">
                    <div class="num-val">{{ $stats['categories'] }}</div>
                    <div class="num-lbl">Disciplines</div>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="num-item">
                    <div class="num-val">{{ $stats['unread_messages'] }}</div>
                    <div class="num-lbl">Unread Inbox</div>
                </a>
            </div>

            <div class="dash-cols">

                {{-- Left: Clean Compact Works List --}}
                <section>
                    <div class="sec-head">
                        <h2 class="sec-title">Recent Works</h2>
                        <a href="{{ route('admin.portfolio.index') }}" class="sec-more">All {{ $stats['total'] }} works →</a>
                    </div>

                    <div class="work-list">
                        @forelse($recentWorks as $work)
                            <a href="{{ route('admin.portfolio.edit', $work->id) }}" class="work-row">
                                <div class="work-thumb">
                                    @if($work->thumbnail_url)
                                        <img src="{{ Storage::disk('public')->url($work->thumbnail_url) }}" alt="" loading="lazy" decoding="async">
                                    @else
                                        <x-icon :name="$work->category->icon ?? 'image'" :size="15" />
                                    @endif
                                </div>
                                <div class="work-info">
                                    <div class="work-name">{{ $work->title }}</div>
                                    <div class="work-meta">
                                        {{ $work->category->name ?? 'Uncategorized' }} · {{ $work->year }}
                                        @if(($work->media_count ?? 0) > 0) · {{ $work->media_count + 1 }} slides @endif
                                    </div>
                                </div>
                                <span class="work-state">
                                    <span class="state-dot {{ $work->status === 'published' ? '' : 'draft' }}"></span>
                                    {{ $work->status === 'published' ? 'Live' : 'Draft' }}
                                </span>
                                <span class="work-arrow">↗</span>
                            </a>
                        @empty
                            <div class="empty-note">Belum ada karya. <a href="{{ route('admin.portfolio.create') }}" style="color:var(--cobalt);font-weight:600;">Tambah karya pertama →</a></div>
                        @endforelse
                    </div>
                </section>

                {{-- Right: Quiet Disciplines & Messages --}}
                <aside>
                    <div class="side-block">
                        <div class="sec-head">
                            <h2 class="sec-title">Disciplines</h2>
                            <a href="{{ route('admin.categories.index') }}" class="sec-more">Manage →</a>
                        </div>
                        <div class="cat-line-list">
                            @php $maxCount = $categoryStats->max('portfolios_count') ?: 1; @endphp
                            @foreach($categoryStats as $cat)
                                @php $pct = round(($cat->portfolios_count / $maxCount) * 100); @endphp
                                <div class="cat-line">
                                    <div class="cat-line-top">
                                        <span class="cat-line-name">{{ $cat->name }}</span>
                                        <span class="cat-line-num">{{ $cat->portfolios_count }}</span>
                                    </div>
                                    <div class="cat-track"><div class="cat-fill" style="width:{{ $pct }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="side-block">
                        <div class="sec-head">
                            <h2 class="sec-title">Inbox</h2>
                            <a href="{{ route('admin.messages.index') }}" class="sec-more">Open →</a>
                        </div>
                        <div class="msg-list">
                            @forelse($recentMessages as $msg)
                                <a href="{{ route('admin.messages.index') }}" class="msg-line">
                                    <div class="msg-top">
                                        <span class="msg-from">{{ $msg->name }}</span>
                                        <span class="msg-time">{{ $msg->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <div class="msg-txt">{{ $msg->message }}</div>
                                </a>
                            @empty
                                <div class="empty-note">Belum ada pesan masuk.</div>
                            @endforelse
                        </div>
                    </div>
                </aside>

            </div>

        </main>
    </div>
</div>
</body>
</html>
