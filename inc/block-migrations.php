<?php
/**
 * Block migrations: convert saved content when theme blocks are combined.
 *
 * Several older blocks were folded into newer ones (see site_block_migration_map()).
 * Any post, page, template, template part or synced pattern that still uses one
 * of them is rewritten once, on the first admin page load after the theme update,
 * into the combined block with its field values carried over. Block Options
 * values and the block's alignment, extra classes and anchor are kept.
 *
 * A revision of each changed post is saved first. Run it by hand with
 *     wp eval 'print_r( site_run_block_migrations( true ) );'   (dry run)
 *     wp eval 'print_r( site_run_block_migrations() );'
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SITE_BLOCK_MIGRATION_VERSION', 1);

/**
 * Old block slug => callable(array $old): array{0: string new slug, 1: array nested data, 2?: array Block Options overrides}.
 * $old holds the old block's own field values by name (Block Options keys excluded).
 *
 * @return array
 */
function site_block_migration_map()
{
    $link = function ($value) {
        return is_array($value) && !empty($value['url']) ? $value : null;
    };
    $buttons = function ($value, $style) use ($link) {
        $value = $link($value);
        return $value ? [['link' => $value, 'style' => $style]] : [];
    };

    $map = [
        // ----- Banners -----
        'hero-default' => function ($old) {
            return ['hero-search', [
                'heading'     => (string) ($old['heading'] ?? ''),
                'layout'      => 'background',
                'overlay'     => 'none',
                'show_search' => 0,
            ], [
                // The old block forced an 800px height; the Background layout's own
                // minimum height matches that, so a saved height is dropped.
                'wrap_height_parallax_height' => '',
            ]];
        },
        'hero-banner-inner-medium' => function ($old) {
            return ['page-header', [
                'heading'         => (string) ($old['heading'] ?? ''),
                'height'          => 'medium',
                'color_scheme'    => 'dark',
                'show_breadcrumb' => 0,
            ]];
        },
        'inner-banner-large' => function ($old, $opts) {
            $overrides = [];
            if (!empty($old['background_image']) && ($opts['wrap_background_background'] ?? '') !== 'image') {
                $overrides['wrap_background_background']       = 'image';
                $overrides['wrap_background_background_image'] = $old['background_image'];
            }
            if (in_array($opts['wrap_background_wrap_size'] ?? '', ['', 'default'], true)) {
                $overrides['wrap_background_wrap_size'] = 'narrow-medium';
            }
            return ['page-header', [
                'eyebrow'         => (string) ($old['title'] ?? ''),
                'heading'         => (string) ($old['heading'] ?? ''),
                'lead'            => (string) ($old['description'] ?? ''),
                'height'          => 'large',
                'text_align'      => 'center',
                'vertical_align'  => 'center',
                // The old block printed dark text straight onto the photo; a medium
                // overlay (which switches to light text) keeps it readable.
                'overlay'         => (!empty($old['background_image']) || ($opts['wrap_background_background'] ?? '') === 'image') ? 'medium' : 'none',
                'color_scheme'    => 'light',
                'show_breadcrumb' => 0,
            ], $overrides];
        },
        'hero-image-color' => function ($old) {
            return ['page-header', [
                'heading'         => (string) ($old['heading'] ?? ''),
                'lead'            => (string) ($old['description'] ?? ''),
                'height'          => 'medium',
                'color_scheme'    => 'dark',
                'bg_fit'          => 'right',
                'show_breadcrumb' => 0,
            ]];
        },
        'hero-category-banner' => function ($old) {
            return ['page-header', [
                'heading'         => (string) ($old['heading'] ?? ''),
                'lead'            => (string) ($old['description'] ?? ''),
                'title_source'    => 'term',
                'height'          => 'medium',
                'color_scheme'    => 'dark',
                'bg_fit'          => 'right',
                'show_breadcrumb' => 0,
            ]];
        },

        // ----- CTAs -----
        'text-cta' => function ($old) use ($buttons) {
            return ['cta-banner', [
                'heading'      => (string) ($old['heading'] ?? ''),
                'buttons'      => $buttons($old['button'] ?? null, 'light'),
                'color_scheme' => ($old['text_color'] ?? 'dark') === 'light' ? 'dark' : 'light',
                'style'        => 'plain',
                'layout'       => 'side',
            ]];
        },
        'cta-one-coulmn' => function ($old, $opts) use ($buttons) {
            $overrides = [];
            $sizes     = ['full_width' => 'full-width', 'narrow' => 'narrow', 'narrow_wide' => 'narrow-wide', 'extra_narrow' => 'extra-narrow'];
            $size      = $old['content_size'] ?? '';
            if (isset($sizes[$size]) && in_array($opts['wrap_background_wrap_size'] ?? '', ['', 'default'], true)) {
                $overrides['wrap_background_wrap_size'] = $sizes[$size];
            }
            return ['cta-banner', [
                'heading'      => (string) ($old['heading'] ?? ''),
                'text'         => (string) ($old['description'] ?? ''),
                'buttons'      => $buttons($old['read_more'] ?? null, 'fill'),
                'style'        => 'plain',
                'layout'       => 'stacked',
                'color_scheme' => 'light',
            ], $overrides];
        },

        // ----- Text & image -----
        '50-50-text-image-cta' => function ($old) use ($link) {
            return ['media-split', [
                'heading'      => (string) ($old['heading'] ?? ''),
                'content'      => (string) ($old['description'] ?? ''),
                'image_a'      => $old['select_image'] ?? '',
                'reverse'      => ($old['image_position'] ?? 'left') === 'right' ? 1 : 0,
                'button'       => $link($old['cta_button'] ?? null) ?: '',
                'button_style' => 'fill',
                'image_style'  => 'single',
                'color_scheme' => 'light',
            ]];
        },
        'cta-two-column' => function ($old) use ($link) {
            $image = $old['image'] ?? '';
            // The old image field returned a URL; store an attachment ID when it is one.
            if (is_string($image) && $image !== '' && !is_numeric($image)) {
                $image = attachment_url_to_postid($image) ?: '';
            }
            return ['media-split', [
                'image_a'      => $image,
                'heading'      => (string) ($old['heading'] ?? ''),
                'sub_heading'  => (string) ($old['sub_heading'] ?? ''),
                'content'      => (string) ($old['content'] ?? ''),
                'button'       => $link($old['read_more'] ?? null) ?: '',
                'button_style' => 'fill',
                'image_style'  => 'small',
                'reverse'      => 0,
                'color_scheme' => 'light',
            ]];
        },
        'text-image-two-columns' => function ($old) {
            $desc = (string) ($old['description'] ?? '');
            return ['media-split', [
                'image_a'     => $old['media'] ?? '',
                'heading'     => (string) ($old['title'] ?? ''),
                'content'     => $desc !== '' ? wpautop(esc_html($desc)) : '',
                'image_style' => 'small',
                'reverse'     => 0,
            ]];
        },

        // ----- Contact -----
        'contact-details' => function ($old) {
            $items = [];
            foreach ((array) ($old['details'] ?? []) as $row) {
                $items[] = [
                    'label' => (string) ($row['heading'] ?? ''),
                    'text'  => (string) ($row['description'] ?? ''),
                ];
            }
            $form = trim((string) ($old['gravity_form'] ?? ''));
            // The old field held a full shortcode; a bare number is a Gravity Forms ID.
            if (ctype_digit($form)) {
                $form = '[gravityform id="' . $form . '" title="false"]';
            }
            return ['contact-form', [
                'heading'        => (string) ($old['heading'] ?? ''),
                'text'           => (string) ($old['sub_heading'] ?? ''),
                'contact_items'  => $items,
                'form_shortcode' => $form,
                'form_position'  => 'right',
                'head_position'  => 'aside',
                'details_style'  => 'text_first',
                'form_card'      => 'shadow',
            ]];
        },

        // ----- Posts -----
        'related-posts' => function ($old) {
            $url = trim((string) ($old['blog_page_link'] ?? ''));
            return ['post-grid', [
                'heading'        => __('Related posts', 'block-startup-theme'),
                'source'         => 'related',
                'number'         => (int) ($old['related_posts_count'] ?? 0) ?: 3,
                'orderby'        => (string) ($old['related_posts_orderby'] ?? 'date') ?: 'date',
                'order'          => (string) ($old['related_posts_order'] ?? 'DESC') ?: 'DESC',
                'header_link'    => $url !== '' ? ['url' => $url, 'title' => __('Back to all posts', 'block-startup-theme'), 'target' => ''] : '',
                'columns'        => '3',
                'color_scheme'   => 'light',
                'show_image'     => 1,
                'show_badge'     => 1,
                'show_date'      => 1,
                'show_read_time' => 1,
                'show_excerpt'   => 1,
                'show_read_more' => 0,
            ]];
        },
    ];

    return apply_filters('site_block_migration_map', $map);
}

/**
 * Old block data split into its own values (by field name) and Block Options values.
 * Repeater rows are rebuilt from the flattened "name_0_sub" keys.
 *
 * @param array $data Block "data" attribute.
 * @return array{0: array, 1: array} [own values, Block Options key => value pairs incl. _keys]
 */
function site_block_migration_split($data)
{
    $own = $opts = [];
    foreach ((array) $data as $key => $value) {
        if (preg_match('/^_?(wrap_background|wrap_height_parallax|spacing)(_|$)/', $key)) {
            $opts[$key] = $value;
        } elseif ($key[0] !== '_') {
            $own[$key] = $value;
        }
    }
    // Rebuild repeaters: "details" => 2 with "details_0_heading" ... into rows.
    foreach ($own as $key => $value) {
        if (!is_numeric($value) || isset($own[$key . '_0'])) {
            continue;
        }
        $rows = [];
        for ($i = 0; $i < (int) $value; $i++) {
            $prefix = $key . '_' . $i . '_';
            foreach ($own as $k => $v) {
                if (strpos($k, $prefix) === 0) {
                    $rows[$i][substr($k, strlen($prefix))] = $v;
                }
            }
        }
        if ($rows) {
            $own[$key] = array_values($rows);
        }
    }
    return [$own, $opts];
}

/**
 * Nested values => flattened SCF block data with _field key references.
 */
function site_block_migration_flatten($fields, $data, $prefix, &$out)
{
    foreach ($fields as $f) {
        $name = $f['name'] ?? '';
        if ($name === '' || !array_key_exists($name, $data)) {
            continue;
        }
        $val  = $data[$name];
        $full = $prefix . $name;
        if ($f['type'] === 'repeater' && is_array($val)) {
            $out[$full]       = count($val);
            $out['_' . $full] = $f['key'];
            foreach (array_values($val) as $i => $row) {
                site_block_migration_flatten($f['sub_fields'], (array) $row, "{$full}_{$i}_", $out);
            }
        } elseif ($f['type'] === 'group' && is_array($val)) {
            $out[$full]       = '';
            $out['_' . $full] = $f['key'];
            site_block_migration_flatten($f['sub_fields'], $val, "{$full}_", $out);
        } else {
            $out[$full]       = $val;
            $out['_' . $full] = $f['key'];
        }
    }
}

/**
 * Convert old blocks in a parsed block list (recursively).
 *
 * @param array $blocks Parsed blocks.
 * @param array $map    Migration map.
 * @param int   $count  Number of converted blocks (by reference).
 * @return array
 */
function site_block_migration_convert($blocks, $map, &$count)
{
    $prefix = 'acf/' . (defined('THEME_ACF_PREFIX') ? THEME_ACF_PREFIX : 'theme') . '-';
    foreach ($blocks as &$block) {
        if (!empty($block['innerBlocks'])) {
            $block['innerBlocks'] = site_block_migration_convert($block['innerBlocks'], $map, $count);
        }
        $name = (string) ($block['blockName'] ?? '');
        if (strpos($name, $prefix) !== 0 || !isset($map[substr($name, strlen($prefix))])) {
            continue;
        }

        [$own, $opts] = site_block_migration_split($block['attrs']['data'] ?? []);
        $result       = call_user_func($map[substr($name, strlen($prefix))], $own, $opts);
        [$new_slug, $values] = $result;
        foreach ($result[2] ?? [] as $key => $value) {
            $opts[$key] = $value;
            if (!isset($opts['_' . $key])) {
                $opts['_' . $key] = site_block_migration_option_key($key);
            }
            // SCF reads a group's values only when the group entry itself exists.
            if (preg_match('/^(wrap_background|wrap_height_parallax|spacing)_/', $key, $group) && !isset($opts[$group[1]])) {
                $opts[$group[1]]       = '';
                $opts['_' . $group[1]] = site_block_migration_option_key($group[1]);
            }
        }

        $new_name = $prefix . $new_slug;
        $fields   = [];
        foreach (acf_get_field_groups(['block' => $new_name]) as $group) {
            if ($group['key'] !== 'group_block_options') {
                $fields = array_merge($fields, acf_get_fields($group['key']) ?: []);
            }
        }
        $flat = [];
        site_block_migration_flatten($fields, $values, '', $flat);

        $block['blockName']     = $new_name;
        $block['attrs']['name'] = $new_name;
        $block['attrs']['data'] = $flat + array_filter($opts, function ($v) { return $v !== null; });
        $count++;
    }
    return $blocks;
}

/**
 * Field key for a Block Options value name, e.g. wrap_background_wrap_size.
 */
function site_block_migration_option_key($name)
{
    static $keys = null;
    if ($keys === null) {
        $keys = [];
        $collect = function ($fields, $prefix) use (&$collect, &$keys) {
            foreach ($fields as $f) {
                if (($f['name'] ?? '') === '') {
                    continue;
                }
                $keys[$prefix . $f['name']] = $f['key'];
                if (!empty($f['sub_fields']) && $f['type'] === 'group') {
                    $collect($f['sub_fields'], $prefix . $f['name'] . '_');
                }
            }
        };
        $collect(acf_get_fields('group_block_options') ?: [], '');
    }
    return $keys[$name] ?? '';
}

/**
 * Run the migrations over all content.
 *
 * @param bool $dry_run Report only, save nothing.
 * @return array Post ID => number of converted blocks.
 */
function site_run_block_migrations($dry_run = false)
{
    global $wpdb;
    if (!function_exists('acf_get_field_groups')) {
        return [];
    }
    $map    = site_block_migration_map();
    $prefix = 'acf/' . (defined('THEME_ACF_PREFIX') ? THEME_ACF_PREFIX : 'theme') . '-';
    $like   = [];
    foreach (array_keys($map) as $slug) {
        $like[] = $wpdb->prepare('post_content LIKE %s', '%' . $wpdb->esc_like('wp:' . $prefix . $slug . ' ') . '%');
    }
    $ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('revision', 'auto-draft') AND (" . implode(' OR ', $like) . ')');

    $report = [];
    foreach ($ids as $id) {
        $post  = get_post($id);
        $count = 0;
        $new   = serialize_blocks(site_block_migration_convert(parse_blocks($post->post_content), $map, $count));
        if (!$count) {
            continue;
        }
        $report[$id] = $count;
        if ($dry_run) {
            continue;
        }
        if (wp_revisions_enabled($post)) {
            wp_save_post_revision($id);
        }
        // Direct update: no content filters may touch the block JSON.
        $wpdb->update($wpdb->posts, ['post_content' => $new], ['ID' => $id]);
        clean_post_cache($id);
    }
    return $report;
}

/*
 * Run once per site after the theme update, on an admin page load.
 */
add_action('admin_init', function () {
    if ((int) get_option('site_block_migration_version', 0) >= SITE_BLOCK_MIGRATION_VERSION || !current_user_can('edit_theme_options')) {
        return;
    }
    $report = site_run_block_migrations();
    update_option('site_block_migration_version', SITE_BLOCK_MIGRATION_VERSION, false);
    if ($report) {
        set_transient('site_block_migration_notice', array_sum($report) . '|' . count($report), DAY_IN_SECONDS);
    }
});

add_action('admin_notices', function () {
    $notice = get_transient('site_block_migration_notice');
    if (!$notice || !current_user_can('edit_theme_options')) {
        return;
    }
    delete_transient('site_block_migration_notice');
    [$blocks, $posts] = array_map('intval', explode('|', $notice));
    printf(
        '<div class="notice notice-info is-dismissible"><p>%s</p></div>',
        esc_html(sprintf(
            /* translators: 1: number of blocks, 2: number of posts */
            __('Block Startup Theme: %1$d block(s) in %2$d post(s), page(s) or template(s) were converted to the combined blocks. A revision of each was saved first.', 'block-startup-theme'),
            $blocks,
            $posts
        ))
    );
});
