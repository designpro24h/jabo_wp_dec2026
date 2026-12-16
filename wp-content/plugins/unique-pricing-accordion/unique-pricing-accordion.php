<?php
/*
 * Plugin Name: Unique Pricing Accordion Plugin 
 * Description: A lightweight plugin to display pricing lists with expandable content using shortcode [unique_pricing_accordion].
 * Version: 1.0
 * Author: Khanh Nguyen
 * Email Author: designpro24h@gmail.com
*/

// Security check to prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin activation: create database table and default options
function unique_pricing_activate() {
    global $wpdb;

    // Create a custom table for pricing data
    $table_name = $wpdb->prefix . 'unique_pricing_items';
    $charset_collate = $wpdb->get_charset_collate();

    if ($wpdb->get_var("SHOW TABLES LIKE '{$table_name}'") != $table_name) {
        $sql = "CREATE TABLE {$table_name} (
            id INT(11) NOT NULL AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            price VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            icon VARCHAR(50) NOT NULL,
            PRIMARY KEY (id)
        ) {$charset_collate};";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    // Add default settings to wp_options
    $default_settings = [
        'default_currency' => 'USD',
        'default_price_format' => '$%s/month',
        'animation_speed' => '0.3s',
    ];
    add_option('unique_pricing_settings', $default_settings);
}
register_activation_hook(__FILE__, 'unique_pricing_activate');

// Plugin deactivation: remove settings (but keep data for reactivation)
function unique_pricing_deactivate() {
    delete_option('unique_pricing_settings');
}
register_deactivation_hook(__FILE__, 'unique_pricing_deactivate');

// Plugin uninstall: remove database table and settings
function unique_pricing_uninstall() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'unique_pricing_items';
    $wpdb->query("DROP TABLE IF EXISTS {$table_name}");
    delete_option('unique_pricing_settings');
}
register_uninstall_hook(__FILE__, 'unique_pricing_uninstall');

// Enqueue styles and scripts only when the shortcode is present
function unique_pricing_enqueue_assets() {
    if (has_shortcode(get_post()->post_content, 'unique_pricing')) {
        wp_enqueue_style('unique-pricing-style', plugins_url('/assets/css/unique-pricing-style.css', __FILE__));
        wp_enqueue_script('unique-pricing-script', plugins_url('/assets/js/unique-pricing-script.js', __FILE__), ['jquery'], null, true);
    }
}
add_action('wp_enqueue_scripts', 'unique_pricing_enqueue_assets');
//
// Đảm bảo rằng jQuery đã được enqueue và sau đó khai báo ajaxurl
function unique_pricing_enqueue_ajax_script() {
    // Kiểm tra xem jQuery đã được enqueue chưa
    wp_enqueue_script('jquery');

    // Enqueue script của bạn
    wp_enqueue_script('unique-pricing-frontend', plugins_url('/assets/js/unique-pricing-script.js', __FILE__), array('jquery'), null, true);

    // Localize ajaxurl vào trong script
    wp_localize_script('unique-pricing-frontend', 'ajaxurl', admin_url('admin-ajax.php'));

}
add_action('wp_enqueue_scripts', 'unique_pricing_enqueue_ajax_script');

require_once plugin_dir_path( __FILE__ ) . 'inc/unique-accordion-frontend.php';

// Add menu in admin panel
function unique_pricing_admin_menu() {
    add_menu_page(
        'Pricing Management',
        'Pricing Management',
        'manage_options',
        'unique-pricing',
        'unique_pricing_admin_page',
        'dashicons-money',
        26
    );
}
add_action('admin_menu', 'unique_pricing_admin_menu');

// Admin page for managing pricing
function unique_pricing_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'unique_pricing_items';

    // Handle form submissions for adding/updating items
    if (isset($_POST['submit_pricing_item'])) {
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title = sanitize_text_field($_POST['title']);
        $price = sanitize_text_field($_POST['price']);
        $description = sanitize_textarea_field($_POST['description']);
        $icon = sanitize_text_field($_POST['icon']);

        if ($id) {
            // Update existing item
            $wpdb->update(
                $table_name,
                ['title' => $title, 'price' => $price, 'description' => $description, 'icon' => $icon],
                ['id' => $id]
            );
        } else {
            // Insert new item
            $wpdb->insert(
                $table_name,
                ['title' => $title, 'price' => $price, 'description' => $description, 'icon' => $icon]
            );
        }
    }
    
    // Handle delete request
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $wpdb->delete($table_name, ['id' => $id]);
    }

    // Fetch all items
    $items = $wpdb->get_results("SELECT * FROM {$table_name}");

    // Render admin interface
    ?>
    <div class="wrap">
      
        <h2>Shortcode</h2>
        <p>
            Copy and paste the following shortcode to display the pricing table on any page or post:
        </p>
        <code style="background: #f1f1f1; padding: 5px; display: inline-block; border: 1px solid #ccc;">
            [unique_pricing]
        </code>
        <button id="copy-uniqueshortcode-btn" class="button-primary" style="margin-left: 10px;">Copy</button>

        <script>
           document.getElementById('copy-uniqueshortcode-btn').addEventListener('click', function() {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText('[unique_pricing]').then(function() {
                        alert('Shortcode copied to clipboard!');
                    }).catch(function(err) {
                        alert('Failed to copy the shortcode: ' + err);
                    });
                } else {
                    // Fallback: Use a temporary textarea for copying
                    var tempInput = document.createElement('textarea');
                    tempInput.value = '[unique_pricing]';
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    try {
                        document.execCommand('copy');
                        alert('Shortcode copied to clipboard!');
                    } catch (err) {
                        alert('Failed to copy the shortcode: ' + err);
                    }
                    document.body.removeChild(tempInput);
                }
            });

        </script>
          <h1>Pricing Management</h1>
        <button type="button" id="show-form-button" class="button-primary">Add</button>
        <?php
    // Hiển thị thông báo sau khi cập nhật thành công
    if (isset($_POST['submit_pricing_item']) && isset($_POST['unique_pricing_nonce']) && wp_verify_nonce($_POST['unique_pricing_nonce'], 'unique_pricing_action')) {
        echo '<div id="success-message" style="color: green; margin-top: 10px;">Updated successfully!</div>';
    }

    // Kiểm tra nếu đang ở chế độ chỉnh sửa
    if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
        // Lấy dữ liệu từ cơ sở dữ liệu
        $item_id = intval($_GET['id']);
        $item = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$table_name} WHERE id = %d", $item_id));
    }
    ?>
    <form method="post" id="pricing-form" style="display:none;">
    <input type="hidden" name="id" value="<?php echo isset($item) ? esc_attr($item->id) : ''; ?>">
    <input type="hidden" name="unique_pricing_nonce" value="<?php echo wp_create_nonce('unique_pricing_action'); ?>">


    <table>
        <tr>
            <th>Title</th>
            <td><input type="text" name="title" value="<?php echo isset($_GET['action']) && $_GET['action'] === 'edit' ? esc_attr($wpdb->get_var($wpdb->prepare("SELECT title FROM {$table_name} WHERE id = %d", intval($_GET['id'])))) : ''; ?>" required></td>
        </tr>
        <tr>
            <th>Price</th>
            <td><input type="text" name="price" value="<?php echo isset($_GET['action']) && $_GET['action'] === 'edit' ? esc_attr($wpdb->get_var($wpdb->prepare("SELECT price FROM {$table_name} WHERE id = %d", intval($_GET['id'])))) : ''; ?>" required></td>
        </tr>
        <tr>
            <th>Description</th>
            <td>
                <textarea name="description" required><?php echo isset($_GET['action']) && $_GET['action'] === 'edit' ? esc_textarea($wpdb->get_var($wpdb->prepare("SELECT description FROM {$table_name} WHERE id = %d", intval($_GET['id'])))) : ''; ?></textarea>
            </td>
        </tr>
        <tr>
            <th>Icon</th>
            <td><input type="text" name="icon" value="<?php echo isset($_GET['action']) && $_GET['action'] === 'edit' ? esc_attr($wpdb->get_var($wpdb->prepare("SELECT icon FROM {$table_name} WHERE id = %d", intval($_GET['id'])))) : ''; ?>"></td>
        </tr>
    </table>
    <input type="submit" name="submit_pricing_item" class="button-primary" value="<?php echo isset($_GET['action']) && $_GET['action'] === 'edit' ? 'Update' : 'Save'; ?>">
</form>
<script>
    // JavaScript to show and hide the form when the "Add" button is clicked
    document.getElementById('show-form-button').addEventListener('click', function() {
        var form = document.getElementById('pricing-form');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    });


       // Nếu đang chỉnh sửa, tự động hiển thị form
       <?php if (isset($_GET['action']) && $_GET['action'] === 'edit'): ?>
            document.getElementById('pricing-form').style.display = 'block';
        <?php endif; ?>
</script>
        <h2>Existing Items</h2>
        <table class="widefat">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Icon</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($items): ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo esc_html($item->id); ?></td>
                        <td><?php echo esc_html($item->title); ?></td>
                        <td><?php echo esc_html($item->price); ?></td>
                        <td><?php echo esc_html($item->description); ?></td>
                        <td><?php echo esc_html($item->icon); ?></td>
                        
                        <td>
                            <a href="?page=unique-pricing&action=edit&id=<?php echo $item->id; ?>">Edit</a> |
                            <a href="?page=unique-pricing&action=delete&id=<?php echo $item->id; ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No data available</td>
                        </tr>
                    <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}
//
// Handle AJAX request to save or update pricing item
function unique_pricing_save_item() {
    global $wpdb;
    $allowed_html = [
        'p' => [],
        'ul' => [],
        'li' => [],
        'strong' => [],
        'em' => [],
    ];
    // Check nonce for security
    if (!isset($_POST['unique_pricing_nonce']) || !wp_verify_nonce($_POST['unique_pricing_nonce'], 'unique_pricing_action')) {
        wp_send_json_error(['message' => 'Invalid nonce.']);
    }

    // Get form data from POST
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = sanitize_text_field($_POST['title']);
    $price = sanitize_text_field($_POST['price']);
    // $description = sanitize_textarea_field($_POST['description']);
    $description = wp_kses($_POST['description'], $allowed_html);
    $icon = esc_url_raw($_POST['icon']);  // Clean and validate icon URL

    // Kiểm tra xem URL có phải là một hình ảnh hợp lệ hay không
    // Kiểm tra nếu icon là một URL hợp lệ và là hình ảnh
    if (!filter_var($icon, FILTER_VALIDATE_URL) || !preg_match('/\.(jpg|jpeg|png|gif|svg)$/i', $icon)) {
        wp_send_json_error(['message' => 'Please enter a valid image URL.']);
    }
    error_log(print_r($_POST['icon'], true)); // Ghi giá trị vào log

        // Table name
        $table_name = $wpdb->prefix . 'unique_pricing_items';

        // Check if it's an update or insert operation
        if ($id) {
            // Update existing item
            $result = $wpdb->update(
                $table_name,
                [
                    'title' => $title,
                    'price' => $price,
                    'description' => $description,
                    'icon' => $icon
                ],
                ['id' => $id]
            );

            // Check if update was successful
            if ($result !== false) {
                wp_send_json_success(['message' => 'Item updated successfully.']);
            } else {
                wp_send_json_error(['message' => 'Failed to update the item.']);
            }
        } else {
            // Insert new item
            $result = $wpdb->insert(
                $table_name,
                [
                    'title' => $title,
                    'price' => $price,
                    'description' => $description,
                    'icon' => $icon
                ]
            );

            // Check if insert was successful
            if ($result !== false) {
                wp_send_json_success(['message' => 'Item added successfully.']);
            } else {
                wp_send_json_error(['message' => 'Failed to add the item.']);
            }
        }
    
}

add_action('wp_ajax_unique_pricing_save_item', 'unique_pricing_save_item');
// Edit
// Xử lý yêu cầu AJAX để xóa mục giá
function unique_pricing_delete_item() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'unique_pricing_items';

    // Lấy ID từ request
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    // Nếu ID hợp lệ thì xóa mục
    if ($id) {
        $wpdb->delete($table_name, ['id' => $id]);
        $response = ['success' => true, 'message' => 'Item deleted successfully.'];
    } else {
        $response = ['success' => false, 'message' => 'Invalid item ID.'];
    }

    // Trả về kết quả dưới dạng JSON
    wp_send_json($response);
}

// Đăng ký các hành động AJAX cho các yêu cầu của Edit và Delete
add_action('wp_ajax_unique_pricing_save_item', 'unique_pricing_save_item');
add_action('wp_ajax_unique_pricing_delete_item', 'unique_pricing_delete_item');

// Restrict plugin usage to administrators only
function unique_pricing_restrict_access() {
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have permission to access this page.'));
    }
}
add_action('admin_init', 'unique_pricing_restrict_access');
