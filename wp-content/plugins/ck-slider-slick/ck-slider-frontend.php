<?php
// Chặn truy cập trực tiếp
if (!defined('ABSPATH')) {
    exit;
}

//Kiểm tra function bên dưới, bổ sung thuộc tính alt lấy từ media của wordpress
function ck_slider_display($atts) {
    global $wpdb;

    // Lấy ID từ shortcode
    $atts = shortcode_atts(['id' => 0], $atts);
    $gallery_id = intval($atts['id']);

    if ($gallery_id <= 0) {
        return '<p>Không tìm thấy Gallery.</p>';
    }

    // Truy xuất dữ liệu Gallery từ cơ sở dữ liệu
    $table_name = $wpdb->prefix . CK_SLIDER_PLUGIN_PREFIX . 'gallery';
    $gallery = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $gallery_id));

    if (!$gallery || empty($gallery->images)) {
        return '<p>Gallery không tồn tại hoặc không có hình ảnh.</p>';
    }

    // Chuyển đổi danh sách ảnh thành mảng
    $images = explode(',', $gallery->images);

    // Bắt đầu tạo HTML slider
    ob_start();
    ?>
<div class="ck-slider-main" id="ck-slider-main-<?php echo esc_attr($gallery->id); ?>">
    <!-- Slider chính (dành cho ảnh lớn) -->
    <div class="slider slider-for">
        <?php foreach ($images as $image):
         $attachment_id = attachment_url_to_postid($image); // Lấy ID của ảnh từ URL
         $alt_text = get_post_meta($attachment_id, '_wp_attachment_image_alt', true); // Lấy giá trị alt từ metadata

         // Lấy tên hình ảnh nếu alt rỗng
         if (empty($alt_text)) {
             $alt_text = pathinfo($image, PATHINFO_FILENAME); // Lấy tên file không bao gồm đuôi
         }
             ?>
        <div>
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt_text); ?>" width="100%"
                height="auto">
        </div>
        <?php endforeach; ?>

    </div>

    <!-- Slider thu nhỏ (dành cho các ảnh nhỏ) -->
    <div class="slider slider-nav">
        <?php foreach ($images as $image):
               $attachment_id = attachment_url_to_postid($image); // Lấy ID của ảnh từ URL
               $alt_text = get_post_meta($attachment_id, '_wp_attachment_image_alt', true); // Lấy giá trị alt từ metadata

               // Lấy tên hình ảnh nếu alt rỗng
               if (empty($alt_text)) {
                   $alt_text = pathinfo($image, PATHINFO_FILENAME); // Lấy tên file không bao gồm đuôi
               }
                 ?>
        <div>
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($alt_text); ?>" width="100%"
                height="auto">
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php
    return ob_get_clean();
}
add_shortcode('ck_slider_slick', 'ck_slider_display');

?>