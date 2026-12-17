(function () {
  function initAccordionImage(root) {
    if (root.dataset.accordionInit) return;
    root.dataset.accordionInit = "1";

    var items = Array.prototype.slice.call(root.querySelectorAll(".accordion-conent-item"));
    var images = Array.prototype.slice.call(root.querySelectorAll(".image-content-item"));
    if (!items.length) return;

    function activate(item) {
      var index = item.getAttribute("data-accordion-index");
      items.forEach(function (acc) {
        var isActive = acc === item;
        acc.classList.toggle("active", isActive);
        var button = acc.querySelector(".accordion-toggle");
        if (button) button.setAttribute("aria-expanded", isActive ? "true" : "false");
      });
      images.forEach(function (img) {
        img.classList.toggle("active", img.getAttribute("data-accordion-index") === index);
      });
    }

    // Activate the first item by default.
    activate(items[0]);

    items.forEach(function (item) {
      var button = item.querySelector(".accordion-toggle");
      if (!button) return;
      button.addEventListener("click", function () {
        if (item.classList.contains("active")) return; // Keep one open
        activate(item);
      });
    });
  }

  function init() {
    document.querySelectorAll(".block-accordion-image").forEach(initAccordionImage);
  }

  // Re-init when SCF/ACF re-renders the block preview in the editor.
  if (window.acf && typeof window.acf.addAction === "function") {
    window.acf.addAction("render_block_preview/type=theme-accordion-image", function ($el) {
      var el = $el && $el[0];
      if (el) el.querySelectorAll(".block-accordion-image").forEach(initAccordionImage);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
