<?php
/**
 * Block Name: Full Width Slider
 * Description: Full width image gallery slider from the current post.
 * Block Keywords: slider, gallery, full width
 * Script Dependencies: slick, jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_currentID = get_the_ID();

// 1. Get Primary Gallery (Highest Priority)
$site_full_width_slider = get_field('full_width_slider_gallery', $site_currentID); 
$site_images = []; // Initialize the primary images array

if (!empty($site_full_width_slider)) {
    // If the primary field is NOT empty, use it.
    $site_images = $site_full_width_slider;
} else {
    // 2. If Primary is empty, check the Fallback Gallery (Second Priority)
    $site_images = get_field('image-gallery', $site_currentID);
}

$site_images = is_array($site_images) ? $site_images : [];

// 3. Get the Last Priority Trigger
$site_gallery_radio_enabled = get_field('gallery_radio', $site_currentID); 



if (!empty($site_images) || $site_gallery_radio_enabled === TRUE) {

    // --- Block rendering setup starts here ---

    // Get block options (id, class, style, parallax, opts)
    $site_block_opts = site_render_block_options($block, 'site_full_width_slider');

    // Apply block custom styles if any
    if (!empty($site_block_opts['style'])) {
        site_add_block_style($site_block_opts['style']);
    }

    $site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';


    ?>
    <section id="<?php echo esc_attr($site_block_opts['id']) ?>"
      class="custom-block block-full-width-slider d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?> d-mt-0">
      <?php
      if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');

      }
      ?>
      <div class="content-wrap wrap d-flex flex-direction-row two-col d-gap-180">

        <div class="carousel-full-width">

          <?php if (!empty($site_images)): // Use the correctly compiled $site_images variable ?>

            <?php foreach ($site_images as $image):
              // Gallery items may be image arrays, attachment IDs or URLs.
              $image_src = '';
              $image_alt = '';
              if (is_array($image)) {
                $image_src = (is_array($image['sizes'] ?? null) && !empty($image['sizes']['large'])) ? $image['sizes']['large'] : ($image['url'] ?? '');
                $image_alt = $image['alt'] ?? '';
              } elseif (is_numeric($image)) {
                $image_src = wp_get_attachment_image_url((int) $image, 'large') ?: '';
                $image_alt = get_post_meta((int) $image, '_wp_attachment_image_alt', true);
              } elseif (is_string($image)) {
                $image_src = $image;
              }
              if (!$image_src) {
                continue;
              }
            ?>
              <div>
                <img src="<?php echo esc_url($image_src); ?>" alt="<?php echo esc_attr($image_alt); ?>">
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

        </div>

        <div class="track-btns-wrapper">
          <div class="slider-scrollbar-track">
            <div class="slider-scrollbar-thumb"></div>
          </div>
          <div class="btn-wrap-fw">
            <button type="button" class="prev-btn-fw" aria-label="Previous">
              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
                  fill="#1F0D3C" />
              </svg>
            </button>

            <button type="button" class="next-btn-fw" aria-label="Next">
              <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
                  fill="#1F0D3C" />
              </svg>
            </button>
          </div>
        </div>

      </div>
    </section>

    <?php

} elseif (!empty($is_preview)) {
    // Editor only: explain why nothing renders.
    echo '<p class="block-editor-notice">' . esc_html__('Full Width Slider: add images to the "full_width_slider_gallery" or "image-gallery" field of this post.', 'block-startup-theme') . '</p>';
}
?>