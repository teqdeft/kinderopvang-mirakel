<?php
/**
 * Vacature – page content (from vacancy.html).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec hero" id="vacature">
    <div class="gloed" style="left:1056px;top:-96px;width:960px;height:614.4px;"><div style="inset:-34.99% -22.4%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/hero-9fc8a.svg' ) ); ?>" alt=""></div></div>
    <div class="gloed" style="left:-230.4px;top:288px;width:768px;height:537.6px;"><div style="inset:-34.97% -24.48%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/hero-5a0b0.svg' ) ); ?>" alt=""></div></div>

    <div class="inhoud">
      <div class="tekst">
        <nav class="kruimel" aria-label="Kruimelpad"><a href="<?php echo esc_url( mirakel_url( 'careers' ) ); ?>"><?php mirakel_text( 'vacancy_vacature_003', 'Werken bij', 'Vacature · Werken bij' ); ?></a>  /  <span aria-current="page"><?php mirakel_text( 'vacancy_vacature_004', 'Vacature', 'Vacature · Vacature' ); ?></span></nav>
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/hero-4b333.svg' ) ); ?>" alt="">Vacature</div>
        <h1><?php mirakel_html( 'vacancy_vacature_006', 'Pedagogisch professional<br> sport BSO, <span>Pinoké.</span>', 'Vacature · Pedagogisch professional sport BSO, Pinoké.' ); ?></h1>
        <p class="intro"><?php mirakel_text( 'vacancy_vacature_007', 'Hou jij van bewegen en krijg je energie van kinderen die spelenderwijs groeien? Dan voel jij je helemaal thuis bij sport BSO Pinoké! Onze BSO is gevestigd in het clubgebouw van hockeyclub Pinoké, direct naast het prachtige Amsterdamse Bos.', 'Vacature · Hou jij van bewegen en krijg je energie van kin…' ); ?></p>
        <div class="knoppen">
          <a class="knop dark" href="#solliciteren"><span class="blok"><?php mirakel_text( 'vacancy_vacature_008', 'Solliciteer direct', 'Vacature · Solliciteer direct' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop light" href="<?php echo esc_url( mirakel_url( 'careers' ) ); ?>"><span class="blok"><?php mirakel_text( 'vacancy_vacature_009', 'Alle vacatures', 'Vacature · Alle vacatures' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>

      <div class="beeld">
        <dl class="feiten">
          <div class="feit" style="background:#baccf2;"><dt><?php mirakel_text( 'vacancy_vacature_010', 'Locatie', 'Vacature · Locatie' ); ?></dt><dd><?php mirakel_text( 'vacancy_vacature_011', 'Pinoké, Amsterdamse Bos', 'Vacature · Pinoké, Amsterdamse Bos' ); ?></dd></div>
          <div class="feit" style="background:#dce7d5;"><dt><?php mirakel_html( 'vacancy_vacature_012', '<span class="feit__breed">Beschikbaar</span><span class="feit__tablet">Beschikbaar</span>', 'Vacature · BeschikbaarBeschikbaar' ); ?></dt><dd><?php mirakel_text( 'vacancy_vacature_013', '1 tot 5 middagen', 'Vacature · 1 tot 5 middagen' ); ?></dd></div>
          <div class="feit" style="background:#f7bdb6;"><dt><?php mirakel_text( 'vacancy_vacature_014', 'Salaris per maand', 'Vacature · Salaris per maand' ); ?></dt><dd><?php mirakel_text( 'vacancy_vacature_015', '€ 2.681 tot € 3.684', 'Vacature · € 2.681 tot € 3.684' ); ?></dd></div>
          <?php if ( '' !== trim( mirakel_get( 'vacancy_vacature_017', '' ) ) ) : ?>
          <div class="feit" style="background:#dce6f5;"><dt><?php mirakel_text( 'vacancy_vacature_016', 'Reageren tot', 'Vacature · Reageren tot' ); ?></dt><dd><?php mirakel_text( 'vacancy_vacature_017', '', 'Vacature · [datum]' ); ?></dd></div>
          <?php endif; ?>
        </dl>
        <p class="check"><?php mirakel_text( 'vacancy_vacature_018', 'Twijfel je over je diploma? We doen een gratis diplomacheck.', 'Vacature · Twijfel je over je diploma? We doen een gratis …' ); ?></p>
      </div>
    </div>
  </section>

  <section class="sec functie" id="functie" aria-label="Over de functie">
    <div class="kolommen">
      <div class="lijstkaart">
        <h2><?php mirakel_text( 'vacancy_functie_019', 'Wat je gaat doen', 'Functie · Wat je gaat doen' ); ?></h2>
        <ul class="punten"><?php foreach ( mirakel_rows( 'vacancy_functie_021_lijst', array( 'Je draagt bij aan de groei, ontwikkeling en het geluk van onze kinderen', 'Je begeleidt kinderen tijdens hun ontwikkeling en helpt bij het opbouwen van hun zelfvertrouwen', 'Je bedenkt activiteiten rond de thema\'s', 'Je hebt dagelijks contact met ouders', 'Je werkt samen in een vast team' ) ) as $text ) : ?><li><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/functie-1762d.svg' ) ); ?>" alt=""><span><?php echo esc_html( $text ); ?></span></li><?php endforeach; ?></ul>
      </div>
      <div class="lijstkaart">
        <h2><?php mirakel_text( 'vacancy_functie_030', 'Wat we vragen', 'Functie · Wat we vragen' ); ?></h2>
        <ul class="punten"><?php foreach ( mirakel_rows( 'vacancy_functie_032_lijst', array( 'Jij hebt een groot hart voor kinderen', 'Je bent in het bezit van een diploma waarmee je in de kinderopvang kunt werken', 'Derde- of vierdejaars student van een pedagogisch, sport of sociaal gerichte hbo-opleiding', 'Goede beheersing van de Nederlandse taal', 'Een geldige VOG, of je vraagt die aan', 'Beschikbaar voor 1, 2, 3, 4 of 5 middagen in de week en tijdens schoolvakanties hele dagen' ) ) as $text ) : ?><li><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/functie-8482b.svg' ) ); ?>" alt=""><span><?php echo esc_html( $text ); ?></span></li><?php endforeach; ?></ul>
      </div>
      <div class="lijstkaart">
        <h2><?php mirakel_text( 'vacancy_functie_043', 'Wat Mirakel biedt', 'Functie · Wat Mirakel biedt' ); ?></h2>
        <ul class="punten"><?php foreach ( mirakel_rows( 'vacancy_functie_045_lijst', array( 'Een salaris van € 2.681 tot € 3.684 o.b.v. 36 uur, volgens schaal 6 cao Kinderopvang', 'Een pedagogisch coach die je begeleidt', 'Een vaste groep en vaste collega\'s', 'Een uitdagende baan met veel ruimte voor eigen ideeën', 'Medewerkers met flexibele uren ontvangen 5% bovenop het cao-uurloon', 'Voorrang en 25% korting op kinderopvang bij Mirakel', 'Wij kennen onze medewerkers, waardoor er aandacht is voor jou als persoon', 'Onze eigen technische dienst en op elke locatie een eigen huishoudelijk medewerker' ) ) as $text ) : ?><li><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/functie-cc84e.svg' ) ); ?>" alt=""><span><?php echo esc_html( $text ); ?></span></li><?php endforeach; ?></ul>
      </div>
    </div>
  </section>

  <section class="sec team" id="contactpersoon" aria-label="Team en contact">
    <div class="rij">
      <div class="golf golf--1920"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/vacancy/team-21e5d.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'vacancy_contactpersoon_060', 'img/vacancy/team-21e5d.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'vacancy_contactpersoon_061', 'Lachende Mirakel-collega met blond haar buiten bij de bso', 'Alt-tekst: Lachende Mirakel-collega met blond haar buiten bij de bso' ) ); ?>"></div>
      <div class="golf golf--1440"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/vacancy/team-59134-1440.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'vacancy_contactpersoon_060', 'img/vacancy/team-59134-1440.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'vacancy_contactpersoon_061', 'Lachende Mirakel-collega met blond haar buiten bij de bso', 'Alt-tekst: Lachende Mirakel-collega met blond haar buiten bij de bso' ) ); ?>"></div>
      <div class="golf golf--768"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/vacancy/team-f509b-768.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'vacancy_contactpersoon_060', 'img/vacancy/team-f509b-768.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'vacancy_contactpersoon_061', 'Lachende Mirakel-collega met blond haar buiten bij de bso', 'Alt-tekst: Lachende Mirakel-collega met blond haar buiten bij de bso' ) ); ?>"></div>
      <div class="contactkaart">
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/team-a37f2.svg' ) ); ?>" alt="">Vragen over deze vacature?</div>
        <div class="wie">
          <img data-shape="<?php echo esc_url( mirakel_asset( 'img/vacancy/team-9cbe4.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'vacancy_contactpersoon_067', 'img/vacancy/team-9cbe4.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'vacancy_contactpersoon_068', 'Portret van Hendrien Schaap', 'Alt-tekst: Portret van Hendrien Schaap' ) ); ?>">
          <div><h3><?php mirakel_text( 'vacancy_contactpersoon_069', 'Hendrien Schaap', 'Contactpersoon · Hendrien Schaap' ); ?></h3><p><?php mirakel_text( 'vacancy_contactpersoon_070', 'Personeelszaken', 'Contactpersoon · Personeelszaken' ); ?></p></div>
        </div>
        <div class="wie">
          <img data-shape="<?php echo esc_url( mirakel_asset( 'img/vacancy/team-9046a.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'vacancy_contactpersoon_071', 'img/vacancy/team-9046a.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'vacancy_contactpersoon_072', 'Portret van Alexandra Engers', 'Alt-tekst: Portret van Alexandra Engers' ) ); ?>">
          <div><h3><?php mirakel_text( 'vacancy_contactpersoon_073', 'Alexandra Engers', 'Contactpersoon · Alexandra Engers' ); ?></h3><p><?php mirakel_text( 'vacancy_contactpersoon_074', 'Assistent personeelszaken', 'Contactpersoon · Assistent personeelszaken' ); ?></p></div>
        </div>
        <p class="regel"><?php mirakel_html( 'vacancy_contactpersoon_075', 'Bel of app: <a href="tel:+31206613507">020 6613507</a> of <a href="tel:+31638577077">06 38577077</a>', 'Contactpersoon · Bel of app: 020 6613507 of 06 38577077' ); ?></p>
        <p class="regel"><?php mirakel_html( 'vacancy_contactpersoon_076', '<a href="mailto:personeelszaken@kdvmirakel.nl">personeelszaken@kdvmirakel.nl</a>', 'Contactpersoon · personeelszaken@kdvmirakel.nl' ); ?></p>
        <p class="klein"><?php mirakel_text( 'vacancy_contactpersoon_077', 'Na je sollicitatie nemen we zo snel mogelijk contact met je op.', 'Contactpersoon · Na je sollicitatie nemen we zo snel mogelijk co…' ); ?></p>
      </div>
    </div>
  </section>

  <section class="sec sollicitatie" id="solliciteren" aria-label="Sollicitatieformulier">
    <div class="rij">
      <div class="formvak" id="formvak">
        <?php mirakel_form( 'vacature' ); ?>

        <div class="bevestiging" id="bevestiging" hidden>
          <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/hero-4b333.svg' ) ); ?>" alt="">Sollicitatie verstuurd</div>
          <h2 tabindex="-1" id="bevestiging-kop"><?php mirakel_text( 'vacancy_solliciteren_090', 'Bedankt voor je sollicitatie!', 'Solliciteren · Bedankt voor je sollicitatie!' ); ?></h2>
          <p><?php mirakel_text( 'vacancy_solliciteren_091', 'We nemen zo snel mogelijk contact met je op.', 'Solliciteren · We nemen zo snel mogelijk contact met je op.' ); ?></p>
        </div>
      </div>
      <p class="sr-only" id="status" role="status" aria-live="polite"></p>

      <aside class="stappen" aria-labelledby="stappen-kop">
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/hero-4b333.svg' ) ); ?>" alt="">Na je sollicitatie</div>
        <h2 id="stappen-kop"><?php mirakel_text( 'vacancy_stappen_093', 'Zo gaat het verder', 'Stappen · Zo gaat het verder' ); ?></h2>
        <ol class="tijdlijn">
          <li class="stap">
            <div class="markering"><?php mirakel_html( 'vacancy_stappen_094', '<span class="nummer" style="background:#1ecc60;">1</span><span class="lijn"></span>', 'Stappen · 1' ); ?></div>
            <div class="tekst"><p class="wanneer"><?php mirakel_text( 'vacancy_stappen_095', 'Dag 1', 'Stappen · Dag 1' ); ?></p><h3><?php mirakel_text( 'vacancy_stappen_096', 'Reageren', 'Stappen · Reageren' ); ?></h3><p><?php mirakel_text( 'vacancy_stappen_097', 'Via het formulier bij de vacature. Hendrien of Alexandra neemt binnen 2 werkdagen contact op, vaak nog dezelfde dag.', 'Stappen · Via het formulier bij de vacature. Hendrien of …' ); ?></p></div>
          </li>
          <li class="stap">
            <div class="markering"><?php mirakel_html( 'vacancy_stappen_098', '<span class="nummer" style="background:#96b6f0;">2</span><span class="lijn"></span>', 'Stappen · 2' ); ?></div>
            <div class="tekst"><p class="wanneer"><?php mirakel_text( 'vacancy_stappen_099', 'Binnen 7 dagen', 'Stappen · Binnen 7 dagen' ); ?></p><h3><?php mirakel_text( 'vacancy_stappen_100', 'Kennismaken', 'Stappen · Kennismaken' ); ?></h3><p><?php mirakel_text( 'vacancy_stappen_101', 'Een gesprek op de locatie.', 'Stappen · Een gesprek op de locatie.' ); ?></p></div>
          </li>
          <li class="stap">
            <div class="markering"><?php mirakel_html( 'vacancy_stappen_102', '<span class="nummer" style="background:#fc555e;">3</span><span class="lijn"></span>', 'Stappen · 3' ); ?></div>
            <div class="tekst"><p class="wanneer"><?php mirakel_text( 'vacancy_stappen_103', 'Week 1', 'Stappen · Week 1' ); ?></p><h3><?php mirakel_text( 'vacancy_stappen_104', 'Meedraaien', 'Stappen · Meedraaien' ); ?></h3><p><?php mirakel_text( 'vacancy_stappen_105', 'Een dagdeel op de groep.', 'Stappen · Een dagdeel op de groep.' ); ?></p></div>
          </li>
          <li class="stap">
            <div class="markering"><?php mirakel_html( 'vacancy_stappen_106', '<span class="nummer" style="background:#13237b;">4</span>', 'Stappen · 4' ); ?></div>
            <div class="tekst"><p class="wanneer"><?php mirakel_text( 'vacancy_stappen_107', 'Week 2', 'Stappen · Week 2' ); ?></p><h3><?php mirakel_text( 'vacancy_stappen_108', 'Contract', 'Stappen · Contract' ); ?></h3><p><?php mirakel_text( 'vacancy_stappen_109', 'We maken de afspraken rond.', 'Stappen · We maken de afspraken rond.' ); ?></p></div>
          </li>
        </ol>
      </aside>
    </div>
  </section>

  <section class="sec andere" id="andere-vacatures" aria-labelledby="andere-kop">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/vacancy/andere-7551e.svg' ) ); ?>" alt="">Andere vacatures</div>
    <h2 id="andere-kop"><?php mirakel_html( 'vacancy_andere_vacatures_111', 'Misschien <span>ook iets voor jou.</span>', 'Andere vacatures · Misschien ook iets voor jou.' ); ?></h2>
    <div class="vacatures">
        <?php mirakel_vacancy_cards_other(); ?>
      </div>
    <a class="linkpijl" href="<?php echo esc_url( mirakel_url( 'careers' ) ); ?>"><?php mirakel_text( 'vacancy_andere_vacatures_118', 'Terug naar Werken bij Mirakel →', 'Andere vacatures · Terug naar Werken bij Mirakel →' ); ?></a>
  </section>
