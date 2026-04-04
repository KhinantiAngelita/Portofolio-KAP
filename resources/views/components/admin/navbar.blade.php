{{-- resources/views/components/admin/navbar.blade.php --}}

<style>
/* ── ADMIN TOPBAR ───────────────────────────────────────────── */
.admin-topbar {
    position: sticky;
    top: 0;
    height: 64px;
    background: rgba(254,252,255,0.88);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(167,139,239,0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    z-index: 100;
    transition: box-shadow 0.3s;
}
.admin-topbar.scrolled {
    box-shadow: 0 4px 32px rgba(167,139,239,0.08);
}

/* ── LEFT: breadcrumb + mobile toggle ── */
.topbar-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.topbar-hamburger {
    display: none;
    flex-direction: column;
    gap: 5px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px;
}
.t-ham-line {
    width: 20px; height: 2px;
    border-radius: 4px;
    background: #1A1528;
    transition: transform 0.3s, opacity 0.3s;
}

.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
}
.breadcrumb-home {
    color: #8A7FA8;
    text-decoration: none;
    transition: color 0.2s;
}
.breadcrumb-home:hover { color: #1A1528; }
.breadcrumb-sep {
    color: rgba(138,127,168,0.4);
    font-size: 11px;
}
.breadcrumb-current {
    font-weight: 600;
    color: #1A1528;
}

/* ── CENTER: search ── */
.topbar-search {
    flex: 1;
    max-width: 360px;
    margin: 0 24px;
    position: relative;
}
.topbar-search-input {
    width: 100%;
    height: 38px;
    padding: 0 16px 0 40px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    background: rgba(167,139,239,0.06);
    border: 1.5px solid rgba(167,139,239,0.12);
    border-radius: 100px;
    outline: none;
    color: #1A1528;
    transition: background 0.2s, border-color 0.2s, box-shadow 0.2s;
}
.topbar-search-input::placeholder { color: rgba(138,127,168,0.5); }
.topbar-search-input:focus {
    background: rgba(255,255,255,0.95);
    border-color: rgba(167,139,239,0.4);
    box-shadow: 0 0 0 4px rgba(167,139,239,0.07);
}
.topbar-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 14px;
    opacity: 0.35;
    pointer-events: none;
}
.topbar-search-kbd {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-family: 'DM Sans', sans-serif;
    font-size: 10px;
    color: rgba(138,127,168,0.5);
    background: rgba(167,139,239,0.08);
    border: 1px solid rgba(167,139,239,0.12);
    padding: 2px 7px;
    border-radius: 5px;
    pointer-events: none;
}

/* ── RIGHT: actions ── */
.topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Icon buttons */
.topbar-icon-btn {
    width: 38px; height: 38px;
    border-radius: 12px;
    background: none;
    border: 1.5px solid rgba(167,139,239,0.12);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    color: #4A4060;
    position: relative;
    transition: background 0.2s, border-color 0.2s, transform 0.2s;
}
.topbar-icon-btn:hover {
    background: rgba(167,139,239,0.08);
    border-color: rgba(167,139,239,0.25);
    transform: translateY(-1px);
}

/* Notification badge */
.notif-badge {
    position: absolute;
    top: 6px; right: 6px;
    width: 7px; height: 7px;
    border-radius: 50%;
    background: linear-gradient(135deg, #A78BEF, #F0A8C8);
    border: 1.5px solid white;
}

/* Divider */
.topbar-divider {
    width: 1px; height: 28px;
    background: rgba(167,139,239,0.15);
    margin: 0 4px;
}

/* Quick add button */
.topbar-add-btn {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    border-radius: 100px;
    border: none;
    cursor: pointer;
    font-family: 'Syne', sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: white;
    background: #0F0C1A;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    text-decoration: none;
}
.topbar-add-btn::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgba(167,139,239,0.6), rgba(240,168,200,0.6));
    opacity: 0;
    transition: opacity 0.3s;
}
.topbar-add-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(15,12,26,0.2);
}
.topbar-add-btn:hover::before { opacity: 1; }
.topbar-add-btn span { position: relative; z-index: 1; }

/* Avatar dropdown */
.topbar-avatar-wrap {
    position: relative;
}
.topbar-avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, #9B7FE8, #EE9BC3);
    border: 2px solid rgba(167,139,239,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    cursor: pointer;
    transition: border-color 0.2s, transform 0.2s;
}
.topbar-avatar:hover {
    border-color: rgba(167,139,239,0.6);
    transform: scale(1.05);
}

/* Dropdown */
.avatar-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 220px;
    background: rgba(254,252,255,0.97);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(167,139,239,0.15);
    border-radius: 16px;
    box-shadow: 0 16px 48px rgba(26,21,40,0.12);
    padding: 8px;
    opacity: 0;
    transform: translateY(8px) scale(0.97);
    pointer-events: none;
    transition: opacity 0.2s, transform 0.2s;
    z-index: 300;
}
.avatar-dropdown.open {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: all;
}

.dd-header {
    padding: 10px 12px 12px;
    border-bottom: 1px solid rgba(167,139,239,0.1);
    margin-bottom: 6px;
}
.dd-name {
    font-family: 'Syne', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: #1A1528;
}
.dd-email {
    font-size: 11px;
    color: #8A7FA8;
    margin-top: 2px;
}

.dd-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    color: #4A4060;
    text-decoration: none;
    cursor: pointer;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
    transition: background 0.15s, color 0.15s;
}
.dd-item:hover {
    background: rgba(167,139,239,0.07);
    color: #1A1528;
}
.dd-item.danger:hover {
    background: rgba(255,100,100,0.07);
    color: #D0405A;
}
.dd-item-icon { font-size: 14px; opacity: 0.6; }
.dd-divider {
    height: 1px;
    background: rgba(167,139,239,0.1);
    margin: 6px 0;
}

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
    .topbar-hamburger { display: flex; }
    .topbar-search { display: none; }
    .admin-topbar { padding: 0 20px; }
}
@media (max-width: 480px) {
    .topbar-add-btn .add-label { display: none; }
    .topbar-add-btn { padding: 9px 12px; }
}
</style>

<header class="admin-topbar" id="adminTopbar">

    {{-- Left --}}
    <div class="topbar-left">
        {{-- Mobile hamburger --}}
        <button class="topbar-hamburger" onclick="openMobileSidebar()" aria-label="Open menu">
            <span class="t-ham-line"></span>
            <span class="t-ham-line"></span>
            <span class="t-ham-line"></span>
        </button>

        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="breadcrumb-home">Admin</a>
            <span class="breadcrumb-sep">›</span>
            <span class="breadcrumb-current" id="breadcrumbCurrent">
                {{ $pageTitle ?? 'Dashboard' }}
            </span>
        </nav>
    </div>

    {{-- Center search --}}
    <div class="topbar-search">
        <span class="topbar-search-icon">⌕</span>
        <input
            type="search"
            class="topbar-search-input"
            placeholder="Search portfolio, categories…"
            aria-label="Search"
        >
        <span class="topbar-search-kbd">⌘K</span>
    </div>

    {{-- Right --}}
    <div class="topbar-right">

        {{-- Notifications --}}
        <button class="topbar-icon-btn" title="Notifications" aria-label="Notifications">
            🔔
            <span class="notif-badge"></span>
        </button>

        {{-- Preview site --}}
        <a href="{{ route('landing.index') }}" target="_blank" class="topbar-icon-btn" title="Preview public site">
            ↗
        </a>

        <div class="topbar-divider"></div>

        {{-- Quick add --}}
        <a href="#" class="topbar-add-btn">
            <span>+</span>
            <span class="add-label">New Work</span>
        </a>

        {{-- Avatar --}}
        <div class="topbar-avatar-wrap">
            <div class="topbar-avatar" id="avatarBtn" onclick="toggleAvatarDropdown()" aria-haspopup="true" aria-expanded="false">
                ✦
            </div>
            <div class="avatar-dropdown" id="avatarDropdown" role="menu">
                <div class="dd-header">
                    <div class="dd-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="dd-email">{{ Auth::user()->email ?? '' }}</div>
                </div>
                <a href="#" class="dd-item">
                    <span class="dd-item-icon">◉</span> Profile
                </a>
                <a href="#" class="dd-item">
                    <span class="dd-item-icon">⚙</span> Settings
                </a>
                <a href="{{ route('landing.index') }}" target="_blank" class="dd-item">
                    <span class="dd-item-icon">↗</span> View Site
                </a>
                <div class="dd-divider"></div>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="dd-item danger">
                        <span class="dd-item-icon">⏻</span> Logout
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>

<script>
(function () {
    // Scroll shadow
    const topbar = document.getElementById('adminTopbar');
    window.addEventListener('scroll', () => {
        topbar.classList.toggle('scrolled', window.scrollY > 4);
    }, { passive: true });

    // Avatar dropdown
    window.toggleAvatarDropdown = function () {
        const dd  = document.getElementById('avatarDropdown');
        const btn = document.getElementById('avatarBtn');
        const open = dd.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
    };

    // Close dropdown on outside click
    document.addEventListener('click', (e) => {
        const wrap = document.querySelector('.topbar-avatar-wrap');
        if (wrap && !wrap.contains(e.target)) {
            document.getElementById('avatarDropdown')?.classList.remove('open');
            document.getElementById('avatarBtn')?.setAttribute('aria-expanded', false);
        }
    });

    // ⌘K shortcut focuses search
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
            e.preventDefault();
            document.querySelector('.topbar-search-input')?.focus();
        }
    });
})();
</script>