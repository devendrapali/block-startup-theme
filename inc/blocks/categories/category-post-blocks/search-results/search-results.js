/**
 * Search Results block: progressive enhancement only. The block works as a
 * plain GET form without this file.
 *  - Applies filters and sort as soon as they change (hides the Apply button).
 *  - Mobile: toggles the filter panel.
 */
(function () {
  function init(block) {
    if (block.dataset.ready) {
      return;
    }
    block.dataset.ready = '1';
    block.classList.add('is-js');

    var form = block.querySelector('[data-search-results-form]');
    var inEditor = !!block.closest('.editor-styles-wrapper, .block-editor-block-list__layout');
    if (form && inEditor) {
      // Never leave the editor from a preview.
      block.querySelectorAll('form').forEach(function (f) {
        f.addEventListener('submit', function (event) { event.preventDefault(); });
      });
    } else if (form) {
      form.addEventListener('change', function (event) {
        if (event.target.matches('[data-facet], [data-sort]')) {
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
        }
      });
    }

    block.querySelectorAll('[data-facets-toggle]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var open = !block.classList.contains('is-facets-open');
        block.classList.toggle('is-facets-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  }

  function run() {
    document.querySelectorAll('.block-search-results').forEach(init);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }

  // Block editor previews are re-rendered after load.
  if (window.acf && typeof window.acf.addAction === 'function') {
    window.acf.addAction('render_block_preview/type=theme-search-results', function ($el) {
      var el = $el && $el[0] ? $el[0] : $el;
      var block = el && el.querySelector ? el.querySelector('.block-search-results') : null;
      if (block) {
        init(block);
      }
    });
  }
})();
