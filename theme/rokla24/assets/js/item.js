/* ROKLA24 product card: gallery + lightbox, characteristics, FAQ, tabs, description, reviews, column balance. */
(function(){
  'use strict';
  var $=function(s,r){return (r||document).querySelector(s)}, $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};

  // Gallery
  var g=$('#gallery'), lb=$('#lightbox');
  if(g){
    var main=$('.g-main img',g), ths=$$('.g-th',g), cur=0;
    var pics=ths.length? ths.map(function(t){return {src:t.dataset.full,alt:t.dataset.alt}}) : [{src:main.src,alt:main.alt}];
    var show=function(i){ cur=(i+pics.length)%pics.length; main.src=pics[cur].src; main.alt=pics[cur].alt; ths.forEach(function(t,k){t.classList.toggle('on',k===cur)}); if(ths[cur]) ths[cur].scrollIntoView({block:'nearest',inline:'nearest'}); };
    ths.forEach(function(t,k){ t.onclick=function(){show(k)}; });
    var lbImg=$('img',lb);
    var lbShow=function(i){ show(i); lbImg.src=pics[cur].src; lbImg.alt=pics[cur].alt; };
    var lbClose=function(){ lb.hidden=true; document.body.style.overflow=''; };
    $('.g-main',g).onclick=function(){ lb.hidden=false; document.body.style.overflow='hidden'; lbShow(cur); };
    $('.lb-x',lb).onclick=lbClose;
    lb.onclick=function(e){ if(e.target===lb) lbClose(); };
    $('.lb-prev',lb).onclick=function(){lbShow(cur-1)}; $('.lb-next',lb).onclick=function(){lbShow(cur+1)};
    if(pics.length<2){ $('.lb-prev',lb).hidden=true; $('.lb-next',lb).hidden=true; }
    document.addEventListener('keydown',function(e){ if(lb.hidden) return; if(e.key==='Escape') lbClose(); if(e.key==='ArrowLeft') lbShow(cur-1); if(e.key==='ArrowRight') lbShow(cur+1); });
    var x0=null;
    [$('.g-main',g),lb].forEach(function(el){
      el.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});
      el.addEventListener('touchend',function(e){ if(x0===null) return; var dx=e.changedTouches[0].clientX-x0; if(Math.abs(dx)>40){ (lb.hidden?show:lbShow)(cur+(dx<0?1:-1)); } x0=null; });
    });
  }

  // "Show all characteristics" / "Expand description"
  $$('[data-unfold]').forEach(function(b){
    var t=b.previousElementSibling, lab=$('span',b), txt=lab.textContent;
    b.onclick=function(){ var open=t.classList.toggle('folded')===false; b.classList.toggle('open',open); lab.textContent=open?b.dataset.less:txt; balance(); };
  });
  $$('[data-expand]').forEach(function(b){
    var d=b.previousElementSibling, lab=$('span',b), txt=lab.textContent;
    var check=function(){ if(!d.classList.contains('clamp')) return; b.hidden=d.scrollHeight<=d.clientHeight+8; if(b.hidden) d.classList.add('fits'); };
    b.onclick=function(){
      var open=d.classList.toggle('clamp')===false; b.classList.toggle('open',open); lab.textContent=open?b.dataset.less:txt;
      var box=b.closest('.tabs'), wide=$('#itemWide');
      // A long open description goes full width under both columns, so no big empty space appears.
      if(open && wide && innerWidth>=960 && d.scrollHeight>700){ wide.appendChild(box); box.classList.add('wide'); }
      if(!open && box.classList.contains('wide')){ reset(); }
      balance();
      if(!open) box.scrollIntoView({block:'nearest'});
    };
    addEventListener('load',check); check();
  });

  // FAQ
  $$('.faq .qa').forEach(function(q){
    var b=$('button',q), a=$('.ans',q);
    b.onclick=function(){ var open=q.classList.toggle('open'); b.setAttribute('aria-expanded',open); a.style.maxHeight=open?a.scrollHeight+'px':''; setTimeout(balance,260); };
  });

  // Tabs
  $$('.tabs').forEach(function(t){
    $$('.tab-heads button',t).forEach(function(b){
      b.onclick=function(){
        $$('.tab-heads button',t).forEach(function(x){ x.classList.toggle('on',x===b); x.setAttribute('aria-selected',x===b); });
        $$('.tab-pane',t).forEach(function(p){ p.classList.toggle('on',p.dataset.pane===b.dataset.tab); });
        balance();
      };
    });
  });

  // Reviews
  var rf=$('.review-form');
  if(rf&&window.RK){
    var ok=$('.ok',rf), err=$('.err',rf), btn=$('.send',rf);
    var msg=function(el,t){ ok.style.display='none'; err.style.display='none'; if(el){ el.textContent=t; el.style.display='block'; } };
    rf.addEventListener('submit',function(e){
      e.preventDefault();
      if(!rf.elements.name.value.trim()||!rf.elements.text.value.trim()||!/^\S+@\S+\.\S+$/.test(rf.elements.email.value.trim())){ msg(err,RK.lang==='ru'?'Укажите имя, e-mail и текст отзыва.':"Вкажіть ім'я, e-mail і текст відгуку."); return; }
      var fd=new FormData(rf); fd.append('action','rk_review'); fd.append('nonce',RK.nonce);
      btn.disabled=true; msg(null);
      fetch(RK.ajax,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json().catch(function(){return null})})
        .then(function(j){ if(j&&j.success){ msg(ok,j.data.message); rf.reset(); } else msg(err,(j&&j.data&&j.data.message)||RK.i18n.fail); })
        .catch(function(){ msg(err,RK.i18n.net); }).then(function(){ btn.disabled=false; balance(); });
    });
  }

  // Column balance (desktop): independent columns; when one is much longer, a movable block
  // goes to the end of the shorter column. On phones everything stays in one column in reading order.
  var grid=$('#itemGrid'), L=$('.col-l'), R=$('.col-r'), wideBox=$('#itemWide');
  var home=$$('[data-move]').map(function(el){ return {el:el,parent:el.parentNode,next:el.nextElementSibling}; });
  function reset(){
    home.slice().reverse().forEach(function(h){ h.el.classList.remove('wide'); if(h.next&&h.next.parentNode===h.parent) h.parent.insertBefore(h.el,h.next); else h.parent.appendChild(h.el); });
  }
  var busy=false;
  function balance(){
    if(!grid||busy) return; busy=true;
    if(innerWidth<960){ reset(); busy=false; return; }
    for(var n=0;n<3;n++){
      var hl=L.offsetHeight, hr=R.offsetHeight, diff=Math.abs(hl-hr); if(diff<220) break;
      var longC=hl>hr?L:R, shortC=hl>hr?R:L, moved=false;
      var cand=$$('[data-move]',longC).reverse();
      for(var i=0;i<cand.length;i++){ var h=cand[i].offsetHeight+24; if(h<diff){ shortC.appendChild(cand[i]); moved=true; break; } }
      if(!moved) break;
    }
    busy=false;
  }
  var rt; addEventListener('resize',function(){ clearTimeout(rt); rt=setTimeout(function(){ reset(); balance(); },150); });
  addEventListener('load',balance); balance();
})();
