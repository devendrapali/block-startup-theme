<?php

/*
Block Name: Image Full Width 
Block Keywords: video, fullwidth, site
*/
$site_block_opts = site_render_block_options($block, 'site_image_full_width');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$site_currentID = get_the_ID();
$embed_url = get_field('embed_url');

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
$image_url   = get_field('image');
$caption     = get_field('caption');
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-image-full-width d-flex flex-wrap flex-direction-row bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">

  <div class="content-wrap wrap  <?= esc_attr($site_block_opts['class']) ?> d-flex ">
  <?php if ($image_url) : ?>
          <div class="image-full-width">
              <figure class="wp-block-image size-large has-custom-border">
                  <img src="<?= esc_url($image_url); ?>" alt="<?= esc_attr($caption); ?>">
              </figure>
              <?php if ($caption) : ?>
                  <figcaption class="wp-element-caption"><?= esc_html($caption); ?></figcaption>
              <?php endif; ?>
          </div>
      <?php endif; ?>
  </div>
</section>