/* Each radio names a real article. Its photo, code and finish travel together.
   Without this script the four names, codes and common dimensions remain on the page. */
(() => {
  "use strict";
  const sheet = document.querySelector(".ps-wrap");
  const one = selector => sheet.querySelector(selector);
  const articles = Array.from(sheet.querySelectorAll("input[name=article]"));
  const initial = articles.find(input => input.defaultChecked);
  const open = one(".ps-open");
  const picture = one(".ps-piece img");
  const save = one(".ps-save");
  const site = window.AFD;
  const path = document.querySelector('#enquiry input[name="page"]').value;
  const brand = one(".ps-maker a").textContent;
  const collection = one(".crumb-parent a").textContent.trim();
  const model = one("h1").textContent;
  const facts = Array.from(sheet.querySelectorAll(".ps-spec td"), cell => cell.textContent);
  const dialog = one(".ps-viewer");
  const zoom = one(".ps-zoom");
  const copied = one(".ps-copied");
  const manual = one(".ps-manual");
  let active, selection, opener, timeout;

  function guard(img) {
    const frame = img.parentElement;
    const message = document.createElement("span");
    message.className = "ad-media__msg";
    message.textContent = sheet.dataset.pending;
    function update(failed) {
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(message);
      else message.remove();
    }
    img.addEventListener("load", () => update(false));
    img.addEventListener("error", () => update(true));
    if (img.complete && !img.naturalWidth) update(true);
  }
  sheet.querySelectorAll("img").forEach(guard);

  function choose(input, write = true) {
    active = input;
    input.checked = true;
    const colour = input.closest("label").querySelector(".ps-colour").textContent;
    const code = input.value;
    const query = "?cod=" + encodeURIComponent(code);
    const photo = input.dataset.photo;
    if (picture.src !== photo) {
      // Keep a slow image from showing the previous colour beside the new code.
      picture.hidden = true;
      picture.src = open.href = photo;
    }
    picture.alt = input.dataset.alt;
    one(".ps-current").textContent = colour;
    one(".ps-code").textContent = code;
    copied.hidden = manual.hidden = true;
    selection = {
      id: sheet.dataset.product + "-" + code,
      kind: "selection", brand, name: model + " " + code,
      sel: [collection, colour, ...facts].join(" · "),
      href: path + query, image: photo
    };
    one(".ps-request").href = query + "#enquiry";
    site?.saved?.toggle(save, { variant: "secondary", item: selection });
    if (write) history.replaceState(history.state, "", location.pathname + query + (location.hash === "#enquiry" ? "" : location.hash));
    for (const link of document.querySelectorAll(".fb-footer-lang a[lang]")) {
      link.href = (link.lang === "en" ? "en.html" : "./") + query;
    }
    if (dialog.open) showPhoto();
  }

  function restore() {
    const codes = new URLSearchParams(location.search).getAll("cod");
    const found = codes.length === 1 && articles.find(input => input.value === codes[0]);
    choose(found || initial, false);
    one(".ps-warning").hidden = !codes.length || !!found;
    return found;
  }
  function select(input) {
    one(".ps-warning").hidden = true;
    choose(input);
  }
  one(".ps-chooser legend").classList.add("ad-sr");
  for (const radio of articles) {
    radio.hidden = false;
    radio.addEventListener("change", () => select(radio));
    radio.addEventListener("click", () => {
      if (!one(".ps-warning").hidden && radio === active) select(radio);
    });
  }
  one(".ps-readout").hidden = false;
  save.hidden = !site?.saved?.store;
  const restored = restore();
  window.addEventListener("popstate", restore);
  window.addEventListener("pageshow", event => { if (event.persisted) restore(); });

  // Preserve the form's draft and previously requested articles when returning from the room.
  const modified = event => event.button !== 0 || event.metaKey || event.ctrlKey || event.altKey || event.shiftKey;
  one(".ps-match").addEventListener("click", event => {
    if (modified(event)) return;
    const href = new URL(event.currentTarget.href);
    const match = articles.find(radio => radio.value === href.searchParams.get("cod"));
    if (!match) return;
    event.preventDefault();
    history.pushState(history.state, "", href);
    restore();
    match.focus({ preventScroll: true });
    one("#sheet").scrollIntoView();
  });
  // An explicit sample request attaches this article once. Exploring colours never
  // edits an existing request. The shared form keeps the model as its own chip.
  function requestSample(focus) {
    const label = [one(".ps-current").textContent, active.value, ...facts].join(" · ");
    site?.enquiry?.prefill({
      type: "samples", focus,
      context: [{ id: "choice:" + selection.id, label, href: selection.href }]
    });
  }
  one(".ps-request").addEventListener("click", event => {
    if (!modified(event)) requestSample(true);
  });
  document.querySelector('#enquiry input[value="samples"]').addEventListener("click", () => requestSample(true));
  if (restored && location.hash === "#enquiry") requestSample(false);

  // A single line for a finishes schedule. If access is blocked, leave it selected.
  const copy = one(".ps-copy");
  copy.hidden = false;
  copy.addEventListener("click", async () => {
    const item = selection;
    const line = [brand, collection, model, one(".ps-current").textContent, ...facts, active.value].join(" · ");
    clearTimeout(timeout);
    copied.hidden = manual.hidden = true;
    try {
      await navigator.clipboard.writeText(line);
      if (selection !== item) return;
      copied.hidden = false;
      timeout = setTimeout(() => { copied.hidden = true; }, 2500);
    } catch {
      if (selection !== item) return;
      manual.hidden = false;
      const field = manual.querySelector("textarea");
      field.value = line;
      field.focus();
      field.select();
    }
  });

  // The room is a separate, fixed photograph. Only product views step through colours.
  function showPhoto() {
    const room = opener !== open;
    const image = opener.querySelector("img").cloneNode();
    image.hidden = false;
    image.loading = "eager";
    zoom.classList.toggle("is-room", room);
    zoom.classList.remove("ad-media--empty");
    zoom.replaceChildren(image);
    guard(image);
    one("#view-title").textContent = room ? one("#room-title").textContent : model;
    one(".ps-controls").hidden = room;
    one(".ps-controls p").textContent = one(".ps-current").textContent + " · " + active.value;
  }
  for (const link of [open, one(".ps-room-photo")]) {
    link.addEventListener("click", event => {
      if (modified(event) || !dialog.showModal) return;
      event.preventDefault();
      opener = link;
      showPhoto();
      dialog.showModal();
    });
  }
  function step(delta) {
    select(articles[(articles.indexOf(active) + delta + articles.length) % articles.length]);
  }
  for (const button of sheet.querySelectorAll("[data-step]")) {
    button.addEventListener("click", () => step(Number(button.dataset.step)));
  }
  function arrows(event) {
    if (event.altKey || event.metaKey || event.ctrlKey) return;
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    event.preventDefault();
    step(event.key === "ArrowRight" ? 1 : -1);
  }
  open.addEventListener("keydown", arrows);
  dialog.addEventListener("keydown", event => { if (opener === open) arrows(event); });
  one(".ps-close").addEventListener("click", () => dialog.close());
  dialog.addEventListener("click", event => {
    if (event.target === dialog || event.target === zoom) dialog.close();
  });
  dialog.addEventListener("close", () => {
    zoom.replaceChildren();
    opener.focus({ preventScroll: true });
  });
})();
