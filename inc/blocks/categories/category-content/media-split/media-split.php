<?php
/**
 * Block Name: Media Split
 * Description: Two overlapping images with a number badge beside eyebrow, heading, text, checklist, button and a small note.
 * Block Keywords: media, split, image, text, checklist, about, collage
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_media_split');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_reverse     = (bool) get_field('reverse');
$site_scheme      = site_scheme_class(get_field('color_scheme') ?: 'light');
$site_image_a     = get_field('image_a');
$site_image_b     = get_field('image_b');
$site_badge_num   = (string) get_field('badge_number');
$site_badge_label = (string) get_field('badge_label');
$site_eyebrow     = (string) get_field('eyebrow');
$site_heading     = (string) get_field('heading');
$site_text        = (string) get_field('text');
$site_button      = get_field('button');
$site_btn_style   = (string) get_field('button_style') ?: 'fill';
$site_note        = (string) get_field('note');
$site_checklist   = array_filter(wp_list_pluck(get_field('checklist') ?: [], 'item'), function ($item) {
    return is_string($item) && trim($item) !== '';
});
$site_has_media   = $site_image_a || $site_image_b;
$site_has_actions = site_has_link($site_button) || trim(wp_strip_all_tags($site_note)) !== '';

$site_classes = ['custom-block', 'block-media-split', $site_scheme];
if ($site_reverse) {
    $site_classes[] = 'media-split--reverse';
}
if (!$site_has_media) {
    $site_classes[] = 'media-split--no-media';
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_classes))); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="media-split__inner">
            <?php if ($site_has_media) : ?>
                <div class="media-split__media">
                    <?php if ($site_image_a) : ?>
                        <figure class="media-split__img media-split__img--a"><?php echo site_block_image($site_image_a, 'large'); ?></figure>
                    <?php endif; ?>
                    <?php if ($site_image_b) : ?>
                        <figure class="media-split__img media-split__img--b"><?php echo site_block_image($site_image_b, 'large'); ?></figure>
                    <?php endif; ?>
                    <?php if ($site_badge_num !== '' || $site_badge_label !== '') : ?>
                        <div class="media-split__badge">
                            <?php if ($site_badge_num !== '') : ?>
                                <span class="media-split__badge-num"><?php echo esc_html($site_badge_num); ?></span>
                            <?php endif; ?>
                            <?php if ($site_badge_label !== '') : ?>
                                <span class="media-split__badge-label"><?php echo esc_html($site_badge_label); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="media-split__content">
                <?php if ($site_eyebrow !== '') : ?>
                    <p class="eyebrow"><?php echo esc_html($site_eyebrow); ?></p>
                <?php endif; ?>
                <?php if ($site_heading !== '') : ?>
                    <h2 class="section-heading"><?php echo site_heading_html($site_heading); ?></h2>
                <?php endif; ?>
                <?php if ($site_text !== '') : ?>
                    <p class="section-lead"><?php echo esc_html($site_text); ?></p>
                <?php endif; ?>
                <?php if ($site_checklist) : ?>
                    <ul class="check-list">
                        <?php foreach ($site_checklist as $site_item) : ?>
                            <li><?php echo esc_html($site_item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($site_has_actions) : ?>
                    <div class="media-split__actions">
                        <?php if (site_has_link($site_button)) {
                            echo site_button(['link' => $site_button, 'variation' => $site_btn_style]);
                        } ?>
                        <?php if (trim(wp_strip_all_tags($site_note)) !== '') : ?>
                            <div class="media-split__note"><?php echo wp_kses_post($site_note); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
