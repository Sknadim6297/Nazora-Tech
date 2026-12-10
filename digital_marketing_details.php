<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Services', 'url' => site_url('service')],
  ['name' => 'Digital Marketing & SEO', 'url' => site_url('digital_marketing_details')],
];
$pageServiceSchema = [
  'name' => 'Digital Marketing & SEO',
  'serviceType' => 'Digital Marketing and Search Engine Optimization',
  'url' => site_url('digital_marketing_details'),
  'description' => 'Local SEO, Google Ads, Meta campaigns and search visibility in Kolkata by Nazora Tech, ' . nz_pricing_from_text('marketing') . '.',
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => (string) ((int) nz_pricing_from('marketing')['price']), 'url' => site_url('pricing')],
];
include 'header.php';
$nzSvcActive = 'marketing';
$nzSvcSideTitle = 'Need marketing support?';
$nzSvcSideCopy = 'Tell us your service area and offer. Marketing ' . nz_pricing_from_text('marketing') . '.';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Digital Marketing &amp; SEO in Kolkata</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li><a href="service">Service</a></li>
          <li aria-current="page">Digital Marketing &amp; SEO</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad">
    <div class="container nz-p-detail-grid">
      <div>
        <div class="nz-p-block" data-nz-animate="fade-up">
          <p class="nz-p-eyebrow">Digital marketing</p>
          <h2>Local SEO, Paid Campaigns &amp; AI Lead Automation in Kolkata</h2>
          <p>Having a website is only half the job — local customers also need to find your services and reach you easily. <?php echo htmlspecialchars(site_company_name(), ENT_QUOTES, 'UTF-8'); ?> helps businesses in Kestopur, Salt Lake, New Town, Kolkata, and West Bengal turn search visibility and ad clicks into qualified enquiries.</p>
          <p>We pair clean technical SEO and landing page fixes with Google Ads, Meta campaigns, and practical automation for faster lead handling. Compare <a href="pricing#marketing">marketing packages <?php echo htmlspecialchars(nz_pricing_from_text('marketing'), ENT_QUOTES, 'UTF-8'); ?></a> or see how our <a href="service_details">website builds</a> prepare pages for search.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="contact">Get a Free Quote</a>
            <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss Your Project</a>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Business problems we solve</h2>
          <div class="nz-p-prob">
            <article><h3>Invisible local search presence</h3><p>Service pages and metadata that help nearby customers discover you.</p></article>
            <article><h3>Ads without a conversion path</h3><p>Landing pages and forms built to capture the click, not waste it.</p></article>
            <article><h3>Slow enquiry follow-up</h3><p>Routing and reminders so leads get a timely response.</p></article>
            <article><h3>Unclear reporting</h3><p>Simple visibility into what drives calls, forms, and WhatsApp chats.</p></article>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Marketing services offered</h2>
          <ul class="nz-p-checks">
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Local SEO setup</strong> — titles, content direction, and technical foundations.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>On-page improvements</strong> — clearer service and location pages.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Google &amp; Meta campaign support</strong> — aligned with conversion-ready pages.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Lead capture flows</strong> — forms, WhatsApp, and call paths that stay visible.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>AI lead handling support</strong> — practical routing for repetitive follow-ups.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Monthly guidance</strong> — priorities that match your budget and capacity.</span></li>
          </ul>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>How we work with your website</h2>
          <p>Marketing works best when the product can convert. We coordinate SEO and campaigns with our <a href="service_details">website development</a> work so pages, speed, and enquiry paths stay aligned.</p>
        </div>
      </div>
      <?php include __DIR__ . '/includes/nz_service_sidebar.php'; ?>
    </div>
  </section>

  <section class="nz-p-pad-sm">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Ready to turn visibility into qualified enquiries?</h2>
          <p>Share your services and target areas — we will recommend a practical starting plan.</p>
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
