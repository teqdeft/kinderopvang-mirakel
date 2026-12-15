// Mirakel – shared page behaviour.
// Motion follows the Studio Ubique dev build (dev.studioubique.com/mirakel).
(function () {
  var root = document.documentElement;
  var page = document.getElementById('page');
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  // Site/theme base URL, derived from this script's own URL (works for the HTML site and the WP theme).
  var BASE = ((document.currentScript && document.currentScript.src) || '').replace(/assets\/js\/mirakel\.js.*$/, '');

  // 1. Each breakpoint is a fixed canvas (1920/1440/1024/768/390, picked by CSS media queries);
  //    zoom it to the window width. The 1920 canvas never scales up: wider windows centre it.
  function zoom() { return parseFloat(page && page.style.zoom) || 1; }
  function fit() {
    if (!page) return;
    page.style.zoom = 1;
    var W = page.offsetWidth, cw = root.clientWidth;
    var z = W >= 1920 ? Math.min(1, cw / W) : cw / W;
    page.style.zoom = z;
    root.dataset.canvas = W;
    root.style.setProperty('--canvas-w', W + 'px');
    root.style.setProperty('--page-left', Math.max(0, (cw / z - W) / 2) + 'px');
  }
  fit();

  // 2. Header: fixed at all times. It sits under the ticker and moves up with the band as that scrolls away;
  //    after 40px it becomes the white floating (glass) bar. It never hides on scroll (Studio Ubique HTML).
  var ticker = document.querySelector('.ticker');
  function header() {
    var z = zoom(), y = window.scrollY / z;
    var band = ticker ? ticker.offsetHeight : 0;
    root.style.setProperty('--hdr-top', Math.max(0, band - y) + 'px');
    root.classList.toggle('is-scrolled', y > 40);
  }

  // 2b. Shaped photos (arch / wave PNGs): wrap them in a mask of their own shape so the
  //     photo can zoom on hover while the outline stays put (dev build: .arch / .wave).
  document.querySelectorAll('.sec img').forEach(function (img) {
    // The shape is the design's PNG (data-shape), so a photo uploaded in its place keeps the outline.
    var shape = img.getAttribute('data-shape') || img.getAttribute('src') || '';
    if (!/\.png$/i.test(shape) || img.closest('.header, .footer, .ticker, [data-no-zoom]')) return;
    var cs = getComputedStyle(img);
    // Small pictures keep their own outline, except a photo uploaded in place of the design's PNG: that one
    // has no outline of its own, so it is always cut to the shape.
    var naam = function (u) { return (u || '').split('/').pop().replace(/(-\d+x\d+|-scaled)?\.\w+$/, ''); };
    var vervangen = img.hasAttribute('data-shape') && naam(img.getAttribute('src')) !== naam(shape);
    if (!vervangen && (parseFloat(cs.width) < 300 || parseFloat(cs.height) < 300)) return;
    var w = document.createElement('span');
    var mask = 'url("' + (img.getAttribute('data-shape') || img.src) + '") 0 0/100% 100% no-repeat';
    w.className = 'hz-mask hz-root';
    w.style.cssText = (cs.position === 'absolute'
      ? 'position:absolute;left:' + cs.left + ';top:' + cs.top + ';'
      : 'position:relative;display:block;flex:none;') +
      'width:' + cs.width + ';height:' + cs.height + ';-webkit-mask:' + mask + ';mask:' + mask + ';';
    ['rv', 'd1', 'd2', 'd3', 'rise'].forEach(function (c) { if (img.classList.contains(c)) { img.classList.remove(c); w.classList.add(c); } });
    img.parentNode.insertBefore(w, img);
    w.appendChild(img);
    img.style.cssText += ';position:absolute;left:0;top:0;width:100%;height:100%;margin:0;object-fit:cover;';
    img.classList.add('hz');
  });

  // 2c. Shorter copy on the 768/390 canvases (Figma): the long part is wrapped in .txt-lang
  //     (hidden there by CSS) and an optional short replacement goes in .txt-kort.
  function shorten(el, part, alt) {
    [].slice.call(el.childNodes).some(function (t) {
      var i = t.nodeType === 3 ? t.nodeValue.indexOf(part) : -1;
      if (i < 0) return false;
      var mid = t.splitText(i); mid.splitText(part.length);
      var s = document.createElement('span'); s.className = 'txt-lang'; s.textContent = part;
      mid.parentNode.replaceChild(s, mid);
      if (alt) { var k = document.createElement('span'); k.className = 'txt-kort'; k.textContent = alt; s.parentNode.insertBefore(k, s.nextSibling); }
      return true;
    });
  }
  document.querySelectorAll('.ticker p').forEach(function (p) { shorten(p, 'Werken bij Mirakel? '); });
  // The 390 footer statement drops its first forced break (CSS); keep a word space there.
  document.querySelectorAll('.footer .afsluiter h2 br').forEach(function (br) { br.parentNode.insertBefore(document.createTextNode(' '), br); });
  document.querySelectorAll('.kom .intro').forEach(function (p) { shorten(p, 'het hoofdkantoor op '); });
  document.querySelectorAll('.kom .kaart-wit .knop .blok').forEach(function (b) {
    if (b.textContent.trim() !== 'Bel 020 661 30 35') return;
    var w = document.createElement('span'); // one inline box, so the flex label keeps its word space
    while (b.firstChild) w.appendChild(b.firstChild);
    b.appendChild(w);
    shorten(w, '020 661 30 35', 'ons');
  });

  // 2d. Burger + mobile menu (1024/768/390 canvases; CSS shows the burger there).
  //     Built from the header's own nav and buttons, modelled on the dev build's .mnav.
  var hdrEl = document.querySelector('.header');
  var hdrNav = hdrEl && hdrEl.querySelector('.nav');
  var hdrActs = hdrEl && hdrEl.querySelector('.actions');
  function ownText(a) { var f = a.firstChild; return (f && f.nodeType === 3 ? f.nodeValue : a.textContent).trim(); }
  if (page && hdrNav && hdrActs) {
    var burger = document.createElement('button');
    burger.type = 'button';
    burger.className = 'burger';
    burger.setAttribute('aria-label', 'Menu openen');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-controls', 'mnav');
    burger.innerHTML = '<img src="' + BASE + 'assets/svg/shared/menu-icon.svg" alt="">';
    hdrActs.appendChild(burger);

    var mnav = document.createElement('div');
    mnav.className = 'mnav';
    mnav.id = 'mnav';
    mnav.setAttribute('role', 'dialog');
    mnav.setAttribute('aria-modal', 'true');
    mnav.setAttribute('aria-label', 'Menu');
    var mTop = document.createElement('div');
    mTop.className = 'mnav__top';
    var hLogo = hdrEl.querySelector('.logo');
    if (hLogo) mTop.appendChild(hLogo.cloneNode(true));
    var mClose = document.createElement('button');
    mClose.type = 'button';
    mClose.className = 'burger mnav__close';
    mClose.setAttribute('aria-label', 'Menu sluiten');
    mClose.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';
    mTop.appendChild(mClose);
    mnav.appendChild(mTop);
    var mList = document.createElement('ul');
    mList.className = 'mnav__list';
    [].slice.call(hdrNav.children).forEach(function (item, i) {
      var link = item.matches('a') ? item : item.querySelector('.nav__link');
      if (!link) return;
      var li = document.createElement('li');
      li.style.setProperty('--i', i);
      var big = document.createElement('a');
      big.className = 'mnav__big';
      big.href = link.getAttribute('href');
      big.textContent = link.textContent.trim();
      if (link.hasAttribute('aria-current')) big.setAttribute('aria-current', link.getAttribute('aria-current'));
      li.appendChild(big);
      var dd = item.querySelector('.dropdown');
      if (dd) {
        var sub = document.createElement('div');
        sub.className = 'mnav__sub';
        dd.querySelectorAll('a').forEach(function (a) {
          var s = document.createElement('a');
          s.href = a.getAttribute('href');
          s.textContent = ownText(a);
          sub.appendChild(s);
        });
        li.appendChild(sub);
      }
      mList.appendChild(li);
    });
    mnav.appendChild(mList);
    var mActs = document.createElement('div');
    mActs.className = 'mnav__acties';
    [].slice.call(hdrActs.querySelectorAll('.knop')).reverse().forEach(function (k) { mActs.appendChild(k.cloneNode(true)); });
    mnav.appendChild(mActs);
    page.appendChild(mnav);

    var menuOpen = false, lastFocus = null;
    var setMenu = function (open) {
      if (open === menuOpen) return;
      menuOpen = open;
      mnav.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', String(open));
      root.classList.toggle('menu-open', open);
      if (open) { lastFocus = document.activeElement; mClose.focus({ preventScroll: true }); }
      else if (lastFocus === burger || mnav.contains(document.activeElement)) burger.focus({ preventScroll: true });
    };
    burger.addEventListener('click', function () { setMenu(true); });
    mClose.addEventListener('click', function () { setMenu(false); });
    mnav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function (e) {
      if (!menuOpen) return;
      if (e.key === 'Escape') { setMenu(false); return; }
      if (e.key !== 'Tab') return;
      var f = [].slice.call(mnav.querySelectorAll('a[href], button')), a = document.activeElement;
      if (e.shiftKey && (a === f[0] || !mnav.contains(a))) { e.preventDefault(); f[f.length - 1].focus(); }
      else if (!e.shiftKey && a === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
    });
    window.addEventListener('resize', function () { if (menuOpen && getComputedStyle(burger).display === 'none') setMenu(false); });
  }

  // 2e. Footer on the 390 canvas: 2x2 link columns + social pills (Figma), built from the
  //     footer's own chips/contact/socials and the header links so every page stays in sync.
  var fVlak = document.querySelector('.footer .vlak');
  if (fVlak && !fVlak.querySelector('.kolommen')) {
    var hrefOf = function (names) {
      var found = null;
      document.querySelectorAll('.footer a.chip, .header .nav a, .header .dropdown a, .header .actions a').forEach(function (a) {
        if (!found && names.indexOf(ownText(a)) > -1) found = a.getAttribute('href');
      });
      return found;
    };
    var cols = [
      ['Opvang', [['Kinderdagverblijf'], ['Buitenschoolse opvang', 'BSO'], ['Locaties'], ['Wat kost het']]],
      ['Praktisch', [['Praktische informatie', 'Praktisch'], ['Inschrijven'], ['Ouderapp'], ['Veelgestelde vragen'], ['Inspraak en klachten']]],
      ['Over Mirakel', [['Over Mirakel'], ['Onze werkwijze'], ['Werken bij'], ['Contact']]],
      ['Contact', [].slice.call(fVlak.querySelectorAll('.contact span, .contact a')).map(function (s) { return [s.textContent.trim(), null, s.getAttribute('href')]; })]
    ];
    var kol = document.createElement('div');
    kol.className = 'kolommen';
    cols.forEach(function (c) {
      var col = document.createElement('div');
      col.className = 'kolom';
      var kop = document.createElement('p');
      kop.className = 'kolom__kop';
      kop.textContent = c[0];
      col.appendChild(kop);
      c[1].forEach(function (it) {
        var href = it[1] === null ? it[2] : hrefOf(it);
        var el = document.createElement(href ? 'a' : 'span');
        if (href) el.href = href;
        el.textContent = it[0];
        col.appendChild(el);
      });
      kol.appendChild(col);
    });
    var soc = document.createElement('div');
    soc.className = 'socials';
    fVlak.querySelectorAll('.soc').forEach(function (a) {
      var m = ((a.querySelector('img') || {}).src || '').match(/instagram|facebook|linkedin/i);
      var s = document.createElement('a');
      s.href = a.getAttribute('href');
      if (a.target) { s.target = a.target; s.rel = a.rel; }
      s.textContent = m ? { instagram: 'Instagram', facebook: 'Facebook', linkedin: 'LinkedIn' }[m[0].toLowerCase()] : (a.getAttribute('aria-label') || 'Social');
      soc.appendChild(s);
    });
    var anchor = fVlak.querySelector('.menu-blok');
    fVlak.insertBefore(kol, anchor ? anchor.nextSibling : null);
    fVlak.insertBefore(soc, kol.nextSibling);
  }

  // 3. Title fill: big section headings fill with colour as they scroll in.
  //    "Unfilled" colours are the dev build's exact values; anything else gets a 14% tint.
  var OFF = { 'rgb(19, 35, 123)': '#dcdfeb', 'rgb(167, 174, 207)': '#e8e9f2', 'rgb(255, 255, 255)': '#36439a',
              'rgb(142, 154, 214)': '#2b388c', 'rgb(255, 235, 103)': '#3b4794' };
  var hero = document.querySelector('[data-hero]') || (document.querySelector('h1') && document.querySelector('h1').closest('.sec'));
  function hasClipText(el) {
    var all = [el].concat([].slice.call(el.querySelectorAll('*')));
    return all.some(function (n) { var c = getComputedStyle(n); return c.webkitBackgroundClip === 'text' || c.backgroundClip === 'text'; });
  }
  var fills = [];
  document.querySelectorAll('.sec h2, .sec h3').forEach(function (h) {
    if (h.closest('.ticker, .header, .kom') || (hero && hero.contains(h))) return;
    var cs = getComputedStyle(h), size = parseFloat(cs.fontSize);
    // Size threshold follows the active canvas: big section headings only, not card titles.
    var big = (+root.dataset.canvas || 1920) >= 1440;
    if (size < (big ? 40 : 28) || (h.tagName === 'H3' && size < (big ? 48 : 30)) || hasClipText(h)) return;
    var on = cs.color;
    h.querySelectorAll('span, em, i, b, strong').forEach(function (c) {
      var cc = getComputedStyle(c).color;
      if (cc !== on) {
        c.classList.add('tf-soft'); c.style.setProperty('--on', cc);
        if (OFF[cc]) c.style.setProperty('--off', OFF[cc]);
      }
    });
    var wrap = document.createElement('span');
    wrap.className = 'tf';
    wrap.style.setProperty('--on', on);
    if (OFF[on]) wrap.style.setProperty('--off', OFF[on]);
    while (h.firstChild) wrap.appendChild(h.firstChild);
    h.appendChild(wrap);
    fills.push(wrap);
  });
  function fill() {
    var vh = window.innerHeight;
    fills.forEach(function (t) {
      var r = t.parentNode.getBoundingClientRect();
      var p = reduce ? 1 : Math.min(1, Math.max(0, (vh * 0.9 - r.top) / (vh * 0.45)));
      t.style.setProperty('--p', (p * 100).toFixed(1) + '%');
    });
  }

  // 4. Hero entrance on inner pages (the homepage hero has its own choreography).
  if (!reduce && hero && !hero.hasAttribute('data-hero-custom')) {
    var h1 = hero.querySelector('h1');
    var col = h1 && h1.parentElement;
    if (col && col !== hero) {
      [].slice.call(col.children).forEach(function (c, i) {
        if (c.matches('.header, .gloed')) return;
        c.classList.add('rise');
        c.style.animationDelay = (i * 0.07).toFixed(2) + 's';
      });
    } else if (h1) h1.classList.add('rise');
    hero.querySelectorAll('img').forEach(function (img) {
      if (img.closest('.header, .gloed') || /\.svg$/i.test(img.getAttribute('src') || '')) return;
      var t = img.closest('.hz-mask') || img;
      if (t.closest('.rise') && t.closest('.rise') !== t) return;
      t.classList.add('rise');
      t.style.animationDelay = '.25s';
    });
  }

  // 5. Reveal: offscreen blocks rise in when reached (content stays visible at rest).
  function container(sec) {
    var el = sec;
    while (el.children.length === 1 && el.firstElementChild.children.length) el = el.firstElementChild;
    return el;
  }
  function isRow(el) {
    var cs = getComputedStyle(el);
    return (cs.display === 'flex' && cs.flexDirection.indexOf('row') === 0) || cs.display === 'grid';
  }
  var reveal = [];
  function tag(el, i) { el.classList.add('rv'); if (i % 4) el.classList.add('d' + (i % 4)); reveal.push(el); }
  document.querySelectorAll('.sec').forEach(function (sec) {
    if (sec.matches('.ticker, .footer') || sec === hero) return;
    if (sec.matches('.kom')) { var v = sec.querySelector('.vlak'); if (v) tag(v, 0); return; }
    var c = container(sec), crow = isRow(c);
    [].slice.call(c.children).forEach(function (b, i) {
      if (b.matches('.gloed, script, style') || b.offsetHeight < 8) return;
      var kids = [].slice.call(b.children);
      if (isRow(b) && kids.length >= 3) kids.forEach(function (k, j) { tag(k, j); });
      else tag(b, crow ? i : 0);
    });
  });
  if (!reduce && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { rootMargin: '0px 0px -8% 0px' });
    reveal.forEach(function (el) { if (el.getBoundingClientRect().top > window.innerHeight) io.observe(el); });
  }

  // 6. Photos zoom gently when their card/column is hovered.
  document.querySelectorAll('.sec img').forEach(function (img) {
    var src = img.getAttribute('src') || '';
    if (!/\.jpe?g$/i.test(src) || img.closest('.header, .footer, .ticker, .card, [data-no-zoom]')) return;
    var box = img.parentElement, ov = getComputedStyle(box).overflow;
    if (ov !== 'hidden' && ov !== 'clip') return;
    img.classList.add('hz');
    (img.closest('a, article, li, .col, .post, [class*="kaart"], [class*="card"]') || box).classList.add('hz-root');
    // A photo that shares its card with text (photo above a name, say): the text sits above the photo, on the
    // card's own background, so the zoomed photo slides under it instead of over it. The markup stays as it is.
    var bg = getComputedStyle(box).backgroundColor;
    if (getComputedStyle(img).position === 'static' && bg && !/rgba\(.*,\s*0\)$|transparent/.test(bg)) {
      [].forEach.call(box.children, function (el) {
        if (el === img || getComputedStyle(el).position !== 'static') return;
        el.classList.add('hz-above');
      });
    }
  });

  // 7. Text links ending in an arrow: arrow nudges and the link turns blue
  //    (yellow on dark backgrounds), like the dev build's .daylink / .ig-link.
  document.querySelectorAll('.sec a').forEach(function (a) {
    if (a.matches('.knop, .pill, .chip, .soc') || a.closest('.header, .dropdown')) return;
    var last = a.lastChild;
    if (!last || last.nodeType !== 3) return;
    var m = last.nodeValue.match(/^([\s\S]*?)\s*([→↗])\s*$/);
    if (!m) return;
    last.nodeValue = m[1] + ' ';
    var s = document.createElement('span');
    s.className = 'pijl' + (m[2] === '↗' ? ' pijl-ext' : '');
    s.textContent = m[2];
    a.appendChild(s);
    var rgb = (getComputedStyle(a).color.match(/\d+/g) || [0, 0, 0]).map(Number);
    a.classList.add('pijl-link', (rgb[0] + rgb[1] + rgb[2]) / 3 > 170 ? 'on-dark' : 'on-light');
  });

  // Scroll / resize loop.
  var ticking = false;
  function frame() { ticking = false; header(); fill(); document.dispatchEvent(new CustomEvent('mirakel:frame')); }
  function req() { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }
  window.addEventListener('scroll', req, { passive: true });
  window.addEventListener('resize', function () { fit(); req(); });
  frame();
})();
