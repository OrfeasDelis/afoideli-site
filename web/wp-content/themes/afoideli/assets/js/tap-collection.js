/*
 * Afoi Deli theme: tap-collection.js, loaded on the tap collection family's pages only, after the theme's own scripts
 * (inc/tap-collection.php, through the filter afoideli_page_scripts). The page is complete without it: the finishes
 * with the featured model's codes, every model with its facts and its table of finishes and codes, and the files are in
 * the HTML the server sends (views/tap-collection.php).
 *
 * v2 (D-182): the approved proposal's behaviour (docs/design/proposals/tap-collection/proposal.js, pull request #109)
 * on the template's markup, with the theme's own services in place of the prototype's review state:
 *   - the photographs: one at a time, arrows, swipe, keys, the count, the full-frame viewer;
 *   - the finish study: a finish changes the featured model's picture (its own photograph, else the finish's sample),
 *     its external code, its link (?fin=) and «Add to board», which asks the Moodboards selection route (D-160) what the
 *     selection places; «Models in this finish» applies it to the finder;
 *   - the finder: code search, type, mounting, spout projection and finish; «Clear»; the first eight of each group and
 *     «Show all»; the choices in the page's address (fin, typ, mnt, prj, cod; D-056) and in the language links;
 *   - a model's details in a dialog: its finishes, the code of each with the built-in part, a request, a board and a copy;
 *   - requests handed to the theme's band (AFD.enquiry.prefill), saves to its list (AFD.saved.toggle).
 * It reads only what the server sent; every word it writes is read from the page or the site's configuration. Plain
 * script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.nt");
  if (page === null) return;

  const one = (selector, root = page) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const text = (node) => (node === null || node === undefined ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const plainClick = (e) => !e.button && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
  const site = () => w.AFD || {};
  const opening = one(".s-opening");
  const pending = (opening && opening.dataset.pending) || "";
  const brand = page.dataset.brand || "";
  const collectionId = page.dataset.id || "";
  const collection = text(one("h1"));
  const canOpen = typeof d.createElement("dialog").showModal === "function";
  page.classList.add("is-ready");

  /** A picture that fails shows the theme's placeholder in its frame. */
  function guard(img) {
    const frame = img.parentElement;
    if (frame === null) return;
    const message = d.createElement("span");
    message.className = "ad-media__msg";
    message.textContent = pending;
    function update() {
      const failed = img.complete && !img.naturalWidth && !!img.getAttribute("src");
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".s-view img, .no-display img, .no-product img")) guard(img);
  if (site().saved && site().saved.store) for (const save of all('[data-afd="SaveToggle"]')) save.hidden = false;
  for (const overlay of all("dialog")) {
    const close = one("[data-close]", overlay);
    if (close !== null) close.addEventListener("click", () => overlay.close());
    overlay.addEventListener("click", (e) => {
      if (e.target !== overlay) return;
      const rect = overlay.getBoundingClientRect();
      if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) overlay.close();
    });
  }

  /** The address an attached item names: a path of the site, without its final slash, with its query. */
  const itemPath = (href) => {
    const url = new URL(href, w.location.href);
    return url.pathname.replace(/\/$/u, "") + url.search;
  };
  function enquire(context) {
    site().enquiry?.prefill({ type: "info", context, focus: true });
    if (w.location.hash !== "#enquiry") w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
    d.getElementById("enquiry")?.scrollIntoView();
  }

  // Keep the responsive candidates and the fallback address on the same picture. The enlarged views use the original.
  function showPhoto(img, photo, full = false) {
    if (!img || !photo) return;
    const srcset = full ? "" : photo.srcset || "";
    if (img.getAttribute("src") === photo.src && (img.getAttribute("srcset") || "") === srcset) return;
    img.alt = photo.alt || "";
    for (const dimension of ["width", "height"]) {
      if (Number(photo[dimension]) > 0) img.setAttribute(dimension, photo[dimension]);
      else img.removeAttribute(dimension);
    }
    if (srcset) {
      img.sizes = photo.sizes || "";
      img.srcset = srcset;
    } else {
      img.removeAttribute("srcset");
      img.removeAttribute("sizes");
    }
    img.src = photo.src;
  }

  /**
   * «Add to board» (D-182): the Moodboards selection route (D-160) answers what a product's selection places, an exact
   * choice or a visual reference, which the status says; then boards A and B are offered as two buttons in its place.
   */
  function boardAction(button, status, ask) {
    const config = () => (site().config && site().config.moodboards) || null;
    if (!button || !status || !config()) return;
    button.hidden = false;
    let choices = null;
    button.addEventListener("click", async () => {
      const settings = config();
      const store = site().moodboards;
      if (!settings || !store) return;
      const words = settings.words || {};
      status.hidden = false;
      status.replaceChildren(d.createTextNode(words.loading || ""));
      const { product, query } = ask();
      let answer = { found: false };
      try {
        const params = new URLSearchParams({ lang: settings.lang || "", sel: query, v: String(settings.build ?? ""), product });
        const response = await fetch(settings.route + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
        if (response.ok) answer = await response.json();
      } catch {
        answer = { found: false };
      }
      if (!answer.found || !Array.isArray(answer.choices) || !answer.choices.length) {
        status.replaceChildren(d.createTextNode(words.none || ""));
        return;
      }
      choices = answer;
      const note = d.createElement("span");
      note.textContent = answer.exact ? words.exact || "" : words.reference || "";
      const pick = (board) => {
        let placed = 0;
        for (const choice of choices.choices) if (store.add({ entry: choices.entry, choice }, { board })) placed++;
        const name = board === 1 ? "B" : "A";
        const fmt = (key) => String(words[key] || "").replace(/%(?:1\$)?s/u, name);
        status.replaceChildren(d.createTextNode(placed ? fmt(choices.exact ? "added" : "addedReference") : words.full || ""));
        if (placed && settings.board) {
          const view = d.createElement("a");
          view.className = "s-link";
          view.href = settings.board;
          view.textContent = words.view || "";
          status.append(" ", view);
          view.focus();
        }
      };
      const row = d.createElement("span");
      row.className = "no-actions";
      for (const board of [0, 1]) {
        const target = d.createElement("button");
        target.type = "button";
        target.className = "s-link";
        target.textContent = String(words.to || "%s").replace(/%(?:1\$)?s/u, board ? "B" : "A");
        target.addEventListener("click", () => pick(board));
        row.append(target);
      }
      status.replaceChildren(note, row);
      row.querySelector("button")?.focus();
    });
  }

  // ---------------------------------------------------------------------------------------------- the photographs

  const gallery = one(".s-gallery");
  const slides = all(".s-gallery figure");
  const full = one("#s-full");
  if (gallery !== null && slides.length > 0) {
    let current = 0;
    const live = one(".s-live", gallery);
    const plate = one(".s-plate", full);
    gallery.classList.add("is-on");
    const show = (index, announce = true) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.hidden = i !== current;
        const img = one("img", slide);
        if (i === current && img) img.loading = "eager";
      });
      const shown = slides[current];
      for (const counter of all(".s-index", page)) counter.textContent = String(current + 1);
      const caption = text(one(".s-line", shown));
      if (live && announce) live.textContent = caption || one("img", shown)?.alt || "";
      if (full && full.open && plate) {
        const img = one("img", shown)?.cloneNode();
        if (img) {
          img.removeAttribute("srcset");
          img.removeAttribute("sizes");
          img.loading = "eager";
          img.hidden = false;
          plate.replaceChildren(img);
        }
        const line = one(".s-line", full);
        if (line) line.textContent = caption;
      }
    };
    for (const box of [gallery, full]) {
      if (box === null) continue;
      let x = 0;
      let y = 0;
      box.addEventListener("touchstart", (e) => {
        x = e.touches[0].clientX;
        y = e.touches[0].clientY;
      }, { passive: true });
      box.addEventListener("touchend", (e) => {
        const dx = x - e.changedTouches[0].clientX;
        if (slides.length > 1 && Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(y - e.changedTouches[0].clientY)) show(current + (dx > 0 ? 1 : -1));
      }, { passive: true });
      box.addEventListener("click", (e) => {
        const step = e.target instanceof Element ? e.target.closest("[data-step]") : null;
        if (step === null) return;
        show(current + Number(step.dataset.step));
        if (box === gallery) one(`[data-step="${step.dataset.step}"]`, slides[current])?.focus({ preventScroll: true });
      });
      box.addEventListener("keydown", (e) => {
        if (slides.length < 2 || !["ArrowLeft", "ArrowRight"].includes(e.key) || e.altKey || e.ctrlKey || e.metaKey) return;
        e.preventDefault();
        const origin = e.target instanceof Element ? e.target.closest("[data-step]") : null;
        show(current + (e.key === "ArrowRight" ? 1 : -1));
        if (box === gallery) one(origin ? `[data-step="${origin.dataset.step}"]` : ".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    if (canOpen && full !== null) {
      for (const view of all(".s-view[href]", gallery)) {
        view.addEventListener("click", (e) => {
          if (!plainClick(e)) return;
          e.preventDefault();
          full.showModal();
          show(current, false);
        });
      }
      full.addEventListener("close", () => {
        plate?.replaceChildren();
        one(".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    show(0, false);
  }

  for (const link of all("[data-file]")) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      e.preventDefault();
      const label = link.dataset.label || "";
      enquire([{ id: "choice:" + itemPath(link.href), label: [collection, label].filter(Boolean).join(" · "), href: itemPath(link.href) }]);
    });
  }

  // ---------------------------------------------------------------------------------------------- the finish study

  const study = one(".no-stage");
  const studyRadios = all('input[name="no-finish"]');
  const display = one(".no-display");
  const article = one(".no-article");
  const see = one(".no-see");
  let applyFinish = null; // Set by the finder below.
  if (study !== null) {
    study.classList.add("no-ready");
    const current = one(".no-current", study);
    const code = one(".no-code", study);
    const sample = (radio) => ({
      src: one("img", radio.closest("label"))?.getAttribute("src") || "",
      srcset: "",
      alt: radio.dataset.sample || "",
    });
    const paint = (radio) => {
      if (!radio || display === null) return;
      const photo = radio.dataset.photo
        ? { src: radio.dataset.photo, srcset: radio.dataset.photoSrcset || "", sizes: display.dataset.sizes || "", width: radio.dataset.width, height: radio.dataset.height, alt: radio.dataset.alt || "" }
        : null;
      let img = one("img", display);
      const wantSample = photo === null;
      const holder = one(".no-sample", display);
      if (wantSample && holder === null) {
        display.replaceChildren();
        const span = d.createElement("span");
        span.className = "no-sample";
        img = d.createElement("img");
        img.decoding = "async";
        span.append(img);
        display.append(span);
      } else if (!wantSample && holder !== null) {
        display.replaceChildren();
        img = d.createElement("img");
        img.decoding = "async";
        display.append(img);
      }
      if (img) showPhoto(img, photo || sample(radio));
    };
    const choose = (radio) => {
      if (!radio) return;
      paint(radio);
      if (current) current.textContent = radio.closest("label")?.title || "";
      if (code) code.textContent = radio.dataset.code || "";
      if (article && radio.dataset.href) article.href = radio.dataset.href;
      if (see) {
        const url = new URL(see.href, w.location.href);
        url.searchParams.set("fin", radio.value);
        see.href = url.toString();
      }
    };
    for (const radio of studyRadios) radio.addEventListener("change", () => choose(radio));
    if (see) {
      see.addEventListener("click", (e) => {
        if (!plainClick(e) || applyFinish === null) return;
        e.preventDefault();
        const radio = studyRadios.find((input) => input.checked);
        if (radio) applyFinish(radio.value);
        w.history.replaceState(w.history.state, "", w.location.pathname + w.location.search + "#products");
        one("#products")?.scrollIntoView();
        one("#products-title")?.focus?.({ preventScroll: true });
      });
    }
    boardAction(one(".no-board", study), one(".no-board-status", study), () => {
      const radio = studyRadios.find((input) => input.checked);
      return { product: article?.dataset.product || "", query: radio ? "?" + new URLSearchParams({ fin: radio.value }) : "" };
    });
  }

  // ---------------------------------------------------------------------------------------------- the finder

  const catalogue = one("#products");
  if (catalogue === null) return;
  catalogue.classList.add("no-ready");
  const search = one('.no-search input[name="cod"]');
  const filters = all(".no-search select");
  const finishFilter = filters.find((select) => select.dataset.filter === "finish") || null;
  const status = one(".no-head p");
  const clear = one(".no-clear");
  const groups = all(".no-group");
  const clean = (value) => value.toUpperCase().replace(/[\s.+\-/]/gu, "");
  const state = new Map();
  const expanded = new Set();
  // A finish's sample, for the saved list: the study's choice, or its entry in the plain list of finishes.
  const finishLabels = new Map([
    ...studyRadios.map((radio) => [radio.value, radio.closest("label")]),
    ...all(".no-swatches li[data-finish]").map((li) => [li.dataset.finish, li]),
  ]);
  for (const node of all(".no-search")) node.hidden = false;
  const dialog = one("#quick");

  const groupItems = new Map();
  for (const group of groups) {
    const items = all(".no-card", group);
    const more = one(".no-more", group);
    groupItems.set(group, items);
    for (const item of items) {
      const nameLink = one(".no-product", item);
      const builtCode = text(one(".nt-built dd", item));
      const builtLabel = text(one(".nt-built dt", item));
      const media = one(".no-product img", item);
      const photo = media && {
        src: media.getAttribute("src"), srcset: media.getAttribute("srcset") || "", sizes: media.getAttribute("sizes") || "", alt: media.alt,
        width: media.getAttribute("width"), height: media.getAttribute("height"),
      };
      const options = all("tbody tr", item).map((row) => ({
        id: row.dataset.finish, name: text(one("th", row)), code: text(one("td", row)),
        photo: row.dataset.photo ? {
          src: row.dataset.photo, srcset: row.dataset.photoSrcset || "", sizes: catalogue.dataset.cardSizes,
          width: row.dataset.width, height: row.dataset.height, alt: row.dataset.alt || "",
        } : null,
      }));
      const save = one('[data-afd="SaveToggle"]', item);
      const base = save ? site().island?.(save) : null;
      const head = one("h4", item);
      state.set(item, { name: text(one(".no-ref", item)), title: text(head), nameLink, media, photo, shown: item.dataset.shown, save, base, built: builtCode, builtLabel, options, chosen: null, match: true });
      const open = one(".no-open", item);
      if (canOpen && dialog !== null && open !== null && options.length > 0) {
        open.hidden = false;
        // The dialog shows the table and the facts: the disclosure stays for a page without script.
        const details = one("details", item);
        if (details !== null) details.hidden = true;
        open.addEventListener("click", () => openModel(item));
      }
    }
    if (more !== null) {
      more.addEventListener("click", () => {
        const wasOpen = expanded.has(group);
        if (wasOpen) expanded.delete(group);
        else expanded.add(group);
        drawGroup(group);
        if (wasOpen) {
          one("h3", group).scrollIntoView();
          one("li:not([hidden]) .no-product", group)?.focus({ preventScroll: true });
        } else {
          const firstNew = items.filter((item) => state.get(item).match)[8];
          one(".no-product", firstNew)?.focus({ preventScroll: true });
          firstNew?.scrollIntoView({ block: "nearest" });
        }
      });
    }
  }

  // Only an explicit finish or an unambiguous article changes a card's destination and saved identity.
  function carry(record) {
    const { nameLink, save, base, chosen, built, media, photo } = record;
    showPhoto(media, chosen?.photo || photo);
    const url = new URL(nameLink.href, w.location.href);
    url.search = chosen ? new URLSearchParams({ fin: chosen.id }).toString() : "";
    nameLink.href = url.toString();
    const saved = site().saved;
    if (!saved?.store || !base?.item || !save) return;
    if (!chosen) {
      saved.toggle(save, base);
      return;
    }
    const swatch = one("img", finishLabels.get(chosen.id))?.getAttribute("src") || "";
    const codes = [chosen.code, built].filter(Boolean).join(" + ");
    const item = {
      ...base.item, kind: "selection", id: base.item.id + "-" + chosen.id,
      name: [collection, codes || record.name].filter(Boolean).join(" · "), brand,
      sel: [record.title, chosen.name].filter(Boolean).join(" · "),
      href: base.item.href + url.search,
      image: chosen.photo?.src || (record.shown === chosen.name ? base.item.image : swatch),
    };
    saved.toggle(save, { item, swatches: swatch ? [{ name: chosen.name, src: swatch }] : [] });
  }

  function drawGroup(group) {
    const opened = expanded.has(group);
    const more = one(".no-more", group);
    let count = 0;
    for (const item of groupItems.get(group)) {
      const rec = state.get(item);
      if (rec.match) count++;
      item.hidden = !rec.match || (!opened && count > 8);
      if (!item.hidden) carry(rec);
      const match = one(".nt-match", item);
      const plain = one(".nt-default", item);
      if (match !== null) {
        match.hidden = !rec.chosen;
        match.textContent = rec.chosen ? rec.chosen.code : "";
      }
      if (plain !== null) plain.hidden = !!rec.chosen;
    }
    group.hidden = !count;
    const tally = one("h3 span", group);
    if (tally !== null) tally.textContent = count;
    if (more !== null) {
      more.hidden = count <= 8;
      more.setAttribute("aria-expanded", String(opened));
      const shown = one(".nt-show span", more);
      if (shown !== null) shown.textContent = count;
    }
    return count;
  }

  /** The choices in the page's address (short keys, D-056) and in the language links. */
  function writeURL() {
    const address = new URL(w.location.href);
    for (const control of filters) {
      if (control.value) address.searchParams.set(control.name, control.value);
      else address.searchParams.delete(control.name);
    }
    if (search !== null) {
      const ref = clean(search.value.trim());
      if (ref) address.searchParams.set(search.name, ref);
      else address.searchParams.delete(search.name);
    }
    const target = address.hash ? d.getElementById(decodeURIComponent(address.hash.slice(1))) : null;
    if (target !== null && state.has(target) && target.hidden) address.hash = "products";
    w.history.replaceState(w.history.state, "", address);
    for (const link of d.querySelectorAll(".fh-lang, .fb-footer-lang a[lang]")) {
      if (link.getAttribute("aria-current") === "true") continue;
      const other = new URL(link.href, w.location.href);
      other.search = address.search;
      other.hash = address.search ? "products" : "";
      link.href = other.toString();
    }
  }

  function refresh(reset = true) {
    if (reset) expanded.clear();
    const ref = search === null ? "" : clean(search.value.trim());
    const metal = finishFilter !== null ? finishFilter.value : "";
    const filtered = filters.some((f) => f.value) || !!ref;
    for (const [item, rec] of state) {
      const matches = rec.options.filter((f) => !metal || f.id === metal);
      // The code on a finish row can name only the external piece: the built-in part is matched with it.
      const byRef = (f) => clean(f.code + rec.built).includes(ref) || clean(f.code).includes(ref);
      const byName = clean(rec.name).includes(ref) || clean(rec.built).includes(ref);
      rec.match =
        (!metal || matches.length > 0) &&
        (!ref || byName || matches.some(byRef)) &&
        filters.every((f) => !f.value || f === finishFilter || item.dataset[f.dataset.filter] === f.value);
      const exact = ref ? matches.filter((f) => clean(f.code) === ref || clean(f.code + rec.built) === ref) : [];
      rec.chosen = metal && matches.length === 1 ? matches[0] : exact.length === 1 ? exact[0] : null;
    }
    const count = groups.reduce((n, group) => n + drawGroup(group), 0);
    if (status !== null) {
      const tally = one(".no-count", status);
      const miss = one(".no-miss", status);
      if (tally !== null) {
        tally.hidden = count === 0;
        tally.textContent = String(count === 1 ? status.dataset.one : status.dataset.many).replace("%d", String(count));
      }
      if (miss !== null) miss.hidden = count > 0;
    }
    if (clear !== null) clear.hidden = !filtered;
    writeURL();
  }

  applyFinish = (id) => {
    if (finishFilter === null || !Array.from(finishFilter.options).some((option) => option.value === id)) return;
    finishFilter.value = id;
    refresh();
  };

  function restore() {
    const url = new URL(w.location.href);
    for (const f of filters) {
      const value = url.searchParams.get(f.name);
      f.value = Array.from(f.options).some((option) => option.value === value) ? value : "";
    }
    if (search !== null) search.value = url.searchParams.get(search.name) || "";
    expanded.clear();
    const target = d.getElementById(decodeURIComponent(w.location.hash.slice(1)));
    if (state.has(target)) expanded.add(target.closest(".no-group"));
    refresh(false);
  }

  if (clear !== null) {
    clear.addEventListener("click", () => {
      for (const control of filters) control.value = "";
      if (search !== null) search.value = "";
      refresh();
      (search || filters[0])?.focus({ preventScroll: true });
    });
  }
  for (const control of filters) control.addEventListener("change", () => refresh());
  if (search !== null) search.addEventListener("input", () => refresh());
  w.addEventListener("popstate", restore);
  w.addEventListener("pageshow", (e) => {
    if (e.persisted) restore();
  });
  restore();
  // Core binds the server's generic save buttons on DOMContentLoaded. Reapply a deep-linked selection afterwards.
  if (d.readyState === "loading") d.addEventListener("DOMContentLoaded", () => {
    for (const [item, rec] of state) if (rec.chosen && !item.hidden) carry(rec);
  }, { once: true });

  // ---------------------------------------------------------------------------------------------- a model's details

  // The chooser holds only the finishes of this model's own table. Browsing another finish here leaves the filters.
  if (dialog === null || !canOpen) return;
  const variant = one('select[name="variant"]', dialog);
  const modelLink = one(".no-quicklink", dialog);
  const picture = one(".no-pane figure > div", dialog);
  const inPhoto = one(".no-pane figcaption", dialog);
  const meta = one(".no-meta", dialog);
  const [outside, inside] = all(".no-codes > div", dialog);
  const done = one(".no-done", dialog);
  const manual = one(".no-manual", dialog);
  const title = one("#no-title", dialog);
  let current = null;
  let previous = null;
  let line = "";
  let requested = "";
  let following = false;
  let timer;

  function openModel(item) {
    previous = one(".no-open", item);
    current = state.get(item);
    current.item = item;
    const image = one(".no-product img", item);
    if (image !== null) {
      const photo = image.cloneNode();
      photo.removeAttribute("srcset");
      photo.removeAttribute("sizes");
      photo.hidden = false;
      photo.loading = "eager";
      picture.replaceChildren(photo);
      guard(photo);
    } else {
      picture.replaceChildren();
    }
    title.textContent = current.title || current.name;
    modelLink.dataset.product = item.id;
    meta.replaceChildren(...all(".no-spec > div", item).filter((row) => !row.classList.contains("nt-built")).map((row) => row.cloneNode(true)));
    one("dt", outside).textContent = text(one("thead th:last-child", item));
    inside.hidden = !current.built;
    one("dt", inside).textContent = current.builtLabel;
    one("dd", inside).textContent = current.built;
    variant.replaceChildren(...current.options.map((f) => new Option(f.name, f.id)));
    variant.value = (current.chosen || current.options[0]).id;
    showVariant();
    const status = one(".no-board-status", dialog);
    if (status) {
      status.hidden = true;
      status.replaceChildren();
    }
    dialog.showModal();
    dialog.scrollTop = 0;
  }

  function showVariant() {
    const chosen = current.options.find((f) => f.id === variant.value) || current.options[0];
    const url = new URL(current.nameLink.href, w.location.href);
    url.search = new URLSearchParams({ fin: chosen.id }).toString();
    modelLink.href = url.toString();
    const image = one("img", picture);
    showPhoto(image, chosen.photo || current.photo, true);
    if (inPhoto !== null) {
      const shown = chosen.photo ? chosen.name : current.shown;
      inPhoto.hidden = !image || !shown;
      inPhoto.textContent = shown ? (inPhoto.dataset.pattern || "%s").replace("%s", shown) : "";
    }
    one("dd", outside).textContent = chosen.code;
    const codes = [chosen.code, current.built].filter(Boolean).join(" + ");
    requested = [chosen.name, codes].filter(Boolean).join(" · ");
    line = [brand, collection, title.textContent, ...all("div", meta).map((row) => text(row)), requested].filter(Boolean).join(" · ");
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
  }

  variant.addEventListener("change", showVariant);
  dialog.addEventListener("close", () => {
    if (!following && previous !== null) previous.focus({ preventScroll: true });
    following = false;
  });
  one(".no-copy", dialog).addEventListener("click", async () => {
    const copied = line;
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
    try {
      await w.navigator.clipboard.writeText(copied);
      if (copied !== line || !dialog.open) return;
      done.hidden = false;
      timer = setTimeout(() => {
        done.hidden = true;
      }, 2500);
    } catch {
      if (copied !== line || !dialog.open) return;
      manual.hidden = false;
      const field = one("textarea", manual);
      field.value = copied;
      field.focus();
      field.select();
    }
  });
  boardAction(one(".no-board", dialog), one(".no-board-status", dialog), () => ({
    product: modelLink.dataset.product || "",
    query: "?" + new URLSearchParams({ fin: variant.value }),
  }));

  // A request attaches the model's own page with its finish (?fin=), which the server checks against the record
  // (D-054). Keep the exact reference with the enquiry.
  one(".no-ask", dialog).addEventListener("click", (e) => {
    if (!plainClick(e)) return;
    e.preventDefault();
    following = true;
    dialog.close();
    const href = itemPath(modelLink.href).replace(/\?.*$/u, "") + "?fin=" + encodeURIComponent(variant.value);
    enquire([{ id: "choice:" + href, label: [title.textContent, requested].filter(Boolean).join(" · "), href }]);
  });
})();
