<?php
/*
Block Name: Timeline Slider
Block Keywords: timeline, slider, carousel, site
*/


// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_timeline_slider');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
// Remove $block['id'] context to ensure global get_field() works correctly
$site_timeline_items = get_field('timeline_slider');
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>"
    class="custom-block block-timeline-carousel bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">

    <?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

    <div class="content-wrap wrap  <?= esc_attr($site_block_opts['class'] ?? '') ?>">

        <div class="timeline-wrapper">
            <div class="timeline-slider">

                <?php if (have_rows('timeline_slider')): ?>
                    <?php while (have_rows('timeline_slider')):
                        the_row();
                        $site_year = get_sub_field('year');
                        $site_heading = get_sub_field('heading');
                        $site_description = get_sub_field('description');
                        $site_image = get_sub_field('image');
                        ?>
                        <div class="timeline-slide" data-year="<?= esc_attr($site_year); ?>">
                            <div class="timeline-slide-content d-flex flex-wrap flex-direction-row two-col d-gap-60">
                                <div class="timeline-info">
                                    <span class="timeline-year"><?= esc_html($site_year); ?></span>
                                    <h4 class="timeline-title d-mb-50"><?= esc_html($site_heading); ?></h4>
                                    <p class="timeline-text"><?= esc_html($site_description); ?></p>
                                </div>
                                <?php if ($site_image): ?>
                                    <figure class="radius-30 overflow-hidden">
                                        <img class="image-cover" src="<?= esc_url($site_image); ?>"
                                            alt="<?= esc_attr($site_heading . ' - Timeline Image ' . $site_year); ?>">
                                    </figure>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No timeline slides found.</p>
                <?php endif; ?>

            </div>

            <div class="btn-wrap">
                <button class="prev-btn post-prev slick-arrow slick-disabled" aria-disabled="true">
                    <svg width="12" height="12" viewBox="0 0 12 12">
                        <path
                            d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z"
                            fill="#1F0D3C"></path>
                    </svg>
                </button>
                <button class="next-btn post-next slick-arrow" aria-disabled="false">
                    <svg width="12" height="12" viewBox="0 0 12 12">
                        <path
                            d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z"
                            fill="#1F0D3C"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="timeline-nav">
            <?php if (have_rows('timeline_slider')): ?>
                <?php while (have_rows('timeline_slider')):
                    the_row();
                    $site_year = get_sub_field('year'); ?>
                    <div class="timeline-nav__item"><span><?= esc_html($site_year); ?></span></div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

    </div>
</section>


