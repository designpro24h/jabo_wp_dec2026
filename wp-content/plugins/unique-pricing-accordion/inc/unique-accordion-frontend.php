<?php 
// Security check to prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
// Register shortcode
function unique_pricing_shortcode() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'unique_pricing_items';
    $items = $wpdb->get_results("SELECT * FROM {$table_name}");

    // Build the output
    ob_start();
    ?>
    <div class="pricing-wrapper">
    <?php foreach ($items as $index => $item): ?>
        <div class="item" onclick="toggleContent(this)">
            <h3 class="title-hg">
                <img src="<?php echo esc_url($item->icon); ?>" alt="Icon">
                <?php echo esc_html($item->title); ?>
            </h3>
            <div class="right-section" >
            <!--div class="price" style="">Starting at <span>$<!?php echo esc_html($item->price); ?></span>/month</div-->
                <div class="price" style=""></div>
                <span class="arrow <?php echo $index === 0 ? 'open' : ''; ?>"></span>
            </div>
        </div>
        <div class="content <?php echo $index === 0 ? 'show' : ''; ?>">
    <?php echo wp_kses_post($item->description); ?>
</div>
    <?php endforeach; ?>
    </div>
    <script>
    function toggleContent(element) {
        const allContents = document.querySelectorAll('.content');
        const allArrows = document.querySelectorAll('.arrow');

        const content = element.nextElementSibling;
        const arrow = element.querySelector('.arrow');

        // Kiểm tra trạng thái hiện tại của mục đang được nhấp
        const isCurrentlyOpen = content.classList.contains('show');

        // Đóng tất cả các mục
        allContents.forEach((c) => c.classList.remove('show'));
        allArrows.forEach((a) => a.classList.remove('open'));

        // Nếu mục hiện tại không mở, mở mục đó
        if (!isCurrentlyOpen) {
            content.classList.add('show');
            arrow.classList.add('open');
        }
    }
    </script>
    
    
    <?php
    return ob_get_clean();
}
add_shortcode('unique_pricing', 'unique_pricing_shortcode');