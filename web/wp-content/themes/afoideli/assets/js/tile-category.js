/*
 * The tiles category page and its looks' pages, v2 (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)"), loaded on that
 * family's pages only, after the theme's scripts (inc/tile-category.php). It is the approved proposal's script,
 * docs/design/proposals/tile-category/proposal.js, on the template's markup: the page is one ordinary list and GET
 * forms the server answers, and this script enhances only the interactions the design reviewed. It fetches the page's
 * own addresses and takes the part it needs (`#filters`, `#totals`, a list's next page), so it holds no rule of the
 * catalogue and no list of cards or choices.
 *
 * Changes from the proposal, each listed for the owner: the words it repeats are the page's (the root's data
 * attributes and the markup); a failed request keeps what the page shows and its retry link tries the same request
 * again; the products' list, its saves and its boards are gone (D-211): a piece is saved and placed from its
 * collection's page or its own.
 */
(() => {
  "use strict";
  const root = document.querySelector(".td");
  if (!root) return;
  const w = window;
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => Array.from(node.querySelectorAll(selector));
  const bar = one(".td-bar"), picker = one("#filters"), error = one(".td-error");
  const announce = text => { one("#announce").textContent = text; };
  const panel = one(".td-set");
  const density = one(".td-density");
  const [larger, smaller] = all("button", density);
  const tablet = matchMedia("(min-width:761px)"), desktop = matchMedia("(min-width:1051px)");
  const session = {
    read(key) { try { return sessionStorage.getItem("tiles." + key); } catch { return null; } },
    write(key, value) { try { sessionStorage.setItem("tiles." + key, value); } catch { /* Optional. */ } }
  };

  // The full index is in the HTML: the selected look is brought into view without moving the page.
  const rail = one(".td-looks"), current = one("[aria-current]", rail);
  const expand = one(".td-expand");
  const foldLooks = () => {
    expand.setAttribute("aria-expanded", "false");
    rail.classList.remove("td-all");
  };
  expand.onclick = () => {
    if (rail.classList.contains("td-all")) { foldLooks(); centre(); }
    else { expand.setAttribute("aria-expanded", "true"); rail.classList.add("td-all"); }
  };
  root.addEventListener("keydown", e => {
    if (e.key === "Escape" && rail.classList.contains("td-all")) { foldLooks(); centre(); expand.focus(); }
  });
  function centre() {
    if (rail.classList.contains("td-all")) return;
    expand.hidden = rail.scrollWidth <= rail.clientWidth;
    if (current) rail.scrollLeft = current.offsetLeft - rail.offsetLeft - (rail.clientWidth - current.offsetWidth) / 2;
  }
  centre();
  if (document.fonts) document.fonts.ready.then(centre);
  rail.addEventListener("keydown", e => {
    if (!["ArrowLeft", "ArrowRight", "Home", "End"].includes(e.key)) return;
    const items = all("a", rail), delta = e.key === "ArrowLeft" ? -1 : 1;
    e.preventDefault();
    items[e.key === "Home" ? 0 : e.key === "End" ? items.length - 1 :
      (items.indexOf(e.target) + delta + items.length) % items.length].focus();
  });

  function columns(delta = 0) {
    const group = desktop.matches ? "wide" : tablet.matches ? "middle" : "phone";
    const key = "collections." + group;
    const initial = desktop.matches ? 4 : tablet.matches ? 3 : 2;
    const min = tablet.matches ? 2 : 1;
    const max = tablet.matches ? Math.min(7, Math.max(initial, Math.floor((bar.clientWidth + 16) / 192))) : 2;
    const count = Math.max(min, Math.min(max, (Number(session.read(key)) || initial) + delta));
    root.style.setProperty("--columns", count);
    larger.disabled = count <= min;
    smaller.disabled = count >= max;
    density.classList.toggle("is-large", count === 2);
    if (delta) {
      session.write(key, count);
      announce((root.dataset.columns || "") + " " + count);
      if (!tablet.matches) (count === 1 ? smaller : larger).focus({ preventScroll: true });
    }
  }
  larger.onclick = () => columns(-1);
  smaller.onclick = () => columns(1);
  w.addEventListener("resize", () => { columns(); centre(); });
  let y = scrollY;
  w.addEventListener("scroll", () => {
    if (Math.abs(scrollY - y) < 6) return;
    bar.classList.toggle("td-away", scrollY > y && scrollY > 420 && !picker.childElementCount);
    y = scrollY;
  }, { passive: true });

  // One request at a time: a newer one cancels the older, and a failure keeps the page as it is.
  let request, opener, retry = null;
  function cancel() {
    request?.abort();
    request = null;
    root.removeAttribute("aria-busy");
    error.hidden = true;
  }
  async function load(address, selector, apply) {
    cancel();
    const pending = request = new AbortController();
    retry = () => load(address, selector, apply);
    root.setAttribute("aria-busy", "true");
    try {
      const response = await fetch(address, { signal: pending.signal, credentials: "same-origin" });
      if (!response.ok) throw Error(String(response.status));
      const doc = new DOMParser().parseFromString(await response.text(), "text/html");
      const fragment = doc.querySelector(selector);
      if (!fragment) throw Error("missing " + selector);
      if (pending === request) apply(fragment);
    } catch {
      if (!pending.signal.aborted) error.hidden = false;
    } finally {
      if (pending === request) { root.removeAttribute("aria-busy"); request = null; }
    }
  }
  one("a", error)?.addEventListener("click", e => {
    if (!retry || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    retry();
  });
  function closePicker(focus = true) {
    cancel();
    picker.replaceChildren();
    for (const a of all(".td-tools a")) { a.setAttribute("aria-expanded", "false"); a.removeAttribute("aria-current"); }
    if (focus) (opener || all(".td-tools a").find(a => a.offsetParent))?.focus({ preventScroll: true });
    opener = null;
  }
  columns();
  density.hidden = false;
  root.classList.add("ready");

  // The chooser: requests for choices are independent of paging. Ticked and unticked draft values survive a search of
  // the options and another group. Submitting the form is always plain navigation, Enter too.
  function options(target) {
    const draft = one(".td-options");
    if (draft) {
      const to = new URLSearchParams(new FormData(draft));
      for (const k of ["choose", "find", "offset"]) if (target.searchParams.has(k)) to.set(k, target.searchParams.get(k));
      target.search = to;
    }
    load(target, "#filters", section => {
      const holder = section.firstElementChild;
      if (!holder) throw Error("empty chooser");
      picker.replaceChildren(holder);
      for (const link of all(".td-tools a")) {
        link.setAttribute("aria-expanded", link === opener);
        link.toggleAttribute("aria-current", link.matches(".td-short") && new URL(link.href).searchParams.get("choose") === target.searchParams.get("choose"));
      }
      const first = one("input[type=checkbox]", holder) || one("[aria-current]", holder);
      if (first) first.focus({ preventScroll: true });
      if (picker.getBoundingClientRect().bottom > innerHeight || picker.getBoundingClientRect().top < 0)
        picker.scrollIntoView({ block: "start", behavior: "instant" });
    });
  }
  for (const a of all(".td-tools a")) {
    a.setAttribute("aria-controls", "filters");
    a.setAttribute("aria-expanded", "false");
  }
  root.addEventListener("keydown", event => {
    if (event.key === "Escape" && (picker.childElementCount || opener)) {
      event.preventDefault(); closePicker();
    }
  });
  root.addEventListener("input", e => { if (!e.target.closest(".td-options")) cancel(); });
  root.addEventListener("change", e => {
    const form = e.target.closest(".td-options");
    if (!form) return;
    const target = new URL(form.action);
    target.search = new URLSearchParams(new FormData(form));
    target.hash = "";
    load(target, "#totals", value => { one("output", form).textContent = value.textContent; });
  });
  root.addEventListener("submit", () => cancel());
  root.addEventListener("click", e => {
    const link = e.target.closest("a");
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    if (link.matches("[data-dismiss]")) { e.preventDefault(); closePicker(); }
    if (link.matches("[data-options]")) {
      e.preventDefault();
      if (link === opener && picker.childElementCount) return closePicker();
      if (!picker.contains(link)) opener = link;
      options(new URL(link.href));
    }
    if (link.matches(".td-page a")) {
      e.preventDefault();
      if (request) return;
      load(link.href, "#" + panel.id, fragment => {
        const cards = all("article", fragment);
        if (!cards.length) throw Error("no cards");
        one(".td-grid", panel).append(...cards);
        one(".td-page", panel).replaceWith(one(".td-page", fragment));
        cards.forEach(bindCard);
        one("h3 a", cards[0]).focus({ preventScroll: true });
        cards[0].scrollIntoView({ block: "start", behavior: "instant" });
        announce(one(".td-page span", panel).textContent);
      });
    }
  });

  // A card's picture that cannot be loaded says so in its place.
  function bindCard(card) {
    const img = one("img", card);
    if (!img) return;
    const failed = () => {
      if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
      img.hidden = true;
      img.parentElement.classList.add("ad-media--empty");
      one(".ad-media__msg", card).hidden = false;
    };
    img.onerror = failed;
    if (img.complete && !img.naturalWidth && img.getAttribute("src")) failed();
  }
  all(".td-card").forEach(bindCard);
})();
