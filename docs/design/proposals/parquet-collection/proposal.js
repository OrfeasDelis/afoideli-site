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
;(() => {
  const shades = document.querySelector('.wood-shades')
  const options = document.querySelector('.wood-options')
  const tech = document.querySelector('.wood-tech')
  if (!shades || !options || !tech) return

  const rows = [...tech.querySelectorAll('tbody tr')]
  const formats = [...options.querySelectorAll('.wood-formats input')]
  const grades = [...options.querySelectorAll('.wood-grades input')]
  const scenes = [...shades.querySelectorAll('.wood-scenes figure')]
  const help = options.querySelector('.wood-help')
  const sample = shades.querySelector('button')
  const image = shades.querySelector('.wood-copy img')
  const status = tech.querySelector('[role="status"]')
  const actions = tech.querySelectorAll('.wood-actions button')

  function update() {
    const tone = shades.querySelector('input:checked').value
    const figure = scenes.find(el => el.dataset.tone === tone)
    const matching = rows.filter(el => el.dataset.tone === tone)
    if (!figure || !matching.length) return
    const name = figure.querySelector('figcaption').textContent
    const strip = figure.querySelector('.wood-board img')
    scenes.forEach(el => { el.hidden = el !== figure })
    if (image.getAttribute('src') !== strip.getAttribute('src')) {
      image.src = strip.getAttribute('src')
      image.alt = strip.alt
    }
    const heading = shades.querySelector('.wood-name')
    if (heading.textContent !== name) heading.textContent = name
    sample.dataset.item = [sample.textContent, 'Impregnati', name].join(' · ')

    // Filter the actual rows at each step. An absent combination has no code.
    function resolve(inputs, field, candidates) {
      inputs.forEach(input => {
        input.disabled = !candidates.some(row => row.dataset[field] === input.value)
        if (field === 'format') input.closest('label').hidden = input.disabled
      })
      const current = inputs.find(input => input.checked && !input.disabled) ||
        inputs.find(input => !input.disabled)
      if (!current) return []
      current.checked = true
      return candidates.filter(row => row.dataset[field] === current.value)
    }
    const formatRows = resolve(formats, 'format', matching)
    const [active] = resolve(grades, 'grade', formatRows)
    rows.forEach(row => {
      row.hidden = row !== active
      if (row === active) row.setAttribute('aria-current', 'true')
      else row.removeAttribute('aria-current')
    })
    const note = [...help.querySelectorAll('p')].find(el => el.dataset.limited === tone)
    help.hidden = !note || (tone === 'noce-scuro' && formatRows.length === grades.length)
    help.querySelectorAll('p').forEach(el => { el.hidden = el !== note })
    help.querySelector('button').dataset.item = note ? ['Impregnati', name, note.dataset.reference].join(' · ') : ''
    if (!active) {
      actions.forEach(button => { button.disabled = true })
      status.textContent = ''
      return
    }
    const [code, colour, format, grade] = [...active.cells].map(cell => cell.textContent)
    const item = ['Impregnati', colour, format, grade, code].join(' · ')
    status.textContent = item
    actions.forEach(button => {
      button.disabled = false
      button.dataset.item = item
      if (button.dataset.action !== 'enquire') button.dataset.image = strip.getAttribute('src')
    })
  }
  update()
  tech.querySelector('.wood-table').removeAttribute('tabindex')
  for (const part of [shades, options, tech]) part.classList.add('is-wood-ready')
  shades.addEventListener('change', update)
  options.addEventListener('change', update)
})()
