<?php
/**
 * Block Name: Hero Banner – Category
 * Description: Category archive banner using the term name and description, or custom text.
 * Block Keywords: hero, banner, category, archive
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_hero_image_color');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// --- BEGIN DYNAMIC CONTENT LOGIC ---
$site_heading = get_field('heading');
$site_description = get_field('description'); // ACF field for manual description

// Check if we are on a Product Category archive page AND if ACF fields for the block are empty
if (empty($site_heading) && empty($site_description) && is_tax('product-category')) {
    $site_current_term = get_queried_object();
    
    if ($site_current_term && !is_wp_error($site_current_term)) {
        
        // Use the Term Name as the Heading
        $site_heading = $site_current_term->name; 
        
        // --- UPDATED DESCRIPTION LOGIC ---
        // 1. Check for the custom ACF 'excerpt' field on the taxonomy term first.
        $site_term_excerpt_acf = get_field('excerpt', $site_current_term); 

        if (!empty($site_term_excerpt_acf)) {
            $site_description = $site_term_excerpt_acf;
        } else {
            // 2. Fall back to the standard WordPress Term Description.
            $site_description = term_description($site_current_term->term_id, 'product-category');
        }
    }
}


?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-hero-image-color bottom-curve curve-up curve-bg-light d-flex d-pb-90 bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php if (!empty($site_block_opts['parallax_enabled'])): 
          site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
   endif; ?>
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?>">
       
    <div class="col-5 color-white">
    <?php if (!empty($site_heading)): ?>
        <h1 class="heading color-white"><?php echo esc_html($site_heading); ?></h1>
      <?php endif; ?>
      
      <?php if (!empty($site_description)): ?>
        <?php
        // term_description() returns HTML (already wrapped in <p>); plain textarea text gets wrapped here.
        echo wp_kses_post( false !== strpos( $site_description, '<p' ) ? $site_description : wpautop( $site_description ) );
        ?>
      <?php endif; ?>
    </div>

    </div>
</section>