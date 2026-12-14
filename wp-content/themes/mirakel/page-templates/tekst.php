<?php
/**
 * Template Name: Mirakel – Tekstpagina
 *
 * Text page in the style of the opvangsoort pages (Praktisch, FAQ, Onze werkwijze, Inspraak en klachten, Contact):
 * a hero (breadcrumb, label, title, intro, buttons), then an "Op deze pagina" list of anchors next to the
 * sections. A section has a title, text and optionally questions that open and close (accordion).
 * Everything is edited in the fields "Tekstpagina" (inc/text-pages.php).
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
mirakel_tp_hero( get_the_ID() );
mirakel_tp_body( get_the_ID() );
if ( mirakel_tp_show_kom( get_the_ID() ) ) {
	mirakel_render( 'site-kom' );
}
get_footer();
