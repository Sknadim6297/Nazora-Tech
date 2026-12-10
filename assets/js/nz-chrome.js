/**
 * Nazora chrome — sticky header, drawer a11y, back-to-top (Phase 4 / 11.3).
 * Works with legacy menu.js; does not enable Lenis/page motion by default.
 */
(function () {
  'use strict';

  var header = document.querySelector('.nz-site-header');
  var menu = document.querySelector('.menu-block');
  var overlay = document.querySelector('.menu-overlay');
  var triggers = document.querySelectorAll('.nz-menu-btn, .mobile-menu-trigger');
  var closeBtn = document.querySelector('.mobile-menu-close');
  var backTop = document.querySelector('.nz-back-top');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var lastFocus = null;
  var lockY = 0;

  function menuOpen() {
    return !!(menu && menu.classList.contains('active'));
  }

  function setExpanded(open) {
    triggers.forEach(function (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    if (open) {
      if (!document.body.classList.contains('nz-nav-lock')) {
        lockY = window.scrollY || window.pageYOffset || 0;
        document.body.style.top = '-' + lockY + 'px';
        document.body.classList.add('nz-nav-lock');
      }
    } else if (document.body.classList.contains('nz-nav-lock')) {
      document.body.classList.remove('nz-nav-lock');
      document.body.style.top = '';
      window.scrollTo(0, lockY);
    }

    if (menu) menu.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (overlay) overlay.setAttribute('aria-hidden', open ? 'false' : 'true');
  }

  function focusables(root) {
    return root
      ? Array.prototype.slice.call(
          root.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
        ).filter(function (el) {
          return !el.hasAttribute('disabled') && el.offsetParent !== null;
        })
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
    var h = Math.ceil(header.getBoundingClientRect().height) || 64;
    document.documentElement.style.setProperty('--nz-header-h', h + 'px');
    var floats = document.querySelector('.floating-contact-actions');
    if (floats && backTop) {
      var stack = Math.ceil(floats.getBoundingClientRect().height + 20);
      document.documentElement.style.setProperty('--nz-float-stack', Math.max(stack, 88) + 'px');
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

  if (menu && typeof MutationObserver !== 'undefined') {
    var obs = new MutationObserver(syncMenuState);
    obs.observe(menu, { attributes: true, attributeFilter: ['class'] });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menuOpen()) {
      if (overlay) overlay.click();
      else if (closeBtn) closeBtn.click();
      else if (menu) {
        menu.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
      }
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

  if (menu && !menu.hasAttribute('aria-hidden')) menu.setAttribute('aria-hidden', 'true');
  if (overlay) overlay.setAttribute('aria-hidden', 'true');
  setExpanded(false);
})();
