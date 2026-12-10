/**
 * Pricing page category tabs (Phase 7).
 */
(function () {
  'use strict';
  var root = document.querySelector('[data-nz-price-tabs]');
  if (!root) return;

  var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-nz-tab]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[data-nz-panel]'));

  function activate(key) {
    tabs.forEach(function (tab) {
      var on = tab.getAttribute('data-nz-tab') === key;
      tab.classList.toggle('is-active', on);
      tab.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    panels.forEach(function (panel) {
      var on = panel.getAttribute('data-nz-panel') === key;
      panel.classList.toggle('is-active', on);
      if (on) panel.removeAttribute('hidden');
      else panel.setAttribute('hidden', '');
    });
    if (window.NazoraPremium && window.NazoraPremium.api && typeof window.NazoraPremium.api.refreshScroll === 'function') {
      try { window.NazoraPremium.api.refreshScroll(); } catch (e) {}
    } else if (window.__nzMotion && typeof window.__nzMotion.scheduleRefresh === 'function') {
      window.__nzMotion.scheduleRefresh(40);
    }
  }

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      activate(tab.getAttribute('data-nz-tab'));
    });
  });

  var hash = (location.hash || '').replace('#', '');
  if (hash && document.querySelector('[data-nz-panel="' + hash + '"]')) {
    activate(hash);
  }

  window.addEventListener('hashchange', function () {
    var next = (location.hash || '').replace('#', '');
    if (next && document.querySelector('[data-nz-panel="' + next + '"]')) activate(next);
  });
})();
