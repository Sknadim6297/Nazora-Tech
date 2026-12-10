<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'Our Team', 'url' => site_url('team')],
];
include 'header.php';

$team = [
  [
    'name' => 'Sk Nadim',
    'role' => 'Founder & Senior Developer',
    'focus' => ['Website & software architecture', 'Product delivery', 'Technical leadership'],
    'img' => 'assets/team-image/sk-nadim.png',
    'webp' => 'assets/team-image/sk-nadim.webp',
    'alt' => 'Sk Nadim — Founder and Senior Developer at Nazora Tech',
    'w' => 446,
    'h' => 375,
    'studio' => true,
  ],
  [
    'name' => 'Shazia Afrin',
    'role' => 'Partner & Marketing Head',
    'focus' => ['Brand & growth direction', 'Client communication', 'Campaign planning'],
    'img' => 'assets/team-image/shazia-afrin.jpeg',
    'webp' => 'assets/team-image/shazia-afrin.webp',
    'alt' => 'Shazia Afrin — Partner and Marketing Head at Nazora Tech',
    'w' => 972,
    'h' => 983,
    'studio' => false,
  ],
  [
    'name' => 'Rahul Saha',
    'role' => 'Partner & Senior Developer',
    'focus' => ['Application development', 'Systems & integrations', 'Build quality'],
    'img' => 'assets/team-image/Rahul-saha.webp',
    'webp' => '',
    'alt' => 'Rahul Saha — Partner and Senior Developer at Nazora Tech',
    'w' => 800,
    'h' => 800,
    'studio' => true,
  ],
];
?>

<main class="nz-page nz-team-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">Our Team at Nazora Tech</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">Our Team</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container">
      <div class="nz-tm-hero" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Leadership</p>
        <h2 class="nz-p-title">The people behind Nazora Tech</h2>
        <p class="nz-p-lead">A small Kolkata leadership team that stays close to the work — from the first brief through launch and growth across Kestopur, Salt Lake, New Town, and West Bengal.</p>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-tm-list" data-nz-stagger=".nz-tm-profile" data-nz-animate="rise">
        <?php foreach ($team as $i => $member) : ?>
          <article class="nz-tm-profile<?php echo $i % 2 === 1 ? ' is-flip' : ''; ?>">
            <div class="nz-tm-photo<?php echo !empty($member['studio']) ? ' is-studio' : ''; ?>" data-nz-mask data-nz-zoom>
              <picture>
                <?php if ($member['webp'] !== '') : ?>
                  <source srcset="<?php echo htmlspecialchars($member['webp'], ENT_QUOTES, 'UTF-8'); ?>" type="image/webp">
                <?php endif; ?>
                <img src="<?php echo htmlspecialchars($member['img'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($member['alt'], ENT_QUOTES, 'UTF-8'); ?>" width="<?php echo (int) $member['w']; ?>" height="<?php echo (int) $member['h']; ?>" loading="lazy" decoding="async">
              </picture>
            </div>
            <div class="nz-tm-copy">
              <p class="nz-p-eyebrow"><?php echo htmlspecialchars($member['role'], ENT_QUOTES, 'UTF-8'); ?></p>
              <h3><?php echo htmlspecialchars($member['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <ul class="nz-tm-focus">
                <?php foreach ($member['focus'] as $item) : ?>
                  <li><i data-lucide="check" aria-hidden="true"></i><span><?php echo htmlspecialchars($item, ENT_QUOTES, 'UTF-8'); ?></span></li>
                <?php endforeach; ?>
              </ul>
              <div class="nz-tm-social">
                <a href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener" aria-label="WhatsApp Nazora Tech"><i data-lucide="message-circle" aria-hidden="true"></i></a>
                <a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Email Nazora Tech"><i data-lucide="mail" aria-hidden="true"></i></a>
                <a href="<?php echo site_phone_tel(); ?>" aria-label="Call Nazora Tech"><i data-lucide="phone" aria-hidden="true"></i></a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container nz-tm-culture">
      <div data-nz-animate="fade-right">
        <p class="nz-p-eyebrow">How we work</p>
        <h2 class="nz-p-title">Close collaboration with a practical delivery culture</h2>
        <p class="nz-p-lead">We keep leadership close to every engagement: clear scope, regular updates in plain language, and support after launch — the same approach described across our About and Services pages.</p>
      </div>
      <div class="nz-tm-culture-points" data-nz-stagger=".nz-tm-point" data-nz-animate="fade-up">
        <article class="nz-tm-point">
          <i data-lucide="users" aria-hidden="true"></i>
          <div>
            <h3>Small leadership team</h3>
            <p>Three partners you can reach directly — founder, marketing, and senior development — instead of a long chain of handoffs.</p>
          </div>
        </article>
        <article class="nz-tm-point">
          <i data-lucide="map-pin" aria-hidden="true"></i>
          <div>
            <h3>Based in Kestopur, Kolkata</h3>
            <p>Serving Salt Lake, New Town, Kolkata, West Bengal, and remote teams across India with call, WhatsApp, and scheduled meetings.</p>
          </div>
        </article>
        <article class="nz-tm-point">
          <i data-lucide="message-circle" aria-hidden="true"></i>
          <div>
            <h3>Transparent communication</h3>
            <p>Questions get a direct answer. You know what is done, what is next, and what it costs before the build drifts.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Want to work with us?</h2>
          <p>We're growing — explore open roles on the careers page, or send a note if you want to collaborate with the team.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="careers">View Careers</a>
          <a class="nz-btn nz-btn-outline-light" href="contact">Career inquiry</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>
<?php include 'footer.php'; ?>
