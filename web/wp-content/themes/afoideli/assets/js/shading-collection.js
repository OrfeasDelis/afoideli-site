/*
 * Afoi Deli theme: shading-collection.js, loaded on the shading collection family's pages only, after the theme's own
 * scripts (inc/shading-collection.php, through the filter afoideli_page_scripts). The page is complete without it: every
 * colour's panel, the pattern, the facts, the tests, the packing and the files are in the HTML the server sends
 * (views/shading-collection.php), and CSS shows the chosen colour's panel.
 *
 * The approved proposal's behaviour (docs/design/proposals/shading-collection/proposal.js, pull request #107) on the
 * template's markup, with the theme's own services in place of the prototype's review state:
 *   - the opener's photographs: one at a time, arrows, swipe, keys, the count, the full-frame viewer;
 *   - the colours: a choice is announced and kept in the address (?fin=) and in the language links;
 *   - a photograph of the range enlarged in a modal dialog: Escape, «Κλείσιμο» and the backdrop close it, focus returns;
 *   - «+ Αποθήκευση» to the saved list (the frame's SaveToggle), «Στο moodboard» on the Moodboards selection route
 *     (D-160), «Ζητήστε δείγμα» and «Ζητήστε το αρχείο» handed to the request band (AFD.enquiry.prefill) with the module
 *     in its colour or the file, which the server names from the records (D-195).
 * It reads only what the server sent; every word it writes is read from the page or the site's configuration. Plain
 * script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.sh");
  if (page === null) return;

  const one = (selector, root = page) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const text = (node) => (node === null || node === undefined ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const plainClick = (e) => !e.button && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
  const site = () => w.AFD || {};
  const opening = one(".s-opening");
  const pending = (opening && opening.dataset.pending) || "";
  const brand = page.dataset.brand || "";
  const collection = text(one("h1"));
  const canOpen = typeof d.createElement("dialog").showModal === "function";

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
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".s-view img, .sh-frame img")) guard(img);
  if (site().saved && site().saved.store) for (const save of all('[data-afd="SaveToggle"]')) save.hidden = false;
  for (const overlay of all("dialog")) {
    const close = one("[data-close]", overlay);
    if (close !== null) close.addEventListener("click", () => overlay.close());
    overlay.addEventListener("click", (e) => {
      if (e.target !== overlay) return;
      const rect = overlay.getBoundingClientRect();
      if (e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom) overlay.close();
    });
  }

  /** The address an attached item names: a path of the site, without its final slash, with its query. */
  const itemPath = (href) => {
    const url = new URL(href, w.location.href);
    return url.pathname.replace(/\/$/u, "") + url.search;
  };
  function enquire(type, context) {
    site().enquiry?.prefill({ type, context, focus: true });
    if (w.location.hash !== "#enquiry") w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
    d.getElementById("enquiry")?.scrollIntoView();
  }

  // ---------------------------------------------------------------------------------------------- the opener

  const gallery = one(".s-gallery");
  const slides = all(".s-gallery figure");
  const full = one("#s-full");
  if (gallery !== null && slides.length > 0) {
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
          img.removeAttribute("style");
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

  // ---------------------------------------------------------------------------------------------- the files

  for (const link of all("[data-file]")) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      e.preventDefault();
      const label = link.dataset.label || "";
      enquire("info", [{ id: "choice:" + itemPath(link.href), label: [brand, collection, label].filter(Boolean).join(" · "), href: itemPath(link.href) }]);
    });
  }

  // ---------------------------------------------------------------------------------------------- the colours

  const range = one(".sh-range");
  if (range === null) return;
  const radios = all('.sh-pick input[name="fin"]', range);
  const panels = all(".sh-choice", range);
  const status = one("[data-sh-status]", range);
  const panelOf = (radio) => panels[radios.indexOf(radio)] || null;

  /** The colour in the address and in the language links, as the server reads it: ?fin=<finish>. */
  function remember(radio) {
    const url = new URL(w.location.href);
    url.searchParams.set("fin", radio.value);
    w.history.replaceState(w.history.state, "", url.pathname + url.search + url.hash);
    for (const link of d.querySelectorAll('a[hreflang], a[lang]')) {
      if (!link.href || link.closest("main") !== null) continue;
      const other = new URL(link.href, w.location.href);
      if (other.origin !== w.location.origin || !/\/collections\//u.test(other.pathname)) continue;
      other.searchParams.set("fin", radio.value);
      link.href = other.pathname + other.search;
    }
  }
  range.addEventListener("change", (e) => {
    const radio = e.target;
    if (!radios.includes(radio)) return;
    remember(radio);
    const panel = panelOf(radio);
    const caption = one(".sh-photo figcaption", panel);
    if (status) status.textContent = caption ? caption.firstChild?.textContent || text(caption) : text(radio.closest("label"));
  });

  // The enlarged view: the picture itself, its caption and credit, closed by Escape, «Κλείσιμο» or the backdrop.
  const dialog = one(".sh-enlarged", range);
  if (dialog !== null && canOpen) {
    const stage = one(".sh-full", dialog);
    const caption = one("#sh-caption", dialog);
    let trigger = null;
    for (const button of all(".sh-zoom", range)) {
      button.hidden = false;
      button.addEventListener("click", () => {
        const photo = button.closest("figure");
        const img = one("img", photo)?.cloneNode();
        if (!img || !stage) return;
        img.removeAttribute("srcset");
        img.removeAttribute("sizes");
        img.removeAttribute("style");
        img.loading = "eager";
        if (button.dataset.full) img.src = button.dataset.full;
        stage.replaceChildren(img);
        if (caption) caption.textContent = Array.from(one("figcaption", photo)?.childNodes || []).map((part) => part.textContent).filter(Boolean).join(" · ");
        trigger = button;
        dialog.showModal();
      });
    }
    dialog.addEventListener("click", (e) => {
      if (e.target === stage) dialog.close();
    });
    dialog.addEventListener("close", () => {
      stage?.replaceChildren();
      trigger?.focus({ preventScroll: true });
    });
  }

  // «Ζητήστε δείγμα»: the module in its colour attached to a request for samples.
  for (const link of all(".sh-sample", range)) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e) || !link.dataset.href) return;
      e.preventDefault();
      enquire("samples", [{ id: "choice:" + link.dataset.href, label: link.dataset.label || "", href: link.dataset.href }]);
    });
  }

  // «Στο moodboard»: the Moodboards selection route (D-160) answers what the module in its colour places, an exact
  // choice or a visual reference, which the status says; then boards A and B are offered as two buttons in its place.
  const config = () => (site().config && site().config.moodboards) || null;
  for (const button of all(".sh-board", range)) {
    const status = one(".sh-board-status", button.closest(".sh-choice"));
    if (!status || !config()) continue;
    button.hidden = false;
    button.addEventListener("click", async () => {
      const settings = config();
      const store = site().moodboards;
      if (!settings || !store) return;
      const words = settings.words || {};
      status.hidden = false;
      status.replaceChildren(d.createTextNode(words.loading || ""));
      let answer = { found: false };
      try {
        const params = new URLSearchParams({ lang: settings.lang || "", sel: "?" + new URLSearchParams({ fin: button.dataset.finish || "" }), v: String(settings.build ?? ""), product: button.dataset.product || "" });
        const response = await fetch(settings.route + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
        if (response.ok) answer = await response.json();
      } catch {
        answer = { found: false };
      }
      if (!answer.found || !Array.isArray(answer.choices) || !answer.choices.length) {
        status.replaceChildren(d.createTextNode(words.none || ""));
        return;
      }
      const note = d.createElement("span");
      note.textContent = answer.exact ? words.exact || "" : words.reference || "";
      const pick = (board) => {
        let placed = 0;
        for (const choice of answer.choices) if (store.add({ entry: answer.entry, choice }, { board })) placed++;
        const name = board === 1 ? "B" : "A";
        const fmt = (key) => String(words[key] || "").replace(/%(?:1\$)?s/u, name);
        status.replaceChildren(d.createTextNode(placed ? fmt(answer.exact ? "added" : "addedReference") : words.full || ""));
        if (placed && settings.board) {
          const view = d.createElement("a");
          view.className = "s-link";
          view.href = settings.board;
          view.textContent = words.view || "";
          status.append(" ", view);
          view.focus();
        }
      };
      const row = d.createElement("span");
      row.className = "sh-board-to";
      for (const board of [0, 1]) {
        const target = d.createElement("button");
        target.type = "button";
        target.className = "s-link";
        target.textContent = String(words.to || "%s").replace(/%(?:1\$)?s/u, board ? "B" : "A");
        target.addEventListener("click", () => pick(board));
        row.append(target);
      }
      status.replaceChildren(note, " ", row);
      row.querySelector("button")?.focus();
    });
  }
})();
