/*
 * The product sheet, for tile products (docs/design/pages/PRODUCT_SHEET.md): the port of the approved proposal's
 * script (docs/design/proposals/product-sheet/proposal.js) to the template's markup (views/product-sheet.php), loaded
 * only on this family's pages, after the theme's scripts (D-043). It does what the proposal's did:
 *   - one radio per finish: its picture, name, surface and code travel together, in the readout, the address (?cod=),
 *     the language links, the saved list (AFD.saved.toggle) and the copied line;
 *   - a code in the address opens on its finish; an unknown or repeated code shows the notice and the first finish;
 *   - the request for samples attaches the chosen article to the theme's band (AFD.enquiry.prefill), once;
 *   - the room's link to this product's article selects it here;
 *   - the viewer: the product's picture with previous and next finish, or the room photograph alone.
 * Where a record holds less than the pilot it also handles a finish without a picture of its own (the product's own
 * picture, else the placeholder), a finish without a code (no ?cod=, the model in the saved list and the request), and a
 * product without finishes (no chooser). It reads only what the server sent and holds no word or number of its own.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const sheet = d.querySelector("main.ps .ps-wrap");
  if (sheet === null) return;

  const one = (selector, root = sheet) => (root === null ? null : root.querySelector(selector));
  const all = (selector, root = sheet) => (root === null ? [] : Array.from(root.querySelectorAll(selector)));
  const plain = (node) => (node === null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const modified = (event) => event.button !== 0 || event.metaKey || event.ctrlKey || event.altKey || event.shiftKey;
  const site = () => w.AFD || {};

  const articles = all('input[name="article"]');
  const initial = articles.find((input) => input.hasAttribute("data-first")) || articles[0] || null;
  const open = one(".ps-open");
  const piece = one(".ps-piece");
  const save = one(".ps-save");
  const path = w.location.pathname.replace(/\/$/u, "");
  const brand = plain(one(".ps-maker a"));
  const collection = sheet.dataset.collection || "";
  const model = plain(one("h1"));
  const product = sheet.dataset.product || "";
  const pending = sheet.dataset.pending || "";
  const dialog = one(".ps-viewer");
  const zoom = one(".ps-zoom");
  const copied = one(".ps-copied");
  const manual = one(".ps-manual");
  const warning = one(".ps-warning");
  const request = one(".ps-request");
  const general = sheet.dataset.general
    ? { src: sheet.dataset.general, srcset: sheet.dataset.generalSrcset || "", alt: sheet.dataset.generalAlt || "", width: sheet.dataset.generalWidth || "", height: sheet.dataset.generalHeight || "" }
    : null;
  let active = null;
  let selection = null;
  let opener = null;
  let timeout = 0;

  /** Shows the placeholder in a picture's frame when its file fails, and takes it away when one loads. */
  function guard(img) {
    const frame = img.parentElement;
    if (frame === null) return;
    function update(failed) {
      // A broken sample can use this article's own photo only. If that fails too, the label stands alone.
      if (failed && frame.matches(".ps-square")) {
        const input = one("input", frame.parentElement);
        const photo = input?.dataset.photo;
        if (photo && !frame.matches(".ps-thumbnail") && photo !== img.getAttribute("src")) {
          frame.classList.add("ps-thumbnail");
          // The photo's own widths, as the server printed them, with the thumbnail's sizes (D-121); none where it has none.
          if (input.dataset.photoSrcset) {
            if (frame.dataset.sizes) img.sizes = frame.dataset.sizes;
            img.srcset = input.dataset.photoSrcset;
          } else {
            img.removeAttribute("srcset");
            img.removeAttribute("sizes");
          }
          img.src = photo;
        } else frame.remove();
        return;
      }
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      const message = frame.querySelector(":scope > .ad-media__msg");
      if (failed && message === null) {
        const added = d.createElement("span");
        added.className = "ad-media__msg";
        added.textContent = pending;
        frame.append(added);
      } else if (!failed && message !== null) message.remove();
    }
    img.addEventListener("load", () => update(false));
    img.addEventListener("error", () => update(true));
    if (img.complete && img.getAttribute("src") && !img.naturalWidth) update(true);
  }
  all("img").forEach(guard);

  /** The picture of a finish: its own, else the product's own, else none. */
  function photoOf(input) {
    if (input !== null && input.dataset.photo) {
      return { src: input.dataset.photo, srcset: input.dataset.photoSrcset || "", alt: input.dataset.alt || "", width: input.dataset.width || "", height: input.dataset.height || "" };
    }
    return general;
  }

  /** Puts a picture in the stage, or the placeholder where there is none. */
  function show(photo) {
    if (open === null || piece === null) return;
    let img = one("img", piece);
    if (photo === null) {
      if (img !== null) img.remove();
      open.removeAttribute("href");
      piece.classList.add("ad-media--empty");
      if (one(".ad-media__msg", piece) === null) {
        const message = d.createElement("span");
        message.className = "ad-media__msg";
        message.textContent = pending;
        piece.append(message);
      }
      return;
    }
    if (img === null) {
      img = d.createElement("img");
      img.decoding = "async";
      piece.replaceChildren(img);
      piece.classList.remove("ad-media--empty");
      guard(img);
    }
    if (img.getAttribute("src") !== photo.src) {
      // Keep a slow picture from showing the previous finish beside the new code.
      img.hidden = true;
      // The widths the server printed for this picture (D-121), with the slot's sizes; none for a picture without.
      if (photo.srcset) {
        if (piece.dataset.sizes) img.sizes = piece.dataset.sizes;
        img.srcset = photo.srcset;
      } else img.removeAttribute("srcset");
      img.src = photo.src;
      if (photo.width) img.width = Number(photo.width);
      if (photo.height) img.height = Number(photo.height);
    }
    img.alt = photo.alt;
    open.href = photo.src;
  }

  /** The cells of the facts row of a finish, else of the first row. */
  function factsOf(input) {
    const rows = all(".ps-spec tbody tr");
    const row = (input !== null && rows.find((tr) => tr.dataset.row !== "" && tr.dataset.row === input.dataset.row)) || rows[0] || null;
    return row === null ? [] : Array.from(row.querySelectorAll("td"), plain).filter(Boolean);
  }

  const nameOf = (input) => (input === null ? "" : plain(one(".ps-colour", input.closest("label"))));
  const groupOf = (input) => (input === null ? "" : plain(one(".ps-group", input.closest("label"))));
  const codeOf = (input) => (input === null ? "" : input.dataset.code || "");
  // A finish is named by its code, or by its id where the maker prints no code (D-216).
  const finOf = (input) => (input === null ? "" : input.dataset.fin || "");
  const queryOf = (input) => {
    if (codeOf(input) !== "") return "?" + new URLSearchParams({ cod: codeOf(input) }).toString();
    return finOf(input) === "" ? "" : "?" + new URLSearchParams({ fin: finOf(input) }).toString();
  };
  /** Every finish the address asks for, each as its query would say it. */
  const askedFor = () => Array.from(new URLSearchParams(w.location.search)).filter(([key]) => key === "cod" || key === "fin")
    .map(([key, value]) => "?" + new URLSearchParams({ [key]: value }).toString());

  /** The language links keep the chosen article: /en/products/x/?cod=…#sheet. */
  function languages(query) {
    for (const link of d.querySelectorAll(".fb-footer-lang a[lang]")) {
      const address = new URL(link.href, w.location.href);
      address.search = query;
      address.hash = query === "" ? "" : "sheet";
      link.href = address.toString();
    }
  }

  /** Makes `input` the chosen finish: the picture, the readout, the saved item, the address and the links. */
  function choose(input, write = true) {
    active = input;
    const query = queryOf(input);
    const photo = photoOf(input);
    if (input !== null) {
      input.checked = true;
      const current = one(".ps-current");
      const group = one(".ps-current-group");
      const code = one(".ps-code");
      if (current !== null) current.textContent = nameOf(input);
      if (group !== null) {
        group.textContent = groupOf(input);
        group.hidden = groupOf(input) === "";
      }
      if (code !== null) {
        code.textContent = codeOf(input);
        code.parentElement.hidden = codeOf(input) === "";
      }
    }
    show(photo);
    if (copied !== null) copied.hidden = true;
    if (manual !== null) manual.hidden = true;
    selection = codeOf(input) === ""
      ? { id: product, kind: "model", brand, name: model, href: path }
      : {
          id: product + "-" + codeOf(input),
          kind: "selection",
          brand,
          name: model + " " + codeOf(input),
          sel: [collection, nameOf(input), groupOf(input), ...factsOf(input)].filter(Boolean).join(" · "),
          href: path + query,
        };
    // The model's photograph stands for a finish that has none, and says so (D-229). Where it is another finish's own, the list,
    // which has no room to say it, keeps the choice without a picture.
    const generic = one(".ps-generic"), own = input !== null && Boolean(input.dataset.photo);
    if (generic !== null) generic.hidden = own;
    if (photo !== null && (own || !("borrowed" in sheet.dataset))) selection.image = photo.src;
    if (request !== null) request.href = query + "#enquiry";
    const saved = site().saved;
    if (save !== null && saved && typeof saved.toggle === "function") saved.toggle(save, { variant: "secondary", item: selection });
    if (write && input !== null) {
      w.history.replaceState(w.history.state, "", w.location.pathname + query + (w.location.hash === "#enquiry" ? "" : w.location.hash));
    }
    const asked = askedFor();
    languages(write || (asked.length === 1 && asked[0] === query) ? query.replace(/^\?/u, "") : "");
    if (dialog !== null && dialog.open && opener === open) showPhoto();
  }

  /** The finish the address names: exactly one `cod` that a finish has; else the first, with the notice. */
  function restore() {
    const codes = askedFor();
    const found = codes.length === 1 ? articles.find((input) => queryOf(input) !== "" && queryOf(input) === codes[0]) : undefined;
    choose(found || initial, false);
    if (warning !== null) {
      warning.hidden = codes.length === 0 || found !== undefined;
      const text = one("span", warning);
      if (!warning.hidden && text !== null && warning.dataset.text) text.textContent = warning.dataset.text.replace("%s", nameOf(initial));
    }
    return found;
  }

  function select(input) {
    if (warning !== null) warning.hidden = true;
    choose(input);
  }

  const legend = one(".ps-chooser legend");
  if (legend !== null) legend.classList.add("ad-sr");
  for (const radio of articles) {
    radio.hidden = false;
    radio.addEventListener("change", () => select(radio));
    radio.addEventListener("click", () => {
      if (warning !== null && !warning.hidden && radio === active) select(radio);
    });
  }
  const readout = one(".ps-readout");
  if (readout !== null) readout.hidden = false;
  if (save !== null) save.hidden = !(site().saved && site().saved.store);
  const restored = restore();
  w.addEventListener("popstate", restore);
  w.addEventListener("pageshow", (event) => {
    if (event.persisted) restore();
  });

  // The room's link to an article of this product selects it here, keeping the form's draft.
  for (const link of all("a.ps-match")) {
    link.addEventListener("click", (event) => {
      if (modified(event)) return;
      const match = articles.find((radio) => codeOf(radio) !== "" && codeOf(radio) === link.dataset.code);
      if (match === undefined) return;
      event.preventDefault();
      w.history.pushState(w.history.state, "", w.location.pathname + "?" + new URLSearchParams({ cod: codeOf(match) }).toString() + "#sheet");
      restore();
      match.focus({ preventScroll: true });
      const top = d.getElementById("sheet");
      if (top !== null) top.scrollIntoView();
    });
  }

  // An explicit request attaches the chosen article once. Exploring finishes never edits a request already made.
  function requestSample(focus) {
    const enquiry = site().enquiry;
    if (!enquiry || typeof enquiry.prefill !== "function") return;
    const type = (request !== null && request.dataset.request) || "samples";
    if (selection === null || (selection.kind !== "selection" && finOf(active) === "")) {
      enquiry.prefill({ type, focus });
      return;
    }
    const label = [model, nameOf(active), groupOf(active), codeOf(active), ...factsOf(active)].filter(Boolean).join(" · ");
    enquiry.prefill({ type, focus, context: [{ id: "choice:" + selection.id + (finOf(active) && "-" + finOf(active)), label, href: path + queryOf(active) }] });
  }
  if (request !== null) {
    request.addEventListener("click", (event) => {
      if (modified(event)) return;
      event.preventDefault();
      w.history.pushState(w.history.state, "", w.location.pathname + w.location.search + "#enquiry");
      const band = d.getElementById("enquiry");
      if (band !== null) band.scrollIntoView();
      requestSample(true);
    });
  }
  const samples = d.querySelector('#enquiry input[name="type"][value="samples"]');
  if (samples !== null) samples.addEventListener("click", () => requestSample(true));
  if (restored && w.location.hash === "#enquiry") requestSample(false);

  // One line for a finishes schedule. Where the clipboard is refused, the line is left selected.
  const copy = one(".ps-copy");
  if (copy !== null) {
    copy.hidden = false;
    copy.addEventListener("click", async () => {
      const item = selection;
      const line = [brand, collection, model, nameOf(active), groupOf(active), ...factsOf(active), codeOf(active)].filter(Boolean).join(" · ");
      w.clearTimeout(timeout);
      if (copied !== null) copied.hidden = true;
      if (manual !== null) manual.hidden = true;
      try {
        await w.navigator.clipboard.writeText(line);
        if (selection !== item || copied === null) return;
        copied.hidden = false;
        timeout = w.setTimeout(() => {
          copied.hidden = true;
        }, 2500);
      } catch {
        if (selection !== item || manual === null) return;
        manual.hidden = false;
        const field = one("textarea", manual);
        field.value = line;
        field.focus();
        field.select();
      }
    });
  }

  // ---------------------------------------------------------------------------------------------- the viewer

  const roomPhoto = one(".ps-room-photo");
  const controls = one(".ps-controls");

  /** The viewer's picture: the room photograph alone, or the product's picture with the finish in its bar. */
  function showPhoto() {
    if (zoom === null || opener === null) return;
    const room = opener !== open;
    const source = one("img", opener);
    zoom.classList.toggle("is-room", room);
    zoom.classList.toggle("is-reviewed", !room && opener.classList.contains("is-reviewed"));
    zoom.classList.remove("ad-media--empty");
    if (source === null) {
      zoom.classList.add("ad-media--empty");
      const message = d.createElement("span");
      message.className = "ad-media__msg";
      message.textContent = pending;
      zoom.replaceChildren(message);
    } else {
      const image = source.cloneNode();
      // The enlarged view shows the picture itself, as before D-121: not the width its slot on the page asks for.
      image.removeAttribute("srcset");
      image.removeAttribute("sizes");
      image.hidden = false;
      image.loading = "eager";
      zoom.replaceChildren(image);
      guard(image);
    }
    const title = one("#view-title");
    if (title !== null) title.textContent = room ? plain(one("#room-title")) : model;
    if (controls !== null) controls.hidden = room || articles.length < 2;
    const status = one(".ps-controls p");
    if (status !== null) status.textContent = room ? "" : [nameOf(active), groupOf(active), codeOf(active)].filter(Boolean).join(" · ");
  }
  for (const link of [open, roomPhoto]) {
    if (link === null) continue;
    link.addEventListener("click", (event) => {
      if (modified(event) || dialog === null || typeof dialog.showModal !== "function" || !link.hasAttribute("href")) return;
      event.preventDefault();
      opener = link;
      showPhoto();
      dialog.showModal();
    });
  }
  function step(delta) {
    if (articles.length < 2 || active === null) return;
    select(articles[(articles.indexOf(active) + delta + articles.length) % articles.length]);
  }
  for (const button of all("[data-step]")) {
    button.addEventListener("click", () => step(Number(button.dataset.step)));
  }
  function arrows(event) {
    if (event.altKey || event.metaKey || event.ctrlKey) return;
    if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") return;
    if (articles.length < 2) return;
    event.preventDefault();
    step(event.key === "ArrowRight" ? 1 : -1);
  }
  if (open !== null) open.addEventListener("keydown", arrows);
  if (dialog !== null) {
    dialog.addEventListener("keydown", (event) => {
      if (opener === open) arrows(event);
    });
    const close = one(".ps-close");
    if (close !== null) close.addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog || event.target === zoom) dialog.close();
    });
    dialog.addEventListener("close", () => {
      if (zoom !== null) zoom.replaceChildren();
      if (opener !== null) opener.focus({ preventScroll: true });
    });
  }
})();
