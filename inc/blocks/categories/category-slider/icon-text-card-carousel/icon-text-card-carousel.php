<?php
/**
 * Block Name: Icon Text Card Carousel
 * Description: Carousel of cards with icon, title and description.
 * Block Keywords: carousel, cards, icon, text
 * Script Dependencies: slick, jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// Fetch fields with $site_ prefix
$site_heading = get_field('heading') ?? '';
$site_cards   = get_field('icon_text_card_carousel_content') ?? [];

// Block options (spacing, background, parallax, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_icon_text_card_carousel');

// Add inline styles if any
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-icon-text-card-carousel d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap d-flex flex-direction-column <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <?php if ($site_heading): ?>
            <div class="text-wrapper narrow d-flex align-left">
                <h2 class="section-title"><?php echo esc_html($site_heading) ?></h2>
            </div>
        <?php endif; ?>

        <?php if (! empty($site_cards) && is_array($site_cards)): ?>
            <div class="icon-text-carousel d-flex flex-direction-column d-gap-30">
                <div class="card-row card-grid d-flex flex-direction-row flex-wrap">

                    <?php foreach ($site_cards as $card):
                        $icon_url     = $card['icon'] ?? '';
                        // Icon field returns a URL; also accept an array or attachment ID.
                        if (is_array($icon_url)) {
                            $icon_url = $icon_url['url'] ?? '';
                        } elseif (is_numeric($icon_url)) {
                            $icon_url = wp_get_attachment_image_url((int) $icon_url, 'medium') ?: '';
                        }
                        $title        = $card['title'] ?? '';
                        $description  = $card['description'] ?? '';
                    ?>
                        <div class="card-item d-flex flex-direction-column align-left card-medium">
                            <?php if ($icon_url): ?>
                                <figure>
                                    <img src="<?php echo esc_url($icon_url) ?>" alt="" loading="lazy" decoding="async">
                                </figure>
                            <?php endif; ?>

                            <?php if ($title): ?>
                                <h5 class="title-text"><?php echo esc_html($title) ?></h5>
                            <?php endif; ?>

                            <?php if ($description): ?>
                                <p class="text-content"><?php echo wp_kses_post(nl2br($description)) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                </div> <!-- .card-row .card-grid -->

                <!-- Navigation Buttons -->
                <div class="btn-wrap">
                    <button type="button" class="prev-btn-card" aria-label="Previous">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z" fill="#1F0D3C" />
                        </svg>
                    </button>

                    <button type="button" class="next-btn-card" aria-label="Next">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#1F0D3C" />
                        </svg>
                    </button>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
