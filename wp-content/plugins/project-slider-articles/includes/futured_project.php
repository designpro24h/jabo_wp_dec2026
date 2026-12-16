<?php

if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}
// short code 2
function shortcode_future_develop($atts) {


       // Đảm bảo CSS/JS được tải khi shortcode được gọi
       wp_enqueue_style('pcs-project-slider-style');
       wp_enqueue_script('pcs-project-slider-script');

    // Lấy ID của danh mục "Past Projects"
    $category = get_category_by_slug('future-developments');
    if (!$category) {
        return '<p>Danh mục "Future Projects" không tồn tại.</p>';
    }

    // Truy vấn bài viết thuộc danh mục "Past Projects"
    $query_args = array(
        'post_type'      => 'post',
        'posts_per_page' => 9, // Hiển thị tổng cộng 9 bài viết
        'cat'            => $category->term_id,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $query = new WP_Query($query_args);

    if (!$query->have_posts()) {
        return '<p>Không có bài viết nào trong danh mục "Past Projects".</p>';
    }

    ob_start();
    ?>
<!-- Bọc toàn bộ slider -->
<div class="pcs-past-project-slider swiper">
    <div class="swiper-container future-develop-swiper">
        <?php $slider_id = 'pcs-gallery-' . uniqid(); ?>
        <div class="swiper-wrapper">
            <?php while ($query->have_posts()) : $query->the_post(); ?>

            <?php
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); 
                $plugin_url = plugin_dir_url(dirname(__FILE__));
                $default_image_url = $plugin_url . 'assets/images/default-thumb.jpg';
                $image_url = !empty($thumbnail_url) ? $thumbnail_url : $default_image_url;
            ?>

            <!-- <a href="<?php echo esc_url($thumbnail_url); ?>" class="swiper-slide glightbox"
                data-gallery="<?php echo esc_attr($slider_id); ?>" data-type="image" data-elementor-lightbox="disabled"> -->
            <a href="<?php echo esc_url(get_permalink()); ?>" class="swiper-slide">
                <div class="pcs_card__future" style="">
                    <img src="<?php echo esc_url($image_url); ?>" class="pcs_card__image" />
                    <div class="pcs_card__overlay">
                        <h3 class="pcs_card__title"><?php the_title(); ?></h3>
                        <p class="pcs_card__desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <div class="swiper-pagination swiper-3-pagination"></div>

    </div>
    <div class="swiper-button-next swiper-3-next swiper-navBtn"></div>
    <div class="swiper-button-prev swiper-3-prev swiper-navBtn"></div>
</div>
<style>
    .future-develop-swiper .swiper-pagination-clickable .swiper-pagination-bullet {
        height: 15px;
        width: 15px;
        margin: 0 6px;
    }
</style>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const swiper3 = new Swiper(".future-develop-swiper", {
        slidesPerView: 3,
        spaceBetween: 25,
        loop: false,
        centerSlide: true,
        fade: true,
        grabCursor: true,
        // autoplay: {
        //     delay: 3500,
        //     disableOnInteraction: false
        // },
        keyboard: {
            enabled: true,
            onlyInViewport: false,
        },
        pagination: {
            el: '.swiper-3-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
             nextEl: '.swiper-3-next',
            prevEl: '.swiper-3-prev',
        },

        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 15
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 20
            }
        }
    });
});
</script>
<?php

    return ob_get_clean();
}
add_shortcode('display_future_develop', 'shortcode_future_develop');

    
    