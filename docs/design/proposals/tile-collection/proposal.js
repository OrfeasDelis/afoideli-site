/* Reading the page needs no script. This adds the gallery viewer, filters the
   four tables already on the page and passes a single article to the theme. */
(() => {
  "use strict";
  const page = document.querySelector("main.tc");
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const range = one(".tc-range");
  const site = window.AFD;
  const collection = range.dataset.collection;
  const name = one("h1").textContent;
  const brand = one(".tc-brand a").textContent;
  const gallery = one(".tc-room");
  const track = one(".tc-track");
  const slides = all(".tc-photo");
  const dialog = one(".tc-viewer");
  const stage = one(".tc-stage");
  const counters = all(".tc-arrows [role=status]");
  const count = index => String(index).padStart(2, "0");
  let current = 0;

  // A native sideways strip, with a full-frame view for portrait images.
  function show(index, moveTrack = true) {
    current = (index + slides.length) % slides.length;
    if (moveTrack) track.scrollLeft = track.clientWidth * current;
    for (const [i, slide] of slides.entries()) slide.tabIndex = i === current ? 0 : -1;
    for (const counter of counters) counter.textContent = count(current + 1) + " / " + count(slides.length);
    if (dialog.open) {
      const photo = one("img", slides[current]).cloneNode();
      photo.loading = "eager";
      stage.replaceChildren(photo);
    }
  }

  if (slides.length > 1) {
    for (const controls of all(".tc-arrows")) controls.hidden = false;
    for (const button of all("[data-step]")) {
      button.addEventListener("click", () => show(current + Number(button.dataset.step)));
    }
    gallery.addEventListener("keydown", event => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key)) return;
      event.preventDefault();
      show(current + (event.key === "ArrowRight" ? 1 : -1));
      if (track.contains(event.target)) slides[current].focus({ preventScroll: true });
    });
    track.addEventListener("scroll", () => {
      const index = Math.round(track.scrollLeft / track.clientWidth);
      if (index !== current) show(index, false);
    });
    new ResizeObserver(() => show(current)).observe(track);
  }
  track.removeAttribute("tabindex");
  show(0);
  slides.forEach((slide, index) => {
    slide.addEventListener("click", event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey) return;
      event.preventDefault();
      dialog.showModal();
      show(index);
    });
  });
  one(".tc-close").addEventListener("click", () => dialog.close());
  dialog.addEventListener("click", e => {
    if (e.target === dialog || e.target === stage) dialog.close();
  });
  dialog.addEventListener("close", () => {
    stage.replaceChildren();
    slides[current].focus({ preventScroll: true });
  });

  const tones = all('[name="colour"]');
  const textures = all('[name="texture"]');
  const codes = all('[name="article"]');
  const initial = codes.find(el => el.defaultChecked);
  const matrices = all(".tc-matrix");
  const sizeFilter = one(".tc-comparetools select");
  const compare = one(".tc-compare");
  const save = one(".tc-save");
  const back = one(".tc-back");
  const reset = one(".tc-reset");
  const summary = one(".tc-summary");
  const sample = one(".tc-sample");
  const detailLink = one(".tc-detail");
  const detailView = one(".tc-detail-view");
  const changeNotice = one(".tc-changed");

  // Full-resolution material, also accessible where there is no room for
  // the large persistent swatch next to the table.
  [sample, detailLink].forEach(link => link.addEventListener("click", event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    const swatch = one("img", sample).cloneNode();
    swatch.loading = "eager";
    one(".tc-bar span", detailView).textContent = swatch.alt;
    one(".tc-stage", detailView).replaceChildren(swatch);
    detailView.showModal();
  }));
  one(".tc-close", detailView).addEventListener("click", () => detailView.close());
  detailView.addEventListener("click", event => {
    if (event.target === detailView || event.target.classList.contains("tc-stage")) detailView.close();
  });
  const sizesTitle = one("#sizes-title");
  const toneOf = el => el.closest("[data-base]").dataset.base;
  const patternOf = code => code.closest("[data-pattern]").dataset.pattern;
  const formatOf = code => code.closest("tr").dataset.size;
  const thicknessOf = code => code.closest("tr").cells[1].textContent;
  const finishOf = code => code.closest("tbody").dataset.surface;
  const labelOf = radio => radio.closest("label").textContent.trim();
  let selected = initial;
  let comparing = false;
  let item;
  let activeQuery = location.search;

  // Same colour, type of relief, size and thickness where documented. Never
  // combine a size and finish merely because both exist in the collection.
  function match(texture) {
    const group = codes.filter(el => el.dataset.colour === texture.value);
    const sameSize = group.filter(el => formatOf(el) === formatOf(selected));
    return sameSize.find(el => thicknessOf(el) === thicknessOf(selected) && finishOf(el) === finishOf(selected))
      || sameSize.find(el => thicknessOf(el) === thicknessOf(selected)) || sameSize[0] || group[0];
  }

  // The comparison opens the same HTML tables across all colours. Each code
  // becomes a button that returns to the corresponding material and row.
  for (const code of codes) {
    const target = document.createElement("button");
    target.type = "button";
    target.className = "tc-pick";
    target.setAttribute("aria-label", code.getAttribute("aria-label"));
    target.textContent = code.value;
    target.hidden = true;
    code.closest("td").append(target);
    target.addEventListener("click", () => {
      comparing = false;
      choose(code);
      code.focus({ preventScroll: true });
      code.scrollIntoView({ block: "center" });
    });
  }

  function tables() {
    const tone = one('[name="colour"]:checked').value;
    range.classList.toggle("is-comparing", comparing);
    compare.setAttribute("aria-pressed", String(comparing));
    back.hidden = one(".tc-comparetools").hidden = !comparing;
    for (const block of matrices) {
      const matchPattern = block.dataset.pattern === patternOf(selected);
      for (const cell of all("[data-tone]", block)) {
        cell.hidden = !comparing && cell.dataset.tone !== tone;
        const pick = one(".tc-pick", cell);
        if (pick) {
          pick.hidden = !comparing;
          one("label", cell).hidden = comparing;
        }
      }
      for (const body of all("tbody", block)) {
        for (const row of all("tr[data-size]", body)) {
          row.hidden = comparing
            ? !!sizeFilter.value && row.dataset.size !== sizeFilter.value
            : !one("td:not([hidden]) input", row);
        }
        one("th[scope=rowgroup]", body).colSpan = comparing ? one("thead tr", block).cells.length : 3;
        body.hidden = !one("tr[data-size]:not([hidden])", body);
      }
      block.hidden = (!comparing && !matchPattern) || !one("tbody:not([hidden])", block);
      if (!comparing) one(".ad-tablewrap", block).scrollLeft = 0;
    }
  }

  function choose(code, record = true) {
    changeNotice.hidden = true;
    selected = code;
    code.checked = true;
    const texture = textures.find(el => el.value === code.dataset.colour);
    const tone = tones.find(el => el.value === toneOf(texture));
    tone.checked = texture.checked = true;
    for (const option of textures) option.closest("label").hidden = toneOf(option) !== tone.value;
    one("#tone-title").textContent = labelOf(tone);
    const colour = labelOf(tone) + " · " + labelOf(texture);
    const src = one("img", texture.closest("label")).src;
    const preview = one("img", sample);
    if (preview.src !== src) preview.src = sample.href = src;
    preview.alt = colour;
    detailLink.href = src;
    tables();
    reset.hidden = code === initial;
    const finish = one(".tc-finish th > span", code.closest("tbody")).lastChild.textContent;
    const detail = [colour, finish, formatOf(code), thicknessOf(code), code.value].join(" · ");
    summary.textContent = detail;
    // In the proposal the shared shortlist returns to this exact preview.
    const params = new URLSearchParams({ col: texture.value, sur: finishOf(code), code: code.value });
    const suffix = "?" + params;
    const href = location.pathname + suffix;
    item = {
      id: collection + "-" + code.value, kind: "selection", brand, name: name + " " + code.value,
      sel: detail, href: href + "#sizes", image: src
    };
    site?.saved?.toggle(save, { variant: "secondary", item });
    if (record) history.replaceState(history.state, "", href + location.hash);
    activeQuery = location.search;
    for (const link of document.querySelectorAll(".fb-footer-lang a[lang]")) {
      link.href = (link.lang === "en" ? "en.html" : "./") + (record || location.search ? suffix + "#range" : "");
    }
  }

  function restore() {
    const query = new URLSearchParams(location.search);
    const found = codes.find(el => el.value === query.get("code")) || codes.find(el =>
      el.dataset.colour === query.get("col") && finishOf(el) === query.get("sur"));
    comparing = false;
    choose(found || initial, false);
    if (!found && Array.from(sizeFilter.options).some(option => option.value === query.get("size"))) {
      sizeFilter.value = query.get("size");
      comparing = true;
      tables();
    }
  }
  range.addEventListener("change", event => {
    const input = event.target;
    if (input === sizeFilter) {
      tables();
      return;
    }
    comparing = false;
    const previous = selected;
    if (input.name === "colour") {
      const group = textures.filter(el => toneOf(el) === input.value);
      choose(match(group.find(el => el.dataset.pattern === patternOf(selected)) || group[0]));
    }
    if (input.name === "texture") choose(match(input));
    if (input.name === "article") choose(input);
    else changeNotice.hidden = formatOf(previous) === formatOf(selected) && thicknessOf(previous) === thicknessOf(selected);
  });
  compare.addEventListener("click", () => {
    comparing = !comparing;
    sizeFilter.value = "";
    tables();
    if (comparing) {
      sizesTitle.focus({ preventScroll: true });
      sizesTitle.scrollIntoView({ block: "start" });
    }
  });
  back.addEventListener("click", () => {
    comparing = false;
    tables();
    compare.focus();
  });
  function pictured() {
    comparing = false;
    choose(initial);
  }
  reset.addEventListener("click", () => {
    pictured();
    one('[name="texture"]:checked').focus();
  });
  one(".tc-floor").addEventListener("click", pictured);
  // A jump to a section changes only the fragment. Keep any open size comparison.
  window.addEventListener("popstate", () => {
    if (location.search !== activeQuery) restore();
  });
  restore();
  range.classList.add("is-ready");
  compare.hidden = one(".tc-order").hidden = false;

  // The band owns its state. Keep typed messages and any earlier attached choices.
  all("[data-request]").forEach(link => link.addEventListener("click", () => {
    const kind = link.dataset.request;
    const context = [];
    if (kind === "tile") {
      context.push({ id: "choice:" + item.id, label: brand + " " + name + " · " + item.sel, href: item.href });
    }
    if (kind === "document") {
      const label = one(".ad-download__name", link.closest("li")).textContent;
      const key = link.dataset.file;
      context.push({ id: "choice:" + collection + "-" + key, label, href: location.pathname + "?document=" + key + "#documents" });
    }
    if (kind === "unknown") {
      const row = link.closest("tr");
      const query = new URLSearchParams({
        col: link.dataset.colour, sur: link.closest("tbody").dataset.surface,
        size: row.dataset.size, thickness: row.cells[1].textContent
      });
      context.push({ id: "choice:" + collection + "-" + query, label: name + " · " + link.dataset.question + "?", href: location.pathname + "?" + query + "#sizes" });
    }
    site?.enquiry?.prefill({ type: ["tile", "collection"].includes(kind) ? "samples" : "info", context, focus: true });
  }));

  for (const img of all(".tc-photo img, .tc-sample img, .tc-cut img, .tc-round img, .tc-pieces img")) {
    const fallback = () => {
      const frame = img.parentElement;
      if (!frame || one(".ad-media__msg", frame)) return;
      const text = document.createElement("span");
      text.className = "ad-media__msg";
      text.textContent = range.dataset.pending;
      frame.classList.add("ad-media--empty");
      frame.append(text);
      img.hidden = true;
    };
    img.addEventListener("error", fallback);
    img.addEventListener("load", () => {
      img.hidden = false;
      img.parentElement.classList.remove("ad-media--empty");
      one(".ad-media__msg", img.parentElement)?.remove();
    });
    if (img.complete && !img.naturalWidth) fallback();
  }
})();
