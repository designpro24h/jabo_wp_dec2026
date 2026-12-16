<?php
/**
 * Single post (blog details) and other single entries.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$jb_cats = get_the_category();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'jb-post' ); ?>>
		<header class="jb-post__head">
			<div class="jb-container">
				<div class="jb-post__meta">
					<?php if ( 'post' === get_post_type() ) : ?>
						<time class="jb-post__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">• <?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
					<?php endif; ?>
					<h1 class="jb-post__title"><?php the_title(); ?></h1>
					<?php if ( $jb_cats ) : ?>
						<p class="jb-post__cat"><a href="<?php echo esc_url( get_category_link( $jb_cats[0] ) ); ?>"><?php echo esc_html( $jb_cats[0]->name ); ?></a></p>
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="jb-post__media"><?php the_post_thumbnail( 'jb-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
				<?php endif; ?>
			</div>
		</header>
		<div class="jb-post__content jb-prose">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</article>
	<?php
	// Related news: latest posts of the same category.
	if ( 'post' === get_post_type() ) {
		$jb_related = get_posts(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 6,
				'post__not_in'        => array( get_the_ID() ),
				'category__in'        => wp_list_pluck( $jb_cats, 'term_id' ),
				'ignore_sticky_posts' => true,
			)
		);
		if ( count( $jb_related ) < 3 ) {
			$jb_related = array_merge(
				$jb_related,
				get_posts(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3 - count( $jb_related ),
						'post__not_in'   => array_merge( array( get_the_ID() ), wp_list_pluck( $jb_related, 'ID' ) ),
					)
				)
			);
		}
		if ( $jb_related ) :
			?>
			<section class="jb-newsband">
				<div class="jb-container">
					<?php jb_section_head( __( 'Related News', 'jabooda' ) ); ?>
					<?php
					jb_slider(
						$jb_related,
						function ( $p ) {
							jb_news_card(
								array(
									'image' => (string) get_post_thumbnail_id( $p ),
									'title' => get_the_title( $p ),
									'url'   => get_permalink( $p ),
								)
							);
						},
						array( 'per_sm' => 1.18 )
					);
					?>
				</div>
			</section>
			<?php
		endif;
	}
endwhile;
get_footer();
