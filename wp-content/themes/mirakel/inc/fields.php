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
	if ( in_array( $key, array( 'site-header', 'site-footer', 'site-kom' ), true ) ) {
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

/**
 * Text with simple markup (strong, em, br, span, links). Prints through wp_kses_post.
 * A link to "#privacy" goes to the privacy page (Settings > Privacy), e.g. the footer's "Privacy en cookies".
 */
function mirakel_html( $key, $default, $label = '' ) {
	$html = (string) mirakel_field_value( $key, $default );
	if ( false !== strpos( $html, 'href="#privacy"' ) ) {
		$privacy = get_privacy_policy_url();
		if ( $privacy ) {
			$html = str_replace( 'href="#privacy"', 'href="' . esc_url( $privacy ) . '"', $html );
			if ( function_exists( 'mirakel_cookie_footer_link' ) ) {
				$html = mirakel_cookie_footer_link( $html );
			}
		}
	}
	echo wp_kses_post( $html );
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

/* ---------- Header menu ---------- */

/**
 * The menu items as the theme prints them: the editor's menu (ACF repeater "site_menu" on the Website settings),
 * or the design's menu (mirakel_menu_defaults()) while there is none. Each item:
 *   label        text or HTML (small)           page   Mirakel key ('daycare') or a page id (int) or null
 *   anchor       fragment without # or ''       dropdown  bool      mobile_only  bool
 *   also         Mirakel keys that light the item up     items  array of label / page / anchor
 */
function mirakel_menu_rows() {
	$rows = function_exists( 'get_field' ) ? get_field( 'site_menu', 'option' ) : null;
	if ( ! is_array( $rows ) || ! $rows ) {
		return mirakel_menu_defaults();
	}
	$keys = function ( $ids ) {
		$out = array();
		foreach ( (array) $ids as $id ) {
			// A page without a Mirakel template (a text page) is known as 'page-<id>' (mirakel_current()).
			$key = $id ? ( mirakel_key_for_page( (int) $id ) ?: 'page-' . (int) $id ) : null;
			if ( $key ) {
				$out[] = $key;
			}
		}
		return $out;
	};
	$item = function ( $row ) {
		return array(
			'label' => (string) ( $row['label'] ?? '' ),
			'page'  => ! empty( $row['link'] ) ? (int) $row['link'] : null,
			'anchor' => (string) ( $row['anchor'] ?? '' ),
		);
	};
	$out = array();
	foreach ( $rows as $row ) {
		$top            = $item( $row );
		$top['dropdown']    = ! empty( $row['dropdown'] );
		$top['mobile_only'] = ! empty( $row['mobile_only'] );
		$top['also']        = $keys( $row['also_active'] ?? array() );
		$top['items']       = array_map( $item, is_array( $row['items'] ?? null ) ? $row['items'] : array() );
		$out[]          = $top;
	}
	return $out;
}

/** The Mirakel key of a WordPress page that uses a Mirakel template (or the front page), else null. */
function mirakel_key_for_page( $id ) {
	if ( $id && (int) get_option( 'page_on_front' ) === (int) $id ) {
		return 'home';
	}
	$template = $id ? get_page_template_slug( $id ) : '';
	foreach ( mirakel_templates() as $key => $page ) {
		if ( $page['template'] && $template === $page['template'] ) {
			return $key;
		}
	}
	return null;
}

/**
 * URL of a menu target. $page: a Mirakel key, a page id or null (only the anchor, on this page).
 * Returns array( url, key ), key being the Mirakel key of the page or null.
 */
function mirakel_menu_target( $page, $anchor ) {
	$key = null;
	$url = '';
	if ( is_int( $page ) ) {
		$key = mirakel_key_for_page( $page );
		$url = $key ? mirakel_url( $key ) : (string) get_permalink( $page );
	} elseif ( is_string( $page ) && '' !== $page ) {
		$key = $page;
		$url = mirakel_url( $key );
	}
	if ( '' === $url ) {
		return array( '#' . $anchor, $key );
	}
	return array( $anchor ? $url . '#' . $anchor : $url, $key );
}

/** The page title of a menu item without a label. */
function mirakel_menu_label( $item ) {
	if ( '' !== $item['label'] ) {
		return $item['label'];
	}
	if ( is_int( $item['page'] ) ) {
		return get_the_title( $item['page'] );
	}
	$pages = mirakel_templates();
	return is_string( $item['page'] ) && isset( $pages[ $item['page'] ] ) ? $pages[ $item['page'] ]['title'] : '';
}

/** The keys a menu target counts as current on: its Mirakel key, or 'page-<id>' for another page. */
function mirakel_menu_keys( $page, $key ) {
	if ( $key ) {
		return array( $key );
	}
	return is_int( $page ) ? array( 'page-' . $page ) : array();
}

/** Prints the header navigation (the .nav block of the header). */
function mirakel_nav_menu() {
	echo '<nav class="nav" aria-label="Hoofdmenu">';
	foreach ( mirakel_menu_rows() as $row ) {
		list( $url, $key ) = mirakel_menu_target( $row['page'], $row['anchor'] );
		// An item that points at a section of a page (anchor) lights up only through its "also" list.
		$own     = '' === $row['anchor'] ? mirakel_menu_keys( $row['page'], $key ) : array();
		$current = array_merge( $own, $row['also'] );
		// A dropdown also lights up on the pages of its items (e.g. Over Mirakel on Onze werkwijze).
		foreach ( $row['dropdown'] ? $row['items'] : array() as $sub ) {
			if ( '' === $sub['anchor'] ) {
				list( , $sub_key ) = mirakel_menu_target( $sub['page'], '' );
				$current           = array_merge( $current, mirakel_menu_keys( $sub['page'], $sub_key ) );
			}
		}
		$class             = 'nav__link' . ( $row['mobile_only'] ? ' only-mobile' : '' );
		$label             = wp_kses_post( mirakel_menu_label( $row ) );
		if ( $row['dropdown'] ) {
			echo '<div class="nav__item' . ( $row['mobile_only'] ? ' only-mobile' : '' ) . '">';
			echo '<a class="nav__link" href="' . esc_url( $url ) . '"';
			mirakel_current( $current );
			echo '>' . $label . ' <img src="' . esc_url( mirakel_asset( 'svg/shared/chevron.svg' ) ) . '" alt=""></a>';
			echo '<div class="dropdown">';
			foreach ( $row['items'] as $sub ) {
				list( $sub_url ) = mirakel_menu_target( $sub['page'], $sub['anchor'] );
				echo '<a href="' . esc_url( $sub_url ) . '">' . wp_kses_post( mirakel_menu_label( $sub ) ) . '</a>';
			}
			echo '</div></div>';
		} else {
			echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"';
			mirakel_current( $current );
			echo '>' . $label . '</a>';
		}
	}
	echo '</nav>';
}

/**
 * Once: the design's menu is written into the Menu field, so the editor starts from the real menu (the page
 * links are picked from the pages). After that the field is the editor's own.
 */
function mirakel_seed_menu() {
	if ( get_option( 'mirakel_menu_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( ! get_field( 'site_menu', 'option' ) ) {
		$rows = array();
		foreach ( mirakel_menu_defaults() as $row ) {
			$rows[] = mirakel_seed_item( $row ) + array(
				'dropdown'    => $row['dropdown'],
				'mobile_only' => false,
				'also_active' => mirakel_seed_pages( $row['also'] ),
				'items'       => array_map( 'mirakel_seed_item', $row['items'] ),
			);
		}
		update_field( 'site_menu', $rows, 'option' );
	}
	update_option( 'mirakel_menu_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_menu', 30 );

/** A default item as ACF stores it: label, page id (or null) and anchor. */
function mirakel_seed_item( $item ) {
	$page = is_string( $item['page'] ) ? mirakel_find_page( $item['page'] ) : null;
	return array(
		'label'  => (string) $item['label'],
		'link'   => $page ? $page->ID : null,
		'anchor' => (string) $item['anchor'],
	);
}

/** Page ids of a list of Mirakel keys. */
function mirakel_seed_pages( $keys ) {
	$ids = array();
	foreach ( (array) $keys as $key ) {
		$page = mirakel_find_page( $key );
		if ( $page ) {
			$ids[] = $page->ID;
		}
	}
	return $ids;
}

/**
 * The rows of an editable list (ACF repeater with a "text" field), in order. The page's own rows once it has the
 * list (the design's rows are put in once, see mirakel_seed_rows(), so an emptied list stays empty); the design's
 * rows only for a page that has never had the list, or without ACF.
 */
function mirakel_rows( $name, $defaults ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( null === $store || ! function_exists( 'get_field' ) ) {
		return $defaults;
	}
	$saved = 'option' === $store ? false !== get_option( 'options_' . $name ) : metadata_exists( 'post', (int) $store, $name );
	if ( ! $saved ) {
		return $defaults;
	}
	$out = array();
	foreach ( (array) get_field( $name, $store ) as $row ) {
		$text = trim( (string) ( $row['text'] ?? '' ) );
		if ( '' !== $text ) {
			$out[] = $text;
		}
	}
	return $out;
}

/**
 * The questions of an FAQ accordion (ACF repeater "vraag" + "antwoord"), in order; like mirakel_rows(), the
 * design's questions only until the page has the list. A row without a question is left out.
 */
function mirakel_faq_rows( $name, $defaults ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( null === $store || ! function_exists( 'get_field' ) ) {
		return $defaults;
	}
	$saved = 'option' === $store ? false !== get_option( 'options_' . $name ) : metadata_exists( 'post', (int) $store, $name );
	if ( ! $saved ) {
		return $defaults;
	}
	$out = array();
	foreach ( (array) get_field( $name, $store ) as $row ) {
		$question = trim( (string) ( $row['vraag'] ?? '' ) );
		if ( '' !== $question ) {
			$out[] = array( 'vraag' => $question, 'antwoord' => (string) ( $row['antwoord'] ?? '' ) );
		}
	}
	return $out;
}

/**
 * The rows of an editable table (ACF repeater with a text field per column: kolom_1, kolom_2, ...), in order;
 * like mirakel_rows(), the design's rows only until the page has the table. An empty row is left out.
 */
function mirakel_table_rows( $name, $defaults ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( null === $store || ! function_exists( 'get_field' ) ) {
		return $defaults;
	}
	$saved = 'option' === $store ? false !== get_option( 'options_' . $name ) : metadata_exists( 'post', (int) $store, $name );
	if ( ! $saved ) {
		return $defaults;
	}
	$columns = $defaults ? array_keys( $defaults[0] ) : array();
	$out     = array();
	foreach ( (array) get_field( $name, $store ) as $row ) {
		$clean = array();
		foreach ( $columns as $column ) {
			$clean[ $column ] = trim( (string) ( $row[ $column ] ?? '' ) );
		}
		if ( '' !== implode( '', $clean ) ) {
			$out[] = $clean;
		}
	}
	return $out;
}

/**
 * The answer of an FAQ row: simple markup allowed; a blank line starts a new paragraph, a line break is kept.
 * Inside an answer that is itself one <p> ($paragraphs false), a blank line becomes a double line break.
 */
function mirakel_faq_answer( $text, $paragraphs = true ) {
	$parts = preg_split( '/\R\s*\R/', trim( (string) $text ) );
	echo wp_kses_post( implode( $paragraphs ? '</p><p>' : '<br><br>', array_map( 'nl2br', $parts ) ) );
}

/**
 * One contact line, linked by what it holds: an e-mail address → mailto:, a phone number → tel: (Dutch numbers
 * as +31). Anything else is plain text.
 */
function mirakel_contact_line( $text ) {
	if ( preg_match( '/[\w.+-]+@[\w-]+(\.[\w-]+)+/', $text, $m ) ) {
		echo '<a href="' . esc_url( 'mailto:' . $m[0] ) . '">' . esc_html( $text ) . '</a>';
		return;
	}
	if ( preg_match( '/\+?\d[\d\s\-–]{7,}\d/u', $text, $m ) ) {
		$digits = preg_replace( '/\D/', '', $m[0] );
		$tel    = 0 === strpos( $m[0], '+' ) ? '+' . $digits : ( 0 === strpos( $digits, '0' ) ? '+31' . substr( $digits, 1 ) : $digits );
		echo '<a href="' . esc_url( 'tel:' . $tel ) . '">' . esc_html( $text ) . '</a>';
		return;
	}
	echo esc_html( $text );
}

/**
 * Puts the design's rows into every list field of the Mirakel pages that does not have them yet, so the editor
 * shows the real text to change instead of an empty list. Runs again when the theme adds a list.
 */
/**
 * Fill a post's lists that have no saved value yet. A list that replaced single text fields starts with the text
 * that was saved in those fields (e.g. vacancy_functie_021 … for vacancy_functie_021_lijst), else the design's rows.
 */
function mirakel_seed_post_rows( $post_id, $lists ) {
	foreach ( $lists as $name => $rows ) {
		if ( metadata_exists( 'post', $post_id, $name ) ) {
			continue;
		}
		if ( preg_match( '/^(.+_)(\d{3})_lijst$/', $name, $m ) ) {
			foreach ( $rows as $i => $row ) {
				$old = $m[1] . sprintf( '%03d', (int) $m[2] + 2 * $i );
				if ( metadata_exists( 'post', $post_id, $old ) ) {
					$rows[ $i ] = (string) get_post_meta( $post_id, $old, true );
				}
			}
		}
		update_field( $name, array_map( fn( $row ) => is_array( $row ) ? $row : array( 'text' => $row ), $rows ), $post_id );
	}
}

function mirakel_seed_rows() {
	if ( ! function_exists( 'update_field' ) || ! function_exists( 'mirakel_rows_defaults' ) ) {
		return;
	}
	$defaults = mirakel_rows_defaults();
	$version  = md5( wp_json_encode( array_map( 'array_keys', $defaults ) ) );
	if ( get_option( 'mirakel_rows_seeded' ) === $version ) {
		return;
	}
	foreach ( $defaults as $key => $lists ) {
		// The vacancy page's lists belong to every vacancy, not only the main one.
		$pages = 'vacancy' === $key && function_exists( 'mirakel_vacancies' ) ? mirakel_vacancies() : array_filter( array( mirakel_find_page( $key ) ) );
		foreach ( $pages as $page ) {
			mirakel_seed_post_rows( $page->ID, $lists );
		}
	}
	update_option( 'mirakel_rows_seeded', $version );
}
add_action( 'init', 'mirakel_seed_rows', 30 );

/**
 * Footer menu (Website settings → Footer → Footermenu): label, page and anchor per item, like the header menu.
 * An item without page and anchor prints as plain text. The rows start as the design's chips (seeded once).
 */
function mirakel_footer_menu() {
	$rows = function_exists( 'get_field' ) ? get_field( 'site_footer_menu', 'option' ) : null;
	if ( ! function_exists( 'get_field' ) ) {
		$rows = array_map( 'mirakel_seed_item', mirakel_footer_menu_defaults() );
	}
	foreach ( (array) $rows as $row ) {
		$page   = isset( $row['link'] ) && $row['link'] ? (int) ( is_object( $row['link'] ) ? $row['link']->ID : $row['link'] ) : null;
		$anchor = trim( (string) ( $row['anchor'] ?? '' ), "# \t" );
		$label  = trim( (string) ( $row['label'] ?? '' ) );
		if ( '' === $label && $page ) {
			$label = get_the_title( $page );
		}
		if ( '' === $label ) {
			continue;
		}
		if ( ! $page && '' === $anchor ) {
			echo '<span class="chip">' . esc_html( $label ) . "</span>\n";
			continue;
		}
		list( $url ) = mirakel_menu_target( $page, $anchor );
		echo '<a class="chip" href="' . esc_url( $url ) . '">' . esc_html( $label ) . "</a>\n";
	}
}

/** Puts the design's footer menu into the Website settings once, so the editor starts from it. */
function mirakel_seed_footer_menu() {
	if ( get_option( 'mirakel_footer_menu_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	if ( ! get_field( 'site_footer_menu', 'option' ) ) {
		update_field( 'site_footer_menu', array_map( 'mirakel_seed_item', mirakel_footer_menu_defaults() ), 'option' );
	}
	update_option( 'mirakel_footer_menu_seeded', 1 );
}
add_action( 'init', 'mirakel_seed_footer_menu', 30 );

/**
 * URL of a social media profile, from the Website settings page (field "site_<network>"), else the design's link.
 * Used by every link to that network, so one change updates the whole site.
 */
function mirakel_social_url( $network ) {
	$defaults = array(
		'instagram' => 'https://www.instagram.com/kinderopvangmirakelnl/',
		'facebook'  => '#',
		'linkedin'  => '#',
	);
	$value = function_exists( 'get_field' ) ? get_field( 'site_' . $network, 'option' ) : '';
	return $value ? (string) $value : ( $defaults[ $network ] ?? '' );
}

/**
 * Whether a field has a text to show: a saved text, or (never saved) the design's text. A field the editor
 * emptied counts as empty here, so a block can be left out (mirakel_field_value() falls back to the design).
 */
function mirakel_field_filled( $name ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	if ( is_numeric( $store ) && metadata_exists( 'post', (int) $store, $name ) ) {
		return '' !== trim( (string) get_post_meta( (int) $store, $name, true ) );
	}
	return true;
}
