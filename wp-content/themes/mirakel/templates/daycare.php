<?php
/**
 * Kinderdagverblijf – page content (from daycare.html).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec hero" id="kdv" style="height:955.81px;">
    <div class="gloed" style="left:1056px;top:-96px;width:960px;height:614.4px;"><div style="inset:-34.99% -22.4%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-9fc8a.svg' ) ); ?>" alt=""></div></div>
    <div class="gloed" style="left:-230.4px;top:288px;width:768px;height:537.6px;"><div style="inset:-34.97% -24.48%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-5a0b0.svg' ) ); ?>" alt=""></div></div>

    <div class="inhoud">
      <div class="tekst">
        <nav class="kruimel" aria-label="Kruimelpad"><a href="<?php echo esc_url( mirakel_url( 'home', 'opvang' ) ); ?>"><?php mirakel_text( 'daycare_kdv_003', 'Opvang', 'KDV · Opvang' ); ?></a>  /  <span aria-current="page"><?php mirakel_text( 'daycare_kdv_004', 'Kinderdagverblijf', 'KDV · Kinderdagverblijf' ); ?></span></nav>
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-7551e.svg' ) ); ?>" alt="">Baby's en peuters, 0 tot 4 jaar</div>
        <h1><?php mirakel_html( 'daycare_kdv_006', 'Kinderdagverblijf voor <span>baby\'s en peuters.</span>', 'KDV · Kinderdagverblijf voor baby\'s en peuters.' ); ?></h1>
        <ul class="punten">
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">Een eigen mentor die de ontwikkeling van je kind volgt</li>
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">Vaste gezichten en het eigen ritme van ieder kind</li>
          <li><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/hero-1762d.svg' ) ); ?>" alt="">Elke dag spelen, ontdekken en naar buiten</li>
        </ul>
        <div class="knoppen">
          <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok"><?php mirakel_text( 'daycare_kdv_010', 'Rondleiding', 'KDV · Rondleiding' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop light" href="#locaties"><span class="blok"><?php mirakel_text( 'daycare_kdv_011', 'Bekijk locaties', 'KDV · Bekijk locaties' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>
      <div class="beeld">
        <div class="foto foto-xl"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/daycare/hero-e3f06.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'daycare_kdv_012', 'img/daycare/hero-e3f06.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'daycare_kdv_013', 'Twee peuters aan tafel met schalen groente en fruit', 'Alt-tekst: Twee peuters aan tafel met schalen groente en fruit' ) ); ?>" loading="lazy"></div>
        <div class="foto foto-s"><img data-shape="<?php echo esc_url( mirakel_asset( 'img/daycare/hero-c3138.png' ) ); ?>" src="<?php echo esc_url( mirakel_image_url( 'daycare_kdv_012', 'img/daycare/hero-c3138.png' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'daycare_kdv_013', 'Twee peuters aan tafel met schalen groente en fruit', 'Alt-tekst: Twee peuters aan tafel met schalen groente en fruit' ) ); ?>" loading="lazy"></div>
      </div>
    </div>
  </section>

  <section class="sec blok-sec groepen" id="groepen" style="height:908.4px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/groepen-4b333.svg' ) ); ?>" alt="">Twee groepen, elk in een eigen tempo</div>
    <h2 class="kop"><?php mirakel_html( 'daycare_groepen_017', 'Baby\'s en peuters, <span>elk op hun eigen manier.</span>', 'Groepen · Baby\'s en peuters, elk op hun eigen manier.' ); ?></h2>
    <div class="kaarten">
      <article class="groep">
        <img src="<?php echo esc_url( mirakel_image_url( 'daycare_groep_018', 'img/daycare/groepen-0c856.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'daycare_groep_019', 'Baby op een grote rode zitzak', 'Alt-tekst: Baby op een grote rode zitzak' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'daycare_groep_020', 'Baby\'s, 0 tot 2 jaar', 'Groep · Baby\'s, 0 tot 2 jaar' ); ?></h3>
          <p><?php mirakel_text( 'daycare_groep_021', 'Op de babygroep volgen we zoveel mogelijk het eigen ritme van ieder kind. Voedingsmomenten, slaapmomenten en verzorging sluiten aan bij wat je baby nodig heeft.', 'Groep · Op de babygroep volgen we zoveel mogelijk het e…' ); ?></p>
          <ul class="chips-rij"><?php foreach ( mirakel_rows( 'daycare_groep_022_tags', array( 'Eigen ritme', 'Muziekles', 'Elke dag naar buiten' ) ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
        </div>
      </article>
      <article class="groep">
        <img src="<?php echo esc_url( mirakel_image_url( 'daycare_groep_025', 'img/daycare/groepen-ae06c.jpg' ) ); ?>" alt="<?php echo esc_attr( mirakel_get( 'daycare_groep_026', 'Drie lachende peuters leunen op een tafel', 'Alt-tekst: Drie lachende peuters leunen op een tafel' ) ); ?>">
        <div class="tekst">
          <h3><?php mirakel_text( 'daycare_groep_027', 'Peuters, 2 tot 4 jaar', 'Groep · Peuters, 2 tot 4 jaar' ); ?></h3>
          <p><?php mirakel_text( 'daycare_groep_028', 'Op de peutergroep wisselen spel, ontdekken, eten en rust elkaar af. Peuters helpen mee met opruimen, smeren zelf hun boterham als dat lukt en oefenen spelenderwijs.', 'Groep · Op de peutergroep wisselen spel, ontdekken, ete…' ); ?></p>
          <ul class="chips-rij"><?php foreach ( mirakel_rows( 'daycare_groep_029_tags', array( 'Peuterplus', 'Muziekles', 'Peutergym' ) ) as $text ) : ?><li><?php echo esc_html( $text ); ?></li><?php endforeach; ?></ul>
        </div>
      </article>
    </div>
  </section>

  <section class="sec blok-sec dag" id="dag" style="height:602px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/dag-a37f2.svg' ) ); ?>" alt="">Een dag bij Mirakel</div>
    <h2 class="kop"><?php mirakel_html( 'daycare_dag_033', 'Van brengen <span>tot halen.</span>', 'Dag · Van brengen tot halen.' ); ?></h2>
    <ol class="tijdlijn">
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'daycare_dag_034', '<span class="nr" style="background:#1ecc60;">1</span>07.30 tot 09.30', 'Dag · 107.30 tot 09.30' ); ?></div>
        <h3><?php mirakel_text( 'daycare_dag_035', 'Brengen', 'Dag · Brengen' ); ?></h3>
        <p><?php mirakel_text( 'daycare_dag_036', 'Tijd voor een korte overdracht, daarna spelen de kinderen vrij.', 'Dag · Tijd voor een korte overdracht, daarna spelen d…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'daycare_dag_037', '<span class="nr" style="background:#96b6f0;">2</span>10.00 tot 11.30', 'Dag · 210.00 tot 11.30' ); ?></div>
        <h3><?php mirakel_text( 'daycare_dag_038', 'Spelen en ontdekken', 'Dag · Spelen en ontdekken' ); ?></h3>
        <p><?php mirakel_text( 'daycare_dag_039', 'Na het eerste fruitmoment volgen activiteiten, binnen of buiten.', 'Dag · Na het eerste fruitmoment volgen activiteiten, …' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'daycare_dag_040', '<span class="nr" style="background:#fc555e;">3</span>11.30 tot 12.15', 'Dag · 311.30 tot 12.15' ); ?></div>
        <h3><?php mirakel_text( 'daycare_dag_041', 'Samen aan tafel', 'Dag · Samen aan tafel' ); ?></h3>
        <p><?php mirakel_text( 'daycare_dag_042', 'De lunch begint met het liedje Smakelijk eten. Oudere kinderen smeren zelf hun brood.', 'Dag · De lunch begint met het liedje Smakelijk eten. …' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'daycare_dag_043', '<span class="nr" style="background:#13237b;">4</span>13.00 tot 15.00', 'Dag · 413.00 tot 15.00' ); ?></div>
        <h3><?php mirakel_text( 'daycare_dag_044', 'Rust', 'Dag · Rust' ); ?></h3>
        <p><?php mirakel_text( 'daycare_dag_045', 'Slapen of rustig spelen, afgestemd op wat je kind nodig heeft.', 'Dag · Slapen of rustig spelen, afgestemd op wat je ki…' ); ?></p>
      </li>
      <li class="stap">
        <div class="tijd"><?php mirakel_html( 'daycare_dag_046', '<span class="nr" style="background:#0a94e5;">5</span>16.00 tot 18.30', 'Dag · 516.00 tot 18.30' ); ?></div>
        <h3><?php mirakel_text( 'daycare_dag_047', 'Halen', 'Dag · Halen' ); ?></h3>
        <p><?php mirakel_text( 'daycare_dag_048', 'Vanaf 16.00 uur haal je je kind op, met een goede overdracht.', 'Dag · Vanaf 16.00 uur haal je je kind op, met een goe…' ); ?></p>
      </li>
    </ol>
  </section>

  <section class="sec blok-sec activiteiten" id="activiteiten" style="height:550px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/act-103c4.svg' ) ); ?>" alt="">Wat we doen</div>
    <h2 class="kop"><?php mirakel_html( 'daycare_activiteiten_050', 'Elke dag <span>iets nieuws.</span>', 'Activiteiten · Elke dag iets nieuws.' ); ?></h2>
    <div class="tegels">
      <div class="tegel" style="background:#baccf2;"><h3><?php mirakel_text( 'daycare_activiteiten_051', 'Muziek', 'Activiteiten · Muziek' ); ?></h3><p><?php mirakel_text( 'daycare_activiteiten_052', 'Zingen, ritme en muziekles op de groep.', 'Activiteiten · Zingen, ritme en muziekles op de groep.' ); ?></p></div>
      <div class="tegel" style="background:#f7bdb6;"><h3><?php mirakel_text( 'daycare_activiteiten_053', 'Peutergym', 'Activiteiten · Peutergym' ); ?></h3><p><?php mirakel_text( 'daycare_activiteiten_054', 'Bewegen op een speelse manier.', 'Activiteiten · Bewegen op een speelse manier.' ); ?></p></div>
      <div class="tegel" style="background:#dce7d5;"><h3><?php mirakel_text( 'daycare_activiteiten_055', 'Peuterplus', 'Activiteiten · Peuterplus' ); ?></h3><p><?php mirakel_text( 'daycare_activiteiten_056', 'Extra activiteiten die uitdaging bieden, vaardigheden stimuleren en kinderen spelenderwijs voorbereiden op de basisschool.', 'Activiteiten · Extra activiteiten die uitdaging bieden, vaardi…' ); ?></p></div>
      <div class="tegel" style="background:#dce6f5;"><h3><?php mirakel_text( 'daycare_activiteiten_057', 'Elke dag buiten', 'Activiteiten · Elke dag buiten' ); ?></h3><p><?php mirakel_text( 'daycare_activiteiten_058', 'Als het weer het toelaat, gaan we iedere dag naar buiten.', 'Activiteiten · Als het weer het toelaat, gaan we iedere dag na…' ); ?></p></div>
    </div>
  </section>

  <section class="sec blok-sec locaties" id="locaties" style="height:840px;">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/loc-7551e.svg' ) ); ?>" alt="">Locaties met kinderdagverblijf</div>
    <h2 class="kop"><?php mirakel_html( 'daycare_locaties_060', 'Vier plekken <span>om te groeien.</span>', 'Locaties · Vier plekken om te groeien.' ); ?></h2>
    <div class="loc-kaarten">
        <?php mirakel_location_cards_daycare(); ?>
      </div>
  </section>

  <section class="sec kosten" id="kosten" style="height:526.2px;">
    <div class="rij">
      <div class="kost-kaart">
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/daycare/kosten-e796e.svg' ) ); ?>" alt="">Wat kost het?</div>
        <h2><?php mirakel_text( 'daycare_kosten_086', 'Uurtarief kinderdagverblijf 2027: € 12,02 tot € 13,02, afhankelijk van de locatie', 'Kosten · Uurtarief kinderdagverblijf 2027: € 12,02 tot €…' ); ?></h2>
        <p><?php mirakel_text( 'daycare_kosten_087', 'Met de kinderopvangtoeslag betaal je zelf vaak een stuk minder. Reken uit wat het voor jou kost.', 'Kosten · Met de kinderopvangtoeslag betaal je zelf vaak …' ); ?></p>
        <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'costs' ) ); ?>"><span class="blok"><?php mirakel_text( 'daycare_kosten_088', 'Bereken je kosten', 'Kosten · Bereken je kosten' ); ?></span><span class="snede-pijl" aria-hidden="true"></span></a>
      </div>
      <div class="faq">
        <h2><?php mirakel_text( 'daycare_kosten_089', 'Veelgestelde vragen', 'Kosten · Veelgestelde vragen' ); ?></h2>
        <div class="accordeon">
<?php foreach ( mirakel_faq_rows( 'daycare_kosten_090_faq', array( array( 'vraag' => 'Hoe gaat het wennen op het kinderdagverblijf?', 'antwoord' => 'Samen maken we een wenschema dat past bij jullie situatie. We bouwen de opvang rustig op, zodat je kind stap voor stap vertrouwd raakt met de groep.' ), array( 'vraag' => 'Wat eet mijn kind bij Mirakel?', 'antwoord' => 'We volgen de richtlijnen van het Voedingscentrum. Je kind krijgt vers fruit, volkorenbrood met gevarieerd beleg en gezonde tussendoortjes. Water is de belangrijkste dorstlesser, daarnaast is er halfvolle melk. Voor baby\'s volgen we het voedingsschema van thuis. Heeft je kind een allergie of dieet? Dan maken we daar samen afspraken over. Op enkele locaties kun je ook een warme maaltijd afnemen.' ), array( 'vraag' => 'Wat is Peuterplus?', 'antwoord' => 'Peuterplus zijn extra activiteiten die uitdaging bieden en je kind spelenderwijs voorbereiden op de basisschool. In Amsterdam en Amstelveen doen kinderen vanaf 3,5 jaar mee op hun eigen locatie, tijdens het rustmoment. In De Ronde Venen mogen kinderen vanaf 3 jaar gratis meedoen aan de peuterplusgroep op BSO De Schakel in Vinkeveen. De groep heeft maximaal acht kinderen, dus soms is er even een wachttijd. We brengen de kinderen erheen met onze eigen busjes.' ) ) ) as $i => $row ) : if ( 0 === $i ) : ?>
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
        <a class="alle" href="<?php echo esc_url( mirakel_page_url( 'veelgestelde-vragen' ) ); ?>"><?php mirakel_text( 'daycare_kosten_096', 'Alle veelgestelde vragen →', 'Kosten · Alle veelgestelde vragen →' ); ?></a>
      </div>
    </div>
  </section>

  <?php mirakel_render( 'site-kom' ); ?>
