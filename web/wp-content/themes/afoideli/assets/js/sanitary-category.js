/*
 * The sanitary category page and its sub-categories' pages (docs/design/pages/SANITARY_CATEGORY.md), loaded on that
 * family's pages only, after the theme's scripts and the shared listing client (inc/sanitary-category.php). It is the
 * approved proposal's script, docs/design/proposals/sanitary-category/proposal.js, on the template's markup, with one
 * change of 16 December 2026 (D-103, D-107): the page no longer holds every card, every choice and every finish chart.
 * The server sends a bounded batch of each list and answers each selection with the approved rule: which cards match,
 * in the page's order, how many there are in each view, which choices the other groups leave possible with the number
 * of products of each, the Finish heading's samples, and the swatches of the chosen finishes on each card. This script
 * asks (assets/js/catalogue-listing.js) and draws; it compares nothing itself, so a selection reaches every record of
 * the page, loaded or not. A product's finish chart is asked when it is opened.
 *
 * It holds no word or number of its own: the words it repeats are the page's (the root's data attributes and the
 * markup), every choice is the server's stable id.
 *
 * Changes from the proposal, each listed for the owner: Kind and Mounting read the records' own values (D-100) in place
 * of the proposal's samples; a card's name always opens its own page (the proposal's review dialog for the routes its
 * stand lacked is not ported); the finish chart's dialog links the product and its collection, as the proposal did for
 * its pilot; a saved item carries its record's id and site path, as on the tiles category; «Περισσότερα» is a link to
 * the next page of the list, which this script turns into the design's button; a request that fails says so and keeps
 * what the page shows; the selection, the view and how far each list was opened are kept in the history entry.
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
  const words = { single: root.dataset.single || "", plural: root.dataset.plural || "", remove: root.dataset.remove || "",
    columns: root.dataset.columns || "", failed: root.dataset.failed || "" };
  const criteria = one("#criteria"), detail = one("#detail");
  const trigger = one("#filters"), advanced = one("#advanced");
  const query = one("#query"), status = one("#updates"), chips = one(".ad-chiprow");
  const empty = one("#empty"), emptyWords = one("p", empty).textContent;
  const filters = all("#criteria [data-key]").map(node => ({
    node, key: node.dataset.key, button: one("button", node),
    body: one("#options-" + node.dataset.key, node), search: one("input[type=search]", node),
    list: one(".tiles-options", node), empty: one(".none", node), loaded: 0, total: 0, group: null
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
    const brand = one(".ad-card__brand", node).textContent;
    const name = link.textContent;
    const { id, set } = node.dataset;
    const img = one(".ad-media img", node);
    const kind = node.classList.contains("ad-card--model") ? "model" : "collection";
    if (AFD.saved) {
      const save = one("#save").content.firstElementChild.cloneNode(true);
      save.setAttribute("aria-label", save.getAttribute("aria-label") + " · " + name);
      save.setAttribute("aria-describedby", "brand-" + id);
      one(".ad-card__media", node).append(save);
      const item = { id, kind, name, brand, href: sitePath(link) };
      if (img) item.image = img.src;
      // Resolve the same product option and saved identity as the collection and product pages.
      const params = new URL(link.href).searchParams;
      const key = ["fin", "bas", "cab", "tow"].find(k => params.has(k));
      const swatches = [];
      if (kind === "model" && key && chosen.finish?.size === 1) {
        const finish = [...chosen.finish.values()][0];
        const sample = one(".swatches.picked img", node);
        const partial = key !== "fin";
        const pending = root.dataset.lang === "en" ? "Partial selection" : "Μερική επιλογή";
        item.id += (partial ? "-part-" + key + "-" : "-") + params.get(key);
        item.kind = "selection";
        item.sel = partial ? finish + " · " + pending : finish;
        if (sample) {
          item.image = sample.src;
          swatches.push({ name: finish, src: sample.src });
        }
      }
      AFD.saved.toggle(save, { item, swatches });
    }
    const card = { node, link, name, id, set };
    const action = one(".view-range", node);
    if (action) action.addEventListener("click", () => browse(Number(action.dataset.choice), name));
    const summary = one("summary", node);
    if (summary) {
      summary.setAttribute("aria-haspopup", "dialog");
      summary.addEventListener("click", event => {
        event.preventDefault();
        inspect(card, summary);
      });
    }
    for (const image of all("img", node)) if (image.complete && !image.naturalWidth) pending(image);
    return card;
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
      f.group = null;
    }
    for (const choice of group.choices) {
      if (f.key === "finish" && choice.group && choice.group !== f.group) {
        const heading = one("#maker").content.firstElementChild.cloneNode(true);
        heading.textContent = choice.group;
        f.list.append(heading);
      }
      f.group = choice.group || f.group;
      const row = one("#choice").content.firstElementChild.cloneNode(true);
      const input = one("input", row);
      input.value = String(choice.id);
      input.checked = chosen[f.key].has(choice.id);
      one(".ad-check__text", row).textContent = choice.text;
      one(".ad-check__n", row).textContent = choice.n ?? "";
      if (f.key === "finish") {
        const samples = one("#sample").content.firstElementChild.cloneNode(true);
        if (choice.sample) one("img", samples).src = AFD.media(choice.sample);
        else samples.replaceChildren();
        one(".ad-check__n", row).before(samples);
      }
      f.list.append(row);
    }
    f.loaded += group.choices.length;
    f.total = group.total;
    f.empty.hidden = f.loaded > 0;
    if (focused) {
      const match = all("input", f.list).find(input => input.value === focused.value);
      (match || f.search || f.button || trigger).focus({ preventScroll: true });
      f.list.scrollTop = top;
    }
  }
  const opened = () => filters.filter(f => f.button && f.body && !f.body.hidden && f.key !== "maker");
  const makerShown = () => facet("maker") && !advanced.hidden ? facet("maker") : null;
  async function loadChoices(f, add = false) {
    if (f.body.hidden || (add && f.list.hasAttribute("aria-busy"))) return;
    const current = revision;
    const find = f.search?.value.trim() || "";
    const request = f.request = {};
    f.list.setAttribute("aria-busy", "true");
    try {
      const answer = await client.ask({ ...selection(), group: f.key, find, goff: add ? f.loaded : 0 }, "group-" + f.key);
      if (current !== revision || f.request !== request || find !== (f.search?.value.trim() || "")) return;
      if (answer?.group?.key === f.key) drawChoices(f, answer.group, add);
    } catch {
      if (current === revision && f.request === request) status.textContent = words.failed;
    } finally {
      if (f.request === request) f.list.removeAttribute("aria-busy");
    }
  }
  function countChosen() {
    for (const f of filters) {
      if (f.key === "set") {
        const field = one("[data-default]", f.button);
        field.textContent = [...chosen.set.values()].join(", ") || field.dataset.default;
      } else if (f.button) {
        one("small", f.button).textContent = chosen[f.key].size ? "(" + chosen[f.key].size + ")" : "";
      }
    }
  }
  // The Finish heading's samples: a few of the chosen finishes, or of those the selection leaves possible.
  function drawHint(spread) {
    const strip = one(".hint");
    if (!strip || !spread) return;
    strip.replaceChildren();
    for (const choice of spread.choices) {
      if (!choice.sample) continue;
      const tone = one("#sample").content.firstElementChild.firstElementChild.cloneNode(true);
      one("img", tone).src = AFD.media(choice.sample);
      strip.append(tone);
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
    one("span", v.more).textContent = (v.start + v.shown) + " / " + v.total;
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
    client.filterCount(chips.childElementCount);
    countChosen();
  }

  function render() {
    for (const v of views) {
      v.tab.setAttribute("aria-selected", String(view === v));
      v.tab.tabIndex = view === v ? 0 : -1;
      one("span", v.tab).textContent = v.total;
      v.panel.hidden = view !== v;
      showPage(v);
    }
    one("p", empty).textContent = emptyWords;
    empty.hidden = view.total > 0;
    one(".finish-note").hidden = !(chosen.finish && chosen.finish.size) || !products.total;
    const counts = views.map(v => v.tab.textContent).join(" · ");
    const summary = [...chips.children].map(c => c.textContent).join(" · ");
    status.textContent = [summary, counts, !empty.hidden && emptyWords].filter(Boolean).join(" · ");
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
      advanced: !advanced.hidden,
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
    const find = open?.search?.value.trim() || "";
    // The open group is constrained by the other groups only. Keep its loaded rows and keyboard focus.
    const group = open && (open !== changed || find) ? open.key : "";
    let answer = null;
    let failed = false;
    try {
      answer = await client.ask({ ...picked, views: views.map(v => v.kind), offset: 0, limit: batch,
        group, find, spread: facet("finish") ? "finish" : "" });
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
    if (open && answer.group && !open.body.hidden && find === (open.search?.value.trim() || "")) {
      drawChoices(open, answer.group, false);
    }
    drawHint(answer.spread);
    const maker = makerShown();
    if (maker && maker !== changed) loadChoices(maker);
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
  function browse(choice, name) {
    const set = facet("set");
    if (set && choice) {
      chosen.set.clear();
      chosen.set.set(choice, name);
      for (const input of all("input[type=checkbox]", set.list)) input.checked = Number(input.value) === choice;
    }
    update();
    select(products);
    products.tab.scrollIntoView({ block: "nearest" });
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
      status.textContent = v.name + " " + one("span", v.more).textContent;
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
      if (f.search) f.search.value = "";
      chosen[f.key].clear();
      for (const input of all("input[type=checkbox]", f.list)) input.checked = false;
    }
  }
  for (const button of all("[data-clear]")) {
    button.addEventListener("click", () => {
      reset();
      update();
      const active = filters.find(f => f.button && f.body && !f.body.hidden);
      (active?.button || (advanced.hidden ? view.tab : trigger)).focus();
    });
  }

  function expand(key) {
    for (const f of filters) {
      if (!f.button) continue;
      const was = !f.body.hidden;
      f.body.hidden = f.key !== key;
      f.button.setAttribute("aria-expanded", String(!f.body.hidden));
      if (f.search) f.search.value = "";
      f.list.scrollTop = 0;
      if (!f.body.hidden && !was) loadChoices(f);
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
      client.later("find-" + f.key, () => {
        loadChoices(f);
        f.list.scrollTop = 0;
      });
    });
    // The rest of a long list, as its end comes into view.
    f.list.addEventListener("scroll", () => {
      if (f.loaded < f.total && f.list.scrollTop + f.list.clientHeight > f.list.scrollHeight - 200) {
        client.later("rest-" + f.key, () => loadChoices(f, true), 60);
      }
    });
  }
  // The four main controls stay visible. Additional fields open in the page as on Taps.
  function showFilters(open) {
    expand("");
    advanced.hidden = !open;
    trigger.setAttribute("aria-expanded", String(open));
    const maker = makerShown();
    if (maker) loadChoices(maker);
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
    const f = facet(e.target.closest("[data-key]").dataset.key);
    const id = Number(e.target.value);
    if (e.target.checked) chosen[f.key].set(id, one(".ad-check__text", e.target.closest(".ad-check")).textContent);
    else chosen[f.key].delete(id);
    if (e.target.checked && ["line", "kind", "mount"].includes(f.key)) showPieces();
    update(f);
  });
  // Typing waits a moment before it asks; the chip follows the field at once.
  query.addEventListener("input", () => {
    if (query.value.trim()) showPieces();
    drawChips();
    refresh(null, true);
  });
  one("[data-apply]").addEventListener("click", closeAdvanced);
  for (const button of all("[data-done]")) {
    button.addEventListener("click", () => closeGroup(facet(button.closest("[data-key]").dataset.key)));
  }
  criteria.addEventListener("keydown", event => {
    if (event.key === "Escape") {
      event.preventDefault();
      const f = filters.find(f => f.button && f.body && !f.body.hidden);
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

  function modal(dialog, opener) {
    opener.setAttribute("aria-expanded", "true");
    dialog.addEventListener("close", () => {
      opener.setAttribute("aria-expanded", "false");
      if (opener.getClientRects().length && document.activeElement === document.body) {
        opener.focus({ preventScroll: true });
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

  // A product's finish chart, asked of the server when it is first opened, then kept.
  const charts = new Map();
  async function chart(card) {
    if (!charts.has(card.id)) {
      const answer = await client.ask({ card: card.id, views: "product" }, "chart-" + card.id);
      if (!answer || !answer.card || typeof answer.card.html !== "string") return null;
      charts.set(card.id, client.nodes(answer.card.html)[0] || null);
    }
    return charts.get(card.id);
  }
  // The full chart in a dialog, with every part heading; the rows of the chosen finishes marked.
  let chartRequest = 0;
  async function inspect(card, opener) {
    const request = ++chartRequest;
    let options = null;
    try {
      options = await chart(card);
    } catch {
      status.textContent = words.failed;
      return;
    }
    if (!options || request !== chartRequest || !opener.getClientRects().length) return;
    one("#detail-title").textContent = card.name;
    const copy = one(".detail-body");
    copy.replaceChildren();
    for (const el of all(".ad-card__brand,.ad-card__desc,.ad-card__type,.product-facts", card.node)) {
      const block = el.cloneNode(true);
      block.removeAttribute("id");
      copy.append(block);
    }
    const items = one(".detail-items");
    const list = options.cloneNode(true);
    list.removeAttribute("data-collection");
    for (const row of all("[data-tone]", list)) {
      if (chosen.finish?.has(Number(row.dataset.tone))) row.classList.add("matched");
    }
    items.replaceChildren(list);
    const productLink = one("[data-product]"), collectionLink = one("[data-collection]");
    productLink.hidden = false;
    productLink.href = card.link.href;
    const setPath = options.dataset.collection || "";
    collectionLink.hidden = !setPath;
    if (setPath) collectionLink.href = setPath;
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

  // Back from a card's page, or a reload: the selection, the view and the opened rows of this history entry.
  async function restore(saved) {
    query.value = saved.q || "";
    for (const f of filters) {
      for (const [id, text] of saved.chosen?.[f.key] || []) chosen[f.key].set(Number(id), String(text));
    }
    view = views.find(v => v.kind === saved.view) || view;
    views.forEach(v => sizeGrid(v));
    if (saved.advanced) {
      advanced.hidden = false;
      trigger.setAttribute("aria-expanded", "true");
    }
    drawChips();
    if (saved.filtered || isFiltered()) {
      if (!await refresh()) return;
    } else {
      render();
      const maker = makerShown();
      if (maker) loadChoices(maker);
    }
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
