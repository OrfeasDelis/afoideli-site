/* The unmodified product controls provide the gallery, preview, radio groups,
   saved selections, language links and enquiry prefill. Furniture adds the
   maker's part references and the printed width / finish cross-reference. */
(() => {
  "use strict";
  const page = document.querySelector("main.fp");
  if (!page || !page.classList.contains("sp-ready")) return;
  const one = (selector, root = page) => root.querySelector(selector);
  const all = (selector, root = page) => Array.from(root.querySelectorAll(selector));
  const read = node => node?.textContent.trim().replace(/\s+/gu, " ") || "";
  const choice = key => one('input[name="' + key + '"]:checked');
  const label = key => read(choice(key)?.closest("label").querySelector(".sp-name"));
  const summary = one("[data-summary]");
  const copy = one("[data-copy-choice]");
  const status = one("[data-copied-choice]");
  const matches = one(".fp-matches");
  let copyText = "";

  function update() {
    if (summary) {
      const cabinet = choice("cab");
      const code = all("[data-material-code]").find(node => node.dataset.materialCode === cabinet?.dataset.material);
      for (const line of all("[data-material-code]")) line.hidden = line !== code;
      const selection = [
        [read(one("#title-bas")), label("bas"), label("tap")].join(" · "),
        [read(one("#title-cab")), label("cab"), read(code)].join(" · ")
      ];
      summary.replaceChildren(selection[0], document.createElement("br"), selection[1]);
      summary.hidden = copy.hidden = false;
      copyText = [page.dataset.brand, page.dataset.name, read(one(".fp-size")?.firstChild), ...selection].join("\n");
      status.textContent = "";
    }
    if (matches) {
      const surface = choice("fin")?.dataset.material;
      const width = choice("w")?.value;
      matches.replaceChildren();
      for (const row of all("tr[data-width]")) {
        row.classList.toggle("fp-match", row.dataset.width === width);
        for (const cell of all("td", row)) {
          const selected = row.dataset.width === width && cell.dataset.surface === surface;
          cell.classList.toggle("fp-match", selected);
          if (selected) for (const code of all("span", cell)) matches.append(code.cloneNode(true));
        }
      }
      matches.hidden = !matches.childElementCount;
    }
  }

  if (copy) copy.addEventListener("click", async () => {
    try {
      await navigator.clipboard.writeText(copyText);
      status.textContent = "✓ " + status.dataset.ok;
    } catch {
      const range = document.createRange();
      range.selectNodeContents(summary);
      const selection = window.getSelection();
      selection.removeAllRanges();
      selection.addRange(range);
      status.textContent = status.dataset.fail;
    }
  });

  const plan = one("[data-plan]");
  if (plan) plan.addEventListener("click", event => {
    if (event.button || event.altKey || event.shiftKey || event.ctrlKey || event.metaKey) return;
    const target = all(".sp-shot").findIndex(link => link.href === plan.href);
    const thumb = all(".sp-thumb")[target];
    if (!thumb) return;
    event.preventDefault();
    thumb.click();
    all(".sp-shot")[target].click();
  });

  function openTable() {
    if (location.hash === "#codes") {
      const table = one("#codes details");
      if (table) table.open = true;
    }
  }
  one('a[href="#codes"]')?.addEventListener("click", () => { one("#codes details").open = true; });
  window.addEventListener("hashchange", openTable);
  openTable();
  page.addEventListener("change", event => {
    if (event.target.closest(".sp-finishes")) update();
  });
  one(".sp-reset")?.addEventListener("click", update);
  window.addEventListener("popstate", update);
  window.addEventListener("pageshow", update);
  update();

  // A fresh visit leads with a documented room. A link to a selection
  // opens its labelled finish study instead of implying a matching photo.
  const params = new URLSearchParams(location.search);
  if (!all(".sp-finishes").some(group => params.has(group.dataset.key))) {
    one('[data-view="photo"]')?.click();
  }
})();
