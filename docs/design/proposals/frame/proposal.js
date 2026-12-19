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
  const heading = p => p.options ? p.title : text('h2',p);
  const maker = p => p.brand || text('.kicker',getCard(p.id));
  const photo = (url,alt='') => Object.assign(new Image(), {src:url,alt});
  const header = $('header'), toast = $('#toast');
  const baseTitle = document.title;
  let active, noticeTimer, enquirySource;
  const closePanels = () => all('dialog[open]').forEach(x=>x.close());

  // Read only recognised option values. Links and saved entries carry no HTML or external URLs.
  const groups = p => p.options ? [] : all('[data-field]',p);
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
  const updateHeader = () => header.classList.toggle('solid',!!active||document.body.matches('.category,.brand-page,.mood-page')||scrollY>45);
  addEventListener('scroll',updateHeader,{passive:true});
  const languageLinks=()=>all('a.lang').forEach(a=>a.hash=location.hash);
  // A branch link carries the browsing context through configuration and language changes.
  const pathFor = cat => all('[data-browse]').find(n=>n.dataset.browse===cat);
  const stepFor = (cat,kind) => all('[data-kind]',pathFor(cat)||document).find(a=>a.dataset.kind===kind);
  function filter(cat,kind) {
    const nav=pathFor(cat), section=$('#collections');
    $('#categories').hidden=!!nav;
    section.hidden=!nav;
    $('#feel').hidden=true;
    all('.cover .material-image',section).forEach(n=>n.remove());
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
    if(nav&&!active) {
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
    if(kind?.startsWith('brand-')){
      const path='brands/'+kind.slice(6);
      if(brandPages.has(path)){
        const link=el('a',text('h1',brandPages.get(path).content)),separator=el('span','/');
        link.dataset.trail=separator.dataset.trail='';
        link.href='#'+path;
        crumbs.lastChild.before(link,separator);
        context='/'+kind;
        return;
      }
    }
    if(kind?.startsWith('feel-')){
      const look=all('#feel [data-look]').find(a=>a.dataset.look===kind.slice(5));
      if(look){
        const link=el('a',look.textContent),separator=el('span','/');
        link.dataset.trail=separator.dataset.trail='';
        link.href=look.href;
        crumbs.lastChild.before(link,separator);
        context='/'+kind;
        return;
      }
    }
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
  for(const tab of all('[data-menu]'))tab.addEventListener('click',()=>selectMenu(tab.dataset.menu));
  // A single accessible list, with one visual repeat on either side for continuous scrolling.
  function rollingBrands(){
    const rail=$('.ribbon'), line=$('ul',rail), toggle=$('.ribbon-toggle');
    const reduced=matchMedia('(prefers-reduced-motion: reduce)');
    let paused=false, inside=false, hovering=false, touched=false, frame, last, position=0;
    let resumeAfter=0, width=0;
    const copies=[];
    for(const side of ['before','after']){
      const copy=line.cloneNode(true);
      copy.setAttribute('aria-hidden','true');
      for(const link of all('a,button',copy))link.tabIndex=-1;
      copies.push(copy);
      line[side](copy);
    }
    function sync(){
      width=line.offsetWidth;
      if(reduced.matches||!width){
        position=0;
      }else{
        position=width+(rail.scrollLeft%width+width)%width;
      }
      rail.scrollLeft=position;
    }
    function tick(now){
      if(now<resumeAfter){
        last=now;
        frame=requestAnimationFrame(tick);
        return;
      }
      if(now-last>140)position=rail.scrollLeft;
      const elapsed=Math.min(60,now-last);
      last=now;
      position+=width*elapsed/(5800*line.children.length);
      if(position>=2*width)position-=width;
      rail.scrollLeft=position;
      frame=requestAnimationFrame(tick);
    }
    function run(){
      cancelAnimationFrame(frame);
      if(!inside||paused||touched||hovering||reduced.matches||rail.matches(':focus-within')||document.hidden)return;
      last=performance.now();
      position=rail.scrollLeft;
      frame=requestAnimationFrame(tick);
    }
    function layout(){
      toggle.hidden=reduced.matches;
      for(const copy of copies)copy.hidden=reduced.matches;
      sync();
      run();
    }
    toggle.onclick=()=>{
      paused=!paused;
      toggle.dataset.paused=paused;
      toggle.title=paused?t('Συνέχιση κίνησης','Resume motion'):t('Παύση κίνησης','Pause motion');
      toggle.setAttribute('aria-label',toggle.title);
      run();
    };
    toggle.title=toggle.getAttribute('aria-label');
    rail.addEventListener('pointerenter',e=>{hovering=e.pointerType==='mouse';run()});
    rail.addEventListener('pointerleave',()=>{hovering=false;run()});
    rail.addEventListener('touchstart',()=>{touched=true;run()},{passive:true});
    function resume(){
      touched=false;
      resumeAfter=performance.now()+2200;
      run();
    }
    rail.addEventListener('touchend',resume,{passive:true});
    rail.addEventListener('touchcancel',resume,{passive:true});
    rail.addEventListener('scroll',()=>{
      if(!width||reduced.matches)return;
      if(rail.scrollLeft>=2*width||rail.scrollLeft<width-1)sync();
      if(Math.abs(rail.scrollLeft-position)>2)position=rail.scrollLeft;
    },{passive:true});
    rail.addEventListener('focusin',e=>{
      run();
      if(!reduced.matches&&line.contains(e.target))e.target.scrollIntoView({block:'nearest',inline:'nearest'});
    });
    rail.addEventListener('focusout',()=>queueMicrotask(run));
    reduced.addEventListener('change',layout);
    new ResizeObserver(layout).observe(line);
    document.addEventListener('visibilitychange',run);
    new IntersectionObserver(([entry])=>{inside=entry.isIntersecting;run()}).observe(rail);
    layout();
  }
  rollingBrands();

  // Mount only the selected directory or maker. Other photographs stay inert in templates.
  const brandContent=$('#brand-content');
  const brandPages=new Map(all('template[data-brands]').map(n=>[n.dataset.brands,n]));
  const sceneViewer=$('#brand-scene');
  const brandState=()=>new URLSearchParams(location.hash.split('?')[1]||'');
  let brandEvents;
  function showCollection(link){
    const photograph=$('img',link);
    const title=text('.maker-caption .type-body,h3',link);
    const brand=text('.maker-identity h1',brandContent);
    Object.assign($('img',sceneViewer),{src:photograph.src,alt:photograph.alt});
    $('p',sceneViewer).textContent=brand;
    $('h2',sceneViewer).textContent=title;
    $('[data-ask]',sceneViewer).dataset.brand=brand+' · '+title;
    const range=ranges.get(link.dataset.scene);
    const add=$('[data-range-board]',sceneViewer);
    add.hidden=!range;
    add.onclick=()=>destination(sampleOf(range));
    openPanel('brand-scene');
  }
  brandContent.addEventListener('click',e=>{
    const link=e.target.closest('a[data-scene]');
    if(!link||e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||e.defaultPrevented)return;
    e.preventDefault();
    e.stopPropagation();
    showCollection(link);
  });
  function brandRoute(path){
    brandEvents?.abort();
    brandContent.replaceChildren();
    const isBrands=path==='brands'||path.startsWith('brands/');
    document.body.classList.toggle('brand-page',isBrands);
    brandContent.hidden=!isBrands;
    if(!isBrands)return false;
    const key=brandPages.has(path)?path:'brands';
    const page=brandPages.get(key).content.cloneNode(true);
    brandEvents=new AbortController();
    brandContent.append(page);
    const root=brandContent.firstElementChild;
    const name=$('h1',root);
    document.title=name.textContent+' | '+baseTitle.split(' · ')[0];
    const scene=brandState().get('collection');
    if(key==='brands')brandDirectory(root,brandEvents.signal);
    else makerProfile(root,key);
    scrollTo(0,0);
    name.tabIndex=-1;
    name.focus({preventScroll:true});
    const link=scene&&all('a[data-scene]',root).find(a=>a.dataset.scene===scene);
    if(link){
      const params=brandState();
      params.delete('collection');
      history.replaceState(null,'','#'+key+(params.size?'?'+params:''));
      showCollection(link);
    }
    return true;
  }


  function brandDirectory(root,signal){
    const find = (selector) => root.querySelector(selector);
    const rows = [...find("#maker-list").children];
    const initial = find("[data-preview]");
    const stage = find(".makers-stage");
    const frame = find(".makers-frame");
    const feature = find(".makers-feature");
    const sizes = frame.querySelector("img").sizes;
    const steps = find(".makers-step");
    const views = find(".makers-views");
    const input = find("#maker-query");
    const erase = find(".makers-search button");
    const toggle = find(".makers-filter");
    const options = find(".makers-options");
    const boxes = [...options.querySelectorAll("input")];
    const chips = find(".makers-chips");
    const clear = find('[value="clear"]');
    const empty = find(".makers-empty");
    const status = find(".makers-status");
    const mobile = matchMedia("(max-width: 760px)");
    const fold = (s) => s.normalize("NFD").toLowerCase().replace(/[^\p{L}\p{N}]/gu, "");
    const name = (row) => row.querySelector(".makers-name").textContent;
    let visible = [];
    let active = initial;
    let hover;
    let pending;
    let typing = false;

    // A missing file never strands a link, leaves a broken logo or changes a card’s size.
    function missing(image) {
      if (image.matches(".makers-mark")) {
        image.nextElementSibling.classList.remove("ad-sr");
        image.remove();
      } else if (image.closest(".makers-frame, .makers-shot")) {
        image.hidden = true;
        if (!image.nextElementSibling) image.after(find("#maker-pending").content.cloneNode(true));
      }
    }
    root.addEventListener("error", (e) => { if (e.target instanceof HTMLImageElement) missing(e.target); }, true);
    for (const img of root.querySelectorAll("img")) if (img.complete && !img.naturalWidth) missing(img);

    // Commit photo, caption, wordmark and link together, even after rapid pointer movement.
    function preview(row, announce = false) {
      clearTimeout(hover);
      if (!row || row === active || stage.hidden) return;
      active.removeAttribute("data-preview");
      active = row;
      row.setAttribute("data-preview", "");
      const image = row.querySelector(".makers-shot img").cloneNode();
      image.hidden = false;
      image.sizes = sizes;
      image.loading = "eager";
      pending = image;
      const credit = row.querySelector("template").content.firstElementChild.cloneNode(true);
      function show() {
        if (pending !== image) return;
        const previous = frame.lastElementChild;
        if (previous instanceof HTMLImageElement && image.naturalWidth &&
            !matchMedia("(prefers-reduced-motion: reduce)").matches) {
          previous.alt = "";
          frame.replaceChildren(previous, image);
          const discard = () => previous.remove();
          image.addEventListener("animationend", discard, { once: true });
          image.addEventListener("animationcancel", discard, { once: true });
        } else {
          frame.replaceChildren(image);
        }
        feature.setAttribute("href", row.querySelector("a").getAttribute("href"));
        feature.querySelector(".makers-credit").replaceWith(credit);
        if (announce) find(".makers-stage [role=status]").textContent =
          name(row) + " · " + credit.querySelector(".makers-work").textContent;
      }
      image.decode().then(show, () => {
        if (pending !== image) return;
        show();
        missing(image);
      });
    }

    function step(direction) {
      const n = visible.length;
      if (n > 1) preview(visible[(visible.indexOf(active) + direction + n) % n], true);
    }
    for (const button of steps.children) button.onclick = () => step(Number(button.value));
    stage.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
        e.preventDefault();
        step(e.key === "ArrowRight" ? 1 : -1);
      }
    });
    let start;
    frame.addEventListener("pointerdown", (e) => {
      if (e.isPrimary && e.pointerType === "touch") start = e.clientX;
    });
    frame.addEventListener("pointercancel", () => { start = undefined; });
    frame.addEventListener("pointerup", (e) => {
      if (start !== undefined && Math.abs(e.clientX - start) > 40) {
        step(e.clientX < start ? 1 : -1);
        // A horizontal swipe must not also open the maker.
        const suppress = (click) => click.preventDefault();
        frame.addEventListener("click", suppress, { once: true });
        setTimeout(() => frame.removeEventListener("click", suppress), 350);
      }
      start = undefined;
    });
    for (const row of rows) {
      const link = row.querySelector("a");
      if (!link) continue;
      link.addEventListener("pointerenter", (e) => {
        if (!mobile.matches && e.pointerType === "mouse" && !stage.hidden) {
          clearTimeout(hover);
          hover = setTimeout(() => preview(row), 110);
        }
      });
      link.addEventListener("pointerleave", () => clearTimeout(hover));
      link.addEventListener("focus", () => { if (!mobile.matches) preview(row); });
    }

    // Local fragment state keeps filters out of canonical URLs. Both language links
    // use the same category IDs. A typing burst takes a single history entry.
    function state() {
      const params = new URLSearchParams();
      if (root.dataset.view === "gallery") params.set("view", "gallery");
      if (input.value) params.set("q", input.value);
      for (const box of boxes) if (box.checked) params.append("category", box.value);
      return "#brands" + (params.size ? "?" + params : "");
    }
    function update(mode = "push") {
      clearTimeout(hover);
      const gallery = root.dataset.view === "gallery";
      for (const button of views.children) button.setAttribute("aria-pressed", button.value === root.dataset.view);
      const query = fold(input.value);
      erase.hidden = !input.value;
      input.parentElement.classList.toggle("has-text", !erase.hidden);
      const picked = boxes.filter((box) => box.checked);
      let last = "";
      let count = 0;
      for (const row of rows) {
        const match = !picked.length || picked.some((box) => row.dataset.kinds.split(" ").includes(box.value));
        row.hidden = !match || !fold(name(row)).includes(query);
        if (row.hidden) continue;
        const letter = name(row)[0];
        row.querySelector(".makers-letter").textContent = last === letter ? "" : letter;
        last = letter;
        count++;
      }
      visible = rows.filter((row) => !row.hidden && row.querySelector("a"));
      stage.hidden = gallery || !visible.length;
      steps.hidden = visible.length < 2;
      if (!visible.includes(active) || (!query && !picked.length && mode === "restore")) {
        preview(visible.includes(initial) ? initial : visible[0]);
      }
      // Announce matches while filtering, leaving the directory heading and initial status clear.
      status.textContent = query || picked.length ? count + (count === 1 ? " brand" : " brands") : "";
      empty.hidden = count > 0;
      clear.disabled = !picked.length;
      toggle.querySelector("span").hidden = !picked.length;
      toggle.querySelector("span").textContent = picked.length;
      for (const old of chips.querySelectorAll("button")) old.remove();
      chips.hidden = !picked.length;
      for (const box of picked) {
        const chip = chips.querySelector("template").content.firstElementChild.cloneNode(true);
        chip.querySelector("span").textContent = box.nextElementSibling.textContent;
        chip.setAttribute("aria-label", clear.textContent + " · " + chip.textContent);
        chip.onclick = () => { box.checked = false; update(); toggle.focus({ preventScroll: true }); };
        chips.append(chip);
      }
      if (!options.hidden) popover(true);
      const hash = state();
      if (mode !== "restore" && location.hash !== hash) {
        const method = mode === "type" && typing ? "replaceState" : "pushState";
        history[method](null, "", location.pathname + location.search + hash);
      }
      languageLinks();
      typing = mode === "type";
    }

    function popover(open, focus = false) {
      toggle.setAttribute("aria-expanded", open);
      options.hidden = !open;
      if (open) {
        options.style.removeProperty("max-height");
        const rect = toggle.getBoundingClientRect();
        const above = rect.top - header.offsetHeight;
        const below = window.innerHeight - rect.bottom;
        const up = below < options.offsetHeight + 16 && above > below;
        options.classList.toggle("above", up);
        options.style.maxHeight = Math.min(430, (up ? above : below) - 16) + "px";
      } else {
        options.style.removeProperty("max-height");
        if (focus) toggle.focus();
      }
    }
    toggle.onclick = () => popover(options.hidden);
    find('[value="done"]').onclick = () => popover(false, true);
    options.onchange = () => update();
    clear.onclick = () => {
      for (const box of boxes) box.checked = false;
      update();
      find('[value="done"]').focus();
    };
    function dismiss(e) {
      if (!options.hidden && !options.contains(e.target) && !toggle.contains(e.target)) popover(false);
    }
    document.addEventListener("pointerdown", dismiss, {signal});
    document.addEventListener("focusin", dismiss, {signal});
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !options.hidden) popover(false, true);
    }, {signal});
    function reposition() { if (!options.hidden) popover(true); }
    window.addEventListener("resize", reposition, {signal});
    window.addEventListener("scroll", reposition, { passive: true, signal });

    erase.onclick = () => { input.value = ""; update(); input.focus(); };
    input.oninput = () => update("type");
    input.onblur = () => { typing = false; };
    find(".makers-empty button").onclick = () => {
      for (const box of boxes) box.checked = false;
      erase.click();
    };
    root.addEventListener("keydown", (e) => {
      const from = e.target.closest("li");
      if (e.target !== input && !from) return;
      if (e.target.closest(".makers-enquiry"))return;
      if (e.key === "Escape") {
        e.preventDefault();
        erase.click();
      } else if (e.key === "Enter" && e.target === input && !e.isComposing) {
        if (input.value.trim()) visible[0]?.querySelector("a").click();
      } else if (visible.length && ["ArrowUp", "ArrowDown"].includes(e.key)) {
        e.preventDefault();
        const i = from ? visible.indexOf(from) : e.key === "ArrowUp" ? visible.length : -1;
        const next = visible[i + (e.key === "ArrowUp" ? -1 : 1)];
        (next ? next.querySelector("a") : input).focus();
      }
    });
    for (const button of views.children) {
      button.onclick = () => { root.dataset.view = button.value; update(); };
    }

    function restore() {
      const params = brandState();
      root.dataset.view = params.get("view") === "gallery" ? "gallery" : "index";
      input.value = (params.get("q") || "").slice(0, input.maxLength);
      for (const box of boxes) box.checked = params.getAll("category").includes(box.value);
      popover(false);
      update("restore");
    }
    signal.addEventListener("abort",()=>{clearTimeout(hover);pending=null});
    views.hidden = find(".makers-tools").hidden = false;
    restore();
  }

  function makerProfile(root,key){
    const find = (selector) => root.querySelector(selector);
    const all = (selector) => [...root.querySelectorAll(selector)];

    function missing(image) {
      if (!image.closest(".maker-photo, .maker-tile") || image.hidden) return;
      image.hidden = true;
      image.after(find("template").content.cloneNode(true));
    }
    root.addEventListener("error", (e) => {
      if (e.target instanceof HTMLImageElement) missing(e.target);
    }, true);
    all("img").forEach((img) => { if (img.complete && !img.naturalWidth) missing(img); });

    const range = find(".maker-range");
    if (!range) return;
    const rows = [...range.children];
    const name = (row) => row.querySelector("h3").textContent;
    const collator = new Intl.Collator("en", { sensitivity: "base", numeric: true });
    const alphabet = rows.slice().sort((a, b) => collator.compare(name(a), name(b)));
    const fold = (s) => s.normalize("NFD").toLowerCase().replace(/[^\p{L}\p{N}]/gu, "");
    const keys = new Map(rows.map((row) => [row, fold(row.textContent)]));
    const size = 12;
    const status = find(".maker-collections [role=status]");
    const more = find(".maker-next");
    const empty = find(".maker-empty");
    const input = find(".maker-find input");
    const erase = find(".maker-find button");
    const look = find("select");
    const categories = all(".maker-categories button");
    const views = all(".maker-views button");
    const stage = find(".maker-stage");
    const slides = all(".maker-slide");
    const arrows = find(".maker-arrows");
    let kind = "";
    let view = "gallery";
    let limit = size;
    let active = 0;
    let matches = [];
    let scenes = [];

    function show(index, announce = true) {
      active = index;
      slides.forEach((slide, i) => {
        slide.hidden = i !== index;
      });
      arrows.hidden = scenes.length < 2;
      if (announce) {
        stage.dataset.changed = "";
        find(".maker-stage [role=status]").textContent = slides[index].textContent.trim();
      }
    }
    function selectScenes(index = 0) {
      scenes = slides.map((_, i) => i).filter((i) => !kind || slides[i].dataset.kind === kind);
      if (!scenes.length) scenes = slides.map((_, i) => i);
      show(scenes.includes(index) ? index : scenes[0], false);
    }
    function step(delta) {
      const current = scenes.indexOf(active);
      show(scenes[(current + delta + scenes.length) % scenes.length]);
      remember();
    }

    for (const button of arrows.children) button.addEventListener("click", () => step(Number(button.value)));
    stage.addEventListener("keydown", (e) => {
      if (e.altKey || e.ctrlKey || e.metaKey) return;
      if (e.key !== "ArrowLeft" && e.key !== "ArrowRight") return;
      e.preventDefault();
      step(e.key === "ArrowRight" ? 1 : -1);
      if (e.target.closest(".maker-slide")) slides[active].focus();
    });
    // One deliberate horizontal trackpad gesture advances one room. Leave page scrolling alone.
    let distance = 0;
    let lastWheel = 0;
    let advanced = false;
    stage.addEventListener("wheel", (e) => {
      if (scenes.length < 2 || e.ctrlKey || Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
      if (e.cancelable) e.preventDefault();
      if (e.timeStamp - lastWheel > 180) {
        distance = 0;
        advanced = false;
      }
      lastWheel = e.timeStamp;
      distance += e.deltaX * (e.deltaMode === 1 ? 16 : e.deltaMode === 2 ? stage.clientWidth : 1);
      if (!advanced && Math.abs(distance) >= 48) {
        advanced = true;
        const focused = document.activeElement.matches(".maker-slide");
        step(Math.sign(distance));
        if (focused) slides[active].focus({ preventScroll: true });
      }
    }, { passive: false });
    let start;
    stage.addEventListener("touchstart", (e) => {
      start = e.touches.length === 1 && e.target.closest(".maker-photo") ? e.touches[0] : null;
    }, { passive: true });
    stage.addEventListener("touchcancel", () => { start = null; });
    stage.addEventListener("touchend", (e) => {
      if (!start) return;
      const dx = e.changedTouches[0].clientX - start.clientX;
      const dy = e.changedTouches[0].clientY - start.clientY;
      start = null;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) {
        if (e.cancelable) e.preventDefault();
        step(dx < 0 ? 1 : -1);
      }
    }, { passive: false });

    function mark(buttons, value) {
      for (const button of buttons) {
        button.setAttribute("aria-checked", String(button.value === value));
        button.tabIndex = button.value === value ? 0 : -1;
      }
    }
    function radio(buttons, choose) {
      buttons.forEach((button, i) => {
        button.addEventListener("click", () => { choose(button.value); update(); });
        button.addEventListener("keydown", (e) => {
          if (e.altKey || e.ctrlKey || e.metaKey) return;
          const offset = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
          if (!offset) return;
          e.preventDefault();
          const next = buttons[(i + offset + buttons.length) % buttons.length];
          next.click();
          next.focus();
        });
      });
    }
    function render() {
      const query = fold(input?.value || "");
      const sorted = view === "index" ? alphabet : rows;
      if (range.dataset.view !== view) {
        range.dataset.view = view;
        if (sorted.some((row, i) => range.children[i] !== row)) range.replaceChildren(...sorted);
      }
      matches = sorted.filter((row) =>
        (!kind || row.dataset.kind === kind) &&
        (!look?.value || row.dataset.look === look.value) &&
        keys.get(row).includes(query)
      );
      const visible = new Set(matches.slice(0, view === "index" ? matches.length : limit));
      for (const row of rows) row.hidden = !visible.has(row);
      if (erase) erase.hidden = !input.value;
      if (empty) empty.hidden = matches.length > 0;
      if (more) {
        more.hidden = visible.size >= matches.length;
        more.querySelector("span").textContent = visible.size + " / " + matches.length;
      }
      mark(categories, kind);
      mark(views, view);
      status.textContent = status.dataset.label + " · " + matches.length;
    }

    // The fragment preserves filters, view, picture and batch on Back and on language changes.
    function remember() {
      const params = new URLSearchParams();
      if (kind) params.set("category", kind);
      if (look?.value) params.set("look", look.value);
      if (input?.value) params.set("q", input.value);
      if (view === "index") params.set("view", view);
      if (limit > size) params.set("show", limit);
      if (active) params.set("photo", active);
      const hash = "#" + key + (params.size ? "?" + params : "");
      const path = location.pathname + location.search + hash;
      if (location.href !== new URL(path, location.href).href) history.replaceState(history.state, "", path);
      languageLinks();
    }
    function update() {
      limit = size;
      render();
      remember();
    }
    function restore() {
      const params = brandState();
      kind = categories.find((button) => button.value === params.get("category"))?.value || "";
      view = views.length && params.get("view") === "index" ? "index" : "gallery";
      limit = Math.max(size, Math.min(rows.length, Math.floor(Number(params.get("show"))) || size));
      if (input) input.value = (params.get("q") || "").slice(0, input.maxLength);
      if (look) {
        look.value = params.get("look") || "";
        if (look.selectedIndex < 0) look.selectedIndex = 0;
      }
      selectScenes(Number(params.get("photo")));
      render();
      if (location.hash.includes("=")) remember();
    }
    radio(categories, (value) => { kind = value; selectScenes(); });
    radio(views, (value) => { view = value; });
    look?.addEventListener("change", update);
    more?.querySelector("button").addEventListener("click", () => {
      const next = matches[limit];
      limit += size;
      render();
      remember();
      next?.querySelector("a").focus();
    });
    function clearSearch() {
      input.value = "";
      input.focus();
      update();
    }
    erase?.addEventListener("click", clearSearch);
    empty?.querySelector("button").addEventListener("click", () => {
      if (look) look.value = "";
      kind = "";
      selectScenes();
      clearSearch();
    });
    input?.addEventListener("input", update);
    input?.addEventListener("keydown", (e) => {
      if (e.isComposing) return;
      if (e.key === "Escape") { e.preventDefault(); clearSearch(); }
      if (e.key === "Enter" && matches.length) matches[0].querySelector("a").click();
      if (e.key === "ArrowDown" && matches.length) {
        e.preventDefault();
        matches[0].querySelector("a").focus();
      }
    });
    range.addEventListener("keydown", (e) => {
      if (e.altKey || e.ctrlKey || e.metaKey || !["ArrowUp", "ArrowDown"].includes(e.key)) return;
      const next = matches.indexOf(e.target.closest("li")) + (e.key === "ArrowUp" ? -1 : 1);
      const target = next < 0 ? input : matches[next]?.querySelector("a");
      if (target && !target.closest("[hidden]")) { e.preventDefault(); target.focus(); }
    });
    restore();
    all(".maker-filters, .maker-views, .maker-categories").forEach((el) => { el.hidden = false; });
  }

  function route() {
    closePanels();
    toast.hidden=true;
    const path=location.hash.slice(1).split('?')[0];
    const [id,cat,kind]=path.split('/');
    const mood=id==='moodboards'||id==='pairings';
    document.body.classList.toggle('mood-page',mood);
    $('#pairings').hidden=!mood;
    const config=resolve(id);
    active=config?.page || getPage(id);
    document.body.classList.toggle('product',!!active);
    pages.forEach(p=>p.classList.toggle('active',p===active));
    document.title=active?heading(active)+' · '+maker(active)+' | '+baseTitle.split(' · ')[0]:baseTitle;
    if(brandRoute(path)){
      filter();
    }else if(mood){
      filter();
      document.title='Moodboards | '+baseTitle.split(' · ')[0];
      scrollTo(0,0);
      $('#pair-title').focus({preventScroll:true});
    }else if (active) {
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
      if(id==='feel')filterLook(cat);
      const section=(id==='collections'||id==='feel')?($('#collections').hidden?'categories':'collections'):id;
      const target=['partners','categories','collections','showrooms','main','peristeri','kolonaki'].includes(section)?document.getElementById(section):null;
      if(target) target.scrollIntoView({block:'start'});
      else scrollTo(0,0);
    }
    if(Number.isFinite(history.state?.brandReturn)){
      scrollTo(0,history.state.brandReturn);
      history.replaceState(null,'');
    }
    languageLinks();
    updateHeader();
    if(pendingProduct&&mood){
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
      if(context && !/^\/(feel|brand)-/.test(context) && ['itaca','poetica'].includes(p.id)) {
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
    const included=enquirySource==='board'?lines(productKeys().map(resolve)):enquirySource==='list'?listText():enquirySource==='item'&&active?lines([current(active)]):'';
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
      const info=[p.id,heading(p),maker(p),$('.type',c).dataset.original,text('.desc',p),text('dl',p),p.id==='nostromo'?'E904WF':'' ];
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
      names.append(el('span',maker(p)),el('b',heading(p)),el('small',found||$('.type',c).dataset.original));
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
    if(id==='menu'){
      selectMenu(location.hash.startsWith('#feel/')||location.hash.includes('/feel-')?'feel':'categories');
      $('.menu-links details').open=false;
    }
    panel.showModal();
    panel.scrollTop=0;
    if(id==='search')search.focus();
  }
  document.addEventListener('click',e=>{
    const a=e.target.closest('a[href^="#"]');
    if(a && !e.ctrlKey && !e.metaKey && !e.shiftKey){
      closePanels();
      if(a.hash!==location.hash && a.closest('#partners,#brand-content')){
        history.replaceState({...history.state,brandReturn:scrollY},'');
      }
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
  // Brand pages are the source of membership. A sample manifest enriches a range,
  // but a new range does not need a manifest entry or a standalone product page.
  const ranges=new Map();
  const familyNames=new Map(all('input[type="checkbox"]',brandPages.get('brands').content)
    .map(input=>[input.value,input.parentElement.textContent.trim()]));
  const photoLabel=t('Φωτογραφία συλλογής','Collection photo');
  const media=JSON.parse($('#material-finishes').textContent);
  const stores=new Map();
  for(const [path,template] of brandPages){
    if(path==='brands')continue;
    const root=template.content, brand=text('h1',root);
    for(const a of all('a[data-scene],a[href*="/brand-"]',root)){
      const id=a.dataset.scene||a.getAttribute('href').slice(1).split('/')[0];
      const kind=a.closest('[data-kind]')?.dataset.kind;
      if(!id||!kind)continue;
      stores.set(id,{brand,kind});
      if(!a.dataset.scene)continue;
      // Prefer the collection grid to the duplicate in the photographic carousel.
      if(ranges.has(id)&&!a.closest('li'))continue;
      const title=text('.maker-caption .type-body,h3',a);
      const img=$('img',a), cover=img.getAttribute('src');
      const thumb=img.getAttribute('srcset')?.split(' ')[0]||cover;
      const options=(media[id]||[]).map(([key,name,src,shape='swatch'])=>({key,name,src,shape}));
      options.push({key:'@scene',name:photoLabel,src:cover,shape:'room'});
      ranges.set(id,{id,brand,title,kind,look:a.closest('[data-look]')?.dataset.look,
        href:a.getAttribute('href'),thumb,cover,options});
    }
  }
  function sampleOf(range,finish=range.options[0]){
    return {key:['range',range.id,finish.key].join('~'),id:range.id,page:range,
      range,finish,src:finish.src,parts:[finish.key]};
  }
  function boardResolve(key){
    if(typeof key!=='string')return;
    if(!key.startsWith('range~'))return resolve(key);
    const [,id,choice,...extra]=key.split('~');
    const range=ranges.get(id);
    if(!range||extra.length)return;
    const finish=range.options.find(x=>x.key===choice);
    if(finish)return sampleOf(range,finish);
  }
  // An unavailable supplier image is never presented as a verified finish.
  const unavailable=new Set();
  function sampleImage(o,mode='board'){
    const {range,finish}=o, img=new Image();
    img.alt='';
    img.decoding='async';
    if(mode==='picker')img.loading='lazy';
    const isRoom=finish.shape==='room';
    const cover=mode==='picker'?range.thumb:range.cover;
    const fallback=()=>{
      unavailable.add(finish.src);
      if(mode==='chip'){
        img.replaceWith(el('span',finish.name,'chip-name'));
      }else{
        img.className='scene-fallback';
        img.src=cover;
        img.alt=photoLabel;
        const box=img.parentElement;
        if(box&&!$('.fallback-caption',box))box.append(el('small',photoLabel,'fallback-caption'));
      }
    };
    if(isRoom)img.src=cover;
    else if(unavailable.has(finish.src))queueMicrotask(fallback);
    else{
      img.addEventListener('error',fallback,{once:true});
      img.src=finish.src;
    }
    return img;
  }
  function rangeEditor(o,wide){
    const wrapper=el('div',null,'board-field range-field');
    if(o.range.options.length===1){
      wrapper.append(el('p',t('Η συλλογή είναι διαθέσιμη ως φωτογραφία.','This collection is available as a photo.'),'note'));
      return wrapper;
    }
    const group=el('fieldset',null,'board-choices');
    group.id=(wide?'wide':'edit')+'-sample-'+o.row.id;
    const legend=el('legend',t('Δείγμα ','Sample '));
    legend.append(el('span',o.finish.name));
    group.append(legend);
    for(const choice of o.range.options){
      const label=el('label',null,'choice '+choice.shape);
      label.title=choice.name;
      const input=el('input');
      Object.assign(input,{type:'radio',name:group.id,value:choice.key,checked:choice===o.finish});
      input.setAttribute('aria-label',choice.name);
      const next=sampleOf(o.range,choice);
      input.addEventListener('change',()=>{
        checkpoint();
        o.row.key=next.key;
        focusProduct(o.row,0);
        drawBoard();
        $('input:checked',document.getElementById(group.id)).focus({preventScroll:true});
        announce(o.range.title+' · '+choice.name);
      });
      const face=el('span');
      face.append(sampleImage(next,'chip'));
      label.append(input,face);
      group.append(label);
    }
    wrapper.append(group);
    return wrapper;
  }

  const boardKey=saveKey+':pairs';
  const boardName=i=>t('Σύνθεση ','Board ')+(i?'B':'A');
  const countText=n=>n+(n===1?t(' υλικό',' material'):t(' υλικά',' materials'));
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
  const presetKey=(o,preset,pins)=>o.range?o.key:keyOf(o.page,groups(o.page).map((g,j)=>{
    const field=token(o,g);
    if(!palette[field]||pins.has(field))return o.parts[j];
    if(preset!==undefined)return palette[field][preset];
    const others=all('input',g).map(x=>x.value).filter(x=>x!==o.parts[j]&&x!=='unspecified');
    return others[Math.floor(Math.random()*others.length)]||o.parts[j];
  }));
  // A product instance owns its configuration and pins. Each of its samples owns a rectangle.
  // Rectangles use percentages of a square, shared by the inline, expanded and compare views.
  let serial=0, slot=0;
  const uid=()=>++serial;
  const rowFor=key=>({id:uid(),key,pins:[]});
  const board=()=>boards[slot];
  const currentKeys=()=>board().rows.map(r=>r.key);
  const productKeys=()=>[...new Set(currentKeys().filter(resolve))];
  const model=row=>({...boardResolve(row.key),row});
  const boardItems=(i=slot)=>boards[i].rows.map(model);
  const layerId=p=>p.id+'-'+p.field;
  const selected=()=>board().layers.find(p=>layerId(p)===board().selected);
  const selectedRow=()=>board().rows.find(r=>r.id===selected()?.id);
  const clamp=(n,min,max)=>Math.max(min,Math.min(max,n));
  const rect=(s,x,y,w,h=w)=>({id:s.id,field:s.field,x,y,w,h});
  const doorPhotos={
    'scavolini-poetica-1':'poetica-frame-door-pecan-ash.jpg',
    'scavolini-poetica-2':'poetica-frame-door-rice-ash.jpg',
    'scavolini-poetica-4':'poetica-frame-door-iron-grey-ash.jpg'
  };
  const isTap=o=>o.id==='nostromo'||o.id==='octo'||o.finish?.shape==='tap'||
    (o.id==='zucchetti-veloce'&&o.finish?.shape==='round');
  const illustrative=o=>isTap(o)&&['nostromo','zucchetti-veloce'].includes(o.id)&&o.parts[0]!=='chrome';
  const tapNotice=t('Ενδεικτική απεικόνιση με το δείγμα του κατασκευαστή.','Illustration using the manufacturer’s finish sample.');
  // The board shows finishes. Keep the underlying product key intact for product pages and saved specifications.
  const visibleField=g=>!['size','model'].includes(g.dataset.field);
  function finishName(id,field,choice){
    const text=choice.dataset.name;
    if(field==='surface')return ({
      nat:t('Ματ','Matt'),kry:t('Γυαλιστερό','Polished'),plisse:'Plissè'
    })[choice.value]||text;
    if(id==='poetica')return text.replace(/^\d+\s*·\s*/,'');
    if(id==='yoku')return text.toLowerCase().replace(/\s*-\s*/g,' · ').replace(/(^| · )([a-z])/g,(_,a,b)=>a+b.toUpperCase());
    return text.replace(/\bPVD\b\s*/g,'').trim();
  }
  function finishAt(o,j){
    if(o.range)return o.finish.name;
    const g=groups(o.page)[j];
    return finishName(o.id,g.dataset.field,option(g,o.parts[j]));
  }
  function materialLabel(o){
    if(o.range)return o.finish.name;
    return groups(o.page).flatMap((g,j)=>visibleField(g)&&o.parts[j]!=='unspecified'?[finishAt(o,j)]:[]).join(' · ');
  }
  function imageFor(o){
    if(isTap(o))return tapArtwork(o);
    if(o.id==='sensiterre')return tileArtwork(o);
    if(o.id==='poetica')return photo(doorPhotos[o.parts[0]]);
    if(o.id==='itaca'){
      const pair=el('span',null,'itaca-pair');
      const swatch=j=>photo(option(groups(o.page)[j],o.parts[j]).dataset.image);
      pair.append(swatch(2),swatch(1));
      return pair;
    }
    return photo(o.src);
  }
  function preview(o,mode){
    const node=el('span',null,'material-image sample-'+o.id);
    if(o.range&&!isTap(o))node.classList.add('sample-'+o.finish.shape);
    node.append(o.range&&!isTap(o)?sampleImage(o,mode):imageFor(o));
    return node;
  }
  // These are curated combinations of options available in the eight examples.
  const looks={
    marble:{lunaris:{colour:'ocean'},yoku:{finish:'aspen-calacatta'}},
    terracotta:{sensiterre:{colour:'cotone-rosato-mattone'},terre:{finish:'transparent-glazed-terracotta'}},
    wood:{poetica:{design:'scavolini-poetica-1'},itaca:{cabinet:'wooden-cabinet-rn'},yoku:{finish:'walnut-canaletto-travertino-light'}},
    metal:{nostromo:{finish:'matt-copper-pvd'},octo:{finish:'x'}},
    light:{lunaris:{colour:'ivory'},itaca:{basin:'ceramic-tl',cabinet:'lacquered-cabinet-av'},poetica:{design:'scavolini-poetica-2'},terre:{finish:'vitreous-white'}},
    dark:{nostromo:{finish:'deep-black-pvd'},octo:{finish:'xp21'},poetica:{design:'scavolini-poetica-4'},itaca:{basin:'ceramic-cl',cabinet:'lacquered-cabinet-mu'}}
  };
  function variant(o,choices){
    const parts=groups(o.page).map((g,j)=>choices[g.dataset.field]||o.parts[j]);
    if(o.id==='lunaris'&&parts[1]==='plisse')parts[2]='60x120';
    return resolve(keyOf(o.page,parts));
  }
  function filterLook(name){
    if(!Object.hasOwn(looks,name))return;
    const nav=$('#feel'),section=$('#collections');
    const chosen=$('[data-look="'+name+'"]',nav);
    document.body.classList.add('category');
    $('#categories').hidden=true;
    section.hidden=nav.hidden=false;
    for(const a of all('[data-look]',nav)){
      if(a===chosen)a.setAttribute('aria-current','page');
      else a.removeAttribute('aria-current');
    }
    $('h2',section).textContent=chosen.textContent;
    document.title=chosen.textContent+' | '+baseTitle.split(' · ')[0];
    let count=0;
    for(const c of cards){
      const id=c.dataset.card, choice=looks[name][id];
      c.hidden=!choice;
      if(!choice)continue;
      const o=variant(resolve(catalogKey(id)),choice);
      c.href='#'+o.key+'/feel-'+name;
      $('.type',c).textContent=materialLabel(o);
      const thumb=preview(o);
      if(illustrative(o))thumb.append(el('small',t('Ενδεικτική απεικόνιση','Illustration')));
      if(['yoku','terre'].includes(o.id))thumb.append(el('small',t('Φωτογραφία συλλογής','Collection photo')));
      $('.cover',c).append(thumb);
      count++;
    }
    $('#matches').textContent=countText(count);
  }
  function selectMenu(value){
    for(const b of all('[data-menu]'))b.setAttribute('aria-pressed',String(b.dataset.menu===value));
    for(const v of all('[data-menu-tab]'))v.hidden=v.dataset.menuTab!==value;
  }


  function samplesFor(o){
    const sample=(field,shape,src=o.src)=>({id:o.row.id,field,shape,src,o,title:heading(o.page)+' · '+finishAt(o,field)});
    if(o.range)return [sample(0,isTap(o)?'tap':({detail:'room',swatch:'stone',round:'basin',product:'product-shot',room:'room'})[o.finish.shape])];
    const swatch=n=>option(groups(o.page)[n],o.parts[n]).dataset.image;
    if(o.id==='itaca')return [sample(1,'basin',swatch(1)),sample(2,'wood',swatch(2))];
    if(isTap(o))return [sample(0,'tap')];
    if(o.id==='poetica')return [sample(0,'door',doorPhotos[o.parts[0]])];
    if(o.id==='lunaris')return [sample(0,'stone')];
    return [sample(0,o.id==='sensiterre'?'object':'room')];
  }
  const samples=b=>b.rows.flatMap(row=>samplesFor(model(row)));
  function layout(b,starter=false){
    const all=samples(b), n=all.length;
    const find=shape=>all.find(s=>s.shape===shape);
    if(starter&&n===4&&['stone','wood','basin','tap'].every(find)){
      return [rect(find('stone'),6,8,51,80),rect(find('wood'),51,25,34,55),
        rect(find('basin'),32,53,33),rect(find('tap'),48,4,48)];
    }
    const cols=Math.ceil(Math.sqrt(n)), rows=Math.ceil(n/cols), cell=96/cols;
    return all.map((s,i)=>{
      const col=i%cols,row=Math.floor(i/cols);
      const left=Math.min(cols,n-row*cols);
      const side=Math.min(68,cell*(s.shape==='basin'?.72:.89));
      return rect(s,50+(col-(left-1)/2)*cell-side/2,50+(row-(rows-1)/2)*cell-side/2,side);
    });
  }
  function newBoard(keys){
    const rows=keys.map(rowFor), b={rows,edit:rows[0]?.id||0,selected:null};
    b.layers=layout(b,true);
    return b;
  }
  const base=['lunaris','itaca','nostromo'].map(catalogKey);
  let boards=[newBoard(base),newBoard(base.map(k=>presetKey(resolve(k),0,new Set())))];
  const historyStack=[{past:[],future:[]},{past:[],future:[]}];
  const checkpoint=()=>{
    const h=historyStack[slot];
    h.past.push(structuredClone(board()));
    if(h.past.length>50)h.past.shift();
    h.future=[];
  };
  function travel(direction){
    const {past,future}=historyStack[slot], undo=direction==='undo';
    const from=undo?past:future;
    if(!from.length)return;
    (undo?future:past).push(board());
    boards[slot]=from.pop();
    drawBoard();
  }
  function restore(b,i,data){
    // v1 and v2 used product IDs and shared locks. Preserve those boards on first open.
    if(Array.isArray(b)){
      if(!b.every(k=>resolve(k)))throw Error();
      const next=newBoard(b);
      const old=['lunaris.colour','itaca.basin','itaca.cabinet','nostromo.finish'];
      const pins=(data.locks?.[i]||[]).map(x=>typeof x==='number'?old[x]:x);
      next.rows.forEach(row=>{
        const product=resolve(row.key).id;
        row.pins=pins.filter(pin=>Object.hasOwn(palette,pin)&&pin.startsWith(product+'.'));
        if(product===data.edit?.[i])next.edit=row.id;
      });
      return next;
    }
    // Retired ranges must not invalidate an otherwise usable pair of boards.
    const retired=new Set(b.rows.filter(r=>typeof r.key==='string'&&r.key.startsWith('range~')&&!boardResolve(r.key)).map(r=>r.id));
    const rows=b.rows.filter(r=>!retired.has(r.id)).map(r=>{
      if(!Number.isSafeInteger(r.id)||r.id<=0||r.id>1e9||!boardResolve(r.key))throw Error();
      serial=Math.max(serial,r.id);
      return {id:r.id,key:r.key,pins:r.pins.filter(p=>Object.hasOwn(palette,p))};
    });
    const next={rows,selected:null,edit:rows.find(r=>r.id===b.edit)?.id||0};
    const expected=new Set(samples(next).map(layerId));
    if(new Set(rows.map(r=>r.id)).size!==rows.length)throw Error();
    next.layers=b.layers.filter(p=>!retired.has(p.id)).map(({id,field,x,y,w,h})=>{
      if(!Number.isInteger(id)||!Number.isInteger(field)||!expected.delete(layerId({id,field}))||
        ![x,y,w,h].every(Number.isFinite)||x<0||y<0||w<1||h<1||x+w>100.01||y+h>100.01)throw Error();
      return {id,field,x,y,w,h};
    });
    if(expected.size)throw Error();
    next.selected=next.layers.some(l=>layerId(l)===b.selected)?b.selected:null;
    return next;
  }
  try{
    const data=JSON.parse(get(boardKey));
    if(data?.boards?.length===2){
      boards=data.boards.map((b,i)=>restore(b,i,data));
      slot=data.slot===1?1:0;
    }
  }catch{ /* Invalid local data leaves the starter palettes intact. */ }
  function rememberBoards(){
    set(boardKey,JSON.stringify({boards,slot}));
  }
  // Score a few open spaces instead of rearranging the visitor's work when adding a product.
  function addSamples(row,after){
    for(const s of samplesFor(model(row))){
      const layers=board().layers;
      const copy=layers.find(l=>l.id===after&&l.field===s.field);
      const n=layers.length;
      const side=n===0?62:n<4?43:n<8?34:27;
      let p;
      if(copy){
        const {x,y}=copy, k=Math.min(1,78/Math.max(copy.w,copy.h));
        const w=copy.w*k,h=copy.h*k;
        const offset=(v,size)=>clamp(v+(v+size>80?-1:1)*size*.38,0,100-size);
        p=rect(s,offset(x,w),offset(y,h),w,h);
      }else{
        let min=Infinity;
        for(let i=0;i<6;i++)for(let j=0;j<6;j++){
          const x=3+(94-side)*i/5,y=3+(94-side)*j/5;
          const overlap=(a,b,len)=>Math.max(0,Math.min(a+side,b+len)-Math.max(a,b));
          let score=Math.hypot(x+side/2-50,y+side/2-50);
          for(const l of layers)score+=overlap(x,l.x,l.w)*overlap(y,l.y,l.h);
          if(score<min){min=score;p=rect(s,x,y,side)}
        }
        if(!n)p=rect(s,19,19,62);
      }
      layers.push(p);
    }
  }
  function selectLayer(p){
    board().selected=p?layerId(p):null;
    if(p)board().edit=p.id;
  }
  function focusProduct(row,which){
    const parts=board().layers.filter(p=>p.id===row.id);
    selectLayer(parts.find(p=>p.field===which)||parts[0]);
  }
  function duplicate(row){
    checkpoint();
    const copy=rowFor(row.key);
    board().rows.splice(board().rows.indexOf(row)+1,0,copy);
    addSamples(copy,row.id);
    focusProduct(copy,selected()?.field);
    drawBoard();
    if(!large.open)focusRow(copy.id);
    announce(t('Προστέθηκε αντίγραφο','Copy added')+' · '+heading(boardResolve(row.key).page));
  }
  function removeFromBoard(id){
    checkpoint();
    const b=board();
    b.rows=b.rows.filter(r=>id&&r.id!==id);
    b.layers=b.layers.filter(p=>id&&p.id!==id);
    b.selected=null;
    b.edit=b.rows[0]?.id||0;
    drawBoard();
    if(!b.rows.length&&large.open)large.close();
    if(!large.open)focusRow(b.edit);
    announce(id?t('Το προϊόν αφαιρέθηκε','Product removed'):t('Η σύνθεση άδειασε','Board cleared'));
  }
  function applyPalette(index){
    const next=boardItems().map(o=>presetKey(o,index,new Set(o.row.pins)));
    if(!next.every(boardResolve))return;
    checkpoint();
    board().rows.forEach((row,i)=>row.key=next[i]);
    drawBoard();
    announce(boardItems().map(o=>heading(o.page)+' · '+materialLabel(o)).join('. '));
  }
  function boardState(){
    const keys=productKeys(), empty=!board().rows.length, complete=!!keys.length&&keys.every(k=>saved.includes(k));
    const save=$('[data-set]');
    $('use',save).setAttribute('href',complete?'#i-check':'#i-plus');
    save.lastChild.textContent=complete?t('Δείτε τη λίστα','View list'):t('Στη λίστα','Save to list')+' ('+keys.length+')';
    $('.mix-actions').hidden=!keys.length;
    $('.tones').hidden=!keys.length;
    const scope=$('.board-scope');
    scope.hidden=!boardItems().some(o=>o.range);
    scope.textContent=keys.length
      ? t('Η λίστα και η προσφορά περιλαμβάνουν μόνο συγκεκριμένα προϊόντα. Τα δείγματα συλλογών μένουν στη σύνθεση.','Only individual products go into lists and quotes. Collection samples stay on this board.')
      : t('Τα δείγματα συλλογών αποθηκεύονται σε αυτό το πρόγραμμα περιήγησης.','Collection samples are saved in this browser.');
    $('[data-clear-board]').hidden=empty;
    $('[data-zoom-board]').hidden=empty&&!large.open;
    $('[data-board-label]').textContent=boardName(slot)+'  /  '+countText(board().rows.length);
    all('[data-board]').forEach((b,i)=>b.setAttribute('aria-pressed',String(i===slot)));
    const everyLocked=boardItems().every(o=>groups(o.page).every(g=>!palette[token(o,g)]||o.row.pins.includes(token(o,g))));
    for(const b of all('[data-preset],[data-shuffle]')) {
      const i=b.dataset.preset;
      b.disabled=everyLocked;
      if(i!=null)b.setAttribute('aria-pressed',String(!empty&&!everyLocked&&boardItems().every(o=>presetKey(o,i,new Set(o.row.pins))===o.key)));
    }
  }
  // Clip the supplied camera views to the tap outlines, including the two separate Octo handles.
  // Immutable local ids let the same model appear in several finishes and dialogs at once.
  const tapProfiles = {
    // Each path follows a particular manufacturer's white-background model photo.
    'zucchetti-veloce':{
      box:'49 58 244 244',photo:[0,0,400,400],
      cut:'M106 168L202 118L202 108L164 123L158 122V106Q158 103 166 100L202 82Q207 75 225 73L239 69L242 71V76Q253 78 253 84V118L251 127V263Q258 266 258 271V280Q255 289 228 290Q195 290 195 278V272Q196 266 202 264L202 161L141 187V195Q136 201 122 201Q105 200 106 195Z'
    },
    'fima-slide':{
      box:'-12 20 366 366',photo:[0,0,400,400],
      cut:'M209 41C209 32 292 31 292 41L293 363C292 379 214 379 214 364L211 176L115 196V204H106V210Q90 215 72 209V202L46 195L45 179Q47 175 60 173L210 141Z'
    },
    'fima-snap':{
      box:'44 34 336 336',photo:[0,0,400,400],
      cut:'M71 192Q82 170 89 159Q100 140 126 136L237 121Q245 120 246 113V75L161 85Q154 84 153 76L244 63Q245 52 280 52Q315 52 318 61V91L316 97V314Q329 318 329 327V336C323 352 246 352 233 336V325Q234 318 246 315V157L128 172Q119 171 116 180L102 207Q91 206 71 192Z'
    },

    nostromo: {
      box:'-82 0 836 836', photo:[-360,-370,1280,1280],
      cut:'M49 50C49 22 222 22 222 50V243L219 247L222 257V303L498 374Q577 396 615 491L643 565L628 575Q609 598 579 599L547 603L520 530Q501 479 460 469L222 408L223 756Q245 767 245 776C245 816 29 817 29 776Q29 770 52 756L50 257L53 248L49 243Z'
    },
    octo: {
      box:'15 -47 608 608', photo:[-310,-350,1200,1200],
      cut:[
        'M34 88C34 69 47 59 64 64L130 88L148 79C148 54 164 35 184 35C219 35 245 78 245 108C245 147 214 165 180 142L150 157Q141 161 133 158L57 130C43 124 34 107 34 88Z',
        'M81 470V433C81 355 120 265 186 231L322 159C315 128 329 98 357 98C392 98 421 139 421 173C421 219 380 234 343 197L209 269C160 296 125 369 125 433V470C125 482 81 482 81 470Z',
        'M461 249Q461 233 474 226L500 212C500 187 515 164 539 164C573 164 605 204 605 238Q605 259 595 270C617 300 597 333 571 323L482 291Q461 279 461 249Z'
      ].join('')
    }
  };
  let tapSerial=0;
  function tapArtwork(o){
    const profile=tapProfiles[o.id],clipId='tap-outline-'+(++tapSerial);
    const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
    const part=(parent,tag,attrs)=>{
      const node=document.createElementNS(svg.namespaceURI,tag);
      for(const [name,value] of Object.entries(attrs))node.setAttribute(name,value);
      parent.append(node);
      return node;
    };
    svg.setAttribute('class','tap-artwork');
    svg.setAttribute('viewBox',profile.box);
    svg.setAttribute('aria-hidden','true');
    const clip=part(part(svg,'defs',{}),'clipPath',{id:clipId});
    part(clip,'path',{d:profile.cut});
    const group=part(svg,'g',{'clip-path':'url(#'+clipId+')',style:'isolation:isolate'});
    const [x,y,width,height]=profile.photo;
    const product={x,y,width,height,href:o.range?o.range.options[0].src:o.id==='octo'?o.src:'nostromo-chrome.jpg'};
    if(illustrative(o)){
      // Illustrative finish. Use the centre of the supplier's sample as the material
      // and the chrome photograph as the source of the tap's shading and reflections.
      const href=o.range?o.src:option(groups(o.page)[0],o.parts[0]).dataset.image;
      const area=o.range?{x:-98,y:-110,width:560,height:560}:{x:-303,y:-156,width:1280,height:1280};
      part(group,'image',{href,...area});
      part(group,'image',{...product,opacity:0.54,style:'mix-blend-mode:multiply'});
      part(group,'image',{...product,opacity:0.1,style:'mix-blend-mode:screen'});
    }else part(group,'image',product);
    if(o.range){
      const onError=()=>{
        // Keep the visual reference usable if either layer fails to load.
        if(!svg.isConnected)return;
        const parent=svg.parentElement;
        if(parent.classList.contains('piece')){
          parent.classList.remove('tap');
          parent.classList.add('room');
        }
        const img=photo(o.range.cover,photoLabel);
        svg.replaceWith(img);
        parent.append(el('small',photoLabel,'fallback-caption'));
      };
      for(const img of all('image',group))img.addEventListener('error',onError,{once:true});
    }
    return svg;
  }
  // Both SensiTerre Cubo finish photos share this perimeter in the manufacturer's square frame.
  let cuboSerial=0;
  function tileArtwork(o){
    const ns='http://www.w3.org/2000/svg', id='cubo-outline-'+(++cuboSerial);
    const svg=document.createElementNS(ns,'svg');
    svg.setAttribute('class','tile-artwork');
    svg.setAttribute('viewBox','297 405 1032 836');
    svg.setAttribute('aria-hidden','true');
    const clip=document.createElementNS(ns,'clipPath'), path=document.createElementNS(ns,'path');
    clip.id=id;
    path.setAttribute('d','M309 536 507 419 710 538 914 419 1113 536 V767 L1316 884 V1112 L1116 1227 914 1110 710 1227 512 1112 V880 L309 763Z');
    clip.append(path);
    const defs=document.createElementNS(ns,'defs');
    defs.append(clip);
    const source=document.createElementNS(ns,'image');
    source.setAttribute('href',o.src);
    source.setAttribute('width','1600');
    source.setAttribute('height','1600');
    source.setAttribute('clip-path','url(#'+id+')');
    const hit=path.cloneNode();
    hit.setAttribute('class','tile-hit');
    hit.setAttribute('fill','none');
    svg.append(defs,source,hit);
    return svg;
  }

  const stage=$('#materials'), composition=stage.parentElement, large=$('#board-large');
  const frame=el('span',null,'selection-frame'), handle=el('span',null,'size-handle');
  const dock=$('.sample-dock'), inspector=$('.inspector');
  const announce=msg=>$('#board-status').textContent=msg;
  const control=name=>$('[data-canvas="'+name+'"]');
  const label=b=>b.getAttribute('aria-label');
  const setLabel=(b,txt)=>{b.title=txt;b.setAttribute('aria-label',txt)};
  handle.title=t('Σύρετε για αλλαγή μεγέθους','Drag to resize');
  frame.setAttribute('aria-hidden','true');
  frame.append(handle);
  function paintBox(node,p){
    Object.assign(node.style,{left:p.x+'%',top:p.y+'%',width:p.w+'%',height:p.h+'%'});
  }
  function arrange(canvas,i,interactive=false){
    canvas.replaceChildren();
    const b=boards[i], map=new Map(samples(b).map(s=>[layerId(s),s]));
    if(!b.layers.length)canvas.append(el('span',t('Κενή σύνθεση','Empty board'),'empty-art'));
    b.layers.forEach((p,z)=>{
      const s=map.get(layerId(p)), o=s.o;
      const piece=el(interactive?'button':'span',null,'piece '+s.shape);
      if(isTap(o)){
        const svg=tapArtwork(o);
        if(interactive){
          // The clear space between handles lets the visitor reach the material below.
          const hit=$('path',svg).cloneNode();
          hit.setAttribute('class','tap-hit');
          svg.append(hit);
        }
        piece.append(svg);
      }else if(o.id==='sensiterre')piece.append(tileArtwork(o));
      else piece.append(o.range?sampleImage(o):photo(s.src));
      paintBox(piece,p);
      piece.style.zIndex=z+1;
      piece.dataset.layer=layerId(p);
      piece.dataset.sample=o.id;
      const title=s.title+(illustrative(o)?' · '+t('Ενδεικτική απεικόνιση','Illustration'):'');
      if(interactive){
        setLabel(piece,title);
        piece.setAttribute('aria-describedby','studio-help');
        piece.addEventListener('keydown',e=>pieceKey(e,p));
        piece.addEventListener('click',e=>{
          if(e.detail&&suppressClick)return;
          activate(p,true);
        });
      }else{
        piece.setAttribute('role','img');
        piece.setAttribute('aria-label',title);
      }
      canvas.append(piece);
    });
    if(interactive)canvas.append(frame);
  }
  function refreshTools(){
    const p=selected(), h=historyStack[slot], b=board();
    control('undo').disabled=!h.past.length;
    control('redo').disabled=!h.future.length;
    control('tidy').disabled=!b.layers.length;
    frame.hidden=dock.hidden=!p;
    $('.art-help').hidden=!!p||!b.layers.length;
    $('.art-note').hidden=!boardItems().some(illustrative);
    for(const node of all('.piece',stage))node.setAttribute('aria-pressed',String(node.dataset.layer===b.selected));
    if(!p){
      inspector.hidden=true;
      return;
    }
    const o=model(selectedRow()), s=samplesFor(o).find(item=>item.field===p.field);
    paintBox(frame,p);
    frame.style.zIndex=b.layers.length+1;
    control('back').disabled=b.layers[0]===p;
    control('front').disabled=b.layers.at(-1)===p;
    control('smaller').disabled=Math.min(p.w,p.h)<=10.01;
    control('bigger').disabled=Math.max(p.w,p.h)>=99.99;
    control('finish').querySelector('span').textContent=finishAt(o,p.field);
    setLabel(control('finish'),t('Φινίρισμα','Finish')+' · '+s.title);
  }
  function drawInspector(){
    inspector.replaceChildren();
    if(inspector.hidden||!large.open||!selected())return;
    const o=model(selectedRow());
    const close=button('', 'x',()=>{inspector.hidden=true;control('finish').focus()});
    close.append(icons('close'));
    setLabel(close,t('Κλείσιμο','Close'));
    const head=el('div',null,'inspector-title');
    head.append(describe(o),close);
    inspector.append(head,editor(o,true));
  }
  function clearDirection(){
    $('.nudge').hidden=true;
    control('move').setAttribute('aria-pressed','false');
  }
  function activate(p,open){
    selectLayer(p);
    clearDirection();
    refreshTools();
    drawInspector();
    drawRows();
    rememberBoards();
    if(open&&!large.open)focusRow(p.id,p.field);
  }
  function deselect(){
    selectLayer(null);
    refreshTools();
    clearDirection();
    rememberBoards();
  }
  stage.addEventListener('click',e=>{if(e.target===stage&&!suppressClick)deselect()});
  composition.addEventListener('click',e=>{
    if(e.target===composition&&!suppressClick)deselect();
  });
  const pieceOf=p=>$('[data-layer="'+layerId(p)+'"]',stage);
  function bring(p,front){
    const layers=board().layers;
    layers.splice(layers.indexOf(p),1);
    if(front)layers.push(p);else layers.unshift(p);
    layers.forEach((l,i)=>pieceOf(l).style.zIndex=i+1);
  }
  function move(p,x,y){
    p.x=clamp(x,0,100-p.w);
    p.y=clamp(y,0,100-p.h);
  }
  function resize(p,start,scale,centre){
    const min=10/Math.min(start.w,start.h);
    const max=centre?100/Math.max(start.w,start.h):Math.min((100-start.x)/start.w,(100-start.y)/start.h);
    const k=clamp(scale,min,max);
    p.w=Math.min(100,start.w*k);
    p.h=Math.min(100,start.h*k);
    if(centre)move(p,start.x+(start.w-p.w)/2,start.y+(start.h-p.h)/2);
  }
  // Pointer capture keeps a layer under the pointer while it crosses other materials.
  // Change geometry in place, then update the editor and local storage once on release.
  let drag=null,suppressClick=false;
  stage.addEventListener('pointerdown',e=>{
    if(drag||e.button!==0||!e.isPrimary)return;
    suppressClick=false;
    const node=e.target.closest('.piece'), sizing=e.target===handle;
    const p=sizing?selected():board().layers.find(l=>layerId(l)===node?.dataset.layer);
    if(!p)return;
    e.preventDefault();
    const target=sizing?handle:node;
    target.setPointerCapture(e.pointerId);
    drag={p,start:{...p},pointer:e.pointerId,x:e.clientX,y:e.clientY,sizing,span:stage.getBoundingClientRect().width};
  });
  stage.addEventListener('pointermove',e=>{
    if(!drag||drag.pointer!==e.pointerId)return;
    const {p,start,sizing,span}=drag;
    const dx=e.clientX-drag.x,dy=e.clientY-drag.y;
    if(!drag.moved){
      if(Math.hypot(dx,dy)<4)return;
      drag.moved=true;
      checkpoint();
      clearDirection();
      selectLayer(p);
      if(!sizing)bring(p,true);
      stage.classList.add('handling');
      refreshTools();
    }
    const u=100/span;
    if(sizing){
      const ratio=(dx*start.w+dy*start.h)/(start.w**2+start.h**2);
      resize(p,start,1+ratio*u,false);
    }else move(p,start.x+dx*u,start.y+dy*u);
    paintBox(pieceOf(p),p);
    paintBox(frame,p);
  });
  function finishGesture(e){
    if(!drag||e.pointerId!==drag.pointer)return;
    const {moved,p,sizing}=drag;
    drag=null;
    if(!moved)return;
    suppressClick=true;
    stage.classList.remove('handling');
    if(e.type==='pointercancel'){
      boards[slot]=historyStack[slot].past.pop();
      drawBoard();
      return;
    }
    activate(p,false);
    announce(sizing?t('Το μέγεθος άλλαξε','Resized'):t('Η θέση άλλαξε','Moved'));
  }
  for(const name of ['pointerup','pointercancel','lostpointercapture'])stage.addEventListener(name,finishGesture);
  const vectors={left:[-1,0],right:[1,0],up:[0,-1],down:[0,1]};
  function perform(action,step=3){
    if(drag)return;
    const b=board(),p=selected();
    if(action==='undo'||action==='redo'){
      travel(action);
      if(!board().rows.length&&large.open)large.close();
      return;
    }
    if(action==='tidy'){
      checkpoint();
      b.layers=layout(b);
      drawBoard();
      return;
    }
    if(!p)return;
    if(action==='finish'){
      clearDirection();
      if(!large.open)return focusRow(p.id,p.field);
      inspector.hidden=!inspector.hidden;
      drawInspector();
      if(!inspector.hidden)$('.x',inspector).focus({preventScroll:true});
      return;
    }
    if(action==='move'){
      const d=$('.nudge');
      d.hidden=!d.hidden;
      control('move').setAttribute('aria-pressed',String(!d.hidden));
      return;
    }
    if(action==='duplicate')return duplicate(selectedRow());
    if(action==='delete')return removeFromBoard(p.id);
    checkpoint();
    if(action==='front'||action==='back')bring(p,action==='front');
    else if(action==='smaller'||action==='bigger')resize(p,{...p},action==='bigger'?1.14:1/1.14,true);
    else if(vectors[action]){
      const [x,y]=vectors[action];
      move(p,p.x+x*step,p.y+y*step);
    }
    paintBox(pieceOf(p),p);
    refreshTools();
    rememberBoards();
  }
  function pieceKey(e,p){
    const action=({ArrowLeft:'left',ArrowRight:'right',ArrowDown:'down',ArrowUp:'up','+':'bigger','=':'bigger','-':'smaller','[':'back',']':'front',Delete:'delete'})[e.key];
    if(!action||e.metaKey||e.ctrlKey||e.altKey||drag)return;
    e.preventDefault();
    if(p!==selected())activate(p,false);
    perform(action,e.shiftKey?5:1);
  }
  for(const b of all('[data-canvas]')){
    b.title=label(b);
    b.addEventListener('click',()=>perform(b.dataset.canvas));
  }
  composition.addEventListener('keydown',e=>{
    if((e.metaKey||e.ctrlKey)&&e.key.toLowerCase()==='z'){
      e.preventDefault();perform(e.shiftKey?'redo':'undo');
    }else if(e.key==='Escape'&&!large.open)deselect();
  });
  const zoom=$('[data-zoom-board]');
  const zoomLabel=label(zoom);
  const placeholder=el('div');
  let sectionY;
  zoom.addEventListener('click',()=>{
    if(large.open)return large.close();
    clearDirection();
    sectionY=$('#pairings').getBoundingClientRect().top;
    placeholder.style.height=composition.offsetHeight+'px';
    composition.before(placeholder);
    large.prepend(composition);
    setLabel(zoom,t('Κλείσιμο','Close'));
    zoom.replaceChildren(icons('close'));
    $('#board-large-title').textContent=boardName(slot);
    openPanel('board-large');
    zoom.focus({preventScroll:true});
  });
  large.addEventListener('cancel',e=>{
    if(!inspector.hidden){e.preventDefault();inspector.hidden=true;control('finish').focus()}
  });
  large.addEventListener('close',()=>{
    placeholder.replaceWith(composition);
    inspector.hidden=true;
    setLabel(zoom,zoomLabel);
    zoom.replaceChildren(icons('expand'));
    boardState();
    if(!board().rows.length)return focusRow(0);
    zoom.focus({preventScroll:true});
    scrollBy(0,$('#pairings').getBoundingClientRect().top-sectionY);
  });
  function describe(o){
    const info=el('span',null,'board-info');
    info.append(el('small',maker(o.page)),el('strong',heading(o.page)),el('span',materialLabel(o)));
    return info;
  }
  const fieldLabel=g=>$('legend',g).firstChild.textContent.trim();
  function configField(o,g,j,wide){
    const wrapper=el('div',null,'board-field');
    const id=token(o,g), selected=o.parts[j];
    const title=o.id==='poetica'?t('Ξύλο','Wood'):fieldLabel(g);
    const available=all('input',g);
    const name=x=>finishName(o.id,g.dataset.field,x);
    const controlId=(wide?'wide-':'edit-')+o.id+'-'+g.dataset.field;
    const change=value=>{
      const parts=o.parts.slice();
      parts[j]=value;
      if(o.id==='lunaris'&&parts[1]==='plisse')parts[2]='60x120';
      const next=keyOf(o.page,parts);
      if(!resolve(next))return;
      checkpoint();
      o.row.key=next;
      focusProduct(o.row,j);
      drawBoard();
      const nextControl=document.getElementById(controlId);
      ($('input:checked',nextControl)||nextControl).focus({preventScroll:true});
      announce(heading(o.page)+' · '+materialLabel(resolve(next)));
    };
    if(o.id!=='yoku'&&o.id!=='terre') {
      const group=el('fieldset',null,'board-choices');
      group.id=controlId;
      const legend=el('legend',title+' ');
      legend.append(el('span',finishAt(o,j)));
      group.append(legend);
      for(const x of available) {
        const largeChoice=g.classList.contains('photo')||g.dataset.field==='surface';
        const label=el('label',null,'choice'+(largeChoice?' shape-choice':''));
        label.title=name(x);
        const radio=el('input');
        Object.assign(radio,{type:'radio',name:controlId,value:x.value,checked:x.value===selected});
        radio.setAttribute('aria-label',name(x));
        radio.addEventListener('change',()=>change(x.value));
        const face=el('span');
        if(o.id==='sensiterre')face.append(tileArtwork({src:x.dataset.image}));
        else if(o.id==='octo')face.append(tapArtwork({id:o.id,src:x.dataset.image,parts:[x.value]}));
        else if(o.id==='poetica')face.append(photo(doorPhotos[x.value]));
        else if(g.dataset.field==='surface')face.append(photo(data.mats[o.parts[0]+'~'+x.value]));
        else face.append(photo(x.dataset.image));
        label.append(radio,face);
        group.append(label);
      }
      wrapper.append(group);
    }else{
      const label=el('label',title,'board-select'),select=el('select');
      select.id=controlId;
      for(const x of available){
        const opt=el('option',name(x));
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
        checkpoint();
        const pins=new Set(o.row.pins);
        if(pins.has(id))pins.delete(id);else pins.add(id);
        o.row.pins=[...pins];
        refreshLock();
        rememberBoards();
        boardState();
        refreshTools();
        if(wide)drawRows();
      });
      const refreshLock=()=>{
        const fixed=o.row.pins.includes(id);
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
  function editor(o,wide=false) {
    const panel=el('div',null,'board-options');
    panel.id=(wide?'large-options-':'options-')+o.id;
    const fields=el('div',null,'fields for-'+o.id);
    if(o.range)fields.append(rangeEditor(o,wide));
    else groups(o.page).forEach((g,j)=>{if(visibleField(g))fields.append(configField(o,g,j,wide))});
    panel.append(fields);
    if(['terre','yoku'].includes(o.id))panel.append(el('p',t('Η φωτογραφία δείχνει τη συλλογή και παραμένει ίδια σε όλα τα φινιρίσματα.','The collection photo stays the same for every finish.'),'note'));
    if(illustrative(o))panel.append(el('p',tapNotice,'note'));
    if(wide)return panel;
    const tools=el('div',null,'board-line');
    const clone=button(t('Αντίγραφο','Duplicate'),'text-link',()=>duplicate(o.row));
    const view=el('a',o.range?t('Συλλογή','Collection'):t('Προϊόν','Product'),'text-link');
    view.href=o.range?o.range.href:'#'+o.key;
    const swap=button(t('Αντικατάσταση','Replace'),'text-link',()=>showPicker(o.row));
    const remove=button(t('Αφαίρεση','Remove'),'text-link',()=>removeFromBoard(o.row.id));
    tools.append(view,clone,swap,remove);
    panel.append(tools);
    return panel;
  }
  function drawRows(){
    const items=$('#board-items');
    items.replaceChildren();
    for(const o of boardItems()){
      const id=o.row.id, expanded=board().edit===id;
      const row=el('div',null,'board-row');
      row.dataset.product=o.id;
      row.dataset.instance=id;
      const head=button('', 'board-product',()=>{
        if(expanded){board().edit=0;deselect()}
        else focusProduct(o.row);
        drawRows();
        refreshTools();
        rememberBoards();
        focusRow(id);
      });
      head.setAttribute('aria-expanded',String(expanded));
      head.append(preview(o),describe(o),icons('down'));
      row.append(head);
      if(expanded){
        const body=editor(o);
        head.setAttribute('aria-controls',body.id);
        row.append(body);
      }
      items.append(row);
    }
    if(!currentKeys().length)items.append(el('p',t('Προσθέστε ένα προϊόν από τον κατάλογο ή τη λίστα σας.','Add a product from the catalogue or your saved list.'),'first-hint'));
  }
  function drawBoard(){
    arrange(stage,slot,true);
    drawRows();
    refreshTools();
    clearDirection();
    drawInspector();
    rememberBoards();
    boardState();
  }
  function focusRow(id,field){
    const row=all('.board-row').find(r=>Number(r.dataset.instance)===id);
    const head=row?$('.board-product',row):$('[data-pick]');
    head.focus({preventScroll:true});
    const top=header.offsetHeight+(getComputedStyle(composition).position==='sticky'&&
      matchMedia('(max-width:760px)').matches?composition.offsetHeight:0);
    const rect=(row||head).getBoundingClientRect();
    const available=innerHeight-top-12;
    let offset=rect.top-top-6;
    if(rect.height>available&&field!=null&&row){
      const visible=groups(model(board().rows.find(r=>r.id===id)).page).slice(0,field).filter(visibleField).length;
      const target=all('.board-field',row)[visible]?.getBoundingClientRect();
      if(target&&target.bottom-rect.top>available)offset=target.top-top-12;
    }
    if(rect.top>=top&&rect.bottom<=innerHeight-8)return;
    const bounds=$('#pairings').getBoundingClientRect();
    // Keep the entire work surface visible when the final editor opens near the footer.
    if(getComputedStyle(composition).position==='sticky'){
      offset=clamp(offset,bounds.top-header.offsetHeight,bounds.bottom-innerHeight);
    }
    scrollBy(0,offset);
  }
  // The destination is always a new instance, even for an identical starting finish.
  let pendingProduct;
  function putOnBoard(o,which,replace){
    slot=which;
    checkpoint();
    const b=board(), row=rowFor(o.key), at=b.rows.indexOf(replace);
    if(at>=0){
      const old=b.layers.filter(l=>l.id===replace.id);
      b.rows[at]=row;
      const next=samplesFor(model(row));
      if(old.length===next.length){
        for(const [index,s] of next.entries()){
          const p=old.find(l=>l.field===s.field)||old[index];
          p.id=row.id;
          p.field=s.field;
          if(isTap(o)&&p.w!==p.h){
            const w=Math.min(p.w,p.h);
            Object.assign(p,rect(s,p.x+(p.w-w)/2,p.y+(p.h-w)/2,w));
          }
        }
      }else{
        b.layers=b.layers.filter(p=>p.id!==replace.id);
        addSamples(row);
      }
    }else{
      b.rows.push(row);
      addSamples(row);
    }
    closePanels();
    focusProduct(row);
    drawBoard();
    if(location.hash!=='#moodboards'){
      pendingProduct=row.id;
      location.hash='moodboards';
    }else focusRow(row.id);
    announce(heading(o.page)+' · '+boardName(slot));
  }
  const addLabel=(o,i)=>boards[i].rows.some(row=>boardResolve(row.key).id===o.id)?
    t('Νέο αντίγραφο','Add another'):t('Προσθήκη','Add');
  function destination(o){
    const summary=el('div',null,'pick-intro');
    summary.append(preview(o),describe(o));
    const box=$('#destination-body');
    box.replaceChildren(summary);
    boards.forEach((b,i)=>{
      const target=button('','destination-row',()=>putOnBoard(o,i));
      const info=el('span');
      info.append(el('strong',boardName(i)),el('small',countText(b.rows.length)));
      target.append(info,el('span',addLabel(o,i),'text-link'));
      box.append(target);
    });
    if(!o.range||o.range.options.length>2)box.append(el('p',t('Αλλάξτε το φινίρισμα κάθε αντιγράφου ανεξάρτητα.','Each copy can have a different finish.'),'note'));
    openPanel('destination');
  }
  const picker=$('#board-picker'),query=$('#pick-query');
  const names={
    itaca:'νιπτήρας νιπτήρες έπιπλο κεραμικά washbasin basin sink furniture cabinet ceramic',
    lunaris:'πλακάκια πλακάκι όψη μαρμάρου μάρμαρο tiles marble stone porcelain',
    sensiterre:'cubo πλακάκια πλακάκι τερακότα γεωμετρικό tiles terracotta geometric decor',
    nostromo:'βρύση βρύσες μπαταρία μπαταρίες επιτραπέζια μέταλλο faucet taps mixer metal deck',
    octo:'βρύση βρύσες μπαταρία μπαταρίες εντοιχισμένη μέταλλο faucet taps mixer metal wall',
    poetica:'κουζίνα κουζίνες ξύλο ξύλινη πόρτα kitchen wood door ash',
    terre:'καλοριφέρ θερμαντικό σώμα radiator heating',
    yoku:'wellness ξύλο πέτρα σάουνα χαμάμ wood stone sauna hammam'
  };
  const hints={
    'matt-copper-pvd':'χαλκός χάλκινο', 'matt-british-gold-pvd':'χρυσό χρυσός',
    'pure-brass-pvd':'ορείχαλκος','matt-black':'μαύρο','deep-black-pvd':'μαύρο',
    'matt-white':'λευκό άσπρο','matt-gun-metal-pvd':'γκρι gunmetal',chrome:'χρώμιο χρωμέ',
    'brushed-stainless-steel':'ανοξείδωτο ατσάλι βουρτσισμένο inox',
    x:'brushed stainless steel ανοξείδωτο ατσάλι βουρτσισμένο inox',xp21:'σοκολάτα καφέ brown',
    'wooden-cabinet-rn':'δρυς ξύλο wood oak natural','ceramic-tl':'white λευκό',
    'ceramic-mu':'green πράσινο','ceramic-ag':'green πράσινο','ceramic-cl':'brown καφέ',
    ocean:'blue μπλε',white:'λευκό',ivory:'ιβουάρ μπεζ beige',pearl:'γκρι grey',
    kry:'polished γυαλιστερό',nat:'matt matte ματ',plisse:'ανάγλυφο ριγέ textured ribbed',
    'transparent-glazed-terracotta':'τερακότα','ocean-blue':'μπλε','mineral-grey':'γκρι gray',
    'scavolini-poetica-4':'γκρι gray','scavolini-poetica-2':'light ανοιχτό'
  };
  // Match a finish even when the product page currently has another option selected.
  // Search only the visual fields. Favour the current selection on an equally good match.
  function findMaterial(o,terms,exact){
    if(!terms.length)return o;
    const common=normalize([heading(o.page),maker(o.page),names[o.id],$('.type',getCard(o.id)).dataset.original].join(' '));
    const needed=terms.filter(q=>!common.includes(q));
    if(!needed.length)return o;
    let matches=[{changes:{},missing:needed}];
    for(const [j,g] of groups(o.page).entries()){
      if(!visibleField(g))continue;
      const options=exact?[option(g,o.parts[j])]:all('input',g);
      options.sort((a,b)=>Number(b.value===o.parts[j])-Number(a.value===o.parts[j]));
      const next=[];
      for(const path of matches){
        for(const x of options){
          const words=normalize([x.dataset.name,finishName(o.id,g.dataset.field,x),hints[x.value]].join(' '));
          const missing=path.missing.filter(q=>!words.includes(q));
          if(missing.length===path.missing.length)continue;
          const changes={...path.changes,[g.dataset.field]:x.value};
          if(!missing.length)return variant(o,changes);
          next.push({changes,missing});
        }
      }
      matches=matches.concat(next);
    }
  }
  const familySelect=$('#pick-kind'), brandSelect=$('#pick-brand');
  const catalogue=()=>[...pages.map(p=>current(p)),...Array.from(ranges.values(),r=>sampleOf(r))];
  const infoFor=o=>stores.get(o.id)||{kind:getCard(o.id).dataset.cat,brand:maker(o.page)};
  const brandNames=[...new Set(catalogue().map(o=>infoFor(o).brand))].sort((a,b)=>a.localeCompare(b));
  const kinds=new Map(familyNames);
  for(const item of stores.values())if(!kinds.has(item.kind))kinds.set(item.kind,item.kind.replaceAll('-',' '));
  function optionsFor(select,options,possible){
    const value=select.value;
    select.length=1;
    for(const [key,name] of options){
      if(possible.has(key))select.add(new Option(name,key));
    }
    if(possible.has(value))select.value=value;
  }
  function filterOptions(items){
    const names=new Set(),categories=new Set();
    for(const o of items){
      const {brand,kind}=infoFor(o);
      if(!brandSelect.value||brandSelect.value===brand)categories.add(kind);
      if(!familySelect.value||familySelect.value===kind)names.add(brand);
    }
    optionsFor(familySelect,kinds,categories);
    optionsFor(brandSelect,brandNames.map(n=>[n,n]),names);
  }
  const synonyms={
    tiles:'πλακάκια πλακάκι tile porcelain',taps:'μπαταρίες βρύσες βρύση faucet taps mixer',
    furniture:'έπιπλα έπιπλο furniture',sanitary:'είδη υγιεινής sanitary ware',
    parquet:'ξύλινα δάπεδα parquet wood',mirrors:'καθρέπτες mirrors',
    accessories:'αξεσουάρ accessories','wall-panels':'πάνελ επενδύσεις wall panels',
    marble:'μάρμαρο μαρμάρου',stone:'πέτρα πέτρας',wood:'ξύλο ξύλου',
    concrete:'τσιμέντο τσιμέντου',terrazzo:'μωσαϊκό',terracotta:'τερακότα'
  };
  function findSample(o,terms){
    const r=o.range;
    const common=normalize([r.brand,r.title,r.kind,familyNames.get(r.kind),synonyms[r.kind],r.look,synonyms[r.look]].join(' '));
    const needed=terms.filter(q=>!common.includes(q));
    if(!needed.length)return o;
    const choice=r.options.find(x=>{
      const words=normalize([x.name,hints[x.key]].join(' '));
      return needed.every(q=>words.includes(q));
    });
    if(choice)return sampleOf(r,choice);
  }
  let replacing, fromSaved=false;
  function resetPicker(){
    fromSaved=false;
    familySelect.value=brandSelect.value=query.value='';
    refreshPicker();
  }

  function showPicker(replace){
    replacing=replace;
    $('#board-picker-title').textContent=replace?t('Αντικατάσταση','Replace')+' · '+heading(boardResolve(replace.key).page):t('Προσθήκη υλικού','Add material');
    query.placeholder=matchMedia('(max-width:470px)').matches?t('Υλικό ή χρώμα','Material or colour'):t('Υλικό, χρώμα ή brand','Material, colour or brand');
    resetPicker();
    openPanel('board-picker');
    if(matchMedia('(pointer:fine)').matches)query.focus({preventScroll:true});
  }
  function refreshPicker(){
    const results=$('#pick-results');
    results.replaceChildren();
    const terms=query.value.trim().split(/\s+/).map(normalize).filter(Boolean);
    for(const b of all('[data-source]'))b.setAttribute('aria-pressed',String((b.dataset.source==='saved')===fromSaved));
    const items=fromSaved?entries():catalogue();
    filterOptions(items);
    const shown=new Set();
    for(const candidate of items){
      const {brand,kind}=infoFor(candidate);
      if(familySelect.value&&familySelect.value!==kind)continue;
      if(brandSelect.value&&brandSelect.value!==brand)continue;
      const o=candidate.range?findSample(candidate,terms):findMaterial(candidate,terms,fromSaved);
      if(!o||replacing?.key===o.key)continue;
      const identity=o.id+'-'+materialLabel(o);
      if(shown.has(identity))continue;
      shown.add(identity);
      const line=button('', 'pick-row',()=>putOnBoard(o,slot,replacing));
      const action=replacing?t('Αλλαγή','Replace'):addLabel(o,slot);
      const mark=el('span',null,'pick-mark');
      mark.append(icons(replacing?'swap':'plus'),el('span',action,'sr'));
      line.dataset.pickItem=o.id;
      const art=preview(o,'picker');
      if(illustrative(o))art.append(el('small',t('Ενδεικτική απεικόνιση','Illustration')));
      const description=describe(o);
      const extras=o.range?.options.length-2;
      if(extras>0&&o.finish.shape!=='room')description.lastChild.append('  +'+extras);
      line.append(art,description,mark);
      results.append(line);
    }
    const empty=fromSaved&&!saved.length?t('Η λίστα σας είναι άδεια.','Your saved list is empty.'):t('Δεν βρέθηκε υλικό.','No matching materials.');
    $('#pick-message').textContent=shown.size?'':empty;
    $('#pick-reset').hidden=!!shown.size;
    picker.scrollTop=0;
  }
  query.addEventListener('input',refreshPicker);
  $('#pick-reset').addEventListener('click',()=>{resetPicker();query.focus()});
  for(const select of [familySelect,brandSelect])select.addEventListener('change',refreshPicker);
  for(const b of all('[data-source]'))b.addEventListener('click',()=>{
    fromSaved=b.dataset.source==='saved';
    familySelect.value=brandSelect.value='';
    refreshPicker();
  });

  function comparePairs(){
    const target=$('.comparisons');
    target.replaceChildren();
    boards.forEach((b,i)=>{
      const col=el('section'), art=el('div',null,'composition'), samples=el('div',null,'materials');
      arrange(samples,i);
      art.append(samples);
      const dl=el('dl');
      for(const o of boardItems(i)){
        const row=el('div');
        row.append(el('dt',maker(o.page)+' · '+heading(o.page)),el('dd',materialLabel(o)));
        dl.append(row);
      }
      const choose=button(t('Επιλογή ','Choose ')+(i?'B':'A'),'btn'+(slot===i?' dark':''),()=>{
        $('#compare').close();
        selectBoard(i);
        $('[data-board="'+i+'"]').focus({preventScroll:true});
        $('#pairings').scrollIntoView();
      });
      col.append(el('h3',boardName(i)),art,dl);
      if(boardItems(i).some(illustrative))col.append(el('p',tapNotice,'note'));
      col.append(choose);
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
  $('[data-set]').addEventListener('click',()=>{
    saved=[...new Set([...saved,...productKeys()])];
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
