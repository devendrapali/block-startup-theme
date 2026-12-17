<?php
/**
 * Block Name: Product Grid
 * Description: WooCommerce product cards in rows of configurable types and sizes — hand-picked or automatic (latest, on sale, featured, best selling, by category).
 * Block Keywords: product, grid, cards, woocommerce, shop
 * Block Requires: woocommerce
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 * Card markup lives in inc/woocommerce-blocks.php (site_wc_render_product_card()).
 *
 * @package block-startup-theme
 */

if (!function_exists('wc_get_product') || !function_exists('site_wc_render_product_card')) {
    if (!empty($is_preview)) {
        echo '<p class="wc-block-notice">' . esc_html__('Product Grid needs WooCommerce to be active.', 'block-startup-theme') . '</p>';
    }
    return;
}

// Get block options (includes id, class, style, opts, parallax info)
$site_block_opts = site_render_block_options($block, 'site_product_grid');

// Apply custom styles if available
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Local variables
$site_heading        = get_field('heading') ?: '';
$site_source         = get_field('product_source') ?: 'manual';
$site_parallax_image = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on    = !empty($site_block_opts['parallax_enabled']);

// Display options shared by every card (true_false fields; null = never saved -> default).
$site_display = [
    'show_image'       => true,
    'show_price'       => true,
    'show_rating'      => false,
    'show_sale_badge'  => true,
    'show_add_to_cart' => true,
];
foreach ($site_display as $site_flag_name => $site_flag_default) {
    $site_flag_value = get_field($site_flag_name);
    $site_display[$site_flag_name] = (null === $site_flag_value) ? $site_flag_default : (bool) $site_flag_value;
}

// Build rows of cards: each card = ['product' => WC_Product, 'type', 'size', 'image', 'meta'].
$site_rows = [];

if ('auto' === $site_source) {
    $site_meta = get_field('auto_card_meta');
    $site_auto_card = [
        'type'  => get_field('auto_card_type') ?: 'secondary',
        'size'  => get_field('auto_card_size') ?: 'medium',
        'image' => '',
        'meta'  => is_array($site_meta) ? $site_meta : ['excerpt', 'read_more'],
    ];

    $site_products = site_wc_query_products(
        get_field('auto_source') ?: 'latest',
        get_field('auto_count') ?: 6,
        get_field('auto_category') ?: 0
    );

    $site_auto_cards = [];
    foreach ($site_products as $site_product) {
        $site_auto_cards[] = $site_auto_card + ['product' => $site_product];
    }
    $site_rows = site_wc_chunk_cards($site_auto_cards, 3);
} else {
    $site_grid = get_field('wrap_product_grid');

    foreach ((array) $site_grid as $site_row) {
        if (!is_array($site_row)) {
            continue;
        }
        $site_row_cards = [];
        foreach (['one', 'two', 'three'] as $site_n) {
            $site_product = site_wc_get_card_product($site_row['select_product_card_' . $site_n] ?? '');
            if (!$site_product) {
                continue; // Empty card, or the product was deleted / hidden.
            }
            $site_row_cards[] = [
                'product' => $site_product,
                'type'    => $site_row['select_type_card_' . $site_n] ?? 'primary',
                'size'    => $site_row['size_card_' . $site_n] ?? 'medium',
                'image'   => $site_row['select_image_card_' . $site_n] ?? '',
                'meta'    => (array) ($site_row['select_meta_card_' . $site_n] ?? []),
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
$site_section_classes = 'custom-block block-product-grid block-wc-product-grid';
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
            <div class="text-wrapper d-flex align-left d-mb-50">
                <h2 class="section-title"><?php echo esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if ($site_rows): ?>
            <div class="product-grid m-masonry-grid d-flex flex-direction-column d-gap-30">
                <?php foreach ($site_rows as $site_row_cards): ?>
                    <div class="card-row card-grid d-flex flex-direction-row flex-wrap">
                        <?php
                        foreach ($site_row_cards as $site_card) {
                            site_wc_render_product_card($site_card['product'], array_merge($site_display, $site_card));
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (!empty($is_preview)): ?>
            <p class="wc-block-notice">
                <?php echo esc_html('auto' === $site_source
                    ? __('No products match these settings yet.', 'block-startup-theme')
                    : __('Add a row and choose products to fill the grid.', 'block-startup-theme')); ?>
            </p>
        <?php endif; ?>
    </div>
</section>
