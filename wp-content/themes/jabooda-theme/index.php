<?php
/**
 * Fallback template: posts page, category / tag archives, search.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="jb-bl-posts jb-archive">
	<div class="jb-container">
		<div class="jb-bl-group">
			<h1 class="jb-bl-group__title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_search() ) {
					/* translators: %s: search query */
					printf( esc_html__( 'Search results for “%s”', 'jabooda' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
				} else {
					esc_html_e( 'Latest posts', 'jabooda' );
				}
				?>
			</h1>
			<?php if ( have_posts() ) : ?>
				<div class="jb-bl-group__grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/post-card', null, array( 'post' => get_post() ) );
					endwhile;
					?>
				</div>
				<div class="jb-pagination"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
			<?php else : ?>
				<p class="jb-bl-posts__empty"><?php esc_html_e( 'Nothing found.', 'jabooda' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
