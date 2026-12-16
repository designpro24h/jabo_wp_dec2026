<?php
/**
 * 404.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="jb-container jb-page jb-404">
	<h1 class="jb-h2"><?php esc_html_e( 'Page not found', 'jabooda' ); ?></h1>
	<p><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'jabooda' ); ?></p>
	<a class="jb-btn jb-btn--cyan" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Back to home', 'jabooda' ); ?></span><?php echo jb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
</div>
<?php
get_footer();
