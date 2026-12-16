<?php
/**
 * Homepage ("isHomePage" template) field schema with the design's content as defaults.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared "Show this section" checkbox.
 *
 * @return array
 */
function jb_field_enabled() {
	return array(
		'id'      => 'enabled',
		'type'    => 'checkbox',
		'label'   => __( 'Show this section', 'jabooda' ),
		'default' => '1',
	);
}

/**
 * Homepage schema.
 *
 * @return array
 */
function jb_home_schema() {
	return array(
		'hero'      => array(
			'title'  => __( 'Hero banner', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Background image (desktop)', 'jabooda' ),
					'default' => 'asset:hero.jpg',
					'desc'    => __( 'Recommended 1920×1050 px or larger.', 'jabooda' ),
				),
				array(
					'id'      => 'image_mobile',
					'type'    => 'image',
					'label'   => __( 'Background image (mobile)', 'jabooda' ),
					'default' => 'asset:hero-mobile.jpg',
					'desc'    => __( 'Recommended 860×610 px.', 'jabooda' ),
				),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Title (desktop)', 'jabooda' ),
					'default' => 'Jabooda Inc. Building the Future',
				),
				array(
					'id'      => 'title_mobile',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Title (mobile)', 'jabooda' ),
					'default' => "Jabooda Inc.\nBuilding the Future of Washington",
					'desc'    => __( 'Leave empty to use the desktop title.', 'jabooda' ),
				),
			),
		),

		'intro'     => array(
			'title'  => __( 'Vision & Mission', 'jabooda' ),
			'desc'   => __( 'On desktop the "More text" is hidden behind the Expand button; on mobile all text is shown.', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'          => 'blocks',
					'type'        => 'repeater',
					'label'       => __( 'Text blocks', 'jabooda' ),
					'add_label'   => __( 'Add block', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Heading', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'richtext',
							'label' => __( 'Intro text', 'jabooda' ),
						),
						array(
							'id'    => 'more',
							'type'  => 'richtext',
							'rows'  => 5,
							'label' => __( 'More text (revealed by Expand)', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'title' => 'A Vision for Innovation, Growth & Community Impact',
							'text'  => '<strong>Jabooda Inc.</strong> is more than just a real estate developer and builder - we are visionaries shaping the urban landscape of Washington State.',
							'more'  => 'With a legacy of excellence and a commitment to quality, we create vibrant communities that blend modern design, sustainability, and functionality. Our developments are not just structures; they are homes, workplaces, and spaces where people thrive.',
						),
						array(
							'title' => 'Our Mission: A Home for Every Family',
							'text'  => 'At Jabooda, we believe in building more than just properties—we build opportunities, dreams, and a future where every family has a place to call home.',
							'more'  => "Our expertise spans across a diverse portfolio of residential, commercial, and mixed-use developments, all designed with exceptional craftsmanship and forward-thinking innovation.\n\nFrom luxury townhomes and single-family residences to large-scale apartment complexes and mixed-use developments, our projects are built to enhance communities and elevate lifestyles. Each project is crafted with meticulous attention to detail, integrating sustainable design principles and state-of-the-art technologies to create long-lasting value.",
						),
					),
				),
				array(
					'id'    => 'gallery_heading',
					'type'  => 'heading',
					'label' => __( 'Photo collage', 'jabooda' ),
				),
				array(
					'id'      => 'image_1',
					'type'    => 'image',
					'label'   => __( 'Tall photo (left, 208×320)', 'jabooda' ),
					'default' => 'asset:vision-1.jpg',
				),
				array(
					'id'      => 'image_2',
					'type'    => 'image',
					'label'   => __( 'Top-right photo (227×267)', 'jabooda' ),
					'default' => 'asset:vision-2.jpg',
				),
				array(
					'id'      => 'image_3',
					'type'    => 'image',
					'label'   => __( 'Bottom-right photo (227×177)', 'jabooda' ),
					'default' => 'asset:vision-3.jpg',
				),
			),
		),

		'legacy'    => array(
			'title'  => __( 'Legacy of Excellence', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image (454×382)', 'jabooda' ),
					'default' => 'asset:legacy.jpg',
				),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'A Legacy of Excellence',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'With over a decade of experience in real estate development, construction, and general contracting, Jabooda has established itself as a trusted name in Washington’s real estate industry.',
				),
				array(
					'id'      => 'more',
					'type'    => 'richtext',
					'label'   => __( 'Extra text (mobile only)', 'jabooda' ),
					'default' => 'Our success is built on integrity, quality, and a passion for creating spaces that inspire.',
				),
				array(
					'id'      => 'open_first',
					'type'    => 'checkbox',
					'label'   => __( 'Open the first item by default', 'jabooda' ),
					'default' => '1',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Numbered items', 'jabooda' ),
					'add_label'   => __( 'Add item', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Title', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'richtext',
							'label' => __( 'Description', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'title' => 'Expert-Led Development',
							'text'  => 'We work with the finest architects, engineers, and designers to craft projects that stand the test of time.',
						),
						array(
							'title' => 'Sustainability & Innovation',
							'text'  => 'We incorporate eco-friendly features, energy-efficient solutions, and modern technology to ensure our developments meet the highest environmental standards.',
						),
						array(
							'title' => 'Prime Locations',
							'text'  => 'Our projects are strategically located in Seattle, Tacoma, Bellevue, and beyond, offering unparalleled convenience and connectivity.',
						),
					),
				),
			),
		),

		'portfolio' => array(
			'title'  => __( 'Our Portfolio', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => "Our Portfolio\nShaping Washington’s Skyline",
				),
				array(
					'id'      => 'subtitle',
					'type'    => 'textarea',
					'label'   => __( 'Subtitle', 'jabooda' ),
					'default' => 'Jabooda’s projects range from boutique townhomes to large-scale residential communities and mixed-use commercial developments.',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Portfolio cards', 'jabooda' ),
					'add_label'   => __( 'Add card', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (584×336)', 'jabooda' ),
						),
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Title', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'richtext',
							'rows'  => 4,
							'label' => __( 'Description (revealed by "Read More")', 'jabooda' ),
							'desc'  => __( 'When filled, the button opens this text inside the card (like the live site). Leave empty to make the whole card a link.', 'jabooda' ),
						),
						array(
							'id'    => 'link',
							'type'  => 'url',
							'label' => __( 'Link (used when Description is empty)', 'jabooda' ),
							'desc'  => __( 'Full URL or a path such as /portfolio/', 'jabooda' ),
						),
						array(
							'id'    => 'button',
							'type'  => 'text',
							'label' => __( 'Button label', 'jabooda' ),
							'desc'  => __( 'e.g. "Read More". The open state shows "Read Less".', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'image'  => 'asset:portfolio-1.jpg',
							'title'  => 'Residential Development',
							'link'   => '/portfolio/',
							'button' => 'Expand',
						),
						array(
							'image'  => 'asset:portfolio-2.jpg',
							'title'  => 'Commercial & Mixed-Use Development',
							'link'   => '/portfolio/',
							'button' => 'Expand',
						),
						array(
							'image'  => 'asset:portfolio-3.jpg',
							'title'  => 'Luxury & Custom Homes',
							'link'   => '/portfolio/',
							'button' => 'Expand',
						),
						array(
							'image'  => 'asset:portfolio-4.jpg',
							'title'  => 'Future Developments',
							'link'   => '/portfolio/',
							'button' => 'Expand',
						),
					),
				),
			),
		),

		'why'       => array(
			'title'  => __( 'Why choose Jabooda', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Why choose Jabooda?',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Cards', 'jabooda' ),
					'add_label'   => __( 'Add card', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'icon',
							'type'  => 'image',
							'label' => __( 'Icon (60×60, SVG or PNG)', 'jabooda' ),
						),
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Title', 'jabooda' ),
						),
						array(
							'id'    => 'text',
							'type'  => 'richtext',
							'rows'  => 4,
							'label' => __( 'Text', 'jabooda' ),
							'desc'  => __( 'Long text is cut with "…" in the card; hover/tap shows the full text.', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'icon'  => 'asset:why-1.svg',
							'title' => 'Uncompromising Quality & Design',
							'text'  => 'Our projects are a reflection of our dedication to excellence. We partner with <strong>renowned architects, designers, and engineers</strong> to ensure that every development meets the highest standards of aesthetics, durability, and efficiency.',
						),
						array(
							'icon'  => 'asset:why-2.svg',
							'title' => 'Sustainability & Green Building',
							'text'  => 'As proud supporters of <strong>Build Green, Energy Star, and Master Builders Association</strong>, we integrate <strong>eco-friendly designs, energy-efficient appliances, and green building materials</strong> into our projects. We believe in <strong>sustainable growth that benefits both residents and the environment.</strong>',
						),
						array(
							'icon'  => 'asset:why-3.svg',
							'title' => 'Strategic Locations & Smart Investments',
							'text'  => 'Jabooda carefully selects <strong>high-value, strategically positioned properties</strong> to ensure that our developments offer <strong>exceptional livability, accessibility, and long-term investment potential.</strong>',
						),
						array(
							'icon'  => 'asset:why-4.svg',
							'title' => 'Commitment to Community & Giving Back',
							'text'  => 'Beyond real estate, Jabooda is <strong>deeply rooted in community impact</strong>. We take pride in our contributions to <strong>local charities, affordable housing initiatives, and international humanitarian efforts.</strong> From supporting underprivileged families to funding infrastructure projects in Vietnam, we believe in <strong>building a future that benefits generations to come.</strong>',
						),
					),
				),
			),
		),

		'projects'  => array(
			'title'  => __( 'Explore Projects', 'jabooda' ),
			'desc'   => sprintf(
				/* translators: 1: Projects admin URL, 2: Project tabs admin URL */
				__( 'Projects come from <a href="%1$s">Projects</a>; each <a href="%2$s">Project tab</a> becomes a tab. Until you add projects, the design’s sample cards are shown.', 'jabooda' ),
				esc_url( admin_url( 'edit.php?post_type=jb_project' ) ),
				esc_url( admin_url( 'edit-tags.php?taxonomy=jb_project_status&post_type=jb_project' ) )
			),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Explore Jabooda’s Projects',
				),
				array(
					'id'      => 'per_tab',
					'type'    => 'number',
					'label'   => __( 'Projects per tab', 'jabooda' ),
					'default' => '6',
				),
			),
		),

		'contact'   => array(
			'title'  => __( 'Contact call-to-action', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'text',
					'type'    => 'text',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'For more details on available properties or upcoming projects',
				),
				array(
					'id'      => 'button',
					'type'    => 'text',
					'label'   => __( 'Button label', 'jabooda' ),
					'default' => 'Contact us today',
				),
				array(
					'id'      => 'link',
					'type'    => 'url',
					'label'   => __( 'Button link', 'jabooda' ),
					'default' => '/contact-us/',
				),
			),
		),

		'partner'   => array(
			'title'  => __( 'Partner with us', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Are you a homebuyer, investor, business owner, or real estate professional looking to collaborate on groundbreaking projects?',
				),
				array(
					'id'      => 'text',
					'type'    => 'textarea',
					'label'   => __( 'Text (mobile only)', 'jabooda' ),
					'default' => 'Jabooda welcomes partnerships with like-minded individuals and organizations to create exceptional real estate developments that redefine urban living.',
				),
				array(
					'id'      => 'button',
					'type'    => 'text',
					'label'   => __( 'Button label', 'jabooda' ),
					'default' => 'PARTNER WITH US',
				),
				array(
					'id'      => 'link',
					'type'    => 'url',
					'label'   => __( 'Button link', 'jabooda' ),
					'default' => '/contact-us/',
				),
			),
		),
	);
}

/**
 * Homepage data for a page, merged with defaults.
 *
 * @param int $post_id Page ID.
 * @return array
 */
function jb_home_data( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return jb_fields_merge( jb_home_schema(), get_post_meta( $post_id, '_jb_home', true ) );
}

/**
 * Resolve a link field: paths starting with "/" are made relative to the site URL.
 *
 * @param string $url URL or path.
 * @return string
 */
function jb_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}
