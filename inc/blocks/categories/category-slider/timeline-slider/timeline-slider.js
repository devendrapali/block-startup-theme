/**
 * Timeline Slider block: main fade slider synced with a year navigation slider.
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
jQuery(function ($) {
  var FIRST_SLIDE_INDEX = 0;
  // Added to .timeline-nav while the first slide is active (styling hook).
  var FIRST_SLIDE_CLASS = 'timeline-initialized';

  function init($scope) {
    if (!$.fn.slick) return;

    $scope.each(function () {
      var $block = $(this);
      var $mainSlider = $block.find('.timeline-slider').first();
      var $navSlider = $block.find('.timeline-nav').first();
      if (!$mainSlider.length || $mainSlider.hasClass('slick-initialized')) return;
      if (!$mainSlider.children('.timeline-slide').length) return;

      function toggleFirstSlideClass(currentSlideIndex) {
        $navSlider.toggleClass(FIRST_SLIDE_CLASS, currentSlideIndex === FIRST_SLIDE_INDEX);
      }

      $mainSlider.on('init', function () {
        toggleFirstSlideClass(FIRST_SLIDE_INDEX);
      });
      $mainSlider.on('afterChange', function (event, slick, currentSlide) {
        toggleFirstSlideClass(currentSlide);
      });

      if ($navSlider.length) {
        $navSlider.slick({
          slidesToShow: 5,
          slidesToScroll: 1,
          asNavFor: $mainSlider,
          centerMode: false,
          variableWidth: false,
          focusOnSelect: true,
          mobileFirst: true,
          arrows: false,
          infinite: true,
          responsive: [
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 5,
              },
            },
            {
              breakpoint: 0,
              settings: {
                slidesToShow: 3,
                slidesToScroll: 2,
              },
            },
          ],
        });
      }

      $mainSlider.slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        infinite: true,
        arrows: true,
        fade: true,
        prevArrow: $block.find('.timeline-wrapper .post-prev'),
        nextArrow: $block.find('.timeline-wrapper .post-next'),
        asNavFor: $navSlider.length ? $navSlider : null,
        centerMode: true,
        centerPadding: '0px',
        cssEase: 'ease',
        edgeFriction: 0.5,
        mobileFirst: true,
        speed: 500,
        responsive: [
          {
            breakpoint: 0,
            settings: {
              centerMode: false,
            },
          },
          {
            breakpoint: 768,
            settings: {
              centerMode: true,
            },
          },
        ],
      });
    });
  }

  init($('.block-timeline-carousel'));

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-timeline-slider', function ($el) {
      init($el.find('.block-timeline-carousel').addBack('.block-timeline-carousel'));
    });
  }
});
