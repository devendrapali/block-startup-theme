<?php
/**
 * Block Name: Awards
 * Description: Featured award winner with a list of previous awardees.
 * Block Keywords: awards, winners, list
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch fields with $site_ prefix
$site_current_image     = get_field('current_awardee_image') ?? '';
$site_current_name      = get_field('current_awardee_name') ?? '';
$site_current_subtitle  = get_field('current_awardee_sub_title') ?? '';
$site_previous_subtitle = get_field('previous_awardees_sub_title') ?? '';
$site_previous_list     = get_field('previous_awardees_list') ?? [];

// Image fields return a URL, but accept an array/ID too.
if (is_array($site_current_image)) {
    $site_current_image = $site_current_image['url'] ?? '';
} elseif (is_numeric($site_current_image)) {
    $site_current_image = wp_get_attachment_url((int) $site_current_image);
}

if (empty($site_current_image) && empty($site_current_name) && empty($site_previous_list)) {
    return;
}

// Block options (spacing, background, parallax, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_awards');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$site_parallax_class = ! empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-awards d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?> <?php echo esc_attr($site_parallax_class) ?>">

    <?php
    // Render parallax background if enabled
    if (! empty($site_block_opts['parallax_enabled']) && ! empty($site_block_opts['parallax_image'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
    ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <!-- Featured Current Awardee -->
        <?php if ($site_current_image || $site_current_name): ?>
            <div class="featured-current d-flex flex-wrap flex-direction-column align-center d-gap-50">
                <?php if ($site_current_image): ?>
                    <figure class="award-featured-image radius-30">
                        <img src="<?php echo esc_url($site_current_image) ?>" alt="<?php echo esc_attr($site_current_name ?: __('Current awardee', 'block-startup-theme')) ?>">
                    </figure>
                <?php endif; ?>

                <div class="person-info d-flex flex-wrap flex-direction-column align-center d-gap-20">
                    <?php if ($site_current_name): ?>
                        <h4><?php echo esc_html($site_current_name) ?></h4>
                    <?php endif; ?>
                    <?php if ($site_current_subtitle): ?>
                        <p><?php echo esc_html($site_current_subtitle) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Previous Awardees -->
        <?php if (! empty($site_previous_list) && is_array($site_previous_list)): ?>
            <div class="recent-awards">

                <?php if ($site_previous_subtitle): ?>
                    <div class="sub-title">
                        <h6><?php echo esc_html($site_previous_subtitle) ?></h6>
                    </div>
                <?php endif; ?>

                <div class="award-list d-flex flex-wrap flex-direction-row">

                    <?php foreach ($site_previous_list as $site_awardee):
                        $site_photo = $site_awardee['photo'] ?? '';
                        $site_name  = $site_awardee['name'] ?? '';
                        $site_year  = $site_awardee['year'] ?? '';
                        if (is_array($site_photo)) {
                            $site_photo = $site_photo['url'] ?? '';
                        } elseif (is_numeric($site_photo)) {
                            $site_photo = wp_get_attachment_url((int) $site_photo);
                        }
                    ?>
                        <div class="award-item d-flex flex-wrap flex-direction-column align-center d-gap-20">
                            <?php if ($site_photo): ?>
                                <figure class="award-image radius-20">
                                    <img class="image-cover" src="<?php echo esc_url($site_photo) ?>" alt="<?php echo esc_attr($site_name ?: __('Awardee', 'block-startup-theme')) ?>">
                                </figure>
                            <?php endif; ?>

                            <div class="person-info d-flex flex-wrap flex-direction-column align-center">
                                <?php if ($site_name): ?>
                                    <h5><?php echo esc_html($site_name) ?></h5>
                                <?php endif; ?>
                                <?php if ($site_year): ?>
                                    <p><?php echo esc_html($site_year) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
