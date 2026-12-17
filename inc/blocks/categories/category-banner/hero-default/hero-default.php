<?php
/**
 * Block Name: Hero Banner – Default
 * Description: Homepage hero with a large multi-line heading and optional search bar.
 * Block Keywords: hero, banner, home
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
$site_heading_raw  = get_field('heading') ?: '';
$site_heading_raw  = preg_replace('/<\/?p>/', '', $site_heading_raw);
$lines = preg_split('/<br\s*\/?>|\r\n|\r|\n/', $site_heading_raw);

// Optional global options
$site_block_opts = site_render_block_options($block, 'site_hero_default');
if ( ! empty( $site_block_opts['style'] ) ) {
    site_add_block_style( $site_block_opts['style'] );
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// Allowed HTML in the heading: <br> and <i>.
$allowed_html_tags = array(
    'br' => array(),
    'i'  => array(),
);

/*
 * Split the heading around the optional {product_searchbar} placeholder:
 * - lines before the placeholder (plus text before it on the same line) form the heading,
 * - text after the placeholder on the same line becomes the label beside the search form,
 * - any later lines are appended to the heading.
 */
$site_before_lines = [];
$site_after_lines  = [];
$site_after_output = '';
$site_searchbar_found = false;

foreach ((array) $lines as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }

    if (!$site_searchbar_found && strpos($line, '{product_searchbar}') !== false) {
        $site_searchbar_found = true;
        [$before_placeholder, $after] = explode('{product_searchbar}', $line, 2) + [null, null];
        if (trim((string) $before_placeholder) !== '') {
            $site_before_lines[] = trim($before_placeholder);
        }
        $site_after_output = trim(wp_kses((string) $after, $allowed_html_tags));
        continue;
    }

    if ($site_searchbar_found) {
        $site_after_lines[] = $line;
    } else {
        $site_before_lines[] = $line;
    }
}

$site_before_output = wp_kses(implode('<br>', $site_before_lines), $allowed_html_tags);
// Strip any trailing <br> tags.
$site_before_output = preg_replace('#(<br\s*/?>\s*)+$#i', '', $site_before_output);
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-hero-banner bottom-curve curve-up curve-bg-light d-flex linear-gradient d-pb-90 m-pb-40 bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
}
?>
    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">
        <?php if ($site_before_output !== '' || $site_after_output !== '' || !empty($site_after_lines)) : ?>
        <h1 class="heading">
            <?php if ($site_searchbar_found) : ?>
                <span class="banner-text-before">
                    <?php echo $site_before_output; // Sanitised with wp_kses above. ?>
                    <?php if ($site_after_output !== '') : ?>
                        <i class="banner-mobile-text"><?php echo $site_after_output; // Sanitised with wp_kses above. ?></i>
                    <?php endif; ?>
                </span>
            <?php else : ?>
                <?php echo $site_before_output; // Sanitised with wp_kses above. ?>
            <?php endif; ?>
        </h1>
        <?php endif; ?>

        <?php if ($site_searchbar_found) : ?>
            <div class="form-with-text d-flex align-left gap-60">
                <?php echo site_render_product_search_form(); // Helper escapes its own output. ?>
                <?php if ($site_after_output !== '') : ?>
                    <span class="form-label heading"><?php echo $site_after_output; ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($site_after_lines)) : ?>
            <p class="heading banner-text-after">
                <?php foreach ($site_after_lines as $site_line) : ?>
                    <span><?php echo wp_kses($site_line, $allowed_html_tags); ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
    </div>
</section>
