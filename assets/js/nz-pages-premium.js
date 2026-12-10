/**
 * Premium inner pages motion bootstrap.
 */
(function () {
  'use strict';
  if (!document.body || !document.body.classList.contains('nazora-page')) return;

  document.documentElement.classList.add('nz-hp-motion');
  window.NZ_SKIP_REVEAL = true;

  var booted = false;
  var fallbackTimer = null;

  function revealFallback() {
    document.querySelectorAll(
      '.nz-page [data-nz-animate], .nz-page [data-nz-stagger] > *, .nz-page [data-nz-timeline-step], .nz-page [data-nz-mask]'
    ).forEach(function (el) {
      if (!el.classList.contains('nz-motion-done')) {
        el.style.opacity = '1';
        el.style.visibility = 'visible';
        el.style.transform = 'none';
        el.style.willChange = 'auto';
        el.classList.add('nz-motion-done', 'nz-motion-live');
      }
    });
  }

  function refreshAfterImages() {
    var api = window.NazoraPremium && window.NazoraPremium.api;
    if (api && typeof api.refreshScroll === 'function') {
      try { api.refreshScroll(); } catch (e) {}
    } else if (window.__nzMotion && window.__nzMotion.scheduleRefresh) {
      window.__nzMotion.scheduleRefresh(80);
    }
  }

  function boot() {
    var api = window.NazoraPremium && window.NazoraPremium.api;
    if (!api || typeof api.initNazoraMotion !== 'function') return false;
    if (booted) return true;
    booted = true;

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var narrow = window.innerWidth < 992;
    var touch = 'ontouchstart' in window || (navigator.maxTouchPoints || 0) > 0;

    api.initNazoraMotion({
      scope: document.querySelector('.nz-page') || document,
      smoothScroll: !reduce && !narrow && !touch,
      reducedMotion: reduce,
      lenis: { duration: 0.78, wheelMultiplier: 0.9 },
    }).then(function () {
      if (typeof api.hydrateNazoraIcons === 'function') {
        try { api.hydrateNazoraIcons(document.querySelector('.nz-page') || document); } catch (e) {}
      }
      refreshAfterImages();
      window.addEventListener('load', refreshAfterImages, { once: true });
    }).catch(function () {
      revealFallback();
    });

    if (fallbackTimer) clearTimeout(fallbackTimer);
    fallbackTimer = setTimeout(revealFallback, reduce ? 400 : 2600);
    return true;
  }

  function wait(n) {
    if (boot()) return;
    if (n > 50) {
      revealFallback();
      return;
    }
    setTimeout(function () { wait(n + 1); }, 80);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { wait(0); });
  } else {
    wait(0);
  }
})();
