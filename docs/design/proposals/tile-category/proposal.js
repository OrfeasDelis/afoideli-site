// The proposal works as two ordinary lists and GET forms. Enhance only the interactions under review.
(() => {
  const root = document.querySelector('.td');
  if (!root) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => Array.from(node.querySelectorAll(selector));
  const english = document.documentElement.lang === 'en';
  const word = (el, en) => english ? en : el;
  const url = new URL(location.href);
  const snapshot = url.pathname.includes('/proposals/tile-category/');
  const bar = one('.td-bar'), picker = one('#filters'), error = one('.td-error');
  const announce = text => { one('#announce').textContent = text; };
  const views = all('.td-set');
  const tabs = all('[data-kind]');
  const density = one('.td-density');
  const [larger, smaller] = all('button',density);
  const tablet = matchMedia('(min-width:761px)'), desktop = matchMedia('(min-width:1051px)');
  const session = {
    read(key) { try { return sessionStorage.getItem('tiles.' + key); } catch { return null; } },
    write(key,value) { try { sessionStorage.setItem('tiles.' + key,value); } catch { /* Optional. */ } }
  };

  // Let the repository's static stand visit the matching language and look snapshots too.
  if (snapshot) {
    for (const a of document.querySelectorAll('a[href]')) {
      const match = /^(\/en)?\/categories\/tiles\/(?:([a-z-]+)\/)?$/.exec(a.pathname);
      if (match && !a.search && !a.hash) {
        const [,en,look] = match;
        a.href = (look || (en ? 'en' : 'index')) + (look && en ? '-en' : '') + '.html';
      }
    }
  }

  const rail = one('.td-looks');
  // A hover or keyboard focus previews a material. Touch follows the real link on the first tap.
  // Wait for every changed face before revealing it. A slower earlier preview can never take over.
  const mural = one('.td-mural');
  if (mural) {
    const index = one('.td-index'), current = one('[aria-current]',index);
    const faces = all('[data-slot]',mural);
    let intent = 0, target = current;
    for (const img of all('img',mural)) {
      img.onerror = () => { mural.hidden = true; };
      if (img.complete && !img.naturalWidth) mural.hidden = true;
    }
    function preview(link) {
      if (!link || link === target || mural.hidden) return;
      target = link;
      const version = ++intent;
      const palette = link.dataset.palette.split(' ');
      const swaps = faces.map(face => {
        const src = palette[face.dataset.slot] || face.dataset.original;
        const old = one('img',face);
        if (src === old.src) return null;
        const next = new Image(320,320);
        next.alt = '';
        next.src = src;
        return {old,next};
      }).filter(Boolean);
      Promise.all(swaps.map(({next}) => next.decode())).then(() => {
        if (version !== intent) return;
        for (const {old,next} of swaps) {
          one('.td-previous',old.parentElement)?.remove();
          old.replaceWith(next);
          if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const previous = old;
            previous.className = 'td-previous';
            next.after(previous);
            for (const event of ['animationend','animationcancel']) previous.addEventListener(event,() => previous.remove(),{once:true});
          }
        }
      }).catch(() => { if (version === intent) target = null; });
    }
    index.addEventListener('pointerover',e => {
      if (e.pointerType === 'mouse') preview(e.target.closest('a'));
    });
    index.addEventListener('pointerleave',() => preview(one('a:focus-visible',index) || current));
    index.addEventListener('focusin',e => preview(e.target.closest('a')));
    index.addEventListener('focusout',e => { if (!index.contains(e.relatedTarget)) preview(current); });
  }
  rail.addEventListener('keydown', e => {
    if (!['ArrowLeft','ArrowRight','Home','End'].includes(e.key)) return;
    const items = all('a',rail), delta = e.key === 'ArrowLeft' ? -1 : 1;
    e.preventDefault();
    items[e.key === 'Home' ? 0 : e.key === 'End' ? items.length-1 :
      (items.indexOf(e.target) + delta + items.length) % items.length].focus();
  });
  const active = () => views.find(section => !section.hidden);
  function columns(delta = 0) {
    const group = desktop.matches ? 'wide' : tablet.matches ? 'middle' : 'phone';
    const key = active().id + '.' + group;
    const initial = desktop.matches ? 4 : tablet.matches ? 3 : 2;
    const min = tablet.matches ? 2 : 1;
    const max = tablet.matches ? Math.min(7,Math.max(initial,Math.floor((bar.clientWidth + 16) / 192))) : 2;
    const count = Math.max(min,Math.min(max,(Number(session.read(key)) || initial) + delta));
    root.style.setProperty('--columns',count);
    larger.disabled = count <= min;
    smaller.disabled = count >= max;
    density.classList.toggle('is-large',count === 2);
    if (delta) {
      session.write(key,count);
      announce(word('Στήλες','Columns') + ' ' + count);
      if (!tablet.matches) (count === 1 ? smaller : larger).focus({preventScroll:true});
    }
  }
  larger.onclick = () => columns(-1);
  smaller.onclick = () => columns(1);
  window.addEventListener('resize', () => columns());
  let y = scrollY;
  window.addEventListener('scroll', () => {
    if (Math.abs(scrollY-y) < 6) return;
    bar.classList.toggle('td-away',scrollY > y && scrollY > 420 && !picker.childElementCount);
    y = scrollY;
  },{passive:true});

  let request, opener;
  function cancel() {
    request?.abort();
    request = null;
    root.removeAttribute('aria-busy');
    error.hidden = true;
  }
  async function load(address,selector,apply) {
    cancel();
    const pending = request = new AbortController();
    root.setAttribute('aria-busy','true');
    try {
      const response = await fetch(address,{signal:pending.signal,headers:{'X-Tile-Preview':selector}});
      if (!response.ok) throw Error();
      const doc = new DOMParser().parseFromString(await response.text(),'text/html');
      const fragment = doc.querySelector(selector);
      if (!fragment) throw Error();
      if (pending === request) apply(fragment);
    } catch (e) {
      if (!pending.signal.aborted) error.hidden = false;
    } finally {
      if (pending === request) { root.removeAttribute('aria-busy'); request = null; }
    }
  }
  function closePicker(focus = true) {
    cancel();
    picker.replaceChildren();
    for (const a of all('.td-tools a')) a.setAttribute('aria-expanded','false');
    if (focus) (opener || one('.td-filter'))?.focus({preventScroll:true});
    opener = null;
  }
  function setView(name,remember) {
    const panel = one('#' + (name === 'products' ? 'products' : 'collections')) || views[0];
    for (const view of views) view.hidden = view !== panel;
    for (const tab of tabs) {
      const on = tab.dataset.kind === panel.id;
      tab.setAttribute('aria-selected',on);
      tab.tabIndex = on ? 0 : -1;
    }
    if (remember) {
      closePicker(false);
      session.write('view',panel.id);
      const target = new URL(location.href);
      target.searchParams.set('view',panel.id);
      target.hash = '';
      for (const key of ['choose','find','offset']) target.searchParams.delete(key);
      history.replaceState(null,'',target);
      announce(one('h2',panel).textContent + ' ' + panel.dataset.count);
    }
    for (const form of all('.td-query,.td-options,.td-find')) {
      let input = form.elements.namedItem('view');
      if (!input) {
        input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'view';
        form.append(input);
      }
      input.value = panel.id;
    }
    for (const a of all('.td-tools a,.td-tags a,.td-groups a')) {
      const target = new URL(a.href);
      target.searchParams.set('view',panel.id);
      a.href = target;
    }
    columns();
  }
  if (views.length === tabs.length) {
    one('.td-views').setAttribute('role','tablist');
    for (const tab of tabs) {
      const id = tab.dataset.kind;
      tab.setAttribute('role','tab');
      tab.setAttribute('aria-controls',id);
      one('#'+id).setAttribute('role','tabpanel');
      tab.onclick = event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        setView(id,true);
      };
      tab.onkeydown = event => {
        if (!['ArrowRight','ArrowLeft','Home','End',' '].includes(event.key)) return;
        event.preventDefault();
        const to = event.key === ' ' ? tab : event.key === 'Home' ? tabs[0] :
          event.key === 'End' ? tabs.at(-1) : tabs.find(t => t !== tab) || tab;
        to.focus({preventScroll:true});
        to.click();
      };
    }
  } else {
    one('[data-kind="'+views[0].id+'"]').setAttribute('aria-current','page');
  }
  for (const panel of views) {
    one('h2',panel).classList.add('ad-sr');
    const other = one('.td-empty a[href^="#"]',panel);
    if (other) other.onclick = e => {
      e.preventDefault();
      const tab = one('[data-kind="'+other.hash.slice(1)+'"]');
      tab.click(); tab.focus();
    };
  }
  const starting = ['#products','#collections'].includes(location.hash) ? location.hash.slice(1) :
    (!url.search && !url.hash && session.read('view')) || root.dataset.view;
  setView(starting,false);
  density.hidden = false;
  root.classList.add('ready');

  // Requests for choices are independent of pagination. Preserve unticked and ticked draft values
  // across searches and groups. Submitting the form is always plain navigation, also on Enter.
  function options(target) {
    const draft = one('.td-options');
    if (draft) {
      const to = new URLSearchParams(new FormData(draft));
      for (const k of ['choose','find','offset']) if (target.searchParams.has(k)) to.set(k,target.searchParams.get(k));
      target.search = to;
    }
    load(target,'#filters',section => {
      const holder = section.firstElementChild;
      if (!holder) throw Error();
      picker.replaceChildren(holder);
      for (const link of all('.td-tools a')) link.setAttribute('aria-expanded',link === opener);
      const first = one('[name=find]',holder) || one('input[type=checkbox]',holder) || one('[aria-current]',holder);
      if (first) first.focus({preventScroll:true});
      for (const swatch of all('img',holder)) swatch.onerror = () => swatch.remove();
      if (picker.getBoundingClientRect().bottom > innerHeight || picker.getBoundingClientRect().top < 0)
        picker.scrollIntoView({block:'start',behavior:'instant'});
    });
  }
  for (const a of all('.td-tools a')) {
    a.setAttribute('aria-controls','filters');
    a.setAttribute('aria-expanded','false');
  }
  root.addEventListener('keydown',event => {
    if (event.key === 'Escape' && (picker.childElementCount || opener)) {
      event.preventDefault(); closePicker();
    }
  });
  root.addEventListener('input',cancel);
  root.addEventListener('change',e => {
    const form = e.target.closest('.td-options');
    if (!form) return;
    const target = new URL(form.action);
    target.search = new URLSearchParams(new FormData(form));
    load(target,'#totals',value => { one('output',form).textContent = value.textContent; });
  });
  root.addEventListener('submit',e => {
    cancel();
    if (!e.target.matches('.td-find')) return;
    e.preventDefault();
    const address = new URL(e.target.action);
    address.search = new URLSearchParams(new FormData(e.target));
    options(address);
  });
  root.addEventListener('click',e => {
    const link = e.target.closest('a');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    if (link.matches('[data-dismiss]')) { e.preventDefault(); closePicker(); }
    if (link.matches('[data-options]')) {
      e.preventDefault();
      if (link === opener && picker.childElementCount) return closePicker();
      if (!picker.contains(link)) opener = link;
      options(new URL(link.href));
    }
    if (link.matches('.td-page a')) {
      e.preventDefault();
      if (request) return;
      const panel = link.closest('.td-set');
      load(link.href,'#'+panel.id,fragment => {
        const cards = all('article',fragment);
        if (!cards.length) throw Error();
        one('.td-grid',panel).append(...cards);
        one('.td-page',panel).replaceWith(one('.td-page',fragment));
        cards.forEach(bindCard);
        one('h3 a',cards[0]).focus({preventScroll:true});
        cards[0].scrollIntoView({block:'start',behavior:'instant'});
        announce(one('.td-page',panel).textContent.trim());
      });
    }
  });

  // Use the shared saved-list and Moodboards stores. The image shown determines the board finish.
  const dialog = one('#boards');
  function bindCard(card) {
    const {id,maker,parent,collection,finish,tone} = card.dataset;
    const img = one('img',card), save = one('.td-save',card), add = one('.td-board',card);
    if (img) {
      const failed = () => {
        if (img.hasAttribute('srcset')) { img.removeAttribute('srcset'); return; }
        img.hidden = true;
        img.parentElement.classList.add('ad-media--empty');
        one('.ad-media__msg',card).hidden = false;
        if (add) add.hidden = true;
      };
      img.onerror = failed;
      if (img.complete && !img.naturalWidth) failed();
    }
    if (!save) return;
    const name = one('h3 a',card).textContent;
    const link = new URL(one('h3 a',card).href);
    const code = link.searchParams.get('cod');
    const href = link.pathname.replace(/\/$/,'') + link.search;
    const item = {id:code ? id+'-'+code : id,kind:code ? 'selection' : 'model',name:code ? name+' '+code : name,
      brand:maker+' · '+collection,href,image:img?.src};
    if (code) item.sel = one('.td-code',card).textContent;
    if (window.AFD?.saved) {
      save.hidden = false;
      window.AFD.saved.toggle(save,{item});
    }
    if (!add || img?.hidden || !window.AFD?.moodboards) return;
    add.hidden = false;
    add.onclick = () => {
      const entry = {id:parent,name:collection,brandName:maker,href:(english?'/en':'')+'/collections/'+parent};
      const choice = {
        id:['p',id,finish,code].filter(Boolean).join(':'), label:tone || name, model:name, component:null,
        type:'isolated-product',labelled:true,exact:!!code,
        ref:code ? {product:id,finish,code,href,save:item.id,name:item.name} : null,
        image:{src:new URL(img.src).pathname,url:img.src,srcset:img.srcset,width:img.getAttribute('width'),height:img.getAttribute('height'),alt:img.alt}
      };
      one('img',dialog)?.remove();
      const preview = new Image(96,96);
      preview.alt = '';
      preview.src = img.currentSrc || img.src;
      one('figure',dialog).prepend(preview);
      one('figcaption',dialog).textContent = [collection,name,tone,code].filter(Boolean).join(' · ');
      const status = one('[role=status]',dialog);
      status.textContent = '';
      for (const button of all('[data-board]',dialog)) {
        button.disabled = false;
        button.onclick = () => {
          const board = Number(button.dataset.board);
          const layer = window.AFD.moodboards.add({entry,choice},{board});
          button.disabled = !!layer;
          status.textContent = layer ? word('Προστέθηκε στον πίνακα ','Added to board ') + (board ? 'B.' : 'A.') :
            word('Ο πίνακας είναι γεμάτος.','This board is full.');
          if (layer) one('a',dialog).focus();
        };
      }
      dialog.showModal();
    };
  }
  all('.td-card').forEach(bindCard);
  if (dialog) dialog.addEventListener('click',e => {
    const r = dialog.getBoundingClientRect();
    if (e.target === dialog && (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom)) dialog.close();
  });
})();
