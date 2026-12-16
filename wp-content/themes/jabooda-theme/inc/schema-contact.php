<?php
/**
 * Contact page (isContactPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_contact_schema() {
	return array(
		'hero' => array(
			'title'  => __( 'Banner', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Banner image (1440×664)', 'jabooda' ),
					'default' => 'asset:contact-hero.jpg',
				),
			),
		),
		'form' => array(
			'title'  => __( 'Contact form & map', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Let\'s Build Your Future Together',
				),
				array(
					'id'      => 'lead',
					'type'    => 'richtext',
					'label'   => __( 'Lead sentence (mobile only)', 'jabooda' ),
					'default' => 'At Jabooda Homes, we’re here to help you find the perfect home, explore investment opportunities, and bring your real estate visions to life.',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => 'Whether you have questions about <strong>buying, selling, leasing, or development projects</strong>, our team is ready to assist you every step of the way.',
				),
				array(
					'id'      => 'company',
					'type'    => 'text',
					'label'   => __( 'Company name above the form', 'jabooda' ),
					'default' => 'Jabooda Inc.',
				),
				array(
					'id'      => 'info',
					'type'    => 'richtext',
					'rows'    => 4,
					'label'   => __( 'Contact details (mobile only)', 'jabooda' ),
					'default' => "2101 S Grand St, Seattle, WA 98144\n📧 <a href=\"mailto:info@jabooda.com\">info@jabooda.com</a>\n📞 <a href=\"tel:+12069096908\">+1 (206) 909-6908</a> | <a href=\"tel:+12062889527\">(206) 288-9527</a>\n🌐 <a href=\"https://www.jabooda.com\">www.jabooda.com</a>",
				),
				array(
					'id'    => 'shortcode',
					'type'  => 'text',
					'label' => __( 'Form shortcode (optional)', 'jabooda' ),
					'desc'  => __( 'Leave empty to use the built-in form (messages are emailed and listed under Messages). Or paste a Contact Form 7 shortcode.', 'jabooda' ),
				),
				array(
					'id'      => 'recipient',
					'type'    => 'email',
					'label'   => __( 'Send messages to', 'jabooda' ),
					'default' => 'info@jabooda.com',
				),
				array(
					'id'      => 'button',
					'type'    => 'text',
					'label'   => __( 'Button label', 'jabooda' ),
					'default' => 'SUBMIT',
				),
				array(
					'id'      => 'map_address',
					'type'    => 'text',
					'label'   => __( 'Map address', 'jabooda' ),
					'default' => '2101 S Grand St, Seattle, WA 98144',
					'desc'    => __( 'Shown with Google Maps. Leave empty to hide the map.', 'jabooda' ),
				),
			),
		),
		'cta'  => array(
			'title'  => __( 'Call-to-action', 'jabooda' ),
			'fields' => jb_cta_fields(
				array(
					'title'  => "Looking for a Home? Leasing a Commercial Space\nor have questions?",
					'text'   => 'Send us a message or give us a call - we’d love to hear from you!',
					'button' => '',
					'link'   => '',
				)
			),
		),
	);
}
