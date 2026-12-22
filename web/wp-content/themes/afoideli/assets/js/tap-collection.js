/*
 * Afoi Deli theme: tap-collection.js, loaded on the tap collection family's pages only, after the theme's own scripts
 * (inc/tap-collection.php, through the filter afoideli_page_scripts). The page is complete without it: the finishes,
 * every product with its finishes and codes, and the files are in the HTML the server sends (views/tap-collection.php).
 *
 * v2 (D-182): the approved proposal's behaviour (docs/design/proposals/tap-collection/proposal.js, pull request #109)
 * on the template's markup, with the theme's own services in place of the prototype's review state:
 *   - the photographs: one at a time, arrows, swipe, keys, the position read aloud, the full-frame viewer;
 *   - the finishes (D-183): a small row of samples at the head of the products; a choice shows every product that has it
 *     in that finish, its photograph where the record holds one, its code, its link (?fin=) and its save;
 *   - the finder: code, type, mounting and spout projection; «Clear»; the first eight of each group and «Show all»; the
 *     choices in the page's address (fin, typ, mnt, prj, cod; D-056) and in the language links;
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
  for (const img of all(".s-view img, .no-product img")) guard(img);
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

  // Keep the responsive candidates and the fallback address on the same picture.
  function showPhoto(img, photo) {
    if (!img || !photo) return;
    const srcset = photo.srcset || "";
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
      enquire([{ id: "choice:" + itemPath(link.href), label: [collection, label].filter(Boolean).join(", "), href: itemPath(link.href) }]);
    });
  }

  // ---------------------------------------------------------------------------------------------- the finder

  const catalogue = one("#products");
  if (catalogue === null) return;
  catalogue.classList.add("no-ready");
  const search = one('.no-search input[name="cod"]');
  const filters = all(".no-search select");
  // The finishes (D-183): a small row of samples at the head of the models; a choice shows every model in that finish.
  const finishRadios = all('.no-finishes input[name="fin"]');
  const metal = () => (finishRadios.find((radio) => radio.checked) || { value: "" }).value;
  const status = one(".no-status");
  const miss = one(".no-miss");
  const clear = one(".no-clear");
  const groups = all(".no-group");
  const clean = (value) => value.toUpperCase().replace(/[\s.+\-/]/gu, "");
  const state = new Map();
  const expanded = new Set();
  // A finish's sample, for the saved list.
  const finishLabels = new Map(finishRadios.map((radio) => [radio.value, radio.closest("label")]));
  for (const node of all(".no-search")) node.hidden = false;

  const groupItems = new Map();
  for (const group of groups) {
    const items = all(".no-card", group);
    const more = one(".no-more", group);
    groupItems.set(group, items);
    for (const item of items) {
      const nameLink = one(".no-product", item);
      const media = one(".no-product img", item);
      const photo = media && {
        src: media.getAttribute("src"), srcset: media.getAttribute("srcset") || "", sizes: media.getAttribute("sizes") || "", alt: media.alt,
        width: media.getAttribute("width"), height: media.getAttribute("height"),
      };
      const options = all(".no-codes li", item).map((row) => ({
        id: row.dataset.finish, name: row.dataset.name, code: text(row),
        photo: row.dataset.photo ? {
          src: row.dataset.photo, srcset: row.dataset.photoSrcset || "", sizes: catalogue.dataset.cardSizes,
          width: row.dataset.width, height: row.dataset.height, alt: row.dataset.alt || "",
        } : null,
      }));
      const save = one('[data-afd="SaveToggle"]', item);
      const base = save ? site().island?.(save) : null;
      const code = one(".no-ref", item);
      state.set(item, { name: text(code || one("h4", item)), title: text(one("h4", item)), nameLink, media, photo, code, shown: item.dataset.shown, save, base, built: item.dataset.built || "", options, chosen: null, match: true });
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
      name: [collection, codes || record.name].filter(Boolean).join(", "), brand,
      sel: [record.title, chosen.name].filter(Boolean).join(", "),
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
      // The one code of the card: the chosen finish's, else the product's own.
      if (rec.code !== null) rec.code.textContent = (rec.chosen && [rec.chosen.code, rec.built].filter(Boolean).join(" + ")) || rec.name;
    }
    group.hidden = !count;
    if (more !== null) {
      more.hidden = count <= 8;
      more.setAttribute("aria-expanded", String(opened));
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
    if (metal()) address.searchParams.set("fin", metal());
    else address.searchParams.delete("fin");
    if (search !== null) {
      const ref = clean(search.value.trim());
      if (ref) address.searchParams.set(search.name, ref);
      else address.searchParams.delete(search.name);
    }
    const target = address.hash ? d.getElementById(decodeURIComponent(address.hash.slice(1))) : null;
    if (target !== null && state.has(target) && target.hidden) address.hash = "products";
    w.history.replaceState(w.history.state, "", address);
    for (const link of d.querySelectorAll(".fh-lang")) {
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
    const chosen = metal();
    const filtered = filters.some((f) => f.value) || !!ref || !!chosen;
    for (const [item, rec] of state) {
      const matches = rec.options.filter((f) => !chosen || f.id === chosen);
      // The code on a finish row can name only the external piece: the built-in part is matched with it.
      const byRef = (f) => clean(f.code + rec.built).includes(ref) || clean(f.code).includes(ref);
      const byName = clean(rec.name).includes(ref) || clean(rec.built).includes(ref);
      rec.match =
        (!chosen || matches.length > 0) &&
        (!ref || byName || matches.some(byRef)) &&
        filters.every((f) => !f.value || item.dataset[f.dataset.filter] === f.value);
      const exact = ref ? matches.filter((f) => clean(f.code) === ref || clean(f.code + rec.built) === ref) : [];
      rec.chosen = chosen && matches.length === 1 ? matches[0] : exact.length === 1 ? exact[0] : null;
    }
    const count = groups.reduce((n, group) => n + drawGroup(group), 0);
    if (miss !== null) miss.hidden = count > 0;
    // Only a visitor's choice is read aloud.
    if (status !== null && filtered) status.textContent = count === 0 ? text(miss) : String(count === 1 ? status.dataset.one : status.dataset.many).replace("%d", String(count));
    else if (status !== null) status.textContent = "";
    if (clear !== null) clear.disabled = !filtered;
    writeURL();
  }

  function restore() {
    const url = new URL(w.location.href);
    for (const f of filters) {
      const value = url.searchParams.get(f.name);
      f.value = Array.from(f.options).some((option) => option.value === value) ? value : "";
    }
    const asked = url.searchParams.get("fin") || "";
    for (const radio of finishRadios) radio.checked = radio.value === (finishRadios.some((r) => r.value === asked) ? asked : "");
    if (search !== null) search.value = url.searchParams.get(search.name) || "";
    expanded.clear();
    const target = d.getElementById(decodeURIComponent(w.location.hash.slice(1)));
    if (state.has(target)) expanded.add(target.closest(".no-group"));
    refresh(false);
  }

  if (clear !== null) {
    clear.addEventListener("click", () => {
      for (const control of filters) control.value = "";
      for (const radio of finishRadios) radio.checked = radio.value === "";
      if (search !== null) search.value = "";
      refresh();
      (search || filters[0])?.focus({ preventScroll: true });
    });
  }
  for (const control of [...filters, ...finishRadios]) control.addEventListener("change", () => refresh());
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
})();
