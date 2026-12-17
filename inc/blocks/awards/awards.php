<?php
/*
Block Name: Awards
Block Keywords: awards, card, site
*/

// Fetch fields with $site_ prefix
$site_current_image     = get_field('current_awardee_image') ?? '';
$site_current_name      = get_field('current_awardee_name') ?? '';
$site_current_subtitle  = get_field('current_awardee_sub_title') ?? '';
$site_previous_subtitle = get_field('previous_awardees_sub_title') ?? '';
$site_previous_list     = get_field('previous_awardees_list') ?? [];

// Block options (spacing, background, parallax, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_awards');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-awards d-flex flex-wrap bg-<?= esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?= esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?>">

        <!-- Featured Current Awardee -->
        <?php if ($site_current_image || $site_current_name): ?>
            <div class="featured-current d-flex flex-wrap flex-direction-column align-center d-gap-50">
                <?php if ($site_current_image): ?>
                    <figure class="award-featured-image radius-30">
                        <img src="<?= esc_url($site_current_image) ?>" alt="<?= esc_attr($site_current_name ?: 'Current Awardee') ?>">
                    </figure>
                <?php endif; ?>

                <div class="person-info d-flex flex-wrap flex-direction-column align-center d-gap-20">
                    <?php if ($site_current_name): ?>
                        <h4><?= esc_html($site_current_name) ?></h4>
                    <?php endif; ?>
                    <?php if ($site_current_subtitle): ?>
                        <p><?= esc_html($site_current_subtitle) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Previous Awardees -->
        <?php if (! empty($site_previous_list) && is_array($site_previous_list)): ?>
            <div class="recent-awards">

                <?php if ($site_previous_subtitle): ?>
                    <div class="sub-title">
                        <h6><?= esc_html($site_previous_subtitle) ?></h6>
                    </div>
                <?php endif; ?>

                <div class="award-list d-flex flex-wrap flex-direction-row">

                    <?php foreach ($site_previous_list as $awardee):
                        $photo = $awardee['photo'] ?? '';
                        $name  = $awardee['name'] ?? '';
                        $year  = $awardee['year'] ?? '';
                    ?>
                        <div class="award-item d-flex flex-wrap flex-direction-column align-center d-gap-20">
                            <?php if ($photo): ?>
                                <figure class="award-image radius-20">
                                    <img class="image-cover" src="<?= esc_url($photo) ?>" alt="<?= esc_attr($name ?: 'Awardee') ?>">
                                </figure>
                            <?php endif; ?>

                            <div class="person-info d-flex flex-wrap flex-direction-column align-center">
                                <?php if ($name): ?>
                                    <h5><?= esc_html($name) ?></h5>
                                <?php endif; ?>
                                <?php if ($year): ?>
                                    <p><?= esc_html($year) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
