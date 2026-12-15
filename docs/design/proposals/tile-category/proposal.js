/* Two complete lists come from the HTML. The proposal only narrows them. */
(() => {
  "use strict";
  const root = document.querySelector(".tiles");
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const label = (el, en) => document.documentElement.lang === "el" ? el : en;
  const norm = value => value.toLowerCase().normalize("NFD").replace(/×|χ/g, "x").replace(/[^\p{L}\p{N}]+/gu, "");
  const sheet = one("#criteria");
  const detail = one("#detail");
  const query = one("#query");
  const active = one(".tiles-active");
  const chips = one(".ad-chiprow");
  const status = one("#updates");
  const empty = one("#empty");
  const switchView = one("button", empty);
  const controls = all("[data-open]");
  const galleries = finishPhotos();
  const filters = all(".tiles-group").map(node => {
    const choices = all(".ad-check", node).map(row => {
      const input = one("input", row);
      const text = one("span", row).textContent;
      return { row, input, id: Number(input.value), text, term: norm(text) };
    });
    return {
      node, choices, key: node.dataset.key, button: one(".tiles-fold", node),
      body: one("[role=group]", node), search: one("input[type=search]", node),
      list: one(".tiles-options", node), empty: one("p", node)
    };
  });

  // One group per source format. Each holds a surface, a size, then only
  // colours linked to this row. Numbers point into this page's checkbox lists.
  // Zero means no evidence. Separate uncoded palette entries stay separate.
  function readCard(node) {
    const link = one("h3 a", node);
    const brand = one(".ad-card__brand", node).textContent;
    const id = link.pathname.split("/").filter(Boolean).pop();
    const kind = node.classList.contains("ad-card--model") ? "model" : "collection";
    const name = link.textContent;
    const item = { id, kind, name, brand, href: link.pathname.replace(/\/$/, "") };
    const img = one(".ad-media img", node);
    if (img) item.image = img.src;
    const save = one("#save").content.firstElementChild.cloneNode(true);
    save.setAttribute("aria-describedby", link.getAttribute("aria-describedby"));
    save.setAttribute("aria-label", save.getAttribute("aria-label") + " · " + name);
    one(".ad-card__media", node).append(save);
    window.AFD.saved.toggle(save, { item });
    const rows = node.dataset.options.split(";").map(line => {
      const [surface, size, ...colour] = line.split(",").map(Number);
      return { surface, size, colour };
    });
    const card = { node, link, name, brand, rows, term: norm(brand + " " + name),
      maker: Number(node.dataset.maker), set: node.dataset.set };
    if (galleries[id] && img) {
      card.gallery = galleries[id];
      card.item = item;
      card.original = { src: img.src, alt: img.alt, path: link.pathname };
    }
    // Only the pilot has destination pages in the static review server.
    // Preserve the actual bilingual href for WordPress and for every crawler.
    if (card.set !== "florim-sensiterre") {
      link.addEventListener("click", event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        openReview(card);
      });
    }
    return card;
  }

  const views = all("[role=tab]").map(tab => {
    const panel = one("#" + tab.getAttribute("aria-controls"));
    const more = one(".tiles-more", panel);
    const cards = all("article", panel).map(readCard);
    const grid = one(".ad-grid", panel);
    panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", tab.id);
    one("h2", panel).classList.add("ad-sr");
    return { tab, panel, grid, more, cards, step: 0, limit: 0, matches: cards, name: one("h2", panel).textContent };
  });
  const cards = views.flatMap(v => v.cards);
  let view = views[0];
  let exactSet = "";
  const palettes = new Map(views[0].cards.map(card => [
    card.set, new Map((card.node.dataset.samples || "").split(" ").filter(Boolean).map(pair => {
      const [id, path] = pair.split(":");
      return [Number(id), path];
    }))
  ]));
  // Only request samples that reach the open list. Equal colour names
  // across different ranges do not imply equal material samples.
  const swatches = new IntersectionObserver(entries => {
    for (const { target, isIntersecting } of entries) {
      if (!isIntersecting) continue;
      const sample = target.dataset.sample;
      if (sample) {
        const img = new Image();
        img.alt = "";
        img.src = window.AFD.media(sample);
        img.addEventListener("error", () => img.remove());
        target.prepend(img);
      }
      swatches.unobserve(target);
    }
  }, { root: one("[data-key=colour] .tiles-options") });

  function selected() {
    return Object.fromEntries(filters.map(f => [f.key, new Set(f.choices.filter(c => c.input.checked).map(c => c.id))]));
  }

  // A single colour may span more than one surface. Show a documented
  // matching front view, and deep-link only if the article is unambiguous.
  function showFinish(card, colour, surfaces, sizes) {
    const { src, alt, path } = card.original;
    const options = card.gallery.filter(([name, , , en, el, size]) =>
      name === colour && (!en || !surfaces.size || surfaces.has(label(el || en, en))) &&
      (!size || !sizes.size || sizes.has(size)));
    const chosen = options.find(row => row[1]);
    const frame = one(".ad-media", card.node);
    const url = chosen ? new URL(chosen[1], src).href : src;
    const suffix = options.length === 1 && options[0][2] ? "?cod=" + encodeURIComponent(options[0][2]) : "";
    const signature = JSON.stringify([colour, chosen, suffix]);
    if ((!card.signature && !colour) || signature === card.signature) return;
    card.signature = signature;
    card.link.href = path + suffix;
    const item = { ...card.item, href: path.replace(/\/$/, "") + suffix };
    if (colour && !chosen) delete item.image;
    else item.image = url;
    window.AFD.saved.toggle(one(".ad-savebtn", card.node), { item });
    if (colour && !chosen) {
      // This model has photos of other finishes only.
      const current = one("img", frame);
      if (current) pending(current);
      return;
    }
    if (one("img", frame)?.src === url) return;
    const img = new Image();
    img.loading = "lazy";
    img.decoding = "async";
    img.alt = chosen ? [card.name, colour, label(chosen[4] || chosen[3], chosen[3])].filter(Boolean).join(" · ") : alt;
    img.src = url;
    frame.classList.remove("ad-media--empty");
    frame.replaceChildren(img);
  }

  // In one pass, find matching records and options consistent with every
  // OTHER facet. A second maker or colour broadens only its own group.
  function match() {
    const { maker, colour, surface, size } = selected();
    const term = norm(query.value);
    const available = { maker: new Set(), colour: new Set(), surface: new Set(), size: new Set() };
    const samples = new Map();
    const found = new Set();
    for (const card of cards) {
      if (exactSet && card.set !== exactSet) continue;
      if (term && !card.term.includes(term)) continue;
      const brandOK = !maker.size || maker.has(card.maker);
      for (const row of card.rows) {
        const colOK = !colour.size || row.colour.some(id => colour.has(id));
        const surfaceOK = !surface.size || surface.has(row.surface);
        const sizeOK = !size.size || size.has(row.size);
        if (colOK && surfaceOK && sizeOK) {
          available.maker.add(card.maker);
          if (brandOK) found.add(card);
        }
        if (!brandOK) continue;
        if (surfaceOK && sizeOK) for (const id of row.colour) {
          available.colour.add(id);
          const sample = palettes.get(card.set)?.get(id);
          samples.set(id, samples.has(id) && sample !== samples.get(id) ? null : sample);
        }
        if (colOK && sizeOK) available.surface.add(row.surface);
        if (colOK && surfaceOK) available.size.add(row.size);
      }
    }
    for (const v of views) v.matches = v.cards.filter(c => found.has(c));
    const names = (index, ids) => new Set(filters[index].choices.filter(c => ids.has(c.id)).map(c => c.text));
    const tone = colour.size === 1 ? filters[1].choices.find(c => colour.has(c.id)).text : "";
    const surfaces = names(2, surface), sizes = names(3, size);
    for (const card of views[1]?.matches || []) {
      if (card.gallery) showFinish(card, tone, surfaces, sizes);
    }
    for (const f of filters) {
      f.available = available[f.key];
      if (f.key === "colour") {
        for (const { row, id } of f.choices) {
          const src = samples.get(id) || "";
          if (src === (row.dataset.sample || "")) continue;
          swatches.unobserve(row);
          one("img", row)?.remove();
          row.dataset.sample = src;
          if (src) swatches.observe(row);
        }
      }
      showChoices(f);
    }
  }

  function showChoices(f) {
    const term = norm(f.search?.value || "");
    let visible = 0;
    let count = 0;
    for (const choice of f.choices) {
      const { row, input, id } = choice;
      const show = input.checked || (f.available.has(id) && choice.term.includes(term));
      if (row.hidden === show) row.hidden = !show;
      if (input.checked) count++;
      if (show) visible++;
    }
    one("small", f.button).textContent = count ? "(" + count + ")" : "";
    f.empty.hidden = visible > 0;
  }

  // Keep the size for each view and screen width when following a look link.
  const [larger, smaller] = all(".tiles-sizes button");
  const columns = one(".tiles-sizes [role=status]");
  const preferences = new Map();
  function sizeGrid(v, change = 0) {
    const initial = Number(getComputedStyle(root).getPropertyValue("--initial-cols")) || 2;
    const min = initial === 2 ? 1 : 2;
    const max = initial === 2 ? (root.clientWidth >= 330 ? 3 : 2)
      : Math.min(7, Math.floor((root.clientWidth + 16) / 176));
    const key = "tiles.columns." + v.panel.id + "." + initial;
    if (!preferences.has(key)) {
      try { preferences.set(key, Number(sessionStorage.getItem(key))); }
      catch { preferences.set(key, 0); }
    }
    // Keep small look pages compact, even if a single collection matches.
    const start = Math.min(initial, Math.max(4, v.cards.length));
    const clamp = n => Math.max(min, Math.min(max, n));
    const count = clamp(clamp(preferences.get(key) || start) + change);
    if (change) {
      preferences.set(key, count);
      try { sessionStorage.setItem(key, String(count)); } catch { /* Local preference still applies. */ }
      columns.textContent = label("Στήλες: ", "Columns: ") + count;
    }
    if (v === view) {
      larger.setAttribute("aria-disabled", String(count === min));
      smaller.setAttribute("aria-disabled", String(count === max));
    }
    v.grid.style.setProperty("--ad-cols", String(count));
    v.columns = count;
    v.step = count * Math.ceil((v === views[0] ? 8 : 12) / count);
  }
  for (const [button, delta] of [[larger, -1], [smaller, 1]]) {
    button.addEventListener("click", () => {
      if (button.getAttribute("aria-disabled") === "true") return;
      sizeGrid(view, delta);
      showPage(view);
    });
  }

  function showPage(v) {
    // Round up to full rows without changing the amount requested by Load more.
    const rows = Math.ceil(v.limit / v.columns);
    const shown = new Set(v.matches.slice(0, Math.max(v.step, rows * v.columns)));
    v.shown = shown.size;
    for (const card of v.cards) card.node.hidden = !shown.has(card);
    v.more.hidden = v.matches.length <= v.step;
    one("button", v.more).hidden = v.matches.length <= v.shown;
    one("span", v.more).textContent = shown.size + label(" από ", " of ") + v.matches.length;
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.textContent = text;
    button.setAttribute("aria-label", label("Αφαίρεση ", "Remove ") + text);
    button.addEventListener("click", () => {
      remove();
      update();
      view.tab.focus();
    });
    chips.append(button);
  }

  function render() {
    for (const v of views) {
      v.tab.setAttribute("aria-selected", String(view === v));
      v.tab.tabIndex = view === v ? 0 : -1;
      one("span", v.tab).textContent = v.matches.length;
      v.panel.hidden = view !== v;
      showPage(v);
    }
    empty.hidden = view.matches.length > 0;
    const other = views.find(v => v !== view && v.matches.length);
    switchView.hidden = !other;
    switchView.textContent = other ? other.tab.textContent : "";
    const counts = views.map(v => v.tab.textContent).join(" · ");
    const summary = [...chips.children].map(c => c.textContent).join(" · ");
    status.textContent = [summary, counts, !empty.hidden && one("p", empty).textContent].filter(Boolean).join(" · ");
    one(".tiles-actions p").textContent = counts;
  }

  function update() {
    match();
    for (const v of views) v.limit = 0;
    chips.replaceChildren();
    if (query.value.trim()) chip(query.value.trim(), () => { query.value = exactSet = ""; });
    for (const f of filters) {
      for (const choice of f.choices) {
        if (choice.input.checked) chip(choice.text, () => { choice.input.checked = false; });
      }
    }
    active.hidden = !chips.childElementCount;
    render();
  }

  function select(v) {
    view = v;
    sizeGrid(view);
    render();
    view.tab.focus();
  }
  for (const v of views) {
    v.tab.addEventListener("click", () => select(v));
    v.tab.addEventListener("keydown", event => {
      const keys = { Home: views[0], End: views.at(-1), ArrowLeft: views.find(other => other !== v), ArrowRight: views.find(other => other !== v) };
      if (!Object.hasOwn(keys, event.key)) return;
      event.preventDefault();
      select(keys[event.key] || v);
    });
    one("button", v.more).addEventListener("click", () => {
      const next = v.matches[v.shown];
      v.limit = v.shown + v.step;
      showPage(v);
      next.link.focus({ preventScroll: true });
      next.node.scrollIntoView({ block: "start" });
      status.textContent = v.name + " " + one("span", v.more).textContent;
    });
  }
  switchView.addEventListener("click", () => select(views.find(v => v !== view)));

  function reset() {
    exactSet = "";
    query.value = "";
    for (const f of filters) {
      if (f.search) f.search.value = "";
      for (const c of f.choices) c.input.checked = false;
    }
  }
  for (const button of all("[data-clear]")) {
    button.addEventListener("click", () => {
      reset();
      update();
      if (!sheet.open) view.tab.focus();
    });
  }

  function expand(key) {
    for (const f of filters) {
      f.body.hidden = f.key !== key;
      f.button.setAttribute("aria-expanded", String(!f.body.hidden));
      if (f.search) f.search.value = "";
      showChoices(f);
      f.list.scrollTop = 0;
    }
  }
  for (const f of filters) {
    f.button.addEventListener("click", () => {
      expand(f.body.hidden ? f.key : "");
      f.button.scrollIntoView({ block: "nearest", behavior: "instant" });
    });
    f.search?.addEventListener("input", () => {
      showChoices(f);
      f.list.scrollTop = 0;
    });
  }
  for (const control of controls) {
    control.addEventListener("click", () => {
      expand(control.dataset.open);
      control.setAttribute("aria-expanded", "true");
      sheet.showModal();
      one(".tiles-scroll").scrollTop = 0;
      const group = filters.find(f => f.key === control.dataset.open);
      group?.button.focus();
    });
  }
  sheet.addEventListener("close", () => {
    for (const control of controls) control.setAttribute("aria-expanded", "false");
  });
  sheet.addEventListener("change", event => {
    if (event.target.type === "checkbox") update();
  });
  query.addEventListener("input", () => {
    exactSet = "";
    update();
  });
  query.addEventListener("keydown", event => {
    if (event.key === "Enter") sheet.close();
  });
  one("[data-apply]").addEventListener("click", () => sheet.close());

  // The static preview does not serve the other 687 destinations. Reuse
  // the card and the record's individual lists, never cross them into SKUs.
  function openReview(card) {
    one(".tiles-picture", detail).replaceChildren(one(".ad-media", card.node).cloneNode(true));
    one(".ad-card__brand", detail).textContent = card.brand;
    one("#detail-title").textContent = card.name;
    one(".tiles-description p").textContent = one(".ad-card__type, .ad-card__desc", card.node)?.textContent || "";
    all("dd", detail).forEach((dd, i) => {
      const f = filters[i + 1];
      const ids = new Set(card.rows.flatMap(row => row[f.key]));
      dd.textContent = f.choices.filter(c => ids.has(c.id)).map(c => c.text).join(" · ");
      dd.parentElement.hidden = !dd.textContent;
    });
    const pieces = one("[data-pieces]");
    pieces.hidden = view !== views[0] || !views[1]?.cards.some(c => c.set === card.set);
    pieces.onclick = () => {
      detail.close();
      reset();
      exactSet = card.set;
      query.value = card.brand + " · " + card.name;
      update();
      select(views[1]);
      view.tab.scrollIntoView({ block: "start" });
    };
    detail.showModal();
    detail.scrollTop = 0;
  }
  for (const dialog of [sheet, detail]) {
    one("[data-close]", dialog).addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", e => {
      if (e.target !== dialog) return;
      const box = dialog.getBoundingClientRect();
      if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) dialog.close();
    });
    dialog.addEventListener("keydown", e => {
      if (e.key === "Escape") {
        e.preventDefault();
        dialog.close();
      }
      if (e.key !== "Tab") return;
      const items = all("button, a[href], input", dialog).filter(n => n.getClientRects().length && !n.disabled);
      const first = items[0], last = items.at(-1);
      if (e.shiftKey && e.target === first || !e.shiftKey && e.target === last) {
        e.preventDefault();
        (e.shiftKey ? last : first).focus();
      }
    });
  }

  function pending(img) {
    const frame = img.closest(".ad-media");
    if (!frame) return;
    frame.classList.add("ad-media--empty");
    frame.replaceChildren(one("#pending").content.cloneNode(true));
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  for (const img of all("img")) if (img.complete && !img.naturalWidth) pending(img);

  const strip = one(".tiles-looks");
  const toggle = one(".tiles-toggle");
  const current = one("[aria-current]", strip);
  const looks = all("a", strip);
  function expandLooks(open) {
    toggle.setAttribute("aria-expanded", String(open));
    for (const link of looks) link.hidden = false;
    if (open || toggle.hidden) return;
    // Keep All and the selected look in reach. Show only whole names.
    const gap = parseFloat(getComputedStyle(strip).columnGap);
    const widths = looks.map(link => link.getBoundingClientRect().width);
    let room = strip.clientWidth - widths[looks.indexOf(current)];
    looks.forEach((link, index) => {
      if (link === current) return;
      room -= widths[index] + gap;
      link.hidden = room < 0;
    });
  }
  toggle.addEventListener("click", () => expandLooks(toggle.getAttribute("aria-expanded") !== "true"));
  toggle.parentElement.addEventListener("keydown", event => {
    if (event.key === "Escape" && toggle.getAttribute("aria-expanded") === "true") {
      expandLooks(false);
      toggle.focus();
    }
  });
  function fitLooks() {
    toggle.hidden = true;
    expandLooks(false);
    toggle.hidden = strip.scrollWidth <= strip.clientWidth;
    if (!toggle.hidden) expandLooks(false);
  }

  root.classList.add("ready");
  views.forEach(v => sizeGrid(v));
  update();
  fitLooks();
  document.fonts.ready.then(fitLooks);
  let width = root.clientWidth;
  new ResizeObserver(() => {
    if (width === root.clientWidth) return;
    width = root.clientWidth;
    fitLooks();
    for (const v of views) {
      sizeGrid(v);
      showPage(v);
    }
  }).observe(root);

  // Review data shared across the 24 static pages. Only products with
  // finish-specific images need an override. Each entry gives the documented
  // name, gallery path relative to the card (null if untied), then, when
  // present, article code, EN and EL surface group and multi-row format.
  function finishPhotos() {
    return {
      "ceramica-sant-agostino-lunaris-lunaris-deco": [["01","lunaris-deco-01-nat-60120-s11-td2-02.webp","CSALUDN112","Nat"],["01","lunaris-deco-01-kry-60120-s11-td2-04.webp","CSALUDK112","Kry"],["02","lunaris-deco-nat-02-60120-s11-td2-04.webp","CSALUDN212","Nat"],["02","lunaris-deco-kry-02-60120-s11-td2-02.webp","CSALUDK212","Kry"]],
      "ceramica-sant-agostino-lunaris-maxi-class": [["White","maxi-class-lunaris-white3.webp","CSAMCLWH34"],["Ivory","maxi-class-lunaris-ivory3.webp","CSAMCLIV34"],["Pearl","maxi-class-lunaris-pearl3.webp","CSAMCLPE34"],["Ocean","maxi-class-lunaris-ocean3.webp","CSAMCLOC34"]],
      "ceramica-sant-agostino-lunaris-maxi-rete-kry": [["White","maxi-rete-white2-kry.webp","CSAMRLWK30"],["Ivory","maxi-rete-ivory4-kry.webp","CSAMRLIK30"],["Pearl","maxi-rete-pearl2-kry.webp","CSAMRLPK30"],["Ocean","maxi-rete-ocean4-kry.webp","CSAMRLOK30"]],
      "ceramica-sant-agostino-lunaris-mosaico": [["White","mosaico-lunaris-white4.webp","CSAMLUWH30"],["Ivory","mosaico-lunaris-ivory2.webp","CSAMLUIV30"],["Pearl",null,"CSAMLUPE30"],["Ocean","mosaico-lunaris-ocean3.webp","CSAMLUOC30"]],
      "florim-araldica-blasone": [["Azzurro","763511-03.webp","763511"],["Blu","763510-01.webp","763510"],["Corallo","763513-01.webp","763513"],["Grigio","763512-01.webp","763512"]],
      "florim-araldica-cemento-blasone": [["Cemento - Blasone Perla","763522.webp","763522"],["Cemento - Blasone Rosa","763520.webp","763520"],["Cemento - Blasone Senape","763521.webp","763521"],["Cemento - Blasone Smeraldo","763519.webp","763519"],["Cemento - Blasone Zaffiro","763518.webp","763518"]],
      "florim-araldica-triangoli": [["Azzurro","763515-01.webp","763515"],["Blu","763514-01.webp","763514"],["Corallo","763517-03.webp","763517"],["Grigio","763516-01.webp","763516"]],
      "florim-archeologie-decoro": [["A","752554-a.webp","752554"],["B","753901-b.webp","753901"],["C","753902-c.webp","753902"],["D","753903-d.webp","753903"]],
      "florim-ardoise-modulo-listello-sfalsato": [["Blanc","739362.webp","739362"],["Ecrù","739364.webp","739364"],["Gris",null,"739366"],["Ivoire","739363.webp","739363"],["Noir","739367.webp","739367"],["Plomb",null,"739365"]],
      "florim-ardoise-modulo-muretto-3d": [["Blanc","739368.webp","739368"],["Ecrù","739370.webp","739370"],["Ivoire","739369.webp","739369"],["Noir","739373.webp","739373"]],
      "florim-ardoise-mosaico-5x5": [["Blanc","739356-e3415a97.webp","739356"],["Ecrù","739358.webp","739358"],["Ivoire","739357.webp","739357"],["Noir","739361.webp","739361"]],
      "florim-ardoise-mosaico-magnum-1-5x3": [["Blanc","747812.webp","747812"],["Ecrù","747813.webp","747813"],["Gris","747814.webp","747814"],["Noir","747815.webp","747815"]],
      "florim-ardoise-mosaico-magnum-7-5x7-5": [["Blanc","747759.webp","747759"],["Ecrù","747760.webp","747760"],["Gris","747761.webp","747761"],["Noir","747762.webp","747762"]],
      "florim-ardoise-staggered-wall-module-magnum-7-5x15": [["Blanc","747789.webp","747789"],["Ecrù","747790.webp","747790"],["Gris","747791.webp","747791"],["Noir","747792.webp","747792"]],
      "florim-artifact-3d-mosaic-5x5": [["Aged_White","760909-dec-2x.webp","760909"],["Used_Grey","760930-dec-2x.webp","760930"],["Vintage_Taupe","760932-dec-2x.webp","760932"],["Worked_Charcoal","760933-dec-2x.webp","760933"],["Worn_Sand","760929-dec-2x.webp","760929"]],
      "florim-artifact-modulo-listello-sfalsato": [["Aged_White","760906.webp","760906"],["Used_Grey","760925.webp","760925"],["Vintage_Taupe","760927.webp","760927"],["Worked_Charcoal","760928.webp","760928"],["Worn_Sand","760924.webp","760924"]],
      "florim-artifact-mosaic-3x3": [["Aged_White","760908.webp","760908"],["Used_Grey","760920.webp","760920"],["Vintage_Taupe","760922.webp","760922"],["Worked_Charcoal","760923.webp","760923"],["Worn_Sand","760919.webp","760919"]],
      "florim-atmospheres-geometries": [["Charme","773947.webp","773947"],["Harmonie","773946.webp","773946"]],
      "florim-authentic-luxe-rustic-edge-80x80": [["Stone Chablis",null,"781615","Matte Leather - R10"],["Stone Dordogne",null,"781616","Matte Leather - R10"],["Stone Jura",null,"781617","Matte Silk - R9"],["Stone Montpellier","781618-20.webp","781618","Matte Leather - R10"]],
      "florim-biotech-herringbone-6-mm": [["Crema Stone","779358.webp","779358"],["Lapis Greige","779360.webp","779360"],["Stonewood","779359.webp","779359"]],
      "florim-biotech-herringbone-9-mm": [["Crema Stone","779358.webp","779361"],["Lapis Greige","779360.webp","779363"],["Stonewood","779359.webp","779362"]],
      "florim-biotech-squares": [["Serizzo Stone","779356.webp","779356"]],
      "florim-biotech-touch": [["Crema Stone","779353.webp","779353"],["Lapis Greige","779355.webp","779355"],["Stonewood","779354.webp","779354"]],
      "florim-buildtech20-modulo-muretto-sfalsato-7-5x15": [["Build Bone CE","767512.webp","767512","Matte","Ματ"],["Build Bone CE","767512.webp","767516","Matte Soft"],["Build Coal CE","767518.webp","767518","Matte Soft"],["Build Mud CE","767517.webp","767517","Matte Soft"],["Build White CE","767511.webp","767511","Matte","Ματ"],["Build White CE","767511.webp","767515","Matte Soft"]],
      "florim-buildtech20-mosaic-3x3": [["Build Bone CE","767495.webp","767495","Matte","Ματ"],["Build Bone CE","767495.webp","767499","Matte Soft"],["Build Coal CE","767501.webp","767501","Matte Soft"],["Build Mud CE","767496.webp","767496","Matte","Ματ"],["Build Mud CE","767496.webp","767500","Matte Soft"],["Build White CE","767494.webp","767494","Matte","Ματ"],["Build White CE","767494.webp","767498","Matte Soft"]],
      "florim-buildtech20-mosaico-magnum-7-5x7-5": [["Build Bone CE","767553.webp","767553"],["Build Coal CE","767555.webp","767555"],["Build Mud CE","767554.webp","767554"],["Build White CE","767552.webp","767552"]],
      "florim-buildtech20-staggered-wall-module-magnum-7-5x15": [["Build Bone CE","767512.webp","767557"],["Build Coal CE","767518.webp","767559"],["Build Mud CE","767517.webp","767558"],["Build White CE","767511.webp","767556"]],
      "florim-bw-marble-decoro-magnum": [["Decor Decor","767918.webp","767918"]],
      "florim-bw-marble-mosaic-3x3": [["Black","767377.webp","767377","Glossy","Γυαλιστερό"],["Black","767377.webp","767386","Matte","Ματ"],["Breach","767380.webp","767380","Glossy","Γυαλιστερό"],["Breach","767380.webp","767389","Matte","Ματ"],["White","767376.webp","767376","Glossy","Γυαλιστερό"],["White","767376.webp","767385","Matte","Ματ"]],
      "florim-bw-marble-mosaico-magnum-1-5x3": [["Black","751203.webp","751203","Glossy","Γυαλιστερό"],["Black","751201.webp","751201","Matte","Ματ"],["Breach","767472.webp","767472","Glossy","Γυαλιστερό"],["Breach","767472.webp","767478","Matte","Ματ"],["White","751202.webp","751202","Glossy","Γυαλιστερό"],["White","751200.webp","751200","Matte","Ματ"]],
      "florim-bw-marble-mosaico-magnum-7-5x7-5": [["Black","751195.webp","751195","Glossy","Γυαλιστερό"],["Black","751193.webp","751193","Matte","Ματ"],["Breach","767448.webp","767448","Glossy","Γυαλιστερό"],["Breach","767448.webp","767454","Matte","Ματ"],["White","751194.webp","751194","Glossy","Γυαλιστερό"],["White","751192.webp","751192","Matte","Ματ"]],
      "florim-bw-marble-staggered-wall-module-magnum-7-5x15": [["Black","751199.webp","751199","Glossy","Γυαλιστερό"],["Black","751197.webp","751197","Matte","Ματ"],["Breach","767460.webp","767460","Glossy","Γυαλιστερό"],["Breach","767460.webp","767466","Matte","Ματ"],["White","751198.webp","751198","Glossy","Γυαλιστερό"],["White","751196.webp","751196","Matte","Ματ"]],
      "florim-casual-life-cannettato": [["Champagne","champagne-cannet.webp","784440"],["Dove Grey","dove-grey-cannet.webp","784442"],["Iron","iron-cannet.webp","784444"],["Talc","talc-cannet.webp","784439"]],
      "florim-casual-life-split-wall": [["Champagne","785975.webp","785975"],["Dove Grey","785976.webp","785976"],["Iron","785977.webp","785977"],["Talc","785974.webp","785974"]],
      "florim-chimera-decoro-colore-120x240": [["Colore Bianco","769443.webp","769443"],["Colore Grigio","769444.webp","769444"]],
      "florim-chimera-decoro-colore-60x120": [["Colore Bianco","769494-01.webp","769494"],["Colore Grigio","769495-01.webp","769495"]],
      "florim-chimera-decoro-empatia-120x240": [["Empatia Bianco","769434.webp","769434","Matte","Ματ"],["Empatia Bianco","769433.webp","769433","Glossy","Γυαλιστερό"],["Empatia Nero","769437.webp","769437","Glossy","Γυαλιστερό"],["Empatia Nero","769438.webp","769438","Matte","Ματ"]],
      "florim-chimera-decoro-empatia-60x120": [["Empatia Bianco","769480-01.webp","769480","Glossy","Γυαλιστερό"],["Empatia Bianco","769481-01.webp","769481","Matte","Ματ"],["Empatia Nero","769482-01.webp","769482","Glossy","Γυαλιστερό"],["Empatia Nero","769483-01.webp","769483","Matte","Ματ"]],
      "florim-chimera-decoro-radici-120x240": [["Radici Beige","769439.webp","769439"],["Radici Grigio","769440.webp","769440"]],
      "florim-chimera-decoro-radici-60x120": [["Radici Beige","769484-01.webp","769484"],["Radici Grigio","769489-01.webp","769489"]],
      "florim-chimera-decoro-ritmo-120x240": [["Ritmo Azzurro","769442.webp","769442"],["Ritmo Beige","769441.webp","769441"]],
      "florim-chimera-decoro-ritmo-60x120": [["Ritmo Azzurro A","769492.webp","769492"],["Ritmo Azzurro B","769493.webp","769493"],["Ritmo Beige A","769490.webp","769490"],["Ritmo Beige B","769491.webp","769491"]],
      "florim-compatta-inserti": [["Limo-Ghiaia","778017.webp","778017"],["Melange","778015.webp","778015"],["Sabbia-Argilla","778016.webp","778016"]],
      "florim-compatta-pis-inserti": [["A","778012.webp","778012"],["B","778013.webp","778013"],["C","778014.webp","778014"]],
      "florim-cromatica-gradiente": [["bianco-rosa","9000196.webp","9000196","Glossy","Γυαλιστερό"],["bianco-rosa","9000196.webp","9000197","Matte","Ματ"],["grigio-verde","9000198.webp","9000199","Matte","Ματ"],["grigio-verde","9000198.webp","9000198","Glossy","Γυαλιστερό"]],
      "florim-earthtech-decoro-fronds-120x240": [["Carbon_Ground","772731.webp","772731"],["Desert_Ground","772733.webp","772733"]],
      "florim-earthtech-decoro-fronds-120x280": [["Carbon_Ground","772725.webp","772725"],["Desert_Ground","772727-2e7c381f.webp","772727"]],
      "florim-earthtech-decoro-leaves-120x240": [["Pumice_Ground","772735-d5f9c0e8.webp","772735"]],
      "florim-earthtech-decoro-leaves-120x280": [["Pumice_Ground","772729-a085901c.webp","772729"]],
      "florim-earthtech-modulo-listello-sfalsato": [["Carbon_Flakes","772426.webp","772426","Matte PTV","Ματ PTV"],["Carbon_Flakes","772426.webp","772432","Glossy","Γυαλιστερό"],["Carbon_Ground","772420.webp","772420","Matte PTV","Ματ PTV"],["Desert_Flakes","772424.webp","772424","Matte PTV","Ματ PTV"],["Desert_Flakes","772424.webp","772430","Glossy","Γυαλιστερό"],["Desert_Ground","772418.webp","772418","Matte PTV","Ματ PTV"],["Fog_Flakes","772425.webp","772425","Matte PTV","Ματ PTV"],["Fog_Flakes","772425.webp","772431","Glossy","Γυαλιστερό"],["Fog_Ground","772419.webp","772419","Matte PTV","Ματ PTV"],["Outback_Flakes","772428.webp","772428","Matte PTV","Ματ PTV"],["Outback_Flakes","772428.webp","772434","Glossy","Γυαλιστερό"],["Outback_Ground","772422.webp","772422","Matte PTV","Ματ PTV"],["Pumice_Flakes","772423.webp","772423","Matte PTV","Ματ PTV"],["Pumice_Flakes","772423.webp","772429","Glossy","Γυαλιστερό"],["Pumice_Ground","772417.webp","772417","Matte PTV","Ματ PTV"],["Savannah_Flakes","772427.webp","772427","Matte PTV","Ματ PTV"],["Savannah_Flakes","772427.webp","772433","Glossy","Γυαλιστερό"],["Savannah_Ground","772421.webp","772421","Matte PTV","Ματ PTV"]],
      "florim-earthtech-mosaic-3x3": [["Carbon_Flakes","772402.webp","772402","Matte PTV","Ματ PTV"],["Carbon_Flakes","772402.webp","772438","Glossy","Γυαλιστερό"],["Carbon_Ground","772396.webp","772396","Matte PTV","Ματ PTV"],["Desert_Flakes","772400.webp","772400","Matte PTV","Ματ PTV"],["Desert_Flakes","772400.webp","772436","Glossy","Γυαλιστερό"],["Desert_Ground","772394.webp","772394","Matte PTV","Ματ PTV"],["Fog_Flakes","772401.webp","772401","Matte PTV","Ματ PTV"],["Fog_Flakes","772401.webp","772437","Glossy","Γυαλιστερό"],["Fog_Ground","772395.webp","772395","Matte PTV","Ματ PTV"],["Outback_Flakes","772404.webp","772404","Matte PTV","Ματ PTV"],["Outback_Flakes","772404.webp","772440","Glossy","Γυαλιστερό"],["Outback_Ground","772398.webp","772398","Matte PTV","Ματ PTV"],["Pumice_Flakes","772399.webp","772399","Matte PTV","Ματ PTV"],["Pumice_Flakes","772399.webp","772435","Glossy","Γυαλιστερό"],["Pumice_Ground","772393.webp","772393","Matte PTV","Ματ PTV"],["Savannah_Flakes","772403.webp","772403","Matte PTV","Ματ PTV"],["Savannah_Flakes","772403.webp","772439","Glossy","Γυαλιστερό"],["Savannah_Ground","772397.webp","772397","Matte PTV","Ματ PTV"]],
      "florim-earthtech-mosaico-magnum-7-5x7-5": [["Carbon_Ground","772408.webp","772408"],["Desert_Ground","772406.webp","772406"],["Fog_Ground","772407.webp","772407"],["Outback_Ground","772410.webp","772410"],["Pumice_Ground","772405.webp","772405"],["Savannah_Ground","772409.webp","772409"]],
      "florim-earthtech-staggered-wall-module-magnum-7-5x15": [["Carbon_Ground","772526.webp","772526"],["Desert_Ground","772524.webp","772524"],["Fog_Ground","772525.webp","772525"],["Outback_Ground","772528.webp","772528"],["Pumice_Ground","772523.webp","772523"],["Savannah_Ground","772527.webp","772527"]],
      "florim-easy-life-springs": [["Cool Springs","780881-04.webp","780881"],["Warm Springs","780882-04.webp","780882"]],
      "florim-eccentric-luxe-charm": [["Charm","779338.webp","779338"]],
      "florim-elemental-stone-3d-mosaic-5x30": [["Cream Dolomia","767186.webp","767186","Glossy","Γυαλιστερό"],["Cream Limestone","767176.webp","767176","Glossy","Γυαλιστερό"],["Cream Sandstone","767174.webp","767174","Glossy","Γυαλιστερό"],["Grey Dolomia","767196.webp","767196","Glossy","Γυαλιστερό"],["Grey Limestone","767192.webp","767192","Glossy","Γυαλιστερό"],["Grey Sandstone","767189.webp","767189","Glossy","Γυαλιστερό"],["White Dolomia","767171.webp","767172","Glossy","Γυαλιστερό"],["White Dolomia","767171.webp","767171","Matte","Ματ"],["White Limestone","767169.webp","767170","Glossy","Γυαλιστερό"],["White Limestone","767169.webp","767169","Matte","Ματ"],["White Sandstone","767167.webp","767168","Glossy","Γυαλιστερό"],["White Sandstone","767167.webp","767167","Matte","Ματ"]],
      "florim-elemental-stone-modulo-listello-sfalsato-mix": [["Cream Dolomia","767036.webp","767036"],["Cream Limestone","767035.webp","767035"],["Cream Sandstone","767028.webp","767028"],["Grey Dolomia","767039.webp","767039"],["Grey Limestone","767038.webp","767038"],["Grey Sandstone","767037.webp","767037"],["White Dolomia","767027.webp","767027"],["White Limestone","767025.webp","767025"],["White Sandstone","767024.webp","767024"]],
      "florim-elemental-stone-mosaic-3x3": [["Cream Dolomia","767151.webp","767151","Glossy","Γυαλιστερό"],["Cream Dolomia","767150.webp","767150","Matte","Ματ"],["Cream Limestone","767149.webp","767149","Glossy","Γυαλιστερό"],["Cream Limestone","767147.webp","767147","Matte","Ματ"],["Cream Sandstone","767148.webp","767148","Glossy","Γυαλιστερό"],["Cream Sandstone","767034.webp","767034","Matte","Ματ"],["Grey Dolomia","767157.webp","767157","Glossy","Γυαλιστερό"],["Grey Dolomia","767156.webp","767156","Matte","Ματ"],["Grey Limestone","767154.webp","767155","Glossy","Γυαλιστερό"],["Grey Limestone","767154.webp","767154","Matte","Ματ"],["Grey Sandstone","767153.webp","767153","Glossy","Γυαλιστερό"],["Grey Sandstone","767152.webp","767152","Matte","Ματ"],["White Dolomia","767033.webp","767033","Glossy","Γυαλιστερό"],["White Dolomia","767032.webp","767032","Matte","Ματ"],["White Limestone","767031.webp","767031","Glossy","Γυαλιστερό"],["White Limestone","767030.webp","767030","Matte","Ματ"],["White Sandstone","767029.webp","767029","Glossy","Γυαλιστερό"],["White Sandstone","767026.webp","767026","Matte","Ματ"]],
      "florim-essential-mood-dots": [["Dots","779337.webp","779337"]],
      "florim-essential-mood-line": [["Color 01","779328.webp","779328"],["Color 02","779329.webp","779329"],["Color 03","779330.webp","779330"],["Cool 01","779331.webp","779331"],["Cool 02","779332.webp","779332"],["Cool 03","779333.webp","779333"],["Warm 01","779334.webp","779334"],["Warm 02","779335.webp","779335"],["Warm 03","779336.webp","779336"]],
      "florim-euridice-decoro": [["Discendente","752573.webp","752573"],["Obliquo","752571.webp","752571"],["Obliquo verticale","752568.webp","752568"],["Orizzontale lungo","752572.webp","752572"],["Orizzontale quadrato","752557.webp","752557"]],
      "florim-flowtech-modulo-listello-sfalsato": [["Aged Bronze","756616.webp","756616"],["Burnished","756617.webp","756617"],["Russet","756615.webp","756615"]],
      "florim-flowtech-mosaico-magnum-1-5x3": [["Aged Bronze","756628.webp","756628"],["Burnished","756629.webp","756629"],["Russet","756627.webp","756627"]],
      "florim-flowtech-mosaico-magnum-7-5x7-5": [["Aged Bronze","756625.webp","756625"],["Burnished","756626.webp","756626"],["Russet","756624.webp","756624"]],
      "florim-flowtech-staggered-wall-module-magnum-7-5x15": [["Aged Bronze","756622.webp","756622"],["Burnished","756623.webp","756623"],["Russet","756621.webp","756621"]],
      "florim-glam-luxe-groove": [["Apuano Oro","decor-groove-apuano-oro-cannet.webp","794011"],["Baroque Red","decor-groove-baroque-red-cannet.webp","794012"],["Calcarea Greige","decor-groove-calcarea-greige-cannet.webp","794016"],["Coral Reef","decor-groove-coral-reef-cannet.webp","794020"],["Forest Green","decor-groove-forest-green-cannet.webp","794013"],["Mahal","decor-groove-mahal-cannet.webp","794019"],["Muted Sand","decor-groove-muted-sand-cannet.webp","794017"],["Orobic Wave","decor-groove-orobic-wave-cannet.webp","794018"],["Orosei Crust","decor-groove-orosei-crust-cannet.webp","794015"],["Persian Greige","decor-groove-persian-greige-cannet.webp","794014"]],
      "florim-glam-luxe-harmonic": [["Apuano Oro","decor-harmonic-apuano-oro-cannet.webp","794022"],["Mahal","decor-harmonic-mahal-cannet.webp","794021"],["Orosei Crust","decor-harmonic-orosei-crust-cannet.webp","794023"]],
      "florim-heritage-luxe-maze": [["Maze","775659-maze.webp","775659"]],
      "florim-heritage-luxe-picket": [["Picket","775657-picket-02.webp","775657"]],
      "florim-heritage-luxe-trinity": [["Trinity","775658-trinity-3.webp","775658"]],
      "florim-i-marmi-mosaic-3x15": [["Brèche Capraia","767572.webp","767572","Glossy","Γυαλιστερό"],["Calacatta Gold","750721.webp","750721","Glossy","Γυαλιστερό"],["Calacatta Gold","753299.webp","753299","Matte","Ματ"],["Charming Amber","756312.webp","756312","Glossy","Γυαλιστερό"],["Charming Amber","756306.webp","756306","Matte","Ματ"],["Statuario","748340.webp","748340","Glossy","Γυαλιστερό"],["Statuario","748339.webp","748339","Matte Soft"],["Étoile Crème","761845.webp","761849","Glossy","Γυαλιστερό"],["Étoile Crème","761845.webp","761845","Matte","Ματ"]],
      "florim-i-marmi-mosaico-3d-3x3": [["Calacatta Gold",null,"750710"],["Statuario","748341.webp","748341"]],
      "florim-i-marmi-mosaico-magnum-7-5x7-5": [["Calacatta Gold","750869.webp","750869","Glossy","Γυαλιστερό"],["Calacatta Gold","753302.webp","753302","Matte","Ματ"],["Charming Amber","756366.webp","756366","Glossy","Γυαλιστερό"],["Charming Amber","756360.webp","756360","Matte","Ματ"],["Statuario","747773.webp","747773","Glossy","Γυαλιστερό"],["Statuario","747772.webp","747772","Matte Soft"],["Étoile Crème","761821.webp","761827","Glossy","Γυαλιστερό"],["Étoile Crème","761821.webp","761821","Matte","Ματ"],["Étoile Illusion","761830.webp","761830","Glossy","Γυαλιστερό"],["Étoile Illusion","761824.webp","761824","Matte","Ματ"],["Étoile Symphonie","761829.webp","761829","Glossy","Γυαλιστερό"],["Étoile Symphonie","761823.webp","761823","Matte","Ματ"]],
      "florim-i-marmi-staggered-wall-module-magnum-7-5x15": [["Calacatta Gold","750871.webp","750871","Glossy","Γυαλιστερό"],["Calacatta Gold","753303.webp","753303","Matte","Ματ"],["Charming Amber","756354.webp","756354","Glossy","Γυαλιστερό"],["Charming Amber","756348.webp","756348","Matte","Ματ"],["Statuario","747803.webp","747803","Glossy","Γυαλιστερό"],["Statuario","747802.webp","747802","Matte Soft"],["Étoile Crème","761809.webp","761815","Glossy","Γυαλιστερό"],["Étoile Crème","761809.webp","761809","Matte","Ματ"],["Étoile Illusion","761818.webp","761818","Glossy","Γυαλιστερό"],["Étoile Illusion","761812.webp","761812","Matte","Ματ"],["Étoile Symphonie","761817.webp","761817","Glossy","Γυαλιστερό"],["Étoile Symphonie","761811.webp","761811","Matte","Ματ"]],
      "florim-industrial-decoro-a": [["Moka/Taupe","739436.webp","739436"],["Plomb/Steel","739437.webp","739437"],["Sage/Plomb","739435.webp","739435"],["Taupe/Ivory","739434.webp","739434"]],
      "florim-industrial-decoro-b": [["Moka/Taupe","739440.webp","739440"],["Plomb/Steel","739441.webp","739441"],["Sage/Plomb","739439.webp","739439"],["Taupe/Ivory","739438.webp","739438"]],
      "florim-industrial-decoro-listello-sfalsato-mix": [["Ivory/Moka/Taupe","739191.webp","739191"],["Sage/Plomb/Steel","739190.webp","739190"]],
      "florim-industrial-decoro-puzzle": [["Ivory","739829ivory.webp","739829_ivory"],["Moka","739829moka.webp","739829_moka"],["Plomb","739829plomb.webp","739829_plomb"],["Sage","739829sage.webp","739829_sage"],["Steel","739829steel.webp","739829_steel"],["Taupe","739829taupe.webp","739829_taupe"]],
      "florim-industrial-mosaic-3x3": [["Ivory","739130.webp","739130"],["Moka","739134.webp","739134"],["Plomb","739135.webp","739135"],["Sage","739131.webp","739131"],["Steel","739132.webp","739132"],["Taupe","739133.webp","739133"]],
      "florim-industrial-mosaico-magnum-1-5x3": [["Ivory","747742.webp","747742"],["Moka","747744.webp","747744"],["Plomb","747747.webp","747747"],["Sage","747745.webp","747745"],["Steel","747746.webp","747746"],["Taupe","747743.webp","747743"]],
      "florim-industrial-mosaico-magnum-7-5x7-5": [["Ivory","747722.webp","747722"],["Moka","747724.webp","747724"],["Plomb","747727.webp","747727"],["Sage","747725.webp","747725"],["Steel","747726.webp","747726"],["Taupe","747723.webp","747723"]],
      "florim-industrial-staggered-wall-module-magnum-7-5x15": [["Ivory","747732.webp","747732"],["Moka","747734.webp","747734"],["Plomb","747737.webp","747737"],["Sage","747735.webp","747735"],["Steel","747736.webp","747736"],["Taupe","747733.webp","747733"]],
      "florim-la-roche-modulo-listello-sfalsato-mix": [["La Roche Blanc","742236.webp","742236"],["La Roche Ecru","742237.webp","742237"],["La Roche Grey","742238.webp","742238"],["La Roche Mud","742239.webp","742239"]],
      "florim-la-roche-modulo-muretto-3d-inclinato": [["La Roche Blanc","742240.webp","742240"],["La Roche Ecru","742241.webp","742241"],["La Roche Grey","742242.webp","742242"],["La Roche Mud","742243.webp","742243"]],
      "florim-la-roche-mosaico-5x5": [["La Roche Blanc","742228.webp","742228"],["La Roche Ecru","742229.webp","742229"],["La Roche Grey","742230.webp","742230"],["La Roche Mud","742231.webp","742231"]],
      "florim-la-roche-mosaico-magnum-1-5x3": [["La Roche Blanc","747818.webp","747818"],["La Roche Ecru","747819.webp","747819"],["La Roche Grey","747820.webp","747820"]],
      "florim-la-roche-mosaico-magnum-7-5x7-5": [["La Roche Blanc","747765.webp","747765"],["La Roche Ecru","747766.webp","747766"],["La Roche Grey","747767.webp","747767"]],
      "florim-la-roche-staggered-wall-module-magnum-7-5x15": [["La Roche Blanc","747795.webp","747795"],["La Roche Ecru","747796.webp","747796"],["La Roche Grey","747797.webp","747797"]],
      "florim-les-origines-mosaic-3x15": [["Origines Argent","770351.webp","770355","Glossy","Γυαλιστερό"],["Origines Argent","770351.webp","770351","Matte","Ματ"],["Origines Blanc","770353.webp","770357","Glossy","Γυαλιστερό"],["Origines Blanc","770353.webp","770353","Matte","Ματ"],["Origines Ombre Dorée","770352.webp","770356","Glossy","Γυαλιστερό"],["Origines Ombre Dorée","770352.webp","770352","Matte","Ματ"],["Origines Or","770354.webp","770358","Glossy","Γυαλιστερό"],["Origines Or","770354.webp","770354","Matte","Ματ"]],
      "florim-les-origines-mosaico-magnum-7-5x7-5": [["Origines Argent","770383.webp","770387","Glossy","Γυαλιστερό"],["Origines Argent","770383.webp","770383","Matte","Ματ"],["Origines Blanc","770385.webp","770389","Glossy","Γυαλιστερό"],["Origines Blanc","770385.webp","770385","Matte","Ματ"],["Origines Ombre Dorée","770384.webp","770388","Glossy","Γυαλιστερό"],["Origines Ombre Dorée","770384.webp","770384","Matte","Ματ"],["Origines Or","770386.webp","770390","Glossy","Γυαλιστερό"],["Origines Or","770386.webp","770386","Matte","Ματ"]],
      "florim-les-origines-staggered-wall-module-magnum-7-5x15": [["Origines Argent","770375.webp","770379","Glossy","Γυαλιστερό"],["Origines Argent","770375.webp","770375","Matte","Ματ"],["Origines Blanc","770377.webp","770381","Glossy","Γυαλιστερό"],["Origines Blanc","770377.webp","770377","Matte","Ματ"],["Origines Ombre Dorée","770376.webp","770380","Glossy","Γυαλιστερό"],["Origines Ombre Dorée","770376.webp","770376","Matte","Ματ"],["Origines Or","770378.webp","770382","Glossy","Γυαλιστερό"],["Origines Or","770378.webp","770378","Matte","Ματ"]],
      "florim-maps-3d-mosaic-5x5": [["Beige","747471.webp","747471"],["Dark Grey","747472.webp","747472"],["Graphite","747473.webp","747473"],["Light Grey","747452.webp","747452"],["White","747470.webp","747470"]],
      "florim-maps-modulo-listello-sfalsato": [["Beige","747476.webp","747476"],["Dark Grey","747478.webp","747478"],["Graphite","747479.webp","747479"],["Light Grey","747477.webp","747477"],["White","747475.webp","747475"]],
      "florim-maps-mosaic-3x3": [["Beige","747465.webp","747465"],["Dark Grey","747467.webp","747467"],["Graphite","747469.webp","747469"],["Light Grey","747466.webp","747466"],["White","747464.webp","747464"]],
      "florim-match-up-decoro-lock": [["Decor Lock","772840-120x120.webp","772840"]],
      "florim-match-up-decoro-shapes": [["Decor Shapes","772836-120x120.webp","772836"]],
      "florim-match-up-decoro-tropico-120x280": [["Decor Tropico","772834.webp","772834"]],
      "florim-match-up-decoro-tropico-60x120": [["Decor Tropico","772835.webp","772835"]],
      "florim-match-up-decoro-waves-120x280": [["Decor Waves","772823.webp","772823"]],
      "florim-match-up-decoro-waves-60x120": [["Decor Waves","772831.webp","772831"]],
      "florim-match-up-decoro-zig-zag": [["Decor Zig Zag","772838-120x120.webp","772838"]],
      "florim-match-up-mosaic-3x3": [["Blueberry","772270.webp","772270"],["Cinnamon","772269.webp","772269"],["Coffee","772266.webp","772266"],["Coffee Mix","772273.webp","772273"],["Cookie","772265.webp","772265"],["Cookie Mix","772272.webp","772272"],["Earl Grey","772267.webp","772267"],["Earl Grey Mix","772274.webp","772274"],["Liquorice","772268.webp","772268"],["Liquorice Mix","772275.webp","772275"],["Sugar","772264.webp","772264"],["Sugar Mix","772271.webp","772271"]],
      "florim-match-up-mosaico-magnum-7-5x7-5": [["Cookie","772548.webp","772548"],["Cookie Mix","772551.webp","772551"],["Earl Grey","772549.webp","772549"],["Earl Grey Mix","772552.webp","772552"],["Sugar","772547.webp","772547"],["Sugar Mix","772550.webp","772550"]],
      "florim-match-up-staggered-wall-module-magnum-7-5x15": [["Cookie","772557.webp","772557"],["Cookie Mix","772560.webp","772560"],["Earl Grey","772558.webp","772558"],["Earl Grey Mix","772561.webp","772561"],["Sugar","772556.webp","772556"],["Sugar Mix","772559.webp","772559"]],
      "florim-matieres-modulo-listello-sfalsato": [["Barrique","755941.webp","755941"],["Brun","755940.webp","755940"],["Gris","755938.webp","755938"],["Mou","755937.webp","755937"],["Nuage","755939.webp","755939"],["Sable","755936.webp","755936"]],
      "florim-matieres-mosaico-5x5": [["Barrique","755935.webp","755935"],["Brun","755934.webp","755934"],["Gris","755932.webp","755932"],["Mou","755931.webp","755931"],["Nuage","755933.webp","755933"],["Sable","755930.webp","755930"]],
      "florim-matieres-mosaico-magnum-1-5x3": [["Gris","755992.webp","755992"],["Mou","755991.webp","755991"],["Nuage","755993.webp","755993"],["Sable","755990.webp","755990"]],
      "florim-matieres-mosaico-magnum-7-5x7-5": [["Gris","755980.webp","755980"],["Mou","755979.webp","755979"],["Nuage","755981.webp","755981"],["Sable","755978.webp","755978"]],
      "florim-matieres-staggered-wall-module-magnum-7-5x15": [["Gris","755986.webp","755986"],["Mou","755985.webp","755985"],["Nuage","755987.webp","755987"],["Sable","755984.webp","755984"]],
      "florim-matrice-trama-1": [["A1","752728-a1-turchese.webp","752728","Matte","Ματ","120x240"],["A2","752729-a2-turchese.webp","752729","Matte","Ματ","120x240"],["A3","752730-a3-rosso.webp","752730","Matte","Ματ","120x240"],["B1","752731-b1-turchese.webp","752731","Matte - R9","Ματ - R9","120x120"],["B2","752732-b2-turchese.webp","752732","Matte","Ματ","120x120"],["B3","752733-b3-turchese.webp","752733","Matte","Ματ","120x120"],["C1","752734-c1-turchese.webp","752734","Matte","Ματ","60x120"],["C2","752735-c2-turchese.webp","752735","Matte","Ματ","60x120"],["C3","752736-c3-turchese.webp","752736","Matte","Ματ","60x120"]],
      "florim-matrice-trama-2": [["F1","752743-f1-giallo.webp","752743","","","80x80"],["F2","752744-f2-giallo.webp","752744","","","80x80"],["F3","752745-f3-giallo.webp","752745","","","80x80"],["G1","752746-g1-turchese.webp","752746","","","40x80"],["G2","752747-g2-turchese.webp","752747","","","40x80"],["G3","752748-g3-turchese.webp","752748","","","40x80"],["H1","752749-h1-turchese.webp","752749","","","20x80"],["H2","752750-h2-turchese.webp","752750","","","20x80"],["H3","752751-h3-turchese.webp","752751","","","20x80"]],
      "florim-matrice-trama-3": [["F4 Azzurro","752770-f4.webp","752770","","","80x80"],["F4 Sole","752771-f4.webp","752771","","","80x80"],["F4 Vermiglio","752772-f4.webp","752772","","","80x80"],["F5 Azzurro","752773-f5.webp","752773","","","80x80"],["F5 Sole","752774-f5.webp","752774","","","80x80"],["F5 Vermiglio","752775-f5.webp","752775","","","80x80"],["G4 Azzurro","752776-g4.webp","752776","","","40x80"],["G4 Sole","752777-g4.webp","752777","","","40x80"],["G4 Vermiglio","752778-g4.webp","752778","","","40x80"],["G5 Azzurro","752779-g5.webp","752779","","","40x80"],["G5 Sole","752780-g5.webp","752780","","","40x80"],["G5 Vermiglio","752781-g5.webp","752781","","","40x80"],["G6 Azzurro","752782-g6.webp","752782","","","40x80"],["G6 Sole","752783-g6.webp","752783","","","40x80"],["G6 Vermiglio","752784-g6.webp","752784","","","40x80"],["H4 Azzurro","752785-h4.webp","752785","","","20x80"],["H4 Sole","752786-h4.webp","752786","","","20x80"],["H4 Vermiglio","752787-h4.webp","752787","","","20x80"],["H5 Azzurro","752788-h5.webp","752788","","","20x80"],["H5 Sole","752789-h5.webp","752789","","","20x80"],["H5 Vermiglio","752790-h5.webp","752790","","","20x80"],["H6 Azzurro","752791-h6.webp","752791","","","20x80"],["H6 Sole","752792-h6.webp","752792","","","20x80"],["H6 Vermiglio","752793-h6.webp","752793","","","20x80"]],
      "florim-natural-stone-modulo-listello-sfalsato": [["Coal","753117.webp","753117"],["Cream","753114.webp","753114"],["Fossil","753115.webp","753115"],["Mineral","753116.webp","753116"],["White","753112.webp","753112"]],
      "florim-nature-mood-french-herringbone": [["1","775396.webp","775396"],["2","775397.webp","775397"]],
      "florim-nature-mood-hexagon": [["1","7775398.webp","775398"],["2","775399.webp","775399"]],
      "florim-nature-mood-strip": [["01","775387.webp","775387"],["02","775388.webp","775388"],["03","775389.webp","775389"],["04","775390.webp","775390"],["05","775391.webp","775391"],["06","775392.webp","775392"]],
      "florim-nature-mood-stripes": [["1","775394.webp","775394"],["2","775395.webp","775395"]],
      "florim-neutra-60-modulo-muretto-10x15": [["01 Bianco","749592.webp","749592"],["02 Polvere","749593.webp","749593"],["03 Perla","749594.webp","749594"],["04 Ferro","749595.webp","749595"]],
      "florim-neutra-60-modulo-muretto-sfalsato-10x15": [["01 Bianco","749598.webp","749598"],["02 Polvere","749599.webp","749599"],["03 Perla","749600.webp","749600"],["04 Ferro","749601.webp","749601"]],
      "florim-neutra-60-mosaic-3x3": [["01 Bianco","749574.webp","749574"],["02 Polvere","749575.webp","749575"],["03 Perla","749576.webp","749576"],["04 Ferro","749577.webp","749577"]],
      "florim-neutra-60-shades-decor": [["01 Shades Decor","752904.webp","752904"],["02 Shades Decor","752905.webp","752905"],["03 Shades Decor","752906.webp","752906"],["04 Shades Decor","752907.webp","752907"]],
      "florim-oaky-life-herringbone": [["Golden Oak",null,"781646"],["Natural Oak",null,"781645"],["Pure Oak","781644.webp","781644"],["Rustic Oak",null,"781643"]],
      "florim-oaky-life-reverse": [["Golden Oak","781650.webp","781650"],["Natural Oak","781649.webp","781649"],["Pure Oak","781648.webp","781648"],["Rustic Oak","781647.webp","781647"]],
      "florim-onyxmore-modulo-listello-sfalsato": [["Golden Blend","767771.webp","767771","Glossy","Γυαλιστερό"],["Golden Blend","767771.webp","767773","Satin","Σατινέ"],["Golden Onyx","767671.webp","767671","Glossy","Γυαλιστερό"],["Golden Onyx","767671.webp","767675","Satin","Σατινέ"],["Golden Porphyry","767679.webp","767679","Matte PTV - R10 + PTV","Ματ PTV - R10 + PTV"],["Silver Blend","767673.webp","767673","Glossy","Γυαλιστερό"],["Silver Blend","767673.webp","767677","Satin","Σατινέ"],["Silver Onyx","767672.webp","767672","Glossy","Γυαλιστερό"],["Silver Onyx","767672.webp","767676","Satin","Σατινέ"],["Silver Porphyry","767680.webp","767680","Matte PTV - R10 + PTV","Ματ PTV - R10 + PTV"],["White Blend","767772.webp","767772","Glossy","Γυαλιστερό"],["White Blend","767772.webp","767774","Satin","Σατινέ"],["White Onyx","767670.webp","767670","Glossy","Γυαλιστερό"],["White Onyx","767670.webp","767674","Satin","Σατινέ"],["White Porphyry","767678.webp","767678","Matte PTV - R10 + PTV","Ματ PTV - R10 + PTV"]],
      "florim-onyxmore-mosaic-3x3": [["Golden Blend","767758.webp","767758","Glossy","Γυαλιστερό"],["Golden Blend","767758.webp","767760","Satin","Σατινέ"],["Golden Onyx","767655.webp","767655","Glossy","Γυαλιστερό"],["Golden Onyx","767655.webp","767663","Satin","Σατινέ"],["Golden Porphyry","767668.webp","767668","Matte PTV","Ματ PTV"],["Silver Blend","767658.webp","767658","Glossy","Γυαλιστερό"],["Silver Blend","767658.webp","767666","Satin","Σατινέ"],["Silver Onyx","767657.webp","767657","Glossy","Γυαλιστερό"],["Silver Onyx","767657.webp","767665","Satin","Σατινέ"],["Silver Porphyry","767669.webp","767669","Matte PTV","Ματ PTV"],["White Blend","767759.webp","767759","Glossy","Γυαλιστερό"],["White Blend","767759.webp","767761","Satin","Σατινέ"],["White Onyx","767653.webp","767653","Glossy","Γυαλιστερό"],["White Onyx","767653.webp","767662","Satin","Σατινέ"],["White Porphyry","767667.webp","767667","Matte PTV","Ματ PTV"]],
      "florim-onyxmore-mosaico-5x5": [["Golden Blend","767751.webp","767751","Glossy","Γυαλιστερό"],["Golden Blend","767751.webp","767756","Satin","Σατινέ"],["Golden Onyx","767642.webp","767642","Glossy","Γυαλιστερό"],["Golden Onyx","767642.webp","767647","Satin","Σατινέ"],["Golden Porphyry","767651.webp","767651","Matte PTV","Ματ PTV"],["Silver Blend","767645.webp","767645","Glossy","Γυαλιστερό"],["Silver Blend","767645.webp","767649","Satin","Σατινέ"],["Silver Onyx","767644.webp","767644","Glossy","Γυαλιστερό"],["Silver Onyx","767644.webp","767648","Satin","Σατινέ"],["Silver Porphyry","767652.webp","767652","Matte PTV","Ματ PTV"],["White Blend","767752.webp","767752","Glossy","Γυαλιστερό"],["White Blend","767752.webp","767757","Satin","Σατινέ"],["White Onyx","767641.webp","767641","Glossy","Γυαλιστερό"],["White Onyx","767641.webp","767646","Satin","Σατινέ"],["White Porphyry","767650.webp","767650","Matte PTV","Ματ PTV"]],
      "florim-onyxmore-mosaico-magnum-7-5x7-5": [["Golden Blend","767782.webp","767782","Satin","Σατινέ"],["Golden Onyx","767693.webp","767693","Glossy","Γυαλιστερό"],["Golden Onyx","767693.webp","767697","Satin","Σατινέ"],["Golden Porphyry","767701.webp","767701","Matte PTV","Ματ PTV"],["Silver Blend","767699.webp","767699","Satin","Σατινέ"],["Silver Onyx","767694.webp","767694","Glossy","Γυαλιστερό"],["Silver Onyx","767694.webp","767698","Satin","Σατινέ"],["Silver Porphyry","767702.webp","767702","Matte PTV","Ματ PTV"],["White Blend","767783.webp","767783","Satin","Σατινέ"],["White Onyx","767692.webp","767692","Glossy","Γυαλιστερό"],["White Onyx","767692.webp","767696","Satin","Σατινέ"],["White Porphyry","767700.webp","767700","Matte PTV","Ματ PTV"]],
      "florim-onyxmore-staggered-wall-module-magnum-7-5x15": [["Golden Blend","767786.webp","767786","Satin","Σατινέ"],["Golden Onyx","767704.webp","767704","Glossy","Γυαλιστερό"],["Golden Onyx","767704.webp","767708","Satin","Σατινέ"],["Golden Porphyry","767712.webp","767712","Matte PTV","Ματ PTV"],["Silver Blend","767710.webp","767710","Satin","Σατινέ"],["Silver Onyx","767705.webp","767705","Glossy","Γυαλιστερό"],["Silver Onyx","767705.webp","767709","Satin","Σατινέ"],["Silver Porphyry","767713.webp","767713","Matte PTV","Ματ PTV"],["White Blend","767787.webp","767787","Satin","Σατινέ"],["White Onyx","767703.webp","767703","Glossy","Γυαλιστερό"],["White Onyx","767703.webp","767707","Satin","Σατινέ"],["White Porphyry","767711.webp","767711","Matte PTV","Ματ PTV"]],
      "florim-plimatech-muretto": [["Plimawhite/02","776704.webp","776704"]],
      "florim-plimatech-muretto-3d": [["Plimawhite/02","776729.webp","776729"]],
      "florim-policroma-arco-120x120": [["Breccia","764115-01.webp","764115","Matte","Ματ"],["Lichene","764118-01.webp","764118","Matte","Ματ"],["Breccia-Cipollino","764114-01.webp","764114","Matte","Ματ"],["Breccia","764119-01.webp","764119","Matte - R9","Ματ - R9"],["Cipollino","764117-01.webp","764117","Matte - R9","Ματ - R9"],["Lichene","764120-01.webp","764120","Matte - R9","Ματ - R9"],["Cipria","764121-01.webp","764121","Matte - R9","Ματ - R9"],["Valtoce-Cipria","764116-01.webp","764116","Matte","Ματ"]],
      "florim-policroma-arco-120x240": [["Breccia","764107-01.webp","764107","Matte","Ματ"],["Lichene","764110-01.webp","764110","Matte","Ματ"],["Breccia-Cipollino","764106-01.webp","764106","Matte","Ματ"],["Breccia","764111-01.webp","764111","Matte - R9","Ματ - R9"],["Cipollino","764109-01.webp","764109","Matte - R9","Ματ - R9"],["Lichene","764112-01.webp","764112","Matte - R9","Ματ - R9"],["Cipria","764113-01.webp","764113","Matte - R9","Ματ - R9"],["Valtoce-Cipria","764108-01.webp","764108","Matte","Ματ"]],
      "florim-policroma-cornice-120x120": [["Alpi","764099-01.webp","764099","Matte - R9","Ματ - R9"],["Breccia","764098-01.webp","764098","Matte - R9","Ματ - R9"],["Cipollino","764100-01.webp","764100","Matte - R9","Ματ - R9"],["Cipria","764102-01.webp","764102","Matte - R9","Ματ - R9"],["Conifera","764105-01.webp","764105","Matte","Ματ"],["Lichene","764103-01.webp","764103","Matte - R9","Ματ - R9"],["Mattone","764104-01.webp","764104","Matte","Ματ"],["Valtoce","764101-01.webp","764101","Matte - R9","Ματ - R9"]],
      "florim-policroma-cornice-120x240": [["Alpi","764091-01.webp","764091","Matte - R9","Ματ - R9"],["Breccia","764090-01.webp","764090","Matte - R9","Ματ - R9"],["Cipollino","764092-01.webp","764092","Matte - R9","Ματ - R9"],["Cipria","764094.webp","764094","Matte - R9","Ματ - R9"],["Conifera","764097.webp","764097","Matte","Ματ"],["Lichene","764095.webp","764095","Matte - R9","Ματ - R9"],["Valtoce","764093-01.webp","764093","Matte - R9","Ματ - R9"]],
      "florim-policroma-strip-tile": [["Cipria","764147-01.webp","764147"],["Lichene","764146-01.webp","764146"]],
      "florim-policroma-volta-120x120": [["Breccia","764131-07.webp","764131","Matte","Ματ"],["Lichene","764134-01.webp","764134","Matte","Ματ"],["Breccia-Cipollino","764130-01.webp","764130","Matte","Ματ"],["Breccia","764135-01.webp","764135","Matte - R9","Ματ - R9"],["Cipollino","764133-01.webp","764133","Matte - R9","Ματ - R9"],["Lichene","764136-01.webp","764136","Matte - R9","Ματ - R9"],["Cipria","764137-01.webp","764137","Matte - R9","Ματ - R9"],["Valtoce-Cipria","764132-01.webp","764132","Matte","Ματ"]],
      "florim-policroma-volta-120x240": [["Breccia","764123-01.webp","764123","Matte","Ματ"],["Lichene","764126-01.webp","764126","Matte","Ματ"],["Breccia-Cipollino","764122-01.webp","764122","Matte","Ματ"],["Breccia","764127-01.webp","764127","Matte - R9","Ματ - R9"],["Cipollino","764125-01.webp","764125","Matte - R9","Ματ - R9"],["Lichene","764128-01.webp","764128","Matte - R9","Ματ - R9"],["Cipria","764129-01.webp","764129","Matte - R9","Ματ - R9"],["Valtoce-Cipria","764124-01.webp","764124","Matte","Ματ"]],
      "florim-rawtech-modulo-listello-sfalsato": [["Raw-Coal","752213.webp","752213"],["Raw-Dust","752215.webp","752215"],["Raw-Mud","752214.webp","752214"],["Raw-White","752212.webp","752212"]],
      "florim-rawtech-mosaic-3x3": [["Raw-Coal","753907.webp","753907"],["Raw-Dust","753906.webp","753906"],["Raw-Mud","753905.webp","753905"],["Raw-White","753904.webp","753904"]],
      "florim-reves-mosaic-3x15": [["Rêve Bleu","770250.webp","770254","Glossy","Γυαλιστερό"],["Rêve Bleu","770250.webp","770250","Matte","Ματ"],["Rêve Choco","770251.webp","770255","Glossy","Γυαλιστερό"],["Rêve Choco","770251.webp","770251","Matte","Ματ"],["Rêve Noisette","770252.webp","770256","Glossy","Γυαλιστερό"],["Rêve Noisette","770252.webp","770252","Matte","Ματ"],["Rêve Perle","770253.webp","770257","Glossy","Γυαλιστερό"],["Rêve Perle","770253.webp","770253","Matte","Ματ"]],
      "florim-reves-mosaico-magnum-7-5x7-5": [["Rêve Bleu","770282.webp","770286","Glossy","Γυαλιστερό"],["Rêve Bleu","770282.webp","770282","Matte","Ματ"],["Rêve Choco","770283.webp","770287","Glossy","Γυαλιστερό"],["Rêve Choco","770283.webp","770283","Matte","Ματ"],["Rêve Noisette","770284.webp","770288","Glossy","Γυαλιστερό"],["Rêve Noisette","770284.webp","770284","Matte","Ματ"],["Rêve Perle","770285.webp","770289","Glossy","Γυαλιστερό"],["Rêve Perle","770285.webp","770285","Matte","Ματ"]],
      "florim-reves-mosaico-mix-3d-3x3": [["Rêve Bleu","770246.webp","770246"],["Rêve Choco","770247.webp","770247"],["Rêve Noisette","770248.webp","770248"],["Rêve Perle","770249.webp","770249"]],
      "florim-reves-staggered-wall-module-magnum-7-5x15": [["Rêve Bleu","770274.webp","770278","Glossy","Γυαλιστερό"],["Rêve Bleu","770274.webp","770274","Matte","Ματ"],["Rêve Choco","770275.webp","770279","Glossy","Γυαλιστερό"],["Rêve Choco","770275.webp","770275","Matte","Ματ"],["Rêve Noisette","770276.webp","770280","Glossy","Γυαλιστερό"],["Rêve Noisette","770276.webp","770276","Matte","Ματ"],["Rêve Perle","770277.webp","770281","Glossy","Γυαλιστερό"],["Rêve Perle","770277.webp","770277","Matte","Ματ"]],
      "florim-rilievi-rilievo-1": [["Ardesia","760358.webp","760358"],["Bosco","760357.webp","760357"],["Cadmio","760361.webp","760361"],["Ciliegia","760360.webp","760360"],["Oltremare","760359.webp","760359"],["Ombra","760355.webp","760355"],["Tortora","760356.webp","760356"]],
      "florim-rilievi-rilievo-3": [["Ardesia","760372.webp","760372"],["Bosco","760371.webp","760371"],["Cadmio","760375.webp","760375"],["Ciliegia","760374.webp","760374"],["Oltremare","760373.webp","760373"],["Ombra","760369.webp","760369"],["Tortora","760370.webp","760370"]],
      "florim-rinascenza-decoro": [["Arena Bianco Antico","785791.webp","785791"],["Arena Conchiglia","785792.webp","785792"],["Arena Pietra","785793.webp","785793"],["Arena Platino","785794.webp","785794"]],
      "florim-rinascenza-slats": [["Modulo Conchiglia","785675-conchighia.webp","785675"],["Modulo Lichene","785676-lichene.webp","785676"],["Modulo Pietra","785677-pietra.webp","785677"],["Modulo Platino","785678-platino.webp","785678"]],
      "florim-rock-salt-3d-mosaic-5x30": [["Celtic Grey","766728.webp","766728","Glossy","Γυαλιστερό"],["Celtic Grey","766727.webp","766727","Matte","Ματ"],["Danish Smoke","766732.webp","766732","Glossy","Γυαλιστερό"],["Danish Smoke","766731.webp","766731","Matte","Ματ"],["Hawaiian Red","766741.webp","766741","Glossy","Γυαλιστερό"],["Hawaiian Red","766740.webp","766740","Matte","Ματ"],["Maui Green","766736.webp","766736","Glossy","Γυαλιστερό"],["Maui Green","766735.webp","766735","Matte","Ματ"],["White Gold","766713.webp","766713","Glossy","Γυαλιστερό"],["White Gold","766716.webp","766716","Matte","Ματ"]],
      "florim-rock-salt-modulo-listello-sfalsato-mix": [["Celtic Grey","766752.webp","766752"],["Danish Smoke","766753.webp","766753"],["Hawaiian Red","766755.webp","766755"],["Maui Green","766754.webp","766754"],["White Gold","766710.webp","766710"]],
      "florim-rock-salt-mosaic-3x3": [["Celtic Grey","766715.webp","766715","Glossy","Γυαλιστερό"],["Celtic Grey","766717.webp","766717","Matte","Ματ"],["Danish Smoke","766730.webp","766730","Glossy","Γυαλιστερό"],["Danish Smoke","766729.webp","766729","Matte","Ματ"],["Hawaiian Red","766738.webp","766738","Glossy","Γυαλιστερό"],["Hawaiian Red","766737.webp","766737","Matte","Ματ"],["Maui Green","766734.webp","766734","Glossy","Γυαλιστερό"],["Maui Green","766733.webp","766733","Matte","Ματ"],["White Gold","766711.webp","766711","Glossy","Γυαλιστερό"],["White Gold","766714.webp","766714","Matte","Ματ"]],
      "florim-rock-salt-mosaico-magnum-7-5x7-5": [["Celtic Grey","766774.webp","766774","Glossy","Γυαλιστερό"],["Celtic Grey","766773.webp","766773","Matte","Ματ"],["Danish Smoke","766776.webp","766776","Glossy","Γυαλιστερό"],["Danish Smoke","766775.webp","766775","Matte","Ματ"],["Maui Green","766779.webp","766779","Glossy","Γυαλιστερό"],["Maui Green","766778.webp","766778","Matte","Ματ"],["White Gold","766771.webp","766771","Glossy","Γυαλιστερό"],["White Gold","766768.webp","766768","Matte","Ματ"]],
      "florim-rock-salt-staggered-wall-module-magnum-7-5x15": [["Celtic Grey","766761.webp","766761","Glossy","Γυαλιστερό"],["Celtic Grey","766758.webp","766758","Matte","Ματ"],["Danish Smoke","766765.webp","766765","Glossy","Γυαλιστερό"],["Danish Smoke","766764.webp","766764","Matte","Ματ"],["Maui Green","766769.webp","766769","Glossy","Γυαλιστερό"],["Maui Green","766767.webp","766767","Matte","Ματ"],["White Gold","766760.webp","766760","Glossy","Γυαλιστερό"],["White Gold","766757.webp","766757","Matte","Ματ"]],
      "florim-segnature-decoro-5x10": [["Fibra Cardo","786043-07.webp","786043"],["Fibra Cedro Rosa",null,"786042"],["Fibra Corteccia",null,"786044"],["Fibra Lago",null,"786041"],["Fibra Pergamena","786039-06.webp","786039"],["Fibra Sesamo",null,"786040"]],
      "florim-segnature-decoro-5x20": [["Fibra Cardo",null,"786049"],["Fibra Cedro Rosa",null,"786048"],["Fibra Corteccia","786050-07.webp","786050"],["Fibra Lago",null,"786047"],["Fibra Pergamena",null,"786045"],["Fibra Sesamo",null,"786046"]],
      "florim-sensi-decoro": [["6mm","771227-sand-lithos-taupe.webp","771227","","","69,8x44,9"],["9mm","771231-sand-lithos-grey-2d49c74c.webp","771231","","","69,8x44,9"]],
      "florim-sensi-mosaico": [["Brown","777894.webp","777894"],["Grey","777892.webp","777892"],["Ivory","777891.webp","777891"],["Taupe","777893.webp","777893"],["White","777890.webp","777890"]],
      "florim-sensicolore-onda-2": [["Avorio","787137-avorio-glossy.webp","787137"],["Bianco","787136-bianco-glossy.webp","787136"],["Blunotte","787148-blunotte-glossy.webp","787148"],["Bosco","787145-bosco-glossy.webp","787145"],["Cammello","787141-cammello-glossy.webp","787141"],["Ceruleo","787147-ceruleo-glossy.webp","787147"],["Grigio","787135-grigio-glossy.webp","787135"],["Laguna","787146-laguna-glossy.webp","787146"],["Marrone","787140-marrone-glossy.webp","787140"],["Miele","787142-miele-glossy.webp","787142"],["Muschio","787144-muschio-glossy.webp","787144"],["Rosa","787138-rosa-glossy.webp","787138"],["Salvia","787143-salvia-glossy.webp","787143"],["Tortora","787134-tortora-glossy.webp","787134"],["Vino","787139.webp","787139"]],
      "florim-sensicolore-onda-5": [["Avorio","787161.webp","787161"],["Bianco","787160-bianco-glossy.webp","787160"],["Blunotte","787172-blunotte-glossy.webp","787172"],["Bosco","787169.webp","787169"],["Cammello","787165-cammello-glossy.webp","787165"],["Ceruleo","787171.webp","787171"],["Grigio","787159-grigio-glossy.webp","787159"],["Laguna","787170.webp","787170"],["Marrone","787164-marrone-glossy.webp","787164"],["Miele","787166-miele-glossy.webp","787166"],["Muschio","787168-muschio-glossy.webp","787168"],["Rosa","787162.webp","787162"],["Salvia","787167.webp","787167"],["Tortora","787158-tortora-glossy.webp","787158"],["Vino","787163.webp","787163"]],
      "florim-sensicolore-onda-7": [["Avorio","787122.webp","787122"],["Bianco","787121.webp","787121"],["Blunotte","787133-blunotte-glossy.webp","787133"],["Bosco","787130.webp","787130"],["Cammello","787126-cammello-glossy.webp","787126"],["Ceruleo","787132.webp","787132"],["Grigio","787120.webp","787120"],["Laguna","787131.webp","787131"],["Marrone","787125-marrone-glossy.webp","787125"],["Miele","787127-miele-glossy.webp","787127"],["Muschio","787129-muschio-glossy.webp","787129"],["Rosa","787123.webp","787123"],["Salvia","787128.webp","787128"],["Tortora","787119-tortora-glossy-2099.webp","787119"],["Vino","787124.webp","787124"]],
      "florim-sensiterre-cubo": [["Cotone-Rosato-Mattone","781840.webp","781840"],["Rosato-Amaranto-Carbone","781841.webp","781841"]],
      "florim-sensiterre-intreccio": [["Amaranto-Rosato","781839.webp","781839"],["Cotone-Mattone","781836.webp","781836"],["Mattone-Cotone","781837.webp","781837"],["Rosato-Amaranto","781838.webp","781838"]],
      "florim-sensiterre-modulo-listello": [["Amaranto","781830.webp","781830"],["Carbone","781831.webp","781831"],["Mattone","781829.webp","781829"],["Rosato","781828.webp","781828"]],
      "florim-sensiterre-onda-5": [["Amaranto","787178-02-carbone.webp","787178"],["Carbone","787179-carbone-brick-onda5.webp","787179"],["Cotone","787174-02-onda-5-cotone.webp","787174"],["Mattone","787177-02-onda-5-mattone.webp","787177"],["Rosato","787176-rosato-brick-onda5.webp","787176"],["Sabbia","787175-sabbia-brick-onda5.webp","787175"]],
      "florim-sensiterre-onda-7": [["Amaranto","787184-02-onda-7-amaranto.webp","787184"],["Carbone","787185-02-onda-7-carbone.webp","787185"],["Cotone","787180-02-onda-7-cotone.webp","787180"],["Mattone","787183-mattone-brick-onda7.webp","787183"],["Rosato","787182-rosato-brick-onda7.webp","787182"],["Sabbia","787181-sabbia-brick-onda7.webp","787181"]],
      "florim-sensiterre-spina": [["Amaranto","781826.webp","781826"],["Carbone","781827.webp","781827"],["Mattone","781825.webp","781825"],["Rosato","781824.webp","781824"]],
      "florim-sensiterre-tappeto": [["Amaranto-Rosato","781835.webp","781835"],["Cotone-Mattone","781832.webp","781832"],["Mattone-Cotone","781833.webp","781833"],["Rosato-Amaranto","781834.webp","781834"]],
      "florim-sensiterre-tavella-e-listello": [["Amaranto","781818.webp","781818","Matte","Ματ"],["Amaranto","781822.webp","781822","Mix"],["Carbone","781819.webp","781819","Matte","Ματ"],["Carbone","781823.webp","781823","Mix"],["Cotone","781816.webp","781816","Matte","Ματ"],["Cotone","781820.webp","781820","Mix"],["Mattone","781817.webp","781817","Matte","Ματ"],["Mattone",null,"781821","Mix"]],
      "florim-sensivenezia-checkerboard-module": [["Checkerboard Module","sensivenezia-composizione-modulo-venezia.webp","793607"]],
      "florim-stone-life-blocks": [["Cotton","779344.webp","779344"],["Graphit","779347.webp","779347"],["Haze","779346.webp","779346"],["Shell","779345.webp","779345"]],
      "florim-stone-life-cubes": [["Cotton","779339.webp","779339"],["Graphit","779342.webp","779342"],["Haze","779341.webp","779341"],["Shell","779340.webp","779340"]],
      "florim-stone-life-sketch": [["Cotton","779348.webp","779348"],["Graphit","779351.webp","779351"],["Haze","779350.webp","779350"],["Shell","779349.webp","779349"]],
      "florim-stones-more-20-modulo-listello-sfalsato": [["Amani Bronze","756694.webp","756694","Matte - R9","Ματ - R9"],["Stone Calacatta Black","756692.webp","756692","Matte Soft - R9"],["Stone Calacatta","742278.webp","742278","Matte Soft - R9"],["Stone Marfil","742279.webp","742279","Matte Soft - R9"],["Stone Sahara Noir","756697.webp","756697","Matte - R9","Ματ - R9"]],
      "florim-stones-more-20-modulo-listello-sfalsato-3d": [["Amani Bronze",null,"756705","Matte","Ματ"],["Stone Calacatta Black",null,"756704","Matte Soft"],["Stone Calacatta","742291-dec-2x.webp","742291","Matte Soft"],["Stone Marfil",null,"742292","Matte Soft"],["Stone Sahara Noir",null,"756707","Matte","Ματ"]],
      "florim-stones-more-20-mosaico-5x5": [["Amani Bronze","756683.webp","756683","Matte","Ματ"],["Stone Calacatta","756682.webp","756682","Matte Soft"],["Stone Calacatta Black","756680.webp","756680","Matte Soft"],["Stone Marfil","756681.webp","756681","Matte Soft"],["Stone Sahara Noir","756685.webp","756685","Matte","Ματ"]],
      "florim-stones-more-20-mosaico-magnum-7-5x7-5": [["Stone Calacatta","747828.webp","747828","Matte Soft"],["Stone Calacatta","747828.webp","752811","Glossy","Γυαλιστερό"],["Stone Marfil","756814.webp","756814","Glossy","Γυαλιστερό"],["Stone Marfil","747827.webp","747827","Matte Soft"],["Stone Sahara Noir","752808.webp","752808","Glossy","Γυαλιστερό"]],
      "florim-stones-more-20-staggered-wall-module-magnum-7-5x15": [["Amani Bronze","756818.webp","756818","Matte","Ματ"],["Stone Calacatta","747843.webp","752812","Glossy","Γυαλιστερό"],["Stone Calacatta","747843.webp","747843","Matte Soft"],["Stone Marfil","756822.webp","756822","Glossy","Γυαλιστερό"],["Stone Marfil","747842.webp","747842","Matte Soft"],["Stone Sahara Noir","752809.webp","752809","Glossy","Γυαλιστερό"]],
      "florim-stontech40-modulo-listello-sfalsato": [["Stone_01","761475.webp","761475","Glossy","Γυαλιστερό"],["Stone_01","761477.webp","761477","Matte","Ματ"],["Stone_02","761478.webp","761478","Matte","Ματ"],["Stone_03","761480.webp","761480","Matte","Ματ"],["Stone_04","761481.webp","761481","Matte","Ματ"]],
      "florim-stontech40-mosaic-3x3": [["Stone_01","761484.webp","761484","Glossy","Γυαλιστερό"],["Stone_01","761487.webp","761487","Matte","Ματ"],["Stone_02","761488.webp","761488","Matte","Ματ"],["Stone_03","761489.webp","761489","Matte","Ματ"],["Stone_04","761491.webp","761491","Matte","Ματ"]],
      "florim-stontech40-mosaico-magnum-1-5x3": [["Stone_01","761431.webp","761431","Glossy","Γυαλιστερό"],["Stone_01","761433.webp","761433","Matte","Ματ"],["Stone_02","761434.webp","761434","Matte","Ματ"]],
      "florim-stontech40-mosaico-magnum-7-5x7-5": [["Stone_01","761437.webp","761437","Glossy","Γυαλιστερό"],["Stone_01","761439.webp","761439","Matte","Ματ"],["Stone_02","761440.webp","761440","Matte","Ματ"]],
      "florim-stontech40-staggered-wall-module-magnum-7-5x15": [["Stone_01","761443.webp","761443","Glossy","Γυαλιστερό"],["Stone_01","761445.webp","761445","Matte","Ματ"],["Stone_02","761446.webp","761446","Matte","Ματ"]],
      "florim-tesori-decoro-anelli-bianco": [["Argento","752602.webp","752602"],["Bronzo","752603.webp","752603"],["Oro","752601.webp","752601"],["Semplice","752600.webp","752600"]],
      "florim-tesori-decoro-anelli-grigio": [["Argento","752606.webp","752606"],["Bronzo","752607.webp","752607"],["Oro","752605.webp","752605"],["Semplice","752604.webp","752604"]],
      "florim-tesori-decoro-broccato-bianco": [["Argento","752618.webp","752618"],["Bronzo","752619.webp","752619"],["Oro","752617.webp","752617"],["Semplice","752616.webp","752616"]],
      "florim-tesori-decoro-broccato-grigio": [["Argento","752622.webp","752622"],["Bronzo","752623.webp","752623"],["Oro","752621.webp","752621"],["Semplice","752620.webp","752620"]],
      "florim-tesori-decoro-monile-bianco": [["Argento","752610.webp","752610"],["Bronzo","752611.webp","752611"],["Oro","752609.webp","752609"],["Semplice","752608.webp","752608"]],
      "florim-tesori-decoro-monile-grigio": [["Argento","752614.webp","752614"],["Bronzo","752615.webp","752615"],["Oro","752613.webp","752613"],["Semplice","752612.webp","752612"]],
      "florim-timeless-3d-mosaic-5x30": [["Amani Grey","747373.webp","747373","Glossy","Γυαλιστερό"],["Amani Grey","747381.webp","747381","Matte","Ματ"],["Black Deep","747375.webp","747375","Glossy","Γυαλιστερό"],["Black Deep","747383.webp","747383","Matte","Ματ"],["Calacatta","747371.webp","747371","Glossy","Γυαλιστερό"],["Calacatta","747379.webp","747379","Matte","Ματ"],["Ceppo Di Grè","747374.webp","747374","Glossy","Γυαλιστερό"],["Ceppo Di Grè","747382.webp","747382","Matte","Ματ"],["Marfil","747377.webp","747377","Glossy","Γυαλιστερό"],["Marfil","747385.webp","747385","Matte","Ματ"],["Travertino","747376.webp","747376","Glossy","Γυαλιστερό"],["Travertino","747384.webp","747384","Matte","Ματ"]],
      "florim-timeless-modulo-listello-sfalsato": [["Amani Grey","747415.webp","747415","Glossy","Γυαλιστερό"],["Amani Grey","747399.webp","747399","Matte","Ματ"],["Black Deep","747417.webp","747417","Glossy","Γυαλιστερό"],["Black Deep","747401.webp","747401","Matte","Ματ"],["Calacatta","747413.webp","747413","Glossy","Γυαλιστερό"],["Calacatta","747390.webp","747390","Matte","Ματ"],["Ceppo Di Grè","747416.webp","747416","Glossy","Γυαλιστερό"],["Ceppo Di Grè","747400.webp","747400","Matte","Ματ"],["Marfil","747419.webp","747419","Glossy","Γυαλιστερό"],["Marfil","747403.webp","747403","Matte","Ματ"],["Travertino","747418.webp","747418","Glossy","Γυαλιστερό"],["Travertino","747402.webp","747402","Matte","Ματ"]],
      "florim-timeless-mosaic-3x3": [["Amani Grey","747407.webp","747407","Glossy","Γυαλιστερό"],["Amani Grey","747392.webp","747392","Matte","Ματ"],["Black Deep","747409.webp","747409","Glossy","Γυαλιστερό"],["Black Deep","747394.webp","747394","Matte","Ματ"],["Calacatta","747405.webp","747405","Glossy","Γυαλιστερό"],["Calacatta","747389.webp","747389","Matte","Ματ"],["Ceppo Di Grè","747408.webp","747408","Glossy","Γυαλιστερό"],["Ceppo Di Grè","747393.webp","747393","Matte","Ματ"],["Marfil","747411.webp","747411","Glossy","Γυαλιστερό"],["Marfil","747396.webp","747396","Matte","Ματ"],["Travertino","747410.webp","747410","Glossy","Γυαλιστερό"],["Travertino","747395.webp","747395","Matte","Ματ"]],
      "florim-tonalia-lineare": [["Bronzo","794269-01.webp","794269"],["Cacao","794268-01.webp","794268"],["Eucalipto","794270-01.webp","794270"],["Lino","794265-01.webp","794265"],["Ottanio","794272-01.webp","794272"],["Senape","794267-01.webp","794267"],["Terracotta","794271-01.webp","794271"],["Tufo","794266-01.webp","794266"]],
      "florim-tonalia-morbida": [["Bronzo","794277-01.webp","794277"],["Cacao","794276-01.webp","794276"],["Eucalipto","794278-01.webp","794278"],["Lino","794273-01.webp","794273"],["Ottanio","794280-01.webp","794280"],["Senape","794275-01.webp","794275"],["Terracotta","794279-01.webp","794279"],["Tufo","794274-01.webp","794274"]],
      "florim-trav3rse-life-wavy": [["Bark Wavy","792616-bark-wavy-1.webp","792616"],["Bone Wavy","792614-bone-wavy-1.webp","792614"],["Flint Wavy","792617-flint-wavy-2.webp","792617"],["Hay Wavy","792615-hay-2.webp","792615"]],
      "florim-walks10-modulo-listello-sfalsato": [["Beige","728781.webp","728781","Grip"],["Beige","729496.webp","729496","Matte Soft"],["Black","728783.webp","728783","Grip"],["Black","729500.webp","729500","Matte Soft"],["Gray","728782.webp","728782","Grip"],["Gray","729498.webp","729498","Matte Soft"],["White","728780.webp","728780","Grip"],["White","729495.webp","729495","Matte Soft"]],
      "florim-walks10-mosaic-3x3": [["Beige","728798.webp","728798"],["Black","728800.webp","728800"],["Gray","728799.webp","728799"],["White","728797.webp","728797"]],
      "florim-wooden-tile-decoro-decor": [["Wooden Almond","741895.webp","741895","Matte - R10","Ματ - R10"],["Wooden Brown","741897.webp","741897","Matte - R10","Ματ - R10"],["Wooden Gray","741894.webp","741894","Matte - R10","Ματ - R10"],["Wooden Walnut","741896.webp","741896","Matte - R9","Ματ - R9"],["Wooden White","741893.webp","741893","Matte - R10","Ματ - R10"]],
      "florim-wooden-tile-modulo-listello-sfalsato": [["Wooden Almond","742062.webp","742062"],["Wooden Brown","742064.webp","742064"],["Wooden Gray","742061.webp","742061"],["Wooden Walnut","742063.webp","742063"],["Wooden White","742060.webp","742060"]],
      "florim-wooden-tile-mosaico-3d-inclinato-6x6": [["Wooden Almond","742057.webp","742057"],["Wooden Brown","742059.webp","742059"],["Wooden Gray","742056.webp","742056"],["Wooden Walnut","742058.webp","742058"],["Wooden White","742055.webp","742055"]],
      "florim-wooden-tile-mosaico-5x5": [["Wooden Almond","741930.webp","741930"],["Wooden Brown","741932.webp","741932"],["Wooden Gray","741929.webp","741929"],["Wooden Walnut","741931.webp","741931"],["Wooden White","741928.webp","741928"]],
      "florim-woodslate-life-arrow": [["Dx Champagne","776734.webp","776734"],["Dx Dune","776732.webp","776732"],["Dx Nutmeg","776736.webp","776736"],["Dx Woodchunk","776738.webp","776738"],["Sx Champagne","776735.webp","776735"],["Sx Dune","776733.webp","776733"],["Sx Nutmeg","776737.webp","776737"],["Sx Woodchunk","776739.webp","776739"]],
      "florim-woodslate-life-arrow-mix": [["Cotton / Dove","776740.webp","776740"],["Storm / Bark","776741.webp","776741"]],
      "florim-woodslate-life-muretto-sfalsato-3d": [["Bark","776750.webp","776750"],["Cotton","776746.webp","776746"],["Dove","776747.webp","776747"],["Storm","776749.webp","776749"]],
      "florim-woodslate-life-slats-3d": [["Champagne","776743.webp","776743"],["Dune","776742.webp","776742"],["Nutmeg","776744.webp","776744"],["Woodchunk","776745.webp","776745"]],
      "kronos-carriere-du-kronos-exa": [["Namur","8518-1.webp","8518"],["Gent","8519-1.webp","8519"],["Bruges","8521-1.webp","8521"]],
      "kronos-carriere-du-kronos-lignes": [["Namur","8470-1.webp","8470"],["Gent","8496-1.webp","8496"],["Bruges","8501-1.webp","8501"]],
      "kronos-carriere-du-kronos-mariniere": [["Namur","8469-1.webp","8469"],["Gent","8495-1.webp","8495"],["Bruges","8499-1.webp","8499"]],
      "kronos-carriere-du-kronos-murotto": [["Namur","8490-1.webp","8490"],["Gent","8491-1.webp","8491"],["Bruges","8492-1.webp","8492"]],
      "kronos-carriere-du-kronos-pois": [["Namur","8468-1.webp","8468"],["Gent","8494-1.webp","8494"],["Bruges","8498-1.webp","8498"]],
      "kronos-carriere-du-kronos-texture-mix": [["Namur","8531-1.webp","8531"],["Gent","8532-1.webp","8532"],["Bruges","8533-1.webp","8533"]],
      "kronos-carriere-du-kronos-trama": [["Namur","8487-1.webp","8487"],["Gent","8488-1.webp","8488"],["Bruges","8489-1.webp","8489"]],
      "kronos-carriere-du-kronos-twill": [["Namur","8466-1.webp","8466"],["Gent","8493-1.webp","8493"],["Bruges","8497-1.webp","8497"]],
      "kronos-essence-listellato": [["Pure","es115-1.webp","ES115"],["Ambre","es116-1.webp","ES116"],["Musk","es117-1.webp","ES117"]],
      "kronos-le-reverse-broke": [["Opal","rs161-1.webp","RS161"],["Dune","rs162-1.webp","RS162"],["Taupe","rs163-1.webp","RS163"],["Nuit","rs164-1.webp","RS164"]],
      "kronos-le-reverse-mosaico": [["Opal","rs156-1.webp","RS156"],["Dune","rs157-1.webp","RS157"],["Taupe","rs158-1.webp","RS158"],["Nuit","rs159-1.webp","RS159"]],
      "kronos-le-reverse-muro-3d": [["Opal","rs166-1.webp","RS166"],["Dune","rs167-1.webp","RS167"],["Taupe","rs168-1.webp","RS168"],["Nuit","rs169-1.webp","RS169"]],
      "kronos-les-bois-baguette-3d": [["Slavonia","lb046-1.webp","LB046"],["Bocote","lb048-1.webp","LB048"],["Mo-Cobolo","lb049-1.webp","LB049"]],
      "kronos-les-bois-batonnet-dark-3d": [["Dark","lb051-1.webp","LB051"]],
      "kronos-les-bois-chevry": [["Slavonia","lb096-1.webp","LB096"],["Bocote","lb098-1.webp","LB098"],["Mogano","lb099-1.webp","LB099"],["Cobolo","lb100-1.webp","LB100"]],
      "kronos-les-bois-chevry-mix-dark": [["Dark","lb101-1.webp","LB101"]],
      "kronos-les-bois-listellato": [["Slavonia","lb091-1.webp","LB091"],["Bocote","lb093-1.webp","LB093"],["Mogano","lb094-1.webp","LB094"],["Cobolo","lb095-1.webp","LB095"]],
      "kronos-les-bois-versailles": [["Slavonia","lb036-1.webp","LB036"],["Mogano","lb039-1.webp","LB039"]],
      "kronos-materia-ecomateria-1x1": [["Gesso","ma121.webp","MA121"],["Cemento","ma123.webp","MA123"],["Sandalo","ma125.webp","MA125"],["Seta","ma122.webp","MA122"],["Cenere","ma124.webp","MA124"],["Tortora","ma126.webp","MA126"],["Incenso","ma127.webp","MA127"],["Pesca","ma128.webp","MA128"],["Oliva","ma129.webp","MA129"]],
      "kronos-materia-edelis-120x280": [["Gesso","ma130-1.webp","MA130"],["Cemento","ma132-1.webp","MA132"],["Sandalo","ma134-1.webp","MA134"],["Seta","ma131-1.webp","MA131"],["Cenere","ma133-1.webp","MA133"],["Tortora","ma135-1.webp","MA135"],["Incenso","ma136-1.webp","MA136"],["Pesca","ma137-1.webp","MA137"],["Oliva","ma138-1.webp","MA138"]],
      "kronos-materia-edelis-60x120": [["Gesso","ma139-1.webp","MA139"],["Cemento","ma141-1.webp","MA141"],["Sandalo","ma143-1.webp","MA143"],["Seta","ma140-1.webp","MA140"],["Cenere","ma142-1.webp","MA142"],["Tortora","ma144-1.webp","MA144"],["Incenso","ma145-1.webp","MA145"],["Pesca","ma146-1.webp","MA146"],["Oliva","ma147-1.webp","MA147"]],
      "kronos-materia-hari-120x280": [["Gesso","ma148-1.webp","MA148"],["Cemento","ma150-1.webp","MA150"],["Sandalo","ma152-1.webp","MA152"],["Seta","ma149-1.webp","MA149"],["Cenere","ma151-1.webp","MA151"],["Tortora","ma153-1.webp","MA153"],["Incenso","ma154-1.webp","MA154"],["Pesca","ma155-1.webp","MA155"],["Oliva","ma156-1.webp","MA156"]],
      "kronos-materia-hari-60x120": [["Gesso","ma157-1.webp","MA157"],["Cemento","ma159-1.webp","MA159"],["Sandalo","ma161-1.webp","MA161"],["Seta","ma158-1.webp","MA158"],["Cenere","ma160-1.webp","MA160"],["Tortora","ma162-1.webp","MA162"],["Incenso","ma163-1.webp","MA163"],["Pesca","ma164-1.webp","MA164"],["Oliva","ma165-1.webp","MA165"]],
      "kronos-materia-linova-120x280": [["Gesso","ma166-1.webp","MA166"],["Cemento","ma168-1.webp","MA168"],["Sandalo","ma170-1.webp","MA170"],["Seta","ma167-1.webp","MA167"],["Cenere","ma169-1.webp","MA169"],["Tortora","ma171-1.webp","MA171"],["Incenso","ma172-1.webp","MA172"],["Pesca","ma173-1.webp","MA173"],["Oliva","ma174-1.webp","MA174"]],
      "kronos-materia-linova-60x120": [["Gesso","ma094-1.webp","MA094"],["Cemento","ma096-1.webp","MA096"],["Sandalo","ma098-1.webp","MA098"],["Seta","ma095-1.webp","MA095"],["Cenere","ma097-1.webp","MA097"],["Tortora","ma099-1.webp","MA099"],["Incenso","ma100-1.webp","MA100"],["Pesca","ma101-1.webp","MA101"],["Oliva","ma102-1.webp","MA102"]],
      "kronos-materia-listellato": [["Gesso","ma112-1.webp","MA112"],["Cemento","ma114-1.webp","MA114"],["Sandalo","ma116-1.webp","MA116"],["Seta","ma113-1.webp","MA113"],["Cenere","ma115-1.webp","MA115"],["Tortora","ma117-1.webp","MA117"],["Incenso","ma118-1.webp","MA118"],["Pesca","ma119-1.webp","MA119"],["Oliva","ma120-1.webp","MA120"]],
      "kronos-materia-minibaguette-3d": [["Gesso","ma103-1.webp","MA103"],["Cemento","ma105-1.webp","MA105"],["Sandalo","ma107-1.webp","MA107"],["Seta","ma104-1.webp","MA104"],["Cenere","ma106-1.webp","MA106"],["Tortora","ma108-1.webp","MA108"],["Incenso","ma109-1.webp","MA109"],["Pesca","ma110-1.webp","MA110"],["Oliva","ma111-1.webp","MA111"]],
      "kronos-materia-trama-60x120": [["Gesso","ma043-1.webp","MA043"],["Cemento","ma045-1.webp","MA045"],["Sandalo","ma047-1.webp","MA047"],["Seta","ma044-1.webp","MA044"],["Cenere","ma046-1.webp","MA046"],["Tortora","ma048-1.webp","MA048"],["Incenso","ma049-1.webp","MA049"],["Pesca","ma050-1.webp","MA050"],["Oliva","ma051-1.webp","MA051"]],
      "kronos-metallique-carre": [["Noir","me070-1.webp","ME070"],["Lame","me071-1.webp","ME071"],["Brune","me072-1.webp","ME072"]],
      "kronos-metallique-celtique": [["Noir","me065-1.webp","ME065"],["Lame","me066-1.webp","ME066"],["Brune","me067-1.webp","ME067"]],
      "kronos-metallique-etnique": [["Noir","me060-1.webp","ME060"],["Lame","me061-1.webp","ME061"],["Brune","me062-1.webp","ME062"]],
      "kronos-metallique-mosaico-hexa": [["Noir","me080-1.webp","ME080"],["Lame","me081-1.webp","ME081"],["Brune","me082-1.webp","ME082"]],
      "kronos-metallique-mosaico-tessere-5x5": [["Noir","me045-1.webp","ME045"],["Lame","me046.webp","ME046"],["Brune","me047.webp","ME047"]],
      "kronos-metallique-texture-mix": [["Noir","me040-1.webp","ME040"],["Melange","me044-1.webp","ME044"],["Lame","me041-1.webp","ME041"],["Brune","me042-1.webp","ME042"]],
      "kronos-metallique-tranche": [["Noir","me075-1.webp","ME075"],["Lame","me076-1.webp","ME076"],["Brune","me077-1.webp","ME077"]],
      "kronos-nativa-100-tessere": [["Lux","na127-7.webp","NA127"],["Aurum","na126-7.webp","NA126"],["Tibur","na125-7.webp","NA125"],["Lapillo","na124-7.webp","NA124"]],
      "kronos-nativa-armis-2-0": [["Lux","na090-7.webp","NA090"],["Aurum","na089-7.webp","NA089"],["Tibur","na088-7.webp","NA088"]],
      "kronos-nativa-lapis-60x120": [["Lux","na063-7.webp","NA063"],["Aurum","na062-7.webp","NA062"],["Tibur","na061-7.webp","NA061"]],
      "kronos-nativa-lapis-mix": [["Lux","na098-7.webp","NA098"],["Aurum","na097-7.webp","NA097"],["Tibur","na096-7.webp","NA096"]],
      "kronos-nativa-listellato": [["Lux","na123-7.webp","NA123"],["Aurum","na122-7.webp","NA122"],["Tibur","na121-7.webp","NA121"],["Lapillo","na120-7.webp","NA120"]],
      "kronos-nativa-mattoncino": [["Lux","na095-7.webp","NA095"],["Aurum","na094-7.webp","NA094"],["Tibur","na093-7.webp","NA093"],["Lapillo","na092-7.webp","NA092"]],
      "kronos-nativa-minibaguette-3d": [["Lux","na102-7.webp","NA102"],["Aurum","na101-7.webp","NA101"],["Tibur","na100-7.webp","NA100"],["Lapillo","na099-7.webp","NA099"]],
      "kronos-piasentina-stone-flamed-milled-mix": [["Flamed Milled","ps021-3.webp","PS021"]],
      "kronos-piasentina-stone-listellato": [["Flamed","ps023-3.webp","PS023"]],
      "kronos-pierre-vive-collage-a-b": [["Loire","pv131.webp","PV131"],["Orval","pv132.webp","PV132"],["Morvan","pv133.webp","PV133"],["Brionne","pv134.webp","PV134"]],
      "kronos-pierre-vive-mosaico-3-5x15": [["Loire","pv141.webp","PV141"],["Orval","pv142.webp","PV142"],["Morvan","pv143.webp","PV143"],["Brionne","pv144.webp","PV144"]],
      "kronos-pierre-vive-papillon": [["Loire","pv151.webp","PV151"],["Orval","pv152.webp","PV152"],["Morvan","pv153.webp","PV153"],["Brionne","pv154.webp","PV154"]],
      "kronos-pierre-vive-trace-mix": [["Loire","pv146.webp","PV146"],["Orval","pv147.webp","PV147"],["Morvan","pv148.webp","PV148"],["Brionne","pv149.webp","PV149"]],
      "kronos-pierre-vive-vestige": [["Loire","pv136.webp","PV136"],["Orval","pv137.webp","PV137"],["Morvan","pv138.webp","PV138"],["Brionne","pv139.webp","PV139"]],
      "kronos-prima-materia-3x3-mix": [["Cemento","8195-1.webp","8195"],["Cenere","8196-1.webp","8196"],["Sandalo","8198-1.webp","8198"]],
      "kronos-prima-materia-esagono": [["Cemento","8206-1.webp","8206"],["Cenere","8207-1.webp","8207"],["Sandalo","8209-1.webp","8209"]],
      "kronos-prima-materia-lisca": [["Cemento","8211-1.webp","8211"],["Cenere","8212-1.webp","8212"],["Sandalo","8214-1.webp","8214"]],
      "kronos-prima-materia-muro-3d": [["Cemento","8190-1.webp","8190"],["Cenere","8191-1.webp","8191"],["Sandalo","8193-1.webp","8193"]],
      "kronos-prima-materia-stick-mix": [["Cemento","8201-1.webp","8201"],["Cenere","8202-1.webp","8202"],["Sandalo","8204-1.webp","8204"]],
      "kronos-prima-materia-sunset-3d": [["Cemento","8221-1.webp","8221"],["Cenere","8222-1.webp","8222"],["Sandalo","8224-1.webp","8224"]],
      "kronos-rocks-mosaico-tessere-7-5x15": [["Porfido","7489-5.webp","7489"]],
      "kronos-rocks-muro3d": [["Porfido","7487-5.webp","7487"]],
      "kronos-talco-degrade": [["Talco","4255-1.webp","4255"]],
      "kronos-talco-linee": [["Talco","4254-1.webp","4254"]],
      "kronos-talco-mosaico-tessere-2x120": [["Talco","4258-1.webp","4258"]],
      "kronos-talco-mosaico-tessere-2x4": [["Talco","4257-1.webp","4257"]],
      "kronos-talco-rombi": [["Talco","4259-1.webp","4259"]],
      "kronos-terra-crea-mosaico-1-5x1-5": [["Calce","te121-1.webp","TE121"],["Corda","te123-1.webp","TE123"],["Limo","te122-1.webp","TE122"],["Pomice","te125-1.webp","TE125"],["Mattone","te124-1.webp","TE124"]],
      "kronos-terra-crea-mosaico-3-5x20": [["Calce","te116-1.webp","TE116"],["Corda","te118-1.webp","TE118"],["Limo","te117-1.webp","TE117"],["Pomice","te120-1.webp","TE120"],["Mattone","te119-1.webp","TE119"]],
      "kronos-terra-crea-mosaico-7-5x7-5": [["Calce","te111-1.webp","TE111"],["Corda","te113-1.webp","TE113"],["Limo","te112-1.webp","TE112"],["Pomice","te115-1.webp","TE115"],["Mattone","te114-1.webp","TE114"]],
      "kronos-wood-side-mosaico": [["Oak","6551-3.webp","6551"],["Nut","6553-3.webp","6553"]],
      "kronos-wood-side-sticks": [["Oak","6606-3.webp","6606"],["Nut","6608-3.webp","6608"]],
      "kronos-wood-side-strip": [["Oak","6611-3.webp","6611"],["Nut","6613-3.webp","6613"]],
      "kronos-wood-side-wood-medium": [["Medium","6617-3.webp","6617"]],
      "mutina-faces-figures-body": [["Chalk","swatch-17189-17952-z-body-chalk-880.webp"],["Cotto","swatch-17190-17953-z-body-cotto-880.webp"]],
      "mutina-faces-figures-ears": [["Chalk Matt","swatch-17321-18125-z-ears-matt-880.webp"],["Chalk Glossy","swatch-17187-17950-z-ears-glossy-880.webp"]],
      "mutina-faces-figures-eyes": [["Chalk Matt","swatch-17317-18121-z-eyes-matt-880.webp"],["Chalk Glossy","swatch-17183-17946-z-eyes-glossy-880.webp"]],
      "mutina-faces-figures-face": [["Chalk Matt","swatch-17323-18154-z-face-matt-880.webp"],["Chalk Glossy","swatch-17188-18155-z-face-glossy-880.webp"]],
      "mutina-faces-figures-figure": [["Chalk Matt","swatch-17179-17942-z-chalk-matt-20x30-880.webp"],["Sand Matt","swatch-17180-17943-z-sand-matt-30x20-880.webp"],["Clay Matt","swatch-17181-17944-z-clay-matt-30x20-880.webp"],["Mud Matt","swatch-17182-17945-z-figure-mud-matt-30x20-880.webp"]],
      "mutina-faces-figures-mouths": [["Chalk Matt","swatch-17318-18122-z-mouths-matt-880.webp"],["Chalk Glossy","swatch-17184-17947-z-mouths-glossy-880.webp"]],
      "mutina-faces-figures-nipples": [["Chalk Matt","swatch-17319-18123-z-nipples-matt-880.webp"],["Chalk Glossy","swatch-17185-17948-z-nipples-glossy-880.webp"]],
      "mutina-faces-figures-noses": [["Chalk Matt","swatch-17320-18124-z-noses-matt-880.webp"],["Chalk Glossy","swatch-17186-17949-n-noses-glossy-440.webp"]],
      "provenza-fornace-provenza-armonia": [["Calce","fornace-provenza-calce-armonia-37x37.webp","ENZM"],["Paglia","fornace-provenza-paglia-armonia-37x37.webp","ENZK"],["Terra","fornace-provenza-terra-armonia-37x37.webp","ENZL"],["Moka","fornace-provenza-moka-armonia-37x37.webp","ENZJ"]],
      "provenza-fornace-provenza-mosaico-tessere": [["Calce","enz8-fornace-provenza-calce-mosaico-tessere-28x28.webp","ENZ8"],["Paglia","enz6-fornace-provenza-paglia-mosaico-tessere-28x28.webp","ENZ6"],["Terra","enz5-fornace-provenza-terra-mosaico-tessere-28x28.webp","ENZ5"],["Moka","enz7-fornace-provenza-moka-mosaico-tessere-28x28.webp","ENZ7"]],
      "provenza-fornace-provenza-nodo-maxi": [["Calce","enzg-fornace-provenza-calce-mosaico-nodo-maxi.webp","ENZG"],["Paglia","enzf-fornace-provenza-paglia-mosaico-nodo-maxi.webp","ENZF"],["Terra","enzh-fornace-provenza-terra-mosaico-nodo-maxi.webp","ENZH"],["Moka","enze-fornace-provenza-moka-mosaico-nodo-maxi.webp","ENZE"]],
      "provenza-fornace-provenza-nodo-mini": [["Calce","enza-fornace-provenza-calce-mosaico-nodo-midi.webp","ENZA"],["Paglia","enzd-fornace-provenza-paglia-mosaico-nodo-midi.webp","ENZD"],["Terra","enz9-fornace-provenza-terra-mosaico-nodo-midi.webp","ENZ9"],["Moka","enzc-fornace-provenza-moka-mosaico-nodo-midi.webp","ENZC"]],
      "provenza-fornace-provenza-parentesi": [["Calce","gelosia-parentes-calce.webp"],["Paglia","gelosia-parentesi-paglia.webp"],["Terra","gelosia-parentesi-terra.webp"],["Moka","gelosia-parentesi-moka.webp"]],
      "wow-design-3d-bars-3db-bevel": [["Quartz","135547.webp","135547","Gloss","Γυαλιστερό"],["Quartz","135546.webp","135546","Matt","Ματ"],["Jade","135550.webp","135550","Gloss","Γυαλιστερό"],["Pearl","135553.webp","135553","Gloss","Γυαλιστερό"],["Topaz","135554.webp","135554","Matt","Ματ"],["Saphire","135552.webp","135552","Gloss","Γυαλιστερό"],["Emerald","135551.webp","135551","Gloss","Γυαλιστερό"],["Onix","135549.webp","135549","Gloss","Γυαλιστερό"],["Onix","135548.webp","135548","Matt","Ματ"]],
      "wow-design-3d-bars-3db-diamond": [["Quartz","135537.webp","135537","Matt","Ματ"],["Quartz","../wow-design-3d-bars-3db-diamond/135538.webp","135538","Gloss","Γυαλιστερό"],["Jade","135541.webp","135541","Gloss","Γυαλιστερό"],["Pearl","135544.webp","135544","Gloss","Γυαλιστερό"],["Topaz","135545.webp","135545","Matt","Ματ"],["Saphire","135542.webp","135542","Gloss","Γυαλιστερό"],["Emerald","135543.webp","135543","Gloss","Γυαλιστερό"],["Onix","135540.webp","135540","Gloss","Γυαλιστερό"],["Onix","../wow-design-3d-bars-3db-diamond/135539.webp","135539","Matt","Ματ"]],
      "wow-design-abbey-stone-roots-s": [["White","128206.webp","128206"],["Teal","128211.webp","128211"],["Honey","128208.webp","128208"]],
      "wow-design-alchemist-alchemist-bevel": [["Silk","124119-2.webp","124119"],["Primrose","124122-2.webp","124122"],["Pool","124123-2.webp","124123"]],
      "wow-design-aqua-aqua-decor": [["Sand","132904-aqua-decor-sand.webp","132904"],["Grey","132906-aqua-decor-grey.webp","132906"],["Green","132905-aqua-decor-green.webp","132905"]],
      "wow-design-aquarelle-aquarelle-o": [["Vapor","129085.webp","129085"],["Greige","129088.webp","129088"],["Mint Grey","129087.webp","129087"],["Olive","129089.webp","129089"],["Toffee","129086.webp","129086"],["Titanium Blue","129090.webp","129090"]],
      "wow-design-bejmat-bejmat-decor": [["Biscuit White","125062.webp","125062"],["Biscuit Lake","125061.webp","125061"],["Biscuit Azur","125060.webp","125060"],["Tan White","125059.webp","125059"],["Tan Olive","125058.webp","125058"],["Tan Azur","125057.webp","125057"]],
      "wow-design-casablanca-cb-comb": [["Lime","135391-3.webp","135391"],["Ash","135394-3.webp","135394"],["Mint","135392-3.webp","135392"],["Water","135393-3.webp","135393"],["Azure","135396.webp","135396"],["Basil","135397-2.webp","135397"],["Kohl","135395.webp","135395"]],
      "wow-design-casablanca-cb-o": [["Lime","135383.webp","135383","Gloss","Γυαλιστερό"],["Ash","135386-2.webp","135386","Gloss","Γυαλιστερό"],["Mint","135384-3.webp","135384","Gloss","Γυαλιστερό"],["Water","135385-3.webp","135385","Gloss","Γυαλιστερό"],["Azure","135388-3.webp","135388","Gloss","Γυαλιστερό"],["Basil","135389-3.webp","135389","Gloss","Γυαλιστερό"],["Kohl","135387.webp","135387","Gloss","Γυαλιστερό"],["Adobe","135390.webp","135390","Matt","Ματ"]],
      "wow-design-casbah-casbah-decor-mix": [["Talc","129486-talc-4.webp","129486"],["Sand","casbah-0029-casbah-decor-sand-1.webp","129487"],["Terracotta","129488-terracota-6.webp","129488"]],
      "wow-design-crafted-rounded-edge-corner": [["Nude","104793.webp","104793"],["Snow","104792.webp","104792"],["Sage","104795.webp","104795"]],
      "wow-design-cross-cut-cross-cut-o": [["Tuscan","136579-1.webp","136579"],["Silver","136580-1.webp","136580"],["Walnut","136578-1.webp","136578"]],
      "wow-design-enso-kintsugi": [["Ivory","4-49.webp","120847"],["Green","4-51.webp","120849"],["Blue","4-52.webp","120850"]],
      "wow-design-enso-nakama": [["Ivory","120839-1.webp","120839"],["Green","120841.webp","120841"],["Blue","120842.webp","120842"]],
      "wow-design-enso-wabi": [["Ivory","120843-animacion-2.webp","120843"],["Green","120845-animacion-4.webp","120845"],["Blue","120846-animacion-1.webp","120846"]],
      "wow-design-faces-coast": [["Bone","131499-coast-bone-57x450.webp","131499","Matt","Ματ"],["Tan","131503-coast-tan-57x450.webp","131503","Matt","Ματ"],["Henna","131506-coast-henna-57x450.webp","131506","Matt","Ματ"],["Pine","131502-coast-pine-57x450.webp","131502","Matt","Ματ"],["Steel Blue","131504-coast-steel-blue-57x450.webp","131504","Matt","Ματ"],["Coal","131505-coast-coal-57x450.webp","131505","Matt","Ματ"],["White","131797-coast-white-gloss-57x450.webp","131797","Gloss","Γυαλιστερό"]],
      "wow-design-faces-dune": [["Bone","131483-dune-bone-57x450.webp","131483","Matt","Ματ"],["Tan","131487-dune-tan-57x450.webp","131487","Matt","Ματ"],["Henna","131490-dune-henna-57x450.webp","131490","Matt","Ματ"],["Pine","131486-dune-pine-57x450.webp","131486","Matt","Ματ"],["Steel Blue","131488-dune-steel-blue-57x450.webp","131488","Matt","Ματ"],["Coal","131489-dune-coal-57x450.webp","131489","Matt","Ματ"],["White","131798-dune-white-gloss-57x450.webp","131798","Gloss","Γυαλιστερό"]],
      "wow-design-faces-hill": [["Bone","131491-hill-bone-57x450.webp","131491","Matt","Ματ"],["Tan","131495-hill-tan-57x450.webp","131495","Matt","Ματ"],["Henna","131498-hill-henna-57x450.webp","131498","Matt","Ματ"],["Pine","131494-hill-pine-57x450.webp","131494","Matt","Ματ"],["Steel Blue","131496-hill-steel-blue-57x450.webp","131496","Matt","Ματ"],["Coal","131497-hill-coal-57x450.webp","131497","Matt","Ματ"],["White","131800-hill-white-gloss-57x450.webp","131800","Gloss","Γυαλιστερό"]],
      "wow-design-faces-valley": [["Bone","131507-valley-bone-57x450.webp","131507","Matt","Ματ"],["Tan","131511-valley-tan-57x450.webp","131511","Matt","Ματ"],["Henna","131514-valley-henna-57x450.webp","131514","Matt","Ματ"],["Pine","131510-valley-pine-57x450.webp","131510","Matt","Ματ"],["Steel Blue","131512-valley-steel-blue-57x450.webp","131512","Matt","Ματ"],["Coal","131513-valley-coal-57x450.webp","131513","Matt","Ματ"],["White","131799-valley-white-gloss-57x450.webp","131799","Gloss","Γυαλιστερό"]],
      "wow-design-fayenza-fayenza-belt": [["Deep White","127293-2.webp","127293"],["Greige","127291-2.webp","127291"],["Fern","127928-2.webp","127928"],["Mineral Grey","127292-2.webp","127292"],["Coral","127290-2.webp","127290"],["Peacock Blue","127294-2.webp","127294"],["Royal Green","127295-2.webp","127295"],["Ebony","127929-2.webp","127929"]],
      "wow-design-gea-gea-carved": [["Calacatta","120288.webp","120288"],["Linen","120289.webp","120289"],["Grey","120290.webp","120290"],["Charcoal","120291.webp","120291"]],
      "wow-design-glow-glow-decor": [["Salt","white-decor4.webp","129187"],["Taupe","taupe-decor4.webp","129189"],["Mint","mint-decor5.webp","129188"],["Caramel","caramel-decor8.webp","129192"]],
      "wow-design-grace-grace-o": [["White","124915-1-112x450.webp","124915","Matt","Ματ"],["Blush","124918-1.webp","124918","Matt","Ματ"],["Sage","124920-1.webp","124920","Matt","Ματ"],["Teal","124921-1.webp","124921","Matt","Ματ"],["White","124929-1-112x450.webp","124929","Gloss","Γυαλιστερό"],["Blush","124932-1-112x450.webp","124932","Gloss","Γυαλιστερό"],["Sage","124934-1-111x450.webp","124934","Gloss","Γυαλιστερό"],["Teal","124935-1-111x450.webp","124935","Gloss","Γυαλιστερό"]],
      "wow-design-icon-ipn-inout": [["Sand","132080-1.webp","132080"],["Cotto","133254.webp","133254"]],
      "wow-design-icon-upn-inout": [["Sand","132081-1.webp","132081"],["Cotto","133255.webp","133255"]],
      "wow-design-marble-marble-pixel": [["Green","142012-marble-green.webp","142012"]],
      "wow-design-mestizaje-chateau-antique": [["White","111385-animacion-0009-fondo.webp","120437","Gloss","Γυαλιστερό"],["Cotto","111386-animacion-0009-fondo.webp","120428","Matt","Ματ"],["Graphite","111387-animacion-0000-capa-9.webp","120431","Matt","Ματ"]],
      "wow-design-mestizaje-zellige-decor": [["White","111353-animacion-0004-fondo.webp","111353"],["Graphite","111360-animacion-0004-fondo.webp","111360"],["Aqua","111363-animacion-0004-fondo.webp","111363"],["Turques","111361-animacion-0004-fondo.webp","111361"]],
      "wow-design-micare-micare-canale": [["Linen Dark","140060-2.webp","140060"],["Alpi Dark","139873-2.webp","139873"],["Ambar Dark","139872-2.webp","139872"],["Saffron Dark","141285-3.webp","141285"],["Midnight Dark","141287-2.webp","141287"],["Evergreen Dark","141286-2.webp","141286"]],
      "wow-design-micare-micare-rim": [["Linen Dark","140059-3.webp","140059"],["Alpi Dark","139871-3.webp","139871"],["Ambar Dark","139870-3.webp","139870"],["Saffron Dark","141288-3.webp","141288"],["Midnight Dark","141290-3.webp","141290"],["Evergreen Dark","141289-3.webp","141289"]],
      "wow-design-nagare-suji": [["Kaolin","142571-4.webp","142571"],["Russet","142573-2.webp","142573"],["Abyss","142572-4.webp","142572"],["Verdant","142574-8.webp","142574"]],
      "wow-design-nouvelle-nouvelle-vague": [["Talc Matt","139388-3.webp","139388","Matt","Ματ"],["Old White",null,"139389","Gloss","Γυαλιστερό"],["Almond","139390-1.webp","139390","Gloss","Γυαλιστερό"],["Dijon","139391-1.webp","139391","Gloss","Γυαλιστερό"],["Toffee","139392-3.webp","139392","Gloss","Γυαλιστερό"],["Old Rose","139395-1.webp","139395","Gloss","Γυαλιστερό"],["Sage","139393-1.webp","139393","Gloss","Γυαλιστερό"],["Liquen","139394-1.webp","139394","Gloss","Γυαλιστερό"],["Palladian Blue","139397-1.webp","139397","Gloss","Γυαλιστερό"],["Storm Blue","139398-3.webp","139398","Gloss","Γυαλιστερό"],["Charcoal","139396-1.webp","139396","Gloss","Γυαλιστερό"]],
      "wow-design-pottery-cosmic": [["Natural","123893-animaciones-0006-fondo.webp","123893"],["Grey","123894-animacion-0006-fondo.webp","123894"],["Graphite","123895-animacion-0006-fondo.webp","123895"]],
      "wow-design-pottery-cosmic-square": [["Natural","123887-animacion-0004-fondo.webp","123887"],["Grey","123888-animacion-0001-capa-3.webp","123888"],["Graphite","123889-animacion-0004-fondo.webp","123889"]],
      "wow-design-pure-pure-comb": [["Quartz","142288-7-copia.webp","142288"],["Amber","142290-1-copia.webp","142290"],["Jasper","142289-6-copia.webp","142289"],["Emerald","142292-6-copia.webp","142292"],["Sapphire","142291-6-copia.webp","142291"]],
      "wow-design-pure-pure-nexo": [["Quartz","142331-4-copia.webp","142331","Gloss","Γυαλιστερό"],["Amber","142333-6-copia.webp","142333","Gloss","Γυαλιστερό"],["Jasper","142332-6-copia.webp","142332","Gloss","Γυαλιστερό"],["Emerald","142335-5-copia.webp","142335","Gloss","Γυαλιστερό"],["Sapphire","142334-6-copia.webp","142334","Gloss","Γυαλιστερό"],["Chalk","142337-1-copia.webp","142337","Matt","Ματ"],["Sand","142336-6-copia.webp","142336","Matt","Ματ"]],
      "wow-design-raster-grid-m": [["Chalk","131358.webp","131358"],["Ash","131359.webp","131359"],["Mud","131360.webp","131360"],["Moss","131361.webp","131361"],["Deep Blue","131362.webp","131362"],["Basalt","131363.webp","131363"],["Clay","131394.webp","131394"],["Off White",null,"131395"]],
      "wow-design-raster-grid-s": [["Chalk","131364.webp","131364"],["Ash","131365.webp","131365"],["Mud","131366.webp","131366"],["Moss","131367.webp","131367"],["Deep Blue","131368.webp","131368"],["Basalt","131369.webp","131369"],["Clay","131396.webp","131396"],["Off White","131397.webp","131397"]],
      "wow-design-raster-lines-m": [["Chalk","131370.webp","131370"],["Ash","131371.webp","131371"],["Mud","131372.webp","131372"],["Moss","131373.webp","131373"],["Deep Blue","131374.webp","131374"],["Basalt","131375.webp","131375"],["Clay","131398.webp","131398"],["Off White","131399.webp","131399"]],
      "wow-design-raster-lines-s": [["Chalk","131376.webp","131376"],["Ash","131377.webp","131377"],["Mud","131378.webp","131378"],["Moss","131379.webp","131379"],["Deep Blue","131380.webp","131380"],["Basalt","131381.webp","131381"],["Clay","131400.webp","131400"],["Off White","off-white-lines-s.webp","131401"]],
      "wow-design-reef-reef": [["Sand","136497.webp","136497"]],
      "wow-design-reef-reef-narrow": [["Sand","136498.webp","136498"]],
      "wow-design-sabil-sabil-pixel": [["Flour","141994-1.webp","141994"],["Vanilla","141995-1.webp","141995"],["Cloud","141996-1.webp","141996"],["Viridian","141997.webp","141997"],["Jungle","141998-1.webp","141998"],["Ultramarine","141999-2.webp","141999"]],
      "wow-design-stardust-stardust-pebbles": [["Ivory","126391-2.webp","126391"],["Nero","126394-2.webp","126394"],["Cotto","126392-2.webp","126392"],["Ocean","125796-5.webp","125796"],["Teal","126393.webp","126393"]],
      "wow-design-stripes-stripes-transition": [["Dove","123809.webp","123809","Matt","Ματ"],["Garnet","123812.webp","123812","Matt","Ματ"],["Cotto","123810.webp","123810","Matt","Ματ"],["Teal","123811.webp","123811","Matt","Ματ"],["Sky","123813.webp","123813","Matt","Ματ"],["Ice white","108930.webp","108931","Matt","Ματ"],["Ice white","108930.webp","108930","Gloss","Γυαλιστερό"],["Grey","123814.webp","123814","Matt","Ματ"],["Graphite","108932.webp","108932","Matt","Ματ"],["White Stone","108933.webp","108933","Matt","Ματ"],["Greige Stone","108934.webp","108934","Matt","Ματ"],["Graphite Stone","108935.webp","108935","Matt","Ματ"]],
      "wow-design-sukabumi-sukabumi-pixel": [["White","142002-sukabumi-pixel-white-1-1.webp","142002"],["Green","142003-sukabumi-pixel-green-2.webp","142003"],["Blue","142004-sukabumi-pixel-blue-1.webp","142004"]],
      "wow-design-terre-terre-neuve-half": [["Wheat-Cloud","half-wheat-cloud-3.webp","141627"],["Wheat-Mist","half-wheat-mist-4.webp","141610"],["Wheat-Storm","half-wheat-storm-3.webp","141616"],["Sienna-Cloud","half-sienna-cloud-3.webp","141613"],["Sienna-Mist","half-sienna-mist-3.webp","141609"],["Sienna-Storm","half-sienna-storm-3.webp","141615"],["Umber-Cloud","half-umber-cloud-3.webp","141612"],["Umber-Mist","half-umber-mist-3.webp","141608"],["Umber-Storm","half-umber-storm-3.webp","141614"]],
      "wow-design-terre-terre-neuve-mix": [["Wheat-Mist","mix-wheat-mist-9.webp","141619"],["Sienna-Cloud","mix-sienna-cloud-7.webp","141621"],["Umber-Storm","mix-umber-storm-12.webp","141623"]],
      "wow-design-tesserae-like": [["Blanc","127401.webp","127401"],["Grana","127402.webp","127402"],["Grana Plus","127403.webp","127403"],["Marino","127404.webp","127404"],["Marino Plus","127405.webp","127405"],["B&W","130014.webp","130014"]],
      "wow-design-tesserae-suit": [["Blanc","127406.webp","127406"],["Ona","../tesserae/127477.webp","127477"],["Marino","127476-1.webp","127476"],["Grana","127475.webp","127475"],["Moss","../tesserae/127935.webp","127935"],["B&W","130012.webp","130012"],["B&W Plus","../tesserae/130013.webp","130013"]],
      "wow-design-texiture-texiture-pattern-mix": [["Dove","32.webp","127126","Matt","Ματ"],["Sage","6.webp","127137","Matt","Ματ"],["Pearl","a2.webp","127135","Gloss","Γυαλιστερό"]],
      "wow-design-trencadis-gaudi": [["Chalk","0006-134260.webp","137006"],["Basalt","0003-134263.webp","137012"],["Artic","0007-fondo.webp","137503"],["Rila","0002-134266.webp","134266"]],
      "wow-design-trencadis-guell": [["Chalk","137023.webp","137023"],["Basalt","137022.webp","137022"],["Artic","137020.webp","137020"],["Rila","137016.webp","137016"]],
      "wow-design-twin-peaks-tp-low": [["Snow","131557-tp-low-snow-2048x516.webp","131557"],["Dove","131558-tp-low-dove-2048x516.webp","131558"],["Grey","131560-tp-low-grey-2048x516.webp","131560"],["Nero","131563-tp-low-nero-2048x516.webp","131563"],["Celadon Green","131562-tp-low-celadon-green-2048x516.webp","131562"],["Cotto","131561-tp-low-cotto-2048x516.webp","131561"],["Sky","131559-tp-low-sky-2048x516.webp","131559"],["Aegean Blue","131564-tp-low-aegean-blue-2048x516.webp","131564"]],
      "wow-design-twin-peaks-tp-med": [["Snow","131549-tp-med-snow-2048x513.webp","131549"],["Dove","131550-tp-med-dove-2048x513.webp","131550"],["Grey","131552-tp-med-grey-2048x513.webp","131552"],["Nero","131555-tp-med-nero-2048x513.webp","131555"],["Celadon Green","131554-tp-med-celadon-green-2048x513.webp","131554"],["Cotto","131553-tp-med-cotto-2048x513.webp","131553"],["Sky","131551-tp-med-sky-2048x513.webp","131551"],["Aegean Blue","131556-tp-med-aegean-blue-2048x513.webp","131556"]],
      "wow-design-twin-peaks-tp-up": [["Snow","131541-tp-up-snow-2048x513.webp","131541"],["Dove","131542-tp-up-dove-2048x513.webp","131542"],["Grey","131544-tp-up-grey-2048x513.webp","131544"],["Nero","131547-tp-up-nero-2048x513.webp","131547"],["Celadon Green","131546-tp-up-celadon-green-2048x513.webp","131546"],["Cotto","131545-tp-up-cotto-2048x513.webp","131545"],["Sky","131543-tp-up-sky-2048x513.webp","131543"],["Aegean Blue","131548-tp-up-aegean-blue-2048x513.webp","131548"]],
      "wow-design-twister-er": [["Vapor Greige","129327.webp","129327"],["Vapor Mint Grey","129328.webp","129328"],["Vapor Toffee","129330.webp","129330"],["Vapor Titanium Blue","129329.webp","129329"]],
      "wow-design-twister-twist": [["Vapor Greige","129323.webp","129323"],["Vapor Mint Grey","129324.webp","129324"],["Vapor Toffee","129326.webp","129326"],["Vapor Titanium Blue","129325.webp","129325"]],
      "wow-design-vestige-vestige-pixel": [["Carrara","142005-1.webp","142005"],["Arabescato","142006-1.webp","142006"],["Tivolino","142007-1.webp","142007"],["Bluette","142000-1.webp","142008"],["Brescia","142009-1.webp","142009"],["Sagano","142001-1.webp","142010"],["Calatorao","142011-1.webp","142011"],["Bluette R11","142000-1.webp","142000"],["Sagano R11","142001-1.webp","142001"]],
      "wow-design-yoko-origami": [["Daisy","origami-daisy-8.webp","134633"],["Pewter","orogami-pewter-1.webp","134632"],["Moss","origami-moss-8.webp","134630"],["Bordo","origami-bordo-8.webp","134629"],["Marine","origami-marine-8-1.webp","134631"],["Onix","origami-onix-8.webp","134634"]]
    };
  }
})();
