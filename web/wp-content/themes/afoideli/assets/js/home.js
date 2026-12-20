/*
 * The v2 home (D-136): the opener's manual sequence of categories and the brand ribbon's pause. The server prints every
 * slide and every link; without this script the first slide shows and the families, the menu and the footer lead to
 * every category. No autoplay. Under reduced motion slides change without a fade and the ribbon is a still grid (CSS).
 * Classic script, defer, ES2020, no dependency; missing parts are skipped and nothing throws.
 */
(() => {
  "use strict";

  const w = window;
  const d = document;
  const AFD = (w.AFD = w.AFD || {});
  if (AFD.home !== undefined) return;
  AFD.home = { started: true };

  const pad = (n) => String(n).padStart(2, "0");

  // The opener: one slide shown at a time; previous and next, the arrow keys while focus is inside, a horizontal swipe.
  function initHero(hero) {
    const slides = Array.from(hero.querySelectorAll(":scope > .hv-slide"));
    const pager = hero.querySelector(".hv-pager");
    const announce = hero.querySelector("[data-hv-announce]");
    const now = hero.querySelector(".hv-progress__now");
    const bar = hero.querySelector(".hv-progress i");
    if (slides.length < 2 || pager === null) return;
    let active = 0;
    function load(slide) {
      const image = slide.querySelector("img[data-src]");
      if (image === null) return;
      image.loading = "eager";
      if (image.dataset.srcset) image.srcset = image.dataset.srcset;
      image.src = image.dataset.src;
      image.removeAttribute("data-src");
      image.removeAttribute("data-srcset");
    }
    function show(index, moveFocus) {
      const next = (index + slides.length) % slides.length;
      if (next === active) return;
      slides[active].setAttribute("data-active", "false");
      slides[active].setAttribute("aria-hidden", "true");
      slides[active].inert = true;
      active = next;
      const slide = slides[active];
      // A later slide's picture waits in data attributes: give it its address as it shows, and the next one's too.
      load(slide);
      load(slides[(active + 1) % slides.length]);
      slide.setAttribute("data-active", "true");
      slide.removeAttribute("aria-hidden");
      slide.inert = false;
      if (now !== null) now.textContent = pad(active + 1);
      if (bar !== null) bar.style.setProperty("--hv-at", String(active));
      if (announce !== null) announce.textContent = `${slide.querySelector("h2")?.textContent ?? ""} · ${active + 1} / ${slides.length}`;
      if (moveFocus) slide.querySelector("a")?.focus({ preventScroll: true });
    }
    pager.hidden = false;
    for (const button of pager.querySelectorAll("button[data-dir]")) {
      button.addEventListener("click", () => show(active + Number(button.dataset.dir), false));
    }
    hero.addEventListener("keydown", (event) => {
      if (event.key !== "ArrowRight" && event.key !== "ArrowLeft") return;
      if (event.target instanceof HTMLElement && event.target.closest("input, textarea, select")) return;
      event.preventDefault();
      show(active + (event.key === "ArrowRight" ? 1 : -1), slides[active].contains(d.activeElement));
    });
    // A deliberate horizontal swipe changes the slide; vertical scrolling is left alone.
    let start = null;
    hero.addEventListener("pointerdown", (event) => {
      if (event.pointerType !== "mouse") start = { x: event.clientX, y: event.clientY };
    }, { passive: true });
    hero.addEventListener("pointerup", (event) => {
      if (start === null) return;
      const dx = event.clientX - start.x;
      const dy = event.clientY - start.y;
      start = null;
      if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.5) show(active + (dx < 0 ? 1 : -1), false);
    }, { passive: true });
    hero.addEventListener("pointercancel", () => {
      start = null;
    });
  }

  // The brand ribbon: it moves by CSS; the pause button holds it, and it stops while off screen.
  function initBrands(section) {
    const ribbon = section.querySelector(".hv-ribbon");
    const pause = section.querySelector(".hv-pause");
    if (ribbon === null) return;
    const still = w.matchMedia("(prefers-reduced-motion: reduce)");
    if (pause !== null) {
      const sync = () => {
        pause.hidden = still.matches;
      };
      sync();
      still.addEventListener("change", sync);
      pause.addEventListener("click", () => {
        const paused = pause.getAttribute("aria-pressed") !== "true";
        pause.setAttribute("aria-pressed", String(paused));
        ribbon.classList.toggle("is-paused", paused);
      });
    }
    if ("IntersectionObserver" in w) {
      new IntersectionObserver((entries) => {
        for (const entry of entries) ribbon.classList.toggle("is-offscreen", !entry.isIntersecting);
      }).observe(ribbon);
    }
  }

  function start() {
    const hero = d.querySelector(".hv-hero");
    if (hero !== null) initHero(hero);
    const brands = d.querySelector(".hv-brands");
    if (brands !== null) initBrands(brands);
  }
  if (d.readyState === "loading") d.addEventListener("DOMContentLoaded", start, { once: true });
  else start();
})();
