<?php
/**
 * Market History
 * Block Keywords: product, history, market, site
 */


$site_currentID = get_the_ID();

// Get relation_id (ACF or Meta)
$relation_id = '';
if (function_exists('get_field')) {
    $relation_id = get_field('relation_id', $site_currentID);
}
if (empty($relation_id)) {
    $relation_id = get_post_meta($site_currentID, 'relation_id', true);
}

// If no relation_id, stop immediately.
if (empty($relation_id)) {
    return;
}

// Run the Query
$site_postargs = [
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'category_name'  => 'product-updates',
    'meta_query'     => [
        [
            'key'     => 'relation_id',
            'value'   => $relation_id,
            'compare' => '='
        ]
    ],
    'orderby'        => 'date',
    'order'          => 'DESC',
];

$site_query = new WP_Query($site_postargs);

// If no posts found, stop immediately.
if (!$site_query->have_posts()) {
    return;
}
// ----------------------------------------------------------------------


// 2. RENDER: Only runs if we passed the checks above --------------------

// Get block options (id, class, style, parallax, opts)
$site_block_opts = site_render_block_options($block, 'site_market_history');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-product-market-history d-flex flex-wrap flex-direction-row  
            bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
    <?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">

      <div class="card-item card-timeline light-bg product-history">
          <h5>Latest market information</h5>
          <ul>
              <?php
              $site_counter = 1;
              while ($site_query->have_posts()):
                $site_query->the_post();
                $site_date = get_the_date("M jS, Y");
                $site_content = apply_filters('the_content', get_the_content());
                ?>
                    <li>
                        <h6><?php echo esc_html($site_date); ?></h6>
                        <?php if ($site_counter == 1): ?>
                              <div class="history-content">
                                  <?php echo wp_kses_post($site_content); ?>
                              </div>
                        <?php else: ?>
                              <p><?php echo wp_kses_post($site_content); ?></p>
                        <?php endif; ?>
                    </li>
                <?php
                $site_counter++;
              endwhile; 
              ?>
          </ul>
      </div>

    </div>
</section>

<?php 
// Reset Post Data after the section is done
wp_reset_postdata(); 
?>