<?php
/**
 * Product Live Chart
 * Block Keywords: product, chart, live, site
 */

// Get block options (id, class, style, parallax, opts)
$site_block_opts = site_render_block_options($block, 'site_product_live_chart');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// 1. Initialize the chart ID variable
$site_chart_id = '';

// 2. Check for the new preferred field: 'chart_id'
$preferred_chart_id = get_field('chart_id');

// 3. Check for the existing fallback field: 'chart_relay'
$fallback_chart_id = get_field('chart_relay', get_the_ID());


if ( ! empty( $preferred_chart_id ) ) {
    // If 'chart_id' is NOT empty, use it.
    $site_chart_id = $preferred_chart_id;
} elseif ( ! empty( $fallback_chart_id ) ) {
    // If 'chart_id' IS empty, check if 'chart_relay' is not empty and use it as a fallback.
    $site_chart_id = $fallback_chart_id;
}


if ( ! empty( $site_chart_id ) ) :

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-product-live-chart d-flex flex-wrap flex-direction-row  
            bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
    <?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>


    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">

       

            <div id="chartDisplay" class="post-chart">
                <?= do_shortcode('[easy_chart chart_id="' . esc_attr($site_chart_id) . '"]'); ?>
            </div>


    </div>
</section>

<?php 
endif;
?>