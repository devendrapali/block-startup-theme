<?php
/**
 * Block Name: Curved Slider
 * Description: Slides arranged on a rotating wheel with heading, text and link.
 * Block Keywords: slider, carousel, curved, wheel
 * Script Dependencies: gsap
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
 $site_heading        = get_field('heading');
 $site_sub_heading    = get_field('sub_heading');
 $site_slider_group   = get_field('manage_slider');
 $site_slides         = (is_array($site_slider_group) && is_array($site_slider_group['manage_slider'] ?? null)) ? $site_slider_group['manage_slider'] : [];
 
 // Optional global options (spacing, background, parallax, etc.)
 $site_block_opts = site_render_block_options($block, 'site_curved_slider');
 if (!empty($site_block_opts['style'])) {
     site_add_block_style($site_block_opts['style']);
 }
 $site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
 ?>
 
 <div class="site-curved-section"></div>
 
 <section id="<?php echo esc_attr($site_block_opts['id'] ?? '') ?>"
     class="custom-block block-curved-slider slider-section <?php echo esc_attr($site_parallax_class) ?>">
 
     <?php 
     // Optional parallax image
     if (!empty($site_block_opts['parallax_enabled'])) {
         site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
     }
     ?>
       <div class="curved-header">
  </div>
 

 
     <div class="wheel">
         <?php if (!empty($site_slides)): ?>
             <?php foreach ($site_slides as $slide): 
                 $slide_heading      = $slide['heading'] ?? '';
                 $slide_description  = $slide['description'] ?? '';
                 $slide_image_field  = $slide['image'] ?? '';
                 $slide_link_field   = is_array($slide['cta_link'] ?? null) ? $slide['cta_link'] : [];
                 $slide_link         = $slide_link_field['url'] ?? '';
                 $slide_link_target  = !empty($slide_link_field['target']) ? $slide_link_field['target'] : '_self';
                 $slide_link_label   = !empty($slide_link_field['title']) ? $slide_link_field['title'] : ($slide_heading ?: __('Read more', 'block-startup-theme'));

                 // Image field returns an array; also accept an attachment ID or URL.
                 $slide_image = '';
                 $slide_alt   = '';
                 if (is_array($slide_image_field)) {
                     $slide_image = $slide_image_field['url'] ?? '';
                     $slide_alt   = $slide_image_field['alt'] ?? '';
                 } elseif (is_numeric($slide_image_field)) {
                     $slide_image = wp_get_attachment_image_url((int) $slide_image_field, 'large') ?: '';
                     $slide_alt   = get_post_meta((int) $slide_image_field, '_wp_attachment_image_alt', true);
                 } elseif (is_string($slide_image_field)) {
                     $slide_image = $slide_image_field;
                 }
                 if (!$slide_alt) {
                     $slide_alt = $slide_heading;
                 }
             ?>
                 <div class="wheel__card">
                     <?php if ($slide_image): ?>
                         <img src="<?php echo esc_url($slide_image); ?>" alt="<?php echo esc_attr($slide_alt); ?>">
                     <?php endif; ?>
 
                     <div class="wheel-content-wrapper">
                     <?php if ($slide_link): ?>
                         <div class="wheel-link-button">
                             
                                 <a href="<?php echo esc_url($slide_link); ?>" target="<?php echo esc_attr($slide_link_target); ?>"<?php echo $slide_link_target === '_blank' ? ' rel="noopener noreferrer"' : ''; ?> aria-label="<?php echo esc_attr($slide_link_label); ?>">
                                     <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                         <path d="M9.88288 5.24136L5.24261 9.88285C5.10876 10.0391 4.88567 10.0391 4.75181 9.88285C4.68489 9.8159 4.64027 9.72664 4.64027 9.63738C4.64027 9.54812 4.68489 9.45887 4.75181 9.39192L8.76743 5.35293H0.356944C0.156163 5.35293 0 5.19673 0 4.9959C0 4.79506 0.156163 4.63886 0.356944 4.63886H8.76743L4.75181 0.599872C4.59565 0.465983 4.59565 0.242834 4.75181 0.108945C4.90798 -0.0249437 5.10876 -0.0472586 5.24261 0.108945L9.88288 4.75043C10.039 4.88432 10.039 5.10747 9.88288 5.24136Z" fill="white"></path>
                                     </svg>
                                 </a>
                             
                         </div>
                         <?php endif; ?>
                         <div class="wheel-content">
                             <?php if ($slide_heading): ?>
                                 <h5><?php echo esc_html($slide_heading); ?></h5>
                             <?php endif; ?>
                             <?php if ($slide_description): ?>
                                 <p><?php echo esc_html($slide_description); ?></p>
                             <?php endif; ?>
                         </div>
                     </div>
                 </div>
             <?php endforeach; ?>
         <?php elseif (!empty($is_preview)): ?>
             <p><?php echo esc_html__('No slides found. Add slides in the block settings.', 'block-startup-theme'); ?></p>
         <?php endif; ?>
     </div>



     <div class="curved-main-content primary-bg">
    <div class="wheel-controls">
      <button type="button" class="wheel-btn prev" aria-label="<?php echo esc_attr__('Previous slide', 'block-startup-theme'); ?>">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#1F0D3C"/>
      </svg>

      </button>
      <button type="button" class="wheel-btn next" aria-label="<?php echo esc_attr__('Next slide', 'block-startup-theme'); ?>">
      <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
          <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="#1F0D3C"/>
        </svg>

      </button>
    </div>
    <?php if ($site_heading): ?>
             <h3><?php echo esc_html($site_heading); ?></h3>
         <?php endif; ?>
         <?php if ($site_sub_heading): ?>
             <p><?php echo esc_html($site_sub_heading); ?></p>
         <?php endif; ?>
  </div>



 </section>
 <div class="site-curved-section-bottom"></div>

