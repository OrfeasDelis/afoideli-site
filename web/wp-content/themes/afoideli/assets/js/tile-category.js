/*
 * The tiles category page and its looks' pages (docs/design/pages/TILE_CATEGORY.md), loaded on that family's pages
 * only, after the theme's scripts (inc/tile-category.php). It is the approved proposal's script,
 * docs/design/proposals/tile-category/proposal.js, on the template's markup. It enhances the two complete lists the
 * server sends and holds no word or number of its own but "×" on a chip: the words it repeats are the page's (the root's
 * data attributes), every choice is a number into the page's lists, and the saved list is the theme's.
 *
 * Changes from the proposal, each listed for the owner: a card opens its own page (the proposal's review dialog and its
 * «Προϊόντα συλλογής» are not ported, as D-060 for the taps); the photographs of the finishes come from the page's JSON
 * block `tiles-photos`, which the server writes from the records, and name their colour, surface and size by number; a
 * group of choices the page does not offer (fewer than two values) is no constraint; a saved item carries its record's
 * id and site path; Enter in the name field closes the sheet without opening it again.
 */
(() => {
  "use strict";
  const root = document.querySelector(".tiles");
  const AFD = window.AFD;
  if (!root || !AFD) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const norm = value => value.toLowerCase().normalize("NFD").replace(/×|χ/g, "x").replace(/[^\p{L}\p{N}]+/gu, "");
  const words = { of: root.dataset.of || " / ", columns: root.dataset.columns || "", remove: root.dataset.remove || "" };
  const sheet = one("#criteria");
  const query = one("#query");
  const active = one(".tiles-active");
  const chips = one(".ad-chiprow");
  const status = one("#updates");
  const empty = one("#empty");
  const switchView = one("button", empty);
  const controls = all("[data-open]");
  const galleries = (() => {
    const block = document.getElementById("tiles-photos");
    try {
      const value = block ? JSON.parse(block.textContent) : {};
      return value && typeof value === "object" ? value : {};
    } catch {
      return {};
    }
  })();
  // The site path of a link: its address without the site's own path and the final slash.
  const homePath = (() => {
    try {
      return new URL(String(AFD.config && AFD.config.home || location.origin)).pathname.replace(/\/+$/u, "");
    } catch {
      return "";
    }
  })();
  const sitePath = link => {
    const path = link.pathname.startsWith(homePath + "/") ? link.pathname.slice(homePath.length) : link.pathname;
    return path.replace(/\/$/u, "") || "/";
  };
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
  const facet = key => filters.find(f => f.key === key);

  // One group per source format. Each holds a surface, a size, then only
  // colours linked to this row. Numbers point into this page's checkbox lists.
  // Zero means no evidence. Separate uncoded palette entries stay separate.
  function readCard(node) {
    const link = one("h3 a", node);
    const brand = one(".ad-card__brand", node).textContent;
    const id = node.dataset.id;
    const kind = node.classList.contains("ad-card--model") ? "model" : "collection";
    const name = link.textContent;
    const path = sitePath(link);
    const item = { id, kind, name, brand, href: path };
    const img = one(".ad-media img", node);
    if (img) item.image = img.src;
    const save = one("#save").content.firstElementChild.cloneNode(true);
    save.setAttribute("aria-describedby", link.getAttribute("aria-describedby"));
    save.setAttribute("aria-label", save.getAttribute("aria-label") + " · " + name);
    one(".ad-card__media", node).append(save);
    if (AFD.saved) AFD.saved.toggle(save, { item });
    // A record that documents nothing has one empty group: it shows until a colour, a surface or a size is chosen.
    const rows = (node.dataset.options || "0,0").split(";").map(line => {
      const [surface = 0, size = 0, ...colour] = line.split(",").map(Number);
      return { surface, size, colour };
    });
    const card = { node, link, name, brand, rows, term: norm(brand + " " + name),
      maker: Number(node.dataset.maker), set: node.dataset.set };
    if (Array.isArray(galleries[id]) && img) {
      card.gallery = galleries[id];
      card.item = item;
      card.original = { src: img.src, alt: img.alt, href: link.getAttribute("href"), path };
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
  if (!views.length) return;
  const cards = views.flatMap(v => v.cards);
  let view = views[0];
  const palettes = new Map(views[0].cards.map(card => [
    card.set, new Map((card.node.dataset.samples || "").split(" ").filter(Boolean).map(pair => {
      const at = pair.indexOf(":");
      return [Number(pair.slice(0, at)), pair.slice(at + 1)];
    }))
  ]));
  // Only request samples that reach the open list. Equal colour names
  // across different ranges do not imply equal material samples.
  const colourList = facet("colour")?.list || null;
  const swatches = "IntersectionObserver" in window ? new IntersectionObserver(entries => {
    for (const { target, isIntersecting } of entries) {
      if (!isIntersecting) continue;
      const sample = target.dataset.sample;
      if (sample) {
        const img = new Image();
        img.alt = "";
        img.src = AFD.media(sample);
        img.addEventListener("error", () => img.remove());
        target.prepend(img);
      }
      swatches.unobserve(target);
    }
  }, { root: colourList }) : null;

  // The chosen numbers of each group; a group the page does not offer is empty, so no constraint.
  function selected() {
    const chosen = { maker: new Set(), colour: new Set(), surface: new Set(), size: new Set() };
    for (const f of filters) chosen[f.key] = new Set(f.choices.filter(c => c.input.checked).map(c => c.id));
    return chosen;
  }

  // A single colour may span more than one surface. Show a documented
  // matching front view, and deep-link only if the article is unambiguous.
  // An entry is [colour, photograph or 0, code, surface, size], numbers into the page's lists, 0 where unknown.
  function showFinish(card, colour, surfaces, sizes) {
    const { src, alt, href, path } = card.original;
    const options = colour ? card.gallery.filter(([tone, , , surface, size]) =>
      tone === colour && (!surface || !surfaces.size || surfaces.has(surface)) &&
      (!size || !sizes.size || sizes.has(size))) : [];
    const chosen = options.find(row => row[1]);
    const frame = one(".ad-media", card.node);
    const url = chosen ? (String(chosen[1]).startsWith("/") ? AFD.media(chosen[1]) : new URL(chosen[1], src).href) : src;
    const suffix = options.length === 1 && options[0][2] ? "?cod=" + encodeURIComponent(options[0][2]) : "";
    const signature = JSON.stringify([colour, chosen, suffix]);
    if ((!card.signature && !colour) || signature === card.signature) return;
    card.signature = signature;
    card.link.setAttribute("href", href.split("?")[0] + suffix);
    const item = { ...card.item, href: path + suffix };
    if (colour && !chosen) delete item.image;
    else item.image = url;
    const save = one(".ad-savebtn", card.node);
    if (save && AFD.saved) AFD.saved.toggle(save, { item });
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
    const textOf = name => facet(name)?.choices.find(c => c.id === (name === "colour" ? colour : chosen[3]))?.text || "";
    img.alt = chosen ? [card.name, textOf("colour"), chosen[3] ? textOf("surface") : ""].filter(Boolean).join(" · ") : alt;
    img.src = url;
    frame.classList.remove("ad-media--empty");
    frame.replaceChildren(img);
  }

  // In one pass, find matching records and options consistent with every
  // OTHER facet. A second maker or colour broadens only its own group.
  function match() {
    const { maker, colour, surface, size } = selected();
    const term = query ? norm(query.value) : "";
    const available = { maker: new Set(), colour: new Set(), surface: new Set(), size: new Set() };
    const samples = new Map();
    const found = new Set();
    for (const card of cards) {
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
    const tone = colour.size === 1 ? [...colour][0] : 0;
    for (const card of views[1]?.matches || []) {
      if (card.gallery) showFinish(card, tone, surface, size);
    }
    // A card a narrower choice no longer shows keeps the finish it showed until it shows again.
    for (const f of filters) {
      f.available = available[f.key];
      if (f.key === "colour") {
        for (const { row, id } of f.choices) {
          const src = samples.get(id) || "";
          if (src === (row.dataset.sample || "")) continue;
          swatches?.unobserve(row);
          one("img", row)?.remove();
          row.dataset.sample = src;
          if (src) swatches?.observe(row);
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
      columns.textContent = words.columns + count;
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
    one("span", v.more).textContent = shown.size + words.of + v.matches.length;
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "ad-chip";
    button.textContent = text;
    button.setAttribute("aria-label", words.remove + text);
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
    if (query && query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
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
    if (query) query.value = "";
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
      const group = facet(control.dataset.open);
      group?.button.focus();
    });
  }
  sheet.addEventListener("close", () => {
    for (const control of controls) control.setAttribute("aria-expanded", "false");
  });
  sheet.addEventListener("change", event => {
    if (event.target.type === "checkbox") update();
  });
  query?.addEventListener("input", update);
  // Enter in the name field closes the sheet. Its default is held back: focus returns to the button that opened the
  // sheet, and the same key would press it and open the sheet again (as it does on the proposal's page).
  query?.addEventListener("keydown", event => {
    if (event.key !== "Enter") return;
    event.preventDefault();
    sheet.close();
  });
  one("[data-apply]").addEventListener("click", () => sheet.close());

  one("[data-close]", sheet).addEventListener("click", () => sheet.close());
  sheet.addEventListener("click", e => {
    if (e.target !== sheet) return;
    const box = sheet.getBoundingClientRect();
    if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) sheet.close();
  });
  sheet.addEventListener("keydown", e => {
    if (e.key === "Escape") {
      e.preventDefault();
      sheet.close();
    }
    if (e.key !== "Tab") return;
    const items = all("button, a[href], input", sheet).filter(n => n.getClientRects().length && !n.disabled);
    const first = items[0], last = items.at(-1);
    if (e.shiftKey && e.target === first || !e.shiftKey && e.target === last) {
      e.preventDefault();
      (e.shiftKey ? last : first).focus();
    }
  });

  function pending(img) {
    const frame = img.closest(".ad-media");
    if (!frame) return;
    frame.classList.add("ad-media--empty");
    frame.replaceChildren(one("#pending").content.cloneNode(true));
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement && event.target.closest(".ad-card__media")) pending(event.target);
  }, true);
  for (const img of all(".ad-card__media img")) if (img.complete && !img.naturalWidth) pending(img);

  const strip = one(".tiles-looks");
  const toggle = one(".tiles-toggle");
  const current = one("[aria-current]", strip);
  const looks = all("a", strip);
  function expandLooks(open) {
    toggle.setAttribute("aria-expanded", String(open));
    for (const link of looks) link.hidden = false;
    if (open || toggle.hidden) return;
    // Keep All and the selected look in reach. Show only whole names.
    const gap = parseFloat(getComputedStyle(strip).columnGap) || 0;
    const widths = looks.map(link => link.getBoundingClientRect().width);
    let room = strip.clientWidth - (current ? widths[looks.indexOf(current)] : 0);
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
  document.fonts?.ready.then(fitLooks);
  let width = root.clientWidth;
  if ("ResizeObserver" in window) new ResizeObserver(() => {
    if (width === root.clientWidth) return;
    width = root.clientWidth;
    fitLooks();
    for (const v of views) {
      sizeGrid(v);
      showPage(v);
    }
  }).observe(root);
})();
