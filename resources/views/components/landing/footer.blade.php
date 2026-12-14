{{-- resources/views/components/landing/footer.blade.php --}}
<style>
    .studio-footer {
        position: relative;
        z-index: 2;
        background: #141220;
        color: #F4F8FE;
        padding: 80px 48px 36px;
        border-top: 2px solid #1C1829;
        margin-top: auto;
    }
    .footer-container {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.4fr 2fr;
        gap: 60px;
        padding-bottom: 50px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .footer-brand {
        font-family: 'Syne', sans-serif;
        font-weight: 800;
        font-size: 26px;
        letter-spacing: -1px;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 16px;
    }
    .footer-logo-grad {
        background: linear-gradient(90deg, #9B7FE8, #EE9BC3, #FFA870);
        background-size: 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradShift 5s ease infinite;
    }
    .footer-logo-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #50E3C2;
        box-shadow: 0 0 10px #50E3C2;
    }
    .footer-tagline {
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.65;
        max-width: 380px;
    }
    .footer-nav {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
    }
    .footer-nav-col {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .footer-nav-title {
        font-family: ui-monospace, 'SFMono-Regular', Menlo, Consolas, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #FFE566;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .footer-nav-col a {
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        color: rgba(255, 255, 255, 0.65);
        text-decoration: none;
        transition: color 0.2s, transform 0.2s;
        display: inline-block;
    }
    .footer-nav-col a:hover {
        color: white;
        transform: translateX(3px);
    }
    .footer-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #50E3C2;
        background: rgba(80, 227, 194, 0.1);
        border: 1px solid rgba(80, 227, 194, 0.2);
        padding: 4px 12px;
        border-radius: 100px;
        width: fit-content;
    }
    .footer-loc {
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.5);
    }
    .footer-admin-link {
        font-size: 12px !important;
        color: rgba(116, 185, 255, 0.78) !important;
    }
    .footer-admin-link:hover {
        color: #FFE566 !important;
    }
    .footer-bottom-bar {
        max-width: 1240px;
        margin: 0 auto;
        padding-top: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.45);
        flex-wrap: wrap;
        gap: 16px;
    }
    .footer-back-top {
        color: rgba(255, 255, 255, 0.65);
        text-decoration: none;
        transition: color 0.2s;
    }
    .footer-back-top:hover {
        color: white;
    }
    @media (max-width: 900px) {
        .studio-footer { padding: 60px 24px 30px; }
        .footer-container { grid-template-columns: 1fr; gap: 40px; }
        .footer-nav { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 550px) {
        .footer-nav { grid-template-columns: 1fr; }
        .footer-bottom-bar { flex-direction: column; text-align: center; }
    }
</style>

<footer class="studio-footer" aria-label="Site Footer">
    <div class="footer-container">
        <div class="footer-left reveal-item" style="--delay: 0;">
            <a href="{{ route('landing.index') }}" class="footer-brand" aria-label="Kap. Home">
                <img src="{{ asset('images/kap-logo.png') }}" alt="Kap." style="height: 38px; width: auto; display: block;">
            </a>
            <p class="footer-tagline">
                Crafting digital experiences that defy gravity with kinetic physics, bespoke typography, and high-performance engineering.
            </p>
        </div>
        <div class="footer-nav reveal-item" style="--delay: 1;">
            <div class="footer-nav-col">
                <span class="footer-nav-title">Navigation</span>
                <a href="{{ route('landing.index') }}">Home</a>
                <a href="{{ route('landing.index') }}#fanSection">Works</a>
                <a href="{{ route('landing.portfolio') }}">Archive</a>
                <a href="{{ route('landing.about') }}">About</a>
                <a href="{{ route('landing.contact') }}">Contact</a>
            </div>
            <div class="footer-nav-col">
                <span class="footer-nav-title">Disciplines</span>
                @php $footerCategories = isset($categories) ? $categories : \App\Models\Category::orderBy('order')->get(); @endphp
                @foreach($footerCategories as $footerCat)
                    <a href="{{ route('landing.portfolio', ['category' => $footerCat->slug]) }}">{{ $footerCat->name }}</a>
                @endforeach
            </div>
            <div class="footer-nav-col">
                <span class="footer-nav-title">Studio</span>
                <span class="footer-loc">{{ !empty($settings['location']) ? $settings['location'] : (\App\Models\SiteSetting::get('location') ?: 'Jakarta, ID (GMT+7)') }}</span>
                <a href="{{ route('admin.login') }}" class="footer-admin-link">Admin Portal ↗</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom-bar">
        <span>&copy; {{ date('Y') }} Kap. All rights reserved.</span>
        <a href="#" onclick="if(window.lenis){window.lenis.scrollTo(0);}else{window.scrollTo({top:0,behavior:'smooth'});}return false;" class="footer-back-top">Back to top ↑</a>
    </div>
</footer>
