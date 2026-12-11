<?php
/**
 * Reviews: the "Reviews" post type. Each review is a colleague's quote (name = title) with a line under the name
 * (e.g. "25 jaar bij Mirakel") and a portrait. Werken bij, "Collega's aan het woord", shows the reviews picked in
 * its "Reviews" field. Reviews have no page of their own.
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_REVIEW_TYPE = 'review';

function mirakel_register_reviews() {
	register_post_type(
		MIRAKEL_REVIEW_TYPE,
		array(
			'labels'              => array(
				'name'               => 'Reviews',
				'singular_name'      => 'Review',
				'menu_name'          => 'Reviews',
				'add_new'            => 'Nieuwe review',
				'add_new_item'       => 'Nieuwe review toevoegen',
				'edit_item'          => 'Review bewerken',
				'new_item'           => 'Nieuwe review',
				'all_items'          => 'Alle reviews',
				'search_items'       => 'Reviews zoeken',
				'not_found'          => 'Geen reviews gevonden',
				'not_found_in_trash' => 'Geen reviews in de prullenbak',
				'enter_title_here'   => 'Naam',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 23,
			'menu_icon'           => 'dashicons-format-quote',
			'supports'            => array( 'title', 'page-attributes' ),
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'mirakel_register_reviews', 5 );

/** Fields of a review: the line under the name, the quote, a portrait and its alt text. */
function mirakel_review_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group(
		array(
			'key'      => 'group_mirakel_review',
			'title'    => 'Review',
			'position' => 'acf_after_title',
			'fields'   => array(
				array( 'key' => 'field_review_ondertitel', 'label' => 'Onder de naam', 'name' => 'review_ondertitel', 'type' => 'text', 'instructions' => 'Bijvoorbeeld "25 jaar bij Mirakel" of "Pedagogisch medewerker, Bovenkerkerweg".' ),
				array( 'key' => 'field_review_quote', 'label' => 'Quote', 'name' => 'review_quote', 'type' => 'textarea', 'rows' => 4, 'new_lines' => '', 'instructions' => 'Kort, in eigen woorden. Zonder aanhalingstekens: die zet de website er zelf omheen.' ),
				array( 'key' => 'field_review_foto', 'label' => 'Foto', 'name' => 'review_foto', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Een portret. De foto wordt rond. Zonder foto staat er een lege cirkel.' ),
				array( 'key' => 'field_review_foto_alt', 'label' => 'Alt-tekst foto', 'name' => 'review_foto_alt', 'type' => 'text', 'instructions' => 'Beschrijving voor zoekmachines en schermlezers, bijvoorbeeld "Portret van Renata".' ),
			),
			'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => MIRAKEL_REVIEW_TYPE ) ) ),
		)
	);
}
add_action( 'acf/init', 'mirakel_review_fields' );

/** The reviews picked in a "Reviews" field of the page being shown, in the picked order. */
function mirakel_picked_reviews( $name ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( ! $store || ! function_exists( 'get_field' ) ) {
		return array();
	}
	$posts = array();
	foreach ( (array) get_field( $name, $store, false ) as $id ) {
		if ( $id && 'publish' === get_post_status( (int) $id ) && MIRAKEL_REVIEW_TYPE === get_post_type( (int) $id ) ) {
			$posts[] = get_post( (int) $id );
		}
	}
	return $posts;
}

/** Werken bij, "Collega's aan het woord": one quote card per review. */
function mirakel_review_cards_careers() {
	foreach ( mirakel_picked_reviews( 'careers_reviews' ) as $post ) {
		$get   = fn( $name ) => (string) get_field( $name, $post->ID );
		$photo = (int) $get( 'review_foto' );
		$url   = $photo ? (string) wp_get_attachment_image_url( $photo, 'medium' ) : '';
		$quote = trim( $get( 'review_quote' ), " \t\n\r\"“”„" );
		echo '<figure class="tegel quote">' . "\n";
		echo '<figcaption class="wie">';
		if ( $url ) {
			echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $get( 'review_foto_alt' ) ) . '" style="object-fit:cover">';
		} else {
			echo '<img src="' . esc_url( mirakel_asset( 'svg/careers/collega-f9c42.svg' ) ) . '" alt="">';
		}
		echo '<div><b>' . esc_html( get_the_title( $post ) ) . '</b>';
		if ( '' !== $get( 'review_ondertitel' ) ) {
			echo '<span>' . esc_html( $get( 'review_ondertitel' ) ) . '</span>';
		}
		echo '</div></figcaption>' . "\n";
		if ( '' !== $quote ) {
			echo '<blockquote>' . esc_html( '“' . $quote . '”' ) . '</blockquote>' . "\n";
		}
		echo '</figure>' . "\n";
	}
}

/**
 * Once: turns the three quote cards of Werken bij into reviews (with the text and photo the page had) and picks
 * them there, in the same order.
 */
function mirakel_seed_reviews() {
	if ( get_option( 'mirakel_reviews_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$careers = mirakel_find_page( 'careers' );
	if ( ! $careers ) {
		return;
	}
	$design = '';
	// The old card fields: photo, alt text, name + line, quote (the design's text where the page had none).
	// A card without a name (the design's empty placeholders) does not become a review.
	$cards = array(
		array( 'careers_collegas_040', 'careers_collegas_041', 'careers_collegas_042', 'careers_collegas_043', '<b>Renata</b><span>jaar bij Mirakel</span>', 'Portret van Renata' ),
		array( 'careers_collegas_044', '', 'careers_collegas_045', 'careers_collegas_046', '<b></b><span>jaar bij Mirakel</span>', '' ),
		array( 'careers_collegas_047', '', 'careers_collegas_048', 'careers_collegas_049', '<b></b><span>jaar bij Mirakel</span>', '' ),
	);
	$ids = array();
	foreach ( $cards as $order => $c ) {
		list( $photo_key, $alt_key, $who_key, $quote_key, $who_default, $alt_default ) = $c;
		$meta  = fn( $key, $default ) => ( $key && metadata_exists( 'post', $careers->ID, $key ) ) ? (string) get_post_meta( $careers->ID, $key, true ) : $default;
		$who   = $meta( $who_key, $who_default );
		$name  = preg_match( '#<b>(.*?)</b>#s', $who, $m ) ? wp_strip_all_tags( $m[1] ) : wp_strip_all_tags( $who );
		$line  = preg_match( '#<span>(.*?)</span>#s', $who, $m ) ? wp_strip_all_tags( $m[1] ) : '';
		$quote = trim( wp_strip_all_tags( $meta( $quote_key, $design ) ), " \t\n\r\"“”„" );
		if ( '' === trim( $name ) ) {
			continue;
		}
		$id    = wp_insert_post(
			array(
				'post_type'   => MIRAKEL_REVIEW_TYPE,
				'post_status' => 'publish',
				'post_title'  => trim( $name ),
				'menu_order'  => $order,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_field( 'review_ondertitel', trim( $line ), $id );
		update_field( 'review_quote', $quote, $id );
		update_field( 'review_foto_alt', $meta( $alt_key, $alt_default ), $id );
		$photo = (int) $meta( $photo_key, 0 );
		if ( $photo && wp_attachment_is_image( $photo ) ) {
			update_field( 'review_foto', $photo, $id );
		}
		$ids[] = $id;
	}
	if ( ! metadata_exists( 'post', $careers->ID, 'careers_reviews' ) ) {
		update_field( 'careers_reviews', $ids, $careers->ID );
	}
	update_option( 'mirakel_reviews_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_reviews', 31 );

/** The reviews list in the admin: the line under the name next to it. */
function mirakel_review_columns( $columns ) {
	return array_slice( $columns, 0, 2, true ) + array( 'review_ondertitel' => 'Onder de naam' ) + array_slice( $columns, 2, null, true );
}
add_filter( 'manage_' . MIRAKEL_REVIEW_TYPE . '_posts_columns', 'mirakel_review_columns' );

function mirakel_review_column( $column, $post_id ) {
	if ( 'review_ondertitel' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'review_ondertitel', true ) );
	}
}
add_action( 'manage_' . MIRAKEL_REVIEW_TYPE . '_posts_custom_column', 'mirakel_review_column', 10, 2 );
