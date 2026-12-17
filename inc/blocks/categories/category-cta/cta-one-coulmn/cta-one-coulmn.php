<?php
/*
Block Name: CTA - One Column
Block Keywords: single, one column, cta text, column, site
*/

$site_block_opts = site_render_block_options($block, 'site_cta_one_column');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-cta-one-column d-flex flex-wrap flex-direction-row bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
<?php if (!empty($site_block_opts['parallax_enabled'])): 
          site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
   endif; ?>
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">
        <!--  Text Section -->
<?php 
        // Get ACF fields
$content_size = get_field('content_size'); // default, full_width, narrow, narrow_wide extra_narrow
$size_class = '';
if($content_size === 'extra_narrow') {
    $size_class = 'extra-narrow';
} elseif($content_size === 'narrow') {
    $size_class = 'narrow';
} elseif($content_size === 'narrow_wide') {
    $size_class = 'narrow-wide';
}
elseif($content_size === 'full_width') {
    $size_class = 'full-width';
}
$site_heading = get_field('heading');
$site_description = get_field('description');
$read_more = get_field('read_more'); // this is an array: url, title, target
?>

<div class="text-wrapper <?php echo esc_attr($size_class); ?> d-flex flex-direction-column d-mb-50 d-gap-40 m-mb-50">

<?php if ($site_heading): ?>

    <h2 class="section-title d-flex">
    <?php 
                        // Replace {logo} placeholder dynamically
                        $site_heading = str_replace('{logo}', '<img class="content-logo-image" src="/wp-content/uploads/2025/10/site-logo.svg" alt="content-logo-image">', $site_heading);
                        echo $site_heading;
                    ?>
    </h2>
    <?php endif; 
if ($site_description): ?>

    <div class="site-sub-heading">
        <p><?php echo esc_html($site_description); ?></p>
    </div>

    <?php endif; ?>

    <?php if($read_more && !empty($read_more['url'])): ?>
        <div class="cta-buttons">
            <a class="btn primary" href="<?php echo esc_url($read_more['url']); ?>" target="<?php echo esc_attr($read_more['target'] ?: '_self'); ?>">
                <span><?php echo esc_html($read_more['title']); ?></span>
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.8595 6.28963L6.29113 11.8594C6.13051 12.0469 5.8628 12.0469 5.70218 11.8594C5.62186 11.7791 5.56832 11.672 5.56832 11.5649C5.56832 11.4577 5.62186 11.3506 5.70218 11.2703L10.5209 6.42352H0.428332C0.187395 6.42352 0 6.23608 0 5.99508C0 5.75408 0.187395 5.56663 0.428332 5.56663H10.5209L5.70218 0.719846C5.51478 0.559179 5.51478 0.291401 5.70218 0.130734C5.88957 -0.0299325 6.13051 -0.0567103 6.29113 0.130734L11.8595 5.70052C12.0468 5.86119 12.0468 6.12896 11.8595 6.28963Z" fill="white"></path>
                </svg>
            </a>
        </div>
    <?php endif; ?>

</div>

    </div>
</section>