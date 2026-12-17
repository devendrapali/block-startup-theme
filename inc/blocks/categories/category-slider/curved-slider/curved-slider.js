/**
 * Curved Slider block: cards placed on a circle ("wheel") rotated with prev/next buttons.
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
(function () {
  'use strict';

  var GAP = 110;
  var DEG2RAD = Math.PI / 180;

  function initBlock(block) {
    if (!block || block.dataset.siteCurvedInit) return;

    var wheel = block.querySelector('.wheel');
    if (!wheel) return;

    var cards = Array.prototype.slice.call(wheel.querySelectorAll('.wheel__card'));
    if (!cards.length) return;

    block.dataset.siteCurvedInit = '1';

    var total = cards.length;
    var slice = 360 / total;
    var currentRotation = 0;
    var activeIndex = 0;

    // Place the cards evenly around the wheel.
    function setup() {
      var cardWidth = cards[0].offsetWidth;
      var circumference = total * (cardWidth + GAP);
      var radius = circumference / (2 * Math.PI);
      var center = radius;

      gsap.set(wheel, { width: radius * 2, height: radius * 2 });
      gsap.set(cards, {
        x: function (i) { return center + radius * Math.sin(i * slice * DEG2RAD); },
        y: function (i) { return center - radius * Math.cos(i * slice * DEG2RAD); },
        rotation: function (i) { return i * slice; },
        xPercent: -50,
        yPercent: -50,
      });
    }

    // Highlight the card closest to the top of the wheel.
    function updateActiveCard() {
      var normalizedRotation = ((currentRotation % 360) + 360) % 360;
      var closestIndex = 0;
      var closestDiff = Infinity;

      cards.forEach(function (card, i) {
        var cardAngle = (i * slice + normalizedRotation) % 360;
        if (cardAngle < 0) cardAngle += 360;
        var diff = Math.min(cardAngle, 360 - cardAngle);
        if (diff < closestDiff) {
          closestDiff = diff;
          closestIndex = i;
        }
      });

      cards.forEach(function (card, i) {
        card.classList.toggle('site-curved-active', i === closestIndex);
      });
    }

    function rotateWheel(direction) {
      activeIndex = (activeIndex + direction + total) % total;
      currentRotation = -slice * activeIndex;

      gsap.to(wheel, {
        rotation: currentRotation,
        duration: 1,
        ease: 'power2.inOut',
        onUpdate: updateActiveCard,
        onComplete: updateActiveCard,
      });
    }

    var prevBtn = block.querySelector('.wheel-btn.prev');
    var nextBtn = block.querySelector('.wheel-btn.next');
    if (prevBtn) prevBtn.addEventListener('click', function () { rotateWheel(-1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { rotateWheel(1); });

    function onResize() {
      if (!document.body.contains(block)) {
        window.removeEventListener('resize', onResize); // block removed (editor re-render)
        return;
      }
      setup();
    }

    setup();
    updateActiveCard();
    window.addEventListener('resize', onResize);
  }

  function init(scope) {
    if (typeof gsap === 'undefined') return;
    Array.prototype.forEach.call(scope, initBlock);
  }

  function run() {
    init(document.querySelectorAll('.block-curved-slider'));
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-curved-slider', function ($el) {
      init($el.find('.block-curved-slider').addBack('.block-curved-slider').get());
    });
  }
})();
