<?php
/**
 * Site-wide theme settings: Appearance → Jabooda Settings.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings schema (header, footer, newsletter, social).
 *
 * @return array
 */
function jb_settings_schema() {
	return array(
		'header'     => array(
			'title'  => __( 'Header', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'logo',
					'type'    => 'image',
					'label'   => __( 'Header logo', 'jabooda' ),
					'default' => 'asset:logo.png',
					'desc'    => __( 'Shown at 230×36 px. Upload a transparent PNG or SVG at 2× size for sharp screens.', 'jabooda' ),
				),
			),
		),
		'footer'     => array(
			'title'  => __( 'Footer', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'mark',
					'type'    => 'image',
					'label'   => __( 'Footer logo mark (square icon)', 'jabooda' ),
					'default' => 'asset:logo-mark.png',
				),
				array(
					'id'      => 'logo',
					'type'    => 'image',
					'label'   => __( 'Footer logo (wordmark)', 'jabooda' ),
					'default' => 'asset:logo.png',
				),
				array(
					'id'      => 'address',
					'type'    => 'text',
					'label'   => __( 'Address', 'jabooda' ),
					'default' => '2101 South Grand Street, Seattle, WA 98144',
				),
				array(
					'id'      => 'phone',
					'type'    => 'text',
					'label'   => __( 'Phone', 'jabooda' ),
					'default' => '(206) 288-9527',
				),
				array(
					'id'      => 'email',
					'type'    => 'email',
					'label'   => __( 'Email', 'jabooda' ),
					'default' => 'info@jabooda.com',
				),
				array(
					'id'      => 'website_label',
					'type'    => 'text',
					'label'   => __( 'Website label', 'jabooda' ),
					'default' => 'www.jabooda.com',
				),
				array(
					'id'      => 'website_url',
					'type'    => 'url',
					'label'   => __( 'Website URL', 'jabooda' ),
					'default' => 'https://www.jabooda.com',
				),
				array(
					'id'      => 'copyright',
					'type'    => 'richtext',
					'label'   => __( 'Copyright text', 'jabooda' ),
					'default' => '© {year} <span class="jb-accent">Jabooda</span>. All rights reserved.',
					'desc'    => __( '{year} is replaced with the current year. Wrap a word in &lt;span class="jb-accent"&gt; to color it.', 'jabooda' ),
				),
			),
		),
		'newsletter' => array(
			'title'  => __( 'Newsletter', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Title', 'jabooda' ),
					'default' => 'Newsletter',
				),
				array(
					'id'      => 'text',
					'type'    => 'text',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'Be the first person to get the new information from Jabooda',
				),
				array(
					'id'      => 'placeholder',
					'type'    => 'text',
					'label'   => __( 'Email placeholder', 'jabooda' ),
					'default' => 'Your email address',
				),
				array(
					'id'      => 'button',
					'type'    => 'text',
					'label'   => __( 'Button label', 'jabooda' ),
					'default' => 'SUBSCRIBE',
				),
				array(
					'id'      => 'notify',
					'type'    => 'checkbox',
					'label'   => __( 'Email the site admin when someone subscribes', 'jabooda' ),
					'default' => '1',
				),
				array(
					'id'    => 'shortcode',
					'type'  => 'text',
					'label' => __( 'Form shortcode (optional)', 'jabooda' ),
					'desc'  => __( 'Leave empty to use the built-in form (subscribers are listed under Subscribers). Or paste a shortcode, e.g. a Contact Form 7 form.', 'jabooda' ),
				),
			),
		),
		'social'     => array(
			'title'  => __( 'Social links', 'jabooda' ),
			'fields' => array(
				array(
					'id'      => 'facebook',
					'type'    => 'url',
					'label'   => 'Facebook',
					'default' => '#',
				),
				array(
					'id'      => 'instagram',
					'type'    => 'url',
					'label'   => 'Instagram',
					'default' => '#',
				),
				array(
					'id'      => 'linkedin',
					'type'    => 'url',
					'label'   => 'LinkedIn',
					'default' => '#',
				),
			),
		),
	);
}

/**
 * Get all settings merged with defaults (cached per request).
 *
 * @return array
 */
function jb_settings() {
	static $cache = null;
	if ( null === $cache ) {
		$cache = jb_fields_merge( jb_settings_schema(), get_option( 'jb_settings', array() ) );
	}
	return $cache;
}

/**
 * Get one setting.
 *
 * @param string $section Section id.
 * @param string $key     Field id.
 * @return mixed
 */
function jb_setting( $section, $key ) {
	$s = jb_settings();
	return isset( $s[ $section ][ $key ] ) ? $s[ $section ][ $key ] : '';
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'jb_settings_group',
			'jb_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $input ) {
					return jb_fields_sanitize( jb_settings_schema(), $input );
				},
				'default'           => array(),
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'Jabooda Settings', 'jabooda' ),
			__( 'Jabooda Settings', 'jabooda' ),
			'manage_options',
			'jabooda-settings',
			'jb_render_settings_page'
		);
	}
);

/**
 * Settings page.
 */
function jb_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'settings'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap jb-settings-wrap">
		<h1><?php esc_html_e( 'Jabooda Settings', 'jabooda' ); ?></h1>
		<nav class="nav-tab-wrapper">
			<a class="nav-tab <?php echo 'settings' === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'themes.php?page=jabooda-settings' ) ); ?>"><?php esc_html_e( 'Header & Footer', 'jabooda' ); ?></a>
			<a class="nav-tab <?php echo 'import' === $tab ? 'nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'themes.php?page=jabooda-settings&tab=import' ) ); ?>"><?php esc_html_e( 'Setup & demo content', 'jabooda' ); ?></a>
		</nav>
		<?php
		if ( 'import' === $tab ) {
			jb_render_import_tab();
		} else {
			settings_errors();
			?>
			<form method="post" action="options.php" class="jb-settings-form">
				<?php
				settings_fields( 'jb_settings_group' );
				jb_fields_render_tabs( jb_settings_schema(), jb_settings(), 'jb_settings' );
				submit_button();
				?>
			</form>
			<?php
		}
		?>
	</div>
	<?php
}
