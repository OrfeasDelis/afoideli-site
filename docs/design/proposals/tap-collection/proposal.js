/* Only the proposal's local review state. Nothing here posts to WordPress. */
(() => {
  const one = (q,root=document) => root.querySelector(q)
  const all = (q,root=document) => [...root.querySelectorAll(q)]
  const t = (el,en) => document.documentElement.lang === 'en' ? en : el
  const menu = one('#menu-panel')
  const panel = one('#s-tools')
  const title = one('h2',panel)
  const content = one('.s-panel',panel)
  const full = one('#s-full')
  const opening = one('.s-gallery')
  const slides = all('figure',opening)
  const primary = one('.s-view', opening)
  let current = 0
  opening.classList.add('is-on')
  const show = n => {
    current = (n+slides.length)%slides.length
    slides.forEach((f,i)=>{
      f.hidden = i !== current
      if (i===current) one('img',f).loading='eager'
    })
    const cur = slides[current]
    if (full.open) {
      one('img',full).src = one('img',cur).src
      one('img',full).alt = one('img',cur).alt
      one('.s-line',full).textContent=one('.s-line',cur).textContent
    }
    all('.s-index').forEach(x=>x.textContent=current+1)
    one('.s-live').textContent=one('.s-line',cur).textContent
  }
  show(0)
  ;[full,opening].forEach(box=>{
    let x,y,swiped = false
    box.addEventListener('touchstart',e=>{
      x=e.touches[0].clientX; y=e.touches[0].clientY; swiped=false
    },{passive:true})
    box.addEventListener('touchend',e=>{
      const dx=x-e.changedTouches[0].clientX
      swiped=Math.abs(dx)>50 && Math.abs(dx)>Math.abs(y-e.changedTouches[0].clientY)
      if(swiped) show(current+(dx>0?1:-1))
    },{passive:true})
    box.addEventListener('click',e=>{
      const step=e.target.closest('[data-step]')
      if(step) {
        show(current+Number(step.dataset.step))
        if(box===opening) one('[data-step="'+step.dataset.step+'"]',slides[current]).focus({preventScroll:true})
      } else if(e.target.closest('.s-view')&&!swiped) {full.showModal();show(current)}
      swiped=false
    })
    box.addEventListener('keydown',e=>{
      if(!['ArrowLeft','ArrowRight'].includes(e.key))return
      e.preventDefault()
      const origin=e.target.closest('[data-step]')
      show(current+(e.key==='ArrowRight'?1:-1))
      if(box===opening)one(origin?'[data-step="'+origin.dataset.step+'"]':'.s-view',slides[current]).focus({preventScroll:true})
    })
  })
  full.addEventListener('close',()=>one('.s-view',slides[current]).focus({preventScroll:true}))
  ;[full,menu,panel].forEach(d=>{
    one('[data-close]',d).onclick=()=>d.close()
    d.addEventListener('click',e=>{
      const rect=d.getBoundingClientRect()
      if(e.target===d&&(e.clientX>rect.right||e.clientX<rect.left||e.clientY>rect.bottom||e.clientY<rect.top))d.close()
    })
  })
  const trigger=one('#menu-toggle')
  trigger.onclick=()=>{menu.showModal();trigger.setAttribute('aria-expanded','true')}
  menu.addEventListener('close',()=>trigger.setAttribute('aria-expanded','false'))
  all('.fm-tabs button').forEach(b=>b.onclick=()=>{
    all('.fm-tabs button').forEach(x=>{
      x.setAttribute('aria-pressed',x===b)
      one('#'+x.getAttribute('aria-controls')).hidden=b!==x
    })
  })
  const make=(tag,label='',cls='')=>{
    const a=document.createElement(tag);a.textContent=label;a.className=cls;return a
  }
  const open=name=>{
    title.textContent=name; content.replaceChildren()
    if(menu.open)menu.close()
    if(!panel.open)panel.showModal()
  }
  const search=one('.hbtn--search')
  search.setAttribute('aria-controls',panel.id)
  search.onclick=()=>{
    open(search.getAttribute('aria-label'))
    const q=make('input'), list=make('div')
    q.type='search';q.placeholder=t('Αναζήτηση στη συλλογή','Search this collection')
    q.setAttribute('aria-label',q.placeholder);content.append(q,list);q.focus()
    const clean=x=>x.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').trim()
    const items=all('.study h1,.study h2,.study h3,.study a[href*="/products/"],.study label').filter(x=>x.textContent.trim())
    const run=()=>{
      list.replaceChildren()
      const lines=new Set()
      items.forEach(el=>{
        const text=el.textContent.replace(/\s+/g,' ').trim()
        if(!clean(text).includes(clean(q.value))||lines.has(text)||lines.size>=20)return
        lines.add(text)
        const row=make('button',text,'s-row')
        row.onclick=()=>{
          panel.close()
          if(el.matches('label'))el.click()
          let target=el
          while(target&&!target.getClientRects().length)target=target.parentElement
          if(target){target.scrollIntoView({block:'center'});target.setAttribute('tabindex','-1');target.focus({preventScroll:true})}
        }
        list.append(row)
      })
      if(!lines.size)list.append(make('p',t('Δεν βρέθηκε αποτέλεσμα.','No results.')))
    }
    q.oninput=run;run()
  }
  const state={save:new Map(),board:new Map()}
  const saved=t('Λίστα επιλογών','Saved products')
  const sync=()=>{
    all('[data-action="save"],[data-action="board"]').forEach(button=>{
      const active=state[button.dataset.action].has(button.dataset.item)
      button.setAttribute('aria-pressed',active)
      const mark=one('[data-icon]',button)
      if(mark)mark.textContent=active?'✓':'+'
      else if(button.dataset.action==='save'&&!button.children.length)button.textContent=button.textContent.replace(/^[+✓]/,active?'✓':'+')
    })
    all('.fm-saved [data-count],.fh-saved [data-count]').forEach(x=>{x.dataset.count=state.save.size;x.textContent=state.save.size})
    one('.fh-saved').setAttribute('aria-label',saved+' ('+state.save.size+')')
  }
  sync()
  window.addEventListener('study:selection',sync)
  new MutationObserver(sync).observe(one('.study'),{attributes:true,subtree:true,attributeFilter:['data-item']})
  const form=one('#enquiry form'), message=one('textarea',form)
  const ask=(label,hint='')=>{
    const type=/δείγμα|δειγμ|sample/i.test(hint+label)?'samples':/ραντεβού|appointment|showroom/i.test(hint+label)?'showroom':'info'
    one('input[name=type][value='+type+']',form).checked=true
    const lines=message.value.split('\n').filter(Boolean)
    if(!lines.includes(label))lines.push(label)
    message.value=lines.join('\n')
    one('#enquiry').scrollIntoView({block:'start'})
    message.focus({preventScroll:true})
  }
  const review=()=>{
    open(t('Προεπισκόπηση αιτήματος','Enquiry preview'))
    content.append(make('p',message.value||one('h1').textContent,'s-row'),make('p',t('Δεν στάλθηκε μήνυμα.','No message has been sent.')))
  }
  form.addEventListener('submit',e=>{e.preventDefault();review()})
  one('.s-preview',form).onclick=review
  const view=kind=>{
    open(kind==='board'?'Moodboard':saved)
    const items=state[kind]
    items.forEach((src,item)=>{
      const row=make('div','','s-row')
      if(src){const img=make('img');img.src=src;img.alt='';row.append(img)}
      const remove=make('button','×')
      remove.setAttribute('aria-label',t('Αφαίρεση','Remove')+' · '+item)
      remove.onclick=()=>{items.delete(item);sync();view(kind);one('.s-close',panel).focus()}
      row.append(make('span',item),remove);content.append(row)
    })
    if(!items.size)content.append(make('p',t('Δεν έχετε προσθέσει ακόμη επιλογές.','You haven’t added a selection yet.')))
    if(items.size){
      const enquire=make('button',t('Ρωτήστε για τις επιλογές','Ask about selections'),'s-link')
      enquire.onclick=()=>{panel.close();ask([...items.keys()].join('\n'))}
      content.append(enquire)
    }
    const change=make('button',kind==='board'?saved:'Moodboard','s-link')
    change.onclick=()=>view(kind==='board'?'save':'board')
    content.append(make('div'))
    content.lastChild.append(change)
  }
  all('.fh-saved,.fm-saved').forEach(b=>b.onclick=()=>view('save'))
  let timer
  const alert=one('.s-alert')
  document.addEventListener('click',e=>{
    const b=e.target.closest('[data-action]')
    if(!b||!b.closest('.study'))return
    const {action,item,image}=b.dataset
    if(!item)return
    if(action==='enquire'){ask(item,b.textContent);return}
    const items=state[action]
    if(!items)return
    const removing=items.has(item)
    if(removing)items.delete(item)
    else items.set(item,image)
    sync()
    if(action==='board'){view('board');return}
    alert.textContent=removing?t('Αφαιρέθηκε','Removed'):t('Αποθηκεύτηκε','Saved')
    const link=make('button',saved,'s-link')
    link.onclick=()=>{alert.replaceChildren();view('save')}
    alert.append(link)
    clearTimeout(timer);timer=setTimeout(()=>alert.replaceChildren(),4000)
  })
})()

;
(() => {
  'use strict';
  const one = (q, root = document) => root.querySelector(q);
  const all = (q, root = document) => Array.from(root.querySelectorAll(q));
  const stage = one('.no-stage'), models = one('.no-models');
  if (!stage || !models) return;

  const filter = one('.no-search', models);
  const controls = all('select, input', filter);
  const fields = Object.fromEntries(controls.map(el => [el.name, el]));
  const groups = all('.no-group', models);
  const cards = all('.no-card', models);
  const data = new Map();
  const quick = one('.no-quick', models);
  const ready = typeof quick.showModal === 'function';
  const finishSelect = one('select', quick);
  const copy = one('.no-copy', quick);
  const copyLabel = copy.textContent;
  const manual = one('textarea', quick);
  const clean = s => s.toUpperCase().replace(/[^A-Z0-9]/g, '');
  const gold = one('input[checked]', stage).value;
  const choices = all('input[type="radio"]', stage);
  const sync = () => window.dispatchEvent(new Event('study:selection'));

  for (const card of cards) {
    const link = one('.no-product', card);
    const button = one('.no-open', card);
    const rows = all('tbody tr', card).map(row => ({
      id: row.dataset.finish,
      name: row.cells[0].textContent,
      code: row.cells[1].textContent,
      picture: row.dataset.picture
    }));
    data.set(card, {
      link, button, rows, url: link.getAttribute('href'),
      label: button.textContent, name: one('h4', card).textContent,
      initial: one('.no-ref', card).innerHTML,
      reference: one('caption', card).textContent,
      prefix: one('[data-item]', card).dataset.item.split(' · ').slice(0, 2).join(' · '),
      body: one('[data-nobody]', card)?.textContent || '',
      variant: rows[0]
    });
    if (ready) {
      button.hidden = false;
      one('details', card).hidden = true;
      button.addEventListener('click', () => show(card));
    }
  }

  const pilot = cards.find(card => data.get(card).url === one('.no-article', stage).getAttribute('href').split('?')[0]);
  const example = data.get(pilot);
  const urlFor = (item, variant) => item.url + '?fin=' + encodeURIComponent(variant.id);
  const article = (item, variant) => variant.code + (item.body ? ' + ' + item.body : '');
  function bind(root, item, variant) {
    for (const btn of all('[data-action]', root)) {
      btn.dataset.item = [item.prefix, variant.name, article(item, variant)].join(' · ');
      if (btn.dataset.action !== 'enquire') {
        if (variant.picture) btn.dataset.image = variant.picture;
        else delete btn.dataset.image;
      }
    }
  }
  function display(root, item, variant) {
    const image = one('img', root);
    const pictured = variant.picture ? variant : item.rows[0];
    if (image.getAttribute('src') !== pictured.picture) image.setAttribute('src', pictured.picture);
    image.alt = item.name + ' · ' + pictured.name;
    const caption = one('figcaption', root);
    if (caption) caption.hidden = !!variant.picture;
  }
  function renderExample(id) {
    const choice = example.rows.find(r => r.id === id);
    choices.find(input => input.value === id).checked = true;
    display(one('.no-display', stage), example, choice);
    one('.no-current', stage).textContent = choice.name;
    one('dd', stage).textContent = choice.code;
    one('.no-article', stage).href = urlFor(example, choice);
    bind(stage, example, choice);
  }
  for (const input of choices) input.addEventListener('change', () => renderExample(input.value));
  one('fieldset', stage).hidden = false;
  one('.no-see', stage).addEventListener('click', e => {
    if (e.metaKey || e.ctrlKey || e.altKey || e.shiftKey) return;
    fields.fin.value = choices.find(input => input.checked).value;
    refresh();
  });

  function selectCard(card, item, variant, chosen) {
    item.variant = variant;
    item.link.href = chosen ? urlFor(item, variant) : item.url;
    const ref = one('.no-ref', card);
    if (chosen) ref.textContent = article(item, variant);
    else ref.innerHTML = item.initial;
    one('.no-open', card).textContent = chosen ? variant.name : item.label;
    one('.no-open', card).setAttribute('aria-label', item.name + ' · ' + one('.no-open', card).textContent);
    display(card, item, variant);
    bind(card, item, variant);
  }

  // Group limits apply after filtering so a match can never hide behind 32 unrelated cards.
  function limit(group, expanded) {
    const matches = all('.no-card', group).filter(card => !card.hasAttribute('data-miss'));
    const count = matches.length;
    const more = one('.no-more', group);
    more.hidden = count <= 8;
    more.setAttribute('aria-expanded', String(expanded));
    more.textContent = expanded ? models.dataset.less : models.dataset.all + ' (' + count + ')';
    group.hidden = !count;
    one('h3 span', group).textContent = count;
    matches.forEach((card, i) => { card.hidden = !expanded && i >= 8; });
    return count;
  }
  for (const group of groups) {
    const more = one('.no-more', group);
    more.addEventListener('click', () => {
      const expand = more.getAttribute('aria-expanded') !== 'true';
      limit(group, expand);
      if (expand) all('.no-card:not([hidden]) a', group)[8]?.focus();
      else more.focus();
    });
  }
  const parse = () => Object.fromEntries(controls.map(el => [el.name, el.name === 'cod' ? clean(el.value) : el.value]));
  function refresh(push = true) {
    const state = parse();
    if (push) {
      const url = new URL(location.href);
      for (const [k,v] of Object.entries(state)) v ? url.searchParams.set(k,v) : url.searchParams.delete(k);
      if (url.href !== location.href) {
        try {
          if (document.activeElement === fields.cod) history.replaceState(null, '', url.href);
          else history.pushState(null, '', url.href);
        } catch { /* A local file preview may restrict history. */ }
      }
    }
    for (const card of cards) {
      const item = data.get(card);
      const same = ['typ','mnt','prj'].every(k => !state[k] || state[k] === card.dataset[k]);
      const byFinish = item.rows.filter(row => !state.fin || row.id === state.fin);
      const match = byFinish.filter(row => clean(article(item,row)).includes(state.cod));
      const found = same && match.length > 0;
      card.toggleAttribute('data-miss', !found);
      card.hidden = !found;
      if (found) {
        const picked = !!state.fin || (state.cod && match.length === 1);
        selectCard(card, item, picked ? match[0] : item.rows[0], picked);
      }
    }
    const count = groups.reduce((n, group) => n + limit(group, false), 0);
    one('.no-count', models).textContent = count + ' ' + (count === 1 ? models.dataset.one : models.dataset.many);
    one('.no-count', models).hidden = count === 0;
    one('.no-miss', models).hidden = count !== 0;
    sync();
  }
  function restore() {
    const params = new URLSearchParams(location.search);
    for (const el of controls) {
      el.value = params.get(el.name) || '';
      if (el.selectedIndex === -1) el.value = '';
    }
    renderExample(fields.fin.value || gold);
    refresh(false);
  }
  for (const el of controls) {
    el.addEventListener(el === fields.cod ? 'input' : 'change', () => {
      if (el === fields.fin) renderExample(el.value || gold);
      refresh();
    });
  }
  one('button', filter).addEventListener('click', () => {
    controls.forEach(el => { el.value = ''; });
    renderExample(gold);
    refresh();
    fields.cod.focus({preventScroll:true});
  });
  window.addEventListener('popstate', restore);

  // The dialog keeps its own finish, leaving search and the other model choices intact.
  let current;
  function paint() {
    const item = data.get(current);
    const variant = item.rows[finishSelect.selectedIndex];
    const target = one('.no-quicklink', quick);
    target.href = urlFor(item, variant);
    target.textContent = target.dataset.go + " " + one("h4 span", current).textContent;
    one('.no-order span', quick).textContent = one('thead th:last-child', current).textContent;
    one('.no-order strong', quick).textContent = variant.code;
    display(quick, item, variant);
    bind(quick, item, variant);
    copy.textContent = copyLabel;
    manual.parentElement.hidden = true;
    sync();
  }
  function show(card) {
    current = card;
    const item = data.get(current);
    one('#no-title', quick).textContent = item.name;
    one('.no-meta', quick).replaceChildren(one('dl', current).cloneNode(true));
    one('figure', quick).replaceChildren(...Array.from(one('figure', current).children, node => node.cloneNode(true)));
    finishSelect.replaceChildren(...item.rows.map(row => new Option(row.name, row.id)));
    finishSelect.value = item.variant.id;
    paint();
    quick.showModal();
    quick.scrollTop = 0;
  }
  finishSelect.addEventListener('change', paint);
  one('.no-close', quick).addEventListener('click', () => quick.close());
  quick.addEventListener('click', e => {
    if (e.target.closest('[data-action]:not([data-action="save"])')) quick.close();
    if (e.target === quick) {
      const {top,right,bottom,left} = quick.getBoundingClientRect();
      if (e.clientX < left || e.clientX > right || e.clientY < top || e.clientY > bottom) quick.close();
    }
  });
  copy.addEventListener('click', async () => {
    const text = [one('[data-item]', quick).dataset.item, ...all('.no-meta dl div', quick).map(el => Array.from(el.children, d => d.textContent).join(' · '))].join('\n');
    try {
      await navigator.clipboard.writeText(text);
      copy.textContent = copy.dataset.done;
    } catch {
      manual.parentElement.hidden = false;
      manual.value = text;
      manual.focus();
      manual.select();
    }
  });
  restore();
  filter.hidden = false;
  models.classList.add('no-ready');
  stage.classList.add('no-ready');
})();
