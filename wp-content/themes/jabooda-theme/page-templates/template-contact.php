<?php
/**
 * Template Name: isContactPage
 * Template Post Type: page
 *
 * Contact. Content is edited in the "Contact content" box of this page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb   = jb_template_data( 'page-templates/template-contact.php' );
$jb_f = $jb['form'];
?>
<?php if ( jb_section_on( $jb['hero'] ) ) : ?>
	<section class="jb-ct-hero"><?php echo jb_img( $jb['hero']['image'], 'jb-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => get_the_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></section>
<?php endif; ?>

<?php if ( jb_section_on( $jb_f ) ) : ?>
	<section class="jb-ct-main">
		<div class="jb-container">
			<header class="jb-shead">
				<?php if ( $jb_f['title'] ) : ?>
					<h1 class="jb-shead__title"><?php echo esc_html( $jb_f['title'] ); ?></h1>
				<?php endif; ?>
				<p class="jb-shead__text">
					<?php if ( $jb_f['lead'] ) : ?>
						<span class="jb-more-mobile"><?php echo jb_inline( $jb_f['lead'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> </span>
					<?php endif; ?>
					<?php echo jb_inline( $jb_f['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</p>
			</header>
			<div class="jb-ct-main__grid">
				<div class="jb-ct-main__form">
					<?php if ( $jb_f['company'] ) : ?>
						<p class="jb-ct-main__company"><?php echo esc_html( $jb_f['company'] ); ?></p>
					<?php endif; ?>
					<?php if ( $jb_f['info'] ) : ?>
						<p class="jb-ct-main__info"><?php echo nl2br( jb_inline( $jb_f['info'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
					<?php jb_contact_form( $jb_f ); ?>
				</div>
				<?php if ( $jb_f['map_address'] ) : ?>
					<div class="jb-ct-main__map">
						<iframe title="<?php esc_attr_e( 'Map', 'jabooda' ); ?>" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $jb_f['map_address'] ) . '&z=17&output=embed' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$jb['cta']['centered'] = true;
jb_cta_band( $jb['cta'] );
get_footer();
