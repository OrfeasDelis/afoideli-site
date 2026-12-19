/*
 * Afoi Deli theme: tap-collection.js, loaded on the tap collection family's pages only, after the theme's own scripts
 * (inc/tap-collection.php, through the filter afoideli_page_scripts). The page is complete without it: every finish,
 * every model with its facts and its table of finishes and codes is in the HTML the server sends
 * (views/tap-collection.php). This is the approved proposal's script (docs/design/proposals/tap-collection/proposal.js)
 * ported to the template's markup, and adds what the specification (docs/design/pages/TAP_COLLECTION.md) states:
 *   - the photographs: thumbnails, arrows, swipe, count, the full-frame viewer;
 *   - the finishes as a choice that filters the models, kept in step with the finish filter below;
 *   - the finder: type, mounting, spout projection, finish and a code search; «Καθαρισμός»; the first eight of each group
 *     and «Εμφάνιση όλων»; the choices in the page's address and in the language links, with short keys (D-056);
 *   - a model's details in a dialog: its finishes, the code of each with the built-in part, a request and a copy;
 *   - requests handed to the theme's band (AFD.enquiry.prefill): a model in a finish, a file, a question.
 * It reads only what the server sent; it names no record and no word of its own: every word it writes is read from the
 * page. Plain script, no library. Nothing throws when a piece of the page is missing (a record without photographs,
 * finishes, filters, models or files).
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.nt");
  if (page === null) return;

  const one = (selector, root = page) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const text = (node) => (node === null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const plainClick = (e) => !e.button && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
  const site = () => w.AFD || {};
  const intro = one(".nt-intro");
  const pending = (intro && intro.dataset.pending) || "";
  const brand = page.dataset.brand || "";
  const collection = text(one("h1"));
  const dialog = one("#quick");
  const canOpen = typeof d.createElement("dialog").showModal === "function";

  /** A picture that fails shows the theme's placeholder in its frame. */
  function guard(img) {
    const frame = img.parentElement;
    if (frame === null) return;
    const message = d.createElement("span");
    message.className = "ad-media__msg";
    message.textContent = pending;
    function update() {
      const failed = img.complete && !img.naturalWidth;
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".nt-photo img, .nt-disc img, .nt-item img")) guard(img);
  if (site().saved && site().saved.store) {
    for (const save of all('[data-afd="SaveToggle"]')) save.hidden = false;
  }
  for (const overlay of all(".nt-gallery dialog, #quick")) {
    const close = one("[data-close]", overlay);
    if (close !== null) close.addEventListener("click", () => overlay.close());
    overlay.addEventListener("click", (e) => {
      if (e.target !== overlay) return;
      const rect = overlay.getBoundingClientRect();
      if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) overlay.close();
    });
  }

  // ---------------------------------------------------------------------------------------------- the photographs

  // Native snapping keeps swipe available even without the gallery's buttons.
  const gallery = one(".nt-gallery");
  const track = one(".nt-track");
  const photos = all(".nt-photo[href]");
  const thumbs = all("[data-slide]");
  const viewer = one(".nt-viewer");
  const plate = one(".nt-plate");
  if (gallery !== null && track !== null && photos.length > 0) {
    let slide = 0;
    let lastSlide = null;
    let shown = null;
    const show = (index, move = true) => {
      slide = (index + photos.length) % photos.length;
      const current = photos[slide];
      if (move) track.scrollLeft = track.clientWidth * slide;
      photos.forEach((photo, i) => {
        photo.tabIndex = i === slide ? 0 : -1;
        if (thumbs[i]) thumbs[i].setAttribute("aria-current", String(i === slide));
      });
      if (lastSlide !== slide) {
        const caption = current.dataset.caption || "";
        for (const title of all(".nt-subject", gallery)) title.textContent = caption;
        for (const counter of all(".nt-arrows span", gallery)) {
          counter.textContent = [slide + 1, photos.length].map((n) => String(n).padStart(2, "0")).join(" / ");
          const label = thumbs[slide] ? thumbs[slide].getAttribute("aria-label") : "";
          counter.setAttribute("aria-label", (label ? label + " · " : "") + counter.textContent);
        }
        lastSlide = slide;
      }
      if (viewer !== null && plate !== null && viewer.open && shown !== current) {
        const image = one("img", current).cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        image.removeAttribute("srcset");
        image.removeAttribute("sizes");
        image.loading = "eager";
        image.hidden = false;
        plate.replaceChildren(image);
        guard(image);
        shown = current;
      }
    };
    if (photos.length > 1) for (const arrows of all(".nt-arrows, .nt-thumbs", gallery)) arrows.hidden = false;
    for (const button of all("[data-step]", gallery)) button.addEventListener("click", () => show(slide + Number(button.dataset.step)));
    thumbs.forEach((thumb, i) => thumb.addEventListener("click", () => show(i)));
    if (canOpen && viewer !== null) {
      photos.forEach((photo, i) =>
        photo.addEventListener("click", (event) => {
          if (!plainClick(event)) return;
          event.preventDefault();
          viewer.showModal();
          show(i);
        }),
      );
    }
    gallery.addEventListener("keydown", (event) => {
      if (event.altKey || event.metaKey || event.ctrlKey || photos.length < 2) return;
      if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
      event.preventDefault();
      show(slide + (event.key === "ArrowRight" ? 1 : -1));
      if (track.contains(event.target)) photos[slide].focus({ preventScroll: true });
      if (thumbs.includes(event.target)) thumbs[slide].focus({ preventScroll: true });
    });
    track.addEventListener(
      "scroll",
      () => {
        const index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        if (index !== slide && !(viewer && viewer.open)) show(index, false);
      },
      { passive: true },
    );
    if (typeof w.ResizeObserver === "function") new w.ResizeObserver(() => show(slide)).observe(track);
    if (viewer !== null && plate !== null) {
      plate.addEventListener("click", () => viewer.close());
      viewer.addEventListener("close", () => {
        plate.replaceChildren();
        shown = null;
        photos[slide].focus({ preventScroll: true });
      });
    }
    show(0);
  }

  // ---------------------------------------------------------------------------------------------- the request band

  /** The address an attached item names: a path of the site, without its final slash, with its query. */
  const itemPath = (href) => {
    const url = new URL(href, w.location.href);
    return url.pathname.replace(/\/$/u, "") + url.search;
  };

  function enquire(context) {
    site().enquiry?.prefill({ type: "info", context, focus: true });
  }

  for (const link of all("[data-file]")) {
    link.addEventListener("click", (event) => {
      if (!plainClick(event)) return;
      event.preventDefault();
      const label = link.dataset.label || "";
      enquire([
        { id: "choice:" + itemPath(link.href), label: [collection, label].filter(Boolean).join(" · "), href: itemPath(link.href) },
      ]);
      w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
      const band = d.getElementById("enquiry");
      if (band !== null) band.scrollIntoView();
    });
  }

  // ---------------------------------------------------------------------------------------------- the finder

  const catalogue = one("#products");
  if (catalogue === null) {
    page.classList.add("nt-ready");
    return;
  }
  const search = one(".nt-search input");
  const filters = all(".nt-filters select");
  const finishFilter = filters.find((select) => select.dataset.filter === "finish") || null;
  const radios = all(".nt-metals input");
  const labels = new Map(radios.map((r) => [r.value, r.parentElement]));
  const status = one(".nt-state p");
  const clear = one(".nt-clear");
  const groups = all(".nt-group");
  const metalLine = one(".nt-metal");
  const clean = (value) => value.toUpperCase().replace(/[\s.+\-/]/gu, "");
  const state = new Map();
  const expanded = new Set();
  let metal = "";
  const readName = (label) => text(one(".nt-alias", label));
  const currentLabel = () => {
    if (metalLine !== null) metalLine.textContent = metal ? readName(labels.get(metal)) : "";
  };

  for (const radio of radios) {
    const label = radio.parentElement;
    label.hidden = radio.hidden = false;
    const alias = one(".nt-alias", label);
    if (alias !== null) alias.classList.add("ad-sr");
    label.addEventListener("pointerenter", (event) => {
      if (event.pointerType === "mouse" && metalLine !== null) metalLine.textContent = readName(label);
    });
    label.addEventListener("pointerleave", currentLabel);
    radio.addEventListener("change", () => {
      metal = radio.value;
      if (finishFilter !== null) finishFilter.value = metal;
      refresh();
    });
  }
  // Without radios (no model lists a finish) the finishes stand as a list of names under their pictures.
  if (radios.length === 0) for (const alias of all(".nt-metals .nt-alias")) alias.classList.remove("ad-sr");
  for (const node of all(".nt-search, .nt-filters")) node.hidden = false;
  page.classList.add("nt-ready");

  const groupItems = new Map();
  for (const group of groups) {
    const items = all(".nt-item", group);
    const more = one(".nt-more", group);
    groupItems.set(group, items);
    for (const item of items) {
      const nameLink = one("h4 a", item);
      const builtNode = one(".nt-built", item);
      const builtCode = text(one(".nt-built span", item));
      const builtLabel = builtNode === null ? "" : text(builtNode).replace(builtCode, "").trim();
      const media = one(".ad-card__media img", item);
      const photo = media && {
        src: media.src, srcset: media.srcset, sizes: media.sizes, alt: media.alt,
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
      state.set(item, { name: text(nameLink), nameLink, media, photo, shown: item.dataset.shown, save, base, built: builtCode, builtLabel, options, chosen: null, match: true });
      const quick = one(".nt-quick", item);
      if (canOpen && dialog !== null && quick !== null && options.length > 0) {
        quick.hidden = false;
        const details = one("details", item);
        if (details !== null) details.hidden = true;
        quick.addEventListener("click", () => openModel(item));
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
          const first = one("li:not([hidden]) h4 a", group);
          if (first !== null) first.focus({ preventScroll: true });
        } else {
          const firstNew = items.filter((item) => state.get(item).match)[8];
          const link = one("h4 a", firstNew);
          if (link !== null) link.focus({ preventScroll: true });
          if (firstNew) firstNew.scrollIntoView({ block: "nearest" });
        }
      });
    }
  }

  // Keep the responsive candidates and the fallback URL on the same finish. Quick view uses the original.
  function showPhoto(img, photo, full = false) {
    if (!img || !photo) return;
    const srcset = full ? "" : photo.srcset;
    if (img.src === photo.src && img.srcset === srcset) return;
    img.alt = photo.alt;
    for (const dimension of ["width", "height"]) {
      if (Number(photo[dimension]) > 0) img.setAttribute(dimension, photo[dimension]);
      else img.removeAttribute(dimension);
    }
    if (srcset) {
      img.sizes = photo.sizes;
      img.srcset = srcset;
    } else {
      img.removeAttribute("srcset");
      img.removeAttribute("sizes");
    }
    img.src = photo.src;
  }

  // Only an explicit finish or an unambiguous article can change the card's destination and saved identity.
  function carry(record) {
    const { nameLink, save, base, chosen, built, media, photo } = record;
    showPhoto(media, chosen?.photo || photo);
    nameLink.search = chosen ? new URLSearchParams({ fin: chosen.id }).toString() : "";
    const saved = site().saved;
    if (!saved?.store || !base?.item) return;
    if (!chosen) {
      saved.toggle(save, base);
      return;
    }
    const swatch = one("img", labels.get(chosen.id))?.src;
    const codes = [chosen.code, built].filter(Boolean).join(" + ");
    const item = {
      ...base.item, kind: "selection", id: base.item.id + "-" + chosen.id,
      name: [collection, codes || record.name].filter(Boolean).join(" · "), brand,
      sel: [text(one(".nt-type", nameLink.parentElement)), chosen.name].filter(Boolean).join(" · "),
      href: base.item.href + nameLink.search,
      image: chosen.photo?.src || (record.shown === chosen.name ? base.item.image : swatch),
    };
    saved.toggle(save, { item, swatches: swatch ? [{ name: chosen.name, src: swatch }] : [] });
  }

  function drawGroup(group) {
    const opened = expanded.has(group);
    const more = one(".nt-more", group);
    let count = 0;
    for (const item of groupItems.get(group)) {
      const rec = state.get(item);
      if (rec.match) count++;
      item.hidden = !rec.match || (!opened && count > 8);
      if (!item.hidden) carry(rec);
      const ref = one(".nt-match", item);
      const plain = one(".nt-default", item);
      if (ref !== null) {
        ref.hidden = !rec.chosen;
        ref.textContent = rec.chosen ? rec.chosen.code : "";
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
    if (finishFilter === null) {
      if (metal) address.searchParams.set("fin", metal);
      else address.searchParams.delete("fin");
    }
    if (search !== null) {
      const ref = clean(search.value.trim());
      if (ref) address.searchParams.set(search.name, ref);
      else address.searchParams.delete(search.name);
    }
    const target = address.hash ? d.getElementById(decodeURIComponent(address.hash.slice(1))) : null;
    if (target !== null && state.has(target) && target.hidden) address.hash = "products";
    w.history.replaceState(w.history.state, "", address);
    for (const link of d.querySelectorAll(".fb-footer-lang a[lang]")) {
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
    const filtered = filters.some((f) => f.value) || !!metal || !!ref;
    const all_ = labels.get("");
    const pick = labels.get(metal) || all_;
    if (pick) {
      const input = one("input", pick);
      if (input !== null) input.checked = true;
    }
    currentLabel();
    for (const [item, rec] of state) {
      const matches = rec.options.filter((f) => !metal || f.id === metal);
      // The code on a finish row can name only the external piece: the built-in part is matched with it.
      const byRef = (f) => clean(f.code + rec.built).includes(ref);
      const byName = clean(rec.name).includes(ref);
      const match = matches.find(byRef);
      rec.match =
        (!metal || matches.length > 0) &&
        (!ref || byName || !!match) &&
        filters.every((f) => !f.value || f === finishFilter || item.dataset[f.dataset.filter] === f.value);
      const exact = ref ? matches.filter(f => clean(f.code) === ref || clean(f.code + rec.built) === ref) : [];
      rec.chosen = metal && matches.length === 1 ? matches[0] : exact.length === 1 ? exact[0] : null;
    }
    const count = groups.reduce((n, group) => n + drawGroup(group), 0);
    for (const node of all(".nt-total")) node.textContent = count;
    const tally = one(".nt-count");
    if (tally !== null && status !== null) tally.textContent = filtered ? count + " " + (count === 1 ? status.dataset.one : status.dataset.many) : "";
    const chrome = one(".nt-chrome");
    if (chrome !== null) chrome.hidden = !count;
    const empty = one(".nt-empty");
    if (empty !== null) empty.hidden = count > 0;
    if (clear !== null) clear.hidden = !filtered;
    writeURL();
  }

  function restore() {
    const url = new URL(w.location.href);
    for (const f of filters) {
      const value = url.searchParams.get(f.name);
      f.value = Array.from(f.options).some((option) => option.value === value) ? value : "";
    }
    const asked = finishFilter !== null ? finishFilter.value : url.searchParams.get("fin") || "";
    metal = labels.has(asked) && asked !== "" ? asked : "";
    if (finishFilter !== null) finishFilter.value = metal;
    if (search !== null) search.value = url.searchParams.get(search.name) || "";
    expanded.clear();
    const target = d.getElementById(decodeURIComponent(w.location.hash.slice(1)));
    if (state.has(target)) expanded.add(target.closest(".nt-group"));
    refresh(false);
  }

  if (clear !== null) {
    clear.addEventListener("click", () => {
      for (const control of filters) control.value = "";
      if (search !== null) search.value = "";
      metal = "";
      refresh();
      const first = filters[0] || search;
      if (first) first.focus({ preventScroll: true });
    });
  }
  for (const control of filters) {
    control.addEventListener("change", () => {
      if (control === finishFilter) metal = control.value;
      refresh();
    });
  }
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
  const variant = one('[name="variant"]', dialog);
  const modelLink = one(".nt-product", dialog);
  const picture = one(".nt-qmedia .ad-media", dialog);
  const inPhoto = one(".nt-qmedia p", dialog);
  const meta = one(".nt-meta", dialog);
  const [outside, inside] = all(".nt-codes > div", dialog);
  const done = one(".nt-done", dialog);
  const manual = one(".nt-manual", dialog);
  const title = one("#quick-title", dialog);
  let current = null;
  let previous = null;
  let line = "";
  let requested = "";
  let following = false;
  let timer;

  function openModel(item) {
    previous = one(".nt-quick", item);
    current = state.get(item);
    const image = one(".ad-media img", item);
    if (image !== null) {
      const photo = image.cloneNode();
      // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
      photo.removeAttribute("srcset");
      photo.removeAttribute("sizes");
      photo.hidden = false;
      photo.loading = "eager";
      picture.replaceChildren(photo);
      guard(photo);
    } else {
      picture.replaceChildren();
    }
    picture.hidden = image === null;
    title.textContent = text(one(".nt-type", item)) || current.name;
    modelLink.href = one("h4 a", item).href;
    modelLink.textContent = current.name;
    meta.replaceChildren(...all(".nt-projection, .nt-waste, .nt-design", item).map((node) => node.cloneNode(true)));
    one("dt", outside).textContent = text(one("thead th:last-child", item));
    inside.hidden = !current.built;
    one("dt", inside).textContent = current.builtLabel;
    one("dd", inside).textContent = current.built;
    variant.replaceChildren(...current.options.map((f) => new Option(f.name, f.id)));
    variant.value = (current.chosen || current.options[0]).id;
    showVariant();
    dialog.showModal();
    dialog.scrollTop = 0;
  }

  function showVariant() {
    const chosen = current.options.find((f) => f.id === variant.value) || current.options[0];
    modelLink.search = new URLSearchParams({ fin: chosen.id }).toString();
    const image = one("img", picture);
    showPhoto(image, chosen.photo || current.photo, true);
    if (inPhoto !== null) {
      const shown = chosen.photo ? chosen.name : current.shown;
      inPhoto.hidden = !image || !shown;
      inPhoto.textContent = shown ? (inPhoto.dataset.pattern || "%s").replace("%s", shown) : "";
    }
    const label = labels.get(chosen.id);
    const swatch = label ? one("img", label) : null;
    const holder = one(".nt-pickimg", dialog);
    if (holder !== null) {
      if (swatch !== null) {
        const copy = swatch.cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        copy.removeAttribute("srcset");
        copy.removeAttribute("sizes");
        copy.hidden = false;
        holder.replaceChildren(copy);
        guard(copy);
      } else {
        holder.replaceChildren();
      }
    }
    one("dd", outside).textContent = chosen.code;
    const codes = [chosen.code, current.built].filter(Boolean).join(" + ");
    requested = [chosen.name, codes].filter(Boolean).join(" · ");
    line = [brand, collection, title.textContent, text(one(".nt-projection", meta)), text(one(".nt-waste", meta)), requested]
      .filter(Boolean)
      .join(" · ");
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
  }

  variant.addEventListener("change", showVariant);
  dialog.addEventListener("close", () => {
    if (!following && previous !== null) previous.focus({ preventScroll: true });
    following = false;
  });
  one(".nt-copy", dialog).addEventListener("click", async () => {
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

  // A request attaches the model's own page with its finish (?fin=), which the server checks against the record
  // (D-054). Keep the exact reference with the enquiry.
  one(".nt-qactions a", dialog).addEventListener("click", (event) => {
    if (!plainClick(event)) return;
    following = true;
    dialog.close();
    const href = itemPath(modelLink.href).replace(/\?.*$/u, "") + "?fin=" + encodeURIComponent(variant.value);
    enquire([{ id: "choice:" + href, label: [title.textContent, requested].filter(Boolean).join(" · "), href }]);
  });
})();
