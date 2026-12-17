/**
 * Product Filter block: mobile "Filter products" panel.
 * Search, filters, sorting and AJAX results are handled by the shared script
 * assets/js/woo-product-filter.js (dependency `theme-product-filter`).
 */
(function () {
  'use strict';

  function initBlock(root) {
    if (root.getAttribute('data-pf-mobile-ready')) {
      return;
    }
    root.setAttribute('data-pf-mobile-ready', '1');

    var toggle = root.querySelector('.js-pf-mobile-toggle');
    var panel = root.querySelector('.filter-options-wrap');
    var close = root.querySelector('.js-pf-mobile-close');
    if (!toggle || !panel) {
      return;
    }

    function setOpen(open) {
      panel.classList.toggle('filter-clicked', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        var first = panel.querySelector('input, select, button');
        if (first) {
          first.focus();
        }
      }
    }

    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });

    if (close) {
      close.addEventListener('click', function () {
        setOpen(false);
        toggle.focus();
      });
    }

    panel.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && panel.classList.contains('filter-clicked')) {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  function initAll() {
    Array.prototype.forEach.call(document.querySelectorAll('.block-product-filter'), initBlock);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
