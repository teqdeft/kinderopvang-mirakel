/* careers.html – page script */
/* Open application: CV drop zone + client-side check (no backend yet) */
  (function(){
    var form=document.getElementById('sollicitatie');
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
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var fout=Array.prototype.find.call(form.querySelectorAll('input[required]'),function(i){return !i.checkValidity();});
      if(fout){fout.focus();status.textContent='Please fill in your name and a valid email address.';return;}
      status.textContent='Thank you, we have received your application.';
      form.reset();toon();
    });
  })();
