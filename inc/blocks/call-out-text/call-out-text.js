gsap.registerPlugin(ScrollTrigger);
window.addEventListener("load", () => {
  document.querySelectorAll(".site-parallax-wrapper").forEach((wrapper) => {
    //console.log("Wrapper classes:", wrapper.classList.value);
    const dynamicClass = Array.from(wrapper.classList).find((c) =>
      c.startsWith("site_parallax_uid_")
    );
    gsap.to(".verticle-image", {
      yPercent: -10,
      ease: "none",
      scrollTrigger: {
        trigger: wrapper,
        start: "top 30%",
        end: "bottom top",
        scrub: true,
      },
    });
  });
});
