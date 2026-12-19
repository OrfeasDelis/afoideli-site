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
    if (Array.isArray(ids)) saved=[...new Set(ids.map(k=>k==='yoku'?'yoku~unspecified':k).filter(resolve))];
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
    boardState();
  }
  function persist() {set(saveKey,JSON.stringify(saved));status()}
  // The product page remembers browsing choices separately from either board.
  try {
    const picks=JSON.parse(sessionStorage.getItem('afd:frame:choices')) || [];
    if(Array.isArray(picks)) for(const key of picks){
      const o=resolve(key);
      if(o) choose(o.page,o.parts);
    }
  } catch { /* Start from the marked defaults when storage is disabled. */ }
  function rememberProducts() {
    try {sessionStorage.setItem('afd:frame:choices',JSON.stringify(pages.map(p=>keyOf(p))))} catch {}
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
    updateFinish(p);
    rememberProducts();
  }

  // The category carousel responds to gestures and explicit controls only.
  const slides=all('.slide'), hero=$('.hero');
  let index=0, startTouch;
  const slideBy = amount => {
    index=(index+slides.length+amount)%slides.length;
    slides.forEach((s,i)=>{
      s.inert=i!==index;
      if(s.inert) s.setAttribute('aria-hidden','true');
      else s.removeAttribute('aria-hidden');
    });
    $('.progress span').textContent=String(index+1).padStart(2,'0');
    $('.progress i').style.setProperty('--from',index*100/slides.length+'%');
    $('#announce').textContent=heading(slides[index])+' · '+(index+1)+' / '+slides.length;
  };
  hero.addEventListener('touchstart',e=>startTouch=e.touches.length===1?e.touches[0]:null,{passive:true});
  hero.addEventListener('touchend',e=>{
    if(!startTouch)return;
    const dx=e.changedTouches[0].clientX-startTouch.clientX,dy=e.changedTouches[0].clientY-startTouch.clientY;
    if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy)*1.6) slideBy(dx<0?1:-1);
    startTouch=null;
  });
  const updateHeader = () => header.classList.toggle('solid',!!active||document.body.classList.contains('category')||scrollY>45);
  addEventListener('scroll',updateHeader,{passive:true});
  const languageLinks=()=>all('a.lang').forEach(a=>a.hash=location.hash);
  // A branch link carries the browsing context through configuration and language changes.
  const pathFor = cat => all('[data-browse]').find(n=>n.dataset.browse===cat);
  const stepFor = (cat,kind) => all('[data-kind]',pathFor(cat)||document).find(a=>a.dataset.kind===kind);
  function filter(cat,kind) {
    const nav=pathFor(cat), section=$('#collections');
    const step=nav && stepFor(cat,kind);
    const match=step?.dataset.match;
    const filterLinks=all('[data-filter]');
    const link=filterLinks.find(a=>a.dataset.filter===(nav?cat:'all'));
    for(const a of filterLinks) {
      if(a===link) a.setAttribute('aria-current','page');
      else a.removeAttribute('aria-current');
    }
    const title=$('h2',section);
    title.textContent=nav?link.textContent:title.dataset.title;
    document.body.classList.toggle('category',!!nav);
    for(const n of all('[data-browse]')) n.hidden=n!==nav;
    if(nav) {
      for(const a of all('a',nav)) {
        if(a===(step||$('a',nav))) a.setAttribute('aria-current','page');
        else a.removeAttribute('aria-current');
      }
      document.title=[step?.textContent,title.textContent,baseTitle.split(' · ')[0]].filter(Boolean).join(' · ');
    }
    for(const c of cards) {
      const id=c.dataset.card, p=getPage(id);
      c.hidden=!!nav && (cat!==c.dataset.cat || (match && id!==match));
      c.href='#'+id+(match&&!c.hidden?'/'+kind:'');
      const type=$('.type',c);
      if(!type.dataset.original)type.dataset.original=type.textContent;
      type.textContent=type.dataset.original;
      if(nav&&!c.hidden)type.textContent=match?step.textContent:all('[data-match]',nav)
        .filter(a=>a.dataset.match===id).map(a=>a.textContent).join(' · ');
      const source=$('[data-view=cover] img',p), img=$('img',c);
      const alt=match&&!c.hidden && step.dataset.index!=null ? all('input',groups(p)[0])[step.dataset.index] : null;
      c.classList.toggle('pack-shot',!!alt&&id==='itaca');
      img.src=alt?.dataset.image||source.src;
      img.alt=alt?.dataset.name||source.alt;
    }
    const visible=cards.filter(x=>!x.hidden).length;
    $('.cards',section).classList.toggle('solo',visible===1);
    $('.brief',section)?.remove();
    if(visible===1) {
      const item=cards.find(x=>!x.hidden), detail=getPage(item.dataset.card);
      const brief=el('span',text('.desc',detail),'brief');
      brief.append(el('span',t('Δείτε τη συλλογή','Explore collection'),'text-link'));
      item.append(brief);
    }
    $('#matches').textContent=visible+(visible===1?t(' συλλογή',' collection'):t(' συλλογές',' collections'));
    if(!active) {
      const rail=$('.filters');
      rail.scrollLeft=link.getBoundingClientRect().left-rail.getBoundingClientRect().left+rail.scrollLeft-42;
    }
  }
  let context='';
  function breadcrumb(p,kind,config) {
    const c=getCard(p.id).dataset.cat;
    const step=stepFor(c,kind), crumbs=$('.crumbs',p);
    all('[data-trail]',crumbs).forEach(n=>n.remove());
    context='';
    if(!step||step.dataset.match!==p.id)return;
    const link=el('a',step.textContent), separator=el('span','/');
    link.dataset.trail=separator.dataset.trail='';
    link.href=step.href;
    crumbs.lastChild.before(link,separator);
    context='/'+kind;
    if(!config && step.dataset.index!=null) {
      const input=all('input',groups(p)[0])[step.dataset.index];
      choose(p,[input.value]);
    }
  }
  for(const tab of all('[data-menu]'))tab.addEventListener('click',()=>{
    for(const b of all('[data-menu]'))b.setAttribute('aria-pressed',String(b===tab));
    for(const v of all('[data-menu-tab]'))v.hidden=v.dataset.menuTab!==tab.dataset.menu;
  });
  const brandToggle=$('[data-brand-toggle]'),brandQuery=$('#brand-query');
  function showIndex(show) {
    brandToggle.setAttribute('aria-expanded',String(show));
    $('#brand-directory').hidden=!show;
  }
  brandToggle.addEventListener('click',()=>{
    const expand=$('#brand-directory').hidden;
    showIndex(expand);
    if(expand)brandQuery.focus({preventScroll:true});
  });
  brandQuery.addEventListener('input',()=>{
    const q=normalize(brandQuery.value);
    const rows=all('.brand-row');
    for(const row of rows)row.hidden=!normalize(row.dataset.brandName).includes(q);
    const count=rows.filter(r=>!r.hidden).length;
    $('#brand-status').textContent=!q?'':count?count+' brand'+(count===1?'':'s'):t('Δεν βρέθηκε brand','No matching brands');
  });

  function route() {
    closePanels();
    toast.hidden=true;
    const [id,cat,kind]=location.hash.slice(1).split('/');
    const config=resolve(id);
    active=config?.page || getPage(id);
    document.body.classList.toggle('product',!!active);
    pages.forEach(p=>p.classList.toggle('active',p===active));
    document.title=active?heading(active)+' · '+maker(active)+' | '+baseTitle.split(' · ')[0]:baseTitle;
    if (active) {
      filter();
      if(config) choose(active,config.parts);
      breadcrumb(active,cat,config);
      paint(active,!!config||!!context);
      const related=cards.filter(c=>c.dataset.card!==active.id);
      const selected=getCard(active.id).dataset.cat;
      related.sort((a,b)=>Number(b.dataset.cat===selected)-Number(a.dataset.cat===selected));
      $('.related .cards').replaceChildren(...related.slice(0,4).map(c=>{
        const item=c.cloneNode(true);item.hidden=false;return item;
      }));
      scrollTo(0,0);
      $('h2',active).focus({preventScroll:true});
    } else {
      filter(id==='collections'?cat:null,kind);
      if(id==='brands')showIndex(true);
      let target=['brands','collections','showrooms','pairings','main','peristeri','kolonaki'].includes(id)?document.getElementById(id):null;
      if(target) target.scrollIntoView({block:'start'});
      else scrollTo(0,0);
    }
    languageLinks();
    updateHeader();
    if(pendingProduct&&id==='pairings'){
      focusRow(pendingProduct);
      pendingProduct=null;
    }
  }
  history.scrollRestoration='manual';
  addEventListener('hashchange',route);
  document.addEventListener('change',e=>{
    const input=e.target;
    if(!input.matches('.choice input')) return;
    const p=input.closest('.detail');
    if(p){
      choose(p,values(p));paint(p,true);
      if(context && ['itaca','poetica'].includes(p.id)) {
        const kind=p.id==='itaca'?(values(p)[0].includes('-floor-')?'floor':'suspended'):(values(p)[0].endsWith('-1')?'island':'linear');
        breadcrumb(p,kind,true);
      }
      history.replaceState(null,'','#'+keyOf(p)+context);
      languageLinks();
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
      const add=button(t('Προσθήκη σε σύνθεση','Add to board'),'from-saved',()=>destination(o));
      add.prepend(icons('boards'));
      row.append(link,remove,add);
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
    const topic=text('#enquiry-for');
    const subject=request.selectedOptions[0].textContent+(topic?' · '+topic:'')+(visit?' · '+store.selectedOptions[0].textContent:'');
    const included=enquirySource==='board'?lines(boardItems()):enquirySource==='list'?listText():enquirySource==='item'&&active?lines([current(active)]):'';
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
    if(id==='menu') {
      const c=active?getCard(active.id).dataset.cat:$('[data-filter][aria-current]')?.dataset.filter;
      const group=all('[data-family]').find(n=>n.dataset.family===c);
      if(group) group.open=true;
    }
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
      const topic=$('#enquiry-for');
      if(previous && (previous!==d.ask||topic.textContent!==(d.brand||'')))body.value='';
      topic.textContent=d.brand||'';
      topic.hidden=!d.brand;
      const visit=d.ask==='kolonaki'||d.ask==='peristeri';
      request.value=visit?'showroom':(d.ask==='general'||d.brand)?'info':'quote';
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
  // A board owns its product keys. Inspecting a collection never writes back to it.
  const boardKey=saveKey+':pairs';
  const boardName=i=>t('Σύνθεση ','Board ')+(i?'B':'A');
  const currentKeys=()=>boards[slot];
  const boardItems=(i=slot)=>boards[i].map(resolve);
  const position=(id,i=slot)=>boardItems(i).findIndex(o=>o.id===id);
  const countText=n=>n+(n===1?t(' προϊόν',' product'):t(' προϊόντα',' products'));
  const icons=name=>{
    const svg=$('[data-zoom-board] svg').cloneNode(true);
    $('use',svg).setAttribute('href','#i-'+name);
    return svg;
  };
  const button=(label,cls,callback)=>{
    const b=el('button',label,cls);
    b.type='button';
    b.addEventListener('click',callback);
    return b;
  };
  const productPhoto=o=>$('[data-view=cover] img',o.page).src;
  const catalogKey=id=>keyOf(getPage(id),groups(getPage(id)).map(g=>$('input[checked]',g).value));
  const palette={
    'lunaris.colour':['ivory','white','pearl'],
    'itaca.basin':['ceramic-av','ceramic-mu','ceramic-fn'],
    'itaca.cabinet':['wooden-cabinet-rn','lacquered-cabinet-ag','lacquered-cabinet-an'],
    'nostromo.finish':['matt-british-gold-pvd','matt-copper-pvd','deep-black-pvd'],
    'octo.finish':['xp21','x','x'],
    'sensiterre.colour':['cotone-rosato-mattone','cotone-rosato-mattone','rosato-amaranto-carbone'],
    'poetica.design':['scavolini-poetica-1','scavolini-poetica-2','scavolini-poetica-4'],
    'terre.finish':['transparent-glazed-terracotta','bark-brown','mineral-grey'],
    'yoku.finish':['aspen-travertino-light','walnut-canaletto-fior-di-bosco','dark-heat-treated-wood-travertino-dark']
  };
  const token=(o,g)=>o.id+'.'+g.dataset.field;
  const presetKey=(o,preset,pins)=>keyOf(o.page,groups(o.page).map((g,j)=>{
    const field=token(o,g);
    if(!palette[field]||pins.has(field))return o.parts[j];
    if(preset!==undefined)return palette[field][preset];
    const others=all('input',g).map(x=>x.value).filter(x=>x!==o.parts[j]&&x!=='unspecified');
    return others[Math.floor(Math.random()*others.length)]||o.parts[j];
  }));
  const base=['lunaris','itaca','nostromo'].map(catalogKey);
  let boards=[base,base.map(k=>presetKey(resolve(k),0,new Set()))];
  let slot=0, edit=['lunaris','lunaris'];
  let locks=[new Set(),new Set()], previous=[null,null];
  // Migrate the original four numeric lock positions to stable product and attribute names.
  try {
    const data=JSON.parse(get(boardKey));
    const valid=arr=>Array.isArray(arr)&&arr.every(k=>resolve(k))&&
      new Set(arr.map(k=>resolve(k).id)).size===arr.length;
    if(data?.boards?.length===2&&data.boards.every(valid)){
      boards=data.boards;
      slot=data.slot===1?1:0;
      const old=['lunaris.colour','itaca.basin','itaca.cabinet','nostromo.finish'];
      boards.forEach((keys,i)=>{
        const pins=Array.isArray(data.locks?.[i])?data.locks[i]:[];
        locks[i]=new Set(pins.map(x=>typeof x==='number'?old[x]:x).filter(x=>Object.hasOwn(palette,x)));
        edit[i]=position(data.edit?.[i],i)>=0?data.edit[i]:resolve(keys[0])?.id;
      });
    }
  } catch { /* Missing or invalid local data leaves the starter palettes intact. */ }
  function rememberBoards(){
    set(boardKey,JSON.stringify({boards,slot,edit,locks:locks.map(pins=>[...pins])}));
  }
  function boardState(){
    const keys=currentKeys(), empty=!keys.length, complete=!empty&&keys.every(k=>saved.includes(k));
    const save=$('[data-set]');
    $('use',save).setAttribute('href',complete?'#i-check':'#i-plus');
    save.lastChild.textContent=complete?t('Δείτε τη λίστα','View list'):t('Στη λίστα','Save to list')+' ('+keys.length+')';
    $('.mix-actions').hidden=empty;
    $('.tones').hidden=empty;
    $('[data-clear-board]').hidden=empty;
    $('[data-zoom-board]').hidden=empty;
    $('[data-board-label]').textContent=boardName(slot)+'  /  '+countText(keys.length);
    all('[data-board]').forEach((b,i)=>b.setAttribute('aria-pressed',String(i===slot)));
    const everyLocked=boardItems().every(o=>groups(o.page).every(g=>!palette[token(o,g)]||locks[slot].has(token(o,g))));
    for(const b of all('[data-preset],[data-shuffle]')) {
      const i=b.dataset.preset;
      b.disabled=everyLocked;
      if(i!=null)b.setAttribute('aria-pressed',String(!empty&&!everyLocked&&boardItems().every(o=>presetKey(o,i,locks[slot])===o.key)));
    }
  }
  const doorPhotos={
    'scavolini-poetica-1':'poetica-frame-door-pecan-ash.jpg',
    'scavolini-poetica-2':'poetica-frame-door-rice-ash.jpg',
    'scavolini-poetica-4':'poetica-frame-door-iron-grey-ash.jpg'
  };
  function samplesFor(o){
    const sample=(n,shape,src=o.src)=>({id:o.id,src,shape,title:o.title+' · '+o.labels[n],field:n});
    const swatch=n=>option(groups(o.page)[n],o.parts[n]).dataset.image;
    if(o.id==='itaca')return [sample(1,'basin',swatch(1)),sample(2,'wood',swatch(2))];
    if(o.id==='nostromo')return [sample(0,'metal',swatch(0))];
    if(o.id==='poetica')return [sample(0,'door',doorPhotos[o.parts[0]])];
    if(o.id==='lunaris')return [sample(0,'stone')];
    if(o.id==='octo'||o.id==='sensiterre')return [sample(0,'object')];
    return [sample(0,'room')];
  }
  function arrange(canvas,i,interactive=false){
    canvas.replaceChildren();
    const samples=boardItems(i).flatMap(samplesFor);
    const count=samples.length;
    canvas.dataset.size=count;
    if(!count) {
      canvas.append(el('span',t('Κενή σύνθεση','Empty board'),'empty-art'));
      return;
    }
    const sequence=['stone','basin','wood','metal'];
    const classic=count===4&&sequence.every(shape=>samples.some(s=>s.shape===shape));
    if(classic)samples.sort((a,b)=>sequence.indexOf(a.shape)-sequence.indexOf(b.shape));
    canvas.classList.toggle('classic',classic);
    samples.forEach(s=>{
      const piece=el(interactive?'button':'span',null,'piece '+s.shape);
      piece.append(photo(s.src,interactive?'':s.title));
      piece.title=s.title;
      piece.dataset.sample=s.id;
      if(interactive){
        piece.setAttribute('aria-label',t('Αλλαγή','Edit')+' · '+s.title);
        piece.addEventListener('click',()=>editProduct(s.id,s.field));
      }
      canvas.append(piece);
    });
  }
  function describe(o){
    const info=el('span',null,'board-info');
    info.append(el('small',maker(o.page)),el('strong',heading(o.page)),el('span',o.labels.join(' · ')));
    return info;
  }
  const fieldLabel=g=>$('legend',g).firstChild.textContent.trim();
  function configField(o,g,j){
    const wrapper=el('div',null,'board-field');
    const id=token(o,g), title=fieldLabel(g), selected=o.parts[j];
    const available=all('input',g).filter(x=>!(id==='lunaris.size'&&o.parts[1]==='plisse'&&x.value!=='60x120'));
    const controlId='edit-'+o.id+'-'+g.dataset.field;
    const change=value=>{
      const parts=o.parts.slice();
      parts[j]=value;
      if(o.id==='lunaris'&&parts[1]==='plisse')parts[2]='60x120';
      const next=keyOf(o.page,parts);
      if(!resolve(next))return;
      boards[slot][position(o.id)]=next;
      previous[slot]=null;
      drawBoard();
      const nextControl=document.getElementById(controlId);
      ($('input:checked',nextControl)||nextControl).focus({preventScroll:true});
      announce(resolve(next).detail);
    };
    if(g.classList.contains('swatch')||o.id==='octo'||o.id==='sensiterre') {
      const group=el('fieldset',null,'board-choices');
      group.id=controlId;
      const legend=el('legend',title+' ');
      legend.append(el('span',o.labels[j]));
      group.append(legend);
      for(const x of available) {
        const label=el('label',null,'choice'+(g.classList.contains('photo')?' shape-choice':''));
        label.title=x.dataset.name;
        const radio=el('input');
        Object.assign(radio,{type:'radio',name:controlId,value:x.value,checked:x.value===selected});
        radio.setAttribute('aria-label',x.dataset.name);
        radio.addEventListener('change',()=>change(x.value));
        const face=el('span');
        face.append(photo(x.dataset.image));
        label.append(radio,face);
        group.append(label);
      }
      wrapper.append(group);
    }else{
      const label=el('label',title,'board-select'),select=el('select');
      select.id=controlId;
      for(const x of available){
        const opt=el('option',x.dataset.name);
        opt.value=x.value;
        opt.selected=x.value===selected;
        select.append(opt);
      }
      select.addEventListener('change',()=>change(select.value));
      label.append(select,icons('down'));
      wrapper.append(label);
    }
    if(palette[id]){
      const lock=button('', 'lock',()=>{
        const pins=locks[slot];
        if(pins.has(id))pins.delete(id);else pins.add(id);
        previous[slot]=null;
        refreshLock();
        rememberBoards();
        boardState();
      });
      const refreshLock=()=>{
        const fixed=locks[slot].has(id);
        lock.replaceChildren(icons(fixed?'lock':'unlock'));
        lock.setAttribute('aria-pressed',String(fixed));
        lock.title=t('Κλείδωμα στις προτάσεις','Lock when shuffling')+' · '+title;
        lock.setAttribute('aria-label',lock.title);
      };
      refreshLock();
      wrapper.append(lock);
    }
    return wrapper;
  }
  function editor(o) {
    const panel=el('div',null,'board-options');
    panel.id='options-'+o.id;
    const fields=el('div',null,'fields for-'+o.id);
    groups(o.page).forEach((g,j)=>fields.append(configField(o,g,j)));
    panel.append(fields);
    if(['terre','yoku'].includes(o.id))panel.append(el('p',t('Η φωτογραφία δείχνει τη συλλογή και παραμένει ίδια σε όλα τα φινιρίσματα.','The collection photo stays the same for every finish.'),'note'));
    if(o.id==='poetica')panel.append(el('p',t('Το δείγμα δείχνει την ξύλινη πόρτα της σύνθεσης.','The sample shows the wooden door for this composition.'),'note'));
    const tools=el('div',null,'board-line');
    const view=el('a',t('Προϊόν','Product'),'text-link');
    view.href='#'+o.key;
    const swap=button(t('Αντικατάσταση','Replace'),'text-link',()=>showPicker(o.id));
    const remove=button(t('Αφαίρεση','Remove'),'text-link',()=>removeFromBoard(o.id));
    tools.append(view,swap,remove);
    panel.append(tools);
    return panel;
  }
  const announce=msg=>$('#board-status').textContent=msg;
  function drawBoard(){
    const items=$('#board-items');
    items.replaceChildren();
    arrange($('#materials'),slot,true);
    for(const o of boardItems()){
      const row=el('div',null,'board-row'), expanded=edit[slot]===o.id;
      row.dataset.product=o.id;
      const head=button('', 'board-product',()=>editProduct(expanded?'':o.id,null,o.id));
      head.setAttribute('aria-expanded',String(expanded));
      const thumbnail=photo(o.id==='itaca'||o.id==='poetica'||o.id==='octo'||o.id==='sensiterre'?o.src:productPhoto(o));
      head.append(thumbnail,describe(o),icons('down'));
      row.append(head);
      if(expanded) {
        head.setAttribute('aria-controls','options-'+o.id);
        row.append(editor(o));
      }
      items.append(row);
    }
    if(!currentKeys().length)items.append(el('p',t('Προσθέστε ένα προϊόν από τον κατάλογο ή τη λίστα σας.','Add a product from the catalogue or your saved list.'),'first-hint'));
    if(previous[slot]){
      const back=button(t('Αναίρεση','Undo'),'text-link',()=>{
        const prev=previous[slot];
        boards[slot]=prev.keys;locks[slot]=prev.pins;edit[slot]=prev.edit;
        previous[slot]=null;
        drawBoard();focusRow(edit[slot]);
      });
      const line=el('div',null,'board-undo');
      line.append(el('span',previous[slot].label),back);
      items.prepend(line);
    }
    rememberBoards();
    boardState();
  }
  function focusRow(id,field){
    const row=all('.board-row').find(r=>r.dataset.product===id);
    const head=row?$('.board-product',row):$('[data-pick]');
    head.focus({preventScroll:true});
    const mobile=matchMedia('(max-width:760px) and (min-height:561px)').matches;
    const top=$('header').offsetHeight+(mobile?$('.pairing>.composition').offsetHeight:0);
    const rect=(row||head).getBoundingClientRect();
    const available=innerHeight-top-12;
    let offset=rect.top-top-6;
    if(rect.height>available&&field!=null&&row){
      const target=all('.board-field',row)[field].getBoundingClientRect();
      if(target.bottom-rect.top>available)offset=target.top-top-12;
    }
    if(rect.top<top||rect.bottom>innerHeight-8)scrollBy(0,offset);
  }
  function editProduct(id,field,focus=id){
    edit[slot]=id;
    drawBoard();
    focusRow(focus,field);
  }
  function checkpoint(label){
    previous[slot]={keys:currentKeys().slice(),pins:new Set(locks[slot]),edit:edit[slot],label};
  }
  function removeFromBoard(id){
    checkpoint(id?heading(getPage(id))+' · '+t('Αφαιρέθηκε','Removed'):t('Η σύνθεση άδειασε','Board cleared'));
    boards[slot]=id?currentKeys().filter(k=>resolve(k).id!==id):[];
    locks[slot]=new Set([...locks[slot]].filter(pin=>id&&!pin.startsWith(id+'.')));
    edit[slot]=resolve(currentKeys()[0])?.id;
    drawBoard();
    $('.board-undo button').focus({preventScroll:true});
    $('.board-undo').scrollIntoView({block:'nearest'});
  }
  function applyPalette(index) {
    const next=boardItems().map(o=>presetKey(o,index,locks[slot]));
    if(!next.every(resolve))return;
    boards[slot]=next;
    previous[slot]=null;
    drawBoard();
    announce(boardItems().map(o=>o.title+' · '+o.labels.join(', ')).join('. '));
  }

  // Catalogue items and saved variants enter through the same validated product-key path.
  let pendingProduct;
  function putOnBoard(o,which,replace){
    slot=which;
    const at=position(replace||o.id);
    if(at>=0&&currentKeys()[at]!==o.key){
      checkpoint(t('Η σύνθεση ενημερώθηκε','Board updated'));
      if(replace)locks[slot]=new Set([...locks[slot]].filter(pin=>!pin.startsWith(replace+'.')));
      boards[slot][at]=o.key;
    }else if(at<0) {
      previous[slot]=null;
      boards[slot].push(o.key);
    }
    closePanels();
    edit[slot]=o.id;
    drawBoard();
    if(location.hash!=='#pairings'){
      pendingProduct=o.id;
      location.hash='pairings';
    }else focusRow(o.id);
    announce(o.title+' · '+boardName(slot));
  }
  function destination(o){
    const summary=el('div',null,'pick-intro');
    summary.append(photo(o.src),describe(o));
    const box=$('#destination-body');
    box.replaceChildren(summary);
    boards.forEach((keys,i)=>{
      const existing=keys[position(o.id,i)];
      const label=existing===o.key?t('Προβολή','View'):existing?t('Ενημέρωση','Update'):t('Προσθήκη','Add');
      const target=button('','destination-row',()=>putOnBoard(o,i));
      const info=el('span');
      info.append(el('strong',boardName(i)),el('small',existing?resolve(existing).labels.join(' · '):countText(keys.length)));
      target.append(info,el('span',label,'text-link'));
      box.append(target);
    });
    box.append(el('p',t('Μία εκδοχή κάθε προϊόντος ανά σύνθεση. Δοκιμάστε άλλη απόχρωση στη δεύτερη σύνθεση.','Each board holds one version of a product. Use the other board to try a different finish.'),'note'));
    openPanel('destination');
  }
  const query=$('#pick-query'), category=$('#pick-category');
  for(const a of all('[data-filter]:not([data-filter=all])')){
    const opt=el('option',a.textContent);
    opt.value=a.dataset.filter;
    category.append(opt);
  }
  let replacing, fromSaved=false;
  function showPicker(replace){
    replacing=replace;
    fromSaved=false;
    category.value=query.value='';
    $('#board-picker-title').textContent=(replace?t('Αντικατάσταση','Replace')+' · '+heading(getPage(replace)):t('Προσθήκη προϊόντος','Add product'))+' / '+boardName(slot);
    refreshPicker();
    openPanel('board-picker');
  }
  function refreshPicker(){
    const results=$('#pick-results');
    results.replaceChildren();
    const q=query.value.split(/\s+/).map(normalize);
    all('[data-source]').forEach(b=>b.setAttribute('aria-pressed',String((b.dataset.source==='saved')===fromSaved)));
    const items=fromSaved?entries():pages.map(p=>resolve(keyOf(p)));
    const ordered=items.slice().sort((a,b)=>Number(position(a.id)!==-1)-Number(position(b.id)!==-1));
    for(const o of ordered){
      const cat=getCard(o.id).dataset.cat;
      const search=normalize([o.title,maker(o.page),text('.desc',o.page),o.detail,all('[data-filter]').find(a=>a.dataset.filter===cat)?.textContent].join(' '));
      if((category.value&&cat!==category.value)||!q.every(w=>search.includes(w)))continue;
      const old=currentKeys()[position(o.id)];
      if(replacing&&old)continue;
      const update=fromSaved&&old&&old!==o.key;
      const line=button('', 'pick-row',()=>{
        if(old&&!update){$('#board-picker').close();editProduct(o.id)}
        else putOnBoard(o,slot,replacing);
      });
      const shown=old&&!update?resolve(old):o;
      const media=photo(fromSaved?shown.src:productPhoto(o));
      const action=old&&!update?t('Στη σύνθεση','On board'):update?t('Ενημέρωση','Update'):
        replacing?t('Αλλαγή','Replace'):t('Προσθήκη','Add');
      line.dataset.pickItem=o.id;
      const mark=el('span',null,'pick-mark');
      mark.append(icons(old&&!update?'check':replacing||update?'swap':'plus'),el('small',action));
      line.append(media,describe(shown),mark);
      results.append(line);
    }
    const empty=fromSaved&&!saved.length?t('Η λίστα σας είναι άδεια.','Your saved list is empty.'):t('Δεν βρέθηκαν διαθέσιμα προϊόντα.','No matching products.');
    $('#pick-message').textContent=results.childElementCount?'':empty;
  }
  query.addEventListener('input',refreshPicker);
  category.addEventListener('change',refreshPicker);
  all('[data-source]').forEach(b=>b.addEventListener('click',()=>{
    fromSaved=b.dataset.source==='saved';refreshPicker();
  }));
  function comparePairs(){
    const target=$('.comparisons');
    target.replaceChildren();
    boards.forEach((keys,i)=>{
      const col=el('section'), art=el('div',null,'composition'), samples=el('div',null,'materials');
      arrange(samples,i);
      art.append(samples);
      const dl=el('dl');
      for(const o of boardItems(i)){
        const row=el('div');
        row.append(el('dt',maker(o.page)+' · '+heading(o.page)),el('dd',o.labels.join(' · ')));
        dl.append(row);
      }
      const choose=button(t('Επιλογή ','Choose ')+(i?'B':'A'),'btn'+(slot===i?' dark':''),()=>{
        $('#compare').close();
        selectBoard(i);
        $('[data-board="'+i+'"]').focus({preventScroll:true});
        $('#pairings').scrollIntoView();
      });
      col.append(el('h3',boardName(i)),art,dl,choose);
      target.append(col);
    });
    openPanel('compare');
  }
  function selectBoard(i){
    slot=i;
    drawBoard();
    announce(boardName(i)+' · '+countText(currentKeys().length));
  }
  all('[data-board]').forEach((b,i)=>b.addEventListener('click',()=>selectBoard(i)));
  all('[data-preset]').forEach((b,i)=>b.addEventListener('click',()=>applyPalette(i)));
  all('[data-destination]').forEach(b=>b.addEventListener('click',()=>destination(current(b.closest('.detail')))));
  $('[data-pick]').addEventListener('click',()=>showPicker());
  $('[data-clear-board]').addEventListener('click',()=>removeFromBoard());
  $('[data-compare]').addEventListener('click',comparePairs);
  $('[data-shuffle]').addEventListener('click',()=>applyPalette());
  $('[data-zoom-board]').addEventListener('click',()=>{
    $('#board-large-title').textContent=boardName(slot);
    arrange($('#board-large .materials'),slot);
    openPanel('board-large');
  });
  $('[data-set]').addEventListener('click',()=>{
    saved=[...new Set([...saved,...currentKeys()])];
    persist();
    openPanel('saved');
  });
  drawBoard();


  // Room photographs are independent from the product image and selected finish.
  for (const section of all('.rooms')) {
    const thumbs = all('.room-thumb', section);
    const viewer = $('.room-viewer', section);
    const frame = $('.room-frame', viewer);
    const pic = $('img', frame);
    let at = 0, touch;
    function showRoom(index) {
      at = (index + thumbs.length) % thumbs.length;
      const thumb = thumbs[at], source = $('img', thumb);
      pic.src = source.src;
      pic.alt = source.alt;
      $('.room-counter', viewer).textContent = (at + 1) + ' / ' + thumbs.length;
      $('.room-controls p', viewer).textContent = text('.sr', thumb);
    }
    thumbs.forEach((button, i) => button.addEventListener('click', () => {
      button.focus({preventScroll:true});
      showRoom(i);
      openPanel(viewer.id);
    }));
    for (const b of all('[data-step]', viewer)) {
      b.addEventListener('click', () => showRoom(at + Number(b.dataset.step)));
    }
    section.addEventListener('keydown', e => {
      if (!['ArrowLeft','ArrowRight','Home','End'].includes(e.key) || e.altKey || e.ctrlKey || e.metaKey) return;
      e.stopPropagation();
      e.preventDefault();
      const from = viewer.open ? at : thumbs.indexOf(e.target.closest('.room-thumb'));
      const to = e.key === 'Home' ? 0 : e.key === 'End' ? thumbs.length - 1 :
        (from + (e.key === 'ArrowLeft' ? -1 : 1) + thumbs.length) % thumbs.length;
      if (viewer.open) showRoom(to);
      else thumbs[to].focus();
    });
    frame.addEventListener('touchstart', e => {
      touch = e.touches.length === 1 ? e.touches[0] : null;
    }, {passive:true});
    frame.addEventListener('touchend', e => {
      if (!touch) return;
      const dx = e.changedTouches[0].clientX - touch.clientX;
      const dy = e.changedTouches[0].clientY - touch.clientY;
      touch = null;
      if (Math.abs(dx) > 42 && Math.abs(dx) > Math.abs(dy) * 1.5) showRoom(at + (dx < 0 ? 1 : -1));
    }, {passive:true});
    frame.addEventListener('touchcancel', () => { touch = null }, {passive:true});
  }

  // The product's radios remain the only source of finish, code and image state.
  function updateFinish(p) {
    const trigger = $('[data-open-finishes]', p);
    if (!trigger) return;
    const selected = $('[data-field="finish"] input:checked', p);
    $('.finish-name', trigger).textContent = selected.dataset.name;
    $('img', trigger).src = selected.dataset.image;
  }

  function browseFinishes(trigger) {
    const p = trigger.closest('.detail');
    const field = $('[data-field="finish"]', p);
    const dialog = $('#finishes');
    const panel = $('.finish-panel', dialog);
    const tools = el('div', null, 'finish-tools');
    const caption = el('p', maker(p) + ' · ' + current(p).title, 'finish-product');
    const bar = el('label', null, 'searchbar');
    const query = el('input');
    const filters = el('div', null, 'finish-filters');
    const list = el('div', null, 'finish-list');
    const count = el('p', null, 'finish-count sr');
    const clear = el('button', t('Επαναφορά', 'Clear filters'), 'text-link');
    const icon = id => {
      const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      const use = document.createElementNS(svg.namespaceURI, 'use');
      svg.setAttribute('class', 'icon');
      svg.setAttribute('aria-hidden', 'true');
      use.setAttribute('href', '#i-' + id);
      svg.append(use);
      return svg;
    };
    list.id = 'finish-results';
    query.type = 'search';
    query.id = 'finish-query';
    query.autocomplete = 'off';
    query.placeholder = t('Όνομα ή κωδικός', 'Finish name or code');
    query.setAttribute('aria-label', query.placeholder);
    query.setAttribute('aria-controls', list.id);
    bar.append(icon('search'), query);
    filters.setAttribute('role', 'group');
    filters.setAttribute('aria-label', t('Φίλτρα φινιρισμάτων', 'Finish filters'));
    count.setAttribute('role', 'status');
    clear.type = 'button';
    tools.append(bar, filters);
    panel.replaceChildren(caption, tools, count, clear, list);

    const entries = all('input[type="radio"]:not(:disabled)', field).map(input => {
      const { name, code, image } = input.dataset;
      const item = el('button', null, 'finish-option');
      const media = el('span', null, 'finish-media');
      const label = el('span', null, 'finish-copy');
      const hasPhoto = field.classList.contains('photo') ||
        (p.id === 'nostromo' && ['chrome', 'matt-gun-metal-pvd'].includes(input.value));
      const reference = [code, !hasPhoto && t('Μόνο δείγμα', 'Sample only')].filter(Boolean).join(' · ');
      const img = new Image();
      img.loading = 'lazy';
      img.alt = '';
      img.src = image;
      media.classList.toggle('finish-photo', field.classList.contains('photo'));
      media.append(img);
      label.append(el('span', name), el('small', reference));
      item.type = 'button';
      item.dataset.finishValue = input.value;
      item.setAttribute('aria-pressed', String(input.checked));
      item.append(media, label, icon('check'));
      item.addEventListener('click', () => {
        dialog.close();
        input.checked = true;
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
      list.append(item);
      return { item, pvd: /\bPVD\b/i.test(name), photo: hasPhoto,
        index: normalize([name, code, input.value].join(' ')) };
    });

    let mode = 'all';
    function refresh() {
      const terms = query.value.trim().split(/\s+/).map(normalize);
      let visible = 0;
      for (const entry of entries) {
        const match = (mode === 'all' || entry[mode]) && terms.every(term => entry.index.includes(term));
        entry.item.hidden = !match;
        if (match) visible++;
      }
      for (const b of filters.children) b.setAttribute('aria-pressed', String(b.dataset.finishFilter === mode));
      count.classList.toggle('sr', visible > 0);
      count.textContent = visible
        ? t('Αποτελέσματα', 'Results') + ' (' + visible + ')'
        : t('Δεν βρέθηκε φινίρισμα.', 'No matching finishes.');
      clear.hidden = visible > 0;
      dialog.scrollTop = 0;
    }
    const modes = [
      ['all', t('Όλα', 'All')],
      ['pvd', 'PVD'],
      ['photo', t('Με φωτογραφία', 'Tap photos')]
    ];
    for (const [key, title] of modes) {
      const n = key === 'all' ? entries.length : entries.filter(e => e[key]).length;
      if (!n || (key !== 'all' && n === entries.length)) continue;
      const button = el('button', title + ' (' + n + ')');
      button.type = 'button';
      button.dataset.finishFilter = key;
      button.setAttribute('aria-controls', list.id);
      button.addEventListener('click', () => { mode = key; refresh(); });
      filters.append(button);
    }
    filters.hidden = filters.childElementCount < 2;
    clear.addEventListener('click', () => {
      mode = 'all';
      query.value = '';
      refresh();
      query.focus();
    });
    query.addEventListener('input', refresh);
    query.addEventListener('keydown', e => {
      if (e.key === 'Escape' && query.value) {
        e.preventDefault();
        query.value = '';
        refresh();
      }
      if (e.key !== 'Enter' && e.key !== 'ArrowDown') return;
      e.preventDefault();
      const first = $('.finish-option:not([hidden])', list);
      if (e.key === 'Enter') first?.click();
      else first?.focus();
    });
    refresh();
    openPanel('finishes');
  }
  for (const trigger of all('[data-open-finishes]')) {
    trigger.addEventListener('click', () => browseFinishes(trigger));
  }

  rememberProducts();
  route();
})();
