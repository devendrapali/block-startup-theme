<?php
/**
 * Block Name: Timeline
 * Description: Vertical chronological list of events.
 * Block Keywords: timeline, history, events
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// --- 1. INITIALIZATION & SETUP ---

// Get block options (id, class, style, parallax, opts)
$site_block_opts = site_render_block_options($block, 'site_timeline');

// Initialize classes and styles
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Get the ACF field values
$site_heading = get_field('heading');
// Note: We'll use the native `have_rows()` and `get_sub_field()` inside the loop for performance.

// --- 2. EARLY EXIT ---

// Check if we have enough data to render the block section
if (empty($site_heading) && !have_rows('timeline_content')) {
    return;
}

?>

<section 
    id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" 
    class="custom-block block-timeline d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? '') ?> <?php echo esc_attr($site_parallax_class) ?> d-mt-0"
>
    
    <?php 
    // Add parallax element if enabled
    if (!empty($site_block_opts['parallax_enabled'])) {
        // Ensure to escape position just in case
        $site_parallax_position = $site_block_opts['parallax_position'] ?? 'center';
        site_add_block_parallax($site_block_opts['parallax_image'], $site_parallax_position);
    }
    ?>

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">
        
        <div class="card-block card-timeline light-bg-grey">
        
            <?php if (!empty($site_heading)) : ?>
                <h4><?php echo esc_html($site_heading); ?></h4>
            <?php endif; ?>
        
            <?php if (have_rows('timeline_content')) : ?>
                <ul>
                    <?php 
                    $site_item_count = 0;
                    while (have_rows('timeline_content')) : the_row(); 
                        
                        $site_title = get_sub_field('title');
                        $site_description = get_sub_field('description');
                        $site_item_count++;
                        
                        // Check if this is the first item
                        $is_first_item = ($site_item_count === 1);
                    ?>
                        <li>
                            <?php if ($site_title) : ?>
                            <h6><?php echo esc_html($site_title); ?></h6>
                            <?php endif; ?>
                            
                            <?php if ($site_description) : ?>
                            <?php if ($is_first_item) : ?>
                                <div class="history-content">
                                    <p><?php echo wp_kses_post(nl2br($site_description)); ?></p>
                                </div>
                            <?php else : ?>
                                <p><?php echo wp_kses_post(nl2br($site_description)); ?></p>
                            <?php endif; ?>
                            <?php endif; ?>
                            
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>
</section>