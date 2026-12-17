<?php
/*
Block Name: Card Carousel Block
Block Keywords: carousel, card , carousel, site
*/



$site_heading      = get_field('heading');
$site_sub_heading  = get_field('sub_heading');
$site_slider_items = get_field('slider_content');

// Optional global options (spacing, background, etc.)
$site_block_opts = site_render_block_options($block, 'site_card_carousel');
//echo $site_block_opts['style'];
if ( ! empty( $site_block_opts['style'] ) ) {
    site_add_block_style( $site_block_opts['style'] );
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($block['id']) ?>" class="custom-block block-card-carousel bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?>">

        <!--  Text Section -->
        <div class="text-wrapper narrow d-flex flex-direction-column m-mb-50">
            <?php if ($site_heading): ?>
            <h2 class="section-title d-flex flex-wrap">
    <?= wp_kses_post(
        str_replace(
            '{logo}',
            '<img class="content-logo-image" src="/wp-content/uploads/2025/10/site-logo.svg" alt="site logo">',
            $site_heading
        )
    ); ?>
</h2>
            <?php endif; ?>

            <?php if ($site_sub_heading): ?>
                <div class="site-sub-heading"><?= wp_kses_post($site_sub_heading); ?></div>
            <?php endif; ?>
        </div>

        <!-- Carousel Section -->
        <?php if ($site_slider_items): ?>
        <div class="slider-content">
            <div class="carousel-card-wrapper card-grid d-flex flex-direction-row flex-wrap d-gap-30">

                <?php foreach ($site_slider_items as $site_item): ?>
                    <?php
                    $primary_heading      = $site_item['primary_heading'] ?? '';
                    $primary_sub_heading  = $site_item['primary_sub_heading'] ?? '';
                    $primary_description  = $site_item['primary_description'] ?? '';
                    $secondary_heading    = $site_item['secondary_heading'] ?? '';
                    $secondary_sub_heading = $site_item['secondary_sub_heading'] ?? '';
                    $secondary_description = $site_item['secondary_description'] ?? '';
                    $image                = $site_item['image'] ?? '';
                    ?>

                   
                    <?php if ($primary_heading || $primary_sub_heading || $primary_description): ?>
                        <div class="carousel-card card-item card-medium primary-bg d-flex flex-direction-column space-inbetween">
                            <div class="carousel-stats d-flex flex-direction-column">
                                <?php if ($primary_heading): ?>
                                    <h3 class="carousel-number"><?= esc_html($primary_heading); ?></h3>
                                <?php endif; ?>

                                <?php if ($primary_sub_heading): ?>
                                    <h6 class="carousel-text"><?= esc_html($primary_sub_heading); ?></h6>
                                <?php endif; ?>
                            </div>
                            <?php if ($primary_description): ?>
                            <?= wp_kses_post($primary_description); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($secondary_heading || $secondary_sub_heading || $secondary_description): ?>
                        <div class="carousel-card card-item card-medium light-bg d-flex flex-direction-column space-inbetween">
                            <div class="carousel-stats d-flex flex-direction-column">
                                <?php if ($secondary_heading): ?>
                                    <h3 class="carousel-number"><?= esc_html($secondary_heading); ?></h3>
                                <?php endif; ?>

                                <?php if ($secondary_sub_heading): ?>
                                    <h6 class="carousel-text"><?= esc_html($secondary_sub_heading); ?></h6>
                                <?php endif; ?>
                            </div>
                            <?php if ($secondary_description): ?>
                            <?= wp_kses_post($secondary_description); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                   
                    <?php if ($image): ?>
                        <div class="carousel-card card-item image-card card-medium d-flex flex-direction-column space-inbetween" style="background-image: url('<?= esc_url($image); ?>'); ">
                            <figure>
                                <!-- <img decoding="async" class="image-cover" src="<?= esc_url($image); ?>" alt="Product Image"> -->
                                <!-- <p style="padding: 35px 40px;">We maintain in stock over 5.5 million kilograms of inventory, ensuring quality and traceability for every container through strict internal QC standards.</p> -->
                            </figure>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>

            <!--  Navigation Buttons -->
            <div class="btn-wrap">
                <button class="prev-btn" aria-label="Previous">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.140547 6.28963L5.70887 11.8594C5.86949 12.0469 6.1372 12.0469 6.29782 11.8594C6.37814 11.7791 6.43168 11.672 6.43168 11.5649C6.43168 11.4577 6.37814 11.3506 6.29782 11.2703L1.47909 6.42352H11.5717C11.8126 6.42352 12 6.23608 12 5.99508C12 5.75408 11.8126 5.56663 11.5717 5.56663H1.47909L6.29782 0.719846C6.48522 0.559179 6.48522 0.291401 6.29782 0.130734C6.11043 -0.0299325 5.86949 -0.0567103 5.70887 0.130734L0.140547 5.70052C-0.0468483 5.86119 -0.0468483 6.12896 0.140547 6.28963Z" fill="#1F0D3C"/>
                    </svg>
                </button>

                <button class="next-btn" aria-label="Next">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#1F0D3C"/>
                    </svg>
                </button>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>
