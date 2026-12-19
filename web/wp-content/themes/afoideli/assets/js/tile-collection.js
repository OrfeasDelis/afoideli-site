/*
 * Afoi Deli theme: tile-collection.js, loaded on the tile collection family's pages only, after the theme's own scripts
 * (inc/tile-collection.php, through the filter afoideli_page_scripts). The page is complete without it: every colour,
 * texture, size, thickness and code is in the HTML the server sends (views/tile-collection.php). This adds what the
 * approved proposal (docs/design/proposals/tile-collection/proposal.js) shows and the specification
 * (docs/design/pages/TILE_COLLECTION.md, "The selection, as rules") states:
 *   - the room photographs: count, arrows, the caption of the current photograph, the full-frame viewer;
 *   - the choice of base colour and texture, or of colour where a record has no textures;
 *   - the tile picture: the chosen article's colour in its surface where the server printed that picture on the
 *     article's radio button (data-picture, data-picture-alt), else the colour's swatch; hidden while a new one loads
 *     (D-038);
 *   - the size tables in the one-colour view, the comparison of every colour with its size filter;
 *   - an accessible announcement of the selection, the notice when a change of colour moves the size or thickness, Reset;
 *   - the selection in the page's address and in the language links, with the site's short keys: col, sur, cod for an
 *     article, siz and thk for a size and a thickness (keys the server prints into the page), doc for a file;
 *   - handing a chosen article, a question for a missing cell or a request for a file to the theme's request band
 *     (AFD.enquiry.prefill) and the article to the saved list (AFD.saved.toggle).
 * It reads only what the server sent; it names no record and no word of its own: every word it writes is read from the
 * page. Plain script, no library. Nothing throws when a piece of the page is missing (a record without photographs,
 * colours, textures, surfaces, sizes or codes).
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.tc");
  if (page === null) return;

  const one = (selector, root = page) => (root === null ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null ? [] : Array.from(root.querySelectorAll(selector)));
  const plain = (node) => (node === null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const modified = (event) => event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
  const site = () => w.AFD || {};
  const path = w.location.pathname;
  const name = plain(one("h1"));
  const brand = plain(one(".tc-brand a"));
  const range = one(".tc-range");
  const room = one(".tc-room");
  const pending = (room && room.dataset.pending) || (range && range.dataset.pending) || "";

  // ---------------------------------------------------------------------------------------------- the room photographs

  const track = one(".tc-track", room);
  const slides = all("a.tc-photo", room);
  const viewer = one(".tc-viewer", room);
  const stage = one(".tc-stage", viewer);
  const bar = one(".tc-bar > span", viewer);
  const counters = all(".tc-arrows [role=status]", room);
  const captions = all(".tc-caption[data-photo]", room);
  const count = (index) => String(index).padStart(2, "0");
  let current = 0;

  /** Shows photograph `index`: the row, the count, the caption under the row and in the viewer, the viewer's picture. */
  function show(index, moveTrack = true) {
    if (slides.length === 0) return;
    current = (index + slides.length) % slides.length;
    if (moveTrack && track !== null) track.scrollLeft = track.clientWidth * current;
    slides.forEach((slide, i) => {
      slide.tabIndex = i === current ? 0 : -1;
    });
    for (const counter of counters) counter.textContent = count(current + 1) + " / " + count(slides.length);
    let caption = null;
    for (const line of captions) {
      const here = Number(line.dataset.photo) === current;
      line.hidden = !here;
      if (here) caption = line;
    }
    if (bar !== null) bar.textContent = plain(caption);
    if (viewer !== null && viewer.open && stage !== null) {
      const picture = one("img", slides[current]);
      if (picture !== null) {
        const copy = picture.cloneNode();
        // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
        copy.removeAttribute("srcset");
        copy.removeAttribute("sizes");
        copy.loading = "eager";
        copy.removeAttribute("fetchpriority");
        copy.hidden = false;
        stage.replaceChildren(copy);
      }
    }
  }

  if (slides.length > 1) {
    for (const controls of all(".tc-arrows", room)) controls.hidden = false;
    for (const button of all("[data-step]", room)) {
      button.addEventListener("click", () => show(current + Number(button.dataset.step)));
    }
    room.addEventListener("keydown", (event) => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key) || event.altKey || event.ctrlKey || event.metaKey) return;
      if (event.target instanceof Element && event.target.closest("a.tc-floor, a.tc-shown-link")) return;
      event.preventDefault();
      show(current + (event.key === "ArrowRight" ? 1 : -1));
      if (track !== null && track.contains(event.target)) slides[current].focus({ preventScroll: true });
    });
    if (track !== null) {
      track.addEventListener("scroll", () => {
        const index = Math.round(track.scrollLeft / Math.max(1, track.clientWidth));
        if (index !== current) show(index, false);
      }, { passive: true });
      if (typeof w.ResizeObserver === "function") new w.ResizeObserver(() => show(current)).observe(track);
    }
  }
  if (slides.length > 0 && track !== null) track.removeAttribute("tabindex");
  show(0);

  if (viewer !== null && typeof viewer.showModal === "function") {
    slides.forEach((slide, index) => {
      slide.addEventListener("click", (event) => {
        if (modified(event)) return;
        event.preventDefault();
        viewer.showModal();
        show(index);
      });
    });
    const close = one(".tc-close", viewer);
    if (close !== null) close.addEventListener("click", () => viewer.close());
    viewer.addEventListener("click", (event) => {
      if (event.target === viewer || event.target === stage) viewer.close();
    });
    viewer.addEventListener("close", () => {
      if (stage !== null) stage.replaceChildren();
      if (slides[current]) slides[current].focus({ preventScroll: true });
    });
  }

  // ---------------------------------------------------------------------------------------------- pictures that fail

  /** A picture that does not load shows the theme's placeholder with «Εικόνα σε αναμονή», as the proposal does. */
  function guard(img) {
    const fallback = () => {
      const frame = img.parentElement;
      if (frame === null || one(".ad-media__msg", frame) !== null || pending === "") return;
      const text = d.createElement("span");
      text.className = "ad-media__msg";
      text.textContent = pending;
      frame.classList.add("ad-media--empty");
      frame.append(text);
      img.hidden = true;
    };
    img.addEventListener("error", fallback);
    img.addEventListener("load", () => {
      img.hidden = false;
      const frame = img.parentElement;
      if (frame === null) return;
      frame.classList.remove("ad-media--empty");
      const text = one(".ad-media__msg", frame);
      if (text !== null) text.remove();
    });
    if (img.complete && img.getAttribute("src") && !img.naturalWidth) fallback();
  }
  for (const img of all(".tc-photo img, .tc-sample img, .tc-cut img, .tc-round img, .tc-pieces img")) guard(img);

  // ---------------------------------------------------------------------------------------------- the request band

  /** Hands a request to the theme's band: its type and what it carries, including its article or document. */
  function prefill(type, context) {
    const enquiry = site().enquiry;
    if (enquiry && typeof enquiry.prefill === "function") enquiry.prefill({ type, context, focus: true });
  }

  /** Scrolls to the band without following a link whose address carries a query (it would load the page again). */
  function toBand(event) {
    event.preventDefault();
    const band = d.getElementById("enquiry");
    w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
    if (band !== null) band.scrollIntoView();
  }

  /** The address an attached item names: the page's own, with the query that says what is asked. */
  const itemHref = (query) => path.replace(/\/$/u, "") + (query === "" ? "" : "?" + query);

  // ---------------------------------------------------------------------------------------------- colours and sizes

  let item = null; // The chosen article as the saved list and the band carry it.

  if (range !== null) {
    const collection = range.dataset.collection || "";
    const tones = all('input[name="colour"]', range);
    const textures = all('input[name="texture"]', range);
    const grouped = textures.length > 0;
    const codes = all('input[name="article"]', range);
    const matrices = all(".tc-matrix", range);
    const sizeFilter = one(".tc-comparetools select", range);
    const compare = one(".tc-compare", range);
    const compareTools = one(".tc-comparetools", range);
    const back = one(".tc-back", range);
    const reset = one(".tc-reset", range);
    const order = one(".tc-order", range);
    const summary = one("[data-article-status]", range);
    const save = one(".tc-save", range);
    const notice = one(".tc-changed", range);
    const toneTitle = one("#tone-title", range);
    const sizesTitle = one("#sizes-title", range);
    const sample = one(".tc-sample", range);
    const detailView = one(".tc-detail-view", range);
    const initial = range.dataset.first ? codes.find((code) => code.value === range.dataset.first) || null : null;

    // A colour is its id: a texture radio's value where the record has textures, a slab's value where it has not.
    const textureOf = (colour) => textures.find((input) => input.value === colour) || null;
    const toneOf = (colour) => {
      if (!grouped) return colour;
      const texture = textureOf(colour);
      const label = texture === null ? null : texture.closest("[data-base]");
      return label === null ? "" : label.dataset.base;
    };
    const patternOf = (colour) => {
      const texture = textureOf(colour);
      return texture === null ? "" : texture.dataset.pattern || "";
    };
    const slabOf = (tone) => tones.find((input) => input.value === tone) || null;
    const textOf = (input, selector) => plain(input === null ? null : one(selector, input.closest("label")));
    // «Sabbia · Naturale», or the colour's name: the tile picture's alternative text and the line's first part.
    const colourWords = (colour) => {
      const base = textOf(slabOf(toneOf(colour)), ".tc-name");
      return grouped ? [base, textOf(textureOf(colour), ".type-caption:not(.tc-state)")].filter(Boolean).join(" · ") : base;
    };
    // The swatch's own file and the widths the server printed for it (D-121): never the width the swatch shows, which
    // is far smaller than the tile picture's.
    const swatchOf = (colour) => {
      const img = one("img", (grouped ? textureOf(colour) : slabOf(colour))?.closest("label") ?? null);
      return img === null ? { src: "", srcset: "" } : { src: img.getAttribute("src") ? img.src : "", srcset: img.getAttribute("srcset") || "" };
    };
    /** The tile picture of colour `id` (D-038): the chosen article's own, where the server printed one on its radio
     *  button, else the colour's swatch, with its words and the widths the server printed for it. */
    const pictureOf = (id) => {
      const own = selected !== null && selected.dataset.colour === id && selected.dataset.picture ? selected : null;
      if (own === null) {
        const swatch = swatchOf(id);
        return { src: swatch.src, srcset: swatch.srcset, alt: colourWords(id) };
      }
      return { src: own.dataset.picture, srcset: own.dataset.pictureSrcset || "", alt: own.dataset.pictureAlt || colourWords(id) };
    };

    const rowOf = (code) => code.closest("tr");
    const formatOf = (code) => rowOf(code).dataset.size;
    // The thickness as the row prints it, with its non-breaking space, as the server writes the line.
    const thicknessOf = (code) => rowOf(code).cells[1].textContent.trim();
    const surfaceOf = (code) => code.closest("tbody").dataset.surface;
    const surfaceName = (code) => {
      const heading = one(".tc-finish th > span", code.closest("tbody"));
      return heading === null || heading.lastChild === null ? "" : heading.lastChild.textContent.trim();
    };
    // The size as the row prints it, with its non-breaking space; not the row's badge or note.
    const printedSize = (code) => {
      const cell = rowOf(code).cells[0];
      return cell.firstChild !== null && cell.firstChild.nodeType === Node.TEXT_NODE ? cell.firstChild.textContent.trim() : formatOf(code);
    };

    /** The selection as one line: «Sabbia · Naturale · Matte - R10 + PTV · 120x120 cm · 9 mm · 781531». */
    const lineOf = (code) =>
      [colourWords(code.dataset.colour), surfaceName(code), printedSize(code), thicknessOf(code), code.value].filter(Boolean).join(" · ");
    // The site's short keys (inc/enquiry/rules.php allows keys of one to three letters): col, sur, cod.
    const queryOf = (code) => new URLSearchParams({ col: code.dataset.colour, sur: surfaceOf(code), cod: code.value }).toString();

    let colour = "";
    let selected = null;
    let wanted = ""; // The address the tile picture is loading.
    let comparing = false;
    let activeQuery = w.location.search;

    // The comparison: each code also as a button that returns to that selection (the proposal's .tc-pick).
    for (const code of codes) {
      const pick = d.createElement("button");
      pick.type = "button";
      pick.className = "tc-pick";
      pick.setAttribute("aria-label", code.getAttribute("aria-label") || code.value);
      pick.textContent = code.value;
      pick.hidden = true;
      code.closest("td").append(pick);
      pick.addEventListener("click", () => {
        comparing = false;
        choose(code);
        code.focus({ preventScroll: true });
        code.scrollIntoView({ block: "center" });
      });
    }

    /** The palette, the textures of the base colour, the heading and the tile picture, for colour `id`. */
    function paint(id) {
      colour = id;
      const tone = toneOf(id);
      const slab = slabOf(tone);
      if (slab !== null) slab.checked = true;
      const texture = textureOf(id);
      if (texture !== null) texture.checked = true;
      for (const option of textures) option.closest("label").hidden = toneOf(option.value) !== tone;
      if (toneTitle !== null) toneTitle.textContent = textOf(slab, ".tc-name");
      const shown = pictureOf(id);
      const picture = one("img", sample);
      if (picture !== null && shown.src !== "") {
        if (picture.src !== new URL(shown.src, w.location.href).href) {
          // The tile chosen before is never shown under the new name: the frame shows its ground until the new one loads.
          sample.classList.add("is-loading");
          if (shown.srcset !== "") picture.srcset = shown.srcset;
          else picture.removeAttribute("srcset");
          picture.src = shown.src;
          wanted = picture.src;
        }
        picture.alt = shown.alt;
        if (sample.localName === "a") sample.href = shown.src;
      }
      const detailBar = one(".tc-bar > span", detailView);
      if (detailBar !== null) detailBar.textContent = shown.alt;
    }

    // The new tile picture appears once it has loaded; one that fails shows the placeholder (guard, above).
    const tilePicture = one("img", sample);
    if (tilePicture !== null) {
      tilePicture.addEventListener("load", () => {
        if (tilePicture.src === wanted) sample.classList.remove("is-loading");
      });
      tilePicture.addEventListener("error", () => {
        if (tilePicture.src === wanted) sample.classList.remove("is-loading");
      });
    }

    /** The tables: the one-colour view (the chosen colour's column, in its texture's table), or the comparison. */
    function tables() {
      range.classList.toggle("is-comparing", comparing);
      if (compare !== null) compare.setAttribute("aria-pressed", String(comparing));
      if (back !== null) back.hidden = !comparing;
      if (compareTools !== null) compareTools.hidden = !comparing;
      const tone = toneOf(colour);
      const pattern = patternOf(colour);
      // A colour with no code at all (a row of questions) shows its questions instead of codes.
      const coded = codes.some((code) => code.dataset.colour === colour);
      const size = sizeFilter === null ? "" : sizeFilter.value;
      for (const block of matrices) {
        for (const cell of all("[data-tone]", block)) {
          cell.hidden = !comparing && cell.dataset.tone !== tone;
          const pick = one(".tc-pick", cell);
          const label = one("label", cell);
          if (pick !== null) pick.hidden = !comparing;
          if (label !== null) label.hidden = comparing;
        }
        for (const body of all("tbody", block)) {
          for (const row of all("tr[data-size]", body)) {
            row.hidden = comparing
              ? size !== "" && row.dataset.siz !== size
              : one(coded ? "td:not([hidden]) input" : "td:not([hidden]) .tc-query", row) === null;
          }
          const heading = one("th[scope=rowgroup]", body);
          if (heading !== null) heading.colSpan = comparing ? one("thead tr", block).cells.length : 3;
          body.hidden = one("tr[data-size]:not([hidden])", body) === null;
        }
        block.hidden = (!comparing && (block.dataset.pattern || "") !== pattern) || one("tbody:not([hidden])", block) === null;
        const wrap = one(".ad-tablewrap", block);
        if (!comparing && wrap !== null) wrap.scrollLeft = 0;
      }
    }

    /** The language links keep the selection: /en/collections/x/?col=…&sur=…&code=…#range. */
    function languages(query) {
      for (const link of d.querySelectorAll(".fb-footer-lang a[lang]")) {
        const address = new URL(link.href, w.location.href);
        address.search = query;
        address.hash = query === "" ? "" : "range";
        link.href = address.toString();
      }
    }

    /** After a change: Reset, the announcement, the saved list, the address and the language links. */
    function settle(record) {
      if (reset !== null) reset.hidden = initial !== null ? selected === initial : colour === startColour;
      if (order !== null) order.hidden = selected === null;
      const query = selected === null ? "" : queryOf(selected);
      if (selected !== null) {
        const line = lineOf(selected);
        if (summary !== null && summary.textContent !== line) summary.textContent = line;
        const image = pictureOf(colour).src;
        item = {
          id: collection + "-" + selected.value,
          kind: "selection",
          brand,
          name: name + " " + selected.value,
          sel: line,
          href: itemHref(query),
          query,
        };
        if (image !== "") item.image = image;
        const saved = site().saved;
        if (save !== null && saved && typeof saved.toggle === "function") {
          const { query: omitted, ...stored } = item;
          const sample = swatchOf(colour).src;
          saved.toggle(save, { variant: "secondary", item: stored, swatches: sample ? [{ src: sample, name: colourWords(colour) }] : [] });
        }
      } else item = null;
      if (record) {
        w.history.replaceState(w.history.state, "", path + (query === "" ? "" : "?" + query) + w.location.hash);
        activeQuery = w.location.search;
      }
      languages(record || activeQuery !== "" ? query : "");
    }

    /** Selects article `code` (an article radio): its colour, its table, its row. */
    function choose(code, record = true) {
      if (notice !== null) notice.hidden = true;
      selected = code;
      code.checked = true;
      paint(code.dataset.colour);
      tables();
      settle(record);
    }

    /** Selects colour `id` and, by rule 5, its code: the same size, thickness and surface; else size and thickness;
     *  else size; else the first code. A colour with no code is shown with its questions and no article. */
    function moveTo(id) {
      const group = codes.filter((code) => code.dataset.colour === id);
      let next = group[0] || null;
      if (selected !== null && group.length > 0) {
        const sameSize = group.filter((code) => formatOf(code) === formatOf(selected));
        next =
          sameSize.find((code) => thicknessOf(code) === thicknessOf(selected) && surfaceOf(code) === surfaceOf(selected)) ||
          sameSize.find((code) => thicknessOf(code) === thicknessOf(selected)) ||
          sameSize[0] ||
          group[0];
      }
      if (next !== null) {
        choose(next);
        return;
      }
      if (notice !== null) notice.hidden = true;
      selected = null;
      for (const code of codes) code.checked = false;
      paint(id);
      tables();
      settle(true);
    }

    const startColour = (() => {
      const checked = codes.find((code) => code.checked);
      if (checked) return checked.dataset.colour;
      const texture = textures.find((input) => input.checked);
      if (texture) return texture.value;
      const tone = tones.find((input) => input.checked);
      return tone ? (grouped ? (textures.find((input) => toneOf(input.value) === tone.value) || { value: "" }).value : tone.value) : "";
    })();

    /** The selection the address names, checked whole (col, sur and code together); else the first selection. A size
     *  alone opens the comparison filtered to it. */
    function restore() {
      const query = new URLSearchParams(w.location.search);
      const found =
        codes.find((code) => code.value === query.get("cod") && code.dataset.colour === query.get("col") && surfaceOf(code) === query.get("sur")) ||
        null;
      comparing = false;
      if (found !== null || initial !== null) choose(found || initial, false);
      else {
        selected = null;
        paint(startColour);
        tables();
        settle(false);
      }
      // The size's key, as the server printed it into the filter's options.
      const size = query.get("siz");
      const option = size === null || sizeFilter === null ? undefined : Array.from(sizeFilter.options).find((entry) => entry.value !== "" && entry.value === size);
      if (found === null && option !== undefined) {
        sizeFilter.value = option.value;
        comparing = true;
        tables();
      }
    }

    range.addEventListener("change", (event) => {
      const input = event.target;
      if (input === sizeFilter) {
        tables();
        return;
      }
      if (!(input instanceof HTMLInputElement)) return;
      comparing = false;
      if (input.name === "article") {
        choose(input);
        return;
      }
      const previous = selected;
      if (input.name === "colour") {
        if (grouped) {
          // Rule 4: keep the texture where this base colour has it, else its first texture.
          const group = textures.filter((option) => toneOf(option.value) === input.value && !option.disabled);
          const keep = group.find((option) => option.dataset.pattern === patternOf(colour)) || group[0];
          if (keep) moveTo(keep.value);
        } else moveTo(input.value);
      } else if (input.name === "texture") moveTo(input.value);
      else return;
      // Rule 6: the notice, when the size or the thickness moved.
      if (notice !== null) {
        notice.hidden = previous === null || selected === null || (formatOf(previous) === formatOf(selected) && thicknessOf(previous) === thicknessOf(selected));
      }
    });

    if (compare !== null) {
      compare.addEventListener("click", () => {
        comparing = !comparing;
        if (sizeFilter !== null) sizeFilter.value = "";
        tables();
        if (comparing && sizesTitle !== null) {
          sizesTitle.focus({ preventScroll: true });
          sizesTitle.scrollIntoView({ block: "start" });
        }
      });
    }
    if (back !== null) {
      back.addEventListener("click", () => {
        comparing = false;
        tables();
        if (compare !== null) compare.focus();
      });
    }
    if (reset !== null) {
      reset.addEventListener("click", () => {
        comparing = false;
        if (initial !== null) choose(initial);
        else moveTo(startColour);
        const focus = one('input[name="texture"]:checked', range) || one('input[name="colour"]:checked', range);
        if (focus !== null) focus.focus();
      });
    }

    // The tile picture opens whole.
    if (detailView !== null && typeof detailView.showModal === "function") {
      if (sample !== null && sample.localName === "a") {
        sample.addEventListener("click", (event) => {
          if (modified(event)) return;
          event.preventDefault();
          const picture = one("img", sample);
          if (picture === null) return;
          const copy = picture.cloneNode();
          // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
          copy.removeAttribute("srcset");
          copy.removeAttribute("sizes");
          copy.loading = "eager";
          copy.hidden = false;
          const detailBar = one(".tc-bar > span", detailView);
          if (detailBar !== null) detailBar.textContent = picture.alt;
          const detailStage = one(".tc-stage", detailView);
          if (detailStage !== null) detailStage.replaceChildren(copy);
          detailView.showModal();
        });
      }
      const close = one(".tc-close", detailView);
      if (close !== null) close.addEventListener("click", () => detailView.close());
      detailView.addEventListener("click", (event) => {
        if (event.target === detailView || (event.target instanceof Element && event.target.classList.contains("tc-stage"))) detailView.close();
      });
      detailView.addEventListener("close", () => {
        const detailStage = one(".tc-stage", detailView);
        if (detailStage !== null) detailStage.replaceChildren();
      });
    }

    // A photograph's caption naming an article of this collection sets the tables to it.
    for (const link of all("a.tc-floor")) {
      link.addEventListener("click", (event) => {
        if (modified(event)) return;
        const query = new URL(link.href, w.location.href).searchParams;
        const found = codes.find((code) => code.value === query.get("cod") && code.dataset.colour === query.get("col") && surfaceOf(code) === query.get("sur"));
        if (found === undefined) return;
        event.preventDefault();
        comparing = false;
        choose(found);
        if (w.location.hash !== "#sizes") w.location.hash = "sizes";
        else if (sizesTitle !== null) sizesTitle.scrollIntoView({ block: "start" });
      });
    }

    // A jump to a section changes only the fragment: an open comparison stays.
    w.addEventListener("popstate", () => {
      if (w.location.search !== activeQuery) {
        activeQuery = w.location.search;
        restore();
      }
    });

    restore();
    range.classList.add("is-ready");
    if (compare !== null) compare.hidden = false;
    if (order !== null) order.hidden = selected === null;
  }

  // ---------------------------------------------------------------------------------------------- requests

  for (const link of all("[data-request]")) {
    link.addEventListener("click", (event) => {
      if (modified(event)) return;
      const kind = link.dataset.request;
      const context = [];
      if (kind === "tile") {
        if (item === null) return;
        context.push({ id: "choice:" + item.id, label: [brand, name].filter(Boolean).join(" ") + " · " + item.sel, href: itemHref(item.query) });
      }
      if (kind === "document") {
        toBand(event);
        const label = plain(one(".ad-download__name", link.closest("li")));
        const key = link.dataset.file || "";
        const query = new URLSearchParams({ doc: key }).toString();
        context.push({ id: "choice:" + (range ? range.dataset.collection : path) + "-" + query, label: [name, label].filter(Boolean).join(" · "), href: itemHref(query) });
      }
      if (kind === "unknown") {
        toBand(event);
        const row = link.closest("tr");
        const query = new URLSearchParams({
          col: link.dataset.colour || "",
          sur: link.closest("tbody").dataset.surface || "",
          siz: row.dataset.siz || "",
          thk: row.dataset.thk || "",
        }).toString();
        context.push({ id: "choice:" + (range ? range.dataset.collection : path) + "-" + query, label: name + " · " + (link.dataset.question || "") + "?", href: itemHref(query) });
      }
      prefill(kind === "tile" ? link.dataset.type : "info", context);
    });
  }
})();
