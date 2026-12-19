/*
 * Afoi Deli theme: sanitary-product.js, loaded on the sanitary product family's pages only, after the theme's own scripts
 * (inc/sanitary-product.php, through the filter afoideli_page_scripts). The page is complete without it: every
 * photograph, fact, finish name and round sample, file and the form are in the HTML the server sends, which also opens
 * on the selection of the address (`?fin=`, or `?bas=`, `?cab=`, `?tow=` for a piece chosen part by part). This is the
 * approved proposal's script (docs/design/proposals/sanitary-product/proposal.js, #50) ported to the template's markup:
 *   - one finish per part; only a photograph the record ties to a finish carries it, and a photographed pair carries one
 *     finish of each part; without its own photograph the front view is shown, labelled as a reference, with the
 *     maker's own round sample beside it;
 *   - the gallery's steps, thumbnails, swipe, keys and viewer; the names of the samples;
 *   - the address, the other language's link and the related pieces' links follow the selection (a related piece's
 *     link carries it only where that piece documents the same finishes);
 *   - the saved item is the piece in its selection; the code follows a finish's own code; copy the code;
 *   - the «Try finishes» preview, where the record holds its tracing: the chosen samples over each part of the front
 *     view, never applied to the maker's photographs and never saved as one;
 *   - the request names the piece, its code, its selection and the files asked for, and keeps what the visitor wrote.
 * It reads only what the server sent; it names no record and no word of its own: every word it writes is read from the
 * page. Plain script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.sp");
  if (page === null) return;

  const one = (selector, root = page) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const read = (node) => (node === null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const ordinary = (e) => !e.button && !e.altKey && !e.shiftKey && !e.ctrlKey && !e.metaKey;
  const site = () => w.AFD || {};
  const sheet = one(".sp-sheet");
  const pending = sheet === null ? "" : sheet.dataset.pending || "";
  const gallery = one(".sp-gallery");
  const track = one(".sp-track");
  const shots = all(".sp-shot");
  const thumbs = all(".sp-thumb");
  const caption = one("[data-caption]");
  const reference = gallery === null ? 0 : Number(gallery.dataset.reference) || 0;
  const viewer = one(".sp-dialog");
  const full = one(".sp-full");
  const fit = one(".sp-fit");
  const sections = all(".sp-finishes");
  const parted = page.classList.contains("sp-vanity");
  // Each palette: its part ("" for a piece of one part), its key in the address and its radios.
  const palettes = sections.map((section) => ({
    part: section.dataset.part || "",
    key: section.dataset.key || "fin",
    shortcut: one('.sp-finish-links a[href="#' + section.getAttribute("aria-labelledby") + '"]'),
    section,
    radios: all('.sp-option input[type="radio"]', section),
  }));
  const names = one(".sp-names");
  const code = one("[data-code]");
  const baseCode = code === null ? "" : code.dataset.base || read(code);
  const warning = one(".sp-unavailable");
  const save = one(".sp-save");
  const brand = read(one(".sp-brand"));
  const model = {
    id: page.dataset.id || "",
    kind: "model",
    name: page.dataset.name || read(one(".sp-head h1")),
    brand: page.dataset.brand || brand,
    href: page.dataset.href || w.location.pathname,
    image: page.dataset.image || null,
  };
  let index = 0;

  const nameOf = (input) => (input ? read(one(".sp-name", input.closest(".sp-option"))) : "");
  const chosen = (palette) => palette.radios.find((radio) => radio.checked) || null;
  const sampleOf = (input) => (input ? one(".sp-sample:not([hidden]) img", input.closest(".sp-option")) : null);
  const titleOf = (palette) => read(one("h2", palette.section)).replace(/\s*\(\d+\)$/u, "");
  const materialOf = (input) => (input ? read(one(".sp-group-name", input.closest(".sp-group"))) : "");
  // Whether a shot shows the current selection: every part's chosen finish (a pair), or a piece of one part's finish.
  const matches = (shot) =>
    palettes.length > 0 &&
    palettes.every((palette) => {
      const radio = chosen(palette);
      const shown = palette.part === "" ? shot.dataset.finish : shot.dataset[palette.part === "towel-rail" ? "towelRail" : palette.part];
      return radio !== null && shown === radio.value;
    });
  const empty = (shot) => shot.classList.contains("ad-media--empty");

  /** The words of the selection: «Lino», or «Νιπτήρας · Avena / Έπιπλο · Ξύλο · Rovere sbiancato». */
  function selectionWords() {
    if (!parted) return nameOf(palettes.length > 0 ? chosen(palettes[0]) : null);
    return palettes
      .map((palette) => {
        const radio = chosen(palette);
        if (radio === null) return "";
        const material = palette.part === "basin" ? "" : materialOf(radio);
        return [titleOf(palette), material, nameOf(radio)].filter(Boolean).join(" · ");
      })
      .filter(Boolean)
      .join(" / ");
  }
  /** The names of the chosen finishes alone: «Avena / Rovere sbiancato». */
  const chosenNames = () => palettes.map((palette) => nameOf(chosen(palette))).filter(Boolean).join(" / ");

  /** The selection as the address writes it. */
  function query() {
    const params = new URLSearchParams();
    for (const palette of palettes) {
      const radio = chosen(palette);
      if (radio !== null) params.set(palette.key, radio.value);
    }
    const text = params.toString();
    return text === "" ? "" : "?" + text;
  }

  // ---------------------------------------------------------------------------------------------- save

  /** The saved item: the piece in its selection. A shortlist can hold two selections of the same piece apart. */
  function syncSave() {
    const saved = site().saved;
    if (save === null || !saved || !saved.store || typeof saved.toggle !== "function" || model.id === "") return;
    let item = model;
    if (palettes.length > 0 && palettes.every((palette) => chosen(palette) !== null)) {
      const own = shots.find((shot) => matches(shot) && !empty(shot));
      const sample = parted ? null : sampleOf(chosen(palettes[0]));
      item = {
        ...model,
        kind: "selection",
        id: [model.id, ...palettes.map((palette) => chosen(palette).value)].join("-"),
        href: model.href + query(),
        sel: [code === null ? "" : read(code), selectionWords()].filter(Boolean).join(" · "),
        image: own ? own.href : sample ? sample.src : model.image,
      };
    }
    saved.toggle(save, { variant: "secondary", item });
  }

  // ---------------------------------------------------------------------------------------------- the gallery

  function show(n) {
    if (shots.length === 0) return;
    index = (n + shots.length) % shots.length;
    const shot = shots[index];
    shots.forEach((s, i) => {
      s.hidden = i !== index;
    });
    thumbs.forEach((button, i) => button.setAttribute("aria-current", String(i === index)));
    const count = String(index + 1).padStart(2, "0") + " / " + String(shots.length).padStart(2, "0");
    for (const label of all("[data-count]")) label.textContent = count;
    const missing = empty(shot);
    const selected = palettes.length > 0 && palettes.every((palette) => chosen(palette) !== null);
    const fallback = selected && !matches(shot);
    const fallbackWord = caption === null ? "" : caption.dataset.fallback || "";
    const label = missing ? pending : fallback ? shot.dataset.subject + " · " + fallbackWord : shot.dataset.subject;
    // The maker's sample beside the neutral front view, apart from the photograph.
    const proof = one(".sp-proof", shot);
    if (proof !== null) {
      proof.hidden = missing || !selected || parted;
      const sample = !parted && selected ? sampleOf(chosen(palettes[0])) : null;
      const frame = one(".sp-sample", proof);
      if (frame !== null) {
        frame.hidden = sample === null;
        if (sample !== null) {
          const image = sample.cloneNode();
          image.loading = "eager";
          frame.replaceChildren(image);
        }
      }
      const words = one("[data-sample]", proof);
      if (words !== null) words.textContent = selectionWords();
      if (!shot.dataset.label) shot.dataset.label = shot.getAttribute("aria-label") || "";
      const suffix = proof.hidden ? "" : " · " + selectionWords() + " " + fallbackWord;
      shot.setAttribute("aria-label", shot.dataset.label + suffix);
    }
    if (caption !== null) {
      caption.hidden = false;
      caption.classList.toggle("sp-reference", (fallback && (proof === null || proof.hidden)) || missing);
      caption.textContent = count + " · " + label;
    }
    if (viewer !== null && viewer.open) {
      const subject = one("[data-subject-name]");
      if (subject !== null) subject.textContent = label;
      if (full !== null) {
        if (missing) full.replaceChildren();
        else {
          const image = one("img", shot).cloneNode();
          // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
          image.removeAttribute("srcset");
          image.removeAttribute("sizes");
          image.loading = "eager";
          full.replaceChildren(image);
        }
      }
    }
  }

  /** Shows the photograph of the selection, else the front view. */
  function showSelection() {
    const photo = shots.findIndex((shot) => matches(shot) && !empty(shot));
    show(photo < 0 ? reference : photo);
    return photo;
  }

  // ---------------------------------------------------------------------------------------------- the selection

  /** Use each part's own sample. The name remains visible even if that sample is unavailable. */
  function updateShortcut(palette, radio) {
    const link = palette.shortcut;
    if (!link) return;
    one(".sp-link-value", link).textContent = nameOf(radio);
    const frame = one(".sp-sample", link);
    const sample = sampleOf(radio);
    frame.hidden = !sample;
    if (!sample || one("img", frame)?.src === sample.src) return;
    const image = sample.cloneNode();
    image.loading = "eager";
    // The sample's widths, with this slot's sizes, which the server printed (D-121).
    if (image.srcset && frame.dataset.sizes) image.sizes = frame.dataset.sizes;
    image.addEventListener("error", () => { frame.hidden = true; }, { once: true });
    frame.replaceChildren(image);
  }

  /** Focus the current finish without selecting it again. Keep it clear of the actual sticky elements,
   * including the optional preview. Expanded names can put the chosen row well below the heading. */
  function visitPalette(event, palette) {
    const radio = chosen(palette);
    if (!ordinary(event) || !radio) return;
    event.preventDefault();
    radio.focus({ preventScroll: true });
    const stickyHeight = (node) => node && w.getComputedStyle(node).position === "sticky" ? node.offsetHeight : 0;
    const top = stickyHeight(d.querySelector("header.header")) + stickyHeight(gallery);
    const bottom = w.innerHeight - stickyHeight(one(".mobile-actions"));
    const start = palette.section.getBoundingClientRect().top - top;
    const end = radio.getBoundingClientRect().bottom + 8 - bottom;
    w.scrollBy({ top: Math.max(start, end), behavior: "instant" });
  }

  /** The words, code, address, links, saved item and request follow the selection. */
  function follow(remember) {
    for (const palette of palettes) {
      const radio = chosen(palette);
      updateShortcut(palette, radio);
      const words = parted ? all('[data-value="' + palette.part + '"]') : all(".sp-current", palette.section);
      for (const label of words) label.textContent = nameOf(radio);
    }
    if (code !== null) {
      const radio = !parted && palettes.length > 0 ? chosen(palettes[0]) : null;
      code.textContent = (radio && radio.dataset.code) || baseCode;
    }
    if (remember) {
      if (warning !== null) warning.hidden = true;
      const url = new URL(w.location.href);
      for (const palette of palettes) {
        url.searchParams.delete(palette.key);
        const radio = chosen(palette);
        if (radio !== null) url.searchParams.set(palette.key, radio.value);
      }
      url.hash = "";
      w.history.replaceState(w.history.state, "", url);
    }
    const search = query();
    for (const link of d.querySelectorAll(".fb-footer-lang a")) link.search = search;
    const ids = palettes.map((palette) => chosen(palette)).filter(Boolean).map((radio) => radio.value);
    for (const link of all("a[data-matches]")) {
      const documented = (link.dataset.matches || "").split(" ").filter(Boolean);
      link.search = ids.length > 0 && ids.every((id) => documented.includes(id)) ? search : "";
    }
    syncSave();
    if (generated !== "") request("", false);
  }

  /** A finish chosen: its photograph, else the front view with its sample. */
  function choose(remember) {
    follow(remember);
    if (fit !== null) applyPreview();
    else showSelection();
  }

  // ---------------------------------------------------------------------------------------------- the preview

  /*
   * The working preview layers the two actual samples over a separate neutral view. Never apply them to the maker's
   * gallery or save a simulation as a photograph.
   */
  function setView(preview) {
    if (fit === null || track === null || gallery === null) return;
    const pinned = !fit.hidden && !preview && w.matchMedia("(max-width: 760px)").matches;
    fit.hidden = !preview;
    track.hidden = preview;
    const bar = one("figcaption", gallery);
    if (bar !== null) bar.hidden = preview;
    if (pinned && gallery.getBoundingClientRect().top < 0) gallery.scrollIntoView({ block: "start" });
    for (const button of all("[data-view]")) button.setAttribute("aria-pressed", String(preview === (button.dataset.view === "fit")));
  }

  /** Paints each part's chosen sample over its layer: a wooden finish panel by panel, its grain upright. */
  function paint() {
    if (fit === null) return false;
    for (const palette of palettes) {
      const layer = one('[data-layer="' + palette.part + '"]', fit);
      if (layer === null) continue;
      const radio = chosen(palette);
      const sample = sampleOf(radio);
      let panels = [];
      try {
        panels = JSON.parse(layer.dataset.panels || "[]");
      } catch {
        panels = [];
      }
      const wood = radio !== null && radio.dataset.material === "wood" && Array.isArray(panels) && panels.length > 0;
      layer.classList.toggle("sp-grain", wood);
      if (wood) layer.style.setProperty("--sp-panels", panels.map((panel) => panel[0] + "%").join(" "));
      if (sample === null) {
        layer.replaceChildren();
        continue;
      }
      const current = one("img", layer);
      if (current !== null && current.src === sample.src && layer.dataset.wood === String(wood)) continue;
      // A layer is far larger than the sample's chip: it shows the sample itself, as before D-121, not the chip's width.
      const own = () => {
        const copy = sample.cloneNode();
        copy.removeAttribute("srcset");
        copy.removeAttribute("sizes");
        return copy;
      };
      layer.dataset.wood = String(wood);
      if (wood) {
        layer.replaceChildren(
          ...panels.map((panel) => {
            const span = d.createElement("span");
            span.style.setProperty("--sp-panel-x", panel[1] + "%");
            span.append(own());
            return span;
          }),
        );
      } else layer.replaceChildren(own());
    }
    const base = one(".sp-elevation > img", fit);
    return base !== null && !base.hidden && all(".sp-mask", fit).every((layer) => one("img", layer) !== null);
  }

  /** The preview follows the selection; it opens where no photograph shows the pair. */
  function applyPreview(open) {
    const ready = paint();
    const toggle = one('[data-view="fit"]');
    if (toggle !== null) toggle.disabled = !ready;
    const photo = showSelection();
    setView(ready && (open === undefined ? !fit.hidden || photo < 0 : open));
  }

  // ---------------------------------------------------------------------------------------------- the request band

  /**
   * Attaches the piece in its selection to the band and adds a line naming it, its code, its selection and the files
   * asked for to the visitor's own message. One choice per piece: a chip of this piece in another selection, and the
   * line this page wrote, are replaced; whatever the visitor typed stays as it is. Never sends.
   */
  const requested = new Set();
  let generated = "";
  function request(file = "", focus = true) {
    const enquiry = site().enquiry;
    const field = d.querySelector('#enquiry textarea[name="message"]');
    if (file) requested.add(file);
    const search = query();
    const href = model.href + search;
    if (enquiry && typeof enquiry.prefill === "function" && search !== "") {
      const own = "choice:" + model.href + "?";
      for (const form of Array.isArray(enquiry.forms) ? enquiry.forms : []) {
        const context = form && form.state && Array.isArray(form.state.context) ? form.state.context : [];
        const stale = context.map((item, at) => ({ item, at })).filter(({ item }) => typeof item.id === "string" && item.id.startsWith(own) && item.id !== "choice:" + href);
        if (stale.length === 0) continue;
        const band = d.querySelector('#enquiry [data-afd="LiveEnquiryForm"]');
        const buttons = band === null ? [] : Array.from(band.querySelectorAll(".site-enquiry__about .ad-chiprow > li > button"));
        // The band removes a chip when its button is pressed; from the last, so that the places of the others stand.
        for (const { at } of stale.reverse()) if (buttons[at]) buttons[at].click();
      }
      enquiry.prefill({ type: "info", focus, context: [{ id: "choice:" + href, href, label: [model.name, chosenNames()].filter(Boolean).join(" · ") }] });
    } else if (enquiry && typeof enquiry.prefill === "function" && focus) {
      enquiry.prefill({ type: "info", context: [], focus: true });
    }
    if (field === null) return;
    // Replace only our own untouched line. Keep the visitor's edits.
    const kept = field.value.split("\n").filter((line) => generated === "" || line !== generated);
    generated = [brand, model.name, code === null ? "" : read(code), selectionWords(), ...requested].filter(Boolean).join(" · ");
    const draft = kept.join("\n").replace(/\n+$/u, "");
    field.value = (draft ? draft + "\n" : "") + generated + "\n";
    field.dispatchEvent(new Event("input", { bubbles: true }));
  }
  for (const link of all("[data-request]")) {
    link.addEventListener("click", (event) => {
      if (ordinary(event)) request(link.closest(".sp-files") ? read(one("span", link)) : "");
    });
  }
  for (const input of all('#enquiry input[name="type"]', d)) input.addEventListener("click", () => request("", false));

  // ---------------------------------------------------------------------------------------------- pictures that fail

  function missingImage(image) {
    const frame = image.parentNode;
    if (frame === null) return;
    image.hidden = true;
    frame.classList.add("ad-media--empty");
    if (frame.matches(".sp-shot, .ad-media")) {
      const message = d.createElement("span");
      message.className = "ad-media__msg";
      message.textContent = pending;
      frame.append(message);
    }
    if (frame.matches(".sp-sample")) {
      // A sample that fails leaves its finish's name in view.
      frame.hidden = true;
      if (fit !== null) applyPreview();
      else show(index);
    }
    if (frame.matches(".sp-elevation")) applyPreview(false);
    if (frame === shots[index]) {
      show(reference);
      syncSave();
    }
  }

  // ---------------------------------------------------------------------------------------------- start

  /** The address's selection, part by part: one known finish each; else the page's opening one, with the notice. */
  function restore() {
    const params = new URLSearchParams(w.location.search);
    let unknown = false;
    for (const palette of palettes) {
      const values = params.getAll(palette.key);
      for (const key of params.keys()) if (key.startsWith(palette.key + "[")) values.push("");
      const radio = values.length === 1 ? palette.radios.find((r) => r.value === values[0]) : undefined;
      if (radio) radio.checked = true;
      else {
        if (values.length > 0) unknown = true;
        const opening = palette.radios.find((r) => r.defaultChecked) || palette.radios[0];
        if (opening) opening.checked = true;
      }
    }
    if (warning !== null) warning.hidden = !unknown;
  }

  for (const palette of palettes) {
    palette.shortcut?.addEventListener("click", (event) => visitPalette(event, palette));
    for (const radio of palette.radios) {
      radio.hidden = false;
      radio.addEventListener("change", () => choose(true));
      radio.addEventListener("click", () => {
        // Choosing the chosen finish again shows its view: its photograph, or the preview where the pair has none.
        if (radio.checked && warning !== null && !warning.hidden) choose(true);
        else if (radio.checked && fit === null && shots[index] && !matches(shots[index])) showSelection();
        else if (radio.checked && fit !== null && fit.hidden) applyPreview(true);
      });
    }
  }
  if (names !== null) {
    names.hidden = false;
    names.addEventListener("click", () => {
      const palette = one("#palette");
      if (palette === null) return;
      const expanded = palette.classList.toggle("sp-expanded");
      names.setAttribute("aria-expanded", String(expanded));
    });
  }

  // Only deliberate input changes the photograph, never a resize or scroll adjustment.
  const bar = one(".sp-gallery-bar");
  if (bar !== null) bar.hidden = shots.length < 2;
  for (const button of all("[data-step]")) button.addEventListener("click", () => show(index + Number(button.dataset.step)));
  thumbs.forEach((button, i) => button.addEventListener("click", () => show(i)));
  let swipe = null;
  if (track !== null) {
    track.addEventListener("pointerdown", (event) => {
      if (event.pointerType === "mouse" || !event.isPrimary) return;
      swipe = { x: event.clientX, y: event.clientY, id: event.pointerId };
    });
    track.addEventListener("pointercancel", () => {
      swipe = null;
    });
    track.addEventListener("pointerup", (event) => {
      if (swipe === null || swipe.id !== event.pointerId) return;
      const dx = event.clientX - swipe.x;
      const dy = event.clientY - swipe.y;
      swipe = null;
      if (Math.abs(dx) > Math.max(40, Math.abs(dy))) show(index + (dx < 0 ? 1 : -1));
    });
  }
  if (gallery !== null) {
    gallery.addEventListener("keydown", (event) => {
      if (track === null || track.hidden || event.ctrlKey || event.altKey || event.metaKey || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
      event.preventDefault();
      show(index + (event.key === "ArrowRight" ? 1 : -1));
      if (track.contains(event.target)) shots[index].focus({ preventScroll: true });
      if (thumbs.includes(event.target)) thumbs[index].focus({ preventScroll: true });
    });
  }
  if (viewer !== null && typeof viewer.showModal === "function") {
    shots.forEach((shot, i) => {
      shot.setAttribute("aria-haspopup", "dialog");
      shot.addEventListener("click", (event) => {
        if (!ordinary(event)) return;
        event.preventDefault();
        viewer.showModal();
        show(i);
      });
    });
    const closer = one("[data-close]", viewer);
    if (closer !== null) closer.addEventListener("click", () => viewer.close());
    viewer.addEventListener("click", (event) => {
      if (event.target !== viewer) return;
      const rect = viewer.getBoundingClientRect();
      if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) viewer.close();
    });
    viewer.addEventListener("close", () => {
      if (full !== null) full.replaceChildren();
      if (shots[index]) shots[index].focus({ preventScroll: true });
    });
  }

  if (fit !== null) {
    const views = one(".sp-views");
    if (views !== null) views.hidden = false;
    for (const button of all("[data-view]")) {
      button.addEventListener("click", () => {
        if (button.dataset.view === "photo" && !fit.hidden) show(0);
        setView(button.dataset.view === "fit");
      });
    }
    const reset = one(".sp-reset", fit);
    if (reset !== null) {
      reset.addEventListener("click", () => {
        for (const palette of palettes) {
          const opening = palette.radios.find((r) => r.defaultChecked) || palette.radios[0];
          if (opening) opening.checked = true;
        }
        follow(true);
        applyPreview(false);
        const photos = one('[data-view="photo"]');
        if (photos !== null) photos.focus({ preventScroll: true });
      });
    }
  }

  const copy = one("[data-copy]");
  if (copy !== null && code !== null && w.navigator.clipboard) {
    copy.hidden = false;
    let timer;
    copy.addEventListener("click", async () => {
      const status = one(".sp-copied");
      try {
        await w.navigator.clipboard.writeText(read(code));
        if (status !== null) status.textContent = copy.dataset.copied || "";
        clearTimeout(timer);
        timer = setTimeout(() => {
          if (status !== null) status.textContent = "";
        }, 1600);
      } catch {
        const range = d.createRange();
        range.selectNodeContents(code);
        w.getSelection().removeAllRanges();
        w.getSelection().addRange(range);
      }
    });
  }

  const saved = site().saved;
  if (saved && saved.store) for (const button of all('[data-afd="SaveToggle"]')) button.hidden = false;

  page.classList.add("sp-ready");
  restore();
  follow(false);
  if (fit !== null) applyPreview();
  else showSelection();
  w.addEventListener("popstate", () => {
    restore();
    choose(false);
  });
  w.addEventListener("pageshow", (event) => {
    if (event.persisted) {
      restore();
      choose(false);
    }
  });
  if (d.readyState === "loading") d.addEventListener("DOMContentLoaded", syncSave, { once: true });
  if (w.location.search !== "" && w.location.hash === "#enquiry") w.addEventListener("load", () => request("", false), { once: true });
  for (const image of all(".sp-shot > img, .sp-thumb img, .sp-option img, .sp-related img, .sp-elevation > img")) {
    if (image.complete && !image.naturalWidth) missingImage(image);
    else image.addEventListener("error", () => missingImage(image), { once: true });
  }
})();
