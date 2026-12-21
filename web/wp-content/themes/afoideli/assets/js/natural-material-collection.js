/*
 * Afoi Deli theme: natural-material-collection.js, loaded on the natural material collection family's pages only,
 * after the theme's own scripts (inc/natural-material-collection.php, through the filter afoideli_page_scripts). The
 * page is complete without it: every colour's view, description and actions, every slab, the whole table and the files
 * are in the HTML the server sends (views/natural-material-collection.php).
 *
 * The approved proposal's behaviour (docs/design/proposals/natural-material-collection/proposal.js, pull request #106)
 * on the template's markup, with the theme's own services in place of the prototype's review state:
 *   - the photographs: one at a time, arrows, swipe, keys, the count, the full-frame viewer;
 *   - the colours: one radio group (arrows by column and row, Home, End, Space and Enter), the chosen colour's view, slab
 *     and column; «Compare two colours» keeps the chosen one on the left and opens the next on the right; choosing the
 *     left one swaps the sides, any other replaces the right one; the fragment (#mt-<id>) follows the choice;
 *   - requests handed to the theme's band (AFD.enquiry.prefill): a sample of a colour, a sheet, a file;
 *   - «Add to board» (D-189): the colour's sample from the Moodboards choices route, on board A or B.
 * It reads only what the server sent; every word it writes is read from the page or the site's configuration. Plain
 * script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.nm");
  if (page === null) return;

  const one = (selector, root = page) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const text = (node) => (node === null || node === undefined ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const plainClick = (e) => !e.button && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
  const site = () => w.AFD || {};
  const opening = one(".s-opening");
  const pending = (opening && opening.dataset.pending) || "";
  const canOpen = typeof d.createElement("dialog").showModal === "function";
  page.classList.add("is-ready");

  /** A picture that fails shows the theme's placeholder in its frame. */
  function guard(img) {
    const frame = img.parentElement;
    if (frame === null) return;
    const message = d.createElement("span");
    message.className = "ad-media__msg";
    message.textContent = pending;
    function update() {
      const failed = img.complete && !img.naturalWidth && !!img.getAttribute("src");
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
      // A sample that fails cannot be placed on a board.
      if (failed) for (const board of all('[data-action="board"]', img.closest(".mt-study") || d.createElement("div"))) board.remove();
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".s-view img, .mt-swatch img, .mt-face img, .mt-slab img")) guard(img);
  for (const overlay of all("dialog")) {
    const close = one("[data-close]", overlay);
    if (close !== null) close.addEventListener("click", () => overlay.close());
    overlay.addEventListener("click", (e) => {
      if (e.target !== overlay) return;
      const rect = overlay.getBoundingClientRect();
      if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) overlay.close();
    });
  }

  // ---------------------------------------------------------------------------------------------- requests

  /** The address an attached item names: a path of the site, without its final slash, with its query. */
  const itemPath = (href) => {
    const url = new URL(href, w.location.href);
    return url.pathname.replace(/\/$/u, "") + url.search;
  };
  for (const link of all('a[data-action="enquire"]')) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e) || !site().enquiry?.prefill) return;
      e.preventDefault();
      const href = itemPath(link.href);
      site().enquiry.prefill({ type: link.dataset.type || "info", context: [{ id: "choice:" + href, label: link.dataset.label || "", href }], focus: true });
      if (w.location.hash !== "#enquiry") w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
      d.getElementById("enquiry")?.scrollIntoView();
    });
  }

  // ---------------------------------------------------------------------------------------------- Add to board (D-189)

  const boards = () => (site().config && site().config.moodboards) || null;
  for (const button of all('button[data-action="board"]')) {
    const figure = button.closest(".mt-study");
    const status = one(".mt-board-status", figure);
    if (!boards() || !status || !button.dataset.choice) continue;
    button.hidden = false;
    button.addEventListener("click", async () => {
      const settings = boards();
      const store = site().moodboards;
      if (!settings || !store) return;
      const words = settings.words || {};
      status.hidden = false;
      status.replaceChildren(d.createTextNode(words.loading || ""));
      const key = (page.dataset.id || "") + "|" + button.dataset.choice;
      let choice = null;
      try {
        const params = new URLSearchParams({ lang: settings.lang || "", ids: key, v: String(settings.build ?? "") });
        const response = await fetch(settings.choices + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
        if (response.ok) choice = ((await response.json()).choices || {})[key] || null;
      } catch {
        choice = null;
      }
      if (choice === null) {
        status.replaceChildren(d.createTextNode(words.none || ""));
        return;
      }
      const entry = { id: page.dataset.id || "", name: page.dataset.name || "", brandName: page.dataset.brand || "", href: (settings.lang === "en" ? "/en" : "") + (page.dataset.href || "") };
      const note = d.createElement("span");
      note.textContent = words.reference || "";
      const row = d.createElement("span");
      row.className = "mt-actions";
      for (const board of [0, 1]) {
        const target = d.createElement("button");
        target.type = "button";
        target.className = "s-link";
        const name = board ? "B" : "A";
        target.textContent = String(words.to || "%s").replace(/%(?:1\$)?s/u, name);
        target.addEventListener("click", () => {
          const placed = store.add({ entry, choice }, { board }) !== null;
          status.replaceChildren(d.createTextNode(placed ? String(words.addedReference || "").replace(/%(?:1\$)?s/u, name) : words.full || ""));
          if (placed && settings.board) {
            const view = d.createElement("a");
            view.className = "s-link";
            view.href = settings.board;
            view.textContent = words.view || "";
            status.append(" ", view);
            view.focus();
          }
        });
        row.append(target);
      }
      status.replaceChildren(note, row);
      row.querySelector("button")?.focus();
    });
  }

  // ---------------------------------------------------------------------------------------------- the photographs

  const gallery = one(".s-gallery");
  const slides = all(".s-gallery figure");
  const full = one("#s-full");
  if (gallery !== null && slides.length > 0 && one(".s-view[href]", gallery) !== null) {
    let current = 0;
    const live = one(".s-live", gallery);
    const plate = one(".s-plate", full);
    gallery.classList.add("is-on");
    const show = (index, announce = true) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.hidden = i !== current;
        const img = one("img", slide);
        if (i === current && img) img.loading = "eager";
      });
      const shown = slides[current];
      for (const counter of all(".s-index", page)) counter.textContent = String(current + 1);
      const caption = text(one(".s-line", shown));
      if (live && announce) live.textContent = caption || one("img", shown)?.alt || "";
      if (full && full.open && plate) {
        const img = one("img", shown)?.cloneNode();
        if (img) {
          img.removeAttribute("srcset");
          img.removeAttribute("sizes");
          img.loading = "eager";
          img.hidden = false;
          plate.replaceChildren(img);
        }
        const line = one(".s-line", full);
        if (line) line.textContent = caption;
      }
    };
    for (const box of [gallery, full]) {
      if (box === null) continue;
      let x = 0;
      let y = 0;
      box.addEventListener("touchstart", (e) => {
        x = e.touches[0].clientX;
        y = e.touches[0].clientY;
      }, { passive: true });
      box.addEventListener("touchend", (e) => {
        const dx = x - e.changedTouches[0].clientX;
        if (slides.length > 1 && Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(y - e.changedTouches[0].clientY)) show(current + (dx > 0 ? 1 : -1));
      }, { passive: true });
      box.addEventListener("click", (e) => {
        const step = e.target instanceof Element ? e.target.closest("[data-step]") : null;
        if (step === null) return;
        show(current + Number(step.dataset.step));
        if (box === gallery) one(`[data-step="${step.dataset.step}"]`, slides[current])?.focus({ preventScroll: true });
      });
      box.addEventListener("keydown", (e) => {
        if (slides.length < 2 || !["ArrowLeft", "ArrowRight"].includes(e.key) || e.altKey || e.ctrlKey || e.metaKey) return;
        e.preventDefault();
        const origin = e.target instanceof Element ? e.target.closest("[data-step]") : null;
        show(current + (e.key === "ArrowRight" ? 1 : -1));
        if (box === gallery) one(origin ? `[data-step="${origin.dataset.step}"]` : ".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    if (canOpen && full !== null) {
      for (const view of all(".s-view[href]", gallery)) {
        view.addEventListener("click", (e) => {
          if (!plainClick(e)) return;
          e.preventDefault();
          full.showModal();
          show(current, false);
        });
      }
      full.addEventListener("close", () => {
        plate?.replaceChildren();
        one(".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    show(0, false);
  }

  // ---------------------------------------------------------------------------------------------- the colours

  const panel = one(".mt-range");
  if (panel === null) return;
  const spec = one(".mt-spec");
  const grid = one(".mt-grid", panel);
  const hint = one(".mt-hint", panel);
  const compare = one(".mt-compare", panel);
  const live = one(".mt-live", panel);
  const chips = all(".mt-chip", grid);
  if (grid === null || chips.length === 0) return;
  const ids = chips.map((chip) => chip.dataset.mix);
  const samples = one(".mt-samples", panel);
  const slabs = one(".mt-slabs", spec);
  const rows = all(".mt-table tr", spec);
  const chip = (id) => chips.find((item) => item.dataset.mix === id);
  const title = (id) => text(one(`#mt-${CSS.escape(id)} h3`, panel));
  // The columns of the table: how many there are across a row of samples, for the arrows' up and down.
  const across = () => {
    const tops = chips.map((item) => item.getBoundingClientRect().top);
    const first = tops.filter((top) => Math.abs(top - tops[0]) < 2).length;
    return Math.max(1, first);
  };
  const fromHash = chips.find((item) => item.hash === w.location.hash);
  let current = fromHash ? fromHash.dataset.mix : ids.includes(panel.dataset.first || "") ? panel.dataset.first : ids[0];
  let pinned = null;

  function show(id, announce = true, keepHash = false) {
    if (pinned === id) pinned = current;
    current = id;
    for (const root of [panel, spec]) root?.classList.toggle("mt-pair", !!pinned);
    for (const item of chips) {
      const active = item.dataset.mix === current;
      item.setAttribute("aria-checked", String(active));
      item.tabIndex = active ? 0 : -1;
      item.classList.toggle("mt-fixed", item.dataset.mix === pinned);
    }
    for (const group of [samples, slabs, ...rows]) {
      if (!group) continue;
      const choices = Array.from(group.children).filter((el) => el.dataset.mix);
      const left = choices.find((el) => el.dataset.mix === pinned);
      if (left && choices[0] && left !== choices[0]) group.insertBefore(left, choices[0]);
      for (const choice of choices) choice.hidden = ![current, pinned].includes(choice.dataset.mix);
    }
    if (hint) hint.hidden = !pinned;
    if (pinned && hint) grid.setAttribute("aria-describedby", hint.id);
    else grid.removeAttribute("aria-describedby");
    if (compare) {
      compare.children[0].hidden = !!pinned;
      compare.children[1].hidden = !pinned;
    }
    if (announce && live) live.textContent = [pinned, current].filter(Boolean).map(title).join(" · ");
    // The fragment follows the choice, so that the language link and a request carry it back (no new history entry).
    if (!keepHash) w.history.replaceState(w.history.state, "", w.location.pathname + w.location.search + "#mt-" + current);
  }

  grid.setAttribute("role", "radiogroup");
  chips.forEach((item, i) => {
    item.setAttribute("role", "radio");
    item.setAttribute("aria-controls", spec ? "mt-samples mt-specs" : "mt-samples");
    item.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      e.preventDefault();
      show(ids[i]);
    });
    item.addEventListener("keydown", (e) => {
      const columns = across();
      const move = { ArrowUp: -columns, ArrowDown: columns, ArrowLeft: -1, ArrowRight: 1, Home: -i, End: ids.length - 1 - i, " ": 0, Enter: 0 }[e.key];
      if (move === undefined || e.altKey || e.ctrlKey || e.metaKey) return;
      e.preventDefault();
      const id = ids[(i + move + ids.length) % ids.length];
      show(id);
      chip(id)?.focus();
    });
  });
  if (compare && ids.length > 1) {
    compare.addEventListener("click", () => {
      if (pinned) {
        pinned = null;
        show(current);
      } else {
        pinned = current;
        show(ids[(ids.indexOf(current) + 1) % ids.length]);
      }
    });
    compare.hidden = false;
  }
  panel.classList.add("mt-ready");
  spec?.classList.add("mt-ready");
  show(current, false, !fromHash);
})();
