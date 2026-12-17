jQuery(document).ready(function ($) {
  var $sliderCarousel = $(".carousel-center");

  $sliderCarousel.slick({
    slidesToShow: 1,
    dots: false,
    centerMode: true,
    centerPadding: "20%", // Desktop: 20% of adjacent slides visible
    arrows: true,
    prevArrow: $(".prev-btn-cs"),
    nextArrow: $(".next-btn-cs"),
    responsive: [
      {
        breakpoint: 991, // Tablets and below
        settings: {
          centerPadding: "10%", // 5% for tablets/mobile
        },
      },
      {
        breakpoint: 576, // Small phones
        settings: {
          centerPadding: "10%", // 2% for very small screens
        },
      },
    ],
  });

  // Update counter function
  function updateCounter(slick, currentSlide) {
    var totalSlides = slick.slideCount;
    var currentSlideNumber = currentSlide + 1; // Convert to 1-indexed
    $(".slider-counter-cs").text(currentSlideNumber + "/" + totalSlides);
  }

  // Update counter on slide change
  $sliderCarousel.on("afterChange", function (event, slick, currentSlide) {
    updateCounter(slick, currentSlide);
  });

  // Initialize counter on page load
  $sliderCarousel.on("init", function (event, slick) {
    updateCounter(slick, 0);
  });

  // If slider is already initialized, update immediately
  if ($sliderCarousel.hasClass("slick-initialized")) {
    var slick = $sliderCarousel.slick("getSlick");
    updateCounter(slick, slick.currentSlide);
  }
});
