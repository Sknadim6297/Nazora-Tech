<?php
/** Shared premium service sidebar. Expects $nzSvcActive: website|app|software|marketing */
$nzSvcActive = $nzSvcActive ?? '';
?>
<aside class="nz-p-side">
  <nav class="nz-p-side-nav" aria-label="Service links">
    <a href="service_details" class="<?php echo $nzSvcActive === 'website' ? 'is-active' : ''; ?>">Website Design &amp; Development</a>
    <a href="app_development_details" class="<?php echo $nzSvcActive === 'app' ? 'is-active' : ''; ?>">Application Development</a>
    <a href="software_development_details" class="<?php echo $nzSvcActive === 'software' ? 'is-active' : ''; ?>">Software Solutions</a>
    <a href="digital_marketing_details" class="<?php echo $nzSvcActive === 'marketing' ? 'is-active' : ''; ?>">Digital Marketing</a>
    <a href="pricing">View Pricing Plans</a>
    <a href="contact">Request a Quote</a>
  </nav>
  <div class="nz-p-side-cta">
    <h3><?php echo htmlspecialchars($nzSvcSideTitle ?? 'Need a clear quote?', ENT_QUOTES, 'UTF-8'); ?></h3>
    <p><?php echo htmlspecialchars($nzSvcSideCopy ?? 'Share your requirements with our Kestopur, Kolkata team for scope, timeline, and a starting plan.', ENT_QUOTES, 'UTF-8'); ?></p>
    <a class="nz-btn nz-btn-accent" href="contact">Get in Touch</a>
    <a class="nz-btn nz-btn-outline-light" style="margin-top:.65rem;width:100%;justify-content:center" href="<?php echo site_whatsapp_url(); ?>" target="_blank" rel="noopener">WhatsApp</a>
  </div>
</aside>
