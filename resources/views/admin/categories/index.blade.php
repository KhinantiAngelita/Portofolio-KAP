{{-- resources/views/admin/categories/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FC; --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
            --sidebar-w:260px;
        }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--dark); min-height:100vh; }
        .admin-layout { display:flex; min-height:100vh; }
        .admin-main   { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-width:0; }
        .admin-content { flex:1; padding:32px; max-width:860px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HEADER ── */
        .page-header {
            display:flex; align-items:flex-end; justify-content:space-between;
            margin-bottom:28px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both;
        }
        .page-eyebrow {
            font-size:11px; font-weight:600; letter-spacing:2px;
            text-transform:uppercase; color:var(--soft);
            display:flex; align-items:center; gap:8px; margin-bottom:6px;
        }
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }
        .page-title { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--dark); }
        .page-subtitle { font-size:13px; color:var(--soft); margin-top:3px; }

        .btn-primary {
            display:inline-flex; align-items:center; gap:7px;
            padding:11px 22px; border-radius:100px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            color:white; background:var(--dark); text-decoration:none;
            position:relative; overflow:hidden;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s;
        }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(26,21,40,0.2); }
        .btn-primary:hover::before { opacity:1; }
        .btn-primary span { position:relative; z-index:1; }

        /* ── FLASH ── */
        .flash {
            padding:14px 20px; border-radius:14px; font-size:13px;
            margin-bottom:20px; display:flex; align-items:center; gap:10px;
            animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1) both;
        }
        .flash.success { background:rgba(76,175,114,0.1); border:1px solid rgba(76,175,114,0.25); color:#2A7A50; }
        .flash.error   { background:rgba(255,100,100,0.08); border:1px solid rgba(255,100,100,0.2); color:#D0405A; }

        /* ── CATEGORY LIST ── */
        .cat-list {
            display:flex; flex-direction:column; gap:10px;
            animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both;
        }

        .cat-card {
            background:white; border-radius:18px;
            border:1px solid rgba(167,139,239,0.1);
            padding:20px 24px;
            display:flex; align-items:center; gap:16px;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .cat-card:hover {
            transform:translateY(-2px);
            box-shadow:0 8px 28px rgba(167,139,239,0.1);
        }

        .cat-card-icon {
            width:48px; height:48px; border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            font-size:22px; flex-shrink:0;
        }

        .cat-card-info { flex:1; min-width:0; }
        .cat-card-name {
            font-family:'Syne',sans-serif; font-size:15px; font-weight:800;
            color:var(--dark); letter-spacing:-0.3px;
        }
        .cat-card-meta {
            font-size:12px; color:var(--soft); margin-top:3px;
            display:flex; align-items:center; gap:10px;
        }
        .cat-card-slug {
            font-family:monospace; font-size:11px;
            background:var(--bg); color:var(--soft);
            padding:2px 8px; border-radius:6px;
        }

        .cat-card-count {
            font-family:'Syne',sans-serif; font-size:22px; font-weight:800;
            color:var(--dark); flex-shrink:0; min-width:36px; text-align:center;
        }
        .cat-count-label { font-size:10px; color:var(--soft); font-family:'DM Sans',sans-serif; font-weight:400; display:block; }

        .cat-card-actions { display:flex; gap:8px; flex-shrink:0; }
        .cat-action-btn {
            width:36px; height:36px; border-radius:10px;
            border:1.5px solid rgba(167,139,239,0.15); background:none;
            cursor:pointer; display:flex; align-items:center; justify-content:center;
            font-size:14px; color:var(--mid);
            transition:all 0.2s;
        }
        .cat-action-btn:hover { background:rgba(167,139,239,0.08); border-color:rgba(167,139,239,0.35); color:var(--dark); }
        .cat-action-btn.del:hover { background:rgba(255,100,100,0.07); border-color:rgba(255,100,100,0.2); color:#D0405A; }

        /* Drag handle */
        .cat-drag-handle {
            cursor:grab; color:rgba(138,127,168,0.3); font-size:16px;
            flex-shrink:0; transition:color 0.2s; user-select:none;
        }
        .cat-drag-handle:hover { color:rgba(138,127,168,0.6); }
        .cat-card.dragging { opacity:0.5; transform:scale(0.98); }

        /* Empty state */
        .empty-state {
            text-align:center; padding:60px 20px;
            background:white; border-radius:18px;
            border:1.5px dashed rgba(167,139,239,0.2);
        }
        .empty-icon { font-size:48px; margin-bottom:14px; opacity:0.5; }
        .empty-title { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:var(--dark); margin-bottom:6px; }
        .empty-sub { font-size:13px; color:var(--soft); }

        /* ── MODAL ── */
        .modal-backdrop {
            position:fixed; inset:0; background:rgba(15,12,26,0.55);
            backdrop-filter:blur(6px); z-index:500;
            display:flex; align-items:center; justify-content:center;
            opacity:0; pointer-events:none; transition:opacity 0.25s;
        }
        .modal-backdrop.open { opacity:1; pointer-events:all; }

        .modal-card {
            background:white; border-radius:24px; padding:36px;
            width:90%; max-width:460px;
            transform:translateY(20px) scale(0.97);
            transition:transform 0.3s cubic-bezier(0.16,1,0.3,1);
            box-shadow:0 24px 64px rgba(26,21,40,0.14);
        }
        .modal-backdrop.open .modal-card { transform:translateY(0) scale(1); }

        .modal-title {
            font-family:'Syne',sans-serif; font-size:20px; font-weight:800;
            color:var(--dark); letter-spacing:-0.5px; margin-bottom:6px;
        }
        .modal-sub { font-size:13px; color:var(--soft); margin-bottom:28px; }

        /* Form inside modal */
        .modal-form-group { margin-bottom:18px; }
        .modal-form-group:last-of-type { margin-bottom:24px; }
        .modal-label {
            display:block; font-size:11px; font-weight:600;
            letter-spacing:0.8px; text-transform:uppercase;
            color:var(--mid); margin-bottom:8px;
        }
        .modal-input, .modal-select {
            width:100%; height:46px; padding:0 16px;
            font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            background:var(--bg); border:1.5px solid rgba(167,139,239,0.14);
            border-radius:14px; outline:none;
            transition:border-color 0.25s, box-shadow 0.25s, background 0.2s;
        }
        .modal-input:focus, .modal-select:focus {
            border-color:rgba(167,139,239,0.5); background:white;
            box-shadow:0 0 0 4px rgba(167,139,239,0.07);
        }
        .modal-input::placeholder { color:rgba(138,127,168,0.45); }
        .modal-input.error { border-color:rgba(255,100,120,0.5); }
        .modal-error { font-size:12px; color:#E05070; margin-top:6px; display:none; }
        .modal-error.show { display:block; }

        /* Icon picker */
        .icon-picker { display:flex; flex-wrap:wrap; gap:8px; }
        .icon-opt {
            width:42px; height:42px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            font-size:20px; cursor:pointer;
            border:2px solid transparent; background:var(--bg);
            transition:border-color 0.2s, background 0.2s, transform 0.2s;
        }
        .icon-opt:hover { background:rgba(167,139,239,0.1); transform:scale(1.1); }
        .icon-opt.selected {
            border-color:rgba(167,139,239,0.5);
            background:rgba(167,139,239,0.1);
        }

        .modal-actions { display:flex; gap:10px; }
        .modal-btn {
            flex:1; padding:13px; border-radius:14px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .modal-btn:hover { transform:translateY(-1px); }
        .modal-btn.cancel {
            background:var(--bg); color:var(--mid);
            border:1.5px solid rgba(167,139,239,0.15);
        }
        .modal-btn.save {
            background:var(--dark); color:white; position:relative; overflow:hidden;
        }
        .modal-btn.save::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%;
            opacity:0; transition:opacity 0.3s;
        }
        .modal-btn.save:hover { box-shadow:0 8px 24px rgba(26,21,40,0.2); }
        .modal-btn.save:hover::before { opacity:1; }
        .modal-btn.save span { position:relative; z-index:1; }

        /* Delete confirm modal */
        .del-modal-icon {
            width:56px; height:56px; border-radius:50%;
            background:rgba(255,100,100,0.1);
            display:flex; align-items:center; justify-content:center;
            font-size:22px; margin:0 auto 18px;
        }
        .modal-btn.confirm-del { background:#D0405A; color:white; }
        .modal-btn.confirm-del:hover { box-shadow:0 6px 20px rgba(208,64,90,0.3); }

        /* ── RESPONSIVE ── */
        @media (max-width:900px) { .admin-main { margin-left:0; } .admin-content { padding:20px; } }
    </style>
</head>
<body>
<div class="admin-layout">

    @include('components.admin.sidebar')

    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Categories'])

        <main class="admin-content">

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Content</div>
                    <h1 class="page-title">Categories</h1>
                    <p class="page-subtitle">{{ $categories->count() }} categories · manage and reorder</p>
                </div>
                <button class="btn-primary" onclick="openAddModal()">
                    <span>+</span><span>Add Category</span>
                </button>
            </div>

            @if(session('success'))
                <div class="flash success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="flash error">⚠ {{ session('error') }}</div>
            @endif

            {{-- Category list --}}
            @if($categories->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">◈</div>
                    <div class="empty-title">No categories yet</div>
                    <p class="empty-sub">Add your first category to get started.</p>
                </div>
            @else
                <div class="cat-list" id="catList">
                    @php
                    $colors = [
                        'rgba(198,222,255,0.35)',
                        'rgba(255,214,236,0.35)',
                        'rgba(221,208,255,0.35)',
                        'rgba(255,227,200,0.35)',
                        'rgba(200,245,220,0.35)',
                    ];
                    @endphp

                    @foreach($categories as $i => $cat)
                    <div class="cat-card"
                         data-id="{{ $cat->id }}"
                         style="animation: fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) {{ $i * 0.05 + 0.05 }}s both;">

                        <span class="cat-drag-handle" title="Drag to reorder">⠿</span>

                        <div class="cat-card-icon"
                             style="background:{{ $colors[$i % count($colors)] }}">
                            {{ $cat->icon ?? '◈' }}
                        </div>

                        <div class="cat-card-info">
                            <div class="cat-card-name">{{ $cat->name }}</div>
                            <div class="cat-card-meta">
                                <span class="cat-card-slug">{{ $cat->slug }}</span>
                                <span>Order: {{ $cat->order }}</span>
                            </div>
                        </div>

                        <div style="text-align:center; flex-shrink:0; min-width:48px;">
                            <div class="cat-card-count">
                                {{ $cat->portfolios_count ?? $cat->portfolios()->count() }}
                            </div>
                            <span class="cat-count-label">works</span>
                        </div>

                        <div class="cat-card-actions">
                            <button class="cat-action-btn"
                                    title="Edit"
                                    onclick="openEditModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ $cat->icon }}', {{ $cat->order }})">
                                ✏
                            </button>
                            <button class="cat-action-btn del"
                                    title="Delete"
                                    onclick="openDelModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', {{ $cat->portfolios()->count() }})">
                                ✕
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </main>
    </div>
</div>

{{-- ── ADD / EDIT MODAL ── --}}
<div class="modal-backdrop" id="formModal">
    <div class="modal-card">
        <div class="modal-title" id="modalTitle">Add Category</div>
        <p class="modal-sub" id="modalSub">Create a new portfolio category.</p>

        <form method="POST" id="catForm">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="icon" id="iconHidden" value="🎨">

            <div class="modal-form-group">
                <label class="modal-label" for="catName">Category Name</label>
                <input type="text" id="catName" name="name"
                       class="modal-input" placeholder="e.g. Graphic Design"
                       maxlength="50" required>
                <div class="modal-error" id="nameError"></div>
            </div>

            <div class="modal-form-group">
                <label class="modal-label">Icon</label>
                <div class="icon-picker" id="iconPicker">
                    @foreach(['🎨','🎬','✨','🖥','💻','📐','🖌','📸','🎵','📱','⚡','🌐'] as $ico)
                        <div class="icon-opt {{ $ico === '🎨' ? 'selected' : '' }}"
                             onclick="selectIcon(this, '{{ $ico }}')">{{ $ico }}</div>
                    @endforeach
                </div>
            </div>

            <div class="modal-form-group">
                <label class="modal-label" for="catOrder">Display Order</label>
                <input type="number" id="catOrder" name="order"
                       class="modal-input" placeholder="1"
                       min="0" max="99" value="0">
            </div>

            <div class="modal-actions">
                <button type="button" class="modal-btn cancel" onclick="closeFormModal()">Cancel</button>
                <button type="submit" class="modal-btn save">
                    <span id="saveBtnLabel">Add Category</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── DELETE CONFIRM MODAL ── --}}
<div class="modal-backdrop" id="delModal">
    <div class="modal-card" style="text-align:center; max-width:400px;">
        <div class="del-modal-icon">🗑</div>
        <div class="modal-title" id="delModalTitle">Delete Category?</div>
        <p class="modal-sub" id="delModalSub" style="margin-bottom:24px;"></p>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeDelModal()">Cancel</button>
            <form id="delForm" method="POST" style="flex:1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="modal-btn confirm-del" style="width:100%;">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
// ── Form Modal ──
function openAddModal() {
    document.getElementById('modalTitle').textContent  = 'Add Category';
    document.getElementById('modalSub').textContent    = 'Create a new portfolio category.';
    document.getElementById('saveBtnLabel').textContent = 'Add Category';
    document.getElementById('catForm').action = '{{ route("admin.categories.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('catName').value  = '';
    document.getElementById('catOrder').value = '0';
    selectIconByValue('🎨');
    document.getElementById('nameError').classList.remove('show');
    document.getElementById('formModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('catName').focus(), 300);
}

function openEditModal(id, name, icon, order) {
    document.getElementById('modalTitle').textContent  = 'Edit Category';
    document.getElementById('modalSub').textContent    = 'Update this category\'s details.';
    document.getElementById('saveBtnLabel').textContent = 'Save Changes';
    document.getElementById('catForm').action = `/admin/categories/${id}`;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('catName').value  = name;
    document.getElementById('catOrder').value = order;
    selectIconByValue(icon || '🎨');
    document.getElementById('nameError').classList.remove('show');
    document.getElementById('formModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('catName').focus(), 300);
}

function closeFormModal() {
    document.getElementById('formModal').classList.remove('open');
    document.body.style.overflow = '';
}

// ── Icon picker ──
function selectIcon(el, ico) {
    document.querySelectorAll('.icon-opt').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('iconHidden').value = ico;
}
function selectIconByValue(ico) {
    document.querySelectorAll('.icon-opt').forEach(o => {
        const match = o.textContent.trim() === ico;
        o.classList.toggle('selected', match);
        if (match) document.getElementById('iconHidden').value = ico;
    });
}

// ── Delete Modal ──
function openDelModal(id, name, count) {
    document.getElementById('delModalTitle').textContent = `Delete "${name}"?`;
    document.getElementById('delModalSub').textContent   = count > 0
        ? `This category has ${count} work(s). You cannot delete it until all works are moved or removed.`
        : 'This action cannot be undone.';
    document.getElementById('delForm').action          = `/admin/categories/${id}`;
    document.querySelector('#delForm .confirm-del').disabled = count > 0;
    document.getElementById('delModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeDelModal() {
    document.getElementById('delModal').classList.remove('open');
    document.body.style.overflow = '';
}

// Close on backdrop click + ESC
['formModal','delModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
        if (e.target === this) { this.classList.remove('open'); document.body.style.overflow = ''; }
    });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.getElementById('formModal').classList.remove('open');
        document.getElementById('delModal').classList.remove('open');
        document.body.style.overflow = '';
    }
});
</script>
</body>
</html>