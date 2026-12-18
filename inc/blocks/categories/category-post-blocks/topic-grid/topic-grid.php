<?php
/**
 * Block Name: Topic Grid
 * Description: Numbered cards linking to categories, tags or any taxonomy's terms (with post counts), or cards entered by hand.
 * Block Keywords: topics, categories, taxonomy, terms, browse, grid, cards
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

require_once dirname(__DIR__) . '/post-blocks-setup.php';

$site_block_opts = site_render_block_options($block, 'site_topic_grid');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_columns = (int) (get_field('columns') ?: 4);
$site_columns = in_array($site_columns, [2, 3, 4, 5], true) ? $site_columns : 4;
$site_source  = get_field('source') === 'manual' ? 'manual' : 'taxonomy';

/* Every card: title, text, url, icon (SCF image), count label. */
$site_cards = [];

if ($site_source === 'manual') {
    foreach ((array) (get_field('items') ?: []) as $site_row) {
        $site_title = trim((string) ($site_row['title'] ?? ''));
        if ($site_title === '') {
            continue;
        }
        $site_link    = $site_row['link'] ?? null;
        $site_cards[] = [
            'title'  => $site_title,
            'text'   => (string) ($site_row['text'] ?? ''),
            'url'    => site_has_link($site_link) ? $site_link['url'] : '',
            'target' => is_array($site_link) ? ($site_link['target'] ?? '') : '',
            'icon'   => $site_row['icon'] ?? null,
            'count'  => '',
        ];
    }
} else {
    $site_tax = sanitize_key((string) (get_field('taxonomy') ?: 'category'));
    if (!array_key_exists($site_tax, site_post_blocks_taxonomies())) {
        $site_tax = 'category';
    }
    $site_picked = site_post_blocks_parse_terms(get_field('terms'), $site_tax)[$site_tax] ?? [];
    $site_terms  = get_terms($site_picked ? [
        'taxonomy'   => $site_tax,
        'include'    => $site_picked,
        'orderby'    => 'include',
        'hide_empty' => false,
    ] : [
        'taxonomy'   => $site_tax,
        'parent'     => 0,
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => max(1, min(50, (int) (get_field('max_terms') ?: 10))),
    ]);

    // Count label from the taxonomy's post type ("posts"), or "items" when it spans several types.
    $site_tax_obj = get_taxonomy($site_tax);
    $site_types   = $site_tax_obj ? (array) $site_tax_obj->object_type : [];
    $site_type    = count($site_types) === 1 ? get_post_type_object($site_types[0]) : null;
    $site_show_count = (bool) get_field('show_count');

    if (!is_wp_error($site_terms)) {
        foreach ($site_terms as $site_term) {
            $site_count = '';
            if ($site_show_count) {
                $site_count = $site_type
                    ? sprintf('%s %s', number_format_i18n($site_term->count), strtolower($site_term->count === 1 ? $site_type->labels->singular_name : $site_type->labels->name))
                    /* translators: %s: number of items. */
                    : sprintf(_n('%s item', '%s items', $site_term->count, 'block-startup-theme'), number_format_i18n($site_term->count));
            }
            $site_url     = get_term_link($site_term);
            $site_cards[] = [
                'title'  => $site_term->name,
                'text'   => wp_strip_all_tags(term_description($site_term)),
                'url'    => is_wp_error($site_url) ? '' : $site_url,
                'target' => '',
                'icon'   => null,
                'count'  => $site_count,
            ];
        }
    }
}

if (!$site_cards) {
    if (!empty($is_preview)) {
        echo '<p class="block-topic-grid__notice">' . esc_html__('Topic Grid: no terms or cards to show yet.', 'block-startup-theme') . '</p>';
    }
    return;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-topic-grid">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <?php
        echo site_section_head([
            'eyebrow'    => (string) get_field('eyebrow'),
            'heading'    => (string) get_field('heading'),
            'link'       => get_field('header_link'),
            'link_style' => 'outline',
        ]);
        ?>

        <ul class="grid-cols grid-cols--<?php echo esc_attr($site_columns); ?> topic-grid__list" role="list">
            <?php foreach ($site_cards as $site_i => $site_card) :
                $site_icon = $site_card['icon'] ? site_block_image($site_card['icon'], 'thumbnail', ['alt' => '', 'class' => 'topic-card__icon-img']) : '';
                $site_tag  = $site_card['url'] !== '' ? 'a' : 'div';
                ?>
                <li class="topic-grid__item">
                    <<?php echo $site_tag; ?> class="topic-card"<?php
                    if ($site_tag === 'a') {
                        echo ' href="' . esc_url($site_card['url']) . '"';
                        if ($site_card['target'] === '_blank') {
                            echo ' target="_blank" rel="noopener noreferrer"';
                        }
                    }
                    ?>>
                        <span class="topic-card__num<?php echo $site_icon ? ' topic-card__num--icon' : ''; ?>" aria-hidden="true">
                            <?php echo $site_icon ?: esc_html(str_pad((string) ($site_i + 1), 2, '0', STR_PAD_LEFT)); ?>
                        </span>
                        <span class="topic-card__title"><?php echo esc_html($site_card['title']); ?></span>
                        <?php if ($site_card['text'] !== '') : ?>
                            <span class="topic-card__text"><?php echo esc_html(wp_trim_words($site_card['text'], 20, '…')); ?></span>
                        <?php endif; ?>
                        <?php if ($site_card['count'] !== '') : ?>
                            <span class="topic-card__count"><?php echo esc_html($site_card['count']); ?></span>
                        <?php endif; ?>
                    </<?php echo $site_tag; ?>>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
