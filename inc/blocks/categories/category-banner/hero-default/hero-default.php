<?php

$site_heading      = get_field('heading');
$site_heading_raw  = get_field('heading') ?: '';
$site_heading_raw  = preg_replace('/<\/?p>/', '', $site_heading_raw);
$lines = preg_split('/<br\s*\/?>|\r\n|\r|\n/', $site_heading_raw);

// Optional global options
$site_block_opts = site_render_block_options($block, 'site_hero_default');
if ( ! empty( $site_block_opts['style'] ) ) {
    site_add_block_style( $site_block_opts['style'] );
}
$site_parallax_class = !empty($site_block_opts['parallax_enabled']) ? 'bg-parallax' : '';

// 1. Pre-Fetch Categories
$site_parent_products = get_posts([
    'post_type'      => 'products',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'post_parent'    => 0, 
    'orderby'        => 'title',
    'order'          => 'ASC'
]);

// 2. Build a JSON array for JS to use easily
$category_data = [];
// Add default option
$category_data[] = ['id' => '', 'name' => 'All Categories'];

if (!empty($site_parent_products)) {
    foreach ($site_parent_products as $cat) {
        $category_data[] = [
            'id'   => $cat->ID,
            'name' => $cat->post_title
        ];
    }
}
// Encode to JSON for safe passing to JS
$json_categories = json_encode($category_data);


// Define allowed HTML tags: <br> and <i> (for safe output using wp_kses)
$allowed_html_tags = array(
    'br' => array(), // Allows <br>, <br/>, or <br /> tags
    'i'  => array()  // Allows <i> tags
);
?>

<section id="<?= esc_attr($site_block_opts['id']) ?>" class="custom-block block-hero-banner bottom-curve curve-up curve-bg-light d-flex linear-gradient d-pb-90 m-pb-40 bg-<?= esc_attr($site_block_opts['opts']['background']) ?> <?= esc_attr($site_parallax_class) ?>">
<?php 
if (!empty($site_block_opts['parallax_enabled'])) {
    site_add_block_parallax($site_block_opts['parallax_image'], $site_block_opts['parallax_position']);
}
?>
    <div class="content-wrap wrap <?= esc_attr($site_block_opts['class'] ?? '') ?>">
        <h1 class="heading">
            <?php 
           
            $content_before_searchbar = '';
            $searchbar_found = false;

            if (!empty($lines)) :
                foreach ($lines as $line) :
                    $line = trim($line);
                    if ($line === '') continue;

                    if (strpos($line, '{product_searchbar}') !== false) :
                        $searchbar_found = true;
                        
                        [$before_placeholder, $after] = explode('{product_searchbar}', $line) + [null, null];
                        
                     
                        $content_before_searchbar .= $before_placeholder;
                        

                        $before_sanitized = wp_kses($content_before_searchbar, $allowed_html_tags);
                        
                    
                        $before_output = rtrim($before_sanitized, '<br><br/><br />'); 
                        
            
                        $after_output  = trim(wp_kses($after, $allowed_html_tags));
                        ?>
             
             <span class="banner-text-before">
                
                 <?php echo $before_output; ?>

                 <?php if (!empty($after_output)): ?>
                 <i class="banner-mobile-text"><?php echo $after_output; ?></i>
                            <?php endif; ?>

             </span>
             
          
             
                        <div class="form-with-text d-flex align-left gap-60">
                            
                            <?php echo do_shortcode('[site_searchbar]'); ?>

                            <?php if (!empty($after_output)): ?>
                                <span class="form-label"><?php echo $after_output; ?></span>
                            <?php endif; ?>

                        </div>

                    <?php else : 
        
                        if (!$searchbar_found) :
                    
                            $content_before_searchbar .= $line . '<br>'; 
                        else:
                
                            ?>
                            <span><?php echo wp_kses($line, $allowed_html_tags); ?></span>
                        <?php endif;
                    endif; 
                endforeach; 
            endif; 
            ?>
        </h1>
    </div>
</section>