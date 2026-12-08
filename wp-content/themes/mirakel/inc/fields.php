<?php
/**
 * Editable content (ACF Pro).
 *
 * The templates print their text and images through these functions. Each call has a key (the ACF field name,
 * see inc/acf-fields.php), the design's content as the default, and a label for the editor:
 *
 *   mirakel_text( 'home_hero_003', 'Ieder kind', 'Hero · Ieder kind' );   plain text
 *   mirakel_html( 'home_hero_004', '<span>…</span>', 'Hero · …' );         text with simple markup
 *   mirakel_image_url( 'home_hero_005', 'svg/home/hero.svg' );             image (media library or the design's file)
 *   mirakel_get( 'home_hero_006', 'Alt text', 'Alt-tekst: …' );            any other value (e.g. alt text)
 *
 * An empty field shows the design's content, so a page never looks empty. The page store is the WordPress page
 * that uses the template (the front page for home); the header, ticker and footer use the "Website settings"
 * options page. mirakel_render() sets the store while it prints a template.
 */

defined( 'ABSPATH' ) || exit;

/** Where the fields of the template being printed are stored: a post id, 'option', or null (no ACF). */
function mirakel_field_store_set( $store ) {
	$previous                         = $GLOBALS['mirakel_field_store'] ?? null;
	$GLOBALS['mirakel_field_store'] = $store;
	return $previous;
}

/** The store for a template key: the site settings for the header and footer, else the page. */
function mirakel_field_store_for( $key ) {
	if ( in_array( $key, array( 'site-header', 'site-footer' ), true ) ) {
		return 'option';
	}
	if ( 'home' === $key ) {
		$id = (int) get_option( 'page_on_front' );
		if ( $id ) {
			return $id;
		}
	}
	return get_queried_object_id();
}

/** The saved value of a field, or $default when the editor left it empty (or ACF is off). */
function mirakel_field_value( $name, $default ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( null === $store || ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, $store );
	if ( null === $value || false === $value || '' === $value || is_array( $value ) ) {
		return $default;
	}
	return $value;
}

/** Plain text. Prints escaped. */
function mirakel_text( $key, $default, $label = '' ) {
	echo esc_html( (string) mirakel_field_value( $key, $default ) );
}

/** Text with simple markup (strong, em, br, span, links). Prints through wp_kses_post. */
function mirakel_html( $key, $default, $label = '' ) {
	echo wp_kses_post( (string) mirakel_field_value( $key, $default ) );
}

/** A value without printing (alt texts, attributes). Escape it where you print it. */
function mirakel_get( $key, $default = '', $label = '' ) {
	return (string) mirakel_field_value( $key, $default );
}

/** URL of an image: the media library image the editor picked, else the design's file in assets/. */
function mirakel_image_url( $key, $asset ) {
	$id = (int) mirakel_field_value( $key, 0 );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return mirakel_asset( $asset );
}
