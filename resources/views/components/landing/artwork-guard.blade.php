{{-- resources/views/components/landing/artwork-guard.blade.php --}}
{{-- Configurable public artwork protection controlled via Admin -> Settings -> Protection --}}
@php
    $pEnabled    = \App\Models\SiteSetting::get('protect_enabled', '1') === '1';
    $pRightClick = $pEnabled && \App\Models\SiteSetting::get('protect_right_click', '1') === '1';
    $pScreenshot = $pEnabled && \App\Models\SiteSetting::get('protect_screenshot', '1') === '1';
    $pDevtools   = $pEnabled && \App\Models\SiteSetting::get('protect_devtools', '1') === '1';
@endphp

@if($pEnabled && ($pRightClick || $pScreenshot || $pDevtools))
<style>
    @if($pRightClick)
    img,
    .port-item-thumb,
    .artwork-stage,
    .pin-lb-stage,
    .fan-strip-card,
    .hero-polaroid,
    .lightbox {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
        -webkit-user-drag: none !important;
    }
    @endif

    @if($pScreenshot)
    body.kap-privacy-blur img[src*="/artwork/"],
    body.kap-privacy-blur .artwork-stage img,
    body.kap-privacy-blur .pin-lb-stage img,
    body.kap-privacy-blur .lightbox img {
        filter: blur(28px) brightness(0.55) !important;
        transition: filter 0.12s ease !important;
    }

    @media print {
        html, body {
            display: none !important;
            visibility: hidden !important;
        }
    }
    @endif
</style>

<script>
(function () {
    'use strict';

    const PROTECT_RIGHT_CLICK = {{ $pRightClick ? 'true' : 'false' }};
    const PROTECT_SCREENSHOT  = {{ $pScreenshot ? 'true' : 'false' }};
    const PROTECT_DEVTOOLS    = {{ $pDevtools ? 'true' : 'false' }};

    if (PROTECT_RIGHT_CLICK) {
        // 1. Disable right-click context menu (blocks Copy Image, Save Image As, Copy Image Address)
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            return false;
        }, { capture: true });

        // 2. Disable dragging of images
        document.addEventListener('dragstart', function (e) {
            if (e.target && (e.target.tagName === 'IMG' || e.target.closest('img, .port-item, .artwork-stage, .pin-lb-stage'))) {
                e.preventDefault();
                return false;
            }
        }, { capture: true });

        // 3. Disable copy/cut on artwork elements
        ['copy', 'cut'].forEach(function (evt) {
            document.addEventListener(evt, function (e) {
                if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA')) return;
                e.preventDefault();
                return false;
            }, { capture: true });
        });

        // 4. Ensure all <img> elements (including dynamically added lightbox slides) have draggable="false"
        function hardenImages(root) {
            (root || document).querySelectorAll('img').forEach(function (img) {
                img.setAttribute('draggable', 'false');
            });
        }
        hardenImages(document);
        if (typeof MutationObserver !== 'undefined') {
            new MutationObserver(function (mutations) {
                mutations.forEach(function (m) {
                    m.addedNodes.forEach(function (n) {
                        if (n.nodeType === 1) {
                            if (n.tagName === 'IMG') n.setAttribute('draggable', 'false');
                            else hardenImages(n);
                        }
                    });
                });
            }).observe(document.body, { childList: true, subtree: true });
        }
    }

    // 5. Privacy blur helper for screenshot / snipping tool attempts
    let blurTimeout = null;
    function triggerPrivacyBlur(durationMs) {
        if (!PROTECT_SCREENSHOT) return;
        document.body.classList.add('kap-privacy-blur');
        if (blurTimeout) clearTimeout(blurTimeout);
        if (durationMs > 0) {
            blurTimeout = setTimeout(function () {
                document.body.classList.remove('kap-privacy-blur');
            }, durationMs);
        }
    }
    function clearPrivacyBlur() {
        if (blurTimeout) clearTimeout(blurTimeout);
        document.body.classList.remove('kap-privacy-blur');
    }

    // 6. Block Screenshot, Print, DevTools, View Source & Save Page hotkeys (per-setting)
    if (PROTECT_SCREENSHOT || PROTECT_DEVTOOLS) {
        document.addEventListener('keydown', function (e) {
            const key = (e.key || '').toLowerCase();
            const ctrl = e.ctrlKey || e.metaKey;

            if (PROTECT_SCREENSHOT && (
                e.key === 'PrintScreen' ||
                e.keyCode === 44 ||
                (e.metaKey && e.shiftKey && ['s', '3', '4', '5'].includes(key)) ||
                (ctrl && key === 'p')
            )) {
                e.preventDefault();
                if (key !== 'p') {
                    triggerPrivacyBlur(1800);
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText('').catch(function () {});
                    }
                }
                return false;
            }

            if (PROTECT_DEVTOOLS && (
                e.key === 'F12' ||
                (ctrl && e.shiftKey && ['i', 'j', 'c'].includes(key)) ||
                (ctrl && ['u', 's'].includes(key))
            )) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        }, { capture: true });
    }

    if (PROTECT_SCREENSHOT) {
        document.addEventListener('keyup', function (e) {
            if (e.key === 'PrintScreen' || e.keyCode === 44) {
                triggerPrivacyBlur(1800);
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText('').catch(function () {});
                }
            }
        }, { capture: true });

        // 7. Smart anti-screenshot blur on capture overlay / focus loss
        let pointerInside = true;
        document.addEventListener('mouseenter', function () { pointerInside = true; });
        document.addEventListener('mouseleave', function () { pointerInside = false; });

        window.addEventListener('blur', function () {
            const isSplitScreen = window.outerWidth < (window.screen.availWidth * 0.85);
            if (isSplitScreen && !pointerInside) {
                return;
            }
            triggerPrivacyBlur(0);
        });
        window.addEventListener('focus', clearPrivacyBlur);
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) triggerPrivacyBlur(0);
            else clearPrivacyBlur();
        });
        window.addEventListener('mousemove', function () {
            pointerInside = true;
            if (document.hasFocus() && document.body.classList.contains('kap-privacy-blur')) {
                clearPrivacyBlur();
            }
        }, { passive: true });
    }
})();
</script>
@endif
