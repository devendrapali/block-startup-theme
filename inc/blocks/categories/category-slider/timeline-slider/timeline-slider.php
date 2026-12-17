<?php
/**
 * Block Name: Timeline Slider
 * Description: Year-by-year timeline slider with image, heading and text.
 * Block Keywords: timeline, slider, history, years
 * Script Dependencies: slick, jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */


// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_timeline_slider');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$site_timeline_items = get_field('timeline_slider');
$site_timeline_items = is_array($site_timeline_items) ? $site_timeline_items : [];
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>"
    class="custom-block block-timeline-carousel bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">

    <?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap  <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <div class="timeline-wrapper">
            <div class="timeline-slider">

                <?php foreach ($site_timeline_items as $site_item):
                    $site_year        = $site_item['year'] ?? '';
                    $site_heading     = $site_item['heading'] ?? '';
                    $site_description = $site_item['description'] ?? '';
                    $site_image       = $site_item['image'] ?? '';
                    // Image field returns a URL; also accept an array or attachment ID.
                    $site_image_alt = '';
                    if (is_array($site_image)) {
                        $site_image_alt = $site_image['alt'] ?? '';
                        $site_image     = $site_image['url'] ?? '';
                    } elseif (is_numeric($site_image)) {
                        $site_image_alt = get_post_meta((int) $site_image, '_wp_attachment_image_alt', true);
                        $site_image     = wp_get_attachment_image_url((int) $site_image, 'large') ?: '';
                    }
                    if (!$site_image_alt) {
                        $site_image_alt = trim($site_heading . ' ' . $site_year);
                    }
                    ?>
                    <div class="timeline-slide" data-year="<?php echo esc_attr($site_year); ?>">
                        <div class="timeline-slide-content d-flex flex-wrap flex-direction-row two-col d-gap-60">
                            <div class="timeline-info">
                                <?php if ($site_year): ?>
                                    <span class="timeline-year"><?php echo esc_html($site_year); ?></span>
                                <?php endif; ?>
                                <?php if ($site_heading): ?>
                                    <h4 class="timeline-title d-mb-50"><?php echo esc_html($site_heading); ?></h4>
                                <?php endif; ?>
                                <?php if ($site_description): ?>
                                    <p class="timeline-text"><?php echo esc_html($site_description); ?></p>
                                <?php endif; ?>
                            </div>
                            <?php if ($site_image): ?>
                                <figure class="radius-30 overflow-hidden">
                                    <img class="image-cover" src="<?php echo esc_url($site_image); ?>" alt="<?php echo esc_attr($site_image_alt); ?>">
                                </figure>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (!$site_timeline_items && !empty($is_preview)): ?>
                    <p><?php echo esc_html__('No timeline slides found. Add slides in the block settings.', 'block-startup-theme'); ?></p>
                <?php endif; ?>

            </div>

            <div class="btn-wrap">
                <button type="button" class="prev-btn post-prev" aria-label="<?php echo esc_attr__('Previous slide', 'block-startup-theme'); ?>">
                    <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false">
                        <path
                            d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
                            fill="#1F0D3C"></path>
                    </svg>
                </button>
                <button type="button" class="next-btn post-next" aria-label="<?php echo esc_attr__('Next slide', 'block-startup-theme'); ?>">
                    <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false">
                        <path
                            d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
                            fill="#1F0D3C"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="timeline-nav">
            <?php foreach ($site_timeline_items as $site_item): ?>
                <div class="timeline-nav__item"><span><?php echo esc_html($site_item['year'] ?? ''); ?></span></div>
            <?php endforeach; ?>
        </div>

    </div>
</section>


