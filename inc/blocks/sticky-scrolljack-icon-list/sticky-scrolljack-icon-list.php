<?php
/**
 * Block Name: Sticky Icon List
 * Description: Sticky heading with a scrolling list of icon items.
 * Block Keywords: sticky, icon, list, scroll
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */


// Fetch fields with $site_ prefix
$site_heading     = get_field('heading') ?? '';
$site_description = get_field('description') ?? '';
$site_button      = get_field('button') ?? [];
$site_items       = get_field('scrolljack_content') ?? [];
$site_button      = is_array($site_button) ? $site_button : [];

if (empty($site_heading) && empty($site_description) && empty($site_items)) {
    return;
}

// Block options (spacing, background, parallax, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_sticky_scrolljack_icon_list');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-sticky-scrolljack-icon-list d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap d-flex flex-direction-row <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <!-- Sticky Column -->
        <div class="sticky-wrapper">
            <div class="sticky-content d-flex flex-direction-column">

                <?php if ($site_heading): ?>
                    <h3><?php echo esc_html($site_heading) ?></h3>
                <?php endif; ?>

                <?php if ($site_description): ?>
                    <p><?php echo wp_kses_post(nl2br($site_description)) ?></p>
                <?php endif; ?>

                <?php if (! empty($site_button['url']) && ! empty($site_button['title'])): ?>
                    <div class="cta-buttons">
                        <a class="btn primary" href="<?php echo esc_url($site_button['url']) ?>"
                           target="<?php echo ! empty($site_button['target']) ? '_blank' : '_self' ?>"<?php echo ! empty($site_button['target']) ? ' rel="noopener noreferrer"' : '' ?>>
                            <span><?php echo esc_html($site_button['title']) ?></span>
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="white"></path>
                            </svg>
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Scrolljack Icon List Column -->
        <?php if (! empty($site_items) && is_array($site_items)): ?>
            <div class="icon-content d-flex flex-direction-column">

                <?php foreach ($site_items as $item):
                    $icon_url  = $item['icon'] ?? '';
                    $title     = $item['title'] ?? '';
                    $desc      = $item['description'] ?? '';
                    if (is_array($icon_url)) {
                        $icon_url = $icon_url['url'] ?? '';
                    } elseif (is_numeric($icon_url)) {
                        $icon_url = wp_get_attachment_url((int) $icon_url);
                    }
                ?>
                    <div class="icon-content-item">
                        <div class="icon-title d-flex flex-direction-row">
                            <?php if ($icon_url): ?>
                                <img src="<?php echo esc_url($icon_url) ?>" alt="" loading="lazy">
                            <?php endif; ?>
                            <?php if ($title): ?>
                                <h5><?php echo esc_html($title) ?></h5>
                            <?php endif; ?>
                        </div>
                        <?php if ($desc): ?>
                            <p><?php echo wp_kses_post(nl2br($desc)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>
