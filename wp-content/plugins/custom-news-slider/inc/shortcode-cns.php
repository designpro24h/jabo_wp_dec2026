<?php
function cns_display_slider($atts) {
    wp_enqueue_style('cns-swiper-style', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('cns-swiper-script', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), null, true);
    
     // Load custom CSS & JS từ plugin
    
    $plugin_url = plugins_url('assets/', dirname(__FILE__));
     wp_enqueue_style('cns-style', $plugin_url . 'css/style-news-slider.css');
     wp_enqueue_script('cns-script', $plugin_url . 'js/js-news-slider.js', array('jquery'), null, true);


    global $wpdb;
    $table_name = $wpdb->prefix . 'cns_news';
    $news_items = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC ");

    if (!$news_items) return '<p>No news available.</p>';


    ob_start();
    ?>


    <div class="cns-slider-container">
    <div class="swiper cns-news-slider 1111">
        <div class="swiper-wrapper">
            <?php foreach ($news_items as $item): ?>
                <div class="swiper-slide"> <!-- Đã thêm class swiper-slide -->
                     <a href="<?php echo esc_url($item->url); ?>" target="_blank" class="cns-news-item">
                            <img src="<?php echo esc_url($item->thumbnail); ?>" alt="<?php echo esc_attr($item->title); ?>">
                            <h3 class="cns-news--title"><?php echo esc_html($item->title); ?></h3>
                            
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Pagination -->
        <div class="swiper-pagination"></div>
    </div>
</div>
   <?php
    return ob_get_clean();
}
add_shortcode('custom_news_slider', 'cns_display_slider');
