<?php
/**
 * Local-only Nazora design token preview (Phase 1.1).
 * Blocked for non-local hosts via PHP guard + .htaccess.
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
$previewCss = 'design-tokens-preview.css';
$logo = '../assets/images/logo/nazora-logo.png';
$tokensVersion = (int) @filemtime($root . '/assets/css/nazora-tokens.css');
$previewVersion = (int) @filemtime(__DIR__ . '/design-tokens-preview.css');

$brandSwatches = [
    ['Primary', '--nz-color-primary', '#0b1526'],
    ['Primary deep', '--nz-color-primary-deep', '#07101c'],
    ['Secondary', '--nz-color-secondary', '#163056'],
    ['Accent', '--nz-color-accent', '#c41e3a'],
    ['Accent hover', '--nz-color-accent-hover', '#9b1530'],
];

$textSwatches = [
    ['Primary text', '--nz-color-text-primary', '#121826', '#ffffff'],
    ['Secondary text', '--nz-color-text-secondary', '#3a4556', '#ffffff'],
    ['Muted text', '--nz-color-text-muted', '#5f6b7a', '#ffffff'],
    ['Subtle text', '--nz-color-text-subtle', '#7a8494', '#ffffff'],
    ['Inverse text', '--nz-color-text-inverse', '#ffffff', '#0b1526'],
];

$surfaces = [
    ['White', '--nz-color-surface-white', '#ffffff', false],
    ['Soft', '--nz-color-surface-soft', '#f5f7fb', false],
    ['Alt section', '--nz-color-surface-alt', '#f4f6fa', false],
    ['Panel', '--nz-color-surface-panel', '#eef2f8', false],
    ['Mist', '--nz-color-surface-mist', '#f7f9fc', false],
    ['Card', '--nz-color-surface-card', '#ffffff', false],
    ['Dark', '--nz-color-surface-dark', '#0b1526', true],
    ['Dark deep', '--nz-color-surface-dark-deep', '#07101c', true],
    ['Dark mid', '--nz-color-surface-dark-mid', '#163056', true],
];

$borders = [
    ['Default', '--nz-color-border', 'var(--nz-color-border)'],
    ['Strong', '--nz-color-border-strong', 'var(--nz-color-border-strong)'],
    ['Muted', '--nz-color-border-muted', 'var(--nz-color-border-muted)'],
    ['Accent', '--nz-color-accent-border', 'var(--nz-color-accent-border)'],
    ['Focus', '--nz-color-border-focus', 'var(--nz-color-border-focus)'],
];

$shadows = [
    ['XS', '--nz-shadow-xs'],
    ['SM', '--nz-shadow-sm'],
    ['MD', '--nz-shadow-md'],
    ['LG', '--nz-shadow-lg'],
    ['XL', '--nz-shadow-xl'],
];

$radii = [
    ['XS', '--nz-radius-xs'],
    ['SM', '--nz-radius-sm'],
    ['MD', '--nz-radius-md'],
    ['LG', '--nz-radius-lg'],
    ['XL', '--nz-radius-xl'],
];

$semantics = [
    ['Success', '--nz-color-success', '--nz-color-success-bg', '--nz-color-success-border'],
    ['Warning', '--nz-color-warning', '--nz-color-warning-bg', '--nz-color-warning-border'],
    ['Error', '--nz-color-error', '--nz-color-error-bg', '--nz-color-error-border'],
    ['Info', '--nz-color-info', '--nz-color-info-bg', '--nz-color-info-border'],
];

$gradients = [
    ['Hero dark', '--nz-gradient-hero-dark'],
    ['CTA', '--nz-gradient-cta'],
    ['Surface soft', '--nz-gradient-surface-soft'],
    ['Panel', '--nz-gradient-panel'],
];

$motion = [
    ['Fast / linear', 'is-fast', '--nz-duration-fast + --nz-ease-linear'],
    ['Base / standard', 'is-base', '--nz-duration-base + --nz-ease-standard'],
    ['Slow / emphasized', 'is-slow', '--nz-duration-slow + --nz-ease-emphasized'],
    ['Deliberate / entrance', 'is-deliberate', '--nz-duration-deliberate + --nz-ease-entrance'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <title>Nazora Tech — Design Tokens Preview (Local)</title>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($tokensCss, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $tokensVersion; ?>">
  <link rel="stylesheet" href="<?php echo htmlspecialchars($previewCss, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $previewVersion; ?>">
</head>
<body class="nz-tokens-preview">
  <main class="nz-preview-wrap">
    <div class="nz-preview-banner" role="status">
      <span>Local-only preview · blocked outside localhost</span>
      <span>Phase 1.1 · tokens not activated on public pages</span>
    </div>

    <header class="nz-preview-hero">
      <div class="nz-preview-brand">
        <img src="<?php echo htmlspecialchars($logo, ENT_QUOTES, 'UTF-8'); ?>" width="180" height="82" alt="Nazora Tech logo">
      </div>
      <p class="nz-preview-kicker">Design system</p>
      <h1>Brand colors &amp; design tokens</h1>
      <p>
        Centralized tokens derived from the live Nazora logo and existing theme CSS.
        White-first corporate surfaces, navy hierarchy, and crimson accents used sparingly.
      </p>
      <div class="nz-preview-meta">
        <span class="nz-preview-chip">Primary #0b1526</span>
        <span class="nz-preview-chip">Accent #c41e3a</span>
        <span class="nz-preview-chip">Ink #121826</span>
        <span class="nz-preview-chip">Soft #f5f7fb</span>
      </div>
    </header>

    <section class="nz-preview-section" aria-labelledby="palette-title">
      <h2 id="palette-title">Brand palette</h2>
      <p>Core identity colors sampled from logo and current site tokens.</p>
      <div class="nz-swatch-grid">
        <?php foreach ($brandSwatches as [$label, $token, $hex]) : ?>
          <article class="nz-swatch">
            <div class="nz-swatch-chip" style="background: var(<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>);"></div>
            <div class="nz-swatch-meta">
              <strong><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></strong>
              <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
              <code><?php echo htmlspecialchars($hex, ENT_QUOTES, 'UTF-8'); ?></code>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="text-title">
      <h2 id="text-title">Text colors</h2>
      <p>Primary, secondary, muted, and inverse text for readable hierarchy.</p>
      <div class="nz-text-row">
        <?php foreach ($textSwatches as [$label, $token, $hex, $bg]) : ?>
          <article class="nz-text-card" style="background: <?php echo htmlspecialchars($bg, ENT_QUOTES, 'UTF-8'); ?>;">
            <h3 style="color: <?php echo htmlspecialchars($hex, ENT_QUOTES, 'UTF-8'); ?>;"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p style="color: <?php echo htmlspecialchars($hex, ENT_QUOTES, 'UTF-8'); ?>;">
              Nazora builds websites, apps, and software with clear delivery.
            </p>
            <code><?php echo htmlspecialchars($token . ' · ' . $hex, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="surface-title">
      <h2 id="surface-title">Background surfaces</h2>
      <p>White-first page canvas with soft alternate sections and dark statement surfaces.</p>
      <div class="nz-surface-row">
        <?php foreach ($surfaces as [$label, $token, $hex, $dark]) : ?>
          <article class="nz-surface-card<?php echo $dark ? ' is-dark' : ''; ?>" style="background: var(<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>);">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <code><?php echo htmlspecialchars($token . ' · ' . $hex, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="border-title">
      <h2 id="border-title">Borders</h2>
      <p>Hairline structural borders plus accent and focus edges.</p>
      <div class="nz-border-row">
        <?php foreach ($borders as [$label, $token, $value]) : ?>
          <article class="nz-border-card">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="nz-border-sample" style="border: 2px solid <?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>;"></div>
            <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="shadow-title">
      <h2 id="shadow-title">Shadow levels</h2>
      <p>Navy-tinted elevation — restrained, not multi-layer neon glow.</p>
      <div class="nz-shadow-row">
        <?php foreach ($shadows as [$label, $token]) : ?>
          <article class="nz-shadow-card">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="nz-shadow-sample" style="box-shadow: var(<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>);"></div>
            <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="radius-title">
      <h2 id="radius-title">Border radius</h2>
      <p>Editorial radii aligned with existing 10px / 16px site usage.</p>
      <div class="nz-radius-row">
        <?php foreach ($radii as [$label, $token]) : ?>
          <article class="nz-radius-card">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="nz-radius-sample" style="border-radius: var(<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>);"></div>
            <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="semantic-title">
      <h2 id="semantic-title">Semantic colors</h2>
      <p>Success, warning, error, and information — accessible on light surfaces.</p>
      <div class="nz-semantic-row">
        <?php foreach ($semantics as [$label, $fg, $bg, $border]) : ?>
          <article class="nz-semantic-card" style="background: var(<?php echo htmlspecialchars($bg, ENT_QUOTES, 'UTF-8'); ?>); border-color: var(<?php echo htmlspecialchars($border, ENT_QUOTES, 'UTF-8'); ?>); color: var(<?php echo htmlspecialchars($fg, ENT_QUOTES, 'UTF-8'); ?>);">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p style="margin:0;font-size:0.92rem;">Status message for <?php echo htmlspecialchars(strtolower($label), ENT_QUOTES, 'UTF-8'); ?> feedback.</p>
            <code><?php echo htmlspecialchars($fg, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="gradient-title">
      <h2 id="gradient-title">Brand gradients</h2>
      <p>Limited set for hero/CTA moments — not rainbow service cards.</p>
      <div class="nz-gradient-row">
        <?php foreach ($gradients as [$label, $token]) : ?>
          <article class="nz-gradient-card">
            <div class="nz-gradient-chip" style="background: var(<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>);"></div>
            <div class="nz-swatch-meta">
              <strong><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></strong>
              <code><?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?></code>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="state-title">
      <h2 id="state-title">Hover, active &amp; focus</h2>
      <p>Tab through the buttons to inspect focus rings. Reduced-motion collapses durations later.</p>
      <div class="nz-focus-demo">
        <button type="button">Primary action</button>
        <button type="button" class="is-accent">Accent action</button>
        <button type="button" class="is-ghost">Ghost action</button>
      </div>
    </section>

    <section class="nz-preview-section" aria-labelledby="motion-title">
      <h2 id="motion-title">Transitions &amp; easing</h2>
      <p>Duration + curve samples for future animation phases. Honors prefers-reduced-motion.</p>
      <div class="nz-motion-row">
        <?php foreach ($motion as [$label, $class, $tokenNote]) : ?>
          <article class="nz-motion-card">
            <h3><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></h3>
            <div class="nz-motion-track" aria-hidden="true">
              <span class="nz-motion-dot <?php echo htmlspecialchars($class, ENT_QUOTES, 'UTF-8'); ?>"></span>
            </div>
            <code><?php echo htmlspecialchars($tokenNote, ENT_QUOTES, 'UTF-8'); ?></code>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <footer class="nz-preview-footer">
      Tokens file: <code>assets/css/nazora-tokens.css</code> · Preview is not linked from the public site.
    </footer>
  </main>
</body>
</html>
