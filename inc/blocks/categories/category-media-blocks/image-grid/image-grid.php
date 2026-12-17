<?php
/**
 * Block Name: Image Grid
 * Description: Grid of images (e.g. logos) with optional captions.
 * Block Keywords: image, grid, logos, gallery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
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

/**
 * Normalise an image field value (URL, attachment ID or array) to [url, alt].
 * Alt falls back to the given text (e.g. the caption), else empty.
 */
$site_image_data = static function ($image, $fallback_alt = '') {
    $url = '';
    $alt = '';
    if (is_array($image)) {
        $url = $image['url'] ?? '';
        $alt = $image['alt'] ?? '';
    } elseif (is_numeric($image)) {
        $url = wp_get_attachment_image_url((int) $image, 'full') ?: '';
        $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
    } elseif (is_string($image)) {
        $url = $image;
    }
    return [$url, $alt !== '' ? $alt : (string) $fallback_alt];
};

[$site_heading_image_url, $site_heading_image_alt] = $site_image_data($site_heading_image);
?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>" class="custom-block bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> block-image-grid <?php echo esc_attr($site_parallax_class) ?>">

<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image']);
}
?>


    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">
    <?php if (!empty($site_heading_image_url)): ?>
        <div class="image-wrapper d-flex align-center justify-center">
            <figure>
                <img src="<?php echo esc_url($site_heading_image_url); ?>" alt="<?php echo esc_attr($site_heading_image_alt); ?>">
            </figure>
        </div>

        <?php endif;
         if (!empty($site_content_rows)): ?>
        <div class="image-grid d-flex flex-direction-row flex-wrap">
   
                <?php foreach ((array) $site_content_rows as $site_row): ?>
                    <?php
                    $site_image_caption = $site_row['caption'] ?? '';
                    [$site_image, $site_image_alt] = $site_image_data($site_row['image'] ?? '', $site_image_caption);
                    ?>
                    <?php if ($site_image): ?>
                        <figure class="grid-item">
                            <img src="<?php echo esc_url($site_image); ?>" alt="<?php echo esc_attr($site_image_alt); ?>">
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
