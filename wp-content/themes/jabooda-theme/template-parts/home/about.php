<?php
/**
 * Home: Vision & Mission + Legacy of Excellence (one dark section).
 *
 * @package Jabooda
 * @var array $args { intro: array, legacy: array }
 */

defined( 'ABSPATH' ) || exit;

$jb_intro  = $args['intro'];
$jb_legacy = $args['legacy'];

/**
 * Text with hidden "more" part: the first more-paragraph continues the intro
 * paragraph inline, later paragraphs follow as their own paragraphs.
 */
$jb_render_more = function ( $text, $more, $more_class ) {
	$paras = '' !== trim( (string) $more ) ? preg_split( "/\R{2,}/", trim( $more ) ) : array();
	$first = array_shift( $paras );
	echo '<p>' . jb_inline( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( null !== $first ) {
		echo '<span class="' . esc_attr( $more_class ) . '"> ' . nl2br( jb_inline( trim( $first ) ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</p>';
	foreach ( $paras as $p ) {
		echo '<p class="' . esc_attr( $more_class ) . '">' . nl2br( jb_inline( trim( $p ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
};
?>
<section class="jb-about">
	<div class="jb-container">

		<?php if ( jb_section_on( $jb_intro ) ) : ?>
			<div class="jb-vision">
				<div class="jb-vision__text">
					<?php foreach ( (array) $jb_intro['blocks'] as $jb_i => $jb_block ) : ?>
						<?php $jb_has_more = '' !== trim( (string) $jb_block['more'] ); ?>
						<div class="jb-block js-expandable">
							<?php if ( $jb_block['title'] ) : ?>
								<h2 class="jb-h2 jb-h2--light"><?php echo esc_html( $jb_block['title'] ); ?></h2>
							<?php endif; ?>
							<div class="jb-block__body">
								<p><?php echo jb_inline( $jb_block['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
							</div>
							<?php if ( $jb_has_more ) : ?>
								<button type="button" class="jb-textbtn jb-readmore js-expand" aria-expanded="false" aria-controls="jb-block-<?php echo (int) $jb_i; ?>"><?php echo jb_expand_label( __( 'Read More', 'jabooda' ), __( 'Read More', 'jabooda' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
								<div class="jb-block__more" id="jb-block-<?php echo (int) $jb_i; ?>">
									<?php foreach ( preg_split( "/\R{2,}/", trim( $jb_block['more'] ) ) as $jb_p ) : ?>
										<p><?php echo nl2br( jb_inline( trim( $jb_p ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="jb-vision__gallery">
					<div class="jb-vision__tall"><?php echo jb_img( $jb_intro['image_1'], 'large', array( 'width' => 208, 'height' => 320 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="jb-vision__stack">
						<div class="jb-vision__top"><?php echo jb_img( $jb_intro['image_2'], 'large', array( 'width' => 227, 'height' => 267 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jb-vision__bottom"><?php echo jb_img( $jb_intro['image_3'], 'large', array( 'width' => 227, 'height' => 177 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( jb_section_on( $jb_legacy ) ) : ?>
			<div class="jb-legacy">
				<div class="jb-legacy__media"><?php echo jb_img( $jb_legacy['image'], 'large', array( 'width' => 454, 'height' => 382 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="jb-legacy__content">
					<div class="jb-legacy__intro">
						<?php if ( $jb_legacy['title'] ) : ?>
							<h2 class="jb-h2 jb-h2--light"><?php echo esc_html( $jb_legacy['title'] ); ?></h2>
						<?php endif; ?>
						<?php $jb_render_more( $jb_legacy['text'], $jb_legacy['more'], 'jb-more-mobile' ); ?>
					</div>
					<?php if ( ! empty( $jb_legacy['items'] ) ) : ?>
						<ol class="jb-acc">
							<?php foreach ( $jb_legacy['items'] as $jb_i => $jb_item ) : ?>
								<?php
								$jb_open = 0 === $jb_i && '1' === (string) $jb_legacy['open_first'];
								$jb_id   = 'jb-acc-' . (int) $jb_i;
								?>
								<li class="jb-acc__item js-expandable<?php echo $jb_open ? ' is-expanded' : ''; ?>">
									<div class="jb-acc__head">
										<span class="jb-acc__num"><?php echo (int) $jb_i + 1; ?></span>
										<h3 class="jb-acc__title"><?php echo esc_html( $jb_item['title'] ); ?></h3>
										<?php if ( '' !== trim( (string) $jb_item['text'] ) ) : ?>
											<button type="button" class="jb-textbtn jb-readmore js-expand" aria-expanded="<?php echo $jb_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $jb_id ); ?>"><?php echo jb_expand_label( __( 'Read More', 'jabooda' ), __( 'Read More', 'jabooda' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
										<?php endif; ?>
									</div>
									<div class="jb-acc__body" id="<?php echo esc_attr( $jb_id ); ?>">
										<p><?php echo jb_inline( $jb_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</section>
