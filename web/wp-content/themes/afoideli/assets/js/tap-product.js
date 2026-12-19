/*
 * Afoi Deli theme: tap-product.js, loaded on the tap product family's pages only, after the theme's own scripts
 * (inc/tap-product.php, through the filter afoideli_page_scripts). The page is complete without it: every finish with
 * its name and reference, the parts, the specifications and the files are in the HTML the server sends, which also
 * opens on the finish of the address (`?fin=`). This is the approved proposal's script
 * (docs/design/proposals/tap-product/proposal.js) ported to the template's markup:
 *   - the finish chooser: the photograph, its alternative text, the caption, the enlarged view, the external reference,
 *     the address (`?fin=`), the other language's link, the sibling links, the saved item and the request follow it;
 *   - a finish's own photograph, else the product's own picture, else the placeholder: never another finish's photograph;
 *   - the comparison of two finishes, applied only by «Επιλογή»;
 *   - copy the references; enquire about the product in its finish; request several files at once.
 * It reads only what the server sent; it names no record and no word of its own: every word it writes is read from the
 * page. Plain script, no library. Nothing throws when a piece of the page is missing.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const sheet = d.querySelector(".tp-wrap");
  if (sheet === null) return;

  const one = (selector, root = sheet) => (root === null || root === undefined ? null : root.querySelector(selector));
  const all = (selector, root = sheet) => (root === null || root === undefined ? [] : Array.from(root.querySelectorAll(selector)));
  const read = (node) => (node === null ? "" : node.textContent.replace(/\s+/gu, " ").trim());
  const plainClick = (e) => !e.button && !e.metaKey && !e.ctrlKey && !e.altKey && !e.shiftKey;
  const site = () => w.AFD || {};
  const data = sheet.dataset;
  const pending = data.pending || "";
  const brand = data.brand || "";
  const title = data.title || "";
  const built = data.built || "";
  const reach = data.reach || "";
  const type = read(one(".tp-type"));
  const general = data.general ? { src: data.general, srcset: data.generalSrcset || "", width: data.generalWidth, height: data.generalHeight, alt: data.generalAlt || "" } : null;
  const save = one(".tp-save");
  const copy = one(".tp-copy");
  const manual = one(".tp-manual");
  const done = one(".tp-copied");
  const warning = one(".tp-alert");
  const view = one(".tp-view");
  const frame = one(".tp-product", view);
  const zoomFrame = one(".tp-zoomed .tp-product");
  const outer = one(".tp-outer dd");
  const radios = all(".tp-choice input");
  const choices = new Map(
    radios.map((input) => {
      const row = input.closest("label");
      return [
        input.value,
        {
          input,
          id: input.value,
          name: read(one(".tp-name", row)),
          code: read(one(".tp-ref", row)),
          swatch: input.dataset.swatch || "",
          photo: input.dataset.photo ? { src: input.dataset.photo, srcset: input.dataset.photoSrcset || "", width: input.dataset.width, height: input.dataset.height, alt: input.dataset.alt || "" } : null,
        },
      ];
    }),
  );
  let selection = null;
  let timer;

  /** A picture that fails shows the theme's placeholder in its frame. */
  function guard(img) {
    const holder = img.parentElement;
    if (holder === null) return;
    const label = d.createElement("span");
    label.className = "ad-media__msg";
    label.textContent = pending;
    function update() {
      if (!img.complete) return;
      img.removeAttribute("aria-busy");
      const failed = !img.naturalWidth;
      img.hidden = failed;
      holder.classList.toggle("ad-media--empty", failed);
      if (failed) holder.append(label);
      else label.remove();
      // A swatch that fails leaves its finish's name in view (the proposal: "Keep text if the sample fails").
      const description = holder.classList.contains("tp-disc") ? holder.parentElement.querySelector(".tp-description") : null;
      if (description !== null && failed && sheet.classList.contains("tp-enhanced")) {
        description.classList.remove("ad-sr");
        description.classList.add("tp-named");
        const ref = description.querySelector(".tp-ref");
        if (ref !== null) ref.classList.add("ad-sr");
        label.classList.add("ad-sr");
      }
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  for (const img of all(".tp-product img, .tp-disc img, .tp-shape img, .tp-room img")) guard(img);

  /** The picture of a finish: its own photograph, else the product's own picture, else none. */
  const pictureOf = (choice) => (choice === null ? general : choice.photo || general);

  /**
   * Shows a picture in a frame, or the placeholder. The previous picture is hidden while the next one loads, so that a
   * finish is never seen under another finish's name.
   */
  function showIn(holder, picture, finish) {
    if (holder === null) return;
    holder.dataset.finish = finish || "";
    let img = one("img", holder);
    if (picture === null) {
      holder.replaceChildren();
      const label = d.createElement("span");
      label.className = "ad-media__msg";
      label.textContent = pending;
      holder.append(label);
      holder.classList.add("ad-media--empty");
      return;
    }
    if (img === null) {
      img = d.createElement("img");
      img.decoding = "async";
      holder.replaceChildren(img);
      guard(img);
    }
    holder.classList.remove("ad-media--empty");
    for (const msg of all(".ad-media__msg", holder)) msg.remove();
    img.alt = picture.alt;
    if (img.getAttribute("src") === picture.src) {
      img.hidden = false;
      return;
    }
    img.setAttribute("aria-busy", "true");
    img.hidden = false;
    if (picture.width && picture.height) {
      img.width = Number(picture.width);
      img.height = Number(picture.height);
    }
    // The widths the server printed for this picture (D-121), with the frame's sizes where it states them.
    if (picture.srcset) {
      if (holder.dataset.sizes) img.sizes = holder.dataset.sizes;
      img.srcset = picture.srcset;
    } else img.removeAttribute("srcset");
    img.src = picture.src;
  }

  /** The line a copy, a request and a file request carry: «Fantini Nostromo · <type> · <projection> · <finish> · <codes>». */
  function describe(choice) {
    const code = choice === null ? data.name || "" : choice.code;
    const codes = [code, built].filter(Boolean).join(" + ");
    const label = choice === null ? codes : [choice.name, codes].filter(Boolean).join(" · ");
    // The chip names the product in its finish as the email does: «Fantini Nostromo 5002E013B+4400M111A · <finish> · <codes>».
    const chip = [data.chip || "", label].filter(Boolean).join(" · ");
    return { codes, label, chip, line: [[brand, title].filter(Boolean).join(" "), type, reach, label].filter(Boolean).join(" · ") };
  }

  // ---------------------------------------------------------------------------------------------- the finish

  function choose(id, write = true) {
    const choice = choices.get(id) || null;
    const query = choice === null ? "" : "?" + new URLSearchParams({ fin: id }).toString();
    const href = (data.path || "") + query;
    const { codes, label, line, chip } = describe(choice);
    selection = { id, href, label, line, codes, choice, chip };
    if (choice !== null) choice.input.checked = true;
    const picture = pictureOf(choice);
    const own = choice !== null && choice.photo !== null;
    showIn(frame, picture, id);
    if (view !== null) {
      if (picture !== null) view.href = picture.src;
      else view.removeAttribute("href");
    }
    if (zoomFrame !== null && one(".tp-lightbox") && one(".tp-lightbox").open) showIn(zoomFrame, picture, id);
    for (const caption of all(".tp-shown")) {
      caption.hidden = !own;
      caption.textContent = own ? (data.finishOf || "%s").replace("%s", choice.name) : "";
    }
    const picked = one(".tp-picked");
    if (picked !== null && choice !== null) picked.textContent = choice.name;
    if (outer !== null) outer.textContent = choice === null ? data.name || "" : choice.code || data.name || "";
    if (warning !== null && write) warning.hidden = true;
    if (manual !== null) manual.hidden = true;
    if (done !== null) done.hidden = true;
    clearTimeout(timer);
    if (write && choice !== null) {
      const current = new URL(w.location.href);
      current.searchParams.delete("fin");
      current.searchParams.set("fin", id);
      current.hash = "";
      w.history.replaceState(w.history.state, "", current);
    }
    // The finish travels to the sibling links, the collection and the other language, as a selection on those pages.
    for (const link of all("a[data-model], .fb-footer-lang a[lang]", d)) {
      if (link.getAttribute("aria-current") === "true") continue;
      // A sibling keeps the finish only where its own record lists it.
      const keeps = link.dataset.fins === undefined || link.dataset.fins.split(" ").includes(id);
      link.search = keeps ? query : "";
    }
    const store = site().saved;
    if (save !== null && store && store.store && choice !== null) {
      const item = {
        kind: "selection",
        id: (data.modelId || "") + "-" + id,
        href,
        brand,
        name: title + " · " + codes,
        sel: [type, reach, choice.name].filter(Boolean).join(" · "),
      };
      // The saved list shows the finish's own photograph, else its swatch: never another finish's photograph.
      const image = choice.photo ? choice.photo.src : choice.swatch;
      if (image) item.image = image;
      store.toggle(save, { variant: "secondary", item });
    }
  }

  function restore() {
    const params = new URLSearchParams(w.location.search);
    const values = params.getAll("fin");
    // An array value (`fin[]=chrome`) names no finish: it is answered as an unknown one, with the notice.
    for (const key of params.keys()) if (key.startsWith("fin[")) values.push("");
    const valid = values.length === 1 && choices.has(values[0]) && !choices.get(values[0]).input.disabled;
    const opening = radios.find((input) => input.defaultChecked) || radios[0];
    if (opening !== undefined) choose(valid ? values[0] : opening.value, false);
    if (warning !== null) warning.hidden = values.length === 0 || valid;
  }

  if (save !== null && site().saved && site().saved.store) save.hidden = false;
  if (radios.length > 0) {
    for (const input of radios) {
      input.hidden = false;
      input.addEventListener("change", () => choose(input.value));
      input.addEventListener("click", () => {
        if (warning !== null && !warning.hidden) choose(input.value);
      });
    }
    // A finish with a swatch is named by its disc and read aloud; one without keeps its name visible under its control.
    for (const description of all(".tp-description")) {
      if (description.classList.contains("tp-named")) {
        const ref = one(".tp-ref", description);
        if (ref !== null) ref.classList.add("ad-sr");
      } else description.classList.add("ad-sr");
    }
    const picked = one(".tp-picked");
    if (picked !== null) picked.hidden = false;
    restore();
    w.addEventListener("popstate", restore);
    w.addEventListener("pageshow", (e) => {
      if (e.persisted) restore();
    });
  } else {
    selection = { id: "", href: data.path || "", ...describe(null) };
  }
  sheet.classList.add("tp-enhanced");
  if (copy !== null) copy.hidden = false;

  // ---------------------------------------------------------------------------------------------- copy

  if (copy !== null) {
    copy.addEventListener("click", async () => {
      const { line } = selection;
      if (done !== null) done.hidden = true;
      if (manual !== null) manual.hidden = true;
      clearTimeout(timer);
      try {
        await w.navigator.clipboard.writeText(line);
        if (line !== selection.line || done === null) return;
        done.hidden = false;
        timer = setTimeout(() => {
          done.hidden = true;
        }, 2500);
      } catch {
        if (line !== selection.line || manual === null) return;
        const field = one("textarea", manual);
        manual.hidden = false;
        field.value = line;
        field.focus();
        field.select();
      }
    });
  }

  // ---------------------------------------------------------------------------------------------- the request band

  /**
   * Attaches the product in its finish to the band and adds the lines to the visitor's own message. One choice per
   * product: a chip of this product in another finish, and the lines this page wrote for it, are replaced; whatever the
   * visitor typed stays as it is. The written lines end with a line break, so that typing starts on a line of its own.
   * Never sends.
   */
  const written = new Set();
  function enquire(lines, focus = true) {
    const enquiry = site().enquiry;
    if (!enquiry || typeof enquiry.prefill !== "function") return;
    const { href, chip, line } = selection;
    const own = "choice:" + (data.path || "") + "?";
    for (const form of Array.isArray(enquiry.forms) ? enquiry.forms : []) {
      const context = form && form.state && Array.isArray(form.state.context) ? form.state.context : [];
      const stale = context.map((item, index) => ({ item, index })).filter(({ item }) => typeof item.id === "string" && item.id.startsWith(own) && item.id !== "choice:" + href);
      if (stale.length === 0) continue;
      const band = d.querySelector('#enquiry [data-afd="LiveEnquiryForm"]');
      const buttons = band === null ? [] : Array.from(band.querySelectorAll(".site-enquiry__about .ad-chiprow > li > button"));
      // The band removes a chip when its button is pressed; from the last, so that the places of the others stand.
      for (const { index } of stale.reverse()) if (buttons[index]) buttons[index].click();
    }
    enquiry.prefill({ type: "info", focus, context: [{ id: "choice:" + href, href, label: chip }] });
    const field = d.querySelector('#enquiry textarea[name="message"]');
    if (field === null) return;
    const additions = [line, ...lines].filter(Boolean);
    const present = field.value.split("\n");
    // The same request again changes nothing.
    if (additions.length === written.size && additions.every((text) => written.has(text) && present.includes(text))) return;
    const kept = present.filter((text) => !written.has(text));
    written.clear();
    for (const text of additions) written.add(text);
    const typed = kept.join("\n").replace(/\n+$/u, "");
    field.value = (typed ? typed + "\n" : "") + additions.join("\n") + "\n";
    field.dispatchEvent(new Event("input", { bubbles: true }));
  }
  const ask = one(".tp-ask");
  if (ask !== null) {
    ask.addEventListener("click", (e) => {
      if (plainClick(e)) enquire([]);
    });
  }
  const info = d.querySelector('#enquiry input[name="type"][value="info"]');
  if (info !== null) info.addEventListener("click", () => enquire([], false));
  if (w.location.hash === "#enquiry" && w.location.search && (warning === null || warning.hidden)) {
    // A valid address that opens on the band: attach the finish once the shared form has started.
    const onReady = () => {
      if (w.location.hash === "#enquiry" && new URLSearchParams(w.location.search).get("fin") === selection.id) enquire([], false);
    };
    if (d.readyState === "complete") onReady();
    else w.addEventListener("load", onReady, { once: true });
  }

  // ---------------------------------------------------------------------------------------------- the files

  const files = all(".tp-files input[type=checkbox]");
  const toggleAll = one(".tp-all input");
  const request = one(".tp-files-ask");
  const selected = () => files.filter((input) => input.checked);
  function showCount() {
    if (request === null) return;
    const n = selected().length;
    if (toggleAll !== null) {
      toggleAll.checked = n === files.length;
      toggleAll.indeterminate = n > 0 && !toggleAll.checked;
    }
    const [plain, counted] = all(":scope > span", request);
    if (plain) plain.hidden = n > 0;
    if (counted) {
      counted.hidden = !n;
      const number = one("span", counted);
      if (number !== null) number.textContent = String(n);
    }
  }
  if (toggleAll !== null) {
    one(".tp-all").hidden = false;
    toggleAll.addEventListener("change", () => {
      for (const input of files) input.checked = toggleAll.checked;
      showCount();
    });
  }
  for (const input of files) {
    input.hidden = false;
    input.addEventListener("change", showCount);
  }
  showCount();
  if (request !== null) {
    request.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      const wanted = selected().length ? selected() : files;
      enquire(
        wanted.map((input) => {
          const row = input.closest("label");
          const kind = read(one(".type-caption", row));
          return selection.codes + " · " + read(one(".tp-file-name", row)) + (kind ? " (" + kind + ")" : "");
        }),
      );
    });
  }

  // ---------------------------------------------------------------------------------------------- the views

  const viewer = one(".tp-lightbox");
  if (viewer === null || typeof viewer.showModal !== "function") return;
  const compare = one(".tp-compare-box");
  const open = one(".tp-compare");
  for (const dialog of [viewer, compare]) {
    if (dialog === null) continue;
    const close = one(".tp-close", dialog);
    if (close !== null) close.addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (e) => {
      if (e.target !== dialog) return;
      const box = dialog.getBoundingClientRect();
      if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) dialog.close();
    });
    dialog.addEventListener("close", () => {
      const back = dialog === viewer ? view : open;
      if (back !== null) back.focus({ preventScroll: true });
    });
  }
  if (view !== null) {
    view.addEventListener("click", (e) => {
      if (!plainClick(e)) return;
      e.preventDefault();
      const picture = pictureOf(selection.choice || null);
      if (picture === null) return;
      showIn(zoomFrame, picture, selection.id);
      viewer.showModal();
    });
  }

  // Two whole fittings side by side; nothing is applied until «Επιλογή» is pressed.
  if (compare === null || open === null || radios.length < 2) return;
  const sides = all(".tp-sample", compare);
  const selectors = all(".tp-sample select", compare);
  function display() {
    sides.forEach((side, i) => {
      const choice = choices.get(selectors[i].value);
      if (!choice) return;
      showIn(one(".tp-product", side), choice.photo, choice.id);
      const swatch = one(".tp-swatch", side);
      if (swatch !== null) {
        swatch.replaceChildren();
        swatch.classList.toggle("ad-media--empty", !choice.swatch);
        if (choice.swatch) {
          const img = d.createElement("img");
          img.alt = "";
          img.width = img.height = 300;
          img.src = choice.swatch;
          swatch.append(img);
        }
      }
      const value = one(".tp-value", side);
      if (value !== null) value.textContent = choice.name;
      const code = one(".tp-sample-code > span:last-child", side);
      if (code !== null) code.textContent = choice.code;
      const use = one(".tp-use .ad-sr", side);
      if (use !== null) use.textContent = choice.name;
      for (const option of selectors[i].options) option.disabled = option.value === selectors[1 - i].value || (choices.get(option.value) && choices.get(option.value).input.disabled);
    });
  }
  for (const side of sides) {
    const select = one("select", side);
    if (select !== null) select.addEventListener("change", display);
    const use = one(".tp-use", side);
    if (use !== null) {
      use.addEventListener("click", () => {
        choose(select.value);
        compare.close();
      });
    }
  }
  // The second side opens on the next finish with a photograph of its own, else the next finish; it is kept on a reopening
  // while it differs from the chosen one.
  let second = "";
  open.hidden = false;
  open.addEventListener("click", () => {
    const ids = radios.filter((input) => !input.disabled).map((input) => input.value);
    if (!second || second === selection.id || !ids.includes(second)) {
      const after = ids.slice(ids.indexOf(selection.id) + 1).concat(ids.slice(0, ids.indexOf(selection.id)));
      second = after.find((id) => choices.get(id).photo !== null) || after[0] || "";
    }
    selectors[0].value = selection.id;
    selectors[1].value = second;
    display();
    compare.showModal();
  });
  if (selectors[1]) selectors[1].addEventListener("change", () => (second = selectors[1].value));
})();
