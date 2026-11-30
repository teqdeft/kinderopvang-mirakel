/* vacancy.html – page script */
// Application form: client-side validation, inline errors, in-place confirmation (per the Figma dev note).
  (function () {
    var form = document.getElementById('sollicitatieformulier');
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
        if (el.validity.valueMissing || !el.value.trim()) return 'Vul je voor- en achternaam in.';
        if (el.validity.tooShort) return 'Je naam lijkt te kort.';
      }},
      telefoon: { el: document.getElementById('f-telefoon'), msg: function (el) {
        if (el.validity.valueMissing) return 'Vul je telefoonnummer in.';
        if (el.validity.patternMismatch || !/^\+?[0-9][0-9 ()\-]{8,17}$/.test(el.value.trim())) return 'Vul een geldig telefoonnummer in, bijvoorbeeld 06 12345678.';
      }},
      email: { el: document.getElementById('f-email'), msg: function (el) {
        if (el.validity.valueMissing) return 'Vul je e-mailadres in.';
        if (el.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) return 'Vul een geldig e-mailadres in, bijvoorbeeld naam@voorbeeld.nl.';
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

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      gepoogd = true;
      var eerste = null;
      Object.keys(velden).forEach(function (naam) {
        if (!controleer(naam) && !eerste) eerste = velden[naam].el;
      });
      if (eerste) { eerste.focus(); return; }

      // Success: no network call in this static build. Swap the form for the confirmation card in place,
      // keeping the row height so the steps card beside it does not jump.
      var rij = vak.parentNode;
      rij.style.minHeight = rij.offsetHeight + 'px';
      vak.style.alignSelf = 'flex-start';
      form.hidden = true;
      form.style.display = 'none';
      bevestiging.hidden = false;
      kop.focus();
      status.textContent = 'Sollicitatie verstuurd. Bedankt voor je sollicitatie! We nemen zo snel mogelijk contact met je op.';
    });
  })();
