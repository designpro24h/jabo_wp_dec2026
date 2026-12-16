<?php
// Không cho truy cập trực tiếp
if (!defined('ABSPATH')) {
    exit;
}

// Load CSS & JS trong Admin
function cns_admin_enqueue_styles($hook) {
    if ($hook !== 'toplevel_page_custom-news-slider') return;

    wp_enqueue_media();
    wp_enqueue_style('cns-admin-style', plugins_url('../assets/css/admin-style.css', __FILE__));
    wp_enqueue_script('cns-admin-script', plugins_url('../assets/js/cns_admin.js', __FILE__), ['jquery'], null, true);
}
add_action('admin_enqueue_scripts', 'cns_admin_enqueue_styles');

// Tạo menu Admin
function cns_add_admin_menu() {
    add_menu_page('Custom News Slider', 'News Slider', 'manage_options', 'custom-news-slider', 'cns_admin_page');
}
add_action('admin_menu', 'cns_add_admin_menu');

// Hiển thị trang Admin
function cns_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'cns_news';

    // Kiểm tra quyền
    if (!current_user_can('edit_posts')) {
        wp_die(__('Bạn không có quyền truy cập trang này.'));
    }

    // Xử lý cập nhật bài viết
    if (isset($_POST['cns_update_news']) && check_admin_referer('cns_update_news_action', 'cns_nonce')) {
        $id = intval($_POST['news_id']);
        $title = sanitize_text_field($_POST['title']);
        $description = sanitize_textarea_field($_POST['description']);
        $thumbnail = esc_url_raw($_POST['thumbnail']);
        $url = esc_url_raw($_POST['url']);

        $wpdb->update($table_name, [
            'title' => $title,
            'description' => $description,
            'thumbnail' => $thumbnail,
            'url' => $url
        ], ['id' => $id]);

        echo '<div class="updated"><p>News Updated!</p></div>';
    }

    // Xử lý thêm bài viết mới
    if (isset($_POST['cns_add_news']) && check_admin_referer('cns_save_news', 'cns_nonce')) {
        $title = sanitize_text_field($_POST['title']);
        $description = sanitize_textarea_field($_POST['description']);
        $thumbnail = esc_url_raw($_POST['thumbnail']);
        $url = esc_url_raw($_POST['url']);

        $wpdb->insert($table_name, [
            'title' => $title,
            'description' => $description,
            'thumbnail' => $thumbnail,
            'url' => $url,
            'created_at' => current_time('mysql'),
        ]);

        echo '<div class="updated"><p>News Added!</p></div>';
    }

    // Xử lý xóa bài viết
    if (isset($_GET['delete']) && check_admin_referer('cns_delete_news_' . intval($_GET['delete']), 'cns_nonce')) {
        $wpdb->delete($table_name, ['id' => intval($_GET['delete'])]);
        echo '<div class="updated"><p>News Deleted!</p></div>';
    }

    // Lấy danh sách tin tức
    $news = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");

    // Kiểm tra nếu có bài viết cần chỉnh sửa
    $editing_news = null;
    if (isset($_GET['edit'])) {
        $editing_news = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", intval($_GET['edit'])));
    }
    ?>

    <div class="wrap">
        <h2>Manage News Slider</h2>

        <!-- Hiển thị Shortcode -->
        <div class="cns-shortcode-box">
            <strong>Shortcode để sử dụng:</strong> 
            <input type="text" value="[custom_news_slider]" id="cns-shortcode" readonly>
            <button class="button copy-btn" onclick="copyShortcode()">Copy</button>
        </div>

        <form method="POST" class="cns-admin-form">
            <?php wp_nonce_field($editing_news ? 'cns_update_news_action' : 'cns_save_news', 'cns_nonce'); ?>

            <input type="hidden" name="news_id" value="<?php echo esc_attr($editing_news->id ?? ''); ?>">

            <div class="input-group">
                <input type="text" name="title" placeholder="Title" value="<?php echo esc_attr($editing_news->title ?? ''); ?>" required>
            </div>
            <div class="input-group">
                <input type="text" id="cns_thumbnail" name="thumbnail" placeholder="Image URL" value="<?php echo esc_url($editing_news->thumbnail ?? ''); ?>" required>
                <button type="button" class="button button-secondary" id="cns_upload_btn">Upload Image</button>
            </div>
            <img id="cns_preview" src="<?php echo esc_url($editing_news->thumbnail ?? ''); ?>" style="max-width: 100px; display: <?php echo isset($editing_news->thumbnail) ? 'block' : 'none'; ?>; margin-top: 10px;">
            
            <textarea name="description" placeholder="Description"><?php echo esc_textarea($editing_news->description ?? ''); ?></textarea>
            <input type="text" name="url" placeholder="Redirect URL" value="<?php echo esc_url($editing_news->url ?? ''); ?>" required>

            <?php if ($editing_news): ?>
                <button type="submit" name="cns_update_news" class="button button-primary">Update News</button>
                <a href="?page=custom-news-slider" class="button">Cancel</a>
            <?php else: ?>
                <button type="submit" name="cns_add_news" class="button button-primary">Add News</button>
            <?php endif; ?>
        </form>

        <h3>Existing News</h3>
        <div class="cns-news-list">
            <?php foreach ($news as $item): ?>
                <div class="cns-news-item">
                    <strong><?php echo esc_html($item->title); ?></strong>
                    <img width="100" height="60" src="<?php echo esc_url($item->thumbnail); ?>" alt="<?php echo esc_attr($item->title); ?>">
                    <a href="?page=custom-news-slider&edit=<?php echo $item->id; ?>" class="button">Edit</a>
                    <a href="?page=custom-news-slider&delete=<?php echo $item->id; ?>&cns_nonce=<?php echo wp_create_nonce('cns_delete_news_' . $item->id); ?>" class="button">Delete</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function copyShortcode() {
            let shortcodeInput = document.getElementById("cns-shortcode");
            shortcodeInput.select();
            document.execCommand("copy");
            alert("Shortcode đã được copy: " + shortcodeInput.value);
        }
    </script>

    <?php
}
?>
