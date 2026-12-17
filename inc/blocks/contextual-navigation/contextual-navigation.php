<?php
/**
 * Block Name: Contextual Navigation
 * Description: Long-form content sections with a sticky jump-to navigation.
 * Block Keywords: navigation, toc, sections, sticky
 * Script Dependencies: jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */



$site_block_opts = site_render_block_options($block, 'site_contextual_navigation');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';


$site_title              = get_field('title');
$site_display_update     = get_field('display_update_date');
$site_contextual_content = get_field('contextual_content');
$site_contextual_content = is_array($site_contextual_content) ? $site_contextual_content : [];

// Prefix for section IDs so several instances on one page never collide.
$site_id_prefix = sanitize_title(!empty($block['id']) ? $block['id'] : ($site_block_opts['id'] ?? uniqid('nav')));

// Build section IDs once so the nav and the sections always stay in sync.
$site_section_ids = [];
foreach ($site_contextual_content as $index => $item) {
    $base_slug = !empty($item['heading']) ? $item['heading'] : ('section-' . $index);
    $site_section_ids[$index] = $site_id_prefix . '-' . sanitize_title($base_slug) . '-' . intval($index);
}
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block block-contextual-navigation m-block-0 d-pt-200 d-pb-200 bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? '') ?> <?php echo esc_attr($site_parallax_class) ?>">
    <?php

    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? ''); ?>">
        <div class="navigation-inner">
            <aside class="navigation-sidebar">
                <div class="navigation-sidebar-wrapper">
                    <h6 class="navigation-sidebar-label d-mb-30">
                        <?php echo esc_html($site_title ?: __('Jump to section:', 'block-startup-theme')); ?>
                    </h6>
                    

                    <nav class="navigation-nav" aria-label="<?php echo esc_attr__('Section navigation', 'block-startup-theme'); ?>" data-lenis-prevent>
                        <span class="nav-decoration-progress"></span>
                        <ul class="navigation-list">
                            <?php if (!empty($site_contextual_content)) : ?>
                                <?php foreach ($site_contextual_content as $index => $item) :
                                    $section_id    = $site_section_ids[$index];
                                    $sidebar_label = !empty($item['section_sidebar_heading']) ? $item['section_sidebar_heading'] : ($item['heading'] ?? '');
                                    if ($sidebar_label === '') {
                                        continue;
                                    }
                                ?>
                                    <li class="navigation-item">
                                        <a class="navigation-link <?php echo $index === 0 ? 'is-active' : ''; ?>" href="#<?php echo esc_attr($section_id); ?>">
                                            <?php echo esc_html($sidebar_label); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <li class="navigation-item"><span><?php echo esc_html__('No sections found.', 'block-startup-theme'); ?></span></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </aside>

            <div class="navigation-content">
                <div class="navigation-header d-flex flex-direction-row align-center space-inbetween">
                <h1 class="page-title"><?php the_title(); ?></h1>
                <?php if (! empty($site_display_update)) : ?>
                        <div class="last-updated d-flex flex-direction-column">
                            <p><?php echo esc_html__('Last updated:', 'block-startup-theme'); ?></p> <span><?php echo esc_html(get_the_modified_time('j F Y')); ?></span>
                        </div>
                    <?php endif; ?>
                    </div>
                <?php if (!empty($site_contextual_content)) : ?>
                    <?php foreach ($site_contextual_content as $index => $item) :
                        $section_id = $site_section_ids[$index];
                    ?>
                        <article id="<?php echo esc_attr($section_id); ?>" class="navigation-section">
                            <?php if (!empty($item['heading'])) : ?>
                                <h2 class="navigation-title"><?php echo esc_html($item['heading']); ?></h2>
                            <?php endif; ?>



                            <?php if (!empty($item['description'])) : ?>
                                <div class="navigation-description">
                                    <?php echo wp_kses_post($item['description']); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($item['cta_buttons'])) : ?>
                                <div class="navigation-cta-group">
                                    <?php foreach ($item['cta_buttons'] as $btn) :
                                        $link   = $btn['url'] ?? null;
                                        $type   = $btn['cta_btn_type'] ?? 'secondary';
                                        $target = is_array($link) ? ($link['target'] ?? '') : '';
                                        if (is_array($link) && !empty($link['url'])) :
                                    ?>
                                            <a class="btn <?php echo $type === 'secondary' ? 'btn-secondary' : ''; ?>" href="<?php echo esc_url($link['url']); ?>"<?php echo $target ? ' target="' . esc_attr($target) . '"' : ''; ?><?php echo $target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
                                                <span><?php echo esc_html($link['title'] ?? ''); ?></span>
                                                <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false">
                                                    <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#fff"></path>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
