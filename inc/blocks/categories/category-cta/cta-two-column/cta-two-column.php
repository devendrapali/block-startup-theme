<?php
/**
 * Block Name: CTA – Two Column
 * Description: Two column call to action with image, heading, content and link.
 * Block Keywords: cta, two column, image
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch content fields
$site_image       = get_field('image') ?? '';
$site_heading     = get_field('heading') ?? '';
$site_sub_heading = get_field('sub_heading') ?? '';
$site_content     = get_field('content') ?? '';
$site_read_more   = get_field('read_more') ?? [];

$site_read_more_url    = $site_read_more['url'] ?? '#';
$site_read_more_title  = $site_read_more['title'] ?? '';
$site_read_more_target = !empty($site_read_more['target']) ? $site_read_more['target'] : '_self';

// Image field may return a URL, an attachment ID or an array depending on settings.
$site_image_alt = '';
if (is_array($site_image)) {
    $site_image_alt = $site_image['alt'] ?? '';
    $site_image     = $site_image['url'] ?? '';
} elseif (is_numeric($site_image)) {
    $site_image_alt = (string) get_post_meta((int) $site_image, '_wp_attachment_image_alt', true);
    $site_image     = wp_get_attachment_image_url((int) $site_image, 'full') ?: '';
}

$site_block_opts = site_render_block_options($block, 'site_cta_two_column');
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

?>
<section id="<?php echo esc_attr($site_block_opts['id']) ?>"
    class="custom-block block-cta-two-column d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?>">
                <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?> d-flex flex-wrap flex-direction-row two-col">

        <div class="text-image-wrapper">
            <?php if ($site_image): ?>
                <figure>
                    <img src="<?php echo esc_url($site_image) ?>" alt="<?php echo esc_attr($site_image_alt ?: $site_heading) ?>">
                </figure>
            <?php endif; ?>

            <?php if ($site_heading): ?>
                <h3><?php echo esc_html($site_heading) ?></h3>
            <?php endif; ?>

            <?php if ($site_sub_heading): ?>
                <h4><?php echo esc_html($site_sub_heading) ?></h4>
            <?php endif; ?>
        </div>
        
        <div class="text-wrapper d-flex flex-wrap flex-direction-row align-center">
            <?php if ($site_content): ?>
                <div class="wysiwyg-content"><?php echo wp_kses_post($site_content) ?></div>
            <?php endif; ?>

            <?php if ($site_read_more_title): ?>
                <div class="cta-buttons">
                    <?php echo site_button(['link' => ['url' => $site_read_more_url, 'target' => $site_read_more_target], 'label' => $site_read_more_title]); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>