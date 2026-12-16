<?php
/**
 * Blogs page (isBlogPage) fields + defaults from the design.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Schema.
 *
 * @return array
 */
function jb_blog_schema() {
	return array(
		'hero'       => array(
			'title'  => __( 'Hero', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Background image', 'jabooda' ),
					'default' => 'asset:blog-hero.jpg',
				),
				array(
					'id'      => 'title',
					'type'    => 'textarea',
					'rows'    => 2,
					'label'   => __( 'Title', 'jabooda' ),
					'default' => "Navigating the Evolving Housing Landscape\nKey Updates and Insights",
				),
				array(
					'id'      => 'date',
					'type'    => 'text',
					'label'   => __( 'Date line', 'jabooda' ),
					'default' => 'March 2, 2025',
				),
				array(
					'id'      => 'text',
					'type'    => 'richtext',
					'rows'    => 4,
					'label'   => __( 'Intro', 'jabooda' ),
					'default' => 'The housing market in the United States, particularly in the Pacific Northwest, is experiencing significant changes influenced by economic shifts, legislative actions, and market dynamics. Staying informed is crucial for homeowners, prospective buyers, and industry professionals. Here\'s an overview of recent developments affecting the housing sector:',
				),
			),
		),
		'posts'      => array(
			'title'  => __( 'Posts by category', 'jabooda' ),
			'desc'   => __( 'Posts come from Posts. Leave the list empty to show every category that has posts.', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'per_group',
					'type'    => 'number',
					'label'   => __( 'Posts per category', 'jabooda' ),
					'default' => '2',
				),
				array(
					'id'      => 'link_label',
					'type'    => 'text',
					'label'   => __( 'Link label', 'jabooda' ),
					'default' => 'View more details',
				),
				array(
					'id'          => 'groups',
					'type'        => 'repeater',
					'label'       => __( 'Categories to show (in this order)', 'jabooda' ),
					'add_label'   => __( 'Add category', 'jabooda' ),
					'title_field' => 'title',
					'fields'      => array(
						array(
							'id'         => 'category',
							'type'       => 'select',
							'label'      => __( 'Category', 'jabooda' ),
							'options_cb' => 'jb_category_options',
						),
						array(
							'id'    => 'title',
							'type'  => 'text',
							'label' => __( 'Heading (optional, defaults to the category name)', 'jabooda' ),
						),
					),
					'default'     => array(),
				),
			),
		),
		'conclusion' => array(
			'title'  => __( 'Conclusion', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Conclusion',
				),
				array(
					'id'      => 'text',
					'type'    => 'html',
					'label'   => __( 'Text', 'jabooda' ),
					'default' => "The housing market continues to evolve amid economic pressures and legislative efforts. For those navigating this landscape, staying informed about interest rates, local market conditions, and new policies is essential. Whether you're considering buying, selling, or investing, understanding these dynamics will help you make informed decisions in a complex market.\n\n<em>For personalized guidance and the latest updates, consider consulting with real estate professionals and financial advisors familiar with the Pacific Northwest housing market.</em>",
				),
				array(
					'id'      => 'image',
					'type'    => 'image',
					'label'   => __( 'Image', 'jabooda' ),
					'default' => 'asset:blog-conclusion.jpg',
				),
			),
		),
		'news'       => array(
			'title'  => __( 'Recent developments', 'jabooda' ),
			'fields' => array(
				jb_field_enabled(),
				array(
					'id'      => 'title',
					'type'    => 'text',
					'label'   => __( 'Heading', 'jabooda' ),
					'default' => 'Recent Developments Impacting the U.S. Housing Market',
				),
				array(
					'id'          => 'items',
					'type'        => 'repeater',
					'label'       => __( 'News links', 'jabooda' ),
					'add_label'   => __( 'Add news', 'jabooda' ),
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
							'id'    => 'url',
							'type'  => 'url',
							'label' => __( 'Article URL (opens in a new tab)', 'jabooda' ),
						),
					),
					'default'     => array(
						array(
							'image' => 'asset:blog-news-1.jpg',
							'title' => 'Trump Campaigned on Lowering Housing Prices. His Policies Could Push Them Up',
							'url'   => 'https://www.barrons.com/articles/trump-house-prices-tariffs-deportations-fe89d86d',
						),
						array(
							'image' => 'asset:blog-news-2.jpg',
							'title' => 'State helps hundreds of homebuyers cross a racial barrier',
							'url'   => '',
						),
						array(
							'image' => 'asset:blog-news-3.jpg',
							'title' => 'US housing to get a bit more affordable this year, but mainly due to lower rates: Reuters Poll',
							'url'   => '',
						),
					),
				),
			),
		),
	);
}

/**
 * Post groups for the Blogs page: [ [ heading, WP_Post[] ], ... ].
 *
 * @param array $d Posts section data.
 * @return array
 */
function jb_blog_groups( $d ) {
	$per    = max( 1, (int) $d['per_group'] );
	$groups = array();
	$rows   = array_filter(
		(array) $d['groups'],
		function ( $r ) {
			return ! empty( $r['category'] );
		}
	);
	if ( $rows ) {
		foreach ( $rows as $r ) {
			$cat = get_category_by_slug( $r['category'] );
			if ( $cat ) {
				$groups[] = array( $r['title'] ? $r['title'] : $cat->name, $cat );
			}
		}
	} else {
		foreach ( get_categories( array( 'hide_empty' => true ) ) as $cat ) {
			if ( 'uncategorized' === $cat->slug && count( get_categories( array( 'hide_empty' => true ) ) ) > 1 ) {
				continue;
			}
			$groups[] = array( $cat->name, $cat );
		}
	}
	$out = array();
	foreach ( $groups as $g ) {
		$posts = get_posts(
			array(
				'post_type'        => 'post',
				'posts_per_page'   => $per,
				'cat'              => $g[1]->term_id,
				'suppress_filters' => false,
			)
		);
		if ( $posts ) {
			$out[] = array( $g[0], $posts, get_category_link( $g[1] ) );
		}
	}
	return $out;
}
