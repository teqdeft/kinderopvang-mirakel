<?php
/**
 * Team: the "Team" post type. Each team member is a post (name = title) with a role and a portrait. Pages show
 * the members picked in their "Teamleden" fields (Over Mirakel: "Wie bel je waarvoor?" and the technical team).
 * Members have no page of their own.
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_TEAM_TYPE = 'teamlid';

function mirakel_register_team() {
	register_post_type(
		MIRAKEL_TEAM_TYPE,
		array(
			'labels'              => array(
				'name'               => 'Team',
				'singular_name'      => 'Teamlid',
				'menu_name'          => 'Team',
				'add_new'            => 'Nieuw teamlid',
				'add_new_item'       => 'Nieuw teamlid toevoegen',
				'edit_item'          => 'Teamlid bewerken',
				'new_item'           => 'Nieuw teamlid',
				'all_items'          => 'Alle teamleden',
				'search_items'       => 'Teamleden zoeken',
				'not_found'          => 'Geen teamleden gevonden',
				'not_found_in_trash' => 'Geen teamleden in de prullenbak',
				'enter_title_here'   => 'Naam',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-groups',
			'supports'            => array( 'title', 'page-attributes' ),
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'mirakel_register_team', 5 );

/** Fields of a team member: role, portrait and its alt text. */
function mirakel_team_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_mirakel_teamlid',
			'title'    => 'Teamlid',
			'position' => 'acf_after_title',
			'fields'   => array(
				array( 'key' => 'field_team_functie', 'label' => 'Functie', 'name' => 'team_functie', 'type' => 'text', 'instructions' => 'Bijvoorbeeld "Planning en plaatsing". Staat onder de naam.' ),
				array( 'key' => 'field_team_foto', 'label' => 'Foto', 'name' => 'team_foto', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Een portret. Op de kantoorpagina wordt de foto rond.' ),
				array( 'key' => 'field_team_foto_alt', 'label' => 'Alt-tekst foto', 'name' => 'team_foto_alt', 'type' => 'text', 'instructions' => 'Beschrijving voor zoekmachines en schermlezers, bijvoorbeeld "Portret van Myra".' ),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => MIRAKEL_TEAM_TYPE ) ) ),
		)
	);
}
add_action( 'acf/init', 'mirakel_team_fields' );

/** A member's name, role, portrait URL (uploaded, else the design's) and alt text. */
function mirakel_team_member( $post ) {
	$get   = fn( $name ) => function_exists( 'get_field' ) ? get_field( $name, $post->ID ) : get_post_meta( $post->ID, $name, true );
	$photo = (int) $get( 'team_foto' );
	$url   = $photo ? (string) wp_get_attachment_image_url( $photo, 'large' ) : '';
	$asset = (string) get_post_meta( $post->ID, '_mirakel_team_asset', true );
	return array(
		'name'   => get_the_title( $post ),
		'role'   => (string) $get( 'team_functie' ),
		'photo'  => $url ? $url : ( $asset ? mirakel_asset( $asset ) : '' ),
		'asset'  => $asset,
		'upload' => (bool) $url,
		'alt'    => (string) $get( 'team_foto_alt' ),
	);
}

/** The members picked in a "Teamleden" field of the page being shown, in the picked order. */
function mirakel_picked_team( $name ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( ! $store || ! function_exists( 'get_field' ) ) {
		return array();
	}
	$posts = array();
	foreach ( (array) get_field( $name, $store, false ) as $id ) {
		if ( $id && 'publish' === get_post_status( (int) $id ) && MIRAKEL_TEAM_TYPE === get_post_type( (int) $id ) ) {
			$posts[] = get_post( (int) $id );
		}
	}
	return $posts;
}

/**
 * Over Mirakel, "Wie bel je waarvoor?": round portraits. An uploaded photo is cut round; a member without a
 * photo gets the empty circle of the design.
 */
function mirakel_team_cards_office() {
	foreach ( mirakel_picked_team( 'about_teamleden' ) as $post ) {
		$m = mirakel_team_member( $post );
		echo '<li class="persoon">';
		if ( $m['upload'] ) {
			// The design's portraits are round PNGs; an uploaded photo is cut round here.
			echo '<img src="' . esc_url( $m['photo'] ) . '" alt="' . esc_attr( $m['alt'] ) . '" style="object-fit:cover;border-radius:50%">';
		} elseif ( $m['photo'] && preg_match( '/\.png$/i', $m['asset'] ) ) {
			echo '<img data-shape="' . esc_url( mirakel_asset( $m['asset'] ) ) . '" src="' . esc_url( $m['photo'] ) . '" alt="' . esc_attr( $m['alt'] ) . '">';
		} else {
			echo '<img src="' . esc_url( mirakel_asset( 'svg/about/team-a4bac.svg' ) ) . '" alt="">';
		}
		// Soft hyphens: the two words that are wider than the narrow columns break at a good place.
		$role = str_replace( array( 'personeelsplanning', 'onlinecommunicatie' ), array( 'personeels&shy;planning', 'online&shy;communicatie' ), esc_html( $m['role'] ) );
		echo '<h3>' . esc_html( $m['name'] ) . '</h3><p>' . $role . '</p></li>' . "\n";
	}
}

/** Over Mirakel, technical team: photo cards. */
function mirakel_team_cards_tech() {
	foreach ( mirakel_picked_team( 'about_technisch_team' ) as $post ) {
		$m = mirakel_team_member( $post );
		echo '<li class="medewerker">';
		if ( $m['photo'] ) {
			echo '<img src="' . esc_url( $m['photo'] ) . '" alt="' . esc_attr( $m['alt'] ) . '"' . ( $m['upload'] ? ' style="object-fit:cover"' : '' ) . '>';
		}
		echo '<div class="tekst"><h3>' . esc_html( $m['name'] ) . '</h3><p>' . esc_html( $m['role'] ) . '</p></div></li>' . "\n";
	}
}

/** The team of the design: name, role, portrait (theme asset), alt text, and which list it is in. */
function mirakel_team_seed_data() {
	return array(
		'about_teamleden'      => array(
			array( 'Myra', 'Directeur en eigenaar', 'img/about/team-5994e.png', 'Portret van Myra' ),
			array( 'Milo', 'Adjunct-directeur', 'img/about/team-107f2.png', 'Portret van Milo' ),
			array( 'Sandra', 'Operationeel management en communicatie', 'img/about/team-faeb2.png', 'Portret van Sandra' ),
			array( 'Jessica', 'Planning en plaatsing', 'img/about/team-eed93.png', 'Portret van Jessica' ),
			array( 'Hendrien', 'Personeelszaken, beleid en advies', 'img/about/team-b4f08.png', 'Portret van Hendrien' ),
			array( 'Alexandra', 'Personeelszaken, assistent en administratie', 'img/about/team-38ff0.png', 'Portret van Alexandra' ),
			array( 'Wendy', 'Pedagogisch beleid en personeelsplanning', 'img/about/team-73893.png', 'Portret van Wendy' ),
			array( 'Veronique', 'Pedagogisch beleid', 'img/about/team-1a586.png', 'Portret van Veronique' ),
			array( 'Alice', 'Pedagogisch coach', '', '' ),
			array( 'Dakota', 'Brand, content en onlinecommunicatie', 'img/about/team-2cd15.png', 'Portret van Dakota' ),
		),
		'about_technisch_team' => array(
			array( 'Alex', 'Medewerker technische dienst', 'img/about/tech-b6767.jpg', 'Portret van Alex' ),
			array( 'Gregory', 'Medewerker technische dienst', 'img/about/tech-60060.jpg', 'Portret van Gregory' ),
			array( 'Richard', 'Medewerker technische dienst', 'img/about/tech-8ae17.jpg', 'Portret van Richard' ),
		),
	);
}

/** Once: creates the team of the design and picks them on Over Mirakel, in the design's order. */
function mirakel_seed_team() {
	if ( get_option( 'mirakel_team_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$about = mirakel_find_page( 'about' );
	if ( ! $about ) {
		return;
	}
	$order = 0;
	foreach ( mirakel_team_seed_data() as $list => $members ) {
		$ids = array();
		foreach ( $members as $d ) {
			list( $name, $role, $asset, $alt ) = $d;
			$id = wp_insert_post(
				array(
					'post_type'   => MIRAKEL_TEAM_TYPE,
					'post_status' => 'publish',
					'post_title'  => $name,
					'menu_order'  => $order++,
				)
			);
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_field( 'team_functie', $role, $id );
			update_field( 'team_foto_alt', $alt, $id );
			if ( $asset ) {
				update_post_meta( $id, '_mirakel_team_asset', $asset );
			}
			$ids[] = $id;
		}
		if ( ! metadata_exists( 'post', $about->ID, $list ) ) {
			update_field( $list, $ids, $about->ID );
		}
	}
	update_option( 'mirakel_team_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_team', 31 );

/** The team list in the admin: role and order next to the name. */
function mirakel_team_columns( $columns ) {
	return array_slice( $columns, 0, 2, true ) + array( 'team_functie' => 'Functie' ) + array_slice( $columns, 2, null, true );
}
add_filter( 'manage_' . MIRAKEL_TEAM_TYPE . '_posts_columns', 'mirakel_team_columns' );

function mirakel_team_column( $column, $post_id ) {
	if ( 'team_functie' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'team_functie', true ) );
	}
}
add_action( 'manage_' . MIRAKEL_TEAM_TYPE . '_posts_custom_column', 'mirakel_team_column', 10, 2 );
