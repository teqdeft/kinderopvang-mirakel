<?php
/**
 * Home page (Settings → Reading → "A static page"). Content: templates/home.php.
 */
defined( 'ABSPATH' ) || exit;
get_header();
mirakel_render( 'home' );
get_footer();
