/*
 * «Add to board» on the product pages (D-160, the owner's brief of 19 December 2026, section 5, point 4): the current
 * choice of a tile product sheet, a tile collection's chosen article, a tap product or a sanitary product, placed on
 * board A or B of the visitor's Moodboards (assets/js/moodboards-store.js), beside the page's own Save and Request
 * actions; and from each collection's card on a maker's page (D-165), its index entry's default choice. Loaded on
 * those families' pages after the store; nothing in their own files changes.
 *
 * The current choice is the one the page's address writes (D-126: the picture, its sources, the link, the saved item
 * and the enquiry agree on it): `?cod=`, `?fin=`, or one key per part. The server reads it against the product's record
 * (GET /wp-json/afd/v1/moodboards/selection) and answers the index's choices: an exact configuration, the parts of one
 * product (one layer each, one configuration together when every part is chosen, D-162), or a visual reference, which
 * the action says before anything is added. Nothing about a board is sent: the request names the product and the
 * page's selection only. Without script the action is absent.
 */
(() => {
  "use strict";
  const w = window;
  const d = document;
  const AFD = w.AFD;
  const config = AFD && AFD.config && AFD.config.moodboards;
  if (!AFD || !AFD.moodboards || !config) return;
  const words = config.words;
  const fmt = (key, ...values) => {
    let i = 0;
    return String(words[key] ?? key).replace(/%(\d)\$s/gu, (_, n) => String(values[Number(n) - 1] ?? "")).replace(/%s/gu, () => String(values[i++] ?? ""));
  };
  const h = (tag, attrs = {}, ...children) => {
    const el = d.createElement(tag);
    for (const [key, value] of Object.entries(attrs)) {
      if (value === null || value === undefined || value === false) continue;
      if (key.startsWith("on")) el.addEventListener(key.slice(2), value);
      else if (key === "class") el.className = value;
      else if (key === "text") el.textContent = value;
      else el.setAttribute(key, value === true ? "" : String(value));
    }
    for (const child of children.flat()) if (child) el.append(child.nodeType ? child : d.createTextNode(String(child)));
    return el;
  };

  /**
   * The page's current choice where its address does not write it yet (the finish a page opens on): the address's own
   * when it holds the key, else the checked option, written as the page would write it.
   */
  function checked(key) {
    const own = new URLSearchParams(w.location.search);
    if (own.has(key)) return w.location.search;
    const radio = d.querySelector(`input[type=radio][name="${key}"]:checked`);
    return radio ? `?${new URLSearchParams({ [key]: radio.value })}` : "";
  }
  /** A product of parts: each part's checked option under its key, in the page's order; `sel=part` when some are not. */
  function parts() {
    const sections = [...d.querySelectorAll("[data-key]")].filter((section) => section.querySelector("input[type=radio]"));
    if (!sections.length) return checked("fin");
    const params = new URLSearchParams();
    for (const section of sections) {
      const radio = section.querySelector("input[type=radio]:checked");
      if (radio) params.set(section.dataset.key || "fin", radio.value);
    }
    if (params.size && params.size < sections.length) params.set("sel", "part");
    return params.size ? `?${params}` : "";
  }

  /** Where each family keeps its actions, and what names its product (or, for a tile collection, the collection). */
  const families = [
    { actions: ".ps-actions", product: () => d.querySelector(".ps-wrap[data-product]")?.dataset.product, query: () => new URL(d.querySelector(".ps-request")?.href || w.location.href).search || w.location.search },
    { actions: ".tp-actions", product: () => d.querySelector(".tp-wrap[data-model-id]")?.dataset.modelId, query: () => checked("fin") },
    { actions: ".sp-actions", product: () => d.querySelector("main[data-id]")?.dataset.id, query: parts },
    // The tile picker (D-221) keeps its selection's query on #range: a tile's or a decor's article, or a decor's finish.
    { actions: ".pk-tools", collection: () => d.querySelector("#range").dataset.collection, product: () => d.querySelector("#range").dataset.product, query: () => d.querySelector("#range").dataset.query },
    { actions: ".tc-tools", collection: () => d.querySelector("#range[data-collection]")?.dataset.collection, query: () => w.location.search },
  ];

  function attach(family, host) {
    const toggle = h("button", { type: "button", class: "ad-btn ad-btn--secondary mb-add", "aria-expanded": "false" }, h("span", { text: words.add }));
    const label = () => {
      const name = typeof family.name === "function" ? family.name() : family.name;
      if (name) toggle.setAttribute("aria-label", `${words.add} · ${name}`);
      // Below the rooms' introduction the action names the room it adds: a card's own name is beside it already.
      if (name && family.named) toggle.firstChild.textContent = `${words.add} · ${name}`;
    };
    label();
    const note = h("p", { class: "mb-add-note type-body-sm", hidden: true });
    const boardsRow = h("div", { class: "mb-add-boards", role: "group", "aria-label": words.add, hidden: true });
    const status = h("p", { class: "mb-add-status type-body-sm", role: "status", "aria-live": "polite" });
    const view = h("a", { class: "ad-link mb-add-view", href: config.board, hidden: true, text: words.view });
    const panel = h("div", { class: "mb-add-panel", hidden: true }, note, boardsRow, status, view);
    let answer = null;
    let asked = "";

    const ask = async () => {
      const query = family.query() || "";
      const params = new URLSearchParams({ lang: config.lang, sel: query, v: String(config.build) });
      if (family.product) params.set("product", family.product() || "");
      if (family.collection) params.set("collection", family.collection() || "");
      if (family.preview) params.set("preview", "1");
      asked = params.toString();
      const response = await fetch(`${config.route}?${params}`, { headers: { Accept: "application/json" }, credentials: "omit" });
      return response.ok ? response.json() : { found: false };
    };

    async function open() {
      toggle.setAttribute("aria-expanded", "true");
      panel.hidden = false;
      view.hidden = true;
      status.textContent = words.loading;
      boardsRow.hidden = true;
      note.hidden = true;
      try {
        answer = await ask();
      } catch {
        answer = { found: false };
      }
      if (!answer.found || !answer.choices || !answer.choices.length) {
        status.textContent = words.none;
        return;
      }
      status.textContent = "";
      // Before anything is added: what kind of choice this is.
      note.textContent = answer.exact ? (answer.parts ? words.whole : words.exact) : answer.parts ? words.partial : words.reference;
      note.hidden = false;
      note.classList.toggle("is-reference", !answer.exact);
      boardsRow.replaceChildren(
        ...[0, 1].map((board) => h("button", { type: "button", class: "ad-btn ad-btn--secondary", onclick: () => add(board), text: fmt("to", board === 1 ? "B" : "A") })),
      );
      boardsRow.hidden = false;
      boardsRow.querySelector("button")?.focus();
    }

    function close() {
      toggle.setAttribute("aria-expanded", "false");
      panel.hidden = true;
    }

    function add(board) {
      if (!answer || !answer.found) return;
      const entry = answer.entry;
      const combo = answer.combo && answer.choices.length > 1 ? { id: AFD.moodboards.uid(), ref: answer.combo, sel: answer.choices.map((c) => [c.component, c.label].filter(Boolean).join(": ")).join(" · "), parts: answer.choices.length } : null;
      let placed = 0;
      for (const choice of answer.choices) {
        if (AFD.moodboards.add({ entry, choice }, { board, combo })) placed++;
      }
      boardsRow.hidden = true;
      if (!placed) {
        status.textContent = words.full;
        return;
      }
      const name = board === 1 ? "B" : "A";
      status.textContent = answer.exact ? fmt("added", name) : fmt("addedReference", name);
      view.hidden = false;
      view.focus();
    }

    toggle.addEventListener("click", () => (toggle.getAttribute("aria-expanded") === "true" ? close() : open()));
    // A new selection on the page is a new choice: the open action asks again.
    host.append(toggle, panel);
    if (family.preview) return { close, label }; // A collection's preview names no selection of the page.
    w.addEventListener("popstate", close);
    const watch = new MutationObserver(() => {
      if (panel.hidden || !asked) return;
      const query = family.query() || "";
      if (!asked.includes(new URLSearchParams({ sel: query }).toString())) close();
    });
    watch.observe(d.querySelector("main") || d.body, { subtree: true, attributes: true, attributeFilter: ["aria-checked", "aria-pressed", "checked", "href"] });
  }

  for (const family of families) {
    for (const host of d.querySelectorAll(family.actions)) attach(family, host);
  }

  // A maker's page (D-165): each collection's card offers its own action, below its link, for the index entry's default
  // choice. The card stays a link for browsing, with no save (D-125): this adds to a board, never to the saved list.
  // Cards the page draws later (a search, a category, «More») get theirs as they arrive.
  const range = d.querySelector(".maker .maker-range");
  if (range && AFD.brand && typeof AFD.brand.entry === "function") {
    const dress = () => {
      for (const card of range.querySelectorAll(":scope > li[data-collection]")) {
        if (card.querySelector(":scope > .mb-add-card")) continue;
        const entry = AFD.brand.entry(card);
        if (!entry || !entry.id) continue;
        const host = h("div", { class: "mb-add-card" });
        card.append(host);
        attach({ collection: () => entry.id, query: () => "", preview: true, name: entry.name }, host);
      }
    };
    dress();
    new MutationObserver(dress).observe(range, { childList: true });
  }
  // The rooms (a maker of one collection has no card): one action below them, for the room shown.
  const stage = d.querySelector(".maker .maker-stage");
  if (stage && stage.querySelector(".maker-slide[data-collection]") && AFD.brand && typeof AFD.brand.entry === "function") {
    const shown = () => AFD.brand.entry(stage.querySelector(".maker-slide[data-collection]:not([hidden])") || stage.querySelector(".maker-slide[data-collection]")) || {};
    const host = h("div", { class: "mb-add-card mb-add-room" });
    // In the introduction's column: the rooms' grid is the locked page's own.
    (d.querySelector(".maker .maker-identity") || stage.parentElement).append(host);
    const room = attach({ collection: () => shown().id || "", query: () => "", preview: true, named: true, name: () => shown().name }, host);
    new MutationObserver(() => {
      room.label();
      room.close();
    }).observe(stage, { subtree: true, attributes: true, attributeFilter: ["hidden"] });
  }
})();
