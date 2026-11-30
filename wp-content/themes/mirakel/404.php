<?php
/**
 * Page not found.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="sec wp-fallback">
  <h1 class="wp-fallback__title"><?php esc_html_e( 'Deze pagina is zoek.', 'mirakel' ); ?></h1>
  <div class="wp-fallback__content">
    <p><?php esc_html_e( 'De link is misschien verouderd, of de pagina is verplaatst. Ga naar de homepage of kies iets in het menu hierboven.', 'mirakel' ); ?></p>
    <p><a class="knop dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="blok"><?php esc_html_e( 'Terug naar de homepage', 'mirakel' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a></p>
  </div>
</section>
<?php
get_footer();
