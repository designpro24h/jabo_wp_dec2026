<?php
/**
 * Template Name: isAboutPage
 * Template Post Type: page
 *
 * About us. Content is edited in the "About us content" box of this page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb = jb_template_data( 'page-templates/template-about.php' );
$jb_hero = $jb['hero'];
?>
<?php if ( jb_section_on( $jb_hero ) ) : ?>
	<section class="jb-ab-hero">
		<div class="jb-container">
			<div class="jb-ab-hero__copy">
				<?php jb_hero_copy( $jb_hero['title'], $jb_hero['text'], $jb_hero['more'] ); ?>
			</div>
			<div class="jb-ab-hero__media"><?php echo jb_img( $jb_hero['image'], 'jb-hero', array( 'width' => 994, 'height' => 536, 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['cards'] ) && ! empty( $jb['cards']['items'] ) ) : ?>
	<section class="jb-ab-cards">
		<div class="jb-container">
			<?php foreach ( $jb['cards']['items'] as $jb_card ) : ?>
				<article class="jb-ab-card">
					<div class="jb-ab-card__media"><?php echo jb_img( $jb_card['image'], 'jb-wide', array( 'width' => 480, 'height' => 352 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="jb-ab-card__box">
						<h2 class="jb-ab-card__title"><?php echo esc_html( $jb_card['title'] ); ?></h2>
						<div class="jb-ab-card__text jb-scroll"><?php echo jb_rich( $jb_card['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
jb_cta_band( $jb['cta'] );
get_footer();
