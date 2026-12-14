<?php
/**
 * Over Mirakel – page content (from about.html).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec over-hero" id="over">
    <div class="gloed" style="left:1056px;top:-96px;width:960px;height:614.4px;"><div style="inset:-34.99% -22.4%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/hero-9fc8a.svg' ) ); ?>" alt=""></div></div>
    <div class="gloed" style="left:-230.4px;top:288px;width:768px;height:537.6px;"><div style="inset:-34.97% -24.48%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/hero-5a0b0.svg' ) ); ?>" alt=""></div></div>

    <div class="inhoud">
      <div class="tekst">
        <p class="kruimel"><?php mirakel_text( 'about_over_003', 'Over Mirakel', 'Over · Over Mirakel' ); ?></p>
        <div class="label l14"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/hero-4b333.svg' ) ); ?>" alt="">Familiebedrijf sinds 1992</div>
        <h1><?php mirakel_html( 'about_over_005', 'Sinds 1992 <span>een familiebedrijf.</span>', 'Over · Sinds 1992 een familiebedrijf.' ); ?></h1>
        <p class="verhaal"><?php mirakel_text( 'about_over_006', 'Mirakel begon in 1992 in Amsterdam Buitenveldert, met Myra Quint aan het roer. Het was de eerste particuliere BSO van Nederland, toen nog NSO genoemd, en de eerste zonder subsidie. Inmiddels zijn we zeven locaties verder en werkt de tweede generatie mee.', 'Over · Mirakel begon in 1992 in Amsterdam Buitenvelder…' ); ?></p>
        <p class="noot"><?php mirakel_text( 'about_over_007', '', 'Over · [Verhaal in eigen woorden van Mirakel, maximaal…' ); ?></p>
      </div>
      <div class="beeld"><span class="hz-mask hz-root"><?php if ( mirakel_field_value( 'about_over_foto', 0 ) ) : ?><img class="hz" data-no-zoom src="<?php echo esc_url( mirakel_image_url( 'about_over_foto', '' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'about_over_foto_alt', 'Speelruimte op een Mirakel-locatie met boekenkasten, een ballenbak en springdieren', 'Alt-tekst: Speelruimte op een Mirakel-locatie met boekenkasten, een ballenbak en springdieren' ) ); ?>" style="object-fit:cover"><?php else : ?><picture>
        <source media="(min-width:1232px) and (max-width:1679.98px)" srcset="<?php echo esc_url( mirakel_asset( 'img/about/hero-d0ba5.png' ) ); ?>">
        <source media="(min-width:896px) and (max-width:1231.98px)" srcset="<?php echo esc_url( mirakel_asset( 'img/about/hero-eb337.png' ) ); ?>">
        <source media="(min-width:579px) and (max-width:895.98px)" srcset="<?php echo esc_url( mirakel_asset( 'img/about/hero-4308c.png' ) ); ?>">
        <source media="(max-width:578.98px)" srcset="<?php echo esc_url( mirakel_asset( 'img/about/hero-5e7be.png' ) ); ?>">
        <img class="hz" data-no-zoom src="<?php echo esc_url( mirakel_asset( 'img/about/hero-c95da.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'about_over_foto_alt', 'Speelruimte op een Mirakel-locatie met boekenkasten, een ballenbak en springdieren', 'Alt-tekst: Speelruimte op een Mirakel-locatie met boekenkasten, een ballenbak en springdieren' ) ); ?>">
      </picture><?php endif; ?></span></div>
    </div>
  </section>

  <section class="sec cijfers" aria-label="Mirakel in cijfers">
    <div class="rij">
      <div class="feit" style="background:#baccf2;"><?php mirakel_html( 'about_cijfers_008', '<b>30+</b><span>jaar kinderopvang</span>', 'Cijfers · 30+jaar kinderopvang' ); ?></div>
      <div class="feit" style="background:#dce7d5;"><?php mirakel_html( 'about_cijfers_009', '<b>7</b><span>locaties</span>', 'Cijfers · 7locaties' ); ?></div>
      <div class="feit" style="background:#f7bdb6;"><?php mirakel_html( 'about_cijfers_010', '<b>130</b><span>medewerkers</span>', 'Cijfers · 130medewerkers' ); ?></div>
      <div class="feit" style="background:#dce6f5;"><?php mirakel_html( 'about_cijfers_011', '<b>1e</b><span>particuliere BSO van Nederland</span>', 'Cijfers · 1eparticuliere BSO van Nederland' ); ?></div>
    </div>
  </section>

  <section class="sec team" id="team">
    <div class="label l14"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/team-a37f2.svg' ) ); ?>" alt="">Het team op kantoor</div>
    <h2 class="kop60"><?php mirakel_html( 'about_team_013', 'Wie bel je <span>waarvoor?</span>', 'Team · Wie bel je waarvoor?' ); ?></h2>
    <ul class="lijst">
        <?php mirakel_team_cards_office(); ?>
      </ul>
  </section>

  <section class="sec tech" id="technische-dienst">
    <div class="label l14"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/hero-4b333.svg' ) ); ?>" alt="">Technische dienst</div>
    <div class="kop">
      <h2 class="kop60"><?php mirakel_html( 'about_technische_dienst_054', 'Ons <span>technische team.</span>', 'Technische dienst · Ons technische team.' ); ?></h2>
      <p><?php mirakel_text( 'about_technische_dienst_055', 'Voor alle grote en kleine klusjes hebben we een eigen technische dienst.', 'Technische dienst · Voor alle grote en kleine klusjes hebben we een…' ); ?></p>
    </div>
    <ul class="lijst">
        <?php mirakel_team_cards_tech(); ?>
      </ul>
  </section>

  <section class="sec meer-over" id="meer">
    <div class="label l14"><img src="<?php echo esc_url( mirakel_asset( 'svg/about/meer-7551e.svg' ) ); ?>" alt="">Meer over Mirakel</div>
    <h2 class="kop60"><?php mirakel_html( 'about_meer_069', 'Hoe we <span>werken.</span>', 'Meer · Hoe we werken.' ); ?></h2>
    <div class="teasers">
      <article class="teaser">
        <img src="<?php echo esc_url( mirakel_image_url( 'about_teaser_070', 'img/about/meer-0c856.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'about_teaser_071', 'Baby op een rode zitzak', 'Alt-tekst: Baby op een rode zitzak' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'about_teaser_072', 'Onze werkwijze', 'Teaser · Onze werkwijze' ); ?></h3>
          <p><?php mirakel_text( 'about_teaser_073', 'Onze pedagogische visie, de zes interactievaardigheden en hoe we de ontwikkeling van je kind volgen.', 'Teaser · Onze pedagogische visie, de zes interactievaard…' ); ?></p>
          <a href="<?php echo esc_url( mirakel_page_url( 'over-mirakel/onze-werkwijze' ) ); ?>"><?php mirakel_text( 'about_teaser_074', 'Lees meer →', 'Teaser · Lees meer →' ); ?></a>
        </div>
      </article>
      <article class="teaser">
        <img src="<?php echo esc_url( mirakel_image_url( 'about_teaser_075', 'img/about/meer-d2ac3.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'about_teaser_076', 'Meisje schildert aan tafel', 'Alt-tekst: Meisje schildert aan tafel' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'about_teaser_077', 'Inspraak en klachten', 'Teaser · Inspraak en klachten' ); ?></h3>
          <p><?php mirakel_text( 'about_teaser_078', 'De oudercommissie, inspraak en wat je doet als iets niet goed gaat.', 'Teaser · De oudercommissie, inspraak en wat je doet als …' ); ?></p>
          <a href="<?php echo esc_url( mirakel_page_url( 'over-mirakel/inspraak-en-klachten' ) ); ?>"><?php mirakel_text( 'about_teaser_079', 'Lees meer →', 'Teaser · Lees meer →' ); ?></a>
        </div>
      </article>
      <article class="teaser">
        <img src="<?php echo esc_url( mirakel_image_url( 'about_teaser_080', 'img/about/meer-27b5c.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'about_teaser_081', 'Pedagogisch medewerker leest kinderen buiten voor uit een prentenboek', 'Alt-tekst: Pedagogisch medewerker leest kinderen buiten voor uit een prentenboek' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'about_teaser_082', 'Werken bij Mirakel', 'Teaser · Werken bij Mirakel' ); ?></h3>
          <p><?php mirakel_text( 'about_teaser_083', 'Kom werken waar collega\'s blijven.', 'Teaser · Kom werken waar collega\'s blijven.' ); ?></p>
          <a href="<?php echo esc_url( mirakel_url( 'careers' ) ); ?>"><?php mirakel_text( 'about_teaser_084', 'Bekijk vacatures →', 'Teaser · Bekijk vacatures →' ); ?></a>
        </div>
      </article>
    </div>
  </section>

  <?php mirakel_render( 'site-kom' ); ?>
