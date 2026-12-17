<?php
/**
 * Icon Text Card Grid
 * Block Keywords: icon, text, card, grid, berjé
 */


// Fetch fields with $site_ prefix
$site_heading = get_field('heading') ?? '';

// Repeater field
$site_cards = get_field('icon_text_card_content') ?? [];

// Block options (spacing, background, parallax, etc.)
$site_block_opts = site_render_block_options($block, 'site_icon_text_card_grid');

// Add styles to head if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-icon-text-card-grid bg-<?= esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?= esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap d-flex flex-direction-column <?= esc_attr($site_block_opts['class'] ?? '') ?>">

        <?php if ($site_heading): ?>
            <div class="text-wrapper d-flex align-left">
                <h2 class="section-title"><?= esc_html($site_heading) ?></h2>
            </div>
        <?php endif; ?>

        <?php if (! empty($site_cards) && is_array($site_cards)): ?>
            <div class="icon-text-grid d-flex flex-direction-column d-gap-30">
                <div class="card-row card-grid d-flex flex-direction-row flex-wrap">

                    <?php foreach ($site_cards as $card):
                        $icon_url     = $card['icon'] ?? '';
                        $title        = $card['title'] ?? '';
                        $description  = $card['description'] ?? '';
                    ?>
                        <div class="card-item d-flex flex-direction-column align-left card-medium">
                            <?php if ($icon_url): ?>
                                <figure>
                                    <img src="<?= esc_url($icon_url) ?>" alt="<?= esc_attr($title ?: 'Icon') ?>">
                                </figure>
                            <?php endif; ?>

                            <?php if ($title): ?>
                                <h5 class="title-text"><?= esc_html($title) ?></h5>
                            <?php endif; ?>

                            <?php if ($description): ?>
                                <p class="text-content"><?= wp_kses_post($description) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
