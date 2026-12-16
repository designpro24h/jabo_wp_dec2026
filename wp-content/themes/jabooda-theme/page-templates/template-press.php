<?php
/**
 * Template Name: isPressPage
 * Template Post Type: page
 *
 * Press. Content is edited in the "Press content" box of this page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();
$jb      = jb_template_data( 'page-templates/template-press.php' );
$jb_hero = $jb['hero'];
?>
<?php if ( jb_section_on( $jb_hero ) ) : ?>
	<section class="jb-pr-hero">
		<div class="jb-container">
			<div class="jb-pr-hero__copy"><?php jb_hero_copy( $jb_hero['title'], $jb_hero['text'], $jb_hero['more'] ); ?></div>
			<div class="jb-pr-hero__media jb-vcard__media">
				<?php echo jb_img( $jb_hero['image'], 'jb-hero', array( 'width' => 994, 'height' => 536, 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $jb_hero['video'] ) : ?>
					<button type="button" class="jb-play js-vinline" data-video="<?php echo esc_url( $jb_hero['video'] ); ?>" aria-label="<?php esc_attr_e( 'Play video', 'jabooda' ); ?>">
						<img src="<?php echo esc_url( JB_URI . '/assets/images/play.svg' ); ?>" width="64" height="64" alt="">
					</button>
				<?php else : ?>
					<span class="jb-play" aria-hidden="true"><img src="<?php echo esc_url( JB_URI . '/assets/images/play.svg' ); ?>" width="64" height="64" alt=""></span>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['featured'] ) ) : ?>
	<section class="jb-pr-featured">
		<div class="jb-container">
			<?php jb_section_head( $jb['featured']['title'], $jb['featured']['text'] ); ?>
			<div class="jb-pr-featured__grid">
				<?php foreach ( (array) $jb['featured']['items'] as $jb_item ) : ?>
					<?php $jb_url = jb_link( $jb_item['url'] ); ?>
					<article class="jb-article">
						<div class="jb-article__media"><?php echo jb_img( $jb_item['image'], 'medium_large', array( 'width' => 220, 'height' => 250 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jb-article__body">
							<h3 class="jb-article__source"><?php echo esc_html( $jb_item['source'] ); ?></h3>
							<p class="jb-article__headline"><?php echo esc_html( $jb_item['headline'] ); ?></p>
							<?php if ( $jb_url && $jb_item['link_label'] ) : ?>
								<a class="jb-arrowlink" href="<?php echo esc_url( $jb_url ); ?>"<?php echo 0 === strpos( $jb_url, 'http' ) ? ' target="_blank" rel="noopener"' : ''; ?>><span><?php echo esc_html( $jb_item['link_label'] ); ?></span><?php echo jb_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['interviews'] ) ) : ?>
	<section class="jb-pr-interviews">
		<?php echo jb_img( $jb['interviews']['background'], 'jb-hero', array( 'class' => 'jb-pr-interviews__bg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="jb-container">
			<?php jb_section_head( $jb['interviews']['title'], $jb['interviews']['text'], 'is-light' ); ?>
			<?php
			jb_slider(
				(array) $jb['interviews']['items'],
				function ( $item ) {
					// Video card: the thumbnail is replaced by the YouTube/Vimeo player in place (as on the live site).
					$video = trim( (string) $item['url'] );
					echo '<article class="jb-news jb-vcard">';
					echo '<div class="jb-news__media jb-vcard__media">';
					echo jb_img( $item['image'], 'jb-card', array( 'width' => 379, 'height' => 230 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					if ( $video ) {
						echo '<button type="button" class="jb-play js-vinline" data-video="' . esc_url( $video ) . '" aria-label="' . esc_attr__( 'Play video', 'jabooda' ) . '"><img src="' . esc_url( JB_URI . '/assets/images/play.svg' ) . '" width="64" height="64" alt=""></button>';
					}
					echo '</div><div class="jb-news__body">';
					echo '<h3 class="jb-news__title">' . esc_html( $item['title'] ) . '</h3>';
					if ( $item['text'] ) {
						echo '<p class="jb-news__text">' . jb_inline( $item['text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					echo '</div></article>';
				},
				array(
					'per'    => 3,
					'per_md' => 2,
					'per_sm' => 1,
					'class'  => 'jb-slider--stack-sm is-dark',
				)
			);
			?>
		</div>
	</section>
<?php endif; ?>

<?php if ( jb_section_on( $jb['testimonials'] ) && ! empty( $jb['testimonials']['items'] ) ) : ?>
	<section class="jb-pr-testimonials">
		<div class="jb-container">
			<?php jb_section_head( $jb['testimonials']['title'], $jb['testimonials']['text'] ); ?>
			<div class="jb-quotes">
				<?php
				jb_slider(
					$jb['testimonials']['items'],
					function ( $item ) {
						echo '<figure class="jb-quote">';
						echo '<blockquote class="jb-quote__body">';
						if ( $item['headline'] ) {
							echo '<p class="jb-quote__headline">' . esc_html( $item['headline'] ) . '"</p>';
						}
						echo '<p class="jb-quote__text">' . esc_html( $item['quote'] ) . '"</p>';
						echo '</blockquote>';
						echo '<figcaption class="jb-quote__who"><span class="jb-quote__name">' . esc_html( $item['name'] ) . '</span><span class="jb-quote__place">' . esc_html( $item['place'] ) . '</span></figcaption>';
						echo '</figure>';
					},
					array(
						'per'    => 1,
						'per_md' => 1,
						'per_sm'   => 1,
						'gap'      => 0,
						'loop'     => true,
						'autoplay' => 5000,
					)
				);
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php jb_cta_band( $jb['cta'] ); ?>

<?php
$jb_media = $jb['media'];
if ( jb_section_on( $jb_media ) ) :
	?>
	<section class="jb-pr-media">
		<div class="jb-container jb-pr-media__inner">
			<div class="jb-pr-media__copy">
				<h2 class="jb-pr-media__title"><?php echo esc_html( $jb_media['title'] ); ?></h2>
				<?php if ( $jb_media['text'] ) : ?>
					<p class="jb-pr-media__text"><?php echo jb_inline( $jb_media['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( $jb_media['contact'] ) : ?>
					<p class="jb-pr-media__contact"><?php echo nl2br( jb_inline( $jb_media['contact'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( $jb_media['subtitle'] ) : ?>
					<h3 class="jb-pr-media__sub"><?php echo esc_html( $jb_media['subtitle'] ); ?></h3>
				<?php endif; ?>
				<?php if ( $jb_media['subtext'] ) : ?>
					<p class="jb-pr-media__text"><?php echo jb_inline( $jb_media['subtext'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
			<div class="jb-pr-media__media"><?php echo jb_img( $jb_media['image'], 'large', array( 'width' => 567, 'height' => 409 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
