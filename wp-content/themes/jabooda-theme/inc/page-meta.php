<?php
/**
 * Dashboard fields for the page templates (isHomePage, isAboutPage, ...).
 * Each template has its own schema and is stored in one post meta array.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

define( 'JB_HOME_TEMPLATE', 'page-templates/template-home.php' );

/**
 * Registered page templates with editable content.
 *
 * @return array template file => [ name, label, schema callback, meta key ]
 */
function jb_page_templates() {
	return array(
		JB_HOME_TEMPLATE                         => array( 'isHomePage', __( 'Homepage content', 'jabooda' ), 'jb_home_schema', '_jb_home' ),
		'page-templates/template-about.php'     => array( 'isAboutPage', __( 'About us content', 'jabooda' ), 'jb_about_schema', '_jb_about' ),
		'page-templates/template-portfolio.php' => array( 'isPortfolioPage', __( 'Portfolio content', 'jabooda' ), 'jb_portfolio_schema', '_jb_portfolio' ),
		'page-templates/template-give-back.php' => array( 'isGiveBackPage', __( 'Give back content', 'jabooda' ), 'jb_giveback_schema', '_jb_giveback' ),
		'page-templates/template-press.php'     => array( 'isPressPage', __( 'Press content', 'jabooda' ), 'jb_press_schema', '_jb_press' ),
		'page-templates/template-blog.php'      => array( 'isBlogPage', __( 'Blogs page content', 'jabooda' ), 'jb_blog_schema', '_jb_blog' ),
		'page-templates/template-contact.php'   => array( 'isContactPage', __( 'Contact content', 'jabooda' ), 'jb_contact_schema', '_jb_contact' ),
	);
}

/**
 * Page data for a template, merged with the design defaults.
 *
 * @param string $template Template file.
 * @param int    $post_id  Page ID.
 * @return array
 */
function jb_template_data( $template, $post_id = 0 ) {
	$tpls = jb_page_templates();
	if ( ! isset( $tpls[ $template ] ) ) {
		return array();
	}
	$post_id = $post_id ? $post_id : get_queried_object_id();
	return jb_fields_merge( call_user_func( $tpls[ $template ][2] ), get_post_meta( $post_id, $tpls[ $template ][3], true ) );
}

/**
 * One meta box per template; only the box of the selected template is shown.
 */
add_action(
	'add_meta_boxes_page',
	function () {
		foreach ( jb_page_templates() as $file => $tpl ) {
			add_meta_box(
				'jb-tpl-' . sanitize_key( $tpl[0] ),
				sprintf( '%s (%s)', $tpl[1], $tpl[0] ),
				'jb_render_template_box',
				'page',
				'normal',
				'high',
				array( 'template' => $file )
			);
			add_filter(
				'postbox_classes_page_jb-tpl-' . sanitize_key( $tpl[0] ),
				function ( $classes ) use ( $file ) {
					global $post;
					$classes[] = 'jb-tpl-box';
					if ( ! $post || get_page_template_slug( $post ) !== $file ) {
						$classes[] = 'jb-hidden-box';
					}
					return $classes;
				}
			);
		}
	}
);

/**
 * Meta box markup.
 *
 * @param WP_Post $post Page.
 * @param array   $box  Box args.
 */
function jb_render_template_box( $post, $box ) {
	$file = $box['args']['template'];
	$tpls = jb_page_templates();
	$tpl  = $tpls[ $file ];
	$key  = sanitize_key( $tpl[0] );
	echo '<div class="jb-tpl-inner" data-template="' . esc_attr( $file ) . '">';
	echo '<p class="jbf-intro">' . esc_html__( 'Edit each section of this page here, then click Update. Images marked "Theme image" use the pictures from the design until you choose your own.', 'jabooda' ) . '</p>';
	jb_fields_render_tabs( call_user_func( $tpl[2] ), jb_template_data( $file, $post->ID ), 'jb_tpl[' . $key . ']' );
	echo '</div>';
}

add_action(
	'edit_form_after_title',
	function ( $post ) {
		if ( 'page' === $post->post_type ) {
			wp_nonce_field( 'jb_tpl_save', 'jb_tpl_nonce' );
		}
	}
);

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['jb_tpl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jb_tpl_nonce'] ) ), 'jb_tpl_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( empty( $_POST['jb_tpl'] ) || ! is_array( $_POST['jb_tpl'] ) ) {
			return;
		}
		$template = isset( $_POST['page_template'] ) ? sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) : get_page_template_slug( $post_id );
		$tpls     = jb_page_templates();
		if ( ! isset( $tpls[ $template ] ) ) {
			return;
		}
		$key = sanitize_key( $tpls[ $template ][0] );
		if ( ! isset( $_POST['jb_tpl'][ $key ] ) || ! is_array( $_POST['jb_tpl'][ $key ] ) ) {
			return;
		}
		$clean = jb_fields_sanitize( call_user_func( $tpls[ $template ][2] ), wp_unslash( $_POST['jb_tpl'][ $key ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field.
		update_post_meta( $post_id, $tpls[ $template ][3], $clean );
	}
);

/**
 * Pages built from fields use the classic edit screen (big field panel, no empty block canvas).
 */
add_filter(
	'use_block_editor_for_post',
	function ( $use, $post ) {
		if ( $post && 'page' === $post->post_type && isset( jb_page_templates()[ get_page_template_slug( $post ) ] ) ) {
			return false;
		}
		return $use;
	},
	10,
	2
);

/**
 * Template names shown in the "Template" dropdown come from the files; nothing else to register.
 * Body class helper for the stylesheet.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page() ) {
			$tpl  = get_page_template_slug( get_queried_object_id() );
			$tpls = jb_page_templates();
			if ( isset( $tpls[ $tpl ] ) ) {
				$classes[] = 'jb-tpl-' . sanitize_key( $tpls[ $tpl ][0] );
			}
		}
		return $classes;
	}
);
