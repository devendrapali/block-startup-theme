<?php
/**
 * Block Name: CTA – Call to Action
 * Description: Call to action with eyebrow, heading, text and up to three buttons. Shown in a rounded panel or plain on the section background; buttons beside the text, stacked below it, or centred.
 * Block Keywords: cta, call to action, banner, newsletter, buttons, text cta, one column, panel, centred
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

if (!function_exists('site_cta_banner_logo_heading')) {
    /**
     * Replace a {logo} placeholder in an already-escaped heading with the site logo
     * (or the site name when no custom logo is set).
     *
     * @param string $html Escaped heading HTML.
     * @return string
     */
    function site_cta_banner_logo_heading($html)
    {
        if (strpos($html, '{logo}') === false) {
            return $html;
        }
        $logo_id  = (int) get_theme_mod('custom_logo');
        $logo     = $logo_id ? wp_get_attachment_image($logo_id, 'medium', false, [
            'class' => 'cta-banner__logo',
            'alt'   => get_bloginfo('name'),
        ]) : '';
        return str_replace('{logo}', $logo ?: esc_html(get_bloginfo('name')), $html);
    }
}

$site_block_opts = site_render_block_options($block, 'site_cta_banner');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_style   = get_field('style') === 'plain' ? 'plain' : 'panel';
$site_layout  = (string) get_field('layout');
$site_layout  = in_array($site_layout, ['side', 'stacked', 'centered'], true) ? $site_layout : 'side';
$site_eyebrow = (string) get_field('eyebrow');
$site_heading = (string) get_field('heading');
$site_text    = (string) get_field('text');
$site_buttons = get_field('buttons') ?: [];
$site_scheme  = site_scheme_class(get_field('color_scheme') ?: 'dark');

// Panel: the scheme colours the box. Plain: the scheme colours the whole section.
$site_section_classes = ['custom-block', 'block-cta-banner', 'cta-banner--' . $site_style, 'cta-banner--' . $site_layout];
$site_box_classes     = ['cta-banner__box'];
if ($site_style === 'plain') {
    $site_section_classes[] = $site_scheme;
} else {
    $site_box_classes[] = $site_scheme;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_section_classes))); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="<?php echo esc_attr(implode(' ', array_filter($site_box_classes))); ?>">
            <div class="cta-banner__copy">
                <?php if ($site_eyebrow !== '') : ?>
                    <p class="eyebrow"><?php echo esc_html($site_eyebrow); ?></p>
                <?php endif; ?>
                <?php if ($site_heading !== '') : ?>
                    <h2 class="section-heading"><?php echo site_cta_banner_logo_heading(site_heading_html($site_heading)); ?></h2>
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
