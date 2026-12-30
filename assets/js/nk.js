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
/* nk-shop-live: filter quietly while typing or sliding */
(function(){
  var form=document.querySelector('.nk-filter'),list=document.getElementById('products');
  if(!form||!list)return;
  var q=form.querySelector('[name="s"]'),range=form.querySelector('[name="max_price"]'),
      cat=form.querySelector('[name="product_cat"]'),label=form.querySelector('.nk-range b'),timer,seq=0;
  function url(){
    var u=new URL(form.action,location.origin);
    if(q.value.trim()){u.searchParams.set('s',q.value.trim());u.searchParams.set('post_type','product');}
    if(cat.value)u.searchParams.set('product_cat',cat.value);
    var low=form.querySelector('[name="min_price"]');if(low&&+low.value>0)u.searchParams.set('min_price',low.value);if(+range.value<+range.max)u.searchParams.set('max_price',range.value);
    return u;
  }
  function load(){
    var u=url(),my=++seq;
    list.style.opacity='.5';
    fetch(u,{credentials:'same-origin'}).then(function(r){return r.text();}).then(function(html){
      if(my!==seq)return;
      var found=new DOMParser().parseFromString(html,'text/html').getElementById('products');
      if(!found){location.href=u;return;}
      list.innerHTML=found.innerHTML;list.style.opacity='';
      history.replaceState(null,'',u);
    }).catch(function(){if(my===seq)list.style.opacity='';});
  }
  function later(){clearTimeout(timer);timer=setTimeout(load,400);}
  q.addEventListener('input',later);
  
  cat.addEventListener('change',function(){
    var u=new URL(cat.options[cat.selectedIndex].getAttribute('data-url'),location.origin);
    var low=form.querySelector('[name="min_price"]');if(low&&+low.value>0)u.searchParams.set('min_price',low.value);if(+range.value<+range.max)u.searchParams.set('max_price',range.value);
    location.href=u;
  });
  form.addEventListener('submit',function(e){e.preventDefault();clearTimeout(timer);load();});
})();
/* nk-cats-slide: move one category at a time */
(function(){
  var row=document.querySelector('.nk-cats');
  if(!row||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  var paused=false,resume;
  function hold(){paused=true;clearTimeout(resume);}
  function go(){resume=setTimeout(function(){paused=false;},2500);}
  row.addEventListener('mouseenter',hold);row.addEventListener('mouseleave',go);
  row.addEventListener('focusin',hold);row.addEventListener('focusout',go);
  row.addEventListener('touchstart',hold,{passive:true});row.addEventListener('touchend',go);
  setInterval(function(){
    var a=row.querySelectorAll('a');
    if(paused||a.length<2||row.scrollWidth<=row.clientWidth+2)return;
    var step=a[1].offsetLeft-a[0].offsetLeft;
    if(row.scrollLeft+row.clientWidth>=row.scrollWidth-4)row.scrollTo({left:0,behavior:'smooth'});
    else row.scrollBy({left:step,behavior:'smooth'});
  },3000);
})();
/* nk-price-bar: green fill and value at the tip */
(function(){
  var r=document.querySelector('.nk-track input'),o=document.querySelector('.nk-track output');
  if(!r||!o)return;
  function paint(){
    var p=(r.value-r.min)/((r.max-r.min)||1),w=o.offsetWidth;
    r.style.setProperty('--p',(p*100)+'%');
    o.textContent='KSh '+(+r.value).toLocaleString('en-KE');
    o.style.left='calc('+(p*100)+'% - '+(p*w)+'px)';
  }
  r.addEventListener('input',paint);window.addEventListener('resize',paint);paint();
})();
/* nk-cart-header: keep the header cart in step with the cart page */
(function(){
  var page=document.querySelector('.cart-page-wrap');
  if(!page)return;
  var waiting=false;
  function sync(){
    waiting=false;
    var qty={};
    page.querySelectorAll('input[name$="[qty]"]').forEach(function(i){
      if(!(i.name in qty)||i.offsetParent!==null)qty[i.name]=parseInt(i.value,10)||0;
    });
    var count=Object.keys(qty).reduce(function(a,k){return a+qty[k];},0);
    var cell=page.querySelector('.cart-totals-table tbody tr:first-child td');
    var total=cell&&count?cell.textContent.trim():'';
    document.querySelectorAll('.nk-count').forEach(function(e){if(e.textContent!==String(count))e.textContent=count;});
    document.querySelectorAll('.nk-total').forEach(function(e){if(e.textContent!==total)e.textContent=total;});
  }
  function later(){if(!waiting){waiting=true;setTimeout(sync,60);}}
  ['input','change','click'].forEach(function(ev){page.addEventListener(ev,later,true);});
  new MutationObserver(later).observe(page,{childList:true,subtree:true,characterData:true});
  sync();
})();
/* nk-dual-price: two handles that cannot cross */
(function(){
  var box=document.querySelector('.nk-dual');
  if(!box)return;
  var lo=box.querySelector('[name="min_price"]'),hi=box.querySelector('[name="max_price"]'),
      label=document.querySelector('.nk-range b'),form=box.closest('form'),timer;
  function fmt(v){return 'KSh '+(+v).toLocaleString('en-KE');}
  function paint(e){
    if(+lo.value>+hi.value){if(e&&e.target===lo)lo.value=hi.value;else hi.value=lo.value;}
    box.style.setProperty('--a',(lo.value/lo.max*100)+'%');
    box.style.setProperty('--b',(hi.value/hi.max*100)+'%');
    label.textContent=fmt(lo.value)+' to '+fmt(hi.value);
    lo.style.zIndex=(+lo.value>lo.max/2)?3:2;
  }
  function changed(e){
    paint(e);clearTimeout(timer);
    timer=setTimeout(function(){form.dispatchEvent(new Event('submit',{cancelable:true}));},400);
  }
  lo.addEventListener('input',changed);hi.addEventListener('input',changed);paint();
})();

/* nk-mini-cart: refresh the list when pointed at */
(function(){
  var mini=document.querySelector('.nk-mini');
  if(mini&&window.jQuery)mini.addEventListener('mouseenter',function(){jQuery(document.body).trigger('wc_fragment_refresh');});
})();
/* nk-mini-room: measure the space left below the header */
(function(){
  var mini=document.querySelector('.nk-mini'),box=document.querySelector('.nk-minibox');
  if(!mini||!box)return;
  function size(){box.style.setProperty('--nk-room',Math.max(180,window.innerHeight-mini.getBoundingClientRect().bottom-40)+'px');}
  mini.addEventListener('mouseenter',size);mini.addEventListener('focusin',size);
  window.addEventListener('resize',size);size();
})();
/* nk-mini-five: show five items, scroll the rest */
(function(){
  var mini=document.querySelector('.nk-mini');
  if(!mini)return;
  function fit(){
    var list=mini.querySelector('ul.cart_list');
    if(!list)return;
    var li=list.querySelectorAll('li'),h=0;
    for(var i=0;i<li.length&&i<5;i++)h+=li[i].offsetHeight;
    var room=window.innerHeight-mini.getBoundingClientRect().bottom-150;
    list.style.setProperty('max-height',Math.max(120,Math.min(h||300,room))+'px','important');
  }
  mini.addEventListener('mouseenter',fit);mini.addEventListener('focusin',fit);
  new MutationObserver(fit).observe(mini,{childList:true,subtree:true});
})();
/* nk-newyear: removes itself from 1 February 2027 */
(function(){
  if(new Date()>=new Date(2027,1,1))return;
  var head=document.querySelector('.nk-hd'),colors=['#ff3b5c','#ffc233','#2ecc71','#2f86ff','#ff5fb3','#9b5cff'];
  function add(tag,cls,parent){var e=document.createElement(tag);e.className=cls;parent.appendChild(e);return e;}
  function balloon(parent,c,i){var b=add('i','nk-balloon',parent);b.style.setProperty('--c',c);b.style.animationDelay=(-i*0.6)+'s';return b;}
  if(head){
    var g=add('div','nk-garland',head);g.setAttribute('aria-hidden','true');
    var n=Math.max(10,Math.floor(window.innerWidth/48));
    for(var i=0;i<n;i++){var l=add('i','nk-bulb',g);l.style.setProperty('--c',colors[i%colors.length]);l.style.animationDelay=(i%6)*0.25+'s';}
    [0,1,2,3].forEach(function(k){balloon(g,colors[k],k).className+=' p'+k;});
    add('span','nk-year',g).textContent='Happy New Year 2027';
  }
  var main=document.querySelector('main');
  if(!main)return;
  var wish=document.createElement('section');wish.className='nk-wish';
  wish.innerHTML='<div><span class="nk-wish-b"></span><p class="y">2027</p><h2>Happy New Year!</h2><p><b>Ndaki Pharmacy is launching our new online pharmacy.</b></p><p>Wishing you and your family a healthy, joyful year. Thank you for letting us care for you.</p></div>';
  var row=wish.querySelector('.nk-wish-b');
  colors.forEach(function(c,i){balloon(row,c,i);});
  var blocks=main.querySelectorAll(':scope > section, :scope > div, :scope > nav, :scope > form');
  main.insertBefore(wish,blocks[2]||null);
})();
/* nk-big-balloons: real balloons between the top bar and the header */
(function(){
  var head=document.querySelector('.nk-hd');
  if(!head||new Date()>=new Date(2027,1,1))return;
  var strip=document.createElement('div');strip.className='nk-sky';strip.setAttribute('role','img');strip.setAttribute('aria-label','Happy New Year 2027');
  var list=[['#2f86ff'],['#ff5fb3'],['#e53950',['HAPPY','NEW YEAR']],['#ffc233'],['#9b5cff'],['#24913a',['2027']],['#ff7a1d'],['#e53950'],['#2f86ff']];
  var small=window.innerWidth<700;
  if(small)list=[list[0],list[2],list[3],list[5],list[1]];
  strip.innerHTML=list.map(function(b,i){
    var words=b[1]||[],big=words.length===1,
        text=words.map(function(w,k){return '<text x="50" y="'+(big?68:(52+k*19))+'" text-anchor="middle" font-size="'+(big?30:(w.length>5?15:19))+'" font-weight="900" fill="#fff">'+w+'</text>';}).join('');
    return '<span class="nk-real'+(words.length?' named':'')+'" style="--s:'+[8,18,6,22,12,5,20,9,16][i]+'px;animation-delay:'+(-i*0.5)+'s">'+
      '<svg viewBox="0 0 100 140" aria-hidden="true"><defs><radialGradient id="nkb'+i+'" cx="34%" cy="28%" r="75%"><stop offset="0" stop-color="#fff"/><stop offset=".22" stop-color="'+b[0]+'" stop-opacity=".85"/><stop offset=".65" stop-color="'+b[0]+'"/><stop offset="1" stop-color="'+b[0]+'" style="filter:brightness(.6)"/></radialGradient></defs>'+
      '<path d="M50 3C22 3 5 25 5 52c0 30 27 53 45 59 18-6 45-29 45-59C95 25 78 3 50 3Z" fill="url(#nkb'+i+')"/>'+
      '<path d="M50 109l-7 10h14z" fill="'+b[0]+'"/><path d="M50 119q-8 8 0 14t-2 7" fill="none" stroke="#8a9ac0" stroke-width="1.2"/>'+
      '<ellipse cx="28" cy="30" rx="7" ry="13" transform="rotate(32 28 30)" fill="#fff" opacity=".6"/>'+text+'</svg></span>';
  }).join('');
  head.parentNode.insertBefore(strip,head);
})();