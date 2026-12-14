{{-- resources/views/landing/contact.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ !empty($settings['meta_description']) ? $settings['meta_description'] : 'Get in touch for collaborations and creative projects.' }}">
    <title>Contact — {{ !empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio' ? $settings['meta_title'] : 'Kap.' }}</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    @include('components.landing.seo-meta', ['title' => 'Contact — Kap.'])
    <link rel="apple-touch-icon" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
        }
        html { scroll-behavior: auto !important; }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }
        body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--dark); overflow-x:hidden; cursor:none; }

        .cursor      { position:fixed; width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,#A78BEF,#F0A8C8); pointer-events:none; z-index:9999; transform:translate(-50%,-50%); mix-blend-mode:multiply; }
        .cursor-ring { position:fixed; width:32px; height:32px; border-radius:50%; border:1.5px solid rgba(167,139,239,0.45); pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:left 0.13s ease,top 0.13s ease,width 0.2s,height 0.2s; }

        .bg-blob { position:fixed; border-radius:50%; filter:blur(90px); opacity:0.32; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:420px; height:420px; background:var(--pink);   top:-80px; right:-80px; animation:bd 16s ease-in-out infinite; }
        .bg-blob-2 { width:360px; height:360px; background:var(--purple); bottom:-60px; left:-60px; animation:bd 20s ease-in-out infinite reverse; }
        @keyframes bd { 0%,100%{transform:translate(0,0)} 50%{transform:translate(15px,-15px)} }
        @keyframes fadeUp   { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }

        /* ── LAYOUT ── */
        .contact-page {
            position:relative; z-index:1;
            min-height:100vh;
            display:grid; grid-template-columns:1fr 1fr;
        }

        /* ── LEFT: INFO ── */
        .contact-left {
            padding: 120px 64px 80px;
            display: flex; flex-direction: column; justify-content: space-between;
            border-right: 1px solid rgba(167,139,239,0.08);
            animation: fadeUp 0.55s cubic-bezier(0.16,1,0.3,1) 0.1s both;
        }

        .contact-eyebrow {
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft);
            display: flex; align-items: center; gap: 8px; margin-bottom: 24px;
        }
        .contact-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .contact-title {
            font-family:'Syne',sans-serif;
            font-size: clamp(40px, 4.5vw, 64px);
            font-weight: 800; letter-spacing: -2.5px; line-height: 1.0;
            color: var(--dark); margin-bottom: 20px;
        }
        .contact-title em {
            font-family:'Instrument Serif',serif; font-style:italic;
            background:var(--grad-main); background-size:200%;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradShift 5s ease infinite;
        }
        .contact-sub {
            font-size:15px; color:var(--soft); line-height:1.7;
            max-width:380px; margin-bottom:48px;
        }

        /* Contact info rows */
        .contact-info { display:flex; flex-direction:column; gap:16px; margin-bottom:48px; }
        .contact-info-item {
            display:flex; align-items:center; gap:14px;
            text-decoration:none; color:var(--mid);
            transition:color 0.2s, gap 0.2s;
        }
        .contact-info-item:hover { color:var(--dark); gap:18px; }
        .contact-info-icon {
            width:42px; height:42px; border-radius:12px; flex-shrink:0;
            display:flex; align-items:center; justify-content:center; font-size:18px;
            background:rgba(167,139,239,0.08);
            border:1px solid rgba(167,139,239,0.12);
            transition:background 0.2s, border-color 0.2s;
        }
        .contact-info-item:hover .contact-info-icon { background:rgba(167,139,239,0.15); border-color:rgba(167,139,239,0.3); }
        .contact-info-label { font-size:11px; color:var(--soft); margin-bottom:2px; text-transform:uppercase; letter-spacing:0.5px; }
        .contact-info-value { font-size:14px; font-weight:500; }

        /* Social links */
        .socials { display:flex; gap:10px; }
        .social-btn {
            width:42px; height:42px; border-radius:12px;
            border:1.5px solid rgba(167,139,239,0.15); background:none;
            display:flex; align-items:center; justify-content:center;
            font-size:16px; text-decoration:none; color:var(--mid);
            transition:all 0.2s;
        }
        .social-btn:hover {
            background:rgba(167,139,239,0.1);
            border-color:rgba(167,139,239,0.35);
            color:var(--dark); transform:translateY(-2px);
        }

        /* Left footer */
        .contact-left-footer { font-size:13px; color:var(--soft); margin-top:48px; }

        /* ── RIGHT: FORM ── */
        .contact-right {
            padding: 120px 64px 80px;
            animation: fadeUp 0.55s cubic-bezier(0.16,1,0.3,1) 0.2s both;
        }

        .form-title {
            font-family:'Syne',sans-serif; font-size:20px; font-weight:800;
            letter-spacing:-0.5px; color:var(--dark); margin-bottom:6px;
        }
        .form-sub { font-size:13px; color:var(--soft); margin-bottom:32px; }

        .form-group { margin-bottom:20px; }
        .form-row   { display:grid; grid-template-columns:1fr 1fr; gap:16px; }

        .form-label {
            display:block; font-size:11px; font-weight:600;
            letter-spacing:0.8px; text-transform:uppercase;
            color:var(--mid); margin-bottom:8px;
        }

        .form-input, .form-textarea, .form-select {
            width:100%; font-family:'DM Sans',sans-serif; font-size:14px; color:var(--dark);
            background:rgba(167,139,239,0.04); border:1.5px solid rgba(167,139,239,0.12);
            border-radius:14px; outline:none;
            transition:border-color 0.25s, box-shadow 0.25s, background 0.2s;
        }
        .form-input { height:48px; padding:0 16px; }
        .form-select { height:48px; padding:0 36px 0 16px; appearance:none; -webkit-appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%234A4060' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 16px center; cursor:pointer; }
        .form-textarea { padding:14px 16px; resize:vertical; min-height:130px; line-height:1.6; }
        .form-input::placeholder, .form-textarea::placeholder { color:rgba(138,127,168,0.45); }
        .form-input:focus, .form-textarea:focus, .form-select:focus {
            border-color:rgba(167,139,239,0.5); background:white;
            box-shadow:0 0 0 4px rgba(167,139,239,0.07);
        }
        .form-input.error, .form-textarea.error { border-color:rgba(255,100,120,0.5); }
        .form-error { font-size:12px; color:#E05070; margin-top:5px; }

        /* Budget selector */
        .budget-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; }
        .budget-opt {
            padding:10px; border-radius:12px; text-align:center;
            border:1.5px solid rgba(167,139,239,0.12); background:rgba(167,139,239,0.04);
            cursor:pointer; font-size:12px; font-weight:600; color:var(--soft);
            transition:all 0.2s;
        }
        .budget-opt:hover { border-color:rgba(167,139,239,0.35); color:var(--mid); }
        .budget-opt.selected {
            background:rgba(167,139,239,0.12); border-color:rgba(167,139,239,0.4); color:var(--dark);
        }
        .budget-hidden { display:none; }

        /* Submit */
        .btn-submit {
            width:100%; padding:15px; border-radius:14px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:15px; font-weight:700; color:white;
            background:var(--dark); position:relative; overflow:hidden;
            transition:transform 0.2s, box-shadow 0.2s; margin-top:8px;
        }
        .btn-submit::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s;
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(26,21,40,0.2); }
        .btn-submit:hover::before { opacity:1; }
        .btn-submit-inner { position:relative; z-index:1; display:flex; align-items:center; justify-content:center; gap:8px; }

        /* Success state */
        .form-success {
            display:none; text-align:center; padding:60px 20px;
            animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
        }
        .form-success.show { display:block; }
        .success-icon {
            width:64px; height:64px; border-radius:50%; margin:0 auto 20px;
            background:linear-gradient(135deg,rgba(76,175,114,0.15),rgba(76,175,114,0.05));
            border:2px solid rgba(76,175,114,0.3);
            display:flex; align-items:center; justify-content:center; font-size:26px;
        }
        .success-title { font-family:'Syne',sans-serif; font-size:22px; font-weight:800; color:var(--dark); margin-bottom:10px; }
        .success-sub   { font-size:14px; color:var(--soft); line-height:1.65; }

        /* Alert */
        .form-alert {
            padding:12px 16px; border-radius:12px; font-size:13px;
            margin-bottom:20px; display:none; align-items:center; gap:8px;
        }
        .form-alert.error   { display:flex; background:rgba(255,100,100,0.07); border:1px solid rgba(255,100,100,0.2); color:#D0405A; }
        .form-alert.success { display:flex; background:rgba(76,175,114,0.07); border:1px solid rgba(76,175,114,0.2); color:#2A7A50; }

        /* ── FOOTER ── */
        .contact-footer {
            position:relative; z-index:1;
            padding:28px 64px;
            border-top:1px solid rgba(167,139,239,0.08);
            display:flex; align-items:center; justify-content:space-between;
            grid-column: 1 / -1;
        }
        .footer-logo {
            font-family:'Syne',sans-serif; font-weight:800; font-size:18px;
            letter-spacing:-0.5px; text-decoration:none; color:var(--dark);
            display:flex; align-items:center; gap:4px;
        }
        .footer-logo-grad {
            background:var(--grad-main); background-size:200%;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradShift 5s ease infinite;
        }

        /* ── RESPONSIVE (Mobile & 9:16 Portrait 1080×1920) ── */
        @media (max-width: 900px), (orientation: portrait) and (max-width: 1120px) {
            .contact-page   { grid-template-columns: 1fr; }
            .contact-left   { padding: 108px 32px 48px; border-right: none; border-bottom: 1px solid rgba(46, 103, 200, 0.12); }
            .contact-right  { padding: 48px 32px 64px; }
            .contact-footer { padding: 28px 32px; flex-direction: column; gap: 12px; text-align: center; grid-column: 1; }
        }
        @media (max-width: 600px) {
            .contact-left  { padding: 92px 20px 40px; }
            .contact-right { padding: 36px 20px 56px; }
            .form-row      { grid-template-columns: 1fr; }
            .budget-grid   { grid-template-columns: 1fr 1fr; }
        }
    
        @media (hover: none) or (pointer: coarse) {
            .cursor, .cursor-ring { display: none !important; }
            body { cursor: auto !important; }
        }

    
        /* GPU Compositing layer promotion for silky-smooth 60fps scrolling */
        .bg-blob, .hangar-bg-glow, .fan-bg-glow, .contact-bg-glow, .contact-aurora, .hero-speck, .works-blueprint-grid {
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }

    </style>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.1.18/dist/lenis.css">
    @include('components.landing.studio-theme')
</head>
<body>

    <div class="cursor" id="cur"></div>
    <div class="cursor-ring" id="curRing"></div>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>

    @include('components.landing.navbar')

    <div class="contact-page">

        {{-- ── LEFT ── --}}
        <div class="contact-left">
            <div>
                <h1 class="contact-title">
                    Let's work<br><em>together.</em>
                </h1>
                <p class="contact-sub">
                    Have a project in mind? Send a quick note via the form or reach out directly below.
                </p>

                <div class="contact-info">
                    <a href="mailto:{{ $settings['email'] ?? 'hello@youremail.com' }}" class="contact-info-item">
                        <div class="contact-info-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22,6 12,13 2,6"/></svg></div>
                        <div>
                            <div class="contact-info-label">Email</div>
                            <div class="contact-info-value">{{ $settings['email'] ?? 'hello@youremail.com' }}</div>
                        </div>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '628123456789') }}" target="_blank" class="contact-info-item">
                        <div class="contact-info-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                        <div>
                            <div class="contact-info-label">WhatsApp</div>
                            <div class="contact-info-value">{{ $settings['whatsapp'] ?? '+62 812 3456 789' }}</div>
                        </div>
                    </a>
                    <div class="contact-info-item" style="cursor:default;">
                        <div class="contact-info-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
                        <div>
                            <div class="contact-info-label">Based in</div>
                            <div class="contact-info-value">{{ $settings['location'] ?? 'Indonesia' }}</div>
                        </div>
                    </div>
                </div>

                <div class="socials">
                    <a href="{{ $settings['behance'] ?? '#' }}" target="_blank" class="social-btn" title="Behance" style="font-family:'Syne',sans-serif;font-weight:800;font-size:13px;">Be</a>
                    <a href="{{ $settings['dribbble'] ?? '#' }}" target="_blank" class="social-btn" title="Dribbble" style="font-family:'Syne',sans-serif;font-weight:800;font-size:13px;">Dr</a>
                    <a href="{{ $settings['instagram'] ?? '#' }}" target="_blank" class="social-btn" title="Instagram" style="font-family:'Syne',sans-serif;font-weight:800;font-size:13px;">Ig</a>
                    <a href="{{ $settings['linkedin'] ?? '#' }}" target="_blank" class="social-btn" title="LinkedIn" style="font-family:'Syne',sans-serif;font-weight:800;font-size:13px;">in</a>
                    @if(!empty($settings['github']) && $settings['github'] !== '#')
                    <a href="{{ $settings['github'] }}" target="_blank" class="social-btn" title="GitHub" style="font-family:'Syne',sans-serif;font-weight:800;font-size:13px;">Gh</a>
                    @endif
                </div>
            </div>

            <div class="contact-left-footer">
                &copy; {{ date('Y') }} Kap. Studio · Jakarta, Indonesia
            </div>
        </div>

        {{-- ── RIGHT: FORM ── --}}
        <div class="contact-right">

            {{-- Flash from Laravel --}}
            @if(session('success'))
                <div class="form-alert success">✓ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="form-alert error"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-0.18em;flex-shrink:0;" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> {{ session('error') }}</div>
            @endif

            <div id="formWrap">
                <div class="form-title">Send a message</div>
                <p class="form-sub">I'll get back to you within 24 hours.</p>

                <form method="POST" action="{{ route('landing.contact.send') }}" id="contactForm" novalidate>
                    @csrf
                    {{-- Anti-spam honeypot (hidden from humans) --}}
                    <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
                        <label for="website_url">Website</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Your Name</label>
                            <input type="text" id="name" name="name"
                                class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                                placeholder="Full name"
                                value="{{ old('name') }}" required>
                            @error('name') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                                placeholder="your@email.com"
                                value="{{ old('email') }}" required>
                            @error('email') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="service">Service Needed</label>
                        <select id="service" name="service" class="form-select">
                            <option value="">Select a service…</option>
                            <option value="Graphic Design"  {{ old('service') == 'Graphic Design'  ? 'selected' : '' }}>Graphic Design</option>
                            <option value="Video Editing"   {{ old('service') == 'Video Editing'   ? 'selected' : '' }}>Video Editing</option>
                            <option value="Motion Graphic"  {{ old('service') == 'Motion Graphic'  ? 'selected' : '' }}>Motion Graphic</option>
                            <option value="UI/UX Design"    {{ old('service') == 'UI/UX Design'    ? 'selected' : '' }}>UI/UX Design</option>
                            <option value="Web Development" {{ old('service') == 'Web Development' ? 'selected' : '' }}>Web Development</option>
                            <option value="Other"           {{ old('service') == 'Other'           ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Budget Range</label>
                        <div class="budget-grid" id="budgetGrid">
                            <div class="budget-opt" onclick="selectBudget(this,'< 1jt')">< 1jt</div>
                            <div class="budget-opt" onclick="selectBudget(this,'1–5jt')">1–5jt</div>
                            <div class="budget-opt" onclick="selectBudget(this,'5–15jt')">5–15jt</div>
                            <div class="budget-opt" onclick="selectBudget(this,'15–30jt')">15–30jt</div>
                            <div class="budget-opt" onclick="selectBudget(this,'> 30jt')">> 30jt</div>
                            <div class="budget-opt" onclick="selectBudget(this,'Discuss')">Discuss</div>
                        </div>
                        <input type="hidden" name="budget" id="budgetInput" value="{{ old('budget') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Your Message</label>
                        <textarea id="message" name="message" rows="5"
                            class="form-textarea {{ $errors->has('message') ? 'error' : '' }}"
                            placeholder="Tell me about your project — what you need, timeline, any references…"
                            required>{{ old('message') }}</textarea>
                        @error('message') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span class="btn-submit-inner">
                            <span id="submitLabel">Send Message</span>
                            <span>↗</span>
                        </span>
                    </button>
                </form>
            </div>

            {{-- Success state (shown after JS or redirect) --}}
            @if(session('sent'))
            <div class="form-success show" id="successState">
                <div class="success-icon">✓</div>
                <div class="success-title">Message sent!</div>
                <p class="success-sub">Thanks for reaching out. I'll get back to you within 24 hours.</p>
            </div>
            @else
            <div class="form-success" id="successState">
                <div class="success-icon">✓</div>
                <div class="success-title">Message sent!</div>
                <p class="success-sub">Thanks for reaching out. I'll get back to you within 24 hours.</p>
            </div>
            @endif

        </div>

    </div>

    @include('components.landing.footer')

<script>
    // Cursor
    const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
    let mx=-120,my=-120,rx=-120,ry=-120;
    document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
    (function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
    document.querySelectorAll('a,button,.budget-opt').forEach(el=>{
        el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';});
        el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';});
    });

    // Budget selector
    function selectBudget(el, val) {
        document.querySelectorAll('.budget-opt').forEach(o => o.classList.remove('selected'));
        el.classList.add('selected');
        document.getElementById('budgetInput').value = val;
    }
    // Init from old() value
    const oldBudget = @json(old('budget', ''));
    if (oldBudget) {
        document.querySelectorAll('.budget-opt').forEach(o => {
            if (o.textContent.trim() === oldBudget) o.classList.add('selected');
        });
    }

    // Loading state
    document.getElementById('contactForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        document.getElementById('submitLabel').textContent = 'Sending…';
        btn.disabled = true;
    });
    
    // Lenis Smooth Momentum Scroll
    if (typeof Lenis !== 'undefined') {
        const lenis = new Lenis({
            lerp: 0.088,
            wheelMultiplier: 1.0,
            touchMultiplier: 1.0,
            smoothWheel: true,
            syncTouch: false,
        });
        window.lenis = lenis;
        window.addEventListener('load', () => { if (lenis) lenis.resize(); });
        setTimeout(() => { if (lenis) lenis.resize(); }, 400);
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);
    }

    </script>

</body>
</html>