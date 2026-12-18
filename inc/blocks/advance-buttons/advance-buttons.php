<?php
/**
 * Block Name: Advance Buttons
 * Description: A row of primary and secondary link buttons.
 * Block Keywords: buttons, link, cta
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_block_opts = site_render_block_options($block, 'site_advance_buttons');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if( have_rows('advance_button') ) : 

    ?>
    <div id="<?php echo esc_attr($site_block_opts['id']); ?>" class="btn-group d-flex flex-wrap <?php echo esc_attr($site_block_opts['class'] ?? ''); ?>">

    <?php

    while( have_rows('advance_button') ) : the_row();
    
        $site_link_array = get_sub_field('button');
        $site_type       = get_sub_field('button_type');

        if ( is_array($site_link_array) && ! empty($site_link_array['url']) ) :
            echo site_button(['link' => $site_link_array, 'variation' => $site_type]);
        endif;

    endwhile;
    ?>

    </div> 
    <?php

endif;
?>
