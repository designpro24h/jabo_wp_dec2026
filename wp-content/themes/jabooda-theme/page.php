<?php
/**
 * Default page template: pages without a theme template (Privacy Policy, Terms, FAQ...).
 *
 * Banner (photo or dark pattern) + page content from the editor + call-to-action band.
 * Options are in the "Page options (default template)" box of the page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$jb_opts  = jb_page_options( get_the_ID() );
	$jb_hero  = $jb_opts['hero'];
	$jb_title = '' !== trim( (string) $jb_hero['title'] ) ? $jb_hero['title'] : get_the_title();
	list( $jb_style, $jb_image ) = jb_page_banner( $jb_hero, get_the_ID() );
	$jb_wide = 'wide' === $jb_opts['layout']['width'];
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'jb-page jb-page--' . $jb_style . ( $jb_wide ? ' jb-page--wide' : '' ) ); ?>>
		<?php if ( 'image' === $jb_style ) : ?>
			<header class="jb-img-hero jb-page-hero">
				<?php echo jb_img( $jb_image, 'jb-hero', array( 'class' => 'jb-img-hero__bg', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="jb-container jb-img-hero__inner">
					<?php if ( $jb_hero['eyebrow'] ) : ?>
						<p class="jb-page-hero__eyebrow"><?php echo esc_html( $jb_hero['eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php jb_hero_copy( $jb_title, $jb_hero['text'] ); ?>
				</div>
			</header>
		<?php elseif ( 'dark' === $jb_style ) : ?>
			<header class="jb-page-head">
				<div class="jb-container jb-page-head__inner">
					<?php if ( $jb_hero['eyebrow'] ) : ?>
						<p class="jb-page-hero__eyebrow"><?php echo esc_html( $jb_hero['eyebrow'] ); ?></p>
					<?php endif; ?>
					<h1 class="jb-page-head__title"><?php echo nl2br( esc_html( $jb_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
					<?php if ( $jb_hero['text'] ) : ?>
						<p class="jb-page-head__text"><?php echo jb_inline( $jb_hero['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<?php endif; ?>
				</div>
			</header>
		<?php endif; ?>

		<div class="jb-page__body<?php echo $jb_wide ? ' jb-container' : ''; ?>">
			<div class="jb-prose<?php echo $jb_wide ? ' jb-prose--wide' : ''; ?>">
				<?php if ( 'none' === $jb_style ) : ?>
					<header class="jb-page__plainhead">
						<?php if ( $jb_hero['eyebrow'] ) : ?>
							<p class="jb-page-hero__eyebrow"><?php echo esc_html( $jb_hero['eyebrow'] ); ?></p>
						<?php endif; ?>
						<h1 class="jb-page__plaintitle"><?php echo nl2br( esc_html( $jb_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
						<?php if ( $jb_hero['text'] ) : ?>
							<p class="jb-page__plaintext"><?php echo jb_inline( $jb_hero['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
						<?php endif; ?>
					</header>
				<?php endif; ?>
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<nav class="jb-page__pages">' . esc_html__( 'Pages:', 'jabooda' ),
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</div>
	</article>
	<?php
	jb_cta_band( array_merge( $jb_opts['cta'], array( 'class' => 'jb-page-cta' ) ) );
endwhile;
get_footer();
