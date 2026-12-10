<?php
require_once __DIR__ . '/includes/portfolio_app.php';
require_once __DIR__ . '/includes/pricing_catalog.php';

$loadPagePremium = true;
$activeCategory = trim((string) ($_GET['category'] ?? ''));
if ($activeCategory !== '' && !in_array($activeCategory, portfolio_categories(), true)) {
    $activeCategory = '';
}
$projects = portfolio_published($activeCategory !== '' ? $activeCategory : null);

$pageBreadcrumbs = [
    ['name' => 'Home', 'url' => site_url('')],
    ['name' => 'Portfolio', 'url' => site_url('portfolio')],
];

if ($activeCategory !== '') {
    $pageRobots = 'noindex, follow';
}

$pageOgImage = site_url('assets/images/projects/rg-logistic.png');
$pageOgImageAlt = 'RC Logistics website homepage built by ' . site_company_name();
$pageOgImageWidth = 1314;
$pageOgImageHeight = 634;

include 'header.php';
?>

<main class="nz-page nz-portfolio-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Nazora Tech Portfolio</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Portfolio</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container">
      <div class="nz-pf-hero" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Selected work</p>
        <h2 class="nz-p-title">Websites, apps, software and brand marks</h2>
        <p class="nz-p-lead">Live client work and clearly labelled sample case studies from our Kolkata team. Each project opens a short story of the problem, the build, and what was delivered.</p>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-pf-filters" data-nz-animate="fade-up">
        <a class="<?php echo $activeCategory === '' ? 'is-active' : ''; ?>" href="portfolio">All</a>
        <?php foreach (portfolio_categories() as $category) : ?>
          <a class="<?php echo $activeCategory === $category ? 'is-active' : ''; ?>" href="portfolio?category=<?php echo rawurlencode($category); ?>"><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endforeach; ?>
      </div>

      <?php if (!$projects) : ?>
        <p class="nz-p-lead" data-nz-animate="fade-up">Projects in this category will appear here once they are published.</p>
      <?php else : ?>
        <div class="nz-pf-editorial" data-nz-stagger=".nz-pf-item" data-nz-animate="rise">
          <?php foreach ($projects as $idx => $project) :
              $imgPath = (string) ($project['image'] ?? '');
              $webpPath = portfolio_webp_path($imgPath);
              [$imgW, $imgH] = portfolio_image_size($webpPath !== '' ? $webpPath : $imgPath);
              $detailUrl = 'portfolio_details?slug=' . rawurlencode($project['slug']);
              $isSample = portfolio_is_sample($project);
              $service = portfolio_service_link((string) $project['category']);
              $featured = $idx === 0 && $activeCategory === '';
          ?>
            <article class="nz-pf-item<?php echo $featured ? ' is-featured' : ''; ?>">
              <a class="nz-pf-media" href="<?php echo $detailUrl; ?>" data-nz-mask data-nz-zoom tabindex="-1" aria-hidden="true">
                <?php if ($imgPath !== '') : ?>
                  <picture>
                    <?php if ($webpPath !== '') : ?>
                      <source srcset="<?php echo htmlspecialchars($webpPath, ENT_QUOTES, 'UTF-8'); ?>" type="image/webp">
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars(portfolio_image_alt($project), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $imgW > 0 ? ' width="' . $imgW . '" height="' . $imgH . '"' : ''; ?><?php echo $idx >= 2 ? ' loading="lazy"' : ''; ?> decoding="async">
                  </picture>
                <?php else : ?>
                  <span class="nz-pf-fallback"><?php echo htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
              </a>
              <div class="nz-pf-copy">
                <div class="nz-pf-meta">
                  <span><?php echo htmlspecialchars($project['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <?php if ($isSample) : ?>
                    <span class="nz-pf-badge">Sample project</span>
                  <?php elseif (!empty($project['live_url'])) : ?>
                    <span class="nz-pf-badge is-live">Live client site</span>
                  <?php endif; ?>
                </div>
                <h3><a href="<?php echo $detailUrl; ?>"><?php echo htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                <p><?php echo htmlspecialchars($project['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="nz-pf-actions">
                  <a class="nz-btn nz-btn-primary has-arrow" href="<?php echo $detailUrl; ?>">View case study<span class="nz-btn__arrow" aria-hidden="true"></span></a>
                  <a class="nz-pr-wa" href="<?php echo htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($service['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="nz-p-pad-sm">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Have a project in mind?</h2>
          <p>Compare our <a href="pricing" style="color:#fff;text-decoration:underline">starting plans</a> or send a brief for a practical scope.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Start a project</a>
          <a class="nz-btn nz-btn-outline-light" href="pricing">View pricing</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
