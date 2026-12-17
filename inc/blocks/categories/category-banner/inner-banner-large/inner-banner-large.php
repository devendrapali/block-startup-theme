<?php
/**
 * Block Name: Hero Banner – Inner Large
 * Description: Large inner page banner with title, heading, description and background image.
 * Block Keywords: hero, banner, inner, large
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// Get block options (includes id, class, style, opts, parallax info)
$site_block_opts = site_render_block_options($block, 'site_inner_banner_large');

// Apply custom styles if available
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Local ACF fields
$site_title       = get_field('title') ?? '';
$site_heading     = get_field('heading') ?? '';
$site_description = get_field('description') ?? '';
$site_bg_image    = get_field('background_image') ?? '';

// Parallax / Background setup
$site_parallax_on    = !empty($site_block_opts['parallax_enabled']);
$site_parallax_image = $site_block_opts['parallax_image'] ?? '';
$site_bg_class       = $site_block_opts['opts']['background'] ?? 'primary';

// Section class builder
$site_section_classes = 'custom-block block-inner-banner-large bottom-curve curve-up mobile-block-0 curve-bg-primary m-block-0 d-flex bg-image';
if ($site_parallax_on) {
    $site_section_classes .= ' bg-parallax';
}

// Background image inline style (if not parallax)
$site_bg_style = '';
$site_bg_url = '';
if (is_array($site_bg_image)) {
    $site_bg_url = $site_bg_image['url'] ?? '';
} elseif (is_numeric($site_bg_image)) {
    $site_bg_url = wp_get_attachment_image_url((int) $site_bg_image, 'full') ?: '';
} elseif (is_string($site_bg_image)) {
    $site_bg_url = $site_bg_image;
}
if ($site_bg_url && !$site_parallax_on) {
    $site_bg_style = 'style="background-image:url(' . esc_url($site_bg_url) . ')"';
}
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? ''); ?>" 
         class="<?php echo esc_attr($site_section_classes); ?> "
         <?php echo $site_bg_style; ?>>

    <?php if ($site_parallax_on && !empty($site_parallax_image)): ?>
        <?php site_add_block_parallax($site_parallax_image); ?>
    <?php endif; ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> narrow-medium ">
<?php 


// Check if any field has content
$site_has_content = !empty($site_title) || !empty($site_heading) || !empty($site_description);
?>

<?php if ($site_has_content): ?>
    <div class="text-wrapper d-flex text-center align-center flex-direction-column d-pt-200 d-gap-40 align-center">
        
        <?php if (!empty($site_title)): ?>
            <h1><?php echo esc_html($site_title); ?></h1>
        <?php endif; ?>

        <?php if (!empty($site_heading)): ?>
            <h3 class="heading"><span><?php echo esc_html($site_heading); ?></span></h3>
        <?php endif; ?>

        <?php if (!empty($site_description)): ?>
            <p><?php echo esc_html($site_description); ?></p>
        <?php endif; ?>

    </div>
<?php endif; ?>

    </div>
</section>
