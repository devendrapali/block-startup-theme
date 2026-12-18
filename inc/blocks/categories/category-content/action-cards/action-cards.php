<?php
/**
 * Block Name: Action Cards
 * Description: Row of quick-link cards with icon, title and text. Can overlap the block above.
 * Block Keywords: action, cards, quick links, icons, overlap
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_action_cards');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_overlap = (bool) get_field('overlap');
$site_columns = (string) get_field('columns');
$site_columns = in_array($site_columns, ['2', '3', '4'], true) ? $site_columns : '3';
$site_cards   = array_filter(get_field('cards') ?: [], function ($row) {
    return ($row['title'] ?? '') !== '' || ($row['text'] ?? '') !== '';
});

if (!$site_cards) {
    return;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-action-cards<?php echo $site_overlap ? ' action-cards--overlap' : ''; ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="grid-cols grid-cols--<?php echo esc_attr($site_columns); ?> action-cards__grid">
            <?php foreach ($site_cards as $site_card) :
                $site_card_scheme = in_array($site_card['card_scheme'] ?? '', ['dark', 'brand'], true) ? 'scheme-' . $site_card['card_scheme'] : 'scheme-light';
                $site_link        = $site_card['link'] ?? null;
                $site_has_link    = site_has_link($site_link);
                $site_title       = (string) ($site_card['title'] ?? '');
                ?>
                <div class="action-card <?php echo esc_attr($site_card_scheme); ?>">
                    <?php if (!empty($site_card['icon'])) : ?>
                        <span class="action-card__icon"><?php echo site_block_image($site_card['icon'], 'thumbnail', ['alt' => '']); ?></span>
                    <?php endif; ?>
                    <div class="action-card__body">
                        <?php if ($site_title !== '') : ?>
                            <h3 class="action-card__title">
                                <?php if ($site_has_link) : ?>
                                    <a href="<?php echo esc_url($site_link['url']); ?>"<?php echo !empty($site_link['target']) ? ' target="' . esc_attr($site_link['target']) . '" rel="noopener"' : ''; ?>><?php echo esc_html($site_title); ?></a>
                                <?php else : ?>
                                    <?php echo esc_html($site_title); ?>
                                <?php endif; ?>
                            </h3>
                        <?php endif; ?>
                        <?php if (($site_card['text'] ?? '') !== '') : ?>
                            <p class="action-card__text"><?php echo esc_html($site_card['text']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
