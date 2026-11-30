<?php
/**
 * Wat kost het – page content (from costs.html).
 *
 * Generated from the HTML site by design-data/tools/build-theme.js – edit the HTML site and rebuild.
 */
defined( 'ABSPATH' ) || exit;
?>
<section class="sec k-hero" id="kosten">
    <div class="gloed" style="left:1056px;top:-96px;width:960px;height:614.4px;"><div style="inset:-34.99% -22.4%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/hero-9fc8a.svg' ) ); ?>" alt=""></div></div>
    <div class="gloed" style="left:-230.4px;top:288px;width:768px;height:537.6px;"><div style="inset:-34.97% -24.48%;"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/hero-5a0b0.svg' ) ); ?>" alt=""></div></div>

    <div class="inhoud">
      <div class="tekst">
        <p class="kruimel">Kosten</p>
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/hero-e796e.svg' ) ); ?>" alt="">Tarieven en toeslag 2027</div>
        <h1><span class="r1">Wat kost kinderopvang</span> <br><span>bij Mirakel?</span></h1>
        <p class="lead">Je betaalt een uurtarief. Via de kinderopvangtoeslag krijg je een deel terug. Wat overblijft, betaal je zelf.</p>
        <div class="knoppen">
          <a class="knop dark" href="#rekenmodule"><span class="blok">Bereken je kosten</span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop light ext" href="#"><span class="blok">Tarieven 2027 als PDF</span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>
      <div class="beeld">

        <span class="foto foto-1920"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-6c948.png' ) ); ?>" alt="Kinderen maken groente en fruit klaar aan tafel"></span>
        <span class="foto foto-1440"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-boog-breed.png' ) ); ?>" alt="Kinderen maken groente en fruit klaar aan tafel" loading="lazy"></span>
        <span class="foto foto-768"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-boog-smal.png' ) ); ?>" alt="Kinderen maken groente en fruit klaar aan tafel" loading="lazy"></span>
      </div>
    </div>
  </section>

  <section class="sec tarieven" id="tarieven">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/tarieven-4b333.svg' ) ); ?>" alt="">Uurtarieven 2027</div>
    <h2 class="kop60">Wat je <span>per uur betaalt.</span></h2>
    <table class="tabel">
      <thead>
        <tr><th scope="col">Opvang</th><th scope="col">Uurtarief 2027</th><th scope="col">Locatie</th></tr>
      </thead>
      <tbody>
        <tr><td>Kinderdagverblijf Amstelveen</td><td class="tarief">€ 13,02</td><td>Bovenkerkerweg</td></tr>
        <tr><td>Kinderdagverblijf Amsterdam</td><td class="tarief">€ 12,91</td><td>Radboud</td></tr>
        <tr><td>Kinderdagverblijf De Stal</td><td class="tarief">€ 12,14</td><td>Waverveen</td></tr>
        <tr><td>Kinderdagverblijf Troetels</td><td class="tarief">€ 12,02</td><td>Vinkeveen</td></tr>
        <tr><td>BSO Amstelveen</td><td class="tarief">€ 11,18</td><td>Bovenkerkerweg [en Pinoké?]</td></tr>
        <tr><td>BSO Amsterdam</td><td class="tarief">€ 11,26</td><td>Kalfjeslaan</td></tr>
        <tr><td>BSO De Stal</td><td class="tarief">€ 10,43</td><td>Waverveen</td></tr>
        <tr><td>BSO Vinkeveen</td><td class="tarief">€ 10,53</td><td>De Schakel</td></tr>
      </tbody>
    </table>
    <p class="noot">Uurtarief bij 52 weken opvang per jaar. Alle tarieven, ook voor extra dagen, staan in de tarieven-PDF.</p>
  </section>

  <section class="sec reken" id="rekenmodule">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/reken-a37f2.svg' ) ); ?>" alt="">Rekenhulp</div>
    <h2 class="kop60">Reken uit wat je <span>zelf betaalt.</span></h2>
    <p class="lead">Vul je inkomen en het aantal uren opvang in. De rekenhulp laat zien wat je na de kinderopvangtoeslag zelf betaalt.</p>

    <div class="calc">
      <form id="calc" novalidate onsubmit="return false;">
        <fieldset class="veld breed">
          <legend>Soort opvang</legend>
          <div class="soort">
            <input type="radio" name="soort" id="soort-kdv" value="kdv" checked><label for="soort-kdv">Kinderdagverblijf</label>
            <input type="radio" name="soort" id="soort-bso" value="bso"><label for="soort-bso">Buitenschoolse opvang</label>
          </div>
        </fieldset>
        <div class="veld">
          <label for="c-locatie">Locatie</label>
          <select class="invoer" id="c-locatie"></select>
        </div>
        <div class="veld">
          <label for="c-inkomen">Gezamenlijk inkomen per jaar</label>
          <div class="euro"><span aria-hidden="true">€</span><input class="invoer" id="c-inkomen" type="number" inputmode="numeric" min="0" step="1000" value="60000"></div>
        </div>
        <div class="veld">
          <label for="c-uren">Uren opvang per dag</label>
          <input class="invoer" id="c-uren" type="number" inputmode="decimal" min="0" max="12" step="0.5" value="10">
        </div>
        <div class="veld">
          <label for="c-dagen">Dagen per week</label>
          <select class="invoer" id="c-dagen">
            <option value="1">1 dag</option>
            <option value="2" selected>2 dagen</option>
            <option value="3">3 dagen</option>
            <option value="4">4 dagen</option>
            <option value="5">5 dagen</option>
          </select>
        </div>
      </form>

      <div class="uitkomst" aria-live="polite">
        <h3>Jouw schatting per maand</h3>
        <dl>
          <div><dt>Uren opvang per maand, à <span id="o-tarief">–</span> per uur</dt><dd id="o-uren">–</dd></div>
          <div><dt>Brutokosten per maand</dt><dd id="o-bruto">–</dd></div>
          <div><dt>Kinderopvangtoeslag (indicatief, <span id="o-pct">–</span>)</dt><dd id="o-toeslag">–</dd></div>
        </dl>
        <div class="netto"><span>Je betaalt zelf</span><output id="o-netto" for="c-locatie c-inkomen c-uren c-dagen">–</output></div>
        <p class="disclaimer">Indicatieve berekening voor een eerste kind, op basis van 52 weken opvang per jaar. Je werkelijke kinderopvangtoeslag hangt af van je situatie; controleer dit bij de Belastingdienst.</p>
      </div>
    </div>
  </section>

  <section class="sec stappen" id="zo-werkt-het">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/stappen-7551e.svg' ) ); ?>" alt="">Zo werkt de toeslag</div>
    <h2 class="kop60">In drie <span>stappen.</span></h2>
    <ol>
      <li class="stap">
        <span class="nr" style="background:#1ecc60;">1</span>
        <h3>Kinderopvangtoeslag</h3>
        <p>Wat het is en wie er recht op heeft.</p>
        <a class="lees" href="#faq">Lees meer in de veelgestelde vragen →</a>
      </li>
      <li class="stap">
        <span class="nr" style="background:#0a94e5;">2</span>
        <h3>Wat je zelf betaalt</h3>
        <p>Een rekenvoorbeeld met het uurtarief en de toeslag.</p>
        <a class="lees" href="#faq">Lees meer in de veelgestelde vragen →</a>
      </li>
      <li class="stap">
        <span class="nr" style="background:#fc555e;">3</span>
        <h3>Aanvragen</h3>
        <p>Je vraagt de toeslag aan bij de Belastingdienst.</p>
        <a class="lees" href="https://www.belastingdienst.nl/">Naar de Belastingdienst →</a>
      </li>
    </ol>
  </section>

  <section class="sec arr" id="downloads">
    <div class="kolommen">
      <div class="blok" style="background:#dce6f5;">
        <h2>Arrangementen</h2>
        <p>Een overzicht van onze pakketten en wat erbij hoort.</p>
        <a class="lees" href="#">Bekijk de arrangementen →</a>
      </div>
      <div class="blok" style="background:#fff;">
        <h2>Downloads</h2>
        <a class="lees" href="#">Tarieven 2027 (PDF) →</a>
        <a class="lees" href="#">Algemene voorwaarden (PDF) →</a>
        <a class="lees" href="#">Arrangementen (PDF) →</a>
      </div>
      <div class="vragen">
        <h2>Vragen over kosten</h2>
        <div class="accordeon">
          <div class="vraag">
            <button type="button" aria-expanded="true" aria-controls="a1"><span>Wanneer betaal ik de factuur?</span><i aria-hidden="true">–</i></button>
            <p class="antwoord" id="a1">[Antwoord van Mirakel volgt]</p>
          </div>
          <div class="vraag">
            <button type="button" aria-expanded="false" aria-controls="a2"><span>Kan ik uren ruilen?</span><i aria-hidden="true">+</i></button>
            <p class="antwoord" id="a2" hidden>[Antwoord van Mirakel volgt]</p>
          </div>
          <div class="vraag">
            <button type="button" aria-expanded="false" aria-controls="a3"><span>Hoe zeg ik de opvang op?</span><i aria-hidden="true">+</i></button>
            <p class="antwoord" id="a3" hidden>[Antwoord van Mirakel volgt]</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="sec kom" id="kom-kijken">
    <div class="vlak">
      <img src="<?php echo esc_url( mirakel_asset( 'svg/shared/kom-pattern.svg' ) ); ?>" alt="">
      <div class="inhoud">
        <h2>Kom gerust een keer <em>kijken.</em></h2>
        <p class="intro">Plan een rondleiding op een van onze locaties, of bel het hoofdkantoor op 020 661 30 35.</p>
        <div class="kaarten">
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-calendar.svg' ) ); ?>" alt="">
            <h3>Rondleiding aanvragen</h3>
            <p>Kies een locatie en een moment dat jou past.</p>
            <div class="spacer"></div>
            <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok">Rondleiding</span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-phone.svg' ) ); ?>" alt="">
            <h3>Inschrijven</h3>
            <p>Schrijf je kind in via ons aanmeldportaal.</p>
            <div class="spacer"></div>
            <a class="knop dark ext" href="#register"><span class="blok">Inschrijven</span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>
