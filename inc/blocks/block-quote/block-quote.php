<?php
/**
 * Block Name: Block Quote
 * Block Keywords: block quote, site
 */

// Get block options (id, class, style, parallax, opts)
$site_block_opts = site_render_block_options($block, 'site_block_quote');

// Apply custom block styles once
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

// Parallax class
$parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// Get current post ID (for ACF fields)
$post_id = get_the_ID();

// Get all ACF fields at once (cleaner)
$heading      = get_field('heading');
$name         = get_field('name');
$designation  = get_field('designation');

?>

<section id="<?= esc_attr($site_block_opts['id']); ?>"
         class="ustom-block block-block-quote d-flex flex-wrap flex-direction-row bg-none d-mt-0 
                bg-<?= esc_attr($site_block_opts['opts']['background']); ?> <?= esc_attr($parallax_class); ?>">

    <?php if (!empty($site_block_opts['parallax_enabled'])): ?>
        <?php site_add_block_parallax($site_block_opts['parallax_image']); ?>
    <?php endif; ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?> d-flex flex-direction-row two-col d-gap-180">
        <div class="card-block card-block-quote primary-bg">
            <div class="block-quote-content">

                <?php if (!empty($heading)): ?>
                    <h5><?= $heading; ?></h5>
                <?php endif; ?>

                <ul>
                    <?php if (!empty($name)): ?>
                        <li><p><?= $name; ?></p></li>
                    <?php endif; ?>

                    <?php if (!empty($designation)): ?>
                        <li><p><?= $designation; ?></p></li>
                    <?php endif; ?>
                </ul>

            </div>
        </div>
    </div>
</section>

