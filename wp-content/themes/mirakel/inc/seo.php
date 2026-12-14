<?php
/**
 * Meta description and the title suffix.
 *
 * With Yoast SEO active, Yoast prints the tags and its own fields are the place to edit them. The theme then hides
 * its "Zoekmachines" box and only supplies defaults: the designed titles ("Troetels, Vinkeveen – Kinderopvang Mirakel")
 * for a page without a Yoast title, the written description for a page without a Yoast description, the brand name and
 * the en dash as separator, and a Dutch 404 title.
 *
 * Every page, location and vacancy gets a "Zoekmachines" box with a meta description. Left empty, the page uses
 * a written default (per page type, or built from the location's or vacancy's own name), so no page goes out
 * without one. All titles end in " – Kinderopvang Mirakel", also the WordPress pages (privacy, 404, search).
 */
defined( 'ABSPATH' ) || exit;

const MIRAKEL_BRAND = 'Kinderopvang Mirakel';

/** Yoast SEO installed: it prints the title, description, Open Graph and schema; the theme only feeds it. */
function mirakel_yoast_active() {
	return defined( 'WPSEO_VERSION' );
}

add_action(
	'acf/init',
	function () {
		$types = array( 'page', MIRAKEL_LOCATION_TYPE, MIRAKEL_VACANCY_TYPE );
		if ( mirakel_yoast_active() ) {
			return; // Yoast has its own description field per page; see the Yoast section below
		}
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
		'bso'     => 'BSO bij Mirakel voor kinderen van 4 tot 12 jaar: ophalen van school, spelen, sport en workshops, ook in de vakanties. Bekijk de vijf locaties.',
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
	if ( mirakel_yoast_active() || is_404() || is_search() ) {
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

/* ---------- Yoast SEO ---------- */

/** The theme's title for this page, or '' when the page has none of its own (then Yoast's title template applies). */
function mirakel_yoast_theme_title() {
	if ( is_404() ) {
		return 'Pagina niet gevonden – ' . MIRAKEL_BRAND;
	}
	if ( is_search() ) {
		return 'Zoeken – ' . MIRAKEL_BRAND;
	}
	if ( is_singular() && '' !== trim( (string) get_post_meta( get_queried_object_id(), '_yoast_wpseo_title', true ) ) ) {
		return ''; // the editor set a title in Yoast
	}
	return function_exists( 'mirakel_document_title' ) ? (string) mirakel_document_title( '' ) : '';
}

/** The description to fall back on when the Yoast field of the page is empty. */
function mirakel_yoast_theme_description() {
	if ( is_404() || is_search() ) {
		return '';
	}
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( mirakel_default_description() ) ) );
}

if ( mirakel_yoast_active() ) {
	foreach ( array( 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $mirakel_hook ) {
		add_filter(
			$mirakel_hook,
			function ( $title ) {
				$own = mirakel_yoast_theme_title();
				return '' !== $own ? $own : $title;
			}
		);
	}
	foreach ( array( 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $mirakel_hook ) {
		add_filter(
			$mirakel_hook,
			function ( $desc ) {
				return '' !== trim( (string) $desc ) ? $desc : mirakel_yoast_theme_description();
			}
		);
	}
	// The brand in shared links and in the schema data too (WordPress's own site name may read differently).
	add_filter(
		'wpseo_opengraph_site_name',
		function () {
			return MIRAKEL_BRAND;
		}
	);
	foreach ( array( 'wpseo_schema_website', 'wpseo_schema_organization' ) as $mirakel_hook ) {
		add_filter(
			$mirakel_hook,
			function ( $data ) {
				if ( is_array( $data ) && isset( $data['name'] ) ) {
					$data['name'] = MIRAKEL_BRAND;
				}
				return $data;
			}
		);
	}
	// %%sitename%% and %%sep%% in Yoast's title templates: the brand as the review asks, with an en dash.
	add_filter(
		'wpseo_replacements',
		function ( $replacements ) {
			if ( isset( $replacements['%%sitename%%'] ) ) {
				$replacements['%%sitename%%'] = MIRAKEL_BRAND;
			}
			if ( isset( $replacements['%%sep%%'] ) ) {
				$replacements['%%sep%%'] = '–';
			}
			return $replacements;
		}
	);
}
