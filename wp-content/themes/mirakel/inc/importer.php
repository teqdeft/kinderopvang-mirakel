<?php
/**
 * Appearance → Mirakel setup: creates the pages with their templates, sets the front page and
 * pretty permalinks. Running it again only adds what is missing. Also runs once on theme activation.
 * Pages from before the Dutch translation get their Dutch slug and title; their old URLs redirect.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Creates the missing pages. Returns a list of [ key, title, status ] rows.
 */
function mirakel_run_setup() {
	$report = array();
	foreach ( mirakel_templates() as $key => $page ) {
		$existing = mirakel_find_page( $key );
		if ( 'home' === $key && ! $existing ) {
			$found    = get_page_by_path( $page['slug'] );
			$existing = $found ? $found : null;
		}
		if ( $existing ) {
			$report[] = array( $key, $page['title'], __( 'bestond al', 'mirakel' ) );
			$id       = $existing->ID;
		} else {
			$id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $page['title'],
					'post_name'   => $page['slug'],
				)
			);
			if ( is_wp_error( $id ) || ! $id ) {
				$report[] = array( $key, $page['title'], __( 'kon niet worden aangemaakt', 'mirakel' ) );
				continue;
			}
			if ( $page['template'] ) {
				update_post_meta( $id, '_wp_page_template', $page['template'] );
			}
			$report[] = array( $key, $page['title'], __( 'aangemaakt', 'mirakel' ) );
		}
		if ( 'home' === $key ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}
	mirakel_translate_pages();
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'mirakel_setup_done', MIRAKEL_VERSION );
	return $report;
}

/**
 * Slugs and titles the pages had before the site was translated to Dutch (theme 1.0.0).
 */
function mirakel_legacy_pages() {
	return array(
		'daycare'  => array( 'slug' => 'daycare', 'title' => 'Daycare' ),
		'location' => array( 'slug' => 'location-bovenkerkerweg', 'title' => 'Location Bovenkerkerweg' ),
		'costs'    => array( 'slug' => 'costs', 'title' => 'What does it cost' ),
		'careers'  => array( 'slug' => 'careers', 'title' => 'Careers' ),
		'about'    => array( 'slug' => 'about', 'title' => 'About Mirakel' ),
		'vacancy'  => array( 'slug' => 'vacancy', 'title' => 'Vacancy' ),
	);
}

/**
 * Gives pages that still have their English (theme 1.0.0) slug or title the Dutch one, and sets the
 * site language to Dutch when it is still the default. Slugs or titles changed by hand are left alone.
 * Returns the number of pages changed.
 */
function mirakel_translate_pages() {
	$pages   = mirakel_templates();
	$changed = 0;
	foreach ( mirakel_legacy_pages() as $key => $old ) {
		$page = mirakel_find_page( $key );
		if ( ! $page || empty( $pages[ $key ] ) ) {
			continue;
		}
		$update = array();
		if ( $old['slug'] === $page->post_name && $pages[ $key ]['slug'] !== $old['slug'] ) {
			$update['post_name'] = $pages[ $key ]['slug'];
		}
		if ( $old['title'] === $page->post_title ) {
			$update['post_title'] = $pages[ $key ]['title'];
		}
		if ( $update ) {
			$update['ID'] = $page->ID;
			wp_update_post( $update );
			$changed++;
		}
	}
	if ( ! get_option( 'WPLANG' ) && in_array( 'nl_NL', get_available_languages(), true ) ) {
		update_option( 'WPLANG', 'nl_NL' );
	}
	return $changed;
}

/**
 * Sites set up with an older theme version get the Dutch page names once, on the first request
 * after the update (also after a database copy from before the translation is imported).
 */
function mirakel_maybe_upgrade() {
	$done = get_option( 'mirakel_setup_done' );
	if ( ! $done || version_compare( $done, MIRAKEL_VERSION, '>=' ) ) {
		return;
	}
	mirakel_translate_pages();
	flush_rewrite_rules();
	update_option( 'mirakel_setup_done', MIRAKEL_VERSION );
}
add_action( 'init', 'mirakel_maybe_upgrade', 20 );

/**
 * Old English page URLs (/careers/, /costs/, ...) redirect permanently to the Dutch pages.
 */
function mirakel_redirect_legacy_urls() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$uri  = wp_unslash( $_SERVER['REQUEST_URI'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = trim( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $base && 0 === strpos( $path . '/', $base . '/' ) ) {
		$path = trim( substr( $path, strlen( $base ) ), '/' );
	}
	foreach ( mirakel_legacy_pages() as $key => $old ) {
		if ( $old['slug'] === $path && mirakel_find_page( $key ) ) {
			$query = wp_parse_url( $uri, PHP_URL_QUERY );
			wp_safe_redirect( mirakel_url( $key ) . ( $query ? '?' . $query : '' ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'mirakel_redirect_legacy_urls', 1 );

/**
 * First activation: run the setup once.
 */
function mirakel_setup_on_activation() {
	if ( ! get_option( 'mirakel_setup_done' ) ) {
		mirakel_run_setup();
	}
}
add_action( 'after_switch_theme', 'mirakel_setup_on_activation' );

/**
 * Admin page.
 */
function mirakel_setup_menu() {
	add_theme_page( __( 'Mirakel instellen', 'mirakel' ), __( 'Mirakel instellen', 'mirakel' ), 'manage_options', 'mirakel-setup', 'mirakel_setup_page' );
}
add_action( 'admin_menu', 'mirakel_setup_menu' );

function mirakel_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$report = null;
	if ( isset( $_POST['mirakel_run_setup'] ) && check_admin_referer( 'mirakel_setup' ) ) {
		$report = mirakel_run_setup();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Mirakel instellen', 'mirakel' ); ?></h1>
		<p><?php esc_html_e( "Maakt de zeven Mirakel-pagina's aan met hun sjablonen, zet Home als voorpagina en zet nette permalinks aan. Pagina's die al bestaan blijven ongemoeid.", 'mirakel' ); ?></p>
		<?php if ( $report ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Instellen voltooid.', 'mirakel' ); ?></p></div>
		<?php endif; ?>
		<table class="widefat striped" style="max-width:760px">
			<thead><tr><th><?php esc_html_e( 'Pagina', 'mirakel' ); ?></th><th><?php esc_html_e( 'Sjabloon', 'mirakel' ); ?></th><th><?php esc_html_e( 'Status', 'mirakel' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( mirakel_templates() as $key => $page ) : $p = mirakel_find_page( $key ); ?>
				<tr>
					<td><?php echo $p ? '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>' : esc_html( $page['title'] ); ?></td>
					<td><code><?php echo esc_html( $page['template'] ? $page['template'] : 'front-page.php' ); ?></code></td>
					<td><?php echo $p ? esc_html__( 'OK', 'mirakel' ) : esc_html__( 'ontbreekt', 'mirakel' ); ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<form method="post" style="margin-top:16px">
			<?php wp_nonce_field( 'mirakel_setup' ); ?>
			<button class="button button-primary" name="mirakel_run_setup" value="1"><?php esc_html_e( 'Instellen uitvoeren', 'mirakel' ); ?></button>
		</form>
	</div>
	<?php
}
