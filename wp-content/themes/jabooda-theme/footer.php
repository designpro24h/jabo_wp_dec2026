<?php
/**
 * Site footer.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

$jb_s       = jb_settings();
$jb_f       = $jb_s['footer'];
$jb_n       = $jb_s['newsletter'];
$jb_social  = array_filter( $jb_s['social'] );
$jb_phone   = $jb_f['phone'];
$jb_tel     = preg_replace( '/[^0-9+]/', '', $jb_phone );
$jb_copy    = str_replace( '{year}', gmdate( 'Y' ), $jb_f['copyright'] );
?>
</main>

<footer class="jb-footer">
	<div class="jb-container">
		<div class="jb-footer__top">
			<div class="jb-footer__brand">
				<a class="jb-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo jb_img( $jb_f['logo'], 'medium', array( 'class' => 'jb-footer__wordmark', 'alt' => get_bloginfo( 'name' ), 'width' => 336, 'height' => 72 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<div class="jb-footer__contact">
					<?php if ( $jb_f['address'] ) : ?>
						<p class="jb-footer__address"><?php echo esc_html( $jb_f['address'] ); ?></p>
					<?php endif; ?>
					<ul class="jb-footer__list">
						<?php if ( $jb_phone ) : ?>
							<li><a href="tel:<?php echo esc_attr( $jb_tel ); ?>"><?php echo jb_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $jb_phone ); ?></span></a></li>
						<?php endif; ?>
						<?php if ( $jb_f['email'] ) : ?>
							<li><a class="is-green" href="mailto:<?php echo esc_attr( $jb_f['email'] ); ?>"><?php echo jb_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $jb_f['email'] ); ?></span></a></li>
						<?php endif; ?>
						<?php if ( $jb_f['website_label'] ) : ?>
							<li><a class="is-green" href="<?php echo esc_url( $jb_f['website_url'] ? $jb_f['website_url'] : home_url( '/' ) ); ?>"><?php echo jb_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $jb_f['website_label'] ); ?></span></a></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>

			<div class="jb-footer__newsletter jb-newsletter" id="jb-newsletter">
				<div class="jb-newsletter__head">
					<h2 class="jb-newsletter__title"><?php echo esc_html( $jb_n['title'] ); ?></h2>
					<p class="jb-newsletter__text"><?php echo esc_html( $jb_n['text'] ); ?></p>
				</div>
				<?php jb_newsletter_form(); ?>
			</div>
		</div>

		<hr class="jb-footer__line">

		<div class="jb-footer__bottom">
			<p class="jb-footer__copy"><?php echo jb_inline( $jb_copy ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php if ( $jb_social ) : ?>
				<ul class="jb-footer__social">
					<?php foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn' ) as $jb_key => $jb_label ) : ?>
						<?php if ( ! empty( $jb_social[ $jb_key ] ) ) : ?>
							<li><a href="<?php echo esc_url( jb_link( $jb_social[ $jb_key ] ) ); ?>" aria-label="<?php echo esc_attr( $jb_label ); ?>" target="_blank" rel="noopener"><?php echo jb_icon( $jb_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
