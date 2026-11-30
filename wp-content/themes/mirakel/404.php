<?php
/**
 * Page not found.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="sec wp-fallback">
  <h1 class="wp-fallback__title"><?php esc_html_e( 'This page has gone missing.', 'mirakel' ); ?></h1>
  <div class="wp-fallback__content">
    <p><?php esc_html_e( 'The link may be old, or the page has moved. Try the home page or the menu above.', 'mirakel' ); ?></p>
    <p><a class="knop dark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="blok"><?php esc_html_e( 'Back to the home page', 'mirakel' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a></p>
  </div>
</section>
<?php
get_footer();
