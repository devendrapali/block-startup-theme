<?php

/**
 *  Custom Embed
 * Block Keywords: custom, embed, video, music, site
 */

$site_block_opts = site_render_block_options($block, 'site_custom_embed');

// Apply block custom styles if any
if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}
$site_currentID = get_the_ID();
$embed_url = get_field('embed_url');

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-custom-embed d-flex flex-wrap flex-direction-row bg-none d-mt-0 bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
<?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>

    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">
    <?php if(!empty($embed_url)){ ?>
        <div class="embed-link">
        <iframe data-testid="embed-iframe" style="border-radius:12px" src="<?= $embed_url; ?>" width="100%" height="152" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe>
    </div>
    <?php } ?>
    </div>
</section>