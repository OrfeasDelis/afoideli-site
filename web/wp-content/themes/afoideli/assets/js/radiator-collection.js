/*
 * Afoi Deli theme: radiator-collection.js, loaded on the radiator collection family's pages only, after the theme's own
 * scripts (inc/radiator-collection.php, through the filter afoideli_page_scripts). The page is complete without it:
 * every finish is a native radio with its view in the HTML, every product a plain link, every file a request
 * (views/radiator-collection.php).
 *
 * The approved proposal's behaviour (docs/design/proposals/radiator-collection/proposal.js) on the template's markup,
 * with the theme's own services in place of the prototype's review state:
 *   - the photographs: one at a time, arrows, swipe, keys, the count, the full-frame viewer;
 *   - the finishes: the native radios (the browser's own arrows); the chosen finish's view; ?col=<id> in the address
 *     opens on that finish, and the address follows the choice without a new history entry;
 *   - requests handed to the theme's band (AFD.enquiry.prefill): a finish, a file;
 *   - «Add to board» (D-201): the product that carries the finish, in it, from the Moodboards selection route (D-160),
 *     on board A or B;
 *   - the save toggles of the products, shown when the saved list works.
 * It reads only what the server sent; every word it writes is read from the page or the site's configuration. Plain
 * script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.rc");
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
      if (failed) for (const board of all('[data-action="board"]', img.closest(".tr-scene") || d.createElement("div"))) board.remove();
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".s-view img, .tr-window img, .tr-chip img, .tr-panel img, .tr-extra-image img")) guard(img);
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

  // ---------------------------------------------------------------------------------------------- Add to board (D-201)

  const boards = () => (site().config && site().config.moodboards) || null;
  for (const button of all('button[data-action="board"]')) {
    const figure = button.closest(".tr-scene");
    const status = one(".tr-board-status", figure);
    if (!boards() || !status || !button.dataset.product || !button.dataset.finish) continue;
    button.hidden = false;
    button.addEventListener("click", async () => {
      const settings = boards();
      const store = site().moodboards;
      if (!settings || !store) return;
      const words = settings.words || {};
      status.hidden = false;
      status.replaceChildren(d.createTextNode(words.loading || ""));
      // The selection route (D-160) answers what the product in this finish places: its entry and its choices.
      let answer = null;
      try {
        const params = new URLSearchParams({ lang: settings.lang || "", product: button.dataset.product, sel: "?fin=" + button.dataset.finish, v: String(settings.build ?? "") });
        const response = await fetch(settings.route + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
        if (response.ok) answer = await response.json();
      } catch {
        answer = null;
      }
      if (!answer || !answer.found || !Array.isArray(answer.choices) || answer.choices.length === 0 || !answer.entry) {
        status.replaceChildren(d.createTextNode(words.none || ""));
        return;
      }
      const note = d.createElement("span");
      note.textContent = (answer.exact ? words.exact : words.reference) || "";
      const row = d.createElement("span");
      row.className = "tr-actions";
      for (const board of [0, 1]) {
        const target = d.createElement("button");
        target.type = "button";
        target.className = "s-link";
        const name = board ? "B" : "A";
        target.textContent = String(words.to || "%s").replace(/%(?:1\$)?s/u, name);
        target.addEventListener("click", () => {
          let placed = 0;
          for (const choice of answer.choices) if (store.add({ entry: answer.entry, choice }, { board }) !== null) placed++;
          status.replaceChildren(d.createTextNode(placed ? String((answer.exact ? words.added : words.addedReference) || "").replace(/%(?:1\$)?s/u, name) : words.full || ""));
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

  // ---------------------------------------------------------------------------------------------- the save toggles

  if (site().saved && site().saved.store) for (const save of all('[data-afd="SaveToggle"]')) save.hidden = false;

  // ---------------------------------------------------------------------------------------------- the finishes

  const panel = one(".tr-range");
  if (panel === null) return;
  const radios = all('input[name="tr-glaze"]', panel);
  const scenes = all(".tr-scene", panel);
  const live = one(".tr-live", panel);
  if (radios.length === 0) return;
  const ids = radios.map((radio) => radio.value);
  const asked = new URLSearchParams(w.location.search).get("col");
  const title = (id) => text(one(".tr-caption-name", scenes.find((scene) => scene.dataset.glaze === id)));

  function show(id, announce = true, address = true) {
    for (const radio of radios) radio.checked = radio.value === id;
    for (const scene of scenes) scene.hidden = scene.dataset.glaze !== id;
    if (announce && live) live.textContent = title(id);
    // The address follows the choice (no new history entry), so that the language link and a request carry it back.
    if (address) {
      const params = new URLSearchParams(w.location.search);
      params.set("col", id);
      w.history.replaceState(w.history.state, "", w.location.pathname + "?" + params.toString() + w.location.hash);
    }
  }
  for (const radio of radios) radio.addEventListener("change", () => radio.checked && show(radio.value));
  panel.classList.add("tr-ready");
  const first = ids.includes(asked || "") ? asked : (radios.find((radio) => radio.checked) || radios[0]).value;
  show(first, false, false);
})();
