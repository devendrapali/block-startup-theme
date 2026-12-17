<?php
// Get block options (assuming site_render_block_options handles things like ID, class, etc.)
$site_block_opts = site_render_block_options($block, 'site_center_slider');

if (!empty($site_block_opts['style'])) {
  site_add_block_style($site_block_opts['style']);
}

if (!empty($site_block_opts['style'])) {
  site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';


// Fetch the Repeater field data
$slides = get_field('carousel_slides'); 

$slide_count = is_array($slides) ? count($slides) : 0;
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>"
  class="custom-block block-carousel-center d-flex flex-wrap flex-direction-row bg-none d-mt-0">

  <?php if (!empty($site_block_opts['parallax_enabled'])): 
          site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
   endif; ?>
  
  <div class="carousel-center-wrapper">
    <div class="carousel-center">
      
      <?php 
      // 1. Check if the Repeater field has rows
      if ($slides) : 
          foreach ($slides as $slide) : 
            // 2. Extract sub field data
            $image_url = esc_url($slide['slide_image']);
            $caption = esc_html($slide['image_caption']);
      ?>
          <div>
            <img src="<?php echo $image_url; ?>">
            <?php 
            // Only output the paragraph tag if the caption field is not empty
            if (!empty($caption)) : 
            ?>
              <p><?php echo $caption; ?></p>
            <?php endif; ?>
          </div>
      <?php 
          endforeach;
      endif; 
      ?>
      
    </div>
  </div>
  
  <div class="btn-wrap-cs">
    <span class="slider-counter-cs">1/<?php echo $slide_count; ?></span>
    
    <button class="prev-btn-cs" aria-label="Previous">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>



    <button class="next-btn-cs" aria-label="Next">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>
  </div>
</section>

<!-- <section id="site_carousel-centerr"
  class="custom-block block-carousel-center d-flex flex-wrap flex-direction-row bg-none d-mt-0">
  <div class="carousel-center-wrapper">
    <div class="carousel-center">
      <div>
        <img
          src="https://site-yb.d12ff48584982431e0436e982207b38b-11281.sites.k-hosting.co.uk/wp-content/uploads/2025/11/banner-scaled.jpg">
        <p>Optional caption here lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do</p>
      </div>
      <div>
        <img
          src="https://site-yb.d12ff48584982431e0436e982207b38b-11281.sites.k-hosting.co.uk/wp-content/uploads/2025/11/banner-scaled.jpg">
        <p>Optional caption here lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do</p>
      </div>
      <div>
        <img
          src="https://site-yb.d12ff48584982431e0436e982207b38b-11281.sites.k-hosting.co.uk/wp-content/uploads/2025/11/banner-scaled.jpg">
        <p>Optional caption here lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do</p>
      </div>
   
    </div>
  </div>
  <div class="btn-wrap-cs">
    <span class="slider-counter-cs">1/8</span>
    <button class="prev-btn-cs" aria-label="Previous">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>



    <button class="next-btn-cs" aria-label="Next">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>
  </div>
</section>
 -->

<!--  Navigation Buttons -->