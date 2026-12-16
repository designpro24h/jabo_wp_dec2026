<?php
/**
 * Template Name: isPortfolioPage
 * Template Post Type: page
 *
 * Portfolio. Content is edited in the "Portfolio content" box; project cards come from Projects.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb      = jb_template_data( 'page-templates/template-portfolio.php' );
$jb_hero = $jb['hero'];
?>
<?php if ( jb_section_on( $jb_hero ) ) : ?>
	<section class="jb-pf-hero">
		<div class="jb-container jb-pf-hero__inner">
			<div class="jb-pf-hero__copy"><?php jb_hero_copy( $jb_hero['title'], $jb_hero['text'], $jb_hero['more'] ); ?></div>
			<div class="jb-pf-hero__media"><?php echo jb_img( $jb_hero['image'], 'jb-wide', array( 'width' => 567, 'height' => 378, 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['types'] ) && ! empty( $jb['types']['items'] ) ) : ?>
	<section class="jb-pf-types">
		<div class="jb-container">
			<?php jb_section_head( $jb['types']['title'] ); ?>
			<div class="jb-pf-types__grid">
				<?php foreach ( $jb['types']['items'] as $jb_type ) : ?>
					<article class="jb-type">
						<?php if ( $jb_type['icon'] ) : ?>
							<div class="jb-type__icon"><?php echo jb_img( $jb_type['icon'], 'thumbnail', array( 'width' => 98, 'height' => 98 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<h3 class="jb-type__title"><?php echo esc_html( $jb_type['title'] ); ?></h3>
						<p class="jb-type__text"><?php echo esc_html( $jb_type['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
// Past projects: pages of 6 cards (3 × 2) with dots.
$jb_past = $jb['past'];
if ( jb_section_on( $jb_past ) ) :
	$jb_items = jb_project_items( $jb_past['term'], (int) $jb_past['count'] ? (int) $jb_past['count'] : -1, jb_portfolio_samples( 'past' ) );
	?>
	<section class="jb-pf-projects jb-pf-past">
		<div class="jb-container">
			<?php jb_section_head( $jb_past['title'], $jb_past['text'] ); ?>
			<?php
			jb_slider(
				array_chunk( $jb_items, 6 ),
				function ( $page ) {
					echo '<div class="jb-projects__grid">';
					foreach ( $page as $item ) {
						jb_project_card( $item );
					}
					echo '</div>';
				},
				array(
					'per'    => 1,
					'per_md' => 1,
					'per_sm' => 1,
					'gap'      => 32,
					'class'    => 'jb-slider--pages',
					'autoplay' => 4000,
				)
			);
			// Smartphone: one project per slide, as live (the 6-card pages above are hidden there).
			jb_slider(
				$jb_items,
				'jb_project_card',
				array(
					'per'      => 1,
					'per_md'   => 1,
					'per_sm'   => 1,
					'gap'      => 30,
					'dots'     => true,
					'class'    => 'jb-slider--single-sm',
					'autoplay' => 4000,
				)
			);
			?>
		</div>
	</section>
<?php endif; ?>

<?php
foreach ( array( 'current', 'future' ) as $jb_key ) :
	$jb_sec = $jb[ $jb_key ];
	if ( ! jb_section_on( $jb_sec ) ) {
		continue;
	}
	$jb_items = jb_project_items( $jb_sec['term'], (int) $jb_sec['count'] ? (int) $jb_sec['count'] : -1, jb_portfolio_samples( $jb_key ) );
	?>
	<section class="jb-pf-projects jb-pf-<?php echo esc_attr( $jb_key ); ?>">
		<div class="jb-container">
			<?php jb_section_head( $jb_sec['title'], $jb_sec['text'], 'current' === $jb_key ? 'is-light' : '' ); ?>
			<?php
			jb_slider(
				$jb_items,
				'jb_project_card',
				array(
					'per'    => 3,
					'per_md' => 2,
					'per_sm' => 1,
					'gap'    => 32,
					'arrows'   => true,
					'dots'     => true,
					'autoplay' => 'current' === $jb_key ? 3500 : 0,
				)
			);
			?>
		</div>
	</section>
<?php endforeach; ?>

<?php
jb_cta_band( $jb['cta'] );
get_footer();
