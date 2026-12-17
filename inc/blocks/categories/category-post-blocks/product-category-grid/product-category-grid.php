<?php
/*
Block Name: Product Category Grid
Block Keywords: three column, product , grid
*/

// Get block options (includes id, class, style, opts, parallax info)
$site_block_opts = site_render_block_options($block, 'site_product_category_grid');

// Apply custom styles if available
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Local variables
$site_heading        = get_field('heading') ?? '';
$site_parallax_image = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on    = !empty($site_block_opts['parallax_enabled']);

// Section classes
$site_section_classes = 'custom-block block-product-grid';
if ($site_parallax_on) {
    $site_section_classes .= ' bg-parallax';
}

// --- UPDATED LOGIC: Determine Content Source ---
$site_grid_rows = get_field('wrap_product_grid'); // Existing ACF manual selection

// Check if we are on a Product Category Archive page
$site_dynamic_cards = [];
$is_taxonomy_archive = is_tax('product-category');

if ($is_taxonomy_archive) {
    // 1. Get the current parent term
    $site_current_term = get_queried_object();
    
    if ($site_current_term && !is_wp_error($site_current_term)) {
        // 2. Query for child terms of the current term
        $site_child_terms = get_terms([
            'taxonomy'   => 'product-category',
            'parent'     => $site_current_term->term_id,
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ]);

        if (!empty($site_child_terms)) {
            // 3. Transform child terms into the structure expected by the card loop
            $site_cards_in_row = [];
            foreach ($site_child_terms as $site_term) {
                // Determine card appearance settings (can be customized via ACF on the block if needed)
                $site_cards_in_row[] = [
                    'type'      => 'secondary', // Default type for dynamic terms
                    'size'      => 'medium',    // Default size
                    'image'     => '',          // Dynamic terms don't typically have an image field here
                    'category'  => $site_term->term_id, // Term ID is the key for the loop
                    'meta'      => ['excerpt', 'read_more'], // Default meta to display
                    'link'      => get_term_link($site_term), // Use term link
                ];
                
                // Group cards into rows of 3 to match the existing grid structure
                if (count($site_cards_in_row) === 3) {
                    $site_dynamic_cards[] = $site_cards_in_row;
                    $site_cards_in_row = [];
                }
            }
            // Add any remaining cards that didn't fill a row of 3
            if (!empty($site_cards_in_row)) {
                $site_dynamic_cards[] = $site_cards_in_row;
            }

            // Replace the ACF manual grid with the dynamic grid
            $site_grid_rows = $site_dynamic_cards;
            
            // Optionally update the heading for the archive page
            if (empty($site_heading)) {
                $site_heading = 'Explore ' . esc_html($site_current_term->name) . ' Subcategories';
            }
        }
    }
}
// --- END UPDATED LOGIC ---
?>

<section id="<?= esc_attr($site_block_opts['id'] ?? ''); ?>" 
         class="<?= esc_attr($site_section_classes); ?>">

    <?php if ($site_parallax_on && !empty($site_parallax_image)): ?>
        <?php site_add_block_parallax($site_parallax_image); ?>
    <?php endif; ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-column">

        <?php if (!empty($site_heading)): ?>
            <div class="text-wrapper d-flex align-left">
                <h2 class="section-title"><?= esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if (!empty($site_grid_rows)): // Use the potentially updated variable ?>
            <div class="product-grid m-masonry-grid d-flex flex-direction-column d-gap-30">

                <?php foreach ($site_grid_rows as $site_row): ?>
                    <div class="card-row card-grid d-flex flex-direction-row flex-wrap">
                        <?php
                        // Initialize cards array for the row
                        $site_cards = [];
                        
                        // --- Logic for Manual ACF Grid ---
                        // Check if this is the original ACF data structure
                        if (isset($site_row['select_type_card_one'])) {
                            // This is the original ACF manual row data structure
                            $site_cards = [
                                [
                                    'type'      => $site_row['select_type_card_one'] ?? '',
                                    'size'      => $site_row['size_card_one'] ?? 'medium',
                                    'image'     => $site_row['select_image_card_one'] ?? '',
                                    'category'  => $site_row['select_product_category_card_one'] ?? '',
                                    'meta'      => $site_row['select_meta_card_one'] ?? [],
                                    'link'      => $site_row['category_link_one'] ?? '',
                                ],
                                [
                                    'type'      => $site_row['select_type_card_two'] ?? '',
                                    'size'      => $site_row['size_card_two'] ?? 'medium',
                                    'image'     => $site_row['select_image_card_two'] ?? '',
                                    'category'  => $site_row['select_product_category_card_two'] ?? '',
                                    'meta'      => $site_row['select_meta_card_two'] ?? [],
                                    'link'      => $site_row['category_link_two'] ?? '',
                                ],
                                [
                                    'type'      => $site_row['select_type_card_three'] ?? '',
                                    'size'      => $site_row['size_card_three'] ?? 'medium',
                                    'image'     => $site_row['select_image_card_three'] ?? '',
                                    'category'  => $site_row['select_product_category_card_three'] ?? '',
                                    'meta'      => $site_row['select_meta_card_three'] ?? [],
                                    'link'      => $site_row['category_link_three'] ?? '',
                                ],
                            ];
                        } else {
                            // This is the dynamic array structure (1, 2, or 3 cards)
                            $site_cards = $site_row;
                        }
                        
                        // --- Card Rendering Loop (Handles both dynamic and ACF cards) ---
                        foreach ($site_cards as $site_card):
                            
                            // Check for empty card data (for dynamic and ACF)
                            if (empty($site_card) || empty($site_card['type'])) continue;

                            $site_type_class = match ($site_card['type']) {
                                'primary'   => 'primary-bg',
                                'secondary' => 'light-bg',
                                'image'     => 'image-card',
                                default     => '',
                            };

                            $site_size_class = 'card-' . sanitize_html_class($site_card['size'] ?: 'medium');

                            // Resolve category object
                            $site_term = null;
                            if (!empty($site_card['category'])) {
                                // Category can be Term ID (ACF) or Term object (Dynamic, but we only store ID now)
                                // We check if it's an array (which ACF link field is), but term ID is the target
                                $site_term_id = is_array($site_card['category']) ? null : $site_card['category'];
                                $site_term = get_term(intval($site_term_id), 'product-category');
                            }
                            
                            // Check if the card is an image card without a term (valid for ACF image cards)
                            if (empty($site_term) && $site_card['type'] !== 'image') continue;


                            // Get ACF fields from taxonomy if available
                            $site_excerpt = $site_term ? get_field('excerpt', 'product-category_' . $site_term->term_id) : '';
                            $site_icon    = $site_term ? get_field('icon', 'product-category_' . $site_term->term_id) : '';
                        ?>
                            <div class="card-item <?= esc_attr("$site_type_class d-flex flex-direction-column align-left $site_size_class"); ?>">

                                <?php if ($site_card['type'] === 'image' && !empty($site_card['image'])): 
                                    // Image card logic (relies on 'image' key, often used manually)
                                    $image_alt = $site_term->name ?? basename($site_card['image']);
                                ?>
                                    <figure>
                                        <img decoding="async"
                                             class="image-cover"
                                             src="<?= esc_url($site_card['image']); ?>"
                                             alt="<?= esc_attr($image_alt); ?>">
                                    </figure>

                                <?php elseif (in_array($site_card['type'], ['primary', 'secondary'], true) && $site_term): ?>
                                    
                                <?php
                                    // Parent Category Label (Meta option)
                                    if (!empty($site_card['meta']) && in_array('parent_category', (array)$site_card['meta'], true)) {
                               
                                            // *** OLD: echo '<p class="pill">' . esc_html($site_parent->slug) . '</p>';
                                            
                                            // --- NEW: Display the formatted name of the current term ---
                                            // 1. Get the current term's slug
                                            $current_slug_raw = $site_term->slug;

                                            // 2. Convert slug (hyphens) to title format (spaces and capitalization)
                                            $formatted_slug_name = ucwords(str_replace('-', ' ', $current_slug_raw));
                                            
                                            echo '<p class="pill">' . esc_html($formatted_slug_name) . '</p>';
                                        
                                    }
                                    ?>

                                    <h4 class="title-text">
                                        <?= esc_html($site_term->name); ?>
                                    </h4>

                                    <?php if (!empty($site_icon)): ?>
                                        <figure class="category-icon">
                                            <img src="<?= esc_url($site_icon['url']); ?>" 
                                                 alt="<?= esc_attr($site_term->name); ?>" 
                                                 width="40" height="40" />
                                        </figure>
                                    <?php endif; ?>

                                    <?php
                                    // Excerpt (Meta option)
                                    if (!empty($site_card['meta']) && in_array('excerpt', (array)$site_card['meta'], true) && !empty($site_excerpt)): ?>
                                        <p class="text-content"><?= esc_html($site_excerpt); ?></p>
                                    <?php endif; ?>

                                    <?php 
                                    // Read More Button (Meta option)
                                    if (!empty($site_card['meta']) && in_array('read_more', (array)$site_card['meta'], true)): 
                                        
                                        $site_target_url = '';
                                        $site_target_attr = '_self';

                                        // A. Check for custom Link field first (ACF format: array with url/target)
                                        if ( !empty($site_card['link']) && is_array($site_card['link']) && !empty($site_card['link']['url']) ) {
                                            $site_target_url  = $site_card['link']['url'];
                                            $site_target_attr = !empty($site_card['link']['target']) ? $site_card['link']['target'] : '_self';
                                        } 
                                        // B. Dynamic card link (stored directly as URL in 'link')
                                        elseif ( !empty($site_card['link']) && is_string($site_card['link']) ) {
                                            $site_target_url = $site_card['link'];
                                        }
                                        // C. Fallback to Term Link (for manually selected terms without custom link)
                                        elseif ( $site_term ) {
                                            $site_target_url = get_term_link($site_term);
                                        }

                                        // Only render button if we have a URL
                                        if ( !empty($site_target_url) && !is_wp_error($site_target_url) ):
                                    ?>
                                        <a href="<?= esc_url($site_target_url); ?>"
                                           target="<?= esc_attr($site_target_attr); ?>"
                                           class="link-element d-inline-block"
                                           aria-label="<?= esc_attr('Read more about ' . $site_term->name); ?>">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path d="M9.88288 5.24136L5.24261 9.88285C5.10876 10.0391 4.88567 10.0391 4.75181 9.88285C4.68489 9.8159 4.64027 9.72664 4.64027 9.63738C4.64027 9.54812 4.68489 9.45887 4.75181 9.39192L8.76743 5.35293H0.356944C0.156163 5.35293 0 5.19673 0 4.9959C0 4.79506 0.156163 4.63886 0.356944 4.63886H8.76743L4.75181 0.599872C4.59565 0.465983 4.59565 0.242834 4.75181 0.108945C4.90798 -0.0249437 5.10876 -0.0472586 5.24261 0.108945L9.88288 4.75043C10.039 4.88432 10.039 5.10747 9.88288 5.24136Z" fill="white"></path>
                                            </svg>
                                        </a>
                                    <?php endif; endif; ?>

                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div> <?php endforeach; ?>
            </div> <?php endif; ?>
    </div>
</section>