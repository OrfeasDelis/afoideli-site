/* The product sheet. Reading the page needs no script: every option, code, fact and file is in the HTML.
   This adds the choosing: one chosen article that the selection line, the sample, the view, the address, the
   language links, the shortlist and the enquiry band all carry. It reads everything from the page's own markup,
   so the same file draws every product sheet. */
(() => {
  "use strict";
  const page = document.querySelector("main.ps");
  const sheet = page && page.querySelector(".ps-sheet");
  if (!sheet) return;
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const site = window.AFD;
  const data = sheet.dataset;
  const reduced = window.matchMedia("(prefers-reduced-motion: reduce)");

  const radios = all('input[name="fin"]');
  const line = one(".ps-line");
  const lineWords = one(".ps-line-words");
  const lineCode = one(".ps-line-code");
  const track = one(".ps-track");
  const photos = all(".ps-photo");
  const counter = one(".ps-arrows [role=status]");
  const swatchLink = one(".ps-swatch");
  const swatchImg = swatchLink && one("img", swatchLink);
  const noteName = one(".ps-note-name");
  const noteShows = one(".ps-shows");
  const ask = one(".ps-ask");
  const save = one(".ps-save");
  const captions = all(".ps-caption[data-photo]");
  // A picture chooses an option only where every picture is bound to one.
  const viewPicks = sheet.hasAttribute("data-view-picks");
  const pad = n => String(n).padStart(2, "0");
  let chosen = radios.find(r => r.checked) || radios[0];
  let current = 0;

  // A picture fades in once loaded; until then the frame shows its ground, never the previous picture.
  function load(frame, img, src) {
    if (img.getAttribute("src") === src) return;
    frame.classList.add("is-loading");
    const done = () => frame.classList.remove("is-loading");
    img.addEventListener("load", done, { once: true });
    img.addEventListener("error", done, { once: true });
    img.src = src;
    if (img.complete && img.naturalWidth) done();
  }

  // What the picture in view shows: its caption, and the sample's note when it pictures another option.
  function inView() {
    if (counter) counter.textContent = pad(current + 1) + " / " + pad(photos.length);
    for (const caption of captions) caption.hidden = Number(caption.dataset.photo) !== current;
    if (noteShows) {
      const pictured = photos[current] && photos[current].dataset.fin;
      const radio = pictured && radios.find(r => r.value === pictured);
      noteShows.hidden = !radio || radio === chosen;
      if (radio) noteShows.textContent = "· " + noteShows.dataset.text.replace("{name}", radio.dataset.name);
    }
  }

  // The gallery: a native sideways row, one picture to a snap.
  function show(index, moveTrack = true) {
    if (!photos.length) return;
    current = Math.max(0, Math.min(photos.length - 1, index));
    if (moveTrack) track.scrollTo({ left: track.clientWidth * current, behavior: reduced.matches ? "instant" : "smooth" });
    inView();
  }
  if (photos.length > 1) {
    one(".ps-arrows").hidden = false;
    for (const button of all(".ps-arrows [data-step]")) {
      button.addEventListener("click", () => show(current + Number(button.dataset.step)));
    }
    track.addEventListener("keydown", event => {
      if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
      event.preventDefault();
      show(current + (event.key === "ArrowRight" ? 1 : -1));
    });
    let settle;
    track.addEventListener("scroll", () => {
      clearTimeout(settle);
      settle = setTimeout(() => {
        current = Math.round(track.scrollLeft / track.clientWidth);
        inView();
        if (!viewPicks) return;
        const bound = photos[current].dataset.fin;
        const radio = bound && radios.find(r => r.value === bound);
        if (radio && radio !== chosen) choose(radio, { fromView: true });
      }, 120);
    });
    new ResizeObserver(() => { track.scrollLeft = track.clientWidth * current; }).observe(track);
  }

  // The selection line's height keeps a focused option clear of it.
  if (line) {
    const measure = () => page.style.setProperty("--ps-line-h", line.offsetHeight + "px");
    new ResizeObserver(measure).observe(line);
  }

  const words = radio => radio.dataset.words;
  // Brand, collection and product; the collection is not repeated where the product's name starts with it.
  const article = data.brand + " " + (data.name.startsWith(data.collection + " ") ? "" : data.collection + " ") + data.name;
  const label = radio => [article, words(radio), radio.dataset.code].filter(Boolean).join(" · ");

  // A long group shows its first twelve options and opens in place; an option chosen among the rest opens it.
  const openGroup = (group, open = true) => {
    const more = one(".ps-more", group);
    if (!more) return;
    group.classList.toggle("is-open", open);
    more.setAttribute("aria-expanded", String(open));
  };
  for (const more of all(".ps-more")) {
    more.hidden = false;
    more.addEventListener("click", () => openGroup(more.closest(".ps-group"), more.getAttribute("aria-expanded") !== "true"));
  }
  const query = radio => "?fin=" + encodeURIComponent(radio.value);

  function choose(radio, { record = true, fromView = false } = {}) {
    chosen = radio;
    radio.checked = true;
    if (radio.closest(".ps-rest")) openGroup(radio.closest(".ps-group"));
    const bits = words(radio).split(" · ");
    lineWords.replaceChildren(...bits.flatMap((bit, i) => {
      const part = document.createElement("span");
      part.className = "ps-part";
      part.textContent = bit + (i < bits.length - 1 ? "\u00a0·" : "");
      return i ? [" ", part] : [part];
    }));
    lineCode.textContent = radio.dataset.code;

    // The view follows an option that has a picture of its own.
    const image = radio.dataset.image;
    if (image !== undefined && !fromView) show(Number(image));

    // The sample shows the chosen option's swatch; its note says what the photograph shows when that differs.
    if (swatchLink && radio.dataset.swatch) {
      load(swatchLink, swatchImg, radio.dataset.swatch);
      swatchLink.href = radio.dataset.swatch;
      const shown = radio.dataset.name + (radio.dataset.group ? " · " + radio.dataset.group : "");
      noteName.textContent = shown;
      swatchImg.alt = shown;
    }
    inView();

    if (record) {
      try { history.replaceState(history.state, "", location.pathname + query(radio) + location.hash); } catch (error) { /* a file address */ }
    }
    for (const link of document.querySelectorAll(".fb-footer-lang a[lang]")) {
      const target = link.lang === "en" ? page.dataset.langEn : page.dataset.langEl;
      if (target) link.href = target + query(radio) + "#choice";
    }
    if (site && site.saved && save) {
      site.saved.toggle(save, {
        variant: "secondary",
        item: {
          id: data.product + "-" + radio.value, kind: "selection", brand: data.brand,
          name: data.name + " · " + radio.dataset.name, sel: [words(radio), radio.dataset.code].filter(Boolean).join(" · "),
          href: location.pathname + query(radio) + "#choice", image: radio.dataset.swatch || (one("img", photos[0]) || {}).src
        }
      });
    }
  }

  sheet.addEventListener("change", event => {
    if (event.target.name === "fin") choose(event.target);
  });
  // Choosing the option already chosen brings its own picture back into view.
  sheet.addEventListener("click", event => {
    const radio = event.target;
    if (radio.name === "fin" && radio === chosen && radio.dataset.image !== undefined) show(Number(radio.dataset.image));
  });

  // The enquiry band carries what the visitor chose, through the theme's own enquiry function.
  const prefill = (type, context) => {
    if (site && site.enquiry) site.enquiry.prefill({ type, context, focus: true });
  };
  if (ask) ask.addEventListener("click", () => {
    prefill(data.type, [{ id: "choice:" + data.product + "-" + chosen.value, label: label(chosen), href: location.pathname + query(chosen) + "#choice" }]);
  });
  for (const link of all('[data-request="file"]')) {
    link.addEventListener("click", () => {
      const name = one(".ad-download__name", link.closest("li")).textContent;
      prefill("info", [{ id: "choice:" + data.product + "-file-" + link.dataset.file, label: article + " · " + name, href: location.pathname + "#documents" }]);
    });
  }
  for (const link of all('[data-request="files"]')) {
    link.addEventListener("click", () => {
      prefill("info", [{ id: "choice:" + data.product + "-files", label: article + " · " + link.dataset.label, href: location.pathname + "#documents" }]);
    });
  }

  // A picture that fails shows the theme's placeholder with its words.
  for (const img of all(".ps-photo img, .ps-swatch img, .ps-chip img, .ps-room-photo img, .ps-cards img")) {
    const fallback = () => {
      const frame = img.parentElement;
      if (!frame || one(".ad-media__msg", frame)) return;
      const text = document.createElement("span");
      text.className = "ad-media__msg";
      text.textContent = data.pending;
      frame.classList.add("ad-media--empty");
      frame.append(text);
      img.hidden = true;
    };
    img.addEventListener("error", fallback);
    img.addEventListener("load", () => {
      img.hidden = false;
      img.parentElement.classList.remove("ad-media--empty");
      const msg = one(".ad-media__msg", img.parentElement);
      if (msg) msg.remove();
    });
    if (img.complete && img.getAttribute("src") && img.naturalWidth === 0 && img.loading !== "lazy") fallback();
  }

  // An address with ?fin= opens on that option; otherwise the default printed in the HTML.
  let wanted = null;
  try { wanted = new URLSearchParams(location.search).get("fin"); } catch (error) { /* none */ }
  const start = radios.find(r => r.value === wanted) || chosen;
  page.classList.add("is-ready");
  // The page opens on its first picture; an address that names an option with a picture of its own opens on that.
  const opening = wanted && start.dataset.image !== undefined ? Number(start.dataset.image) : 0;
  if (track) track.scrollLeft = track.clientWidth * opening;
  current = opening;
  choose(start, { record: false, fromView: true });
})();
