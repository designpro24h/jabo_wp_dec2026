<?php

if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}

// Shortcode hiển thị bài viết dưới dạng slider 2 hàng 3 cột

function pcs_project_slider_shortcode($atts) {
     // Đảm bảo CSS/JS được tải khi shortcode được gọi
     wp_enqueue_style('pcs-project-slider-style');
     wp_enqueue_script('pcs-project-slider-script');


    $selected_categories = get_option('pcs_project_slider_categories', []);

    if (empty($selected_categories)) {
        return '<p>Không có danh mục nào được chọn để hiển thị bài viết.</p>';
    }

    // Lấy toàn bộ bài viết của các category đã chọn
    $query_args = array(
        'post_type'      => 'post',
        
        'posts_per_page' => 30,
        'category__in'   => $selected_categories,
        'orderby'        => 'date',       // Sắp xếp theo ngày
        'order'          => 'DESC',       // Mới nhất trước
    );

    $query = new WP_Query($query_args);

    // echo '<p>Số lượng bài viết tìm thấy: ' . $query->found_posts . '</p>';

    if (!$query->have_posts()) {
        return '<p>Không có bài viết nào trong danh mục đã chọn.</p>';
    }
        
    ob_start(); 
   ?>
<!-- Bọc toàn bộ slider trong container -->

<div class="pcs-project-slider" id="pass-project-wrap">
    <!-- <div class="mySwiper swiper-container" class="mySwiper" pagination="true" pagination-clickable="true"
        slides-per-view="3" grid-rows="2" space-between="30"> -->

    <div class="mySwiper pcs-swiper-desktop swiper-container" >
        <?php $slider_id = 'pcs-gallery-' . uniqid(); ?>
        <?php 
                // Giả sử $query đã có bài viết đúng như đoạn của bạn

                $posts_per_slide = 6; // 6 bài / slide
                $post_count = 0;

                echo '<div class="swiper-wrapper">';

                while ($query->have_posts()) : $query->the_post();
                    if ($post_count % $posts_per_slide == 0) {
                        // Nếu không phải bài đầu tiên thì đóng slide trước
                        if ($post_count > 0) {
                            echo '</div></div>'; // đóng div.swiper-slide và div.inner-slide-group
                        }
                        // Mở slide mới
                        echo '<div class="swiper-slide"><div class="inner-slide-group" style="display: flex; flex-wrap: wrap; gap: 20px;">';
                    }
                    // Mỗi bài viết nằm trong 1 div con (cột)
                    ?>
                    <?php
                        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); 
                        $plugin_url = plugin_dir_url(dirname(__FILE__));
                        $default_image_url = $plugin_url . 'assets/images/default-thumb.jpg';
                        $image_url = !empty($thumbnail_url) ? $thumbnail_url : $default_image_url;
                    ?>
        <div class="pcs_card__future" style="width: calc(33.333% - 13.333px);">
            <a href="<?php the_permalink(); ?>">
                <img src="<?php echo esc_url($image_url); ?>"
                    class="pcs_card__image" />
                <div class="pcs_card__overlay">
                    <h3 class="pcs_card__title"><?php the_title(); ?></h3>
                    <p class="pcs_card__desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                </div>
            </a>
        </div>
        <?php
                    $post_count++;
                endwhile;

                // Đóng slide cuối cùng nếu có bài viết
                if ($post_count > 0) {
                    echo '</div></div>';
                }

                echo '</div>'; // đóng swiper-wrapper

                wp_reset_postdata();
                ?>

        <!-- Add Pagination -->
        <div class="swiper-pagination swiper-1-pagination"></div>
        <!-- <div class="autoplay-progress">
                <svg viewBox="0 0 48 48">
                    <circle cx="24" cy="24" r="20"></circle>
                </svg>
                <span></span>
             </div> -->
    </div>

    <div class="mySwiper pcs-swiper-mobile swiper-container">
        <?php $slider_id = 'pcs-gallery-' . uniqid(); ?>
        <div class="swiper-wrapper">
            <?php 
            // Vòng lặp hiển thị bài viết
            while ($query->have_posts()) :
                $query->the_post();
                // Lấy URL ảnh đại diện
        
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); 
                $plugin_url = plugin_dir_url(dirname(__FILE__));
                $default_image_url = $plugin_url . 'assets/images/default-thumb.jpg';
                $image_url = !empty($thumbnail_url) ? $thumbnail_url : $default_image_url;
            ?>
            <div class="swiper-slide ">
                <a href="<?php echo esc_url(get_permalink()); ?>">
                    <div class="pcs_card__future" style="">
                        <img src="<?php echo esc_url($image_url); ?>" class="pcs_card__image" />
                        <div class="pcs_card__overlay">
                            <h3 class="pcs_card__title"><?php the_title(); ?></h3>
                            <p class="pcs_card__desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                        </div>
                    </div>
                </a>
            </div>

            <?php endwhile;  wp_reset_postdata(); ?>
        </div>
        <div class="swiper-pagination swiper-1-pagination"></div>
    </div>
    <!-- <div class="swiper-button-next swiper-1-next swiper-navBtn"></div>
    <div class="swiper-button-prev swiper-1-prev swiper-navBtn"></div> -->
</div>

<script>

</script>

<style>


</style>
<?php

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('pcs_project_slider', 'pcs_project_slider_shortcode');