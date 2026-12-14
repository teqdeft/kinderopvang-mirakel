<?php
/**
 * Template Name: Mirakel – Locaties overzicht
 *
 * All published locations (Locaties) as cards, with filters for the kind of care (KDV / BSO) and the place.
 * Hero and optional sections below the cards: the fields "Tekstpagina" (inc/text-pages.php).
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$id = get_the_ID();
mirakel_tp_hero(
	$id,
	array(
		'tp_label'  => 'Onze locaties',
		'tp_titel'  => 'Zeven plekken,',
		'tp_accent' => 'dichtbij huis en school.',
		'tp_intro'  => 'Kinderdagverblijven en BSO’s in Amsterdam Buitenveldert, Amstelveen, Waverveen en Vinkeveen. Kies een locatie en kom gerust kijken.',
	)
);
$cards  = array_map( 'mirakel_location_card', mirakel_locations() );
$place  = fn( $c ) => trim( strtok( $c['city'] ?: '-', ' ' ) );
$places = array_values( array_unique( array_filter( array_map( $place, $cards ) ) ) );
sort( $places );
?>
<section class="sec lo" aria-labelledby="lo-kop">
  <h2 class="screen-reader-text" id="lo-kop"><?php esc_html_e( 'Alle locaties', 'mirakel' ); ?></h2>
  <div class="lo-filters" role="group" aria-label="<?php esc_attr_e( 'Filter de locaties', 'mirakel' ); ?>">
    <div class="lo-filter" data-filter="soort">
      <span class="lo-filter__kop"><?php esc_html_e( 'Opvang', 'mirakel' ); ?></span>
      <button type="button" class="lo-pill" data-waarde="" aria-pressed="true"><?php esc_html_e( 'Alle', 'mirakel' ); ?></button>
      <button type="button" class="lo-pill" data-waarde="kdv" aria-pressed="false"><?php esc_html_e( 'Kinderdagverblijf', 'mirakel' ); ?></button>
      <button type="button" class="lo-pill" data-waarde="bso" aria-pressed="false"><?php esc_html_e( 'BSO', 'mirakel' ); ?></button>
    </div>
    <?php if ( count( $places ) > 1 ) : ?>
      <div class="lo-filter" data-filter="plaats">
        <span class="lo-filter__kop"><?php esc_html_e( 'Plaats', 'mirakel' ); ?></span>
        <button type="button" class="lo-pill" data-waarde="" aria-pressed="true"><?php esc_html_e( 'Alle', 'mirakel' ); ?></button>
        <?php foreach ( $places as $p ) : ?>
          <button type="button" class="lo-pill" data-waarde="<?php echo esc_attr( sanitize_title( $p ) ); ?>" aria-pressed="false"><?php echo esc_html( $p ); ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <p class="lo-aantal" aria-live="polite"><span><?php echo count( $cards ); ?></span> <?php esc_html_e( 'locaties', 'mirakel' ); ?></p>
  <div class="lo-kaarten">
    <?php
    foreach ( $cards as $c ) :
      $types = array_map( 'strtolower', $c['types'] );
      ?>
      <article class="lo-kaart" data-soort="<?php echo esc_attr( implode( ' ', $types ) ); ?>" data-plaats="<?php echo esc_attr( sanitize_title( $place( $c ) ) ); ?>">
        <img src="<?php echo esc_url( $c['photo'] ); ?>" alt="<?php echo esc_attr( $c['alt'] ); ?>" loading="lazy">
        <div class="tekst">
          <div class="badges">
            <?php foreach ( $c['types'] as $t ) : ?>
              <span class="badge"><?php echo esc_html( $t ); ?></span>
            <?php endforeach; ?>
          </div>
          <h3><a href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['name'] ); ?></a></h3>
          <address><?php echo esc_html( $c['city'] ); ?><?php if ( $c['street'] ) : ?><br><?php echo esc_html( $c['street'] ); ?><?php endif; ?></address>
          <?php echo mirakel_location_button( $c['url'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="lo-leeg" hidden><?php esc_html_e( 'Geen locaties met deze keuze. Kies een andere plaats of soort opvang.', 'mirakel' ); ?></p>
</section>
<?php
mirakel_tp_body( $id );
if ( mirakel_tp_show_kom( $id ) ) {
	mirakel_render( 'site-kom' );
}
get_footer();
