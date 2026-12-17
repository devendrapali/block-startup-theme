<?php
/*
Template Name: Teams Card
*/

// === Block Options ===
$site_opts = site_render_block_options($block, 'site_teams_card');

if ( ! empty( $site_opts['style'] ) ) {
    site_add_block_style( $site_opts['style'] );
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';



// === ACF Fields ===
$site_heading = get_field('heading');
$site_team_members = get_field('select_team_member');
?>

<section id="<?= esc_attr($site_opts['id']); ?>" class="custom-block block-teams-card d-space-200 light-bg top-curve curve-up curve-bg-white bottom-curve <?= esc_attr($site_parallax_class) ?>">

<?php 

if (!empty($site_opts['parallax_enabled'])) {
    site_add_block_parallax($site_opts['parallax_image'],$site_opts['parallax_position']);
}
?>

<div class="content-wrap wrap <?= esc_attr($site_opts['class'] ?? '') ?> d-flex flex-direction-column">
        <div class="text-wrapper d-flex align-left d-mb-50">
            <?php if ( $site_heading ) : ?>
                <h2 class="section-title"><?= esc_html($site_heading); ?></h2>
            <?php endif; ?>
        </div>

        <div class="teams-card-wrapper d-flex align-items flex-direction-row flex-wrap d-gap-30">
            <?php if ( $site_team_members ) : ?>
                <?php foreach ( $site_team_members as $site_post ) : 
                    $site_name = get_the_title($site_post->ID);
                    $site_position = get_field('position', $site_post->ID);
                    $site_image = get_field('image', $site_post->ID);
                    $site_image_url = $site_image['url'] ?? '';
                    $site_image_alt = $site_image['alt'] ?? $site_name;
                ?>
                    <div class="team-card">
                        <figure class="team-card-img light-green-plus-icon">
                            <?php if ( $site_image_url ) : ?>
                                <img class="image-cover" src="<?= esc_url($site_image_url); ?>" alt="<?= esc_attr($site_image_alt); ?>">
                            <?php endif; ?>
                        </figure>
                        <div class="team-card-content  primary-bg">
                            <h3 class="team-card-name"><?= esc_html($site_name); ?></h3>
                            <?php if ( $site_position ) : ?>
                                <p class="team-card-position"><?= esc_html($site_position); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p>No team members found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


