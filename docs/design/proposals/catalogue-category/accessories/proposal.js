// Static design review. In WordPress each view and page comes from the listing tables.
(() => {
  const one = (selector, root = document) => root.querySelector(selector)
  const all = (selector, root = document) => [...root.querySelectorAll(selector)]
  const en = document.documentElement.lang === 'en'
  const t = (el, english) => en ? english : el
  const plain = event => !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey && !event.button
  const fold = value => value.trim().normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replaceAll('ς', 'σ')
  const count = n => n + ' ' + (n === 1 ? t('προϊόν','product') : t('προϊόντα','products'))
  const active = (node, on, value = 'true') => {
    if (on) node.setAttribute('aria-current', value)
    else node.removeAttribute('aria-current')
  }
  const link = (node, run) => node.addEventListener('click', event => {
    if (!plain(event)) return
    event.preventDefault()
    run()
  })
  const focus = node => node.focus({preventScroll:true})
  const header = one('.fh')
  const bar = one('.tl-bar')
  const looks = one('.tl-looks')
  const expand = one('.tl-expand')
  const lines = all('.tl-looks a')
  const views = all('[data-view]')
  const toggle = one('.tl-filter')
  const panel = one('#filters')
  const checks = all('input',panel)
  const collections = all('#collections article')
  const catalog = all('#products article')
  const variants = new Map(catalog.map(card => [card, all('option',card)]))
  const originals = new Map(catalog.map(card => [card,one('img',card).cloneNode()]))
  const label = input => input.closest('label').querySelector('span span').textContent
  const labelFor = id => {
    const input = checks.find(i => i.name === 'set' && i.value === id)
    return input ? label(input) : ''
  }
  const pager = one('#products .td-page')
  const slides = all('.tl-room')
  const opener = one('.tl-opener')
  const status = one('#announce')
  const actions = all('a[hreflang]').map(a => [a,a.getAttribute('href')])
  const base = location.pathname
  let query, slide = 0

  function step(index) {
    slide = (index + slides.length) % slides.length
    slides.forEach((a,i) => {
      a.hidden = slide !== i
      a.toggleAttribute('data-current',slide === i)
    })
    one('.tl-at').textContent = String(slide+1).padStart(2,'0')
    one('.tl-track').style.setProperty('--at',slide)
    one('[role=status]',opener).textContent = one('b',slides[slide]).textContent
    if (query) remember(true)
  }
  all('[data-step]').forEach(button => button.onclick = () => step(slide + Number(button.dataset.step)))
  opener.addEventListener('keydown', event => {
    if (['ArrowLeft','ArrowRight'].includes(event.key)) {
      event.preventDefault()
      const inSlide = event.target.closest('.tl-room')
      step(slide + (event.key === 'ArrowRight' ? 1 : -1))
      if (inSlide) focus(slides[slide])
    }
  })
  let touch
  opener.addEventListener('touchstart', e => { touch = e.touches.length === 1 ? e.touches[0] : null },{passive:true})
  opener.addEventListener('touchend', e => {
    if (!touch) return
    const dx = e.changedTouches[0].clientX - touch.clientX
    const dy = e.changedTouches[0].clientY - touch.clientY
    if (Math.abs(dx) > Math.max(50,Math.abs(dy)*1.5)) step(slide + (dx > 0 ? -1 : 1))
    touch = null
  },{passive:true})
  let lastY = scrollY
  function pinned() {
    header.classList.toggle('header--solid',scrollY > 45)
    if (Math.abs(lastY-scrollY) < 4) return
    bar.classList.toggle('is-back',scrollY < lastY && panel.hidden && expanded() === false)
    lastY = scrollY
  }
  window.addEventListener('scroll',pinned,{passive:true})
  const expanded = () => expand.getAttribute('aria-expanded') === 'true'
  const reveal = node => {
    if (!node || expanded()) return
    const r = node.getBoundingClientRect(), box = looks.getBoundingClientRect()
    if (r.left < box.left + 5 || r.right > box.right - 32)
      looks.scrollLeft += (r.left + r.right - box.left - box.right) / 2
  }
  function sizeLine() {
    expand.setAttribute('aria-expanded','false')
    expand.hidden = true
    expand.hidden = looks.scrollWidth <= looks.clientWidth + 1
    reveal(one('[aria-current]',looks))
    pinned()
  }
  looks.onscroll = () => looks.classList.toggle('at-end',looks.scrollLeft + looks.clientWidth >= looks.scrollWidth - 2)
  expand.onclick = () => {
    expand.setAttribute('aria-expanded',!expanded())
    reveal(one('[aria-current]',looks))
  }
  one('.tl-line').onkeydown = event => {
    if (event.key === 'Escape' && expanded()) { expand.click(); focus(expand); return }
    const index = lines.indexOf(event.target)
    if (index < 0) return
    const next = {Home:0,End:lines.length-1,ArrowRight:(index+1)%lines.length,ArrowLeft:(index-1+lines.length)%lines.length}[event.key]
    if (next !== undefined) { event.preventDefault(); focus(lines[next]); reveal(lines[next]) }
  }
  looks.onfocusin = event => reveal(event.target)

  // Slugs are shared across languages. Recognise the earlier category and filter labels too.
  function read() {
    const raw = new URLSearchParams(location.search)
    const clean = new URLSearchParams()
    const old = {
      paper:['Paper holders','Χαρτοθήκες'], towels:['Towels','Πετσέτες','Towel holders','Πετσετοθήκες'],
      hooks:['Hooks','Άγκιστρα'], basin:['Basin area','Νιπτήρας'], wc:['WC','Λεκάνη'],
      handles:['Shower handles','Χειρολαβές ντους'], wastes:['Wastes and traps','Βαλβίδες και σιφώνια']
    }
    const line = raw.get('line') || ''
    const key = Object.keys(old).find(k => old[k].some(x => fold(x) === fold(line))) || line
    if (key === 'paper') { clean.set('line','wc'); clean.set('kind','paper') }
    else if (lines.some(a => a.dataset.line === key) && key !== 'all') clean.set('line',key)
    for (const i of checks) {
      if (raw.getAll(i.name).some(s => s === i.value || fold(s) === fold(label(i))) && !clean.has(i.name,i.value))
        clean.append(i.name,i.value)
    }
    if (raw.get('view') === 'products' || (!raw.has('view') && (clean.size || location.hash === '#products'))) clean.set('view','products')
    if (raw.get('page') === '2') clean.set('page',2)
    return clean
  }
  const changed = (params, fields) => {
    const next = new URLSearchParams(params)
    next.delete('page')
    for (const [k,v] of Object.entries(fields)) v ? next.set(k,v) : next.delete(k)
    return next
  }
  const url = params => (params.size ? '?' + params : '') + '#browse'
  function remember(replace) {
    const suffix = query.size ? '?' + query : ''
    const state = {slide, access:true}
    try {
      history[replace ? 'replaceState' : 'pushState'](state,'',base + suffix + (replace ? location.hash : ''))
    } catch { /* The same controls still work in a file viewer with restricted history. */ }
    const translated = new URLSearchParams(query)
    if (slide) translated.set('slide',slide)
    actions.forEach(([a,path]) => a.setAttribute('href',path + (translated.size ? '?' + translated : '') + (suffix ? '#browse' : '')))
  }
  const forGroup = (card, params, key) => !params.has(key) || params.has(key,card.dataset[key])
  const firstVariant = (card, params) => variants.get(card).find(o =>
    !params.has('finish') || o.dataset.finishes.split(' ').some(k => params.has('finish',k)))
  const matching = params => catalog.filter(card =>
    ['line','kind','set','maker'].every(key => forGroup(card,params,key)) && firstVariant(card,params))
  const withLine = (key) => changed(query,{line:key === 'all' ? '' : key,kind:'',view:'products'})
  const selected = () => {
    const draft = new URLSearchParams()
    if (query.has('line')) draft.set('line',query.get('line'))
    checks.filter(i => i.checked).forEach(i => draft.append(i.name,i.value))
    return draft
  }

  // Every number counts products once. The group being counted does not constrain its own alternatives.
  function totals() {
    const draft = selected()
    for (const input of checks) {
      const probe = changed(draft,{[input.name]:input.value})
      const n = matching(probe).length
      input.disabled = !n && !input.checked
      const row = input.closest('label')
      row.hidden = input.name === 'kind' && !input.checked && !catalog.some(c =>
        forGroup(c,draft,'line') && c.dataset.kind === input.value)
      one('small',row).textContent = n
    }
    for (const key of ['finish','maker','set']) {
      const group = one('.ac-' + key,panel)
      const inScope = catalog.filter(c => forGroup(c,draft,'line'))
      for (const i of all('input',group)) {
        const val = i.value
        const has = key === 'finish' ?
          inScope.some(c => variants.get(c).some(o => o.dataset.finishes.split(' ').includes(val))) :
          inScope.some(c => c.dataset[key] === val)
        i.closest('label').hidden = !has && !i.checked
      }
      group.hidden = all('label:not([hidden])',group).length < 2 && !draft.has(key)
    }
    one('.ac-kind').hidden = all('.ac-kind label:not([hidden])').length < 2 && !draft.has('kind')
    const n = matching(draft).length
    one('output',panel).textContent = '(' + n + ')'
    one('button[type=submit]',panel).disabled = !n
  }
  function filters(open) {
    toggle.setAttribute('aria-expanded',open)
    panel.hidden = !open
    if (open) {
      checks.forEach(i => i.checked = query.has(i.name,i.value))
      totals()
      bar.classList.remove('is-back')
      one('#browse').scrollIntoView({behavior:'instant'})
      focus(one('fieldset:not([hidden]) label:not([hidden]) input:not(:disabled)',panel) || one('[data-reset]'))
    }
  }
  link(toggle,() => filters(panel.hidden))
  panel.onchange = totals
  panel.onsubmit = event => {
    event.preventDefault()
    go(changed(selected(),{view:'products'}))
    focus(toggle)
  }
  link(one('[data-reset]'),() => { checks.forEach(i => i.checked = false); totals() })
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !one('dialog[open]') && !panel.hidden) {
      filters(false); focus(toggle); one('#browse').scrollIntoView({behavior:'instant'})
    }
  })

  function photo(img, option, original) {
    const src = option?.dataset.src || original.getAttribute('src')
    if (img.getAttribute('src') !== src) {
      img.hidden = false
      img.parentElement.classList.remove('ad-media--empty')
      img.nextElementSibling.hidden = true
      img.src = src
    }
    img.alt = option?.dataset.alt || original.alt
  }
  function failed(img) {
    const frame = img.closest('.td-picture, .ac-figure')
    if (frame) {
      img.hidden = true
      frame.classList.add('ad-media--empty')
      img.nextElementSibling.hidden = false
    } else img.closest('.tl-room')?.classList.add('ac-failed')
  }
  document.addEventListener('error', event => { if (event.target instanceof HTMLImageElement) failed(event.target) },true)
  all('img[src]').filter(i => i.complete && !i.naturalWidth).forEach(failed)
  function showCard(card) {
    const match = query.has('finish') ? firstVariant(card,query) : null
    const anchor = one('[data-item]',card)
    const caption = one('.ac-match',card)
    const path = anchor.getAttribute('href').split('?')[0]
    anchor.setAttribute('href',path + (match ? '?cod=' + encodeURIComponent(match.value) + '#sheet' : ''))
    photo(one('img',card),match,originals.get(card))
    caption.textContent = match?.textContent || ''
    caption.hidden = !match
    one('.ac-reference',card).hidden = !match || !!match.dataset.src
  }
  function render() {
    filters(false)
    const items = matching(query)
    const ids = new Set(items.map(c => c.dataset.set).filter(Boolean))
    const products = !ids.size || query.get('view') === 'products'
    const limit = query.has('page') ? catalog.length : 24
    const applied = checks.filter(i => query.has(i.name,i.value))
    const line = query.get('line') || 'all'
    for (const a of all('[data-menu-line]')) active(a,a.dataset.menuLine === line,'page')
    for (const a of lines) {
      active(a,a.dataset.line === line,'page')
      a.href = url(withLine(a.dataset.line))
    }
    for (const a of views) {
      const mode = a.dataset.view
      active(a,products === (mode === 'products'))
      a.href = url(changed(query,{view:mode}))
    }
    // A standalone product has no parent. The Collections link then returns to the complete index.
    if (!ids.size) views[0].href = base + '#browse'
    views[0].setAttribute('aria-label',ids.size ? views[0].textContent : t('Όλες οι συλλογές','All collections'))
    one('#collections').hidden = products
    one('#products').hidden = !products || !items.length
    one('.td-empty').hidden = !!items.length
    collections.forEach(c => c.hidden = !ids.has(c.dataset.id))
    one('[data-products]').href = url(changed(query,{view:'products'}))
    for (const card of catalog) {
      const index = items.indexOf(card)
      card.hidden = index < 0 || index >= limit
      if (!card.hidden) showCard(card)
    }
    pager.hidden = items.length <= limit
    one('a',pager).href = url(changed(query,{page:'2'}))
    one('span',pager).textContent = Math.min(items.length,limit) + t(' από ',' of ') + items.length
    one('.tl-filter span').textContent = applied.length ? '(' + applied.length + ')' : ''
    one('.tl-applied').hidden = !items.length || (!applied.length && line === 'all')
    const message = products ? count(items.length) : ids.size + (ids.size === 1 ? t(' συλλογή',' collection') : t(' συλλογές',' collections'))
    one('#totals').textContent = status.textContent = message
    const chips = one('.ac-chips')
    chips.replaceChildren()
    for (const input of applied) {
      const chip = document.createElement('a')
      const next = changed(query,{})
      next.delete(input.name,input.value)
      chip.href = url(next)
      chip.setAttribute('aria-label',t('Αφαίρεση','Remove') + ' · ' + label(input))
      chip.append(label(input),one('#piece [data-close] svg').cloneNode(true))
      link(chip,() => { go(next); focus(toggle) })
      chips.append(chip)
    }
    reveal(one('[aria-current]',looks))
  }
  function go(next, scroll = true) {
    query = next
    expand.setAttribute('aria-expanded','false')
    bar.classList.remove('is-back')
    render()
    remember(false)
    if (scroll) one('#browse').scrollIntoView({behavior:'instant'})
  }
  for (const a of lines) link(a,() => go(withLine(a.dataset.line)))
  for (const a of all('[data-menu-line]')) link(a,() => {
    menu.close()
    go(new URL(a.href).searchParams)
    focus(one('[aria-current]',looks))
  })
  for (const a of views) link(a,() => go(new URL(a.href).searchParams))
  all('.tl-clear, [data-clear]').forEach(a => link(a,() => {
    go(new URLSearchParams('view=products'))
    focus(lines[0])
  }))
  link(one('[data-products]'),() => { go(changed(query,{view:'products'})); focus(views[1]) })
  link(one('a',pager),() => {
    const first = matching(query)[24]
    go(changed(query,{page:'2'}),false)
    if (first) { focus(one('[data-item]',first)); first.scrollIntoView({block:'start',behavior:'instant'}) }
  })
  for (const a of all('[data-collection]')) link(a,() => {
    const next = a.closest('.tl-opener') ? new URLSearchParams() : query
    go(changed(next,{set:a.dataset.collection,view:'products'}))
    focus(views[1])
  })
  window.addEventListener('popstate',event => {
    query = read()
    render()
    step(event.state?.slide || 0)
  })

  // Review only. Product links keep their real address and open the local finish selector.
  const menu = one('#menu-panel')
  const search = one('#header-search')
  const sheet = one('#piece')
  const list = one('#saved')
  const save = one('.ac-save')
  const store = 'afd-accessories-preview-v1'
  let saved = new Set()
  try { saved = new Set(JSON.parse(sessionStorage.getItem(store) || '[]')) } catch {}
  function dialog(box, trigger) {
    for (const opened of all('dialog[open]')) opened.close()
    if (trigger) {
      trigger.setAttribute('aria-expanded','true')
      box.addEventListener('close',() => trigger.setAttribute('aria-expanded','false'),{once:true})
    }
    box.showModal()
    box.scrollTop = 0
  }
  for (const box of all('dialog')) {
    one('[data-close]',box).onclick = () => box.close()
    box.addEventListener('click',event => {
      if (event.target !== box) return
      const rect = box.getBoundingClientRect()
      if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) box.close()
    })
  }
  one('#menu-toggle').onclick = event => dialog(menu,event.currentTarget)
  function listCount() {
    all('[data-count]',menu).forEach(n => { n.textContent = saved.size; n.dataset.count = saved.size })
    const button = one('.fh-saved')
    const n = one('.header-count',button) || document.createElement('span')
    n.className = 'header-count'
    n.hidden = !saved.size
    n.textContent = saved.size
    if (!n.parentNode) button.append(n)
  }
  function identity(card) {
    return one('h3',card).textContent + ' · ' + one('.ac-code',card).textContent
  }
  function openProduct(card, code) {
    const select = one('select',card).cloneNode(true)
    select.id = 'choice'
    if (code) select.value = code
    one('.ac-figure',sheet).style.cssText = card.style.cssText
    one('#piece-title').textContent = identity(card)
    one('.ac-brand',sheet).textContent = [one('.td-owner',card).textContent,labelFor(card.dataset.set)].filter(Boolean).join(' · ')
    one('.ac-description',sheet).textContent = one('.ac-summary',card).textContent
    one('#ac-select').replaceChildren(select)
    function update() {
      const current = select.selectedOptions[0]
      photo(one('img',sheet),current,originals.get(card))
      one('.ac-generic').hidden = !!current.dataset.src
      one('.ac-article b').textContent = current.value
      const on = saved.has(card.dataset.id + ':' + current.value)
      save.setAttribute('aria-pressed',on)
      one('span',save).textContent = on ? t('Αφαίρεση από τη λίστα','Remove from list') : t('Προσθήκη στη λίστα','Add to list')
    }
    select.onchange = update
    save.onclick = () => {
      const key = card.dataset.id + ':' + select.value
      if (saved.has(key)) saved.delete(key)
      else saved.add(key)
      try { sessionStorage.setItem(store,JSON.stringify([...saved])) } catch {}
      listCount()
      update()
    }
    update()
    dialog(sheet)
  }
  catalog.forEach(card => link(one('[data-item]',card),() =>
    openProduct(card,query.has('finish') ? firstVariant(card,query)?.value : null)))
  function row(card, option) {
    const button = document.createElement('button')
    const img = originals.get(card).cloneNode()
    img.alt = ''
    if (option?.dataset.src) img.src = option.dataset.src
    button.append(img,identity(card) + (option ? ' · ' + option.value : ''))
    button.onclick = () => openProduct(card,option?.value)
    return button
  }
  for (const button of all('.fh-saved, .fm-saved')) button.onclick = () => {
    const box = one('.ac-list',list)
    box.replaceChildren()
    catalog.forEach(card => variants.get(card).forEach(option => {
      if (saved.has(card.dataset.id + ':' + option.value)) box.append(row(card,option))
    }))
    one('.ac-none',list).hidden = !!box.childElementCount
    dialog(list,button)
  }
  const field = one('#find')
  field.oninput = () => {
    const word = fold(field.value)
    const box = one('.ac-list',search)
    box.replaceChildren()
    for (const card of catalog) {
      const names = [identity(card),one('.td-owner',card).textContent,labelFor(card.dataset.set)].join(' ')
      const code = variants.get(card).find(o => fold(o.value) === word)
      if (code || fold(names).includes(word)) box.append(row(card,code))
    }
    one('[role=status]',search).textContent = count(box.childElementCount)
  }
  one('.hbtn--search').onclick = event => {
    dialog(search,event.currentTarget)
    field.value = ''
    field.oninput()
    field.focus()
  }
  listCount()
  query = read()
  bar.hidden = false
  one('.tl-steps').hidden = false
  const slideParam = Number(new URLSearchParams(location.search).get('slide'))
  step(history.state?.slide ?? (Number.isInteger(slideParam) && slideParam >= 0 && slideParam < slides.length ? slideParam : 0))
  render()
  sizeLine()
  document.fonts.ready.then(sizeLine)
  window.addEventListener('resize',sizeLine)
  if (new URLSearchParams(location.search).has('choose')) filters(true)
})()
