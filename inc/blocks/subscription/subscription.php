<?php
/**
 * Block Name: Subscription
 * Description: Newsletter / subscription section with a form.
 * Block Keywords: subscribe, newsletter, form
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// ACF Fields
$display_type    = get_field('display_type'); 
$heading         = get_field('heading');
$sub_heading     = get_field('sub_heading');
$form_shortcode  = get_field('form_shortcode');
$footer_message  = get_field('footer_message');

if (empty($heading) && empty($sub_heading) && empty($form_shortcode) && empty($footer_message)) {
    return;
}
?>

<div class="custom-block block-subscription d-no-margin display-<?php echo esc_attr($display_type ?: 'default'); ?>">
    <div class="content-wrap wrap radius-30">
        <div class="subscription-content d-flex flex-direction-column d-gap-20 <?php echo ( $display_type === 'two_col' ) ? 'two-col' : ''; ?>">

            <?php if (!empty($heading) || !empty($sub_heading)) : ?>
            <div class="text-info-col d-flex flex-direction-column d-gap-20">
                <?php if (!empty($heading)) : ?>
                <h5 class="section-title d-flex"><?php echo esc_html($heading); ?></h5>
                <?php endif; ?>
                <?php if (!empty($sub_heading)) : ?>
                <p class="sub-heading"><?php echo nl2br(esc_html($sub_heading)); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($form_shortcode) || !empty($footer_message)) : ?>
            <div class="form-col d-flex flex-direction-column d-gap-20">
                <?php if (!empty($form_shortcode)) : ?>
                    <?php echo do_shortcode($form_shortcode); ?>
                <?php endif; ?>
                <?php if (!empty($footer_message)) : ?>
                <div class="sub-message">
                    <?php echo wp_kses_post($footer_message); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
