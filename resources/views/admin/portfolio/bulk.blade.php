{{-- resources/views/admin/portfolio/bulk.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bulk Upload Works — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --purple: #C6DEFF; --pink: #FFE566; --orange: #FFE3C8;
            --dark: #1A1528; --mid: #4A4060; --soft: #8A7FA8;
            --bg: #F4F8FE; --grad-main: linear-gradient(135deg,#2E67C8,#4A89EB);
            --sidebar-w: 260px;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--dark); min-height: 100vh; }
        .admin-layout  { display: flex; min-height: 100vh; }
        .admin-main    { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .admin-content { flex: 1; padding: 32px; max-width: 1200px; }

        .page-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 24px; gap: 16px; flex-wrap: wrap; }
        .page-eyebrow { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--soft); margin-bottom: 6px; }
        .page-title { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; letter-spacing: -1px; color: var(--dark); }
        .page-subtitle { font-size: 13px; color: var(--soft); margin-top: 4px; }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 100px;
            border: 1.5px solid rgba(46,103,200,0.28); background: white; color: var(--mid);
            font-size: 13px; font-weight: 500; text-decoration: none; cursor: pointer; transition: all 0.2s;
        }
        .btn-outline:hover { border-color: rgba(46,103,200,0.55); color: var(--dark); }

        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px; padding: 12px 26px; border-radius: 100px;
            border: none; cursor: pointer; font-family: 'Syne', sans-serif; font-size: 13.5px; font-weight: 700;
            color: white; background: var(--dark); transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        }
        .btn-primary:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(26,21,40,0.22); }
        .btn-primary:disabled { opacity: 0.45; cursor: not-allowed; }

        .card {
            background: white; border-radius: 20px; border: 1px solid rgba(46,103,200,0.12);
            padding: 24px; margin-bottom: 20px;
        }
        .card-title { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 800; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }

        .defaults-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .form-label { display: block; font-size: 11px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: var(--mid); margin-bottom: 6px; }
        .form-input, .form-select {
            width: 100%; height: 42px; padding: 0 14px; border-radius: 12px;
            border: 1.5px solid rgba(46,103,200,0.18); background: rgba(46,103,200,0.03);
            font-family: 'DM Sans', sans-serif; font-size: 13.5px; color: var(--dark); outline: none;
        }
        .form-input:focus, .form-select:focus { border-color: #2E67C8; background: white; }

        .opt-row {
            margin-top: 16px; padding-top: 14px; border-top: 1px dashed rgba(46,103,200,0.18);
            display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
        }
        .opt-check { display: inline-flex; align-items: center; gap: 8px; font-size: 13px; color: var(--mid); cursor: pointer; }
        .opt-check input { width: 16px; height: 16px; accent-color: #2E67C8; cursor: pointer; }

        /* Mode Switcher */
        .mode-switch { display: inline-flex; gap: 6px; padding: 5px; background: #EFEBF9; border-radius: 100px; margin-bottom: 18px; }
        .mode-btn {
            border: none; background: transparent; padding: 9px 18px; border-radius: 100px;
            font-family: 'Syne', sans-serif; font-size: 12.5px; font-weight: 700; color: var(--mid);
            cursor: pointer; transition: all 0.2s;
        }
        .mode-btn.active { background: var(--dark); color: white; box-shadow: 0 4px 14px rgba(26,21,40,0.18); }
        .carousel-meta-box {
            display: none; grid-template-columns: 1.2fr 1.6fr auto; gap: 14px; align-items: end;
            padding: 16px; margin-bottom: 16px; border-radius: 14px;
            background: linear-gradient(135deg, rgba(46,103,200,0.08), rgba(238,155,195,0.08));
            border: 1.5px solid rgba(46,103,200,0.22);
        }
        .carousel-meta-box.show { display: grid; }
        .pin-move-group { display: inline-flex; gap: 4px; }
        .pin-move-btn {
            width: 24px; height: 24px; border-radius: 6px; border: 1px solid rgba(46,103,200,0.28);
            background: white; color: var(--dark); font-size: 11px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .pin-move-btn:hover { background: #1A1528; color: white; }

        /* Drop Zone */
        .drop-zone {
            border: 2px dashed rgba(46,103,200,0.4); border-radius: 20px; padding: 44px 24px;
            text-align: center; background: linear-gradient(135deg, rgba(198,222,255,0.12), rgba(255,214,236,0.14));
            cursor: pointer; transition: all 0.25s; position: relative;
        }
        .drop-zone.drag-over { border-color: #2E67C8; background: rgba(46,103,200,0.1); transform: scale(1.005); }
        .drop-zone input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .drop-icon { font-size: 36px; margin-bottom: 10px; }
        .drop-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 800; color: var(--dark); margin-bottom: 4px; }
        .drop-sub { font-size: 13px; color: var(--soft); }

        /* Preview Grid */
        .queue-header { display: flex; align-items: center; justify-content: space-between; margin: 22px 0 14px; gap: 12px; flex-wrap: wrap; }
        .queue-count { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 800; }
        .preview-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; }
        .pin-card {
            background: white; border-radius: 16px; border: 1px solid rgba(46,103,200,0.16);
            overflow: hidden; display: flex; flex-direction: column; position: relative;
            box-shadow: 0 4px 16px rgba(26,21,40,0.04);
        }
        .pin-thumb-wrap { position: relative; background: #F1EEF8; aspect-ratio: 4/3; overflow: hidden; }
        .pin-thumb-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .pin-remove {
            position: absolute; top: 8px; right: 8px; width: 28px; height: 28px; border-radius: 50%;
            border: none; background: rgba(26,21,40,0.78); color: white; cursor: pointer; font-size: 12px;
            display: flex; align-items: center; justify-content: center; transition: background 0.2s;
        }
        .pin-remove:hover { background: #E04060; }
        .pin-size {
            position: absolute; bottom: 8px; left: 8px; padding: 3px 8px; border-radius: 100px;
            background: rgba(26,21,40,0.72); color: white; font-size: 10px; font-weight: 600;
        }
        .pin-body { padding: 12px; display: flex; flex-direction: column; gap: 8px; }
        .pin-title-input {
            width: 100%; padding: 8px 10px; border-radius: 10px; border: 1.5px solid rgba(46,103,200,0.2);
            font-family: 'Syne', sans-serif; font-size: 12.5px; font-weight: 700; color: var(--dark); outline: none;
        }
        .pin-title-input:focus { border-color: #2E67C8; }
        .pin-desc-input {
            width: 100%; padding: 7px 10px; border-radius: 10px; border: 1.5px solid rgba(46,103,200,0.15);
            font-family: 'DM Sans', sans-serif; font-size: 12px; color: var(--mid); outline: none; resize: none;
        }
        .pin-desc-input:focus { border-color: #2E67C8; }
        .pin-foot { display: flex; align-items: center; justify-content: space-between; font-size: 11.5px; color: var(--soft); }
        .pin-feat { display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
        .pin-feat input { accent-color: #2E67C8; }

        /* Progress Bar */
        .progress-box { display: none; margin-top: 18px; padding: 16px 20px; border-radius: 16px; background: white; border: 1px solid rgba(46,103,200,0.2); }
        .progress-box.show { display: block; }
        .progress-top { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 8px; }
        .progress-track { height: 8px; border-radius: 100px; background: rgba(46,103,200,0.16); overflow: hidden; }
        .progress-fill { height: 100%; width: 0%; background: var(--grad-main); border-radius: 100px; transition: width 0.2s ease; }

        .alert-error {
            display: none; background: rgba(255,90,110,0.08); border: 1.5px solid rgba(255,90,110,0.28);
            color: #C03050; padding: 12px 16px; border-radius: 14px; margin-bottom: 18px; font-size: 13px;
        }
        .alert-error.show { display: block; }

        @media (max-width: 960px) {
            .admin-main { margin-left: 0; }
            .admin-content { padding: 20px; }
            .defaults-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 560px) {
            .defaults-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')

    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Bulk Upload Works'])

        <main class="admin-content">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Portfolio · Fast Batch Mode</div>
                    <h1 class="page-title"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> Bulk Upload Works</h1>
                    <p class="page-subtitle">Upload banyak karya sekaligus (cocok untuk Pinterest board Design Graphic) — judul terisi otomatis dari nama file.</p>
                </div>
                <a href="{{ route('admin.portfolio.index') }}" class="btn-outline">← Back to Portfolio</a>
            </div>

            <div class="alert-error" id="errorBox"></div>

            {{-- Global Defaults --}}
            <div class="card">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
                    <div class="card-title" style="margin-bottom:0;">Mode &amp; Global Settings</div>
                    <div class="mode-switch" role="tablist">
                        <button type="button" class="mode-btn active" id="modeIndividualBtn" onclick="setBulkMode('individual')"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg> Individual Pins</button>
                        <button type="button" class="mode-btn" id="modeCarouselBtn" onclick="setBulkMode('carousel')">❐ Carousel (1 Output)</button>
                    </div>
                </div>

                {{-- Carousel Single-Output Details --}}
                <div class="carousel-meta-box" id="carouselMetaBox">
                    <div>
                        <label class="form-label" for="carouselTitle">Judul Carousel *</label>
                        <input type="text" id="carouselTitle" class="form-input" maxlength="100" placeholder="e.g. Whitespace is the Breath of Design">
                    </div>
                    <div>
                        <label class="form-label" for="carouselDesc">Deskripsi Carousel (opsional)</label>
                        <input type="text" id="carouselDesc" class="form-input" maxlength="1000" placeholder="Deskripsi singkat untuk seluruh slide carousel ini…">
                    </div>
                    <label class="opt-check" style="height:42px;">
                        <input type="checkbox" id="carouselFeatured">
                        <span><strong>★ Featured</strong></span>
                    </label>
                </div>

                <div class="defaults-grid">
                    <div>
                        <label class="form-label" for="bulkCategory">Category</label>
                        <select id="bulkCategory" class="form-select">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ ($defaultCategory && $defaultCategory->id === $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="bulkType">Type (Feeds, Banner, dll)</label>
                        <input type="text" id="bulkType" list="bulkWorkTypeOptions" class="form-input" maxlength="50" placeholder="e.g. Feeds, Banner, Poster">
                        <datalist id="bulkWorkTypeOptions">
                            @foreach(\App\Models\Portfolio::WORK_TYPES as $wt)
                                <option value="{{ $wt }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="form-label" for="bulkYear">Year</label>
                        <input type="number" id="bulkYear" class="form-input" value="{{ date('Y') }}" min="2000" max="{{ date('Y') + 5 }}">
                    </div>
                    <div>
                        <label class="form-label" for="bulkStatus">Status</label>
                        <select id="bulkStatus" class="form-select">
                            <option value="published" selected>● Published (Langsung tampil)</option>
                            <option value="draft">○ Draft</option>
                        </select>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label" for="bulkTools">Tags / Tools (pisahkan koma)</label>
                        <input type="text" id="bulkTools" class="form-input" placeholder="Figma, Illustrator, Branding">
                    </div>
                </div>
                <div class="opt-row">
                    <label class="opt-check">
                        <input type="checkbox" id="autoCompress" checked>
                        <span><strong>Auto-Optimize WebP</strong> (max lebar 1800px, kualitas 85% — tajam &amp; super ringan untuk Pinterest board)</span>
                    </label>
                    <span style="font-size:12px;color:var(--soft);">Maksimal 50 gambar per batch · max 20MB/file</span>
                </div>
            </div>

            {{-- Drop Zone --}}
            <div class="drop-zone" id="dropZone">
                <input type="file" id="filePicker" accept="image/jpeg,image/png,image/webp" multiple>
                <div class="drop-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg></div>
                <div class="drop-title">Drag &amp; drop banyak gambar di sini, atau klik untuk memilih</div>
                <div class="drop-sub">Mendukung JPG, PNG, WebP · bisa tambah berkali-kali sebelum klik Upload</div>
            </div>

            {{-- Progress --}}
            <div class="progress-box" id="progressBox">
                <div class="progress-top">
                    <span id="progressLabel">Mempersiapkan gambar…</span>
                    <span id="progressPct">0%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
            </div>

            {{-- Queue Header & Preview Grid --}}
            <div class="queue-header" id="queueHeader" style="display:none;">
                <div class="queue-count" id="queueCount">0 gambar siap diupload</div>
                <div style="display:flex;gap:10px;align-items:center;">
                    <button type="button" class="btn-outline" onclick="clearAll()">Clear All</button>
                    <button type="button" class="btn-primary" id="uploadBtn" onclick="startBulkUpload()">
                        <span><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> Upload All Works</span>
                    </button>
                </div>
            </div>

            <div class="preview-grid" id="previewGrid"></div>
        </main>
    </div>
</div>

<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const BULK_URL = "{{ route('admin.portfolio.bulk.store') }}";
const MAX_FILES = 50;

let queue = []; // { id, file, previewUrl, title, description, is_featured }
let uid = 1;
let bulkMode = 'individual'; // 'individual' | 'carousel'

function setBulkMode(mode) {
    bulkMode = mode;
    document.getElementById('modeIndividualBtn').classList.toggle('active', mode === 'individual');
    document.getElementById('modeCarouselBtn').classList.toggle('active', mode === 'carousel');
    document.getElementById('carouselMetaBox').classList.toggle('show', mode === 'carousel');
    const upBtn = document.getElementById('uploadBtn');
    if (upBtn) upBtn.querySelector('span').textContent = mode === 'carousel' ? '❐ Upload as 1 Carousel' : ' Upload All Works';
    renderQueue();
}

function moveItem(index, dir) {
    const target = index + dir;
    if (target < 0 || target >= queue.length) return;
    [queue[index], queue[target]] = [queue[target], queue[index]];
    renderQueue();
}

const dropZone   = document.getElementById('dropZone');
const filePicker = document.getElementById('filePicker');

filePicker.addEventListener('change', e => {
    addFiles(e.target.files);
    filePicker.value = '';
});

dropZone.addEventListener('dragover', e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    addFiles(e.dataTransfer.files);
});

function filenameToTitle(name) {
    const clean = name.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ').replace(/\s+/g, ' ').trim();
    return clean.replace(/\b\w/g, c => c.toUpperCase()).slice(0, 100) || 'Untitled Work';
}

function formatBytes(bytes) {
    if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    return Math.round(bytes / 1024) + ' KB';
}

function addFiles(fileList) {
    hideError();
    const incoming = Array.from(fileList)
        .filter(f => /^image\/(jpeg|png|webp)$/.test(f.type))
        .sort((a, b) => a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' }));
    if (!incoming.length) return;

    for (const file of incoming) {
        if (queue.length >= MAX_FILES) {
            showError(`Maksimal ${MAX_FILES} gambar per sekali upload.`);
            break;
        }
        queue.push({
            id: uid++,
            file,
            previewUrl: URL.createObjectURL(file),
            title: filenameToTitle(file.name),
            description: '',
            is_featured: false,
        });
    }
    const cTitle = document.getElementById('carouselTitle');
    if (bulkMode === 'carousel' && cTitle && !cTitle.value.trim() && queue.length) {
        cTitle.value = queue[0].title.replace(/\s*slide\s*\d+/i, '').trim() || queue[0].title;
    }
    renderQueue();
}

function removeItem(id) {
    const idx = queue.findIndex(x => x.id === id);
    if (idx !== -1) {
        URL.revokeObjectURL(queue[idx].previewUrl);
        queue.splice(idx, 1);
        renderQueue();
    }
}

function clearAll() {
    queue.forEach(x => URL.revokeObjectURL(x.previewUrl));
    queue = [];
    renderQueue();
}

function renderQueue() {
    const grid   = document.getElementById('previewGrid');
    const header = document.getElementById('queueHeader');
    const count  = document.getElementById('queueCount');

    header.style.display = queue.length ? 'flex' : 'none';
    count.textContent = bulkMode === 'carousel'
        ? `❐ ${queue.length} slides siap digabung menjadi 1 Carousel`
        : `${queue.length} gambar siap diupload`;
    grid.innerHTML = '';

    queue.forEach((item, index) => {
        const card = document.createElement('div');
        card.className = 'pin-card';

        const thumbWrap = document.createElement('div');
        thumbWrap.className = 'pin-thumb-wrap';

        const img = document.createElement('img');
        img.src = item.previewUrl;
        img.alt = item.title;

        const rmBtn = document.createElement('button');
        rmBtn.type = 'button';
        rmBtn.className = 'pin-remove';
        rmBtn.textContent = '✕';
        rmBtn.title = 'Hapus dari antrean';
        rmBtn.onclick = () => removeItem(item.id);

        const sizeBadge = document.createElement('span');
        sizeBadge.className = 'pin-size';
        sizeBadge.textContent = bulkMode === 'carousel'
            ? (index === 0 ? `Slide 1 (Cover) · ${formatBytes(item.file.size)}` : `Slide ${index + 1} · ${formatBytes(item.file.size)}`)
            : formatBytes(item.file.size);

        thumbWrap.append(img, rmBtn, sizeBadge);

        const body = document.createElement('div');
        body.className = 'pin-body';

        if (bulkMode === 'individual') {
            const titleInput = document.createElement('input');
            titleInput.type = 'text';
            titleInput.className = 'pin-title-input';
            titleInput.maxLength = 100;
            titleInput.placeholder = 'Judul karya…';
            titleInput.value = item.title;
            titleInput.oninput = e => { item.title = e.target.value; };

            const descInput = document.createElement('textarea');
            descInput.className = 'pin-desc-input';
            descInput.rows = 2;
            descInput.maxLength = 1000;
            descInput.placeholder = 'Deskripsi singkat (opsional)…';
            descInput.value = item.description;
            descInput.oninput = e => { item.description = e.target.value; };

            body.append(titleInput, descInput);
        } else {
            const capInput = document.createElement('input');
            capInput.type = 'text';
            capInput.className = 'pin-title-input';
            capInput.maxLength = 100;
            capInput.placeholder = `Caption Slide ${index + 1} (opsional)…`;
            capInput.value = item.title;
            capInput.oninput = e => { item.title = e.target.value; };
            body.append(capInput);
        }

        const foot = document.createElement('div');
        foot.className = 'pin-foot';

        if (bulkMode === 'individual') {
            const featLbl = document.createElement('label');
            featLbl.className = 'pin-feat';
            const featChk = document.createElement('input');
            featChk.type = 'checkbox';
            featChk.checked = item.is_featured;
            featChk.onchange = e => { item.is_featured = e.target.checked; };
            featLbl.append(featChk, document.createTextNode('★ Featured'));
            const numSpan = document.createElement('span');
            numSpan.textContent = `#${index + 1}`;
            foot.append(featLbl, numSpan);
        } else {
            const moveGrp = document.createElement('div');
            moveGrp.className = 'pin-move-group';
            const leftBtn = document.createElement('button');
            leftBtn.type = 'button'; leftBtn.className = 'pin-move-btn'; leftBtn.textContent = '←';
            leftBtn.title = 'Geser kiri'; leftBtn.onclick = () => moveItem(index, -1);
            const rightBtn = document.createElement('button');
            rightBtn.type = 'button'; rightBtn.className = 'pin-move-btn'; rightBtn.textContent = '→';
            rightBtn.title = 'Geser kanan'; rightBtn.onclick = () => moveItem(index, 1);
            moveGrp.append(leftBtn, rightBtn);
            const numSpan = document.createElement('span');
            numSpan.textContent = index === 0 ? '★ Cover' : `Slide #${index + 1}`;
            foot.append(moveGrp, numSpan);
        }

        body.append(foot);
        card.append(thumbWrap, body);
        grid.appendChild(card);
    });
}

// Client-side Canvas WebP HD optimizer (Retina 2400px @ 92% quality — stays razor sharp!)
function optimizeImage(file, maxWidth = 2400, quality = 0.92) {
    return new Promise(resolve => {
        const img = new Image();
        const url = URL.createObjectURL(file);
        img.onload = () => {
            URL.revokeObjectURL(url);
            let { width, height } = img;
            if (width > maxWidth) {
                height = Math.round((height * maxWidth) / width);
                width = maxWidth;
            }
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);
            canvas.toBlob(blob => {
                if (!blob || blob.size >= file.size) {
                    resolve(file);
                    return;
                }
                const base = file.name.replace(/\.[^/.]+$/, '');
                resolve(new File([blob], base + '.webp', { type: 'image/webp' }));
            }, 'image/webp', quality);
        };
        img.onerror = () => { URL.revokeObjectURL(url); resolve(file); };
        img.src = url;
    });
}

function showError(msg) {
    const box = document.getElementById('errorBox');
    box.textContent = ' ' + msg;
    box.classList.add('show');
}
function hideError() {
    document.getElementById('errorBox').classList.remove('show');
}

async function startBulkUpload() {
    if (!queue.length) return;
    hideError();

    const uploadBtn     = document.getElementById('uploadBtn');
    const progressBox   = document.getElementById('progressBox');
    const progressLabel = document.getElementById('progressLabel');
    const progressPct   = document.getElementById('progressPct');
    const progressFill  = document.getElementById('progressFill');
    const compress      = document.getElementById('autoCompress').checked;

    uploadBtn.disabled = true;
    progressBox.classList.add('show');

    const categoryId = document.getElementById('bulkCategory').value;
    const workType   = document.getElementById('bulkType').value.trim();
    const yearVal    = document.getElementById('bulkYear').value;
    const statusVal  = document.getElementById('bulkStatus').value;
    const toolsVal   = document.getElementById('bulkTools').value;

    // Individual mode: upload sequentially (1 item per request) so Vercel's 4.5MB limit is NEVER hit!
    if (bulkMode === 'individual') {
        let uploadedCount = 0;
        let lastRedirect = "{{ route('admin.portfolio.index') }}";
        for (let i = 0; i < queue.length; i++) {
            const item = queue[i];
            const basePct = Math.round((i / queue.length) * 100);
            progressLabel.textContent = compress
                ? `Mengoptimasi & mengupload karya ${i + 1} / ${queue.length}…`
                : `Mengupload karya ${i + 1} / ${queue.length}…`;
            progressPct.textContent = basePct + '%';
            progressFill.style.width = basePct + '%';

            const finalFile = compress ? await optimizeImage(item.file) : item.file;
            const itemFd = new FormData();
            itemFd.append('_token', CSRF);
            itemFd.append('mode', 'individual');
            itemFd.append('category_id', categoryId);
            itemFd.append('work_type', workType);
            itemFd.append('year', yearVal);
            itemFd.append('status', statusVal);
            itemFd.append('tools_used', toolsVal);
            itemFd.append('items[0][title]', (item.title || 'Untitled Work').trim().slice(0, 100));
            itemFd.append('items[0][description]', (item.description || '').trim());
            if (item.is_featured) itemFd.append('items[0][is_featured]', '1');
            itemFd.append('items[0][thumbnail]', finalFile);

            try {
                const res = await fetch(BULK_URL, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: itemFd,
                });
                const json = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(json.message || `Gagal di karya #${i + 1} (HTTP ${res.status})`);
                }
                if (json.redirect) lastRedirect = json.redirect;
                uploadedCount++;
                const donePct = Math.round(((i + 1) / queue.length) * 100);
                progressPct.textContent = donePct + '%';
                progressFill.style.width = donePct + '%';
            } catch (err) {
                showError(err.message || `Upload gagal di karya #${i + 1}.`);
                uploadBtn.disabled = false;
                return;
            }
        }
        progressLabel.textContent = `✓ ${uploadedCount} karya berhasil diupload!`;
        progressPct.textContent = '100%';
        progressFill.style.width = '100%';
        setTimeout(() => { window.location.href = lastRedirect; }, 500);
        return;
    }

    const fd = new FormData();
    fd.append('_token', CSRF);
    fd.append('mode', bulkMode);
    if (bulkMode === 'carousel') {
        const cTitle = document.getElementById('carouselTitle').value.trim();
        if (!cTitle) {
            showError('Judul Carousel wajib diisi.');
            uploadBtn.disabled = false;
            progressBox.classList.remove('show');
            return;
        }
        fd.append('carousel_title', cTitle);
        fd.append('carousel_description', document.getElementById('carouselDesc').value.trim());
        if (document.getElementById('carouselFeatured').checked) fd.append('carousel_featured', '1');
    }
    fd.append('category_id', categoryId);
    fd.append('work_type', workType);
    fd.append('year', yearVal);
    fd.append('status', statusVal);
    fd.append('tools_used', toolsVal);

    for (let i = 0; i < queue.length; i++) {
        const item = queue[i];
        const prepPct = Math.round(((i + 1) / queue.length) * 35);
        progressLabel.textContent = compress
            ? `Mengoptimasi gambar ${i + 1} / ${queue.length}…`
            : `Menyiapkan gambar ${i + 1} / ${queue.length}…`;
        progressPct.textContent = prepPct + '%';
        progressFill.style.width = prepPct + '%';

        const finalFile = compress ? await optimizeImage(item.file) : item.file;
        fd.append(`items[${i}][title]`, (item.title || 'Untitled Work').trim().slice(0, 100));
        fd.append(`items[${i}][description]`, (item.description || '').trim());
        if (item.is_featured) fd.append(`items[${i}][is_featured]`, '1');
        fd.append(`items[${i}][thumbnail]`, finalFile);
    }

    progressLabel.textContent = `Mengupload ${queue.length} karya ke server…`;

    const xhr = new XMLHttpRequest();
    xhr.open('POST', BULK_URL, true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF);

    xhr.upload.onprogress = e => {
        if (e.lengthComputable) {
            const pct = 35 + Math.round((e.loaded / e.total) * 65);
            progressPct.textContent = pct + '%';
            progressFill.style.width = pct + '%';
        }
    };

    xhr.onload = () => {
        if (xhr.status >= 200 && xhr.status < 300) {
            const res = JSON.parse(xhr.responseText);
            progressLabel.textContent = `✓ ${res.message || 'Upload selesai!'}`;
            progressPct.textContent = '100%';
            progressFill.style.width = '100%';
            setTimeout(() => { window.location.href = res.redirect || "{{ route('admin.portfolio.index') }}"; }, 500);
        } else {
            let msg = 'Upload gagal. Periksa ukuran/format gambar atau judul.';
            try {
                const err = JSON.parse(xhr.responseText);
                if (err.message) msg = err.message;
            } catch (_) {}
            showError(msg);
            uploadBtn.disabled = false;
        }
    };

    xhr.onerror = () => {
        showError('Koneksi terputus saat mengupload.');
        uploadBtn.disabled = false;
    };

    xhr.send(fd);
}
</script>
</body>
</html>
