{{-- resources/views/components/admin/sidebar.blade.php --}}

<style>
/* ── SIDEBAR ───────────────────────────────────────────────── */
.sidebar {
    position: fixed;
    top: 0; left: 0;
    width: 260px;
    height: 100vh;
    background: #0F0C1A;
    display: flex;
    flex-direction: column;
    z-index: 200;
    transition: transform 0.35s cubic-bezier(0.16,1,0.3,1);
    overflow: hidden;
}
.sidebar::before {
    content: '';
    position: absolute;
    top: -80px; left: -80px;
    width: 260px; height: 260px;
    background: radial-gradient(circle, rgba(167,139,239,0.18) 0%, transparent 70%);
    pointer-events: none;
}
.sidebar::after {
    content: '';
    position: absolute;
    bottom: -60px; right: -60px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(240,168,200,0.12) 0%, transparent 70%);
    pointer-events: none;
}

/* ── BRAND ── */
.sb-brand {
    padding: 28px 24px 24px;
    display: flex; align-items: center; gap: 10px;
    text-decoration: none;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    flex-shrink: 0;
}
.sb-brand-icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: linear-gradient(135deg, #9B7FE8, #EE9BC3, #FFA870);
    background-size: 200%;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
    animation: sbGrad 5s ease infinite;
}
@keyframes sbGrad {
    0%,100% { background-position: 0% 50%; }
    50%      { background-position: 100% 50%; }
}
.sb-brand-text {
    font-family: 'Syne', sans-serif;
    font-weight: 800; font-size: 16px; letter-spacing: -0.5px; line-height: 1.1;
}
.sb-brand-name {
    background: linear-gradient(90deg, #DDD0FF, #FFD6EC);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.sb-brand-sub {
    font-family: 'DM Sans', sans-serif; font-size: 10px; font-weight: 400;
    color: rgba(255,255,255,0.25); letter-spacing: 1.5px; text-transform: uppercase;
    display: block; margin-top: 1px;
}

/* ── NAV ── */
.sb-nav { flex: 1; overflow-y: auto; padding: 20px 16px; scrollbar-width: none; }
.sb-nav::-webkit-scrollbar { display: none; }

.sb-section-label {
    font-family: 'DM Sans', sans-serif; font-size: 10px; font-weight: 600;
    letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,0.2);
    padding: 0 12px; margin: 20px 0 8px;
}
.sb-section-label:first-child { margin-top: 0; }

.sb-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 14px; border-radius: 12px; text-decoration: none;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 500;
    color: rgba(255,255,255,0.45);
    transition: background 0.2s, color 0.2s, padding-left 0.2s;
    position: relative; cursor: pointer;
    border: none; background: none; width: 100%; text-align: left;
}
.sb-item:hover { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.85); padding-left: 18px; }
.sb-item.active { background: rgba(167,139,239,0.15); color: #DDD0FF; }
.sb-item.active::before {
    content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
    width: 3px; height: 60%; border-radius: 0 4px 4px 0;
    background: linear-gradient(180deg, #A78BEF, #F0A8C8);
}
.sb-item-icon {
    width: 32px; height: 32px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; background: rgba(255,255,255,0.04); flex-shrink: 0;
    transition: background 0.2s;
}
.sb-item.active .sb-item-icon { background: rgba(167,139,239,0.2); }
.sb-item:hover .sb-item-icon  { background: rgba(255,255,255,0.08); }
.sb-item-label { flex: 1; }

.sb-item-arrow { font-size: 10px; opacity: 0.4; transition: transform 0.25s; }
.sb-item.expanded .sb-item-arrow { transform: rotate(90deg); }

.sb-submenu { display: none; flex-direction: column; gap: 2px; padding: 4px 0 4px 46px; }
.sb-submenu.open { display: flex; }

.sb-sub-item {
    display: block; text-decoration: none;
    font-family: 'DM Sans', sans-serif; font-size: 12.5px;
    color: rgba(255,255,255,0.35);
    padding: 7px 12px; border-radius: 8px;
    transition: color 0.2s, background 0.2s;
}
.sb-sub-item:hover { color: rgba(255,255,255,0.75); background: rgba(255,255,255,0.04); }
.sb-sub-item.active { color: #DDD0FF; background: rgba(167,139,239,0.08); }

.sb-divider { height: 1px; background: rgba(255,255,255,0.05); margin: 12px 16px; }

/* ── FOOTER ── */
.sb-footer { padding: 16px; border-top: 1px solid rgba(255,255,255,0.05); flex-shrink: 0; }
.sb-profile {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; border-radius: 12px;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);
    cursor: default; transition: background 0.2s;
}
.sb-avatar {
    width: 34px; height: 34px; border-radius: 50%;
    background: linear-gradient(135deg, #9B7FE8, #EE9BC3);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif; font-size: 14px; font-weight: 800;
    color: white; flex-shrink: 0;
}
.sb-profile-info { flex: 1; overflow: hidden; }
.sb-profile-name {
    font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 700;
    color: rgba(255,255,255,0.85); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.sb-profile-role { font-size: 10px; color: rgba(255,255,255,0.25); margin-top: 1px; }
.sb-logout-btn {
    width: 28px; height: 28px; border-radius: 8px;
    background: none; border: 1px solid rgba(255,255,255,0.07);
    color: rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center;
    font-size: 13px; cursor: pointer; flex-shrink: 0;
    transition: background 0.2s, color 0.2s, border-color 0.2s;
}
.sb-logout-btn:hover { background: rgba(255,100,100,0.1); border-color: rgba(255,100,100,0.2); color: #FF8080; }

/* ── MOBILE ── */
.sb-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(15,12,26,0.6); backdrop-filter: blur(4px);
    z-index: 199; opacity: 0; transition: opacity 0.3s;
}
.sb-overlay.show { display: block; opacity: 1; }

@media (max-width: 900px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.mobile-open { transform: translateX(0); }
}
</style>

<aside class="sidebar" id="sidebar" role="navigation" aria-label="Admin navigation">

    <a href="{{ route('landing.index') }}" class="sb-brand">
        <div class="sb-brand-icon">✦</div>
        <div class="sb-brand-text">
            <span class="sb-brand-name">Creative</span>
            <span class="sb-brand-sub">Admin Panel</span>
        </div>
    </a>

    <nav class="sb-nav">

        <div class="sb-section-label">Overview</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="sb-item-icon">⊞</span>
            <span class="sb-item-label">Dashboard</span>
        </a>

        <div class="sb-section-label">Content</div>

        {{-- Portfolio dengan submenu --}}
        <div class="sb-item {{ request()->routeIs('admin.portfolio*') ? 'active expanded' : '' }}"
             id="portfolioToggle"
             onclick="toggleSbMenu('portfolioMenu', this)">
            <span class="sb-item-icon">🖼</span>
            <span class="sb-item-label">Portfolio</span>
            <span class="sb-item-arrow">▶</span>
        </div>
        <div class="sb-submenu {{ request()->routeIs('admin.portfolio*') ? 'open' : '' }}"
             id="portfolioMenu">
            <a href="{{ route('admin.portfolio.index') }}"
               class="sb-sub-item {{ request()->routeIs('admin.portfolio.index') ? 'active' : '' }}">
                All Works
            </a>
            <a href="{{ route('admin.portfolio.create') }}"
               class="sb-sub-item {{ request()->routeIs('admin.portfolio.create') ? 'active' : '' }}">
                + Add New
            </a>
        </div>

        {{-- Categories --}}
        <a href="{{ route('admin.categories.index') }}"
           class="sb-item {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <span class="sb-item-icon">◈</span>
            <span class="sb-item-label">Categories</span>
        </a>

        {{-- Learning Tracker --}}
        <a href="{{ route('admin.learning.index') }}"
           class="sb-item {{ request()->routeIs('admin.learning*') ? 'active' : '' }}">
            <span class="sb-item-icon">📚</span>
            <span class="sb-item-label">Learning Tracker</span>
        </a>

        <div class="sb-divider"></div>

        <div class="sb-section-label">Site</div>

        <!-- <a href="{{ route('admin.settings') }}"
           class="sb-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <span class="sb-item-icon">⚙</span>
            <span class="sb-item-label">Settings</span>
        </a> -->

        <a href="{{ route('admin.messages.index') }}"
        class="sb-item {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
            <span class="sb-item-icon">✉</span>
            <span class="sb-item-label">Messages</span>
        </a>

        <a href="{{ route('admin.settings') }}"
        class="sb-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <span class="sb-item-icon">⚙</span>
            <span class="sb-item-label">Settings</span>
        </a>

        <a href="{{ route('landing.index') }}" target="_blank" class="sb-item">
            <span class="sb-item-icon">↗</span>
            <span class="sb-item-label">View Public Site</span>
        </a>

    </nav>

    <div class="sb-footer">
        <div class="sb-profile">
            <div class="sb-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="sb-profile-info">
                <div class="sb-profile-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="sb-profile-role">Portfolio Admin</div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="sb-logout-btn" title="Logout">⏻</button>
            </form>
        </div>
    </div>

</aside>

<div class="sb-overlay" id="sbOverlay" onclick="closeMobileSidebar()"></div>

<script>
function toggleSbMenu(menuId, trigger) {
    const menu   = document.getElementById(menuId);
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.sb-submenu').forEach(m => m.classList.remove('open'));
    document.querySelectorAll('.sb-item').forEach(i => i.classList.remove('expanded'));
    if (!isOpen) { menu.classList.add('open'); trigger.classList.add('expanded'); }
}
function openMobileSidebar() {
    document.getElementById('sidebar').classList.add('mobile-open');
    document.getElementById('sbOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeMobileSidebar() {
    document.getElementById('sidebar').classList.remove('mobile-open');
    document.getElementById('sbOverlay').classList.remove('show');
    document.body.style.overflow = '';
}
</script>