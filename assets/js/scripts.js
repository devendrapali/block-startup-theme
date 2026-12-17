jQuery(document).ready(function ($) {

  // Initialize Lenis
  if ($(window).width() >= 991) {
    const lenis = new Lenis({
      autoRaf: true,
    });
    lenis.on("scroll", () => {
      // console.log(e);
    });
  }

});
