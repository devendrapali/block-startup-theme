<?php
/**
 * Block Name: CTA – One Column
 * Description: Single column call to action with heading, description and link.
 * Block Keywords: cta, one column, call to action
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_cta_one_column');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-cta-one-column d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?>">
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?>">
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
        // Replace the {logo} placeholder with the site's custom logo (or the site name if no logo is set).
        if (strpos($site_heading, '{logo}') !== false) {
            $site_logo_id  = (int) get_theme_mod('custom_logo');
            $site_logo_url = $site_logo_id ? wp_get_attachment_image_url($site_logo_id, 'full') : '';
            $site_logo_html = $site_logo_url
                ? '<img class="content-logo-image" src="' . esc_url($site_logo_url) . '" alt="' . esc_attr(get_bloginfo('name')) . '">'
                : esc_html(get_bloginfo('name'));
            $site_heading = str_replace('{logo}', $site_logo_html, $site_heading);
        }
        echo wp_kses_post($site_heading);
    ?>
    </h2>
    <?php endif; 
if ($site_description): ?>

    <div class="site-sub-heading">
        <p><?php echo esc_html($site_description); ?></p>
    </div>

    <?php endif; ?>

    <?php if (is_array($read_more) && !empty($read_more['url'])):
        $read_more_target = !empty($read_more['target']) ? $read_more['target'] : '_self';
        $read_more_title  = !empty($read_more['title']) ? $read_more['title'] : __('Read more', 'block-startup-theme');
    ?>
        <div class="cta-buttons">
            <?php echo site_button(['link' => ['url' => $read_more['url'], 'target' => $read_more_target], 'label' => $read_more_title]); ?>
        </div>
    <?php endif; ?>

</div>

    </div>
</section>