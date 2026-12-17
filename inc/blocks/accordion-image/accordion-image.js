document.addEventListener("DOMContentLoaded", function () {
    const accordions = document.querySelectorAll(".accordion-conent-item");
    const images = document.querySelectorAll(".image-content-item");
  
    function activateAccordion(index) {
      accordions.forEach((acc, i) => {
        const isActive = i === index;
        acc.classList.toggle("active", isActive);
        images[i].classList.toggle("active", isActive);
      });
    }
  
    // Activate the first accordion by default
    activateAccordion(0);
  
    // Add click event to each accordion title
    accordions.forEach((acc, index) => {
      const title = acc.querySelector(".accordion-title");
      title.addEventListener("click", () => {
        if (acc.classList.contains("active")) return; // Keep one open
        activateAccordion(index);
      });
    });
  });
  