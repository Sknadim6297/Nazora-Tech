/**
 * Nazora chrome — sticky header, drawer a11y, back-to-top (Phase 4).
 * Works with legacy menu.js; does not enable Lenis/page motion by default.
 */
(function () {
  'use strict';

  var header = document.querySelector('.nz-site-header');
  var menu = document.querySelector('.menu-block');
  var overlay = document.querySelector('.menu-overlay');
  var triggers = document.querySelectorAll('.nz-menu-btn, .mobile-menu-trigger, .optech-header-barger');
  var closeBtn = document.querySelector('.mobile-menu-close');
  var backTop = document.querySelector('.nz-back-top');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var lastFocus = null;

  function menuOpen() {
    return !!(menu && menu.classList.contains('active'));
  }

  function setExpanded(open) {
    triggers.forEach(function (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.body.classList.toggle('nz-nav-lock', open);
    if (menu) menu.setAttribute('aria-hidden', open ? 'false' : 'true');
  }

  function focusables(root) {
    return root
      ? Array.prototype.slice.call(
          root.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
        )
      : [];
  }

  function trapFocus(e) {
    if (!menuOpen() || e.key !== 'Tab' || !menu) return;
    var nodes = focusables(menu);
    if (!nodes.length) return;
    var first = nodes[0];
    var last = nodes[nodes.length - 1];
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  }

  function syncHeaderOffset() {
    if (!header) return;
    var h = Math.ceil(header.getBoundingClientRect().height) || 72;
    document.documentElement.style.setProperty('--nz-header-h', h + 'px');
    var floats = document.querySelector('.floating-contact-actions');
    if (floats && backTop) {
      var stack = Math.ceil(floats.getBoundingClientRect().height + 24);
      document.documentElement.style.setProperty('--nz-float-stack', Math.max(stack, 96) + 'px');
    }
  }

  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
    if (backTop) backTop.classList.toggle('is-visible', window.scrollY > 480);
  }

  function syncMenuState() {
    var open = menuOpen();
    setExpanded(open);
    if (open) {
      lastFocus = document.activeElement;
      var focusTarget = menu.querySelector('.mobile-menu-close, .nav-link-item, a');
      if (focusTarget) focusTarget.focus();
    } else if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus();
      lastFocus = null;
    }
  }

  var obs;
  if (menu && typeof MutationObserver !== 'undefined') {
    obs = new MutationObserver(syncMenuState);
    obs.observe(menu, { attributes: true, attributeFilter: ['class'] });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menuOpen()) {
      if (overlay) overlay.click();
      else if (closeBtn) closeBtn.click();
      else if (menu) menu.classList.remove('active');
      if (overlay) overlay.classList.remove('active');
      setExpanded(false);
    }
    trapFocus(e);
  });

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', syncHeaderOffset, { passive: true });
  if (header && typeof ResizeObserver !== 'undefined') {
    new ResizeObserver(syncHeaderOffset).observe(header);
  }
  syncHeaderOffset();
  onScroll();

  if (backTop) {
    backTop.addEventListener('click', function () {
      var lenis = (window.__nzMotion && window.__nzMotion.getLenis && window.__nzMotion.getLenis())
        || (window.NazoraPremium && window.NazoraPremium.api && window.NazoraPremium.api.getLenis && window.NazoraPremium.api.getLenis());
      if (lenis && typeof lenis.scrollTo === 'function') lenis.scrollTo(0);
      else window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
    });
  }

  /* Premium bundle stays available on window; chrome does not auto-start page motion/Lenis. */
  if (menu && !menu.hasAttribute('aria-hidden')) menu.setAttribute('aria-hidden', 'true');
  setExpanded(false);
})();
