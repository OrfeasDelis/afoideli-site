/*
 * The sanitary category and each fixture's page (docs/design/pages/SANITARY_CATEGORY.md, "Rooms first", D-222), after the
 * shared listing client (catalogue-listing.js) and what the sanitary pages share (sanitary.js, which moves the opener).
 *
 * The page holds the first batch of its two lists. This script shows one of them, asks the server for a selection's
 * cards, for the next batch and for the choices of a panel when it is opened, and draws the answers; it compares nothing
 * itself, so a selection reaches every record of the page, loaded or not. It holds no word of its own: they are the
 * page's data attributes and the server's.
 *
 *   Filters   a draft: ticking a choice changes the number on the button and dims what no longer combines; the button
 *             applies it, Escape leaves it.
 *   Palette   one colour family at a time, applied at once.
 *   Address   the client's `#view=…&finish=…&line=…`; the tabs carry the colour, the collection and the maker along.
 *
 * What is open, chosen and loaded is kept with the history entry, so Back returns to the same cards at the same place.
 */
(() => {
  "use strict";
  const root = document.querySelector(".sw-category");
  const AFD = window.AFD;
  if (!root || !AFD || !AFD.listing || !root.dataset.listing) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const client = AFD.listing(root);
  const batch = Number(root.dataset.batch) || 24;
  const words = JSON.parse(root.dataset.words);
  const browse = one("#browse"), form = one("#filters"), palette = one("#palette");
  const openFilters = one("#openfilters"), openPalette = one("#openpalette");
  const query = one("#query"), total = one(".total", form), status = one("#updates");
  const applied = one(".applied"), nothing = one("#nothing"), nothingWords = one("p", nothing).textContent;
  const count = (kind, number) => words[kind][number === 1 ? 0 : 1].replace("%d", number);

  // The chosen values of each group: the server's id of a choice and its words. `finish` is the palette's.
  const chosen = { line: new Map(), set: new Map(), maker: new Map(), finish: new Map() };
  let typed = "";
  const picked = (from = chosen, q = typed) => ({ q, ...Object.fromEntries(Object.entries(from).map(([key, map]) => [key, [...map.keys()]])) });
  const isFiltered = () => Boolean(typed) || Object.values(chosen).some(map => map.size);

  // ---- cards
  const homePath = (() => {
    try { return new URL(String(AFD.config && AFD.config.home || location.origin)).pathname.replace(/\/+$/u, ""); } catch { return ""; }
  })();
  function sitePath(link) {
    const path = link.pathname.startsWith(homePath + "/") ? link.pathname.slice(homePath.length) : link.pathname;
    return (path.replace(/\/$/u, "") || "/") + link.search;
  }
  // The plus saves the piece; with its finish where the piece has exactly one of the chosen colour (D-211). The same ids
  // as the collection's and the product's pages.
  function dress(card) {
    const plus = one(".plus-btn", card);
    if (plus && AFD.saved) {
      const link = one("h3 a", card), image = one(".cover img", card);
      const { id, name, line, finish } = card.dataset;
      const item = { id, kind: "model", name, brand: line, href: finish ? sitePath(link) : sitePath(link).split("?")[0] };
      if (image) item.image = image.src;
      const params = new URL(link.href).searchParams;
      const key = ["fin", "bas", "cab", "tow"].find(name => params.has(name));
      const swatches = [];
      if (key && finish) {
        const partial = key !== "fin";
        item.id += (partial ? "-part-" + key + "-" : "-") + params.get(key);
        item.kind = "selection";
        item.sel = partial ? finish + " · " + (root.dataset.lang === "en" ? "Partial selection" : "Μερική επιλογή") : finish;
        const sample = one(".selected-dots img", card);
        if (sample) {
          item.image = sample.src;
          swatches.push({ name: finish, src: sample.src });
        }
      }
      AFD.saved.toggle(plus, { item, swatches });
      plus.hidden = false;
    }
    for (const image of all("img", card)) if (image.complete && !image.naturalWidth && image.currentSrc) lost(image);
    return card;
  }
  // A photograph that does not come leaves its words, a sample its place.
  function lost(image) {
    const cover = image.closest(".cover");
    if (image.classList.contains("setting") && cover) {
      const note = document.createElement("span");
      note.className = "cover-none";
      note.textContent = root.dataset.pending;
      image.replaceWith(note);
    } else if (image.closest("#browse .dot")) image.closest(".dot").remove();
  }
  root.addEventListener("error", event => { if (event.target instanceof HTMLImageElement) lost(event.target); }, true);

  // ---- the two lists
  const views = all(".list").map(panel => ({
    panel, kind: panel.dataset.kind, button: one(`[data-view=${panel.dataset.kind}]`), grid: one(".catalog", panel),
    more: one(".more", panel), link: one(".more a", panel), cards: all("article", panel).map(dress),
    total: Number(panel.dataset.total) || 0, start: Number(panel.dataset.offset) || 0, filling: null
  }));
  let view = views.find(v => v.kind === root.dataset.open) || views[0];
  // An edit supersedes every request before it.
  let revision = 0;
  let stale = false;

  const left = v => v.total - v.start - v.cards.length;
  // Appends the next cards of a list until it holds `want`. False when the server did not answer.
  function fill(v, want) {
    if (!v.filling) v.filling = (async () => {
      const current = revision;
      v.panel.setAttribute("aria-busy", "true");
      try {
        while (v.cards.length < want && left(v) > 0) {
          const answer = await client.ask({ ...picked(), views: v.kind, offset: v.start + v.cards.length, limit: batch }, "more-" + v.kind);
          if (current !== revision) return false;
          const nodes = client.nodes(answer?.views?.[v.kind]?.html);
          if (!nodes.length) throw new Error("Empty listing batch");
          v.grid.append(...nodes);
          v.cards.push(...nodes.map(dress));
        }
        return true;
      } catch {
        if (current === revision) status.textContent = root.dataset.failed;
        return false;
      } finally {
        if (current === revision) {
          v.filling = null;
          v.panel.removeAttribute("aria-busy");
          v.more.hidden = left(v) <= 0;
        }
      }
    })();
    return v.filling;
  }

  function render() {
    for (const v of views) {
      v.button.setAttribute("aria-pressed", String(v === view));
      v.panel.hidden = v !== view;
      v.more.hidden = left(v) <= 0;
    }
    const words = count(view.kind, view.total);
    one("span", applied).textContent = words;
    one("p", nothing).textContent = stale ? root.dataset.failed : nothingWords;
    nothing.hidden = !stale && view.total > 0;
    status.textContent = stale ? root.dataset.failed : view.total ? words : nothingWords;
    remember();
  }

  function remember() {
    client.save({
      q: typed,
      chosen: Object.fromEntries(Object.entries(chosen).map(([key, map]) => [key, [...map]])),
      view: view.kind,
      limits: Object.fromEntries(views.map(v => [v.kind, v.cards.length])),
      filtered: isFiltered(),
      y: window.scrollY
    }, picked(), view.kind);
  }

  // Asks for the selection's cards and totals, and draws both lists again from their first card.
  async function refresh() {
    const current = ++revision;
    for (const v of views) {
      v.filling = null;
      v.panel.setAttribute("aria-busy", "true");
    }
    let answer = null, failed = false;
    try {
      answer = await client.ask({ ...picked(), views: views.map(v => v.kind), offset: 0, limit: batch });
    } catch {
      failed = true;
    }
    if (current !== revision || (!answer && !failed)) return false;
    stale = failed;
    for (const v of views) {
      v.panel.removeAttribute("aria-busy");
      if (failed) continue;
      v.grid.replaceChildren(...client.nodes(answer.views[v.kind]?.html));
      v.cards = all("article", v.grid).map(dress);
      v.total = Number(answer.totals[v.kind]) || 0;
      v.start = 0;
    }
    render();
    return !failed;
  }

  // ---- what is chosen: the removable chips, the number on Filters, the tabs
  function drawChosen() {
    const chips = one("div", applied);
    chips.replaceChildren();
    const chip = (text, remove) => {
      const button = document.createElement("button"), cross = document.createElement("span");
      button.type = "button";
      button.textContent = text;
      button.setAttribute("aria-label", root.dataset.remove + " " + text);
      cross.textContent = "×";
      cross.setAttribute("aria-hidden", "true");
      button.append(cross);
      button.addEventListener("click", () => {
        remove();
        close();
        update();
        (one("button", chips) || openFilters).focus({ preventScroll: true });
      });
      chips.append(button);
    };
    if (typed) chip(typed, () => { typed = ""; });
    for (const map of Object.values(chosen)) for (const [id, text] of map) chip(text, () => map.delete(id));
    applied.hidden = !chips.childElementCount;
    client.filterCount(chips.childElementCount - chosen.finish.size);
    // A tab opens on its own view and keeps the colour, the collection and the maker; the type belongs to its fixture.
    for (const [index, tab] of all(".looks a").entries()) {
      const carry = new URLSearchParams({ view: index ? "product" : "collection" });
      for (const key of ["set", "maker", "finish"]) if (chosen[key].size) carry.set(key, [...chosen[key].keys()].join(","));
      tab.hash = carry.size > 1 ? carry : "";
    }
    markPalette();
  }
  function update() {
    drawChosen();
    return refresh();
  }

  // ---- the panels
  const panels = [[form, openFilters], [palette, openPalette]].filter(([panel]) => panel);
  function show(panel) {
    for (const [each, button] of panels) {
      each.hidden = each !== panel;
      button.setAttribute("aria-expanded", String(each === panel));
    }
    if (!panel) return;
    // The toolbar comes under the header, so that the panel has the screen.
    const header = document.querySelector("header.header")?.offsetHeight || 0;
    const away = browse.getBoundingClientRect().top - header;
    if (Math.abs(away) > 10) window.scrollBy({ top: away, behavior: matchMedia("(prefers-reduced-motion: reduce)").matches ? "instant" : "smooth" });
  }
  const close = () => show(null);
  for (const [panel, button] of panels) {
    button.addEventListener("click", () => {
      if (!panel.hidden) return close();
      show(panel);
      if (panel === form) startDraft();
      else loadPalette();
    });
  }
  browse.addEventListener("keydown", event => {
    const open = panels.find(([panel]) => !panel.hidden);
    if (event.key !== "Escape" || !open) return;
    event.preventDefault();
    close();
    open[1].focus({ preventScroll: true });
  });

  // ---- the filters: a draft until it is applied
  const groups = all("[data-group]", form).map(node => ({ node, key: node.dataset.group, list: one("div", node), loaded: 0, total: Infinity }));
  let draft = null;
  let drafted = 0;
  function row(group, choice) {
    const label = document.createElement("label"), input = document.createElement("input"), text = document.createElement("span");
    input.type = "checkbox";
    input.name = group.key;
    input.value = String(choice.id);
    input.checked = draft[group.key].has(choice.id);
    text.textContent = choice.text;
    label.append(input, text);
    return label;
  }
  async function loadGroup(group) {
    if (group.loading || group.loaded >= group.total) return;
    group.loading = true;
    try {
      const answer = await client.ask({ group: group.key, goff: group.loaded }, "group-" + group.key);
      if (!answer?.group) return;
      group.list.append(...answer.group.choices.map(choice => row(group, choice)));
      group.loaded += answer.group.choices.length;
      group.total = answer.group.total;
      group.node.classList.toggle("long", group.total > 12);
    } catch {
      status.textContent = root.dataset.failed;
    } finally {
      group.loading = false;
    }
  }
  // A long group's next choices come as its end is reached.
  for (const group of groups) group.list.addEventListener("scroll", () => {
    if (group.list.scrollTop + group.list.clientHeight > group.list.scrollHeight - 200) loadGroup(group).then(() => probe());
  }, { passive: true });

  async function startDraft() {
    draft = Object.fromEntries(Object.entries(chosen).map(([key, map]) => [key, new Map(map)]));
    query.value = typed;
    for (const input of all("input[type=checkbox]", form)) input.checked = draft[input.name].has(Number(input.value));
    probe();
    await Promise.all(groups.filter(group => !group.loaded).map(loadGroup));
    probe();
  }
  // How much the draft would show, and which choices still combine with it.
  async function probe() {
    const current = ++drafted;
    const selection = picked(draft, query.value.trim());
    const shown = selection.q ? "product" : view.kind;
    try {
      await Promise.all((groups.length ? groups : [{ key: "" }]).map(async group => {
        const answer = await client.ask({ ...selection, group: group.key }, "draft-" + group.key);
        if (current !== drafted || !answer) return;
        total.textContent = "(" + answer.totals[shown] + ")";
        if (!group.list || !answer.group || answer.group.total > answer.group.choices.length) return;
        const possible = new Set(answer.group.choices.map(choice => choice.id));
        for (const input of all("input", group.list)) {
          input.disabled = !input.checked && !possible.has(Number(input.value));
          input.parentElement.classList.toggle("off", input.disabled);
        }
      }));
    } catch {
      if (current === drafted) status.textContent = root.dataset.failed;
    }
  }
  form.addEventListener("change", event => {
    if (event.target.type !== "checkbox") return;
    const { name, value, checked, parentElement } = event.target;
    if (checked) draft[name].set(Number(value), parentElement.textContent);
    else draft[name].delete(Number(value));
    probe();
  });
  query.addEventListener("input", () => client.later("draft", probe));
  form.addEventListener("reset", event => {
    event.preventDefault();
    for (const group of groups) draft[group.key].clear();
    for (const input of all("input[type=checkbox]", form)) input.checked = false;
    query.value = "";
    probe();
  });
  form.addEventListener("submit", event => {
    event.preventDefault();
    for (const group of groups) chosen[group.key] = draft[group.key];
    const text = query.value.trim();
    // A name or a code names a piece.
    if (text && text !== typed) view = views.find(v => v.kind === "product");
    typed = text;
    close();
    openFilters.focus({ preventScroll: true });
    update();
  });

  // ---- the palette
  let tones = null;
  const named = palette && one(".p-head span", palette);
  function sampleOf(path) {
    const dot = document.createElement("span");
    dot.className = "dot";
    if (path) {
      const image = new Image(64, 64);
      image.alt = "";
      // The store's narrow width of the sample (inc/pictures.json), and the sample itself where it has none.
      image.src = root.dataset.media + path.replace(/\.([A-Za-z0-9]+)$/u, ".w320.$1");
      image.addEventListener("error", event => {
        if (image.dataset.whole) return;
        event.stopImmediatePropagation();
        image.dataset.whole = "1";
        image.src = root.dataset.media + path;
      });
      dot.append(image);
    }
    return dot;
  }
  async function loadPalette() {
    if (!tones) {
      try {
        const answer = await client.ask({ group: "finish" }, "palette");
        if (!answer?.group) return;
        tones = answer.group.choices.map(choice => {
          const button = document.createElement("button"), text = document.createElement("span");
          button.type = "button";
          button.value = String(choice.id);
          text.textContent = choice.text;
          button.append(sampleOf(choice.sample), text);
          const say = () => { named.textContent = choice.text; };
          for (const type of ["pointerenter", "focus"]) button.addEventListener(type, say);
          for (const type of ["pointerleave", "blur"]) button.addEventListener(type, nameChosen);
          button.addEventListener("click", () => {
            const was = chosen.finish.has(choice.id);
            chosen.finish.clear();
            if (!was) chosen.finish.set(choice.id, choice.text);
            update();
          });
          return button;
        });
        one(".palette-options", palette).replaceChildren(...tones);
      } catch {
        status.textContent = root.dataset.failed;
        return;
      }
    }
    markPalette();
  }
  const nameChosen = () => { named.textContent = [...chosen.finish.values()].join(" / "); };
  // The chosen colour, and the colours nothing under the other filters holds.
  async function markPalette() {
    if (!palette) return;
    nameChosen();
    one("[data-unset]", palette).hidden = !chosen.finish.size;
    if (!tones) return;
    for (const button of tones) button.setAttribute("aria-pressed", String(chosen.finish.has(Number(button.value))));
    if (palette.hidden) return;
    try {
      const answer = await client.ask({ ...picked(), group: "finish" }, "marks");
      if (!answer?.group) return;
      const possible = new Set(answer.group.choices.map(choice => choice.id));
      for (const button of tones) button.disabled = !possible.has(Number(button.value));
    } catch { /* Every colour stays open to choose. */ }
  }
  if (palette) one("[data-unset]", palette).addEventListener("click", () => {
    chosen.finish.clear();
    update();
    openPalette.focus({ preventScroll: true });
  });

  for (const button of all("[data-clear]")) button.addEventListener("click", () => {
    typed = "";
    for (const map of Object.values(chosen)) map.clear();
    close();
    update();
    openFilters.focus({ preventScroll: true });
  });

  // ---- the views. A view chosen here is this page's: another category's preference neither reaches it nor is changed,
  // so the category opens on its collections and a fixture on its products (D-222).
  function apart(run) {
    const key = "afd:catalogue-view";
    let kept = null;
    try { kept = sessionStorage.getItem(key); sessionStorage.removeItem(key); } catch { /* No storage, no preference. */ }
    const result = run();
    try { if (kept === null) sessionStorage.removeItem(key); else sessionStorage.setItem(key, kept); } catch { /* As above. */ }
    return result;
  }
  for (const v of views) {
    v.button.addEventListener("click", () => {
      apart(() => client.prefer(v.kind));
      view = v;
      if (!form.hidden) probe();
      if (stale) refresh();
      else render();
    });
    // The link to the list's next page opens its cards here.
    v.link.setAttribute("role", "button");
    const more = async event => {
      event.preventDefault();
      if (stale) return refresh();
      if (v.filling) return;
      const from = v.cards.length, current = revision;
      const came = await fill(v, from + batch);
      if (!came || current !== revision || !v.cards[from]) return;
      one("h3 a", v.cards[from]).focus({ preventScroll: true });
      remember();
    };
    v.link.addEventListener("click", more);
    v.link.addEventListener("keydown", event => { if (event.key === " ") more(event); });
  }

  // ---- from one fixture to the next: the list, not the opener again, as the visitor was at the list
  const step = "afd:sanitary-step";
  for (const tab of all(".looks a")) tab.addEventListener("click", () => {
    try { sessionStorage.setItem(step, tab.pathname); } catch { /* The page then opens at its top. */ }
  });
  const tabs = one(".looks"), here = one(".looks [aria-current]");
  if (here) tabs.scrollLeft = here.offsetLeft - tabs.offsetLeft - 22;

  // ---- the first picture of the page: as sent, or as an address or the history entry says
  async function restore(saved) {
    typed = String(saved.q || "").trim();
    for (const [key, map] of Object.entries(chosen)) for (const [id, text] of saved.chosen?.[key] || []) map.set(Number(id), String(text));
    view = views.find(v => v.kind === saved.view) || view;
    drawChosen();
    if (isFiltered()) {
      if (!await refresh()) return;
    } else render();
    const current = revision;
    await Promise.all(views.map(v => {
      const want = Number(saved.limits?.[v.kind]) || 0;
      return want > v.cards.length ? fill(v, want) : null;
    }));
    if (saved.y) {
      await document.fonts?.ready;
      await new Promise(resolve => requestAnimationFrame(resolve));
      if (current === revision) window.scrollTo({ top: saved.y, behavior: "instant" });
    }
  }
  const kinds = [view.kind, ...views.map(v => v.kind).filter(kind => kind !== view.kind)];
  const back = !!client.load();
  apart(() => client.start(Object.keys(chosen), kinds, restore, () => { drawChosen(); render(); }, () => { status.textContent = root.dataset.failed; }));
  root.classList.add("ready");
  addEventListener("pagehide", remember);
  try {
    const from = sessionStorage.getItem(step);
    sessionStorage.removeItem(step);
    if (!back && from === location.pathname) window.scrollTo({ top: browse.getBoundingClientRect().top + scrollY - (document.querySelector("header.header")?.offsetHeight || 0), behavior: "instant" });
  } catch { /* It opens at its top. */ }
})();
