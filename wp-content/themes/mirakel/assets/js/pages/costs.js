/* costs.html – page script */
(function(){
  var $ = function(id){ return document.getElementById(id); };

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
