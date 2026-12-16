<?php 
if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}
// Function
function shortcode_related_news_slider($atts) {
    wp_enqueue_style('related-swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('related-swiper-script', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), null, true);
    
     // Load custom CSS & JS từ plugin
    
    $plugin_url = plugins_url('assets/', dirname(__FILE__));
     wp_enqueue_style('custom-slider-style', $plugin_url . 'css/related-blogs-slider.css');
     wp_enqueue_script('custom-slider-script', $plugin_url . 'js/related-blogs-slider.js', array('jquery'), null, true);


    $categories = array('national-housing-market-trends', 'pacific-northwest-focus', 'local-market-dynamics');
    $category_ids = array();

    foreach ($categories as $category_slug) {
        $category = get_category_by_slug($category_slug);
        if ($category) {
            $category_ids[] = $category->term_id;
        }
    }

    if (empty($category_ids)) {
        return '<p>No related news found.</p>';
    }

    $query_args = array(
        'post_type'      => 'post',
        'posts_per_page' => 9,
        'category__in'   => $category_ids,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $query = new WP_Query($query_args);

    if (!$query->have_posts()) {
        return '<p>No related news found.</p>';
    }

    ob_start();
    ?>
    <div class="related-news-container">
        <div class="swiper related-news-slider">
            <div class="swiper-wrapper">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="swiper-slide">
                        <a href="<?php the_permalink(); ?>" class="related-news-item">
                            <div class="related-news-image">
                                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="<?php the_title(); ?>">
                            </div>
                            <h3 class="related-news-title"><?php the_title(); ?></h3>
                        </a>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
   
    <?php
    return ob_get_clean();
}
add_shortcode('related_news_slider', 'shortcode_related_news_slider');
