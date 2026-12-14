<?php
/**
 * Locations: the "Locaties" post type. Each location is a post with
 *   - its own page (/locaties/<naam>/), built like the Bovenkerkerweg page (templates/location.php, fields
 *     "Locatie Bovenkerkerweg" in inc/acf-fields.php), and
 *   - card details (Locatiekaart: plaats, adres, soort opvang, foto), used by the location cards on the
 *     Kinderdagverblijf page and under "Andere locaties in de buurt".
 * The first location (menu order) is the main one: the menu's "Locaties" and the "Rondleiding" links go to it.
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_LOCATION_TYPE = 'locatie';

function mirakel_register_locations() {
	register_post_type(
		MIRAKEL_LOCATION_TYPE,
		array(
			'labels'        => array(
				'name'               => 'Locaties',
				'singular_name'      => 'Locatie',
				'menu_name'          => 'Locaties',
				'add_new'            => 'Nieuwe locatie',
				'add_new_item'       => 'Nieuwe locatie toevoegen',
				'edit_item'          => 'Locatie bewerken',
				'new_item'           => 'Nieuwe locatie',
				'view_item'          => 'Locatie bekijken',
				'all_items'          => 'Alle locaties',
				'search_items'       => 'Locaties zoeken',
				'not_found'          => 'Geen locaties gevonden',
				'not_found_in_trash' => 'Geen locaties in de prullenbak',
			),
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'locaties', 'with_front' => false ),
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-location',
			'supports'      => array( 'title', 'page-attributes', 'revisions' ),
			'show_in_rest'  => false,
		)
	);
}
add_action( 'init', 'mirakel_register_locations', 5 );

/** All published locations, in menu order. */
function mirakel_locations() {
	return get_posts(
		array(
			'post_type'   => MIRAKEL_LOCATION_TYPE,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

/** The main location: the menu's "Locaties" and the tour links go to its page. */
function mirakel_main_location() {
	$id = (int) get_option( 'mirakel_main_location' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_post( $id );
	}
	$all = mirakel_locations();
	return $all ? $all[0] : null;
}

/** Card details of a location: name, city, street, types (KDV, BSO), photo URL and alt text. */
function mirakel_location_card( $post ) {
	$get   = function ( $name ) use ( $post ) {
		return function_exists( 'get_field' ) ? get_field( $name, $post->ID ) : get_post_meta( $post->ID, $name, true );
	};
	$types = array();
	foreach ( (array) $get( 'loc_types' ) as $row ) {
		$type = trim( (string) ( is_array( $row ) ? ( $row['text'] ?? '' ) : $row ) );
		if ( '' !== $type ) {
			$types[] = $type;
		}
	}
	$photo = (int) $get( 'loc_foto' );
	$url   = $photo ? wp_get_attachment_image_url( $photo, 'large' ) : '';
	if ( ! $url ) {
		$asset = (string) get_post_meta( $post->ID, '_mirakel_card_asset', true );
		$url   = mirakel_asset( $asset ? $asset : 'img/location/hero-ae06c.jpg' );
	}
	return array(
		'name'  => get_the_title( $post ),
		'city'  => (string) $get( 'loc_plaats' ),
		'street' => (string) $get( 'loc_adres' ),
		'types' => $types,
		'photo' => $url,
		'alt'   => (string) $get( 'loc_foto_alt' ),
		'url'   => get_permalink( $post ),
	);
}

/** The "Bekijk locatie" button of a card. */
function mirakel_location_button( $url ) {
	return '<a class="knop m outline" href="' . esc_url( $url ) . '"><span class="blok">Bekijk locatie</span><span class="snede-pijl" aria-hidden="true"></span></a>';
}

/** The locations with a KDV (the daycare page's cards before anything is picked). */
function mirakel_daycare_locations() {
	return array_values(
		array_filter(
			mirakel_locations(),
			fn( $p ) => in_array( 'KDV', array_map( 'strtoupper', mirakel_location_card( $p )['types'] ), true )
		)
	);
}

/** Three other locations, in menu order after the given one (wrapping round). */
function mirakel_nearby_locations( $current ) {
	$all   = mirakel_locations();
	$index = 0;
	foreach ( $all as $i => $p ) {
		if ( (int) $p->ID === (int) $current ) {
			$index = $i;
		}
	}
	$others = array_merge( array_slice( $all, $index + 1 ), array_slice( $all, 0, $index ) );
	return array_slice( array_values( array_filter( $others, fn( $p ) => (int) $p->ID !== (int) $current ) ), 0, 3 );
}

/**
 * The locations picked in a "Locaties" field of the page being shown, in the picked order; $fallback until the
 * field has been saved.
 */
function mirakel_picked_locations( $name, $fallback ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( ! $store || ! function_exists( 'get_field' ) ) {
		return $fallback;
	}
	$saved = is_numeric( $store ) ? metadata_exists( 'post', (int) $store, $name ) : false !== get_option( 'options_' . $name );
	if ( ! $saved ) {
		return $fallback;
	}
	$posts = array();
	foreach ( (array) get_field( $name, $store, false ) as $id ) {
		if ( $id && 'publish' === get_post_status( (int) $id ) ) {
			$posts[] = get_post( (int) $id );
		}
	}
	return $posts;
}

/**
 * Kinderdagverblijf page, "Vier plekken om te groeien": the picked locations.
 */
function mirakel_location_cards_daycare() {
	foreach ( mirakel_picked_locations( 'daycare_locaties', mirakel_daycare_locations() ) as $post ) {
		$c = mirakel_location_card( $post );
		echo '<article class="loc-kaart">';
		echo '<img src="' . esc_url( $c['photo'] ) . '" alt="' . esc_attr( $c['alt'] ) . '">';
		// This page is about the KDV: a location with a KDV shows only that badge, any other its own types.
		$badges = in_array( 'KDV', array_map( 'strtoupper', $c['types'] ), true ) ? array( 'KDV' ) : $c['types'];
		echo '<div class="tekst">';
		foreach ( $badges as $badge ) {
			echo '<span class="badge">' . esc_html( $badge ) . '</span>';
		}
		echo '<h3>' . esc_html( $c['name'] ) . '</h3>';
		echo '<address>' . esc_html( $c['city'] ) . ( $c['street'] ? '<br>' . esc_html( $c['street'] ) : '' ) . '</address>';
		echo mirakel_location_button( $c['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo "</div></article>\n";
	}
}

/**
 * Location page, "Andere locaties in de buurt": the picked locations (at most three).
 */
function mirakel_location_cards_nearby() {
	$current = get_queried_object_id();
	foreach ( array_slice( mirakel_picked_locations( 'location_andere_locaties', mirakel_nearby_locations( $current ) ), 0, 3 ) as $post ) {
		$c = mirakel_location_card( $post );
		echo '<article class="kaart">';
		echo '<img src="' . esc_url( $c['photo'] ) . '" alt="' . esc_attr( $c['alt'] ) . '">';
		echo '<div class="tekst"><div class="tags">';
		foreach ( $c['types'] as $type ) {
			echo '<span class="tag">' . esc_html( $type ) . '</span>';
		}
		echo '</div><h3>' . esc_html( $c['name'] ) . '</h3>';
		echo '<p>' . esc_html( $c['city'] ) . '</p>';
		echo mirakel_location_button( $c['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo "</div></article>\n";
	}
}

/** Card fields of a location ("Locatiekaart"), above the page fields. */
function mirakel_location_card_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group(
		array(
			'key'        => 'group_mirakel_locatiekaart',
			'title'      => 'Locatiekaart',
			'menu_order' => -1,
			'position'   => 'acf_after_title',
			'fields'     => array(
				array( 'key' => 'field_loc_plaats', 'label' => 'Plaats', 'name' => 'loc_plaats', 'type' => 'text', 'instructions' => 'Bijvoorbeeld Amstelveen of Amsterdam Buitenveldert.' ),
				array( 'key' => 'field_loc_adres', 'label' => 'Adres', 'name' => 'loc_adres', 'type' => 'text', 'instructions' => 'Straat en huisnummer, voor de locatiekaart.' ),
				array(
					'key'          => 'field_loc_types',
					'label'        => 'Soort opvang',
					'name'         => 'loc_types',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Voeg soort toe',
					'instructions' => 'KDV en/of BSO. Locaties met KDV staan op de pagina Kinderdagverblijf.',
					'sub_fields'   => array( array( 'key' => 'field_loc_types_text', 'label' => 'Soort', 'name' => 'text', 'type' => 'text' ) ),
				),
				array( 'key' => 'field_loc_foto', 'label' => 'Foto', 'name' => 'loc_foto', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'De foto op de locatiekaart.' ),
				array( 'key' => 'field_loc_foto_alt', 'label' => 'Alt-tekst foto', 'name' => 'loc_foto_alt', 'type' => 'text', 'instructions' => 'Beschrijving voor zoekmachines en schermlezers.' ),
			),
			'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => MIRAKEL_LOCATION_TYPE ) ) ),
		)
	);
}
add_action( 'acf/init', 'mirakel_location_card_fields' );

/**
 * The locations of the design. Bovenkerkerweg is the location page of the design; the others start as a copy
 * of it with their own name, address and type, to be filled in by Mirakel.
 */
function mirakel_location_seed_data() {
	return array(
		array( 'bovenkerkerweg', 'Bovenkerkerweg', 'Amstelveen', 'Bovenkerkerweg 81', 'Bovenkerkerweg 81, 1187 XC Amstelveen', array( 'KDV', 'BSO' ), array( 'Kinderdagverblijf', 'BSO' ), 'img/daycare/loc-527ff.jpg', 'Lachende pedagogisch medewerker in de tuin bij Bovenkerkerweg' ),
		array( 'radboud', 'Radboud', 'Amsterdam Buitenveldert', 'Radboud 50', 'Radboud 50, Amsterdam Buitenveldert', array( 'KDV' ), array( 'Kinderdagverblijf' ), 'img/daycare/loc-9b207.jpg', 'Speelruimte bij Radboud met boekenkasten en zachte speelblokken' ),
		array( 'kalfjeslaan', 'Kalfjeslaan', 'Amsterdam Buitenveldert', '', 'Kalfjeslaan, Amsterdam Buitenveldert', array( 'BSO' ), array( 'BSO' ), 'img/location/andere-63c96.jpg', 'Kinderen in rode hesjes lopen met een pedagogisch medewerker over een veld' ),
		array( 'pinoke', 'Pinoké', 'Amsterdamse Bos', '', 'Amsterdamse Bos', array( 'BSO' ), array( 'BSO' ), 'img/location/andere-08ed8.jpg', 'Geschminkt kind houdt briefjes met complimenten omhoog' ),
		array( 'troetels', 'Troetels', 'Vinkeveen', 'Voorbancken 10c', 'Voorbancken 10c, Vinkeveen', array( 'KDV' ), array( 'Kinderdagverblijf' ), 'img/daycare/loc-b2178.jpg', 'Twee lachende peuters op de vloer bij Troetels' ),
		array( 'de-stal', 'De Stal', 'Waverveen', 'Botsholsedwarsweg 8a', 'Botsholsedwarsweg 8a, Waverveen', array( 'KDV' ), array( 'Kinderdagverblijf' ), 'img/daycare/loc-c880d.jpg', 'Kinderen springen op de trampoline in de weilanden bij De Stal' ),
		array( 'de-schakel', 'De Schakel', 'Vinkeveen', '', 'Vinkeveen', array( 'BSO' ), array( 'BSO' ), '', '' ),
	);
}

/**
 * Once: creates the locations. Bovenkerkerweg takes over the saved content of the old location page (which goes
 * to draft; its address redirects to the new page), the others start as a copy of it.
 */
function mirakel_seed_locations() {
	if ( get_option( 'mirakel_locations_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	global $wpdb;
	$pages    = mirakel_templates();
	$old_page = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => $pages['location']['template'],
			'number'      => 1,
			'post_status' => 'publish,draft,private',
		)
	);
	$old_page = $old_page ? $old_page[0] : null;
	$source   = $old_page ? $old_page->ID : 0;
	$main     = 0;
	foreach ( mirakel_location_seed_data() as $order => $d ) {
		list( $slug, $title, $city, $street, $address, $types, $hero_tags, $asset, $alt ) = $d;
		$found = get_page_by_path( $slug, OBJECT, MIRAKEL_LOCATION_TYPE );
		if ( $found ) {
			$main = $main ? $main : $found->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => MIRAKEL_LOCATION_TYPE,
				'post_status' => 'publish',
				'post_title'  => $title,
				'post_name'   => $slug,
				'menu_order'  => $order,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$main = $main ? $main : $id;
		// The location page's content: the saved values of the old page (with ACF's field references).
		if ( $source ) {
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND ( meta_key LIKE %s OR meta_key LIKE %s )", $source, 'location\_%', '\_location\_%' ) );
			foreach ( $rows as $row ) {
				add_post_meta( $id, $row->meta_key, maybe_unserialize( $row->meta_value ) );
			}
		}
		if ( 'bovenkerkerweg' !== $slug ) {
			update_field( 'location_home_004', $title, $id );
			update_field( 'location_home_006', $title . ', <span>' . $city . '.</span>', $id );
			update_field( 'location_home_008', $address, $id );
			update_field( 'location_home_005_tags', array_map( fn( $t ) => array( 'text' => $t ), $hero_tags ), $id );
		}
		update_field( 'loc_plaats', $city, $id );
		update_field( 'loc_adres', $street, $id );
		update_field( 'loc_types', array_map( fn( $t ) => array( 'text' => $t ), $types ), $id );
		update_field( 'loc_foto_alt', $alt, $id );
		if ( $asset ) {
			update_post_meta( $id, '_mirakel_card_asset', $asset );
		}
	}
	if ( $main ) {
		update_option( 'mirakel_main_location', $main );
	}
	if ( $old_page && 'publish' === $old_page->post_status ) {
		update_option( 'mirakel_old_location_slug', $old_page->post_name );
		wp_update_post( array( 'ID' => $old_page->ID, 'post_status' => 'draft' ) );
	}
	update_option( 'mirakel_locations_seeded', 1 );
	flush_rewrite_rules();
}
add_action( 'init', 'mirakel_seed_locations', 20 );

/**
 * Once: fills the "Locaties" pickers with the cards the pages show now (the KDV locations on the daycare page,
 * the three next locations on each location page), so the editor starts from what is on the site.
 */
function mirakel_seed_location_pickers() {
	if ( get_option( 'mirakel_location_pickers_seeded' ) || ! get_option( 'mirakel_locations_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ids     = fn( $posts ) => array_map( fn( $p ) => (int) $p->ID, $posts );
	$daycare = mirakel_find_page( 'daycare' );
	if ( $daycare && ! metadata_exists( 'post', $daycare->ID, 'daycare_locaties' ) ) {
		update_field( 'daycare_locaties', $ids( mirakel_daycare_locations() ), $daycare->ID );
	}
	foreach ( mirakel_locations() as $post ) {
		if ( ! metadata_exists( 'post', $post->ID, 'location_andere_locaties' ) ) {
			update_field( 'location_andere_locaties', $ids( mirakel_nearby_locations( $post->ID ) ), $post->ID );
		}
	}
	update_option( 'mirakel_location_pickers_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_location_pickers', 31 );

/** The old location page's address (e.g. /locatie-bovenkerkerweg/) goes to the main location. */
function mirakel_redirect_old_location() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$old = (string) get_option( 'mirakel_old_location_slug' );
	if ( '' === $old ) {
		return;
	}
	$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = trim( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $base && 0 === strpos( $path . '/', $base . '/' ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	if ( $path === $old && mirakel_main_location() ) {
		wp_safe_redirect( get_permalink( mirakel_main_location() ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'mirakel_redirect_old_location', 1 );

/**
 * The "Beschikbaarheid" lines of a location page that have a text after the label, e.g. "BSO: wachtlijst".
 * A line that is only its label ("Kinderdagverblijf:") is left out; with none left the block is not shown.
 *
 * @param array $fields Pairs of field key and default text.
 * @return string[]
 */
function mirakel_availability_lines( $fields ) {
	$lines = array();
	foreach ( $fields as $field ) {
		$text  = trim( mirakel_get( $field[0], $field[1] ) );
		$colon = strpos( $text, ':' );
		$value = false === $colon ? $text : trim( substr( $text, $colon + 1 ) );
		if ( '' !== $value ) {
			$lines[] = $text;
		}
	}
	return $lines;
}

/** Whether the location being shown offers a type of care ("KDV" or "BSO"), from its "Soort opvang". */
function mirakel_location_offers( $type ) {
	$id    = get_queried_object_id();
	$rows  = function_exists( 'get_field' ) ? (array) get_field( 'loc_types', $id ) : array();
	$types = array_map( fn( $r ) => strtoupper( trim( (string) ( is_array( $r ) ? ( $r['text'] ?? '' ) : $r ) ) ), $rows );
	return ! $types || in_array( strtoupper( $type ), $types, true );
}

/**
 * The lines of a list field of the location (one line per row of a textarea). Never saved: the design's lines;
 * saved empty: none.
 */
function mirakel_location_lines( $name, $default ) {
	$id = get_queried_object_id();
	if ( ! $id || ! metadata_exists( 'post', $id, $name ) ) {
		return $default;
	}
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) get_post_meta( $id, $name, true ) ) ), 'strlen' ) );
}

/** The GGD inspection reports of the location, as items of the contact list. */
function mirakel_location_ggd_items() {
	$id    = get_queried_object_id();
	$links = array_filter(
		array(
			'KDV' => (string) get_post_meta( $id, 'loc_ggd_kdv', true ),
			'BSO' => (string) get_post_meta( $id, 'loc_ggd_bso', true ),
		)
	);
	foreach ( $links as $type => $url ) {
		$label = count( $links ) > 1 ? 'Inspectierapport GGD ' . $type : 'Inspectierapport GGD';
		printf(
			'<li><img src="%s" alt=""><a href="%s" target="_blank" rel="noopener">%s<span class="screen-reader-text"> (opent in een nieuw venster)</span></a></li>',
			esc_url( mirakel_asset( 'svg/location/hero-c814d.svg' ) ),
			esc_url( $url ),
			esc_html( $label )
		);
	}
}

/** Fields for the location page's practical information (hours, transport, schools, GGD). */
function mirakel_location_info_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$lines = fn( $name, $label, $instructions ) => array( 'key' => 'field_' . $name, 'label' => $label, 'name' => $name, 'type' => 'textarea', 'rows' => 5, 'new_lines' => '', 'instructions' => $instructions . ' Eén regel per punt.' );
	acf_add_local_field_group(
		array(
			'key'        => 'group_mirakel_locatie_info',
			'title'      => 'Openingstijden, bereikbaarheid en GGD',
			'menu_order' => 0,
			'position'   => 'acf_after_title',
			'fields'     => array(
				$lines( 'loc_openingstijden', 'Openingstijden', 'Bijvoorbeeld "Kinderdagverblijf: maandag tot en met vrijdag, 07.30 tot 18.30".' ),
				$lines( 'loc_bereikbaarheid', 'Bereikbaarheid', 'Parkeren, bus en tram, fietsen.' ),
				$lines( 'loc_scholen', 'Scholen die we ophalen', 'Alleen bij een BSO. Leeg: het blok staat niet op de pagina.' ),
				array( 'key' => 'field_loc_ggd_kdv', 'label' => 'GGD-inspectierapport kinderdagverblijf', 'name' => 'loc_ggd_kdv', 'type' => 'url', 'instructions' => 'De link naar het rapport in het Landelijk Register Kinderopvang. Verplicht per locatie.' ),
				array( 'key' => 'field_loc_ggd_bso', 'label' => 'GGD-inspectierapport BSO', 'name' => 'loc_ggd_bso', 'type' => 'url', 'instructions' => 'Alleen bij een BSO.' ),
			),
			'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => MIRAKEL_LOCATION_TYPE ) ) ),
		)
	);
}
add_action( 'acf/init', 'mirakel_location_info_fields' );

/** The locations with a BSO (the BSO page's cards before anything is picked). */
function mirakel_bso_locations() {
	return array_values(
		array_filter(
			mirakel_locations(),
			fn( $p ) => in_array( 'BSO', array_map( 'strtoupper', mirakel_location_card( $p )['types'] ), true )
		)
	);
}

/** Buitenschoolse opvang page, "Vijf BSO's dicht bij school": the picked locations, each with the BSO badge. */
function mirakel_location_cards_bso() {
	foreach ( mirakel_picked_locations( 'bso_locaties', mirakel_bso_locations() ) as $post ) {
		$c = mirakel_location_card( $post );
		echo '<article class="loc-kaart">';
		echo '<img src="' . esc_url( $c['photo'] ) . '" alt="' . esc_attr( $c['alt'] ) . '">';
		echo '<div class="tekst"><span class="badge">BSO</span>';
		echo '<h3>' . esc_html( $c['name'] ) . '</h3>';
		echo '<address>' . esc_html( $c['city'] ) . ( $c['street'] ? '<br>' . esc_html( $c['street'] ) : '' ) . '</address>';
		echo mirakel_location_button( $c['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo "</div></article>\n";
	}
}
