<?php
/**
 * Navigation helpers.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add Bootstrap classes to menu items and links of the primary menu.
 */
add_filter(
	'nav_menu_css_class',
	function ( $classes, $item, $args ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
			$classes[] = 'jb-nav__item';
		}
		return $classes;
	},
	10,
	3
);

add_filter(
	'nav_menu_link_attributes',
	function ( $atts, $item, $args ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
			$atts['class'] = 'jb-nav__link';
			$jb_blog = 'page' === $item->object && (int) $item->object_id === jb_blog_page_id() && jb_is_blog_context();
			if ( $item->current || $item->current_item_ancestor || $jb_blog ) {
				$atts['class']       .= ' is-active';
				$atts['aria-current'] = 'page';
			}
		}
		return $atts;
	},
	10,
	3
);

/**
 * ID of the page that lists the blog (template isBlogPage, else the "Posts page").
 *
 * @return int
 */
function jb_blog_page_id() {
	static $id = null;
	if ( null === $id ) {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => 'page-templates/template-blog.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		$id = $pages ? (int) $pages[0] : (int) get_option( 'page_for_posts' );
	}
	return $id;
}

/**
 * True on a single post, a post category/tag/date archive or the posts index.
 *
 * @return bool
 */
function jb_is_blog_context() {
	return is_singular( 'post' ) || is_category() || is_tag() || is_date() || is_author() || ( is_home() && ! is_front_page() );
}

/**
 * Default menu shown until a menu is assigned to the "Primary menu" location.
 * Links point to pages with these slugs when they exist.
 */
function jb_default_menu_items() {
	return array(
		'home'       => __( 'Home', 'jabooda' ),
		'about-us'   => __( 'About us', 'jabooda' ),
		'portfolio'  => __( 'Portfolio', 'jabooda' ),
		'give-back'  => __( 'Give back for change', 'jabooda' ),
		'press'      => __( 'Press', 'jabooda' ),
		'blogs'      => __( 'Blogs', 'jabooda' ),
		'contact-us' => __( 'Contact us', 'jabooda' ),
	);
}

/**
 * Fallback renderer for wp_nav_menu().
 *
 * @param array $args Menu args.
 */
function jb_menu_fallback( $args ) {
	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( jb_default_menu_items() as $slug => $label ) {
		if ( 'home' === $slug ) {
			$url    = home_url( '/' );
			$active = is_front_page();
		} else {
			$page   = get_page_by_path( $slug );
			$url    = $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
			$active = $page && ( is_page( $page->ID ) || ( $page->ID === jb_blog_page_id() && jb_is_blog_context() ) );
		}
		printf(
			'<li class="menu-item jb-nav__item"><a class="jb-nav__link%s" href="%s"%s>%s</a></li>',
			$active ? ' is-active' : '',
			esc_url( $url ),
			$active ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '</ul>';
}
