<?php
/**
 * Block Name: Hero Banner – Inner Medium
 * Description: Medium-height inner page banner with a heading.
 * Block Keywords: hero, banner, inner
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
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
<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="block-inner-banner-medium custom-block bottom-curve curve-up curve-bg-light d-flex linear-gradient d-pb-90 bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">
        <?php if ( ! empty( $site_heading ) ) : ?>
        <h1 class="heading color-white">
            <?php echo wp_kses_post( $site_heading ); ?>
        </h1>
        <?php endif; ?>
    </div>
</section>