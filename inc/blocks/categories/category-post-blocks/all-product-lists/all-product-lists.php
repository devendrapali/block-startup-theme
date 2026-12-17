<?php
/**
 * Block Name: Product List – All (WooCommerce)
 * Description: Searchable A–Z list of all WooCommerce products with category, sale and stock filters.
 * Block Keywords: product, list, filter, search, a-z, woocommerce, shop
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
        echo '<p class="block-notice">' . esc_html__('Product List – All needs WooCommerce (and inc/woocommerce-ajax.php) to be active.', 'block-startup-theme') . '</p>';
    }
    return;
}

$site_block_opts = site_render_block_options($block, 'site_all_product_lists');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Field value with a default when the field has never been saved.
$site_field = function ($name, $default) {
    $value = get_field($name);
    return ($value === null || $value === '' || $value === false && !is_bool($default)) ? $default : $value;
};

$site_uid          = $site_block_opts['id'] ?? ('site_all_product_lists_' . uniqid());
$site_heading      = (string) $site_field('heading', '');
$site_placeholder  = (string) $site_field('search_placeholder', __('Search products…', 'block-startup-theme'));
$site_cat_style    = (string) $site_field('category_filter', 'checkbox');
$site_cat_style    = in_array($site_cat_style, ['checkbox', 'select', 'none'], true) ? $site_cat_style : 'checkbox';
$site_limit_cats   = array_filter(array_map('absint', (array) $site_field('limit_categories', [])));
$site_show_sale    = (bool) $site_field('show_sale_filter', true);
$site_show_stock   = (bool) $site_field('show_stock_filter', true);
$site_parallax_img = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on  = !empty($site_block_opts['parallax_enabled']);

$site_settings = [
    'layout'     => 'az',
    'uid'        => $site_uid,
    'per_page'   => absint($site_field('per_page', 200)),
    'base'       => array_values($site_limit_cats),
    'show_image' => false,
    'show_price' => (bool) $site_field('show_price', false),
    'show_badge' => (bool) $site_field('show_sale_badge', false),
    'show_cart'  => (bool) $site_field('show_add_to_cart', false),
];

// First page, with any ?search= / ?category= / ?on_sale= / ?in_stock= state applied.
$site_args    = theme_product_filter_initial_args($site_settings);
$site_result  = theme_product_filter_query($site_args);
$site_items   = theme_product_filter_render_items($site_result['ids'], $site_args);
$site_letters = $site_result['has_more'] ? theme_product_filter_letters($site_args) : null;
if ($site_letters === null) {
    $site_letters = [];
    foreach ($site_result['ids'] as $site_id) {
        $site_letters[] = theme_product_filter_letter(get_the_title($site_id));
    }
    $site_letters = array_unique($site_letters);
}

$site_categories = $site_cat_style !== 'none' ? theme_product_filter_category_options($site_limit_cats) : [];

if ($site_settings['show_cart'] && wp_script_is('wc-add-to-cart', 'registered')) {
    wp_enqueue_script('wc-add-to-cart');
}

$site_data = $site_settings + [
    'page'     => 1,
    'total'    => $site_result['total'],
    'has_more' => $site_result['has_more'],
];

$site_nav_letters = range('A', 'Z');
$site_nav_letters[] = '#';

$site_section_classes = 'custom-block block-product-lists block-all-product-lists js-product-filter';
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
            <nav class="product-order js-pf-letters" aria-label="<?php esc_attr_e('Browse products by letter', 'block-startup-theme'); ?>">
              <?php foreach ($site_nav_letters as $site_letter) :
                $site_slug   = $site_letter === '#' ? 'other' : strtolower($site_letter);
                $site_has    = in_array($site_letter, $site_letters, true);
                if ($site_letter === '#' && !$site_has) {
                    // "#" (numbers / other characters) only shows when such products exist.
                    $site_extra = ' hidden';
                } else {
                    $site_extra = '';
                }
                ?>
                <a href="#<?php echo esc_attr($site_uid . '-letter-' . $site_slug); ?>"
                   class="product-label<?php echo $site_has ? '' : ' item-no-content'; ?>"
                   data-letter="<?php echo esc_attr($site_letter); ?>"
                   <?php echo $site_has ? '' : 'aria-disabled="true" tabindex="-1"'; ?><?php echo $site_extra; ?>><?php echo esc_html($site_letter); ?></a>
              <?php endforeach; ?>
            </nav>
          </div>
        </div>

        <?php if ($site_categories || $site_show_sale || $site_show_stock) : ?>
          <div class="product-adv-search">
            <div class="product-adv-search-main">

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

        <div class="product-lists-results js-pf-results">
          <?php echo $site_items; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in theme_product_filter_render_items(). ?>
        </div>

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
