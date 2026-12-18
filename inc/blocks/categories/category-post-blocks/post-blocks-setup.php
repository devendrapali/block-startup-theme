<?php
/**
 * Shared helpers and hooks for the Post Grid, Featured Post, Topic Grid and
 * Search Results blocks. Core WordPress data only: no plugin is needed.
 *
 * The block templates require this file for their helpers. The hooks
 * (field choices and the search-page request filter) must also run on every
 * request, so functions.php should load it:
 *     require_once get_template_directory() . '/inc/blocks/categories/category-post-blocks/post-blocks-setup.php';
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('site_post_blocks_post_types')) {
    /**
     * Public post types an editor can list, as [name => label]. Media is left out.
     *
     * @return array
     */
    function site_post_blocks_post_types()
    {
        $out = [];
        foreach (get_post_types(['public' => true], 'objects') as $type) {
            if ($type->name === 'attachment') {
                continue;
            }
            $out[$type->name] = $type->labels->name;
        }
        return $out;
    }
}

if (!function_exists('site_post_blocks_taxonomies')) {
    /**
     * Public taxonomies with an admin UI, as [name => label]. Post formats are left out.
     *
     * @return array
     */
    function site_post_blocks_taxonomies()
    {
        $out = [];
        foreach (get_taxonomies(['public' => true, 'show_ui' => true], 'objects') as $tax) {
            if ($tax->name === 'post_format') {
                continue;
            }
            $out[$tax->name] = $tax->labels->name;
        }
        return $out;
    }
}

if (!function_exists('site_post_blocks_term_choices')) {
    /**
     * Terms of every public taxonomy, grouped by taxonomy, for a select field.
     * Values are "taxonomy:term_id".
     *
     * @return array [Taxonomy label => ["tax:id" => term name]]
     */
    function site_post_blocks_term_choices()
    {
        $out = [];
        foreach (site_post_blocks_taxonomies() as $tax => $label) {
            $terms = get_terms(['taxonomy' => $tax, 'hide_empty' => false, 'number' => 300, 'orderby' => 'name']);
            if (is_wp_error($terms) || !$terms) {
                continue;
            }
            foreach ($terms as $term) {
                $out[$label][$tax . ':' . $term->term_id] = $term->name;
            }
        }
        return $out;
    }
}

if (!function_exists('site_post_blocks_parse_terms')) {
    /**
     * Turn saved "taxonomy:term_id" values into [taxonomy => [term ids]].
     *
     * @param mixed  $values Field value.
     * @param string $only   Keep only this taxonomy ('' = all).
     * @return array
     */
    function site_post_blocks_parse_terms($values, $only = '')
    {
        $out = [];
        foreach ((array) $values as $value) {
            $parts = explode(':', (string) $value);
            if (count($parts) !== 2) {
                continue;
            }
            $tax = sanitize_key($parts[0]);
            $id  = absint($parts[1]);
            if (!$id || !taxonomy_exists($tax) || ($only !== '' && $tax !== $only)) {
                continue;
            }
            $out[$tax][] = $id;
        }
        return $out;
    }
}

if (!function_exists('site_post_blocks_first_term')) {
    /**
     * The first term of the post's first public taxonomy that has terms.
     *
     * @param WP_Post|int $post Post.
     * @return WP_Term|null
     */
    function site_post_blocks_first_term($post)
    {
        $post = get_post($post);
        if (!$post) {
            return null;
        }
        foreach (get_object_taxonomies($post->post_type, 'objects') as $tax) {
            if (!$tax->public || $tax->name === 'post_format') {
                continue;
            }
            $terms = get_the_terms($post, $tax->name);
            if ($terms && !is_wp_error($terms)) {
                return $terms[0];
            }
        }
        return null;
    }
}

if (!function_exists('site_post_blocks_excerpt')) {
    /**
     * Plain-text excerpt for a card.
     *
     * @param WP_Post|int $post  Post.
     * @param int         $words Word limit.
     * @return string
     */
    function site_post_blocks_excerpt($post, $words = 24)
    {
        $post = get_post($post);
        if (!$post) {
            return '';
        }
        $text = has_excerpt($post) ? $post->post_excerpt : wp_strip_all_tags(strip_shortcodes(excerpt_remove_blocks($post->post_content)));
        return wp_trim_words($text, $words, '…');
    }
}

if (!function_exists('site_post_blocks_current_id')) {
    /**
     * ID of the post being viewed or edited (0 when none), to keep it out of lists.
     *
     * @param mixed $post_id The $post_id ACF passes to block templates.
     * @return int
     */
    function site_post_blocks_current_id($post_id = 0)
    {
        if (is_numeric($post_id) && (int) $post_id > 0) {
            return (int) $post_id;
        }
        return is_singular() ? (int) get_queried_object_id() : 0;
    }
}

/*
 * Field choices that depend on the site: post types, taxonomies and terms.
 * The JSON keeps static fallbacks (post / page / category) for when this file is not loaded.
 */
add_filter('acf/load_field/key=field_post_grid__post_type', function ($field) {
    $field['choices'] = site_post_blocks_post_types();
    return $field;
});
add_filter('acf/load_field/key=field_post_grid__terms', function ($field) {
    $field['choices'] = site_post_blocks_term_choices();
    return $field;
});
add_filter('acf/load_field/key=field_topic_grid__taxonomy', function ($field) {
    $field['choices'] = site_post_blocks_taxonomies();
    return $field;
});
add_filter('acf/load_field/key=field_topic_grid__terms', function ($field) {
    $field['choices'] = site_post_blocks_term_choices();
    return $field;
});
add_filter('acf/load_field/key=field_search_results__post_types', function ($field) {
    $field['choices'] = site_post_blocks_post_types();
    return $field;
});
add_filter('acf/load_field/key=field_search_results__filter_taxonomy', function ($field) {
    $field['choices'] = ['' => __('None', 'block-startup-theme')] + site_post_blocks_taxonomies();
    return $field;
});

/*
 * A page that holds the Search Results block reads ?s=, ?post_type=, ?orderby=
 * and ?paged= itself. WordPress would otherwise apply them to the page's own
 * main query (a 404 or the theme's search template), so they are removed from
 * the main query for that page only. The block still reads them from $_GET.
 */
add_filter('request', function ($vars) {
    if (is_admin() || empty($vars)) {
        return $vars;
    }
    $keys = ['s', 'post_type', 'orderby', 'paged'];
    if (!array_intersect($keys, array_keys($vars))) {
        return $vars;
    }

    $post = null;
    if (!empty($vars['page_id'])) {
        $post = get_post((int) $vars['page_id']);
    } elseif (!empty($vars['pagename'])) {
        $post = get_page_by_path($vars['pagename']);
    } elseif (!empty($vars['p'])) {
        $post = get_post((int) $vars['p']);
    }
    $block = 'acf/' . (defined('THEME_ACF_PREFIX') ? THEME_ACF_PREFIX : 'theme') . '-search-results';
    if (!$post || !has_block($block, $post)) {
        return $vars;
    }
    foreach ($keys as $key) {
        unset($vars[$key]);
    }
    return $vars;
});

/*
 * Search pills in Hero Search and Page Header: list the site's public post types.
 * "all" means every type (turned into an empty post_type by the templates).
 */
foreach (['field_hero_search__search_scopes__post_type', 'field_page_header__search_scopes__post_type'] as $site_scope_key) {
    add_filter('acf/load_field/key=' . $site_scope_key, function ($field) {
        $field['choices'] = ['all' => __('All content', 'block-startup-theme')] + site_post_blocks_post_types();
        return $field;
    });
}
unset($site_scope_key);
