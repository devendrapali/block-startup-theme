<?php
/**
 * Block Name: Post Grid
 * Description: Grid of post cards (image, term badge, date, reading time, excerpt, read more) from the latest posts of any post type, posts related to the current post, or hand-picked content.
 * Block Keywords: posts, grid, news, blog, cards, latest, articles, related posts, related, similar, more posts
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

require_once dirname(__DIR__) . '/post-blocks-setup.php';

if (!function_exists('site_post_grid_related_tax_query')) {
    /**
     * Tax query for posts that share terms with a post: its categories for posts,
     * otherwise the terms of its post type's first public taxonomy that has any.
     *
     * @param int $post_id Current post.
     * @return array Empty when the post has no terms to relate by.
     */
    function site_post_grid_related_tax_query($post_id)
    {
        $post = get_post($post_id);
        if (!$post) {
            return [];
        }
        $taxonomies = get_object_taxonomies($post->post_type, 'objects');
        if (isset($taxonomies['category'])) {
            $taxonomies = ['category' => $taxonomies['category']] + $taxonomies;
        }
        foreach ($taxonomies as $tax) {
            if (!$tax->public || $tax->name === 'post_format') {
                continue;
            }
            $ids = wp_get_object_terms($post->ID, $tax->name, ['fields' => 'ids']);
            if (!is_wp_error($ids) && $ids) {
                return [['taxonomy' => $tax->name, 'field' => 'term_id', 'terms' => array_map('intval', $ids)]];
            }
        }
        return [];
    }
}

$site_block_opts = site_render_block_options($block, 'site_post_grid');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_scheme    = site_scheme_class(get_field('color_scheme') ?: 'light');
$site_columns   = (int) (get_field('columns') ?: 3);
$site_columns   = in_array($site_columns, [2, 3, 4], true) ? $site_columns : 3;
$site_source    = get_field('source');
$site_source    = in_array($site_source, ['manual', 'related'], true) ? $site_source : 'latest';
$site_current   = site_post_blocks_current_id($post_id ?? 0);
$site_show      = [
    'image'   => (bool) get_field('show_image'),
    'badge'   => (bool) get_field('show_badge'),
    'date'    => (bool) get_field('show_date'),
    'time'    => (bool) get_field('show_read_time'),
    'excerpt' => (bool) get_field('show_excerpt'),
    'more'    => (bool) get_field('show_read_more'),
];
$site_more_label = (string) (get_field('read_more_label') ?: __('Read more', 'block-startup-theme'));

$site_args = [
    'post_status'         => 'publish',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
    'post__not_in'        => $site_current ? [$site_current] : [],
];

if ($site_source === 'manual') {
    $site_ids = array_filter(array_map('absint', (array) (get_field('posts') ?: [])));
    $site_ids = array_values(array_diff($site_ids, [$site_current]));
    $site_args += [
        'post_type'      => 'any',
        'post__in'       => $site_ids ?: [0],
        'orderby'        => 'post__in',
        'posts_per_page' => count($site_ids) ?: 1,
    ];
} else {
    $site_orderby = sanitize_key((string) (get_field('orderby') ?: 'date'));
    if (!in_array($site_orderby, ['date', 'modified', 'title', 'rand', 'menu_order', 'comment_count'], true)) {
        $site_orderby = 'date';
    }
    $site_args += [
        'posts_per_page' => max(1, min(24, (int) (get_field('number') ?: 3))),
        'orderby'        => $site_orderby,
        'order'          => strtoupper((string) get_field('order')) === 'ASC' ? 'ASC' : 'DESC',
    ];

    $site_related_query = [];
    if ($site_source === 'related') {
        // Same post type as the post being viewed, sharing its terms. A context without
        // a current post (archive, editor preview of a template) falls back to latest posts.
        $site_type = $site_current ? get_post_type($site_current) : '';
        $site_related_query = $site_current ? site_post_grid_related_tax_query($site_current) : [];
    } else {
        $site_type = sanitize_key((string) (get_field('post_type') ?: 'post'));
    }
    if (!$site_type || !array_key_exists($site_type, site_post_blocks_post_types())) {
        $site_type = 'post';
    }
    $site_args['post_type'] = $site_type;

    if ($site_source === 'latest') {
        $site_tax_query = [];
        foreach (site_post_blocks_parse_terms(get_field('terms')) as $site_tax => $site_term_ids) {
            if (is_object_in_taxonomy($site_type, $site_tax)) {
                $site_tax_query[] = ['taxonomy' => $site_tax, 'field' => 'term_id', 'terms' => $site_term_ids];
            }
        }
        if ($site_tax_query) {
            $site_args['tax_query'] = array_merge(['relation' => 'OR'], $site_tax_query);
        }
    } elseif ($site_related_query) {
        $site_related = new WP_Query($site_args + ['tax_query' => $site_related_query]);
        // Nothing related: keep $site_args as they are, which lists the latest posts of the type.
        if ($site_related->have_posts()) {
            $site_args['tax_query'] = $site_related_query;
        }
    }
}

$site_query = new WP_Query($site_args);

if (!$site_query->have_posts()) {
    if (!empty($is_preview)) {
        echo '<p class="block-post-grid__notice">' . esc_html__('Post Grid: no published posts match these settings yet.', 'block-startup-theme') . '</p>';
    }
    return;
}

$site_button = get_field('button');
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-post-grid <?php echo esc_attr($site_scheme); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <?php
        echo site_section_head([
            'eyebrow'    => (string) get_field('eyebrow'),
            'heading'    => (string) get_field('heading'),
            'desc'       => (string) get_field('description'),
            'link'       => get_field('header_link'),
            'link_style' => 'outline',
        ]);
        ?>

        <div class="grid-cols grid-cols--<?php echo esc_attr($site_columns); ?>">
            <?php while ($site_query->have_posts()) :
                $site_query->the_post();
                $site_term  = $site_show['badge'] ? site_post_blocks_first_term(get_the_ID()) : null;
                $site_thumb = $site_show['image'] && has_post_thumbnail() ? get_the_post_thumbnail(null, 'medium_large', ['loading' => 'lazy', 'alt' => '']) : '';
                $site_media = $site_show['image'];
                ?>
                <article class="ui-card post-card">
                    <?php if ($site_media) : ?>
                        <figure class="post-card__media">
                            <?php echo $site_thumb; // phpcs:ignore WordPress.Security.EscapeOutput -- core image HTML. ?>
                            <?php if ($site_term) : ?>
                                <span class="post-card__badge"><?php echo esc_html($site_term->name); ?></span>
                            <?php endif; ?>
                        </figure>
                    <?php endif; ?>

                    <div class="post-card__body">
                        <?php if (($site_term && !$site_media) || $site_show['date'] || $site_show['time']) : ?>
                            <p class="ui-card__meta post-card__meta">
                                <?php if ($site_term && !$site_media) : ?>
                                    <span class="tag"><?php echo esc_html($site_term->name); ?></span>
                                <?php endif; ?>
                                <?php if ($site_show['date']) : ?>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                <?php endif; ?>
                                <?php if ($site_show['time']) :
                                    $site_minutes = function_exists('get_reading_time')
                                        ? (int) get_reading_time(get_the_ID())
                                        : (int) ceil(str_word_count(wp_strip_all_tags(get_post_field('post_content', get_the_ID()))) / 200); ?>
                                    <span class="post-card__read-time"><?php echo esc_html(sprintf(_n('%d min read', '%d min read', max(1, $site_minutes), 'block-startup-theme'), max(1, $site_minutes))); ?></span>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                        <h3 class="ui-card__title post-card__title">
                            <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title() ?: __('(no title)', 'block-startup-theme')); ?></a>
                        </h3>

                        <?php if ($site_show['excerpt']) :
                            $site_excerpt = site_post_blocks_excerpt(get_the_ID());
                            if ($site_excerpt !== '') : ?>
                                <p class="post-card__excerpt"><?php echo esc_html($site_excerpt); ?></p>
                            <?php endif;
                        endif; ?>

                        <?php if ($site_show['more']) : ?>
                            <div class="post-card__more">
                                <?php echo site_button([
                                    'link'      => get_permalink(),
                                    'label'     => $site_more_label,
                                    'variation' => 'text-link',
                                    'attrs'     => ['tabindex' => '-1', 'aria-hidden' => 'true'],
                                ]); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile;
            wp_reset_postdata(); ?>
        </div>

        <?php if (site_has_link($site_button)) : ?>
            <div class="post-grid__more">
                <?php echo site_button(['link' => $site_button, 'variation' => get_field('button_style') ?: 'outline']); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
