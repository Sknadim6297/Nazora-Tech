var Accordion = function(el, multiple) {
  this.el = el || {};
  this.multiple = multiple || false;

  var links = this.el.find('.init-header');
  links.on('click', {
      el: this.el,
      multiple: this.multiple
  }, this.dropdown)
}

Accordion.prototype.dropdown = function(e) {
  var $el = e.data.el;
  $this = $(this),
      $next = $this.next();

  $next.slideToggle(220, function () {
    if (window.NazoraPremium && window.NazoraPremium.api && typeof window.NazoraPremium.api.refreshScroll === 'function') {
      try { window.NazoraPremium.api.refreshScroll(); } catch (err) {}
    } else if (window.__nzMotion && typeof window.__nzMotion.scheduleRefresh === 'function') {
      window.__nzMotion.scheduleRefresh(60);
    }
  });
  $this.parent().toggleClass('open');

  if (!e.data.multiple) {
      $el.find('.init-body').not($next).slideUp(220).parent().removeClass('open');
  };
}
var accordion = new Accordion($('.init-wrap'), false);
