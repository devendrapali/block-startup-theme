jQuery(function ($) {
  'use strict';

  // Block/restore page scroll while a popup is open.
  function toggleBodyScroll(shouldBlock) {
    $('body, html').css('overflow', shouldBlock ? 'hidden' : '');
  }

  $('.video-fullwidth').each(function () {
    var $block = $(this);

    if ($block.data('videoInit')) {
      return;
    }
    $block.data('videoInit', true);

    var $wrapper = $block.find('.video-wrapper').first();
    var $mainVideo = $wrapper.find('video.site-inline-player').first();
    var mainVideo = $mainVideo.get(0);
    var $videoControl = $wrapper.find('.js-video-control').first();
    var $playIcon = $videoControl.find('.play');
    var $pauseIcon = $videoControl.find('.pause');
    var $popupOverlay = $block.find('.video-popup-overlay').first();
    var popupVideo = $popupOverlay.find('.popup-video').get(0);
    var $openButton = $wrapper.find('.js-video-open').first();

    function syncControl() {
      if (!mainVideo) {
        return;
      }
      var playing = !mainVideo.paused;
      $playIcon.toggle(!playing);
      $pauseIcon.toggle(playing);
      $videoControl.attr('aria-label', playing ? 'Pause video' : 'Play video');
    }

    function safePlay(video) {
      if (!video || typeof video.play !== 'function') {
        return;
      }
      var promise = video.play();
      if (promise && typeof promise.catch === 'function') {
        promise.catch(function () {});
      }
    }

    // 1. Inline play/pause (self-hosted only).
    if (mainVideo) {
      syncControl();
      $mainVideo.on('play pause', syncControl);

      $videoControl.on('click', function (e) {
        e.stopPropagation();
        if (mainVideo.paused) {
          safePlay(mainVideo);
        } else {
          mainVideo.pause();
        }
      });
    }

    if (!$popupOverlay.length) {
      return;
    }

    function openPopup() {
      toggleBodyScroll(true);
      $popupOverlay.fadeIn(300);
      if (popupVideo) {
        popupVideo.muted = false;
        popupVideo.controls = true;
        safePlay(popupVideo);
      }
      $popupOverlay.find('.close-popup').trigger('focus');
    }

    function closePopup() {
      $popupOverlay.fadeOut(300, function () {
        if (popupVideo) {
          popupVideo.pause();
        }
      });
      toggleBodyScroll(false);

      // Resume the inline muted loop.
      if (mainVideo) {
        mainVideo.muted = true;
        mainVideo.loop = true;
        safePlay(mainVideo);
      }
      $openButton.trigger('focus');
    }

    // 2. Open: the title button, or anywhere on the info bar except the play/pause control.
    $wrapper.find('.video-info').on('click', function (e) {
      if ($(e.target).closest('.js-video-control').length) {
        return;
      }
      openPopup();
    });

    // 3. Close: the close button or a click on the backdrop.
    $popupOverlay.on('click', function (e) {
      if ($(e.target).is('.video-popup-overlay') || $(e.target).closest('.close-popup').length) {
        closePopup();
      }
    });

    // Escape closes the popup.
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && $popupOverlay.is(':visible')) {
        closePopup();
      }
    });
  });
});
