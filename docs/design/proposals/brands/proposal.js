/* The proposal filters the fixed review directory. In WordPress the index supplies results. */
(() => {
  "use strict";
  const root = document.querySelector(".makers");
  const find = (selector) => root.querySelector(selector);
  const rows = [...find("#maker-list").children];
  const initial = find("[data-preview]");
  const stage = find(".makers-stage");
  const frame = find(".makers-frame");
  const feature = find(".makers-feature");
  const sizes = frame.querySelector("img").sizes;
  const steps = find(".makers-step");
  const views = find(".makers-views");
  const input = find("#maker-query");
  const erase = find(".makers-search button");
  const toggle = find(".makers-filter");
  const options = find(".makers-options");
  const boxes = [...options.querySelectorAll("input")];
  const chips = find(".makers-chips");
  const clear = find('[value="clear"]');
  const empty = find(".makers-empty");
  const status = find(".makers-status");
  const languages = [...document.querySelectorAll("footer a[hreflang]")];
  const mobile = matchMedia("(max-width: 760px)");
  const fold = (s) => s.normalize("NFD").toLowerCase().replace(/[^\p{L}\p{N}]/gu, "");
  const name = (row) => row.querySelector(".makers-name").textContent;
  let visible = [];
  let active = initial;
  let hover;
  let pending;
  let typing = false;

  // A missing file never strands a link, leaves a broken logo or changes a card’s size.
  function missing(image) {
    if (image.matches(".makers-mark")) {
      image.nextElementSibling.classList.remove("ad-sr");
      image.remove();
    } else if (image.closest(".makers-frame, .makers-shot")) {
      image.hidden = true;
      if (!image.nextElementSibling) image.after(find("#maker-pending").content.cloneNode(true));
    }
  }
  root.addEventListener("error", (e) => { if (e.target instanceof HTMLImageElement) missing(e.target); }, true);
  for (const img of root.querySelectorAll("img")) if (img.complete && !img.naturalWidth) missing(img);

  // Commit photo, caption, wordmark and link together, even after rapid pointer movement.
  function preview(row, announce = false) {
    clearTimeout(hover);
    if (!row || row === active || stage.hidden) return;
    active.removeAttribute("data-preview");
    active = row;
    row.setAttribute("data-preview", "");
    const image = row.querySelector(".makers-shot img").cloneNode();
    image.hidden = false;
    image.sizes = sizes;
    image.loading = "eager";
    pending = image;
    const credit = row.querySelector("template").content.firstElementChild.cloneNode(true);
    function show() {
      if (pending !== image) return;
      const previous = frame.lastElementChild;
      if (previous instanceof HTMLImageElement && image.naturalWidth &&
          !matchMedia("(prefers-reduced-motion: reduce)").matches) {
        previous.alt = "";
        frame.replaceChildren(previous, image);
        const discard = () => previous.remove();
        image.addEventListener("animationend", discard, { once: true });
        image.addEventListener("animationcancel", discard, { once: true });
      } else {
        frame.replaceChildren(image);
      }
      feature.setAttribute("href", row.querySelector("a").getAttribute("href"));
      feature.querySelector(".makers-credit").replaceWith(credit);
      if (announce) find(".makers-stage [role=status]").textContent =
        name(row) + " · " + credit.querySelector(".makers-work").textContent;
    }
    image.decode().then(show, () => {
      if (pending !== image) return;
      show();
      missing(image);
    });
  }

  function step(direction) {
    const n = visible.length;
    if (n > 1) preview(visible[(visible.indexOf(active) + direction + n) % n], true);
  }
  for (const button of steps.children) button.onclick = () => step(Number(button.value));
  stage.addEventListener("keydown", (e) => {
    if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
      e.preventDefault();
      step(e.key === "ArrowRight" ? 1 : -1);
    }
  });
  let start;
  frame.addEventListener("pointerdown", (e) => {
    if (e.isPrimary && e.pointerType === "touch") start = e.clientX;
  });
  frame.addEventListener("pointercancel", () => { start = undefined; });
  frame.addEventListener("pointerup", (e) => {
    if (start !== undefined && Math.abs(e.clientX - start) > 40) {
      step(e.clientX < start ? 1 : -1);
      // A horizontal swipe must not also open the maker.
      const suppress = (click) => click.preventDefault();
      frame.addEventListener("click", suppress, { once: true });
      setTimeout(() => frame.removeEventListener("click", suppress), 350);
    }
    start = undefined;
  });
  for (const row of rows) {
    const link = row.querySelector("a");
    if (!link) continue;
    link.addEventListener("pointerenter", (e) => {
      if (!mobile.matches && e.pointerType === "mouse" && !stage.hidden) {
        clearTimeout(hover);
        hover = setTimeout(() => preview(row), 110);
      }
    });
    link.addEventListener("pointerleave", () => clearTimeout(hover));
    link.addEventListener("focus", () => { if (!mobile.matches) preview(row); });
  }

  // Local fragment state keeps filters out of canonical URLs. Both language links
  // use the same category IDs. A typing burst takes a single history entry.
  function state() {
    const params = new URLSearchParams();
    if (root.dataset.view === "gallery") params.set("view", "gallery");
    if (input.value) params.set("q", input.value);
    for (const box of boxes) if (box.checked) params.append("category", box.value);
    return params.size ? "#" + params : "";
  }
  function update(mode = "push") {
    clearTimeout(hover);
    const gallery = root.dataset.view === "gallery";
    for (const button of views.children) button.setAttribute("aria-pressed", button.value === root.dataset.view);
    const query = fold(input.value);
    erase.hidden = !input.value;
    input.parentElement.classList.toggle("has-text", !erase.hidden);
    const picked = boxes.filter((box) => box.checked);
    let last = "";
    let count = 0;
    for (const row of rows) {
      const match = !picked.length || picked.some((box) => row.dataset.kinds.split(" ").includes(box.value));
      row.hidden = !match || !fold(name(row)).includes(query);
      if (row.hidden) continue;
      const letter = name(row)[0];
      row.querySelector(".makers-letter").textContent = last === letter ? "" : letter;
      last = letter;
      count++;
    }
    visible = rows.filter((row) => !row.hidden && row.querySelector("a"));
    stage.hidden = gallery || !visible.length;
    steps.hidden = visible.length < 2;
    if (!visible.includes(active) || (!query && !picked.length && mode === "restore")) {
      preview(visible.includes(initial) ? initial : visible[0]);
    }
    // Announce matches while filtering, leaving the directory heading and initial status clear.
    status.textContent = query || picked.length ? count + (count === 1 ? " brand" : " brands") : "";
    empty.hidden = count > 0;
    clear.disabled = !picked.length;
    toggle.querySelector("span").hidden = !picked.length;
    toggle.querySelector("span").textContent = picked.length;
    for (const old of chips.querySelectorAll("button")) old.remove();
    chips.hidden = !picked.length;
    for (const box of picked) {
      const chip = chips.querySelector("template").content.firstElementChild.cloneNode(true);
      chip.querySelector("span").textContent = box.nextElementSibling.textContent;
      chip.setAttribute("aria-label", clear.textContent + " · " + chip.textContent);
      chip.onclick = () => { box.checked = false; update(); toggle.focus({ preventScroll: true }); };
      chips.append(chip);
    }
    if (!options.hidden) popover(true);
    const hash = state();
    for (const link of languages) link.hash = hash;
    if (mode !== "restore" && location.hash !== hash) {
      const method = mode === "type" && typing ? "replaceState" : "pushState";
      history[method](null, "", location.pathname + location.search + hash);
    }
    typing = mode === "type";
  }

  function popover(open, focus = false) {
    toggle.setAttribute("aria-expanded", open);
    options.hidden = !open;
    if (open) {
      options.style.removeProperty("max-height");
      const rect = toggle.getBoundingClientRect();
      const above = rect.top - document.querySelector(".header").offsetHeight;
      const below = window.innerHeight - rect.bottom;
      const up = below < options.offsetHeight + 16 && above > below;
      options.classList.toggle("above", up);
      options.style.maxHeight = Math.min(430, (up ? above : below) - 16) + "px";
    } else {
      options.style.removeProperty("max-height");
      if (focus) toggle.focus();
    }
  }
  toggle.onclick = () => popover(options.hidden);
  find('[value="done"]').onclick = () => popover(false, true);
  options.onchange = () => update();
  clear.onclick = () => {
    for (const box of boxes) box.checked = false;
    update();
    find('[value="done"]').focus();
  };
  function dismiss(e) {
    if (!options.hidden && !options.contains(e.target) && !toggle.contains(e.target)) popover(false);
  }
  document.addEventListener("pointerdown", dismiss);
  document.addEventListener("focusin", dismiss);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !options.hidden) popover(false, true);
  });
  function reposition() { if (!options.hidden) popover(true); }
  window.addEventListener("resize", reposition);
  window.addEventListener("scroll", reposition, { passive: true });

  erase.onclick = () => { input.value = ""; update(); input.focus(); };
  input.oninput = () => update("type");
  input.onblur = () => { typing = false; };
  find(".makers-empty button").onclick = () => {
    for (const box of boxes) box.checked = false;
    erase.click();
  };
  root.addEventListener("keydown", (e) => {
    const from = e.target.closest("li");
    if (e.target !== input && !from) return;
    if (e.key === "Escape") {
      e.preventDefault();
      erase.click();
    } else if (e.key === "Enter" && e.target === input && !e.isComposing) {
      if (input.value.trim()) visible[0]?.querySelector("a").click();
    } else if (visible.length && ["ArrowUp", "ArrowDown"].includes(e.key)) {
      e.preventDefault();
      const i = from ? visible.indexOf(from) : e.key === "ArrowUp" ? visible.length : -1;
      const next = visible[i + (e.key === "ArrowUp" ? -1 : 1)];
      (next ? next.querySelector("a") : input).focus();
    }
  });
  for (const button of views.children) {
    button.onclick = () => { root.dataset.view = button.value; update(); };
  }

  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    root.dataset.view = params.get("view") === "gallery" ? "gallery" : "index";
    input.value = (params.get("q") || "").slice(0, input.maxLength);
    for (const box of boxes) box.checked = params.getAll("category").includes(box.value);
    popover(false);
    update("restore");
  }
  window.addEventListener("popstate", restore);
  views.hidden = find(".makers-tools").hidden = false;
  restore();
})();
