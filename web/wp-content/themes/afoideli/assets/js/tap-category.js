/*
 * The taps category page (docs/design/pages/TAP_CATEGORY.md), loaded on that family's pages only, after the theme's
 * scripts and the shared listing client (inc/tap-category.php). It is the approved proposal's script,
 * docs/design/proposals/tap-category/proposal.js, on the template's markup (its prefix `tc` written `tcat`), with one
 * change of 16 December 2026 (D-106): the page no longer holds every card. The server sends a bounded batch of each list
 * and answers each selection with the approved rule, over every record of the page: which products match (any chosen
 * maker, any pressed use, the collection, the typed code or finish), which collections hold one and how many, and the
 * counts. This script asks (assets/js/catalogue-listing.js) and draws; it compares nothing itself.
 *
 * What it keeps of the approved script: twelve products, then «Περισσότερα προϊόντα» adds twelve, focus on the first
 * added; a pressed use and a typed code move to Products; «Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.» while
 * Collections shows none; the chips; Escape and Enter close the filters. It holds no word or number of its own but "×"
 * on a chip: the words it repeats are the page's, every choice is the server's stable id, and the saved list is the
 * theme's.
 *
 * Changes, each listed for the owner: «Περισσότερα» is a link to the next page of the list, which this script turns
 * into the design's button; the collection list is fetched when the filters open; the selection, the open view and how
 * far each list was opened are kept in the history entry, so Back returns to them; a request that fails says so and
 * keeps what the page shows.
 */
(() => {
  "use strict";
  const root = document.querySelector(".tcat");
  const AFD = window.AFD;
  if (!root || !AFD || !AFD.listing) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => [...node.querySelectorAll(selector)];
  const client = AFD.listing(root);
  const batch = Number(root.dataset.batch) || 24;
  const failed = root.dataset.failed || "";
  const tabs = all('[role="tab"]');
  const panels = tabs.map(tab => document.getElementById(tab.getAttribute("aria-controls")));
  const uses = all(".tcat-use");
  const every = one("[data-every]");
  const brands = all("[name=maker]");
  const series = one("#series");
  const query = one("#reference");
  const filters = one("#filters");
  const criteria = one("#criteria");
  const active = one(".tcat-active");
  const chips = one(".ad-chiprow");
  const count = one("#count");
  const empty = one("#empty");
  const emptyWords = empty.textContent;
  const unassigned = one("#unassigned");
  const removeWord = one("#clear").dataset.remove || "";
  const pageSize = 12;
  let limit = pageSize;
  let view = 0;
  let filtered = false;
  let revision = 0;
  let refreshing = false;
  let stale = false;

  // The two lists: each with its grid, its cards on the page, its total for the selection and its «Περισσότερα».
  const lists = ["collection", "product"].map((kind, i) => {
    const panel = panels[i];
    const bottom = one(`.tcat-bottom[data-kind="${kind}"]`, panel);
    return {
      kind, panel, bottom, grid: one(".ad-grid", panel), link: one(".ad-btn", bottom), shown: one(".ad-caption", bottom),
      of: bottom.dataset.of || "", cards: [], total: Number(panel.dataset.total) || 0,
      start: Number(panel.dataset.offset) || 0, filling: null
    };
  });
  const [collections, products] = lists;

  const isOn = button => button.getAttribute("aria-pressed") === "true";
  const tabFocus = () => tabs[view].focus();

  // A card as the page holds it. A card that arrived later gets its save toggle from the answer's own list.
  function readCard(node, saves) {
    const save = one(".ad-savebtn", node);
    if (saves && save && AFD.saved) {
      const props = saves[Number(save.dataset.afdI)];
      if (props) AFD.saved.toggle(save, props);
    }
    const img = one(".ad-media img", node);
    if (img && img.complete && !img.naturalWidth) pending(img);
    return { node, link: one("h3 a", node) };
  }
  // The cards of an answer, as elements, with their save toggles.
  function received(html) {
    const parts = client.nodes(html);
    const block = parts.find(node => node.matches("script.tcat-saves"));
    let saves = [];
    try { saves = block ? JSON.parse(block.textContent) : []; } catch { saves = []; }
    return { nodes: parts.filter(node => node.matches("article")), saves };
  }
  for (const list of lists) list.cards = all("article", list.grid).map(node => readCard(node, null));

  // Load a single group at a time, keeping long lists searchable and bounded by the listing route.
  const quick = all("[data-facet]");
  const picks = Object.fromEntries(quick.map(button => [button.dataset.facet, new Map()]));
  const options = one("#tap-options");
  const find = one("input", options);
  const choices = one(".tcat-options", options);
  const next = one("[data-more]", options);
  const none = one("[data-none]", options);
  const warning = one("[data-failed]", options);
  let opened = null;
  let request = 0;

  async function loadOptions(append = false) {
    if (!opened) return;
    const token = ++request;
    const group = opened.dataset.facet;
    const goff = append ? choices.childElementCount : 0;
    choices.setAttribute("aria-busy", "true");
    next.disabled = true;
    warning.hidden = true;
    try {
      const answer = await client.ask({ ...selection(), group, goff, find: find.value.trim() }, "quick");
      if (token !== request || !answer?.group) return;
      const rows = document.createDocumentFragment();
      for (const choice of answer.group.choices) {
        const label = document.createElement("label");
        label.className = "ad-check";
        const box = document.createElement("input");
        box.type = "checkbox";
        box.value = String(choice.id);
        box.checked = picks[group].has(box.value);
        const text = document.createElement("span");
        text.textContent = choice.text;
        if (/^#/u.test(choice.sample || "")) {
          const dot = document.createElement("span");
          dot.className = "ad-dot";
          dot.setAttribute("aria-hidden", "true");
          dot.style.setProperty("--dot", choice.sample);
          text.prepend(dot);
        }
        const number = document.createElement("small");
        number.textContent = choice.n ?? "";
        label.append(box, text, number);
        rows.append(label);
      }
      if (!append) choices.replaceChildren();
      choices.append(rows);
      none.hidden = choices.childElementCount > 0;
      next.hidden = choices.childElementCount >= answer.group.total;
      if (append) choices.children[goff]?.querySelector("input").focus();
    } catch {
      if (token === request) warning.hidden = false;
    } finally {
      if (token === request) {
        next.disabled = false;
        choices.removeAttribute("aria-busy");
      }
    }
  }

  function showOptions(button) {
    ++request;
    opened = button;
    for (const control of quick) control.setAttribute("aria-expanded", String(button === control));
    options.hidden = !button;
    if (!button) return;
    expand(false);
    options.setAttribute("aria-labelledby", button.id);
    find.value = "";
    choices.replaceChildren();
    next.hidden = none.hidden = true;
    loadOptions();
  }
  function closeOptions() {
    const opener = opened;
    showOptions(null);
    opener?.focus();
  }
  for (const button of quick) {
    button.addEventListener("click", () => showOptions(opened === button ? null : button));
  }
  choices.addEventListener("change", event => {
    const box = event.target;
    if (!opened || box.type !== "checkbox") return;
    const picked = picks[opened.dataset.facet];
    if (box.checked) {
      picked.set(box.value, box.nextElementSibling.textContent);
      view = 1;
    } else picked.delete(box.value);
    update();
  });
  find.addEventListener("input", () => {
    const token = ++request;
    next.hidden = true;
    client.later("options", () => { if (token === request) loadOptions(); });
  });
  next.addEventListener("click", () => loadOptions(true));
  one("[data-done]", options).addEventListener("click", closeOptions);
  root.addEventListener("keydown", event => {
    if (opened && (event.key === "Escape" || (event.key === "Enter" && event.target === find))) {
      event.preventDefault();
      closeOptions();
    }
  });

  function selection() {
    return {
      ...Object.fromEntries(Object.entries(picks).map(([key, values]) => [key, [...values.keys()]])),
      use: uses.filter(isOn).map(button => button.dataset.choice),
      maker: brands.filter(box => box.checked).map(box => box.value),
      set: series && series.value ? [series.value] : [],
      q: query ? query.value.trim() : ""
    };
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.type = "button";
    button.textContent = text;
    button.setAttribute("aria-label", removeWord + " " + text);
    button.addEventListener("click", () => {
      showOptions(null);
      remove();
      update();
      tabFocus();
    });
    chips.append(button);
  }
  function drawChips() {
    chips.replaceChildren();
    if (every) every.setAttribute("aria-pressed", String(!uses.some(isOn)));
    for (const button of uses.filter(isOn)) chip(button.innerText.trim(), () => button.setAttribute("aria-pressed", "false"));
    for (const box of brands.filter(box => box.checked)) chip(box.nextElementSibling.textContent, () => { box.checked = false; });
    if (series && series.value) chip(series.selectedOptions[0].textContent, () => { series.value = ""; });
    if (query && query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    for (const button of quick) {
      const picked = picks[button.dataset.facet];
      one("small", button).textContent = picked.size || "";
      for (const [id, label] of picked) chip(label, () => picked.delete(id));
    }
    active.hidden = !chips.childElementCount;
    client.filterCount(chips.childElementCount);
  }

  // How many products show: the limit, never more than the list holds from where it starts.
  const wanted = () => Math.min(products.total - products.start, limit);

  function showProducts(load = true) {
    const want = wanted();
    products.cards.forEach((card, i) => { card.node.hidden = i >= want; });
    products.bottom.hidden = products.total === 0;
    const shown = products.start + Math.min(Math.max(want, 0), products.cards.length);
    products.link.hidden = shown >= products.total;
    products.shown.textContent = shown + " " + products.of + " " + products.total;
    if (load && !refreshing && !stale && want > products.cards.length) {
      if (!products.filling) products.filling = fill(products);
      return products.filling;
    }
  }
  function showCollections() {
    collections.cards.forEach(card => { card.node.hidden = false; });
    const held = collections.start + collections.cards.length;
    collections.bottom.hidden = held >= collections.total;
    collections.shown.textContent = held + " " + collections.of + " " + collections.total;
  }

  // Appends the next batch of a list until it holds what it should show (for the collections: the next batch asked).
  async function fill(list, more = false) {
    const current = revision;
    list.grid.setAttribute("aria-busy", "true");
    let broken = false;
    try {
      while ((list === products ? wanted() > list.cards.length : more) && list.start + list.cards.length < list.total) {
        more = false;
        const answer = await client.ask({ ...selection(), views: list.kind, offset: list.start + list.cards.length, limit: batch }, "more-" + list.kind);
        if (current !== revision) return;
        const part = answer?.views?.[list.kind];
        const { nodes, saves } = received(part?.html || "");
        if (!nodes.length) throw new Error("Empty listing batch");
        for (const node of nodes) {
          node.hidden = list === products;
          list.grid.append(node);
          list.cards.push(readCard(node, saves));
        }
      }
    } catch {
      broken = true;
    }
    if (current !== revision) return;
    list.filling = null;
    list.grid.removeAttribute("aria-busy");
    if (list === products) {
      limit = Math.min(limit, Math.max(pageSize, products.cards.length));
      showProducts(false);
    } else showCollections();
    if (broken) count.textContent = list.shown.textContent = failed;
    remember();
  }

  function render() {
    const total = lists[view].total;
    tabs.forEach((tab, i) => {
      tab.setAttribute("aria-selected", String(view === i));
      tab.tabIndex = view === i ? 0 : -1;
      panels[i].hidden = i !== view;
    });
    showProducts();
    showCollections();
    empty.textContent = emptyWords;
    empty.hidden = products.total > 0;
    unassigned.hidden = view !== 0 || collections.total > 0 || !products.total;
    count.textContent = [
      ...[...chips.children].map(node => node.textContent),
      tabs[view].textContent + " " + total,
      ...(!total ? [(products.total ? unassigned : empty).firstChild.textContent.trim()] : [])
    ].join(" · ");
    remember();
  }

  // Asks the server for the selection's cards and totals; both lists start again from their first card. Stale answers
  // never arrive here (the client drops them).
  async function refresh(typing = false) {
    // Invalidate pending batches and prior searches on input, before the next request goes out.
    const current = ++revision;
    refreshing = true;
    for (const list of lists) {
      list.filling = null;
      list.grid.setAttribute("aria-busy", "true");
    }
    if (typing) {
      client.later("query", () => { if (current === revision) refresh(); });
      return;
    }
    const picked = selection();
    let answer = null;
    let broken = false;
    try {
      answer = await client.ask({ ...picked, views: "collection,product", offset: 0, limit: batch });
    } catch {
      broken = true;
    }
    if (current !== revision || (!answer && !broken)) return false;
    refreshing = false;
    for (const list of lists) list.grid.removeAttribute("aria-busy");
    stale = broken;
    if (broken) {
      empty.textContent = failed;
      empty.hidden = false;
      count.textContent = failed;
      return false;
    }
    filtered = Object.values(picked).some(value => value.length);
    for (const list of lists) {
      const part = answer.views[list.kind];
      const { nodes, saves } = received(part ? part.html : "");
      list.grid.replaceChildren(...nodes);
      list.cards = nodes.map(node => readCard(node, saves));
      list.total = Number(answer.totals[list.kind]) || 0;
      list.start = 0;
    }
    render();
    return true;
  }

  function update(reset = true) {
    if (reset) limit = pageSize;
    drawChips();
    return refresh();
  }

  one("button", unassigned).addEventListener("click", () => {
    tabs[1].click();
    tabFocus();
  });

  // The collection list, fetched once, when the filters first open: every collection of the page, a page at a time.
  let seriesLoaded = null;
  function loadSeries() {
    if (!series || seriesLoaded) return seriesLoaded;
    seriesLoaded = (async () => {
      const options = [];
      let total = Infinity;
      while (options.length < total) {
        const answer = await client.ask({ group: "set", goff: options.length }, "series");
        if (!answer || !answer.group) throw new Error("no list");
        total = answer.group.total;
        if (!answer.group.choices.length) break;
        options.push(...answer.group.choices);
      }
      const chosen = series.value;
      const first = series.options[0];
      series.replaceChildren(first, ...options.map(choice => new Option(choice.text, String(choice.id))));
      series.value = chosen;
    })().catch(() => {
      seriesLoaded = null;
      count.textContent = failed;
    });
    return seriesLoaded;
  }

  function expand(open) {
    filters.setAttribute("aria-expanded", String(open));
    criteria.hidden = !open;
    if (open) {
      showOptions(null);
      loadSeries();
    }
  }
  function apply() {
    expand(false);
    filters.focus();
  }
  function reset() {
    showOptions(null);
    for (const picked of Object.values(picks)) picked.clear();
    for (const button of uses) button.setAttribute("aria-pressed", "false");
    for (const box of brands) box.checked = false;
    if (series) series.value = "";
    if (query) query.value = "";
  }

  tabs.forEach((tab, i) => {
    panels[i].setAttribute("role", "tabpanel");
    panels[i].setAttribute("aria-labelledby", tab.id);
    panels[i].querySelector("h2").classList.add("ad-sr");
    tab.addEventListener("click", () => {
      view = i;
      client.prefer(lists[i].kind);
      render();
    });
    tab.addEventListener("keydown", event => {
      const targets = { ArrowRight: 1 - i, ArrowLeft: 1 - i, Home: 0, End: 1 };
      if (!Object.hasOwn(targets, event.key)) return;
      event.preventDefault();
      tabs[targets[event.key]].click();
      tabFocus();
    });
  });
  for (const button of uses) {
    button.addEventListener("click", () => {
      showOptions(null);
      button.setAttribute("aria-pressed", String(!isOn(button)));
      view = 1;
      update();
    });
  }
  if (every) every.addEventListener("click", () => {
    showOptions(null);
    for (const button of uses) button.setAttribute("aria-pressed", "false");
    update();
  });
  filters.addEventListener("click", () => expand(criteria.hidden));
  criteria.addEventListener("input", event => {
    if (event.target === query) {
      // Typing waits a moment before it asks; the view and the chip follow the field at once.
      if (query.value.trim()) view = 1;
      limit = pageSize;
      drawChips();
      refresh(true);
      return;
    }
    update();
  });
  criteria.addEventListener("keydown", event => {
    if (event.key === "Escape" || (event.key === "Enter" && event.target === query)) {
      event.preventDefault();
      apply();
    }
  });
  one("#apply").addEventListener("click", apply);
  one("#clear").addEventListener("click", () => {
    reset();
    update();
    tabFocus();
  });

  // Wait for the same batch the grid started. Reveal the first added card only if its view is still active.
  for (const list of lists) {
    const more = async event => {
      event.preventDefault();
      if (refreshing || list.filling) return;
      if (stale) return refresh();
      const current = revision;
      const from = list === products ? limit : list.cards.length;
      if (list === products) {
        limit += pageSize;
        await showProducts();
      } else {
        list.filling = fill(list, true);
        await list.filling;
      }
      if (current !== revision || list !== lists[view] || !list.cards[from]) return;
      const first = list.cards[from];
      first.link.focus({ preventScroll: true });
      first.node.scrollIntoView({ block: "nearest", behavior: "instant" });
      count.textContent = list.shown.textContent;
      remember();
    };
    list.link.setAttribute("role", "button");
    list.link.addEventListener("click", more);
    list.link.addEventListener("keydown", event => {
      if (event.key === " ") more(event);
    });
  }

  // A picture that fails to load shows the frame's placeholder with its words.
  function pending(img) {
    const media = img.closest(".ad-media");
    if (!media) return;
    media.classList.add("ad-media--empty");
    media.replaceChildren(one("#pending").content.cloneNode(true));
  }
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  all("img").filter(img => img.complete && !img.naturalWidth).forEach(pending);

  // The selection, the open view and how far each list is open, kept with this history entry.
  function remember() {
    client.save({
      facets: Object.fromEntries(Object.entries(picks).map(([key, values]) => [key, [...values]])),
      uses: uses.filter(isOn).map(button => button.dataset.use),
      makers: brands.filter(box => box.checked).map(box => box.value),
      set: series && series.value ? [series.value, series.selectedOptions[0].textContent] : null,
      q: query ? query.value : "",
      view,
      limit,
      collections: collections.cards.length,
      filtered,
      y: window.scrollY
    }, selection(), lists[view].kind);
  }

  // Back from a card's page, or a reload: the selection, the view and the opened rows of this history entry.
  async function restore(saved, fresh) {
    if (fresh) {
      const selected = saved.chosen;
      saved.view = lists.findIndex(list => list.kind === saved.view);
      saved.uses = uses.filter(button => selected.use?.some(([id]) => id === button.dataset.choice)).map(button => button.dataset.use);
      saved.makers = selected.maker?.map(([id]) => id);
      saved.set = selected.set?.[0];
      saved.facets = selected;
    }
    for (const button of uses) button.setAttribute("aria-pressed", String((saved.uses || []).includes(button.dataset.use)));
    for (const box of brands) box.checked = (saved.makers || []).includes(box.value);
    if (series && Array.isArray(saved.set)) {
      if (![...series.options].some(option => option.value === saved.set[0])) series.append(new Option(String(saved.set[1]), String(saved.set[0])));
      series.value = String(saved.set[0]);
    }
    for (const key of Object.keys(picks)) {
      if (Array.isArray(saved.facets?.[key])) picks[key] = new Map(saved.facets[key]);
    }
    if (query) query.value = saved.q || "";
    view = saved.view === 1 ? 1 : 0;
    drawChips();
    const picked = selection();
    if (saved.filtered || Object.values(picked).some(value => value.length)) {
      if (!await refresh()) return;
    } else {
      render();
    }
    const current = revision;
    limit = Math.max(pageSize, Number(saved.limit) || pageSize);
    while (Number(saved.collections) > collections.cards.length && collections.cards.length + collections.start < collections.total) {
      const before = collections.cards.length;
      collections.filling = fill(collections, true);
      await collections.filling;
      if (current !== revision) return;
      if (collections.cards.length === before) break;
    }
    await showProducts();
    if (saved.y) {
      // Card labels can reflow as the local typeface arrives.
      await document.fonts?.ready;
      await new Promise(resolve => requestAnimationFrame(resolve));
      if (current === revision) window.scrollTo({ top: saved.y, behavior: "instant" });
    }
  }

  root.classList.add("is-ready");
  client.start(["use", "maker", "set", ...Object.keys(picks)], lists.map(list => list.kind), restore, () => {
    drawChips();
    render();
  }, () => { count.textContent = failed; });
  addEventListener("pagehide", remember);
})();
