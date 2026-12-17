
<?php
/*
Block Name: Text Image Two Columns
Block Keywords: text, image, two columns, site
*/
$block_id = 'block_' . $block['id'];
// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_text_image_two_columns');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$site_media       = get_field('media');
$site_title       = get_field('title');
$site_description = get_field('description');

?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-text-image-two-columns d-flex flex-wrap flex-direction-row bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?> d-mt-0 d-pt-150">

<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'],$site_block_opts['parallax_position']);
}

?>




  <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">

    <?php if (!empty($site_media)): ?>
    <div class="text-image-wrapper">
      <figure>
        <img decoding="async" src="<?= esc_url($site_media['url']) ?>" alt="<?= esc_attr($site_media['alt']) ?>">
      </figure>
    </div>
    <?php endif; ?>

    <?php if (!empty($site_title) || !empty($site_description)): ?>
    <div class="text-wrapper d-flex flex-wrap flex-direction-row align-center d-gap-50">
      <div class="wysiwyg-content">
        <?php if (!empty($site_title)): ?>
          <h4 class="d-mb-50"><?= esc_html($site_title) ?></h4>
        <?php endif; ?>

        <?php if (!empty($site_description)): ?>
          <p><?= esc_html($site_description) ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

