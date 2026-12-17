<?php

/**
 * Accordion Image
 * Block Keywords: accordion, image, site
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

// === Section Classes ===
$site_section_classes = 'custom-block block-accordion-image m-block-0 mobile-block-0 d-flex primary-bg bottom-curve curve-up curve-bg-light';
?>

<?php if (!empty($site_heading) || !empty($site_accordion)): ?>
<section id="<?= esc_attr($site_block_opts['id'] ?? ''); ?>" class="<?= esc_attr($site_section_classes); ?> bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>   
<div class="content-wrap wrap d-flex flex-direction-column">

        <?php if (!empty($site_heading)): ?>
            <div class="text-wrapper d-flex align-center d-mb-50">
                <h2 class="section-title"><?= esc_html($site_heading); ?></h2>
            </div>
        <?php endif; ?>

        <?php if (!empty($site_accordion)): ?>
            <div class="accordion-image-wrapper d-flex align-left d-gap-30">

                <!-- Accordion Column -->
                <div class="accordion-content half-width d-flex flex-wrap">
                    <?php foreach ($site_accordion as $site_row): 
                        $site_title       = $site_row['title'] ?? '';
                        $site_description = $site_row['description'] ?? '';
                    ?>
                        <?php if (!empty($site_title) || !empty($site_description)): ?>
                            <div class="accordion-conent-item light-bg">
                                <?php if (!empty($site_title)): ?>
                                    <h3 class="accordion-title"><?= esc_html($site_title); ?></h3>
                                <?php endif; ?>

                                <?php if (!empty($site_description)): ?>
                                    <p> <?= wp_kses_post($site_description); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <!-- Image Column -->
                <div class="image-content half-width">
                    <?php foreach ($site_accordion as $site_row): 
                        $site_image = $site_row['image'] ?? '';
                    ?>
                        <?php if (!empty($site_image)): ?>
                            <div class="image-content-item">
                      
                                <figure style="background-image: url('<?= esc_url($site_image); ?>'); "> </figure>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>

  