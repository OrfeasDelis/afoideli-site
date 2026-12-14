/*
 * The taps category page (docs/design/pages/TAP_CATEGORY.md), loaded on that family's pages only, after the theme's
 * scripts (inc/tap-category.php). It is the approved proposal's script, docs/design/proposals/tap-category/proposal.js,
 * on the template's markup (its prefix `tc` written `tcat`). It enhances the two complete lists the server sends; it
 * holds no word or number of its own but "×" on a chip, reads the words it shows from the page, and leaves the saved
 * list to the theme. Two changes from the proposal: a card opens its own page (the proposal's in-page previews are not
 * ported), and the field «Κωδικός ή φινίρισμα» searches each product card's `data-find`, which the server fills from the
 * record. Where the page has no maker or collection choice (fewer than two), the script does without it.
 */
(() => {
  "use strict";
  const root = document.querySelector(".tcat");
  if (!root) return;
  const one = selector => root.querySelector(selector);
  const all = selector => [...root.querySelectorAll(selector)];
  const tabs = all('[role="tab"]');
  const panels = tabs.map(tab => document.getElementById(tab.getAttribute("aria-controls")));
  const uses = all(".tcat-use");
  const brands = all("[name=maker]");
  const series = one("#series");
  const query = one("#reference");
  const filters = one("#filters");
  const criteria = one("#criteria");
  const active = one(".tcat-active");
  const chips = one(".ad-chiprow");
  const more = one("#more");
  const bottom = one(".tcat-bottom");
  const shown = bottom.querySelector(".ad-caption");
  const count = one("#count");
  const removeWord = one("#clear").dataset.remove || "";
  const pageSize = 12;
  let limit = pageSize;
  let view = 0;
  let matches = [];

  // The words the page prints that the script repeats: "από" / "of" from the server, in a data attribute.
  const of = bottom.dataset.of || "";

  // Accept a pasted maker reference with or without spaces and punctuation, accents and case.
  const norm = text => text.toLowerCase().normalize("NFD").replace(/[\p{M}\p{P}\p{S}\p{Z}\s]/gu, "");
  const products = all("#products article").map(card => {
    const { brand, set } = card.dataset;
    const terms = (card.dataset.find || "").split(" | ").map(norm).filter(Boolean);
    terms.push(norm(card.querySelector("h3").textContent));
    return { card, brand, set, uses: (card.dataset.uses || "").split(" ").filter(Boolean), terms };
  });
  const collections = all("#collections article").map(card => {
    const first = card.querySelector(".ad-facts li");
    return { card, count: first, text: first ? first.textContent : "", total: first ? parseInt(first.textContent, 10) : 0 };
  });
  const isOn = button => button.getAttribute("aria-pressed") === "true";
  const tabFocus = () => tabs[view].focus();

  function chip(text, remove) {
    const button = document.createElement("button");
    button.className = "ad-chip";
    button.type = "button";
    button.textContent = text;
    button.setAttribute("aria-label", removeWord + " " + text);
    button.addEventListener("click", () => {
      remove();
      update();
      tabFocus();
    });
    chips.append(button);
  }

  function showPage() {
    matches.forEach(({ card }, i) => { card.hidden = i >= limit; });
    bottom.hidden = matches.length === 0;
    more.hidden = limit >= matches.length;
    shown.textContent = Math.min(matches.length, limit) + " " + of + " " + matches.length;
  }

  function update(reset = true) {
    const makers = brands.filter(box => box.checked);
    const chosen = uses.filter(isOn);
    const term = query ? norm(query.value) : "";
    const set = series ? series.value : "";
    const found = new Map();
    if (reset) limit = pageSize;
    matches = [];
    for (const product of products) {
      const match = (!makers.length || makers.some(box => box.value === product.brand))
        && (!chosen.length || chosen.some(button => product.uses.includes(button.dataset.use)))
        && (!set || set === product.set)
        && (!term || product.terms.some(text => text.includes(term)));
      if (match) {
        matches.push(product);
        if (product.set) found.set(product.set, (found.get(product.set) || 0) + 1);
      } else {
        product.card.hidden = true;
      }
    }
    showPage();
    const filtered = makers.length || chosen.length || set || term;
    let sets = 0;
    for (const { card, count: line, text, total } of collections) {
      const n = found.get(card.dataset.set) || 0;
      if (line) line.textContent = n && n < total ? n + " " + of + " " + text : text;
      card.hidden = filtered ? n === 0 : false;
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
    if (set) chip(series.selectedOptions[0].textContent, () => { series.value = ""; });
    if (query && query.value.trim()) chip(query.value.trim(), () => { query.value = ""; });
    active.hidden = !chips.childElementCount;
    one("#empty").hidden = matches.length > 0;
    one("#unassigned").hidden = view !== 0 || sets > 0 || !matches.length;
    count.textContent = [
      ...[...chips.children].map(node => node.textContent),
      tabs[view].firstChild.textContent.trim() + " " + counts[view],
      ...(!counts[view] ? [one(matches.length ? "#unassigned" : "#empty").firstChild.textContent.trim()] : [])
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
    if (series) series.value = "";
    if (query) query.value = "";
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
    const link = first.querySelector("h3 a");
    link.focus();
    link.scrollIntoView({ block: "center" });
    count.textContent = shown.textContent;
  });

  // A picture that fails to load shows the frame's placeholder with its words.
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
})();
