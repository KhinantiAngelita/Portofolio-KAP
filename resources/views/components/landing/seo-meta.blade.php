{{-- resources/views/components/landing/seo-meta.blade.php --}}
@php
    $seoTitle = $title ?? ((!empty($settings['meta_title']) && $settings['meta_title'] !== 'Creative Portfolio') ? $settings['meta_title'] : 'Kap.');
    $seoDesc  = $description ?? (!empty($settings['meta_description']) ? $settings['meta_description'] : 'Creative portfolio of Khinanti Angelita Puteri — Graphic Design, Motion, Video, UI/UX & Web Development.');
    $seoImage = $image ?? asset('images/og-cover.png');
    $seoUrl   = url()->current();
    $mediaUrl = config('filesystems.disks.public.url');
    $mediaOrigin = ($mediaUrl && ($p = parse_url($mediaUrl)) && !empty($p['scheme']) && !empty($p['host']))
        ? ($p['scheme'] . '://' . $p['host'])
        : null;
@endphp
<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
<link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
@if($mediaOrigin && $mediaOrigin !== url('/'))
<link rel="preconnect" href="{{ $mediaOrigin }}" crossorigin>
<link rel="dns-prefetch" href="{{ $mediaOrigin }}">
@endif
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
<style>
@view-transition { navigation: auto; }
::view-transition-old(root), ::view-transition-new(root) { animation-duration: 0.18s; animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1); }
</style>
<script type="speculationrules">
{"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":"/admin/*"}},{"not":{"href_matches":"/logout"}}]},"eagerness":"moderate"}]}
</script>
