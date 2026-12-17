<?php
/**
 * Block Name: CTA – 50/50 Text & Image
 * Description: Half text, half image call to action with button; image left or right.
 * Block Keywords: cta, text, image, two column
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch fields with $site_ prefix
$site_heading        = get_field('heading') ?? '';
$site_description    = get_field('description') ?? '';
$site_image          = get_field('select_image') ?? '';
$site_image_position = get_field('image_position') ?? 'left';

$site_cta_button     = get_field('cta_button') ?? [];
$site_cta_url        = $site_cta_button['url'] ?? '';
$site_cta_title      = $site_cta_button['title'] ?? '';
$site_cta_target     = !empty($site_cta_button['target']) ? $site_cta_button['target'] : '_self';

// Image field may return a URL, an attachment ID or an array depending on settings.
$site_image_alt = '';
if (is_array($site_image)) {
    $site_image_alt = $site_image['alt'] ?? '';
    $site_image     = $site_image['url'] ?? '';
} elseif (is_numeric($site_image)) {
    $site_image_alt = (string) get_post_meta((int) $site_image, '_wp_attachment_image_alt', true);
    $site_image     = wp_get_attachment_image_url((int) $site_image, 'full') ?: '';
}

// Add img-right class if needed
$site_position_class = ($site_image_position === 'right') ? 'img-right' : '';

// Block options (spacing, background, parallax, etc.)
$site_block_opts = site_render_block_options($block, 'site_50_50_text_image_cta');

// Add styles to head if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-half-text-image-cta d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">
    <?php
    // Render parallax HTML if enabled (pass position if available)
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        // second argument should be parallax position if your site_add_block_parallax supports it
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-wrap flex-direction-row two-col <?php echo esc_attr($site_position_class); ?>">
    <?php if ($site_image): ?>
        <div class="image-wrapper">
            <figure class="radius-30 overflow-hidden">
              
                    <img class="image-cover" src="<?php echo esc_url($site_image); ?>" alt="<?php echo esc_attr($site_image_alt ?: $site_heading); ?>">
               
            </figure>
        </div>
        <?php endif; 
if ($site_heading || $site_description || $site_cta_title) : 
?>

        <div class="text-wrapper d-flex flex-wrap flex-direction-row align-center">

            <?php if ($site_heading): ?>
                <h3><?php echo esc_html($site_heading); ?></h3>
            <?php endif; ?>

            <?php if ($site_description): ?>
                <div class="wysiwyg-content">
                    <?php echo wp_kses_post($site_description); ?>
                </div>
            <?php endif; ?>

            <?php if ($site_cta_title): ?>
                <div class="cta-buttons">
                    <a class="btn primary" href="<?php echo esc_url($site_cta_url ?: '#'); ?>" target="<?php echo esc_attr($site_cta_target); ?>"<?php echo $site_cta_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
                        <span><?php echo esc_html($site_cta_title); ?></span>
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="white"></path>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>

        </div>
        <?php endif; ?>
    </div>
</section>
