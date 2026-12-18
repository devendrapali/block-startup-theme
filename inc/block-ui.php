<?php
/**
 * Small output helpers shared by the section blocks (CTA Banner, Post Grid, ...).
 * Markup classes are styled in assets/css/components.css.
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The colour scheme class for a "color_scheme" field value.
 * light adds no class, so the block keeps the page colours.
 *
 * @param string $value light|tint|dark|brand.
 * @return string Class name or ''.
 */
function site_scheme_class($value)
{
    return in_array($value, ['tint', 'dark', 'brand'], true) ? 'scheme-' . $value : '';
}

/**
 * Heading text that may contain <em> (accent colour), <strong> and <br>.
 *
 * @param string $text Raw field value.
 * @return string Safe HTML.
 */
function site_heading_html($text)
{
    return wp_kses((string) $text, ['em' => [], 'strong' => [], 'br' => []]);
}

/**
 * An image from an SCF image field (array, ID or URL).
 *
 * @param mixed  $image SCF image value.
 * @param string $size  Registered image size.
 * @param array  $attr  Extra attributes (class, loading, alt...).
 * @return string <img> HTML or ''.
 */
function site_block_image($image, $size = 'large', $attr = [])
{
    if (is_array($image)) {
        $image = $image['ID'] ?? ($image['id'] ?? ($image['url'] ?? ''));
    }
    if (is_numeric($image) && (int) $image > 0) {
        return wp_get_attachment_image((int) $image, $size, false, $attr);
    }
    if (is_string($image) && $image !== '') {
        $html = '<img src="' . esc_url($image) . '" alt="' . esc_attr($attr['alt'] ?? '') . '"';
        foreach ($attr as $name => $value) {
            if ($name !== 'alt') {
                $html .= ' ' . esc_attr($name) . '="' . esc_attr($value) . '"';
            }
        }
        return $html . ' loading="lazy" decoding="async">';
    }
    return '';
}

/**
 * Whether an SCF link field has a URL.
 *
 * @param mixed $link SCF link array or URL string.
 * @return bool
 */
function site_has_link($link)
{
    return is_array($link) ? !empty($link['url']) : (is_string($link) && $link !== '');
}

/**
 * Section header: eyebrow, heading, optional description and a link on the right.
 *
 * @param array $args {
 *     @type string $eyebrow     Small label above the heading.
 *     @type string $heading     Heading text (<em>, <strong>, <br> allowed).
 *     @type string $tag         Heading tag, h1-h4. Default h2.
 *     @type string $desc        Short description shown beside the heading.
 *     @type mixed  $link        SCF link for the header button.
 *     @type string $link_style  Button variation for the link. Default text-link.
 *     @type string $class       Extra classes on the wrapper.
 * }
 * @return string HTML or '' when there is nothing to show.
 */
function site_section_head($args)
{
    $args = wp_parse_args($args, [
        'eyebrow'    => '',
        'heading'    => '',
        'tag'        => 'h2',
        'desc'       => '',
        'link'       => null,
        'link_style' => 'text-link',
        'class'      => '',
    ]);
    $tag = in_array($args['tag'], ['h1', 'h2', 'h3', 'h4'], true) ? $args['tag'] : 'h2';

    if ($args['eyebrow'] === '' && $args['heading'] === '' && $args['desc'] === '' && !site_has_link($args['link'])) {
        return '';
    }

    $html = '<div class="section-head ' . esc_attr($args['class']) . '">';
    if ($args['eyebrow'] !== '' || $args['heading'] !== '') {
        $html .= '<div class="section-head__titles">';
        if ($args['eyebrow'] !== '') {
            $html .= '<p class="eyebrow">' . esc_html($args['eyebrow']) . '</p>';
        }
        if ($args['heading'] !== '') {
            $html .= '<' . $tag . ' class="section-heading">' . site_heading_html($args['heading']) . '</' . $tag . '>';
        }
        $html .= '</div>';
    }
    if ($args['desc'] !== '') {
        $html .= '<p class="section-head__desc">' . esc_html($args['desc']) . '</p>';
    }
    if (site_has_link($args['link']) && function_exists('site_button')) {
        $html .= '<div class="section-head__link">' . site_button(['link' => $args['link'], 'variation' => $args['link_style']]) . '</div>';
    }
    return $html . '</div>';
}

/**
 * Site search form: optional "search in" pills (one per post type) and a pill
 * search field. Uses WordPress' own search (?s=...&post_type=...), so it works
 * with no search plugin. The pills are radio inputs, so no JavaScript is needed.
 *
 * @param array $args {
 *     @type string $placeholder  Field placeholder.
 *     @type string $label        Screen reader label for the field.
 *     @type string $button       Submit button label.
 *     @type array  $scopes       Rows of ['label' => ..., 'post_type' => ...]. Empty post_type = everything.
 *     @type string $action       Form action URL. Default home_url('/').
 *     @type string $class        Extra classes.
 * }
 * @return string
 */
function site_search_form($args = [])
{
    static $count = 0;
    $count++;
    $args = wp_parse_args($args, [
        'placeholder' => __('Search…', 'block-startup-theme'),
        'label'       => __('Search', 'block-startup-theme'),
        'button'      => __('Search', 'block-startup-theme'),
        'scopes'      => [],
        'action'      => home_url('/'),
        'class'       => '',
    ]);
    $id      = 'site-search-' . $count;
    $current = isset($_GET['post_type']) ? sanitize_key(wp_unslash($_GET['post_type'])) : '';

    // Keep only post types that exist and are searchable.
    $scopes = [];
    foreach ((array) $args['scopes'] as $scope) {
        $type  = sanitize_key($scope['post_type'] ?? '');
        $label = trim((string) ($scope['label'] ?? ''));
        if ($label === '' || ($type !== '' && !post_type_exists($type))) {
            continue;
        }
        $scopes[] = ['label' => $label, 'post_type' => $type];
    }
    $checked_any = $scopes && in_array($current, wp_list_pluck($scopes, 'post_type'), true);

    $html = '<form class="site-search ' . esc_attr($args['class']) . '" role="search" method="get" action="' . esc_url($args['action']) . '">';
    if ($scopes) {
        $html .= '<fieldset class="site-search__scopes"><legend class="sr-only">' . esc_html__('Search in', 'block-startup-theme') . '</legend>';
        foreach ($scopes as $i => $scope) {
            $checked = $checked_any ? $scope['post_type'] === $current : $i === 0;
            $html .= '<label class="scope-pill"><input type="radio" name="post_type" value="' . esc_attr($scope['post_type']) . '"' . checked($checked, true, false) . '><span>' . esc_html($scope['label']) . '</span></label>';
        }
        $html .= '</fieldset>';
    }
    $html .= '<div class="site-search__field">';
    $html .= '<label class="sr-only" for="' . esc_attr($id) . '">' . esc_html($args['label']) . '</label>';
    $html .= '<input class="site-search__input" id="' . esc_attr($id) . '" type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr($args['placeholder']) . '">';
    $html .= site_button(['label' => $args['button'], 'attrs' => ['type' => 'submit']]);
    $html .= '</div></form>';
    return $html;
}

/*
 * An empty post_type (the "All" pill) must not limit the search.
 */
add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search() && $query->get('post_type') === '') {
        $query->set('post_type', 'any');
    }
});
