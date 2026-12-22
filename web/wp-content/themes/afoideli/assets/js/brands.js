/* The brand directory (docs/design/pages/BRANDS.md). Without this script the logos and every link are already in the
   page. The script shows the two views, the filters, and the photograph of the brand in hand. While every brand of the
   list is in the page, a name or category narrows the entries in place; when the list is longer than one page, the
   listing route answers the selection (GET /wp-json/afd/v1/listing/brands), so a filter always runs over every brand.
   The selection and the view are kept in the address's fragment, outside the canonical address. */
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
  const views = find(".makers-views");
  const input = find("#maker-query");
  const toggle = find(".makers-filter");
  const options = find(".makers-options");
  const boxes = options ? [...options.querySelectorAll("input")] : [];
  const clear = find('[value="clear"]');
  const empty = find(".makers-empty");
  const status = find(".makers-status");
  const next = find(".makers-next");
  const whole = Number(root.dataset.total) <= Number(root.dataset.shown);
  const languages = [...document.querySelectorAll(".fh-lang[lang]")];
  const mobile = matchMedia("(max-width: 760px)");
  const fold = (s) => s.normalize("NFD").toLowerCase().replace(/ς/g, "σ").replace(/[^\p{L}\p{N}]/gu, "");
  const name = (row) => row.querySelector(".makers-name").textContent;
  const initial = rows.find((row) => feature && row.querySelector("a")?.href === feature.href) || null;
  let visible = [];
  let active = initial;
  let hover;
  let pending;
  let typing = false;
  let asked = 0;

  // A logo that does not load gives way to the name; a photograph leaves its frame empty.
  function missing(image) {
    if (image.matches(".makers-mark")) image.remove();
    else image.hidden = true;
  }
  root.addEventListener("error", (e) => { if (e.target instanceof HTMLImageElement) missing(e.target); }, true);
  for (const img of root.querySelectorAll("img")) if (img.complete && !img.naturalWidth) missing(img);

  // Photograph, caption and link change together, even after quick pointer movement.
  function preview(row) {
    clearTimeout(hover);
    const held = row?.querySelector("template");
    if (!stage || !held || row === active) return;
    active = row;
    const [image, credit] = held.content.cloneNode(true).children;
    pending = image;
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
    }
    image.decode().then(show, () => { if (pending === image) { show(); missing(image); } });
  }
  function bind(row) {
    const link = row.querySelector("a");
    if (!link || row.dataset.bound) return;
    row.dataset.bound = "1";
    link.addEventListener("pointerenter", (e) => {
      if (mobile.matches || e.pointerType !== "mouse") return;
      clearTimeout(hover);
      hover = setTimeout(() => preview(row), 110);
    });
    link.addEventListener("pointerleave", () => clearTimeout(hover));
    link.addEventListener("focus", () => { if (!mobile.matches) preview(row); });
  }
  rows.forEach(bind);

  // The fragment keeps the selection out of the canonical address. Both languages share the category ids. A burst of
  // typing takes one history entry.
  function state() {
    const params = new URLSearchParams();
    if (root.dataset.view === "names") params.set("view", "names");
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
    let count = 0;
    for (const row of rows) {
      row.hidden = !(served || ((!picked.length || picked.some((box) => row.dataset.kinds.split(" ").includes(box.value))) && fold(name(row)).includes(query)));
      if (!row.hidden) count++;
    }
    visible = rows.filter((row) => !row.hidden && row.querySelector("a"));
    if (!visible.includes(active)) preview(visible.includes(initial) ? initial : visible.find((row) => row.querySelector("template")));
    status.textContent = query || picked.length ? (count === 1 ? root.dataset.one : root.dataset.other).replace("%d", count) : "";
    empty.hidden = count > 0;
  }

  function update(mode = "push") {
    clearTimeout(hover);
    for (const button of views.children) button.setAttribute("aria-pressed", button.value === root.dataset.view);
    const query = fold(input.value);
    const picked = boxes.filter((box) => box.checked);
    if (whole || (!query && !picked.length)) {
      if (!whole && !query && !picked.length) {
        ++asked;
        rows = own.slice();
        list.replaceChildren(...rows);
        if (next) next.hidden = false;
      }
      show(query, picked);
    } else {
      ask(input.value.trim(), picked);
    }
    if (toggle) {
      clear.hidden = !picked.length;
      toggle.querySelector("span").textContent = picked.map((box) => box.nextElementSibling.textContent).join(", ") || toggle.dataset.label;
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
    if (!open && focus) toggle.focus();
  }
  if (toggle) {
    toggle.onclick = () => popover(options.hidden);
    options.onchange = () => update();
    clear.onclick = () => {
      for (const box of boxes) box.checked = false;
      update();
      popover(false, true);
    };
    const dismiss = (e) => { if (!options.hidden && !options.contains(e.target) && !toggle.contains(e.target)) popover(false); };
    document.addEventListener("pointerdown", dismiss);
    document.addEventListener("focusin", dismiss);
    document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !options.hidden) popover(false, true); });
  }

  input.oninput = () => update("type");
  input.onblur = () => { typing = false; };
  find(".makers-empty button").onclick = () => {
    for (const box of boxes) box.checked = false;
    input.value = "";
    update();
    input.focus();
  };
  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.isComposing && input.value.trim() && visible[0]) visible[0].querySelector("a").click();
  });
  for (const button of views.children) button.onclick = () => { root.dataset.view = button.value; update(); };

  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    root.dataset.view = params.get("view") === "names" ? "names" : "logos";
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
