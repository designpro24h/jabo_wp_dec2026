<?php

if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}
// short code 2
function shortcode_blog_category($atts) {

    $atts = shortcode_atts(array(
        'category' => '',
        'posts_per_page' => 6, // Số bài viết hiển thị
    ), $atts, 'shows_blog_category');

    if (empty($atts['category'])) {
        return '<p>Vui lòng cung cấp danh mục cần hiển thị.</p>';
    }

    $category = get_category_by_slug($atts['category']);
    if (!$category) {
        return '<p>Danh mục không tồn tại.</p>';
    }

    // Truy vấn bài viết thuộc danh mục cụ thể
    $query_args = array(
        'post_type'      => 'post',
        'posts_per_page' => $atts['posts_per_page'],
        'cat'            => $category->term_id,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $query = new WP_Query($query_args);

    if (!$query->have_posts()) {
        return '<p>Không có bài viết nào trong danh mục này.</p>';
    }

    ob_start();
    ?>
   <div class="pcs-blog">
        <h2 class="pcs-blog-hdg2"><?php echo esc_html($category->name); ?></h2>
        <div class="pcs-blog-grid">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <?php $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>
                <div class="pcs-blog-item">
                    <a href="<?php echo esc_url(get_permalink()); ?>">
                        <img src="<?php echo esc_url($thumbnail_url); ?>" class="pcs-blog-image" alt="<?php the_title(); ?>" />
                    </a>
                    <div class="pcs-blog-content">
                        <h3 class="pcs-blog-title">
                            <a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a>
                        </h3>
                        <p class="pcs-blog-desc"><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                        <a href="<?php echo esc_url(get_permalink()); ?>" class="pcs-read-more">View more details <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<style>
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css');
.pcs-blog {
    position: relative;
    margin: 40px 0 0px;
}

.pcs-blog .pcs-blog-hdg2 {
    display: inline-block;
    margin-bottom:32px;
    padding-bottom: 10px;
    font-family: "Inter", Sans-serif;
    font-size: 36px;
    font-weight: 700;
    line-height: 48px;
    border-bottom: 2px solid #1C0F13;
    
}

.pcs-blog-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
}

.pcs-blog-item {
    background: #fff;
    border-radius: 0px;
    overflow: hidden;
    /* box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); */
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.pcs-blog-item:hover {
    /* transform: translateY(-5px);
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.15); */
}

.pcs-blog-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
}

.pcs-blog-content {
    padding: 15px 0;
}

.pcs-blog-content h3 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}

.pcs-blog-content h3 a {
    color: #1C0F13;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 24px;
    text-transform: capitalize;
    line-height: 32px;
    text-decoration: none;
    transition: color 0.3s ease;
}

.pcs-blog-content h3 a:hover {
    color: #1AB2CA;
}

.pcs-blog-grid .pcs-blog-desc {
    font-family: 'Inter', sans-serif;
    font-weight: 400;
    font-size: 16px;
    line-height: 24px;
    color: #6B7280;
    margin-bottom: 10px;


}


.pcs-blog-grid .pcs-read-more {
    display: flex;
    align-items: center;
    gap: 8px; /* Tạo khoảng cách giữa text và icon */
    font-size: 14px;
    font-weight: bold;
    color: #1AB2CA;
    text-decoration: none;
    transition: color 0.3s ease;
}

.pcs-blog-grid .pcs-read-more i {
    font-size: 16px; /* Điều chỉnh kích thước icon */
    transition: transform 0.3s ease;
}

.pcs-blog-grid .pcs-read-more:hover {
    color: #1C0F13;
}

@media (max-width:1025px) {
    .pcs-blog {
        margin: 0 20px;
    }
    .pcs-blog-grid {
        
        grid-template-columns: repeat(1, 1fr);
        gap: 10px;
    }
    .pcs-blog .pcs-blog-hdg2 {
        font-size: 20px;
        line-height: 28px;
    }
    .pcs-blog .pcs-blog-title {
        font-size: 20px;
    }
}

</style>
    
    
  <?php wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('shows_blog_category', 'shortcode_blog_category');

    
    
