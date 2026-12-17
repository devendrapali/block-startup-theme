<?php
/**
 * Testimonial Block Template.
 */
// Get block options (id, class, style, parallax, opts)
$site_block_opts = site_render_block_options($block, 'site_testimonial');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// 1. Get ACF Fields
$description = get_field('description');
$name        = get_field('name');
$role        = get_field('role');

// CHECK: If all fields are empty, stop rendering here.
if ( empty($description) && empty($name) && empty($role) ) {
  return;
}

// 2. Setup Block ID and Classes
// Use the "HTML Anchor" from block settings if set, otherwise default to 'site_testimonial'
$block_id = !empty($block['anchor']) ? $block['anchor'] : 'site_testimonial';

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>
<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-testimonial d-flex flex-wrap flex-direction-row bg-none d-mt-0  
            bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">

            <?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

  <div class="content-wrap wrap  d-flex flex-direction-row d-gap-180">
    <div class="card-block card-testimonial primary-bg">
      <div class="testimonial-content">
        
        <?php if ($description): ?>
            <h5><?php echo esc_html($description); ?></h5>
        <?php endif; ?>

        <ul>
          <?php if ($name): ?>
            <li>
                <p><?php echo esc_html($name); ?></p>
            </li>
          <?php endif; ?>

          <?php if ($role): ?>
            <li> 
                <p><?php echo esc_html($role); ?></p>
            </li>
          <?php endif; ?>
        </ul>

      </div>
    </div>
  </div>
</section>

