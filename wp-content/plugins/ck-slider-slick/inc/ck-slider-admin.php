<?php

if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}

// Định nghĩa tiền tố riêng cho plugin để tránh xung đột
define('CK_SLIDER_PLUGIN_PREFIX', 'ck_slider_');

// Tạo bảng trong cơ sở dữ liệu khi plugin được kích hoạt
function ck_slider_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . CK_SLIDER_PLUGIN_PREFIX . 'gallery';

    // Kiểm tra bảng đã tồn tại chưa
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $sql = "CREATE TABLE $table_name (
            id BIGINT(20) NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            images TEXT NOT NULL,
            shortcode VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)
        );";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
register_activation_hook(__FILE__, 'ck_slider_create_table');

// Tạo menu quản lý slider
function ck_slider_create_menu() {
    add_menu_page(
        'CK Slider',
        'CK Slider',
        'manage_options',
        'ck-slider-slick',
        'ck_slider_admin_page',
        'dashicons-images-alt2',
        20
    );
}
add_action('admin_menu', 'ck_slider_create_menu');

// Trang quản lý slider
function ck_slider_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }

    global $wpdb;
    $galleries = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}" . CK_SLIDER_PLUGIN_PREFIX . "gallery");

    ?>
    <div class="wrap">
        <h1>CK Slider Gallery</h1>

        <h2><?php echo __('Quản lý Gallery', 'ck-slider'); ?></h2>
        <p><button id="ck-slider-create-gallery" class="button button-primary">Add Gallery</button></p>

        <h3>Gallery List</h3>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Tên Gallery</th>
                    <th>Shortcode</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($galleries as $gallery) : ?>
                    <tr>
                 
                        <td><?php echo esc_html($gallery->name); ?></td>
                        <td>[ck_slider_slick id=<?php echo esc_attr($gallery->id); ?>]</td>
                        <td><button class="button button-secondary edit-gallery" data-gallery-id="<?php echo esc_attr($gallery->id); ?>">Edit</button></td>
                        <td><button class="button button-danger delete-gallery" data-gallery-id="<?php echo esc_attr($gallery->id); ?>">Delete</button> </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <form id="ck-slider-gallery-form" style="display: none;">
            <h2>Add Gallery</h2>
            <div class="input-group mb-3">
                <label for="gallery-name">Gallery Name:</label>
               
            </div>
             <div class="input-group mb-3">
                <input type="text" id="gallery-name" name="gallery-name" class="form-control regular-text">
               

            </div>
            <div class="input-group mb-3">
                <input type="file" class="custom-file-input" id="ck-slider-upload">
                <label class="custom-file-label" for="ck-slider-upload">Choose file</label>
            </div>

            <input type="hidden" id="ck_slider_slicks" name="ck_slider_slicks">
            <input type="hidden" id="gallery-id" name="gallery-id">
            <div id="ck-slider-preview"></div>
            <button id="ck-slider-save" class="button button-primary">Save</button>
            <button type="button" id="ck-slider-cancel" class="button button-secondary">Cancel</button>
            <?php wp_nonce_field('ck_slider_nonce_action', 'ck_slider_nonce_field'); ?>
        </form>
    </div>
    <?php
}

// Lấy dữ liệu gallery khi chỉnh sửa

add_action('wp_ajax_ck_slider_get_gallery_data', 'ck_slider_get_gallery_data');
function ck_slider_get_gallery_data() {
    if (!isset($_POST['gallery_id']) || !is_numeric($_POST['gallery_id'])) {
        wp_send_json_error(['message' => 'Không có ID gallery.']);
    }

    global $wpdb;
    $gallery_id = intval($_POST['gallery_id']);
    $gallery = $wpdb->get_row("SELECT * FROM {$wpdb->prefix}" . CK_SLIDER_PLUGIN_PREFIX . "gallery WHERE id = $gallery_id");

    if ($gallery) {
        wp_send_json_success(['name' => $gallery->name, 'images' => $gallery->images]);
    } else {
        wp_send_json_error(['message' => 'Gallery không tồn tại.']);
    }
}

add_action('wp_ajax_ck_slider_save_gallery', 'ck_slider_save_gallery');
function ck_slider_save_gallery() {
    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'ck_slider_nonce_action')) {
        wp_send_json_error(['message' => 'Nonce không hợp lệ.']);
        exit;
    }

    if (empty($_POST['gallery_name']) || empty($_POST['images'])) {
        wp_send_json_error(['message' => 'Dữ liệu không hợp lệ.']);
        exit;
    }

    global $wpdb;
    $gallery_name = sanitize_text_field($_POST['gallery_name']);
    $images = sanitize_text_field($_POST['images']);
    $gallery_id = isset($_POST['gallery_id']) ? intval($_POST['gallery_id']) : 0;

    // Kiểm tra xem gallery với tên và hình ảnh đã tồn tại chưa
    $existing_gallery = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}ck_slider_gallery WHERE name = %s AND images = %s",
            $gallery_name,
            $images
        )
    );

    if ($existing_gallery) {
        wp_send_json_error(['message' => 'Gallery với tên và hình ảnh này đã tồn tại.']);
        exit;
    }

    if ($gallery_id > 0) {
        // Cập nhật gallery
        $updated = $wpdb->update(
            $wpdb->prefix . 'ck_slider_gallery',
            ['name' => $gallery_name, 'images' => $images],
            ['id' => $gallery_id]
        );

        if ($updated === false) {
            wp_send_json_error(['message' => 'Không thể cập nhật dữ liệu.']);
        } else {
            wp_send_json_success(['message' => 'Gallery đã được cập nhật.']);
        }
    } else {
        // Tạo mới gallery
        // Tạo lại shortcode với ID tương ứng
       

        $shortcode = '[ck_slider_slick id=' . $gallery_id . ']';


        $inserted = $wpdb->insert(
            $wpdb->prefix . 'ck_slider_gallery',
            ['name' => $gallery_name, 'images' => $images, 'shortcode' => $shortcode]
        );

        if ($inserted === false) {
            wp_send_json_error(['message' => 'Không thể lưu gallery mới.']);
        } else {
            wp_send_json_success(['message' => 'Gallery mới đã được tạo.']);
        }
    }
    exit;
}

add_action('wp_ajax_ck_slider_delete_image', 'ck_slider_delete_image');
function ck_slider_delete_image() {
    // Bật lỗi để kiểm tra
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Kiểm tra nonce
    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'ck_slider_nonce_action')) {
        wp_send_json_error(['message' => 'Nonce không hợp lệ.']);
        exit; // Ngừng thực thi ngay lập tức sau khi gửi lỗi
    }

    // Kiểm tra URL ảnh
    if (!isset($_POST['image_url']) || empty($_POST['image_url'])) {
        wp_send_json_error(['message' => 'URL ảnh không hợp lệ.']);
        exit; // Ngừng thực thi
    }

    $image_url = esc_url_raw($_POST['image_url']);
    $gallery_id = isset($_POST['gallery_id']) ? intval($_POST['gallery_id']) : 0;

    // Đường dẫn vật lý của ảnh
    $image_path = str_replace(wp_get_upload_dir()['baseurl'], wp_get_upload_dir()['basedir'], $image_url);
    if (file_exists($image_path)) {
        if (!unlink($image_path)) {
            wp_send_json_error(['message' => 'Không thể xóa ảnh vật lý.']);
            exit; // Ngừng thực thi nếu không thể xóa ảnh
        }
    } else {
        wp_send_json_error(['message' => 'Ảnh không tồn tại trên server.']);
        exit; // Nếu ảnh không tồn tại thì dừng lại
    }

    // Cập nhật cơ sở dữ liệu
    if ($gallery_id > 0) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ck_slider_gallery';

        // Lấy danh sách ảnh hiện tại từ gallery
        $gallery = $wpdb->get_row($wpdb->prepare("SELECT images FROM $table_name WHERE id = %d", $gallery_id));
        if ($gallery) {
            $images = explode(',', $gallery->images);
            $updated_images = array_filter($images, function ($image) use ($image_url) {
                return $image !== $image_url; // Loại bỏ ảnh vừa xóa
            });

            // Cập nhật lại danh sách ảnh trong cơ sở dữ liệu
            $wpdb->update(
                $table_name,
                ['images' => implode(',', $updated_images)],
                ['id' => $gallery_id],
                ['%s'],
                ['%d']
            );

            wp_send_json_success(['message' => 'Hình ảnh đã được xóa thành công.']);
        } else {
            wp_send_json_error(['message' => 'Gallery không tồn tại.']);
        }
    } else {
        wp_send_json_error(['message' => 'ID gallery không hợp lệ.']);
    }

    exit;
}


//
add_action('wp_ajax_ck_slider_delete_gallery', 'ck_slider_delete_gallery');
function ck_slider_delete_gallery() {
    // Kiểm tra quyền truy cập
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Bạn không có quyền thực hiện thao tác này.']);
        wp_die();
    }

    // Kiểm tra nonce
    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'ck_slider_nonce_action')) {
        wp_send_json_error(['message' => 'Nonce không hợp lệ.']);
        wp_die();
    }

    // Kiểm tra ID Gallery
    if (!isset($_POST['gallery_id']) || !is_numeric($_POST['gallery_id'])) {
        wp_send_json_error(['message' => 'ID Gallery không hợp lệ.']);
        wp_die();
    }

    global $wpdb;
    $gallery_id = intval($_POST['gallery_id']);
    $table_name = $wpdb->prefix . CK_SLIDER_PLUGIN_PREFIX . 'gallery';

    // Xóa gallery khỏi cơ sở dữ liệu
    $deleted = $wpdb->delete($table_name, ['id' => $gallery_id], ['%d']);

    if ($deleted === false) {
        wp_send_json_error(['message' => 'Không thể xóa Gallery.']);
    } else {
        wp_send_json_success(['message' => 'Gallery đã được xóa thành công.']);
    }

    wp_die();
}


?>
