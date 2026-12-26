/* A maker's page (docs/design/pages/BRAND.md), carried from the merged design (docs/design/proposals/brand/, #77).
   Without this script the rooms' first picture, every collection of the page and a plain link to the next page are in
   the HTML. The script adds the manual gallery (arrows, keys, swipe, a horizontal trackpad gesture; no timer), the
   categories or looks, the search and the two views. While every collection of the maker is in the page they narrow
   it in place; otherwise the listing route (GET /wp-json/afd/v1/listing/brand?sub=<slug>) answers over all of them,
   a batch at a time, and «More» asks it for the next batch. The choices live in the fragment.

   For a later pull request: AFD.brand.entry(element) gives the Moodboards entry of the collection card or room that
   holds the element, { id, name, brandName, href }, the shape AFD.moodboards.add({ entry, choice }) expects
   (assets/js/moodboards-store.js, #86). Nothing here adds to a board. */
(() => {
  "use strict";
  const AFD = (window.AFD = window.AFD || {});
  AFD.brand = Object.freeze({
    entry(element) {
      const holder = element && element.closest("[data-collection]");
      if (!holder) return null;
      const link = holder.matches("a") ? holder : holder.querySelector("a");
      const name = holder.querySelector("h3, .maker-caption .type-body");
      return {
        id: holder.dataset.collection,
        name: name ? name.textContent.trim() : "",
        brandName: holder.dataset.brandName || (document.querySelector(".maker-identity h1") || {}).textContent || "",
        href: link ? link.href : "",
      };
    },
  });

  const root = document.querySelector(".maker");
  if (!root) return;
  const find = (selector) => root.querySelector(selector);
  const all = (selector) => [...root.querySelectorAll(selector)];

  function missing(image) {
    if (!image.closest(".maker-photo, .maker-tile") || image.hidden) return;
    image.hidden = true;
    image.after(find("#maker-pending").content.cloneNode(true));
  }
  root.addEventListener("error", (e) => { if (e.target instanceof HTMLImageElement) missing(e.target); }, true);
  all("img").forEach((img) => { if (img.complete && !img.naturalWidth) missing(img); });

  // ------------------------------------------------------------------------------------------- the rooms
  const stage = find(".maker-stage");
  const slides = all(".maker-slide");
  const arrows = find(".maker-arrows");
  let kind = "";
  let active = 0;
  let scenes = slides.map((_, i) => i);
  function show(index, announce = true) {
    active = index;
    slides.forEach((slide, i) => { slide.hidden = i !== index; });
    if (arrows) arrows.hidden = scenes.length < 2;
    if (announce && stage) {
      stage.dataset.changed = "";
      stage.querySelector("[role=status]").textContent = slides[index].textContent.trim();
    }
  }
  function selectScenes(index = 0) {
    if (!slides.length) return;
    scenes = slides.map((_, i) => i).filter((i) => !kind || slides[i].dataset.kind === kind);
    if (!scenes.length) scenes = slides.map((_, i) => i);
    show(scenes.includes(index) ? index : scenes[0], false);
  }
  function step(delta) {
    const current = scenes.indexOf(active);
    show(scenes[(current + delta + scenes.length) % scenes.length]);
    remember();
  }
  if (stage && slides.length > 1) {
    for (const button of arrows.children) button.addEventListener("click", () => step(Number(button.value)));
    stage.addEventListener("keydown", (e) => {
      if (e.altKey || e.ctrlKey || e.metaKey || (e.key !== "ArrowLeft" && e.key !== "ArrowRight")) return;
      e.preventDefault();
      step(e.key === "ArrowRight" ? 1 : -1);
      if (e.target.closest(".maker-slide")) slides[active].focus();
    });
    // One deliberate horizontal trackpad gesture moves one room; vertical scrolling is left alone.
    let distance = 0;
    let lastWheel = 0;
    let advanced = false;
    stage.addEventListener("wheel", (e) => {
      if (scenes.length < 2 || e.ctrlKey || Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
      if (e.cancelable) e.preventDefault();
      if (e.timeStamp - lastWheel > 180) { distance = 0; advanced = false; }
      lastWheel = e.timeStamp;
      distance += e.deltaX * (e.deltaMode === 1 ? 16 : e.deltaMode === 2 ? stage.clientWidth : 1);
      if (!advanced && Math.abs(distance) >= 48) {
        advanced = true;
        const focused = document.activeElement.matches(".maker-slide");
        step(Math.sign(distance));
        if (focused) slides[active].focus({ preventScroll: true });
      }
    }, { passive: false });
    let start;
    stage.addEventListener("touchstart", (e) => { start = e.touches.length === 1 && e.target.closest(".maker-photo") ? e.touches[0] : null; }, { passive: true });
    stage.addEventListener("touchcancel", () => { start = null; });
    stage.addEventListener("touchend", (e) => {
      if (!start) return;
      const dx = e.changedTouches[0].clientX - start.clientX;
      const dy = e.changedTouches[0].clientY - start.clientY;
      start = null;
      if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) {
        if (e.cancelable) e.preventDefault();
        step(dx < 0 ? 1 : -1);
      }
    }, { passive: false });
  }

  // ------------------------------------------------------------------------------------------- the range
  const range = find(".maker-range");
  const languages = [...document.querySelectorAll("footer a[hreflang]")];
  if (!range) {
    selectScenes();
    if (arrows) arrows.hidden = scenes.length < 2;
    return;
  }
  const own = [...range.children];
  const total = Number(root.dataset.total);
  const batch = Number(root.dataset.batch);
  const whole = Number(root.dataset.offset) === 0 && own.length >= total;
  const fold = (s) => s.normalize("NFD").toLowerCase().replace(/ς/g, "σ").replace(/[^\p{L}\p{N}]/gu, "");
  const name = (row) => row.querySelector("h3").textContent;
  const collator = new Intl.Collator(root.dataset.lang, { sensitivity: "base", numeric: true });
  const status = find(".maker-collections > [role=status]");
  const nextBox = find(".maker-next");
  const nextLink = nextBox && nextBox.querySelector("a");
  const empty = find(".maker-empty");
  const input = find(".maker-find input");
  const erase = find(".maker-find button");
  const look = find(".maker-look select");
  const categories = all(".maker-categories button");
  const views = all(".maker-views button");
  let rows = own.slice();
  let view = "gallery";
  let served = null; // { total, offset } when the route answers the selection
  let asked = 0;

  // The «More» of the design: a button in place of the link; the link stays for a page opened without script.
  let more = null;
  if (nextBox) {
    more = document.createElement("button");
    more.type = "button";
    more.className = "type-body";
    more.innerHTML = nextLink.innerHTML;
    nextLink.hidden = true;
    nextLink.after(more);
  }

  function selection() {
    const kindButton = categories.find((button) => button.value === kind);
    const lookOption = look ? look.selectedOptions[0] : null;
    return {
      q: input ? input.value.trim() : "",
      category: kindButton ? kindButton.dataset.choice : "",
      look: lookOption ? lookOption.dataset.choice : "",
    };
  }
  function filtered() {
    const s = selection();
    return Boolean(s.q || s.category || s.look);
  }

  async function ask(offset, append) {
    const ticket = ++asked;
    const s = selection();
    const url = new URL(root.dataset.listing, location.href);
    url.searchParams.set("lang", root.dataset.lang);
    url.searchParams.set("sub", root.dataset.sub);
    url.searchParams.set("views", "collection");
    url.searchParams.set("offset", String(offset));
    url.searchParams.set("limit", String(batch));
    url.searchParams.set("v", root.dataset.build);
    if (s.q) url.searchParams.set("q", s.q);
    if (s.category) url.searchParams.set("category", s.category);
    if (s.look) url.searchParams.set("look", s.look);
    try {
      const body = await (await fetch(url, { headers: { Accept: "application/json" } })).json();
      if (ticket !== asked || !body.views || !body.views.collection) return;
      const template = document.createElement("template");
      template.innerHTML = body.views.collection.html || "";
      const fresh = [...template.content.children];
      rows = append ? rows.concat(fresh) : fresh;
      served = { total: (body.totals || {}).collection || 0, offset: offset + fresh.length };
      render();
      if (append && fresh[0]) fresh[0].querySelector("a").focus();
    } catch {
      // The plain link to the next page stays.
      if (nextLink) nextLink.hidden = false;
    }
  }

  function render() {
    const local = !served;
    const query = fold(input ? input.value : "");
    const lookValue = look ? look.value : "";
    let shown = local
      ? rows.filter((row) => (!kind || row.dataset.kind === kind || (row.dataset.also || "").split(" ").includes(kind)) && (!lookValue || row.dataset.look === lookValue) && fold(row.textContent).includes(query))
      : rows;
    if (view === "index") shown = shown.slice().sort((a, b) => collator.compare(name(a), name(b)));
    range.dataset.view = view;
    range.replaceChildren(...shown);
    const count = local ? (filtered() ? shown.length : total) : served.total;
    if (erase) erase.hidden = !(input && input.value);
    if (empty) empty.hidden = count > 0;
    if (nextBox) {
      const loaded = local ? own.length : served.offset;
      const left = local ? !filtered() && Number(root.dataset.offset) + own.length < total : served.offset < served.total;
      nextBox.hidden = !left;
      nextBox.querySelector("span").textContent = (local && !filtered() ? Number(root.dataset.offset) + loaded : loaded) + " / " + count;
    }
    for (const button of categories) {
      button.setAttribute("aria-checked", String(button.value === kind));
      button.tabIndex = button.value === kind ? 0 : -1;
    }
    for (const button of views) {
      button.setAttribute("aria-checked", String(button.value === view));
      button.tabIndex = button.value === view ? 0 : -1;
    }
    if (status) status.textContent = status.dataset.label + " · " + count;
  }

  function remember() {
    const params = new URLSearchParams();
    if (kind) params.set("category", kind);
    if (look && look.value) params.set("look", look.value);
    if (input && input.value) params.set("q", input.value);
    if (view === "index") params.set("view", view);
    if (active) params.set("photo", String(active));
    const hash = [...params].length ? "#" + params : "";
    const path = location.pathname + location.search + hash;
    if (location.href !== new URL(path, location.href).href) history.replaceState(history.state, "", path);
    for (const link of languages) link.hash = hash;
  }

  function update() {
    if (whole || !filtered()) {
      served = null;
      rows = own.slice();
      render();
    } else {
      ask(0, false);
    }
    remember();
  }

  function radio(buttons, choose) {
    buttons.forEach((button, i) => {
      button.addEventListener("click", () => { choose(button.value); update(); });
      button.addEventListener("keydown", (e) => {
        if (e.altKey || e.ctrlKey || e.metaKey) return;
        const offset = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
        if (!offset) return;
        e.preventDefault();
        const next = buttons[(i + offset + buttons.length) % buttons.length];
        next.click();
        next.focus();
      });
    });
  }
  radio(categories, (value) => { kind = value; selectScenes(); });
  radio(views, (value) => { view = value; });
  if (look) look.addEventListener("change", update);
  if (more) {
    more.addEventListener("click", () => {
      // The unfiltered list goes on from the page's own batch; a selection from what the route gave.
      const from = served ? served.offset : Number(root.dataset.offset) + own.length;
      ask(from, true);
    });
  }
  function clearSearch() {
    if (input) {
      input.value = "";
      input.focus();
    }
    update();
  }
  if (erase) erase.addEventListener("click", clearSearch);
  if (empty) {
    empty.querySelector("button").addEventListener("click", () => {
      if (look) look.value = "";
      kind = "";
      selectScenes();
      clearSearch();
    });
  }
  let typing;
  if (input) {
    input.addEventListener("input", () => { clearTimeout(typing); typing = setTimeout(update, whole ? 0 : 200); });
    input.addEventListener("keydown", (e) => {
      if (e.isComposing) return;
      const first = range.querySelector("li a");
      if (e.key === "Escape") { e.preventDefault(); clearSearch(); }
      if (e.key === "Enter" && first && input.value.trim()) first.click();
      if (e.key === "ArrowDown" && first) { e.preventDefault(); first.focus(); }
    });
  }
  range.addEventListener("keydown", (e) => {
    if (e.altKey || e.ctrlKey || e.metaKey || !["ArrowUp", "ArrowDown"].includes(e.key)) return;
    const items = [...range.children];
    const next = items.indexOf(e.target.closest("li")) + (e.key === "ArrowUp" ? -1 : 1);
    const target = next < 0 ? input : items[next] && items[next].querySelector("a");
    if (target) { e.preventDefault(); target.focus(); }
  });

  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    const chosen = categories.find((button) => button.value && button.value === params.get("category"));
    kind = chosen ? chosen.value : "";
    view = views.length && params.get("view") === "index" ? "index" : "gallery";
    if (input) input.value = (params.get("q") || "").slice(0, input.maxLength);
    if (look) {
      look.value = params.get("look") || "";
      if (look.selectedIndex < 0) look.selectedIndex = 0;
    }
    selectScenes(Number(params.get("photo")) || 0);
    update();
  }
  addEventListener("hashchange", () => { if (location.hash !== "#collections") restore(); });
  all(".maker-filters, .maker-views, .maker-categories").forEach((el) => { el.hidden = false; });
  if (arrows) arrows.hidden = scenes.length < 2;
  restore();
})();
