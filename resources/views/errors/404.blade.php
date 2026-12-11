{{-- resources/views/errors/404.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Page Not Found · Kap.</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/kap-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <script>
        (function(){
            try { if (localStorage.getItem('kap_theme') === 'dark') document.documentElement.classList.add('site-dark'); } catch(e){}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #F4F8FE;
            background-image:
                radial-gradient(rgba(46, 103, 200, 0.085) 1px, transparent 1px),
                radial-gradient(ellipse 60% 50% at 18% 18%, rgba(46, 103, 200, 0.14), transparent 62%),
                radial-gradient(ellipse 52% 48% at 86% 84%, rgba(255, 229, 102, 0.22), transparent 60%),
                linear-gradient(180deg, #F4F8FE 0%, #EAF1FC 100%);
            background-size: 20px 20px, 100% 100%, 100% 100%, 100% 100%;
            color: #1C1829;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding: 36px 48px;
        }
        .err-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .err-logo img {
            height: 36px;
            width: auto;
            display: block;
            filter: brightness(0);
        }
        .err-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            max-width: 560px;
            margin: 0 auto;
        }
        .err-code {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(84px, 16vw, 152px);
            line-height: 0.9;
            letter-spacing: -6px;
            color: #1C1829;
            margin-bottom: 18px;
        }
        .err-code span {
            color: #2E67C8;
        }
        .err-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: clamp(24px, 3vw, 34px);
            letter-spacing: -1px;
            margin-bottom: 12px;
        }
        .err-title em {
            font-family: 'Instrument Serif', serif;
            font-style: italic;
            font-weight: 400;
            color: #2E67C8;
        }
        .err-desc {
            font-size: 15px;
            line-height: 1.65;
            color: #545C73;
            margin-bottom: 32px;
            max-width: 420px;
        }
        .err-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-main {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 26px;
            border-radius: 999px;
            background: #1C1829;
            color: #FFFFFF;
            font-family: 'Syne', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s, background 0.2s, box-shadow 0.2s;
        }
        .btn-main:hover {
            background: #2E67C8;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(46, 103, 200, 0.25);
        }
        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 13px 24px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid rgba(28, 24, 41, 0.14);
            color: #1C1829;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.2s, transform 0.2s;
        }
        .btn-ghost:hover {
            border-color: #2E67C8;
            color: #2E67C8;
            transform: translateY(-2px);
        }
        .err-foot {
            text-align: center;
            font-size: 12px;
            color: #64708C;
        }
        /* Dark Mode */
        html.site-dark body {
            background-color: #0E111E;
            background-image:
                radial-gradient(rgba(148, 185, 255, 0.08) 1px, transparent 1px),
                radial-gradient(ellipse 60% 50% at 18% 18%, rgba(46, 103, 200, 0.22), transparent 62%),
                radial-gradient(ellipse 52% 48% at 86% 84%, rgba(255, 229, 102, 0.10), transparent 60%),
                linear-gradient(180deg, #0E111E 0%, #121728 100%);
            color: #F4F7FC;
        }
        html.site-dark .err-logo img { filter: none; }
        html.site-dark .err-code { color: #F4F7FC; }
        html.site-dark .err-code span,
        html.site-dark .err-title em { color: #FFE566; }
        html.site-dark .err-desc,
        html.site-dark .err-foot { color: #94A3B8; }
        html.site-dark .btn-main { background: #FFE566; color: #121524; }
        html.site-dark .btn-main:hover { background: #FFF099; box-shadow: 0 10px 24px rgba(255, 229, 102, 0.25); }
        html.site-dark .btn-ghost { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14); color: #F4F7FC; }
        html.site-dark .btn-ghost:hover { border-color: #FFE566; color: #FFE566; }
        @media (max-width: 600px) { body { padding: 24px; } }
    </style>
</head>
<body>
    <header class="err-top">
        <a href="{{ url('/') }}" class="err-logo" aria-label="Kap. Home">
            <img src="{{ asset('images/kap-logo.png') }}" alt="Kap.">
        </a>
    </header>

    <main class="err-main">
        <div class="err-code">4<span>0</span>4</div>
        <h1 class="err-title">Page not <em>found.</em></h1>
        <p class="err-desc">
            The page you're looking for may have been moved, renamed, or doesn't exist in this studio archive.
        </p>
        <div class="err-actions">
            <a href="{{ url('/') }}" class="btn-main">Back to Studio ↗</a>
            <a href="{{ url('/portfolio') }}" class="btn-ghost">Browse Archive</a>
        </div>
    </main>

    <footer class="err-foot">&copy; {{ date('Y') }} Kap. All rights reserved.</footer>
</body>
</html>
