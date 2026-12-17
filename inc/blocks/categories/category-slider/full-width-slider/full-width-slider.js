/**
 * Full Width Slider block: slick slider with a draggable scrollbar thumb.
 * Scoped per block instance; also runs in ACF/SCF editor previews.
 */
jQuery(function ($) {
  var uid = 0;

  function init($scope) {
    if (!$.fn.slick) return;

    $scope.each(function () {
      var $block = $(this);
      var $slider = $block.find('.carousel-full-width').first();
      if (!$slider.length || $slider.hasClass('slick-initialized')) return;
      if (!$slider.children().length) return;

      var $track = $block.find('.slider-scrollbar-track');
      var $thumb = $block.find('.slider-scrollbar-thumb');

      // infinite: false for a 1:1 mapping between slides and thumb positions.
      $slider.slick({
        slidesToShow: 1,
        dots: false,
        arrows: true,
        prevArrow: $block.find('.prev-btn-fw'),
        nextArrow: $block.find('.next-btn-fw'),
        infinite: false,
      });

      var slideCount = $slider.slick('getSlick').slideCount || 1;
      var thumbWidthPercent = 100 / slideCount;

      $thumb.css('width', thumbWidthPercent + '%');

      // Move the thumb when the slide changes.
      $slider.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
        $thumb.css('left', nextSlide * thumbWidthPercent + '%');
      });

      // Track click: jump to slide.
      $track.on('click', function (e) {
        if ($(e.target).is($thumb)) return; // thumb is handled by drag

        var percent = e.offsetX / $(this).width();
        var targetSlide = Math.floor(percent * slideCount);
        targetSlide = Math.min(Math.max(targetSlide, 0), slideCount - 1);

        $slider.slick('slickGoTo', targetSlide);
      });

      // Thumb drag.
      var isDragging = false;
      var startX = 0;
      var startLeftPercent = 0;
      var ns = '.siteFullWidthSlider' + ++uid;

      $thumb.on('mousedown', function (e) {
        isDragging = true;
        startX = e.pageX;
        startLeftPercent = $slider.slick('slickCurrentSlide') * thumbWidthPercent;
        $(this).addClass('dragging');
        e.preventDefault(); // prevent text selection
      });

      $(document).on('mousemove' + ns, function (e) {
        if (!isDragging) return;

        var deltaPercent = ((e.pageX - startX) / $track.width()) * 100;
        var newLeftPercent = Math.max(0, Math.min(startLeftPercent + deltaPercent, 100 - thumbWidthPercent));

        $thumb.css('left', newLeftPercent + '%');
      });

      $(document).on('mouseup' + ns, function () {
        if (!document.body.contains($block[0])) {
          $(document).off(ns); // block removed (editor re-render)
          return;
        }
        if (!isDragging) return;
        isDragging = false;
        $thumb.removeClass('dragging');

        // Snap to the nearest slide (jQuery returns "left" in px).
        var currentPercent = (parseFloat($thumb.css('left')) || 0) / $track.width();
        var nearestSlide = Math.round(currentPercent * slideCount);
        nearestSlide = Math.min(Math.max(nearestSlide, 0), slideCount - 1);

        $slider.slick('slickGoTo', nearestSlide);
      });
    });
  }

  init($('.block-full-width-slider'));

  if (window.acf) {
    window.acf.addAction('render_block_preview/type=theme-full-width-slider', function ($el) {
      init($el.find('.block-full-width-slider').addBack('.block-full-width-slider'));
    });
  }
});
