<?php
/**
 * Buitenschoolse opvang – page content (from bso.html).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec hero" id="bso" style="height:955.81px;">
    <div class="gloed" style="left:1056px;top:-96px;width:960px;height:614.4px;"><div style="inset:-34.99% -22.4%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-9fc8a.svg' ) ); ?>" alt=""></div></div>
    <div class="gloed" style="left:-230.4px;top:288px;width:768px;height:537.6px;"><div style="inset:-34.97% -24.48%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-5a0b0.svg' ) ); ?>" alt=""></div></div>

    <div class="inhoud">
      <div class="tekst">
        <nav class="kruimel" aria-label="Kruimelpad"><a href="<?php echo esc_url( mirakel_url( 'home', 'opvang' ) ); ?>"><?php mirakel_text( 'bso_bso_003', 'Opvang', 'BSO · Opvang' ); ?></a>  /  <span aria-current="page"><?php mirakel_text( 'bso_bso_004', 'Buitenschoolse opvang', 'BSO · Buitenschoolse opvang' ); ?></span></nav>
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-7551e.svg' ) ); ?>" alt="">Kinderen van 4 tot 12 jaar</div>
        <h1><?php mirakel_html( 'bso_bso_006', 'Buitenschoolse opvang <span>na een drukke schooldag.</span>', 'BSO · Buitenschoolse opvang na een drukke schooldag.' ); ?></h1>
        <ul class="punten">
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">We halen je kind op van school, lopend of met de BSO-bus</li>
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">Eerst samen aan tafel, daarna spelen, sporten of even niks</li>
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">Ook open in de vakanties en op studiedagen</li>
        </ul>
        <div class="knoppen">
          <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok"><?php mirakel_text( 'bso_bso_010', 'Rondleiding', 'BSO · Rondleiding' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop light" href="#locaties"><span class="blok"><?php mirakel_text( 'bso_bso_011', 'Bekijk locaties', 'BSO · Bekijk locaties' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>
      <div class="beeld">
        <div class="foto foto-xl"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/bso/hero-schilderen.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'bso_bso_012', 'img/bso/hero-schilderen.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'bso_bso_013', 'Lachende jongen aan het schilderen op de BSO', 'Alt-tekst: Lachende jongen aan het schilderen op de BSO' ) ); ?>" loading="lazy"></div>
        <div class="foto foto-s"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/bso/hero-schilderen-s.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'bso_bso_012', 'img/bso/hero-schilderen-s.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'bso_bso_013', 'Lachende jongen aan het schilderen op de BSO', 'Alt-tekst: Lachende jongen aan het schilderen op de BSO' ) ); ?>" loading="lazy"></div>
      </div>
    </div>
  </section>

  <section class="sec blok-sec groepen" id="groepen" style="height:908.4px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/groepen-4b333.svg' ) ); ?>" alt="">Na school en in de vakanties</div>
    <h2 class="kop"><?php mirakel_html( 'bso_groepen_017', 'Een thuis na school, <span>ook in de vakanties.</span>', 'Groepen · Een thuis na school, ook in de vakanties.' ); ?></h2>
    <div class="kaarten">
      <article class="groep">
        <img src="<?php echo esc_url( mirakel_image_url( 'bso_groep_018', 'img/bso/groepen-na-school.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'bso_groep_019', 'Kinderen in rode hesjes lopen met een pedagogisch medewerker naar de speeltuin', 'Alt-tekst: Kinderen in rode hesjes lopen met een pedagogisch medewerker naar de speeltuin' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'bso_groep_020', 'Na school', 'Groep · Na school' ); ?></h3>
          <p><?php mirakel_text( 'bso_groep_021', 'We halen je kind op van school en beginnen samen aan tafel, met iets te eten en tijd voor verhalen. Daarna kiest je kind zelf: meedoen met een activiteit, buiten spelen, een boek lezen of even niks.', 'Groep · We halen je kind op van school en beginnen same…' ); ?></p>
          <ul class="chips-rij"><?php foreach ( mirakel_rows( 'bso_groep_022_tags', array( 'Ophalen van school', 'Samen aan tafel', 'Zelf kiezen' ) ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
        </div>
      </article>
      <article class="groep">
        <img src="<?php echo esc_url( mirakel_image_url( 'bso_groep_025', 'img/bso/groepen-vakantie.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'bso_groep_026', 'Kinderen springen op de trampoline in de weilanden bij De Stal', 'Alt-tekst: Kinderen springen op de trampoline in de weilanden bij De Stal' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'bso_groep_027', 'Vakanties en studiedagen', 'Groep · Vakanties en studiedagen' ); ?></h3>
          <p><?php mirakel_text( 'bso_groep_028', 'In de schoolvakanties zijn we open van 08.00 tot 18.30 uur, op studiedagen van 08.30 tot 18.30 uur. Met een vakantiecontract kan je kind ook alleen in de vakanties komen.', 'Groep · In de schoolvakanties zijn we open van 08.00 to…' ); ?></p>
          <ul class="chips-rij"><?php foreach ( mirakel_rows( 'bso_groep_029_tags', array( 'Hele dagen', 'Vakantiecontract', 'Studiedagen' ) ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
        </div>
      </article>
    </div>
  </section>

  <section class="sec blok-sec dag" id="dag" style="height:602px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/dag-a37f2.svg' ) ); ?>" alt="">Een middag bij Mirakel</div>
    <h2 class="kop"><?php mirakel_html( 'bso_dag_033', 'Van school <span>tot halen.</span>', 'Dag · Van school tot halen.' ); ?></h2>
    <ol class="tijdlijn">
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'bso_dag_034', '<span class="nr" style="background:#1ecc60;">1</span>13.30 tot 15.30', 'Dag · 113.30 tot 15.30' ); ?></div>
        <h3><?php mirakel_text( 'bso_dag_035', 'Ophalen', 'Dag · Ophalen' ); ?></h3>
        <p><?php mirakel_text( 'bso_dag_036', 'We halen de kinderen op van school en brengen ze naar de BSO.', 'Dag · We halen de kinderen op van school en brengen z…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'bso_dag_037', '<span class="nr" style="background:#96b6f0;">2</span>15.45', 'Dag · 215.45' ); ?></div>
        <h3><?php mirakel_text( 'bso_dag_038', 'Samen aan tafel', 'Dag · Samen aan tafel' ); ?></h3>
        <p><?php mirakel_text( 'bso_dag_039', 'Fruit, groente en crackers, en horen wat er die middag te doen is.', 'Dag · Fruit, groente en crackers, en horen wat er die…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'bso_dag_040', '<span class="nr" style="background:#fc555e;">3</span>16.15 tot 17.45', 'Dag · 316.15 tot 17.45' ); ?></div>
        <h3><?php mirakel_text( 'bso_dag_041', 'Spelen en kiezen', 'Dag · Spelen en kiezen' ); ?></h3>
        <p><?php mirakel_text( 'bso_dag_042', 'Vrij spelen, meedoen aan de activiteit of een eigen groepsactiviteit kiezen.', 'Dag · Vrij spelen, meedoen aan de activiteit of een e…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'bso_dag_043', '<span class="nr" style="background:#13237b;">4</span>17.45', 'Dag · 417.45' ); ?></div>
        <h3><?php mirakel_text( 'bso_dag_044', 'Samen opruimen', 'Dag · Samen opruimen' ); ?></h3>
        <p><?php mirakel_text( 'bso_dag_045', 'Daarna nog een boek, een spelletje of iets anders tot je kind wordt opgehaald.', 'Dag · Daarna nog een boek, een spelletje of iets ande…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'bso_dag_046', '<span class="nr" style="background:#0a94e5;">5</span>tot 18.30', 'Dag · 5tot 18.30' ); ?></div>
        <h3><?php mirakel_text( 'bso_dag_047', 'Halen', 'Dag · Halen' ); ?></h3>
        <p><?php mirakel_text( 'bso_dag_048', 'Je haalt je kind op wanneer het jou uitkomt. Om 18.30 uur sluit de BSO.', 'Dag · Je haalt je kind op wanneer het jou uitkomt. Om…' ); ?></p>
      </li>
    </ol>
  </section>

  <section class="sec blok-sec activiteiten" id="activiteiten" style="height:550px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/act-103c4.svg' ) ); ?>" alt="">Wat we doen</div>
    <h2 class="kop"><?php mirakel_html( 'bso_activiteiten_050', 'Elke dag <span>iets nieuws.</span>', 'Activiteiten · Elke dag iets nieuws.' ); ?></h2>
    <div class="tegels">
      <div class="tegel" style="background:#baccf2;"><h3><?php mirakel_text( 'bso_activiteiten_051', 'Workshops', 'Activiteiten · Workshops' ); ?></h3><p><?php mirakel_text( 'bso_activiteiten_052', 'Regelmatig iets extra\'s, zoals theater, voetbal of boksen.', 'Activiteiten · Regelmatig iets extra\'s, zoals theater, voetbal…' ); ?></p></div>
      <div class="tegel" style="background:#f7bdb6;"><h3><?php mirakel_text( 'bso_activiteiten_053', 'Sport en buiten', 'Activiteiten · Sport en buiten' ); ?></h3><p><?php mirakel_text( 'bso_activiteiten_054', 'Elke dag een sport- of spelactiviteit.', 'Activiteiten · Elke dag een sport- of spelactiviteit.' ); ?></p></div>
      <div class="tegel" style="background:#dce7d5;"><h3><?php mirakel_text( 'bso_activiteiten_055', 'Koken en knutselen', 'Activiteiten · Koken en knutselen' ); ?></h3><p><?php mirakel_text( 'bso_activiteiten_056', 'Activiteiten rond het thema van dat moment, waar je kind zelf voor kiest. Zelf je cracker smeren en meehelpen opruimen hoort er ook bij.', 'Activiteiten · Activiteiten rond het thema van dat moment, waa…' ); ?></p></div>
      <div class="tegel" style="background:#dce6f5;"><h3><?php mirakel_text( 'bso_activiteiten_057', 'Even niks', 'Activiteiten · Even niks' ); ?></h3><p><?php mirakel_text( 'bso_activiteiten_058', 'Uitrusten, een boek lezen of chillen mag ook.', 'Activiteiten · Uitrusten, een boek lezen of chillen mag ook.' ); ?></p></div>
    </div>
  </section>

  <section class="sec blok-sec locaties" id="locaties" style="height:840px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/loc-7551e.svg' ) ); ?>" alt="">Locaties met BSO</div>
    <h2 class="kop"><?php mirakel_html( 'bso_locaties_060', 'Vijf BSO\'s <span>dicht bij school.</span>', 'Locaties · Vijf BSO\'s dicht bij school.' ); ?></h2>
    <div class="loc-kaarten">
        <?php mirakel_location_cards_bso(); ?>
      </div>
  </section>

  <section class="sec kosten" id="kosten" style="height:526.2px;">
    <div class="rij">
      <div class="kost-kaart">
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/kosten-e796e.svg' ) ); ?>" alt="">Wat kost het?</div>
        <h2><?php mirakel_text( 'bso_kosten_086', 'Uurtarief BSO 2027: € 10,43 tot € 11,26, afhankelijk van de locatie', 'Kosten · Uurtarief BSO 2027: € 10,43 tot € 11,26, afhank…' ); ?></h2>
        <p><?php mirakel_text( 'bso_kosten_087', 'Met de kinderopvangtoeslag betaal je zelf vaak een stuk minder. Reken uit wat het voor jou kost.', 'Kosten · Met de kinderopvangtoeslag betaal je zelf vaak …' ); ?></p>
        <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'costs' ) ); ?>"><span class="blok"><?php mirakel_text( 'bso_kosten_088', 'Bereken je kosten', 'Kosten · Bereken je kosten' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
      </div>
      <div class="faq">
        <h2><?php mirakel_text( 'bso_kosten_089', 'Veelgestelde vragen', 'Kosten · Veelgestelde vragen' ); ?></h2>
        <div class="accordeon">
<?php foreach ( mirakel_faq_rows( 'bso_kosten_090_faq', array( array( 'vraag' => 'Krijgt mijn kind van het kinderdagverblijf vanzelf een plek op de BSO?', 'antwoord' => 'Nee, voor de BSO schrijf je je kind opnieuw in. Kinderen van ons kinderdagverblijf hebben wel voorrang. Zijn de dagen die je wilt niet vrij, dan zoeken we samen een alternatief.' ), array( 'vraag' => 'Kan mijn kind alleen in de vakanties komen?', 'antwoord' => 'Ja, met een vakantiecontract, voor alle kinderen van 4 tot 12 jaar. Je spreekt een vast aantal dagen per vakantieweek af. We kijken samen welke locatie past en of er plek is.' ), array( 'vraag' => 'Hoe meld ik mijn kind af?', 'antwoord' => 'Via de ouderapp, vóór 08.30 uur op de dag zelf. Daar vraag je ook ruil- en extra dagen aan.' ) ) ) as $i => $row ) : if ( 0 === $i ) : ?>
          <div class="vraag">
            <h3><button type="button" aria-expanded="true" aria-controls="<?php echo esc_attr( 'faq-' . ( $i + 1 ) ); ?>"><span class="q"><?php echo esc_html( $row['vraag'] ); ?></span><span class="teken" aria-hidden="true">–</span></button></h3>
            <div class="antwoord" id="<?php echo esc_attr( 'faq-' . ( $i + 1 ) ); ?>"><p><?php mirakel_faq_answer( $row['antwoord'] ); ?></p></div>
          </div>
<?php else : ?>
          <div class="vraag">
            <h3><button type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( 'faq-' . ( $i + 1 ) ); ?>"><span class="q"><?php echo esc_html( $row['vraag'] ); ?></span><span class="teken" aria-hidden="true">+</span></button></h3>
            <div class="antwoord" id="<?php echo esc_attr( 'faq-' . ( $i + 1 ) ); ?>" hidden><p><?php mirakel_faq_answer( $row['antwoord'] ); ?></p></div>
          </div>
<?php endif; endforeach; ?>
        </div>
        <a class="alle" href="<?php echo esc_url( mirakel_page_url( 'veelgestelde-vragen' ) ); ?>"><?php mirakel_text( 'bso_kosten_096', 'Alle veelgestelde vragen →', 'Kosten · Alle veelgestelde vragen →' ); ?></a>
      </div>
    </div>
  </section>

  <?php mirakel_render( 'site-kom' ); ?>
