/*
 * The catalogue category pages (docs/design/pages/CATALOGUE_CATEGORY.md, D-216), loaded on that family's pages only.
 * The page is complete without it: the filters and the later pages are links the server answers. This script fetches
 * the same addresses and takes the products' section from the answer, so that choosing a filter keeps the visitor's
 * place. It holds no rule of the catalogue.
 */
(() => {
  "use strict";
  const root = document.querySelector("main.cc");
  if (!root) return;
  let request = null;

  async function load(address) {
    request?.abort();
    const pending = request = new AbortController();
    root.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: pending.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      const section = new DOMParser().parseFromString(await response.text(), "text/html").querySelector("#products");
      if (!section) throw Error("no products");
      return pending === request ? section : null;
    } catch {
      const error = root.querySelector("#products .td-error");
      if (!pending.signal.aborted && error) error.hidden = false;
      return null;
    } finally {
      if (pending === request) { root.removeAttribute("aria-busy"); request = null; }
    }
  }

  // Selecting a filter: the section changes in place and the address says what is chosen.
  async function filter(address, push) {
    const scrolls = [...root.querySelectorAll(".cc-chips")].map(line => line.scrollLeft);
    const section = await load(address);
    if (!section) return;
    root.querySelector("#products").replaceWith(document.adoptNode(section));
    root.querySelectorAll(".cc-chips").forEach((line, i) => { line.scrollLeft = scrolls[i] || 0; });
    if (push) history.pushState({ cc: 1 }, "", address);
    all().forEach(watch);
  }

  // Later products: their cards join the grid.
  async function more(link) {
    const section = await load(link.href);
    if (!section) return;
    const cards = [...section.querySelectorAll("article")];
    root.querySelector("#products .td-grid").append(...cards);
    root.querySelector("#products .td-page").replaceWith(section.querySelector(".td-page"));
    cards.forEach(watch);
    cards[0]?.querySelector("h3 a").focus({ preventScroll: true });
  }

  root.addEventListener("click", event => {
    const link = event.target.closest?.(".cc-chips a, #products .td-page a, #products .td-empty a");
    if (!link || event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if (link.closest(".td-page")) { if (!request) more(link); return; }
    const group = link.closest(".cc-group")?.getAttribute("aria-label"), words = link.textContent;
    filter(link.href.split("#")[0], true).then(() => {
      for (const line of root.querySelectorAll(".cc-group")) {
        if (line.getAttribute("aria-label") === group) [...line.querySelectorAll("a")].find(a => a.textContent === words)?.focus({ preventScroll: true });
      }
    });
  });
  addEventListener("popstate", () => { if (root.querySelector("#products")) filter(location.href.split("#")[0], false); });

  // A picture that cannot be loaded says so in its place.
  const all = () => [...root.querySelectorAll(".td-card")];
  function watch(card) {
    const img = card.querySelector("img");
    if (!img) return;
    const failed = () => {
      if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
      img.hidden = true;
      img.parentElement.classList.add("ad-media--empty");
      card.querySelector(".ad-media__msg").hidden = false;
    };
    img.onerror = failed;
    if (img.complete && !img.naturalWidth && img.getAttribute("src")) failed();
  }
  all().forEach(watch);
})();
