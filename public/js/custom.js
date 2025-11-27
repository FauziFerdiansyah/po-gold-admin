(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); return; }
    document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    var toggle = document.getElementById('toggle-filters');
    var panel = document.getElementById('filters');
    if (toggle && panel) {
      toggle.addEventListener('click', function () {
        var visible = panel.style.display !== 'none';
        if (visible) {
          panel.style.display = 'none';
          toggle.textContent = 'Show Filters';
        } else {
          panel.style.display = 'block';
          toggle.textContent = 'Hide Filters';
        }
      });
    }

    var brandEls = document.querySelectorAll('[data-toggle="brand-hover"]');
    for (var i = 0; i < brandEls.length; i++) {
      brandEls[i].addEventListener('mouseenter', function (e) {
        e.currentTarget.style.boxShadow = '0 4px 12px rgba(212,175,55,0.35)';
      });
      brandEls[i].addEventListener('mouseleave', function (e) {
        e.currentTarget.style.boxShadow = 'none';
      });
    }
  });
})();

