<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Services', 'url' => site_url('service')],
  ['name' => 'App Development', 'url' => site_url('app_development_details')],
];
$pageServiceSchema = [
  'name' => 'Mobile App Development',
  'serviceType' => 'App Development',
  'url' => site_url('app_development_details'),
  'description' => 'Android and iOS app development in Kolkata by Nazora Tech, ' . nz_pricing_from_text('app') . '.',
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => (string) ((int) nz_pricing_from('app')['price']), 'url' => site_url('pricing')],
];
include 'header.php';
$nzSvcActive = 'app';
$nzSvcSideTitle = 'Need an app quote?';
$nzSvcSideCopy = 'Share the screens and goals for version one. App packages ' . nz_pricing_from_text('app') . '.';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Mobile App Development in Kolkata</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li><a href="service">Service</a></li>
          <li aria-current="page">App Development</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad">
    <div class="container nz-p-detail-grid">
      <div>
        <div class="nz-p-block" data-nz-animate="fade-up">
          <p class="nz-p-eyebrow">App development</p>
          <h2>Mobile App Development Company in Kolkata</h2>
          <p>Turn booking, customer service, or field workflows into a focused mobile app with <?php echo htmlspecialchars(site_company_name(), ENT_QUOTES, 'UTF-8'); ?>. From Kestopur, Kolkata, we build practical Android and iOS apps for businesses across Salt Lake, New Town, West Bengal, and India.</p>
          <p>Start lean with a focused Android release and expand into accounts, push alerts, admin panels, and payments as usage grows. Review <a href="pricing#app">app packages <?php echo htmlspecialchars(nz_pricing_from_text('app'), ENT_QUOTES, 'UTF-8'); ?></a>.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="contact">Get a Free Quote</a>
            <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss Your Project</a>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Business problems we solve</h2>
          <div class="nz-p-prob">
            <article><h3>Phone queue bottlenecks</h3><p>Let customers view services and submit booking requests directly from the app.</p></article>
            <article><h3>Clunky mobile browser forms</h3><p>Give repeat users saved profiles, quick re-orders, and push notifications.</p></article>
            <article><h3>No central staff control</h3><p>Pair the app with a web admin panel so your team can review requests.</p></article>
            <article><h3>Overbuilt first versions</h3><p>Scope essential screens first so you launch faster and test real demand.</p></article>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Mobile app services offered</h2>
          <ul class="nz-p-checks">
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Website to Android App (<?php echo nz_pricing_format((int) nz_pricing_get('app-webview')['price']); ?>)</strong> — WebView app with icon, splash and store submission help.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Basic Android App (<?php echo nz_pricing_format((int) nz_pricing_get('app-basic')['price']); ?>)</strong> — up to 5 screens, login, API and push notifications.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Business / Cross-platform</strong> — from <?php echo nz_pricing_format((int) nz_pricing_get('app-business')['price']); ?> with backend, admin and dual-store options.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>UI/UX prototyping</strong> — screen flows reviewed before heavy engineering.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Backend API &amp; admin sync</strong> — connect cleanly to dashboards and databases.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Store submission &amp; after-launch care</strong> — checklist guidance and post-release support.</span></li>
          </ul>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Technology stack</h2>
          <div class="nz-p-pills">
            <span>Flutter</span><span>React Native</span><span>Android &amp; iOS</span><span>REST APIs</span><span>PHP Backend</span><span>MySQL</span><span>Push Notifications</span>
          </div>
        </div>
      </div>
      <?php include __DIR__ . '/includes/nz_service_sidebar.php'; ?>
    </div>
  </section>

  <section class="nz-p-pad-sm">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Ready to plan your first app release?</h2>
          <p>Share your screen list and we will recommend the right starting tier and timeline.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Request a Quote</a>
          <a class="nz-btn nz-btn-outline-light" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
