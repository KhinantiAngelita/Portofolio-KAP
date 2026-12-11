{{-- resources/views/components/landing/seo-meta.blade.php --}}
@php
    $seoTitle = $title ?? ((!empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio') ? $settings['meta_title'] : 'Kap.');
    $seoDesc  = $description ?? (!empty($settings['meta_description']) ? $settings['meta_description'] : 'Creative portfolio of Khinanti Angelita Puteri — Graphic Design, Motion, Video, UI/UX & Web Development.');
    $seoImage = $image ?? asset('images/og-cover.png');
    $seoUrl   = url()->current();
@endphp
<meta property="og:type" content="website">
<meta property="og:site_name" content="Kap.">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
