<?php
/**
 * Shared front-end components used by several page templates.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rich HTML field output (paragraphs + allowed post HTML).
 *
 * @param string $html HTML.
 * @return string
 */
function jb_rich( $html ) {
	$html = trim( (string) $html );
	return '' === $html ? '' : wpautop( wp_kses_post( $html ) );
}

/**
 * Centered section heading: title + optional text.
 *
 * @param string $title Title.
 * @param string $text  Inline rich text.
 * @param string $class Extra class (e.g. is-light).
 */
function jb_section_head( $title, $text = '', $class = '' ) {
	if ( '' === trim( (string) $title ) && '' === trim( (string) $text ) ) {
		return;
	}
	echo '<header class="jb-shead ' . esc_attr( $class ) . '">';
	if ( $title ) {
		echo '<h2 class="jb-shead__title">' . nl2br( esc_html( $title ) ) . '</h2>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $text ) {
		echo '<p class="jb-shead__text">' . jb_inline( $text ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</header>';
}

/**
 * Dark call-to-action box sitting on a gray / cyan band.
 *
 * @param array $a { title, text, button, link, text_mobile_only, centered, class }.
 */
function jb_cta_band( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'title'            => '',
			'text'             => '',
			'button'           => '',
			'link'             => '',
			'text_mobile_only' => false,
			'centered'         => false,
			'class'            => '',
		)
	);
	if ( ! jb_section_on( $a ) ) {
		return;
	}
	$url = jb_link( $a['link'] );
	?>
	<section class="jb-partner <?php echo esc_attr( $a['class'] ); ?><?php echo $a['centered'] ? ' is-centered' : ''; ?>">
		<div class="jb-container">
			<div class="jb-partner__box">
				<div class="jb-partner__copy">
					<?php if ( $a['title'] ) : ?>
						<h2 class="jb-partner__title"><?php echo nl2br( esc_html( $a['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>
					<?php if ( $a['text'] ) : ?>
						<div class="jb-partner__text<?php echo $a['text_mobile_only'] ? ' is-mobile-only' : ''; ?>"><?php echo jb_rich( $a['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<?php if ( $a['button'] && $url ) : ?>
					<a class="jb-btn jb-btn--light" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $a['button'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Standard CTA band fields for a schema.
 *
 * @param array $d Defaults: title, text, button, link.
 * @param bool  $with_button Show button fields.
 * @return array
 */
function jb_cta_fields( $d, $with_button = true ) {
	$fields = array(
		jb_field_enabled(),
		array(
			'id'      => 'title',
			'type'    => 'textarea',
			'rows'    => 2,
			'label'   => __( 'Heading', 'jabooda' ),
			'default' => $d['title'],
		),
		array(
			'id'      => 'text',
			'type'    => 'html',
			'rows'    => 3,
			'label'   => __( 'Text', 'jabooda' ),
			'default' => $d['text'],
		),
	);
	if ( $with_button ) {
		$fields[] = array(
			'id'      => 'button',
			'type'    => 'text',
			'label'   => __( 'Button label', 'jabooda' ),
			'default' => $d['button'],
			'desc'    => __( 'Leave empty to hide the button.', 'jabooda' ),
		);
		$fields[] = array(
			'id'      => 'link',
			'type'    => 'url',
			'label'   => __( 'Button link', 'jabooda' ),
			'default' => $d['link'],
		);
	}
	return $fields;
}

/**
 * Project card (image + gradient title).
 *
 * @param array $item [ title, image value, url ].
 */
function jb_project_card( $item ) {
	$tag = ! empty( $item[2] ) ? 'a' : 'div';
	echo '<' . $tag . ' class="jb-project"' . ( 'a' === $tag ? ' href="' . esc_url( $item[2] ) . '"' : '' ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo jb_img( $item[1], 'jb-card', array( 'width' => 379, 'height' => 266 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<h3 class="jb-project__title">' . esc_html( $item[0] ) . '</h3>';
	echo '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * News / video card (image + title + optional text).
 *
 * @param array $a { image, title, text, url, new_tab }.
 */
function jb_news_card( $a ) {
	$a   = wp_parse_args( $a, array( 'image' => '', 'title' => '', 'text' => '', 'url' => '', 'new_tab' => false ) );
	$url = jb_link( $a['url'] );
	$tgt = $a['new_tab'] ? ' target="_blank" rel="noopener"' : '';
	echo '<article class="jb-news">';
	if ( $a['image'] ) {
		echo $url ? '<a class="jb-news__media" href="' . esc_url( $url ) . '"' . $tgt . ' tabindex="-1" aria-hidden="true">' : '<div class="jb-news__media">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo jb_img( $a['image'], 'jb-card', array( 'width' => 379, 'height' => 230 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $url ? '</a>' : '</div>';
	}
	echo '<div class="jb-news__body">';
	echo '<h3 class="jb-news__title">' . ( $url ? '<a href="' . esc_url( $url ) . '"' . $tgt . '>' . esc_html( $a['title'] ) . '</a>' : esc_html( $a['title'] ) ) . '</h3>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $a['text'] ) {
		echo '<p class="jb-news__text">' . jb_inline( $a['text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div></article>';
}

/**
 * Horizontal slider wrapper. Slides scroll natively (touch / trackpad);
 * dots and arrows are added by theme.js when there is more than one page.
 *
 * @param array    $items  Items.
 * @param callable $render Renders one item.
 * @param array    $a      { per, per_md, per_sm, gap, dots, arrows, class }.
 */
function jb_slider( $items, $render, $a = array() ) {
	if ( empty( $items ) ) {
		return;
	}
	$a     = wp_parse_args(
		$a,
		array(
			'per'    => 3,
			'per_md' => 2,
			'per_sm' => 1.1,
			'gap'    => 32,
			'dots'   => true,
			'arrows' => false,
			'class'  => '',
			'loop'     => false,
			'autoplay' => 0,
		)
	);
	$style = sprintf( '--per:%s;--per-md:%s;--per-sm:%s;--gap:%dpx', (float) $a['per'], (float) $a['per_md'], (float) $a['per_sm'], (int) $a['gap'] );
	echo '<div class="jb-slider ' . esc_attr( $a['class'] ) . ( $a['arrows'] ? ' has-arrows' : '' ) . ( $a['dots'] ? ' has-dots' : '' ) . '" style="' . esc_attr( $style ) . '"' . ( $a['loop'] ? ' data-loop' : '' ) . ( $a['autoplay'] ? ' data-autoplay="' . (int) $a['autoplay'] . '"' : '' ) . '>';
	if ( $a['arrows'] ) {
		echo '<button type="button" class="jb-slider__arrow jb-slider__arrow--prev" aria-label="' . esc_attr__( 'Previous', 'jabooda' ) . '"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	}
	echo '<div class="jb-slider__track">';
	foreach ( array_values( $items ) as $i => $item ) {
		echo '<div class="jb-slider__slide">';
		call_user_func( $render, $item, $i );
		echo '</div>';
	}
	echo '</div>';
	if ( $a['arrows'] ) {
		echo '<button type="button" class="jb-slider__arrow jb-slider__arrow--next" aria-label="' . esc_attr__( 'Next', 'jabooda' ) . '"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>';
	}
	echo '<div class="jb-slider__dots"></div>';
	echo '</div>';
}

/**
 * Project tab terms as select options (slug => name).
 *
 * @return array
 */
function jb_project_term_options() {
	$out = array( '' => __( '— Choose a project tab —', 'jabooda' ) );
	foreach ( jb_project_tabs() as $t ) {
		$out[ $t->slug ] = $t->name;
	}
	return $out;
}

/**
 * Post categories as select options (slug => name).
 *
 * @return array
 */
function jb_category_options() {
	$out = array( '' => __( '— Choose a category —', 'jabooda' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $c ) {
		$out[ $c->slug ] = $c->name;
	}
	return $out;
}

/**
 * Projects of a "Project tab" as card items, with sample items as fallback.
 *
 * @param string $term_slug Term slug.
 * @param int    $limit     Max items (-1 = all).
 * @param array  $fallback  Sample items [ title, image ].
 * @return array
 */
function jb_project_items( $term_slug, $limit, $fallback = array() ) {
	$items = array();
	if ( $term_slug && term_exists( $term_slug, 'jb_project_status' ) ) {
		$q = new WP_Query(
			array(
				'post_type'      => 'jb_project',
				'posts_per_page' => $limit,
				'no_found_rows'  => true,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'jb_project_status',
						'field'    => 'slug',
						'terms'    => $term_slug,
					),
				),
			)
		);
		foreach ( $q->posts as $p ) {
			$items[] = array( get_the_title( $p ), (string) get_post_thumbnail_id( $p ), get_permalink( $p ) );
		}
	}
	if ( ! $items ) {
		foreach ( $fallback as $f ) {
			$items[] = array( $f[0], $f[1], '' );
		}
	}
	return $items;
}

/**
 * Image + text "media row" used by About and Give back.
 *
 * @param array $a { image, title, text(html), reverse, expandable, class, id }.
 */
function jb_media_row( $a ) {
	$a = wp_parse_args( $a, array( 'image' => '', 'title' => '', 'text' => '', 'reverse' => false, 'expandable' => false, 'class' => '', 'id' => '' ) );
	?>
	<article class="jb-mrow <?php echo esc_attr( $a['class'] ); ?><?php echo $a['reverse'] ? ' is-reverse' : ''; ?><?php echo $a['expandable'] ? ' js-expandable' : ''; ?>">
		<div class="jb-mrow__media"><?php echo jb_img( $a['image'], 'jb-wide', array( 'width' => 584, 'height' => 362 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<div class="jb-mrow__box">
			<?php if ( $a['title'] ) : ?>
				<h3 class="jb-mrow__title"><?php echo esc_html( $a['title'] ); ?></h3>
			<?php endif; ?>
			<div class="jb-mrow__text"<?php echo $a['id'] ? ' id="' . esc_attr( $a['id'] ) . '"' : ''; ?>><?php echo jb_rich( $a['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php if ( $a['expandable'] ) : ?>
				<button type="button" class="jb-textbtn js-expand" aria-expanded="false"<?php echo $a['id'] ? ' aria-controls="' . esc_attr( $a['id'] ) . '"' : ''; ?>><?php echo jb_expand_label( __( 'Read More', 'jabooda' ), __( 'Read Less', 'jabooda' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * Generic page hero for inner pages when needed by several templates: title + text.
 *
 * @param string $title Title.
 * @param string $text  Inline rich text.
 * @param string $more  Extra text shown on mobile only.
 */
function jb_hero_copy( $title, $text, $more = '' ) {
	if ( $title ) {
		echo '<h1 class="jb-ph__title">' . nl2br( esc_html( $title ) ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $text || $more ) {
		echo '<p class="jb-ph__text">' . jb_inline( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $more ) {
			echo '<span class="jb-more-mobile"> ' . jb_inline( $more ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</p>';
	}
}
