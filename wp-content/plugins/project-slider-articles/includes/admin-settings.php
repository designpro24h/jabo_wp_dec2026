<?php
if (!defined('ABSPATH')) {
    exit; // Chặn truy cập trực tiếp
}

// Tạo menu trong admin
function pcs_project_slider_menu() {
    add_menu_page(
        'PCS Slider Category',
        'PCS Slider',
        'manage_options',
        'pcs-project-slider',
        'pcs_project_slider_settings_page',
        'dashicons-images-alt2',
        20
    );
}
add_action('admin_menu', 'pcs_project_slider_menu');

// Trang cài đặt plugin
function pcs_project_slider_settings_page() {
    if (isset($_POST['pcs_project_slider_categories'])) {
        $selected_categories = array_map('sanitize_text_field', $_POST['pcs_project_slider_categories']);
        update_option('pcs_project_slider_categories', $selected_categories);
    }

    $selected_categories = get_option('pcs_project_slider_categories', []);
    ?>
    <div class="wrap">
        <h1>PCS Slider Settings</h1>
        <form method="post">
            <label for="pcs_project_slider_categories"><strong>Chọn danh mục:</strong></label>
            <select name="pcs_project_slider_categories[]" id="pcs_project_slider_categories" multiple style="width: 100%; height: 150px;">
                <?php
                $categories = get_categories(array('hide_empty' => false));
                foreach ($categories as $category) {
                    $selected = in_array($category->term_id, $selected_categories) ? 'selected' : '';
                    echo '<option value="' . esc_attr($category->term_id) . '" ' . $selected . '>' . esc_html($category->name) . '</option>';
                }
                ?>
            </select>
            <p><small>Nhấn giữ phím <strong>Ctrl</strong> (Windows) hoặc <strong>Cmd</strong> (Mac) để chọn nhiều danh mục.</small></p>
            <input type="submit" value="Lưu" class="button button-primary">
        </form>
        <h2>Embed Shortcode</h2>
        <p>Copy and paste the shortcode below into any page or post:</p>
        <input type="text" value="[pcs_project_slider]" readonly onclick="this.select();" style="width: 100%; padding: 5px; font-size: 16px;">
    </div>
    <?php
}
