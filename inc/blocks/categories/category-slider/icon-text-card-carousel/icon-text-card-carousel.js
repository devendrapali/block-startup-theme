jQuery(document).ready(function ($) {
    var $slider = $('.icon-text-carousel .card-row');
    var settings = {
      centerMode: false,
      slidesToShow: 3,
      slidesToScroll: 1,
      infinite: false,
      arrows: true,
      prevArrow: $('.prev-btn-card'),
      nextArrow: $('.next-btn-card'),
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
      } else {
        if ($slider.hasClass('slick-initialized')) {
          $slider.slick('unslick');
        }
      }
    }
  
    // Run on load and resize
    initSlick();
    $(window).on('resize', function () {
      initSlick();
    });
  });
  