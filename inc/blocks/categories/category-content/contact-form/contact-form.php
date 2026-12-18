<?php
/**
 * Block Name: Contact Form
 * Description: Contact details (phone, email, address, hours, social links) beside a form from any form plugin (Contact Form 7, WPForms, Gravity Forms... by shortcode), with an optional checklist card and notice panel.
 * Block Keywords: contact, form, register, sign up, enquiry, shortcode, address, phone, contact details, details, email, social
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_contact_form');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_eyebrow   = (string) get_field('eyebrow');
$site_heading   = (string) get_field('heading');
$site_text      = (string) get_field('text');
$site_shortcode = trim((string) get_field('form_shortcode'));
$site_form_note = (string) get_field('form_note');
$site_items     = get_field('contact_items') ?: [];
$site_list_h    = (string) get_field('aside_title');
$site_list      = get_field('checklist') ?: [];
$site_notice    = get_field('notice') ?: [];
$site_note      = (string) get_field('aside_note');
$site_position  = get_field('form_position') === 'right' ? 'right' : 'left';
$site_card      = get_field('form_card') ?: 'shadow';
$site_head_pos  = get_field('head_position') === 'aside' ? 'aside' : 'main';
$site_details   = get_field('details_style') === 'text_first' ? 'text_first' : 'label_first';
$site_social    = array_filter(get_field('social_links') ?: [], function ($row) {
    return site_has_link($row['link'] ?? null);
});
$site_small_kses = ['a' => ['href' => [], 'target' => [], 'rel' => []], 'strong' => [], 'em' => [], 'br' => []];

// The field is sanitised like post content, then its shortcodes run, as WordPress does for the_content.
$site_form_html = '';
// A shortcode whose plugin is not active would print as plain text, so it shows nothing instead.
if ($site_shortcode !== '' && preg_match('/' . get_shortcode_regex() . '/', $site_shortcode)) {
    $site_form_html = trim(do_shortcode(wp_kses_post($site_shortcode)));
}

$site_notice_title = trim((string) ($site_notice['title'] ?? ''));
$site_list_rows    = array_filter($site_list, function ($row) {
    return trim((string) ($row['title'] ?? '')) !== '';
});
$site_has_head  = $site_eyebrow !== '' || $site_heading !== '' || $site_text !== '';
$site_has_aside = $site_items || $site_notice_title !== '' || $site_list_rows || $site_note !== '' || $site_social
    || ($site_has_head && $site_head_pos === 'aside');
if (!$site_has_aside) {
    $site_head_pos = 'main';
}

// Eyebrow, heading and intro: above the form, or at the top of the side column.
$site_head_html = '';
if ($site_has_head) {
    ob_start(); ?>
    <div class="contact-form__head">
        <?php if ($site_eyebrow !== '') : ?>
            <p class="eyebrow"><?php echo esc_html($site_eyebrow); ?></p>
        <?php endif; ?>
        <?php if ($site_heading !== '') : ?>
            <h2 class="section-heading"><?php echo site_heading_html($site_heading); ?></h2>
        <?php endif; ?>
        <?php if ($site_text !== '') : ?>
            <p class="section-lead"><?php echo nl2br(esc_html($site_text)); ?></p>
        <?php endif; ?>
    </div>
    <?php
    $site_head_html = ob_get_clean();
}

$site_classes = [
    'custom-block',
    'block-contact-form',
    'contact-form--form-' . $site_position,
    'contact-form--head-' . $site_head_pos,
    'contact-form--details-' . $site_details,
    $site_has_aside ? '' : 'no-aside',
];
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_classes))); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="contact-form__inner">
            <div class="contact-form__main">
                <?php if ($site_head_pos === 'main') {
                    echo $site_head_html; // Escaped above.
                } ?>

                <?php if ($site_form_html !== '') : ?>
                    <div class="contact-form__form contact-form__form--<?php echo esc_attr($site_card); ?>">
                        <?php echo $site_form_html; // Shortcode output from the form plugin. ?>
                        <?php if ($site_form_note !== '') : ?>
                            <p class="contact-form__form-note"><?php echo wp_kses($site_form_note, $site_small_kses); ?></p>
                        <?php endif; ?>
                    </div>
                <?php elseif (!empty($is_preview)) : ?>
                    <div class="contact-form__form contact-form__form--<?php echo esc_attr($site_card); ?> contact-form__placeholder">
                        <p><strong><?php esc_html_e('Form goes here', 'block-startup-theme'); ?></strong></p>
                        <p><?php echo $site_shortcode === ''
                            ? esc_html__('Paste a form shortcode from any form plugin in the block settings. This note shows in the editor only.', 'block-startup-theme')
                            : esc_html__('The shortcode printed nothing. Check that the form plugin is active and the form ID is right. This note shows in the editor only.', 'block-startup-theme'); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($site_has_aside) : ?>
                <div class="contact-form__aside">
                    <?php if ($site_head_pos === 'aside') {
                        echo $site_head_html; // Escaped above.
                    } ?>

                    <?php if ($site_items) : ?>
                        <ul class="contact-form__details">
                            <?php foreach ($site_items as $site_item) :
                                $site_label = trim((string) ($site_item['label'] ?? ''));
                                $site_itext = trim((string) ($site_item['text'] ?? ''));
                                $site_link  = $site_item['link'] ?? null;
                                if ($site_label === '' && $site_itext === '' && !site_has_link($site_link)) {
                                    continue;
                                }
                                $site_icon = site_block_image($site_item['icon'] ?? null, 'thumbnail', ['alt' => '']);
                                ?>
                                <li class="contact-item">
                                    <?php if ($site_icon) : ?>
                                        <span class="contact-item__icon" aria-hidden="true"><?php echo $site_icon; ?></span>
                                    <?php endif; ?>
                                    <div class="contact-item__body">
                                        <?php if ($site_label !== '') : ?>
                                            <p class="contact-item__label"><?php echo esc_html($site_label); ?></p>
                                        <?php endif; ?>
                                        <?php if ($site_itext !== '') : ?>
                                            <p class="contact-item__text"><?php echo wp_kses($site_itext, $site_small_kses); ?></p>
                                        <?php endif; ?>
                                        <?php if (site_has_link($site_link)) :
                                            $site_lurl = is_array($site_link) ? $site_link['url'] : $site_link; ?>
                                            <a class="contact-item__link" href="<?php echo esc_url($site_lurl, ['http', 'https', 'mailto', 'tel']); ?>"<?php echo (is_array($site_link) && ($site_link['target'] ?? '') === '_blank') ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html((is_array($site_link) && !empty($site_link['title'])) ? $site_link['title'] : $site_lurl); ?></a>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ($site_social) : ?>
                        <ul class="contact-form__social">
                            <?php foreach ($site_social as $site_s) :
                                $site_slink  = $site_s['link'];
                                $site_surl   = is_array($site_slink) ? $site_slink['url'] : $site_slink;
                                $site_sname  = (is_array($site_slink) && !empty($site_slink['title'])) ? $site_slink['title'] : $site_surl;
                                $site_sicon  = site_block_image($site_s['icon'] ?? null, 'thumbnail', ['alt' => '']);
                                $site_sblank = is_array($site_slink) && ($site_slink['target'] ?? '') === '_blank'; ?>
                                <li>
                                    <a class="contact-form__social-link<?php echo $site_sicon ? '' : ' contact-form__social-link--text'; ?>" href="<?php echo esc_url($site_surl, ['http', 'https', 'mailto', 'tel']); ?>"<?php echo $site_sblank ? ' target="_blank" rel="noopener noreferrer"' : ''; ?><?php echo $site_sicon ? ' aria-label="' . esc_attr($site_sname) . '"' : ''; ?>>
                                        <?php echo $site_sicon ? $site_sicon : esc_html($site_sname); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ($site_list_rows) :
                        $site_list_scheme = site_scheme_class(get_field('aside_scheme') ?: 'tint'); ?>
                        <div class="contact-form__card <?php echo esc_attr($site_list_scheme !== '' ? $site_list_scheme : 'contact-form__card--plain'); ?>">
                            <?php if ($site_list_h !== '') : ?>
                                <h3 class="contact-form__card-title"><?php echo esc_html($site_list_h); ?></h3>
                            <?php endif; ?>
                            <ul class="benefit-list">
                                <?php foreach ($site_list_rows as $site_row) : ?>
                                    <li>
                                        <p class="benefit-list__title"><?php echo esc_html($site_row['title']); ?></p>
                                        <?php if (!empty($site_row['text'])) : ?>
                                            <p class="benefit-list__text"><?php echo esc_html($site_row['text']); ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($site_notice_title !== '') :
                        $site_n_scheme = site_scheme_class($site_notice['scheme'] ?? 'dark');
                        $site_n_link   = $site_notice['link'] ?? null; ?>
                        <div class="contact-form__notice <?php echo esc_attr($site_n_scheme !== '' ? $site_n_scheme : 'contact-form__card--plain'); ?>">
                            <p class="contact-form__notice-title"><?php echo esc_html($site_notice_title); ?></p>
                            <?php if (!empty($site_notice['text'])) : ?>
                                <p class="contact-form__notice-text"><?php echo esc_html($site_notice['text']); ?></p>
                            <?php endif; ?>
                            <?php if (site_has_link($site_n_link)) :
                                if (($site_notice['link_display'] ?? 'large') === 'button') : ?>
                                    <div class="contact-form__notice-button">
                                        <?php echo site_button(['link' => $site_n_link, 'variation' => $site_n_scheme !== '' ? 'light' : 'fill']); ?>
                                    </div>
                                <?php else :
                                    $site_nurl = is_array($site_n_link) ? $site_n_link['url'] : $site_n_link; ?>
                                    <a class="contact-form__notice-link" href="<?php echo esc_url($site_nurl, ['http', 'https', 'mailto', 'tel']); ?>"><?php echo esc_html((is_array($site_n_link) && !empty($site_n_link['title'])) ? $site_n_link['title'] : $site_nurl); ?></a>
                                <?php endif;
                            endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($site_note !== '') : ?>
                        <p class="contact-form__note"><?php echo wp_kses($site_note, $site_small_kses); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
