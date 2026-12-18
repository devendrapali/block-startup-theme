<?php
/**
 * Block Name: CTA – Banner
 * Description: Rounded panel with eyebrow, heading, text and a stack of buttons.
 * Block Keywords: cta, banner, newsletter, call to action, buttons
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_cta_banner');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_eyebrow = (string) get_field('eyebrow');
$site_heading = (string) get_field('heading');
$site_text    = (string) get_field('text');
$site_buttons = get_field('buttons') ?: [];
$site_scheme  = site_scheme_class(get_field('color_scheme') ?: 'dark');
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-cta-banner">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="cta-banner__box <?php echo esc_attr($site_scheme); ?>">
            <div class="cta-banner__copy">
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

            <?php if ($site_buttons) : ?>
                <div class="cta-banner__actions">
                    <?php foreach ($site_buttons as $site_row) :
                        if (!site_has_link($site_row['link'] ?? null)) {
                            continue;
                        }
                        echo site_button([
                            'link'      => $site_row['link'],
                            'variation' => $site_row['style'] ?? 'fill',
                        ]);
                    endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
