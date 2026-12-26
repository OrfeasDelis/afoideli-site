/*
 * Afoi Deli theme: tile-picker.js, loaded on the tile collections' pages only (D-221; inc/tile-picker.php). The page is
 * whole without it: every tile, decor and special piece is a link to its own address (views/tile-picker.php).
 *
 * It reads those links once and keeps one selection. The picture, the address, the saved item, the request, the board
 * and the paperwork are written from that selection and from nothing else. A choice is always one of the page's links:
 * no article is put together here, and no picture's address is made here. Every word comes from the page.
 *
 * It uses the site's own services: AFD.saved (the list), AFD.enquiry (the request band) and «Add to board»
 * (moodboards-add.js, which reads the query this script keeps on #range). Plain script, no library.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.pk");
  const root = page && page.querySelector("#range");
  if (!root) return;

  const one = (selector, from = page) => (from ? from.querySelector(selector) : null);
  const all = (selector, from = page) => (from ? Array.from(from.querySelectorAll(selector)) : []);
  const plain = (node) => (node ? node.textContent.replace(/[^\S\u00a0]+/gu, " ").trim() : "");
  const join = (...parts) => parts.filter(Boolean).join(" · ");
  const make = (tag, className = "", text = "") => {
    const node = d.createElement(tag);
    if (className) node.className = className;
    if (text) node.textContent = text;
    return node;
  };
  const modified = (event) => event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
  const still = w.matchMedia("(prefers-reduced-motion: reduce)");
  const phone = w.matchMedia("(max-width: 760px)");
  const glide = () => (still.matches ? "instant" : "smooth");
  const site = () => w.AFD || {};
  let words = {};
  try { words = JSON.parse(one("script.pk-data").textContent); } catch { /* The page's links go on working. */ return; }
  const say = (key, value) => String(words[key] || "").replace(/%[sd]/u, value);
  const parse = (text, none) => { try { return JSON.parse(text); } catch { return none; } };

  const { name, brand, collection } = root.dataset;
  // A floor (D-227): a colour is its strip of grain or its own room; pattern and grade are chosen under it.
  const wood = root.dataset.wood !== undefined;
  // A collection chosen by model (D-228): each design is a model, each choice a finish of it with its own code and photograph.
  const models = root.dataset.models !== undefined;
  // The category the visitor came from stays in the address: the way back is to it.
  const from = new URLSearchParams(location.search).get("from");
  const kept = models && from ? "from=" + encodeURIComponent(from) : "";
  const path = root.dataset.path;
  const title = join(brand, name);
  const stage = one(".pk-stage");
  const wrap = one(".pk-enlarge");
  const caption = one(".pk-caption");
  const note = one(".pk-note");
  const said = one(".pk-said");
  const invalid = one(".pk-invalid");
  const sizes = models ? null : one("#sizes");
  const files = one("#files");
  const save = one(".pk-save");
  const request = one(".pk-request");
  const board = one(".pk-board");
  const modes = Object.fromEntries(all("[data-mode]", stage).map((button) => [button.dataset.mode, button]));

  // ---- What the page holds, read from its links.

  const pictureOf = (node) => (node.dataset.src ? { src: node.dataset.src, set: node.dataset.set || "", alt: node.dataset.alt || "" } : null);
  const colours = all(".pk-textures [data-col]").map((node) => ({
    node, id: node.dataset.col, tone: node.dataset.tone, words: node.dataset.words, about: node.dataset.about || "", texture: plain(node), off: node.hasAttribute("aria-disabled"),
    picture: pictureOf(node), own: parse(node.dataset.own || "{}", {}),
  }));
  const swatches = all(".pk-swatch");
  const surfaces = all(".pk-surfaces a");
  const tiles = all(".pk-articles a").map((node, index) => {
    const cells = all("span", node).map(plain);
    return {
      group: "tile", node, index, code: node.dataset.code, colour: colours.find((c) => c.id === node.closest("ul").dataset.col), surface: node.dataset.sur,
      finish: cells[0], thickness: cells[1], full: plain(one("b", node)), kind: plain(one("i", node)), note: plain(one("em", node)),
      key: node.dataset.key, w: Number(node.dataset.w) || 0, h: Number(node.dataset.h) || 0, shape: node.dataset.shape || "", name: node.dataset.name || "", mark: node.dataset.mark || "", own: node.getAttribute("href").slice(1),
    };
  });
  const designs = all(".pk-piece").map((node) => {
    const group = node.closest(".pk-group").dataset.kind;
    const box = one(`.pk-variants[data-of="${CSS.escape(node.dataset.design)}"]`, node.closest(".pk-group"));
    const design = { group, node, box, id: node.dataset.design, name: plain(one("span", node)), whole: !node.classList.contains("pk-piece--room"), cut: node.classList.contains("pk-piece--cut"), sample: node.hasAttribute("data-sample"), laid: parse(node.dataset.laid || "[]", []) };
    design.choices = all(".pk-chip", box).map((chip) => ({
      group, design, node: chip, code: chip.dataset.code, tone: chip.dataset.tone, finish: chip.dataset.finish, size: chip.dataset.size, surface: chip.dataset.surface,
      picture: pictureOf(chip), limited: chip.dataset.limited || "", pdf: Number(chip.dataset.pdf) || 0, other: chip.hasAttribute("data-other"), column: chip.dataset.column, own: chip.getAttribute("href").slice(1),
    }));
    return design;
  });
  const parts = designs.flatMap((design) => design.choices);
  const shots = all(".pk-shot");
  const rooms = shots.map((shot) => {
    const img = one("img", shot);
    return {
      shot, src: shot.href, set: img.getAttribute("srcset") || "", alt: img.alt, position: img.style.objectPosition, pdf: Number(shot.dataset.pdf) || 0,
      credit: shot.dataset.credit || "", place: shot.dataset.place || "", shown: all(".pk-shown > *", shot.parentElement), colour: one(".pk-shown [data-col]", shot.parentElement)?.dataset.col, codes: all("[data-code]", shot.parentElement).map((a) => a.dataset.code),
    };
  });
  const find = (code) => (code ? tiles.find((t) => t.code === code) || parts.find((p) => p.code === code) : null) || null;
  const byQuery = (query) => {
    const words_ = new URLSearchParams(query);
    const own = models && words_.get("dec") ? "dec=" + encodeURIComponent(words_.get("dec")) + "&fin=" + encodeURIComponent(words_.get("fin") || "") : query.replace(/^\?/u, "");
    return parts.find((p) => !p.code && p.own === own) || tiles.find((t) => !t.code && t.own === own) || null;
  };

  // ---- The selection: one object. `item` is a tile's article or a design's choice; `colour` stands alone only where the
  // maker prints no article for it.

  const state = { group: root.dataset.group, item: null, colour: null, mode: root.dataset.open, wish: root.dataset.open, slide: 0 };
  const last = { tile: null, mode: "room", slide: 0, group: new Map(), design: new Map() };

  /** A tile's address names its colour, surface and code (D-036); any other choice is its link's. */
  const queryOf = () => {
    const { item, colour } = state;
    if (item && item.group === "tile" && item.code) return new URLSearchParams({ col: item.colour.id, sur: item.surface, cod: item.code }).toString();
    if (item) return item.own;
    return colour ? new URLSearchParams({ col: colour.id }).toString() : "";
  };
  const sizeOf = (tile) => join(tile.full + (tile.kind ? " " + tile.kind : ""), tile.thickness);
  const lineOf = (item) => {
    if (!item) return state.colour ? state.colour.words : "";
    if (item.group === "tile") return join(item.colour.words, item.finish, (item.shape && !item.kind ? words[item.shape] + " " : "") + sizeOf(item), item.code);
    return join(item.design.name, item.tone, item.finish !== item.surface && item.finish, item.size, item.surface, item.code);
  };
  const pictureNow = () => {
    const { item, colour } = state;
    if (item && item.group !== "tile") return item.picture;
    const own = item && colour && colour.own[item.surface];
    return own || (colour && colour.picture) || null;
  };
  const laidNow = () => {
    const { item } = state;
    if (!item || !item.design) return null;
    return item.design.laid.find((one_) => one_.finish && one_.finish === item.finish) || item.design.laid.find((one_) => !one_.finish) || null;
  };
  /** The rooms a choice may stand in: all of them for a tile, for a part those that show its exact article, for a floor its colour's. */
  const roomsNow = () => {
    const { item } = state;
    const every = rooms.map((_, index) => index);
    if (models) return every;
    if (wood) return every.filter((index) => state.colour && rooms[index].colour === state.colour.id);
    return item && item.group !== "tile" ? every.filter((index) => item.code && rooms[index].codes.includes(item.code)) : every;
  };

  /** The first room that shows a model in its finish, or null. */
  const roomOf = (item) => rooms.find((room) => room.shown.some((node) => node.dataset.own === item.own)) || null;

  // ---- Groups of choices: links that answer as radio buttons, one tab stop, arrows between them.

  function group(box, choose) {
    if (!box) return () => {};
    box.setAttribute("role", "radiogroup");
    const items = () => all("a, button", box).filter((node) => !node.hidden && !node.hasAttribute("aria-disabled"));
    box.addEventListener("click", (event) => {
      const node = event.target.closest("a, button");
      if (!node || !box.contains(node) || modified(event)) return;
      event.preventDefault();
      if (!node.hasAttribute("aria-disabled")) choose(node);
    });
    box.addEventListener("keydown", (event) => {
      const list = items();
      const at = list.indexOf(event.target);
      if (at < 0 || event.altKey || event.ctrlKey || event.metaKey) return;
      let next = -1;
      if (["ArrowRight", "ArrowDown"].includes(event.key)) next = (at + 1) % list.length;
      else if (["ArrowLeft", "ArrowUp"].includes(event.key)) next = (at - 1 + list.length) % list.length;
      else if (event.key === " ") next = at;
      if (next < 0) return;
      event.preventDefault();
      event.stopPropagation();
      const place = all("a, button", box).indexOf(list[next]);
      choose(list[next]);
      // A group that is drawn again (the sizes) has a new control in the same place.
      (list[next].isConnected ? list[next] : all("a, button", box)[place])?.focus({ preventScroll: false });
    });
    return (chosen) => {
      const list = all("a, button", box);
      const stop = chosen && !chosen.hidden ? chosen : items()[0];
      for (const node of list) {
        node.setAttribute("role", "radio");
        node.setAttribute("aria-checked", String(node === chosen));
        node.removeAttribute("aria-current");
        node.tabIndex = node === stop ? 0 : -1;
      }
    };
  }

  // ---- The large picture.

  let drawing = 0;
  const look = () => {
    const { item, mode } = state;
    if (wood) return mode === "item" ? "strip" : "";
    // A material without sizes is shown whole: its picture may be the piece itself.
    if (mode === "item" && state.group === "tile" && !tiles.length && root.dataset.mixes === undefined) return "packshot";
    if (mode !== "item" || !item || item.group === "tile") return "";
    if (item.group === "piece") return "drawing";
    return item.limited ? "small" : item.design.cut ? "cutout" : item.design.whole ? "packshot" : "";
  };
  async function lay(picture, animated) {
    const turn = ++drawing;
    const old = one(".pk-img", wrap);
    const kind = look();
    const dress = () => {
      if (kind) stage.dataset.look = kind;
      else delete stage.dataset.look;
      if (kind === "strip" && picture) stage.style.setProperty("--strip", "url(" + JSON.stringify(picture.src) + ")");
      if (wrap.localName === "a" && picture) wrap.href = picture.src;
    };
    if (!picture || wrap.localName !== "a") {
      dress();
      if (wrap.localName === "a") {
        old?.remove();
        wrap.removeAttribute("href");
        wrap.classList.add("pk-pending");
        if (!plain(wrap)) wrap.append(make("span", "", words.pending));
      }
      return;
    }
    if (old && old.dataset.is === picture.src) { old.alt = picture.alt; dress(); return; }
    const image = new Image();
    image.className = "pk-img";
    image.alt = picture.alt;
    image.dataset.is = picture.src;
    image.decoding = "async";
    if (picture.position) image.style.objectPosition = picture.position;
    if (picture.set && kind !== "small") {
      image.sizes = stageSizes;
      image.srcset = picture.set;
    }
    image.src = picture.src;
    try { await image.decode(); } catch { if (!image.naturalWidth && image.srcset) { image.removeAttribute("srcset"); try { await image.decode(); } catch { /* Its words show. */ } } }
    if (turn !== drawing) return;
    const before = stage.dataset.look || "";
    wrap.classList.remove("pk-pending");
    for (const node of all("span", wrap)) node.remove();
    for (const extra of all(".pk-img", wrap).slice(0, -1)) extra.remove();
    dress();
    const under = one(".pk-img", wrap);
    wrap.append(image);
    if (!under) return;
    // One edge crosses the frame and lays the new picture (D-214); a cut-out changes at once on its ground.
    if (!animated || still.matches || kind || before) { under.remove(); return; }
    const move = image.animate([{ clipPath: "inset(0 100% 0 0)" }, { clipPath: "inset(0)" }], { duration: 420, easing: "cubic-bezier(.65,.02,.13,1)" });
    move.finished.catch(() => {}).then(() => under.remove());
  }
  const first = one(".pk-img", wrap);
  const stageSizes = (first && first.sizes) || "68vw";
  if (first) first.dataset.is = new URL(wrap.getAttribute("href"), d.baseURI).href === new URL(first.getAttribute("src"), d.baseURI).href ? wrap.getAttribute("href") : first.getAttribute("src");

  /** A page of the maker's document: a link where the site holds the file, else words. */
  function source(pdf, before = "") {
    const text = join(before, words.catalogue + " · " + say("page", pdf));
    if (!root.dataset.doc) return make("span", "", text);
    const link = make("a", "", text);
    link.href = root.dataset.doc + "#page=" + pdf;
    link.target = "_blank";
    link.rel = "noopener";
    return link;
  }
  const copyShown = (node, whole) => {
    const copy = node.cloneNode(true);
    if (!whole) copy.textContent = plain(node).split(" - ")[0];
    return copy;
  };

  function drawCaption() {
    const { item, mode, slide } = state;
    if (wood) {
      caption.replaceChildren(make("span", "", colours.indexOf(state.colour) + 1 + " / " + colours.length));
      return;
    }
    if (models) {
      // Every model a room shows is named; the choice itself stays as it was.
      caption.replaceChildren(...(mode === "room" ? rooms[slide].shown.map((node) => copyShown(node, true)) : [make("span", "", join(item.design.name, item.tone))]));
      return;
    }
    if (mode === "room") {
      const room = rooms[slide];
      const own = item && item.group !== "tile" ? room.shown.find((node) => node.dataset.code === item.code) : null;
      const line = own || room.shown[0];
      caption.replaceChildren(line ? copyShown(line, false) : make("span", "", slide + 1 + " / " + rooms.length));
      return;
    }
    if (mode === "laid") {
      const laid = laidNow();
      caption.replaceChildren(laid.pdf ? source(laid.pdf, words.example) : make("span", "", words.example));
      return;
    }
    if (item && item.group !== "tile") {
      const text = join(item.design.name, item.code, item.other && words.other);
      caption.replaceChildren(make("span", "", text));
      if (item.limited && item.pdf) caption.append(" · ", source(item.pdf));
      return;
    }
    caption.replaceChildren(make("span", "", join(state.colour ? state.colour.words : name, item && colourOwn(item) && item.finish, item && item.code)));
  }
  const colourOwn = (item) => item.group === "tile" && Boolean(state.colour && state.colour.own[item.surface]);

  /** Shows the selection: `mode` "room", "item" or "laid"; a mode the choice does not have gives way to its own picture. */
  function show(mode, slide = state.slide, animated = true) {
    const own = pictureNow();
    const spaces = roomsNow();
    const laid = laidNow();
    if (mode === "laid" && !laid) mode = "item";
    if (mode === "room" && !spaces.length) mode = "item";
    if (mode === "item" && !own && spaces.length && (models || !state.item || state.item.group === "tile")) mode = "room";
    state.mode = mode;
    if (mode === "room") state.slide = spaces.includes(slide) ? slide : spaces[0];
    const kind = state.item ? state.item.group : "tile";
    modes.item.textContent = words["mode_" + kind];
    modes.room.hidden = !spaces.length;
    modes.laid.hidden = !laid;
    modes.item.hidden = !own;
    for (const [key, button] of Object.entries(modes)) button.setAttribute("aria-pressed", String(key === mode));
    one(".pk-mode", stage).hidden = [modes.room, modes.item, modes.laid].filter((button) => !button.hidden).length < 2;
    one(".pk-turn", stage).hidden = models ? (mode === "room" ? spaces : parts).length < 2 : wood ? colours.length < 2 : mode !== "room" || spaces.length < 2;
    if (wood) for (const room of rooms) for (const node of room.shown) node.toggleAttribute("aria-current", room.colour === state.colour?.id);
    if (models) {
      // What is not photographed yet is said, never filled with another finish's picture.
      const line = one(".pk-note", state.item.design.box);
      const lacks = !own ? words.item_none : mode === "room" && !roomOf(state.item) ? words.room_none : "";
      line.textContent = lacks.replace("%s", join(designs.length > 1 && state.item.design.name, state.item.tone));
      line.hidden = !lacks;
    }
    stage.dataset.shows = mode;
    stage.toggleAttribute("data-laid", Boolean(laid));
    drawCaption();
    lay(mode === "room" ? rooms[state.slide] : mode === "laid" ? laid : own, animated);
    const small = look() === "small";
    if (wrap.localName === "a") {
      if (small) wrap.setAttribute("aria-disabled", "true");
      else wrap.removeAttribute("aria-disabled");
      wrap.tabIndex = small ? -1 : 0;
    }
  }

  // ---- The sizes: one shape for each size of the chosen colour, cut from its sample; under it the kinds of that size.

  const sizeList = make("div", "pk-sizes");
  const sizeKinds = make("div", "pk-kinds");
  const sizeCode = make("small", "pk-code");
  let checkSizes = () => {};
  let checkKinds = () => {};
  const kindOf = (tile) => join(tile.finish, tile.kind, tile.thickness);
  const mates = () => tiles.filter((t) => t.colour === state.colour);
  /** A floor's patterns and grades: every one of the collection, those the chosen colour does not come in seen and not offered. */
  function drawFloor(chosen) {
    one(".pk-value", sizes).textContent = chosen.w || chosen.full.length > 24 ? chosen.name : chosen.full;
    const own = mates();
    const line = (target, on, ...inside) => {
      const button = make("button", "pk-row");
      button.type = "button";
      button.append(...inside);
      if (target) button.pick = target;
      else button.setAttribute("aria-disabled", "true");
      return [button, on];
    };
    const fill = (box, legend, rows, check) => {
      box.replaceChildren(...rows.map(([button]) => button));
      box.setAttribute("role", "radiogroup");
      box.setAttribute("aria-label", legend);
      check((rows.find(([, on]) => on) || [])[0]);
    };
    const patterns = tiles.filter((tile, at) => tiles.findIndex((other) => other.key === tile.key) === at);
    fill(sizeList, words.size, patterns.map((tile) => {
      const lot = own.filter((t) => t.key === tile.key);
      return line(lot.length ? lot.find((t) => t.surface === chosen.surface) || lot[0] : null, tile.key === chosen.key, make("b", "", tile.name), make("small", "", tile.full + (tile.mark ? " " + tile.mark : "")));
    }), checkSizes);
    const grades = tiles.filter((tile, at) => tiles.findIndex((other) => other.surface === tile.surface) === at);
    fill(sizeKinds, words.surface, grades.map((tile) => line(own.find((t) => t.key === chosen.key && t.surface === tile.surface), tile.surface === chosen.surface, make("span", "", tile.finish))), checkKinds);
    sizeCode.textContent = chosen.code;
    sizeCode.setAttribute("aria-label", words.code + " " + chosen.code);
  }
  function drawSizes() {
    if (!sizes) return;
    const chosen = state.group === "tile" ? state.item : null;
    sizes.hidden = !chosen;
    if (!chosen) return;
    if (wood) { drawFloor(chosen); return; }
    one(".pk-value", sizes).textContent = join(chosen.full, chosen.thickness);
    const by = new Map();
    for (const tile of mates()) by.set(tile.key, [...(by.get(tile.key) || []), tile]);
    const lots = [...by.values()].sort((a, b) => b[0].w * b[0].h - a[0].w * a[0].h);
    const longest = Math.max(1, ...lots.map(([tile]) => Math.max(tile.w, tile.h)));
    sizeList.replaceChildren();
    let on = null;
    for (const lot of lots) {
      const [tile] = lot;
      const here = lot.includes(chosen);
      const target = here ? chosen : nearest(lot, chosen);
      // One size is told, not offered as a choice.
      const button = make(lots.length > 1 ? "button" : "span", "pk-size" + (lots.length > 1 ? "" : " pk-size--only"));
      if (lots.length > 1) button.type = "button";
      button.dataset.key = tile.key;
      const label = join((tile.shape && words[tile.shape] ? words[tile.shape] + " " : "") + tile.full);
      if (lots.length > 1) button.setAttribute("aria-label", label);
      if (tile.w && tile.h) {
        const long = Math.max(tile.w, tile.h);
        const length = 19 + 19 * Math.sqrt(long / longest);
        const frame = make("span", "pk-shape");
        const piece = smallOf() ? smallOf().cloneNode(false) : make("i");
        piece.style.width = Math.max(4, Math.round((length * tile.w) / long)) + "px";
        piece.style.height = Math.max(4, Math.round((length * tile.h) / long)) + "px";
        // A tile is drawn lying down, as the reference does; the printed order stays in its words.
        if (tile.h > tile.w && !tile.shape) [piece.style.width, piece.style.height] = [piece.style.height, piece.style.width];
        if (tile.shape) piece.classList.add("pk-" + tile.shape);
        frame.append(piece);
        button.append(frame);
      }
      button.append(make("span", "", tile.w ? tile.full.replace(/\u00a0?cm$/u, "").replace(/×/gu, " × ") : tile.full));
      button.pick = target;
      if (here) on = button;
      sizeList.append(button);
    }
    if (lots.length > 1) {
      sizeList.setAttribute("role", "radiogroup");
      sizeList.setAttribute("aria-label", words.size_group);
      checkSizes(on);
    } else for (const attribute of ["role", "aria-label"]) sizeList.removeAttribute(attribute);
    const kinds = by.get(chosen.key);
    const names = kinds.map(kindOf);
    const told = kinds.map((tile, at) => (names.filter((n) => n === names[at]).length > 1 && tile.note ? join(names[at], tile.note) : names[at]));
    sizeKinds.replaceChildren();
    on = null;
    kinds.forEach((tile, at) => {
      const text = told.filter((n) => n === told[at]).length > 1 ? join(told[at], tile.code) : told[at];
      if (kinds.length === 1) { sizeKinds.append(make("span", "", text)); return; }
      const button = make("button", "", text);
      button.type = "button";
      button.pick = tile;
      if (tile === chosen) on = button;
      sizeKinds.append(button);
    });
    if (kinds.length > 1) {
      sizeKinds.setAttribute("role", "radiogroup");
      sizeKinds.setAttribute("aria-label", words.size_kinds);
      checkKinds(on);
    } else for (const attribute of ["role", "aria-label"]) sizeKinds.removeAttribute(attribute);
    sizeCode.textContent = chosen.code || words.on_request;
    if (chosen.code) sizeCode.setAttribute("aria-label", words.code + " " + chosen.code);
    else sizeCode.removeAttribute("aria-label");
  }
  /** The chosen colour's own small sample, one image for each colour. */
  const samples = new Map();
  function smallOf() {
    const colour = state.colour;
    if (!colour || !colour.picture) return null;
    if (!samples.has(colour.id)) {
      const image = new Image();
      image.alt = "";
      image.src = (colour.picture.set.split(" ")[0]) || colour.picture.src;
      samples.set(colour.id, image);
    }
    return samples.get(colour.id);
  }
  /** Among articles, the one nearest another: its size, thickness and surface, then its size and surface, its size… */
  function nearest(list, to) {
    if (!to || !list.length) return list[0];
    const tests = [
      (t) => t.key === to.key && t.kind === to.kind && t.thickness === to.thickness && t.surface === to.surface,
      (t) => t.key === to.key && t.thickness === to.thickness && t.surface === to.surface,
      (t) => t.key === to.key && t.surface === to.surface,
      (t) => t.key === to.key && t.thickness === to.thickness,
      (t) => t.key === to.key,
      (t) => t.surface === to.surface && t.kind === to.kind && t.thickness === to.thickness,
      (t) => t.surface === to.surface && t.thickness === to.thickness,
      (t) => t.surface === to.surface,
    ];
    for (const test of tests) {
      const hit = list.find(test);
      if (hit) return hit;
    }
    return list[0];
  }

  // ---- Everything written from the selection.

  function drawActions() {
    const { item, group: kind } = state;
    const query = queryOf();
    const line = lineOf(item);
    const piece = kind === "piece";
    const sampled = kind === "tile" ? root.dataset.type === "samples" : !piece && item && item.design.sample;
    request.textContent = piece ? words.ask_piece : sampled ? words.sample : words.ask;
    root.dataset.query = item || state.colour ? "?" + query : "";
    // A decor whose maker prints no code is named to the boards by its record.
    if (item && item.design && !item.code) {
      const own = new URLSearchParams(item.own);
      root.dataset.product = own.get("dec");
      root.dataset.query = "?" + new URLSearchParams({ fin: own.get("fin") });
    } else delete root.dataset.product;
    if (board) board.hidden = piece || !(item || state.colour);
    let own = null;
    const picture = pictureNow();
    if (item && item.group === "tile" && item.code) own = { id: collection + "-" + item.code, kind: "selection", brand, name: name + " " + item.code, sel: line, href: path + "?" + query };
    else if (item && item.group === "decor" && item.code) own = { id: item.design.id + "-" + item.code, kind: "selection", brand, name: item.design.name + " " + item.code, sel: join(name, line), href: path + "?" + query };
    else if (models && item && item.design.node.dataset.page) {
      // No printed code: the product's own page in this finish names it, and each finish is an entry of its own (D-228).
      const fin = new URLSearchParams(item.own).get("fin");
      own = { id: item.design.id + "-" + fin, kind: "selection", brand, name: item.design.name + " " + item.tone, sel: join(name, line), href: new URL(item.design.node.dataset.page).pathname.replace(/\/$/u, "") + "?" + new URLSearchParams({ fin }) };
    } else if (item && item.group === "decor") own = { id: item.design.id, kind: "model", brand, name: item.design.name, href: path.replace(/\/collections\/.*$/u, "/products/") + item.design.node.dataset.slug };
    save.hidden = !own || !site().saved;
    if (own && site().saved) {
      if (picture) own.image = picture.src;
      const chips = item.group === "tile" ? [smallOf()].filter(Boolean) : all("img", item.node);
      site().saved.toggle(save, { item: own, swatches: chips.slice(0, 3).map((chip) => ({ src: chip.src.replace(/\.w\d+(?=\.\w+$)/u, "") })) });
    }
  }
  function drawAddress() {
    const query = [kept, queryOf(), (wood || models) && state.mode === "room" ? "mode=settings" : ""].filter(Boolean).join("&");
    history.replaceState(history.state, "", location.pathname + (query ? "?" + query : "") + location.hash);
    current = location.search;
  }
  function drawLanguages(write) {
    const query = write || location.search ? [kept, queryOf(), models && state.mode === "room" ? "mode=settings" : ""].filter(Boolean).join("&") : "";
    for (const link of d.querySelectorAll(".fh-lang, .fb-footer-lang a[lang]")) {
      const url = new URL(link.href);
      url.search = query ? "?" + query : "";
      url.hash = query ? "range" : "";
      link.href = url.href;
    }
  }
  function drawGroups() {
    checkTabs(tabs.find((tab) => tab.dataset.to === state.group));
    for (const box of all(".pk-group")) box.hidden = box.dataset.kind !== state.group;
    root.dataset.group = state.group;
  }

  /** Writes the selection everywhere. `write` false: the page as it opened, its address left as it came. */
  function settle({ mode = state.mode, slide = state.slide, write = true, animated = true } = {}) {
    drawGroups();
    drawSizes();
    // A size or a kind changes no picture (D-211): it stays in the mode it was asked in.
    show(mode === "keep" ? state.mode : mode, mode === "keep" ? state.slide : slide, animated);
    drawActions();
    if (write) {
      drawAddress();
      if (invalid) invalid.hidden = true;
      said.textContent = say("changed", lineOf(state.item));
    }
    drawLanguages(write);
  }

  // ---- Choosing.

  function drawTile() {
    const { colour, item } = state;
    if (!colour) return;
    const chosen = swatches.find((node) => node.dataset.tone === colour.tone);
    checkSwatches(chosen);
    one(".pk-group[data-kind=tile] .pk-tone").textContent = chosen ? chosen.dataset.label : colour.words;
    for (const c of colours) c.node.hidden = c.tone !== colour.tone;
    // A natural material: the colour's code and words, and its comparison with another (D-226).
    if (one(".pk-mix")) one(".pk-mix").textContent = colour.about;
    const compare = one(".pk-compare");
    if (compare) { const url = new URL(compare.href); url.searchParams.set("a", colour.id); compare.href = url.href; }
    checkTextures(colour.node);
    const held = new Set(mates().map((t) => t.surface));
    for (const link of surfaces) link.hidden = !held.has(link.dataset.sur);
    const box = one(".pk-surfaces");
    if (box) box.hidden = held.size < 2;
    checkSurfaces(surfaces.find((link) => item && link.dataset.sur === item.surface));
  }
  /** A tile's article; `from` the one before it, when the page and not the visitor changed its size. */
  function pickTile(tile, options = {}) {
    const before = state.group === "tile" ? state.item : last.tile;
    state.group = "tile";
    state.item = tile;
    state.colour = tile ? tile.colour : state.colour;
    last.tile = tile;
    drawTile();
    if (note) {
      const moved = options.automatic && before && tile && (before.key !== tile.key || before.thickness !== tile.thickness || (before.surface !== tile.surface && !options.surface));
      const other = wood && options.automatic && before && tile && ((before.key !== tile.key && !options.pattern) || before.surface !== tile.surface);
      note.hidden = wood ? !other : !moved;
      note.textContent = wood ? (other ? words.adjusted : "") : moved ? say("changed", join(sizeOf(tile), tile.finish)) : "";
    }
    const room = tile && tile.code ? rooms.findIndex((r) => r.codes.includes(tile.code)) : -1;
    settle({ mode: wood ? state.wish : "item", slide: room < 0 ? state.slide : room, ...options });
  }
  function pickColour(colour) {
    if (!colour || colour.off) return;
    state.colour = colour;
    const list = tiles.filter((t) => t.colour === colour);
    pickTile(nearest(list, state.item || last.tile) || null, { automatic: true });
  }

  const toneKey = (choice) => choice.tone;
  function drawDesign(item) {
    const { design } = item;
    const box = design.node.closest(".pk-group");
    checkPieces.get(design.group)(design.node);
    for (const other of designs) if (other.group === design.group) other.box.hidden = other !== design;
    const image = one("img", design.node);
    const chip = item.picture;
    // The miniature follows the choice: the choice's own small picture.
    if (models) {
      // Every model is seen in the finish chosen now, where it comes in it.
      for (const other of designs) {
        const same = other === design ? item : other.choices.find((choice) => choice.tone === item.tone);
        const small = one("img", other.node);
        if (small && same && same.picture) small.src = (same.picture.set.split(" ")[0]) || same.picture.src;
        if (same) other.node.href = "?" + same.own;
      }
      one(".pk-article", design.box).textContent = item.code ? words.code_short + " " + item.code : "";
      one("#sizes .pk-value").textContent = item.size;
      for (const table of all(".pk-tests")) table.hidden = table.dataset.column !== item.column;
      const product = one(".pk-product");
      product.hidden = !design.node.dataset.page;
      if (design.node.dataset.page) product.href = design.node.dataset.page + "?" + new URLSearchParams({ fin: new URLSearchParams(item.own).get("fin") || "" });
    } else if (image && chip && design.group === "decor") image.src = (chip.set.split(" ")[0]) || chip.src;
    one(".pk-heading b", design.box).textContent = item.tone.includes(" / ") ? words.pairing : words.colour;
    one(".pk-tone", design.box).textContent = item.tone;
    // One sample for each set of colours; a second finish of the same colours is a word beside it.
    const seen = new Map();
    for (const choice of design.choices) seen.set(toneKey(choice), [...(seen.get(toneKey(choice)) || []), choice]);
    let on = null;
    for (const lot of seen.values()) {
      const shown = lot.includes(item) ? item : lot.find((choice) => choice.finish === item.finish) || lot[0];
      for (const choice of lot) choice.node.hidden = choice !== shown;
      shown.node.setAttribute("aria-label", shown.tone);
      shown.node.title = shown.tone;
      if (shown === item) on = item.node;
    }
    design.check(on);
    const finishes = one(".pk-finishes", design.box);
    const lot = seen.get(toneKey(item));
    finishes.hidden = lot.length < 2;
    finishes.replaceChildren();
    let chosen = null;
    for (const choice of lot.length > 1 ? lot : []) {
      const same = lot.filter((other) => other.finish === choice.finish).length > 1;
      const link = make("a", "", join(choice.finish, (same || !choice.finish) && choice.code) || choice.tone);
      link.href = "?" + choice.own;
      link.pick = choice;
      if (choice === item) chosen = link;
      finishes.append(link);
    }
    if (chosen) design.finish(chosen);
    const detail = one(".pk-detail", design.box);
    one("b", detail).textContent = item.size;
    one("span", detail).textContent = join(item.surface, item.code);
    const limit = one(".pk-note", design.box);
    limit.textContent = item.other ? words.other : item.limited;
    limit.hidden = !limit.textContent;
    return box;
  }
  /** A decor's or a piece's article. */
  function pickPart(item, options = {}) {
    if (state.group === "tile") Object.assign(last, { mode: state.mode, slide: state.slide });
    const entered = state.group !== item.group;
    state.group = item.group;
    state.item = item;
    last.group.set(item.group, item);
    last.design.set(item.design, item);
    drawDesign(item);
    if (entered) for (const fold of [sizes, files]) if (fold) fold.open = false;
    settle({ mode: "item", slide: roomsNow()[0] ?? state.slide, ...options });
    if (options.frame) requestAnimationFrame(framePicker);
  }
  /** The choice a design opens on: its last one, else the one in the colours chosen now, else its first. */
  function openingOf(design) {
    if (!models && last.design.has(design)) return last.design.get(design);
    const now = state.item && state.item.design ? state.item : null;
    const tile = state.colour ? swatches.find((node) => node.dataset.tone === state.colour.tone) : null;
    const wanted = [now && now.tone, tile && tile.dataset.label].filter(Boolean);
    const finish = now ? now.finish : state.colour && state.colour.texture;
    for (const tone of wanted) {
      const same = design.choices.filter((choice) => choice.tone === tone);
      if (same.length) return same.find((choice) => choice.finish === finish) || same[0];
    }
    return design.choices.find((choice) => wanted.some((tone) => choice.tone.split(" / ").includes(tone))) || design.choices[0];
  }
  function pickGroup(to) {
    if (to === state.group) return;
    if (to === "tile") {
      state.group = "tile";
      state.item = last.tile;
      drawTile();
      settle({ mode: last.mode, slide: last.slide });
      return;
    }
    pickPart(last.group.get(to) || openingOf(designs.find((design) => design.group === to)), { frame: true });
  }
  function pick(item, options) {
    if (item.group === "tile") pickTile(item, options);
    else pickPart(item, options);
  }
  /** On a phone the picture and the colours are seen together after a change of design. */
  function framePicker() {
    if (!phone.matches || !state.item || !state.item.design) return;
    const bar = d.querySelector(".header");
    const top = stage.getBoundingClientRect().top - (bar ? bar.getBoundingClientRect().height : 0);
    const low = one(".pk-chips", state.item.design.box).getBoundingClientRect().bottom + 12 - innerHeight;
    const by = top < 0 ? Math.max(top, low) : Math.max(0, Math.min(top, low));
    if (Math.abs(by) > 18) w.scrollBy({ top: by, behavior: glide() });
  }

  const tabs = all(".pk-tabs a");
  const checkTabs = group(one(".pk-tabs"), (node) => pickGroup(node.dataset.to));
  const checkSwatches = group(one(".pk-swatches"), (node) => {
    const list = colours.filter((c) => c.tone === node.dataset.tone && !c.off);
    pickColour(list.find((c) => state.colour && c.texture === state.colour.texture) || list[0]);
  });
  const checkTextures = group(one(".pk-textures"), (node) => pickColour(colours.find((c) => c.node === node)));
  const checkSurfaces = group(one(".pk-surfaces"), (node) => {
    const list = mates().filter((t) => t.surface === node.dataset.sur);
    if (list.length) pickTile(nearest(list, state.item), { automatic: true, surface: true });
  });
  const checkPieces = new Map(all(".pk-pieces").map((box) => [box.dataset.kind, group(box, (node) => pickPart(openingOf(designs.find((design) => design.node === node)), { frame: true }))]));
  for (const design of designs) {
    design.check = group(one(".pk-chips", design.box), (node) => pickPart(design.choices.find((choice) => choice.node === node), { frame: true }));
    design.finish = group(one(".pk-finishes", design.box), (node) => {
      pickPart(node.pick);
      one('.pk-finishes [aria-checked="true"]', design.box)?.focus({ preventScroll: true });
    });
  }
  if (sizes) {
    checkSizes = group(sizeList, (node) => {
      const { key } = node.dataset;
      pickTile(node.pick, { mode: "keep", ...(wood ? { automatic: true, pattern: true } : {}) });
      one(wood ? '[aria-checked="true"]' : `[data-key="${CSS.escape(key)}"]`, sizeList)?.focus({ preventScroll: true });
    });
    checkKinds = group(sizeKinds, (node) => {
      pickTile(node.pick, { mode: "keep" });
      one('[aria-checked="true"]', sizeKinds)?.focus({ preventScroll: true });
    });
    const foot = make("div", "pk-sizefoot");
    if (wood) {
      const legend = one(".pk-legend", sizes);
      sizeList.className = "pk-rows";
      sizeKinds.className = "pk-rows pk-rows--grades";
      foot.append(make("span", "", words.code), sizeCode);
      one(".pk-articles", sizes).before(make("p", "pk-label", words.size), sizeList, ...(legend ? [legend] : []), make("p", "pk-label", words.surface), sizeKinds, foot);
    } else {
      foot.append(sizeKinds, sizeCode);
      one(".pk-articles", sizes).before(sizeList, foot);
    }
  }

  // A long palette: a name to look for.
  const field = one(".pk-find input");
  if (field) {
    field.parentElement.hidden = false;
    const fold = (text) => text.toLocaleLowerCase().normalize("NFD").replace(/\p{M}/gu, "").trim();
    field.addEventListener("input", () => {
      const term = fold(field.value);
      for (const node of swatches) node.hidden = !fold(node.dataset.label + " " + (node.dataset.note || "")).includes(term);
      one(".pk-nomatch").hidden = swatches.some((node) => !node.hidden);
      checkSwatches(swatches.find((node) => state.colour && node.dataset.tone === state.colour.tone));
    });
    field.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && field.value) { event.preventDefault(); field.value = ""; field.dispatchEvent(new Event("input")); }
      const next = swatches.find((node) => !node.hidden && !node.hasAttribute("aria-disabled"));
      if (next && ["Enter", "ArrowDown"].includes(event.key)) {
        event.preventDefault();
        if (event.key === "Enter") next.click();
        next.focus();
      }
    });
  }

  // ---- The photograph's controls.

  function step(by) {
    // A floor's arrows change the colour, in its grain or in its room.
    if (wood) {
      const open = colours.filter((c) => !c.off);
      return pickColour(open[(open.indexOf(state.colour) + by + open.length) % open.length]);
    }
    // The models one after another, each in its finishes; the rooms by themselves, the choice kept.
    if (models && state.mode === "item") return pickPart(parts[(parts.indexOf(state.item) + by + parts.length) % parts.length]);
    const spaces = roomsNow();
    const { item, mode, slide } = state;
    if (item && item.group !== "tile" && !spaces.length) return laidNow() ? show(mode === "laid" ? "item" : "laid") : undefined;
    if (!spaces.length) return undefined;
    const at = spaces.indexOf(slide);
    return show("room", mode === "room" ? spaces[(at + by + spaces.length) % spaces.length] : spaces[Math.max(0, at)]);
  }
  function swipe(box, move) {
    let from = null;
    box.addEventListener("touchstart", (event) => { from = event.touches.length === 1 ? { x: event.touches[0].clientX, y: event.touches[0].clientY } : null; }, { passive: true });
    box.addEventListener("touchend", (event) => {
      if (!from) return;
      const x = event.changedTouches[0].clientX - from.x;
      const y = event.changedTouches[0].clientY - from.y;
      from = null;
      if (Math.abs(x) > 50 && Math.abs(x) > Math.abs(y) * 1.45) move(x < 0 ? 1 : -1);
    }, { passive: true });
    box.addEventListener("keydown", (event) => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key) || event.altKey || event.ctrlKey || event.metaKey) return;
      event.preventDefault();
      move(event.key === "ArrowLeft" ? -1 : 1);
    });
  }
  for (const [mode, button] of Object.entries(modes)) button.addEventListener("click", () => {
    state.wish = mode;
    const room = models && mode === "room" && state.mode !== "room" ? roomOf(state.item) : null;
    show(mode, room ? rooms.indexOf(room) : state.slide);
    if (wood || models) { drawAddress(); drawLanguages(true); }
  });
  for (const button of all("[data-step]", stage)) button.addEventListener("click", () => step(Number(button.dataset.step)));
  swipe(stage, step);
  one(".pk-ui", stage).hidden = false;

  const rail = one(".pk-rail");
  const slider = one(".pk-slide");
  if (rail && slider) {
    const fits = () => { slider.hidden = rail.scrollWidth <= rail.clientWidth + 4; };
    fits();
    if (typeof w.ResizeObserver === "function") new w.ResizeObserver(fits).observe(rail);
    for (const button of all("[data-step]", slider)) button.addEventListener("click", () => {
      const by = Number(button.dataset.step);
      const cards = all("figure", rail);
      const width = cards.length > 1 ? cards[1].offsetLeft - cards[0].offsetLeft : rail.clientWidth;
      const end = rail.scrollWidth - rail.clientWidth;
      const left = by > 0 && rail.scrollLeft >= end - 2 ? 0 : by < 0 && rail.scrollLeft <= 2 ? end : rail.scrollLeft + by * width;
      rail.scrollTo({ left, behavior: glide() });
    });
  }
  one(".pk-all")?.addEventListener("click", (event) => {
    if (modified(event)) return;
    event.preventDefault();
    one("#gallery").scrollIntoView({ block: "start", behavior: glide() });
    shots[0].focus({ preventScroll: true });
  });

  // ---- The whole-screen view.

  const viewer = one(".pk-viewer");
  let seen = { mode: "room", at: 0, back: null };
  function view(mode, at = 0) {
    const room = mode === "room" ? rooms[(at + rooms.length) % rooms.length] : null;
    const picture = room || (mode === "laid" ? laidNow() : pictureNow());
    if (!picture) return;
    seen = { ...seen, mode, at: room ? rooms.indexOf(room) : at };
    const image = new Image();
    image.className = "pk-whole";
    image.alt = picture.alt;
    if (picture.set) { image.sizes = "100vw"; image.srcset = picture.set; }
    image.src = picture.src;
    const light = one(".pk-light", viewer);
    all(".pk-whole", light).forEach((node) => node.remove());
    light.prepend(image);
    viewer.toggleAttribute("data-cutout", mode === "item" && Boolean(state.item && state.item.design));
    one(".pk-viewtop span", viewer).textContent = room ? join(room.place || name, seen.at + 1 + " / " + rooms.length) : mode === "laid" ? state.item.design.name : name;
    one(".pk-page", viewer).hidden = !room || rooms.length < 2;
    const shown = one(".pk-viewshown", viewer);
    if (room) shown.replaceChildren(...(room.shown.length ? room.shown.map((node) => copyShown(node, true)) : [make("span", "", room.alt)]));
    else shown.replaceChildren(make("span", "", mode === "laid" ? join(words.example, picture.alt) : lineOf(state.item) || (state.colour ? state.colour.words : name)));
    const foot = one(".pk-source", viewer);
    const pdf = picture.pdf;
    foot.replaceChildren(...[pdf ? source(pdf) : null, picture.credit ? make("span", "", words.photo + ": " + picture.credit) : null].filter(Boolean));
  }
  function openViewer(mode, at, back) {
    if (!viewer || typeof viewer.showModal !== "function") return false;
    seen.back = back;
    view(mode, at);
    viewer.showModal();
    return true;
  }
  if (viewer) {
    wrap.addEventListener("click", (event) => {
      if (modified(event)) return;
      event.preventDefault();
      if (!wrap.hasAttribute("aria-disabled") && wrap.hasAttribute("href")) openViewer(state.mode, state.slide, wrap);
    });
    shots.forEach((shot, at) => shot.addEventListener("click", (event) => {
      if (!modified(event) && openViewer("room", at, shot)) event.preventDefault();
    }));
    const turn = (by) => { if (seen.mode === "room" && rooms.length > 1) view("room", seen.at + by); };
    for (const button of all("[data-step]", viewer)) button.addEventListener("click", () => turn(Number(button.dataset.step)));
    swipe(viewer, turn);
    one(".pk-close", viewer).addEventListener("click", () => viewer.close());
    viewer.addEventListener("click", (event) => { if (event.target === viewer || event.target.classList.contains("pk-light")) viewer.close(); });
    viewer.addEventListener("close", () => {
      all(".pk-whole", viewer).forEach((node) => node.remove());
      seen.back?.focus({ preventScroll: true });
      seen.back = null;
    });
  }
  // A photograph's article is chosen in place, wherever its words stand: under the picture, in the gallery, in the view.
  page.addEventListener("click", (event) => {
    const link = event.target instanceof Element ? event.target.closest(".pk a[data-own], .pk-shown a[data-code], .pk-shown a[data-col], .pk-viewshown a[data-col], .pk-caption a[data-code], .pk-viewshown a[data-code]") : null;
    if (!link || modified(event)) return;
    if (link.dataset.col) {
      event.preventDefault();
      if (viewer && viewer.open) { seen.back = null; viewer.close(); }
      state.wish = "room";
      pickColour(colours.find((c) => c.id === link.dataset.col));
      root.scrollIntoView({ block: "start", behavior: glide() });
      one('.pk-swatches [aria-checked="true"]')?.focus({ preventScroll: true });
      return;
    }
    const item = link.dataset.own ? parts.find((part) => part.own === link.dataset.own) : find(link.dataset.code);
    if (!item) return;
    event.preventDefault();
    const under = caption.contains(link);
    if (viewer && viewer.open) { seen.back = null; viewer.close(); }
    pick(item);
    if (!under) root.scrollIntoView({ block: "start", behavior: glide() });
    const chosen = item.group === "tile" ? one('.pk-swatches [aria-checked="true"]') : item.node;
    chosen?.focus({ preventScroll: true });
  });

  // ---- The request: a sample, a piece, the paperwork. All go into the page's own form.

  function toForm(ask) {
    const band = one("#enquiry");
    if (!band || !site().enquiry) return false;
    site().enquiry.prefill({ ...ask, focus: true });
    if (location.hash !== "#enquiry") history.pushState(null, "", "#enquiry");
    band.scrollIntoView();
    return true;
  }
  /** The chosen article as the form carries it: its address, which the server reads and names by its record. */
  const subject = () => (state.item || state.colour ? { id: "choice:" + collection + "?" + queryOf(), label: join(title, lineOf(state.item)), href: path + "?" + queryOf() } : null);
  request.addEventListener("click", (event) => {
    if (modified(event)) return;
    const own = subject();
    const sampled = request.textContent === words.sample;
    if (toForm({ type: sampled ? "samples" : "info", ...(own ? { context: [own] } : { notes: [title] }) })) event.preventDefault();
  });
  // A floor's paper, asked for by its own line.
  for (const link of all(".pk-askone")) link.addEventListener("click", (event) => {
    if (modified(event)) return;
    const own = subject();
    const paper = { id: "choice:" + collection + "?doc=" + link.dataset.doc, label: join(title, plain(one("span", link))), href: path + "?doc=" + link.dataset.doc };
    if (toForm({ type: "info", context: own ? [own, paper] : [paper] })) event.preventDefault();
  });
  const papers = one(".pk-papers");
  const askFiles = one(".pk-askfiles");
  if (papers && askFiles && typeof papers.showModal === "function") {
    const message = one("textarea", papers);
    const none = one(".pk-papersnote", papers);
    let sent = false;
    askFiles.addEventListener("click", (event) => {
      if (modified(event) || !site().enquiry) return;
      event.preventDefault();
      sent = false;
      none.hidden = true;
      one(".pk-subject", papers).textContent = join(title, lineOf(state.item));
      papers.showModal();
    });
    one(".pk-close", papers).addEventListener("click", () => papers.close());
    papers.addEventListener("click", (event) => { if (event.target === papers) papers.close(); });
    papers.addEventListener("close", () => { if (!sent) askFiles.focus({ preventScroll: true }); });
    one("form", papers).addEventListener("submit", (event) => {
      event.preventDefault();
      const docs = all("input:checked", papers);
      const text = message.value.trim();
      none.hidden = docs.length > 0 || text !== "";
      if (!none.hidden) return;
      const own = subject();
      const context = docs.map((input) => ({ id: "choice:" + collection + "?doc=" + input.value, label: join(title, plain(input.parentElement)), href: path + "?doc=" + input.value }));
      sent = true;
      papers.close();
      toForm({ type: "info", context: own ? [own, ...context] : context, ...(own || context.length ? {} : { notes: [title] }) });
      const box = one("#enquiry textarea[name=message]");
      if (box && text && !box.value.includes(text)) box.value = [box.value.trim(), text].filter(Boolean).join("\n\n");
      for (const input of docs) input.checked = false;
      message.value = "";
    });
  }

  // ---- Folds: one open at a time, brought into view when it opens below the screen.

  const folds = all(".pk-fold");
  for (const fold of folds) fold.addEventListener("toggle", () => {
    if (!fold.open) return;
    for (const other of folds) if (other !== fold) other.open = false;
    requestAnimationFrame(() => {
      const box = fold.getBoundingClientRect();
      if (box.bottom > innerHeight - 16 && box.top > innerHeight * 0.45) fold.scrollIntoView({ block: "nearest", behavior: glide() });
    });
  });

  // A picture whose small copy is missing shows the picture itself.
  page.addEventListener("error", (event) => {
    const image = event.target;
    if (!(image instanceof HTMLImageElement) || image.dataset.retried || !/\.w\d+\.\w+$/u.test(image.src)) return;
    image.dataset.retried = "";
    image.src = image.src.replace(/\.w\d+(?=\.\w+$)/u, "");
  }, true);

  // ---- The page as it opens, and as Back brings it.

  let current = location.search;
  /** What the address names; `null` for the page's own opening choice, `false` for words the record does not hold. */
  function asked() {
    const query = new URLSearchParams(location.search);
    if (query.get("cod")) return find(query.get("cod")) || false;
    if (query.get("dec")) return byQuery(location.search) || (designs.find((design) => design.id === query.get("dec")) || { choices: [false] }).choices[0];
    return null;
  }
  const served = tiles.find((t) => t.node.hasAttribute("aria-current")) || null;
  const opening = { group: state.group, tile: served, colour: colours.find((c) => c.node.hasAttribute("aria-current")) || (served && served.colour) || colours[0] || null, chip: one(".pk-group:not([hidden]) .pk-variants:not([hidden]) .pk-chip[aria-current]") };
  function start() {
    const part = state.group !== "tile" && parts.find((p) => p.node === opening.chip);
    state.colour = opening.colour;
    state.item = opening.tile;
    last.tile = opening.tile;
    drawTile();
    if (part) {
      last.mode = rooms.length ? "room" : "item";
      const own = models ? roomOf(part) : null;
      pickPart(part, { write: false, animated: false, ...(models ? { mode: root.dataset.open, slide: own ? rooms.indexOf(own) : 0 } : {}) });
    } else {
      const room = wood ? rooms.findIndex((r) => r.colour === state.colour?.id) : opening.tile ? rooms.findIndex((r) => r.codes.includes(opening.tile.code)) : 0;
      settle({ mode: root.dataset.open, slide: Math.max(0, wood || root.dataset.open === "item" ? room : 0), write: false, animated: false });
    }
  }
  const panel = new URLSearchParams(location.search).get("panel");
  function land() {
    const to = location.hash.slice(1);
    if (to === "sizes" && sizes && !sizes.hidden) sizes.open = true;
    if (to === "sizes" && models) one("#sizes").open = true;
    if (files && (to === "files" || to === "documents")) files.open = true;
    if (to === "products" && state.group === "tile" && designs.length) pickGroup(designs[0].group);
  }
  page.classList.add("is-ready");
  if (board) board.classList.add("pk-tools");
  start();
  land();
  if (panel === "sizes" && sizes && !sizes.hidden) sizes.open = true;
  if (panel === "sizes" && models) one("#sizes").open = true;
  if (panel === "files" && files) files.open = true;
  w.addEventListener("hashchange", land);
  w.addEventListener("popstate", () => {
    if (location.search === current) return;
    current = location.search;
    const item = asked();
    if (models) {
      const room = new URLSearchParams(location.search).get("mode") === "settings";
      pickPart(item || parts.find((part) => part.node === opening.chip), { write: false, mode: room ? "room" : "item" });
      return;
    }
    if (wood) state.wish = !item || new URLSearchParams(location.search).get("mode") === "settings" ? "room" : "item";
    if (item) pick(item, { write: false });
    else {
      const colour = colours.find((c) => c.id === new URLSearchParams(location.search).get("col"));
      if (colour) { state.colour = colour; pickTile(tiles.find((t) => t.colour === colour) || null, { write: false }); }
      else pickTile(served, { write: false, mode: rooms.length ? "room" : "item" });
    }
  });
})();
