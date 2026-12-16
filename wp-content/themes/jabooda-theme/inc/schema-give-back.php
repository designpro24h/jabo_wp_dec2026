<?php
/**
 * Give back page (isGiveBackPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_giveback_schema() {
	return array(
		'hero'      => array(
			'title'  => __( 'Hero', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Background image', 'jabooda' ),
					'default' => 'asset:gb-hero.jpg',
				),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Title', 'jabooda' ),
					'default' => 'Eco-Friendly Approach',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'At Jabooda, we believe that responsible development goes hand in hand with environmental stewardship.',
				),
			),
		),
		'features'  => array(
			'title'  => __( 'Eco initiatives', 'jabooda' ),
			'desc'   => __( 'Rows alternate image left / right. On desktop the text is shortened with an Expand button.', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Initiatives', 'jabooda' ),
					'add_label'   => __( 'Add initiative', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (584×362)', 'jabooda' ),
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
						),
					),
					'default'     => array(
						array(
							'image' => 'asset:gb-1.jpg',
							'title' => 'Sustainable Construction & Recycling Program',
							'text'  => 'We take pride in <strong>reducing construction waste</strong> by integrating a <strong>comprehensive recycling program</strong> into our building process. By partnering with local sustainability organizations, we ensure that materials such as drywall, concrete, wood, and metal are diverted from landfills and repurposed for new uses, supporting the Green Building movement.',
						),
						array(
							'image' => 'asset:gb-2.jpg',
							'title' => 'Smart Homes & Energy-Efficient Appliances',
							'text'  => "Jabooda homes are designed with <strong>smart technology</strong> and <strong>eco-conscious appliances</strong> that promote energy conservation without compromising performance. Every home is equipped with:\n<ul>\n<li><strong>Energy-efficient HVAC systems</strong> to optimize heating and cooling</li>\n<li><strong>Low-energy lighting</strong> for long-term sustainability</li>\n<li><strong>Smart thermostats &amp; home automation</strong> to reduce power consumption</li>\n<li><strong>Water-saving fixtures</strong> to minimize waste and promote efficiency</li>\n</ul>",
						),
						array(
							'image' => 'asset:gb-3.jpg',
							'title' => 'Efficient Building Design for Reduced Energy Use',
							'text'  => 'A well-designed home doesn’t just look beautiful—it <strong>performs efficiently</strong>. Our homes are constructed with <strong>high-performance insulation, double-pane windows, and advanced ventilation systems</strong> that significantly reduce energy loss and enhance year-round comfort, resulting in lower energy bills for homeowners.',
						),
						array(
							'image' => 'asset:gb-4.jpg',
							'title' => 'Solar Power & Electric Vehicle Charging',
							'text'  => 'As the world shifts towards clean energy solutions, Jabooda is committed to making sustainable living accessible to homeowners. Many of our homes are <strong>solar-ready</strong>, allowing residents to harness renewable energy and reduce reliance on the grid. Additionally, we install <strong>EV charging stations</strong> to support the growing demand for electric vehicles.',
						),
						array(
							'image' => 'asset:gb-5.jpg',
							'title' => 'Reforestation Initiative – The Jabooda Tree Planting Program',
							'text'  => 'We believe in giving back to nature. For every home we build, we commit to <strong>planting 10 trees</strong> to restore green spaces and support environmental conservation. With hundreds of homes completed, our initiative has led to the planting of thousands of trees, making a lasting impact on the Pacific Northwest’s ecosystem.',
						),
					),
				),
			),
		),
		'community' => array(
			'title'  => __( 'Community & giving back', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Commitment to Community & Giving Back',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'Jabooda is deeply rooted in the belief that every action should have a meaningful purpose. Our heritage drives us not only to create homes but also to uplift and support the communities around us.',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'Cards', 'jabooda' ),
					'add_label'   => __( 'Add card', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'    => 'image',
							'type'  => 'image',
							'label' => __( 'Image (584×320)', 'jabooda' ),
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
							'image' => 'asset:gb-community-1.jpg',
							'title' => 'Giving Back Locally & Globally',
							'text'  => "We take pride in initiatives that make a lasting impact, from <strong>providing urgent assistance during crises like the COVID-19 pandemic</strong> to <strong>funding infrastructure projects in Vietnam</strong>, our founder’s home country. Our efforts include:\n<ul>\n<li>Rebuilding homes lost due to natural disasters</li>\n<li>Funding the construction of wells in villages where clean water is a rare commodity</li>\n<li>Supporting local charities, affordable housing programs, and community-based projects</li>\n</ul>",
						),
						array(
							'image' => 'asset:gb-community-2.jpg',
							'title' => 'A Responsibility to Our Communities',
							'text'  => 'As we continue to expand our footprint in real estate development, we also grow our responsibility to foster <strong>stronger, more resilient communities</strong>. Whether through our sustainability initiatives, local outreach, or charitable efforts, we remain committed to <strong>building a future that benefits many generations to come.</strong>',
						),
					),
				),
			),
		),
		'cta'       => array(
			'title'  => __( 'Call-to-action', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => 'Are you a homebuyer, investor, business owner, or real estate professional looking to collaborate on groundbreaking projects?',
					'text'   => 'Jabooda welcomes partnerships with like-minded individuals and organizations to create exceptional real estate developments that redefine urban living.',
					'button' => 'PARTNER WITH US',
					'link'   => '/contact-us/',
				)
			),
		),
	);
}
