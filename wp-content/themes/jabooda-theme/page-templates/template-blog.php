<?php
/**
 * Template Name: isBlogPage
 * Template Post Type: page
 *
 * Blogs. Hero, conclusion and news links are edited in the "Blogs page content" box;
 * the article cards are the latest posts of each category.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb      = jb_template_data( 'page-templates/template-blog.php' );
$jb_hero = $jb['hero'];
?>
<?php if ( jb_section_on( $jb_hero ) ) : ?>
	<section class="jb-img-hero jb-bl-hero">
		<?php echo jb_img( $jb_hero['image'], 'jb-hero', array( 'class' => 'jb-img-hero__bg', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="jb-container jb-img-hero__inner">
			<?php if ( $jb_hero['title'] ) : ?>
				<h1 class="jb-ph__title"><?php echo nl2br( esc_html( $jb_hero['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<?php endif; ?>
			<div class="jb-ph__text">
				<?php if ( $jb_hero['date'] ) : ?>
					<p><?php echo esc_html( $jb_hero['date'] ); ?></p>
				<?php endif; ?>
				<?php if ( $jb_hero['text'] ) : ?>
					<p><?php echo jb_inline( $jb_hero['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
if ( jb_section_on( $jb['posts'] ) ) :
	$jb_groups = jb_blog_groups( $jb['posts'] );
	?>
	<section class="jb-bl-posts">
		<div class="jb-container">
			<?php if ( ! $jb_groups ) : ?>
				<p class="jb-bl-posts__empty"><?php esc_html_e( 'No articles yet.', 'jabooda' ); ?></p>
			<?php endif; ?>
			<?php foreach ( $jb_groups as $jb_group ) : ?>
				<div class="jb-bl-group">
					<h2 class="jb-bl-group__title"><a href="<?php echo esc_url( $jb_group[2] ); ?>"><?php echo esc_html( $jb_group[0] ); ?></a></h2>
					<div class="jb-bl-group__grid">
						<?php foreach ( $jb_group[1] as $jb_post ) : ?>
							<?php get_template_part( 'template-parts/content/post-card', null, array( 'post' => $jb_post, 'label' => $jb['posts']['link_label'] ) ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php $jb_c = $jb['conclusion']; ?>
<?php if ( jb_section_on( $jb_c ) ) : ?>
	<section class="jb-bl-conclusion">
		<div class="jb-container jb-bl-conclusion__inner">
			<div class="jb-bl-conclusion__copy">
				<?php if ( $jb_c['title'] ) : ?>
					<h2 class="jb-bl-conclusion__title"><?php echo esc_html( $jb_c['title'] ); ?></h2>
				<?php endif; ?>
				<div class="jb-bl-conclusion__text"><?php echo jb_rich( $jb_c['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
			<?php if ( $jb_c['image'] ) : ?>
				<div class="jb-bl-conclusion__media"><?php echo jb_img( $jb_c['image'], 'large', array( 'width' => 380, 'height' => 278 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['news'] ) && ! empty( $jb['news']['items'] ) ) : ?>
	<section class="jb-newsband">
		<div class="jb-container">
			<?php jb_section_head( $jb['news']['title'] ); ?>
			<?php
			jb_slider(
				$jb['news']['items'],
				function ( $item ) {
					jb_news_card(
						array(
							'image'   => $item['image'],
							'title'   => $item['title'],
							'url'     => $item['url'],
							'new_tab' => true,
						)
					);
				},
				array( 'per_md' => 1, 'per_sm' => 1, 'gap' => 32, 'loop' => true, 'autoplay' => 4000 )
			);
			?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
