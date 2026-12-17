<?php
/**
 * Block Name: Product Category Grid
 * Description: WooCommerce product category cards in rows of configurable types and sizes; shows sub-categories on category archives.
 * Block Keywords: product, category, grid, cards, woocommerce, shop
 * Block Requires: woocommerce
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 * Card markup lives in inc/woocommerce-blocks.php (site_wc_render_category_card()).
 *
 * @package block-startup-theme
 */

if (!function_exists('wc_get_product') || !function_exists('site_wc_render_category_card')) {
    if (!empty($is_preview)) {
        echo '<p class="wc-block-notice">' . esc_html__('Product Category Grid needs WooCommerce to be active.', 'block-startup-theme') . '</p>';
    }
    return;
}

// Get block options (includes id, class, style, opts, parallax info)
$site_block_opts = site_render_block_options($block, 'site_product_category_grid');

// Apply custom styles if available
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Local variables
$site_heading        = get_field('heading') ?: '';
$site_parallax_image = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on    = !empty($site_block_opts['parallax_enabled']);
$site_archive_mode   = get_field('archive_children');
$site_archive_mode   = (null === $site_archive_mode) ? true : (bool) $site_archive_mode;

// Rows of cards: each card = ['term' => WP_Term|null, 'type', 'size', 'image', 'meta', 'link'].
$site_rows = [];

// On a product category archive, show the current category's sub-categories.
if ($site_archive_mode && empty($is_preview) && is_tax('product_cat')) {
    $site_current_term = get_queried_object();

    if ($site_current_term instanceof WP_Term) {
        $site_child_terms = get_terms([
            'taxonomy'   => 'product_cat',
            'parent'     => $site_current_term->term_id,
            'hide_empty' => true,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ]);

        if (!is_wp_error($site_child_terms) && !empty($site_child_terms)) {
            $site_child_cards = [];
            foreach ($site_child_terms as $site_child_term) {
                $site_child_cards[] = [
                    'term'  => $site_child_term,
                    'type'  => 'secondary',
                    'size'  => 'medium',
                    'image' => '',
                    'meta'  => ['thumbnail', 'excerpt', 'product_count', 'read_more'],
                    'link'  => '',
                ];
            }
            $site_rows = site_wc_chunk_cards($site_child_cards, 3);

            if (empty($site_heading)) {
                /* translators: %s: category name */
                $site_heading = sprintf(__('Explore %s', 'block-startup-theme'), $site_current_term->name);
            }
        }
    }
}

// Hand-picked rows.
if (!$site_rows) {
    foreach ((array) get_field('wrap_product_grid') as $site_row) {
        if (!is_array($site_row)) {
            continue;
        }
        $site_row_cards = [];
        foreach (['one', 'two', 'three'] as $site_n) {
            $site_type = $site_row['select_type_card_' . $site_n] ?? '';
            if (empty($site_type)) {
                continue;
            }
            $site_term  = site_wc_get_category($site_row['select_product_category_card_' . $site_n] ?? '');
            $site_image = $site_row['select_image_card_' . $site_n] ?? '';

            // Skip empty cards and cards whose category was deleted.
            if (!$site_term && ('image' !== $site_type || empty($site_image))) {
                continue;
            }

            $site_row_cards[] = [
                'term'  => $site_term,
                'type'  => $site_type,
                'size'  => $site_row['size_card_' . $site_n] ?? 'medium',
                'image' => $site_image,
                'meta'  => (array) ($site_row['select_meta_card_' . $site_n] ?? []),
                'link'  => $site_row['category_link_' . $site_n] ?? '',
            ];
        }
        if ($site_row_cards) {
            $site_rows[] = $site_row_cards;
        }
    }
}

if (!$site_rows && empty($is_preview) && empty($site_heading)) {
    return;
}

// Section classes
$site_section_classes = 'custom-block block-product-grid block-wc-category-grid';
if ($site_parallax_on) {
    $site_section_classes .= ' bg-parallax';
}
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? ''); ?>"
         class="<?php echo esc_attr($site_section_classes); ?>">

    <?php if ($site_parallax_on && !empty($site_parallax_image)): ?>
        <?php site_add_block_parallax($site_parallax_image); ?>
    <?php endif; ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-column">

        <?php if (!empty($site_heading)): ?>
            <div class="text-wrapper d-flex align-left">
                <h2 class="section-title"><?php echo esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if ($site_rows): ?>
            <div class="product-grid m-masonry-grid d-flex flex-direction-column d-gap-30">
                <?php foreach ($site_rows as $site_row_cards): ?>
                    <div class="card-row card-grid d-flex flex-direction-row flex-wrap">
                        <?php
                        foreach ($site_row_cards as $site_card) {
                            site_wc_render_category_card($site_card['term'], $site_card);
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (!empty($is_preview)): ?>
            <p class="wc-block-notice"><?php echo esc_html__('Add a row and choose product categories to fill the grid.', 'block-startup-theme'); ?></p>
        <?php endif; ?>
    </div>
</section>
