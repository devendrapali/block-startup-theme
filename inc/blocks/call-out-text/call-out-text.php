<?php
$block_id = 'block_' . $block['id'];

// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_call_out_text');

if (!empty($site_block_opts['style'])) {
  site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$horizontal_image = get_field('horizontal_image');
$vertical_image = get_field('vertical_image');
$heading = get_field('heading');
$description = get_field('description');
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>"
  class="custom-block block-call-out-text d-flex flex-wrap flex-direction-row bg-none d-mt-0">
  <?php

  if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position']);
  }
  ?>
  <div
    class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">
    <div class="horizontal-image-wrapper">
      <figure class="radius-30 overflow-hidden">
        <?php if (!empty($horizontal_image)): ?>
          <img decoding="async" src="<?= esc_url($horizontal_image); ?>"
            alt="<?= esc_attr($heading ?: 'Horizontal image'); ?>">
        <?php endif; ?>
      </figure>
    </div>
  </div>

  <div
    class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> content-wrap-btm d-flex flex-direction-row two-col d-gap-120 d-pt-10">
    <div class="wysiwyg-content">
      <?php if (!empty($heading)): ?>
        <h3 class="d-mb-50"><?= esc_html($heading); ?></h3>
      <?php endif; ?>

      <?php if (!empty($description)): ?>
        <p><?= wp_kses_post($description); ?></p>
      <?php endif; ?>
    </div>

    <div class="verticle-image">
      <figure class="radius-30 overflow-hidden">
        <?php if (!empty($vertical_image)): ?>
          <img decoding="async" src="<?= esc_url($vertical_image); ?>"
            alt="<?= esc_attr($heading ?: 'Vertical image'); ?>">
        <?php endif; ?>
      </figure>
    </div>
  </div>

</section>
