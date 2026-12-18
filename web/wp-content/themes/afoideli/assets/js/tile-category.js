/*
 * The tiles category page and its looks' pages (docs/design/pages/TILE_CATEGORY.md), loaded on that family's pages
 * only, after the theme's scripts and the shared listing client (inc/tile-category.php). It is the approved
 * proposal's script, docs/design/proposals/tile-category/proposal.js, on the template's markup, with one change of
 * 15 December 2026 (D-103): the page no longer holds every card and every choice. The server sends a bounded batch of
 * each list and answers each selection: which cards match, in the page's order, how many there are in each view, and
 * which choices the other groups leave possible. This script asks (assets/js/catalogue-listing.js) and draws; it
 * compares nothing itself, so a selection reaches every record of the page, loaded or not.
 *
 * It holds no word or number of its own but "×" on a chip: the words it repeats are the page's (the root's data
 * attributes), every choice is the server's stable id, and the saved list is the theme's.
 *
 * Changes from the proposal, each listed for the owner: a card opens its own page (the proposal's review dialog and its
 * «Προϊόντα συλλογής» are not ported, as D-060 for the taps); the photograph of a chosen colour, its words and the
 * article's address are the server's (inc/tile-category.php, afoideli_tiles_dress()); a group of choices the page does
 * not offer (fewer than two values) is no constraint; a saved item carries its record's id and site path; Enter in the
 * name field closes the sheet without opening it again; «Περισσότερα» is a link to the next page of the list, which
 * this script turns into the design's button; a request that fails says so and keeps what the page shows.
 */
(() => {
  "use strict";
  const root = document.querySelector(".tiles");
  const AFD = window.AFD;
  if (!root || !AFD || !AFD.listing) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const words = { of: root.dataset.of || " / ", columns: root.dataset.columns || "", remove: root.dataset.remove || "", failed: root.dataset.failed || "" };
  const client = AFD.listing(root);
  const batch = Number(root.dataset.batch) || 24;
  // A filter edit supersedes every pending batch immediately, including while typing is debounced.
  let revision = 0;
  let refreshing = false;
  let stale = false;
  const sheet = one("#criteria");
  const query = one("#query");
  const active = one(".tiles-active");
  const chips = one(".ad-chiprow");
  const status = one("#updates");
  const empty = one("#empty");
  const emptyWords = one("p", empty).textContent;
  const switchView = one("button", empty);
  const controls = all("[data-open]");
  // The site path of a link: its address without the site's own path and the final slash, with its query.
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

  // The chosen values of each group: the server's id of a choice and its words, for the chip.
  const chosen = { maker: new Map(), colour: new Map(), surface: new Map(), size: new Map() };
  const filters = all(".tiles-group").map(node => ({
    node, key: node.dataset.key, button: one(".tiles-fold", node),
    body: one("[role=group]", node), search: one("input[type=search]", node),
    list: one(".tiles-options", node), empty: one("p", node), total: 0, loaded: 0
  }));
  const facet = key => filters.find(f => f.key === key);
  const selection = () => {
    const picked = { q: query ? query.value.trim() : "" };
    for (const f of filters) picked[f.key] = [...chosen[f.key].keys()];
    return picked;
  };

  function readCard(node) {
    const link = one("h3 a", node);
    const brand = one(".ad-card__brand", node).textContent;
    const id = node.dataset.id;
    const kind = node.classList.contains("ad-card--model") ? "model" : "collection";
    const name = link.textContent;
    const item = { id, kind, name, brand, href: sitePath(link) };
    const code = new URL(link.href).searchParams.get("cod");
    if (kind === "model" && code) {
      item.id += "-" + code;
      item.kind = "selection";
      item.name += " " + code;
      item.sel = [brand, ...chosen.colour.values(), ...chosen.surface.values(), ...chosen.size.values()].join(" · ");
    }
    const img = one(".ad-media img", node);
    if (img) item.image = img.src;
    const save = one("#save").content.firstElementChild.cloneNode(true);
    save.setAttribute("aria-describedby", link.getAttribute("aria-describedby"));
    save.setAttribute("aria-label", save.getAttribute("aria-label") + " · " + name);
    one(".ad-card__media", node).append(save);
    if (AFD.saved) AFD.saved.toggle(save, { item });
    if (img && img.complete && !img.naturalWidth) pending(img);
    return { node, link };
  }

  const views = all("[role=tab]").map(tab => {
    const panel = one("#" + tab.getAttribute("aria-controls"));
    const more = one(".tiles-more", panel);
    const grid = one(".ad-grid", panel);
    panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", tab.id);
    one("h2", panel).classList.add("ad-sr");
    const total = Number(panel.dataset.total) || 0;
    return { tab, panel, grid, more, link: one(".ad-btn", more), kind: panel.dataset.kind, cards: all("article", panel).map(readCard),
      total, base: total, start: Number(panel.dataset.offset) || 0, step: 0, limit: 0, shown: 0, name: one("h2", panel).textContent };
  });
  if (!views.length) return;
  let view = views[0];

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

  // The choices of a group, as the server lists them for the selection: the values the other groups leave possible,
  // and the chosen ones of this group. A long list arrives in pieces as it is scrolled.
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
      one("span", row).textContent = choice.text;
      if (f.key === "colour" && choice.sample) {
        row.dataset.sample = choice.sample;
        swatches?.observe(row);
      }
      f.list.append(row);
    }
    f.loaded += group.choices.length;
    f.total = group.total;
    f.empty.hidden = f.loaded > 0;
    if (focused) {
      const match = all("input", f.list).find(input => input.value === focused.value);
      (match || f.search || f.button).focus({ preventScroll: true });
      f.list.scrollTop = top;
    }
  }
  const opened = () => filters.find(f => !f.body.hidden);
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
      const count = chosen[f.key].size;
      one("small", f.button).textContent = count ? "(" + count + ")" : "";
      const quick = one(`[data-open="${f.key}"] small`);
      if (quick) quick.textContent = count || "";
    }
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
    const start = Math.min(initial, Math.max(4, v.base));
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
    one("span", v.more).textContent = (v.start + v.shown) + words.of + v.total;
    // The rest of what this view should show is not on the page yet: ask for it.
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
      one("span", v.tab).textContent = v.total;
      v.panel.hidden = view !== v;
      showPage(v);
    }
    one("p", empty).textContent = emptyWords;
    empty.hidden = view.total > 0;
    const other = views.find(v => v !== view && v.total);
    switchView.hidden = !other;
    switchView.textContent = other ? other.tab.textContent : "";
    const counts = views.map(v => v.tab.textContent).join(" · ");
    const summary = [...chips.children].map(c => c.textContent).join(" · ");
    status.textContent = [summary, counts, !empty.hidden && emptyWords].filter(Boolean).join(" · ");
    one(".tiles-actions p").textContent = counts;
    remember();
  }

  // The selection, the open view and how far each list is open, kept with this history entry.
  function remember() {
    client.save({
      q: query ? query.value : "",
      chosen: Object.fromEntries(Object.entries(chosen).map(([key, map]) => [key, [...map]])),
      view: views.indexOf(view),
      limits: views.map(v => v.shown),
      filtered: filtered,
      y: window.scrollY
    }, selection(), view.kind);
  }

  // Asks the server for the selection's cards and totals, and for the open group's choices with them. The lists start
  // again from their first card. Stale answers never arrive here (the client drops them).
  let filtered = false;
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
    const open = opened();
    const find = open?.search?.value.trim() || "";
    // The open group is constrained by the other groups only. Keep its loaded rows and keyboard focus.
    const group = open && (open !== changed || find) ? open.key : "";
    let answer = null;
    let failed = false;
    try {
      answer = await client.ask({ ...picked, views: views.map(v => v.kind), offset: 0, limit: batch,
        group, find });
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
      switchView.hidden = true;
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
    render();
    return true;
  }

  function drawChips() {
    chips.replaceChildren();
    if (query && query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    for (const f of filters) {
      for (const [id, text] of chosen[f.key]) {
        chip(text, () => {
          chosen[f.key].delete(id);
          const input = all("input[type=checkbox]", f.list).find(node => Number(node.value) === id);
          if (input) input.checked = false;
        });
      }
    }
    active.hidden = !chips.childElementCount;
    client.filterCount(chips.childElementCount);
    countChosen();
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
      status.textContent = v.name + " " + one("span", v.more).textContent;
      remember();
    };
    v.link.addEventListener("click", more);
    v.link.addEventListener("keydown", event => {
      if (event.key === " ") more(event);
    });
  }
  switchView.addEventListener("click", () => select(views.find(v => v !== view)));

  function reset() {
    if (query) query.value = "";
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
      if (!sheet.open) view.tab.focus();
    });
  }

  function expand(key) {
    for (const f of filters) {
      f.body.hidden = f.key !== key;
      f.button.setAttribute("aria-expanded", String(!f.body.hidden));
      if (f.search) f.search.value = "";
      f.list.scrollTop = 0;
      if (!f.body.hidden) loadChoices(f);
    }
  }
  for (const f of filters) {
    f.button.addEventListener("click", () => {
      expand(f.body.hidden ? f.key : "");
      f.button.scrollIntoView({ block: "nearest", behavior: "instant" });
    });
    f.search?.addEventListener("input", () => {
      client.later("find", () => {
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
    if (event.target.type !== "checkbox") return;
    const f = facet(event.target.closest(".tiles-group").dataset.key);
    const id = Number(event.target.value);
    if (event.target.checked) chosen[f.key].set(id, one("span", event.target.closest(".ad-check")).textContent);
    else chosen[f.key].delete(id);
    update(f);
  });
  // Typing waits a moment before it asks; the chip follows the field at once.
  query?.addEventListener("input", () => {
    drawChips();
    refresh(null, true);
  });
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

  // Back from a card's page, or a reload: the selection, the view and the opened rows of this history entry.
  async function restore(saved) {
    if (query) query.value = saved.q || "";
    for (const f of filters) {
      for (const [id, text] of saved.chosen?.[f.key] || []) chosen[f.key].set(Number(id), String(text));
    }
    view = views.find(v => v.kind === saved.view) || views[saved.view] || views[0];
    views.forEach(v => sizeGrid(v));
    drawChips();
    if (saved.filtered || filters.some(f => chosen[f.key].size) || (query && query.value.trim())) {
      if (!await refresh()) return;
    } else {
      render();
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
