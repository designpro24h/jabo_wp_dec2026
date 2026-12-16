<?php
/**
 * Jabooda Theme bootstrap.
 *
 * @package Jabooda
 */

defined( 'ABSPATH' ) || exit;

define( 'JB_VERSION', '1.0.0' );
define( 'JB_DIR', get_template_directory() );
define( 'JB_URI', get_template_directory_uri() );

require JB_DIR . '/inc/helpers.php';
require JB_DIR . '/inc/setup.php';
require JB_DIR . '/inc/enqueue.php';
require JB_DIR . '/inc/nav.php';
require JB_DIR . '/inc/fields.php';
require JB_DIR . '/inc/options.php';
require JB_DIR . '/inc/cpt-project.php';
require JB_DIR . '/inc/home-defaults.php';
require JB_DIR . '/inc/page-meta.php';
require JB_DIR . '/inc/components.php';
require JB_DIR . '/inc/schema-about.php';
require JB_DIR . '/inc/schema-portfolio.php';
require JB_DIR . '/inc/schema-give-back.php';
require JB_DIR . '/inc/schema-press.php';
require JB_DIR . '/inc/schema-blog.php';
require JB_DIR . '/inc/schema-contact.php';
require JB_DIR . '/inc/schema-page.php';
require JB_DIR . '/inc/contact-form.php';
require JB_DIR . '/inc/newsletter.php';
require JB_DIR . '/inc/demo-import.php';
