/* Enhance the 18-piece Itaca pilot. The WordPress listing must handle
   collections beyond a single batch on the server (see NOTES.md). */
(() => {
  "use strict";
  const page = document.querySelector("main.ic");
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
  for (const img of all(".ic-intro img, .ic-detail img, .ic-grid img")) watchImage(img);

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

  const palette = all('[name="ceramic"]');
  const finish = one('[name="finish"]');
  const kinds = all('[name="kind"]');
  const code = one('[name="code"]');
  const more = one("[data-more]");
  const clear = one("[data-clear]");
  const status = one(".ic-feedback [role=status]");
  const current = one("[data-current]");
  const chip = one(".ic-finish .ic-chip");
  const tidy = value => value.toUpperCase().replace(/[\s.-]/g, "");
  const selectedName = () => finish.value ? finish.selectedOptions[0].textContent : "";
  const firstBatch = 8;
  const pieces = all(".ic-piece").map(element => {
    const photo = one(".ad-media img", element);
    return {
      element, photo, original: [photo.src, Number(photo.getAttribute("width")), Number(photo.getAttribute("height")), photo.alt],
      scenes: JSON.parse(element.dataset.photos || "{}"),
      finishes: element.dataset.ceramic.split(" ").filter(Boolean),
      codes: all(".ic-code", element).flatMap(el => el.textContent.match(/IT[A-Z0-9]+/g) || []),
      kind: element.dataset.kind
    };
  });

  // Only a photograph captioned for this piece and this ceramic finish
  // replaces the packshot. A reference image never represents a selection.
  function displayPhoto(piece) {
    const { photo, original, element, scenes } = piece;
    const scene = scenes[finish.value];
    const [url, width, height, alt] = scene || original;
    if (photo.src !== url) {
      Object.assign(photo, { width, height, alt, src: url });
      photo.parentElement.classList.toggle("ic-scene", !!scene);
      photo.parentElement.classList.toggle("ad-media--contain", !scene);
    }
    const match = one(".ic-match", element);
    match.hidden = !finish.value;
    match.firstElementChild.textContent = selectedName();
    one("[data-reference]", match).hidden = !!scene;
  }
  for (const piece of pieces) {
    piece.photo.addEventListener("error", () => {
      const failed = piece.photo.src;
      const scene = Object.keys(piece.scenes).find(id => piece.scenes[id][0] === failed);
      if (scene) {
        delete piece.scenes[scene];
        displayPhoto(piece);
      }
    });
  }

  function refresh(expanded = false) {
    const query = tidy(code.value);
    const kind = kinds.find(r => r.checked).value;
    const possible = pieces.filter(p => (!finish.value || p.finishes.includes(finish.value))
      && (!query || p.codes.some(c => c.includes(query))));
    const matches = possible.filter(p => !kind || p.kind === kind);
    const total = matches.length;
    for (const input of kinds) {
      const count = possible.filter(p => !input.value || p.kind === input.value).length;
      one(".type-caption", input.parentElement).textContent = count;
    }
    for (const piece of pieces) {
      const i = matches.indexOf(piece);
      piece.element.hidden = i < 0 || (!expanded && i >= firstBatch);
      if (!piece.element.hidden) displayPhoto(piece);
      const details = one("details", piece.element);
      if (piece.element.hidden) details.open = false;
      else if (query && one(".ic-refs", details)) details.open = true;
    }
    const checked = palette.find(r => r.value === finish.value);
    checked.checked = true;
    current.textContent = selectedName();
    chip.hidden = !finish.value;
    chip.replaceChildren();
    if (finish.value) {
      chip.append(one("img", checked.parentElement).cloneNode());
      watchImage(chip.firstElementChild);
    }
    more.hidden = total <= firstBatch;
    more.setAttribute("aria-expanded", String(expanded));
    more.firstElementChild.hidden = expanded;
    more.lastElementChild.hidden = !expanded;
    for (const label of all("[data-result], [data-total]")) label.textContent = "(" + total + ")";
    clear.hidden = !kind && !query && !finish.value;
    const count = total ? total + " " + (total === 1 ? status.dataset.one : status.dataset.many) : status.dataset.empty;
    status.textContent = clear.hidden ? "" : [selectedName(), count].filter(Boolean).join(" · ");
    return matches;
  }
  for (const input of palette) {
    input.hidden = false;
    const label = input.parentElement;
    one(".ic-name", label)?.classList.add("ad-sr");
    label.addEventListener("pointerenter", event => {
      if (event.pointerType === "mouse") current.textContent = label.title || "";
    });
    label.addEventListener("pointerleave", () => { current.textContent = selectedName(); });
    input.addEventListener("change", () => {
      finish.value = input.value;
      refresh();
    });
  }
  for (const filter of [finish, ...kinds]) filter.addEventListener("change", () => refresh());
  code.addEventListener("input", () => refresh());
  clear.addEventListener("click", () => {
    finish.value = code.value = "";
    kinds[0].checked = true;
    refresh();
    kinds[0].focus();
  });
  more.addEventListener("click", () => {
    const expand = more.getAttribute("aria-expanded") !== "true";
    const matches = refresh(expand);
    if (expand) one("h3 a", matches[firstBatch].element).focus();
    else {
      one("#products").scrollIntoView();
      kinds.find(r => r.checked).focus({ preventScroll: true });
    }
  });
  for (const control of all(".ic-all, .ic-filters, .ic-kinds")) control.hidden = false;
  page.classList.add("ic-ready");
  refresh();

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
