<?php
/**
 * Vacancies: the "Vacatures" post type. Each vacancy is a post with
 *   - its own page (/vacatures/<naam>/), built like the vacancy page of the design (templates/vacancy.php, fields
 *     "Vacaturepagina" in inc/acf-fields.php), and
 *   - card details (Vacaturekaart: colour and the facts on the card), used by the cards on Werken bij ("Wie we
 *     zoeken") and under "Andere vacatures" on each vacancy page.
 * The first vacancy (menu order) is the main one: links to "the vacancy page" of the design go to it.
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_VACANCY_TYPE = 'vacature';

function mirakel_register_vacancies() {
	register_post_type(
		MIRAKEL_VACANCY_TYPE,
		array(
			'labels'        => array(
				'name'               => 'Vacatures',
				'singular_name'      => 'Vacature',
				'menu_name'          => 'Vacatures',
				'add_new'            => 'Nieuwe vacature',
				'add_new_item'       => 'Nieuwe vacature toevoegen',
				'edit_item'          => 'Vacature bewerken',
				'new_item'           => 'Nieuwe vacature',
				'view_item'          => 'Vacature bekijken',
				'all_items'          => 'Alle vacatures',
				'search_items'       => 'Vacatures zoeken',
				'not_found'          => 'Geen vacatures gevonden',
				'not_found_in_trash' => 'Geen vacatures in de prullenbak',
				'enter_title_here'   => 'Functie, bijvoorbeeld "Pedagogisch professional kinderdagverblijf"',
			),
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array( 'slug' => 'vacatures', 'with_front' => false ),
			'menu_position' => 23,
			'menu_icon'     => 'dashicons-id-alt',
			'supports'      => array( 'title', 'page-attributes', 'revisions' ),
			'show_in_rest'  => false,
		)
	);
}
add_action( 'init', 'mirakel_register_vacancies', 5 );

/** All published vacancies, in menu order. */
function mirakel_vacancies() {
	return get_posts(
		array(
			'post_type'   => MIRAKEL_VACANCY_TYPE,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);
}

/** The main vacancy: links to the design's vacancy page go to it. */
function mirakel_main_vacancy() {
	$id = (int) get_option( 'mirakel_main_vacancy' );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_post( $id );
	}
	$all = mirakel_vacancies();
	return $all ? $all[0] : null;
}

/** The page of the vacancy with this slug (e.g. the BBL vacancy), else the main vacancy's page. */
function mirakel_vacancy_url( $slug ) {
	$post = get_page_by_path( $slug, OBJECT, MIRAKEL_VACANCY_TYPE );
	return ( $post && 'publish' === $post->post_status ) ? get_permalink( $post ) : mirakel_url( 'vacancy' );
}

/** The card colours of the design. */
function mirakel_vacancy_colours() {
	return array(
		'#baccf2' => 'Blauw',
		'#f7bdb6' => 'Roze',
		'#dce7d5' => 'Groen',
		'#dce6f5' => 'Lichtblauw',
	);
}

/** Card details of a vacancy: title, colour, facts (location, days, salary) and page URL. */
function mirakel_vacancy_card( $post ) {
	$get    = fn( $name ) => function_exists( 'get_field' ) ? get_field( $name, $post->ID ) : get_post_meta( $post->ID, $name, true );
	$texts  = function ( $rows ) {
		$out = array();
		foreach ( (array) $rows as $row ) {
			$text = trim( (string) ( is_array( $row ) ? ( $row['text'] ?? '' ) : $row ) );
			if ( '' !== $text ) {
				$out[] = $text;
			}
		}
		return $out;
	};
	$colour = (string) $get( 'vac_kleur' );
	return array(
		'title'  => get_the_title( $post ),
		'colour' => isset( mirakel_vacancy_colours()[ $colour ] ) ? $colour : '#baccf2',
		'facts'  => $texts( $get( 'vac_kenmerken' ) ),
		'short'  => $texts( $get( 'vac_kort' ) ),
		'url'    => get_permalink( $post ),
	);
}

/**
 * Werken bij, "Wie we zoeken": the picked vacancies (all vacancies until the field is saved).
 */
function mirakel_vacancy_cards_careers() {
	// At most six vacancies (Studio Ubique review, 11 Dec).
	foreach ( array_slice( mirakel_picked_locations( 'careers_vacatures', mirakel_vacancies() ), 0, 6 ) as $post ) {
		$c = mirakel_vacancy_card( $post );
		echo '<a class="tegel vac" href="' . esc_url( $c['url'] ) . '">';
		echo '<span class="kleur" style="background:' . esc_attr( $c['colour'] ) . ';"></span>';
		echo '<h3>' . esc_html( $c['title'] ) . '</h3>';
		if ( $c['facts'] ) {
			echo '<ul class="chips-v">';
			foreach ( $c['facts'] as $fact ) {
				echo '<li class="chip-v">' . esc_html( $fact ) . '</li>';
			}
			echo '</ul>';
		}
		echo '<span class="bekijk">Bekijk vacature →</span></a>' . "\n";
	}
}

/** The other vacancies of a vacancy (in menu order), for "Andere vacatures" before anything is picked. */
function mirakel_other_vacancies( $current ) {
	return array_values( array_filter( mirakel_vacancies(), fn( $p ) => (int) $p->ID !== (int) $current ) );
}

/**
 * Vacancy page, "Andere vacatures": the picked vacancies, each with its short facts ("Kort", else the first two
 * facts of the card).
 */
function mirakel_vacancy_cards_other() {
	$current = get_queried_object_id();
	foreach ( mirakel_picked_locations( 'vacancy_andere_vacatures', mirakel_other_vacancies( $current ) ) as $post ) {
		$c    = mirakel_vacancy_card( $post );
		$tags = $c['short'] ? $c['short'] : array_slice( $c['facts'], 0, 2 );
		echo '<article class="vacature"><h3>' . esc_html( $c['title'] ) . '</h3>';
		if ( $tags ) {
			echo '<div class="chips-rij">';
			foreach ( $tags as $tag ) {
				echo '<span class="tag">' . esc_html( $tag ) . '</span>';
			}
			echo '</div>';
		}
		echo '<a class="linkpijl" href="' . esc_url( $c['url'] ) . '" aria-label="' . esc_attr( 'Bekijk vacature: ' . $c['title'] ) . '">Bekijk vacature →</a></article>' . "\n";
	}
}

/** Card fields of a vacancy ("Vacaturekaart"), above the page fields. */
function mirakel_vacancy_card_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$list = fn( $key, $name, $label, $instructions ) => array(
		'key'          => $key,
		'label'        => $label,
		'name'         => $name,
		'type'         => 'repeater',
		'layout'       => 'table',
		'button_label' => 'Voeg regel toe',
		'instructions' => $instructions,
		'sub_fields'   => array( array( 'key' => $key . '_text', 'label' => 'Tekst', 'name' => 'text', 'type' => 'text' ) ),
	);
	acf_add_local_field_group(
		array(
			'key'        => 'group_mirakel_vacaturekaart',
			'title'      => 'Vacaturekaart',
			'menu_order' => -1,
			'position'   => 'acf_after_title',
			'fields'     => array(
				array( 'key' => 'field_vac_kleur', 'label' => 'Kleur', 'name' => 'vac_kleur', 'type' => 'select', 'choices' => mirakel_vacancy_colours(), 'default_value' => '#baccf2', 'instructions' => 'Het streepje boven de titel op de vacaturekaart.' ),
				$list( 'field_vac_kenmerken', 'vac_kenmerken', 'Kenmerken', 'Op de kaart op Werken bij, bijvoorbeeld de locatie, de dagen en het salaris.' ),
				$list( 'field_vac_kort', 'vac_kort', 'Kenmerken bij "Andere vacatures"', 'Korter, op de kaart onder andere vacatures. Leeg: de eerste twee kenmerken.' ),
			),
			'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => MIRAKEL_VACANCY_TYPE ) ) ),
		)
	);
}
add_action( 'acf/init', 'mirakel_vacancy_card_fields' );

/**
 * The vacancies of the design. The first is the vacancy page of the design; the others start as a copy of it with
 * their own title and facts, to be filled in by Mirakel.
 */
function mirakel_vacancy_seed_data() {
	return array(
		array( 'pedagogisch-professional-sport-bso', 'Pedagogisch professional sport BSO', '#baccf2', array( 'Pinoké, Amsterdamse Bos', '1 tot 5 middagen', '€ 2.681 tot € 3.684' ), array(), '' ),
		array( 'pedagogisch-professional-kinderdagverblijf', 'Pedagogisch professional kinderdagverblijf', '#f7bdb6', array( 'Radboud, Amsterdam Buitenveldert', '1 tot 5 dagen', '€ 2.681 tot € 3.684' ), array(), 'Pedagogisch professional<br> kinderdagverblijf, <span>Radboud.</span>' ),
		array( 'pedagogisch-medewerker-in-opleiding-bbl', 'Pedagogisch medewerker in opleiding (BBL)', '#dce7d5', array( 'Kinderdagverblijf of BSO', '1 dag per week naar school', '€ 2.555 tot € 3.425' ), array( 'Kinderdagverblijf of BSO', 'Mirakel betaalt je opleiding' ), 'Pedagogisch medewerker<br> in opleiding, <span>BBL.</span>' ),
	);
}

/**
 * Once: creates the vacancies. The first takes over the saved content of the old vacancy page (which goes to
 * draft; its address redirects to the new page), the others start as a copy of it.
 */
function mirakel_seed_vacancies() {
	if ( get_option( 'mirakel_vacancies_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	global $wpdb;
	$pages    = mirakel_templates();
	$old_page = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => $pages['vacancy']['template'],
			'number'      => 1,
			'post_status' => 'publish,draft,private',
		)
	);
	$old_page = $old_page ? $old_page[0] : null;
	$source   = $old_page ? $old_page->ID : 0;
	$rows     = fn( $list ) => array_map( fn( $t ) => array( 'text' => $t ), $list );
	$main     = 0;
	foreach ( mirakel_vacancy_seed_data() as $order => $d ) {
		list( $slug, $title, $colour, $facts, $short, $heading ) = $d;
		$found = get_page_by_path( $slug, OBJECT, MIRAKEL_VACANCY_TYPE );
		if ( $found ) {
			$main = $main ? $main : $found->ID;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => MIRAKEL_VACANCY_TYPE,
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
		if ( $source ) {
			$meta = $wpdb->get_results( $wpdb->prepare( "SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND ( meta_key LIKE %s OR meta_key LIKE %s )", $source, 'vacancy\_%', '\_vacancy\_%' ) );
			foreach ( $meta as $row ) {
				add_post_meta( $id, $row->meta_key, maybe_unserialize( $row->meta_value ) );
			}
		}
		if ( $heading ) {
			// Its own heading and facts; the rest of the page starts as the design's vacancy, to be rewritten.
			update_field( 'vacancy_vacature_006', $heading, $id );
			update_field( 'vacancy_vacature_007', '', $id );
			update_field( 'vacancy_vacature_011', $facts[0], $id );
			update_field( 'vacancy_vacature_013', $facts[1], $id );
			update_field( 'vacancy_vacature_015', $facts[2], $id );
		}
		update_field( 'vac_kleur', $colour, $id );
		update_field( 'vac_kenmerken', $rows( $facts ), $id );
		update_field( 'vac_kort', $rows( $short ), $id );
	}
	if ( $main ) {
		update_option( 'mirakel_main_vacancy', $main );
	}
	if ( $old_page && 'publish' === $old_page->post_status ) {
		update_option( 'mirakel_old_vacancy_slug', $old_page->post_name );
		wp_update_post( array( 'ID' => $old_page->ID, 'post_status' => 'draft' ) );
	}
	update_option( 'mirakel_vacancies_seeded', 1 );
	flush_rewrite_rules();
}
add_action( 'init', 'mirakel_seed_vacancies', 20 );

/** Once: fills the "Vacatures" pickers with the cards the pages show now. */
function mirakel_seed_vacancy_pickers() {
	if ( get_option( 'mirakel_vacancy_pickers_seeded' ) || ! get_option( 'mirakel_vacancies_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$ids     = fn( $posts ) => array_map( fn( $p ) => (int) $p->ID, $posts );
	$careers = mirakel_find_page( 'careers' );
	if ( $careers && ! metadata_exists( 'post', $careers->ID, 'careers_vacatures' ) ) {
		update_field( 'careers_vacatures', $ids( mirakel_vacancies() ), $careers->ID );
	}
	foreach ( mirakel_vacancies() as $post ) {
		if ( ! metadata_exists( 'post', $post->ID, 'vacancy_andere_vacatures' ) ) {
			update_field( 'vacancy_andere_vacatures', $ids( mirakel_other_vacancies( $post->ID ) ), $post->ID );
		}
	}
	update_option( 'mirakel_vacancy_pickers_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_vacancy_pickers', 31 );

/** The old vacancy page's address (e.g. /vacature/) goes to the main vacancy. */
function mirakel_redirect_old_vacancy() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$old = (string) get_option( 'mirakel_old_vacancy_slug' );
	if ( '' === $old ) {
		return;
	}
	$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = trim( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $base && 0 === strpos( $path . '/', $base . '/' ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	if ( $path === $old && mirakel_main_vacancy() ) {
		wp_safe_redirect( get_permalink( mirakel_main_vacancy() ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'mirakel_redirect_old_vacancy', 1 );

/**
 * A new vacancy (Vacatures → Add new) starts with the lists of the vacancy page (Wat je gaat doen, Wat we vragen,
 * Wat Mirakel biedt) filled in with the design's rows, ready to edit.
 */
function mirakel_new_vacancy_rows( $post_id, $post, $update ) {
	if ( $update || MIRAKEL_VACANCY_TYPE !== $post->post_type || ! function_exists( 'mirakel_rows_defaults' ) ) {
		return;
	}
	$defaults = mirakel_rows_defaults();
	if ( ! empty( $defaults['vacancy'] ) ) {
		mirakel_seed_post_rows( $post_id, $defaults['vacancy'] );
	}
}
add_action( 'wp_insert_post', 'mirakel_new_vacancy_rows', 10, 3 );
