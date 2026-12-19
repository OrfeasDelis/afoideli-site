/* The gallery follows the approved collection interaction. */
(() => {
  "use strict";
  const page = document.querySelector("main.fc");
  if (!page) return;
  page.classList.add("ic-ready");
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const ordinary = e => !e.button && !e.ctrlKey && !e.shiftKey && !e.altKey && !e.metaKey;
  const site = window.AFD;
  const pending = one(".ic-intro").dataset.pending;
  if (site?.saved?.store) {
    for (const button of all('[data-afd="SaveToggle"]')) button.hidden = false;
  }

  function watchImage(img) {
    const frame = img.parentElement;
    const message = document.createElement("span");
    message.className = "ad-media__msg";
    if (frame.matches(".ic-chip")) message.classList.add("ad-sr");
    message.textContent = pending;
    const update = () => {
      const failed = img.complete && !img.naturalWidth;
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
    };
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".ic-intro img, .fc-section img")) watchImage(img);

  if (one(".ic-gallery")) {
    // The gallery is a native horizontal scroll area with matching captions.
    const gallery = one(".ic-gallery");
    const track = one(".ic-track");
    const photos = all(".ic-photo");
    const captions = all("[data-caption]");
    const viewer = one(".ic-viewer");
    const plate = one(".ic-full");
    let slide = 0;
    function show(index, move = true) {
      slide = (index + photos.length) % photos.length;
      if (move) track.scrollLeft = track.clientWidth * slide;
      photos.forEach((photo, i) => {
        photo.tabIndex = i === slide ? 0 : -1;
        captions[i].hidden = i !== slide;
      });
      const text = captions[slide].textContent;
      one("[data-subject]").textContent = text;
      for (const status of all(".ic-steps [role=status]")) {
        status.textContent = [slide + 1, photos.length].map(n => String(n).padStart(2, "0")).join(" / ");
        status.setAttribute("aria-label", text + " · " + status.textContent);
      }
      if (viewer.open) {
        const img = one("img", photos[slide]).cloneNode();
        img.loading = "eager";
        img.hidden = false;
        plate.replaceChildren(img);
        watchImage(img);
      }
    }
    for (const steps of all(".ic-steps")) steps.hidden = photos.length < 2;
    for (const step of all("[data-step]")) step.addEventListener("click", () => show(slide + Number(step.dataset.step)));
    track.addEventListener("scroll", () => {
      const i = Math.round(track.scrollLeft / track.clientWidth);
      if (slide !== i && !viewer.open) show(i, false);
    }, { passive: true });
    gallery.addEventListener("keydown", event => {
      if (event.ctrlKey || event.metaKey || event.altKey || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
      event.preventDefault();
      show(slide + (event.key === "ArrowRight" ? 1 : -1));
      if (track.contains(event.target)) photos[slide].focus({ preventScroll: true });
      if (event.target.closest("[data-caption]")) one(".ic-steps button").focus({ preventScroll: true });
    });
    if (typeof viewer.showModal === "function") {
      photos.forEach((photo, i) => {
        photo.setAttribute("aria-haspopup", "dialog");
        photo.addEventListener("click", event => {
          if (!ordinary(event)) return;
          event.preventDefault();
          viewer.showModal();
          show(i);
        });
      });
      one("[data-close]").addEventListener("click", () => viewer.close());
      viewer.addEventListener("click", event => {
        if (event.target !== viewer) return;
        const r = viewer.getBoundingClientRect();
        if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) viewer.close();
      });
      viewer.addEventListener("close", () => {
        plate.replaceChildren();
        photos[slide].focus({ preventScroll: true });
      });
    }
    show(0);
    new ResizeObserver(() => { track.scrollLeft = slide * track.clientWidth; }).observe(track);
  }

  // Only the two multi-product shapes need filters and batching.
  const grid = one(".ic-grid");
  if (grid) {
    const pieces = all(".ic-piece", grid);
    const filters = all("[data-filter]");
    const reset = one("[data-reset]");
    const more = one("[data-all]");
    const batch = 8;
    let visible = [];
    let current;

    // Span one row for details. Keep controls, article links and saves in
    // their natural order, and return the sheet to the card when closed.
    function position() {
      if (!current) return;
      const cols = getComputedStyle(grid).gridTemplateColumns.split(" ").length;
      const row = Math.floor(visible.indexOf(current.piece) / cols);
      const last = visible[Math.min(visible.length, (row + 1) * cols) - 1];
      if (last && last.nextElementSibling !== current.panel) last.after(current.panel);
    }
    function close(refocus = false) {
      if (!current) return;
      const { piece, panel, toggle } = current;
      current = null;
      panel.hidden = true;
      piece.append(panel);
      toggle.setAttribute("aria-expanded", "false");
      if (refocus) toggle.focus();
    }
    for (const piece of pieces) {
      const toggle = one("[data-show]", piece);
      const panel = one(".fc-panel", piece);
      const hide = one("[data-hide]", panel);
      panel.hidden = true;
      toggle.hidden = hide.hidden = false;
      toggle.addEventListener("click", () => {
        const closing = current?.piece === piece;
        close();
        if (closing) return;
        current = { toggle, panel, piece };
        toggle.setAttribute("aria-expanded", "true");
        position();
        panel.hidden = false;
        hide.focus({ preventScroll: true });
        panel.scrollIntoView({ block: "nearest" });
      });
      hide.addEventListener("click", () => close(true));
    }
    grid.addEventListener("keydown", event => {
      if (current && !event.defaultPrevented && event.key === "Escape") {
        event.preventDefault();
        close(true);
      }
    });
    new ResizeObserver(position).observe(grid);

    const choice = input => input.type === "checkbox" && !input.checked ? "" : input.value;
    const matches = (piece, field, value = choice(field)) =>
      !value || (piece.dataset[field.dataset.filter] || "").split(" ").includes(value);
    function render(expand = false) {
      close();
      const found = pieces.filter(piece => filters.every(field => matches(piece, field)));
      visible = found.slice(0, expand ? found.length : batch);
      for (const piece of pieces) piece.hidden = !visible.includes(piece);
      // Count distinct models for the other active criterion. An unknown
      // material remains visible in All, never in a named material choice.
      for (const field of filters) {
        const available = pieces.filter(p => filters.every(f => f === field || matches(p, f)));
        const count = value => available.filter(p => matches(p, field, value)).length;
        if (field.type === "checkbox") {
          const n = count(field.value);
          one("[data-custom-count]").textContent = n;
          field.disabled = !n && !field.checked;
        } else {
          for (const option of all("option[data-label]", field)) {
            const n = count(option.value);
            option.textContent = option.dataset.label + " (" + n + ")";
            option.disabled = !n && !option.selected;
          }
        }
      }
      reset.hidden = !filters.some(choice);
      more.parentElement.hidden = visible.length === found.length;
      one("span", more).textContent = "(" + found.length + ")";
      one("[data-found]").textContent = found.length;
      one("[data-results]").textContent = one("#range-title").textContent + " · " + visible.length + " / " + found.length;
    }
    more.addEventListener("click", () => {
      render(true);
      const next = visible[batch];
      if (!next) return;
      one("h3 a", next).focus({ preventScroll: true });
      next.scrollIntoView({ block: "start" });
    });
    for (const field of filters) field.addEventListener("change", () => render());
    reset.addEventListener("click", () => {
      for (const field of filters) {
        if (field.type === "checkbox") field.checked = false;
        else field.value = "";
      }
      render();
      filters[0].focus();
    });
    one(".fc-filters").hidden = false;
    render();
  }

  // A system is one collection. Preserve every sheet line, even when two
  // lines have the same article but a different basin or fitting.
  const street = one(".street-table");
  if (street) {
    const type = one("[data-street-type]");
    const fit = one("[data-street-fit]");
    const clear = one("[data-street-clear]");
    const total = all("tr[data-fit]").length;
    const groups = all(".street-type");
    function narrow() {
      let n = 0;
      for (const group of groups) {
        const same = !type.value || type.value === group.dataset.basin;
        let count = 0;
        for (const row of all("tr[data-fit]", group)) {
          row.hidden = !same || !!(fit.value && row.dataset.fit !== fit.value);
          if (!row.hidden) count++;
        }
        group.hidden = !count;
        group.open = count > 0 && n === 0;
        one("[data-street-count]", group).textContent = count;
        n += count;
      }
      clear.hidden = !type.value && !fit.value;
      one("[data-street-total]").textContent = n + " / " + total;
      one("[data-found]").textContent = n;
    }
    type.addEventListener("change", narrow);
    fit.addEventListener("change", narrow);
    clear.addEventListener("click", () => {
      type.value = fit.value = "";
      narrow();
      type.focus();
    });
    one(".street-filters").hidden = false;
    narrow();
    const status = one("[data-copied]");
    for (const button of all("[data-street-copy]")) {
      button.hidden = false;
      button.addEventListener("click", async () => {
        const ref = button.dataset.streetCopy;
        const row = button.closest(".street-article");
        row.append(status);
        try {
          await navigator.clipboard.writeText(ref);
          status.textContent = "✓ " + status.dataset.done;
        } catch {
          status.textContent = status.dataset.fail + " · " + ref;
          const range = document.createRange();
          range.selectNodeContents(status);
          range.setStart(status.firstChild, status.textContent.length - ref.length);
          window.getSelection().removeAllRanges();
          window.getSelection().addRange(range);
        }
      });
    }
  }

  // A deliberate enquiry adds the precise object or document, without
  // replacing text already entered. Sending stays with the shared form.
  for (const link of all("[data-ask]")) link.addEventListener("click", event => {
    if (!ordinary(event)) return;
    const panel = link.closest(".fc-panel");
    const piece = panel ? document.getElementById(panel.id.slice("panel-".length))
      : link.closest(".ic-piece") || link.closest(".fc-unit")?.querySelector(".ic-piece");
    const item = piece && one(".ad-card__name a", piece);
    const context = item ? [{
      id: "choice:" + piece.id, label: panel ? item.textContent : one("#collection-title").textContent, href: item.pathname.replace(/\/$/, "")
    }] : [];
    site?.enquiry?.prefill({ type: "info", context, focus: true });
    const field = one('#enquiry textarea[name="message"]');
    if (!link.dataset.ask || !field) return;
    const maker = one(".ic-story .type-brand-label a").textContent;
    const collection = one("#collection-title").textContent;
    const parts = link.dataset.ask.split(" · ");
    const line = [...new Set([maker, collection, ...parts])].join(" · ");
    if (field.value.split("\n").includes(line)) return;
    field.value = field.value ? field.value + "\n" + line : line;
    field.dispatchEvent(new Event("input", { bubbles: true }));
  });
})();
