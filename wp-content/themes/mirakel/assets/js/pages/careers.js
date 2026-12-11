/* careers.html – page script */
/* Open application: CV drop zone + client-side check. In WordPress the form is a Contact Form 7 form (it sends);
     in this static design a valid form only shows the thank-you text. */
  (function(){
    var form=document.getElementById('sollicitatie');
    if(!form) return;
    var cf7=!!form.closest('.wpcf7');
    var zone=document.getElementById('cv-zone');
    var input=document.getElementById('s-cv');
    var tekst=document.getElementById('cv-tekst');
    var status=document.getElementById('s-status');
    var leeg=tekst.textContent;
    function toon(){
      var f=input.files&&input.files[0];
      tekst.textContent=f?f.name:leeg;
      zone.classList.toggle('vol',!!f);
    }
    input.addEventListener('change',toon);
    ['dragenter','dragover'].forEach(function(t){zone.addEventListener(t,function(e){e.preventDefault();zone.classList.add('drag');});});
    ['dragleave','drop'].forEach(function(t){zone.addEventListener(t,function(){zone.classList.remove('drag');});});
    zone.addEventListener('drop',function(e){
      e.preventDefault();
      if(e.dataTransfer&&e.dataTransfer.files.length){input.files=e.dataTransfer.files;toon();}
    });
    function leegOfFout(i){
      var w=i.value.trim();
      return !w||(i.type==='email'&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(w));
    }
    function bedankt(){status.textContent='Bedankt, we hebben je sollicitatie ontvangen.';form.reset();toon();}
    // Capture phase: runs before Contact Form 7 sends, and stops it while a field is not filled in.
    form.addEventListener('submit',function(e){
      var fout=Array.prototype.find.call(form.querySelectorAll('input[required],[aria-required="true"]'),leegOfFout);
      if(fout){e.preventDefault();e.stopImmediatePropagation();fout.focus();status.textContent='Vul je naam en een geldig e-mailadres in.';return;}
      status.textContent='';
      if(!cf7){e.preventDefault();bedankt();}
    },true);
    form.addEventListener('wpcf7mailsent',bedankt);
    form.addEventListener('wpcf7invalid',function(e){
      var f=(e.detail.apiResponse.invalid_fields||[])[0];
      if(!f) return;
      status.textContent=f.message;
      var veld=form.querySelector('[name="'+f.field+'"]');
      if(veld) veld.focus();
    });
  })();
