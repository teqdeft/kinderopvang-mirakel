<?php
/**
 * "Kom gerust een keer kijken" block, shared by the pages that show it (Website settings).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec kom" id="kom-kijken">
    <div class="vlak">
      <img src="<?php echo esc_url( mirakel_asset( 'svg/shared/kom-pattern.svg' ) ); ?>" alt="">
      <div class="inhoud">
        <h2><?php mirakel_html( 'site_kom_kijken_061', 'Kom gerust een keer <em>kijken.</em>', 'Kom kijken · Kom gerust een keer kijken.' ); ?></h2>
        <p class="intro"><?php mirakel_text( 'site_kom_kijken_062', 'Plan een rondleiding op een van onze locaties, of bel het hoofdkantoor op 020 661 30 35.', 'Kom kijken · Plan een rondleiding op een van onze locaties, …' ); ?></p>
        <div class="kaarten">
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-calendar.svg' ) ); ?>" alt="">
            <h3><?php mirakel_text( 'site_kom_kijken_064', 'Rondleiding aanvragen', 'Kom kijken · Rondleiding aanvragen' ); ?></h3>
            <p><?php mirakel_text( 'site_kom_kijken_065', 'Kies een locatie en een moment dat jou past.', 'Kom kijken · Kies een locatie en een moment dat jou past.' ); ?></p>
            <div class="spacer"></div>
            <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok"><?php mirakel_text( 'site_kom_kijken_066', 'Plan een rondleiding', 'Kom kijken · Plan een rondleiding' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-phone.svg' ) ); ?>" alt="">
            <h3><?php mirakel_text( 'site_kom_kijken_068', 'Bellen', 'Kom kijken · Bellen' ); ?></h3>
            <p><?php mirakel_text( 'site_kom_kijken_069', '020 661 30 35, het hoofdkantoor in Aalsmeer.', 'Kom kijken · 020 661 30 35, het hoofdkantoor in Aalsmeer.' ); ?></p>
            <div class="spacer"></div>
            <a class="knop dark" href="tel:+31206613035"><span class="blok"><?php mirakel_text( 'site_kom_kijken_070', 'Bel 020 661 30 35', 'Kom kijken · Bel 020 661 30 35' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>
