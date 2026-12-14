{{-- resources/views/admin/learning/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $learning->title }} — Learning</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --dark: #1A1528; --mid: #4A4060; --soft: #8A7FA8;
            --bg: #F4F8FE; --white: #FEFCFF;
            --grad: linear-gradient(135deg, #2E67C8, #4A89EB);
            --sidebar-w: 260px;
            --purple: #2E67C8; --pink: #4A89EB; --orange: #FFA870;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); min-height: 100vh; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main   { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .admin-content { flex: 1; padding: 32px; }

        /* ── HERO BANNER ── */
        .plan-hero {
            border-radius: 24px; padding: 36px; margin-bottom: 28px;
            position: relative; overflow: hidden;
            animation: fadeUp .4s cubic-bezier(.16,1,.3,1) both;
        }
        @php
            $heroGrads = ['purple'=>'linear-gradient(135deg,#2E67C8 0%,#4A89EB 60%,#FFA870 100%)','pink'=>'linear-gradient(135deg,#4A89EB,#FFA870)','blue'=>'linear-gradient(135deg,#6BB5FF,#2E67C8)','green'=>'linear-gradient(135deg,#4CAF72,#6BB5FF)','orange'=>'linear-gradient(135deg,#FFA870,#4A89EB)'];
            $heroGrad = $heroGrads[$learning->cover_color] ?? $heroGrads['purple'];
        @endphp
        .plan-hero { background: {{ $heroGrad }}; }
        .plan-hero::before { content:''; position:absolute; inset:0; background:rgba(26,21,40,.25); }
        .plan-hero-content { position:relative; z-index:1; }
        .plan-hero-back { display:inline-flex; align-items:center; gap:6px; color:rgba(255,255,255,.7); font-size:13px; text-decoration:none; margin-bottom:20px; transition:color .2s; }
        .plan-hero-back:hover { color:white; }
        .plan-hero-top { display:flex; align-items:flex-start; justify-content:space-between; gap:20px; }
        .plan-emoji { font-size:52px; line-height:1; margin-bottom:12px; }
        .plan-title { font-family:'Syne',sans-serif; font-size:32px; font-weight:800; color:white; letter-spacing:-1px; margin-bottom:6px; }
        .plan-desc  { color:rgba(255,255,255,.75); font-size:14px; line-height:1.5; max-width:600px; }
        .plan-badges { display:flex; gap:8px; margin-top:14px; flex-wrap:wrap; }
        .plan-badge { padding:5px 12px; border-radius:100px; font-size:11px; font-weight:700; background:rgba(255,255,255,.2); color:white; backdrop-filter:blur(4px); }
        .plan-badge.overdue { background:rgba(208,64,90,.5); }
        .plan-hero-actions { display:flex; gap:8px; flex-shrink:0; }
        .hero-btn { padding:10px 20px; border-radius:100px; font-family:'Syne',sans-serif; font-size:12px; font-weight:700; border:none; cursor:pointer; transition:all .2s; display:inline-flex; align-items:center; gap:6px; }
        .hero-btn.light { background:rgba(255,255,255,.2); color:white; backdrop-filter:blur(4px); }
        .hero-btn.light:hover { background:rgba(255,255,255,.35); }
        .hero-btn.solid { background:white; color:var(--dark); }
        .hero-btn.solid:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(0,0,0,.15); }

        /* ── PROGRESS RING ── */
        .progress-ring-wrap { display:flex; align-items:center; gap:20px; }
        .ring-svg { flex-shrink:0; }
        .ring-bg { fill:none; stroke:rgba(255,255,255,.2); }
        .ring-fill { fill:none; stroke:white; stroke-linecap:round; transition:stroke-dashoffset .6s cubic-bezier(.16,1,.3,1); }
        .ring-text { font-family:'Syne',sans-serif; fill:white; font-size:18px; font-weight:800; }
        .ring-sub  { fill:rgba(255,255,255,.6); font-size:10px; }

        /* ── GRID LAYOUT ── */
        .detail-grid { display:grid; grid-template-columns:1fr 340px; gap:20px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .05s both; }
        .detail-main { display:flex; flex-direction:column; gap:16px; }
        .detail-side { display:flex; flex-direction:column; gap:16px; }

        /* ── CARDS ── */
        .card { background:white; border-radius:20px; border:1px solid rgba(46,103,200,.1); padding:24px; }
        .card-title { font-family:'Syne',sans-serif; font-size:14px; font-weight:800; margin-bottom:16px; display:flex; align-items:center; gap:8px; justify-content:space-between; }
        .card-title-left { display:flex; align-items:center; gap:8px; }

        /* ── MILESTONES ── */
        .milestone-item { display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid rgba(46,103,200,.07); }
        .milestone-item:last-child { border-bottom:none; }
        .ms-check { width:20px; height:20px; border-radius:6px; border:2px solid rgba(46,103,200,.25); cursor:pointer; display:flex; align-items:center; justify-content:center; flex-shrink:0; transition:all .2s; }
        .ms-check.done { background:linear-gradient(135deg,var(--purple),var(--pink)); border-color:transparent; }
        .ms-check.done::after { content:'✓'; color:white; font-size:11px; font-weight:700; }
        .ms-label { flex:1; font-size:13.5px; transition:all .2s; }
        .ms-label.done { text-decoration:line-through; color:var(--soft); }
        .ms-del-btn { width:22px; height:22px; border-radius:6px; border:none; background:none; cursor:pointer; color:rgba(138,127,168,.4); font-size:11px; display:flex; align-items:center; justify-content:center; transition:all .15s; opacity:0; }
        .milestone-item:hover .ms-del-btn { opacity:1; }
        .ms-del-btn:hover { background:rgba(208,64,90,.08); color:#D0405A; }

        .ms-add-form { display:flex; gap:8px; margin-top:12px; }
        .ms-add-input { flex:1; padding:9px 13px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:var(--bg); font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; transition:border-color .2s; }
        .ms-add-input:focus { border-color:rgba(46,103,200,.4); background:white; }
        .ms-add-btn { padding:9px 16px; border-radius:10px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:12px; font-weight:700; color:white; background:var(--dark); transition:all .2s; white-space:nowrap; }
        .ms-add-btn:hover { background:var(--purple); }

        .ms-progress-bar { height:6px; border-radius:6px; background:rgba(46,103,200,.1); overflow:hidden; margin-bottom:16px; }
        .ms-progress-fill { height:100%; border-radius:6px; background:var(--grad); transition:width .5s cubic-bezier(.16,1,.3,1); }

        /* ── LOG TIMELINE ── */
        .log-item { display:flex; gap:14px; padding:12px 0; border-bottom:1px solid rgba(46,103,200,.07); }
        .log-item:last-child { border-bottom:none; }
        .log-dot-col { display:flex; flex-direction:column; align-items:center; gap:0; }
        .log-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; margin-top:3px; }
        .log-dot.great  { background:#4CAF72; }
        .log-dot.good   { background:var(--purple); }
        .log-dot.okay   { background:var(--orange); }
        .log-dot.hard   { background:#D0405A; }
        .log-line { width:1px; flex:1; background:rgba(46,103,200,.1); margin-top:4px; }
        .log-content { flex:1; }
        .log-meta { display:flex; align-items:center; gap:8px; margin-bottom:4px; }
        .log-date  { font-size:11px; font-weight:600; color:var(--soft); }
        .log-hrs   { font-size:11px; font-weight:700; color:var(--mid); }
        .log-prog  { font-size:11px; color:var(--soft); }
        .log-note  { font-size:13px; color:var(--mid); line-height:1.5; }
        .log-mood  { font-size:11px; }

        /* ── LOG SESSION FORM ── */
        .log-form { display:flex; flex-direction:column; gap:10px; }
        .log-form-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .log-input, .log-select { padding:9px 13px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:var(--bg); font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; transition:border-color .2s; width:100%; }
        .log-input:focus, .log-select:focus { border-color:rgba(46,103,200,.4); background:white; }
        .log-textarea { padding:9px 13px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:var(--bg); font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; resize:none; width:100%; line-height:1.5; transition:border-color .2s; }
        .log-textarea:focus { border-color:rgba(46,103,200,.4); background:white; }
        .log-submit { padding:10px 20px; border-radius:10px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:12px; font-weight:700; color:white; background:var(--dark); width:100%; transition:all .2s; position:relative; overflow:hidden; }
        .log-submit::before { content:''; position:absolute; inset:0; background:var(--grad); opacity:0; transition:opacity .3s; }
        .log-submit:hover::before { opacity:1; }
        .log-submit span { position:relative; z-index:1; }

        /* ── PROMOTE CARD ── */
        .promote-card { background:linear-gradient(135deg,rgba(46,103,200,.08),rgba(240,168,200,.08)); border:1.5px dashed rgba(46,103,200,.2); }
        .promote-card.promoted { background:rgba(76,175,114,.05); border-color:rgba(76,175,114,.2); }
        .promote-info { font-size:13px; color:var(--soft); line-height:1.5; margin-bottom:16px; }
        .promote-form { display:flex; flex-direction:column; gap:10px; }
        .promote-input, .promote-select { padding:9px 13px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:white; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; transition:border-color .2s; width:100%; }
        .promote-input:focus, .promote-select:focus { border-color:rgba(46,103,200,.4); }
        .promote-btn { padding:11px; border-radius:10px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:linear-gradient(135deg,var(--purple),var(--pink)); width:100%; transition:transform .2s,box-shadow .2s; }
        .promote-btn:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(46,103,200,.3); }
        .promoted-link { display:inline-flex; align-items:center; gap:6px; padding:10px 16px; border-radius:10px; background:rgba(76,175,114,.1); color:#2A7A50; font-size:13px; font-weight:600; text-decoration:none; transition:background .2s; }
        .promoted-link:hover { background:rgba(76,175,114,.18); }

        /* ── RESOURCE LINKS ── */
        .resource-link { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:12px; background:var(--bg); text-decoration:none; margin-bottom:8px; transition:background .2s; }
        .resource-link:hover { background:rgba(46,103,200,.08); }
        .resource-link-icon { font-size:16px; flex-shrink:0; }
        .resource-link-text { font-size:13px; color:var(--dark); font-weight:500; flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .resource-link-arrow { color:var(--soft); font-size:12px; }

        /* ── INFO LIST ── */
        .info-list { display:flex; flex-direction:column; gap:10px; }
        .info-row { display:flex; align-items:center; justify-content:space-between; padding:8px 0; border-bottom:1px solid rgba(46,103,200,.07); }
        .info-row:last-child { border-bottom:none; }
        .info-key { font-size:12px; color:var(--soft); font-weight:500; }
        .info-val { font-size:13px; font-weight:600; color:var(--dark); }

        /* ── MODAL ── */
        .modal-backdrop { position:fixed; inset:0; z-index:1000; background:rgba(26,21,40,.6); backdrop-filter:blur(8px); display:flex; align-items:center; justify-content:center; opacity:0; pointer-events:none; transition:opacity .25s; }
        .modal-backdrop.open { opacity:1; pointer-events:all; }
        .modal-card { background:white; border-radius:24px; width:min(680px,95vw); max-height:90vh; overflow-y:auto; transform:translateY(20px) scale(.97); transition:transform .3s cubic-bezier(.16,1,.3,1); box-shadow:0 32px 80px rgba(26,21,40,.18); }
        .modal-backdrop.open .modal-card { transform:translateY(0) scale(1); }
        .modal-header { padding:28px 28px 0; display:flex; align-items:center; justify-content:space-between; }
        .modal-title { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; letter-spacing:-.5px; }
        .modal-close { width:34px; height:34px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:none; cursor:pointer; font-size:16px; color:var(--soft); display:flex; align-items:center; justify-content:center; transition:all .2s; }
        .modal-close:hover { background:rgba(46,103,200,.08); color:var(--dark); }
        .modal-body { padding:24px 28px; }
        .modal-footer { padding:0 28px 28px; display:flex; gap:10px; justify-content:flex-end; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px; }
        .form-row.full { grid-template-columns:1fr; }
        .form-row.three { grid-template-columns:1fr 1fr 1fr; }
        .form-group { display:flex; flex-direction:column; gap:6px; }
        .form-label { font-size:11px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:var(--soft); }
        .form-input, .form-select, .form-textarea { padding:10px 14px; border-radius:12px; border:1.5px solid rgba(46,103,200,.15); background:var(--bg); font-family:'DM Sans',sans-serif; font-size:13.5px; color:var(--dark); outline:none; transition:border-color .2s,box-shadow .2s; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { border-color:rgba(46,103,200,.5); box-shadow:0 0 0 3px rgba(46,103,200,.08); background:white; }
        .form-textarea { resize:vertical; min-height:80px; line-height:1.5; }
        .progress-slider { width:100%; margin-top:6px; accent-color:var(--purple); }
        .btn-cancel { padding:11px 22px; border-radius:100px; border:1.5px solid rgba(46,103,200,.2); background:none; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--mid); transition:all .2s; }
        .btn-cancel:hover { background:var(--bg); }
        .btn-save { padding:11px 28px; border-radius:100px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:var(--dark); position:relative; overflow:hidden; transition:transform .2s,box-shadow .2s; }
        .btn-save::before { content:''; position:absolute; inset:0; background:var(--grad); opacity:0; transition:opacity .3s; }
        .btn-save:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(26,21,40,.2); }
        .btn-save:hover::before { opacity:1; }
        .btn-save span { position:relative; z-index:1; }

        .flash { padding:14px 20px; border-radius:14px; font-size:13px; margin-bottom:20px; display:flex; align-items:center; gap:10px; animation:fadeUp .3s both; }
        .flash.success { background:rgba(76,175,114,.1); border:1px solid rgba(76,175,114,.25); color:#2A7A50; }

        @media (max-width:960px) { .detail-grid{grid-template-columns:1fr;} .admin-main{margin-left:0;} .admin-content{padding:20px;} .form-row{grid-template-columns:1fr;} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => $learning->title])
        <main class="admin-content">

            @if(session('success'))
            <div class="flash success">✓ {{ session('success') }}</div>
            @endif

            {{-- HERO --}}
            <div class="plan-hero">
                <div class="plan-hero-content">
                    <a href="{{ route('admin.learning.index') }}" class="plan-hero-back">← Back to Learning Tracker</a>
                    <div class="plan-hero-top">
                        <div>
                            <div class="plan-emoji">@if($learning->emoji){{ $learning->emoji }}@else<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>@endif</div>
                            <h1 class="plan-title">{{ $learning->title }}</h1>
                            @if($learning->description)
                            <p class="plan-desc">{{ $learning->description }}</p>
                            @endif
                            <div class="plan-badges">
                                <span class="plan-badge">{{ ucfirst($learning->skill_category) }}</span>
                                <span class="plan-badge">{{ ucfirst($learning->priority) }} Priority</span>
                                <span class="plan-badge">{{ ucfirst($learning->difficulty ?? 'Intermediate') }}</span>
                                @if($learning->deadline)
                                <span class="plan-badge {{ $learning->is_overdue ? 'overdue' : '' }}">
                                    @if($learning->is_overdue)
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Overdue
                                    @else
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Due {{ $learning->deadline->format('d M Y') }}
                                    @endif
                                </span>
                                @endif
                                @if($learning->streak_days > 1)
                                <span class="plan-badge"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg> {{ $learning->streak_days }} day streak</span>
                                @endif
                            </div>
                        </div>

                        <div class="progress-ring-wrap">
                            @php $r = 42; $circ = 2 * pi() * $r; $offset = $circ - ($learning->progress / 100 * $circ); @endphp
                            <svg class="ring-svg" width="110" height="110" viewBox="0 0 110 110">
                                <circle class="ring-bg" cx="55" cy="55" r="{{ $r }}" stroke-width="8"/>
                                <circle class="ring-fill" cx="55" cy="55" r="{{ $r }}" stroke-width="8"
                                    stroke-dasharray="{{ $circ }}"
                                    stroke-dashoffset="{{ $offset }}"
                                    transform="rotate(-90 55 55)"/>
                                <text class="ring-text" x="55" y="52" text-anchor="middle" dominant-baseline="middle">{{ $learning->progress }}%</text>
                                <text class="ring-sub" x="55" y="65" text-anchor="middle">progress</text>
                            </svg>
                            <div class="plan-hero-actions">
                                <button class="hero-btn light" onclick="openEditModal()">✎ Edit</button>
                                @if(!$learning->promoted_to_portfolio && $learning->status === 'done')
                                <button class="hero-btn solid" onclick="openPromoteModal()">→ Promote to Portfolio</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- DETAIL GRID --}}
            <div class="detail-grid">

                {{-- MAIN --}}
                <div class="detail-main">

                    {{-- MILESTONES --}}
                    <div class="card">
                        <div class="card-title">
                            <div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg> Milestones
                                @php $msTotal = $learning->milestones->count(); $msDone = $learning->milestones->where('is_completed', true)->count(); @endphp
                                @if($msTotal > 0)
                                <span style="font-size:12px;font-weight:400;color:var(--soft);">{{ $msDone }}/{{ $msTotal }}</span>
                                @endif
                            </div>
                        </div>
                        @if($msTotal > 0)
                        <div class="ms-progress-bar">
                            <div class="ms-progress-fill" id="msProgressFill" style="width:{{ $msTotal > 0 ? ($msDone/$msTotal*100) : 0 }}%"></div>
                        </div>
                        @endif
                        <div id="milestoneList">
                            @foreach($learning->milestones as $ms)
                            <div class="milestone-item" id="ms-{{ $ms->id }}">
                                <div class="ms-check {{ $ms->is_completed ? 'done' : '' }}" onclick="toggleMilestone({{ $ms->id }}, this)"></div>
                                <span class="ms-label {{ $ms->is_completed ? 'done' : '' }}" id="ms-label-{{ $ms->id }}">{{ $ms->title }}</span>
                                <button class="ms-del-btn" onclick="deleteMilestone({{ $ms->id }})">✕</button>
                            </div>
                            @endforeach
                        </div>
                        <div class="ms-add-form">
                            <input type="text" class="ms-add-input" id="msAddInput" placeholder="Add milestone…" onkeydown="if(event.key==='Enter'){event.preventDefault();addMilestone();}">
                            <button class="ms-add-btn" onclick="addMilestone()">+ Add</button>
                        </div>
                    </div>

                    {{-- SESSION LOG --}}
                    <div class="card">
                        <div class="card-title">
                            <div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg> Log a Session</div>
                        </div>
                        <div class="log-form">
                            <div class="log-form-row">
                                <div>
                                    <div style="font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:6px;">Date</div>
                                    <input type="date" class="log-input" id="logDate" value="{{ date('Y-m-d') }}">
                                </div>
                                <div>
                                    <div style="font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:6px;">Hours Spent</div>
                                    <input type="number" class="log-input" id="logHours" min="0.5" max="24" step="0.5" placeholder="e.g. 1.5">
                                </div>
                            </div>
                            <div class="log-form-row">
                                <div>
                                    <div style="font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:6px;">Progress After (%)</div>
                                    <input type="number" class="log-input" id="logProgress" min="0" max="100" placeholder="{{ $learning->progress }}" value="{{ $learning->progress }}">
                                </div>
                                <div>
                                    <div style="font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:6px;">Session Mood</div>
                                    <select class="log-select" id="logMood">
                                        <option value="">— pick mood —</option>
                                        <option value="great">Great</option>
                                        <option value="good">Good</option>
                                        <option value="okay">Okay</option>
                                        <option value="hard">Hard</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <div style="font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--soft);margin-bottom:6px;">Session Note</div>
                                <textarea class="log-textarea" id="logNote" rows="2" placeholder="What did you learn? Any blockers?"></textarea>
                            </div>
                            <button class="log-submit" onclick="logSession()"><span>Log Session ↗</span></button>
                        </div>
                    </div>

                    {{-- SESSION HISTORY --}}
                    <div class="card">
                        <div class="card-title">
                            <div class="card-title-left">⏱ Session History
                                <span style="font-size:12px;font-weight:400;color:var(--soft);">{{ $learning->total_hours_logged }}h total</span>
                            </div>
                        </div>
                        @if($learning->logs->isEmpty())
                            <div style="font-size:13px;color:var(--soft);text-align:center;padding:20px 0;">No sessions logged yet. Start learning!</div>
                        @else
                        @foreach($learning->logs as $log)
                        <div class="log-item">
                            <div class="log-dot-col">
                                <div class="log-dot {{ $log->mood ?? 'good' }}"></div>
                                @if(!$loop->last)<div class="log-line"></div>@endif
                            </div>
                            <div class="log-content">
                                <div class="log-meta">
                                    <span class="log-date">{{ $log->log_date->format('d M Y') }}</span>
                                    <span class="log-hrs">{{ $log->hours_spent }}h</span>
                                    @if($log->progress_before !== $log->progress_after)
                                    <span class="log-prog">{{ $log->progress_before }}% → {{ $log->progress_after }}%</span>
                                    @endif
                                    @if($log->mood)
                                    <span class="log-mood">{!! ['great'=>'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg>','good'=>'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>','okay'=>'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="8" y1="15" x2="16" y2="15"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>','hard'=>'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M16 16s-1.5-2-4-2-4 2-4 2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>'][$log->mood] ?? '' !!}</span>
                                    @endif
                                </div>
                                @if($log->note)
                                <div class="log-note">{{ $log->note }}</div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>

                </div>

                {{-- SIDEBAR --}}
                <div class="detail-side">

                    {{-- QUICK INFO --}}
                    <div class="card">
                        <div class="card-title"><div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg> Info</div></div>
                        <div class="info-list">
                            <div class="info-row">
                                <span class="info-key">Status</span>
                                <span class="info-val">{{ str_replace('_',' ', ucfirst($learning->status)) }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Est. Hours</span>
                                <span class="info-val">{{ $learning->estimated_hours ?? '—' }}h</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Hours Logged</span>
                                <span class="info-val">{{ $learning->total_hours_logged }}h</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Sessions</span>
                                <span class="info-val">{{ $learning->completed_sessions }}{{ $learning->target_sessions ? ' / '.$learning->target_sessions : '' }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-key">Streak</span>
                                <span class="info-val"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg> {{ $learning->streak_days }} days</span>
                            </div>
                            @if($learning->last_activity_date)
                            <div class="info-row">
                                <span class="info-key">Last Active</span>
                                <span class="info-val">{{ $learning->last_activity_date->diffForHumans() }}</span>
                            </div>
                            @endif
                            @if($learning->tags && count($learning->tags))
                            <div class="info-row" style="flex-direction:column;align-items:flex-start;gap:8px;">
                                <span class="info-key">Tags</span>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    @foreach($learning->tags as $tag)
                                    <span style="font-size:11px;padding:3px 9px;border-radius:6px;background:var(--bg);color:var(--soft);font-weight:500;">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- PROMOTE TO PORTFOLIO --}}
                    <div class="card promote-card {{ $learning->promoted_to_portfolio ? 'promoted' : '' }}">
                        <div class="card-title"><div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg> Portfolio</div></div>
                        @if($learning->promoted_to_portfolio)
                            <div style="font-size:13px;color:#2A7A50;margin-bottom:12px;">✓ This skill has been promoted to your portfolio!</div>
                            @if($learning->portfolio)
                            <a href="{{ route('admin.portfolio.edit', $learning->portfolio) }}" class="promoted-link">Edit Portfolio Entry ↗</a>
                            @endif
                        @else
                            <p class="promote-info">Completed this skill? Promote it to your portfolio to showcase your progress as real work.</p>
                            @if($learning->status === 'done')
                            <button class="promote-btn" onclick="openPromoteModal()">→ Promote to Portfolio</button>
                            @else
                            <div style="font-size:12px;color:var(--soft);text-align:center;padding:8px;background:var(--bg);border-radius:10px;">Mark as Done first to promote</div>
                            @endif
                        @endif
                    </div>

                    {{-- RESOURCES --}}
                    @if($learning->resource_url || ($learning->resource_links && count($learning->resource_links)))
                    <div class="card">
                        <div class="card-title"><div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg> Resources</div></div>
                        @if($learning->resource_url)
                        <a href="{{ $learning->resource_url }}" target="_blank" class="resource-link">
                            <span class="resource-link-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
                            <span class="resource-link-text">{{ $learning->resource_url }}</span>
                            <span class="resource-link-arrow">↗</span>
                        </a>
                        @endif
                        @if($learning->resource_links)
                        @foreach($learning->resource_links as $link)
                        <a href="{{ $link['url'] ?? '#' }}" target="_blank" class="resource-link">
                            <span class="resource-link-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg></span>
                            <span class="resource-link-text">{{ $link['title'] ?? $link['url'] ?? '' }}</span>
                            <span class="resource-link-arrow">↗</span>
                        </a>
                        @endforeach
                        @endif
                    </div>
                    @endif

                    {{-- NOTES --}}
                    @if($learning->notes)
                    <div class="card">
                        <div class="card-title"><div class="card-title-left"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg> Notes</div></div>
                        <div style="font-size:13.5px;color:var(--mid);line-height:1.6;white-space:pre-wrap;">{{ $learning->notes }}</div>
                    </div>
                    @endif

                </div>
            </div>

        </main>
    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal-backdrop" id="editModal">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title">Edit Skill Plan</div>
            <button class="modal-close" onclick="closeEditModal()">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.learning.update', $learning) }}">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Title *</label>
                        <div style="display:flex;gap:8px;">
                            <input type="text" name="emoji" class="form-input" style="width:60px;text-align:center;font-size:15px;" value="{{ $learning->emoji }}" placeholder="Tag">
                            <input type="text" name="title" class="form-input" style="flex:1;" value="{{ old('title', $learning->title) }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-row three">
                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select name="skill_category" class="form-select">
                            @foreach(['design'=>'Design','dev'=>'Dev','motion'=>'Motion','video'=>'Video','uiux'=>'UI/UX','other'=>'Other'] as $val => $label)
                            <option value="{{ $val }}" {{ $learning->skill_category === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            @foreach(['high'=>'High','medium'=>'Medium','low'=>'Low'] as $val => $label)
                            <option value="{{ $val }}" {{ $learning->priority === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['todo'=>'To Do','in_progress'=>'In Progress','done'=>'Done'] as $val => $label)
                            <option value="{{ $val }}" {{ $learning->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-input" value="{{ $learning->deadline?->format('Y-m-d') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Progress: <span id="editProgressVal">{{ $learning->progress }}</span>%</label>
                        <input type="range" name="progress" class="progress-slider" min="0" max="100" value="{{ $learning->progress }}" oninput="document.getElementById('editProgressVal').textContent=this.value">
                    </div>
                </div>
                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="2">{{ old('description', $learning->description) }}</textarea>
                    </div>
                </div>
                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-textarea" rows="3" placeholder="Private notes, observations…">{{ old('notes', $learning->notes) }}</textarea>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Estimated Hours</label>
                        <input type="number" name="estimated_hours" class="form-input" value="{{ $learning->estimated_hours }}" min="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tags (comma separated)</label>
                        <input type="text" name="tags" class="form-input" value="{{ implode(', ', $learning->tags ?? []) }}">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-save"><span>Save Changes</span></button>
            </div>
        </form>
    </div>
</div>

{{-- PROMOTE MODAL --}}
<div class="modal-backdrop" id="promoteModal">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/></svg> Promote to Portfolio</div>
            <button class="modal-close" onclick="closePromoteModal()">✕</button>
        </div>
        <div class="modal-body">
            <p style="font-size:13.5px;color:var(--soft);margin-bottom:20px;line-height:1.6;">This will create a new portfolio entry linked to this skill. You can refine it further in the Portfolio section.</p>
            <div class="promote-form">
                <div>
                    <div class="form-label" style="margin-bottom:6px;">Portfolio Title *</div>
                    <input type="text" class="promote-input" id="promTitle" value="{{ $learning->title }}" placeholder="Portfolio entry title">
                </div>
                <div>
                    <div class="form-label" style="margin-bottom:6px;">Category *</div>
                    <select class="promote-select" id="promCategory">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <div class="form-label" style="margin-bottom:6px;">Description</div>
                    <textarea class="form-textarea" id="promDesc" rows="3" placeholder="Describe what you built/learned…">{{ $learning->description }}</textarea>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    <div>
                        <div class="form-label" style="margin-bottom:6px;">Year</div>
                        <input type="number" class="promote-input" id="promYear" value="{{ date('Y') }}" min="2000" max="{{ date('Y') + 2 }}">
                    </div>
                    <div>
                        <div class="form-label" style="margin-bottom:6px;">Publish Status</div>
                        <select class="promote-select" id="promStatus">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closePromoteModal()">Cancel</button>
            <button class="btn-save" onclick="promoteToPortfolio()"><span>Create Portfolio Entry →</span></button>
        </div>
    </div>
</div>

<script>
const CSRF      = document.querySelector('meta[name="csrf-token"]').content;
const PLAN_ID   = {{ $learning->id }};
const BASE_URL  = '{{ url("admin/learning") }}';
const MS_URL    = '{{ url("admin/learning/milestone") }}';
const PROM_URL  = '{{ route("admin.learning.promote", $learning) }}';

// ── MILESTONES ──
async function toggleMilestone(id, el) {
    const res  = await fetch(MS_URL + '/' + id + '/toggle', {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    });
    if (!res.ok) return;
    const data = await res.json();
    el.classList.toggle('done', data.is_completed);
    const label = document.getElementById('ms-label-' + id);
    label.classList.toggle('done', data.is_completed);
    updateMsBar();
}

async function addMilestone() {
    const input = document.getElementById('msAddInput');
    const title = input.value.trim();
    if (!title) return;
    const res = await fetch(BASE_URL + '/' + PLAN_ID + '/milestone', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ title })
    });
    if (!res.ok) return;
    const data = await res.json();
    const list = document.getElementById('milestoneList');
    const row  = document.createElement('div');
    row.className = 'milestone-item';
    row.id = 'ms-' + data.milestone.id;
    const chk = document.createElement('div');
    chk.className = 'ms-check';
    chk.onclick = () => toggleMilestone(data.milestone.id, chk);
    const lbl = document.createElement('span');
    lbl.className = 'ms-label';
    lbl.id = 'ms-label-' + data.milestone.id;
    lbl.textContent = title;
    const del = document.createElement('button');
    del.className = 'ms-del-btn';
    del.textContent = '✕';
    del.onclick = () => deleteMilestone(data.milestone.id);
    row.append(chk, lbl, del);
    list.appendChild(row);
    input.value = '';
    updateMsBar();
}

async function deleteMilestone(id) {
    const res = await fetch(MS_URL + '/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    });
    if (res.ok) { document.getElementById('ms-' + id)?.remove(); updateMsBar(); }
}

function updateMsBar() {
    const total = document.querySelectorAll('#milestoneList .milestone-item').length;
    const done  = document.querySelectorAll('#milestoneList .ms-check.done').length;
    const fill  = document.getElementById('msProgressFill');
    if (fill) fill.style.width = (total > 0 ? (done/total*100) : 0) + '%';
}

// ── LOG SESSION ──
async function logSession() {
    const body = {
        log_date:        document.getElementById('logDate').value,
        hours_spent:     document.getElementById('logHours').value,
        progress_before: {{ $learning->progress }},
        progress_after:  document.getElementById('logProgress').value,
        note:            document.getElementById('logNote').value,
        mood:            document.getElementById('logMood').value || null,
    };
    if (!body.log_date || !body.hours_spent) { alert('Date and hours are required.'); return; }
    const res = await fetch(BASE_URL + '/' + PLAN_ID + '/log', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(body)
    });
    if (res.ok) window.location.reload();
    else alert('Failed to log session. Please try again.');
}

// ── PROMOTE ──
async function promoteToPortfolio() {
    const body = {
        title:       document.getElementById('promTitle').value,
        category_id: document.getElementById('promCategory').value,
        description: document.getElementById('promDesc').value,
        year:        document.getElementById('promYear').value,
        status:      document.getElementById('promStatus').value,
    };
    if (!body.title || !body.category_id) { alert('Title and category are required.'); return; }
    const res  = await fetch(PROM_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(body)
    });
    if (!res.ok) { alert('Failed to promote. Please try again.'); return; }
    const data = await res.json();
    if (data.ok) window.location.href = data.edit_url;
}

// ── MODALS ──
function openEditModal()      { document.getElementById('editModal').classList.add('open'); document.body.style.overflow='hidden'; }
function closeEditModal()     { document.getElementById('editModal').classList.remove('open'); document.body.style.overflow=''; }
function openPromoteModal()   { document.getElementById('promoteModal').classList.add('open'); document.body.style.overflow='hidden'; }
function closePromoteModal()  { document.getElementById('promoteModal').classList.remove('open'); document.body.style.overflow=''; }

['editModal','promoteModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) { this.classList.remove('open'); document.body.style.overflow = ''; }
    });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-backdrop.open').forEach(m => { m.classList.remove('open'); document.body.style.overflow = ''; });
    }
});
</script>
</body>
</html>