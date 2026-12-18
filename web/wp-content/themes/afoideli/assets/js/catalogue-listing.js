/*
 * The shared client of the listing pages (D-103; docs/rules/performance.md). A category page's first HTML holds a
 * bounded batch of each of its lists; everything after it comes from the plugin's route
 * GET /wp-json/afd/v1/listing/<family>, asked through this file: the next batch of a list, the cards of a selection,
 * the choices of one filter group. A family's own script decides what to ask and what to draw; this file does the
 * asking the same way for every family:
 *
 *   - one request at a time on each channel: a newer request cancels the one before it, and an answer that arrives
 *     after a newer request was sent is dropped, so the page never shows the results of an older selection;
 *   - typing waits a moment before it asks (`later`);
 *   - a selection, the open view and how far each list was opened are kept in the browser's history entry, so that
 *     Back from a product returns to the same cards at the same place. Nothing personal is sent or stored: the saved
 *     list stays in the browser, as before.
 *
 * It holds no word of its own. `AFD.listing(root)` reads the route and the page's build, language and sub-category
 * from the root element's data attributes.
 */
(() => {
  "use strict";
  const AFD = window.AFD;
  if (!AFD) return;

  AFD.listing = root => {
    const base = root.dataset.listing || "";
    const fixed = { lang: root.dataset.lang || "el", sub: root.dataset.sub || "", v: root.dataset.build || "" };
    const channels = new Map();
    const timers = new Map();
    const key = "afdListing";
    // Reuse the initial response after the family has validated and applied the shared selection.
    let first = null;

    // Asks the route. `query` is a map of parameter to value; a list is sent comma-separated and an empty value is
    // left out. Resolves to the answer, or to null when a newer request on the same channel replaced this one.
    // Rejects when the request failed: the caller says so on the page and keeps what it shows.
    async function ask(query, channel = "cards") {
      const state = channels.get(channel) || { number: 0, controller: null };
      channels.set(channel, state);
      if (state.controller) state.controller.abort();
      const number = ++state.number;
      const controller = state.controller = new AbortController();
      const url = new URL(base, location.href);
      for (const [name, value] of Object.entries({ ...fixed, ...query })) {
        const text = Array.isArray(value) ? value.join(",") : String(value ?? "");
        if (text !== "") url.searchParams.set(name, text);
      }
      if (channel === "cards" && category && query.views && !query.offset) {
        ++changed;
        url.searchParams.set("words", "chips");
      }
      if (channel === "shared" || (channel === "cards" && first)) {
        url.searchParams.sort();
        const ready = first;
        first = null;
        if (ready?.href === url.href) {
          alternate = ready.body.alternate || {};
          return ready.body;
        }
      }
      try {
        const response = await fetch(url, { signal: controller.signal, credentials: "omit", headers: { Accept: "application/json" } });
        if (!response.ok) throw new Error("listing " + response.status);
        const body = await response.json();
        if (number !== state.number) return null;
        if (channel === "shared") first = { href: url.href, body };
        if (category && channel === "cards") alternate = body.alternate || {};
        return body;
      } catch (error) {
        if (controller.signal.aborted || number !== state.number) return null;
        throw error;
      }
    }

    // Runs `run` once, `wait` milliseconds after the last call with the same name.
    function later(name, run, wait = 150) {
      if (name === "query") ++changed;
      clearTimeout(timers.get(name));
      timers.set(name, setTimeout(run, wait));
    }

    // A shared category address holds the public selection in its fragment. Keep scroll, batch
    // sizes and open panels in this history entry only. Collection pages own their own addresses.
    const preference = "afd:catalogue-view";
    const category = !!root.querySelector(".listing-bar");
    const shared = hash => /^#view=(?:product|collection)(?:&|$)/u.test(hash);
    let explicit = shared(location.hash);
    let alternate = {};
    let changed = 0;
    function prefer(kind) {
      explicit = true;
      try { sessionStorage.setItem(preference, kind); } catch { /* Optional preference. */ }
    }
    function load() {
      try {
        const saved = history.state && history.state[key];
        return saved && saved.path === location.pathname && (!category || saved.hash === location.hash) ? saved : null;
      } catch {
        return null;
      }
    }
    function save(state, selected, kind) {
      const url = new URL(location.href);
      if (category && selected && kind) {
        ++changed;
        const params = new URLSearchParams({ view: kind });
        const other = new URLSearchParams(params);
        for (const [facet, ids] of Object.entries(selected)) {
          if (!ids.length) continue;
          if (facet === "q") {
            params.set("q", ids.slice(0, 80));
            other.set("q", ids.slice(0, 80));
          } else {
            params.set(facet, ids.slice(0, 40).join(","));
            const paired = [...new Set(ids.flatMap(id => alternate[id] || []))].slice(0, 40);
            if (paired.length) other.set(facet, paired.join(","));
          }
        }
        // Do not appropriate unrelated anchors, such as a shared list's fragment.
        const owns = !url.hash || shared(url.hash);
        const write = explicit || params.size > 1;
        if (owns) url.hash = write ? params : "";
        for (const link of document.querySelectorAll(".fb-footer-lang a[lang]")) {
          link.hash = write ? (link.lang === fixed.lang ? params : other) : "";
        }
      }
      try {
        history.replaceState({ ...(history.state || {}), [key]: { ...state, path: url.pathname, hash: url.hash } }, "", url);
      } catch { /* A browser that refuses keeps working; Back then opens the page as first sent. */ }
    }

    // Only the route supplies chip text and translated ids. Bound the group sizes as on
    // the server. A stale address cannot manufacture a label or ask for a large batch.
    async function start(groups, kinds, restore, initial, failed) {
      const saved = load();
      if (saved) {
        try { history.scrollRestoration = "manual"; } catch { /* Native placement. */ }
        return restore(saved);
      }
      const params = new URLSearchParams(explicit ? location.hash.slice(1) : "");
      let kind = params.get("view");
      if (!kind) {
        try { kind = sessionStorage.getItem(preference); } catch { /* Use the page's default. */ }
      }
      if (!kinds.includes(kind)) return initial();
      if (kind !== kinds[0]) explicit = true;
      const state = { view: kind, q: (params.get("q") || "").slice(0, 80), chosen: {} };
      const picked = {};
      for (const group of groups) {
        const ids = (params.get(group) || "").split(",").filter(id => /^[1-9]\d{0,14}$/u.test(id)).slice(0, 40);
        if (ids.length) picked[group] = [...new Set(ids)];
      }
      if (Object.keys(picked).length) {
        const revision = changed;
        root.setAttribute("aria-busy", "true");
        try {
          const answer = await ask({ ...picked, q: state.q.trim(), words: "chips", views: kinds,
            offset: 0, limit: Number(root.dataset.batch) || 24,
            spread: root.matches(".sanitary") && groups.includes("finish") ? "finish" : "" }, "shared");
          if (revision !== changed || !answer) {
            first = null;
            return;
          }
          for (const [group, ids] of Object.entries(picked)) {
            const words = answer.words?.[group];
            state.chosen[group] = ids.filter(id => words?.[id]).map(id => [id, words[id]]);
          }
        } catch {
          if (revision === changed) {
            // Keep the address for retry and let the visitor continue with the plain catalogue.
            const address = location.href;
            initial();
            history.replaceState({ ...history.state, [key]: null }, "", address);
            failed();
          }
          return;
        } finally {
          root.removeAttribute("aria-busy");
        }
      }
      try {
        return await restore(state, true);
      } finally {
        first = null;
      }
    }
    if (category) addEventListener("hashchange", event => {
      // Pasting a second, same-page address does not normally reload a document.
      if (shared(location.hash) || (shared(new URL(event.oldURL).hash) && !location.hash)) location.reload();
    });

    // Turns the HTML of some cards into elements.
    function nodes(html) {
      const holder = document.createElement("template");
      holder.innerHTML = html || "";
      return [...holder.content.children];
    }

    // On the way back through a long grid, bring the actual tabs and removable chips within reach.
    // No cloned controls. Return to the top of the results when an inline group or a new view opens.
    const bar = root.querySelector(".listing-bar");
    if (bar) {
      const compact = matchMedia("(max-width: 1050px) and (min-height: 480px)");
      let last = scrollY;
      addEventListener("scroll", () => {
        if (!compact.matches || Math.abs(scrollY - last) < 14) return;
        bar.classList.toggle("is-returning", scrollY < last);
        last = scrollY;
      }, { passive: true });
      bar.addEventListener("click", event => {
        if (!compact.matches || !event.target.closest("button") || !bar.classList.contains("is-returning")) return;
        bar.classList.remove("is-returning");
        if (bar.getBoundingClientRect().top < 0) bar.scrollIntoView({ block: "start", behavior: "instant" });
      }, true);
      // Keep a keyboard user's focused card clear of the bar as the browser scrolls up to it.
      root.addEventListener("focusin", event => {
        if (!bar.contains(event.target) && event.target.matches(":focus-visible")) bar.classList.remove("is-returning");
      });
    }
    function filterCount(number) {
      const label = bar?.querySelector("[data-filter-count]");
      if (label) label.textContent = number ? String(number) : "";
    }

    return { ask, later, load, save, nodes, filterCount, prefer, start };
  };
})();
