/*
 * The tiles category page and its looks' pages, v2 (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)"), loaded on that
 * family's pages only, after the theme's scripts (inc/tile-category.php). It is the approved proposal's script,
 * docs/design/proposals/tile-category/proposal.js, on the template's markup: the page is two ordinary lists and GET
 * forms the server answers, and this script enhances only the interactions the design reviewed. It fetches the page's
 * own addresses and takes the part it needs (`#filters`, `#totals`, a list's next page), so it holds no rule of the
 * catalogue and no list of cards or choices.
 *
 * Changes from the proposal, each listed for the owner: the words it repeats are the page's (the root's data
 * attributes and the markup); «Add to board» asks the Moodboards selection route (D-160) what the shown piece places,
 * an exact article or a labelled visual reference, as the tile collection does (D-180), and says which before anything
 * is added; a failed request keeps what the page shows and its retry link tries the same request again; the static
 * stand's links of the proposal are gone.
 */
(() => {
  "use strict";
  const root = document.querySelector(".td");
  if (!root) return;
  const w = window;
  const site = () => w.AFD || {};
  const one = (selector, node = root) => node.querySelector(selector);
  const all = (selector, node = root) => Array.from(node.querySelectorAll(selector));
  const bar = one(".td-bar"), picker = one("#filters"), error = one(".td-error");
  const announce = text => { one("#announce").textContent = text; };
  const views = all(".td-set");
  const tabs = all("[data-kind]");
  const density = one(".td-density");
  const [larger, smaller] = all("button", density);
  const tablet = matchMedia("(min-width:761px)"), desktop = matchMedia("(min-width:1051px)");
  const session = {
    read(key) { try { return sessionStorage.getItem("tiles." + key); } catch { return null; } },
    write(key, value) { try { sessionStorage.setItem("tiles." + key, value); } catch { /* Optional. */ } }
  };
  const url = new URL(location.href);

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
  rail.addEventListener("click", e => {
    if (e.target.closest("a") && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey) session.write("view", "collections");
  });
  rail.addEventListener("keydown", e => {
    if (!["ArrowLeft", "ArrowRight", "Home", "End"].includes(e.key)) return;
    const items = all("a", rail), delta = e.key === "ArrowLeft" ? -1 : 1;
    e.preventDefault();
    items[e.key === "Home" ? 0 : e.key === "End" ? items.length - 1 :
      (items.indexOf(e.target) + delta + items.length) % items.length].focus();
  });

  const active = () => views.find(section => !section.hidden) || views[0];
  function columns(delta = 0) {
    if (!active()) return;
    const group = desktop.matches ? "wide" : tablet.matches ? "middle" : "phone";
    const key = active().id + "." + group;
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
    for (const a of all(".td-tools a")) a.setAttribute("aria-expanded", "false");
    if (focus) (opener || one(".td-filter"))?.focus({ preventScroll: true });
    opener = null;
  }
  function setView(name, remember) {
    const panel = one("#" + (name === "products" ? "products" : "collections")) || views[0];
    if (!panel) return;
    for (const view of views) view.hidden = view !== panel;
    for (const tab of tabs) {
      const on = tab.dataset.kind === panel.id;
      tab.setAttribute("aria-selected", on);
      tab.tabIndex = on ? 0 : -1;
    }
    if (remember) {
      closePicker(false);
      session.write("view", panel.id);
      const target = new URL(location.href);
      if (panel.id === "products") target.searchParams.set("view", panel.id);
      else target.searchParams.delete("view");
      target.hash = "";
      for (const key of ["choose", "find", "offset"]) target.searchParams.delete(key);
      history.replaceState(null, "", target);
      announce(one("h2", panel).textContent + " " + panel.dataset.count);
    }
    for (const form of all(".td-query,.td-options,.td-find")) {
      let input = form.elements.namedItem("view");
      if (panel.id === "collections") { input?.remove(); continue; }
      if (!input) {
        input = document.createElement("input");
        input.type = "hidden";
        input.name = "view";
        form.append(input);
      }
      input.value = panel.id;
    }
    for (const a of all(".td-tools a,.td-tags a,.td-groups a")) {
      const target = new URL(a.href);
      if (panel.id === "products") target.searchParams.set("view", panel.id);
      else target.searchParams.delete("view");
      a.href = target;
    }
    columns();
  }
  if (views.length > 1 && views.length === tabs.length) {
    one(".td-views").setAttribute("role", "tablist");
    for (const tab of tabs) {
      const id = tab.dataset.kind;
      tab.setAttribute("role", "tab");
      tab.setAttribute("aria-controls", id);
      one("#" + id).setAttribute("role", "tabpanel");
      tab.onclick = event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        setView(id, true);
      };
      tab.onkeydown = event => {
        if (!["ArrowRight", "ArrowLeft", "Home", "End", " "].includes(event.key)) return;
        event.preventDefault();
        const to = event.key === " " ? tab : event.key === "Home" ? tabs[0] :
          event.key === "End" ? tabs.at(-1) : tabs.find(t => t !== tab) || tab;
        to.focus({ preventScroll: true });
        to.click();
      };
    }
  } else if (views[0]) {
    one('[data-kind="' + views[0].id + '"]')?.setAttribute("aria-current", "page");
  }
  for (const panel of views) {
    one("h2", panel).classList.add("ad-sr");
    const other = one('.td-empty a[href^="#"]', panel);
    if (other) other.onclick = e => {
      e.preventDefault();
      const tab = one('[data-kind="' + other.hash.slice(1) + '"]');
      tab.click(); tab.focus();
    };
  }
  // An explicit link or a single-list result opens its own view; a plain return opens the view of the tab session.
  const starting = ["#products", "#collections"].includes(location.hash) ? location.hash.slice(1) :
    (!url.search && !url.hash && session.read("view")) || root.dataset.view;
  setView(starting, false);
  // An address that names its view is the tab session's view from now on (D-124).
  if (url.searchParams.has("view") || ["#products", "#collections"].includes(location.hash)) session.write("view", active().id);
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
      for (const link of all(".td-tools a")) link.setAttribute("aria-expanded", link === opener);
      const first = one("[name=find]", holder) || one("input[type=checkbox]", holder) || one("[aria-current]", holder);
      if (first) first.focus({ preventScroll: true });
      for (const swatch of all("img", holder)) swatch.onerror = () => swatch.remove();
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
  root.addEventListener("submit", e => {
    cancel();
    if (!e.target.matches(".td-find")) return;
    e.preventDefault();
    const address = new URL(e.target.action);
    address.search = new URLSearchParams(new FormData(e.target));
    options(address);
  });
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
      const panel = link.closest(".td-set");
      load(link.href, "#" + panel.id, fragment => {
        const cards = all("article", fragment);
        if (!cards.length) throw Error("no cards");
        one(".td-grid", panel).append(...cards);
        one(".td-page", panel).replaceWith(one(".td-page", fragment));
        cards.forEach(bindCard);
        one("h3 a", cards[0]).focus({ preventScroll: true });
        cards[0].scrollIntoView({ block: "start", behavior: "instant" });
        announce(one(".td-page", panel).textContent.trim());
      });
    }
  });

  // A card: its picture's failure, its Save plus and its board action. The picture shown is the finish placed.
  const dialog = one("#boards");
  const config = () => (site().config && site().config.moodboards) || null;
  function bindCard(card) {
    const { id } = card.dataset;
    const img = one("img", card), save = one(".td-save", card), add = one(".td-board", card);
    if (img) {
      const failed = () => {
        if (img.hasAttribute("srcset")) { img.removeAttribute("srcset"); img.removeAttribute("sizes"); return; }
        img.hidden = true;
        img.parentElement.classList.add("ad-media--empty");
        one(".ad-media__msg", card).hidden = false;
        if (add) add.hidden = true;
      };
      img.onerror = failed;
      if (img.complete && !img.naturalWidth && img.getAttribute("src")) failed();
    }
    if (!save) return;
    const name = one("h3 a", card).textContent;
    const link = new URL(one("h3 a", card).href);
    const code = link.searchParams.get("cod");
    const href = (link.pathname.replace(/\/$/u, "") || "/") + link.search;
    const owner = one(".td-owner", card).textContent.trim();
    const item = { id: code ? id + "-" + code : id, kind: code ? "selection" : "model", name: code ? name + " " + code : name, brand: owner, href };
    if (img && !img.hidden) item.image = img.src;
    if (code) item.sel = one(".td-code", card)?.textContent || code;
    if (site().saved) {
      save.hidden = false;
      site().saved.toggle(save, { item });
    }
    if (!add || !img || img.hidden || !dialog || typeof dialog.showModal !== "function" || !config()) return;
    add.hidden = false;
    add.onclick = () => board(card, img, code);
  }

  // «Add to board»: the selection route answers what the shown piece places; the dialog says whether it is an exact
  // article or a visual reference before anything is added, then places it on board A or B.
  let answer = null;
  async function board(card, img, code) {
    const settings = config();
    const words = (settings && settings.words) || {};
    const status = one("[role=status]", dialog), pair = one(".td-pair", dialog), note = one(".td-reference", dialog);
    const link = one("a", dialog);
    if (settings && settings.board) link.href = settings.board;
    one("img", dialog)?.remove();
    const preview = new Image(96, 96);
    preview.alt = "";
    preview.src = img.currentSrc || img.src;
    one("figure", dialog).prepend(preview);
    one("figcaption", dialog).textContent = [card.dataset.collection, one("h3 a", card).textContent, card.dataset.tone, code].filter(Boolean).join(" · ");
    answer = null;
    pair.hidden = true;
    note.hidden = true;
    status.textContent = words.loading || "";
    for (const button of all("[data-board]", dialog)) button.disabled = false;
    dialog.showModal();
    const sel = code ? "?cod=" + encodeURIComponent(code) : card.dataset.finish ? "?fin=" + encodeURIComponent(card.dataset.finish) : "";
    const params = new URLSearchParams({ lang: settings?.lang || "", product: card.dataset.id, sel, v: String(settings?.build ?? "") });
    try {
      if (!settings || !site().moodboards) throw Error("no boards");
      const response = await fetch(settings.route + "?" + params, { headers: { Accept: "application/json" }, credentials: "omit" });
      answer = response.ok ? await response.json() : { found: false };
    } catch {
      answer = { found: false };
    }
    if (!dialog.open) return;
    if (!answer.found || !Array.isArray(answer.choices) || !answer.choices.length) {
      status.textContent = words.none || "";
      return;
    }
    status.textContent = "";
    note.textContent = answer.exact ? (words.exact || "") : (words.reference || "");
    note.hidden = !note.textContent;
    pair.hidden = false;
    one("button", pair).focus();
  }
  if (dialog) {
    for (const button of all("[data-board]", dialog)) button.addEventListener("click", () => {
      if (!answer || !answer.found) return;
      const board = Number(button.dataset.board);
      let placed = 0;
      for (const choice of answer.choices) if (site().moodboards.add({ entry: answer.entry, choice }, { board })) placed++;
      const status = one("[role=status]", dialog);
      status.textContent = placed ? (root.dataset.added || "") + " " + (board ? "B" : "A") + "." : (root.dataset.full || "");
      for (const other of all("[data-board]", dialog)) other.disabled = !!placed;
      if (placed) one("a", dialog).focus();
    });
    dialog.addEventListener("click", e => {
      const r = dialog.getBoundingClientRect();
      if (e.target === dialog && (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom)) dialog.close();
    });
  }
  all(".td-card").forEach(bindCard);
})();
