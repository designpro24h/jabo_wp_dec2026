<?php
/**
 * Portfolio page (isPortfolioPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample cards shown until real projects exist in a section's project tab.
 *
 * @param string $section past|current|future.
 * @return array [ title, image ]
 */
function jb_portfolio_samples( $section ) {
	$s = array(
		'past'    => array(
			array( 'Columbia City Townhomes', 'asset:project-6.jpg' ),
			array( 'West Seattle Single-Family Residences', 'asset:project-1.jpg' ),
			array( 'Judkins Park Townhomes', 'asset:project-2.jpg' ),
			array( 'Alki Beach Townhomes', 'asset:project-3.jpg' ),
			array( 'North Beacon Hill Residential & Retail Expansion', 'asset:project-4.jpg' ),
			array( 'Judkins Park Modern Townhomes', 'asset:project-4.jpg' ),
		),
		'current' => array(
			array( 'Columbia City | North Beacon Hill | Judkins Park | West Seattle | Tacoma', 'asset:project-6.jpg' ),
			array( 'Apollo Heights Apartment – Tacoma’s Lincoln District', 'asset:project-1.jpg' ),
			array( 'Melody Jabooda Apartment – Seattle', 'asset:project-2.jpg' ),
		),
		'future'  => array(
			array( 'New Large-Scale Mixed-Use Projects in Seattle & Tacoma', 'asset:project-6.jpg' ),
			array( '265-Unit Mixed-Use Development in Seattle’s South End', 'asset:project-1.jpg' ),
			array( 'Judkins Light Rail Mixed-Use Project', 'asset:project-2.jpg' ),
		),
	);
	return isset( $s[ $section ] ) ? $s[ $section ] : array();
}

/**
 * Fields for a projects section.
 *
 * @param string $title Title default.
 * @param string $text  Text default.
 * @param string $term  Default term slug.
 * @param string $count Default count.
 * @return array
 */
function jb_portfolio_projects_fields( $title, $text, $term, $count ) {
	return array(
		jb_field_enabled(),
		array(
			'id'      => 'title',
			'type'    => 'text',
			'label'   => __( 'Heading', 'jabooda' ),
			'default' => $title,
		),
		array(
			'id'      => 'text',
			'type'    => 'richtext',
			'label'   => __( 'Text', 'jabooda' ),
			'default' => $text,
		),
		array(
			'id'         => 'term',
			'type'       => 'select',
			'label'      => __( 'Show projects from this project tab', 'jabooda' ),
			'options_cb' => 'jb_project_term_options',
			'default'    => $term,
			'desc'       => __( 'Manage projects under Projects. Until the tab has projects, the design’s sample cards are shown.', 'jabooda' ),
		),
		array(
			'id'      => 'count',
			'type'    => 'number',
			'label'   => __( 'Maximum projects', 'jabooda' ),
			'default' => $count,
		),
	);
}

/**
 * Schema.
 *
 * @return array
 */
function jb_portfolio_schema() {
	return array(
		'hero'    => array(
			'title'  => __( 'Hero', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Title', 'jabooda' ),
					'default' => 'Building Dreams, Creating Communities',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'With over <strong>700+ homes and apartment units built</strong>, <strong>Jabooda Homes</strong> is a leader in <strong>residential, commercial, and mixed-use developments</strong> across Washington State.',
				),
				array(
					'id'      => 'more',
					'type'    => 'richtext',
					'label'   => __( 'Extra text (mobile only)', 'jabooda' ),
					'default' => 'Our commitment to excellence, innovation, and community-driven growth has shaped neighborhoods, empowered families, and transformed urban landscapes. Whether through past successes, current projects, or future developments, our mission remains clear: to create homes, businesses, and communities that stand the test of time.',
				),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image', 'jabooda' ),
					'default' => 'asset:portfolio-2.jpg',
				),
			),
		),
		'types'   => array(
			'title'  => __( 'Project types', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Project Types - Designed for Every Purpose',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Types', 'jabooda' ),
					'add_label'   => __( 'Add type', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'icon',
							'type'  => 'image',
							'label' => __( 'Icon (SVG/PNG, shown at 98×98)', 'jabooda' ),
						),
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Title', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'textarea',
							'label' => __( 'Text', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'icon'  => 'asset:type-residential.svg',
							'title' => 'Residential',
							'text'  => 'Single-family homes, townhomes, luxury residences, and multifamily apartment complexes.',
						),
						array(
							'icon'  => 'asset:type-commercial.svg',
							'title' => 'Commercial',
							'text'  => 'Retail spaces, office buildings, and mixed-use developments with premium leasing opportunities.',
						),
						array(
							'icon'  => 'asset:type-mixed-use.svg',
							'title' => 'Mixed-Use',
							'text'  => 'Large-scale developments integrating residential, retail, and office spaces for thriving urban communities.',
						),
					),
				),
			),
		),
		'past'    => array(
			'title'  => __( 'Past projects', 'jabooda' ),
			'fields' => jb_portfolio_projects_fields(
				'Past Projects - A Legacy of Excellence',
				'Whether through past successes, current projects, or future developments, our mission remains clear: <strong>to create homes, businesses, and communities that stand the test of time</strong>.',
				'past-projects',
				'18'
			),
		),
		'current' => array(
			'title'  => __( 'Current developments', 'jabooda' ),
			'fields' => jb_portfolio_projects_fields(
				'Current Developments - Innovation in Progress',
				'Jabooda Homes is actively shaping the future of Columbia City, North Beacon Hill, Judkins Park, West Seattle, Tacoma, and beyond.',
				'current-developments',
				'12'
			),
		),
		'future'  => array(
			'title'  => __( 'Future developments', 'jabooda' ),
			'fields' => jb_portfolio_projects_fields(
				'Future Developments - A Vision for Growth',
				'Jabooda Homes is committed to <strong>pushing the boundaries of innovation, sustainability, and urban development</strong>. Our upcoming projects will introduce <strong>new, large-scale mixed-use developments, luxury townhomes, and sustainable housing solutions</strong>.',
				'upcoming-projects',
				'12'
			),
		),
		'cta'     => array(
			'title'  => __( 'Call-to-action', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => 'For Sale & Leasing Opportunities',
					'text'   => "<strong>Move-in-ready homes, townhomes, and apartments</strong> available for purchase.\n\n<strong>Retail and commercial office spaces available for lease</strong> in prime locations.",
					'button' => 'CONTACT US TODAY!',
					'link'   => '/contact-us/',
				)
			),
		),
	);
}
