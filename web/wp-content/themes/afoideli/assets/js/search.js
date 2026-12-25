/*
 * Afoi Deli theme: search.js, loaded on every page before core.js (D-116). The search fields' logic, as window.AFD.lib.
 * search: what the header's and the menu's fields ask and how their picks are listed (the Node site's
 * components/shell/SearchPicks/search-picks.ts). It replaces the generated gen/search.js, which matched the words in
 * the browser against a static document of 154 entries: the server now matches them against every record the import
 * published (the plugin's GET /wp-json/afd/v1/search), and this file only asks it, for the first eight and the count.
 *
 * Classic script, defer, ES2020, no dependency. Nothing here throws when the route cannot be reached: the field then
 * offers the results page, as it did when the document could not be loaded.
 */
(() => {
  "use strict";

  const w = window;
  const AFD = (w.AFD = w.AFD || {});
  AFD.lib = AFD.lib || {};
  if (AFD.lib.search !== undefined) return;

  /** The shortest query the fields ask about, and how many picks they list (search-picks.ts). */
  const MIN_QUERY_LENGTH = 2;
  const MAX_PICKS = 8;
  /** How long typing must pause before the server is asked, in milliseconds. */
  const PAUSE_MS = 120;
  /** How many answers a page keeps, so that typing back and forth asks nothing twice. */
  const KEEP = 40;

  function config() {
    const element = document.getElementById("afoideli-config");
    try {
      const value = element === null ? null : JSON.parse(element.textContent || "null");
      return value !== null && typeof value === "object" ? value : {};
    } catch {
      return {};
    }
  }

  const isAsking = (query) => query.trim().length >= MIN_QUERY_LENGTH;

  const resultsAddress = (results, query) => `${results}?q=${encodeURIComponent(query.trim())}`;

  /** The options a field lists for a state ({ status, answer }): the picks, then «all results» when there are more. */
  function pickOptions(state, query, results) {
    if (!isAsking(query)) return [];
    if (state.status === "failed") return [{ kind: "all", href: resultsAddress(results, query), total: null }];
    if (state.status !== "ready" || state.answer === null) return [];
    const picks = state.answer.entries.map((entry) => ({ kind: "pick", entry }));
    return state.answer.total > picks.length ? [...picks, { kind: "all", href: resultsAddress(results, query), total: state.answer.total }] : picks;
  }

  const optionHref = (option) => (option.kind === "pick" ? option.entry.href : option.href);

  /** The small line under a pick: its kind, and its line when that says more (a brand's line is its kind alone). */
  function pickLine(kind, entry) {
    return entry.kind === "brand" || entry.meta === "" || entry.meta === kind ? kind : `${kind} · ${entry.meta}`;
  }

  function enterHref(options, active, query, results) {
    const chosen = active >= 0 ? options[active] : undefined;
    if (chosen !== undefined) return optionHref(chosen);
    return isAsking(query) ? resultsAddress(results, query) : null;
  }

  function nextActive(active, key, count) {
    if (count === 0) return -1;
    return key === "ArrowDown" ? Math.min(active + 1, count - 1) : Math.max(active - 1, -1);
  }

  const isSitePath = (value) => typeof value === "string" && value.startsWith("/") && !value.startsWith("//") && !value.includes("\\");
  const KINDS = ["brand", "collection", "product"];

  /** The route's answer, checked at the boundary: every pick is a link on this site. */
  function parseAnswer(value) {
    if (value === null || typeof value !== "object" || !Array.isArray(value.entries) || typeof value.total !== "number") return null;
    const entries = value.entries.filter(
      (entry) => entry !== null && typeof entry === "object" && KINDS.includes(entry.kind) && typeof entry.name === "string" && typeof entry.meta === "string" && isSitePath(entry.href),
    );
    // A collection found by its colours is a pick for each: the colour's name, under its maker and collection (D-224).
    const picks = entries.flatMap((entry) => {
      const choices = Array.isArray(entry.choices) ? entry.choices.filter((choice) => choice !== null && typeof choice === "object" && typeof choice.name === "string" && isSitePath(choice.href)) : [];
      return choices.length === 0 ? [entry] : choices.map((choice) => ({ ...entry, name: choice.name, meta: [entry.meta, entry.name].filter(Boolean).join(" · "), href: choice.href }));
    });
    return { total: value.total + picks.length - entries.length, entries: picks.slice(0, MAX_PICKS) };
  }

  const answers = new Map();

  /** What the server finds for a query: the first eight and the count. Kept per query while the page stays open. */
  function ask(query) {
    const words = query.trim().replace(/\s+/gu, " ");
    const known = answers.get(words);
    if (known !== undefined) return known;
    const settings = config();
    const route = typeof settings.search === "object" && settings.search !== null ? settings.search : {};
    if (typeof route.url !== "string" || route.url === "") return Promise.reject(new Error("the search route is not configured"));
    const address = new URL(route.url, w.location.href);
    address.searchParams.set("lang", settings.lang === "en" ? "en" : "el");
    address.searchParams.set("q", words);
    address.searchParams.set("limit", String(MAX_PICKS));
    if (route.build) address.searchParams.set("v", String(route.build));
    const load = fetch(address.href, { credentials: "same-origin", headers: { Accept: "application/json" } }).then(async (response) => {
      if (!response.ok) throw new Error(`the search answered ${response.status}`);
      const answer = parseAnswer(await response.json());
      if (answer === null) throw new Error("the search's answer is not one");
      return answer;
    });
    answers.set(words, load);
    if (answers.size > KEEP) answers.delete(answers.keys().next().value);
    load.catch(() => answers.delete(words));
    return load;
  }

  AFD.lib.search = Object.freeze({ MIN_QUERY_LENGTH, MAX_PICKS, PAUSE_MS, isAsking, resultsAddress, pickOptions, optionHref, pickLine, enterHref, nextActive, ask });
})();
