<?php
function site_enqueue_product_filter_lists_ajax()
{
  wp_enqueue_script(
    'site-product-filter-ajax',
    get_template_directory_uri() . '/inc/blocks/product-filter/product-filter-ajax.js',
    ['jquery'],
    '1.0',
    true
  );


  $current_category_slug = '';
  // Check if we are on a product-category archive page
  if (is_tax('product-category')) {
    $current_term = get_queried_object();
    if ($current_term && !is_wp_error($current_term)) {
      $current_category_slug = $current_term->slug;
    }
  }

  wp_localize_script('site-product-filter-ajax', 'site_ajax_obj', [
    'ajax_url' => admin_url('admin-ajax.php'),
    'current_cat_slug' => $current_category_slug // <-- NEW VARIABLE
  ]);

  wp_localize_script('site-product-filter-ajax', 'site_ajax', [
    'ajax_url' => admin_url('admin-ajax.php')
  ]);
}
add_action('wp_enqueue_scripts', 'site_enqueue_product_filter_lists_ajax');


// AJAX handler for product live search
add_action('wp_ajax_site_product_search', 'site_product_search');
add_action('wp_ajax_nopriv_site_product_search', 'site_product_search');
?>
<section id="site_product_lists" class="custom-block block-product-lists d-flex">
  <div class="content-wrap wrap">

    <div class="product-lists-wrapper">
      <div class="product-lists-container">

        <div class="product-lists-wrap">
          <div class="product-lists-header">
            <div class="header-product-search">
              <form id="productSearchForm" class="product-search-form d-flex" action="" method="POST">
                <input type="text" name="search" id="productSearchInput" placeholder="Search by keyword...">
                <button type="submit"></button>
              </form>
            </div>
            <div class="product-order">
              <?php foreach (range('A', 'Z') as $site_letter): ?>
                <a href="#product-<?php echo strtolower($site_letter); ?>" class="product-label"><?php echo $site_letter; ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="product-adv-search">
          <div class="product-adv-search-main">
            <div class="select-box hide-desktop" id="">
              <span class="placeholder-text">Filter products</span>
            </div>
            <div class="filter-options-wrap hide-mbl">
              <div>
              <div class="filter-category">
                <div class="custom-select-wrapper">
                  <div class="select-box" id="categorySelectBox">
                    <span class="placeholder-text">Filter by category</span>
                  </div>
                  <div class="checkbox-list" id="checkboxList">
                    <div class="checkbox-list-wrapper" data-lenis-prevent>
                      <?php
                      // --- CHANGED: Query Terms instead of Posts ---
                      $site_categories = get_terms([
                        'taxonomy'   => 'product-category',
                        'hide_empty' => false, // Only show categories with assigned products
                        'orderby'    => 'name',
                        'order'      => 'ASC',
                      ]);

                      if (!empty($site_categories) && !is_wp_error($site_categories)):
                        foreach ($site_categories as $site_cat):
                          $site_slug = $site_cat->slug;
                      ?>
                          <label class="checkbox-item">
                            <?php echo esc_html($site_cat->name); ?>
                            <input
                              type="checkbox"
                              id="cat-<?php echo $site_cat->term_id; ?>"
                              value="<?php echo esc_attr($site_slug); ?>"
                              data-slug="<?php echo esc_attr($site_slug); ?>">
                          </label>
                      <?php
                        endforeach;
                      endif;
                      ?>
                    </div>
                  </div>
                </div>
              </div>

              <div class="custom-select-wrapper">
                <div class="select-box" id="regionSelectBox">
                  <span class="placeholder-text">Filter by region</span>
                </div>
                <div class="checkbox-list" id="regionCheckboxList">
                  <div class="region-list-wrapper">
                  <div class="checkbox-list-wrapper" data-lenis-prevent>
  <?php
  $site_regions = [];

  $site_products_query = new WP_Query([
    'post_type'      => 'products',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
  ]);

  if ($site_products_query->have_posts()):
    while ($site_products_query->have_posts()):
      $site_products_query->the_post();

      $site_region = get_field('region', get_the_ID());

      if ($site_region && !in_array($site_region, $site_regions, true)) {
        $site_regions[] = $site_region;
      }
    endwhile;
    wp_reset_postdata();
  endif;

  if (!empty($site_regions)) {
    natcasesort($site_regions);
  }

  if (!empty($site_regions)):
    foreach ($site_regions as $site_region):
      $safe_region_id = 'reg-' . sanitize_title($site_region);
  ?>
      <label class="checkbox-item">
        <?php echo esc_html($site_region); ?>
        <input type="checkbox" id="<?php echo esc_attr($safe_region_id); ?>" value="<?php echo esc_attr($site_region); ?>">
      </label>
  <?php
    endforeach;
  endif;
  ?>
</div>
                  </div>
                </div>
              </div>
              <ul class="filter-options-mbl hide-desktop">
              <li class="btn primary">Apply Filter</li>
              <li class="clear-all btn btn-secondary" id="clear-all">Clear all filters</li>
            </ul>
            </div>
            </div>

          
            <div class="filter-material">
              <input type="checkbox" id="material-check" value="upcycled"> Upcycled Material
            </div>

          </div>

          <div class="product-adv-search-btm">
            <ul class="d-flex" id="active-filters-list">
              <li class="clear-all-item" style="display:none;">
                <a href="#" id="clear-all-filters">Clear all filters</a>
              </li>
            </ul>
          </div>
        </div>

        <div id="site-product-results">
          <?php
          $site_products_query = new WP_Query([
            'post_type'      => 'products',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
          ]);
          $site_products_by_letter = [];
          if ($site_products_query->have_posts()):
            while ($site_products_query->have_posts()):
              $site_products_query->the_post();
              $site_first_letter = strtoupper(mb_substr(get_the_title(), 0, 1));
              if (!isset($site_products_by_letter[$site_first_letter])) {
                $site_products_by_letter[$site_first_letter] = [];
              }
              $site_products_by_letter[$site_first_letter][] = [
                'title' => get_the_title(),
                'link' => get_the_permalink(),
              ];
            endwhile;
            wp_reset_postdata();
          endif;

          foreach (range('A', 'Z') as $site_letter):
            $has_items = !empty($site_products_by_letter[$site_letter]);

            // Determine the class based on item count
            $empty_class = $has_items ? '' : 'empty-list-item';
          ?>
            <div class="product-lists-card card-block light-bg <?php echo esc_attr($empty_class); ?>" id="product-<?php echo strtolower($site_letter); ?>">
              <div class="product-lists-card-header">
                <h3><?php echo $site_letter; ?></h3>
              </div>
              <div class="product-lists-card-body">
                <div class="product-lists-card-item">
                  <ul>
                    <?php if (!empty($site_products_by_letter[$site_letter])):
                      foreach ($site_products_by_letter[$site_letter] as $site_item): ?>
                        <li><a href="<?php echo esc_url($site_item['link']); ?>"><?php echo esc_html($site_item['title']); ?></a></li>
                    <?php endforeach;
                    endif; ?>
                  </ul>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      </div>
    </div>

  </div>
</section>