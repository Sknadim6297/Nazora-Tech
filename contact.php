<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Contact Us', 'url' => site_url('contact')],
];
$nzQuotePkg = nz_pricing_get(trim((string) ($_GET['package'] ?? '')));
$nzQuoteService = '';
$nzQuoteMessage = '';
$nzQuotePackageId = '';
if ($nzQuotePkg) {
    $parts = nz_pricing_display_parts($nzQuotePkg);
    $nzQuotePackageId = $nzQuotePkg['id'];
    $nzQuoteMessage = 'I am interested in ' . $nzQuotePkg['name'] . ' (' . trim($parts['amount'] . ' ' . $parts['meta']) . ').';
    $map = [
        'website' => 'Website Development',
        'app' => 'App Development',
        'software' => 'Software Development',
        'marketing' => 'SEO',
        'addons' => 'Website Development',
    ];
    $nzQuoteService = $map[$nzQuotePkg['category']] ?? '';
} elseif (!empty($_GET['service'])) {
    $nzQuoteService = trim((string) $_GET['service']);
}

$nzPackages = nz_pricing_packages();
$nzServices = ['Website Development', 'App Development', 'Software Development', 'SEO', 'AI Automation'];
$nzBudgets = [
  '',
  'Under ₹10,000',
  '₹10,000 – ₹25,000',
  '₹25,000 – ₹50,000',
  '₹50,000 – ₹1,00,000',
  'Above ₹1,00,000',
  'Not sure yet',
];
include 'header.php';
?>

<main class="nz-page nz-contact-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Contact Nazora Tech</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Contact us</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container nz-ct-hero" data-nz-animate="fade-up">
      <div>
        <p class="nz-p-eyebrow">Get in touch</p>
        <h2 class="nz-p-title">Tell us what you want to build</h2>
        <p class="nz-p-lead">Share a short brief with our Kestopur, Kolkata team. We reply with a practical next step, timeline guidance, and a clear quote — <?php echo htmlspecialchars(nz_pricing_summary_line(), ENT_QUOTES, 'UTF-8'); ?>.</p>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="#nz-inquiry">Start an inquiry</a>
          <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
      <ul class="nz-ct-channels" data-nz-stagger="li">
        <li>
          <i data-lucide="phone" aria-hidden="true"></i>
          <div><strong>Call</strong><a href="<?php echo site_phone_tel(); ?>"><?php echo site_phone_display(); ?></a></div>
        </li>
        <li>
          <i data-lucide="mail" aria-hidden="true"></i>
          <div><strong>Email</strong><a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?></a></div>
        </li>
        <li>
          <i data-lucide="message-circle" aria-hidden="true"></i>
          <div><strong>WhatsApp</strong><a href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Chat with Nazora Tech</a></div>
        </li>
        <li>
          <i data-lucide="map-pin" aria-hidden="true"></i>
          <div><strong>Location</strong><span>Kestopur, Kolkata, West Bengal, India</span></div>
        </li>
      </ul>
    </div>
  </section>

  <section class="nz-p-pad" id="nz-inquiry">
    <div class="container nz-ct-layout">
      <div class="nz-ct-form-card" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Inquiry form</p>
        <h2 class="nz-p-title">Request a consultation</h2>
        <p class="nz-p-lead">Required fields are marked. Package prices are resolved from our approved catalog when you select a package.</p>

        <div class="nz-ct-alert" data-nz-form-alert hidden role="status" aria-live="polite"></div>

        <form class="nz-ct-form nz-form" action="send_email.php" method="POST" data-form-id="contact_page" novalidate>
          <div class="nz-form-hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>

          <div class="nz-ct-grid">
            <div class="nz-ct-field">
              <label for="nz-name">Full name</label>
              <div class="nz-ct-input">
                <i data-lucide="user" aria-hidden="true"></i>
                <input id="nz-name" type="text" name="name" placeholder="Your name" autocomplete="name" required>
              </div>
            </div>
            <div class="nz-ct-field">
              <label for="nz-phone">Phone</label>
              <div class="nz-ct-input">
                <i data-lucide="phone" aria-hidden="true"></i>
                <input id="nz-phone" type="tel" name="phone" placeholder="10-digit mobile number" autocomplete="tel" inputmode="numeric" required>
              </div>
            </div>
            <div class="nz-ct-field nz-ct-field--full">
              <label for="nz-email">Email</label>
              <div class="nz-ct-input">
                <i data-lucide="mail" aria-hidden="true"></i>
                <input id="nz-email" type="email" name="email" placeholder="you@company.com" autocomplete="email" required>
              </div>
            </div>
            <div class="nz-ct-field">
              <label for="nz-service">Service</label>
              <div class="nz-ct-input">
                <i data-lucide="briefcase" aria-hidden="true"></i>
                <select id="nz-service" name="service" required>
                  <option value="" <?php echo $nzQuoteService === '' ? 'selected' : ''; ?> disabled>Select service</option>
                  <?php foreach ($nzServices as $svc) : ?>
                    <option value="<?php echo htmlspecialchars($svc, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $nzQuoteService === $svc ? ' selected' : ''; ?>><?php echo htmlspecialchars($svc, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="nz-ct-field">
              <label for="nz-package">Package <span>(optional)</span></label>
              <div class="nz-ct-input">
                <i data-lucide="layout" aria-hidden="true"></i>
                <select id="nz-package" name="package_id" data-nz-package-select>
                  <option value="">Select a package</option>
                  <?php foreach ($nzPackages as $pkg) :
                    $parts = nz_pricing_display_parts($pkg);
                    $label = $pkg['name'] . ' — ' . trim($parts['amount'] . ' ' . $parts['meta']);
                  ?>
                    <option value="<?php echo htmlspecialchars($pkg['id'], ENT_QUOTES, 'UTF-8'); ?>"<?php echo $nzQuotePackageId === $pkg['id'] ? ' selected' : ''; ?> data-category="<?php echo htmlspecialchars($pkg['category'], ENT_QUOTES, 'UTF-8'); ?>">
                      <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <p class="nz-ct-hint" data-nz-package-hint><?php
                if ($nzQuotePkg) {
                    $p = nz_pricing_display_parts($nzQuotePkg);
                    echo 'Selected: ' . htmlspecialchars($nzQuotePkg['name'] . ' · ' . trim($p['amount'] . ' ' . $p['meta']), ENT_QUOTES, 'UTF-8');
                } else {
                    echo 'Prices come from the approved catalog, not from URL parameters.';
                }
              ?></p>
            </div>
            <div class="nz-ct-field">
              <label for="nz-budget">Budget range <span>(optional)</span></label>
              <div class="nz-ct-input">
                <i data-lucide="wallet" aria-hidden="true"></i>
                <select id="nz-budget" name="budget">
                  <?php foreach ($nzBudgets as $b) : ?>
                    <option value="<?php echo htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?>"><?php echo $b === '' ? 'Select budget' : htmlspecialchars($b, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="nz-ct-field nz-ct-field--full">
              <label for="nz-message">Project requirements</label>
              <div class="nz-ct-input is-area">
                <textarea id="nz-message" name="message" placeholder="Describe pages, screens, modules, timeline, or goals" required><?php echo htmlspecialchars($nzQuoteMessage, ENT_QUOTES, 'UTF-8'); ?></textarea>
              </div>
            </div>
          </div>

          <div class="nz-ct-submit">
            <button class="nz-btn nz-btn-accent has-arrow nz-btn-block" type="submit" data-nz-magnetic="0.2">Send inquiry<span class="nz-btn__arrow" aria-hidden="true"></span></button>
            <p class="nz-ct-fine">By sending this form you agree to be contacted about your inquiry. We do not sell your details.</p>
          </div>
        </form>
      </div>

      <aside class="nz-ct-side" data-nz-animate="fade-left">
        <div class="nz-ct-side-card">
          <h3>Business information</h3>
          <p><strong>Legal name:</strong> SK NADIM</p>
          <p><strong>Operating area:</strong> Kestopur, Kolkata, West Bengal</p>
          <p>Serving Salt Lake, New Town, Kolkata, West Bengal, and remote teams across India.</p>
        </div>
        <div class="nz-ct-side-card is-accent">
          <h3>Prefer a quick chat?</h3>
          <p>Call or WhatsApp for a short consultation before you send a full brief.</p>
          <div class="nz-p-actions">
            <a class="nz-btn nz-btn-accent" href="<?php echo site_phone_tel(); ?>">Call now</a>
            <a class="nz-btn nz-btn-outline-light" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
          </div>
        </div>
        <div class="nz-ct-side-card">
          <h3>Browse packages</h3>
          <p>Compare approved website, app, software and marketing packages before you enquire.</p>
          <a class="nz-btn nz-btn-primary" href="pricing">View pricing</a>
        </div>
      </aside>
    </div>
  </section>
</main>

<script src="assets/js/contact-form.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/contact-form.js'); ?>" defer></script>
<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<script src="assets/js/nz-contact.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-contact.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
