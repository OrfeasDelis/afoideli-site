/*
 * The site's motion where CSS alone cannot do it (D-214; the parts and their words are in inc/finish.php):
 *   pages   names the photograph a visitor taps, so that the browser carries it into the next page's opener
 *   open    tells Home's opener which way it was asked to turn
 *   lay     lays a new picture over the old one where a page changes a picture in place
 *   photos  lays the photographs below the first screen as they come into view
 * It hides nothing until it runs, and does nothing under reduced motion. Classic script, defer, ES2020, no dependency.
 */
(() => {
  "use strict";

  const d = document;
  const root = d.documentElement;
  const still = matchMedia("(prefers-reduced-motion: reduce)");
  const on = (part) => !still.matches && (root.dataset.afdLook || "").split(" ").includes(part);
  const speed = () => parseFloat(getComputedStyle(root).getPropertyValue("--mv")) || 1;

  // pages. The next page's opener carries the same name in the sheet.
  const PHOTO = "afd-photo";
  let tapped = null;
  function release() {
    if (tapped !== null) tapped.style.viewTransitionName = "";
    tapped = null;
    root.classList.remove("mv-leaving");
  }
  d.addEventListener("click", (event) => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = event.target instanceof Element ? event.target.closest("a[href]") : null;
    if (link === null || link.target === "_blank" || link.origin !== location.origin || link.pathname === location.pathname) return;
    release();
    if (!on("pages")) return;
    const card = link.closest("article, li, .hv-family, .hv-slide, figure") || link;
    const image = Array.from(card.querySelectorAll("img")).find((img) => img.offsetWidth > 110 && img.offsetHeight > 90);
    // A page's own opener gives the name up when it leads elsewhere: a name may stand once on a page.
    root.classList.add("mv-leaving");
    if (image === undefined) return;
    tapped = image;
    image.style.viewTransitionName = PHOTO;
  });
  for (const name of ["pageswap", "pagereveal"]) {
    addEventListener(name, ({ viewTransition: move }) => {
      if (!move) return;
      // A browser may give a move up (another click, a page without motion): the page then simply opens.
      for (const step of [move.ready, move.finished, move.updateCallbackDone]) step?.catch(() => {});
      if (!on("pages")) move.skipTransition();
    });
  }

  // open. Before the opener's own script answers, so that the slide is laid from the side asked for.
  const hero = d.querySelector(".hv-hero");
  if (hero !== null) {
    const turn = (dir) => {
      if (on("open")) hero.dataset.mvDir = dir;
    };
    hero.addEventListener("click", (event) => {
      const button = event.target instanceof Element ? event.target.closest("button[data-dir]") : null;
      if (button !== null) turn(Number(button.dataset.dir) < 0 ? "prev" : "next");
    }, true);
    hero.addEventListener("keydown", (event) => {
      if (event.key === "ArrowRight" || event.key === "ArrowLeft") turn(event.key === "ArrowLeft" ? "prev" : "next");
    }, true);
    let from = 0;
    hero.addEventListener("pointerdown", (event) => { from = event.clientX; }, { capture: true, passive: true });
    hero.addEventListener("pointerup", (event) => {
      if (event.pointerType !== "mouse" && Math.abs(event.clientX - from) > 48) turn(event.clientX > from ? "prev" : "next");
    }, { capture: true, passive: true });
  }

  // lay. The last picture stays in place, as a copy over the new one, until the new one is here; then one edge crosses the
  // frame and cuts the copy away as it lays the new picture.
  const inView = (box) => box.width > 40 && box.bottom > 0 && box.top < innerHeight;
  const known = (image) => image.currentSrc || image.src;
  const bare = (address) => address.replace(/\.w\d+(?=\.\w+$)/, "");
  function clear(frame) {
    for (const copy of frame.querySelectorAll(":scope > .mv-old")) copy.remove();
  }
  function cover(image, old) {
    const frame = image.parentElement;
    const box = image.getBoundingClientRect();
    if (frame === null || !on("lay") || !inView(box)) return null;
    clear(frame);
    const style = getComputedStyle(image);
    const bed = frame.getBoundingClientRect();
    if (getComputedStyle(frame).position === "static") frame.style.position = "relative";
    // Not an <img>: the page's own scripts look for the picture of a frame.
    const copy = d.createElement("span");
    copy.className = "mv-old";
    copy.setAttribute("aria-hidden", "true");
    copy.style.cssText = `position:absolute;inset:auto;display:block;margin:0;pointer-events:none;left:${box.left - bed.left - frame.clientLeft}px;top:${box.top - bed.top - frame.clientTop}px;width:${box.width}px;height:${box.height}px;padding:${style.padding};background:${style.objectPosition} / ${style.objectFit === "contain" ? "contain" : "cover"} no-repeat content-box content-box;mix-blend-mode:${style.mixBlendMode}`;
    copy.style.backgroundImage = `url("${old}")`;
    frame.append(copy);
    setTimeout(() => copy.remove(), 6000);
    return copy;
  }
  function lay(image, copy, back) {
    if (copy === null || !copy.isConnected) return;
    const how = { duration: 720 * speed(), easing: "cubic-bezier(.65,.02,.13,1)", fill: "both" };
    const laid = image.animate([{ clipPath: back ? "inset(0 100% 0 0)" : "inset(0 0 0 100%)" }, { clipPath: "inset(0)" }], how);
    copy.animate([{ clipPath: "inset(0)" }, { clipPath: back ? "inset(0 0 0 100%)" : "inset(0 100% 0 0)" }], how);
    laid.finished.catch(() => {}).then(() => {
      copy.remove();
      laid.cancel();
    });
  }
  /** Lays `image` over `old` once it is loaded; `wanted` says whether it is still the picture to show. */
  function change(image, old, back, wanted) {
    const copy = cover(image, old);
    if (copy === null) return;
    const go = () => (wanted() ? lay(image, copy, back) : copy.remove());
    if (image.complete && image.naturalWidth > 0) go();
    else {
      image.addEventListener("load", go, { once: true });
      image.addEventListener("error", () => copy.remove(), { once: true });
    }
  }

  // A picture that changes in its frame, by its address or by another element in its place.
  const FRAMES = ".tc-sample, .tp-product, .ps-piece, .no-product, .wood-board, .wood-copy, .sh-frame, .ad-card--model .ad-media, .makers-frame";
  // A set of pictures of which one shows.
  const SLIDES = ".s-gallery > figure, .tr-scenes > .tr-scene, .mt-study, .wood-scenes figure, .maker-stage > .maker-slide";
  const last = new WeakMap();
  const picture = (frame) => frame.querySelector("img");
  function remember() {
    for (const frame of d.querySelectorAll(FRAMES)) {
      const image = picture(frame);
      if (image !== null && !last.has(frame) && known(image) !== "") last.set(frame, known(image));
    }
  }
  function changed(frame) {
    const image = picture(frame);
    if (image === null) return;
    const before = last.get(frame);
    const now = image.src;
    if (now === "") return;
    last.set(frame, now);
    // The same picture at another width is not a new picture.
    if (before !== undefined && bare(before) !== bare(now)) change(image, before, false, () => image.isConnected && image.src === now);
  }
  new MutationObserver((records) => {
    const frames = new Set();
    let shown = null;
    let left = null;
    for (const { type, target, oldValue } of records) {
      if (type === "attributes" && target.matches(SLIDES)) {
        if (oldValue === null && target.hidden) left = target;
        if (oldValue !== null && !target.hidden) shown = target;
      } else if (target.closest !== undefined) {
        const frame = target.closest(FRAMES);
        if (frame !== null) frames.add(frame);
      }
    }
    for (const frame of frames) changed(frame);
    if (shown === null || left === null || shown.parentElement !== left.parentElement) return;
    const image = shown.querySelector("img");
    const old = left.querySelector("img");
    if (image === null || old === null) return;
    image.loading = "eager";
    change(image, known(old), shown.nextElementSibling === left, () => !shown.hidden);
  }).observe(d.querySelector("main") || d.body, { subtree: true, childList: true, attributes: true, attributeOldValue: true, attributeFilter: ["hidden", "src"] });

  // photos. Photographs that fill their frame, below the first screen; a product cut out on its ground is left alone.
  const PHOTOS = ".hv-family__img, .fx-store > img, .td-picture img, .ad-card--collection .ad-media img, .maker-tile img, .site-showroom .ad-media img, .po-frame img, .tr-panel img, .tr-extra-image img, .sh-setting img, .mb-card-picture img";
  const waiting = new Map();
  function reveal(image) {
    image.loading = "eager";
    const run = () => {
      const box = image.getBoundingClientRect();
      image.style.setProperty("--mv-delay", `${(Math.max(0, box.left / innerWidth) * 0.28 * speed()).toFixed(2)}s`);
      image.classList.remove("mv-wait");
      if (box.bottom < 0) return;
      image.classList.add("mv-laid");
      image.addEventListener("animationend", () => image.classList.remove("mv-laid"), { once: true });
    };
    if (image.complete) run();
    else for (const name of ["load", "error"]) image.addEventListener(name, run, { once: true });
  }
  const watcher = "IntersectionObserver" in window ? new IntersectionObserver((entries) => {
    for (const { target, isIntersecting, boundingClientRect } of entries) {
      if (!isIntersecting && boundingClientRect.bottom > 0) continue;
      watcher.unobserve(target);
      for (const image of waiting.get(target) || []) reveal(image);
      waiting.delete(target);
    }
  }, { rootMargin: "0px 0px -8% 0px" }) : null;
  // A covered photograph is not fetched by the browser's own lazy loading: ask for it a screen ahead.
  const ahead = watcher === null ? null : new IntersectionObserver((entries) => {
    for (const { target, isIntersecting } of entries) {
      if (!isIntersecting) continue;
      ahead.unobserve(target);
      for (const image of target.querySelectorAll("img.mv-wait")) image.loading = "eager";
    }
  }, { rootMargin: "100% 0px" });
  function watch() {
    if (watcher === null || !on("photos")) return;
    for (const image of d.querySelectorAll(PHOTOS)) {
      const frame = image.parentElement;
      if (image.dataset.mv !== undefined || image.closest("dialog, [hidden]") !== null) continue;
      image.dataset.mv = "";
      const box = image.getBoundingClientRect();
      if (box.width < 90 || box.top < innerHeight * 0.92) continue;
      if (!image.matches(".fx-store > img")) frame.classList.add("mv-bed");
      image.classList.add("mv-wait");
      waiting.set(frame, [...(waiting.get(frame) || []), image]);
      ahead.observe(frame);
      watcher.observe(frame);
    }
  }
  // Paper, and a visitor who asks for less motion while the page is open, get every photograph at once.
  still.addEventListener("change", () => {
    for (const image of d.querySelectorAll(".mv-wait")) image.classList.remove("mv-wait");
  });

  remember();
  watch();
  addEventListener("load", remember, { once: true });
})();
