/* Text pages: the questions open and close; "Op deze pagina" marks the section being read. */
(function () {
  document.querySelectorAll('.tp-vraag button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      var panel = document.getElementById(btn.getAttribute('aria-controls'));
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      btn.querySelector('.teken').textContent = open ? '+' : '–';
      if (panel) panel.hidden = open;
    });
  });

  // Open the question a link points to (e.g. #tp-vraag-3).
  function openFromHash() {
    var el = location.hash && document.getElementById(location.hash.slice(1));
    if (el && el.classList.contains('tp-antwoord') && el.hidden) {
      var btn = document.querySelector('[aria-controls="' + el.id + '"]');
      if (btn) btn.click();
    }
  }
  openFromHash();
  window.addEventListener('hashchange', openFromHash);

  var links = Array.prototype.slice.call(document.querySelectorAll('.tp-ankers a'));
  if (!links.length || !('IntersectionObserver' in window)) return;
  var byId = {};
  links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      links.forEach(function (a) { a.classList.remove('is-actief'); a.removeAttribute('aria-current'); });
      var a = byId[e.target.id];
      if (a) { a.classList.add('is-actief'); a.setAttribute('aria-current', 'true'); }
    });
  }, { rootMargin: '-30% 0px -60% 0px' });
  document.querySelectorAll('.tp-sectie').forEach(function (s) { io.observe(s); });
})();

/* Locaties overview: filter the cards by kind of care and place. */
(function () {
  var root = document.querySelector('.lo');
  if (!root) return;
  var state = { soort: '', plaats: '' };
  var cards = Array.prototype.slice.call(root.querySelectorAll('.lo-kaart'));
  function apply() {
    var shown = 0;
    cards.forEach(function (c) {
      var ok = (!state.soort || (' ' + c.dataset.soort + ' ').indexOf(' ' + state.soort + ' ') > -1) &&
               (!state.plaats || c.dataset.plaats === state.plaats);
      c.hidden = !ok;
      if (ok) shown++;
    });
    root.querySelector('.lo-aantal span').textContent = shown;
    root.querySelector('.lo-aantal').lastChild.textContent = shown === 1 ? ' locatie' : ' locaties';
    root.querySelector('.lo-leeg').hidden = shown > 0;
  }
  root.querySelectorAll('.lo-filter').forEach(function (group) {
    group.addEventListener('click', function (e) {
      var btn = e.target.closest('.lo-pill');
      if (!btn) return;
      group.querySelectorAll('.lo-pill').forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
      state[group.dataset.filter] = btn.dataset.waarde;
      apply();
    });
  });
  // ?opvang=kdv|bso preselects the kind of care (links from the opvangsoort pages).
  var pre = new URLSearchParams(location.search).get('opvang');
  if (pre) {
    var b = root.querySelector('[data-filter="soort"] [data-waarde="' + pre.toLowerCase() + '"]');
    if (b) b.click();
  }
})();
