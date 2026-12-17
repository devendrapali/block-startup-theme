<?php
/**
 * Block Template: Hero Banner - Inner Medium
 */

// === Block Options (backgrounds, ID, classes etc.) ===
$site_block_opts = site_render_block_options($block, 'site_hero_inner_medium');

if ( ! empty( $site_block_opts['style'] ) ) {
  site_add_block_style( $site_block_opts['style'] );
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$site_heading = get_field('heading', $block['id']); // Heading field


?>





  <section id="<?= esc_attr($site_block_opts['id']) ?>" class="block-inner-banner-medium custom-block bottom-curve curve-up curve-bg-light d-flex linear-gradient d-pb-90 bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?>">
        <h1 class="heading color-white">
            <?= $site_heading; ?>
        </h1>
    </div>
</section>