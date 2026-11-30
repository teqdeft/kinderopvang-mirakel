/* daycare.html – page script */
// FAQ accordion: toggle each answer and its +/– sign
  document.querySelectorAll('.vraag button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      document.getElementById(btn.getAttribute('aria-controls')).hidden = open;
      btn.querySelector('.teken').textContent = open ? '+' : '–';
    });
  });
