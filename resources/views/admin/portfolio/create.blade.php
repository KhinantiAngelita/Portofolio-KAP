{{-- resources/views/admin/portfolio/create.blade.php --}}
{{-- Same file used for edit — pass $portfolio variable for edit mode --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($portfolio) ? 'Edit Work' : 'Add New Work' }} — Admin</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#C6DEFF; --pink:#FFE566; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F4F8FE; --grad-main:linear-gradient(135deg,#2E67C8,#4A89EB);
            --sidebar-w:260px;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--dark); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content { flex:1; padding:32px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HEADER ── */
        .page-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:28px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both;
        }
        .page-back {
            display:inline-flex; align-items:center; gap:8px;
            font-size:13px; color:var(--soft); text-decoration:none;
            padding:8px 16px; border-radius:100px;
            border:1.5px solid rgba(46,103,200,0.15); background:white;
            transition:all 0.2s;
        }
        .page-back:hover { color:var(--dark); border-color:rgba(46,103,200,0.35); background:rgba(46,103,200,0.05); }
        .page-back-arrow { transition:transform 0.2s; }
        .page-back:hover .page-back-arrow { transform:translateX(-3px); }

        .page-eyebrow {
            font-size:11px; font-weight:600; letter-spacing:2px;
            text-transform:uppercase; color:var(--soft); margin-bottom:4px;
        }
        .page-title {
            font-family:'Syne',sans-serif; font-size:26px; font-weight:800;
            letter-spacing:-1px; color:var(--dark);
        }

        /* ── LAYOUT: main form + sidebar ── */
        .form-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 20px;
            align-items: start;
        }

        /* ── SECTION CARD ── */
        .form-section {
            background:white; border-radius:20px;
            border:1px solid rgba(46,103,200,0.1);
            padding:28px; margin-bottom:16px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both;
        }
        .form-section:last-child { margin-bottom:0; }

        .section-title {
            font-family:'Syne',sans-serif; font-size:14px; font-weight:800;
            color:var(--dark); letter-spacing:-0.2px;
            padding-bottom:16px; margin-bottom:20px;
            border-bottom:1px solid rgba(46,103,200,0.1);
            display:flex; align-items:center; gap:8px;
        }
        .section-title-icon {
            width:28px; height:28px; border-radius:8px;
            background:rgba(46,103,200,0.1);
            display:flex; align-items:center; justify-content:center;
            font-size:13px;
        }

        /* ── FORM ELEMENTS ── */
        .form-group { margin-bottom:20px; }
        .form-group:last-child { margin-bottom:0; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

        .form-label {
            display:block; font-size:12px; font-weight:600;
            letter-spacing:0.6px; text-transform:uppercase;
            color:var(--mid); margin-bottom:8px;
        }
        .form-hint { font-size:11px; color:var(--soft); font-weight:400; letter-spacing:0; text-transform:none; margin-left:6px; }

        .form-input, .form-textarea, .form-select {
            width:100%;
            font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            background:var(--bg); border:1.5px solid rgba(46,103,200,0.14);
            border-radius:14px; outline:none;
            transition:border-color 0.25s, box-shadow 0.25s, background 0.2s;
        }
        .form-input   { height:46px; padding:0 16px; }
        .form-select  { height:46px; padding:0 16px; cursor:pointer; }
        .form-textarea { padding:14px 16px; resize:vertical; min-height:120px; line-height:1.6; }

        .form-input::placeholder,
        .form-textarea::placeholder { color:rgba(138,127,168,0.45); }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            border-color:rgba(46,103,200,0.5);
            background:white;
            box-shadow:0 0 0 4px rgba(46,103,200,0.07);
        }

        .form-input.error, .form-textarea.error { border-color:rgba(255,100,120,0.5); }
        .form-error { font-size:12px; color:#E05070; margin-top:6px; display:none; }
        .form-error.show { display:block; }

        /* ── TAGS INPUT ── */
        .tags-wrap {
            min-height:46px; padding:8px 12px;
            background:var(--bg); border:1.5px solid rgba(46,103,200,0.14);
            border-radius:14px; display:flex; flex-wrap:wrap; gap:6px; align-items:center;
            cursor:text; transition:border-color 0.25s, box-shadow 0.25s;
        }
        .tags-wrap:focus-within {
            border-color:rgba(46,103,200,0.5);
            background:white;
            box-shadow:0 0 0 4px rgba(46,103,200,0.07);
        }
        .tag-item {
            display:inline-flex; align-items:center; gap:5px;
            background:rgba(46,103,200,0.12); color:var(--mid);
            padding:4px 10px; border-radius:8px; font-size:12px; font-weight:600;
        }
        .tag-remove {
            cursor:pointer; font-size:11px; opacity:0.6;
            background:none; border:none; color:inherit;
            line-height:1; padding:0 2px;
            transition:opacity 0.15s;
        }
        .tag-remove:hover { opacity:1; }
        .tags-input {
            border:none; background:none; outline:none;
            font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            min-width:120px; flex:1;
        }
        .tags-input::placeholder { color:rgba(138,127,168,0.45); }

        /* ── TOGGLE / SWITCH ── */
        .toggle-row {
            display:flex; align-items:center; justify-content:space-between;
            padding:14px 0;
            border-bottom:1px solid rgba(46,103,200,0.07);
        }
        .toggle-row:last-child { border-bottom:none; padding-bottom:0; }
        .toggle-row:first-child { padding-top:0; }
        .toggle-info .toggle-label {
            font-size:13.5px; font-weight:600; color:var(--dark); display:block;
        }
        .toggle-info .toggle-sub { font-size:12px; color:var(--soft); margin-top:2px; }

        .toggle-switch { position:relative; width:44px; height:24px; flex-shrink:0; }
        .toggle-switch input { opacity:0; width:0; height:0; position:absolute; }
        .toggle-track {
            position:absolute; inset:0; border-radius:100px;
            background:rgba(46,103,200,0.15); cursor:pointer;
            transition:background 0.25s;
        }
        .toggle-switch input:checked ~ .toggle-track { background:linear-gradient(90deg,#2E67C8,#4A89EB); }
        .toggle-thumb {
            position:absolute; top:3px; left:3px;
            width:18px; height:18px; border-radius:50%; background:white;
            box-shadow:0 1px 4px rgba(0,0,0,0.15);
            transition:transform 0.25s cubic-bezier(0.16,1,0.3,1);
            pointer-events:none;
        }
        .toggle-switch input:checked ~ .toggle-track .toggle-thumb { transform:translateX(20px); }

        /* ── THUMBNAIL UPLOADER ── */
        .upload-zone {
            border:2px dashed rgba(46,103,200,0.2);
            border-radius:16px; padding:32px 20px;
            text-align:center; cursor:pointer;
            background:rgba(46,103,200,0.03);
            transition:border-color 0.2s, background 0.2s;
            position:relative; overflow:hidden;
        }
        .upload-zone:hover, .upload-zone.drag-over {
            border-color:rgba(46,103,200,0.45);
            background:rgba(46,103,200,0.07);
        }
        .upload-zone input[type="file"] {
            position:absolute; inset:0; opacity:0; cursor:pointer; width:100%;
        }
        .upload-icon { font-size:32px; margin-bottom:10px; opacity:0.6; }
        .upload-title { font-family:'Syne',sans-serif; font-size:14px; font-weight:700; color:var(--dark); margin-bottom:4px; }
        .upload-sub { font-size:12px; color:var(--soft); }
        .upload-preview {
            width:100%; height:160px; border-radius:12px;
            object-fit:cover; display:none; margin-top:12px;
        }

        /* ── SAVE BUTTONS ── */
        .save-bar {
            background:white; border-radius:20px;
            border:1px solid rgba(46,103,200,0.1);
            padding:20px 24px;
            display:flex; gap:10px; flex-direction:column;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }
        .save-bar-title {
            font-family:'Syne',sans-serif; font-size:13px; font-weight:800;
            color:var(--dark); margin-bottom:4px;
        }
        .save-bar-sub { font-size:12px; color:var(--soft); margin-bottom:12px; }

        .btn-save {
            width:100%; padding:13px; border-radius:14px; border:none;
            cursor:pointer; font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            color:white; background:var(--dark); position:relative; overflow:hidden;
            transition:transform 0.2s, box-shadow 0.2s; text-align:center;
        }
        .btn-save::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%; opacity:0;
            transition:opacity 0.3s;
        }
        .btn-save:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,21,40,0.2); }
        .btn-save:hover::before { opacity:1; }
        .btn-save span { position:relative; z-index:1; }

        .btn-draft {
            width:100%; padding:13px; border-radius:14px;
            border:1.5px solid rgba(46,103,200,0.2); background:none;
            cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600;
            color:var(--mid); transition:all 0.2s;
        }
        .btn-draft:hover { border-color:rgba(46,103,200,0.4); background:rgba(46,103,200,0.05); color:var(--dark); }

        .btn-danger {
            width:100%; padding:11px; border-radius:14px;
            border:1.5px solid rgba(255,100,100,0.15); background:none;
            cursor:pointer; font-family:'DM Sans',sans-serif; font-size:12px; font-weight:600;
            color:#D0405A; transition:all 0.2s;
        }
        .btn-danger:hover { background:rgba(255,100,100,0.06); border-color:rgba(255,100,100,0.3); }

        /* ── CHAR COUNTER ── */
        .char-count { font-size:11px; color:var(--soft); text-align:right; margin-top:5px; }
        .char-count.warn { color:#E0A040; }
        .char-count.over { color:#E05070; }

        /* ── RESPONSIVE ── */
        @media (max-width:1100px) { .form-layout { grid-template-columns:1fr; } }
        @media (max-width:900px) { .admin-main { margin-left:0; } .admin-content { padding:20px; } }
        @media (max-width:600px) { .form-row { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="admin-layout">

    @include('components.admin.sidebar')

    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => isset($portfolio) ? 'Edit Work' : 'Add New Work'])

        <main class="admin-content">

            {{-- Page header --}}
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">{{ isset($portfolio) ? 'Editing' : 'Content' }}</div>
                    <h1 class="page-title">{{ isset($portfolio) ? 'Edit Work' : 'Add New Work' }}</h1>
                </div>
                <a href="{{ route('admin.portfolio.index') }}" class="page-back">
                    <span class="page-back-arrow">←</span> Back to Portfolio
                </a>
            </div>

            @if($errors->any())
                <div style="background:rgba(255,90,110,0.08);border:1.5px solid rgba(255,90,110,0.28);color:#C03050;padding:14px 18px;border-radius:14px;margin-bottom:20px;font-size:13px;">
                    <strong><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Please fix the following errors:</strong>
                    <ul style="margin:6px 0 0 18px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ isset($portfolio) ? route('admin.portfolio.update', $portfolio->id) : route('admin.portfolio.store') }}"
                enctype="multipart/form-data"
                id="portfolioForm"
            >
                @csrf
                @if(isset($portfolio)) @method('PUT') @endif

                <div class="form-layout">

                    {{-- ── LEFT: main fields ── --}}
                    <div>

                        {{-- Basic info --}}
                        <div class="form-section">
                            <div class="section-title">
                                <span class="section-title-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
                                Basic Information
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="title">Title</label>
                                <input type="text" id="title" name="title"
                                    class="form-input {{ $errors->has('title') ? 'error' : '' }}"
                                    placeholder="e.g. Brand Identity — Novu"
                                    value="{{ old('title', $portfolio->title ?? '') }}"
                                    maxlength="100" oninput="updateCharCount('title','titleCount',100)"
                                    required>
                                <div class="char-count" id="titleCount">0 / 100</div>
                                <div class="form-error {{ $errors->has('title') ? 'show' : '' }}">{{ $errors->first('title') }}</div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label" for="category_id">Category</label>
                                    <select id="category_id" name="category_id" class="form-select {{ $errors->has('category_id') ? 'error' : '' }}" required>
                                        <option value="">Select category…</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id', $portfolio->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-error {{ $errors->has('category_id') ? 'show' : '' }}">{{ $errors->first('category_id') }}</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" for="year">Year</label>
                                    <input type="number" id="year" name="year"
                                        class="form-input {{ $errors->has('year') ? 'error' : '' }}"
                                        placeholder="{{ date('Y') }}"
                                        value="{{ old('year', $portfolio->year ?? date('Y')) }}"
                                        min="2000" max="{{ date('Y') + 5 }}" required>
                                    <div class="form-error {{ $errors->has('year') ? 'show' : '' }}">{{ $errors->first('year') }}</div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="work_type">Type <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--soft);">(Feeds, Banner, Carousel, Poster, dll — bisa ketik sendiri)</span></label>
                                <input type="text" id="work_type" name="work_type" list="workTypeOptions"
                                    class="form-input {{ $errors->has('work_type') ? 'error' : '' }}"
                                    placeholder="e.g. Feeds, Banner, Carousel, Poster…"
                                    value="{{ old('work_type', $portfolio->work_type ?? '') }}"
                                    maxlength="50">
                                <datalist id="workTypeOptions">
                                    @foreach(\App\Models\Portfolio::WORK_TYPES as $wt)
                                        <option value="{{ $wt }}"></option>
                                    @endforeach
                                </datalist>
                                <div class="form-error {{ $errors->has('work_type') ? 'show' : '' }}">{{ $errors->first('work_type') }}</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="description">Description</label>
                                <textarea id="description" name="description"
                                    class="form-textarea {{ $errors->has('description') ? 'error' : '' }}"
                                    placeholder="Describe this project — what it was, your role, the challenge you solved…"
                                    maxlength="1000" rows="5"
                                    oninput="updateCharCount('description','descCount',1000)"
                                >{{ old('description', $portfolio->description ?? '') }}</textarea>
                                <div class="char-count" id="descCount">0 / 1000</div>
                                <div class="form-error {{ $errors->has('description') ? 'show' : '' }}">{{ $errors->first('description') }}</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="live_url">
                                    Live URL <span class="form-hint">optional</span>
                                </label>
                                <input type="url" id="live_url" name="live_url"
                                    class="form-input {{ $errors->has('live_url') ? 'error' : '' }}"
                                    placeholder="https://…"
                                    value="{{ old('live_url', $portfolio->live_url ?? '') }}">
                                <div class="form-error {{ $errors->has('live_url') ? 'show' : '' }}">{{ $errors->first('live_url') }}</div>
                            </div>
                        </div>

                        {{-- Tools used --}}
                        <div class="form-section">
                            <div class="section-title">
                                <span class="section-title-icon">⚙</span>
                                Tools Used
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="toolsInput">
                                    Tools <span class="form-hint">type and press Enter or comma</span>
                                </label>
                                <div class="tags-wrap" id="tagsWrap" onclick="document.getElementById('toolsInput').focus()">
                                    <input type="text" id="toolsInput" class="tags-input" placeholder="Figma, After Effects…">
                                </div>
                                {{-- Hidden input that carries the actual value --}}
                                <input type="hidden" name="tools_used" id="toolsHidden"
                                    value="{{ old('tools_used', isset($portfolio) ? implode(',', $portfolio->tools_used ?? []) : '') }}">
                            </div>
                        </div>

                        {{-- Thumbnail --}}
                        <div class="form-section">
                            <div class="section-title">
                                <span class="section-title-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span>
                                Thumbnail
                            </div>
                            <div class="upload-zone" id="uploadZone">
                                <input type="file" name="thumbnail" accept="image/*" onchange="previewThumb(this)">
                                <div id="uploadPlaceholder">
                                    <div class="upload-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg></div>
                                    <div class="upload-title">Drop image here or click to browse</div>
                                    <div class="upload-sub">PNG, JPG, WebP — max 20MB</div>
                                </div>
                                <img id="thumbPreview" class="upload-preview" alt="Thumbnail preview">
                            </div>
                            @if(isset($portfolio) && $portfolio->thumbnail_url)
                                <div style="margin-top:10px;">
                                    <img src="{{ str_starts_with($portfolio->thumbnail_url, 'http') ? $portfolio->thumbnail_url : Storage::url($portfolio->thumbnail_url) }}" style="width:100%;border-radius:12px;max-height:160px;object-fit:cover;" alt="Current thumbnail">
                                    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px;gap:8px;">
                                        <p style="font-size:11px;color:var(--soft);">Current thumbnail — upload new to replace.</p>
                                        <a href="{{ route('admin.portfolio.download', $portfolio->id) }}" style="display:inline-flex;align-items:center;gap:5px;padding:6px 12px;border-radius:100px;background:rgba(46,103,200,0.12);color:#5833B0;font-size:11.5px;font-weight:700;text-decoration:none;white-space:nowrap;">⬇ Download File</a>
                                    </div>
                                </div>
                            @endif
                            <div class="form-error {{ $errors->has('thumbnail') ? 'show' : '' }}">{{ $errors->first('thumbnail') }}</div>
                        </div>

                        {{-- Carousel Slides (Multiple Select -> 1 Output) --}}
                        <div class="form-section">
                            <div class="section-title">
                                <span class="section-title-icon">❐</span>
                                Carousel Slides <span class="form-hint" style="font-size:11px;font-weight:400;">optional · multiple select</span>
                            </div>
                            <p style="font-size:12px;color:var(--soft);margin:-8px 0 12px;">
                                Pilih beberapa gambar sekaligus (misal <code>Slide 1</code>, <code>Slide 2</code>, <code>Slide 3</code>) untuk digabung menjadi <strong>1 karya Carousel</strong>. Jika Thumbnail kosong, Slide 1 otomatis jadi cover.
                            </p>
                            <div class="upload-zone" style="padding:24px 16px;">
                                <input type="file" name="slides[]" accept="image/jpeg,image/png,image/webp" multiple onchange="previewSlides(this)">
                                <div>
                                    <div class="upload-icon" style="font-size:24px;">❐</div>
                                    <div class="upload-title" style="font-size:13.5px;">Click or drop multiple slide images here</div>
                                    <div class="upload-sub">PNG, JPG, WebP — max 30 slides · 20MB/file</div>
                                </div>
                            </div>
                            <div id="newSlidesPreview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:10px;margin-top:12px;"></div>

                            @if(isset($portfolio) && $portfolio->media && $portfolio->media->count() > 0)
                                <div style="margin-top:14px;">
                                    <div style="font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:var(--soft);margin-bottom:8px;">
                                        Existing Carousel Slides ({{ $portfolio->media->count() }}) — centang untuk hapus
                                    </div>
                                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:10px;">
                                        @foreach($portfolio->media as $idx => $m)
                                            @if($m->media_type === 'image')
                                            <label style="position:relative;display:block;border-radius:10px;overflow:hidden;border:1.5px solid rgba(46,103,200,0.22);cursor:pointer;">
                                                <img src="{{ Storage::url($m->media_url) }}" style="width:100%;height:88px;object-fit:cover;display:block;" alt="Slide {{ $idx + 2 }}">
                                                <span style="position:absolute;top:4px;left:4px;background:rgba(26,21,40,0.75);color:white;font-size:9px;font-weight:700;padding:2px 6px;border-radius:100px;">#{{ $idx + 2 }}</span>
                                                <span style="position:absolute;bottom:4px;right:4px;background:rgba(255,255,255,0.92);padding:2px 6px;border-radius:6px;font-size:10px;color:#C03050;font-weight:700;display:inline-flex;align-items:center;gap:3px;">
                                                    <input type="checkbox" name="delete_media[]" value="{{ $m->id }}" style="accent-color:#E04060;"> Del
                                                </span>
                                            </label>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>

                    {{-- ── RIGHT: sidebar ── --}}
                    <div>

                        {{-- Publish settings --}}
                        <div class="save-bar">
                            <div class="save-bar-title">Publish Settings</div>
                            <p class="save-bar-sub">Save as draft or publish immediately to your public portfolio.</p>

                            <input type="hidden" name="status" id="statusInput"
                                value="{{ old('status', $portfolio->status ?? 'published') }}">

                            <button type="submit" class="btn-save" onclick="document.getElementById('statusInput').value='published'">
                                <span>{{ isset($portfolio) ? 'Save Changes' : 'Publish Work' }}</span>
                            </button>
                            <button type="submit" class="btn-draft" onclick="document.getElementById('statusInput').value='draft'">
                                Save as Draft
                            </button>
                            @if(isset($portfolio))
                                <div style="height:4px;"></div>
                                <button type="button" class="btn-danger" onclick="confirmDelete()">
                                    Delete this work
                                </button>
                            @endif
                        </div>

                        {{-- Visibility toggles --}}
                        <div class="form-section" style="margin-top:16px;">
                            <div class="section-title">
                                <span class="section-title-icon">◉</span>
                                Visibility
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <span class="toggle-label">Featured on Homepage</span>
                                    <span class="toggle-sub">Shows in Featured Works section</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="is_featured" value="1"
                                        {{ old('is_featured', $portfolio->is_featured ?? false) ? 'checked' : '' }}>
                                    <div class="toggle-track">
                                        <div class="toggle-thumb"></div>
                                    </div>
                                </label>
                            </div>

                            <div class="toggle-row">
                                <div class="toggle-info">
                                    <span class="toggle-label">Show Live URL Button</span>
                                    <span class="toggle-sub">Display link on portfolio page</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="show_live_url" value="1"
                                        {{ old('show_live_url', $portfolio->show_live_url ?? true) ? 'checked' : '' }}>
                                    <div class="toggle-track">
                                        <div class="toggle-thumb"></div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Meta --}}
                        <div class="form-section" style="margin-top:16px;">
                            <div class="section-title">
                                <span class="section-title-icon">◈</span>
                                Meta / SEO <span class="form-hint" style="font-size:11px;font-weight:400;">optional</span>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="meta_title">Meta Title</label>
                                <input type="text" id="meta_title" name="meta_title"
                                    class="form-input"
                                    placeholder="Auto-filled from title"
                                    value="{{ old('meta_title', $portfolio->meta_title ?? '') }}"
                                    maxlength="60">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="meta_desc">Meta Description</label>
                                <textarea id="meta_desc" name="meta_description"
                                    class="form-textarea"
                                    placeholder="Brief description for search engines…"
                                    maxlength="160" rows="3"
                                    style="min-height:80px;"
                                >{{ old('meta_description', $portfolio->meta_description ?? '') }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

        </main>
    </div>
</div>

{{-- Delete modal (edit mode only) --}}
@if(isset($portfolio))
<div class="modal-backdrop" id="deleteModal" style="position:fixed;inset:0;background:rgba(15,12,26,0.55);backdrop-filter:blur(6px);z-index:500;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.25s;">
    <div style="background:white;border-radius:24px;padding:40px 36px;max-width:420px;width:90%;text-align:center;transform:translateY(20px) scale(0.97);transition:transform 0.3s cubic-bezier(0.16,1,0.3,1);box-shadow:0 24px 64px rgba(26,21,40,0.14);" id="modalCard">
        <div style="width:60px;height:60px;border-radius:50%;background:rgba(255,100,100,0.1);display:flex;align-items:center;justify-content:center;font-size:24px;margin:0 auto 20px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div>
        <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:var(--dark);margin-bottom:10px;">Delete this work?</div>
        <p style="font-size:14px;color:var(--soft);line-height:1.6;margin-bottom:28px;">This action cannot be undone. "{{ $portfolio->title }}" will be permanently removed.</p>
        <div style="display:flex;gap:10px;">
            <button style="flex:1;padding:13px;border-radius:14px;border:1.5px solid rgba(46,103,200,0.2);background:none;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:var(--mid);" onclick="closeDeleteModal()">Cancel</button>
            <form method="POST" action="{{ route('admin.portfolio.destroy', $portfolio->id) }}" style="flex:1;">
                @csrf @method('DELETE')
                <button type="submit" style="width:100%;padding:13px;border-radius:14px;border:none;background:#D0405A;color:white;cursor:pointer;font-family:'Syne',sans-serif;font-size:13px;font-weight:700;">Delete</button>
            </form>
        </div>
    </div>
</div>
@endif

<script>
// ── Char counter ──
function updateCharCount(inputId, countId, max) {
    const len = document.getElementById(inputId).value.length;
    const el  = document.getElementById(countId);
    el.textContent = len + ' / ' + max;
    el.className = 'char-count' + (len > max * 0.9 ? ' warn' : '') + (len >= max ? ' over' : '');
}
// Init on load
['title','description'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.dispatchEvent(new Event('input'));
});

// ── Tags input ──
(function () {
    const wrap  = document.getElementById('tagsWrap');
    const input = document.getElementById('toolsInput');
    const hidden = document.getElementById('toolsHidden');
    let tags = (hidden.value || '').split(',').map(t => t.trim()).filter(Boolean);

    function render() {
        wrap.querySelectorAll('.tag-item').forEach(t => t.remove());
        tags.forEach((tag, i) => {
            const el = document.createElement('span');
            el.className = 'tag-item';
            el.innerHTML = `${tag}<button type="button" class="tag-remove" data-i="${i}">✕</button>`;
            wrap.insertBefore(el, input);
        });
        hidden.value = tags.join(',');
    }

    input.addEventListener('keydown', e => {
        if ((e.key === 'Enter' || e.key === ',') && input.value.trim()) {
            e.preventDefault();
            tags.push(input.value.trim().replace(/,/g, ''));
            input.value = '';
            render();
        }
        if (e.key === 'Backspace' && !input.value && tags.length) {
            tags.pop(); render();
        }
    });

    function flushPending() {
        const val = input.value.trim().replace(/,/g, '');
        if (val) {
            tags.push(val);
            input.value = '';
            render();
        }
    }

    input.addEventListener('blur', flushPending);
    document.getElementById('portfolioForm')?.addEventListener('submit', flushPending);

    wrap.addEventListener('click', e => {
        if (e.target.classList.contains('tag-remove')) {
            tags.splice(+e.target.dataset.i, 1);
            render();
        }
    });

    render();
})();

// ── Carousel Slides preview ──
function previewSlides(input) {
    const wrap = document.getElementById('newSlidesPreview');
    if (!wrap) return;
    wrap.innerHTML = '';
    const files = Array.from(input.files || []);
    files.forEach((f, idx) => {
        const box = document.createElement('div');
        box.style.cssText = 'position:relative;border-radius:10px;overflow:hidden;border:1.5px solid rgba(46,103,200,0.28);background:#F5F3FC;';
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.style.cssText = 'width:100%;height:84px;object-fit:cover;display:block;';
        const tag = document.createElement('span');
        tag.textContent = `Slide ${idx + 1}`;
        tag.style.cssText = 'position:absolute;top:4px;left:4px;background:rgba(26,21,40,0.78);color:white;font-size:9px;font-weight:700;padding:2px 6px;border-radius:100px;';
        box.append(img, tag);
        wrap.appendChild(box);
    });
}

// ── Thumbnail preview ──
function previewThumb(input) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('thumbPreview');
        img.src = e.target.result;
        img.style.display = 'block';
        document.getElementById('uploadPlaceholder').style.display = 'none';
    };
    reader.readAsDataURL(input.files[0]);
}

// Drag & drop
const zone = document.getElementById('uploadZone');
if (zone) {
    zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file) {
            zone.querySelector('input[type=file]').files = e.dataTransfer.files;
            previewThumb({ files: [file] });
        }
    });
}

// ── Delete modal ──
function confirmDelete() {
    const modal = document.getElementById('deleteModal');
    if (!modal) return;
    modal.style.opacity = '1';
    modal.style.pointerEvents = 'all';
    document.getElementById('modalCard').style.transform = 'translateY(0) scale(1)';
    document.body.style.overflow = 'hidden';
}
function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (!modal) return;
    modal.style.opacity = '0';
    modal.style.pointerEvents = 'none';
    document.getElementById('modalCard').style.transform = 'translateY(20px) scale(0.97)';
    document.body.style.overflow = '';
}
</script>
</body>
</html>