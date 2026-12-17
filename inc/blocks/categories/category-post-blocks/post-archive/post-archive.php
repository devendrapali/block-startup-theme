<?php
/*
Block Name: Post Archive
Block Keywords: post, archive, site
*/

$site_block_opts = site_render_block_options($block, 'site_post_archive');


if (!empty($site_block_opts['style'])) {
    site_add_block_style($site_block_opts['style']);
}

$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';


$initial_category_slug = sanitize_text_field( $_GET['category'] ?? 'all' );


$site_categories = get_categories([
    'taxonomy'   => 'category',
    'hide_empty' => false,
]);


$valid_slugs = ['all'];
if (!empty($site_categories)) {
    foreach ($site_categories as $site_cat) {
        if ($site_cat->slug === 'unauthorized' || $site_cat->slug === 'uncategorized') continue;
        $valid_slugs[] = $site_cat->slug;
    }
}

if (!in_array($initial_category_slug, $valid_slugs)) {
    $initial_category_slug = 'all';
}

?>


<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-post-archive d-no-margin bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?> ">
<?php
    if (!empty($site_block_opts['parallax_enabled'])) {
        site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position'] ?? 'center');
      //  site_add_block_parallax($site_block_opts['parallax_image']);
    }
    ?>
    
<div class="content-wrap wrap <?= esc_attr($site_block_opts['class']) ?>">



    <div class="post-filter">
    <ul class="site-filter-list d-flex flex-wrap flex-direction-row align-center d-gap-20 ">

<?php
// 1. Define the desired order as an associative array: [slug => display_text]
$desired_order = [
    'product-updates' => 'Product updates',
    'site-report'    => 'Market reports',
    'feature-posting' => 'Featured articles',
];

// 2. Initialize an array to hold categories not yet displayed
$remaining_categories = [];
$category_slugs_to_objects = []; // Map slug to the category object for easy retrieval

if (!empty($site_categories)) {
    foreach ($site_categories as $site_cat) {
        // --- CRITICAL CHECK: DO NOT INCLUDE 'uncategorized' in any list ---
        if ($site_cat->slug === 'unauthorized' || $site_cat->slug === 'uncategorized') {
            continue; // Skip this category entirely
        }
        
        $category_slugs_to_objects[$site_cat->slug] = $site_cat;
        $remaining_categories[$site_cat->slug] = $site_cat;
    }
}
?>

<li class="<?php echo ($initial_category_slug === 'all') ? 'active' : ''; ?>" data-category="all">
    <span>All posts</span>
</li>

<?php
// 4. RENDER CATEGORIES IN DESIRED ORDER
foreach ($desired_order as $slug => $display_text) { // Use key/value pair
    if (isset($category_slugs_to_objects[$slug])) {
        $site_cat = $category_slugs_to_objects[$slug];
        
        // Skip unauthorized/uncategorized
        if ($site_cat->slug === 'unauthorized' || $site_cat->slug === 'uncategorized') continue;

        // Render the item, using the explicit $display_text defined in $desired_order
        ?>
        <li class="<?php echo ($site_cat->slug === $initial_category_slug) ? 'active' : ''; ?>" data-category="<?php echo esc_attr($site_cat->slug); ?>">
            <span><?php echo esc_html($display_text); ?></span>
        </li>
        <?php
        // Remove the item from the remaining list
        unset($remaining_categories[$slug]);
    }
}

// 5. RENDER REMAINING CATEGORIES (At the end)
if (!empty($remaining_categories)) :
    // Sort the remaining categories alphabetically by name
    uasort($remaining_categories, function($a, $b) {
        return strcmp($a->name, $b->name);
    });

    foreach ($remaining_categories as $site_cat) :
        // For the remaining items, use the Sentence Case conversion for consistency
        $remaining_display_text = ucfirst(strtolower($site_cat->name)); 
?>
        <li class="<?php echo ($site_cat->slug === $initial_category_slug) ? 'active' : ''; ?>" data-category="<?php echo esc_attr($site_cat->slug); ?>">
            <span><?php echo esc_html($remaining_display_text); ?></span>
        </li>
    <?php endforeach;
endif;
?>

</ul>
</div>




<?php
// WP Query setup
$site_args = array(
    'post_type' => 'post',
    'posts_per_page' => 6, // initial posts to load
    'post_status' => 'publish',
);

// CONDITION: Filter initial query based on the validated slug
if ($initial_category_slug !== 'all') {
    $site_args['category_name'] = $initial_category_slug;
}

$site_query = new WP_Query($site_args);
?>

<div class="post-container">
    <div class="post-archive-wrapper narrow-large card-grid d-flex flex-direction-row flex-wrap d-gap-30 d-mb-100 m-mb-50">
        <?php if($site_query->have_posts()): ?>
            <?php while($site_query->have_posts()): $site_query->the_post(); 
             $thumb = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '/wp-content/uploads/default.jpg';
             
             // Dynamic Reading Time Calculation
             $post_content = get_post_field('post_content', get_the_ID());
             $word_count = str_word_count(strip_tags($post_content));
             $reading_time = ceil($word_count / 200);
            ?>
                <div class="post-card card-item card-medium light-bg d-flex flex-direction-column space-inbetween">
                <a href="<?php the_permalink(); ?>" aria-label="Read more: <?php the_title_attribute(); ?>">  
          
                
                <div class="post-main">
                        <div class="post-links d-flex flex-direction-row space-inbetween">
                            <?php 
                            $site_category = get_the_category();
                            if(!empty($site_category)) {
                                echo '<p class="post-category pill d-flex align-right">' . esc_html(ucfirst(strtolower($site_category[0]->name))) . '</p>';
                              //  echo '<p class="post-category pill d-flex align-right">' . esc_html($site_category[0]->name) . '</p>';
                            } 
                            ?>
                            <span class="link-element d-inline-block" aria-label="Read More">
                                <svg width="9" height="9" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.72201 0.418963L8.72305 8.29479C8.74201 8.54092 8.55271 8.73021 8.30659 8.71125C8.193 8.71123 8.0794 8.67335 8.00366 8.59762C7.92792 8.52188 7.89004 8.40828 7.89003 8.29468L7.8702 1.46013L0.733664 8.59666C0.563296 8.76703 0.298244 8.76699 0.12783 8.59658C-0.0425824 8.42617 -0.0426172 8.16112 0.127751 7.99075L7.26428 0.854215L0.429727 0.834383C0.183609 0.853283 -0.00573835 0.663936 0.0131617 0.417818C0.0320614 0.171701 0.183495 -0.0176017 0.429617 0.00136304L8.30545 0.00239855C8.55156 -0.0165011 8.74091 0.172846 8.72201 0.418963Z" fill="white"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="post-content d-flex flex-direction-column">
                            <h5 class="card-title"><?php the_title(); ?></h5>
                            <p><?php 
                                echo esc_html( mb_substr( get_the_excerpt(), 0,length: 40 ) . ( mb_strlen( get_the_excerpt() ) > 40 ? '...' : '' ) ); 
                            ?></p>
                        </div>
                        <div class="post-meta text-capitalize primary-dark-text d-flex flex-direction-row align-center d-inline-flex">
                            <div class="read-time">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 0C9.325 0 12 2.675 12 6C12 9.325 9.325 12 6 12C2.675 12 0 9.325 0 6C0 2.675 2.675 0 6 0ZM6 11.2C8.875 11.2 11.2 8.875 11.2 6C11.2 3.125 8.875 0.8 6 0.8C3.125 0.8 0.8 3.125 0.8 6C0.8 8.875 3.125 11.2 6 11.2ZM6.4 5.825L8.275 7.725C8.45 7.875 8.45 8.125 8.275 8.275C8.2 8.35 8.1 8.4 8 8.4C7.9 8.4 7.8 8.35 7.725 8.275L5.725 6.275C5.65 6.2 5.6 6.1 5.6 6V2.8C5.6 2.575 5.775 2.4 6 2.4C6.225 2.4 6.4 2.575 6.4 2.8V5.825Z" fill="#1F0D3C"></path>
                                </svg>
                                <span><?php echo $reading_time; ?> min read</span>
                            </div>
                            <span class="divider">|</span> <span class="post-date"><?php echo site_get_ordinal_date(); ?></span>
                        </div>
                    </div>

                    <figure>
                        <img class="image-cover" src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( the_title() ); ?>">
                    </figure>

                    </a>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        <?php endif; ?>
    </div>

    <div class="post-pagination d-flex flex-direction-column flex-wrap d-gap-30 align-center">
        <div class="pagination-results d-flex flex-direction-column flex-wrap d-gap-30 align-center">
            <p data-total="<?php echo $site_query->found_posts; ?>">
                Showing <?php echo $site_query->post_count; ?> of <?php echo $site_query->found_posts; ?> results
            </p>
            <span class="progress-bar radius-200">
            <span class="bar-line"></span>
            </span>
        </div>
        <div class="btn-group d-flex flex-wrap">
            <a class="btn" href="#">Load more</a>
            <a class="btn btn-secondary" href="#top">Back to top</a>
        </div>
    </div>
</div>
    </div>
</section>