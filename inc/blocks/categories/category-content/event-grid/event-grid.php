<?php
/**
 * Block Name: Event Grid
 * Description: Events entered by hand, shown as date-badge cards or a dated list. Can show upcoming or past events and group them by month. Needs no events plugin.
 * Block Keywords: events, calendar, webinar, training, upcoming, past, recordings, dates
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

$site_block_opts = site_render_block_options($block, 'site_event_grid');
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

if (!function_exists('site_event_grid_timestamp')) {
    /**
     * A date picker value (Y-m-d or Ymd) as a timestamp at midnight in the site time zone.
     *
     * @param mixed $value Field value.
     * @return int 0 when empty or invalid.
     */
    function site_event_grid_timestamp($value)
    {
        $value = preg_replace('/[^0-9]/', '', (string) $value);
        if (strlen($value) !== 8) {
            return 0;
        }
        $date = DateTimeImmutable::createFromFormat('!Ymd', $value, wp_timezone());
        return $date ? $date->getTimestamp() : 0;
    }
}

if (!function_exists('site_event_grid_range')) {
    /**
     * Readable date, or date range, for the list layout and screen readers.
     *
     * @param int $start Start timestamp.
     * @param int $end   End timestamp (0 for one-day events).
     * @return string
     */
    function site_event_grid_range($start, $end)
    {
        if (!$end || wp_date('Ymd', $end) === wp_date('Ymd', $start)) {
            return wp_date('M j, Y', $start);
        }
        if (wp_date('Ym', $end) === wp_date('Ym', $start)) {
            return wp_date('M j', $start) . '–' . wp_date('j, Y', $end);
        }
        if (wp_date('Y', $end) === wp_date('Y', $start)) {
            return wp_date('M j', $start) . ' – ' . wp_date('M j, Y', $end);
        }
        return wp_date('M j, Y', $start) . ' – ' . wp_date('M j, Y', $end);
    }
}

$site_eyebrow      = (string) get_field('eyebrow');
$site_heading      = (string) get_field('heading');
$site_header_link  = get_field('header_link');
$site_show         = get_field('show') ?: 'upcoming';
$site_order        = get_field('order') === 'desc' ? 'desc' : 'asc';
$site_layout       = get_field('layout') === 'list' ? 'list' : 'grid';
$site_by_month     = (bool) get_field('group_by_month');
$site_columns      = max(2, min(4, (int) (get_field('columns') ?: 3)));
$site_limit        = max(0, (int) get_field('limit'));
$site_btn_style    = get_field('button_style') ?: 'outline';
$site_btn_label    = (string) get_field('button_label');
$site_more_link    = get_field('more_link');
$site_empty        = (string) get_field('empty_message');
$site_today        = site_event_grid_timestamp(current_time('Ymd'));

// Clean, filter and sort the events.
$site_events = [];
foreach ((array) (get_field('events') ?: []) as $site_row) {
    $site_start = site_event_grid_timestamp($site_row['start_date'] ?? '');
    $site_title = trim((string) ($site_row['title'] ?? ''));
    if (!$site_start || $site_title === '') {
        continue;
    }
    $site_end = site_event_grid_timestamp($site_row['end_date'] ?? '');
    if ($site_end && $site_end < $site_start) {
        $site_end = 0;
    }
    $site_is_past = max($site_start, $site_end) < $site_today;
    if (($site_show === 'upcoming' && $site_is_past) || ($site_show === 'past' && !$site_is_past)) {
        continue;
    }
    $site_events[] = $site_row + ['_start' => $site_start, '_end' => $site_end, '_title' => $site_title];
}
usort($site_events, function ($a, $b) use ($site_order) {
    return $site_order === 'desc' ? $b['_start'] <=> $a['_start'] : $a['_start'] <=> $b['_start'];
});
if ($site_limit) {
    $site_events = array_slice($site_events, 0, $site_limit);
}

// Nothing to show and no message: print nothing on the site, a hint in the editor.
if (!$site_events && $site_empty === '') {
    if (!empty($is_preview)) {
        echo '<p class="block-event-grid__note">' . esc_html__('Event Grid: no events match these settings, so nothing shows on the site.', 'block-startup-theme') . '</p>';
    }
    return;
}

// Groups: one per month, or one unnamed group.
$site_groups = [];
foreach ($site_events as $site_event) {
    $site_key = $site_by_month ? wp_date('Y-m', $site_event['_start']) : 'all';
    if (!isset($site_groups[$site_key])) {
        $site_groups[$site_key] = [
            'label'  => $site_by_month ? wp_date('F Y', $site_event['_start']) : '',
            'events' => [],
        ];
    }
    $site_groups[$site_key]['events'][] = $site_event;
}
// Heading levels: block heading h2, then month h3, then event titles.
$site_heading_tag = ($site_heading !== '') ? 'h3' : 'h2';
$site_title_tag   = 'h' . (2 + ($site_heading !== '' ? 1 : 0) + ($site_by_month ? 1 : 0));
?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>" class="custom-block block-event-grid event-grid--<?php echo esc_attr($site_layout); ?>">
    <div class="wrap <?php echo esc_attr($site_block_opts['class']); ?>">
        <?php
        echo site_section_head([
            'eyebrow'    => $site_eyebrow,
            'heading'    => $site_heading,
            'link'       => $site_header_link,
            'link_style' => get_field('header_link_style') ?: 'outline',
        ]);
        ?>

        <?php if (!$site_events) : ?>
            <p class="event-grid__empty"><?php echo esc_html($site_empty); ?></p>
        <?php endif; ?>

        <?php foreach ($site_groups as $site_group) : ?>
            <div class="event-grid__group">
                <?php if ($site_group['label'] !== '') :
                    $site_count = count($site_group['events']); ?>
                    <<?php echo $site_heading_tag; ?> class="event-grid__month">
                        <?php echo esc_html($site_group['label']); ?>
                        <span class="event-grid__count"><?php echo esc_html(sprintf(_n('%d event', '%d events', $site_count, 'block-startup-theme'), $site_count)); ?></span>
                    </<?php echo $site_heading_tag; ?>>
                <?php endif; ?>

                <?php if ($site_layout === 'grid') : ?>
                    <div class="grid-cols grid-cols--<?php echo esc_attr($site_columns); ?> event-grid__cards">
                        <?php foreach ($site_group['events'] as $site_event) :
                            $site_link     = $site_event['link'] ?? null;
                            $site_has_link = site_has_link($site_link);
                            $site_url      = $site_has_link ? (is_array($site_link) ? $site_link['url'] : $site_link) : '';
                            $site_target   = is_array($site_link) && ($site_link['target'] ?? '') === '_blank';
                            $site_image    = site_block_image($site_event['image'] ?? null, 'medium_large', ['class' => 'event-card__img', 'loading' => 'lazy']);
                            ?>
                            <article class="event-card<?php echo $site_image ? ' has-image' : ''; ?>">
                                <?php if ($site_image) : ?>
                                    <figure class="event-card__media"><?php echo $site_image; ?></figure>
                                <?php endif; ?>
                                <div class="event-card__body">
                                    <div class="event-card__head">
                                        <time class="event-card__date" datetime="<?php echo esc_attr(wp_date('Y-m-d', $site_event['_start'])); ?>">
                                            <span class="event-card__day"><?php echo esc_html(wp_date('d', $site_event['_start'])); ?></span>
                                            <span class="event-card__month"><?php echo esc_html(wp_date('M', $site_event['_start'])); ?></span>
                                            <?php if ($site_event['_end']) : ?>
                                                <span class="sr-only"><?php echo esc_html(site_event_grid_range($site_event['_start'], $site_event['_end'])); ?></span>
                                            <?php endif; ?>
                                        </time>
                                        <div class="event-card__info">
                                            <?php if (!empty($site_event['type'])) : ?>
                                                <p class="event-card__kind"><?php echo esc_html($site_event['type']); ?></p>
                                            <?php endif; ?>
                                            <?php if ($site_event['_end']) : ?>
                                                <p class="event-card__time"><?php echo esc_html(site_event_grid_range($site_event['_start'], $site_event['_end'])); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($site_event['time'])) : ?>
                                                <p class="event-card__time"><?php echo esc_html($site_event['time']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <<?php echo $site_title_tag; ?> class="event-card__title">
                                        <?php if ($site_has_link) : ?>
                                            <a href="<?php echo esc_url($site_url); ?>"<?php echo $site_target ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($site_event['_title']); ?></a>
                                        <?php else : ?>
                                            <?php echo esc_html($site_event['_title']); ?>
                                        <?php endif; ?>
                                    </<?php echo $site_title_tag; ?>>
                                    <?php if (!empty($site_event['text'])) : ?>
                                        <p class="event-card__excerpt"><?php echo esc_html($site_event['text']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($site_event['location'])) : ?>
                                        <p class="event-card__location"><?php echo esc_html($site_event['location']); ?></p>
                                    <?php endif; ?>
                                    <?php if ($site_has_link) : ?>
                                        <div class="event-card__cta">
                                            <?php echo site_button([
                                                'link'      => $site_link,
                                                'label'     => (is_array($site_link) && !empty($site_link['title'])) ? '' : $site_btn_label,
                                                'variation' => $site_btn_style,
                                                'attrs'     => ['tabindex' => '-1', 'aria-hidden' => 'true'],
                                            ]); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <ol class="event-list">
                        <?php foreach ($site_group['events'] as $site_event) :
                            $site_link     = $site_event['link'] ?? null;
                            $site_has_link = site_has_link($site_link);
                            $site_url      = $site_has_link ? (is_array($site_link) ? $site_link['url'] : $site_link) : '';
                            $site_target   = is_array($site_link) && ($site_link['target'] ?? '') === '_blank';
                            ?>
                            <li class="event-row">
                                <div class="event-row__when">
                                    <time class="event-row__date" datetime="<?php echo esc_attr(wp_date('Y-m-d', $site_event['_start'])); ?>"><?php echo esc_html(site_event_grid_range($site_event['_start'], $site_event['_end'])); ?></time>
                                    <?php if (!empty($site_event['time'])) : ?>
                                        <span class="event-row__time"><?php echo esc_html($site_event['time']); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="event-row__body">
                                    <?php if (!empty($site_event['type'])) : ?>
                                        <p class="event-row__kind"><?php echo esc_html($site_event['type']); ?></p>
                                    <?php endif; ?>
                                    <<?php echo $site_title_tag; ?> class="event-row__title">
                                        <?php if ($site_has_link) : ?>
                                            <a href="<?php echo esc_url($site_url); ?>"<?php echo $site_target ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($site_event['_title']); ?></a>
                                        <?php else : ?>
                                            <?php echo esc_html($site_event['_title']); ?>
                                        <?php endif; ?>
                                    </<?php echo $site_title_tag; ?>>
                                    <?php if (!empty($site_event['text'])) : ?>
                                        <p class="event-row__by"><?php echo esc_html($site_event['text']); ?></p>
                                    <?php endif; ?>
                                    <?php if (!empty($site_event['location'])) : ?>
                                        <p class="event-card__location"><?php echo esc_html($site_event['location']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($site_has_link) : ?>
                                    <div class="event-row__cta">
                                        <?php echo site_button([
                                            'link'      => $site_link,
                                            'label'     => (is_array($site_link) && !empty($site_link['title'])) ? '' : $site_btn_label,
                                            'variation' => $site_btn_style,
                                        ]); ?>
                                    </div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php if (site_has_link($site_more_link)) : ?>
            <div class="event-grid__more">
                <?php echo site_button(['link' => $site_more_link, 'variation' => get_field('more_link_style') ?: 'outline']); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
