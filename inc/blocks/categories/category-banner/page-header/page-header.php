<?php
/**
 * Block Name: Banner – Page Header
 * Description: Inner page title band: breadcrumb, eyebrow or tag and date, heading, lead, buttons, optional search and filter links.
 * Block Keywords: page header, banner, title, breadcrumb, inner, search, filters
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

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
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-page-header page-header--<?php echo esc_attr($site_layout); ?> <?php echo esc_attr($site_scheme); ?>">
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

                <?php if ($site_lead !== '') : ?>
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
