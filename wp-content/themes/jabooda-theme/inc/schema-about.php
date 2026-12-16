<?php
/**
 * About us page (isAboutPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_about_schema() {
	return array(
		'hero'  => array(
			'title'  => __( 'Hero', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Title', 'jabooda' ),
					'default' => "Building the Future,\nOne Home at a Time",
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'Since our founding in 2012, Jabooda Homes has established itself as a premier real estate developer and general contractor in Washington State. With over 700+ homes and apartment units built, we have been shaping the urban landscape with high-quality, innovative, and sustainable residential and mixed-use projects.',
				),
				array(
					'id'      => 'more',
					'type'    => 'richtext',
					'rows'    => 4,
					'label'   => __( 'Extra text (mobile only)', 'jabooda' ),
					'default' => 'From luxury townhomes and modern apartments to mixed-use developments, our projects are designed with one goal in mind—creating lasting value for homeowners and communities alike. With a strong foundation of craftsmanship, sustainability, and forward-thinking design, we are more than just builders—we are visionaries transforming the way people live, work, and thrive.',
				),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image (994×536)', 'jabooda' ),
					'default' => 'asset:about-hero.jpg',
				),
			),
		),
		'cards' => array(
			'title'  => __( 'Story cards', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Cards (image left, text right)', 'jabooda' ),
					'add_label'   => __( 'Add card', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (480×352)', 'jabooda' ),
						),
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Title', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'html',
							'label' => __( 'Text', 'jabooda' ),
							'desc'  => __( 'Long text scrolls inside the card on desktop.', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'image' => 'asset:about-1.jpg',
							'title' => 'A Vision for Every American to Own a Home',
							'text'  => "At Jabooda Homes, we believe that homeownership is the cornerstone of the American Dream. Our Founder’s vision is clear:\nTo build homes that are not just structures, but opportunities—places where families grow, communities flourish, and futures are secured.\n\nAs an immigrant who built success from the ground up, our Founder understands the importance of affordable, high-quality housing. That’s why Jabooda is committed to ensuring that more individuals and families—regardless of their background—can achieve their dream of owning a home.",
						),
						array(
							'image' => 'asset:about-2.jpg',
							'title' => 'Beyond Building: A Commitment to Community',
							'text'  => "Jabooda Homes isn’t just about real estate—it’s about making a meaningful impact.\n\n🔹 700+ homes &amp; apartment units built—and growing!\n🔹 Developments in Columbia City, North Beacon Hill, Judkins Park, West Seattle, Tacoma &amp; more\n🔹 USCIS-Approved EB-5 Regional Center—helping international investors gain U.S. permanent residency while driving local job growth\n🔹 Giving back to communities in the U.S. and Vietnam through housing initiatives, education, and economic development",
						),
						array(
							'image' => 'asset:about-3.jpg',
							'title' => 'Sustainability & Industry Leadership',
							'text'  => "Jabooda Homes is dedicated to sustainable building practices and is a proud member of:\n\n✅ Energy Star – Building energy-efficient homes for a greener future\n✅ Build Green – Leading the way in eco-friendly, sustainable construction\n✅ Master Builders Association – Ensuring top-tier craftsmanship and industry leadership\n✅ Equal Housing Opportunity – Advocating for inclusive and fair homeownership opportunities.",
						),
						array(
							'image' => 'asset:about-4.jpg',
							'title' => 'Shaping the Future of Homeownership',
							'text'  => "With an ambitious vision for the future, Jabooda Homes is expanding its footprint, bringing exceptional residential and mixed-use developments to more communities across Washington State.\n\nAs we continue to grow, our mission remains the same:\n\n🏡 To make homeownership a reality for every family.\n💡 To create vibrant, sustainable communities where people can thrive.\n🏗 To build with purpose, innovation, and integrity.",
						),
					),
				),
			),
		),
		'cta'   => array(
			'title'  => __( 'Call-to-action', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => 'Your Dream. Your Home. Your Future Built by Jabooda Homes',
					'text'   => 'Explore our current and upcoming developments today!',
					'button' => 'EXPLORE NOW',
					'link'   => '/portfolio/',
				)
			),
		),
	);
}
