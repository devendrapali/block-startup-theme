<?php
/**
 * WooCommerce helpers shared by the product blocks
 * (Product Grid, Product Category Grid).
 *
 * Every function is wrapped in function_exists() so a child theme can
 * override it, and every function bails out quietly when WooCommerce
 * is not active.
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('site_wc_is_active')) {
    /**
     * Whether the WooCommerce API is available.
     */
    function site_wc_is_active() {
        return function_exists('wc_get_product');
    }
}

if (!function_exists('site_wc_arrow_icon')) {
    /**
     * Arrow icon used by the card "read more" links (decorative).
     */
    function site_wc_arrow_icon() {
        return '<svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M9.88288 5.24136L5.24261 9.88285C5.10876 10.0391 4.88567 10.0391 4.75181 9.88285C4.68489 9.8159 4.64027 9.72664 4.64027 9.63738C4.64027 9.54812 4.68489 9.45887 4.75181 9.39192L8.76743 5.35293H0.356944C0.156163 5.35293 0 5.19673 0 4.9959C0 4.79506 0.156163 4.63886 0.356944 4.63886H8.76743L4.75181 0.599872C4.59565 0.465983 4.59565 0.242834 4.75181 0.108945C4.90798 -0.0249437 5.10876 -0.0472586 5.24261 0.108945L9.88288 4.75043C10.039 4.88432 10.039 5.10747 9.88288 5.24136Z" fill="currentColor"></path></svg>';
    }
}

if (!function_exists('site_wc_card_type_class')) {
    /**
     * Map a card type (primary / secondary / image) to its CSS class.
     */
    function site_wc_card_type_class($type) {
        switch ($type) {
            case 'primary':
                return 'primary-bg';
            case 'secondary':
                return 'light-bg';
            case 'image':
                return 'image-card';
        }
        return '';
    }
}

if (!function_exists('site_wc_card_size_class')) {
    /**
     * Map a card size (small / medium / large) to its CSS class.
     */
    function site_wc_card_size_class($size) {
        $size = in_array($size, ['small', 'medium', 'large'], true) ? $size : 'medium';
        return 'card-' . $size;
    }
}

if (!function_exists('site_wc_image_html')) {
    /**
     * Render an image field value (attachment ID, image array or URL).
     *
     * @param mixed  $value Image field value.
     * @param string $alt   Fallback alt text.
     * @param string $size  Image size.
     * @return string <img> markup or empty string.
     */
    function site_wc_image_html($value, $alt = '', $size = 'large') {
        if (empty($value)) {
            return '';
        }

        $attachment_id = 0;
        $url           = '';

        if (is_array($value)) {
            $attachment_id = !empty($value['ID']) ? (int) $value['ID'] : (!empty($value['id']) ? (int) $value['id'] : 0);
            $url           = $value['url'] ?? '';
        } elseif (is_numeric($value)) {
            $attachment_id = (int) $value;
        } elseif (is_string($value)) {
            $url = $value;
        }

        if ($attachment_id) {
            $image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', true);
            $html      = wp_get_attachment_image($attachment_id, $size, false, [
                'class'    => 'image-cover',
                'alt'      => $image_alt !== '' ? $image_alt : $alt,
                'decoding' => 'async',
                'loading'  => 'lazy',
            ]);
            if ($html) {
                return $html;
            }
        }

        if ($url) {
            return sprintf(
                '<img decoding="async" loading="lazy" class="image-cover" src="%s" alt="%s">',
                esc_url($url),
                esc_attr($alt)
            );
        }

        return '';
    }
}

if (!function_exists('site_wc_get_card_product')) {
    /**
     * Resolve a post_object field value (ID, WP_Post or WC_Product) to a
     * visible, published WooCommerce product.
     *
     * @param mixed $value Field value.
     * @return WC_Product|null
     */
    function site_wc_get_card_product($value) {
        if (!site_wc_is_active() || empty($value)) {
            return null;
        }

        if ($value instanceof WC_Product) {
            $product = $value;
        } else {
            $id      = $value instanceof WP_Post ? $value->ID : (is_array($value) ? (int) ($value['ID'] ?? 0) : (int) $value);
            $product = $id ? wc_get_product($id) : false;
        }

        if (!$product || 'publish' !== $product->get_status() || !$product->is_visible()) {
            return null;
        }

        return $product;
    }
}

if (!function_exists('site_wc_query_products')) {
    /**
     * Query catalog-visible products for the "Automatic" product source.
     *
     * @param string $source   latest | on_sale | featured | best_selling | category.
     * @param int    $count    Number of products (1-24).
     * @param int    $category product_cat term ID, used when $source is "category".
     * @return WC_Product[]
     */
    function site_wc_query_products($source = 'latest', $count = 6, $category = 0) {
        if (!site_wc_is_active()) {
            return [];
        }

        $count = (int) $count;
        $count = $count > 0 ? min($count, 24) : 6;

        $args = [
            'post_type'           => 'product',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'fields'              => 'ids',
            'no_found_rows'       => true,
            'ignore_sticky_posts' => true,
            'orderby'             => 'date',
            'order'               => 'DESC',
            'tax_query'           => [], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
        ];

        // Respect catalog visibility and the "hide out of stock" setting.
        $visibility = function_exists('wc_get_product_visibility_term_ids') ? wc_get_product_visibility_term_ids() : [];
        $exclude    = [];
        if (!empty($visibility['exclude-from-catalog'])) {
            $exclude[] = (int) $visibility['exclude-from-catalog'];
        }
        if ('yes' === get_option('woocommerce_hide_out_of_stock_items') && !empty($visibility['outofstock'])) {
            $exclude[] = (int) $visibility['outofstock'];
        }
        if ($exclude) {
            $args['tax_query'][] = [
                'taxonomy' => 'product_visibility',
                'field'    => 'term_taxonomy_id',
                'terms'    => $exclude,
                'operator' => 'NOT IN',
            ];
        }

        switch ($source) {
            case 'featured':
                if (empty($visibility['featured'])) {
                    return [];
                }
                $args['tax_query'][] = [
                    'taxonomy' => 'product_visibility',
                    'field'    => 'term_taxonomy_id',
                    'terms'    => [(int) $visibility['featured']],
                    'operator' => 'IN',
                ];
                break;

            case 'on_sale':
                $sale_ids = array_filter(array_map('absint', (array) wc_get_product_ids_on_sale()));
                if (!$sale_ids) {
                    return [];
                }
                $args['post__in'] = array_values($sale_ids);
                break;

            case 'best_selling':
                $args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
                $args['orderby']  = ['meta_value_num' => 'DESC', 'date' => 'DESC'];
                unset($args['order']);
                break;

            case 'category':
                $term = $category ? get_term((int) $category, 'product_cat') : null;
                if (!$term || is_wp_error($term)) {
                    return [];
                }
                $args['tax_query'][] = [
                    'taxonomy'         => 'product_cat',
                    'field'            => 'term_id',
                    'terms'            => [(int) $term->term_id],
                    'include_children' => true,
                ];
                break;
        }

        $query    = new WP_Query($args);
        $products = [];
        foreach ($query->posts as $product_id) {
            $product = wc_get_product($product_id);
            if ($product) {
                $products[] = $product;
            }
        }

        return $products;
    }
}

if (!function_exists('site_wc_add_to_cart_button')) {
    /**
     * WooCommerce loop-style add to cart button (supports AJAX add to cart).
     *
     * @param WC_Product $product Product.
     * @return string
     */
    function site_wc_add_to_cart_button($product) {
        if (!site_wc_is_active() || !$product instanceof WC_Product) {
            return '';
        }

        $can_buy = $product->is_purchasable() && $product->is_in_stock();
        $is_ajax = $can_buy && $product->supports('ajax_add_to_cart');

        $args = [
            'quantity'   => 1,
            'class'      => implode(' ', array_filter([
                'button',
                'wp-element-button',
                'product_type_' . $product->get_type(),
                $can_buy ? 'add_to_cart_button' : '',
                $is_ajax ? 'ajax_add_to_cart' : '',
            ])),
            'attributes' => [
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => wp_strip_all_tags($product->add_to_cart_description()),
                'rel'              => 'nofollow',
            ],
        ];

        if (method_exists($product, 'add_to_cart_success_message')) {
            $args['attributes']['data-success_message'] = $product->add_to_cart_success_message();
        }

        if ($is_ajax && 'yes' === get_option('woocommerce_enable_ajax_add_to_cart') && wp_script_is('wc-add-to-cart', 'registered')) {
            wp_enqueue_script('wc-add-to-cart');
        }

        $html = sprintf(
            '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
            esc_url($product->add_to_cart_url()),
            esc_attr($args['quantity']),
            esc_attr($args['class']),
            wc_implode_html_attributes($args['attributes']),
            esc_html($product->add_to_cart_text())
        );

        // Same filter WooCommerce uses for loop buttons, so plugins can adjust it.
        return apply_filters('woocommerce_loop_add_to_cart_link', $html, $product, $args); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
    }
}

if (!function_exists('site_wc_product_summary')) {
    /**
     * Plain-text short description (falls back to a trimmed description).
     */
    function site_wc_product_summary($product, $words = 22) {
        if (!$product instanceof WC_Product) {
            return '';
        }
        $text = $product->get_short_description();
        if ('' === trim(wp_strip_all_tags($text))) {
            $text = $product->get_description();
        }
        return wp_trim_words(wp_strip_all_tags(strip_shortcodes($text)), $words, '&hellip;');
    }
}

if (!function_exists('site_wc_render_product_card')) {
    /**
     * Render one product card (.card-item) used by the Product Grid block.
     *
     * @param WC_Product $product Product.
     * @param array      $card {
     *     @type string $type            primary | secondary | image.
     *     @type string $size            small | medium | large.
     *     @type mixed  $image           Optional image override (ID / array / URL).
     *     @type array  $meta            Any of: category, excerpt, read_more.
     *     @type bool   $show_image      Show the product image on text cards.
     *     @type bool   $show_price      Show the price.
     *     @type bool   $show_rating     Show the star rating.
     *     @type bool   $show_sale_badge Show the "Sale" badge.
     *     @type bool   $show_add_to_cart Show the add to cart button.
     * }
     */
    function site_wc_render_product_card($product, $card = []) {
        if (!site_wc_is_active() || !$product instanceof WC_Product) {
            return;
        }

        $card = wp_parse_args($card, [
            'type'             => 'primary',
            'size'             => 'medium',
            'image'            => '',
            'meta'             => [],
            'show_image'       => true,
            'show_price'       => true,
            'show_rating'      => false,
            'show_sale_badge'  => true,
            'show_add_to_cart' => true,
        ]);

        $type = in_array($card['type'], ['primary', 'secondary', 'image'], true) ? $card['type'] : 'primary';
        $meta = array_map('strval', (array) $card['meta']);

        $name      = $product->get_name();
        $permalink = $product->get_permalink();
        $is_image  = ('image' === $type);
        $classes   = trim(site_wc_card_type_class($type) . ' product-card d-flex flex-direction-column align-left ' . site_wc_card_size_class($card['size']));

        // Image: card override first, then the product image (WooCommerce placeholder if none).
        $image_html = '';
        if ($is_image || $card['show_image']) {
            $size       = $is_image ? 'woocommerce_single' : 'woocommerce_thumbnail';
            $image_html = site_wc_image_html($card['image'], $name, $size);
            if ('' === $image_html) {
                $image_html = $product->get_image($size, ['class' => 'image-cover', 'alt' => $name]);
            }
        }

        $sale_badge = '';
        if ($card['show_sale_badge'] && $product->is_on_sale()) {
            $sale_badge = '<span class="pill sale-badge">' . esc_html__('Sale', 'block-startup-theme') . '</span>';
        }
        ?>
        <div class="card-item <?php echo esc_attr($classes); ?>">
            <?php if ($is_image): ?>
                <a class="product-card-media" href="<?php echo esc_url($permalink); ?>">
                    <figure>
                        <?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core/WC image markup ?>
                    </figure>
                    <?php echo $sale_badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above ?>
                    <span class="screen-reader-text"><?php echo esc_html($name); ?></span>
                </a>
            <?php else: ?>

                <?php if ($image_html): ?>
                    <a class="product-card-media" href="<?php echo esc_url($permalink); ?>" tabindex="-1" aria-hidden="true">
                        <figure class="product-card-image">
                            <?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </figure>
                        <?php echo $sale_badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                <?php elseif ($sale_badge): ?>
                    <?php echo $sale_badge; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php endif; ?>

                <?php
                if (in_array('category', $meta, true)) {
                    $categories = wc_get_product_category_list($product->get_id(), ', ', '<p class="pill product-card-cats">', '</p>');
                    if ($categories) {
                        echo wp_kses_post($categories);
                    }
                }
                ?>

                <h4 class="title-text">
                    <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($name); ?></a>
                </h4>

                <?php
                if ($card['show_rating']) {
                    $rating_html = wc_get_rating_html($product->get_average_rating(), $product->get_rating_count());
                    if ($rating_html) {
                        echo '<div class="product-card-rating">' . wp_kses_post($rating_html) . '</div>';
                    }
                }
                ?>

                <?php if ($card['show_price'] && '' !== $product->get_price_html()): ?>
                    <p class="price product-card-price"><?php echo wp_kses_post($product->get_price_html()); ?></p>
                <?php endif; ?>

                <?php
                if (in_array('excerpt', $meta, true)) {
                    $summary = site_wc_product_summary($product);
                    if ($summary) {
                        echo '<p class="text-content">' . esc_html($summary) . '</p>';
                    }
                }
                ?>

                <?php
                $show_read_more = in_array('read_more', $meta, true);
                if ($card['show_add_to_cart'] || $show_read_more): ?>
                    <div class="product-card-actions d-flex flex-wrap">
                        <?php if ($card['show_add_to_cart']): ?>
                            <?php echo site_wc_add_to_cart_button($product); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper ?>
                        <?php endif; ?>
                        <?php if ($show_read_more): ?>
                            <a href="<?php echo esc_url($permalink); ?>"
                               class="link-element d-inline-block"
                               aria-label="<?php echo esc_attr(sprintf(/* translators: %s: product name */ __('View product: %s', 'block-startup-theme'), $name)); ?>">
                                <?php echo site_wc_arrow_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
        <?php
    }
}

if (!function_exists('site_wc_get_category')) {
    /**
     * Resolve a taxonomy field value (ID, WP_Term or array) to a product_cat term.
     *
     * @return WP_Term|null
     */
    function site_wc_get_category($value) {
        if (empty($value)) {
            return null;
        }
        if ($value instanceof WP_Term) {
            $term_id = $value->term_id;
        } elseif (is_array($value)) {
            $first   = reset($value);
            $term_id = $first instanceof WP_Term ? $first->term_id : (int) $first;
        } else {
            $term_id = (int) $value;
        }
        $term = $term_id ? get_term($term_id, 'product_cat') : null;
        return ($term instanceof WP_Term) ? $term : null;
    }
}

if (!function_exists('site_wc_category_product_count')) {
    /**
     * Visible product count of a product category (WooCommerce's recount, else term count).
     */
    function site_wc_category_product_count($term) {
        if (!$term instanceof WP_Term) {
            return 0;
        }
        $count = get_term_meta($term->term_id, 'product_count_product_cat', true);
        return ('' !== $count && false !== $count) ? (int) $count : (int) $term->count;
    }
}

if (!function_exists('site_wc_category_image_html')) {
    /**
     * Category image: custom override, else the WooCommerce category thumbnail.
     *
     * @param WP_Term|null $term        Category.
     * @param mixed        $override    Optional image field value.
     * @param string       $size        Image size.
     * @param bool         $placeholder Fall back to the WooCommerce placeholder.
     */
    function site_wc_category_image_html($term, $override = '', $size = 'woocommerce_thumbnail', $placeholder = false) {
        $alt  = $term instanceof WP_Term ? $term->name : '';
        $html = site_wc_image_html($override, $alt, $size);

        if ('' === $html && $term instanceof WP_Term) {
            $thumbnail_id = (int) get_term_meta($term->term_id, 'thumbnail_id', true);
            if ($thumbnail_id) {
                $html = site_wc_image_html($thumbnail_id, $alt, $size);
            }
        }

        if ('' === $html && $placeholder && function_exists('wc_placeholder_img')) {
            $html = wc_placeholder_img($size, ['class' => 'image-cover', 'alt' => $alt]);
        }

        return $html;
    }
}

if (!function_exists('site_wc_render_category_card')) {
    /**
     * Render one product category card (.card-item) used by the Product Category Grid block.
     *
     * @param WP_Term|null $term Category (may be null for an image-only card with a custom image).
     * @param array        $card {
     *     @type string       $type  primary | secondary | image.
     *     @type string       $size  small | medium | large.
     *     @type mixed        $image Optional image override.
     *     @type array        $meta  Any of: thumbnail, parent_category, excerpt, product_count, read_more.
     *     @type array|string $link  Optional link override (SCF link array or URL).
     * }
     */
    function site_wc_render_category_card($term, $card = []) {
        $card = wp_parse_args($card, [
            'type'  => 'secondary',
            'size'  => 'medium',
            'image' => '',
            'meta'  => [],
            'link'  => '',
        ]);

        $type     = in_array($card['type'], ['primary', 'secondary', 'image'], true) ? $card['type'] : 'secondary';
        $meta     = array_map('strval', (array) $card['meta']);
        $term     = $term instanceof WP_Term ? $term : null;
        $is_image = ('image' === $type);

        // Text cards need a category; image cards need a category or a custom image.
        if (!$term && (!$is_image || empty($card['image']))) {
            return;
        }

        // Link: custom override, else the category archive.
        $url    = '';
        $target = '';
        $title  = '';
        if (is_array($card['link']) && !empty($card['link']['url'])) {
            $url    = $card['link']['url'];
            $target = $card['link']['target'] ?? '';
            $title  = $card['link']['title'] ?? '';
        } elseif (is_string($card['link']) && '' !== $card['link']) {
            $url = $card['link'];
        } elseif ($term) {
            $term_link = get_term_link($term);
            $url       = is_wp_error($term_link) ? '' : $term_link;
        }
        $target_attr = '_blank' === $target ? ' target="_blank" rel="noopener noreferrer"' : '';
        $name        = $term ? $term->name : $title;
        $label       = $title !== '' ? $title : sprintf(/* translators: %s: category name */ __('Shop %s', 'block-startup-theme'), $name);

        $classes = trim(site_wc_card_type_class($type) . ' category-card d-flex flex-direction-column align-left ' . site_wc_card_size_class($card['size']));
        ?>
        <div class="card-item <?php echo esc_attr($classes); ?>">
            <?php if ($is_image):
                $image_html = site_wc_category_image_html($term, $card['image'], 'woocommerce_single', true);
                ?>
                <?php if ($url): ?>
                    <a class="category-card-media" href="<?php echo esc_url($url); ?>"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static ?>>
                        <figure><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
                        <?php if ($name): ?><span class="screen-reader-text"><?php echo esc_html($name); ?></span><?php endif; ?>
                    </a>
                <?php else: ?>
                    <figure><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
                <?php endif; ?>

            <?php else: ?>

                <?php
                if (in_array('thumbnail', $meta, true)) {
                    $thumb = site_wc_category_image_html($term, $card['image'], 'woocommerce_thumbnail');
                    if ($thumb) {
                        echo '<figure class="category-icon">' . $thumb . '</figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }

                if (in_array('parent_category', $meta, true) && $term->parent) {
                    $parent = get_term($term->parent, 'product_cat');
                    if ($parent instanceof WP_Term) {
                        echo '<p class="pill">' . esc_html($parent->name) . '</p>';
                    }
                }
                ?>

                <h4 class="title-text">
                    <?php if ($url): ?>
                        <a href="<?php echo esc_url($url); ?>"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html($term->name); ?></a>
                    <?php else: ?>
                        <?php echo esc_html($term->name); ?>
                    <?php endif; ?>
                </h4>

                <?php if (in_array('product_count', $meta, true)):
                    $count = site_wc_category_product_count($term);
                    ?>
                    <p class="category-card-count">
                        <?php echo esc_html(sprintf(/* translators: %s: number of products */ _n('%s product', '%s products', $count, 'block-startup-theme'), number_format_i18n($count))); ?>
                    </p>
                <?php endif; ?>

                <?php
                if (in_array('excerpt', $meta, true)) {
                    $description = wp_trim_words(wp_strip_all_tags($term->description), 30, '&hellip;');
                    if ($description) {
                        echo '<p class="text-content">' . esc_html($description) . '</p>';
                    }
                }
                ?>

                <?php if (in_array('read_more', $meta, true) && $url): ?>
                    <a href="<?php echo esc_url($url); ?>"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                       class="link-element d-inline-block"
                       aria-label="<?php echo esc_attr($label); ?>">
                        <?php echo site_wc_arrow_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                <?php endif; ?>

            <?php endif; ?>
        </div>
        <?php
    }
}

if (!function_exists('site_wc_chunk_cards')) {
    /**
     * Split a flat list into rows of three (matches the manual row layout).
     */
    function site_wc_chunk_cards(array $items, $per_row = 3) {
        return $items ? array_chunk(array_values($items), max(1, (int) $per_row)) : [];
    }
}
