<?php
/**
 * Block Name: CTA – Text
 * Description: Simple text call to action with a button, dark or light.
 * Block Keywords: cta, text, button
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch ACF fields
$site_heading    = get_field('heading') ?? '';
$site_button_raw = get_field('button'); // could be 'url' string or ACF Link array
$site_text_color   = get_field('text_color') ?? 'dark';

// Get block options (if used globally)
$site_block_opts = site_render_block_options($block, 'site_text_cta');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Normalize button data (supports ACF Link field or plain URL string)
$site_button_url    = '';
$site_button_label  = '';
$site_button_target = '_self';

if (!empty($site_button_raw)) {
    // If ACF Link field (array with url, title, target)
    if (is_array($site_button_raw)) {
        $site_button_url    = $site_button_raw['url'] ?? '';
        $site_button_label  = $site_button_raw['title'] ?? '';
        $site_button_target = !empty($site_button_raw['target']) ? $site_button_raw['target'] : '_self';
    }
    // If a plain string (URL) was stored
    elseif (is_string($site_button_raw)) {
        $site_button_url = $site_button_raw;
    }
}

// Fallback label: the link's host, else a generic label.
if ($site_button_url && $site_button_label === '') {
    $site_button_host  = wp_parse_url($site_button_url, PHP_URL_HOST);
    $site_button_label = $site_button_host ? preg_replace('/^www\./i', '', $site_button_host) : __('Learn more', 'block-startup-theme');
}
$site_button_target = in_array($site_button_target, array('_self', '_blank', '_parent', '_top'), true) ? $site_button_target : '_self';
$site_text_class = $site_text_color === 'light' ? 'primary-light-text' : 'primary-dark-text';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block block-text-cta bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?>">
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row align-right d-mb-50 d-gap-120">
        
        <div class="text-wrapper <?php echo esc_attr($site_text_class); ?>">
            <?php if (!empty($site_heading)) : ?>
                <h3><?php echo esc_html($site_heading); ?></h3>
            <?php endif; ?>
        </div>

        <?php if ($site_button_url) : ?>
        <div class="button-wrapper">
            <?php echo site_button(['link' => ['url' => $site_button_url, 'target' => $site_button_target], 'label' => $site_button_label, 'variation' => 'light']); ?>
        </div>
        <?php endif; ?>

    </div>
</section>
