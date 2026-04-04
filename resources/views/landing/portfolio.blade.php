{{-- resources/views/landing/portfolio.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore my creative work — Graphic Design, Motion, Video, UI/UX & Web Development.">
    <title>Portfolio — Creative Works</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Instrument+Serif:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --blue:#C6DEFF; --purple:#DDD0FF; --pink:#FFD6EC; --orange:#FFE3C8;
            --white:#FEFCFF; --dark:#1A1528; --mid:#4A4060; --soft:#8A7FA8;
            --bg:#F7F5FC;
            --grad-main:linear-gradient(135deg,#9B7FE8,#EE9BC3,#FFA870);
        }
        html { scroll-behavior:smooth; }
        body { font-family:'DM Sans',sans-serif; background:var(--white); color:var(--dark); overflow-x:hidden; cursor:none; }

        .cursor      { position:fixed; width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,#A78BEF,#F0A8C8); pointer-events:none; z-index:9999; transform:translate(-50%,-50%); mix-blend-mode:multiply; }
        .cursor-ring { position:fixed; width:32px; height:32px; border-radius:50%; border:1.5px solid rgba(167,139,239,0.45); pointer-events:none; z-index:9998; transform:translate(-50%,-50%); transition:left 0.13s ease,top 0.13s ease,width 0.2s,height 0.2s; }

        .bg-blob { position:fixed; border-radius:50%; filter:blur(90px); opacity:0.32; pointer-events:none; z-index:0; }
        .bg-blob-1 { width:500px; height:500px; background:var(--purple); top:-150px; right:-100px; animation:bd 16s ease-in-out infinite; }
        .bg-blob-2 { width:380px; height:380px; background:var(--pink);   bottom:-80px; left:-80px; animation:bd 20s ease-in-out infinite reverse; }
        @keyframes bd       { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(20px,-15px) scale(1.05)} }
        @keyframes gradShift{ 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes itemIn   { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }

        /* ── PAGE HERO ── */
        .port-hero { position:relative; z-index:1; padding:100px 48px 60px; text-align:center; }
        .port-hero-eyebrow {
            display:inline-flex; align-items:center; gap:8px;
            font-size:11px; font-weight:600; letter-spacing:2px;
            text-transform:uppercase; color:var(--soft); margin-bottom:20px;
        }
        .port-hero-eyebrow::before,
        .port-hero-eyebrow::after { content:''; width:28px; height:1px; background:linear-gradient(90deg,transparent,#A78BEF,transparent); }
        .port-hero-title {
            font-family:'Syne',sans-serif; font-size:clamp(44px,7vw,80px);
            font-weight:800; letter-spacing:-3px; line-height:1; color:var(--dark); margin-bottom:16px;
        }
        .port-hero-title em {
            font-family:'Instrument Serif',serif; font-style:italic;
            background:var(--grad-main); background-size:200%;
            -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
            animation:gradShift 5s ease infinite;
        }
        .port-hero-sub { font-size:16px; color:var(--soft); max-width:460px; margin:0 auto; line-height:1.65; }

        /* ── FILTER TABS ── */
        .filter-wrap { position:relative; z-index:1; display:flex; justify-content:center; padding:36px 48px 48px; }
        .filter-bar {
            display:inline-flex; gap:6px; flex-wrap:wrap; justify-content:center;
            background:rgba(255,255,255,0.75); backdrop-filter:blur(16px);
            border:1px solid rgba(167,139,239,0.15); border-radius:100px; padding:6px;
        }
        .filter-btn {
            display:flex; align-items:center; gap:7px; padding:9px 20px; border-radius:100px;
            font-family:'DM Sans',sans-serif; font-size:13px; font-weight:500;
            color:var(--soft); background:none; border:none; cursor:pointer; transition:all 0.25s;
        }
        .filter-btn .f-count {
            font-size:10px; font-weight:700; padding:2px 7px; border-radius:100px;
            background:rgba(167,139,239,0.12); color:var(--soft); transition:all 0.25s;
        }
        .filter-btn:hover { color:var(--dark); background:rgba(167,139,239,0.07); }
        .filter-btn.active { background:var(--dark); color:white; }
        .filter-btn.active .f-count { background:rgba(255,255,255,0.2); color:white; }

        /* ── GRID ── */
        .port-grid-wrap { position:relative; z-index:1; padding:0 48px 80px; }
        .port-grid { columns:3; column-gap:20px; }

        .port-item {
            break-inside:avoid; margin-bottom:20px; border-radius:20px; overflow:hidden;
            background:white; border:1px solid rgba(167,139,239,0.1); cursor:pointer;
            display:block; text-decoration:none;
            transition:transform 0.3s cubic-bezier(0.16,1,0.3,1), box-shadow 0.3s;
            animation:itemIn 0.6s cubic-bezier(0.16,1,0.3,1) both;
        }
        .port-item:hover { transform:translateY(-6px) scale(1.01); box-shadow:0 20px 48px rgba(167,139,239,0.15); }
        .port-item:nth-child(1)  { animation-delay:0.05s; }
        .port-item:nth-child(2)  { animation-delay:0.10s; }
        .port-item:nth-child(3)  { animation-delay:0.15s; }
        .port-item:nth-child(4)  { animation-delay:0.20s; }
        .port-item:nth-child(5)  { animation-delay:0.25s; }
        .port-item:nth-child(6)  { animation-delay:0.30s; }
        .port-item:nth-child(n+7){ animation-delay:0.35s; }

        .port-item-thumb { width:100%; position:relative; overflow:hidden; display:flex; align-items:center; justify-content:center; }
        .port-item:nth-child(3n+1) .port-item-thumb { height:220px; }
        .port-item:nth-child(3n+2) .port-item-thumb { height:280px; }
        .port-item:nth-child(3n+3) .port-item-thumb { height:200px; }

        .port-item-thumb img { width:100%; height:100%; object-fit:cover; transition:transform 0.5s cubic-bezier(0.16,1,0.3,1); }
        .port-item:hover .port-item-thumb img { transform:scale(1.06); }
        .port-thumb-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:52px; }

        .port-item-overlay {
            position:absolute; inset:0; opacity:0; transition:opacity 0.3s;
            background:linear-gradient(to top,rgba(26,21,40,0.75) 0%,transparent 60%);
            display:flex; align-items:flex-end; padding:20px;
        }
        .port-item:hover .port-item-overlay { opacity:1; }
        .overlay-view-btn {
            display:inline-flex; align-items:center; gap:6px; padding:8px 18px; border-radius:100px;
            background:rgba(255,255,255,0.15); backdrop-filter:blur(8px);
            border:1px solid rgba(255,255,255,0.25); color:white;
            font-size:12px; font-weight:600; font-family:'Syne',sans-serif;
        }
        .port-featured-badge {
            position:absolute; top:14px; left:14px;
            background:rgba(255,220,80,0.92); padding:4px 12px; border-radius:100px;
            font-size:10px; font-weight:700; color:#8A6000;
            display:flex; align-items:center; gap:4px;
        }

        .port-item-body   { padding:18px 20px 14px; }
        .port-item-cat    { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:600; padding:4px 11px; border-radius:100px; margin-bottom:8px; }
        .port-item-title  { font-family:'Syne',sans-serif; font-size:15px; font-weight:800; letter-spacing:-0.3px; color:var(--dark); margin-bottom:6px; }
        .port-item-desc   { font-size:12.5px; color:var(--soft); line-height:1.55; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
        .port-item-footer { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; border-top:1px solid rgba(167,139,239,0.08); }
        .port-item-year   { font-size:12px; color:var(--soft); }
        .port-item-tools  { display:flex; gap:5px; }
        .tool-pill        { font-size:10px; font-weight:600; padding:3px 9px; border-radius:6px; background:rgba(167,139,239,0.08); color:var(--soft); }

        /* Category colours */
        .cat-graphic { background:rgba(198,222,255,0.5); color:#3A7ACC; }
        .cat-motion  { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .cat-video   { background:rgba(255,214,236,0.5); color:#CC5A8C; }
        .cat-uiux    { background:rgba(255,227,200,0.5); color:#CC7A3A; }
        .cat-webdev  { background:rgba(200,245,220,0.5); color:#3A8C5A; }
        .cat-default { background:rgba(221,208,255,0.5); color:#7A5ACC; }
        .thumb-graphic { background:rgba(198,222,255,0.3); }
        .thumb-motion  { background:rgba(221,208,255,0.3); }
        .thumb-video   { background:rgba(255,214,236,0.3); }
        .thumb-uiux    { background:rgba(255,227,200,0.3); }
        .thumb-webdev  { background:rgba(200,245,220,0.3); }
        .thumb-default { background:rgba(221,208,255,0.3); }

        /* ── EMPTY ── */
        .empty-state { text-align:center; padding:80px 20px; }
        .empty-icon  { font-size:56px; margin-bottom:16px; opacity:0.5; }
        .empty-title { font-family:'Syne',sans-serif; font-size:22px; font-weight:800; color:var(--dark); margin-bottom:8px; }
        .empty-sub   { font-size:14px; color:var(--soft); }
        .filter-empty { display:none; text-align:center; padding:60px 20px; }
        .filter-empty.show { display:block; }

        /* ── FOOTER ── */
        .port-footer { position:relative; z-index:1; padding:36px 48px; border-top:1px solid rgba(167,139,239,0.1); display:flex; align-items:center; justify-content:space-between; }
        .footer-logo { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; letter-spacing:-0.5px; color:var(--dark); text-decoration:none; display:flex; align-items:center; gap:4px; }
        .footer-logo-grad { background:var(--grad-main); background-size:200%; -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; animation:gradShift 5s ease infinite; }

        /* ── RESPONSIVE ── */
        @media (max-width:1100px) { .port-grid { columns:2; } }
        @media (max-width:700px)  {
            .port-grid { columns:1; }
            .port-hero, .port-grid-wrap, .filter-wrap { padding-left:24px; padding-right:24px; }
            .filter-bar { border-radius:20px; }
            .port-footer { padding:28px 24px; flex-direction:column; gap:12px; text-align:center; }
        }
    </style>
</head>
<body>

<div class="cursor" id="cur"></div>
<div class="cursor-ring" id="curRing"></div>
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>

{{-- ⚠ Navbar harus di LUAR tag <style> — letakkan setelah </style> sebelum <body> content --}}
@include('components.landing.navbar')

<section class="port-hero">
    <div class="port-hero-eyebrow"><span></span>All Works<span></span></div>
    <h1 class="port-hero-title">Everything I've<br><em>created</em></h1>
    <p class="port-hero-sub">A curated collection of work spanning graphic design, motion, video, UI/UX, and web development.</p>
</section>

<div class="filter-wrap">
    <div class="filter-bar">
        <button class="filter-btn active" data-filter="all" onclick="filterWorks(this,'all')">
            All <span class="f-count">{{ $portfolios->count() }}</span>
        </button>
        @foreach($categories as $cat)
        <button class="filter-btn" data-filter="{{ $cat->slug }}" onclick="filterWorks(this,'{{ $cat->slug }}')">
            {{ $cat->icon }} {{ $cat->name }}
            <span class="f-count">{{ $portfolios->where('category_id',$cat->id)->count() }}</span>
        </button>
        @endforeach
    </div>
</div>

<div class="port-grid-wrap">
    @if($portfolios->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">🖼</div>
            <div class="empty-title">No works yet</div>
            <p class="empty-sub">Check back soon — new work is on the way.</p>
        </div>
    @else
        <div class="port-grid" id="portGrid">
            @foreach($portfolios as $work)
            @php
                $catSlug = $work->category->slug ?? 'default';
                $slugMap = ['graphic-design'=>'graphic','video-editing'=>'video','motion-graphic'=>'motion','ui-ux'=>'uiux','web-dev'=>'webdev'];
                $css     = $slugMap[$catSlug] ?? 'default';
            @endphp
            <a class="port-item"
               href="{{ route('landing.portfolio.show', $work->id) }}"
               data-cat="{{ $catSlug }}">

                <div class="port-item-thumb thumb-{{ $css }}">
                    @if($work->thumbnail_url)
                        <img src="{{ Storage::url($work->thumbnail_url) }}" alt="{{ $work->title }}" loading="lazy">
                    @else
                        <div class="port-thumb-placeholder">{{ $work->category->icon ?? '✦' }}</div>
                    @endif
                    <div class="port-item-overlay">
                        <span class="overlay-view-btn">View Project ↗</span>
                    </div>
                    @if($work->is_featured)
                        <div class="port-featured-badge">★ Featured</div>
                    @endif
                </div>

                <div class="port-item-body">
                    <span class="port-item-cat cat-{{ $css }}">
                        {{ $work->category->icon ?? '' }} {{ $work->category->name ?? 'Uncategorized' }}
                    </span>
                    <div class="port-item-title">{{ $work->title }}</div>
                    <div class="port-item-desc">{{ $work->description }}</div>
                </div>

                <div class="port-item-footer">
                    <span class="port-item-year">{{ $work->year }}</span>
                    <div class="port-item-tools">
                        @foreach(array_slice((array)($work->tools_used ?? []), 0, 3) as $tool)
                            <span class="tool-pill">{{ $tool }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="filter-empty" id="filterEmpty">
            <div class="empty-icon">🔍</div>
            <div class="empty-title">Nothing in this category</div>
            <p class="empty-sub">Try a different filter.</p>
        </div>
    @endif
</div>

<footer class="port-footer">
    <a href="{{ route('landing.index') }}" class="footer-logo">
        <span class="footer-logo-grad">crea</span>tive
    </a>
    <span style="font-size:13px;color:var(--soft);">&copy; {{ date('Y') }} · All rights reserved</span>
    <a href="{{ route('landing.contact') }}"
       style="font-size:13px;color:var(--soft);text-decoration:none;transition:color 0.2s;"
       onmouseover="this.style.color='var(--dark)'"
       onmouseout="this.style.color='var(--soft)'">
        Let's work together →
    </a>
</footer>

<script>
const cur=document.getElementById('cur'),ring=document.getElementById('curRing');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
(function animRing(){rx+=(mx-rx)*0.13;ry+=(my-ry)*0.13;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(animRing);})();
document.querySelectorAll('a,button').forEach(el=>{
    el.addEventListener('mouseenter',()=>{ring.style.width='48px';ring.style.height='48px';ring.style.borderColor='rgba(167,139,239,0.6)';});
    el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';ring.style.borderColor='rgba(167,139,239,0.45)';});
});

function filterWorks(btn,cat){
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    let visible=0;
    document.querySelectorAll('.port-item').forEach(item=>{
        const show=cat==='all'||item.dataset.cat===cat;
        item.style.display=show?'':'none';
        if(show) visible++;
    });
    const empty=document.getElementById('filterEmpty');
    if(empty) empty.classList.toggle('show',visible===0);
}
</script>
</body>
</html>