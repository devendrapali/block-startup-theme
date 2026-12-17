<?php
/**
 * Block Name: Hero Banner – Image & Colour
 * Description: Hero banner with heading and description over an image or colour background.
 * Block Keywords: hero, banner, image, colour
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
$site_heading = get_field('heading');
$site_description = get_field('description');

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
        <p><?php echo esc_html($site_description); ?></p>
      <?php endif; ?>
    </div>

    </div>
</section>
