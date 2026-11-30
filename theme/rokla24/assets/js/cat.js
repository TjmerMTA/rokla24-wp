/* ROKLA24 category page: logo carousel with dashes, FAQ. (Arrows of «Дивіться також» and the form are in main.js.) */
(function(){
  var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};

  // «Нам довіряють»: swipe / drag the row, dashes under it, slow auto-scroll that stops on touch or hover.
  $$('[data-logos]').forEach(function(box){
    var tr=box.querySelector('.c-logos-track'), dl=box.querySelector('.dashes'), items=$$('.logo-i',box);
    if(!tr||!items.length) return;
    var pages=function(){ return Math.max(1,Math.ceil((tr.scrollWidth-tr.clientWidth)/items[0].offsetWidth-0.01)+1); };
    var cur=function(){ return Math.round(tr.scrollLeft/items[0].offsetWidth); };
    var build=function(){
      dl.innerHTML=''; var n=pages();
      if(n<2) return;
      for(var k=0;k<n;k++){ var b=document.createElement('button'); b.type='button'; b.setAttribute('aria-label',(document.documentElement.lang==='ru'?'Логотипы ':'Логотипи ')+(k+1)); (function(k){ b.onclick=function(){ stop(); tr.scrollTo({left:k*items[0].offsetWidth}); }; })(k); dl.appendChild(b); }
      mark();
    };
    var mark=function(){ var c=cur(); $$('button',dl).forEach(function(b,k){ b.classList.toggle('on',k===c); }); };
    tr.addEventListener('scroll',function(){ requestAnimationFrame(mark); },{passive:true});
    addEventListener('resize',build); build();
    // Mouse drag on desktop
    var x0=null,s0=0;
    tr.addEventListener('mousedown',function(e){ x0=e.clientX; s0=tr.scrollLeft; tr.style.scrollSnapType='none'; tr.style.scrollBehavior='auto'; e.preventDefault(); stop(); });
    addEventListener('mousemove',function(e){ if(x0!==null) tr.scrollLeft=s0-(e.clientX-x0); });
    addEventListener('mouseup',function(){ if(x0===null) return; x0=null; tr.style.scrollSnapType=''; tr.style.scrollBehavior=''; tr.scrollTo({left:cur()*items[0].offsetWidth}); });
    // Auto-scroll
    var t=null, stopped=false;
    var stop=function(){ stopped=true; clearInterval(t); };
    if(!matchMedia('(prefers-reduced-motion:reduce)').matches){
      t=setInterval(function(){ if(stopped||document.hidden) return; var n=pages(), c=cur(); tr.scrollTo({left:(c+1>=n?0:c+1)*items[0].offsetWidth}); },3500);
      box.addEventListener('mouseenter',function(){ clearInterval(t); });
      box.addEventListener('mouseleave',function(){ if(!stopped){ clearInterval(t); t=setInterval(function(){ if(document.hidden) return; var n=pages(), c=cur(); tr.scrollTo({left:(c+1>=n?0:c+1)*items[0].offsetWidth}); },3500); } });
      tr.addEventListener('touchstart',stop,{passive:true});
    }
  });

  // FAQ: the plus opens the answer
  $$('.c-faq .qa').forEach(function(q){
    var b=q.querySelector('button'), a=q.querySelector('.ans');
    b.addEventListener('click',function(){ var open=q.classList.toggle('open'); b.setAttribute('aria-expanded',open); a.style.maxHeight=open?a.scrollHeight+'px':''; });
  });
})();
