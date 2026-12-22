/*
 * Afoi Deli theme: kitchen-collection.js, loaded on the kitchen collection family's pages only, after the theme's own
 * scripts (inc/kitchen-collection.php, through the shared base). The page is complete without it: every composition of
 * the page with its legend and its appointment link, every door with the compositions it is shown in,
 * the finishes, the cabinets and the files are in the HTML the server sends (views/kitchen-collection.php).
 *
 * The approved proposal's behaviour (docs/design/proposals/kitchen-collection/proposal.js) on the template's markup, with
 * the theme's own services in place of the prototype's review state:
 *   - the photographs: one at a time, arrows, swipe, keys, the position read aloud, the full-frame viewer;
 *   - the compositions by layout: one radio group of native radios (arrow keys), «All», a polite count; a door's
 *     «See the compositions» adds that door to the group for the time it is chosen and moves focus to it; the choice
 *     stands in the address (?layout=, ?door=) and in the language links (D-217);
 *   - «Book a visit»: the band's type «showroom» with the composition's own page attached (AFD.enquiry.prefill); a
 *     file's request: the band's type «info» with the file (?doc=);
 *   - the «+» is the theme's SaveToggle, shown once the saved list can be used.
 * It reads only what the server sent; every word it writes is read from the page. Plain script, no library. Nothing
 * throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector("main.kc");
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
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".s-view img, .po-frame img, .po-detail img")) guard(img);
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

  // ---------------------------------------------------------------------------------------------- requests

  /** The address an attached item names: a path of the site, without its final slash, with its query. */
  const itemPath = (href) => {
    const url = new URL(href, w.location.href);
    return url.pathname.replace(/\/$/u, "") + url.search;
  };
  function enquire(type, item) {
    if (!site().enquiry?.prefill) return false;
    site().enquiry.prefill({ type, context: [{ id: "choice:" + item.href, label: item.label, href: item.href }], focus: true });
    if (w.location.hash !== "#enquiry") w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
    d.getElementById("enquiry")?.scrollIntoView();
    return true;
  }
  // A composition's appointment: its own page is the item (a plain link to the band without script).
  for (const link of all('a[data-action="appointment"]')) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e) || !link.dataset.href) return;
      if (enquire("showroom", { href: link.dataset.href, label: link.dataset.label || "" })) e.preventDefault();
    });
  }
  // A file's request: the page with the file's key.
  for (const link of all('a[data-action="enquire"]')) {
    link.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      if (enquire(link.dataset.type || "info", { href: itemPath(link.href), label: link.dataset.label || "" })) e.preventDefault();
    });
  }

  // ---------------------------------------------------------------------------------------------- the photographs

  const gallery = one(".s-gallery");
  const slides = all(".s-gallery figure");
  const full = one("#s-full");
  if (gallery !== null && slides.length > 0 && one(".s-view[href]", gallery) !== null) {
    let current = 0;
    const live = one(".s-live", gallery);
    const big = full ? one(":scope > img", full) : null;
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
      if (full && full.open && big) {
        const link = one(".s-view", shown);
        const img = one("img", shown);
        big.src = (link && link.getAttribute("href")) || (img && img.src) || "";
        big.alt = (img && img.alt) || "";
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
        if (big) big.removeAttribute("src");
        one(".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    show(0, false);
  }

  // ---------------------------------------------------------------------------------------------- the compositions

  const section = one(".po-range");
  const group = one(".po-layout", section);
  if (section !== null && group !== null) {
    const rooms = one(".po-rooms", section);
    const status = one(".po-status", section);
    const choices = all("input", group);
    const layouts = choices.filter((choice) => !choice.parentElement.hasAttribute("data-door"));
    const cards = all(".po-room", rooms);
    const materials = one(".po-materials");
    const filter = (choice, announce = true) => {
      const key = choice.value;
      // A door's choice stays in the group only while it is chosen; a layout's choice clears it.
      for (const item of choices) item.parentElement.hidden = !layouts.includes(item) && item !== choice;
      const colours = key.startsWith("door:") ? new Set((choice.dataset.colours || "").split(" ").filter(Boolean)) : null;
      let count = 0;
      for (const room of cards) {
        const match = colours !== null
          ? (room.dataset.colours || "").split(" ").some((id) => colours.has(id))
          : key === "all" || room.dataset.layout === key;
        room.hidden = !match;
        if (match) count++;
      }
      rooms.classList.toggle("po-single", count === 1);
      // The chosen layout is named over the cards: a card repeats it only among others.
      rooms.classList.toggle("po-by-layout", colours === null && key !== "all");
      if (status && announce) status.textContent = text(choice.nextElementSibling) + ", " + count + " " + (count === 1 ? status.dataset.one : status.dataset.more);
    };
    const opening = choices.find((item) => item.checked) || choices[0];
    /** The choice in the page's address and in the language links; the opening one needs no words there. */
    const write = (choice) => {
      const door = choice.value.startsWith("door:");
      const links = Array.from(d.querySelectorAll(".fh-lang"));
      for (const node of [w.location, ...links]) {
        const url = new URL(node.href);
        url.searchParams.delete("layout");
        url.searchParams.delete("door");
        if (choice !== opening) url.searchParams.set(door ? "door" : "layout", door ? choice.value.slice(5) : choice.value);
        if (node === w.location) w.history.replaceState(w.history.state, "", url);
        else node.href = url.toString();
      }
    };
    const pick = (choice) => {
      choice.checked = true;
      filter(choice);
      write(choice);
    };
    group.addEventListener("change", (e) => {
      if (e.target instanceof HTMLInputElement) pick(e.target);
    });
    group.hidden = false;
    materials?.classList.add("po-filtering");
    const asked = new URLSearchParams(w.location.search);
    const wanted = asked.has("door") ? "door:" + asked.get("door") : asked.get("layout");
    const first = choices.find((item) => item.value === wanted) || opening;
    first.checked = true;
    filter(first, false);
    write(first);
    for (const button of all(".po-door [data-door-filter]", materials || page)) {
      const choice = choices.find((item) => item.value === button.dataset.doorFilter);
      if (!choice) continue;
      button.hidden = false;
      button.addEventListener("click", () => {
        pick(choice);
        section.scrollIntoView({ block: "start" });
        choice.focus({ preventScroll: true });
      });
    }
    // A link to a composition (#scavolini-poetica-5) shows it, whatever the layout chosen.
    const reveal = () => {
      const target = w.location.hash.length > 1 ? d.getElementById(decodeURIComponent(w.location.hash.slice(1))) : null;
      if (target === null || !target.classList.contains("po-room") || !target.hidden) return;
      const everything = choices.find((item) => item.value === "all");
      if (everything) {
        pick(everything);
        target.scrollIntoView({ block: "start" });
      }
    };
    w.addEventListener("hashchange", reveal);
    reveal();
  }
})();
