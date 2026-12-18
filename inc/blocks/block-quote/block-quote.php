<?php
/**
 * Block Name: Block Quote
 * Description: Large quotation with name and designation.
 * Block Keywords: quote, testimonial, citation
 *
 * Field names used in this template must match the SCF field group in acf-json/.
 *
 * @package block-startup-theme
 */
// Get block options (id, class, style, opts)
$site_block_opts = site_render_block_options($block, 'site_block_quote');

// Apply custom block styles once
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Get all ACF fields at once (cleaner)
$heading      = get_field('heading');
$name         = get_field('name');
$designation  = get_field('designation');

if (empty($heading) && empty($name) && empty($designation)) {
    return;
}

?>

<section id="<?php echo esc_attr($site_block_opts['id']); ?>"
         class="custom-block block-block-quote d-flex flex-wrap flex-direction-row bg-<?php echo esc_attr($site_block_opts['opts']['background'] ?? ''); ?>">

    <div class="content-wrap wrap <?php echo esc_attr($site_block_opts['class'] ?? '') ?> d-flex flex-direction-row two-col d-gap-180">
        <div class="card-block card-block-quote primary-bg">
            <div class="block-quote-content">

                <?php if (!empty($heading)): ?>
                    <h5><?php echo wp_kses_post($heading); ?></h5>
                <?php endif; ?>

                <?php if (!empty($name) || !empty($designation)): ?>
                <ul>
                    <?php if (!empty($name)): ?>
                        <li><p><?php echo esc_html($name); ?></p></li>
                    <?php endif; ?>

                    <?php if (!empty($designation)): ?>
                        <li><p><?php echo esc_html($designation); ?></p></li>
                    <?php endif; ?>
                </ul>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

