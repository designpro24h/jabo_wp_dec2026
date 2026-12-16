<?php
/**
 * Home: Explore Jabooda's Projects (tabs from "Project tabs", cards from "Projects").
 *
 * @package Jabooda
 * @var array $args Section data.
 */

defined( 'ABSPATH' ) || exit;

$jb = $args;
if ( ! jb_section_on( $jb ) ) {
	return;
}
$jb_per = max( 1, (int) ( $jb['per_tab'] ? $jb['per_tab'] : 6 ) );

/*
 * Build tabs: [ label, items[] ] where an item is [ title, image value, url ].
 */
$jb_tabs = array();
foreach ( jb_project_tabs() as $jb_term ) {
	if ( '1' === (string) get_term_meta( $jb_term->term_id, 'jb_hide_home', true ) ) {
		continue;
	}
	$jb_q = new WP_Query(
		array(
			'post_type'      => 'jb_project',
			'posts_per_page' => $jb_per,
			'no_found_rows'  => true,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'jb_project_status',
					'terms'    => $jb_term->term_id,
				),
			),
		)
	);
	$jb_items = array();
	foreach ( $jb_q->posts as $jb_p ) {
		$jb_items[] = array( get_the_title( $jb_p ), (string) get_post_thumbnail_id( $jb_p ), get_permalink( $jb_p ) );
	}
	$jb_tabs[] = array( $jb_term->name, $jb_items );
}

// No projects yet: show the design's sample cards so the page is never empty.
$jb_has_any = false;
foreach ( $jb_tabs as $jb_t ) {
	if ( $jb_t[1] ) {
		$jb_has_any = true;
		break;
	}
}
if ( ! $jb_has_any ) {
	$jb_sample = array();
	foreach ( jb_demo_projects() as $jb_p ) {
		$jb_sample[] = array( $jb_p[0], 'asset:' . $jb_p[1], '' );
	}
	$jb_tabs = array();
	foreach ( array_slice( jb_demo_tabs(), 0, 4 ) as $jb_i => $jb_name ) {
		$jb_tabs[] = array( $jb_name, 0 === $jb_i ? $jb_sample : array() );
	}
}
$jb_uid = 'jb-proj';
?>
<section class="jb-projects">
	<div class="jb-container">
		<div class="jb-projects__head">
			<?php if ( $jb['title'] ) : ?>
				<h2 class="jb-h2 jb-h2--section"><?php echo esc_html( $jb['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( count( $jb_tabs ) > 1 ) : ?>
				<div class="jb-tabs" role="tablist">
					<?php foreach ( $jb_tabs as $jb_i => $jb_t ) : ?>
						<button class="jb-tabs__btn<?php echo 0 === $jb_i ? ' active' : ''; ?>" id="<?php echo esc_attr( $jb_uid . '-tab-' . $jb_i ); ?>" data-bs-toggle="tab" data-bs-target="#<?php echo esc_attr( $jb_uid . '-pane-' . $jb_i ); ?>" type="button" role="tab" aria-controls="<?php echo esc_attr( $jb_uid . '-pane-' . $jb_i ); ?>" aria-selected="<?php echo 0 === $jb_i ? 'true' : 'false'; ?>"><?php echo esc_html( $jb_t[0] ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="tab-content">
			<?php foreach ( $jb_tabs as $jb_i => $jb_t ) : ?>
				<div class="tab-pane fade<?php echo 0 === $jb_i ? ' show active' : ''; ?>" id="<?php echo esc_attr( $jb_uid . '-pane-' . $jb_i ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( $jb_uid . '-tab-' . $jb_i ); ?>" tabindex="0">
					<?php if ( $jb_t[1] ) : ?>
						<div class="jb-projects__grid">
							<?php foreach ( $jb_t[1] as $jb_item ) : ?>
								<?php $jb_tag = $jb_item[2] ? 'a' : 'div'; ?>
								<<?php echo $jb_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="jb-project"<?php echo $jb_item[2] ? ' href="' . esc_url( $jb_item[2] ) . '"' : ''; ?>>
									<?php echo jb_img( $jb_item[1], 'jb-card', array( 'width' => 379, 'height' => 266 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<h3 class="jb-project__title"><?php echo esc_html( $jb_item[0] ); ?></h3>
								</<?php echo $jb_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p class="jb-projects__empty"><?php esc_html_e( 'New projects coming soon.', 'jabooda' ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
