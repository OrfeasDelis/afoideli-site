/*
 * Afoi Deli theme: tile-collection.js, loaded on the tile collection family's pages only, after the theme's own scripts
 * (inc/tile-collection.php, through the filter afoideli_page_scripts). The page is complete without it: every colour,
 * texture, size, thickness and code is in the HTML the server sends (views/tile-collection.php).
 *
 * v2 (D-180): the script of the approved proposal of pull request #103 (docs/design/proposals/tile-collection/
 * proposal.js), carried into the theme. It adds the room photographs' count, arrows, captions and viewer; the choice of
 * colour, texture and surface, the colour filter of a long palette, the tile picture in proportion or close-up; the
 * size rows around the choice, the comparison with its size filter; the selection in the page's address and the
 * language links (col, sur, cod; siz); the saved list (AFD.saved.toggle), the request band (AFD.enquiry.prefill), and
 * «Add to board», which asks the Moodboards selection route (D-160) what the selection places and places it on board
 * A or B (AFD.moodboards.add), an exact article or a labelled visual reference.
 * It reads only what the server sent; every word it writes is read from the page or from the site's configuration.
 * Plain script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.tc");
  if (page === null) return;

  const one = (selector, root = page) => (root === null ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null ? [] : Array.from(root.querySelectorAll(selector)));
  const plain = (node) => (node == null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const modified = (event) => event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
  const site = () => w.AFD || {};
  const path = one("input[name=page]")?.value || w.location.pathname;
  const name = plain(one("h1"));
  const brand = plain(one(".tc-brand a"));
  const range = one(".tc-range");
  const room = one(".tc-room");
  const pending = (room && room.dataset.pending) || (range && range.dataset.pending) || "";

  // Room photographs

  const track = one(".tc-track", room);
  const slides = all("a.tc-photo", room);
  const viewer = one(".tc-viewer", room);
  const stage = one(".tc-stage", viewer);
  const bar = one(".tc-bar > span", viewer);
  const counters = all(".tc-arrows [role=status]", room);
  const captions = all(".tc-caption[data-photo]", room);
  const count = (index) => String(index).padStart(2, "0");
  let current = 0;

  /** Shows photograph `index`: the row, the count, the caption under the row and in the viewer, the viewer's picture. */
  function show(index, moveTrack = true) {
    if (slides.length === 0) return;
    current = (index + slides.length) % slides.length;
    if (moveTrack && track !== null) track.scrollLeft = track.clientWidth * current;
    slides.forEach((slide, i) => {
      slide.tabIndex = i === current ? 0 : -1;
    });
    for (const counter of counters) counter.textContent = count(current + 1) + " / " + count(slides.length);
    let caption = null;
    for (const line of captions) {
      const here = Number(line.dataset.photo) === current;
      line.hidden = !here;
      if (here) caption = line;
    }
    if (bar !== null) bar.textContent = plain(caption);
    if (viewer !== null && viewer.open && stage !== null) {
      const picture = one("img", slides[current]);
      if (picture !== null) {
        const copy = picture.cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        copy.removeAttribute("srcset");
        copy.removeAttribute("sizes");
        copy.loading = "eager";
        copy.removeAttribute("fetchpriority");
        copy.hidden = false;
        stage.replaceChildren(copy);
      }
    }
  }

  if (slides.length > 1) {
    for (const controls of all(".tc-arrows", room)) controls.hidden = false;
    for (const button of all("[data-step]", room)) {
      button.addEventListener("click", () => show(current + Number(button.dataset.step)));
    }
    room.addEventListener("keydown", (event) => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key) || event.altKey || event.ctrlKey || event.metaKey) return;
      if (event.target instanceof Element && event.target.closest("a.tc-floor, a.tc-shown-link")) return;
      event.preventDefault();
      show(current + (event.key === "ArrowRight" ? 1 : -1));
      if (track !== null && track.contains(event.target)) slides[current].focus({ preventScroll: true });
    });
    if (track !== null) {
      track.addEventListener("scroll", () => {
        const index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        if (index !== current) show(index, false);
      }, { passive: true });
      if (typeof w.ResizeObserver === "function") new w.ResizeObserver(() => show(current)).observe(track);
    }
  }
  if (slides.length > 0 && track !== null) track.removeAttribute("tabindex");
  show(0);

  if (viewer !== null && typeof viewer.showModal === "function") {
    slides.forEach((slide, index) => {
      slide.addEventListener("click", (event) => {
        if (modified(event)) return;
        event.preventDefault();
        viewer.showModal();
        show(index);
      });
    });
    const close = one(".tc-close", viewer);
    if (close !== null) close.addEventListener("click", () => viewer.close());
    viewer.addEventListener("click", (event) => {
      if (event.target === viewer || event.target === stage) viewer.close();
    });
    viewer.addEventListener("close", () => {
      if (stage !== null) stage.replaceChildren();
      if (slides[current]) slides[current].focus({ preventScroll: true });
    });
  }

  // Failed images

  /** A picture that does not load shows the theme's placeholder with «Εικόνα σε αναμονή», as the proposal does. */
  function guard(img) {
    const fallback = () => {
      const frame = img.closest(".tc-sample") || img.parentElement;
      if (frame === null || one(".ad-media__msg", frame) !== null || pending === "") return;
      const text = d.createElement("span");
      text.className = "ad-media__msg";
      text.textContent = pending;
      frame.classList.add("ad-media--empty");
      frame.append(text);
      img.hidden = true;
    };
    img.addEventListener("error", fallback);
    img.addEventListener("load", () => {
      img.hidden = false;
      const frame = img.closest(".tc-sample") || img.parentElement;
      if (frame === null) return;
      frame.classList.remove("ad-media--empty");
      const text = one(".ad-media__msg", frame);
      if (text !== null) text.remove();
    });
    if (img.complete && img.getAttribute("src") && !img.naturalWidth) fallback();
  }
  for (const img of all(".tc-photo img, .tc-sample img, .tc-cut img, .tc-round img, .tc-pieces img")) guard(img);

  const collection = page.dataset.id;
  const itemName = [brand, name].join(" ");
  let article = null;

  // A deliberate request replaces any earlier attachment, preserving the visitor's message.
  for (const link of all("[data-request]")) {
    link.addEventListener("click", event => {
      if (modified(event)) return;
      const kind = link.dataset.request;
      if (kind === "tile" && !article) return;
      event.preventDefault();
      const request = { type: link.dataset.type || "info", focus: true };
      if (kind === "collection") {
        // The form already knows its page. The collection is a subject, never a saved item.
        request.notes = [itemName];
      } else {
        const query = new URL(link.href).search;
        const subject = kind === "tile" ? article.sel : kind === "document"
          ? plain(one(".ad-download__name", link.closest("li"))) : link.dataset.question + "?";
        request.context = [{
          id: "choice:" + (kind === "tile" ? article.id : collection + "-" + query.slice(1)),
          label: itemName + " · " + subject,
          href: kind === "tile" ? article.href : path + query
        }];
      }
      site().enquiry?.prefill(request);
      if (location.hash !== "#enquiry") history.pushState(null, "", "#enquiry");
      one("#enquiry").scrollIntoView();
    });
  }

  if (!range) return;
  const sample = one(".tc-sample");
  const detailView = one(".tc-detail-view");
  // The tile picture opens whole.
  if (detailView !== null && typeof detailView.showModal === "function") {
    if (sample !== null && sample.localName === "a") {
      sample.addEventListener("click", (event) => {
        if (modified(event)) return;
        event.preventDefault();
        const picture = one("img", sample);
        if (picture === null) return;
        const copy = picture.cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        copy.removeAttribute("srcset");
        copy.removeAttribute("sizes");
        copy.loading = "eager";
        copy.hidden = false;
        const detailBar = one(".tc-bar > span", detailView);
        if (detailBar !== null) detailBar.textContent = picture.alt;
        const detailStage = one(".tc-stage", detailView);
        if (detailStage !== null) detailStage.replaceChildren(copy);
        detailView.showModal();
      });
    }
    const close = one(".tc-close", detailView);
    if (close !== null) close.addEventListener("click", () => detailView.close());
    detailView.addEventListener("click", (event) => {
      if (event.target === detailView || (event.target instanceof Element && event.target.classList.contains("tc-stage"))) detailView.close();
    });
    detailView.addEventListener("close", () => {
      const detailStage = one(".tc-stage", detailView);
      if (detailStage !== null) detailStage.replaceChildren();
    });
  }

  const tones = all('[name="colour"]');
  const textures = all('[name="texture"]');
  const surfaces = all('[name="surface"]');
  const codes = all('[name="article"]');
  const matrices = all(".tc-matrix");
  const filter = one(".tc-comparetools select");
  const reset = one(".tc-reset");
  const compare = one(".tc-compare");
  const back = one(".tc-back");
  const expand = one(".expand-sizes");
  const notice = one(".tc-changed");
  const search = one(".find-colour input");
  const invalid = one(".invalid-link");
  const row = code => code.closest("tr");
  const surface = code => code.closest("tbody").dataset.surface;
  const option = input => input.closest("label");
  for (const el of tones) {
    option(el).title = plain(one(".tc-name", option(el)));
    if (tones.length === 1) el.disabled = true;
  }
  const tone = input => input?.closest("label").dataset.base || input?.value;
  const byId = id => (textures.length ? textures : tones).find(input => input.value === id);
  const colourOf = code => byId(code.dataset.colour);
  const initial = codes.find(code => code.value === range.dataset.first);
  const first = initial ? colourOf(initial) : [...textures, ...tones].find(input => input.checked) || tones[0];
  const queryFor = code => new URLSearchParams({ col: code.dataset.colour, sur: surface(code), cod: code.value });
  const findCode = query => codes.find(code => code.value === query.get("cod") &&
    surface(code) === query.get("sur") && code.dataset.colour === query.get("col"));
  let choice = first;
  let selected = initial;
  let comparing = false;
  let expanded = false;

  // The drawing only uses unambiguous printed rectangles. A named shape or an
  // unparsed format stays a close-up. The viewer always opens the entire source.
  const material = one(".tc-material");
  const modes = one(".view-modes");
  const picture = one(".tc-sample img");
  const boardAction = one(".board-action");
  let detail = false;
  function showFormat() {
    if (!modes || !picture) return;
    const size = selected ? row(selected).dataset.size : "";
    const match = /^(\d+(?:[.,]\d+)?)\s*[x×]\s*(\d+(?:[.,]\d+)?)(?:\s*cm)?(?:\s+-\s+\d+"x\d+"(?:\s+Grip)?)?$/iu.exec(size);
    const ratio = match && Number(match[1].replace(",", ".")) / Number(match[2].replace(",", "."));
    modes.hidden = !ratio;
    material.classList.toggle("proportional", Boolean(ratio && !detail));
    material.style.setProperty("--ratio", ratio || 1);
    for (const button of all("[data-view]", modes)) {
      button.setAttribute("aria-pressed", String(detail === (button.dataset.view === "detail")));
    }
  }
  for (const button of all("[data-view]", modes)) {
    button.addEventListener("click", () => { detail = button.dataset.view === "detail"; showFormat(); });
  }
  function loaded() {
    sample.classList.remove("is-loading");
    if (boardAction) boardAction.hidden = !picture.naturalWidth;
  }
  picture?.addEventListener("load", loaded);
  picture?.addEventListener("error", loaded);

  function showColour() {
    const base = tones.find(input => input.value === tone(choice));
    if (base) base.checked = true;
    if (choice) choice.checked = true;
    for (const texture of textures) option(texture).hidden = tone(texture) !== tone(choice);
    const title = one("#tone-title");
    const label = base ? plain(one(".tc-name", option(base))) : "";
    if (title) title.textContent = label;
    const texture = choice?.dataset.pattern;
    const words = [label, texture].filter(Boolean).join(" · ");
    const chip = choice && one("img", option(choice));
    const src = selected?.dataset.picture || chip?.src;
    if (picture && !src) {
      picture.removeAttribute("srcset");
      picture.removeAttribute("src");
      sample.removeAttribute("href");
      picture.dispatchEvent(new Event("error"));
    }
    const alt = selected?.dataset.pictureAlt || words;
    if (picture && src) {
      if (picture.src !== src) {
        sample.classList.add("is-loading");
        const sources = selected?.dataset.pictureSrcset || chip?.srcset;
        if (sources) picture.srcset = sources;
        else picture.removeAttribute("srcset");
        picture.src = src;
      }
      sample.href = src;
      picture.alt = alt;
    }
    if (boardAction) boardAction.hidden = !src || !picture || (picture.complete && !picture.naturalWidth);
    showFormat();
    if (reset) reset.hidden = choice === first && selected === initial;
    const order = one(".tc-order");
    if (order) order.hidden = !selected;
    article = null;
    if (!selected) return;
    const heading = one(".tc-finish th > span", selected.closest("tbody"));
    const line = [words, plain(heading?.lastChild),
      row(selected).dataset.size, plain(row(selected).cells[1]), selected.value].filter(Boolean).join(" · ");
    one("[data-article-status]").textContent = line;
    article = { id: collection + "-" + selected.value, kind: "selection", brand, name: name + " " + selected.value,
      sel: line, href: path + "?" + queryFor(selected) };
    if (src) article.image = src;
    site().saved?.toggle(one(".tc-save"), {
      variant: "secondary", item: article, swatches: chip ? [{src: chip.src, name: words}] : []
    });
  }

  // One matrix serves the single-surface view, full comparison and no-script page.
  function tables() {
    if (!matrices.length) return;
    range.classList.toggle("is-comparing", comparing);
    if (compare) compare.hidden = comparing;
    if (back) back.hidden = !comparing;
    one(".tc-comparetools").hidden = !comparing;
    const available = new Set(codes.filter(code => colourOf(code) === choice).map(surface));
    const picker = one(".finish-picker");
    if (picker) picker.hidden = comparing || !selected || !available.size;
    for (const input of surfaces) {
      option(input).hidden = !available.has(input.value);
      input.checked = !!selected && input.value === surface(selected);
      input.disabled = available.size === 1;
    }
    const rows = [];
    for (const block of matrices) {
      const match = (block.dataset.pattern || "") === (choice?.dataset.pattern || "");
      block.hidden = !comparing && !match;
      if (block.hidden) continue;
      for (const cell of all("[data-tone]", block)) {
        cell.hidden = !comparing && cell.dataset.tone !== tone(choice);
        const label = one("label", cell);
        if (label) {
          label.hidden = comparing;
          one(".tc-pick", cell).hidden = !comparing;
        }
      }
      for (const body of all("tbody", block)) {
        const sameFinish = !selected || body.dataset.surface === surface(selected);
        for (const line of all("[data-size]", body)) {
          line.hidden = comparing ? !!filter.value && filter.value !== line.dataset.siz :
            !sameFinish || !one(selected ? "td:not([hidden]) input" : "td:not([hidden]) .tc-query", line);
          if (!line.hidden && !comparing) rows.push(line);
        }
        const head = one("th[scope=rowgroup]", body);
        if (head) head.colSpan = comparing ? one("thead tr", block).cells.length : 3;
        body.hidden = !one("[data-size]:not([hidden])", body);
      }
      block.hidden = !one("tbody:not([hidden])", block);
      if (!comparing) one(".ad-tablewrap", block).scrollLeft = 0;
    }
    expand.hidden = comparing || rows.length <= 6 || !selected;
    expand.setAttribute("aria-expanded", String(expanded));
    if (!expand.hidden && !expanded) {
      const start = Math.max(0, Math.min(rows.length - 6, rows.indexOf(row(selected)) - 2));
      rows.forEach((tr, i) => { tr.hidden = i < start || i >= start + 6; });
    }
  }
  function address(write = true) {
    const params = comparing && filter.value ? new URLSearchParams({siz: filter.value}) :
      selected ? queryFor(selected) : new URLSearchParams();
    const search = params.size ? "?" + params : "";
    if (write) {
      history.replaceState(history.state, "", location.pathname + search + location.hash);
      lastQuery = search;
    }
    for (const link of d.querySelectorAll(".fh-lang, .fb-footer-lang a[lang]")) {
      const url = new URL(link.href);
      url.search = search;
      url.hash = comparing ? "sizes" : search && (write || location.hash) ? "range" : "";
      link.href = url.href;
    }
  }
  function choose(input, code, automatic = false, write = true) {
    const prior = selected;
    if (!prior || !code || choice !== input || surface(prior) !== surface(code)) expanded = false;
    choice = input;
    selected = code;
    comparing = false;
    if (code) code.checked = true;
    else for (const el of codes) el.checked = false;
    if (invalid) invalid.hidden = true;
    if (notice) notice.hidden = !automatic || !prior || !code ||
      (row(prior).dataset.size === row(code).dataset.size && row(prior).dataset.thk === row(code).dataset.thk);
    showColour();
    tables();
    address(write);
  }
  function closestCode(options) {
    if (!selected) return options[0];
    const sameSize = options.filter(code => row(code).dataset.size === row(selected).dataset.size);
    const sameGauge = sameSize.filter(code => row(code).dataset.thk === row(selected).dataset.thk);
    return sameGauge.find(code => surface(code) === surface(selected)) || sameGauge[0] || sameSize[0] || options[0];
  }
  function filterPalette() {
    if (!search) return;
    const term = search.value.toLowerCase().trim();
    for (const el of tones) option(el).hidden = !plain(one(".tc-name", option(el))).toLowerCase().includes(term);
    one(".empty-palette").hidden = tones.some(el => !option(el).hidden);
  }
  if (search) {
    search.parentElement.hidden = false;
    search.addEventListener("input", filterPalette);
    search.addEventListener("keydown", event => {
      if (event.shiftKey || !["Tab", "ArrowDown", "Enter"].includes(event.key)) return;
      const matches = tones.filter(el => !el.disabled && !option(el).hidden);
      const next = matches.find(el => el.checked) || matches[0];
      if (!next) return;
      event.preventDefault();
      if (event.key === "Enter") next.click();
      next.focus();
    });
  }
  function clearSearch() {
    if (search) { search.value = ""; filterPalette(); }
  }
  function revealChoice() {
    const active = one(".tc-slab input:checked");
    const grid = one(".extended .tc-slabs");
    if (grid && active) {
      const bounds = active.getBoundingClientRect();
      const area = grid.getBoundingClientRect();
      if (bounds.top < area.top || bounds.bottom > area.bottom) grid.scrollTop += bounds.top - area.top - 8;
    }
  }
  range.addEventListener("change", event => {
    const input = event.target;
    if (input === filter) { tables(); address(); return; }
    if (input.name === "article") { choose(colourOf(input), input); return; }
    if (input.name === "surface") {
      const group = codes.filter(code => colourOf(code) === choice && surface(code) === input.value);
      choose(choice, closestCode(group), true);
      return;
    }
    if (!["colour", "texture"].includes(input.name)) return;
    let next = input;
    if (input.name === "colour" && textures.length) {
      const group = textures.filter(el => tone(el) === input.value && !el.disabled);
      next = group.find(el => el.dataset.pattern === choice.dataset.pattern) || group[0];
    }
    choose(next, closestCode(codes.filter(code => colourOf(code) === next)), true);
    revealChoice();
  });
  reset?.addEventListener("click", () => {
    detail = false;
    clearSearch();
    choose(first, initial);
    revealChoice();
    one('.tc-slab input:checked')?.focus();
  });
  expand?.addEventListener("click", () => { expanded = !expanded; tables(); });
  function focusSelection() {
    revealChoice();
    selected?.focus({preventScroll:true});
    selected?.scrollIntoView({block:"center"});
  }
  for (const code of codes) {
    const pick = d.createElement("button");
    pick.type = "button";
    pick.className = "tc-pick";
    pick.textContent = code.value;
    pick.setAttribute("aria-label", code.getAttribute("aria-label"));
    code.closest("td").append(pick);
    pick.addEventListener("click", () => {
      clearSearch();
      choose(colourOf(code), code);
      focusSelection();
    });
  }
  compare?.addEventListener("click", () => {
    comparing = true;
    filter.value = "";
    tables();
    address();
    one("#sizes-title").focus({preventScroll:true});
    one("#sizes").scrollIntoView();
  });
  back?.addEventListener("click", () => {
    comparing = false;
    tables();
    address();
    revealChoice();
    compare.focus();
  });
  for (const link of all(".tc-floor")) {
    link.addEventListener("click", event => {
      if (modified(event)) return;
      const code = findCode(new URL(link.href).searchParams);
      if (!code) return;
      event.preventDefault();
      clearSearch();
      choose(colourOf(code), code);
      revealChoice();
      history.pushState(null, "", "#range");
      range.scrollIntoView();
      one(".tc-slab input:checked")?.focus({preventScroll:true});
    });
  }

  // «Add to board» (D-180): the Moodboards selection route (D-160) answers what the selection places, an exact article
  // or a visual reference; the dialog says which before anything is added, then places it on board A or B.
  const dialog = one(".board-dialog");
  const openBoard = one(".board-open");
  // The Moodboards store and its configuration load after this script: both are read when they are used.
  const config = () => (site().config && site().config.moodboards) || null;
  if (dialog && openBoard && typeof dialog.showModal === "function") {
    const status = one("[role=status]", dialog);
    const link = one(".board-link", dialog);
    const pair = one(".board-pair", dialog);
    const note = one(".reference", dialog);
    let answer = null;
    openBoard.addEventListener("click", async () => {
      const settings = config();
      const words = (settings && settings.words) || {};
      if (settings && settings.board) link.href = settings.board;
      const preview = one("img", dialog);
      preview.src = picture.currentSrc || picture.src;
      one("b", dialog).textContent = article?.sel || picture.alt;
      note.hidden = true;
      pair.hidden = true;
      link.hidden = true;
      status.textContent = words.loading || "";
      dialog.showModal();
      const params = new URLSearchParams({ lang: settings?.lang || "", sel: selected ? "?" + queryFor(selected) : "", v: String(settings?.build ?? ""), collection });
      try {
        if (!settings || !site().moodboards) throw new Error("no boards");
        const response = await fetch(settings.route + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
        answer = response.ok ? await response.json() : { found: false };
      } catch {
        answer = { found: false };
      }
      if (!dialog.open) return;
      if (!answer.found || !Array.isArray(answer.choices) || !answer.choices.length) {
        status.textContent = words.none || "";
        return;
      }
      status.textContent = "";
      note.hidden = !!answer.exact;
      pair.hidden = false;
      one("button", pair).focus();
    });
    one(".tc-close", dialog).addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", event => { if (event.target === dialog) dialog.close(); });
    for (const button of all("[data-board]", dialog)) button.addEventListener("click", () => {
      if (!answer || !answer.found) return;
      const board = Number(button.dataset.board);
      let placed = 0;
      for (const choice of answer.choices) if (site().moodboards.add({ entry: answer.entry, choice }, { board })) placed++;
      status.textContent = placed ? status.dataset.added + " " + (board ? "B" : "A") + "." : status.dataset.full;
      pair.hidden = !!placed;
      link.hidden = !placed;
      if (placed) link.focus();
    });
  }
  function restore() {
    const query = new URLSearchParams(location.search);
    const requested = ["col", "sur", "cod"].every(key => query.getAll(key).length === 1) && findCode(query);
    const code = requested || initial;
    clearSearch();
    choose(code ? colourOf(code) : first, code, false, false);
    if (invalid && !requested && (query.has("cod") || (query.has("col") && !query.has("siz")) || (query.has("sur") && !query.has("siz")))) invalid.hidden = false;
    if (filter && query.size === 1 && query.has("siz") && [...filter.options].some(o => o.value && o.value === query.get("siz"))) {
      filter.value = query.get("siz");
      comparing = true;
      tables();
      address(false);
    }
    revealChoice();
  }
  w.addEventListener("popstate", () => {
    if (location.search !== lastQuery) restore();
    lastQuery = location.search;
  });
  let lastQuery = location.search;
  range.classList.add("is-ready");
  restore();
})();
