<?php
/**
 * Template Name: isGiveBackPage
 * Template Post Type: page
 *
 * Give back for change. Content is edited in the "Give back content" box of this page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb      = jb_template_data( 'page-templates/template-give-back.php' );
$jb_hero = $jb['hero'];
?>
<?php if ( jb_section_on( $jb_hero ) ) : ?>
	<section class="jb-img-hero jb-gb-hero">
		<?php echo jb_img( $jb_hero['image'], 'jb-hero', array( 'class' => 'jb-img-hero__bg', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="jb-container jb-img-hero__inner">
			<?php jb_hero_copy( $jb_hero['title'], $jb_hero['text'] ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['features'] ) && ! empty( $jb['features']['items'] ) ) : ?>
	<section class="jb-gb-features">
		<div class="jb-container">
			<?php
			foreach ( $jb['features']['items'] as $jb_i => $jb_item ) {
				jb_media_row(
					array(
						'image'      => $jb_item['image'],
						'title'      => $jb_item['title'],
						'text'       => $jb_item['text'],
						'reverse'    => 1 === $jb_i % 2,
						'expandable' => true,
						'id'         => 'jb-gb-' . $jb_i,
					)
				);
			}
			?>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['community'] ) ) : ?>
	<section class="jb-gb-community">
		<div class="jb-container">
			<?php jb_section_head( $jb['community']['title'], $jb['community']['text'] ); ?>
			<div class="jb-gb-community__grid">
				<?php foreach ( (array) $jb['community']['items'] as $jb_ci => $jb_item ) : ?>
					<article class="jb-ccard">
						<div class="jb-ccard__media"><?php echo jb_img( $jb_item['image'], 'jb-wide', array( 'width' => 584, 'height' => 320 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jb-ccard__body js-expandable">
							<h3 class="jb-ccard__title"><?php echo esc_html( $jb_item['title'] ); ?></h3>
							<div class="jb-ccard__text" id="jb-gbc-<?php echo (int) $jb_ci; ?>"><?php echo jb_rich( $jb_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<button type="button" class="jb-textbtn js-expand" aria-expanded="false" aria-controls="jb-gbc-<?php echo (int) $jb_ci; ?>"><?php echo jb_expand_label( __( 'Read More', 'jabooda' ), __( 'Read Less', 'jabooda' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
jb_cta_band( $jb['cta'] );
get_footer();
