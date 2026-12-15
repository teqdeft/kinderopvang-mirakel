/* mirakel-home.html – page script */
// Homepage-only motion: hero cards follow the mouse, opvang parallax, location map.
(function () {
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = matchMedia('(pointer: fine)').matches;

  // Hero cards react softly to the mouse.
  var hero = document.querySelector('.hero');
  var cards = [].slice.call(hero.querySelectorAll('.card'));
  if (fine && !reduce) {
    var depth = [16, 26, 18, 28];
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect();
      var nx = (e.clientX - r.left) / r.width * 2 - 1, ny = (e.clientY - r.top) / r.height * 2 - 1;
      cards.forEach(function (c, i) {
        c.style.setProperty('--tx', (nx * depth[i]).toFixed(1) + 'px');
        c.style.setProperty('--ty', (ny * depth[i] * 0.6).toFixed(1) + 'px');
        c.style.setProperty('--rz', (nx * 1.6).toFixed(2) + 'deg');
      });
    });
    hero.addEventListener('pointerleave', function () {
      cards.forEach(function (c) { c.style.setProperty('--tx', '0px'); c.style.setProperty('--ty', '0px'); c.style.setProperty('--rz', '0deg'); });
    });
  }

  // Parallax on the daycare / after-school rows.
  var rows = [].slice.call(document.querySelectorAll('.opvang .row'));
  function parallax() {
    if (reduce) return;
    var vh = innerHeight;
    rows.forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      var d = ((r.top + r.height / 2) - vh / 2) / vh;
      var img = el.querySelector('.foto img'), tx = el.querySelector('.tekst');
      var m = img.parentElement.offsetHeight * 0.06; // photo height differs per breakpoint
      img.style.setProperty('--py', Math.max(-m, Math.min(m, -d * m * 1.8)).toFixed(1) + 'px');
      // stacked rows (390 canvas): keep the text drift small so it never runs into the photo
      var amp = getComputedStyle(el).flexDirection.indexOf('column') === 0 ? 12 : 46;
      tx.style.translate = '0 ' + (d * amp).toFixed(1) + 'px';
    });
  }
  document.addEventListener('mirakel:frame', parallax);
  parallax();

  // Locations: hover/click a row or pin, filter by area, auto-cycle while in view.
  var box = document.querySelector('.locaties .box');
  var map = box.querySelector('.loc-kaart');
  var rowsL = [].slice.call(box.querySelectorAll('.loc-row'));
  var pins = [].slice.call(map.querySelectorAll('.pin'));
  var naam = document.getElementById('popup-naam');
  // Phone: the map has no labels there, so the chosen pin gets its name next to it (shown by CSS on that canvas only).
  var label = document.createElement('div');
  label.className = 'pin-naam';
  map.appendChild(label);
  var cur = 0, hold = false, inView = false, resume;
  function select(i) {
    cur = i;
    var b = rowsL[i];
    rowsL.forEach(function (r, k) { r.setAttribute('aria-current', String(k === i)); });
    pins.forEach(function (p, k) { p.classList.toggle('is-on', k === i); });
    map.classList.toggle('first-on', i === 0);
    label.textContent = b.querySelector('b').textContent;
    var p = pins[i], links = p.offsetLeft > map.clientWidth / 2; // right half: name on the left of the pin
    label.style.top = p.offsetTop + p.offsetHeight / 2 + 'px';
    label.style.left = links ? 'auto' : p.offsetLeft + p.offsetWidth + 16 + 'px';
    label.style.right = links ? map.clientWidth - p.offsetLeft + 16 + 'px' : 'auto';
    var url = (window.mirakelLocaties || {})[b.querySelector('b').textContent.trim().toLowerCase()];
    if (url) map.querySelector('.popup .knop').href = url; // the page of the chosen location
    naam.textContent = b.querySelector('b').textContent + ', ' + b.querySelector('small').textContent;
    map.querySelectorAll('.popup [data-k]').forEach(function (s) { s.hidden = b.dataset[s.dataset.k] !== '1'; });
  }
  // Tablet and phone: the map is above the list, so a click on a location goes up to the map, below the fixed
  // header. Where the map does not fit on the screen, the chosen pin comes in the middle.
  var gekozen = false; // after a choice the map no longer moves on by itself
  function naarKaart() {
    var m = map.getBoundingClientRect(), l = box.querySelector('.locs').getBoundingClientRect();
    if (m.bottom > l.top + 1) return; // desktop: side by side
    var kop = document.querySelector('.header'), balk = document.getElementById('wpadminbar');
    var vrij = (kop ? kop.getBoundingClientRect().height : 0) + (balk && getComputedStyle(balk).position === 'fixed' ? balk.offsetHeight : 0) + 24;
    var p = pins[cur].getBoundingClientRect();
    var top = m.height <= innerHeight - vrij ? m.top - vrij : Math.max(m.top - vrij, p.top - (innerHeight + vrij) / 2);
    window.scrollTo({ top: window.scrollY + top, behavior: reduce ? 'auto' : 'smooth' });
  }
  rowsL.forEach(function (r, i) {
    r.addEventListener('click', function () { gekozen = true; select(i); naarKaart(); });
    r.addEventListener('mouseenter', function () { select(i); });
  });
  pins.forEach(function (p, i) { p.style.cursor = 'pointer'; p.addEventListener('click', function () { gekozen = true; select(i); }); });
  box.querySelectorAll('.filter').forEach(function (f) {
    f.addEventListener('click', function () {
      box.querySelectorAll('.filter').forEach(function (o) { o.setAttribute('aria-pressed', String(o === f)); });
      var first = -1;
      rowsL.forEach(function (r, i) {
        var on = f.dataset.r === 'all' || r.dataset.r === f.dataset.r;
        r.parentElement.hidden = !on;
        pins[i].classList.toggle('is-dim', !on);
        if (on && first < 0) first = i;
      });
      if (first >= 0) select(first);
    });
  });
  function next() {
    if (hold || gekozen || !inView || reduce) return;
    for (var k = 1; k <= rowsL.length; k++) {
      var j = (cur + k) % rowsL.length;
      if (!rowsL[j].parentElement.hidden) { select(j); return; }
    }
  }
  setInterval(next, 2600);
  box.addEventListener('pointerenter', function () { hold = true; clearTimeout(resume); });
  box.addEventListener('pointerleave', function () { resume = setTimeout(function () { hold = false; }, 2500); });
  box.addEventListener('focusin', function () { hold = true; });
  box.addEventListener('focusout', function () { hold = false; });
  if ('IntersectionObserver' in window) new IntersectionObserver(function (es) { inView = es[0].isIntersecting; }, { threshold: 0.3 }).observe(box);
  else inView = true;
  select(0);
  addEventListener('resize', function () { select(cur); });
})();
