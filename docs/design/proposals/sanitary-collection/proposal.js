/* Installation first. The comparison page is a static companion to Itaca. */
(() => {
  "use strict";
  const page = document.querySelector("main.ic");
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const ordinary = e => !e.button && !e.ctrlKey && !e.shiftKey && !e.altKey && !e.metaKey;
  const site = window.AFD;
  const pending = one(".ic-intro").dataset.pending;
  if (site?.saved?.store) {
    // Reuse the card's save icon and its pressed state on the collection heading.
    const save = one(".ic-save");
    const plus = one(".ad-savebtn.site-savebtn .ad-icon");
    if (save && plus && !one(".ad-icon", save)) {
      save.classList.add("site-savebtn");
      save.append(plus.cloneNode(true));
    }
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
  for (const img of all(".ic-intro img, .ic-detail img, .ic-grid img, .ic-palette img")) watchImage(img);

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
    for (const steps of all(".ic-steps")) steps.hidden = false;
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

  // One choice expresses both the fixture and its installation. In WordPress
  // the same tests belong to the listing mapping, before pagination.
  const compare = page.classList.contains("ic-browse");
  const collection = one('[name="collection"]');
  const brand = one('[name="brand"]');
  // Only the collection page needs a small map of compatible destinations.
  const scopes = all("option[data-scope]", collection).map(option => ({
    option,
    sets: JSON.parse(option.dataset.scope).map(([types, finishes]) => ({
      types: types.split(" "), finishes: finishes.split(" ")
    }))
  }));
  const finishButton = one('[data-toggle="finishes"]');
  const buttons = all("[data-choice]");
  const radios = all('[name="finish"]');
  const options = new Map(radios.map(r => [r.value, r.parentElement]));
  const status = one("#range-title span");
  const code = one('[name="code"]');
  const more = one("[data-more]");
  const clear = one(".ic-reset");
  const empty = one(".ic-empty");
  const batch = 8;
  const tidy = value => value.toUpperCase().replace(/[\s.-]/g, "");
  const itaca = "ceramica-cielo-itaca";
  const cielo = "ceramica-cielo";
  let choice = "";
  let finish = "";
  const sampleName = () => options.get(finish)?.lastElementChild.textContent || "";
  const selectedName = () => {
    const label = options.get(finish);
    if (!label) return "";
    const part = one("p", label.closest(".ic-group")).textContent;
    return part + " · " + sampleName();
  };
  const pieces = all(".ic-piece").map(element => {
    const photo = one(".ad-media img", element);
    const refs = JSON.parse(element.dataset.refs || "{}");
    const printed = one(".ic-spec .ic-code", element);
    const codes = element.dataset.codes?.split(" ") || [];
    if (!compare) {
      for (const el of all(".ic-code", element)) codes.push(...(el.textContent.match(/IT[A-Z0-9]+/g) || []));
    } else if (printed.textContent) codes.push(printed.textContent.split(" ")[0]);
    return {
      element, photo, printed, baseCode: printed?.textContent, refs, codes,
      mounts: element.dataset.mount.split(" "),
      collection: element.dataset.collection || itaca,
      brand: element.dataset.brand || cielo,
      finishes: element.dataset.finishes.split(" "),
      original: [photo.src, +photo.getAttribute("width"), +photo.getAttribute("height"), photo.alt],
      scenes: JSON.parse(element.dataset.photos || "{}")
    };
  });

  // Caption-verified photos only. Retain the standard view as a labelled fallback.
  function displayPhoto(piece) {
    const { photo, original, element, scenes } = piece;
    const scene = scenes[finish];
    const [url, width, height, alt] = scene || original;
    if (photo.src !== url) {
      Object.assign(photo, { width, height, alt, src: url });
      photo.parentElement.classList.toggle("ic-scene", !!scene);
      photo.parentElement.classList.toggle("ad-media--contain", !scene);
    }
    const match = one(".ic-match", element);
    match.hidden = !finish;
    match.firstElementChild.textContent = sampleName();
    one("[data-reference]", match).hidden = !!scene;
    if (compare) {
      const term = tidy(code.value);
      const exact = term && [...piece.codes, ...Object.values(piece.refs)].find(c => tidy(c) === term);
      piece.printed.textContent = piece.refs[finish] || exact || piece.baseCode;
    }
  }
  for (const piece of pieces) {
    piece.photo.addEventListener("error", () => {
      const key = Object.keys(piece.scenes).find(id => piece.scenes[id][0] === piece.photo.src);
      if (key) {
        delete piece.scenes[key];
        displayPhoto(piece);
      }
    });
  }

  // Comparison is a separate preview document. Keep choices through a
  // transition without giving every combination a public browsing route.
  function destination(href, set, maker) {
    const url = new URL(href, location.href);
    const params = new URLSearchParams();
    for (const [k,v] of Object.entries({ choice, finish, set, maker, code: code.value.trim() })) {
      if (v) params.set(k, v);
    }
    url.hash = params.toString();
    return url.href;
  }
  function changePanel(id, open) {
    const button = one('[data-toggle="' + id + '"]');
    one("#" + id).hidden = !open;
    button.setAttribute("aria-expanded", String(open));
  }
  function panel(id, open) {
    for (const b of all("[data-toggle]")) changePanel(b.dataset.toggle, open && b.dataset.toggle === id);
    if (open && id === "by-code") code.focus();
    if (open && id === "finishes" && one("#finishes").getBoundingClientRect().top > innerHeight / 2) {
      one("#products").scrollIntoView();
    }
  }
  function closePanel() {
    const button = one('[data-toggle][aria-expanded="true"]');
    if (!button) return;
    panel("", false);
    button.focus({ preventScroll: true });
    const pos = button.getBoundingClientRect();
    if (pos.top < 0 || pos.bottom > innerHeight) one("#products").scrollIntoView();
  }
  for (const b of all("[data-toggle]")) {
    b.addEventListener("click", () => panel(b.dataset.toggle, b.getAttribute("aria-expanded") !== "true"));
  }
  page.addEventListener("keydown", e => {
    if (e.key === "Escape" && !one("dialog[open]") && e.target.closest(".ic-range")) closePanel();
  });

  // Narrow left to right. A change upstream releases only incompatible
  // downstream choices, so a hidden stale brand can never block a fixture.
  function narrow(list, field, key) {
    const allowed = new Set(list.map(p => p[key]));
    for (const opt of field.options) opt.disabled = !!opt.value && !allowed.has(opt.value);
    if (field.value && !allowed.has(field.value)) field.value = "";
    return field.value ? list.filter(p => p[key] === field.value) : list;
  }
  function samples(list) {
    const available = new Set(list.flatMap(p => p.finishes));
    if (!available.has(finish)) finish = "";
    for (const r of radios) {
      r.checked = r.value === finish;
      r.parentElement.hidden = !available.has(r.value);
    }
    for (const group of all(".ic-group")) group.hidden = !one("label:not([hidden])", group);
    const strip = one(".ic-strip");
    strip.replaceChildren();
    const first = one(".ic-group:not([hidden])");
    const pool = radios.filter(r => first?.contains(r) && available.has(r.value)).map(r => r.value);
    const picks = finish ? [finish] : Array.from({length:Math.min(4,pool.length)}, (_,i) =>
      pool[Math.round(i * (pool.length-1) / Math.max(1,Math.min(3,pool.length-1)))]);
    for (const k of picks) {
      const swatch = one(".ic-chip", options.get(k)).cloneNode(true);
      strip.append(swatch);
      watchImage(one("img", swatch));
    }
    one(".ic-chosen").textContent = sampleName();
    finishButton.classList.toggle("ic-active", !!finish);
    return finish ? list.filter(p => p.finishes.includes(finish)) : list;
  }
  function refresh(expanded = false) {
    for (const b of buttons) b.setAttribute("aria-pressed", String(b.dataset.choice === choice));
    const bath = choice === "bath" || choice.startsWith("bath-");
    if (bath) panel("", false);
    one(".ic-picks").hidden = one(".ic-search").hidden = bath;
    const matching = pieces.filter(p => !choice || p.mounts.includes(choice));
    let results = samples(matching);
    if (compare) {
      results = narrow(results, collection, "collection");
      results = narrow(results, brand, "brand");
    } else {
      collection.value = itaca;
      brand.value = cielo;
      const makers = new Set();
      for (const { option, sets } of scopes) {
        option.disabled = !sets.some(set =>
          (!choice || set.types.includes(choice)) && (!finish || set.finishes.includes(finish))
        );
        if (!option.disabled) makers.add(option.dataset.maker);
      }
      for (const opt of brand.options) opt.disabled = !!opt.value && !makers.has(opt.value);
      for (const link of all("[data-compare], [data-browse]")) link.href = destination(link.href, "", "");
    }
    for (const link of document.querySelectorAll(".fb-footer-lang a")) {
      link.href = destination(link.href, collection.value, brand.value);
    }
    const query = tidy(code.value);
    if (query) results = results.filter(p => {
      const refs = finish ? [p.refs[finish]] : Object.values(p.refs);
      return [...p.codes, ...refs].some(c => c && tidy(c).includes(query));
    });
    const total = results.length;
    for (const p of pieces) {
      const position = results.indexOf(p);
      const visible = position >= 0 && (expanded || position < batch);
      p.element.hidden = !visible;
      if (visible) displayPhoto(p);
      const detail = one("details", p.element);
      if (detail) {
        if (!visible) detail.open = false;
        else if (query && one(".ic-refs", detail)) detail.open = true;
      }
    }
    const active = !!(choice || finish || query || (compare && (collection.value || brand.value)));
    status.textContent = total + " " + (total === 1 ? status.dataset.one : status.dataset.many);
    clear.hidden = !active;
    empty.hidden = total !== 0;
    one("[data-none]").hidden = bath;
    one("[data-baths]").hidden = !bath;
    one(".ic-grid").hidden = total === 0;
    one('[data-choice="extra"]').hidden = !!choice && choice !== "extra";
    one(".ic-bottom").hidden = bath;
    more.hidden = total <= batch;
    more.setAttribute("aria-expanded", String(expanded));
    more.firstElementChild.hidden = expanded;
    more.lastElementChild.hidden = !expanded;
    one("[data-total]").textContent = "(" + total + ")";
    remember();
    return results;
  }

  function remember() {
    const expanded = more.getAttribute("aria-expanded") === "true";
    const state = { choice, finish, set: collection.value, maker: brand.value, code: code.value, expanded };
    history.replaceState({ ...history.state, sanitary: state }, "", location.href);
  }
  window.addEventListener("hashchange", remember);

  function restore() {
    const params = new URLSearchParams(location.hash.slice(1));
    const state = history.state?.sanitary || Object.fromEntries(params);
    choice = buttons.some(b => b.dataset.choice === state.choice) ? state.choice : "";
    finish = options.has(state.finish) ? state.finish : "";
    code.value = state.code || "";
    if (compare) {
      collection.value = state.set || "";
      brand.value = state.maker || "";
    }
    panel("by-code", !!code.value);
    refresh(!!state.expanded);
  }
  for (const b of buttons) b.addEventListener("click", () => {
    choice = choice === b.dataset.choice ? "" : b.dataset.choice;
    code.value = "";
    panel("", false);
    refresh();
    if (b.dataset.choice === "extra") one("#products").scrollIntoView();
  });
  for (const r of radios) {
    r.hidden = false;
    r.addEventListener("change", () => {
      finish = r.value;
      refresh();
    });
    r.addEventListener("click", e => {
      if (e.detail > 0) requestAnimationFrame(closePanel);
    });
    r.addEventListener("keydown", e => {
      if (e.key === "Enter") closePanel();
    });
  }
  one("[data-clear-finish]").addEventListener("click", () => {
    finish = "";
    refresh();
    closePanel();
  });
  collection.addEventListener("change", () => {
    if (!compare) location.assign(destination(one("[data-compare]").href, collection.value, ""));
    else { brand.value = ""; refresh(); }
  });
  brand.addEventListener("change", () => {
    if (!compare) location.assign(destination(one("[data-compare]").href, "", brand.value));
    else refresh();
  });
  code.addEventListener("input", () => refresh());
  clear.addEventListener("click", () => {
    choice = finish = code.value = collection.value = brand.value = "";
    panel("", false);
    refresh();
    finishButton.focus({ preventScroll: true });
  });
  more.addEventListener("click", () => {
    const expand = more.getAttribute("aria-expanded") !== "true";
    const results = refresh(expand);
    if (expand) one("h3 a", results[batch].element).focus();
    else {
      one("#products").scrollIntoView();
      finishButton.focus({ preventScroll: true });
    }
  });
  for (const el of all(".ic-mounts, [data-clear-finish]")) el.hidden = false;
  page.classList.add("ic-ready");
  restore();
  window.addEventListener("pageshow", e => { if (e.persisted) restore(); });
  if (compare) return;

  // Keep the existing collection context and any draft. Only a deliberate
  // request adds a piece or a document. No file is a direct download.
  for (const link of all("[data-ask]")) link.addEventListener("click", event => {
    if (!ordinary(event)) return;
    const piece = pieces.find(p => p.element.contains(link));
    const product = piece && one("h3 a", piece.element);
    const query = tidy(code.value);
    const refs = piece?.codes.filter(c => !query || c.includes(query));
    const exact = refs?.includes(query) ? query : refs?.length === 1 ? refs[0] : "";
    const context = product ? [{
      id: "choice:" + piece.element.id, label: product.textContent, href: product.pathname.replace(/\/$/, "")
    }] : [];
    site?.enquiry?.prefill({ type: "info", context, focus: true });
    const file = link.hasAttribute("data-catalogue") ? one("#catalogue").textContent
      : link.hasAttribute("data-file") ? link.textContent : "";
    const choice = [product?.textContent, exact, selectedName(), file].filter(Boolean);
    if (!choice.length) return;
    const message = one('#enquiry textarea[name="message"]');
    const line = ["Ceramica Cielo", "Itaca", ...choice].join(" · ");
    if (message.value.split("\n").includes(line)) return;
    message.value = message.value ? message.value + "\n" + line : line;
    message.dispatchEvent(new Event("input", { bubbles: true }));
  });
})();
