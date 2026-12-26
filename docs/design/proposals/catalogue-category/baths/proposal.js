// Greek and English review pages only. All contents and links are present in the markup.
(() => {
  const one = (q, root = document) => root.querySelector(q)
  const all = (q, root = document) => [...root.querySelectorAll(q)]
  const t = (el, en) => document.documentElement.lang === 'en' ? en : el
  const focus = node => node.focus({preventScroll:true})
  const shell = one('.ad-page')
  // Native modal dialogs isolate focus and restore it to the opener.
  const menu = one('#menu-panel')
  function open(box, trigger) {
    all('dialog[open]').forEach(d => d.close())
    if (trigger && trigger.hasAttribute('aria-expanded')) {
      trigger.setAttribute('aria-expanded', 'true')
      box.addEventListener('close', () => trigger.setAttribute('aria-expanded', 'false'), {once:true})
    }
    box.showModal()
    box.scrollTop = 0
  }
  all('dialog').forEach(box => {
    one('[data-close]', box).onclick = () => box.close()
    box.addEventListener('click', e => {
      if (e.target !== box) return
      const r = box.getBoundingClientRect()
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) box.close()
    })
  })
  one('#menu-toggle').onclick = e => open(menu, e.currentTarget)
  document.addEventListener('click', e => {
    const link = e.target.closest('a')
    if (!link || e.defaultPrevented) return
    if (link.matches('[data-brand], [href^="/"]')) {
      e.preventDefault()
      open(one('#outside'))
    } else {
      link.closest('dialog')?.close()
    }
  })

  const search = one('#header-search')
  const index = all('[data-index]', search)
  const query = one('#k-query')
  const fold = str => str.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replace(/ς/g, 'σ')
  function find() {
    const words = fold(query.value).trim().split(/\s+/)
    for (const link of index) {
      const text = fold(link.textContent + ' ' + link.dataset.text)
      link.hidden = !words.every(word => text.includes(word))
    }
    const count = index.filter(link => !link.hidden).length
    one('[role="status"]', search).textContent = count
      ? count + ' ' + (count === 1 ? t('μοντέλο', 'model') : t('μοντέλα', 'models'))
      : t('Δεν βρέθηκαν μοντέλα.', 'No matching models.')
  }
  one('.hbtn--search').onclick = e => {
    query.value = ''
    find()
    open(search, e.currentTarget)
    focus(query)
  }
  query.oninput = find
  search.onkeydown = e => {
    const matches = index.filter(link => !link.hidden)
    if (e.key === 'Escape' && query.value) {
      e.preventDefault()
      query.value = ''
      find()
      focus(query)
    } else if (e.key === 'Enter' && e.target === query) {
      e.preventDefault()
      matches[0]?.click()
    } else if (['ArrowDown', 'ArrowUp'].includes(e.key)) {
      e.preventDefault()
      const order = [query, ...matches]
      const delta = e.key === 'ArrowDown' ? 1 : -1
      order[(order.indexOf(e.target) + delta + order.length) % order.length].focus()
    }
  }

  // Keep the address and the language links in sync with the same option IDs.
  const page = one('main')
  const id = page.dataset.model
  const picker = one('[data-picker]')
  const groups = all('[data-choice]', picker)
  const params = new URLSearchParams(location.search)
  const inputs = group => all('input[type=radio]', group)
  const current = group => inputs(group).find(input => input.checked)
  const options = () => new URLSearchParams(groups.map(group => [current(group).name, current(group).value]))
  const itemKey = () => id + '?' + options()
  const labels = () => {
    const values = groups.map(group => current(group).dataset.name)
    if (id === 'reef' && !save) {
      const names = JSON.parse(row.dataset.names)
      for (const k of ['pos', 'pnl']) if (Object.hasOwn(names[k], params.get(k))) values.push(names[k][params.get(k)])
    }
    return values.join(' · ')
  }
  const row = index.find(a => a.dataset.index === id)
  const subject = () => row.dataset.maker + ' · ' + row.dataset.title + ' · ' + labels()
  const status = one('#status')
  // The drawing follows the selected footprint and wall position.
  const board = one('.b-board')
  const views = all('[data-view]')
  function setView(active) {
    views.forEach(button => button.setAttribute('aria-pressed', String(active === button)))
    all('.b-drawing').forEach((view, i) => view.hidden = i !== Number(active.dataset.view))
  }
  if (views.length) {
    setView(views[0])
    views.forEach(button => button.onclick = () => setView(button))
  }

  // Local review data only. Keep distinct finishes, sizes and systems separate.
  const key = 'afd-baths-review-1'
  const savedBox = one('#saved')
  const count = document.createElement('span')
  count.className = 'header-count'
  one('.fh-saved').append(count)
  let saved = new Set()
  const save = one('[data-save]')
  function refresh() {
    count.textContent = saved.size
    count.hidden = !saved.size
    all('[data-count]', menu).forEach(n => { n.textContent = saved.size; n.dataset.count = saved.size })
    if (save) {
      const active = saved.has(itemKey())
      save.setAttribute('aria-pressed', String(active))
      save.setAttribute('aria-label', active ? t('Αφαίρεση από τη λίστα', 'Remove from list') : t('Προσθήκη στη λίστα', 'Add to list'))
      one('span', save).textContent = active ? t('Στη λίστα', 'Saved') : t('Λίστα', 'Save')
    }
    const items = []
    for (const value of saved) {
      const [model, query] = value.split('?')
      const entry = index.find(a => a.dataset.index === model)
      if (!entry || !query) continue
      const link = entry.cloneNode(true)
      link.hidden = false
      link.setAttribute('href', entry.getAttribute('href') + '?' + query)
      const names = JSON.parse(entry.dataset.names)
      one('small', link).textContent = [...new URLSearchParams(query)].map(([k,v]) => names[k]?.[v]).filter(Boolean).join(' · ')
      const remove = document.createElement('button')
      remove.className = 'b-remove'
      remove.textContent = t('Αφαίρεση', 'Remove')
      remove.setAttribute('aria-label', remove.textContent + ' ' + link.textContent)
      remove.onclick = () => {
        saved.delete(value)
        persist()
        focus(one('.b-remove', savedBox) || one('[data-close]', savedBox))
      }
      const box = document.createElement('div')
      box.className = 'b-item'
      box.append(link, remove)
      items.push(box)
    }
    one('p', savedBox).hidden = !!items.length
    one('.k-results', savedBox).replaceChildren(...items)
  }
  function restore() {
    try {
      const stored = JSON.parse(localStorage.getItem(key) || '[]')
      if (Array.isArray(stored)) saved = new Set(stored.filter(s => typeof s === 'string'))
    } catch {}
    refresh()
  }
  function persist() {
    try { localStorage.setItem(key, JSON.stringify([...saved])) } catch {}
    refresh()
  }
  if (save) save.onclick = () => {
    const value = itemKey()
    if (saved.has(value)) saved.delete(value)
    else saved.add(value)
    persist()
  }
  all('.fh-saved, .fm-saved').forEach(button => button.onclick = () => open(savedBox, button))
  window.addEventListener('pageshow', restore)
  window.addEventListener('storage', e => { if (e.key === key) restore() })

  // No personal details leave the prototype.
  const form = one('#enquiry form')
  const fields = one('.site-enquiry__fields', form)
  const room = one('[name=showroom]', form)
  const message = one('textarea', form)
  const choices = all('input[name=type]', form)
  const choice = () => choices.find(radio => radio.checked)
  let prefill = ''
  function reveal() {
    fields.hidden = !choice()
    if (fields.hidden) return
    const next = subject()
    if (!message.value) message.value = next
    else if (prefill && prefill !== next && message.value.startsWith(prefill)) {
      message.value = next + message.value.slice(prefill.length)
    }
    prefill = next
  }
  choices.forEach(radio => radio.onchange = reveal)
  all('[data-ask]').forEach(a => a.onclick = e => {
    e.preventDefault()
    if (menu.open) menu.close()
    choices.find(r => r.value === a.dataset.ask).checked = true
    reveal()
    if (a.dataset.roomChoice) room.value = a.dataset.roomChoice
    one('#enquiry').scrollIntoView({block:'start'})
    focus(choice())
  })
  function review(e) {
    e.preventDefault()
    if (!choice()) return
    const box = one('#review')
    const lines = [one('.ad-choice__title', choice().parentNode).textContent, room.selectedOptions[0].textContent]
    if (!message.value.includes(subject())) lines.push(subject())
    if (message.value) lines.push(message.value)
    one('p', box).textContent = lines.join('\n')
    open(box)
  }
  form.onsubmit = review
  one('.s-preview', form).onclick = review

  function sync(changed) {
    const selection = options()
    // The Reef section offers size only. Keep the two product choices on a return visit.
    if (id === 'reef' && !save) {
      const names = JSON.parse(row.dataset.names)
      for (const k of ['pos', 'pnl']) {
        const value = params.get(k)
        if (value && Object.hasOwn(names[k], value)) selection.set(k, value)
      }
    }
    for (const group of groups) {
      const output = one('[data-value]', group)
      if (output) output.textContent = current(group).dataset.name
    }
    all('[data-when]').forEach(el => {
      const [k,v] = el.dataset.when.split('=')
      el.hidden = selection.get(k) !== v
    })
    if (board && selection.has('pos')) board.dataset.placement = selection.get('pos')
    const query = '?' + selection
    all('[hreflang]').forEach(link => link.setAttribute('href', link.getAttribute('href').split(/[?#]/)[0] + query + location.hash))
    all('.k-trail a[href$=".html"],.k-trail a[href*=".html?"]').forEach(link => {
      link.setAttribute('href', link.getAttribute('href').split('?')[0] + query)
    })
    all('[data-product]').forEach(link => link.setAttribute('href', row.getAttribute('href') + query))
    if (changed) {
      status.textContent = labels()
      try {history.replaceState(null, '', location.pathname + query + location.hash)} catch {}
    }
    reveal()
    refresh()
  }
  for (const group of groups) {
    const option = inputs(group).find(input => params.get(input.name) === input.value)
    if (option) option.checked = true
    group.onchange = e => sync(e.target.name)
  }
  restore()
  sync('')
  window.addEventListener('hashchange', () => sync(''))
  shell.classList.add('k-on')
})()
