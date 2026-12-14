/* Enhance the collection already in the HTML. Each model table is the source
   for filtering, lookup and the two separate part references in the enquiry. */
(() => {
  "use strict";
  const page = document.querySelector("main.nt");
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const site = window.AFD;
  const dialog = one("#quick");
  const canOpen = typeof dialog.showModal === "function";
  const plainClick = e => !e.button && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
  const pending = one(".nt-intro").dataset.pending;

  function guard(img) {
    const frame = img.parentElement;
    const message = document.createElement("span");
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
  if (site?.saved?.store) {
    for (const save of all('[data-afd="SaveToggle"]')) save.hidden = false;
  }
  for (const overlay of all(".nt-gallery dialog, #quick")) {
    one("[data-close]", overlay).addEventListener("click", () => overlay.close());
    overlay.addEventListener("click", e => {
      if (e.target !== overlay) return;
      const rect = overlay.getBoundingClientRect();
      if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) overlay.close();
    });
  }

  // Native snapping keeps swipe available even without the gallery buttons.
  const gallery = one(".nt-gallery");
  const track = one(".nt-track");
  const photos = all(".nt-photo");
  const thumbs = all("[data-slide]");
  const viewer = one(".nt-viewer");
  const plate = one(".nt-plate");
  let slide = 0;
  let lastSlide = null;
  let shown = null;
  function show(index, move = true) {
    slide = (index + photos.length) % photos.length;
    const current = photos[slide];
    const label = thumbs[slide].getAttribute("aria-label");
    if (move) track.scrollLeft = track.clientWidth * slide;
    photos.forEach((photo, i) => {
      photo.tabIndex = i === slide ? 0 : -1;
      thumbs[i].setAttribute("aria-current", String(i === slide));
    });
    if (lastSlide !== slide) {
      for (const title of all(".nt-subject")) title.textContent = label;
      for (const counter of all(".nt-arrows span")) {
        counter.textContent = [slide + 1, photos.length].map(n => String(n).padStart(2, "0")).join(" / ");
        counter.setAttribute("aria-label", label + " · " + counter.textContent);
      }
      lastSlide = slide;
    }
    if (viewer.open && shown !== current) {
      const image = one("img", current).cloneNode();
      image.loading = "eager";
      image.hidden = false;
      plate.replaceChildren(image);
      guard(image);
      shown = current;
    }
  }
  for (const arrows of all(".nt-arrows, .nt-thumbs")) arrows.hidden = false;
  for (const button of all("[data-step]")) button.addEventListener("click", () => show(slide + Number(button.dataset.step)));
  thumbs.forEach((thumb, i) => thumb.addEventListener("click", () => show(i)));
  if (canOpen) photos.forEach((photo, i) => photo.addEventListener("click", event => {
    if (!plainClick(event)) return;
    event.preventDefault();
    viewer.showModal();
    show(i);
  }));
  gallery.addEventListener("keydown", event => {
    if (event.altKey || event.metaKey || event.ctrlKey) return;
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    event.preventDefault();
    show(slide + (event.key === "ArrowRight" ? 1 : -1));
    if (track.contains(event.target)) photos[slide].focus({ preventScroll: true });
    if (thumbs.includes(event.target)) thumbs[slide].focus({ preventScroll: true });
  });
  track.addEventListener("scroll", () => {
    const index = Math.round(track.scrollLeft / track.clientWidth);
    if (index !== slide && !viewer.open) show(index, false);
  }, { passive: true });
  new ResizeObserver(() => show(slide)).observe(track);
  plate.addEventListener("click", () => viewer.close());
  viewer.addEventListener("close", () => {
    plate.replaceChildren();
    shown = null;
    photos[slide].focus({ preventScroll: true });
  });
  show(0);

  const search = one(".nt-search input");
  const filters = all(".nt-filters select");
  const metal = one('[name="finish"]');
  const radios = all(".nt-metals input");
  const labels = new Map(radios.map(r => [r.value, r.parentElement]));
  const status = one(".nt-state p");
  const clear = one(".nt-clear");
  const groups = all(".nt-group");
  const clean = value => value.toUpperCase().replace(/[\s.+\-/]/g, "");
  const state = new Map();
  const expanded = new Set();
  const readName = label => one(".nt-alias", label)?.textContent || "";
  const currentLabel = () => { one(".nt-metal").textContent = readName(labels.get(metal.value)); };
  const pick = label => one(".nt-metal").textContent = readName(label);
  for (const radio of radios) {
    const label = radio.parentElement;
    label.hidden = radio.hidden = false;
    one(".nt-alias", label)?.classList.add("ad-sr");
    label.addEventListener("pointerenter", event => { if (event.pointerType === "mouse") pick(label); });
    label.addEventListener("pointerleave", currentLabel);
    radio.addEventListener("change", () => {
      metal.value = radio.value;
      refresh();
    });
  }
  one(".nt-search").hidden = one(".nt-filters").hidden = false;
  page.classList.add("nt-ready");
  const groupItems = new Map();
  for (const group of groups) {
    const items = all(".nt-item", group);
    const more = one(".nt-more", group);
    groupItems.set(group, items);
    for (const item of items) {
      const name = one("h4 a", item).textContent;
      const built = one(".nt-built span", item)?.textContent || "";
      const options = all("tbody tr", item).map(row => ({
        id: row.dataset.finish, name: one("th", row).textContent, code: one("td", row).textContent
      }));
      state.set(item, { name, built, options, chosen: null, match: true });
      const quick = one(".nt-quick", item);
      if (canOpen) {
        quick.hidden = false;
        one("details", item).hidden = true;
        quick.addEventListener("click", () => openModel(item));
      }
    }
    more.addEventListener("click", () => {
      const wasOpen = expanded.has(group);
      if (wasOpen) expanded.delete(group);
      else expanded.add(group);
      drawGroup(group);
      if (wasOpen) {
        one("h3", group).scrollIntoView();
        one("li:not([hidden]) h4 a", group).focus({ preventScroll: true });
      } else {
        const firstNew = items.filter(item => state.get(item).match)[8];
        one("h4 a", firstNew)?.focus({ preventScroll: true });
        firstNew?.scrollIntoView({ block: "nearest" });
      }
    });
  }

  function drawGroup(group) {
    const opened = expanded.has(group);
    const more = one(".nt-more", group);
    let count = 0;
    for (const item of groupItems.get(group)) {
      const rec = state.get(item);
      if (rec.match) count++;
      item.hidden = !rec.match || (!opened && count > 8);
      const ref = one(".nt-match", item);
      ref.hidden = !rec.chosen;
      one(".nt-default", item).hidden = !!rec.chosen;
      ref.textContent = rec.chosen?.code || "";
    }
    group.hidden = !count;
    one("h3 span", group).textContent = count;
    more.hidden = count <= 8;
    more.setAttribute("aria-expanded", String(opened));
    one(".nt-show span", more).textContent = count;
    return count;
  }

  function writeURL() {
    const address = new URL(location.href);
    for (const control of [...filters, search]) {
      if (control.value) address.searchParams.set(control.name, control.value);
      else address.searchParams.delete(control.name);
    }
    if (address.hash.startsWith("#fantini-") && document.getElementById(address.hash.slice(1))?.hidden) address.hash = "products";
    history.replaceState(history.state, "", address);
    for (const link of document.querySelectorAll(".fb-footer-lang a[lang]")) {
      link.href = (link.lang === "en" ? "en.html" : "./") + address.search + address.hash;
    }
  }

  function refresh(reset = true) {
    if (reset) expanded.clear();
    const ref = clean(search.value.trim());
    const filtered = filters.some(f => f.value) || !!search.value;
    labels.get(metal.value).querySelector("input").checked = true;
    currentLabel();
    for (const [item, rec] of state) {
      const matches = rec.options.filter(f => !metal.value || f.id === metal.value);
      // The reference on a finish row can describe just the external piece.
      // Keep the included piece from the record when matching a complete set.
      const byRef = f => clean(f.code + rec.built).includes(ref);
      const byName = clean(rec.name).includes(ref);
      const match = matches.find(byRef);
      rec.match = !!matches.length && (byName || !!match) &&
        filters.every(f => !f.value || f === metal || item.dataset[f.name] === f.value);
      rec.chosen = metal.value ? matches[0] : (!byName && match ? match : null);
    }
    const count = groups.reduce((n, group) => n + drawGroup(group), 0);
    for (const node of all(".nt-total")) node.textContent = count;
    one(".nt-count").textContent = filtered ? count + " " + (count === 1 ? status.dataset.one : status.dataset.many) : "";
    one(".nt-chrome").hidden = !count;
    one(".nt-empty").hidden = count > 0;
    clear.hidden = !filtered;
    writeURL();
  }
  function restore() {
    const url = new URL(location.href);
    for (const f of filters) {
      const value = url.searchParams.get(f.name);
      f.value = Array.from(f.options).some(option => option.value === value) ? value : "";
    }
    search.value = url.searchParams.get(search.name) || "";
    expanded.clear();
    const target = document.getElementById(location.hash.slice(1));
    if (state.has(target)) expanded.add(target.closest(".nt-group"));
    refresh(false);
  }
  clear.addEventListener("click", () => {
    for (const control of [...filters, search]) control.value = "";
    refresh();
    filters[0].focus({ preventScroll: true });
  });
  for (const control of filters) control.addEventListener("change", () => refresh());
  search.addEventListener("input", () => refresh());
  window.addEventListener("popstate", restore);
  window.addEventListener("pageshow", e => { if (e.persisted) restore(); });
  restore();

  // The chooser only contains finishes listed in this model's own table.
  // Browsing another finish here leaves the collection filters untouched.
  const variant = one('[name="variant"]', dialog);
  const modelLink = one(".nt-product", dialog);
  const picture = one(".nt-qmedia .ad-media", dialog);
  const meta = one(".nt-meta", dialog);
  const [outside, inside] = all(".nt-codes > div", dialog);
  const done = one(".nt-done", dialog);
  const manual = one(".nt-manual", dialog);
  let current;
  let previous;
  let line;
  let requested;
  let following = false;
  let timer;

  function openModel(item) {
    previous = one(".nt-quick", item);
    current = state.get(item);
    const photo = one(".ad-media img", item).cloneNode();
    photo.hidden = false;
    photo.loading = "eager";
    picture.replaceChildren(photo);
    guard(photo);
    one("#quick-title").textContent = one(".nt-type", item).textContent;
    modelLink.href = one("h4 a", item).href;
    modelLink.textContent = current.name;
    meta.replaceChildren(...all(".nt-projection, .nt-waste, .nt-design", item).map(node => node.cloneNode(true)));
    one("dt", outside).textContent = one("thead th:last-child", item).textContent;
    inside.hidden = !current.built;
    one("dd", inside).textContent = current.built;
    variant.replaceChildren(...current.options.map(f => new Option(f.name, f.id)));
    variant.value = (current.chosen || current.options[0]).id;
    showVariant();
    dialog.showModal();
    dialog.scrollTop = 0;
  }
  function showVariant() {
    const chosen = current.options.find(f => f.id === variant.value);
    const swatch = one("img", labels.get(chosen.id)).cloneNode();
    swatch.hidden = false;
    one(".nt-pickimg").replaceChildren(swatch);
    guard(swatch);
    one("dd", outside).textContent = chosen.code;
    const codes = [chosen.code, current.built].filter(Boolean).join(" + ");
    requested = chosen.name + " · " + codes;
    line = ["Fantini", "Nostromo", one("#quick-title").textContent, one(".nt-projection", meta)?.textContent,
      one(".nt-waste", meta)?.textContent, requested].filter(Boolean).join(" · ");
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
  }
  variant.addEventListener("change", showVariant);
  dialog.addEventListener("close", () => {
    if (!following) previous.focus({ preventScroll: true });
    following = false;
  });
  one(".nt-copy").addEventListener("click", async () => {
    const text = line;
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
    try {
      await navigator.clipboard.writeText(text);
      if (text !== line || !dialog.open) return;
      done.hidden = false;
      timer = setTimeout(() => { done.hidden = true; }, 2500);
    } catch {
      if (text !== line || !dialog.open) return;
      manual.hidden = false;
      const field = one("textarea", manual);
      field.value = text;
      field.focus();
      field.select();
    }
  });

  // Attach only known product paths. Put the exact requested references in
  // the visitor's editable message. Never replace a draft or send the form.
  function enquire(text, context = []) {
    const field = one('#enquiry textarea[name="message"]');
    site?.enquiry?.prefill({ type: "info", context, focus: true });
    if (!text || field.value.split("\n").includes(text)) return;
    field.value = field.value ? field.value + "\n" + text : text;
    field.dispatchEvent(new Event("input", { bubbles: true }));
  }
  one(".nt-qactions a").addEventListener("click", event => {
    if (!plainClick(event)) return;
    following = true;
    dialog.close();
    enquire(line, [{
      id: "choice:" + current.name + "-" + variant.value, label: requested,
      href: modelLink.pathname.replace(/\/$/, "")
    }]);
  });
  for (const link of all("[data-file]")) {
    link.addEventListener("click", event => {
      if (plainClick(event)) enquire("Fantini · Nostromo · " + link.dataset.file + " (PDF)");
    });
  }
  one(".nt-ask").addEventListener("click", event => {
    if (plainClick(event) && metal.value) enquire("Fantini · Nostromo · " + readName(labels.get(metal.value)));
  });
})();
