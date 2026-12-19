/*
 * The Moodboards editor (docs/design/pages/MOODBOARDS.md, D-146), loaded on /moodboards and /en/moodboards only, after
 * the board's storage (assets/js/moodboards-store.js). It is the merged frame proposal's studio (#76:
 * docs/design/proposals/frame/, Moodboards, Layout and Material picker) on the theme's markup, drawn from the
 * visitor's own browser: two boards, A and B, of layers placed, resized, stacked, pinned, duplicated, replaced and
 * given another finish of the same model, with undo and redo, an arrangement in a grid, an enlarged view and a
 * comparison of the two boards. Pointer, touch and keyboard each do all of it.
 *
 * Every picture comes from the plugin's Moodboards index (GET /wp-json/afd/v1/moodboards…), fetched when the visitor
 * opens the picker or a collection. On load, the saved choices are asked of the index again in the page's language: a
 * choice the catalogue no longer holds is flagged and kept, never replaced by another finish. Only a choice with an
 * article reference (`ref`) can enter the saved list or a quote; the board says which of its layers are visual
 * references before either.
 */
(() => {
  "use strict";
  const w = window;
  const d = document;
  const root = d.querySelector("[data-mb]");
  const AFD = w.AFD;
  if (!root || !AFD || !AFD.moodboards) return;
  let data;
  try {
    data = JSON.parse(d.getElementById("mb-data").textContent);
  } catch {
    return;
  }
  const store = AFD.moodboards;
  const words = data.words;
  const LANG = data.lang === "en" ? "en" : "el";
  const LIMIT = Math.min(48, Number(data.limit) || 24);
  const HISTORY = 50;
  const reduce = w.matchMedia("(prefers-reduced-motion: reduce)");
  const fmt = (key, ...values) => {
    let i = 0;
    return String(words[key] ?? key)
      .replace(/%(\d)\$[sd]/gu, (_, n) => String(values[Number(n) - 1] ?? ""))
      .replace(/%[sd]/gu, () => String(values[i++] ?? ""))
      .replace(/%%/gu, "%");
  };
  const boardName = (b) => (b === 1 ? "B" : "A");
  const plural = (n, base) => (n === 1 ? words[`${base}_one`] : fmt(`${base}_other`, n));

  /** An element: h("button", { class, onclick, … }, ...children). */
  function h(tag, attrs = {}, ...children) {
    const el = d.createElement(tag);
    for (const [key, value] of Object.entries(attrs)) {
      if (value === null || value === undefined || value === false) continue;
      if (key.startsWith("on") && typeof value === "function") el.addEventListener(key.slice(2), value);
      else if (key === "class") el.className = value;
      else if (key === "text") el.textContent = value;
      else el.setAttribute(key, value === true ? "" : String(value));
    }
    for (const child of children.flat()) if (child !== null && child !== undefined && child !== false) el.append(child.nodeType ? child : d.createTextNode(String(child)));
    return el;
  }
  const icon = (name) => {
    const paths = {
      undo: "M9 14 4 9l5-5M4 9h11a5 5 0 0 1 0 10h-3",
      redo: "m15 14 5-5-5-5M20 9H9a5 5 0 0 0 0 10h3",
      grid: "M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z",
      expand: "M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5",
      plus: "M12 5v14M5 12h14",
      minus: "M5 12h14",
      left: "m15 18-6-6 6-6",
      right: "m9 18 6-6-6-6",
      up: "m18 15-6-6-6 6",
      down: "m6 9 6 6 6-6",
      back: "M8 8h12v12H8zM4 4h12v2M4 4v12h2",
      front: "M4 4h12v12H4zM8 20h12V8",
      copy: "M8 8h12v12H8zM4 16V4h12",
      pin: "M12 17v5M5 9l7-7 7 7-3 1-2 5H10L8 10z",
      close: "M6 6l12 12M18 6 6 18",
      swap: "M4 7h13l-3-3M20 17H7l3 3",
      finish: "M12 3a9 9 0 1 0 0 18c1.7 0 2-1.5 1-2.5-.9-1-.4-2.5 1-2.5h2a4 4 0 0 0 4-4c0-5-4-9-8-9z",
      move: "M12 3v18M3 12h18M12 3l-3 3m3-3 3 3M12 21l-3-3m3 3 3-3M3 12l3-3m-3 3 3 3M21 12l-3-3m3 3-3 3",
    };
    const svg = d.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("class", "mb-icon");
    svg.setAttribute("viewBox", "0 0 24 24");
    svg.setAttribute("aria-hidden", "true");
    const p = d.createElementNS("http://www.w3.org/2000/svg", "path");
    p.setAttribute("d", paths[name] || "");
    svg.append(p);
    return svg;
  };
  const picture = (image, alt, sizes, eager = false) => {
    const img = h("img", { src: image.url || AFD.media?.(image.src) || image.src, alt: alt ?? image.alt ?? "", loading: eager ? "eager" : "lazy", decoding: "async", draggable: "false" });
    if (image.srcset) {
      img.setAttribute("srcset", image.srcset);
      img.setAttribute("sizes", sizes);
    }
    if (image.width > 0 && image.height > 0) {
      img.width = image.width;
      img.height = image.height;
    }
    return img;
  };

  // ------------------------------------------------------------------------------------------------ requests

  const cache = new Map();
  async function ask(url, params) {
    const target = new URL(url, w.location.href);
    target.searchParams.set("lang", LANG);
    for (const [key, value] of Object.entries(params || {})) if (value !== "" && value !== null && value !== undefined) target.searchParams.set(key, String(value));
    target.searchParams.set("v", String(data.build));
    const key = target.toString();
    if (cache.has(key)) return cache.get(key);
    const promise = fetch(key, { headers: { Accept: "application/json" }, credentials: "omit" }).then((response) => {
      if (response.status === 404) return { found: false, choices: [], total: 0 };
      if (!response.ok) throw new Error(String(response.status));
      return response.json();
    });
    cache.set(key, promise);
    promise.catch(() => cache.delete(key));
    return promise;
  }
  const findEntries = (params) => ask(data.routes.find, params);
  const entryChoices = (id, offset = 0) => ask(data.routes.entry + encodeURIComponent(id), { offset, limit: LIMIT });
  const lookup = (ids) => ask(data.routes.choices, { ids: ids.join(",") });

  // ------------------------------------------------------------------------------------------------ state

  let state = store.read();
  const history = [
    { past: [], future: [] },
    { past: [], future: [] },
  ];
  let selected = null; // A layer's id on the active board.
  let nudging = false; // Whether the dock's arrows are open.
  const board = () => state.boards[state.active];
  const layerOf = (id) => board().layers.find((layer) => layer.id === id) || null;
  const snapshot = () => JSON.stringify(board().layers);

  /** Every change of a board goes through here: one step of its undo, then storage, then the drawing. */
  function commit(change, announcement) {
    const before = snapshot();
    change(board());
    const after = snapshot();
    if (before === after) return;
    const h0 = history[state.active];
    h0.past.push(before);
    if (h0.past.length > HISTORY) h0.past.shift();
    h0.future = [];
    persist();
    if (announcement) say(announcement);
  }
  let silent = false;
  function persist() {
    silent = true;
    state = store.write(state);
    silent = false;
    render();
  }
  function undo() {
    const h0 = history[state.active];
    if (!h0.past.length) return;
    h0.future.push(snapshot());
    board().layers = JSON.parse(h0.past.pop());
    if (selected && !layerOf(selected)) selected = null;
    persist();
    say(words.undo);
  }
  function redo() {
    const h0 = history[state.active];
    if (!h0.future.length) return;
    h0.past.push(snapshot());
    board().layers = JSON.parse(h0.future.pop());
    if (selected && !layerOf(selected)) selected = null;
    persist();
    say(words.redo);
  }
  store.subscribe((next) => {
    if (silent) return;
    state = next;
    if (selected && !layerOf(selected)) selected = null;
    render();
  });

  // ------------------------------------------------------------------------------------------------ the frame of the studio

  const composition = root.querySelector("[data-mb-composition]");
  const panel = root.querySelector("[data-mb-panel]");
  root.querySelector("[data-mb-noscript]")?.remove();
  panel.hidden = false;
  root.classList.add("mb--live");

  const status = h("p", { class: "mb-sr", role: "status", "aria-live": "polite" });
  let lastSaid = "";
  function say(message) {
    lastSaid = message === lastSaid ? `${message}\u00a0` : message;
    status.textContent = lastSaid;
  }

  const caption = h("span", { class: "mb-caption-label" });
  const undoButton = h("button", { type: "button", class: "mb-tool", "aria-label": words.undo, onclick: undo }, icon("undo"));
  const redoButton = h("button", { type: "button", class: "mb-tool", "aria-label": words.redo, onclick: redo }, icon("redo"));
  const arrangeButton = h("button", { type: "button", class: "mb-tool mb-tool--wide", "aria-label": words.arrange, onclick: arrange }, icon("grid"), h("span", { text: words.arrange, "aria-hidden": "true" }));
  const enlargeButton = h("button", { type: "button", class: "mb-tool", "aria-label": words.enlarge, "aria-haspopup": "dialog", onclick: () => enlarge() }, icon("expand"));
  const art = h("div", { class: "mb-board", role: "group", "aria-label": "", "aria-describedby": "mb-keys" });
  const emptyNote = h("p", { class: "mb-empty" });
  const help = h("p", { class: "mb-help" }, icon("move"), h("span", { text: words.help }));
  const keys = h("p", { class: "mb-sr", id: "mb-keys", text: words.keys });
  const dock = h("div", { class: "mb-dock", hidden: true });
  const stage = h("div", { class: "mb-stage" },
    h("div", { class: "mb-caption" }, caption, undoButton, redoButton, arrangeButton, enlargeButton),
    h("div", { class: "mb-art" }, art, emptyNote),
    h("div", { class: "mb-foot" }, dock, help, keys),
  );
  composition.append(stage);

  const tabs = [0, 1].map((b) => h("button", { type: "button", class: "mb-tab", "aria-pressed": "false", onclick: () => switchBoard(b) }, fmt("board", boardName(b))));
  const compareButton = h("button", { type: "button", class: "mb-link", "aria-haspopup": "dialog", onclick: compare, text: words.compare });
  const addButton = h("button", { type: "button", class: "mb-btn mb-btn--dark", "aria-haspopup": "dialog", onclick: () => openPicker(null) }, icon("plus"), words.add);
  const freshButton = h("button", { type: "button", class: "mb-link mb-link--quiet", onclick: fresh, text: words.fresh });
  const list = h("ul", { class: "mb-layers" });
  const scope = h("p", { class: "mb-scope" });
  const saveButton = h("button", { type: "button", class: "mb-btn mb-btn--dark", onclick: saveProducts }, icon("plus"), words.save);
  const quoteLink = h("a", { class: "mb-btn", href: data.contact, onclick: (event) => quote(event), text: words.quote });
  const storageNote = h("p", { class: "mb-note", hidden: true, text: words.storage });
  panel.append(
    h("div", { class: "mb-tabs" }, ...tabs, compareButton),
    h("div", { class: "mb-tools" }, addButton, freshButton),
    list,
    scope,
    h("div", { class: "mb-actions" }, saveButton, quoteLink),
    storageNote,
    status,
  );

  function switchBoard(b) {
    if (state.active === b) return;
    state.active = b;
    selected = null;
    persist();
    say(fmt("board", boardName(b)));
  }

  // ------------------------------------------------------------------------------------------------ drawing

  const layerLabel = (layer) => {
    const parts = [layer.entry.brandName, layer.entry.name, layer.choice.model, layer.choice.component, layer.choice.label].filter(Boolean);
    const unique = parts.filter((part, i) => parts.indexOf(part) === i);
    const kind = layer.retired ? words.retired : layer.choice.type === "collection-photo" ? words.photo : layer.choice.type === "illustration" ? words.illustration : isExact(layer) ? words.exact : words.reference;
    return `${unique.join(", ")} (${kind})`;
  };
  const isExact = (layer) => !layer.retired && ((layer.choice.exact && layer.choice.ref) || comboWhole(layer, board().layers));
  const statusOf = (layer) => (layer.retired ? "retired" : isExact(layer) ? "exact" : "reference");
  const aspectOf = (layer) => (layer.choice.image.width > 0 && layer.choice.image.height > 0 ? layer.choice.image.height / layer.choice.image.width : 1);

  function drawBoard(target, layers, live) {
    target.replaceChildren();
    const ordered = [...layers].sort((a, b) => a.z - b.z);
    for (const layer of ordered) {
      const attrs = {
        class: `mb-piece mb-piece--${layer.choice.type}${layer.retired ? " is-retired" : ""}${layer.pinned ? " is-pinned" : ""}${live && layer.id === selected ? " is-selected" : ""}`,
        style: `left:${layer.x}%;top:${layer.y}%;width:${layer.w}%;aspect-ratio:${(1 / aspectOf(layer)).toFixed(4)};z-index:${ordered.indexOf(layer) + 1}`,
        "data-layer": layer.id,
      };
      const img = picture(layer.choice.image, "", `${Math.round(layer.w)}vw`);
      const piece = live
        ? h("button", { ...attrs, type: "button", "aria-label": layerLabel(layer), "aria-pressed": layer.id === selected ? "true" : "false" }, img)
        : h("figure", { ...attrs, role: "img", "aria-label": layerLabel(layer) }, img);
      if (layer.choice.labelled || layer.retired) piece.append(h("span", { class: "mb-badge", "aria-hidden": "true", text: layer.retired ? words.retired : layer.choice.type === "illustration" ? words.illustration : words.photo }));
      if (live && layer.id === selected && !layer.pinned) piece.append(h("span", { class: "mb-handle", "data-handle": "", "aria-hidden": "true" }));
      target.append(piece);
    }
  }

  function render() {
    const layers = board().layers;
    tabs.forEach((tab, b) => tab.setAttribute("aria-pressed", b === state.active ? "true" : "false"));
    caption.textContent = `${fmt("board", boardName(state.active))} / ${plural(layers.length, "layers")}`;
    art.setAttribute("aria-label", caption.textContent);
    undoButton.disabled = !history[state.active].past.length;
    redoButton.disabled = !history[state.active].future.length;
    arrangeButton.disabled = layers.filter((layer) => !layer.pinned).length < 1;
    compareButton.disabled = !state.boards[0].layers.length && !state.boards[1].layers.length;
    freshButton.disabled = !layers.length;
    emptyNote.textContent = layers.length ? "" : words.empty;
    emptyNote.hidden = layers.length > 0;
    help.hidden = !layers.length;
    storageNote.hidden = store.storable();
    // Focus stays where it was: on the same layer, the same control of the dock or the same row; where that is gone (an
    // undo took the layer away, a remove), on the board's selected layer, else Undo, else Add material.
    const active = d.activeElement instanceof HTMLElement ? d.activeElement : null;
    const was = active && (art.contains(active) || dock.contains(active) || list.contains(active))
      ? { layer: active.getAttribute("data-layer"), act: active.getAttribute("data-act"), row: active.closest("[data-row]")?.getAttribute("data-row"), head: active.classList.contains("mb-layer-head") }
      : null;
    drawBoard(art, layers, true);
    drawDock();
    drawList();
    drawScope();
    if (was) {
      const target = (was.layer && art.querySelector(`[data-layer="${CSS.escape(was.layer)}"]`))
        || (was.act && dock.querySelector(`[data-act="${CSS.escape(was.act)}"]:not(:disabled)`))
        || (was.row && list.querySelector(`[data-row="${CSS.escape(was.row)}"] ${was.head ? ".mb-layer-head" : "button"}`))
        || (selected && art.querySelector(`[data-layer="${CSS.escape(selected)}"]`))
        || (!undoButton.disabled ? undoButton : addButton);
      target.focus({ preventScroll: true });
    }
  }

  function dockButton(label, name, action, disabled = false, pressed = null) {
    return h("button", { type: "button", class: "mb-tool", "data-act": name, "aria-label": label, title: label, disabled, "aria-pressed": pressed === null ? null : String(pressed), onclick: action }, icon(name));
  }
  function drawDock() {
    const layer = selected ? layerOf(selected) : null;
    dock.hidden = layer === null;
    dock.replaceChildren();
    if (layer === null) return;
    const locked = layer.pinned;
    // The arrows, a single-pointer alternative to dragging, open above the dock as the proposal's do.
    const arrows = h("div", { class: "mb-nudge", hidden: !nudging },
      dockButton(words.left, "left", () => nudge(layer.id, -2, 0), locked),
      dockButton(words.up, "up", () => nudge(layer.id, 0, -2), locked),
      dockButton(words.down, "down", () => nudge(layer.id, 0, 2), locked),
      dockButton(words.right, "right", () => nudge(layer.id, 2, 0), locked),
    );
    const move = dockButton(words.move, "move", () => {
      nudging = !nudging;
      arrows.hidden = !nudging;
      move.setAttribute("aria-expanded", String(nudging));
    }, locked);
    move.setAttribute("aria-expanded", String(nudging));
    const pinButton = dockButton(layer.pinned ? words.unpin : words.pin, "pin", () => pin(layer.id), false, layer.pinned);
    const removeButton = dockButton(words.remove, "close", () => remove(layer.id));
    pinButton.classList.add("mb-tool--wide-only");
    removeButton.classList.add("mb-tool--wide-only");
    dock.append(
      arrows,
      h("button", { type: "button", class: "mb-tool mb-tool--finish", disabled: layer.retired, onclick: () => openFinishes(layer.id), "aria-label": `${words.editFinish}: ${layer.choice.label}` }, icon("finish"), h("span", { text: layer.choice.label })),
      move,
      dockButton(words.smaller, "minus", () => resize(layer.id, -4), locked),
      dockButton(words.larger, "plus", () => resize(layer.id, 4), locked),
      dockButton(words.back, "back", () => restack(layer.id, -1)),
      dockButton(words.front, "front", () => restack(layer.id, 1)),
      dockButton(words.duplicate, "copy", () => duplicate(layer.id)),
      pinButton,
      removeButton,
    );
  }

  function drawList() {
    list.replaceChildren();
    const layers = [...board().layers].sort((a, b) => b.z - a.z);
    for (const layer of layers) {
      const open = layer.id === selected;
      const badge = h("span", { class: `mb-status mb-status--${statusOf(layer)}`, text: layer.retired ? words.retired : isExact(layer) ? (layer.combo && !layer.choice.exact ? words.part : words.exact) : layer.choice.labelled ? (layer.choice.type === "illustration" ? words.illustration : words.photo) : words.reference });
      const row = h("li", { class: `mb-layer${open ? " is-open" : ""}`, "data-row": layer.id },
        h("button", { type: "button", class: "mb-layer-head", "aria-expanded": String(open), onclick: () => select(open ? null : layer.id, true) },
          h("span", { class: "mb-thumb" }, picture(layer.choice.image, "", "62px")),
          h("span", { class: "mb-layer-text" },
            h("small", { text: layer.entry.brandName }),
            h("strong", { text: layer.entry.name }),
            h("span", { text: [layer.choice.model, layer.choice.component, layer.choice.label].filter(Boolean).filter((v, i, a) => a.indexOf(v) === i).join(" · ") }),
            badge,
          ),
          icon(open ? "up" : "down"),
        ),
      );
      if (open) {
        const actions = h("div", { class: "mb-layer-actions" },
          h("button", { type: "button", class: "mb-link", disabled: layer.retired, onclick: () => openFinishes(layer.id), text: words.editFinish }),
          h("button", { type: "button", class: "mb-link", onclick: () => duplicate(layer.id), text: words.duplicate }),
          h("button", { type: "button", class: "mb-link", "aria-haspopup": "dialog", onclick: () => openPicker(layer.id), text: words.replace }),
          h("button", { type: "button", class: "mb-link", "aria-pressed": String(layer.pinned), onclick: () => pin(layer.id), text: layer.pinned ? words.unpin : words.pin }),
          layer.entry.href ? h("a", { class: "mb-link", href: AFD.url ? AFD.url(layer.entry.href) : layer.entry.href, text: words.collection }) : null,
          h("button", { type: "button", class: "mb-link mb-link--end", onclick: () => remove(layer.id), text: words.remove }),
        );
        if (layer.retired) row.append(h("p", { class: "mb-note", text: words.retiredNote }));
        else row.append(inlineFinishes(layer));
        row.append(actions);
      }
      list.append(row);
    }
  }

  /** Whether every part placed with this layer is still on the board and in the catalogue (D-162). */
  const comboWhole = (layer, layers) => {
    if (!layer.combo) return false;
    const parts = layers.filter((other) => other.combo && other.combo.id === layer.combo.id);
    return parts.length > 0 && parts.every((part) => !part.retired) && parts.length === parts[0].combo.parts;
  };
  const exactLayers = (layers) => layers.filter((layer) => !layer.retired && ((layer.choice.exact && layer.choice.ref) || comboWhole(layer, layers)));
  function drawScope() {
    const layers = board().layers;
    const exact = exactLayers(layers).length;
    const other = layers.length - exact;
    scope.textContent = !layers.length ? "" : other === 0 ? words.scopeAll : exact === 0 ? words.scopeNone : fmt("scopeSome", exact, other);
    scope.hidden = !layers.length;
    saveButton.disabled = exact === 0;
    quoteLink.classList.toggle("is-disabled", exact === 0);
    quoteLink.setAttribute("aria-disabled", exact === 0 ? "true" : "false");
  }

  // ------------------------------------------------------------------------------------------------ editing

  function select(id, fromList = false) {
    selected = id;
    render();
    if (id && !fromList) art.querySelector(`[data-layer="${CSS.escape(id)}"]`)?.focus({ preventScroll: true });
  }
  const clampLayer = (layer) => {
    layer.w = Math.min(100, Math.max(6, layer.w));
    const height = layer.w * aspectOf(layer);
    layer.x = Math.min(100 - layer.w * 0.25, Math.max(-layer.w * 0.75, layer.x));
    layer.y = Math.min(100 - height * 0.25, Math.max(-height * 0.75, layer.y));
  };
  function nudge(id, dx, dy) {
    commit((b) => {
      const layer = b.layers.find((l) => l.id === id);
      if (!layer || layer.pinned) return;
      layer.x += dx;
      layer.y += dy;
      clampLayer(layer);
    }, (() => {
      const layer = layerOf(id);
      return layer ? fmt("moved", Math.round(layer.x + dx), Math.round(layer.y + dy)) : "";
    })());
  }
  function resize(id, step) {
    commit((b) => {
      const layer = b.layers.find((l) => l.id === id);
      if (!layer || layer.pinned) return;
      const cx = layer.x + layer.w / 2;
      const cy = layer.y + (layer.w * aspectOf(layer)) / 2;
      layer.w += step;
      clampLayer(layer);
      layer.x = cx - layer.w / 2;
      layer.y = cy - (layer.w * aspectOf(layer)) / 2;
      clampLayer(layer);
    });
    const layer = layerOf(id);
    if (layer) say(fmt("resized", Math.round(layer.w)));
  }
  function restack(id, direction) {
    commit((b) => {
      const ordered = [...b.layers].sort((a, c) => a.z - c.z);
      const at = ordered.findIndex((l) => l.id === id);
      const to = at + direction;
      if (at < 0 || to < 0 || to >= ordered.length) return;
      [ordered[at], ordered[to]] = [ordered[to], ordered[at]];
      ordered.forEach((l, i) => (l.z = i + 1));
    });
    const ordered = [...board().layers].sort((a, c) => a.z - c.z);
    say(fmt("reordered", ordered.findIndex((l) => l.id === id) + 1, ordered.length));
  }
  function duplicate(id) {
    const source = layerOf(id);
    if (!source || board().layers.length >= store.MAX_LAYERS) return;
    const copy = { ...JSON.parse(JSON.stringify(source)), id: store.uid(), pinned: false, combo: null, x: source.x + 5, y: source.y + 5, z: Math.max(...board().layers.map((l) => l.z)) + 1 };
    clampLayer(copy);
    commit((b) => b.layers.push(copy), fmt("added", boardName(state.active), copy.choice.label));
    select(copy.id);
  }
  function pin(id) {
    commit((b) => {
      const layer = b.layers.find((l) => l.id === id);
      if (layer) layer.pinned = !layer.pinned;
    }, layerOf(id)?.pinned ? words.unpin : words.pinned);
  }
  function remove(id) {
    const layer = layerOf(id);
    if (!layer) return;
    if (selected === id) selected = null;
    commit((b) => (b.layers = b.layers.filter((l) => l.id !== id)), fmt("removed", layer.choice.label || layer.entry.name));
    (art.querySelector("[data-layer]") || addButton).focus();
  }
  function fresh() {
    if (!board().layers.length) return;
    selected = null;
    commit((b) => (b.layers = []), words.freshConfirm);
  }
  function arrange() {
    commit((b) => {
      const free = b.layers.filter((l) => !l.pinned).sort((a, c) => a.z - c.z);
      const n = free.length;
      if (!n) return;
      const cols = Math.ceil(Math.sqrt(n));
      const rows = Math.ceil(n / cols);
      const cell = 100 / Math.max(cols, rows);
      free.forEach((layer, i) => {
        const col = i % cols;
        const row = Math.floor(i / cols);
        const aspect = aspectOf(layer);
        layer.w = Math.min(cell * 0.84, (cell * 0.84) / Math.max(aspect, 0.0001));
        const height = layer.w * aspect;
        layer.x = col * cell + (cell - layer.w) / 2 + (100 - cols * cell) / 2;
        layer.y = row * cell + (cell - height) / 2 + (100 - rows * cell) / 2;
      });
    }, words.arrange);
  }
  /** Places a choice: a new layer, or in place of a layer (replacement or another finish), keeping its place. */
  function place(entry, choice, replacing = null) {
    const clean = store.cleanChoice(choice);
    if (!clean) return;
    if (replacing) {
      commit((b) => {
        const layer = b.layers.find((l) => l.id === replacing);
        if (!layer) return;
        const height = layer.w * aspectOf(layer);
        layer.entry = { id: entry.id, name: entry.name, brandName: entry.brandName, href: entry.href };
        layer.choice = clean;
        layer.key = `${entry.id}|${clean.id}`;
        layer.retired = false;
        // Another finish of a part is no longer the configuration it was placed with: its parts become references.
        if (layer.combo) for (const other of b.layers) if (other.combo && other.combo.id === layer.combo.id) other.combo = null;
        layer.w = Math.min(100, Math.max(6, height / aspectOf(layer)));
        clampLayer(layer);
      }, fmt("replaced", clean.label));
      select(replacing);
      return;
    }
    if (board().layers.length >= store.MAX_LAYERS) return;
    const before = snapshot();
    const layer = store.add({ entry, choice: clean }, { board: state.active });
    if (!layer) return;
    history[state.active].past.push(before);
    history[state.active].future = [];
    state = store.read();
    selected = layer.id;
    render();
    say(fmt("added", boardName(state.active), clean.label || entry.name));
  }

  // ------------------------------------------------------------------------------------------------ pointer and keyboard

  let drag = null;
  art.addEventListener("pointerdown", (event) => {
    const piece = event.target instanceof Element ? event.target.closest("[data-layer]") : null;
    if (!piece || event.button > 0) return;
    const id = piece.getAttribute("data-layer");
    const layer = layerOf(id);
    if (!layer) return;
    const resizing = event.target instanceof Element && event.target.hasAttribute("data-handle");
    if (selected !== id) select(id);
    if (layer.pinned) return;
    event.preventDefault();
    const rect = art.getBoundingClientRect();
    drag = { id, resizing, startX: event.clientX, startY: event.clientY, x: layer.x, y: layer.y, w: layer.w, rect, before: snapshot(), moved: false, pointer: event.pointerId };
    art.setPointerCapture(event.pointerId);
    art.classList.add("is-handling");
  });
  art.addEventListener("pointermove", (event) => {
    if (!drag || event.pointerId !== drag.pointer) return;
    const layer = layerOf(drag.id);
    if (!layer) return;
    const dx = ((event.clientX - drag.startX) / drag.rect.width) * 100;
    const dy = ((event.clientY - drag.startY) / drag.rect.height) * 100;
    if (Math.abs(dx) + Math.abs(dy) > 0.3) drag.moved = true;
    if (drag.resizing) {
      // Proportional: the corner follows the larger of the two moves.
      const aspect = aspectOf(layer);
      layer.w = drag.w + Math.max(dx, dy / aspect);
      layer.x = drag.x;
      layer.y = drag.y;
    } else {
      layer.x = drag.x + dx;
      layer.y = drag.y + dy;
    }
    clampLayer(layer);
    const piece = art.querySelector(`[data-layer="${CSS.escape(drag.id)}"]`);
    if (piece) {
      piece.style.left = `${layer.x}%`;
      piece.style.top = `${layer.y}%`;
      piece.style.width = `${layer.w}%`;
    }
  });
  const endDrag = (event) => {
    if (!drag || event.pointerId !== drag.pointer) return;
    const done = drag;
    drag = null;
    art.classList.remove("is-handling");
    if (!done.moved) return;
    const h0 = history[state.active];
    h0.past.push(done.before);
    if (h0.past.length > HISTORY) h0.past.shift();
    h0.future = [];
    persist();
    const layer = layerOf(done.id);
    if (layer) say(done.resizing ? fmt("resized", Math.round(layer.w)) : fmt("moved", Math.round(layer.x), Math.round(layer.y)));
  };
  art.addEventListener("pointerup", endDrag);
  art.addEventListener("pointercancel", endDrag);

  // Space or Enter on a layer, as a click: it selects that layer. Moving focus onto a layer selects nothing, so Tab
  // passes over the other layers to the dock with the selection kept.
  art.addEventListener("click", (event) => {
    const piece = event.target instanceof Element ? event.target.closest("[data-layer]") : null;
    if (piece && event.detail === 0 && selected !== piece.getAttribute("data-layer")) select(piece.getAttribute("data-layer"));
  });
  art.addEventListener("keydown", (event) => {
    const piece = event.target instanceof Element ? event.target.closest("[data-layer]") : null;
    if (!piece) return;
    const id = piece.getAttribute("data-layer");
    const step = event.shiftKey ? 5 : 1;
    const actions = {
      ArrowLeft: () => nudge(id, -step, 0),
      ArrowRight: () => nudge(id, step, 0),
      ArrowUp: () => nudge(id, 0, -step),
      ArrowDown: () => nudge(id, 0, step),
      "+": () => resize(id, step * 2),
      "=": () => resize(id, step * 2),
      "-": () => resize(id, -step * 2),
      _: () => resize(id, -step * 2),
      "[": () => restack(id, -1),
      "]": () => restack(id, 1),
      F2: () => openFinishes(id),
      Delete: () => remove(id),
      Backspace: () => remove(id),
      Escape: () => select(null),
    };
    const action = actions[event.key];
    if (!action || event.ctrlKey || event.metaKey || event.altKey) {
      if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "z") {
        event.preventDefault();
        event.shiftKey ? redo() : undo();
      }
      return;
    }
    event.preventDefault();
    if (selected !== id) selected = id;
    action();
  });
  // ------------------------------------------------------------------------------------------------ dialogs

  function dialog(title, className) {
    const heading = h("h2", { class: "mb-dialog-title", id: `mb-d-${Math.random().toString(36).slice(2, 8)}`, text: title });
    const body = h("div", { class: "mb-dialog-body" });
    const el = h("dialog", { class: `mb-dialog ${className || ""}`, "aria-labelledby": heading.id },
      h("div", { class: "mb-dialog-head" }, heading, h("button", { type: "button", class: "mb-tool", "aria-label": words.close, onclick: () => el.close() }, icon("close"))),
      body,
    );
    const opener = d.activeElement;
    el.addEventListener("close", () => {
      el.remove();
      if (opener instanceof HTMLElement && opener.isConnected) opener.focus();
    });
    el.addEventListener("click", (event) => {
      if (event.target === el) el.close();
    });
    d.body.append(el);
    el.showModal();
    return { el, body, heading };
  }

  /** A grid of choices of a collection: a page at a time; `keep` keeps only some (another finish of one model). */
  function choiceGrid(entry, onPick, keep = () => true) {
    const grid = h("ul", { class: "mb-grid" });
    const more = h("button", { type: "button", class: "mb-btn", hidden: true, text: words.more });
    const note = h("p", { class: "mb-note", role: "status" });
    let offset = 0;
    let coverShown = false;
    const tile = (choice) => h("li", {},
      h("button", { type: "button", class: "mb-pick", "aria-label": fmt("addThis", [entry.brandName, entry.name, choice.model, choice.component, choice.label].filter(Boolean).join(", ")) + (choice.labelled ? ` (${choice.type === "illustration" ? words.illustration : words.photo})` : ""), onclick: () => onPick(choice) },
        h("span", { class: `mb-pick-picture mb-pick-picture--${choice.type}` }, picture(choice.image, "", "(max-width: 760px) 45vw, 240px"), choice.labelled ? h("span", { class: "mb-badge", text: choice.type === "illustration" ? words.illustration : words.photo }) : null),
        h("span", { class: "mb-pick-text" }, h("strong", { text: choice.label }), choice.model || choice.component ? h("span", { text: [choice.model, choice.component].filter(Boolean).join(" · ") }) : null, h("small", { text: choice.exact ? words.exact : words.reference })),
      ));
    async function next() {
      more.disabled = true;
      note.textContent = words.loading;
      try {
        let added = 0;
        // Pages are fetched until one of them has something to show, or the collection ends: bounded by its total.
        while (true) {
          const page = await entryChoices(entry.id, offset);
          if (!coverShown && page.cover) {
            coverShown = true;
            if (keep(page.cover)) {
              grid.append(tile(page.cover));
              added++;
            }
          }
          for (const choice of page.choices || []) {
            if (keep(choice)) {
              grid.append(tile(choice));
              added++;
            }
          }
          offset += (page.choices || []).length;
          const done = !page.choices?.length || offset >= (page.total || 0);
          more.hidden = done;
          if (done || added > 0) break;
        }
        note.textContent = grid.children.length ? "" : words.nothing;
      } catch {
        note.replaceChildren(words.failed, " ", h("button", { type: "button", class: "mb-link", onclick: next, text: words.retry }));
      }
      more.disabled = false;
    }
    more.addEventListener("click", next);
    next();
    return h("div", {}, grid, note, more);
  }

  /** Which choices are this layer's other finishes: the same product's, else the same model's; never another's (D-142). */
  function sameModel(layer) {
    const model = layer.choice.model;
    const product = layer.choice.ref?.product ?? null;
    return (choice) => {
      if (layer.choice.type === "collection-photo") return true;
      if (choice.type === "collection-photo") return false;
      if (product !== null && choice.ref) return choice.ref.product === product;
      return model === null ? choice.model === null : choice.model === model;
    };
  }

  /** The open layer's finishes, in its row: the first page of them, the chosen one pressed; the rest in the dialog. */
  function inlineFinishes(layer) {
    const box = h("div", { class: "mb-finishes", role: "group", "aria-label": `${words.finish}: ${layer.choice.label}` },
      h("p", { class: "mb-finishes-label" }, h("strong", { text: words.finish }), " ", h("span", { text: layer.choice.label })));
    const row = h("div", { class: "mb-swatches" });
    box.append(row);
    const keep = sameModel(layer);
    entryChoices(layer.entry.id, 0).then((page) => {
      const shown = (page.choices || []).filter(keep).slice(0, 12);
      for (const choice of shown) {
        const on = choice.id === layer.choice.id;
        row.append(h("button", { type: "button", class: `mb-swatch mb-swatch--${choice.type}`, "aria-pressed": String(on), "aria-label": [choice.label, choice.component].filter(Boolean).join(", "), title: choice.label, onclick: () => (on ? null : place(layer.entry, choice, layer.id)) }, picture(choice.image, "", "44px")));
      }
      if ((page.total || 0) > (page.choices || []).length || (page.choices || []).filter(keep).length > shown.length) {
        row.append(h("button", { type: "button", class: "mb-link", "aria-haspopup": "dialog", onclick: () => openFinishes(layer.id), text: words.allFinishes }));
      }
      if (!shown.length) box.remove();
    }).catch(() => box.remove());
    return box;
  }

  /** Another finish of the same model, in place: never another model's finish (D-142). */
  function openFinishes(id) {
    const layer = layerOf(id);
    if (!layer || layer.retired) return;
    const { el, body } = dialog(fmt("finishesOf", [layer.entry.name, layer.choice.model].filter(Boolean).join(" · ")), "mb-dialog--finishes");
    const same = sameModel(layer);
    const keep = (choice) => choice.id !== layer.choice.id && same(choice);
    body.append(choiceGrid(layer.entry, (choice) => {
      el.close();
      place(layer.entry, choice, id);
    }, keep));
  }

  /** The picker: the index's collections by search, category and maker, or the saved list's products. */
  function openPicker(replacing) {
    const { el, body } = dialog(replacing ? words.replaceTitle : words.picker, "mb-dialog--picker");
    const query = h("input", { type: "search", class: "mb-input", placeholder: d.querySelector(".mb-filters input[name=q]")?.placeholder || "", "aria-label": d.querySelector(".mb-filters .mb-sr")?.textContent || words.add, autocomplete: "off", maxlength: "100" });
    const select = (options, all, label) => h("select", { class: "mb-input", "aria-label": label }, h("option", { value: "", text: all }), ...options.map((o) => h("option", { value: o.id, text: o.label })));
    const category = select(data.facets.categories, d.querySelector(".mb-filters select[name=category] option")?.textContent || "", d.querySelector(".mb-filters select[name=category]")?.closest("label")?.querySelector(".mb-sr")?.textContent || "");
    const maker = select(data.facets.brands, d.querySelector(".mb-filters select[name=brand] option")?.textContent || "", d.querySelector(".mb-filters select[name=brand]")?.closest("label")?.querySelector(".mb-sr")?.textContent || "");
    const allButton = h("button", { type: "button", class: "mb-tab", "aria-pressed": "true", text: words.all });
    const savedButton = h("button", { type: "button", class: "mb-tab", "aria-pressed": "false", text: words.savedFilter });
    const results = h("div", { class: "mb-results" });
    const note = h("p", { class: "mb-note", role: "status" });
    const more = h("button", { type: "button", class: "mb-btn", hidden: true, text: words.more });
    body.append(h("div", { class: "mb-pick-head" }, query, h("div", { class: "mb-pick-filters" }, allButton, savedButton, category, maker)), results, note, more);
    let mode = "all";
    let offset = 0;
    let ticket = 0;
    const done = (entry, choice) => {
      el.close();
      place(entry, choice, replacing);
    };
    const entryCard = (entry) => {
      const shown = entry.match ? entry.match.image : entry.cover;
      return h("li", {},
        h("button", { type: "button", class: "mb-pick", onclick: () => (entry.match ? done(entry, entry.match) : openEntry(entry)), "aria-label": [entry.brandName, entry.name, entry.match ? entry.match.label : null].filter(Boolean).join(", ") + (entry.match ? "" : entry.photoOnly ? ` (${words.photo})` : "") },
          h("span", { class: `mb-pick-picture mb-pick-picture--${entry.match ? entry.match.type : "collection-photo"}` }, shown ? picture(shown, "", "(max-width: 760px) 45vw, 240px") : null, !entry.match && entry.cover ? h("span", { class: "mb-badge", text: words.photo }) : null),
          h("span", { class: "mb-pick-text" }, h("small", { text: entry.brandName }), h("strong", { text: entry.name }), h("span", { text: entry.match ? entry.match.label : entry.categories.map((c) => c.label).join(" · ") })),
        ),
        entry.match ? h("button", { type: "button", class: "mb-link", onclick: () => openEntry(entry), text: words.allFinishes }) : null,
      );
    };
    function openEntry(entry) {
      results.replaceChildren(
        h("button", { type: "button", class: "mb-link", onclick: () => search(), text: words.back2 }),
        h("h3", { class: "mb-h3", text: `${entry.brandName} · ${entry.name}` }),
        choiceGrid(entry, (choice) => done(entry, choice)),
      );
      more.hidden = true;
      note.textContent = "";
      results.querySelector("button")?.focus();
    }
    async function search(append = false) {
      const mine = ++ticket;
      if (!append) offset = 0;
      if (mode === "saved") {
        drawSaved();
        return;
      }
      note.textContent = words.loading;
      try {
        const page = await findEntries({ q: query.value.trim(), brand: maker.value, category: category.value, offset, limit: LIMIT });
        if (mine !== ticket) return;
        const grid = append && results.querySelector(".mb-grid") ? results.querySelector(".mb-grid") : h("ul", { class: "mb-grid" });
        if (!append) results.replaceChildren(grid);
        for (const entry of page.entries || []) grid.append(entryCard(entry));
        offset += (page.entries || []).length;
        more.hidden = offset >= (page.total || 0);
        note.textContent = page.total ? "" : words.nothing;
      } catch {
        if (mine !== ticket) return;
        note.replaceChildren(words.failed, " ", h("button", { type: "button", class: "mb-link", onclick: () => search(append), text: words.retry }));
      }
    }
    function drawSaved() {
      const items = (AFD.saved && typeof AFD.saved.items === "function" ? AFD.saved.items() : []).filter((item) => item.image);
      const grid = h("ul", { class: "mb-grid" });
      for (const item of items) {
        const src = String(item.image);
        const base = (AFD.config && AFD.config.media) || "";
        const local = base && src.startsWith(base) ? src.slice(base.length) : src;
        const href = String(item.href || "");
        const match = /^\/(?:en\/)?products\/([a-z0-9-]+)/u.exec(href);
        const choice = {
          id: `saved:${item.id}`.slice(0, 191),
          label: item.sel || item.name,
          model: item.name,
          component: null,
          image: { src: local.startsWith("/") ? local : `/${local}`, url: src.startsWith("http") ? src : AFD.media ? AFD.media(local) : local, srcset: "", width: 0, height: 0, alt: "" },
          type: "isolated-product",
          labelled: false,
          exact: true,
          ref: { product: match ? match[1] : "", finish: null, code: null, href, save: item.id, name: item.name },
        };
        const entry = { id: "saved", name: item.name, brandName: item.brand || "", href };
        grid.append(h("li", {}, h("button", { type: "button", class: "mb-pick", onclick: () => done(entry, choice), "aria-label": fmt("addThis", [item.brand, item.name, item.sel].filter(Boolean).join(", ")) },
          h("span", { class: "mb-pick-picture" }, h("img", { src: choice.image.url, alt: "", loading: "lazy" })),
          h("span", { class: "mb-pick-text" }, h("small", { text: item.brand || "" }), h("strong", { text: item.name }), item.sel ? h("span", { text: item.sel }) : null),
        )));
      }
      results.replaceChildren(grid);
      more.hidden = true;
      note.textContent = items.length ? "" : words.savedEmpty;
    }
    let timer = 0;
    query.addEventListener("input", () => {
      w.clearTimeout(timer);
      timer = w.setTimeout(() => search(), 250);
    });
    category.addEventListener("change", () => search());
    maker.addEventListener("change", () => search());
    more.addEventListener("click", () => search(true));
    const setMode = (next) => {
      mode = next;
      allButton.setAttribute("aria-pressed", String(next === "all"));
      savedButton.setAttribute("aria-pressed", String(next === "saved"));
      query.disabled = category.disabled = maker.disabled = next === "saved";
      search();
    };
    allButton.addEventListener("click", () => setMode("all"));
    savedButton.addEventListener("click", () => setMode("saved"));
    search();
    query.focus();
  }

  function compare() {
    const { body } = dialog(words.compareTitle, "mb-dialog--compare");
    const row = h("div", { class: "mb-compare" });
    for (const b of [0, 1]) {
      const target = h("div", { class: "mb-board mb-board--still" });
      drawBoard(target, state.boards[b].layers, false);
      const exact = exactLayers(state.boards[b].layers).length;
      row.append(h("section", { class: "mb-compare-board", "aria-label": fmt("board", boardName(b)) },
        h("h3", { class: "mb-h3", text: `${fmt("board", boardName(b))} / ${plural(state.boards[b].layers.length, "layers")}` }),
        h("div", { class: "mb-art mb-art--still" }, target),
        h("p", { class: "mb-note", text: `${words.exact}: ${exact}` }),
        h("button", { type: "button", class: "mb-link", onclick: () => { switchBoard(b); body.closest("dialog").close(); }, text: fmt("board", boardName(b)) }),
      ));
    }
    body.append(row);
  }

  /** The enlarged board: the same stage in a dialog, given back when it closes. */
  function enlarge() {
    const { el, body } = dialog(fmt("board", boardName(state.active)), "mb-dialog--large");
    const home = stage.parentElement;
    body.append(stage);
    enlargeButton.hidden = true;
    el.addEventListener("close", () => {
      home.append(stage);
      enlargeButton.hidden = false;
    }, { once: true });
  }

  // ------------------------------------------------------------------------------------------------ the list and a quote

  function savedItem(layer) {
    if (layer.combo && !(layer.choice.exact && layer.choice.ref)) {
      const ref = layer.combo.ref;
      return { id: ref.save, kind: "selection", name: ref.name, brand: layer.entry.brandName, href: ref.href, sel: layer.combo.sel || layer.entry.name, image: layer.choice.image.src };
    }
    const ref = layer.choice.ref;
    return {
      id: ref.save,
      kind: ref.finish || ref.code ? "selection" : "model",
      name: ref.name || layer.choice.label,
      brand: layer.entry.brandName,
      href: ref.href,
      sel: [layer.entry.name, layer.choice.component, layer.choice.label].filter(Boolean).filter((v, i, a) => a.indexOf(v) === i).join(" · "),
      image: layer.choice.image.src,
    };
  }
  /** Adds the board's exact products to the saved list; returns how many were new. */
  function addToList() {
    const listStore = AFD.saved && AFD.saved.store ? AFD.saved.store : null;
    if (!listStore) return 0;
    let added = 0;
    for (const layer of exactLayers(board().layers)) {
      const item = savedItem(layer);
      if (!listStore.has(item.id)) {
        // The parts of one product are one item: the first part adds it.
        listStore.add(item);
        added++;
      }
    }
    return added;
  }
  function saveProducts() {
    if (!exactLayers(board().layers).length) {
      say(words.savedNone);
      return;
    }
    const added = addToList();
    say(fmt("saved", added));
    if (AFD.ui && typeof AFD.ui.toast === "function") AFD.ui.toast(fmt("saved", added), saveButton);
  }
  function quote(event) {
    if (!exactLayers(board().layers).length) {
      event.preventDefault();
      say(words.scopeNone);
      return;
    }
    // Only the exact products go into the list the quote attaches (D-125); the references stay on the board.
    addToList();
  }

  // ------------------------------------------------------------------------------------------------ the catalogue's cards

  for (const card of root.querySelectorAll("[data-mb-cards] .mb-card")) {
    const id = card.getAttribute("data-id");
    const button = h("button", { type: "button", class: "mb-card-add", "aria-haspopup": "dialog", "aria-label": `${words.add}: ${card.querySelector(".mb-card-brand")?.textContent || ""} ${card.querySelector(".mb-card-name")?.textContent || ""}` }, icon("plus"));
    button.addEventListener("click", () => {
      const { el, body } = dialog(`${card.querySelector(".mb-card-brand")?.textContent || ""} · ${card.querySelector(".mb-card-name")?.textContent || ""}`, "mb-dialog--picker");
      const entry = { id, name: card.querySelector(".mb-card-name")?.textContent || "", brandName: card.querySelector(".mb-card-brand")?.textContent || "", href: new URL(card.querySelector("a").href).pathname.replace(/\/$/u, "") };
      body.append(choiceGrid(entry, (choice) => {
        el.close();
        place(entry, choice);
        art.querySelector(`[data-layer="${CSS.escape(selected || "")}"]`)?.focus();
        composition.scrollIntoView({ block: "nearest", behavior: reduce.matches ? "auto" : "smooth" });
      }));
    });
    card.append(button);
  }

  // ------------------------------------------------------------------------------------------------ the saved choices, asked again

  async function validate() {
    const keys = new Map();
    for (const b of state.boards) for (const layer of b.layers) if (layer.entry.id !== "saved") keys.set(layer.key, null);
    // One request per collection, naming only that collection's public choice ids: no layout, no layer or board, no
    // more than opening that collection in the picker would ask.
    const byCollection = new Map();
    for (const key of keys.keys()) {
      const collection = key.split("|")[0];
      byCollection.set(collection, [...(byCollection.get(collection) || []), key]);
    }
    for (const group of byCollection.values()) {
      for (let i = 0; i < group.length; i += 50) {
        const page = await lookup(group.slice(i, i + 50)).catch(() => null);
        if (!page || !page.ready) return; // The index cannot answer now: nothing is flagged.
        for (const [key, choice] of Object.entries(page.choices || {})) keys.set(key, choice);
      }
    }
    let changed = false;
    for (const b of state.boards) {
      for (const layer of b.layers) {
        if (layer.entry.id === "saved") continue;
        const now = keys.get(layer.key);
        if (now === null || now === undefined) {
          if (!layer.retired) {
            layer.retired = true;
            changed = true;
          }
          continue;
        }
        // The same choice in the page's language: its words and its picture's address, never another finish.
        const fresh = store.cleanChoice(now);
        if (fresh && fresh.id === layer.choice.id && JSON.stringify(fresh) !== JSON.stringify(layer.choice)) {
          layer.choice = fresh;
          changed = true;
        }
        if (layer.retired) {
          layer.retired = false;
          changed = true;
        }
      }
    }
    if (changed) persist();
  }

  render();
  validate();
})();
