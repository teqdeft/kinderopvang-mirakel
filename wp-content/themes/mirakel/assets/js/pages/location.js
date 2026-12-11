/* location-bovenkerkerweg.html – page script */
// Tour request form: client-side validation with inline errors, success message in place. In WordPress the form is
  // a Contact Form 7 form: a valid form is sent, and the success message shows once it has been sent.
  (function(){
    var form=document.getElementById('tour-form');
    var klaar=document.getElementById('tour-gelukt');
    if(!form) return;
    var cf7=!!form.closest('.wpcf7');
    var MELDING={naam:'Vul je naam in.',email:'Vul een geldig e-mailadres in.',telefoon:'Vul een geldig telefoonnummer in.',opvang:'Vul de soort opvang en de leeftijd van je kind in.'};
    var velden=[].slice.call(form.querySelectorAll('input[required],input[aria-required="true"]'));
    function geldig(inp){
      var w=inp.value.trim();
      if(!w) return false;
      if(inp.type==='email') return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(w);
      if(inp.type==='tel') return /^[0-9+()\s\-]{10,}$/.test(w);
      return true;
    }
    function toon(inp,tekst){
      var fout=inp.closest('.veld').querySelector('.fout');
      inp.setAttribute('aria-invalid',tekst?'true':'false');
      if(fout){ fout.textContent=tekst||''; inp.setAttribute('aria-describedby',fout.id); }
    }
    function check(inp){
      var ok=geldig(inp);
      toon(inp,ok?'':(inp.getAttribute('data-fout')||MELDING[inp.name]||'Vul dit veld in.'));
      return ok;
    }
    function bedankt(){ form.hidden=true; klaar.hidden=false; klaar.focus(); }
    velden.forEach(function(inp){
      inp.addEventListener('blur',function(){ if(inp.value) check(inp); });
      inp.addEventListener('input',function(){ if(inp.getAttribute('aria-invalid')==='true') check(inp); });
    });
    // Capture phase: runs before Contact Form 7 sends, and stops it while a field is not right.
    form.addEventListener('submit',function(e){
      var eerste=null;
      velden.forEach(function(inp){ if(!check(inp) && !eerste) eerste=inp; });
      if(eerste){ e.preventDefault(); e.stopImmediatePropagation(); eerste.focus(); return; }
      if(!cf7){ e.preventDefault(); bedankt(); }
    },true);
    form.addEventListener('wpcf7mailsent',bedankt);
    form.addEventListener('wpcf7invalid',function(e){
      var eerste=null;
      (e.detail.apiResponse.invalid_fields||[]).forEach(function(f){
        var inp=form.querySelector('[name="'+f.field+'"]');
        if(inp){ toon(inp,f.message); if(!eerste) eerste=inp; }
      });
      if(eerste) eerste.focus();
    });
  })();
