// Static design review. In WordPress each view and page comes from the listing tables.
(() => {
  const one = (selector, root = document) => root.querySelector(selector)
  const all = (selector, root = document) => [...root.querySelectorAll(selector)]
  const en = document.documentElement.lang === 'en'
  const t = (el, english) => en ? english : el
  const plain = event => !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey && !event.button
  const fold = value => value.trim().normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replaceAll('ς', 'σ')
  const count = n => n + ' ' + (n === 1 ? t('αποτέλεσμα','result') : t('αποτελέσματα','results'))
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
  const label = input => input.closest('label').querySelector('span span').textContent
  const labelFor = id => {
    const input = checks.find(i => i.name === 'set' && i.value === id)
    return input ? label(input) : ''
  }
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


  // The same category and option keys work in both languages.
  function read() {
    const raw = new URLSearchParams(location.search)
    const clean = new URLSearchParams()
    const line = raw.get('line')
    if (line && line !== 'all' && lines.some(a => a.dataset.line === line)) clean.set('line',line)
    for (const i of checks) {
      if (raw.getAll(i.name).includes(i.value)) clean.append(i.name,i.value)
    }
    if (['models','products'].includes(raw.get('view')) ||
        (!raw.has('view') && (clean.size || location.hash === '#products'))) clean.set('view','products')
    return clean
  }
  const changed = (params, fields) => {
    const next = new URLSearchParams(params)
    for (const [k,v] of Object.entries(fields)) v ? next.set(k,v) : next.delete(k)
    return next
  }
  const url = params => (params.size ? '?' + params : '') + '#browse'
  function remember(replace) {
    const suffix = query.size ? '?' + query : ''
    const state = {slide, mirrors:true}
    try {
      history[replace ? 'replaceState' : 'pushState'](state,'',base + suffix + (replace ? location.hash : ''))
    } catch { /* The same controls still work in a file viewer with restricted history. */ }
    const translated = new URLSearchParams(query)
    if (slide) translated.set('slide',slide)
    actions.forEach(([a,path]) => a.setAttribute('href',path + (translated.size ? '?' + translated : '') + (suffix ? '#browse' : '')))
  }

  // The two lighting versions of a mirror share a result. An unknown value matches no explicit choice.
  const values = (card,key) => (card.dataset[key] || '').split(' ').filter(Boolean)
  const keys = ['line',...new Set(checks.map(i => i.name))]
  const matching = params => catalog.filter(card => keys.every(key =>
    !params.has(key) || values(card,key).some(value => params.has(key,value))))
  function withLine(key) {
    const line = key === 'all' ? '' : key
    const next = changed(query,{line,view:'products'})
    return matching(next).length ? next : changed(new URLSearchParams(),{line,view:'products'})
  }
  const selected = () => {
    const draft = new URLSearchParams()
    if (query.has('line')) draft.set('line',query.get('line'))
    checks.filter(i => i.checked).forEach(i => draft.append(i.name,i.value))
    return draft
  }


  function totals() {
    const draft = selected()
    const scope = catalog.filter(c => !draft.has('line') || c.dataset.line === draft.get('line'))
    for (const group of all('fieldset',panel)) {
      let narrows = false
      for (const input of all('input',group)) {
        const {name,value} = input
        const baseCount = scope.filter(c => values(c,name).includes(value)).length
        const n = matching(changed(draft,{[name]:value})).length
        const row = input.closest('label')
        row.hidden = !baseCount && !input.checked
        input.disabled = !n && !input.checked
        one('small',row).textContent = '(' + n + ')'
        if (input.checked || (baseCount && baseCount < scope.length)) narrows = true
      }
      group.hidden = !narrows
    }
    const n = matching(draft).length
    one('output',panel).textContent = '(' + n + ')'
    one('button[type=submit]',panel).disabled = !n
  }
  function filters(open) {
    if (toggle.hidden) open = false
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
    focus(toggle.hidden ? one('[aria-current]',looks) : toggle)
  }
  link(one('[data-reset]'),() => { checks.forEach(i => i.checked = false); totals() })
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !one('dialog[open]') && !panel.hidden) {
      filters(false); focus(toggle); one('#browse').scrollIntoView({behavior:'instant'})
    }
  })

  function failed(img) {
    const frame = img.closest('.td-picture, .mi-figure')
    if (frame) {
      img.hidden = true
      frame.classList.add('ad-media--empty')
      img.nextElementSibling.hidden = false
    } else img.closest('.tl-room')?.classList.add('mi-failed')
  }
  document.addEventListener('error', event => { if (event.target instanceof HTMLImageElement) failed(event.target) },true)
  all('img[src]').filter(i => i.complete && !i.naturalWidth).forEach(failed)

  function render() {
    filters(false)
    const items = matching(query)
    const ids = new Set(items.map(c => c.dataset.set))
    const products = query.get('view') === 'products'
    const applied = checks.filter(i => query.has(i.name,i.value))
    const line = query.get('line') || 'all'
    toggle.hidden = !applied.length && line !== 'all' && catalog.filter(c => c.dataset.line === line).length <= 1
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
    one('#collections').hidden = products || !items.length
    one('#products').hidden = !products || !items.length
    one('.td-empty').hidden = !!items.length
    collections.forEach(c => c.hidden = !ids.has(c.dataset.id))
    one('[data-products]').href = url(changed(query,{view:'products'}))

    for (const card of catalog) card.hidden = !items.includes(card)
    // Keep collection photographs relevant when the selection matches another model in that range.
    for (const card of collections) {
      const first = items.find(c => c.dataset.set === card.dataset.id)
      const photo = one('img',card)
      if (!photo.dataset.original) {
        photo.dataset.original = photo.getAttribute('src')
        photo.dataset.alt = photo.alt
        photo.dataset.position = photo.style.objectPosition
      }
      const match = first && items.filter(c => c.dataset.set === first.dataset.set).length === 1 &&
        catalog.filter(c => c.dataset.set === first.dataset.set).length > 1 ? one('img',first) : null
      const next = match ? match.getAttribute('src') : photo.dataset.original
      if (photo.getAttribute('src') !== next) {
        photo.hidden = false
        photo.nextElementSibling.hidden = true
        photo.parentElement.classList.remove('ad-media--empty')
        photo.style.objectPosition = match ? 'center' : photo.dataset.position
        photo.alt = match ? match.alt : photo.dataset.alt
        photo.src = next
      }
    }
    one('.tl-filter span').textContent = applied.length ? '(' + applied.length + ')' : ''
    one('.tl-applied').hidden = !items.length || (!applied.length && line === 'all')
    const message = products ? count(items.length) : ids.size + (ids.size === 1 ? t(' συλλογή',' collection') : t(' συλλογές',' collections'))
    one('#totals').textContent = status.textContent = message
    const chips = one('.mi-chips')
    chips.replaceChildren()
    for (const input of applied) {
      const chip = document.createElement('a')
      const next = changed(query,{})
      next.delete(input.name,input.value)
      chip.href = url(next)
      chip.setAttribute('aria-label',t('Αφαίρεση','Remove') + ' · ' + label(input))
      chip.append(label(input),one('#piece [data-close] svg').cloneNode(true))
      link(chip,() => { go(next); focus(toggle.hidden ? one('[aria-current]',looks) : toggle) })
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

  // Review only. The extra references link to their maker. None enters the live shortlist.
  const menu = one('#menu-panel')
  const search = one('#header-search')
  const sheet = one('#piece')
  const list = one('#saved')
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

  const identity = card => one('h3',card).textContent
  function openProduct(card, code) {
    const picture = one('.mi-figure',sheet)
    const original = one('img',card)
    const image = original.cloneNode()
    const fallback = one('p',picture)
    image.loading = 'eager'
    picture.replaceChildren(image,fallback)
    fallback.hidden = !image.hidden
    picture.classList.toggle('ad-media--empty',image.hidden)
    one('#piece-title').textContent = identity(card)
    const detail = one('.mi-details',sheet)
    detail.replaceChildren(one('.mi-record',card).cloneNode(true))
    detail.firstElementChild.hidden = false
    const select = one('select',detail)
    if (select) {
      const option = all('option',select).find(o => code ? o.value === code : query.has('light',o.dataset.light))
      if (option) select.value = option.value
    }
    dialog(sheet)
  }
  for (const card of catalog) link(one('[data-item]',card),() => openProduct(card))
  for (const button of all('.fh-saved, .fm-saved')) button.onclick = () => dialog(list,button)
  // The local design shows the brand's mirrors. Its ordinary link points to the site profile.
  for (const a of all('.td-owner a,.td-makers a')) link(a,() => {
    const maker = a.getAttribute('href').split('/').filter(Boolean).pop()
    go(new URLSearchParams({maker,view:'products'}))
  })
  const field = one('#find')
  const compact = s => fold(s).replace(/\s/g,'')
  field.oninput = () => {
    const word = compact(field.value)
    const box = one('.mi-list',search)
    box.replaceChildren()
    const row = (card,code='') => {
      const button = document.createElement('button')
      const img = one('img',card).cloneNode()
      img.alt = ''
      button.append(img,identity(card) + (code ? ' · ' + code : ''))
      button.onclick = () => openProduct(card,code)
      box.append(button)
    }
    for (const card of catalog) {
      const names = [identity(card),one('.td-owner',card).textContent,labelFor(card.dataset.set),
        one('.mi-code',card).textContent,one('.mi-article',card)?.textContent || ''].join(' ')
      if (compact(names).includes(word)) row(card)
      else {
        const choices = all('option',card).filter(o => o.value && compact(o.value).includes(word))
        const exact = choices.find(o => compact(o.value) === word)
        for (const o of exact ? [exact] : choices) row(card,o.value)
      }
    }
    one('[role=status]',search).textContent = count(box.childElementCount)
  }
  one('.hbtn--search').onclick = event => {
    dialog(search,event.currentTarget)
    field.value = ''
    field.oninput()
    field.focus()
  }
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
