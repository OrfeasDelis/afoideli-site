/* One finish per part. Only caption-verified views carry a finish key. */
(() => {
  "use strict";
  const page = document.querySelector("main.sp");
  if (!page) return;
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const ordinary = e => !e.button && !e.altKey && !e.shiftKey && !e.ctrlKey && !e.metaKey;
  const gallery = one(".sp-gallery");
  const track = one(".sp-track");
  const shots = all(".sp-shot");
  const thumbs = all(".sp-thumb");
  const caption = one("[data-caption]");
  const reference = Number(gallery.dataset.reference);
  const viewer = one(".sp-dialog");
  const full = one(".sp-full");
  const choices = all('input[name="finish"]');
  const fit = one(".sp-fit");
  const parts = fit ? ["basin", "cabinet"] : [];
  const pair = {};
  const nameOf = input => one(".sp-name", input.parentNode).textContent;
  const matchesPair = shot => fit && parts.every(key => pair[key]?.value === shot.dataset[key]);
  const partName = key => one("#" + key + "-title").textContent;
  const current = one(".sp-current");
  const names = one(".sp-names");
  const code = one("[data-code]");
  const baseCode = code?.textContent;
  let index = 0;
  let selected = choices.find(r => r.checked);
  const finishName = () => {
    if (!fit) return selected ? nameOf(selected) : "";
    const material = one(".sp-group-name", pair.cabinet.closest(".sp-group")).textContent;
    return partName("basin") + " · " + nameOf(pair.basin) + " / " +
      partName("cabinet") + " · " + material + " · " + nameOf(pair.cabinet);
  };
  const matches = id => choices.find(choice => choice.value === id);

  const site = window.AFD;
  const save = one(".sp-save");
  const model = site?.island(save)?.item;
  const warning = one(".sp-unavailable");
  function query() {
    if (fit) return "?" + new URLSearchParams(parts.map(key => [key, pair[key].value]));
    return selected ? "?" + new URLSearchParams({ fin: selected.value }) : "";
  }

  // A shortlist can contain two finishes of the same model independently.
  function syncSave() {
    if (!model || !site?.saved?.store) return;
    let item = model;
    if (fit) {
      const own = shots.find(s => matchesPair(s) && !s.classList.contains("ad-media--empty"));
      item = {
        ...model, kind: "selection", id: [model.id, ...parts.map(key => pair[key].value)].join("-"),
        href: model.href + query(), sel: finishName(), image: own?.href || model.image
      };
    } else if (selected) {
      const own = shots.find(s => s.dataset.finish === selected.value && !s.classList.contains("ad-media--empty"));
      const sample = one(".sp-sample img", selected.parentNode);
      item = {
        ...model, kind: "selection", id: model.id + "-" + selected.value,
        href: model.href + query(), sel: [code?.textContent, finishName()].filter(Boolean).join(" · "),
        image: own?.href || sample?.src || model.image
      };
    }
    site.saved.toggle(save, { item });
    save.setAttribute("aria-pressed", String(site.saved.store.has(item.id)));
  }

  function choose(radio, remember) {
    selected = radio;
    if (radio) radio.checked = true;
    if (current) current.textContent = finishName();
    if (code) code.textContent = radio?.dataset.code || baseCode;
    syncSave();
    if (remember && warning) warning.hidden = true;
    if (!radio) return;
    const url = new URL(location.href);
    url.searchParams.set("fin", radio.value);
    url.hash = "";
    if (remember) history.replaceState(history.state, "", url);
    for (const link of document.querySelectorAll(".fb-footer-lang a")) {
      link.search = query();
    }
    for (const link of all("a[data-matches]")) {
      link.search = link.dataset.matches.split(" ").includes(radio.value) ? query() : "";
    }
  }

  function show(n) {
    index = (n + shots.length) % shots.length;
    const shot = shots[index];
    const linked = matches(shot.dataset.finish);
    if (linked && linked !== selected) choose(linked, true);
    shots.forEach((s, i) => { s.hidden = i !== index; });
    thumbs.forEach((button, i) => button.setAttribute("aria-current", String(i === index)));
    const count = String(index + 1).padStart(2, "0") + " / " + String(shots.length).padStart(2, "0");
    for (const label of all("[data-count]")) label.textContent = count;
    const missing = shot.classList.contains("ad-media--empty");
    const fallback = fit ? !matchesPair(shot) : !linked && !!selected;
    const label = missing ? one(".sp-sheet").dataset.pending
      : fallback ? shot.dataset.subject + " · " + caption.dataset.fallback : shot.dataset.subject;
    // Separate the manufacturer's sample from the neutral photograph.
    const proof = one(".sp-proof", shot);
    if (proof) {
      proof.hidden = missing || !selected;
      const sample = selected && one(".sp-sample:not([hidden]) img", selected.parentNode);
      const frame = one(".sp-sample", proof);
      frame.hidden = !sample;
      if (sample) {
        const image = sample.cloneNode();
        image.loading = "eager";
        frame.replaceChildren(image);
      }
      one("[data-sample]", proof).textContent = finishName();
      if (!shot.dataset.label) shot.dataset.label = shot.getAttribute("aria-label");
      const suffix = proof.hidden ? "" : " · " + finishName() + " " + caption.dataset.fallback;
      shot.setAttribute("aria-label", shot.dataset.label + suffix);
    }
    caption.hidden = false;
    caption.classList.toggle("sp-reference", (fallback && !proof) || missing);
    caption.textContent = count + " · " + label;
    if (viewer.open) {
      one("[data-subject-name]").textContent = label;
      if (missing) full.replaceChildren();
      else {
        const image = one("img", shot).cloneNode();
        image.loading = "eager";
        full.replaceChildren(image);
      }
    }
  }
  // The working preview layers the two actual samples over a separate neutral view.
  // Never apply them to the maker's gallery or save a simulation as a photograph.
  function setView(preview) {
    const pinned = !fit.hidden && !preview && matchMedia("(max-width: 760px)").matches;
    fit.hidden = !preview;
    track.hidden = preview;
    one("figcaption", gallery).hidden = preview;
    if (pinned && gallery.getBoundingClientRect().top < 0) gallery.scrollIntoView({ block: "start" });
    for (const button of all("[data-view]")) {
      button.setAttribute("aria-pressed", String(preview === (button.dataset.view === "fit")));
    }
  }

  function applyPair(remember, preview) {
    for (const key of parts) {
      const radio = one('input[name="' + key + '"]:checked');
      pair[key] = radio;
      for (const label of all('[data-value="' + key + '"]')) label.textContent = nameOf(radio);
      const layer = one('[data-layer="' + key + '"]');
      const sample = one(".sp-sample:not([hidden]) img", radio.parentNode);
      const wood = radio.value.startsWith("wooden-cabinet-");
      layer.classList.toggle("sp-grain", wood);
      if (!sample) layer.replaceChildren();
      else if (one("img", layer)?.src !== sample.src) {
        if (wood) {
          const panel = document.createElement("span");
          panel.append(sample.cloneNode());
          layer.replaceChildren(panel, panel.cloneNode(true), panel.cloneNode(true));
        } else layer.replaceChildren(sample.cloneNode());
      }
    }
    const photo = shots.findIndex(s => matchesPair(s) && !s.classList.contains("ad-media--empty"));
    const ready = !one(".sp-elevation > img").hidden && all(".sp-mask:has(img)").length === parts.length;
    one('[data-view="fit"]').disabled = !ready;
    show(photo < 0 ? reference : photo);
    setView(ready && (preview || photo < 0));
    if (remember) {
      warning.hidden = true;
      const url = new URL(location.href);
      for (const key of parts) url.searchParams.set(key, pair[key].value);
      url.hash = "";
      history.replaceState(history.state, "", url);
    }
    for (const link of all(".fb-footer-lang a, a[data-pair-link]", document)) link.search = query();
    syncSave();
    if (generated) request("", false);
    // Keep the active swatch below the pinned preview on a phone.
    if (remember && !fit.hidden && matchMedia("(max-width: 760px)").matches && getComputedStyle(gallery).position === "sticky") {
      const active = document.activeElement;
      if (active?.closest(".sp-option") && active.getBoundingClientRect().top < gallery.getBoundingClientRect().bottom) {
        active.scrollIntoView({ block: "start", behavior: "instant" });
      }
    }
  }

  function startPair() {
    const params = new URL(location.href).searchParams;
    for (const key of parts) {
      const values = params.getAll(key);
      const radios = all('input[name="' + key + '"]');
      const radio = values.length === 1 && radios.find(r => r.value === values[0]);
      if (radio) radio.checked = true;
      else if (values.length) warning.hidden = false;
      for (const input of radios) {
        input.hidden = false;
        input.addEventListener("change", () => applyPair(true, !fit.hidden));
        input.addEventListener("click", () => {
          if (input === pair[key] && (fit.hidden || !warning.hidden)) applyPair(true, true);
        });
      }
    }
    one(".sp-views").hidden = false;
    for (const button of all("[data-view]")) {
      button.addEventListener("click", () => {
        if (button.dataset.view === "photo" && !fit.hidden) show(0);
        setView(button.dataset.view === "fit");
      });
    }
    one(".sp-reset").addEventListener("click", () => {
      for (const radio of all(".sp-option input[checked]")) radio.checked = true;
      applyPair(true, false);
      one('[data-view="photo"]').focus({ preventScroll: true });
    });
    applyPair(false, false);
  }

  function apply(radio, remember = true) {
    choose(radio, remember);
    const photo = shots.findIndex(s => s.dataset.finish === radio?.value && !s.classList.contains("ad-media--empty"));
    show(photo < 0 ? reference : photo);
  }
  for (const r of choices) {
    r.hidden = false;
    r.addEventListener("change", () => apply(r));
    r.addEventListener("click", () => {
      if (r === selected && (shots[index].dataset.finish !== r.value || !warning.hidden)) apply(r);
    });
  }
  if (names) {
    names.hidden = false;
    names.addEventListener("click", () => {
      const expanded = one("#palette").classList.toggle("sp-expanded");
      names.setAttribute("aria-expanded", String(expanded));
    });
  }

  // Only deliberate input changes the finish, never a resize or scroll adjustment.
  one(".sp-gallery-bar").hidden = shots.length < 2;
  for (const button of all("[data-step]")) {
    button.addEventListener("click", () => show(index + Number(button.dataset.step)));
  }
  thumbs.forEach((button, i) => button.addEventListener("click", () => show(i)));
  let swipe;
  track.addEventListener("pointerdown", event => {
    if (event.pointerType === "mouse" || !event.isPrimary) return;
    swipe = { x: event.clientX, y: event.clientY, id: event.pointerId };
  });
  track.addEventListener("pointercancel", () => { swipe = null; });
  track.addEventListener("pointerup", event => {
    if (swipe?.id !== event.pointerId) return;
    const dx = event.clientX - swipe.x;
    const dy = event.clientY - swipe.y;
    swipe = null;
    if (Math.abs(dx) > Math.max(40, Math.abs(dy))) show(index + (dx < 0 ? 1 : -1));
  });
  gallery.addEventListener("keydown", event => {
    if (track.hidden || event.ctrlKey || event.altKey || event.metaKey || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
    event.preventDefault();
    show(index + (event.key === "ArrowRight" ? 1 : -1));
    if (track.contains(event.target)) shots[index].focus({ preventScroll: true });
    if (thumbs.includes(event.target)) thumbs[index].focus({ preventScroll: true });
  });
  if (typeof viewer.showModal === "function") {
    shots.forEach((shot, i) => {
      shot.setAttribute("aria-haspopup", "dialog");
      shot.addEventListener("click", event => {
        if (!ordinary(event)) return;
        event.preventDefault();
        viewer.showModal();
        show(i);
      });
    });
    one("[data-close]").addEventListener("click", () => viewer.close());
    viewer.addEventListener("click", event => {
      if (event.target !== viewer) return;
      const rect = viewer.getBoundingClientRect();
      if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) viewer.close();
    });
    viewer.addEventListener("close", () => {
      full.replaceChildren();
      shots[index].focus({ preventScroll: true });
    });
  }


  const copy = one("[data-copy]");
  if (copy && navigator.clipboard) {
    copy.hidden = false;
    let timer;
    copy.addEventListener("click", async () => {
      try {
        await navigator.clipboard.writeText(code.textContent);
        const status = one(".sp-copied");
        status.textContent = copy.dataset.copied;
        clearTimeout(timer);
        timer = setTimeout(() => { status.textContent = ""; }, 1600);
      } catch {
        const range = document.createRange();
        range.selectNodeContents(code);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
      }
    });
  }

  // Requests keep the site's product context and any text the visitor already wrote.
  if (site?.saved?.store) {
    for (const button of all('[data-afd="SaveToggle"]')) button.hidden = false;
  }
  const requested = new Set();
  let generated = "";
  function request(file = "", focus = true) {
    const field = one('#enquiry textarea[name="message"]');
    if (!field) return;
    // Replace only our own untouched line. Keep the visitor's edits.
    const kept = field.value.split("\n").filter(line => !generated || line !== generated);
    if (file) requested.add(file);
    const title = model?.name || one(".sp-head h1").textContent.trim();
    generated = [one(".sp-brand").textContent, title, code?.textContent, finishName(), ...requested]
      .filter(Boolean).join(" · ");
    const draft = kept.join("\n").replace(/\n+$/u, "");
    field.value = (draft ? draft + "\n" : "") + generated + "\n";
    field.dispatchEvent(new Event("input", { bubbles: true }));
    if (focus) site?.enquiry?.prefill({ type: "info", context: [], focus: true });
  }
  for (const link of all("[data-request]")) {
    link.addEventListener("click", event => {
      if (ordinary(event)) request(link.closest(".sp-files") ? link.textContent.trim() : "");
    });
  }
  for (const input of all('#enquiry input[name="type"]')) {
    input.addEventListener("click", () => request("", false));
  }

  function missingImage(image) {
    const frame = image.parentNode;
    image.hidden = true;
    frame.classList.add("ad-media--empty");
    if (frame.matches(".sp-shot, .ad-media")) {
      const message = document.createElement("span");
      message.className = "ad-media__msg";
      message.textContent = one(".sp-sheet").dataset.pending;
      frame.append(message);
    }
    if (frame.matches(".sp-sample")) {
      frame.hidden = true;
      if (fit && one("input", frame.parentNode).checked) applyPair(false, false);
      else if (frame.parentNode.contains(selected)) show(index);
    }
    if (frame.matches(".sp-elevation")) applyPair(false, false);
    if (frame === shots[index]) {
      show(reference);
      syncSave();
    }
  }
  page.classList.add("sp-ready");
  const params = new URL(location.href).searchParams.getAll("fin");
  const opening = params.length === 1 && matches(params[0]);
  if (fit) startPair();
  else {
    if (warning) warning.hidden = params.length === 0 || !!opening;
    apply(opening || selected, false);
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", syncSave, { once: true });
  if ((fit || opening) && location.hash === "#enquiry") {
    window.addEventListener("load", () => request("", false), { once: true });
  }
  for (const image of all(".sp-shot > img, .sp-thumb img, .sp-option img, .sp-related img, .sp-elevation > img")) {
    if (image.complete && !image.naturalWidth) missingImage(image);
    else image.addEventListener("error", () => missingImage(image), { once: true });
  }
})();
