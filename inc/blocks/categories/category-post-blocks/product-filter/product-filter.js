jQuery(document).ready(function ($) {
  var $window = $(window);

  



  $(document).on("click", ".product-label", function (e) {
    e.preventDefault();

    var targetId = $(this).attr("href");

    if (!targetId || targetId.charAt(0) !== "#") {
      return;
    }

    var $target = $(targetId);

    if ($target.length) {
      $("html, body")
        .stop()
        .animate(
          {
            scrollTop: $target.offset().top - 200,
          },
          400
        );
    }
  });


  const selectBox = document.querySelector('.select-box.hide-desktop');
const filterOptions = document.querySelector('.filter-options-wrap');



selectBox.addEventListener('click', function() {
filterOptions.classList.toggle('filter-clicked');
});

});
document.addEventListener("DOMContentLoaded", function () {
  function setupDropdown(triggerId, listId) {
    const selectBox = document.getElementById(triggerId);
    const checkboxList = document.getElementById(listId);

    if (selectBox && checkboxList) {
      selectBox.addEventListener("click", function (e) {
        e.stopPropagation();
        document.querySelectorAll(".checkbox-list.active").forEach((item) => {
          if (item !== checkboxList) item.classList.remove("active");
        });

        checkboxList.classList.toggle("active");
      });

      window.addEventListener("click", function (e) {
        if (!selectBox.contains(e.target) && !checkboxList.contains(e.target)) {
          checkboxList.classList.remove("active");
        }
      });
    }
  }

  setupDropdown("categorySelectBox", "checkboxList");
  setupDropdown("regionSelectBox", "regionCheckboxList");
});


// highlight scroll section

function initProductScrollSpy() {
  // 1. Get all target sections (the alphabetical cards)
  const productSections = document.querySelectorAll('.product-lists-card');
  
  if (productSections.length === 0) return;

  // Function to remove all previously set active classes from the navigation links
  const removeActiveClasses = () => {
      // Remove a generic active class for easy styling (e.g., 'is-active')
      jQuery('.product-order a.product-label').removeClass('is-active'); 
      
      // Remove the specific requested class (current-product-a, etc.)
      jQuery('.product-order a.product-label').each(function() {
          const letter = jQuery(this).text().toLowerCase();
          jQuery(this).removeClass('current-product-' + letter);
      });
  };

  const observerOptions = {
      root: null, // relative to the viewport
      // CRITICAL: Set the margin so the element is considered visible when it's 
      // in the top part of the screen, not just the very bottom.
      rootMargin: '0px 0px -60% 0px', 
      threshold: 0 // As soon as any part of the target is visible
  };

  const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
          // Get the ID of the intersecting section (e.g., "product-a")
          const targetId = entry.target.id; 
          const linkHref = '#' + targetId; 
          
          // Find the corresponding link element
          const $targetLink = jQuery('.product-order a[href="' + linkHref + '"]');

          if (entry.isIntersecting) {
              // When a section enters the observation area
              
              // 1. Clear all active states first
              removeActiveClasses(); 
              
              // 2. Determine the specific class requested by the user
              const letter = targetId.split('-').pop(); // 'a'
              const dynamicClass = 'current-product'; // 'current-product-a'

              // 3. Add the active classes to the intersecting link
              $targetLink.addClass('is-active'); 
            //  $targetLink.addClass(dynamicClass); 
          } 
      });
  }, observerOptions);

  // Start observing all sections
  productSections.forEach(section => {
      observer.observe(section);
  });

  
}

// Ensure the scroll spy setup runs after the DOM is ready
initProductScrollSpy();




function syncDefaultAlphabeticalFilterLinks() {
  const $ = jQuery;
  const $filterLinks = $('.product-order a.product-label');
  const $resultsContainer = $('#site-product-results');
  const globalNoResults = $resultsContainer.find('.no-results').length > 0;

  $filterLinks.each(function() {
      const $link = $(this);
      const targetId = $link.attr('href'); 
      const $productCard = $(targetId); 

      // Reset the class state first
      $link.removeClass('item-no-content');

      // 2. CONDITION CHECK
      if ($productCard.hasClass('empty-list-item') || globalNoResults) {
          $link.addClass('item-no-content');
      }
  });
}
jQuery(function() {
  syncDefaultAlphabeticalFilterLinks();
});