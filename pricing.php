<?php
require_once __DIR__ . '/includes/site_config.php';
require_once __DIR__ . '/includes/pricing_catalog.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Pricing Plans', 'url' => site_url('pricing')],
];
$categories = nz_pricing_categories();
$webFrom = nz_pricing_from('website');
$appFrom = nz_pricing_from('app');
$softFrom = nz_pricing_from('software');
$mktFrom = nz_pricing_from('marketing');
include 'header.php';
?>

<main class="nz-page nz-pricing-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Website, App &amp; Software Pricing</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Pricing Plans</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container">
      <div class="nz-pr-hero" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Nazora Tech pricing</p>
        <h2 class="nz-p-title">Clear starting prices for websites, apps, software and growth</h2>
        <p class="nz-p-lead">Choose a package from our Kestopur, Kolkata studio. We confirm the final quote after reviewing your scope — <?php echo htmlspecialchars(nz_pricing_summary_line(), ENT_QUOTES, 'UTF-8'); ?>.</p>
        <div class="nz-pr-starts" data-nz-stagger=".nz-pr-start">
          <div class="nz-pr-start"><span>Websites</span><strong><?php echo nz_pricing_format((int) $webFrom['price']); ?></strong><em>from</em></div>
          <div class="nz-pr-start"><span>Mobile apps</span><strong><?php echo nz_pricing_format((int) $appFrom['price']); ?></strong><em>from</em></div>
          <div class="nz-pr-start"><span>Software</span><strong><?php echo nz_pricing_format((int) $softFrom['price']); ?></strong><em>from</em></div>
          <div class="nz-pr-start"><span>Marketing</span><strong><?php echo nz_pricing_format((int) $mktFrom['price']); ?></strong><em>from / month</em></div>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-p-pad" id="nz-plans">
    <div class="container">
      <div class="nz-pr-tabs" role="tablist" aria-label="Pricing categories" data-nz-price-tabs>
        <?php $i = 0; foreach ($categories as $key => $cat) : ?>
          <button type="button" class="nz-pr-tab<?php echo $i === 0 ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="nz-panel-<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" data-nz-tab="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>">
            <i data-lucide="<?php echo htmlspecialchars($cat['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($cat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
          </button>
        <?php $i++; endforeach; ?>
      </div>

      <?php $i = 0; foreach ($categories as $key => $cat) :
        $packages = nz_pricing_by_category($key);
      ?>
      <div class="nz-pr-panel<?php echo $i === 0 ? ' is-active' : ''; ?>" id="nz-panel-<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>" role="tabpanel" data-nz-panel="<?php echo htmlspecialchars($key, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $i === 0 ? '' : ' hidden'; ?>>
        <div class="nz-pr-panel-head" data-nz-animate="fade-up">
          <h2 class="nz-p-title"><?php echo htmlspecialchars($cat['label'], ENT_QUOTES, 'UTF-8'); ?></h2>
          <p class="nz-p-lead"><?php
            if ($key === 'addons') {
                echo 'Starting prices for add-on work. Final quotes follow the exact scope.';
            } elseif ($key === 'marketing') {
                echo 'Monthly and yearly plans for search, social and ads. Advertising media budgets are extra.';
            } elseif ($key === 'software') {
                echo 'Starting prices for custom tools. The final figure follows the modules you need.';
            } elseif ($key === 'app') {
                echo 'One-time build packages for Android and cross-platform apps.';
            } else {
                echo 'Fixed and starting packages for business websites and online stores.';
            }
          ?></p>
        </div>

        <?php if ($key === 'addons') : ?>
          <div class="nz-pr-addon-table" data-nz-animate="fade-up">
            <div class="nz-pr-addon-head"><span>Service</span><span>Starting price</span><span></span></div>
            <?php foreach ($packages as $pkg) :
              $parts = nz_pricing_display_parts($pkg);
            ?>
              <div class="nz-pr-addon-row">
                <div>
                  <strong><?php echo htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  <p><?php echo htmlspecialchars($pkg['blurb'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <div class="nz-pr-addon-price"><?php echo htmlspecialchars($parts['amount'] . ' ' . $parts['meta'], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="nz-pr-addon-actions">
                  <a class="nz-btn nz-btn-primary nz-btn-sm" href="<?php echo htmlspecialchars(nz_pricing_contact_url($pkg['id']), ENT_QUOTES, 'UTF-8'); ?>">Request a Quote</a>
                  <a class="nz-pr-wa" href="<?php echo htmlspecialchars(nz_pricing_whatsapp_url($pkg['id']), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">WhatsApp</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else : ?>
          <div class="nz-pr-grid" data-nz-stagger=".nz-pr-card" data-nz-animate="scale">
            <?php foreach ($packages as $pkg) :
              $parts = nz_pricing_display_parts($pkg);
              $featured = !empty($pkg['popular']);
            ?>
              <article class="nz-pr-card<?php echo $featured ? ' is-popular' : ''; ?>">
                <?php if ($featured) : ?><span class="nz-pr-badge">Popular</span><?php endif; ?>
                <h3><?php echo htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="nz-pr-blurb"><?php echo htmlspecialchars($pkg['blurb'], ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="nz-pr-amount">
                  <strong><?php echo htmlspecialchars($parts['amount'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  <span><?php echo htmlspecialchars($parts['meta'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <ul class="nz-pr-features">
                  <?php foreach ($pkg['features'] as $feat) : ?>
                    <li><i data-lucide="check" aria-hidden="true"></i><span><?php echo htmlspecialchars($feat, ENT_QUOTES, 'UTF-8'); ?></span></li>
                  <?php endforeach; ?>
                </ul>
                <div class="nz-pr-card-actions">
                  <a class="nz-btn <?php echo $featured ? 'nz-btn-accent' : 'nz-btn-primary'; ?> has-arrow" href="<?php echo htmlspecialchars(nz_pricing_contact_url($pkg['id']), ENT_QUOTES, 'UTF-8'); ?>" data-nz-magnetic="0.22"><?php echo htmlspecialchars($pkg['cta'], ENT_QUOTES, 'UTF-8'); ?><span class="nz-btn__arrow" aria-hidden="true"></span></a>
                  <a class="nz-pr-wa" href="<?php echo htmlspecialchars(nz_pricing_whatsapp_url($pkg['id']), ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">WhatsApp this package</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if ($key === 'website') : ?>
          <div class="nz-pr-compare" data-nz-animate="fade-up">
            <h3>Website package comparison</h3>
            <div class="nz-pr-compare-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Feature</th>
                    <?php foreach (nz_pricing_by_category('website') as $pkg) : if ($pkg['id'] === 'web-ecommerce') continue; ?>
                      <th><?php echo htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8'); ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                  <tr><th>Pages</th><td>Up to 5</td><td>Up to 10</td><td>Up to 15</td><td>Up to 20</td></tr>
                  <tr><th>Admin / CMS</th><td>—</td><td>—</td><td>Yes</td><td>Yes</td></tr>
                  <tr><th>Minor updates</th><td>5</td><td>10</td><td>12</td><td>12</td></tr>
                  <tr><th>Price</th>
                    <?php foreach (nz_pricing_by_category('website') as $pkg) : if ($pkg['id'] === 'web-ecommerce') continue; $p = nz_pricing_display_parts($pkg); ?>
                      <td><?php echo htmlspecialchars($p['amount'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <?php endforeach; ?>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <?php $i++; endforeach; ?>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container nz-pr-custom" data-nz-animate="fade-up">
      <div>
        <p class="nz-p-eyebrow">Custom quotation</p>
        <h2 class="nz-p-title">Need a scope that does not match a listed package?</h2>
        <p class="nz-p-lead">Share a short brief. We reply with a practical next step, timeline guidance, and a fixed quote based on your pages, screens or modules — not untrusted URL parameters.</p>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Book a free consultation</a>
          <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss on WhatsApp</a>
        </div>
      </div>
      <ul class="nz-p-trust">
        <li><i data-lucide="file-text" aria-hidden="true"></i><div><strong>Written scope first</strong><span>Features, timeline and price confirmed before build starts.</span></div></li>
        <li><i data-lucide="shield-check" aria-hidden="true"></i><div><strong>Transparent packages</strong><span>Every approved feature and update limit listed above.</span></div></li>
        <li><i data-lucide="phone" aria-hidden="true"></i><div><strong>Kolkata team</strong><span>Direct support from Kestopur for West Bengal and India.</span></div></li>
      </ul>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Tell us which package you want to start with</h2>
          <p>We will confirm the scope and send a clear quote before any build begins.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Start a project</a>
          <a class="nz-btn nz-btn-outline-light" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<script src="assets/js/nz-pricing.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pricing.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
