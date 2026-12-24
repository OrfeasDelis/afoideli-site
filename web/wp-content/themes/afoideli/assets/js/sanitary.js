/*
 * What the sanitary pages' scripts share (D-222): the opener's arrows and swipe, the full-screen viewer, and small tools.
 * Loaded before the family's own script. Everything it moves is in the page already; without it the opening photograph,
 * the links and the lists still work. Classic script, defer, no dependency.
 *
 *   AFD.sanware.view(items, at)   opens the viewer on items[at]. An item: { src, srcset?, label, href?, action?, render? },
 *                                 where `render()` returns an element to show in place of a photograph.
 *   AFD.sanware.swipe(root, move) calls move(-1 | 1) on a sideways swipe, an arrow key, or a [data-move] button in root.
 *   AFD.sanware.reduce            the reduced-motion media query.
 */
(() => {
  "use strict";
  const AFD = window.AFD || (window.AFD = {});
  const root = document.querySelector(".sw");
  if (!root) return;
  const $ = (selector, scope = root) => scope.querySelector(selector);
  const all = (selector, scope = root) => [...scope.querySelectorAll(selector)];
  const reduce = matchMedia("(prefers-reduced-motion: reduce)");
  const two = number => String(number).padStart(2, "0");

  function swipe(area, move) {
    let from = null;
    let stop = 0;
    area.addEventListener("touchstart", event => {
      stop = 0;
      from = event.touches.length === 1 && !event.target.closest(".steppers, .mode") ? event.touches[0] : null;
    }, { passive: true });
    area.addEventListener("touchcancel", () => { from = null; });
    area.addEventListener("touchend", event => {
      if (!from) return;
      const to = event.changedTouches[0];
      const x = to.clientX - from.clientX;
      const y = to.clientY - from.clientY;
      from = null;
      if (Math.abs(x) < 44 || Math.abs(x) < 1.5 * Math.abs(y)) return;
      stop = Date.now() + 420;
      move(x < 0 ? 1 : -1);
    }, { passive: true });
    // A swipe that ends on a link or an enlarging photograph does not open it.
    area.addEventListener("click", event => {
      if (Date.now() < stop && !event.target.closest(".steppers")) { event.preventDefault(); event.stopPropagation(); }
    }, true);
    area.addEventListener("keydown", event => {
      if (event.altKey || event.ctrlKey || event.metaKey || event.target.closest("input, [role=tablist]")) return;
      if (event.key === "ArrowLeft" || event.key === "ArrowRight") { event.preventDefault(); move(event.key === "ArrowLeft" ? -1 : 1); }
    });
    for (const button of all("[data-move]", area)) button.addEventListener("click", () => move(Number(button.dataset.move)));
  }

  // ---- the viewer
  const viewer = $("#viewer");
  let items = [];
  let at = 0;
  function view(list, index) {
    if (!viewer || !list.length) return;
    items = list;
    at = (index + list.length) % list.length;
    const item = list[at];
    let shown;
    if (item.render) shown = item.render();
    else {
      shown = new Image();
      shown.alt = item.alt || item.label || "";
      if (item.srcset) { shown.sizes = "100vw"; shown.srcset = item.srcset; }
      shown.src = item.src;
    }
    $("#large", viewer).replaceChildren(shown);
    $(".light-top span", viewer).textContent = list.length > 1 ? two(at + 1) + " / " + two(list.length) : "";
    $(".light-bottom > div", viewer).textContent = item.label || "";
    $(".steppers", viewer).hidden = list.length < 2;
    const link = $(".light-bottom a", viewer);
    link.hidden = !item.href;
    if (item.href) { link.href = item.href; if (item.action) link.textContent = item.action; }
    if (!viewer.open) viewer.showModal();
  }
  if (viewer) {
    swipe(viewer, step => { if (items.length > 1) view(items, at + step); });
    viewer.addEventListener("click", event => { if (event.target.closest("[data-close]")) viewer.close(); });
    viewer.addEventListener("close", () => { $("#large", viewer).replaceChildren(); items = []; });
  }

  // ---- the opener
  const feature = $(".feature");
  if (feature) {
    const visit = feature.afdVisit || null;
    const found = all(".slide", feature).filter(slide => !slide.closest("noscript"));
    const slides = visit ? visit.ids.map(id => found.find(slide => slide.dataset.hero === id)) : found;
    let current = visit ? visit.at : 0;
    let wanted = current;
    let asked = 0;
    const wake = image => {
      if (image.dataset.srcset) { image.srcset = image.dataset.srcset; delete image.dataset.srcset; }
      if (image.dataset.src) { image.src = image.dataset.src; delete image.dataset.src; }
    };
    for (const attribute of ["src", "srcset"]) delete $("img", slides[current]).dataset[attribute];
    const note = () => {
      const index = $(".index", feature);
      if (index) index.textContent = two(current + 1);
      const mark = $(".track i", feature);
      if (mark) mark.style.transform = "translateX(" + current * 100 + "%)";
      if (!visit) return;
      visit.at = current;
      try { history.replaceState({ ...(history.state || {}), afdRooms: visit }, ""); } catch { /* Back then draws again. */ }
    };
    // The old photograph stays until the one asked for is ready.
    async function move(step) {
      if (slides.length < 2) return;
      const number = ++asked;
      wanted = (wanted + step + slides.length) % slides.length;
      if (wanted === current) return;
      const next = slides[wanted];
      const image = $("img", next);
      wake(image);
      try { await image.decode(); } catch { /* Looked at below. */ }
      if (number !== asked) return;
      if (!image.naturalWidth) {
        wanted = current;
        $("[role=status]", feature).textContent = feature.dataset.failed;
        return;
      }
      const focused = slides[current].contains(document.activeElement);
      slides[current].hidden = true;
      next.hidden = false;
      current = wanted;
      note();
      $("[role=status]", feature).textContent = image.alt;
      if (focused) next.focus({ preventScroll: true });
    }
    note();
    swipe(feature, move);
    if (feature.classList.contains("series")) {
      const scenes = slides.map(slide => {
        const image = $("img", slide);
        return { src: image.dataset.src || image.getAttribute("src"), srcset: image.dataset.srcset || image.getAttribute("srcset") || "", alt: image.alt, label: slide.dataset.label || image.alt };
      });
      slides.forEach((slide, index) => slide.addEventListener("click", () => view(scenes, index)));
    }
    feature.classList.add("deck-ready");
  }

  AFD.sanware = { view, swipe, reduce };
})();
