{{-- resources/views/admin/settings/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings — Admin</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        .admin-content{ flex:1; padding:32px; max-width:900px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom:28px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both; }
        .page-eyebrow { font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--soft); margin-bottom:6px; display:flex; align-items:center; gap:8px; }
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#2E67C8,transparent); }
        .page-title   { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--dark); }
        .page-subtitle{ font-size:13px; color:var(--soft); margin-top:3px; }

        /* ── FLASH ── */
        .flash { padding:14px 20px; border-radius:14px; font-size:13px; margin-bottom:24px; display:flex; align-items:center; gap:10px; animation:fadeUp 0.4s both; }
        .flash.success { background:rgba(76,175,114,0.1); border:1px solid rgba(76,175,114,0.25); color:#2A7A50; }
        .flash.error   { background:rgba(255,100,100,0.08); border:1px solid rgba(255,100,100,0.2); color:#D0405A; }

        /* ── TABS ── */
        .settings-tabs { display:inline-flex; gap:4px; margin-bottom:24px; background:white; border:1px solid rgba(26,21,40,0.08); border-radius:12px; padding:5px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both; }
        .tab-btn { display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:9px; border:none; background:none; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; color:var(--soft); transition:all 0.2s; }
        .tab-btn.active { background:var(--dark); color:white; font-weight:600; }
        .tab-btn:hover:not(.active) { background:rgba(46,103,200,0.08); color:var(--dark); }

        /* ── SECTION CARD ── */
        .settings-card { background:white; border-radius:18px; border:1px solid rgba(26,21,40,0.08); padding:28px 30px; margin-bottom:16px; display:none; animation:fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both; }
        .settings-card.active { display:block; }

        .card-section-title { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; color:var(--dark); padding-bottom:16px; margin-bottom:22px; border-bottom:1px solid rgba(26,21,40,0.07); display:flex; align-items:center; gap:10px; }
        .card-section-icon  { width:30px; height:30px; border-radius:9px; background:rgba(46,103,200,0.12); color:#7C5CE6; display:flex; align-items:center; justify-content:center; flex-shrink:0; }

        /* ── FORM ELEMENTS ── */
        .form-group  { margin-bottom:18px; }
        .form-group:last-child { margin-bottom:0; }
        .form-row    { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px; }
        .form-row .form-group { margin-bottom:0; }
        .form-divider { height:1px; background:rgba(26,21,40,0.06); margin:24px 0; }
        .form-label  { display:block; font-size:11px; font-weight:600; letter-spacing:0.7px; text-transform:uppercase; color:var(--mid); margin-bottom:7px; }
        .form-hint   { font-weight:400; letter-spacing:0; text-transform:none; color:var(--soft); font-size:11px; margin-left:6px; }
        .form-input, .form-textarea, .form-select {
            width:100%; font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            background:#F9F8FC; border:1px solid rgba(26,21,40,0.1);
            border-radius:11px; outline:none;
            transition:border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .form-input, .form-select { height:44px; padding:0 14px; }
        .form-textarea { padding:12px 14px; resize:vertical; min-height:108px; line-height:1.6; }
        .form-input::placeholder, .form-textarea::placeholder { color:rgba(138,127,168,0.5); }
        .form-input:focus, .form-textarea:focus, .form-select:focus { border-color:#2E67C8; background:white; box-shadow:0 0 0 3px rgba(46,103,200,0.12); }
        .form-input.error { border-color:rgba(224,80,112,0.55); }
        .form-error { font-size:12px; color:#E05070; margin-top:5px; }

        /* Input with prefix icon */
        .input-prefix-wrap { position:relative; }
        .input-prefix { position:absolute; left:13px; top:50%; transform:translateY(-50%); display:inline-flex; align-items:center; justify-content:center; width:20px; font-family:'Syne',sans-serif; font-size:11.5px; font-weight:700; color:var(--soft); pointer-events:none; }
        .input-prefix-wrap .form-input { padding-left:40px; }

        /* ── TOGGLE ── */
        .toggle-row { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 18px; border-radius:12px; background:#F9F8FC; border:1px solid rgba(26,21,40,0.06); margin-top:20px; }
        .toggle-info .toggle-label { font-size:13.5px; font-weight:600; color:var(--dark); display:block; }
        .toggle-info .toggle-sub   { font-size:12px; color:var(--soft); margin-top:2px; display:block; }
        .toggle-switch { position:relative; width:44px; height:24px; flex-shrink:0; }
        .toggle-switch input { opacity:0; width:0; height:0; position:absolute; }
        .toggle-track { position:absolute; inset:0; border-radius:100px; background:rgba(26,21,40,0.14); cursor:pointer; transition:background 0.25s; }
        .toggle-switch input:checked ~ .toggle-track { background:#2E67C8; }
        .toggle-thumb { position:absolute; top:3px; left:3px; width:18px; height:18px; border-radius:50%; background:white; box-shadow:0 1px 4px rgba(0,0,0,0.15); transition:transform 0.25s cubic-bezier(0.16,1,0.3,1); pointer-events:none; }
        .toggle-switch input:checked ~ .toggle-track .toggle-thumb { transform:translateX(20px); }

        /* ── AVATAR UPLOADER ── */
        .avatar-upload { display:flex; align-items:center; gap:18px; padding:16px 18px; border-radius:14px; background:#F9F8FC; border:1px solid rgba(26,21,40,0.06); }
        .avatar-preview {
            width:72px; height:72px; border-radius:50%; flex-shrink:0;
            background:#1A1528;
            display:flex; align-items:center; justify-content:center;
            color:white;
            overflow:hidden; border:2px solid rgba(46,103,200,0.28);
        }
        .avatar-preview img { width:100%; height:100%; object-fit:cover; }
        .avatar-upload-btn {
            display:inline-flex; align-items:center; gap:7px;
            padding:9px 16px; border-radius:10px;
            border:1px solid rgba(26,21,40,0.14); background:white; cursor:pointer;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600; color:var(--dark);
            transition:all 0.2s; position:relative; overflow:hidden;
        }
        .avatar-upload-btn input { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; }
        .avatar-upload-btn:hover { border-color:#2E67C8; background:#FAF8FF; }
        .avatar-upload-hint { font-size:12px; color:var(--soft); margin-top:6px; }

        /* ── SAVE BAR ── */
        .settings-save-bar { display:flex; align-items:center; justify-content:flex-end; gap:12px; margin-top:24px; padding-top:20px; border-top:1px solid rgba(26,21,40,0.07); }
        .btn-save {
            padding:11px 26px; border-radius:10px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white;
            background:var(--dark);
            transition:background 0.2s, transform 0.18s, box-shadow 0.2s;
        }
        .btn-save:hover { background:#2C2344; transform:translateY(-1px); box-shadow:0 6px 18px rgba(26,21,40,0.18); }
        .btn-save span  { position:relative; z-index:1; }

        /* ── RESPONSIVE ── */
        @media (max-width:900px) { .admin-main{margin-left:0} .admin-content{padding:20px} }
        @media (max-width:600px) { .form-row{grid-template-columns:1fr} .settings-tabs{flex-wrap:wrap} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Settings'])
        <main class="admin-content">

            <div class="page-header">
                <div class="page-eyebrow">Site</div>
                <h1 class="page-title">Settings</h1>
                <p class="page-subtitle">Manage your public profile, social links, and site info.</p>
            </div>

            @if(session('success'))
                <div class="flash success">✓ {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="flash error"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ $errors->first() }}</div>
            @endif

            {{-- Tabs --}}
            <div class="settings-tabs">
                <button type="button" class="tab-btn active" onclick="switchTab('general', this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Profile</button>
                <button type="button" class="tab-btn"        onclick="switchTab('hero',    this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg> Hero Studio</button>
                <button type="button" class="tab-btn"        onclick="switchTab('social',  this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg> Social</button>
                <button type="button" class="tab-btn"        onclick="switchTab('seo',     this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> SEO</button>
                <button type="button" class="tab-btn"        onclick="switchTab('protection', this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg> Protection</button>
                <button type="button" class="tab-btn"        onclick="switchTab('security',this)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Security</button>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" novalidate>
                @csrf @method('PUT')

                {{-- ── TAB: PROFILE ── --}}
                <div class="settings-card active" id="tab-general">

                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span> Profile &amp; Identity
                    </div>

                    {{-- Avatar --}}
                    <div class="form-group">
                        <label class="form-label">Profile Photo</label>
                        <div class="avatar-upload">
                            <div class="avatar-preview" id="avatarPreview">
                                @if(!empty($settings['avatar_url']))
                                    <img src="{{ str_starts_with($settings['avatar_url'], 'http') ? $settings['avatar_url'] : Storage::url($settings['avatar_url']) }}" id="avatarImg" alt="Avatar">
                                @else
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="avatar-upload-btn">
                                    <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    Upload Photo
                                </button>
                                <div class="avatar-upload-hint">JPG, PNG, WebP — max 10MB</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name</label>
                            <input type="text" id="name" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                                placeholder="Your full name"
                                value="{{ old('name', $settings['name'] ?? '') }}" required>
                            @error('name') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="tagline">Tagline <span class="form-hint">shown in hero</span></label>
                            <input type="text" id="tagline" name="tagline" class="form-input"
                                placeholder="e.g. Designer &amp; Developer"
                                value="{{ old('tagline', $settings['tagline'] ?? '') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bio">Bio <span class="form-hint">max 1000 chars</span></label>
                        <textarea id="bio" name="bio" class="form-textarea" rows="4"
                            placeholder="Tell visitors about yourself…"
                            maxlength="1000">{{ old('bio', $settings['bio'] ?? '') }}</textarea>
                    </div>

                    <div class="form-divider"></div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
                                <input type="email" id="email" name="email" class="form-input"
                                    placeholder="hello@youremail.com"
                                    value="{{ old('email', $settings['email'] ?? '') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="whatsapp">WhatsApp Number <span class="form-hint">with country code</span></label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                                <input type="text" id="whatsapp" name="whatsapp" class="form-input"
                                    placeholder="628123456789"
                                    value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="location">Location</label>
                            <input type="text" id="location" name="location" class="form-input"
                                placeholder="e.g. Jakarta, Indonesia"
                                value="{{ old('location', $settings['location'] ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cv_file">CV / Resume (PDF Upload or URL) <span class="form-hint">max 4MB PDF</span></label>
                            <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;flex-wrap:wrap;">
                                <label for="cv_file" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:10px;border:1px solid rgba(46,103,200,0.28);background:rgba(46,103,200,0.06);color:#2E67C8;font-size:12px;font-weight:600;cursor:pointer;">
                                    Upload PDF CV
                                    <input type="file" id="cv_file" name="cv_file" accept="application/pdf" style="display:none;" onchange="document.getElementById('cvFileLabel').textContent = this.files[0]?.name || 'No file selected'">
                                </label>
                                <span id="cvFileLabel" style="font-size:12px;color:var(--soft);">
                                    @if(!empty($settings['cv_url']))
                                        Current: <a href="{{ str_starts_with($settings['cv_url'], 'http') ? $settings['cv_url'] : Storage::disk('public')->url($settings['cv_url']) }}" target="_blank" style="color:#2E67C8;font-weight:600;">View CV ↗</a>
                                    @else
                                        No PDF uploaded yet
                                    @endif
                                </span>
                                @if(!empty($settings['cv_url']))
                                    <label style="font-size:11.5px;color:#E05070;cursor:pointer;display:inline-flex;align-items:center;gap:4px;">
                                        <input type="checkbox" name="remove_cv" value="1"> Remove
                                    </label>
                                @endif
                            </div>
                            <input type="text" id="cv_url" name="cv_url" class="form-input"
                                placeholder="Or paste external URL (https://drive.google.com/…)"
                                value="{{ old('cv_url', $settings['cv_url'] ?? '') }}">
                        </div>
                    </div>

                    <div class="toggle-row">
                        <div class="toggle-info">
                            <span class="toggle-label">Available for Work</span>
                            <span class="toggle-sub">Display availability status on your public profile</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="available" value="1"
                                {{ ($settings['available'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Save Profile</span></button>
                    </div>
                </div>

                {{-- ── TAB: HERO STUDIO (DYNAMIC 3D PEGBOARD PINS) ── --}}
                <div class="settings-card" id="tab-hero">
                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span> 3D Hero Pegboard Pinned Works
                    </div>
                    <p style="font-size:12.5px;color:var(--soft);margin-bottom:20px;line-height:1.5;">
                        Choose which 3 portfolio projects are pinned on the 3D Hero Studio pegboard wall. Leave on <strong>Auto</strong> to automatically show your top ordered published works.
                    </p>

                    @php
                        $pinSlots = [
                            ['key' => 'hero_pin_1', 'num' => 1, 'label' => 'Left Poster',        'dot' => '#E55A4A'],
                            ['key' => 'hero_pin_2', 'num' => 2, 'label' => 'Right-Inner Poster', 'dot' => '#E6B830'],
                            ['key' => 'hero_pin_3', 'num' => 3, 'label' => 'Right-Outer Poster', 'dot' => '#846CE6'],
                        ];
                        $portfoliosById = ($portfolios ?? collect())->keyBy('id');
                        $autoPool       = ($portfolios ?? collect())->values();
                    @endphp

                    <div class="hero-pins-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
                        @foreach($pinSlots as $idx => $slot)
                            @php
                                $selectedId  = (string) old($slot['key'], $settings[$slot['key']] ?? '');
                                $isCustom    = $selectedId !== '' && $portfoliosById->has((int)$selectedId);
                                $activeWork  = $isCustom
                                    ? $portfoliosById->get((int)$selectedId)
                                    : ($autoPool[$idx] ?? null);
                                $previewUrl  = ($activeWork && $activeWork->thumbnail_url)
                                    ? Storage::disk('public')->url($activeWork->thumbnail_url)
                                    : '';
                                $autoUrl     = (isset($autoPool[$idx]) && $autoPool[$idx]->thumbnail_url)
                                    ? Storage::disk('public')->url($autoPool[$idx]->thumbnail_url)
                                    : '';
                                $activeTitle = $isCustom
                                    ? Str::limit($activeWork->title, 28)
                                    : 'Auto (Default #' . $slot['num'] . ')';
                            @endphp
                            <div class="hero-pin-card" style="border:1px solid #E4E7EC;border-radius:10px;padding:14px;background:#FAFAFB;display:flex;flex-direction:column;gap:10px;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                    <span style="font-size:12.5px;font-weight:700;color:var(--ink);">{{ $slot['label'] }}</span>
                                    <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;color:var(--soft);">
                                        <span style="width:7px;height:7px;border-radius:50%;background:{{ $slot['dot'] }};display:inline-block;"></span>
                                        Slot {{ $slot['num'] }}
                                    </span>
                                </div>

                                <input type="hidden"
                                       name="{{ $slot['key'] }}"
                                       id="heroPinInput{{ $slot['num'] }}"
                                       value="{{ $isCustom ? $selectedId : '' }}"
                                       data-auto-url="{{ $autoUrl }}"
                                       data-slot-label="{{ $slot['label'] }}">

                                <div id="heroPinPrev{{ $slot['num'] }}"
                                     onclick="openHeroPinPicker({{ $slot['num'] }})"
                                     title="Click to choose artwork"
                                     style="width:100%;height:210px;border-radius:8px;overflow:hidden;border:1px solid #E4E7EC;background:#F1F3F5;padding:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;">
                                    @if($previewUrl)
                                        <img src="{{ $previewUrl }}" alt="{{ $slot['label'] }}" style="max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;border-radius:4px;display:block;">
                                    @else
                                        <span style="font-size:11.5px;color:var(--soft);">No image</span>
                                    @endif
                                </div>

                                <div id="heroPinTitle{{ $slot['num'] }}" style="font-size:12px;font-weight:600;color:var(--mid);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $activeTitle }}
                                </div>

                                <div style="display:flex;gap:6px;">
                                    <button type="button"
                                            onclick="openHeroPinPicker({{ $slot['num'] }})"
                                            style="flex:1;padding:7px 10px;border-radius:8px;border:1px solid #D4D8E1;background:#FFFFFF;color:#18181B;font-size:12px;font-weight:600;cursor:pointer;">
                                        Choose Photo
                                    </button>
                                    <button type="button"
                                            onclick="selectHeroPinPhoto('', '', 'Auto (Default #{{ $slot['num'] }})', {{ $slot['num'] }})"
                                            title="Reset to Auto"
                                            style="padding:7px 10px;border-radius:8px;border:1px solid #E4E7EC;background:transparent;color:var(--soft);font-size:12px;font-weight:600;cursor:pointer;">
                                        Auto
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Save Hero Pins</span></button>
                    </div>
                </div>

                {{-- ── TAB: SOCIAL ── --}}
                <div class="settings-card" id="tab-social">
                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></span> Social Media Links
                    </div>

                    @php
                        $socialList = [
                            [
                                'key' => 'behance',
                                'label' => 'Behance',
                                'placeholder' => 'https://behance.net/yourname',
                                'svg' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.5 11.2c1.1 0 1.8-.5 1.8-1.5 0-1-.7-1.4-1.8-1.4H4.8v2.9h2.7zm.3 4.5c1.2 0 2-.6 2-1.7 0-1.2-.8-1.7-2.1-1.7H4.8v3.4h3zM2 6.5h6c2.5 0 4 1.1 4 3 0 1.2-.6 2.1-1.7 2.5 1.4.4 2.2 1.4 2.2 2.9 0 2.2-1.7 3.4-4.4 3.4H2V6.5zm13.2 1.1h4.9v1.3h-4.9V7.6zm2.5 3.6c-1.3 0-2.1.7-2.3 1.9h4.5c-.1-1.2-.9-1.9-2.2-1.9zm4.6 3.5h-6.9c.2 1.3 1 2.1 2.4 2.1 1 0 1.7-.4 2.1-1.1h2.2c-.6 1.7-2.1 2.8-4.3 2.8-2.9 0-4.8-1.9-4.8-4.7s1.9-4.7 4.7-4.7c2.9 0 4.6 1.9 4.6 4.8v.8z"/></svg>',
                            ],
                            [
                                'key' => 'dribbble',
                                'label' => 'Dribbble',
                                'placeholder' => 'https://dribbble.com/yourname',
                                'svg' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8.56 2.75c4.37 6.03 6.02 9.42 8.03 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32"/></svg>',
                            ],
                            [
                                'key' => 'instagram',
                                'label' => 'Instagram',
                                'placeholder' => 'https://instagram.com/yourname',
                                'svg' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
                            ],
                            [
                                'key' => 'linkedin',
                                'label' => 'LinkedIn',
                                'placeholder' => 'https://linkedin.com/in/yourname',
                                'svg' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
                            ],
                            [
                                'key' => 'github',
                                'label' => 'GitHub',
                                'placeholder' => 'https://github.com/yourname',
                                'svg' => '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>',
                            ],
                        ];
                    @endphp
                    @foreach($socialList as $social)
                    <div class="form-group">
                        <label class="form-label" for="{{ $social['key'] }}">{{ $social['label'] }}</label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">{!! $social['svg'] !!}</span>
                            <input type="text" id="{{ $social['key'] }}" name="{{ $social['key'] }}"
                                class="form-input"
                                placeholder="{{ $social['placeholder'] }}"
                                value="{{ old($social['key'], $settings[$social['key']] ?? '') }}">
                        </div>
                    </div>
                    @endforeach

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Save Social Links</span></button>
                    </div>
                </div>

                {{-- ── TAB: SEO ── --}}
                <div class="settings-card" id="tab-seo">
                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span> SEO &amp; Meta Tags
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="meta_title">Meta Title <span class="form-hint">max 60 chars</span></label>
                        <input type="text" id="meta_title" name="meta_title" class="form-input"
                            placeholder="Kap."
                            maxlength="60"
                            value="{{ old('meta_title', $settings['meta_title'] ?? '') }}"
                            oninput="updateCount('meta_title','mt_count',60)">
                        <div style="text-align:right;font-size:11px;color:var(--soft);margin-top:4px;" id="mt_count">
                            {{ strlen($settings['meta_title'] ?? '') }} / 60
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="meta_description">Meta Description <span class="form-hint">max 160 chars</span></label>
                        <textarea id="meta_description" name="meta_description" class="form-textarea" rows="3"
                            placeholder="Brief description for search engines…"
                            maxlength="160"
                            oninput="updateCount('meta_description','md_count',160)"
                            >{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                        <div style="text-align:right;font-size:11px;color:var(--soft);margin-top:4px;" id="md_count">
                            {{ strlen($settings['meta_description'] ?? '') }} / 160
                        </div>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Save SEO Settings</span></button>
                    </div>
                </div>

                {{-- ── TAB: PROTECTION (ARTWORK GUARD & WATERMARK) ── --}}
                <div class="settings-card" id="tab-protection">
                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span> Artwork &amp; Anti-Screenshot Protection
                    </div>

                    <div class="toggle-row" style="margin-bottom:14px;">
                        <div class="toggle-info">
                            <span class="toggle-label">Enable Artwork Protection (Master Switch)</span>
                            <span class="toggle-sub">Turn off to temporarily disable all browser-side guards below (useful when inspecting or screenshotting your own site)</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" id="protectMasterToggle" name="protect_enabled" value="1"
                                {{ ($settings['protect_enabled'] ?? '1') === '1' ? 'checked' : '' }}
                                onchange="syncProtectSubToggles()">
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="form-divider"></div>

                    <div id="protectSubGroup" style="transition: opacity 0.2s ease;">
                    <div class="toggle-row" style="margin-bottom:12px;">
                        <div class="toggle-info">
                            <span class="toggle-label">Disable Right-Click, Copy &amp; Image Drag</span>
                            <span class="toggle-sub">Prevents visitors from right-clicking, dragging, or copying portfolio images</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="protect_right_click" value="1"
                                {{ ($settings['protect_right_click'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="toggle-row" style="margin-bottom:12px;">
                        <div class="toggle-info">
                            <span class="toggle-label">Anti-Screenshot Blur &amp; Print Block</span>
                            <span class="toggle-sub">Blurs artworks on PrintScreen / Win+Shift+S / focus loss and hides page on Print (Ctrl+P)</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="protect_screenshot" value="1"
                                {{ ($settings['protect_screenshot'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="toggle-row" style="margin-bottom:12px;">
                        <div class="toggle-info">
                            <span class="toggle-label">Block DevTools &amp; Save Page Shortcuts</span>
                            <span class="toggle-sub">Disables F12, Ctrl+Shift+I/J/C, Ctrl+U (View Source), and Ctrl+S (Save As)</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="protect_devtools" value="1"
                                {{ ($settings['protect_devtools'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>
                    </div>

                    <div class="form-divider"></div>

                    <div class="toggle-row">
                        <div class="toggle-info">
                            <span class="toggle-label">Diagonal "KAP" Image Watermark</span>
                            <span class="toggle-sub">Applies a server-side repeating KAP watermark on public portfolio artworks (originals remain untouched)</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="protect_watermark" value="1"
                                {{ ($settings['protect_watermark'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Save Protection Settings</span></button>
                    </div>
                </div>

            </form>

            {{-- ── TAB: SECURITY (SEPARATE FORM) ── --}}
            <form method="POST" action="{{ route('admin.settings.password') }}" novalidate>
                @csrf @method('PUT')
                <div class="settings-card" id="tab-security">
                    <div class="card-section-title">
                        <span class="card-section-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span> Change Password
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-input {{ $errors->has('current_password') ? 'error' : '' }}"
                            placeholder="Enter current password" required>
                        @error('current_password') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="password">New Password <span class="form-hint">min 8 chars</span></label>
                            <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                                placeholder="New password" required>
                            @error('password') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm New Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                                placeholder="Repeat new password" required>
                        </div>
                    </div>

                    <div class="settings-save-bar">
                        <button type="submit" class="btn-save"><span>Update Password</span></button>
                    </div>
                </div>
            </form>

        </main>
    </div>
</div>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.settings-card').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    const card = document.getElementById('tab-' + name);
    if (card) card.classList.add('active');
    if (btn) btn.classList.add('active');
    try { sessionStorage.setItem('kap_admin_settings_tab', name); } catch (e) {}
}

function syncProtectSubToggles() {
    const master = document.getElementById('protectMasterToggle');
    const group  = document.getElementById('protectSubGroup');
    if (!master || !group) return;
    group.style.opacity = master.checked ? '1' : '0.45';
}

document.addEventListener('DOMContentLoaded', function () {
    syncProtectSubToggles();
    try {
        const savedTab = sessionStorage.getItem('kap_admin_settings_tab');
        if (savedTab && document.getElementById('tab-' + savedTab)) {
            const btn = document.querySelector(`.tab-btn[onclick*="'${savedTab}'"]`);
            if (btn) switchTab(savedTab, btn);
        }
    } catch (e) {}
});

function previewAvatar(input) {
    if (!input.files[0]) return;
    const reader = new FileReader();
    reader.onload = e => {
        const prev = document.getElementById('avatarPreview');
        prev.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;" alt="Avatar">`;
    };
    reader.readAsDataURL(input.files[0]);
}

function updateCount(inputId, countId, max) {
    const len = document.getElementById(inputId).value.length;
    const el  = document.getElementById(countId);
    el.textContent = len + ' / ' + max;
    el.style.color = len > max * 0.9 ? '#E0A040' : 'var(--soft)';
}
</script>

{{-- Visual Photo Picker Modal for Hero Studio Pegboard Pins --}}
<div id="heroPinModal" onclick="if(event.target===this) closeHeroPinPicker()" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,17,26,0.62);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:24px;">
    <div style="width:100%;max-width:860px;max-height:85vh;background:#FFFFFF;border:1px solid #E4E7EC;border-radius:12px;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.22);">
        <div style="padding:16px 20px;border-bottom:1px solid #E4E7EC;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <div>
                <div id="heroPinModalTitle" style="font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:#18181B;">Choose Artwork</div>
                <div style="font-size:12px;color:#71717A;margin-top:2px;">Click any artwork thumbnail below to pin it on the 3D Hero pegboard.</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <input type="text" id="heroPinSearch" placeholder="Filter by title…" oninput="filterHeroPinGrid(this.value)" style="padding:7px 12px;border-radius:8px;border:1px solid #E4E7EC;font-size:12.5px;width:190px;outline:none;">
                <button type="button" onclick="closeHeroPinPicker()" style="width:32px;height:32px;border-radius:8px;border:1px solid #E4E7EC;background:#FAFAFB;color:#18181B;font-size:15px;cursor:pointer;">✕</button>
            </div>
        </div>
        <div id="heroPinGrid" style="padding:16px 20px;overflow-y:auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(136px,1fr));gap:12px;">
            @foreach($portfolios ?? [] as $p)
                @php $pUrl = Storage::disk('public')->url($p->thumbnail_url); @endphp
                <button type="button"
                        class="hero-pin-option"
                        data-id="{{ $p->id }}"
                        data-title="{{ strtolower($p->title) }}"
                        onclick="selectHeroPinPhoto('{{ $p->id }}', '{{ $pUrl }}', '{{ addslashes(Str::limit($p->title, 28)) }}')"
                        style="text-align:left;padding:6px;border-radius:9px;border:1.5px solid #E4E7EC;background:#FFFFFF;cursor:pointer;display:flex;flex-direction:column;gap:6px;transition:border-color 0.14s;">
                    <div style="width:100%;height:132px;border-radius:6px;overflow:hidden;background:#F4F4F5;padding:4px;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ $pUrl }}" alt="{{ $p->title }}" loading="lazy" decoding="async" style="max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;border-radius:4px;display:block;">
                    </div>
                    <div style="font-size:11.5px;font-weight:600;color:#18181B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding:0 2px;">
                        {{ Str::limit($p->title, 22) }}
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</div>

<script>
let activeHeroPinSlot = 1;

function openHeroPinPicker(slotNum) {
    activeHeroPinSlot = slotNum;
    const inp = document.getElementById('heroPinInput' + slotNum);
    const currentId = inp ? inp.value : '';
    const slotLabel = inp ? (inp.getAttribute('data-slot-label') || ('Slot ' + slotNum)) : ('Slot ' + slotNum);
    const titleEl = document.getElementById('heroPinModalTitle');
    if (titleEl) titleEl.textContent = 'Choose Photo — ' + slotLabel;
    const searchEl = document.getElementById('heroPinSearch');
    if (searchEl) { searchEl.value = ''; filterHeroPinGrid(''); }
    document.querySelectorAll('#heroPinGrid .hero-pin-option').forEach(btn => {
        const isSel = currentId !== '' && btn.getAttribute('data-id') === currentId;
        btn.style.borderColor = isSel ? '#2E67C8' : '#E4E7EC';
        btn.style.boxShadow   = isSel ? '0 0 0 2px rgba(46,103,200,0.22)' : 'none';
    });
    const modal = document.getElementById('heroPinModal');
    if (modal) modal.style.display = 'flex';
}

function closeHeroPinPicker() {
    const modal = document.getElementById('heroPinModal');
    if (modal) modal.style.display = 'none';
}

function filterHeroPinGrid(q) {
    const needle = (q || '').trim().toLowerCase();
    document.querySelectorAll('#heroPinGrid .hero-pin-option').forEach(btn => {
        const hay = btn.getAttribute('data-title') || '';
        btn.style.display = (!needle || hay.includes(needle)) ? 'flex' : 'none';
    });
}

function selectHeroPinPhoto(id, url, label, explicitSlot) {
    const slotNum = explicitSlot || activeHeroPinSlot;
    const inp   = document.getElementById('heroPinInput' + slotNum);
    const box   = document.getElementById('heroPinPrev' + slotNum);
    const title = document.getElementById('heroPinTitle' + slotNum);
    if (inp) inp.value = id;
    const finalUrl = url || (inp ? inp.getAttribute('data-auto-url') : '');
    if (box) {
        box.innerHTML = finalUrl
            ? `<img src="${finalUrl}" alt="Hero Slot ${slotNum}" style="max-width:100%;max-height:100%;width:auto;height:auto;object-fit:contain;border-radius:4px;display:block;">`
            : '<span style="font-size:11.5px;color:var(--soft);">No image</span>';
    }
    if (title) title.textContent = label;
    if (!explicitSlot) closeHeroPinPicker();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeHeroPinPicker();
});
</script>
</body>
</html>