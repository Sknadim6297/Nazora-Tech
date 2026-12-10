<?php
http_response_code(404);
require_once __DIR__ . '/includes/site_config.php';

$pageTitle = 'Page Not Found (404) | ' . site_company_name();
$pageDescription = 'The requested page could not be found on ' . site_company_name() . '.';
$pageRobots = 'noindex, nofollow';
$pageCanonical = '';
$pageBaseHref = site_base_path() . '/';
$loadPagePremium = true;
include 'header.php';
?>

<main class="nz-page nz-error-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Page Not Found</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">404</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad nz-error-hero">
    <div class="container">
      <div class="nz-error-panel" data-nz-animate="fade-up">
        <div class="nz-error-mark" aria-hidden="true">
          <svg viewBox="0 0 120 72" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="nz-error-ring" d="M8 36c12-22 36-30 52-30s40 8 52 30c-12 22-36 30-52 30S20 58 8 36Z" stroke="currentColor" stroke-width="2.5"/>
            <circle class="nz-error-pupil" cx="60" cy="36" r="10" fill="currentColor"/>
          </svg>
        </div>
        <p class="nz-p-eyebrow">404 Error</p>
        <h2 class="nz-p-title">This page could not be found</h2>
        <p class="nz-p-lead">The page may have moved or the address may have a typo. Continue with one of the links below.</p>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="./">Back to Home</a>
          <a class="nz-btn nz-btn-outline" href="service">Services</a>
          <a class="nz-btn nz-btn-outline" href="pricing">Pricing</a>
          <a class="nz-btn nz-btn-outline" href="contact">Contact</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
