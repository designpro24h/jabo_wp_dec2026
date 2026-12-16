<?php
/**
 * Front-end and admin assets.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for an asset: file mtime in development, theme version otherwise.
 *
 * @param string $rel Relative path inside the theme.
 * @return string
 */
function jb_asset_ver( $rel ) {
	$file = JB_DIR . '/' . $rel;
	return file_exists( $file ) ? JB_VERSION . '.' . filemtime( $file ) : JB_VERSION;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'bootstrap', JB_URI . '/assets/vendor/bootstrap/bootstrap.min.css', array(), '5.3.3' );
		wp_enqueue_style( 'jabooda', JB_URI . '/assets/css/theme.css', array( 'bootstrap' ), jb_asset_ver( 'assets/css/theme.css' ) );
		wp_enqueue_style( 'jabooda-pages', JB_URI . '/assets/css/pages.css', array( 'jabooda' ), jb_asset_ver( 'assets/css/pages.css' ) );

		wp_enqueue_script( 'bootstrap', JB_URI . '/assets/vendor/bootstrap/bootstrap.bundle.min.js', array(), '5.3.3', array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_enqueue_script( 'jabooda', JB_URI . '/assets/js/theme.js', array( 'bootstrap' ), jb_asset_ver( 'assets/js/theme.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

/**
 * Preload the two most used font files.
 */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'inter-latin-400-normal', 'inter-latin-600-normal' ) as $f ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( JB_URI . '/assets/fonts/' . $f . '.woff2' ) );
		}
	},
	1
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		$is_page_edit = $screen && 'page' === $screen->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true );
		$is_settings  = 'appearance_page_jabooda-settings' === $hook;
		if ( ! $is_page_edit && ! $is_settings ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'jabooda-admin', JB_URI . '/assets/css/admin.css', array(), jb_asset_ver( 'assets/css/admin.css' ) );
		wp_enqueue_script( 'jabooda-admin', JB_URI . '/assets/js/admin-fields.js', array( 'jquery', 'jquery-ui-sortable' ), jb_asset_ver( 'assets/js/admin-fields.js' ), true );
		wp_localize_script(
			'jabooda-admin',
			'jbAdmin',
			array(
				'chooseImage'  => __( 'Choose image', 'jabooda' ),
				'useImage'     => __( 'Use this image', 'jabooda' ),
				'confirmRemove' => __( 'Remove this item?', 'jabooda' ),
			)
		);
	}
);
