<?php
/**
 * Built-in contact form for the isContactPage template. Messages are emailed
 * and stored as a private "Messages" post type.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'jb_message',
			array(
				'labels'          => array(
					'name'          => __( 'Messages', 'jabooda' ),
					'singular_name' => __( 'Message', 'jabooda' ),
					'all_items'     => __( 'Messages', 'jabooda' ),
					'edit_item'     => __( 'Message', 'jabooda' ),
					'not_found'     => __( 'No messages yet', 'jabooda' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-format-chat',
				'menu_position'   => 25,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

add_filter(
	'manage_jb_message_posts_columns',
	function ( $cols ) {
		$cols['title']    = __( 'Subject', 'jabooda' );
		$cols['jb_from']  = __( 'From', 'jabooda' );
		$cols['date']     = __( 'Received', 'jabooda' );
		return $cols;
	}
);
add_action(
	'manage_jb_message_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'jb_from' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_jb_from', true ) );
		}
	},
	10,
	2
);

/**
 * Handle the form post.
 */
function jb_handle_contact() {
	$page_id = isset( $_POST['jb_page'] ) ? absint( $_POST['jb_page'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified below.
	$back    = $page_id ? get_permalink( $page_id ) : home_url( '/' );
	$back    = $back ? $back : home_url( '/' );
	$go      = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'jb_msg', $status, $back ) . '#jb-contact-form' );
		exit;
	};

	if ( ! isset( $_POST['jb_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jb_contact_nonce'] ) ), 'jb_contact' ) ) {
		$go( 'error' );
	}
	if ( ! empty( $_POST['jb_website'] ) ) { // Honeypot.
		$go( 'ok' );
	}

	$first   = isset( $_POST['jb_first'] ) ? sanitize_text_field( wp_unslash( $_POST['jb_first'] ) ) : '';
	$last    = isset( $_POST['jb_last'] ) ? sanitize_text_field( wp_unslash( $_POST['jb_last'] ) ) : '';
	$email   = isset( $_POST['jb_email'] ) ? sanitize_email( wp_unslash( $_POST['jb_email'] ) ) : '';
	$subject = isset( $_POST['jb_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['jb_subject'] ) ) : '';
	$message = isset( $_POST['jb_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['jb_message'] ) ) : '';

	// Same required fields as the live site's form: first name, last name and email.
	if ( ! is_email( $email ) || '' === $first || '' === $last ) {
		$go( 'invalid' );
	}
	if ( '' === $subject ) {
		$subject = __( 'Contact form', 'jabooda' );
	}

	$name = trim( $first . ' ' . $last );
	wp_insert_post(
		array(
			'post_type'    => 'jb_message',
			'post_status'  => 'private',
			'post_title'   => $subject,
			'post_content' => $message,
			'meta_input'   => array(
				'_jb_from' => ( $name ? $name . ' ' : '' ) . '<' . $email . '>',
			),
		)
	);

	// Recipient comes from the page settings, never from the request.
	$to = '';
	if ( $page_id && 'page-templates/template-contact.php' === get_page_template_slug( $page_id ) ) {
		$data = jb_template_data( 'page-templates/template-contact.php', $page_id );
		$to   = $data['form']['recipient'];
	}
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$body  = sprintf( "%s: %s\n%s: %s\n%s: %s\n\n%s", __( 'Name', 'jabooda' ), $name, __( 'Email', 'jabooda' ), $email, __( 'Subject', 'jabooda' ), $subject, $message );
	// The message is already stored, so a mail server problem never loses it.
	wp_mail(
		$to,
		/* translators: 1: site name, 2: subject */
		sprintf( __( '[%1$s] Contact: %2$s', 'jabooda' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $subject ),
		$body,
		array( 'Reply-To: ' . ( $name ? $name . ' ' : '' ) . '<' . $email . '>' )
	);
	$go( 'ok' );
}
add_action( 'admin_post_nopriv_jb_contact', 'jb_handle_contact' );
add_action( 'admin_post_jb_contact', 'jb_handle_contact' );

/**
 * Form markup.
 *
 * @param array $d Form section data.
 */
function jb_contact_form( $d ) {
	if ( '' !== trim( (string) $d['shortcode'] ) ) {
		echo do_shortcode( $d['shortcode'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	$status   = isset( $_GET['jb_msg'] ) ? sanitize_key( $_GET['jb_msg'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$messages = array(
		'ok'      => __( 'Thank you! Your message has been sent. We will get back to you soon.', 'jabooda' ),
		'invalid' => __( 'Please fill in your first name, last name and email.', 'jabooda' ),
		'error'   => __( 'Something went wrong. Please try again.', 'jabooda' ),
	);
	$req = '<span class="jb-form__req">(*)</span>';
	?>
	<form class="jb-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" id="jb-contact-form">
		<input type="hidden" name="action" value="jb_contact">
		<input type="hidden" name="jb_page" value="<?php echo (int) get_queried_object_id(); ?>">
		<?php wp_nonce_field( 'jb_contact', 'jb_contact_nonce' ); ?>
		<?php if ( isset( $messages[ $status ] ) ) : ?>
			<p class="jb-form__msg jb-form__msg--<?php echo esc_attr( $status ); ?>" role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
		<?php endif; ?>
		<div class="jb-form__row">
			<label class="jb-form__field"><span class="jb-form__label"><?php esc_html_e( 'First name', 'jabooda' ); ?> <?php echo $req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><input type="text" name="jb_first" required autocomplete="given-name" placeholder="<?php esc_attr_e( 'Enter your first name *', 'jabooda' ); ?>"></label>
			<label class="jb-form__field"><span class="jb-form__label"><?php esc_html_e( 'Last name', 'jabooda' ); ?> <?php echo $req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><input type="text" name="jb_last" required autocomplete="family-name" placeholder="<?php esc_attr_e( 'Enter your last name *', 'jabooda' ); ?>"></label>
		</div>
		<label class="jb-form__field"><span class="jb-form__label"><?php esc_html_e( 'Email', 'jabooda' ); ?> <?php echo $req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><input type="email" name="jb_email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Enter your mail', 'jabooda' ); ?>"></label>
		<label class="jb-form__field"><span class="jb-form__label"><?php esc_html_e( 'Subject', 'jabooda' ); ?> <?php echo $req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><input type="text" name="jb_subject" placeholder="<?php esc_attr_e( 'Enter your subject', 'jabooda' ); ?>"></label>
		<label class="jb-form__field"><span class="jb-form__label"><?php esc_html_e( 'Message', 'jabooda' ); ?></span><textarea name="jb_message" rows="3" placeholder="<?php esc_attr_e( 'Enter your comments', 'jabooda' ); ?>"></textarea></label>
		<input class="jb-hp" type="text" name="jb_website" tabindex="-1" autocomplete="off" aria-hidden="true">
		<button class="jb-btn jb-btn--submit" type="submit"><?php echo esc_html( $d['button'] ? $d['button'] : __( 'SUBMIT', 'jabooda' ) ); ?></button>
	</form>
	<?php
}
