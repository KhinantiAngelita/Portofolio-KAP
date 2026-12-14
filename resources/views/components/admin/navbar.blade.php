{{-- resources/views/components/admin/navbar.blade.php --}}

<style>
/* ── ADMIN TOPBAR ───────────────────────────────────────────── */
.admin-topbar {
    position: sticky;
    top: 0;
    height: 62px;
    background: rgba(244, 248, 254, 0.88);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(28, 24, 41, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    z-index: 100;
    transition: box-shadow 0.25s ease;
}
.admin-topbar.scrolled {
    box-shadow: 0 4px 20px rgba(26, 21, 40, 0.05);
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
    height: 36px;
    padding: 0 14px 0 36px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    background: #FFFFFF;
    border: 1px solid rgba(26, 21, 40, 0.09);
    border-radius: 10px;
    outline: none;
    color: #1A1528;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.topbar-search-input::placeholder { color: rgba(138,127,168,0.65); }
.topbar-search-input:focus {
    background: #FFFFFF;
    border-color: #2E67C8;
    box-shadow: 0 0 0 3px rgba(46, 103, 200, 0.14);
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
    background: rgba(46,103,200,0.08);
    border: 1px solid rgba(46,103,200,0.14);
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
    border: 1.5px solid rgba(28,24,41,0.12);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    color: #4A5268;
    position: relative;
    transition: background 0.2s, border-color 0.2s, transform 0.2s;
}
.topbar-icon-btn:hover {
    background: rgba(46,103,200,0.08);
    border-color: rgba(46,103,200,0.28);
    transform: translateY(-1px);
}

/* Notification badge */
.notif-badge {
    position: absolute;
    top: 6px; right: 6px;
    width: 7px; height: 7px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2E67C8, #4A89EB);
    border: 1.5px solid white;
}

/* Divider */
.topbar-divider {
    width: 1px; height: 28px;
    background: rgba(28,24,41,0.12);
    margin: 0 4px;
}

/* Quick add button */
.topbar-add-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-family: 'Syne', sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: white;
    background: #1A1528;
    transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
    text-decoration: none;
}
.topbar-add-btn:hover {
    background: #2E2646;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(26,21,40,0.16);
}
.topbar-add-btn span { position: relative; z-index: 1; }

/* Avatar dropdown */
.topbar-avatar-wrap {
    position: relative;
}
.topbar-avatar {
    width: 34px; height: 34px;
    border-radius: 10px;
    background: #1C1829;
    border: 1px solid rgba(46, 103, 200, 0.28);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif;
    font-size: 13px;
    font-weight: 800;
    color: #FFFFFF;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
}
.topbar-avatar:hover {
    background: #2E67C8;
    border-color: rgba(46, 103, 200, 0.55);
}

/* Dropdown */
.avatar-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 220px;
    background: rgba(254,252,255,0.97);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(28,24,41,0.12);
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
    border-bottom: 1px solid rgba(28,24,41,0.08);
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
    background: rgba(46,103,200,0.07);
    color: #1A1528;
}
.dd-item.danger:hover {
    background: rgba(255,100,100,0.07);
    color: #D0405A;
}
.dd-item-icon { font-size: 14px; opacity: 0.6; }
.dd-divider {
    height: 1px;
    background: rgba(46,103,200,0.10);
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
    <form class="topbar-search" method="GET" action="{{ route('admin.portfolio.index') }}">
        <span class="topbar-search-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
        <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            class="topbar-search-input"
            placeholder="Search portfolio, categories…"
            aria-label="Search"
        >
        <span class="topbar-search-kbd">⌘K</span>
    </form>

    {{-- Right --}}
    <div class="topbar-right">

        {{-- Theme Toggle (Synced with Landing Page Dark Mode) --}}
        <button type="button" class="topbar-icon-btn" id="adminThemeToggle" title="Toggle Dark / Light Mode" aria-label="Toggle dark mode">
            <svg class="adm-moon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg class="adm-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" style="display:none;" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
        </button>

        {{-- Notifications (reuse dashboard $stats when available to avoid duplicate DB round-trip) --}}
        @php $navUnreadCount = isset($stats['unread_messages']) ? (int) $stats['unread_messages'] : \App\Models\ContactMessage::unread()->count(); @endphp
        <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="topbar-icon-btn" title="{{ $navUnreadCount > 0 ? $navUnreadCount . ' unread messages' : 'Messages' }}" aria-label="Notifications">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            @if($navUnreadCount > 0)
                <span class="notif-badge"></span>
            @endif
        </a>

        {{-- Preview site --}}
        <a href="{{ route('landing.index') }}" target="_blank" class="topbar-icon-btn" title="Preview public site" aria-label="Preview public site">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
        </a>

        <div class="topbar-divider"></div>

        {{-- Quick add --}}
        <a href="{{ route('admin.portfolio.create') }}" class="topbar-add-btn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span class="add-label">New Work</span>
        </a>

        {{-- Avatar --}}
        <div class="topbar-avatar-wrap">
            <div class="topbar-avatar" id="avatarBtn" onclick="toggleAvatarDropdown()" aria-haspopup="true" aria-expanded="false" aria-label="Account menu">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="avatar-dropdown" id="avatarDropdown" role="menu">
                <div class="dd-header">
                    <div class="dd-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                    <div class="dd-email">{{ Auth::user()->email ?? '' }}</div>
                </div>
                <a href="{{ route('admin.settings') }}" class="dd-item">
                    <span class="dd-item-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span> Profile
                </a>
                <a href="{{ route('admin.settings') }}" class="dd-item">
                    <span class="dd-item-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span> Settings
                </a>
                <a href="{{ route('landing.index') }}" target="_blank" class="dd-item">
                    <span class="dd-item-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span> View Site
                </a>
                <div class="dd-divider"></div>
                <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="dd-item danger">
                        <span class="dd-item-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span> Logout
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

    // Synced Admin Dark Mode (shared with Landing Page localStorage.kap_theme)
    const themeBtn = document.getElementById('adminThemeToggle');
    function applyAdminTheme(dark, persist) {
        document.documentElement.classList.toggle('site-dark', dark);
        document.body.classList.toggle('site-dark', dark);
        if (themeBtn) {
            const moon = themeBtn.querySelector('.adm-moon');
            const sun  = themeBtn.querySelector('.adm-sun');
            if (moon) moon.style.display = dark ? 'none' : 'block';
            if (sun)  sun.style.display  = dark ? 'block' : 'none';
        }
        if (persist) {
            try { localStorage.setItem('kap_theme', dark ? 'dark' : 'light'); } catch (e) {}
        }
    }
    try { applyAdminTheme(localStorage.getItem('kap_theme') === 'dark', false); } catch (e) {}
    themeBtn?.addEventListener('click', () => {
        applyAdminTheme(!document.body.classList.contains('site-dark'), true);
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