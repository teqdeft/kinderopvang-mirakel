<?php
/**
 * A vacancy (Vacatures post type): the vacancy page of the design, with this vacancy's content.
 *
 * Page content: templates/vacancy.php (fields: inc/acf-fields.php, group "Vacaturepagina", on this post).
 */
defined( 'ABSPATH' ) || exit;
get_header();
mirakel_render( 'vacancy' );
get_footer();
