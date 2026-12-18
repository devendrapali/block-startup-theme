<?php
/**
 * Button styles.
 *
 * One button style for the whole site, set in theme.json and editable in
 * Appearance > Editor > Styles:
 *  - Base button: styles.elements.button (Styles > Typography / Colors > Buttons).
 *  - Variations: styles.blocks.core/button.variations (Styles > Blocks > Button).
 *
 * Theme blocks print buttons with site_button(), which renders a core Button
 * block, so core buttons, theme block buttons and WooCommerce buttons all
 * follow the same styles.
 *
 * @package block-startup-theme
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('site_button_variations')) {
    /**
     * Button variations: slug => label. "fill" and "outline" come with the core
     * Button block; the rest are registered below. Their styles live in theme.json.
     */
    function site_button_variations() {
        return [
            'fill'      => __('Fill', 'block-startup-theme'),
            'secondary' => __('Secondary', 'block-startup-theme'),
            'outline'   => __('Outline', 'block-startup-theme'),
            'text-link' => __('Text link', 'block-startup-theme'),
            'light'     => __('Light', 'block-startup-theme'),
            'small'     => __('Small', 'block-startup-theme'),
        ];
    }
}

add_action('init', function () {
    foreach (site_button_variations() as $slug => $label) {
        if (in_array($slug, ['fill', 'outline'], true)) {
            continue; // Registered by core.
        }
        register_block_style('core/button', ['name' => $slug, 'label' => $label]);
    }
});

if (!function_exists('site_button_variation')) {
    /**
     * A saved "button type" value as a known variation slug. Older blocks saved
     * "primary" for the default style; anything unknown falls back to "fill".
     */
    function site_button_variation($value) {
        $value = is_string($value) ? $value : '';
        if ($value === 'primary' || $value === '') {
            return 'fill';
        }
        return array_key_exists($value, site_button_variations()) ? $value : 'fill';
    }
}

if (!function_exists('site_button')) {
    /**
     * Button HTML in core Button block markup.
     *
     * @param array $args {
     *     @type string       $label     Button text (escaped here).
     *     @type string|array $link      URL, or an SCF link array (url, title, target).
     *                                   Without a link a <button type="button"> is printed.
     *     @type string       $variation Variation slug (see site_button_variations()).
     *     @type string       $class     Extra classes for the <a>/<button> (e.g. JS hooks).
     *     @type array        $attrs     Extra attributes for the <a>/<button>; true = boolean attribute.
     * }
     * @return string
     */
    function site_button($args) {
        $args = wp_parse_args($args, [
            'label'     => '',
            'link'      => '',
            'variation' => 'fill',
            'class'     => '',
            'attrs'     => [],
        ]);

        $url = $target = '';
        $label = (string) $args['label'];
        if (is_array($args['link'])) {
            $url    = (string) ($args['link']['url'] ?? '');
            $target = (string) ($args['link']['target'] ?? '');
            if ($label === '') {
                $label = (string) ($args['link']['title'] ?? '');
            }
        } else {
            $url = (string) $args['link'];
        }

        $variation = site_button_variation($args['variation']);
        $classes   = trim('wp-block-button__link wp-element-button ' . $args['class']);

        $attrs = ['class' => $classes];
        if ($url !== '') {
            $tag           = 'a';
            $attrs['href'] = esc_url($url);
            if ($target === '_blank') {
                $attrs['target'] = '_blank';
                $attrs['rel']    = 'noopener noreferrer';
            }
        } else {
            $tag           = 'button';
            $attrs['type'] = 'button';
        }
        foreach ((array) $args['attrs'] as $name => $value) {
            $attrs[$name] = $value;
        }

        $html = '';
        foreach ($attrs as $name => $value) {
            if ($value === false || $value === null) {
                continue;
            }
            $html .= $value === true
                ? ' ' . esc_attr($name)
                : sprintf(' %s="%s"', esc_attr($name), esc_attr((string) $value));
        }

        $markup = sprintf(
            '<div class="wp-block-button is-style-%1$s"><%2$s%3$s>%4$s</%2$s></div>',
            esc_attr($variation),
            $tag,
            $html,
            esc_html($label)
        );

        // Rendered as a real core Button block, so WordPress does for it what it
        // does for any Button block: loads the button stylesheet, and outputs the
        // variation's theme.json styles with the per-instance class they target.
        return render_block([
            'blockName'    => 'core/button',
            'attrs'        => ['className' => 'is-style-' . $variation],
            'innerBlocks'  => [],
            'innerHTML'    => $markup,
            'innerContent' => [$markup],
        ]);
    }
}
