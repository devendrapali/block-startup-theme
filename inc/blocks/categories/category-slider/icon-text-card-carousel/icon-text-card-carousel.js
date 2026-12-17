/**
 * icon-text-card-carousel block: responsive slick carousel (unslicked below 768px).
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
jQuery(function ($) {
  var uid = 0;

  function init($scope) {
    if (!$.fn.slick) return;

    $scope.each(function () {
      var $block = $(this);
      var $slider = $block.find('.icon-text-carousel .card-row').first();
      if (!$slider.length || $block.data('siteSliderInit')) return;
      $block.data('siteSliderInit', true);

      var settings = {
        centerMode: false,
        slidesToShow: 3,
        slidesToScroll: 1,
        infinite: false,
        arrows: true,
        prevArrow: $block.find('.prev-btn-card'),
        nextArrow: $block.find('.next-btn-card'),
        responsive: [
          {
            breakpoint: 991,
            settings: {
              slidesToShow: 2,
            },
          },
          {
            breakpoint: 767,
            settings: 'unslick', // Disable slick below 768px
          },
        ],
      };

      // Initialize Slick only if width >= 768px
      function initSlick() {
        if ($(window).width() >= 768) {
          if (!$slider.hasClass('slick-initialized')) {
            $slider.slick(settings);
          }
        } else if ($slider.hasClass('slick-initialized')) {
          $slider.slick('unslick');
        }
      }

      var ns = '.siteIconTextCarousel' + ++uid;
      initSlick();
      $(window).on('resize' + ns, function () {
        // Drop the handler once the block is gone (editor re-render).
        if (!document.body.contains($block[0])) {
          $(window).off('resize' + ns);
          return;
        }
        initSlick();
      });
    });
  }

  init($('.block-icon-text-card-carousel'));

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-icon-text-card-carousel', function ($el) {
      init($el.find('.block-icon-text-card-carousel').addBack('.block-icon-text-card-carousel'));
    });
  }
});
