jQuery(document).ready(function ($) {
  const $mainVideoWrapper = $('.video-wrapper');
  const $mainVideo = $mainVideoWrapper.find('.site-inline-player');
  const $popupOverlay = $('.video-popup-overlay');
  const $popupVideo = $('.popup-video');
  const $videoControl = $('.js-video-control');
  const $playIcon = $videoControl.find('.play');
  const $pauseIcon = $videoControl.find('.pause');

  // --- Utility Function to Block/Restore Scroll ---
  const toggleBodyScroll = (shouldBlock) => {
      if (shouldBlock) {
          // Block scrolling when the modal is open
          $('body, html').css('overflow', 'hidden');
      } else {
          // Restore scrolling when the modal is closed
          $('body, html').css('overflow', '');
      }
  };


  // --- 1. Inline Video Play/Pause Control (Self-hosted only) ---
  if ($mainVideo.is('video')) {
      // Initial icon state
      if ($mainVideo.get(0).paused === false) {
           $playIcon.hide();
           $pauseIcon.show();
      } else {
           $playIcon.show();
           $pauseIcon.hide();
      }

      $videoControl.on('click', function (e) {
          e.stopPropagation();

          if ($mainVideo.get(0).paused) {
              $mainVideo.get(0).play();
              $playIcon.hide();
              $pauseIcon.show();
          } else {
              $mainVideo.get(0).pause();
              $playIcon.show();
              $pauseIcon.hide();
          }
      });
  }


  // --- 2. Popup Opening ---
  $('.video-info').on('click', function () {
      // 🚨 NEW: Block background scrolling
      toggleBodyScroll(true);

      $popupOverlay.fadeIn(300);
      $popupVideo.prop('muted', false).prop('controls', true).get(0).play();
  });

  // --- 3. Popup Closing ---
  $('.close-popup, .video-popup-overlay').on('click', function (e) {
      // Prevent closing when clicking on the content inside the popup
      if ($(e.target).is('.video-popup-overlay, .close-popup')) {
          $popupOverlay.fadeOut(300, function () {
              $popupVideo.get(0).pause();
          });

          // 🟢 NEW: Restore background scrolling
          toggleBodyScroll(false);

          // Reset the main video to muted loop (if applicable)
          if ($mainVideo.is('video')) {
              $mainVideo.prop('muted', true).prop('loop', true).get(0).play();
          }
      }
  });

  // --- 4. Prevent popup close when clicking the video content ---
  $('.video-popup').on('click', function(e) {
      e.stopPropagation();
  });

  // --- 5. Initial Scroll Assurance ---
  // Ensure scroll is restored on page load, in case it was left hidden by a previous page or script error.
  toggleBodyScroll(false);
});

/* jQuery(document).ready(function ($) {
    const $mainVideo = $('.video-wrapper video');
    const $popupOverlay = $('.video-popup-overlay');
    const $popupVideo = $('.popup-video');
  
    // When clicking on the info area, open popup
    $('.video-info').on('click', function () {
      $popupOverlay.fadeIn(300);
      $popupVideo.prop('muted', false).prop('controls', true).get(0).play();
    });
  
    // When closing the popup
    $('.close-popup, .video-popup-overlay').on('click', function (e) {
      if ($(e.target).is('.video-popup-overlay, .close-popup')) {
        $popupOverlay.fadeOut(300, function () {
          $popupVideo.get(0).pause();
        });
  
        // Reset the main video to muted loop
        $mainVideo.prop('muted', true).prop('loop', true).get(0).play();
      }
    });
  });
  
 */
  