<?php
/**
 * Block Name: Sticky Icon List
 * Description: Sticky heading with a scrolling list of icon items.
 * Block Keywords: sticky, icon, list, scroll
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */

// Fetch fields with $site_ prefix
$site_heading     = get_field('heading') ?? '';
$site_description = get_field('description') ?? '';
$site_button      = get_field('button') ?? [];
$site_items       = get_field('scrolljack_content') ?? [];
$site_button      = is_array($site_button) ? $site_button : [];

if (empty($site_heading) && empty($site_description) && empty($site_items)) {
    return;
}

// Block options (spacing, background, ID, etc.)
$site_block_opts = site_render_block_options($block, 'site_sticky_scrolljack_icon_list');

// Add styles if present
if (! empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

?>

<section id="<?php echo esc_attr($site_block_opts['id'] ?? $block['id']) ?>"
         class="custom-block block-sticky-scrolljack-icon-list d-flex flex-wrap bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? 'none') ?>">


    <div class="content-wrap wrap d-flex flex-direction-row <?php echo esc_attr($site_block_opts['class'] ?? '') ?>">

        <!-- Sticky Column -->
        <div class="sticky-wrapper">
            <div class="sticky-content d-flex flex-direction-column">

                <?php if ($site_heading): ?>
                    <h3><?php echo esc_html($site_heading) ?></h3>
                <?php endif; ?>

                <?php if ($site_description): ?>
                    <p><?php echo wp_kses_post(nl2br($site_description)) ?></p>
                <?php endif; ?>

                <?php if (! empty($site_button['url']) && ! empty($site_button['title'])): ?>
                    <div class="cta-buttons">
                        <?php echo site_button(['link' => ['url' => $site_button['url'], 'target' => !empty($site_button['target']) ? '_blank' : ''], 'label' => $site_button['title']]); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Scrolljack Icon List Column -->
        <?php if (! empty($site_items) && is_array($site_items)): ?>
            <div class="icon-content d-flex flex-direction-column">

                <?php foreach ($site_items as $item):
                    $icon_url  = $item['icon'] ?? '';
                    $title     = $item['title'] ?? '';
                    $desc      = $item['description'] ?? '';
                    if (is_array($icon_url)) {
                        $icon_url = $icon_url['url'] ?? '';
                    } elseif (is_numeric($icon_url)) {
                        $icon_url = wp_get_attachment_url((int) $icon_url);
                    }
                ?>
                    <div class="icon-content-item">
                        <div class="icon-title d-flex flex-direction-row">
                            <?php if ($icon_url): ?>
                                <img src="<?php echo esc_url($icon_url) ?>" alt="" loading="lazy">
                            <?php endif; ?>
                            <?php if ($title): ?>
                                <h5><?php echo esc_html($title) ?></h5>
                            <?php endif; ?>
                        </div>
                        <?php if ($desc): ?>
                            <p><?php echo wp_kses_post(nl2br($desc)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>
