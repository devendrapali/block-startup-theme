<?php
/**
 * Block Name: Product Filter (WooCommerce)
 * Description: WooCommerce product grid with keyword search, category, sale and stock filters, sorting and load more.
 * Block Keywords: product, filter, search, woocommerce, shop
 * Script Dependencies: theme-product-filter
 * Block Requires: woocommerce
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 * Query, item markup and the AJAX handler live in inc/woocommerce-ajax.php.
 *
 * @package block-startup-theme
 */

if (!function_exists('wc_get_product') || !function_exists('theme_product_filter_query')) {
    if (!empty($is_preview)) {
        echo '<p class="block-notice">' . esc_html__('Product Filter needs WooCommerce (and inc/woocommerce-ajax.php) to be active.', 'block-startup-theme') . '</p>';
    }
    return;
}

$site_block_opts = site_render_block_options($block, 'site_product_filter');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Field value with a default when the field has never been saved.
$site_field = function ($name, $default) {
    $value = get_field($name);
    return ($value === null || $value === '' || $value === false && !is_bool($default)) ? $default : $value;
};

$site_uid          = $site_block_opts['id'] ?? ('site_product_filter_' . uniqid());
$site_heading      = (string) $site_field('heading', '');
$site_placeholder  = (string) $site_field('search_placeholder', __('Search products…', 'block-startup-theme'));
$site_cat_style    = (string) $site_field('category_filter', 'checkbox');
$site_cat_style    = in_array($site_cat_style, ['checkbox', 'select', 'none'], true) ? $site_cat_style : 'checkbox';
$site_limit_cats   = array_filter(array_map('absint', (array) $site_field('limit_categories', [])));
$site_show_sale    = (bool) $site_field('show_sale_filter', true);
$site_show_stock   = (bool) $site_field('show_stock_filter', true);
$site_show_sort    = (bool) $site_field('show_sort', true);
$site_parallax_img = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on  = !empty($site_block_opts['parallax_enabled']);

$site_settings = [
    'layout'      => 'grid',
    'uid'         => $site_uid,
    'per_page'    => absint($site_field('per_page', 12)),
    'base'        => array_values($site_limit_cats),
    'sort'        => (string) $site_field('default_sort', ''),
    'show_image'  => (bool) $site_field('show_image', true),
    'show_price'  => (bool) $site_field('show_price', true),
    'show_rating' => (bool) $site_field('show_rating', false),
    'show_badge'  => (bool) $site_field('show_sale_badge', true),
    'show_cart'   => (bool) $site_field('show_add_to_cart', true),
];

// Default sort (for the select and for keeping the URL clean).
$site_default_args     = theme_product_filter_parse_args($site_settings);
$site_settings['sort'] = $site_default_args['sort'];

// First page, with any ?search= / ?category= / ?on_sale= / ?in_stock= / ?sort= state applied.
$site_args   = theme_product_filter_initial_args($site_settings);
$site_result = theme_product_filter_query($site_args);
$site_items  = theme_product_filter_render_items($site_result['ids'], $site_args);

$site_categories = $site_cat_style !== 'none' ? theme_product_filter_category_options($site_limit_cats) : [];
$site_sort_opts  = theme_product_filter_sort_options();

if ($site_settings['show_cart'] && wp_script_is('wc-add-to-cart', 'registered')) {
    wp_enqueue_script('wc-add-to-cart');
}

$site_data = $site_settings + [
    'default_sort' => $site_settings['sort'],
    'page'         => 1,
    'total'        => $site_result['total'],
    'has_more'     => $site_result['has_more'],
];

$site_section_classes = 'custom-block block-product-lists block-product-filter js-product-filter';
if ($site_parallax_on) {
    $site_section_classes .= ' bg-parallax';
}
?>
<section id="<?php echo esc_attr($site_uid); ?>" class="<?php echo esc_attr($site_section_classes); ?>" data-settings="<?php echo esc_attr(wp_json_encode($site_data)); ?>">

  <?php if ($site_parallax_on && !empty($site_parallax_img)) : ?>
    <?php site_add_block_parallax($site_parallax_img, $site_block_opts['parallax_position'] ?? 'center'); ?>
  <?php endif; ?>

  <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? ''); ?>">
    <div class="product-lists-wrapper">
      <div class="product-lists-container">

        <?php if ($site_heading !== '') : ?>
          <h2 class="section-title product-filter-title"><?php echo esc_html($site_heading); ?></h2>
        <?php endif; ?>

        <div class="product-lists-wrap">
          <div class="product-lists-header">
            <div class="header-product-search">
              <form class="product-search-form d-flex js-pf-form" role="search" action="" method="get">
                <label class="screen-reader-text" for="<?php echo esc_attr($site_uid); ?>-search"><?php esc_html_e('Search products', 'block-startup-theme'); ?></label>
                <input type="search" name="search" id="<?php echo esc_attr($site_uid); ?>-search" class="js-pf-search" value="<?php echo esc_attr($site_args['search']); ?>" placeholder="<?php echo esc_attr($site_placeholder); ?>" autocomplete="off">
                <button type="submit" aria-label="<?php esc_attr_e('Search', 'block-startup-theme'); ?>"></button>
              </form>
            </div>
            <?php if ($site_show_sort) : ?>
              <div class="filter-sort">
                <label class="screen-reader-text" for="<?php echo esc_attr($site_uid); ?>-sort"><?php esc_html_e('Sort products', 'block-startup-theme'); ?></label>
                <select id="<?php echo esc_attr($site_uid); ?>-sort" class="form-select js-pf-sort">
                  <?php foreach ($site_sort_opts as $site_value => $site_label) : ?>
                    <option value="<?php echo esc_attr($site_value); ?>" <?php selected($site_args['sort'], $site_value); ?>><?php echo esc_html($site_label); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($site_categories || $site_show_sale || $site_show_stock) : ?>
          <div class="product-adv-search">
            <div class="product-adv-search-main">
              <button type="button" class="select-box hide-desktop js-pf-mobile-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr($site_uid); ?>-filters">
                <span class="placeholder-text"><?php esc_html_e('Filter products', 'block-startup-theme'); ?></span>
              </button>

              <div class="filter-options-wrap hide-mbl" id="<?php echo esc_attr($site_uid); ?>-filters">
                <div>
                  <?php if ($site_categories && $site_cat_style === 'checkbox') : ?>
                    <div class="filter-category">
                      <div class="custom-select-wrapper">
                        <button type="button" class="select-box js-pf-toggle" aria-expanded="false" aria-controls="<?php echo esc_attr($site_uid); ?>-cats">
                          <span class="placeholder-text js-pf-cat-label"><?php esc_html_e('Filter by category', 'block-startup-theme'); ?></span>
                        </button>
                        <div class="checkbox-list" id="<?php echo esc_attr($site_uid); ?>-cats">
                          <fieldset class="checkbox-list-wrapper" data-lenis-prevent>
                            <legend class="screen-reader-text"><?php esc_html_e('Product categories', 'block-startup-theme'); ?></legend>
                            <?php foreach ($site_categories as $site_option) :
                              $site_terms = array_merge([$site_option['term']], $site_option['children']);
                              foreach ($site_terms as $site_i => $site_term) : ?>
                                <label class="checkbox-item<?php echo $site_i > 0 ? ' checkbox-item--child' : ''; ?>">
                                  <span><?php echo esc_html($site_term->name); ?></span>
                                  <input type="checkbox" class="js-pf-cat" value="<?php echo esc_attr($site_term->slug); ?>" data-label="<?php echo esc_attr($site_term->name); ?>" <?php checked(in_array($site_term->slug, $site_args['categories'], true)); ?>>
                                </label>
                              <?php endforeach;
                            endforeach; ?>
                          </fieldset>
                        </div>
                      </div>
                    </div>
                  <?php elseif ($site_categories && $site_cat_style === 'select') : ?>
                    <div class="filter-category">
                      <label class="screen-reader-text" for="<?php echo esc_attr($site_uid); ?>-cat"><?php esc_html_e('Filter by category', 'block-startup-theme'); ?></label>
                      <select id="<?php echo esc_attr($site_uid); ?>-cat" class="form-select js-pf-cat">
                        <option value=""><?php esc_html_e('All categories', 'block-startup-theme'); ?></option>
                        <?php foreach ($site_categories as $site_option) :
                          $site_terms = array_merge([$site_option['term']], $site_option['children']);
                          foreach ($site_terms as $site_i => $site_term) : ?>
                            <option value="<?php echo esc_attr($site_term->slug); ?>" data-label="<?php echo esc_attr($site_term->name); ?>" <?php selected(in_array($site_term->slug, $site_args['categories'], true)); ?>><?php echo esc_html(($site_i > 0 ? '— ' : '') . $site_term->name); ?></option>
                          <?php endforeach;
                        endforeach; ?>
                      </select>
                    </div>
                  <?php endif; ?>

                  <?php if ($site_show_sale) : ?>
                    <label class="filter-toggle">
                      <input type="checkbox" class="js-pf-sale" value="1" <?php checked($site_args['on_sale']); ?>>
                      <span><?php esc_html_e('On sale only', 'block-startup-theme'); ?></span>
                    </label>
                  <?php endif; ?>

                  <?php if ($site_show_stock) : ?>
                    <label class="filter-toggle">
                      <input type="checkbox" class="js-pf-stock" value="1" <?php checked($site_args['in_stock']); ?>>
                      <span><?php esc_html_e('In stock only', 'block-startup-theme'); ?></span>
                    </label>
                  <?php endif; ?>

                  <ul class="filter-options-mbl hide-desktop">
                    <li><button type="button" class="btn primary js-pf-mobile-close"><?php esc_html_e('Show results', 'block-startup-theme'); ?></button></li>
                    <li><button type="button" class="clear-all btn btn-secondary js-pf-clear"><?php esc_html_e('Clear all filters', 'block-startup-theme'); ?></button></li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="product-adv-search-btm">
              <ul class="d-flex js-pf-chips" aria-label="<?php esc_attr_e('Active filters', 'block-startup-theme'); ?>">
                <li class="clear-all-item" hidden>
                  <button type="button" class="js-pf-clear"><?php esc_html_e('Clear all filters', 'block-startup-theme'); ?></button>
                </li>
              </ul>
            </div>
          </div>
        <?php endif; ?>

        <p class="product-filter-status js-pf-status" role="status" aria-live="polite"></p>

        <ul class="product-filter-grid js-pf-results" aria-label="<?php esc_attr_e('Products', 'block-startup-theme'); ?>">
          <?php echo $site_items; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in theme_product_filter_render_item(). ?>
        </ul>

        <p class="no-results js-pf-empty" <?php echo $site_result['total'] > 0 ? 'hidden' : ''; ?>>
          <?php
          if (!empty($is_preview) && $site_result['total'] === 0) {
              esc_html_e('No products found. Publish some WooCommerce products to see them here.', 'block-startup-theme');
          } else {
              esc_html_e('No products found.', 'block-startup-theme');
          }
          ?>
        </p>

        <div class="product-filter-more">
          <button type="button" class="btn primary js-pf-more" <?php echo $site_result['has_more'] ? '' : 'hidden'; ?>><?php esc_html_e('Load more', 'block-startup-theme'); ?></button>
        </div>

      </div>
    </div>
  </div>
</section>
