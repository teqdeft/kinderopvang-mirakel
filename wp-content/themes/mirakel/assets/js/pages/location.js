/* location-bovenkerkerweg.html – page script */
// Tour request form: client-side validation with inline errors, success message in place. No network call.
  (function(){
    var form=document.getElementById('tour-form');
    var klaar=document.getElementById('tour-gelukt');
    if(!form) return;
    var velden=[].slice.call(form.querySelectorAll('input[required]'));
    function check(inp){
      var fout=document.getElementById(inp.getAttribute('aria-describedby'));
      var ok=inp.value.trim()!=='' && inp.checkValidity();
      inp.setAttribute('aria-invalid',ok?'false':'true');
      if(fout) fout.textContent=ok?'':inp.getAttribute('data-fout');
      return ok;
    }
    velden.forEach(function(inp){
      inp.addEventListener('blur',function(){ if(inp.value) check(inp); });
      inp.addEventListener('input',function(){ if(inp.getAttribute('aria-invalid')==='true') check(inp); });
    });
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var eerste=null;
      velden.forEach(function(inp){ if(!check(inp) && !eerste) eerste=inp; });
      if(eerste){ eerste.focus(); return; }
      form.hidden=true;
      klaar.hidden=false;
      klaar.focus();
    });
  })();
