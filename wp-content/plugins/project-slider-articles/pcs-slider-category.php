<?php
/*
Plugin Name: PCS Slider Category
Description: Plugin displays posts by category with 2 rows 3 columns layout and slider.
Version: 1.0
Author: Khanh Nguyen
Author Email: designpro24h@gmail.com
License: GPL2
*/


if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}

/**
 * Define constant
 */

if ( ! defined( 'PCS_PROJECT_SLIDER_PATH' ) ) {
    define( 'PCS_PROJECT_SLIDER_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'PCS_PROJECT_SLIDER_URL' ) ) {
    define( 'PCS_PROJECT_SLIDER_URL', plugin_dir_url( __FILE__ ) );
}


// Kích hoạt plugin
function pcs_project_slider_activate() {
    add_option('pcs_project_slider_category', '');
}
register_activation_hook(__FILE__, 'pcs_project_slider_activate');

// Hủy kích hoạt plugin
function pcs_project_slider_deactivate() {
    delete_option('pcs_project_slider_category');
}
register_deactivation_hook(__FILE__, 'pcs_project_slider_deactivate');


// Tải CSS và JS
function pcs_project_slider_enqueue_scripts() {

    // Swiper CSS
    wp_enqueue_style('swiper-css',plugin_dir_url(__FILE__) . 'assets/swiper/swiper-bundle.css',array(),'11.0.5');
    // Swiper JS
    wp_enqueue_script('swiper-js',plugin_dir_url(__FILE__) . 'assets/swiper/swiper-bundle.min.js',array(),'11.0.5',true);

    wp_enqueue_style('glightbox-css',plugin_dir_url(__FILE__) . 'assets/vendor/glightbox/css/glightbox.min.css',array(),null,false);

    wp_enqueue_script('glightbox-js', plugin_dir_url(__FILE__) . 'assets/vendor/glightbox/js/glightbox.min.js', array(), null, false);

    
   
    

    wp_enqueue_style('pcs-project-slider-style', plugin_dir_url(__FILE__) . 'assets/css/pcs_style.css');

    wp_enqueue_script('pcs-project-slider-script', plugin_dir_url(__FILE__) . 'assets/js/pcs_frontend.js', array('jquery'), null, true);

    wp_enqueue_script('main-pcs-script', plugin_dir_url(__FILE__) . 'assets/js/pcs_main.js', array('jquery'), null, true);

}
add_action('wp_enqueue_scripts', 'pcs_project_slider_enqueue_scripts');


// Tải các file cần thiết
require_once PCS_PROJECT_SLIDER_PATH . 'includes/admin-settings.php';
require_once PCS_PROJECT_SLIDER_PATH . 'includes/pass_project_shortcode.php';

require_once PCS_PROJECT_SLIDER_PATH . 'includes/current_project.php';

require_once PCS_PROJECT_SLIDER_PATH . 'includes/futured_project.php';

require_once PCS_PROJECT_SLIDER_PATH . 'includes/blog_article.php';

//require_once PCS_PROJECT_SLIDER_PATH . 'includes/related_blogs.php';
// Kiểm tra file có tồn tại trước khi require
$related_blogs_file = PCS_PROJECT_SLIDER_PATH . 'includes/related_blogs.php';

if (file_exists($related_blogs_file)) {
    require_once $related_blogs_file;
} else {
    error_log('Error: related_blogs.php not found in ' . $related_blogs_file);
}

