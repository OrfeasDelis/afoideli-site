/* Local design review. The live catalogue supplies search, enquiries, lists and Moodboards. */
(() => {
  const one = (selector, root = document) => root.querySelector(selector)
  const all = (selector, root = document) => [...root.querySelectorAll(selector)]
  const en = document.documentElement.lang === 'en'
  const t = (el, english) => en ? english : el
  const params = new URLSearchParams(location.search)
  const cycle = (n, length) => (n + length) % length
  const enhance = root => all('[data-enhance]', root).forEach(el => { el.hidden = false })
  const langLinks = all('a[hreflang]').map(el => [el, el.getAttribute('href')])
  const keepLanguage = suffix => langLinks.forEach(([a, base]) => a.setAttribute('href', base + suffix))
  const menu = one('#menu-panel')
  const tools = one('#s-tools')
  const panel = one('.s-panel')
  const element = (tag, text, cls = '') => {
    const node = document.createElement(tag)
    node.textContent = text
    node.className = cls
    return node
  }
  function dialog(title) {
    if (menu.open) menu.close()
    one('#s-panel-title').textContent = title
    panel.replaceChildren()
    if (!tools.open) tools.showModal()
  }
  for (const modal of all('dialog')) {
    one('[data-close]', modal).onclick = () => modal.close()
    modal.addEventListener('click', event => {
      if (event.target !== modal) return
      const box = modal.getBoundingClientRect()
      if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) modal.close()
    })
  }
  const trigger = one('#menu-toggle')
  trigger.onclick = () => {
    trigger.setAttribute('aria-expanded', 'true')
    menu.showModal()
  }
  menu.onclose = () => trigger.setAttribute('aria-expanded', 'false')
  for (const tab of all('.fm-tabs button')) {
    tab.onclick = () => all('.fm-tabs button').forEach(button => {
      button.setAttribute('aria-pressed', button === tab)
      one('#' + button.getAttribute('aria-controls')).hidden = button !== tab
    })
  }

  // Buttons, arrow keys and horizontal swipes share a single step.
  function stepping(box, move) {
    all('[data-step]', box).forEach(button => { button.onclick = () => move(Number(button.dataset.step)) })
    box.addEventListener('keydown', event => {
      if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return
      event.preventDefault()
      move(event.key === 'ArrowRight' ? 1 : -1)
    })
    let start
    box.addEventListener('touchstart', event => {
      start = event.touches.length === 1 ? event.touches[0] : null
    }, { passive: true })
    box.addEventListener('touchend', event => {
      if (!start) return
      const dx = event.changedTouches[0].clientX - start.clientX
      const dy = event.changedTouches[0].clientY - start.clientY
      if (Math.abs(dx) > Math.max(48, Math.abs(dy) * 1.4)) move(dx < 0 ? 1 : -1)
      start = null
    }, { passive: true })
  }

  const home = t('shading.html','shading-en.html')
  const detail = one('.op-collection')
  const path = id => id === 'emisferi' ? t('index.html','en.html') : id + t('.html','-en.html')
  const linkTo = item => path(item.page) + '?' + new URLSearchParams({model:item.model,col:item.col})
  const normalClick = event => !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey

  // Keep the grid in place while changing the picture on the cards.
  const cards = all('.td-grid .td-card')
  if (cards.length) {
    const form = one('#filters')
    const toggle = one('.tl-filter')
    const choices = all('input',form)
    const views = all('[data-view]')
    let kind, applied
    const values = () => new URLSearchParams(new FormData(form))
    const variants = new Map(cards.map(card => [card,all('span',one('template',card).content)]))
    const matches = (card,q) => variants.get(card).find(option => {
      const sizes = q.getAll('size')
      const colours = q.getAll('colour')
      const {size,finish} = option.dataset
      return (!sizes.length || sizes.includes(size)) &&
        (!colours.length || colours.some(c => finish === c || finish.startsWith(c + ' ')))
    })
    function count() {
      const q = values()
      one('output',form).textContent = '(' + cards.filter(c => matches(c,q)).length + ')'
    }
    const showForm = open => {
      form.hidden = !open
      toggle.setAttribute('aria-expanded', open)
      for (const box of choices) box.checked = applied.getAll(box.name).includes(box.value)
      count()
    }
    function draw(write) {
      const models = kind === 'models'
      let n = 0
      for (const link of views) {
        if (link.dataset.view === kind) link.setAttribute('aria-current','true')
        else link.removeAttribute('aria-current')
      }
      for (const card of cards) {
        const a = one('[data-collection]',card)
        const option = matches(card,applied)
        card.hidden = !option
        if (!option) continue
        n++
        one('.sb-room',card).hidden = models
        one('.sb-piece',card).hidden = !models
        const url = a.getAttribute('href').split('?')[0]
        const image = one('img',option)
        if (image && models) {
          const preview = one('.sb-piece img',card)
          preview.setAttribute('src',image.getAttribute('src'))
          preview.alt = option.dataset.terms.trim() + ' · ' + option.dataset.finish
        }
        const target = new URLSearchParams()
        if (models || applied.toString()) target.set('mode','colours')
        if (applied.toString()) {
          target.set('model',option.dataset.model)
          target.set('col',option.dataset.col)
        }
        a.setAttribute('href',url + (target.toString() ? '?' + target : ''))
      }
      const num = Array.from(applied).length
      one('.tl-applied').hidden = !num
      one('.tl-applied span').textContent = n + ' ' + (n === 1 ? t('συλλογή','collection') : t('συλλογές','collections'))
      one('span',toggle).textContent = num ? '('+num+')' : ''
      const q = new URLSearchParams(applied)
      if (models) q.set('view',kind)
      const suffix = q.toString() ? '?' + q.toString() : ''
      keepLanguage(suffix)
      if (write) history.pushState(null,'',home + suffix)
    }
    function restore() {
      const q = new URLSearchParams(location.search)
      kind = q.get('view') === 'models' ? 'models' : 'settings'
      applied = new URLSearchParams()
      for (const box of choices) if (q.getAll(box.name).includes(box.value)) applied.append(box.name,box.value)
      showForm(false)
      draw(false)
    }
    enhance(one('.sb-category'))
    restore()
    window.addEventListener('popstate',restore)
    toggle.onclick = e => { e.preventDefault(); showForm(form.hidden) }
    form.onchange = count
    form.onkeydown = e => { if (e.key === 'Escape') { showForm(false); toggle.focus() } }
    form.onsubmit = e => {
      e.preventDefault()
      applied = values()
      showForm(false)
      draw(true)
      toggle.focus()
    }
    all('[data-clear]').forEach(a => { a.onclick = e => {
      e.preventDefault()
      applied = new URLSearchParams()
      showForm(false)
      draw(true)
      toggle.focus()
    } })
    for (const a of views) a.onclick = e => {
      if (!normalClick(e)) return
      e.preventDefault()
      if (a.dataset.view === kind) return
      kind = a.dataset.view
      draw(true)
    }
  }

  const query = one('.hbtn--search')
  query.setAttribute('aria-controls', tools.id)
  query.onclick = () => {
    dialog(query.getAttribute('aria-label'))
    const field = element('input', '')
    field.type = 'search'
    field.placeholder = t('Αναζήτηση στα σκίαστρα', 'Search sunbreaks')
    field.setAttribute('aria-label', field.placeholder)
    const result = element('div', '')
    const found = element('span', '', 'ad-sr')
    found.setAttribute('role','status')
    panel.append(field, found, result)
    const items = new Map([[t('Σκίαστρα','Sunbreaks'),home]])
    const catalogue = [
      ['emisferi','Mutina · Emisferi'], ['icon','WOW Design · Icon'], ['medes','Ceràmica Ferrés · Medes'],
      ['reef','WOW Design · Reef'], ['bloc','Mutina · Bloc'], ['volta','Ceràmica Ferrés · Volta']
    ]
    catalogue.forEach(([id,title]) => items.set(title,path(id)))
    for (const card of cards) {
      const url = one('[data-collection]',card).getAttribute('href').split('?')[0]
      const title = one('h3',card).textContent
      for (const r of all('span',one('template',card).content)) {
        const {col,model,terms,finish} = r.dataset
        const caption = [title,terms.trim(),finish].filter((v,i,a) => a.indexOf(v) === i).join(' · ')
        items.set(caption,url + '?' + new URLSearchParams({model,col,mode:'colours'}))
      }
    }
    for (const r of all('.sb-matrix a')) items.set(r.dataset.title,linkTo({...r.dataset,page:detail.dataset.page}))
    const simplify = str => str.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim()
    const run = () => {
      result.replaceChildren()
      for (const [label, href] of items) {
        if (!simplify(label).includes(simplify(field.value))) continue
        const a = element('a', label, 's-row')
        a.setAttribute('href',href)
        result.append(a)
        if (result.childElementCount === 12) break
      }
      found.textContent = t('Αποτελέσματα','Results') + ' ' + result.childElementCount
      if (!result.childElementCount) result.append(element('p',t('Δεν βρέθηκε αποτέλεσμα.','No results.')))
    }
    field.oninput = run
    panel.onkeydown = event => {
      const links = [field,...all('a',result)]
      const i = links.indexOf(document.activeElement)
      if (event.key === 'Enter' && i === 0) links[1]?.click()
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault()
        links[cycle(i + (event.key === 'ArrowDown' ? 1 : -1),links.length)].focus()
      }
    }
    run()
    field.focus()
  }
  tools.onclose = () => { panel.onkeydown = null }

  // This prototype saves only the identifiers, never contact details or image bytes.
  const key = 'sunbreaks-collections-review'
  let store = { list:[], board:[] }
  try { store = JSON.parse(sessionStorage.getItem(key)) || store } catch {}
  const save = one('.pk-save')
  const list = t('Λίστα επιλογών','Saved products')
  const nav = all('.fh-saved, .fm-saved')
  let selected
  function sync() {
    try { sessionStorage.setItem(key,JSON.stringify(store)) } catch {}
    if (save && selected) save.setAttribute('aria-pressed',store.list.some(it => it.key === selected.key))
    for (const button of nav) button.setAttribute('aria-label', list + ' (' + store.list.length + ')')
    for (const count of all('.fm-saved [data-count]')) count.textContent = store.list.length
  }
  function review(kind) {
    dialog(kind === 'list' ? list : 'Moodboard')
    for (const item of store[kind]) {
      const line = element('div','','s-row')
      const target = element('a',item.title)
      target.setAttribute('href',linkTo(item))
      const remove = element('button','×')
      remove.setAttribute('aria-label', t('Αφαίρεση','Remove') + ' · ' + item.title)
      remove.onclick = () => {
        store[kind] = store[kind].filter(x => x.key !== item.key)
        sync()
        review(kind)
        one('button', tools).focus()
      }
      if (kind === 'board') {
        const sample = detail && item.page === detail.dataset.page && all('.sb-matrix a').find(s => s.dataset.col === item.col && s.dataset.model === item.model)
        const picture = sample && one('img', sample).cloneNode()
        if (picture) line.append(picture)
      }
      line.append(target, remove)
      panel.append(line)
    }
    if (!store[kind].length) panel.append(element('p',t('Δεν έχετε προσθέσει ακόμη επιλογές.','You haven’t added a selection yet.')))
    const change = element('button', kind === 'list' ? 'Moodboard' : list, 's-link')
    change.onclick = () => review(kind === 'list' ? 'board' : 'list')
    panel.append(change)
  }
  nav.forEach(button => { button.onclick = () => review('list') })
  sync()
  if (!detail) return
  const samples = all('.pk-swatch')
  const models = all('.sb-model')
  const entries = all('.sb-matrix a')
  const figures = all('.pk-rail figure')
  const stage = one('.pk-stage')
  const viewer = one('.pk-viewer')
  const original = one('.pk-enlarge')
  const product = one('[data-product]')
  const isEmisferi = detail.dataset.page === 'emisferi'
  const pending = !one('.sb-matrix img')
  const active = () => mode === 'settings' ? figures[room] : row
  const label = node => node.dataset.description || node.dataset.title
  const idx = (model,col) => entries.find(r => r.dataset.model === model && r.dataset.col === col)
  const requested = params.get('col') || params.get('fin') || entries[0].dataset.col
  const preset = idx(params.get('model') || entries[0].dataset.model,requested)
  let row = preset || entries[0]
  let mode = figures.length && (params.get('mode') || (isEmisferi ? 'settings' : 'colours')) === 'settings' ? 'settings' : 'colours'
  let room = Math.max(0,figures.findIndex(fig => fig.dataset.col === row.dataset.col))
  let viewed
  one('.pk-invalid').hidden = !!preset

  function remember(write) {
    const q = new URLSearchParams({col:row.dataset.col})
    if (models.length) q.set('model',row.dataset.model)
    if (figures.length) q.set('mode',mode)
    if (one('#sizes').open) q.set('panel','sizes')
    else if (one('#files')?.open) q.set('panel','files')
    const suffix = '?' + q.toString()
    keepLanguage(suffix)
    if (write) history.replaceState(null,'',suffix)
  }
  function stagePhoto() {
    stage.dataset.mode = mode
    stage.dataset.col = row.dataset.col
    const src = one('img',active())
    if (src) {
      const img = one('.pk-img')
      const url = src.getAttribute('src')
      if (img.getAttribute('src') !== url) {
        img.classList.remove('op-reveal')
        for (const k of ['src','alt','width','height']) img.setAttribute(k,src.getAttribute(k))
        img.dataset.credit = src.dataset.credit || ''
        original.setAttribute('href',url)
        void img.offsetWidth
        img.classList.add('op-reveal')
      }
    }
    const caption = pending ? (original.hidden ? '' : t('Ομαδική φωτογραφία · Εικόνα απόχρωσης σε αναμονή','Group photo · Finish image pending')) :
      mode === 'settings' ? label(active()) : row.dataset.name + ' · ' + one('.pk-tone').textContent
    one('.pk-caption').textContent = caption
    for (const b of all('.pk-mode button')) b.setAttribute('aria-pressed',mode === b.dataset.mode)
    one('.op-live').textContent = [selected.title,caption].join(' · ')
  }
  function mark(options,name) {
    for (const a of options) {
      const chosen = a.dataset[name] === row.dataset[name]
      a.removeAttribute('aria-current')
      a.setAttribute('aria-checked',chosen)
      a.tabIndex = chosen ? 0 : -1
    }
  }
  function select(next,write = true) {
    row = next
    const {model,col,title,size,code} = row.dataset
    selected = { key:[detail.dataset.id,model,col].join(':'), title, page:detail.dataset.page, model, col }
    if (write) one('.pk-invalid').hidden = true
    if (product) product.setAttribute('href',row.getAttribute('href'))
    for (const a of models) {
      const r = idx(a.dataset.model,col)
      a.setAttribute('href','?model='+a.dataset.model+'&col='+col+'&mode=colours')
      one('img',a).setAttribute('src',one('img',r).getAttribute('src'))
    }
    for (const a of samples) {
      const r = idx(model,a.dataset.col)
      a.setAttribute('href','?model='+model+'&col='+a.dataset.col+'&mode='+mode)
      if (one('img',a)) one('img',a).setAttribute('src',one('img',r).getAttribute('src'))
      if (col === a.dataset.col) one('.pk-tone').textContent = one('.pk-name',a).textContent
    }
    mark(models,'model')
    mark(samples,'col')
    if (one('.pk-code')) one('.pk-code').textContent = code
    if (detail.dataset.page === 'reef') one('.sb-norm').textContent = 'UNE-EN ISO 10545-3:' + (model === 'reef' ? '2018' : '1997')
    one('.pk-value').textContent = size
    stagePhoto()
    sync()
    remember(write)
  }
  function pick(rows,field) {
    if (!rows.length) return
    rows[0].parentElement.setAttribute('role','radiogroup')
    rows.forEach((a,i) => {
      const set = () => {
        const next = field === 'model' ? idx(a.dataset.model,row.dataset.col) : idx(row.dataset.model,a.dataset.col)
        if (isEmisferi) room = entries.indexOf(next)
        else mode = 'colours'
        select(next)
      }
      a.setAttribute('role','radio')
      a.onclick = e => {
        if (!normalClick(e)) return
        e.preventDefault()
        set()
      }
      a.onkeydown = e => {
        const keys = {ArrowRight:i+1,ArrowDown:i+1,ArrowLeft:i-1,ArrowUp:i-1,Home:0,End:rows.length-1,' ':i}
        if (!(e.key in keys)) return
        e.preventDefault()
        const chosen = rows[cycle(keys[e.key],rows.length)]
        chosen.click()
        chosen.focus({preventScroll:true})
      }
    })
  }
  pick(models,'model')
  pick(samples,'col')
  detail.classList.add('is-ready')
  enhance(detail)
  select(row,false)
  const fold = params.get('panel') || location.hash.slice(1)
  if (['sizes','files'].includes(fold) && one('#'+fold)) one('#'+fold).open = true
  for (const section of all('.pk-fold')) section.addEventListener('toggle',()=>remember(true))
  all('.pk-mode button').forEach(button => { button.onclick = () => {
    mode = button.dataset.mode
    select(row)
  } })
  if (!pending) stepping(stage,delta => {
    if (mode === 'settings') {
      room = cycle(room+delta,figures.length)
      select(isEmisferi ? entries[room] : row)
    } else {
      const next = cycle(entries.indexOf(row)+delta,entries.length)
      if (isEmisferi) room = next
      select(entries[next])
    }
  })
  if (product) product.onclick = e => {
    if (!normalClick(e)) return
    e.preventDefault()
    dialog(selected.title)
    const img = one('img',row).cloneNode()
    img.className = 's-module'
    panel.append(img,one('#sizes dl').cloneNode(true))
  }
  // An installation can show several models. Keep it separate from the selected piece.
  function choose(node) {
    if (viewer.open) viewer.close()
    if (figures.includes(node)) {
      room = figures.indexOf(node)
      mode = 'settings'
      const model = detail.dataset.page === 'reef' ? 'reef' : row.dataset.model
      select(idx(model,node.dataset.col) || row)
    } else {
      mode = 'colours'
      select(node)
      if (isEmisferi) room = entries.indexOf(node)
    }
    one('.pk-swatch[aria-checked=true]').focus({preventScroll:true})
    one('#range').scrollIntoView({block:'start'})
  }
  function view(node) {
    viewed = node
    const img = one('img',node)
    const sequence = figures.includes(node) ? figures : entries
    const show = one('.pk-whole')
    show.src = img.getAttribute('src')
    show.alt = img.alt
    one('.op-view-name').textContent = label(node) || img.alt
    one('.op-credit').textContent = img.dataset.credit || ''
    one('.op-view-count').textContent = sequence.includes(node) ? (sequence.indexOf(node)+1)+' / '+sequence.length : ''
    one('[data-choose]').hidden = !node.dataset.col
    if (!viewer.open) viewer.showModal()
  }
  if (viewer) {
    original.onclick = e => { e.preventDefault(); view(pending ? original : active()) }
    if (!pending) stepping(viewer,delta => {
      const sequence = figures.includes(viewed) ? figures : entries
      view(sequence[cycle(sequence.indexOf(viewed)+delta,sequence.length)])
    })
    one('[data-choose]').onclick = e => { e.preventDefault(); choose(viewed) }
  }
  for (const fig of figures) {
    one('.pk-shot',fig).onclick = e => { e.preventDefault(); view(fig) }
    const a = one('.pk-shown a',fig)
    if (a) a.onclick = e => { e.preventDefault(); choose(fig) }
  }
  if (figures.length > 1) {
    const rail = one('.pk-rail')
    const showSteps = () => { one('.pk-slide').hidden = rail.scrollWidth <= rail.clientWidth + 1 }
    showSteps()
    window.addEventListener('resize',showSteps,{passive:true})
    stepping(one('.pk-slide'),delta => {
      const step = figures[1].offsetLeft - figures[0].offsetLeft
      const end = rail.scrollWidth - rail.clientWidth
      if (delta > 0) rail.scrollLeft = rail.scrollLeft >= end - 2 ? 0 : Math.min(rail.scrollLeft+step,end)
      else rail.scrollLeft = rail.scrollLeft <= 2 ? end : Math.max(0,rail.scrollLeft-step)
    })
  }
  if (save) save.onclick = () => {
    if (store.list.some(x => x.key === selected.key)) store.list = store.list.filter(x => x.key !== selected.key)
    else store.list.push(selected)
    sync()
    one('.op-live').textContent = save.getAttribute('aria-pressed') === 'true' ? t('Αποθηκεύτηκε','Saved') : t('Αφαιρέθηκε','Removed')
  }
  if (save) one('.mb-add').onclick = () => {
    if (!store.board.some(x => x.key === selected.key)) store.board.push(selected)
    sync()
    review('board')
  }
  const form = one('#enquiry form')
  const message = one('textarea',form)
  let previous = ''
  function ask(type, subject) {
    one('input[value="' + type + '"]',form).checked = true
    const draft = message.value.split('\n').filter(line => line && line !== previous)
    message.value = [subject,...draft].join('\n')
    previous = subject
    one('#enquiry').scrollIntoView({block:'start'})
    message.focus({preventScroll:true})
  }
  one('.pk-solid').onclick = event => {
    event.preventDefault()
    ask(save ? 'samples' : 'info', selected.title)
  }
  all('[data-doc]').forEach(a => {
    a.onclick = event => {
      event.preventDefault()
      ask('info',one('span',a).textContent + ' · ' + selected.title)
    }
  })
  const preview = event => {
    event.preventDefault()
    dialog(t('Προεπισκόπηση αιτήματος','Enquiry preview'))
    panel.append(element('p',message.value || selected.title),element('p',t('Δεν στάλθηκε μήνυμα.','No message has been sent.')))
  }
  form.onsubmit = preview
  one('.s-preview').onclick = preview
})()
