<?php
/**
 * Home, "Snelknoppen" (Vind een locatie / Wat kost het? / Rondleiding): the pill buttons under each column
 * are a repeater of links, so the editor can add, remove, reword and reorder them.
 *
 * Until a repeater is saved, the design's buttons show (mirakel_snel_defaults()).
 * build-theme.js puts mirakel_snel_knoppen( '<kolom>' ) in place of the design's <div class="pills"> in templates/home.php.
 */

defined( 'ABSPATH' ) || exit;

/** The three columns, in design order: field name => label in the editor. */
function mirakel_snel_kolommen() {
	return array(
		'snel_locatie_knoppen'    => 'Vind een locatie',
		'snel_kosten_knoppen'     => 'Wat kost het?',
		'snel_rondleiding_knoppen' => 'Rondleiding',
	);
}

/** The design's buttons per column: [ text, url ]. */
function mirakel_snel_defaults( $kolom ) {
	$home = mirakel_url( 'home', 'locaties' );
	$all  = array(
		'snel_locatie_knoppen'     => array(
			array( 'Amsterdam', $home ),
			array( 'Amstelveen', $home ),
			array( 'De Ronde Venen', $home ),
		),
		'snel_kosten_knoppen'      => array(
			array( 'Tarieven 2027', mirakel_url( 'costs', 'tarieven' ) ),
			array( 'Kinderopvangtoeslag', mirakel_url( 'costs', 'zo-werkt-het' ) ),
		),
		'snel_rondleiding_knoppen' => array(
			array( 'Plan een rondleiding', mirakel_url( 'location', 'tour' ) ),
			array( 'Bel 020 661 30 35', 'tel:+31206613035' ),
		),
	);
	return isset( $all[ $kolom ] ) ? $all[ $kolom ] : array();
}

/** The buttons of one column: the saved rows, else the design's. Each row: [ text, url, target ]. */
function mirakel_snel_rows( $kolom ) {
	$id   = (int) get_option( 'page_on_front' );
	$rows = array();
	if ( $id && function_exists( 'get_field' ) && metadata_exists( 'post', $id, $kolom ) ) {
		foreach ( (array) get_field( $kolom, $id ) as $row ) {
			$link = isset( $row['link'] ) && is_array( $row['link'] ) ? $row['link'] : array();
			if ( ! empty( $link['url'] ) && '' !== trim( (string) ( $link['title'] ?? '' ) ) ) {
				$rows[] = array( trim( $link['title'] ), $link['url'], $link['target'] ?? '' );
			}
		}
		return $rows; // saved, also when the editor emptied it: then the column has no buttons
	}
	foreach ( mirakel_snel_defaults( $kolom ) as $d ) {
		$rows[] = array( $d[0], $d[1], '' );
	}
	return $rows;
}

/** Prints the pills of one column. */
function mirakel_snel_knoppen( $kolom ) {
	$rows = mirakel_snel_rows( $kolom );
	if ( ! $rows ) {
		return;
	}
	$arrow = mirakel_asset( 'svg/shared/pill-arrow.svg' );
	echo '<div class="pills">' . "\n";
	foreach ( $rows as $r ) {
		$extern = '_blank' === $r[2];
		printf(
			"            <a class=\"pill\" href=\"%s\"%s>%s <img src=\"%s\" alt=\"\"></a>\n",
			esc_url( $r[1], array( 'http', 'https', 'tel', 'mailto' ) ),
			$extern ? ' target="_blank" rel="noopener"' : '',
			esc_html( $r[0] ),
			esc_url( $arrow )
		);
	}
	echo '          </div>';
}

/** Editor fields: one repeater per column, on the home page. */
function mirakel_snel_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$fields = array();
	foreach ( mirakel_snel_kolommen() as $name => $label ) {
		$fields[] = array(
			'key'          => 'field_' . $name,
			'name'         => $name,
			'label'        => 'Knoppen onder "' . $label . '"',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => 'Voeg knop toe',
			'min'          => 0,
			'max'          => 0,
			'instructions' => 'Tekst en link per knop. Sleep om de volgorde te wijzigen. Zolang je hier niets opslaat, staan de knoppen uit het ontwerp er.',
			'sub_fields'   => array(
				array(
					'key'           => 'field_' . $name . '_link',
					'name'          => 'link',
					'label'         => 'Knop',
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		);
	}
	acf_add_local_field_group(
		array(
			'key'        => 'group_mirakel_snelknoppen',
			'title'      => 'Snelknoppen (Vind een locatie, Wat kost het?, Rondleiding)',
			'fields'     => $fields,
			'location'   => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
			'menu_order' => 5,
		)
	);
}
add_action( 'acf/init', 'mirakel_snel_fields', 20 );

/**
 * Fill the repeaters once with the design's buttons, so the editor starts from what is on the site.
 */
function mirakel_snel_seed() {
	if ( get_option( 'mirakel_snel_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$id = (int) get_option( 'page_on_front' );
	if ( ! $id ) {
		return;
	}
	foreach ( array_keys( mirakel_snel_kolommen() ) as $kolom ) {
		if ( metadata_exists( 'post', $id, $kolom ) ) {
			continue;
		}
		$rows = array();
		foreach ( mirakel_snel_defaults( $kolom ) as $d ) {
			$rows[] = array( 'link' => array( 'title' => $d[0], 'url' => $d[1], 'target' => '' ) );
		}
		update_field( 'field_' . $kolom, $rows, $id );
	}
	update_option( 'mirakel_snel_seeded', 1 );
}
add_action( 'wp_loaded', 'mirakel_snel_seed' ); // after the post types are registered, so links are permalinks
