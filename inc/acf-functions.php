<?php
global $site_block_styles;
$site_block_styles = [];

if (!function_exists('site_get_block_options')) {
    function site_get_block_options() {
        //  Fetch ACF values from Option Tab
        $wrap_background = get_field('wrap_background');
        // The Height group keeps its original field name so saved block data still loads.
        $wrap_height = get_field('wrap_height_parallax');
        $height      = $wrap_height['height'] ?? '';
       // $height          = get_field('height');

        $spacing         = get_field('spacing');

        $data = [];

        // =====================
        //  Background Options
        // =====================
        $data['wrap_size']        = $wrap_background['wrap_size'] ?? '';
        $data['background']       = $wrap_background['background'] ?? 'no-bg-img';
        $data['background_color'] = $wrap_background['background_color'] ?? '';
        $data['background_image'] = $wrap_background['background_image'] ?? '';
        $data['background_video'] = $wrap_background['background_video'] ?? '';
        $data['gradient_type']    = $wrap_background['gradient_type'] ?? 'linear';
        $data['gradient_angle']   = $wrap_background['gradient_angle'] ?? 180;
        $data['gradient_start']   = $wrap_background['gradient_start'] ?? '';
        $data['gradient_end']     = $wrap_background['gradient_end'] ?? '';

        // =====================
        //  Section Height
        // =====================
        $data['section_height']   = $height;

        // Only these CSS units are output. Blocks saved before the unit field
        // existed have no unit, so they keep the old "%" behaviour.
        $height_units = ['%', 'px', 'rem', 'em', 'vh', 'svh', 'dvh'];
        $height_unit  = $wrap_height['height_unit'] ?? '%';
        $data['section_height_unit'] = in_array($height_unit, $height_units, true) ? $height_unit : '%';

        
        // =====================
        //  Desktop Spacing
        // =====================
        $desktop = $spacing['desktop'] ?? [];
        $data['desktop_margin_top']     = $desktop['margin_top'] ?? '';
        $data['desktop_margin_bottom']  = $desktop['margin_bottom'] ?? '';
        $data['desktop_padding_top']    = $desktop['padding_top'] ?? '';
        $data['desktop_padding_bottom'] = $desktop['padding_bottom'] ?? '';

        // =====================
        //  Mobile Spacing
        // =====================
        $mobile = $spacing['mobile'] ?? [];
        $data['mobile_enabled']        = !empty($mobile['status']); // toggle on/off
        $data['mobile_margin_top']     = $mobile['margin_top'] ?? '';
        $data['mobile_margin_bottom']  = $mobile['margin_bottom'] ?? '';
        $data['mobile_padding_top']    = $mobile['padding_top'] ?? '';
        $data['mobile_padding_bottom'] = $mobile['padding_bottom'] ?? '';

        // =====================
        // Wrapper Class
        // =====================
        // Content Width choice => width class on the block's .wrap element.
        // The classes are defined in assets/css/main-style.css; "default" adds none.
        $width_classes = [
            'extra-narrow'  => 'extra-narrow',
            'narrow'        => 'narrow',
            'narrow-medium' => 'narrow-medium',
            'narrow-large'  => 'narrow-large',
            'narrow-wide'   => 'narrow-wide',
            'wide'          => 'wide',
            'full-width'    => 'full-width',
            'full'          => 'wide', // Legacy value of the old "Full width" choice; keeps its previous output.
        ];
        $data['wrap_class'] = $width_classes[$data['wrap_size']] ?? '';

    

        return $data;
    }
}

if (!function_exists('site_sanitize_css_color')) {
    /**
     * A colour from an SCF colour picker: #hex, or rgba()/rgb() when opacity is on.
     * Returns '' for anything else, so it is safe to print inside CSS.
     */
    function site_sanitize_css_color($color) {
        $color = is_string($color) ? trim($color) : '';
        if ($hex = sanitize_hex_color($color)) {
            return $hex;
        }
        if (preg_match('/^rgba?\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*(?:,\s*(0|1|0?\.\d+|1\.0+)\s*)?\)$/', $color, $m)) {
            if ($m[1] <= 255 && $m[2] <= 255 && $m[3] <= 255) {
                return isset($m[4]) && $m[4] !== ''
                    ? "rgba({$m[1]},{$m[2]},{$m[3]},{$m[4]})"
                    : "rgb({$m[1]},{$m[2]},{$m[3]})";
            }
        }
        return '';
    }
}

if (!function_exists('site_block_anchor')) {
    /**
     * The block's "HTML anchor" from the editor's Advanced panel, made safe for an id.
     */
    function site_block_anchor($block) {
        $anchor = is_array($block) && isset($block['anchor']) && is_string($block['anchor']) ? $block['anchor'] : '';
        return preg_replace('/[^A-Za-z0-9_-]/', '', $anchor);
    }
}

if (!function_exists('site_css_id_selector')) {
    /**
     * CSS selector for an id. Escapes a leading digit (allowed in an anchor, not in CSS).
     */
    function site_css_id_selector($id) {
        if (preg_match('/^[0-9]/', $id)) {
            return '#\\3' . $id[0] . ' ' . substr($id, 1);
        }
        return '#' . $id;
    }
}

if (!function_exists('site_block_default_align')) {
    /**
     * Default alignment of a theme block: 'full' (a full-width section whose
     * .wrap holds the content), or '' for small inline blocks that sit in the
     * normal content column. Filter: site_block_default_align.
     *
     * @param string $block_name Block name, e.g. acf/theme-cta-banner.
     * @return string 'full' or ''.
     */
    function site_block_default_align($block_name) {
        $inline = ['subscription', 'post-share', 'accordion-text'];
        $short  = preg_replace('#^acf/' . preg_quote(THEME_ACF_PREFIX, '#') . '-#', '', (string) $block_name);
        $align  = in_array($short, $inline, true) ? '' : 'full';
        return (string) apply_filters('site_block_default_align', $align, $block_name);
    }
}

/**
 * Editor "Advanced" settings on the theme's SCF blocks: "Additional CSS class(es)"
 * are added to the block's outer element, and "HTML anchor" becomes its id when
 * the template did not set one (templates that use site_render_block_options()
 * already use the anchor as their id). Done here once, so every block template,
 * including new ones, supports them without extra code.
 */
add_filter('render_block', function ($html, $block) {
    $name = $block['blockName'] ?? '';
    if ($html === '' || !is_string($name) || strpos($name, 'acf/' . THEME_ACF_PREFIX . '-') !== 0) {
        return $html;
    }

    $classes = array_filter(array_map('sanitize_html_class', preg_split('/\s+/', (string) ($block['attrs']['className'] ?? ''))));
    $anchor  = site_block_anchor($block['attrs'] ?? []);

    // Theme blocks are full-width sections by default: the background spans the
    // page and .wrap (Block Options > Width) holds the content. The block
    // toolbar's Wide / Left / Right / Centre alignments still apply when chosen.
    $align = (string) ($block['attrs']['align'] ?? '');
    if (!in_array($align, ['wide', 'full', 'left', 'right', 'center'], true)) {
        $align = site_block_default_align($name);
    }
    array_unshift($classes, 'theme-block');
    if ($align !== '') {
        $classes[] = 'align' . $align;
    }

    $tags = new WP_HTML_Tag_Processor($html);
    if (!$tags->next_tag()) {
        return $html;
    }
    foreach ($classes as $class) {
        $tags->add_class($class);
    }
    if ($anchor !== '' && $tags->get_attribute('id') === null) {
        $tags->set_attribute('id', $anchor);
    }
    return $tags->get_updated_html();
}, 10, 2);

if (!function_exists('site_render_block_options')) {
    function site_render_block_options($block, $prefix = 'site_block') {
        $opts = site_get_block_options() ?: [];

        // Spacing / height values are numbers only, never raw CSS. Units are added
        // below: px for spacing, the whitelisted section_height_unit for height.
        foreach ($opts as $key => $value) {
            if (preg_match('/^(desktop|mobile)_(margin|padding)_/', $key) || $key === 'section_height') {
                $opts[$key] = is_numeric($value) ? $value + 0 : '';
            }
        }
        // The block's "HTML anchor" (Advanced panel) becomes its id, so #links work.
        // Without one, a unique id is generated for the block's own styles.
        $anchor   = site_block_anchor($block);
        $block_id = $anchor !== '' ? $anchor : $prefix . '_' . uniqid();
        $selector = site_css_id_selector($block_id);

        // ===========================
        // Build Desktop Styles
        // ===========================
        $desktop_styles = [];

        if (!empty($opts['section_height']) && $opts['section_height'] > 0)
            $desktop_styles[] = "min-height:{$opts['section_height']}{$opts['section_height_unit']};";

        if (!empty($opts['desktop_margin_top'])) 
            $desktop_styles[] = "margin-top:{$opts['desktop_margin_top']}px;";

        if (!empty($opts['desktop_margin_bottom'])) 
            $desktop_styles[] = "margin-bottom:{$opts['desktop_margin_bottom']}px;";

        if (!empty($opts['desktop_padding_top'])) 
            $desktop_styles[] = "padding-top:{$opts['desktop_padding_top']}px;";

        if (!empty($opts['desktop_padding_bottom'])) 
            $desktop_styles[] = "padding-bottom:{$opts['desktop_padding_bottom']}px;";

        // Background Handling
        $bg_color = sanitize_hex_color($opts['background_color'] ?? '');
        if ($opts['background'] === 'color' && $bg_color) {
            $desktop_styles[] = "background-color:{$bg_color};";
        } elseif ($opts['background'] === 'gradient') {
            $start = site_sanitize_css_color($opts['gradient_start'] ?? '');
            $end   = site_sanitize_css_color($opts['gradient_end'] ?? '');
            if ($start && $end) {
                if (($opts['gradient_type'] ?? '') === 'radial') {
                    $desktop_styles[] = "background-image:radial-gradient(circle, {$start}, {$end});";
                } else {
                    $angle = is_numeric($opts['gradient_angle'] ?? '') ? max(0, min(360, (float) $opts['gradient_angle'])) : 180;
                    $desktop_styles[] = "background-image:linear-gradient({$angle}deg, {$start}, {$end});";
                }
            }
        } elseif ($opts['background'] === 'image' && !empty($opts['background_image'])) {
            if (is_array($opts['background_image'])) {
                $bg_url = $opts['background_image']['url'] ?? '';
            } elseif (is_numeric($opts['background_image'])) {
                $bg_url = wp_get_attachment_url((int) $opts['background_image']);
            } else {
                $bg_url = $opts['background_image'];
            }
            if ($bg_url) {
                $desktop_styles[] = "background-image:url('" . esc_url($bg_url) . "');";
            }
        }

        // ===========================
        // Build Mobile Styles
        // ===========================
        $style_output = '';

        $style_output .= $selector . ' { ' . implode(' ', $desktop_styles) . ' } ';
        
        if (!empty($opts['mobile_enabled'])) {
            $style_output .= '@media (max-width: 768px) {';
            $style_output .= $selector . ' {';
            $style_output .= !empty($opts['mobile_margin_top']) ? "margin-top:{$opts['mobile_margin_top']}px;" : '';
            $style_output .= !empty($opts['mobile_margin_bottom']) ? "margin-bottom:{$opts['mobile_margin_bottom']}px;" : '';
            $style_output .= !empty($opts['mobile_padding_top']) ? "padding-top:{$opts['mobile_padding_top']}px;" : '';
            $style_output .= !empty($opts['mobile_padding_bottom']) ? "padding-bottom:{$opts['mobile_padding_bottom']}px;" : '';
            $style_output .= '}';
            $style_output .= '}';
        }
        
        // Return all for use in block template
        return [
            'id' => $block_id,
            'class' => $opts['wrap_class'] ?? '',
            'style' => $style_output, // raw CSS only
            'opts' => $opts,
        
        ];
        
    }
}

/* if ( ! function_exists( 'site_add_block_style' ) ) {
    function site_add_block_style( $css ) {
        if ( empty( $css ) ) return;
        global $site_block_styles;

        // Avoid duplicates
        if ( ! in_array( $css, $site_block_styles ) ) {
            $site_block_styles[] = $css;
        }
    }
}

add_action( 'wp_head', function() {
    global $site_block_styles;

    if ( ! empty( $site_block_styles ) ) {
        echo "<style>\n";
        foreach ( $site_block_styles as $css ) {
            echo $css . "\n";
        }
        echo "</style>";
    }
});
 */

 if ( ! function_exists( 'site_add_block_style' ) ) {
    function site_add_block_style( $css ) {
        if ( empty( $css ) ) return;

        global $site_block_styles;

        // Avoid duplicates
        if ( ! in_array( $css, $site_block_styles ) ) {
            $site_block_styles[] = $css;
        }
    }
}

if (!function_exists('site_add_block_parallax')) {
    /**
     * Deprecated: the parallax block option was removed. Kept as a no-op so old
     * template code (e.g. in a child theme) does not cause a fatal error.
     */
    function site_add_block_parallax($parallax_image = null, $parallax_position = 'center') {
    }
}


/**
 * Output all collected CSS in a single <style> tag with ID
 */
add_action( 'wp_head', function() {
    global $site_block_styles;

    if ( ! empty( $site_block_styles ) ) {
        echo '<style id="site-custom-block-css">' . "\n";
        echo implode("\n", $site_block_styles);
        echo "\n</style>";
    }
});



/**
 * Render a search form.
 *
 * Searches WooCommerce products (with a category dropdown) when the `product` post type
 * exists, otherwise searches the whole site.
 *
 * @param string $placeholder Input placeholder.
 * @param array  $categories  Optional [slug => label] list for the category dropdown. Defaults to
 *                            the top-level product categories when WooCommerce is active.
 * @return string Form HTML.
 */
function site_render_product_search_form( $placeholder = '', $categories = [] ) {
    $is_products = post_type_exists( 'product' ) && taxonomy_exists( 'product_cat' );

    if ( $placeholder === '' ) {
        $placeholder = $is_products ? __( 'Search products…', 'block-startup-theme' ) : __( 'Search…', 'block-startup-theme' );
    }

    if ( empty( $categories ) && $is_products ) {
        $terms = get_terms( [ 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true ] );
        if ( ! is_wp_error( $terms ) && $terms ) {
            $categories = [ '' => __( 'All', 'block-startup-theme' ) ];
            foreach ( $terms as $term ) {
                $categories[ $term->slug ] = $term->name;
            }
        }
    }

    $form_html  = '<form class="banner-search-form d-flex d-gap-20 align-center" role="search" action="' . esc_url( home_url( '/' ) ) . '" method="get">';
    $form_html .= '<label class="screen-reader-text" for="banner-search-input">' . esc_html__( 'Search for:', 'block-startup-theme' ) . '</label>';
    $form_html .= '<input type="search" id="banner-search-input" name="s" value="' . esc_attr( get_search_query() ) . '" placeholder="' . esc_attr( $placeholder ) . '" />';

    if ( $is_products ) {
        $form_html .= '<input type="hidden" name="post_type" value="product" />';
        if ( ! empty( $categories ) ) {
            $form_html .= '<select name="product_cat" aria-label="' . esc_attr__( 'Category', 'block-startup-theme' ) . '">';
            foreach ( $categories as $value => $label ) {
                $form_html .= '<option value="' . esc_attr( $value ) . '">' . esc_html( $label ) . '</option>';
            }
            $form_html .= '</select>';
        }
    }

    $form_html .= '<button type="submit" aria-label="' . esc_attr__( 'Search', 'block-startup-theme' ) . '"></button>';
    $form_html .= '</form>';

    return $form_html;
}


/* post share */
function site_render_social_share_links(array $include_platforms = [], array $sort_order = []): string
{
    $post_url = urlencode(get_permalink());
    $post_title = urlencode(get_the_title());
    $clean_url = esc_attr(esc_js(get_permalink()));

    $platforms = [
        'copy' => [
            'html' => '
                <a href="javascript:void(0);" onclick="navigator.clipboard.writeText(\'' . $clean_url . '\').then(function(){ alert(\'Link copied!\'); });">
                    <span>
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_2876_1901_copy)">
                                <path d="M4.895 10.1063C4.75125 9.96254 4.61625 9.80504 4.49438 9.63879C4.29125 9.36004 4.3525 8.96879 4.63188 8.76566C4.91063 8.56254 5.30125 8.62379 5.505 8.90254C5.58563 9.01379 5.67625 9.12066 5.77813 9.22191C6.28 9.72379 6.94688 10 7.65625 10C8.36563 10 9.03313 9.72379 9.53438 9.22191L12.9719 5.78441C14.0075 4.74879 14.0075 3.06316 12.9719 2.02754C11.9363 0.991914 10.2506 0.991914 9.215 2.02754L8.55375 2.68879C8.30938 2.93316 7.91438 2.93316 7.67 2.68879C7.42563 2.44441 7.42563 2.04941 7.67 1.80504L8.33125 1.14379C9.85438 -0.379961 12.3325 -0.379961 13.8556 1.14379C15.3788 2.66691 15.3788 5.14504 13.8556 6.66816L10.4181 10.1057C9.68063 10.8438 8.69938 11.25 7.65625 11.25C6.61313 11.25 5.63188 10.8438 4.895 10.1063ZM3.90625 15C4.95 15 5.93063 14.5938 6.66813 13.8557L7.32938 13.1944C7.57375 12.9507 7.57375 12.555 7.32938 12.3107C7.08563 12.0663 6.69 12.0669 6.44563 12.3107L5.78375 12.9719C5.28188 13.4738 4.615 13.75 3.90563 13.75C3.19625 13.75 2.52938 13.4738 2.0275 12.9719C1.52563 12.47 1.24938 11.8032 1.24938 11.0938C1.24938 10.3844 1.52563 9.71691 2.0275 9.21566L5.465 5.77816C5.96688 5.27629 6.63375 5.00004 7.34313 5.00004C8.0525 5.00004 8.72 5.27629 9.22125 5.77816C9.32125 5.87879 9.4125 5.98566 9.49375 6.09691C9.69625 6.37629 10.0869 6.43879 10.3669 6.23504C10.6463 6.03191 10.7081 5.64129 10.505 5.36191C10.3863 5.19816 10.2519 5.04129 10.1056 4.89504C9.3675 4.15629 8.38625 3.75004 7.34313 3.75004C6.3 3.75004 5.31875 4.15629 4.58125 4.89441L1.14438 8.33191C0.40625 9.06941 0 10.0507 0 11.0938C0 12.1369 0.40625 13.1182 1.14438 13.8557C1.88188 14.5938 2.8625 15 3.90625 15Z" fill="#1F0D3C" />
                            </g>
                            <defs>
                                <clipPath id="clip0_2876_1901_copy">
                                    <rect width="15" height="15" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </span>
                    Copy link
                </a>
            ',
        ],
        'twitter' => [
            'html' => '
                <a href="https://twitter.com/intent/tweet?url=' . $post_url . '&text=' . $post_title . '" target="_blank" rel="noopener noreferrer">
                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.92704 6.77491L14.5111 0H13.1879L8.33921 5.88256L4.4666 0H0L5.85615 8.89547L0 16H1.32333L6.44364 9.78782L10.5334 16H15L8.92671 6.77491H8.92704ZM7.11456 8.97384L6.52121 8.08805L1.80014 1.03974H3.83269L7.64265 6.72795L8.236 7.61374L13.1885 15.0075H11.156L7.11456 8.97418V8.97384Z" fill="#1F0D3C" />
                    </svg>
                </a>
            ',
        ],
        'facebook' => [
            'html' => '
                <a href="https://www.facebook.com/sharer/sharer.php?u=' . $post_url . '" target="_blank" rel="noopener noreferrer">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 8.04868C16 12.073 13.0645 15.4158 9.22581 16V10.3854H11.0968L11.4516 8.04868H9.22581V6.55578C9.22581 5.90669 9.54839 5.29006 10.5484 5.29006H11.5484V3.31034C11.5484 3.31034 10.6452 3.14807 9.74194 3.14807C7.93548 3.14807 6.74194 4.28398 6.74194 6.29615V8.04868H4.70968V10.3854H6.74194V16C2.90323 15.4158 0 12.073 0 8.04868C0 3.60243 3.58065 0 8 0C12.4194 0 16 3.60243 16 8.04868Z" fill="#1F0D3C" />
                    </svg>
                </a>
            ',
        ],
        'linkedin' => [
            'html' => '
                <a href="https://www.linkedin.com/shareArticle?mini=true&url=' . $post_url . '&title=' . $post_title . '" target="_blank" rel="noopener noreferrer">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.8571 0C15.4643 0 16 0.535714 16 1.17857V14.8571C16 15.5 15.4643 16 14.8571 16H1.10714C0.5 16 0 15.5 0 14.8571V1.17857C0 0.535714 0.5 0 1.10714 0H14.8571ZM4.82143 13.7143V6.10714H2.46429V13.7143H4.82143ZM3.64286 5.03571C4.39286 5.03571 5 4.42857 5 3.67857C5 2.92857 4.39286 2.28571 3.64286 2.28571C2.85714 2.28571 2.25 2.92857 2.25 3.67857C2.25 4.42857 2.85714 5.03571 3.64286 5.03571ZM13.7143 13.7143V9.53571C13.7143 7.5 13.25 5.89286 10.8571 5.89286C9.71429 5.89286 8.92857 6.53571 8.60714 7.14286H8.57143V6.10714H6.32143V13.7143H8.67857V9.96429C8.67857 8.96429 8.85714 8 10.1071 8C11.3214 8 11.3214 9.14286 11.3214 10V13.7143H13.7143Z" fill="#1F0D3C" />
                    </svg>
                </a>
            ',
        ],
    ];

    if (!empty($include_platforms)) {
        $platforms = array_intersect_key($platforms, array_flip($include_platforms));
    }

    if (!empty($sort_order)) {
        $ordered_platforms = [];
        foreach ($sort_order as $key) {
            if (isset($platforms[$key])) {
                $ordered_platforms[$key] = $platforms[$key];
                unset($platforms[$key]);
            }
        }
        $platforms = array_merge($ordered_platforms, $platforms);
    }

    if (empty($platforms)) {
        return '';
    }

    $output = '<ul class="social-share-list">';
    foreach ($platforms as $platform_key => $data) {
        $output .= '<li class="share-item share-item-' . esc_attr($platform_key) . '">' . $data['html'] . '</li>';
    }
    $output .= '</ul>';

    return $output;
}


/**
 * Post date with an ordinal day, e.g. "17th December 2026".
 *
 * @param int|WP_Post|null $post Post (defaults to the current post in the loop).
 * @return string Escaped date string.
 */
if (!function_exists('site_get_ordinal_date')) {
    function site_get_ordinal_date($post = null) {
        $timestamp = get_post_timestamp($post);
        if (!$timestamp) {
            return '';
        }
        return esc_html(wp_date('jS F Y', $timestamp));
    }
}

/**
 * Estimated reading time in minutes (minimum 1).
 *
 * @param int|WP_Post|null $post            Post (defaults to the current post in the loop).
 * @param int              $words_per_minute Reading speed.
 * @return int
 */
if (!function_exists('get_reading_time')) {
    function get_reading_time($post = null, $words_per_minute = 200) {
        $content = get_post_field('post_content', $post);
        $words   = str_word_count(wp_strip_all_tags(strip_shortcodes((string) $content)));
        return max(1, (int) ceil($words / max(1, (int) $words_per_minute)));
    }
}
