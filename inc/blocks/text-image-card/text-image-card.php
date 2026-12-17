<?php
/**
 * Block Name: Text Image Card
 * Description: Heading with a set of cards combining icon or image and text.
 * Block Keywords: text, image, cards
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// Fetch fields with $site_ prefix
$site_heading = get_field('heading') ?? '';
$site_cards   = get_field('text_image_card_content') ?? [];

if (empty($site_heading) && empty($site_cards)) {
    return;
}

// Block options (spacing, background, parallax, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_text_image_card');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-text-image-card d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap d-flex flex-direction-column <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <?php if ($site_heading): ?>
            <div class="text-wrapper d-flex align-left">
                <h2 class="section-title"><?php echo esc_html($site_heading) ?></h2>
            </div>
        <?php endif; ?>

        <?php if (! empty($site_cards) && is_array($site_cards)): ?>
            <div class="text-image-card-wrapper d-flex flex-direction-column d-gap-30">

                <?php foreach ($site_cards as $card):
                    $image     = $card['image'] ?? '';
                    $icon_url  = $card['icon'] ?? '';
                    $title     = $card['title'] ?? '';
                    $desc      = $card['description'] ?? '';
                    $button    = is_array($card['button'] ?? null) ? $card['button'] : [];

                    // Image data (array expected; accept ID/URL too)
                    if (is_array($image)) {
                        $img_src = $image['url'] ?? '';
                        $img_alt = ($image['alt'] ?? '') ?: $title;
                    } elseif (is_numeric($image)) {
                        $img_src = (string) wp_get_attachment_image_url((int) $image, 'large');
                        $img_alt = get_post_meta((int) $image, '_wp_attachment_image_alt', true) ?: $title;
                    } else {
                        $img_src = (string) $image;
                        $img_alt = $title;
                    }

                    // Icon (URL expected; accept array/ID too)
                    if (is_array($icon_url)) {
                        $icon_url = $icon_url['url'] ?? '';
                    } elseif (is_numeric($icon_url)) {
                        $icon_url = wp_get_attachment_url((int) $icon_url);
                    }

                    // Button data
                    $btn_url    = $button['url'] ?? '';
                    $btn_title  = $button['title'] ?? '';
                    $btn_blank  = ! empty($button['target']);
                ?>

                    <div class="card-item d-flex flex-direction-row align-left light-bg">

                        <?php if ($img_src): ?>
                            <figure class="main-image radius-20">
                                <img class="image-cover" src="<?php echo esc_url($img_src) ?>" alt="<?php echo esc_attr($img_alt) ?>" loading="lazy">
                            </figure>
                        <?php endif; ?>

                        <div class="card-content d-flex flex-direction-column d-gap-30">

                            <?php if ($icon_url): ?>
                                <figure>
                                    <img src="<?php echo esc_url($icon_url) ?>" alt="" loading="lazy">
                                </figure>
                            <?php endif; ?>

                            <?php if ($title): ?>
                                <h4 class="title-text"><?php echo esc_html($title) ?></h4>
                            <?php endif; ?>

                            <?php if ($desc): ?>
                                <p class="text-content"><?php echo wp_kses_post(nl2br($desc)) ?></p>
                            <?php endif; ?>

                            <?php if ($btn_title && $btn_url): ?>
                                <div class="cta-buttons">
                                    <a class="btn primary" href="<?php echo esc_url($btn_url) ?>"<?php echo $btn_blank ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                                        <span><?php echo esc_html($btn_title) ?></span>
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                            <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="white"></path>
                                        </svg>
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>


