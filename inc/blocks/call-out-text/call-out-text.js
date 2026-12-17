(function () {
  function init() {
    if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") return;
    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll(".block-call-out-text").forEach(function (block) {
      if (block.dataset.calloutInit) return;
      var image = block.querySelector(".verticle-image");
      if (!image) return;
      block.dataset.calloutInit = "1";

      gsap.to(image, {
        yPercent: -10,
        ease: "none",
        scrollTrigger: {
          trigger: block,
          start: "top 30%",
          end: "bottom top",
          scrub: true,
        },
      });
    });
  }

  if (document.readyState === "complete") {
    init();
  } else {
    window.addEventListener("load", init);
  }
})();
