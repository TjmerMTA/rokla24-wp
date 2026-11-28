/* ROKLA24: header menus, slider, carousels, video, forms, call-back window. No dependencies except Lucide icons. */
(function(){
  'use strict';
  try{ lucide.createIcons(); }catch(e){}
  var $=function(s,r){return (r||document).querySelector(s)}, $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};
  var T=(window.RK&&RK.i18n)||{};

  // Header shadow on scroll + to-top button
  var hdr=$('#hdr'), tt=$('#totop');
  function onScroll(){ if(hdr) hdr.classList.toggle('scrolled',scrollY>8); if(tt) tt.classList.toggle('show',scrollY>700); }
  addEventListener('scroll',onScroll,{passive:true}); onScroll();
  if(tt) tt.onclick=function(){scrollTo({top:0,behavior:'smooth'})};

  // Small pop-ups in the header: phones by city, language. Click toggles, outside click / Esc closes.
  function popup(box,btn){
    if(!box||!btn) return;
    btn.addEventListener('click',function(e){
      e.stopPropagation();
      var open=!box.classList.contains('open');
      closeAll(); box.classList.toggle('open',open); btn.setAttribute('aria-expanded',open);
    });
  }
  function closeAll(){
    $$('.hdr .open').forEach(function(x){x.classList.remove('open')});
    $$('.hdr [aria-expanded="true"]').forEach(function(x){x.setAttribute('aria-expanded','false')});
    if(hdr) hdr.classList.remove('searching');
  }
  popup($('.hdr-phone'),$('#phMore'));
  popup($('#lang'),$('.lang-cur'));
  document.addEventListener('click',function(e){ if(!e.target.closest('.hdr-phone,.lang,.has-mega,.search')) closeAll(); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ closeAll(); closeModal(); closeDrawer(); } });

  // Catalog mega menu: hover on desktop; keyboard/touch — first tap opens, second follows the link.
  $$('.has-mega').forEach(function(li){
    var a=li.firstElementChild;
    a.addEventListener('click',function(e){
      if(matchMedia('(hover:hover)').matches) return;
      if(!li.classList.contains('open')){ e.preventDefault(); closeAll(); li.classList.add('open'); }
    });
  });

  // Folded search (1200–1399 px): the icon opens the field over the menu
  var sf=$('.hdr .search');
  if(sf){
    sf.addEventListener('submit',function(e){
      var inp=sf.querySelector('input[type=search]');
      if(getComputedStyle(inp).display==='none'){ e.preventDefault(); hdr.classList.add('searching'); setTimeout(function(){inp.focus()},20); }
      else if(!inp.value.trim()){ e.preventDefault(); inp.focus(); }
    });
  }

  // Mobile drawer
  var dr=$('#drawer'), burger=$('#burger');
  function closeDrawer(){ if(dr&&dr.classList.contains('open')){ dr.classList.remove('open'); dr.setAttribute('aria-hidden','true'); burger.setAttribute('aria-expanded','false'); document.body.style.overflow=''; } }
  if(dr&&burger){
    burger.onclick=function(){ dr.classList.add('open'); dr.setAttribute('aria-hidden','false'); burger.setAttribute('aria-expanded','true'); document.body.style.overflow='hidden'; };
    $$('[data-close]',dr).forEach(function(x){x.addEventListener('click',closeDrawer)});
    $$('.d-acc>button',dr).forEach(function(b){ b.onclick=function(){ b.parentElement.classList.toggle('open'); }; });
  }

  // Hero slider
  var hero=$('#hero');
  if(hero){
    var slides=$$('.slide',hero), dots=$('.dots',hero), i=0, t;
    if(slides.length){
      slides.forEach(function(_,k){ var b=document.createElement('button'); b.setAttribute('aria-label',(RK&&RK.lang==='ru'?'Слайд ':'Слайд ')+(k+1)); b.onclick=function(){go(k)}; dots.appendChild(b); });
      var db=Array.prototype.slice.call(dots.children);
      var go=function(n){ slides[i].classList.remove('on'); db[i].classList.remove('on'); i=(n+slides.length)%slides.length; slides[i].classList.add('on'); db[i].classList.add('on'); restart(); };
      var restart=function(){ clearInterval(t); if(slides.length>1&&!matchMedia('(prefers-reduced-motion:reduce)').matches) t=setInterval(function(){go(i+1)},6500); };
      $('.prev',hero).onclick=function(){go(i-1)}; $('.next',hero).onclick=function(){go(i+1)};
      var x0=null;
      hero.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});
      hero.addEventListener('touchend',function(e){ if(x0===null) return; var dx=e.changedTouches[0].clientX-x0; if(Math.abs(dx)>40) go(i+(dx<0?1:-1)); x0=null; });
      hero.addEventListener('mouseenter',function(){clearInterval(t)}); hero.addEventListener('mouseleave',restart);
      db[0].classList.add('on'); restart();
    }
  }

  // Carousels (assortment, new products, reviews): arrows scroll by one card, swipe natively
  $$('[data-car]').forEach(function(car){
    var tr=$('.track',car), prev=$('.prev',car), next=$('.next',car);
    if(!tr) return;
    var step=function(){ var c=tr.firstElementChild; return c? c.getBoundingClientRect().width+16 : 300; };
    var upd=function(){ prev.disabled=tr.scrollLeft<4; next.disabled=tr.scrollLeft+tr.clientWidth>=tr.scrollWidth-4; };
    prev.onclick=function(){tr.scrollBy({left:-step(),behavior:'smooth'})};
    next.onclick=function(){tr.scrollBy({left:step(),behavior:'smooth'})};
    tr.addEventListener('scroll',upd,{passive:true}); addEventListener('resize',upd); upd();
  });

  // YouTube: load the player only on click (fast page)
  $$('.yt[data-yt]').forEach(function(b){
    b.addEventListener('click',function(){
      var f=document.createElement('iframe');
      f.src='https://www.youtube-nocookie.com/embed/'+b.dataset.yt+'?autoplay=1&rel=0';
      f.allow='autoplay; encrypted-media; picture-in-picture'; f.allowFullscreen=true; f.title='YouTube';
      b.innerHTML=''; b.appendChild(f); b.removeAttribute('data-yt');
    });
  });

  // Contacts: city switch
  var map=$('#map');
  $$('.city').forEach(function(c){
    c.onclick=function(){
      $$('.city').forEach(function(x){x.classList.remove('on');x.setAttribute('aria-selected','false')});
      c.classList.add('on'); c.setAttribute('aria-selected','true');
      if(map) map.src='https://maps.google.com/maps?q='+encodeURIComponent(c.dataset.q)+'&z=12&hl='+(map.dataset.hl||'uk')+'&output=embed';
    };
  });

  // Call-back window
  var modal=$('#cbModal'), lastFocus=null;
  var mTitle=modal?modal.querySelector('h2'):null, mMsg=modal?modal.querySelector('input[name=msg]'):null, mT0=mTitle?mTitle.textContent:'', mM0=mMsg?mMsg.value:'';
  function openModal(product){
    if(!modal) return; lastFocus=document.activeElement; closeDrawer(); closeAll();
    if(mTitle){ mTitle.textContent=product?((RK.lang==='ru'?'Заказать: ':'Замовити: ')+product):mT0; }
    if(mMsg){ mMsg.value=product?((RK.lang==='ru'?'Заказ: ':'Замовлення: ')+product):mM0; }
    modal.classList.add('open'); modal.setAttribute('aria-hidden','false'); setTimeout(function(){ var f=modal.querySelector('input[name=name]'); if(f) f.focus(); },60);
  }
  function closeModal(){ if(modal&&modal.classList.contains('open')){ modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); if(lastFocus) lastFocus.focus(); } }
  $$('[data-callback]').forEach(function(b){ b.addEventListener('click',function(e){ e.preventDefault(); openModal(b.dataset.product||''); }); });
  if(modal) $$('[data-mclose]',modal).forEach(function(x){x.addEventListener('click',closeModal)});

  // Forms → WordPress (admin «Заявки» + e-mail)
  $$('.lead-form').forEach(function(f){
    if(!window.RK) return;
    var ok=$('.ok',f), err=$('.err',f), btn=$('.send',f);
    var show=function(el,txt){ ok.style.display='none'; err.style.display='none'; if(el){ el.textContent=txt; el.style.display='block'; } };
    f.addEventListener('submit',function(e){
      e.preventDefault();
      var name=f.elements.name.value.trim(), digits=f.elements.phone.value.replace(/\D/g,'');
      if(!name){ show(err,T.name); f.elements.name.focus(); return; }
      if(digits.length<9||digits.length>15){ show(err,T.phone); f.elements.phone.focus(); return; }
      var fd=new FormData(f);
      fd.append('action','rk_lead'); fd.append('nonce',RK.nonce); fd.append('page',location.href);
      btn.disabled=true; show(null);
      fetch(RK.ajax,{method:'POST',body:fd,credentials:'same-origin'})
        .then(function(r){ return r.json().catch(function(){return null}); })
        .then(function(j){
          if(j&&j.success){ show(ok,(j.data&&j.data.message)||T.ok); f.reset(); }
          else show(err,(j&&j.data&&j.data.message)||T.fail);
        })
        .catch(function(){ show(err,T.net); })
        .then(function(){ btn.disabled=false; });
    });
  });
})();
