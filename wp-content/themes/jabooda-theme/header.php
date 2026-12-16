<?php
/**
 * Site header.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;
$jb_logo = jb_img(
	jb_setting( 'header', 'logo' ),
	'medium',
	array(
		'class'   => 'jb-logo__img',
		'alt'     => get_bloginfo( 'name' ),
		'loading' => 'eager',
		'width'   => 230,
		'height'  => 36,
	)
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="visually-hidden-focusable jb-skip" href="#jb-main"><?php esc_html_e( 'Skip to content', 'jabooda' ); ?></a>

<header class="jb-header" id="jb-header">
	<div class="jb-container jb-header__inner">
		<a class="jb-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo $jb_logo ? $jb_logo : esc_html( get_bloginfo( 'name' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>

		<nav class="jb-nav d-none d-xl-block" aria-label="<?php esc_attr_e( 'Main menu', 'jabooda' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'jb-nav__list',
					'depth'          => 2,
					'fallback_cb'    => 'jb_menu_fallback',
				)
			);
			?>
		</nav>

		<button class="jb-burger d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#jb-offcanvas" aria-controls="jb-offcanvas" aria-label="<?php esc_attr_e( 'Open menu', 'jabooda' ); ?>">
			<?php echo jb_icon( 'menu', 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>
	</div>
</header>

<div class="offcanvas offcanvas-end jb-offcanvas d-xl-none" tabindex="-1" id="jb-offcanvas" aria-label="<?php esc_attr_e( 'Menu', 'jabooda' ); ?>">
	<div class="offcanvas-header">
		<a class="jb-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $jb_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<button type="button" class="jb-burger" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close menu', 'jabooda' ); ?>"><?php echo jb_icon( 'close', 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="offcanvas-body">
		<nav aria-label="<?php esc_attr_e( 'Mobile menu', 'jabooda' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'jb-nav__list jb-nav__list--mobile',
					'depth'          => 2,
					'fallback_cb'    => 'jb_menu_fallback',
				)
			);
			?>
		</nav>
	</div>
</div>

<main id="jb-main" class="jb-main">
