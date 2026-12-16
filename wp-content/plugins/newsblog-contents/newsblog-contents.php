<?php
/*
 * Plugin Name: News Blog Contents
 * Description: A plugin to display  News Blog Contents on Page shortcode newsblogs_block
 * Version: 1.0
 * Author: Khanh Nguyen
 * Email Author: designpro24h@gmail.com
 */

 if (!defined('ABSPATH')) { exit; }
// Kích hoạt plugin
function newsblogs_plugin_activate() {
    if (!get_option('newsblogs_plugin_version')) {
        add_option('newsblogs_plugin_version', '1.0'); // Lưu thông tin phiên bản plugin
    }
    error_log('Plugin activated successfully.'); // Ghi log kiểm tra
}
register_activation_hook(__FILE__, 'newsblogs_plugin_activate');

// Vô hiệu hóa plugin
function newsblogs_plugin_deactivate() {
     
}
register_deactivation_hook(__FILE__, 'newsblogs_plugin_deactivate');

// Xóa plugin
function newsblogs_plugin_uninstall() {
    // Xóa các thiết lập hoặc dữ liệu được lưu bởi plugin
    delete_option('newsblogs_plugin_version');
}

function enqueue_block_load_more_script() {
    global $post;

    if ( isset($post->post_content) && has_shortcode($post->post_content, 'newsblogs_block') ) {
    // Tải CSS
    wp_enqueue_style('slick-css', plugin_dir_url(__FILE__) . 'vendor/slick.css');
    wp_enqueue_style('slick-theme-css',  plugin_dir_url(__FILE__) .'vendor/slick-theme.min.css');
    

    // Tải JS
    wp_enqueue_script('jquery-js',  plugin_dir_url(__FILE__) .'vendor/jquery.min.js', [], '3.6.0', true);
    wp_enqueue_script('slick-js',  plugin_dir_url(__FILE__) .'vendor/slick.min.js', ['jquery'], '1.8.1', true);


        // Enqueue CSS
        wp_enqueue_style('newsblogs_contents-style', plugin_dir_url(__FILE__) . 'assets/css/newsblogs_contents.css', array(), '2.3.4');
        wp_enqueue_script('newsblogs_contents-script', plugin_dir_url(__FILE__) . 'assets/js/newsblogs_contents.js', array('jquery'), '', true);
    }
}
add_action('wp_enqueue_scripts', 'enqueue_block_load_more_script');

// Load các file trong thư mục inc
require_once plugin_dir_path(__FILE__) . 'inc/newsblogs-functions.php';


// Ẩn plugin với user không phải administrator
add_filter('all_plugins', 'newsblogs_restrict_plugin_visibility');
function newsblogs_restrict_plugin_visibility($plugins) {
    if (!current_user_can('administrator')) {
        // Lấy đường dẫn chính của plugin
        $plugin_basename = plugin_basename(__FILE__);
        if (isset($plugins[$plugin_basename])) {
            unset($plugins[$plugin_basename]);
        }
    }
    return $plugins;
}
// Vô hiệu hóa tự động cập nhật plugin này
add_filter('auto_update_plugin', 'newsblogs_disable_auto_update', 10, 2);
function newsblogs_disable_auto_update($update, $item) {
    // Kiểm tra nếu plugin này là "News Blog Contents"
    if (isset($item->slug) && $item->slug === plugin_basename(__FILE__)) {
        return false; // Không cho phép tự động cập nhật
    }
    return $update;
}