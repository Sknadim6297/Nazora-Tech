<?php
require_once __DIR__ . '/includes/site_config.php';
$loadPagePremium = true;
$pageBreadcrumbs = [
  ['name' => 'Home', 'url' => site_url('')],
  ['name' => 'About Us', 'url' => site_url('about_us')],
];
include 'header.php';
?>

<main class="nz-page" id="nz-top">
  <div class="optech-breadcrumb nz-breadcrumb">
    <div class="container">
      <h1 class="post__title">About Nazora Tech</h1>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ul>
          <li><a href="./">Home</a></li>
          <li aria-current="page">About Us</li>
        </ul>
      </nav>
    </div>
  </div>

  <section class="nz-p-hero">
    <div class="container nz-p-hero-grid">
      <div>
        <p class="nz-p-eyebrow" data-nz-animate="fade-up">Nazora Tech</p>
        <h2 class="nz-p-title" data-nz-animate="fade-up">A Kolkata studio for websites, apps, and business software</h2>
        <p class="nz-p-lead" data-nz-animate="fade-up">Nazora Tech helps growing businesses turn an idea into a working product. We design and build websites, mobile apps, custom software, and AI automation with a clear scope, regular updates, and support after launch.</p>
        <p class="nz-p-lead" data-nz-animate="fade-up">We work from Kestopur, Kolkata, with startups and established teams that want practical delivery: honest timelines, readable code, and a product people can actually use.</p>
        <div class="nz-p-actions" data-nz-animate="fade-up">
          <a class="nz-btn nz-btn-accent" href="contact">Book a free consultation</a>
          <a class="nz-btn nz-btn-outline" href="service">See our services</a>
        </div>
      </div>
      <ul class="nz-p-trust" data-nz-stagger="li">
        <li><i data-lucide="map-pin" aria-hidden="true"></i><div><strong>Based in Kolkata</strong><span>Serving Kestopur, Salt Lake, New Town, West Bengal, and clients across India.</span></div></li>
        <li><i data-lucide="file-text" aria-hidden="true"></i><div><strong>Scope before we build</strong><span>Goals, timeline, and pricing are agreed before development starts.</span></div></li>
        <li><i data-lucide="message-circle" aria-hidden="true"></i><div><strong>Updates you can follow</strong><span>You see progress in plain language, not only at the end.</span></div></li>
        <li><i data-lucide="shield-check" aria-hidden="true"></i><div><strong>Support after launch</strong><span>Fixes, improvements, and guidance once the product is live.</span></div></li>
      </ul>
    </div>
  </section>

  <section class="nz-p-pad-sm">
    <div class="container">
      <div class="nz-p-facts" data-nz-stagger=".nz-p-fact">
        <div class="nz-p-fact"><strong>3</strong><span>Founder and partners you work with directly</span></div>
        <div class="nz-p-fact"><strong><?php echo nz_pricing_format((int) nz_pricing_from('website')['price']); ?></strong><span>Website packages from</span></div>
        <div class="nz-p-fact"><strong>4</strong><span>Core practices: web, app, software, growth</span></div>
        <div class="nz-p-fact"><strong>1</strong><span>Team you can reach in Kolkata</span></div>
      </div>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container nz-p-split">
      <div class="nz-p-media" data-nz-animate="fade-right" data-nz-mask>
        <picture>
          <source srcset="assets/images/home/scale-startup.webp" type="image/webp">
          <img src="assets/images/home/scale-startup.jpg" alt="Nazora Tech collaboration in Kolkata" width="1152" height="864" loading="lazy" decoding="async">
        </picture>
      </div>
      <div>
        <p class="nz-p-eyebrow" data-nz-animate="fade-up">Company introduction</p>
        <h2 class="nz-p-title" data-nz-animate="fade-up">Practical digital products for how businesses actually operate</h2>
        <p class="nz-p-lead" data-nz-animate="fade-up">Startups come to us for a first website or app. Established businesses come when their tools no longer match how they operate. In both cases we stay close to the work: one team, one point of contact, and a product that fits the business.</p>
        <div class="nz-p-actions" data-nz-animate="fade-up">
          <a class="nz-btn nz-btn-primary" href="team">Meet the team</a>
          <a class="nz-btn nz-btn-outline" href="pricing">View starting plans</a>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-p-head" data-nz-animate="fade-up">
        <p class="nz-p-eyebrow">Mission &amp; vision</p>
        <h2 class="nz-p-title">What we aim for with every engagement</h2>
      </div>
      <div class="nz-p-mission" data-nz-stagger="article">
        <article>
          <h3>Mission</h3>
          <p>Help businesses across Kolkata and India launch websites, apps, and software with clear scope, honest pricing, and delivery they can follow — so digital tools support real sales and operations.</p>
        </article>
        <article>
          <h3>Vision</h3>
          <p>Be the technology partner teams keep after the first project: dependable builds, transparent communication, and practical support long after go-live.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container">
      <p class="nz-p-eyebrow" data-nz-animate="fade-up">Core values</p>
      <h2 class="nz-p-title" data-nz-animate="fade-up">How we work with your business</h2>
      <div class="nz-p-values" data-nz-stagger=".nz-p-value">
        <article class="nz-p-value">
          <span class="nz-p-value-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="12" stroke="currentColor" stroke-width="1.75"/><path d="M11 16l3.5 3.5L21 13" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg></span>
          <div><h3>Clear communication</h3><p>Questions get a direct answer. You know what is done, what is next, and what it costs.</p></div>
        </article>
        <article class="nz-p-value">
          <span class="nz-p-value-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><rect x="6" y="8" width="20" height="16" rx="3" stroke="currentColor" stroke-width="1.75"/><path d="M10 14h12M10 18h8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg></span>
          <div><h3>Transparent pricing</h3><p>Estimates are tied to the scope, so the project does not drift without a conversation. <?php echo htmlspecialchars(nz_pricing_summary_line(), ENT_QUOTES, 'UTF-8'); ?>.</p></div>
        </article>
        <article class="nz-p-value">
          <span class="nz-p-value-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M8 22V10l8-3 8 3v12l-8 3-8-3Z" stroke="currentColor" stroke-width="1.75"/><path d="M16 12v12" stroke="currentColor" stroke-width="1.75"/></svg></span>
          <div><h3>Built to be maintained</h3><p>We write software your next update can build on, with support after go-live.</p></div>
        </article>
        <article class="nz-p-value">
          <span class="nz-p-value-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="16" r="12" stroke="currentColor" stroke-width="1.75"/><circle cx="16" cy="16" r="4" stroke="currentColor" stroke-width="1.75"/></svg></span>
          <div><h3>Focused on results</h3><p>Pages, apps, and tools are judged by enquiries, speed, and how easily your team uses them.</p></div>
        </article>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container nz-p-split is-flip">
      <div>
        <p class="nz-p-eyebrow" data-nz-animate="fade-up">Expertise</p>
        <h2 class="nz-p-title" data-nz-animate="fade-up">Services shaped around how your business works</h2>
        <p class="nz-p-lead" data-nz-animate="fade-up">Each engagement starts with the outcome you need, then we choose the product that fits: a website, an app, internal software, or an automation that saves time.</p>
        <ul class="nz-p-checks" data-nz-stagger="li">
          <li><i data-lucide="globe" aria-hidden="true"></i><span>Website development for enquiry-led business sites</span></li>
          <li><i data-lucide="smartphone" aria-hidden="true"></i><span>App development for Android and iOS</span></li>
          <li><i data-lucide="database" aria-hidden="true"></i><span>Software solutions for CRM, billing, and workflows</span></li>
          <li><i data-lucide="bot" aria-hidden="true"></i><span>Growth, SEO, and AI automation support</span></li>
        </ul>
      </div>
      <div class="nz-p-media" data-nz-animate="fade-left" data-nz-mask>
        <picture>
          <source srcset="assets/images/home/scale-enterprise.webp" type="image/webp">
          <img src="assets/images/home/scale-enterprise.jpg" alt="Business teams planning digital products" width="1152" height="864" loading="lazy" decoding="async">
        </picture>
      </div>
    </div>
  </section>

  <section class="nz-p-pad nz-p-soft">
    <div class="container">
      <div class="nz-p-form-wrap">
        <form class="nz-p-form" action="send_email.php" method="POST" data-form-id="about_consult">
          <div class="nz-form-hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>
          <div class="nz-p-form-row">
            <input type="text" name="name" placeholder="Your name" required>
            <input type="tel" name="phone" placeholder="Phone number" required>
          </div>
          <input type="email" name="email" placeholder="Email address" required>
          <select name="service" required>
            <option value="" selected disabled>Select service</option>
            <option value="Website Development">Website Development</option>
            <option value="App Development">App Development</option>
            <option value="Software Development">Software Development</option>
            <option value="SEO">SEO</option>
            <option value="AI Automation">AI Automation</option>
          </select>
          <textarea name="message" placeholder="Write your message" required></textarea>
          <button type="submit" class="nz-btn nz-btn-accent nz-btn-block">Send Message</button>
        </form>
        <div data-nz-animate="fade-left">
          <p class="nz-p-eyebrow">Talk to Nazora Tech</p>
          <h2 class="nz-p-title">Tell us what you want to build</h2>
          <p class="nz-p-lead">Share a short brief. We reply with a practical next step, a timeline range, and the right way to start.</p>
          <ul class="nz-p-checks">
            <li><i data-lucide="map-pin" aria-hidden="true"></i><span>Kestopur, Kolkata, India</span></li>
            <li><i data-lucide="phone" aria-hidden="true"></i><span><a href="<?php echo site_phone_tel(); ?>"><?php echo site_phone_display(); ?></a></span></li>
            <li><i data-lucide="mail" aria-hidden="true"></i><span><a href="mailto:<?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(site_contact_email(), ENT_QUOTES, 'UTF-8'); ?></a></span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-p-pad">
    <div class="container">
      <div class="nz-p-cta" data-nz-animate="fade-up">
        <div>
          <h2>Ready to start your project?</h2>
          <p>Book a free consultation and we will map the first version of your website, app, or software.</p>
        </div>
        <div class="nz-p-actions">
          <a class="nz-btn nz-btn-accent" href="contact">Contact us now</a>
          <a class="nz-btn nz-btn-outline-light" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/contact-form.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/contact-form.js'); ?>" defer></script>
<script src="assets/js/nz-pages-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-pages-premium.js'); ?>" defer></script>

<?php include 'footer.php'; ?>
