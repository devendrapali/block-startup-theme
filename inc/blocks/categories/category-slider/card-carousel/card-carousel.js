/**
 * card-carousel block: responsive slick carousel (unslicked below 768px).
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
jQuery(function ($) {
  var uid = 0;

  function init($scope) {
    if (!$.fn.slick) return;

    $scope.each(function () {
      var $block = $(this);
      var $slider = $block.find('.carousel-card-wrapper').first();
      if (!$slider.length || $block.data('siteSliderInit')) return;
      $block.data('siteSliderInit', true);

      var settings = {
        centerMode: false,
        slidesToShow: 3,
        slidesToScroll: 1,
        infinite: false,
        arrows: true,
        prevArrow: $block.find('.prev-btn'),
        nextArrow: $block.find('.next-btn'),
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

      var ns = '.siteCardCarousel' + ++uid;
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

  init($('.block-card-carousel'));

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-card-carousel', function ($el) {
      init($el.find('.block-card-carousel').addBack('.block-card-carousel'));
    });
  }
});
