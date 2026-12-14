{{-- resources/views/admin/learning/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Learning Tracker — Admin</title>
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
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); min-height: 100vh; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

        .admin-layout { display: flex; min-height: 100vh; }
        .admin-main   { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .admin-content { flex: 1; padding: 32px; }

        /* ── HEADER ── */
        .page-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:28px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) both; }
        .page-eyebrow { font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--soft); display:flex; align-items:center; gap:8px; margin-bottom:6px; }
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,var(--purple),transparent); }
        .page-title { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; }
        .page-subtitle { font-size:13px; color:var(--soft); margin-top:3px; }
        .header-actions { display:flex; gap:10px; align-items:center; }
        .btn-primary { display:inline-flex; align-items:center; gap:7px; padding:11px 22px; border-radius:100px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:var(--dark); text-decoration:none; position:relative; overflow:hidden; transition:transform .2s,box-shadow .2s; }
        .btn-primary::before { content:''; position:absolute; inset:0; background:var(--grad); opacity:0; transition:opacity .3s; }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,21,40,.2); }
        .btn-primary:hover::before { opacity:1; }
        .btn-primary span { position:relative; z-index:1; }

        /* ── STATS ── */
        .stats-row { display:grid; grid-template-columns:repeat(7,1fr); gap:10px; margin-bottom:24px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .05s both; }
        .stat-card { background:white; border-radius:16px; border:1px solid rgba(46,103,200,.1); padding:16px 18px; transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(46,103,200,.1); }
        .stat-label { font-size:10px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--soft); margin-bottom:6px; }
        .stat-value { font-family:'Syne',sans-serif; font-size:24px; font-weight:800; letter-spacing:-1px; }
        .stat-value.purple { background:var(--grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .stat-value.green  { color:#3A8A5A; }
        .stat-value.blue   { color:#3A7ACC; }
        .stat-value.orange { color:#CC7A3A; }
        .stat-value.red    { color:#D0405A; }
        .stat-value.teal   { color:#2A8A8A; }
        .stat-value.gold   { color:#B8860B; }
        .stat-bar { margin-top:8px; height:3px; border-radius:3px; background:rgba(46,103,200,.1); overflow:hidden; }
        .stat-bar-fill { height:100%; border-radius:3px; background:var(--grad); }

        /* ── ACTIVITY HEATMAP ── */
        .activity-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:20px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .08s both; }
        .activity-card { background:white; border-radius:16px; border:1px solid rgba(46,103,200,.1); padding:20px; }
        .activity-title { font-family:'Syne',sans-serif; font-size:13px; font-weight:800; margin-bottom:14px; display:flex; align-items:center; gap:8px; }
        .week-bars { display:flex; align-items:flex-end; gap:6px; height:56px; }
        .week-bar-wrap { flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; }
        .week-bar { width:100%; border-radius:4px 4px 0 0; background:rgba(46,103,200,.12); position:relative; transition:background .2s; min-height:4px; }
        .week-bar.has-data { background:linear-gradient(180deg,var(--purple),var(--pink)); }
        .week-bar:hover { opacity:.8; }
        .week-day { font-size:9px; color:var(--soft); font-weight:600; }
        .week-hrs { font-size:9px; color:var(--mid); font-weight:700; }

        .overdue-list { display:flex; flex-direction:column; gap:8px; }
        .overdue-item { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:rgba(208,64,90,.05); border:1px solid rgba(208,64,90,.1); }
        .overdue-dot { width:8px; height:8px; border-radius:50%; background:#D0405A; flex-shrink:0; animation:pulse 1.5s ease-in-out infinite; }
        @keyframes pulse { 0%,100%{opacity:1}50%{opacity:.4} }
        .overdue-name { font-size:12.5px; font-weight:600; color:var(--dark); flex:1; }
        .overdue-days { font-size:11px; color:#D0405A; font-weight:600; }

        /* ── TOOLBAR ── */
        .toolbar { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:20px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .1s both; }
        .view-toggle { display:flex; background:white; border:1px solid rgba(46,103,200,.12); border-radius:12px; padding:3px; gap:2px; }
        .view-btn { padding:7px 16px; border-radius:9px; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:12px; font-weight:600; color:var(--soft); background:none; transition:all .2s; }
        .view-btn.active { background:var(--dark); color:white; }
        .filter-chips { display:flex; gap:6px; flex-wrap:wrap; flex:1; }
        .chip { padding:6px 14px; border-radius:100px; font-size:12px; font-weight:600; border:1.5px solid rgba(46,103,200,.15); background:white; cursor:pointer; color:var(--soft); transition:all .2s; }
        .chip:hover { border-color:rgba(46,103,200,.35); color:var(--mid); }
        .chip.active { background:var(--dark); color:white; border-color:var(--dark); }
        .search-mini { position:relative; flex-shrink:0; }
        .search-mini input { height:36px; padding:0 14px 0 34px; border-radius:100px; border:1.5px solid rgba(46,103,200,.12); background:white; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; width:200px; transition:border-color .2s,box-shadow .2s; }
        .search-mini input:focus { border-color:rgba(46,103,200,.4); box-shadow:0 0 0 3px rgba(46,103,200,.07); }
        .search-mini input::placeholder { color:rgba(138,127,168,.5); }
        .search-mini-icon { position:absolute; left:11px; top:50%; transform:translateY(-50%); font-size:13px; opacity:.35; pointer-events:none; }

        /* ── KANBAN ── */
        .kanban { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .15s both; }
        .kanban.hidden { display:none; }
        .kanban-col { background:rgba(46,103,200,.04); border-radius:20px; border:1px solid rgba(46,103,200,.1); display:flex; flex-direction:column; min-height:400px; }
        .kanban-col-header { padding:18px 18px 14px; display:flex; align-items:center; gap:10px; border-bottom:1px solid rgba(46,103,200,.08); }
        .kanban-col-dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
        .kanban-col-dot.todo { background:#8A7FA8; }
        .kanban-col-dot.in_progress { background:linear-gradient(135deg,var(--purple),var(--pink)); }
        .kanban-col-dot.done { background:#4CAF72; }
        .kanban-col-title { font-family:'Syne',sans-serif; font-size:13px; font-weight:800; flex:1; }
        .kanban-col-count { font-size:11px; font-weight:600; padding:2px 9px; border-radius:100px; background:rgba(46,103,200,.12); color:var(--soft); }
        .kanban-col-body { padding:12px; flex:1; display:flex; flex-direction:column; gap:8px; }

        /* ── TASK CARD ── */
        .task-card { background:white; border-radius:14px; border:1px solid rgba(46,103,200,.1); padding:14px; cursor:pointer; transition:transform .2s,box-shadow .2s,border-color .2s; position:relative; overflow:hidden; animation:fadeUp .3s cubic-bezier(.16,1,.3,1) both; }
        .task-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(46,103,200,.12); border-color:rgba(46,103,200,.25); }
        .task-card-accent { position:absolute; top:0; left:0; right:0; height:3px; }
        .task-card-top { display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:8px; }
        .task-emoji { font-size:18px; flex-shrink:0; line-height:1; }
        .task-title { font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:var(--dark); line-height:1.3; flex:1; }
        .task-actions { display:flex; gap:4px; opacity:0; transition:opacity .15s; }
        .task-card:hover .task-actions { opacity:1; }
        .task-action-btn { width:24px; height:24px; border-radius:7px; border:none; background:none; cursor:pointer; color:var(--soft); font-size:12px; display:flex; align-items:center; justify-content:center; transition:background .15s; }
        .task-action-btn:hover { background:rgba(46,103,200,.1); color:var(--dark); }
        .task-action-btn.del:hover { background:rgba(208,64,90,.08); color:#D0405A; }

        .task-meta { display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:8px; }
        .task-cat { font-size:10px; font-weight:700; padding:3px 9px; border-radius:100px; text-transform:uppercase; letter-spacing:.8px; }
        .task-cat.design  { background:rgba(198,222,255,.5); color:#3A7ACC; }
        .task-cat.dev     { background:rgba(200,245,220,.5); color:#3A8C5A; }
        .task-cat.motion  { background:rgba(221,208,255,.5); color:#7A5ACC; }
        .task-cat.video   { background:rgba(255,214,236,.5); color:#CC5A8C; }
        .task-cat.uiux    { background:rgba(255,227,200,.5); color:#CC7A3A; }
        .task-cat.other   { background:rgba(200,200,200,.2); color:#6A6A7A; }
        .priority-dot { width:7px; height:7px; border-radius:50%; flex-shrink:0; }
        .priority-dot.high { background:#D0405A; }
        .priority-dot.medium { background:#FFA870; }
        .priority-dot.low { background:#4CAF72; }
        .task-deadline { font-size:10.5px; font-weight:600; margin-left:auto; display:flex; align-items:center; gap:4px; }
        .task-deadline.overdue { color:#D0405A; }
        .task-deadline.ok { color:var(--soft); }

        .task-progress { margin-bottom:8px; }
        .task-progress-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; }
        .task-progress-label { font-size:10px; color:var(--soft); }
        .task-progress-pct { font-size:11px; font-weight:700; color:var(--mid); }
        .task-progress-bar { height:5px; border-radius:5px; background:rgba(46,103,200,.1); overflow:hidden; }
        .task-progress-fill { height:100%; border-radius:5px; background:var(--grad); transition:width .4s; }

        .task-milestones { display:flex; gap:3px; margin-bottom:8px; }
        .ms-dot { width:8px; height:8px; border-radius:50%; background:rgba(46,103,200,.15); flex-shrink:0; transition:background .2s; }
        .ms-dot.done { background:linear-gradient(135deg,var(--purple),var(--pink)); }

        .task-footer { display:flex; align-items:center; gap:8px; margin-top:8px; padding-top:8px; border-top:1px solid rgba(46,103,200,.07); }
        .task-streak { font-size:10px; color:var(--soft); display:flex; align-items:center; gap:3px; }
        .task-hours  { font-size:10px; color:var(--soft); display:flex; align-items:center; gap:3px; }
        .task-promoted { margin-left:auto; font-size:10px; font-weight:600; color:#3A8A5A; background:rgba(76,175,114,.1); padding:2px 7px; border-radius:5px; }

        /* ── LIST VIEW ── */
        .list-view { display:none; animation:fadeUp .4s cubic-bezier(.16,1,.3,1) .15s both; }
        .list-view.active { display:block; }
        .list-table { width:100%; border-collapse:collapse; }
        .list-table th { font-size:10px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--soft); padding:12px 16px; text-align:left; border-bottom:1px solid rgba(46,103,200,.08); background:rgba(46,103,200,.03); }
        .list-table td { padding:13px 16px; border-bottom:1px solid rgba(46,103,200,.06); font-size:13px; color:var(--mid); vertical-align:middle; }
        .list-table tbody tr { transition:background .15s; cursor:pointer; }
        .list-table tbody tr:hover { background:rgba(46,103,200,.03); }
        .list-table-wrap { background:white; border-radius:20px; border:1px solid rgba(46,103,200,.1); overflow:hidden; }
        .list-status { display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:600; padding:4px 10px; border-radius:100px; }
        .list-status.todo { background:rgba(138,127,168,.1); color:var(--soft); }
        .list-status.in_progress { background:rgba(46,103,200,.12); color:#7A5ACC; }
        .list-status.done { background:rgba(76,175,114,.1); color:#3A8A5A; }
        .list-mini-bar { height:4px; border-radius:4px; background:rgba(46,103,200,.1); overflow:hidden; width:80px; display:inline-block; vertical-align:middle; margin-left:6px; }
        .list-mini-fill { height:100%; border-radius:4px; background:var(--grad); }

        /* ── MODAL ── */
        .modal-backdrop { position:fixed; inset:0; z-index:1000; background:rgba(26,21,40,.6); backdrop-filter:blur(8px); display:flex; align-items:center; justify-content:center; opacity:0; pointer-events:none; transition:opacity .25s; }
        .modal-backdrop.open { opacity:1; pointer-events:all; }
        .modal-card { background:white; border-radius:24px; width:min(700px,95vw); max-height:90vh; overflow-y:auto; transform:translateY(20px) scale(.97); transition:transform .3s cubic-bezier(.16,1,.3,1); box-shadow:0 32px 80px rgba(26,21,40,.18); }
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
        .form-select { cursor:pointer; }
        .progress-slider { width:100%; margin-top:6px; accent-color:var(--purple); }

        /* Milestones in modal */
        .milestone-list { display:flex; flex-direction:column; gap:6px; margin-bottom:8px; }
        .milestone-input-row { display:flex; gap:6px; align-items:center; }
        .milestone-input-row input { flex:1; padding:8px 12px; border-radius:10px; border:1.5px solid rgba(46,103,200,.15); background:var(--bg); font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); outline:none; }
        .milestone-input-row input:focus { border-color:rgba(46,103,200,.4); background:white; }
        .ms-remove-btn { width:28px; height:28px; border-radius:8px; border:none; background:none; cursor:pointer; color:var(--soft); font-size:14px; display:flex; align-items:center; justify-content:center; transition:all .15s; flex-shrink:0; }
        .ms-remove-btn:hover { background:rgba(208,64,90,.08); color:#D0405A; }
        .add-ms-btn { display:inline-flex; align-items:center; gap:5px; font-size:12px; color:var(--soft); background:none; border:1.5px dashed rgba(46,103,200,.2); border-radius:10px; padding:7px 14px; cursor:pointer; transition:all .2s; font-family:'DM Sans',sans-serif; }
        .add-ms-btn:hover { border-color:var(--purple); color:var(--purple); }

        /* Color picker */
        .color-picker { display:flex; gap:8px; flex-wrap:wrap; }
        .color-swatch { width:28px; height:28px; border-radius:8px; cursor:pointer; border:2px solid transparent; transition:transform .15s,border-color .15s; }
        .color-swatch:hover { transform:scale(1.15); }
        .color-swatch.selected { border-color:var(--dark); transform:scale(1.1); }

        .btn-cancel { padding:11px 22px; border-radius:100px; border:1.5px solid rgba(46,103,200,.2); background:none; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--mid); transition:all .2s; }
        .btn-cancel:hover { background:var(--bg); }
        .btn-save { padding:11px 28px; border-radius:100px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:var(--dark); position:relative; overflow:hidden; transition:transform .2s,box-shadow .2s; }
        .btn-save::before { content:''; position:absolute; inset:0; background:var(--grad); opacity:0; transition:opacity .3s; }
        .btn-save:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(26,21,40,.2); }
        .btn-save:hover::before { opacity:1; }
        .btn-save span { position:relative; z-index:1; }

        /* Delete modal */
        .modal-del { text-align:center; padding:36px; }
        .modal-del-icon { font-size:40px; margin-bottom:16px; }
        .modal-del-title { font-family:'Syne',sans-serif; font-size:20px; font-weight:800; margin-bottom:8px; }
        .modal-del-sub { font-size:14px; color:var(--soft); margin-bottom:28px; }
        .modal-del-btns { display:flex; gap:10px; }
        .btn-del-confirm { flex:1; padding:13px; border-radius:14px; border:none; cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white; background:#D0405A; transition:transform .2s; }
        .btn-del-confirm:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(208,64,90,.3); }

        .flash { padding:14px 20px; border-radius:14px; font-size:13px; margin-bottom:20px; display:flex; align-items:center; gap:10px; animation:fadeUp .3s both; }
        .flash.success { background:rgba(76,175,114,.1); border:1px solid rgba(76,175,114,.25); color:#2A7A50; }

        @media (max-width:1100px) { .stats-row{grid-template-columns:repeat(4,1fr);} }
        @media (max-width:900px) { .admin-main{margin-left:0;} .admin-content{padding:20px;} .kanban{grid-template-columns:1fr;} .stats-row{grid-template-columns:repeat(3,1fr);} .activity-row{grid-template-columns:1fr;} .form-row{grid-template-columns:1fr;} }
        @media (max-width:600px) { .stats-row{grid-template-columns:repeat(2,1fr);} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Learning Tracker'])
        <main class="admin-content">

            @if(session('success'))
            <div class="flash success">✓ {{ session('success') }}</div>
            @endif

            {{-- Header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Growth</div>
                    <h1 class="page-title">Learning Tracker</h1>
                    <p class="page-subtitle">{{ $stats['total'] }} skills tracked · {{ $stats['total_hours'] }}h logged · {{ $stats['promoted'] }} promoted to portfolio</p>
                </div>
                <div class="header-actions">
                    <button class="btn-primary" onclick="openAddModal()">
                        <span>+</span><span>Add Skill</span>
                    </button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-label">Total</div>
                    <div class="stat-value purple">{{ $stats['total'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:100%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Done</div>
                    <div class="stat-value green">{{ $stats['done'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $stats['total'] ? ($stats['done']/$stats['total']*100) : 0 }}%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">In Progress</div>
                    <div class="stat-value blue">{{ $stats['in_progress'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $stats['total'] ? ($stats['in_progress']/$stats['total']*100) : 0 }}%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">To Do</div>
                    <div class="stat-value orange">{{ $stats['todo'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $stats['total'] ? ($stats['todo']/$stats['total']*100) : 0 }}%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Overdue</div>
                    <div class="stat-value red">{{ $stats['overdue'] }}</div>
                    <div class="stat-bar" style="background:rgba(208,64,90,.1);"><div class="stat-bar-fill" style="background:linear-gradient(90deg,#D0405A,#FF8080);width:{{ $stats['total'] ? ($stats['overdue']/$stats['total']*100) : 0 }}%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Hours Logged</div>
                    <div class="stat-value teal">{{ $stats['total_hours'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ min(100, $stats['total_hours'] / max(1, $plans->sum('estimated_hours')) * 100) }}%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">→ Portfolio</div>
                    <div class="stat-value gold">{{ $stats['promoted'] }}</div>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:{{ $stats['done'] ? ($stats['promoted']/$stats['done']*100) : 0 }}%"></div></div>
                </div>
            </div>

            {{-- Activity + Overdue --}}
            <div class="activity-row">
                <div class="activity-card">
                    <div class="activity-title"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg> Weekly Activity</div>
                    @php
                        $days = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
                        $maxHrs = collect($weeklyActivity)->max('hours') ?: 1;
                        $weekDates = [];
                        for ($i = 6; $i >= 0; $i--) {
                            $weekDates[] = now()->subDays($i)->format('Y-m-d');
                        }
                    @endphp
                    <div class="week-bars">
                        @foreach($weekDates as $idx => $date)
                        @php
                            $log = $weeklyActivity[$date] ?? null;
                            $hrs = $log ? (float)$log->hours : 0;
                            $pct = $maxHrs > 0 ? ($hrs / $maxHrs * 100) : 0;
                            $dayLabel = \Carbon\Carbon::parse($date)->format('D');
                        @endphp
                        <div class="week-bar-wrap">
                            <div style="font-size:9px;color:var(--mid);font-weight:700;">{{ $hrs > 0 ? $hrs.'h' : '' }}</div>
                            <div class="week-bar {{ $hrs > 0 ? 'has-data' : '' }}" style="height:{{ max(4, $pct * 0.48) }}px;" title="{{ $date }}: {{ $hrs }}h"></div>
                            <div class="week-day">{{ $dayLabel }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="activity-card">
                    <div class="activity-title"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Overdue & Urgent</div>
                    @php
                        $overduePlans = $plans->filter(fn($p) => $p->is_overdue)->sortBy(fn($p) => $p->deadline)->take(4);
                    @endphp
                    @if($overduePlans->isEmpty())
                        <div style="font-size:13px;color:var(--soft);text-align:center;padding:20px 0;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg> Nothing overdue!</div>
                    @else
                        <div class="overdue-list">
                            @foreach($overduePlans as $op)
                            <div class="overdue-item" onclick="window.location='{{ route('admin.learning.show', $op) }}';" style="cursor:pointer;">
                                <span class="overdue-dot"></span>
                                <span class="overdue-name">@if($op->emoji){{ $op->emoji }} @else<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;margin-right:4px;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>@endif{{ $op->title }}</span>
                                <span class="overdue-days">{{ $op->deadline->diffForHumans() }}</span>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Toolbar --}}
            <div class="toolbar">
                <div class="view-toggle">
                    <button class="view-btn active" id="kanbanBtn" onclick="setView('kanban')">⊞ Board</button>
                    <button class="view-btn" id="listBtn" onclick="setView('list')">☰ List</button>
                </div>
                <div class="filter-chips">
                    <button class="chip active" onclick="filterCat(this,'all')">All</button>
                    <button class="chip" onclick="filterCat(this,'design')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.93 0 1.65-.75 1.65-1.69 0-.43-.18-.83-.44-1.12-.29-.29-.44-.65-.44-1.13a1.64 1.64 0 0 1 1.67-1.67h2c3.05 0 5.55-2.5 5.55-5.55C21.97 6.01 17.46 2 12 2z"/></svg> Design</button>
                    <button class="chip" onclick="filterCat(this,'dev')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg> Dev</button>
                    <button class="chip" onclick="filterCat(this,'motion')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg> Motion</button>
                    <button class="chip" onclick="filterCat(this,'video')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/></svg> Video</button>
                    <button class="chip" onclick="filterCat(this,'uiux')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg> UI/UX</button>
                    <button class="chip" onclick="filterCat(this,'other')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><line x1="12" y1="17" x2="12" y2="22"/><path d="M5 17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1v4.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24Z"/></svg> Other</button>
                </div>
                <div class="search-mini">
                    <span class="search-mini-icon">⌕</span>
                    <input type="search" placeholder="Search…" oninput="filterSearch(this.value)">
                </div>
            </div>

            {{-- KANBAN --}}
            <div class="kanban" id="kanbanBoard">
                @foreach(['todo' => ['label'=>'To Do','dot'=>'todo'], 'in_progress' => ['label'=>'In Progress','dot'=>'in_progress'], 'done' => ['label'=>'Done','dot'=>'done']] as $status => $meta)
                <div class="kanban-col" id="col-{{ $status }}" ondragover="onDragOver(event)" ondrop="onDrop(event,'{{ $status }}')">
                    <div class="kanban-col-header">
                        <span class="kanban-col-dot {{ $meta['dot'] }}"></span>
                        <span class="kanban-col-title">{{ $meta['label'] }}</span>
                        <span class="kanban-col-count" id="cnt-{{ $status }}">{{ $byStatus[$status]->count() }}</span>
                    </div>
                    <div class="kanban-col-body" id="body-{{ $status }}">
                        @foreach($byStatus[$status] as $i => $plan)
                        @php
                            $accentColors = ['purple'=>'linear-gradient(90deg,#2E67C8,#4A89EB)','pink'=>'linear-gradient(90deg,#4A89EB,#FFA870)','blue'=>'linear-gradient(90deg,#6BB5FF,#2E67C8)','green'=>'linear-gradient(90deg,#4CAF72,#6BB5FF)','orange'=>'linear-gradient(90deg,#FFA870,#4A89EB)'];
                            $accent = $accentColors[$plan->cover_color] ?? $accentColors['purple'];
                            $milestones = $plan->milestones;
                            $msTotal = $milestones->count();
                            $msDone  = $milestones->where('is_completed', true)->count();
                        @endphp
                        <div class="task-card"
                             data-id="{{ $plan->id }}"
                             data-cat="{{ $plan->skill_category }}"
                             data-title="{{ strtolower($plan->title) }}"
                             draggable="true"
                             ondragstart="onDragStart(event, {{ $plan->id }})"
                             style="animation-delay:{{ $i * 0.04 }}s">
                            <div class="task-card-accent" style="background:{{ $accent }}"></div>
                            <div class="task-card-top">
                                <span class="task-emoji">@if($plan->emoji){{ $plan->emoji }}@else<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>@endif</span>
                                <span class="task-title">{{ $plan->title }}</span>
                                <div class="task-actions">
                                    <button class="task-action-btn" onclick="event.stopPropagation(); window.location='{{ route('admin.learning.show', $plan) }}';" title="Open detail">↗</button>
                                    <button class="task-action-btn" onclick="event.stopPropagation(); openEditModal({{ $plan->id }})" title="Quick edit">✎</button>
                                    <button class="task-action-btn del" onclick="event.stopPropagation(); openDeleteModal({{ $plan->id }}, '{{ addslashes($plan->title) }}')" title="Delete">✕</button>
                                </div>
                            </div>

                            <div class="task-meta">
                                <span class="task-cat {{ $plan->skill_category }}">{{ $plan->skill_category }}</span>
                                <span class="priority-dot {{ $plan->priority }}" title="{{ $plan->priority }} priority"></span>
                                @if($plan->deadline)
                                <span class="task-deadline {{ $plan->is_overdue ? 'overdue' : 'ok' }}">
                                    @if($plan->is_overdue)<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>@else<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>@endif {{ $plan->deadline->format('d M') }}
                                </span>
                                @endif
                            </div>

                            <div class="task-progress">
                                <div class="task-progress-top">
                                    <span class="task-progress-label">Progress</span>
                                    <span class="task-progress-pct">{{ $plan->progress }}%</span>
                                </div>
                                <div class="task-progress-bar">
                                    <div class="task-progress-fill" style="width:{{ $plan->progress }}%"></div>
                                </div>
                            </div>

                            @if($msTotal > 0)
                            <div class="task-milestones" title="{{ $msDone }}/{{ $msTotal }} milestones">
                                @foreach($milestones->take(8) as $ms)
                                <div class="ms-dot {{ $ms->is_completed ? 'done' : '' }}"></div>
                                @endforeach
                                @if($msTotal > 8)<span style="font-size:9px;color:var(--soft);">+{{ $msTotal - 8 }}</span>@endif
                            </div>
                            @endif

                            <div class="task-footer">
                                @if($plan->streak_days > 1)
                                <span class="task-streak"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg> {{ $plan->streak_days }}d</span>
                                @endif
                                @if($plan->total_hours_logged > 0)
                                <span class="task-hours">⏱ {{ $plan->total_hours_logged }}h</span>
                                @endif
                                @if($plan->promoted_to_portfolio)
                                <span class="task-promoted">→ Portfolio</span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>

            {{-- LIST VIEW --}}
            <div class="list-view" id="listView">
                <div class="list-table-wrap">
                    <table class="list-table">
                        <thead>
                            <tr>
                                <th>Skill</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Progress</th>
                                <th>Milestones</th>
                                <th>Status</th>
                                <th>Deadline</th>
                                <th>Hours</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="listBody">
                            @foreach($plans as $plan)
                            @php
                                $msTotal = $plan->milestones->count();
                                $msDone  = $plan->milestones->where('is_completed', true)->count();
                            @endphp
                            <tr onclick="window.location='{{ route('admin.learning.show', $plan) }}';"
                                data-cat="{{ $plan->skill_category }}"
                                data-title="{{ strtolower($plan->title) }}">
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span style="font-size:16px;">@if($plan->emoji){{ $plan->emoji }}@else<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>@endif</span>
                                        <div>
                                            <div style="font-weight:600;color:var(--dark);">{{ $plan->title }}</div>
                                            @if($plan->description)
                                            <div style="font-size:11.5px;color:var(--soft);margin-top:1px;">{{ Str::limit($plan->description,50) }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><span class="task-cat {{ $plan->skill_category }}">{{ $plan->skill_category }}</span></td>
                                <td><span class="priority-dot {{ $plan->priority }}" style="display:inline-block;"></span> <span style="font-size:12px;">{{ ucfirst($plan->priority) }}</span></td>
                                <td>
                                    <span style="font-size:12px;font-weight:700;color:var(--mid);">{{ $plan->progress }}%</span>
                                    <span class="list-mini-bar"><span class="list-mini-fill" style="width:{{ $plan->progress }}%"></span></span>
                                </td>
                                <td style="font-size:12px;">
                                    @if($msTotal > 0)
                                        <span style="color:var(--mid);">{{ $msDone }}/{{ $msTotal }}</span>
                                    @else
                                        <span style="color:rgba(138,127,168,.35);">—</span>
                                    @endif
                                </td>
                                <td><span class="list-status {{ $plan->status }}">{{ str_replace('_',' ',ucfirst($plan->status)) }}</span></td>
                                <td style="font-size:12px;">
                                    @if($plan->deadline)
                                        <span class="{{ $plan->is_overdue ? 'task-deadline overdue' : 'task-deadline ok' }}">
                                            @if($plan->is_overdue)<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>@else<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.15em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>@endif {{ $plan->deadline->format('d M Y') }}
                                        </span>
                                    @else
                                        <span style="color:rgba(138,127,168,.35);">—</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--mid);">{{ $plan->total_hours_logged > 0 ? $plan->total_hours_logged.'h' : '—' }}</td>
                                <td>
                                    <button onclick="event.stopPropagation(); openDeleteModal({{ $plan->id }}, '{{ addslashes($plan->title) }}')"
                                        style="width:28px;height:28px;border-radius:8px;border:1px solid rgba(46,103,200,.14);background:none;cursor:pointer;color:var(--soft);font-size:12px;transition:all .15s;"
                                        onmouseover="this.style.color='#D0405A';this.style.background='rgba(208,64,90,.07)'"
                                        onmouseout="this.style.color='var(--soft)';this.style.background='none'">✕</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

{{-- ADD/EDIT MODAL --}}
<div class="modal-backdrop" id="planModal">
    <div class="modal-card">
        <div class="modal-header">
            <div class="modal-title" id="modalTitle">Add Skill Plan</div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <form id="planForm" method="POST">
            @csrf
            <span id="methodField"></span>
            <div class="modal-body">

                <div class="form-row" style="margin-bottom:14px;">
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label">Skill / Title *</label>
                        <div style="display:flex;gap:8px;">
                            <input type="text" name="emoji" id="f_emoji" class="form-input" style="width:60px;text-align:center;font-size:20px;" placeholder="" maxlength="10">
                            <input type="text" name="title" class="form-input" style="flex:1;" placeholder="e.g. Figma Auto Layout, React Hooks…" required id="f_title">
                        </div>
                    </div>
                </div>

                <div class="form-row three">
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select name="skill_category" class="form-select" id="f_category" required>
                            <option value="design">Design</option>
                            <option value="dev">Dev</option>
                            <option value="motion">Motion</option>
                            <option value="video">Video</option>
                            <option value="uiux">UI/UX</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Priority *</label>
                        <select name="priority" class="form-select" id="f_priority" required>
                            <option value="high">High</option>
                            <option value="medium" selected>Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty" class="form-select" id="f_difficulty">
                            <option value="beginner">Beginner</option>
                            <option value="intermediate" selected>Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Status *</label>
                        <select name="status" class="form-select" id="f_status" required onchange="onStatusChange(this.value)">
                            <option value="todo">⬜ To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-input" id="f_deadline">
                    </div>
                </div>

                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Progress: <span id="progressVal">0</span>%</label>
                        <input type="range" name="progress" class="progress-slider" id="f_progress" min="0" max="100" value="0" oninput="document.getElementById('progressVal').textContent=this.value">
                    </div>
                </div>

                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Card Color</label>
                        <div class="color-picker">
                            @foreach(['purple'=>'linear-gradient(135deg,#2E67C8,#4A89EB)', 'pink'=>'linear-gradient(135deg,#4A89EB,#FFA870)', 'blue'=>'linear-gradient(135deg,#6BB5FF,#2E67C8)', 'green'=>'linear-gradient(135deg,#4CAF72,#6BB5FF)', 'orange'=>'linear-gradient(135deg,#FFA870,#4A89EB)'] as $color => $grad)
                            <div class="color-swatch {{ $color === 'purple' ? 'selected' : '' }}" style="background:{{ $grad }};" onclick="selectColor('{{ $color }}')" data-color="{{ $color }}"></div>
                            @endforeach
                        </div>
                        <input type="hidden" name="cover_color" id="f_cover_color" value="purple">
                    </div>
                </div>

                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" id="f_description" placeholder="What will you learn? Goals, motivation…" rows="2"></textarea>
                    </div>
                </div>

                <div class="form-row" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Estimated Hours</label>
                        <input type="number" name="estimated_hours" class="form-input" id="f_estimated_hours" min="1" placeholder="e.g. 20">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Target Sessions</label>
                        <input type="number" name="target_sessions" class="form-input" id="f_target_sessions" min="1" placeholder="e.g. 10">
                    </div>
                </div>

                <div class="form-row full" style="margin-bottom:14px;">
                    <div class="form-group">
                        <label class="form-label">Tags <span style="font-weight:400;text-transform:none;letter-spacing:0;">(comma separated)</span></label>
                        <input type="text" name="tags" class="form-input" id="f_tags" placeholder="figma, auto-layout, components">
                    </div>
                </div>

                <div class="form-row full" style="margin-bottom:0;">
                    <div class="form-group">
                        <label class="form-label">Milestones <span style="font-weight:400;text-transform:none;letter-spacing:0;">(add on creation)</span></label>
                        <div class="milestone-list" id="milestoneInputList"></div>
                        <button type="button" class="add-ms-btn" onclick="addMilestoneInput()">+ Add milestone</button>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button type="submit" class="btn-save"><span id="saveLabel">Add Plan</span></button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-card modal-del">
        <div class="modal-del-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
        <div class="modal-del-title">Remove this skill?</div>
        <p class="modal-del-sub" id="deleteModalSub">This action cannot be undone.</p>
        <div class="modal-del-btns">
            <button class="btn-cancel" onclick="closeDeleteModal()" style="flex:1;">Cancel</button>
            <button class="btn-del-confirm" id="deleteConfirmBtn">Remove</button>
        </div>
    </div>
</div>

@php
$plansJson = $plans->map(function($p) {
    return [
        'id'             => $p->id,
        'title'          => $p->title,
        'description'    => $p->description,
        'skill_category' => $p->skill_category,
        'status'         => $p->status,
        'priority'       => $p->priority,
        'difficulty'     => $p->difficulty,
        'progress'       => $p->progress,
        'deadline'       => $p->deadline ? $p->deadline->format('Y-m-d') : null,
        'resource_url'   => $p->resource_url,
        'tags'           => $p->tags ?? [],
        'estimated_hours'=> $p->estimated_hours,
        'actual_hours'   => $p->actual_hours,
        'emoji'          => $p->emoji,
        'cover_color'    => $p->cover_color,
        'target_sessions'=> $p->target_sessions,
    ];
});
@endphp

<script>
const PLANS = @json($plansJson);
const ROUTES = {
    store:      '{{ route("admin.learning.store") }}',
    updateBase: '{{ url("admin/learning") }}',
    statusBase: '{{ url("admin/learning") }}',
    destroyBase:'{{ url("admin/learning") }}',
};
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ── VIEW TOGGLE ──
function setView(v) {
    document.getElementById('kanbanBoard').classList.toggle('hidden', v === 'list');
    document.getElementById('listView').classList.toggle('active', v === 'list');
    document.getElementById('kanbanBtn').classList.toggle('active', v === 'kanban');
    document.getElementById('listBtn').classList.toggle('active', v === 'list');
}

// ── FILTER ──
let activeCat = 'all';
function filterCat(btn, cat) {
    document.querySelectorAll('.filter-chips .chip').forEach(c => c.classList.remove('active'));
    btn.classList.add('active');
    activeCat = cat;
    applyFilter();
}
function filterSearch(q) { applyFilter(q); }
function applyFilter(q = document.querySelector('.search-mini input').value.toLowerCase()) {
    document.querySelectorAll('.task-card').forEach(c => {
        c.style.display = (activeCat === 'all' || c.dataset.cat === activeCat) && c.dataset.title.includes(q) ? '' : 'none';
    });
    document.querySelectorAll('#listBody tr').forEach(r => {
        r.style.display = (activeCat === 'all' || r.dataset.cat === activeCat) && r.dataset.title.includes(q) ? '' : 'none';
    });
}

// ── COLOR PICKER ──
function selectColor(color) {
    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));
    document.querySelector('[data-color="' + color + '"]').classList.add('selected');
    document.getElementById('f_cover_color').value = color;
}

// ── MILESTONES (modal) ──
let msCount = 0;
function addMilestoneInput(val = '') {
    const list = document.getElementById('milestoneInputList');
    const idx  = msCount++;
    const row  = document.createElement('div');
    row.className = 'milestone-input-row';
    row.innerHTML = '<input type="text" name="milestones[]" placeholder="Milestone ' + (idx+1) + '…" value="' + val + '">'
                  + '<button type="button" class="ms-remove-btn" onclick="this.parentElement.remove()">✕</button>';
    list.appendChild(row);
    row.querySelector('input').focus();
}

// ── MODALS ──
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Skill Plan';
    document.getElementById('saveLabel').textContent  = 'Add Plan';
    document.getElementById('planForm').action        = ROUTES.store;
    document.getElementById('methodField').innerHTML  = '';
    clearForm();
    document.getElementById('planModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function openEditModal(id) {
    const p = PLANS.find(x => x.id === id);
    if (!p) return;
    document.getElementById('modalTitle').textContent = 'Edit Skill Plan';
    document.getElementById('saveLabel').textContent  = 'Save Changes';
    document.getElementById('planForm').action        = ROUTES.updateBase + '/' + id;
    document.getElementById('methodField').innerHTML  = '<input type="hidden" name="_method" value="PUT">';
    fillForm(p);
    document.getElementById('planModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function clearForm() {
    ['f_title','f_description','f_deadline','f_tags','f_estimated_hours','f_target_sessions','f_emoji'].forEach(id => {
        document.getElementById(id).value = '';
    });
    document.getElementById('f_category').value   = 'design';
    document.getElementById('f_priority').value   = 'medium';
    document.getElementById('f_difficulty').value = 'intermediate';
    document.getElementById('f_status').value     = 'todo';
    document.getElementById('f_progress').value   = 0;
    document.getElementById('progressVal').textContent = '0';
    document.getElementById('milestoneInputList').innerHTML = '';
    selectColor('purple');
    msCount = 0;
}

function fillForm(p) {
    document.getElementById('f_title').value          = p.title || '';
    document.getElementById('f_emoji').value          = p.emoji || '';
    document.getElementById('f_description').value    = p.description || '';
    document.getElementById('f_category').value       = p.skill_category || 'design';
    document.getElementById('f_priority').value       = p.priority || 'medium';
    document.getElementById('f_difficulty').value     = p.difficulty || 'intermediate';
    document.getElementById('f_status').value         = p.status || 'todo';
    document.getElementById('f_deadline').value       = p.deadline || '';
    document.getElementById('f_tags').value           = (p.tags || []).join(', ');
    document.getElementById('f_estimated_hours').value= p.estimated_hours || '';
    document.getElementById('f_target_sessions').value= p.target_sessions || '';
    const prog = p.progress || 0;
    document.getElementById('f_progress').value       = prog;
    document.getElementById('progressVal').textContent = prog;
    document.getElementById('milestoneInputList').innerHTML = '';
    selectColor(p.cover_color || 'purple');
    msCount = 0;
}

function onStatusChange(val) {
    if (val === 'done') {
        document.getElementById('f_progress').value = 100;
        document.getElementById('progressVal').textContent = '100';
    }
}

function closeModal() {
    document.getElementById('planModal').classList.remove('open');
    document.body.style.overflow = '';
}

// ── DELETE ──
function openDeleteModal(id, title) {
    document.getElementById('deleteModalSub').textContent = '"' + title + '" will be permanently removed.';
    document.getElementById('deleteConfirmBtn').onclick = () => deletePlan(id);
    document.getElementById('deleteModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
    document.body.style.overflow = '';
}
async function deletePlan(id) {
    const res = await fetch(ROUTES.destroyBase + '/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
    });
    if (res.ok) window.location.reload();
}

// ── DRAG & DROP ──
let draggingId = null;
function onDragStart(e, id) {
    draggingId = id;
    e.target.classList.add('dragging');
    setTimeout(() => e.target.classList.remove('dragging'), 0);
}
function onDragOver(e) { e.preventDefault(); }
async function onDrop(e, newStatus) {
    e.preventDefault();
    if (!draggingId) return;
    const res = await fetch(ROUTES.statusBase + '/' + draggingId + '/status', {
        method: 'PATCH',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ status: newStatus })
    });
    if (res.ok) window.location.reload();
}

// ── MODAL CLOSE ──
['planModal','deleteModal'].forEach(id => {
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