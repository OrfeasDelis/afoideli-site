/*
 * The Moodboards boards in the visitor's browser (docs/design/pages/MOODBOARDS.md, D-146): two boards, A and B, kept in
 * localStorage under one key for both languages. Nothing here is sent to the server and nothing is in the page's HTML.
 *
 * window.AFD.moodboards is the entry point other pages use to add to a board (pull request 3: «add to board» from a
 * product page and a brand's collection preview):
 *
 *   AFD.moodboards.add({ entry, choice }, { board, combo })  → the new layer, or null when the board is full or the
 *       entry:  { id, name, brandName, href }                  choice is not valid
 *       choice: an item of GET /wp-json/afd/v1/moodboards/<collection> (or its `cover`), or of /moodboards/selection
 *       board:  0 (A) or 1 (B); default the board last open
 *       combo:  { id, ref, sel, parts } for the parts of one product placed together (D-162), else left out
 *   assets/js/moodboards-add.js draws the «Add to board» action of the product pages on it (D-160); a brand page's
 *   collection preview will call it the same way, with an entry and its `cover` or a choice of the collection.
 *   AFD.moodboards.read() / write(state) / subscribe(fn) / KEY
 *
 * A layer is { id, key: "<collection>|<choice>", entry, choice, x, y, w, z, pinned, retired }: x, y and w are shares of
 * the board's side in per cent; the height follows the picture's own proportion. Each layer has its own id, so the same
 * choice placed twice is two layers with their own finish and place. Saved layers of a choice the catalogue no longer
 * holds are kept and flagged by the board's page, never replaced by another finish.
 */
(() => {
  "use strict";
  const w = window;
  const AFD = (w.AFD = w.AFD || {});
  const KEY = "afoideli:moodboards:1";
  const BOARDS = 2;
  const MAX_LAYERS = 40;
  const listeners = new Set();
  const TYPES = new Set(["tile-sample", "isolated-product", "chip", "detail", "collection-photo", "illustration"]);

  const empty = () => ({ v: 1, active: 0, boards: Array.from({ length: BOARDS }, () => ({ layers: [] })) });
  const text = (value, max = 300) => (typeof value === "string" ? value.replace(/[\p{Cc}\p{Cf}]/gu, "").slice(0, max) : "");
  const share = (value, min, max, fallback) => (Number.isFinite(value) ? Math.min(max, Math.max(min, value)) : fallback);
  const path = (value) => (typeof value === "string" && /^\/(?!\/)[^\\\s]*$/u.test(value) ? value.slice(0, 700) : "");
  const address = (value) => (typeof value === "string" && /^(https?:\/\/|\/)[^\s]*$/u.test(value) ? value.slice(0, 900) : "");

  /** A choice as stored: what the route gave, read again, so that nothing else rides in storage. */
  /** An article reference as stored: the product page's address and the saved item's id. */
  function cleanRef(ref) {
    return ref && typeof ref === "object" && path(ref.href) && text(ref.save, 200)
      ? { product: text(ref.product, 120), finish: ref.finish === null || ref.finish === undefined ? null : text(ref.finish, 120), code: ref.code === null || ref.code === undefined ? null : text(ref.code, 120), href: path(ref.href), save: text(ref.save, 200), name: text(ref.name, 200) }
      : null;
  }

  /** Parts placed together from a product page (D-162): one id, and the configuration they make together. */
  function cleanCombo(combo) {
    if (!combo || typeof combo !== "object" || !/^[a-z0-9]{6,32}$/u.test(combo.id || "")) return null;
    const ref = cleanRef(combo.ref);
    const parts = Number(combo.parts) | 0;
    return ref === null || parts < 2 || parts > 8 ? null : { id: combo.id, ref, sel: text(combo.sel, 300), parts };
  }

  function cleanChoice(choice) {
    if (!choice || typeof choice !== "object" || !TYPES.has(choice.type)) return null;
    const image = choice.image && typeof choice.image === "object" ? choice.image : null;
    if (image === null || !path(image.src)) return null;
    const ref = cleanRef(choice.ref);
    return {
      id: text(choice.id, 191),
      label: text(choice.label, 200),
      model: choice.model === null ? null : text(choice.model, 200),
      component: choice.component === null ? null : text(choice.component, 200),
      image: { src: path(image.src), url: address(image.url), srcset: text(image.srcset, 4000), width: Math.max(0, Number(image.width) | 0), height: Math.max(0, Number(image.height) | 0), alt: text(image.alt, 300) },
      type: choice.type,
      labelled: choice.labelled === true,
      exact: choice.exact === true && ref !== null,
      ref: choice.exact === true ? ref : null,
    };
  }

  function cleanEntry(entry) {
    if (!entry || typeof entry !== "object" || !/^[a-z0-9-]{1,64}$/u.test(entry.id || "")) return null;
    return { id: entry.id, name: text(entry.name, 200), brandName: text(entry.brandName, 200), href: path(entry.href) };
  }

  function cleanLayer(layer) {
    if (!layer || typeof layer !== "object") return null;
    const entry = cleanEntry(layer.entry);
    const choice = cleanChoice(layer.choice);
    if (entry === null || choice === null || !choice.id) return null;
    return {
      id: /^[a-z0-9]{6,32}$/u.test(layer.id || "") ? layer.id : uid(),
      key: `${entry.id}|${choice.id}`,
      entry,
      choice,
      x: share(layer.x, -20, 100, 10),
      y: share(layer.y, -20, 100, 10),
      w: share(layer.w, 6, 100, 34),
      z: share(layer.z, 0, 1000, 0),
      pinned: layer.pinned === true,
      retired: layer.retired === true,
      combo: cleanCombo(layer.combo),
    };
  }

  function clean(state) {
    const out = empty();
    if (!state || typeof state !== "object" || state.v !== 1 || !Array.isArray(state.boards)) return out;
    out.active = state.active === 1 ? 1 : 0;
    for (let b = 0; b < BOARDS; b++) {
      const layers = Array.isArray(state.boards[b]?.layers) ? state.boards[b].layers : [];
      out.boards[b].layers = layers.map(cleanLayer).filter(Boolean).slice(0, MAX_LAYERS);
    }
    return out;
  }

  let memory = null; // When storage is refused, the boards live as long as the page.
  let storable = true;
  function read() {
    try {
      const raw = w.localStorage.getItem(KEY);
      return clean(raw === null ? null : JSON.parse(raw));
    } catch {
      storable = false;
      return memory === null ? empty() : clean(memory);
    }
  }
  function write(state) {
    const next = clean(state);
    memory = next;
    try {
      w.localStorage.setItem(KEY, JSON.stringify(next));
      storable = true;
    } catch {
      storable = false;
    }
    for (const listener of listeners) listener(next);
    return next;
  }
  function uid() {
    const bytes = new Uint8Array(8);
    (w.crypto || {}).getRandomValues ? w.crypto.getRandomValues(bytes) : bytes.forEach((_, i) => (bytes[i] = (Math.random() * 256) | 0));
    return Array.from(bytes, (b) => b.toString(16).padStart(2, "0")).join("");
  }

  /** Where a new layer goes: a cascade from the top left, so that the newest is never under the others. */
  function place(layers, aspect) {
    const n = layers.length;
    // The reference's starting proportions: a sample about half the board, a tall object about a third.
    const width = aspect > 1.4 ? 32 : 46;
    return { x: 8 + ((n * 7) % 46), y: 8 + ((n * 5) % 40), w: width, z: layers.reduce((top, layer) => Math.max(top, layer.z), 0) + 1 };
  }

  /** Adds a choice to a board; returns the layer, or null. */
  function add(item, options = {}) {
    const entry = cleanEntry(item && item.entry);
    const choice = cleanChoice(item && item.choice);
    if (entry === null || choice === null) return null;
    const state = read();
    const board = options.board === 0 || options.board === 1 ? options.board : state.active;
    const layers = state.boards[board].layers;
    if (layers.length >= MAX_LAYERS) return null;
    const aspect = choice.image.width > 0 && choice.image.height > 0 ? choice.image.height / choice.image.width : 1;
    const layer = { id: uid(), key: `${entry.id}|${choice.id}`, entry, choice, ...place(layers, aspect), pinned: false, retired: false, combo: cleanCombo(options.combo) };
    layers.push(layer);
    state.active = board;
    write(state);
    return layer;
  }

  function subscribe(listener) {
    listeners.add(listener);
    return () => listeners.delete(listener);
  }

  // Another tab changed the boards: every page that shows them follows.
  w.addEventListener("storage", (event) => {
    if (event.key === KEY || event.key === null) {
      const state = read();
      for (const listener of listeners) listener(state);
    }
  });

  AFD.moodboards = Object.freeze({
    KEY,
    MAX_LAYERS,
    read,
    write,
    add,
    clean,
    cleanChoice,
    cleanCombo,
    uid,
    subscribe,
    storable: () => storable,
  });
})();
