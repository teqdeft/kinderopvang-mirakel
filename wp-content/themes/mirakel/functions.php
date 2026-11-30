<?php
/**
 * Mirakel Kinderopvang theme.
 *
 * Structure
 *   templates/<key>.php        page content (generated from the HTML site, see CONVERTING.md)
 *   templates/site-header.php  vacancy ticker + site header
 *   templates/site-footer.php  site footer
 *   page-templates/<key>.php   thin WordPress page templates that load templates/<key>.php
 *   inc/                       theme code (page registry, helpers, assets, setup)
 *   assets/                    the site's CSS, JS, images and SVGs (same files as the HTML site)
 */

defined( 'ABSPATH' ) || exit;

define( 'MIRAKEL_VERSION', '1.1.0' );
define( 'MIRAKEL_DIR', get_template_directory() );
define( 'MIRAKEL_URI', get_template_directory_uri() );

require MIRAKEL_DIR . '/inc/templates.php';
require MIRAKEL_DIR . '/inc/helpers.php';
require MIRAKEL_DIR . '/inc/assets.php';
require MIRAKEL_DIR . '/inc/importer.php';

/**
 * Theme setup.
 */
function mirakel_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Hoofdmenu', 'mirakel' ) ) );
}
add_action( 'after_setup_theme', 'mirakel_setup' );
