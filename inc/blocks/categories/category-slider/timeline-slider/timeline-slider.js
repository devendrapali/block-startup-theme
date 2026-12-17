jQuery(function ($) {
  const $mainSlider = $(".timeline-slider");
  const $navSlider = $(".timeline-nav");
  const FIRST_SLIDE_INDEX = 0;
  const FIRST_SLIDE_CLASS = 'timeline-initialized';

  $(".timeline-nav").slick({
    // autoplay:true,
    // autoplaySpeed:1000,
    slidesToShow: 5,
    slidesToScroll: 1,
    asNavFor: ".timeline-slider",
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

  $(".timeline-slider").slick({
    // autoplay:true,
    // autoplaySpeed:1000,
    slidesToShow: 1,
    slidesToScroll: 1,
    infinite: true,
    arrows: true,
    fade: true,
    prevArrow: $(".timeline-wrapper .post-prev"),
    nextArrow: $(".timeline-wrapper .post-next"),
    asNavFor: ".timeline-nav",
    centerMode: true,
    centerPadding: "0px",
    cssEase: "ease",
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

  function toggleFirstSlideClass(currentSlideIndex) {
    if (currentSlideIndex === FIRST_SLIDE_INDEX) {
        $navSlider.addClass(FIRST_SLIDE_CLASS);
    } else {
        $navSlider.removeClass(FIRST_SLIDE_CLASS);
    }
}


setTimeout(function() {
    if ($mainSlider.hasClass('slick-initialized')) {

        const currentSlide = $mainSlider.slick('slickCurrentSlide');
        toggleFirstSlideClass(currentSlide);
    }
}, 50); 


$mainSlider.on('afterChange', function(event, slick, currentSlide) {
 
    toggleFirstSlideClass(currentSlide);
});

});

/* 

jQuery(document).ready(function ($) {
  $(".timeline-nav").slick({
    // autoplay:true,
    // autoplaySpeed:1000,
    slidesToShow: 5,
    slidesToScroll: 1,
    asNavFor: ".timeline-slider",
    centerMode: false,
    variableWidth: false,
    focusOnSelect: true,
    mobileFirst: true,
    arrows: false,
    infinite: false,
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

  $(".timeline-slider").slick({
    // autoplay:true,
    // autoplaySpeed:1000,
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: true,
    fade: true,
    prevArrow: $(".timeline-wrapper .post-prev"),
    nextArrow: $(".timeline-wrapper .post-next"),
    asNavFor: ".timeline-nav",
    centerMode: true,
    centerPadding: "0px",
    cssEase: "ease",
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



jQuery(document).ready(function ($) {

  var $navSlider = $(".timeline-nav");
  var $mainSlider = $(".timeline-slider");
  var firstSlideIndex = 0;
  var customClass = 'test';

  // --- 1. Define the conditional function ---
  function checkFirstSlideStatus() {
 
      if ($mainSlider.find('[data-slick-index="' + firstSlideIndex + '"]').hasClass('slick-current')) {
          $navSlider.addClass(customClass);
          console.log("First slide is current. Added class 'test' to .timeline-nav.");
      } else {
          $navSlider.removeClass(customClass);
          console.log("First slide is NOT current. Removed class 'test' from .timeline-nav.");
      }
  }


  $mainSlider.on('init', function(event, slick){
      checkFirstSlideStatus();
  });

  $mainSlider.on('afterChange', function(event, slick, currentSlide) {
      if (currentSlide === firstSlideIndex) {
          $navSlider.addClass(customClass);
      } else {
          $navSlider.removeClass(customClass);
      }
  });



}); */