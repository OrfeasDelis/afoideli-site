/*
 * The sanitary collection page (docs/design/pages/SANITARY_COLLECTION.md, D-222), after the shared script of the sanitary
 * pages (sanitary.js) and the shared listing client (catalogue-listing.js). The page holds its collection's first batch of
 * products; a tab, an installation, a code, a colour or a sample is asked of the server, over all of the collection's
 * products, and answered with cards already printed for that choice: their samples, photographs, addresses and what
 * their plus saves (inc/sanitary-collection.php).
 *
 * The address holds the choice: #fit=wc or #fit=wc,wc-wall & colour=green, or finish=ceramic:agave & code=…. Each choice
 * is a step of the browser's history. A value the page does not know, or one given twice, is left out.
 */
(() => {
  "use strict";
  const AFD = window.AFD;
  const root = document.querySelector(".sw-collection #browse");
  if (!root || !AFD || !AFD.listing || !AFD.sanware) return;
  const $ = (selector, scope = root) => scope.querySelector(selector);
  const all = (selector, scope = root) => [...scope.querySelectorAll(selector)];
  const ordinary = event => !event.button && !event.ctrlKey && !event.shiftKey && !event.altKey && !event.metaKey;
  const client = AFD.listing(root);
  const batch = Number(root.dataset.batch) || 24;
  const tones = JSON.parse(root.dataset.tones || "{}");
  const grid = $("#product-list");
  const tabs = all("[data-kind]");
  const filters = $("#filters");
  const palette = $("#palette");
  const openFilters = $("#openfilters");
  const openPalette = $("#openpalette");
  const types = filters ? all('[name="fit"]', filters) : [];
  const code = filters && $('[name="code"]', filters);
  const samples = palette ? all("[data-finish]", palette) : [];
  const more = $(".more");
  const trouble = $(".trouble");
  const status = $("[role=status]");
  const idOf = element => Number(element.dataset.id);
  const nameOf = element => element.getAttribute("aria-label") || element.parentElement.textContent.trim();

  // ------------------------------------------------------------------------------------------------- the selection
  const none = () => ({ kind: "", types: [], tone: "", finish: "", code: "" });
  let chosen = none();
  const isChosen = () => Boolean(chosen.kind || chosen.types.length || chosen.tone || chosen.finish || chosen.code);
  const tabOf = kind => tabs.find(tab => tab.dataset.kind === kind);
  const sampleOf = key => samples.find(sample => sample.dataset.finish === key);
  const under = (kind, type) => !kind || type.startsWith(kind + "-");

  // What the server is asked. A colour gives way to an exact sample; an installation is narrower than its tab.
  function query(state, finish = true) {
    const tab = state.kind && tabOf(state.kind);
    return {
      fit: state.types.length ? types.filter(type => state.types.includes(type.value)).map(idOf) : tab ? [idOf(tab)] : [],
      finish: finish && state.finish ? [idOf(sampleOf(state.finish))] : [],
      tone: finish && state.tone ? [tones[state.tone][0]] : [],
      q: state.code,
    };
  }

  function address() {
    const params = new URLSearchParams();
    const fit = [chosen.kind, ...chosen.types].filter(Boolean).join(",");
    if (fit) params.set("fit", fit);
    if (chosen.tone) params.set("colour", chosen.tone);
    if (chosen.finish) params.set("finish", chosen.finish);
    if (chosen.code) params.set("code", chosen.code);
    return params.toString().replace(/%3A/gu, ":").replace(/%2C/gu, ",");
  }

  const ours = hash => /^#(?:fit|colour|finish|code)=/u.test(hash);
  function read() {
    const params = new URLSearchParams(location.hash.slice(1));
    const single = name => (params.getAll(name).length === 1 ? params.get(name) : "");
    const state = none();
    const fit = [...new Set(single("fit").split(","))];
    const kinds = fit.filter(key => key && tabOf(key));
    if (kinds.length === 1) state.kind = kinds[0];
    state.types = types.map(type => type.value).filter(value => fit.includes(value) && under(state.kind, value));
    if (sampleOf(single("finish"))) state.finish = single("finish");
    else if (Object.hasOwn(tones, single("colour"))) state.tone = single("colour");
    if (code) state.code = single("code").trim().slice(0, 80);
    return state;
  }

  // The language's links carry the choice: its keys are the same in both.
  function languages() {
    const tail = isChosen() ? address() : "";
    for (const link of document.querySelectorAll("a.fh-lang, .fb-footer-lang a[lang]")) link.hash = tail;
  }

  // ------------------------------------------------------------------------------------------------- the cards
  const nodes = html => client.nodes(html).filter(node => node.matches("[data-product]"));
  const base = { cards: all("[data-product]", grid), total: Number(root.dataset.total) || 0, offset: Number(root.dataset.offset) || 0 };
  let list = base;
  let turn = 0;

  function saves(cards) {
    if (!AFD.saved || !AFD.saved.store) return;
    for (const card of cards) {
      const button = $(".plus-btn", card);
      if (!button) continue;
      AFD.saved.toggle(button, JSON.parse(card.dataset.save));
      button.hidden = false;
    }
  }

  function keep() {
    try {
      history.replaceState({ ...(history.state || {}), afdSeries: { count: list.cards.length, y: Math.round(scrollY) } }, "");
    } catch { /* Back then shows the first batch. */ }
  }

  function chip(text, remove) {
    const button = document.createElement("button");
    button.type = "button";
    button.setAttribute("aria-label", root.dataset.remove + ": " + text);
    const cross = document.createElement("span");
    cross.setAttribute("aria-hidden", "true");
    cross.textContent = "×";
    button.append(text, cross);
    button.addEventListener("click", () => {
      remove();
      apply();
      (openFilters || openPalette || grid).focus({ preventScroll: true });
    });
    return button;
  }

  // The controls say the selection at once; the cards follow when they arrive.
  function controls() {
    for (const tab of tabs) {
      if (tab.dataset.kind === chosen.kind) tab.setAttribute("aria-current", "true");
      else tab.removeAttribute("aria-current");
      if (tab.dataset.kind === chosen.kind) {
        const row = tab.parentElement;
        row.scrollLeft += tab.getBoundingClientRect().left - row.getBoundingClientRect().left - 22;
      }
    }
    const sample = chosen.finish && sampleOf(chosen.finish);
    for (const button of samples) button.setAttribute("aria-pressed", String(button === sample));
    const unset = palette && $("[data-unset]", palette);
    if (unset) unset.hidden = !sample && !chosen.tone;
    said();
    const chips = types.filter(type => chosen.types.includes(type.value)).map(type => chip(nameOf(type), () => { chosen.types = chosen.types.filter(value => value !== type.value); }));
    if (chosen.code) chips.push(chip(root.dataset.code + " · " + chosen.code, () => { chosen.code = ""; }));
    const number = $("#activecount");
    if (number) {
      number.hidden = !chips.length;
      number.textContent = String(chips.length);
    }
    if (sample) chips.push(chip(nameOf(sample), () => { chosen.finish = ""; }));
    if (chosen.tone) chips.push(chip(tones[chosen.tone][1], () => { chosen.tone = ""; }));
    $(".applied > div").replaceChildren(...chips);
    $(".applied").hidden = !chips.length;
    languages();
  }

  function draw() {
    if (list.cards.length !== grid.children.length || list.cards.some((card, at) => grid.children[at] !== card)) grid.replaceChildren(...list.cards);
    saves(list.cards);
    const count = list.total + " " + (list.total === 1 ? root.dataset.one : root.dataset.many);
    $("[data-count]").textContent = count;
    $("#nothing").hidden = list.total > 0;
    if (more) more.hidden = list.offset + list.cards.length >= list.total;
    return count;
  }

  // The next cards of a list, up to `count` of them, a bounded batch at a time.
  async function extend(target, count, mine) {
    const asked = target === base ? {} : query(chosen);
    while (target.cards.length < count && target.offset + target.cards.length < target.total) {
      const answer = await client.ask({ ...asked, views: "product", offset: target.offset + target.cards.length, limit: Math.min(2 * batch, count - target.cards.length) });
      if (!answer || mine !== turn) return false;
      const cards = nodes(answer.views.product.html);
      if (!cards.length) throw new Error("empty batch");
      target.cards.push(...cards);
    }
    return true;
  }

  // Draws the page for the selection. A later one replaces it, an answer that comes after is dropped.
  async function show(count = batch, announce = true) {
    const mine = ++turn;
    controls();
    trouble.hidden = true;
    grid.setAttribute("aria-busy", "true");
    try {
      let next = base;
      if (isChosen()) {
        const answer = await client.ask({ ...query(chosen), views: "product", limit: Math.min(2 * batch, count) });
        if (!answer || mine !== turn) return;
        next = { cards: nodes(answer.views.product.html), total: Number(answer.totals.product) || 0, offset: 0 };
      }
      if (!(await extend(next, count, mine))) return;
      list = next;
      const text = draw();
      if (announce) status.textContent = text;
      if (palette && !palette.hidden) possible();
    } catch {
      if (mine !== turn) return;
      trouble.hidden = false;
      status.textContent = trouble.textContent.trim();
      if (palette) for (const button of samples) button.disabled = false;
    } finally {
      if (mine === turn) grid.removeAttribute("aria-busy");
    }
  }

  // A choice of the visitor's: a new step of the history, then the cards.
  function apply() {
    const url = new URL(location.href);
    url.hash = isChosen() ? address() : "";
    const target = url.hash ? url.href : url.href.replace(/#$/u, "");
    if (target !== location.href) {
      keep();
      const { afdSeries, ...state } = history.state || {};
      history.pushState(state, "", target);
    }
    return show();
  }

  // ------------------------------------------------------------------------------------------------- the panels
  const panels = [[openFilters, filters], [openPalette, palette]].filter(([button, panel]) => button && panel);
  function open(panel) {
    for (const [button, other] of panels) {
      other.hidden = other !== panel;
      button.setAttribute("aria-expanded", String(other === panel));
    }
    if (!panel) return;
    if (panel === filters) {
      for (const type of types) {
        type.checked = chosen.types.includes(type.value);
        type.parentElement.hidden = !under(chosen.kind, type.value);
      }
      const group = $(".type", filters);
      if (group) group.hidden = !types.some(type => !type.parentElement.hidden);
      code.value = chosen.code;
      draft();
    } else possible();
    const top = root.getBoundingClientRect().top;
    if (Math.abs(top) > 10) root.scrollIntoView({ block: "start", behavior: AFD.sanware.reduce.matches ? "instant" : "smooth" });
  }
  for (const [button, panel] of panels) button.addEventListener("click", () => open(panel.hidden ? panel : null));
  root.addEventListener("keydown", event => {
    const at = event.key === "Escape" && panels.find(([, panel]) => !panel.hidden);
    if (!at) return;
    open(null);
    at[0].focus();
  });

  // How many products the filters would show, before they are applied.
  const marked = () => ({ ...chosen, types: types.filter(type => type.checked).map(type => type.value), code: code.value.trim() });
  async function draft() {
    try {
      const answer = await client.ask(query(marked()), "draft");
      if (answer) $(".total", filters).textContent = "(" + answer.totals.product + ")";
    } catch {
      $(".total", filters).textContent = "";
    }
  }
  if (filters) {
    filters.addEventListener("input", () => client.later("draft", draft, 200));
    filters.addEventListener("reset", event => {
      event.preventDefault();
      for (const type of types) type.checked = false;
      code.value = "";
      draft();
    });
    filters.addEventListener("submit", event => {
      event.preventDefault();
      chosen = marked();
      open(null);
      apply();
      openFilters.focus({ preventScroll: true });
    });
  }

  // The samples the tab, the installations and the code leave possible; asked only while the palette is open.
  async function possible() {
    const asked = query(chosen, false);
    let held = null;
    if (asked.fit.length || asked.q) {
      try {
        const answer = await client.ask({ ...asked, group: "finish" }, "palette");
        if (!answer) return;
        const choices = answer.group.choices.filter(choice => choice.n > 0);
        // No finish at all is no answer (a preview on SQLite cannot group them): the samples stay open.
        if (choices.length) held = new Set(choices.map(choice => Number(choice.id)));
      } catch { /* Every sample then stays open to choose. */ }
    }
    for (const button of samples) button.disabled = held !== null && !held.has(idOf(button)) && button.dataset.finish !== chosen.finish;
  }

  // The name of the sample under the pointer or the focus, else of the chosen one.
  function said(button) {
    if (!palette) return;
    const sample = button || (chosen.finish && sampleOf(chosen.finish));
    $(".p-head span", palette).textContent = sample ? nameOf(sample) : chosen.tone ? tones[chosen.tone][1] : "";
  }
  for (const button of samples) {
    button.addEventListener("pointerenter", () => said(button));
    button.addEventListener("pointerleave", () => said());
    button.addEventListener("focus", () => said(button));
    button.addEventListener("blur", () => said());
    button.addEventListener("click", () => {
      chosen.finish = chosen.finish === button.dataset.finish ? "" : button.dataset.finish;
      chosen.tone = "";
      apply();
    });
  }
  if (palette) $("[data-unset]", palette).addEventListener("click", () => {
    chosen.finish = chosen.tone = "";
    apply();
    openPalette.focus({ preventScroll: true });
  });

  // ------------------------------------------------------------------------------------------------- the rest
  for (const tab of tabs) tab.addEventListener("click", event => {
    if (!ordinary(event)) return;
    event.preventDefault();
    chosen.kind = tab.dataset.kind;
    chosen.types = [];
    open(null);
    apply();
  });
  for (const button of all("[data-clear]")) button.addEventListener("click", () => {
    chosen = { ...none(), kind: chosen.kind };
    // A tab with nothing in it is left too.
    if (button.closest("#nothing")) chosen = none();
    open(null);
    apply();
    (openFilters || openPalette || button).focus({ preventScroll: true });
  });
  $("button", trouble).addEventListener("click", () => show());
  if (more) $("a", more).addEventListener("click", async event => {
    if (!ordinary(event)) return;
    event.preventDefault();
    if (grid.hasAttribute("aria-busy")) return;
    const mine = ++turn;
    const target = list;
    const from = target.cards.length;
    grid.setAttribute("aria-busy", "true");
    try {
      if (!(await extend(target, from + batch, mine))) return;
      draw();
      keep();
      $("a", target.cards[from]).focus({ preventScroll: true });
    } catch {
      if (mine === turn) trouble.hidden = false;
    } finally {
      if (mine === turn) grid.removeAttribute("aria-busy");
    }
  });

  // A file is asked for by name, apart from the visitor's own message.
  for (const link of document.querySelectorAll(".sw-collection [data-ask]")) link.addEventListener("click", event => {
    if (ordinary(event) && AFD.enquiry) AFD.enquiry.prefill({ type: "info", context: [], notes: [link.dataset.ask], focus: true });
  });

  // Back from a product: the same choice, as many cards, the same place.
  let waiting = 0;
  addEventListener("scroll", () => {
    clearTimeout(waiting);
    waiting = setTimeout(() => { if (!grid.hasAttribute("aria-busy")) keep(); }, 200);
  }, { passive: true });
  const kept = () => (history.state && history.state.afdSeries) || {};
  addEventListener("popstate", () => {
    clearTimeout(waiting);
    // An anchor of the page (#enquiry) is no choice: the list stays as it is.
    if (location.hash && !ours(location.hash)) return;
    chosen = read();
    open(null);
    show(Math.max(batch, Number(kept().count) || 0));
  });

  chosen = read();
  const entry = performance.getEntriesByType("navigation")[0];
  const back = entry && entry.type === "back_forward" ? kept() : {};
  const count = Math.max(batch, Number(back.count) || 0);
  if (isChosen() || count > batch) {
    show(count, false).then(() => { if (back.y) scrollTo({ top: back.y, behavior: "instant" }); });
  } else {
    controls();
    draw();
  }
})();
