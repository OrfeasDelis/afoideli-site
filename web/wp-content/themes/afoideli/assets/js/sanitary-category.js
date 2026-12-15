/*
 * The sanitary category page and its sub-categories' pages (docs/design/pages/SANITARY_CATEGORY.md), loaded on that
 * family's pages only, after the theme's scripts (inc/sanitary-category.php). It is the approved proposal's script,
 * docs/design/proposals/sanitary-category/proposal.js, on the template's markup. It holds no word or number of its own:
 * the words it repeats are the page's (the root's data attributes and the markup), every value is the server's.
 *
 * Changes from the proposal, each listed for the owner: Kind and Mounting read the records' own values (`data-kind`,
 * `data-mount`, D-100) in place of the proposal's samples; a card's name always opens its own page (the proposal's
 * review dialog for the routes its stand lacked is not ported); the finish chart's dialog links the product and its
 * collection, as the proposal did for its pilot; a saved item carries its record's id and site path, as on the tiles
 * category; the script waits for the theme's AFD.
 */
(() => {
  "use strict";
  const root = document.querySelector(".sanitary");
  const AFD = window.AFD;
  if (!root || !AFD || !root.querySelector("#criteria")) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const norm = s => s.toLowerCase().normalize("NFD").replace(/[^\p{L}\p{N}]+/gu, "");
  const criteria = one("#criteria"), detail = one("#detail");
  const trigger = one("#filters"), advanced = one("#advanced");
  const query = one("#query"), status = one("#updates"), chips = one(".ad-chiprow");
  const filters = all("#criteria [data-key]").map(node => {
    const choices = all(".ad-check", node).map(row => {
      const input = one("input", row);
      const text = one(".ad-check__text", row).textContent;
      return { row, input, text, id: input.value, term: norm(text), total: one(".ad-check__n", row) };
    });
    return { key: node.dataset.key, choices, button: one("button", node),
      body: one("#options-" + node.dataset.key, node), search: one("input[type=search]", node),
      list: one(".tiles-options", node), empty: one(".none", node) };
  });
  const facet = key => filters.find(f => f.key === key);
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

  function readCard(node) {
    const link = one("h3 a", node);
    const brand = one(".ad-card__brand", node).textContent;
    const name = link.textContent;
    const { id, set, maker, line } = node.dataset;
    const img = one(".ad-media img", node);
    const kind = node.classList.contains("ad-card--model") ? "model" : "collection";
    if (AFD.saved) {
      const save = one("#save").content.firstElementChild.cloneNode(true);
      save.setAttribute("aria-label", save.getAttribute("aria-label") + " · " + name);
      save.setAttribute("aria-describedby", "brand-" + id);
      one(".ad-card__media", node).append(save);
      const item = { id, kind, name, brand, href: sitePath(link) };
      if (img) item.image = img.src;
      AFD.saved.toggle(save, { item });
    }
    const rows = all("[data-tone]", node);
    const values = { maker: [maker], set: [set], line: line ? [line] : [], finish: [...new Set(rows.map(r => r.dataset.tone))],
      kind: node.dataset.kind ? [node.dataset.kind] : [], mount: node.dataset.mount ? node.dataset.mount.split(" ") : [] };
    const fields = [brand, name, ...all(".ad-card__type, .product-facts, .palette .ad-caption", node).map(el => el.textContent)];
    const card = { node, link, name, set, values, fields: fields.map(norm), rows };
    const action = one(".view-range", node);
    if (action) action.addEventListener("click", () => browse(set));
    const summary = one("summary", node);
    if (summary) {
      summary.setAttribute("aria-haspopup", "dialog");
      summary.addEventListener("click", event => {
        event.preventDefault();
        inspect(card, true, summary);
      });
    }
    return card;
  }
  const views = all("[role=tab]").map(tab => {
    const panel = one("#" + tab.getAttribute("aria-controls"));
    const grid = one(".ad-grid", panel);
    const cards = all("article", grid).map(readCard);
    panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", tab.id);
    one("h2", panel).classList.add("ad-sr");
    return { tab, panel, grid, cards, more: one(".tiles-more", panel), matches: cards,
      name: one("h2", panel).textContent, limit: 0 };
  });
  const products = views.find(v => v.panel.id === "products");
  const ranges = views.find(v => v.panel.id === "collections");
  let view = views[0];

  // Count each piece once, including a composition with the same finish on two parts.
  // Compute counts while ignoring only the facet being counted.
  function match() {
    const term = norm(query.value);
    for (const f of filters) {
      f.selected = new Set(f.choices.filter(c => c.input.checked).map(c => c.id));
      f.counts = new Map();
    }
    const totals = new Map();
    const samples = new Map();
    products.matches = products.cards.filter(card => {
      if (term && !card.fields.some(field => field.includes(term))) return false;
      const missed = filters.filter(f => f.selected.size && !card.values[f.key].some(v => f.selected.has(v)));
      for (const f of filters) {
        if (missed.length && (missed.length > 1 || missed[0] !== f)) continue;
        if (f.key === "finish") {
          for (const row of card.rows) {
            const id = row.dataset.tone;
            if (!samples.has(id)) samples.set(id, one("img", row)?.src);
          }
        }
        for (const id of card.values[f.key]) f.counts.set(id, (f.counts.get(id) || 0) + 1);
      }
      if (missed.length) return false;
      totals.set(card.set, (totals.get(card.set) || 0) + 1);
      return true;
    });
    // A name can have a different file for each collection. Show one example
    // from a qualifying product, then keep every actual swatch on the product.
    for (const c of facet("finish")?.choices || []) {
      const img = one(".samples img", c.row), src = samples.get(c.id);
      if (img && src && img.src !== src) img.src = src;
    }
    // Give Finish a visible cue. Use only qualifying samples, or the selected ones.
    const finish = facet("finish");
    if (finish) {
      const strip = one(".hint", finish.button);
      const choices = finish.choices.filter(c => finish.selected.size ? c.input.checked : samples.has(c.id));
      const n = Math.min(4, choices.length);
      strip.replaceChildren();
      for (let i = 0; i < n; i++) {
        const index = n === 1 ? 0 : Math.round(i * (choices.length - 1) / (n - 1));
        const tone = one(".tone", choices[index].row);
        if (tone) strip.append(tone.cloneNode(true));
      }
    }
    ranges.matches = ranges.cards.filter(c => totals.has(c.set));
    for (const c of ranges.matches) {
      const n = totals.get(c.set);
      one(".view-range span", c.node).textContent = n + " " + (n === 1 ? root.dataset.single : root.dataset.plural);
    }
    const chosen = facet("finish")?.selected;
    one(".finish-note").hidden = !chosen?.size || !products.matches.length;
    const perRange = new Map(ranges.matches.map(c => [c.set, new Map()]));
    for (const card of products.matches) {
      const rows = new Map();
      for (const row of card.rows) {
        const id = row.dataset.tone;
        if (!chosen?.has(id)) continue;
        if (!rows.has(id)) rows.set(id, row);
        const range = perRange.get(card.set);
        if (range && !range.has(id)) range.set(id, row);
      }
      showSamples(one("summary", card.node), rows);
    }
    for (const card of ranges.matches) showSamples(one(".range-action", card.node), perRange.get(card.set));
    filters.forEach(showChoices);
  }

  // A range can match a cabinet finish missing from its ceramic chart.
  // Show the actual qualifying product samples while filters are active.
  function showSamples(host, rows) {
    if (!host) return;
    one(".picked", host)?.remove();
    const strip = one(".swatches", host);
    strip.hidden = rows.size > 0;
    if (!rows.size) return;
    const picked = strip.cloneNode(false);
    picked.classList.add("picked");
    picked.hidden = false;
    for (const row of [...rows.values()].slice(0, 5)) {
      const image = one(".tone", row)?.cloneNode(true);
      if (image) picked.append(image);
    }
    host.append(picked);
  }

  function showChoices(f) {
    const term = norm(f.search?.value || "");
    for (const c of f.choices) {
      const n = f.counts.get(c.id) || 0;
      c.row.hidden = !c.input.checked && !(n && c.term.includes(term));
      c.total.textContent = n;
    }
    for (const heading of all(".maker", f.list)) {
      let next = heading.nextElementSibling;
      while (next?.hidden && !next.matches(".maker")) next = next.nextElementSibling;
      heading.hidden = !next?.matches(".ad-check");
    }
    if (f.key === "set") {
      const field = one("[data-default]", f.button);
      const names = f.choices.filter(c => c.input.checked).map(c => c.text);
      field.textContent = names.join(", ") || field.dataset.default;
    } else if (f.button) {
      one("small", f.button).textContent = f.selected.size ? "(" + f.selected.size + ")" : "";
    }
    f.empty.hidden = f.choices.some(c => !c.row.hidden);
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.textContent = text;
    button.setAttribute("aria-label", root.dataset.remove + " " + text);
    button.addEventListener("click", () => { remove(); update(); view.tab.focus(); });
    chips.append(button);
  }

  function update() {
    match();
    for (const v of views) v.limit = 0;
    chips.replaceChildren();
    if (query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    for (const f of filters) {
      for (const c of f.choices) if (c.input.checked) chip(c.text, () => { c.input.checked = false; });
    }
    one(".tiles-active").hidden = !chips.childElementCount;
    render();
  }

  function render() {
    for (const v of views) {
      v.tab.setAttribute("aria-selected", String(view === v));
      v.tab.tabIndex = view === v ? 0 : -1;
      one("span", v.tab).textContent = v.matches.length;
      v.panel.hidden = view !== v;
      showPage(v);
    }
    const empty = one("#empty");
    empty.hidden = view.matches.length > 0;
    const counts = views.map(v => v.tab.textContent).join(" · ");
    const summary = [...chips.children].map(c => c.textContent).join(" · ");
    status.textContent = [summary, counts, !empty.hidden && empty.textContent].filter(Boolean).join(" · ");
  }
  function select(v) {
    view = v;
    sizeGrid(view);
    render();
    view.tab.focus();
  }
  function browse(set) {
    for (const c of facet("set")?.choices || []) c.input.checked = c.id === set;
    update();
    select(products);
    products.tab.scrollIntoView({ block: "nearest" });
  }
  // Keep the size for each view and screen width when following a subcategory link.
  const [larger, smaller] = all(".tiles-sizes button");
  const columns = one(".tiles-sizes [role=status]");
  const preferences = new Map();
  function sizeGrid(v, change = 0) {
    const initial = Number(getComputedStyle(root).getPropertyValue("--initial-cols")) || 2;
    const min = initial === 2 ? 1 : 2;
    const max = initial === 2 ? (root.clientWidth >= 330 ? 3 : 2)
      : Math.min(7, Math.floor((root.clientWidth + 16) / 176));
    const key = "sanitary.columns." + v.panel.id + "." + initial;
    if (!preferences.has(key)) {
      try { preferences.set(key, Number(sessionStorage.getItem(key))); }
      catch { preferences.set(key, 0); }
    }
    // Keep small ranges compact, even if a single collection matches.
    const start = Math.min(initial, Math.max(4, v.cards.length));
    const clamp = n => Math.max(min, Math.min(max, n));
    const count = clamp(clamp(preferences.get(key) || start) + change);
    if (change) {
      preferences.set(key, count);
      try { sessionStorage.setItem(key, String(count)); } catch { /* Local preference still applies. */ }
      columns.textContent = root.dataset.columns + " " + count;
    }
    if (v === view) {
      larger.setAttribute("aria-disabled", String(count === min));
      smaller.setAttribute("aria-disabled", String(count === max));
    }
    v.grid.style.setProperty("--ad-cols", String(count));
    v.columns = count;
    v.step = count * Math.ceil((v === ranges ? 8 : 12) / count);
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
    one("span", v.more).textContent = shown.size + " / " + v.matches.length;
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
      const active = filters.find(f => f.button && !f.body.hidden);
      (active?.button || (advanced.hidden ? view.tab : trigger)).focus();
    });
  }

  function expand(key) {
    for (const f of filters) {
      if (!f.button) continue;
      f.body.hidden = f.key !== key;
      f.button.setAttribute("aria-expanded", String(!f.body.hidden));
      if (f.search) f.search.value = "";
      showChoices(f);
      f.list.scrollTop = 0;
    }
  }
  for (const f of filters) {
    f.button?.addEventListener("click", () => {
      if (f.key !== "set" && !advanced.hidden) showFilters(false);
      expand(f.body.hidden ? f.key : "");
      if (!f.body.hidden) {
        const rect = f.body.getBoundingClientRect();
        if (rect.top > window.innerHeight - 140) f.button.scrollIntoView({ block: "start" });
      }
    });
    f.search?.addEventListener("input", () => {
      showChoices(f);
      f.list.scrollTop = 0;
    });
  }
  // The four main controls stay visible. Additional fields open in the page as on Taps.
  function showFilters(open) {
    expand("");
    advanced.hidden = !open;
    trigger.setAttribute("aria-expanded", String(open));
  }
  function showPieces() {
    if (view === products) return;
    view = products;
    sizeGrid(view);
  }
  function closeGroup(f) {
    expand("");
    f.button.focus();
  }
  function closeAdvanced() {
    showFilters(false);
    trigger.focus();
  }
  trigger.addEventListener("click", () => showFilters(advanced.hidden));
  criteria.addEventListener("change", e => {
    if (e.target.type !== "checkbox") return;
    const key = e.target.closest("[data-key]").dataset.key;
    if (e.target.checked && ["line", "kind", "mount"].includes(key)) showPieces();
    update();
  });
  query.addEventListener("input", () => {
    if (query.value.trim()) showPieces();
    update();
  });
  one("[data-apply]").addEventListener("click", closeAdvanced);
  for (const button of all("[data-done]")) {
    button.addEventListener("click", () => closeGroup(facet(button.closest("[data-key]").dataset.key)));
  }
  criteria.addEventListener("keydown", event => {
    if (event.key === "Escape") {
      event.preventDefault();
      const f = filters.find(f => f.button && !f.body.hidden);
      if (f) closeGroup(f);
      else if (!advanced.hidden) closeAdvanced();
    }
    if (event.key === "Enter" && event.target === query) {
      event.preventDefault();
      closeAdvanced();
    }
  });
  trigger.addEventListener("keydown", event => {
    if (event.key === "Escape") {
      if (!advanced.hidden) closeAdvanced();
      else expand("");
    }
  });

  function modal(dialog, trigger) {
    trigger.setAttribute("aria-expanded", "true");
    dialog.addEventListener("close", () => {
      trigger.setAttribute("aria-expanded", "false");
      if (trigger.getClientRects().length && document.activeElement === document.body) {
        trigger.focus({ preventScroll: true });
      }
    }, { once: true });
    dialog.showModal();
    one(".tiles-scroll", dialog).scrollTop = 0;
  }
  one("[data-close]", detail).addEventListener("click", () => detail.close());
  detail.addEventListener("click", e => {
    if (e.target !== detail) return;
    const r = detail.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) detail.close();
  });
  detail.addEventListener("keydown", e => {
    if (e.key === "Escape") { e.preventDefault(); detail.close(); }
    if (e.key !== "Tab") return;
    const items = all("button, a[href], input, [tabindex='0']", detail).filter(n => n.getClientRects().length && !n.disabled);
    const first = items[0], last = items.at(-1);
    if (e.shiftKey && e.target === first || !e.shiftKey && e.target === last) {
      e.preventDefault();
      (e.shiftKey ? last : first).focus();
    }
  });

  // A product's disclosure remains usable without script. In a narrow grid,
  // use a separate dialog for the full list and preserve all part headings.
  function inspect(card, finishesOnly, opener) {
    const isProduct = card.node.classList.contains("ad-card--model");
    const parent = ranges.cards.find(c => c.set === card.set);
    one("#detail-title").textContent = card.name;
    const copy = one(".detail-body");
    copy.replaceChildren();
    for (const el of all(".ad-media,.ad-card__brand,.ad-card__desc,.ad-card__type,.product-facts", card.node)) {
      if (finishesOnly && el.matches(".ad-media")) continue;
      const block = el.cloneNode(true);
      block.removeAttribute("id");
      copy.append(block);
    }
    const items = one(".detail-items");
    items.replaceChildren();
    if (isProduct) {
      const options = one(".options", card.node).cloneNode(true);
      for (const row of all("[data-tone]", options)) {
        if (facet("finish")?.selected.has(row.dataset.tone)) row.classList.add("matched");
      }
      items.append(options);
    }
    const productLink = one("[data-product]"), collectionLink = one("[data-collection]");
    productLink.hidden = !isProduct;
    if (!productLink.hidden) productLink.href = card.link.href;
    collectionLink.hidden = !isProduct || !parent;
    if (!collectionLink.hidden) collectionLink.href = parent.link.href;
    if (detail.open) {
      one(".tiles-scroll", detail).scrollTop = 0;
      one("[data-close]", detail).focus();
    } else modal(detail, opener);
  }
  function pending(img) {
    const frame = img.closest(".ad-media");
    if (frame) {
      frame.classList.add("ad-media--empty");
      frame.replaceChildren(one("#pending").content.cloneNode(true));
    } else (img.closest(".tone") || img).remove();
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  for (const img of all("img")) if (img.complete && !img.naturalWidth) pending(img);

  root.classList.add("ready");
  views.forEach(v => sizeGrid(v));
  update();
  let width = root.clientWidth;
  new ResizeObserver(() => {
    if (width === root.clientWidth) return;
    width = root.clientWidth;
    for (const v of views) {
      sizeGrid(v);
      showPage(v);
    }
  }).observe(root);
})();
