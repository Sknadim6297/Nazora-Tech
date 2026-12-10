<?php
/**
 * Local-only Nazora typography system preview (Phase 1.2).
 * Blocked for non-local hosts via PHP guard + .htaccess (tools/).
 */
declare(strict_types=1);

$host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
$remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
$isLocalHost = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
$isLocalRemote = in_array($remote, ['127.0.0.1', '::1'], true);

if (!$isLocalHost && !$isLocalRemote) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Not found';
    exit;
}

$root = dirname(__DIR__);
$tokensCss = '../assets/css/nazora-tokens.css';
$typeCss = '../assets/css/nazora-typography.css';
$previewCss = 'typography-preview.css';
$logo = '../assets/images/logo/nazora-logo.png';
$tokensVersion = (int) @filemtime($root . '/assets/css/nazora-tokens.css');
$typeVersion = (int) @filemtime($root . '/assets/css/nazora-typography.css');
$previewVersion = (int) @filemtime(__DIR__ . '/typography-preview.css');

$scale = [
    ['Hero', 'h1', 'nz-typo-hero', 'Nazora Tech builds software that ships with clarity'],
    ['Display', 'p', 'nz-typo-display', 'International digital product craftsmanship'],
    ['H1', 'h1', 'nz-typo-h1', 'Website, App & Software Development'],
    ['H2', 'h2', 'nz-typo-h2', 'A practical path from brief to live product'],
    ['H3', 'h3', 'nz-typo-h3', 'Custom systems for growing teams'],
    ['H4', 'h4', 'nz-typo-h4', 'Mobile-first delivery with clear scope'],
    ['H5', 'h5', 'nz-typo-h5', 'Secure APIs and maintainable architecture'],
    ['H6', 'h6', 'nz-typo-h6', 'After-launch support included'],
];

$weights = [
    [400, 'Regular — body copy for long reading'],
    [500, 'Medium — navigation and UI labels'],
    [600, 'Semibold — buttons and form emphasis'],
    [700, 'Bold — section and card titles'],
    [800, 'Extrabold — hero and statistics'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <title>Nazora Tech — Typography Preview (Local)</title>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($tokensCss, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $tokensVersion; ?>">
  <link rel="stylesheet" href="<?php echo htmlspecialchars($typeCss, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $typeVersion; ?>">
  <link rel="stylesheet" href="<?php echo htmlspecialchars($previewCss, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $previewVersion; ?>">
</head>
<body class="nz-typo-preview">
  <main class="nz-tp-wrap">
    <div class="nz-tp-banner" role="status">
      <span>Local-only preview · blocked outside localhost</span>
      <span>Phase 1.2 · typography not activated on public pages</span>
    </div>

    <header class="nz-tp-hero">
      <div class="nz-tp-brand">
        <img src="<?php echo htmlspecialchars($logo, ENT_QUOTES, 'UTF-8'); ?>" width="170" height="78" alt="Nazora Tech logo">
      </div>
      <p class="nz-typo-eyebrow">Typography system</p>
      <h1 class="nz-typo-hero nz-typo-split-ready">Premium type for a software engineering brand</h1>
      <p class="nz-typo-lead">
        Lexend for display hierarchy. Lexend for body, navigation, buttons, and forms.
        Scale tokens use responsive clamp() values aligned with the live Nazora site.
      </p>
      <div class="nz-tp-meta">
        <span class="nz-tp-chip">Display: Lexend</span>
        <span class="nz-tp-chip">Body: Inter</span>
        <span class="nz-tp-chip">Local WOFF2 variable</span>
        <span class="nz-tp-chip">SIL OFL 1.1</span>
      </div>
    </header>

    <section class="nz-tp-section nz-tp-scale" aria-labelledby="scale-title">
      <h2 id="scale-title">Heading scale</h2>
      <p class="nz-tp-desc">Semantic tags with utility classes. Hierarchy stays bold without oversized mobile breakage.</p>
      <div class="nz-tp-stack">
        <?php foreach ($scale as [$label, $tag, $class, $text]) : ?>
          <article class="nz-tp-card">
            <span class="nz-tp-tag"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?> · .<?php echo htmlspecialchars($class, ENT_QUOTES, 'UTF-8'); ?></span>
            <<?php echo $tag; ?> class="<?php echo htmlspecialchars($class, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8'); ?></<?php echo $tag; ?>>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="eyebrow-title">
      <h2 id="eyebrow-title">Section eyebrow</h2>
      <p class="nz-tp-desc">Sparse uppercase labels — used for section kickers, not paragraphs.</p>
      <div class="nz-tp-card">
        <p class="nz-typo-eyebrow" style="margin:0;">Product engineering</p>
        <h3 class="nz-typo-h3" style="margin:0.45rem 0 0;">Built for clarity from discovery to launch</h3>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="body-title">
      <h2 id="body-title">Body paragraphs</h2>
      <p class="nz-tp-desc">Comfortable measure and relaxed leading for long reading.</p>
      <div class="nz-tp-grid-2">
        <article class="nz-tp-card">
          <span class="nz-tp-tag">Lead</span>
          <p class="nz-typo-lead" style="margin:0;">
            Nazora Tech is a Kolkata-based studio for websites, mobile apps, custom software, and AI automation — with clear scope and practical delivery.
          </p>
        </article>
        <article class="nz-tp-card">
          <span class="nz-tp-tag">Body / small</span>
          <p class="nz-typo-body" style="margin:0 0 0.75rem;">
            Teams across retail, services, education, and operations use Nazora products to reduce admin, improve customer journeys, and keep systems maintainable after launch.
          </p>
          <p class="nz-typo-body-sm" style="margin:0;">
            Helper and supporting copy stays muted without falling below accessible contrast on white surfaces.
          </p>
        </article>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="nav-title">
      <h2 id="nav-title">Navigation text</h2>
      <p class="nz-tp-desc">Medium-weight Inter for menu items — not display face.</p>
      <div class="nz-tp-card">
        <nav class="nz-tp-nav nz-typo-nav" aria-label="Sample navigation">
          <a href="#scale-title">Home</a>
          <a href="#body-title">Services</a>
          <a href="#card-title">Portfolio</a>
          <a href="#form-title">Contact</a>
          <a href="#stress-title">About</a>
        </nav>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="button-title">
      <h2 id="button-title">Button labels</h2>
      <p class="nz-tp-desc">Semibold Inter keeps CTAs legible at small sizes.</p>
      <div class="nz-tp-card nz-tp-actions">
        <button type="button" class="nz-tp-btn nz-typo-button">Get a Free Quote</button>
        <button type="button" class="nz-tp-btn is-accent nz-typo-button">View Pricing</button>
        <button type="button" class="nz-tp-btn is-ghost nz-typo-button">Explore Portfolio</button>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="card-title">
      <h2 id="card-title">Card headings</h2>
      <p class="nz-tp-desc">Display face for titles; body face for supporting text.</p>
      <div class="nz-tp-grid-3">
        <article class="nz-tp-card">
          <h3 class="nz-typo-card-title" style="margin:0 0 0.4rem;">Website Development</h3>
          <p class="nz-typo-body-sm" style="margin:0;">Fast, SEO-ready business sites with clear information architecture.</p>
        </article>
        <article class="nz-tp-card">
          <h3 class="nz-typo-card-title" style="margin:0 0 0.4rem;">App Development</h3>
          <p class="nz-typo-body-sm" style="margin:0;">Android and iOS products with secure APIs and durable UX.</p>
        </article>
        <article class="nz-tp-card">
          <h3 class="nz-typo-card-title" style="margin:0 0 0.4rem;">Software Solutions</h3>
          <p class="nz-typo-body-sm" style="margin:0;">CRM, billing, and workflow systems tailored to operations.</p>
        </article>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="stats-title">
      <h2 id="stats-title">Pricing &amp; statistics</h2>
      <p class="nz-tp-desc">Large numerals stay restrained on small screens via clamp().</p>
      <div class="nz-tp-stat-row">
        <article class="nz-tp-card nz-tp-stat-card">
          <strong class="nz-typo-price">₹1,999</strong>
          <span class="nz-typo-helper">Website plans / month</span>
        </article>
        <article class="nz-tp-card nz-tp-stat-card">
          <strong class="nz-typo-stat">120+</strong>
          <span class="nz-typo-helper">Projects delivered</span>
        </article>
        <article class="nz-tp-card nz-tp-stat-card">
          <strong class="nz-typo-price">₹7,999</strong>
          <span class="nz-typo-helper">App development from</span>
        </article>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="form-title">
      <h2 id="form-title">Form typography</h2>
      <p class="nz-tp-desc">Labels, inputs, and helper text share the Inter stack.</p>
      <div class="nz-tp-card">
        <form class="nz-tp-form" action="#" method="get" onsubmit="return false;">
          <label>
            <span class="nz-typo-label">Full name</span>
            <input type="text" name="name" placeholder="Your name" autocomplete="name">
            <span class="nz-typo-helper">Use the name you want on project correspondence.</span>
          </label>
          <label>
            <span class="nz-typo-label">Service</span>
            <select name="service">
              <option>Website Development</option>
              <option>App Development</option>
              <option>Software Development</option>
            </select>
          </label>
          <label>
            <span class="nz-typo-label">Project brief</span>
            <textarea name="message" rows="3" placeholder="Write a short brief"></textarea>
            <span class="nz-typo-helper">A few sentences are enough for the first conversation.</span>
          </label>
        </form>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="weight-title">
      <h2 id="weight-title">Font weights</h2>
      <p class="nz-tp-desc">Variable axis samples for Lexend.</p>
      <div class="nz-tp-card nz-tp-weights">
        <?php foreach ($weights as [$weight, $sample]) : ?>
          <p style="font-weight: <?php echo (int) $weight; ?>;"><?php echo (int) $weight; ?> — <?php echo htmlspecialchars($sample, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-tp-section" aria-labelledby="compare-title">
      <h2 id="compare-title">Desktop vs mobile intent</h2>
      <p class="nz-tp-desc">Same tokens; viewport clamps tighten hero/display sizes under 480px.</p>
      <div class="nz-tp-compare">
        <article class="nz-tp-card">
          <h3>Wide / desktop feel</h3>
          <p class="nz-typo-h2" style="margin:0 0 0.5rem;">Clear hierarchy for agency storytelling</p>
          <p class="nz-typo-body" style="margin:0;">Section titles remain bold while body copy keeps a readable 62ch measure.</p>
        </article>
        <article class="nz-tp-card">
          <h3>Narrow / mobile feel</h3>
          <p class="nz-typo-h2" style="margin:0 0 0.5rem;">Headings wrap without clipping or overflow</p>
          <p class="nz-typo-body" style="margin:0;">Stress-tested for 320–390px widths with overflow-wrap enabled on cards.</p>
        </article>
      </div>
      <p class="nz-tp-viewport-note">Resize or device-emulate to 320 / 375 / 390 / 768 / 1024 / 1440 / 1920 to inspect clamps.</p>
    </section>

    <section class="nz-tp-section" aria-labelledby="stress-title">
      <h2 id="stress-title">Long heading stress test</h2>
      <p class="nz-tp-desc">Wrapping and balance checks for SplitText-ready blocks.</p>
      <div class="nz-tp-card nz-tp-stress">
        <h2 class="nz-typo-h2 nz-typo-split-ready" style="margin:0;">
          Nazora Tech — Website, App &amp; Custom Software Development Company in Kestopur, Kolkata, West Bengal serving businesses across India with practical delivery
        </h2>
      </div>
    </section>

    <footer class="nz-tp-footer">
      Stylesheets: <code>assets/css/nazora-typography.css</code> + <code>assets/css/nazora-tokens.css</code> · Fonts under <code>assets/fonts/</code> · Licenses in <code>assets/fonts/licenses/</code>
    </footer>
  </main>
</body>
</html>
