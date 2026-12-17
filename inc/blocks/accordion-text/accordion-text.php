<?php
/**
 * Accordion Text
 * Block Keywords: accordion, text, site
 */

$site_heading  = get_field('heading');
$site_items    = get_field('accordion_content');
?>

<section class="custom-block block-accordion-text m-block-0 d-flex">
    <div class="content-wrap wrap  d-flex flex-direction-column">

        <?php if ( $site_heading ) : ?>
            <div class="text-wrapper d-flex align-left d-mb-50 align-center">
                <h2 class="section-title">
                    <?php echo esc_html( $site_heading ); ?>
                </h2>
            </div>
        <?php endif; ?>

        <div class="accordion-text-wrapper d-flex align-left d-gap-30">
            <div class="accordion-content d-flex flex-wrap">

                <?php if ( $site_items ) : ?>
                    <?php foreach ( $site_items as $site_row ) : ?>
                        
                        <?php
                        $site_title = $site_row['title'] ?? '';
                        $site_desc  = $site_row['description'] ?? '';
                        ?>

                        <div class="accordion-conent-item light-bg">
                            <?php if ( $site_title ) : ?>
                                <h3 class="accordion-title">
                                    <?php echo esc_html( $site_title ); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ( $site_desc ) : ?>
                                <p>
                                    <?php echo wp_kses_post( $site_desc ); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>

    </div>
</section>

