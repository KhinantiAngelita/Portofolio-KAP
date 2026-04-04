{{-- resources/views/landing/about.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — Creative Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
        }
        html { scroll-behavior: smooth; }
        body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--dark); overflow-x:hidden; cursor:none; }

        .cursor      { position:fixed; width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,#A78BEF,#F0A8C8); pointer-events:none; z-index:9999; transform:translate(-50%,-50%); mix-blend-mode:multiply; }
        .cursor-ring { position:fixed; width:32px; height:32px; border-radius:50%; border:1.5px solid rgba(167,139,239,0.45); pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:left 0.13s ease,top 0.13s ease,width 0.2s,height 0.2s; }

        .bg-blob { position:fixed; border-radius:50%; filter:blur(90px); opacity:0.3; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:450px; height:450px; background:var(--blue);   top:-100px; left:-100px; animation:bd 18s ease-in-out infinite; }
        .bg-blob-2 { width:350px; height:350px; background:var(--orange); bottom:-60px; right:-60px; animation:bd 14s ease-in-out infinite reverse; }
        @keyframes bd { 0%,100%{transform:translate(0,0)} 50%{transform:translate(20px,-20px)} }

        @keyframes fadeUp   { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }

        /* ── HERO ── */
        .about-hero {
            position: relative; z-index: 1;
            min-height: 90vh;
            display: grid; grid-template-columns: 1fr 1fr;
            align-items: center; gap: 60px;
            padding: 120px 80px 80px;
        }

        .hero-left { animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.1s both; }

        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft); margin-bottom: 24px;
        }
        .hero-eyebrow::before { content:''; width:28px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .hero-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(42px, 5vw, 68px);
            font-weight: 800; letter-spacing: -2.5px; line-height: 1.0;
            color: var(--dark); margin-bottom: 24px;
        }
        .hero-title em {
            font-family: 'Instrument Serif', serif; font-style: italic;
            background: var(--grad-main); background-size: 200%;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
            animation: gradShift 5s ease infinite;
        }

        .hero-bio {
            font-size: 15px; color: var(--mid); line-height: 1.75;
            max-width: 440px; margin-bottom: 36px;
        }

        .hero-ctas { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-dark {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 13px 28px; border-radius: 100px; border: none;
            cursor: pointer; font-family: 'Syne', sans-serif;
            font-size: 13px; font-weight: 700; color: white;
            background: var(--dark); text-decoration: none;
            position: relative; overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-dark::before {
            content:''; position:absolute; inset:0;
            background:var(--grad-main); background-size:200%; opacity:0; transition:opacity 0.3s;
        }
        .btn-dark:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(26,21,40,0.22); }
        .btn-dark:hover::before { opacity:1; }
        .btn-dark span { position:relative; z-index:1; }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 13px 28px; border-radius: 100px;
            border: 1.5px solid rgba(167,139,239,0.25); background: white;
            cursor: pointer; font-family: 'DM Sans', sans-serif;
            font-size: 13px; font-weight: 500; color: var(--mid); text-decoration: none;
            transition: all 0.2s;
        }
        .btn-outline:hover { border-color:rgba(167,139,239,0.5); color:var(--dark); }

        /* Right — avatar card */
        .hero-right {
            display: flex; justify-content: center;
            animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.2s both;
        }
        .avatar-card {
            position: relative; width: 340px;
        }
        .avatar-bg {
            width: 300px; height: 360px; border-radius: 28px;
            background: linear-gradient(145deg, var(--purple), var(--pink));
            margin: 0 auto;
            position: relative; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
            font-size: 120px;
        }
        .avatar-bg::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, transparent 40%, rgba(26,21,40,0.2));
        }
        /* Floating stat chips */
        .stat-chip {
            position: absolute;
            background: rgba(255,255,255,0.92); backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 14px; padding: 10px 16px;
            box-shadow: 0 8px 24px rgba(26,21,40,0.1);
            animation: chipFloat 5s ease-in-out infinite;
        }
        .stat-chip-val  { font-family:'Syne',sans-serif; font-size:18px; font-weight:800; color:var(--dark); }
        .stat-chip-label{ font-size:11px; color:var(--soft); margin-top:1px; }
        .chip-1 { bottom: 30px; left: -20px; animation-delay: 0s; }
        .chip-2 { top: 40px;    right: -20px; animation-delay: -2s; }
        .chip-3 { bottom: 100px; right: -30px; animation-delay: -4s; }
        @keyframes chipFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }

        /* ── SKILLS SECTION ── */
        .skills-section {
            position: relative; z-index: 1;
            padding: 0 80px 80px;
            animation: fadeUp 0.6s cubic-bezier(0.16,1,0.3,1) 0.3s both;
        }
        .section-eyebrow {
            font-size: 11px; font-weight: 600; letter-spacing: 2px;
            text-transform: uppercase; color: var(--soft);
            display: flex; align-items: center; gap: 8px; margin-bottom: 28px;
        }
        .section-eyebrow::before { content:''; width:20px; height:1px; background:linear-gradient(90deg,#A78BEF,transparent); }

        .skills-grid {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px;
        }
        .skill-card {
            background: white; border-radius: 18px;
            border: 1px solid rgba(167,139,239,0.1);
            padding: 22px 20px;
            transition: transform 0.25s, box-shadow 0.25s;
        }
        .skill-card:hover { transform:translateY(-4px); box-shadow:0 12px 32px rgba(167,139,239,0.12); }
        .skill-card-icon {
            width: 44px; height: 44px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 14px;
        }
        .skill-card-name {
            font-family:'Syne',sans-serif; font-size:13px; font-weight:800;
            color:var(--dark); margin-bottom:10px;
        }
        .skill-tags { display: flex; flex-wrap: wrap; gap: 5px; }
        .skill-tag {
            font-size: 10px; font-weight: 600; padding: 3px 9px;
            border-radius: 7px; background: var(--bg,#F7F5FC); color: var(--soft);
        }

        /* ── EXPERIENCE / TIMELINE ── */
        .exp-section {
            position: relative; z-index: 1;
            padding: 0 80px 80px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 60px;
        }
        .exp-title {
            font-family:'Syne',sans-serif; font-size:26px; font-weight:800;
            letter-spacing:-1px; color:var(--dark); margin-bottom:28px;
        }
        .timeline { display: flex; flex-direction: column; gap: 0; }
        .tl-item {
            display: flex; gap: 20px; padding-bottom: 28px;
            position: relative;
        }
        .tl-item:not(:last-child)::before {
            content:''; position:absolute; left:15px; top:32px;
            width:1px; bottom:0;
            background:linear-gradient(to bottom, rgba(167,139,239,0.3), transparent);
        }
        .tl-dot {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            background: linear-gradient(135deg, #A78BEF, #F0A8C8);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; color: white; margin-top: 2px;
        }
        .tl-content {}
        .tl-period { font-size: 11px; font-weight: 600; color: var(--soft); letter-spacing: 0.5px; margin-bottom: 4px; }
        .tl-role { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; color:var(--dark); margin-bottom:4px; }
        .tl-place { font-size:13px; color:var(--mid); margin-bottom:6px; }
        .tl-desc  { font-size:12.5px; color:var(--soft); line-height:1.6; }

        /* ── CTA STRIP ── */
        .cta-strip {
            position: relative; z-index: 1;
            margin: 0 48px 80px;
            border-radius: 28px; padding: 56px 64px;
            background: var(--dark);
            display: flex; align-items: center; justify-content: space-between; gap: 40px;
            overflow: hidden;
        }
        .cta-strip::before {
            content:''; position:absolute; inset:0;
            background: radial-gradient(ellipse at 30% 50%, rgba(167,139,239,0.25) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 50%, rgba(240,168,200,0.15) 0%, transparent 50%);
            pointer-events: none;
        }
        .cta-strip-text { position: relative; z-index: 1; }
        .cta-strip-title {
            font-family:'Syne',sans-serif; font-size:clamp(24px,3vw,36px);
            font-weight:800; letter-spacing:-1px; color:white; margin-bottom:8px;
        }
        .cta-strip-sub { font-size:15px; color:rgba(255,255,255,0.5); }
        .cta-strip-actions { display:flex; gap:12px; flex-shrink:0; position:relative; z-index:1; }
        .btn-light {
            display:inline-flex; align-items:center; gap:7px;
            padding:13px 28px; border-radius:100px; border:none; cursor:pointer;
            font-family:'Syne',sans-serif; font-size:13px; font-weight:700;
            color:var(--dark); background:white; text-decoration:none;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .btn-light:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,0,0,0.2); }
        .btn-ghost-white {
            display:inline-flex; align-items:center; gap:7px;
            padding:13px 28px; border-radius:100px;
            border:1.5px solid rgba(255,255,255,0.2); color:rgba(255,255,255,0.75);
            background:none; cursor:pointer;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500;
            text-decoration:none; transition:all 0.2s;
        }
        .btn-ghost-white:hover { border-color:rgba(255,255,255,0.5); color:white; }

        /* ── FOOTER ── */
        .about-footer {
            position: relative; z-index: 1;
            padding: 32px 80px;
            border-top: 1px solid rgba(167,139,239,0.1);
            display: flex; align-items: center; justify-content: space-between;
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

        /* ── RESPONSIVE ── */
        @media (max-width:1000px) {
            .about-hero   { grid-template-columns:1fr; padding:100px 40px 60px; text-align:center; }
            .hero-bio     { max-width:100%; }
            .hero-ctas    { justify-content:center; }
            .hero-right   { display:none; }
            .skills-grid  { grid-template-columns:repeat(2,1fr); }
            .exp-section  { grid-template-columns:1fr; gap:40px; }
            .skills-section, .exp-section { padding-left:40px; padding-right:40px; }
            .cta-strip    { margin:0 24px 60px; flex-direction:column; text-align:center; padding:40px; }
            .cta-strip-actions { flex-wrap:wrap; justify-content:center; }
        }
        @media (max-width:600px) {
            .skills-grid { grid-template-columns:1fr 1fr; }
            .about-hero  { padding:90px 24px 48px; }
        }
    </style>
</head>
<body>

    <div class="cursor" id="cur"></div>
    <div class="cursor-ring" id="curRing"></div>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>

    @include('components.landing.navbar')

    {{-- ── HERO ── --}}
    <section class="about-hero">
        <div class="hero-left">
            <div class="hero-eyebrow">About Me</div>
            <h1 class="hero-title">
                Designer,<br>creator,<br><em>problem solver.</em>
            </h1>
            <p class="hero-bio">
                I'm a multi-disciplinary creative based in Indonesia, specializing in visual storytelling across graphic design, motion graphics, video editing, UI/UX, and web development. I believe great design is the intersection of beauty and function.
            </p>
            <div class="hero-ctas">
                <a href="{{ route('landing.contact') }}" class="btn-dark">
                    <span>Let's collaborate ↗</span>
                </a>
                <a href="#" class="btn-outline" download>
                    Download CV
                </a>
            </div>
        </div>

        <div class="hero-right">
            <div class="avatar-card">
                <div class="avatar-bg">✦</div>
                <div class="stat-chip chip-1">
                    <div class="stat-chip-val">3+</div>
                    <div class="stat-chip-label">Years experience</div>
                </div>
                <div class="stat-chip chip-2">
                    <div class="stat-chip-val">{{ $totalWorks ?? '20+' }}</div>
                    <div class="stat-chip-label">Projects done</div>
                </div>
                <div class="stat-chip chip-3">
                    <div class="stat-chip-val">5</div>
                    <div class="stat-chip-label">Disciplines</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── SKILLS ── --}}
    <section class="skills-section">
        <div class="section-eyebrow">What I Do</div>
        <div class="skills-grid">
            <div class="skill-card">
                <div class="skill-card-icon" style="background:rgba(198,222,255,0.4)">🎨</div>
                <div class="skill-card-name">Graphic Design</div>
                <div class="skill-tags">
                    <span class="skill-tag">Branding</span>
                    <span class="skill-tag">Print</span>
                    <span class="skill-tag">Social</span>
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">Illustrator</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-icon" style="background:rgba(255,214,236,0.4)">🎬</div>
                <div class="skill-card-name">Video Editing</div>
                <div class="skill-tags">
                    <span class="skill-tag">Premiere Pro</span>
                    <span class="skill-tag">Color Grade</span>
                    <span class="skill-tag">SFX</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-icon" style="background:rgba(221,208,255,0.4)">✨</div>
                <div class="skill-card-name">Motion Graphic</div>
                <div class="skill-tags">
                    <span class="skill-tag">After Effects</span>
                    <span class="skill-tag">Cinema 4D</span>
                    <span class="skill-tag">Lottie</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-icon" style="background:rgba(255,227,200,0.4)">🖥</div>
                <div class="skill-card-name">UI/UX Design</div>
                <div class="skill-tags">
                    <span class="skill-tag">Figma</span>
                    <span class="skill-tag">Prototyping</span>
                    <span class="skill-tag">Design System</span>
                </div>
            </div>
            <div class="skill-card">
                <div class="skill-card-icon" style="background:rgba(200,245,220,0.4)">💻</div>
                <div class="skill-card-name">Web Dev</div>
                <div class="skill-tags">
                    <span class="skill-tag">HTML/CSS</span>
                    <span class="skill-tag">Laravel</span>
                    <span class="skill-tag">JavaScript</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ── EXPERIENCE ── --}}
    <section class="exp-section">
        <div>
            <div class="exp-title">Experience</div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot">✦</div>
                    <div class="tl-content">
                        <div class="tl-period">2023 — Present</div>
                        <div class="tl-role">Freelance Creative Designer</div>
                        <div class="tl-place">Self-employed</div>
                        <div class="tl-desc">End-to-end creative work for local and international clients across branding, motion, and web.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">◈</div>
                    <div class="tl-content">
                        <div class="tl-period">2022 — 2023</div>
                        <div class="tl-role">Junior Graphic Designer</div>
                        <div class="tl-place">Creative Agency</div>
                        <div class="tl-desc">Produced brand identities, social media kits, and marketing materials for various clients.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">◉</div>
                    <div class="tl-content">
                        <div class="tl-period">2021 — 2022</div>
                        <div class="tl-role">Motion Graphic Intern</div>
                        <div class="tl-place">Production House</div>
                        <div class="tl-desc">Assisted in creating animated explainer videos and broadcast graphics.</div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="exp-title">Education</div>
            <div class="timeline">
                <div class="tl-item">
                    <div class="tl-dot">🎓</div>
                    <div class="tl-content">
                        <div class="tl-period">2019 — 2023</div>
                        <div class="tl-role">Visual Communication Design</div>
                        <div class="tl-place">University Name</div>
                        <div class="tl-desc">Bachelor's degree focusing on design theory, typography, and digital media.</div>
                    </div>
                </div>
                <div class="tl-item">
                    <div class="tl-dot">📜</div>
                    <div class="tl-content">
                        <div class="tl-period">2022</div>
                        <div class="tl-role">UI/UX Design Certificate</div>
                        <div class="tl-place">Google / Coursera</div>
                        <div class="tl-desc">Completed professional certificate covering user research, wireframing, and prototyping.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── CTA ── --}}
    <div class="cta-strip">
        <div class="cta-strip-text">
            <div class="cta-strip-title">Let's build something great together.</div>
            <div class="cta-strip-sub">Open for freelance projects and full-time opportunities.</div>
        </div>
        <div class="cta-strip-actions">
            <a href="{{ route('landing.contact') }}" class="btn-light">Get in touch ↗</a>
            <a href="{{ route('landing.portfolio') }}" class="btn-ghost-white">View my work</a>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="about-footer">
        <a href="{{ route('landing.index') }}" class="footer-logo">
            <span class="footer-logo-grad">crea</span>tive
        </a>
        <span style="font-size:13px;color:var(--soft);">&copy; {{ date('Y') }} · All rights reserved</span>
        <a href="{{ route('admin.login') }}" style="font-size:12px;color:rgba(138,127,168,0.4);text-decoration:none;">Admin</a>
    </footer>

    <script>
    const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
    let mx=0,my=0,rx=0,ry=0;
    document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
    (function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
    document.querySelectorAll('a,button').forEach(el=>{
        el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';});
        el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';});
    });
    </script>
</body>
</html>