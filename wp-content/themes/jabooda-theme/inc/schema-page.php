<?php
/**
 * Default page template (page.php): "Page options" box with banner, layout and
 * call-to-action settings. Shown for pages that do not use a theme template
 * (isHomePage, isAboutPage, ...). The page body is written in the normal editor.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_page_options_schema() {
	return array(
		'hero'   => array(
			'title'  => __( 'Banner', 'jabooda' ),
			'desc'   => __( 'The banner at the top of the page. "Automatic" shows a photo banner when the page has a Featured image (or a banner image below), otherwise the dark patterned banner used on blog posts.', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'style',
					'type'    => 'select',
					'label'   => __( 'Banner style', 'jabooda' ),
					'default' => 'auto',
					'options' => array(
						'auto'  => __( 'Automatic', 'jabooda' ),
						'image' => __( 'Photo banner', 'jabooda' ),
						'dark'  => __( 'Dark patterned banner', 'jabooda' ),
						'none'  => __( 'No banner (title above the content)', 'jabooda' ),
					),
				),
				array(
					'id'    => 'image',
					'type'  => 'image',
					'label' => __( 'Banner image (1440×520 or larger)', 'jabooda' ),
					'desc'  => __( 'Leave empty to use the page’s Featured image.', 'jabooda' ),
				),
				array(
					'id'          => 'eyebrow',
					'type'        => 'text',
					'label'       => __( 'Small text above the title (optional)', 'jabooda' ),
					'placeholder' => __( 'e.g. Legal, Updated March 2025', 'jabooda' ),
				),
				array(
					'id'          => 'title',
					'type'        => 'textarea',
					'rows'        => 2,
					'label'       => __( 'Title', 'jabooda' ),
					'placeholder' => __( 'Leave empty to use the page title', 'jabooda' ),
				),
				array(
					'id'    => 'text',
					'type'  => 'richtext',
					'label' => __( 'Subtitle (optional)', 'jabooda' ),
				),
			),
		),
		'layout' => array(
			'title'  => __( 'Layout', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'width',
					'type'    => 'select',
					'label'   => __( 'Content width', 'jabooda' ),
					'default' => 'narrow',
					'options' => array(
						'narrow' => __( 'Reading width (750px, like blog posts)', 'jabooda' ),
						'wide'   => __( 'Full container (1200px, for columns, galleries…)', 'jabooda' ),
					),
				),
			),
		),
		'cta'    => array(
			'title'  => __( 'Call-to-action', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => 'Looking for a Home? Leasing a Commercial Space or have questions?',
					'text'   => 'Send us a message or give us a call - we’d love to hear from you!',
					'button' => 'CONTACT US',
					'link'   => '/contact-us/',
				)
			),
		),
	);
}

/**
 * Saved options of a default page, merged with the defaults.
 *
 * @param int $post_id Page ID.
 * @return array
 */
function jb_page_options( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_queried_object_id();
	return jb_fields_merge( jb_page_options_schema(), get_post_meta( $post_id, '_jb_page', true ) );
}

/**
 * Meta box (classic and block editor).
 */
add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		if ( (int) get_option( 'page_for_posts' ) === (int) $post->ID ) {
			return;
		}
		add_meta_box( 'jb-page-options', __( 'Page options (default template)', 'jabooda' ), 'jb_render_page_options_box', 'page', 'normal', 'high' );
		add_filter(
			'postbox_classes_page_jb-page-options',
			function ( $classes ) use ( $post ) {
				$classes[] = 'jb-page-opts-box';
				if ( isset( jb_page_templates()[ get_page_template_slug( $post ) ] ) ) {
					$classes[] = 'jb-hidden-box';
				}
				return $classes;
			}
		);
	}
);

/**
 * Box markup. Has its own nonce: the block editor does not print edit_form_after_title.
 *
 * @param WP_Post $post Page.
 */
function jb_render_page_options_box( $post ) {
	wp_nonce_field( 'jb_page_opts_save', 'jb_page_opts_nonce' );
	echo '<div class="jb-page-opts-inner">';
	jb_fields_render_tabs( jb_page_options_schema(), jb_page_options( $post->ID ), 'jb_page' );
	echo '</div>';
}

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['jb_page_opts_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jb_page_opts_nonce'] ) ), 'jb_page_opts_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( empty( $_POST['jb_page'] ) || ! is_array( $_POST['jb_page'] ) ) {
			return;
		}
		$clean = jb_fields_sanitize( jb_page_options_schema(), wp_unslash( $_POST['jb_page'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field.
		update_post_meta( $post_id, '_jb_page', $clean );
	}
);

/**
 * Banner style actually used for a page ("auto" resolved).
 *
 * @param array $hero    Banner options.
 * @param int   $post_id Page ID.
 * @return array [ style, image value ]
 */
function jb_page_banner( $hero, $post_id ) {
	$image = '' !== (string) $hero['image'] ? $hero['image'] : (string) get_post_thumbnail_id( $post_id );
	$image = '0' === $image ? '' : $image;
	$style = $hero['style'];
	if ( 'auto' === $style || ( 'image' === $style && '' === $image ) ) {
		$style = '' !== $image ? 'image' : 'dark';
	}
	return array( $style, $image );
}
