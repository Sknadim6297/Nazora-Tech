<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Services', 'url' => site_url('service')],
  ['name' => 'Website Design and Development', 'url' => site_url('service_details')],
];
$pageServiceSchema = [
  'name' => 'Website Design and Development',
  'serviceType' => 'Website Development',
  'url' => site_url('service_details'),
  'description' => 'Responsive, SEO-ready business websites built in Kolkata by Nazora Tech, ' . nz_pricing_from_text('website') . '.',
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => (string) ((int) nz_pricing_from('website')['price']), 'url' => site_url('pricing')],
];
include 'header.php';
$nzSvcActive = 'website';
$nzSvcSideTitle = 'Need a website quote?';
$nzSvcSideCopy = 'Share your page list and goals for a clear scope. Website packages ' . nz_pricing_from_text('website') . '.';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Website Design and Development in Kolkata</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li><a href="service">Service</a></li>
          <li aria-current="page">Website Design and Development</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad">
    <div class="container nz-p-detail-grid">
      <div>
        <div class="nz-p-block" data-nz-animate="fade-up">
          <p class="nz-p-eyebrow">Website development</p>
          <h2>Website Development Company in Kolkata &amp; Affordable Developer in Kestopur</h2>
          <p>Your website is often the first place a customer checks before calling or requesting a quote. At <?php echo htmlspecialchars(site_company_name(), ENT_QUOTES, 'UTF-8'); ?> in Kestopur, Kolkata, we build business websites for startups, local service firms, and growing teams across Salt Lake, New Town, West Bengal, and India.</p>
          <p>Whether you need an affordable starter site or a multi-page corporate site with admin controls, we build fast pages structured for search engines and phone visitors. Compare <a href="pricing#website">website packages <?php echo htmlspecialchars(nz_pricing_from_text('website'), ENT_QUOTES, 'UTF-8'); ?></a>.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="contact">Get a Free Quote</a>
            <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss Your Project</a>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Business problems we solve</h2>
          <p>Many local businesses come to us with a site that looks fine on a laptop but quietly loses enquiries on phones and search.</p>
          <div class="nz-p-prob">
            <article><h3>Slow mobile pages</h3><p>Uncompressed images and bloated scripts push visitors away before the quote form loads.</p></article>
            <article><h3>Hidden call &amp; quote paths</h3><p>Visitors should not hunt for your phone number, WhatsApp link, or enquiry form.</p></article>
            <article><h3>Weak local search structure</h3><p>Generic titles and missing metadata make it harder for Kolkata customers to find you.</p></article>
            <article><h3>Hard-to-edit content</h3><p>Waiting days to update services or pricing slows marketing and sales.</p></article>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Website services offered</h2>
          <p>Every project starts with a written scope matched to your pages, enquiry flow, and budget.</p>
          <ul class="nz-p-checks">
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Business &amp; corporate websites</strong> — clear service pages and fast mobile layouts <?php echo htmlspecialchars(nz_pricing_from_text('website'), ENT_QUOTES, 'UTF-8'); ?>.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>High-converting landing pages</strong> — focused pages for ads and local lead campaigns.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Redesign &amp; speed fixes</strong> — replace slow templates without losing key URLs.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Admin &amp; dynamic sections</strong> — manage content without touching code.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>WhatsApp, call &amp; payment flows</strong> — direct quote capture where needed.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Technical SEO readiness</strong> — clean URLs, sitemap, Schema.org, WebP media.</span></li>
          </ul>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Technology stack</h2>
          <div class="nz-p-pills">
            <span>HTML5</span><span>CSS3 &amp; Bootstrap</span><span>JavaScript</span><span>PHP 8</span><span>MySQL</span><span>Technical SEO</span><span>WebP</span>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Website development FAQs</h2>
          <div class="faq-accordion init-wrap">
            <div class="faq-item open">
              <h3 class="init-header">What is included in the Starter Website package?</h3>
              <div class="init-body"><p>Starter Website (<?php echo nz_pricing_format((int) nz_pricing_get('web-starter')['price']); ?>) covers up to 5 pages, mobile responsive design, modern UI, contact &amp; WhatsApp integration, basic SEO, free SSL, and 5 minor website updates. See full packages on our <a href="pricing#website">pricing page</a>.</p></div>
            </div>
            <div class="faq-item">
              <h3 class="init-header">Can I discuss my project with your Kolkata team?</h3>
              <div class="init-body"><p>Yes. We work from Kestopur, Kolkata and support businesses across Salt Lake, New Town, West Bengal, and remote teams across India by call, WhatsApp, or scheduled meeting.</p></div>
            </div>
            <div class="faq-item">
              <h3 class="init-header">Do you support updates after launch?</h3>
              <div class="init-body"><p>Yes. We provide ongoing maintenance, speed checks, and content updates under monthly care plans or scoped change requests.</p></div>
            </div>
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
          <h2>Ready to launch your website in Kolkata?</h2>
          <p>Compare <a href="pricing#website" style="color:#fff;text-decoration:underline">website packages <?php echo htmlspecialchars(nz_pricing_from_text('website'), ENT_QUOTES, 'UTF-8'); ?></a> or send your requirements for a tailored quote.</p>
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
