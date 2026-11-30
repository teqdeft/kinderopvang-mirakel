/* costs.html – page script */
/* Cost calculator (indicative).
   Gross per month = uur/day x days/week x 52 weeks / 12 months x hourly rate 2027 (rates table above).
   Benefit = min(hours/month, 230) x min(hourly rate, maximum hourly rate) x benefit percentage.
   ASSUMPTIONS (not in the design, replace with the official 2027 figures once published):
   - maximum hourly rate: daycare 11.23, after-school care 9.98 (published 2026 maxima)
   - benefit percentage for the first child: 96% up to an income of 56,413, sliding linearly
     to 33.3% at 228,000 and above (simplified approximation of the official income table). */
(function(){
  var TARIEVEN = {
    kdv: [
      {naam:'Bovenkerkerweg', tarief:13.02},
      {naam:'Radboud', tarief:12.91},
      {naam:'De Stal', tarief:12.14},
      {naam:'Troetels', tarief:12.02}
    ],
    bso: [
      {naam:'Bovenkerkerweg', tarief:11.18},
      {naam:'Kalfjeslaan', tarief:11.26},
      {naam:'De Stal', tarief:10.43},
      {naam:'De Schakel', tarief:10.53}
    ]
  };
  var MAX_TARIEF = {kdv:11.23, bso:9.98};
  var STANDAARD_UREN = {kdv:10, bso:5};
  var MAX_UREN_PER_MAAND = 230;
  var INK_LAAG = 56413, INK_HOOG = 228000, PCT_MAX = 96, PCT_MIN = 33.3;

  var $ = function(id){ return document.getElementById(id); };
  var locatie = $('c-locatie'), inkomen = $('c-inkomen'), uren = $('c-uren'), dagen = $('c-dagen');
  var eur = function(n){ return '€ ' + n.toLocaleString('nl-NL',{minimumFractionDigits:2, maximumFractionDigits:2}); };

  function soort(){ return document.querySelector('input[name="soort"]:checked').value; }

  function vulLocaties(){
    var s = soort();
    locatie.innerHTML = '';
    TARIEVEN[s].forEach(function(l, i){
      var o = document.createElement('option');
      o.value = i; o.textContent = l.naam + ' (' + eur(l.tarief) + ')';
      locatie.appendChild(o);
    });
  }

  function percentage(ink){
    if (ink <= INK_LAAG) return PCT_MAX;
    if (ink >= INK_HOOG) return PCT_MIN;
    return PCT_MAX - (ink - INK_LAAG) / (INK_HOOG - INK_LAAG) * (PCT_MAX - PCT_MIN);
  }

  function reken(){
    var s = soort();
    var tarief = TARIEVEN[s][+locatie.value || 0].tarief;
    var u = Math.max(0, parseFloat(uren.value) || 0);
    var d = parseInt(dagen.value, 10) || 0;
    var ink = Math.max(0, parseFloat(inkomen.value) || 0);
    var urenMaand = u * d * 52 / 12;
    var bruto = urenMaand * tarief;
    var pct = percentage(ink);
    var toeslag = Math.min(urenMaand, MAX_UREN_PER_MAAND) * Math.min(tarief, MAX_TARIEF[s]) * pct / 100;
    var netto = Math.max(0, bruto - toeslag);
    $('o-uren').textContent = urenMaand.toLocaleString('nl-NL',{maximumFractionDigits:1}) + ' uur';
    $('o-tarief').textContent = eur(tarief);
    $('o-bruto').textContent = eur(bruto);
    $('o-pct').textContent = pct.toLocaleString('nl-NL',{minimumFractionDigits:1, maximumFractionDigits:1}) + '%';
    $('o-toeslag').textContent = '− ' + eur(toeslag);
    $('o-netto').innerHTML = eur(netto) + '<small>per maand</small>';
  }

  document.querySelectorAll('input[name="soort"]').forEach(function(r){
    r.addEventListener('change', function(){
      vulLocaties();
      uren.value = STANDAARD_UREN[soort()];
      reken();
    });
  });
  [locatie, inkomen, uren, dagen].forEach(function(el){
    el.addEventListener('input', reken);
    el.addEventListener('change', reken);
  });
  vulLocaties();
  reken();

  /* Accordion: one answer open at a time, so the section keeps its Figma height */
  var knoppen = document.querySelectorAll('.vraag button');
  function zet(b, open){
    b.setAttribute('aria-expanded', String(open));
    b.querySelector('i').textContent = open ? '–' : '+';
    $(b.getAttribute('aria-controls')).hidden = !open;
  }
  knoppen.forEach(function(b){
    b.addEventListener('click', function(){
      var open = b.getAttribute('aria-expanded') === 'true';
      knoppen.forEach(function(k){ zet(k, false); });
      if (!open) zet(b, true);
    });
  });
})();
