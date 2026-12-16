<?php
/**
 * Theme setup.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'jabooda', JB_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

		register_nav_menus(
			array(
				'primary' => __( 'Primary menu (header)', 'jabooda' ),
			)
		);

		add_image_size( 'jb-card', 800, 560, true );
		add_image_size( 'jb-wide', 1200, 690, true );
		add_image_size( 'jb-hero', 1920, 1080, false );
	}
);

/**
 * Body classes used by the stylesheet.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page_template( 'page-templates/template-home.php' ) ) {
			$classes[] = 'jb-is-home';
		}
		return $classes;
	}
);

/**
 * After activating the theme, point the admin to the settings / demo import screen.
 */
add_action(
	'after_switch_theme',
	function () {
		set_transient( 'jb_activation_notice', 1, HOUR_IN_SECONDS );
	}
);

add_action(
	'admin_notices',
	function () {
		if ( ! get_transient( 'jb_activation_notice' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		delete_transient( 'jb_activation_notice' );
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Jabooda Theme is active.', 'jabooda' ),
			esc_url( admin_url( 'themes.php?page=jabooda-settings&tab=import' ) ),
			esc_html__( 'Set up the homepage and sample projects →', 'jabooda' )
		);
	}
);

/**
 * Use the visitor's native emoji instead of WordPress' emoji images/script
 * (one request less; the design uses emoji in some texts).
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}
);
