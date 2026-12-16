<?php
/**
 * Blog post card (Blogs page, archives).
 *
 * @package Jabooda
 * @var array $args { post: WP_Post, label: string }
 */

defined( 'ABSPATH' ) || exit;

$jb_post  = $args['post'];
$jb_label = ! empty( $args['label'] ) ? $args['label'] : __( 'View more details', 'jabooda' );
$jb_url   = get_permalink( $jb_post );
?>
<article <?php post_class( 'jb-pcard2', $jb_post ); ?>>
	<a class="jb-pcard2__media" href="<?php echo esc_url( $jb_url ); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail( $jb_post ) ) {
			echo get_the_post_thumbnail( $jb_post, 'jb-wide', array( 'loading' => 'lazy' ) );
		}
		?>
	</a>
	<div class="jb-pcard2__body">
		<div class="jb-pcard2__copy">
			<h3 class="jb-pcard2__title"><a href="<?php echo esc_url( $jb_url ); ?>"><?php echo esc_html( get_the_title( $jb_post ) ); ?></a></h3>
			<p class="jb-pcard2__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $jb_post ), 45 ) ); ?></p>
		</div>
		<a class="jb-arrowlink" href="<?php echo esc_url( $jb_url ); ?>"><span><?php echo esc_html( $jb_label ); ?></span><?php echo jb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
</article>
