{{-- resources/views/admin/settings/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FC; --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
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
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }
        .page-title   { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--dark); }
        .page-subtitle{ font-size:13px; color:var(--soft); margin-top:3px; }

        /* ── FLASH ── */
        .flash { padding:14px 20px; border-radius:14px; font-size:13px; margin-bottom:24px; display:flex; align-items:center; gap:10px; animation:fadeUp 0.4s both; }
        .flash.success { background:rgba(76,175,114,0.1); border:1px solid rgba(76,175,114,0.25); color:#2A7A50; }
        .flash.error   { background:rgba(255,100,100,0.08); border:1px solid rgba(255,100,100,0.2); color:#D0405A; }

        /* ── TABS ── */
        .settings-tabs { display:flex; gap:4px; margin-bottom:24px; background:white; border:1px solid rgba(167,139,239,0.1); border-radius:14px; padding:6px; width:fit-content; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both; }
        .tab-btn { padding:9px 22px; border-radius:10px; border:none; background:none; cursor:pointer; font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; color:var(--soft); transition:all 0.2s; }
        .tab-btn.active { background:var(--dark); color:white; font-weight:600; }
        .tab-btn:hover:not(.active) { background:rgba(167,139,239,0.07); color:var(--mid); }

        /* ── SECTION CARD ── */
        .settings-card { background:white; border-radius:20px; border:1px solid rgba(167,139,239,0.1); padding:28px; margin-bottom:16px; display:none; animation:fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both; }
        .settings-card.active { display:block; }

        .card-section-title { font-family:'Syne',sans-serif; font-size:14px; font-weight:800; color:var(--dark); padding-bottom:16px; margin-bottom:20px; border-bottom:1px solid rgba(167,139,239,0.1); display:flex; align-items:center; gap:8px; }
        .card-section-icon  { width:28px; height:28px; border-radius:8px; background:rgba(167,139,239,0.1); display:flex; align-items:center; justify-content:center; font-size:13px; }

        /* ── FORM ELEMENTS ── */
        .form-group  { margin-bottom:20px; }
        .form-group:last-child { margin-bottom:0; }
        .form-row    { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .form-label  { display:block; font-size:11px; font-weight:600; letter-spacing:0.6px; text-transform:uppercase; color:var(--mid); margin-bottom:8px; }
        .form-hint   { font-weight:400; letter-spacing:0; text-transform:none; color:var(--soft); font-size:11px; margin-left:6px; }
        .form-input, .form-textarea, .form-select {
            width:100%; font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            background:var(--bg); border:1.5px solid rgba(167,139,239,0.14);
            border-radius:14px; outline:none;
            transition:border-color 0.25s, box-shadow 0.25s, background 0.2s;
        }
        .form-input, .form-select { height:46px; padding:0 16px; }
        .form-textarea { padding:14px 16px; resize:vertical; min-height:110px; line-height:1.6; }
        .form-input::placeholder, .form-textarea::placeholder { color:rgba(138,127,168,0.45); }
        .form-input:focus, .form-textarea:focus, .form-select:focus { border-color:rgba(167,139,239,0.5); background:white; box-shadow:0 0 0 4px rgba(167,139,239,0.07); }
        .form-input.error { border-color:rgba(255,100,120,0.5); }
        .form-error { font-size:12px; color:#E05070; margin-top:5px; }

        /* Input with prefix icon */
        .input-prefix-wrap { position:relative; }
        .input-prefix { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:13px; color:var(--soft); pointer-events:none; }
        .input-prefix-wrap .form-input { padding-left:36px; }

        /* ── TOGGLE ── */
        .toggle-row { display:flex; align-items:center; justify-content:space-between; padding:14px 0; border-bottom:1px solid rgba(167,139,239,0.07); }
        .toggle-row:last-child { border-bottom:none; padding-bottom:0; }
        .toggle-row:first-child { padding-top:0; }
        .toggle-info .toggle-label { font-size:13.5px; font-weight:600; color:var(--dark); display:block; }
        .toggle-info .toggle-sub   { font-size:12px; color:var(--soft); margin-top:2px; }
        .toggle-switch { position:relative; width:44px; height:24px; flex-shrink:0; }
        .toggle-switch input { opacity:0; width:0; height:0; position:absolute; }
        .toggle-track { position:absolute; inset:0; border-radius:100px; background:rgba(167,139,239,0.15); cursor:pointer; transition:background 0.25s; }
        .toggle-switch input:checked ~ .toggle-track { background:linear-gradient(90deg,#A78BEF,#EE9BC3); }
        .toggle-thumb { position:absolute; top:3px; left:3px; width:18px; height:18px; border-radius:50%; background:white; box-shadow:0 1px 4px rgba(0,0,0,0.15); transition:transform 0.25s cubic-bezier(0.16,1,0.3,1); pointer-events:none; }
        .toggle-switch input:checked ~ .toggle-track .toggle-thumb { transform:translateX(20px); }

        /* ── AVATAR UPLOADER ── */
        .avatar-upload { display:flex; align-items:center; gap:20px; }
        .avatar-preview {
            width:80px; height:80px; border-radius:50%; flex-shrink:0;
            background:linear-gradient(135deg,#9B7FE8,#EE9BC3);
            display:flex; align-items:center; justify-content:center;
            font-family:'Syne',sans-serif; font-size:28px; font-weight:800; color:white;
            overflow:hidden; border:3px solid rgba(167,139,239,0.2);
        }
        .avatar-preview img { width:100%; height:100%; object-fit:cover; }
        .avatar-upload-btn {
            padding:10px 20px; border-radius:100px;
            border:1.5px solid rgba(167,139,239,0.2); background:none; cursor:pointer;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500; color:var(--mid);
            transition:all 0.2s; position:relative; overflow:hidden;
        }
        .avatar-upload-btn input { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; }
        .avatar-upload-btn:hover { border-color:rgba(167,139,239,0.4); color:var(--dark); background:rgba(167,139,239,0.05); }
        .avatar-upload-hint { font-size:12px; color:var(--soft); margin-top:6px; }

        /* ── SAVE BAR ── */
        .save-bar { display:flex; align-items:center; justify-content:flex-end; gap:12px; margin-top:24px; padding-top:20px; border-top:1px solid rgba(167,139,239,0.1); }
        .btn-save {
            padding:12px 32px; border-radius:100px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:white;
            background:var(--dark); position:relative; overflow:hidden;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .btn-save::before { content:''; position:absolute; inset:0; background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s; }
        .btn-save:hover   { transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,21,40,0.2); }
        .btn-save:hover::before { opacity:1; }
        .btn-save span    { position:relative; z-index:1; }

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
                <div class="flash error">⚠ {{ $errors->first() }}</div>
            @endif

            {{-- Tabs --}}
            <div class="settings-tabs">
                <button class="tab-btn active" onclick="switchTab('general', this)">👤 Profile</button>
                <button class="tab-btn"        onclick="switchTab('social',  this)">🔗 Social</button>
                <button class="tab-btn"        onclick="switchTab('seo',     this)">🔍 SEO</button>
            </div>

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                {{-- ── TAB: PROFILE ── --}}
                <div class="settings-card active" id="tab-general">

                    <div class="card-section-title">
                        <span class="card-section-icon">👤</span> Profile & Identity
                    </div>

                    {{-- Avatar --}}
                    <div class="form-group">
                        <label class="form-label">Profile Photo</label>
                        <div class="avatar-upload">
                            <div class="avatar-preview" id="avatarPreview">
                                @if(!empty($settings['avatar_url']))
                                    <img src="{{ Storage::url($settings['avatar_url']) }}" id="avatarImg" alt="Avatar">
                                @else
                                    <span id="avatarInitial">{{ strtoupper(substr($settings['name'] ?? 'A', 0, 1)) }}</span>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="avatar-upload-btn">
                                    <input type="file" name="avatar" accept="image/*" onchange="previewAvatar(this)">
                                    Upload Photo
                                </button>
                                <div class="avatar-upload-hint">JPG, PNG, WebP — max 2MB</div>
                            </div>
                        </div>
                    </div>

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
                                placeholder="e.g. Designer & Developer"
                                value="{{ old('tagline', $settings['tagline'] ?? '') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bio">Bio <span class="form-hint">max 1000 chars</span></label>
                        <textarea id="bio" name="bio" class="form-textarea" rows="4"
                            placeholder="Tell visitors about yourself…"
                            maxlength="1000">{{ old('bio', $settings['bio'] ?? '') }}</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">✉</span>
                                <input type="email" id="email" name="email" class="form-input"
                                    placeholder="hello@youremail.com"
                                    value="{{ old('email', $settings['email'] ?? '') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="whatsapp">WhatsApp Number <span class="form-hint">with country code</span></label>
                            <div class="input-prefix-wrap">
                                <span class="input-prefix">💬</span>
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
                                placeholder="e.g. Indonesia 🇮🇩"
                                value="{{ old('location', $settings['location'] ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cv_url">CV / Resume URL <span class="form-hint">optional</span></label>
                            <input type="url" id="cv_url" name="cv_url" class="form-input"
                                placeholder="https://drive.google.com/…"
                                value="{{ old('cv_url', $settings['cv_url'] ?? '') }}">
                        </div>
                    </div>

                    <div class="toggle-row" style="margin-top:8px;">
                        <div class="toggle-info">
                            <span class="toggle-label">Available for Work</span>
                            <span class="toggle-sub">Shows green "Available" badge in navbar</span>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="available" value="1"
                                {{ ($settings['available'] ?? '1') === '1' ? 'checked' : '' }}>
                            <div class="toggle-track"><div class="toggle-thumb"></div></div>
                        </label>
                    </div>

                    <div class="save-bar">
                        <button type="submit" class="btn-save"><span>Save Profile</span></button>
                    </div>
                </div>

                {{-- ── TAB: SOCIAL ── --}}
                <div class="settings-card" id="tab-social">
                    <div class="card-section-title">
                        <span class="card-section-icon">🔗</span> Social Media Links
                    </div>

                    @foreach([
                        ['key'=>'behance',   'label'=>'Behance',   'icon'=>'𝐁', 'placeholder'=>'https://behance.net/yourname'],
                        ['key'=>'dribbble',  'label'=>'Dribbble',  'icon'=>'◉', 'placeholder'=>'https://dribbble.com/yourname'],
                        ['key'=>'instagram', 'label'=>'Instagram', 'icon'=>'◻', 'placeholder'=>'https://instagram.com/yourname'],
                        ['key'=>'linkedin',  'label'=>'LinkedIn',  'icon'=>'in','placeholder'=>'https://linkedin.com/in/yourname'],
                        ['key'=>'github',    'label'=>'GitHub',    'icon'=>'⌥', 'placeholder'=>'https://github.com/yourname'],
                    ] as $social)
                    <div class="form-group">
                        <label class="form-label" for="{{ $social['key'] }}">{{ $social['label'] }}</label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">{{ $social['icon'] }}</span>
                            <input type="text" id="{{ $social['key'] }}" name="{{ $social['key'] }}"
                                class="form-input"
                                placeholder="{{ $social['placeholder'] }}"
                                value="{{ old($social['key'], $settings[$social['key']] ?? '') }}">
                        </div>
                    </div>
                    @endforeach

                    <div class="save-bar">
                        <button type="submit" class="btn-save"><span>Save Social Links</span></button>
                    </div>
                </div>

                {{-- ── TAB: SEO ── --}}
                <div class="settings-card" id="tab-seo">
                    <div class="card-section-title">
                        <span class="card-section-icon">🔍</span> SEO & Meta Tags
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="meta_title">Meta Title <span class="form-hint">max 60 chars</span></label>
                        <input type="text" id="meta_title" name="meta_title" class="form-input"
                            placeholder="Creative Portfolio"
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

                    <div class="save-bar">
                        <button type="submit" class="btn-save"><span>Save SEO Settings</span></button>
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
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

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
</body>
</html>