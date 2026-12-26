/*
 * Afoi Deli theme: kitchen-category.js, on the Kitchens page only, after kitchens.js (inc/kitchen-category.php). Without it
 * the first photograph stands with its credit and every layout is printed.
 *
 *   - The photographs turn by hand: the two arrows, the arrow keys, a swipe. Never by themselves. The words stay still; the
 *     credit and the photograph lead to the kitchen shown, and only that one can be reached.
 *   - A layout shows its kitchen, its advice and the way to its variations. The address keeps it (?plan=corner), for Back
 *     and the other language.
 *
 * Plain script, no library.
 */
(() => {
  "use strict";
  const w = window;
  const d = document;
  const page = d.querySelector('main.k-page[data-page="kitchens"]');
  if (page === null) return;

  const cover = page.querySelector(".k-cover");
  const slides = [...cover.querySelectorAll(".k-slide")];
  const credits = [...cover.querySelectorAll(".k-credits a")];
  if (slides.length > 1) {
    const counter = cover.querySelector(".k-counter span");
    let current = 0;
    const step = (by) => {
      const group = [slides, credits].find((items) => items.includes(d.activeElement));
      current = (current + by + slides.length) % slides.length;
      const img = slides[current].querySelector("img");
      if (img !== null) img.loading = "eager";
      for (const items of [slides, credits]) {
        items.forEach((item, i) => {
          item.classList.toggle("is-active", i === current);
          item.inert = i !== current;
        });
      }
      counter.textContent = String(current + 1).padStart(2, "0");
      group?.[current].focus({ preventScroll: true });
    };
    step(0);
    for (const button of cover.querySelectorAll("[data-step]")) button.addEventListener("click", () => step(Number(button.dataset.step)));
    cover.addEventListener("keydown", (event) => {
      if (!["ArrowLeft", "ArrowRight"].includes(event.key) || event.altKey || event.ctrlKey || event.metaKey) return;
      event.preventDefault();
      step(event.key === "ArrowLeft" ? -1 : 1);
    });
    let start = null;
    cover.addEventListener("touchstart", (event) => {
      start = event.touches.length === 1 ? { x: event.touches[0].clientX, y: event.touches[0].clientY } : null;
    }, { passive: true });
    cover.addEventListener("touchend", (event) => {
      if (start === null) return;
      const dx = event.changedTouches[0].clientX - start.x;
      const dy = event.changedTouches[0].clientY - start.y;
      if (Math.abs(dx) > Math.max(50, Math.abs(dy) * 1.5)) step(dx < 0 ? 1 : -1);
      start = null;
    }, { passive: true });
  }

  const group = page.querySelector(".k-layout");
  const examples = page.querySelector(".k-examples");
  if (group === null || examples === null) return;
  const choices = [...group.querySelectorAll("input")];
  const address = (base, value) => {
    const url = new URL(base);
    if (value === choices[0].value) url.searchParams.delete("plan");
    else url.searchParams.set("plan", value);
    url.hash = "#plans";
    return url;
  };
  function show(value, turned) {
    const choice = choices.find((item) => item.value === value) || choices[0];
    choice.checked = true;
    for (const figure of examples.children) figure.hidden = figure.dataset.example !== choice.value;
    if (turned) for (const link of d.querySelectorAll("a[hreflang]")) link.href = address(link.href, choice.value).href;
  }
  const asked = () => new URLSearchParams(w.location.search).get("plan");
  group.addEventListener("change", (event) => {
    show(event.target.value, true);
    w.history.pushState(null, "", address(w.location.href, event.target.value));
  });
  w.addEventListener("popstate", () => show(asked(), true));
  show(asked(), asked() !== null);
  examples.classList.add("is-ready");
})();
