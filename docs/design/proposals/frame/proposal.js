(() => {
  'use strict';
  const $ = (s, root=document) => root.querySelector(s);
  const all = (s, root=document) => Array.from(root.querySelectorAll(s));
  const el = (tag, text, cls) => {
    const node = document.createElement(tag);
    if (text) node.textContent = text;
    if (cls) node.className = cls;
    return node;
  };
  const en = document.documentElement.lang === 'en';
  const t = (a,b) => en ? b : a;
  const data = JSON.parse($('#data').textContent);
  const cards = all('#collections .collection');
  const pages = all('.detail');
  const getPage = id => pages.find(p=>p.id === id);
  const getCard = id => cards.find(c=>c.dataset.card === id);
  const text = (s,root) => $(s,root).textContent.trim();
  const heading = p => text('h2',p);
  const maker = p => text('.kicker',getCard(p.id));
  const photo = (url,alt='') => Object.assign(new Image(), {src:url,alt});
  const header = $('header'), toast = $('#toast');
  const baseTitle = document.title;
  let active, noticeTimer, enquirySource;
  const closePanels = () => all('dialog[open]').forEach(x=>x.close());

  // Read only recognised option values. Links and saved entries carry no HTML or external URLs.
  const groups = p => all('[data-field]',p);
  const picked = group => $(':checked',group);
  const option = (group,value) => all('input',group).find(x=>x.value === value);
  const values = p => groups(p).map(g=>picked(g).value);
  const keyOf = (p,keys=values(p)) => [p.id,...keys].join('~');
  const choose = (p,keys) => {
    groups(p).forEach((g,i) => {
      const o = option(g,keys[i]);
      if (o) o.checked = true;
    });
    if (p.id === 'lunaris') {
      const [,surface,size] = groups(p), striped = picked(surface).value==='plisse';
      if (striped) option(size,'60x120').checked = true;
      all('input',size).forEach(o => {
        o.disabled = striped && o.value!=='60x120';
        o.parentElement.hidden = o.disabled;
      });
    }
  };
  function resolve(key) {
    if (typeof key!=='string') return;
    const [id,...parts] = key.split('~');
    const page = getPage(id);
    if (!page || groups(page).length!==parts.length) return;
    const options = groups(page).map((g,i)=>option(g,parts[i]));
    if (options.some(o=>!o)) return;
    const labels = options.map(o=>o.dataset.name);
    let code = options[0]?.dataset.code, src = $('img',getCard(id)).src;
    const [first,second] = parts;
    let pack = getCard(id).classList.contains('pack'), fit=pack;
    if (id==='lunaris') {
      code = data.codes[parts.join('~')];
      if (!code) return;
      src = data.mats[[first,second].join('~')];
      fit = true;
    } else if (id==='nostromo') {
      pack = first==='chrome';
      fit = first!=='matt-gun-metal-pvd';
      if (pack) src=data.chrome;
      else if (fit) src=options[0].dataset.image;
    } else if (options[0]?.dataset.image) {
      src=options[0].dataset.image;
      fit=id!=='poetica';
    }
    const model = {nostromo:'E904WF',yoku:'SH',terre:'Electric h.140',sensiterre:'Cubo'}[id];
    const title = [heading(page),model].filter(Boolean).join(' ');
    const details = options.map((o,i) => {
      if(id!=='itaca' || i===0) return labels[i];
      return groups(page)[i].querySelector('legend').firstChild.textContent.trim()+' · '+labels[i];
    });
    return {id,key,parts,page,title,code,src,pack,fit,labels,
      detail:[...details,code].filter(Boolean).join(' / ') || text('.desc',page)};
  }
  const current = p => resolve(keyOf(p));
  const saveKey='afd:frame:selections:1';
  const get = k => {try{return localStorage.getItem(k)}catch{return null}};
  const set = (k,v) => {try{localStorage.setItem(k,v)}catch{$('.filled .note').textContent=t('Οι επιλογές κρατήθηκαν προσωρινά.','Selections are temporary.')}};
  let saved = [];
  try {
    const ids = JSON.parse(get(saveKey));
    if (Array.isArray(ids)) saved=[...new Set(ids.filter(resolve))];
  } catch { /* A damaged local list cannot prevent browsing. */ }
  const project = $('#project');
  project.value = get(saveKey+':name') || '';
  project.addEventListener('input',()=>set(saveKey+':name',project.value));
  function notice(msg) {
    clearTimeout(noticeTimer);
    $('span',toast).textContent=msg;
    toast.hidden=false;
    noticeTimer=setTimeout(()=>toast.hidden=true,4200);
  }
  function status() {
    all('[data-count]').forEach(b=>b.textContent=saved.length);
    $('header [data-open=saved]').setAttribute('aria-label',t('Λίστα','Saved')+' ('+saved.length+')');
    for (const p of pages) {
      const b=$('.save',p), has=saved.includes(keyOf(p));
      b.setAttribute('aria-pressed',String(has));
      $('use',b).setAttribute('href',has?'#i-check':'#i-plus');
      b.lastChild.textContent=has?t('Στη λίστα','Saved'):t('Προσθήκη','Save to list');
      b.title=has?t('Αφαίρεση από τη λίστα','Remove from list'):t('Προσθήκη στη λίστα','Save to list');
    }
    const allSaved=trio.every(p=>saved.includes(keyOf(p)));
    const b=$('[data-set]');
    $('use',b).setAttribute('href',allSaved?'#i-check':'#i-plus');
    b.lastChild.textContent=allSaved?t('Δείτε τη λίστα','View list'):t('Προσθήκη 3 προϊόντων','Save 3 products');
  }
  function persist() {set(saveKey,JSON.stringify(saved));status()}
  const trio = ['lunaris','itaca','nostromo'].map(getPage);
  // Session state keeps the samples in step when the reader switches language.
  try {
    const picks=JSON.parse(sessionStorage.getItem('afd:frame:choices')) || [];
    if(Array.isArray(picks)) for(const key of picks){
      const o=resolve(key);
      if(o) choose(o.page,o.parts);
    }
  } catch { /* Start from the marked defaults when storage is disabled. */ }
  function syncPalette() {
    try {sessionStorage.setItem('afd:frame:choices',JSON.stringify(pages.map(p=>keyOf(p))))} catch {}
    all('[data-bind]').forEach((block,i)=>{
      const p=getPage(block.dataset.bind), g=$('fieldset',block);
      const source=groups(p).find(x=>x.dataset.field===g.dataset.field);
      const selected=picked(source);
      option(g,selected.value).checked=true;
      $('legend span',g).textContent=selected.dataset.name;
      const link=all('[data-sample]')[i];
      link.href='#'+keyOf(p);
      const img=$('img',link);
      img.src=p.id==='lunaris'?current(p).src:selected.dataset.image;
      img.alt=selected.dataset.name;
      link.title=heading(p)+' · '+selected.dataset.name;
      link.setAttribute('aria-label',text('legend',g)+' · '+heading(p));
    });
    status();
  }
  function gallery(p,button) {
    const stage=$('.stage',p), pic=$('img',button);
    const img=$('img',stage);
    img.src=pic.src;
    img.alt=pic.alt;
    const peek=$('.peek img',p);
    if(peek){peek.src=pic.src;peek.alt=pic.alt}
    stage.classList.toggle('fit',button.classList.contains('fit'));
    stage.classList.toggle('pack',button.classList.contains('pack'));
    all('.thumbs button',p).forEach(x=>x.setAttribute('aria-current',String(x===button)));
    $('.stage',p).setAttribute('aria-label',t('Μεγέθυνση','Enlarge')+' · '+pic.alt);
  }
  // Keep the new finish in view when the main photograph scrolls off a short screen.
  const visibleGallery = new IntersectionObserver(records=>{
    for(const entry of records) {
      const row=$('.actions',entry.target.closest('.detail'));
      row.classList.toggle('can-peek',entry.intersectionRatio < .45);
    }
  },{threshold:[0,.45],rootMargin:'-70px 0px 0px'});
  pages.forEach(p=>{
    const peek=el('button',null,'peek');
    peek.append(new Image());
    peek.setAttribute('aria-label',t('Προβολή εικόνας','View photograph'));
    $('.actions',p).prepend(peek);
    visibleGallery.observe($('.stage',p));
  });
  function paint(p,selection) {
    const obj=current(p);
    for(const g of groups(p)) $('legend span',g).textContent=g.classList.contains('swatch')?picked(g).dataset.name:'';
    all('[data-when]',p).forEach(row=>row.hidden=row.dataset.when!==obj.parts[0]);
    all('[data-row]',p).forEach(row=>row.setAttribute('aria-current',String(row.dataset.row===obj.code)));
    $('.ref',p).textContent=obj.code?t('Κωδικός','Reference')+'  ·  '+obj.code:'';
    let preview=$('[data-view=selected]',p);
    if (!preview) {
      preview=el('button');
      preview.dataset.view='selected';
      preview.append(new Image());
      $('.thumbs',p).append(preview);
    }
    const src=new URL(obj.src,document.baseURI).href;
    preview.hidden=src===$('[data-view=cover] img',p).src;
    preview.classList.toggle('fit',obj.fit);
    preview.classList.toggle('pack',obj.pack);
    const isSwatch=p.id==='nostromo' && obj.fit && !obj.pack;
    const label=isSwatch?t('Δείγμα φινιρίσματος','Finish sample'):obj.title;
    const thumb=$('img',preview);
    thumb.alt=label+' · '+(p.id==='itaca'?obj.labels[0]:obj.labels.join(' / '));
    thumb.src=src;
    const cover=$('[data-view=cover]',p);
    cover.classList.toggle('pack',getCard(p.id).classList.contains('pack'));
    $('.thumbs',p).hidden=all('.thumbs button:not([hidden])',p).length<=1;
    gallery(p,(selection || obj.parts.some((v,i)=>!option(groups(p)[i],v).defaultChecked))&&!preview.hidden?preview:cover);
    let note=$('.sample-note',p);
    if(!note){note=el('p',null,'note sample-note');$('.ref',p).before(note)}
    note.hidden=!isSwatch;
    note.textContent=t('Για αυτό το φινίρισμα προβάλλεται δείγμα μετάλλου.','A metal sample represents this finish.');
    syncPalette();
  }

  // The hero is manual. Pin positions follow the source photograph through cover crops.
  const slides=all('.slide'), hero=$('.hero');
  let index=0, startTouch;
  function placePin() {
    const scene=$('.scene',slides[index]), pic=$('img',scene), pin=$('.spot',scene);
    if (!pic.naturalWidth || !scene.clientWidth) return;
    const css=getComputedStyle(scene), percent=k=>parseFloat(css.getPropertyValue(k))/100;
    const w=scene.clientWidth,h=scene.clientHeight;
    const scale=Math.max(w/pic.naturalWidth,h/pic.naturalHeight);
    const x=(percent('--x')-percent('--align'))*pic.naturalWidth*scale+w*percent('--align');
    const y=(percent('--y')-.5)*pic.naturalHeight*scale+h*.5;
    pin.style.setProperty('--px',x+'px');
    pin.style.setProperty('--py',y+'px');
    pin.hidden=x<26||x>w-26||y<header.offsetHeight+22||y>h-60;
  }
  const slideBy = amount => {
    index=(index+slides.length+amount)%slides.length;
    slides.forEach((s,i)=>{
      s.inert=i!==index;
      if(s.inert) s.setAttribute('aria-hidden','true');
      else s.removeAttribute('aria-hidden');
    });
    $('.progress span').textContent=String(index+1).padStart(2,'0');
    $('.progress i').style.setProperty('--from',index*25+'%');
    $('#announce').textContent=heading(slides[index])+' · '+(index+1)+' / '+slides.length;
    placePin();
  };
  new ResizeObserver(placePin).observe(hero);
  all('.scene-img').forEach(pic=>pic.addEventListener('load',placePin));
  hero.addEventListener('touchstart',e=>startTouch=e.touches.length===1?e.touches[0]:null,{passive:true});
  hero.addEventListener('touchend',e=>{
    if(!startTouch)return;
    const dx=e.changedTouches[0].clientX-startTouch.clientX,dy=e.changedTouches[0].clientY-startTouch.clientY;
    if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy)*1.6) slideBy(dx<0?1:-1);
    startTouch=null;
  });
  const updateHeader = () => header.classList.toggle('solid',!!active||scrollY>45);
  addEventListener('scroll',updateHeader,{passive:true});
  const languageLinks=()=>all('a.lang').forEach(a=>a.hash=location.hash);
  function filter(cat) {
    if(!all('[data-filter]').some(x=>x.dataset.filter===cat)) cat='all';
    all('[data-filter]').forEach(a=>{
      if(a.dataset.filter===cat) a.setAttribute('aria-current','true');
      else a.removeAttribute('aria-current');
    });
    cards.forEach(c=>c.hidden=cat!=='all' && c.dataset.cat!==cat);
    $('#matches').textContent=cards.filter(x=>!x.hidden).length+t(' συλλογές',' collections');
  }
  function route() {
    closePanels();
    toast.hidden=true;
    const hash=location.hash.slice(1), [id,cat]=hash.split('/');
    const config=resolve(hash);
    active=config?.page || getPage(id);
    document.body.classList.toggle('product',!!active);
    pages.forEach(p=>p.classList.toggle('active',p===active));
    document.title=active?heading(active)+' · '+maker(active)+' | '+baseTitle.split(' · ')[0]:baseTitle;
    if (active) {
      if(config) choose(active,config.parts);
      paint(active,!!config);
      const related=cards.filter(c=>c.dataset.card!==active.id);
      const selected=getCard(active.id).dataset.cat;
      related.sort((a,b)=>Number(b.dataset.cat===selected)-Number(a.dataset.cat===selected));
      $('.related .cards').replaceChildren(...related.slice(0,4).map(c=>{
        const item=c.cloneNode(true);item.hidden=false;return item;
      }));
      scrollTo(0,0);
      $('h2',active).focus({preventScroll:true});
    } else {
      if(id==='collections'||id==='home'||!id)filter(cat);
      let target=['collections','showrooms','pairings','main','peristeri','kolonaki'].includes(id)?document.getElementById(id):null;
      if(target) target.scrollIntoView({block:'start'});
      else scrollTo(0,0);
      placePin();
    }
    languageLinks();
    updateHeader();
  }
  history.scrollRestoration='manual';
  addEventListener('hashchange',route);
  document.addEventListener('change',e=>{
    const input=e.target;
    if(!input.matches('.choice input')) return;
    const p=input.closest('.detail'), block=input.closest('[data-bind]');
    if(p){
      choose(p,values(p));paint(p,true);
      history.replaceState(null,'','#'+keyOf(p));
      languageLinks();
    } else if(block) {
      const item=getPage(block.dataset.bind);
      const g=groups(item).find(g=>g.dataset.field===input.closest('fieldset').dataset.field);
      option(g,input.value).checked=true;
      syncPalette();
    }
  });

  // Keep the list and the draft independent. Showrooms never inherit a list implicitly.
  const entries = () => saved.map(resolve).filter(Boolean);
  function showSaved() {
    $('#selections').replaceChildren();
    $('.empty').hidden=!!saved.length;
    $('.filled').hidden=!saved.length;
    const printable=$('#print');
    printable.replaceChildren(el('h2',project.value||baseTitle),el('p','Afoi Deli Floor + Bath · info@afoideli.gr'));
    for (const o of entries()) {
      const row=el('div',null,'item'), link=el('a'), info=el('div'), remove=el('button');
      link.href='#'+o.key;
      const title=maker(o.page)+' · '+o.title;
      info.append(el('b',o.title),el('span',maker(o.page)),el('span',o.detail),el('em',t('Προβολή επιλογής','View selection')));
      link.append(photo(o.src),info);
      remove.dataset.remove=o.key;
      remove.setAttribute('aria-label',t('Αφαίρεση','Remove')+' · '+o.title);
      remove.append($('.x svg').cloneNode(true));
      row.append(link,remove);
      $('#selections').append(row);
      const item=el('article');
      item.append(photo(o.src),el('div',title+' — '+o.detail));
      printable.append(item);
    }
  }
  const lines=items=>items.map(o=>maker(o.page)+' · '+o.title+' — '+o.detail).join('\n\n');
  const listText=()=>[project.value.trim(),lines(entries())].filter(Boolean).join('\n\n');
  const request=$('#request'), store=$('#store'), body=$('#message');
  function draft() {
    const visit=request.value==='showroom';
    $('#where').hidden=!visit;
    const subject=request.selectedOptions[0].textContent+(visit?' · '+store.selectedOptions[0].textContent:'');
    const included=enquirySource==='list'?listText():enquirySource==='item'&&active?lines([current(active)]):'';
    const message=[subject,body.value.trim(),included].filter(Boolean).join('\n\n');
    $('#enquire pre').textContent=message;
    $('#draft').href='mailto:info@afoideli.gr?subject='+encodeURIComponent(subject)+'&body='+encodeURIComponent(message);
  }
  $('#enquire form').addEventListener('input',draft);
  $('#enquire form').addEventListener('submit',e=>e.preventDefault());
  async function copy(button) {
    const content=button.dataset.copy==='list'?listText():text('#enquire pre');
    const label=button.dataset.original||button.textContent;
    button.dataset.original=label;
    try {
      await navigator.clipboard.writeText(content);
      button.textContent=t('Αντιγράφηκε','Copied');
    } catch {
      const fallback=el('textarea');
      fallback.value=content;
      fallback.setAttribute('aria-label',label);
      button.after(fallback);
      fallback.focus();
      fallback.select();
      fallback.addEventListener('blur',()=>fallback.remove(),{once:true});
      button.textContent=t('Αντιγράψτε το κείμενο','Select and copy');
    }
    setTimeout(()=>button.textContent=label,2200);
  }

  // A small local index includes configuration references and both kinds of finish.
  const normalize=s=>s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/ς/g,'σ').replace(/[^a-z0-9α-ω]+/g,'');
  const search=$('#q'), results=$('#results');
  let cursor=-1;
  function findItems() {
    const q=normalize(search.value);
    results.replaceChildren();
    cursor=-1;
    search.removeAttribute('aria-activedescendant');
    for (const p of pages) {
      const c=getCard(p.id);
      const info=[p.id,heading(p),maker(p),text('.type',c),text('.desc',p),text('dl',p),p.id==='nostromo'?'E904WF':'' ];
      const keys=values(p);
      const match=info.some(s=>normalize(s).includes(q)) || normalize(info.join(' ')).includes(q);
      const ref=p.id==='lunaris'&&q.length>=5&&Object.entries(data.codes).find(([,v])=>normalize(v).includes(q));
      let found='';
      if(ref) { keys.splice(0,keys.length,...ref[0].split('~')); found=ref[1] }
      else if(!match) {
        groups(p).forEach((g,i)=>{
          const o=all('input',g).find(o=>[o.dataset.name,o.dataset.code,o.value].some(v=>v&&normalize(v).includes(q)));
          if (o && !found) {
            keys[i]=o.value;
            found=[o.dataset.name,o.dataset.code].filter(Boolean).join(' · ');
          }
        });
        if(!found) continue;
        if(p.id==='lunaris' && keys[1]==='plisse')keys[2]='60x120';
      }
      const link=el('a',null,'result'), names=el('div');
      link.href='#'+(found?keyOf(p,keys):p.id);
      link.id='hit-'+p.id;
      link.tabIndex=-1;
      link.setAttribute('role','option');
      link.setAttribute('aria-selected','false');
      names.append(el('span',maker(p)),el('b',heading(p)),el('small',found||text('.type',c)));
      link.append(photo($('img',c).src),names);
      results.append(link);
    }
    $('.result-count').textContent=results.childElementCount ?
      t('Αποτελέσματα','Results')+' ('+results.childElementCount+')' :
      t('Δεν βρέθηκαν προϊόντα. Δοκιμάστε άλλη λέξη ή κωδικό.','No matches. Try another word or reference.');
  }
  search.addEventListener('input',findItems);
  search.addEventListener('keydown',e=>{
    if(e.key==='Escape' && search.value) {
      e.preventDefault();search.value='';findItems();return;
    }
    const items=all('.result');
    if(!items.length)return;
    if(e.key==='Enter'){e.preventDefault();items[Math.max(0,cursor)].click()}
    if(!['ArrowDown','ArrowUp'].includes(e.key))return;
    e.preventDefault();
    const move=e.key==='ArrowDown'?1:-1;
    cursor=cursor<0?(move>0?0:items.length-1):(cursor+move+items.length)%items.length;

    items.forEach((v,i)=>v.setAttribute('aria-selected',String(cursor===i)));
    search.setAttribute('aria-activedescendant',items[cursor].id);
    items[cursor].scrollIntoView({block:'nearest'});
  });
  function openPanel(id) {
    closePanels();
    toast.hidden=true;
    const panel=document.getElementById(id);
    if(id==='saved')showSaved();
    if(id==='search'){search.value='';findItems()}
    panel.showModal();
    panel.scrollTop=0;
    if(id==='search')search.focus();
  }
  document.addEventListener('click',e=>{
    const a=e.target.closest('a[href^="#"]');
    if(a && !e.ctrlKey && !e.metaKey && !e.shiftKey){
      closePanels();
      if(a.hash===location.hash){e.preventDefault();route()}
      return;
    }
    const b=e.target.closest('button');
    if(!b) {
      if(e.target.matches('dialog')) {
        const r=e.target.getBoundingClientRect();
        if(e.clientX<r.left || e.clientX>r.right || e.clientY<r.top || e.clientY>r.bottom)e.target.close();
      }
      if(e.target.closest('#zoom')) $('#zoom').close();
      return;
    }
    const d=b.dataset;
    if(b.hasAttribute('data-close'))return b.closest('dialog').close();
    if(d.open) return openPanel(d.open);
    if(d.dir)return slideBy(Number(d.dir));
    if(d.layout) {
      $('#collections .cards').classList.toggle('rows',d.layout==='rows');
      all('[data-layout]').forEach(x=>x.setAttribute('aria-pressed',String(x===b)));
    }
    if(d.view)return gallery(active,b);
    if(b.matches('.stage,.peek')) {
      const src=$('img',b);
      Object.assign($('#zoom img'),{src:src.src,alt:src.alt});
      openPanel('zoom');
    }
    if('shuffle' in d) {
      for(const block of all('[data-bind]')){
        const options=all('input:not(:checked)',block);
        const selected=options[Math.floor(Math.random()*options.length)];
        selected.checked=true;
        const g=groups(getPage(block.dataset.bind)).find(g=>g.dataset.field===$('fieldset',block).dataset.field);
        option(g,selected.value).checked=true;
      }
      syncPalette();
    }
    if('set' in d) {
      saved=[...new Set([...saved,...trio.map(p=>keyOf(p))])];
      persist();openPanel('saved');
    }
    if(b.matches('.save')) {
      const key=keyOf(active),exists=saved.includes(key);
      saved=exists?saved.filter(k=>k!==key):[...saved,key];
      persist();
      notice(heading(active)+' · '+(exists?t('Αφαιρέθηκε','Removed'):t('Αποθηκεύτηκε','Saved')));
    }
    if(d.remove) {
      const position=all('[data-remove]').indexOf(b);
      saved=saved.filter(k=>k!==d.remove);
      persist();showSaved();
      (all('[data-remove]')[Math.min(position,saved.length-1)]||$('#saved .x')).focus();
    }
    if('print' in d) {
      showSaved();
      $('#saved').close();
      window.print();
      openPanel('saved');
    }
    if(d.copy)copy(b);
    if(d.ask) {
      const previous = enquirySource;
      enquirySource=d.ask;
      if(previous && previous!==d.ask)body.value='';
      const visit=d.ask==='kolonaki'||d.ask==='peristeri';
      request.value=visit?'showroom':d.ask==='general'?'info':'quote';
      if(visit)store.value=d.ask;
      draft();
      openPanel('enquire');
    }
  });
  document.addEventListener('keydown',e=>{
    if(e.key==='Escape')toast.hidden=true;
    const dir={ArrowLeft:-1,ArrowRight:1}[e.key];
    if(!dir)return;
    if(e.target.closest('.hero')){e.preventDefault();slideBy(dir)}
    if(e.target.closest('.gallery')) {
      const buttons=all('.thumbs button:not([hidden])',active);
      if(buttons.length<2)return;
      const i=buttons.findIndex(b=>b.getAttribute('aria-current')==='true');
      const next=buttons[(i+dir+buttons.length)%buttons.length];
      e.preventDefault();gallery(active,next);
      if(e.target.closest('.thumbs'))next.focus();
    }
  });
  document.addEventListener('error',e=>{
    if(!(e.target instanceof HTMLImageElement))return;
    const frame=e.target.closest('.cover,.scene,.stage');
    if(!frame||frame.classList.contains('missing'))return;
    frame.classList.add('missing');
    e.target.hidden=true;
    frame.append(el('span',t('Εικόνα σε αναμονή','Image pending')));
  },true);
  syncPalette();
  route();
})();
