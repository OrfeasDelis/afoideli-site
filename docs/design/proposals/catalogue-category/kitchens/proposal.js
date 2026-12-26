// Greek and English review pages only. All contents and links are present in the markup.
(() => {
  const one = (q, root = document) => root.querySelector(q)
  const all = (q, root = document) => [...root.querySelectorAll(q)]
  const t = (el, en) => document.documentElement.lang === 'en' ? en : el
  const focus = node => node.focus({preventScroll:true})
  const shell = one('.ad-page')
  const cover = one('.k-cover')
  if (cover) {
    const header = one('.fh')
    const pin = () => header.classList.toggle('header--solid', scrollY > 45)
    pin()
    window.addEventListener('scroll', pin, {passive:true})
    const slides = all('.k-slide')
    const credits = all('.k-credits a')
    let current = 0
    function step(by) {
      const was = document.activeElement
      const group = [slides, credits].find(items => items.includes(was))
      current = (current + by + slides.length) % slides.length
      one('img', slides[current]).loading = 'eager'
      for (const items of [slides, credits]) items.forEach((item, i) => {
        item.classList.toggle('is-active', current === i)
        item.inert = i !== current
      })
      one('.k-counter span').textContent = String(current + 1).padStart(2, '0')
      if (group) focus(group[current])
    }
    step(0)
    all('[data-step]').forEach(button => button.onclick = () => step(Number(button.dataset.step)))
    cover.onkeydown = e => {
      if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return
      e.preventDefault()
      step(e.key === 'ArrowLeft' ? -1 : 1)
    }
    let start
    cover.addEventListener('touchstart', e => {
      start = e.touches.length === 1 ? e.touches[0] : null
    }, {passive:true})
    cover.addEventListener('touchend', e => {
      if (!start) return
      const dx = e.changedTouches[0].clientX - start.clientX
      const dy = e.changedTouches[0].clientY - start.clientY
      if (Math.abs(dx) > Math.max(50, Math.abs(dy) * 1.5)) step(dx < 0 ? 1 : -1)
      start = null
    }, {passive:true})
  }

  // Keep the equivalent choice in the other language, including the right section.
  const languageLinks = all('a[hreflang]')
  function translate(query, hash) {
    languageLinks.forEach(link => {
      link.search = query
      link.hash = hash
    })
  }
  function options(name, render) {
    const radios = all('input[name="' + name + '"]')
    if (!radios.length) return
    const key = new URLSearchParams(location.search).get(name)
    const input = radios.find(r => r.value === key) || radios.find(r => r.checked) || radios[0]
    input.checked = true
    render(input.value, false)
    radios.forEach(radio => radio.onchange = () => render(radio.value, true))
  }
  options('plan', (value, changed) => {
    all('[data-example]').forEach(item => item.hidden = item.dataset.example !== value)
    if (changed || location.hash === '#plans') translate('?plan=' + value, '#plans')
  })
  options('layout', (value, changed) => {
    const cards = all('.k-card')
    cards.forEach(card => card.hidden = value !== 'all' && card.dataset.plan !== value)
    const count = cards.filter(card => !card.hidden).length
    one('.k-total').textContent = count
    one('.k-browse-invite').hidden = count % 2 === 0
    const query = value === 'all' ? '' : '?layout=' + value
    const hash = changed ? '#rooms' : location.hash
    translate(query, hash)
    if (changed) {
      try { history.replaceState(null, '', location.pathname + query + hash) } catch {}
    }
  })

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
      open(one(link.hasAttribute('data-brand') ? '#brand' : '#outside'))
    } else {
      link.closest('dialog')?.close()
    }
  })

  const scene = one('.k-scene')
  if (scene) {
    const clear = one('.k-clear')
    const dots = all('.k-dot')
    let selected
    function inspect(dot) {
      const zoom = !!dot
      if (dot) {
        scene.style.setProperty('--x', dot.style.left)
        scene.style.setProperty('--y', dot.style.top)
      }
      dots.forEach(item => item.setAttribute('aria-pressed', String(item === dot)))
      all('[data-tip]').forEach(tip => tip.hidden = tip.dataset.tip !== dot?.dataset.focus)
      one('#inspect p').hidden = zoom
      clear.hidden = !zoom
      scene.classList.toggle('is-zoom', zoom)
      if (dot || selected) focus(dot ? clear : selected)
      selected = dot
    }
    dots.forEach(dot => dot.onclick = () => inspect(dot))
    clear.onclick = () => inspect(null)
    one('img', scene).onclick = () => { if (selected) inspect(null) }
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && selected && !one('dialog[open]')) inspect(null)
    })
    one('[data-expand]').onclick = () => open(one('#full'))
  }

  const search = one('#header-search')
  const index = all('[data-index]', search)
  const query = one('#k-query')
  const fold = str => str.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replace(/ς/g, 'σ')
  function find() {
    const words = fold(query.value).trim().split(/\s+/)
    for (const link of index) {
      const text = fold('Scavolini ' + link.textContent + ' ' + link.dataset.text)
      link.hidden = !words.every(word => text.includes(word))
    }
    const count = index.filter(link => !link.hidden).length
    one('[role="status"]', search).textContent = count
      ? count + ' ' + (count === 1 ? t('σύνθεση', 'composition') : t('συνθέσεις', 'compositions'))
      : t('Δεν βρέθηκαν συνθέσεις.', 'No matching compositions.')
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

  // One local list across both languages. Only specific compositions can be saved.
  const store = 'afd-kitchens-review-poetica-v1'
  const savedBox = one('#saved')
  const count = document.createElement('span')
  count.className = 'header-count'
  one('.fh-saved').append(count)
  let saved = new Set()
  function refresh() {
    count.textContent = saved.size
    count.hidden = !saved.size
    all('[data-count]', menu).forEach(n => { n.textContent = saved.size; n.dataset.count = saved.size })
    all('[data-save]').forEach(b => {
      const active = saved.has(b.dataset.save)
      b.setAttribute('aria-pressed', String(active))
      one('span', b).textContent = active ? t('Στη λίστα', 'Saved') : t('Λίστα', 'Save')
    })
    const links = index.filter(row => saved.has(row.dataset.index)).map(row => {
      const copy = row.cloneNode(true)
      copy.hidden = false
      return copy
    })
    one('p', savedBox).hidden = !!links.length
    one('.k-results', savedBox).replaceChildren(...links)
  }
  function restore() {
    try { saved = new Set(JSON.parse(localStorage.getItem(store) || '[]')) } catch {}
    refresh()
  }
  restore()
  window.addEventListener('pageshow', restore)
  window.addEventListener('storage', e => { if (e.key === store) restore() })
  all('[data-save]').forEach(b => b.onclick = () => {
    const key = b.dataset.save
    if (saved.has(key)) saved.delete(key)
    else saved.add(key)
    try { localStorage.setItem(store, JSON.stringify([...saved])) } catch {}
    refresh()
  })
  all('.fh-saved, .fm-saved').forEach(b => b.onclick = () => open(savedBox))

  // Local review only. Never send or store form contents.
  const form = one('#enquiry form')
  const fields = one('.site-enquiry__fields', form)
  const room = one('[name=showroom]', form)
  const message = one('textarea', form)
  const title = 'Scavolini · ' + one('h1').textContent
  const choices = all('input[name=type]', form)
  const choice = () => choices.find(radio => radio.checked)
  function reveal() {
    fields.hidden = !choice()
    if (!fields.hidden && !message.value) message.value = title
  }
  choices.forEach(radio => radio.onchange = reveal)
  window.addEventListener('pageshow', reveal)
  reveal()
  all('[data-ask]').forEach(a => a.onclick = e => {
    e.preventDefault()
    if (menu.open) menu.close()
    choices.find(r => r.value === a.dataset.ask).checked = true
    reveal()
    if (a.dataset.roomChoice) room.value = a.dataset.roomChoice
    if (a.hasAttribute('data-file')) {
      const file = a.dataset.file === '0' ? t('Κατάλογος PDF', 'PDF catalogue') : t('Χρωματολόγιο PDF', 'PDF colour chart')
      if (!message.value.includes(file)) message.value += '\n' + file
    }
    one('#enquiry').scrollIntoView({block:'start'})
    focus(choice())
  })
  function review(e) {
    e.preventDefault()
    if (!choice()) return
    const box = one('#review')
    const type = one('.ad-choice__title', choice().parentNode).textContent
    const lines = [type, room.selectedOptions[0].textContent]
    if (!message.value.includes(title)) lines.push(title)
    if (message.value) lines.push(message.value)
    one('p', box).textContent = lines.join('\n')
    open(box)
  }
  form.onsubmit = review
  one('.s-preview', form).onclick = review
  shell.classList.add('k-on')
})()
