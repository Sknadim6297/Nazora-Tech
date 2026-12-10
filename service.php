<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Services', 'url' => site_url('service')],
];
include 'header.php';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Web, App &amp; Software Services in Kolkata</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Our Services</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container nz-p-hero-grid">
      <div>
        <p class="nz-p-eyebrow" data-nz-animate="fade-up">What we offer</p>
        <h2 class="nz-p-title" data-nz-animate="fade-up">Digital products built for businesses that want a clear result</h2>
        <p class="nz-p-lead" data-nz-animate="fade-up">Nazora Tech designs and builds websites, mobile apps, business software, and automation from Kestopur, Kolkata — serving Salt Lake, New Town, West Bengal, and teams across India. Review <a href="pricing">starting pricing</a> before you enquire.</p>
        <div class="nz-p-actions" data-nz-animate="fade-up">
          <a class="nz-btn nz-btn-accent" href="contact">Get a free quote</a>
          <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss on WhatsApp</a>
        </div>
      </div>
      <ul class="nz-p-trust" data-nz-stagger="li">
        <li><i data-lucide="file-text" aria-hidden="true"></i><div><strong>A written scope</strong><span>Goals, pages or features, timeline, and price before work starts.</span></div></li>
        <li><i data-lucide="message-circle" aria-hidden="true"></i><div><strong>Visible progress</strong><span>Regular updates so you can review the work while it is being built.</span></div></li>
        <li><i data-lucide="shield-check" aria-hidden="true"></i><div><strong>Launch and aftercare</strong><span>Testing before go-live, then practical support once the product is in use.</span></div></li>
      </ul>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Services</p>
        <h2 class="nz-p-title">Six ways we help a business grow online</h2>
        <p class="nz-p-lead">Pick one service or combine them. A new website often sits beside an app, a dashboard, or an automation that handles the leads that website brings in.</p>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><rect x="28" y="28" width="144" height="94" rx="10" stroke="#fff" stroke-width="2"/><path d="M28 48h144" stroke="#fff" stroke-width="2"/><rect x="42" y="62" width="70" height="8" rx="4" fill="#c41e3a" opacity=".7"/><rect x="42" y="78" width="100" height="6" rx="3" fill="#fff" opacity=".35"/><rect x="42" y="92" width="84" height="6" rx="3" fill="#fff" opacity=".25"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>Website Design &amp; Development</h3>
          <p>Business sites that explain your offer and bring enquiries — from an affordable website developer in Kestopur and Kolkata.</p>
          <ul>
            <li>Corporate sites, landing pages, and redesigns</li>
            <li>Mobile-friendly layout and clear calls to action</li>
            <li>SEO-ready structure for search and sharing</li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="service_details">View website services</a>
        </div>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><rect x="70" y="18" width="60" height="114" rx="12" stroke="#fff" stroke-width="2"/><rect x="82" y="36" width="36" height="70" rx="6" fill="#fff" opacity=".15"/><circle cx="100" cy="118" r="5" fill="#c41e3a"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>App Development</h3>
          <p>Android and iOS apps with a clean user flow, secure backend, and room to scale after the first release.</p>
          <ul>
            <li>Customer apps and internal team apps</li>
            <li>Accounts, notifications, and admin control</li>
            <li>Packages <?php echo htmlspecialchars(nz_pricing_from_text('app'), ENT_QUOTES, 'UTF-8'); ?></li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="app_development_details">View app services</a>
        </div>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><rect x="30" y="40" width="50" height="70" rx="8" stroke="#fff" stroke-width="2"/><rect x="92" y="28" width="50" height="82" rx="8" stroke="#fff" stroke-width="2"/><rect x="154" y="52" width="30" height="58" rx="8" fill="#c41e3a" opacity=".75"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>Software Solutions</h3>
          <p>Custom software for Salt Lake, New Town, and Kolkata teams replacing scattered sheets with one tool.</p>
          <ul>
            <li>CRM, ERP, and operations dashboards</li>
            <li>Role-based access for your team</li>
            <li>Packages <?php echo htmlspecialchars(nz_pricing_from_text('software'), ENT_QUOTES, 'UTF-8'); ?></li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="software_development_details">View software services</a>
        </div>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><path d="M40 100l30-40 28 22 36-48 26 30" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="160" cy="64" r="8" fill="#c41e3a"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>Digital Marketing</h3>
          <p>Local SEO and campaign support that brings qualified Kolkata and West Bengal visitors to a conversion-ready site.</p>
          <ul>
            <li>SEO setup and on-page improvements</li>
            <li>Content direction for services and locations</li>
            <li>Campaign support for qualified leads</li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="digital_marketing_details">View marketing services</a>
        </div>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><rect x="48" y="36" width="104" height="78" rx="14" stroke="#fff" stroke-width="2"/><circle cx="84" cy="75" r="14" stroke="#c41e3a" stroke-width="2"/><path d="M110 60h28M110 75h22M110 90h26" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>AI Automation</h3>
          <p>Practical automation for repetitive work around lead handling, replies, and internal handoffs.</p>
          <ul>
            <li>Lead capture and follow-up flows</li>
            <li>Chat and enquiry routing</li>
            <li>Simple process automation for daily tasks</li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="contact">Discuss automation</a>
        </div>
      </div>

      <div class="nz-p-svc-band" data-nz-animate="fade-up">
        <div class="nz-p-svc-visual" aria-hidden="true">
          <svg viewBox="0 0 200 150" fill="none"><circle cx="100" cy="75" r="36" stroke="#fff" stroke-width="2"/><path d="M100 52v23l14 10" stroke="#c41e3a" stroke-width="2.5" stroke-linecap="round"/><path d="M148 75h18M34 75h18M100 27v18M100 105v18" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <div class="nz-p-svc-copy">
          <h3>Maintenance &amp; Support</h3>
          <p>Care after launch so the website, app, or software stays secure, fast, and useful.</p>
          <ul>
            <li>Updates, backups, and security checks</li>
            <li>Small improvements after go-live</li>
            <li>A direct line when something needs attention</li>
          </ul>
          <a class="nz-btn nz-btn-primary" href="contact">Get support</a>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container nz-p-split">
      <div>
        <p class="nz-p-eyebrow" data-nz-animate="fade-up">Who this is for</p>
        <h2 class="nz-p-title" data-nz-animate="fade-up">Startups and established teams that need a working product</h2>
        <p class="nz-p-lead" data-nz-animate="fade-up">A first company website, a customer app, or an internal system that no longer fits the way the team works. If you can describe the result, we can shape the first version and the path after launch.</p>
        <div class="nz-p-actions" data-nz-animate="fade-up">
          <a class="nz-btn nz-btn-accent" href="contact">Talk to Nazora Tech</a>
          <a class="nz-btn nz-btn-outline" href="pricing">Compare pricing</a>
        </div>
      </div>
      <div class="nz-p-values" data-nz-stagger=".nz-p-value">
        <article class="nz-p-value"><span class="nz-p-value-icon" aria-hidden="true"><i data-lucide="rocket"></i></span><div><h3>New businesses</h3><p>A website or app that explains the offer and collects enquiries from day one.</p></div></article>
        <article class="nz-p-value"><span class="nz-p-value-icon" aria-hidden="true"><i data-lucide="users"></i></span><div><h3>Growing teams</h3><p>Software that replaces manual tracking, scattered files, and repeated follow-ups.</p></div></article>
        <article class="nz-p-value"><span class="nz-p-value-icon" aria-hidden="true"><i data-lucide="wrench"></i></span><div><h3>Existing products</h3><p>A redesign, a faster site, or support that keeps the current system reliable.</p></div></article>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Ready to start your project?</h2>
          <p>Tell us what you need. We will share a clear plan, a timeline range, and the right next step.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Get a free quote</a>
          <a class="nz-btn nz-btn-outline-light" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>

<?php include 'footer.php'; ?>
