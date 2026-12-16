<?php 
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/*
 * Plugin Name: my api pcs 
 * Description: Plugin tạo my api pcs và quản lý. [my_api_pcs]
 * Version: 1.0
 * Requires PHP: 7.0
 * Requires at least: 5.0
 * Author:            Khanh Nguyen
 * Email Author:      designpro24h@gmail.com
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:     my_api_pcs
 * Domain Path:       /languages
 */
// Chặn truy cập trực tiếp

/**
 * === Tính năng Active Plugin ===
 */

function my_api_pcs_display($atts) {
    global $wpdb;

   
    ob_start();
    ?>
    <div class="ck-slider-main" >
        <h2>Hello world</h2>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('my_api_pcs', 'my_api_pcs_display');

?>
