/* Enhance the two complete HTML lists. The theme owns shortlist actions. */
(() => {
  "use strict";
  const root = document.querySelector(".tc");
  const one = selector => root.querySelector(selector);
  const all = selector => [...root.querySelectorAll(selector)];
  const tabs = all('[role="tab"]');
  const panels = tabs.map(tab => document.getElementById(tab.getAttribute("aria-controls")));
  const uses = all(".tc-use");
  const brands = all("[name=maker]");
  const series = one("#series");
  const query = one("#reference");
  const filters = one("#filters");
  const criteria = one("#criteria");
  const active = one(".tc-active");
  const chips = one(".ad-chiprow");
  const more = one("#more");
  const dialog = one(".tc-preview");
  const greek = document.documentElement.lang === "el";
  const label = (el, en) => greek ? el : en;
  const pageSize = 12;
  let limit = pageSize;
  let view = 0;
  let matches = [];

  // Accept a pasted maker reference with or without spaces and punctuation.
  const norm = text => text.toLowerCase().normalize("NFD").replace(/[\p{M}\p{P}\p{Z}\s+]/gu, "");
  const products = all("#products article").map(card => {
    const { brand, set, uses } = card.dataset;
    const terms = [norm(card.querySelector("h3").textContent)];
    for (const option of card.querySelectorAll(".tc-details li")) {
      terms.push(norm(option.textContent));
      if (option.dataset.alias) terms.push(norm(option.dataset.alias));
    }
    return { card, brand, set, uses: uses.split(" "), terms };
  });
  const collections = all("#collections article").map(card => {
    const count = card.querySelector(".ad-facts li");
    return { card, count, text: count.textContent, total: parseInt(count.textContent, 10) };
  });
  const isOn = button => button.getAttribute("aria-pressed") === "true";
  const tabFocus = () => tabs[view].focus();

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.type = "button";
    button.textContent = text;
    button.setAttribute("aria-label", label("Αφαίρεση ", "Remove ") + text);
    button.addEventListener("click", () => {
      remove();
      update();
      tabFocus();
    });
    chips.append(button);
  }

  function showPage() {
    matches.forEach(({ card }, i) => { card.hidden = i >= limit; });
    const shown = Math.min(matches.length, limit);
    more.parentElement.hidden = matches.length === 0;
    more.hidden = limit >= matches.length;
    more.nextElementSibling.textContent = shown + label(" από ", " of ") + matches.length;
  }

  function update(reset = true) {
    const makers = brands.filter(box => box.checked);
    const chosen = uses.filter(isOn);
    const term = norm(query.value);
    const found = new Map();
    if (reset) limit = pageSize;
    matches = [];
    for (const product of products) {
      const match = (!makers.length || makers.some(box => box.value === product.brand))
        && (!chosen.length || chosen.some(button => product.uses.includes(button.dataset.use)))
        && (!series.value || series.value === product.set)
        && (!term || product.terms.some(text => text.includes(term)));
      if (match) {
        matches.push(product);
        found.set(product.set, (found.get(product.set) || 0) + 1);
      } else {
        product.card.hidden = true;
      }
    }
    showPage();
    let sets = 0;
    for (const {card, count, text, total} of collections) {
      const n = found.get(card.dataset.set) || 0;
      count.textContent = n && n < total ? n + label(" από ", " of ") + text : text;
      card.hidden = n === 0;
      if (!card.hidden) sets++;
    }
    const counts = [sets, matches.length];
    tabs.forEach((tab, i) => {
      tab.setAttribute("aria-selected", String(view === i));
      tab.tabIndex = view === i ? 0 : -1;
      tab.querySelector("span").textContent = counts[i];
      panels[i].hidden = i !== view;
    });
    chips.replaceChildren();
    for (const button of chosen) chip(button.innerText.trim(), () => button.setAttribute("aria-pressed", "false"));
    for (const box of makers) chip(box.nextElementSibling.textContent, () => { box.checked = false; });
    if (series.value) chip(series.selectedOptions[0].textContent, () => { series.value = ""; });
    if (query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    active.hidden = !chips.childElementCount;
    one("#empty").hidden = matches.length > 0;
    one("#unassigned").hidden = view !== 0 || sets > 0 || !matches.length;
    one("#count").textContent = [
      ...[...chips.children].map(node => node.textContent),
      tabs[view].firstChild.textContent.trim() + " " + counts[view],
      ...(!counts[view] ? [one(matches.length ? "#unassigned" : "#empty").textContent] : [])
    ].join(" · ");
  }

  one("#unassigned button").addEventListener("click", () => {
    tabs[1].click();
    tabFocus();
  });

  function expand(open) {
    filters.setAttribute("aria-expanded", String(open));
    criteria.hidden = !open;
  }
  function apply() {
    expand(false);
    filters.focus();
  }
  function reset() {
    for (const button of uses) button.setAttribute("aria-pressed", "false");
    for (const box of brands) box.checked = false;
    series.value = query.value = "";
  }

  tabs.forEach((tab, i) => {
    panels[i].setAttribute("role", "tabpanel");
    panels[i].setAttribute("aria-labelledby", tab.id);
    panels[i].querySelector("h2").classList.add("ad-sr");
    tab.addEventListener("click", () => {
      view = i;
      update(false);
    });
    tab.addEventListener("keydown", event => {
      const targets = { ArrowRight: 1 - i, ArrowLeft: 1 - i, Home: 0, End: 1 };
      if (!Object.hasOwn(targets, event.key)) return;
      event.preventDefault();
      tabs[targets[event.key]].click();
      tabFocus();
    });
  });
  for (const button of uses) {
    button.addEventListener("click", () => {
      button.setAttribute("aria-pressed", String(!isOn(button)));
      view = 1;
      update();
    });
  }
  filters.addEventListener("click", () => expand(criteria.hidden));
  criteria.addEventListener("input", event => {
    if (event.target === query && query.value.trim()) view = 1;
    update();
  });
  criteria.addEventListener("keydown", event => {
    if (event.key === "Escape" || (event.key === "Enter" && event.target === query)) {
      event.preventDefault();
      apply();
    }
  });
  one("#apply").addEventListener("click", apply);
  one("#clear").addEventListener("click", () => {
    reset();
    update();
    tabFocus();
  });
  more.addEventListener("click", () => {
    const first = matches[limit].card;
    limit += pageSize;
    showPage();
    first.querySelector("a").focus();
    first.querySelector("a").scrollIntoView({ block: "center" });
    one("#count").textContent = more.nextElementSibling.textContent;
  });

  // Nostromo and its products have real pilot routes. The other records open
  // their in-page details until the corresponding WordPress routes are built.
  function preview(details) {
    const card = details.closest("article");
    const picture = card.querySelector(".ad-media").cloneNode(true);
    const title = document.createElement("h2");
    title.className = "ad-h3";
    title.id = "preview-title";
    title.textContent = card.querySelector("h3").textContent;
    const info = details.cloneNode(true);
    info.removeAttribute("id");
    const body = document.createElement("div");
    body.append(card.querySelector(".ad-card__brand").cloneNode(true), title);
    if (card.classList.contains("ad-card--model")) body.append(card.querySelector(".ad-card__desc").cloneNode(true));
    body.append(info);
    one(".tc-content").replaceChildren(picture, body);
    dialog.showModal();
    dialog.scrollTop = 0;
  }
  root.addEventListener("click", event => {
    const link = event.target.closest('a[href^="#info-"]');
    if (!link || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    preview(document.getElementById(link.hash.slice(1)));
  });
  dialog.addEventListener("click", event => {
    const jump = event.target.closest("[data-models]");
    if (jump) {
      dialog.close();
      series.value = jump.dataset.models;
      view = 1;
      expand(false);
      update();
      tabFocus();
      tabs[1].scrollIntoView({ block: "start" });
    } else if (event.target === dialog) {
      const r = dialog.getBoundingClientRect();
      if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) dialog.close();
    }
  });
  dialog.addEventListener("close", () => one(".tc-content").replaceChildren());

  const pending = img => {
    const media = img.closest(".ad-media");
    if (!media) return;
    media.classList.add("ad-media--empty");
    media.replaceChildren(one("#pending").content.cloneNode(true));
  };
  root.addEventListener("error", event => {
    if (event.target instanceof HTMLImageElement) pending(event.target);
  }, true);
  all("img").filter(img => img.complete && !img.naturalWidth).forEach(pending);

  root.classList.add("is-ready");
  update();
  if (location.hash.startsWith("#info-")) {
    const details = document.getElementById(location.hash.slice(1));
    if (details?.matches(".tc-details")) preview(details);
  }
})();
