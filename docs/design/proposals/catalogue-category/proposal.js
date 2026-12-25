'use strict';
const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
const el=document.documentElement.lang==='el', T=(a,b)=>el?a:b;
const txt=(tag,s,cl='')=>{let n=document.createElement(tag);n.textContent=s;n.className=cl;return n};
const press=(b,active)=>b.setAttribute('aria-pressed',String(active));
const note=s=>$('#status').textContent=s;
const reduce=matchMedia('(prefers-reduced-motion: reduce)');
const topOf=(box)=>box.scrollIntoView({block:'start',behavior:reduce.matches?'instant':'smooth'});
const email=(title,body)=>'mailto:info@afoideli.gr?subject='+encodeURIComponent(title)+'&body='+encodeURIComponent(body);
function openPanel(d,toggle){
  d.setAttribute('aria-modal','true');
  if(toggle)toggle.setAttribute('aria-expanded','true');
  if(!d.open)d.showModal();
  d.addEventListener('close',()=>{if(toggle)toggle.setAttribute('aria-expanded','false')},{once:true});
}
$$('dialog').forEach(d=>{
  if($('h2',d)){let heading=$('h2',d);if(!heading.id)heading.id=d.id+'-heading';d.setAttribute('aria-labelledby',heading.id)}
  d.addEventListener('click',e=>{
    if(e.target.closest('[data-close]'))d.close();
    if(e.target===d){const r=d.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)d.close()}
  })
});
$('#menu-toggle').onclick=e=>openPanel($('#menu-panel'),e.currentTarget);
const search=$('#header-search'), field=$('.find input'), results=$$('.search-results a');
const normalize=s=>s.toLowerCase().normalize('NFD').replace(/\p{M}/gu,'').trim();
function find(){
  const q=normalize(field.value);let n=0;
  for(let a of results){
    const codes=a.dataset.codes.split(' ').filter(Boolean);
    let code=codes.find(c=>normalize(c)===q);
    a.hidden=!!q&&!normalize(a.dataset.keys+' '+a.dataset.codes).includes(q);
    const u = new URL(a.href);
    if (code) u.searchParams.set('cod', code);
    else u.searchParams.delete('cod');
    if (a.dataset.choices) {
      const match = a.dataset.choices.split('|').map(v => v.split('=')).find(([label]) => {
        const [number, ...name] = normalize(label).replace('®', '').split(' ');
        return [number, name.join(' '), normalize(label)].includes(q);
      });
      if (match) u.searchParams.set('col', match[1]);
      else u.searchParams.delete('col');
      u.hash = '';
      $('small', a).textContent = match ? match[0] : 'Euval · Terrazzo';
    }
    a.href = u;
    if(!a.hidden)n++;
  }
  $('#matches').textContent=n?String(n)+' '+(n===1?T('συλλογή','collection'):T('συλλογές','collections')):T('Δεν βρέθηκε συλλογή.','No collections found.');
}
$('.hbtn--search').onclick=e=>{field.value='';find();openPanel(search,e.currentTarget);field.focus()};
field.oninput=find;
$('.find').onsubmit=e=>{e.preventDefault();results.find(x=>!x.hidden)?.click()};
search.onkeydown=e=>{
  const choices=[field,...results.filter(x=>!x.hidden)],at=choices.indexOf(document.activeElement);
  if(e.key==='Escape'&&field.value){e.preventDefault();field.value='';find();field.focus()}
  if(['ArrowUp','ArrowDown'].includes(e.key)){e.preventDefault();choices[(at+(e.key==='ArrowDown'?1:-1)+choices.length)%choices.length].focus()}
};
function request(title,item,documents=false){
  const d=$('#request'),msg=$('textarea',d),files=$('#paperwork');
  $('#requesttitle').textContent=title;$('#selection').textContent=item;msg.value='';files.hidden=!documents;
  $$('label',files).forEach(n=>n.remove());
  if(documents){
    const labels=$$("#docs li").map(n=>n.textContent).filter(v=>!document.body.classList.contains("natural-materials")||!/[0-9]{2}\.[0-9]{2}/.test(v)||item.includes(v.match(/[0-9]{2}\.[0-9]{2}/)[0]));
    for(const text of labels){
      const label=txt('label',text),c=document.createElement('input');
      c.type='checkbox';c.value=text;c.onchange=update;
      label.prepend(c);files.append(label)
    }
  }
  function update(){
    const docs=$$('input:checked',files).map(o=>o.value).join(', ');
    $('#send').href=email(title+' · '+item.split('\n')[0].split(' · ').slice(0,2).join(' · '),[title,item,docs,msg.value].filter(Boolean).join('\n\n'))
  }
  msg.oninput=update;update();openPanel(d);
}
const storeKey='deli.surfaces.list.v1';
let saved=[];
function loadList(){try{const list=JSON.parse(localStorage.getItem(storeKey));if(Array.isArray(list))saved=list}catch{}}
loadList();
function reflect(){
  const c=$('.header-count');c.textContent=saved.length;c.hidden=!saved.length;
  for(let b of $$('[data-save-key]')){const active=saved.some(x=>x.key===b.dataset.saveKey);press(b,active);b.title=active?T('Αφαίρεση από τη λίστα','Remove from list'):T('Αποθήκευση στη λίστα','Save to list');b.setAttribute('aria-label',b.title)}
}
function save(item){
  const found=saved.some(a=>a.key===item.key);
  saved=found?saved.filter(a=>a.key!==item.key):[item,...saved];
  try{localStorage.setItem(storeKey,JSON.stringify(saved))}catch{}
  reflect();note(found?T('Αφαιρέθηκε από τη λίστα','Removed from list'):T('Αποθηκεύτηκε στη λίστα','Saved to list'));
}
function list(){
  const box=$('.my-items');box.replaceChildren();$('.empty-list').hidden=!!saved.length;
  $('#asklist').hidden=!saved.length;
  $('#asklist').href=email(T('Αίτημα για υλικά','Materials enquiry'),saved.map(x=>x.short||x.label).join('\n\n'));
  for(const x of saved){
    const row=txt('div',''),a=txt('a',''),cap=txt('span',x.title),del=txt('button','×','i-btn');
    const url=new URL(x.url,location.origin);if(url.origin!==location.origin)continue;
    url.pathname=(el?'':'/en')+url.pathname.replace(/^\/en\//,'/');
    a.href=url;
    if(x.img){const im=new Image();im.src=x.img;im.alt='';a.append(im)}
    cap.append(txt('small',(x.short||x.label).slice(x.title.length+3)));a.append(cap);
    del.setAttribute('aria-label',T('Αφαίρεση','Remove')+' '+x.title);
    del.onclick=()=>{save(x);list();($('.my-items button')||$('#saved [data-close]')).focus()};
    row.append(a,del);box.append(row)
  }
}
$('.fh-saved').onclick=e=>{list();openPanel($('#saved'),e.currentTarget)};
window.addEventListener('pageshow',()=>{loadList();reflect()});window.addEventListener('storage',()=>{loadList();reflect();list()});
function swipe(root,move){
  let x,y;
  root.addEventListener('touchstart',e=>{x=null;if(e.touches.length!==1)return;x=e.touches[0].clientX;y=e.touches[0].clientY},{passive:true});
  root.addEventListener('touchend',e=>{if(x==null)return;const p=e.changedTouches[0],dx=p.clientX-x;if(Math.abs(dx)>50&&Math.abs(dx)>Math.abs(p.clientY-y)*1.45)move(dx<0?1:-1);x=null},{passive:true});
  root.addEventListener('keydown',e=>{if(['ArrowLeft','ArrowRight'].includes(e.key)){move(e.key==='ArrowLeft'?-1:1);e.preventDefault()}});
  $$('[data-move]',root).forEach(b=>b.onclick=()=>move(+b.dataset.move))
}
const params=new URLSearchParams(location.search);
function languageLinks(){
  for(const a of $$('.fh-lang,.alternate')){
    const u=new URL(a.href);u.search=location.search;u.hash=location.hash;
    const translated=$$('[data-alt-line]').find(n=>n.dataset.line===params.get('line'));
    if(translated)u.searchParams.set('line',translated.dataset.altLine);
    a.href=u
  }
}
function update(values){
  for(const [k,v] of Object.entries(values))if(v==null||v==='')params.delete(k);else params.set(k,v);
  const u=new URL(location.href);u.search=params.toString();history.replaceState(history.state,'',u);languageLinks()
}
languageLinks();
window.addEventListener('hashchange',languageLinks);
for(const a of $$('.menu-link'))if(new URL(a.href).pathname===location.pathname)a.setAttribute('aria-current','page');
const head=$('.header--over');
if(head){
 const solid=()=>head.classList.toggle('header--solid',scrollY>45);
 solid();addEventListener('scroll',solid,{passive:true});addEventListener('pageshow',solid);
}
const opener=$('.feature'),slides=$$('.slide');
if(slides.length>1){
 const home=document.body.classList.contains('home'),len=slides.length;
 let at=history.state?.slide||0;
 if(!home&&(!history.state||performance.getEntriesByType('navigation')[0]?.type==='reload')){
  try{
   const last=sessionStorage.getItem('deli.wall.last');
   if(last!==null)at=(+last+1+Math.floor(Math.random()*(len-1)))%len;
   sessionStorage.setItem('deli.wall.last',at);
  }catch{}
 }
 function step(dir){
  at=(at+dir+len)%len;
  for(const [j,a] of slides.entries()){a.hidden=j!==at;if(!a.hidden)$('img',a).loading='eager'}
  $('.index').textContent=String(at+1).padStart(2,'0');
  Object.assign($('.track i').style,{width:100/len+'%',transform:'translateX('+at*100+'%)'});
  history.replaceState({...history.state,slide:at},'')
 }
 step(0);swipe(opener,step);opener.classList.add('deck-ready');
}
function modes(){
 const buttons=$$('[data-mode]');
 if(!buttons.length)return;
 const first=buttons[0].dataset.mode;
 function show(id){
  if(!buttons.find(b=>b.dataset.mode===id))id=first;
  for(const b of buttons)press(b,b.dataset.mode===id);
  for(const p of $$('[data-view]'))p.hidden=p.dataset.view!==id;
  if($('.swatch-count')){
   const count=id==='sizes'?$$('.codegrid article:not([hidden]) .shade').length:$$('[data-view=shades] .shade').length;
   $('.swatch-count').textContent=count+T(' χρώματα',' colours');
   $('.swatch-count').hidden=id==='compare';
  }
 }
 show(params.get('view')||(params.has('set')||params.has('line')?'profiles':first));
 for(const b of buttons)b.onclick=()=>{const v=b.dataset.mode;show(v);update({view:v===first&&!params.has('set')&&!params.has('line')?'':v})};
}
modes();
function setSelect(s,v){if([...s.options].some(o=>o.value===v))s.value=v}
const size=$('[name=size]'),grade=$('[name=grade]');
if($('.codegrid')){
 setSelect(size,params.get('size'));setSelect(grade,params.get('grade'));
 const refresh=()=>{
  for(const row of $$('.codegrid article'))row.hidden=row.dataset.size!==size.value||row.dataset.grade!==grade.value;
  if(!$('[data-view=sizes]').hidden)$('.swatch-count').textContent=$$('.codegrid article:not([hidden]) .shade').length+T(' χρώματα',' colours')
 };
 size.onchange=grade.onchange=()=>{refresh();update({size:size.value,grade:grade.value})};
 refresh()
}
if($('.filters')){
 const line=$('[name=line]'),set=$('[name=set]'),query=$('[name=q]'),all=$$('.product-grid .product'),more=$('.more-panels');
 let max=24*Math.min(4,Math.max(1,parseInt(params.get('page'),10)||1));
 setSelect(line,params.get('line'));setSelect(set,params.get('set'));query.value=params.get('q')||'';
 function run(store=true){
  const q=normalize(query.value);
  const has=(p,k,v)=>!v||p.dataset[k]===v;
  if(!all.some(p=>has(p,'set',set.value)&&has(p,'line',line.value)))set.value='';
  for(const option of set.options)option.disabled=!all.some(p=>has(p,'set',option.value)&&has(p,'line',line.value));
  for(const option of line.options)option.disabled=!all.some(p=>has(p,'set',set.value)&&has(p,'line',option.value));
  let n=0;
  for(const p of all){
    const show=has(p,'line',line.value)&&has(p,'set',set.value)&&normalize(p.textContent+' '+p.dataset.set).includes(q);
    if(show)n++;p.hidden=!show||n>max;
  }
  more.hidden=n<=max;
  $('.found').textContent=n?Math.min(max,n)+T(' από ',' of ')+n+T(n===1?' σχέδιο':' σχέδια',n===1?' design':' designs'):T('Δεν βρέθηκε σχέδιο. Δοκιμάστε άλλη αναζήτηση.','No designs found. Try a different search.');
  if(store)update({line:line.value,set:set.value,q:query.value,page:max>24?max/24:''})
 }
 line.onchange=set.onchange=query.oninput=()=>{max=24;run()};
 more.onclick=()=>{const count=$$('.product:not([hidden])').length;max+=24;run();$$('.product:not([hidden])')[count]?.focus()};
 $('[data-reset]').onclick=()=>{line.value=set.value=query.value='';max=24;run();line.focus()};
 const change=v=>{for(const b of $$('[data-as]'))press(b,b.dataset.as===v);$('.set-grid').classList.toggle('is-close',v==='close')};
 for(const b of $$('[data-as]'))b.onclick=()=>{change(b.dataset.as);update({as:b.dataset.as==='room'?'room':''})};
 change(params.get('as')==='room'?'room':'close');run(false);
}
const detail=$('.detail');
if(detail){
 const id=detail.dataset.identity,saveBtn=$('[data-save-key]'),chips=$$('[data-choose]'),rows=$$('.matrix tbody tr'),title=$('h1').textContent;
 let choice={};
 function bind(key,label,image,sample=''){
  saveBtn.dataset.saveKey=key;
  choice={key,label,short:label.replace(/: (?:width|πλάτος).*? · /,' · '),title,img:image,url:location.pathname+location.search+(chips.length?'#range':'')};
  saveBtn.onclick=()=>save(choice);reflect();
  $('[data-enquire]').onclick=()=>request(T('Αίτημα πληροφοριών','Product enquiry'),label);
  if($('[data-sample]'))$('[data-sample]').onclick=()=>request(T('Αίτημα δείγματος','Sample request'),sample);
  if($('[data-docs]'))$('[data-docs]').onclick=()=>request(T('Αίτημα εγγράφων','Document request'),label,true)
 }
 if(!chips.length)bind(id,title+' · '+$$('.maker a').map(a=>a.textContent).join(' · '),$('.print img').getAttribute('src'));
 else{
  const deep=rows.find(r=>r.dataset.code===params.get('cod'))?.dataset;
  let col=deep?.col||params.get('col');
  if(!chips.some(a=>a.dataset.choose===col))col=rows.length?'noce-miele':'koren';
  if(deep){size.value=deep.size;grade.value=deep.grade}
  function pick(push){
   const active=chips.find(a=>a.dataset.choose===col),codeName=[active.dataset.note,active.textContent].filter(Boolean).join(' ');
   for(const a of chips)if(a===active)a.setAttribute('aria-current','true');else a.removeAttribute('aria-current');
   for(const fig of $$('[data-sample-id]'))fig.hidden=fig.dataset.sampleId!==col;
   $('.selected').textContent=codeName;
   const sample=title+' · '+codeName+' · '+$('.maker a').textContent;
   let key=col,label=sample;
   if(rows.length){
    const matches=rows.filter(r=>r.dataset.col===col);
    for(const o of size.options)o.disabled=!matches.some(r=>r.dataset.size===o.value);
    if(size.selectedOptions[0].disabled)size.value=matches[0].dataset.size;
    const sized=matches.filter(r=>r.dataset.size===size.value);
    for(const o of grade.options)o.disabled=!sized.some(r=>r.dataset.grade===o.value);
    if(grade.selectedOptions[0].disabled)grade.value=sized[0].dataset.grade;
    const row=sized.find(r=>r.dataset.grade===grade.value);
    key=row.dataset.code;
    const format=row.cells[1].textContent;
    label+=' · '+format+' · '+row.cells[2].textContent+' · '+key;
    $('.article-info').replaceChildren(txt('b',key),txt('span',format),txt('span',T('Πάχος 15 mm · Ευγενής στρώση 4 mm*','Thickness 15 mm · Top layer 4 mm*')));
    if(push)update({cod:key,col:''});
   }else{
    $('#description').textContent=active.dataset.desc;
    for(const cell of $$('[data-column]'))cell.hidden=cell.dataset.column!=='0'&&cell.dataset.column!==active.dataset.num;
    if(push)update({col,cod:''});
    const link=$('.compare-link');link.href=link.pathname+'?view=compare&a='+col+'&b='+(col==='takai'?'koren':'takai')+'#browse';
   }
   bind(id+'|'+key,label,$('img',active).getAttribute('src'),sample);
  }
  for(const a of chips)a.onclick=e=>{if(e.metaKey||e.ctrlKey||e.shiftKey)return;e.preventDefault();col=a.dataset.choose;pick(true)};
  if(size)size.onchange=grade.onchange=()=>pick(true);
  pick(!params.has('col')&&!deep);
 }
}
for(const b of $$('[data-interest]'))b.onclick=()=>request(T('Αίτημα πληροφοριών','Enquiry'),b.dataset.interest);
for(const a of $$('.well-nav,.well-kind'))if(new URL(a.href).pathname===location.pathname)a.setAttribute('aria-current','page');

// Natural materials. A design-only view of the Euval records, scoped to this example.
if (document.body.classList.contains('natural-materials')) {
  const pending = T('Εικόνα σε αναμονή', 'Image pending');
  function fallback(image) {
    const frame = image.parentElement;
    if (!frame) return;
    if (frame.matches('.nm-strip')) {
      image.remove();
      if (frame.querySelector('img')) return;
    } else {
      image.hidden = true;
    }
    if (!frame.querySelector('.nm-unavailable')) frame.append(txt('small', pending, 'nm-unavailable'));
  }
  for (const image of $$('.nm-strip img, .nm-sample img, .nm-closeup img, .nm-reference img, #compare img')) {
    image.addEventListener('error', () => fallback(image));
    if (image.hasAttribute('src') && image.complete && !image.naturalWidth) fallback(image);
  }
  for (const card of $$('.nm-card')) {
    const link = new URL(card.href);
    link.hash = '';
    card.href = link;
  }
  if ($('#mix-panel')) {
    const mixes = new Map($$('[data-mix]').map(a => [a.dataset.mix, a]));
    const allSets = $$('.nm-range');
    const activeSet = allSets.find(s => s.dataset.family === params.get('of'));
    const view = ['compare', 'bespoke'].includes(params.get('view')) ? params.get('view') : 'range';
    for (const a of $$('[data-nm]')) {
      const current = a.dataset.nm === view;
      if (current) a.setAttribute('aria-current', 'page');
      $('#' + a.dataset.nm).hidden = !current;
    }
    for (const a of $$('.nm-series a')) {
      if (a.dataset.set === (activeSet?.dataset.family || '')) a.setAttribute('aria-current', 'page');
    }
    for (const section of allSets) section.hidden = !!activeSet && section !== activeSet;
    // Keep the collection controls within reach when following the HTML fragment fallback.
    for (const a of $$('.nm-series a, .nm-start .nm-links a')) {
      const link = new URL(a.href);
      link.hash = '';
      a.href = link;
    }
    if (activeSet && $$('[data-mix]', activeSet).length >= 2) {
      const anchor = $('[data-nm="compare"]');
      const link = new URL(anchor.href);
      link.searchParams.set('a', $('[data-mix]', activeSet).dataset.mix);
      link.searchParams.set('b', $$('[data-mix]', activeSet)[1].dataset.mix);
      anchor.href = link;
    }
    const seriesOf = a => $('h2', a.closest('.nm-range')).textContent;
    const caption = a => $('span small', a).textContent + ' ' + $('b', a).textContent;
    const identity = a => 'Euval · ' + seriesOf(a) + ' · ' + caption(a);
    function paint(image, mix) {
      image.parentElement.querySelector('.nm-unavailable')?.remove();
      image.hidden = false;
      image.src = $('img', mix).src;
    }

    // One point of selection, with a different context for a colour, a pair and a bespoke brief.
    const panel = $('#mix-panel');
    let current;
    function inspect(a) {
      current = a;
      $('h2', panel).textContent = caption(a);
      $('.nm-meta', panel).textContent = 'Euval · ' + seriesOf(a);
      paint($('img', panel), a);
      $('.nm-description', panel).textContent = $('p', a).textContent;
      for (const link of $$('a', panel)) {
        const u = new URL(link.href);
        u.searchParams.set(link.hasAttribute('data-custom-one') ? 'ref' : 'a', a.dataset.mix);
        link.href = u;
      }
      if (!panel.open) openPanel(panel);
      $('.nm-meta', panel).append(txt('span', ' · ' + caption(a), 'sr'));
      panel.scrollTop = 0;
      const at = new URL(location.href);
      if (at.hash.startsWith('#mix-')) {
        at.hash = '';
        history.replaceState(history.state, '', at);
      }
      update({ col: a.dataset.mix });
    }
    function step(n) {
      const items = $$('[data-mix]', current.closest('.nm-range'));
      inspect(items[(items.indexOf(current) + n + items.length) % items.length]);
    }
    for (const a of mixes.values()) {
      a.setAttribute('aria-haspopup', 'dialog');
      a.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        inspect(a);
      });
    }
    panel.addEventListener('close', () => {
      update({ col: null });
      if (document.activeElement === document.body) current?.focus({ preventScroll: true });
    });
    for (const b of $$('[data-step]', panel)) b.onclick = () => step(Number(b.dataset.step));
    panel.addEventListener('keydown', event => {
      if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
        event.preventDefault();
        step(event.key === 'ArrowRight' ? 1 : -1);
      }
    });
    $('[data-sample-one]').onclick = () => request(T('Αίτημα δείγματος', 'Sample request'), identity(current));
    const requested = mixes.get(params.get('col'));
    if (view === 'range' && requested && !requested.closest('.nm-range').hidden) {
      requested.focus({ preventScroll: true });
      inspect(requested);
    }

    const selectors = $$('#compare select');
    function pair() { return selectors.map(s => mixes.get(s.value)); }
    function renderPair(change) {
      if (selectors[0].value === selectors[1].value) {
        const options = [...selectors[1].options];
        selectors[1].value = options[(selectors[0].selectedIndex + 1) % options.length].value;
      }
      const sides = pair();
      for (const [i, select] of selectors.entries()) {
        const mix = sides[i];
        const block = select.closest('div');
        for (const option of select.options) option.disabled = option.value === sides[1 - i].dataset.mix;
        const link = $('a', block);
        link.href = mix.href;
        link.setAttribute('aria-label', identity(mix));
        paint($('img', block), mix);
        $('span', block).textContent = seriesOf(mix);
        $('.nm-description', block).textContent = $('p', mix).textContent;
      }
      // A printed code belongs to its own series. Move both selected cells together with their headings.
      for (const row of $$('#compare tr')) {
        const columns = $$('[data-for]', row);
        const shown = sides.map(a => columns.find(c => c.dataset.for === a.dataset.mix));
        row.hidden = shown.some(c => !c);
        if (row.hidden) continue;
        for (const cell of columns) cell.hidden = !shown.includes(cell);
        row.append(...shown);
      }
      const data = !!$('#compare tbody tr:not([hidden])');
      $('#compare .measure').hidden = !data;
      $('.nm-no-data').hidden = data;
      update({ a: selectors[0].value, b: selectors[1].value });
      if (change) {
        note(sides.map(identity).join(' · '));
      }
    }
    selectors.forEach((s, i) => {
      setSelect(s, params.get(i ? 'b' : 'a'));
      s.onchange = () => renderPair(true);
    });
    if (view === 'compare') renderPair(false);
    $('[data-pair]').onclick = () => request(T('Αίτημα δειγμάτων', 'Sample request'), pair().map(identity).join('\n'));

    const reference = $('#bespoke select');
    setSelect(reference, params.get('ref'));
    function previewReference() {
      const figure = $('.nm-reference');
      const mix = mixes.get(reference.value);
      figure.hidden = !mix;
      if (mix) {
        paint($('img', figure), mix);
        $('figcaption', figure).textContent = identity(mix);
      }
    }
    if (view === 'bespoke') previewReference();
    reference.onchange = () => {
      update({ ref: reference.value });
      previewReference();
    };
    $('[data-brief]').onclick = () => {
      const ref = mixes.get(reference.value);
      const lines = [ref ? identity(ref) : 'Euval · Terrazzo'];
      for (const field of $$('.nm-brief input, .nm-brief textarea')) {
        if (field.value.trim()) lines.push(field.labels[0].firstChild.textContent + ' · ' + field.value.trim());
      }
      request(T('Αίτημα για ειδικό μείγμα', 'Bespoke mix request'), lines.join('\n'));
    };
  }
}
