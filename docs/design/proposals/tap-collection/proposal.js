((ITEMS,COLLECTIONS)=>{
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
const normalize=s=>s.toLowerCase().normalize('NFD').replace(/\p{M}/gu,'').trim();
function request(title,item,documents=[],initial=""){
  const d=$('#request'),msg=$('textarea',d),files=$('#paperwork');
  $('#requesttitle').textContent=title;$('#selection').textContent=item;files.hidden=!documents.length;d.scrollTop=0;
  $$('label',files).forEach(n=>n.remove());
  if(documents.length){
    const labels=documents;
    for(const text of labels){
      const label=txt('label',text),c=document.createElement('input');
      c.type='checkbox';c.value=text;c.checked=text===initial;c.onchange=update;
      label.prepend(c);files.append(label)
    }
  }
  function update(){
    const docs=$$('input:checked',files).map(o=>o.value).join(', ');
    $('#send').href=email(title+' · '+item.split(' · ').slice(0,2).join(' · '),[title,item,docs,msg.value].filter(Boolean).join('\n\n'))
  }
  msg.oninput=update;update();openPanel(d);
}
// On the proposal stand the 31 models in the HTML feed the header search
// and list. The private catalogue preview also provides the other ranges.
const standOnly=!ITEMS;
if(standOnly){
  ITEMS=Object.fromEntries($$('.ox-card').map(card=>{
    const options=$$('tbody tr',card).map(row=>({
      id:row.dataset.finish,n:$('th',row).textContent,code:$('td a',row).textContent,photo:row.dataset.photo
    }));
    return [card.dataset.model,{name:'Octo X',brand:'Zucchetti',type:$('h3',card).textContent,options,handles:[],
      pic:options[0].photo,size:$('.ox-fact',card)?.textContent||'',code:options[0].code.split('.')[0]}];
  }));
}

const storeKey=standOnly?'deli.octo.review.1':'deli.taps.list.1';
let saved=[];
function loadList(){try{const list=JSON.parse(localStorage.getItem(storeKey));if(Array.isArray(list))saved=list.filter(entry=>entry&&Object.hasOwn(ITEMS,entry.id))}catch{}}
loadList();
function translateItem(stored){
  const q=new URLSearchParams(stored.params);
  return itemRef(stored.id,Object.fromEntries(q))
}
function reflect(){
  const c=$('.header-count');c.textContent=saved.length;c.hidden=!saved.length;
  for(let b of $$('[data-save-key]')){const active=saved.some(x=>x.key===b.dataset.saveKey);press(b,active);b.title=active?T('Αφαίρεση από τη λίστα','Remove from list'):T('Αποθήκευση στη λίστα','Save to list');b.setAttribute('aria-label',b.title+(b.dataset.code?' · '+b.dataset.code:''))}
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
  const localized=saved.map(translateItem);
  $('#asklist').href=email(T('Αίτημα για μπαταρίες','Faucet enquiry'),localized.map(x=>x.label).join('\n\n'));
  for(const x of localized){
    const row=txt('div',''),a=txt('a',''),cap=txt('span',x.title),del=txt('button','×','i-btn');
    const url=new URL(x.url,location.origin);if(url.origin!==location.origin)continue;
    url.pathname=url.pathname.replace(/^(\/en)?\/products\//,el?'/products/':'/en/products/');
    a.href=url;
    if(x.img){const im=new Image();im.src=x.img;im.alt='';a.append(im)}
    cap.append(txt('small',x.label.slice(x.title.length+3)+(x.picks.length&&!x.picks[0].s&&!x.picks[0].photo?' · '+T('Ενδεικτική φωτογραφία','Reference photograph'):'')));
    if(x.picks.length){
      const samples=txt('span','','mini');
      for(const finish of x.picks){if(!finish.s)continue;
        const d=txt('span','','dot'),icon=new Image();icon.src=finish.s;icon.alt='';d.append(icon);samples.append(d)
      }
      cap.append(samples)
    }
    a.append(cap);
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

const prefix=el?'':'/en';
const urlFor=(id)=>prefix+(ITEMS[id]?'/products/':'/collections/')+id+'/';
function otherLinks(query,hash=''){
  for(const a of $$('.fh-lang,.mnav a[lang],.foot a:last-child')){
    const u=new URL(a.href);u.search=query;u.hash=hash;a.href=u
  }
}
function itemRef(id,values={}){
  const p=ITEMS[id],fin=p.options.find(v=>v.id===values.fin),part=p.handles.find(v=>v.id===values.part);
  const params=new URLSearchParams();
  if(fin)params.set('fin',fin.id);
  if(part)params.set('part',part.id);
  const code=fin?.code||p.external||p.code;
  const label=[p.name,p.brand,p.type,p.size,fin?.n,code===p.name?'':code,p.built?T('Εντοιχισμένος μηχανισμός ','Built-in part ')+p.built:'',...(p.required||[]),part?T('Χωριστά • ','Separate item • ')+part.n+(part.code!==part.n?' · '+part.code:''):''].filter(Boolean).join(' · ');
  const path=urlFor(id)+(params.toString()?'?'+params:'');
  return {id,title:p.name,label,img:fin?.photo||fin?.s||p.pic,key:id+'?'+params.toString(),url:path,params:params.toString(),code,picks:[fin,part].filter(Boolean)}
}
const search=$('#header-search'),field=$('.find input');
let matches=[];
function find(){
  const q=normalize(field.value),nodes=[];
  for(const [id,p] of [...Object.entries(COLLECTIONS),...Object.entries(ITEMS)]){
    const isProduct=!!ITEMS[id];
    const norm=s=>normalize(s).replace(/\s+/g,'');
    const exact=[...p.options||[],...p.handles||[]].filter(o=>norm(o.n)===norm(q)||o.code&&norm(o.code)===norm(q));
    const hit=exact.length===1?exact[0]:null;
    const match=norm([p.name,p.brand,p.type,p.code,p.built,id,p.size,...[...p.options||[],...p.handles||[]].map(o=>o.n+' '+o.code)].join(' '));
    if(q&&!match.includes(norm(q)))continue;
    const a=txt('a',''),cap=txt('span',p.name),img=new Image();img.loading='lazy';img.src=p.pic;img.alt='';
    a.href=hit?itemRef(id,{[p.handles.includes(hit)?'part':'fin']:hit.id}).url:urlFor(id);
    cap.append(txt('small',isProduct?p.type+(hit?' · '+hit.n:''):p.brand));a.append(img,cap);nodes.push(a);
  }
  matches=nodes;$('.search-results').replaceChildren(...nodes);
  $('#matches').textContent=nodes.length?T('Αποτελέσματα','Results')+' · '+nodes.length:T('Δεν βρέθηκε προϊόν.','No product found.')
}
$('.hbtn--search').onclick=e=>{field.value='';find();openPanel(search,e.currentTarget);field.focus()};
field.oninput=find;
$('.find').onsubmit=e=>{e.preventDefault();matches[0]?.click()};
search.onkeydown=e=>{
  const choices=[field,...matches],j=choices.indexOf(document.activeElement);
  if(e.key==='Escape'&&field.value){e.preventDefault();field.value='';find();field.focus()}
  if(['ArrowUp','ArrowDown'].includes(e.key)){e.preventDefault();choices[(j+(e.key==='ArrowDown'?1:-1)+choices.length)%choices.length].focus()}
};
const viewer=$('#viewer');
let images=[],position=0;
function galleryView(items,k){
  images=items;position=(k+images.length)%images.length;
  const item=images[position],frame=$('#large'),a=$('.light-bottom a');
  if(item.render){frame.replaceChildren(item.render())}
  else {const img=new Image();img.alt=item.label;img.src=item.src;frame.replaceChildren(img)}
  $('.light-top span').textContent=images.length>1?String(position+1).padStart(2,'0')+' / '+String(images.length).padStart(2,'0'):'';
  $('.light-bottom>div').textContent=item.label;
  $('.light .steppers').hidden=images.length<2;
  a.hidden=!item.href;if(item.href){a.href=item.href;a.textContent=item.action||T('Στη συλλογή','View collection')}
  if(!viewer.open)openPanel(viewer)
}
swipe(viewer,d=>{if(images.length>1)galleryView(images,position+d)});
viewer.onclose=()=>{$('#large').replaceChildren();images=[]};
// The two references are the pair named in this photograph's caption.
const gallery=$('.ox-gallery'), slides=$$('figure',gallery);
let slide=0;
function step(dir){
  slide=(slide+dir+slides.length)%slides.length;
  slides.forEach((s,i)=>s.hidden=i!==slide);
  $('.ox-pager span').textContent=(slide+1)+' / '+slides.length;
}
$('.ox-pager').hidden=slides.length<2;
$('.ox-zoom').hidden=false;
$('.ox-zoom').onclick=()=>galleryView(slides.map(s=>({src:$('img',s).src,label:$('img',s).alt})),slide);
swipe(gallery,step);

const cards=$$('.ox-card'), tool=$('.ox-tools'), finder=$('#finder'), filters=$('.ox-filter');
const query=$('[name=cod]'), more=$('.ox-more'), picker=$('#quick'), keep=$('.ox-keep');
const value=name=>$('input[name="'+name+'"]:checked')?.value||'';
function select(name,v){
  const radio=$$('input[name="'+name+'"]').find(input=>input.value===v);
  if(radio)radio.checked=true;
  return !!radio;
}
const current=(card,fin)=>$$('tbody tr',card).find(row=>row.dataset.finish===fin);
const plain=text=>normalize(text).replace(/[^a-z0-9]/g,'');
const listOf=card=>$$('tbody tr',card);
const modelById=new Map(cards.map(c=>[c.dataset.model,c]));
const codeOf=row=>$('td a',row).textContent;
const nameOf=row=>$('th',row).textContent;
const urlOf=row=>$('td a',row).getAttribute('href');
const codeIndex=new Map(cards.flatMap(c=>listOf(c).map(row=>[plain(codeOf(row)),row])));
const finishName=id=>nameOf(current(cards[0],id));
let limit=12,selected,detail;
function showPicture(root,row){
  const target=$('.ox-shape',root),img=$('img',target);
  const {photo,alt,frame}=row.dataset;
  if(img.getAttribute('src')===photo)return;
  // All 186 originals are square. Use the maker's own image and its matching crop.
  frame.split(',').forEach((v,i)=>target.style.setProperty('--'+['ar','iw','ih','ix','iy'][i],v+(i?'%':'')));
  img.alt=alt;
  img.src=photo;
}
function asArticle(card,row){
  return itemRef(card.dataset.model,{fin:row.dataset.finish});
}
function labelSave(button,ref){
  button.dataset.code=ref.code;
  button.dataset.saveKey=ref.key;
  button.onclick=()=>{save(ref);if(button===keep)paintKeep()};
}
function paintKeep(){
  const yes=keep.getAttribute('aria-pressed')==='true';
  $('span',keep).textContent=yes?T('Στη λίστα','Saved'):T('Προσθήκη στη λίστα','Add to list');
}
function selectPick(fin){
  select('pick-fin',fin);
  const row=current(selected,fin);
  detail=asArticle(selected,row);
  showPicture(picker,row);
  $('.ox-ref small').textContent='';
  $('.ox-current',picker).textContent=nameOf(row);
  $('.ox-code',picker).textContent=codeOf(row);
  $('.ox-full',picker).href=urlOf(row);
  labelSave(keep,detail);reflect();paintKeep();
}
function showPick(card,fin){
  selected=card;
  $('#pick-title').textContent=$('h3',card).textContent;
  const fact=$('.ox-fact',picker);
  fact.textContent=$('.ox-fact',card)?.textContent||'';
  fact.hidden=!fact.textContent;
  selectPick(fin);
  openPanel(picker);picker.scrollTop=0;
}
$('.ox-choice').onchange=()=>selectPick(value('pick-fin'));
$('.ox-ask').onclick=()=>request(T('Αίτημα πληροφοριών','Product enquiry'),detail.label);
$('.ox-ref button').onclick=async()=>{
  const text=detail.code,status=$('.ox-ref small');
  try{await navigator.clipboard.writeText(text);if(detail.code===text)status.textContent=T('Αντιγράφηκε','Copied')}
  catch{getSelection().selectAllChildren($('.ox-code',picker));status.textContent=T('Επιλέχθηκε','Selected')}
};
$('#enquiry').onclick=e=>{e.preventDefault();request(T('Αίτημα καταλόγου','Catalogue request'),'Zucchetti · Octo X')};
$$('[data-pick]').forEach(a=>{
  // Two small cutouts can load after the main photograph to keep the first tap instant.
  window.addEventListener('load',()=>{
    const row=current(modelById.get(a.dataset.pick),new URL(a.href).searchParams.get('fin'));
    const photo=new Image();photo.fetchPriority='low';photo.src=row.dataset.photo;
  },{once:true});
  a.setAttribute('aria-haspopup','dialog');
  a.onclick=e=>{
    if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||e.button!==0)return;
    e.preventDefault();showPick(modelById.get(a.dataset.pick),new URL(a.href).searchParams.get('fin'));
  };
});
for(const card of cards){
  $('.ox-data',card).hidden=true;
  const see=$('.ox-see',card);
  see.hidden=false;
  see.onclick=()=>showPick(card,card.dataset.chosen);
  $('.ox-save',card).hidden=false;
}
function setPanel(open){
  finder.hidden=!open;filters.setAttribute('aria-expanded',String(open));
}
function closeFinder(){
  setPanel(false);
  filters.focus({preventScroll:true});
  if(filters.getBoundingClientRect().top<$('.fh').offsetHeight)topOf($('#browse'));
}
filters.onclick=()=>{setPanel(finder.hidden);if(!finder.hidden)query.focus({preventScroll:true})};
$('[data-apply]').onclick=closeFinder;
tool.onkeydown=e=>{
  if(!finder.hidden&&e.key==='Escape'){e.preventDefault();closeFinder()}
  if(e.target===query&&e.key==='Enter'){e.preventDefault();closeFinder()}
};
const message=$('.ox-notice');
function notice(text=''){message.textContent=text;message.hidden=!text}
function updateAddress(){
  const q=new URLSearchParams();
  for(const name of ['typ','mnt','prj','fin'])if(value(name)&&(name!=='fin'||value(name)!=='x'))q.set(name,value(name));
  if(query.value.trim())q.set('cod',query.value.trim());
  if(limit>12)q.set('show',limit);
  const u=new URL(location.href);u.search=q;
  if(u.href!==location.href)history.replaceState(history.state,'',u);
  otherLinks(q,q.size||location.hash==='#browse'?'browse':'');
}
function refresh(){
  if(!message.dataset.error)notice();
  const exact=codeIndex.get(plain(query.value));
  if(exact)select('fin',exact.dataset.finish);
  const typ=value('typ'),mnt=value('mnt'),prj=value('prj'),fin=value('fin');
  const raw=query.value.trim(),needle=plain(raw);
  const matches=cards.filter(card=>{
    const d=card.dataset;
    if(typ&&!d.uses.split(' ').includes(typ)||mnt&&!d.forms.split(' ').includes(mnt)||prj&&d.size!==prj)return false;
    return !raw||!!needle&&listOf(card).some(r=>plain(codeOf(r)).includes(needle));
  });
  // Show different uses in the opening twelve. A filtered or expanded set
  // goes back to catalogue order so similar models sit beside one another.
  const overview=!typ&&!mnt&&!prj&&!raw&&limit===12;
  const visible=new Set(overview?matches.filter(card=>card.hasAttribute('data-preview')):matches.slice(0,limit));
  for(const card of cards){
    card.hidden=!visible.has(card);
    if(card.hidden||card.dataset.chosen===fin)continue;
    card.dataset.chosen=fin;
    const row=current(card,fin),ref=asArticle(card,row);
    $('.ox-product',card).href=urlOf(row);
    $('.ox-code',card).textContent=codeOf(row);
    showPicture(card,row);
    labelSave($('.ox-save',card),ref);
  }
  $('.ox-current',tool).textContent=finishName(fin);
  const count=matches.length;
  $('.ox-total').textContent=count+' '+(count===1?T('μοντέλο','model'):T('μοντέλα','models'));
  $('.ox-empty').hidden=!!count;
  $('[data-apply] span').textContent=count;
  more.hidden=count<=limit;
  $('span',more).textContent='('+(count-visible.size)+')';
  const other=[mnt,prj,raw].filter(Boolean).length;
  $('small',filters).hidden=!other;$('small',filters).textContent='('+other+')';
  $('.ox-clear').hidden=!(typ||other||fin!=='x');
  reflect();updateAddress();
}
function changed(e){
  limit=12;message.dataset.error='';
  if(e.target.name==='fin'&&codeIndex.has(plain(query.value)))query.value=codeIndex.get(plain(query.value)).closest('article').dataset.model.split('-').pop().toUpperCase();
  if(e.target.name==='typ'){
    select('mnt','');select('prj','');query.value='';setPanel(false);
    e.target.parentNode.scrollIntoView({block:'nearest',inline:'nearest',behavior:'instant'});
  }
  refresh();
}
tool.onchange=e=>{if(e.target.type==='radio')changed(e)};
query.oninput=changed;
$$('[data-reset]').forEach(button=>button.onclick=()=>{
  ['typ','mnt','prj'].forEach(name=>select(name,''));
  select('fin','x');query.value='';limit=12;message.dataset.error='';refresh();
  if(!finder.hidden)query.focus();else $('.ox-uses :checked').focus();
});
more.onclick=()=>{
  const first=cards.find(c=>c.hidden);
  limit=cards.length;refresh();
  const next=first;
  if(next){$('a',next).focus({preventScroll:true});topOf(next)}
};
function restore(){
  message.dataset.error='';
  const q=new URLSearchParams(location.search);
  const inputs=[...q.keys()].filter(k=>['fin','sample'].includes(k)||k.startsWith('fin['));
  select('fin','x');
  if(inputs.length&&(inputs.length!==1||inputs[0].includes('[')||!select('fin',q.get(inputs[0])))){
    message.dataset.error='invalid';
    notice(T('Μη έγκυρο φινίρισμα. Εμφανίζεται το βουρτσισμένο ατσάλι.','Invalid finish. Showing brushed stainless steel.'));
  }
  select('typ','');select('mnt','');select('prj','');
  select('typ',(q.get('typ')||q.get('use')||'').replace(/-mixer$/,'').replace(/^extras$/,'other'));
  select('mnt',q.get('mnt')||'');
  select('prj',(q.get('prj')||'').replace(/[^0-9]/g,''));
  query.value=(q.get('cod')||'').slice(0,64);
  limit=Number(q.get('show'))>=cards.length?cards.length:12;
  setPanel(!!(value('mnt')||value('prj')||query.value));
  tool.hidden=false;refresh();
  const group=$('.ox-uses'),hit=$(':checked',group).parentNode;
  if(hit.offsetLeft+hit.offsetWidth>group.clientWidth)group.scrollLeft=hit.offsetLeft-group.clientWidth/2;
}
restore();
window.addEventListener('popstate',restore);

})(typeof ITEMS==='undefined'?null:ITEMS,typeof COLLECTIONS==='undefined'?{}:COLLECTIONS);
