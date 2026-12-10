<?php
$loadNazoraHome = true;
$loadHomePremium = true;
include 'header.php';
?>

<main class="nz-home-premium" id="nz-top">

  <section class="nz-hp-hero">
    <div class="nz-hp-hero-bg" data-nz-parallax="0.12" aria-hidden="true"></div>
    <div class="container nz-hp-hero-grid">
      <div class="nz-hp-hero-copy">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Nazora Tech · Kolkata software studio</p>
        <h1 class="nz-hp-hero-title" data-nz-split>Turn your business idea into a website, app, or software that brings enquiries</h1>
        <p class="nz-hp-lead" data-nz-animate="fade-up" data-nz-delay="0.08"><?php echo htmlspecialchars(nz_pricing_summary_line(), ENT_QUOTES, 'UTF-8'); ?> — with written scope, milestone reviews, and support from our Kestopur, Kolkata team.</p>
        <ul class="nz-hp-hero-benefits" data-nz-stagger="li" data-nz-animate="fade-up">
          <li><i data-lucide="globe" aria-hidden="true"></i> Websites that convert visitors into calls and quotes</li>
          <li><i data-lucide="smartphone" aria-hidden="true"></i> Mobile apps with clear user flows and admin control</li>
          <li><i data-lucide="database" aria-hidden="true"></i> Business software that replaces scattered sheets</li>
          <li><i data-lucide="shield" aria-hidden="true"></i> Secure builds with practical after-launch support</li>
        </ul>
        <div class="nz-hp-actions" data-nz-animate="fade-up" data-nz-delay="0.16">
          <a class="nz-btn nz-btn-accent has-arrow" href="contact" data-nz-magnetic="0.28">Get a Free Quote<span class="nz-btn__arrow" aria-hidden="true"></span></a>
          <a class="nz-btn nz-btn-outline" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Discuss Your Project</a>
        </div>
        <p class="nz-hp-hero-note" data-nz-animate="fade-up" data-nz-delay="0.22">Transparent starting plans on <a href="pricing">pricing</a> · Or <a href="service">explore services</a></p>
      </div>
      <div class="nz-hp-hero-visual" data-nz-animate="scale" data-nz-start="top 95%" aria-hidden="true">
        <div class="nz-hp-stage">
          <svg class="nz-hp-stage-links" viewBox="0 0 480 420" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="nz-hp-draw" data-nz-draw d="M150 120C210 120 230 190 240 210" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
            <path class="nz-hp-draw" data-nz-draw d="M330 130C280 130 255 185 240 210" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
            <path class="nz-hp-draw" data-nz-draw d="M240 210V280" stroke="currentColor" stroke-width="1.5"/>
            <path class="nz-hp-draw" data-nz-draw d="M240 280C180 300 150 320 130 340" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
            <path class="nz-hp-draw" data-nz-draw d="M240 280C300 300 330 320 350 340" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
          </svg>

          <div class="nz-hp-card nz-hp-card--browser">
            <div class="nz-hp-card-chrome"><i></i><i></i><i></i><span>nazoratech.in</span></div>
            <div class="nz-hp-card-body">
              <span class="nz-hp-skel nz-hp-skel--accent"></span>
              <span class="nz-hp-skel"></span>
              <span class="nz-hp-skel nz-hp-skel--short"></span>
              <div class="nz-hp-card-grid"><span></span><span></span><span></span></div>
            </div>
            <em>Website</em>
          </div>

          <div class="nz-hp-card nz-hp-card--phone">
            <div class="nz-hp-phone-notch"></div>
            <div class="nz-hp-card-body">
              <span class="nz-hp-skel nz-hp-skel--accent"></span>
              <span class="nz-hp-skel"></span>
              <span class="nz-hp-skel nz-hp-skel--short"></span>
              <span class="nz-hp-pill"></span>
            </div>
            <em>Mobile App</em>
          </div>

          <div class="nz-hp-card nz-hp-card--hub">
            <i data-lucide="cpu" aria-hidden="true"></i>
            <strong>Software</strong>
          </div>

          <div class="nz-hp-card nz-hp-card--cloud">
            <i data-lucide="cloud" aria-hidden="true"></i>
            <div><strong>Cloud</strong><span>Reliable hosting &amp; sync</span></div>
          </div>

          <div class="nz-hp-card nz-hp-card--secure">
            <i data-lucide="shield-check" aria-hidden="true"></i>
            <div><strong>Security</strong><span>Protected access &amp; data</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-hp-intro nz-section-pad" id="nz-start">
    <div class="container nz-hp-intro-grid">
      <div class="nz-hp-intro-media" data-nz-mask data-nz-zoom>
        <picture>
          <source srcset="assets/images/home/scale-startup.webp" type="image/webp">
          <img src="assets/images/home/scale-startup.jpg" alt="Nazora Tech team collaboration" width="1152" height="864" loading="lazy" decoding="async">
        </picture>
      </div>
      <div class="nz-hp-intro-copy">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-right">Company</p>
        <h2 class="nz-hp-title" data-nz-animate="rise">A practical path from a short brief to a live product</h2>
        <p class="nz-hp-text" data-nz-animate="fade-up">We combine strategy, design, development, and support so projects stay focused — from Kestopur, Kolkata to teams across India.</p>
        <div class="nz-hp-intro-stats" data-nz-stagger=".nz-hp-stat">
          <?php
            $nzWebFrom = nz_pricing_from('website');
            $nzAppFrom = nz_pricing_from('app');
            $nzSoftFrom = nz_pricing_from('software');
          ?>
          <div class="nz-hp-stat"><strong><?php echo nz_pricing_format((int) $nzWebFrom['price']); ?></strong><span>Website packages from</span></div>
          <div class="nz-hp-stat"><strong><?php echo nz_pricing_format((int) $nzAppFrom['price']); ?></strong><span>App packages from</span></div>
          <div class="nz-hp-stat"><strong><?php echo nz_pricing_format((int) $nzSoftFrom['price']); ?></strong><span>Software from</span></div>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-hp-journey nz-section-pad" data-nz-timeline>
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade">Product journey</p>
        <h2 class="nz-hp-title" data-nz-animate="rise">Four steps to a clear launch</h2>
        <p class="nz-hp-lead" data-nz-animate="fade-up">A connected path from first brief to live product — transparent, paced, and reviewable at every milestone.</p>
      </div>
      <ol class="nz-hp-timeline" data-nz-progress>
        <li class="nz-hp-timeline-rail" aria-hidden="true">
          <span class="nz-hp-timeline-rail-track"></span>
          <span class="nz-hp-timeline-rail-fill" data-nz-progress-bar></span>
        </li>
        <li class="nz-hp-timeline-step" data-nz-timeline-step>
          <span class="nz-hp-timeline-node" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="1.5"/><path d="M13 20.5h14M20 13.5v14" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
          </span>
          <div class="nz-hp-timeline-copy">
            <em>01</em>
            <h3>Share the goal</h3>
            <p>Send a note or WhatsApp message. We only ask what we need for the first version.</p>
            <a href="contact">Start a brief →</a>
          </div>
        </li>
        <li class="nz-hp-timeline-step" data-nz-timeline-step>
          <span class="nz-hp-timeline-node" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="1.5"/><path d="M14 26V14h8.5a4 4 0 0 1 0 8H17M17 22l7 6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div class="nz-hp-timeline-copy">
            <em>02</em>
            <h3>See a starting plan</h3>
            <p><?php echo htmlspecialchars(nz_pricing_summary_line(), ENT_QUOTES, 'UTF-8'); ?>. The quote follows the scope.</p>
            <a href="pricing">View pricing →</a>
          </div>
        </li>
        <li class="nz-hp-timeline-step" data-nz-timeline-step>
          <span class="nz-hp-timeline-node" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="1.5"/><rect x="12" y="14" width="16" height="12" rx="2" stroke="currentColor" stroke-width="1.75"/><path d="M12 18h16" stroke="currentColor" stroke-width="1.75"/></svg>
          </span>
          <div class="nz-hp-timeline-copy">
            <em>03</em>
            <h3>Review real work</h3>
            <p>Open case studies for websites, apps, software, and brand marks before you decide.</p>
            <a href="portfolio">Open portfolio →</a>
          </div>
        </li>
        <li class="nz-hp-timeline-step" data-nz-timeline-step>
          <span class="nz-hp-timeline-node" aria-hidden="true">
            <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="1.5"/><path d="M14 24c1.8-3.2 4-4.8 6-4.8s4.2 1.6 6 4.8M17.2 17.2a2.8 2.8 0 1 0 5.6 0 2.8 2.8 0 0 0-5.6 0Z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/></svg>
          </span>
          <div class="nz-hp-timeline-copy">
            <em>04</em>
            <h3>Talk to the team</h3>
            <p>Ask a question on WhatsApp and get a clear next step from the Kolkata studio.</p>
            <a href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">Chat on WhatsApp →</a>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <section class="nz-hp-services nz-section-pad">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade">Core services</p>
        <h2 class="nz-hp-title" data-nz-animate="rise">Fuel your digital future with Nazora Tech</h2>
        <p class="nz-hp-lead" data-nz-animate="fade-up">Strategy, design, and engineering in one team — so your product ships faster and performs longer.</p>
      </div>
      <div class="nz-hp-service-grid" data-nz-stagger=".nz-hp-service" data-nz-animate="scale">
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-window-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">Website Development</h3>
          <p class="nz-card-text">Fast, SEO-ready business sites and affordable websites from Kestopur, Kolkata.</p>
          <a class="nz-card-link" href="service_details">Learn more</a>
        </article>
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-smartphone-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">App Development</h3>
          <p class="nz-card-text">Android and iOS apps with clean UX, secure APIs, and scalable backends.</p>
          <a class="nz-card-link" href="app_development_details">Learn more</a>
        </article>
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-database-2-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">Software Solutions</h3>
          <p class="nz-card-text">CRM, billing, and workflow dashboards for Salt Lake, New Town, and beyond.</p>
          <a class="nz-card-link" href="software_development_details">Learn more</a>
        </article>
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-megaphone-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">Digital Marketing</h3>
          <p class="nz-card-text">SEO, ads, and growth campaigns aligned with the products we build.</p>
          <a class="nz-card-link" href="digital_marketing_details">Learn more</a>
        </article>
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-robot-2-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">AI Automation</h3>
          <p class="nz-card-text">Practical enquiry sorting, notifications, and workflow support that save time.</p>
          <a class="nz-card-link" href="contact">Learn more</a>
        </article>
        <article class="nz-hp-service nz-card" data-nz-tilt="4">
          <div class="nz-icon-box nz-icon-box-soft"><i class="ri-tools-line" aria-hidden="true"></i></div>
          <h3 class="nz-card-title">Support &amp; Care</h3>
          <p class="nz-card-text">Post-launch fixes, updates, and guidance from our Kolkata team.</p>
          <a class="nz-card-link" href="contact">Learn more</a>
        </article>
      </div>
    </div>
  </section>

  <section class="nz-hp-why nz-section-pad">
    <div class="container nz-hp-why-grid">
      <div>
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Why choose us</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Your digital compass for focused delivery</h2>
        <ul class="nz-hp-checks" data-nz-stagger="li">
          <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>Comprehensive features</strong><span>Web, app, software, SEO, and AI under one roof.</span></div></li>
          <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>User-friendly interfaces</strong><span>UX customers and internal teams actually enjoy.</span></div></li>
          <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>Data-driven insights</strong><span>Dashboards that turn activity into decisions.</span></div></li>
          <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>Post-launch support</strong><span>Practical updates from our Kestopur team.</span></div></li>
        </ul>
      </div>
      <div class="nz-hp-why-panel" data-nz-animate="fade-left" data-nz-zoom>
        <picture>
          <source srcset="assets/images/home/mockup-app-phone.webp" type="image/webp">
          <img src="assets/images/home/mockup-app-phone.jpg" alt="Conceptual mobile app preview by Nazora Tech" width="720" height="1280" loading="lazy" decoding="async">
        </picture>
      </div>
    </div>
  </section>

  <section class="nz-hp-tech nz-section-pad-sm">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Technologies</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Stacks we ship with</h2>
      </div>
      <div class="nz-hp-tech-marquee" aria-label="Technology list">
        <div class="nz-hp-tech-track">
          <?php
          $techs = ['PHP', 'JavaScript', 'React', 'Node', 'Flutter', 'MySQL', 'WordPress', 'REST APIs', 'SEO', 'Cloud', 'WhatsApp API', 'Analytics'];
          foreach (array_merge($techs, $techs) as $t) {
              echo '<span class="nz-hp-tech-pill">' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '</span>';
          }
          ?>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-hp-excellence nz-section-pad">
    <div class="container">
      <div class="nz-hp-excellence-intro">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Engineering excellence</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Built for reliability after launch — not just at launch</h2>
        <p class="nz-hp-lead" data-nz-animate="fade-up">Technology depth, secure foundations, room to scale, and ongoing support from our Kolkata team.</p>
      </div>
      <div class="nz-hp-excellence-list" data-nz-stagger=".nz-hp-ex-row">
        <article class="nz-hp-ex-row" data-nz-animate="fade-up">
          <span class="nz-hp-ex-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 34V14l14-6 14 6v20l-14 6-14-6Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M24 16v22M10 14l14 8 14-8" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h3>Technology expertise</h3>
            <p>Modern stacks for websites, apps, and software — chosen for maintainability, performance, and the way your team will actually use the product.</p>
          </div>
        </article>
        <article class="nz-hp-ex-row" data-nz-animate="fade-up">
          <span class="nz-hp-ex-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 8l14 6v10c0 9.2-6.2 15.6-14 18-7.8-2.4-14-8.8-14-18V14l14-6Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/><path d="M18.5 24.5l4 4 7-8" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h3>Security by design</h3>
            <p>Access control, secure APIs, careful data handling, and practical hardening so customer information and business workflows stay protected.</p>
          </div>
        </article>
        <article class="nz-hp-ex-row" data-nz-animate="fade-up">
          <span class="nz-hp-ex-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 34h28M14 34V18h8v16M26 34V12h8v22" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h3>Scalable architecture</h3>
            <p>Systems structured to grow with branches, users, and integrations — without rewriting the foundation every time demand increases.</p>
          </div>
        </article>
        <article class="nz-hp-ex-row" data-nz-animate="fade-up">
          <span class="nz-hp-ex-icon" aria-hidden="true">
            <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="24" cy="24" r="14" stroke="currentColor" stroke-width="1.75"/><path d="M24 16v9l5 3" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <div>
            <h3>Ongoing support</h3>
            <p>Post-launch fixes, content updates, and practical guidance via phone, WhatsApp, and email — so delivery continues after go-live.</p>
          </div>
        </article>
      </div>
      <div class="nz-hp-actions" data-nz-animate="fade-up">
        <a class="nz-btn nz-btn-primary" href="service">Explore services</a>
        <a class="nz-btn nz-btn-outline" href="pricing">View starting plans</a>
      </div>
    </div>
  </section>

  <section class="nz-hp-industry nz-section-pad">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Industry</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Digital products built for how your industry works</h2>
      </div>
      <div class="nz-hp-industry-grid" data-nz-stagger=".nz-hp-industry-item">
        <?php
        $industries = [
          ['ri-shopping-cart-2-line', 'Retail', 'Storefronts, inventory flows, and customer journeys that keep checkout and operations aligned.'],
          ['ri-briefcase-4-line', 'Professional Services', 'Client portals, booking systems, and reporting tools that reduce admin and raise trust.'],
          ['ri-restaurant-2-line', 'Food & Beverage', 'Ordering, menus, delivery coordination, and brand sites for busy service teams.'],
          ['ri-graduation-cap-line', 'Education', 'Learning platforms, student portals, and content systems that keep cohorts engaged.'],
          ['ri-flashlight-line', 'Energy & Utilities', 'Dashboards, field workflows, and customer portals for complex operational data.'],
          ['ri-line-chart-line', 'Financial Services', 'Secure reporting, client onboarding, and insight tools with compliance-minded design.'],
        ];
        foreach ($industries as [$icon, $title, $copy]) :
        ?>
        <a class="nz-hp-industry-item" href="service">
          <div class="nz-icon-box"><i class="<?php echo $icon; ?>" aria-hidden="true"></i></div>
          <h3><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h3>
          <p><?php echo htmlspecialchars($copy, ENT_QUOTES, 'UTF-8'); ?></p>
          <span>Learn more →</span>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="nz-hp-scale nz-section-pad">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Business scale</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Tailored solutions for every growth stage</h2>
      </div>
      <div class="nz-hp-scale-grid" data-nz-stagger=".nz-hp-scale-card">
        <article class="nz-hp-scale-card"><h3>Startup</h3><p>Launch-ready websites and MVPs with clear pricing and fast iteration.</p><a href="pricing">Learn more →</a></article>
        <article class="nz-hp-scale-card"><h3>Small &amp; Micro Business</h3><p>Practical tools for sales, branding, and day-to-day digital presence.</p><a href="pricing">Learn more →</a></article>
        <article class="nz-hp-scale-card"><h3>Medium Enterprise</h3><p>Custom software, integrations, and reporting for growing teams.</p><a href="contact">Learn more →</a></article>
        <article class="nz-hp-scale-card"><h3>Multi-Branch</h3><p>Centralized systems that keep locations, data, and teams in sync.</p><a href="contact">Learn more →</a></article>
      </div>
    </div>
  </section>

  <section class="nz-hp-quotes nz-section-pad-sm">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">Client work</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Built for clarity and accountability</h2>
      </div>
      <div class="swiper nz-hp-swiper" data-nz-swiper='{"loop":true,"autoplay":{"delay":4500},"pagination":{"el":".nz-hp-swiper-dots"}}'>
        <div class="swiper-wrapper">
          <div class="swiper-slide"><blockquote class="nz-hp-quote"><p>Written scope, clear starting plans, and milestone reviews in plain language — before build starts.</p><cite>Delivery principles · Nazora Tech</cite></blockquote></div>
          <div class="swiper-slide"><blockquote class="nz-hp-quote"><p>Direct Kolkata &amp; Kestopur team for websites, apps, software, and AI automation across India.</p><cite>Local accountability · Nazora Tech</cite></blockquote></div>
          <div class="swiper-slide"><blockquote class="nz-hp-quote"><p>Mobile-first, SEO-ready builds engineered to turn local visitors into real enquiries.</p><cite>Product craft · Nazora Tech</cite></blockquote></div>
        </div>
        <div class="nz-hp-swiper-dots swiper-pagination" aria-hidden="true"></div>
      </div>
    </div>
  </section>

  <section class="nz-hp-consult nz-section-pad">
    <div class="container">
      <div class="nz-hp-consult-card">
        <form action="send_email.php" method="POST" class="nz-hp-form" data-form-id="home_consult">
          <div class="nz-form-hp" aria-hidden="true"><label>Website <input type="text" name="company_website" tabindex="-1" autocomplete="off"></label></div>
          <div class="nz-hp-form-row">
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
        <div class="nz-hp-consult-copy" data-nz-animate="fade-left">
          <p class="nz-hp-eyebrow">Free consultation</p>
          <h2 class="nz-hp-title">Tell us what you want to build</h2>
          <p class="nz-hp-text">Share a short brief and we will respond with a clear next step, timeline guidance, and practical recommendations.</p>
          <ul class="nz-hp-checks">
            <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>Full-stack delivery</strong><span>Websites, apps, software, SEO, and AI automation in Kolkata.</span></div></li>
            <li><i class="ri-check-line" aria-hidden="true"></i><div><strong>Kolkata-based team</strong><span>Serving Kestopur, Salt Lake, New Town, and remote teams across India.</span></div></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="nz-hp-faq nz-section-pad" id="faq">
    <div class="container">
      <div class="nz-hp-head is-center">
        <p class="nz-hp-eyebrow" data-nz-animate="fade-up">FAQ</p>
        <h2 class="nz-hp-title" data-nz-animate="fade-up">Frequently Asked Questions</h2>
      </div>
      <div class="faq-accordion init-wrap nz-hp-faq-list" data-nz-animate="fade-up">
        <div class="faq-item open">
          <h3 class="init-header">Who is Nazora Tech?</h3>
          <div class="init-body"><p>Nazora Tech is an independent website, app and software development company based in Kestopur, Kolkata, West Bengal. We help businesses across India with websites, mobile apps, custom software, digital marketing, and AI automation.</p></div>
        </div>
        <div class="faq-item">
          <h3 class="init-header">Do you build custom websites and business apps?</h3>
          <div class="init-body"><p>Yes. We build custom websites, mobile apps, and internal software systems that match your goals and budget.</p></div>
        </div>
        <div class="faq-item">
          <h3 class="init-header">Can I request AI automation for lead handling or workflow support?</h3>
          <div class="init-body"><p>Yes. We can design simple automation flows, chat support workflows, and process improvements to save time.</p></div>
        </div>
        <div class="faq-item">
          <h3 class="init-header">How quickly can you start a project?</h3>
          <div class="init-body"><p>After the consultation, we typically move quickly into planning and share the best next steps without delay.</p></div>
        </div>
        <div class="faq-item">
          <h3 class="init-header">Do you provide support after launch?</h3>
          <div class="init-body"><p>Yes. We offer support, maintenance, and practical guidance so the solution continues to perform after delivery.</p></div>
        </div>
      </div>
    </div>
  </section>

</main>

  <script src="assets/js/contact-form.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/contact-form.js'); ?>" defer></script>
  <script src="assets/js/nz-home-premium.js?v=<?php echo (int) @filemtime(__DIR__ . '/assets/js/nz-home-premium.js'); ?>" defer></script>

<?php include 'footer.php'; ?>
