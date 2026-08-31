<!DOCTYPE html>
<html lang="<?= Language::current() ?>" dir="<?= Language::dir() ?>">
<head>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=AW-18367117798"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'AW-18367117798');
  </script>

  <!-- Event snippet for جهة اتصال conversion page -->
  <script>
  function gtag_report_conversion(url) {
    var callback = function () {
      if (typeof(url) != 'undefined') {
        window.location = url;
      }
    };
    gtag('event', 'conversion', {
        'send_to': 'AW-18367117798/mcbMCKD-69scEObzj7ZE',
        'event_callback': callback
    });
    return false;
  }
  </script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= View::e($pageTitle ?? __('site_name')) ?></title>

  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8401612740454367"
       crossorigin="anonymous"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="<?= View::asset('images/logo.png') ?>">
  
  <!-- Web App Manifest -->
  <link rel="manifest" href="/manifest.json">
  
  <!-- Apple Touch Icon -->
  <link rel="apple-touch-icon" href="<?= View::asset('images/logo.png') ?>">
  
  <!-- Theme Color -->
  <meta name="theme-color" content="#d4af37">
  <meta name="msapplication-TileColor" content="#d4af37">

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= View::asset('css/variables.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/base.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/animations.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/components.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/hero.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/services.css') ?>">
  <link rel="stylesheet" href="<?= View::asset('css/responsive.css') ?>">

  <?php if (Language::isRtl()): ?>
    <style>
      body { font-family: 'Cairo', sans-serif; }
      h1, h2,   h3, h4, h5, h6 { font-family: 'Cairo', sans-serif; }
      .nav-links { padding-right: 0; }
    </style>
  <?php endif; ?>

  <?= SEO::head($this->data) ?>
  <?php if (!empty($canonicalUrl)): ?>
    <link rel="canonical" href="<?= View::e($canonicalUrl) ?>">
  <?php else: ?>
    <link rel="canonical" href="<?= View::url(null, true) ?>">
  <?php endif; ?>
  <?= SEO::webSiteSchema() ?>
  <?= SEO::localBusinessSchema() ?>
  <?= SEO::organizationSchema() ?>
  <?= SEO::aiContentSchema() ?>
  <?php if (!empty($breadcrumbs)): ?>
    <?= SEO::breadcrumbSchema($breadcrumbs) ?>
  <?php endif; ?>
  
  <!-- AI-Optimized Navigation Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "SiteNavigationElement",
    "name": "Main Navigation",
    "url": "https://elsaawy.com/",
    "itemListElement": [
      {
        "@type": "WebPage",
        "name": "Home",
        "url": "https://elsaawy.com/",
        "description": "Al Sawy Waterproofing - Home"
      },
      {
        "@type": "WebPage",
        "name": "About",
        "url": "https://elsaawy.com/about",
        "description": "About Al Sawy Waterproofing Company"
      },
      {
        "@type": "WebPage",
        "name": "Services",
        "url": "https://elsaawy.com/services",
        "description": "Waterproofing and Thermal Insulation Services"
      },
      {
        "@type": "WebPage",
        "name": "Projects",
        "url": "https://elsaawy.com/projects",
        "description": "Completed Waterproofing Projects"
      },
      {
        "@type": "WebPage",
        "name": "Contact",
        "url": "https://elsaawy.com/contact",
        "description": "Contact Al Sawy Waterproofing"
      }
    ]
  }
  </script>
  
  <!-- AI-Optimized Service Catalog Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ServiceCatalog",
    "name": "Waterproofing and Insulation Services",
    "description": "Professional waterproofing, thermal insulation, and construction services in Egypt",
    "provider": {
      "@type": "LocalBusiness",
      "name": "Al Sawy Waterproofing",
      "url": "https://elsaawy.com"
    },
    "itemListElement": [
      {
        "@type": "Service",
        "name": "Waterproofing",
        "description": "Comprehensive waterproofing solutions for roofs, basements, and walls",
        "url": "https://elsaawy.com/services/waterproofing"
      },
      {
        "@type": "Service",
        "name": "Thermal Insulation",
        "description": "Professional thermal insulation to reduce energy consumption",
        "url": "https://elsaawy.com/services/thermal-insulation"
      },
      {
        "@type": "Service",
        "name": "Transparent Wall Waterproofing",
        "description": "Transparent waterproofing for walls maintaining aesthetic appearance",
        "url": "https://elsaawy.com/services/transparent-wall-waterproofing"
      },
      {
        "@type": "Service",
        "name": "Fiberglass Mesh Waterproofing",
        "description": "Surface reinforcement with fiberglass mesh to prevent cracks",
        "url": "https://elsaawy.com/services/fiberglass-mesh-waterproofing"
      },
      {
        "@type": "Service",
        "name": "Roof Waterproofing",
        "description": "Professional roof waterproofing for flat and sloped roofs",
        "url": "https://elsaawy.com/services/roof-waterproofing"
      },
      {
        "@type": "Service",
        "name": "Leak Detection and Repair",
        "description": "Advanced leak detection and repair services",
        "url": "https://elsaawy.com/services/leak-detection-repair"
      }
    ]
  }
  </script>
  
  <!-- Additional SEO -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
</head>
<body>
  <a href="#main-content" class="skip-to-content"><?= Language::isRtl() ? 'انتقل إلى المحتوى الرئيسي' : 'Skip to main content' ?></a>

  <!-- Navigation Bar -->
  <header class="navbar">
    <div class="container navbar-container">
      <a href="<?= View::url('/') ?>" class="logo" style="display: flex; align-items: center; gap: 0.75rem;">
        <img src="<?= View::asset('images/logo.png') ?>" alt="Al Sawy Logo" style="height: 45px; width: 45px; border-radius: 50%; object-fit: cover;">
        <span class="gold-text" style="font-weight: 800; font-size: 1.4rem;">
          <?= Language::isRtl() ? 'الصاوي للعزل' : 'AL SAWY' ?>
        </span>
      </a>

      <ul class="nav-links">
        <li><a href="<?= View::url('/') ?>" class="nav-link <?= View::isActive('') ?>"><?= __('home') ?></a></li>
        <li><a href="<?= View::url('about') ?>" class="nav-link <?= View::isActive('about') ?>"><?= __('about') ?></a></li>
        <li><a href="<?= View::url('services') ?>" class="nav-link <?= View::isActive('services') ?>"><?= __('services') ?></a></li>
        <li><a href="<?= View::url('projects') ?>" class="nav-link <?= View::isActive('projects') ?>"><?= __('projects') ?></a></li>
        <li><a href="<?= View::url('gallery') ?>" class="nav-link <?= View::isActive('gallery') ?>"><?= __('gallery') ?></a></li>
        <li><a href="<?= View::url('contact') ?>" class="nav-link <?= View::isActive('contact') ?>"><?= __('contact') ?></a></li>
      </ul>

      <div class="nav-actions" style="display: flex; align-items: center; gap: 1rem;">
        <a href="<?= Language::toggleUrl() ?>" class="lang-switch">
          <?= __('switch_lang') ?>
        </a>
        <a href="<?= View::url('contact') ?>" onclick="return gtag_report_conversion('<?= View::url('contact') ?>')" class="btn btn-gold free-inspection-btn"><?= __('free_inspection') ?></a>
        
        <!-- Mobile Menu Toggle (Hamburger) -->
        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Toggle Menu">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Menu Overlay -->
  <div class="mobile-nav-overlay" id="mobileNavOverlay">
    <div class="mobile-nav-content">
      <ul class="mobile-nav-links">
        <li><a href="<?= View::url('/') ?>" class="<?= View::isActive('') ?>"><?= __('home') ?></a></li>
        <li><a href="<?= View::url('about') ?>" class="<?= View::isActive('about') ?>"><?= __('about') ?></a></li>
        <li><a href="<?= View::url('services') ?>" class="<?= View::isActive('services') ?>"><?= __('services') ?></a></li>
        <li><a href="<?= View::url('projects') ?>" class="<?= View::isActive('projects') ?>"><?= __('projects') ?></a></li>
        <li><a href="<?= View::url('gallery') ?>" class="<?= View::isActive('gallery') ?>"><?= __('gallery') ?></a></li>
        <li><a href="<?= View::url('contact') ?>" class="<?= View::isActive('contact') ?>"><?= __('contact') ?></a></li>
      </ul>
      <div style="margin-top: 2rem; text-align: center;">
        <a href="<?= View::url('contact') ?>" onclick="return gtag_report_conversion('<?= View::url('contact') ?>')" class="btn btn-gold" style="width: 100%; justify-content: center;"><?= __('free_inspection') ?></a>
      </div>
    </div>
  </div>

  <!-- Page Main Content Slot -->
  <main id="main-content">
    <?= $content ?>
  </main>

  <!-- Footer Section -->
  <footer style="background: var(--bg-secondary); border-top: 1px solid var(--card-border); padding: 4rem 0 2rem; margin-top: 5rem;">
    <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2.5rem;">
      <div>
        <h3 class="gold-text" style="margin-bottom: 1rem;"><?= __('site_name') ?></h3>
        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
          <?= __('tagline') ?> — المباركية، مدينة المنصورة، مصر.
        </p>
        <p style="color: var(--text-muted); font-size: 0.9rem;">
          <?= Language::isRtl() ? 'إدارة: المهندس سامح الصاوي' : 'Owner: Eng. Sameh Al Sawy' ?><br>
          <?= Language::isRtl() ? 'الموقع: مدينة مبارك، المنصورة، مصر' : 'Location: Mubarak City, Mansoura, Egypt' ?>
        </p>
      </div>

      <div>
        <h4 style="margin-bottom: 1rem;"><?= __('services') ?></h4>
        <nav aria-label="<?= __('services') ?>">
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; color: var(--text-secondary); padding: 0;">
            <li><a href="<?= View::url('services/waterproofing') ?>"><?= Language::isRtl() ? 'العزل المائي' : 'Waterproofing' ?></a></li>
            <li><a href="<?= View::url('services/thermal-insulation') ?>"><?= Language::isRtl() ? 'العزل الحراري' : 'Thermal Insulation' ?></a></li>
            <li><a href="<?= View::url('services/transparent-wall-waterproofing') ?>"><?= Language::isRtl() ? 'عزل شفاف للحوائط' : 'Transparent Wall Insulation' ?></a></li>
            <li><a href="<?= View::url('services/fiberglass-mesh-waterproofing') ?>"><?= Language::isRtl() ? 'عزل بالشبك فايبر جلاس' : 'Fiber Glass Mesh' ?></a></li>
            <li><a href="<?= View::url('services/roof-waterproofing') ?>"><?= Language::isRtl() ? 'عزل الأسطح' : 'Roof Waterproofing' ?></a></li>
            <li><a href="<?= View::url('services/leak-detection-repair') ?>"><?= Language::isRtl() ? 'كشف وإصلاح التسريبات' : 'Leak Detection & Repair' ?></a></li>
            <li><a href="<?= View::url('projects') ?>"><?= __('projects') ?></a></li>
            <li><a href="<?= View::url('faq') ?>"><?= Language::isRtl() ? 'الأسئلة الشائعة (FAQ)' : 'FAQ' ?></a></li>
          </ul>
        </nav>
      </div>

      <div>
        <h4 style="margin-bottom: 1rem;"><?= __('contact') ?></h4>
        <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">01558711004 / 01001345291</p>
        <p style="color: var(--text-secondary); margin-bottom: 0.5rem;">0502052256</p>
        <p style="color: var(--text-secondary);">Facebook: <a href="https://www.facebook.com/profile.php?id=61567787082800" onclick="return gtag_report_conversion('https://www.facebook.com/profile.php?id=61567787082800')" target="_blank" style="color: var(--gold-accent);">Al Sawy Page</a></p>
      </div>
    </div>

    <div class="container" style="text-align: center; border-top: 1px solid var(--card-border); margin-top: 3rem; padding-top: 1.5rem; color: var(--text-muted); font-size: 0.875rem;">
      <div style="margin-bottom: 1rem;">
        <a href="<?= View::url('privacy') ?>" style="color: var(--text-muted); margin: 0 0.5rem;"><?= Language::isRtl() ? 'سياسة الخصوصية' : 'Privacy Policy' ?></a>
        <span style="margin: 0 0.5rem;">|</span>
        <a href="<?= View::url('terms') ?>" style="color: var(--text-muted); margin: 0 0.5rem;"><?= Language::isRtl() ? 'الشروط والأحكام' : 'Terms of Service' ?></a>
      </div>
      &copy; <?= date('Y') ?> <?= __('site_name') ?>. All Rights Reserved.
    </div>
  </footer>

  <!-- Core Scripts -->
  <script src="<?= View::asset('js/app.js') ?>"></script>
  <script src="<?= View::asset('js/hero.js') ?>"></script>
  <script src="<?= View::asset('js/counter.js') ?>"></script>
  <script src="<?= View::asset('js/slider.js') ?>"></script>
</body>
</html>
