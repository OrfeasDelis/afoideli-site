/*
 * The catalogue category pages (docs/design/pages/CATALOGUE_CATEGORY.md, D-216), loaded on that family's pages only.
 * The page is complete without it: the filters and the later pages are links the server answers. This script fetches
 * the same addresses and takes the products' section from the answer, so that choosing a filter keeps the visitor's
 * place. It holds no rule of the catalogue.
 */
(() => {
  "use strict";
  const root = document.querySelector("main.cc");
  if (!root) return;
  let request = null;

  async function load(address) {
    request?.abort();
    const pending = request = new AbortController();
    root.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: pending.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      const section = new DOMParser().parseFromString(await response.text(), "text/html").querySelector("#products");
      if (!section) throw Error("no products");
      return pending === request ? section : null;
    } catch {
      const error = root.querySelector("#products .td-error");
      if (!pending.signal.aborted && error) error.hidden = false;
      return null;
    } finally {
      if (pending === request) { root.removeAttribute("aria-busy"); request = null; }
    }
  }

  // Selecting a filter: the section changes in place and the address says what is chosen.
  async function filter(address, push) {
    const scrolls = [...root.querySelectorAll(".cc-chips")].map(line => line.scrollLeft);
    const section = await load(address);
    if (!section) return;
    root.querySelector("#products").replaceWith(document.adoptNode(section));
    root.querySelectorAll(".cc-chips").forEach((line, i) => { line.scrollLeft = scrolls[i] || 0; });
    if (push) history.pushState({ cc: 1 }, "", address);
    all().forEach(watch);
  }

  // Later products: their cards join the grid.
  async function more(link) {
    const section = await load(link.href);
    if (!section) return;
    const cards = [...section.querySelectorAll("article")];
    root.querySelector("#products .td-grid").append(...cards);
    root.querySelector("#products .td-page").replaceWith(section.querySelector(".td-page"));
    cards.forEach(watch);
    cards[0]?.querySelector("h3 a").focus({ preventScroll: true });
  }

  root.addEventListener("click", event => {
    const link = event.target.closest?.(".cc-chips a, #products .td-page a, #products .td-empty a");
    if (!link || event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if (link.closest(".td-page")) { if (!request) more(link); return; }
    const group = link.closest(".cc-group")?.getAttribute("aria-label"), words = link.textContent;
    filter(link.href.split("#")[0], true).then(() => {
      for (const line of root.querySelectorAll(".cc-group")) {
        if (line.getAttribute("aria-label") === group) [...line.querySelectorAll("a")].find(a => a.textContent === words)?.focus({ preventScroll: true });
      }
    });
  });
  addEventListener("popstate", () => { if (!root.matches(".cs") && root.querySelector("#products")) filter(location.href.split("#")[0], false); });

  // A picture that cannot be loaded says so in its place.
  const all = () => [...root.querySelectorAll(".td-card")];
  function watch(card) {
    const img = card.querySelector("img");
    if (!img) return;
    const failed = () => {
      if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
      img.hidden = true;
      img.parentElement.classList.add("ad-media--empty");
      card.querySelector(".ad-media__msg").hidden = false;
    };
    img.onerror = failed;
    if (img.complete && !img.naturalWidth && img.getAttribute("src")) failed();
  }
  all().forEach(watch);
  root.addEventListener("cc:cards", () => all().forEach(watch));
})();

/*
 * Natural materials, parquet and wall panels (D-223). The opener's photographs turn by the draw printed beside them
 * (afoideli_tiles_draw_script()). A view, a choice, a search and a reset are the page's own addresses: the server answers
 * them, and this script takes #browse from the answer. The history keeps the pages added and the place in the list.
 */
(() => {
  "use strict";
  const d = document, root = d.querySelector("main.cs");
  if (!root) return;
  root.dataset.ready = "";
  const still = matchMedia("(prefers-reduced-motion: reduce)");
  const plain = event => !(event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey);

  // ---- The opener
  const opener = root.querySelector(".tl-opener"), rooms = opener?.afdRooms;
  const keep = more => { try { history.replaceState({ ...history.state, ...more }, ""); } catch { /* The page works without it. */ } };
  if (rooms && rooms.deck.length > 1) {
    const { deck, make } = rooms, slides = [], status = opener.querySelector("[role=status]");
    slides[rooms.at] = opener.querySelector(".tl-room");
    let asked = 0, target = rooms.at;
    const remember = () => keep({ tiles: { ...history.state?.tiles, deck, at: rooms.at } });
    remember();
    const ready = async img => { try { await img.decode(); return true; } catch { return Boolean(img.complete && img.naturalWidth); } };
    const move = async step => {
      const serial = ++asked;
      target = (target + step + deck.length) % deck.length;
      const at = target;
      if (!slides[at]) { slides[at] = make(deck[at]); slides[at].hidden = true; opener.querySelector(".tl-room").after(slides[at]); }
      const loaded = await ready(slides[at].querySelector("img"));
      if (serial !== asked || at === rooms.at) return;
      if (!loaded) { slides[at].remove(); slides[at] = undefined; target = rooms.at; status.textContent = opener.dataset.failed; return; }
      const old = slides[rooms.at], held = old.contains(d.activeElement);
      delete old.dataset.current; delete old.dataset.first;
      slides[at].hidden = false; slides[at].dataset.current = "";
      if (still.matches) old.hidden = true;
      else {
        slides[at].style.zIndex = 1;
        slides[at].animate([{ clipPath: step > 0 ? "inset(0 0 0 100%)" : "inset(0 100% 0 0)" }, { clipPath: "inset(0)" }], { duration: 720, easing: "cubic-bezier(.65,.02,.13,1)" })
          .onfinish = () => { slides[at].style.zIndex = ""; slides.forEach((slide, i) => { if (slide) slide.hidden = i !== rooms.at; }); };
      }
      if (held) slides[at].focus({ preventScroll: true });
      rooms.at = at;
      opener.querySelector(".tl-at").textContent = "0" + (at + 1);
      opener.style.setProperty("--at", at);
      status.textContent = `${at + 1} ${opener.dataset.of} ${deck.length}: ${deck[at].name}, ${deck[at].maker}`;
      remember();
    };
    for (const button of opener.querySelectorAll("[data-move]")) button.addEventListener("click", () => move(Number(button.dataset.move)));
    opener.addEventListener("keydown", event => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key) || !plain(event)) return;
      event.preventDefault();
      move(event.key === "ArrowLeft" ? -1 : 1);
    });
    let from = null, swiped = 0;
    opener.addEventListener("touchstart", event => { from = event.touches.length === 1 ? event.touches[0] : null; }, { passive: true });
    opener.addEventListener("touchend", event => {
      if (!from) return;
      const x = event.changedTouches[0].clientX - from.clientX, y = event.changedTouches[0].clientY - from.clientY;
      from = null;
      if (Math.abs(x) < 44 || Math.abs(x) < 1.5 * Math.abs(y)) return;
      swiped = event.timeStamp;
      move(x < 0 ? 1 : -1);
    }, { passive: true });
    opener.addEventListener("click", event => { if (swiped && event.timeStamp - swiped < 450 && event.target.closest(".tl-room")) event.preventDefault(); }, true);
  }

  // ---- The views and the choices
  const browse = () => root.querySelector("#browse");
  let request = null, pages = 0;
  async function load(address) {
    request?.abort();
    const mine = request = new AbortController();
    browse().setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: mine.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      return new DOMParser().parseFromString(await response.text(), "text/html");
    } catch {
      if (!mine.signal.aborted) browse().querySelector(".td-error").hidden = false;
      return null;
    } finally {
      if (mine === request) { request = null; browse().removeAttribute("aria-busy"); }
    }
  }
  /** The other language's links follow the view shown. */
  function languages(page) {
    for (const link of d.querySelectorAll("a[hreflang], a[hrefLang]")) {
      const other = page.querySelector(`a[hreflang="${link.getAttribute("hreflang")}"]`);
      if (other) link.href = other.getAttribute("href");
    }
  }
  /** What the visitor was on, found again in the new section: a field by its name, a link by its words. */
  function mark() {
    const on = d.activeElement;
    if (!on || !browse().contains(on)) return () => {};
    const { name, selectionStart: caret } = on, words = on.textContent, field = on.matches("select, input");
    return () => {
      const next = field ? browse().querySelector(`[name="${name}"]`) : [...browse().querySelectorAll("a")].find(link => link.textContent === words);
      next?.focus({ preventScroll: true });
      if (field && next?.type === "search") next.setSelectionRange(caret, caret);
    };
  }
  // ---- Two mixes (D-224): the address names each side's collection and colour; the table stays open or closed as it was left.
  let technical = false;
  root.addEventListener("toggle", event => { if (event.target.matches?.(".cm-technical")) technical = event.target.open; }, true);
  function mixes(form) {
    const [[of, a], [other, b]] = ["a", "b"].map(name => form.elements[name].value.split("."));
    return form.action.split("#")[0] + "?" + new URLSearchParams({ view: "compare", of, a, ...(other === of ? {} : { with: other }), b });
  }
  async function show(address, push) {
    const typed = browse().querySelector("input[type=search]");
    const page = await load(address);
    const next = page?.querySelector("#browse");
    if (!next) return false;
    const back = mark(), now = typed?.isConnected ? typed.value : null;
    browse().replaceWith(d.adoptNode(next));
    if (push && now !== null && d.activeElement !== typed) { const field = browse().querySelector("input[type=search]"); if (field && new URL(address).searchParams.get("q") !== null) field.value = now; }
    const table = browse().querySelector(".cm-technical");
    if (table) table.open = technical;
    root.dispatchEvent(new Event("cc:cards"));
    back();
    languages(page);
    pages = 0;
    settled?.(address, push);
    if (push) history.pushState({ ...history.state, cs: { pages: 0, y: scrollY } }, "", address.split("#")[0]);
    return true;
  }
  let settled = null, here = null;
  async function more(link) {
    const page = await load(link.href);
    const next = page?.querySelector("#browse");
    if (!next) return;
    const cards = [...next.querySelectorAll(".cs-design")];
    root.querySelector(".cs-designs").append(...cards);
    root.querySelector("#browse .td-page").replaceWith(next.querySelector(".td-page"));
    root.querySelector(".cs-found").textContent = next.querySelector(".cs-found").textContent;
    pages++;
    keep({ cs: { pages, y: scrollY } });
    return cards;
  }
  const read = form => {
    if (form.matches(".cm-form")) return mixes(form);
    const query = new URLSearchParams([...new FormData(form)].filter(([, value]) => value !== ""));
    return form.action.split("#")[0] + "?" + query;
  };
  root.addEventListener("click", event => {
    const link = event.target.closest?.("#browse a[data-in], #browse .td-page a");
    if (!link || !plain(event)) return;
    event.preventDefault();
    // The line of collections stays in reach far down the page: another collection starts at its top.
    if (link.closest(".cm-series")) { show(link.href, true).then(done => { if (done && browse().getBoundingClientRect().top < 0) root.querySelector(".cm-range").scrollIntoView({ block: "start", behavior: "instant" }); }); return; }
    if (link.dataset.in === undefined) { if (!request) more(link).then(cards => cards?.[0]?.focus({ preventScroll: true })); return; }
    show(link.href, true);
  });
  root.addEventListener("change", event => { if (event.target.matches(".cs-form select")) show(read(event.target.form), true); });
  root.addEventListener("submit", event => { if (event.target.matches(".cs-form")) { event.preventDefault(); clearTimeout(wait); show(read(event.target), true); } });
  let wait = 0;
  root.addEventListener("input", event => {
    if (!event.target.matches(".cs-form input[type=search]")) return;
    clearTimeout(wait);
    const field = event.target;
    // Typing rewrites one entry of the history, so that Back leaves the search in one step.
    wait = setTimeout(async () => { const address = read(field.form); if (await show(address, false)) history.replaceState({ ...history.state, cs: { pages: 0, y: scrollY } }, "", address); }, 320);
  });

  // ---- Back: the view, the pages added and the place
  async function restore() {
    const kept = history.state?.cs;
    for (let i = 0; i < Math.min(kept?.pages || 0, 8); i++) {
      const link = root.querySelector("#browse .td-page a");
      if (!link || !(await more(link))) break;
    }
    if (kept) scrollTo({ top: kept.y, behavior: "instant" });
  }
  addEventListener("popstate", async () => { if (here?.()) return; const kept = history.state; if (await show(location.href, false)) { try { history.replaceState(kept, ""); } catch { /* as above */ } restore(); } });
  let quiet = 0;
  addEventListener("scroll", () => { clearTimeout(quiet); quiet = setTimeout(() => keep({ cs: { pages, y: Math.round(scrollY) } }), 160); }, { passive: true });
  if (performance.getEntriesByType("navigation")[0]?.type !== "navigate" && history.state?.cs?.pages) restore();

  // ---- Natural materials (D-224): a picture that fails, and the close view of a colour
  if (!root.querySelector(".cm")) return;
  /** A picture that cannot be loaded says so in its place. */
  function failed(img) {
    if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
    const frame = img.closest(".cs-sample");
    if (!frame) return;
    img.remove();
    if (!frame.querySelector("img")) frame.classList.add("cm-none"), frame.replaceChildren(Object.assign(d.createElement("span"), { className: "ad-media__msg", textContent: root.querySelector("#cm-status").dataset.pending }));
  }
  root.addEventListener("error", event => { if (event.target.matches?.(".cm img, .cm-panel img")) failed(event.target); }, true);
  for (const img of root.querySelectorAll(".cm img")) if (img.complete && !img.naturalWidth && img.getAttribute("src")) failed(img);

  const status = root.querySelector("#cm-status"), panel = root.querySelector(".cm-panel");
  const words = node => node?.textContent.replace(/\s+/g, " ").trim() ?? "";
  settled = () => { status.textContent = [...root.querySelectorAll(".cm-form select")].map(field => words(field.selectedOptions[0])).join(", "); };
  if (typeof panel?.showModal !== "function") return;

  // The address without the close view: what the page under it shows.
  const under = address => { const url = new URL(address); url.searchParams.delete("in"); url.searchParams.delete("col"); url.hash = ""; return url.href; };
  const tile = (set, col) => root.querySelector(`.cm-range[data-whole][data-set="${CSS.escape(set)}"] [data-col="${CSS.escape(col)}"]`);
  let base = under(location.href), shown = null, from = null;
  const tell = settled;
  settled = (address, push) => { tell(); base = under(address); if (!push) sync(); };

  function draw(link) {
    shown = link;
    const range = link.closest(".cm-range"), code = words(link.querySelector("small")), name = words(link.querySelector("b"));
    panel.querySelector("h2").textContent = [code, name].filter(Boolean).join(" ");
    panel.querySelector(".cm-top p").textContent = range.dataset.title;
    const frame = panel.querySelector(".cs-sample"), img = link.querySelector("img");
    frame.classList.toggle("cm-none", !img);
    if (img) {
      const copy = img.cloneNode();
      copy.loading = "eager";
      if (copy.srcset) copy.sizes = "(max-width: 760px) 100vw, 460px";
      frame.replaceChildren(copy);
    } else frame.replaceChildren(link.querySelector(".ad-media__msg").cloneNode(true));
    panel.querySelector(".cs-desc").textContent = words(link.querySelector(".cm-words"));
    const { set } = range.dataset, { col } = link.dataset;
    panel.querySelector(".cm-ask").href = panel.dataset.samples.replace("SET.COL", set + "." + col);
    panel.querySelector(".cm-compare").href = panel.dataset.compare + "?" + new URLSearchParams({ view: "compare", of: set, a: col }) + "#browse";
    for (const button of panel.querySelectorAll("[data-step]")) button.hidden = range.querySelectorAll("[data-col]").length < 2;
    panel.scrollTop = 0;
  }
  function address(link) {
    const url = new URL(under(location.href));
    if (link) { url.searchParams.set("in", link.closest(".cm-range").dataset.set); url.searchParams.set("col", link.dataset.col); }
    return url.href;
  }
  /** The other language's links follow what is open. */
  function follow() {
    const now = new URL(location.href).searchParams;
    for (const link of d.querySelectorAll("a[hreflang]")) {
      const url = new URL(link.href);
      for (const key of ["in", "col"]) { if (now.has(key)) url.searchParams.set(key, now.get(key)); else url.searchParams.delete(key); }
      link.href = url.href;
    }
  }
  /** Opens or closes the panel as the address says; closed, the visitor is where they were. */
  function sync() {
    const now = new URL(location.href).searchParams, link = now.has("col") ? tile(now.get("in") ?? "", now.get("col")) : null;
    if (link) {
      draw(link);
      if (!panel.open) { from ??= link; panel.showModal(); }
    } else if (panel.open) {
      panel.close();
      (from?.isConnected ? from : shown)?.focus({ preventScroll: true });
      from = null;
    }
    follow();
  }
  here = () => {
    if (under(location.href) !== base) { if (panel.open) panel.close(); from = null; return false; }
    sync();
    return true;
  };
  const leave = () => {
    if (history.state?.cm) history.back();
    else { history.replaceState(history.state, "", address(null)); sync(); }
  };
  function step(by) {
    const own = [...shown.closest(".cm-range").querySelectorAll("[data-col]")];
    const next = own[(own.indexOf(shown) + by + own.length) % own.length];
    history.replaceState(history.state, "", address(next));
    sync();
  }
  root.addEventListener("click", event => {
    const link = event.target.closest?.(".cm-range[data-whole] [data-col]");
    if (!link || !plain(event)) return;
    event.preventDefault();
    from = link;
    history.pushState({ ...history.state, cs: { pages, y: Math.round(scrollY) }, cm: 1 }, "", address(link));
    sync();
  });
  panel.addEventListener("cancel", event => { event.preventDefault(); leave(); });
  panel.addEventListener("click", event => {
    if (event.target === panel || event.target.closest(".cm-close")) leave();
    else if (event.target.closest("[data-step]")) step(Number(event.target.closest("[data-step]").dataset.step));
  });
  panel.addEventListener("keydown", event => {
    if (!["ArrowLeft", "ArrowRight"].includes(event.key) || !plain(event)) return;
    event.preventDefault();
    step(event.key === "ArrowLeft" ? -1 : 1);
  });
  if (new URL(location.href).searchParams.has("col")) {
    const now = new URL(location.href).searchParams, link = tile(now.get("in") ?? "", now.get("col"));
    link?.scrollIntoView({ block: "center", behavior: "instant" });
    sync();
  }
})();

/*
 * Collections chosen by model (D-228; views/catalogue-models.php). The views, the filters and the later cards are the
 * page's own addresses: the server answers them, and this script takes the parts that changed. It holds no rule of the
 * catalogue. Back and Forward ask for the address they return to.
 */
(() => {
  "use strict";
  const d = document, root = d.querySelector("main.sb");
  if (!root) return;
  const one = (selector, from = root) => from.querySelector(selector), all = (selector, from = root) => [...from.querySelectorAll(selector)];
  const plain = event => !(event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey);
  const place = one("#filters"), error = one(".td-error"), languages = ".fh-lang, .fb-footer-lang a";
  const at = url => url.pathname + url.search;
  let request = null, retry = null, shown = at(location);

  async function load(address, apply, quiet = false) {
    request?.abort();
    const pending = request = new AbortController();
    retry = () => load(address, apply, quiet);
    error.hidden = true;
    if (!quiet) root.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: pending.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      const page = new DOMParser().parseFromString(await response.text(), "text/html");
      if (!one("#results", page)) throw Error("not this page");
      if (pending === request) apply(page);
    } catch {
      if (!pending.signal.aborted) error.hidden = false;
    } finally {
      if (pending === request) { root.removeAttribute("aria-busy"); request = null; }
    }
  }

  /** The list, the tools and the language links of an answer; the filters close. */
  function take(page) {
    one("#results").replaceWith(one("#results", page));
    one("#tools").replaceWith(one("#tools", page));
    place.replaceChildren();
    const others = all(languages, page);
    all(languages, d).forEach((link, i) => { if (others[i]) link.href = others[i].href; });
    one("a", error).href = one(".td-error a", page).href;
    one("#announce").textContent = one("#totals").textContent;
    all(".td-card").forEach(watch);
  }
  function go(address, focus) {
    const url = new URL(address, location.href);
    url.hash = "";
    load(url, page => {
      take(page);
      shown = at(url);
      if (at(url) !== at(location)) history.pushState({}, "", url);
      focus?.()?.focus({ preventScroll: true });
    });
  }
  addEventListener("popstate", () => {
    if (at(location) === shown) return;
    const url = new URL(location.href);
    load(url, page => { take(page); shown = at(url); });
  });

  // ---- The filters, in place.
  const close = () => {
    request?.abort();
    place.replaceChildren();
    one(".tl-filter").setAttribute("aria-expanded", "false");
    one(".tl-filter").focus({ preventScroll: true });
  };
  const addressOf = form => {
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form));
    return url;
  };
  root.addEventListener("change", event => {
    const form = event.target.closest(".tl-panel");
    if (!form) return;
    load(addressOf(form), page => { one("output", form).textContent = "(" + parseInt(one("#totals", page).textContent, 10) + ")"; }, true);
  });
  root.addEventListener("submit", event => {
    event.preventDefault();
    go(addressOf(event.target), () => one(".tl-filter"));
  });
  root.addEventListener("keydown", event => {
    if (event.key === "Escape" && place.childElementCount) { event.preventDefault(); close(); }
  });
  root.addEventListener("click", event => {
    const link = event.target.closest?.("a");
    if (!link || !plain(event)) return;
    if (link.matches(".tl-filter")) {
      event.preventDefault();
      if (place.childElementCount) { close(); return; }
      load(link.dataset.open.split("#")[0], page => {
        place.replaceChildren(...one("#filters", page).childNodes);
        one(".tl-filter").setAttribute("aria-expanded", "true");
      });
    } else if (link.matches("[data-reset], [data-swap]")) {
      event.preventDefault();
      const { view } = link.dataset;
      go(link.href, () => one(view ? `[data-view="${view}"]` : ".tl-filter"));
    } else if (link.closest(".td-page")) {
      event.preventDefault();
      load(link.href, page => {
        const cards = all("#collections article", page);
        one(".td-grid").append(...cards);
        one(".td-page").replaceWith(one(".td-page", page));
        cards.forEach(watch);
        cards[0]?.querySelector("h3 a").focus({ preventScroll: true });
      });
    } else if (link.closest(".td-error") && retry) {
      event.preventDefault();
      retry();
    }
  });

  // ---- A picture that cannot be loaded says so in its place.
  function watch(card) {
    const img = one(".td-picture img", card);
    if (!img) return;
    img.onerror = () => {
      if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
      img.hidden = true;
      img.parentElement.classList.add("ad-media--empty");
      one(".ad-media__msg", card).hidden = false;
    };
    if (img.complete && !img.naturalWidth && img.getAttribute("src") && img.loading !== "lazy") img.onerror();
  }
  all(".td-card").forEach(watch);
})();
