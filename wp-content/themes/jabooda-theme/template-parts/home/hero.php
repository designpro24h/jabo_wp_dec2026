<?php
/**
 * Home: hero banner.
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

$jb = $args;
if ( ! jb_section_on( $jb ) ) {
	return;
}
$jb_desktop = jb_img_url( $jb['image'], 'jb-hero' );
$jb_mobile  = jb_img_url( $jb['image_mobile'], 'large' );
$jb_mobile  = $jb_mobile ? $jb_mobile : $jb_desktop;
$jb_title_m = '' !== trim( $jb['title_mobile'] ) ? $jb['title_mobile'] : $jb['title'];
?>
<section class="jb-hero">
	<?php if ( $jb_desktop ) : ?>
		<picture class="jb-hero__media">
			<source media="(max-width: 991.98px)" srcset="<?php echo esc_url( $jb_mobile ); ?>">
			<img class="jb-hero__img" src="<?php echo esc_url( $jb_desktop ); ?>" alt="" fetchpriority="high" decoding="async">
		</picture>
	<?php endif; ?>
	<div class="jb-container jb-hero__inner">
		<h1 class="jb-hero__title">
			<span class="d-none d-lg-inline"><?php echo nl2br( esc_html( $jb['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="d-lg-none"><?php echo nl2br( esc_html( $jb_title_m ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</h1>
	</div>
</section>
