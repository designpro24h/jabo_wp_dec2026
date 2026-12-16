<?php
/**
 * Plugin Name: Custom News Slider
 * Description: Plugin tạo slider 3 item hiển thị tin tức từ website khác, lưu MySQL riêng biệt.
 * Version: 1.1
 * Author: Khanh Nguyen
 * Email Author: designpro24h@gmail.com
 */

if (!defined('ABSPATH')) {
    exit; // Bảo mật
}
// Định nghĩa đường dẫn plugin
define('CNS_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Kết nối các file chức năng
require_once plugin_dir_path(__FILE__) . '/inc/install.php';
// Thêm menu vào Dashboard
require_once plugin_dir_path(__FILE__) . 'inc/admin-settings.php';

// Đăng ký shortcode hiển thị slider
require_once plugin_dir_path(__FILE__) . '/inc/shortcode-cns.php';


// Active Plugin: Tạo bảng MySQL
register_activation_hook(__FILE__, 'cns_create_db_table');

// Deactive Plugin: Không xóa database
register_deactivation_hook(__FILE__, function () {});

// Uninstall Plugin: Xóa bảng MySQL
register_uninstall_hook(__FILE__, 'cns_remove_db_table');
function cns_remove_db_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'cns_news';
    $wpdb->query("DROP TABLE IF EXISTS $table_name");
}

