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
/* nk-cart-toast: add to cart without reloading, then show a popup */
(function(){
  if(!window.NK)return;
  var box,timer;
  function toast(name){
    if(!box){
      box=document.createElement('div');box.className='nk-toast';box.setAttribute('role','status');
      box.innerHTML='<strong><i class="fa-solid fa-circle-check"></i> Added to cart</strong><p></p><a class="v">View cart</a><a class="c">Checkout</a><button type="button" aria-label="Close">&times;</button><span></span>';
      document.body.appendChild(box);
      box.querySelector('.v').href=NK.cart;box.querySelector('.c').href=NK.checkout;
      box.querySelector('button').onclick=function(){box.classList.remove('on');};
    }
    box.querySelector('p').textContent=name;
    box.classList.remove('on');void box.offsetWidth;box.classList.add('on');
    clearTimeout(timer);timer=setTimeout(function(){box.classList.remove('on');},5000);
  }
  window.addEventListener('click',function(e){
    var b=e.target.closest('.sh-atc,.hp-atc,#sp-main-atc,.travotech-rel-atc,.nk-card .ajax_add_to_cart');
    if(!b)return;
    var id=b.getAttribute('data-pid')||b.getAttribute('data-product_id');
    if(!id)return;
    e.preventDefault();e.stopPropagation();
    if(b.getAttribute('data-busy'))return;
    var q=document.getElementById('sp-qty-input'),card=b.closest('.nk-card'),
        name=b.getAttribute('data-name')||(card?card.querySelector('h3').textContent:'Product'),
        body=new URLSearchParams({product_id:id,quantity:b.id==='sp-main-atc'&&q?q.value:1});
    b.setAttribute('data-busy','1');b.style.opacity='.6';
    fetch(NK.add,{method:'POST',credentials:'same-origin',body:body}).then(function(r){return r.json();}).then(function(d){
      if(d.error){window.location.href=d.product_url;return;}
      for(var key in d.fragments){
        document.querySelectorAll(key).forEach(function(el){el.outerHTML=d.fragments[key];});
      }
      toast(name);
    }).catch(function(){window.location.href=NK.cart;}).then(function(){b.removeAttribute('data-busy');b.style.opacity='';});
  },true);
})();