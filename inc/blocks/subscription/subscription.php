<?php
/*
Block Name: Subscription
Block Keywords: subscription, form, site
*/

$site_currentID = get_the_ID();

// ACF Fields
$display_type    = get_field('display_type'); 
$heading         = get_field('heading');
$sub_heading     = get_field('sub_heading');
$form_shortcode  = get_field('form_shortcode');
$footer_message  = get_field('footer_message');

// Fallbacks (optional)
$heading       = $heading ?: "Stay Informed with the Berjé Market Report";
$sub_heading   = $sub_heading ?: "Sign up to receive the latest insights, trends, and updates from Berjé directly to your inbox.";
$footer_message = $footer_message ?: "You can unsubscribe at any time. <a href='#'>Privacy Policy.</a>";
?>

<div class="custom-block block-subscription d-no-margin display-<?= esc_attr($display_type); ?>">
    <div class="content-wrap wrap radius-30">
        <div class="subsciption-content d-flex flex-direction-column d-gap-20 <?php echo ( $display_type === 'two_col' ) ? 'two-col' : ''; ?>">

    
            <div class="text-info-col d-flex flex-direction-column d-gap-20">
                <h5 class="section-title d-flex"><?= esc_html($heading); ?></h5>
                <p class="sub-heading"> <?= esc_html($sub_heading); ?></p>
            </div>

            <div class="form-col d-flex flex-direction-column d-gap-20">
                <?php if (!empty($form_shortcode)) : ?>
                    <?= do_shortcode($form_shortcode); ?>
                <?php else : ?>
                    <!-- <form class="subscribe-form d-flex">
                        <input type="text" name="search" placeholder="* Enter your email address...">
                        <button type="submit"></button>
                    </form> -->
                    <?php echo do_shortcode('[gravityform id="1" title="false"]'); ?>
                <?php endif; ?>
                <div class="sub-message">
    <?= wp_kses_post($footer_message); ?>
</div>
            </div>
        </div>
    </div>
</div>

