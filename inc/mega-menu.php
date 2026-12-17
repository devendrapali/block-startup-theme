<?php

class Block_Startup_Menu_Walker extends Walker_Nav_Menu
{
    private $feature_card_data = null;
    private $feature_cta_data = null;
    private $is_mega_menu = false;


    /**
     * Helper function to extract image URL and Alt text from various formats (ID, Array, String).
     */
    private function get_image_attributes($image, $size = 'medium')
    {
        $data = [
          'src' => '',
          'alt' => '',
        ];

        if (is_numeric($image)) {
            $data['src'] = wp_get_attachment_image_url($image, $size);
            $data['alt'] = get_post_meta($image, '_wp_attachment_image_alt', true);
        } elseif (is_array($image)) {
            $data['src'] = $image['url'] ?? '';
            $data['alt'] = $image['alt'] ?? '';
        } elseif (is_string($image)) {
            $data['src'] = $image;
        }

        return $data;
    }

    public function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);

        // Prepare wrapper classes
        $wrapper_classes = $this->is_mega_menu ? 'mega-menu' : 'regular-sub-menu';
        $has_card = (0 === $depth && !empty($this->feature_card_data) && !empty($this->feature_card_data['show_card']));
        $has_cta = (0 === $depth && !empty($this->feature_cta_data) && !empty($this->feature_cta_data['show_buttons']));


        if ($has_card) {
            $wrapper_classes .= ' has-feature-card';
        }
        if ($has_cta) {
            $wrapper_classes .= ' has-cta';
        }

        $output .= "\n$indent<div class=\"" . esc_attr($wrapper_classes) . "\">\n";

        // Wrapper for Flex layout if CTA exists
        if ($has_cta) {
            $output .= "\n$indent<div class=\"mega-menu-inner\">\n";
        }

        $classes = ['sub-menu'];
        $class_names = join(' ', apply_filters('nav_menu_submenu_css_class', $classes, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= "$indent<ul$class_names>\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";

        // Output Feature Card
        if (0 === $depth && !empty($this->feature_card_data) && !empty($this->feature_card_data['show_card'])) {
            $card = $this->feature_card_data;
            $img = $this->get_image_attributes($card['image'], 'medium');
            $title = $card['title'];
            $desc = $card['description'];
            $link = $card['link'];

            // Check if feature card has any content
            if ($link || $img['src'] || $title || $desc) {
                $output .= "$indent<div class=\"feature-card-block\">\n";

                if ($link) {
                    $output .= "$indent\t<a href=\"" . esc_url($link) . "\" class=\"feature-card-link\">\n";
                }

                if ($img['src']) {
                    $output .= "$indent\t\t<div class=\"feature-card-image\"><img src=\"" . esc_url($img['src']) . "\" alt=\"" . esc_attr($img['alt']) . "\"></div>\n";
                }

                if ($title || $desc) {
                    $output .= "$indent\t\t<div class=\"feature-card-content\">\n";
                    if ($title) {
                        $output .= "$indent\t\t\t<p class=\"feature-card-title\">" . esc_html($title) . "</p>\n";
                    }
                    if ($desc) {
                        $output .= "$indent\t\t\t<span class=\"feature-card-description\">" . esc_html($desc) . "</span>\n";
                    }
                    $output .= "$indent\t\t</div>\n";
                }

                if ($link) {
                    $output .= "$indent\t</a>\n";
                }

                $output .= "$indent</div>\n";
            }
            $this->feature_card_data = null; // Reset
        }

        // Close Inner Wrapper
        if (0 === $depth && !empty($this->feature_cta_data) && !empty($this->feature_cta_data['show_buttons'])) {
            $output .= "$indent</div>\n";
        }

        // Output CTA Block
        if (0 === $depth && !empty($this->feature_cta_data) && !empty($this->feature_cta_data['show_buttons'])) {
            $cta = $this->feature_cta_data;
            $icon_img = $this->get_image_attributes($cta['icon'], 'thumbnail');

            $has_left_content = ($icon_img['src'] || $cta['text']);
            $has_right_content = ($cta['button_text'] && $cta['button_url']);

            if ($has_left_content || $has_right_content) {
                $output .= "$indent<div class=\"mega-menu-cta\">\n";

                if ($has_left_content) {
                    $output .= "$indent\t<div class=\"cta-left-content\">\n";

                    if ($icon_img['src']) {
                        $output .= "$indent\t<div class=\"cta-icon\"><img src=\"" . esc_url($icon_img['src']) . "\" alt=\"" . esc_attr($icon_img['alt']) . "\"></div>\n";
                    }

                    if ($cta['text']) {
                        $output .= "$indent\t<p class=\"cta-text\">" . esc_html($cta['text']) . "</p>\n";
                    }
                    $output .= "$indent\t</div>\n";
                }

                if ($has_right_content) {
                    $output .= "$indent\t<a href=\"" . esc_url($cta['button_url']) . "\" class=\"btn btn-primary cta-button\">" . esc_html($cta['button_text']) . "</a>\n";
                }

                $output .= "$indent</div>\n";
            }
            $this->feature_cta_data = null; // Reset
        }

        $output .= "$indent</div>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        // Capture Feature Card & CTA Data for Top Level Items
        $this->is_mega_menu = false; // Default
        if (0 === $depth && function_exists('get_field')) {
            $this->is_mega_menu = get_field('is_mega_menu', $item);

            if ($this->is_mega_menu) {
                if (get_field('show_card', $item)) {
                    $this->feature_card_data = [
                      'show_card' => true,
                      'image' => get_field('card_image', $item),
                      'title' => get_field('card_title', $item),
                      'description' => get_field('card_description', $item),
                      'link' => get_field('card_url', $item),
                    ];
                } else {
                    $this->feature_card_data = null;
                }

                if (get_field('show_buttons', $item)) {
                    $this->feature_cta_data = [
                      'show_buttons' => true,
                      'icon' => get_field('cta_icon', $item),
                      'text' => get_field('cta_text', $item),
                      'button_text' => get_field('cta_button_text', $item),
                      'button_url' => get_field('cta_button_url', $item),
                    ];
                } else {
                    $this->feature_cta_data = null;
                }
            } else {
                $this->feature_card_data = null;
                $this->feature_cta_data = null;
            }
        }

        // 1. Set up classes
        $classes = empty($item->classes) ? [] : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Add conditional parent class for CSS positioning logic
        if (0 === $depth) {
            if ($this->is_mega_menu) {
                $classes[] = 'parent-is-mega';
            } elseif (in_array('menu-item-has-children', $classes)) {
                $classes[] = 'parent-is-regular';
            }
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));

        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $output .= $indent . '<li' . $class_names . '>';

        $atts = [];
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        // Capture Feature Card & CTA Data for Top Level Items
        if (0 === $depth && function_exists('get_field')) {
            $this->is_mega_menu = get_field('is_mega_menu', $item);

            if ($this->is_mega_menu) {
                if (get_field('show_card', $item)) {
                    $this->feature_card_data = [
                      'show_card' => true,
                      'image' => get_field('card_image', $item),
                      'title' => get_field('card_title', $item),
                      'description' => get_field('card_description', $item),
                      'link' => get_field('card_url', $item),
                    ];
                } else {
                    $this->feature_card_data = null;
                }

                if (get_field('show_buttons', $item)) {
                    $this->feature_cta_data = [
                      'show_buttons' => true,
                      'icon' => get_field('cta_icon', $item),
                      'text' => get_field('cta_text', $item),
                      'button_text' => get_field('cta_button_text', $item),
                      'button_url' => get_field('cta_button_url', $item),
                    ];
                } else {
                    $this->feature_cta_data = null;
                }
            } else {
                $this->feature_card_data = null;
                $this->feature_cta_data = null;
            }
        }
        // Handle Menu Icons and Descriptions
        if (function_exists('get_field')) {
            $icon_source = get_field('menu_icon', $item);
            $description = get_field('menu_description', $item);
        } else {
            $icon_source = get_post_meta($item->ID, 'menu_icon', true);
            $description = get_post_meta($item->ID, 'menu_description', true);
        }

        $icon_html = '';
        if ($icon_source) {
            $icon_data = $this->get_image_attributes($icon_source, 'thumbnail');
            if ($icon_data['src']) {
                $icon_html = '<img src="' . esc_url($icon_data['src']) . '" class="menu-custom-icon" alt="" />';
            }
        }

        $desc_html = '';
        if (!empty($description)) {
            $desc_html = '<span class="menu-custom-description">' . esc_html($description) . '</span>';
        }

        // Build Output
        $title = apply_filters('the_title', $item->title, $item->ID);
        $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';

        // Layout logic: Icons inside wrapper for depth > 0
        if ($depth > 0) {
            if (!empty($icon_html)) {
                $item_output .= '<div class="icon-wrapper">' . $icon_html . '</div>';
            }
        } else {
            $item_output .= $icon_html;
        }

        if ($depth > 0) {
            $item_output .= '<div class="mega-menu-content">';
        }

        $item_output .= $args->link_before;
        if ($depth > 0) {
            $item_output .= '<span class="menu-text">' . $title . '</span>';
        } else {
            $item_output .= $title;
        }
        $item_output .= $args->link_after;
        $item_output .= $desc_html;

        if ($depth > 0) {
            $item_output .= '</div>';
        }

        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
