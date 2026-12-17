<?php
/**
 * Block Name: Image – Full Width
 * Description: Full width image with optional caption.
 * Block Keywords: image, full width, media
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_block_opts = site_render_block_options($block, 'site_image_full_width');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
$image_url   = get_field('image');
$caption     = get_field('caption');
$image_alt   = '';
// Image field returns a URL; also cope with array / attachment ID return formats.
if (is_array($image_url)) {
    $image_alt = $image_url['alt'] ?? '';
    $image_url = $image_url['url'] ?? '';
} elseif (is_numeric($image_url)) {
    $image_alt = (string) get_post_meta((int) $image_url, '_wp_attachment_image_alt', true);
    $image_url = wp_get_attachment_image_url((int) $image_url, 'full') ?: '';
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-image-full-width d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">

  <div class="content-wrap wrap  <?php echo esc_attr($site_block_opts['class']) ?> d-flex ">
  <?php if ($image_url) : ?>
          <div class="image-full-width">
              <figure class="wp-block-image size-large has-custom-border">
                  <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt ?: $caption); ?>">
                  <?php if ($caption) : ?>
                      <figcaption class="wp-element-caption"><?php echo esc_html($caption); ?></figcaption>
                  <?php endif; ?>
              </figure>
          </div>
      <?php endif; ?>
  </div>
</section>