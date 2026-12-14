/* The product and available references live in the markup. Only the eleven
   documented choices can change a link, a saved fitting or the enquiry. */
(() => {
  "use strict";
  const sheet = document.querySelector(".tp-wrap");
  const one = (selector, root = sheet) => root.querySelector(selector);
  const all = (selector, root = sheet) => Array.from(root.querySelectorAll(selector));
  const read = node => node.textContent.trim();
  const plainClick = e => !e.button && !e.metaKey && !e.ctrlKey && !e.altKey && !e.shiftKey;
  const site = window.AFD;
  const save = one(".tp-save");
  const copy = one(".tp-copy");
  const manual = one(".tp-manual");
  const done = one(".tp-copied");
  const warning = one(".tp-alert");
  const view = one(".tp-view");
  const photo = one("img", view);
  const chrome = photo.src;
  const zoom = one(".tp-zoomed img");
  const brand = read(one(".tp-brand a"));
  const collection = one("h1").firstChild.textContent.trim();
  const size = read(one(".tp-reach [aria-current]"));
  const built = read(one(".tp-pair > div:last-child dd"));
  const radios = all(".tp-choice input");
  const choices = new Map(radios.map(input => {
    const row = input.closest("label");
    return [input.value, {
      input, name: read(one(".tp-name", row)), code: read(one(".tp-ref", row)),
      swatch: one("img", row).src, ...input.dataset
    }];
  }));
  let selection;
  let timer;

  function guard(img) {
    const frame = img.parentElement;
    const label = document.createElement("span");
    label.className = "ad-media__msg";
    label.textContent = sheet.dataset.pending;
    function update() {
      if (!img.complete) return;
      img.removeAttribute("aria-busy");
      const failed = !img.naturalWidth;
      img.hidden = failed;
      frame.classList.toggle("ad-media--empty", failed);
      if (failed) frame.append(label);
      else label.remove();
    }
    img.addEventListener("load", update);
    img.addEventListener("error", update);
    if (img.complete) update();
  }
  all("img").forEach(guard);

  // Never leave the previous finish visible under a new reference while the next file loads.
  function showFitting(img, choice) {
    img.parentElement.dataset.finish = choice.input.value;
    img.alt = choice.alt;
    if (img.src === choice.photo) return;
    img.setAttribute("aria-busy", "true");
    img.hidden = false;
    img.width = img.height = choice.photo === chrome ? 1200 : 3840;
    img.src = choice.photo;
  }

  // The actual product path belongs in the shortlist, even on the preview stand.
  function choose(id, write = true) {
    const choice = choices.get(id);
    const { input, name, code } = choice;
    const query = "?" + new URLSearchParams({ fin: id });
    const href = sheet.dataset.path + query;
    const label = name + " · " + code + " + " + built;
    const line = [brand + " " + collection, read(one(".tp-type")), size, label].join(" · ");
    selection = { id, href, label, line };
    input.checked = true;
    showFitting(photo, choice);
    showFitting(zoom, choice);
    view.href = choice.photo;
    one(".crumb [data-sku]").textContent = choice.sku;
    for (const caption of all("[data-finish-name]")) caption.textContent = name;
    one(".tp-picked").textContent = name;
    one(".tp-outer dd").textContent = code;
    warning.hidden = manual.hidden = done.hidden = true;
    clearTimeout(timer);
    if (write) {
      const current = new URL(location.href);
      current.searchParams.set("fin", id);
      current.hash = "";
      history.replaceState(history.state, "", current);
    }
    for (const link of all("a[data-model], .tp-collection, .fb-footer-lang a[lang]", document)) {
      link.search = query;
    }
    if (site?.saved?.store) {
      site.saved.toggle(save, {
        variant: "secondary",
        item: {
          kind: "selection", id: sheet.dataset.modelId + "-" + id, href, brand,
          // The shared store accepts catalogue media only. Use its matching swatch until the photos are imported.
          image: choice.photo === chrome ? chrome : choice.swatch,
          name: collection + " · " + code + " + " + built,
          sel: [read(one(".tp-type")), size, name].join(" · ")
        }
      });
      save.hidden = false;
    }
  }

  function restore() {
    const values = new URLSearchParams(location.search).getAll("fin");
    const valid = values.length === 1 && choices.has(values[0]);
    choose(valid ? values[0] : radios[0].value, false);
    warning.hidden = !values.length || valid;
  }
  for (const input of radios) {
    input.hidden = false;
    input.addEventListener("change", () => choose(input.value));
    input.addEventListener("click", () => { if (!warning.hidden) choose(input.value); });
  }
  for (const description of all(".tp-description")) description.classList.add("ad-sr");
  sheet.classList.add("tp-enhanced");
  one(".tp-picked").hidden = one(".tp-outer").hidden = copy.hidden = false;
  restore();
  window.addEventListener("popstate", restore);
  window.addEventListener("pageshow", e => { if (e.persisted) restore(); });

  copy.addEventListener("click", async () => {
    const { line } = selection;
    done.hidden = manual.hidden = true;
    clearTimeout(timer);
    try {
      await navigator.clipboard.writeText(line);
      if (line !== selection.line) return;
      done.hidden = false;
      timer = setTimeout(() => { done.hidden = true; }, 2500);
    } catch {
      if (line !== selection.line) return;
      const field = one("textarea", manual);
      manual.hidden = false;
      field.value = line;
      field.focus();
      field.select();
    }
  });

  // Attach only after a deliberate request. Leave the user's words and any earlier selection intact.
  function enquire(lines, focus = true) {
    const field = document.querySelector('#enquiry textarea[name="message"]');
    if (!field || !site?.enquiry?.prefill) return;
    const { href, label, line } = selection;
    site.enquiry.prefill({ type: "info", focus, context: [{ id: "choice:" + href, href, label }] });
    const current = field.value.split("\n");
    const additions = [line, ...lines].filter(text => !current.includes(text));
    if (!additions.length) return;
    field.value = [field.value, ...additions].filter(Boolean).join("\n");
    field.dispatchEvent(new Event("input", { bubbles: true }));
  }
  one(".tp-ask").addEventListener("click", e => { if (plainClick(e)) enquire([]); });
  const info = document.querySelector('#enquiry input[name="type"][value="info"]');
  info?.addEventListener("click", () => enquire([]));
  if (location.hash === "#enquiry" && warning.hidden && location.search) {
    // Defer a valid deep link until the shared form has started.
    const onReady = () => {
      if (location.hash === "#enquiry" && new URLSearchParams(location.search).get("fin") === selection.id) enquire([], false);
    };
    if (document.readyState === "complete") onReady();
    else window.addEventListener("load", onReady, { once: true });
  }

  const files = all(".tp-files input");
  const toggle = one(".tp-all input");
  const request = one(".tp-files-ask");
  const selected = () => files.filter(input => input.checked);
  function showCount() {
    const n = selected().length;
    toggle.checked = n === files.length;
    toggle.indeterminate = n > 0 && !toggle.checked;
    one("span:first-child", request).hidden = n > 0;
    one("span:last-child", request).hidden = !n;
    one("span span", request).textContent = n;
  }
  one(".tp-all").hidden = false;
  for (const input of files) {
    input.hidden = false;
    input.addEventListener("change", showCount);
  }
  toggle.addEventListener("change", () => {
    for (const input of files) input.checked = toggle.checked;
    showCount();
  });
  showCount();
  request.addEventListener("click", e => {
    if (!plainClick(e)) return;
    const wanted = selected().length ? selected() : files;
    const prefix = read(one(".tp-outer dd")) + " + " + built;
    enquire(wanted.map(input => {
      const row = input.closest("label");
      return prefix + " · " + read(one(".tp-file-name", row)) + " (" + read(one(".type-caption", row)) + ")";
    }));
  });

  const viewer = one(".tp-lightbox");
  if (typeof viewer.showModal !== "function") return;
  const compare = one(".tp-compare-box");
  const open = one(".tp-compare");
  for (const dialog of [viewer, compare]) {
    one(".tp-close", dialog).addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", e => {
      if (e.target !== dialog) return;
      const box = dialog.getBoundingClientRect();
      if (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom) dialog.close();
    });
    dialog.addEventListener("close", () => (dialog === viewer ? view : open).focus({ preventScroll: true }));
  }
  view.addEventListener("click", e => {
    if (!plainClick(e)) return;
    e.preventDefault();
    viewer.showModal();
  });

  // Preview two whole fittings without applying either one until Select is pressed.
  const sides = all(".tp-sample");
  const selectors = all(".tp-sample select");
  function display() {
    sides.forEach((side, i) => {
      const choice = choices.get(selectors[i].value);
      const { name, swatch, code } = choice;
      showFitting(one(".tp-product img", side), choice);
      one(".tp-swatch img", side).src = swatch;
      one(".tp-value", side).textContent = name;
      one(".tp-sample-code > span:last-child", side).textContent = code;
      one(".tp-use span", side).textContent = name;
      for (const option of selectors[i].options) option.disabled = option.value === selectors[1-i].value;
    });
  }
  for (const side of sides) {
    one("select", side).addEventListener("change", display);
    one(".tp-use", side).addEventListener("click", () => {
      choose(one("select", side).value);
      compare.close();
    });
  }
  open.hidden = false;
  open.addEventListener("click", () => {
    const second = selectors[1].value;
    if (second === selection.id) selectors[1].value = radios.find(input => input.value !== second).value;
    selectors[0].value = selection.id;
    display();
    compare.showModal();
  });
})();
