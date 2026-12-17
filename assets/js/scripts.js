(function () {
  function initLenis() {
    if (typeof Lenis === "undefined") return;
    if (window.innerWidth < 991) return;
    if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    var lenis = new Lenis({
      autoRaf: true,
    });

    // Keep GSAP ScrollTrigger in sync with smooth scrolling when it is on the page.
    if (typeof ScrollTrigger !== "undefined") {
      lenis.on("scroll", ScrollTrigger.update);
    }

    window.siteLenis = lenis;
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initLenis);
  } else {
    initLenis();
  }
})();
