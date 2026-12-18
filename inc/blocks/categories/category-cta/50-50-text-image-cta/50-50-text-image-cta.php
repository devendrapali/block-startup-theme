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

$site_block_opts = site_render_block_options($block, 'site_50_50_text_image_cta');

// Add styles to head if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-half-text-image-cta d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?>">
    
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
                    <?php echo site_button(['link' => ['url' => $site_cta_url ?: '#', 'target' => $site_cta_target], 'label' => $site_cta_title]); ?>
                </div>
            <?php endif; ?>

        </div>
        <?php endif; ?>
    </div>
</section>
