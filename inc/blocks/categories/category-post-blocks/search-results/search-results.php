<?php
/**
 * Block Name: Search Results
 * Description: WordPress search with a filter sidebar (content types and terms), sort, active filters and pagination. Works on any page; no search plugin needed.
 * Block Keywords: search, results, filter, facets, find
 *
 * Reads these GET parameters (all sanitised): s, post_type[] (or post_type),
 * terms[] (term slugs of the chosen taxonomy), orderby (relevance|date|title), paged.
 * It runs its own WP_Query; the page's main query is left alone
 * (post-blocks-setup.php keeps WordPress from treating ?s= as a site search on this page).
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

require_once dirname(__DIR__) . '/post-blocks-setup.php';

$site_block_opts = site_render_block_options($block, 'site_search_results');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if (!function_exists('site_search_results_url')) {
    /**
     * Results URL for a set of parameters (empty values dropped).
     *
     * @param string $base   Page URL.
     * @param array  $params s, post_type, terms, orderby, paged.
     * @return string
     */
    function site_search_results_url($base, $params)
    {
        $params = array_filter($params, function ($value) {
            return $value !== '' && $value !== [] && $value !== null && $value !== 1;
        });
        foreach (['post_type', 'terms'] as $key) {
            if (isset($params[$key])) {
                $params[$key] = array_values($params[$key]);
            }
        }
        return add_query_arg(urlencode_deep($params), $base);
    }
}

if (!function_exists('site_search_results_count')) {
    /**
     * Number of results for a query, without loading the posts.
     *
     * @param array $args WP_Query arguments.
     * @return int
     */
    function site_search_results_count($args)
    {
        $args['fields']         = 'ids';
        $args['posts_per_page'] = 1;
        $args['paged']          = 1;
        $args['no_found_rows']  = false;
        $args['orderby']        = 'none';
        $query = new WP_Query($args);
        return (int) $query->found_posts;
    }
}

/* ---------- Settings ---------- */
$site_all_types = site_post_blocks_post_types();
$site_types     = array_values(array_intersect((array) (get_field('post_types') ?: ['post', 'page']), array_keys($site_all_types)));
if (!$site_types) {
    $site_types = array_key_exists('post', $site_all_types) ? ['post'] : array_slice(array_keys($site_all_types), 0, 1);
}
$site_tax = sanitize_key((string) get_field('filter_taxonomy'));
if ($site_tax !== '' && !array_key_exists($site_tax, site_post_blocks_taxonomies())) {
    $site_tax = '';
}
$site_per_page = max(1, min(50, (int) (get_field('per_page') ?: 10)));
$site_empty    = (string) (get_field('empty_message') ?: __('Nothing matched your search. Try other words or remove a filter.', 'block-startup-theme'));
$site_heading  = (string) get_field('heading');
$site_current  = site_post_blocks_current_id($post_id ?? 0);
$site_base     = ($site_current && !is_search()) ? get_permalink($site_current) : home_url('/');

/* ---------- Request (sanitised) ---------- */
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- public search form.
$site_s = isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '';
$site_s = mb_substr(trim($site_s), 0, 200);

$site_sel_types = isset($_GET['post_type']) ? array_map('sanitize_key', (array) wp_unslash($_GET['post_type'])) : [];
$site_sel_types = array_values(array_intersect($site_types, $site_sel_types));

$site_sel_terms = [];
if ($site_tax !== '' && isset($_GET['terms'])) {
    foreach (array_map('sanitize_title', (array) wp_unslash($_GET['terms'])) as $site_slug) {
        $site_t = $site_slug !== '' ? get_term_by('slug', $site_slug, $site_tax) : false;
        if ($site_t && !in_array($site_t->slug, $site_sel_terms, true)) {
            $site_sel_terms[] = $site_t->slug;
        }
    }
}

$site_orderby = isset($_GET['orderby']) ? sanitize_key(wp_unslash($_GET['orderby'])) : '';
if (!in_array($site_orderby, ['relevance', 'date', 'title'], true)) {
    $site_orderby = $site_s !== '' ? 'relevance' : 'date';
}
if ($site_orderby === 'relevance' && $site_s === '') {
    $site_orderby = 'date';
}

$site_paged = isset($_GET['paged']) ? absint($_GET['paged']) : 0;
$site_paged = max(1, $site_paged ?: (int) get_query_var('paged'));
// phpcs:enable

$site_params = [
    's'         => $site_s,
    'post_type' => $site_sel_types,
    'terms'     => $site_sel_terms,
    // The default order (relevance with words, newest without) is left out of URLs.
    'orderby'   => $site_orderby === ($site_s !== '' ? 'relevance' : 'date') ? '' : $site_orderby,
];

/* ---------- Queries ---------- */
$site_base_args = [
    'post_status'         => 'publish',
    'ignore_sticky_posts' => true,
    'post__not_in'        => $site_current ? [$site_current] : [],
];
if ($site_s !== '') {
    $site_base_args['s'] = $site_s;
}
$site_tax_query = $site_sel_terms ? [[
    'taxonomy' => $site_tax,
    'field'    => 'slug',
    'terms'    => $site_sel_terms,
]] : [];

$site_args = $site_base_args + [
    'post_type'      => $site_sel_types ?: $site_types,
    'posts_per_page' => $site_per_page,
    'paged'          => $site_paged,
];
if ($site_tax_query) {
    $site_args['tax_query'] = $site_tax_query;
}
switch ($site_orderby) {
    case 'title':
        $site_args['orderby'] = 'title';
        $site_args['order']   = 'ASC';
        break;
    case 'relevance':
        $site_args['orderby'] = 'relevance';
        break;
    default:
        $site_args['orderby'] = 'date';
        $site_args['order']   = 'DESC';
}
$site_query = new WP_Query($site_args);

// Facet counts: each type with the current words and terms; each term with the current words and types.
$site_type_counts = [];
foreach ($site_types as $site_type) {
    $site_count_args = $site_base_args + ['post_type' => $site_type];
    if ($site_tax_query) {
        $site_count_args['tax_query'] = $site_tax_query;
    }
    $site_type_counts[$site_type] = site_search_results_count($site_count_args);
}

$site_term_groups = [];
if ($site_tax !== '') {
    $site_terms = get_terms(['taxonomy' => $site_tax, 'hide_empty' => true, 'number' => 60, 'orderby' => 'name']);
    if (!is_wp_error($site_terms) && $site_terms) {
        $site_children = [];
        foreach ($site_terms as $site_t) {
            $site_children[$site_t->parent][] = $site_t;
        }
        $site_count_for = function ($term) use ($site_base_args, $site_sel_types, $site_types, $site_tax) {
            return site_search_results_count($site_base_args + [
                'post_type' => $site_sel_types ?: $site_types,
                'tax_query' => [['taxonomy' => $site_tax, 'field' => 'term_id', 'terms' => $term->term_id]],
            ]);
        };
        // Top-level terms with children become their own group; the rest share one group.
        $site_loose = [];
        foreach ($site_children[0] ?? [] as $site_t) {
            if (!empty($site_children[$site_t->term_id])) {
                $site_items = [];
                foreach (array_merge([$site_t], $site_children[$site_t->term_id]) as $site_c) {
                    $site_items[] = ['term' => $site_c, 'count' => $site_count_for($site_c)];
                }
                $site_term_groups[] = ['label' => $site_t->name, 'items' => $site_items];
            } else {
                $site_loose[] = ['term' => $site_t, 'count' => $site_count_for($site_t)];
            }
        }
        if (empty($site_children[0])) {
            foreach ($site_terms as $site_t) {
                $site_loose[] = ['term' => $site_t, 'count' => $site_count_for($site_t)];
            }
        }
        if ($site_loose) {
            $site_tax_obj = get_taxonomy($site_tax);
            array_unshift($site_term_groups, ['label' => $site_tax_obj ? $site_tax_obj->labels->name : $site_tax, 'items' => $site_loose]);
        }
    }
}

/* ---------- Active filters ---------- */
$site_chips = [];
foreach ($site_sel_types as $site_type) {
    $site_chips[] = [
        'label' => $site_all_types[$site_type],
        'url'   => site_search_results_url($site_base, array_merge($site_params, ['post_type' => array_diff($site_sel_types, [$site_type])])),
    ];
}
foreach ($site_sel_terms as $site_slug) {
    $site_t       = get_term_by('slug', $site_slug, $site_tax);
    $site_chips[] = [
        'label' => $site_t ? $site_t->name : $site_slug,
        'url'   => site_search_results_url($site_base, array_merge($site_params, ['terms' => array_diff($site_sel_terms, [$site_slug])])),
    ];
}
$site_clear_url = site_search_results_url($site_base, ['s' => $site_s]);

$site_uid     = 'search-results-' . substr(md5($block['id'] ?? uniqid('', true)), 0, 6);
$site_total   = (int) $site_query->found_posts;
$site_sort    = [
    'relevance' => __('Relevance', 'block-startup-theme'),
    'date'      => __('Newest', 'block-startup-theme'),
    'title'     => __('A–Z', 'block-startup-theme'),
];
if ($site_s === '') {
    unset($site_sort['relevance']);
}

// site_search_form() prints get_search_query(); give it this block's words.
$site_search_value = function () use ($site_s) {
    return esc_attr($site_s);
};
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-search-results">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">

        <?php if ($site_heading !== '' || get_field('show_search_form')) : ?>
            <div class="search-results__head">
                <?php if ($site_heading !== '') : ?>
                    <h2 class="section-heading search-results__heading"><?php echo site_heading_html($site_heading); ?></h2>
                <?php endif; ?>
                <?php
                if (get_field('show_search_form')) {
                    add_filter('get_search_query', $site_search_value, 99);
                    echo site_search_form([
                        'action'      => $site_base,
                        'placeholder' => (string) (get_field('placeholder') ?: __('Search…', 'block-startup-theme')),
                        'class'       => 'search-results__search',
                    ]);
                    remove_filter('get_search_query', $site_search_value, 99);
                }
                ?>
            </div>
        <?php endif; ?>

        <form class="search-results__layout" method="get" action="<?php echo esc_url($site_base); ?>" data-search-results-form>
            <?php if ($site_s !== '') : ?>
                <input type="hidden" name="s" value="<?php echo esc_attr($site_s); ?>">
            <?php endif; ?>

            <div class="search-results__toggle">
                <?php echo site_button([
                    'label'     => __('Filter results', 'block-startup-theme'),
                    'variation' => 'outline',
                    'class'     => 'search-results__toggle-btn',
                    'attrs'     => ['aria-expanded' => 'false', 'aria-controls' => $site_uid . '-facets', 'data-facets-toggle' => true],
                ]); ?>
            </div>

            <aside class="facets" id="<?php echo esc_attr($site_uid); ?>-facets" aria-label="<?php esc_attr_e('Filter results', 'block-startup-theme'); ?>">
                <div class="facets__head">
                    <h2 class="facets__title"><?php esc_html_e('Filter results', 'block-startup-theme'); ?></h2>
                    <?php if ($site_chips) : ?>
                        <a class="facets__clear" href="<?php echo esc_url($site_clear_url); ?>"><?php esc_html_e('Clear all', 'block-startup-theme'); ?></a>
                    <?php endif; ?>
                </div>

                <?php if (count($site_types) > 1) : ?>
                    <details class="facet-group" open>
                        <summary><?php esc_html_e('Content type', 'block-startup-theme'); ?></summary>
                        <div class="facet-list">
                            <?php foreach ($site_types as $site_type) : ?>
                                <label class="facet">
                                    <input type="checkbox" name="post_type[]" value="<?php echo esc_attr($site_type); ?>" <?php checked(in_array($site_type, $site_sel_types, true)); ?> data-facet>
                                    <span><?php echo esc_html($site_all_types[$site_type]); ?></span>
                                    <span class="facet__count"><?php echo esc_html(number_format_i18n($site_type_counts[$site_type])); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endif; ?>

                <?php foreach ($site_term_groups as $site_gi => $site_group) :
                    $site_open = $site_gi === 0 || array_intersect($site_sel_terms, wp_list_pluck(wp_list_pluck($site_group['items'], 'term'), 'slug'));
                    ?>
                    <details class="facet-group" <?php echo $site_open ? 'open' : ''; ?>>
                        <summary><?php echo esc_html($site_group['label']); ?></summary>
                        <div class="facet-list">
                            <?php foreach ($site_group['items'] as $site_item) : ?>
                                <label class="facet">
                                    <input type="checkbox" name="terms[]" value="<?php echo esc_attr($site_item['term']->slug); ?>" <?php checked(in_array($site_item['term']->slug, $site_sel_terms, true)); ?> data-facet>
                                    <span><?php echo esc_html($site_item['term']->name); ?></span>
                                    <span class="facet__count"><?php echo esc_html(number_format_i18n($site_item['count'])); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php endforeach; ?>

                <div class="facets__apply">
                    <?php echo site_button([
                        'label'     => __('Apply filters', 'block-startup-theme'),
                        'variation' => 'fill',
                        'attrs'     => ['type' => 'submit'],
                    ]); ?>
                </div>
            </aside>

            <div class="search-results__main">
                <div class="results-toolbar">
                    <p class="results-toolbar__count" aria-live="polite">
                        <strong><?php echo esc_html(number_format_i18n($site_total)); ?></strong>
                        <?php
                        echo esc_html(_n('result', 'results', $site_total, 'block-startup-theme'));
                        if ($site_s !== '') {
                            /* translators: %s: search words. */
                            echo ' ' . esc_html(sprintf(__('for “%s”', 'block-startup-theme'), $site_s));
                        }
                        ?>
                    </p>
                    <?php if (count($site_sort) > 1) : ?>
                        <div class="results-toolbar__sort">
                            <label class="results-toolbar__sort-label" for="<?php echo esc_attr($site_uid); ?>-sort"><?php esc_html_e('Sort by', 'block-startup-theme'); ?></label>
                            <select class="results-toolbar__select" id="<?php echo esc_attr($site_uid); ?>-sort" name="orderby" data-sort>
                                <?php foreach ($site_sort as $site_value => $site_label) : ?>
                                    <option value="<?php echo esc_attr($site_value); ?>" <?php selected($site_orderby, $site_value); ?>><?php echo esc_html($site_label); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript>
                                <?php echo site_button(['label' => __('Sort', 'block-startup-theme'), 'variation' => 'small', 'attrs' => ['type' => 'submit']]); ?>
                            </noscript>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($site_chips) : ?>
                    <ul class="active-filters" aria-label="<?php esc_attr_e('Active filters', 'block-startup-theme'); ?>">
                        <?php foreach ($site_chips as $site_chip) : ?>
                            <li>
                                <a class="active-filter" href="<?php echo esc_url($site_chip['url']); ?>">
                                    <?php echo esc_html($site_chip['label']); ?>
                                    <span class="sr-only"><?php esc_html_e('(remove filter)', 'block-startup-theme'); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                        <li><a class="active-filters__clear" href="<?php echo esc_url($site_clear_url); ?>"><?php esc_html_e('Clear all', 'block-startup-theme'); ?></a></li>
                    </ul>
                <?php endif; ?>

                <?php if ($site_query->have_posts()) : ?>
                    <ol class="result-list" start="<?php echo esc_attr(($site_paged - 1) * $site_per_page + 1); ?>">
                        <?php while ($site_query->have_posts()) :
                            $site_query->the_post();
                            $site_type_obj = get_post_type_object(get_post_type());
                            $site_excerpt  = site_post_blocks_excerpt(get_the_ID(), 32);
                            ?>
                            <li class="result-card">
                                <p class="ui-card__meta result-card__meta">
                                    <span class="tag tag--neutral"><?php echo esc_html($site_type_obj ? $site_type_obj->labels->singular_name : get_post_type()); ?></span>
                                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                </p>
                                <h3 class="result-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title() ?: __('(no title)', 'block-startup-theme')); ?></a>
                                </h3>
                                <?php if ($site_excerpt !== '') : ?>
                                    <p class="result-card__excerpt"><?php echo esc_html($site_excerpt); ?></p>
                                <?php endif; ?>
                            </li>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </ol>

                    <?php
                    $site_links = paginate_links([
                        'base'      => str_replace('999999999', '%#%', site_search_results_url($site_base, array_merge($site_params, ['paged' => 999999999]))),
                        'format'    => '',
                        'current'   => $site_paged,
                        'total'     => (int) $site_query->max_num_pages,
                        'mid_size'  => 1,
                        'prev_text' => __('Previous', 'block-startup-theme'),
                        'next_text' => __('Next', 'block-startup-theme'),
                    ]);
                    if ($site_links) : ?>
                        <nav class="search-results__pagination" aria-label="<?php esc_attr_e('Results pages', 'block-startup-theme'); ?>">
                            <?php echo wp_kses_post($site_links); ?>
                        </nav>
                    <?php endif; ?>
                <?php else : ?>
                    <div class="search-results__empty">
                        <p><?php echo esc_html($site_empty); ?></p>
                        <?php if ($site_chips) : ?>
                            <?php echo site_button(['link' => $site_clear_url, 'label' => __('Clear filters', 'block-startup-theme'), 'variation' => 'outline']); ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>
