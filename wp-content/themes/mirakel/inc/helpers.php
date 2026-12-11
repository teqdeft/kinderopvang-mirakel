<?php
/**
 * Helpers used by the templates: page lookup, links between pages, asset URLs, rendering.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Key of the Mirakel page being shown ("home", "daycare", ...), or '' for anything else.
 */
function mirakel_current_key() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( function_exists( 'mirakel_main_location' ) && is_singular( MIRAKEL_LOCATION_TYPE ) ) {
		return 'location';
	}
	if ( function_exists( 'mirakel_main_vacancy' ) && is_singular( MIRAKEL_VACANCY_TYPE ) ) {
		return 'vacancy';
	}
	if ( is_page() ) {
		$template = get_page_template_slug();
		foreach ( mirakel_templates() as $key => $page ) {
			if ( $page['template'] && $template === $page['template'] ) {
				return $key;
			}
		}
	}
	return '';
}

/**
 * The WordPress page that uses a Mirakel template, or null.
 */
function mirakel_find_page( $key ) {
	if ( 'home' === $key ) {
		$id = (int) get_option( 'page_on_front' );
		return $id ? get_post( $id ) : null;
	}
	// "location" is the main location (Locaties post type) once the locations exist.
	if ( 'location' === $key && function_exists( 'mirakel_main_location' ) && mirakel_main_location() ) {
		return mirakel_main_location();
	}
	// "vacancy" is the main vacancy (Vacatures post type) once the vacancies exist.
	if ( 'vacancy' === $key && function_exists( 'mirakel_main_vacancy' ) && mirakel_main_vacancy() ) {
		return mirakel_main_vacancy();
	}
	$pages = mirakel_templates();
	if ( empty( $pages[ $key ]['template'] ) ) {
		return null;
	}
	$found = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => $pages[ $key ]['template'],
			'number'      => 1,
			'post_status' => 'publish,draft,private',
		)
	);
	return $found ? $found[0] : null;
}

/**
 * URL of a Mirakel page by key, optionally with a #fragment. Follows the page, not its slug.
 */
function mirakel_url( $key, $fragment = '' ) {
	$url = home_url( '/' );
	if ( 'home' !== $key ) {
		$page  = mirakel_find_page( $key );
		$pages = mirakel_templates();
		if ( $page ) {
			$url = get_permalink( $page );
		} elseif ( isset( $pages[ $key ] ) ) {
			$url = home_url( '/' . $pages[ $key ]['slug'] . '/' );
		}
	}
	return $fragment ? $url . '#' . $fragment : $url;
}

/**
 * Prints aria-current="page" when one of $keys is the page being shown (header nav).
 */
function mirakel_current( $keys ) {
	if ( in_array( mirakel_current_key(), (array) $keys, true ) ) {
		echo ' aria-current="page"';
	}
}

/**
 * URL of a file in the theme's assets folder, e.g. mirakel_asset( 'img/home/hero.jpg' ).
 */
function mirakel_asset( $path ) {
	return MIRAKEL_URI . '/assets/' . ltrim( $path, '/' );
}

/**
 * Class attribute of the .page wrapper (some pages add their own class, e.g. "page loc").
 */
function mirakel_page_class() {
	$key   = mirakel_current_key();
	$pages = mirakel_templates();
	$extra = ( $key && ! empty( $pages[ $key ]['page_class'] ) ) ? ' ' . $pages[ $key ]['page_class'] : '';
	return 'page' . $extra;
}

/**
 * Prints the content of a page: templates/<key>.php.
 */
function mirakel_render( $key ) {
	$file = MIRAKEL_DIR . '/templates/' . sanitize_file_name( $key ) . '.php';
	if ( file_exists( $file ) ) {
		$previous = mirakel_field_store_set( mirakel_field_store_for( $key ) );
		ob_start();
		include $file;
		echo mirakel_nbsp( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput
		mirakel_field_store_set( $previous );
	}
}

/**
 * Keeps a euro amount and a phone number together on one line: "€ 12,02" and "020 661 30 35"
 * get non-breaking spaces. Runs on the rendered markup, so edits made in WordPress are covered too.
 */
function mirakel_nbsp( $html ) {
	$html = preg_replace( '/€[ \t]+(?=\d)/u', "€\u{00A0}", $html );
	return preg_replace_callback(
		'/\b0\d{1,3}[ \t]\d{3}[ \t]\d{2}[ \t]\d{2}\b/',
		function ( $m ) {
			return str_replace( ' ', "\u{00A0}", $m[0] );
		},
		$html
	);
}

/**
 * Prints a site-wide part: templates/site-header.php, templates/site-footer.php.
 */
function mirakel_render_site_part( $name ) {
	mirakel_render( $name );
}

/**
 * The page "Rondleiding aanvragen" (template page-templates/rondleiding.php) for the header's "Rondleiding" button;
 * without that page, the tour form on the main location page.
 */
function mirakel_tour_url() {
	$pages = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'numberposts' => 1,
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => 'page-templates/rondleiding.php', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'     => 'menu_order ID',
			'order'       => 'ASC',
		)
	);
	return $pages ? get_permalink( $pages[0] ) : mirakel_url( 'location', 'tour' );
}
