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
			$key = mirakel_key_for_page( (int) $id );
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

/** Prints the header navigation (the .nav block of the header). */
function mirakel_nav_menu() {
	echo '<nav class="nav" aria-label="Hoofdmenu">';
	foreach ( mirakel_menu_rows() as $row ) {
		list( $url, $key ) = mirakel_menu_target( $row['page'], $row['anchor'] );
		// An item that points at a section of a page (anchor) lights up only through its "also" list.
		$own     = ( $key && '' === $row['anchor'] ) ? array( $key ) : array();
		$current = array_merge( $own, $row['also'] );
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
 * The rows of an editable list (ACF repeater with a "text" field), or the design's rows when the editor has none.
 * Returns the texts in order.
 */
function mirakel_rows( $name, $defaults ) {
	$store = $GLOBALS['mirakel_field_store'] ?? null;
	$rows  = ( null !== $store && function_exists( 'get_field' ) ) ? get_field( $name, $store ) : null;
	if ( ! is_array( $rows ) || ! $rows ) {
		return $defaults;
	}
	$out = array();
	foreach ( $rows as $row ) {
		$text = trim( (string) ( $row['text'] ?? '' ) );
		if ( '' !== $text ) {
			$out[] = $text;
		}
	}
	return $out ? $out : $defaults;
}

/**
 * URL of a social media profile, from the Website settings page (field "site_<network>"), else the design's link.
 * Used by every link to that network, so one change updates the whole site.
 */
function mirakel_social_url( $network ) {
	$defaults = array(
		'instagram' => 'https://www.instagram.com/kinderopvangmirakelnl/',
	);
	$value = function_exists( 'get_field' ) ? get_field( 'site_' . $network, 'option' ) : '';
	return $value ? (string) $value : ( $defaults[ $network ] ?? '' );
}
