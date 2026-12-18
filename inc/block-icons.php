<?php
/**
 * Block Icons: choose the editor icon of each theme block from the admin
 * (Appearance > Block Icons) instead of editing code.
 *
 * Icon priority when a block is registered:
 *   1. Icon chosen for that block on the Block Icons screen
 *   2. "Block Icon:" in the block's PHP header
 *   3. Default icon chosen on the Block Icons screen
 *   4. Theme default (assets/images/block-feature-img.svg or a built-in square)
 *
 * Stored in the `theme_block_icons` option as:
 *   [ 'default' => ['type' => 'dashicon'|'svg', 'value' => slug|attachment ID], 'acf/theme-x' => [...] ]
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

const THEME_BLOCK_ICONS_OPTION = 'theme_block_icons';

/**
 * Saved icon choices.
 *
 * @return array
 */
function theme_block_icon_settings()
{
    $saved = get_option(THEME_BLOCK_ICONS_OPTION, []);
    return is_array($saved) ? $saved : [];
}

/**
 * All Dashicon slugs available in this WordPress install (without the "dashicons-" prefix).
 *
 * @return string[]
 */
function theme_get_dashicons()
{
    static $icons = null;
    if ($icons !== null) {
        return $icons;
    }

    $icons = get_transient('theme_dashicons_list_' . get_bloginfo('version'));
    if (is_array($icons)) {
        return $icons;
    }

    $icons = [];
    $css   = ABSPATH . WPINC . '/css/dashicons.css';
    if (is_readable($css) && preg_match_all('/\.dashicons-([a-z0-9-]+)::?before/', file_get_contents($css), $m)) {
        $icons = array_values(array_diff(array_unique($m[1]), ['before']));
        sort($icons);
    }
    set_transient('theme_dashicons_list_' . get_bloginfo('version'), $icons, MONTH_IN_SECONDS);

    return $icons;
}

/**
 * Allowed SVG markup for block icons.
 *
 * @return array
 */
function theme_block_icon_svg_kses()
{
    $common = ['fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'fill-rule' => true, 'clip-rule' => true, 'opacity' => true, 'fill-opacity' => true, 'stroke-opacity' => true, 'stroke-miterlimit' => true, 'transform' => true, 'class' => true];
    return [
        'svg'      => $common + ['xmlns' => true, 'width' => true, 'height' => true, 'viewbox' => true, 'role' => true, 'aria-hidden' => true, 'focusable' => true],
        'g'        => $common,
        'path'     => $common + ['d' => true],
        'rect'     => $common + ['x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true],
        'circle'   => $common + ['cx' => true, 'cy' => true, 'r' => true],
        'ellipse'  => $common + ['cx' => true, 'cy' => true, 'rx' => true, 'ry' => true],
        'line'     => $common + ['x1' => true, 'y1' => true, 'x2' => true, 'y2' => true],
        'polyline' => $common + ['points' => true],
        'polygon'  => $common + ['points' => true],
        'title'    => [],
    ];
}

/**
 * Move an SVG's CSS colours into plain attributes.
 *
 * Design tools (Illustrator, Figma) often colour shapes with a <style> block
 * (.st0{fill:#fff}) or style="" attributes. Both are removed when the icon is
 * sanitised, which would leave every shape black. This copies the simple
 * presentation properties (fill, stroke, opacity...) onto each element as
 * attributes first, and drops elements hidden with display:none.
 *
 * @param string $svg Raw SVG file contents.
 * @return string SVG markup (unchanged if it cannot be parsed).
 */
function theme_svg_styles_to_attributes($svg)
{
    if (!class_exists('DOMDocument') || stripos($svg, '<svg') === false) {
        return $svg;
    }
    $allowed = ['fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit',
        'fill-rule', 'clip-rule', 'opacity', 'fill-opacity', 'stroke-opacity'];

    $parse_decls = function ($text) {
        $out = [];
        foreach (explode(';', (string) $text) as $decl) {
            $parts = explode(':', $decl, 2);
            if (count($parts) === 2) {
                $out[strtolower(trim($parts[0]))] = trim($parts[1]);
            }
        }
        return $out;
    };

    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    // LIBXML_NONET: never fetch external entities or DTDs.
    $loaded = $doc->loadXML(preg_replace('/<!DOCTYPE.*?>/s', '', $svg), LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if (!$loaded) {
        return $svg;
    }

    // Class rules from <style> blocks: only plain ".a, .b { ... }" selectors.
    $class_rules = [];
    foreach (iterator_to_array($doc->getElementsByTagName('style')) as $style) {
        $css = preg_replace('#/\*.*?\*/#s', '', $style->textContent);
        if (preg_match_all('/([^{}]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER)) {
            foreach ($rules as $rule) {
                foreach (explode(',', $rule[1]) as $selector) {
                    if (preg_match('/^\s*\.([A-Za-z0-9_-]+)\s*$/', $selector, $cls)) {
                        $class_rules[$cls[1]] = array_merge($class_rules[$cls[1]] ?? [], $parse_decls($rule[2]));
                    }
                }
            }
        }
    }

    $remove = [];
    foreach (iterator_to_array($doc->getElementsByTagName('*')) as $el) {
        $props = [];
        foreach (preg_split('/\s+/', trim($el->getAttribute('class'))) as $cls) {
            if ($cls !== '' && isset($class_rules[$cls])) {
                $props = array_merge($props, $class_rules[$cls]);
            }
        }
        if ($el->hasAttribute('style')) {
            $props = array_merge($props, $parse_decls($el->getAttribute('style')));
            $el->removeAttribute('style');
        }
        if (($props['display'] ?? '') === 'none' || ($props['visibility'] ?? '') === 'hidden') {
            $remove[] = $el;
            continue;
        }
        foreach ($props as $name => $value) {
            // Plain colours, numbers and keywords only: no url(), expressions or quotes.
            if (in_array($name, $allowed, true) && preg_match('/^[#A-Za-z0-9.,%() -]+$/', $value) && stripos($value, 'url') === false) {
                $el->setAttribute($name, $value);
            }
        }
    }
    foreach ($remove as $el) {
        if ($el->parentNode) {
            $el->parentNode->removeChild($el);
        }
    }

    // Multi-colour icons: shapes with no fill of their own inherit one, and the
    // editor recolours icons (e.g. white in the selected List View row). A
    // black circle behind white letters would then turn white too. Give such
    // shapes their default (black) fill explicitly. Single-colour icons with no
    // colours at all are left alone, so they still follow the editor's colour.
    $shapes = ['path', 'circle', 'rect', 'ellipse', 'polygon', 'polyline', 'line', 'text'];
    $root = $doc->documentElement;
    $has_colours = false;
    foreach (iterator_to_array($doc->getElementsByTagName('*')) as $el) {
        $fill = strtolower(trim($el->getAttribute('fill')));
        if ($el !== $root && $fill !== '' && $fill !== 'none' && $fill !== 'currentcolor') {
            $has_colours = true;
            break;
        }
    }
    if ($has_colours) {
        $default = $root->getAttribute('fill') !== '' ? $root->getAttribute('fill') : '#000000';
        foreach (iterator_to_array($doc->getElementsByTagName('*')) as $el) {
            if (!in_array(strtolower($el->localName), $shapes, true)) {
                continue;
            }
            $inherits = true;
            for ($node = $el; $node && $node !== $root && $node instanceof DOMElement; $node = $node->parentNode) {
                if ($node->getAttribute('fill') !== '') {
                    $inherits = false;
                    break;
                }
            }
            if ($inherits) {
                $el->setAttribute('fill', $default);
            }
        }
    }

    $out = $doc->saveXML($doc->documentElement);
    return $out ?: $svg;
}

/**
 * Sanitised inline SVG markup of an SVG attachment ('' if not a usable SVG).
 *
 * @param int $attachment_id Attachment ID.
 * @return string
 */
function theme_get_svg_icon_markup($attachment_id)
{
    $attachment_id = absint($attachment_id);
    if (!$attachment_id || get_post_mime_type($attachment_id) !== 'image/svg+xml') {
        return '';
    }
    $file = get_attached_file($attachment_id);
    if (!$file || !is_readable($file) || filesize($file) > 200 * KB_IN_BYTES) {
        return '';
    }

    $svg = theme_svg_styles_to_attributes((string) file_get_contents($file));
    // Drop XML prolog/doctype/comments, keep only the <svg> element.
    $svg = preg_replace('/<\?xml.*?\?>|<!DOCTYPE.*?>|<!--.*?-->/s', '', (string) $svg);
    // Remove script/style/foreignObject elements together with their contents.
    $svg = preg_replace('#<(script|style|foreignObject)\b.*?</\1\s*>#is', '', $svg);
    if (!preg_match('/<svg\b.*<\/svg>/is', $svg, $m)) {
        return '';
    }
    $svg = trim(wp_kses($m[0], theme_block_icon_svg_kses()));
    $svg = str_replace('viewbox=', 'viewBox=', $svg); // wp_kses lowercases attribute names.

    return strpos($svg, '<svg') === 0 ? $svg : '';
}

/**
 * Turn a saved choice into a value for acf_register_block_type()'s `icon`.
 *
 * @param array|null $choice ['type' => ..., 'value' => ...].
 * @return string Dashicon slug, SVG markup, or '' when unset/invalid.
 */
function theme_block_icon_from_choice($choice)
{
    if (empty($choice['type']) || !isset($choice['value']) || $choice['value'] === '') {
        return '';
    }
    if ($choice['type'] === 'dashicon') {
        return sanitize_key($choice['value']);
    }
    if ($choice['type'] === 'svg') {
        // Icons are only shown in the editor; don't read files on front-end requests.
        if (!is_admin() && !(defined('REST_REQUEST') && REST_REQUEST)) {
            return '';
        }
        return theme_get_svg_icon_markup($choice['value']);
    }
    return '';
}

/**
 * Theme's built-in default block icon: assets/images/block-feature-img.svg if present, else a square.
 *
 * @return string SVG markup.
 */
function theme_default_block_icon()
{
    $file = get_theme_file_path('/assets/images/block-feature-img.svg');
    if (is_readable($file)) {
        $svg = trim(wp_kses((string) file_get_contents($file), theme_block_icon_svg_kses()));
        $svg = str_replace('viewbox=', 'viewBox=', $svg);
        if (strpos($svg, '<svg') === 0) {
            return $svg;
        }
    }
    return '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="20" height="20" rx="3" fill="#0b2b36"/></svg>';
}

/**
 * Final icon for a block.
 *
 * @param string $block_name   Full block name, e.g. acf/theme-testimonial.
 * @param string $header_icon  Icon from the template header ('' if none).
 * @param string $theme_default Built-in default icon.
 * @return string
 */
function theme_resolve_block_icon($block_name, $header_icon, $theme_default)
{
    $settings = theme_block_icon_settings();

    $icon = theme_block_icon_from_choice($settings[$block_name] ?? null);
    if ($icon !== '') {
        return $icon;
    }
    if ($header_icon !== '') {
        return $header_icon;
    }
    $icon = theme_block_icon_from_choice($settings['default'] ?? null);
    return $icon !== '' ? $icon : $theme_default;
}

/* --------------------------------------------------------------------------
 * Admin screen: Appearance > Block Icons
 * ----------------------------------------------------------------------- */

add_action('admin_menu', function () {
    $hook = add_theme_page(
        __('Block Icons', 'block-startup-theme'),
        __('Block Icons', 'block-startup-theme'),
        'edit_theme_options',
        'theme-block-icons',
        'theme_render_block_icons_page'
    );

    add_action('admin_enqueue_scripts', function ($current) use ($hook) {
        if ($current !== $hook) {
            return;
        }
        wp_enqueue_media();
        wp_enqueue_style('dashicons');
    });
});

/**
 * Save handler.
 */
add_action('admin_post_theme_save_block_icons', function () {
    if (!current_user_can('edit_theme_options')) {
        wp_die(esc_html__('You are not allowed to change block icons.', 'block-startup-theme'), 403);
    }
    check_admin_referer('theme_save_block_icons');

    $dashicons = theme_get_dashicons();
    $input     = isset($_POST['icons']) && is_array($_POST['icons']) ? wp_unslash($_POST['icons']) : [];
    $clean     = [];

    foreach ($input as $key => $choice) {
        $key = sanitize_text_field($key);
        if ($key !== 'default' && strpos($key, 'acf/theme-') !== 0) {
            continue;
        }
        $type  = isset($choice['type']) ? sanitize_key($choice['type']) : '';
        $value = isset($choice['value']) ? sanitize_text_field($choice['value']) : '';

        if ($type === 'dashicon' && in_array($value, $dashicons, true)) {
            $clean[$key] = ['type' => 'dashicon', 'value' => $value];
        } elseif ($type === 'svg' && theme_get_svg_icon_markup((int) $value) !== '') {
            $clean[$key] = ['type' => 'svg', 'value' => (int) $value];
        }
        // Anything else (including "reset") means: no override.
    }

    update_option(THEME_BLOCK_ICONS_OPTION, $clean, false);

    wp_safe_redirect(add_query_arg(['page' => 'theme-block-icons', 'updated' => '1'], admin_url('themes.php')));
    exit;
});

/**
 * Preview markup for an icon value (dashicon slug or SVG markup).
 *
 * @param string $icon Icon value.
 * @return string
 */
function theme_block_icon_preview_html($icon)
{
    if ($icon === '') {
        return '';
    }
    if (strpos($icon, '<svg') === 0) {
        return wp_kses($icon, theme_block_icon_svg_kses());
    }
    return '<span class="dashicons dashicons-' . esc_attr($icon) . '"></span>';
}

/**
 * Render the Block Icons page.
 */
function theme_render_block_icons_page()
{
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    $settings      = theme_block_icon_settings();
    $dashicons     = theme_get_dashicons();
    $theme_default = theme_default_block_icon();

    $blocks = function_exists('acf_get_block_types') ? acf_get_block_types() : [];
    $blocks = array_filter($blocks, function ($b, $name) {
        return strpos($name, 'acf/theme-') === 0;
    }, ARRAY_FILTER_USE_BOTH);
    uasort($blocks, function ($a, $b) {
        return strcasecmp($a['category'] . $a['title'], $b['category'] . $b['title']);
    });

    $rows = ['default' => [
        'title'    => __('Default icon (all blocks without their own icon)', 'block-startup-theme'),
        'category' => '',
        'fallback' => $theme_default,
    ]];
    foreach ($blocks as $name => $block) {
        $rows[$name] = [
            'title'    => $block['title'],
            'category' => $block['category'],
            'fallback' => !empty($block['theme_header_icon']) ? $block['theme_header_icon'] : '',
        ];
    }
    ?>
    <div class="wrap theme-block-icons">
        <h1><?php esc_html_e('Block Icons', 'block-startup-theme'); ?></h1>
        <p><?php esc_html_e('Choose the icon each theme block shows in the block inserter. Pick a Dashicon or an SVG from the Media Library. "Reset" goes back to the icon set in the block\'s code (or the default icon).', 'block-startup-theme'); ?></p>
        <p class="description"><?php esc_html_e('WordPress does not allow SVG uploads by default. To upload SVG icons, use a plugin that sanitises SVG files (for example "Safe SVG"). Dashicons work without any plugin.', 'block-startup-theme'); ?></p>

        <?php if (!empty($_GET['updated'])) : ?>
            <div class="notice notice-success is-dismissible"><p><?php esc_html_e('Block icons saved.', 'block-startup-theme'); ?></p></div>
        <?php endif; ?>

        <?php if (!$blocks) : ?>
            <div class="notice notice-warning"><p><?php esc_html_e('No theme blocks found. Is Secure Custom Fields active?', 'block-startup-theme'); ?></p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="theme_save_block_icons">
            <?php wp_nonce_field('theme_save_block_icons'); ?>

            <p class="search-box tbi-filter">
                <label class="screen-reader-text" for="tbi-filter"><?php esc_html_e('Filter blocks', 'block-startup-theme'); ?></label>
                <input type="search" id="tbi-filter" placeholder="<?php esc_attr_e('Filter blocks…', 'block-startup-theme'); ?>">
            </p>

            <table class="widefat striped tbi-table">
                <thead>
                    <tr>
                        <th class="tbi-col-icon"><?php esc_html_e('Icon', 'block-startup-theme'); ?></th>
                        <th><?php esc_html_e('Block', 'block-startup-theme'); ?></th>
                        <th><?php esc_html_e('Category', 'block-startup-theme'); ?></th>
                        <th><?php esc_html_e('Change icon', 'block-startup-theme'); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $key => $row) :
                    $choice   = $settings[$key] ?? ['type' => '', 'value' => ''];
                    $current  = theme_block_icon_from_choice($choice);
                    if ($choice['type'] === 'svg') {
                        $current = theme_get_svg_icon_markup($choice['value']);
                    }
                    $fallback = $row['fallback'] !== '' ? $row['fallback'] : ($key === 'default' ? $theme_default : theme_resolve_block_icon('', '', $theme_default));
                    $shown    = $current !== '' ? $current : $fallback;
                    $field    = 'icons[' . $key . ']';
                    ?>
                    <tr class="tbi-row<?php echo $key === 'default' ? ' tbi-row-default' : ''; ?>"
                        data-search="<?php echo esc_attr(strtolower($row['title'] . ' ' . $row['category'] . ' ' . $key)); ?>">
                        <td class="tbi-col-icon">
                            <span class="tbi-preview" data-fallback="<?php echo esc_attr(theme_block_icon_preview_html($fallback)); ?>">
                                <?php echo theme_block_icon_preview_html($shown); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in helper. ?>
                            </span>
                        </td>
                        <td>
                            <strong><?php echo esc_html($row['title']); ?></strong>
                            <?php if ($key !== 'default') : ?><br><code><?php echo esc_html($key); ?></code><?php endif; ?>
                            <span class="tbi-status"><?php
                                if ($current !== '') {
                                    esc_html_e('Custom icon', 'block-startup-theme');
                                } elseif ($row['fallback'] !== '' && $key !== 'default') {
                                    esc_html_e('Icon from block code', 'block-startup-theme');
                                } else {
                                    esc_html_e('Default icon', 'block-startup-theme');
                                }
                            ?></span>
                        </td>
                        <td><?php echo esc_html(ucwords(str_replace('-', ' ', $row['category']))); ?></td>
                        <td class="tbi-actions">
                            <input type="hidden" class="tbi-type" name="<?php echo esc_attr($field); ?>[type]" value="<?php echo esc_attr($choice['type']); ?>">
                            <input type="hidden" class="tbi-value" name="<?php echo esc_attr($field); ?>[value]" value="<?php echo esc_attr($choice['value']); ?>">
                            <div class="tbi-actions-row">
                                <button type="button" class="button tbi-pick-dashicon"><?php esc_html_e('Dashicon', 'block-startup-theme'); ?></button>
                                <button type="button" class="button tbi-pick-svg"><?php esc_html_e('SVG from Media', 'block-startup-theme'); ?></button>
                                <button type="button" class="button-link tbi-reset"><?php esc_html_e('Reset', 'block-startup-theme'); ?></button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php submit_button(__('Save icons', 'block-startup-theme')); ?>
        </form>

        <div class="tbi-modal" id="tbi-modal" hidden>
            <div class="tbi-modal-inner" role="dialog" aria-modal="true" aria-labelledby="tbi-modal-title">
                <div class="tbi-modal-head">
                    <h2 id="tbi-modal-title"><?php esc_html_e('Choose a Dashicon', 'block-startup-theme'); ?></h2>
                    <input type="search" class="tbi-icon-search" placeholder="<?php esc_attr_e('Search icons…', 'block-startup-theme'); ?>" aria-label="<?php esc_attr_e('Search icons', 'block-startup-theme'); ?>">
                    <button type="button" class="button tbi-modal-close"><?php esc_html_e('Close', 'block-startup-theme'); ?></button>
                </div>
                <div class="tbi-icon-grid">
                    <?php foreach ($dashicons as $slug) : ?>
                        <button type="button" class="tbi-icon" data-icon="<?php echo esc_attr($slug); ?>" title="<?php echo esc_attr($slug); ?>">
                            <span class="dashicons dashicons-<?php echo esc_attr($slug); ?>"></span>
                            <span class="tbi-icon-name"><?php echo esc_html($slug); ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        .theme-block-icons .tbi-filter { float: none; margin: 1em 0; }
        .theme-block-icons .tbi-col-icon { width: 60px; text-align: center; }
        .theme-block-icons .tbi-preview { display: inline-flex; width: 32px; height: 32px; align-items: center; justify-content: center; }
        .theme-block-icons .tbi-preview svg { width: 24px; height: 24px; }
        .theme-block-icons .tbi-preview .dashicons { font-size: 24px; width: 24px; height: 24px; }
        .theme-block-icons .tbi-status { display: block; color: #646970; font-size: 12px; margin-top: 2px; }
        .theme-block-icons .tbi-row-default { background: #f0f6fc !important; }
        .theme-block-icons .tbi-actions-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .theme-block-icons .tbi-actions-row .button { margin: 0; }
        .theme-block-icons .tbi-reset { padding: 0 4px; line-height: 2.15384615; min-height: 30px; text-decoration: underline; }
        .theme-block-icons .tbi-table td { vertical-align: middle; }
        .tbi-modal { position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 100000; display: flex; align-items: center; justify-content: center; }
        .tbi-modal[hidden] { display: none; }
        .tbi-modal-inner { background: #fff; width: min(900px, 94vw); max-height: 86vh; display: flex; flex-direction: column; border-radius: 4px; box-shadow: 0 10px 40px rgba(0,0,0,.3); }
        .tbi-modal-head { display: flex; gap: 12px; align-items: center; padding: 12px 16px; border-bottom: 1px solid #dcdcde; }
        .tbi-modal-head h2 { margin: 0; flex: 1; font-size: 16px; }
        .tbi-icon-grid { overflow: auto; padding: 12px; display: grid; grid-template-columns: repeat(auto-fill, minmax(96px, 1fr)); gap: 6px; }
        .tbi-icon { display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 10px 4px; border: 1px solid #dcdcde; background: #fff; border-radius: 3px; cursor: pointer; }
        .tbi-icon:hover, .tbi-icon:focus { border-color: #2271b1; color: #2271b1; outline: none; box-shadow: 0 0 0 1px #2271b1; }
        .tbi-icon .dashicons { font-size: 24px; width: 24px; height: 24px; }
        .tbi-icon-name { font-size: 10px; line-height: 1.2; word-break: break-all; color: #50575e; }
    </style>

    <script>
    (function () {
        var modal = document.getElementById('tbi-modal');
        var search = modal.querySelector('.tbi-icon-search');
        var activeRow = null;
        var frame = null;
        var strings = {
            custom: <?php echo wp_json_encode(__('Custom icon (not saved yet)', 'block-startup-theme')); ?>,
            reset: <?php echo wp_json_encode(__('Will reset on save', 'block-startup-theme')); ?>,
            svgTitle: <?php echo wp_json_encode(__('Choose an SVG icon', 'block-startup-theme')); ?>,
            svgButton: <?php echo wp_json_encode(__('Use this SVG', 'block-startup-theme')); ?>,
            notSvg: <?php echo wp_json_encode(__('Please choose an SVG file.', 'block-startup-theme')); ?>
        };

        function setRow(row, type, value, previewHtml) {
            row.querySelector('.tbi-type').value = type;
            row.querySelector('.tbi-value').value = value;
            var preview = row.querySelector('.tbi-preview');
            preview.innerHTML = previewHtml !== null ? previewHtml : preview.getAttribute('data-fallback');
            row.querySelector('.tbi-status').textContent = type ? strings.custom : strings.reset;
        }

        // Filter rows.
        document.getElementById('tbi-filter').addEventListener('input', function () {
            var q = this.value.toLowerCase().trim();
            document.querySelectorAll('.tbi-row').forEach(function (row) {
                row.hidden = q !== '' && row.getAttribute('data-search').indexOf(q) === -1;
            });
        });

        // Dashicon picker.
        function openModal(row) {
            activeRow = row;
            modal.hidden = false;
            search.value = '';
            filterIcons('');
            search.focus();
        }
        function closeModal() {
            modal.hidden = true;
            if (activeRow) { activeRow.querySelector('.tbi-pick-dashicon').focus(); }
            activeRow = null;
        }
        function filterIcons(q) {
            modal.querySelectorAll('.tbi-icon').forEach(function (btn) {
                btn.hidden = q !== '' && btn.getAttribute('data-icon').indexOf(q) === -1;
            });
        }
        search.addEventListener('input', function () { filterIcons(this.value.toLowerCase().trim()); });
        modal.querySelector('.tbi-modal-close').addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) { if (e.target === modal) { closeModal(); } });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) { closeModal(); } });
        modal.querySelector('.tbi-icon-grid').addEventListener('click', function (e) {
            var btn = e.target.closest('.tbi-icon');
            if (!btn || !activeRow) { return; }
            var slug = btn.getAttribute('data-icon');
            setRow(activeRow, 'dashicon', slug, '<span class="dashicons dashicons-' + slug + '"></span>');
            closeModal();
        });

        document.querySelectorAll('.tbi-row').forEach(function (row) {
            row.querySelector('.tbi-pick-dashicon').addEventListener('click', function () { openModal(row); });

            row.querySelector('.tbi-reset').addEventListener('click', function () { setRow(row, '', '', null); });

            // SVG from the Media Library.
            row.querySelector('.tbi-pick-svg').addEventListener('click', function () {
                if (!window.wp || !wp.media) { return; }
                frame = wp.media({
                    title: strings.svgTitle,
                    button: { text: strings.svgButton },
                    library: { type: 'image/svg+xml' },
                    multiple: false
                });
                frame.on('select', function () {
                    var file = frame.state().get('selection').first().toJSON();
                    if (file.mime !== 'image/svg+xml') { window.alert(strings.notSvg); return; }
                    setRow(row, 'svg', String(file.id), '<img src="' + encodeURI(file.url) + '" alt="" width="24" height="24">');
                });
                frame.open();
            });
        });
    })();
    </script>
    <?php
}
