<?php
/**
 * Home: Why choose Jabooda cards.
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

$jb = $args;
if ( ! jb_section_on( $jb ) || empty( $jb['items'] ) ) {
	return;
}
?>
<section class="jb-why">
	<div class="jb-container">
		<?php if ( $jb['title'] ) : ?>
			<h2 class="jb-h2 jb-h2--section jb-h2--light"><?php echo esc_html( $jb['title'] ); ?></h2>
		<?php endif; ?>
		<div class="jb-why__grid">
			<?php foreach ( $jb['items'] as $jb_item ) : ?>
				<article class="jb-why__card">
					<?php if ( $jb_item['icon'] ) : ?>
						<div class="jb-why__icon"><?php echo jb_img( $jb_item['icon'], 'thumbnail', array( 'width' => 60, 'height' => 60 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
					<h3 class="jb-why__title"><?php echo esc_html( $jb_item['title'] ); ?></h3>
					<div class="jb-why__text" tabindex="0"><?php echo jb_inline( $jb_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
