<?php
/*
Block Name: Text CTA
Block Keywords: CTA, text, site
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
$site_button_target = '_blank';

if (!empty($site_button_raw)) {
    // If ACF Link field (array with url, title, target)
    if (is_array($site_button_raw)) {
        $site_button_url    = $site_button_raw['url'] ?? '';
        $site_button_label  = $site_button_raw['title'] ?? $site_button_label;
        $site_button_target = $site_button_raw['target'] ?? $site_button_target;
    }
    // If a plain string (URL) was stored
    elseif (is_string($site_button_raw)) {
        $site_button_url = $site_button_raw;
        // keep default label / target unless you add a separate field for label
    }
}

// Sanitize and fallback
$site_button_url    = $site_button_url ? esc_url( $site_button_url ) : '#';
$site_button_label  = esc_html( $site_button_label );
$site_button_target = in_array( $site_button_target, array('_self','_blank','_parent','_top') ) ? $site_button_target : '_blank';
$site_text_class = $site_text_color === 'light' ? 'primary-light-text' : 'primary-dark-text';
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block block-text-cta d-no-margin bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row align-right d-mb-50 d-gap-120">
        
        <div class="text-wrapper <?= esc_attr($site_text_class); ?>">
            <?php if (!empty($site_heading)) : ?>
                <h3><?= esc_html($site_heading); ?></h3>
            <?php else : ?>
                <h3>Get in touch to learn more about our products and capabilities</h3>
            <?php endif; ?>
        </div>

        <div class="button-wrapper">
            <a class="btn light-green-bg" href="<?= $site_button_url; ?>" target="<?= esc_attr($site_button_target); ?>" rel="<?= $site_button_target === '_blank' ? 'noopener noreferrer' : ''; ?>">
                <span><?= $site_button_label; ?></span>
                <svg width="12" height="12" viewBox="0 0 12 12">
                    <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#fff"></path>
                </svg>
            </a>
        </div>

    </div>
</section>
