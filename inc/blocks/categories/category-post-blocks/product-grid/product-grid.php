<?php
/*
Block Name: Product Grid
Block Keywords: three column, product , grid
*/


// Get block options (includes id, class, style, opts, parallax info)
$site_block_opts = site_render_block_options($block, 'site_product_grid');

// Apply custom styles if available
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Local variables
$site_heading        = get_field('heading') ?? '';
$site_grid           = get_field('wrap_product_grid');
$site_parallax_image = $site_block_opts['parallax_image'] ?? '';
$site_parallax_on    = !empty($site_block_opts['parallax_enabled']);

// Section classes
$site_section_classes = 'custom-block block-product-grid';
if ($site_parallax_on) {
    $site_section_classes .= ' bg-parallax';
}
?>

<section id="<?= esc_attr($site_block_opts['id'] ?? ''); ?>" 
         class="<?= esc_attr($site_section_classes); ?>">

    <?php if ($site_parallax_on && !empty($site_parallax_image)): ?>
        <?php site_add_block_parallax($site_parallax_image); ?>
    <?php endif; ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-column">

        <?php if (!empty($site_heading)): ?>
            <div class="text-wrapper d-flex align-left d-mb-50">
                <h2 class="section-title"><?= esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if (!empty($site_grid)): ?>
            <div class="product-grid m-masonry-grid d-flex flex-direction-column d-gap-30">

                <?php foreach ($site_grid as $site_row): ?>
                    <div class="card-row card-grid d-flex flex-direction-row flex-wrap">
                        <?php
                        $site_cards = [
                            [
                                'type'    => $site_row['select_type_card_one'] ?? '',
                                'size'    => $site_row['size_card_one'] ?? 'medium',
                                'image'   => $site_row['select_image_card_one'] ?? '',
                                'product' => $site_row['select_product_card_one'] ?? '',
                                'meta'    => $site_row['select_meta_card_one'] ?? [],
                            ],
                            [
                                'type'    => $site_row['select_type_card_two'] ?? '',
                                'size'    => $site_row['size_card_two'] ?? 'medium',
                                'image'   => $site_row['select_image_card_two'] ?? '',
                                'product' => $site_row['select_product_card_two'] ?? '',
                                'meta'    => $site_row['select_meta_card_two'] ?? [],
                            ],
                            [
                                'type'    => $site_row['select_type_card_three'] ?? '',
                                'size'    => $site_row['size_card_three'] ?? 'medium',
                                'image'   => $site_row['select_image_card_three'] ?? '',
                                'product' => $site_row['select_product_card_three'] ?? '',
                                'meta'    => $site_row['select_meta_card_three'] ?? [],
                            ],
                        ];

                        foreach ($site_cards as $site_card):
                            if (empty($site_card['type'])) continue;

                            $site_type_class = match ($site_card['type']) {
                                'primary'   => 'primary-bg',
                                'secondary' => 'light-bg',
                                'image'     => 'image-card',
                                default     => '',
                            };

                            $site_size_class = 'card-' . sanitize_html_class($site_card['size'] ?: 'medium');

                            // Resolve product object
                            $site_product = null;
                            if (!empty($site_card['product'])) {
                                $site_product = is_object($site_card['product'])
                                    ? $site_card['product']
                                    : get_post(intval($site_card['product']));
                            }
                        ?>
                            <div class="card-item <?= esc_attr("$site_type_class d-flex flex-direction-column align-left $site_size_class"); ?>">

                                <?php if ($site_card['type'] === 'image' && !empty($site_card['image'])): ?>
                                    <figure>
                                        <img decoding="async"
                                             class="image-cover"
                                             src="<?= esc_url($site_card['image']); ?>"
                                             alt="<?= esc_attr(get_the_title($site_product->ID ?? '') ?: basename($site_card['image'])); ?>">
                                    </figure>

                                <?php elseif (in_array($site_card['type'], ['primary', 'secondary'], true) && $site_product): ?>

                                    <?php
                                    // Category label
                                    if (!empty($site_card['meta']) && in_array('category', (array)$site_card['meta'], true)) {
                                        $site_terms = get_the_terms($site_product->ID, 'product-category');
                                        if ($site_terms && !is_wp_error($site_terms)) {
                                            echo '<p class="pill">' . esc_html($site_terms[0]->name) . '</p>';
                                        }
                                    }
                                    ?>

                                    <h4 class="title-text"><?= esc_html(get_the_title($site_product->ID)); ?></h4>

                                    <?php
                                    $site_excerpt = get_field('excerpt', $site_product->ID);
                                    if (!empty($site_excerpt)): ?>
                                        <p class="text-content"><?= esc_html($site_excerpt); ?></p>
                                    <?php endif; ?>

                                    <?php if (!empty($site_card['meta']) && in_array('read_more', (array)$site_card['meta'], true)): ?>
                                        <a href="<?= esc_url(get_permalink($site_product->ID)); ?>"
                                           class="link-element d-inline-block"
                                           aria-label="<?= esc_attr('Read more about ' . get_the_title($site_product->ID)); ?>">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path d="M9.88288 5.24136L5.24261 9.88285C5.10876 10.0391 4.88567 10.0391 4.75181 9.88285C4.68489 9.8159 4.64027 9.72664 4.64027 9.63738C4.64027 9.54812 4.68489 9.45887 4.75181 9.39192L8.76743 5.35293H0.356944C0.156163 5.35293 0 5.19673 0 4.9959C0 4.79506 0.156163 4.63886 0.356944 4.63886H8.76743L4.75181 0.599872C4.59565 0.465983 4.59565 0.242834 4.75181 0.108945C4.90798 -0.0249437 5.10876 -0.0472586 5.24261 0.108945L9.88288 4.75043C10.039 4.88432 10.039 5.10747 9.88288 5.24136Z" fill="white"></path>
                                            </svg>
                                        </a>
                                    <?php endif; ?>

                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div> <!-- .card-row -->
                <?php endforeach; ?>
            </div> <!-- .product-grid -->
        <?php endif; ?>
    </div>
</section>


