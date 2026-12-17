jQuery(document).ready(function ($) {
  var $slider = $(".carousel-full-width");
  var $track = $(".slider-scrollbar-track");
  var $thumb = $(".slider-scrollbar-thumb");

  // Initialize Slick with infinite: false for 1:1 mapping
  $slider.slick({
    slidesToShow: 1,
    dots: false,
    arrows: true,
    prevArrow: $(".prev-btn-fw"),
    nextArrow: $(".next-btn-fw"),
    infinite: false,
  });

  // --- Synchronization Logic ---

  var slideCount = $slider.slick("getSlick").slideCount;
  var thumbWidthPercent = 100 / slideCount;

  // Set initial thumb width
  $thumb.css("width", thumbWidthPercent + "%");

  // Update thumb position when slider changes
  $slider.on("beforeChange", function (event, slick, currentSlide, nextSlide) {
    var newLeft = nextSlide * thumbWidthPercent;
    $thumb.css("left", newLeft + "%");
  });

  // Track Click: Jump to slide
  $track.on("click", function (e) {
    // Ignore if clicking on the thumb itself (handled by drag)
    if ($(e.target).is($thumb)) return;

    var trackWidth = $(this).width();
    var clickX = e.offsetX;
    var percent = clickX / trackWidth;

    var targetSlide = Math.floor(percent * slideCount);
    // Ensure bounds
    targetSlide = Math.min(Math.max(targetSlide, 0), slideCount - 1);

    $slider.slick("slickGoTo", targetSlide);
  });

  // Thumb Drag: Logic
  var isDragging = false;
  var startX, startLeftPercent;

  $thumb.on("mousedown", function (e) {
    isDragging = true;
    startX = e.pageX;
    // Get current left percentage
    var currentLeft = parseFloat($(this).css("left")) || 0;
    var trackWidth = $track.width();
    startLeftPercent = (currentLeft / trackWidth) * 100; // Convert px to % if needed, usually css left is px if set by jquery css but we set % above.
    // Wait, jQuery .css('left') returns pixels.
    // Let's rely on the visual position.

    // Better: use the index based calculation
    var currentIndex = $slider.slick("slickCurrentSlide");
    startLeftPercent = currentIndex * thumbWidthPercent;

    $(this).addClass("dragging");
    e.preventDefault(); // Prevent text selection
  });

  $(document).on("mousemove", function (e) {
    if (!isDragging) return;

    var trackWidth = $track.width();
    var deltaX = e.pageX - startX;
    var deltaPercent = (deltaX / trackWidth) * 100;
    var newLeftPercent = startLeftPercent + deltaPercent;

    // Constrain
    newLeftPercent = Math.max(
      0,
      Math.min(newLeftPercent, 100 - thumbWidthPercent)
    );

    $thumb.css("left", newLeftPercent + "%");

    // Optional: Real-time update (throttled) or wait for mouseup.
    // Real-time might be jittery. Let's do it on mouseup for "slick" behavior,
    // OR just update the slide if the index changes significantly.
  });

  $(document).on("mouseup", function (e) {
    if (!isDragging) return;
    isDragging = false;
    $thumb.removeClass("dragging");

    // Calculate nearest slide based on final position
    var trackWidth = $track.width();
    var currentLeftPx = parseFloat($thumb.css("left"));
    var currentPercent = currentLeftPx / trackWidth;

    // Nearest index
    var nearestSlide = Math.round(currentPercent * slideCount);
    nearestSlide = Math.min(Math.max(nearestSlide, 0), slideCount - 1);

    $slider.slick("slickGoTo", nearestSlide);
  });
});
