<?php
require_once __DIR__ . '/includes/site_config.php';
$company = site_company_name();
$currentPage = basename($_SERVER['PHP_SELF']);
$seoMap = [
  'index.php' => [
    'title' => $company . ' Kolkata | Website, App & Software Development Company',
    'description' => $company . ' is an independent website, mobile app and custom software development company in Kestopur, Kolkata, West Bengal — building practical digital products for businesses across India.',
    'keywords' => 'Nazora Tech, Nazora Tech Kolkata, website development company Kolkata, app development company Kolkata, software development company Kolkata, AI automation Kolkata'
  ],
  'about_us.php' => [
    'title' => 'About ' . $company . ' | Web & App Company Kolkata',
    'description' => $company . ' builds websites, mobile apps, custom software, and AI automation from Kestopur, Kolkata with clear scope and after-launch support.',
    'keywords' => 'about Nazora Tech, web development company Kolkata, app development company Kestopur Kolkata'
  ],
  'service.php' => [
    'title' => 'Web, App & Software Services Kolkata | ' . $company,
    'description' => 'Explore ' . $company . ' services in Kolkata: website design, mobile app development, custom software, digital marketing, AI automation, and support.',
    'keywords' => 'IT services Kolkata, website development Kolkata, app development Kolkata, custom software Kolkata, AI automation'
  ],
  'pricing.php' => [
    'title' => 'Web, App & Software Pricing Kolkata | ' . $company,
    'description' => nz_pricing_summary_line() . ' — transparent packages from ' . $company . ' in Kolkata.',
    'keywords' => 'website development price Kolkata, app development cost Kolkata, software development pricing, Nazora Tech pricing'
  ],
  'portfolio.php' => [
    'title' => 'Portfolio: Websites, Apps & Software | ' . $company,
    'description' => 'Explore live websites, mobile apps, custom business software, and branding case studies built by ' . $company . ' in Kolkata.',
    'keywords' => 'Nazora Tech portfolio, website portfolio Kolkata, app development case studies, software projects'
  ],
  'team.php' => [
    'title' => 'Our Leadership Team | ' . $company . ' Kolkata',
    'description' => 'Meet the founder, leadership, and senior developers behind ' . $company . ' in Kestopur, Kolkata building websites, apps, and business software.',
    'keywords' => 'Nazora Tech team, Sk Nadim, Shazia Afrin, Rahul Saha, software developers Kolkata'
  ],
  'careers.php' => [
    'title' => 'Careers & Tech Jobs in Kolkata | ' . $company,
    'description' => 'Explore developer, design, and digital marketing job openings at ' . $company . ' in Kestopur, Kolkata and apply directly online.',
    'keywords' => 'Nazora Tech careers, IT jobs Kolkata, web developer jobs Kestopur Kolkata'
  ],
  'contact.php' => [
    'title' => 'Contact ' . $company . ' | Web & App Quote Kolkata',
    'description' => 'Contact ' . $company . ' in Kestopur, Kolkata for websites, mobile apps, custom software, or AI automation. Call ' . site_phone_display() . ' or request a quote.',
    'keywords' => 'contact Nazora Tech, website quote Kolkata, app development contact Kestopur Kolkata'
  ],
  'service_details.php' => [
    'title' => 'Website Development Company in Kolkata | ' . $company,
    'description' => 'Custom business websites and web design in Kolkata ' . nz_pricing_from_text('website') . '. Fast, mobile-friendly builds by ' . $company . '.',
    'keywords' => 'website development company Kolkata, web design Kestopur, Salt Lake website developer, New Town web design'
  ],
  'app_development_details.php' => [
    'title' => 'Mobile App Development Company Kolkata | ' . $company,
    'description' => 'Android and iOS mobile app development in Kolkata ' . nz_pricing_from_text('app') . '. Clean UI, secure APIs, and scalable backends by ' . $company . '.',
    'keywords' => 'mobile app development Kolkata, Android app developer Kolkata, Flutter app development West Bengal'
  ],
  'software_development_details.php' => [
    'title' => 'Custom Software Development Kolkata | ' . $company,
    'description' => 'Custom CRM, ERP and business software in Kolkata ' . nz_pricing_from_text('software') . '. Tailored workflows by ' . $company . '.',
    'keywords' => 'software development company Kolkata, custom CRM Kolkata, billing software Kolkata, ERP development West Bengal'
  ],
  'digital_marketing_details.php' => [
    'title' => 'Digital Marketing & SEO Kolkata | ' . $company,
    'description' => 'SEO, Google Ads, Meta campaigns and digital marketing in Kolkata ' . nz_pricing_from_text('marketing') . ' from ' . $company . '.',
    'keywords' => 'digital marketing Kolkata, local SEO services Kolkata, Google Ads Kolkata, social media marketing'
  ],
  'terms_and_conditions.php' => [
    'title' => 'Terms & Conditions | ' . $company,
    'description' => 'Read the Terms & Conditions for using the ' . $company . ' website and enquiring about web, app, software, and digital services in Kolkata.',
    'keywords' => 'Nazora Tech terms and conditions, service terms Kolkata'
  ],
  'privacy_policy.php' => [
    'title' => 'Privacy Policy | ' . $company,
    'description' => 'How ' . $company . ' collects, uses, stores and protects contact enquiries, emails and analytics choices on our website in Kestopur, Kolkata.',
    'keywords' => 'Nazora Tech privacy policy, data handling Kolkata'
  ],
  'refund_policy.php' => [
    'title' => 'Refund Policy | ' . $company,
    'description' => 'Review the Refund Policy for website, app, software, and digital marketing projects provided by ' . $company . '.',
    'keywords' => 'Nazora Tech refund policy'
  ],
  'cancellation_policy.php' => [
    'title' => 'Cancellation Policy | ' . $company,
    'description' => 'Read the Cancellation Policy for website, mobile app, software, and digital marketing services at ' . $company . '.',
    'keywords' => 'Nazora Tech cancellation policy'
  ],
  // Blog routes currently 301 to homepage (unpublished). Titles kept for future re-enable.
  'blog.php' => [
    'title' => 'Blog | ' . $company . ' Kolkata',
    'description' => 'Practical articles from ' . $company . ' on website development, apps, software, SEO, and digital growth in Kolkata.',
    'keywords' => 'Nazora Tech blog, web development articles Kolkata, SEO tips India'
  ],
];

$seoData = $seoMap[$currentPage] ?? [
  'title' => $company . ' | Kolkata Web & Software Studio',
  'description' => $company . ' builds websites, mobile apps, custom software, and AI automation in Kolkata.',
  'keywords' => 'website development Kolkata, app development Kolkata, software development Kolkata'
];

$pageTitle = $pageTitle ?? $seoData['title'];
$pageDescription = site_seo_truncate((string) ($pageDescription ?? $seoData['description']), 155);
$pageKeywords = $pageKeywords ?? $seoData['keywords'];
$pageRobots = $pageRobots ?? 'index, follow';
$canonicalSlug = preg_replace('~\.php$~', '', $currentPage);
$canonicalSlug = $canonicalSlug === 'index' ? '' : $canonicalSlug;
// Google-facing canonical always uses https://nazora.tech (non-www).
$pageCanonical = isset($pageCanonical) ? $pageCanonical : site_seo_url($canonicalSlug);
$pageOgImage = $pageOgImage ?? site_seo_url('assets/images/logo/nazora-logo.png');
$pageOgImageAlt = $pageOgImageAlt ?? ($company . ' logo');
$pageOgImageWidth = (int) ($pageOgImageWidth ?? 434);
$pageOgImageHeight = (int) ($pageOgImageHeight ?? 198);
$pageBaseHref = $pageBaseHref ?? null;
$pageOgType = $pageOgType ?? 'website';
$pageTwitterCard = $pageTwitterCard ?? 'summary_large_image';
$pageSchemaMarkup = $pageSchemaMarkup ?? null;
$pageServiceSchema = $pageServiceSchema ?? null;
$pageBreadcrumbs = $pageBreadcrumbs ?? null;
$pagePreloadImage = $pagePreloadImage ?? null;

$homeUrl = site_seo_url('');
$logoUrl = site_seo_url('assets/images/logo/nazora-logo.png');
$orgId = $homeUrl . '#organization';
$bizId = $homeUrl . '#business';
$webId = $homeUrl . '#website';

$schemaNodes = [];
if ($currentPage === 'index.php') {
  $orgDescription = $company . ' is an independent website, mobile app and custom software development company based in Kestopur, Kolkata, West Bengal, India.';
  $schemaNodes[] = [
    '@type' => 'Organization',
    '@id' => $orgId,
    'name' => $company,
    'legalName' => 'SK NADIM',
    // Prefer full brand forms — avoid bare "Nazora" which can blur into similarly spelled brands.
    'alternateName' => ['Nazora TECH', 'Nazora Tech Kolkata'],
    'url' => $homeUrl,
    'logo' => [
      '@type' => 'ImageObject',
      'url' => $logoUrl,
      'contentUrl' => $logoUrl,
      'width' => 434,
      'height' => 198,
      'caption' => $company . ' logo',
    ],
    'image' => $logoUrl,
    'description' => $orgDescription,
    'email' => site_contact_email(),
    'telephone' => SITE_PHONE_E164,
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => 'Kestopur',
      'addressLocality' => 'Kolkata',
      'addressRegion' => 'West Bengal',
      'addressCountry' => 'IN',
    ],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Kolkata'],
      ['@type' => 'State', 'name' => 'West Bengal'],
      ['@type' => 'Country', 'name' => 'India'],
    ],
    'contactPoint' => [
      '@type' => 'ContactPoint',
      'telephone' => SITE_PHONE_E164,
      'email' => site_contact_email(),
      'contactType' => 'customer service',
      'areaServed' => 'IN',
      'availableLanguage' => ['English', 'Bengali', 'Hindi'],
    ],
  ];
  $schemaNodes[] = [
    '@type' => 'ProfessionalService',
    '@id' => $bizId,
    'name' => $company,
    'alternateName' => 'Nazora Tech Kolkata',
    'url' => $homeUrl,
    'image' => $logoUrl,
    'logo' => $logoUrl,
    'description' => $orgDescription . ' Services include website development, mobile apps, custom software, digital marketing, and AI automation.',
    'email' => site_contact_email(),
    'telephone' => SITE_PHONE_E164,
    'priceRange' => '₹₹',
    'brand' => [
      '@type' => 'Brand',
      'name' => $company,
      'logo' => $logoUrl,
    ],
    'parentOrganization' => ['@id' => $orgId],
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => 'Kestopur',
      'addressLocality' => 'Kolkata',
      'addressRegion' => 'West Bengal',
      'addressCountry' => 'IN',
    ],
    'areaServed' => [
      ['@type' => 'Place', 'name' => 'Kestopur, Kolkata'],
      ['@type' => 'Place', 'name' => 'Salt Lake, Kolkata'],
      ['@type' => 'Place', 'name' => 'New Town, Kolkata'],
      ['@type' => 'City', 'name' => 'Kolkata'],
      ['@type' => 'State', 'name' => 'West Bengal'],
      ['@type' => 'Country', 'name' => 'India'],
    ],
    'knowsAbout' => [
      'Website Development',
      'Mobile App Development',
      'Custom Software Development',
      'Digital Marketing',
      'AI Automation',
    ],
    'serviceType' => [
      'Website Development',
      'Mobile App Development',
      'Custom Software Development',
      'Digital Marketing',
      'AI Automation',
    ],
  ];
  $schemaNodes[] = [
    '@type' => 'WebSite',
    '@id' => $webId,
    'name' => $company,
    'alternateName' => 'Nazora Tech Kolkata',
    'url' => $homeUrl,
    'publisher' => ['@id' => $orgId],
    'inLanguage' => 'en-IN',
    'about' => ['@id' => $orgId],
  ];
}

if (!empty($pageBreadcrumbs) && is_array($pageBreadcrumbs)) {
  $bcItems = [];
  foreach (array_values($pageBreadcrumbs) as $idx => $crumb) {
    $entry = [
      '@type' => 'ListItem',
      'position' => $idx + 1,
      'name' => (string) ($crumb['name'] ?? ''),
    ];
    if (!empty($crumb['url'])) {
      $entry['item'] = (string) $crumb['url'];
    }
    $bcItems[] = $entry;
  }
  $schemaNodes[] = [
    '@type' => 'BreadcrumbList',
    'itemListElement' => $bcItems,
  ];
}

if (!empty($pageServiceSchema) && is_array($pageServiceSchema)) {
  $schemaNodes[] = array_merge([
    '@type' => 'Service',
    'provider' => [
      '@type' => 'ProfessionalService',
      '@id' => $bizId,
      'name' => $company,
      'url' => $homeUrl,
      'telephone' => site_phone_display(),
    ],
    'areaServed' => [
      ['@type' => 'City', 'name' => 'Kolkata'],
      ['@type' => 'State', 'name' => 'West Bengal'],
      ['@type' => 'Country', 'name' => 'India'],
    ],
  ], $pageServiceSchema);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if (!empty($pageBaseHref)) : ?>
  <base href="<?php echo htmlspecialchars($pageBaseHref, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endif; ?>
  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="robots" content="<?php echo htmlspecialchars($pageRobots, ENT_QUOTES, 'UTF-8'); ?>">
  <?php
    // Optional Google Search Console HTML-tag verification (set GOOGLE_SITE_VERIFICATION in env / nazora-config.php).
    $nzGscVerification = trim((string) site_env('GOOGLE_SITE_VERIFICATION'));
    if ($nzGscVerification !== '') :
  ?>
  <meta name="google-site-verification" content="<?php echo htmlspecialchars($nzGscVerification, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endif; ?>
  <?php if (!empty($pageCanonical)) : ?>
  <link rel="canonical" href="<?php echo htmlspecialchars($pageCanonical, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:url" content="<?php echo htmlspecialchars($pageCanonical, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endif; ?>
  <meta property="og:site_name" content="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:locale" content="en_IN">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:type" content="<?php echo htmlspecialchars($pageOgType, ENT_QUOTES, 'UTF-8'); ?>">
  <?php if (!empty($pageOgImage)) : ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($pageOgImage, ENT_QUOTES, 'UTF-8'); ?>">
  <meta property="og:image:alt" content="<?php echo htmlspecialchars($pageOgImageAlt, ENT_QUOTES, 'UTF-8'); ?>">
  <?php if ($pageOgImageWidth > 0 && $pageOgImageHeight > 0) : ?>
  <meta property="og:image:width" content="<?php echo $pageOgImageWidth; ?>">
  <meta property="og:image:height" content="<?php echo $pageOgImageHeight; ?>">
  <?php endif; ?>
  <?php endif; ?>
  <meta name="twitter:card" content="<?php echo htmlspecialchars($pageTwitterCard, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
  <?php if (!empty($pageOgImage)) : ?>
  <meta name="twitter:image" content="<?php echo htmlspecialchars($pageOgImage, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($pageOgImageAlt, ENT_QUOTES, 'UTF-8'); ?>">
  <?php endif; ?>

  <link rel="shortcut icon" href="assets/images/logo/nazora-logo.png" type="image/png">
  <link rel="icon" href="assets/images/logo/nazora-logo.png" type="image/png">

  <link rel="preload" href="assets/fonts/lexend-latin-wght.woff2" as="font" type="font/woff2" crossorigin>
  <?php if (!empty($pagePreloadImage)) : ?>
  <link rel="preload" as="image" href="<?php echo htmlspecialchars($pagePreloadImage, ENT_QUOTES, 'UTF-8'); ?>"<?php echo !empty($pagePreloadImage) ? ' fetchpriority="high"' : ''; ?>>
  <?php endif; ?>

  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendor/remixicon/remixicon.css">

  <link rel="stylesheet" href="assets/css/main.css">
  <link rel="stylesheet" href="assets/css/app.min.css">
  <?php if (empty($loadHomePremium)) : ?>
  <link rel="stylesheet" href="assets/css/nazora-home.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-home.css'); ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="assets/css/nazora-theme.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-theme.css'); ?>">
  <link rel="stylesheet" href="assets/css/nazora-tokens.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-tokens.css'); ?>">
  <link rel="stylesheet" href="assets/css/nazora-chrome.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-chrome.css'); ?>">
  <?php if (!empty($loadHomePremium) || !empty($loadPagePremium)) : ?>
  <link rel="stylesheet" href="assets/css/nazora-design-system.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-design-system.css'); ?>">
  <?php endif; ?>
  <?php if (!empty($loadHomePremium)) : ?>
  <link rel="stylesheet" href="assets/css/nazora-home-premium.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-home-premium.css'); ?>">
  <?php endif; ?>
  <?php if (!empty($loadPagePremium)) : ?>
  <link rel="stylesheet" href="assets/css/nazora-pages-premium.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-pages-premium.css'); ?>">
  <?php endif; ?>
  <?php if (!empty($loadBlogAssets)) : ?>
  <link rel="stylesheet" href="assets/css/blog.css">
  <?php endif; ?>
  <!-- Typography last: Lexend hierarchy wins over legacy page overrides -->
  <link rel="stylesheet" href="assets/css/nazora-typography.css?v=<?php echo (int) @filemtime(__DIR__ . '/assets/css/nazora-typography.css'); ?>">
  <?php
    require_once __DIR__ . '/includes/vite_assets.php';
    $nzPremium = vite_entry('src/premium/main.js');
  ?>

  <?php if (!empty($schemaNodes)) : ?>
  <script type="application/ld+json">
  <?php
    echo json_encode([
      '@context' => 'https://schema.org',
      '@graph' => $schemaNodes,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
  ?>
  </script>
  <?php endif; ?>

  <?php if (!empty($pageSchemaMarkup)) : ?>
  <script type="application/ld+json">
  <?php echo $pageSchemaMarkup; ?>
  </script>
  <?php endif; ?>
</head>

<body class="nazora-theme<?php echo ($currentPage === 'index.php' || !empty($loadNazoraHome)) ? ' nazora-home' : ''; ?><?php echo !empty($loadPagePremium) ? ' nazora-page' : ''; ?>">

  <div class="optech-preloader-wrap nz-preloader" id="nz-preloader" aria-hidden="true">
    <div class="nz-preloader-inner">
      <img src="assets/images/logo/nazora-logo.png" alt="" width="140" height="64" class="nz-preloader-logo">
      <div class="nz-preloader-dots" aria-hidden="true">
        <span></span><span></span><span></span>
      </div>
    </div>
  </div>
  <script>
    (function () {
      var el = document.getElementById('nz-preloader');
      if (!el) return;
      var hide = function () {
        el.classList.add('is-done');
        window.setTimeout(function () {
          el.style.display = 'none';
          el.setAttribute('aria-hidden', 'true');
        }, 420);
      };
      if (document.readyState === 'complete') {
        hide();
      } else {
        window.addEventListener('load', hide);
        window.setTimeout(hide, 1800);
      }
    })();
  </script>
  <!-- End preloader -->

  <!-- progress circle -->
  <div class="paginacontainer">
    <div class="progress-wrap">
      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
      </svg>
      <div class="top-arrow">
        <i class="ri-arrow-up-s-line"></i>
      </div>
    </div>
  </div>

  <header class="site-header optech-header-section site-header--menu-right nz-site-header" id="sticky-menu">
    <div class="optech-header-top dark-bg nz-header-top">
      <div class="container">
        <div class="optech-header-info-wrap nz-header-info">
          <div class="optech-header-info">
            <ul>
              <li><i class="ri-map-pin-2-fill"></i>Kestopur, Kolkata, India</li>
            </ul>
          </div>
          <div class="optech-header-info">
            <ul>
              <li><a href="<?php echo site_phone_tel(); ?>"><i class="ri-phone-fill"></i><?php echo site_phone_display(); ?></a></li>
              <li><a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>"><i class="ri-mail-fill"></i><?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="optech-header-bottom p-0 nz-header-bottom">
      <div class="container">
        <div class="header-bottom-border border-color-light nz-header-bar">
          <nav class="navbar site-navbar nz-navbar" aria-label="Primary navigation">
            <div class="brand-logo">
              <a href="./">
                <img src="assets/images/logo/nazora-logo.png" alt="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?> logo" width="140" height="64" decoding="async">
              </a>
            </div>
            <div class="menu-block-wrapper">
              <div class="menu-overlay"></div>
              <nav class="menu-block" id="append-menu-header" aria-label="Main menu">
                <div class="mobile-menu-head">
                  <div class="go-back" role="button" tabindex="0" aria-label="Go back">
                    <i class="ri-arrow-left-s-line" aria-hidden="true"></i>
                  </div>
                  <div class="current-menu-title"></div>
                  <a class="mobile-menu-logo" href="./" aria-label="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?> home">
                    <img src="assets/images/logo/nazora-logo.png" alt="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?> logo" width="140" height="64" decoding="async">
                  </a>
                  <button type="button" class="mobile-menu-close" aria-label="Close menu">&times;</button>
                </div>
                <?php
                  $nzPagesOpen = in_array($currentPage, ['about_us.php', 'team.php', 'careers.php', 'pricing.php', 'service.php', 'service_details.php', 'app_development_details.php', 'software_development_details.php', 'digital_marketing_details.php'], true);
                ?>
                <ul class="site-menu-main">
                  <li class="nav-item<?php echo $currentPage === 'index.php' ? ' is-active' : ''; ?>">
                    <a href="./" class="nav-link-item<?php echo $currentPage === 'index.php' ? ' is-active' : ''; ?>"<?php echo $currentPage === 'index.php' ? ' aria-current="page"' : ''; ?>>Home</a>
                  </li>
                  <li class="nav-item nav-item-has-children<?php echo $nzPagesOpen ? ' is-active' : ''; ?>">
                    <a href="#" class="nav-link-item drop-trigger<?php echo $nzPagesOpen ? ' is-active' : ''; ?>" aria-haspopup="true" aria-expanded="false">Pages <i class="ri-arrow-down-s-fill" aria-hidden="true"></i></a>
                    <ul class="sub-menu" id="submenu-2">
                      <li class="sub-menu--item">
                        <a href="about_us" class="<?php echo $currentPage === 'about_us.php' ? 'is-active' : ''; ?>"><span class="menu-item-text">About Us</span></a>
                      </li>
                      <li class="sub-menu--item">
                        <a href="team" class="<?php echo $currentPage === 'team.php' ? 'is-active' : ''; ?>"><span class="menu-item-text">Our Team</span></a>
                      </li>
                      <li class="sub-menu--item">
                        <a href="careers" class="<?php echo $currentPage === 'careers.php' ? 'is-active' : ''; ?>"><span class="menu-item-text">Careers</span></a>
                      </li>
                      <li class="sub-menu--item">
                        <a href="pricing" class="<?php echo $currentPage === 'pricing.php' ? 'is-active' : ''; ?>"><span class="menu-item-text">Pricing</span></a>
                      </li>
                      <li class="sub-menu--item">
                        <a href="service" class="<?php echo in_array($currentPage, ['service.php', 'service_details.php', 'app_development_details.php', 'software_development_details.php', 'digital_marketing_details.php'], true) ? 'is-active' : ''; ?>"><span class="menu-item-text">Service</span></a>
                      </li>
                    </ul>
                  </li>
                  <li class="nav-item<?php echo $currentPage === 'contact.php' ? ' is-active' : ''; ?>">
                    <a class="nav-link-item<?php echo $currentPage === 'contact.php' ? ' is-active' : ''; ?>" href="contact"<?php echo $currentPage === 'contact.php' ? ' aria-current="page"' : ''; ?>>Contact</a>
                  </li>
                </ul>
                <div class="nz-mobile-menu-foot">
                  <a class="nz-mobile-cta" href="contact">Get a Quote</a>
                  <div class="nz-mobile-actions">
                    <a class="nz-mobile-action nz-mobile-wa" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">
                      <i class="ri-whatsapp-fill" aria-hidden="true"></i>
                      <span>WhatsApp</span>
                    </a>
                    <a class="nz-mobile-action nz-mobile-call" href="<?php echo site_phone_tel(); ?>">
                      <i class="ri-phone-fill" aria-hidden="true"></i>
                      <span>Call</span>
                    </a>
                  </div>
                  <p class="nz-mobile-loc">
                    <i class="ri-map-pin-2-fill" aria-hidden="true"></i>
                    Kestopur, Kolkata
                  </p>
                </div>
              </nav>
            </div>
            <div class="nz-header-actions">
              <a class="nz-header-btn d-none d-lg-inline-flex" href="contact">Get a Quote</a>
              <button type="button" class="mobile-menu-trigger nz-menu-btn d-lg-none" aria-label="Open navigation" aria-expanded="false" aria-controls="append-menu-header">
                <span class="nz-burger" aria-hidden="true"><span></span><span></span><span></span></span>
              </button>
            </div>
          </nav>
        </div>

      </div>
    </div>

  </header>

  <div class="optech-sidemenu-wraper nz-sidemenu">
    <div class="optech-sidemenu-column">
      <div class="optech-sidemenu-body">
        <div class="optech-sidemenu-logo">
          <a href="./"><img src="assets/images/logo/nazora-logo.png" alt="<?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?> logo" width="140" height="64" loading="lazy" decoding="async"></a>
        </div>
        <p><?php echo htmlspecialchars($company, ENT_QUOTES, 'UTF-8'); ?> helps businesses build websites, mobile apps, and software products with practical support, clear delivery, and a modern digital approach.</p>
        <div class="optech-social-icon-box style-two nz-side-social">
          <ul>
            <li>
              <a href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
                <i class="ri-whatsapp-fill"></i>
              </a>
            </li>
            <li>
              <a href="<?php echo site_phone_tel(); ?>" aria-label="Call Nazora Tech">
                <i class="ri-phone-fill"></i>
              </a>
            </li>
            <li>
              <a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Email Nazora Tech">
                <i class="ri-mail-fill"></i>
              </a>
            </li>
          </ul>
        </div>
        <div class="optech-contact-info-wrap nz-side-contact">
          <div class="optech-contact-info">
            <i class="ri-map-pin-2-fill"></i>
            <p class="nz-side-heading">Address</p>
            <p>Kestopur, Kolkata, India</p>
          </div>
          <div class="optech-contact-info">
            <i class="ri-mail-fill"></i>
            <p class="nz-side-heading">Contact</p>
            <a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="<?php echo site_phone_tel(); ?>"><?php echo site_phone_display(); ?></a>
          </div>
        </div>
      </div>
      <span class="optech-sidemenu-close" aria-label="Close menu">
        <i class="ri-close-line"></i>
      </span>
    </div>
    <div class="offcanvas-overlay"></div>
  </div>

  <div class="offcanves-menu"></div>

  <!-- End sidebar -->
