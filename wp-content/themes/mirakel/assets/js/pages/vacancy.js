/* vacancy.html – page script */
// "Andere vacatures" as a slider when the cards do not fit (Figma dev note): arrows next to the heading, dots below.
  (function () {
    var rij = document.querySelector('.andere .vacatures'), kop = document.getElementById('andere-kop');
    if (!rij || !kop || rij.children.length < 3) return;
    var kaarten = [].slice.call(rij.children);
    rij.setAttribute('role', 'list');
    kaarten.forEach(function (k) { k.setAttribute('role', 'listitem'); });

    var regel = document.createElement('div');
    regel.className = 'andere__kop';
    kop.parentNode.insertBefore(regel, kop);
    regel.appendChild(kop);
    var pijlen = document.createElement('div');
    pijlen.className = 'andere__pijlen';
    function knop(label, pad, stap) {
      var b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', label);
      b.innerHTML = '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + pad + '"/></svg>';
      b.addEventListener('click', function () { naar((doel === null ? positie() : doel) + stap); });
      pijlen.appendChild(b);
      return b;
    }
    var vorige = knop('Vorige vacature', 'M16 9H2M8 3L2 9l6 6', -1), volgende = knop('Volgende vacature', 'M2 9h14M10 3l6 6-6 6', 1);
    regel.appendChild(pijlen);
    var stippen = document.createElement('div');
    stippen.className = 'andere__stippen';
    stippen.setAttribute('aria-hidden', 'true');
    rij.parentNode.insertBefore(stippen, rij.nextSibling);

    // The places the slider can stop at: one per card, as far as it can scroll.
    function plekken() {
      var eind = rij.scrollWidth - rij.clientWidth, uit = [];
      kaarten.forEach(function (k) {
        var x = Math.min(k.offsetLeft - kaarten[0].offsetLeft, eind);
        if (!uit.length || x - uit[uit.length - 1] > 2) uit.push(x);
      });
      return uit;
    }
    function positie() {
      var p = plekken(), best = 0;
      p.forEach(function (x, i) { if (Math.abs(x - rij.scrollLeft) < Math.abs(p[best] - rij.scrollLeft)) best = i; });
      return best;
    }
    // While an arrow scrolls the row, snapping is off: a snap halfway would cancel the movement.
    var doel = null, klaar;
    function naar(i) {
      var p = plekken(), rustig = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      doel = Math.max(0, Math.min(p.length - 1, i));
      rij.style.scrollSnapType = 'none';
      rij.scrollTo({ left: p[doel], behavior: rustig ? 'auto' : 'smooth' });
      clearTimeout(klaar);
      klaar = setTimeout(function () { if (doel !== null) { rij.scrollTo({ left: plekken()[doel], behavior: 'auto' }); einde(); } }, 1200);
      toon();
    }
    function einde() {
      clearTimeout(klaar);
      doel = null;
      rij.style.scrollSnapType = '';
      toon();
    }
    // The visitor takes over (swipe, trackpad): snapping goes back on at once.
    ['pointerdown', 'touchstart', 'wheel'].forEach(function (t) {
      rij.addEventListener(t, function () { if (doel !== null) einde(); }, { passive: true });
    });
    function toon() {
      var n = plekken().length, nu = doel === null ? positie() : doel;
      pijlen.hidden = stippen.hidden = n < 2;
      while (stippen.children.length < n) stippen.appendChild(document.createElement('span'));
      while (stippen.children.length > n) stippen.removeChild(stippen.lastChild);
      [].forEach.call(stippen.children, function (s, i) { s.classList.toggle('aan', i === nu); });
      vorige.disabled = nu === 0;
      volgende.disabled = nu >= n - 1;
    }
    rij.addEventListener('scroll', function () {
      if (doel !== null && Math.abs(rij.scrollLeft - plekken()[doel]) < 1.5) einde(); else toon();
    }, { passive: true });
    window.addEventListener('resize', toon);
    window.addEventListener('load', toon);
    toon();
  })();

  // Application form: client-side validation, inline errors, in-place confirmation (per the Figma dev note).
  (function () {
    var form = document.getElementById('sollicitatieformulier');
    if (!form) return;
    var cf7 = !!form.closest('.wpcf7'); // WordPress: a Contact Form 7 form, sent when valid
    var vak = document.getElementById('formvak');
    var bevestiging = document.getElementById('bevestiging');
    var kop = document.getElementById('bevestiging-kop');
    var status = document.getElementById('status');
    var cv = document.getElementById('f-cv');
    var drop = document.getElementById('drop');
    var cvTekst = document.getElementById('cv-tekst');
    var CV_LEEG = cvTekst.textContent;
    var MAX_MB = 10;
    var gepoogd = false;

    var velden = {
      naam: { el: document.getElementById('f-naam'), msg: function (el) {
        if (!el.value.trim()) return 'Vul je voor- en achternaam in.';
        if (el.value.trim().length < 2) return 'Je naam lijkt te kort.';
      }},
      telefoon: { el: document.getElementById('f-telefoon'), msg: function (el) {
        if (!el.value.trim()) return 'Vul je telefoonnummer in.';
        if (!/^\+?[0-9][0-9 ()\-]{8,17}$/.test(el.value.trim())) return 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12345678.';
      }},
      email: { el: document.getElementById('f-email'), msg: function (el) {
        if (!el.value.trim()) return 'Vul je e-mailadres in.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) return 'Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.';
      }},
      cv: { el: cv, msg: function (el) {
        var f = el.files && el.files[0];
        if (!f) return;
        if (!/\.(pdf|docx?)$/i.test(f.name)) return 'Upload je cv als pdf- of Word-bestand.';
        if (f.size > MAX_MB * 1024 * 1024) return 'Je cv is te groot. Het maximum is ' + MAX_MB + ' MB.';
      }},
      akkoord: { el: document.getElementById('f-akkoord'), msg: function (el) {
        if (!el.checked) return 'Ga akkoord met hoe lang we je gegevens bewaren.';
      }}
    };

    function controleer(naam) {
      var v = velden[naam];
      var fout = v.msg(v.el) || '';
      var wrap = form.querySelector('[data-veld="' + naam + '"]');
      var box = naam === 'akkoord' ? wrap.querySelector('.akkoord') : wrap;
      document.getElementById('e-' + naam).textContent = fout;
      box.classList.toggle('ongeldig', !!fout);
      v.el.setAttribute('aria-invalid', fout ? 'true' : 'false');
      return !fout;
    }

    Object.keys(velden).forEach(function (naam) {
      var el = velden[naam].el;
      el.addEventListener(el.type === 'checkbox' || el.type === 'file' ? 'change' : 'input', function () { if (gepoogd) controleer(naam); });
      el.addEventListener('blur', function () { if (gepoogd || el.value) controleer(naam); });
    });

    // CV: show the chosen file name; native drag-and-drop onto the file input still works.
    cv.addEventListener('change', function () {
      var f = cv.files && cv.files[0];
      cvTekst.textContent = f ? f.name : CV_LEEG;
      drop.classList.toggle('gekozen', !!f);
      controleer('cv');
    });
    ['dragenter', 'dragover'].forEach(function (t) { cv.addEventListener(t, function () { drop.classList.add('sleep'); }); });
    ['dragleave', 'drop'].forEach(function (t) { cv.addEventListener(t, function () { drop.classList.remove('sleep'); }); });

    // Capture phase: runs before Contact Form 7 sends, and stops it while a field is not right.
    form.addEventListener('submit', function (e) {
      gepoogd = true;
      var eerste = null;
      Object.keys(velden).forEach(function (naam) {
        if (!controleer(naam) && !eerste) eerste = velden[naam].el;
      });
      if (eerste) { e.preventDefault(); e.stopImmediatePropagation(); eerste.focus(); return; }
      if (!cf7) { e.preventDefault(); bevestig(); }
    }, true);

    // Errors found when sending (e.g. a file the server refuses): shown like the design's own.
    form.addEventListener('wpcf7invalid', function (e) {
      var eerste = null;
      (e.detail.apiResponse.invalid_fields || []).forEach(function (f) {
        var fout = document.getElementById('e-' + f.field);
        var wrap = form.querySelector('[data-veld="' + f.field + '"]');
        if (!fout || !wrap) return;
        fout.textContent = f.message;
        (f.field === 'akkoord' ? wrap.querySelector('.akkoord') : wrap).classList.add('ongeldig');
        if (velden[f.field]) {
          velden[f.field].el.setAttribute('aria-invalid', 'true');
          if (!eerste) eerste = velden[f.field].el;
        }
      });
      if (eerste) eerste.focus();
    });
    form.addEventListener('wpcf7mailsent', function () { bevestig(); });

    // Sent: swap the form for the confirmation card in place, keeping the row height so the steps card beside it
    // does not jump.
    function bevestig() {
      var rij = vak.parentNode;
      rij.style.minHeight = rij.offsetHeight + 'px';
      vak.style.alignSelf = 'flex-start';
      form.hidden = true;
      form.style.display = 'none';
      bevestiging.hidden = false;
      kop.focus();
      status.textContent = 'Sollicitatie verstuurd. Bedankt voor je sollicitatie! We nemen zo snel mogelijk contact met je op.';
    }
  })();
