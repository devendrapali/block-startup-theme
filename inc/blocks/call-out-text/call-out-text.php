<?php
/**
 * Block Name: Call Out Text
 * Description: Heading and text with horizontal and vertical images that animate on scroll.
 * Block Keywords: callout, text, image, animation
 * Script Dependencies: gsap, scrolltrigger
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_call_out_text');

if (!empty($site_block_opts['style'])) {
  site_add_block_style($site_block_opts['style']);
}

// === ACF Fields ===
$horizontal_image = get_field('horizontal_image');
$vertical_image = get_field('vertical_image');
$heading = get_field('heading');
$description = get_field('description');

/**
 * Normalise an image field value (URL, array or ID) to [url, alt].
 */
$site_image_data = static function ($image) {
  $url = '';
  $alt = '';
  if (is_array($image)) {
    $url = $image['url'] ?? '';
    $alt = $image['alt'] ?? '';
  } elseif (is_numeric($image)) {
    $url = (string) wp_get_attachment_url((int) $image);
    $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
  } elseif (is_string($image) && $image !== '') {
    $url = $image;
    $attachment_id = attachment_url_to_postid($image);
    if ($attachment_id) {
      $alt = (string) get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
    }
  }
  return [$url, $alt];
};

[$site_horizontal_url, $site_horizontal_alt] = $site_image_data($horizontal_image);
[$site_vertical_url, $site_vertical_alt]     = $site_image_data($vertical_image);

if (empty($site_horizontal_url) && empty($site_vertical_url) && empty($heading) && empty($description)) {
  return;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>"
  class="custom-block block-call-out-text d-flex flex-wrap flex-direction-row bg-none d-mt-0">
  <?php

  if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
  }
  ?>
  <div
    class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">
    <div class="horizontal-image-wrapper">
      <figure class="radius-30 overflow-hidden">
        <?php if (!empty($site_horizontal_url)): ?>
          <img decoding="async" loading="lazy" src="<?php echo esc_url($site_horizontal_url); ?>"
            alt="<?php echo esc_attr($site_horizontal_alt ?: ($heading ?: '')); ?>">
        <?php endif; ?>
      </figure>
    </div>
  </div>

  <div
    class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> content-wrap-btm d-flex flex-direction-row two-col d-gap-120 d-pt-10">
    <div class="wysiwyg-content">
      <?php if (!empty($heading)): ?>
        <h3 class="d-mb-50"><?php echo esc_html($heading); ?></h3>
      <?php endif; ?>

      <?php if (!empty($description)): ?>
        <p><?php echo wp_kses_post(nl2br($description)); ?></p>
      <?php endif; ?>
    </div>

    <div class="verticle-image">
      <figure class="radius-30 overflow-hidden">
        <?php if (!empty($site_vertical_url)): ?>
          <img decoding="async" loading="lazy" src="<?php echo esc_url($site_vertical_url); ?>"
            alt="<?php echo esc_attr($site_vertical_alt); ?>">
        <?php endif; ?>
      </figure>
    </div>
  </div>

</section>
