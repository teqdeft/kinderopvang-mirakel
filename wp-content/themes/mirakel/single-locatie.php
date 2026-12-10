<?php
/**
 * A location (Locaties post type): the location page of the design, with this location's content.
 *
 * Page content: templates/location.php (fields: inc/acf-fields.php, group "Locatie", on this post).
 */
defined( 'ABSPATH' ) || exit;
get_header();
mirakel_render( 'location' );
get_footer();
