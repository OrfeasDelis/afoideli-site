/*
 * The tiles category page and its looks' pages (docs/design/pages/TILE_CATEGORY.md, "Rooms first (D-221)"), loaded on that
 * family's pages only, after the theme's scripts (inc/tile-category.php). The page is complete without it: links and a GET
 * form the server answers. This script
 *   turns the opener's photographs, drawn by the small script beside them (afoideli_tiles_draw_script());
 *   fetches the page's own addresses for the filters, the views and the next page, and takes the part it needs, so that
 *   the opener stays as it is; it holds no rule of the catalogue and no list of cards or choices;
 *   keeps in the history what Back and Forward restore: the rooms, the photograph, the pages added and the place.
 */
(() => {
  "use strict";
  const d = document, w = window;
  const root = d.querySelector("main.tl");
  if (!root) return;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => Array.from(node.querySelectorAll(selector));
  const still = matchMedia("(prefers-reduced-motion: reduce)");
  const plain = event => !(event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey);
  const browse = one("#browse"), bar = one(".tl-bar"), picker = one("#filters"), error = one(".td-error");
  const header = d.querySelector("header.header");
  const announce = text => { one("#announce").textContent = text; };
  const opener = one(".tl-opener"), rooms = opener?.afdRooms;

  // A page whose rooms stand in a given order (D-229) keeps the one shown on every way in and back.
  const ordered = Boolean(opener && "order" in opener.dataset);
  let turn = () => {};

  // What this entry of the history holds. `y` and `pages` are the place in the list and how many pages were added to it.
  let pages = 0;
  function remember(more = {}) {
    const tiles = { ...history.state?.tiles, pages, y: Math.round(scrollY), ...(rooms ? { deck: rooms.deck, at: rooms.at } : {}), ...more };
    try { history.replaceState({ ...history.state, tiles }, ""); } catch { /* The page works without it. */ }
  }

  // ---- The opener. The photograph shown stays until the one asked for is here.
  if (rooms) {
    const { deck, make } = rooms, slides = [], status = one("[role=status]", opener);
    slides[rooms.at] = one(".tl-room", opener);
    let current = rooms.at, target = current, asked = 0, laying = null;
    const place = at => (at + deck.length) % deck.length;
    /** The photograph itself where one of its widths is missing. */
    const whole = img => img.hasAttribute("srcset") && (img.removeAttribute("srcset"), img.removeAttribute("sizes"), true);
    async function ready(img) {
      for (;;) {
        try { await img.decode(); return true; } catch {
          if (img.complete && img.naturalWidth) return true;
          if (!whole(img)) return false;
        }
      }
    }
    function show(at, step) {
      const old = slides[current], next = slides[at], held = old.contains(d.activeElement);
      laying?.finish();
      delete old.dataset.current;
      delete old.dataset.first;
      next.hidden = false;
      next.dataset.current = "";
      if (still.matches || !step) old.hidden = true;
      else {
        next.style.zIndex = 1;
        const speed = parseFloat(getComputedStyle(d.documentElement).getPropertyValue("--mv")) || 1;
        laying = next.animate([{ clipPath: step > 0 ? "inset(0 0 0 100%)" : "inset(0 100% 0 0)" }, { clipPath: "inset(0)" }], { duration: 720 * speed, easing: "cubic-bezier(.65,.02,.13,1)" });
        laying.onfinish = () => { old.hidden = true; next.style.zIndex = ""; laying = null; };
      }
      if (held) next.focus({ preventScroll: true });
      current = rooms.at = at;
      one(".tl-at", opener).textContent = "0" + (at + 1);
      opener.style.setProperty("--at", at);
      remember();
    }
    async function move(step) {
      const serial = ++asked;
      target = place(target + step);
      if (target === current) return;
      if (!slides[target]) {
        slides[target] = make(deck[target]);
        slides[target].hidden = true;
        slides[current].after(slides[target]);
      }
      const at = target, loaded = await ready(one("img", slides[at]));
      if (!loaded) { slides[at].remove(); slides[at] = undefined; }
      if (serial !== asked) return;
      if (!loaded) { target = current; status.textContent = opener.dataset.failed; return; }
      show(at, step);
      const room = deck[at];
      status.textContent = `${at + 1} ${opener.dataset.of} ${deck.length}: ${room.name}, ${room.maker}`;
    }
    if (ordered) turn = at => { if (Number.isInteger(at) && deck[at] && at !== target) move(at - target); };
    const steps = all("[data-move]", opener);
    if (deck.length > 1) {
      for (const button of steps) button.addEventListener("click", () => move(Number(button.dataset.move)));
      opener.addEventListener("keydown", event => {
        if (!["ArrowLeft", "ArrowRight"].includes(event.key) || !plain(event)) return;
        event.preventDefault();
        move(event.key === "ArrowLeft" ? -1 : 1);
      });
      let from = null, swiped = 0;
      opener.addEventListener("touchstart", event => { from = event.touches.length === 1 ? event.touches[0] : null; }, { passive: true });
      opener.addEventListener("touchcancel", () => { from = null; });
      opener.addEventListener("touchend", event => {
        if (!from) return;
        const x = event.changedTouches[0].clientX - from.clientX, y = event.changedTouches[0].clientY - from.clientY;
        from = null;
        if (Math.abs(x) < 44 || Math.abs(x) < 1.5 * Math.abs(y)) return;
        swiped = event.timeStamp;
        move(x < 0 ? 1 : -1);
      }, { passive: true });
      opener.addEventListener("click", event => {
        if (swiped && event.timeStamp - swiped < 450 && event.target.closest(".tl-room")) event.preventDefault();
      }, true);
    }
    // The first photograph is not here: the next room that has one takes its place, once.
    const first = one("img", slides[current]);
    const lost = async () => {
      if (await ready(first)) return;
      first.hidden = true;
      for (let n = 1; n < deck.length; n++) {
        const at = place(current + n), link = make(deck[at]);
        if (!(await ready(one("img", link)))) continue;
        if (target !== current) return;
        link.hidden = true;
        slides[current].after(link);
        slides[at] = link;
        target = at;
        show(at, 0);
        return;
      }
    };
    if (first.complete && !first.naturalWidth) lost();
    else first.addEventListener("error", lost, { once: true });
  }

  // ---- The looks. The one shown is brought into view without moving the page.
  const rail = one(".tl-looks"), expand = one(".tl-expand");
  const open = yes => expand.setAttribute("aria-expanded", String(yes));
  function centre() {
    if (expand.getAttribute("aria-expanded") === "true") return;
    expand.hidden = rail.scrollWidth <= rail.clientWidth + (expand.hidden ? 0 : expand.offsetWidth);
    const now = one("[aria-current]", rail);
    if (now && (now.offsetLeft < rail.scrollLeft || now.offsetLeft + now.offsetWidth > rail.scrollLeft + rail.clientWidth - 40))
      rail.scrollLeft = now.offsetLeft - (rail.clientWidth - now.offsetWidth) / 2;
  }
  expand.addEventListener("click", () => { open(expand.getAttribute("aria-expanded") !== "true"); centre(); });
  one(".tl-line").addEventListener("keydown", event => {
    if (event.key === "Escape" && expand.getAttribute("aria-expanded") === "true") {
      event.stopPropagation(); open(false); centre(); expand.focus();
    }
    const links = all("a", rail), at = links.indexOf(event.target);
    const to = { ArrowLeft: at - 1, ArrowRight: at + 1, Home: 0, End: links.length - 1 }[event.key];
    if (at < 0 || to === undefined || !plain(event)) return;
    event.preventDefault();
    links[(to + links.length) % links.length].focus();
  });
  centre();
  d.fonts?.ready.then(centre);
  w.addEventListener("resize", centre);

  // The top of the list, under the header.
  const inset = () => header.getBoundingClientRect().height;
  const past = () => browse.getBoundingClientRect().top <= inset() + 4;
  const toList = () => w.scrollBy({ top: browse.getBoundingClientRect().top - inset(), behavior: "instant" });
  rail.addEventListener("click", event => {
    // Another look opens on its own rooms, or on its list for a visitor already in this one.
    const link = event.target.closest("a");
    if (link && past()) link.hash = "browse";
  });

  // The filters and the views come back on the way up; the place is kept for Back.
  let y = scrollY, noted = 0;
  w.addEventListener("scroll", () => {
    clearTimeout(noted);
    noted = setTimeout(remember, 250);
    if (Math.abs(scrollY - y) < 6) return;
    bar.classList.toggle("is-back", scrollY < y && !picker.childElementCount && browse.getBoundingClientRect().top < 0);
    y = scrollY;
  }, { passive: true });
  w.addEventListener("pagehide", () => remember());

  // ---- One request at a time: a newer one cancels the older, and a failure keeps the page as it is.
  let request = null, retry = null;
  function cancel() {
    request?.abort();
    request = null;
    root.removeAttribute("aria-busy");
    error.hidden = true;
  }
  async function load(address, apply, quiet = false) {
    cancel();
    const pending = request = new AbortController();
    retry = () => load(address, apply);
    if (!quiet) root.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: pending.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      const page = new DOMParser().parseFromString(await response.text(), "text/html");
      if (!one("#browse", page)) throw Error("not this page");
      if (pending === request) apply(page);
    } catch {
      if (!pending.signal.aborted) error.hidden = false;
    } finally {
      if (pending === request) { root.removeAttribute("aria-busy"); request = null; }
    }
  }
  one("a", error).addEventListener("click", event => {
    if (!retry || !plain(event)) return;
    event.preventDefault();
    retry();
  });

  // ---- Another selection or view of this page, in place: the opener is not drawn again.
  const languages = ".fh-lang, .fb-footer-lang a", groups = ".fm-sub a[data-line]";
  /** Marks a link as the answered page marks the same one. */
  const mark = (link, same) => {
    if (same?.hasAttribute("aria-current")) link.setAttribute("aria-current", same.getAttribute("aria-current"));
    else link.removeAttribute("aria-current");
  };
  const address = url => url.pathname + url.search;
  let shown = address(location);
  /** Takes the list, the tools and every address that follows the selection from a page the server answered. */
  function take(page) {
    one("#results").replaceWith(one("#results", page));
    one("#tools").replaceWith(one("#tools", page));
    picker.replaceChildren();
    one("a", error).href = one(".td-error a", page).href;
    for (const link of all("a", rail)) {
      const same = one(`.tl-looks a[data-look="${link.dataset.look}"]`, page);
      if (same) { link.href = same.href; mark(link, same); }
    }
    centre();
    const lines = all(groups, page);
    all(groups, d).forEach((link, at) => mark(link, lines[at]));
    const others = all(languages, page);
    all(languages, d).forEach((link, at) => { if (others[at]) link.href = others[at].href; });
    bar.classList.remove("is-back");
    pages = 0;
    bind();
  }
  function go(target, focus) {
    const url = new URL(target, location.href);
    url.searchParams.delete("choose");
    return load(url, page => {
      remember();
      take(page);
      shown = address(url);
      url.hash = "browse";
      if (url.href !== location.href) history.pushState({}, "", url);
      toList();
      remember();
      announce(one("#totals").textContent);
      (focus?.() || one(".tl-filter"))?.focus({ preventScroll: true });
    });
  }
  async function addPages(count) {
    for (let n = 0; n < count; n++) {
      const link = one(".td-page a");
      if (!link) return;
      await load(link.href, append, true);
    }
  }
  function append(page) {
    const cards = all("#results article", page);
    if (!cards.length) throw Error("no cards");
    one(".td-grid").append(...cards);
    one(".td-page").replaceWith(one(".td-page", page));
    pages++;
    cards.forEach(bindCard);
    return cards;
  }
  w.addEventListener("popstate", event => {
    const kept = event.state?.tiles;
    turn(kept?.at);
    if (address(location) === shown) { remember(kept ? { y: kept.y } : {}); return; }
    const url = new URL(location.href), at = kept?.y;
    load(url, async page => {
      shown = address(url);
      take(page);
      if (kept?.pages) await addPages(kept.pages);
      if (at !== undefined) w.scrollTo({ top: at, behavior: "instant" });
      remember();
      announce(one("#totals").textContent);
    });
  });

  // ---- The filters, in place, every group at once.
  const params = form => {
    const url = new URL(form.action);
    url.search = new URLSearchParams(new FormData(form));
    return url;
  };
  function close(focus = true) {
    cancel();
    picker.replaceChildren();
    one(".tl-filter").setAttribute("aria-expanded", "false");
    if (focus) one(".tl-filter").focus({ preventScroll: true });
  }
  function openFilters(target) {
    // The choices ticked and not yet shown go along to another part of a long group.
    const draft = one(".tl-panel"), url = new URL(target);
    if (draft) {
      const kept = params(draft);
      for (const key of ["choose", "find", "offset"]) if (url.searchParams.has(key)) kept.searchParams.set(key, url.searchParams.get(key));
      url.search = kept.search;
    }
    one(".tl-filter").setAttribute("aria-expanded", "true");
    load(url, page => {
      picker.replaceChildren(...one("#filters", page).childNodes);
      bar.classList.remove("is-back");
      const link = one(".tl-filter");
      if (!draft) link.focus({ preventScroll: true });
      if (picker.getBoundingClientRect().bottom > innerHeight || past()) toList();
    }).then(() => { if (!picker.childElementCount) one(".tl-filter").setAttribute("aria-expanded", "false"); });
  }
  /** The numbers and what can still be chosen, for the choices ticked so far. */
  function count(form) {
    const url = params(form);
    url.searchParams.set("choose", one("input[type=checkbox]", form).name);
    url.hash = "";
    load(url, page => {
      const answer = one(".tl-panel", page);
      if (!answer) throw Error("no filters");
      const found = new Map(all("input[type=checkbox]", answer).map(input => [input.name + "=" + input.value, input]));
      for (const input of all("input[type=checkbox]", form)) {
        const now = found.get(input.name + "=" + input.value);
        if (!now) continue;
        input.disabled = now.disabled && !input.checked;
        one("small", input.parentElement).textContent = one("small", now.parentElement).textContent;
      }
      one("output", form).textContent = one("output", answer).textContent;
    }, true);
  }
  browse.addEventListener("change", event => {
    const form = event.target.closest(".tl-panel");
    if (form) count(form);
  });
  browse.addEventListener("submit", event => {
    event.preventDefault();
    go(params(event.target));
  });
  browse.addEventListener("keydown", event => {
    if (event.key !== "Escape" || !picker.childElementCount) return;
    event.preventDefault();
    close();
  });
  browse.addEventListener("click", event => {
    const link = event.target.closest("a");
    if (!link || !plain(event)) return;
    if (link.matches("[data-options]")) {
      event.preventDefault();
      if (link.matches(".tl-filter") && picker.childElementCount) close();
      else openFilters(link.href);
    } else if (link.matches("[data-reset]")) {
      event.preventDefault();
      const form = link.closest("form");
      for (const input of all("input[type=checkbox]", form)) input.checked = false;
      for (const input of all('input[type=hidden]:not([name="view"], [name="line"])', form)) input.remove();
      count(form);
    } else if (link.matches("[data-swap]")) {
      event.preventDefault();
      const at = all("[data-chip]").indexOf(link), view = link.dataset.view;
      go(link.href, () => (rail.contains(link) ? link : view ? one(`[data-view="${view}"]`) : at < 0 ? null : all("[data-chip]")[at] || all("[data-chip]").at(-1)));
    } else if (link.matches(".td-page a")) {
      event.preventDefault();
      if (request) return;
      load(link.href, page => {
        const cards = append(page);
        one("h3 a", cards[0]).focus({ preventScroll: true });
        cards[0].scrollIntoView({ block: "start", behavior: "instant" });
        announce(one(".td-page").textContent.trim());
        remember();
      });
    }
  });

  // The other language opens on the same rooms, and on its list for a visitor already in this one.
  d.addEventListener("click", event => {
    const link = event.target.closest?.(ordered ? languages + "," + groups : languages);
    if (!link || !plain(event)) return;
    if (past()) link.hash = "browse";
    if (rooms) try {
      sessionStorage.setItem("afd.tiles.deck", JSON.stringify({ path: new URL(link.href).pathname, ids: rooms.deck.map(room => room.id), at: rooms.at }));
    } catch { /* It opens on rooms of its own. */ }
  });

  // ---- A card's picture that cannot be loaded says so in its place; a swatch leaves its place to the others.
  function bindCard(card) {
    for (const img of all("img", card)) {
      const failed = () => {
        if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
        const band = img.closest(".tl-band, .tl-strip img");
        if (band) { band.remove(); return; }
        img.hidden = true;
        img.parentElement.classList.add("ad-media--empty");
        one(".ad-media__msg", card).hidden = false;
      };
      img.onerror = failed;
      if (img.complete && !img.naturalWidth && img.getAttribute("src") && img.loading !== "lazy") failed();
    }
  }
  function bind() {
    const filter = one(".tl-filter");
    if (filter) {
      filter.setAttribute("aria-controls", "filters");
      filter.setAttribute("aria-expanded", String(picker.childElementCount > 0));
    }
    all(".td-card").forEach(bindCard);
  }
  bind();

  // A page the browser built again for Back or Forward: the pages that were added, then the place.
  const kept = history.state?.tiles;
  if (performance.getEntriesByType("navigation")[0]?.type === "back_forward" && kept?.pages) {
    addPages(kept.pages).then(() => { w.scrollTo({ top: kept.y, behavior: "instant" }); remember(); });
  } else {
    pages = 0;
    remember();
  }
})();
