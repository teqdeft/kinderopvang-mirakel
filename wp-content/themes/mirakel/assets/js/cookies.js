// Cookie banner (inc/cookies.php): stores the choice, runs held-back scripts after consent.
(function () {
  var cfg = window.mirakelCookieConfig || { naam: 'mirakel_cookies', versie: '1', dagen: 182, pad: '/' };
  var banner = document.getElementById('mirakel-cookies');
  var CATS = ['statistieken', 'marketing'];
  var keuze = lees();

  // Cookie value: "v1|statistieken=1|marketing=0".
  function lees() {
    var m = document.cookie.match(new RegExp('(?:^|; )' + cfg.naam + '=([^;]*)'));
    if (!m) return null;
    var delen = decodeURIComponent(m[1]).split('|');
    if (delen.shift() !== 'v' + cfg.versie) return null;
    var k = {};
    delen.forEach(function (d) { var p = d.split('='); k[p[0]] = p[1] === '1'; });
    return k;
  }
  function bewaar(k) {
    var waarde = ['v' + cfg.versie].concat(CATS.map(function (c) { return c + '=' + (k[c] ? 1 : 0); })).join('|');
    var tot = new Date(Date.now() + cfg.dagen * 864e5).toUTCString();
    document.cookie = cfg.naam + '=' + encodeURIComponent(waarde) + '; expires=' + tot + '; path=' + cfg.pad + '; SameSite=Lax' +
      (location.protocol === 'https:' ? '; Secure' : '');
    keuze = k;
    activeer();
    document.dispatchEvent(new CustomEvent('mirakel:cookies', { detail: k }));
  }

  // Held-back <script type="text/plain" data-cookie-categorie="…"> blocks become live scripts.
  function activeer() {
    if (!keuze) return;
    document.querySelectorAll('script[type="text/plain"][data-cookie-categorie]').forEach(function (oud) {
      if (!keuze[oud.getAttribute('data-cookie-categorie')]) return;
      var nieuw = document.createElement('script');
      Array.prototype.forEach.call(oud.attributes, function (a) {
        if (a.name !== 'type' && a.name !== 'data-cookie-categorie') nieuw.setAttribute(a.name, a.value);
      });
      nieuw.text = oud.text;
      oud.parentNode.replaceChild(nieuw, oud);
    });
  }

  window.mirakelCookies = {
    has: function (c) { return c === 'noodzakelijk' || !!(keuze && keuze[c]); },
    keuze: function () { return keuze; },
    open: function () { open(true); }
  };

  if (!banner) { activeer(); return; }
  var keuzes = banner.querySelector('#mc-keuzes');
  var knop = function (n) { return banner.querySelector('[data-mc="' + n + '"]'); };
  var terugFocus = null;

  function toonKeuzes(aan) {
    keuzes.hidden = !aan;
    knop('opslaan').hidden = !aan;
    knop('instellingen').hidden = aan;
    knop('instellingen').setAttribute('aria-expanded', aan ? 'true' : 'false');
    CATS.forEach(function (c) { banner.querySelector('#mc-' + c).checked = !!(keuze && keuze[c]); });
  }
  function open(metKeuzes) {
    terugFocus = document.activeElement;
    banner.hidden = false;
    toonKeuzes(!!metKeuzes);
    if (metKeuzes) banner.querySelector('#mc-statistieken').focus();
  }
  function sluit() {
    banner.hidden = true;
    if (terugFocus && terugFocus.focus && document.contains(terugFocus)) terugFocus.focus();
  }

  banner.addEventListener('click', function (e) {
    var b = e.target.closest('[data-mc]');
    if (!b) return;
    var actie = b.getAttribute('data-mc');
    if (actie === 'instellingen') { toonKeuzes(true); banner.querySelector('#mc-statistieken').focus(); return; }
    var k = {};
    CATS.forEach(function (c) {
      k[c] = actie === 'alles' ? true : actie === 'opslaan' ? banner.querySelector('#mc-' + c).checked : false;
    });
    bewaar(k);
    sluit();
  });
  banner.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && keuze) sluit(); // only once a choice exists; a first visit must choose
  });
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href$="#cookie-instellingen"]');
    if (!a) return;
    e.preventDefault();
    open(true);
  });

  if (keuze) activeer();
  else open(false);
})();
