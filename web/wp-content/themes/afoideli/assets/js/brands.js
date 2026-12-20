/* The brand directory (docs/design/pages/BRANDS.md), carried from the merged design (docs/design/proposals/brands/,
   #75). Without this script the A–Z index and every link are already in the page. The script shows the two views, the
   opening picture's controls and the filters. While every brand of the list is in the page, a name or category
   narrows the entries in place; when the list is longer than one page, the listing route answers the selection
   (GET /wp-json/afd/v1/listing/brands), so a filter always runs over every brand. The selection and the view are kept
   in the address's fragment, outside the canonical address. */
(() => {
  "use strict";
  const root = document.querySelector(".makers");
  if (!root) return;
  const find = (selector) => root.querySelector(selector);
  const list = find("#maker-list");
  let rows = [...list.children];
  const own = rows.slice();
  const stage = find(".makers-stage");
  const frame = find(".makers-frame");
  const feature = find(".makers-feature");
  const steps = find(".makers-step");
  const views = find(".makers-views");
  const input = find("#maker-query");
  const erase = find(".makers-search button");
  const toggle = find(".makers-filter");
  const options = find(".makers-options");
  const boxes = options ? [...options.querySelectorAll("input")] : [];
  const chips = find(".makers-chips");
  const clear = find('[value="clear"]');
  const empty = find(".makers-empty");
  const status = find(".makers-status");
  const next = find(".makers-next");
  const whole = Number(root.dataset.total) <= Number(root.dataset.shown);
  const languages = [...document.querySelectorAll("footer a[hreflang]")];
  const mobile = matchMedia("(max-width: 760px)");
  const fold = (s) => s.normalize("NFD").toLowerCase().replace(/ς/g, "σ").replace(/[^\p{L}\p{N}]/gu, "");
  const name = (row) => row.querySelector(".makers-name").textContent;
  const initial = rows.find((row) => row.querySelector("a") && feature && row.querySelector("a").href === feature.href) || null;
  const sizes = frame ? frame.querySelector("img").getAttribute("sizes") || "" : "";
  let visible = [];
  let active = initial;
  if (active) active.setAttribute("data-preview", "");
  let hover;
  let pending;
  let typing = false;
  let asked = 0;

  // A missing file never strands a link, leaves a broken logo or changes a card's size.
  function missing(image) {
    if (image.matches(".makers-mark")) {
      image.nextElementSibling.classList.remove("ad-sr");
      image.remove();
    } else if (image.closest(".makers-frame, .makers-shot")) {
      image.hidden = true;
      if (!image.nextElementSibling) image.after(find("#maker-pending").content.cloneNode(true));
    }
  }
  root.addEventListener("error", (e) => { if (e.target instanceof HTMLImageElement) missing(e.target); }, true);
  for (const img of root.querySelectorAll("img")) if (img.complete && !img.naturalWidth) missing(img);

  // Photo, caption, logo and link change together, even after quick pointer movement. The picture's candidates are
  // the ones the server printed for the stage (data-stage), never made here.
  function preview(row, announce = false) {
    clearTimeout(hover);
    if (!stage || !row || row === active || stage.hidden) return;
    const shot = row.querySelector(".makers-shot img");
    if (!shot) return;
    if (active) active.removeAttribute("data-preview");
    active = row;
    row.setAttribute("data-preview", "");
    const image = shot.cloneNode();
    image.hidden = false;
    image.removeAttribute("loading");
    if (shot.dataset.stage) {
      image.srcset = shot.dataset.stage;
      image.sizes = sizes;
    }
    pending = image;
    const credit = row.querySelector("template").content.firstElementChild.cloneNode(true);
    function show() {
      if (pending !== image) return;
      const previous = frame.lastElementChild;
      if (previous instanceof HTMLImageElement && image.naturalWidth && !matchMedia("(prefers-reduced-motion: reduce)").matches) {
        previous.alt = "";
        frame.replaceChildren(previous, image);
        const discard = () => previous.remove();
        image.addEventListener("animationend", discard, { once: true });
        image.addEventListener("animationcancel", discard, { once: true });
      } else {
        frame.replaceChildren(image);
      }
      feature.setAttribute("href", row.querySelector("a").getAttribute("href"));
      feature.querySelector(".makers-credit").replaceWith(credit);
      const work = credit.querySelector(".makers-work");
      if (announce) stage.querySelector("[role=status]").textContent = name(row) + (work ? " · " + work.textContent : "");
    }
    image.decode().then(show, () => {
      if (pending !== image) return;
      show();
      missing(image);
    });
  }

  const pictured = () => visible.filter((row) => row.querySelector(".makers-shot img"));
  function step(direction) {
    const shown = pictured();
    const n = shown.length;
    if (n > 1) preview(shown[(shown.indexOf(active) + direction + n) % n], true);
  }
  if (stage) {
    for (const button of steps.children) button.onclick = () => step(Number(button.value));
    stage.addEventListener("keydown", (e) => {
      if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
        e.preventDefault();
        step(e.key === "ArrowRight" ? 1 : -1);
      }
    });
    let start;
    frame.addEventListener("pointerdown", (e) => { if (e.isPrimary && e.pointerType === "touch") start = e.clientX; });
    frame.addEventListener("pointercancel", () => { start = undefined; });
    frame.addEventListener("pointerup", (e) => {
      if (start !== undefined && Math.abs(e.clientX - start) > 40) {
        step(e.clientX < start ? 1 : -1);
        // A sideways swipe does not also open the maker.
        const suppress = (click) => click.preventDefault();
        frame.addEventListener("click", suppress, { once: true });
        setTimeout(() => frame.removeEventListener("click", suppress), 350);
      }
      start = undefined;
    });
  }
  function bind(row) {
    const link = row.querySelector("a");
    if (!link || row.dataset.bound) return;
    row.dataset.bound = "1";
    link.addEventListener("pointerenter", (e) => {
      if (!mobile.matches && e.pointerType === "mouse" && stage && !stage.hidden) {
        clearTimeout(hover);
        hover = setTimeout(() => preview(row), 110);
      }
    });
    link.addEventListener("pointerleave", () => clearTimeout(hover));
    link.addEventListener("focus", () => { if (!mobile.matches) preview(row); });
  }
  rows.forEach(bind);

  // The fragment keeps the selection out of the canonical address. Both languages share the category ids. A burst of
  // typing takes one history entry.
  function state() {
    const params = new URLSearchParams();
    if (root.dataset.view === "gallery") params.set("view", "gallery");
    if (input.value) params.set("q", input.value);
    for (const box of boxes) if (box.checked) params.append("category", box.value);
    return [...params].length ? "#" + params : "";
  }

  // A list longer than one page: the server answers a selection over every brand.
  async function ask(query, picked) {
    const ticket = ++asked;
    const url = new URL(root.dataset.listing, location.href);
    url.searchParams.set("lang", root.dataset.lang);
    url.searchParams.set("views", "brand");
    url.searchParams.set("limit", "48");
    url.searchParams.set("v", root.dataset.build);
    if (query) url.searchParams.set("q", query);
    if (picked.length) url.searchParams.set("category", picked.map((box) => box.dataset.choice).join(","));
    try {
      const answer = await fetch(url, { headers: { Accept: "application/json" } });
      const body = await answer.json();
      if (ticket !== asked) return;
      const template = document.createElement("template");
      template.innerHTML = body.views && body.views.brand ? body.views.brand.html || "" : "";
      rows = [...template.content.children];
      rows.forEach(bind);
      list.replaceChildren(...rows);
      if (next) next.hidden = true;
      show(query, picked, true);
    } catch {
      if (ticket === asked) status.textContent = "";
    }
  }

  function show(query, picked, served = false) {
    let last = "";
    let count = 0;
    for (const row of rows) {
      const match = served || ((!picked.length || picked.some((box) => row.dataset.kinds.split(" ").includes(box.value))) && fold(name(row)).includes(query));
      row.hidden = !match;
      if (row.hidden) continue;
      const letter = row.querySelector(".makers-letter");
      const first = fold(name(row)).charAt(0).toUpperCase();
      letter.textContent = last === first ? "" : first;
      last = first;
      count++;
    }
    visible = rows.filter((row) => !row.hidden && row.querySelector("a"));
    const gallery = root.dataset.view === "gallery";
    if (stage) {
      stage.hidden = gallery || !pictured().length;
      steps.hidden = pictured().length < 2;
      if (!visible.includes(active)) preview(visible.includes(initial) ? initial : pictured()[0]);
    }
    status.textContent = query || picked.length ? (count === 1 ? root.dataset.one : root.dataset.other).replace("%d", count) : "";
    empty.hidden = count > 0;
  }

  function update(mode = "push") {
    clearTimeout(hover);
    for (const button of views.children) button.setAttribute("aria-pressed", button.value === root.dataset.view);
    const query = fold(input.value);
    erase.hidden = !input.value;
    input.parentElement.classList.toggle("has-text", !erase.hidden);
    const picked = boxes.filter((box) => box.checked);
    if (whole || (!query && !picked.length)) {
      if (!whole && rows !== own && !query && !picked.length) {
        rows = own.slice();
        list.replaceChildren(...rows);
        if (next) next.hidden = false;
      }
      show(query, picked);
    } else {
      ask(input.value.trim(), picked);
    }
    if (toggle) {
      clear.disabled = !picked.length;
      toggle.querySelector("span").hidden = !picked.length;
      toggle.querySelector("span").textContent = picked.length;
      for (const old of chips.querySelectorAll("button")) old.remove();
      chips.hidden = !picked.length;
      for (const box of picked) {
        const chip = chips.querySelector("template").content.firstElementChild.cloneNode(true);
        chip.querySelector("span").textContent = box.nextElementSibling.textContent;
        chip.setAttribute("aria-label", clear.textContent + " · " + chip.textContent);
        chip.onclick = () => { box.checked = false; update(); toggle.focus({ preventScroll: true }); };
        chips.append(chip);
      }
      if (!options.hidden) popover(true);
    }
    const hash = state();
    for (const link of languages) link.hash = hash;
    if (mode !== "restore" && location.hash !== hash) {
      const method = mode === "type" && typing ? "replaceState" : "pushState";
      history[method](null, "", location.pathname + location.search + hash);
    }
    typing = mode === "type";
  }

  function popover(open, focus = false) {
    if (!toggle) return;
    toggle.setAttribute("aria-expanded", open);
    options.hidden = !open;
    if (open) {
      options.style.removeProperty("max-height");
      const rect = toggle.getBoundingClientRect();
      const header = document.querySelector(".header");
      const above = rect.top - (header ? header.offsetHeight : 0);
      const below = window.innerHeight - rect.bottom;
      const up = below < options.offsetHeight + 16 && above > below;
      options.classList.toggle("above", up);
      options.style.maxHeight = Math.min(430, (up ? above : below) - 16) + "px";
    } else {
      options.style.removeProperty("max-height");
      if (focus) toggle.focus();
    }
  }
  if (toggle) {
    toggle.onclick = () => popover(options.hidden);
    find('[value="done"]').onclick = () => popover(false, true);
    options.onchange = () => update();
    clear.onclick = () => {
      for (const box of boxes) box.checked = false;
      update();
      find('[value="done"]').focus();
    };
    const dismiss = (e) => { if (!options.hidden && !options.contains(e.target) && !toggle.contains(e.target)) popover(false); };
    document.addEventListener("pointerdown", dismiss);
    document.addEventListener("focusin", dismiss);
    document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !options.hidden) popover(false, true); });
    const reposition = () => { if (!options.hidden) popover(true); };
    window.addEventListener("resize", reposition);
    window.addEventListener("scroll", reposition, { passive: true });
  }

  erase.onclick = () => { input.value = ""; update(); input.focus(); };
  input.oninput = () => update("type");
  input.onblur = () => { typing = false; };
  find(".makers-empty button").onclick = () => {
    for (const box of boxes) box.checked = false;
    erase.click();
  };
  root.addEventListener("keydown", (e) => {
    const from = e.target.closest("#maker-list li");
    if (e.target !== input && !from) return;
    if (e.key === "Escape") {
      e.preventDefault();
      erase.click();
    } else if (e.key === "Enter" && e.target === input && !e.isComposing) {
      if (input.value.trim() && visible[0]) visible[0].querySelector("a").click();
    } else if (visible.length && ["ArrowUp", "ArrowDown"].includes(e.key)) {
      e.preventDefault();
      const i = from ? visible.indexOf(from) : e.key === "ArrowUp" ? visible.length : -1;
      const target = visible[i + (e.key === "ArrowUp" ? -1 : 1)];
      (target ? target.querySelector("a") : input).focus();
    }
  });
  for (const button of views.children) button.onclick = () => { root.dataset.view = button.value; update(); };

  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    root.dataset.view = params.get("view") === "gallery" ? "gallery" : "index";
    input.value = (params.get("q") || "").slice(0, input.maxLength);
    const chosen = params.getAll("category");
    for (const box of boxes) box.checked = chosen.includes(box.value);
    popover(false);
    update("restore");
  }
  window.addEventListener("popstate", restore);
  views.hidden = find(".makers-tools").hidden = false;
  restore();
})();
