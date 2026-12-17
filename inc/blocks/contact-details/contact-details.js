jQuery(document).ready(function($) {
  const FORM_ID = 3;
  const DROPDOWN_ID = '#input_3_9'; 
  const TRANSITION_DURATION = 400; 
  
  const $targetWrapper = $('.contact-form');

  $(DROPDOWN_ID).on('change', function() {
      
      let initialHeight = $targetWrapper[0].scrollHeight; 
      
      $targetWrapper.css('max-height', initialHeight + 'px');
      
      setTimeout(function() {
          
          $targetWrapper.css('max-height', ''); 
          let finalHeight = $targetWrapper[0].scrollHeight;

          console.log(`\n--- Dropdown Change Detected (Form ${FORM_ID}) ---`);
          console.log(`Initial Locked Max-Height: ${initialHeight}px`);
          console.log(`Final Calculated Max-Height (Target): ${finalHeight}px`);
          console.log('----------------------------------------------------');


          if (initialHeight === finalHeight) {
              $targetWrapper.css('max-height', ''); 
              return;
          }
 
          $targetWrapper.css('max-height', initialHeight + 'px');
          $targetWrapper[0].offsetHeight; 

          setTimeout(function() {
              $targetWrapper.css('max-height', finalHeight + 'px');
          }, 10);
          
          setTimeout(function() {
               
               $targetWrapper.css('max-height', 'none'); 
               console.log('Animation complete. Inline max-height style removed.');
          }, TRANSITION_DURATION + 50);

      }, 100);

  });
});