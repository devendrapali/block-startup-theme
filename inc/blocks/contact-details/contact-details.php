<?php
/**
 * Block Name: Contact Details
 * Description: Contact information list alongside a form.
 * Block Keywords: contact, form, details, address
 * Script Dependencies: jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// === Block Options ===
$site_opts = site_render_block_options($block, 'site_contact_details');

// Style
if (!empty($site_opts['style'])) {
  site_add_block_style($site_opts['style']);
}

// Parallax class
$site_parallax_class = !empty($site_opts['parallax_enabled']) ? 'bg-parallax' : '';

// === ACF Fields ===
$site_heading        = get_field('heading');
$site_sub_heading    = get_field('sub_heading');
$site_form_shortcode = get_field('gravity_form');
?>

<section id="<?php echo esc_attr($site_opts['id'] ?? ''); ?>"
  class="custom-block block-contact-details d-flex d-pt-200 d-pb-200 <?php echo esc_attr($site_parallax_class); ?>">

  <?php
  // Add parallax
  if (!empty($site_opts['parallax_enabled'])) {
    site_add_block_parallax(
      $site_opts['parallax_image'],
      $site_opts['parallax_position'] ?? 'center'
    );
  }
  ?>

  <div class="content-wrap wrap <?php echo esc_attr($site_opts['class'] ?? '') ?>">
    <div class="d-flex flex-direction-row two-col">

      <div class="hero-title d-flex flex-direction-column">

        <?php if ($site_heading || $site_sub_heading): ?>
        <div class="title-wrapper">
          <?php if ($site_heading): ?>
          <h3 class="heading">
            <?php echo esc_html($site_heading); ?>
          </h3>
          <?php endif; ?>

          <?php if ($site_sub_heading): ?>
            <p><?php echo nl2br(esc_html($site_sub_heading)); ?></p>
          <?php endif; ?>
        </div>
        <?php endif; ?>


        <div class="title-content">

          <?php if (have_rows('details')): ?>
            <?php while (have_rows('details')):
              the_row();
              $site_detail_heading     = get_sub_field('heading');
              $site_detail_description = get_sub_field('description'); ?>
              <?php if ($site_detail_heading): ?>
              <p><?php echo esc_html($site_detail_heading); ?></p>
              <?php endif; ?>
              <?php if ($site_detail_description): ?>
              <h6><?php echo esc_html($site_detail_description); ?></h6>
              <?php endif; ?>
            <?php endwhile; ?>
          <?php endif; ?>

        </div>

        <div class="custom-social-links">
  <ul>
    <li>
      <a href="#" aria-label="<?php echo esc_attr__('YouTube', 'block-startup-theme'); ?>">
      <svg width="22" height="16" viewBox="0 0 22 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
<path d="M21.5174 2.54167C22 4.29167 22 8.04167 22 8.04167C22 8.04167 22 11.75 21.5174 13.5417C21.2761 14.5417 20.5119 15.2917 19.5868 15.5417C17.8574 16 11.0201 16 11.0201 16C11.0201 16 4.1426 16 2.41316 15.5417C1.48812 15.2917 0.723949 14.5417 0.482633 13.5417C0 11.75 0 8.04167 0 8.04167C0 8.04167 0 4.29167 0.482633 2.54167C0.723949 1.54167 1.48812 0.75 2.41316 0.5C4.1426 0 11.0201 0 11.0201 0C11.0201 0 17.8574 0 19.5868 0.5C20.5119 0.75 21.2761 1.54167 21.5174 2.54167ZM8.76782 11.4167L14.479 8.04167L8.76782 4.66667V11.4167Z" fill="#1F0D3C"/>
</svg>

      </a>
    </li>
    <li>
      <a href="#" aria-label="<?php echo esc_attr__('LinkedIn', 'block-startup-theme'); ?>">
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
<path d="M16.7143 0C17.3973 0 18 0.602679 18 1.32589V16.7143C18 17.4375 17.3973 18 16.7143 18H1.24554C0.5625 18 0 17.4375 0 16.7143V1.32589C0 0.602679 0.5625 0 1.24554 0H16.7143ZM5.42411 15.4286V6.87054H2.77232V15.4286H5.42411ZM4.09821 5.66518C4.94196 5.66518 5.625 4.98214 5.625 4.13839C5.625 3.29464 4.94196 2.57143 4.09821 2.57143C3.21429 2.57143 2.53125 3.29464 2.53125 4.13839C2.53125 4.98214 3.21429 5.66518 4.09821 5.66518ZM15.4286 15.4286V10.7277C15.4286 8.4375 14.9062 6.62946 12.2143 6.62946C10.9286 6.62946 10.0446 7.35268 9.68304 8.03571H9.64286V6.87054H7.11161V15.4286H9.76339V11.2098C9.76339 10.0848 9.96429 9 11.3705 9C12.7366 9 12.7366 10.2857 12.7366 11.25V15.4286H15.4286Z" fill="#1F0D3C"/>
</svg>

      </a>
    </li>
    <li>
      <a href="#" aria-label="<?php echo esc_attr__('Instagram', 'block-startup-theme'); ?>">
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
<path d="M9.02009 4.35938C11.5513 4.35938 13.6406 6.44866 13.6406 8.97991C13.6406 11.5513 11.5513 13.6004 9.02009 13.6004C6.44866 13.6004 4.39955 11.5513 4.39955 8.97991C4.39955 6.44866 6.44866 4.35938 9.02009 4.35938ZM9.02009 11.9933C10.6674 11.9933 11.9933 10.6674 11.9933 8.97991C11.9933 7.33259 10.6674 6.0067 9.02009 6.0067C7.33259 6.0067 6.0067 7.33259 6.0067 8.97991C6.0067 10.6674 7.37277 11.9933 9.02009 11.9933ZM14.8862 4.19866C14.8862 4.80134 14.404 5.28348 13.8013 5.28348C13.1987 5.28348 12.7165 4.80134 12.7165 4.19866C12.7165 3.59598 13.1987 3.11384 13.8013 3.11384C14.404 3.11384 14.8862 3.59598 14.8862 4.19866ZM17.9397 5.28348C18.0201 6.77009 18.0201 11.2299 17.9397 12.7165C17.8594 14.1629 17.5379 15.4085 16.4933 16.4933C15.4487 17.5379 14.1629 17.8594 12.7165 17.9397C11.2299 18.0201 6.77009 18.0201 5.28348 17.9397C3.83705 17.8594 2.59152 17.5379 1.5067 16.4933C0.462054 15.4085 0.140625 14.1629 0.0602679 12.7165C-0.0200893 11.2299 -0.0200893 6.77009 0.0602679 5.28348C0.140625 3.83705 0.462054 2.55134 1.5067 1.5067C2.59152 0.462054 3.83705 0.140625 5.28348 0.0602679C6.77009 -0.0200893 11.2299 -0.0200893 12.7165 0.0602679C14.1629 0.140625 15.4487 0.462054 16.4933 1.5067C17.5379 2.55134 17.8594 3.83705 17.9397 5.28348ZM16.0112 14.2835C16.4933 13.1183 16.3728 10.3058 16.3728 8.97991C16.3728 7.6942 16.4933 4.8817 16.0112 3.67634C15.6897 2.91295 15.0871 2.27009 14.3237 1.98884C13.1183 1.5067 10.3058 1.62723 9.02009 1.62723C7.6942 1.62723 4.8817 1.5067 3.71652 1.98884C2.91295 2.31027 2.31027 2.91295 1.98884 3.67634C1.5067 4.8817 1.62723 7.6942 1.62723 8.97991C1.62723 10.3058 1.5067 13.1183 1.98884 14.2835C2.31027 15.0871 2.91295 15.6897 3.71652 16.0112C4.8817 16.4933 7.6942 16.3728 9.02009 16.3728C10.3058 16.3728 13.1183 16.4933 14.3237 16.0112C15.0871 15.6897 15.7299 15.0871 16.0112 14.2835Z" fill="#1F0D3C"/>
</svg>

      </a>
    </li>
  </ul>
</div>

      </div>

      <div class="card-block light-bg inquiry-form contact-form">

        <?php
        if ($site_form_shortcode) {
          echo do_shortcode($site_form_shortcode);
        }
        ?>

      </div>

    </div>
  </div>
</section>