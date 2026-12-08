/* ROKLA24 editors (product, category page, logos): tabs, repeaters, pictures, gallery, files, characteristic sets. */
jQuery(function($){
  var box=$('#rk_item_box, #rk_cat_box, #rk_trust_box, #rk_clients_box');
  if(!box.length) return;

  // Small toolbar (bold, italic, link, list) over HTML text fields
  var qtN=0;
  function qt($scope){
    if(!window.quicktags) return;
    $scope.find('textarea.rk-qt').each(function(){
      if(this.id && window.QTags && QTags.instances[this.id]) return;
      if(this.closest('script')) return;
      this.id='rkqt'+(++qtN)+'_'+Date.now()%100000;
      quicktags({id:this.id,buttons:'strong,em,link,ul,li'});
    });
    if(window.QTags) QTags._buttonsInit();
  }
  qt(box);

  // Picture picker (Media Library id); «ALT» opens the picture with its UA / RU ALT fields
  box.on('click','.rk-pick-b',function(){
    var $p=$(this).closest('.rk-pick'), f=wp.media({title:'Фото',button:{text:'Обрати'},library:{type:'image'},multiple:false});
    f.on('select',function(){ var a=f.state().get('selection').first().toJSON(), u=(a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail:a).url; $p.find('input').val(a.id).trigger('change'); $p.find('.rk-pv').html('<img src="'+u+'" alt="">'); $p.addClass('has'); });
    f.open();
  });
  box.on('click','.rk-pick-x',function(){ var $p=$(this).closest('.rk-pick'); $p.find('input').val(''); $p.find('.rk-pv').empty(); $p.removeClass('has'); });
  box.on('click','.rk-pick-ed,.rk-pv',function(){
    var id=$(this).closest('.rk-pick').find('input').val(); if(!id) return;
    var f=wp.media({title:'ALT (UA і RU) фото',button:{text:'Готово'},library:{type:'image'},multiple:false});
    f.on('open',function(){ var s=f.state().get('selection'), a=wp.media.attachment(id); a.fetch(); s.reset([a]); });
    f.open();
  });

  // Tabs (remember the last one)
  function tab(k){ if(!box.find('.rk-tabs button[data-tab="'+k+'"]').length) return; box.find('.rk-tabs button').removeClass('on').filter('[data-tab="'+k+'"]').addClass('on'); box.find('.rk-pane').removeClass('on').filter('[data-pane="'+k+'"]').addClass('on'); try{sessionStorage.rkTab=k}catch(e){} }
  box.on('click','.rk-tabs button',function(){ tab($(this).data('tab')); });
  try{ if(sessionStorage.rkTab) tab(sessionStorage.rkTab); }catch(e){}

  // Repeaters
  function renum($t){
    var name=$t.data('name');
    $t.find('tbody tr').each(function(i){
      $(this).find('input,textarea,select').each(function(){ if(this.name) this.name=this.name.replace(new RegExp('rk\\['+name+'\\]\\[[^\\]]*\\]'),'rk['+name+']['+i+']'); });
    });
    $t.nextAll('p').first().find('.rk-count').text($t.find('tbody tr').length+' шт.');
  }
  function addRow($t,vals){
    var tpl=$t.nextAll('script.rk-tpl').first().html(), $r=$(tpl.replace(/__i__/g,$t.find('tbody tr').length));
    if(vals) $r.find('input,textarea,select').each(function(){ var k=this.name.match(/\[([a-z_]+)\]$/)[1]; if(vals[k]!==undefined) this.value=vals[k]; });
    $t.find('tbody').append($r); renum($t); qt($r); return $r;
  }
  box.find('.rk-rep').each(function(){
    var $t=$(this);
    $t.find('tbody').sortable({handle:'.rk-drag',axis:'y',update:function(){renum($t)}});
    renum($t);
  });
  box.on('click','.rk-add',function(){ var $t=$(this).closest('p').prevAll('.rk-rep').first(); addRow($t).find('input[type=text],textarea,select').first().focus(); });
  box.on('click','.rk-rep .rk-del',function(){ var $t=$(this).closest('.rk-rep'); $(this).closest('tr').remove(); renum($t); });

  // Characteristic set of the ticked categories
  box.on('click','.rk-set',function(){
    var $t=box.find('.rk-rep[data-name="specs"]'), have={}, added=0, ids=[];
    $('#rk_catchecklist input:checked, #taxonomy-rk_cat input:checked').each(function(){ ids.push(this.value); });
    if(!ids.length){ alert('Позначте категорію товару (праворуч, блок «Категорії»).'); return; }
    $t.find('tbody tr').each(function(){ var n=$(this).find('input').first().val().trim().toLowerCase(); if(n) have[n]=1; });
    ids.forEach(function(id){ (RKA.sets[id]||[]).forEach(function(p){ if(!have[p[0].toLowerCase()]){ addRow($t,{n_uk:p[0],n_ru:p[1]}); have[p[0].toLowerCase()]=1; added++; } }); });
    if(!added) alert('У наборі цієї категорії немає нових характеристик. Набір редагується в «Товари → Категорії».');
  });

  // Gallery
  var $gal=box.find('.rk-gal');
  $gal.sortable({items:'li'});
  function galItem(a){ var url=(a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail:a).url; return $('<li data-id="'+a.id+'"><img src="'+url+'" alt=""><input type="hidden" name="rk[gallery][]" value="'+a.id+'"><button type="button" class="rk-x" title="Прибрати">✕</button><button type="button" class="rk-ed" title="ALT і підпис">✎</button></li>'); }
  box.on('click','.rk-gal-add',function(){
    var f=wp.media({title:'Фото товару',button:{text:'Додати'},library:{type:'image'},multiple:'add'});
    f.on('select',function(){ f.state().get('selection').each(function(m){ var a=m.toJSON(); if(!$gal.find('li[data-id="'+a.id+'"]').length) $gal.append(galItem(a)); }); });
    f.open();
  });
  $gal.on('click','.rk-x',function(){ $(this).closest('li').remove(); });
  $gal.on('click','.rk-ed',function(){
    var id=$(this).closest('li').data('id'), f=wp.media({title:'ALT (UA і RU) і підпис фото',button:{text:'Готово'},library:{type:'image'},multiple:false});
    f.on('open',function(){ var s=f.state().get('selection'), a=wp.media.attachment(id); a.fetch(); s.reset([a]); });
    f.open();
  });

  // Files (PDF and others)
  var $files=box.find('.rk-files');
  box.on('click','.rk-file-add',function(){
    var f=wp.media({title:'Файли товару',button:{text:'Додати'},multiple:'add'});
    f.on('select',function(){
      f.state().get('selection').each(function(m){
        var a=m.toJSON(), i=$files.children().length+Date.now()%1000;
        $files.append('<li><span class="dashicons dashicons-media-document"></span><input type="hidden" name="rk[files]['+i+'][id]" value="'+a.id+'"><code>'+$('<i>').text(a.filename).html()+'</code><input type="text" name="rk[files]['+i+'][t_uk]" placeholder="Назва UA" value="'+$('<i>').text(a.title).html()+'"><input type="text" name="rk[files]['+i+'][t_ru]" placeholder="Назва RU"><button type="button" class="button-link rk-del">✕</button></li>');
      });
    });
    f.open();
  });
  $files.on('click','.rk-del',function(){ $(this).closest('li').remove(); });
});
