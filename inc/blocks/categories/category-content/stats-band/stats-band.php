<?php
/**
 * Block Name: Stats Band
 * Description: Full-width band with intro copy beside a grid of stat cards (number, label, sub text).
 * Block Keywords: stats, numbers, figures, band, counters
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_stats_band');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_eyebrow = (string) get_field('eyebrow');
$site_heading = (string) get_field('heading');
$site_text    = (string) get_field('text');
$site_scheme  = site_scheme_class(get_field('color_scheme') ?: 'dark');
$site_stats   = array_filter(get_field('stats') ?: [], function ($row) {
    return ($row['number'] ?? '') !== '' || ($row['label'] ?? '') !== '';
});
$site_has_copy = $site_eyebrow !== '' || $site_heading !== '' || $site_text !== '';
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-stats-band <?php echo esc_attr($site_scheme); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="stats-band__inner<?php echo $site_has_copy ? '' : ' stats-band__inner--solo'; ?>">
            <?php if ($site_has_copy) : ?>
                <div class="stats-band__copy">
                    <?php if ($site_eyebrow !== '') : ?>
                        <p class="eyebrow"><?php echo esc_html($site_eyebrow); ?></p>
                    <?php endif; ?>
                    <?php if ($site_heading !== '') : ?>
                        <h2 class="section-heading"><?php echo site_heading_html($site_heading); ?></h2>
                    <?php endif; ?>
                    <?php if ($site_text !== '') : ?>
                        <p class="section-lead"><?php echo esc_html($site_text); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($site_stats) : ?>
                <div class="grid-cols grid-cols--2 stats-band__grid">
                    <?php foreach ($site_stats as $site_row) : ?>
                        <div class="stats-band__card">
                            <?php if (($site_row['number'] ?? '') !== '') : ?>
                                <span class="stats-band__num"><?php echo esc_html($site_row['number']); ?></span>
                            <?php endif; ?>
                            <?php if (($site_row['label'] ?? '') !== '') : ?>
                                <span class="stats-band__label"><?php echo esc_html($site_row['label']); ?></span>
                            <?php endif; ?>
                            <?php if (($site_row['sub_text'] ?? '') !== '') : ?>
                                <span class="stats-band__sub"><?php echo esc_html($site_row['sub_text']); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
