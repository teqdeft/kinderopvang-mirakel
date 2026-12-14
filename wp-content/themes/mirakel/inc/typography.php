<?php
/**
 * Typography on the finished page: a non-breaking space after the euro sign and inside phone numbers,
 * so "€ 10,92" and "020 661 30 35" never break over two lines. Only text between tags is touched
 * (no attributes, scripts or styles), so it also covers text saved in WordPress.
 */
defined( 'ABSPATH' ) || exit;

function mirakel_nbsp_text( $text ) {
	// € 10,92 / € 1.234
	$text = preg_replace( '/€\s+(?=\d)/u', "€\u{00A0}", $text );
	// Dutch phone numbers: 020 661 30 35, 0297 562340, 020 6613507, 06 12345678.
	return preg_replace_callback(
		'/(?<![\d\w])0\d{1,3}(?:[ \x{00A0}]\d{2,8}){1,4}(?![\d\w])/u',
		function ( $m ) {
			return str_replace( ' ', "\u{00A0}", $m[0] );
		},
		$text
	);
}

function mirakel_nbsp_html( $html ) {
	$parts = preg_split( '/(<script\b.*?<\/script>|<style\b.*?<\/style>|<textarea\b.*?<\/textarea>|<[^>]+>)/is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( ! is_array( $parts ) ) {
		return $html;
	}
	foreach ( $parts as $i => $part ) {
		if ( '' !== $part && '<' !== $part[0] ) {
			$parts[ $i ] = mirakel_nbsp_text( $part );
		}
	}
	return implode( '', $parts );
}

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		ob_start( 'mirakel_nbsp_html' );
	},
	99
);
