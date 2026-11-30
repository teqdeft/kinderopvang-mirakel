<?php
/**
 * What does it cost – page content (from costs.html).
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
        <p class="kruimel">Costs</p>
        <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/hero-e796e.svg' ) ); ?>" alt="">Rates and benefit 2027</div>
        <h1><span class="r1">What does childcare cost</span><br><span>at Mirakel?</span></h1>
        <p class="lead">You pay an hourly rate. Through the childcare benefit you get part of it back. What's left, you pay yourself.</p>
        <div class="knoppen">
          <a class="knop dark" href="#rekenmodule"><span class="blok">Calculate your costs</span><span class="snede-pijl" aria-hidden="true"></span></a>
          <a class="knop light ext" href="#"><span class="blok">Rates 2027 as PDF</span><span class="snede-pijl" aria-hidden="true"></span></a>
        </div>
      </div>
      <div class="beeld">

        <span class="foto foto-1920"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-6c948.png' ) ); ?>" alt="Children preparing vegetables and fruit at the table"></span>
        <span class="foto foto-1440"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-boog-breed.png' ) ); ?>" alt="Children preparing vegetables and fruit at the table" loading="lazy"></span>
        <span class="foto foto-768"><img src="<?php echo esc_url( mirakel_asset( 'img/costs/hero-boog-smal.png' ) ); ?>" alt="Children preparing vegetables and fruit at the table" loading="lazy"></span>
      </div>
    </div>
  </section>

  <section class="sec tarieven" id="tarieven">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/tarieven-4b333.svg' ) ); ?>" alt="">Hourly rates 2027</div>
    <h2 class="kop60">What you pay <span>per hour.</span></h2>
    <table class="tabel">
      <thead>
        <tr><th scope="col">Childcare</th><th scope="col">Hourly rate 2027</th><th scope="col">Location</th></tr>
      </thead>
      <tbody>
        <tr><td>Daycare Amstelveen</td><td class="tarief">€ 13.02</td><td>Bovenkerkerweg</td></tr>
        <tr><td>Daycare Amsterdam</td><td class="tarief">€ 12.91</td><td>Radboud</td></tr>
        <tr><td>Daycare De Stal</td><td class="tarief">€ 12.14</td><td>Waverveen</td></tr>
        <tr><td>Daycare Troetels</td><td class="tarief">€ 12.02</td><td>Vinkeveen</td></tr>
        <tr><td>After-school care Amstelveen</td><td class="tarief">€ 11.18</td><td>Bovenkerkerweg [and Pinoké?]</td></tr>
        <tr><td>After-school care Amsterdam</td><td class="tarief">€ 11.26</td><td>Kalfjeslaan</td></tr>
        <tr><td>After-school care De Stal</td><td class="tarief">€ 10.43</td><td>Waverveen</td></tr>
        <tr><td>After-school care Vinkeveen</td><td class="tarief">€ 10.53</td><td>De Schakel</td></tr>
      </tbody>
    </table>
    <p class="noot">Hourly rate for 52 weeks of care per year. All rates, including extra days, are in the rates PDF.</p>
  </section>

  <section class="sec reken" id="rekenmodule">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/reken-a37f2.svg' ) ); ?>" alt="">Calculator</div>
    <h2 class="kop60">Work out what you <span>pay yourself.</span></h2>
    <p class="lead">Enter your income and the number of hours of care. The calculator shows what you pay yourself after the childcare benefit.</p>

    <div class="calc">
      <form id="calc" novalidate onsubmit="return false;">
        <fieldset class="veld breed">
          <legend>Type of care</legend>
          <div class="soort">
            <input type="radio" name="soort" id="soort-kdv" value="kdv" checked><label for="soort-kdv">Daycare</label>
            <input type="radio" name="soort" id="soort-bso" value="bso"><label for="soort-bso">After-school care</label>
          </div>
        </fieldset>
        <div class="veld">
          <label for="c-locatie">Location</label>
          <select class="invoer" id="c-locatie"></select>
        </div>
        <div class="veld">
          <label for="c-inkomen">Joint household income per year</label>
          <div class="euro"><span aria-hidden="true">€</span><input class="invoer" id="c-inkomen" type="number" inputmode="numeric" min="0" step="1000" value="60000"></div>
        </div>
        <div class="veld">
          <label for="c-uren">Hours of care per day</label>
          <input class="invoer" id="c-uren" type="number" inputmode="decimal" min="0" max="12" step="0.5" value="10">
        </div>
        <div class="veld">
          <label for="c-dagen">Days per week</label>
          <select class="invoer" id="c-dagen">
            <option value="1">1 day</option>
            <option value="2" selected>2 days</option>
            <option value="3">3 days</option>
            <option value="4">4 days</option>
            <option value="5">5 days</option>
          </select>
        </div>
      </form>

      <div class="uitkomst" aria-live="polite">
        <h3>Your estimate per month</h3>
        <dl>
          <div><dt>Hours of care per month, at <span id="o-tarief">–</span> per hour</dt><dd id="o-uren">–</dd></div>
          <div><dt>Gross cost per month</dt><dd id="o-bruto">–</dd></div>
          <div><dt>Childcare benefit (indicative, <span id="o-pct">–</span>)</dt><dd id="o-toeslag">–</dd></div>
        </dl>
        <div class="netto"><span>You pay yourself</span><output id="o-netto" for="c-locatie c-inkomen c-uren c-dagen">–</output></div>
        <p class="disclaimer">Indicative estimate for a first child, based on 52 weeks of care per year. Your actual childcare benefit depends on your situation; check it with the Dutch Tax Administration.</p>
      </div>
    </div>
  </section>

  <section class="sec stappen" id="zo-werkt-het">
    <div class="label"><img src="<?php echo esc_url( mirakel_asset( 'svg/costs/stappen-7551e.svg' ) ); ?>" alt="">How the benefit works</div>
    <h2 class="kop60">In three <span>steps.</span></h2>
    <ol>
      <li class="stap">
        <span class="nr" style="background:#1ecc60;">1</span>
        <h3>Childcare benefit</h3>
        <p>What it is and who is entitled to it.</p>
        <a class="lees" href="#faq">Read more in the FAQ  →</a>
      </li>
      <li class="stap">
        <span class="nr" style="background:#0a94e5;">2</span>
        <h3>What you pay yourself</h3>
        <p>A worked example with the hourly rate and the benefit.</p>
        <a class="lees" href="#faq">Read more in the FAQ  →</a>
      </li>
      <li class="stap">
        <span class="nr" style="background:#fc555e;">3</span>
        <h3>Applying</h3>
        <p>You apply for the benefit with the Dutch Tax Administration.</p>
        <a class="lees" href="https://www.belastingdienst.nl/">To the Tax Administration  →</a>
      </li>
    </ol>
  </section>

  <section class="sec arr" id="downloads">
    <div class="kolommen">
      <div class="blok" style="background:#dce6f5;">
        <h2>Packages</h2>
        <p>An overview of our packages and what's included.</p>
        <a class="lees" href="#">View the packages  →</a>
      </div>
      <div class="blok" style="background:#fff;">
        <h2>Downloads</h2>
        <a class="lees" href="#">Rates 2027 (PDF)  →</a>
        <a class="lees" href="#">Terms and conditions (PDF)  →</a>
        <a class="lees" href="#">Packages (PDF)  →</a>
      </div>
      <div class="vragen">
        <h2>Questions about costs</h2>
        <div class="accordeon">
          <div class="vraag">
            <button type="button" aria-expanded="true" aria-controls="a1"><span>When do I pay the invoice?</span><i aria-hidden="true">–</i></button>
            <p class="antwoord" id="a1">[Answer from Mirakel to follow]</p>
          </div>
          <div class="vraag">
            <button type="button" aria-expanded="false" aria-controls="a2"><span>Can I swap hours?</span><i aria-hidden="true">+</i></button>
            <p class="antwoord" id="a2" hidden>[Answer from Mirakel to follow]</p>
          </div>
          <div class="vraag">
            <button type="button" aria-expanded="false" aria-controls="a3"><span>How do I cancel childcare?</span><i aria-hidden="true">+</i></button>
            <p class="antwoord" id="a3" hidden>[Answer from Mirakel to follow]</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="sec kom" id="kom-kijken">
    <div class="vlak">
      <img src="<?php echo esc_url( mirakel_asset( 'svg/shared/kom-pattern.svg' ) ); ?>" alt="">
      <div class="inhoud">
        <h2>Come and <em>have a look.</em></h2>
        <p class="intro">Book a tour at one of our locations, or call our head office on 020 661 30 35.</p>
        <div class="kaarten">
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-calendar.svg' ) ); ?>" alt="">
            <h3>Request a tour</h3>
            <p>Choose a location and a time that suits you.</p>
            <div class="spacer"></div>
            <a class="knop dark" href="<?php echo esc_url( mirakel_url( 'location', 'tour' ) ); ?>"><span class="blok">Book a tour</span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
          <div class="kaart-wit">
            <img class="ico30" src="<?php echo esc_url( mirakel_asset( 'svg/shared/icon-phone.svg' ) ); ?>" alt="">
            <h3>Register</h3>
            <p>Register your child through our enrolment portal.</p>
            <div class="spacer"></div>
            <a class="knop dark ext" href="#register"><span class="blok">Register</span><span class="snede-pijl" aria-hidden="true"></span></a>
          </div>
        </div>
      </div>
    </div>
  </section>
