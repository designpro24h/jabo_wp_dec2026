<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/*
 * Plugin Name: CK Slider Slick
 * Description: Plugin tạo slider với Slick, chỉ dành cho Administrator để upload và quản lý.
 * Version: 1.0
 * Requires PHP: 7.0
 * Requires at least: 5.0
 * Author:            Khanh Nguyen
 * Email Author:      designpro24h@gmail.com
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:      ck-slider-slider
 * Domain Path:       /languages
 */
// Chặn truy cập trực tiếp

/**
 * === Tính năng Active Plugin ===
 */
define("CKSS_PLUGIN_URL", plugin_dir_url(__FILE__));

function ck_slider_activate() {
    // Thêm option mặc định khi plugin được kích hoạt
    if (!get_option('ck_slider_slicks')) {
        add_option('ck_slider_slicks', '');
        error_log('Option ck_slider_slicks added to the database.');
    } else {
        error_log('Option ck_slider_slicks already exists.');
    }
   
}
register_activation_hook(__FILE__, 'ck_slider_activate');

/**
 * === Tính năng Deactivate Plugin ===
 */
function ck_slider_deactivate() {
    // Plugin bị vô hiệu hóa, nhưng không xóa dữ liệu
    // Nếu cần xử lý thêm, có thể thêm logic tại đây
}
register_deactivation_hook(__FILE__, 'ck_slider_deactivate');

/**
 * === Tính năng Uninstall Plugin ===
 */
function ck_slider_uninstall() {
    // Xóa dữ liệu khi plugin bị gỡ bỏ
    delete_option('ck_slider_slicks');
}
register_uninstall_hook(__FILE__, 'ck_slider_uninstall');

/**
 * === Tắt Tự Động Cập Nhật Plugin ===
 */
add_filter('auto_update_plugin', function ($update, $item) {
    if ($item->plugin === plugin_basename(__FILE__)) {
        return false;
    }
    return $update;
}, 10, 2);

$admin_file = plugin_dir_path(__FILE__) . 'inc/ck-slider-admin.php';
$frontend_file = plugin_dir_path(__FILE__) . 'ck-slider-frontend.php';



if (file_exists($admin_file)) {
    require_once $admin_file;
}

if (file_exists($frontend_file)) {
    require_once $frontend_file;
}

/**
 * Translate Plugin
 */
function ck_slider_load_textdomain() {
    load_plugin_textdomain('ck-slider', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'ck_slider_load_textdomain');

function ck_slider_admin_assets($hook) {
    // Check if we're on the plugin's admin page
    if ($hook !== 'toplevel_page_ck-slider-slick') {
        return;
    }

    // Enqueue WordPress Media Uploader
    wp_enqueue_media();

    // Enqueue custom admin style
    wp_enqueue_style('ck-backend-style', plugin_dir_url(__FILE__) . 'assets/admin/ck-backend-style.css');

    // Enqueue the custom admin script (only once)
    wp_enqueue_script(
        'ck-slider-admin',
        plugin_dir_url(__FILE__) . 'assets/admin/ck-slider-admin.js', // Correct path
        ['jquery'],
        null,
        true
    );

    // Localize script for AJAX calls
    wp_localize_script('ck-slider-admin', 'ajaxurl', admin_url('admin-ajax.php'));
}
add_action('admin_enqueue_scripts', 'ck_slider_admin_assets');



// Tải script và style cho frontend
function ck_slider_enqueue_assets() {
    global $post;
    

    if (isset($post->post_content) && has_shortcode($post->post_content, 'ck_slider_slick')) {
   
        // Tải CSS
        wp_enqueue_style('slick-css', plugin_dir_url(__FILE__) . 'assets/vendor/slick.css');
        wp_enqueue_style('slick-theme-css',  plugin_dir_url(__FILE__) .'assets/vendor/slick-theme.min.css');
        wp_enqueue_style('ck-slide-style', plugin_dir_url(__FILE__) . 'assets/css/ck-slide-style.css');

        // Tải JS
        wp_enqueue_script('jquery-js',  plugin_dir_url(__FILE__) .'assets/vendor/jquery.min.js', [], '3.6.0', true);
        wp_enqueue_script('slick-js',  plugin_dir_url(__FILE__) .'assets/vendor/slick.min.js', ['jquery'], '1.8.1', true);
        wp_enqueue_script('ck-slide-frontend', plugin_dir_url(__FILE__) . 'assets/js/ck-slide-frontend.js', ['jquery', 'slick-js'], null, true);
    } else {
        // Nếu không tìm thấy shortcode, thông báo trong console
        //echo "<script type='text/javascript'>console.log('Không tồn tại plugin');</script>";
    }
}
add_action('wp_enqueue_scripts', 'ck_slider_enqueue_assets');




