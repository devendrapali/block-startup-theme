<?php
/**
 * Block Name: Product Item List
 * Block Keywords: product, item, list, site
 */

// Parallax class
$parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

if (!function_exists('site_ensure_array')) {
    function site_ensure_array($value) {
        if (is_array($value)) {
            return $value;
        }
        return ($value !== false && $value !== null) ? [$value] : [];
    }
}

$site_block_opts = site_render_block_options($block, 'site_product_item_list');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if ( ! function_exists('get_field') || ! function_exists('acf_get_field') ) {
    echo '<p>Error: ACF is not available.</p>';
    return;
}

// 1. Setup variables and map
$site_selected_category = get_field('select_attribute_category');
$site_selected_values   = null;
$site_category_labels   = [];
$site_category_title    = '';

$site_category_map = [
    'documents'         => ['block_field' => 'product_documents', 'cpt_meta_key' => 'product_documents', 'label_field_key' => 'field_69310b2d2befd'],
    'functions'         => ['block_field' => 'product_functions', 'cpt_meta_key' => 'product_functions', 'label_field_key' => 'field_69310b622befe'],
    'flavor_cats'       => ['block_field' => 'product_flavor_categories', 'cpt_meta_key' => 'product_flavor_cats', 'label_field_key' => 'field_69310b8b54b20'],
    'fragrance_cats'    => ['block_field' => 'product_fragrance_categories', 'cpt_meta_key' => 'product_fragrance_cats', 'label_field_key' => 'field_69310bb254b21'],
    'availability_cats' => ['block_field' => 'product_availability_categories', 'cpt_meta_key' => 'product_availability_cats', 'label_field_key' => 'field_69310bda54b22'],
    'sorting_cats'      => ['block_field' => 'product_sorting_categories', 'cpt_meta_key' => 'product_sorting_cats', 'label_field_key' => 'field_69310bfc54b23'],
    'harvet_months'     => ['block_field' => 'product_harvest_months', 'cpt_meta_key' => 'product_harvet_months', 'label_field_key' => 'field_69310c4354b24'],
];

$site_cpt_meta_key = '';
$site_grouped_products = []; 
$matching_product_ids = []; 

if (isset($site_category_map[$site_selected_category])) {
    $site_field_data       = $site_category_map[$site_selected_category];
    $site_selected_values  = site_ensure_array(get_field($site_field_data['block_field'])); 
    $site_cpt_meta_key     = $site_field_data['cpt_meta_key'];

    $site_field_object     = acf_get_field($site_field_data['label_field_key']);
    $site_category_labels  = !empty($site_field_object['choices']) ? $site_field_object['choices'] : [];

    $site_main_cat_field   = acf_get_field('field_69310ac515e6e');
    $site_category_title   = isset($site_main_cat_field['choices'][$site_selected_category]) 
                              ? $site_main_cat_field['choices'][$site_selected_category]
                              : 'Selected Attributes';
}

if (!empty($site_selected_values) && !empty($site_cpt_meta_key)) {
    
    // Check "Show All" toggle and get manual selections for this specific block
    $site_show_all = get_field('show_all_products');
    $site_manual_selection = site_ensure_array(get_field('product_list_select'));

    // Initialize meta query structure
    $site_meta_query = ['relation' => 'OR'];
    foreach ($site_selected_values as $site_value) {
        $site_meta_query[] = [
            'key'     => $site_cpt_meta_key,
            'value'   => '"' . esc_sql($site_value) . '"', 
            'compare' => 'LIKE',
        ];
        $site_meta_query[] = [
            'key'     => $site_cpt_meta_key,
            'value'   => esc_sql($site_value), 
            'compare' => 'LIKE',
        ];
    }
    
    $site_query_args = [
        'post_type'      => 'products',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'meta_query'     => $site_meta_query,
        'orderby'        => 'title', 
        'order'          => 'ASC',
        'distinct'       => true, 
    ];

    // Special Condition: If Show All is OFF, only query the selected IDs
    if (!$site_show_all && !empty($site_manual_selection)) {
        $site_query_args['post__in'] = $site_manual_selection;
    }

    $site_products_query = new WP_Query($site_query_args);

    if ($site_products_query->have_posts()) {
         $matching_product_ids = wp_list_pluck($site_products_query->posts, 'ID');
         
        while ($site_products_query->have_posts()) {
            $site_products_query->the_post();
            $post_id = get_the_ID();
            $site_product_attributes_raw_meta = get_post_meta($post_id, $site_cpt_meta_key, true);

            if (is_string($site_product_attributes_raw_meta)) {
                 $site_product_attributes = @unserialize($site_product_attributes_raw_meta) ?: [$site_product_attributes_raw_meta];
            } else {
                 $site_product_attributes = site_ensure_array($site_product_attributes_raw_meta);
            }

            $site_product_slugs = [];
            foreach ($site_product_attributes as $attr) {
                if (isset($site_category_labels[$attr])) {
                    $site_product_slugs[] = $attr;
                }
            }

            if ( ! empty($site_product_slugs) ) {
                $site_matching_groups = array_intersect($site_selected_values, $site_product_slugs);
                foreach ($site_matching_groups as $site_group_key) {
                    $site_group_title = isset($site_category_labels[$site_group_key]) 
                                            ? $site_category_labels[$site_group_key] 
                                            : ucfirst($site_group_key);
                    
                    if (!isset($site_grouped_products[$site_group_key])) {
                         $site_grouped_products[$site_group_key] = ['title' => $site_group_title, 'products' => []];
                    }
                    
                    $is_duplicate = false;
                    foreach ($site_grouped_products[$site_group_key]['products'] as $product) {
                        if ($product['id'] === $post_id) {
                            $is_duplicate = true;
                            break;
                        }
                    }

                    if (!$is_duplicate) {
                        $site_grouped_products[$site_group_key]['products'][] = [
                            'id'    => $post_id, 
                            'link'  => get_permalink(),
                            'title' => get_the_title(),
                        ];
                    }
                }
            }
        }
        wp_reset_postdata(); 
    }
}
?>

<?php if (!empty($site_cpt_meta_key)): ?>
    <div style="display: none; background: #fff3cd; border: 1px solid #ffeeba; padding: 10px; margin-bottom: 20px;">
        <h4 style="margin: 0 0 5px 0; color: #856404;"> Debugging: Retrieved Product IDs for **`<?= esc_html($site_cpt_meta_key); ?>`**</h4>
        <p style="margin: 0;">**Mode:** <?= $site_show_all ? 'Show All' : 'Manual Selection'; ?></p>
        <p style="margin: 0;">**Matching IDs Found:** `<?= !empty($matching_product_ids) ? esc_html(implode(', ', $matching_product_ids)) : 'None'; ?>`</p>
    </div>
<?php endif; ?>

<section id="<?= esc_attr($site_block_opts['id']); ?>" class="custom-block block-product-item-list bg-<?= esc_attr($site_block_opts['opts']['background']); ?> <?= esc_attr($parallax_class); ?>">
    <?php if (!empty($site_block_opts['parallax_enabled'])): ?>
        <?php site_add_block_parallax($site_block_opts['parallax_image']); ?>
    <?php endif; ?>
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?> d-flex flex-direction-column">
        <?php 
        if (!empty($site_grouped_products)): 
            uasort($site_grouped_products, function($a, $b) {
                return strcmp($a['title'], $b['title']);
            });

            foreach ($site_grouped_products as $site_group_key => $site_group): 
                $site_group_title = $site_group['title'];
                $site_products    = $site_group['products'];
                
                if (!empty($site_products)):
                    usort($site_products, function($a, $b) {
                        return strcmp($a['title'], $b['title']);
                    });
        ?>
            <div class="product-lists-card card-block light-bg" id="product-<?= esc_attr($site_group_key); ?>">
                <div class="product-lists-card-header">
                    <h4><?= esc_html($site_group_title); ?></h4>
                </div>
                <div class="product-lists-card-item">
                    <ul>
                        <?php foreach ($site_products as $site_product): ?>
                            <li>
                                <a href="<?= esc_url($site_product['link']); ?>">
                                    <?= esc_html($site_product['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php 
                endif;
            endforeach; 
        else: 
        ?>
            <p>No products found matching the selected attributes.</p>
        <?php 
        endif; 
        ?>
    </div>
</section>