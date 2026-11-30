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
        if (el.validity.valueMissing || !el.value.trim()) return 'Please enter your first and last name.';
        if (el.validity.tooShort) return 'Your name looks too short.';
      }},
      telefoon: { el: document.getElementById('f-telefoon'), msg: function (el) {
        if (el.validity.valueMissing) return 'Please enter your phone number.';
        if (el.validity.patternMismatch || !/^\+?[0-9][0-9 ()\-]{8,17}$/.test(el.value.trim())) return 'Please enter a valid phone number, for example 06 12345678.';
      }},
      email: { el: document.getElementById('f-email'), msg: function (el) {
        if (el.validity.valueMissing) return 'Please enter your email address.';
        if (el.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(el.value)) return 'Please enter a valid email address, for example name@example.com.';
      }},
      cv: { el: cv, msg: function (el) {
        var f = el.files && el.files[0];
        if (!f) return;
        if (!/\.(pdf|docx?)$/i.test(f.name)) return 'Please upload your CV as a PDF or Word file.';
        if (f.size > MAX_MB * 1024 * 1024) return 'Your CV is too large. The maximum is ' + MAX_MB + ' MB.';
      }},
      akkoord: { el: document.getElementById('f-akkoord'), msg: function (el) {
        if (!el.checked) return 'Please agree to how long your details are kept.';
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
      status.textContent = 'Application sent. Thanks for applying! We\'ll contact you as soon as possible.';
    });
  })();
