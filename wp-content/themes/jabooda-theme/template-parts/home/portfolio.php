<?php
/**
 * Home: Our Portfolio cards.
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

$jb = $args;
if ( ! jb_section_on( $jb ) ) {
	return;
}
?>
<section class="jb-portfolio">
	<div class="jb-container">
		<header class="jb-section-head">
			<?php if ( $jb['title'] ) : ?>
				<h2 class="jb-h2 jb-h2--section"><?php echo nl2br( esc_html( $jb['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php endif; ?>
			<?php if ( $jb['subtitle'] ) : ?>
				<p class="jb-section-head__sub"><?php echo esc_html( $jb['subtitle'] ); ?></p>
			<?php endif; ?>
		</header>

		<div class="jb-portfolio__grid">
			<?php foreach ( (array) $jb['items'] as $jb_i => $jb_item ) : ?>
				<?php
				$jb_text = isset( $jb_item['text'] ) ? trim( (string) $jb_item['text'] ) : '';
				if ( '' !== $jb_text ) :
					// Card with a "Read More" toggle that reveals the description in place.
					$jb_more_id = 'jb-pcard-more-' . $jb_i;
					?>
					<div class="jb-pcard jb-pcard--more js-expandable">
						<div class="jb-pcard__media"><?php echo jb_img( $jb_item['image'], 'jb-wide', array( 'width' => 584, 'height' => 336 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<div class="jb-pcard__box">
							<h3 class="jb-pcard__title"><?php echo esc_html( $jb_item['title'] ); ?></h3>
							<div class="jb-pcard__more" id="<?php echo esc_attr( $jb_more_id ); ?>"><?php echo jb_rich( $jb_text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<button type="button" class="jb-textbtn js-expand" aria-expanded="false" aria-controls="<?php echo esc_attr( $jb_more_id ); ?>"><?php echo jb_expand_label( $jb_item['button'] ? $jb_item['button'] : __( 'Read More', 'jabooda' ), __( 'Read Less', 'jabooda' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					</div>
					<?php
					continue;
				endif;
				$jb_url = jb_link( $jb_item['link'] );
				$jb_tag = $jb_url ? 'a' : 'div';
				?>
				<<?php echo $jb_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="jb-pcard"<?php echo $jb_url ? ' href="' . esc_url( $jb_url ) . '"' : ''; ?>>
					<div class="jb-pcard__media"><?php echo jb_img( $jb_item['image'], 'jb-wide', array( 'width' => 584, 'height' => 336 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<div class="jb-pcard__box">
						<h3 class="jb-pcard__title"><?php echo esc_html( $jb_item['title'] ); ?></h3>
						<?php if ( $jb_url && $jb_item['button'] ) : ?>
							<span class="jb-textbtn"><span><?php echo esc_html( $jb_item['button'] ); ?></span><?php echo jb_icon( 'chevrons', 12 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
					</div>
				</<?php echo $jb_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php endforeach; ?>
		</div>
	</div>
</section>
