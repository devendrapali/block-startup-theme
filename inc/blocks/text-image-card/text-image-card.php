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

// Block options (spacing, background, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_text_image_card');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-text-image-card d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?>">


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
                                    <?php echo site_button(['link' => ['url' => $btn_url, 'target' => $btn_blank ? '_blank' : ''], 'label' => $btn_title]); ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>

