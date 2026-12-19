/* A static review of the two views. The build gets the same matches, counts
   and batches from the shared listing service. Saved items belong to core.js. */
(() => {
  "use strict";
  const root = document.querySelector(".furniture");
  if (!root) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const status = one("#updates"), chips = one(".ad-chiprow");
  const kinds = all('input[name="kind"]');
  const groups = all(".inline-group").map(node => ({
    node, key: node.dataset.key, button: one(".facet-toggle", node),
    body: one('[role="group"]', node), inputs: all(".ad-check input", node)
  }));
  const views = all('[role="tab"]').map(tab => {
    const panel = one("#" + tab.getAttribute("aria-controls"));
    panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", tab.id);
    one("h2", panel).classList.add("ad-sr");
    return { tab, panel, grid: one(".ad-grid", panel), cards: all("article", panel) };
  });
  const collections = views.find(v => v.panel.id === "collections");
  const products = views.find(v => v.panel.id === "products");
  const systems = collections.cards.filter(card => card.matches(".system"));
  const rows = [...products.cards, ...systems];
  const more = one(".tiles-more", products.panel);
  const batch = 24;
  let view = views[0], limit = batch;

  // A system participates in maker and collection choices only. It never
  // increments a product count or supplies the width of one of its parts.
  function match() {
    const kind = kinds.find(input => input.checked);
    const counts = new Map(), matchingSystems = new Set();
    for (const group of groups) {
      group.selected = group.inputs.filter(input => input.checked);
      group.totals = new Map();
    }
    products.matches = [];
    let systemSelected = false;
    for (const card of rows) {
      if (kind.value && card.dataset.kind !== kind.value) continue;
      const values = key => card.dataset[key]?.split(" ") || [];
      const missed = groups.filter(g => g.selected.length &&
        !g.selected.some(input => values(g.key).includes(input.value)));
      // Ignore only a choice's own group when counting alternatives.
      for (const g of groups) {
        if (missed.length && !(missed.length === 1 && missed[0] === g)) continue;
        for (const val of new Set(values(g.key))) g.totals.set(val, (g.totals.get(val) || 0) + 1);
      }
      if (missed.length) continue;
      const set = card.dataset.set;
      if (card.matches(".system")) {
        matchingSystems.add(card);
        systemSelected ||= groups.some(g => g.selected.length);
      } else {
        products.matches.push(card);
        counts.set(set, (counts.get(set) || 0) + 1);
      }
    }
    collections.matches = collections.cards.filter(card => {
      const n = counts.get(card.dataset.set) || 0;
      const action = one(".view-range", card);
      if (n && action) one("span", action).textContent = n + " " + (n === 1 ? action.dataset.one : action.dataset.many);
      card.hidden = !n && !matchingSystems.has(card);
      return !card.hidden;
    });
    collections.grid.hidden = !counts.size;
    const onlySystems = matchingSystems.size > 0 && !products.matches.length;
    products.tab.setAttribute("aria-disabled", String(onlySystems));
    if (onlySystems) view = collections;
    one("[data-systems]").hidden = !(systemSelected && view === products);
    // Only offer specialist questions when comparing like pieces. Keep
    // selected groups available for removal even if nothing matches.
    const kindsLeft = new Set(products.matches.map(card => card.dataset.kind));
    const scope = kind.value || (kindsLeft.size === 1 ? products.matches[0].dataset.kind : "");
    const appliesTo = { material: "top", storage: "composition", model: "composition" };
    chips.replaceChildren();
    for (const g of groups) {
      one("small", g.button).textContent = g.selected.length ? "(" + g.selected.length + ")" : "";
      for (const input of g.inputs) {
        const row = input.closest(".ad-check"), n = g.totals.get(input.value) || 0;
        row.hidden = !n && !input.checked && input !== document.activeElement;
        one(".ad-check__n", row).textContent = n && input.dataset.system ? input.dataset.system : "(" + n + ")";
        if (input.checked) addChip(input, input.dataset.chip || one(".ad-check__text", row).textContent);
      }
      for (const scope of all("[data-scope]", g.body)) scope.hidden = !one(".ad-check:not([hidden])", scope);
      const available = !!one(".ad-check:not([hidden])", g.body);
      const relevant = !appliesTo[g.key] || appliesTo[g.key] === scope;
      const redundant = g.totals.size === 1 && (g.key === "maker" || g.key === "set" ||
        (g.key === "basin" && scope === "top"));
      g.node.hidden = !g.selected.length && g !== open && (!relevant || !available || redundant);
      one(".none", g.body).hidden = available;
      const note = one(".facet-note", g.body);
      if (note) note.hidden = !available;
    }
    one(".filter-extra").dataset.count = groups.filter(g => !g.node.hidden).length;
    one(".tiles-active").hidden = !chips.childElementCount && !kind.value;
  }

  function addChip(input, label) {
    const chip = document.createElement("button");
    chip.type = "button";
    chip.className = "ad-chip";
    chip.textContent = label;
    chip.setAttribute("aria-label", root.dataset.remove + " " + label);
    chip.addEventListener("click", () => {
      input.checked = false;
      refresh();
      view.tab.focus();
    });
    chips.append(chip);
  }

  // Keep the summary with its product in the original HTML. When opened,
  // span the row below that product, even after a change of grid size.
  let expanded;
  function placeSheet() {
    if (!expanded) return;
    const cards = products.matches.slice(0, limit);
    const cols = Number(products.grid.style.getPropertyValue("--ad-cols")) || 2;
    const row = Math.floor(cards.indexOf(expanded.card) / cols);
    const last = cards[Math.min(cards.length, (row + 1) * cols) - 1];
    if (last && last.nextElementSibling !== expanded.sheet) last.after(expanded.sheet);
  }
  function closeSheet(restoreFocus = false) {
    if (!expanded) return;
    const { card, button, sheet } = expanded;
    expanded = null;
    button.setAttribute("aria-expanded", "false");
    sheet.hidden = true;
    card.append(sheet);
    if (restoreFocus) button.focus();
  }
  for (const button of all("[data-spec]")) {
    const card = button.closest("article");
    const sheet = one("#" + button.getAttribute("aria-controls"), card);
    const close = one("[data-close]", sheet);
    sheet.hidden = true;
    close.addEventListener("click", () => closeSheet(true));
    button.addEventListener("click", () => {
      const wasOpen = expanded?.button === button;
      closeSheet();
      if (wasOpen) return;
      expanded = { button, card, sheet };
      button.setAttribute("aria-expanded", "true");
      placeSheet();
      sheet.hidden = false;
      close.focus({ preventScroll: true });
      sheet.scrollIntoView({ block: "nearest" });
    });
  }

  function showBatch() {
    const shown = products.matches.slice(0, limit);
    const visible = new Set(shown);
    for (const card of products.cards) card.hidden = !visible.has(card);
    placeSheet();
    products.grid.classList.toggle("single-piece", shown.length === 1);
    more.hidden = shown.length === products.matches.length;
    one("span", more).textContent = shown.length + " / " + products.matches.length;
  }
  one("button", more).addEventListener("click", () => {
    const next = products.matches[limit];
    limit += batch;
    showBatch();
    one("h3 a", next).focus({ preventScroll: true });
    next.scrollIntoView({ block: "start" });
    status.textContent = one("h2", products.panel).textContent + " " + one("span", more).textContent;
  });

  // Preserve the reader's grid size independently in each view and breakpoint.
  const [larger, smaller] = all(".tiles-sizes button");
  const preferences = new Map();
  function sizeGrid(delta = 0) {
    const start = Number(getComputedStyle(view.grid).getPropertyValue("--initial-cols")) || 2;
    const key = view.panel.id + "." + start;
    const min = start === 2 ? 1 : 2;
    const max = start === 2 ? (root.clientWidth >= 330 ? 3 : 2)
      : Math.min(7, Math.floor((root.clientWidth + 16) / 176));
    const clamp = n => Math.min(max, Math.max(min, n));
    const count = clamp(clamp(preferences.get(key) || start) + delta);
    if (delta) {
      preferences.set(key, count);
      one(".tiles-sizes [role=status]").textContent = root.dataset.columns + " " + count;
    }
    view.grid.style.setProperty("--ad-cols", String(count));
    view.grid.classList.toggle("one-column", count === 1);
    placeSheet();
    larger.setAttribute("aria-disabled", String(view.grid.hidden || count === min));
    smaller.setAttribute("aria-disabled", String(view.grid.hidden || count === max));
  }
  for (const [button, delta] of [[larger, -1], [smaller, 1]]) {
    button.addEventListener("click", () => {
      if (button.getAttribute("aria-disabled") !== "true") sizeGrid(delta);
    });
  }

  function refresh(next = view, reset = true) {
    closeSheet();
    view = next;
    if (reset) limit = batch;
    match();
    for (const v of views) {
      v.tab.tabIndex = v === view ? 0 : -1;
      v.tab.setAttribute("aria-selected", String(v === view));
      one("span", v.tab).textContent = v.matches.length;
      v.panel.hidden = v !== view;
    }
    showBatch();
    sizeGrid();
    const empty = one("#empty");
    empty.hidden = !!view.matches.length;
    status.textContent = [...chips.children, ...views.map(v => v.tab), ...(!empty.hidden ? [empty] : [])]
      .map(node => node.textContent.trim()).join(" · ");
  }
  function select(next) {
    refresh(next, false);
    view.tab.focus();
  }
  for (const v of views) {
    v.tab.addEventListener("click", () => select(v));
    v.tab.addEventListener("keydown", event => {
      const other = views.find(item => item !== v);
      const keys = { Home: views[0], End: views.at(-1), ArrowLeft: other, ArrowRight: other };
      if (!Object.hasOwn(keys, event.key)) return;
      event.preventDefault();
      select(keys[event.key]);
    });
  }
  one("[data-systems]").addEventListener("click", () => select(collections));
  for (const button of all(".view-range")) button.addEventListener("click", () => {
    const set = button.closest("article").dataset.set;
    for (const input of groups.find(g => g.key === "set").inputs) input.checked = input.value === set;
    refresh(products);
    view.tab.focus();
    view.tab.scrollIntoView({ block: "nearest" });
  });
  for (const button of all("[data-clear]")) button.addEventListener("click", () => {
    for (const g of groups) for (const input of g.inputs) input.checked = false;
    kinds.find(input => input.value === "").checked = true;
    refresh();
    view.tab.focus();
  });
  for (const input of kinds) input.addEventListener("change", () => refresh(input.value ? products : view));

  let open;
  function expand(group) {
    if (open) {
      open.body.hidden = true;
      open.button.setAttribute("aria-expanded", "false");
    }
    open = group;
    if (!open) return;
    open.body.hidden = false;
    open.button.setAttribute("aria-expanded", "true");
    if (open.body.getBoundingClientRect().top > innerHeight - 140) open.button.scrollIntoView({ block: "start" });
  }
  for (const g of groups) {
    g.button.addEventListener("click", () => expand(g === open ? null : g));
    one("[data-done]", g.body).addEventListener("click", () => { expand(); g.button.focus(); });
    g.body.addEventListener("change", event => {
      const toProducts = event.target.checked && g.key !== "maker" && g.key !== "set";
      refresh(toProducts ? products : view);
    });
  }
  document.addEventListener("click", event => {
    if (open && !open.node.contains(event.target)) expand();
  });
  document.addEventListener("keydown", event => {
    if (event.key !== "Escape" || event.defaultPrevented) return;
    if (!open) {
      if (expanded && products.panel.contains(event.target)) {
        event.preventDefault();
        closeSheet(true);
      }
      return;
    }
    event.preventDefault();
    open.button.focus();
    expand();
  });

  function pending(img) {
    const frame = img.closest(".ad-media");
    if (!frame) return (img.closest(".tone") || img).remove();
    frame.classList.add("ad-media--empty");
    frame.replaceChildren(one("#pending").content.cloneNode(true));
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  for (const img of all("img")) if (img.complete && !img.naturalWidth) pending(img);

  root.classList.add("ready");
  refresh();
  new ResizeObserver(() => sizeGrid()).observe(root);
})();
