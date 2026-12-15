<?php
/**
 * Wat kost het, "Rekenmodule": the calculator of Mirakel's supplier.
 *
 * The section shows only when the supplier's embed code is filled in on the page (ACF field "Code van de
 * rekenmodule"). Without it the section is left out and the button in the hero goes to the rates.
 */

defined( 'ABSPATH' ) || exit;

/** The supplier's embed code, or an empty string. */
function mirakel_reken_code() {
	return trim( (string) mirakel_get( 'costs_reken_code', '' ) );
}
