<?php
/*
Block Name: Image Grid
Block Keywords: logo, image, grid, site
*/

// Fetch ACF fields
$site_heading_image = get_field('heading_image') ?? '';
$site_content_rows  = get_field('content') ?? [];

// Get block options (if using site_render_block_options)
$site_block_opts = site_render_block_options($block, 'site_image_grid');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

?>

<section id="<?= esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block bg-<?= esc_attr($site_block_opts['opts']['background']) ?> block-image-grid <?= esc_attr($site_parallax_class) ?>">

<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>


    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?>">
    <?php if (!empty($site_heading_image)): ?>
        <div class="image-wrapper d-flex align-center justify-center">
            <figure>
        
                    <img src="<?= esc_url($site_heading_image); ?>" alt="Logo Grid Placeholder">
               
               <?php // else: ?>
                    <!-- <img src="/wp-content/uploads/2025/10/site_1949_colored.svg" alt="Logo Grid Placeholder"> -->
             
            </figure>
        </div>

        <?php endif;
         if (!empty($site_content_rows)): ?>
        <div class="image-grid d-flex flex-direction-row flex-wrap">
   
                <?php foreach ($site_content_rows as $site_index => $site_row): ?>
                    <?php $site_image = $site_row['image'] ?? '';
                    $site_image_caption = $site_row['caption'] ?? '';
                    ?>
                    <?php if ($site_image): ?>
                        <figure class="grid-item">
                            <img src="<?= esc_url($site_image); ?>" alt="Logo <?= $site_index + 1; ?>">
                            <?php 
     
            if (!empty($site_image_caption)) : 
            ?>
                <figcaption><?php echo esc_html($site_image_caption); ?></figcaption>
            <?php endif; ?>
                        
                        </figure>
                    <?php endif; ?>
                <?php endforeach; ?>

         
        </div>
        <?php endif; ?>
    </div>
</section>
