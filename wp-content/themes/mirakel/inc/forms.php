<?php
/**
 * The forms of the design, as Contact Form 7 forms (Contact → Contact Forms):
 *   sollicitatie  Werken bij, "Open sollicitatie"
 *   rondleiding   each location page, "Rondleiding aanvragen" (to that location's e-mail address)
 *   vacature      each vacancy page, "Solliciteer direct"
 *   rondleiding_pagina  the page "Rondleiding aanvragen" (page-templates/rondleiding.php), to info@
 *   contact       text pages with "Contactformulier tonen" on (page-templates/tekst.php, the page Contact), to info@
 *
 * The forms are created once with the markup of the design, so the page looks the same and the page scripts
 * (assets/js/pages) still do the checks and show the thank-you message. After that they are edited in Contact Form 7:
 * texts, fields, mail and messages. The templates print them with mirakel_form( 'key' ).
 */
defined( 'ABSPATH' ) || exit;

/** Where the application forms are sent (the address on the vacancy page). */
const MIRAKEL_HR_EMAIL = 'personeelszaken@kdvmirakel.nl';

/** Where the page "Rondleiding aanvragen" is sent (the address in the footer). */
const MIRAKEL_INFO_EMAIL = 'info@kdvmirakel.nl';

/** The forms: title, element id and class (the design's), form template, mail, extra settings. */
function mirakel_forms() {
	$button = function ( $label ) {
		return '<button class="knop dark" type="submit"><span class="blok">' . $label . '</span><span class="snede-pijl" aria-hidden="true"></span></button>';
	};
	$cv_types = 'filetypes:pdf|doc|docx limit:10mb';

	return array(
		'sollicitatie' => array(
			'title' => 'Open sollicitatie (Werken bij)',
			'id'    => 'sollicitatie',
			'class' => 'form',
			'form'  => implode(
				"\n",
				array(
					'<h2>Open sollicitatie</h2>',
					'<div class="veld">',
					'  <label for="s-naam">Naam</label>',
					'  [text* naam id:s-naam autocomplete:name placeholder "Voor- en achternaam"]',
					'</div>',
					'<div class="veld">',
					'  <label for="s-mail">E-mail</label>',
					'  [email* email id:s-mail autocomplete:email placeholder "naam@voorbeeld.nl"]',
					'</div>',
					'<div class="veld">',
					'  <label for="s-tel">Telefoon</label>',
					'  [tel telefoon id:s-tel autocomplete:tel placeholder "06 12345678"]',
					'</div>',
					'<div class="veld">',
					'  <label for="s-cv">CV</label>',
					'  <div class="cv" id="cv-zone">',
					'    <span id="cv-tekst">Sleep je CV hierheen of kies een bestand</span>',
					"    [file cv id:s-cv {$cv_types}]",
					'  </div>',
					'</div>',
					'<p class="status" id="s-status" aria-live="polite"></p>',
					'<div class="knoprij">',
					'  ' . $button( 'Verstuur' ),
					'</div>',
				)
			),
			'mail'  => array(
				'subject'     => 'Open sollicitatie van [naam]',
				'recipient'   => MIRAKEL_HR_EMAIL,
				'body'        => "Open sollicitatie via de website.\n\nNaam: [naam]\nE-mail: [email]\nTelefoon: [telefoon]\n\nHet cv zit als bijlage bij deze e-mail (als het is meegestuurd).\n\n-- \nVerstuurd via [_site_url]",
				'reply_to'    => '[naam] <[email]>',
				'attachments' => '[cv]',
			),
			'settings' => '',
		),
		'rondleiding' => array(
			'title' => 'Rondleiding aanvragen (locatiepagina)',
			'id'    => 'tour-form',
			'class' => '',
			'form'  => implode(
				"\n",
				array(
					'<h2>Rondleiding aanvragen</h2>',
					'<p class="uitleg">Kies een moment dat jou past. We nemen contact op.</p>',
					'<div class="veld">',
					'  <div class="regel"><label for="f-locatie">Locatie</label></div>',
					'  [text locatie id:f-locatie readonly]',
					'</div>',
					'<div class="veld">',
					'  <div class="regel"><label for="f-naam">Naam</label><span class="fout" id="e-naam" aria-live="polite"></span></div>',
					'  [text* naam id:f-naam autocomplete:name placeholder "Voor- en achternaam"]',
					'</div>',
					'<div class="veld">',
					'  <div class="regel"><label for="f-email">E-mail</label><span class="fout" id="e-email" aria-live="polite"></span></div>',
					'  [email* email id:f-email autocomplete:email placeholder "naam@voorbeeld.nl"]',
					'</div>',
					'<div class="veld">',
					'  <div class="regel"><label for="f-tel">Telefoon</label><span class="fout" id="e-tel" aria-live="polite"></span></div>',
					'  [tel* telefoon id:f-tel autocomplete:tel placeholder "06 12345678"]',
					'</div>',
					'<div class="veld">',
					'  <div class="regel"><label for="f-opvang">Opvangsoort en leeftijd kind</label><span class="fout" id="e-opvang" aria-live="polite"></span></div>',
					'  [text* opvang id:f-opvang placeholder "Bijvoorbeeld: kinderdagverblijf, 8 maanden"]',
					'</div>',
					'<div class="knoprij">',
					'  ' . $button( 'Rondleiding aanvragen' ),
					'</div>',
				)
			),
			'mail'  => array(
				'subject'     => 'Rondleiding aangevraagd: [locatie]',
				// [locatie-email]: the e-mail address in the contact list of the location page, else the site's.
				'recipient'   => '[locatie-email]',
				'body'        => "Aanvraag voor een rondleiding via de website.\n\nLocatie: [locatie]\nNaam: [naam]\nE-mail: [email]\nTelefoon: [telefoon]\nOpvangsoort en leeftijd kind: [opvang]\n\n-- \nVerstuurd via [_url]",
				'reply_to'    => '[naam] <[email]>',
				'attachments' => '',
			),
			'settings' => '',
		),
		// The page "Rondleiding aanvragen" (page-templates/rondleiding.php): the fields of the old site's form.
		'rondleiding_pagina' => array(
			'title' => 'Rondleiding aanvragen (pagina)',
			'id'    => 'rondleiding-form',
			'class' => 'rl-form',
			'form'  => implode(
				"\n",
				array(
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="rl-ouder">Naam ouder <i>*</i></label>[text* naam-ouder id:rl-ouder autocomplete:name]</div>',
					'  <div class="rl-veld"><label for="rl-kind">Naam kind <i>*</i></label>[text* naam-kind id:rl-kind]</div>',
					'</div>',
					'<fieldset class="rl-veld"><legend>Geslacht kind <i>*</i></legend>[radio geslacht use_label_element "Jongen" "Meisje"]</fieldset>',
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="rl-leeftijd">Leeftijd kind <i>*</i></label>[text* leeftijd id:rl-leeftijd placeholder "Bijvoorbeeld: 8 maanden"]</div>',
					'  <div class="rl-veld"><label for="rl-school">School</label>[text school id:rl-school]</div>',
					'</div>',
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="rl-tel">Telefoonnummer <i>*</i></label>[tel* telefoon id:rl-tel autocomplete:tel placeholder "06 12345678"]</div>',
					'  <div class="rl-veld"><label for="rl-email">E-mailadres <i>*</i></label>[email* email id:rl-email autocomplete:email placeholder "naam@voorbeeld.nl"]</div>',
					'</div>',
					'<fieldset class="rl-veld"><legend>Voorkeursdag rondleiding <i>*</i></legend>[radio dag use_label_element "Maandag" "Dinsdag" "Woensdag" "Donderdag" "Vrijdag"]</fieldset>',
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="rl-keuze1">Voorkeur vestiging, 1e keuze <i>*</i></label>[select* vestiging-1 id:rl-keuze1 first_as_label "Maak een keuze" "KDV Bovenkerkerweg" "KDV Radboud" "KDV de Stal" "KDV de Troetels" "BSO Bovenkerkerweg" "BSO Kalfjeslaan" "BSO Pinoké" "BSO de Stal" "BSO Vinkeveen"]</div>',
					'  <div class="rl-veld"><label for="rl-keuze2">Voorkeur vestiging, 2e keuze</label>[select vestiging-2 id:rl-keuze2 first_as_label "Maak een keuze" "KDV Bovenkerkerweg" "KDV Radboud" "KDV de Stal" "KDV de Troetels" "BSO Bovenkerkerweg" "BSO Kalfjeslaan" "BSO Pinoké" "BSO de Stal" "BSO Vinkeveen"]</div>',
					'</div>',
					'<div class="rl-veld"><label for="rl-opmerking">Opmerking</label>[textarea opmerking id:rl-opmerking x4 maxlength:2000]</div>',
					'<div class="knoprij">',
					'  ' . $button( 'Rondleiding aanvragen' ),
					'</div>',
				)
			),
			'mail'  => array(
				'subject'     => 'Rondleiding aangevraagd door [naam-ouder]',
				'recipient'   => MIRAKEL_INFO_EMAIL,
				'body'        => "Aanvraag voor een rondleiding via de website.\n\nNaam ouder: [naam-ouder]\nNaam kind: [naam-kind]\nGeslacht kind: [geslacht]\nLeeftijd kind: [leeftijd]\nSchool: [school]\nTelefoonnummer: [telefoon]\nE-mailadres: [email]\n\nVoorkeursdag: [dag]\nVoorkeur vestiging, 1e keuze: [vestiging-1]\nVoorkeur vestiging, 2e keuze: [vestiging-2]\n\nOpmerking:\n[opmerking]\n\n-- \nVerstuurd via [_url]",
				'reply_to'    => '[naam-ouder] <[email]>',
				'attachments' => '',
			),
			'settings' => '',
		),
		// Text pages (page-templates/tekst.php) with "Contactformulier tonen": the fields of the old site's contact form.
		'contact' => array(
			'title' => 'Contact (tekstpagina)',
			'id'    => 'contactformulier',
			'class' => 'rl-form',
			'form'  => implode(
				"\n",
				array(
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="ct-naam">Naam <i>*</i></label>[text* naam id:ct-naam autocomplete:name]</div>',
					'  <div class="rl-veld"><label for="ct-email">E-mailadres <i>*</i></label>[email* email id:ct-email autocomplete:email placeholder "naam@voorbeeld.nl"]</div>',
					'</div>',
					'<div class="rl-rij">',
					'  <div class="rl-veld"><label for="ct-tel">Telefoonnummer</label>[tel telefoon id:ct-tel autocomplete:tel placeholder "06 12345678"]</div>',
					'  <div class="rl-veld"><label for="ct-onderwerp">Onderwerp</label>[text onderwerp id:ct-onderwerp]</div>',
					'</div>',
					'<div class="rl-veld"><label for="ct-bericht">Je vraag of opmerking <i>*</i></label>[textarea* bericht id:ct-bericht x5 maxlength:3000]</div>',
					'<div class="knoprij">',
					'  ' . $button( 'Versturen' ),
					'</div>',
				)
			),
			'mail'  => array(
				'subject'     => 'Bericht via de website: [onderwerp]',
				'recipient'   => MIRAKEL_INFO_EMAIL,
				'body'        => "Bericht via het contactformulier van de website.\n\nNaam: [naam]\nE-mail: [email]\nTelefoon: [telefoon]\nOnderwerp: [onderwerp]\n\nBericht:\n[bericht]\n\n-- \nVerstuurd via [_url]",
				'reply_to'    => '[naam] <[email]>',
				'attachments' => '',
			),
			'settings' => '',
		),
		'vacature' => array(
			'title' => 'Sollicitatie (vacaturepagina)',
			'id'    => 'sollicitatieformulier',
			'class' => 'formkaart',
			'form'  => implode(
				"\n",
				array(
					// {thema} is the theme's assets folder (filled in when the form is printed).
					'<div class="label"><img src="{thema}/svg/vacancy/hero-4b333.svg" alt="">Solliciteer direct</div>',
					'<h2>Solliciteer in<span> twee minuten.</span></h2>',
					'<div class="veld">',
					'  <label for="f-vacature">Vacature</label>',
					'  [textarea vacature id:f-vacature class:invoer class:invoer--vast x1 readonly]',
					'</div>',
					'<div class="veldrij">',
					'  <div class="veld" data-veld="naam">',
					'    <label for="f-naam">Naam</label>',
					'    [text* naam id:f-naam class:invoer autocomplete:name minlength:2 placeholder "Voor- en achternaam"]',
					'    <p class="fout" id="e-naam"></p>',
					'  </div>',
					'  <div class="veld" data-veld="telefoon">',
					'    <label for="f-telefoon">Telefoon</label>',
					'    [tel* telefoon id:f-telefoon class:invoer autocomplete:tel placeholder "06 12345678"]',
					'    <p class="fout" id="e-telefoon"></p>',
					'  </div>',
					'</div>',
					'<div class="veld" data-veld="email">',
					'  <label for="f-email">E-mail</label>',
					'  [email* email id:f-email class:invoer autocomplete:email placeholder "naam@voorbeeld.nl"]',
					'  <p class="fout" id="e-email"></p>',
					'</div>',
					'<div class="veld" data-veld="cv">',
					'  <label for="f-cv" class="veldlabel">CV</label>',
					'  <div class="drop" id="drop">',
					'    <span id="cv-tekst">Sleep je CV hierheen of kies een bestand</span>',
					"    [file cv id:f-cv {$cv_types}]",
					'  </div>',
					'  <p class="fout" id="e-cv"></p>',
					'</div>',
					'<div class="veld">',
					'  <label for="f-motivatie">Korte motivatie</label>',
					'  [textarea motivatie id:f-motivatie class:invoer maxlength:2000 placeholder "Waarom wil je bij Mirakel werken?"]',
					'</div>',
					'<div class="akkoord-veld" data-veld="akkoord">',
					'  <div class="akkoord">',
					'    [acceptance akkoord]',
					'    <label for="f-akkoord">Ik ga akkoord met de bewaartermijn van mijn gegevens</label>',
					'  </div>',
					'  <p class="fout" id="e-akkoord"></p>',
					'</div>',
					'<div class="knoprij">',
					'  ' . $button( 'Verstuur sollicitatie' ),
					'</div>',
				)
			),
			'mail'  => array(
				'subject'     => 'Sollicitatie: [vacature] – [naam]',
				'recipient'   => MIRAKEL_HR_EMAIL,
				'body'        => "Sollicitatie via de website.\n\nVacature: [vacature]\nNaam: [naam]\nTelefoon: [telefoon]\nE-mail: [email]\n\nMotivatie:\n[motivatie]\n\nAkkoord met de bewaartermijn: ja\nHet cv zit als bijlage bij deze e-mail (als het is meegestuurd).\n\n-- \nVerstuurd via [_url]",
				'reply_to'    => '[naam] <[email]>',
				'attachments' => '[cv]',
			),
			// Unchecked "akkoord" is an error message (as in the design), not a disabled button.
			'settings' => 'acceptance_as_validation: on',
		),
	);
}

/** Dutch messages for all forms. */
function mirakel_form_messages() {
	return array(
		'mail_sent_ok'             => 'Bedankt, we hebben je bericht ontvangen.',
		'mail_sent_ng'             => 'Versturen is niet gelukt. Probeer het later opnieuw of bel ons op 020 661 30 35.',
		'validation_error'         => 'Niet alle velden zijn goed ingevuld. Kijk de velden met een melding na.',
		'spam'                     => 'Versturen is niet gelukt. Probeer het later opnieuw of bel ons op 020 661 30 35.',
		'accept_terms'             => 'Ga akkoord met hoe lang we je gegevens bewaren.',
		'invalid_required'         => 'Vul dit veld in.',
		'invalid_too_long'         => 'Deze tekst is te lang.',
		'invalid_too_short'        => 'Deze tekst is te kort.',
		'upload_failed'            => 'Het uploaden van je bestand is niet gelukt.',
		'upload_file_type_invalid' => 'Upload je cv als pdf- of Word-bestand.',
		'upload_file_too_large'    => 'Je cv is te groot. Het maximum is 10 MB.',
		'upload_failed_php_error'  => 'Het uploaden van je bestand is niet gelukt.',
		'invalid_email'            => 'Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.',
		'invalid_tel'              => 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12345678.',
	);
}

/** Create the forms that do not exist yet (once; after that they belong to Contact Form 7). */
function mirakel_seed_forms() {
	if ( ! function_exists( 'wpcf7_save_contact_form' ) ) {
		return;
	}
	$ids = (array) get_option( 'mirakel_forms', array() );
	$changed = false;
	foreach ( mirakel_forms() as $key => $def ) {
		if ( ! empty( $ids[ $key ] ) && get_post( $ids[ $key ] ) ) {
			continue;
		}
		$mail = array_merge(
			array(
				'active'             => true,
				'sender'             => '[_site_title] <wordpress@' . mirakel_form_domain() . '>',
				'additional_headers' => 'Reply-To: ' . $def['mail']['reply_to'],
				'use_html'           => false,
				'exclude_blank'      => false,
			),
			array_diff_key( $def['mail'], array( 'reply_to' => 1 ) )
		);
		$form = wpcf7_save_contact_form(
			array(
				'title'               => $def['title'],
				'locale'              => 'nl_NL',
				'form'                => $def['form'],
				'mail'                => $mail,
				'mail_2'              => array( 'active' => false ),
				'messages'            => array_merge( wpcf7_messages() ? array_map( fn( $m ) => $m['default'], wpcf7_messages() ) : array(), mirakel_form_messages() ),
				'additional_settings' => $def['settings'],
			)
		);
		if ( $form ) {
			$ids[ $key ] = $form->id();
			$changed     = true;
		}
	}
	if ( $changed ) {
		update_option( 'mirakel_forms', $ids );
	}
}
add_action( 'init', 'mirakel_seed_forms', 40 );

/** The site's domain without "www.", for the sender address. */
function mirakel_form_domain() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return preg_replace( '/^www\./', '', $host ? $host : 'localhost' );
}

/** Print a form (by key) with the element id and class of the design. */
function mirakel_form( $key ) {
	$defs = mirakel_forms();
	$ids  = (array) get_option( 'mirakel_forms', array() );
	if ( empty( $defs[ $key ] ) || empty( $ids[ $key ] ) || ! function_exists( 'wpcf7_contact_form' ) || ! wpcf7_contact_form( $ids[ $key ] ) ) {
		return;
	}
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
		wpcf7_enqueue_styles();
	}
	// The page's post as the current post: Contact Form 7 sends its id with the form (the vacancy or location).
	$queried = get_queried_object();
	if ( $queried instanceof WP_Post ) {
		$GLOBALS['post'] = $queried; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $queried );
	}
	$class = trim( $defs[ $key ]['class'] . ' mirakel-cf7' );
	// Contact Form 7 only adds the page's id inside "the loop"; the templates print outside it.
	global $wp_query;
	$loop                    = $wp_query->in_the_loop;
	$wp_query->in_the_loop   = true;
	echo do_shortcode( sprintf( '[contact-form-7 id="%d" html_id="%s" html_class="%s"]', (int) $ids[ $key ], esc_attr( $defs[ $key ]['id'] ), esc_attr( $class ) ) );
	$wp_query->in_the_loop = $loop;
}

// Contact Form 7's scripts and styles only on pages with a form (mirakel_form() loads them), and no extra <p>/<br>.
add_filter( 'wpcf7_load_js', '__return_false' );
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * The "akkoord" checkbox gets the id its label points to (Contact Form 7 puts the id on a wrapper), and {thema} in
 * the form becomes the theme's assets folder (so a picture in a form keeps working on another domain).
 */
function mirakel_form_elements( $html ) {
	$html = str_replace( '{thema}', MIRAKEL_URI . '/assets', $html );
	return preg_replace( '/<input(?![^>]*\sid=)([^>]*\bname="akkoord")/', '<input id="f-akkoord"$1', $html );
}
add_filter( 'wpcf7_form_elements', 'mirakel_form_elements' );

/** The vacancy or location of a page: [ 'vacature' => …, 'locatie' => …, 'locatie-email' => … ]. */
function mirakel_form_context( $post_id ) {
	$post = $post_id ? get_post( $post_id ) : null;
	$out  = array( 'vacature' => '', 'locatie' => '', 'locatie-email' => '' );
	if ( ! $post ) {
		return $out;
	}
	if ( defined( 'MIRAKEL_VACANCY_TYPE' ) && MIRAKEL_VACANCY_TYPE === $post->post_type ) {
		// The heading of the vacancy, e.g. "Pedagogisch professional sport BSO, Pinoké".
		$h1 = function_exists( 'get_field' ) ? (string) get_field( 'vacancy_vacature_006', $post->ID ) : '';
		$h1 = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '<br', ' <br', $h1 ) ) ) );
		$out['vacature'] = '' !== $h1 ? rtrim( $h1, '. ' ) : get_the_title( $post );
	}
	if ( defined( 'MIRAKEL_LOCATION_TYPE' ) && MIRAKEL_LOCATION_TYPE === $post->post_type && function_exists( 'mirakel_location_card' ) ) {
		$card            = mirakel_location_card( $post );
		$out['locatie']  = $card['city'] ? $card['name'] . ', ' . $card['city'] : $card['name'];
		$lines           = function_exists( 'get_field' ) ? (array) get_field( 'location_home_010_contact', $post->ID ) : array();
		foreach ( $lines as $row ) {
			$text = trim( (string) ( is_array( $row ) ? ( $row['text'] ?? '' ) : $row ) );
			if ( is_email( $text ) ) {
				$out['locatie-email'] = $text;
				break;
			}
		}
	}
	return $out;
}

/** Fill the read-only "Vacature" and "Locatie" fields with the page's vacancy or location. */
function mirakel_form_tag_values( $tag ) {
	$name = is_array( $tag ) ? ( $tag['name'] ?? '' ) : '';
	if ( in_array( $name, array( 'vacature', 'locatie' ), true ) && ! wp_doing_ajax() && ! defined( 'REST_REQUEST' ) ) {
		$context = mirakel_form_context( get_queried_object_id() );
		if ( '' !== $context[ $name ] ) {
			$tag['values'] = array( $context[ $name ] );
		}
	}
	return $tag;
}
add_filter( 'wpcf7_form_tag', 'mirakel_form_tag_values' );

/** On sending, take the vacancy and location from the page the form was sent from, not from the browser. */
function mirakel_form_posted_data( $data ) {
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	$post_id    = $submission ? (int) $submission->get_meta( 'container_post_id' ) : 0;
	$context    = mirakel_form_context( $post_id );
	foreach ( array( 'vacature', 'locatie' ) as $name ) {
		if ( array_key_exists( $name, $data ) && '' !== $context[ $name ] ) {
			$data[ $name ] = $context[ $name ];
		}
	}
	return $data;
}
add_filter( 'wpcf7_posted_data', 'mirakel_form_posted_data' );

/** [locatie-email] in a mail: the e-mail address of the location page the form was sent from, else the site's. */
function mirakel_form_special_mail_tags( $output, $name ) {
	if ( 'locatie-email' !== $name ) {
		return $output;
	}
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	$context    = mirakel_form_context( $submission ? (int) $submission->get_meta( 'container_post_id' ) : 0 );
	return '' !== $context['locatie-email'] ? $context['locatie-email'] : get_option( 'admin_email' );
}
add_filter( 'wpcf7_special_mail_tags', 'mirakel_form_special_mail_tags', 10, 2 );

/** Word CVs keep their name (Contact Form 7 renames unknown extensions to "….docx_.txt"); the forms accept only pdf/doc/docx. */
function mirakel_form_file_safelist( $safelist ) {
	return array_merge( (array) $safelist, array( 'doc', 'docx' ) );
}
add_filter( 'wpcf7_file_extension_safelist', 'mirakel_form_file_safelist' );
