window.nkSeason=/[?&]nk_party=on/.test(location.search)||(Date.now()>=Date.UTC(2026,11,30,21)&&Date.now()<Date.UTC(2027,1,1,21));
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
  if(!window.nkSeason)return;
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
  wish.innerHTML='<div><div class="nk-hang" role="img" aria-label="2027"><span>2</span><span>0</span><span>2</span><span>7</span></div><span class="nk-wish-b"></span><h2>Happy New Year!</h2><p><b>Ndaki Pharmacy is launching our new online pharmacy.</b></p><p>Order genuine medicines, upload your prescription and ask us for delivery. Wishing you and your family a healthy, joyful year. Thank you for letting us care for you.</p></div>';
  var row=wish.querySelector('.nk-wish-b');
  colors.forEach(function(c,i){balloon(row,c,i);});
  var blocks=main.querySelectorAll(':scope > section, :scope > div, :scope > nav, :scope > form');
  main.insertBefore(wish,blocks[1]||null);
})();

/* nk-party: hanging balloons, fountain and sparkles */
(function(){
  var head=document.querySelector('.nk-hd');
  if(!head||!window.nkSeason)return;
  var C=['#2f86ff','#ff5fb3','#e53950','#ffb400','#9b5cff','#24913a','#ff7a1d'],S=C.concat(['#ffc400','#ffd84d','#ff2e93','#00c4ff']),uid=0,
      still=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* a balloon hanging from its knot: string on top, round end down */
  function balloon(color,words,drop,i){
    var id='nkh'+(uid++),one=words.length===1;
    var text=words.map(function(w,k){return '<text x="50" y="'+(one?100:84+k*20)+'" text-anchor="middle" font-size="'+(one?(w.length>4?22:30):(w.length>5?15:19))+'" font-weight="900" fill="#fff">'+w+'</text>';}).join('');
    return '<span class="nk-real'+(words.length?' named':'')+'" style="--s:'+drop+'px;animation-delay:'+(-i*0.5)+'s"><svg viewBox="0 19 100 120" aria-hidden="true">'+
      '<defs><radialGradient id="'+id+'" cx="34%" cy="55%" r="70%"><stop offset="0" stop-color="#fff"/><stop offset=".25" stop-color="'+color+'" stop-opacity=".85"/><stop offset=".7" stop-color="'+color+'"/><stop offset="1" stop-color="#2a1038"/></radialGradient></defs>'+
      '<path d="M50 29C62 29 95 52 95 88C95 116 75 138 50 138C25 138 5 116 5 88C5 52 38 29 50 29Z" fill="url(#'+id+')"/>'+
      '<path d="M50 31L42 19Q50 23 58 19Z" fill="'+color+'"/><ellipse cx="27" cy="82" rx="6" ry="14" transform="rotate(-24 27 82)" fill="#fff" opacity=".55"/>'+text+'</svg></span>';
  }
  function row(cls,list){
    var d=document.createElement('div');d.className=cls;
    d.innerHTML=list.map(function(b,i){return balloon(b[0],b[1]||[],b[2],i);}).join('');
    return d;
  }

  var list=[[C[1],['NDAKI'],4],[C[0],['CARE'],16],[C[2],['HAPPY'],4],[C[3],['NEW'],18],[C[4],['YEAR'],6],[C[5],['2027'],14],[C[6],['JOY'],4],[C[2],['LOVE'],18],[C[0],['HEALTH'],6]];
  if(window.innerWidth<700)list=[list[0],list[2],list[3],list[4],list[5]];
  var sky=row('nk-sky',list);sky.setAttribute('role','img');sky.setAttribute('aria-label','Happy New Year 2027');
  var stick=document.createElement('div');stick.className='nk-stick';
  head.parentNode.insertBefore(stick,head);stick.appendChild(sky);stick.appendChild(head);

  var wish=document.querySelector('.nk-wish-b');
  if(wish)wish.innerHTML=row('',[[C[2],['HAPPY'],104],[C[3],['NEW'],132],[C[0],['YEAR'],112]]).innerHTML;

  function fountain(host,amount){
    if(still||!host)return;
    var cv=document.createElement('canvas'),x=cv.getContext('2d'),W=0,H=0,parts=[],last=0,seen=true;
    cv.className='nk-spray';cv.setAttribute('aria-hidden','true');host.appendChild(cv);
    function rnd(a,b){return a+Math.random()*(b-a);}
    function born(p,first){
      var g=260,n=[0.14,0.5,0.86][Math.random()*3|0];
      p.x=W*n+rnd(-20,20);p.y=H+6;p.vy=-Math.sqrt(2*g*H*rnd(0.4,1));p.vx=rnd(-70,70);
      p.wait=rnd(0,first?2:0.8);p.s=rnd(3,7);p.c=S[Math.random()*S.length|0];p.k=Math.random()*3|0;p.r=rnd(0,6);
    }
    function size(){
      var w=host.clientWidth,h=host.clientHeight;if(!w||!h||(w===W&&h===H))return;
      W=w;H=h;var d=Math.min(window.devicePixelRatio||1,2);cv.width=W*d;cv.height=H*d;x.setTransform(d,0,0,d,0,0);
      parts=[];for(var i=0;i<amount;i++){var p={};born(p,true);parts.push(p);}
    }
    function star(r){x.beginPath();x.moveTo(0,-r);x.quadraticCurveTo(0,0,r,0);x.quadraticCurveTo(0,0,0,r);x.quadraticCurveTo(0,0,-r,0);x.quadraticCurveTo(0,0,0,-r);x.fill();}
    function draw(ms){
      var dt=Math.min((ms-last)/1000,0.05);last=ms;
      if(seen){size();x.clearRect(0,0,W,H);
        parts.forEach(function(p){
          if(p.wait>0){p.wait-=dt;return;}
          p.vy+=260*dt;p.x+=p.vx*dt;p.y+=p.vy*dt;p.r+=3*dt;
          if(p.vy>0&&p.y>H+10)born(p);
          x.save();x.translate(p.x,p.y);x.rotate(p.r);x.fillStyle=p.c;x.shadowColor=p.c;x.shadowBlur=16;x.globalAlpha=0.65+0.35*Math.sin(p.r*3);
          if(p.k===0)star(p.s*1.8);else if(p.k===1){x.beginPath();x.arc(0,0,p.s*0.6,0,6.3);x.fill();}else x.fillRect(-1,-p.s,2.2,p.s*2);
          x.restore();
        });
      }
      requestAnimationFrame(draw);
    }
    if(window.IntersectionObserver)new IntersectionObserver(function(e){seen=e[0].isIntersecting;}).observe(host);
    requestAnimationFrame(draw);
  }
  var small=window.innerWidth<700;
  fountain(sky,small?40:110);
  fountain(head,small?30:90);
  fountain(document.querySelector('.nk-wish>div'),small?70:90);
})();
/* nk-fonts: elegant lettering for the hanging year */
(function(){
  if(!window.nkSeason)return;
  var l=document.createElement('link');l.rel='stylesheet';l.href='https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,800&display=swap';document.head.appendChild(l);
})();
/* nk-popup-2027: New Year greeting, once per device, same dates as the card */
(function(){
  if(!window.nkSeason||document.querySelector('.cart-page-wrap,.chkp-wrap'))return;
  var preview=/[?&]nk_party=on/.test(location.search),KEY='nk_newyear_popup_2027';
  try{if(!preview&&localStorage.getItem(KEY))return;}catch(e){}
  var logo=document.querySelector('.nk-brand img');
  if(!logo)return;
  var base=logo.src.replace(/[^\/]*$/,''),
      pics=['homehero_bg.webp','jamieson_hero.webp','shophero_bg.webp','pharmacare_healthcare_banner.webp','prescription_hero.webp'],
      pic=base+pics[Math.random()*pics.length|0],
      chat=document.querySelector('.nk-chat'),shop=document.querySelectorAll('.nk-bar a')[1],
      pop=document.createElement('div');
  var font=document.createElement('link');font.rel='stylesheet';font.href='https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap';document.head.appendChild(font);
  pop.className='nk-np';pop.setAttribute('role','dialog');pop.setAttribute('aria-modal','true');pop.setAttribute('aria-label','Happy New Year');
  pop.innerHTML='<div class="nk-np-card"><canvas aria-hidden="true"></canvas><div class="nk-np-copy">'+
    '<div class="nk-np-icons" aria-hidden="true"><i class="fa-solid fa-capsules"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-champagne-glasses"></i><i class="fa-solid fa-heart"></i><i class="fa-solid fa-gift"></i></div>'+
    '<p class="nk-np-title">Happy New Year</p><p class="nk-np-text">Wishing every Ndaki Pharmacy client a healthy, joyful and prosperous 2027. Thank you for trusting us with your care.</p></div>'+
    '<div class="nk-np-pic"><img alt=""><div class="nk-np-actions"><a class="w" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a><a class="s"><i class="fa-solid fa-bag-shopping"></i> Shop Now</a></div></div>'+
    '<button type="button" aria-label="Close greeting"><i class="fa-solid fa-xmark"></i></button></div>';
  pop.querySelector('img').src=pic;
  pop.querySelector('.w').href=chat?chat.href:'https://wa.me/254713864580';
  pop.querySelector('.s').href=shop?shop.href:'/shop/';
  var card=pop.querySelector('.nk-np-card'),cv=pop.querySelector('canvas'),x=cv.getContext('2d'),
      C=['#ffc400','#ff3e9a','#2ecc71','#35c8ff','#ffffff','#9b5cff'],parts=[],W,H,last,raf,timer,closed=false;
  function rnd(a,b){return a+Math.random()*(b-a);}
  function launch(p){p.x=W*[0.2,0.5,0.8][Math.random()*3|0];p.y=H+8;p.vx=rnd(-150,150);p.vy=-Math.sqrt(2*800*H*rnd(0.35,1));p.s=rnd(2,5);p.c=C[Math.random()*C.length|0];p.wait=rnd(0,1.4);}
  function loop(t){
    var d=Math.min((t-last)/1000,0.05);last=t;x.clearRect(0,0,W,H);
    parts.forEach(function(p){
      if(p.wait>0){p.wait-=d;return;}
      p.vy+=800*d;p.x+=p.vx*d;p.y+=p.vy*d;
      if(p.vy>0&&p.y>H+12){launch(p);return;}
      x.fillStyle=p.c;x.shadowColor=p.c;x.shadowBlur=p.s*3;x.beginPath();x.arc(p.x,p.y,p.s,0,6.283);x.fill();
    });
    raf=requestAnimationFrame(loop);
  }
  function key(e){if(e.key==='Escape')close();}
  function close(){
    if(closed)return;closed=true;clearTimeout(timer);cancelAnimationFrame(raf);document.removeEventListener('keydown',key);
    pop.classList.remove('on');setTimeout(function(){pop.remove();},450);
  }
  function open(){
    document.body.appendChild(pop);
    try{if(!preview)localStorage.setItem(KEY,'1');}catch(e){}
    requestAnimationFrame(function(){
      pop.classList.add('on');W=cv.width=card.offsetWidth;H=cv.height=card.offsetHeight||420;
      if(!matchMedia('(prefers-reduced-motion: reduce)').matches){for(var i=0;i<80;i++){var p={};launch(p);parts.push(p);}last=performance.now();raf=requestAnimationFrame(loop);}
    });
    timer=setTimeout(close,15000);
  }
  pop.querySelector('button').addEventListener('click',close);
  pop.addEventListener('click',function(e){if(e.target===pop)close();});
  document.addEventListener('keydown',key);
  var img=new Image();img.onload=img.onerror=function(){setTimeout(open,900);};img.src=pic;
})();
/* nk-wish-fit: faint random picture, same height as the delivery card */
(function(){
  var box=document.querySelector('.nk-wish>div'),logo=document.querySelector('.nk-brand img');
  if(!box||!logo)return;
  var pics=['homehero_bg.webp','jamieson_hero.webp','shophero_bg.webp','prescription_hero.webp','contacthero_bg.webp'];
  box.style.setProperty('--nk-pic','url("'+logo.src.replace(/[^\/]*$/,'')+pics[Math.random()*pics.length|0]+'")');
  function fit(){
    var promo=document.querySelectorAll('.nk-promo')[1];
    box.style.setProperty('--nk-h',Math.max(176,promo?promo.offsetHeight:180)+'px');
  }
  window.addEventListener('load',fit);window.addEventListener('resize',fit);fit();
})();
/* nk-wish-place: straight after the hero, with the full greeting */
(function(){
  var card=document.querySelector('.nk-wish'),hero=document.querySelector('main .nk-banner,main .nk-shead,main .nk-abanner');
  if(!card)return;
  if(hero)hero.parentNode.insertBefore(card,hero.nextSibling);
  var p=card.querySelectorAll('p');
  if(p.length)p[p.length-1].textContent='Order genuine medicines, upload your prescription and ask us for delivery. Wishing you and your family a healthy, joyful year. Thank you for letting us care for you. Visit our shop today.';
})();