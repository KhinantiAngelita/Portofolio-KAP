{{-- resources/views/components/landing/studio-theme.blade.php --}}
{{-- Shared KAP Studio Swiss-Editorial Soft Light-Blue Textured Paper Theme for All Subpages --}}
<script>try{if(localStorage.getItem('kap_theme')==='dark'){document.documentElement.classList.add('site-dark');}}catch(e){}</script>
<style>
    :root {
        --blue: #C6DEFF;
        --cobalt: #2E67C8;
        --yellow: #FFE566;
        --jade: #39A975;
        --cream: #EFE6D5;
        --white: #F4F8FE;
        --bg: #EEF4FD;
        --dark: #1C1829;
        --mid: #4A5268;
        --soft: #64708C;
        --accent: #2E67C8;
        --grad-main: linear-gradient(135deg, #2E67C8, #4A89EB);
    }

    /* Clean Hidden Scrollbar across All Subpages (Full-Bleed Editorial Feel!) */
    html, body {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    html::-webkit-scrollbar, body::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }

    body {
        background-color: #EDF3FD !important;
        background-image:
            radial-gradient(rgba(46, 103, 200, 0.065) 1px, transparent 1px),
            linear-gradient(180deg, #F4F8FE 0%, #E8F0FC 55%, #F2F7FE 100%) !important;
        background-size: 20px 20px, 100% 100% !important;
        background-attachment: fixed !important;
        color: #1C1829 !important;
        position: relative;
    }

    /* Fine Matte Studio Paper-Grain Overlay (Matches Landing Page!) */
    body::after {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        opacity: 0.24;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.55'/%3E%3C/svg%3E");
        mix-blend-mode: multiply;
    }

    /* Remove Legacy Floating Purple/Pink Blobs */
    .bg-blob,
    .bg-blob-1,
    .bg-blob-2 {
        display: none !important;
    }

    /* Cobalt Blue Custom Cursor (Starts offscreen until first mousemove — zero top-left dot!) */
    .cursor {
        left: -120px;
        top: -120px;
        background: #2E67C8 !important;
        mix-blend-mode: normal !important;
    }
    .cursor-ring {
        left: -120px;
        top: -120px;
        border-color: rgba(46, 103, 200, 0.45) !important;
        background: rgba(46, 103, 200, 0.04) !important;
    }

    /* Calm Swiss-Editorial Headings & Eyebrows (No Rainbow Gradient Text!) */
    .port-hero-eyebrow,
    .hero-eyebrow,
    .contact-eyebrow {
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace !important;
        color: #64708C !important;
        letter-spacing: 1.4px !important;
    }
    .port-hero-eyebrow::before,
    .port-hero-eyebrow::after,
    .hero-eyebrow::before,
    .contact-eyebrow::before {
        background: rgba(46, 103, 200, 0.42) !important;
    }

    .port-hero-title em,
    .hero-title em,
    .contact-title em,
    .sec-title em {
        background: none !important;
        -webkit-background-clip: border-box !important;
        background-clip: border-box !important;
        -webkit-text-fill-color: #2E67C8 !important;
        color: #2E67C8 !important;
        animation: none !important;
    }

    /* Clean Primary & Secondary Buttons (Ink -> Cobalt, No Rainbow Hover!) */
    .btn-dark,
    .submit-btn,
    .btn-submit,
    .btn-primary {
        background: #1C1829 !important;
        color: #FFFFFF !important;
        border: 1px solid #1C1829 !important;
        box-shadow: 0 10px 24px rgba(28, 24, 41, 0.14) !important;
    }
    .btn-dark::before,
    .submit-btn::before,
    .btn-submit::before {
        display: none !important;
    }
    .btn-dark:hover,
    .submit-btn:hover,
    .btn-submit:hover,
    .btn-primary:hover {
        background: #2E67C8 !important;
        border-color: #2E67C8 !important;
        box-shadow: 0 12px 26px rgba(46, 103, 200, 0.24) !important;
    }

    /* Left-Aligned Swiss Editorial Archive Header */
    .port-hero {
        max-width: 1240px !important;
        margin: 0 auto !important;
        padding: 120px 48px 28px !important;
        text-align: left !important;
    }
    .port-hero-eyebrow::before { display: none !important; }
    .port-hero-sub { margin: 0 !important; max-width: 500px !important; color: #545C73 !important; }
    .filter-wrap {
        max-width: 1240px !important;
        margin: 0 auto !important;
        justify-content: flex-start !important;
        padding: 16px 48px 36px !important;
    }

    /* Contact Form Inputs & Budget Selector Pills */
    .form-input,
    .form-textarea,
    .form-select {
        background-color: rgba(255, 255, 255, 0.9) !important;
        border: 1px solid rgba(28, 24, 41, 0.14) !important;
        color: #1C1829 !important;
    }
    @media (max-width: 700px) {
        .filter-wrap {
            padding: 12px 20px 28px !important;
        }
    }
    .budget-opt {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid rgba(28, 24, 41, 0.12) !important;
        color: #4A5268 !important;
    }
    .budget-opt:hover {
        border-color: #2E67C8 !important;
        color: #1C1829 !important;
    }
    .budget-opt.selected {
        background: #1C1829 !important;
        border-color: #1C1829 !important;
        color: #FFFFFF !important;
    }

    /* About Page Swiss Refinements */
    .skill-card {
        background: rgba(255, 255, 255, 0.86) !important;
        border: 1px solid rgba(28, 24, 41, 0.10) !important;
        box-shadow: 0 8px 22px rgba(28, 24, 41, 0.04) !important;
    }
    .skill-tag {
        background: #EEF4FC !important;
        color: #363D52 !important;
        border: 1px solid rgba(46, 103, 200, 0.14) !important;
    }
    .tl-dot {
        background: #FFFFFF !important;
        border: 1.5px solid #2E67C8 !important;
        color: #2E67C8 !important;
        font-size: 11px !important;
    }
    .about-stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 32px;
        padding-top: 22px;
        border-top: 1px solid rgba(28, 24, 41, 0.12);
        max-width: 420px;
    }
    .about-stat-val {
        font-family: 'Syne', sans-serif;
        font-size: 28px;
        font-weight: 800;
        color: #1C1829;
        letter-spacing: -1px;
        line-height: 1;
    }
    .about-stat-lbl {
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64708C;
        margin-top: 5px;
    }

    .btn-outline,
    .back-link {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid rgba(28, 24, 41, 0.14) !important;
        color: #1C1829 !important;
    }
    .btn-outline:hover,
    .back-link:hover {
        border-color: #2E67C8 !important;
        color: #2E67C8 !important;
        background: #FFFFFF !important;
    }

    /* Portfolio Archive Filters & Masonry Cards */
    .filter-bar {
        background: rgba(255, 255, 255, 0.84) !important;
        border: 1px solid rgba(28, 24, 41, 0.10) !important;
        box-shadow: 0 8px 24px rgba(28, 24, 41, 0.05) !important;
    }
    .filter-btn {
        color: #545C73 !important;
    }
    .filter-btn:hover {
        color: #1C1829 !important;
        background: rgba(46, 103, 200, 0.08) !important;
    }
    .filter-btn .f-count {
        background: rgba(46, 103, 200, 0.10) !important;
        color: #2E67C8 !important;
    }
    .filter-btn.active {
        background: #1C1829 !important;
        color: #FFFFFF !important;
    }
    .filter-btn.active .f-count {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #FFFFFF !important;
    }
    .port-item,
    .related-card,
    .info-card,
    .exp-card,
    .service-card,
    .tool-chip {
        background: rgba(255, 255, 255, 0.90) !important;
        border: 1px solid rgba(28, 24, 41, 0.10) !important;
        box-shadow: 0 10px 26px rgba(28, 24, 41, 0.05) !important;
    }
    .port-item:hover,
    .related-card:hover {
        border-color: rgba(46, 103, 200, 0.35) !important;
        box-shadow: 0 18px 40px rgba(28, 24, 41, 0.10) !important;
    }

    /* Portfolio Detail Accents */
    .hero-slide-count {
        color: #2E67C8 !important;
    }

    /* About Page Cohesive Palette */
    .avatar-bg {
        background: linear-gradient(145deg, #DCE8FA 0%, #EFE6D5 100%) !important;
        border: 1.5px solid rgba(28, 24, 41, 0.12) !important;
    }

    /* Contact Page Cohesive Palette */
    .contact-left {
        border-right-color: rgba(28, 24, 41, 0.08) !important;
    }
    .contact-info-icon,
    .social-btn {
        background: rgba(255, 255, 255, 0.85) !important;
        border: 1px solid rgba(28, 24, 41, 0.12) !important;
        color: #1C1829 !important;
    }
    .contact-info-item:hover .contact-info-icon,
    .social-btn:hover {
        background: #FFE566 !important;
        border-color: #1C1829 !important;
        color: #1C1829 !important;
    }
    .form-input:focus,
    .form-textarea:focus,
    .form-select:focus,
    input:focus,
    textarea:focus,
    select:focus {
        border-color: #2E67C8 !important;
        box-shadow: 0 0 0 3px rgba(46, 103, 200, 0.14) !important;
    }

    /* ── GLOBAL DARK MODE FOR ALL SUBPAGES (/portfolio, /about, /contact, detail) ── */
    body.site-dark {
        background-color: #121524 !important;
        background-image:
            radial-gradient(rgba(116, 185, 255, 0.08) 1px, transparent 1px),
            linear-gradient(180deg, #121524 0%, #161B2E 55%, #121524 100%) !important;
        color: #F4F7FC !important;
    }
    body.site-dark::after {
        opacity: 0.10;
        mix-blend-mode: overlay;
    }
    .cursor, .cursor-ring { left: -120px; top: -120px; }
    body.site-dark .cursor { background: #FFE566 !important; }
    body.site-dark .cursor-ring { border-color: rgba(255, 229, 102, 0.45) !important; }

    body.site-dark .port-hero-title,
    body.site-dark .hero-title,
    body.site-dark .contact-title,
    body.site-dark .form-title,
    body.site-dark .exp-title,
    body.site-dark .skill-card-name,
    body.site-dark .tl-role,
    body.site-dark .about-stat-val,
    body.site-dark h1, body.site-dark h2, body.site-dark h3 {
        color: #F4F7FC !important;
    }
    body.site-dark .port-hero-title em,
    body.site-dark .hero-title em,
    body.site-dark .contact-title em {
        color: #FFE566 !important;
        -webkit-text-fill-color: #FFE566 !important;
    }
    body.site-dark .port-hero-sub,
    body.site-dark .hero-bio,
    body.site-dark .contact-sub,
    body.site-dark .tl-desc,
    body.site-dark .tl-place,
    body.site-dark .form-sub,
    body.site-dark .form-label,
    body.site-dark .about-stat-lbl,
    body.site-dark .contact-info-label,
    body.site-dark .contact-left-footer {
        color: #9BA5BE !important;
    }
    body.site-dark .port-hero-eyebrow,
    body.site-dark .hero-eyebrow,
    body.site-dark .contact-eyebrow,
    body.site-dark .section-eyebrow,
    body.site-dark .tl-period {
        color: #74B9FF !important;
    }
    body.site-dark .filter-bar,
    body.site-dark .skill-card,
    body.site-dark .related-card,
    body.site-dark .info-card,
    body.site-dark .btn-outline,
    body.site-dark .back-link,
    body.site-dark .col-density-group {
        background: rgba(26, 31, 50, 0.88) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #F4F7FC !important;
    }
    body.site-dark .port-item {
        background: #121524 !important;
        border: none !important;
        outline: none !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.40) !important;
    }
    body.site-dark .filter-btn { color: #A6B0C8 !important; }
    body.site-dark .filter-btn .f-count { background: rgba(255, 255, 255, 0.08) !important; color: #A6B0C8 !important; }
    body.site-dark .filter-btn.active { background: #F4F7FC !important; color: #141220 !important; }
    body.site-dark .filter-btn.active .f-count { background: rgba(20, 18, 32, 0.14) !important; color: #141220 !important; }
    body.site-dark .pin-subtag {
        background: rgba(26, 31, 50, 0.88) !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #A6B0C8 !important;
    }
    body.site-dark .pin-subtag:hover {
        border-color: rgba(255, 229, 102, 0.55) !important;
        color: #F4F7FC !important;
    }
    body.site-dark .pin-subtag.active {
        background: #F4F7FC !important;
        border-color: #F4F7FC !important;
        color: #141220 !important;
    }
    body.site-dark .col-density-label { color: #9BA5BE !important; }
    body.site-dark .col-density-btn {
        background: transparent !important;
        color: #A6B0C8 !important;
    }
    body.site-dark .col-density-btn:hover:not(.active) {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #F4F7FC !important;
    }
    body.site-dark .col-density-btn.active {
        background: #F4F7FC !important;
        color: #141220 !important;
    }
    body.site-dark .btn-dark,
    body.site-dark .btn-submit,
    body.site-dark .submit-btn {
        background: #F4F7FC !important;
        color: #141220 !important;
        border-color: #F4F7FC !important;
    }
    body.site-dark .btn-dark:hover,
    body.site-dark .btn-submit:hover,
    body.site-dark .submit-btn:hover {
        background: #FFE566 !important;
        border-color: #FFE566 !important;
        color: #141220 !important;
    }
    body.site-dark .skill-tag,
    body.site-dark .budget-opt,
    body.site-dark .form-input,
    body.site-dark .form-textarea,
    body.site-dark .form-select,
    body.site-dark .contact-info-icon,
    body.site-dark .social-btn {
        background-color: rgba(26, 31, 50, 0.90) !important;
        border-color: rgba(255, 255, 255, 0.14) !important;
        color: #F4F7FC !important;
    }
    body.site-dark .budget-opt.selected {
        background: #F4F7FC !important;
        border-color: #F4F7FC !important;
        color: #141220 !important;
    }
    body.site-dark .contact-info-value { color: #F4F7FC !important; }
    body.site-dark .contact-left,
    body.site-dark .about-stats-row { border-color: rgba(255, 255, 255, 0.10) !important; }
    body.site-dark .tl-dot {
        background: #1A1F32 !important;
        border-color: #FFE566 !important;
        color: #FFE566 !important;
    }
    /* Dark Studio ID Badge on /about */
    body.site-dark .id-badge-card {
        background: #1B2033 !important;
        border-color: rgba(255, 255, 255, 0.24) !important;
        box-shadow: 0 24px 54px rgba(0, 0, 0, 0.50), 6px 8px 0 #0B0E18 !important;
    }
    body.site-dark .id-punch-slot { background: #121524 !important; border-color: rgba(255, 255, 255, 0.25) !important; }
    body.site-dark .id-holder-name,
    body.site-dark .id-meta-v { color: #F4F7FC !important; }
    body.site-dark .id-holder-role,
    body.site-dark .id-meta-k,
    body.site-dark .id-barcode-txt { color: #9BA5BE !important; }
    body.site-dark .id-meta-grid { border-color: rgba(255, 255, 255, 0.12) !important; }
    body.site-dark .id-barcode-svg { fill: #F4F7FC !important; }
    /* Dark Mode for /portfolio/{id} Detail Page */
    body.site-dark .artwork-stage,
    body.site-dark .content-card,
    body.site-dark .project-nav-card,
    body.site-dark .hero-year,
    body.site-dark .btn-ghost {
        background: rgba(24, 29, 48, 0.90) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #F4F7FC !important;
    }
    body.site-dark .btn-ghost:hover,
    body.site-dark .project-nav-card:hover {
        border-color: rgba(255, 229, 102, 0.48) !important;
        background: rgba(32, 39, 64, 0.95) !important;
    }
    body.site-dark .info-row { border-bottom-color: rgba(255, 255, 255, 0.08) !important; }
    body.site-dark .info-label,
    body.site-dark .nav-direction,
    body.site-dark .nav-cat,
    body.site-dark .project-nav-title { color: #9BA5BE !important; }
    body.site-dark .info-value,
    body.site-dark .nav-title { color: #F4F7FC !important; }
    body.site-dark .section-text { color: #C5CEE0 !important; }
    body.site-dark .section-label,
    body.site-dark .info-card-title { color: #74B9FF !important; }
    body.site-dark .tool-badge {
        background: rgba(255, 255, 255, 0.07) !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
        color: #D6DEEE !important;
    }
    body.site-dark .nav-thumb { background: rgba(255, 255, 255, 0.06) !important; }
</style>
