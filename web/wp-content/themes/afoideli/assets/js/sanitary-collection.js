/*
 * The sanitary collection page (docs/design/pages/SANITARY_COLLECTION.md), loaded on that family's pages only, after
 * the theme's scripts and the shared listing client (inc/sanitary-collection.php). It is the approved proposal's
 * script, docs/design/proposals/sanitary-collection/proposal.js (#49), on the template's markup, with the change the
 * performance rules make (D-103, D-109): the page holds its collection's first batch of products, and the server
 * answers every selection — an installation, a finish, a code — over all of the collection's products, in the page's
 * order, with the finishes the selection leaves possible. The filter keys travel in the address, while a card
 * carries a unique finish id from the product's own record. A single part of a pair remains explicitly incomplete.
 * Browse other makers and collections through the category link, without extra requests at every selection.
 */
(() => {
  "use strict";
  const page = document.querySelector("main.ic");
  const AFD = window.AFD;
  if (!page || !AFD || !AFD.listing) return;
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => [...root.querySelectorAll(selector)];
  const ordinary = event => !event.button && !event.ctrlKey && !event.shiftKey && !event.altKey && !event.metaKey;
  const client = AFD.listing(page);
  const batch = Number(page.dataset.batch) || 24;
  const shown = Number(page.dataset.shown) || 8;
  const english = page.dataset.lang === "en";
  const missing = english
    ? { bas: "Choose washbasin finish", cab: "Choose cabinet finish", tow: "Choose towel rail finish" }
    : { bas: "Επιλέξτε φινίρισμα νιπτήρα", cab: "Επιλέξτε φινίρισμα επίπλου", tow: "Επιλέξτε φινίρισμα πετσετοκρεμάστρας" };
  const pending = one(".ic-intro").dataset.pending || "";
  // A code's search key, the server's rule: capitals, and nothing but letters and digits.
  const tidy = value => String(value || "").toUpperCase().replace(/[^A-Z0-9]+/g, "");
  const parse = text => {
    try {
      const value = JSON.parse(text || "{}");
      return value && typeof value === "object" ? value : {};
    } catch {
      return {};
    }
  };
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
  const store = AFD.saved && AFD.saved.store ? AFD.saved : null;

  function watchImage(img) {
    const frame = img.parentElement;
    const message = document.createElement("span");
    message.className = "ad-media__msg";
    if (frame.matches(".ic-chip")) message.classList.add("ad-sr");
    message.textContent = pending;
    const update = () => {
      const failed = img.complete && !img.naturalWidth;
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
    };
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".ic-intro img, .ic-info img, .ic-palette img")) watchImage(img);

  // ---------------------------------------------------------------------------------------------------- the gallery
  // A native horizontal scroll area with matching captions, as the proposal draws it.
  if (one(".ic-gallery")) {
    const gallery = one(".ic-gallery");
    const track = one(".ic-track");
    const photos = all(".ic-photo");
    const captions = all("[data-caption]");
    const viewer = one(".ic-viewer");
    const plate = one(".ic-full");
    let slide = 0;
    const show = (index, move = true) => {
      slide = (index + photos.length) % photos.length;
      if (move) track.scrollLeft = track.clientWidth * slide;
      photos.forEach((photo, i) => {
        photo.tabIndex = i === slide ? 0 : -1;
        if (captions[i]) captions[i].hidden = i !== slide;
      });
      const text = captions[slide] ? captions[slide].textContent.trim() : "";
      const subject = one("[data-subject]");
      if (subject) subject.textContent = text;
      for (const status of all(".ic-steps [role=status]")) {
        status.textContent = [slide + 1, photos.length].map(n => String(n).padStart(2, "0")).join(" / ");
        status.setAttribute("aria-label", text + " · " + status.textContent);
      }
      if (viewer && viewer.open) {
        const img = one("img", photos[slide]).cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        img.removeAttribute("srcset");
        img.removeAttribute("sizes");
        img.loading = "eager";
        img.hidden = false;
        img.removeAttribute("fetchpriority");
        plate.replaceChildren(img);
        watchImage(img);
      }
    };
    if (photos.length > 1) {
      for (const steps of all(".ic-steps")) steps.hidden = false;
      for (const step of all("[data-step]")) step.addEventListener("click", () => show(slide + Number(step.dataset.step)));
      track.addEventListener("scroll", () => {
        const i = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        if (slide !== i && !(viewer && viewer.open)) show(i, false);
      }, { passive: true });
      gallery.addEventListener("keydown", event => {
        if (event.ctrlKey || event.metaKey || event.altKey || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
        event.preventDefault();
        show(slide + (event.key === "ArrowRight" ? 1 : -1));
        if (track.contains(event.target)) photos[slide].focus({ preventScroll: true });
        if (event.target.closest("[data-caption]")) one(".ic-steps button").focus({ preventScroll: true });
      });
    }
    if (viewer && typeof viewer.showModal === "function") {
      photos.forEach((photo, i) => {
        photo.setAttribute("aria-haspopup", "dialog");
        photo.addEventListener("click", event => {
          if (!ordinary(event)) return;
          event.preventDefault();
          viewer.showModal();
          show(i);
        });
      });
      one("[data-close]").addEventListener("click", () => viewer.close());
      viewer.addEventListener("click", event => {
        if (event.target !== viewer) return;
        const r = viewer.getBoundingClientRect();
        if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) viewer.close();
      });
      viewer.addEventListener("close", () => {
        plate.replaceChildren();
        photos[slide].focus({ preventScroll: true });
      });
    }
    show(0);
    if (typeof ResizeObserver === "function") new ResizeObserver(() => { track.scrollLeft = slide * track.clientWidth; }).observe(track);
  }

  // ----------------------------------------------------------------------------------------------------- the choices
  const grid = one(".ic-grid");
  const fits = all("[data-choice]").map(button => ({ button, id: Number(button.dataset.choice), key: button.dataset.key || "", browse: button.dataset.browse || "" }));
  const extra = fits.find(f => f.key === "extra");
  const radios = all('[name="finish"]');
  const code = one('[name="code"]');
  const status = one("#range-title [role=status]");
  const more = one("[data-more]");
  const clear = one(".ic-reset");
  const empty = one(".ic-empty");
  const next = one(".ic-next");
  const compare = one("[data-compare]");
  const finishButton = one('[data-toggle="finishes"]');
  let fit = 0;
  let finish = 0;
  let expanded = false;
  let available = null;
  let revision = 0;
  let stale = false;

  const radioOf = id => radios.find(radio => Number(radio.value) === id) || null;
  const finishName = () => {
    const radio = radioOf(finish);
    return radio ? radio.parentElement.lastElementChild.textContent : "";
  };
  const selectedName = () => {
    const radio = radioOf(finish);
    if (!radio) return "";
    return one("p", radio.closest(".ic-group")).textContent + " · " + finishName();
  };
  const selection = () => ({ fit: fit ? [fit] : [], finish: finish ? [finish] : [], q: code.value.trim() });
  const isFiltered = () => Boolean(fit || finish || code.value.trim());

  // ------------------------------------------------------------------------------------------------------- the cards
  function readCard(node) {
    const link = one("h3 a", node);
    const img = one(".ad-media img", node);
    const printed = one("[data-code]", node);
    const card = {
      node, link, img, printed,
      baseCode: printed ? printed.textContent : "",
      contain: Boolean(img && img.parentElement.classList.contains("ad-media--contain")),
      photos: parse(node.dataset.photos),
      refs: parse(node.dataset.refs),
      original: img ? [img.src, Number(img.getAttribute("width")) || 0, Number(img.getAttribute("height")) || 0, img.alt, img.getAttribute("srcset") || ""] : null,
    };
    card.choices = parse(node.dataset.choices);
    card.parts = (node.dataset.parts || "").split(" ").filter(Boolean);
    card.save = one(".ad-savebtn", node);
    card.base = { id: node.dataset.id, kind: "model", name: node.dataset.name || link.textContent,
      brand: page.dataset.brand || "", href: sitePath(link), image: img?.src };
    if (img) {
      watchImage(img);
      // A finish's photograph that fails gives way to the product's own.
      img.addEventListener("error", () => {
        const key = Object.keys(card.photos).find(id => card.photos[id][0] === img.src);
        if (key) {
          delete card.photos[key];
          displayPhoto(card);
        }
      });
    }
    for (const link of all("[data-ask]", node)) link.addEventListener("click", event => ask(event, link, card));
    return card;
  }

  // The finish row is shared across models. Its choice id is never a substitute for the product's finish id.
  function carry(card) {
    const { base, parts, choices, refs } = card;
    let choice = finish;
    if (!choice && code.value.trim()) {
      const hits = Object.keys(refs).filter(key => tidy(refs[key]) === tidy(code.value));
      if (hits.length === 1) choice = Number(hits[0]);
    }
    const radio = radioOf(choice);
    const id = choices[choice];
    const part = radio?.dataset.part;
    const pending = parts.filter(key => key !== part);
    card.selection = null;
    card.link.search = "";
    let swatches = [];
    if (id && radio && parts.includes(part)) {
      const name = radio.parentElement.lastElementChild.textContent;
      const sample = one(".ic-chip img", radio.parentElement);
      if (sample) swatches = [{ name, src: sample.src }];
      const params = new URLSearchParams(pending.length ? { [part]: id, sel: "part" } : { fin: id });
      card.link.search = params.toString();
      card.selection = {
        ...base,
        id: base.id + (pending.length ? "-part-" + part + "-" : "-") + id,
        kind: "selection",
        href: sitePath(card.link),
        sel: [refs[choice] || card.baseCode, name, ...pending.map(key => missing[key])].filter(Boolean).join(" · "),
        image: (!pending.length && card.photos[choice]?.[0]) || sample?.src || base.image,
      };
    }
    if (card.save && store) {
      store.toggle(card.save, { item: card.selection || base, swatches });
      card.save.hidden = false;
    }
    return { choice, radio, prompts: card.selection ? pending.map(key => missing[key]) : [] };
  }

  // The finish's own photograph where the record names one; else the product's own, labelled as a reference.
  function displayPhoto(card) {
    const { img, original, photos, refs, node } = card;
    const { choice, radio, prompts } = carry(card);
    const scene = choice ? photos[String(choice)] : null;
    if (img && original) {
      const [url, width, height, alt, srcset] = scene || original;
      if (img.src !== url) {
        img.removeAttribute("width");
        img.removeAttribute("height");
        if (width && height) Object.assign(img, { width, height });
        // The widths the server printed for this picture (D-121); the card's sizes stay.
        if (srcset) img.srcset = srcset;
        else img.removeAttribute("srcset");
        Object.assign(img, { alt, src: url });
      }
      img.parentElement.classList.toggle("ic-scene", Boolean(scene));
      img.parentElement.classList.toggle("ad-media--contain", !scene && card.contain);
    }
    const match = one(".ic-match", node);
    if (match) {
      match.hidden = !radio;
      match.firstElementChild.textContent = radio ? [radio.parentElement.lastElementChild.textContent, ...prompts].join(" · ") : "";
      one("[data-reference]", match).hidden = Boolean(scene);
    }
    if (card.printed) {
      card.printed.textContent = (choice && refs[String(choice)]) || card.baseCode;
      card.printed.parentElement.hidden = !card.printed.textContent;
    }
  }

  // The page as sent, and the list of a selection when one is made.
  const base = { cards: all(".ic-piece", grid).map(readCard), total: Number(page.dataset.total) || 0, offset: Number(page.dataset.offset) || 0 };
  let results = null;
  const current = () => results || base;

  function draw(list) {
    const nodes = list.cards.map(card => card.node);
    if (nodes.length !== grid.children.length || nodes.some((node, i) => grid.children[i] !== node)) grid.replaceChildren(...nodes);
    const visible = expanded ? list.cards.length : Math.min(shown, list.cards.length);
    list.cards.forEach((card, i) => {
      card.node.hidden = i >= visible;
      if (!card.node.hidden) displayPhoto(card);
      const detail = one("details", card.node);
      if (detail && card.node.hidden) detail.open = false;
      else if (detail && code.value.trim() && one(".ic-refs", detail)) detail.open = true;
    });
    status.textContent = list.total + " " + (list.total === 1 ? status.dataset.one : status.dataset.many);
    clear.hidden = !isFiltered();
    empty.hidden = list.total !== 0;
    grid.hidden = list.total === 0;
    more.hidden = list.total <= shown || (list === base && base.offset > 0);
    more.setAttribute("aria-expanded", String(expanded));
    more.firstElementChild.hidden = expanded;
    more.lastElementChild.hidden = !expanded;
    one("[data-total]", more).textContent = "(" + list.total + ")";
    if (extra) {
      extra.button.hidden = Boolean(fit) && fit !== extra.id;
      extra.button.setAttribute("aria-pressed", String(fit === extra.id));
    }
    if (next) next.hidden = !(list === base && base.offset > 0);
  }

  // The rest of a list, a bounded batch at a time, when «Εμφάνιση όλων» asks for it.
  async function loadRest(list, request) {
    const start = list === base ? base.offset : 0;
    while (start + list.cards.length < list.total && list === current()) {
      const picked = list === base ? { fit: [], finish: [], q: "" } : selection();
      const body = await client.ask({ views: "product", ...picked, offset: start + list.cards.length, limit: 2 * batch }, "more");
      if (!body || request !== revision || list !== current()) return;
      const cards = client.nodes(body.views.product && body.views.product.html).map(readCard);
      if (cards.length === 0) throw new Error("Empty listing batch");
      list.cards.push(...cards);
    }
  }

  // The finishes the selection leaves possible; the chosen one is always there.
  function palette() {
    for (const radio of radios) {
      const id = Number(radio.value);
      radio.checked = id === finish;
      radio.parentElement.hidden = available !== null && !available.has(id) && id !== finish;
    }
    for (const group of all(".ic-group")) group.hidden = !one("label:not([hidden])", group);
    const strip = one(".ic-strip");
    if (strip) {
      // Four samples spread over the first material's finishes, or the chosen one (the proposal's rule).
      strip.replaceChildren();
      const first = one(".ic-group:not([hidden])");
      const pool = first ? all("label:not([hidden]) input", first).map(radio => Number(radio.value)) : [];
      const picks = finish ? [finish] : Array.from({ length: Math.min(4, pool.length) }, (_, i) =>
        pool[Math.round(i * (pool.length - 1) / Math.max(1, Math.min(3, pool.length - 1)))]);
      for (const id of picks) {
        const radio = radioOf(id);
        const chip = radio && one(".ic-chip", radio.parentElement);
        if (!chip) continue;
        const copy = chip.cloneNode(true);
        strip.append(copy);
        const img = one("img", copy);
        if (img) watchImage(img);
      }
      one(".ic-chosen").textContent = finishName();
      finishButton.classList.toggle("ic-active", Boolean(finish));
    }
  }

  // The address that carries the selection to another collection's page or to the other language: keys, not ids.
  function hash() {
    const params = new URLSearchParams();
    const chosen = fits.find(f => f.id === fit);
    if (chosen) params.set("fit", chosen.key);
    const radio = radioOf(finish);
    if (radio) params.set("finish", radio.dataset.key);
    if (code.value.trim()) params.set("code", code.value.trim());
    return params.toString();
  }
  // «Όλα τα είδη υγιεινής»: the chosen fixture's sub-category, else the category.
  const browse = () => {
    const chosen = fits.find(f => f.id === fit);
    return chosen && chosen.browse ? chosen.browse : page.dataset.category;
  };
  function links() {
    compare.href = browse();
    const tail = hash();
    const url = new URL(location.href);
    if (!url.hash || /^#(?:fit|finish|code)=/u.test(url.hash) || url.hash === "#products") {
      url.hash = tail;
      history.replaceState(history.state, "", url);
    }
    for (const link of document.querySelectorAll(".fb-footer-lang a")) {
      const url = new URL(link.href, location.href);
      url.hash = tail;
      link.href = url.href;
    }
  }

  function remember() {
    const chosen = fits.find(f => f.id === fit);
    const radio = radioOf(finish);
    client.save({ fit: chosen ? chosen.key : "", finish: radio ? radio.dataset.key : "", code: code.value, expanded });
  }

  // Draws the page for the selection, asking the server when there is one.
  async function update(typing = false) {
    // Clearing the last filter does not ask the server, but must still supersede its previous response.
    const request = ++revision;
    grid.setAttribute("aria-busy", "true");
    if (typing) {
      client.later("code", () => { if (request === revision) update(); }, 250);
      return;
    }
    for (const f of fits) f.button.setAttribute("aria-pressed", String(f.id === fit));
    if (!isFiltered()) {
      results = null;
      available = null;
    } else {
      const picked = selection();
      let body;
      try {
        body = await client.ask({ views: "product", ...picked, limit: expanded ? 2 * batch : batch, group: "finish" });
      } catch {
        if (request === revision) {
          stale = true;
          status.textContent = page.dataset.failed || "";
          grid.removeAttribute("aria-busy");
        }
        return;
      }
      if (request !== revision || !body) return;
      const choices = body.group && Array.isArray(body.group.choices) ? body.group.choices : [];
      available = choices.length ? new Set(choices.filter(choice => choice.n > 0).map(choice => Number(choice.id))) : null;
      // A finish the installation does not hold is released, as the proposal releases it.
      if (finish && available && !available.has(finish)) {
        finish = 0;
        return update();
      }
      const view = body.views && body.views.product;
      results = { cards: client.nodes(view && view.html).map(readCard), total: Number(body.totals && body.totals.product) || 0 };
    }
    const list = current();
    if (expanded && list.cards.length < list.total) {
      try {
        await loadRest(list, request);
      } catch {
        if (request !== revision) return;
        expanded = false;
        grid.removeAttribute("aria-busy");
        status.textContent = page.dataset.failed || "";
        return;
      }
      if (request !== revision || list !== current()) return;
    }
    stale = false;
    palette();
    draw(list);
    grid.removeAttribute("aria-busy");
    links();
    remember();
  }

  // ------------------------------------------------------------------------------------------------- the two panels
  function changePanel(id, open) {
    const button = one('[data-toggle="' + id + '"]');
    const panel = one("#" + id);
    if (!button || !panel) return;
    panel.hidden = !open;
    button.setAttribute("aria-expanded", String(open));
  }
  function panel(id, open) {
    for (const button of all("[data-toggle]")) changePanel(button.dataset.toggle, open && button.dataset.toggle === id);
    if (open && id === "by-code") code.focus();
    if (open && id === "finishes" && one("#finishes").getBoundingClientRect().top > innerHeight / 2) one("#products").scrollIntoView();
  }
  function closePanel() {
    const button = one('[data-toggle][aria-expanded="true"]');
    if (!button) return;
    panel("", false);
    button.focus({ preventScroll: true });
    const pos = button.getBoundingClientRect();
    if (pos.top < 0 || pos.bottom > innerHeight) one("#products").scrollIntoView();
  }
  for (const button of all("[data-toggle]")) {
    button.addEventListener("click", () => panel(button.dataset.toggle, button.getAttribute("aria-expanded") !== "true"));
  }
  page.addEventListener("keydown", event => {
    if (event.key === "Escape" && !one("dialog[open]") && event.target.closest(".ic-range")) closePanel();
  });

  // ------------------------------------------------------------------------------------------------- the actions
  for (const f of fits) f.button.addEventListener("click", () => {
    fit = fit === f.id ? 0 : f.id;
    code.value = "";
    expanded = false;
    panel("", false);
    update();
    if (f === extra) one("#products").scrollIntoView();
  });
  for (const radio of radios) {
    radio.hidden = false;
    radio.addEventListener("change", () => {
      finish = Number(radio.value);
      expanded = false;
      update();
    });
    radio.addEventListener("click", event => {
      if (event.detail > 0) requestAnimationFrame(closePanel);
    });
    radio.addEventListener("keydown", event => {
      if (event.key === "Enter") closePanel();
    });
  }
  const clearFinish = one("[data-clear-finish]");
  if (clearFinish) clearFinish.addEventListener("click", () => {
    finish = 0;
    update();
    closePanel();
  });
  code.addEventListener("input", () => {
    expanded = false;
    update(true);
  });
  clear.addEventListener("click", () => {
    fit = finish = 0;
    code.value = "";
    expanded = false;
    panel("", false);
    update();
    (finishButton || more).focus({ preventScroll: true });
  });
  more.addEventListener("click", async () => {
    if (grid.hasAttribute("aria-busy")) return;
    if (stale) return update();
    const request = revision;
    grid.setAttribute("aria-busy", "true");
    expanded = more.getAttribute("aria-expanded") !== "true";
    const list = current();
    if (expanded && list.cards.length < list.total) {
      try {
        await loadRest(list, request);
      } catch {
        if (request !== revision) return;
        expanded = false;
        grid.removeAttribute("aria-busy");
        status.textContent = page.dataset.failed || "";
        return;
      }
      if (request !== revision || list !== current()) return;
    }
    draw(list);
    grid.removeAttribute("aria-busy");
    remember();
    if (expanded) {
      const target = list.cards[shown];
      if (target) {
        one("h3 a", target.node).focus({ preventScroll: true });
        target.node.scrollIntoView({ block: "nearest", behavior: "instant" });
      }
    } else {
      one("#products").scrollIntoView();
      (finishButton || more).focus({ preventScroll: true });
    }
  });
  // ------------------------------------------------------------------------------------------------- the enquiry
  // Attach a specific item or file only after an explicit request. Preserve the visitor's message.
  function exactCode(card) {
    const tokens = [];
    const add = text => {
      for (const token of String(text || "").split(/[^A-Za-z0-9.-]+/)) if (/^[A-Z0-9][A-Z0-9.-]{2,}$/.test(token) && !tokens.includes(token)) tokens.push(token);
    };
    add(card.printed && card.printed.textContent);
    for (const dd of all(".ic-refs dd", card.node)) add(dd.textContent);
    const query = tidy(code.value);
    if (query) {
      const exact = tokens.find(token => tidy(token) === query);
      if (exact) return exact;
      const near = tokens.filter(token => tidy(token).includes(query));
      if (near.length === 1) return near[0];
    }
    if (finish && card.refs[String(finish)]) return card.refs[String(finish)];
    return tokens.length === 1 ? tokens[0] : "";
  }
  function ask(event, link, card) {
    if (!ordinary(event)) return;
    const product = card ? card.link : null;
    const named = link.hasAttribute("data-catalogue") ? document.getElementById(link.dataset.catalogue) : null;
    const file = named ? named.textContent.trim() : link.hasAttribute("data-file") ? link.textContent.replace(/\s+/g, " ").trim() : "";
    const href = card?.selection?.href || (product ? sitePath(product) : "");
    const finish = card?.selection?.sel || [card && exactCode(card), selectedName()].filter(Boolean).join(" · ");
    const label = product ? [product.textContent, finish].filter(Boolean).join(" · ") : "";
    const detail = finish && !href.includes("?") ? label : "";
    const context = product ? [{ id: "choice:" + href, label, href, detail }] : [];
    AFD.enquiry?.prefill({ type: "info", context, notes: [file, product ? "" : finish], focus: true });
  }
  for (const link of all(".ic-info [data-ask]")) link.addEventListener("click", event => ask(event, link, null));

  // ------------------------------------------------------------------------------------------------- the start
  for (const element of all(".ic-mounts, [data-clear-finish], .ic-picks, .ic-search")) element.hidden = false;
  if (next && base.offset === 0) next.hidden = true;
  page.classList.add("ic-ready");

  // The selection this history entry kept, else the one the address carries from another page.
  function restore() {
    const saved = client.load();
    const params = new URLSearchParams(location.hash.slice(1));
    const state = saved || { fit: params.get("fit") || "", finish: params.get("finish") || "", code: params.get("code") || "", expanded: false };
    const chosen = fits.find(f => f.key === state.fit);
    fit = chosen ? chosen.id : 0;
    const radio = radios.find(r => r.dataset.key === state.finish);
    finish = radio ? Number(radio.value) : 0;
    code.value = state.code || "";
    expanded = Boolean(state.expanded) || base.offset > 0;
    panel("by-code", Boolean(code.value));
    update();
  }
  restore();
  window.addEventListener("pageshow", event => {
    if (event.persisted) restore();
  });
})();
