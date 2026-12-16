<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/*
 * Plugin Name: List Clients Custom
 * Description: Save Contact Form 7 submissions to a MySQL database.
 * Version: 1.0
 * Requires PHP: 7.0
 * Requires at least: 5.0
 * Author:            Khanh Nguyen
 * Email Author:      designpro24h@gmail.com
*/
if (in_array('contact-form-7/wp-contact-form-7.php', apply_filters('active_plugins', get_option('active_plugins')))) {
// Disable auto-update for this plugin
add_filter('auto_update_plugin', function($update, $item) {
    if (isset($item->slug) && $item->slug === 'list-clients-custom') {
        return false; // Disable auto-update for this plugin
    }
    return $update;
}, 10, 2);


// Hook into Contact Form 7 submission
add_action('wpcf7_mail_sent', 'save_contact_form_submission');

function save_contact_form_submission($contact_form) {
    global $wpdb;

    // Get the selected form ID from plugin settings
    $selected_form_id = get_option('list_clients_custom_form_id');

    // Only process submissions from the selected form
    if ($contact_form->id() != $selected_form_id) {
        return;
    }

    // Extract form data
    $submission = WPCF7_Submission::get_instance();
    if ($submission) {
        $data = $submission->get_posted_data();

        $full_name = sanitize_text_field($data['full-name']);
        $email = sanitize_email($data['your-email']);
        $phone = sanitize_text_field($data['your-phone']);
        $reason = sanitize_text_field($data['select-reasion']);
        $location = sanitize_text_field($data['your-location']);
        $message = sanitize_textarea_field($data['your-message']);

        $prepared_data = [
            'form_id' => $contact_form->id(),
            'form_title' => $contact_form->title(),
            'full_name' => $full_name,
            'email' => $email,
            'phone' => $phone,
            'reason' => $reason,
            'location' => $location,
            'message' => $message,
            'submitted_at' => current_time('mysql'),
        ];

        // Save to MySQL database
        $table_name = $wpdb->prefix . 'clients';
        $wpdb->insert(
            $table_name,
            $prepared_data,
            ['%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s']
        );
    }
}

// Create database table on plugin activation
function create_clients_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'clients';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        form_id mediumint(9) NOT NULL,
        form_title varchar(255) NOT NULL,
        full_name varchar(255) NOT NULL,
        email varchar(255) NOT NULL,
        phone varchar(20) NOT NULL,
        reason varchar(255) NOT NULL,
        location varchar(255),
        message text,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
register_activation_hook(__FILE__, 'create_clients_table');

// Remove database table on plugin deactivation
function delete_clients_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'clients';
    $wpdb->query($wpdb->prepare("DROP TABLE IF EXISTS %s", $table_name));
}
register_deactivation_hook(__FILE__, 'delete_clients_table');

// Restrict plugin access to administrators only
function restrict_plugin_access() {
    if (!current_user_can('administrator')) {
        wp_die(__('You do not have sufficient permissions to access this page.'));
    }
}
add_action('admin_init', 'restrict_plugin_access');

// Add admin menu to display submissions and settings
function add_clients_menu() {
    add_menu_page(
        __('Client Submissions', 'textdomain'),
        __('Client Submissions', 'textdomain'),
        'administrator',
        'client-submissions',
        'display_client_submissions',
        'dashicons-list-view',
        26
    );

    add_submenu_page(
        'client-submissions',
        __('Settings', 'textdomain'),
        __('Settings', 'textdomain'),
        'administrator',
        'client-submissions-settings',
        'display_client_settings'
    );
}
add_action('admin_menu', 'add_clients_menu');

// Display submissions in admin dashboard
function display_client_submissions() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'clients';
    $results = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A);

    echo '<div class="wrap">';
    echo '<h1>' . __('Client Submissions', 'textdomain') . '</h1>';
    echo '<table class="widefat fixed" cellspacing="0">
            <thead>
                <tr>
                    <th>' . __('ID', 'textdomain') . '</th>
                    <th>' . __('Form ID', 'textdomain') . '</th>
                    <th>' . __('Form Title', 'textdomain') . '</th>
                    <th>' . __('Full Name', 'textdomain') . '</th>
                    <th>' . __('Email', 'textdomain') . '</th>
                    <th>' . __('Phone', 'textdomain') . '</th>
                    <th>' . __('Reason', 'textdomain') . '</th>
                    <th>' . __('Location', 'textdomain') . '</th>
                    <th>' . __('Message', 'textdomain') . '</th>
                    <th>' . __('Submitted At', 'textdomain') . '</th>
                </tr>
            </thead>
            <tbody>';

    if ($results) {
        foreach ($results as $row) {
            echo '<tr>
                    <td>' . esc_html($row['id']) . '</td>
                    <td>' . esc_html($row['form_id']) . '</td>
                    <td>' . esc_html($row['form_title']) . '</td>
                    <td>' . esc_html($row['full_name']) . '</td>
                    <td>' . esc_html($row['email']) . '</td>
                    <td>' . esc_html($row['phone']) . '</td>
                    <td>' . esc_html($row['reason']) . '</td>
                    <td>' . esc_html($row['location']) . '</td>
                    <td>' . esc_html($row['message']) . '</td>
                    <td>' . esc_html($row['submitted_at']) . '</td>
                </tr>';
        }
    } else {
        echo '<tr><td colspan="10">' . __('No submissions found.', 'textdomain') . '</td></tr>';
    }

    echo '</tbody></table></div>';
}

// Display plugin settings
function display_client_settings() {
    if (isset($_POST['list_clients_custom_form_id'])) {
        update_option('list_clients_custom_form_id', intval($_POST['list_clients_custom_form_id']));
        echo '<div class="updated"><p>' . __('Settings saved.', 'textdomain') . '</p></div>';
    }

    $selected_form_id = get_option('list_clients_custom_form_id', '');

    echo '<div class="wrap">';
    echo '<h1>' . __('Settings', 'textdomain') . '</h1>';
    echo '<form method="post" action="">';
    echo '<table class="form-table">
            <tr>
                <th scope="row"><label for="list_clients_custom_form_id">' . __('Form ID to Track', 'textdomain') . '</label></th>
                <td><input name="list_clients_custom_form_id" type="number" id="list_clients_custom_form_id" value="' . esc_attr($selected_form_id) . '" class="regular-text"></td>
            </tr>
        </table>';
    echo '<p class="submit"><input type="submit" class="button-primary" value="' . __('Save Changes', 'textdomain') . '"></p>';
    echo '</form></div>';
}
}
else {
    // If Contact Form 7 is not active, show admin notice
    function cf7_dependency_notice() {
        echo '<div class="notice notice-warning is-dismissible">
            <p>' . __('List Clients Custom plugin requires Contact Form 7 to be installed and active.', 'textdomain') . '</p>
        </div>';
    }
    add_action('admin_notices', 'cf7_dependency_notice');
}

