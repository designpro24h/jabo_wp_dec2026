<?php
/**
 * @package Category Projects Showcase
 * @version 1.0.1
 */
/**
 * Plugin Name: Category Projects Showcase
 * Description: Hiển thị bài viết theo category dưới dạng tab và lưới 2 hàng 3 cột.
 * Version:  1.0.1
 * Author: Khanh Nguyen
 * Author Email: designpro24h@gmail.com
 */
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! defined( 'PCS_CATEGORY_PROJECT_SC_PATH' ) ) {
    define( 'PCS_CATEGORY_PROJECT_SC_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'PCS_CATEGORY_PROJECT_URL' ) ) {
    define( 'PCS_CATEGORY_PROJECT_URL', plugin_dir_url( __FILE__ ) );
}


// Active plugin
function cps_activate() {
    add_option('cps_selected_categories', []);
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'cps_activate');

// Deactive plugin
function cps_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'cps_deactivate');
 
// uninstall plugin
function cps_uninstall() {
    delete_option('cps_selected_categories');
}
register_uninstall_hook(__FILE__, 'cps_uninstall');

// management backend
require_once plugin_dir_path(__FILE__) . 'backend/management.php';


// Tải CSS và JS
function pcs_category_sc_enqueue_scripts() {

    // wp_enqueue_style('slick-css', plugin_dir_url(__FILE__) . 'vendor/slick.css');
    // wp_enqueue_style('slick-theme-css',  plugin_dir_url(__FILE__) .'vendor/slick-theme.min.css');
   
    wp_enqueue_style('pcs_category_sc_style', plugin_dir_url(__FILE__) . 'assets/css/tabs_categories.css');

   // wp_enqueue_script('pcs-project-slider-script', PCS_PROJECT_SLIDER_URL . 'assets/js/pcs_frontend.js', array('jquery'), null, true);    
}
add_action('wp_enqueue_scripts', 'pcs_category_sc_enqueue_scripts');


// Đăng ký shortcode để hiển thị category theo tab
function cps_display_categories_and_posts() {
    $selected_categories = get_option('cps_selected_categories', []);
    if (empty($selected_categories)) return '<p>No categories selected.</p>';
    // Sắp xếp danh mục theo ID
    sort($selected_categories);
    ob_start();
    ?>
    <div class="cps-container">
        <ul class="cps-tabs">
            <?php foreach ($selected_categories as $index => $cat_id): 
                $category = get_category($cat_id); ?>
                <li class="cps-tab <?php echo $index === 0 ? 'active' : ''; ?>" data-cat-id="<?php echo $category->term_id; ?>">
                    <?php echo $category->name; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="cps-content">
            <?php foreach ($selected_categories as $index => $cat_id): ?>
                <div class="cps-posts <?php echo $index === 0 ? 'active' : ''; ?>" data-cat-id="<?php echo $cat_id; ?>">
                    <?php cps_display_posts_by_category($cat_id); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
   
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".cps-tab").forEach(tab => {
                tab.addEventListener("click", function () {
                    document.querySelectorAll(".cps-tab").forEach(t => t.classList.remove("active"));
                    this.classList.add("active");
                    let catId = this.getAttribute("data-cat-id");
                    document.querySelectorAll(".cps-posts").forEach(postList => {
                        postList.classList.remove("active");
                        if (postList.getAttribute("data-cat-id") == catId) {
                            postList.classList.add("active");
                        }
                    });
                });
            });
        });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('category_projects_shortcode', 'cps_display_categories_and_posts');

// Hàm hiển thị bài viết theo category
function cps_display_posts_by_category($category_id) {
    $query = new WP_Query([ 'cat' => $category_id, 'posts_per_page' => 6 ]);
    if ($query->have_posts()):
        while ($query->have_posts()): $query->the_post();
        $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
    ?>
            <?php
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium'); 
                $default_image_url = plugin_dir_url(__FILE__) . 'assets/images/default-thumb.jpg';
                
                $image_url = !empty($thumbnail_url) ? $thumbnail_url : $default_image_url;
            ?>
            <a href="<?php echo esc_url(get_permalink()); ?>" class="cps-post">
                 <div class="cps-thumbs-future" style="background-image: url('<?php echo esc_url($image_url); ?>');">
                
                    <div class="cps-overlay">
                        <h3 class="cps-title"><?php the_title(); ?></h3>
                        <p class="cps-desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                    </div>
                </div>
            </a>
        <?php endwhile;
        wp_reset_postdata();
    else:
        echo '<p>No posts found.</p>';
    endif;
}
// Shortcode chỉ hiển thị bài viết từ danh mục "Future Development"
function shortcode_future_dev() {
    $category = get_category_by_slug('future-developments'); // Lấy danh mục theo slug
    if (!$category) return '<p>Category "Future Development" not found.</p>';

    ob_start();
    ?>
    
    <div class="cps-container">
        <div class="cps-content">
            <div class="cps-posts active">
                <?php cps_display_latest_posts_by_category($category->term_id,3); ?>
            </div>
        </div>
    </div>
    
    <?php
    return ob_get_clean();
}
add_shortcode('shortcode_future_dev', 'shortcode_future_dev');

// Hiển thị số lượng bài viết giới hạn từ danh mục, sắp xếp theo ngày mới nhất
function cps_display_latest_posts_by_category($category_id, $post_limit) {
    $query = new WP_Query([
        'cat' => $category_id,
        'posts_per_page' => $post_limit,
        'orderby' => 'date',
        'order' => 'DESC'
    ]);

    if ($query->have_posts()):
        while ($query->have_posts()): $query->the_post();
            $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
        ?>
            <div class="cps-post">
                <div class="cps-thumbs-future" style="background-image: url('<?php echo esc_url($thumbnail_url); ?>');">
                    <div class="cps-overlay">
                        <h3 class="cps-title"><?php the_title(); ?></h3>
                        <p class="cps-desc"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile;
        wp_reset_postdata();
    else:
        echo '<p>No posts found.</p>';
    endif;
}