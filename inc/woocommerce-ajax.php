<?php
/**
 * WooCommerce product filter: shared query, renderer and AJAX handler.
 *
 * Used by the "Product Filter" (grid layout) and "Product List – All" (A–Z layout) blocks.
 * The block templates render the first page with theme_product_filter_render_items(), and the
 * AJAX handler returns more pages / filtered results with the same function, so the markup is
 * always identical.
 *
 * Also registers the shared front-end script `theme-product-filter`
 * (assets/js/woo-product-filter.js) with its config (window.themeProductFilter). The blocks
 * list it in their "Script Dependencies" header.
 *
 * AJAX action: theme_product_filter (logged-in and logged-out).
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('THEME_PRODUCT_FILTER_ACTION')) {
    define('THEME_PRODUCT_FILTER_ACTION', 'theme_product_filter');
}

/* -------------------------------------------------------------------------
 * Script + config
 * ---------------------------------------------------------------------- */

if (!function_exists('theme_product_filter_register_script')) {
    /**
     * Register the shared filter script and attach its config.
     * Only loaded where a block depends on it.
     */
    function theme_product_filter_register_script()
    {
        $file = get_template_directory() . '/assets/js/woo-product-filter.js';
        if (!file_exists($file)) {
            return;
        }

        wp_register_script(
            'theme-product-filter',
            get_template_directory_uri() . '/assets/js/woo-product-filter.js',
            [],
            filemtime($file),
            true
        );

        $config = [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'action'  => THEME_PRODUCT_FILTER_ACTION,
            'nonce'   => wp_create_nonce(THEME_PRODUCT_FILTER_ACTION),
            'i18n'    => [
                'found'       => __('%d products found', 'block-startup-theme'),
                'foundOne'    => __('1 product found', 'block-startup-theme'),
                'none'        => __('No products found', 'block-startup-theme'),
                'loading'     => __('Loading products…', 'block-startup-theme'),
                'error'       => __('Sorry, the products could not be loaded. Please try again.', 'block-startup-theme'),
                'keyword'     => __('Keyword: %s', 'block-startup-theme'),
                'onSale'      => __('On sale', 'block-startup-theme'),
                'inStock'     => __('In stock', 'block-startup-theme'),
                'remove'      => __('Remove filter: %s', 'block-startup-theme'),
                'categories'  => __('Filter by category', 'block-startup-theme'),
                'selectedCat' => __('%d categories selected', 'block-startup-theme'),
            ],
        ];

        wp_add_inline_script(
            'theme-product-filter',
            'window.themeProductFilter = ' . wp_json_encode($config) . ';',
            'before'
        );
    }
}
add_action('init', 'theme_product_filter_register_script');

/* -------------------------------------------------------------------------
 * Arguments
 * ---------------------------------------------------------------------- */

if (!function_exists('theme_product_filter_sort_options')) {
    /**
     * Whitelisted sort values (WooCommerce catalog ordering names) => labels.
     *
     * @return array<string,string>
     */
    function theme_product_filter_sort_options()
    {
        return [
            'menu_order' => __('Default sorting', 'block-startup-theme'),
            'popularity' => __('Sort by popularity', 'block-startup-theme'),
            'rating'     => __('Sort by average rating', 'block-startup-theme'),
            'date'       => __('Sort by latest', 'block-startup-theme'),
            'price'      => __('Sort by price: low to high', 'block-startup-theme'),
            'price-desc' => __('Sort by price: high to low', 'block-startup-theme'),
        ];
    }
}

if (!function_exists('theme_product_filter_parse_args')) {
    /**
     * Sanitise filter arguments (from $_POST, $_GET or block settings).
     *
     * @param array $raw Unslashed raw values.
     * @return array
     */
    function theme_product_filter_parse_args($raw)
    {
        $raw    = is_array($raw) ? $raw : [];
        $layout = isset($raw['layout']) && $raw['layout'] === 'az' ? 'az' : 'grid';

        // Keyword.
        $search = isset($raw['search']) && is_scalar($raw['search']) ? sanitize_text_field((string) $raw['search']) : '';
        $search = mb_substr($search, 0, 100);

        // Category slugs (array or comma separated).
        $cats = $raw['categories'] ?? [];
        if (is_string($cats)) {
            $cats = explode(',', $cats);
        }
        $cats = is_array($cats) ? $cats : [];
        $cats = array_values(array_unique(array_filter(array_map(function ($slug) {
            return is_scalar($slug) ? sanitize_title((string) $slug) : '';
        }, $cats))));
        $cats = array_slice($cats, 0, 50);

        // Categories the block is limited to (term IDs).
        $base = $raw['base'] ?? [];
        if (is_string($base)) {
            $base = explode(',', $base);
        }
        $base = is_array($base) ? array_slice(array_values(array_unique(array_filter(array_map('absint', $base)))), 0, 50) : [];

        // Sort.
        $sort = isset($raw['sort']) && is_scalar($raw['sort']) ? sanitize_key((string) $raw['sort']) : '';
        if ($layout === 'az') {
            $sort = 'title'; // A–Z grouping needs title order.
        } elseif (!array_key_exists($sort, theme_product_filter_sort_options())) {
            $default = get_option('woocommerce_default_catalog_orderby', 'menu_order');
            $sort    = array_key_exists($default, theme_product_filter_sort_options()) ? $default : 'menu_order';
        }

        $max_per_page = $layout === 'az' ? 500 : 100;
        $per_page     = isset($raw['per_page']) ? absint($raw['per_page']) : 0;
        if ($per_page < 1) {
            $per_page = $layout === 'az' ? 200 : 12;
        }

        $uid = isset($raw['uid']) && is_scalar($raw['uid']) ? sanitize_html_class((string) $raw['uid']) : '';

        $flag = function ($key, $default = false) use ($raw) {
            if (!isset($raw[$key])) {
                return $default;
            }
            return in_array($raw[$key], [true, 1, '1', 'true', 'yes', 'on'], true);
        };

        return [
            'layout'      => $layout,
            'uid'         => $uid !== '' ? $uid : 'product-filter',
            'search'      => $search,
            'categories'  => $cats,
            'base'        => $base,
            'on_sale'     => $flag('on_sale'),
            'in_stock'    => $flag('in_stock'),
            'sort'        => $sort,
            'page'        => max(1, isset($raw['page']) ? absint($raw['page']) : 1),
            'per_page'    => min($per_page, $max_per_page),
            // Display options.
            'show_image'  => $flag('show_image', $layout === 'grid'),
            'show_price'  => $flag('show_price', true),
            'show_rating' => $flag('show_rating'),
            'show_badge'  => $flag('show_badge', true),
            'show_cart'   => $flag('show_cart'),
        ];
    }
}

/* -------------------------------------------------------------------------
 * Query
 * ---------------------------------------------------------------------- */

if (!function_exists('theme_product_filter_query')) {
    /**
     * Run the product query.
     *
     * @param array $args Output of theme_product_filter_parse_args().
     * @return array{ids:int[],total:int,has_more:bool}
     */
    function theme_product_filter_query($args)
    {
        $empty = ['ids' => [], 'total' => 0, 'has_more' => false];
        if (!function_exists('wc_get_product_visibility_term_ids')) {
            return $empty;
        }

        $visibility = wc_get_product_visibility_term_ids();
        $tax_query  = ['relation' => 'AND'];

        // Catalog visibility: hidden products never show; "shop only"/"search only" respected.
        $exclude = [$args['search'] !== '' ? 'exclude-from-search' : 'exclude-from-catalog'];
        if ($args['in_stock'] || get_option('woocommerce_hide_out_of_stock_items') === 'yes') {
            $exclude[] = 'outofstock';
        }
        $exclude_ids = array_filter(array_map(function ($key) use ($visibility) {
            return $visibility[$key] ?? 0;
        }, $exclude));
        if ($exclude_ids) {
            $tax_query[] = [
                'taxonomy' => 'product_visibility',
                'field'    => 'term_taxonomy_id',
                'terms'    => array_values($exclude_ids),
                'operator' => 'NOT IN',
            ];
        }

        if (!empty($args['base'])) {
            $tax_query[] = [
                'taxonomy'         => 'product_cat',
                'field'            => 'term_id',
                'terms'            => $args['base'],
                'include_children' => true,
            ];
        }

        if (!empty($args['categories'])) {
            $tax_query[] = [
                'taxonomy'         => 'product_cat',
                'field'            => 'slug',
                'terms'            => $args['categories'],
                'include_children' => true,
                'operator'         => 'IN',
            ];
        }

        $query_args = [
            'post_type'           => 'product',
            'post_status'         => 'publish',
            'fields'              => 'ids',
            'posts_per_page'      => $args['per_page'],
            'paged'               => $args['page'],
            'ignore_sticky_posts' => true,
            'tax_query'           => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
        ];

        if ($args['search'] !== '') {
            $query_args['s'] = $args['search'];
        }

        if ($args['on_sale']) {
            $sale_ids = function_exists('wc_get_product_ids_on_sale') ? wc_get_product_ids_on_sale() : [];
            if (empty($sale_ids)) {
                return $empty;
            }
            $query_args['post__in'] = array_map('absint', $sale_ids);
        }

        // Ordering (WooCommerce catalog ordering names). Meta sorts use an EXISTS / NOT EXISTS
        // clause so products without the meta value are still listed.
        $meta_sort = function ($key, $order) use (&$query_args) {
            $query_args['meta_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery
                'relation'   => 'OR',
                'sort_value' => ['key' => $key, 'compare' => 'EXISTS', 'type' => 'DECIMAL(20,4)'],
                ['key' => $key, 'compare' => 'NOT EXISTS'],
            ];
            $query_args['orderby'] = ['sort_value' => $order, 'title' => 'ASC'];
        };

        switch ($args['sort']) {
            case 'popularity':
                $meta_sort('total_sales', 'DESC');
                break;
            case 'rating':
                $meta_sort('_wc_average_rating', 'DESC');
                break;
            case 'date':
                $query_args['orderby'] = ['date' => 'DESC', 'ID' => 'DESC'];
                break;
            case 'price':
                $meta_sort('_price', 'ASC');
                break;
            case 'price-desc':
                $meta_sort('_price', 'DESC');
                break;
            case 'title':
                $query_args['orderby'] = ['title' => 'ASC', 'ID' => 'ASC'];
                break;
            case 'menu_order':
            default:
                $query_args['orderby'] = ['menu_order' => 'ASC', 'title' => 'ASC'];
                break;
        }

        $query_args = apply_filters('theme_product_filter_query_args', $query_args, $args);
        $query      = new WP_Query($query_args);
        $total      = (int) $query->found_posts;

        return [
            'ids'      => array_map('absint', $query->posts),
            'total'    => $total,
            'has_more' => ($args['page'] * $args['per_page']) < $total,
        ];
    }
}

if (!function_exists('theme_product_filter_letters')) {
    /**
     * Letters that have at least one product in the full (unpaginated) result set.
     * Only used by the A–Z layout, and only computed for page 1.
     *
     * @param array $args Parsed arguments.
     * @return string[]
     */
    function theme_product_filter_letters($args)
    {
        $all             = $args;
        $all['page']     = 1;
        $all['per_page'] = 500;
        $letters         = [];
        $page            = 1;

        do {
            $all['page'] = $page;
            $result      = theme_product_filter_query($all);
            if (!empty($result['ids'])) {
                _prime_post_caches($result['ids'], false, false);
                foreach ($result['ids'] as $id) {
                    $letters[theme_product_filter_letter(get_the_title($id))] = true;
                }
            }
            $page++;
        } while (!empty($result['has_more']) && $page <= 10);

        return array_keys($letters);
    }
}

if (!function_exists('theme_product_filter_letter')) {
    /**
     * Group letter for a product name: A–Z, or "#" for anything else.
     *
     * @param string $name Product name.
     * @return string
     */
    function theme_product_filter_letter($name)
    {
        $first = strtoupper(remove_accents(mb_substr(trim(wp_strip_all_tags((string) $name)), 0, 1)));
        return preg_match('/^[A-Z]$/', $first) ? $first : '#';
    }
}

/* -------------------------------------------------------------------------
 * Rendering
 * ---------------------------------------------------------------------- */

if (!function_exists('theme_product_filter_add_to_cart')) {
    /**
     * WooCommerce loop add-to-cart link (works with WooCommerce's AJAX add to cart).
     *
     * @param WC_Product $product Product.
     * @return string
     */
    function theme_product_filter_add_to_cart($product)
    {
        $can_buy = $product->is_purchasable() && $product->is_in_stock();
        $classes = array_filter([
            'button',
            'wp-element-button',
            'product_type_' . $product->get_type(),
            $can_buy ? 'add_to_cart_button' : '',
            ($can_buy && $product->supports('ajax_add_to_cart')) ? 'ajax_add_to_cart' : '',
        ]);

        $link_args = [
            'quantity'   => 1,
            'class'      => implode(' ', $classes),
            'attributes' => [
                'data-product_id'  => $product->get_id(),
                'data-product_sku' => $product->get_sku(),
                'aria-label'       => wp_strip_all_tags($product->add_to_cart_description()),
                'rel'              => 'nofollow',
            ],
        ];

        $html = sprintf(
            '<a href="%s" data-quantity="%s" class="%s" %s>%s</a>',
            esc_url($product->add_to_cart_url()),
            esc_attr($link_args['quantity']),
            esc_attr($link_args['class']),
            wc_implode_html_attributes($link_args['attributes']),
            esc_html($product->add_to_cart_text())
        );

        return apply_filters('woocommerce_loop_add_to_cart_link', $html, $product, $link_args); // phpcs:ignore WordPress.NamingConventions
    }
}

if (!function_exists('theme_product_filter_render_item')) {
    /**
     * One product in the results.
     *
     * @param int   $product_id Product ID.
     * @param array $args       Parsed arguments.
     * @return string
     */
    function theme_product_filter_render_item($product_id, $args)
    {
        $product = wc_get_product($product_id);
        if (!$product) {
            return '';
        }

        $name      = $product->get_name();
        $link      = get_permalink($product->get_id());
        $price     = $args['show_price'] ? $product->get_price_html() : '';
        $rating    = '';
        if ($args['show_rating'] && function_exists('wc_get_rating_html') && wc_review_ratings_enabled()) {
            $rating = wc_get_rating_html($product->get_average_rating(), $product->get_rating_count());
        }
        $on_sale   = $args['show_badge'] && $product->is_on_sale();
        $cart      = $args['show_cart'] ? theme_product_filter_add_to_cart($product) : '';

        ob_start();

        if ($args['layout'] === 'az') : ?>
            <li class="product-lists-item">
                <a class="product-lists-item-link" href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a>
                <?php if ($on_sale) : ?>
                    <span class="onsale product-filter-badge"><?php esc_html_e('Sale', 'block-startup-theme'); ?></span>
                <?php endif; ?>
                <?php if ($price) : ?>
                    <span class="price"><?php echo $price; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce price HTML. ?></span>
                <?php endif; ?>
                <?php if ($cart) : ?>
                    <span class="product-lists-item-cart"><?php echo $cart; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in theme_product_filter_add_to_cart(). ?></span>
                <?php endif; ?>
            </li>
        <?php else : ?>
            <li class="product-filter-item">
                <article class="product-filter-card">
                    <?php if ($args['show_image']) : ?>
                        <a class="product-filter-card-image" href="<?php echo esc_url($link); ?>" tabindex="-1" aria-hidden="true">
                            <?php echo $product->get_image('woocommerce_thumbnail', ['loading' => 'lazy', 'alt' => '']); // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce image HTML. ?>
                        </a>
                    <?php endif; ?>
                    <?php if ($on_sale) : ?>
                        <span class="onsale product-filter-badge"><?php esc_html_e('Sale', 'block-startup-theme'); ?></span>
                    <?php endif; ?>
                    <div class="product-filter-card-body">
                        <h3 class="product-filter-card-title">
                            <a href="<?php echo esc_url($link); ?>"><?php echo esc_html($name); ?></a>
                        </h3>
                        <?php if ($rating) : ?>
                            <div class="product-filter-card-rating"><?php echo $rating; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce rating HTML. ?></div>
                        <?php endif; ?>
                        <?php if ($price) : ?>
                            <span class="price"><?php echo $price; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce price HTML. ?></span>
                        <?php endif; ?>
                        <?php if ($cart) : ?>
                            <div class="product-filter-card-cart"><?php echo $cart; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in theme_product_filter_add_to_cart(). ?></div>
                        <?php endif; ?>
                    </div>
                </article>
            </li>
        <?php endif;

        return (string) ob_get_clean();
    }
}

if (!function_exists('theme_product_filter_render_items')) {
    /**
     * Render a page of results.
     * Grid layout: <li> items (for the results <ul>).
     * A–Z layout: one .product-lists-card group per first letter (the JS merges groups on "load more").
     *
     * @param int[] $ids  Product IDs, already ordered.
     * @param array $args Parsed arguments.
     * @return string
     */
    function theme_product_filter_render_items($ids, $args)
    {
        if (empty($ids)) {
            return '';
        }

        if ($args['layout'] !== 'az') {
            $html = '';
            foreach ($ids as $id) {
                $html .= theme_product_filter_render_item($id, $args);
            }
            return $html;
        }

        _prime_post_caches($ids, true, true);

        $groups = [];
        foreach ($ids as $id) {
            $item = theme_product_filter_render_item($id, $args);
            if ($item === '') {
                continue;
            }
            $groups[theme_product_filter_letter(get_the_title($id))][] = $item;
        }

        $html = '';
        foreach ($groups as $letter => $items) {
            $slug     = $letter === '#' ? 'other' : strtolower($letter);
            $group_id = $args['uid'] . '-letter-' . $slug;
            $html    .= '<div class="product-lists-card card-block light-bg" id="' . esc_attr($group_id) . '" data-letter="' . esc_attr($letter) . '">';
            $html    .= '<div class="product-lists-card-header"><h3 tabindex="-1">' . esc_html($letter) . '</h3></div>';
            $html    .= '<div class="product-lists-card-body"><div class="product-lists-card-item"><ul>' . implode('', $items) . '</ul></div></div>';
            $html    .= '</div>';
        }

        return $html;
    }
}

if (!function_exists('theme_product_filter_category_options')) {
    /**
     * Category filter options: top-level terms (or the block's chosen terms) with their children.
     *
     * @param int[] $limit_to Term IDs chosen in the block (empty = all top-level categories).
     * @return array<int,array{term:WP_Term,children:WP_Term[]}>
     */
    function theme_product_filter_category_options($limit_to = [])
    {
        $limit_to = array_filter(array_map('absint', (array) $limit_to));

        $parents = get_terms([
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'orderby'    => 'name',
            'order'      => 'ASC',
            'include'    => $limit_to ?: [],
            'parent'     => $limit_to ? '' : 0,
        ]);
        if (empty($parents) || is_wp_error($parents)) {
            return [];
        }

        $options = [];
        foreach ($parents as $parent) {
            $children = get_terms([
                'taxonomy'   => 'product_cat',
                'hide_empty' => true,
                'orderby'    => 'name',
                'order'      => 'ASC',
                'parent'     => $parent->term_id,
            ]);
            $options[] = [
                'term'     => $parent,
                'children' => (!empty($children) && !is_wp_error($children)) ? $children : [],
            ];
        }

        return $options;
    }
}

if (!function_exists('theme_product_filter_initial_args')) {
    /**
     * Block settings + safe initial state from the URL (?search=, ?category=, ?on_sale=, ?in_stock=, ?sort=)
     * or the current product category archive.
     *
     * @param array $settings Block settings (layout, per_page, show_* flags, base, sort…).
     * @return array Parsed arguments.
     */
    function theme_product_filter_initial_args($settings)
    {
        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only display state.
        $raw = $settings;
        if (isset($_GET['search'])) {
            $raw['search'] = wp_unslash($_GET['search']);
        }
        if (isset($_GET['category'])) {
            $raw['categories'] = wp_unslash($_GET['category']);
        } elseif (function_exists('is_product_category') && is_product_category()) {
            $term = get_queried_object();
            if ($term instanceof WP_Term) {
                $raw['categories'] = [$term->slug];
            }
        }
        if (isset($_GET['on_sale'])) {
            $raw['on_sale'] = wp_unslash($_GET['on_sale']);
        }
        if (isset($_GET['in_stock'])) {
            $raw['in_stock'] = wp_unslash($_GET['in_stock']);
        }
        if (isset($_GET['sort'])) {
            $raw['sort'] = wp_unslash($_GET['sort']);
        }
        // phpcs:enable

        $raw['page'] = 1;
        return theme_product_filter_parse_args($raw);
    }
}

/* -------------------------------------------------------------------------
 * AJAX
 * ---------------------------------------------------------------------- */

if (!function_exists('theme_product_filter_ajax')) {
    /**
     * AJAX: filtered / paginated product results.
     * Response: { html, total, has_more, page, letters? }.
     */
    function theme_product_filter_ajax()
    {
        if (!check_ajax_referer(THEME_PRODUCT_FILTER_ACTION, 'nonce', false)) {
            wp_send_json_error(['message' => __('Your session has expired. Please reload the page.', 'block-startup-theme')], 403);
        }
        if (!function_exists('wc_get_product')) {
            wp_send_json_error(['message' => __('WooCommerce is not active.', 'block-startup-theme')], 400);
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above; every value is sanitised in theme_product_filter_parse_args().
        $args   = theme_product_filter_parse_args(wp_unslash($_POST));
        $result = theme_product_filter_query($args);

        $data = [
            'html'     => theme_product_filter_render_items($result['ids'], $args),
            'total'    => $result['total'],
            'has_more' => $result['has_more'],
            'page'     => $args['page'],
        ];
        if ($args['layout'] === 'az' && $args['page'] === 1) {
            $data['letters'] = $result['has_more'] ? theme_product_filter_letters($args) : null;
        }

        wp_send_json_success($data);
    }
}
add_action('wp_ajax_' . THEME_PRODUCT_FILTER_ACTION, 'theme_product_filter_ajax');
add_action('wp_ajax_nopriv_' . THEME_PRODUCT_FILTER_ACTION, 'theme_product_filter_ajax');
