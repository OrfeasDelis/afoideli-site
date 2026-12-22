/*
 * The sanitary category page and its sub-categories' pages (docs/design/pages/SANITARY_CATEGORY.md), loaded on that
 * family's pages only, after the theme's scripts and the shared listing client (inc/sanitary-category.php); the bathroom
 * furniture category is the same page. The server sends a bounded batch of each list and answers each selection: which
 * cards match, in the page's order, how many there are in each view, which choices the other groups leave possible, and
 * the swatches of the chosen colours on each card (D-103, D-107). This script asks (assets/js/catalogue-listing.js) and
 * draws; it compares nothing itself, so a selection reaches every record of the page, loaded or not.
 *
 * It holds no word or number of its own: the words it repeats are the page's (the root's data attributes and the
 * markup), every choice is the server's stable id. «Περισσότερα» is a link to the next page of the list, which this
 * script turns into a button; a request that fails says so and keeps what the page shows; the selection, the view and how
 * far each list was opened are kept in the history entry, the selection and the view in the address too.
 */
(() => {
  "use strict";
  const root = document.querySelector(".sanitary");
  const AFD = window.AFD;
  if (!root || !AFD || !AFD.listing || !root.querySelector("#criteria")) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const client = AFD.listing(root);
  const batch = Number(root.dataset.batch) || 24;
  // A filter edit supersedes every pending batch immediately, including while typing is debounced.
  let revision = 0;
  let refreshing = false;
  let stale = false;
  const words = { remove: root.dataset.remove || "", columns: root.dataset.columns || "", failed: root.dataset.failed || "" };
  const criteria = one("#criteria");
  const query = one("#query"), status = one("#updates"), chips = one(".ad-chiprow");
  const empty = one("#empty"), emptyWords = one("p", empty).textContent;
  const filters = all("#criteria [data-key]").map(node => ({
    node, key: node.dataset.key, button: one("button", node),
    body: one("#options-" + node.dataset.key, node), list: one(".tiles-options", node), empty: one(".none", node),
    loaded: 0, total: 0
  }));
  const facet = key => filters.find(f => f.key === key);
  // The chosen values of each group: the server's id of a choice and its words, for the chip.
  const chosen = Object.fromEntries(filters.map(f => [f.key, new Map()]));
  const selection = () => {
    const picked = { q: query.value.trim() };
    for (const f of filters) picked[f.key] = [...chosen[f.key].keys()];
    return picked;
  };
  const isFiltered = () => Boolean(query.value.trim()) || filters.some(f => chosen[f.key].size);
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
    return (path.replace(/\/$/u, "") || "/") + link.search;
  };

  function readCard(node) {
    const link = one("h3 a", node);
    const name = link.textContent;
    const { id, brand } = node.dataset;
    const img = one(".ad-media img", node);
    if (AFD.saved && node.classList.contains("ad-card--model")) {
      const save = one("#save").content.firstElementChild.cloneNode(true);
      save.setAttribute("aria-label", save.getAttribute("aria-label") + ": " + name);
      one(".ad-card__media", node).append(save);
      // Of several finishes in the chosen family the visitor chose none: the plus saves the model (D-211).
      const finish = node.dataset.finish;
      const item = { id, kind: "model", name, brand, href: finish ? sitePath(link) : sitePath(link).split("?")[0] };
      if (img) item.image = img.src;
      // Resolve the same product option and saved identity as the collection and product pages.
      const params = new URL(link.href).searchParams;
      const key = ["fin", "bas", "cab", "tow"].find(k => params.has(k));
      const swatches = [];
      if (key && finish) {
        const sample = one(".swatches.picked img", node);
        const partial = key !== "fin";
        const pending = root.dataset.lang === "en" ? "Partial selection" : "Μερική επιλογή";
        item.id += (partial ? "-part-" + key + "-" : "-") + params.get(key);
        item.kind = "selection";
        item.sel = partial ? finish + ", " + pending : finish;
        if (sample) {
          item.image = sample.src;
          swatches.push({ name: finish, src: sample.src });
        }
      }
      AFD.saved.toggle(save, { item, swatches });
    }
    for (const image of all("img", node)) if (image.currentSrc && image.complete && !image.naturalWidth) pending(image);
    return { node, link };
  }

  const views = all("[role=tab]").map(tab => {
    const panel = one("#" + tab.getAttribute("aria-controls"));
    const grid = one(".ad-grid", panel);
    const more = one(".tiles-more", panel);
    panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", tab.id);
    one("h2", panel).classList.add("ad-sr");
    const total = Number(panel.dataset.total) || 0;
    return { tab, panel, grid, more, link: one(".ad-btn", more), kind: panel.dataset.kind, cards: all("article", grid).map(readCard),
      total, base: total, start: Number(panel.dataset.offset) || 0, limit: 0, shown: 0, step: 0, columns: 1,
      name: one("h2", panel).textContent };
  });
  const products = views.find(v => v.kind === "product");
  let view = views.find(v => v.kind === root.dataset.open) || views[0];

  // The choices of a group, as the server lists them for the selection: the values the other groups leave possible,
  // each with the number of products that hold it, and the chosen ones of this group. A long list arrives in pieces.
  function drawChoices(f, group, add) {
    const focused = !add && f.list.contains(document.activeElement) ? document.activeElement : null;
    const top = f.list.scrollTop;
    if (!add) {
      f.list.replaceChildren();
      f.loaded = 0;
    }
    for (const choice of group.choices) {
      const row = one("#choice").content.firstElementChild.cloneNode(true);
      const input = one("input", row);
      input.value = String(choice.id);
      input.checked = chosen[f.key].has(choice.id);
      one(".ad-check__text", row).textContent = choice.text;
      if (f.key === "finish") {
        const dot = one("#sample").content.firstElementChild.cloneNode(true);
        dot.style.setProperty("--dot", choice.sample || "transparent");
        one(".ad-check__text", row).before(dot);
      }
      f.list.append(row);
    }
    f.loaded += group.choices.length;
    f.total = group.total;
    f.empty.hidden = f.loaded > 0;
    if (focused) {
      const match = all("input", f.list).find(input => input.value === focused.value);
      (match || f.button).focus({ preventScroll: true });
      f.list.scrollTop = top;
    }
  }
  const opened = () => filters.filter(f => !f.body.hidden);
  async function loadChoices(f, add = false) {
    if (f.body.hidden || (add && f.list.hasAttribute("aria-busy"))) return;
    const current = revision;
    const request = f.request = {};
    f.list.setAttribute("aria-busy", "true");
    try {
      const answer = await client.ask({ ...selection(), group: f.key, goff: add ? f.loaded : 0 }, "group-" + f.key);
      if (current !== revision || f.request !== request) return;
      if (answer?.group?.key === f.key) drawChoices(f, answer.group, add);
    } catch {
      if (current === revision && f.request === request) status.textContent = words.failed;
    } finally {
      if (f.request === request) f.list.removeAttribute("aria-busy");
    }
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
    const start = Math.min(initial, Math.max(4, v.base));
    const clamp = n => Math.max(min, Math.min(max, n));
    const count = clamp(clamp(preferences.get(key) || start) + change);
    if (change) {
      preferences.set(key, count);
      try { sessionStorage.setItem(key, String(count)); } catch { /* Local preference still applies. */ }
      columns.textContent = words.columns + " " + count;
    }
    if (v === view) {
      larger.setAttribute("aria-disabled", String(count === min));
      smaller.setAttribute("aria-disabled", String(count === max));
    }
    v.grid.style.setProperty("--ad-cols", String(count));
    v.columns = count;
    v.step = count * Math.ceil((v.kind === "collection" ? 8 : 12) / count);
  }
  for (const [button, delta] of [[larger, -1], [smaller, 1]]) {
    button.addEventListener("click", () => {
      if (button.getAttribute("aria-disabled") === "true") return;
      sizeGrid(view, delta);
      showPage(view);
    });
  }

  // How many cards a view shows: whole rows, at least one step, never more than the list holds from where it starts.
  const wanted = v => Math.min(v.total - v.start, Math.max(v.step, Math.ceil(v.limit / v.columns) * v.columns));
  function showPage(v, load = true) {
    // Round up to full rows without changing the amount requested by Load more.
    const want = wanted(v);
    v.shown = Math.min(want, v.cards.length);
    v.cards.forEach((card, index) => { card.node.hidden = index >= v.shown; });
    const left = v.total - v.start;
    v.more.hidden = left <= v.step;
    v.link.hidden = left <= v.shown;
    one("span", v.more).textContent = "";
    if (load && !refreshing && !stale && want > v.cards.length) {
      if (!v.filling) v.filling = fill(v);
      return v.filling;
    }
  }
  // Appends the next cards of a view until it holds what it should show.
  async function fill(v) {
    const current = revision;
    v.grid.setAttribute("aria-busy", "true");
    let broken = false;
    try {
      while (wanted(v) > v.cards.length && v.start + v.cards.length < v.total) {
        const answer = await client.ask({ ...selection(), views: v.kind, offset: v.start + v.cards.length, limit: batch }, "more-" + v.kind);
        if (current !== revision) return;
        const part = answer?.views?.[v.kind];
        const nodes = part?.count ? client.nodes(part.html) : [];
        if (!nodes.length) throw new Error("Empty listing batch");
        for (const node of nodes) {
          node.hidden = true;
          v.grid.append(node);
          v.cards.push(readCard(node));
        }
      }
    } catch {
      broken = true;
    }
    if (current !== revision) return;
    v.filling = null;
    v.grid.removeAttribute("aria-busy");
    // Keep the link as the retry action instead of recursively asking again after an error.
    showPage(v, false);
    if (broken) status.textContent = one("span", v.more).textContent = words.failed;
    remember();
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.textContent = text;
    button.setAttribute("aria-label", words.remove + " " + text);
    button.addEventListener("click", () => { remove(); update(); view.tab.focus(); });
    chips.append(button);
  }
  // The chosen values of a group in the group's own order, as the lists show them (the order of the chips).
  function sortChosen(f) {
    const order = all("input[type=checkbox]", f.list).map(node => Number(node.value));
    const at = id => (order.includes(id) ? order.indexOf(id) : Infinity);
    const entries = [...chosen[f.key]].map((entry, index) => [entry, index]);
    entries.sort((a, b) => (at(a[0][0]) - at(b[0][0])) || (a[1] - b[1]));
    chosen[f.key] = new Map(entries.map(([entry]) => entry));
  }
  function drawChips() {
    for (const f of filters) sortChosen(f);
    chips.replaceChildren();
    if (query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    for (const f of filters) {
      for (const [id, text] of chosen[f.key]) {
        chip(text, () => {
          chosen[f.key].delete(id);
          const input = all("input[type=checkbox]", f.list).find(node => Number(node.value) === id);
          if (input) input.checked = false;
        });
      }
    }
    one(".tiles-active").hidden = !chips.childElementCount;
  }

  function render() {
    for (const v of views) {
      v.tab.setAttribute("aria-selected", String(view === v));
      v.tab.tabIndex = view === v ? 0 : -1;
      v.panel.hidden = view !== v;
      showPage(v);
    }
    one("p", empty).textContent = emptyWords;
    empty.hidden = view.total > 0;
    const counts = views.map(v => v.name + " " + v.total).join(", ");
    const summary = [...chips.children].map(c => c.textContent).join(", ");
    status.textContent = [summary, counts, !empty.hidden && emptyWords].filter(Boolean).join(", ");
    remember();
  }

  // The selection, the open view and how far each list is open, kept with this history entry.
  let filtered = false;
  function remember() {
    client.save({
      q: query.value,
      chosen: Object.fromEntries(Object.entries(chosen).map(([key, map]) => [key, [...map]])),
      view: view.kind,
      limits: views.map(v => v.shown),
      filtered,
      y: window.scrollY
    }, selection(), view.kind);
  }

  // Asks the server for the selection's cards and totals, the open group's choices and the Finish heading's samples.
  // The lists start again from their first card. Stale answers never arrive here (the client drops them).
  async function refresh(changed, typing = false) {
    const current = ++revision;
    refreshing = true;
    for (const v of views) {
      v.filling = null;
      v.grid.setAttribute("aria-busy", "true");
    }
    if (typing) {
      client.later("query", () => { if (current === revision) refresh(); });
      return;
    }
    const picked = selection();
    const open = opened()[0];
    // The open group is constrained by the other groups only. Keep its loaded rows and keyboard focus.
    const group = open && open !== changed ? open.key : "";
    let answer = null;
    let failed = false;
    try {
      answer = await client.ask({ ...picked, views: views.map(v => v.kind), offset: 0, limit: batch, group });
    } catch {
      failed = true;
    }
    if (current !== revision || (!answer && !failed)) return false;
    refreshing = false;
    for (const v of views) v.grid.removeAttribute("aria-busy");
    stale = failed;
    if (failed) {
      one("p", empty).textContent = words.failed;
      empty.hidden = false;
      status.textContent = words.failed;
      return false;
    }
    filtered = Boolean(picked.q) || filters.some(f => chosen[f.key].size);
    for (const v of views) {
      const part = answer.views[v.kind];
      v.grid.replaceChildren(...client.nodes(part ? part.html : ""));
      v.cards = all("article", v.grid).map(readCard);
      v.total = Number(answer.totals[v.kind]) || 0;
      v.start = 0;
      v.limit = 0;
    }
    if (open && answer.group && !open.body.hidden) {
      drawChoices(open, answer.group, false);
    }
    render();
    return true;
  }
  function update(changed) {
    drawChips();
    return refresh(changed);
  }

  function select(v) {
    client.prefer(v.kind);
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
    // «Περισσότερα» is the link to the next page of the list. Here it opens the next rows in place.
    v.link.setAttribute("role", "button");
    const more = async event => {
      event.preventDefault();
      if (refreshing || v.filling) return;
      if (stale) return refresh();
      const from = v.shown;
      const current = revision;
      v.limit = from + v.step;
      await showPage(v);
      if (current !== revision || v !== view || !v.cards[from]) return;
      const next = v.cards[from];
      next.link.focus({ preventScroll: true });
      next.node.scrollIntoView({ block: "nearest", behavior: "instant" });
      status.textContent = v.name + " " + (v.start + v.shown);
      remember();
    };
    v.link.addEventListener("click", more);
    v.link.addEventListener("keydown", event => {
      if (event.key === " ") more(event);
    });
  }

  function reset() {
    query.value = "";
    for (const f of filters) {
      chosen[f.key].clear();
      for (const input of all("input[type=checkbox]", f.list)) input.checked = false;
    }
  }
  for (const button of all("[data-clear]")) {
    button.addEventListener("click", () => {
      reset();
      update();
      (opened()[0]?.button || view.tab).focus();
    });
  }

  function expand(key) {
    for (const f of filters) {
      const was = !f.body.hidden;
      f.body.hidden = f.key !== key;
      f.button.setAttribute("aria-expanded", String(!f.body.hidden));
      f.list.scrollTop = 0;
      if (!f.body.hidden && !was) loadChoices(f);
    }
  }
  for (const f of filters) {
    f.button.addEventListener("click", () => {
      expand(f.body.hidden ? f.key : "");
      if (!f.body.hidden) {
        const rect = f.body.getBoundingClientRect();
        if (rect.top > window.innerHeight - 140) f.button.scrollIntoView({ block: "start" });
      }
    });
    // The rest of a long list, as its end comes into view.
    f.list.addEventListener("scroll", () => {
      if (f.loaded < f.total && f.list.scrollTop + f.list.clientHeight > f.list.scrollHeight - 200) {
        client.later("rest-" + f.key, () => loadChoices(f, true), 60);
      }
    });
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
  criteria.addEventListener("change", e => {
    if (e.target.type !== "checkbox") return;
    const f = facet(e.target.closest("[data-key]").dataset.key);
    const id = Number(e.target.value);
    if (e.target.checked) chosen[f.key].set(id, one(".ad-check__text", e.target.closest(".ad-check")).textContent);
    else chosen[f.key].delete(id);
    if (e.target.checked && f.key === "line") showPieces();
    update(f);
  });
  // Typing waits a moment before it asks; the chip follows the field at once.
  query.addEventListener("input", () => {
    if (query.value.trim()) showPieces();
    drawChips();
    refresh(null, true);
  });
  criteria.addEventListener("keydown", event => {
    const f = opened()[0];
    if (event.key !== "Escape" || !f) return;
    event.preventDefault();
    closeGroup(f);
  });

  function pending(img) {
    const frame = img.closest(".ad-media");
    if (frame) frame.remove();
    else (img.closest(".tone") || img).remove();
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  for (const img of all("img")) if (img.currentSrc && img.complete && !img.naturalWidth) pending(img);

  // Back from a card's page, or a reload: the selection, the view and the opened rows of this history entry.
  async function restore(saved) {
    query.value = saved.q || "";
    for (const f of filters) {
      for (const [id, text] of saved.chosen?.[f.key] || []) chosen[f.key].set(Number(id), String(text));
    }
    view = views.find(v => v.kind === saved.view) || view;
    views.forEach(v => sizeGrid(v));
    drawChips();
    if (saved.filtered || isFiltered()) {
      if (!await refresh()) return;
    } else render();
    const current = revision;
    await Promise.all(views.map((v, index) => {
      v.limit = Math.max(0, Number(saved.limits?.[index]) || 0);
      return showPage(v);
    }));
    if (saved.y) {
      // Card labels can reflow as the local typeface arrives.
      await document.fonts?.ready;
      await new Promise(resolve => requestAnimationFrame(resolve));
      if (current === revision) window.scrollTo({ top: saved.y, behavior: "instant" });
    }
  }

  root.classList.add("ready");
  client.start(filters.map(f => f.key), views.map(v => v.kind), restore, () => {
    views.forEach(v => sizeGrid(v));
    drawChips();
    render();
  }, () => { status.textContent = words.failed; });
  addEventListener("pagehide", remember);
  let width = root.clientWidth;
  if ("ResizeObserver" in window) new ResizeObserver(() => {
    if (width === root.clientWidth) return;
    width = root.clientWidth;
    for (const v of views) {
      sizeGrid(v);
      showPage(v);
    }
  }).observe(root);
})();
