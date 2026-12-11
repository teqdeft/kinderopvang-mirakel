<?php
/**
 * Template Name: Mirakel – Rondleiding aanvragen
 *
 * The page's title and text (written in the editor) next to the form "Rondleiding aanvragen (pagina)"
 * (Contact Form 7, inc/forms.php), with a privacy note that links to the privacy page.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$privacy = get_privacy_policy_url();
?>
<section class="sec rl">
  <div class="rl__intro">
    <h1 class="rl__titel"><?php the_title(); ?></h1>
    <div class="rl__tekst"><?php the_content(); ?></div>
    <div class="rl__privacy">
      <h2><?php esc_html_e( 'Privacy', 'mirakel' ); ?></h2>
      <p>
        <?php esc_html_e( 'We gebruiken je gegevens alleen om je aanvraag te behandelen en contact met je op te nemen over de rondleiding. We delen ze niet met anderen.', 'mirakel' ); ?>
        <?php if ( $privacy ) : ?>
          <a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Lees onze privacyverklaring', 'mirakel' ); ?></a>.
        <?php endif; ?>
      </p>
    </div>
  </div>
  <div class="rl__kaart">
    <?php mirakel_form( 'rondleiding_pagina' ); ?>
  </div>
</section>
<?php
get_footer();
