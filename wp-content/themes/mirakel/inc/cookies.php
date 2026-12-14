<?php
/**
 * Cookie banner: one consent for the whole site (replaces the old site's two banners, NL and EN).
 *
 * Categories: noodzakelijk (always on), statistieken, marketing (embedded content such as Instagram,
 * YouTube or Google Maps). The choice is kept for 6 months in the cookie "mirakel_cookies".
 *
 * Scripts that set cookies must wait for consent. Two ways:
 * - Website settings → Cookiemelding: paste the code (e.g. Google Analytics) in the field of its category.
 * - In a template: mirakel_cookie_script( 'statistieken', '<script>…</script>' ).
 * Both print the code as type="text/plain"; assets/js/cookies.js runs it once the visitor agrees.
 * JavaScript can ask window.mirakelCookies.has( 'marketing' ) or listen for the "mirakel:cookies" event.
 *
 * Any link to "#cookie-instellingen" opens the settings again; the footer gets one next to "Privacy en cookies".
 */

defined( 'ABSPATH' ) || exit;

const MIRAKEL_COOKIE_NAME    = 'mirakel_cookies';
const MIRAKEL_COOKIE_VERSION = '1'; // raise to ask every visitor again (e.g. after adding a new kind of cookie)

/** A Cookiemelding setting from Website settings, or its default. */
function mirakel_cookie_setting( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( 'cookie_' . $name, 'option' );
	if ( null === $value || '' === $value ) {
		return $default;
	}
	return $value;
}

function mirakel_cookies_enabled() {
	return (bool) mirakel_cookie_setting( 'actief', true );
}

/** Prints code that may only run after consent for $categorie ('statistieken' or 'marketing'). */
function mirakel_cookie_script( $categorie, $code ) {
	$categorie = in_array( $categorie, array( 'statistieken', 'marketing' ), true ) ? $categorie : 'marketing';
	// <script> tags become inert text/plain blocks; cookies.js copies them into live scripts after consent.
	$code = preg_replace_callback(
		'#<script\b([^>]*)>#i',
		function ( $m ) use ( $categorie ) {
			$attrs = preg_replace( '#\stype=("|\')[^"\']*\1#i', '', $m[1] );
			return '<script type="text/plain" data-cookie-categorie="' . $categorie . '"' . $attrs . '>';
		},
		(string) $code
	);
	echo $code; // phpcs:ignore WordPress.Security.EscapeOutput -- editor-supplied tracking code (edit_pages capability)
}

/** The code pasted in Website settings, held back until consent. */
function mirakel_cookie_settings_scripts() {
	if ( ! mirakel_cookies_enabled() ) {
		return;
	}
	foreach ( array( 'statistieken', 'marketing' ) as $categorie ) {
		$code = trim( (string) mirakel_cookie_setting( $categorie . '_code', '' ) );
		if ( '' !== $code ) {
			mirakel_cookie_script( $categorie, $code );
		}
	}
}
add_action( 'wp_footer', 'mirakel_cookie_settings_scripts', 30 );

function mirakel_cookie_assets() {
	if ( ! mirakel_cookies_enabled() ) {
		return;
	}
	wp_enqueue_style( 'mirakel-cookies', MIRAKEL_URI . '/assets/css/cookies.css', array(), mirakel_asset_version( 'assets/css/cookies.css' ) );
	wp_enqueue_script( 'mirakel-cookies', MIRAKEL_URI . '/assets/js/cookies.js', array(), mirakel_asset_version( 'assets/js/cookies.js' ), true );
	wp_localize_script(
		'mirakel-cookies',
		'mirakelCookieConfig',
		array(
			'naam'   => MIRAKEL_COOKIE_NAME,
			'versie' => MIRAKEL_COOKIE_VERSION,
			'dagen'  => 182,
			'pad'    => wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ?: '/',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mirakel_cookie_assets', 20 );

/** The banner, first in <body> so keyboard and screen reader users meet it first. Hidden until cookies.js shows it. */
function mirakel_cookie_banner() {
	if ( ! mirakel_cookies_enabled() ) {
		return;
	}
	$titel   = mirakel_cookie_setting( 'titel', 'Cookies op deze website' );
	$tekst   = mirakel_cookie_setting( 'tekst', 'We gebruiken noodzakelijke cookies om de website goed te laten werken. Met jouw toestemming meten we ook hoe de website wordt gebruikt en tonen we inhoud van bijvoorbeeld Instagram en Google Maps.' );
	$privacy = get_privacy_policy_url();
	$cats    = array(
		'noodzakelijk' => array( 'Noodzakelijk', mirakel_cookie_setting( 'noodzakelijk_uitleg', 'Nodig om de website en formulieren te laten werken. Deze staan altijd aan.' ) ),
		'statistieken' => array( 'Statistieken', mirakel_cookie_setting( 'statistieken_uitleg', 'Anonieme cijfers over het bezoek, zodat we de website kunnen verbeteren.' ) ),
		'marketing'    => array( 'Externe inhoud', mirakel_cookie_setting( 'marketing_uitleg', 'Inhoud van andere websites, zoals Instagram-berichten, video’s en kaarten. Die websites kunnen cookies plaatsen.' ) ),
	);
	?>
<div class="mc" id="mirakel-cookies" role="region" aria-labelledby="mc-titel" hidden>
	<div class="mc-kaart">
		<h2 class="mc-titel" id="mc-titel"><?php echo esc_html( $titel ); ?></h2>
		<p class="mc-tekst"><?php echo esc_html( $tekst ); ?><?php if ( $privacy ) : ?> <a href="<?php echo esc_url( $privacy ); ?>">Lees meer in ons privacy- en cookiebeleid</a>.<?php endif; ?></p>
		<form class="mc-keuzes" id="mc-keuzes" hidden>
			<fieldset>
				<legend class="mc-verborgen">Kies welke cookies je toestaat</legend>
				<?php foreach ( $cats as $id => $cat ) : ?>
				<div class="mc-keuze">
					<input type="checkbox" class="mc-schakel" id="mc-<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>"<?php echo 'noodzakelijk' === $id ? ' checked disabled' : ''; ?> aria-describedby="mc-<?php echo esc_attr( $id ); ?>-uitleg">
					<label for="mc-<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $cat[0] ); ?><?php echo 'noodzakelijk' === $id ? ' <span class="mc-altijd">(altijd aan)</span>' : ''; ?></label>
					<p id="mc-<?php echo esc_attr( $id ); ?>-uitleg"><?php echo esc_html( $cat[1] ); ?></p>
				</div>
				<?php endforeach; ?>
			</fieldset>
		</form>
		<div class="mc-knoppen">
			<button type="button" class="mc-knop mc-vol" data-mc="alles">Alles accepteren</button>
			<button type="button" class="mc-knop mc-rand" data-mc="noodzakelijk">Alleen noodzakelijk</button>
			<button type="button" class="mc-knop mc-rand" data-mc="opslaan" hidden>Keuze opslaan</button>
			<button type="button" class="mc-link" data-mc="instellingen" aria-expanded="false" aria-controls="mc-keuzes">Zelf kiezen</button>
		</div>
	</div>
</div>
	<?php
}
add_action( 'wp_body_open', 'mirakel_cookie_banner', 5 );

/** Website settings → Cookiemelding. */
function mirakel_cookie_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$f = function ( $name, $label, $type, $extra = array() ) {
		return array_merge(
			array(
				'key'   => 'field_cookie_' . $name,
				'name'  => 'cookie_' . $name,
				'label' => $label,
				'type'  => $type,
			),
			$extra
		);
	};
	acf_add_local_field_group(
		array(
			'key'        => 'group_mirakel_cookies',
			'title'      => 'Cookiemelding',
			'fields'     => array(
				$f( 'actief', 'Cookiemelding tonen', 'true_false', array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Zet dit alleen uit als een cookieplugin de melding overneemt.' ) ),
				$f( 'titel', 'Titel', 'text', array( 'placeholder' => 'Cookies op deze website' ) ),
				$f( 'tekst', 'Tekst', 'textarea', array( 'rows' => 3, 'new_lines' => '', 'instructions' => 'Leeg laten voor de standaardtekst. Een link naar de privacypagina komt er vanzelf achter.' ) ),
				$f( 'noodzakelijk_uitleg', 'Uitleg noodzakelijke cookies', 'text' ),
				$f( 'statistieken_uitleg', 'Uitleg statistieken', 'text' ),
				$f( 'marketing_uitleg', 'Uitleg externe inhoud', 'text' ),
				$f( 'statistieken_code', 'Code voor statistieken', 'textarea', array( 'rows' => 5, 'new_lines' => '', 'instructions' => 'Bijvoorbeeld de code van Google Analytics. Die draait pas als de bezoeker statistieken toestaat.' ) ),
				$f( 'marketing_code', 'Code voor externe inhoud', 'textarea', array( 'rows' => 5, 'new_lines' => '', 'instructions' => 'Code die cookies van andere partijen plaatst. Die draait pas na toestemming voor externe inhoud.' ) ),
			),
			'location'   => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'mirakel-settings' ) ) ),
			'menu_order' => 20,
		)
	);
}
add_action( 'acf/init', 'mirakel_cookie_fields', 20 );

/**
 * Footer: a "Cookie-instellingen" link after the privacy link in the © line, unless the text already has one.
 */
function mirakel_cookie_footer_link( $html ) {
	if ( ! mirakel_cookies_enabled() || false !== strpos( $html, '#cookie-instellingen' ) ) {
		return $html;
	}
	$privacy = get_privacy_policy_url();
	if ( ! $privacy ) {
		return $html;
	}
	$pattern = '#(<a\s[^>]*href="' . preg_quote( esc_url( $privacy ), '#' ) . '"[^>]*>(.*?)</a>)#is';
	return preg_replace_callback(
		$pattern,
		function ( $m ) {
			$label = strtoupper( $m[2] ) === $m[2] ? 'COOKIE-INSTELLINGEN' : 'Cookie-instellingen';
			return $m[1] . '     <a href="#cookie-instellingen">' . $label . '</a>';
		},
		$html,
		1
	);
}
