<?php
/**
 * Home: "For more details…" call-to-action.
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

$jb = $args;
if ( ! jb_section_on( $jb ) ) {
	return;
}
?>
<section class="jb-cta">
	<div class="jb-container jb-cta__inner">
		<?php if ( $jb['text'] ) : ?>
			<p class="jb-cta__text"><?php echo esc_html( $jb['text'] ); ?></p>
		<?php endif; ?>
		<?php if ( $jb['button'] ) : ?>
			<a class="jb-btn jb-btn--cyan" href="<?php echo esc_url( jb_link( $jb['link'] ) ); ?>"><span><?php echo esc_html( $jb['button'] ); ?></span><?php echo jb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<?php endif; ?>
	</div>
</section>
