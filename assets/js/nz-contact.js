/**
 * Contact page helpers — package hint from catalog select (Phase 8).
 */
(function () {
  'use strict';
  var select = document.querySelector('[data-nz-package-select]');
  var hint = document.querySelector('[data-nz-package-hint]');
  if (!select || !hint) return;

  function syncHint() {
    var opt = select.options[select.selectedIndex];
    if (!opt || !opt.value) {
      hint.textContent = 'Prices come from the approved catalog, not from URL parameters.';
      return;
    }
    hint.textContent = 'Selected: ' + opt.textContent.trim();
  }

  select.addEventListener('change', syncHint);
})();
