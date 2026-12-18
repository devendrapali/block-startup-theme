<?php
/**
 * Block Name: Banner – Hero
 * Description: Home page hero with a badge, large multi-line heading, lead, site search with post type pills, popular searches and two stats. Split layout puts the text beside an image collage; Background layout puts it over a full background image with an overlay.
 * Block Keywords: hero, banner, search, home, homepage, collage, stats, default, background, image, full width, main banner
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_hero_search');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_layout      = get_field('layout') === 'background' ? 'background' : 'split';
$site_overlay     = (string) get_field('overlay');
$site_overlay     = in_array($site_overlay, ['none', 'light', 'medium', 'strong'], true) ? $site_overlay : 'medium';
$site_badge       = (string) get_field('badge_text');
$site_heading     = (string) get_field('heading');
$site_lead        = (string) get_field('lead');
$site_show_search = (bool) get_field('show_search');
$site_popular_lbl = (string) get_field('popular_label');
$site_popular     = get_field('popular_links') ?: [];
$site_main_img    = get_field('main_image');
$site_inset_img   = get_field('inset_image');
$site_stats       = array_slice(get_field('stats') ?: [], 0, 2);
$site_scheme      = site_scheme_class(get_field('color_scheme') ?: 'tint');

// Scope rows for site_search_form(); "all" means no post type filter.
$site_scopes = [];
foreach ((get_field('search_scopes') ?: []) as $site_row) {
    $site_type     = (string) ($site_row['post_type'] ?? '');
    $site_scopes[] = [
        'label'     => (string) ($site_row['label'] ?? ''),
        'post_type' => $site_type === 'all' ? '' : $site_type,
    ];
}

$site_popular = array_filter($site_popular, function ($row) {
    return site_has_link($row['link'] ?? null);
});
$site_stats = array_filter($site_stats, function ($row) {
    return ($row['number'] ?? '') !== '' || ($row['label'] ?? '') !== '';
});

// Line breaks typed in the heading become <br>.
$site_heading = trim(preg_replace('/\r\n|\r|\n/', '<br>', trim(preg_replace('#</?p>#i', '', $site_heading))));

// Optional {search} placeholder (also the old {product_searchbar}): heading before it,
// the search form in its place, and any text after it in heading size below the form.
$site_after_text = '';
$site_inline_search = false;
if (preg_match('/\{(?:search|product_searchbar)\}/', $site_heading)) {
    $site_inline_search = true;
    [$site_heading, $site_after_text] = preg_split('/\{(?:search|product_searchbar)\}/', $site_heading, 2) + ['', ''];
    $site_trim_br   = '#^(\s*<br\s*/?>\s*)+|(\s*<br\s*/?>\s*)+$#i';
    $site_heading    = trim(preg_replace($site_trim_br, '', $site_heading));
    $site_after_text = trim(preg_replace($site_trim_br, '', $site_after_text));
}

$site_search_html = '';
if ($site_show_search || $site_inline_search) {
    $site_search_html = site_search_form([
        'placeholder' => (string) get_field('search_placeholder') ?: __('Search…', 'block-startup-theme'),
        'scopes'      => $site_scopes,
        'class'       => 'hero-search__form',
    ]);
}

if ($site_layout === 'background') {
    // Block Options background image wins; otherwise the main image is the cover.
    $site_bg_opts   = $site_block_opts['opts'] ?? [];
    $site_opts_img  = ($site_bg_opts['background'] ?? '') === 'image' && !empty($site_bg_opts['background_image']);
    $site_cover_img = $site_opts_img ? null : $site_main_img;
    $site_has_image = $site_opts_img || $site_cover_img;
    $site_has_media = false;
} else {
    $site_has_image = false;
    $site_cover_img = null;
    $site_has_media = $site_main_img || $site_inset_img || $site_stats;
}

$site_classes = ['custom-block', 'block-hero-search', 'hero-search--' . $site_layout, $site_scheme];
if ($site_layout === 'background') {
    $site_classes[] = 'hero-search--overlay-' . $site_overlay;
    if ($site_has_image) {
        $site_classes[] = 'hero-search--has-image';
    }
}

$site_stats_html = '';
if ($site_stats) {
    ob_start(); ?>
    <div class="hero-search__stats<?php echo $site_layout === 'split' ? ' scheme-dark' : ''; ?>">
        <?php $site_i = 0;
        foreach ($site_stats as $site_row) :
            if ($site_i++ > 0) : ?>
                <span class="hero-search__stat-divider" aria-hidden="true"></span>
            <?php endif; ?>
            <div class="hero-search__stat">
                <?php if (($site_row['number'] ?? '') !== '') : ?>
                    <span class="hero-search__stat-num"><?php echo esc_html($site_row['number']); ?></span>
                <?php endif; ?>
                <?php if (($site_row['label'] ?? '') !== '') : ?>
                    <span class="hero-search__stat-label"><?php echo esc_html($site_row['label']); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php $site_stats_html = ob_get_clean();
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_classes))); ?>">
    <?php if ($site_cover_img) : ?>
        <div class="hero-search__cover" aria-hidden="true"><?php echo site_block_image($site_cover_img, 'full', ['loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '']); ?></div>
    <?php endif; ?>
    <?php if ($site_layout === 'background' && $site_overlay !== 'none') : ?>
        <span class="hero-search__overlay" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="hero-search__inner<?php echo $site_has_media ? '' : ' hero-search__inner--solo'; ?>">
            <div class="hero-search__content">
                <?php if ($site_badge !== '') : ?>
                    <span class="badge-pill"><?php echo esc_html($site_badge); ?></span>
                <?php endif; ?>

                <?php if ($site_heading !== '') : ?>
                    <h1 class="hero-search__title section-heading"><?php echo site_heading_html($site_heading); ?></h1>
                <?php endif; ?>

                <?php if ($site_lead !== '') : ?>
                    <p class="hero-search__lead section-lead"><?php echo esc_html($site_lead); ?></p>
                <?php endif; ?>

                <?php echo $site_search_html; // Built by site_search_form(), which escapes its output. ?>

                <?php if ($site_after_text !== '') : ?>
                    <p class="hero-search__after"><?php echo site_heading_html($site_after_text); ?></p>
                <?php endif; ?>

                <?php if ($site_popular) : ?>
                    <div class="hero-search__popular">
                        <?php if ($site_popular_lbl !== '') : ?>
                            <span class="hero-search__popular-label"><?php echo esc_html($site_popular_lbl); ?></span>
                        <?php endif; ?>
                        <?php foreach ($site_popular as $site_row) :
                            $site_link = $site_row['link']; ?>
                            <a class="chip" href="<?php echo esc_url($site_link['url']); ?>"<?php echo !empty($site_link['target']) ? ' target="' . esc_attr($site_link['target']) . '" rel="noopener"' : ''; ?>><?php echo esc_html($site_link['title'] ?: $site_link['url']); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($site_layout === 'background') {
                    echo $site_stats_html; // Escaped above.
                } ?>
            </div>

            <?php if ($site_has_media) : ?>
                <div class="hero-search__media">
                    <?php if ($site_main_img) : ?>
                        <figure class="hero-search__img hero-search__img--main"><?php echo site_block_image($site_main_img, 'large', ['loading' => 'eager', 'fetchpriority' => 'high']); ?></figure>
                    <?php endif; ?>
                    <?php if ($site_inset_img) : ?>
                        <figure class="hero-search__img hero-search__img--inset"><?php echo site_block_image($site_inset_img, 'medium_large'); ?></figure>
                    <?php endif; ?>
                    <?php echo $site_stats_html; // Escaped above. ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
