<?php
/**
 * Styles, scripts, document titles.
 *
 * Shared on every page: assets/css/mirakel.css, assets/css/wp.css, assets/js/mirakel.js.
 * Per page (when the file exists): assets/css/pages/<key>.css and assets/js/pages/<key>.js.
 */

defined( 'ABSPATH' ) || exit;

function mirakel_assets() {
	wp_enqueue_style( 'mirakel-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,400;1,400&family=Ubuntu:ital,wght@0,700;1,700&display=swap', array(), null );
	wp_enqueue_style( 'mirakel', MIRAKEL_URI . '/assets/css/mirakel.css', array( 'mirakel-fonts' ), MIRAKEL_VERSION );
	wp_enqueue_script( 'mirakel', MIRAKEL_URI . '/assets/js/mirakel.js', array(), MIRAKEL_VERSION, true );

	$key = mirakel_current_key();
	if ( $key && file_exists( MIRAKEL_DIR . "/assets/css/pages/{$key}.css" ) ) {
		wp_enqueue_style( 'mirakel-page', MIRAKEL_URI . "/assets/css/pages/{$key}.css", array( 'mirakel' ), MIRAKEL_VERSION );
	}
	wp_enqueue_style( 'mirakel-wp', MIRAKEL_URI . '/assets/css/wp.css', array( 'mirakel' ), MIRAKEL_VERSION );
	if ( $key && file_exists( MIRAKEL_DIR . "/assets/js/pages/{$key}.js" ) ) {
		wp_enqueue_script( 'mirakel-page', MIRAKEL_URI . "/assets/js/pages/{$key}.js", array( 'mirakel' ), MIRAKEL_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'mirakel_assets' );

/**
 * Favicon: the coloured Mirakel M. A Site Icon set in WordPress (Appearance → Customize) takes precedence.
 */
function mirakel_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" sizes="32x32" type="image/png">' . "\n", esc_url( mirakel_asset( 'img/shared/favicon-32.png' ) ) );
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( mirakel_asset( 'svg/shared/favicon.svg' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( mirakel_asset( 'img/shared/apple-touch-icon.png' ) ) );
}
add_action( 'wp_head', 'mirakel_favicon', 5 );

/**
 * Requests for /favicon.ico get the Mirakel icon instead of WordPress's default W logo.
 */
function mirakel_favicon_ico() {
	if ( ! has_site_icon() ) {
		wp_redirect( mirakel_asset( 'img/shared/favicon-32.png' ) );
		exit;
	}
}
add_action( 'do_faviconico', 'mirakel_favicon_ico' );

/**
 * Preconnect to Google Fonts.
 */
function mirakel_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'mirakel_resource_hints', 10, 2 );

/**
 * Document titles from the HTML site.
 */
function mirakel_document_title( $title ) {
	$key   = mirakel_current_key();
	$pages = mirakel_templates();
	// A location page: its own name and place (the design's title is Bovenkerkerweg's).
	if ( 'location' === $key && is_singular( MIRAKEL_LOCATION_TYPE ) ) {
		$place = function_exists( 'get_field' ) ? (string) get_field( 'loc_plaats' ) : '';
		return get_the_title() . ( $place ? ', ' . $place : '' ) . ' – Kinderopvang Mirakel';
	}
	return ( $key && ! empty( $pages[ $key ]['seo'] ) ) ? $pages[ $key ]['seo'] : $title;
}
add_filter( 'pre_get_document_title', 'mirakel_document_title' );
