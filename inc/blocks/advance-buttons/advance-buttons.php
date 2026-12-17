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
    <div class="btn-group d-flex flex-wrap">

    <?php

    while( have_rows('advance_button') ) : the_row();
    
        $site_link_array = get_sub_field('button');
        $site_type       = get_sub_field('button_type');

        if ( is_array($site_link_array) && ! empty($site_link_array['url']) ) :
            
            $site_link_url    = $site_link_array['url'];
            $site_link_title  = $site_link_array['title'] ?? '';
            $site_link_target = !empty($site_link_array['target']) ? $site_link_array['target'] : '_self';

            $site_button_class = 'btn';
            if ($site_type === 'secondary') {
                $site_button_class .= ' btn-secondary';
            }

            $site_svg_fill = ($site_type === 'secondary') ? '#1F0D3C' : 'white';
            
            ?>
            <a class="<?php echo esc_attr($site_button_class); ?>" href="<?php echo esc_url($site_link_url); ?>" target="<?php echo esc_attr($site_link_target); ?>"<?php echo $site_link_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?>>
                <span><?php echo esc_html($site_link_title); ?></span>
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="<?php echo esc_attr($site_svg_fill); ?>"></path>
                </svg>
            </a>
            <?php

        endif;

    endwhile;
    ?>

    </div> 
    <?php

endif;
?>
