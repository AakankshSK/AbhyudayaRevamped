<?php
// Shared document head, site header and responsive navigation.
if (!isset($currentPage, $pageTitle, $pageDescription, $pageKey, $isServicePage)) {
    http_response_code(404);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>" name="description" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://cdn.jsdelivr.net" rel="preconnect" />
    <link href="assets/images/logo.webp" rel="icon" />
    <!-- Logo is fetched first so the preloader can show it immediately -->
    <link as="image" fetchpriority="high" href="assets/images/logo.webp" rel="preload" type="image/webp" />
    <!-- Logo preloader: inline so it paints before any other file arrives -->
    <style>
        html.sl-loading,html.sl-loading body{overflow:hidden}
        #siteLoader{position:fixed;inset:0;z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;background:radial-gradient(circle at 50% 42%,#14387a 0%,#07183f 58%,#040d24 100%);transition:opacity .5s cubic-bezier(.22,1,.36,1),visibility .5s;animation:sl-failsafe .4s 12s forwards}
        .sl-mark{--m:clamp(210px,38vmin,300px);position:relative;width:var(--m);height:var(--m);display:grid;place-items:center;transition:transform .5s cubic-bezier(.22,1,.36,1)}
        .sl-glow{position:absolute;inset:12%;border-radius:50%;background:radial-gradient(circle,#f5c46166 0%,#f5c46100 70%);animation:sl-pulse 1.6s ease-in-out infinite}
        .sl-ring{position:absolute;inset:0;width:100%;height:100%;opacity:0;animation:sl-spin 1.5s linear infinite,sl-fade .6s ease 1.1s forwards}
        .sl-ring circle{fill:none;stroke-width:3;stroke-linecap:round}
        .sl-track{stroke:#ffffff17}
        .sl-arc{stroke:url(#slGrad);stroke-dasharray:440;stroke-dashoffset:440;animation:sl-draw 1.5s cubic-bezier(.22,1,.36,1) 1.1s forwards}
        .sl-badge{position:relative;width:74%;height:74%;border-radius:50%;background:#fff;display:grid;place-items:center;box-shadow:0 14px 40px #0006,inset 0 0 0 4px #f5c46155;opacity:0;transform:scale(.2);will-change:transform,opacity;animation:sl-pop 1.8s cubic-bezier(.33,0,.15,1) .1s forwards}
        .sl-badge img{width:70%;height:auto;display:block}
        .sl-name{margin:28px 0 0;color:#fff;font:700 clamp(22px,3.4vmin,30px)/1.2 Figtree,"Segoe UI",Arial,sans-serif;letter-spacing:.4px;opacity:0;transform:translateY(10px);animation:sl-up .7s cubic-bezier(.22,1,.36,1) 1.4s forwards}
        .sl-name em{font-style:normal;color:#f5c461}
        .sl-tag{margin:8px 0 0;color:#ffffffa6;font:500 clamp(12px,1.6vmin,14px)/1.3 Figtree,"Segoe UI",Arial,sans-serif;letter-spacing:1.8px;text-transform:uppercase;opacity:0;animation:sl-up .7s cubic-bezier(.22,1,.36,1) 1.6s forwards}
        html.sl-done #siteLoader{opacity:0;visibility:hidden}
        html.sl-done .sl-mark{transform:scale(1.15)}
        @keyframes sl-spin{to{transform:rotate(360deg)}}
        @keyframes sl-draw{to{stroke-dashoffset:120}}
        @keyframes sl-fade{to{opacity:1}}
        @keyframes sl-pop{0%{opacity:0;transform:scale(.2)}35%{opacity:1}100%{opacity:1;transform:scale(1)}}
        @keyframes sl-up{to{opacity:1;transform:none}}
        @keyframes sl-pulse{0%,100%{transform:scale(.9);opacity:.6}50%{transform:scale(1.25);opacity:1}}
        @keyframes sl-failsafe{to{opacity:0;visibility:hidden}}
        @media (prefers-reduced-motion:reduce){.sl-ring,.sl-glow{animation:none;opacity:1}.sl-arc{animation:none;stroke-dashoffset:120}.sl-badge,.sl-name,.sl-tag{animation:none;opacity:1;transform:none}}
    </style>
    <noscript><style>#siteLoader{display:none}</style></noscript>
    <script>
        /* Hide the preloader as soon as the page structure and styles are ready
           (not waiting for every image / map). On every page - first visit, reload
           or moving between pages - the logo stays on screen for the normal load
           time (at least 0.9s) PLUS an extra 2.5s hold. */
        (function () {
            var d = document.documentElement;
            d.classList.add('sl-loading');
            var start = Date.now(), min = 900, extra = 2500;
            function finish() {
                setTimeout(function () {
                    d.classList.add('sl-done');
                    d.classList.remove('sl-loading');
                    setTimeout(function () { var l = document.getElementById('siteLoader'); if (l) l.remove(); }, 600);
                }, Math.max(0, min - (Date.now() - start)) + extra);
            }
            if (document.readyState !== 'loading') finish();
            else document.addEventListener('DOMContentLoaded', finish);
        })();
    </script>
</head>

<body data-page="<?= htmlspecialchars($pageKey, ENT_QUOTES, 'UTF-8') ?>">
    <!-- Logo preloader (styles above). Shown first, removed once the page is ready. -->
    <div aria-label="Loading Abhyudaya CMS" id="siteLoader" role="status">
        <div class="sl-mark">
            <span class="sl-glow"></span>
            <svg aria-hidden="true" class="sl-ring" viewBox="0 0 148 148">
                <defs><linearGradient id="slGrad" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#f5c461" /><stop offset="1" stop-color="#2fae5a" /></linearGradient></defs>
                <circle class="sl-track" cx="74" cy="74" r="70" />
                <circle class="sl-arc" cx="74" cy="74" r="70" />
            </svg>
            <span class="sl-badge"><img alt="" decoding="sync" fetchpriority="high" height="60" src="assets/images/logo.webp" width="72" /></span>
        </div>
        <p class="sl-name">Abhyudaya <em>CMS</em></p>
        <p class="sl-tag">Consultants &amp; Management Services</p>
    </div>

    <!-- Site styles load after the preloader has painted, so the logo appears first -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet" />
    <link href="assets/css/style.css?v=15" rel="stylesheet" />
    <link href="assets/css/motion.css?v=15" rel="stylesheet" />
    <link href="assets/css/pages.css?v=10" rel="stylesheet" />
<?php if ($isServicePage): ?>
    <link href="assets/css/strategic.css?v=10" rel="stylesheet" />
<?php endif; ?>
    <!-- Shared shapes, reused with <use> -->
    <svg aria-hidden="true" class="sprite" height="0" width="0">
        <defs>
            <linearGradient id="leafFill" x1="0" x2="1" y1="1" y2="0">
                <stop offset="0" stop-color="#9c650c" />
                <stop offset="1" stop-color="#f0bb54" />
            </linearGradient>
            <linearGradient id="ribbonFill" x1="0" x2="1" y1="0" y2="0">
                <stop offset="0" stop-color="#a86b10" />
                <stop offset=".45" stop-color="#f8d377" />
                <stop offset="1" stop-color="#c48720" />
            </linearGradient>
            <symbol id="leaf" viewBox="0 0 100 100">
                <path d="M6 94C2 44 34 8 96 4C98 62 62 98 6 94Z" fill="url(#leafFill)" />
                <path d="M6 94C30 66 52 44 84 16" fill="none" stroke="#fff0cb" stroke-opacity=".55" stroke-width="2" />
            </symbol>
            <symbol id="sprig" viewBox="0 0 220 220">
                <use height="120" href="#leaf" transform="rotate(-38 60 150)" width="120" x="60" y="30" />
                <use height="112" href="#leaf" transform="rotate(12 60 150)" width="112" x="62" y="42" />
                <use height="104" href="#leaf" transform="rotate(62 60 150)" width="104" x="62" y="50" />
            </symbol>
            <!-- One slanted, round-cornered hero panel -->
            <path d="M36-4L434-48Q470-52 456-19L377 166Q363 199 327 203L-71 247Q-107 251-93 218L-14 33Q0 0 36-4Z" id="panelShape" />
            <clipPath id="panelClip"><use href="#panelShape" /></clipPath>
        </defs>
    </svg>

    <header class="site-header fixed-top">
        <div class="topbar">
            <div class="container-xl">
                <div class="topbar-info"><span><i aria-hidden="true" class="bi bi-geo-alt-fill"></i>Bengaluru, Karnataka, India</span><span><i aria-hidden="true" class="bi bi-clock-fill"></i>Mon&ndash;Sat: 9:00 AM &ndash; 6:00 PM</span></div>
                <div class="topbar-contact"><a href="mailto:abhyudayacms@gmail.com"><i aria-hidden="true" class="bi bi-envelope-fill"></i>abhyudayacms@gmail.com</a><a href="contact.php#enquiry"><i aria-hidden="true" class="bi bi-telephone-fill"></i>+91 82962 39898</a></div>
            </div>
        </div>
        <div class="container-xl">
            <div class="header-bar">
                <a class="brand" href="index.php"><img alt="" height="54" src="assets/images/logo.webp" width="64" /><span><strong>Abhyudaya <em>CMS</em></strong><small>Consultants &amp; Management Services</small></span></a>
                <nav aria-label="Main navigation" class="header-nav"><ul class="navbar-nav" id="desktopNav"><li class="nav-item"><a class="nav-link<?= $currentPage === 'index.php' ? ' active' : '' ?>" href="<?= $currentPage === 'index.php' ? '#home' : 'index.php' ?>"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a></li><li class="nav-item"><a class="nav-link<?= $currentPage === 'about.php' ? ' active' : '' ?>" href="about.php"<?= $currentPage === 'about.php' ? ' aria-current="page"' : '' ?>>About Us</a></li><li class="nav-item dropdown service-nav-dropdown" id="serviceNavDropdown"><button class="nav-link dropdown-toggle border-0 bg-transparent<?= $isServicePage ? ' active' : '' ?>" id="serviceNavToggle" type="button" aria-controls="serviceNavList" aria-expanded="false">Services</button><ul class="dropdown-menu" id="serviceNavList" aria-labelledby="serviceNavToggle"><li><a class="dropdown-item<?= $currentPage === 'strategic-business-engineering.php' ? ' active' : '' ?>" href="strategic-business-engineering.php"<?= $currentPage === 'strategic-business-engineering.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-gear-wide-connected" aria-hidden="true"></i>Strategic Business Engineering</a></li><li><a class="dropdown-item<?= $currentPage === 'operational-institution-management.php' ? ' active' : '' ?>" href="operational-institution-management.php"<?= $currentPage === 'operational-institution-management.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-buildings" aria-hidden="true"></i>Operational &amp; Institution Management</a></li><li><a class="dropdown-item<?= $currentPage === 'financial-investment-advisory.php' ? ' active' : '' ?>" href="financial-investment-advisory.php"<?= $currentPage === 'financial-investment-advisory.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-graph-up-arrow" aria-hidden="true"></i>Financial &amp; Investment Advisory</a></li><li><a class="dropdown-item<?= $currentPage === 'renewable-energy-solutions.php' ? ' active' : '' ?>" href="renewable-energy-solutions.php"<?= $currentPage === 'renewable-energy-solutions.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-sun" aria-hidden="true"></i>Renewable Energy Solutions</a></li><li><a class="dropdown-item<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' active' : '' ?>" href="soil-health-agricultural-advisory.php"<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-tree" aria-hidden="true"></i>Soil Health &amp; Agricultural Advisory</a></li><li><a class="dropdown-item<?= $currentPage === 'agri-tourism-farm-development.php' ? ' active' : '' ?>" href="agri-tourism-farm-development.php"<?= $currentPage === 'agri-tourism-farm-development.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-house-heart" aria-hidden="true"></i>Agri-Tourism &amp; Farm Development</a></li><li><a class="dropdown-item<?= $currentPage === 'advertisement-brand-promotion.php' ? ' active' : '' ?>" href="advertisement-brand-promotion.php"<?= $currentPage === 'advertisement-brand-promotion.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-megaphone" aria-hidden="true"></i>Advertisement &amp; Brand Promotion</a></li></ul></li><li class="nav-item"><a class="nav-link<?= $currentPage === 'contact.php' ? ' active' : '' ?>" href="contact.php"<?= $currentPage === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact Us</a></li></ul></nav>
                <a class="btn-brand btn-green btn-compact header-cta" href="contact.php">Request a Consultation <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                <button aria-controls="mobileMenu" aria-expanded="false" aria-label="Open navigation" class="menu-toggle" data-bs-target="#mobileMenu" data-bs-toggle="offcanvas" type="button"><i class="bi bi-list"></i></button>
            </div>
        </div>
    </header>

    <div aria-labelledby="menuTitle" class="offcanvas offcanvas-end" id="mobileMenu" tabindex="-1">
        <div class="offcanvas-header">
            <div class="brand" id="menuTitle"><img alt="" height="54" src="assets/images/logo.webp" width="64" /><span><strong>Abhyudaya CMS</strong></span></div>
            <button aria-label="Close menu" class="btn-close" data-bs-dismiss="offcanvas" type="button"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <nav aria-label="Mobile navigation" id="mobileNav"><a class="mobile-link<?= $currentPage === 'index.php' ? ' active' : '' ?>" href="<?= $currentPage === 'index.php' ? '#home' : 'index.php' ?>"<?= $currentPage === 'index.php' ? ' aria-current="page"' : '' ?>>Home</a><a class="mobile-link<?= $currentPage === 'about.php' ? ' active' : '' ?>" href="about.php"<?= $currentPage === 'about.php' ? ' aria-current="page"' : '' ?>>About Us</a><button class="mobile-link<?= $isServicePage ? ' active' : '' ?>" id="mobileServicesToggle" type="button" data-bs-toggle="collapse" data-bs-target="#mobileServices" aria-expanded="<?= $isServicePage ? 'true' : 'false' ?>" aria-controls="mobileServices">Services <i class="bi bi-chevron-down" aria-hidden="true"></i></button><div class="collapse mobile-sub<?= $isServicePage ? ' show' : '' ?>" id="mobileServices"><a class="mobile-service-link<?= $currentPage === 'strategic-business-engineering.php' ? ' active' : '' ?>" href="strategic-business-engineering.php"<?= $currentPage === 'strategic-business-engineering.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-gear-wide-connected" aria-hidden="true"></i>Strategic Business Engineering</a><a class="mobile-service-link<?= $currentPage === 'operational-institution-management.php' ? ' active' : '' ?>" href="operational-institution-management.php"<?= $currentPage === 'operational-institution-management.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-buildings" aria-hidden="true"></i>Operational &amp; Institution Management</a><a class="mobile-service-link<?= $currentPage === 'financial-investment-advisory.php' ? ' active' : '' ?>" href="financial-investment-advisory.php"<?= $currentPage === 'financial-investment-advisory.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-graph-up-arrow" aria-hidden="true"></i>Financial &amp; Investment Advisory</a><a class="mobile-service-link<?= $currentPage === 'renewable-energy-solutions.php' ? ' active' : '' ?>" href="renewable-energy-solutions.php"<?= $currentPage === 'renewable-energy-solutions.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-sun" aria-hidden="true"></i>Renewable Energy Solutions</a><a class="mobile-service-link<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' active' : '' ?>" href="soil-health-agricultural-advisory.php"<?= $currentPage === 'soil-health-agricultural-advisory.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-tree" aria-hidden="true"></i>Soil Health &amp; Agricultural Advisory</a><a class="mobile-service-link<?= $currentPage === 'agri-tourism-farm-development.php' ? ' active' : '' ?>" href="agri-tourism-farm-development.php"<?= $currentPage === 'agri-tourism-farm-development.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-house-heart" aria-hidden="true"></i>Agri-Tourism &amp; Farm Development</a><a class="mobile-service-link<?= $currentPage === 'advertisement-brand-promotion.php' ? ' active' : '' ?>" href="advertisement-brand-promotion.php"<?= $currentPage === 'advertisement-brand-promotion.php' ? ' aria-current="page"' : '' ?>><i class="bi bi-megaphone" aria-hidden="true"></i>Advertisement &amp; Brand Promotion</a></div><a class="mobile-link<?= $currentPage === 'contact.php' ? ' active' : '' ?>" href="contact.php"<?= $currentPage === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact Us</a></nav>
            <div class="mobile-contact">
                <a class="btn-brand btn-green" href="contact.php">Request a Consultation <i aria-hidden="true" class="bi bi-arrow-right"></i></a>
                <a href="contact.php#enquiry"><i aria-hidden="true" class="bi bi-telephone-fill"></i>+91 82962 39898</a>
                <a href="mailto:abhyudayacms@gmail.com"><i aria-hidden="true" class="bi bi-envelope"></i>abhyudayacms@gmail.com</a>
            </div>
        </div>
    </div>

    