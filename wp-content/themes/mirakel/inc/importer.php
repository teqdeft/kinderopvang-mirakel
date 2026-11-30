<?php
/**
 * Appearance → Mirakel setup: creates the pages with their templates, sets the front page and
 * pretty permalinks. Running it again only adds what is missing. Also runs once on theme activation.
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
	if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'mirakel_setup_done', MIRAKEL_VERSION );
	return $report;
}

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
