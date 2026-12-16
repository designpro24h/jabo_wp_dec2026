<?php
/**
 * Press page (isPressPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_press_schema() {
	return array(
		'hero'         => array(
			'title'  => __( 'Hero', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Title', 'jabooda' ),
					'default' => 'Jabooda Homes in the Spotlight',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'At <strong>Jabooda Homes</strong>, our dedication to innovation, quality craftsmanship, and community impact has garnered recognition from <strong>leading publications, social media platforms, and industry experts</strong>.',
				),
				array(
					'id'      => 'more',
					'type'    => 'richtext',
					'label'   => __( 'Extra text (mobile only)', 'jabooda' ),
					'default' => 'From press features and interviews to glowing client reviews and media highlights, we take pride in sharing our journey with you.',
				),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image / video cover (994×536)', 'jabooda' ),
					'default' => 'asset:press-hero.jpg',
				),
				array(
					'id'    => 'video',
					'type'  => 'url',
					'label' => __( 'Video URL (YouTube or Vimeo)', 'jabooda' ),
					'desc'  => __( 'When set, a play button opens the video in a popup.', 'jabooda' ),
				),
			),
		),
		'featured'     => array(
			'title'  => __( 'Featured in the press', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Featured in the Press',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'From <strong>press features and interviews to glowing client reviews and media highlights</strong>, we take pride in sharing our journey with you.',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Articles', 'jabooda' ),
					'add_label'   => __( 'Add article', 'jabooda' ),
					'title_field' => 'source',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (220×250)', 'jabooda' ),
						),
						array(
							'id'    => 'source',
							'type'  => 'text',
							'label' => __( 'Publication', 'jabooda' ),
						),
						array(
							'id'    => 'headline',
							'type'  => 'text',
							'label' => __( 'Headline', 'jabooda' ),
						),
						array(
							'id'    => 'link_label',
							'type'  => 'text',
							'label' => __( 'Link label', 'jabooda' ),
						),
						array(
							'id'    => 'url',
							'type'  => 'url',
							'label' => __( 'Article URL', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'image'      => 'asset:press-1.jpg',
							'source'     => 'The News Tribune',
							'headline'   => 'Spotlight on the Apollo Heights Apartment – A Vision for Tacoma’s Future',
							'link_label' => 'Read the full article',
							'url'        => '#',
						),
						array(
							'image'      => 'asset:press-2.jpg',
							'source'     => 'Seattle Real Estate Insider',
							'headline'   => 'Jabooda\'s Expansion into Mixed-Use Developments & Urban Housing Growth',
							'link_label' => 'More detail',
							'url'        => '#',
						),
						array(
							'image'      => 'asset:press-3.jpg',
							'source'     => 'Puget Sound Business Journal',
							'headline'   => 'Jabooda Homes: A Leader in Sustainable Real Estate Development',
							'link_label' => 'More detail',
							'url'        => '#',
						),
						array(
							'image'      => 'asset:press-4.jpg',
							'source'     => 'Northwest Housing Market Report',
							'headline'   => 'How Jabooda Homes is Transforming Affordable Homeownership in Washington',
							'link_label' => 'More detail',
							'url'        => '#',
						),
					),
				),
			),
		),
		'interviews'   => array(
			'title'  => __( 'Interviews & features', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'background',
					'type'    => 'image',
					'label'   => __( 'Background image', 'jabooda' ),
					'default' => 'asset:press-interviews-bg.jpg',
				),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Exclusive Interviews & Features',
				),
				array(
					'id'      => 'text',
					'type'    => 'text',
					'label'   => __( 'Subheading', 'jabooda' ),
					'default' => 'YouTube & Social Media Spotlights',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Videos / features', 'jabooda' ),
					'add_label'   => __( 'Add item', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (379×230)', 'jabooda' ),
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
						array(
							'id'    => 'url',
							'type'  => 'url',
							'label' => __( 'Link (YouTube, social post…)', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'image' => 'asset:press-int-1.jpg',
							'title' => 'Behind the Build: The Vision of Jabooda Homes',
							'text'  => 'An exclusive interview with our Founder, sharing insights on real estate, construction, and urban development.',
							'url'   => '#',
						),
						array(
							'image' => 'asset:press-int-2.jpg',
							'title' => 'Seattle’s Future: A Conversation with Jabooda’s CEO',
							'text'  => 'Discussing upcoming projects, homeownership trends, and sustainability in the industry',
							'url'   => '#',
						),
						array(
							'image' => 'asset:press-int-3.jpg',
							'title' => 'Jabooda Homes: Changing the Landscape of Affordable Housing',
							'text'  => 'Highlighting our latest developments and community initiatives.',
							'url'   => '#',
						),
					),
				),
			),
		),
		'testimonials' => array(
			'title'  => __( 'Testimonials', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'What People Are Saying',
				),
				array(
					'id'      => 'text',
					'type'    => 'text',
					'label'   => __( 'Subheading', 'jabooda' ),
					'default' => 'Client Reviews & Testimonials',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Reviews', 'jabooda' ),
					'add_label'   => __( 'Add review', 'jabooda' ),
					'title_field' => 'name',
					'fields'      => array(
						array(
							'id'    => 'headline',
							'type'  => 'text',
							'label' => __( 'Headline', 'jabooda' ),
						),
						array(
							'id'    => 'quote',
							'type'  => 'textarea',
							'label' => __( 'Review', 'jabooda' ),
						),
						array(
							'id'    => 'name',
							'type'  => 'text',
							'label' => __( 'Name', 'jabooda' ),
						),
						array(
							'id'    => 'place',
							'type'  => 'text',
							'label' => __( 'Location', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'headline' => 'A seamless home-buying experience!',
							'quote'    => 'Jabooda Homes made our dream a reality. The attention to detail in our new townhome is incredible!',
							'name'     => 'Lisa & Mark T.',
							'place'    => 'Seattle',
						),
						array(
							'headline' => 'Top-tier quality and service!',
							'quote'    => 'From construction to closing, Jabooda Homes provided an outstanding experience. Highly recommended!',
							'name'     => 'David R.',
							'place'    => 'Tacoma',
						),
						array(
							'headline' => 'Innovative, sustainable, and community-focused.',
							'quote'    => 'Jabooda Homes isn\'t just building homes; they’re building the future of Seattle!',
							'name'     => 'Megan L.',
							'place'    => 'Columbia City',
						),
					),
				),
			),
		),
		'cta'          => array(
			'title'  => __( 'Share your experience', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => 'Have you worked with Jabooda Homes? Share your experience!',
					'text'   => 'Send your review to <a href="mailto:info@jabooda.com"><em>info@jabooda.com</em></a> or leave us a message on Facebook & Google Reviews!',
					'button' => 'SEND EMAIL',
					'link'   => 'mailto:info@jabooda.com',
				)
			),
		),
		'media'        => array(
			'title'  => __( 'Media inquiry', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Have a Media Inquiry?',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'For <strong>press releases, media collaborations, and interview requests</strong>, please contact:',
				),
				array(
					'id'      => 'contact',
					'type'    => 'richtext',
					'label'   => __( 'Contact lines', 'jabooda' ),
					'default' => "📧 Email: <a href=\"mailto:info@jabooda.com\">info@jabooda.com</a>\n📞 Phone: <a href=\"tel:+12069096908\">+1 (206) 909-6908</a>",
				),
				array(
					'id'      => 'subtitle',
					'type'    => 'text',
					'label'   => __( 'Sub heading', 'jabooda' ),
					'default' => 'Let’s Build the Future Together!',
				),
				array(
					'id'      => 'subtext',
					'type'    => 'richtext',
					'label'   => __( 'Sub text', 'jabooda' ),
					'default' => 'Stay connected with <strong>Jabooda Homes</strong> for the latest updates on real estate trends, development projects, and exclusive insights!',
				),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image (with decoration)', 'jabooda' ),
					'default' => 'asset:press-media.png',
				),
			),
		),
	);
}
