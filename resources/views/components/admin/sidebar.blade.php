{{-- resources/views/components/admin/sidebar.blade.php --}}

<style>
/* ── KAP STUDIO ADMIN GLOBAL THEME (Harmonized with Landing Page Soft-Blue Paper + Cobalt + Ink + Butter Yellow!) ── */
:root {
    --kap-bg: #F4F8FE;
    --kap-ink: #1C1829;
    --kap-cobalt: #2E67C8;
    --kap-yellow: #FFE566;
    --kap-jade: #39A975;
    --purple: #2E67C8 !important;
    --dark: #1C1829 !important;
    --mid: #4A5268 !important;
    --soft: #64708C !important;
    --grad-main: linear-gradient(135deg, #2E67C8, #4A89EB) !important;
}
html, body {
    scrollbar-width: none;
    -ms-overflow-style: none;
}
html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; width: 0; height: 0; }
body {
    background-color: #EEF4FD !important;
    background-image:
        radial-gradient(rgba(46, 103, 200, 0.075) 1px, transparent 1px),
        linear-gradient(180deg, #F4F8FE 0%, #E9F1FC 100%) !important;
    background-size: 20px 20px, 100% 100% !important;
    background-attachment: fixed !important;
    color: #1C1829 !important;
}
.page-eyebrow {
    color: #2E67C8 !important;
    letter-spacing: 1.6px !important;
}
.settings-card, .card, .stat-card, .panel-card, .table-card, .form-card, .work-card, .msg-card {
    border-color: rgba(28, 24, 41, 0.08) !important;
    box-shadow: 0 8px 26px rgba(28, 24, 41, 0.045) !important;
}
.tab-btn.active {
    background: #1C1829 !important;
    color: #FFFFFF !important;
    border-color: #1C1829 !important;
}
.btn-save, .btn-primary {
    background: #1C1829 !important;
    color: #FFFFFF !important;
}
.btn-save:hover, .btn-primary:hover {
    background: #2E67C8 !important;
    box-shadow: 0 8px 22px rgba(46, 103, 200, 0.25) !important;
}
.toggle-switch input:checked + .toggle-track {
    background: #2E67C8 !important;
}
.form-input:focus, .form-textarea:focus, .form-select:focus {
    border-color: #2E67C8 !important;
    box-shadow: 0 0 0 3px rgba(46, 103, 200, 0.14) !important;
}

/* ── SIDEBAR (KAP STUDIO MIDNIGHT INK SHELL) ─────────────────── */
.sidebar {
    position: fixed;
    top: 0; left: 0;
    width: 256px;
    height: 100vh;
    background: #121524;
    border-right: 1px solid rgba(116, 185, 255, 0.10);
    display: flex;
    flex-direction: column;
    z-index: 200;
    transition: width 0.28s cubic-bezier(0.16,1,0.3,1), transform 0.35s cubic-bezier(0.16,1,0.3,1);
    overflow: hidden;
}

/* ── BRAND & COLLAPSE HEADER ── */
.sb-header {
    padding: 20px 18px 18px;
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    flex-shrink: 0;
    min-height: 70px;
}
.sb-brand {
    display: flex; flex-direction: column;
    text-decoration: none;
    overflow: hidden;
    white-space: nowrap;
}
.sb-brand-text {
    font-family: 'Syne', sans-serif;
    font-weight: 800; font-size: 16px; letter-spacing: -0.4px; line-height: 1.15;
}
.sb-brand-name {
    color: #F8F6FC;
}
.sb-brand-sub {
    font-family: 'DM Sans', sans-serif; font-size: 10px; font-weight: 500;
    color: rgba(255,255,255,0.38); letter-spacing: 1.4px; text-transform: uppercase;
    display: block; margin-top: 2px;
}
.sb-collapse-btn {
    width: 30px; height: 30px; border-radius: 8px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.55);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; flex-shrink: 0;
    transition: background 0.18s, color 0.18s, border-color 0.18s, transform 0.25s;
}
.sb-collapse-btn:hover {
    background: rgba(46, 103, 200, 0.22);
    border-color: rgba(116, 185, 255, 0.42);
    color: #FFE566;
}
body.sb-collapsed .sb-collapse-btn svg {
    transform: rotate(180deg);
}

/* ── NAV ── */
.sb-nav { flex: 1; overflow-y: auto; padding: 16px 12px; scrollbar-width: none; }
.sb-nav::-webkit-scrollbar { display: none; }

.sb-section-label {
    font-family: 'DM Sans', sans-serif; font-size: 10px; font-weight: 600;
    letter-spacing: 1.8px; text-transform: uppercase; color: rgba(255,255,255,0.28);
    padding: 0 12px; margin: 18px 0 6px;
}
.sb-section-label:first-child { margin-top: 0; }

.sb-item {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 12px; border-radius: 10px; text-decoration: none;
    font-family: 'DM Sans', sans-serif; font-size: 13.5px; font-weight: 500;
    color: rgba(255,255,255,0.58);
    transition: background 0.18s ease, color 0.18s ease;
    position: relative; cursor: pointer;
    border: none; background: none; width: 100%; text-align: left;
}
.sb-item:hover { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.92); }
.sb-item.active { background: rgba(46, 103, 200, 0.20); color: #F4F7FC; font-weight: 600; }
.sb-item.active::before {
    content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
    width: 3px; height: 54%; border-radius: 0 3px 3px 0;
    background: #FFE566;
}
.sb-item-icon {
    width: 28px; height: 28px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; background: transparent; flex-shrink: 0;
    color: inherit; opacity: 0.85;
}
.sb-item.active .sb-item-icon { color: #FFE566; opacity: 1; }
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
.sb-sub-item.active { color: #FFE566; background: rgba(46, 103, 200, 0.16); }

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
    background: linear-gradient(135deg, #2E67C8, #4A89EB);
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

/* ── GLOBAL CLEAN STUDIO ADMIN DESIGN SYSTEM (MATCHES DASHBOARD ACROSS ALL PAGES) ── */
:root {
    --sidebar-w: 256px;
    --font-display: 'Syne', sans-serif;
    --font-body: 'DM Sans', sans-serif;
}
body, input, textarea, select, button {
    font-family: var(--font-body) !important;
}
body {
    background: #F6F7F9 !important;
    background-image: none !important;
    color: #18181B;
    font-size: 13px;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
}
.admin-content { width: 100%; max-width: 1320px; margin-left: auto; margin-right: auto; }
.page-eyebrow { display: none !important; }

/* 1. Headline (Page Title) — Unified Syne 800 24px across all menus */
.page-title {
    font-family: var(--font-display) !important;
    font-size: 24px !important; font-weight: 800 !important;
    letter-spacing: -0.6px !important; line-height: 1.15 !important;
    color: #18181B !important;
}
.page-subtitle, .page-sub {
    font-family: var(--font-body) !important;
    font-size: 13px !important; font-weight: 400 !important;
    line-height: 1.5 !important; color: #71717A !important;
}

/* 2. Sub-Headline (Card / Section / Modal Titles) — Unified DM Sans 700 14px */
.section-title, .card-section-title, .modal-title, .empty-title, .topbar-title {
    font-family: var(--font-body) !important;
    font-size: 14px !important; font-weight: 700 !important;
    letter-spacing: -0.2px !important; line-height: 1.3 !important;
    color: #18181B !important;
}

/* 3. Metric / Stat Numbers — Unified Syne 800 Tabular */
.stat-value, .cat-count-num {
    font-family: var(--font-display) !important;
    font-weight: 800 !important;
    font-variant-numeric: tabular-nums !important;
}

/* 4. Body, Card Titles, Table Cells & Form Labels — Unified DM Sans */
.card-title, .work-title, .t-title, .cat-name, .cat-row-name, .plan-title, .cert-title, .msg-sender {
    font-family: var(--font-body) !important;
    font-size: 13.5px !important; font-weight: 600 !important;
    letter-spacing: -0.1px !important;
}
.form-label {
    font-family: var(--font-body) !important;
    font-size: 11.5px !important; font-weight: 600 !important;
    letter-spacing: 0.05em !important;
}
.btn-primary, .btn-save, .btn-add, .topbar-add-btn, .filter-tab, .tab-btn, .settings-tab, .quick-btn-label {
    font-family: var(--font-body) !important;
    font-size: 13px !important; font-weight: 600 !important;
    letter-spacing: 0 !important;
}

/* Primary & Add buttons — flat Ink -> Cobalt hover, zero gradient shine */
.btn-primary, .btn-save, .btn-add, .topbar-add-btn {
    background: #18181B !important; color: #FFFFFF !important;
    border: 1px solid #18181B !important;
    border-radius: 8px !important;
    box-shadow: none !important;
    transition: background 0.15s ease, border-color 0.15s ease !important;
}
.btn-primary::before, .btn-save::before, .btn-add::before, .topbar-add-btn::before { display: none !important; }
.btn-primary:hover, .btn-save:hover, .btn-add:hover, .topbar-add-btn:hover {
    background: #2E67C8 !important; border-color: #2E67C8 !important;
    transform: none !important; box-shadow: none !important; opacity: 1 !important;
}

/* All cards, panels, tables & containers — flat 10px radius, 1px #E4E7EC border, zero shadow */
.card, .stat-card, .section-card, .form-section, .filter-bar, .portfolio-card,
.save-bar, .settings-card, .cat-card, .msg-card, .plan-card, .cert-card,
.table-wrap, .settings-nav, .pin-card {
    background: #FFFFFF !important;
    border-radius: 10px !important;
    border: 1px solid #E4E7EC !important;
    box-shadow: none !important;
}
.stat-card::before, .plan-card::before, .cat-card::before { display: none !important; }
.stat-card:hover, .portfolio-card:hover, .cat-card:hover, .cert-card:hover, .plan-card:hover, .msg-card:hover {
    transform: none !important;
    border-color: #A1A1AA !important;
    box-shadow: none !important;
}

/* Unified monochrome tags & clean status text (zero pastel rainbow pills) */
.cat-pill, .card-cat, .card-cat.graphic-design, .card-cat.motion-graphic,
.card-cat.video-editing, .card-cat.ui-ux, .card-cat.web-dev,
.cat-pill.graphic-design, .cat-pill.motion-graphic, .cat-pill.video-editing,
.cat-pill.ui-ux, .cat-pill.web-dev {
    background: #F6F7F9 !important;
    color: #52525B !important;
    border: 1px solid #E4E7EC !important;
    border-radius: 6px !important;
    font-size: 11.5px !important;
    font-weight: 500 !important;
    padding: 2px 8px !important;
}
.status-badge {
    background: transparent !important;
    color: #52525B !important;
    padding: 0 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
}
.status-badge.published::before { background: #16A34A !important; width: 6px !important; height: 6px !important; }
.status-badge.draft::before     { background: #D97706 !important; width: 6px !important; height: 6px !important; }

/* Filter tabs — crisp neutral pills */
.filter-tab, .tab-btn, .settings-tab {
    border-radius: 8px !important;
    border: 1px solid transparent !important;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease !important;
}
.filter-tab.active, .tab-btn.active, .settings-tab.active {
    background: #18181B !important;
    color: #FFFFFF !important;
    border-color: #18181B !important;
}

/* Tables across all admin pages */
.admin-content table th {
    background: #FAFAFB !important;
    border-bottom: 1px solid #E4E7EC !important;
    color: #71717A !important;
    font-size: 11px !important;
    font-weight: 600 !important;
}
.admin-content table td {
    border-bottom: 1px solid #F1F3F5 !important;
    color: #52525B !important;
}
.admin-content table tbody tr:hover { background: #FAFAFB !important; }

/* Form inputs, selects & textareas */
.form-input, .form-textarea, .form-select, .search-input, .filter-select {
    border-radius: 8px !important;
    border: 1px solid #E4E7EC !important;
    background: #FFFFFF !important;
    color: #18181B !important;
    box-shadow: none !important;
}
.form-input:focus, .form-textarea:focus, .form-select:focus, .search-input:focus {
    border-color: #18181B !important;
    box-shadow: 0 0 0 3px rgba(24, 24, 27, 0.06) !important;
}

.stat-icon-wrap {
    width: 34px !important; height: 34px !important; border-radius: 8px !important;
    background: #F6F7F9 !important; border: 1px solid #E4E7EC !important;
    color: #18181B !important;
}
.quick-btn {
    border-style: solid !important; border-width: 1px !important;
    border-color: #E4E7EC !important;
    background: #FAFAFB !important; border-radius: 8px !important;
}
.quick-btn:hover {
    background: #FFFFFF !important; border-color: #18181B !important;
    transform: none !important;
}

/* ── UNIFIED BUTTON & FILTER GEOMETRY (LIGHT + DARK) ── */
.admin-content .btn-outline,
.admin-content .btn-secondary,
.admin-content .btn-flat,
.admin-content .filter-search input,
.admin-content .filter-select,
.admin-content .filter-tab {
    border-radius: 8px !important;
}
.admin-content .btn-outline,
.admin-content .btn-secondary {
    padding: 9px 16px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    border: 1px solid #D4D8E1 !important;
    background: #FFFFFF !important;
    color: #18181B !important;
}
.admin-content .btn-outline:hover,
.admin-content .btn-secondary:hover {
    border-color: #18181B !important;
    background: #FAFAFB !important;
}

/* ── ADMIN DARK MODE (Synced with Landing Page localStorage.kap_theme) ── */
html.site-dark body, body.site-dark {
    background: #0E111E !important;
    background-image: none !important;
    color: #F4F4F5 !important;
}
body.site-dark .admin-topbar,
body.site-dark .topbar {
    background: rgba(16, 20, 36, 0.92) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.09) !important;
}
body.site-dark .breadcrumb-current,
body.site-dark .topbar-title,
body.site-dark .page-title,
body.site-dark .section-title,
body.site-dark .stat-value,
body.site-dark .work-title,
body.site-dark .cat-row-name,
body.site-dark .cat-row-count,
body.site-dark .quick-btn-label,
body.site-dark .card-section-title,
body.site-dark .t-title,
body.site-dark .dd-name,
body.site-dark .toggle-label,
body.site-dark .card-title,
body.site-dark .msg-sender { color: #F4F4F5 !important; }
body.site-dark .t-ham-line { background: #F4F4F5 !important; }
body.site-dark .breadcrumb-home,
body.site-dark .breadcrumb-sep,
body.site-dark .page-subtitle,
body.site-dark .stat-label,
body.site-dark .work-desc,
body.site-dark .quick-btn-sub,
body.site-dark .form-hint,
body.site-dark .toggle-sub,
body.site-dark .t-desc,
body.site-dark .topbar-breadcrumb,
body.site-dark .status-badge,
body.site-dark .card-year { color: #94A3B8 !important; }
body.site-dark .breadcrumb-home:hover { color: #FFFFFF !important; }
body.site-dark .topbar-divider,
body.site-dark .filter-divider { background: rgba(255, 255, 255, 0.10) !important; }
body.site-dark .card,
body.site-dark .stat-card,
body.site-dark .section-card,
body.site-dark .form-section,
body.site-dark .filter-bar,
body.site-dark .portfolio-card,
body.site-dark .save-bar,
body.site-dark .settings-card,
body.site-dark .settings-tabs,
body.site-dark .cat-card,
body.site-dark .msg-card,
body.site-dark .plan-card,
body.site-dark .cert-card,
body.site-dark .table-wrap,
body.site-dark .list-table-wrap,
body.site-dark .settings-nav,
body.site-dark .pin-card,
body.site-dark .hero-pin-card,
body.site-dark .empty-state,
body.site-dark .activity-card,
body.site-dark .task-card,
body.site-dark .detail-card,
body.site-dark .progress-box,
body.site-dark .modal-card,
body.site-dark .modal-box,
body.site-dark .avatar-dropdown,
body.site-dark #heroPinModal > div {
    background: #15192B !important;
    border-color: rgba(255, 255, 255, 0.09) !important;
    box-shadow: none !important;
}
body.site-dark .empty-state h3,
body.site-dark .empty-title,
body.site-dark .activity-card h3,
body.site-dark .activity-title,
body.site-dark .task-title,
body.site-dark .overdue-title,
body.site-dark .kanban-col-title,
body.site-dark .cat-card-name,
body.site-dark .cat-card-count,
body.site-dark .cat-card-count strong,
body.site-dark .modal-title,
body.site-dark #heroPinModalTitle { color: #F4F4F5 !important; }
body.site-dark .empty-state p,
body.site-dark .empty-sub,
body.site-dark .task-meta,
body.site-dark .cat-card-meta,
body.site-dark .cat-drag-handle,
body.site-dark .day-label,
body.site-dark .bar-label { color: #94A3B8 !important; }
body.site-dark .cat-card-slug,
body.site-dark .emoji-btn {
    background: #0E111E !important;
    border: 1px solid rgba(255, 255, 255, 0.11) !important;
    color: #CBD5E1 !important;
}
body.site-dark .cat-action-btn {
    border-color: rgba(255, 255, 255, 0.13) !important;
    color: #CBD5E1 !important;
}
body.site-dark .cat-action-btn:hover {
    background: rgba(255, 255, 255, 0.08) !important;
    color: #FFFFFF !important;
}
body.site-dark .overdue-item {
    background: rgba(239, 68, 68, 0.12) !important;
    border-color: rgba(239, 68, 68, 0.28) !important;
    color: #F4F4F5 !important;
}
body.site-dark .toggle-row,
body.site-dark .avatar-upload,
body.site-dark .view-toggle,
body.site-dark .hero-pin-option {
    background: #0E111E !important;
    border-color: rgba(255, 255, 255, 0.10) !important;
    color: #F4F4F5 !important;
}
body.site-dark .hero-pin-option div { color: #E2E8F0 !important; }
body.site-dark .chip,
body.site-dark .page-btn,
body.site-dark .back-btn,
body.site-dark .btn-preview,
body.site-dark .avatar-upload-btn,
body.site-dark .msg-check {
    background: #15192B !important;
    border-color: rgba(255, 255, 255, 0.13) !important;
    color: #CBD5E1 !important;
}
body.site-dark .chip:hover,
body.site-dark .page-btn:hover,
body.site-dark .back-btn:hover,
body.site-dark .btn-preview:hover {
    background: #1E243B !important;
    border-color: rgba(255, 255, 255, 0.25) !important;
    color: #FFFFFF !important;
}
body.site-dark .chip.active,
body.site-dark .page-btn.active {
    background: #FFE566 !important;
    border-color: #FFE566 !important;
    color: #121524 !important;
}
body.site-dark .cat-pill, body.site-dark .card-cat, body.site-dark .cat-tag {
    background: #0E111E !important;
    color: #CBD5E1 !important;
    border-color: rgba(255, 255, 255, 0.11) !important;
}
body.site-dark .filter-tab { color: #94A3B8 !important; }
body.site-dark .filter-tab:hover { background: rgba(255, 255, 255, 0.06) !important; color: #F4F4F5 !important; }
body.site-dark .filter-tab.active, body.site-dark .tab-btn.active, body.site-dark .settings-tab.active {
    background: #FFE566 !important;
    color: #121524 !important;
    border-color: #FFE566 !important;
}
body.site-dark .stat-icon-wrap,
body.site-dark .quick-btn,
body.site-dark .topbar-search-input,
body.site-dark .admin-content input[type="text"],
body.site-dark .admin-content input[type="search"],
body.site-dark .admin-content input[type="email"],
body.site-dark .admin-content input[type="url"],
body.site-dark .admin-content input[type="number"],
body.site-dark .admin-content input[type="password"],
body.site-dark .admin-content input[type="date"],
body.site-dark .admin-content textarea,
body.site-dark .admin-content select,
body.site-dark .modal-card input,
body.site-dark .modal-card textarea,
body.site-dark .modal-card select,
body.site-dark #heroPinSearch {
    background: #0E111E !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #F4F4F5 !important;
}
body.site-dark .admin-content input:focus,
body.site-dark .admin-content textarea:focus,
body.site-dark .admin-content select:focus,
body.site-dark .modal-card input:focus,
body.site-dark .modal-card textarea:focus,
body.site-dark .modal-card select:focus {
    background: #0B0E1A !important;
    border-color: #4A89EB !important;
}
body.site-dark .admin-content input::placeholder,
body.site-dark .admin-content textarea::placeholder,
body.site-dark .topbar-search-input::placeholder { color: #64748B !important; }
body.site-dark .filter-search-icon,
body.site-dark .topbar-search-icon { color: #94A3B8 !important; opacity: 0.75 !important; }
body.site-dark .topbar-search-kbd {
    background: rgba(255, 255, 255, 0.07) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #94A3B8 !important;
}
body.site-dark .admin-content .btn-outline,
body.site-dark .admin-content .btn-secondary,
body.site-dark .admin-content .btn-flat,
body.site-dark .row-btn,
body.site-dark .tab-btn {
    background: #1B2035 !important;
    border-color: rgba(255, 255, 255, 0.14) !important;
    color: #E2E8F0 !important;
}
body.site-dark .admin-content .btn-outline:hover,
body.site-dark .admin-content .btn-secondary:hover,
body.site-dark .admin-content .btn-flat:hover,
body.site-dark .row-btn:hover {
    background: #232942 !important;
    border-color: rgba(255, 255, 255, 0.28) !important;
    color: #FFFFFF !important;
}
body.site-dark .view-btn {
    background: #0E111E !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #94A3B8 !important;
}
body.site-dark .view-btn.active {
    background: rgba(74, 137, 235, 0.22) !important;
    border-color: rgba(116, 185, 255, 0.45) !important;
    color: #FFFFFF !important;
}
body.site-dark .admin-content table th {
    background: #111525 !important;
    border-bottom-color: rgba(255, 255, 255, 0.09) !important;
    color: #94A3B8 !important;
}
body.site-dark .admin-content table td {
    border-bottom-color: rgba(255, 255, 255, 0.06) !important;
    color: #CBD5E1 !important;
}
body.site-dark .admin-content table tbody tr:hover { background: rgba(255, 255, 255, 0.025) !important; }
body.site-dark .form-label { color: #CBD5E1 !important; }
body.site-dark .topbar-icon-btn,
body.site-dark .row-action-btn,
body.site-dark .topbar-menu-btn {
    background: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
    color: #E2E8F0 !important;
}
body.site-dark .topbar-icon-btn:hover { background: rgba(255, 255, 255, 0.10) !important; color: #FFE566 !important; }
body.site-dark .btn-primary,
body.site-dark .btn-save,
body.site-dark .btn-add,
body.site-dark .topbar-add-btn {
    background: #FFE566 !important;
    border-color: #FFE566 !important;
    color: #121524 !important;
}
body.site-dark .btn-primary:hover,
body.site-dark .btn-save:hover,
body.site-dark .btn-add:hover,
body.site-dark .topbar-add-btn:hover { background: #FFF099 !important; border-color: #FFF099 !important; }
body.site-dark .dd-item { color: #CBD5E1 !important; }
body.site-dark .dd-item:hover { background: rgba(255, 255, 255, 0.06) !important; color: #FFFFFF !important; }
body.site-dark .dd-header, body.site-dark .dd-divider { border-color: rgba(255, 255, 255, 0.08) !important; }

/* ── COLLAPSED / MINIMIZED STATE (DESKTOP) ── */
@media (min-width: 901px) {
    .admin-main {
        margin-left: 256px !important;
        transition: margin-left 0.28s cubic-bezier(0.16,1,0.3,1);
    }
    body.sb-collapsed .sidebar { width: 72px; }
    body.sb-collapsed .admin-main { margin-left: 72px !important; }
    body.sb-collapsed .sb-header { padding: 20px 0 18px; justify-content: center; }
    body.sb-collapsed .sb-brand { display: none; }
    body.sb-collapsed .sb-nav { padding: 14px 10px; }
    body.sb-collapsed .sb-section-label { display: none; }
    body.sb-collapsed .sb-item { justify-content: center; padding: 10px 0; gap: 0; }
    body.sb-collapsed .sb-item-label,
    body.sb-collapsed .sb-item-arrow,
    body.sb-collapsed .sb-submenu { display: none !important; }
    body.sb-collapsed .sb-divider { margin: 10px 10px; }
    body.sb-collapsed .sb-footer { padding: 12px 10px; }
    body.sb-collapsed .sb-profile {
        flex-direction: column; padding: 8px 6px; gap: 8px;
        background: transparent; border-color: transparent;
    }
    body.sb-collapsed .sb-profile-info { display: none; }
}

@media (max-width: 900px) {
    .sidebar { transform: translateX(-100%); width: 256px !important; }
    .sidebar.mobile-open { transform: translateX(0); }
    .sb-collapse-btn { display: none; }
}
</style>

<aside class="sidebar" id="sidebar" role="navigation" aria-label="Admin navigation">

    <div class="sb-header">
        <a href="{{ route('landing.index') }}" class="sb-brand" style="flex-direction:row;align-items:center;gap:10px;">
            <img src="{{ asset('images/kap-logo.png') }}" alt="Kap." style="height:28px;width:auto;display:block;flex-shrink:0;">
            <div class="sb-brand-text">
                <span class="sb-brand-sub" style="margin-top:0;color:rgba(244,247,252,0.52);">Studio Admin</span>
            </div>
        </a>
        <button type="button" class="sb-collapse-btn" id="sbCollapseBtn" onclick="toggleSidebarCollapse()" title="Minimize sidebar" aria-label="Minimize sidebar">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="transition:transform 0.25s;" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="3" x2="9" y2="21"/><polyline points="15 9 12 12 15 15"/></svg>
        </button>
    </div>

    <nav class="sb-nav">

        <div class="sb-section-label">Overview</div>

        <a href="{{ route('admin.dashboard') }}"
           title="Dashboard"
           class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span>
            <span class="sb-item-label">Dashboard</span>
        </a>

        <div class="sb-section-label">Content</div>

        {{-- Portfolio dengan submenu --}}
        <div class="sb-item {{ request()->routeIs('admin.portfolio*') ? 'active expanded' : '' }}"
             id="portfolioToggle"
             title="Portfolio"
             onclick="toggleSbMenu('portfolioMenu', this)">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg></span>
            <span class="sb-item-label">Portfolio</span>
            <span class="sb-item-arrow">›</span>
        </div>
        <div class="sb-submenu {{ request()->routeIs('admin.portfolio*') ? 'open' : '' }}"
             id="portfolioMenu">
            <a href="{{ route('admin.portfolio.index') }}"
               class="sb-sub-item {{ request()->routeIs('admin.portfolio.index') ? 'active' : '' }}">
                All Works
            </a>
            <a href="{{ route('admin.portfolio.create') }}"
               class="sb-sub-item {{ request()->routeIs('admin.portfolio.create') ? 'active' : '' }}">
                Add New Work
            </a>
            <a href="{{ route('admin.portfolio.bulk') }}"
               class="sb-sub-item {{ request()->routeIs('admin.portfolio.bulk') ? 'active' : '' }}">
                Bulk Upload
            </a>
        </div>

        {{-- Categories --}}
        <a href="{{ route('admin.categories.index') }}"
           title="Categories"
           class="sb-item {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span>
            <span class="sb-item-label">Categories</span>
        </a>

        {{-- Certificates --}}
        <a href="{{ route('admin.certificates.index') }}"
           title="Certificates"
           class="sb-item {{ request()->routeIs('admin.certificates*') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg></span>
            <span class="sb-item-label">Certificates</span>
        </a>

        {{-- Learning Tracker --}}
        @if(Route::has('admin.learning.index'))
        <a href="{{ route('admin.learning.index') }}"
           title="Learning Tracker"
           class="sb-item {{ request()->routeIs('admin.learning*') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
            <span class="sb-item-label">Learning Tracker</span>
        </a>
        @else
        <a href="{{ url('/admin/learning') }}"
           title="Learning Tracker"
           class="sb-item {{ request()->is('admin/learning*') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
            <span class="sb-item-label">Learning Tracker</span>
        </a>
        @endif

        <div class="sb-divider"></div>

        <div class="sb-section-label">Site</div>

        <a href="{{ route('admin.messages.index') }}"
           title="Messages"
           class="sb-item {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
            <span class="sb-item-label">Messages</span>
        </a>

        <a href="{{ route('admin.settings') }}"
           title="Settings"
           class="sb-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></span>
            <span class="sb-item-label">Settings</span>
        </a>

        <a href="{{ route('landing.index') }}" target="_blank" title="View Public Site" class="sb-item">
            <span class="sb-item-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
            <span class="sb-item-label">View Public Site</span>
        </a>

    </nav>

    <div class="sb-footer">
        <div class="sb-profile">
            <div class="sb-avatar" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="sb-profile-info">
                <div class="sb-profile-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="sb-profile-role">Portfolio Admin</div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="sb-logout-btn" title="Logout" aria-label="Logout"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></button>
            </form>
        </div>
    </div>

</aside>

<div class="sb-overlay" id="sbOverlay" onclick="closeMobileSidebar()"></div>

<script>
(function() {
    if (localStorage.getItem('kap_sb_collapsed') === '1') {
        document.body.classList.add('sb-collapsed');
        const btn = document.getElementById('sbCollapseBtn');
        if (btn) {
            btn.title = 'Expand sidebar';
            btn.setAttribute('aria-label', 'Expand sidebar');
        }
    }
})();

function toggleSidebarCollapse() {
    const collapsed = document.body.classList.toggle('sb-collapsed');
    localStorage.setItem('kap_sb_collapsed', collapsed ? '1' : '0');
    const btn = document.getElementById('sbCollapseBtn');
    if (btn) {
        btn.title = collapsed ? 'Expand sidebar' : 'Minimize sidebar';
        btn.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Minimize sidebar');
    }
}

function toggleSbMenu(menuId, trigger) {
    if (document.body.classList.contains('sb-collapsed')) {
        toggleSidebarCollapse();
        const menu = document.getElementById(menuId);
        if (menu) { menu.classList.add('open'); trigger.classList.add('expanded'); }
        return;
    }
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
<style>
@view-transition { navigation: auto; }
::view-transition-old(root), ::view-transition-new(root) { animation-duration: 0.14s; animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1); }
</style>
<script type="speculationrules">
{"prefetch":[{"where":{"and":[{"href_matches":"/admin/*"},{"not":{"href_matches":"/admin/logout"}},{"not":{"href_matches":"/admin/portfolio/*/download"}}]},"eagerness":"moderate"}]}
</script>