<?php
require_once __DIR__ . '/includes/careers_app.php';
$jobs = careers_published();
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Careers', 'url' => site_url('careers')],
];
include 'header.php';
$applyMail = 'mailto:' . rawurlencode(site_contact_email()) . '?subject=' . rawurlencode('Career enquiry — Nazora Tech');
?>

<main class="nz-page nz-careers-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Careers at Nazora Tech</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Careers</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero nz-p-pad-sm">
    <div class="container">
      <div class="nz-p-hero-grid">
        <div data-nz-animate="fade-up">
          <p class="nz-p-eyebrow">We're hiring</p>
          <h2 class="nz-p-title">Build with a Kolkata product team</h2>
          <p class="nz-p-lead">Join a studio shipping websites, apps, software, and AI automation for real businesses. We value clear communication, craft, and ownership.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="#open-roles">View open roles</a>
            <a class="nz-btn nz-btn-outline" href="<?php echo htmlspecialchars($applyMail, ENT_QUOTES, 'UTF-8'); ?>">Email your CV</a>
          </div>
        </div>
        <ul class="nz-p-trust" data-nz-stagger>
          <li>
            <i data-lucide="users" aria-hidden="true"></i>
            <div><strong>Small senior team</strong><span>Work directly with founders and clients.</span></div>
          </li>
          <li>
            <i data-lucide="briefcase" aria-hidden="true"></i>
            <div><strong>Real delivery work</strong><span>Ship production websites, apps, and software.</span></div>
          </li>
          <li>
            <i data-lucide="map-pin" aria-hidden="true"></i>
            <div><strong>Kestopur base</strong><span>Kolkata-first with remote-friendly collaboration.</span></div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section class="nz-p-pad" id="open-roles">
    <div class="container">
      <div class="nz-p-head is-center" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Open roles</p>
        <h2 class="nz-p-title">Current opportunities</h2>
      </div>

      <?php if (!$jobs) : ?>
        <div class="nz-careers-empty" data-nz-animate="fade-up">
          <p class="nz-p-lead">No open roles right now — send your profile and we will keep you in mind.</p>
          <a class="nz-btn nz-btn-accent" href="<?php echo htmlspecialchars($applyMail, ENT_QUOTES, 'UTF-8'); ?>">Email your CV</a>
        </div>
      <?php else : ?>
        <div class="nz-careers-grid" data-nz-stagger>
          <?php foreach ($jobs as $job) : ?>
            <article class="nz-job-card">
              <span class="nz-job-tag"><?php echo htmlspecialchars($job['employment_type'], ENT_QUOTES, 'UTF-8'); ?></span>
              <h3><?php echo htmlspecialchars($job['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <p><?php echo htmlspecialchars($job['description'], ENT_QUOTES, 'UTF-8'); ?></p>
              <ul>
                <?php if (!empty($job['location'])) : ?>
                  <li><i data-lucide="map-pin" aria-hidden="true"></i><?php echo htmlspecialchars($job['location'], ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endif; ?>
                <?php if (!empty($job['experience'])) : ?>
                  <li><i data-lucide="shield-check" aria-hidden="true"></i><?php echo htmlspecialchars($job['experience'], ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endif; ?>
              </ul>
              <a class="nz-btn nz-btn-accent" href="<?php echo htmlspecialchars(careers_apply_href((string) ($job['apply_url'] ?? 'contact')), ENT_QUOTES, 'UTF-8'); ?>">Apply now</a>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container">
      <div class="nz-page-cta" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Open application</p>
        <h2 class="nz-p-title">Don't see the right role?</h2>
        <p class="nz-p-lead">Send your profile anyway — we hire for attitude, communication, and growth potential.</p>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="<?php echo htmlspecialchars($applyMail, ENT_QUOTES, 'UTF-8'); ?>">Email your CV</a>
          <a class="nz-btn nz-btn-outline" href="team">Meet the team</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
