/**
 * WooCommerce product filter: shared front-end logic for the "Product Filter" and
 * "Product List – All" blocks. Registered as `theme-product-filter` in inc/woocommerce-ajax.php,
 * which also prints the config (window.themeProductFilter: ajaxUrl, action, nonce, i18n).
 *
 * Each `.js-product-filter` block root is an independent instance. After results change the root
 * fires a `themepf:updated` CustomEvent (detail: { letters, append, total, hasMore }) that the
 * block's own script can listen to (e.g. the A–Z navigation).
 */
(function () {
  'use strict';

  var cfg = window.themeProductFilter;
  var SEARCH_DELAY = 400;

  function i18n(key) {
    return (cfg && cfg.i18n && cfg.i18n[key]) || '';
  }

  function fill(template, value) {
    return String(template).replace(/%[ds]/, String(value));
  }

  function toArray(list) {
    return Array.prototype.slice.call(list || []);
  }

  function isEditor(root) {
    return !!(root.closest('.editor-styles-wrapper') || root.closest('.block-editor-block-list__layout') ||
      document.body.classList.contains('wp-admin'));
  }

  function initBlock(root) {
    if (!cfg || root.getAttribute('data-pf-ready') || isEditor(root)) {
      return;
    }
    root.setAttribute('data-pf-ready', '1');

    var settings;
    try {
      settings = JSON.parse(root.getAttribute('data-settings') || '{}');
    } catch (e) {
      return;
    }

    var form = root.querySelector('.js-pf-form');
    var search = root.querySelector('.js-pf-search');
    var results = root.querySelector('.js-pf-results');
    var status = root.querySelector('.js-pf-status');
    var empty = root.querySelector('.js-pf-empty');
    var more = root.querySelector('.js-pf-more');
    var chips = root.querySelector('.js-pf-chips');
    var sale = root.querySelector('.js-pf-sale');
    var stock = root.querySelector('.js-pf-stock');
    var sort = root.querySelector('.js-pf-sort');
    var catSelect = root.querySelector('select.js-pf-cat');
    var catLabel = root.querySelector('.js-pf-cat-label');
    var catLabelDefault = catLabel ? catLabel.textContent : '';

    if (!results) {
      return;
    }

    var page = settings.page || 1;
    var controller = null;
    var requestId = 0;
    var timer = null;
    var lastKey = '';

    function catBoxes() {
      return toArray(root.querySelectorAll('input.js-pf-cat'));
    }

    function getState() {
      var cats = [];
      if (catSelect) {
        if (catSelect.value) {
          cats.push(catSelect.value);
        }
      } else {
        catBoxes().forEach(function (box) {
          if (box.checked) {
            cats.push(box.value);
          }
        });
      }
      return {
        search: search ? search.value.trim() : '',
        categories: cats,
        on_sale: !!(sale && sale.checked),
        in_stock: !!(stock && stock.checked),
        sort: sort ? sort.value : (settings.sort || '')
      };
    }

    function stateKey(state) {
      return JSON.stringify(state);
    }

    /* ---------- URL <-> state ---------- */

    // Apply ?search=, ?category= (comma separated slugs), ?on_sale=1, ?in_stock=1, ?sort= to the
    // controls. Values are only compared with existing control values, never inserted as HTML or
    // used in selectors.
    function applyUrlState() {
      var params;
      try {
        params = new URLSearchParams(window.location.search);
      } catch (e) {
        return;
      }

      if (search && params.has('search')) {
        search.value = (params.get('search') || '').slice(0, 100);
      }

      if (params.has('category')) {
        var wanted = (params.get('category') || '').split(',').map(function (s) {
          return s.trim().toLowerCase();
        });
        if (catSelect) {
          catSelect.value = '';
          toArray(catSelect.options).forEach(function (opt) {
            if (opt.value && wanted.indexOf(opt.value) !== -1 && !catSelect.value) {
              catSelect.value = opt.value;
            }
          });
        } else {
          catBoxes().forEach(function (box) {
            box.checked = wanted.indexOf(box.value) !== -1;
          });
        }
      }

      if (sale && params.has('on_sale')) {
        sale.checked = params.get('on_sale') === '1';
      }
      if (stock && params.has('in_stock')) {
        stock.checked = params.get('in_stock') === '1';
      }
      if (sort && params.has('sort')) {
        var wantedSort = params.get('sort');
        toArray(sort.options).forEach(function (opt) {
          if (opt.value === wantedSort) {
            sort.value = wantedSort;
          }
        });
      }
    }

    function syncUrl(state) {
      if (!window.history || typeof window.history.replaceState !== 'function') {
        return;
      }
      var url;
      try {
        url = new URL(window.location.href);
      } catch (e) {
        return;
      }
      var p = url.searchParams;
      if (state.search) { p.set('search', state.search); } else { p.delete('search'); }
      if (state.categories.length) { p.set('category', state.categories.join(',')); } else { p.delete('category'); }
      if (state.on_sale) { p.set('on_sale', '1'); } else { p.delete('on_sale'); }
      if (state.in_stock) { p.set('in_stock', '1'); } else { p.delete('in_stock'); }
      if (sort && state.sort && state.sort !== settings.default_sort) { p.set('sort', state.sort); } else { p.delete('sort'); }
      window.history.replaceState(window.history.state, '', url.toString());
    }

    /* ---------- UI helpers ---------- */

    function setStatus(total) {
      if (!status) {
        return;
      }
      if (total === 0) {
        status.textContent = i18n('none');
      } else if (total === 1) {
        status.textContent = i18n('foundOne');
      } else {
        status.textContent = fill(i18n('found'), total);
      }
    }

    function setBusy(busy) {
      root.classList.toggle('is-loading', busy);
      results.setAttribute('aria-busy', busy ? 'true' : 'false');
      if (more) {
        more.disabled = busy;
      }
    }

    function selectedCategoryLabels() {
      if (catSelect) {
        var opt = catSelect.options[catSelect.selectedIndex];
        return opt && opt.value ? [{ label: opt.getAttribute('data-label') || opt.textContent, el: opt }] : [];
      }
      return catBoxes().filter(function (box) {
        return box.checked;
      }).map(function (box) {
        return { label: box.getAttribute('data-label') || box.value, el: box };
      });
    }

    function updateCatLabel() {
      if (!catLabel) {
        return;
      }
      var selected = selectedCategoryLabels();
      if (!selected.length) {
        catLabel.textContent = catLabelDefault;
      } else if (selected.length === 1) {
        catLabel.textContent = selected[0].label;
      } else {
        catLabel.textContent = fill(i18n('selectedCat'), selected.length);
      }
    }

    function renderChips() {
      if (!chips) {
        return;
      }
      var clearItem = chips.querySelector('.clear-all-item');
      toArray(chips.querySelectorAll('.dynamic-filter-item')).forEach(function (node) {
        node.parentNode.removeChild(node);
      });

      var state = getState();
      var items = [];

      if (state.search) {
        items.push({
          label: fill(i18n('keyword'), '"' + state.search + '"'),
          clear: function () { search.value = ''; }
        });
      }
      selectedCategoryLabels().forEach(function (cat) {
        items.push({
          label: cat.label,
          clear: function () {
            if (catSelect) {
              catSelect.value = '';
            } else {
              cat.el.checked = false;
            }
          }
        });
      });
      if (state.on_sale) {
        items.push({ label: i18n('onSale'), clear: function () { sale.checked = false; } });
      }
      if (state.in_stock) {
        items.push({ label: i18n('inStock'), clear: function () { stock.checked = false; } });
      }

      items.forEach(function (item) {
        var li = document.createElement('li');
        li.className = 'dynamic-filter-item';
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'filter-chip';
        btn.setAttribute('aria-label', fill(i18n('remove'), item.label));
        var text = document.createElement('span');
        text.textContent = item.label;
        var x = document.createElement('span');
        x.className = 'site-remove-icon';
        x.setAttribute('aria-hidden', 'true');
        x.textContent = '\u2715';
        btn.appendChild(text);
        btn.appendChild(x);
        btn.addEventListener('click', function () {
          item.clear();
          onChange();
          if (search) {
            search.focus();
          }
        });
        li.appendChild(btn);
        if (clearItem) {
          chips.insertBefore(li, clearItem);
        } else {
          chips.appendChild(li);
        }
      });

      if (clearItem) {
        clearItem.hidden = items.length === 0;
      }
    }

    /* ---------- Results ---------- */

    function findGroup(letter) {
      var children = results.children;
      for (var i = 0; i < children.length; i++) {
        if (children[i].getAttribute('data-letter') === letter) {
          return children[i];
        }
      }
      return null;
    }

    function insertHtml(html, append) {
      var tpl = document.createElement('template');
      tpl.innerHTML = html || '';

      if (!append) {
        results.innerHTML = '';
        results.appendChild(tpl.content);
        return;
      }

      if (settings.layout === 'az') {
        // Merge letter groups: items of a letter that is already shown go into its list.
        toArray(tpl.content.children).forEach(function (group) {
          var existing = findGroup(group.getAttribute('data-letter'));
          var list = existing && existing.querySelector('ul');
          if (list) {
            toArray(group.querySelectorAll('ul > li')).forEach(function (li) {
              list.appendChild(li);
            });
          } else {
            results.appendChild(group);
          }
        });
      } else {
        results.appendChild(tpl.content);
      }
    }

    function render(data, append) {
      var linksBefore = results.querySelectorAll('a[href]').length;
      var total = parseInt(data.total, 10) || 0;

      insertHtml(data.html, append);

      if (empty) {
        empty.hidden = total > 0;
      }
      if (more) {
        more.hidden = !data.has_more;
      }
      setStatus(total);

      // After "load more", move focus to the first new product link.
      if (append) {
        var links = toArray(results.querySelectorAll('a[href]'));
        var first = links.slice(linksBefore).filter(function (a) {
          return a.getAttribute('tabindex') !== '-1';
        })[0];
        if (first) {
          first.focus();
        }
      }

      var detail = { letters: data.letters || null, append: append, total: total, hasMore: !!data.has_more };
      var event;
      try {
        event = new CustomEvent('themepf:updated', { detail: detail });
      } catch (e) {
        event = document.createEvent('CustomEvent');
        event.initCustomEvent('themepf:updated', false, false, detail);
      }
      root.dispatchEvent(event);
    }

    function fetchResults(append) {
      var state = getState();
      var nextPage = append ? page + 1 : 1;

      if (controller) {
        controller.abort();
      }
      controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
      var id = ++requestId;

      var body = new URLSearchParams();
      body.append('action', cfg.action);
      body.append('nonce', cfg.nonce);
      body.append('layout', settings.layout || 'grid');
      body.append('uid', settings.uid || '');
      body.append('per_page', settings.per_page || '');
      (settings.base || []).forEach(function (termId) {
        body.append('base[]', termId);
      });
      ['show_image', 'show_price', 'show_rating', 'show_badge', 'show_cart'].forEach(function (key) {
        body.append(key, settings[key] ? '1' : '0');
      });
      body.append('search', state.search);
      state.categories.forEach(function (slug) {
        body.append('categories[]', slug);
      });
      body.append('on_sale', state.on_sale ? '1' : '0');
      body.append('in_stock', state.in_stock ? '1' : '0');
      body.append('sort', state.sort || '');
      body.append('page', String(nextPage));

      setBusy(true);

      fetch(cfg.ajaxUrl, {
        method: 'POST',
        credentials: 'same-origin',
        body: body,
        signal: controller ? controller.signal : undefined
      })
        .then(function (response) {
          return response.json().then(function (json) {
            if (!response.ok || !json || !json.success) {
              throw new Error('request failed');
            }
            return json.data;
          });
        })
        .then(function (data) {
          if (id !== requestId) {
            return; // A newer request has been sent.
          }
          page = parseInt(data.page, 10) || nextPage;
          render(data, append);
          setBusy(false);
        })
        .catch(function (err) {
          if ((err && err.name === 'AbortError') || id !== requestId) {
            return;
          }
          setBusy(false);
          if (status) {
            status.textContent = i18n('error');
          }
        });
    }

    function onChange() {
      clearTimeout(timer);
      var state = getState();
      var key = stateKey(state);
      renderChips();
      updateCatLabel();
      if (key === lastKey) {
        return;
      }
      lastKey = key;
      syncUrl(state);
      fetchResults(false);
    }

    function clearAll() {
      if (search) { search.value = ''; }
      if (catSelect) { catSelect.value = ''; }
      catBoxes().forEach(function (box) { box.checked = false; });
      if (sale) { sale.checked = false; }
      if (stock) { stock.checked = false; }
      if (sort && settings.default_sort) { sort.value = settings.default_sort; }
      onChange();
    }

    /* ---------- Custom category dropdown ---------- */

    toArray(root.querySelectorAll('.js-pf-toggle')).forEach(function (toggle) {
      var panel = document.getElementById(toggle.getAttribute('aria-controls'));
      if (!panel || !root.contains(panel)) {
        return;
      }
      function setOpen(open) {
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        panel.classList.toggle('active', open);
      }
      toggle.addEventListener('click', function () {
        setOpen(toggle.getAttribute('aria-expanded') !== 'true');
      });
      panel.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          setOpen(false);
          toggle.focus();
        }
      });
      toggle.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          setOpen(false);
        }
      });
      document.addEventListener('click', function (e) {
        if (!toggle.contains(e.target) && !panel.contains(e.target)) {
          setOpen(false);
        }
      });
    });

    /* ---------- Events ---------- */

    if (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        onChange();
      });
    }
    if (search) {
      search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(onChange, SEARCH_DELAY);
      });
    }
    root.addEventListener('change', function (e) {
      var t = e.target;
      if (t.classList && (t.classList.contains('js-pf-cat') || t.classList.contains('js-pf-sale') ||
        t.classList.contains('js-pf-stock') || t.classList.contains('js-pf-sort'))) {
        onChange();
      }
    });
    toArray(root.querySelectorAll('.js-pf-clear')).forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        clearAll();
        if (search) {
          search.focus();
        }
      });
    });
    if (more) {
      more.addEventListener('click', function () {
        fetchResults(true);
      });
    }

    /* ---------- Init ---------- */

    var renderedKey = stateKey(getState());
    applyUrlState();
    lastKey = stateKey(getState());
    renderChips();
    updateCatLabel();
    if (typeof settings.total !== 'undefined') {
      setStatus(parseInt(settings.total, 10) || 0);
    }
    if (lastKey !== renderedKey) {
      // The page was served without the URL state (e.g. from a cache): load matching results.
      fetchResults(false);
    }
  }

  function initAll() {
    toArray(document.querySelectorAll('.js-product-filter')).forEach(initBlock);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
