<?php
/**
 * Template Name: isHomePage
 * Template Post Type: page
 *
 * Homepage. All content is edited in the "Homepage content" box of this page.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

get_header();

$jb_home = jb_home_data( get_queried_object_id() );

get_template_part( 'template-parts/home/hero', null, $jb_home['hero'] );

if ( jb_section_on( $jb_home['intro'] ) || jb_section_on( $jb_home['legacy'] ) ) {
	get_template_part(
		'template-parts/home/about',
		null,
		array(
			'intro'  => $jb_home['intro'],
			'legacy' => $jb_home['legacy'],
		)
	);
}

get_template_part( 'template-parts/home/portfolio', null, $jb_home['portfolio'] );
get_template_part( 'template-parts/home/why', null, $jb_home['why'] );
get_template_part( 'template-parts/home/projects', null, $jb_home['projects'] );
get_template_part( 'template-parts/home/contact', null, $jb_home['contact'] );
get_template_part( 'template-parts/home/partner', null, $jb_home['partner'] );

get_footer();
