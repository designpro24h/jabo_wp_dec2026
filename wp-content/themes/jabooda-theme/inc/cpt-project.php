<?php
/**
 * "Projects" post type + "Project status" taxonomy
 * (Current Developments, Upcoming Projects, Available Listings, Leasing...).
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_post_type(
			'jb_project',
			array(
				'labels'        => array(
					'name'               => __( 'Projects', 'jabooda' ),
					'singular_name'      => __( 'Project', 'jabooda' ),
					'add_new'            => __( 'Add project', 'jabooda' ),
					'add_new_item'       => __( 'Add new project', 'jabooda' ),
					'edit_item'          => __( 'Edit project', 'jabooda' ),
					'new_item'           => __( 'New project', 'jabooda' ),
					'view_item'          => __( 'View project', 'jabooda' ),
					'search_items'       => __( 'Search projects', 'jabooda' ),
					'not_found'          => __( 'No projects found', 'jabooda' ),
					'all_items'          => __( 'All projects', 'jabooda' ),
					'featured_image'     => __( 'Project image', 'jabooda' ),
					'set_featured_image' => __( 'Set project image', 'jabooda' ),
				),
				'public'        => true,
				'has_archive'   => false,
				'menu_icon'     => 'dashicons-building',
				'menu_position' => 21,
				'rewrite'       => array( 'slug' => 'projects' ),
				'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
				'show_in_rest'  => true,
			)
		);

		register_taxonomy(
			'jb_project_status',
			'jb_project',
			array(
				'labels'            => array(
					'name'          => __( 'Project tabs', 'jabooda' ),
					'singular_name' => __( 'Project tab', 'jabooda' ),
					'add_new_item'  => __( 'Add new tab', 'jabooda' ),
					'edit_item'     => __( 'Edit tab', 'jabooda' ),
					'all_items'     => __( 'All tabs', 'jabooda' ),
				),
				'description'       => __( 'Groups shown as tabs in "Explore Jabooda’s Projects".', 'jabooda' ),
				'hierarchical'      => true,
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'project-status' ),
			)
		);

		register_term_meta(
			'jb_project_status',
			'jb_order',
			array(
				'type'              => 'integer',
				'single'            => true,
				'sanitize_callback' => 'absint',
				'show_in_rest'      => true,
			)
		);
	}
);

/**
 * Tab order field on the taxonomy screens.
 */
add_action(
	'jb_project_status_add_form_fields',
	function () {
		echo '<div class="form-field"><label for="jb_order">' . esc_html__( 'Tab order', 'jabooda' ) . '</label><input type="number" min="0" name="jb_order" id="jb_order" value="0"><p>' . esc_html__( 'Lower numbers are shown first.', 'jabooda' ) . '</p></div>';
		echo '<div class="form-field"><label><input type="checkbox" name="jb_hide_home" value="1"> ' . esc_html__( 'Hide this tab on the homepage', 'jabooda' ) . '</label></div>';
	}
);
add_action(
	'jb_project_status_edit_form_fields',
	function ( $term ) {
		$v = (int) get_term_meta( $term->term_id, 'jb_order', true );
		echo '<tr class="form-field"><th scope="row"><label for="jb_order">' . esc_html__( 'Tab order', 'jabooda' ) . '</label></th><td><input type="number" min="0" name="jb_order" id="jb_order" value="' . esc_attr( $v ) . '"><p class="description">' . esc_html__( 'Lower numbers are shown first.', 'jabooda' ) . '</p></td></tr>';
		echo '<tr class="form-field"><th scope="row">' . esc_html__( 'Homepage', 'jabooda' ) . '</th><td><label><input type="checkbox" name="jb_hide_home" value="1" ' . checked( '1', (string) get_term_meta( $term->term_id, 'jb_hide_home', true ), false ) . '> ' . esc_html__( 'Hide this tab on the homepage (e.g. Past Projects, shown on the Portfolio page only)', 'jabooda' ) . '</label></td></tr>';
	}
);
$jb_save_term_order = function ( $term_id ) {
	// Nonce is verified by core for term add/edit screens.
	if ( isset( $_POST['jb_order'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_term_meta( $term_id, 'jb_order', absint( $_POST['jb_order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_term_meta( $term_id, 'jb_hide_home', empty( $_POST['jb_hide_home'] ) ? '0' : '1' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
};
add_action( 'created_jb_project_status', $jb_save_term_order );
add_action( 'edited_jb_project_status', $jb_save_term_order );

/**
 * Project tabs (terms) ordered by "Tab order", then name.
 *
 * @return WP_Term[]
 */
function jb_project_tabs() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'jb_project_status',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'jb_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'jb_order', true );
			return $oa === $ob ? strcmp( $a->name, $b->name ) : $oa - $ob;
		}
	);
	return $terms;
}

/**
 * Optional "Link to" for a project card (e.g. the project's article).
 * When set, project cards point there instead of the project's own page.
 */
add_filter(
	'post_type_link',
	function ( $url, $post ) {
		if ( 'jb_project' === $post->post_type ) {
			$link = (string) get_post_meta( $post->ID, '_jb_link', true );
			if ( '' !== $link ) {
				return 0 === strpos( $link, '/' ) ? home_url( $link ) : $link;
			}
		}
		return $url;
	},
	10,
	2
);
add_action(
	'add_meta_boxes_jb_project',
	function () {
		add_meta_box(
			'jb_project_link',
			__( 'Card link', 'jabooda' ),
			function ( $post ) {
				wp_nonce_field( 'jb_project_link', 'jb_project_link_nonce' );
				echo '<p><input type="text" class="widefat" name="jb_link" value="' . esc_attr( get_post_meta( $post->ID, '_jb_link', true ) ) . '" placeholder="/my-article/"></p>';
				echo '<p class="description">' . esc_html__( 'Full URL or a path. Leave empty to link to this project\'s own page.', 'jabooda' ) . '</p>';
			},
			'jb_project',
			'side'
		);
	}
);
add_action(
	'save_post_jb_project',
	function ( $post_id ) {
		if ( ! isset( $_POST['jb_project_link_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jb_project_link_nonce'] ) ), 'jb_project_link' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$link = isset( $_POST['jb_link'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['jb_link'] ) ) ) : '';
		if ( '' === $link ) {
			delete_post_meta( $post_id, '_jb_link' );
		} else {
			update_post_meta( $post_id, '_jb_link', 0 === strpos( $link, '/' ) ? $link : esc_url_raw( $link ) );
		}
	}
);

/**
 * Thumbnail column in the projects list.
 */
add_filter(
	'manage_jb_project_posts_columns',
	function ( $cols ) {
		return array_slice( $cols, 0, 1, true ) + array( 'jb_thumb' => __( 'Image', 'jabooda' ) ) + array_slice( $cols, 1, null, true );
	}
);
add_action(
	'manage_jb_project_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'jb_thumb' === $col ) {
			echo get_the_post_thumbnail( $post_id, array( 80, 56 ), array( 'style' => 'width:80px;height:56px;object-fit:cover' ) );
		}
	},
	10,
	2
);
