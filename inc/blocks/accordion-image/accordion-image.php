<?php
/**
 * Block Name: Accordion Image
 * Description: Expandable list of items with an image that changes as each item opens.
 * Block Keywords: accordion, image, faq
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
 
// === Block Options ===
$site_block_opts = site_render_block_options($block, 'site_accordion_image');

if ( ! empty( $site_block_opts['style'] ) ) {
    site_add_block_style( $site_block_opts['style'] );
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$site_heading   = get_field('heading', $block['id']);           // Important: pass $block['id']
$site_accordion = get_field('accordion_content', $block['id']); // Important: pass $block['id']

// Keep only rows that have something to show, so accordion items and images stay index-aligned.
$site_rows = [];
if (is_array($site_accordion)) {
    foreach ($site_accordion as $site_row) {
        if (!empty($site_row['title']) || !empty($site_row['description'])) {
            $site_rows[] = $site_row;
        }
    }
}

// Unique prefix for panel IDs (a block can appear several times on one page).
$site_uid = sanitize_html_class($site_block_opts['id'] ?? ('accordion-image-' . ($block['id'] ?? uniqid())));

// === Section Classes ===
$site_section_classes = 'custom-block block-accordion-image m-block-0 mobile-block-0 d-flex primary-bg bottom-curve curve-up curve-bg-light';
?>

<?php if (!empty($site_heading) || !empty($site_rows)): ?>
<section id="<?php echo esc_attr($site_block_opts['id'] ?? ''); ?>" class="<?php echo esc_attr($site_section_classes); ?> bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? '') ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>   
<div class="content-wrap wrap d-flex flex-direction-column">

        <?php if (!empty($site_heading)): ?>
            <div class="text-wrapper d-flex align-center d-mb-50">
                <h2 class="section-title"><?php echo esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if (!empty($site_rows)): ?>
            <div class="accordion-image-wrapper d-flex align-left d-gap-30">

                <!-- Accordion Column -->
                <div class="accordion-content half-width d-flex flex-wrap">
                    <?php foreach ($site_rows as $site_index => $site_row):
                        $site_title       = $site_row['title'] ?? '';
                        $site_description = $site_row['description'] ?? '';
                        $site_panel_id    = $site_uid . '-panel-' . $site_index;
                        $site_button_id   = $site_uid . '-button-' . $site_index;
                    ?>
                        <div class="accordion-conent-item light-bg" data-accordion-index="<?php echo esc_attr($site_index); ?>">
                            <?php if (!empty($site_title)): ?>
                                <h3 class="accordion-title">
                                    <button type="button" class="accordion-toggle" id="<?php echo esc_attr($site_button_id); ?>" aria-expanded="false"<?php if (!empty($site_description)): ?> aria-controls="<?php echo esc_attr($site_panel_id); ?>"<?php endif; ?>><?php echo esc_html($site_title); ?></button>
                                </h3>
                            <?php endif; ?>

                            <?php if (!empty($site_description)): ?>
                                <p class="accordion-panel" id="<?php echo esc_attr($site_panel_id); ?>"<?php if (!empty($site_title)): ?> role="region" aria-labelledby="<?php echo esc_attr($site_button_id); ?>"<?php endif; ?>><?php echo wp_kses_post(nl2br($site_description)); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Image Column -->
                <div class="image-content half-width">
                    <?php foreach ($site_rows as $site_index => $site_row):
                        $site_image = $site_row['image'] ?? '';
                        if (is_array($site_image)) {
                            $site_image = $site_image['url'] ?? '';
                        } elseif (is_numeric($site_image)) {
                            $site_image = wp_get_attachment_url((int) $site_image);
                        }
                    ?>
                        <?php if (!empty($site_image)): ?>
                            <div class="image-content-item" data-accordion-index="<?php echo esc_attr($site_index); ?>">
                                <figure style="background-image: url('<?php echo esc_url($site_image); ?>');"></figure>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>
