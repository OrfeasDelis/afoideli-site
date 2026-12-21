/*
 * Afoi Deli theme: parquet-collection.js, loaded on the parquet collection family's pages only, after the theme's own
 * scripts (inc/family.php). The page is complete without it: every shade, format, grade and code is in the HTML the
 * server sends (views/parquet-collection.php).
 *
 * The script of the approved proposal of pull request #105 (docs/design/proposals/parquet-collection/proposal.js),
 * carried into the theme (D-190): the opener's photographs and their viewer; the choice of shade, format and grade over
 * the rows of the table the server printed (a shade offers the formats it has a code in, a format the grades it has one
 * in), the chosen row alone with its status line, the pairs the shade lacks; the choice in the page's address; the
 * saved list (AFD.saved.toggle) and the request band (AFD.enquiry.prefill) for a shade's sample, an article, a pair and
 * a file. The prototype's own search, saved list and preview are the frame's. It reads only what the server sent; every
 * word it writes is read from the page. Plain script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const page = d.querySelector(".study.pc");
  if (page === null) return;

  const one = (selector, root = page) => (root === null ? null : root.querySelector(selector));
  const all = (selector, root = page) => (root === null ? [] : Array.from(root.querySelectorAll(selector)));
  const plain = (node) => (node == null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const modified = (event) => event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
  const site = () => w.AFD || {};
  const main = page.closest("main");
  const brand = main?.dataset.brand || "";
  const collection = main?.dataset.id || "";
  const name = page.dataset.name || plain(one("h1"));
  const path = page.dataset.path || w.location.pathname;
  const title = [brand, name].filter(Boolean).join(" ");

  // ---------------------------------------------------------------------------------------- the opener's photographs

  const opening = one(".s-gallery");
  const slides = all("figure", opening);
  const full = one("#s-full");
  let current = 0;
  if (opening !== null && slides.length > 0) {
    const many = slides.length > 1;
    if (many) opening.classList.add("is-on");
    const show = (n) => {
      current = (n + slides.length) % slides.length;
      slides.forEach((figure, i) => {
        if (many) figure.hidden = i !== current;
        if (i === current) {
          const img = one("img", figure);
          if (img !== null) img.loading = "eager";
        }
      });
      const here = slides[current];
      const picture = one("img", here);
      if (full !== null && full.open && picture !== null) {
        const big = one(":scope > img", full);
        if (big !== null) {
          big.src = one(".s-view", here)?.getAttribute("href") || picture.currentSrc || picture.src;
          big.alt = picture.alt;
        }
        const line = one(".s-line", full);
        if (line !== null) line.textContent = plain(one(".s-line", here)) || picture.alt;
      }
      for (const index of all(".s-index", d.body)) index.textContent = String(current + 1);
      const live = one(".s-live", opening);
      if (live !== null && many) live.textContent = plain(one(".s-line", here));
    };
    show(0);
    for (const box of [full, opening]) {
      if (box === null) continue;
      let x = 0;
      let y = 0;
      let swiped = false;
      box.addEventListener("touchstart", (event) => {
        x = event.touches[0].clientX;
        y = event.touches[0].clientY;
        swiped = false;
      }, { passive: true });
      box.addEventListener("touchend", (event) => {
        const dx = x - event.changedTouches[0].clientX;
        swiped = many && Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(y - event.changedTouches[0].clientY);
        if (swiped) show(current + (dx > 0 ? 1 : -1));
      }, { passive: true });
      box.addEventListener("click", (event) => {
        const step = event.target.closest("[data-step]");
        const view = event.target.closest(".s-view");
        if (step !== null) {
          show(current + Number(step.dataset.step));
          if (box === opening) one(`[data-step="${step.dataset.step}"]`, slides[current])?.focus({ preventScroll: true });
        } else if (view !== null && view.localName === "a" && !swiped && full !== null && typeof full.showModal === "function") {
          if (modified(event)) return;
          event.preventDefault();
          full.showModal();
          show(current);
        }
        swiped = false;
      });
      box.addEventListener("keydown", (event) => {
        if (!many || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
        event.preventDefault();
        const origin = event.target.closest("[data-step]");
        show(current + (event.key === "ArrowRight" ? 1 : -1));
        if (box === opening) one(origin ? `[data-step="${origin.dataset.step}"]` : ".s-view", slides[current])?.focus({ preventScroll: true });
      });
    }
    if (full !== null) {
      full.addEventListener("close", () => one(".s-view", slides[current])?.focus({ preventScroll: true }));
      one("[data-close]", full)?.addEventListener("click", () => full.close());
      full.addEventListener("click", (event) => {
        const rect = full.getBoundingClientRect();
        if (event.target === full && (event.clientX > rect.right || event.clientX < rect.left || event.clientY > rect.bottom || event.clientY < rect.top)) full.close();
      });
    }
  }

  // ---------------------------------------------------------------------------------------- the request band

  /** Opens the request band with one attachment: what the link names, by its address. */
  function ask(link, label) {
    const request = { type: link.dataset.type || "info", focus: true };
    const url = new URL(link.href, w.location.href);
    request.context = [{ id: "choice:" + collection + url.search, label: title + " · " + label, href: path + url.search }];
    site().enquiry?.prefill(request);
    if (w.location.hash !== "#enquiry") w.history.pushState(null, "", "#enquiry");
    d.getElementById("enquiry")?.scrollIntoView();
  }

  page.addEventListener("click", (event) => {
    const link = event.target.closest("a[data-request]");
    if (link === null || modified(event) || typeof site().enquiry?.prefill !== "function") return;
    event.preventDefault();
    const kind = link.dataset.request;
    if (kind === "sample") ask(link, plain(one(".wood-name")));
    else if (kind === "file") ask(link, link.dataset.label || plain(link));
    else if (kind === "pair") ask(link, plain(link.closest("li")?.querySelector("span")));
    else if (kind === "article") ask(link, chosenLine);
  });

  // ---------------------------------------------------------------------------------------- the choice

  const shades = one(".wood-shades");
  const options = one(".wood-options");
  const tech = one(".wood-tech");
  let chosenLine = "";
  if (shades === null) return;

  const rows = all("tbody tr", tech);
  const formats = all('.wood-formats input[name="fmt"]', options);
  const grades = all('.wood-grades input[name="grd"]', options);
  const scenes = all(".wood-scenes figure", shades);
  const gaps = all(".wood-gaps li", tech);
  const help = one(".wood-help", tech);
  const sample = one('a[data-request="sample"]', shades);
  const copy = one(".wood-copy", shades);
  const heading = one(".wood-name", shades);
  const status = one('[role="status"]', tech);
  const save = one('[data-action="save"]', tech);
  const article = one('a[data-request="article"]', tech);
  const actions = one(".wood-actions", tech);

  const query = (pairs) => "?" + new URLSearchParams(pairs).toString();

  /** Chooses the first input of a group that is offered; keeps the checked one when it still is. */
  function resolve(inputs, field, candidates) {
    for (const input of inputs) {
      input.disabled = !candidates.some((row) => row.dataset[field] === input.value);
      if (field === "format") input.closest("label").hidden = input.disabled;
    }
    const chosen = inputs.find((input) => input.checked && !input.disabled) || inputs.find((input) => !input.disabled);
    if (!chosen) return [];
    chosen.checked = true;
    return candidates.filter((row) => row.dataset[field] === chosen.value);
  }

  function update(remember) {
    const tone = one('input[name="col"]:checked', shades)?.value;
    const figure = scenes.find((el) => el.dataset.tone === tone);
    if (!figure) return;
    const shade = plain(one("figcaption", figure));
    for (const scene of scenes) scene.hidden = scene !== figure;
    const strip = one(".wood-board img", figure);
    if (copy !== null) {
      const img = one("img", copy);
      if (strip && img && img.getAttribute("src") !== strip.getAttribute("src")) {
        img.src = strip.getAttribute("src");
        img.alt = strip.alt;
      }
    }
    if (heading !== null && heading.textContent !== shade) heading.textContent = shade;
    if (sample !== null) sample.href = path + query({ col: tone }) + "#enquiry";

    const matching = rows.filter((row) => row.dataset.tone === tone);
    const formatRows = grades.length > 0 || formats.length > 0 ? resolve(formats, "format", matching) : matching;
    const graded = grades.length > 0 ? resolve(grades, "grade", formatRows) : formatRows;
    const active = graded[0] || null;
    for (const row of rows) {
      row.hidden = row !== active;
      if (row === active) row.setAttribute("aria-current", "true");
      else row.removeAttribute("aria-current");
    }
    const shown = gaps.filter((gap) => gap.dataset.limited === tone);
    for (const gap of gaps) gap.hidden = gap.dataset.limited !== tone;
    if (help !== null) help.hidden = shown.length === 0;

    if (actions !== null) actions.hidden = active === null;
    if (active === null) {
      if (status !== null) status.textContent = "";
      chosenLine = "";
      return;
    }
    const [code, colour, format, grade] = Array.from(active.cells).map((cell) => plain(cell));
    chosenLine = [colour, format, grade, code].filter(Boolean).join(" · ");
    if (status !== null) status.textContent = name + " · " + chosenLine;
    const pairs = { col: tone, fmt: active.dataset.format, grd: active.dataset.grade };
    const href = path + query(pairs);
    if (article !== null) article.href = href + "#enquiry";
    if (save !== null) {
      const item = { id: collection + "-" + [tone, pairs.fmt, pairs.grd].join("-"), kind: "selection", brand, name: name + " " + code, sel: chosenLine, href };
      if (strip) item.image = strip.getAttribute("src");
      site().saved?.toggle(save, { variant: "secondary", item, swatches: strip ? [{ src: strip.getAttribute("src"), name: colour }] : [] });
    }
    if (remember) w.history.replaceState(null, "", href + w.location.hash);
  }

  update(false);
  one(".wood-table", tech)?.removeAttribute("tabindex");
  for (const part of [shades, options, tech]) part?.classList.add("is-wood-ready");
  shades.addEventListener("change", () => update(true));
  options?.addEventListener("change", () => update(true));
})();
