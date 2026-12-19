/* This finite proposal demonstrates the review set. WordPress should page the catalogue query. */
(() => {
  "use strict";
  const root = document.querySelector(".maker");
  const find = (selector) => root.querySelector(selector);
  const all = (selector) => [...root.querySelectorAll(selector)];

  function missing(image) {
    if (!image.closest(".maker-photo, .maker-tile") || image.hidden) return;
    image.hidden = true;
    image.after(find("#maker-pending").content.cloneNode(true));
  }
  root.addEventListener("error", (e) => {
    if (e.target instanceof HTMLImageElement) missing(e.target);
  }, true);
  all("img").forEach((img) => { if (img.complete && !img.naturalWidth) missing(img); });

  const range = find(".maker-range");
  if (!range) return;
  const rows = [...range.children];
  const name = (row) => row.querySelector("h3").textContent;
  const collator = new Intl.Collator("en", { sensitivity: "base", numeric: true });
  const alphabet = rows.slice().sort((a, b) => collator.compare(name(a), name(b)));
  const fold = (s) => s.normalize("NFD").toLowerCase().replace(/[^\p{L}\p{N}]/gu, "");
  const keys = new Map(rows.map((row) => [row, fold(row.textContent)]));
  const size = 12;
  const status = find(".maker-collections [role=status]");
  const more = find(".maker-next");
  const empty = find(".maker-empty");
  const input = find(".maker-find input");
  const erase = find(".maker-find button");
  const look = find("select");
  const categories = all(".maker-categories button");
  const views = all(".maker-views button");
  const languages = [...document.querySelectorAll("footer a[hreflang]")];
  const stage = find(".maker-stage");
  const slides = all(".maker-slide");
  const arrows = find(".maker-arrows");
  let kind = "";
  let view = "gallery";
  let limit = size;
  let active = 0;
  let matches = [];
  let scenes = [];

  function show(index, announce = true) {
    active = index;
    slides.forEach((slide, i) => {
      slide.hidden = i !== index;
    });
    arrows.hidden = scenes.length < 2;
    if (announce) {
      stage.dataset.changed = "";
      find(".maker-stage [role=status]").textContent = slides[index].textContent.trim();
    }
  }
  function selectScenes(index = 0) {
    scenes = slides.map((_, i) => i).filter((i) => !kind || slides[i].dataset.kind === kind);
    if (!scenes.length) scenes = slides.map((_, i) => i);
    show(scenes.includes(index) ? index : scenes[0], false);
  }
  function step(delta) {
    const current = scenes.indexOf(active);
    show(scenes[(current + delta + scenes.length) % scenes.length]);
    remember();
  }

  for (const button of arrows.children) button.addEventListener("click", () => step(Number(button.value)));
  stage.addEventListener("keydown", (e) => {
    if (e.altKey || e.ctrlKey || e.metaKey) return;
    if (e.key !== "ArrowLeft" && e.key !== "ArrowRight") return;
    e.preventDefault();
    step(e.key === "ArrowRight" ? 1 : -1);
    if (e.target.closest(".maker-slide")) slides[active].focus();
  });
  // One deliberate horizontal trackpad gesture advances one room. Leave page scrolling alone.
  let distance = 0;
  let lastWheel = 0;
  let advanced = false;
  stage.addEventListener("wheel", (e) => {
    if (scenes.length < 2 || e.ctrlKey || Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
    if (e.cancelable) e.preventDefault();
    if (e.timeStamp - lastWheel > 180) {
      distance = 0;
      advanced = false;
    }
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
  stage.addEventListener("touchstart", (e) => {
    start = e.touches.length === 1 && e.target.closest(".maker-photo") ? e.touches[0] : null;
  }, { passive: true });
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

  function mark(buttons, value) {
    for (const button of buttons) {
      button.setAttribute("aria-checked", String(button.value === value));
      button.tabIndex = button.value === value ? 0 : -1;
    }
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
  function render() {
    const query = fold(input?.value || "");
    const sorted = view === "index" ? alphabet : rows;
    if (range.dataset.view !== view) {
      range.dataset.view = view;
      if (sorted.some((row, i) => range.children[i] !== row)) range.replaceChildren(...sorted);
    }
    matches = sorted.filter((row) =>
      (!kind || row.dataset.kind === kind) &&
      (!look?.value || row.dataset.look === look.value) &&
      keys.get(row).includes(query)
    );
    const visible = new Set(matches.slice(0, view === "index" ? matches.length : limit));
    for (const row of rows) row.hidden = !visible.has(row);
    if (erase) erase.hidden = !input.value;
    if (empty) empty.hidden = matches.length > 0;
    if (more) {
      more.hidden = visible.size >= matches.length;
      more.querySelector("span").textContent = visible.size + " / " + matches.length;
    }
    mark(categories, kind);
    mark(views, view);
    status.textContent = status.dataset.label + " · " + matches.length;
  }

  // The fragment preserves filters, view, picture and batch on Back and on language changes.
  function remember() {
    const params = new URLSearchParams();
    if (kind) params.set("category", kind);
    if (look?.value) params.set("look", look.value);
    if (input?.value) params.set("q", input.value);
    if (view === "index") params.set("view", view);
    if (limit > size) params.set("show", limit);
    if (active) params.set("photo", active);
    const hash = params.size ? "#" + params : "";
    const path = location.pathname + location.search + hash;
    if (location.href !== new URL(path, location.href).href) history.replaceState(history.state, "", path);
    for (const link of languages) link.hash = hash;
  }
  function update() {
    limit = size;
    render();
    remember();
  }
  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    kind = categories.find((button) => button.value === params.get("category"))?.value || "";
    view = views.length && params.get("view") === "index" ? "index" : "gallery";
    limit = Math.max(size, Math.min(rows.length, Math.floor(Number(params.get("show"))) || size));
    if (input) input.value = (params.get("q") || "").slice(0, input.maxLength);
    if (look) {
      look.value = params.get("look") || "";
      if (look.selectedIndex < 0) look.selectedIndex = 0;
    }
    selectScenes(Number(params.get("photo")));
    render();
    if (location.hash.includes("=")) remember();
  }
  radio(categories, (value) => { kind = value; selectScenes(); });
  radio(views, (value) => { view = value; });
  look?.addEventListener("change", update);
  more?.querySelector("button").addEventListener("click", () => {
    const next = matches[limit];
    limit += size;
    render();
    remember();
    next?.querySelector("a").focus();
  });
  function clearSearch() {
    input.value = "";
    input.focus();
    update();
  }
  erase?.addEventListener("click", clearSearch);
  empty?.querySelector("button").addEventListener("click", () => {
    if (look) look.value = "";
    kind = "";
    selectScenes();
    clearSearch();
  });
  input?.addEventListener("input", update);
  input?.addEventListener("keydown", (e) => {
    if (e.isComposing) return;
    if (e.key === "Escape") { e.preventDefault(); clearSearch(); }
    if (e.key === "Enter" && matches.length) matches[0].querySelector("a").click();
    if (e.key === "ArrowDown" && matches.length) {
      e.preventDefault();
      matches[0].querySelector("a").focus();
    }
  });
  range.addEventListener("keydown", (e) => {
    if (e.altKey || e.ctrlKey || e.metaKey || !["ArrowUp", "ArrowDown"].includes(e.key)) return;
    const next = matches.indexOf(e.target.closest("li")) + (e.key === "ArrowUp" ? -1 : 1);
    const target = next < 0 ? input : matches[next]?.querySelector("a");
    if (target && !target.closest("[hidden]")) { e.preventDefault(); target.focus(); }
  });
  addEventListener("hashchange", () => { if (location.hash !== "#collections") restore(); });
  restore();
  all(".maker-filters, .maker-views, .maker-categories").forEach((el) => { el.hidden = false; });
})();
