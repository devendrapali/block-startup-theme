/**
 * Center Slider block: centred slick slider with a "current/total" counter.
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
jQuery(function ($) {
  function init($scope) {
    if (!$.fn.slick) return;

    $scope.each(function () {
      var $block = $(this);
      var $sliderCarousel = $block.find('.carousel-center').first();
      if (!$sliderCarousel.length || $sliderCarousel.hasClass('slick-initialized')) return;

      var $counter = $block.find('.slider-counter-cs');

      function updateCounter(slick, currentSlide) {
        $counter.text(currentSlide + 1 + '/' + slick.slideCount);
      }

      // Bind before init so the "init" event is caught.
      $sliderCarousel.on('init', function (event, slick) {
        updateCounter(slick, 0);
      });
      $sliderCarousel.on('afterChange', function (event, slick, currentSlide) {
        updateCounter(slick, currentSlide);
      });

      $sliderCarousel.slick({
        slidesToShow: 1,
        dots: false,
        centerMode: true,
        centerPadding: '20%', // Desktop: 20% of adjacent slides visible
        arrows: true,
        prevArrow: $block.find('.prev-btn-cs'),
        nextArrow: $block.find('.next-btn-cs'),
        responsive: [
          {
            breakpoint: 991, // Tablets and below
            settings: {
              centerPadding: '10%',
            },
          },
          {
            breakpoint: 576, // Small phones
            settings: {
              centerPadding: '10%',
            },
          },
        ],
      });
    });
  }

  init($('.block-carousel-center'));

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-center-slider', function ($el) {
      init($el.find('.block-carousel-center').addBack('.block-carousel-center'));
    });
  }
});
