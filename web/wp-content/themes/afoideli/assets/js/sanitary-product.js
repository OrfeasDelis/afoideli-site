/*
 * Afoi Deli theme: sanitary-product.js, loaded on the sanitary product family's pages only, after sanitary.js
 * (inc/sanitary-product.php, D-222). The server sends the page open on the address's choice (`?fin=`, or `?bas=`,
 * `?cab=`, `?tow=` with `&sel=part` while a part is undecided; `&opt=`, `&opf=` for an optional piece); this makes a
 * new choice in place:
 *   - the stage shows the photograph that proves the whole choice; else the illustration over the front view, where the
 *     page holds one and every part is chosen; else the original photograph, said to be a reference, with the samples.
 *     Its arrows, thumbnails, swipe and modes; the enlarged view (AFD.sanware.view);
 *   - the address, the other language's link and the links of the pieces that document the same finishes follow;
 *   - the saved item is the piece in its choice, with a photograph and its samples, never the illustration; an optional
 *     piece is saved and asked for on a line of its own;
 *   - a request names the piece, the optional piece and the files asked for by their addresses, which the server reads.
 * It names no record and holds no word of its own: every one is read from the page. Nothing throws when a part of the
 * page is missing.
 */
(() => {
  "use strict";
  const w = window;
  const d = document;
  const page = d.querySelector(".sw-product");
  const ware = w.AFD && w.AFD.sanware;
  if (page === null || !ware) return;
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => [...root.querySelectorAll(selector)];
  const read = (text, fallback) => { try { return JSON.parse(text); } catch { return fallback; } };
  const plain = event => !event.button && !event.altKey && !event.ctrlKey && !event.metaKey && !event.shiftKey;
  const product = read(page.dataset.product, {});
  const words = read(page.dataset.words, {});
  const phone = w.matchMedia("(max-width: 760px)");

  // ---- the choice
  // Each palette: its key in the address, the part it is of ("" for a piece of one part), its radios.
  const palettes = all("[data-key][data-for]").map(box => ({
    key: box.dataset.key,
    part: box.dataset.for,
    title: box.dataset.title,
    box,
    radios: all("input[type=radio]", box),
    label: all(`[data-part="${box.dataset.key}"]`),
  }));
  const tabs = all(".part[aria-controls]");
  const pieces = all("input[name=opt]");
  const warning = one("#badlink");
  const chosen = palette => palette.radios.find(radio => radio.checked) || null;
  const picks = () => palettes.map(chosen).filter(Boolean);
  const whole = () => palettes.length > 0 && palettes.every(chosen);
  const piece = () => pieces.find(radio => radio.checked) || null;
  const finishesOf = radio => all(`.piece-finish[data-piece="${radio.value}"] input`);
  const finishOf = radio => finishesOf(radio).find(input => input.checked) || null;

  /** The choice as the address and an item write it. */
  function params() {
    const query = new URLSearchParams();
    for (const palette of palettes) if (chosen(palette)) query.set(palette.key, chosen(palette).value);
    if (query.size && query.size < palettes.length) query.set("sel", "part");
    return query;
  }
  const withQuery = (path, query) => path + (query.size ? "?" + query : "");
  /** «Lino», or «Νιπτήρας · Avena / Έπιπλο · Ξύλο · Rovere sbiancato». */
  function selection() {
    if (palettes.length < 2) return picks().map(radio => radio.dataset.name).join("");
    return palettes.map(palette => {
      const radio = chosen(palette);
      const material = radio && radio.closest("[data-name]:not(input)");
      return [palette.title, material ? material.dataset.name : "", radio ? radio.dataset.name : words.undecided].filter(Boolean).join(" · ");
    }).join(" / ");
  }
  const codeOf = () => (palettes.length === 1 && chosen(palettes[0])?.dataset.code) || product.code || "";
  const samples = radios => radios.map(radio => ({ src: radio.dataset.sample })).filter(sample => sample.src);

  function dot(frame, src) {
    if (!frame) return;
    frame.classList.toggle("blank", !src);
    if (!src) return frame.replaceChildren();
    const image = new Image(44, 44);
    image.alt = "";
    image.src = src;
    frame.replaceChildren(image);
  }
  const dots = radios => radios.filter(radio => radio.dataset.sample).map(radio => {
    const frame = d.createElement("span");
    frame.className = "dot";
    dot(frame, radio.dataset.sample);
    return frame;
  });

  // ---- the stage
  const stage = one(".stage");
  const shots = stage ? read(stage.dataset.gallery, []) : [];
  const picture = one("#picture");
  const trial = one(".elevation");
  const caption = one(".caption");
  const enlarge = one(".enlarge");
  const thumbs = all(".thumbnav [data-shot]");
  const modes = all(".mode [data-mode]");
  let shot = stage ? Number(stage.dataset.shot) : 0;
  let mode = stage ? stage.dataset.mode : "";
  let asked = 0;
  const proves = entry => whole() && palettes.every(palette => entry.shows[palette.part] === chosen(palette).value);
  const canTry = () => trial !== null && !trial.dataset.failed && whole() && picks().every(radio => radio.dataset.sample);

  /** Lays the chosen samples over the front view: a wooden finish door by door, its grain upright. */
  function paint() {
    for (const layer of all(".trace", trial)) {
      const radio = chosen(palettes.find(palette => palette.key === layer.dataset.key));
      const panels = read(layer.dataset.panels, []);
      const wood = radio.dataset.material === "wood" && panels.length > 0;
      const image = () => {
        const sample = new Image();
        sample.alt = "";
        sample.src = radio.dataset.sample;
        return sample;
      };
      const shade = one(".shade", layer);
      layer.classList.toggle("veneers", wood);
      layer.replaceChildren(...(wood ? panels.map(panel => {
        const strip = d.createElement("span");
        strip.style.setProperty("--at", panel[1] + "%");
        strip.append(image());
        return strip;
      }) : [image()]), ...(shade ? [shade] : []));
    }
  }

  function look(entry) {
    stage.classList.toggle("is-studio", entry.look === "studio");
    stage.classList.toggle("is-cut", entry.look === "cut");
    if (entry.wall.length) {
      stage.style.setProperty("--wall", entry.wall[0]);
      stage.style.setProperty("--floor", entry.wall[1]);
    }
  }
  /** Shows a photograph, or the illustration. The one on the stage stays until the next is ready. */
  function show(at, art = false) {
    if (!stage || !shots.length) return;
    const turn = ++asked;
    shot = art ? Number(trial.dataset.image) : (at + shots.length) % shots.length;
    const entry = shots[shot];
    mode = art ? "try" : entry.room ? "room" : "product";
    stage.dataset.mode = mode;
    const proof = !art && proves(entry);
    const names = picks().map(radio => radio.dataset.name).join(" / ");
    for (const button of modes) {
      button.setAttribute("aria-pressed", String(button.dataset.mode === mode));
      if (button.dataset.mode === "try") button.hidden = !canTry();
    }
    for (const thumb of thumbs) {
      if (!art && Number(thumb.dataset.shot) === shot) thumb.setAttribute("aria-current", "true");
      else thumb.removeAttribute("aria-current");
    }
    const tied = Object.keys(entry.shows).length > 0;
    one("[role=status]", caption).textContent = art ? words.illustrative
      : proof || !palettes.length ? entry.subject : (tied ? entry.subject + " · " : "") + words.reference;
    one(".mini", caption).replaceChildren(...(proof ? [] : dots(picks())));
    enlarge.href = entry.src;
    enlarge.setAttribute("aria-label", words.enlarge + ": " + (art ? words.illustrative + " · " + names : entry.alt));
    if (art) {
      paint();
      look(entry);
      picture.hidden = true;
      trial.hidden = false;
      return;
    }
    const current = one("img", picture);
    const apply = image => {
      if (turn !== asked) return;
      look(entry);
      if (image !== current) picture.replaceChildren(image);
      picture.hidden = false;
      if (trial) trial.hidden = true;
    };
    if (current && current.getAttribute("src") === entry.src) return apply(current);
    const image = new Image();
    image.alt = entry.alt;
    if (entry.srcset) { image.sizes = stage.dataset.sizes; image.srcset = entry.srcset; }
    if (entry.position) image.style.objectPosition = entry.position;
    image.src = entry.src;
    image.decode().then(() => apply(image), () => apply(image));
  }
  /** The view the choice asks for. */
  function showChoice() {
    const proof = shots.findIndex(proves);
    if (proof >= 0) show(proof);
    else if (canTry()) show(0, true);
    else show(0);
  }

  if (stage && shots.length) {
    for (const thumb of thumbs) thumb.addEventListener("click", event => {
      if (!plain(event)) return;
      event.preventDefault();
      show(Number(thumb.dataset.shot));
    });
    for (const button of modes) button.addEventListener("click", () => {
      const next = button.dataset.mode;
      if (next === "try") return canTry() && show(0, true);
      const proof = shots.findIndex(entry => entry.room === (next === "room") && proves(entry));
      show(proof >= 0 ? proof : shots.findIndex(entry => entry.room === (next === "room")));
    });
    ware.swipe(stage, step => { if (shots.length > 1) show(mode === "try" ? shot : shot + step); });
    enlarge.addEventListener("click", event => {
      if (!plain(event)) return;
      event.preventDefault();
      const scenes = shots.map(entry => ({ src: entry.src, srcset: entry.srcset, alt: entry.alt, label: product.name + " · " + entry.subject + (whole() && !proves(entry) ? " · " + words.reference : "") }));
      if (mode !== "try") return ware.view(scenes, shot);
      // The illustration says what it is, enlarged too; the original stands beside it.
      ware.view([{
        label: words.illustrative + " · " + picks().map(radio => radio.dataset.name).join(" / "),
        render: () => {
          const copy = trial.cloneNode(true);
          const base = one("img", copy);
          base.removeAttribute("loading");
          base.sizes = "100vw";
          copy.setAttribute("role", "img");
          copy.setAttribute("aria-label", words.illustrative);
          return copy;
        },
      }, scenes[shot]], 0);
    });
    if (trial) one("img", trial).addEventListener("error", () => { trial.dataset.failed = "1"; if (mode === "try") showChoice(); });
  }

  // ---- the parts
  function openPart(key) {
    for (const tab of tabs) tab.setAttribute("aria-expanded", String(tab.dataset.part === key));
    for (const palette of palettes) if (palette.box.matches(".finish-picker")) palette.box.hidden = palette.key !== key;
  }
  for (const tab of tabs) tab.addEventListener("click", () => openPart(tab.dataset.part));

  /** On a phone the picture is above the samples: a new choice brings it back when it has been scrolled past. */
  function reveal() {
    if (!phone.matches || !stage) return;
    const bar = d.querySelector("header.header");
    const top = stage.getBoundingClientRect().top - (bar ? Math.max(0, bar.getBoundingClientRect().bottom) : 0);
    const open = palettes.find(palette => palette.box.matches(".finish-picker:not([hidden])"));
    if (top > -24 || !open) return;
    const by = Math.max(top, open.box.getBoundingClientRect().bottom + 10 - w.innerHeight);
    if (by < -28) w.scrollBy({ top: by, behavior: ware.reduce.matches ? "instant" : "smooth" });
  }

  // ---- what follows the choice
  const save = one(".sp-save");
  const pieceSave = one(".piece-save");
  const canSave = () => Boolean(w.AFD.saved && w.AFD.saved.store && typeof w.AFD.saved.toggle === "function");
  const saveable = (button, props) => {
    if (!button || !props.item.id) return;
    w.AFD.saved.toggle(button, props);
    button.hidden = false;
  };
  /** A piece in a choice as the list keeps it: `chosen` of { key, id }, some of its parts or all. */
  function itemOf(base, chosenOnes, partial, details) {
    if (!chosenOnes.length) return { id: base.id, kind: "model", name: base.name, brand: base.brand, href: base.href, image: base.image };
    const query = new URLSearchParams(chosenOnes.map(entry => [entry.key, entry.id]));
    if (partial) query.set("sel", "part");
    return {
      id: [base.id, ...chosenOnes.map(entry => (partial ? "part-" + entry.key + "-" : "") + entry.id)].join("-"),
      kind: "selection", name: base.name, brand: base.brand, href: withQuery(base.href, query), sel: details, image: base.image,
    };
  }
  /** The photograph that proves the choice, else the product's own: never the illustration. */
  function mainItem() {
    const own = palettes.filter(chosen).map(palette => ({ key: palette.key, id: chosen(palette).value }));
    const proof = shots.find(proves);
    return itemOf({ ...product, image: proof ? proof.src : product.image }, own, own.length < palettes.length, [codeOf(), selection()].filter(Boolean).join(" · "));
  }
  function pieceItem(radio) {
    const base = read(radio.dataset.item, {});
    const finish = finishOf(radio);
    return itemOf(base, finish ? [{ key: "fin", id: finish.value }] : [], false, finish ? [finish.dataset.code || base.code, finish.dataset.name].filter(Boolean).join(" · ") : "");
  }

  /** A piece that documents the same finishes takes them: its link and, on a card, its samples, words and plus. */
  function carry(node) {
    const takes = read(node.dataset.takes, {});
    const link = node.matches("a") ? node : one("a[href]", node);
    const taken = picks().filter(radio => takes[radio.value]);
    const partial = taken.length > 0 && taken.length < Number(node.dataset.parts);
    const query = new URLSearchParams(taken.map(radio => [takes[radio.value][0], radio.value]));
    if (partial) query.set("sel", "part");
    link.search = String(query);
    if (!node.matches(".product-card")) return;
    const spec = one(".card-spec", node);
    spec.textContent = taken.map(radio => radio.dataset.name).join(" / ");
    spec.hidden = !taken.length;
    one(".selected-dots", node).replaceChildren(...dots(taken));
    if (!canSave()) return;
    const code = Number(node.dataset.parts) === 1 && taken.length ? takes[taken[0].value][1] : "";
    saveable(one(".plus-btn", node), {
      item: itemOf(read(node.dataset.item, {}), taken.map(radio => ({ key: takes[radio.value][0], id: radio.value })), partial, [code, spec.textContent].filter(Boolean).join(" · ")),
      swatches: samples(taken),
    });
  }

  function follow(remember) {
    for (const palette of palettes) {
      const radio = chosen(palette);
      for (const label of palette.label) {
        one(".live-name", label).textContent = radio ? radio.dataset.name : words.choose;
        dot(one(".dot", label), radio ? radio.dataset.sample : "");
      }
    }
    const extra = piece();
    for (const box of all(".piece-finish")) {
      const mine = extra !== null && box.dataset.piece === extra.value;
      box.hidden = !mine;
      box.disabled = !mine;
      const finish = all("input", box).find(input => input.checked);
      one(".live-name", box).textContent = finish ? finish.dataset.name : words.choose;
    }
    const query = params();
    if (extra) {
      query.set("opt", extra.value);
      if (finishOf(extra)) query.set("opf", finishOf(extra).value);
      const code = finishOf(extra)?.dataset.code || read(extra.dataset.item, {}).code || "";
      one("#options .value").textContent = code;
    } else if (one("#options")) one("#options .value").textContent = "";
    if (one(".piece-links")) one(".piece-links").hidden = extra === null;
    const sku = one("#sku");
    if (sku) sku.textContent = codeOf();
    if (remember) {
      if (warning) warning.hidden = true;
      w.history.replaceState(w.history.state, "", w.location.pathname + (query.size ? "?" + query : ""));
    }
    for (const link of d.querySelectorAll(".fb-footer-lang a, .fh-lang, #menu-panel a[lang]")) link.search = String(query);
    for (const node of all("[data-takes]:not(input)")) carry(node);
    if (canSave()) {
      saveable(save, { item: mainItem(), swatches: samples(picks()) });
      if (extra) saveable(pieceSave, { variant: "secondary", item: pieceItem(extra), swatches: samples([finishOf(extra)].filter(Boolean)) });
    }
    if (attached()) request(false);
  }

  // ---- the request: the piece, the optional piece and the files asked for, each by its address
  const docs = new Set();
  const asks = all("[data-doc]");
  const attached = () => w.AFD.enquiry?.forms?.some(form => form.state.context.some(item => item.kind === "choice" && item.href?.split("?")[0] === product.href));
  function request(focus) {
    const line = (href, label) => ({ id: "choice:" + href, href, label });
    const extra = piece();
    const context = [line(withQuery(product.href, params()), [product.name, codeOf(), selection()].filter(Boolean).join(" · "))];
    if (extra) {
      const item = pieceItem(extra);
      context.push(line(item.href, [item.name, item.sel].filter(Boolean).join(" · ")));
    }
    for (const link of asks) if (docs.has(link.dataset.doc)) context.push(line(product.href + "?doc=" + link.dataset.doc, one("span", link).textContent));
    w.AFD.enquiry?.prefill({ type: focus ? "info" : undefined, focus, replace: true, context, drop: [product.href, ...pieces.map(radio => read(radio.dataset.item, {}).href)] });
  }
  function toForm(event) {
    if (!plain(event) || !w.AFD.enquiry) return false;
    // The request opens and takes the focus; following the fragment itself would take it away again.
    event.preventDefault();
    request(true);
    if (w.location.hash !== "#enquiry") w.history.pushState(w.history.state, "", "#enquiry");
    d.getElementById("enquiry")?.scrollIntoView();
    return true;
  }
  function showDocs() {
    for (const link of asks) {
      const added = docs.has(link.dataset.doc);
      one("small", link).textContent = added ? words.requested : words.request;
      const undo = link.parentElement.querySelector("[data-undoc]");
      if (undo) undo.hidden = !added;
    }
  }
  one("[data-request]")?.addEventListener("click", toForm);
  for (const link of asks) {
    link.addEventListener("click", event => {
      if (!plain(event) || !w.AFD.enquiry) return;
      docs.add(link.dataset.doc);
      showDocs();
      toForm(event);
    });
    link.parentElement.querySelector("[data-undoc]")?.addEventListener("click", () => {
      docs.delete(link.dataset.doc);
      showDocs();
      if (attached()) request(false);
      link.focus();
    });
  }
  // The form answered by hand carries the choice of the page too.
  for (const input of d.querySelectorAll('#enquiry input[name="type"]')) input.addEventListener("click", () => request(false));

  // ---- choosing
  for (const palette of palettes) for (const radio of palette.radios) {
    radio.addEventListener("change", () => { follow(true); showChoice(); reveal(); });
  }
  for (const radio of pieces) radio.addEventListener("change", () => {
    // The piece's own finish where it documents the one chosen here; else its one finish; else it is asked for.
    const inputs = finishesOf(radio);
    if (!finishOf(radio)) {
      const same = picks().find(pick => read(radio.dataset.takes, {})[pick.value]);
      const match = inputs.length === 1 ? inputs[0] : same && inputs.find(input => input.value === same.value);
      if (match) match.checked = true;
    }
    follow(true);
  });
  for (const input of all(".piece-finish input")) input.addEventListener("change", () => follow(true));
  one("[data-remove]")?.addEventListener("click", event => {
    if (!plain(event)) return;
    event.preventDefault();
    for (const radio of pieces) radio.checked = false;
    follow(true);
    one("#options summary").focus();
  });
  one(".config")?.addEventListener("submit", event => event.preventDefault());

  /** The address's choice, read again on Back and Forward: one known value of each key, else the page's own. */
  function restore() {
    const query = new URLSearchParams(w.location.search);
    const values = key => {
      const found = query.getAll(key);
      for (const name of query.keys()) if (name.startsWith(key + "[")) found.push("");
      return found;
    };
    const keys = palettes.map(palette => palette.key);
    const partial = palettes.length > 1 && values("sel").includes("part");
    let unknown = ["fin", "bas", "cab", "tow"].some(key => !keys.includes(key) && values(key).length)
      || (values("sel").length > 0 && values("sel").join() !== "part")
      || (partial && !keys.some(key => values(key).length));
    for (const palette of palettes) {
      const given = values(palette.key);
      const radio = given.length === 1 ? palette.radios.find(input => input.value === given[0]) : null;
      if (given.length && !radio) unknown = true;
      const opening = partial && palette.radios.length > 1 ? null : palette.radios.find(input => input.defaultChecked) || palette.radios[0];
      for (const input of palette.radios) input.checked = input === (radio || opening);
    }
    const wanted = values("opt");
    const finish = values("opf");
    const extra = wanted.length === 1 ? pieces.find(radio => radio.value === wanted[0]) : null;
    if ((wanted.length || finish.length) && !extra) unknown = true;
    for (const radio of pieces) radio.checked = radio === extra;
    if (extra) {
      const inputs = finishesOf(extra);
      const match = finish.length === 1 ? inputs.find(input => input.value === finish[0]) : null;
      if (finish.length && !match) unknown = true;
      for (const input of inputs) input.checked = input === (match || (inputs.length === 1 ? inputs[0] : null));
    }
    if (warning) warning.hidden = !unknown;
  }
  w.addEventListener("popstate", () => { restore(); follow(false); showChoice(); });
  w.addEventListener("pageshow", event => { if (event.persisted) { restore(); follow(false); showChoice(); } });

  // ---- the collection's rooms
  const rail = one(".rail");
  if (rail) {
    const rooms = all(".shot", rail);
    const arrows = one(".rooms .steppers");
    const scenes = rooms.map(link => {
      const image = one("img", link);
      return { src: link.getAttribute("href"), srcset: image.getAttribute("srcset") || "", alt: image.alt, label: one("figcaption", link.parentElement).textContent + " · " + image.alt };
    });
    rooms.forEach((link, index) => link.addEventListener("click", event => {
      if (!plain(event)) return;
      event.preventDefault();
      ware.view(scenes, index);
    }));
    if (arrows) {
      const fits = () => { arrows.hidden = rail.scrollWidth <= rail.clientWidth + 2; };
      fits();
      w.addEventListener("resize", fits);
      for (const button of all("[data-move]", arrows)) button.addEventListener("click", () => {
        const step = rooms.length > 1 ? rooms[1].getBoundingClientRect().left - rooms[0].getBoundingClientRect().left : rail.clientWidth;
        rail.scrollBy({ left: Number(button.dataset.move) * step, behavior: ware.reduce.matches ? "instant" : "smooth" });
      });
    }
  }

  // ---- start: the server drew the choice; the saved list and the links are the script's
  restore();
  follow(false);
  // Contact with #enquiry in the address opens the form on the choice.
  if (w.location.hash === "#enquiry") w.addEventListener("load", () => request(false), { once: true });
  page.classList.add("is-ready");
})();
