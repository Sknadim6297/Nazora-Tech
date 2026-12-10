<?php
require_once __DIR__ . '/includes/site_config.php';
require_once __DIR__ . '/includes/pricing_catalog.php';

$loadPagePremium = true;
$pageTitle = 'FAQ | ' . site_company_name();
$pageDescription = 'Answers about Nazora Tech services, pricing, timelines, support, and working with our Kolkata team.';
$pageCanonical = site_seo_url('faq');
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'FAQ', 'url' => site_url('faq')],
];
include 'header.php';

$webFrom = nz_pricing_from_text('website');
$appFrom = nz_pricing_from_text('app');
$softFrom = nz_pricing_from_text('software');

$faqs = [
  [
    'q' => 'Who is Nazora Tech?',
    'a' => 'Nazora Tech is an independent website, app and software development company based in Kestopur, Kolkata, West Bengal. We help businesses across India with websites, mobile apps, custom software, digital marketing, and AI automation.',
  ],
  [
    'q' => 'Do you build custom websites and business apps?',
    'a' => 'Yes. We build custom websites, mobile apps, and internal software systems that match your goals and budget. Explore packages on our pricing page, then request a quote for a scoped proposal.',
  ],
  [
    'q' => 'What do projects typically start from?',
    'a' => 'Published starting points are websites ' . $webFrom . ', apps ' . $appFrom . ', and software ' . $softFrom . '. Final pricing depends on scope and is confirmed in a written quotation.',
  ],
  [
    'q' => 'Can I request AI automation for lead handling or workflow support?',
    'a' => 'Yes. We can design simple automation flows, chat support workflows, and process improvements to save time. Share your current process on the contact form and we will recommend a practical first version.',
  ],
  [
    'q' => 'How quickly can you start a project?',
    'a' => 'After the consultation, we typically move quickly into planning and share the best next steps without delay. Timeline depends on package complexity and current delivery queue.',
  ],
  [
    'q' => 'Do you provide support after launch?',
    'a' => 'Yes. We offer support, maintenance, and practical guidance so the solution continues to perform after delivery. Maintenance and SEO retainers are listed in the pricing catalog.',
  ],
  [
    'q' => 'Where can I see previous work?',
    'a' => 'Browse case studies and sample projects on the dedicated portfolio page. Projects are not listed across other marketing pages so the portfolio stays the single source for work examples.',
  ],
];
?>

<main class="nz-page nz-faq-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Frequently Asked Questions</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">FAQ</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-pad">
    <div class="container nz-faq-wrap">
      <div class="nz-p-head is-center" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">FAQ</p>
        <h2 class="nz-p-title">Clear answers before you enquire</h2>
        <p class="nz-p-lead">Service scope, starting prices from our catalog, timelines, and support — in one place.</p>
      </div>

      <div class="faq-accordion init-wrap nz-faq-list" data-nz-animate="fade-up">
        <?php foreach ($faqs as $i => $item) : ?>
          <div class="faq-item<?php echo $i === 0 ? ' open' : ''; ?>">
            <h3 class="init-header"><?php echo htmlspecialchars($item['q'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="init-body"><p><?php echo htmlspecialchars($item['a'], ENT_QUOTES, 'UTF-8'); ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="nz-page-cta" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Still deciding</p>
        <h2 class="nz-p-title">Need a scoped recommendation?</h2>
        <p class="nz-p-lead">Compare packages or send a short brief — we will map the first version and timeline.</p>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Contact us</a>
          <a class="nz-btn nz-btn-outline" href="pricing">View pricing</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
