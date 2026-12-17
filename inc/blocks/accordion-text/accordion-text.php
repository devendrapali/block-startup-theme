<?php
/**
 * Block Name: Accordion Text
 * Description: Expandable list of questions/titles and text answers.
 * Block Keywords: accordion, faq, text, toggle
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_heading  = get_field('heading');
$site_items    = get_field('accordion_content');

// Keep only rows that have something to show.
$site_rows = [];
if (is_array($site_items)) {
    foreach ($site_items as $site_row) {
        if (!empty($site_row['title']) || !empty($site_row['description'])) {
            $site_rows[] = $site_row;
        }
    }
}

// Unique prefix for panel IDs (a block can appear several times on one page).
$site_uid = sanitize_html_class('accordion-text-' . ($block['id'] ?? uniqid()));

if (empty($site_heading) && empty($site_rows)) {
    return;
}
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

        <?php if ( $site_rows ) : ?>
        <div class="accordion-text-wrapper d-flex align-left d-gap-30">
            <div class="accordion-content d-flex flex-wrap">

                <?php foreach ( $site_rows as $site_index => $site_row ) : ?>
                    <?php
                    $site_title     = $site_row['title'] ?? '';
                    $site_desc      = $site_row['description'] ?? '';
                    $site_panel_id  = $site_uid . '-panel-' . $site_index;
                    $site_button_id = $site_uid . '-button-' . $site_index;
                    ?>

                    <div class="accordion-conent-item light-bg">
                        <?php if ( $site_title ) : ?>
                            <h3 class="accordion-title">
                                <button type="button" class="accordion-toggle" id="<?php echo esc_attr( $site_button_id ); ?>" aria-expanded="false"<?php if ( $site_desc ) : ?> aria-controls="<?php echo esc_attr( $site_panel_id ); ?>"<?php endif; ?>><?php echo esc_html( $site_title ); ?></button>
                            </h3>
                        <?php endif; ?>

                        <?php if ( $site_desc ) : ?>
                            <div class="accordion-panel" id="<?php echo esc_attr( $site_panel_id ); ?>"<?php if ( $site_title ) : ?> role="region" aria-labelledby="<?php echo esc_attr( $site_button_id ); ?>"<?php endif; ?>>
                                <?php echo wp_kses_post( $site_desc ); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php endforeach; ?>

            </div>
        </div>
        <?php endif; ?>

    </div>
</section>
