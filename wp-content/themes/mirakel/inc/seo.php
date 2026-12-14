<?php
/**
 * Meta description and the title suffix.
 *
 * Every page, location and vacancy gets a "Zoekmachines" box with a meta description. Left empty, the page uses
 * a written default (per page type, or built from the location's or vacancy's own name), so no page goes out
 * without one. All titles end in " – Kinderopvang Mirakel", also the WordPress pages (privacy, 404, search).
 */
defined( 'ABSPATH' ) || exit;

const MIRAKEL_BRAND = 'Kinderopvang Mirakel';

add_action(
	'acf/init',
	function () {
		$types = array( 'page', MIRAKEL_LOCATION_TYPE, MIRAKEL_VACANCY_TYPE );
		acf_add_local_field_group(
			array(
				'key'      => 'group_mirakel_seo',
				'title'    => 'Zoekmachines',
				'position' => 'side',
				'fields'   => array(
					array(
						'key'          => 'field_mirakel_seo_beschrijving',
						'label'        => 'Metabeschrijving',
						'name'         => 'seo_beschrijving',
						'type'         => 'textarea',
						'rows'         => 4,
						'new_lines'    => '',
						'maxlength'    => 160,
						'instructions' => 'De tekst onder de titel in Google, 120 tot 155 tekens. Leeg: de website gebruikt een standaardtekst.',
					),
				),
				'location' => array_map(
					function ( $t ) {
						return array( array( 'param' => 'post_type', 'operator' => '==', 'value' => $t ) );
					},
					$types
				),
			)
		);
	}
);

/** The written defaults, per page type. */
function mirakel_default_description() {
	$key = function_exists( 'mirakel_current_key' ) ? mirakel_current_key() : '';
	if ( 'location' === $key && is_singular( MIRAKEL_LOCATION_TYPE ) ) {
		$place = function_exists( 'get_field' ) ? (string) get_field( 'loc_plaats' ) : '';
		return sprintf( '%s %s%s: de groepen, het team, openingstijden en bereikbaarheid. Kom gerust kijken en vraag een rondleiding aan.', MIRAKEL_BRAND, get_the_title(), $place ? ' in ' . $place : '' );
	}
	if ( 'vacancy' === $key && is_singular( MIRAKEL_VACANCY_TYPE ) ) {
		return sprintf( 'Vacature %s bij %s. Lees wat je gaat doen, wat we vragen en bieden, en hoe je solliciteert.', get_the_title(), MIRAKEL_BRAND );
	}
	$texts = array(
		'home'    => 'Kinderdagverblijf en BSO in Amsterdam, Amstelveen en De Ronde Venen. Een familiebedrijf sinds 1992, met zeven locaties dicht bij huis.',
		'daycare' => 'Kinderdagverblijf bij Mirakel: vaste gezichten, een vast ritme en veel buiten spelen. Bekijk de groepen, een dag bij ons en de locaties.',
		'costs'   => 'Wat kost kinderopvang bij Mirakel? De uurtarieven voor kinderdagverblijf en BSO, de kinderopvangtoeslag en wat je zelf betaalt.',
		'careers' => 'Werken bij Kinderopvang Mirakel: bekijk de vacatures, lees waarom collega\'s blijven en hoe solliciteren bij ons gaat.',
		'about'   => 'Kinderopvang Mirakel is sinds 1992 een familiebedrijf in Amsterdam, Amstelveen en De Ronde Venen. Lees wie we zijn en hoe we werken.',
	);
	if ( $key && isset( $texts[ $key ] ) ) {
		return $texts[ $key ];
	}
	if ( is_page() && ( 'privacy' === get_post_field( 'post_name' ) || get_the_ID() === (int) get_option( 'wp_page_for_privacy_policy' ) ) ) {
		return 'Hoe Kinderopvang Mirakel omgaat met de gegevens van ouders, kinderen en sollicitanten, en welke cookies deze website gebruikt.';
	}
	if ( is_singular() && has_excerpt() ) {
		return get_the_excerpt();
	}
	return $texts['home'];
}

function mirakel_meta_description() {
	if ( is_404() || is_search() ) {
		return;
	}
	$text = ( is_singular() && function_exists( 'get_field' ) ) ? (string) get_field( 'seo_beschrijving' ) : '';
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( '' !== trim( $text ) ? $text : mirakel_default_description() ) ) );
	if ( '' === $text ) {
		return;
	}
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $text ) );
	printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $text ) );
}
add_action( 'wp_head', 'mirakel_meta_description', 1 );

/** WordPress's own titles (privacy, 404, search) get the same suffix as the designed pages. */
add_filter(
	'document_title_parts',
	function ( $parts ) {
		$parts['site'] = MIRAKEL_BRAND;
		unset( $parts['tagline'] );
		return $parts;
	}
);
add_filter(
	'document_title_separator',
	function () {
		return '–';
	}
);
