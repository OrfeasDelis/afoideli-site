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
      try {
        const response = await fetch(url, { signal: controller.signal, credentials: "omit", headers: { Accept: "application/json" } });
        if (!response.ok) throw new Error("listing " + response.status);
        const body = await response.json();
        return number === state.number ? body : null;
      } catch (error) {
        if (controller.signal.aborted || number !== state.number) return null;
        throw error;
      }
    }

    // Runs `run` once, `wait` milliseconds after the last call with the same name.
    function later(name, run, wait = 150) {
      clearTimeout(timers.get(name));
      timers.set(name, setTimeout(run, wait));
    }

    // The page's state in this history entry, for this address only.
    function load() {
      try {
        const saved = history.state && history.state[key];
        return saved && saved.path === location.pathname ? saved : null;
      } catch {
        return null;
      }
    }
    function save(state) {
      try {
        history.replaceState({ ...(history.state || {}), [key]: { ...state, path: location.pathname } }, "");
      } catch { /* A browser that refuses keeps working; Back then opens the page as first sent. */ }
    }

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

    return { ask, later, load, save, nodes, filterCount };
  };
})();
