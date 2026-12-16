/* A single ceramic finish per piece. Only caption-verified views carry a finish key. */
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
  const current = one(".sp-current");
  const names = one(".sp-names");
  const code = one("[data-code]");
  const baseCode = code?.textContent;
  let index = 0;
  let selected = choices.find(r => r.checked);
  const finishName = () => selected?.parentNode.querySelector(".sp-name").textContent || "";
  const matches = id => choices.find(choice => choice.value === id);

  const site = window.AFD;
  const save = one(".sp-save");
  const model = site?.island(save)?.item;
  const warning = one(".sp-unavailable");
  const query = () => selected ? "?" + new URLSearchParams({ fin: selected.value }) : "";

  // A shortlist can contain two finishes of the same model independently.
  function syncSave() {
    if (!model || !site?.saved?.store) return;
    let item = model;
    if (selected) {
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
    const fallback = !linked && !!selected;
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
    if (event.ctrlKey || event.altKey || event.metaKey || !["ArrowLeft", "ArrowRight"].includes(event.key)) return;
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
      if (frame.parentNode.contains(selected)) show(index);
    }
    if (frame === shots[index]) {
      show(reference);
      syncSave();
    }
  }
  page.classList.add("sp-ready");
  const params = new URL(location.href).searchParams.getAll("fin");
  const opening = params.length === 1 && matches(params[0]);
  if (warning) warning.hidden = params.length === 0 || !!opening;
  apply(opening || selected, false);
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", syncSave, { once: true });
  if (opening && location.hash === "#enquiry") {
    window.addEventListener("load", () => request("", false), { once: true });
  }
  for (const image of all(".sp-shot > img, .sp-thumb img, .sp-option img, .sp-related img")) {
    if (image.complete && !image.naturalWidth) missingImage(image);
    else image.addEventListener("error", () => missingImage(image), { once: true });
  }
})();
