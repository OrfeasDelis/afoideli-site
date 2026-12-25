/* Local design review. The live catalogue supplies search, enquiries, lists and Moodboards. */
(() => {
  const one = (selector, root = document) => root.querySelector(selector)
  const all = (selector, root = document) => [...root.querySelectorAll(selector)]
  const en = document.documentElement.lang === 'en'
  const t = (el, english) => en ? english : el
  const listing = t('original-parquet.html', 'original-parquet-en.html')
  const collection = t('index.html', 'en.html')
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

  const opener = one('.tl-opener')
  if (opener) {
    const rooms = all('.tl-room')
    let current = 0
    const header = one('.fh')
    const scrollHeader = () => header.classList.toggle('header--solid', window.scrollY > 24)
    scrollHeader()
    window.addEventListener('scroll', scrollHeader, { passive: true })
    enhance(opener)
    stepping(opener, delta => {
      const transfer = rooms[current] === document.activeElement
      current = cycle(current + delta, rooms.length)
      rooms.forEach((room,i) => {
        room.hidden = i !== current
        room.toggleAttribute('data-current', i === current)
      })
      one('img', rooms[current]).loading = 'eager'
      if (transfer) rooms[current].focus({preventScroll:true})
      one('.tl-at').textContent = String(current + 1).padStart(2, '0')
      one('.tl-track').style.setProperty('--at', current)
      one('[role=status]', opener).textContent = one('img', rooms[current]).alt
    })
  }

  // All three lists are ordinary anchor destinations without script.
  if (one('.op-maker')) {
    const links = all('[data-view]')
    const show = key => {
      const view = links.some(a => a.dataset.view === key) ? key : 'collections'
      for (const link of links) {
        const active = link.dataset.view === view
        one('#' + link.dataset.view).hidden = !active
        if (active) link.setAttribute('aria-current', 'true')
        else link.removeAttribute('aria-current')
      }
      keepLanguage('?view=' + view)
    }
    const restore = () => show(new URLSearchParams(location.search).get('view') || location.hash.slice(1))
    restore()
    window.addEventListener('popstate', restore)
    for (const link of links) {
      link.setAttribute('href', '?view=' + link.dataset.view)
      link.onclick = event => {
        if (event.metaKey || event.ctrlKey || event.shiftKey) return
        event.preventDefault()
        if (link.hasAttribute('aria-current')) return
        history.pushState(null, '', link.getAttribute('href'))
        show(link.dataset.view)
      }
    }
  }

  const samples = all('.pk-swatch')
  const rows = all('.pk-articles a')
  const figures = all('.pk-rail figure')
  const query = one('.hbtn--search')
  query.setAttribute('aria-controls', tools.id)
  query.onclick = () => {
    dialog(query.getAttribute('aria-label'))
    const field = element('input', '')
    field.type = 'search'
    field.placeholder = t('Αναζήτηση στο παρκέ', 'Search parquet')
    field.setAttribute('aria-label', field.placeholder)
    const result = element('div', '')
    const found = element('span', '', 'ad-sr')
    found.setAttribute('role','status')
    panel.append(field, found, result)
    const items = new Map([[t('Παρκέ','Parquet'), t('parquet.html','parquet-en.html')], ['Original Parquet',listing], ['Impregnati',collection]])
    for (const a of all('.pk-swatch, #colours .cs-shade')) items.set(a.textContent.trim(), a.dataset.col ? collection + '?col=' + a.dataset.col : a.getAttribute('href'))
    for (const a of rows) items.set(one('b',a).textContent,collection + a.getAttribute('href'))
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
  const key = 'parquet-review-selection'
  let store = { list:[], board:[] }
  try { store = JSON.parse(sessionStorage.getItem(key)) || store } catch {}
  const save = one('.pk-save')
  const list = t('Λίστα επιλογών','Saved products')
  const nav = all('.fh-saved, .fm-saved')
  let selected
  function sync() {
    try { sessionStorage.setItem(key,JSON.stringify(store)) } catch {}
    if (save && selected) save.setAttribute('aria-pressed',store.list.some(it => it.code === selected.code))
    for (const button of nav) button.setAttribute('aria-label', list + ' (' + store.list.length + ')')
    for (const count of all('.fm-saved [data-count]')) count.textContent = store.list.length
  }
  function review(kind) {
    dialog(kind === 'list' ? list : 'Moodboard')
    for (const item of store[kind]) {
      const line = element('div','','s-row')
      const target = element('a',item.title)
      target.setAttribute('href',collection + '?cod=' + encodeURIComponent(item.code))
      const remove = element('button','×')
      remove.setAttribute('aria-label', t('Αφαίρεση','Remove') + ' · ' + item.title)
      remove.onclick = () => {
        store[kind] = store[kind].filter(x => x.code !== item.code)
        sync()
        review(kind)
        one('button', tools).focus()
      }
      if (kind === 'board') {
        const sample = samples.find(s => s.dataset.col === item.col)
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
  if (!one('.op-collection')) return

  // One article is one existing link. A setting is attached to the colour, never to its size or grade.
  const sizes = all('input[name=size]')
  const grades = all('input[name=grade]')
  const stage = one('.pk-stage')
  const viewer = one('.pk-viewer')
  const original = one('.pk-enlarge')
  const swatchName = i => one('.pk-name', samples[i]).textContent
  const photo = (i,mode) => mode === 'settings' ? one('img', figures[i]) : one('img', samples[i])
  const alt = (i,mode) => mode === 'settings' ? photo(i,mode).alt : samples[i].dataset.alt
  let mode = params.get('mode') === 'colours' ? 'colours' : 'settings'
  let current = 0
  let active
  function showStage() {
    const picture = photo(current, mode)
    const src = picture.getAttribute('src')
    const img = one('.pk-img')
    const changed = img.getAttribute('src') !== src
    stage.dataset.mode = mode
    stage.dataset.col = samples[current].dataset.col
    if (mode === 'colours') original.style.setProperty('--grain','url("' + src + '")')
    else original.style.removeProperty('--grain')
    original.setAttribute('href',src)
    img.alt = alt(current,mode)
    if (changed) {
      img.classList.remove('op-reveal')
      img.setAttribute('width',picture.getAttribute('width'))
      img.setAttribute('height',picture.getAttribute('height'))
      img.setAttribute('src',src)
      void img.offsetWidth
      img.classList.add('op-reveal')
    }
    all('.pk-mode button').forEach(button => button.setAttribute('aria-pressed',button.dataset.mode === mode))
    one('.pk-caption').textContent = (current + 1) + ' / ' + samples.length
    one('.pk-tone').textContent = swatchName(current)
  }
  function resolve(options, field, candidates, preferred) {
    for (const input of options) input.disabled = !candidates.some(row => row.dataset[field] === input.value)
    const next = options.find(input => !input.disabled && input.value === preferred) || options.find(input => !input.disabled)
    next.checked = true
    return candidates.filter(row => row.dataset[field] === next.value)
  }
  function select(index, preset, write = true) {
    current = cycle(index, samples.length)
    const col = samples[current].dataset.col
    const wantedSize = preset?.size || sizes.find(s => s.checked).value
    const wantedGrade = preset?.grade || grades.find(g => g.checked).value
    const matching = rows.filter(row => row.dataset.col === col)
    const valid = resolve(sizes, 'size', matching, wantedSize)
    const [row] = resolve(grades, 'grade', valid, wantedGrade)
    if (active) active.removeAttribute('aria-current')
    active = row
    active.setAttribute('aria-current','true')
    const code = one('b',row).textContent
    const title = ['Original Parquet','Impregnati',...Array.from(row.children, c => c.textContent)].join(' · ')
    selected = { code, title, col }
    for (const [i,sample] of samples.entries()) {
      sample.removeAttribute('aria-current')
      sample.setAttribute('aria-checked',i === current)
      sample.tabIndex = i === current ? 0 : -1
      sample.setAttribute('href','?col=' + sample.dataset.col + '&mode=' + mode)
      const link = one('.pk-shown a',figures[i])
      if (i === current) link.setAttribute('aria-current','true')
      else link.removeAttribute('aria-current')
    }
    const size = one('input[name=size]:checked').parentElement
    const mixed = row.dataset.size === 'tre-formati'
    one('.pk-value').textContent = mixed ? one('b',size).textContent : one('small',size).textContent.replace(' **','')
    one('.pk-code').textContent = code
    one('.op-adjust').hidden = row.dataset.grade === wantedGrade && row.dataset.size === wantedSize
    if (write) one('.pk-invalid').hidden = true
    showStage()
    sync()
    one('.op-live').textContent = one('.pk-mode [aria-pressed=true]').textContent + ' · ' + title
    shareSelection(write)
  }
  function shareSelection(write) {
    const query = new URLSearchParams({col:selected.col, cod:selected.code, mode})
    if (one('#sizes').open) query.set('panel','sizes')
    else if (one('#files').open) query.set('panel','files')
    const suffix = '?' + query.toString()
    keepLanguage(suffix)
    if (write) history.replaceState(null,'',suffix)
  }
  const wantedCode = params.get('cod')
  const initial = wantedCode && rows.find(row => one('b',row).textContent === wantedCode)
  const wantedCol = initial ? initial.dataset.col : params.get('col')
  const index = samples.findIndex(s => s.dataset.col === wantedCol)
  const missing = (wantedCode && !initial) || (wantedCol && index < 0)
  one('.pk-invalid').hidden = !missing
  const fold = params.get('panel') || location.hash.slice(1)
  if (['sizes','files','documents'].includes(fold)) one(fold === 'sizes' ? '#sizes' : '#files').open = true
  one('.pk-swatches').setAttribute('role','radiogroup')
  for (const [i, sample] of samples.entries()) {
    sample.setAttribute('role','radio')
    sample.onclick = event => {
      if (event.metaKey || event.ctrlKey || event.shiftKey) return
      event.preventDefault()
      select(i)
    }
    sample.onkeydown = event => {
      const to = { ArrowRight:i+1, ArrowDown:i+1, ArrowLeft:i-1, ArrowUp:i-1, Home:0, End:samples.length-1, ' ':i }
      if (!(event.key in to)) return
      event.preventDefault()
      select(to[event.key])
      samples[current].focus({preventScroll:true})
    }
  }
  for (const option of [...sizes,...grades]) option.onchange = () => select(current)
  for (const button of all('.pk-mode button')) button.onclick = () => {
    mode = button.dataset.mode
    select(current)
  }
  stepping(stage, delta => select(current + delta))
  one('.op-collection').classList.add('is-ready')
  enhance(one('.op-collection'))
  select(missing || index < 0 ? 0 : index,initial?.dataset,false)

  for (const fold of all('.pk-fold')) {
    fold.addEventListener('toggle', () => shareSelection(true))
  }

  // Browsing enlarged settings leaves the chosen article untouched until Select colour.
  let viewed, viewMode
  function view(i, how) {
    viewed = cycle(i,samples.length)
    viewMode = how
    one('.pk-whole').src = photo(viewed,how).getAttribute('src')
    one('.pk-whole').alt = alt(viewed,how)
    one('.op-view-name').textContent = swatchName(viewed)
    one('.op-view-count').textContent = (viewed+1) + ' / ' + samples.length
    if (!viewer.open) viewer.showModal()
  }
  function choose(i, how) {
    if (viewer.open) viewer.close()
    mode = how
    select(i)
    samples[current].focus({preventScroll:true})
    one('#range').scrollIntoView({block:'start'})
  }
  original.onclick = event => { event.preventDefault(); view(current,mode) }
  stepping(viewer, delta => view(viewed + delta,viewMode))
  one('[data-choose]').onclick = event => { event.preventDefault(); choose(viewed,viewMode) }
  figures.forEach((figure,i) => {
    one('.pk-shot',figure).onclick = event => { event.preventDefault(); view(i,'settings') }
    one('.pk-shown a',figure).onclick = event => { event.preventDefault(); choose(i,'settings') }
  })
  const rail = one('.pk-rail')
  stepping(one('.pk-slide'), delta => {
    const step = figures[1].offsetLeft - figures[0].offsetLeft
    const end = rail.scrollWidth - rail.clientWidth
    const dest = rail.scrollLeft + step * delta
    if (delta > 0) rail.scrollLeft = rail.scrollLeft >= end - 2 ? 0 : Math.min(dest,end)
    else rail.scrollLeft = rail.scrollLeft <= 2 ? end : Math.max(0,dest)
  })

  save.onclick = () => {
    if (store.list.some(x => x.code === selected.code)) store.list = store.list.filter(x => x.code !== selected.code)
    else store.list.push(selected)
    sync()
    one('.op-live').textContent = save.getAttribute('aria-pressed') === 'true' ? t('Αποθηκεύτηκε','Saved') : t('Αφαιρέθηκε','Removed')
  }
  one('.mb-add').onclick = () => {
    if (!store.board.some(x => x.code === selected.code)) store.board.push(selected)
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
  one('[data-sample]').onclick = event => {
    event.preventDefault()
    ask('samples', 'Original Parquet · Impregnati · ' + swatchName(current))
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
