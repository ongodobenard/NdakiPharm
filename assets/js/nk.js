(function(){
  var d=document.getElementById('nkDrawer');
  function menu(on){ if(d){d.classList.toggle('on',on);document.body.style.overflow=on?'hidden':'';} }
  document.addEventListener('click',function(e){
    if(e.target.closest('[data-nk-open]'))menu(true);
    if(e.target.closest('[data-nk-close]'))menu(false);
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape')menu(false); });
  var s=document.querySelectorAll('.nk-slide'),dots=document.querySelectorAll('.nk-dots button'),i=0,t;
  if(!s.length)return;
  function go(n){ i=(n+s.length)%s.length; s.forEach(function(x,k){x.classList.toggle('on',k===i);}); dots.forEach(function(x,k){x.classList.toggle('on',k===i);}); }
  function play(){ clearInterval(t); if(!matchMedia('(prefers-reduced-motion: reduce)').matches)t=setInterval(function(){go(i+1);},5500); }
  dots.forEach(function(x,k){x.addEventListener('click',function(){go(k);play();});});
  go(0);play();
})();