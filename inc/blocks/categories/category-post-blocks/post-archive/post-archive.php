<?php
/**
 * Block Name: Post Archive
 * Description: Grid of posts with category filter and load more.
 * Block Keywords: posts, archive, blog, load more
 * Script Dependencies: jquery
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_post_archive');

if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// Shared card markup + AJAX handler (normally loaded from functions.php).
if (!function_exists('site_render_post_archive_card')) {
    require_once get_template_directory() . '/inc/ajax-load-more.php';
}

$site_per_page = 6; // Posts per page (initial load and each "load more").

// AJAX config for post-archive.js (output once per page).
if (!did_action('site_post_archive_ajax_config')) {
    wp_add_inline_script(
        'block-post-archive',
        'window.site_ajax = ' . wp_json_encode([
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('site_load_more'),
        ]) . ';',
        'before'
    );
    do_action('site_post_archive_ajax_config');
}

$site_excluded_slugs = ['uncategorized', 'unauthorized'];

$initial_category_slug = isset($_GET['category']) ? sanitize_title(wp_unslash($_GET['category'])) : 'all';

$site_categories = get_categories([
    'taxonomy'   => 'category',
    'hide_empty' => false,
]);

// Valid filter categories (excluding uncategorised), sorted by name.
$site_filter_categories = [];
foreach ((array) $site_categories as $site_cat) {
    if (in_array($site_cat->slug, $site_excluded_slugs, true)) {
        continue;
    }
    $site_filter_categories[$site_cat->slug] = $site_cat;
}
uasort($site_filter_categories, function ($a, $b) {
    return strcasecmp($a->name, $b->name);
});

if ($initial_category_slug !== 'all' && !isset($site_filter_categories[$initial_category_slug])) {
    $initial_category_slug = 'all';
}

// Initial query
$site_args = [
    'post_type'           => 'post',
    'posts_per_page'      => $site_per_page,
    'post_status'         => 'publish',
    'ignore_sticky_posts' => true,
];
if ($initial_category_slug !== 'all') {
    $site_args['category_name'] = $initial_category_slug;
}
$site_query = new WP_Query($site_args);

$site_filter_id = $site_block_opts['id'] . '-posts';
?>

<section id="<?php echo esc_attr($site_block_opts['id']) ?>" class="custom-block block-post-archive d-no-margin bg-<?php echo esc_attr($site_block_opts['opts']['background']) ?> <?php echo esc_attr($site_parallax_class) ?>" data-per-page="<?php echo esc_attr($site_per_page); ?>" data-category="<?php echo esc_attr($initial_category_slug); ?>">
<?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
    }
?>
<div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class']) ?>">

    <div class="post-filter">
        <ul class="site-filter-list d-flex flex-wrap flex-direction-row align-center d-gap-20">
            <li class="<?php echo $initial_category_slug === 'all' ? 'active' : ''; ?>" data-category="all">
                <button type="button" class="filter-button" aria-pressed="<?php echo $initial_category_slug === 'all' ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($site_filter_id); ?>"><span><?php esc_html_e('All posts', 'block-startup-theme'); ?></span></button>
            </li>
            <?php foreach ($site_filter_categories as $site_cat) :
                $site_is_active = $site_cat->slug === $initial_category_slug; ?>
                <li class="<?php echo $site_is_active ? 'active' : ''; ?>" data-category="<?php echo esc_attr($site_cat->slug); ?>">
                    <button type="button" class="filter-button" aria-pressed="<?php echo $site_is_active ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($site_filter_id); ?>"><span><?php echo esc_html(ucfirst(strtolower($site_cat->name))); ?></span></button>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

<div class="post-container">
    <div id="<?php echo esc_attr($site_filter_id); ?>" class="post-archive-wrapper narrow-large card-grid d-flex flex-direction-row flex-wrap d-gap-30 d-mb-100 m-mb-50" aria-live="polite">
        <?php
        while ($site_query->have_posts()) {
            $site_query->the_post();
            echo site_render_post_archive_card(); // Escaped inside the function.
        }
        wp_reset_postdata();
        ?>
    </div>

    <div class="post-pagination d-flex flex-direction-column flex-wrap d-gap-30 align-center">
        <div class="pagination-results d-flex flex-direction-column flex-wrap d-gap-30 align-center">
            <p data-total="<?php echo esc_attr((int) $site_query->found_posts); ?>" data-count="<?php echo esc_attr((int) $site_query->post_count); ?>">
                <?php
                /* translators: 1: number of posts shown, 2: total posts */
                echo esc_html(sprintf(__('Showing %1$d of %2$d results', 'block-startup-theme'), (int) $site_query->post_count, (int) $site_query->found_posts));
                ?>
            </p>
            <span class="progress-bar radius-200">
                <span class="bar-line"></span>
            </span>
        </div>
        <div class="btn-group d-flex flex-wrap">
            <a class="btn js-load-more" href="#" role="button"<?php echo $site_query->max_num_pages > 1 ? '' : ' style="display:none;"'; ?>><?php esc_html_e('Load more', 'block-startup-theme'); ?></a>
            <a class="btn btn-secondary" href="#top"><?php esc_html_e('Back to top', 'block-startup-theme'); ?></a>
        </div>
    </div>
</div>
    </div>
</section>
