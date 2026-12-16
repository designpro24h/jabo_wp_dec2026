<?php
/**
 * One-click setup: homepage with the isHomePage template, project tabs,
 * sample projects and the primary menu.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sample projects from the design.
 *
 * @return array
 */
function jb_demo_projects() {
	return array(
		array( 'North Beacon Hill', 'project-1.jpg' ),
		array( 'Judkins Park', 'project-2.jpg' ),
		array( 'West Seattle', 'project-3.jpg' ),
		array( 'Tacoma', 'project-4.jpg' ),
		array( 'Judkins Park', 'project-4.jpg' ),
		array( 'Columbia City Townhomes', 'project-6.jpg' ),
	);
}

/**
 * Default project tabs.
 *
 * @return array
 */
function jb_demo_tabs() {
	return array( 'Current Developments', 'Upcoming Projects', 'Available Listings', 'Leasing Opportunities Available', 'Past Projects' );
}

/**
 * Inner pages: slug => [ title, template ].
 *
 * @return array
 */
function jb_demo_pages() {
	return array(
		'about-us'   => array( 'About us', 'page-templates/template-about.php' ),
		'portfolio'  => array( 'Portfolio', 'page-templates/template-portfolio.php' ),
		'give-back'  => array( 'Give back for change', 'page-templates/template-give-back.php' ),
		'press'      => array( 'Press', 'page-templates/template-press.php' ),
		'blogs'      => array( 'Blogs', 'page-templates/template-blog.php' ),
		'contact-us' => array( 'Contact us', 'page-templates/template-contact.php' ),
	);
}

/**
 * Sample posts from the Blogs design.
 *
 * @return array
 */
function jb_demo_posts() {
	return array(
		array(
			'cat'     => 'National Housing Market Trends',
			'title'   => 'Home Prices',
			'image'   => 'blog-2.jpg',
			'excerpt' => 'In December 2024, U.S. single-family house prices rose by 0.4% from November, marking a 4.7% increase over the year. This trend underscores the persistent demand and limited supply in the housing market.',
		),
		array(
			'cat'     => 'National Housing Market Trends',
			'title'   => 'Interest Rates and Affordability',
			'image'   => 'blog-1.jpg',
			'excerpt' => 'Despite the Federal Reserve\'s monetary easing in 2024, mortgage rates have remained elevated. As of January 2, 2025, 30-year fixed mortgage rates rose to 6.91%, the highest since July 2024. This increase continues to challenge housing affordability nationwide.',
		),
		array(
			'cat'     => 'Pacific Northwest Focus',
			'title'   => 'Washington State Initiatives',
			'image'   => 'blog-3.jpg',
			'excerpt' => 'To address historical disparities in homeownership, Washington state launched the Covenant Homeownership Program, providing down payment assistance to eligible buyers. As of February 2025, the program has facilitated the purchase of 247 homes, distributing $27.5 million.',
		),
		array(
			'cat'     => 'Pacific Northwest Focus',
			'title'   => 'Legislative Developments',
			'image'   => 'blog-4.jpg',
			'excerpt' => 'Lawmakers in the Pacific Northwest introduced the HOPE for Homeownership Act, aiming to deter large institutional investors from purchasing single-family homes. The act proposes a tax penalty of 15% of the home sale price (or $10,000, whichever is greater) to discourage such acquisitions and promote individual homeownership.',
		),
		array(
			'cat'     => 'Local Market Dynamics',
			'title'   => 'Seattle\'s Housing Prices',
			'image'   => 'blog-5.jpg',
			'excerpt' => 'Several factors contribute to high real estate prices in Seattle, including geographical constraints, stringent zoning laws, and high construction costs. Efforts to address these challenges include zoning reforms and sustainable development initiatives.',
		),
		array(
			'cat'     => 'Local Market Dynamics',
			'title'   => 'Mortgage Rates in the Region',
			'image'   => 'blog-6.jpg',
			'excerpt' => 'As of February 13, 2024, 30-year fixed mortgage rates in the Pacific Northwest, including Washington, Oregon, Idaho, and Colorado, ranged from 5.750% to 6.125%, depending on the state and loan specifics. These rates impact both purchasing power and housing demand in the region.',
		),
	);
}

/**
 * Placeholder article body showing every text style of the Blog details design.
 *
 * @return string
 */
function jb_demo_post_content( $img_id = 0 ) {
	$p    = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ullamcorper mattis lorem non. Ultrices praesent amet ipsum justo massa. Eu dolor aliquet risus gravida nunc at feugiat consequat purus. Non massa enim vitae duis mattis. Vel in ultricies vel fringilla.';
	$para = function ( $t ) {
		return "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n\n";
	};
	$h2   = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Header 1</h2>\n<!-- /wp:heading -->\n\n";
	$out  = $para( $p );
	$out .= "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->\n\n";
	$out .= $h2 . $para( $p );
	$out .= "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ullamcorper mattis lorem non. Ultrices praesent amet ipsum justo massa. Eu dolor aliquet risus gravida nunc at feugiat consequat purus.</p>\n<!-- /wp:paragraph --><cite>— John Doe, CEO &amp; Founder</cite></blockquote>\n<!-- /wp:quote -->\n\n";
	$out .= $para( $p );
	$src  = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
	if ( $src ) {
		$out .= '<!-- wp:image {"id":' . (int) $img_id . ',"sizeSlug":"large","linkDestination":"none"} -->' . "\n" . '<figure class="wp-block-image size-large"><img src="' . esc_url( $src ) . '" alt="" class="wp-image-' . (int) $img_id . '"/><figcaption class="wp-element-caption">Non massa enim vitae duis mattis. Vel in <a href="#">ultricies</a> vel fringilla.</figcaption></figure>' . "\n<!-- /wp:image -->\n\n";
	}
	$out .= $h2 . $para( $p );
	$out .= $para( 'Sagittis et eu at elementum, quis in. Proin praesent volutpat egestas sociis sit lorem nunc nunc sit. Eget diam curabitur mi ac. Auctor rutrum lacus malesuada massa ornare et. Vulputate consectetur ac ultrices at diam dui eget fringilla tincidunt. Arcu sit dignissim massa erat cursus vulputate gravida id. Sed quis auctor vulputate hac elementum gravida cursus dis.' );
	$out .= "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\"><!-- wp:list-item -->\n<li>Lectus id duis vitae porttitor enim gravida morbi.</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>Eu turpis posuere semper feugiat volutpat elit, ultrices suspendisse. Auctor vel in vitae placerat.</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>Suspendisse maecenas ac donec scelerisque diam sed est duis purus.</li>\n<!-- /wp:list-item --></ol>\n<!-- /wp:list -->\n\n";
	$out .= $para( 'Vestibulum placerat magna nulla, sit amet venenatis sapien consequat ut. Cras pulvinar, lorem tristique pharetra finibus, dui erat finibus orci, a vehicula arcu sapien id metus. Quisque quis lorem a sem porttitor feugiat. Etiam quis congue est. Donec fermentum ac libero a pretium. Nulla nisl sem, euismod ut eros vitae, egestas scelerisque enim. <a href="#">Vivamus id pharetra massa</a>. Nulla aliquet erat elit, a gravida dui efficitur vel. Sed pulvinar diam sed neque ullamcorper semper. Nulla elementum arcu lacus, quis porta nisl posuere varius. Quisque tempus libero sed urna posuere hendrerit.' );
	return rtrim( $out ) . "\n";
}

/**
 * Content of sample posts created by an earlier theme version (used to refresh them).
 *
 * @return string
 */
function jb_demo_post_content_v1() {
	$p = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ullamcorper mattis lorem non. Ultrices praesent amet ipsum justo massa. Eu dolor aliquet risus gravida nunc at feugiat consequat purus. Non massa enim vitae duis mattis. Vel in ultricies vel fringilla.';
	return "<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:separator -->\n<hr class=\"wp-block-separator\"/>\n<!-- /wp:separator -->\n\n<!-- wp:heading -->\n<h2>Header 1</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec ullamcorper mattis lorem non. Ultrices praesent amet ipsum justo massa. Eu dolor aliquet risus gravida nunc at feugiat consequat purus.</p><cite>— John Doe, CEO &amp; Founder</cite></blockquote>\n<!-- /wp:quote -->\n\n<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>Header 1</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:list {\"ordered\":true} -->\n<ol><li>Lectus id duis vitae porttitor enim gravida morbi.</li><li>Eu turpis posuere semper feugiat volutpat elit, ultrices suspendisse. Auctor vel in vitae placerat.</li><li>Suspendisse maecenas ac donec scelerisque diam sed est duis purus.</li></ol>\n<!-- /wp:list -->\n\n<!-- wp:paragraph -->\n<p>Vestibulum placerat magna nulla, sit amet venenatis sapien consequat ut. Cras pulvinar, lorem tristique pharetra finibus, dui erat finibus orci, a vehicula arcu sapien id metus. <a href=\"#\">Vivamus id pharetra massa</a>. Nulla aliquet erat elit, a gravida dui efficitur vel.</p>\n<!-- /wp:paragraph -->";
}

/**
 * Import a bundled theme image into the media library (once).
 *
 * @param string $file File name inside assets/images.
 * @return int Attachment ID or 0.
 */
function jb_import_theme_image( $file ) {
	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'meta_key'       => '_jb_theme_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	$src = JB_DIR . '/assets/images/' . $file;
	if ( ! file_exists( $src ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	copy( $src, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'jabooda-' . $file,
			'tmp_name' => $tmp,
		),
		0
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_jb_theme_asset', $file );
	return (int) $id;
}

/**
 * Handle the setup form.
 */
add_action(
	'admin_post_jb_demo_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'jabooda' ) );
		}
		check_admin_referer( 'jb_demo_import' );

		$opts = isset( $_POST['jb_do'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['jb_do'] ) ) : array();
		$log  = array();

		// 1. Project tabs + sample projects (a tab only gets samples while it is empty).
		if ( in_array( 'projects', $opts, true ) ) {
			$samples = array(
				'Current Developments' => jb_demo_projects(),
				'Upcoming Projects'    => jb_portfolio_samples( 'future' ),
				'Past Projects'        => jb_portfolio_samples( 'past' ),
			);
			foreach ( jb_demo_tabs() as $i => $name ) {
				$term = term_exists( $name, 'jb_project_status' );
				if ( ! $term ) {
					$term = wp_insert_term( $name, 'jb_project_status' );
					if ( is_wp_error( $term ) ) {
						continue;
					}
					update_term_meta( $term['term_id'], 'jb_order', $i + 1 );
					if ( 'Past Projects' === $name ) {
						update_term_meta( $term['term_id'], 'jb_hide_home', '1' );
					}
					$log[] = sprintf( 'Created project tab "%s".', $name );
				}
				$term_id = (int) $term['term_id'];
				if ( empty( $samples[ $name ] ) ) {
					continue;
				}
				$has = get_posts(
					array(
						'post_type'      => 'jb_project',
						'post_status'    => 'any',
						'posts_per_page' => 1,
						'fields'         => 'ids',
						'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
							array(
								'taxonomy' => 'jb_project_status',
								'terms'    => $term_id,
							),
						),
					)
				);
				if ( $has ) {
					continue;
				}
				foreach ( $samples[ $name ] as $k => $p ) {
					$pid = wp_insert_post(
						array(
							'post_type'   => 'jb_project',
							'post_status' => 'publish',
							'post_title'  => $p[0],
							'menu_order'  => $k,
						)
					);
					if ( $pid && ! is_wp_error( $pid ) ) {
						wp_set_object_terms( $pid, array( $term_id ), 'jb_project_status' );
						$img = jb_import_theme_image( str_replace( 'asset:', '', $p[1] ) );
						if ( $img ) {
							set_post_thumbnail( $pid, $img );
						}
					}
				}
				$log[] = sprintf( 'Added %1$d sample projects to "%2$s".', count( $samples[ $name ] ), $name );
			}
		}

		// 2. Inner pages with their templates.
		if ( in_array( 'pages', $opts, true ) ) {
			foreach ( jb_demo_pages() as $slug => $info ) {
				$page = get_page_by_path( $slug );
				if ( $page ) {
					$pid = $page->ID;
				} else {
					$pid = wp_insert_post(
						array(
							'post_type'   => 'page',
							'post_status' => 'publish',
							'post_title'  => $info[0],
							'post_name'   => $slug,
						)
					);
				}
				if ( $pid && ! is_wp_error( $pid ) ) {
					update_post_meta( $pid, '_wp_page_template', $info[1] );
					$log[] = sprintf( 'Page "%1$s" (/%2$s/) uses the %3$s template.', get_the_title( $pid ), $slug, jb_page_templates()[ $info[1] ][0] );
				}
			}
		}

		// 3. Sample blog posts (only when the site has no real posts yet).
		if ( in_array( 'posts', $opts, true ) ) {
			$real = get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'posts_per_page' => 2,
					'fields'         => 'ids',
				)
			);
			$only_hello = 1 === count( $real ) && 'hello-world' === get_post_field( 'post_name', $real[0] );
			if ( $real && ! $only_hello ) {
				// Refresh sample posts made by an earlier version that were never edited.
				$refreshed = 0;
				$v1        = jb_demo_post_content_v1();
				foreach ( get_posts( array( 'post_type' => 'post', 'posts_per_page' => 50, 'post_status' => 'any' ) ) as $old ) {
					if ( trim( $old->post_content ) === trim( $v1 ) ) {
						wp_update_post(
							array(
								'ID'             => $old->ID,
								'post_content'   => jb_demo_post_content( (int) get_post_thumbnail_id( $old ) ),
								'comment_status' => 'closed',
							)
						);
						++$refreshed;
					}
				}
				$log[] = $refreshed ? sprintf( 'Updated %d sample posts to the latest sample content.', $refreshed ) : 'Posts already exist — sample posts were not added.';
			} else {
				foreach ( jb_demo_posts() as $k => $post ) {
					$cat = term_exists( $post['cat'], 'category' );
					if ( ! $cat ) {
						$cat = wp_insert_term( $post['cat'], 'category' );
					}
					if ( is_wp_error( $cat ) ) {
						continue;
					}
					$img = jb_import_theme_image( $post['image'] );
					$pid = wp_insert_post(
						array(
							'post_type'     => 'post',
							'post_status'   => 'publish',
							'comment_status' => 'closed',
							'post_title'    => $post['title'],
							'post_excerpt'  => $post['excerpt'],
							'post_content'  => jb_demo_post_content( $img ),
							'post_category' => array( (int) $cat['term_id'] ),
							'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $k * HOUR_IN_SECONDS ),
						)
					);
					if ( $pid && ! is_wp_error( $pid ) ) {
						if ( $img ) {
							set_post_thumbnail( $pid, $img );
						}
					}
				}
				$log[] = sprintf( 'Created %d sample posts in 3 categories.', count( jb_demo_posts() ) );
			}
		}

		// 4. Homepage.
		if ( in_array( 'home', $opts, true ) ) {
			$home_id = (int) get_option( 'page_on_front' );
			if ( ! $home_id || 'page' !== get_option( 'show_on_front' ) ) {
				$page    = get_page_by_path( 'home' );
				$home_id = $page ? $page->ID : 0;
			}
			if ( ! $home_id ) {
				$home_id = wp_insert_post(
					array(
						'post_type'   => 'page',
						'post_status' => 'publish',
						'post_title'  => 'Home',
						'post_name'   => 'home',
					)
				);
				$log[] = 'Created page "Home".';
			}
			if ( $home_id && ! is_wp_error( $home_id ) ) {
				update_post_meta( $home_id, '_wp_page_template', JB_HOME_TEMPLATE );
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $home_id );
				$log[] = sprintf( 'Page "%s" now uses the isHomePage template and is the front page.', get_the_title( $home_id ) );
			}
		}

		// 5. Primary menu.
		if ( in_array( 'menu', $opts, true ) ) {
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			if ( empty( $locations['primary'] ) ) {
				$menu_name = 'Jabooda Primary';
				$menu      = wp_get_nav_menu_object( $menu_name );
				$menu_id   = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
				if ( ! is_wp_error( $menu_id ) ) {
					if ( ! $menu ) {
						foreach ( jb_default_menu_items() as $slug => $label ) {
							$page = 'home' === $slug ? null : get_page_by_path( $slug );
							$item = array(
								'menu-item-title'  => $label,
								'menu-item-status' => 'publish',
							);
							if ( 'home' === $slug ) {
								$item['menu-item-type'] = 'custom';
								$item['menu-item-url']  = home_url( '/' );
							} elseif ( $page ) {
								$item['menu-item-type']      = 'post_type';
								$item['menu-item-object']    = 'page';
								$item['menu-item-object-id'] = $page->ID;
							} else {
								$item['menu-item-type'] = 'custom';
								$item['menu-item-url']  = home_url( '/' . $slug . '/' );
							}
							wp_update_nav_menu_item( $menu_id, 0, $item );
						}
					}
					$locations['primary'] = $menu_id;
					set_theme_mod( 'nav_menu_locations', $locations );
					$log[] = 'Assigned menu "Jabooda Primary" to the header.';
				}
			} else {
				$log[] = 'A header menu is already assigned — left unchanged.';
			}
		}

		set_transient( 'jb_import_log', $log, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=jabooda-settings&tab=import&done=1' ) );
		exit;
	}
);

/**
 * Setup tab UI.
 */
function jb_render_import_tab() {
	$log      = get_transient( 'jb_import_log' );
	$front_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( $log ) {
		delete_transient( 'jb_import_log' );
		echo '<div class="notice notice-success"><ul style="list-style:disc;margin-left:20px">';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
	?>
	<div class="jb-card">
		<h2><?php esc_html_e( 'Quick setup', 'jabooda' ); ?></h2>
		<p><?php esc_html_e( 'Runs once and never overwrites content you already edited. You can also do each step by hand:', 'jabooda' ); ?></p>
		<ol>
			<li><?php esc_html_e( 'Pages → edit your Home page → Page Attributes → Template: "isHomePage" → Update.', 'jabooda' ); ?></li>
			<li><?php esc_html_e( 'Settings → Reading → "Your homepage displays: A static page" → Homepage: Home.', 'jabooda' ); ?></li>
			<li><?php esc_html_e( 'Edit the homepage sections in the "Homepage content" box under the editor.', 'jabooda' ); ?></li>
		</ol>
		<p>
			<?php
			if ( $front_id ) {
				printf(
					/* translators: %s: page title */
					esc_html__( 'Current front page: %s', 'jabooda' ),
					'<a href="' . esc_url( get_edit_post_link( $front_id ) ) . '">' . esc_html( get_the_title( $front_id ) ) . '</a>'
				);
				echo ' — ' . ( JB_HOME_TEMPLATE === get_page_template_slug( $front_id ) ? '<strong style="color:#00a32a">isHomePage ✓</strong>' : esc_html__( 'not using isHomePage yet', 'jabooda' ) );
			} else {
				esc_html_e( 'No static front page is set yet.', 'jabooda' );
			}
			?>
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="jb_demo_import">
			<?php wp_nonce_field( 'jb_demo_import' ); ?>
			<p><label><input type="checkbox" name="jb_do[]" value="home" checked> <?php esc_html_e( 'Use the "Home" page (or the current front page) with the isHomePage template as the front page', 'jabooda' ); ?></label></p>
			<p><label><input type="checkbox" name="jb_do[]" value="pages" checked> <?php esc_html_e( 'Use the theme templates on the pages About us, Portfolio, Give back, Press, Blogs, Contact us (pages are created when missing; matched by slug: about-us, portfolio, give-back, press, blogs, contact-us)', 'jabooda' ); ?></label></p>
			<p><label><input type="checkbox" name="jb_do[]" value="projects" checked> <?php esc_html_e( 'Create the project tabs (incl. Past Projects) and sample projects for empty tabs', 'jabooda' ); ?></label></p>
			<p><label><input type="checkbox" name="jb_do[]" value="posts" checked> <?php esc_html_e( 'Create 6 sample blog posts in 3 categories (only if the site has no posts yet; unedited sample posts from an earlier version are refreshed)', 'jabooda' ); ?></label></p>
			<p><label><input type="checkbox" name="jb_do[]" value="menu" checked> <?php esc_html_e( 'Create and assign the header menu (only if none is assigned)', 'jabooda' ); ?></label></p>
			<?php submit_button( __( 'Run setup', 'jabooda' ), 'primary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}
