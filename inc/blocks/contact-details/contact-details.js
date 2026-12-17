jQuery(function ($) {
  // Smoothly animate the form wrapper height when the Gravity Forms dropdown
  // (form 3, field 9) shows/hides conditional fields.
  var DROPDOWN_ID = '#input_3_9';
  var TRANSITION_DURATION = 400;

  var $dropdown = $(DROPDOWN_ID);
  if (!$dropdown.length) return;

  $dropdown.on('change', function () {
    var $targetWrapper = $(this).closest('.contact-form');
    if (!$targetWrapper.length) return;
    var wrapper = $targetWrapper[0];

    var initialHeight = wrapper.scrollHeight;
    $targetWrapper.css('max-height', initialHeight + 'px');

    setTimeout(function () {
      $targetWrapper.css('max-height', '');
      var finalHeight = wrapper.scrollHeight;

      if (initialHeight === finalHeight) {
        return;
      }

      $targetWrapper.css('max-height', initialHeight + 'px');
      void wrapper.offsetHeight; // force reflow

      setTimeout(function () {
        $targetWrapper.css('max-height', finalHeight + 'px');
      }, 10);

      setTimeout(function () {
        $targetWrapper.css('max-height', 'none');
      }, TRANSITION_DURATION + 50);
    }, 100);
  });
});
