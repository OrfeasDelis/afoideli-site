/*
 * Afoi Deli theme: kitchen-collection.js, loaded on a kitchen model's page only, after the theme's own scripts
 * (inc/kitchen-collection.php, through the shared base). The page is complete without it: every variation with its link,
 * and the layouts as plain links (views/kitchen-collection.php).
 *
 *   - The layout is one choice of native radios. Where the page holds every variation it shows and hides them, counts them
 *     politely, and writes the choice in the address (?layout=corner), so that Back, a shared link and the other language
 *     open on it. Where the collection is longer than one page, a choice goes to that layout's first page.
 *   - A link to a variation (#<its id>, the address of older bookmarks) shows it whatever the choice.
 *
 * It reads only what the server sent. Plain script, no library.
 */
(() => {
  "use strict";
  const w = window;
  const d = document;
  const page = d.querySelector('main.k-page[data-page="model"]');
  if (page === null) return;

  const range = page.querySelector("#rooms");
  const group = range?.querySelector("fieldset.k-filter");
  if (!group) return;
  const choices = [...group.querySelectorAll("input")];
  const cards = [...range.querySelectorAll(".k-card")];
  const total = range.querySelector(".k-total");
  const invite = range.querySelector(".k-browse-invite");
  const asked = () => new URLSearchParams(w.location.search).get("layout");
  /** The address of a choice: the rest of the query kept, the first page of the collection. */
  const address = (value, base = w.location.href) => {
    const url = new URL(base);
    if (value === "all") url.searchParams.delete("layout");
    else url.searchParams.set("layout", value);
    return url;
  };

  function show(value) {
    let count = 0;
    for (const card of cards) {
      card.hidden = value !== "all" && card.dataset.plan !== value;
      if (!card.hidden) count++;
    }
    if (total !== null && total.textContent !== String(count)) total.textContent = String(count);
    if (invite !== null) invite.hidden = count % 2 === 0;
    for (const link of d.querySelectorAll("a[hreflang]")) {
      const url = address(value, link.href);
      url.hash = value === "all" ? "" : "#rooms";
      link.href = url.href;
    }
  }
  function choose(value) {
    const choice = choices.find((item) => item.value === value) || choices[0];
    choice.checked = true;
    show(choice.value);
  }

  if (group.hasAttribute("data-goes")) {
    // A longer collection: the server filters every variation, not only those of this page.
    group.addEventListener("change", (event) => {
      const url = address(event.target.value);
      url.pathname = url.pathname.replace(/\/page\/\d+\/?$/u, "/");
      url.hash = "#rooms";
      w.location.assign(url);
    });
    return;
  }

  group.addEventListener("change", (event) => {
    show(event.target.value);
    const url = address(event.target.value);
    url.hash = "#rooms";
    w.history.pushState(null, "", url);
  });
  w.addEventListener("popstate", () => choose(asked()));
  const reveal = () => {
    const target = w.location.hash.length > 1 ? d.getElementById(decodeURIComponent(w.location.hash.slice(1))) : null;
    if (target === null || !target.matches(".k-card") || !target.hidden) return;
    choose("all");
    target.scrollIntoView({ block: "start" });
  };
  w.addEventListener("hashchange", reveal);
  choose(asked());
  reveal();
})();
