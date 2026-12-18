<?php
/**
 * Block Name: Banner – Page Header
 * Description: Title banner for inner pages, archives and categories: breadcrumb, eyebrow, heading (custom, page title or archive term name and description), lead, buttons, search and filter links. Compact, medium or large, over a colour or a background image with an overlay.
 * Block Keywords: page header, banner, title, breadcrumb, inner, search, filters, hero, inner banner, medium, large, category, archive, term, taxonomy, image, colour, background, overlay
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

if (!function_exists('site_page_header_term_text')) {
    /**
     * Heading and lead from the queried archive term (any public taxonomy).
     * The lead is the term's SCF "excerpt" field when it has one, else the term description.
     *
     * @return array{0:string,1:string} [name, description HTML] or ['', ''] outside a term archive.
     */
    function site_page_header_term_text()
    {
        if (!(is_category() || is_tag() || is_tax())) {
            return ['', ''];
        }
        $term = get_queried_object();
        if (!$term instanceof WP_Term) {
            return ['', ''];
        }
        $desc = function_exists('get_field') ? (string) get_field('excerpt', $term) : '';
        if (trim($desc) === '') {
            $desc = (string) term_description($term->term_id, $term->taxonomy);
        }
        return [$term->name, $desc];
    }
}

if (!function_exists('site_page_header_breadcrumb')) {
    /**
     * Breadcrumb items (label + url) from core data only: Home › ancestors › current.
     *
     * @param int $post_id Post being shown (0 outside singular views).
     * @return array[]
     */
    function site_page_header_breadcrumb($post_id)
    {
        $items = [['label' => __('Home', 'block-startup-theme'), 'url' => home_url('/')]];

        if ($post_id && !(is_search() || (is_archive() && !is_singular()))) {
            if ((int) get_option('page_on_front') === (int) $post_id) {
                return [];
            }
            $type = get_post_type($post_id);
            if ($type === 'post') {
                $blog = (int) get_option('page_for_posts');
                if ($blog && $blog !== (int) $post_id) {
                    $items[] = ['label' => get_the_title($blog), 'url' => get_permalink($blog)];
                }
            } elseif ($type && $type !== 'page') {
                $obj  = get_post_type_object($type);
                $link = get_post_type_archive_link($type);
                if ($obj && $link) {
                    $items[] = ['label' => $obj->labels->name, 'url' => $link];
                }
            }
            foreach (array_reverse(get_post_ancestors($post_id)) as $ancestor) {
                $items[] = ['label' => get_the_title($ancestor), 'url' => get_permalink($ancestor)];
            }
            $items[] = ['label' => get_the_title($post_id), 'url' => ''];
        } elseif (is_search()) {
            $items[] = ['label' => __('Search results', 'block-startup-theme'), 'url' => ''];
        } elseif (is_archive()) {
            $items[] = ['label' => wp_strip_all_tags(get_the_archive_title()), 'url' => ''];
        } elseif (is_home()) {
            $items[] = ['label' => single_post_title('', false), 'url' => ''];
        }
        return count($items) > 1 ? $items : [];
    }
}

$site_block_opts = site_render_block_options($block, 'site_page_header');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_post_id     = !empty($post_id) && is_numeric($post_id) ? (int) $post_id : (int) get_the_ID();
$site_layout      = (string) get_field('layout');
$site_layout      = in_array($site_layout, ['long', 'overlap'], true) ? $site_layout : 'default';
$site_scheme      = site_scheme_class(get_field('color_scheme') ?: 'tint');
$site_eyebrow     = (string) get_field('eyebrow');
$site_meta_tag    = (string) get_field('meta_tag');
$site_show_date   = (bool) get_field('show_date') && $site_post_id;
$site_heading     = (string) get_field('heading');
$site_lead        = (string) get_field('lead');
$site_actions     = get_field('actions') ?: [];
$site_show_search = (bool) get_field('show_search');
$site_filters     = get_field('filter_links') ?: [];
$site_crumbs      = get_field('show_breadcrumb') ? site_page_header_breadcrumb($site_post_id) : [];
$site_height      = (string) get_field('height');
$site_height      = in_array($site_height, ['medium', 'large'], true) ? $site_height : 'compact';
$site_text_align  = get_field('text_align') === 'center' ? 'center' : 'left';
$site_valign      = (string) get_field('vertical_align');
$site_valign      = in_array($site_valign, ['center', 'top'], true) ? $site_valign : 'bottom';
$site_overlay     = (string) get_field('overlay');
$site_overlay     = in_array($site_overlay, ['light', 'medium', 'strong'], true) ? $site_overlay : '';
$site_bg_fit      = get_field('bg_fit') === 'right' ? 'right' : 'cover';
$site_source      = (string) get_field('title_source');
$site_lead_html   = '';
$site_bg_opts     = $site_block_opts['opts'] ?? [];
$site_has_bg_img  = ($site_bg_opts['background'] ?? '') === 'image' && !empty($site_bg_opts['background_image']);

if ($site_source === 'page') {
    if ($site_post_id && !(is_archive() || is_search() || is_home())) {
        $site_heading = esc_html(get_the_title($site_post_id));
    } elseif (is_archive()) {
        $site_heading = esc_html(wp_strip_all_tags(get_the_archive_title()));
    } elseif (is_home()) {
        $site_heading = esc_html(single_post_title('', false));
    } else {
        $site_heading = '';
    }
} elseif ($site_source === 'term' && $site_heading === '' && $site_lead === '') {
    // Same fallback as the old Category banner: only when no custom text is entered.
    [$site_term_name, $site_term_desc] = site_page_header_term_text();
    if ($site_term_name !== '') {
        $site_heading   = esc_html($site_term_name);
        $site_lead_html = $site_term_desc;
    } elseif (!empty($is_preview)) {
        $site_heading = esc_html__('Archive term name', 'block-startup-theme');
        $site_lead    = __('The term description is shown here on category, tag and taxonomy archives.', 'block-startup-theme');
    }
}

if ($site_heading === '') {
    if (is_search()) {
        /* translators: %s: search query. */
        $site_heading = sprintf(__('Results for “%s”', 'block-startup-theme'), esc_html(get_search_query(false)));
    } elseif ($site_post_id) {
        $site_heading = esc_html(get_the_title($site_post_id));
    }
}

$site_scopes = [];
foreach ((get_field('search_scopes') ?: []) as $site_row) {
    $site_type     = (string) ($site_row['post_type'] ?? '');
    $site_scopes[] = [
        'label'     => (string) ($site_row['label'] ?? ''),
        'post_type' => $site_type === 'all' ? '' : $site_type,
    ];
}

$site_filters = array_filter($site_filters, function ($row) {
    return site_has_link($row['link'] ?? null);
});
$site_current_url = untrailingslashit(home_url((string) ($GLOBALS['wp']->request ?? '')));

$site_classes = [
    'custom-block',
    'block-page-header',
    'page-header--' . $site_layout,
    'page-header--h-' . $site_height,
    'page-header--align-' . $site_text_align,
    'page-header--v-' . $site_valign,
    'page-header--fit-' . $site_bg_fit,
    $site_scheme,
];
if ($site_has_bg_img) {
    $site_classes[] = 'page-header--has-image';
}
if ($site_overlay !== '') {
    $site_classes[] = 'page-header--overlay page-header--overlay-' . $site_overlay;
}
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_classes))); ?>">
    <?php if ($site_overlay !== '') : ?>
        <span class="page-header__overlay" aria-hidden="true"></span>
    <?php endif; ?>
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="page-header__inner<?php echo $site_filters ? ' page-header__inner--aside' : ''; ?>">
            <?php if ($site_crumbs) : ?>
                <nav class="page-header__breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'block-startup-theme'); ?>">
                    <ol>
                        <?php foreach ($site_crumbs as $site_crumb) : ?>
                            <li>
                                <?php if ($site_crumb['url'] !== '') : ?>
                                    <a href="<?php echo esc_url($site_crumb['url']); ?>"><?php echo esc_html($site_crumb['label']); ?></a>
                                <?php else : ?>
                                    <span aria-current="page"><?php echo esc_html($site_crumb['label']); ?></span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <div class="page-header__main">
                <?php if ($site_eyebrow !== '') : ?>
                    <p class="eyebrow"><?php echo esc_html($site_eyebrow); ?></p>
                <?php endif; ?>

                <?php if ($site_meta_tag !== '' || $site_show_date) : ?>
                    <div class="page-header__meta">
                        <?php if ($site_meta_tag !== '') : ?>
                            <span class="tag"><?php echo esc_html($site_meta_tag); ?></span>
                        <?php endif; ?>
                        <?php if ($site_show_date) : ?>
                            <time class="page-header__date" datetime="<?php echo esc_attr(get_the_modified_date('c', $site_post_id)); ?>">
                                <?php
                                /* translators: %s: last modified date. */
                                printf(esc_html__('Updated %s', 'block-startup-theme'), esc_html(get_the_modified_date('', $site_post_id)));
                                ?>
                            </time>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($site_heading !== '') : ?>
                    <h1 class="page-header__title section-heading"><?php echo site_heading_html($site_heading); ?></h1>
                <?php endif; ?>

                <?php if ($site_lead_html !== '') : ?>
                    <div class="page-header__lead section-lead"><?php echo wp_kses_post(false !== strpos($site_lead_html, '<p') ? $site_lead_html : wpautop($site_lead_html)); ?></div>
                <?php elseif ($site_lead !== '') : ?>
                    <p class="page-header__lead section-lead"><?php echo esc_html($site_lead); ?></p>
                <?php endif; ?>

                <?php if ($site_show_search) :
                    echo site_search_form([
                        'placeholder' => (string) get_field('search_placeholder') ?: __('Search…', 'block-startup-theme'),
                        'scopes'      => $site_scopes,
                        'class'       => 'page-header__search',
                    ]);
                endif; ?>

                <?php if ($site_actions) : ?>
                    <div class="page-header__actions">
                        <?php foreach ($site_actions as $site_row) :
                            if (!site_has_link($site_row['link'] ?? null)) {
                                continue;
                            }
                            echo site_button([
                                'link'      => $site_row['link'],
                                'variation' => $site_row['button_style'] ?? 'fill',
                            ]);
                        endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($site_filters) : ?>
                <nav class="page-header__aside" aria-label="<?php esc_attr_e('Filter', 'block-startup-theme'); ?>">
                    <?php foreach ($site_filters as $site_row) :
                        $site_link    = $site_row['link'];
                        $site_current = untrailingslashit($site_link['url']) === $site_current_url; ?>
                        <a class="chip" href="<?php echo esc_url($site_link['url']); ?>"<?php echo $site_current ? ' aria-current="page"' : ''; ?><?php echo !empty($site_link['target']) ? ' target="' . esc_attr($site_link['target']) . '" rel="noopener"' : ''; ?>><?php echo esc_html($site_link['title'] ?: $site_link['url']); ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</section>
