<?php
/**
 * Block Name: Content with Sidebar
 * Description: Long-form content (feature image, rich text, people, tags, previous / next) beside a stack of sidebar cards: details, links or a numbered menu, text and button, latest posts, topics and an image.
 * Block Keywords: content, sidebar, article, prose, details, links, topics, collection, single
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_content_sidebar');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if (!function_exists('site_content_sidebar_card_class')) {
    /**
     * Classes for a sidebar card from its "card_scheme" value. Light = white card with shadow.
     *
     * @param string $scheme light|tint|dark|brand.
     * @return string
     */
    function site_content_sidebar_card_class($scheme)
    {
        $class = site_scheme_class($scheme);
        return 'sidebar-card ' . ($class !== '' ? $class : 'sidebar-card--plain');
    }
}

if (!function_exists('site_content_sidebar_date')) {
    /**
     * A date picker value (Y-m-d or Ymd) as a timestamp in the site time zone.
     *
     * @param mixed $value Field value.
     * @return int 0 when empty or invalid.
     */
    function site_content_sidebar_date($value)
    {
        $value = preg_replace('/[^0-9]/', '', (string) $value);
        if (strlen($value) !== 8) {
            return 0;
        }
        $date = DateTimeImmutable::createFromFormat('!Ymd', $value, wp_timezone());
        return $date ? $date->getTimestamp() : 0;
    }
}

if (!function_exists('site_content_sidebar_is_current')) {
    /**
     * Whether a URL points at the page being viewed.
     *
     * @param string $url Link URL.
     * @return bool
     */
    function site_content_sidebar_is_current($url)
    {
        static $current = null;
        if ($current === null) {
            $current = '';
            $request = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
            if ($request !== '') {
                $current = untrailingslashit(strtok(home_url($request), '#'));
            }
        }
        $url = untrailingslashit(strtok((string) $url, '#'));
        if ($url === '' || $current === '') {
            return false;
        }
        if ($url === $current) {
            return true;
        }
        $id = get_queried_object_id();
        return $id && $url === untrailingslashit((string) get_permalink($id));
    }
}

if (!function_exists('site_content_sidebar_initials')) {
    /**
     * Up to two initials for a name.
     *
     * @param string $name Full name.
     * @return string
     */
    function site_content_sidebar_initials($name)
    {
        $out = '';
        foreach (preg_split('/\s+/', trim((string) $name)) as $part) {
            if ($part !== '') {
                $out .= function_exists('mb_substr') ? mb_substr($part, 0, 1) : substr($part, 0, 1);
            }
            if (strlen($out) >= 2) {
                break;
            }
        }
        return function_exists('mb_strtoupper') ? mb_strtoupper($out) : strtoupper($out);
    }
}

$site_feature  = site_block_image(get_field('feature_image'), 'large', ['class' => 'content-sidebar__feature-img']);
$site_content  = (string) get_field('content');
$site_people_h = (string) get_field('people_heading');
$site_people   = get_field('people') ?: [];
$site_tags     = get_field('tags') ?: [];
$site_pager    = get_field('pager') ?: [];
$site_sidebar  = get_field('sidebar') ?: [];
$site_position = get_field('sidebar_position') === 'left' ? 'left' : 'right';
$site_sticky   = (bool) get_field('sticky');
$site_boxed    = (bool) get_field('boxed_numbers');

$site_classes = [
    'custom-block',
    'block-content-sidebar',
    'content-sidebar--' . $site_position,
    $site_sticky ? 'is-sticky' : '',
    $site_boxed ? 'has-boxed-numbers' : '',
    $site_sidebar ? '' : 'no-sidebar',
];

ob_start();
?>
<article class="content-sidebar__main">
    <?php if ($site_feature) : ?>
        <figure class="content-sidebar__feature"><?php echo $site_feature; ?></figure>
    <?php endif; ?>

    <?php if (trim($site_content) !== '') : ?>
        <div class="content-sidebar__prose"><?php echo wp_kses_post($site_content); ?></div>
    <?php elseif (!empty($is_preview)) : ?>
        <p class="content-sidebar__note"><?php esc_html_e('Add content in the block settings.', 'block-startup-theme'); ?></p>
    <?php endif; ?>

    <?php if ($site_people) : ?>
        <div class="content-sidebar__people">
            <?php if ($site_people_h !== '') : ?>
                <h2 class="content-sidebar__people-title"><?php echo esc_html($site_people_h); ?></h2>
            <?php endif; ?>
            <ul class="people-list">
                <?php foreach ($site_people as $site_person) :
                    $site_name = trim((string) ($site_person['name'] ?? ''));
                    if ($site_name === '') {
                        continue;
                    }
                    $site_photo = site_block_image($site_person['photo'] ?? null, 'thumbnail', ['class' => 'person__img', 'alt' => '']);
                    ?>
                    <li class="person">
                        <span class="person__avatar" aria-hidden="true"><?php echo $site_photo ?: esc_html(site_content_sidebar_initials($site_name)); ?></span>
                        <div>
                            <p class="person__name"><?php echo esc_html($site_name); ?></p>
                            <?php if (!empty($site_person['role'])) : ?>
                                <p class="person__role"><?php echo esc_html($site_person['role']); ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($site_tags) : ?>
        <div class="content-sidebar__footer">
            <ul class="content-sidebar__tags">
                <?php foreach ($site_tags as $site_tag) :
                    $site_text = trim((string) ($site_tag['text'] ?? ''));
                    if ($site_text === '') {
                        continue;
                    } ?>
                    <li>
                        <?php if (!empty($site_tag['link'])) : ?>
                            <a class="tag" href="<?php echo esc_url($site_tag['link']); ?>"><?php echo esc_html($site_text); ?></a>
                        <?php else : ?>
                            <span class="tag tag--neutral"><?php echo esc_html($site_text); ?></span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php
    $site_prev = $site_pager['prev'] ?? null;
    $site_next = $site_pager['next'] ?? null;
    if (site_has_link($site_prev) || site_has_link($site_next)) : ?>
        <nav class="content-sidebar__pager" aria-label="<?php esc_attr_e('Previous and next', 'block-startup-theme'); ?>">
            <?php foreach (['prev' => $site_prev, 'next' => $site_next] as $site_dir => $site_link) :
                if (!site_has_link($site_link)) {
                    continue;
                }
                $site_url   = is_array($site_link) ? $site_link['url'] : $site_link;
                $site_title = is_array($site_link) ? (string) ($site_link['title'] ?? '') : '';
                $site_blank = is_array($site_link) && ($site_link['target'] ?? '') === '_blank';
                ?>
                <a class="pager-link pager-link--<?php echo esc_attr($site_dir); ?>" href="<?php echo esc_url($site_url); ?>" rel="<?php echo $site_dir === 'prev' ? 'prev' : 'next'; ?>"<?php echo $site_blank ? ' target="_blank"' : ''; ?>>
                    <span class="pager-link__arrow" aria-hidden="true"></span>
                    <span class="pager-link__text">
                        <span class="pager-link__label"><?php echo $site_dir === 'prev' ? esc_html__('Previous', 'block-startup-theme') : esc_html__('Next', 'block-startup-theme'); ?></span>
                        <?php if ($site_title !== '') : ?>
                            <span class="pager-link__title"><?php echo esc_html($site_title); ?></span>
                        <?php endif; ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</article>
<?php
$site_main_html = ob_get_clean();

ob_start();
if ($site_sidebar) : ?>
<aside class="content-sidebar__aside" aria-label="<?php esc_attr_e('Sidebar', 'block-startup-theme'); ?>">
    <?php foreach ($site_sidebar as $site_card) :
        $site_layout = $site_card['acf_fc_layout'] ?? '';
        $site_title  = trim((string) ($site_card['title'] ?? ''));
        $site_cls    = site_content_sidebar_card_class($site_card['card_scheme'] ?? 'light');

        switch ($site_layout) {

            case 'details':
                $site_date = site_content_sidebar_date($site_card['date'] ?? '');
                $site_rows = array_filter((array) ($site_card['rows'] ?? []), function ($row) {
                    return trim((string) ($row['label'] ?? '')) !== '' || trim((string) ($row['value'] ?? '')) !== '';
                });
                if (!$site_date && !$site_rows && $site_title === '') {
                    break;
                } ?>
                <div class="<?php echo esc_attr($site_cls); ?>">
                    <?php if ($site_title !== '') : ?>
                        <h2 class="sidebar-card__title"><?php echo esc_html($site_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($site_date) : ?>
                        <div class="sidebar-date">
                            <time class="date-badge" datetime="<?php echo esc_attr(wp_date('Y-m-d', $site_date)); ?>">
                                <span class="date-badge__day"><?php echo esc_html(wp_date('d', $site_date)); ?></span>
                                <span class="date-badge__month"><?php echo esc_html(wp_date('M', $site_date)); ?></span>
                                <span class="sr-only"><?php echo esc_html(wp_date('Y', $site_date)); ?></span>
                            </time>
                            <div>
                                <?php if (!empty($site_card['date_label'])) : ?>
                                    <p class="sidebar-date__label"><?php echo esc_html($site_card['date_label']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($site_card['date_time'])) : ?>
                                    <p class="sidebar-date__time"><?php echo esc_html($site_card['date_time']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($site_rows) : ?>
                        <dl class="detail-list">
                            <?php foreach ($site_rows as $site_row) : ?>
                                <div>
                                    <dt><?php echo esc_html($site_row['label'] ?? ''); ?></dt>
                                    <dd>
                                        <?php if (!empty($site_row['link'])) : ?>
                                            <a href="<?php echo esc_url($site_row['link']); ?>"><?php echo esc_html($site_row['value'] ?? ''); ?></a>
                                        <?php else : ?>
                                            <?php echo esc_html($site_row['value'] ?? ''); ?>
                                        <?php endif; ?>
                                    </dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    <?php endif; ?>
                </div>
                <?php
                break;

            case 'links':
                $site_links = array_values(array_filter(wp_list_pluck((array) ($site_card['links'] ?? []), 'link'), 'site_has_link'));
                $site_foot  = $site_card['footer_link'] ?? null;
                if (!$site_links && !site_has_link($site_foot)) {
                    break;
                }
                $site_menu = ($site_card['style'] ?? '') === 'menu';

                if ($site_menu) :
                    $site_current = 0;
                    foreach ($site_links as $site_i => $site_l) {
                        if (!$site_current && empty($is_preview) && site_content_sidebar_is_current($site_l['url'])) {
                            $site_current = $site_i + 1;
                        }
                    } ?>
                    <details class="<?php echo esc_attr($site_cls); ?> sidebar-menu" open>
                        <summary class="sidebar-menu__summary">
                            <span class="sidebar-card__title"><?php echo esc_html($site_title !== '' ? $site_title : __('In this section', 'block-startup-theme')); ?></span>
                            <?php if ($site_current) : ?>
                                <span class="sidebar-menu__count"><?php echo esc_html($site_current . ' / ' . count($site_links)); ?></span>
                            <?php endif; ?>
                            <span class="sidebar-menu__chevron" aria-hidden="true"></span>
                        </summary>
                        <ol class="sidebar-menu__list">
                            <?php foreach ($site_links as $site_i => $site_l) : ?>
                                <li><a href="<?php echo esc_url($site_l['url']); ?>"<?php echo ($site_i + 1 === $site_current) ? ' aria-current="page"' : ''; ?><?php echo ($site_l['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($site_l['title'] ?: $site_l['url']); ?></a></li>
                            <?php endforeach; ?>
                        </ol>
                        <?php if (site_has_link($site_foot)) : ?>
                            <div class="sidebar-menu__footer">
                                <ul class="link-list">
                                    <li><a href="<?php echo esc_url($site_foot['url']); ?>"<?php echo ($site_foot['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($site_foot['title'] ?: $site_foot['url']); ?></a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </details>
                <?php else :
                    if (site_has_link($site_foot)) {
                        $site_links[] = $site_foot;
                    } ?>
                    <div class="<?php echo esc_attr($site_cls); ?>">
                        <?php if ($site_title !== '') : ?>
                            <h2 class="sidebar-card__title"><?php echo esc_html($site_title); ?></h2>
                        <?php endif; ?>
                        <ul class="link-list">
                            <?php foreach ($site_links as $site_l) : ?>
                                <li><a href="<?php echo esc_url($site_l['url']); ?>"<?php echo ($site_l['target'] ?? '') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($site_l['title'] ?: $site_l['url']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif;
                break;

            case 'text_card':
                $site_text = trim((string) ($site_card['text'] ?? ''));
                $site_btn  = $site_card['button'] ?? null;
                if ($site_title === '' && $site_text === '' && !site_has_link($site_btn)) {
                    break;
                } ?>
                <div class="<?php echo esc_attr($site_cls); ?> sidebar-card--cta">
                    <?php if ($site_title !== '') : ?>
                        <h2 class="sidebar-card__title"><?php echo esc_html($site_title); ?></h2>
                    <?php endif; ?>
                    <?php if ($site_text !== '') : ?>
                        <p class="sidebar-card__text"><?php echo nl2br(esc_html($site_text)); ?></p>
                    <?php endif; ?>
                    <?php if (site_has_link($site_btn)) : ?>
                        <div class="sidebar-card__button">
                            <?php echo site_button(['link' => $site_btn, 'variation' => $site_card['button_style'] ?? 'fill']); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php
                break;

            case 'latest_posts':
                $site_type = sanitize_key($site_card['post_type'] ?? 'post') ?: 'post';
                if (!post_type_exists($site_type)) {
                    break;
                }
                $site_query = new WP_Query([
                    'post_type'           => $site_type,
                    'post_status'         => 'publish',
                    'posts_per_page'      => max(1, min(10, (int) ($site_card['number'] ?? 3))),
                    'post__not_in'        => array_filter([get_the_ID()]),
                    'ignore_sticky_posts' => true,
                    'no_found_rows'       => true,
                ]);
                if (!$site_query->have_posts()) {
                    break;
                } ?>
                <div class="<?php echo esc_attr($site_cls); ?>">
                    <?php if ($site_title !== '') : ?>
                        <h2 class="sidebar-card__title"><?php echo esc_html($site_title); ?></h2>
                    <?php endif; ?>
                    <ul class="post-list">
                        <?php while ($site_query->have_posts()) :
                            $site_query->the_post(); ?>
                            <li>
                                <a href="<?php the_permalink(); ?>">
                                    <?php if (!empty($site_card['show_date'])) : ?>
                                        <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                    <?php endif; ?>
                                    <span><?php echo esc_html(get_the_title() ?: __('(no title)', 'block-startup-theme')); ?></span>
                                </a>
                            </li>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    </ul>
                </div>
                <?php
                break;

            case 'topics':
                $site_tax = sanitize_key($site_card['taxonomy'] ?? 'category') ?: 'category';
                if (!taxonomy_exists($site_tax)) {
                    break;
                }
                $site_max   = max(1, min(30, (int) ($site_card['number'] ?? 8)));
                $site_terms = [];
                if (($site_card['source'] ?? '') === 'current' && get_the_ID()) {
                    $site_terms = get_the_terms(get_the_ID(), $site_tax);
                    $site_terms = is_array($site_terms) ? array_slice($site_terms, 0, $site_max) : [];
                }
                if (!$site_terms) {
                    $site_terms = get_terms([
                        'taxonomy'   => $site_tax,
                        'orderby'    => 'count',
                        'order'      => 'DESC',
                        'number'     => $site_max,
                        'hide_empty' => true,
                    ]);
                }
                if (is_wp_error($site_terms) || !$site_terms) {
                    break;
                } ?>
                <div class="<?php echo esc_attr($site_cls); ?>">
                    <?php if ($site_title !== '') : ?>
                        <h2 class="sidebar-card__title"><?php echo esc_html($site_title); ?></h2>
                    <?php endif; ?>
                    <ul class="chip-list">
                        <?php foreach ($site_terms as $site_term) :
                            $site_term_link = get_term_link($site_term);
                            if (is_wp_error($site_term_link)) {
                                continue;
                            } ?>
                            <li><a class="chip" href="<?php echo esc_url($site_term_link); ?>"><?php echo esc_html($site_term->name); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php
                break;

            case 'image':
                $site_img = site_block_image($site_card['image'] ?? null, 'medium_large');
                if ($site_img) : ?>
                    <figure class="sidebar-cover"><?php echo $site_img; ?></figure>
                <?php endif;
                break;
        }
    endforeach; ?>
</aside>
<?php endif;
$site_aside_html = ob_get_clean();
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="<?php echo esc_attr(implode(' ', array_filter($site_classes))); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <div class="content-sidebar__inner">
            <?php
            // Left sidebar comes first in the markup, so it also sits above the content on phones.
            if ($site_position === 'left') {
                echo $site_aside_html . $site_main_html;
            } else {
                echo $site_main_html . $site_aside_html;
            }
            ?>
        </div>
    </div>
</section>
