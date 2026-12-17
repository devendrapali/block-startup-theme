/**
 * Product List – All block: A–Z navigation and scroll-spy.
 * Search, filters and AJAX results are handled by the shared script
 * assets/js/woo-product-filter.js (dependency `theme-product-filter`), which fires
 * `themepf:updated` on the block root whenever the results change.
 */
(function () {
  'use strict';

  var MAX_AUTO_LOADS = 20;

  function toArray(list) {
    return Array.prototype.slice.call(list || []);
  }

  function initBlock(root) {
    if (root.getAttribute('data-az-ready')) {
      return;
    }
    root.setAttribute('data-az-ready', '1');

    var nav = root.querySelector('.js-pf-letters');
    var results = root.querySelector('.js-pf-results');
    var more = root.querySelector('.js-pf-more');
    if (!nav || !results) {
      return;
    }

    var links = toArray(nav.querySelectorAll('.product-label'));
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var available = links.filter(function (link) {
      return !link.classList.contains('item-no-content');
    }).map(function (link) {
      return link.getAttribute('data-letter');
    });
    var pending = null;
    var autoLoads = 0;
    var observer = null;

    function findGroup(letter) {
      var children = results.children;
      for (var i = 0; i < children.length; i++) {
        if (children[i].getAttribute('data-letter') === letter) {
          return children[i];
        }
      }
      return null;
    }

    function lettersInDom() {
      return toArray(results.children).map(function (group) {
        return group.getAttribute('data-letter');
      }).filter(Boolean);
    }

    function setAvailable(letters) {
      available = letters;
      links.forEach(function (link) {
        var letter = link.getAttribute('data-letter');
        var on = letters.indexOf(letter) !== -1;
        link.classList.toggle('item-no-content', !on);
        if (on) {
          link.removeAttribute('aria-disabled');
          link.removeAttribute('tabindex');
        } else {
          link.setAttribute('aria-disabled', 'true');
          link.setAttribute('tabindex', '-1');
          link.classList.remove('is-active');
        }
        if (letter === '#') {
          link.hidden = !on;
        }
      });
    }

    function setActive(letter) {
      links.forEach(function (link) {
        var active = link.getAttribute('data-letter') === letter;
        link.classList.toggle('is-active', active);
        if (active) {
          link.setAttribute('aria-current', 'true');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    }

    function goTo(letter) {
      var group = findGroup(letter);
      if (group) {
        pending = null;
        group.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        var heading = group.querySelector('h3');
        if (heading) {
          heading.focus({ preventScroll: true });
        }
        setActive(letter);
        return;
      }
      // Letter not loaded yet: load the next page and try again when it arrives.
      if (more && !more.hidden && !more.disabled && autoLoads < MAX_AUTO_LOADS) {
        pending = letter;
        autoLoads++;
        more.click();
      } else {
        pending = null;
      }
    }

    function observe() {
      if (observer) {
        observer.disconnect();
      }
      if (!('IntersectionObserver' in window)) {
        return;
      }
      observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            setActive(entry.target.getAttribute('data-letter'));
          }
        });
      }, { rootMargin: '0px 0px -60% 0px', threshold: 0 });
      toArray(results.querySelectorAll('.product-lists-card')).forEach(function (card) {
        observer.observe(card);
      });
    }

    nav.addEventListener('click', function (e) {
      var link = e.target.closest ? e.target.closest('.product-label') : null;
      if (!link || !nav.contains(link)) {
        return;
      }
      e.preventDefault();
      if (link.getAttribute('aria-disabled') === 'true') {
        return;
      }
      autoLoads = 0;
      goTo(link.getAttribute('data-letter'));
    });

    root.addEventListener('themepf:updated', function (e) {
      var detail = e.detail || {};
      if (Array.isArray(detail.letters)) {
        setAvailable(detail.letters);
      } else if (!detail.append) {
        setAvailable(lettersInDom());
      } else {
        setAvailable(available.concat(lettersInDom().filter(function (l) {
          return available.indexOf(l) === -1;
        })));
      }
      observe();
      if (pending) {
        goTo(pending);
      }
    });

    observe();
  }

  function initAll() {
    toArray(document.querySelectorAll('.block-all-product-lists')).forEach(initBlock);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
