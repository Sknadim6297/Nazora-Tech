<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Services', 'url' => site_url('service')],
  ['name' => 'Custom Software Development', 'url' => site_url('software_development_details')],
];
$pageServiceSchema = [
  'name' => 'Custom Software Development',
  'serviceType' => 'Custom Business Software Development',
  'url' => site_url('software_development_details'),
  'description' => 'Custom CRM, ERP and business software built in Kolkata by Nazora Tech, ' . nz_pricing_from_text('software') . '.',
  'offers' => ['@type' => 'Offer', 'priceCurrency' => 'INR', 'price' => (string) ((int) nz_pricing_from('software')['price']), 'url' => site_url('pricing')],
];
include 'header.php';
$nzSvcActive = 'software';
$nzSvcSideTitle = 'Need software scoped?';
$nzSvcSideCopy = 'Tell us the workflows you want to replace. Software ' . nz_pricing_from_text('software') . '.';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Custom Software Development in Kolkata</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li><a href="service">Service</a></li>
          <li aria-current="page">Custom Software Development</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad">
    <div class="container nz-p-detail-grid">
      <div>
        <div class="nz-p-block" data-nz-animate="fade-up">
          <p class="nz-p-eyebrow">Software solutions</p>
          <h2>Custom Software &amp; AI Automation Services for Kolkata &amp; Salt Lake Businesses</h2>
          <p>When off-the-shelf tools force messy workarounds or duplicate spreadsheets, custom software saves hours every week. <?php echo htmlspecialchars(site_company_name(), ENT_QUOTES, 'UTF-8'); ?> builds software for teams across Salt Lake, Sector V, New Town, Kestopur, and West Bengal.</p>
          <p>From billing and customer ledgers to role-based CRM portals and workflow automation, every module is scoped around how your business works. View <a href="pricing#software">software packages <?php echo htmlspecialchars(nz_pricing_from_text('software'), ENT_QUOTES, 'UTF-8'); ?></a>.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="contact">Get a Free Quote</a>
            <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss Your Project</a>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Business problems we solve</h2>
          <div class="nz-p-prob">
            <article><h3>Scattered spreadsheets</h3><p>Replace fragile file sharing with one system your team can trust.</p></article>
            <article><h3>Manual follow-ups</h3><p>Route leads, reminders, and handoffs so nothing sits unattended.</p></article>
            <article><h3>No role-based access</h3><p>Give each role the screens they need without exposing everything.</p></article>
            <article><h3>Reporting gaps</h3><p>Surface revenue, workload, and status in dashboards leadership can act on.</p></article>
          </div>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Software services offered</h2>
          <ul class="nz-p-checks">
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>CRM &amp; enquiry systems</strong> — capture, assign, and track leads in one place.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Billing &amp; operations tools</strong> — invoices, ledgers, and day-to-day workflows.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Internal dashboards</strong> — role-based views for managers and staff.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>Integrations</strong> — WhatsApp, payments, and existing tools where useful.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>AI automation</strong> — practical enquiry sorting and notification flows.</span></li>
            <li><i data-lucide="check" aria-hidden="true"></i><span><strong>After-launch support</strong> — fixes, training, and iterative improvements.</span></li>
          </ul>
        </div>

        <div class="nz-p-block" data-nz-animate="fade-up">
          <h2>Technology stack</h2>
          <div class="nz-p-pills">
            <span>PHP 8</span><span>MySQL</span><span>REST APIs</span><span>JavaScript</span><span>Secure Auth</span><span>Reporting</span><span>Cloud hosting</span>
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
          <h2>Ready to replace manual work with software that fits?</h2>
          <p>Share your current process and we will outline a first module, timeline, and estimate.</p>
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
