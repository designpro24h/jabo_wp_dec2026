<?php

// Thêm menu trong Admin Panel
function cps_admin_menu() {
    add_menu_page(
        'Category Projects Settings',
        'Category Projects',
        'manage_options',
        'cps-settings',
        'cps_admin_page',
        'dashicons-category'
    );
}
add_action('admin_menu', 'cps_admin_menu');

// Hiển thị trang cài đặt admin
function cps_admin_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cps_categories'])) {
        $categories = array_map('intval', $_POST['cps_categories']);
        update_option('cps_selected_categories', $categories);
        echo '<div class="updated"><p>Categories updated successfully!</p></div>';
    }

    $selected_categories = get_option('cps_selected_categories', []);
    $all_categories = get_categories(['hide_empty' => 0]);
    ?>
    <div class="wrap">
        <h1>Category Projects Settings</h1>
        <form method="POST">
            <label for="cps_categories">Select Categories:</label>
            <select name="cps_categories[]" multiple style="width: 100%; max-width: 400px;">
                <?php foreach ($all_categories as $category): ?>
                    <option value="<?php echo $category->term_id; ?>" <?php echo in_array($category->term_id, $selected_categories) ? 'selected' : ''; ?>>
                        <?php echo $category->name; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>
            <input type="submit" class="button button-primary" value="Save Categories">
        </form>
    </div>
    <?php
}
