<?php
/**
 * Built-in newsletter sign-up (footer). Subscribers are stored as a private
 * post type and listed under "Subscribers" in the dashboard.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'jb_subscriber',
			array(
				'labels'          => array(
					'name'          => __( 'Subscribers', 'jabooda' ),
					'singular_name' => __( 'Subscriber', 'jabooda' ),
					'all_items'     => __( 'Subscribers', 'jabooda' ),
					'search_items'  => __( 'Search subscribers', 'jabooda' ),
					'not_found'     => __( 'No subscribers yet', 'jabooda' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

add_filter(
	'manage_jb_subscriber_posts_columns',
	function ( $cols ) {
		$cols['title'] = __( 'Email', 'jabooda' );
		$cols['date']  = __( 'Subscribed', 'jabooda' );
		return $cols;
	}
);

/**
 * Handle the form post.
 */
function jb_handle_subscribe() {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = remove_query_arg( 'jb_sub', $back );

	if ( ! isset( $_POST['jb_sub_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jb_sub_nonce'] ) ), 'jb_subscribe' ) ) {
		wp_safe_redirect( add_query_arg( 'jb_sub', 'error', $back ) . '#jb-newsletter' );
		exit;
	}
	// Honeypot: bots fill every field.
	if ( ! empty( $_POST['jb_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'jb_sub', 'ok', $back ) . '#jb-newsletter' );
		exit;
	}
	$email = isset( $_POST['jb_email'] ) ? sanitize_email( wp_unslash( $_POST['jb_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'jb_sub', 'invalid', $back ) . '#jb-newsletter' );
		exit;
	}

	$exists = get_posts(
		array(
			'post_type'      => 'jb_subscriber',
			'post_status'    => 'any',
			'title'          => $email,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! $exists ) {
		wp_insert_post(
			array(
				'post_type'   => 'jb_subscriber',
				'post_status' => 'private',
				'post_title'  => $email,
			)
		);
		if ( '1' === jb_setting( 'newsletter', 'notify' ) ) {
			wp_mail(
				get_option( 'admin_email' ),
				/* translators: %s: site name */
				sprintf( __( '[%s] New newsletter subscriber', 'jabooda' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
				/* translators: %s: email */
				sprintf( __( 'New subscriber: %s', 'jabooda' ), $email )
			);
		}
	}
	wp_safe_redirect( add_query_arg( 'jb_sub', 'ok', $back ) . '#jb-newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_jb_subscribe', 'jb_handle_subscribe' );
add_action( 'admin_post_jb_subscribe', 'jb_handle_subscribe' );

/**
 * Footer form markup.
 */
function jb_newsletter_form() {
	$shortcode = trim( (string) jb_setting( 'newsletter', 'shortcode' ) );
	if ( '' !== $shortcode ) {
		echo do_shortcode( $shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}
	$status   = isset( $_GET['jb_sub'] ) ? sanitize_key( $_GET['jb_sub'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$messages = array(
		'ok'      => __( 'Thank you! You are subscribed.', 'jabooda' ),
		'invalid' => __( 'Please enter a valid email address.', 'jabooda' ),
		'error'   => __( 'Something went wrong. Please try again.', 'jabooda' ),
	);
	?>
	<form class="jb-newsletter__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="jb_subscribe">
		<?php wp_nonce_field( 'jb_subscribe', 'jb_sub_nonce' ); ?>
		<label class="visually-hidden" for="jb-newsletter-email"><?php esc_html_e( 'Email address', 'jabooda' ); ?></label>
		<input class="jb-newsletter__input" id="jb-newsletter-email" type="email" name="jb_email" required placeholder="<?php echo esc_attr( jb_setting( 'newsletter', 'placeholder' ) ); ?>" autocomplete="email">
		<input class="jb-hp" type="text" name="jb_website" tabindex="-1" autocomplete="off" aria-hidden="true">
		<button class="jb-newsletter__btn" type="submit"><?php echo esc_html( jb_setting( 'newsletter', 'button' ) ); ?></button>
	</form>
	<?php if ( isset( $messages[ $status ] ) ) : ?>
		<p class="jb-newsletter__msg jb-newsletter__msg--<?php echo esc_attr( $status ); ?>" role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
	<?php endif; ?>
	<?php
}
