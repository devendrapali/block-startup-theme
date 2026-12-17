<?php
/**
 * Block Name: Text & Image – Two Columns
 * Description: Text in one column and an image in the other.
 * Block Keywords: text, image, two column
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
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

// Image field returns an array; accept ID/URL too.
$site_media_url = '';
$site_media_alt = '';
if (is_array($site_media)) {
    $site_media_url = $site_media['url'] ?? '';
    $site_media_alt = ($site_media['alt'] ?? '') ?: (string) $site_title;
} elseif (is_numeric($site_media)) {
    $site_media_url = (string) wp_get_attachment_image_url((int) $site_media, 'large');
    $site_media_alt = get_post_meta((int) $site_media, '_wp_attachment_image_alt', true) ?: (string) $site_title;
} elseif (is_string($site_media)) {
    $site_media_url = $site_media;
    $site_media_alt = (string) $site_title;
}

if (empty($site_media_url) && empty($site_title) && empty($site_description)) {
    return;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block block-text-image-two-columns d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? '') ?> <?php echo esc_attr($site_parallax_class) ?> d-mt-0 d-pt-150">

<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
}

?>




  <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">

    <?php if (!empty($site_media_url)): ?>
    <div class="text-image-wrapper">
      <figure>
        <img decoding="async" loading="lazy" src="<?php echo esc_url($site_media_url) ?>" alt="<?php echo esc_attr($site_media_alt) ?>">
      </figure>
    </div>
    <?php endif; ?>

    <?php if (!empty($site_title) || !empty($site_description)): ?>
    <div class="text-wrapper d-flex flex-wrap flex-direction-row align-center d-gap-50">
      <div class="wysiwyg-content">
        <?php if (!empty($site_title)): ?>
          <h4 class="d-mb-50"><?php echo esc_html($site_title) ?></h4>
        <?php endif; ?>

        <?php if (!empty($site_description)): ?>
          <p><?php echo nl2br(esc_html($site_description)) ?></p>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

