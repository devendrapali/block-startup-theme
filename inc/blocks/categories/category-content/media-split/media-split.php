<?php
/**
 * Block Name: Text & Image
 * Description: Text beside an image, left or right: a two-image collage with a number badge, one large image filling half the width, or a small logo or icon. Text has eyebrow, heading, sub heading, intro, rich text, checklist, button and a small note.
 * Block Keywords: text and image, text image, image text, 50/50, half, two column, media, split, collage, cta, checklist, about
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
$site_img_style   = (string) get_field('image_style');
$site_img_style   = in_array($site_img_style, ['collage', 'single', 'small'], true) ? $site_img_style : 'collage';
$site_scheme      = site_scheme_class(get_field('color_scheme') ?: 'light');
$site_image_a     = get_field('image_a');
$site_image_b     = get_field('image_b');
$site_badge_num   = (string) get_field('badge_number');
$site_badge_label = (string) get_field('badge_label');
$site_eyebrow     = (string) get_field('eyebrow');
$site_heading     = (string) get_field('heading');
$site_sub_heading = (string) get_field('sub_heading');
$site_text        = (string) get_field('text');
$site_content     = (string) get_field('content');
$site_button      = get_field('button');
$site_btn_style   = (string) get_field('button_style') ?: 'fill';
$site_note        = (string) get_field('note');
$site_checklist   = array_filter(wp_list_pluck(get_field('checklist') ?: [], 'item'), function ($item) {
    return is_string($item) && trim($item) !== '';
});
if ($site_img_style !== 'collage') {
    // Single and Small show one image: Image A, or Image B if only that is set.
    $site_image_a = $site_image_a ?: $site_image_b;
    $site_image_b = null;
}
$site_has_media   = (bool) ($site_image_a || $site_image_b);
$site_has_actions = site_has_link($site_button) || trim(wp_strip_all_tags($site_note)) !== '';

$site_classes = ['custom-block', 'block-media-split', 'media-split--' . $site_img_style, $site_scheme];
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
                    <?php if ($site_img_style !== 'collage') : ?>
                        <figure class="media-split__img media-split__img--<?php echo esc_attr($site_img_style); ?>"><?php echo site_block_image($site_image_a, 'large'); ?></figure>
                    <?php else : ?>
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
                <?php if ($site_sub_heading !== '') : ?>
                    <p class="media-split__sub"><?php echo esc_html($site_sub_heading); ?></p>
                <?php endif; ?>
                <?php if ($site_text !== '') : ?>
                    <p class="section-lead"><?php echo esc_html($site_text); ?></p>
                <?php endif; ?>
                <?php if (trim(wp_strip_all_tags($site_content)) !== '' || strpos($site_content, '<img') !== false) : ?>
                    <div class="media-split__body"><?php echo wp_kses_post($site_content); ?></div>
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
