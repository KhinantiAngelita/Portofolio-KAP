{{-- resources/views/admin/messages/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Messages — Admin</title>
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
        .admin-content{ flex:1; padding:32px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HEADER ── */
        .page-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:28px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) both; }
        .page-eyebrow { font-size:11px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--soft); margin-bottom:6px; display:flex; align-items:center; gap:8px; }
        .page-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#2E67C8,transparent); }
        .page-title   { font-family:'Syne',sans-serif; font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--dark); }
        .page-subtitle{ font-size:13px; color:var(--soft); margin-top:3px; }

        /* ── FLASH ── */
        .flash { padding:14px 20px; border-radius:14px; font-size:13px; margin-bottom:20px; display:flex; align-items:center; gap:10px; }
        .flash.success { background:rgba(76,175,114,0.1); border:1px solid rgba(76,175,114,0.25); color:#2A7A50; }

        /* ── FILTER BAR ── */
        .filter-bar {
            background:white; border-radius:18px; border:1px solid rgba(46,103,200,0.1);
            padding:14px 20px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;
            margin-bottom:20px; animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.05s both;
        }
        .filter-tabs { display:flex; gap:4px; }
        .filter-tab { padding:7px 16px; border-radius:100px; font-size:12px; font-weight:600; border:1.5px solid transparent; background:none; cursor:pointer; color:var(--soft); transition:all 0.2s; }
        .filter-tab:hover { background:rgba(46,103,200,0.07); color:var(--mid); }
        .filter-tab.active { background:rgba(46,103,200,0.12); border-color:rgba(46,103,200,0.25); color:var(--dark); }

        /* Bulk actions */
        .bulk-actions { display:flex; gap:8px; margin-left:auto; }
        .bulk-btn { padding:8px 16px; border-radius:100px; border:1.5px solid rgba(46,103,200,0.15); background:none; cursor:pointer; font-size:12px; font-weight:600; color:var(--mid); transition:all 0.2s; }
        .bulk-btn:hover { border-color:rgba(46,103,200,0.35); color:var(--dark); }
        .bulk-btn.danger:hover { border-color:rgba(255,100,100,0.3); color:#D0405A; background:rgba(255,100,100,0.05); }

        /* ── MESSAGES LIST ── */
        .messages-wrap { animation:fadeUp 0.45s cubic-bezier(0.16,1,0.3,1) 0.1s both; }

        .msg-card {
            background:white; border-radius:18px; border:1px solid rgba(46,103,200,0.1);
            padding:20px 24px; margin-bottom:10px; cursor:pointer;
            display:flex; align-items:flex-start; gap:16px;
            transition:transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            position:relative;
        }
        .msg-card:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(46,103,200,0.1); border-color:rgba(46,103,200,0.2); }
        .msg-card.unread { border-left:3px solid #2E67C8; }

        /* Checkbox */
        .msg-check { width:18px; height:18px; border-radius:6px; border:1.5px solid rgba(46,103,200,0.25); background:white; flex-shrink:0; margin-top:3px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.15s; }
        .msg-check.checked { background:linear-gradient(135deg,#2E67C8,#4A89EB); border-color:transparent; }
        .msg-check.checked::after { content:'✓'; font-size:10px; color:white; }

        /* Avatar */
        .msg-avatar {
            width:44px; height:44px; border-radius:50%; flex-shrink:0;
            background:linear-gradient(135deg,#DCEAFE,#FFF3B0);
            display:flex; align-items:center; justify-content:center;
            font-family:'Syne',sans-serif; font-size:16px; font-weight:800; color:#7A5ACC;
        }

        .msg-body    { flex:1; min-width:0; }
        .msg-top     { display:flex; align-items:center; gap:10px; margin-bottom:5px; flex-wrap:wrap; }
        .msg-name    { font-family:'Syne',sans-serif; font-size:14px; font-weight:800; color:var(--dark); }
        .msg-email   { font-size:12px; color:var(--soft); }
        .msg-preview { font-size:13px; color:var(--mid); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:600px; }

        .msg-meta   { display:flex; align-items:center; gap:8px; margin-left:auto; flex-shrink:0; }
        .msg-date   { font-size:11px; color:var(--soft); }
        .msg-status { font-size:10px; font-weight:700; padding:3px 10px; border-radius:100px; }
        .msg-status.unread  { background:rgba(46,103,200,0.15); color:#7A5ACC; }
        .msg-status.read    { background:rgba(138,127,168,0.1);  color:var(--soft); }
        .msg-status.replied { background:rgba(76,175,114,0.12);  color:#3A8A5A; }
        .msg-status.archived{ background:rgba(138,127,168,0.08); color:var(--soft); }

        .msg-service-badge { font-size:10px; font-weight:600; padding:3px 9px; border-radius:100px; background:rgba(46,103,200,0.1); color:#7A5ACC; }
        .unread-dot { width:8px; height:8px; border-radius:50%; background:linear-gradient(135deg,#2E67C8,#4A89EB); flex-shrink:0; }

        /* ── EMPTY STATE ── */
        .empty-state { text-align:center; padding:80px 20px; background:white; border-radius:20px; border:1.5px dashed rgba(46,103,200,0.2); }
        .empty-icon  { font-size:48px; margin-bottom:14px; opacity:0.5; }
        .empty-title { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:var(--dark); margin-bottom:6px; }
        .empty-sub   { font-size:13px; color:var(--soft); }

        /* ── PAGINATION ── */
        .pagination-wrap { display:flex; align-items:center; justify-content:space-between; padding:20px 0; }
        .pagination-info { font-size:13px; color:var(--soft); }
        .pagination-btns { display:flex; gap:4px; }
        .page-btn { width:36px; height:36px; border-radius:10px; border:1.5px solid rgba(46,103,200,0.15); background:white; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:600; color:var(--mid); transition:all 0.2s; text-decoration:none; }
        .page-btn:hover { border-color:rgba(46,103,200,0.4); color:var(--dark); }
        .page-btn.active { background:var(--dark); border-color:var(--dark); color:white; }

        /* ── MESSAGE DETAIL MODAL ── */
        .modal-backdrop { position:fixed; inset:0; background:rgba(15,12,26,0.55); backdrop-filter:blur(6px); z-index:500; display:flex; align-items:center; justify-content:center; opacity:0; pointer-events:none; transition:opacity 0.25s; }
        .modal-backdrop.open { opacity:1; pointer-events:all; }

        .modal-card { background:white; border-radius:24px; width:90%; max-width:580px; max-height:90vh; overflow-y:auto; transform:translateY(20px) scale(0.97); transition:transform 0.3s cubic-bezier(0.16,1,0.3,1); box-shadow:0 24px 64px rgba(26,21,40,0.14); }
        .modal-backdrop.open .modal-card { transform:translateY(0) scale(1); }

        .modal-header { padding:24px 28px 20px; border-bottom:1px solid rgba(46,103,200,0.1); display:flex; align-items:flex-start; justify-content:space-between; gap:16px; }
        .modal-sender-info .modal-name  { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:var(--dark); margin-bottom:4px; }
        .modal-sender-info .modal-email { font-size:13px; color:var(--soft); }
        .modal-close { width:36px; height:36px; border-radius:10px; border:1.5px solid rgba(46,103,200,0.15); background:none; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:16px; color:var(--mid); transition:all 0.15s; flex-shrink:0; }
        .modal-close:hover { background:rgba(46,103,200,0.08); color:var(--dark); }

        .modal-body { padding:24px 28px; }
        .modal-meta { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
        .modal-meta-chip { font-size:11px; font-weight:600; padding:5px 13px; border-radius:100px; background:var(--bg); color:var(--mid); border:1px solid rgba(46,103,200,0.12); }
        .modal-message { font-size:14px; color:var(--mid); line-height:1.8; white-space:pre-wrap; background:var(--bg); border-radius:14px; padding:18px; border:1px solid rgba(46,103,200,0.1); margin-bottom:20px; }

        .modal-note-label { font-size:11px; font-weight:600; letter-spacing:0.8px; text-transform:uppercase; color:var(--mid); margin-bottom:8px; display:block; }
        .modal-note { width:100%; font-family:'DM Sans',sans-serif; font-size:13px; color:var(--dark); background:var(--bg); border:1.5px solid rgba(46,103,200,0.14); border-radius:12px; padding:12px 14px; resize:vertical; min-height:80px; outline:none; transition:border-color 0.2s; }
        .modal-note:focus { border-color:rgba(46,103,200,0.5); background:white; }

        .modal-footer { padding:20px 28px 24px; border-top:1px solid rgba(46,103,200,0.08); display:flex; gap:10px; flex-wrap:wrap; }
        .modal-action-btn { display:flex; align-items:center; gap:6px; padding:10px 18px; border-radius:100px; border:1.5px solid transparent; cursor:pointer; font-size:12px; font-weight:600; transition:all 0.2s; text-decoration:none; }
        .modal-action-btn.reply   { background:var(--dark); color:white; border-color:var(--dark); }
        .modal-action-btn.reply:hover { background:#2A1F40; }
        .modal-action-btn.archive { background:none; border-color:rgba(46,103,200,0.2); color:var(--mid); }
        .modal-action-btn.archive:hover { border-color:rgba(46,103,200,0.4); color:var(--dark); }
        .modal-action-btn.del     { background:none; border-color:rgba(255,100,100,0.15); color:#D0405A; margin-left:auto; }
        .modal-action-btn.del:hover { background:rgba(255,100,100,0.07); border-color:rgba(255,100,100,0.3); }

        /* ── RESPONSIVE ── */
        @media (max-width:900px)  { .admin-main{margin-left:0} .admin-content{padding:20px} .msg-preview{max-width:280px} }
        @media (max-width:600px)  { .msg-meta{display:none} }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('components.admin.sidebar')
    <div class="admin-main">
        @include('components.admin.navbar', ['pageTitle' => 'Messages'])
        <main class="admin-content">

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Inbox</div>
                    <h1 class="page-title">Messages
                        @if($unreadCount > 0)
                            <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#2E67C8,#4A89EB);color:white;font-size:12px;font-weight:800;margin-left:8px;vertical-align:middle;">{{ $unreadCount }}</span>
                        @endif
                    </h1>
                    <p class="page-subtitle">Messages from your contact form.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="flash success">✓ {{ session('success') }}</div>
            @endif

            {{-- Filter bar --}}
            <div class="filter-bar">
                <div class="filter-tabs">
                    <button class="filter-tab {{ !request('status') ? 'active' : '' }}"
                            onclick="location.href='{{ route('admin.messages.index') }}'">
                        Inbox
                    </button>
                    <button class="filter-tab {{ request('status') === 'unread' ? 'active' : '' }}"
                            onclick="location.href='?status=unread'">
                        Unread
                        @if($unreadCount > 0)
                            <span style="background:rgba(46,103,200,0.2);padding:1px 6px;border-radius:100px;font-size:10px;">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <button class="filter-tab {{ request('status') === 'replied' ? 'active' : '' }}"
                            onclick="location.href='?status=replied'">
                        Replied
                    </button>
                    <button class="filter-tab {{ request('status') === 'archived' ? 'active' : '' }}"
                            onclick="location.href='?status=archived'">
                        Archived
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.messages.bulk') }}" id="bulkForm" style="margin-left:auto;">
                    @csrf
                    <input type="hidden" name="action" id="bulkAction">
                    <div id="bulkIdsContainer"></div>
                    <div class="bulk-actions" id="bulkActionsBar" style="display:none;">
                        <button type="button" class="bulk-btn" onclick="doBulk('read')">Mark Read</button>
                        <button type="button" class="bulk-btn" onclick="doBulk('archived')">Archive</button>
                        <button type="button" class="bulk-btn danger" onclick="doBulk('delete')">Delete</button>
                    </div>
                </form>
            </div>

            {{-- Messages --}}
            <div class="messages-wrap">
                @forelse($messages as $msg)
                <div class="msg-card {{ $msg->status === 'unread' ? 'unread' : '' }}"
                     data-id="{{ $msg->id }}"
                     onclick="openMessage({{ $msg->id }}, event)">

                    <div class="msg-check" id="check-{{ $msg->id }}" onclick="toggleCheck({{ $msg->id }}, event)"></div>

                    <div class="msg-avatar">{{ strtoupper(substr($msg->name, 0, 1)) }}</div>

                    <div class="msg-body">
                        <div class="msg-top">
                            @if($msg->status === 'unread') <div class="unread-dot"></div> @endif
                            <span class="msg-name">{{ $msg->name }}</span>
                            <span class="msg-email">{{ $msg->email }}</span>
                            @if($msg->service)
                                <span class="msg-service-badge">{{ $msg->service }}</span>
                            @endif
                        </div>
                        <div class="msg-preview">{{ Str::limit($msg->message, 90) }}</div>
                    </div>

                    <div class="msg-meta">
                        <span class="msg-status {{ $msg->status }}">{{ ucfirst($msg->status) }}</span>
                        <span class="msg-date">{{ $msg->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <div class="empty-icon">✉</div>
                    <div class="empty-title">No messages yet</div>
                    <p class="empty-sub">Messages from your contact form will appear here.</p>
                </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($messages->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Showing {{ $messages->firstItem() }}–{{ $messages->lastItem() }} of {{ $messages->total() }}
                </div>
                <div class="pagination-btns">
                    @if($messages->onFirstPage())
                        <span class="page-btn" style="opacity:0.35;cursor:not-allowed;">‹</span>
                    @else
                        <a href="{{ $messages->previousPageUrl() }}" class="page-btn">‹</a>
                    @endif

                    @foreach($messages->getUrlRange(1, $messages->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="page-btn {{ $page == $messages->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach

                    @if($messages->hasMorePages())
                        <a href="{{ $messages->nextPageUrl() }}" class="page-btn">›</a>
                    @else
                        <span class="page-btn" style="opacity:0.35;cursor:not-allowed;">›</span>
                    @endif
                </div>
            </div>
            @endif

        </main>
    </div>
</div>

{{-- ── MESSAGE DETAIL MODAL ── --}}
<div class="modal-backdrop" id="msgModal">
    <div class="modal-card" id="msgModalCard">
        <div class="modal-header">
            <div class="modal-sender-info">
                <div class="modal-name"  id="modalName">—</div>
                <div class="modal-email" id="modalEmail">—</div>
            </div>
            <button class="modal-close" onclick="closeMessage()">✕</button>
        </div>
        <div class="modal-body">
            <div class="modal-meta" id="modalMeta"></div>
            <div class="modal-message" id="modalMessage"></div>

            <form method="POST" id="noteForm" onsubmit="saveNote(event)">
                @csrf @method('PATCH')
                <label class="modal-note-label">Internal Note</label>
                <textarea class="modal-note" id="modalNote" name="reply_note"
                    placeholder="Add a note for yourself…" rows="3"></textarea>
                <div style="display:flex;justify-content:flex-end;margin-top:8px;">
                    <button type="submit" class="modal-action-btn reply" id="saveNoteBtn" style="padding:7px 14px;font-size:12px;"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg> Save Note</button>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <a id="modalReplyBtn" href="#" class="modal-action-btn reply">✉ Reply via Email</a>
            <form id="repliedForm" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="replied">
                <button type="submit" class="modal-action-btn archive" id="repliedBtn">✓ Mark Replied</button>
            </form>
            <form id="statusForm" method="POST" style="display:inline;">
                @csrf @method('PATCH')
                <input type="hidden" name="status" id="statusInput" value="archived">
                <button type="submit" class="modal-action-btn archive" id="archiveBtn">Archive</button>
            </form>
            <button class="modal-action-btn del" id="deleteBtn" onclick="deleteMessage()">Delete</button>
        </div>
    </div>
</div>

<script>
let currentMsgId = null;
let selectedIds  = new Set();

// ── Open message modal ──
async function openMessage(id, e) {
    if (e.target.classList.contains('msg-check') || e.target.closest('.msg-check')) return;
    currentMsgId = id;

    const res  = await fetch(`/admin/messages/${id}`, {
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    });
    const data = await res.json();

    document.getElementById('modalName').textContent  = data.name;
    document.getElementById('modalEmail').textContent = data.email;
    document.getElementById('modalMessage').textContent = data.message;
    document.getElementById('modalNote').value = data.reply_note || '';
    document.getElementById('modalReplyBtn').href = `mailto:${data.email}?subject=Re: Your message`;

    // Status forms
    document.getElementById('statusForm').action = `/admin/messages/${id}/status`;
    document.getElementById('repliedForm').action = `/admin/messages/${id}/status`;
    const repliedBtn = document.getElementById('repliedBtn');
    if (repliedBtn) repliedBtn.style.display = data.status === 'replied' ? 'none' : '';
    const archiveBtn = document.getElementById('archiveBtn');
    if (data.status === 'archived') {
        archiveBtn.textContent = 'Unarchive';
        document.getElementById('statusInput').value = 'read';
    } else {
        archiveBtn.textContent = 'Archive';
        document.getElementById('statusInput').value = 'archived';
    }

    // Note form
    document.getElementById('noteForm').action = `/admin/messages/${id}/note`;

    // Meta chips (XSS-safe DOM creation)
    const metaEl = document.getElementById('modalMeta');
    metaEl.innerHTML = '';
    const addChip = (text, capitalize = false) => {
        const span = document.createElement('span');
        span.className = 'modal-meta-chip';
        if (capitalize) span.style.textTransform = 'capitalize';
        span.textContent = text;
        metaEl.appendChild(span);
    };
    addChip(` ${data.created_at}`);
    if (data.service) addChip(` ${data.service}`);
    if (data.budget)  addChip(` ${data.budget}`);
    addChip(data.status || 'read', true);

    // Mark card as read visually
    const card = document.querySelector(`.msg-card[data-id="${id}"]`);
    if (card) card.classList.remove('unread');

    document.getElementById('msgModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeMessage() {
    document.getElementById('msgModal').classList.remove('open');
    document.body.style.overflow = '';
    currentMsgId = null;
}

document.getElementById('msgModal').addEventListener('click', function(e) {
    if (e.target === this) closeMessage();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMessage(); });

// ── Save internal note ──
function saveNote(e) {
    e.preventDefault();
    const form = document.getElementById('noteForm');
    const btn  = document.getElementById('saveNoteBtn');
    if (btn) { btn.disabled = true; btn.textContent = 'Saving…'; }
    fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: new FormData(form),
    }).then(res => {
        if (!res.ok) throw new Error('Failed to save note');
        const note = document.getElementById('modalNote');
        note.style.borderColor = 'rgba(76,175,114,0.6)';
        if (btn) btn.textContent = '✓ Saved!';
        setTimeout(() => {
            note.style.borderColor = '';
            if (btn) { btn.disabled = false; btn.textContent = ' Save Note'; }
        }, 1500);
    }).catch(() => {
        if (btn) { btn.disabled = false; btn.textContent = ' Error — Retry'; }
    });
}

// ── Delete message ──
const CSRF_TOKEN = '{{ csrf_token() }}';

function deleteMessage() {
    if (!currentMsgId || !confirm('Delete this message permanently?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/admin/messages/' + currentMsgId;

    const tokenInput = document.createElement('input');
    tokenInput.type  = 'hidden';
    tokenInput.name  = '_token';
    tokenInput.value = CSRF_TOKEN;

    const methodInput = document.createElement('input');
    methodInput.type  = 'hidden';
    methodInput.name  = '_method';
    methodInput.value = 'DELETE';

    form.appendChild(tokenInput);
    form.appendChild(methodInput);
    document.body.appendChild(form);
    form.submit();
}

// ── Bulk select ──
function toggleCheck(id, e) {
    e.stopPropagation();
    const el = document.getElementById(`check-${id}`);
    if (selectedIds.has(id)) {
        selectedIds.delete(id);
        el.classList.remove('checked');
    } else {
        selectedIds.add(id);
        el.classList.add('checked');
    }
    document.getElementById('bulkActionsBar').style.display = selectedIds.size > 0 ? 'flex' : 'none';
}

function doBulk(action) {
    if (selectedIds.size === 0) return;
    if (action === 'delete' && !confirm(`Delete ${selectedIds.size} message(s)?`)) return;
    document.getElementById('bulkAction').value = action;
    const container = document.getElementById('bulkIdsContainer');
    container.innerHTML = '';
    selectedIds.forEach(id => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'ids[]'; inp.value = id;
        container.appendChild(inp);
    });
    document.getElementById('bulkForm').submit();
}
</script>
</body>
</html>