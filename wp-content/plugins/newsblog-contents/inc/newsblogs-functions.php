<?php
if (!defined('ABSPATH')) {
    exit; // Ngăn truy cập trực tiếp
}
// Include Admin and Frontend classes
// require_once plugin_dir_path( __FILE__ ) . 'inc/unique-accordion-frontend.php';
//require_once plugin_dir_path( __FILE__ ) . 'includes/class-frontend.php';

function render_newsblogs_block_shortcode($atts) {
    
    $query_args = array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'order' => 'DESC',
        'category_name' =>'blog',

      //  'post_status' => 'publish',  // Chỉ lấy bài viết có trạng thái publish
    );
    $query = new WP_Query($query_args);

    if (!$query->have_posts()) {
        return '<p class="check_content">No posts found in this category.</p>';
    }

    $output = '<div class="slider-blog" >';

    while ($query->have_posts()) {
        $query->the_post();
        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
        $title = get_the_title();
        $permalink = get_permalink();
      
         // Kiểm tra nếu excerpt không tồn tại, lấy đoạn ngắn từ nội dung
         $the_excerpt  = get_the_excerpt();
         $content = get_the_content();
         if (empty($the_excerpt)) {
             
             $the_excerpt = wp_trim_words(strip_tags($content), 20, '...');
         }else {
            // Cắt ngắn excerpt nếu nó dài hơn 25 ký tự
            $the_excerpt = wp_trim_words($the_excerpt, 20, '...');
        }

        $output .= '<a class="block--item" href="' . esc_url($permalink) . '">
                        <div class="block--thumbnail" style="background-image: url(' . esc_url($thumbnail_url) . ');"></div>
                        <div class="block-wrp-content">
                            <h2 class="block-hdg--title " >' . esc_html($title) . '</h2>
                            <p class="block-desc-short">' . esc_html($the_excerpt) . '</p>
                        </div>
                    </a>';
    }
  
    wp_reset_postdata();
  $output .= '</div>
    <div class="btn-wrap">
        <div class="btn-custom prev-btn"></div>
        <div class="btn-custom next-btn"></div>
    </div>
  ';

  
    return $output;
   
  
}
add_shortcode('newsblogs_block', 'render_newsblogs_block_shortcode');


