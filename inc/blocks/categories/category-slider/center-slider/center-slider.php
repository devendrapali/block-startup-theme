<?php
/**
 * Block Name: Center Slider
 * Description: Centred image slider with captions.
 * Block Keywords: slider, carousel, images, center
 * Script Dependencies: slick, jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// Get block options (assuming site_render_block_options handles things like ID, class, etc.)
$site_block_opts = site_render_block_options($block, 'site_center_slider');

if (!empty($site_block_opts['style'])) {
  site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';


// Fetch the Repeater field data
$slides = get_field('carousel_slides');
$slides = is_array($slides) ? $slides : [];

$slide_count = count($slides);
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>"
  class="custom-block block-carousel-center d-flex flex-wrap flex-direction-row bg-none d-mt-0 <?php echo esc_attr($site_parallax_class) ?>">

  <?php if (!empty($site_block_opts['parallax_enabled'])): 
          site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
   endif; ?>
  
  <div class="carousel-center-wrapper">
    <div class="carousel-center">
      
      <?php foreach ($slides as $slide) :
        // Image field returns a URL; also accept an array or attachment ID.
        $image   = $slide['slide_image'] ?? '';
        $caption = $slide['image_caption'] ?? '';
        $alt     = '';
        if (is_array($image)) {
          $alt   = $image['alt'] ?? '';
          $image = $image['url'] ?? '';
        } elseif (is_numeric($image)) {
          $alt   = get_post_meta((int) $image, '_wp_attachment_image_alt', true);
          $image = wp_get_attachment_image_url((int) $image, 'large') ?: '';
        } elseif ($image) {
          $image_id = attachment_url_to_postid($image);
          $alt      = $image_id ? get_post_meta($image_id, '_wp_attachment_image_alt', true) : '';
        }
        if (!$alt) {
          $alt = wp_strip_all_tags($caption);
        }
        if (!$image) {
          continue;
        }
      ?>
          <div>
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt); ?>">
            <?php if (!empty($caption)) : ?>
              <p><?php echo esc_html($caption); ?></p>
            <?php endif; ?>
          </div>
      <?php endforeach; ?>
      
    </div>
  </div>
  
  <div class="btn-wrap-cs">
    <span class="slider-counter-cs" aria-live="polite">1/<?php echo (int) $slide_count; ?></span>
    
    <button type="button" class="prev-btn-cs" aria-label="Previous">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>



    <button type="button" class="next-btn-cs" aria-label="Next">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path
          d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
          fill="#1F0D3C" />
      </svg>
    </button>
  </div>
</section>
